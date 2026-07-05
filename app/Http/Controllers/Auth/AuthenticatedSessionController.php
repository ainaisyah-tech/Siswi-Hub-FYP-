<?php

namespace App\Http\Controllers\Auth;

use App\Helpers\AuditLogger;
use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Providers\RouteServiceProvider;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * Handle an incoming authentication request.
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        $request->authenticate();

        $user = Auth::user();

        // If 2FA is enabled, logout and redirect to OTP challenge
        if ($user->hasTwoFactorEnabled()) {
            $userId = $user->id;
            Auth::logout();
            $request->session()->put('2fa:user:id', $userId);
            return redirect()->route('two-factor.challenge');
        }

        $request->session()->regenerate();
        session(['2fa:verified' => false]);

        AuditLogger::record('User Login', 'Auth', 'Logged into the system successfully');

        return redirect()->intended(RouteServiceProvider::HOME);
    }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        if (Auth::check()) {
            AuditLogger::record('User Logout', 'Auth', 'Logged out of the system');
        }

        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');
    }
}
