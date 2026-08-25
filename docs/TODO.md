# ATURA — TODO Implementasi

Tracker progres implementasi sesuai `PRD_PROJECT_MANAGEMENT_LARAVEL_SVELTE_MODULAR_LAYERED.md`.
Update dokumen ini setiap task selesai. Tandai: `[ ]` belum, `[x]` selesai, `[~]` berjalan.

**Keputusan lingkungan (disetujui pemilik):**

- MySQL & Redis lokal Windows, tanpa Docker.
- Tanpa WSL; development pakai `artisan serve` + OPcache. Octane/FrankenPHP hanya didokumentasikan untuk production.
- Redis client: `predis` (bukan phpredis).
- Testing backend: PHPUnit.
- Bahasa UI default: Indonesia.

---

## Fase 1 — Bootstrap & Fondasi

### Backend
- [x] Skeleton modul `app/Modules/{Identity,Workspace,Project,WorkItem,Planning,Collaboration,Attachment,Notification,Activity,Shared}`
- [x] Layer per modul: Domain / Application / Infrastructure / Presentation
- [x] Module service provider terdaftar di `bootstrap/providers.php`
- [x] Package: `inertiajs/inertia-laravel`, `laravel/reverb`, `predis/predis`, `laravel/sanctum`, `league/flysystem-aws-s3-v3`
- [x] Dev package: `phpstan/phpstan` + `nunomaduro/larastan`
- [x] Konfigurasi `.env.example`: mysql, redis/predis, queue redis, session/cache redis, broadcast reverb, disk s3/minio
- [x] Architectural test: dependency rule antar-layer & antar-modul (`tests/Architecture/ModuleDependencyTest.php`)

### Frontend
- [x] Inertia.js + Svelte 5 + TypeScript strict + Tailwind CSS 4 + Vite
- [x] Struktur `resources/js/{core,modules,components/ui,layouts,pages}` + `app.ts` + `app.blade.php`
- [x] Design system token dari `docs/atura_workspace/DESIGN.md` (warna, Geist, spacing 4px, radius 0, border 2px)
- [x] Komponen UI dasar: Button, Input, Textarea, Badge, Card, Avatar, Checkbox
- [x] Layout dasar: AuthLayout, AppLayout (placeholder), GuestLayout
- [x] Halaman placeholder: Home (redirect target), Login (stub), Dashboard stub

### Quality Tools
- [x] Pint (sudah ada di skeleton)
- [x] Larastan/PHPStan (`phpstan.neon`)
- [x] ESLint flat config (svelte + typescript) + Prettier
- [x] Vitest (`vitest.config.ts`) + contoh unit test
- [x] Script npm: `lint`, `format`, `check`, `test`

### Quality Gate Fase 1
- [x] `vendor/bin/pint --test` lulus
- [x] `vendor/bin/phpstan analyse` lulus
- [x] `php artisan test` lulus
- [x] `php artisan migrate:fresh` dari MySQL kosong lulus
- [x] `npm run build` produksi lulus
- [x] Smoke test: serve lokal OK (HTTP 200), Redis cache OK
- [x] Dokumentasi runtime/deployment: `docs/deployment.md` (Octane, OPcache lokal aktif via php.ini FlyEnv, Supervisor/systemd, Nginx, Reverb)

---

## Fase 2 — Identity & Autentikasi

- [x] Migrasi & model User di modul Identity (profil, avatar, bahasa `locale`, zona waktu, `deactivated_at`)
- [x] Registrasi, login/logout, rate limiting endpoint sensitif (5/menit login, 6/menit register & reset)
- [x] Verifikasi email (signed URL) + kirim ulang — **terkirim nyata via Brevo HTTP API** (`BrevoTransport`, `MAIL_MAILER=brevo`, key di `BREVO_KEY`)
- [x] Lupa/reset password + ganti password (notifikasi Bahasa Indonesia via Brevo)
- [x] Daftar & revoke session aktif (`identity_auth_sessions` + middleware `auth.session`), penonaktifkan akun
- [x] Halaman mockup: `masuk_ke_atura` (Auth/Login), `pengaturan_profil` (Profile/Edit: profil, avatar, sandi, sesi aktif, nonaktif akun)
- [x] Halaman tambahan: Register, ForgotPassword, ResetPassword, VerifyEmail
- [x] Tests backend: 30 test lulus (registrasi, verifikasi, login/rate-limit/deactivated, reset password, ganti sandi, profil/avatar, revoke sesi)
- [x] CA bundle SSL Windows dikonfigurasi (`curl.cainfo`/`openssl.cafile` → cacert.pem FlyEnv) agar Brevo API terjangkau

### Catatan Fase 2
- Model User pindah ke `App\Modules\Identity\Domain\Models\User` (+`AuthSession`); factory binding via `$model`.
- Sesi login dicatat sebagai baris `identity_auth_sessions` (hash SHA-256 dari secret di session) sehingga daftar/revoke perangkat bekerja meski driver session Redis.
- Akun dinonaktifkan diblokir saat login dan lewat `Gate::before`.
- Quality gate Fase 2 lulus: Pint ✓, PHPStan ✓, PHPUnit 30/30 ✓, ESLint ✓, svelte-check ✓, Vitest ✓, build ✓, migrate:fresh MySQL ✓.

