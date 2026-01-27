<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateTagRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => 'sometimes|string|max:255|unique:tags,name,' . ($this->route('tag') ?? 'NULL'),
            'color' => 'nullable|regex:/^#[0-9A-F]{6}$/i',
        ];
    }
}
