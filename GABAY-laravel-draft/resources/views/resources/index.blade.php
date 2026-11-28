@extends('layouts.app')
@section('title', 'Mental Health Resources')
@section('content')
<div class="row head"><div><h1>Mental health resources</h1><div class="muted">Directory of professionals and institutes for referrals</div></div><a class="btn" href="{{ route('resources.create') }}">+ Add</a></div>
<div class="card">
  <div class="row" style="justify-content:flex-start;margin-bottom:16px">
    <a class="chip {{ request('type') ? '' : 'on' }}" href="{{ route('resources.index') }}">All</a>
    <a class="chip {{ request('type') === 'Professional' ? 'on' : '' }}" href="{{ route('resources.index', ['type' => 'Professional']) }}">Professionals</a>
    <a class="chip {{ request('type') === 'Institute' ? 'on' : '' }}" href="{{ route('resources.index', ['type' => 'Institute']) }}">Institutes</a>
  </div>
  <div class="scroll"><table>
    <tr><th>Name</th><th>Type</th><th>Specialty</th><th>Contact</th><th>Address</th><th></th></tr>
    @forelse($items as $i)
      <tr><td><strong>{{ $i->name }}</strong></td><td>{{ $i->type }}</td><td>{{ $i->specialty }}</td><td>{{ $i->contact }}</td><td>{{ $i->address }}</td>
        <td>@if(auth()->user()->isAdmin())<form method="POST" action="{{ route('resources.destroy', $i) }}" onsubmit="return confirm('Remove this resource?')">@csrf @method('DELETE')<button class="btn2">Remove</button></form>@endif</td></tr>
    @empty
      <tr><td colspan="6" class="muted">No resources yet.</td></tr>
    @endforelse
  </table></div>{{ $items->links() }}
</div>
@endsection
