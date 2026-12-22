{{--
    مكان صورة: إذا وُجدت الصورة في public/images/{folder}/{file}.webp أو .jpg تظهر،
    وإلا تظهر صورة مؤقتة أنيقة مع عنوانها.
    $file، $caption، $icon (اختياري)، $folder (افتراضياً branches)
--}}
@php
    $photo = collect(['webp', 'jpg', 'jpeg', 'png'])
        ->map(fn ($ext) => 'images/'.($folder ?? 'branches').'/'.$file.'.'.$ext)
        ->first(fn ($path) => file_exists(public_path($path)));
@endphp
<figure @class(['photo-slot', 'reveal', 'photo-slot--empty' => ! $photo])>
    @if ($photo)
        @include('partials.picture', ['src' => $photo, 'alt' => $caption, 'sizes' => '(min-width: 900px) 33vw, 50vw'])
    @else
        <div class="photo-slot__placeholder" aria-hidden="true">
            <span class="hero__shard photo-slot__shard"></span>
            @include('partials.icon', ['name' => $icon ?? 'factory', 'size' => 40])
            <span class="photo-slot__soon">الصورة قريباً</span>
        </div>
    @endif
    <figcaption>{{ $caption }}</figcaption>
</figure>
