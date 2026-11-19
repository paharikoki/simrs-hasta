# 04 — Data, FHIR JSONB, dan Audit

## 1. Satu database PostgreSQL

Satu database `simkes`. Pisah logis via schema PG, bukan 4 database:

```text
core        pasien, encounter, billing inti
master      referensi: poli, tarif, ICD, wilayah
pharmacy    resep, stok, depo
queueing    jadwal, antrean, reservasi
interop     fhir payload, outbox, sync state
reporting   materialized view, agregat
audit       event immutable
```

Legacy 4 schema MySQL (`esirs_rshasta*`) digabung ke sini. Migrasi pakai additive + backfill, bukan dump mentah.

## 2. Aturan kolom

- PK: `bigint generated always as identity` untuk transaksi; `uuid` untuk resource antar-sistem (pasien external id, encounter uid).
- Uang: `numeric(19,4)`. Tak pernah float/double.
- Waktu: `timestamptz`. Simpan UTC, render Asia/Jakarta di Blade.
- Status: `text + check constraint`, bukan enum PG (agar upgrade edisi additive). Contoh: `encounter.status in ('planned','arrived','in_progress','finished','cancelled')`.
- Soft delete hanya untuk data operasional (`deleted_at`). Data klinis/finansial: batal via status baru, bukan delete.
- Semua tabel transaksi: `id, uid uuid, created_by, updated_by, created_at, updated_at`.

## 3. Core relasional dulu, JSONB untuk interop

Core tetap relasional: pasien, encounter, diagnosis, tindakan, resep, charge, invoice.

JSONB hanya untuk:

```text
interop.fhir_messages      payload kirim/terima + hash
interop.fhir_sync_states   reference id SatuSehat per resource
interop.fhir_snapshots     snapshot resource terakhir yang dikirim
```

Contoh:

```php
Schema::create('interop.fhir_messages', function (Blueprint $t) {
    $t->id();
    $t->uuid('uid')->unique();
    $t->text('resource_type'); // Patient, Encounter, Observation
    $t->uuid('local_ref');     // uid lokal
    $t->jsonb('payload');
    $t->jsonb('response')->nullable();
    $t->text('status')->default('pending'); // pending,sent,acked,failed
    $t->text('hash');
    $t->foreignId('created_by')->nullable();
    $t->foreignId('updated_by')->nullable();
    $t->timestampTz('created_at')->useCurrent();
    $t->timestampTz('updated_at')->useCurrent();
});
```

Index:

```sql
CREATE INDEX ON interop.fhir_messages USING GIN (payload jsonb_path_ops);
CREATE INDEX ON interop.fhir_messages (resource_type, status);
```

Jangan satu tabel `resources(jsonb)` sebagai source of truth billing/stok/bed.

## 4. Outbox + job idempoten

Write bisnis dan event eksternal dalam satu transaksi:

```php
// Di dalam transaction boundary RegisterOutpatient::run():
$encounter = Encounter::create($data);
Outbox::record('encounter.created', $encounter->uid);
// worker membaca outbox setelah commit, lalu kirim BPJS/SatuSehat/Reverb
```

Job key: `uid + tujuan`. `onConflict do nothing` di tabel idempotency. Retry dengan backoff, dead-letter ke `interop.delivery_logs`.

## 5. Audit append-only

Tabel:

```text
audit.events(id, uid, occurred_at, actor_id, action, entity, entity_uid, diff jsonb, ip, hash_prev, hash_self)
```

Aturan keras:

- Role DB aplikasi: hanya `INSERT, SELECT` pada `audit.*`. Tanpa `UPDATE/DELETE` grant.
- Enforce di PG: `REVOKE UPDATE, DELETE, TRUNCATE ON ALL TABLES IN SCHEMA audit FROM simkes_app;` + default privileges + trigger `BEFORE UPDATE OR DELETE ... RAISE EXCEPTION`.
- Hash chain: `hash_self = sha256(hash_prev || payload)`. Verifikasi berkala via scheduler.
- Akses RM dicatat: siapa buka `patient.show`, `medical-record.show`.
- Retensi: partisi bulanan, arsip ke storage lokal read-only.

`ponytail:` mulai tanpa WORM storage; naik ke WORM/object-lock saat RS butuh compliance lebih.

## 6. Kredensial dan secret

Legacy `base64(pwd)` dan `AES-128-CTR` custom dibuang. Target:

- Password user: `Hash::make` (bcrypt).
- Secret BPJS/SatuSehat: `.env` + `config/integrations.php`, tak pernah di DB plain. Bila wajib simpan di DB, pakai `Crypt` Laravel (AES-256-GCM).
- Kunci hash audit terpisah dari kredensial aplikasi.

## 7. Seed dan referensi

Seeder urutan: facility → roles/permissions → menu → master wilayah → poli/ruang/bed → tarif → ICD-10/9 → user demo. Seed referensi versioned (`icd_2024_v1`) agar klaim konsisten.
