<?php

namespace App\Modules\Identity\Application\Actions;

use App\Modules\Identity\Domain\Models\User;
use Illuminate\Validation\ValidationException;

class AuthenticateUser
{
    /**
     * Autentikasi kredensial dan pastikan akun aktif.
     *
     * @return User Pengguna yang terautentikasi.
     *
     * @throws ValidationException Ketika kredensial salah atau akun dinonaktifkan.
     */
    public function execute(string $email, string $password): User
    {
        /** @var User|null $user */
        $user = User::query()->where('email', $email)->first();

        if ($user === null || ! password_verify($password, (string) $user->password)) {
            throw ValidationException::withMessages([
                'email' => __('Kredensial ini tidak cocok dengan catatan kami.'),
            ]);
        }

        if ($user->isDeactivated()) {
            throw ValidationException::withMessages([
                'email' => __('Akun ini telah dinonaktifkan.'),
            ]);
        }

        return $user;
    }
}
