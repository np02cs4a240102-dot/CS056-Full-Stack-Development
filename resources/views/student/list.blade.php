@extends('layouts.app')

@section('title', 'Students')

@section('content')
    <div class="topbar">
        <h1>Students</h1>
        <a href="{{ route('students.create') }}">+ Add student</a>
    </div>
    <p class="subtitle">All students currently registered with the institute.</p>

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
                    <td>{{ $student->date_of_birth?->format('d M Y') ?? '—' }}</td>
                    <td class="actions">
                        <a href="{{ route('students.show', $student) }}">View</a>
                        <a href="{{ route('students.edit', $student) }}">Edit</a>

                        <form class="inline-form" action="{{ route('students.destroy', $student) }}" method="POST">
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
@endsection
