<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CourseUpdateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check() && auth()->user()->isAdmin();
    }

    public function rules(): array
    {
        $id = $this->route('id');
        return [
            'title' => 'sometimes|string',
            'code' => 'sometimes|string|unique:courses,code,'.$id,
            'description' => 'nullable|string',
            'hours' => 'sometimes|integer|min:0',
        ];
    }
}
