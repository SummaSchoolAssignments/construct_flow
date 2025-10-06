<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateProjectRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'project_code' => 'required|integer|unique:projects,project_code,' . $this->route('project')->id,
            'name' => 'required|max:255',
            'status' => 'required|in:planned,active,on_hold,completed,cancelled',
            'start_date' => 'required|date',
        ];
    }

    public function messages(): array
    {
        return [
            'project_code.required' => 'Project code is required.',
            'project_code.unique' => 'Project code must be unique.',
            'project_code.max' => 'Project code must not exceed 20 characters.',
            'name.required' => 'Project name is required.',
            'name.max' => 'Project name must not exceed 255 characters.',
            'status.required' => 'Status is required.',
            'status.in' => 'Status must be one of the following: planned, active, on_hold, completed, cancelled.',
            'start_date.required' => 'Start date is required.',
            'start_date.date' => 'Start date must be a valid date.',
        ];
    }
}
