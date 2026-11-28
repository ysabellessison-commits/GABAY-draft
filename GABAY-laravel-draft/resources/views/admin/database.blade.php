@extends('layouts.app')
@section('title', 'Database')
@section('content')
<div class="head"><h1>Database access</h1><div class="muted">View table sizes and export tables as CSV. Every export is written to the audit log.</div></div>
<div class="card"><div class="scroll"><table>
  <tr><th>Table</th><th>Rows</th><th></th></tr>
  @foreach($tables as $name => $count)
    <tr><td>{{ $name }}</td><td>{{ $count }}</td><td><a href="{{ route('admin.database.export', $name) }}">Export CSV</a></td></tr>
  @endforeach
</table></div></div>
<div class="card"><h2>Backups</h2><div class="muted">A full backup is made from the database server (for example, phpMyAdmin Export, or <code>mysqldump gabay &gt; backup.sql</code>). Schedule this regularly and store copies off the server.</div></div>
@endsection
