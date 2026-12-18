<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCourseRequest;
use App\Http\Requests\UpdateCourseRequest;
use App\Models\Course;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class CourseController extends Controller
{
    /**
     * Show the courses the current user is allowed to see.
     */
    public function index(Request $request)
    {
        $user = $request->user();

        $courses = $user->role === 'admin'
            ? Course::with('user')->latest()->get()
            : $user->courses()->latest()->get();

        return view('course.list', [
            'courses' => $courses,
        ]);
    }

    /**
     * Search the courses the current user is allowed to see.
     *
     * This is the endpoint the course page calls with fetch while the user types.
     */
    public function search(Request $request): JsonResponse
    {
        $term = trim((string) $request->query('search', ''));
        $user = $request->user();

        // Same rule as index(): an admin searches everything, a normal user
        // searches only the courses they own.
        $query = $user->role === 'admin'
            ? Course::with('user')
            : $user->courses();

        if ($term !== '') {
            $query->where('name', 'like', '%' . $term . '%');
        }

        $courses = $query->latest()->get();

        return response()->json([
            'courses' => $courses->map(fn (Course $course) => [
                'id' => $course->id,
                'name' => $course->name,
                'duration' => $course->duration,
                'fee' => $course->fee,
                'difficulty' => $course->difficulty,
                'is_active' => (bool) $course->is_active,
                'owner' => $course->user?->name,
            ])->values(),
        ]);
    }

    /**
     * Show the form for creating a course.
     */
    public function create()
    {
        return view('course.create');
    }

    /**
     * Store a newly created course for the current user.
     */
    public function store(StoreCourseRequest $request)
    {
        // user_id is never accepted from the browser; the owner is the logged in user.
        $course = $request->user()->courses()->create($request->validated());

        return redirect()
            ->route('courses.index')
            ->with('success', "Course {$course->name} created successfully!");
    }

    /**
     * Show one course.
     */
    public function show(Course $course)
    {
        Gate::authorize('manage-course', $course);

        return view('course.detail', [
            'course' => $course,
        ]);
    }

    /**
     * Show the form for editing a course.
     */
    public function edit(Course $course)
    {
        Gate::authorize('manage-course', $course);

        return view('course.edit', [
            'course' => $course,
        ]);
    }

    /**
     * Update the given course.
     */
    public function update(UpdateCourseRequest $request, Course $course)
    {
        Gate::authorize('manage-course', $course);

        $course->update($request->validated());

        return redirect()
            ->route('courses.show', $course)
            ->with('success', 'Course updated successfully!');
    }

    /**
     * Delete the given course.
     */
    public function destroy(Course $course)
    {
        Gate::authorize('manage-course', $course);

        $course->delete();

        return redirect()
            ->route('courses.index')
            ->with('success', 'Course deleted successfully!');
    }
}
