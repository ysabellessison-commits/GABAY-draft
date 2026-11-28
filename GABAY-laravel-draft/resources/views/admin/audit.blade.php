@extends('layouts.app')
@section('title', 'Audit Log')
@section('content')
<div class="head"><h1>Audit log</h1><div class="muted">Sign-ins, record access, and changes</div></div>
<div class="card"><div class="scroll"><table>
  <tr><th>When</th><th>User</th><th>Action</th><th>Details</th><th>IP</th></tr>
  @foreach($logs as $l)
    <tr><td>{{ $l->created_at->format('M j, Y g:i A') }}</td><td>{{ optional($l->user)->name ?: '-' }}</td><td>{{ $l->action }}</td><td>{{ $l->description }}</td><td>{{ $l->ip_address }}</td></tr>
  @endforeach
</table></div>{{ $logs->links() }}</div>
@endsection
