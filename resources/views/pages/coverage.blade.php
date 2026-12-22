@extends('layouts.app')

@use('App\Models\Governorate')

@php
    $governoratesPhrase = Governorate::countPhrase($governorates->count());
    $nearestMessage = fn (string $place) => 'مرحباً، أنا من '.$place.'. أين أقرب مركز لأعلاف الطير؟';
    // مكان الزبون في الرسالة، بدون تكرار كلمة "منطقة" (منطقة الباب) ولا اسم المحافظة (دمشق في محافظة دمشق)
    $areaPlace = fn (string $area, string $governorate) => match (true) {
        $area === $governorate => 'محافظة '.$governorate,
        str_starts_with($area, 'منطقة ') => $area.' في محافظة '.$governorate,
        default => 'منطقة '.$area.' في محافظة '.$governorate,
    };
    $waFallback = fn (string $text) => 'https://wa.me/'.config('teer.whatsapp.fahd').'?text='.rawurlencode($text);
@endphp

@section('title', __('site.meta.coverage_title'))
@section('description', 'منتجات أعلاف الطير متوفرة في '.$governoratesPhrase.' سورية. اختر محافظتك ومنطقتك، واسألنا على واتساب عن أقرب مركز إليك.')

@section('content')
    @include('partials.page-hero', [
        'title' => 'منتجات الطير في '.$governoratesPhrase.' سورية',
        'crumb' => __('site.nav.coverage'),
        'kicker' => __('site.nav.coverage'),
        'text' => 'اختر محافظتك على الخريطة أو من القائمة، ثم اضغط على منطقتك، ونخبرك على واتساب بأقرب مركز إليك.',
    ])

    <section class="section section--white coverage-page" aria-labelledby="coverage-list-title">
        <div class="container coverage-grid">
            @include('partials.syria-map', ['governorates' => $governorates])

            <div class="coverage-list">
                <h2 class="visually-hidden" id="coverage-list-title">المحافظات ومناطقها</h2>

                @forelse ($governorates as $governorate)
                    @php($inGovernorate = 'محافظة '.$governorate->name)
                    <details class="gov-card reveal" id="{{ $governorate->anchor() }}" name="governorate" data-gov @if ($loop->first) open @endif>
                        <summary class="gov-card__head">
                            <span class="gov-card__pin">@include('partials.icon', ['name' => 'map', 'size' => 22])</span>
                            <span class="gov-card__title">
                                <span class="gov-card__name">{{ $governorate->name }}</span>
                                <span class="gov-card__count">{{ Governorate::countPhrase($governorate->areas->count(), 'منطقة', 'منطقتان', 'مناطق') }}</span>
                            </span>
                            <svg class="gov-card__chevron" viewBox="0 0 24 24" width="22" height="22" aria-hidden="true"><path d="M6 9l6 6 6-6" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"/></svg>
                        </summary>

                        <div class="gov-card__body">
                            <p class="gov-card__hint">اضغط على منطقتك لتسألنا على واتساب:</p>
                            <ul class="area-chips">
                                @foreach ($governorate->areas as $area)
                                    @php($message = $nearestMessage($areaPlace($area->name, $governorate->name)))
                                    <li>
                                        <a class="area-chip" href="{{ $waFallback($message) }}" target="_blank" rel="noopener" data-order="{{ $message }}">
                                            @include('partials.icon', ['name' => 'whatsapp', 'size' => 16]) {{ $area->name }}
                                        </a>
                                    </li>
                                @endforeach
                            </ul>
                            @php($message = $nearestMessage($inGovernorate))
                            <a class="btn btn--wa gov-card__wa" href="{{ $waFallback($message) }}" target="_blank" rel="noopener" data-order="{{ $message }}">
                                @include('partials.icon', ['name' => 'whatsapp', 'size' => 20]) أين أقرب مركز لي؟
                            </a>
                        </div>
                    </details>
                @empty
                    <p class="coverage-empty">قائمة مناطق التغطية قيد التحديث. اسألنا على واتساب عن أقرب مركز إليك.</p>
                @endforelse
            </div>
        </div>
    </section>

    @include('partials.dealer-cta')
@endsection
