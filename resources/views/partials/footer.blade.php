{{-- التذييل: 4 أعمدة على الكمبيوتر، وتحت بعضها على الهاتف --}}
<footer class="site-footer">
    <div class="container site-footer__grid">

        {{-- 1) الشعار والتعريف --}}
        <div class="site-footer__col site-footer__brand">
            @include('partials.logo', ['dark' => true])
            <p class="site-footer__slogan">{{ __('site.slogan') }}</p>
            <p class="site-footer__about">{{ __('site.footer.about') }}</p>
        </div>

        {{-- 2) روابط سريعة --}}
        <div class="site-footer__col">
            <h2 class="site-footer__title">روابط سريعة</h2>
            <ul class="site-footer__list">
                <li><a href="{{ route('about') }}">{{ __('site.nav.about') }}</a></li>
                <li><a href="{{ route('products.index') }}">{{ __('site.nav.products') }}</a></li>
                <li><a href="{{ route('crops') }}">{{ __('site.nav.crops') }}</a></li>
                <li><a href="{{ route('prices') }}">{{ __('site.nav.prices') }}</a></li>
                <li><a href="{{ route('coverage') }}">{{ __('site.nav.coverage') }}</a></li>
                <li><a href="{{ route('testimonials.index') }}">{{ __('site.nav.testimonials') }}</a></li>
                <li><a href="{{ route('contact') }}">{{ __('site.nav.contact') }}</a></li>
            </ul>
        </div>

        {{-- 3) فروعنا --}}
        <div class="site-footer__col">
            <h2 class="site-footer__title">فروعنا</h2>
            <ul class="site-footer__list site-footer__list--spaced">
                @foreach (config('teer.branches') as $slug => $branch)
                    <li class="site-footer__branch">
                        <a class="site-footer__branch-name" href="{{ route('branches.show', $slug) }}">{{ $branch['name'] }}</a>
                        <span class="site-footer__muted">{{ $branch['address'] }}</span>
                        @if (! empty($branch['hours']))
                            @include('partials.opening-hours', ['hours' => $branch['hours'], 'compact' => true])
                        @endif
                        <a class="site-footer__map" href="https://www.google.com/maps?q={{ $branch['lat'] }},{{ $branch['lng'] }}" target="_blank" rel="noopener">
                            @include('partials.icon', ['name' => 'map', 'size' => 16]) افتح على خرائط جوجل
                        </a>
                    </li>
                @endforeach
            </ul>
        </div>

        {{-- 4) تواصل معنا --}}
        <div class="site-footer__col">
            <h2 class="site-footer__title">{{ __('site.nav.contact') }}</h2>
            <ul class="site-footer__list site-footer__list--spaced">
                @foreach (['fahd', 'ahmad', 'omar', 'accountant'] as $key)
                    @php($contact = config("teer.contacts.$key"))
                    <li class="site-footer__contact">
                        <a class="site-footer__wa" href="https://wa.me/{{ preg_replace('/\D/', '', $contact['phone']) }}" target="_blank" rel="noopener" aria-label="واتساب {{ $contact['name'] }}">
                            @include('partials.icon', ['name' => 'whatsapp', 'size' => 18])
                        </a>
                        <span>
                            <a href="tel:{{ $contact['phone'] }}" dir="ltr" class="site-footer__phone">{{ $contact['phone'] }}</a>
                            <span class="site-footer__muted">{{ $contact['name'] }} — {{ $contact['role'] }}</span>
                        </span>
                    </li>
                @endforeach
            </ul>
            @if (config('teer.facebook'))
                <a class="site-footer__social" href="{{ config('teer.facebook') }}" target="_blank" rel="noopener" aria-label="صفحتنا على فيسبوك">
                    <svg viewBox="0 0 24 24" width="20" height="20" aria-hidden="true"><path fill="currentColor" d="M14 8V6.5c0-.7.5-1 1-1h2V2h-3c-2.8 0-4 2-4 4.3V8H8v3.5h2V22h4V11.5h2.7L17 8h-3Z"/></svg>
                </a>
            @endif
        </div>
    </div>

    <div class="site-footer__bottom">
        <div class="container site-footer__bottom-inner">
            <p>© {{ date('Y') }} {{ __('site.company_full') }} — {{ __('site.footer.rights') }}</p>
            <p dir="ltr" class="site-footer__since">TEER · SINCE {{ config('teer.founded') }}</p>
        </div>
    </div>
</footer>
