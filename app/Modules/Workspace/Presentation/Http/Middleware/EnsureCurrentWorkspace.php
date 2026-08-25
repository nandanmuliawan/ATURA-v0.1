<?php

namespace App\Modules\Workspace\Presentation\Http\Middleware;

use App\Modules\Workspace\Application\CurrentWorkspaceManager;
use Closure;
use Illuminate\Http\Request;

/**
 * Pastikan pengguna memiliki workspace aktif; bila belum, arahkan ke onboarding.
 */
class EnsureCurrentWorkspace
{
    public function __construct(
        private readonly CurrentWorkspaceManager $manager,
    ) {}

    public function handle(Request $request, Closure $next): mixed
    {
        $user = $request->user();

        if ($user === null) {
            return redirect()->route('login');
        }

        $workspace = $this->manager->resolve($request, $user);

        if ($workspace === null) {
            return redirect()->route('onboarding.index');
        }

        return $next($request);
    }
}
