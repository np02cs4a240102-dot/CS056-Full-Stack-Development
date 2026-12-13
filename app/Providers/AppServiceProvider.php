<?php

namespace App\Providers;

use App\Models\Course;
use App\Models\User;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // One rule for the whole application: admins manage every course,
        // a normal user manages only the courses they created.
        Gate::define('manage-course', function (User $user, Course $course) {
            return $user->role === 'admin' || $user->id === $course->user_id;
        });
    }
}
