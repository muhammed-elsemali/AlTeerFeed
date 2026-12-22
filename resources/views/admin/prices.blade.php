@extends('layouts.admin')

@section('title', 'تعديل الأسعار')

@php
    $formatUsd = fn ($value) => $value === null ? '' : rtrim(rtrim(number_format((float) $value, 2, '.', ''), '0'), '.');
@endphp

@section('content')
    <div class="admin-wrap">
        <div class="admin-head">
            <h1 class="admin-title">تعديل الأسعار</h1>
            <p class="admin-updated">
                @include('partials.icon', ['name' => 'clock', 'size' => 18])
                آخر تحديث: {{ $updatedAt ?? 'لم تُحفظ الأسعار بعد' }}
            </p>
        </div>

        @if (session('status'))
            <p class="admin-flash" role="status">{{ session('status') }}</p>
        @endif

        @if ($errors->any() && ! $errors->hasAny(['name', 'group', 'usd_per_ton']))
            <div class="admin-error admin-error--box" role="alert">
                <strong>لم يتم الحفظ. صحّح ما يلي:</strong>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- ===== نموذج الأسعار ===== --}}
        <form method="POST" action="{{ route('admin.prices.update') }}" class="admin-form" data-price-form>
            @csrf
            @method('PUT')

            <section class="admin-card admin-rate">
                <label class="admin-field">
                    <span class="admin-field__label">سعر صرف الدولار اليوم (كم ليرة سورية للدولار الواحد)</span>
                    <span class="admin-input-wrap">
                        <input class="admin-input admin-input--big" type="text" inputmode="decimal" name="exchange_rate"
                               value="{{ old('exchange_rate', $rate) }}" placeholder="11000" required autocomplete="off"
                               data-rate @error('exchange_rate') aria-invalid="true" @enderror>
                        <span class="admin-input-unit">ل.س</span>
                    </span>
                </label>
                @error('exchange_rate')<p class="admin-error">{{ $message }}</p>@enderror
            </section>

            <p class="admin-hint">اكتب سعر الطن بالدولار. الخانة الفارغة تظهر للزبائن "اتصل بنا". أزل علامة ✓ لإخفاء المادة من الموقع.</p>

            @foreach (\App\Models\PriceItem::GROUPS as $groupKey => $groupLabel)
                @if ($groups->has($groupKey))
                    <section class="admin-card">
                        <h2 class="admin-group">{{ $groupLabel }}</h2>
                        <ul class="admin-items">
                            @foreach ($groups[$groupKey] as $item)
                                @php
                                    $isActive = (bool) old("items.{$item->id}.is_active", $item->is_active);
                                @endphp
                                <li @class(['admin-item', 'is-hidden' => ! $isActive]) data-item>
                                    <div class="admin-item__name">
                                        <span>{{ $item->name }}</span>
                                        <small class="admin-item__syp" data-syp aria-live="polite"></small>
                                    </div>
                                    <span class="admin-input-wrap admin-item__price">
                                        <input class="admin-input" type="text" inputmode="decimal" autocomplete="off"
                                               name="items[{{ $item->id }}][usd_per_ton]"
                                               value="{{ old("items.{$item->id}.usd_per_ton", $formatUsd($item->usd_per_ton)) }}"
                                               placeholder="—" aria-label="سعر طن {{ $item->name }} بالدولار" data-usd>
                                        <span class="admin-input-unit" dir="ltr">$</span>
                                    </span>
                                    <label class="admin-toggle" title="ظاهر في الموقع">
                                        <input type="hidden" name="items[{{ $item->id }}][is_active]" value="0">
                                        <input type="checkbox" name="items[{{ $item->id }}][is_active]" value="1" @checked($isActive) data-active>
                                        <span class="admin-toggle__box" aria-hidden="true">@include('partials.icon', ['name' => 'check', 'size' => 18])</span>
                                        <span class="visually-hidden">إظهار {{ $item->name }} في الموقع</span>
                                    </label>
                                </li>
                            @endforeach
                        </ul>
                    </section>
                @endif
            @endforeach

            <div class="admin-save">
                <button class="btn btn--gold admin-btn-full admin-save__btn" type="submit">حفظ الأسعار</button>
            </div>
        </form>

        {{-- ===== إضافة مادة جديدة ===== --}}
        <section class="admin-card admin-add" id="add">
            <h2 class="admin-group">إضافة مادة جديدة</h2>
            <form method="POST" action="{{ route('admin.prices.store') }}" class="admin-form admin-add__form">
                @csrf
                <label class="admin-field">
                    <span class="admin-field__label">اسم المادة</span>
                    <input class="admin-input" type="text" name="name" value="{{ old('name') }}" maxlength="80" required placeholder="مثال: ذرة أوكراني">
                </label>
                @error('name')<p class="admin-error">{{ $message }}</p>@enderror
                <label class="admin-field">
                    <span class="admin-field__label">القسم</span>
                    <select class="admin-input" name="group" required>
                        @foreach (\App\Models\PriceItem::GROUPS as $groupKey => $groupLabel)
                            <option value="{{ $groupKey }}" @selected(old('group', 'grains') === $groupKey)>{{ $groupLabel }}</option>
                        @endforeach
                    </select>
                </label>
                @error('group')<p class="admin-error">{{ $message }}</p>@enderror
                <label class="admin-field">
                    <span class="admin-field__label">السعر للطن بالدولار (اختياري)</span>
                    <input class="admin-input" type="text" inputmode="decimal" name="usd_per_ton" value="{{ old('usd_per_ton') }}" autocomplete="off">
                </label>
                @error('usd_per_ton')<p class="admin-error">{{ $message }}</p>@enderror
                <button class="btn btn--blue admin-btn-full" type="submit">إضافة المادة</button>
            </form>
        </section>
    </div>
@endsection

@push('scripts')
<script>
    // يحسب السعر بالليرة تحت اسم كل مادة أثناء الكتابة، ويُبهت المادة المخفية
    (function () {
        const toNumber = (v) => {
            const map = { '٠': 0, '١': 1, '٢': 2, '٣': 3, '٤': 4, '٥': 5, '٦': 6, '٧': 7, '٨': 8, '٩': 9 };
            const clean = String(v).replace(/[٠-٩]/g, (d) => map[d]).replace('٫', '.').replace(/[,،٬\s$]/g, '');
            return clean === '' ? NaN : Number(clean);
        };
        const rateInput = document.querySelector('[data-rate]');
        const update = () => {
            const rate = toNumber(rateInput.value);
            document.querySelectorAll('[data-item]').forEach((row) => {
                const usd = toNumber(row.querySelector('[data-usd]').value);
                const out = row.querySelector('[data-syp]');
                out.textContent = rate > 0 && usd >= 0 ? '≈ ' + Math.round(usd * rate).toLocaleString('en-US') + ' ل.س' : '';
                row.classList.toggle('is-hidden', !row.querySelector('[data-active]').checked);
            });
        };
        document.querySelector('[data-price-form]').addEventListener('input', update);
        document.querySelector('[data-price-form]').addEventListener('change', update);
        update();
    })();
</script>
@endpush
