@extends('layouts.app')
@section('title', $referral->exists ? 'Update referral' : 'New referral')
@section('content')
<div class="head"><h1>{{ $referral->exists ? 'Update referral' : 'New referral' }}</h1></div>
<form method="POST" action="{{ $referral->exists ? route('referrals.update', $referral) : route('referrals.store') }}" class="card">
  @csrf
  @if($referral->exists) @method('PUT') @endif
  <div class="grid g2">
    <div><label for="student_id">Student (required)</label><select id="student_id" name="student_id" required><option value="">Select a student</option>
      @foreach($students as $s)<option value="{{ $s->id }}" @selected((string) old('student_id', $referral->student_id) === (string) $s->id)>{{ $s->full_name }} ({{ $s->student_no }})</option>@endforeach</select></div>
    <div><label for="referred_by">Referred by (required)</label><input id="referred_by" name="referred_by" list="sources" value="{{ old('referred_by', $referral->referred_by) }}" required>
      <datalist id="sources">@foreach($sources as $x)<option value="{{ $x }}">@endforeach</datalist></div>
    <div><label for="concern">Diagnosis / concern</label><select id="concern" name="concern"><option value="">-</option>@foreach($concerns as $c)<option @selected(old('concern', $referral->concern) === $c)>{{ $c }}</option>@endforeach</select></div>
    <div><label for="referral_date">Referral date (required)</label><input id="referral_date" type="date" name="referral_date" value="{{ old('referral_date', optional($referral->referral_date)->format('Y-m-d')) }}" required></div>
    <div><label for="status">Status</label><select id="status" name="status">@foreach(\App\Models\Referral::STATUSES as $s)<option @selected(old('status', $referral->status) === $s)>{{ $s }}</option>@endforeach</select></div>
  </div>
  <div style="margin:16px 0"><label for="notes">Notes</label><textarea id="notes" name="notes" rows="4">{{ old('notes', $referral->notes) }}</textarea></div>
  <div class="row" style="justify-content:flex-start"><button class="btn">Save</button><a class="btn2" href="{{ route('referrals.index') }}">Cancel</a></div>
</form>
@endsection
