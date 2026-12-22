{{--
    زر الواتساب الثابت.
    - في صفحة فرع: يفتح مباشرة رقم مسؤول الفرع ($waContact = fahd أو omar).
    - في باقي الصفحات: الزبون يختار فهد أو عمر.
--}}
@php
    $waText = rawurlencode(__('site.whatsapp.message'));
    $waContact = $waContact ?? '';
@endphp
<div class="wa" data-wa>
    @if ($waContact && config("teer.whatsapp.$waContact"))
        <a class="wa__button" href="https://wa.me/{{ config("teer.whatsapp.$waContact") }}?text={{ $waText }}" target="_blank" rel="noopener">
            @include('partials.icon', ['name' => 'whatsapp'])
            <span class="wa__label">{{ __("site.whatsapp.$waContact") }}</span>
        </a>
    @else
        <div class="wa__panel" id="wa-panel" hidden data-wa-panel>
            <p class="wa__title">{{ __('site.whatsapp.choose') }}</p>
            @foreach (['fahd', 'omar'] as $key)
                <a class="wa__choice" href="https://wa.me/{{ config("teer.whatsapp.$key") }}?text={{ $waText }}" target="_blank" rel="noopener">
                    @include('partials.icon', ['name' => 'whatsapp'])<span>{{ __("site.whatsapp.$key") }}</span>
                </a>
            @endforeach
        </div>
        <button class="wa__button" type="button" aria-expanded="false" aria-controls="wa-panel" data-wa-toggle>
            @include('partials.icon', ['name' => 'whatsapp'])
            <span class="wa__label">{{ __('site.whatsapp.button') }}</span>
        </button>
    @endif
</div>
