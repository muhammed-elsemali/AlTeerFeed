@extends('layouts.admin')

@section('title', 'مناطق التغطية')

@use('App\Models\Governorate')

@section('content')
    <div class="admin-wrap">
        <div class="admin-head">
            <h1 class="admin-title">مناطق التغطية</h1>
            <p class="admin-updated">كل تعديل هنا يظهر فوراً في صفحة "مناطق تغطيتنا" وعلى خريطة سوريا. المحافظة التي فيها منطقة واحدة على الأقل تصبح زرقاء على الخريطة.</p>
        </div>

        @if (session('status'))
            <p class="admin-flash" role="status">{{ session('status') }}</p>
        @endif

        {{-- ===== إضافة محافظة ===== --}}
        @if ($missing)
            <section class="admin-card admin-add--top">
                <h2 class="admin-group">إضافة محافظة</h2>
                <form method="POST" action="{{ route('admin.coverage.governorates.store') }}" class="admin-inline-form">
                    @csrf
                    <label class="visually-hidden" for="new-governorate">المحافظة</label>
                    <select class="admin-input" id="new-governorate" name="name" required>
                        @foreach ($missing as $name)
                            <option value="{{ $name }}" @selected(old('name') === $name)>{{ $name }}</option>
                        @endforeach
                    </select>
                    <button class="btn btn--gold" type="submit">إضافة</button>
                </form>
                @error('name')<p class="admin-error">{{ $message }}</p>@enderror
            </section>
        @endif

        {{-- ===== المحافظات ومناطقها ===== --}}
        @forelse ($governorates as $governorate)
            @php($newBag = 'areanew'.$governorate->id)
            <section class="admin-card admin-gov" id="{{ $governorate->anchor() }}">
                <div class="admin-gov__head">
                    <h2 class="admin-group">{{ $governorate->name }} <small class="admin-gov__count">({{ Governorate::countPhrase($governorate->areas->count(), 'منطقة', 'منطقتان', 'مناطق') }})</small></h2>
                    <form method="POST" action="{{ route('admin.coverage.governorates.destroy', $governorate) }}" data-confirm="حذف محافظة {{ $governorate->name }} وكل مناطقها؟ لا يمكن التراجع." onsubmit="return confirm(this.dataset.confirm)">
                        @csrf
                        @method('DELETE')
                        <button class="admin-delete" type="submit">حذف المحافظة</button>
                    </form>
                </div>

                <ul class="admin-items">
                    @foreach ($governorate->areas as $area)
                        @php($bag = 'area'.$area->id)
                        <li class="admin-area">
                            <form method="POST" action="{{ route('admin.coverage.areas.update', $area) }}" class="admin-area__edit">
                                @csrf
                                @method('PATCH')
                                <label class="visually-hidden" for="area-{{ $area->id }}">اسم المنطقة</label>
                                <input class="admin-input" id="area-{{ $area->id }}" type="text" name="name" maxlength="80" required
                                       value="{{ $errors->{$bag}->any() ? old('name') : $area->name }}" @if ($errors->{$bag}->any()) aria-invalid="true" @endif>
                                <button class="admin-save-mini" type="submit">حفظ</button>
                            </form>
                            <form method="POST" action="{{ route('admin.coverage.areas.destroy', $area) }}" data-confirm="حذف منطقة {{ $area->name }}؟" onsubmit="return confirm(this.dataset.confirm)">
                                @csrf
                                @method('DELETE')
                                <button class="admin-delete" type="submit">حذف</button>
                            </form>
                            @if ($errors->{$bag}->any())<p class="admin-error admin-area__error">{{ $errors->{$bag}->first('name') }}</p>@endif
                        </li>
                    @endforeach
                </ul>

                <form method="POST" action="{{ route('admin.coverage.areas.store', $governorate) }}" class="admin-inline-form admin-area-new">
                    @csrf
                    <label class="visually-hidden" for="new-area-{{ $governorate->id }}">منطقة جديدة في {{ $governorate->name }}</label>
                    <input class="admin-input" id="new-area-{{ $governorate->id }}" type="text" name="name" maxlength="80" required placeholder="منطقة جديدة في {{ $governorate->name }}"
                           value="{{ $errors->{$newBag}->any() ? old('name') : '' }}" @if ($errors->{$newBag}->any()) aria-invalid="true" @endif>
                    <button class="btn btn--gold" type="submit">إضافة المنطقة</button>
                </form>
                @if ($errors->{$newBag}->any())<p class="admin-error">{{ $errors->{$newBag}->first('name') }}</p>@endif
            </section>
        @empty
            <section class="admin-card">
                <p class="admin-hint">لا توجد محافظات بعد. أضف أول محافظة من الأعلى.</p>
            </section>
        @endforelse
    </div>
@endsection
