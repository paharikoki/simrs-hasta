# 05 — Roadmap Rewrite dan Cutover

## 1. Strategi

Pakai strangler migration. Legacy CI4 tetap melayani modul yang belum dipindah. Laravel mengambil alih satu vertical slice lengkap; jangan rewrite berdasarkan urutan controller.

Definition parity: alur bisnis, hasil DB, cetak, permission, audit, integrasi, dan laporan harian setara atau lebih benar.

## 2. Phase 0 — Bekukan fakta legacy

- Snapshot schema, tabel, view, procedure, trigger, index.
- Petakan 47 file controller/52 file model hasil scan; katalog port: 43 controller (41 modul + 2 base class) ke inventaris dokumen 08.
- Rekam golden flow per unit: pasien baru, rajal, resep, bayar, SEP, ranap, discharge.
- Tetapkan owner klinis/operasional untuk sign-off.
- Bekukan fitur baru legacy; hanya bug/security fix.

Output: acceptance checklist dan dataset anonim untuk migrasi uji.

## 3. Phase 1 — Foundation

- Laravel 11 + PHP 8.2 + PG16.
- Auth `laravel/ui`, password bcrypt, forced password reset pengguna legacy.
- Spatie role/permission; mapping `level_x_menu` ke permission domain.
- Facility, location, user, menu, setting, capability manifest.
- Vuexy layout, route eksplisit, audit append-only.
- Queue DB, scheduler, Reverb, health endpoint.

Gate: login, RBAC, edition capability, audit, queue worker, scheduler lolos smoke test.

## 4. Phase 2 — Pasien + master

- Master wilayah, tenaga kesehatan, poli, penjamin, ICD, tarif.
- MPI pasien: NIK, MRN, demografi, kontak, penjamin, consent.
- Dedup/merge pasien dengan approval + audit.
- Import pasien legacy berulang sampai hasil deterministik.

Gate: count, checksum, referential integrity, duplicate report, sampling user.

## 5. Phase 3 — Vertical slice MVP

Implementasi urut:

```text
pasien → reservasi/antrean → registrasi rajal → SOAP/TTV
→ diagnosis/tindakan → resep → charge/invoice → pembayaran
→ cetak → audit
```

Ini MVP `klinik_mandiri`. Jangan mulai ranap, OK, atau casemix sebelum slice ini dipakai nyata.

## 6. Phase 4 — Integrasi dasar

- SatuSehat Patient, Practitioner, Organization, Encounter, Condition, Observation, MedicationRequest.
- BPJS peserta, rujukan, SEP, antrean bila edisi butuh.
- Outbox, retry, reconciliation dashboard.
- Reverb untuk antrean dan notifikasi saja; transaksi tetap HTTP + DB.

Gate: sandbox/provider test, idempotency, replay, outage recovery.

## 7. Phase 5 — Puskesmas

Discovery regulasi dulu. Tambah `CommunityHealth`: KIA/KB, imunisasi, gizi, TB/HIV, surveilans, wilayah/keluarga, P-Care/pelaporan jika wajib.

Gate: sign-off tenaga program; bukan sekadar menyalin workflow RS.

## 8. Phase 6 — Klinik rawat inap

Urutan:

1. IGD + triase.
2. Admission, ruang/bed, mutasi.
3. CPPT, EWS, handover.
4. Farmasi multi-depo + deposit.
5. Discharge, resume, kontrol.
6. Lab/radiologi/operasi opsional.

Gate: occupancy konsisten, satu pasien tak menempati dua bed aktif, discharge menutup charge.

## 9. Phase 7 — Rumah sakit

- Diagnostik lengkap + Orthanc reference.
- OK, gizi, PPI, MPP.
- Procurement farmasi, HRD.
- Casemix INA-CBG/e-Klaim.
- RL, sensus, laporan manajemen.

Prioritas berdasarkan risiko pelayanan, bukan ukuran menu.

## 10. Migrasi data

Pipeline repeatable:

```text
extract MySQL read-only
→ stage PG
→ normalize/clean
→ map legacy_id ke uuid/id baru
→ validate count/hash/FK
→ load core
→ reconcile
```

Simpan `migration.legacy_keys(source_schema, source_table, source_id, target_table, target_uid)`. Script aman diulang. File klinis dicopy terpisah + checksum SHA-256.

## 11. Cutover tiap modul

1. Rehearsal pada snapshot produksi.
2. User acceptance + parity report.
3. Jadwalkan write freeze modul legacy.
4. Delta migration.
5. Switch Nginx route/menu ke Laravel.
6. Smoke test + reconciliation.
7. Legacy modul menjadi read-only.
8. Rollback bila gate gagal: route kembali, Laravel write dihentikan, delta dicatat.

Jangan dual-write aplikasi tanpa outbox/CDC teruji; konflik lebih mahal daripada freeze singkat.

## 12. Decommission

Legacy boleh dimatikan setelah seluruh modul cutover, masa audit selesai, export final diverifikasi, dan backup restore diuji. Simpan image + DB legacy read-only sesuai retensi.
