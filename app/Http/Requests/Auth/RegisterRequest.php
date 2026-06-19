<?php

namespace App\Http\Requests\Auth;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Password;

class RegisterRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'email'=>'required|email',
            'first_name' => ['required', 'string', 'max:100'],
            'last_name'  => ['required', 'string', 'max:100'],
            'brand_name' => ['required', 'string', 'max:150'],
            'password'   => [
                'required',
                'confirmed',
                Password::min(8)->mixedCase()->numbers(),
            ],
            'situation'          => ['nullable', 'in:launching,scaling,merch'],
            'production_volume'  => ['nullable', 'in:<100,100-300,300-1000,1000+'],
            'design_familiarity' => ['nullable', 'in:Beginner,Intermediate,Expert'],
            'used_before'        => ['nullable', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'email.unique'    => 'An account with this email already exists.',
            'email.email'     => 'Please enter a valid email address.',
            'password.min'    => 'Password must be at least 8 characters.',
        ];
    }
}
