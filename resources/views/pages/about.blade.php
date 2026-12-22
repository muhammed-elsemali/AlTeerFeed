@extends('layouts.app')

@section('title', __('site.meta.about_title'))
@section('description', 'قصة شركة الطير للأعلاف: من تجارة الأعلاف إلى أول معمل في كفرعويد عام 2013، ثم فرع معرة مصرين عام 2020، والعودة لإعادة بناء معمل كفرعويد عام 2025.')

@section('content')
    @include('partials.page-hero', [
        'title' => __('site.nav.about'),
        'kicker' => __('site.slogan'),
        'text' => 'من تجارة الأعلاف إلى معمل يصنع علفاً يثق به المربون في كل سوريا. هذه قصتنا.',
    ])

    {{-- ===== القصة ===== --}}
    <section class="section section--white" aria-labelledby="story-title">
        <div class="container about-story">
            <header class="section-head reveal">
                <p class="section-head__kicker">قصتنا</p>
                <h2 class="section-head__title" id="story-title">من التجارة إلى التصنيع</h2>
                <p class="section-head__text">
                    بدأ العمل في تجارة الأعلاف، ثم افتُتح أول معمل للشركة في كفرعويد بجبل الزاوية عام 2013.
                    عام 2020 اضطرتنا ظروف الحرب للانتقال، فافتتحنا فرع معرة مصرين وأصبح المركز الرئيسي.
                    وعام 2025 عدنا إلى جبل الزاوية، وبدأنا إعادة بناء معملنا الأول.
                </p>
            </header>

            {{-- خط زمني كبير: الخط يمتلئ مع التمرير --}}
            <div class="story-line" data-story-line>
                <span class="story-line__track" aria-hidden="true"><span class="story-line__fill"></span></span>
                <ol class="story-line__list">
                @foreach (config('teer.story') as $step)
                    <li class="story-line__item reveal">
                        <span class="story-line__dot" aria-hidden="true"></span>
                        <div class="story-line__card">
                            <span class="story-line__year">{{ $step['year'] }}</span>
                            <h3 class="story-line__title">{{ $step['title'] }}</h3>
                            <p class="story-line__text">{{ $step['text'] }}</p>
                        </div>
                    </li>
                @endforeach
                </ol>
            </div>
        </div>
    </section>

    {{-- ===== الأرقام ===== --}}
    <section class="section section--ice about-stats" aria-label="الطير للأعلاف بالأرقام">
        <div class="container stats__grid about-stats__grid">
            <div class="stat reveal">
                <span class="stat__num" data-count="{{ config('teer.founded') }}" data-count-from="1990">{{ config('teer.founded') }}</span>
                <span class="stat__label">منذ</span>
            </div>
            <div class="stat reveal">
                <span class="stat__num"><span aria-hidden="true">+</span><span data-count="{{ config('teer.experience_years') }}">{{ config('teer.experience_years') }}</span></span>
                <span class="stat__label">{{ __('site.stats.years') }}</span>
            </div>
            <div class="stat reveal">
                <span class="stat__num" data-count="2">2</span>
                <span class="stat__label">فرعان: معرة مصرين وكفرعويد</span>
            </div>
            <div class="stat reveal">
                <span class="stat__num" data-count="{{ $governoratesCount }}">{{ $governoratesCount }}</span>
                <span class="stat__label"><a href="{{ route('coverage') }}">{{ $governoratesCount > 10 ? 'محافظة' : 'محافظات' }} سورية تصلها منتجاتنا</a></span>
            </div>
        </div>
    </section>

    {{-- ===== قيمنا ===== --}}
    <section class="section section--white" aria-labelledby="values-title">
        <div class="container">
            <header class="section-head reveal">
                <p class="section-head__kicker">قيمنا</p>
                <h2 class="section-head__title" id="values-title">{{ __('site.slogan') }}</h2>
            </header>
            <div class="values">
                @foreach (config('teer.values') as $value)
                    <article class="value reveal">
                        <span class="value__icon">@include('partials.icon', ['name' => $value['icon'], 'size' => 34])</span>
                        <h3 class="value__word">{{ $value['word'] }}</h3>
                        <p class="value__text">{{ $value['text'] }}</p>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    {{-- ===== صور المعمل والفريق ===== --}}
    <section class="section section--ice" aria-labelledby="photos-title">
        <div class="container">
            <header class="section-head reveal">
                <p class="section-head__kicker">من داخل الطير</p>
                <h2 class="section-head__title" id="photos-title">المعمل والفريق</h2>
            </header>
            <div class="gallery gallery--build">
                @foreach (config('teer.about_gallery') as $photo)
                    @include('partials.photo-slot', $photo + ['folder' => 'about'])
                @endforeach
            </div>
            <div class="section-actions reveal">
                <a class="btn btn--blue" href="{{ route('branches.show', 'maarat-misrin') }}">زوروا المعمل الرئيسي</a>
            </div>
        </div>
    </section>

    @include('partials.dealer-cta', ['sectionClass' => 'section--white'])
@endsection
