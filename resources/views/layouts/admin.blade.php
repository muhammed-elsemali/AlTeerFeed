<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <meta name="theme-color" content="#082C47">
    <title>@yield('title') | لوحة تحكم الطير</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('images/bird-on-light.svg') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Alexandria:wght@400;500;700;800&family=Michroma&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/site.css') }}?v={{ filemtime(public_path('css/site.css')) }}">
</head>
<body class="admin">
    @auth
        <header class="admin-bar">
            <div class="admin-wrap admin-bar__inner">
                @include('partials.logo', ['dark' => true])
                <div class="admin-bar__actions">
                    <a class="admin-bar__link" href="{{ route('prices') }}" target="_blank" rel="noopener">عرض الموقع</a>
                    <form method="POST" action="{{ route('admin.logout') }}">
                        @csrf
                        <button class="admin-bar__link" type="submit">خروج</button>
                    </form>
                </div>
            </div>
            <nav class="admin-wrap admin-tabs" aria-label="أقسام لوحة التحكم">
                <a href="{{ route('admin.prices') }}" @if (request()->routeIs('admin.prices')) aria-current="page" @endif>الأسعار</a>
                <a href="{{ route('admin.coverage') }}" @if (request()->routeIs('admin.coverage')) aria-current="page" @endif>المناطق</a>
                @php($pendingReviews = \App\Models\Testimonial::query()->where('is_approved', false)->count())
                <a href="{{ route('admin.testimonials') }}" @if (request()->routeIs('admin.testimonials')) aria-current="page" @endif>
                    الآراء @if ($pendingReviews)<span class="admin-tabs__badge">{{ $pendingReviews }}</span>@endif
                </a>
            </nav>
        </header>
    @endauth

    <main class="admin-main">
        @yield('content')
    </main>

    @stack('scripts')
</body>
</html>
