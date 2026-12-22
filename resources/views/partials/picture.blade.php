{{--
    صورة سريعة التحميل:
    - $src: مسار الصورة داخل public (مثل images/hero-factory.jpg).
    - إذا وُجدت بجانبها نسخ مصغّرة باسم {الاسم}-{العرض}.webp (مثل hero-factory-800.webp)
      يختار المتصفح أصغر نسخة تناسب الشاشة، فيحمّل الهاتف صورة خفيفة.
    - $alt، $sizes (اختياري)، $class (اختياري)
    - $eager = true للصورة التي تظهر أول فتح الصفحة، وإلا تُحمَّل الصورة عند الاقتراب منها فقط.
--}}
@php
    $base = preg_replace('/\.(jpe?g|png|webp)$/i', '', $src);
    $variants = collect(glob(public_path($base).'-*.webp') ?: [])
        ->mapWithKeys(fn (string $file) => [(int) str($file)->afterLast('-')->before('.webp')->toString() => $file])
        ->filter(fn (string $file, int $width) => $width > 0)
        ->sortKeys();
    $srcset = $variants->map(fn (string $file, int $width) => asset(str($file)->after(public_path().'/')).' '.$width.'w')->implode(', ');
    [$width, $height] = @getimagesize(public_path($src)) ?: [null, null];
    $eager = $eager ?? false;
@endphp
<picture>
    @if ($srcset)
        <source type="image/webp" srcset="{{ $srcset }}" sizes="{{ $sizes ?? '100vw' }}">
    @endif
    <img src="{{ asset($src) }}" alt="{{ $alt }}" @class([$class ?? null])
         @if ($width) width="{{ $width }}" height="{{ $height }}" @endif
         @if ($eager) fetchpriority="high" @else loading="lazy" @endif decoding="async">
</picture>
