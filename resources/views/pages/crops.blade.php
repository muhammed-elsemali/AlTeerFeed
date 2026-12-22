@extends('layouts.app')

@section('title', __('site.meta.crops_title'))
@section('description', 'تجارة المحاصيل بالجملة من الطير للأعلاف: ذرة بلدية وأرجنتيني وبيضاء، شعير، حنطة، عدس، جلبان، فول، كسبة، صويا، نخالة، برسيم. سعر الطن اليوم.')

@php
    $formatUsd = fn ($value) => rtrim(rtrim(number_format((float) $value, 2), '0'), '.');
    $groupIcons = ['grains' => 'wheat', 'legumes' => 'bean', 'meal' => 'sack', 'green' => 'leaf'];
@endphp

@section('content')
    @include('partials.page-hero', [
        'title' => __('site.nav.crops'),
        'kicker' => 'حبوب · بقوليات · كسب · أعلاف خضراء',
        'text' => 'نوفّر المحاصيل والحبوب بالجملة، من طن وما فوق. اختر المادة، واعرف سعر الطن اليوم، واطلبها على واتساب.',
    ])

    <section class="section section--ice crops-page">
        <div class="container">
            <div class="prices-top reveal">
                <p class="prices__updated prices__updated--card">
                    @include('partials.icon', ['name' => 'clock', 'size' => 22])
                    <span>
                        <small>آخر تحديث للأسعار</small>
                        <strong>{{ $updatedAt ?? 'لم تُحدَّث الأسعار بعد' }}</strong>
                    </span>
                </p>
                <nav class="prices-jump" aria-label="أقسام المحاصيل">
                    @foreach ($groups as $key => $items)
                        <a href="#crops-{{ $key }}">{{ \App\Models\PriceItem::GROUPS[$key] }}</a>
                    @endforeach
                </nav>
            </div>

            @forelse ($groups as $key => $items)
                <div class="crops-group" id="crops-{{ $key }}">
                    <h2 class="crops-group__title reveal">
                        <span class="crops-group__icon">@include('partials.icon', ['name' => $groupIcons[$key] ?? 'grain', 'size' => 26])</span>
                        {{ \App\Models\PriceItem::GROUPS[$key] }}
                    </h2>
                    <ul class="crop-cards">
                        @foreach ($items as $item)
                            @php($order = __('site.whatsapp.order', ['item' => $item->name]))
                            <li class="crop-card reveal">
                                <span class="crop-card__icon">@include('partials.icon', ['name' => $item->iconName(), 'size' => 32])</span>
                                <h3 class="crop-card__name">{{ $item->name }}</h3>
                                <p class="crop-card__price">
                                    @if ($item->usd_per_ton !== null)
                                        <strong dir="ltr">${{ $formatUsd($item->usd_per_ton) }}</strong>
                                        <small>للطن</small>
                                        @if ($syp = $item->sypPerTon($rate))
                                            <span class="crop-card__syp">{{ number_format($syp) }} ل.س</span>
                                        @endif
                                    @else
                                        <span class="crop-card__na">السعر: اتصل بنا</span>
                                    @endif
                                </p>
                                <a class="btn btn--wa btn--sm crop-card__btn" href="https://wa.me/{{ config('teer.whatsapp.fahd') }}?text={{ rawurlencode($order) }}"
                                   target="_blank" rel="noopener" data-order="{{ $order }}">
                                    @include('partials.icon', ['name' => 'whatsapp', 'size' => 18]) اطلب
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>
            @empty
                <p class="prices__note">قائمة المحاصيل قيد التحديث. راسلنا على واتساب لمعرفة المتوفر اليوم.</p>
            @endforelse

            <div class="prices-notes reveal">
                <p class="prices__note">{{ __('site.product.wholesale') }} للشراء بالكيس تواصل مع <a href="{{ route('coverage') }}">أقرب مركز</a>.</p>
                <a class="btn btn--blue" href="{{ route('prices') }}">@include('partials.icon', ['name' => 'tag', 'size' => 20]) كل الأسعار</a>
            </div>
        </div>
    </section>
@endsection
