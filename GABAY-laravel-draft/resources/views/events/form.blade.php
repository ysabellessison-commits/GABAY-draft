@extends('layouts.app')
@section('title', 'Add event or announcement')
@section('content')
<div class="head"><h1>Add event or announcement</h1></div>
<form method="POST" action="{{ route('events.store') }}" class="card">
  @csrf
  <div class="grid g2">
    <div><label for="title">Title (required)</label><input id="title" name="title" value="{{ old('title') }}" required></div>
    <div><label for="type">Type</label><select id="type" name="type"><option @selected(old('type') === 'Event')>Event</option><option @selected(old('type') === 'Announcement')>Announcement</option></select></div>
    <div><label for="event_date">Date</label><input id="event_date" type="date" name="event_date" value="{{ old('event_date') }}"></div>
  </div>
  <div style="margin:16px 0"><label for="body">Details</label><textarea id="body" name="body" rows="4">{{ old('body') }}</textarea></div>
  <div class="row" style="justify-content:flex-start"><button class="btn">Save</button><a class="btn2" href="{{ route('events.index') }}">Cancel</a></div>
</form>
@endsection
