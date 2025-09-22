@csrf
<div class="mb-3">
  <label class="block">Name</label>
  <input type="text" name="name" value="{{ old('name', $section->name ?? '') }}" class="border p-2 w-full">
  @error('name')<div class="text-red-600 text-sm">{{ $message }}</div>@enderror
  </div>
<div class="mb-3">
  <label class="block">Code</label>
  <input type="text" name="code" value="{{ old('code', $section->code ?? '') }}" class="border p-2 w-full">
  @error('code')<div class="text-red-600 text-sm">{{ $message }}</div>@enderror
  </div>
<button class="underline">Save</button>


