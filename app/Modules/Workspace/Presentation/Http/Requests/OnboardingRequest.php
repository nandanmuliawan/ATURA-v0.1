<?php

namespace App\Modules\Workspace\Presentation\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class OnboardingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, list<string>>
     */
    public function rules(): array
    {
        return [
            'choice' => ['required', 'in:personal,team,skip'],
            'name' => ['required_if:choice,team', 'nullable', 'string', 'max:255'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'name.required_if' => __('Nama workspace wajib diisi untuk workspace Tim.'),
        ];
    }
}
