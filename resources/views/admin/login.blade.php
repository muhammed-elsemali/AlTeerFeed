@extends('layouts.admin')

@section('title', 'دخول المدير')

@section('content')
    <div class="admin-login">
        <div class="admin-login__card">
            <div class="admin-login__brand">
                <img src="{{ asset('images/bird-on-light.svg') }}" alt="" width="84" height="56">
                <span class="logo__teer" dir="ltr">TEER</span>
            </div>
            <h1 class="admin-login__title">لوحة تحكم الطير</h1>
            <p class="admin-login__text">اكتب كلمة السر لتعديل الأسعار.</p>

            <form method="POST" action="{{ route('admin.login') }}" class="admin-form" novalidate>
                @csrf
                <label class="admin-field">
                    <span class="admin-field__label">كلمة السر</span>
                    <input class="admin-input" type="password" name="password" autocomplete="current-password" required autofocus
                           @error('password') aria-invalid="true" aria-describedby="password-error" @enderror>
                </label>
                @error('password')
                    <p class="admin-error" id="password-error" role="alert">{{ $message }}</p>
                @enderror
                <button class="btn btn--gold admin-btn-full" type="submit">دخول</button>
            </form>

            <a class="admin-login__back" href="{{ route('home') }}">← العودة إلى الموقع</a>
        </div>
    </div>
@endsection
