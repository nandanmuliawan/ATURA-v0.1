<?php

use App\Modules\Activity\Infrastructure\Providers\ActivityServiceProvider;
use App\Modules\Attachment\Infrastructure\Providers\AttachmentServiceProvider;
use App\Modules\Collaboration\Infrastructure\Providers\CollaborationServiceProvider;
use App\Modules\Identity\Infrastructure\Providers\IdentityServiceProvider;
use App\Modules\Notification\Infrastructure\Providers\NotificationServiceProvider;
use App\Modules\Planning\Infrastructure\Providers\PlanningServiceProvider;
use App\Modules\Project\Infrastructure\Providers\ProjectServiceProvider;
use App\Modules\Shared\Infrastructure\Providers\SharedServiceProvider;
use App\Modules\WorkItem\Infrastructure\Providers\WorkItemServiceProvider;
use App\Modules\Workspace\Infrastructure\Providers\WorkspaceServiceProvider;
use App\Providers\AppServiceProvider;

return [
    AppServiceProvider::class,
    IdentityServiceProvider::class,
    WorkspaceServiceProvider::class,
    ProjectServiceProvider::class,
    WorkItemServiceProvider::class,
    PlanningServiceProvider::class,
    CollaborationServiceProvider::class,
    AttachmentServiceProvider::class,
    NotificationServiceProvider::class,
    ActivityServiceProvider::class,
    SharedServiceProvider::class,
];
