@extends('layouts.app')
@section('title', 'Home')
@section('content')
<div class="row head">
  <div><h1>Good day, {{ auth()->user()->name }}</h1><div class="muted">{{ now()->format('l, F j, Y') }}</div></div>
  <a class="btn" href="{{ route('students.create') }}">+ New Record</a>
</div>
<div class="grid g4" style="margin-bottom:16px">
  <div class="card"><div class="muted">Active referrals</div><div style="font-size:32px;font-weight:700">{{ $activeReferrals }}</div></div>
  <div class="card"><div class="muted">Pending referrals</div><div style="font-size:32px;font-weight:700">{{ $pendingReferrals }}</div></div>
  <div class="card"><div class="muted">Appointments today</div><div style="font-size:32px;font-weight:700">{{ $todayAppointments }}</div></div>
  <div class="card"><div class="muted">New records this week</div><div style="font-size:32px;font-weight:700">{{ $newRecords }}</div></div>
</div>
<div class="grid g3">
  <div class="card">
    <div class="row"><h2>Program calendar · {{ $start->format('F Y') }}</h2>
      <div class="row" style="gap:8px">
        <a class="btn2" href="{{ route('dashboard', ['month' => $start->copy()->subMonth()->format('Y-m')]) }}" aria-label="Previous month">‹</a>
        <a class="btn2" href="{{ route('dashboard', ['month' => $start->copy()->addMonth()->format('Y-m')]) }}" aria-label="Next month">›</a>
      </div></div>
    <div class="cal">
      @foreach(['Sun','Mon','Tue','Wed','Thu','Fri','Sat'] as $d)<div class="h">{{ $d }}</div>@endforeach
      @for($i = 0; $i < $start->dayOfWeek; $i++)<div></div>@endfor
      @for($d = 1; $d <= $start->daysInMonth; $d++)
        <div @class(['t' => $start->copy()->day($d)->isToday()])>{{ $d }}
          @foreach(($byDay[$d] ?? []) as $ev)<small>{{ \Illuminate\Support\Str::limit($ev->title, 14) }}</small>@endforeach
        </div>
      @endfor
    </div>
  </div>
  <div class="card">
    <h2>Bulletin board</h2>
    @forelse($announcements as $a)
      <div style="margin-bottom:12px"><strong>{{ $a->title }}</strong><div class="muted">{{ $a->body }}</div></div>
    @empty
      <div class="muted">No announcements yet.</div>
    @endforelse
  </div>
</div>
@endsection
