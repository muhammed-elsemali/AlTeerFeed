{{-- رأس الصفحة: الشعار + القائمة --}}
@php
    $links = [
        ['label' => __('site.nav.home'), 'url' => route('home'), 'active' => request()->routeIs('home')],
        ['label' => __('site.nav.about'), 'url' => route('about'), 'active' => request()->routeIs('about')],
        ['label' => __('site.nav.products'), 'url' => route('products.index'), 'active' => request()->routeIs('products.*')],
        ['label' => __('site.nav.crops'), 'url' => route('crops'), 'active' => request()->routeIs('crops')],
        ['label' => __('site.nav.prices'), 'url' => route('prices'), 'active' => request()->routeIs('prices')],
    ];
    $branchLinks = [
        ['label' => 'فرع معرة مصرين', 'url' => route('branches.show', 'maarat-misrin'), 'active' => request()->is('branches/maarat-misrin')],
        ['label' => 'فرع كفرعويد', 'url' => route('branches.show', 'kafr-uwaid'), 'active' => request()->is('branches/kafr-uwaid')],
        ['label' => __('site.nav.coverage'), 'url' => route('coverage'), 'active' => request()->routeIs('coverage')],
    ];
    $branchesActive = collect($branchLinks)->contains('active', true);
    $endLinks = [
        ['label' => __('site.nav.testimonials'), 'url' => route('testimonials.index'), 'active' => request()->routeIs('testimonials.*')],
        ['label' => __('site.nav.contact'), 'url' => route('contact'), 'active' => request()->routeIs('contact')],
    ];
@endphp
<header class="site-header" data-header>
    <div class="container site-header__inner">
        @include('partials.logo', ['dark' => true])

        {{-- زر الدفع عبر شام كاش: ظاهر دائماً، على الكمبيوتر والهاتف --}}
        <button class="pay-btn" type="button" data-pay-open aria-haspopup="dialog" aria-controls="pay-dialog" aria-label="{{ __('site.pay.button') }}">
            @include('partials.icon', ['name' => 'wallet', 'size' => 20])
            <span class="pay-btn__full">{{ __('site.pay.button') }}</span>
            <span class="pay-btn__short" aria-hidden="true">{{ __('site.pay.button_short') }}</span>
        </button>

        <button class="nav-toggle" type="button" aria-expanded="false" aria-controls="site-nav" data-nav-toggle>
            <span class="nav-toggle__bars" aria-hidden="true"></span>
            <span class="visually-hidden">{{ __('site.nav.menu') }}</span>
        </button>

        <nav class="site-nav" id="site-nav" aria-label="{{ __('site.nav.menu') }}" data-nav>
            <ul class="site-nav__list">
                @foreach ($links as $link)
                    <li>
                        <a href="{{ $link['url'] }}" @class(['site-nav__link', 'is-active' => $link['active']]) @if ($link['active']) aria-current="page" @endif>{{ $link['label'] }}</a>
                    </li>
                @endforeach

                <li class="site-nav__drop" data-drop>
                    <button type="button" @class(['site-nav__link', 'site-nav__drop-btn', 'is-active' => $branchesActive]) aria-expanded="false" data-drop-btn>
                        {{ __('site.nav.branches') }}
                        <svg viewBox="0 0 24 24" width="16" height="16" aria-hidden="true"><path d="M6 9l6 6 6-6" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
                    </button>
                    <ul class="site-nav__sub" data-drop-menu>
                        @foreach ($branchLinks as $link)
                            <li><a href="{{ $link['url'] }}" @class(['site-nav__link', 'is-active' => $link['active']]) @if ($link['active']) aria-current="page" @endif>{{ $link['label'] }}</a></li>
                        @endforeach
                    </ul>
                </li>

                @foreach ($endLinks as $link)
                    <li>
                        <a href="{{ $link['url'] }}" @class(['site-nav__link', 'is-active' => $link['active']]) @if ($link['active']) aria-current="page" @endif>{{ $link['label'] }}</a>
                    </li>
                @endforeach
            </ul>
        </nav>
    </div>
</header>