## Fase 3 — Workspace

- [x] Migrasi: workspaces, workspace_members, workspace_invitations, audit_logs
- [x] Enum tipe workspace (personal/team) + role (Owner/Admin/Member/Viewer) + status undangan
- [x] Onboarding pilihan workspace (`onboarding_pilih_workspace_atura`) + opsi lewati (personal default)
- [x] Workspace switcher di sidebar + simpan workspace terakhir (`last_selected_at` + session)
- [x] Capability dihitung backend (`GetWorkspaceCapabilities`) → Inertia shared props `workspace.capabilities`
- [x] Policies (`WorkspacePolicy`: view/update/convert/manageMembers/transferOwnership/updateMember/removeMember) + middleware `workspace`
- [x] Invitation invite/accept/reject/resend/cancel + email undangan via Brevo (signed URL, 7 hari, guest diarahkan login dulu)
- [x] Ubah role, keluarkan anggota (guard: owner tak bisa diubah/dikeluarkan), transfer ownership (owner lama jadi Admin)
- [x] Konversi Personal ↔ Tim (guard Tim→Personal: 1 anggota, tanpa undangan pending) + audit event
- [x] Audit log modul Activity (`RecordAuditLog`) untuk semua aksi administratif workspace
- [x] Halaman: Onboarding/ChooseWorkspace, Settings/Members (`undangan_anggota_atura`), Settings/Workspace, Invitations/Show
- [x] Tests: 29 test baru (creation+audit, invitation flow lengkap, member mgmt + last-owner guard, konversi, isolasi antar-workspace/IDOR, capabilities per role)

### Catatan Fase 3
- `parseModelCastsMethod: true` di phpstan.neon agar Larastan mengenali enum cast pada `casts()`.
- Relasi Eloquent memakai generics PHPDoc (`HasMany<X, $this>`) untuk static analysis.
- Workspace terakhir disimpan di `workspace_members.last_selected_at` (tanpa menulis tabel users — batas modul terjaga).
- Quality gate Fase 3 lulus: Pint ✓, PHPStan ✓, PHPUnit 59/59 ✓, ESLint ✓, svelte-check ✓, Vitest ✓, build ✓, migrate:fresh MySQL ✓.

## Fase 4 — Project & Work Item

- [ ] Migrasi: projects, project_members, milestones
- [ ] CRUD proyek + arsip/restore (`tambah_proyek_baru_atura`, `proyek_atura`)
- [ ] Status proyek: planning/active/paused/completed/archived
- [ ] Milestone: CRUD, progress, overdue summary
- [ ] Migrasi WorkItem: work_items, assignees, dependencies, tags, work_item_tags
- [ ] Kode tugas ATU-xxx per proyek, sort order
- [ ] CRUD work item + quick create + duplicate + subtask (`revisi_tambah_tugas_atura`)
- [ ] Status transition rules, blocked reason
- [ ] Assignment, watch/follow, riwayat perubahan
- [ ] Bulk action terbatas, conflict detection

## Fase 5 — Views Inti

- [ ] Hari Ini (`hari_ini_atura`): fokus harian, overdue, blocked, review, milestone terdekat, sesi aktif
- [ ] Tugas Saya (`tugas_saya_atura`)
- [ ] Board Kanban (`board_kanban_atura`): drag-drop, optimistic update + rollback, filter, real-time Tim
- [ ] List view: sort/filter/search, pagination, bulk selection
- [ ] Gantt: bar tanggal, milestone, zoom minggu/bulan, dependency + validasi sirkular
- [ ] Kalender (`kalender_atura`): bulan/minggu, buat tugas dari tanggal
- [ ] Empty/loading/error state semua halaman

## Fase 6 — Kolaborasi, Real-time & Pendukung

- [ ] Komentar + reply + mention + Markdown aman (modul Collaboration)
- [ ] Watcher & notifikasi kolaboratif
- [ ] Reverb private/presence channel: board, komentar, notifikasi, activity feed
- [ ] Notification in-app + email via queue + preference + deduplication
- [ ] Scheduler: reminder due date/overdue/milestone
- [ ] Attachment: upload/download/preview S3-MinIO, checksum, thumbnail via queue
- [ ] Notes markdown autosave + search
- [ ] Work sessions: start/stop, satu sesi aktif per user, lock
- [ ] Dashboard ringkas + global search scope workspace
- [ ] Arsip/pemulihan + soft delete + retensi
- [ ] Keamanan: sanitasi markdown, IDOR tests, security headers
- [ ] Dokumentasi deliverables PRD §16 (ERD, route map, matrix, deployment Octane/Nginx/Supervisor)

---

## Quality Gate Setiap Fase (wajib sebelum lanjut)

```bash
vendor/bin/pint --test
vendor/bin/phpstan analyse
php artisan test
npm run lint && npm run check && npm run test
php artisan migrate:fresh --seed   # dari database kosong
npm run build
```

Smoke test manual: serve aplikasi, alur utama fase terkait.
