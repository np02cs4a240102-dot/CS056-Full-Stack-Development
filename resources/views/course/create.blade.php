<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Create Course</title>
    <link rel="stylesheet" href="/css/app.css">
</head>
<body>
    <div class="page">
        <h1>Create Course</h1>
        <p class="subtitle">Add a new course to the catalogue.</p>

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

        <form action="/courses" method="POST">
            @csrf

            <div class="field">
                <label for="name">Name</label>
                <input type="text" id="name" name="name" value="{{ old('name') }}">
            </div>

            <div class="field">
                <label for="description">Description</label>
                <textarea id="description" name="description">{{ old('description') }}</textarea>
            </div>

            <div class="field">
                <label for="duration">Duration (weeks)</label>
                <input type="number" id="duration" name="duration" min="1" value="{{ old('duration') }}">
            </div>

            <div class="field">
                <label for="fee">Fee</label>
                <input type="number" id="fee" name="fee" step="0.01" min="0" value="{{ old('fee') }}">
            </div>

            <div class="field">
                <label for="difficulty">Difficulty</label>
                <select id="difficulty" name="difficulty">
                    @foreach(['Easy', 'Medium', 'Hard'] as $level)
                        <option value="{{ $level }}" {{ old('difficulty') === $level ? 'selected' : '' }}>
                            {{ $level }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="field checkbox-row">
                <input type="hidden" name="is_active" value="0">
                <input type="checkbox" id="is_active" name="is_active" value="1" {{ old('is_active', true) ? 'checked' : '' }}>
                <label for="is_active">Course is currently active</label>
            </div>

            <button type="submit">Create Course</button>
        </form>

        <a class="back-link" href="/courses">Back to Courses</a>
    </div>
</body>
</html>
