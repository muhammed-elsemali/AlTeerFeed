{{--
    جدول الأسعار: المادة | السعر للطن $ | السعر للطن ل.س | زر اطلب.
    $items: مجموعة PriceItem ، $rate: سعر الصرف ، $caption: عنوان الجدول
--}}
<div class="price-table__wrap">
    <table class="price-table">
        @isset($caption)<caption>{{ $caption }}</caption>@endisset
        <thead>
            <tr>
                <th scope="col">المادة</th>
                <th scope="col">السعر للطن <span dir="ltr">$</span></th>
                <th scope="col">السعر للطن ل.س</th>
                <th scope="col"><span class="visually-hidden">اطلب</span></th>
            </tr>
        </thead>
        <tbody>
            @foreach ($items as $item)
                @php($syp = $item->sypPerTon($rate))
                <tr>
                    <th scope="row">{{ $item->name }}</th>
                    <td data-label="بالدولار" class="price-table__usd">
                        @if ($item->usd_per_ton !== null)
                            <span dir="ltr">${{ rtrim(rtrim(number_format((float) $item->usd_per_ton, 2), '0'), '.') }}</span>
                        @else
                            <span class="price-table__na">اتصل بنا</span>
                        @endif
                    </td>
                    <td data-label="بالليرة" @class(['price-table__syp', 'is-empty' => $item->usd_per_ton === null])>
                        @if ($syp !== null)
                            {{ number_format($syp) }} <small>ل.س</small>
                        @else
                            <span class="price-table__na">—</span>
                        @endif
                    </td>
                    <td class="price-table__action">
                        <a class="btn btn--wa btn--sm"
                           href="https://wa.me/{{ config('teer.whatsapp.fahd') }}?text={{ rawurlencode(__('site.whatsapp.order', ['item' => $item->name])) }}"
                           target="_blank" rel="noopener"
                           data-order="{{ __('site.whatsapp.order', ['item' => $item->name]) }}">
                            @include('partials.icon', ['name' => 'whatsapp', 'size' => 18]) اطلب
                        </a>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
