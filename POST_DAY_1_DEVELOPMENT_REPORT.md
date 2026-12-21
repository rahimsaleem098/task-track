# TaskTrack Development Report: Work After Day 1

**Prepared for:** Rahim Saleem  
**Purpose:** Record the important learning and implementation completed after the database foundation in `DAY_1_STUDY_REPORT.md`.

This report covers authentication, project CRUD, the Bootstrap-based user interface, site branding, and the AJAX task board. It does not repeat the Day 1 database setup, migrations, model relationships, factories, seeders, or confirmed seed counts. Those details remain in `DAY_1_STUDY_REPORT.md`.

## 1. Current application overview

TaskTrack is a Laravel application using PHP, MySQL, Blade, Bootstrap 5, Eloquent, and browser-side JavaScript. The application was built without an authentication starter kit so the registration and login flow could be learned and explained directly.

The request flow used by the later features is:

```text
Browser page or form
    -> named route in routes/web.php
    -> auth middleware
    -> Form Request authorization and validation
    -> controller action
    -> Eloquent model and relationship
    -> Blade view or JSON resource
    -> browser updates the page
```

Project forms use normal HTTP page requests and redirects. Task actions use `fetch()` and JSON so the task board can update without a full page reload.

## 2. Authentication module

### Routes and access control

`routes/web.php` contains guest-only registration and login routes. The `guest` middleware sends already authenticated users away from those pages. Logout is a POST route protected by `auth`. Project and task routes also require authentication.

Named routes such as `register.store`, `login.store`, and `logout` are used by the Blade forms with Laravel's `route()` helper. This avoids hardcoding route URLs in the templates.

### Validation

`RegisterRequest` validates registration data on the server:

- The name is required and accepts Unicode letters, spaces, apostrophes, and hyphens.
- The email must be valid and unique in the users table.
- The password must be at least eight characters, contain upper- and lowercase letters, a number, and a symbol, and match the confirmation field.

`LoginRequest` validates the email, password, and optional remember-me value. Validation is kept outside the controller so the controller receives validated data.

### Controller behavior

`AuthController` handles the authentication actions:

- Registration creates a user from validated fields, signs the new user in, regenerates the session ID, and redirects home.
- Login calls `Auth::attempt()` with the validated email and password. If it succeeds, the session ID is regenerated. If it fails, the user returns to the form with an error and their email preserved.
- Logout calls `Auth::logout()`, invalidates the session, regenerates the CSRF token, and redirects home.

The password is hashed by the `password` cast on the `User` model when `User::create()` stores it; the controller does not store plain-text passwords.

### Registration feedback in the browser

The registration page has a password-strength message, a password-confirmation match message, and a name warning. These browser messages help the user while typing. They do not replace server validation.

One small mismatch is recorded for follow-up: the browser-side name warning currently detects numbers, while the server-side regular expression also rejects symbols other than apostrophes and hyphens. The server remains the authoritative check.

## 3. Project CRUD module

The project module is a standard resource flow with normal page reloads:

| Action | Route/controller behavior |
| --- | --- |
| List | `ProjectController::index()` loads the authenticated user's projects, counts tasks, sorts them, and paginates by ten. |
| Create form | `create()` returns the project form. |
| Store | `store()` saves only validated values through the authenticated user's `projects()` relationship. |
| Show | `show()` authorizes access and returns the detail page with a task count. |
| Edit form | `edit()` authorizes access and returns the edit form. |
| Update | `update()` uses `UpdateProjectRequest`, saves validated values, and redirects to the detail page. |
| Delete | `destroy()` authorizes the action, deletes the project, and redirects to the list. |

`StoreProjectRequest` and `UpdateProjectRequest` validate project name, description, deadline, and status. Allowed project statuses are `active` and `completed`.

`ProjectPolicy` compares `projects.user_id` with the authenticated user's ID for viewing, updating, and deleting. Project creation is performed through the user's relationship, so the browser does not choose the owner.

The create and edit views share `resources/views/projects/_form.blade.php`. That partial contains the project fields, old input handling, validation messages, and buttons. The parent views supply the correct form action and HTTP method.

Deleting a project also deletes its tasks because the task foreign key uses cascading deletion, as described in the Day 1 report.

## 4. Bootstrap UI and branding

The shared shell is `resources/views/layouts/app.blade.php`. It loads Bootstrap 5 CSS, the local `public/css/tasktrack.css`, the shared navbar, success feedback, page content, and Bootstrap's JavaScript bundle for modal behavior.

The custom stylesheet defines reusable color variables, including:

| Role | Value | Typical use |
| --- | --- | --- |
| Primary green | `#20d887` | Main buttons and positive accents |
| Dark green | `#087a50` | Green text and readable accents |
| Navy | `#152b3b` | Headings and primary text |
| Page canvas | `#f5f8f6` | Main background |

