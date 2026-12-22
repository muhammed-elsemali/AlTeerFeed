{{-- الشعار الأفقي: الطائر + TEER + الطير للأعلاف. $dark = true عندما تكون الخلفية داكنة --}}
@php($dark = $dark ?? true)
<a href="{{ route('home') }}" class="logo {{ $dark ? 'logo--on-dark' : 'logo--on-light' }}" aria-label="{{ __('site.company') }} — {{ __('site.nav.home') }}">
    <img class="logo__bird" src="{{ asset($dark ? 'images/bird-on-dark.svg' : 'images/bird-on-light.svg') }}" alt="" width="64" height="42">
    <span class="logo__text">
        <span class="logo__teer" dir="ltr">TEER</span>
        <span class="logo__name">{{ __('site.company') }}</span>
    </span>
</a>
