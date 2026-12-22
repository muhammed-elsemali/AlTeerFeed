<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Testimonial;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class TestimonialController extends Controller
{
    public function index(): View
    {
        return view('admin.testimonials', [
            'testimonials' => Testimonial::query()->orderBy('is_approved')->latest()->get(),
        ]);
    }

    /**
     * إظهار الرأي في الموقع أو إخفاؤه.
     */
    public function toggle(Testimonial $testimonial): RedirectResponse
    {
        $testimonial->update(['is_approved' => ! $testimonial->is_approved]);

        return redirect()->route('admin.testimonials')->with('status', $testimonial->is_approved ? 'الرأي يظهر الآن في الموقع ✓' : 'تم إخفاء الرأي');
    }

    public function destroy(Testimonial $testimonial): RedirectResponse
    {
        $testimonial->delete();

        return redirect()->route('admin.testimonials')->with('status', 'تم حذف الرأي');
    }
}
