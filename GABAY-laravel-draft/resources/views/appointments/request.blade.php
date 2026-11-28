@extends('layouts.app')
@section('title', 'Request an appointment')
@section('content')
<div class="card">
  <h1>Request an appointment</h1>
  <div class="muted" style="margin:6px 0 20px">Consultation and counseling · DLSAU Guidance Office</div>
  <form method="POST" action="{{ route('appointments.store') }}">
    @csrf
    <div style="margin-bottom:14px"><label for="requester_type">I am a</label><select id="requester_type" name="requester_type">@foreach(['Student', 'Teacher', 'Parent'] as $t)<option @selected(old('requester_type') === $t)>{{ $t }}</option>@endforeach</select></div>
    <div style="margin-bottom:14px"><label for="requester_name">Full name</label><input id="requester_name" name="requester_name" value="{{ old('requester_name') }}" required></div>
    <div style="margin-bottom:14px"><label for="email">Email</label><input id="email" type="email" name="email" value="{{ old('email') }}"></div>
    <div style="margin-bottom:14px"><label for="student_no">Student ID (if the appointment is about a student)</label><input id="student_no" name="student_no" value="{{ old('student_no') }}"></div>
    <div style="margin-bottom:14px"><label for="preferred_date">Preferred date</label><input id="preferred_date" type="date" name="preferred_date" value="{{ old('preferred_date') }}" required></div>
    <div style="margin-bottom:18px"><label for="reason">Reason</label><textarea id="reason" name="reason" rows="4" required>{{ old('reason') }}</textarea></div>
    <button class="btn" style="width:100%">Send request</button>
  </form>
  <p class="muted" style="margin-top:16px"><a href="{{ route('login') }}">Staff sign in</a></p>
</div>
@endsection
