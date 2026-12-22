{{-- سطر تحت جداول الأسعار يفتح نافذة الدفع عبر شام كاش --}}
<button class="pay-note" type="button" data-pay-open aria-haspopup="dialog" aria-controls="pay-dialog">
    <span aria-hidden="true">💳</span>
    <span>{{ __('site.pay.note') }}</span>
    @include('partials.icon', ['name' => 'arrow', 'size' => 18])
</button>
