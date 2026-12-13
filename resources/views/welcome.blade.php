@extends('layouts.app')

@section('title', 'Training Institute')

@section('content')
    <h1>Training Institute</h1>
    <p class="subtitle">Course and student management system</p>

    <div class="cards">
        <div class="card">
            <h2>Students</h2>
            <p>Add new students, update their details and remove the ones who have left.</p>
            <a href="{{ route('students.index') }}">Open students</a>
        </div>

        <div class="card">
            <h2>Courses</h2>
            <p>Keep the course catalogue up to date with duration, fee and difficulty.</p>
            <a href="{{ route('courses.index') }}">Open courses</a>
        </div>
    </div>
@endsection
