{{-- بطاقة رأي مربٍّ (موافق عليه). $testimonial --}}
<figure class="review reveal">
    <span class="review__quote">@include('partials.icon', ['name' => 'quote', 'size' => 32])</span>
    @if ($testimonial->rating)
        <div class="review__stars" role="img" aria-label="التقييم {{ $testimonial->rating }} من 5">
            @for ($i = 1; $i <= 5; $i++)
                <span @class(['is-off' => $i > $testimonial->rating])>@include('partials.icon', ['name' => 'star', 'size' => 18])</span>
            @endfor
        </div>
    @endif
    <blockquote class="review__body">{{ $testimonial->body }}</blockquote>
    @if ($testimonial->photoUrl())
        <img class="review__photo" src="{{ $testimonial->photoUrl() }}" alt="صورة من {{ $testimonial->name }}" loading="lazy">
    @endif
    <figcaption class="review__who">
        <strong>{{ $testimonial->name }}</strong>
        @if ($testimonial->location || $testimonial->animal)
            <span>{{ collect([$testimonial->location, $testimonial->animal])->filter()->join(' · ') }}</span>
        @endif
    </figcaption>
</figure>
