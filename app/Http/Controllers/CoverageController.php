<?php

namespace App\Http\Controllers;

use App\Models\Governorate;
use Illuminate\View\View;

class CoverageController extends Controller
{
    /**
     * صفحة "مناطق تغطيتنا": خريطة سوريا، والمحافظات ومناطقها.
     */
    public function __invoke(): View
    {
        return view('pages.coverage', [
            'governorates' => Governorate::query()->has('areas')->with('areas')->orderBy('sort')->orderBy('id')->get(),
        ]);
    }
}
