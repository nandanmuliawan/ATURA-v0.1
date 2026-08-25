# PRD dan Prompt Implementasi
# Aplikasi Project Management Personal dan Tim
# Nama Aplikasi ATURA
## 1. Ringkasan Produk

Bangun aplikasi web project management yang mendukung dua jenis workspace dalam satu aplikasi:

1. **Workspace Personal** untuk freelancer, indie developer, pelajar, dan pengguna yang bekerja sendiri.
2. **Workspace Tim** untuk beberapa pengguna yang berkolaborasi dalam proyek yang sama.

Mode melekat pada workspace, bukan akun. Satu pengguna dapat memiliki beberapa workspace Personal dan menjadi anggota beberapa workspace Tim.

Gunakan satu codebase, satu deployment, dan model data inti yang sama. Fitur kolaborasi hanya aktif pada workspace Tim dan ditampilkan berdasarkan capability pengguna.

## 2. Tujuan Produk

Aplikasi harus membantu pengguna menjawab:

- Apa yang harus dikerjakan hari ini?
- Apa proyek, milestone, dan target berikutnya?
- Apa yang sedang berjalan, terlambat, atau terhambat?
- Siapa yang bertanggung jawab pada setiap tugas dalam mode Tim?
- Diskusi, dokumen, dan perubahan apa yang berkaitan dengan pekerjaan?
- Aktivitas apa yang membutuhkan perhatian pengguna?

Alur Personal:

```text
User -> Personal Workspace -> Project -> Milestone -> Work Item -> Work Session -> Done
```

Alur Tim:

```text
User -> Team Workspace -> Project -> Work Item
     -> Assignment -> Discussion -> Review -> Done
```

## 3. Peran AI Agent

Anda adalah senior product engineer, Laravel architect, Svelte engineer, database designer, DevOps engineer, dan application security engineer.

Bangun produk secara bertahap tetapi lengkap. Sebuah fitur hanya boleh dianggap selesai jika memiliki:

- Antarmuka yang dapat digunakan
- Backend dan aturan bisnis
- Penyimpanan database
- Validasi
- Authorization
- Loading, empty, success, dan error state
- Audit atau activity event bila relevan
- Pengujian pada jalur penting

Jangan menandai fitur selesai hanya karena halaman atau komponennya sudah terlihat.

---

# 4. Tech Stack Wajib

## Backend

- Laravel 13
- PHP sesuai versi minimum Laravel 13
- Laravel Octane dengan FrankenPHP
- Eloquent ORM dan Query Builder
- Controllers, Form Requests, Policies, Gates
- Actions/Application Services
- Events, Listeners, Jobs, Notifications, Mail, Scheduler
- Laravel Filesystem

## Frontend

- Inertia.js
- Svelte 5
- TypeScript strict mode
- Tailwind CSS
- Vite
- Komponen UI aksesibel; shadcn-svelte dapat digunakan
- Jangan gunakan SvelteKit karena routing, autentikasi, dan server ditangani Laravel

## Data dan Infrastruktur

- MySQL sebagai sumber data permanen
- Redis untuk session, cache, rate limiting, queue, lock, dan data sementara
- Laravel Queue Worker menggunakan `queue:work` untuk Redis queue
- Laravel Reverb untuk WebSocket dan broadcasting
- Nginx sebagai reverse proxy, TLS termination, static asset server, upload limit, dan WebSocket proxy
- S3 atau MinIO untuk attachment melalui Laravel Filesystem

## Testing dan Quality

- Pest atau PHPUnit
- Laravel feature, policy, queue, notification, dan integration tests
- Vitest untuk unit test frontend
- Playwright untuk alur end-to-end penting
- PHPStan/Larastan
- Laravel Pint
- ESLint dan Prettier

---

# 5. Arsitektur: Pragmatic Modular Monolith + Layered Architecture

## 5.1 Prinsip utama

Gunakan **Modular Monolith sebagai arsitektur tingkat aplikasi** dan **Layered Architecture di dalam setiap modul**.

Artinya:

- Sistem tetap berupa satu aplikasi Laravel.
- Sistem mempunyai satu repository utama dan satu unit deployment.
- Kode dibagi berdasarkan domain bisnis, bukan hanya berdasarkan jenis file teknis.
- Setiap modul mempunyai layer internal yang jelas.
- Modul tidak boleh mengakses detail internal modul lain secara sembarangan.
- Gunakan abstraksi seperlunya, bukan Clean Architecture yang terlalu formal.
- Jangan membuat microservices pada tahap awal.

