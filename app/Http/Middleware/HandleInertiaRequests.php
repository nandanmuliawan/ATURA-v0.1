<?php

namespace App\Http\Middleware;

use App\Modules\Identity\Domain\Models\User;
use App\Modules\Workspace\Application\CurrentWorkspaceManager;
use App\Modules\Workspace\Application\Queries\GetWorkspaceCapabilities;
use App\Modules\Workspace\Domain\Models\Workspace;
use Illuminate\Http\Request;
use Inertia\Middleware;

class HandleInertiaRequests extends Middleware
{
    /**
     * The root template that is loaded on the first page visit.
     */
    protected $rootView = 'app';

    /**
     * Determine the current asset version.
     */
    public function version(Request $request): ?string
    {
        return parent::version($request);
    }

    /**
     * Define the props that are shared by default.
     */
    public function share(Request $request): array
    {
        return [
            ...parent::share($request),
            'auth' => [
                'user' => fn (): ?array => $this->userData($request->user()),
            ],
            'flash' => [
                'status' => fn () => $request->session()->get('status'),
            ],
            'workspace' => fn (): ?array => $this->workspaceData($request),
        ];
    }

    /**
     * @return array<string, mixed>|null
     */
    private function userData(?User $user): ?array
    {
        if ($user === null) {
            return null;
        }

        return [
            'id' => $user->getKey(),
            'name' => $user->name,
            'email' => $user->email,
            'avatar_path' => $user->avatar_path,
            'locale' => $user->locale,
            'timezone' => $user->timezone,
            'must_verify_email' => ! $user->hasVerifiedEmail(),
        ];
    }

    /**
     * Workspace aktif, daftar workspace, dan capability untuk UI.
     *
     * @return array<string, mixed>|null
     */
    private function workspaceData(Request $request): ?array
    {
        /** @var User|null $user */
        $user = $request->user();

        if ($user === null) {
            return null;
        }

        /** @var CurrentWorkspaceManager $manager */
        $manager = app(CurrentWorkspaceManager::class);

        $current = $manager->resolve($request, $user);

        if ($current === null) {
            return ['current' => null, 'list' => [], 'capabilities' => null];
        }

        $capabilitiesQuery = app(GetWorkspaceCapabilities::class);

        $list = collect($manager->accessibleFor($user))
            ->map(fn (Workspace $workspace): array => [
                'id' => $workspace->getKey(),
                'name' => $workspace->name,
                'type' => $workspace->type,
                'is_current' => $workspace->is($current),
            ])
            ->values()
            ->all();

        return [
            'current' => [
                'id' => $current->getKey(),
                'name' => $current->name,
                'type' => $current->type,
                'is_personal' => $current->isPersonal(),
            ],
            'list' => $list,
            'capabilities' => $capabilitiesQuery->execute($user, $current),
        ];
    }
}
