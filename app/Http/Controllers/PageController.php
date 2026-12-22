<?php

namespace App\Http\Controllers;

use App\Models\Governorate;
use App\Models\PriceItem;
use App\Models\Setting;
use Illuminate\View\View;

class PageController extends Controller
{
    public function about(): View
    {
        return view('pages.about', [
            'governoratesCount' => Governorate::query()->has('areas')->count(),
        ]);
    }

    /**
     * تجارة المحاصيل: كل المواد ما عدا أعلاف الطير، مجمّعة حسب النوع.
     */
    public function crops(): View
    {
        return view('pages.crops', [
            'groups' => PriceItem::query()->active()->where('group', '!=', 'feed')->orderBy('sort')->get()->groupBy('group'),
            'rate' => Setting::exchangeRate(),
            'updatedAt' => Setting::pricesUpdatedLabel(),
        ]);
    }

    /**
     * تواصل معنا: بطاقة لكل فرع، ثم الإدارة والمحاسب.
     */
    public function contact(): View
    {
        return view('pages.contact', [
            'branches' => collect(config('teer.branches'))->map(fn (array $branch): array => $branch + [
                'contacts' => collect($branch['phones'] ?? [])->map(fn (string $key): ?array => config("teer.contacts.$key"))->filter(),
            ]),
        ]);
    }
}
