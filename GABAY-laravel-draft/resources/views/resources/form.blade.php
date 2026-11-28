@extends('layouts.app')
@section('title', 'Add resource')
@section('content')
<div class="head"><h1>Add mental health resource</h1></div>
<form method="POST" action="{{ route('resources.store') }}" class="card">
  @csrf
  <div class="grid g2">
    <div><label for="type">Type</label><select id="type" name="type"><option value="Professional" @selected(old('type') === 'Professional')>Professional</option><option value="Institute" @selected(old('type') === 'Institute')>Institute</option></select></div>
    <div><label for="name">Name (required)</label><input id="name" name="name" value="{{ old('name') }}" required></div>
    <div><label for="specialty">Specialty</label><input id="specialty" name="specialty" value="{{ old('specialty') }}"></div>
    <div><label for="contact">Contact</label><input id="contact" name="contact" value="{{ old('contact') }}"></div>
    <div><label for="address">Address</label><input id="address" name="address" value="{{ old('address') }}"></div>
  </div>
  <div class="row" style="justify-content:flex-start;margin-top:16px"><button class="btn">Save</button><a class="btn2" href="{{ route('resources.index') }}">Cancel</a></div>
</form>
@endsection
