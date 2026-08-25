<?php

namespace App\Modules\Workspace\Infrastructure\Providers;

use App\Modules\Workspace\Application\CurrentWorkspaceManager;
use App\Modules\Workspace\Domain\Models\Workspace;
use App\Modules\Workspace\Domain\Policies\WorkspacePolicy;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class WorkspaceServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(CurrentWorkspaceManager::class);
    }

    public function boot(): void
    {
        Gate::policy(Workspace::class, WorkspacePolicy::class);
    }
}
