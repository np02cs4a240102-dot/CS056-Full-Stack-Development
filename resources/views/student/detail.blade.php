@extends('layouts.app')

@section('title', 'Student Details')

@section('content')
    <h1>Student Details</h1>
    <p class="subtitle">Record #{{ $student->id }}</p>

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
        <dd>{{ $student->date_of_birth?->format('d M Y') ?? '—' }}</dd>

        <dt>Age</dt>
        <dd>{{ $student->age ?? 'Not available' }}</dd>

        <dt>Created at</dt>
        <dd>{{ $student->created_at?->format('d M Y, H:i') }}</dd>
    </dl>

    <a href="{{ route('students.edit', $student) }}">Edit student</a>

    <br>
    <a class="back-link" href="{{ route('students.index') }}">Back to Students</a>
@endsection
