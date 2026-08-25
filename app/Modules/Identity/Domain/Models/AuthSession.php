<?php

namespace App\Modules\Identity\Domain\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Sesi login aktif milik modul Identity.
 * Digunakan untuk daftar sesi, revoke perangkat lain, dan audit keamanan akun.
 */
#[Fillable(['user_id', 'secret_hash', 'ip_address', 'user_agent', 'login_at', 'last_active_at', 'revoked_at'])]
#[Hidden(['secret_hash'])]
class AuthSession extends Model
{
    protected $table = 'identity_auth_sessions';

    protected function casts(): array
    {
        return [
            'login_at' => 'datetime',
            'last_active_at' => 'datetime',
            'revoked_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function isActive(): bool
    {
        return $this->revoked_at === null;
    }

    /**
     * Cek apakah secret sesi cocok. Secret disimpan sebagai hash SHA-256.
     */
    public function matchesSecret(string $secret): bool
    {
        return hash_equals($this->secret_hash, hash('sha256', $secret));
    }
}
