# ATURA Architecture

ATURA menggunakan pragmatic modular monolith dengan layered architecture di dalam setiap modul.

## Module Boundaries

| Modul | Kepemilikan awal |
| --- | --- |
| Identity | users, sessions |
| Workspace | workspaces, workspace_members, workspace_invitations |
| Project | projects, project_members |
| WorkItem | work_items, work_item_assignees, work_item_dependencies, tags, work_item_tags |
| Planning | milestones, work_sessions, user_view_preferences |
| Collaboration | comments, comment_mentions, work_item_watchers |
| Attachment | attachments |
| Notification | notifications, notification_preferences |
| Activity | activity_events, audit_logs, outbox_events |
| Shared | Primitive teknis lintas modul tanpa aturan domain |

## Dependency Rules

```text
Presentation -> Application -> Domain
Infrastructure -> Application/Domain contracts
```

- Domain tidak bergantung pada Inertia, Redis, Reverb, controller, atau UI.
- Controller tipis dan mendelegasikan use case ke Application Action.
- Modul lain tidak menulis langsung tabel milik modul berbeda.
- Komunikasi lintas modul memakai public Action, Contract, Query, atau Event.
- Synchronous call dipakai saat hasil diperlukan langsung; event dipakai untuk reaksi asinkron.

## Initial Layer Layout

Setiap modul yang mulai diimplementasikan mengikuti:

```text
app/Modules/<Module>/
├── Domain/{Models,Enums,ValueObjects,Rules,Events}
├── Application/{Actions,DTOs,Queries,Contracts}
├── Infrastructure/{Persistence,Listeners,Providers}
├── Presentation/Http/{Controllers,Requests,Resources}
└── Tests
```

## Runtime Services

- MySQL: sumber data permanen.
- Redis: cache, session, queue, lock, dan rate limiting.
- Laravel Queue Worker: memproses Redis queue melalui `php artisan queue:work redis`; production dikelola oleh Supervisor atau systemd.
- Reverb: WebSocket/broadcasting.
- S3/MinIO: binary attachment melalui Filesystem.
- Octane + FrankenPHP: runtime aplikasi production; Windows development menggunakan WSL. Docker tetap tersedia sebagai opsi deployment/development terpisah.
