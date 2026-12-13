<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Training Institute')</title>
    <link rel="stylesheet" href="/css/app.css">
</head>
<body>
    <div class="page">
        <nav class="topnav">
            <a class="brand" href="{{ route('students.index') }}">Training Institute</a>
            <div class="links">
                <a href="{{ route('students.index') }}">Students</a>
                <a href="{{ route('courses.index') }}">Courses</a>
            </div>
        </nav>

        @if(session('success'))
            <div class="flash">{{ session('success') }}</div>
        @endif

        @yield('content')
    </div>
</body>
</html>
