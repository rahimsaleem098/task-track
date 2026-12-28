@extends('layouts.app')

@section('title', 'My projects')

@section('content')
<div class="page-heading">
    <div>
        <span class="eyebrow"><span class="eyebrow-dot"></span> YOUR WORKSPACE</span>
        <h1 class="page-title">My projects</h1>
        <p class="page-subtitle">Keep your work organized and moving forward.</p>
    </div>
    @can('create', \App\Models\Project::class)
        <a href="{{ route('projects.create') }}" class="btn btn-primary btn-new-project"><span aria-hidden="true">+</span> New project</a>
    @endcan
</div>

<nav class="project-filters" aria-label="Filter projects by status">
    @foreach (['all' => 'All', 'active' => 'Active', 'completed' => 'Completed', 'overdue' => 'Overdue'] as $key => $label)
        <a href="{{ route('projects.index', ['filter' => $key]) }}"
            class="project-filter-link {{ $filter === $key ? 'is-active' : '' }}"
            @if ($filter === $key) aria-current="page" @endif>
            {{ $label }} <span>{{ $projectCounts[$key] }}</span>
        </a>
    @endforeach
</nav>

@forelse ($projects as $project)
    <article class="project-card">
        <div class="project-card-main">
            <div class="project-title-line">
                <div>
                    <h2 class="project-title mb-1">
                        <a href="{{ route('projects.show', $project) }}">
                            {{ $project->name }}
                        </a>
                    </h2>
                    <p class="project-description mb-0">{{ $project->description ?: 'A project without a description yet.' }}</p>
                </div>
                <span class="status-pill status-{{ $project->status }}">
                    {{ ucfirst($project->status) }}
                </span>
            </div>

            <div class="project-meta">
                <span><span class="meta-icon">✓</span>{{ $project->tasks_count }} {{ \Illuminate\Support\Str::plural('task', $project->tasks_count) }}</span>
                <span><span class="meta-icon">◷</span>{{ $project->deadline?->format('M j, Y') ?? 'No deadline' }}</span>
            </div>
        </div>
        <a href="{{ route('projects.show', $project) }}" class="project-arrow" aria-label="Open {{ $project->name }}">&rarr;</a>
    </article>
@empty
    <div class="empty-state">
        <div class="empty-state-icon" aria-hidden="true">+</div>
        @if ($filter === 'all')
            <h2>Your first project starts here</h2>
            <p>Create a project to collect related tasks and track your progress.</p>
            @can('create', \App\Models\Project::class)
                <a href="{{ route('projects.create') }}" class="btn btn-primary">Create a project</a>
            @else
                <p>No projects are available in this category.</p>
            @endcan
        @else
            <h2>No {{ strtolower($filter) }} projects found</h2>
            <p>Try another category or change a project’s status or deadline.</p>
        @endif
    </div>
@endforelse

{{ $projects->links('pagination::bootstrap-5') }}
@endsection
