@extends('layouts.app')

@section('content')
  <h1 class="text-xl font-semibold mb-4">New Section</h1>
  <form action="{{ route('sections.store') }}" method="POST">
    @include('sections._form')
  </form>
@endsection


