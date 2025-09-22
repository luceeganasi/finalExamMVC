@extends('layouts.app')

@section('content')
<div class="flex justify-between items-center mb-4">
    <h1 class="text-xl font-semibold">Sections</h1>
    <a href="{{ route('sections.create') }}" class="underline">New Section</a>
  </div>

  <table class="w-full border-collapse">
    <thead>
      <tr>
        <th class="text-left border-b p-2">Name</th>
        <th class="text-left border-b p-2">Code</th>
        <th class="text-left border-b p-2">Actions</th>
      </tr>
    </thead>
    <tbody>
      @forelse($sections as $section)
        <tr>
          <td class="border-b p-2">{{ $section->name }}</td>
          <td class="border-b p-2">{{ $section->code }}</td>
          <td class="border-b p-2">
            <a href="{{ route('sections.show', $section) }}" class="underline">View</a>
            <a href="{{ route('sections.edit', $section) }}" class="underline ml-2">Edit</a>
            <form action="{{ route('sections.destroy', $section) }}" method="POST" class="inline">
              @csrf
              @method('DELETE')
              <button class="underline ml-2" onclick="return confirm('Delete section?')">Delete</button>
            </form>
          </td>
        </tr>
      @empty
        <tr><td colspan="3" class="p-4 text-center">No sections.</td></tr>
      @endforelse
    </tbody>
  </table>

  <div class="mt-4">{{ $sections->links() }}</div>
@endsection


