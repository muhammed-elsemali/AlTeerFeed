{{-- بيانات جوجل المخفية لفرع واحد (LocalBusiness): العنوان والموقع والهاتف وأوقات الدوام. $slug و $branch --}}
@php
    $dayNames = ['Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'];
    $schema = [
        '@'.'context' => 'https://schema.org',
        '@'.'type' => 'LocalBusiness',
        '@'.'id' => route('branches.show', $slug).'#branch',
        'name' => __('site.company_full').' - '.$branch['name'],
        'url' => route('branches.show', $slug),
        'image' => asset('images/bird-on-light.svg'),
        'telephone' => config('teer.contacts.'.$branch['whatsapp'].'.phone'),
        'foundingDate' => (string) $branch['since'],
        'priceRange' => '$$',
        'parentOrganization' => ['@'.'type' => 'Organization', 'name' => __('site.company_full'), 'url' => url('/')],
        'address' => ['@'.'type' => 'PostalAddress', 'streetAddress' => $branch['address'], 'addressRegion' => 'إدلب', 'addressCountry' => 'SY'],
        'geo' => ['@'.'type' => 'GeoCoordinates', 'latitude' => $branch['lat'], 'longitude' => $branch['lng']],
    ];
    if (! empty($branch['hours'])) {
        $schema['openingHoursSpecification'] = [[
            '@'.'type' => 'OpeningHoursSpecification',
            'dayOfWeek' => collect($branch['hours']['days'])->map(fn (int $day) => $dayNames[$day])->values()->all(),
            'opens' => $branch['hours']['open'],
            'closes' => $branch['hours']['close'],
        ]];
    }
@endphp
<script type="application/ld+json">{!! json_encode($schema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) !!}</script>
