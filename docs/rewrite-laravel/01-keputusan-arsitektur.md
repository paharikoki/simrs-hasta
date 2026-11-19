# 01 — Keputusan Arsitektur

## 1. Stack terkunci

| Area | Keputusan |
|---|---|
| Backend | Laravel 11, PHP 8.2 |
| Database | PostgreSQL 16 |
| Interoperabilitas | FHIR R4 payload pada JSONB |
| Frontend | Blade + Vuexy Bootstrap 5 prebuilt |
| Auth | `laravel/ui` Bootstrap + `spatie/laravel-permission` |
| Assets | `public/vuexy/`, copy via FTP/rsync; tanpa npm di server |
| Queue | Laravel Queue, database driver |
| Scheduler | Laravel Scheduler, satu crontab |
| Realtime | Laravel Reverb + Echo |
| Storage | disk lokal; Orthanc terpisah untuk radiologi |
| Audit | append-only; role aplikasi tanpa grant UPDATE/DELETE |
| Deploy | Nginx + PHP-FPM |

## 2. Opsi bentuk aplikasi

### Opsi A — Satu aplikasi modular + manifest edisi (disarankan)

Semua domain tinggal dalam satu repository dan satu deployment. `config/edition.php` menentukan modul aktif berdasarkan lisensi/konfigurasi fasilitas. Route, menu, permission, scheduler, dan integrasi membaca manifest yang sama.

Kelebihan: perbaikan keamanan tunggal, tidak ada drift antar edisi, promosi Klinik ke RS cukup aktivasi modul dan migrasi additive. Kekurangan: disiplin boundary wajib kuat.

### Opsi B — Monorepo empat aplikasi

`apps/klinik-mandiri`, `apps/puskesmas`, `apps/klinik-ranap`, `apps/rumah-sakit` memakai package domain bersama.

Kelebihan: artifact deployment kecil dan isolasi tinggi. Kekurangan: Composer path repository, release matrix, serta sinkronisasi konfigurasi lebih rumit.

### Opsi C — Empat fork

Ditolak. Duplikasi bug, patch keamanan terlambat, migrasi schema bercabang, biaya maintenance meningkat.

**Keputusan:** Opsi A. Pisahkan kelas secara logis melalui manifest dan folder konfigurasi, bukan duplikasi controller/model.

## 3. Gaya arsitektur

Modular monolith. HTTP, queue, scheduler, dan WebSocket berada dalam Laravel yang sama. Setiap domain memiliki controller, request, model, policy, action/service, job, event, listener, dan view sendiri.

Aliran write:

```text
HTTP Request
  → Middleware + Policy
  → FormRequest
  → Action/Service
  → DB transaction
  → Domain event / Outbox row
  → Queue Job
  → BPJS / SatuSehat / Reverb / Audit projection
```

Aturan transaksi:

- Satu action bisnis memiliki satu transaction boundary.
- Event eksternal baru dikirim setelah commit.
- Job wajib idempoten dan dapat diulang.
- Uang dan stok memakai `numeric`, tidak pernah float.
- Controller hanya orkestrasi HTTP.

## 4. Boundary domain

| Domain | Tanggung jawab |
|---|---|
| Foundation | tenant/fasilitas, user, role, permission, menu, setting |
| MasterData | wilayah, tenaga kesehatan, poli, ruang, tarif, ICD, referensi |
| Patient | MPI pasien, identitas, penjamin, kontak, consent |
| AppointmentQueue | reservasi, jadwal, antrean, loket, display |
| Registration | episode/kunjungan, registrasi rajal/IGD/ranap, rujukan |
| Clinical | asesmen, diagnosis, tindakan, CPPT, TTV, edukasi, resume |
| Inpatient | admission, bed, mutasi, discharge, EWS, handover |
| Diagnostics | order/hasil lab, PA, radiologi, expertise |
| Pharmacy | resep, dispensing, depo, batch, stok, procurement, retur |
| Billing | charge, invoice, pembayaran, deposit, hutang, laporan kas |
| Claims | SEP, VClaim, Antrean BPJS, INA-CBG/e-Klaim |
| Interoperability | FHIR mapping, SatuSehat, terminology, delivery log |
| Workforce | pegawai dan kredensial profesi |
| Reporting | laporan operasional, RL, dashboard, ekspor |
| Audit | immutable audit event, akses rekam medis, integrasi log |

Boundary berkomunikasi lewat public Action, event, atau read model. Domain lain tidak menulis tabel yang bukan miliknya.

## 5. FHIR

FHIR dipakai pada boundary interoperabilitas. Core transaksi tetap relasional karena pencarian pasien, ketersediaan bed, saldo stok, billing, dan antrean butuh constraint dan query kuat.

Simpan JSONB untuk:

- snapshot resource yang dikirim/diterima;
- payload staging sebelum kirim;
- respons SatuSehat dan reference ID;
- resource extension yang belum memiliki kolom core;
- audit hash payload.

Jangan jadikan satu tabel `resources(jsonb)` sebagai satu-satunya source of truth untuk semua transaksi.

## 6. Frontend tanpa npm

Blade menjadi renderer utama. Vuexy hanya aset vendor statis di `public/vuexy/`.

Opsi interaktivitas:

1. **Blade + vanilla JS/jQuery bawaan Vuexy** — disarankan untuk mayoritas layar.
2. **Bundle JavaScript prebuilt** — build di workstation/CI, commit artifact ke `public/build/`; server tetap tanpa npm.
3. **Vue runtime langsung di browser** — hanya untuk widget kecil; jangan membangun SPA besar tanpa pipeline.

Laravel Echo memerlukan client JS. Simpan bundle Echo prebuilt dan versi-terkunci di aset aplikasi.

## 7. Package minimum

Wajib: `laravel/ui`, `spatie/laravel-permission`, `laravel/reverb`. Tambahkan package PDF/barcode hanya saat modul membutuhkannya. Jangan menambah repository/service abstraction untuk satu implementasi tanpa kebutuhan tes atau boundary nyata.

## 8. Non-goals awal

- Microservices.
- Multi-region deployment.
- Redis sebelum database queue terbukti menjadi bottleneck.
- SPA penuh.
- Menyalin struktur 47 fat controller legacy.
- Menyalin empat schema MySQL menjadi empat database PostgreSQL tanpa alasan domain.
