<!doctype html>
<html><head><meta charset="utf-8"><style>
body{font-family:DejaVu Sans,sans-serif;font-size:12px;color:#111}
h1{font-size:16px;margin:0}h2{font-size:13px;margin:18px 0 6px;border-bottom:1px solid #444;padding-bottom:3px}
table{width:100%;border-collapse:collapse}td,th{padding:4px 6px;vertical-align:top;text-align:left}td.l{width:30%;font-weight:bold}
</style></head><body>
<h1>DLSAU Guidance Office</h1>
<div>Student Personal Information Form (SPIF){{ $student->is_confidential ? ' - CONFIDENTIAL' : '' }}</div>
<h2>Personal information</h2>
<table>
<tr><td class="l">Student ID</td><td>{{ $student->student_no }}</td></tr>
<tr><td class="l">Full name</td><td>{{ $student->full_name }}</td></tr>
<tr><td class="l">Course / section</td><td>{{ $student->course_year }}</td></tr>
<tr><td class="l">Birthdate</td><td>{{ optional($student->birthdate)->format('M j, Y') }}</td></tr>
<tr><td class="l">Sex</td><td>{{ $student->sex }}</td></tr>
<tr><td class="l">Contact number</td><td>{{ $student->contact_no }}</td></tr>
<tr><td class="l">Address</td><td>{{ $student->address }}</td></tr>
<tr><td class="l">Guardian</td><td>{{ $student->guardian_name }} {{ $student->guardian_contact }}</td></tr>
</table>
<h2>Family background</h2><div>{!! nl2br(e($student->family_background)) !!}</div>
<h2>Current conditions</h2><div>{!! nl2br(e($student->current_conditions)) !!}</div>
<h2>Career information</h2><div>{!! nl2br(e($student->career_info)) !!}</div>
<h2>Case details</h2>
<table>
<tr><td class="l">Diagnosis / concern</td><td>{{ $student->concern }}</td></tr>
<tr><td class="l">Date visited</td><td>{{ optional($student->date_visited)->format('M j, Y') }}</td></tr>
</table>
<h2>Referrals</h2>
<table><tr><th>Date</th><th>Referred by</th><th>Concern</th><th>Status</th></tr>
@foreach($student->referrals as $r)<tr><td>{{ $r->referral_date->format('M j, Y') }}</td><td>{{ $r->referred_by }}</td><td>{{ $r->concern }}</td><td>{{ $r->status }}</td></tr>@endforeach
</table>
<p style="margin-top:24px;font-size:10px">Generated {{ now()->format('M j, Y g:i A') }}</p>
</body></html>
