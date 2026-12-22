{{--
    خريطة سوريا التفاعلية (رسم مبسّط بدون مكتبات خارجية، الأشكال في config/syria_map.php).
    المحافظات التي تصلها منتجاتنا زرقاء، والباقي رمادي فاتح.
    الضغط على محافظة زرقاء يفتح بطاقتها في القائمة.
    $governorates: المحافظات التي فيها مناطق تغطية
--}}
@php
    $map = config('syria_map');
    $covered = $governorates->keyBy('name');
    $project = fn (float $lat, float $lng): array => [round(($lng - 35.45) * 82.1, 1), round((37.45 - $lat) * 100, 1)];

    // مكان كل اسم: [اتجاه النص، إزاحة أفقية، إزاحة عمودية، خارج حدود سوريا؟]
    // أسماء المحافظات الساحلية والجنوبية الغربية تُكتب خارج الحدود حتى لا تزدحم
    $labelPlace = [
        'دمشق' => ['start', 13, 9, false], 'ريف دمشق' => ['start', 16, -14, false], 'السويداء' => ['middle', 8, 14, false],
        'إدلب' => ['end', -12, 10, false], 'حلب' => ['middle', 6, -6, false], 'حمص' => ['middle', 8, 22, false],
        'اللاذقية' => ['end', -10, 5, true], 'طرطوس' => ['end', -10, 5, true],
        'القنيطرة' => ['end', -10, 5, true], 'درعا' => ['end', -8, 14, true],
    ];
@endphp
<figure class="syria-map reveal" data-syria-map>
    <svg viewBox="-62 0 652 520" role="group" aria-labelledby="map-caption" direction="ltr">
        <defs>
            <pattern id="map-grid" width="24" height="24" patternUnits="userSpaceOnUse">
                <path d="M24 0H0V24" fill="none" stroke="#D6E9F5" stroke-width="1"/>
            </pattern>
        </defs>
        <rect x="-62" width="652" height="520" fill="url(#map-grid)"/>

        {{-- المحافظات --}}
        @foreach ($map['regions'] as $name => $path)
            @if ($covered->has($name))
                <a href="#{{ $covered[$name]->anchor() }}" class="syria-map__region is-covered" data-gov-link="{{ $covered[$name]->anchor() }}">
                    <title>{{ $name }}</title>
                    <path d="{{ $path }}"/>
                </a>
            @else
                <path class="syria-map__region" d="{{ $path }}"><title>{{ $name }}</title></path>
            @endif
        @endforeach

        {{-- دمشق: دائرة صغيرة فوق ريف دمشق --}}
        @php($damascus = $map['damascus'])
        @if ($covered->has('دمشق'))
            <a href="#{{ $covered['دمشق']->anchor() }}" class="syria-map__region is-covered syria-map__city" data-gov-link="{{ $covered['دمشق']->anchor() }}">
                <title>دمشق</title>
                <circle cx="{{ $damascus['x'] }}" cy="{{ $damascus['y'] }}" r="{{ $damascus['r'] }}"/>
            </a>
        @else
            <circle class="syria-map__region syria-map__city" cx="{{ $damascus['x'] }}" cy="{{ $damascus['y'] }}" r="{{ $damascus['r'] }}"/>
        @endif

        <path class="syria-map__borders" d="{{ $map['borders'] }}"/>
        <polygon class="syria-map__outline" points="{{ $map['outline'] }}"/>

        {{-- أسماء المحافظات --}}
        @foreach ($map['labels'] as $name => [$x, $y])
            @php([$anchor, $dx, $dy, $outside] = $labelPlace[$name] ?? ['middle', 0, 6, false])
            <text @class(['syria-map__label', 'is-covered' => $covered->has($name), 'is-outside' => $outside]) x="{{ $x + $dx }}" y="{{ $y + $dy }}" text-anchor="{{ $anchor }}" aria-hidden="true">{{ $name }}</text>
        @endforeach

        {{-- الفرعان --}}
        @foreach (config('teer.branches') as $slug => $branch)
            @php([$x, $y] = $project($branch['lat'], $branch['lng']))
            <a href="{{ route('branches.show', $slug) }}" class="syria-map__branch">
                <title>{{ $branch['name'] }}</title>
                <circle cx="{{ $x }}" cy="{{ $y }}" r="9" class="syria-map__branch-ring"/>
                <circle cx="{{ $x }}" cy="{{ $y }}" r="4.5"/>
            </a>
        @endforeach
    </svg>
    <figcaption id="map-caption" class="syria-map__legend">
        <span><i class="syria-map__key syria-map__key--covered"></i> تصلها منتجاتنا</span>
        <span><i class="syria-map__key syria-map__key--other"></i> محافظات أخرى</span>
        <span><i class="syria-map__key syria-map__key--branch"></i> فروعنا</span>
    </figcaption>
</figure>
