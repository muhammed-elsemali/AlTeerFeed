@extends('layouts.app')

@section('title', __('site.meta.home_title'))

@section('content')

    {{-- ===== الواجهة (Hero) ===== --}}
    <section class="hero hero--photo" aria-labelledby="hero-title">
        <div class="hero__bg" aria-hidden="true">
            {{-- صورة المعمل الحقيقية: واضحة في الأعلى، وتغمق تدريجياً في الأسفل خلف النص فقط --}}
            <div class="hero__photo">
                @include('partials.picture', ['src' => 'images/hero-factory.jpg', 'alt' => '', 'eager' => true, 'sizes' => '(max-width: 899px) 160vw, 100vw'])
            </div>
        </div>

        <div class="container hero__inner">
            <div class="hero__content">
                <p class="hero__kicker reveal">{{ __('site.hero.kicker') }}</p>
                <h1 class="hero__title reveal" id="hero-title">{{ __('site.hero.title') }}</h1>
                <p class="hero__text reveal">{{ __('site.hero.text') }}</p>
                <div class="hero__actions reveal">
                    <a class="btn btn--gold" href="{{ route('products.index') }}">{{ __('site.hero.cta_products') }}</a>
                    <a class="btn btn--ghost" href="{{ route('prices') }}">{{ __('site.hero.cta_prices') }}</a>
                </div>
            </div>

            {{-- الطائر ثلاثي الأبعاد: يميل مع حركة الفأرة --}}
            <div class="hero__visual reveal" data-tilt>
                <div class="hero__ring" aria-hidden="true"></div>
                <div class="hero__brand" data-tilt-inner>
                    <img class="hero__bird" src="{{ asset('images/bird-on-dark.svg') }}" alt="{{ __('site.company') }}" width="320" height="210">
                    <span class="hero__teer" dir="ltr">TEER</span>
                    <span class="hero__slogan">{{ __('site.slogan') }}</span>
                </div>
            </div>
        </div>

        <a class="hero__scroll" href="#stats">
            <span>{{ __('site.hero.scroll') }}</span>
            <svg viewBox="0 0 24 24" width="20" height="20" aria-hidden="true"><path d="M6 9l6 6 6-6" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
        </a>
    </section>

    {{-- ===== أرقام متحركة (خلفية ثلجية) ===== --}}
    <section class="stats" id="stats" aria-label="{{ __('site.company') }} بالأرقام">
        <div class="container stats__grid">
            <div class="stat reveal">
                <span class="stat__num" data-count="{{ config('teer.founded') }}" data-count-from="1990">{{ config('teer.founded') }}</span>
                <span class="stat__label">{{ __('site.stats.founded') }}</span>
            </div>
            <div class="stat reveal">
                <span class="stat__num"><span aria-hidden="true">+</span><span data-count="{{ config('teer.experience_years') }}">{{ config('teer.experience_years') }}</span></span>
                <span class="stat__label">{{ __('site.stats.years') }}</span>
            </div>
            <div class="stat reveal">
                <span class="stat__num" data-count="2">2</span>
                <span class="stat__label">{{ __('site.stats.branches') }}</span>
            </div>
            <div class="stat reveal">
                <span class="stat__num stat__num--text">{{ __('site.stats.animals') }}</span>
                <span class="stat__label">{{ __('site.stats.animals_label') }}</span>
            </div>
        </div>
    </section>

    {{-- ===== 1) لماذا أعلاف الطير؟ (أبيض) ===== --}}
    <section class="section section--white" aria-labelledby="why-title">
        <div class="container">
            <header class="section-head reveal">
                <p class="section-head__kicker">لماذا نحن</p>
                <h2 class="section-head__title" id="why-title">لماذا أعلاف الطير؟</h2>
                <p class="section-head__text">خمسة أسباب تجعل المربين يعودون إلينا موسماً بعد موسم.</p>
            </header>
            <div class="features">
                @foreach (config('teer.features') as $feature)
                    <article class="feature reveal">
                        <span class="feature__icon">@include('partials.icon', ['name' => $feature['icon'], 'size' => 30])</span>
                        <h3 class="feature__title">{{ str_replace(':governorates', $governoratesPhrase, $feature['title']) }}</h3>
                        <p class="feature__text">{{ $feature['text'] }}</p>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    {{-- ===== 2) منتجاتنا (ثلجي) ===== --}}
    <section class="section section--ice" aria-labelledby="products-title">
        <div class="container">
            <header class="section-head reveal">
                <p class="section-head__kicker">{{ __('site.nav.products') }}</p>
                <h2 class="section-head__title" id="products-title">علف لكل حيوان، ولون لكل منتج</h2>
                <p class="section-head__text">أعلاف للأبقار والأغنام والدواجن، مصنوعة في معملنا من مواد خام مختارة.</p>
            </header>
            <div class="product-cards">
                @foreach (config('teer.products') as $slug => $product)
                    @include('partials.product-card')
                @endforeach

                {{-- علف الأسماك: قريباً --}}
                @include('partials.product-card-soon')
            </div>
        </div>
    </section>

    {{-- ===== 3) أسعار اليوم (أبيض) ===== --}}
    <section class="section section--white" aria-labelledby="prices-title">
        <div class="container home-prices">
            <header class="section-head section-head--start reveal">
                <p class="section-head__kicker">تُحدَّث يومياً</p>
                <h2 class="section-head__title" id="prices-title">{{ __('site.nav.prices') }}</h2>
                <p class="section-head__text">أسعار الطن الواحد، بالدولار والليرة السورية.</p>
                <p class="prices__updated">
                    @include('partials.icon', ['name' => 'clock', 'size' => 20])
                    آخر تحديث: {{ $updatedAt ?? 'قريباً' }}
                </p>
                <a class="btn btn--blue" href="{{ route('prices') }}">كل الأسعار @include('partials.icon', ['name' => 'arrow', 'size' => 18])</a>
            </header>
            <div class="reveal">
                @include('partials.price-table', ['items' => $priceItems, 'rate' => $rate])
                <p class="prices__note">البيع في فروعنا بالجملة فقط، من طن وما فوق.</p>
                @include('partials.shamcash-note')
            </div>
        </div>
    </section>

    {{-- ===== 4) قصتنا باختصار (ثلجي) ===== --}}
    <section class="section section--ice" aria-labelledby="story-title">
        <div class="container">
            <header class="section-head reveal">
                <p class="section-head__kicker">قصتنا</p>
                <h2 class="section-head__title" id="story-title">من جبل الزاوية بدأنا، وإليه عدنا</h2>
            </header>
            <ol class="timeline">
                @foreach (collect(config('teer.story'))->filter(fn ($step) => is_numeric($step['year'])) as $step)
                    <li class="timeline__item reveal">
                        <span class="timeline__year">{{ $step['year'] }}</span>
                        <span class="timeline__dot" aria-hidden="true"></span>
                        <div class="timeline__card">
                            <h3 class="timeline__title">{{ $step['title'] }}</h3>
                            <p class="timeline__text">{{ $step['text'] }}</p>
                        </div>
                    </li>
                @endforeach
            </ol>
            <div class="section-actions reveal">
                <a class="btn btn--blue" href="{{ route('about') }}">اقرأ قصتنا @include('partials.icon', ['name' => 'arrow', 'size' => 18])</a>
            </div>
        </div>
    </section>

    {{-- ===== 5) فروعنا (أبيض) ===== --}}
    <section class="section section--white" aria-labelledby="branches-title">
        <div class="container">
            <header class="section-head reveal">
                <p class="section-head__kicker">{{ __('site.nav.branches') }}</p>
                <h2 class="section-head__title" id="branches-title">زورونا في فروعنا</h2>
                <p class="section-head__text">البيع في الفروع بالجملة، من طن وما فوق.</p>
            </header>
            <div class="branch-cards">
                @foreach (config('teer.branches') as $slug => $branch)
                    <article class="branch-card reveal">
                        <div class="branch-card__top">
                            <span class="branch-card__icon">@include('partials.icon', ['name' => ! empty($branch['construction']) ? 'crane' : 'factory', 'size' => 28])</span>
                            <div>
                                <span class="branch-card__badge">{{ $branch['badge'] }}</span>
                                <h3 class="branch-card__title"><a href="{{ route('branches.show', $slug) }}">{{ $branch['name'] }}</a></h3>
                            </div>
                        </div>
                        <p class="branch-card__address">@include('partials.icon', ['name' => 'map', 'size' => 18]) {{ $branch['address'] }}</p>
                        <div class="branch-card__actions">
                            <a class="btn btn--outline btn--sm" href="https://www.google.com/maps?q={{ $branch['lat'] }},{{ $branch['lng'] }}" target="_blank" rel="noopener">
                                @include('partials.icon', ['name' => 'map', 'size' => 18]) خرائط جوجل
                            </a>
                            <a class="btn btn--wa btn--sm" href="https://wa.me/{{ config('teer.whatsapp.'.$branch['whatsapp']) }}?text={{ rawurlencode(__('site.whatsapp.message')) }}" target="_blank" rel="noopener">
                                @include('partials.icon', ['name' => 'whatsapp', 'size' => 18]) {{ $branch['contact_label'] }}
                            </a>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    {{-- ===== 6) آراء المربين: يظهر فقط عند وجود آراء حقيقية موافق عليها ===== --}}
    @if ($testimonials->isNotEmpty())
        <section class="section section--ice" aria-labelledby="reviews-title">
            <div class="container">
                <header class="section-head reveal">
                    <p class="section-head__kicker">{{ __('site.nav.testimonials') }}</p>
                    <h2 class="section-head__title" id="reviews-title">ماذا يقول المربون عنا؟</h2>
                </header>
                <div class="reviews">
                    @foreach ($testimonials as $testimonial)
                        @include('partials.review')
                    @endforeach
                </div>
                <div class="section-actions reveal">
                    <a class="btn btn--blue" href="{{ route('testimonials.index') }}">كل الآراء</a>
                </div>
            </div>
        </section>
    @endif

    {{-- ===== 7) كن وكيلاً ===== --}}
    @include('partials.dealer-cta', ['sectionClass' => $testimonials->isNotEmpty() ? 'section--white' : 'section--ice'])

@endsection
