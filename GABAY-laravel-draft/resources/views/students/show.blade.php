@extends('layouts.app')
@section('title', $student->full_name)
@section('content')
<div class="row head">
  <div><h1>{{ $student->full_name }}</h1><div class="muted">{{ $student->student_no }} · <span class="badge {{ $student->is_confidential ? 'bp' : 'bo' }}">{{ $student->is_confidential ? 'Confidential' : 'General' }}</span></div></div>
  <div class="row" style="gap:8px">
    <a class="btn2" href="{{ route('students.pdf', $student) }}">Download PDF</a>
    <a class="btn2" href="{{ route('students.edit', $student) }}">Edit</a>
    @if(auth()->user()->isAdmin())
      <form method="POST" action="{{ route('students.destroy', $student) }}" onsubmit="return confirm('Delete this record permanently?')">@csrf @method('DELETE')<button class="btn danger">Delete</button></form>
    @endif
  </div>
</div>
<div class="card"><h2>Personal information</h2><dl class="info">
  @foreach(['course_year' => 'Course / section', 'sex' => 'Sex', 'contact_no' => 'Contact number', 'address' => 'Address', 'guardian_name' => 'Guardian', 'guardian_contact' => 'Guardian contact', 'concern' => 'Diagnosis / concern'] as $f => $label)
    <dt>{{ $label }}</dt><dd>{{ $student->{$f} ?: '-' }}</dd>
  @endforeach
  <dt>Birthdate</dt><dd>{{ optional($student->birthdate)->format('M j, Y') ?: '-' }}</dd>
  <dt>Date visited</dt><dd>{{ optional($student->date_visited)->format('M j, Y') ?: '-' }}</dd>
  <dt>Assigned to</dt><dd>{{ optional($student->counselor)->name ?: '-' }}</dd>
</dl></div>
<div class="card"><h2>Family background, conditions, and career</h2><dl class="info">
  <dt>Family background</dt><dd>{{ $student->family_background ?: '-' }}</dd>
  <dt>Current conditions</dt><dd>{{ $student->current_conditions ?: '-' }}</dd>
  <dt>Career information</dt><dd>{{ $student->career_info ?: '-' }}</dd>
</dl></div>
<div class="card"><div class="row"><h2>Referrals</h2><a href="{{ route('referrals.create') }}">+ Log referral</a></div>
  @forelse($student->referrals as $r)
    <div style="padding:8px 0;border-top:1px solid #E8EEEB">{{ $r->referral_date->format('M j, Y') }} · {{ $r->concern ?: 'No concern listed' }} · {{ $r->referred_by }} · <span class="badge {{ ['Pending' => 'bp', 'Ongoing' => 'bo', 'Closed' => 'bc'][$r->status] }}">{{ $r->status }}</span></div>
  @empty
    <div class="muted">No referrals yet.</div>
  @endforelse
</div>
@endsection
