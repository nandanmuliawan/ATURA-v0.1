<?php

namespace App\Modules\Workspace\Presentation\Http\Controllers;

use App\Modules\Identity\Domain\Models\User;
use App\Modules\Workspace\Application\Actions\CreateWorkspace;
use App\Modules\Workspace\Application\CurrentWorkspaceManager;
use App\Modules\Workspace\Presentation\Http\Requests\OnboardingRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;

class OnboardingController
{
    public function index(Request $request, CurrentWorkspaceManager $manager)
    {
        /** @var User $user */
        $user = $request->user();

        // Sudah punya workspace? Langsung ke aplikasi.
        if ($manager->resolve($request, $user) !== null) {
            return redirect()->route('home');
        }

        return Inertia::render('Onboarding/ChooseWorkspace');
    }

    public function store(OnboardingRequest $request, CreateWorkspace $action, CurrentWorkspaceManager $manager): RedirectResponse
    {
        /** @var User $user */
        $user = $request->user();

        $choice = (string) $request->input('choice');

        // Lewati: buat Personal workspace default.
        $type = $choice === 'team' ? 'team' : 'personal';
        $name = $choice === 'team'
            ? (string) $request->input('name')
            : "Workspace {$user->name}";

        $workspace = $action->execute($user, $name, $type, $request->ip());

        $manager->resolve($request, $user);
        $request->session()->put(CurrentWorkspaceManager::SESSION_KEY, $workspace->getKey());
        $request->session()->save(); // Pastikan sesi tersimpan sebelum redirect untuk menghindari bug reload kosong

        return redirect()->route('home');
    }
}
