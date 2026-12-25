<?php

namespace App\Http\Controllers\Admin\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;

class LoginController extends Controller
{
    /**
     * Display the admin login form.
     */
    public function showLoginForm()
    {
        return view('admin.auth.login');
    }

    /**
     * Handle an admin login attempt.
     */
    public function login(Request $request)
    {
        $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        $tooManyAttempts = RateLimiter::tooManyAttempts(
            $request->ip().':login:'.$request->email,
            5
        );

        if ($tooManyAttempts) {
            RateLimiter::hit(
                $request->ip().':login:'.$request->email,
                60
            );

            return back()->withErrors([
                'email' => 'Terlalu banyak percobaan login. Coba lagi dalam beberapa menit.',
            ])->onlyInput('email');
        }

        if (! Auth::attempt($request->only('email', 'password'), $request->boolean('remember'))) {
            RateLimiter::hit(
                $request->ip().':login:'.$request->email,
                60
            );

            return back()->withErrors([
                'email' => 'Email atau kata sandi salah.',
            ])->onlyInput('email');
        }

        RateLimiter::clear($request->ip().':login:'.$request->email);

        $request->session()->regenerate();

        return redirect()->intended(route('admin.dashboard'))
            ->with('success', 'Selamat datang, '.$request->user()->name.'.');
    }

    /**
     * Log the admin out.
     */
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('admin.login')
            ->with('success', 'Anda telah keluar.');
    }
}
