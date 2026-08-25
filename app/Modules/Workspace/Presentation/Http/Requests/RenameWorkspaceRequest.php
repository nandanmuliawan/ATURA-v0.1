<?php

namespace App\Modules\Workspace\Presentation\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class RenameWorkspaceRequest extends FormRequest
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
            'name' => ['required', 'string', 'max:255'],
        ];
    }
}
