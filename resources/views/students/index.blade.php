@extends('layouts.app')

@section('content')
<div class="flex justify-between items-center mb-4">
    <h1 class="text-xl font-semibold">Students</h1>
    <a href="{{ route('students.create') }}" class="underline">New Student</a>
  </div>

  <table class="w-full border-collapse">
    <thead>
      <tr>
        <th class="text-left border-b p-2">Name</th>
        <th class="text-left border-b p-2">Email</th>
        <th class="text-left border-b p-2">Section</th>
        <th class="text-left border-b p-2">Actions</th>
      </tr>
    </thead>
    <tbody>
      @forelse($students as $student)
        <tr>
          <td class="border-b p-2">{{ $student->last_name }}, {{ $student->first_name }}</td>
          <td class="border-b p-2">{{ $student->email }}</td>
          <td class="border-b p-2">{{ $student->section?->name }}</td>
          <td class="border-b p-2">
            <a href="{{ route('students.show', $student) }}" class="underline">View</a>
            <a href="{{ route('students.edit', $student) }}" class="underline ml-2">Edit</a>
            <form action="{{ route('students.destroy', $student) }}" method="POST" class="inline">
              @csrf
              @method('DELETE')
              <button class="underline ml-2" onclick="return confirm('Delete student?')">Delete</button>
            </form>
          </td>
        </tr>
      @empty
        <tr><td colspan="4" class="p-4 text-center">No students.</td></tr>
      @endforelse
    </tbody>
  </table>

  <div class="mt-4">{{ $students->links() }}</div>
@endsection


