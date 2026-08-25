<?php

namespace App\Modules\Identity\Presentation\Http\Controllers;

use App\Modules\Identity\Domain\Models\User;
use App\Modules\Identity\Presentation\Http\Requests\ProfileUpdateRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;

class ProfileController
{
    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        /** @var User $user */
        $user = $request->user();

        $data = [
            'name' => (string) $request->input('name'),
            'locale' => (string) $request->input('locale'),
            'timezone' => (string) $request->input('timezone'),
        ];

        if ($request->hasFile('avatar')) {
            if ($user->avatar_path !== null) {
                Storage::disk('public')->delete($user->avatar_path);
            }

            $data['avatar_path'] = $request->file('avatar')?->store('avatars', 'public');
        }

        $user->fill($data)->save();

        return back()->with('status', 'profile-updated');
    }
}
