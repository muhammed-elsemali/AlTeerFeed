<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PriceItem;
use App\Models\Setting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

/**
 * تحديث الأسعار اليومي من الهاتف: سعر الصرف + سعر كل مادة بالدولار.
 */
class PriceController extends Controller
{
    public function edit(): View
    {
        return view('admin.prices', [
            'groups' => PriceItem::query()->orderBy('sort')->get()->groupBy('group'),
            'rate' => Setting::get('exchange_rate'),
            'updatedAt' => Setting::pricesUpdatedLabel(),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $items = collect($request->input('items', []))
            ->map(fn ($row) => [
                'usd_per_ton' => self::normalizeNumber($row['usd_per_ton'] ?? null),
                'is_active' => $row['is_active'] ?? '0',
            ])
            ->all();

        $request->merge([
            'exchange_rate' => self::normalizeNumber($request->input('exchange_rate')),
            'items' => $items,
        ]);

        $data = $request->validate([
            'exchange_rate' => ['required', 'numeric', 'gt:0'],
            'items' => ['array'],
            'items.*.usd_per_ton' => ['nullable', 'numeric', 'min:0', 'max:100000'],
            'items.*.is_active' => ['boolean'],
        ], [], [
            'exchange_rate' => 'سعر صرف الدولار',
            ...PriceItem::query()->pluck('name', 'id')
                ->mapWithKeys(fn (string $name, int $id) => ["items.$id.usd_per_ton" => "سعر $name"])
                ->all(),
        ]);

        Setting::put('exchange_rate', (string) $data['exchange_rate']);
        Setting::put('prices_updated_at', now()->toIso8601String());

        $rows = $data['items'] ?? [];

        foreach (PriceItem::query()->whereIn('id', array_keys($rows))->get() as $item) {
            $item->update([
                'usd_per_ton' => $rows[$item->id]['usd_per_ton'],
                'is_active' => (bool) $rows[$item->id]['is_active'],
            ]);
        }

        return redirect()->route('admin.prices')->with('status', 'تم حفظ الأسعار ✓');
    }

    public function store(Request $request): RedirectResponse
    {
        $request->merge(['usd_per_ton' => self::normalizeNumber($request->input('usd_per_ton'))]);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:80', Rule::unique('price_items', 'name')],
            'group' => ['required', Rule::in(array_keys(PriceItem::GROUPS))],
            'usd_per_ton' => ['nullable', 'numeric', 'min:0', 'max:100000'],
        ], [], ['name' => 'اسم المادة', 'group' => 'القسم', 'usd_per_ton' => 'السعر']);

        PriceItem::query()->create($data + [
            'is_active' => true,
            'sort' => (int) PriceItem::query()->max('sort') + 1,
        ]);

        return redirect()->route('admin.prices')->with('status', 'تمت إضافة "'.$data['name'].'" ✓');
    }

    /**
     * يحوّل الأرقام العربية (٣٥٠٫٥) والفواصل إلى رقم عادي (350.5). الخانة الفارغة تصبح null.
     */
    public static function normalizeNumber(mixed $value): ?string
    {
        if ($value === null) {
            return null;
        }

        $value = strtr(trim((string) $value), [
            '٠' => '0', '١' => '1', '٢' => '2', '٣' => '3', '٤' => '4',
            '٥' => '5', '٦' => '6', '٧' => '7', '٨' => '8', '٩' => '9',
            '۰' => '0', '۱' => '1', '۲' => '2', '۳' => '3', '۴' => '4',
            '۵' => '5', '۶' => '6', '۷' => '7', '۸' => '8', '۹' => '9',
            '٫' => '.', '٬' => '', ',' => '', '،' => '', ' ' => '', '$' => '',
        ]);

        return $value === '' ? null : $value;
    }
}
