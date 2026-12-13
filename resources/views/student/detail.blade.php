<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Student Details</title>
    <link rel="stylesheet" href="/css/app.css">
</head>
<body>
    <div class="page">
        <h1>Student Details</h1>
        <p class="subtitle">Record #{{ $student->id }}</p>

        @if(session('success'))
            <div class="flash">{{ session('success') }}</div>
        @endif

        <dl class="details">
            <dt>Name</dt>
            <dd>{{ $student->name }}</dd>

            <dt>Email</dt>
            <dd>{{ $student->email }}</dd>

            <dt>Phone</dt>
            <dd>{{ $student->phone }}</dd>

            <dt>Address</dt>
            <dd>{{ $student->address ?? '—' }}</dd>

            <dt>Date of birth</dt>
            <dd>
                @if($student->date_of_birth)
                    {{ \Illuminate\Support\Carbon::parse($student->date_of_birth)->format('d M Y') }}
                @else
                    —
                @endif
            </dd>

            <dt>Created at</dt>
            <dd>{{ $student->created_at?->format('d M Y, H:i') }}</dd>
        </dl>

        <a href="/students/{{ $student->id }}/edit">Edit student</a>

        <br>
        <a class="back-link" href="/students">Back to Students</a>
    </div>
</body>
</html>
