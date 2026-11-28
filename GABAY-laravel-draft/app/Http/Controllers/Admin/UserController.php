<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index()
    {
        return view('admin.users', ['users' => User::orderBy('name')->get()]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:150', 'unique:users,email'],
            'role' => ['required', 'in:admin,staff'],
            'password' => ['required', 'string', 'min:10'],
        ]);
        $user = User::create($data + ['is_active' => true]);
        AuditLog::record('user.create', $user->email);

        return back()->with('status', 'Account created.');
    }

    public function update(Request $request, User $user)
    {
        $data = $request->validate(['role' => ['required', 'in:admin,staff']]);
        $data['is_active'] = $request->boolean('is_active');

        if ($user->id === $request->user()->id && (! $data['is_active'] || $data['role'] !== 'admin')) {
            return back()->withErrors(['role' => 'You cannot remove your own admin access.']);
        }

        $user->update($data);
        AuditLog::record('user.update', $user->email);

        return back()->with('status', 'Account updated.');
    }

    public function resetPassword(Request $request, User $user)
    {
        $data = $request->validate(['new_password' => ['required', 'string', 'min:10']]);
        $user->update(['password' => $data['new_password']]);
        AuditLog::record('user.password_reset', $user->email);

        return back()->with('status', 'Password reset.');
    }
}
