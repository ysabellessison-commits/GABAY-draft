@extends('layouts.app')
@section('title', 'Accounts')
@section('content')
<div class="head"><h1>Staff accounts</h1><div class="muted">Create accounts, assign roles, and reset passwords</div></div>
<form method="POST" action="{{ route('admin.users.store') }}" class="card">
  @csrf <h2>New account</h2>
  <div class="grid g2">
    <div><label for="name">Name</label><input id="name" name="name" required></div>
    <div><label for="email">Email</label><input id="email" type="email" name="email" required></div>
    <div><label for="role">Role</label><select id="role" name="role"><option value="staff">User (staff)</option><option value="admin">Admin</option></select></div>
    <div><label for="password">Temporary password (min. 10 characters)</label><input id="password" type="password" name="password" minlength="10" required></div>
  </div>
  <div style="margin-top:16px"><button class="btn">Create account</button></div>
</form>
<div class="card"><div class="scroll"><table>
  <tr><th>Name</th><th>Role / status</th><th>Reset password</th></tr>
  @foreach($users as $u)
    <tr><td><strong>{{ $u->name }}</strong><div class="muted">{{ $u->email }}</div></td>
      <td><form method="POST" action="{{ route('admin.users.update', $u) }}" class="row" style="gap:6px;justify-content:flex-start">@csrf @method('PATCH')
        <select name="role" aria-label="Role" style="width:130px"><option value="staff" @selected($u->role === 'staff')>User</option><option value="admin" @selected($u->role === 'admin')>Admin</option></select>
        <label style="font-weight:400;margin:0"><input type="checkbox" name="is_active" value="1" style="width:auto;min-height:0" @checked($u->is_active)> Active</label>
        <button class="btn2">Save</button></form></td>
      <td><form method="POST" action="{{ route('admin.users.password', $u) }}" class="row" style="gap:6px;justify-content:flex-start">@csrf @method('PATCH')
        <input type="password" name="new_password" minlength="10" placeholder="New password" aria-label="New password" style="width:180px" required><button class="btn2">Reset</button></form></td></tr>
  @endforeach
</table></div></div>
@endsection
