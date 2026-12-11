<?php

namespace App\Http\Controllers;

use App\Http\Requests\Login;
use App\Phone;
use App\Role;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;

class SessionController
{
    public function store(Login $request)
    {
        $id = mb_strtolower(trim($request->input('login')));
        $phone = Phone::normalize($id);
        $key = hash('sha256', ($phone ?? $id).'|'.$request->ip());
        if (RateLimiter::tooManyAttempts($key, 5)) {
            return back()->onlyInput('login')->withErrors('Повторите через '.gmdate('i:s', RateLimiter::availableIn($key)));
        }
        if (! Auth::attempt([($phone ? 'phone' : 'email') => $phone ?? $id, 'password' => $request->password, 'role' => Role::Moderator->value])) {
            if (RateLimiter::hit($key, 600) === 5) {
                RateLimiter::clear($key);
                RateLimiter::increment($key, 600, 5);
            }

            return back()->onlyInput('login')->withErrors(['login' => $request::ERROR]);
        }
        RateLimiter::clear($key);
        $request->session()->regenerate();

        return redirect('/');
    }

    public function destroy()
    {
        Auth::logout();
        request()->session()->invalidate();
        request()->session()->regenerateToken();

        return redirect('/login');
    }
}

