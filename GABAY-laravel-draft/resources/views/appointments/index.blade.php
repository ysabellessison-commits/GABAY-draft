@extends('layouts.app')
@section('title', 'Appointments')
@section('content')
<div class="head"><h1>Appointments</h1><div class="muted">Requests from students, teachers/professors, and parents. Public form: <a href="{{ route('appointments.request') }}">{{ route('appointments.request') }}</a></div></div>
<div class="card">
  <div class="row" style="justify-content:flex-start;margin-bottom:16px">
    <a class="chip {{ request('status') ? '' : 'on' }}" href="{{ route('appointments.index') }}">All</a>
    @foreach(\App\Models\Appointment::STATUSES as $s)<a class="chip {{ request('status') === $s ? 'on' : '' }}" href="{{ route('appointments.index', ['status' => $s]) }}">{{ $s }}</a>@endforeach
  </div>
  <div class="scroll"><table>
    <tr><th>Date</th><th>From</th><th>Reason</th><th>Status</th></tr>
    @forelse($items as $a)
      <tr><td>{{ $a->preferred_date->format('M j, Y') }}</td><td><strong>{{ $a->requester_name }}</strong><div class="muted">{{ $a->requester_type }}{{ $a->student_no ? ' · '.$a->student_no : '' }}{{ $a->email ? ' · '.$a->email : '' }}</div></td><td>{{ $a->reason }}</td>
        <td><form method="POST" action="{{ route('appointments.update', $a) }}" class="row" style="gap:6px;flex-wrap:nowrap">@csrf @method('PATCH')
          <select name="status" aria-label="Status">@foreach(\App\Models\Appointment::STATUSES as $s)<option @selected($a->status === $s)>{{ $s }}</option>@endforeach</select><button class="btn2">Save</button></form></td></tr>
    @empty
      <tr><td colspan="4" class="muted">No appointment requests.</td></tr>
    @endforelse
  </table></div>{{ $items->links() }}
</div>
@endsection
