<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Students</title>
    <link rel="stylesheet" href="/css/app.css">
</head>
<body>
    <div class="page">
        <div class="topbar">
            <h1>Students</h1>
            <a href="/students/create">+ Add student</a>
        </div>
        <p class="subtitle">All students currently registered with the institute.</p>

        @if(session('success'))
            <div class="flash">{{ session('success') }}</div>
        @endif

        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Date of birth</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($students as $student)
                    <tr>
                        <td>{{ $student->id }}</td>
                        <td>{{ $student->name }}</td>
                        <td>{{ $student->email }}</td>
                        <td>{{ $student->phone }}</td>
                        <td>{{ $student->date_of_birth ?? '—' }}</td>
                        <td class="actions">
                            <a href="/students/{{ $student->id }}">View</a>
                            <a href="/students/{{ $student->id }}/edit">Edit</a>

                            <form class="inline-form" action="/students/{{ $student->id }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button class="danger" type="submit">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="muted">No students found. Add the first one to get started.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <a class="back-link" href="/">Back to home</a>
    </div>
</body>
</html>
