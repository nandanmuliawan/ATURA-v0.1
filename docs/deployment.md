# ATURA — Runtime & Deployment

## Ringkasan lingkungan

| Aspek | Development (Windows lokal) | Production |
| --- | --- | --- |
| Server aplikasi | `php artisan serve` + OPcache CLI aktif | Laravel Octane + FrankenPHP |
| Database | MySQL lokal 127.0.0.1:3306 | MySQL terpisah / managed |
| Cache, session, queue, rate limit, lock | Redis lokal (`predis`) | Redis |
| Queue worker | `php artisan queue:work redis` | `queue:work redis` via Supervisor/systemd |
| Scheduler | `php artisan schedule:work` | cron `schedule:run` per menit |
| Broadcasting | Reverb `http://localhost:8080` | Reverb di belakang Nginx (`wss://`) |
| Attachment storage | disk `local` sampai MinIO disiapkan | S3/MinIO melalui Filesystem |

> **Catatan:** Octane tidak dijalankan pada development Windows (tanpa WSL sesuai
> keputusan proyek). Konfigurasi berikut didokumentasikan untuk production.

---

## OPcache untuk development Windows lokal

Aktifkan di `php.ini` yang dipakai CLI/web server lokal agar performa cepat:

```ini
opcache.enable=1
opcache.enable_cli=1        ; artisan serve memakai CLI SAPI
opcache.validate_timestamps=1 ; tetap cek perubahan file saat dev
opcache.revalidate_freq=0   ; deteksi perubahan langsung
opcache.memory_consumption=256
opcache.max_accelerated_files=20000
```

Verifikasi:

```bash
php -i | findstr opcache.enable
```

Pada production dengan Octane + FrankenPHP, `validate_timestamps` harus `0`
(kode tidak berubah saat runtime) dan reload dilakukan lewat
`php artisan octane:reload` setiap deploy.

---

## Production: Octane + FrankenPHP

### Instalasi

```bash
composer require laravel/octane
php artisan octane:install --server=frankenphp
```

### Menjalankan

```bash
php artisan octane:start \
  --host=127.0.0.1 --port=8000 \
  --workers=4 --max-requests=500
```

Aturan penting (PRD §11):

- Jangan menyimpan request/user state pada singleton atau static mutable state.
- Setelah deploy: `php artisan octane:reload` (tanpa putus koneksi) atau
  `octane:restart`.
- Proses dikelola Supervisor/systemd, bukan manual.

### Unit systemd — Octane

```ini
# /etc/systemd/system/atura-octane.service
[Unit]
Description=ATURA Octane (FrankenPHP)
After=network.target mysql.service redis.service

[Service]
User=atura
WorkingDirectory=/var/www/atura
ExecStart=/usr/bin/php artisan octane:start --host=127.0.0.1 --port=8000 --workers=4 --max-requests=500
Restart=always
RestartSec=3

[Install]
WantedBy=multi-user.target
```

---

## Queue worker (Redis)

Development:

```bash
php artisan queue:work redis --queue=high,default,low --sleep=3 --tries=3 --timeout=120 --max-time=3600
```

Production (Supervisor):

```ini
# /etc/supervisor/conf.d/atura-worker.conf
[program:atura-worker]
command=php /var/www/atura/artisan queue:work redis --queue=high,default,low --sleep=3 --tries=3 --timeout=120 --max-time=3600
numprocs=2
autostart=true
autorestart=true
stopwaitsecs=3600
user=atura
stdout_logfile=/var/log/atura-worker.log
```

Setelah deploy jalankan `php artisan queue:restart` agar worker memuat kode baru.
Failed jobs dipantau lewat tabel `failed_jobs`; retry:
`php artisan queue:retry all`.

### Unit systemd — scheduler

```ini
# /etc/systemd/system/atura-scheduler.service
[Service]
ExecStart=/usr/bin/php /var/www/atura/artisan schedule:work
Restart=always
User=atura
```

Alternatif cron: `* * * * * php /var/www/atura/artisan schedule:run >> /dev/null 2>&1`

---

## Reverb (WebSocket)

Development:

```bash
php artisan reverb:start --port=8080
```

Production menjalankan Reverb sebagai service lalu Nginx mem-proxynya:

```nginx
location /app/atura-local-key {
    proxy_pass http://127.0.0.1:8080;
    proxy_http_version 1.1;
    proxy_set_header Upgrade $http_upgrade;
    proxy_set_header Connection "upgrade";
    proxy_set_header Host $host;
    proxy_read_timeout 86400;
}
```

---

## Nginx (reverse proxy + TLS)

- TLS termination + redirect HTTP→HTTPS.
- Static asset dari `public/build` dengan cache header agresif (`immutable`).
- Upload limit: `client_max_body_size 20m;` (sesuaikan policy attachment).
- Security headers: `X-Frame-Options DENY`, `X-Content-Type-Options nosniff`,
  `Referrer-Policy strict-origin-when-cross-origin`, HSTS.
- Gzip/brotli untuk teks; WebSocket proxy seperti contoh di atas.
- Upstream ke instance Octane (bisa beberapa port untuk multi-instance).

---

## S3/MinIO

- Metadata attachment di MySQL, binary di bucket `atura` (MinIO endpoint
  `http://127.0.0.1:9000` pada staging).
- Gunakan Laravel Filesystem abstraction; jangan menyimpan binary di disk
  application server.
- Presigned URL berumur pendek untuk download langsung.

---

## Backup & restore

```bash
# Backup
mysqldump --single-transaction atura_db | gzip > backup-$(date +%F).sql.gz

# Restore
gunzip < backup-2026-08-24.sql.gz | mysql -u admin_atura -p atura_db
```

MinIO/S3 backup memakai versioning bucket + lifecycle rule. Uji restore secara
berkala.
