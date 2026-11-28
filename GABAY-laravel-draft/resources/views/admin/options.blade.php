@extends('layouts.app')
@section('title', 'Dropdown Options')
@section('content')
<div class="head"><h1>Dropdown options</h1><div class="muted">Add, edit, and remove the choices shown in forms (courses, diagnosis options, referral sources)</div></div>
@foreach(\App\Models\FieldOption::GROUPS as $key => $title)
  <div class="card"><h2>{{ $title }}</h2>
    <div class="row" style="justify-content:flex-start;margin-bottom:12px">
      @forelse(($options[$key] ?? collect()) as $o)
        <form method="POST" action="{{ route('admin.options.destroy', $o) }}" class="chip">@csrf @method('DELETE'){{ $o->label }} <button style="border:0;background:none;cursor:pointer" aria-label="Remove {{ $o->label }}">✕</button></form>
      @empty <span class="muted">None yet.</span> @endforelse
    </div>
    <form method="POST" action="{{ route('admin.options.store') }}" class="row" style="justify-content:flex-start">@csrf
      <input type="hidden" name="group" value="{{ $key }}"><input name="label" placeholder="Add an option" aria-label="New option for {{ $title }}" style="max-width:300px" required><button class="btn2">Add</button></form>
  </div>
@endforeach
@endsection
