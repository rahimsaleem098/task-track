<?php

namespace App\Http\Controllers;

use App\Mail\TaskAssignedMail;
use App\Http\Requests\StoreTaskRequest;
use App\Http\Requests\TaskIndexRequest;
use App\Http\Requests\UpdateTaskRequest;
use App\Http\Requests\UpdateTaskStatusRequest;
use App\Http\Resources\TaskResource;
use App\Models\Project;
use App\Models\Task;
use App\Notifications\TaskAssignedNotification;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Mail;

class TaskController extends Controller
{
    public function index(TaskIndexRequest $request, Project $project): JsonResponse
    {
        $filters = $request->validated();

        $taskQuery = $project->tasks()->with('assignee:id,name');

        if (! $request->user()->hasPermission('tasks.view_all')) {
            $taskQuery->where('assigned_to', $request->user()->id);
        }

        $tasks = $taskQuery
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
      $data = $request->validated();
      if (
        $request->user()->hasPermission('tasks.update_assigned')
        && empty($data['assigned_to'])
         ) { $data['assigned_to'] = $request->user()->id;}
         $task = DB::transaction(
    fn (): Task => $project->tasks()->create($data)
                            );
        $task->load(['assignee:id,name,email', 'project:id,name']);
        if ($task->assignee !== null) {
            $task->assignee->notify(
            (new TaskAssignedNotification($task))->afterCommit()
    );
        if ($task->assignee !== null) {
            Mail::to($task->assignee->email)->queue((new TaskAssignedMail($task))->afterCommit());
        }
        }
        return TaskResource::make($task)->response()->setStatusCode(201);
    }

    public function update(UpdateTaskRequest $request, Project $project, Task $task): JsonResponse
    {
        $previousAssigneeId = $task->assigned_to;
        DB::transaction(fn (): bool => $task->update($request->validated()));
        $task->refresh()->load(['assignee:id,name,email', 'project:id,name']);

        if ($task->assignee !== null && (int) $task->assigned_to !== (int) $previousAssigneeId) {
            $task->assignee->notify((new TaskAssignedNotification($task))->afterCommit()
    );
         Mail::to($task->assignee->email)->queue((new TaskAssignedMail($task))->afterCommit());
}

        return TaskResource::make($task)->response();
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
