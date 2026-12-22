{{-- رأس الصفحات الداخلية: عنوان + وصف + مسار التنقل --}}
<section class="page-hero">
    <div class="page-hero__bg" aria-hidden="true">
        <span class="hero__glow hero__glow--a"></span>
        <span class="hero__shard hero__shard--1"></span>
        <span class="hero__shard hero__shard--3"></span>
    </div>
    <div class="container">
        <nav class="crumbs reveal" aria-label="مسار التنقل">
            <a href="{{ route('home') }}">{{ __('site.nav.home') }}</a>
            @foreach ($crumbs ?? [] as $label => $url)
                <span aria-hidden="true">‹</span><a href="{{ $url }}">{{ $label }}</a>
            @endforeach
            <span aria-hidden="true">‹</span><span aria-current="page">{{ $crumb ?? $title }}</span>
        </nav>
        @isset($kicker)<p class="hero__kicker reveal">{{ $kicker }}</p>@endisset
        <h1 class="page-hero__title reveal">{{ $title }}</h1>
        @isset($text)<p class="page-hero__text reveal">{{ $text }}</p>@endisset
    </div>
</section>
