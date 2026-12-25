# GymHomies Project Handoff

## 1. Project purpose

GymHomies is a Laravel-based fitness tracking web application for recording workouts and analysing exercise form through a browser camera. The likely report context is a software-development or system project report, but the report brief, page limit, required headings, referencing style, and mark allocation were not provided.

Before generating report prose or screenshots, ask the user for:

- The report template or grading rubric
- Required page/word count
- Required report title and student/module identifiers
- Required referencing style
- Required systems: development, analysis, design, implementation, testing, results, reflection, and/or appendices
- Whether screenshots should be product, code, database, or all of the above
- Whether the report is to be written in past or present tense

Do not invent a rubric, assignment brief, or quantitative project results.

## 2. Technology stack

- PHP 8.5 CLI
- Laravel 13.17
- Composer 2.8.12
- SQLite database
- Blade server-rendered views
- Vite 8.3.3
- Tailwind CSS 4
- PHPUnit 12.5.12
- MediaPipe Tasks Vision 0.10.21
- Browser APIs: camera, canvas, JavaScript fetch
- External CDNs: Google Fonts and MediaPipe browser packages/model

The repository includes Laravel Boost configuration, but no `.ai/rules/index.md` or `.ai/rules/boost` rules directory is currently present.

## 3. Main features

### Authentication and profiles

- Login, registration, logout
- Session-based authentication
- Profile name, age, fitness goal, and image update
- Uploaded profile images stored in `storage/app/public/profiles`
- Admin role stored as a boolean on the user

### Workout logging

- Manual exercise logging with exercise name, sets, reps, optional weight, and notes
- Camera-assisted logging for Bicep Curl, Shoulder Press, and Squat
- MediaPipe pose landmarks run in the browser
- GPU inference is attempted first; CPU is used as fallback
- Camera video is not uploaded or stored
- Only exercise, set, reps, optional weight, and notes are saved

### Dashboard

- Weekly activity Monday through Sunday
- Sessions this week
- Consecutive workout streak
- Day drill-down
- Full workout history
- Admin-only application totals for users, admins, workouts, and exercises

### Administration

- List users
- Create another admin
- Edit/delete users
- Upload/replace/delete profile images
- List/create/delete exercises
- Exercise edit/update routes and a Blade edit view are present, but the current `AdminController` worktree does not contain `editExercise()` or `updateExercise()`, so that path is currently incomplete

## 4. Main architecture

```text
routes/web.php
  -> app/Http/Controllers/*
  -> app/Models/*
  -> resources/views/*
  -> resources/js/app.js
  -> resources/css/gymhomies.css
```

Important files:

- `routes/web.php` - guest, authenticated, and admin route definitions
- `app/Http/Controllers/AuthController.php` - login, registration, logout, profile
- `app/Http/Controllers/WorkoutController.php` - dashboard, workout forms, camera, saving
- `app/Http/Controllers/AdminController.php` - admin user and exercise management
- `app/Http/Middleware/AdminOnly.php` - role middleware
- `app/Models/User.php` - authentication model and workout relationship
- `app/Models/WorkoutSession.php` - recorded workout entity
- `app/Models/Exercise.php` - catalogue entity
- `resources/views/exercise-pose.blade.php` - MediaPipe camera implementation
- `resources/views/dashboard.blade.php` - weekly and history UI
- `resources/js/app.js` - form-accuracy calculation
- `database/database.sqlite` - local SQLite database

## 5. Routes and access control

- Guest routes: `/`, `/login`, `/register`
- Authenticated routes: `/dashboard`, `/exercise`, `/exercise/camera`, `/workout/save`, `/profile`
- Admin prefix: `/admin`
- Admin middleware aliases `admin` to `AdminOnly`
- Admin role is enforced with `is_admin`
- Workouts are scoped through `Auth::user()->workoutSessions()`

## 6. Database

Core migrations:

- `0001_01_01_000000_create_users_table.php`
- `2026_09_01_053527_create_workout_sessions_table.php`
- `2026_09_01_064722_add_age_and_profile_picture_to_users_table.php`
- `2026_09_01_090000_add_is_admin_to_users_table.php`
- `2026_09_01_090100_create_exercises_table.php`

