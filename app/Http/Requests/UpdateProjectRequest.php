<?php

namespace App\Http\Requests;

use App\Models\Project;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class UpdateProjectRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        $project = $this->route('project');

        return $project instanceof Project
            && $this->user()?->can('update', $project) === true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, array<int, string>>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:50'],
            'description' => ['nullable', 'string', 'max:500'],
            'deadline' => ['nullable', 'date'],
            'status' => ['required', 'in:active,completed'],
        ];
    }

    public function messages(): array
    {
        return [
            'status.in' => 'The project status must be active or completed.',
        ];
    }

    public function after(): array
    {
        return [function (Validator $validator): void {
            $project = $this->route('project');

            if ($project instanceof Project
                && $project->status === 'completed'
                && $this->input('deadline') !== optional($project->deadline)->format('Y-m-d')) {
                $validator->errors()->add('deadline', 'Reopen this project before changing its deadline.');
            }
        }];
    }
}
