{{--
    كيس العلف: إذا وُجدت صورة حقيقية للكيس في public/images/products/{slug}.jpg (أو png أو webp)
    تظهر داخل إطار بزوايا دائرية، وإلا يظهر الكيس المرسوم بلون المنتج.
--}}
@php
    $photo = collect(['jpg', 'jpeg', 'png', 'webp'])
        ->map(fn (string $ext) => 'images/products/'.$slug.'.'.$ext)
        ->first(fn (string $path) => file_exists(public_path($path)));
@endphp
@if ($photo)
    <figure @class(['bag-photo', $size ?? null]) style="--bag: {{ $product['color'] }}">
        @include('partials.picture', [
            'src' => $photo,
            'alt' => 'كيس '.$product['name'].' الحقيقي',
            'sizes' => ($size ?? null) === 'bag--lg' ? '(min-width: 900px) 320px, 72vw' : '190px',
            'eager' => ($size ?? null) === 'bag--lg',
        ])
    </figure>
@else
    <div class="bag {{ $size ?? '' }}" style="--bag: {{ $product['color'] }}; --bag-ink: {{ $product['ink'] ?? '#FFFFFF' }}" data-tilt>
        <div class="bag__body" data-tilt-inner role="img" aria-label="كيس {{ $product['name'] }}">
            <span class="bag__seam" aria-hidden="true"></span>
            <img class="bag__bird" src="{{ asset('images/bird-on-light.svg') }}" alt="" width="90" height="60">
            <span class="bag__teer" dir="ltr">TEER</span>
            <span class="bag__name">{{ $product['name'] }}</span>
            <span class="bag__tag">{{ $product['tag'] }}</span>
            @if (! empty($product['bag_weight']))
                <span class="bag__weight">{{ $product['bag_weight'] }}</span>
            @endif
            <span class="bag__shine" aria-hidden="true"></span>
        </div>
        <span class="bag__shadow" aria-hidden="true"></span>
    </div>
@endif
