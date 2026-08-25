<?php

require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$user = App\Modules\Identity\Domain\Models\User::first();
$manager = app(App\Modules\Workspace\Application\CurrentWorkspaceManager::class);
$request = Illuminate\Http\Request::create('/');
$request->setUserResolver(fn () => $user);

$session = app('session.store');
$request->setLaravelSession($session);

$resolved = $manager->resolve($request, $user);

echo "Resolved Workspace ID: " . ($resolved ? $resolved->getKey() : 'NULL') . "\n";
