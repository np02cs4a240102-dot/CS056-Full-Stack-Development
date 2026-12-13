@extends('layouts.app')

@section('title', 'Courses')

@section('content')
    <div class="topbar">
        <h1>Courses</h1>
        <a href="{{ route('courses.create') }}">+ Add course</a>
    </div>
    <p class="subtitle">
        @if(auth()->user()->role === 'admin')
            Every course in the institute.
        @else
            The courses you created.
        @endif
    </p>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Duration</th>
                <th>Fee</th>
                <th>Difficulty</th>
                <th>Status</th>
                <th>Owner</th>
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
                    <td>{{ $course->user?->name ?? '—' }}</td>
                    <td class="actions">
                        <a href="{{ route('courses.show', $course) }}">View</a>
                        <a href="{{ route('courses.edit', $course) }}">Edit</a>

                        <form class="inline-form" action="{{ route('courses.destroy', $course) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button class="danger" type="submit">Delete</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" class="muted">No courses found. Add the first one to get started.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
@endsection
