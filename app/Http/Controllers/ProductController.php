<?php

namespace App\Http\Controllers;

use App\Models\PriceItem;
use App\Models\Setting;
use Illuminate\Support\Collection;
use Illuminate\View\View;

class ProductController extends Controller
{
    /**
     * صفحة "منتجاتنا": المنتجات مقسمة حسب الحيوان.
     */
    public function index(): View
    {
        return view('products.index', [
            'categories' => config('teer.categories'),
            'productsByCategory' => collect(config('teer.products'))->groupBy('category', preserveKeys: true),
        ]);
    }

    /**
     * صفحة منتج واحد، مع سعر الطن اليوم من جدول الأسعار.
     */
    public function show(string $slug): View
    {
        $product = config("teer.products.$slug");

        abort_unless(is_array($product), 404);

        return view('products.show', [
            'slug' => $slug,
            'product' => $product,
            'prices' => $this->pricesFor($product['price_items'] ?? []),
            'rate' => Setting::exchangeRate(),
            'updatedAt' => Setting::pricesUpdatedLabel(),
            'others' => collect(config('teer.products'))->except($slug),
        ]);
    }

    /**
     * سطر الأسعار لكل اسم بترتيبه في الإعدادات. المادة المخفية أو غير الموجودة تبقى null.
     *
     * @param  array<int, string>  $names
     * @return Collection<string, PriceItem|null>
     */
    private function pricesFor(array $names): Collection
    {
        $items = PriceItem::query()->active()->whereIn('name', $names)->get()->keyBy('name');

        return collect($names)->mapWithKeys(fn (string $name): array => [$name => $items->get($name)]);
    }
}
