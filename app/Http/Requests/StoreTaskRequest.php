<?php

namespace App\Http\Requests;

use App\Models\Project;
use App\Models\Role;
use App\Models\Task;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreTaskRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        $project = $this->route('project');

        return $project instanceof Project
            && $this->user()?->can('create', [Task::class, $project]) === true
            && (! $this->filled('assigned_to')
                || $this->user()?->can('assign', [Task::class, $project]) === true);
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
            'assigned_to' => ['nullable','integer',
                Rule::exists('users', 'id'),Rule::exists('users','id')->whereIn(
                    'role_id',
                    Role::query()->whereIn('slug', ['employee','developer'])->pluck('id')->all(),
                ),
            ],
        ];
    }
}
