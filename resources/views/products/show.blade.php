@extends('layouts.app')

@section('title', $product['seo_title'] ?? $product['name'].' | '.__('site.company_full'))
@section('description', $product['seo_description'] ?? $product['summary'])

@php
    $missing = fn (string $what) => __('site.product.missing', ['what' => $what]);
    $orderMessage = fn (string $item) => __('site.whatsapp.order', ['item' => $item]);
    $formatUsd = fn ($value) => rtrim(rtrim(number_format((float) $value, 2), '0'), '.');
    $category = config('teer.categories.'.$product['category']);
@endphp

@section('content')
    {{-- ===== رأس المنتج: الكيس + الوصف + السعر ===== --}}
    <section class="product-hero" style="--bag: {{ $product['color'] }}">
        <div class="page-hero__bg" aria-hidden="true">
            <span class="hero__glow hero__glow--a"></span>
            <span class="hero__shard hero__shard--1"></span>
        </div>
        <div class="container product-hero__grid">
            <div class="product-hero__visual" data-tilt-area>
                @include('partials.bag', ['slug' => $slug, 'product' => $product, 'size' => 'bag--lg'])
            </div>

            <div class="product-hero__info">
                <nav class="crumbs reveal" aria-label="مسار التنقل">
                    <a href="{{ route('home') }}">{{ __('site.nav.home') }}</a>
                    <span aria-hidden="true">‹</span><a href="{{ route('products.index') }}">{{ __('site.nav.products') }}</a>
                    <span aria-hidden="true">‹</span><span aria-current="page">{{ $product['name'] }}</span>
                </nav>
                <p class="product-hero__cat reveal">
                    @include('partials.icon', ['name' => $category['icon'], 'size' => 18])
                    {{ $category['name'] }} · {{ $product['color_name'] }}
                </p>
                <h1 class="product-hero__title reveal">{{ $product['name'] }}</h1>
                <p class="product-hero__tag reveal">{{ $product['tag'] }}</p>
                <p class="product-hero__text reveal">{{ $product['summary'] }}</p>

                {{-- سعر الطن اليوم من جدول الأسعار --}}
                <div class="price-box reveal">
                    <p class="price-box__title">{{ __('site.product.price_today') }}</p>
                    <ul class="price-box__rows">
                        @foreach ($prices as $itemName => $item)
                            <li class="price-box__row">
                                @if ($prices->count() > 1)
                                    <span class="price-box__name">{{ trim(\Illuminate\Support\Str::after($itemName, '-')) }}</span>
                                @endif
                                @if ($item && $item->usd_per_ton !== null)
                                    <span class="price-box__usd" dir="ltr">${{ $formatUsd($item->usd_per_ton) }}</span>
                                    @if ($syp = $item->sypPerTon($rate))
                                        <span class="price-box__syp">{{ number_format($syp) }} ل.س</span>
                                    @endif
                                @else
                                    <a class="price-box__na" href="{{ route('contact') }}">{{ __('site.product.call_us') }}</a>
                                @endif
                            </li>
                        @endforeach
                    </ul>
                    @if ($updatedAt)
                        <p class="price-box__updated">آخر تحديث: {{ $updatedAt }}</p>
                    @endif
                    <p class="price-box__note">{{ __('site.product.wholesale') }}</p>

                    <div class="price-box__actions">
                        <a class="btn btn--wa" href="https://wa.me/{{ config('teer.whatsapp.fahd') }}?text={{ rawurlencode($orderMessage($product['name'])) }}"
                           target="_blank" rel="noopener" data-order="{{ $orderMessage($product['name']) }}">
                            @include('partials.icon', ['name' => 'whatsapp', 'size' => 20]) {{ __('site.product.order_now') }}
                        </a>
                        <button class="btn btn--outline" type="button" data-pay-open aria-haspopup="dialog" aria-controls="pay-dialog">
                            @include('partials.icon', ['name' => 'wallet', 'size' => 20]) {{ __('site.pay.button') }}
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ===== الأشكال المتوفرة (علف التسمين) ===== --}}
    @if (! empty($product['forms']))
        <section class="section section--white" aria-labelledby="forms-title">
            <div class="container">
                <header class="section-head reveal">
                    <p class="section-head__kicker">{{ $product['name'] }}</p>
                    <h2 class="section-head__title" id="forms-title">{{ __('site.product.forms') }}: {{ count($product['forms']) }} أشكال</h2>
                    <p class="section-head__text">اختر الشكل الذي يناسبك، واطلبه مباشرة.</p>
                </header>
                <div @class(['forms-wrap', 'forms-wrap--photo' => ! empty($product['forms_photo'])])>
                @if (! empty($product['forms_photo']))
                    <figure class="forms-photo reveal">
                        @include('partials.picture', ['src' => $product['forms_photo']['src'], 'alt' => $product['forms_photo']['caption'], 'sizes' => '(min-width: 960px) 300px, 100vw'])
                        <figcaption>@include('partials.icon', ['name' => 'grain', 'size' => 18]) {{ $product['forms_photo']['caption'] }}</figcaption>
                    </figure>
                @endif
                <div class="forms">
                    @foreach ($product['forms'] as $form)
                        @php($item = $prices[$form['price_item']] ?? null)
                        <article class="form-card reveal" style="--bag: {{ $product['color'] }}">
                            <div class="form-card__art form-card__art--{{ $form['shape'] }}" aria-hidden="true">
                                @for ($i = 0; $i < 14; $i++)<span></span>@endfor
                            </div>
                            <h3 class="form-card__title">{{ $form['name'] }}</h3>
                            <p class="form-card__note">{{ $form['note'] ?? $missing('وصف هذا الشكل') }}</p>
                            <p class="form-card__price">
                                @if ($item && $item->usd_per_ton !== null)
                                    <strong dir="ltr">${{ $formatUsd($item->usd_per_ton) }}</strong>
                                    <small>للطن</small>
                                    @if ($syp = $item->sypPerTon($rate))
                                        <small class="form-card__syp">{{ number_format($syp) }} ل.س</small>
                                    @endif
                                @else
                                    <a href="{{ route('contact') }}">{{ __('site.product.call_us') }}</a>
                                @endif
                            </p>
                            <a class="btn btn--wa btn--sm" href="https://wa.me/{{ config('teer.whatsapp.fahd') }}?text={{ rawurlencode($orderMessage($form['price_item'])) }}"
                               target="_blank" rel="noopener" data-order="{{ $orderMessage($form['price_item']) }}">
                                @include('partials.icon', ['name' => 'whatsapp', 'size' => 18]) اطلب {{ $form['name'] }}
                            </a>
                        </article>
                    @endforeach
                </div>
                </div>
            </div>
        </section>
    @endif

    {{-- ===== التفاصيل: كل خانة فارغة في config/teer.php تظهر هنا "[سيتم إضافة ... قريباً]" ===== --}}
    <section @class(['section', empty($product['forms']) ? 'section--white' : 'section--ice']) aria-labelledby="details-title">
        <div class="container">
            <h2 class="visually-hidden" id="details-title">تفاصيل {{ $product['name'] }}</h2>
            <div class="details">
                <article class="detail reveal">
                    <h3 class="detail__title">@include('partials.icon', ['name' => $category['icon'], 'size' => 22]) {{ __('site.product.suitable_for') }}</h3>
                    @if (! empty($product['suitable_for']))
                        <ul class="detail__list">
                            @foreach ($product['suitable_for'] as $animal)
                                <li>{{ $animal }}</li>
                            @endforeach
                        </ul>
                    @else
                        <p class="todo-text">{{ $missing('الحيوانات المناسبة') }}</p>
                    @endif
                </article>

                <article class="detail reveal">
                    <h3 class="detail__title">@include('partials.icon', ['name' => 'clock', 'size' => 22]) {{ __('site.product.usage') }}</h3>
                    @if (! empty($product['usage']))
                        <p class="detail__text">{{ $product['usage'] }}</p>
                    @else
                        <p class="todo-text">{{ $missing('طريقة الاستخدام والكمية اليومية') }}</p>
                    @endif
                </article>

                <article class="detail reveal">
                    <h3 class="detail__title">@include('partials.icon', ['name' => 'grain', 'size' => 22]) {{ __('site.product.ingredients') }}</h3>
                    @if (! empty($product['ingredients']))
                        <ul class="detail__list">
                            @foreach ((array) $product['ingredients'] as $ingredient)
                                <li>{{ $ingredient }}</li>
                            @endforeach
                        </ul>
                    @else
                        <p class="todo-text">{{ $missing('المكونات') }}</p>
                    @endif
                </article>

                <article class="detail reveal">
                    <h3 class="detail__title">@include('partials.icon', ['name' => 'medal', 'size' => 22]) {{ __('site.product.manufacturing') }}</h3>
                    @if (! empty($product['manufacturing']))
                        <p class="detail__text">{{ $product['manufacturing'] }}</p>
                    @else
                        <p class="todo-text">{{ $missing('طريقة التصنيع') }}</p>
                    @endif
                    @if (! empty($product['manufacturing_photo']))
                        <figure class="detail-photo">
                            @include('partials.picture', ['src' => $product['manufacturing_photo']['src'], 'alt' => $product['manufacturing_photo']['caption'], 'sizes' => '(min-width: 960px) 300px, 90vw'])
                            <figcaption>{{ $product['manufacturing_photo']['caption'] }}</figcaption>
                        </figure>
                    @endif
                </article>

                <article class="detail detail--wide reveal">
                    <h3 class="detail__title">@include('partials.icon', ['name' => 'tag', 'size' => 22]) {{ __('site.product.specs') }}</h3>
                    <dl class="specs">
                        <div><dt>{{ __('site.product.protein') }}</dt><dd>{!! ! empty($product['protein']) ? e($product['protein']) : '<span class="todo-text">'.e($missing('نسبة البروتين')).'</span>' !!}</dd></div>
                        <div><dt>{{ __('site.product.bag_weight') }}</dt><dd>{!! ! empty($product['bag_weight']) ? e($product['bag_weight']) : '<span class="todo-text">'.e($missing('وزن الكيس')).'</span>' !!}</dd></div>
                        <div><dt>لون الكيس</dt><dd><span class="specs__swatch" style="background: {{ $product['color'] }}"></span> {{ $product['color_name'] }}</dd></div>
                    </dl>
                </article>
            </div>
            <div class="product-pay reveal">@include('partials.shamcash-note')</div>
        </div>
    </section>

    {{-- ===== منتجات أخرى ===== --}}
    <section @class(['section', empty($product['forms']) ? 'section--ice' : 'section--white']) aria-labelledby="others-title">
        <div class="container">
            <header class="section-head reveal">
                <h2 class="section-head__title" id="others-title">{{ __('site.product.others') }}</h2>
            </header>
            <div class="product-cards">
                @foreach ($others as $slug => $product)
                    @include('partials.product-card')
                @endforeach
            </div>
        </div>
    </section>
@endsection