## 5.2 Modul bisnis

Gunakan modul berikut sebagai titik awal:

```text
app/Modules/
├── Identity/
├── Workspace/
├── Project/
├── WorkItem/
├── Planning/
├── Collaboration/
├── Attachment/
├── Notification/
├── Activity/
└── Shared/
```

Tanggung jawab:

- **Identity**: akun, autentikasi, profil, session, keamanan akun.
- **Workspace**: Personal/Tim, membership, invitation, role, capability.
- **Project**: proyek, project member, arsip, ringkasan proyek.
- **WorkItem**: task, issue, subtask, status, assignment, tag, dependency.
- **Planning**: milestone, Hari Ini, kalender, Gantt, sesi kerja.
- **Collaboration**: komentar, reply, mention, watcher, review.
- **Attachment**: metadata, upload, download, preview, storage policy.
- **Notification**: in-app notification, email notification, preference.
- **Activity**: activity feed dan audit log.
- **Shared**: primitive teknis yang benar-benar lintas modul dan bebas aturan domain.

Jangan menjadikan `Shared` sebagai tempat membuang kode yang belum jelas kepemilikannya.

## 5.3 Layer di dalam modul

Struktur dasar:

```text
app/Modules/WorkItem/
├── Domain/
│   ├── Models/
│   ├── Enums/
│   ├── ValueObjects/
│   ├── Rules/
│   └── Events/
├── Application/
│   ├── Actions/
│   ├── DTOs/
│   ├── Queries/
│   └── Contracts/
├── Infrastructure/
│   ├── Persistence/
│   ├── Listeners/
│   └── Providers/
├── Presentation/
│   ├── Http/
│   │   ├── Controllers/
│   │   ├── Requests/
│   │   └── Resources/
│   └── Broadcasting/
└── Tests/
```

### Domain

Berisi aturan bisnis yang menjadi inti modul:

- Entitas dan model domain
- Enum dan value object
- Policy/rule domain
- Domain event
- Invariant seperti status transition dan satu sesi kerja aktif

Domain tidak boleh bergantung pada Controller, Inertia, Redis, Reverb, Nginx, atau detail UI.

### Application

Berisi use case aplikasi:

- Action seperti `CreateWorkItem`, `MoveWorkItem`, `AssignMember`
- DTO/input-output use case
- Query service untuk read model kompleks
- Transaction boundary
- Orkestrasi lintas entity
- Pemanggilan kontrak modul atau infrastructure

Application tidak menangani detail tampilan.

### Infrastructure

Berisi implementasi teknis:

- Eloquent persistence
- Query database kompleks
- Redis cache dan lock
- S3/MinIO adapter
- Email adapter
- Queue listener
- Reverb publisher
- Implementasi contract eksternal

### Presentation

Berisi pintu masuk pengguna dan transport:

- Controller
- Form Request
- Inertia response
- API Resource bila diperlukan
- Broadcast channel authorization
- Mapping data ke page props

Controller harus tipis dan memanggil Application Action.

## 5.4 Aturan dependency

Arah dependency utama:

```text
Presentation -> Application -> Domain
Infrastructure -> Application/Domain contracts
```

Ketentuan:

- Domain tidak bergantung pada Presentation atau Infrastructure.
- Controller tidak menulis business logic kompleks.
- Svelte tidak mengakses database.
- Modul tidak mengubah tabel milik modul lain secara langsung.
- Komunikasi lintas modul dilakukan melalui public Action, Contract, Query, atau Event.
- Hindari circular dependency antar-modul.
- Gunakan architectural tests atau dependency checks bila praktis.

## 5.5 Aturan komunikasi antar-modul

Gunakan synchronous call ketika hasil diperlukan langsung:

```text
WorkItem Application -> Workspace Capability Contract
```

Gunakan event ketika modul lain hanya perlu bereaksi:

```text
WorkItemAssigned
├── Notification listener
├── Activity listener
└── Reverb broadcast listener
```

Event listener tidak boleh mengubah hasil transaksi utama secara tidak terduga. Pekerjaan berat harus masuk queue.

## 5.6 Pendekatan pragmatis

Jangan otomatis membuat semua pola berikut untuk setiap operasi:

- Repository interface
- Repository implementation
- Service interface
- Factory
- Mapper
- DTO bertingkat

Gunakan repository contract hanya jika:

