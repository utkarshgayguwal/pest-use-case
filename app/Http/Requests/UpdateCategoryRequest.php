<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateCategoryRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
        ];
    }

    public function messages()
    {
        return [
            'name.required' => 'The name field must be valid.',
            'name.string' => 'The name field must be valid.',
            'name.max:255' => 'The name field must be valid.',
            'description.required' => 'The description field must be valid.',
            'description.string' => 'The description field must be valid.',
        ];
    }
}