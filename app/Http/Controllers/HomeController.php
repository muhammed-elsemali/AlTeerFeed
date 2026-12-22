<?php

namespace App\Http\Controllers;

use App\Models\Governorate;
use App\Models\PriceItem;
use App\Models\Setting;
use App\Models\Testimonial;
use Illuminate\View\View;

class HomeController extends Controller
{
    /**
     * الصفحة الرئيسية.
     */
    public function __invoke(): View
    {
        return view('home', [
            'priceItems' => PriceItem::query()->active()->orderBy('sort')->take(5)->get(),
            'rate' => Setting::exchangeRate(),
            'updatedAt' => Setting::pricesUpdatedLabel(),
            'governoratesPhrase' => Governorate::countPhrase(Governorate::query()->has('areas')->count()),
            'testimonials' => Testimonial::query()->where('is_approved', true)->latest()->take(3)->get(),
        ]);
    }
}
