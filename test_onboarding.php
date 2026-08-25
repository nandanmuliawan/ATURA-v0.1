<?php

require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$user = App\Modules\Identity\Domain\Models\User::first() ?? App\Modules\Identity\Domain\Models\User::factory()->create();
$action = app(App\Modules\Workspace\Application\Actions\CreateWorkspace::class);
$workspace = $action->execute($user, 'Test Team', 'team');

$manager = app(App\Modules\Workspace\Application\CurrentWorkspaceManager::class);
$accessible = collect($manager->accessibleFor($user))->map->toArray();
$request = Illuminate\Http\Request::create('/');
$request->setUserResolver(fn () => $user);
// Simulate session
$session = app('session.store');
$request->setLaravelSession($session);

$resolved = $manager->resolve($request, $user);

var_dump(
    $workspace->toArray(),
    $accessible->toArray(),
    $resolved?->toArray(),
    $session->get(App\Modules\Workspace\Application\CurrentWorkspaceManager::SESSION_KEY)
);
