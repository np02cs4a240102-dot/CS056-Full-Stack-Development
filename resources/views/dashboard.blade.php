@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    <h1>Dashboard</h1>
    <p class="subtitle">Signed in as {{ $user->name }} ({{ $user->email }}).</p>

    <div class="cards">
        <div class="card">
            <h2>{{ $studentsCount }}</h2>
            <p>Students in the institute. Every registered user can manage them.</p>
            <a href="{{ route('students.index') }}">Open students</a>
        </div>

        <div class="card">
            <h2>{{ $coursesCount }}</h2>
            <p>
                @if($user->role === 'admin')
                    Courses across all staff members.
                @else
                    Courses created by you.
                @endif
            </p>
            <a href="{{ route('courses.index') }}">Open courses</a>
        </div>
    </div>

    <p class="hint">Your role: <strong>{{ $user->role }}</strong></p>
@endsection
