<?php

namespace App\Modules\Identity\Presentation\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\ValidationException;

class PasswordUpdateRequest extends FormRequest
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
            'current_password' => ['required', 'current_password:web'],
            'password' => ['required', 'string', Password::defaults(), 'confirmed', 'different:current_password'],
        ];
    }

    /**
     * Pastikan sandi baru tidak sama dengan yang lama.
     *
     * @throws ValidationException
     */
    public function validateNewPasswordDiffers(): void
    {
        if (Hash::check((string) $this->input('password'), (string) $this->user()->password)) {
            throw ValidationException::withMessages([
                'password' => __('Kata sandi baru tidak boleh sama dengan kata sandi lama.'),
            ]);
        }
    }
}
