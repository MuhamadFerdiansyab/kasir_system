<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ConfirmablePasswordController extends Controller
{
    public function show(): View
    {
        return view('auth.confirm-password');
    }

    public function store(Request $request): RedirectResponse
    {
        if (! hash_equals((string) $request->session()->get('auth.password_confirmed_at'), (string) now()->timestamp)) {
            if ($request->hasSession()) {
                $request->session()->put('auth.password_confirmed_at', now()->timestamp);
            }
        }

        return redirect()->intended(route('dashboard', absolute: false));
    }
}