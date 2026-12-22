{{-- بطاقة منتج (الرئيسية، منتجاتنا، منتجات أخرى). $slug و $product من config/teer.php --}}
<article class="product-card reveal" style="--bag: {{ $product['color'] }}">
    <div class="product-card__visual">
        @include('partials.bag', ['slug' => $slug, 'product' => $product, 'size' => 'bag--sm'])
    </div>
    <div class="product-card__body">
        <p class="product-card__cat">{{ config('teer.categories.'.$product['category'].'.name') }} · {{ $product['color_name'] }}</p>
        <h3 class="product-card__title">{{ $product['name'] }}</h3>
        <p class="product-card__text">{{ $product['summary'] }}</p>
        <a class="btn btn--blue btn--sm" href="{{ route('products.show', $slug) }}">التفاصيل @include('partials.icon', ['name' => 'arrow', 'size' => 18])</a>
    </div>
</article>
