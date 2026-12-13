<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Courses</title>
    <link rel="stylesheet" href="/css/app.css">
</head>
<body>
    <div class="page">
        <div class="topbar">
            <h1>Courses</h1>
            <a href="/courses/create">+ Add course</a>
        </div>
        <p class="subtitle">Every course the institute currently offers.</p>

        @if(session('success'))
            <div class="flash">{{ session('success') }}</div>
        @endif

        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Duration</th>
                    <th>Fee</th>
                    <th>Difficulty</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($courses as $course)
                    <tr>
                        <td>{{ $course->id }}</td>
                        <td>{{ $course->name }}</td>
                        <td>{{ $course->duration }} weeks</td>
                        <td>{{ number_format($course->fee, 2) }}</td>
                        <td>
                            <span class="badge {{ strtolower($course->difficulty) }}">{{ $course->difficulty }}</span>
                        </td>
                        <td>
                            @if($course->is_active)
                                <span class="badge on">Active</span>
                            @else
                                <span class="badge off">Inactive</span>
                            @endif
                        </td>
                        <td class="actions">
                            <a href="/courses/{{ $course->id }}">View</a>
                            <a href="/courses/{{ $course->id }}/edit">Edit</a>

                            <form class="inline-form" action="/courses/{{ $course->id }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button class="danger" type="submit">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="muted">No courses found. Add the first one to get started.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <a class="back-link" href="/">Back to home</a>
    </div>
</body>
</html>
