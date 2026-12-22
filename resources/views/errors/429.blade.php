@extends('layouts.admin')

@section('title', 'محاولات كثيرة')

@section('content')
    <div class="admin-login">
        <div class="admin-login__card">
            <h1 class="admin-login__title">محاولات كثيرة</h1>
            <p class="admin-login__text">لحماية الحساب، انتظر دقيقة ثم حاول مرة ثانية.</p>
            <a class="btn btn--blue admin-btn-full" href="{{ url()->previous() }}">رجوع</a>
        </div>
    </div>
@endsection
