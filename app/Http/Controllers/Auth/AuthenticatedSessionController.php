<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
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
        $captcha = \App\Services\MathCaptchaService::generate('login');
        return view('auth.login', compact('captcha'));
    }

    /**
     * Handle an incoming authentication request.
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        $request->authenticate();

        $request->session()->regenerate();

        $user = Auth::user();

        // Siapkan pesan dan nama role untuk Splash Screen Login
        $roleName = $user->roles->first()->name ?? 'Pengguna';
        $roleLabel = match($roleName) {
            'super_admin', 'super-admin' => 'Super Admin',
            'admin'     => 'Admin',
            'guru'      => 'Guru',
            'pendaftar' => 'Pendaftar / Murid Baru',
            default     => 'Pengguna',
        };

        $request->session()->flash('show_login_splash', true);
        $request->session()->flash('login_role_label', $roleLabel);
        $request->session()->flash('login_user_name', $user->name);

        if ($user->hasRole(['super_admin', 'super-admin'])) {
            return redirect()->intended(route('super_admin.dashboard'));
        } elseif ($user->hasRole('admin')) {
            return redirect()->intended(route('admin.dashboard'));
        } elseif ($user->hasRole('guru')) {
            return redirect()->intended(route('guru.dashboard'));
        }

        return redirect()->intended(route('dashboard', absolute: false));
    }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');
    }
}
