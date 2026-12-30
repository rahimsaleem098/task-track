<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreProjectRequest;
use App\Http\Requests\UpdateProjectRequest;
use App\Models\Project;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class ProjectController extends Controller
{
    public function index(Request $request): View
    {
        Gate::authorize('viewAny', Project::class);

        $user = $request->user();
        $userProjects = Project::query();

        if (! $user->hasPermission('projects.view_all')) {
            $userProjects->where(function ($query) use ($user): void {
                $query->where('user_id', $user->id)
                    ->orWhereHas('tasks', fn ($taskQuery) => $taskQuery->where('assigned_to', $user->id));
            });
        }
        $filters = ['all', 'active', 'completed', 'overdue'];
        $filter = $request->query('filter', 'all');

        if (! in_array($filter, $filters, true)) {
            $filter = 'all';
        }

        $projects = (clone $userProjects)
            ->withCount('tasks')
            ->when($filter === 'active', fn ($query) => $query->where('status', 'active'))
            ->when($filter === 'completed', fn ($query) => $query->where('status', 'completed'))
            ->when($filter === 'overdue', fn ($query) => $query
                ->where('status', 'active')
                ->whereDate('deadline', '<', today()))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $projectCounts = [
            'all' => (clone $userProjects)->count(),
            'active' => (clone $userProjects)->where('status', 'active')->count(),
            'completed' => (clone $userProjects)->where('status', 'completed')->count(),
            'overdue' => (clone $userProjects)->where('status', 'active')
                ->whereDate('deadline', '<', today())->count(),
        ];

        return view('projects.index', compact('projects', 'filter', 'projectCounts'));
    }

    public function create(): View
    {
        Gate::authorize('create', Project::class);

        return view('projects.create');
    }

    public function store(StoreProjectRequest $request): RedirectResponse
    {
       $request->user()->projects()->create($request->validated());

        return redirect()->route('projects.index')->with('success', 'Project created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Project $project, Request $request): View
    {
        Gate::authorize('view', $project);
        $project->loadCount('tasks');
        $assignableUsers = $request->user()->hasPermission('tasks.assign')
            ? User::query()
                ->whereHas('role', fn ($query) => $query->whereIn('slug', ['employee', 'developer']))
                ->orderBy('name')
                ->get(['id', 'name'])
            : collect();

        return view('projects.show', compact('project', 'assignableUsers'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Project $project): View
    {
        Gate::authorize('update', $project);

        return view('projects.edit', compact('project'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateProjectRequest $request, Project $project): RedirectResponse
    {
        $project->update($request->validated());

        return redirect()->route('projects.show', $project)->with('success', 'Project updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Project $project): RedirectResponse
    {
        Gate::authorize('delete', $project);
        $project->delete();

        return redirect()->route('projects.index')
            ->with('success', 'Project deleted successfully.');
    }
}
