<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class RegisterClientRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'unique:users,email'],
            'phone' => [
                'required', 'string', 'unique:users,phone',
                'regex:/^(\+221|00221)?(70|75|76|77|78)[0-9]{7}$/',
            ],
            'password' => ['required', 'string', 'min:8', 'regex:/[a-zA-Z]/', 'regex:/[0-9]/', 'confirmed'],
        ];
    }

    public function messages(): array
    {
        return [
            'phone.regex' => 'Le numéro doit être un numéro sénégalais valide (ex: 771234567).',
            'password.regex' => 'Le mot de passe doit contenir au moins une lettre et un chiffre.',
        ];
    }
}
