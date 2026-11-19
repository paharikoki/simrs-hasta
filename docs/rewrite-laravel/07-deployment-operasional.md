# 07 — Deployment dan Operasional

## 1. Topologi minimum

```text
Internet/LAN
  → Nginx :443
    → PHP-FPM (Laravel HTTP)
    → Reverb :8080 (proxy /app, /apps)
Laravel
  → PostgreSQL 16
  → local private storage
  → Orthanc (server terpisah)
  → BPJS / SatuSehat
Supervisor/systemd
  → queue:work
  → reverb:start
Cron
  → schedule:run tiap menit
```

Satu host cukup untuk Klinik. RS sebaiknya pisah PostgreSQL, aplikasi, Orthanc, backup target.

## 2. Release tanpa npm server

Artifact deploy:

```text
app/, bootstrap/, config/, database/, public/, resources/, routes/, vendor/
public/vuexy/       vendor asset prebuilt
public/build/       custom + Echo bundle prebuilt
composer.lock
```

Urutan release:

1. Backup DB + checksum artifact saat ini.
2. Upload release folder baru via rsync/FTP; jangan overwrite release aktif parsial.
3. Symlink `.env`, `storage`, `public/vuexy` bila shared.
4. `php artisan migrate --force` (additive).
5. `config:cache`, `route:cache`, `view:cache`.
6. Switch symlink Nginx ke release baru.
7. Reload PHP-FPM; restart queue dan Reverb.
8. Smoke test login, DB, queue, WebSocket, storage, integration health.

Rollback: symlink ke release lama. Migrasi destructive tidak boleh satu release dengan cutover; rollback schema hanya setelah data diamankan.

## 3. Nginx minimum

```nginx
server {
    listen 443 ssl http2;
    server_name simkes.example.local;
    root /var/www/simkes/current/public;
    index index.php;

    location / { try_files $uri $uri/ /index.php?$query_string; }

    location ~ \.php$ {
        include fastcgi_params;
        fastcgi_param SCRIPT_FILENAME $document_root$fastcgi_script_name;
        fastcgi_pass unix:/run/php/php8.2-fpm.sock;
    }

    location ~ ^/apps? {
        proxy_http_version 1.1;
        proxy_set_header Upgrade $http_upgrade;
        proxy_set_header Connection "Upgrade";
        proxy_set_header Host $host;
        proxy_pass http://127.0.0.1:8080;
    }

    location ~ /\.(?!well-known) { deny all; }
}
```

Tambahkan TLS internal/public valid, security header, limit upload sesuai dokumen klinis.

## 4. Service proses

Queue:

```ini
command=php /var/www/simkes/current/artisan queue:work database --sleep=3 --tries=3 --backoff=30 --timeout=120
stopwaitsecs=180
```

Reverb:

```ini
command=php /var/www/simkes/current/artisan reverb:start --host=127.0.0.1 --port=8080
```

Setelah deploy: `php artisan queue:restart`; supervisor menghidupkan worker baru.

Scheduler — satu crontab:

```cron
* * * * * cd /var/www/simkes/current && php artisan schedule:run >> /dev/null 2>&1
```

## 5. PostgreSQL role

Minimal role:

```text
simkes_owner     migrasi/DDL, tidak dipakai HTTP
simkes_app       CRUD domain, audit hanya INSERT+SELECT
simkes_report    SELECT reporting/read model
simkes_backup    read untuk backup
```

Enforce:

```sql
REVOKE UPDATE, DELETE, TRUNCATE ON ALL TABLES IN SCHEMA audit FROM simkes_app;
GRANT SELECT, INSERT ON ALL TABLES IN SCHEMA audit TO simkes_app;
ALTER DEFAULT PRIVILEGES FOR ROLE simkes_owner IN SCHEMA audit
    REVOKE UPDATE, DELETE, TRUNCATE ON TABLES FROM simkes_app;
ALTER DEFAULT PRIVILEGES FOR ROLE simkes_owner IN SCHEMA audit
    GRANT SELECT, INSERT ON TABLES TO simkes_app;
```

Batasi `search_path`; koneksi TLS bila beda host.

## 6. Storage dan Orthanc

- `storage/app/private`: owner user PHP, mode 0750; Nginx tak serve langsung.
- Download melalui policy controller.
- Backup file klinis incremental + checksum.
- Orthanc terpisah: Laravel simpan study/series/instance UID dan accession number; URL viewer dibuat server-side dengan auth. Jangan copy DICOM ke `public/`.

## 7. Backup dan restore

- PostgreSQL: daily full + WAL/continuous archive untuk RS; Klinik minimal daily dump encrypted.
- Storage lokal: daily incremental, off-host copy.
- `.env`/secret: backup terenkripsi terpisah.
- Orthanc: backup PostgreSQL/index + DICOM storage sesuai dokumentasi Orthanc.
- Retensi contoh: 7 harian, 4 mingguan, 12 bulanan; sesuaikan regulasi fasilitas.
- Restore drill wajib per kuartal; backup yang belum pernah direstore belum terbukti.

## 8. Monitoring minimum

Endpoint internal `/up`: app, PG, storage writable. Dashboard/admin: failed jobs, queue age, scheduler heartbeat, outbox pending, BPJS/SatuSehat error rate, disk usage, audit-chain failure. Alert jika queue tertua >5 menit, disk >80%, backup stale >26 jam, scheduler stale >3 menit.

`ponytail:` mulai log file + health check; tambah Prometheus/Sentry hanya saat ada tim operasional yang menindak alert.

## 9. Production checklist

- `APP_ENV=production`, `APP_DEBUG=false`, HTTPS paksa.
- Config/route/view cached.
- Permission storage benar; directory listing mati.
- DB role app bukan owner/superuser.
- Audit UPDATE/DELETE test gagal sesuai harapan.
- Worker, scheduler, Reverb auto-start setelah reboot.
- Restore dan rollback release diuji.
