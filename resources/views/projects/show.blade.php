@extends('layouts.app')

@section('title', 'Project details')

@section('content')
<div class="d-flex justify-content-between align-items-start gap-3 mb-4">
    <div>
        <a href="{{ route('projects.index') }}" class="btn btn-outline-success">&larr; All projects</a>
        <h1 class="h2 mt-2 mb-1">{{ $project->name }}</h1>
        <span class="badge text-bg-{{ $project->status === 'active' ? 'primary' : 'success' }}">
            {{ ucfirst($project->status) }}
        </span>
    </div>
    <div class="d-flex gap-2">
        @can('update', $project)
            <a href="{{ route('projects.edit', $project) }}" class="btn btn-outline-primary">Edit</a>
        @endcan
        @can('delete', $project)
        <form method="POST" action="{{ route('projects.destroy', $project) }}"
            onsubmit="return confirm('Delete this project and its tasks?')">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-outline-danger">Delete</button>
        </form>
        @endcan
    </div>
</div>

<div class="project-detail-card mb-4">
    <h2 class="h5">Project details</h2>
    <p class="text-secondary">{{ $project->description ?: 'No description provided.' }}</p>
    <dl class="row mb-0">
        <dt class="col-sm-3">Deadline</dt>
        <dd class="col-sm-9">{{ $project->deadline?->format('M j, Y') ?? 'Not set' }}</dd>
        <dt class="col-sm-3">Tasks</dt>
        <dd class="col-sm-9">{{ $project->tasks_count }}</dd>
    </dl>
</div>

<section id="task-board"
    class="task-board"
    data-list-url="{{ route('projects.tasks.index', $project) }}"
    data-store-url="{{ route('projects.tasks.store', $project) }}"
    data-update-url="{{ route('projects.tasks.update', ['project' => $project, 'task' => 'TASK_ID']) }}"
    data-status-url="{{ route('projects.tasks.status', ['project' => $project, 'task' => 'TASK_ID']) }}"
    data-delete-url="{{ route('projects.tasks.destroy', ['project' => $project, 'task' => 'TASK_ID']) }}"
    data-can-update="{{ auth()->user()->hasPermission('tasks.update') ? 'true' : 'false' }}"
    data-can-delete="{{ auth()->user()->hasPermission('tasks.delete') ? 'true' : 'false' }}"
    data-can-update-status="{{ auth()->user()->hasPermission('tasks.update_status') ? 'true' : 'false' }}">
    <div class="task-board-heading">
        <div>
            <h2 class="h4 mb-1">Tasks</h2>
            <p class="text-secondary mb-0">Break this project into clear next steps.</p>
        </div>
        @can('create', [\App\Models\Task::class, $project])
            <button type="button" class="btn btn-primary" id="add-task-button"
                data-bs-toggle="modal" data-bs-target="#task-modal">+ Add task</button>
        @endcan
    </div>

    <div class="task-toolbar">
        <div class="task-search-wrap">
            <label for="task-search" class="visually-hidden">Search tasks</label>
            <input id="task-search" type="search" class="form-control" maxlength="100" placeholder="Search tasks by title...">
        </div>
        <div class="task-filter-wrap">
            <label for="task-filter-status" class="visually-hidden">Filter tasks by status</label>
            <select id="task-filter-status" class="form-select">
                <option value="">All statuses</option>
                <option value="todo">To do</option>
                <option value="in_progress">In progress</option>
                <option value="done">Done</option>
            </select>
            <label for="task-filter-priority" class="visually-hidden">Filter tasks by priority</label>
            <select id="task-filter-priority" class="form-select">
                <option value="">All priorities</option>
                <option value="high">High priority</option>
                <option value="medium">Medium priority</option>
                <option value="low">Low priority</option>
            </select>
        </div>
    </div>

    <div id="task-board-message" class="task-board-message" role="status">Loading tasks...</div>

    <div id="task-columns" class="task-columns d-none">
        @foreach (['todo' => 'To do', 'in_progress' => 'In progress', 'done' => 'Done'] as $status => $label)
            <section class="task-column" data-task-column="{{ $status }}" aria-labelledby="heading-{{ $status }}">
                <div class="task-column-heading">
                    <h3 id="heading-{{ $status }}" class="task-column-title">
                        <span class="column-dot column-dot-{{ $status }}"></span>{{ $label }}
                    </h3>
                    <span class="task-count" data-status-count="{{ $status }}">0</span>
                </div>
                <div class="task-list" data-task-list="{{ $status }}"></div>
            </section>
        @endforeach
    </div>

    <div id="task-toast" class="task-toast" role="status" aria-live="polite"></div>
</section>

<div class="modal fade" id="task-modal" tabindex="-1" aria-labelledby="task-modal-title" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content task-modal-content">
            <form id="task-form" method="POST" action="{{ route('projects.tasks.store', $project) }}">
                @csrf
                <div class="modal-header">
                    <div>
                        <span class="eyebrow mb-1">PROJECT TASK</span>
                        <h2 class="modal-title fs-5" id="task-modal-title">Add a task</h2>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div id="task-form-message" class="alert alert-danger d-none" role="alert"></div>
                    <div class="mb-3">
                        <label for="task-title" class="form-label">Title</label>
                        <input id="task-title" name="title" class="form-control" maxlength="50" required>
                        <div class="invalid-feedback" data-error-for="title"></div>
                        <span class="span-max">Max 50 characters</span>
                    </div>
                    <div class="mb-3">
                        <label for="task-description" class="form-label">Description</label>
                        <textarea id="task-description" name="description" rows="3" maxlength="500" class="form-control"></textarea>
                        <div class="invalid-feedback" data-error-for="description"></div>
                        <span class="span-max">Max 500 characters</span>
                    </div>
                    <div class="row g-3">
                        <div class="col-sm-6">
                            <label for="task-priority" class="form-label">Priority</label>
                            <select id="task-priority" name="priority" class="form-select" required>
                                <option value="low">Low</option>
                                <option value="medium" selected>Medium</option>
                                <option value="high">High</option>
                            </select>
                            <div class="invalid-feedback" data-error-for="priority"></div>
                        </div>
                        <div class="col-sm-6">
                            <label for="task-status" class="form-label">Status</label>
                            <select id="task-status" name="status" class="form-select" required>
                                <option value="todo" selected>To do</option>
                                <option value="in_progress">In progress</option>
                                <option value="done">Done</option>
                            </select>
                            <div class="invalid-feedback" data-error-for="status"></div>
                        </div>
                        @if (auth()->user()->hasPermission('tasks.assign'))
                            <div class="col-12">
                                <label for="task-assigned-to" class="form-label">Assign to <span class="text-secondary fw-normal">(optional)</span></label>
                                <select id="task-assigned-to" name="assigned_to" class="form-select">
                                    <option value="">Unassigned</option>
                                    @foreach ($assignableUsers as $assignableUser)
                                        <option value="{{ $assignableUser->id }}">{{ $assignableUser->name }}</option>
                                    @endforeach
                                </select>
                                <div class="invalid-feedback" data-error-for="assigned_to"></div>
                            </div>
                        @endif
                        <div class="col-12">
                            <label for="task-due-date" class="form-label">Due date <span class="text-secondary fw-normal">(optional)</span></label>
                            <input id="task-due-date" name="due_date" type="date" class="form-control">
                            <div class="invalid-feedback" data-error-for="due_date"></div>
                            <div id="task-deadline-lock-message" class="form-text d-none">Reopen this task before changing its due date.</div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary" id="task-submit-button">Save task</button>
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
    <script src="{{ asset('js/task-board.js') }}" defer></script>
@endpush
@endsection
