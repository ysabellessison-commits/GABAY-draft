@extends('layouts.app')
@section('title', 'Calendar & Bulletin')
@section('content')
<div class="row head"><div><h1>Calendar &amp; bulletin board</h1><div class="muted">Events and announcements for the guidance office</div></div>
  @if(auth()->user()->isAdmin())<a class="btn" href="{{ route('events.create') }}">+ Add</a>@endif</div>
<div class="card"><div class="scroll"><table>
  <tr><th>Date</th><th>Type</th><th>Title</th><th>Details</th><th></th></tr>
  @forelse($events as $e)
    <tr><td>{{ optional($e->event_date)->format('M j, Y') ?: '-' }}</td><td><span class="badge {{ $e->type === 'Event' ? 'bo' : 'bp' }}">{{ $e->type }}</span></td><td><strong>{{ $e->title }}</strong></td><td>{{ $e->body }}</td>
      <td>@if(auth()->user()->isAdmin())<form method="POST" action="{{ route('events.destroy', $e) }}" onsubmit="return confirm('Delete this item?')">@csrf @method('DELETE')<button class="btn2">Delete</button></form>@endif</td></tr>
  @empty
    <tr><td colspan="5" class="muted">Nothing here yet.</td></tr>
  @endforelse
</table></div>{{ $events->links() }}</div>
@endsection
