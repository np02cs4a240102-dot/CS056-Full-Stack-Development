<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Edit Course</title>
    <link rel="stylesheet" href="/css/app.css">
</head>
<body>
    <div class="page">
        <h1>Edit Course</h1>
        <p class="subtitle">Update the details of {{ $course->name }}.</p>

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

        <form action="/courses/{{ $course->id }}" method="POST">
            @csrf
            @method('PUT')

            <div class="field">
                <label for="name">Name</label>
                <input type="text" id="name" name="name" value="{{ old('name', $course->name) }}">
            </div>

            <div class="field">
                <label for="description">Description</label>
                <textarea id="description" name="description">{{ old('description', $course->description) }}</textarea>
            </div>

            <div class="field">
                <label for="duration">Duration (weeks)</label>
                <input type="number" id="duration" name="duration" min="1" value="{{ old('duration', $course->duration) }}">
            </div>

            <div class="field">
                <label for="fee">Fee</label>
                <input type="number" id="fee" name="fee" step="0.01" min="0" value="{{ old('fee', $course->fee) }}">
            </div>

            <div class="field">
                <label for="difficulty">Difficulty</label>
                <select id="difficulty" name="difficulty">
                    @foreach(['Easy', 'Medium', 'Hard'] as $level)
                        <option value="{{ $level }}" {{ old('difficulty', $course->difficulty) === $level ? 'selected' : '' }}>
                            {{ $level }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="field checkbox-row">
                <input type="hidden" name="is_active" value="0">
                <input type="checkbox" id="is_active" name="is_active" value="1" {{ old('is_active', $course->is_active) ? 'checked' : '' }}>
                <label for="is_active">Course is currently active</label>
            </div>

            <button type="submit">Update Course</button>
        </form>

        <a class="back-link" href="/courses">Back to Courses</a>
    </div>
</body>
</html>
