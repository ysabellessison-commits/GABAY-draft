<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>@yield('title', 'GABAY') · GABAY</title>
<link rel="stylesheet" href="{{ asset('css/gabay.css') }}">
</head>
<body>
@auth
<div class="app">
  <nav class="side" aria-label="Main">
    <div class="brand">GABAY</div>
    <div class="sub">DLSAU Guidance Office · {{ auth()->user()->isAdmin() ? 'Admin' : 'Staff' }}</div>
    <a href="{{ route('dashboard') }}" @class(['on' => request()->routeIs('dashboard')])>Home</a>
    <a href="{{ route('students.index') }}" @class(['on' => request()->routeIs('students.*')])>Students</a>
    <a href="{{ route('referrals.index') }}" @class(['on' => request()->routeIs('referrals.*')])>Referrals</a>
    <a href="{{ route('appointments.index') }}" @class(['on' => request()->routeIs('appointments.index')])>Appointments</a>
    <a href="{{ route('events.index') }}" @class(['on' => request()->routeIs('events.*')])>Calendar &amp; Bulletin</a>
    <a href="{{ route('resources.index') }}" @class(['on' => request()->routeIs('resources.*')])>Mental Health Resources</a>
    @if(auth()->user()->isAdmin())
      <hr>
      <a href="{{ route('admin.users.index') }}" @class(['on' => request()->routeIs('admin.users.*')])>Accounts</a>
      <a href="{{ route('admin.options.index') }}" @class(['on' => request()->routeIs('admin.options.*')])>Dropdown Options</a>
      <a href="{{ route('admin.audit.index') }}" @class(['on' => request()->routeIs('admin.audit.*')])>Audit Log</a>
      <a href="{{ route('admin.database.index') }}" @class(['on' => request()->routeIs('admin.database.*')])>Database</a>
    @endif
    <hr>
    <form method="POST" action="{{ route('logout') }}">@csrf<button class="link" type="submit">Sign out ({{ auth()->user()->name }})</button></form>
  </nav>
  <main class="main">
    @if(session('status'))<div class="alert" role="status">{{ session('status') }}</div>@endif
    @if($errors->any())<div class="err" role="alert">@foreach($errors->all() as $e)<div>{{ $e }}</div>@endforeach</div>@endif
    @yield('content')
  </main>
</div>
@else
<main class="guest">
  @if(session('status'))<div class="alert" role="status">{{ session('status') }}</div>@endif
  @if($errors->any())<div class="err" role="alert">@foreach($errors->all() as $e)<div>{{ $e }}</div>@endforeach</div>@endif
  @yield('content')
</main>
@endauth
</body>
</html>
