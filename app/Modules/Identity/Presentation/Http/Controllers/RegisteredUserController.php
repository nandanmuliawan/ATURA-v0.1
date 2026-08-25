<?php

namespace App\Modules\Identity\Presentation\Http\Controllers;

use App\Modules\Identity\Application\Actions\RegisterUser;
use App\Modules\Identity\Domain\Models\User;
use App\Modules\Identity\Presentation\Http\Requests\RegisterUserRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;

class RegisteredUserController
{
    public function store(RegisterUserRequest $request, RegisterUser $action): RedirectResponse
    {
        /** @var User $user */
        $user = $action->execute($request->validated());

        Auth::login($user);

        return redirect()->route('verification.notice');
    }
}
