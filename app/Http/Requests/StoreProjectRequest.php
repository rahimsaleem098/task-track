<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreProjectRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('create', \App\Models\Project::class) === true;
    }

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
}
