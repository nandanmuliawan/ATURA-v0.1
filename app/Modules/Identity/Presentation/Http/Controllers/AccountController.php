<?php

namespace App\Modules\Identity\Presentation\Http\Controllers;

use App\Modules\Identity\Application\Actions\DeactivateAccount;
use App\Modules\Identity\Domain\Models\User;
use App\Modules\Identity\Presentation\Http\Requests\DeactivateAccountRequest;
use Illuminate\Http\RedirectResponse;

class AccountController
{
    public function destroy(DeactivateAccountRequest $request, DeactivateAccount $action): RedirectResponse
    {
        /** @var User $user */
        $user = $request->user();

        $action->execute($user);

        auth('web')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()
            ->route('login')
            ->with('status', __('Akun Anda telah dinonaktifkan.'));
    }
}
