<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Edit Student</title>
    <link rel="stylesheet" href="/css/app.css">
</head>
<body>
    <div class="page">
        <h1>Edit Student</h1>
        <p class="subtitle">Update the details of {{ $student->name }}.</p>

        @if($errors->any())
            <div class="errors">
                <h3>Please fix the following errors:</h3>
                <ul>
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="/students/{{ $student->id }}" method="POST">
            @csrf
            @method('PUT')

            <div class="field">
                <label for="name">Name</label>
                <input type="text" id="name" name="name" value="{{ old('name', $student->name) }}">
            </div>

            <div class="field">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" value="{{ old('email', $student->email) }}">
            </div>

            <div class="field">
                <label for="phone">Phone</label>
                <input type="text" id="phone" name="phone" value="{{ old('phone', $student->phone) }}">
            </div>

            <div class="field">
                <label for="address">Address</label>
                <textarea id="address" name="address">{{ old('address', $student->address) }}</textarea>
            </div>

            <div class="field">
                <label for="date_of_birth">Date of Birth</label>
                <input
                    type="date"
                    id="date_of_birth"
                    name="date_of_birth"
                    value="{{ old('date_of_birth', $student->date_of_birth) }}"
                >
            </div>

            <button type="submit">Update Student</button>
        </form>

        <a class="back-link" href="/students">Back to Students</a>
    </div>
</body>
</html>
