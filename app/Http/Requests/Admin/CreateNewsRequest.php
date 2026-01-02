<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Validation\ValidationException;

class CreateNewsRequest extends FormRequest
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
     */
    public function rules(): array
    {
        return [
            'medium_id' => 'required|exists:medium,id',
            'category_id' => 'required|exists:categories,id',
            'title' => 'required|string|max:255',
            'featured_image' => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
            'meta_title' => 'required|string|max:300',
            'meta_keywords' => 'required|string|max:300',
            'meta_description' => 'required|string|max:500',
            'description' => 'required|string', 
            
        ];
    }

    /**
     * Return JSON validation errors instead of redirecting.
     */
    protected function failedValidation(Validator $validator)
    {
        $response = response()->json([
            'success' => false,
            'errors' => $validator->errors()
        ], 422);

        throw new ValidationException($validator, $response);
    }
}