<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\Task;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Illuminate\Support\Facades\Auth;
use App\Models\Permission;
class DashboardController extends Controller
{
public function index(): View
{
    $user = request()->user();
    $userId = $user->id;

    $canViewAllProjects = $user->hasPermission('projects.view_all');
    $canViewAllTasks = $user->hasPermission('tasks.view_all');

    $visibleProjects = Project::query()
        ->when(! $canViewAllProjects, function (Builder $query) use ($userId): void {
            $query->where(function (Builder $projectQuery) use ($userId): void {
                $projectQuery
                    ->where('user_id', $userId)
                    ->orWhereHas('tasks', function (Builder $taskQuery) use ($userId): void {
                        $taskQuery->where('assigned_to', $userId);
                    });
            });
        });

    $visibleTasks = Task::query()
        ->whereIn('project_id', (clone $visibleProjects)->select('projects.id'))
        ->when(! $canViewAllTasks, function (Builder $query) use ($userId): void {
            $query->where('assigned_to', $userId);
        });

    $projects = (clone $visibleProjects)
        ->withCount([
            'tasks' => function (Builder $query) use ($userId, $canViewAllTasks): void {
                if (! $canViewAllTasks) {
                    $query->where('assigned_to', $userId);
                }
            },
        ])
        ->latest('updated_at')
        ->take(5)
        ->get();

    $projectsWithDeadlines = (clone $visibleProjects)
        ->where('status', 'active')
        ->whereNotNull('deadline')
        ->orderBy('deadline')
        ->limit(5)
        ->get(['id', 'name', 'deadline']);

    $overdueProjectCount = (clone $visibleProjects)
        ->where('status', 'active')
        ->whereDate('deadline', '<', today())
        ->count();

    $totalProjects = (clone $visibleProjects)->count();
    $totalTasks = (clone $visibleTasks)->count();

    $taskCounts = (clone $visibleTasks)
        ->select('status')
        ->selectRaw('COUNT(*) as task_count')
        ->groupBy('status')
        ->pluck('task_count', 'status');

    $tasksByStatus = [
        'todo' => (int) $taskCounts->get('todo', 0),
        'in_progress' => (int) $taskCounts->get('in_progress', 0),
        'done' => (int) $taskCounts->get('done', 0),
    ];

    $overdueTasksQuery = (clone $visibleTasks)
        ->whereDate('due_date', '<', today())
        ->where('status', '!=', 'done');

    $overdueTaskCount = (clone $overdueTasksQuery)->count();

    $overdueTasks = $overdueTasksQuery
        ->with('project:id,name')
        ->orderBy('due_date')
        ->limit(5)
        ->get(['id', 'project_id', 'title', 'due_date']);

    return view('dashboard', compact(
        'projects',
        'projectsWithDeadlines',
        'overdueProjectCount',
        'totalProjects',
        'totalTasks',
        'tasksByStatus',
        'overdueTaskCount',
        'overdueTasks',
    ));
}
}
