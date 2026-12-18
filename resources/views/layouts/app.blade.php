<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Training Institute')</title>
    <link rel="stylesheet" href="/css/app.css">
</head>
<body>
    <div class="page">
        <x-navbar />

        @if(session('success'))
            <div class="flash">{{ session('success') }}</div>
        @endif

        @yield('content')
    </div>
</body>
</html>
