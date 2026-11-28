@extends('layouts.app')
@section('title', 'Sign in')
@section('content')
<div class="card">
  <h1>Sign in</h1>
  <div class="muted" style="margin:6px 0 20px">GABAY · DLSAU Guidance Office</div>
  <form method="POST" action="{{ route('login') }}">
    @csrf
    <div class="row" style="justify-content:flex-start;gap:8px;margin-bottom:16px">
      <label class="chip"><input type="radio" name="role" value="admin" style="width:auto;min-height:0" @checked(old('role', 'admin') === 'admin')> Admin</label>
      <label class="chip"><input type="radio" name="role" value="staff" style="width:auto;min-height:0" @checked(old('role') === 'staff')> User</label>
    </div>
    <div style="margin-bottom:14px"><label for="email">Email</label><input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus></div>
    <div style="margin-bottom:18px"><label for="password">Password</label><input id="password" type="password" name="password" required></div>
    <button class="btn" style="width:100%">Sign in</button>
  </form>
  <p class="muted" style="margin-top:16px"><a href="{{ route('appointments.request') }}">Request an appointment</a></p>
</div>
@endsection
