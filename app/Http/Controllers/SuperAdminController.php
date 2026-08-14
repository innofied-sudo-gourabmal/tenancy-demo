<?php

namespace App\Http\Controllers;

use App\Models\Tenant;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use Illuminate\Support\Str;

class SuperAdminController extends Controller
{
    public function loginForm(): View|RedirectResponse
    {
        if (Auth::check() && Auth::user()->is_superadmin) {
            return redirect()->route('superadmin.dashboard');
        }

        return view('superadmin.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        if (Auth::attempt($credentials)) {
            $user = Auth::user();

            if (! $user || ! $user->is_superadmin) {
                Auth::logout();

                return back()->withErrors([
                    'email' => 'This account does not have superadmin access.',
                ])->onlyInput('email');
            }

            $request->session()->regenerate();

            return redirect()->intended('/superadmin');
        }

        return back()->withErrors([
            'email' => 'These credentials do not match our records.',
        ])->onlyInput('email');
    }

    public function index(): View
    {
        if (! Auth::check() || ! Auth::user()->is_superadmin) {
            abort(403, 'Access denied.');
        }

        $tenants = Tenant::with('domains')->latest()->get();

        return view('superadmin.dashboard', compact('tenants'));
    }

    public function storeTenant(Request $request): RedirectResponse
    {
        if (! Auth::check() || ! Auth::user()->is_superadmin) {
            abort(403, 'Access denied.');
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'domain' => ['required', 'string', 'max:255', 'regex:/^[a-z0-9.-]+$/i', 'unique:domains,domain'],
        ]);

        $tenant = Tenant::create([
            'id' => (string) Str::uuid(),
            'name' => $validated['name'],
            'data' => ['plan' => 'starter'],
        ]);

        $tenant->domains()->create([
            'domain' => strtolower($validated['domain']),
        ]);

        return redirect()->route('superadmin.dashboard')->with('success', 'Tenant created successfully.');
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('superadmin.login');
    }
}
