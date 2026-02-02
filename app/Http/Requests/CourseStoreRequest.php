<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CourseStoreRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check() && auth()->user()->isAdmin();
    }

    public function rules(): array
    {
        return [
            'title' => 'required|string',
            'code' => 'required|string|unique:courses,code',
            'description' => 'nullable|string',
            'hours' => 'required|integer|min:0',
        ];
    }
}
