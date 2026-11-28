@extends('layouts.app')
@section('title', 'Referrals')
@section('content')
<div class="row head"><div><h1>Referral tracking</h1><div class="muted">Follow each referral from intake to closure</div></div><a class="btn" href="{{ route('referrals.create') }}">+ New Referral</a></div>
<div class="card">
  <div class="row" style="justify-content:flex-start;margin-bottom:16px">
    <a class="chip {{ request('status') ? '' : 'on' }}" href="{{ route('referrals.index') }}">All</a>
    @foreach(\App\Models\Referral::STATUSES as $s)
      <a class="chip {{ request('status') === $s ? 'on' : '' }}" href="{{ route('referrals.index', ['status' => $s]) }}">{{ $s }}</a>
    @endforeach
    <form method="GET" style="margin-left:auto">
      @if(request('status'))<input type="hidden" name="status" value="{{ request('status') }}">@endif
      <select name="concern" onchange="this.form.submit()" aria-label="Filter by diagnosis" style="min-width:200px">
        <option value="">All diagnoses / concerns</option>
        @foreach($concerns as $c)<option value="{{ $c }}" @selected(request('concern') === $c)>{{ $c }}</option>@endforeach
      </select>
    </form>
  </div>
  <div class="scroll"><table>
    <tr><th>Ref #</th><th>Student</th><th>Referred by</th><th>Concern</th><th>Date</th><th>Status</th><th></th></tr>
    @forelse($referrals as $r)
      <tr><td>R-{{ $r->id }}</td><td><strong>{{ $r->student->full_name }}</strong><div class="muted">{{ $r->student->course_year }}</div></td>
        <td>{{ $r->referred_by }}</td><td>{{ $r->concern }}</td><td>{{ $r->referral_date->format('M j') }}</td>
        <td><span class="badge {{ ['Pending' => 'bp', 'Ongoing' => 'bo', 'Closed' => 'bc'][$r->status] ?? 'bc' }}">{{ $r->status }}</span></td>
        <td><a href="{{ route('referrals.edit', $r) }}">Update</a></td></tr>
    @empty
      <tr><td colspan="7" class="muted">No referrals found.</td></tr>
    @endforelse
  </table></div>
  {{ $referrals->links() }}
</div>
@endsection
