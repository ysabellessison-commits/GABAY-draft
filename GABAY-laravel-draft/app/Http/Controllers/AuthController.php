<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $data = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
            'role' => ['required', 'in:admin,staff'],
        ]);

        $ok = Auth::attempt(['email' => $data['email'], 'password' => $data['password'], 'is_active' => true]);

        // The account type chosen on the form must match the account's real role.
        if ($ok && Auth::user()->role !== $data['role']) {
            Auth::logout();
            $ok = false;
        }

        if (! $ok) {
            return back()->withInput($request->only('email', 'role'))
                ->withErrors(['email' => 'The sign-in details are incorrect.']);
        }

        $request->session()->regenerate();
        AuditLog::record('login');

        return redirect()->intended(route('dashboard'));
    }

    public function logout(Request $request)
    {
        AuditLog::record('logout');
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
