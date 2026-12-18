# 6CS056 - Training Institute Application

A small training institute management system built with Laravel for the 6CS056 workshops.
It started as plain CRUD behind closures, was refactored into MVC, given a REST API, secured
with authentication, registration and role based authorization, and finished with live course
search and a paginated student list powered by the Fetch API.

Each workshop is kept on its own branch so the work can be followed step by step.

| Branch | Workshop | What is on it |
| --- | --- | --- |
| `main` | - | Starting point and documentation |
| `Workshop1` | Student and course CRUD | MySQL tables, models, closure routes, validation, Blade views |
| `Workshop2` | Refactoring to MVC | Controllers, resource routes, route model binding, form requests, layout |
| `Workshop3` | REST API | Sanctum scaffolding, API controllers, resources, JSON endpoints |
| `Workshop4` | Authentication and authorization | Register, login, logout, roles, course ownership, `manage-course` Gate |
| `Workshop5` | Search and pagination | Fetch-based course search, paginated student list with search via a JSON endpoint |

Branches follow the briefs: `Workshop3` continues from `Workshop2`, `Workshop4` also starts
from `Workshop2` so the API and the login work are independent extensions, and `Workshop5`
continues from `Workshop4`.

## Requirements

- PHP 8.2 or newer with the usual Laravel extensions
- Composer
- MySQL 8
- Node.js and npm (only needed if you want to build the Vite assets)

## Running a branch locally

```bash
git clone <repository-url>
cd 6CS056-Workshop
git switch Workshop5          # or Workshop1 / Workshop2 / Workshop3 / Workshop4

composer install
cp .env.example .env
php artisan key:generate
```

Create an empty database, put its name and credentials in `.env`, then:

```bash
php artisan migrate
php artisan serve
```

The application is then available at `http://127.0.0.1:8000`.

`Workshop4` and `Workshop5` also seed the demo administrator, so use `php artisan migrate --seed`
on those branches.

## Accounts (Workshop 4 and Workshop 5)

| Account | Email | Password | Role |
| --- | --- | --- | --- |
| Administrator | admin@example.com | Admin@123 | admin |
| Normal user | register your own account | - | user |

Normal users only see and manage the courses they created. The administrator sees and can edit
every course. Students are shared between all logged in users.

## API (Workshop 3)

| Method | Endpoint | Purpose |
| --- | --- | --- |
| GET | `/api/students` | List students |
| POST | `/api/students` | Create a student |
| GET | `/api/students/{id}` | Show one student |
| PUT | `/api/students/{id}` | Update a student |
| DELETE | `/api/students/{id}` | Delete a student |

The same five endpoints exist for `/api/courses`. Send `Accept: application/json` with every
request so validation failures come back as `422` JSON instead of a redirect.

`/api-playground.html` is a small page that was used to send requests to the API during
development. It is still there because it is a quick way to try the endpoints in a browser.

## Search and pagination (Workshop 5)

| Method | Endpoint | Purpose |
| --- | --- | --- |
| GET | `/courses/search?search=laravel` | Courses the user may see, filtered by name |
| GET | `/students/data?page=2&search=nabin` | One page of five students plus pagination details |

Both endpoints require a logged in session and are registered before the resource routes so
`search` and `data` are not mistaken for record IDs. The course search applies the same
ownership rule as the course list, and the students page loads its rows with the Fetch API
from `/students/data`.

## Project layout

```
app/Http/Controllers          Web controllers (and Api/ for Workshop 3)
app/Http/Requests             Form requests per resource
app/Http/Resources            JSON resources (Workshop 3)
app/Models                    Student, Course and User
database/migrations           Students, courses, users, role, course owner
resources/views               Blade views, layout and partials (Workshop 2 onwards)
routes/web.php                Web routes
routes/api.php                API routes (Workshop 3)
public/css/app.css            Stylesheet
docs/workshop-briefs          The five workshop briefs
docs/reports                  Written reports and screenshots
```

## Reports

The written reports for the five workshops are in `docs/reports`, together with the screenshots
used in them. Each report explains what was built, how it was tested and what went wrong along
the way.

## Notes

- `.env` and `vendor/` are not committed. Copy `.env.example` and run `composer install`.
- Course fees are stored as `DECIMAL(8,2)` and are displayed with two decimal places.
- A course always belongs to the user who created it; `user_id` is set from the session, never
  from the form.
