<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTaskRequest;
use App\Http\Requests\TaskIndexRequest;
use App\Http\Requests\UpdateTaskRequest;
use App\Http\Requests\UpdateTaskStatusRequest;
use App\Http\Resources\TaskResource;
use App\Models\Project;
use App\Models\Task;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Gate;

class TaskController extends Controller
{
    public function index(TaskIndexRequest $request, Project $project): JsonResponse
    {
        $filters = $request->validated();

        $tasks = $project->tasks()
            ->when($filters['search'] ?? null, function (Builder $query, string $search): void {
                $query->where('title', 'like', '%'.$search.'%');
            })
            ->when($filters['status'] ?? null, function (Builder $query, string $status): void {
                $query->where('status', $status);
            })
            ->when($filters['priority'] ?? null, function (Builder $query, string $priority): void {
                $query->where('priority', $priority);
            })
            ->orderBy('due_date')
            ->latest()
            ->get();

        return TaskResource::collection($tasks)->response();
    }

    public function store(StoreTaskRequest $request, Project $project): JsonResponse
    {
        $task = $project->tasks()->create($request->validated());

        return TaskResource::make($task)->response()->setStatusCode(201);
    }

    public function update(UpdateTaskRequest $request, Project $project, Task $task): JsonResponse
    {
        $task->update($request->validated());

        return TaskResource::make($task->refresh())->response();
    }

    public function updateStatus(
        UpdateTaskStatusRequest $request,
        Project $project,
        Task $task,
    ): JsonResponse {
        $task->update($request->validated());

        return TaskResource::make($task->refresh())->response();
    }

    public function destroy(Project $project, Task $task): JsonResponse
    {
        Gate::authorize('delete', [$task, $project]);

        $task->delete();

        return response()->json(['message' => 'Task deleted successfully.']);
    }
}