The CSS also styles the welcome hero, project cards, status and priority badges, forms, authentication cards, responsive layouts, and task board. Bootstrap supplies its grid and common components; local CSS overrides them for the TaskTrack theme.

`APP_NAME` is set to `TaskTrack` in `.env` and `.env.example`. Each Blade page sets a title section, and the shared layout combines it with the site name, such as `My projects | TaskTrack`. `public/favicon.svg` is a small green square with a white plus, matching the CSS mark in the navbar.

The supplied logo image was briefly added and then explicitly undone. The current app does not use that image; it uses the CSS mark.

## 5. AJAX task board

### Task fields and display

The task table and model were already established on Day 1. The task board uses:

- `title` and optional `description`
- `priority`: `low`, `medium`, or `high`
- `status`: `todo`, `in_progress`, or `done`
- optional `due_date`

The database values stay unchanged. The interface labels them **To do**, **In progress**, and **Done**. Priority appears as a badge. A task with a past due date and a status other than `done` is labeled overdue in the browser.

### AJAX routes

Authenticated task routes are grouped below a project URL and use route model binding:

| Method and URL | Route name | Purpose | Success response |
| --- | --- | --- | --- |
| `GET /projects/{project}/tasks` | `projects.tasks.index` | List tasks; accepts search, status, and priority filters. | `200` JSON |
| `POST /projects/{project}/tasks` | `projects.tasks.store` | Create a task for the project. | `201` JSON |
| `PUT /projects/{project}/tasks/{task}` | `projects.tasks.update` | Update task fields. | `200` JSON |
| `PATCH /projects/{project}/tasks/{task}/status` | `projects.tasks.status` | Change only the status. | `200` JSON |
| `DELETE /projects/{project}/tasks/{task}` | `projects.tasks.destroy` | Delete a task. | `200` JSON message |

The URL includes both the project and task. `TaskPolicy` checks that the task's `project_id` matches the project in the URL and that the user owns that project. This protects against guessing or changing IDs in a request.

For update actions, `TaskController::update()` must type-hint both `Project $project` and `Task $task`. Laravel uses those controller parameters for implicit route model binding. If the parent `Project` parameter is omitted, the `{project}` route value remains a string; `UpdateTaskRequest::authorize()` expects a Project model and denies the request before validating fields. This was fixed by adding the missing `Project $project` parameter and confirming both route values bind to models for an authorized owner.

### Form Requests and policy

The task Form Requests have separate responsibilities:

- `TaskIndexRequest` authorizes reading a project's tasks and validates search/filter parameters.
- `StoreTaskRequest` authorizes task creation in the project and validates all task fields.
- `UpdateTaskRequest` authorizes updating that task under that project and validates editable fields.
- `UpdateTaskStatusRequest` authorizes a status change and validates only the status value.

`TaskPolicy` contains owner checks for listing, creating, viewing, updating, and deleting. The request classes use those policy methods before the controller runs. The delete controller method calls the policy directly with both the task and project.

The request body does not supply `project_id`. `TaskController::store()` creates the task through `$project->tasks()`, so Eloquent sets the foreign key from the route's project.

### Controller and JSON resource

`TaskController::index()` starts from the project's `tasks()` relationship. Laravel's `when()` conditionally adds title search, status, and priority conditions. It sorts the result and returns it as JSON.

The `store`, `update`, and `updateStatus` methods save validated data. `destroy` authorizes and deletes. Controllers return JSON rather than Blade views for task changes.

`TaskResource` is an allowlist for JSON output: it returns only task ID, title, description, priority, status, and due date. The due date is formatted as `YYYY-MM-DD` for the browser.

Validation errors requested as JSON use status `422`; unauthorized actions use `403`; a missing model uses `404`. These are separate from successful statuses such as `200` and `201`.

### Browser code and no-refresh updates

The task board markup and modal live in `resources/views/projects/show.blade.php`. The root element stores named route URLs in `data-*` attributes so JavaScript can use the Laravel-generated paths instead of hardcoding them. The layout provides the CSRF token in a meta tag.

`public/js/task-board.js` uses `fetch()` with JSON headers and the CSRF token. It:

1. Loads task data when the project page opens.
2. Builds task cards in the three status columns.
3. Opens the same modal for creating and editing.
4. Submits create and edit requests, then reloads task data from JSON.
5. Confirms before deleting, then refreshes the board data.
6. Sends a PATCH request when a status dropdown changes.
7. Debounces title search by 250 milliseconds and reloads when filters change.
8. Displays validation errors in the modal and success/error feedback in a toast.

The task card renderer uses DOM elements and `textContent` for user-provided titles and descriptions. It does not insert those values as raw HTML.

