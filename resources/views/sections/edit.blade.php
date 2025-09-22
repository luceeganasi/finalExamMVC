@extends('layouts.app')

@section('content')
  <h1 class="text-xl font-semibold mb-4">Edit Section</h1>
  <form action="{{ route('sections.update', $section) }}" method="POST">
    @method('PUT')
    @include('sections._form')
  </form>
@endsection


