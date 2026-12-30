<?php

namespace App\Http\Requests;

use App\Models\Project;
use App\Models\Role;
use App\Models\Task;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class UpdateTaskRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        $task = $this->route('task');
        $project = $this->route('project');

        $canUpdate = $task instanceof Task
            && $project instanceof Project
            && $this->user()?->can('update', [$task, $project]) === true;

        if (! $canUpdate) {
            return false;
        }

        $assigneeChanged = false;

        if ($this->exists('assigned_to')) {
            $newAssignee = $this->filled('assigned_to') ? (string) $this->input('assigned_to') : null;
            $currentAssignee = $task->assigned_to === null ? null : (string) $task->assigned_to;
            $assigneeChanged = $newAssignee !== $currentAssignee;
        }

        return ! $assigneeChanged
            || $this->user()?->can('assign', [Task::class, $project]) === true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, array<int, string>>
     */
    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:50'],
            'description' => ['nullable', 'string', 'max:500'],
            'priority' => ['required', 'in:low,medium,high'],
            'status' => ['required', 'in:todo,in_progress,done'],
            'due_date' => ['nullable', 'date'],
            'assigned_to' => [
                'nullable',
                'integer',
                Rule::exists('users', 'id')->whereIn(
                    'role_id',
                    Role::query()->whereIn('slug', ['employee', 'developer'])->pluck('id')->all(),
                ),
            ],
        ];
    }

    public function after(): array
    {
        return [function (Validator $validator): void {
            $task = $this->route('task');

            if ($task instanceof Task
                && $task->status === 'done'
                && $this->input('due_date') !== optional($task->due_date)->format('Y-m-d')) {
                $validator->errors()->add('due_date', 'Reopen this task before changing its due date.');
            }
        }];
    }
}
