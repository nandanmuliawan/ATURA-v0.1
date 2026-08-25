<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table): void {
            $table->string('avatar_path')->nullable()->after('password');
            $table->string('locale', 10)->default('id')->after('avatar_path');
            $table->string('timezone')->default('Asia/Jakarta')->after('locale');
            $table->timestamp('deactivated_at')->nullable()->after('timezone');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table): void {
            $table->dropColumn(['avatar_path', 'locale', 'timezone', 'deactivated_at']);
        });
    }
};
