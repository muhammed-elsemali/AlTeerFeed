{{-- بطاقة علف الأسماك: قريباً --}}
<article class="product-card product-card--soon reveal" style="--bag: #6B8BA4">
    <span class="product-card__soon">قريباً</span>
    <div class="product-card__visual">
        @include('partials.bag', ['slug' => 'fish', 'product' => ['name' => 'علف أسماك', 'color' => '#6B8BA4', 'tag' => 'قريباً'], 'size' => 'bag--sm'])
    </div>
    <div class="product-card__body">
        <p class="product-card__cat">{{ config('teer.categories.fish.name') }}</p>
        <h3 class="product-card__title">علف أسماك</h3>
        <p class="product-card__text">نعمل على تركيبة خاصة لمزارع الأسماك. تابعونا لمعرفة موعد إطلاقها.</p>
        <span class="btn btn--blue btn--sm is-disabled" aria-disabled="true">التفاصيل قريباً</span>
    </div>
</article>
