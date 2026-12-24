# TaskTrack

TaskTrack is a Laravel project and task management app. Users can create projects, organize each project's tasks, and review progress and deadlines from a dashboard.

## Features

- Manual registration, login, remember-me, and logout
- Project create, view, edit, and delete operations
- Project filters for all, active, completed, and overdue projects
- Task board grouped by to do, in progress, and done
- AJAX task creation, editing, deletion, and status updates without a full page reload
- Task title search and status/priority filters
- Validation, authorization policies, and user-owned project access
- Dashboard totals, task status counts, overdue tasks, and project deadlines
- Bootstrap 5 interface with responsive custom styling

## Requirements

- PHP 8.3 or later
- Composer
- Node.js and npm
- A database supported by Laravel (this project can use MySQL or SQLite)

## Local setup

1. Install PHP and JavaScript dependencies:

   ```bash
   composer install
   npm install
   ```

2. Create the local environment file and application key:

   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

   On Windows PowerShell, use `Copy-Item .env.example .env` instead of `cp`.

3. Configure the database in `.env`.

   For MySQL, set the connection details, for example:

   ```dotenv
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=task_track
   DB_USERNAME=root
   DB_PASSWORD=
   ```

   Create the `task_track` database in MySQL before migrating. Alternatively, configure SQLite and ensure the SQLite database file exists.

4. Create the tables:

   ```bash
   php artisan migrate
   ```

5. Build the frontend assets and start the local server:

   ```bash
   npm run build
   php artisan serve
   ```

   Open the URL printed by `php artisan serve`, usually `http://127.0.0.1:8000`.

## Sample data

To insert the demo user, five projects, and ten tasks for each project:

```bash
php artisan db:seed
```

The seeder creates `demo@tasktrack.test`. The user factory's default password is `password`. This account is for local development only.

To drop all tables, rebuild the schema, and seed again, use:

```bash
php artisan migrate:fresh --seed
```

**Warning:** `migrate:fresh` deletes all tables and data in the database configured by `.env`. Use it only when you intend to reset that database.

## Main routes

| Method | Path | Purpose |
| --- | --- | --- |
| `GET` | `/` | Welcome page for guests; dashboard redirect for signed-in users |
| `GET`, `POST` | `/register` | Registration form and submission |
| `GET`, `POST` | `/login` | Login form and submission |
| `POST` | `/logout` | Log out the current user |
| `GET` | `/dashboard` | Dashboard summary |
| `GET`, `POST` | `/projects` | List projects and create a project |
| `GET` | `/projects/create` | Show the project creation form |
| `GET`, `PUT`, `DELETE` | `/projects/{project}` | View, update, or delete a project |
| `GET` | `/projects/{project}/edit` | Show the project edit form |
| `GET` | `/projects/{project}/tasks` | Fetch that project's tasks as JSON |
| `POST` | `/projects/{project}/tasks` | Create a task and return JSON |
| `PUT` | `/projects/{project}/tasks/{task}` | Update a task and return JSON |
| `PATCH` | `/projects/{project}/tasks/{task}/status` | Update task status and return JSON |
| `DELETE` | `/projects/{project}/tasks/{task}` | Delete a task and return JSON |

Project and task routes require authentication. Policies check that the signed-in user owns the project and that a task belongs to the project being accessed.

## Validation and status rules

- Project name and task title: maximum 50 characters
- Project and task description: maximum 500 characters
- Project status: `active` or `completed`
- Task priority: `low`, `medium`, or `high`
- Task status: `todo`, `in_progress`, or `done`
- Completed projects cannot have their deadline changed until reopened.
- Completed tasks cannot have their due date changed until reopened.

## Useful development commands

```bash
php artisan route:list
php artisan migrate:status
php artisan db:seed
npm run dev
```

`npm run dev` starts Vite's development server for frontend assets. The UI currently loads Bootstrap 5 from its CDN.
