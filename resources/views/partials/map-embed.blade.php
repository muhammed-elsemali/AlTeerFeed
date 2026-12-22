{{-- خريطة جوجل مدمجة على إحداثيات ثابتة (بدون مفتاح API). $lat، $lng، $title --}}
<div class="map-embed">
    <iframe src="https://maps.google.com/maps?q={{ $lat }},{{ $lng }}&z=15&hl=ar&output=embed"
            title="خريطة {{ $title }}" loading="lazy" referrerpolicy="no-referrer-when-downgrade" allowfullscreen></iframe>
    <a class="btn btn--blue btn--sm map-embed__open" href="https://www.google.com/maps/search/?api=1&query={{ $lat }},{{ $lng }}" target="_blank" rel="noopener">
        @include('partials.icon', ['name' => 'map', 'size' => 18]) افتح في خرائط جوجل
    </a>
</div>
