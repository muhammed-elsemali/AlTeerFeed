@extends('layouts.app')

@section('title', $branch['title'])
@section('description', $branch['description'] ?? $branch['intro'])
@section('wa', $branch['whatsapp'])

@php
    $waNumber = config('teer.whatsapp.'.$branch['whatsapp']);
    $waLink = fn (string $text) => 'https://wa.me/'.$waNumber.'?text='.rawurlencode($text);
    $hasGallery = ! empty($branch['gallery']);
    $hasMixing = ! empty($branch['mixing']);
    $hasConstruction = ! empty($branch['construction']);
    // ألوان الأقسام تتناوب: أبيض ثم ثلجي
    $bg = fn (int $i) => $i % 2 ? 'section--ice' : 'section--white';
    $n = 0;
@endphp

{{-- بيانات جوجل المخفية للفرع (مع أوقات الدوام) موجودة في كل الصفحات: partials/branch-schema --}}

@section('content')
    {{-- ===== رأس الفرع ===== --}}
    <section class="page-hero branch-hero">
        <div class="page-hero__bg" aria-hidden="true">
            <span class="hero__glow hero__glow--a"></span>
            <span class="hero__shard hero__shard--1"></span>
            <span class="hero__shard hero__shard--3"></span>
        </div>
        <div class="container">
            <nav class="crumbs reveal" aria-label="مسار التنقل">
                <a href="{{ route('home') }}">{{ __('site.nav.home') }}</a>
                <span aria-hidden="true">‹</span><span>{{ __('site.nav.branches') }}</span>
                <span aria-hidden="true">‹</span><span aria-current="page">{{ $branch['name'] }}</span>
            </nav>
            <p class="branch-hero__badge reveal">
                @include('partials.icon', ['name' => $hasConstruction ? 'medal' : 'factory', 'size' => 18])
                {{ $branch['badge'] }}
            </p>
            <h1 class="page-hero__title branch-hero__title reveal">{{ $branch['name'] }}</h1>
            <p class="page-hero__text reveal">{{ $branch['intro'] }}</p>
            <p class="branch-hero__address reveal">@include('partials.icon', ['name' => 'map', 'size' => 18]) {{ $branch['address'] }}</p>
            <div class="branch-hero__actions reveal">
                <a class="btn btn--wa" href="{{ $waLink(__('site.whatsapp.message')) }}" target="_blank" rel="noopener">
                    @include('partials.icon', ['name' => 'whatsapp', 'size' => 20]) {{ $branch['contact_label'] }}
                </a>
                <a class="btn btn--ghost" href="#location">@include('partials.icon', ['name' => 'map', 'size' => 20]) الموقع على الخريطة</a>
            </div>
        </div>
    </section>

    {{-- ===== ما يقدمه الفرع ===== --}}
    <section class="section {{ $bg($n++) }}" aria-labelledby="services-title">
        <div class="container">
            <header class="section-head reveal">
                <p class="section-head__kicker">{{ $branch['short'] }}</p>
                <h2 class="section-head__title" id="services-title">ما يقدمه الفرع</h2>
                <p class="section-head__text">{{ __('site.product.wholesale') }}</p>
            </header>
            <div class="services">
                @foreach ($branch['services'] as $service)
                    <article class="service reveal">
                        <span class="service__icon">@include('partials.icon', ['name' => $service['icon'], 'size' => 30])</span>
                        <h3 class="service__title">{{ $service['title'] }}</h3>
                        <p class="service__text">{{ $service['text'] }}</p>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    {{-- ===== معرض الصور ===== --}}
    @if ($hasGallery)
        <section class="section {{ $bg($n++) }}" aria-labelledby="gallery-title">
            <div class="container">
                <header class="section-head reveal">
                    <p class="section-head__kicker">معرض الصور</p>
                    <h2 class="section-head__title" id="gallery-title">جولة في {{ $branch['badge'] }}</h2>
                </header>
                <div class="gallery">
                    @foreach ($branch['gallery'] as $photo)
                        @include('partials.photo-slot', $photo)
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- ===== خدمة الخلط والجرش ===== --}}
    @if ($hasMixing)
        <section class="section {{ $bg($n++) }}" aria-labelledby="mixing-title">
            <div class="container mixing">
                <header class="section-head section-head--start reveal">
                    <p class="section-head__kicker">خدمة خاصة في {{ $branch['short'] }}</p>
                    <h2 class="section-head__title" id="mixing-title">خدمة الخلط والجرش</h2>
                    <p class="section-head__text">هل تريد أن تصنع خلطتك العلفية الخاصة؟ في الفرع خلّاط وجاروشة، تجهّز بهما خلطتك كما تريد.</p>
                    <a class="btn btn--wa mixing__btn" href="{{ $waLink('السلام عليكم، أريد أن أسأل عن خدمة الخلط والجرش في فرع كفرعويد.') }}" target="_blank" rel="noopener">
                        @include('partials.icon', ['name' => 'whatsapp', 'size' => 20]) اسأل عن الخدمة
                    </a>
                </header>
                <div class="mixing__cards">
                    <article class="mixing-card reveal">
                        <span class="mixing-card__art mixing-card__art--grind" aria-hidden="true">@for ($i = 0; $i < 9; $i++)<span></span>@endfor</span>
                        <h3 class="mixing-card__title">الجاروشة</h3>
                        <p class="mixing-card__text">تجرش الحبوب إلى الحجم الذي تريده.</p>
                    </article>
                    <article class="mixing-card reveal">
                        <span class="mixing-card__art mixing-card__art--mix" aria-hidden="true"><span></span><span></span><span></span></span>
                        <h3 class="mixing-card__title">الخلّاط</h3>
                        <p class="mixing-card__text">يخلط مكونات خلطتك معاً حتى تتوزع بالتساوي.</p>
                    </article>
                </div>
            </div>
        </section>
    @endif

    {{-- ===== قيد البناء ===== --}}
    @if ($hasConstruction)
        <section class="section {{ $bg($n++) }}" aria-labelledby="build-title">
            <div class="container">
                <header class="section-head reveal">
                    <p class="section-head__kicker">قيد البناء</p>
                    <h2 class="section-head__title" id="build-title">معمل كفرعويد يُعاد بناؤه</h2>
                    <p class="section-head__text">هنا بدأنا عام 2013، وهنا نعيد بناء معملنا الأول. سنشارك صور تقدّم العمل في هذا القسم.</p>
                </header>
                <div class="build-bar reveal" role="img" aria-label="البناء مستمر">
                    <span class="build-bar__track"><span class="build-bar__fill"></span></span>
                    <span class="build-bar__label">@include('partials.icon', ['name' => 'crane', 'size' => 20]) البناء مستمر</span>
                </div>
                <div class="gallery gallery--build">
                    @foreach ($branch['construction'] as $photo)
                        @include('partials.photo-slot', $photo + ['icon' => 'crane'])
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- ===== الموقع والتواصل ===== --}}
    <section class="section {{ $bg($n++) }} branch-location" id="location" aria-labelledby="location-title">
        <div class="container branch-location__grid">
            <div class="branch-info reveal">
                <h2 class="section-head__title" id="location-title">زورونا</h2>

                <dl class="branch-info__list">
                    <div>
                        <dt>@include('partials.icon', ['name' => 'map', 'size' => 20]) العنوان</dt>
                        <dd>{{ $branch['address'] }}</dd>
                    </div>
                    <div>
                        <dt>@include('partials.icon', ['name' => 'clock', 'size' => 20]) أوقات الدوام</dt>
                        <dd>
                            @if (! empty($branch['hours']))
                                @include('partials.opening-hours', ['hours' => $branch['hours']])
                            @else
                                <span class="todo-text">[سيتم إضافة أوقات الدوام قريباً]</span>
                            @endif
                        </dd>
                    </div>
                    <div>
                        <dt>@include('partials.icon', ['name' => 'phone', 'size' => 20]) أرقام الفرع</dt>
                        <dd>
                            <ul class="branch-phones">
                                @foreach ($phones as $key => $contact)
                                    <li>
                                        <span class="branch-phones__name">{{ $contact['name'] }}</span>
                                        <a href="tel:{{ $contact['phone'] }}" dir="ltr">{{ $contact['phone'] }}</a>
                                    </li>
                                @endforeach
                            </ul>
                        </dd>
                    </div>
                </dl>

                <a class="btn btn--wa branch-info__wa" href="{{ $waLink(__('site.whatsapp.message')) }}" target="_blank" rel="noopener">
                    @include('partials.icon', ['name' => 'whatsapp', 'size' => 20]) راسل {{ $branch['contact_label'] }}
                </a>
            </div>

            <div class="reveal">
                @include('partials.map-embed', ['lat' => $branch['lat'], 'lng' => $branch['lng'], 'title' => $branch['name']])
            </div>
        </div>
    </section>
@endsection
