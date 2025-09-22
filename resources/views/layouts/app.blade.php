<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'Library TPS') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        .container{max-width:960px;margin:2rem auto;padding:0 1rem}
        nav a{margin-right:1rem}
        .flash{padding:.5rem 1rem;margin-bottom:1rem;border:1px solid #ddd;background:#f6fff6}
    </style>
    </head>
<body>
    <nav class="container">
        <a href="{{ route('sections.index') }}">Sections</a>
        <a href="{{ route('students.index') }}">Students</a>
    </nav>
    <main class="container">
        @if(session('success'))
            <div class="flash">{{ session('success') }}</div>
        @endif
        @yield('content')
    </main>
</body>
</html>


