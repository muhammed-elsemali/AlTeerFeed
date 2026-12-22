<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', __('site.company_full'))</title>
    <meta name="description" content="@yield('description', __('site.meta.home_description'))">
    <meta name="keywords" content="شركة الطير, الطير للأعلاف, علف الطير, أعلاف إدلب, علف أبقار, علف تسمين, معرة مصرين, كفرعويد">
    <meta name="theme-color" content="#082C47">
    <link rel="canonical" href="{{ url()->current() }}">
    <link rel="icon" type="image/svg+xml" href="{{ asset('images/bird-on-light.svg') }}">

    {{-- معاينة الرابط عند مشاركته على واتساب وفيسبوك --}}
    <meta property="og:type" content="website">
    <meta property="og:locale" content="ar_SY">
    <meta property="og:site_name" content="{{ __('site.company_full') }}">
    <meta property="og:title" content="@yield('title', __('site.company_full'))">
    <meta property="og:description" content="@yield('description', __('site.meta.home_description'))">
    <meta property="og:url" content="{{ url()->current() }}">

    {{-- الخطوط: Alexandria للعربي، Michroma لكلمة TEER --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Alexandria:wght@300;400;500;700;800&family=Michroma&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('css/site.css') }}?v={{ filemtime(public_path('css/site.css')) }}">
    @stack('head')

    <script type="application/ld+json">
        {!! json_encode([
            '@'.'context' => 'https://schema.org',
            '@'.'type' => 'Organization',
            'name' => __('site.company_full'),
            'alternateName' => ['الطير للأعلاف', 'علف الطير', 'TEER'],
            'url' => url('/'),
            'foundingDate' => (string) config('teer.founded'),
            'address' => collect(config('teer.branches'))->map(fn ($b) => ['@'.'type' => 'PostalAddress', 'streetAddress' => $b['address'], 'addressCountry' => 'SY'])->values(),
            'telephone' => config('teer.contacts.fahd.phone'),
        ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) !!}
    </script>
    @foreach (config('teer.branches') as $schemaSlug => $schemaBranch)
        @include('partials.branch-schema', ['slug' => $schemaSlug, 'branch' => $schemaBranch])
    @endforeach
</head>
<body class="@yield('body_class')">
    <a class="skip-link" href="#main">تخطَّ إلى المحتوى</a>

    @include('partials.header')

    <main id="main">
        @yield('content')
    </main>

    @include('partials.footer')
    @include('partials.whatsapp', ['waContact' => trim($__env->yieldContent('wa'))])
    @include('partials.shamcash-modal')

    <script src="{{ asset('js/site.js') }}?v={{ filemtime(public_path('js/site.js')) }}" defer></script>
    @stack('scripts')
</body>
</html>
