@extends('layouts.app')

@section('title', __('site.meta.prices_title'))
@section('description', 'أسعار علف الطير والمحاصيل اليوم للطن، بالدولار والليرة السورية: ذرة، شعير، حنطة، عدس، فول، صويا، نخالة، برسيم. تُحدَّث يومياً.')

@section('content')
    @include('partials.page-hero', [
        'title' => __('site.nav.prices'),
        'kicker' => 'تُحدَّث يومياً',
        'text' => 'سعر الطن الواحد بالدولار، وبالليرة السورية حسب سعر صرف اليوم.',
    ])

    <section class="section section--ice prices-page">
        <div class="container">
            <div class="prices-top reveal">
                <p class="prices__updated prices__updated--card">
                    @include('partials.icon', ['name' => 'clock', 'size' => 22])
                    <span>
                        <small>آخر تحديث</small>
                        <strong>{{ $updatedAt ?? 'لم تُحدَّث الأسعار بعد' }}</strong>
                    </span>
                </p>

                {{-- أزرار للقفز السريع إلى كل قسم (مفيدة جداً على الهاتف) --}}
                <nav class="prices-jump" aria-label="أقسام الأسعار">
                    @foreach (\App\Models\PriceItem::GROUPS as $key => $label)
                        @if ($groups->has($key))
                            <a href="#group-{{ $key }}">{{ $label }}</a>
                        @endif
                    @endforeach
                </nav>
            </div>

            <div class="prices-groups">
                @foreach (\App\Models\PriceItem::GROUPS as $key => $label)
                    @if ($groups->has($key))
                        <div class="prices-group reveal" id="group-{{ $key }}">
                            @include('partials.price-table', ['items' => $groups[$key], 'rate' => $rate, 'caption' => $label])
                        </div>
                    @endif
                @endforeach
            </div>

            <div class="prices-notes reveal">
                <p class="prices__note">
                    البيع في فروعنا بالجملة فقط، من طن وما فوق.
                    للشراء بالكيس تواصل مع <a href="{{ route('coverage') }}">أقرب مركز</a>.
                </p>
                @include('partials.shamcash-note')
            </div>
        </div>
    </section>
@endsection
