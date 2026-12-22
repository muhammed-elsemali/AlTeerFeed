@extends('layouts.app')

@section('title', __('site.meta.testimonials_title'))
@section('description', 'آراء المربين في أعلاف الطير، وشاركنا تجربتك مع علف الطير حليب وتسمين وإكسترا وفروج.')

@section('content')
    @include('partials.page-hero', [
        'title' => __('site.nav.testimonials'),
        'kicker' => 'تجارب حقيقية من مربين حقيقيين',
        'text' => 'نعرض هنا آراء المربين كما كتبوها. شاركنا تجربتك أنت أيضاً.',
    ])

    {{-- ===== الآراء الموافق عليها ===== --}}
    <section class="section section--white" aria-labelledby="reviews-title">
        <div class="container">
            <h2 class="visually-hidden" id="reviews-title">آراء المربين</h2>
            @if ($testimonials->isEmpty())
                <div class="reviews-empty reveal">
                    <span class="reviews-empty__icon">@include('partials.icon', ['name' => 'quote', 'size' => 38])</span>
                    <p class="reviews-empty__title">كن أول من يشاركنا تجربته مع أعلاف الطير</p>
                    <a class="btn btn--gold" href="#share">اكتب رأيك</a>
                </div>
            @else
                <div class="reviews">
                    @foreach ($testimonials as $testimonial)
                        @include('partials.review')
                    @endforeach
                </div>
            @endif
        </div>
    </section>

    {{-- ===== نموذج إرسال رأي ===== --}}
    <section class="section section--ice" id="share" aria-labelledby="share-title">
        <div class="container share">
            <header class="section-head reveal">
                <p class="section-head__kicker">شاركنا تجربتك</p>
                <h2 class="section-head__title" id="share-title">اكتب رأيك في أعلاف الطير</h2>
                <p class="section-head__text">يظهر رأيك في الموقع بعد مراجعته.</p>
            </header>

            @if (session('status'))
                <p class="form-flash" role="status">{{ session('status') }}</p>
            @endif

            <form class="share-form reveal" method="POST" action="{{ route('testimonials.store') }}" enctype="multipart/form-data">
                @csrf
                {{-- حقل مخفي: يملؤه البرامج الآلية فقط --}}
                <div class="visually-hidden" aria-hidden="true">
                    <label>اترك هذا الحقل فارغاً <input type="text" name="website" tabindex="-1" autocomplete="off"></label>
                </div>

                <label class="form-field">
                    <span class="form-field__label">اسمك</span>
                    <input class="form-input" type="text" name="name" value="{{ old('name') }}" maxlength="80" required autocomplete="name" @error('name') aria-invalid="true" @enderror>
                    @error('name')<span class="form-error">{{ $message }}</span>@enderror
                </label>

                <label class="form-field">
                    <span class="form-field__label">منطقتك</span>
                    <input class="form-input" type="text" name="location" value="{{ old('location') }}" maxlength="80" required placeholder="مثال: سراقب، إدلب" @error('location') aria-invalid="true" @enderror>
                    @error('location')<span class="form-error">{{ $message }}</span>@enderror
                </label>

                <label class="form-field form-field--wide">
                    <span class="form-field__label">رأيك وتجربتك</span>
                    <textarea class="form-input form-input--area" name="body" rows="5" minlength="10" maxlength="800" required placeholder="ما العلف الذي جربته؟ وكيف كانت النتيجة؟" @error('body') aria-invalid="true" @enderror>{{ old('body') }}</textarea>
                    @error('body')<span class="form-error">{{ $message }}</span>@enderror
                </label>

                <label class="form-field form-field--wide form-file">
                    <span class="form-field__label">صورة (اختياري): مواشيك، أو مزرعتك، أو أكياس العلف</span>
                    <input class="form-file__input" type="file" name="photo" accept="image/jpeg,image/png,image/webp" @error('photo') aria-invalid="true" @enderror>
                    <span class="form-file__box">@include('partials.icon', ['name' => 'arrow', 'size' => 20]) اختر صورة من هاتفك</span>
                    @error('photo')<span class="form-error">{{ $message }}</span>@enderror
                </label>

                <button class="btn btn--gold form-field--wide share-form__submit" type="submit">أرسل رأيك</button>
            </form>
        </div>
    </section>
@endsection
