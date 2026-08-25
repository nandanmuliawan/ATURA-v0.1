<?php

use App\Modules\Identity\Presentation\Http\Controllers\AccountController;
use App\Modules\Identity\Presentation\Http\Controllers\AuthenticatedSessionController;
use App\Modules\Identity\Presentation\Http\Controllers\AuthSessionController;
use App\Modules\Identity\Presentation\Http\Controllers\EmailVerificationNotificationController;
use App\Modules\Identity\Presentation\Http\Controllers\NewPasswordController;
use App\Modules\Identity\Presentation\Http\Controllers\PasswordController;
use App\Modules\Identity\Presentation\Http\Controllers\PasswordResetLinkController;
use App\Modules\Identity\Presentation\Http\Controllers\ProfileController;
use App\Modules\Identity\Presentation\Http\Controllers\RegisteredUserController;
use App\Modules\Identity\Presentation\Http\Controllers\VerifyEmailController;
use App\Modules\Identity\Presentation\Http\Middleware\EnsureAuthSessionIsActive;
use App\Modules\Workspace\Presentation\Http\Controllers\OnboardingController;
use App\Modules\Workspace\Presentation\Http\Controllers\WorkspaceController;
use App\Modules\Workspace\Presentation\Http\Controllers\WorkspaceMemberController;
use App\Modules\Workspace\Presentation\Http\Controllers\WorkspaceSettingsController;
use App\Modules\Workspace\Presentation\Http\Middleware\EnsureCurrentWorkspace;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return inertia('Home');
})->middleware(EnsureCurrentWorkspace::class)->name('home');

/*
|--------------------------------------------------------------------------
| Identity — Tamu (belum masuk)
|--------------------------------------------------------------------------
*/

Route::middleware('guest')->group(function (): void {
    Route::get('register', fn () => inertia('Auth/Register'))->name('register');
    Route::post('register', [RegisteredUserController::class, 'store'])
        ->middleware('throttle:6,1')->name('register.store');

    Route::get('login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('login', [AuthenticatedSessionController::class, 'store'])->name('login.store');

    Route::get('forgot-password', fn () => inertia('Auth/ForgotPassword'))->name('password.request');
    Route::post('forgot-password', [PasswordResetLinkController::class, 'store'])
        ->middleware('throttle:6,1')->name('password.email');

    Route::get('reset-password/{token}', [NewPasswordController::class, 'create'])->name('password.reset');
    Route::post('reset-password', [NewPasswordController::class, 'store'])
        ->middleware('throttle:6,1')->name('password.update');
});

/*
|--------------------------------------------------------------------------
| Identity — Verifikasi Email
|--------------------------------------------------------------------------
*/

// Tautan dari email: tanpa middleware auth.session karena sesi belum ada.
Route::get('verify-email/{id}/{hash}', VerifyEmailController::class)
    ->middleware(['signed', 'throttle:6,1'])
    ->name('verification.verify');

Route::middleware('auth')->group(function (): void {
    Route::get('verify-email', function () {
        return inertia('Auth/VerifyEmail', [
            'status' => session('status'),
        ]);
    })->name('verification.notice');

    Route::post('email/verification-notification', [EmailVerificationNotificationController::class, 'store'])
        ->middleware('throttle:4,1')
        ->name('verification.send');

    /*
    |--------------------------------------------------------------------------
    | Workspace — onboarding, switcher, anggota & undangan
    |--------------------------------------------------------------------------
    */
    Route::get('onboarding', [OnboardingController::class, 'index'])->name('onboarding.index');
    Route::post('onboarding', [OnboardingController::class, 'store'])->name('onboarding.store');

    Route::get('invitations/{token}', [WorkspaceMemberController::class, 'showInvitation'])
        ->name('invitations.show');
    Route::post('invitations/{token}/accept', [WorkspaceMemberController::class, 'acceptInvitation'])
        ->name('invitations.accept');
    Route::post('invitations/{token}/reject', [WorkspaceMemberController::class, 'rejectInvitation'])
        ->name('invitations.reject');

    Route::post('workspaces/switch', [WorkspaceController::class, 'switch'])->name('workspaces.switch');

    /*
    |--------------------------------------------------------------------------
    | Identity — Terotentikasi
    |--------------------------------------------------------------------------
    */
    Route::middleware(EnsureAuthSessionIsActive::class)->group(function (): void {
        Route::post('logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');

        // Halaman yang membutuhkan workspace aktif.
        Route::middleware(EnsureCurrentWorkspace::class)->group(function (): void {
            Route::patch('settings/workspace', [WorkspaceController::class, 'update'])->name('workspace.update');
            Route::post('settings/workspace/convert', [WorkspaceSettingsController::class, 'convert'])->name('workspace.convert');
            Route::post('settings/workspace/transfer-ownership', [WorkspaceSettingsController::class, 'transferOwnership'])->name('workspace.transfer-ownership');
            Route::get('settings/workspace', [WorkspaceSettingsController::class, 'index'])->name('settings.workspace');

            Route::get('settings/members', [WorkspaceMemberController::class, 'index'])->name('members.index');
            Route::post('settings/members/invite', [WorkspaceMemberController::class, 'invite'])
                ->middleware('throttle:10,1')->name('members.invite');
            Route::patch('settings/members/{member}', [WorkspaceMemberController::class, 'updateRole'])->name('members.update-role');
            Route::delete('settings/members/{member}', [WorkspaceMemberController::class, 'remove'])->name('members.remove');
            Route::post('settings/invitations/{invitation}/cancel', [WorkspaceMemberController::class, 'cancelInvitation'])->name('invitations.cancel');
            Route::post('settings/invitations/{invitation}/resend', [WorkspaceMemberController::class, 'resendInvitation'])->name('invitations.resend');
        });

        Route::patch('profile', [ProfileController::class, 'update'])->name('profile.update');

        Route::put('password', [PasswordController::class, 'update'])->name('password.change');

        Route::get('settings/profile', [AuthSessionController::class, 'index'])->name('profile.edit');
        Route::get('settings/sessions', [AuthSessionController::class, 'index'])->name('sessions.index');
        Route::delete('settings/sessions/{authSession}', [AuthSessionController::class, 'destroy'])->name('sessions.destroy');
        Route::delete('settings/sessions-others', [AuthSessionController::class, 'destroyOthers'])->name('sessions.destroy-others');

        Route::delete('account', [AccountController::class, 'destroy'])->name('account.destroy');
    });
});
