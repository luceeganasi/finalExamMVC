@extends('layouts.app')

@section('content')
  <div class="mb-4">
    <h1 class="text-xl font-semibold">{{ $section->name }} ({{ $section->code }})</h1>
  </div>

  <h2 class="font-semibold mb-2">Students</h2>
  <ul class="list-disc pl-5">
    @forelse($section->students as $student)
      <li>{{ $student->last_name }}, {{ $student->first_name }}</li>
    @empty
      <li>No students in this section.</li>
    @endforelse
  </ul>
@endsection


