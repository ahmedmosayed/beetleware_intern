<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class AdminAttendanceFilterRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check() && auth()->user()->isAdmin();
    }

    public function rules(): array
    {
        return [
            'student_id' => 'sometimes|integer|exists:users,id',
            'date_from' => 'sometimes|date',
            'date_to' => 'sometimes|date',
        ];
    }
}
