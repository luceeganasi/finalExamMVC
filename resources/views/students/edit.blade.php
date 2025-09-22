@extends('layouts.app')

@section('content')
  <h1 class="text-xl font-semibold mb-4">Edit Student</h1>
  <form action="{{ route('students.update', $student) }}" method="POST">
    @method('PUT')
    @include('students._form')
  </form>
@endsection


