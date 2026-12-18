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

    <div class="toolbar">
        <div class="search-field">
            <label for="course-search">Search courses</label>
            <input
                type="search"
                id="course-search"
                placeholder="Search by course name..."
                autocomplete="off"
            >
        </div>
    </div>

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
        <tbody id="course-results">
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

    <script>
        const courseSearchInput = document.querySelector('#course-search');
        const courseResults = document.querySelector('#course-results');
        const courseColumnCount = 8;

        let courseSearchTimeout;
        let courseController = null;

        function escapeHtml(value) {
            return String(value)
                .replaceAll('&', '&amp;')
                .replaceAll('<', '&lt;')
                .replaceAll('>', '&gt;')
                .replaceAll('"', '&quot;');
        }

        function buildTableRow(course) {
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') ?? '';
            const difficulty = escapeHtml(course.difficulty);
            const status = course.is_active
                ? '<span class="badge on">Active</span>'
                : '<span class="badge off">Inactive</span>';

            return `
                <tr>
                    <td>${course.id}</td>
                    <td>${escapeHtml(course.name)}</td>
                    <td>${course.duration} weeks</td>
                    <td>${Number(course.fee).toFixed(2)}</td>
                    <td><span class="badge ${difficulty.toLowerCase()}">${difficulty}</span></td>
                    <td>${status}</td>
                    <td>${escapeHtml(course.owner ?? '—')}</td>
                    <td class="actions">
                        <a href="/courses/${course.id}">View</a>
                        <a href="/courses/${course.id}/edit">Edit</a>
                        <form class="inline-form" action="/courses/${course.id}" method="POST"
                              onsubmit="return confirm('Are you sure you want to delete this record?')">
                            <input type="hidden" name="_token" value="${csrfToken}" autocomplete="off">
                            <input type="hidden" name="_method" value="DELETE">
                            <button class="danger" type="submit">Delete</button>
                        </form>
                    </td>
                </tr>
            `;
        }

        function showCourseMessage(message) {
            courseResults.innerHTML = `
                <tr>
                    <td colspan="${courseColumnCount}" class="muted">${message}</td>
                </tr>
            `;
        }

        async function searchCourses(search) {
            // Cancel the request that is still running, if there is one.
            if (courseController) {
                courseController.abort();
            }
            courseController = new AbortController();

            const params = new URLSearchParams({ search });

            try {
                const response = await fetch(`/courses/search?${params}`, {
                    headers: { 'Accept': 'application/json' },
                    signal: courseController.signal,
                });

                if (!response.ok) {
                    throw new Error(`Search failed with status ${response.status}`);
                }

                const data = await response.json();

                if (data.courses.length === 0) {
                    showCourseMessage('No courses found.');
                    return;
                }

                courseResults.innerHTML = data.courses.map(buildTableRow).join('');
            } catch (error) {
                if (error.name === 'AbortError') {
                    return;
                }

                showCourseMessage('Could not load courses. Please check your connection and try again.');
            }
        }

        courseSearchInput.addEventListener('input', function () {
            clearTimeout(courseSearchTimeout);

            courseSearchTimeout = setTimeout(() => {
                searchCourses(this.value.trim());
            }, 300);
        });
    </script>
@endsection
