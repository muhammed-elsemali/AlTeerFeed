@extends('layouts.app')

@section('title', __('site.meta.contact_title'))
@section('description', 'تواصل مع شركة الطير للأعلاف: أرقام وواتساب فرع معرة مصرين وفرع كفرعويد، العناوين على خرائط جوجل، ورقم المحاسب الرئيسي.')

@php
    $digits = fn (string $phone) => preg_replace('/\D/', '', $phone);
    $waText = rawurlencode(__('site.whatsapp.message'));
    $marwan = config('teer.contacts.marwan');
    $accountant = config('teer.contacts.accountant');
@endphp

@section('content')
    @include('partials.page-hero', [
        'title' => __('site.nav.contact'),
        'kicker' => 'نحن هنا لخدمتك',
        'text' => 'اختر الفرع الأقرب إليك، وراسلنا على واتساب أو اتصل بنا مباشرة.',
    ])

    {{-- ===== بطاقة لكل فرع ===== --}}
    <section class="section section--white" aria-label="فروعنا">
        <div class="container contact-branches">
            @foreach ($branches as $slug => $branch)
                <article class="contact-branch reveal">
                    <div class="contact-branch__info">
                        <span class="branch-card__badge contact-branch__badge">{{ $branch['badge'] }}</span>
                        <h2 class="contact-branch__title"><a href="{{ route('branches.show', $slug) }}">{{ $branch['name'] }}</a></h2>
                        <p class="contact-branch__address">@include('partials.icon', ['name' => 'map', 'size' => 20]) {{ $branch['address'] }}</p>
                        @if (! empty($branch['hours']))
                            <p class="contact-branch__hours">@include('partials.icon', ['name' => 'clock', 'size' => 20]) @include('partials.opening-hours', ['hours' => $branch['hours']])</p>
                        @endif

                        <ul class="contact-people">
                            @foreach ($branch['contacts'] as $contact)
                                <li class="contact-person">
                                    <span class="contact-person__who">
                                        <strong>{{ $contact['name'] }}</strong>
                                        <a href="tel:{{ $contact['phone'] }}" dir="ltr">{{ $contact['phone'] }}</a>
                                    </span>
                                    <a class="btn btn--wa btn--sm" href="https://wa.me/{{ $digits($contact['phone']) }}?text={{ $waText }}" target="_blank" rel="noopener" aria-label="واتساب {{ $contact['name'] }}">
                                        @include('partials.icon', ['name' => 'whatsapp', 'size' => 18]) واتساب
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                    @include('partials.map-embed', ['lat' => $branch['lat'], 'lng' => $branch['lng'], 'title' => $branch['name']])
                </article>
            @endforeach
        </div>
    </section>

    {{-- ===== الإدارة والمحاسب والفيسبوك والدفع ===== --}}
    <section class="section section--ice" aria-labelledby="more-title">
        <div class="container">
            <h2 class="visually-hidden" id="more-title">أرقام أخرى</h2>
            <div class="contact-extra">
                <div class="contact-mini reveal">
                    <span class="contact-mini__icon">@include('partials.icon', ['name' => 'medal', 'size' => 26])</span>
                    <h3 class="contact-mini__title">{{ $marwan['name'] }}</h3>
                    <a class="contact-mini__phone" href="tel:{{ $marwan['phone'] }}" dir="ltr">{{ $marwan['phone'] }}</a>
                </div>

                <div class="contact-mini reveal">
                    <span class="contact-mini__icon">@include('partials.icon', ['name' => 'scale', 'size' => 26])</span>
                    <h3 class="contact-mini__title">{{ $accountant['role'] }}</h3>
                    <a class="contact-mini__phone" href="tel:{{ $accountant['phone'] }}" dir="ltr">{{ $accountant['phone'] }}</a>
                </div>

                @if (config('teer.facebook'))
                    <a class="contact-mini contact-mini--link reveal" href="{{ config('teer.facebook') }}" target="_blank" rel="noopener">
                        <span class="contact-mini__icon contact-mini__icon--fb">
                            <svg viewBox="0 0 24 24" width="26" height="26" aria-hidden="true"><path fill="currentColor" d="M14 8V6.5c0-.7.5-1 1-1h2V2h-3c-2.8 0-4 2-4 4.3V8H8v3.5h2V22h4V11.5h2.7L17 8h-3Z"/></svg>
                        </span>
                        <h3 class="contact-mini__title">صفحتنا على فيسبوك</h3>
                        <span class="contact-mini__more">تابعونا @include('partials.icon', ['name' => 'arrow', 'size' => 16])</span>
                    </a>
                @endif

                <button class="contact-mini contact-mini--link contact-mini--pay reveal" type="button" data-pay-open aria-haspopup="dialog" aria-controls="pay-dialog">
                    <span class="contact-mini__icon">@include('partials.icon', ['name' => 'wallet', 'size' => 26])</span>
                    <span class="contact-mini__title">{{ __('site.pay.button') }}</span>
                    <span class="contact-mini__more">رمز الدفع ورقم الحساب @include('partials.icon', ['name' => 'arrow', 'size' => 16])</span>
                </button>
            </div>
        </div>
    </section>
@endsection
