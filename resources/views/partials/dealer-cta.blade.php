{{-- قسم "كن وكيلاً لنا": زر يفتح واتساب برسالة جاهزة (الزبون يختار الفرع). $sectionClass للون الخلفية --}}
@php($dealerMessage = 'السلام عليكم، أرغب أن أصبح وكيلاً لأعلاف الطير في منطقتي.')
<section class="section section--cta {{ $sectionClass ?? 'section--ice' }}" aria-labelledby="dealer-title">
    <div class="container">
        <div class="cta reveal">
            <div class="cta__bg" aria-hidden="true">
                <span class="hero__shard hero__shard--1"></span>
                <span class="hero__shard hero__shard--3"></span>
            </div>
            <span class="cta__icon">@include('partials.icon', ['name' => 'handshake', 'size' => 40])</span>
            <h2 class="cta__title" id="dealer-title">هل تريد أن تصبح وكيلاً لأعلاف الطير في منطقتك؟</h2>
            <p class="cta__text">انضم إلى شبكة مراكزنا في سوريا، واحصل على منتجات بجودة ثابتة وأسعار جملة.</p>
            <a class="btn btn--gold" href="https://wa.me/{{ config('teer.whatsapp.fahd') }}?text={{ rawurlencode($dealerMessage) }}"
               target="_blank" rel="noopener" data-order="{{ $dealerMessage }}">
                @include('partials.icon', ['name' => 'whatsapp', 'size' => 20]) كن وكيلاً لنا — تواصل معنا
            </a>
        </div>
    </div>
</section>