- Ada lebih dari satu implementasi penyimpanan
- Domain perlu benar-benar dipisahkan dari persistence
- Query atau integrasi cukup kompleks
- Pengujian mendapatkan manfaat jelas

Untuk CRUD sederhana, Eloquent dapat digunakan di dalam Application Action atau Infrastructure Query object selama batas modul tetap terjaga.

## 5.7 Struktur frontend

```text
resources/js/
├── core/
│   ├── inertia/
│   ├── realtime/
│   ├── i18n/
│   └── types/
├── modules/
│   ├── identity/
│   ├── workspace/
│   ├── project/
│   ├── work-item/
│   ├── planning/
│   ├── collaboration/
│   └── notification/
├── components/ui/
├── layouts/
└── pages/
```

Setiap modul frontend dapat memiliki:

```text
components/
pages/
types/
utils/
stores/
```

Jangan menduplikasi seluruh server state ke global store. Gunakan Inertia props untuk server state dan state lokal Svelte untuk UI sementara.

---

# 6. Konsep Workspace Personal dan Tim

## 6.1 Mode melekat pada workspace

Tabel workspace mempunyai tipe:

```text
personal | team
```

Satu akun dapat memiliki beberapa workspace dari kedua tipe.

## 6.2 Workspace Personal

- Satu anggota aktif, yaitu owner.
- Tidak menampilkan invitation, role management, assignment pengguna lain, mention, team workload, dan collaboration notification.
- Tetap mempunyai proyek, task, issue, milestone, board, list, Gantt, kalender, attachment, catatan, pencarian, notifikasi pribadi, dan sesi kerja.
- UI harus lebih sederhana.

## 6.3 Workspace Tim

Mendukung seluruh fitur Personal ditambah:

- Anggota dan invitation
- Role dan permission
- Assignment
- Komentar dan reply
- Mention dan watcher
- Review workflow
- Activity feed
- Audit log
- Notifikasi kolaboratif dan real-time
- Ringkasan beban kerja anggota

## 6.4 Capability

Backend menghitung capability dan membagikannya melalui Inertia shared props.

```ts
export type WorkspaceCapabilities = {
    canInviteMembers: boolean;
    canManageMembers: boolean;
    canManageRoles: boolean;
    canCreateProjects: boolean;
    canUpdateProject: boolean;
    canAssignOthers: boolean;
    canComment: boolean;
    canMentionMembers: boolean;
    canViewActivity: boolean;
    canViewAuditLog: boolean;
};
```

UI memakai capability untuk menampilkan menu. Policy/Gate tetap menjadi pemeriksaan akhir di server.

## 6.5 Konversi workspace

### Personal menjadi Tim

- Hanya owner.
- Data proyek tetap tersedia.
- Owner menjadi Owner workspace Tim.
- Aktifkan invitation dan fitur kolaborasi.
- Rekam audit event.

### Tim menjadi Personal

- Hanya Owner.
- Harus tersisa satu anggota aktif.
- Tidak boleh ada invitation aktif.
- Assignment anggota lain harus diselesaikan.
- Riwayat kolaborasi diarsipkan, bukan langsung dihapus.
- Sediakan alternatif duplikasi proyek ke workspace Personal.

---

# 7. Bahasa dan Lokalisasi

- Default Bahasa Indonesia.
- Semua menu, validasi, email, notifikasi, dialog, empty state, dan error menggunakan Bahasa Indonesia.
- Enum internal tetap dalam bahasa Inggris.
- Timestamp disimpan dalam UTC.
- Tampilan mengikuti locale dan zona waktu pengguna.
- Siapkan struktur i18n untuk bahasa tambahan.

---

# 8. Fitur Inti Wajib

## 8.1 Autentikasi dan Akun

- Registrasi
- Login/logout
- Verifikasi email
- Lupa/reset password
- Ganti password
- Two-factor authentication jika stabil
- Profil, avatar, bahasa, zona waktu
- Daftar dan revoke session
- Penonaktifan akun
- Rate limiting endpoint sensitif

## 8.2 Onboarding

Pilihan setelah registrasi:

1. Gunakan sendiri: buat Personal workspace.
2. Gunakan bersama tim: buat Team workspace dan tawarkan invitation.
3. Lewati: buat Personal workspace default.

## 8.3 Workspace Switcher

- Menampilkan semua workspace dan tipenya
- Menyimpan workspace terakhir
- Mengubah capability, navigasi, notifikasi, dan data saat berpindah
- Tidak mencampur data antar-workspace

