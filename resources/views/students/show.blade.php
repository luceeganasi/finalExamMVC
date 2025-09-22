@extends('layouts.app')

@section('content')
  <div class="mb-4">
    <h1 class="text-xl font-semibold">{{ $student->last_name }}, {{ $student->first_name }}</h1>
    <div>{{ $student->email }}</div>
    <div>Section: {{ $student->section?->name }}</div>
  </div>
@endsection


