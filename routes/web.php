<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\BranchController;
use App\Http\Controllers\CoverageController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\PriceController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\TestimonialController;
use Illuminate\Support\Facades\Route;

// ===== صفحات الموقع =====
Route::get('/', HomeController::class)->name('home');
Route::get('/about', [PageController::class, 'about'])->name('about');
Route::get('/products', [ProductController::class, 'index'])->name('products.index');
Route::get('/products/{slug}', [ProductController::class, 'show'])->name('products.show');
Route::get('/crops', [PageController::class, 'crops'])->name('crops');
Route::get('/prices', PriceController::class)->name('prices');
Route::get('/branches/{slug}', BranchController::class)->name('branches.show');
Route::get('/coverage', CoverageController::class)->name('coverage');
Route::permanentRedirect('/centers', '/coverage');
Route::get('/testimonials', [TestimonialController::class, 'index'])->name('testimonials.index');
Route::post('/testimonials', [TestimonialController::class, 'store'])->middleware('throttle:5,60')->name('testimonials.store');
Route::get('/contact', [PageController::class, 'contact'])->name('contact');

// ===== لوحة التحكم =====
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/login', [Admin\AuthController::class, 'show'])->middleware('guest')->name('login');
    Route::post('/login', [Admin\AuthController::class, 'login'])->middleware(['guest', 'throttle:6,1']);

    Route::middleware('auth')->group(function () {
        Route::post('/logout', [Admin\AuthController::class, 'logout'])->name('logout');

        Route::get('/', [Admin\PriceController::class, 'edit'])->name('prices');
        Route::put('/prices', [Admin\PriceController::class, 'update'])->name('prices.update');
        Route::post('/prices/items', [Admin\PriceController::class, 'store'])->name('prices.store');

        Route::get('/coverage', [Admin\CoverageController::class, 'index'])->name('coverage');
        Route::post('/coverage/governorates', [Admin\CoverageController::class, 'storeGovernorate'])->name('coverage.governorates.store');
        Route::delete('/coverage/governorates/{governorate}', [Admin\CoverageController::class, 'destroyGovernorate'])->name('coverage.governorates.destroy');
        Route::post('/coverage/governorates/{governorate}/areas', [Admin\CoverageController::class, 'storeArea'])->name('coverage.areas.store');
        Route::patch('/coverage/areas/{area}', [Admin\CoverageController::class, 'updateArea'])->name('coverage.areas.update');
        Route::delete('/coverage/areas/{area}', [Admin\CoverageController::class, 'destroyArea'])->name('coverage.areas.destroy');

        Route::get('/testimonials', [Admin\TestimonialController::class, 'index'])->name('testimonials');
        Route::patch('/testimonials/{testimonial}', [Admin\TestimonialController::class, 'toggle'])->name('testimonials.toggle');
        Route::delete('/testimonials/{testimonial}', [Admin\TestimonialController::class, 'destroy'])->name('testimonials.destroy');
    });
});
