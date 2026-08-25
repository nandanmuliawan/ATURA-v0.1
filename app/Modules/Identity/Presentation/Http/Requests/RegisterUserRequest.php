<?php

namespace App\Modules\Identity\Presentation\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Password;

class RegisterUserRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, list<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', Password::defaults(), 'confirmed'],
        ];
    }

    /**
     * @return array<string, list<mixed>|string>
     */
    public function messages(): array
    {
        return [
            'name.required' => __('Nama wajib diisi.'),
            'email.required' => __('Email wajib diisi.'),
            'email.unique' => __('Email sudah terdaftar.'),
            'password.confirmed' => __('Konfirmasi kata sandi tidak cocok.'),
        ];
    }
}
