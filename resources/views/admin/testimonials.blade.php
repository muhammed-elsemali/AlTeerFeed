@extends('layouts.admin')

@section('title', 'آراء المربين')

@section('content')
    <div class="admin-wrap">
        <div class="admin-head">
            <h1 class="admin-title">آراء المربين</h1>
            <p class="admin-updated">الرأي الجديد لا يظهر في الموقع حتى تضغط "أظهر في الموقع".</p>
        </div>

        @if (session('status'))
            <p class="admin-flash" role="status">{{ session('status') }}</p>
        @endif

        @forelse ($testimonials as $testimonial)
            <article @class(['admin-card', 'admin-review', 'is-pending' => ! $testimonial->is_approved])>
                <p class="admin-review__state">{{ $testimonial->is_approved ? '✓ ظاهر في الموقع' : 'ينتظر موافقتك' }}</p>
                <h2 class="admin-group">{{ $testimonial->name }} <small>— {{ $testimonial->location }}</small></h2>
                <p class="admin-review__body">{{ $testimonial->body }}</p>
                @if ($testimonial->photoUrl())
                    <a href="{{ $testimonial->photoUrl() }}" target="_blank" rel="noopener"><img class="admin-review__photo" src="{{ $testimonial->photoUrl() }}" alt="صورة مرفقة"></a>
                @endif
                <p class="admin-hint">{{ $testimonial->created_at->timezone('Asia/Damascus')->format('Y-m-d H:i') }}</p>
                <div class="admin-review__actions">
                    <form method="POST" action="{{ route('admin.testimonials.toggle', $testimonial) }}">
                        @csrf
                        @method('PATCH')
                        <button @class(['btn', 'admin-btn-full', 'btn--gold' => ! $testimonial->is_approved, 'btn--outline' => $testimonial->is_approved]) type="submit">
                            {{ $testimonial->is_approved ? 'أخفِ من الموقع' : 'أظهر في الموقع' }}
                        </button>
                    </form>
                    <form method="POST" action="{{ route('admin.testimonials.destroy', $testimonial) }}" data-confirm="حذف رأي {{ $testimonial->name }}؟ لا يمكن التراجع." onsubmit="return confirm(this.dataset.confirm)">
                        @csrf
                        @method('DELETE')
                        <button class="admin-delete" type="submit">حذف</button>
                    </form>
                </div>
            </article>
        @empty
            <p class="admin-card admin-hint">لا توجد آراء بعد. عندما يرسل مربٍّ رأيه من صفحة "آراء المربين" سيظهر هنا.</p>
        @endforelse
    </div>
@endsection
