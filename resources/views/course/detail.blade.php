@extends('layouts.app')

@section('title', 'Course Details')

@section('content')
    <h1>Course Details</h1>
    <p class="subtitle">Record #{{ $course->id }}</p>

    <dl class="details">
        <dt>Name</dt>
        <dd>{{ $course->name }}</dd>

        <dt>Description</dt>
        <dd>{{ $course->description ?? '—' }}</dd>

        <dt>Duration</dt>
        <dd>{{ $course->duration }} weeks</dd>

        <dt>Fee</dt>
        <dd>{{ number_format($course->fee, 2) }}</dd>

        <dt>Difficulty</dt>
        <dd>
            <span class="badge {{ strtolower($course->difficulty) }}">{{ $course->difficulty }}</span>
        </dd>

        <dt>Status</dt>
        <dd>
            @if($course->is_active)
                <span class="badge on">Active</span>
            @else
                <span class="badge off">Inactive</span>
            @endif
        </dd>

        <dt>Created at</dt>
        <dd>{{ $course->created_at?->format('d M Y, H:i') }}</dd>
    </dl>

    <a href="{{ route('courses.edit', $course) }}">Edit course</a>

    <br>
    <a class="back-link" href="{{ route('courses.index') }}">Back to Courses</a>
@endsection
