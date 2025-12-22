<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateProductRequest extends FormRequest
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
            'price' => ['required', 'numeric'],
            'stock' => ['required', 'integer'],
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
            'price.required' => 'The price field must be valid.',
            'price.numeric' => 'The price field must be valid.',
            'stock.required' => 'The stock field must be valid.',
            'stock.integer' => 'The stock field must be valid.',
        ];
    }
}