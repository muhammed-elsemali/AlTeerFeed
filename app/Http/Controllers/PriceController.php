<?php

namespace App\Http\Controllers;

use App\Models\PriceItem;
use App\Models\Setting;
use Illuminate\View\View;

class PriceController extends Controller
{
    /**
     * صفحة "أسعار اليوم".
     */
    public function __invoke(): View
    {
        return view('pages.prices', [
            'groups' => PriceItem::query()->active()->orderBy('sort')->get()->groupBy('group'),
            'rate' => Setting::exchangeRate(),
            'updatedAt' => Setting::pricesUpdatedLabel(),
        ]);
    }
}
