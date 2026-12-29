<?php

namespace App\Policies;

use App\Models\Project;
use App\Models\Task;
use App\Models\User;

class TaskPolicy
{
    public function viewAny(User $user, Project $project): bool
    {
        return $user->hasPermission('tasks.view_all')
            || ($user->hasPermission('tasks.view_assigned')
                && $project->tasks()->where('assigned_to', $user->id)->exists());
    }

    public function view(User $user, Task $task, Project $project): bool
    {
        return $task->project_id === $project->id
            && ($user->hasPermission('tasks.view_all')
                || ($user->hasPermission('tasks.view_assigned') && $task->assigned_to === $user->id));
    }

    public function create(User $user, Project $project): bool
    {
        return $user->hasPermission('tasks.create');
    }

    public function assign(User $user, Project $project): bool
    {
        return $user->hasPermission('tasks.assign');
    }

    public function update(User $user, Task $task, Project $project): bool
    {
        return $task->project_id === $project->id
            &&( $user->hasPermission('tasks.update')
            || ($user->hasPermission('tasks.update_assigned') && $task->assigned_to === $user->id));
    }

    public function updateStatus(User $user, Task $task, Project $project): bool
    {
        return $task->project_id === $project->id
            && $user->hasPermission('tasks.update_status')
            && ($user->hasPermission('tasks.view_all') || $task->assigned_to === $user->id);
    }

    public function delete(User $user, Task $task, Project $project): bool
    {
        return $task->project_id === $project->id
            && $user->hasPermission('tasks.delete');
    }
}