Relationships:

- `User` has many `WorkoutSession`
- `WorkoutSession` belongs to `User`
- Workouts cascade-delete when their user is deleted

Seeded admin:

- `database/seeders/DatabaseSeeder.php` creates an admin account for local development
- Do not expose or repeat its password in a public report. A document can identify that credentials are stored in `.env` or local seed configuration, if relevant.

## 7. Setup and commands

Run from the project root on Windows:

```powershell
composer install
npm.cmd install
Copy-Item .env.example .env
php artisan key:generate
php artisan migrate
php artisan serve
npm.cmd run dev
```

Useful commands:

```powershell
php artisan route:list
php artisan test --compact
npm.cmd run build
vendor/bin/pint --dirty --format agent
```

The baseline Laravel test suite passed on 2026-12-07:

- 5 tests
- 5 passed
- 17 assertions

The production frontend build also passed using `npm.cmd run build`.

## 8. Current worktree caveats

- `app/Http/Controllers/AdminController.php` has concurrent/pre-existing deletions of the exercise edit and update methods. The related `GET /admin/exercises/{exercise}/edit` and `PUT /admin/exercises/{exercise}` routes remain in `routes/web.php`.
- `index.html` is currently deleted. It is a standalone tutorial page, not part of the Laravel application entry point.
- Preserve these changes unless the user explicitly requests otherwise; do not assume they are safe to revert.

## 9. Known implementation considerations

- The application uses a private SQLite database file and should not be described as multi-user production infrastructure unless deployed that way.
- Camera accuracy is heuristic, not clinically validated or a trained model.
- Form accuracy combines angle, observed range, and posture scores at 45%, 35%, and 20%.
- MediaPipe model and package assets are fetched from external CDNs.
- Camera permissions and HTTPS/localhost access are required.
- Admin dashboard totals count global records, while member dashboard totals are not shown.
- Streak calculation uses unique active calendar dates and handles today versus yesterday.
- Weekly activity is Monday-to-Sunday relative to the current week.
- Profile image validation allows JPEG, PNG, JPG, and GIF up to 2 MB.
- Workout weight is decimal and stored as pounds in the UI.
- The test suite currently covers the base route, admin exercise creation, weekly dashboard/streak output, and camera JSON saving.
- No test currently covers all authentication, profile, user CRUD, exercise edit/update, or MediaPipe browser behavior.

## 10. Report-writing instructions

When helping complete the report:

1. Ask for missing report requirements before drafting.
2. Separate verified project facts from proposals or interpretations.
3. Base screenshots and descriptions on the current implementation, not planned features.
4. Treat external MediaPipe as browser-side inference, not a server-side AI API.
5. Do not claim formal user studies, security audits, penetration testing, accessibility certification, or measured scientific accuracy unless evidence is supplied.
6. Clearly identify limitations and future improvements.
7. Use concise, academic language and avoid unsupported success claims.
8. Keep implementation explanations connected to concrete files and routes.
9. Run focused tests after code changes and report only the actual pass/fail result.
10. Do not commit generated report text or screenshots unless the user asks.

## 11. Good report evidence map

- Introduction and problem statement: workout tracking, form feedback, and role separation
- Existing/proposed system: manual logging plus camera-assisted logging
- Functional requirements: authentication, profiles, workout CRUD, dashboard, admin management
- System design: MVC, Blade views, Eloquent models, SQLite, route/controller flow
- Implementation: Laravel controllers, migrations, Blade, JavaScript, MediaPipe
- Testing: PHPUnit feature tests and Vite production build
- Limitations: CDN dependency, browser/device support, heuristic accuracy, local SQLite
- Future work: broader exercise catalogue, persistent exercise selection, stronger validation, edit restoration, automated browser testing

## 12. First response in a future session

Say briefly that you loaded the GymHomies handoff and ask the user to paste/upload the report brief or template. If they provide no brief, draft a structured academic report outline only and mark all optional or unavailable details explicitly.
