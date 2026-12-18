@extends('layouts.app')

@section('title', 'Project details')

@section('content')
<div class="d-flex justify-content-between align-items-start gap-3 mb-4">
    <div>
        <a href="{{ route('projects.index') }}" class="text-decoration-none">&larr; All projects</a>
        <h1 class="h2 mt-2 mb-1">{{ $project->name }}</h1>
        <span class="badge text-bg-{{ $project->status === 'active' ? 'primary' : 'success' }}">
            {{ ucfirst($project->status) }}
        </span>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('projects.edit', $project) }}" class="btn btn-outline-primary">Edit</a>
        <form method="POST" action="{{ route('projects.destroy', $project) }}"
            onsubmit="return confirm('Delete this project and its tasks?')">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-outline-danger">Delete</button>
        </form>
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

<div class="alert alert-info">The task list will be added when we build task CRUD.</div>
@endsection