## 8.4 Anggota, Invitation, Role, Permission

Khusus Tim:

- Invite, accept, reject, resend, cancel
- Daftar dan status anggota
- Ubah role
- Keluarkan/nonaktifkan anggota
- Transfer ownership
- Cegah hilangnya owner terakhir

Role:

- Owner
- Admin
- Member
- Viewer

Gunakan Policies dan Gates pada setiap read/mutation sensitif.

## 8.5 Proyek

- Nama, kode, deskripsi, tujuan
- Status planning, active, paused, completed, archived
- Start date dan target date
- Project lead dan anggota Tim
- Repository URL
- Warna/ikon
- Create, read, update, archive, restore, delete
- Overview dan progress

## 8.6 Work Item

Gunakan satu model task/issue:

- Type: feature, bug, improvement, research, chore
- Project, milestone, parent/subtask
- Kode tugas
- Judul, deskripsi Markdown, acceptance criteria
- Status: backlog, ready, in_progress, blocked, review, done
- Priority: low, medium, high, critical
- Estimate: xs, s, m, l, xl
- Reporter dan assignee
- Start/due date
- Tag dan dependency
- Blocked reason
- Sort order dan timestamps

Fungsi:

- CRUD
- Quick create dan duplicate
- Subtask
- Assignment
- Watch/follow
- Bulk action terbatas
- Status transition
- Riwayat perubahan
- Conflict detection

## 8.7 Milestone

- Nama, deskripsi, status
- Start/target date
- Owner
- Progress tugas
- Overdue dan blocked summary

## 8.8 Hari Ini dan Tugas Saya

- Tiga fokus utama
- In progress
- Overdue
- Blocked
- Waiting review
- Milestone terdekat
- Sesi aktif
- Notifikasi unread

## 8.9 Board Kanban

- Drag-and-drop
- Sort dalam kolom
- Filter
- Optimistic update dengan rollback
- Real-time pada mode Tim
- Server authorization

## 8.10 List

- Sort, filter, search
- Pagination/cursor pagination
- Bulk selection dan update
- Preferensi kolom dan filter

## 8.11 Gantt

- Bar start/due date
- Milestone
- Group proyek/milestone
- Zoom minggu/bulan
- Dependency
- Circular dependency validation
- Overdue indicator

## 8.12 Kalender

- Tampilan bulan dan minggu
- Start date, due date, milestone
- Filter
- Buat tugas dari tanggal
- Buka/edit item

## 8.13 Komentar dan Kolaborasi

Khusus Tim:

- Komentar proyek/tugas
- Edit/hapus sesuai aturan
- Reply sederhana
- Mention
- Markdown aman
- Attachment
- Notifikasi dan real-time update

## 8.14 Attachment

- Upload/download dengan authorization
- Preview tipe aman
- Metadata di MySQL
- Binary di S3/MinIO
- MIME, extension, size, checksum validation
- Presigned URL bila diperlukan
- Thumbnail processing melalui queue

## 8.15 Notifikasi

Pemicu minimum:

- Assignment
- Mention
- Komentar pada watched task
- Request review
- Due date/overdue
- Blocked
- Invitation
- Role change
- Milestone target

Fungsi:

- Read/unread
- Mark all read
- Deep link
- Preference
- Deduplication
- Reverb real-time
- Email melalui queue

## 8.16 Catatan

- Markdown notes
- Autosave dan conflict handling
- Search
- Attachment
- Link ke resource
- Sanitasi Markdown

## 8.17 Sesi Kerja

- Start/stop pada task
- Satu sesi aktif per user
- Durasi dari server time
- Hasil, kendala, next action
- Riwayat sesi
- Transaction dan lock

## 8.18 Pencarian Global

Mencari resource yang diizinkan:

- Proyek
- Task
- Milestone
- Catatan
- Komentar
- Metadata attachment

Selalu scope berdasarkan workspace dan permission.

## 8.19 Dashboard

- Proyek aktif
- Tugas saya
- Overdue/blocked/review
- Milestone mendatang
- Aktivitas terbaru
- Beban kerja sederhana pada Tim

## 8.20 Activity dan Audit

Activity feed untuk perubahan pekerjaan.

Audit log untuk:

- Role/membership
- Transfer owner
- Konversi workspace
- Penghapusan penting
- Perubahan keamanan

## 8.21 Arsip dan Pemulihan

