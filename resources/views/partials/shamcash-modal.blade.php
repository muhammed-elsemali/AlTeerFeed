{{--
    نافذة الدفع عبر شام كاش. تفتحها أي عنصر عليه data-pay-open.
    تُغلق بزر X، أو بالضغط خارجها، أو بزر Esc.
--}}
@php($pay = config('teer.shamcash'))
<dialog class="pay" id="pay-dialog" aria-labelledby="pay-title" data-pay-dialog>
    <div class="pay__box">
        <button class="pay__close" type="button" aria-label="{{ __('site.pay.close') }}" data-pay-close>
            <svg viewBox="0 0 24 24" width="22" height="22" aria-hidden="true"><path d="M6 6l12 12M18 6 6 18" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
        </button>

        <header class="pay__head">
            <span class="pay__icon">@include('partials.icon', ['name' => 'wallet', 'size' => 26])</span>
            <h2 class="pay__title" id="pay-title">{{ __('site.pay.title') }}</h2>
            <p class="pay__subtitle">{{ __('site.pay.subtitle') }}</p>
        </header>

        <div class="pay__grid">
            <div class="pay__qr">
                <img src="{{ asset($pay['qr']) }}" alt="{{ __('site.pay.qr_alt') }}" width="240" height="240" loading="lazy">
            </div>

            <div class="pay__info">
                <div class="pay__field">
                    <span class="pay__label">{{ __('site.pay.holder') }}</span>
                    <strong class="pay__holder">{{ $pay['holder'] }}</strong>
                </div>
                <div class="pay__field">
                    <span class="pay__label">{{ __('site.pay.account') }}</span>
                    <div class="pay__account">
                        <code dir="ltr" data-pay-account>{{ $pay['account'] }}</code>
                        <button class="pay__copy" type="button" data-pay-copy data-copied="{{ __('site.pay.copied') }}">
                            <span data-pay-copy-label>{{ __('site.pay.copy') }}</span>
                        </button>
                    </div>
                    <span class="visually-hidden" role="status" aria-live="polite" data-pay-copy-status></span>
                </div>
            </div>
        </div>

        <h3 class="pay__steps-title">{{ __('site.pay.steps_title') }}</h3>
        <ol class="pay__steps">
            <li>{{ __('site.pay.step_1') }}</li>
            <li>{{ __('site.pay.step_2') }}</li>
            <li>{{ __('site.pay.step_3') }}</li>
        </ol>

        <div class="pay__send">
            <button class="btn btn--wa pay__send-btn" type="button" aria-expanded="false" aria-controls="pay-branches" data-pay-send>
                @include('partials.icon', ['name' => 'whatsapp', 'size' => 20]) {{ __('site.pay.send') }}
            </button>
            <div class="pay__branches" id="pay-branches" hidden data-pay-branches>
                <p class="pay__choose">{{ __('site.pay.choose') }}</p>
                @foreach (['fahd', 'omar'] as $key)
                    <a class="pay__branch" href="https://wa.me/{{ config("teer.whatsapp.$key") }}?text={{ rawurlencode(__('site.pay.message')) }}" target="_blank" rel="noopener">
                        @include('partials.icon', ['name' => 'whatsapp', 'size' => 20])
                        <span>{{ __("site.whatsapp.$key") }}</span>
                    </a>
                @endforeach
            </div>
        </div>
    </div>
</dialog>
