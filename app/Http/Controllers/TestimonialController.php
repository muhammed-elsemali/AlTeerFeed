<?php

namespace App\Http\Controllers;

use App\Models\Testimonial;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TestimonialController extends Controller
{
    /**
     * آراء المربين الموافق عليها فقط، مع نموذج لإضافة رأي جديد.
     */
    public function index(): View
    {
        return view('pages.testimonials', [
            'testimonials' => Testimonial::query()->where('is_approved', true)->latest()->get(),
        ]);
    }

    /**
     * المربي يرسل رأيه، ولا يظهر في الموقع حتى يوافق المسؤول من لوحة التحكم.
     */
    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:80'],
            'location' => ['required', 'string', 'max:80'],
            'body' => ['required', 'string', 'min:10', 'max:800'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'website' => ['prohibited'], // حقل مخفي لصدّ الرسائل الآلية
        ], [
            'photo.max' => 'الصورة كبيرة جداً. اختر صورة أصغر من 5 ميغابايت.',
            'photo.image' => 'الملف يجب أن يكون صورة.',
            'photo.mimes' => 'الصورة يجب أن تكون بصيغة jpg أو png أو webp.',
        ], [
            'name' => 'الاسم',
            'location' => 'المنطقة',
            'body' => 'رأيك',
            'photo' => 'الصورة',
        ]);

        if ($request->hasFile('photo')) {
            $data['photo'] = $request->file('photo')->store('testimonials', 'public');
        }

        unset($data['website']);

        Testimonial::query()->create($data + ['is_approved' => false]);

        return redirect()->to(route('testimonials.index').'#share')
            ->with('status', 'شكراً لك! وصلنا رأيك، وسيظهر في الموقع بعد المراجعة.');
    }
}
