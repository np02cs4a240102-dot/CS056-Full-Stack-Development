<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Course Details</title>
    <link rel="stylesheet" href="/css/app.css">
</head>
<body>
    <div class="page">
        <h1>Course Details</h1>
        <p class="subtitle">Record #{{ $course->id }}</p>

        @if(session('success'))
            <div class="flash">{{ session('success') }}</div>
        @endif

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

        <a href="/courses/{{ $course->id }}/edit">Edit course</a>

        <br>
        <a class="back-link" href="/courses">Back to Courses</a>
    </div>
</body>
</html>
