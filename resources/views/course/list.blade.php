@extends('layouts.app')

@section('title', 'Courses')

@section('content')
    <div class="topbar">
        <h1>Courses</h1>
        <a href="{{ route('courses.create') }}">+ Add course</a>
    </div>
    <p class="subtitle">Every course the institute currently offers.</p>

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
                    <td colspan="7" class="muted">No courses found. Add the first one to get started.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
@endsection