- Archive/restore
- Soft delete untuk resource penting
- Permanent delete dengan permission dan konfirmasi
- Kebijakan retensi

---

# 9. Real-time, Queue, dan Storage

## Reverb

Gunakan private/presence channel untuk:

- Board changes
- Komentar
- Mention
- Notification badge
- Activity feed

MySQL tetap menjadi sumber kebenaran. Aplikasi harus tetap berfungsi saat WebSocket terputus.

## Redis dan Laravel Queue Worker

Laravel Queue tetap digunakan untuk pekerjaan asynchronous. Worker Redis dijalankan dengan `php artisan queue:work redis`, bukan dengan dashboard atau process manager tambahan. Horizon tidak dipasang dan tidak menjadi dependency proyek.

Queue untuk:

- Email
- Invitation
- Reminder
- Attachment processing
- Thumbnail
- Digest
- Export
- Cleanup

Job harus mempunyai retry, backoff, timeout, idempotency, dan failed-job handling.

Konfigurasi worker production dapat menggunakan queue priority, retry, backoff, timeout, dan failed-job handling berikut:

```bash
php artisan queue:work redis \
  --queue=high,default,low \
  --sleep=3 \
  --tries=3 \
  --timeout=120 \
  --max-time=3600
```

Supervisor atau systemd bertanggung jawab menjaga proses worker tetap hidup dan menjalankan ulang worker ketika berhenti. Job penting harus idempotent. Laravel scheduler tetap digunakan untuk reminder dan maintenance terjadwal.

## S3/MinIO

Gunakan Laravel Filesystem abstraction. Jangan bergantung pada disk lokal application server.

---

# 10. Database dan Multi-tenancy

Gunakan shared database/shared schema dengan `workspace_id` sebagai tenant boundary.

Aturan:

- Setiap resource tenant memiliki hubungan jelas ke workspace.
- Foreign key dan composite index wajib sesuai query.
- Gunakan transaksi untuk operasi lintas tabel.
- Hindari N+1.
- Gunakan pagination.
- Uji kebocoran data antar-workspace.
- Siapkan backup, restore, dan migration strategy.

Tabel minimum:

```text
users
sessions
workspaces
workspace_members
workspace_invitations
projects
project_members
milestones
work_items
work_item_assignees
work_item_dependencies
tags
work_item_tags
comments
comment_mentions
work_item_watchers
attachments
notes
work_sessions
notifications
notification_preferences
activity_events
audit_logs
user_view_preferences
outbox_events
```

Setiap tabel dimiliki oleh satu modul. Modul lain tidak boleh melakukan write langsung ke tabel tersebut.

---

# 11. Octane dan Deployment

- Gunakan Laravel Octane dengan FrankenPHP dan dokumentasikan konfigurasinya.
- Jangan menyimpan request/user state pada singleton atau static mutable state.
- Atur worker count, max request, timeout, reload, dan restart strategy.
- Proses production dipisahkan menjadi:
  - Octane application server
  - Laravel queue workers
  - Laravel scheduler
  - Laravel Reverb
- Gunakan Supervisor atau systemd untuk mengelola proses queue worker, scheduler, dan Reverb.

```text
Nginx / Load Balancer
├── Octane instance 1
├── Octane instance 2
└── Octane instance N

Shared:
├── MySQL
├── Redis
├── Laravel queue workers
├── Laravel scheduler
├── Reverb
└── S3/MinIO
```

Nginx menangani TLS, reverse proxy, WebSocket proxy, static assets, compression, security headers, dan upload limit.

---

# 12. Keamanan

- Authentication dan authorization pada setiap resource
- CSRF protection
- XSS protection dan sanitasi Markdown
- Parameter binding/Eloquent
- Rate limiting
- Secure session/cookie
- Security headers
- Upload validation
- Short-lived signed/presigned URL
- Secret melalui environment/secret manager
- Audit tindakan administratif
- Uji IDOR dan privilege escalation
- Jangan log password, token, cookie, atau secret

---

# 13. UX dan State Management

- Default Bahasa Indonesia
- Buka workspace terakhir dan halaman Hari Ini
- Workspace switcher mudah ditemukan
- Quick-add task
- Navigasi berdasarkan capability
- Responsive desktop/tablet dan mobile dasar
- Loading, empty, success, reconnect, dan error state
- Keyboard navigation
- Dark mode
- Jangan gunakan warna sebagai satu-satunya indikator

Gunakan Inertia props untuk server state dan Svelte local state untuk modal, draft, drag state, selected row, sidebar, dan filter sementara.

