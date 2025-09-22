@extends('layouts.app')

@section('content')
  <h1 class="text-xl font-semibold mb-4">New Student</h1>
  <form action="{{ route('students.store') }}" method="POST">
    @include('students._form')
  </form>
@endsection


