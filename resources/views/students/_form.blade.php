@csrf
<div class="mb-3">
  <label class="block">First name</label>
  <input type="text" name="first_name" value="{{ old('first_name', $student->first_name ?? '') }}" class="border p-2 w-full">
  @error('first_name')<div class="text-red-600 text-sm">{{ $message }}</div>@enderror
  </div>
<div class="mb-3">
  <label class="block">Last name</label>
  <input type="text" name="last_name" value="{{ old('last_name', $student->last_name ?? '') }}" class="border p-2 w-full">
  @error('last_name')<div class="text-red-600 text-sm">{{ $message }}</div>@enderror
  </div>
<div class="mb-3">
  <label class="block">Email</label>
  <input type="email" name="email" value="{{ old('email', $student->email ?? '') }}" class="border p-2 w-full">
  @error('email')<div class="text-red-600 text-sm">{{ $message }}</div>@enderror
  </div>
<div class="mb-3">
  <label class="block">Section</label>
  <select name="section_id" class="border p-2 w-full">
    <option value="">-- Choose section --</option>
    @foreach($sections as $id => $name)
      <option value="{{ $id }}" @selected(old('section_id', $student->section_id ?? '') == $id)>{{ $name }}</option>
    @endforeach
  </select>
  @error('section_id')<div class="text-red-600 text-sm">{{ $message }}</div>@enderror
  </div>
<button class="underline">Save</button>


