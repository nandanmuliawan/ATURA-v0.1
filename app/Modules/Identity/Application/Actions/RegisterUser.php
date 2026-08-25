<?php

namespace App\Modules\Identity\Application\Actions;

use App\Modules\Identity\Domain\Models\User;
use Illuminate\Auth\Events\Registered;

class RegisterUser
{
    /**
     * Daftarkan pengguna baru dan picu pengiriman verifikasi email.
     *
     * @param  array{name: string, email: string, password: string}  $data
     * @return User Pengguna yang baru dibuat (belum terverifikasi email).
     */
    public function execute(array $data): User
    {
        /** @var User $user */
        $user = User::query()->create($data);

        event(new Registered($user));

        return $user;
    }
}
