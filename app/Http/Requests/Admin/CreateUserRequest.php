<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Validation\ValidationException;

class CreateUserRequest extends FormRequest {
    /**
    * Determine if the user is authorized to make this request.
    */

    public function authorize(): bool {
        return true;
    }

    /**
    * Validation rules.
    */

    public function rules(): array {
        return [
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            // 'password' => 'required|min:6',
            'photo' => 'required|image|mimes:jpeg,png,jpg|max:2048',
            'phone' => 'required|string',
            'role' => 'required|string',
            'description' => 'required|string',
        ];
    }

    /**
    * Handle failed validation for AJAX.
    */
    protected function failedValidation( Validator $validator ) {
        $response = response()->json( [
            'success' => false,
            'errors' => $validator->errors()
        ], 422 );

        throw new ValidationException( $validator, $response );
    }

}