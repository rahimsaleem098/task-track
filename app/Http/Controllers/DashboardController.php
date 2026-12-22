<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\Task;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $userId = auth()->id();

        $projects = Project::query()
            ->where('user_id', $userId)
            ->withCount('tasks')
            ->latest('updated_at')
            ->take(5)
            ->get();

        $projectsWithDeadlines = Project::query()
            ->where('user_id', $userId)
            ->where('status', 'active')
            ->whereNotNull('deadline')
            ->orderBy('deadline')
            ->limit(5)
            ->get(['id', 'name', 'deadline']);

        $overdueProjectCount = Project::query()
            ->where('user_id', $userId)
            ->where('status', 'active')
            ->whereDate('deadline', '<', today())
            ->count();

        $tasksOwnedByUser = static function (Builder $query) use ($userId): void {
            $query->where('user_id', $userId);
        };

        $totalProjects = Project::query()
            ->where('user_id', $userId)
            ->count();

        $totalTasks = Task::query()
            ->whereHas('project', $tasksOwnedByUser)
            ->count();

        $taskCounts = DB::table('tasks')
            ->join('projects', 'tasks.project_id', '=', 'projects.id')
            ->where('projects.user_id', $userId)
            ->select('tasks.status')
            ->selectRaw('COUNT(tasks.id) as task_count')
            ->groupBy('tasks.status')
            ->pluck('task_count', 'tasks.status');

        $tasksByStatus = [
            'todo' => (int) $taskCounts->get('todo', 0),
            'in_progress' => (int) $taskCounts->get('in_progress', 0),
            'done' => (int) $taskCounts->get('done', 0),
        ];

        $overdueTasksQuery = Task::query()
            ->whereHas('project', $tasksOwnedByUser)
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
