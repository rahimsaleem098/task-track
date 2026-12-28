@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="page-heading dashboard-heading">
    <div>
        <span class="eyebrow"><span class="eyebrow-dot"></span> YOUR OVERVIEW</span>
        <h1 class="page-title">Dashboard</h1>
        <p class="page-subtitle">A quick look at the work you have in motion.</p>
    </div>
    @can('create', \App\Models\Project::class)
        <a href="{{ route('projects.create') }}" class="btn btn-primary btn-new-project">
            <span aria-hidden="true">+</span> New project
        </a>
    @endcan
</div>

<section class="dashboard-stat-grid" aria-label="Workspace totals">
    <article class="dashboard-stat-card">
        <div class="dashboard-stat-icon stat-icon-projects" aria-hidden="true">▦</div>
        <p class="dashboard-stat-label">Total projects</p>
        <p class="dashboard-stat-number">{{ number_format($totalProjects) }}</p>
        <span class="dashboard-stat-note">In your workspace</span>
    </article>

    <article class="dashboard-stat-card">
        <div class="dashboard-stat-icon stat-icon-tasks" aria-hidden="true">✓</div>
        <p class="dashboard-stat-label">Total tasks</p>
        <p class="dashboard-stat-number">{{ number_format($totalTasks) }}</p>
        <span class="dashboard-stat-note">Across your projects</span>
    </article>

    <article class="dashboard-stat-card">
        <div class="dashboard-stat-icon stat-icon-progress" aria-hidden="true">↗</div>
        <p class="dashboard-stat-label">In progress</p>
        <p class="dashboard-stat-number">{{ number_format($tasksByStatus['in_progress']) }}</p>
        <span class="dashboard-stat-note">Tasks being worked on</span>
    </article>
    <article class="dashboard-stat-card dashboard-stat-alert">
        <div class="dashboard-stat-icon stat-icon-overdue" aria-hidden="true">!</div>
        <p class="dashboard-stat-label">Overdue projects</p>
        <p class="dashboard-stat-number">{{ number_format($overdueProjectCount) }}</p>
        <span class="dashboard-stat-note">Past due and still active</span>
    </article>
</section>

<div class="dashboard-content-grid">
    <section class="dashboard-panel" aria-labelledby="status-summary-heading">
        <div class="dashboard-panel-heading">
            <div>
                <h2 id="status-summary-heading">Tasks by status</h2>
                <p>Current task distribution</p>
            </div>
            <a href="{{ route('projects.index') }}" class="dashboard-panel-link">View projects <span aria-hidden="true">&rarr;</span></a>
        </div>

        <div class="dashboard-status-list">
            <div class="dashboard-status-row">
                <span class="dashboard-status-label"><span class="column-dot"></span>To do</span>
                <strong>{{ number_format($tasksByStatus['todo']) }}</strong>
            </div>
            <div class="dashboard-status-row">
                <span class="dashboard-status-label"><span class="column-dot column-dot-in_progress"></span>In progress</span>
                <strong>{{ number_format($tasksByStatus['in_progress']) }}</strong>
            </div>
            <div class="dashboard-status-row">
                <span class="dashboard-status-label"><span class="column-dot column-dot-done"></span>Done</span>
                <strong>{{ number_format($tasksByStatus['done']) }}</strong>
            </div>
        </div>
    </section>

    <section class="dashboard-panel" aria-labelledby="recent-projects-heading">
        <div class="dashboard-panel-heading">
            <div>
                <h2 id="recent-projects-heading">Recent projects</h2>
                <p>Your latest project activity</p>
            </div>
            <a href="{{ route('projects.index') }}" class="dashboard-panel-link">All projects <span aria-hidden="true">&rarr;</span></a>
        </div>

        @forelse ($projects as $project)
            <a href="{{ route('projects.show', $project) }}" class="dashboard-project-row">
                <span class="dashboard-project-copy">
                    <strong>{{ $project->name }}</strong>
                    <small>{{ $project->tasks_count }} {{ \Illuminate\Support\Str::plural('task', $project->tasks_count) }}</small>
                </span>
                <span class="status-pill status-{{ $project->status }}">{{ ucfirst($project->status) }}</span>
                <span class="dashboard-project-arrow" aria-hidden="true">&rarr;</span>
            </a>
        @empty
            <div class="dashboard-empty-state">
                <p>You do not have a project yet.</p>
                @can('create', \App\Models\Project::class)
                    <a href="{{ route('projects.create') }}">Create your first project</a>
                @endif
            </div>
        @endforelse
    </section>

    <section class="dashboard-panel dashboard-deadlines-panel" aria-labelledby="project-deadlines-heading">
        <div class="dashboard-panel-heading">
            <div>
                <h2 id="project-deadlines-heading">Project deadlines</h2>
                <p>Deadlines for your active projects</p>
            </div>
            <span class="overdue-count-pill">{{ $overdueProjectCount }} overdue</span>
        </div>

        @forelse ($projectsWithDeadlines as $project)
            <a href="{{ route('projects.show', $project) }}" class="dashboard-deadline-row">
                <span class="overdue-indicator {{ $project->is_overdue ? '' : 'is-upcoming' }}" aria-hidden="true"></span>
                <span class="dashboard-project-copy">
                    <strong>{{ $project->name }}</strong>
                    <small>
                        @if ($project->is_overdue)
                            Overdue by {{ $project->deadline->diffInDays(today()) }} {{ \Illuminate\Support\Str::plural('day', $project->deadline->diffInDays(today())) }}
                        @elseif ($project->deadline->isToday())
                            Due today
                        @else
                            Due {{ $project->deadline->diffForHumans() }}
                        @endif
                    </small>
                </span>
                <time datetime="{{ $project->deadline->toDateString() }}">{{ $project->deadline->format('M j, Y') }}</time>
            </a>
        @empty
            <div class="dashboard-empty-state dashboard-empty-positive">
                <p>No active project deadlines are set.</p>
            </div>
        @endforelse
    </section>

    <section class="dashboard-panel dashboard-overdue-panel" aria-labelledby="overdue-heading">
        <div class="dashboard-panel-heading">
            <div>
                <h2 id="overdue-heading">Needs attention</h2>
                <p>Upcoming focus for overdue work</p>
            </div>
            <span class="overdue-count-pill">{{ $overdueTaskCount }} overdue</span>
        </div>

        @forelse ($overdueTasks as $task)
            <a href="{{ route('projects.show', $task->project) }}" class="dashboard-overdue-row">
                <span class="overdue-indicator" aria-hidden="true"></span>
                <span class="dashboard-project-copy">
                    <strong>{{ $task->title }}</strong>
                    <small>{{ $task->project->name }}</small>
                </span>
                <time datetime="{{ $task->due_date->toDateString() }}">{{ $task->due_date->format('M j') }}</time>
            </a>
        @empty
            <div class="dashboard-empty-state dashboard-empty-positive">
                <p>You are all caught up. No overdue tasks.</p>
            </div>
        @endforelse
    </section>
</div>
@endsection