## 6. Important verification completed

For the task board changes, the following checks completed:

- `php -l` reported no PHP syntax errors in the task controller, policy, request classes, and resource.
- `node --check public/js/task-board.js` reported no JavaScript syntax errors.
- `php artisan route:list --path=projects` showed the project resource routes and all five task routes.
- `php artisan route:list --path=dashboard` showed the authenticated dashboard route.
- `php artisan view:cache` compiled the Blade templates successfully; the compiled views were then cleared.
- Laravel Pint formatting completed for changed PHP files.
- `git diff --check` reported no whitespace errors.

No automated test suite was run. The endpoints and UI still need a manual browser walkthrough with the app and MySQL running.

## 7. Assignment progress and remaining work

| Requirement | Current state |
| --- | --- |
| Manual registration, login, logout | Implemented |
| Project CRUD, validation, ownership, pagination | Implemented |
| Bootstrap UI and reusable project form | Implemented |
| Task AJAX create, edit, delete, status change | Implemented in code; manual browser walkthrough pending |
| Task AJAX search and status/priority filters | Implemented in code; manual browser walkthrough pending |
| Task authorization and JSON validation responses | Implemented in code; manual negative-case verification pending |
| Dashboard aggregates (project/task totals, status counts, overdue counts) | Implemented in code; manual database/browser walkthrough pending |
| Required database transaction example | Not implemented yet |
| Project-specific README setup and viva notes | Not completed; current `README.md` is still the Laravel starter README |
| Exported SQL dump or final clean migrate/seed review | Not completed in this phase |
| Five-minute demo and final manual review | Pending |

## 8. Dashboard implementation

The authenticated `/dashboard` route calls `DashboardController::index()` and renders `resources/views/dashboard.blade.php`. The shared navbar and signed-in home page link to it.

All metrics are limited to the authenticated user:

- Project total: an Eloquent `count()` filtered by `user_id`.
- Task total: an Eloquent `count()` constrained through each task's project ownership.
- Status totals: one Query Builder query joins `tasks` to `projects`, filters by project owner, groups by task status, and uses `COUNT(tasks.id)`. It returns counts for `todo`, `in_progress`, and `done` without loading every task and counting in PHP.
- Overdue total: counts tasks whose due date is before today and whose status is not `done`, again limited to projects owned by the signed-in user.
- Recent projects: loads up to five of the user's recently updated projects with `withCount('tasks')`.
- Overdue preview: loads at most five overdue tasks with their project names eager loaded, avoiding a query for each displayed task.

The Blade page displays four headline cards, a task-status summary, recent projects, and a short overdue list. The controller provides the totals and grouped counts; the view displays them.

## 9. Suggested learning sequence from here

1. Walk through the task board Blade markup and JavaScript function by function.
2. Walk through the dashboard controller's ownership filters, aggregate query, eager loading, and view data.
3. Start the app and manually try authentication, project CRUD, task CRUD, search/filters, and dashboard empty states.
4. Add the required database transaction example.
5. Replace the starter README with TaskTrack setup instructions and prepare the remaining submission deliverables.

## 10. Files added or substantially changed after Day 1

### Authentication and projects

- `routes/web.php`
- `app/Http/Controllers/AuthController.php`
- `app/Http/Controllers/DashboardController.php`
- `app/Http/Controllers/ProjectController.php`
- `app/Http/Requests/RegisterRequest.php`
- `app/Http/Requests/LoginRequest.php`
- `app/Http/Requests/StoreProjectRequest.php`
- `app/Http/Requests/UpdateProjectRequest.php`
- `app/Policies/ProjectPolicy.php`
- `resources/views/layouts/app.blade.php`
- `resources/views/auth/login.blade.php`
- `resources/views/auth/register.blade.php`
- `resources/views/projects/index.blade.php`
- `resources/views/projects/create.blade.php`
- `resources/views/projects/edit.blade.php`
- `resources/views/projects/show.blade.php`
- `resources/views/projects/_form.blade.php`
- `resources/views/dashboard.blade.php`

### Task AJAX and visual theme

- `app/Http/Controllers/TaskController.php`
- `app/Http/Requests/TaskIndexRequest.php`
- `app/Http/Requests/StoreTaskRequest.php`
- `app/Http/Requests/UpdateTaskRequest.php`
- `app/Http/Requests/UpdateTaskStatusRequest.php`
- `app/Http/Resources/TaskResource.php`
- `app/Policies/TaskPolicy.php`
- `public/js/task-board.js`
- `public/css/tasktrack.css`
- `public/favicon.svg`
- `.env` and `.env.example` (`APP_NAME=TaskTrack`)

`DAY_1_STUDY_REPORT.md` remains the reference for the original schema, model relationships, factories, seeders, and database setup.
