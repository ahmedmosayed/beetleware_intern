<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateTaskRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title' => 'sometimes|string|max:255',
            'description' => 'nullable|string|max:1000',
            'assignee_id' => 'nullable|exists:users,id',
            'status' => 'sometimes|in:draft,in_progress,done,archived',
            'priority' => 'nullable|integer|min:0|max:3',
            'due_date' => 'nullable|date',
        ];
    }
}
