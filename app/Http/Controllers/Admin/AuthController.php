<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

/**
 * دخول المسؤول بكلمة سر فقط (حساب واحد).
 */
class AuthController extends Controller
{
    public function show(): View
    {
        return view('admin.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $request->validate(['password' => ['required', 'string']], [], ['password' => 'كلمة السر']);

        $credentials = ['email' => config('teer.admin_email'), 'password' => $request->string('password')->toString()];

        if (! Auth::attempt($credentials, remember: true)) {
            return back()->withErrors(['password' => 'كلمة السر غير صحيحة.']);
        }

        $request->session()->regenerate();

        return redirect()->intended(route('admin.prices'));
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }
}
