<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class RegisterPmeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'company_name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'unique:users,email'],
            'phone' => [
                'required', 'string', 'unique:users,phone',
                'regex:/^(\+221|00221)?(70|75|76|77|78)[0-9]{7}$/',
            ],
            'password' => ['required', 'string', 'min:8', 'regex:/[a-zA-Z]/', 'regex:/[0-9]/', 'confirmed'],
            'sector' => ['required', 'string', 'max:255'],
            'region' => ['required', 'string', 'max:255'],
            'ninea' => ['nullable', 'digits:9', 'unique:pmes,ninea'],
            'whatsapp' => ['required', 'string'],
            'description' => ['nullable', 'string', 'max:2000'],
            'website' => ['nullable', 'url'],
            'address' => ['nullable', 'string', 'max:255'],
            'intervention_zone' => ['nullable', 'string', 'max:255'],
            'lat' => ['nullable', 'numeric'],
            'lng' => ['nullable', 'numeric'],
        ];
    }

    public function messages(): array
    {
        return [
            'phone.regex' => 'Le numéro doit être un numéro sénégalais valide (ex: 771234567).',
            'ninea.digits' => 'Le NINEA doit contenir exactement 9 chiffres.',
            'password.regex' => 'Le mot de passe doit contenir au moins une lettre et un chiffre.',
        ];
    }
}