---

# 14. Tahapan Implementasi

1. Bootstrap Laravel, Inertia, Svelte, Tailwind, quality tools
2. Bentuk module boundaries, service providers, dependency rules, dan architectural tests
3. MySQL, Redis, Octane dengan FrankenPHP, Laravel queue worker, Reverb, S3/MinIO, Nginx
4. Identity dan autentikasi
5. Workspace Personal/Tim, onboarding, switcher, conversion, capability
6. Membership, invitation, role, permission, audit
7. Project dan milestone
8. Work Item, subtask, assignment, dependency, history
9. Hari Ini, Board, List, filter, bulk action
10. Collaboration, mention, watcher, activity, Reverb
11. Attachment
12. Notification dan scheduler
13. Gantt dan kalender
14. Notes dan work sessions
15. Dashboard, global search, archive, settings
16. Security, accessibility, performance, observability, deployment

Setelah setiap tahap:

- Jalankan Pint
- Jalankan PHPStan/Larastan
- Jalankan backend tests
- Jalankan frontend lint, type-check, dan tests
- Jalankan architectural/module boundary tests
- Jalankan migration dari database kosong
- Jalankan production build
- Smoke test Octane, Laravel queue worker, Reverb, Redis, MySQL, dan S3/MinIO
- Perbaiki kegagalan sebelum lanjut

---

# 15. Acceptance Criteria

- Personal dan Tim berjalan dalam satu aplikasi dan satu model data inti.
- Capability dan Policy mengatur perbedaan fitur.
- Modul memiliki batas yang jelas dan tidak menulis langsung ke data internal modul lain.
- Layer Domain, Application, Infrastructure, dan Presentation digunakan secara pragmatis.
- Controller tipis dan business logic berada di Action/domain rule.
- Autentikasi, workspace, project, task, milestone, Board, List, Gantt, kalender, attachment, notification, notes, dan work session lengkap.
- Fitur kolaborasi Tim lengkap.
- Data antar-workspace terisolasi dan diuji.
- Personal dapat dikonversi menjadi Tim tanpa kehilangan data.
- Reverb, Redis, dan S3/MinIO terintegrasi.
- Queued jobs diproses oleh Laravel queue worker.
- Failed jobs tercatat dan dapat dicoba ulang.
- Retry, backoff, timeout, dan queue priority telah dikonfigurasi.
- Queue worker dapat dijalankan serta dipantau oleh Supervisor atau systemd pada production.
- Email, notification, reminder, dan attachment processing tidak memblokir web request.
- Test mencakup dispatch job, job failure, retry, dan side effect penting.
- Aplikasi mendukung beberapa instance Octane.
- Semua UI default Bahasa Indonesia.
- Migration, lint, static analysis, tests, dan production build lulus.

---

# 16. Deliverables

- Source code backend/frontend
- Database migrations, factories, development seeders
- `.env.example`
- Dokumentasi module boundaries dan ownership tabel
- Dependency diagram antar-modul
- ERD
- Route map
- Permission matrix
- Capability matrix Personal/Tim
- Event, queue, broadcast, dan notification matrix
- Dokumentasi Octane, Reverb, Nginx, S3/MinIO
- Dokumentasi Laravel Queue
- Contoh konfigurasi Supervisor atau systemd
- Dokumentasi failed-job handling dan retry
- Dokumentasi cara menjalankan worker pada development dan production
- Dokumentasi setup, testing, deployment, backup, dan restore
- Architectural tests dan tests jalur bisnis penting

---

# 17. Instruksi Eksekusi Agent

Sebelum implementasi, buat:

1. Context map/modul domain
2. Tanggung jawab setiap modul
3. Daftar tabel yang dimiliki setiap modul
4. Dependency rules antar-modul
5. Public Action/Contract/Event setiap modul
6. Struktur layer setiap modul
7. ERD
8. Route map
9. Permission dan capability matrix
10. Event/queue/broadcast/notification matrix
11. Index database utama
12. Deployment process diagram
13. Milestone implementasi

Setelah itu langsung kerjakan tahap pertama tanpa meminta konfirmasi.

Gunakan **pragmatic modular monolith**, bukan abstraksi berlebihan. Tambahkan interface, repository, mapper, atau factory hanya ketika memberikan manfaat nyata. Pertahankan satu deployment dan hindari microservices sampai terdapat kebutuhan operasional yang terbukti.
