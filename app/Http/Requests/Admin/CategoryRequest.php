<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class CategoryRequest extends FormRequest
{
    public function authorize(): bool
    {
        // allow all authenticated users; adjust if needed
        return true;
    }

    public function rules(): array
    {
        return [
            'english_title' => 'required|string|max:255',
            'sindhi_title'  => 'required|string|max:255',
            'urdu_title'    => 'required|string|max:255',
        ];
    }

    public function messages(): array
    {
        return [
            'english_title.required' => 'English title is required.',
            'sindhi_title.required'  => 'Sindhi title is required.',
            'urdu_title.required'    => 'Urdu title is required.',
        ];
    }
}