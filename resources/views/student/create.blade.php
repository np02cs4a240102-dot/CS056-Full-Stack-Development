@extends('layouts.app')

@section('title', 'Create Student')

@section('content')
    <h1>Create Student</h1>
    <p class="subtitle">Fill in the student details and save the record.</p>

    @include('partials.errors')

    <form action="{{ route('students.store') }}" method="POST">
        @csrf

        <div class="field">
            <label for="name">Name</label>
            <input type="text" id="name" name="name" value="{{ old('name') }}">
        </div>

        <div class="field">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" value="{{ old('email') }}">
        </div>

        <div class="field">
            <label for="phone">Phone</label>
            <input type="text" id="phone" name="phone" value="{{ old('phone') }}">
        </div>

        <div class="field">
            <label for="address">Address</label>
            <textarea id="address" name="address">{{ old('address') }}</textarea>
        </div>

        <div class="field">
            <label for="date_of_birth">Date of Birth</label>
            <input type="date" id="date_of_birth" name="date_of_birth" value="{{ old('date_of_birth') }}">
        </div>

        <button type="submit">Create Student</button>
    </form>

    <a class="back-link" href="{{ route('students.index') }}">Back to Students</a>
@endsection
