@extends('layouts.app')
@section('title', $student->exists ? 'Edit record' : 'New record')
@section('content')
<div class="head"><h1>{{ $student->exists ? 'Edit student record' : 'New student record' }}</h1><div class="muted">Student Personal Information Form (SPIF)</div></div>
<form method="POST" action="{{ $student->exists ? route('students.update', $student) : route('students.store') }}">
  @csrf
  @if($student->exists) @method('PUT') @endif
  @php $v = fn ($f) => old($f, $student->{$f}); $d = fn ($f) => old($f, optional($student->{$f})->format('Y-m-d')); @endphp
  <div class="card"><h2>Personal information</h2><div class="grid g2">
    <div><label for="student_no">Student ID (required)</label><input id="student_no" name="student_no" value="{{ $v('student_no') }}" required></div>
    <div><label for="full_name">Full name (required)</label><input id="full_name" name="full_name" value="{{ $v('full_name') }}" required></div>
    <div><label for="course_year">Course / grade and section</label>
      <input id="course_year" name="course_year" list="courses" value="{{ $v('course_year') }}">
      <datalist id="courses">@foreach($courses as $c)<option value="{{ $c }}">@endforeach</datalist></div>
    <div><label for="birthdate">Birthdate</label><input id="birthdate" type="date" name="birthdate" value="{{ $d('birthdate') }}"></div>
    <div><label for="sex">Sex</label><select id="sex" name="sex"><option value="">-</option>@foreach(['Male','Female'] as $x)<option @selected($v('sex') === $x)>{{ $x }}</option>@endforeach</select></div>
    <div><label for="contact_no">Contact number</label><input id="contact_no" name="contact_no" value="{{ $v('contact_no') }}"></div>
    <div><label for="address">Address</label><input id="address" name="address" value="{{ $v('address') }}"></div>
    <div><label for="guardian_name">Guardian name</label><input id="guardian_name" name="guardian_name" value="{{ $v('guardian_name') }}"></div>
    <div><label for="guardian_contact">Guardian contact</label><input id="guardian_contact" name="guardian_contact" value="{{ $v('guardian_contact') }}"></div>
  </div></div>
  <div class="card"><h2>Family background, conditions, and career</h2><div class="grid">
    <div><label for="family_background">Family background</label><textarea id="family_background" name="family_background" rows="3">{{ $v('family_background') }}</textarea></div>
    <div><label for="current_conditions">Current conditions</label><textarea id="current_conditions" name="current_conditions" rows="3">{{ $v('current_conditions') }}</textarea></div>
    <div><label for="career_info">Career information</label><textarea id="career_info" name="career_info" rows="3">{{ $v('career_info') }}</textarea></div>
  </div></div>
  <div class="card"><h2>Case details</h2><div class="grid g2">
    <div><label for="concern">Diagnosis / concern</label><select id="concern" name="concern"><option value="">-</option>@foreach($concerns as $c)<option @selected($v('concern') === $c)>{{ $c }}</option>@endforeach</select></div>
    <div><label for="date_visited">Date visited</label><input id="date_visited" type="date" name="date_visited" value="{{ $d('date_visited') }}"></div>
    <div><label for="assigned_to">Assigned to</label><select id="assigned_to" name="assigned_to"><option value="">-</option>@foreach($staff as $u)<option value="{{ $u->id }}" @selected((string) $v('assigned_to') === (string) $u->id)>{{ $u->name }}</option>@endforeach</select></div>
    <div><label>&nbsp;</label><label style="font-weight:400"><input type="checkbox" name="is_confidential" value="1" style="width:auto;min-height:0" @checked(old('is_confidential', $student->is_confidential))> Confidential record (private form)</label></div>
  </div></div>
  <div class="row" style="justify-content:flex-start"><button class="btn">Save record</button><a class="btn2" href="{{ route('students.index') }}">Cancel</a></div>
</form>
@endsection
