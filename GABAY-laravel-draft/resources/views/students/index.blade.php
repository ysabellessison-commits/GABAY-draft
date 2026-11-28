@extends('layouts.app')
@section('title', 'Students')
@section('content')
<div class="row head"><div><h1>Student records</h1><div class="muted">Confidential records show only to admins and the assigned staff member</div></div><a class="btn" href="{{ route('students.create') }}">+ New Record</a></div>
<div class="card">
  <form method="GET" class="row" style="margin-bottom:16px">
    <input name="q" value="{{ request('q') }}" placeholder="Search name or student ID" aria-label="Search" style="max-width:280px">
    <select name="concern" aria-label="Filter by diagnosis or concern" style="max-width:240px">
      <option value="">All diagnoses / concerns</option>
      @foreach($concerns as $c)<option value="{{ $c }}" @selected(request('concern') === $c)>{{ $c }}</option>@endforeach
    </select>
    <button class="btn2">Filter</button>
  </form>
  <div class="scroll"><table>
    <tr><th>Student ID</th><th>Name</th><th>Course / Section</th><th>Concern</th><th>Type</th><th></th></tr>
    @forelse($students as $s)
      <tr><td>{{ $s->student_no }}</td><td><strong>{{ $s->full_name }}</strong></td><td>{{ $s->course_year }}</td><td>{{ $s->concern }}</td>
        <td><span class="badge {{ $s->is_confidential ? 'bp' : 'bo' }}">{{ $s->is_confidential ? 'Confidential' : 'General' }}</span></td>
        <td><a href="{{ route('students.show', $s) }}">View</a></td></tr>
    @empty
      <tr><td colspan="6" class="muted">No records found.</td></tr>
    @endforelse
  </table></div>
  {{ $students->links() }}
</div>
@endsection
