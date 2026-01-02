<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class UpdateUserRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'name' => 'required|string|max:255',
            'phone' => 'nullable|string',
            'role' => 'required|string',
            'photo' => 'sometimes|image|max:2048',
            'description' => 'nullable|string',
        ];
    }
    
}