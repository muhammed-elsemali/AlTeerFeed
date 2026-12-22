@extends('layouts.app')

@section('title', __('site.meta.products_title'))
@section('description', 'منتجات الطير للأعلاف: علف الطير حليب للأبقار والأغنام الحلوب، علف تسمين بثلاثة أشكال، علف إكسترا، وعلف فروج. لكل منتج لون كيس خاص.')

@section('content')
    @include('partials.page-hero', [
        'title' => __('site.nav.products'),
        'kicker' => 'علف لكل حيوان، ولون لكل منتج',
        'text' => 'أعلاف للأبقار والأغنام والدواجن، مصنوعة في معملنا. اختر المنتج لتعرف تفاصيله وسعر الطن اليوم.',
    ])

    {{-- أزرار القفز إلى كل قسم --}}
    <nav class="products-jump" aria-label="أقسام المنتجات">
        <div class="container" data-scroll-fade>
            @foreach ($categories as $key => $category)
                <a href="#cat-{{ $key }}">
                    @include('partials.icon', ['name' => $category['icon'], 'size' => 20])
                    {{ $category['name'] }}
                </a>
            @endforeach
        </div>
    </nav>

    @foreach ($categories as $key => $category)
        <section @class(['section', 'products-cat', $loop->odd ? 'section--white' : 'section--ice']) id="cat-{{ $key }}" aria-labelledby="cat-{{ $key }}-title">
            <div class="container">
                <header class="products-cat__head reveal">
                    <span class="products-cat__icon">@include('partials.icon', ['name' => $category['icon'], 'size' => 28])</span>
                    <h2 class="section-head__title" id="cat-{{ $key }}-title">{{ $category['name'] }}</h2>
                </header>

                <div class="product-cards">
                    @foreach ($productsByCategory->get($key, []) as $slug => $product)
                        @include('partials.product-card')
                    @endforeach

                    @if (! empty($category['soon']))
                        @include('partials.product-card-soon')
                    @endif
                </div>
            </div>
        </section>
    @endforeach
@endsection
