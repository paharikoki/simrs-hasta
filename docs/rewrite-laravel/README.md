# Blueprint Rewrite SIMKES Laravel

Dokumen induk untuk menulis ulang SIMRS Hasta Husada menjadi produk modular yang dapat dipasang sebagai Klinik Mandiri, Puskesmas, Klinik Rawat Inap, atau Rumah Sakit.

## Dokumen

1. [01-keputusan-arsitektur.md](./01-keputusan-arsitektur.md) — stack terkunci, opsi arsitektur, batas sistem.
2. [02-edisi-dan-modul.md](./02-edisi-dan-modul.md) — matriks fitur tiap kelas fasilitas.
3. [03-struktur-folder.md](./03-struktur-folder.md) — folder Laravel per domain dan edisi.
4. [04-data-fhir-dan-audit.md](./04-data-fhir-dan-audit.md) — PostgreSQL, JSONB FHIR, audit append-only.
5. [05-roadmap-rewrite.md](./05-roadmap-rewrite.md) — urutan implementasi, migrasi, cutover.
6. [06-standar-implementasi.md](./06-standar-implementasi.md) — aturan coding, keamanan, tes, Definition of Done.
7. [07-deployment-operasional.md](./07-deployment-operasional.md) — Nginx, PHP-FPM, queue, scheduler, Reverb, backup.
8. [08-inventaris-modul-legacy.md](./08-inventaris-modul-legacy.md) — pemetaan fitur lama ke domain baru.

## Keputusan utama

- Satu codebase, satu produk modular. Bukan empat fork aplikasi.
- Folder dipisah berdasarkan domain bisnis; kelas fasilitas memakai manifest fitur.
- Core klinis menyimpan model relasional ternormalisasi. FHIR JSONB menjadi canonical interoperability payload, bukan pengganti seluruh skema transaksi.
- Rewrite bertahap memakai strangler migration. Legacy tetap aktif sampai satu vertical slice lolos parity dan cutover.
- Integrasi eksternal hanya melalui service + queue job idempoten.
- Tidak memakai npm di server. Vuexy disalin ke `public/vuexy/`; JavaScript aplikasi harus browser-native atau bundle vendor yang sudah dibangun di luar server.

## Mulai

1. Tetapkan edisi target awal di `02-edisi-dan-modul.md`.
2. Bekukan ruang lingkup MVP.
3. Jalankan Phase 0–2 di `05-roadmap-rewrite.md`.
4. Implementasikan satu vertical slice: pasien → registrasi → pemeriksaan → billing → audit.

## Sumber audit

Blueprint ini disusun dari pemindaian codebase CI4: 47 file controller dan 52 file model secara keseluruhan. Katalog port aktif mencakup 43 controller (41 modul + 2 base class), 43.432 LOC modul, dan 295 objek DB lintas 4 schema, plus service Node antrean/socket. Detail: [katalog modul](../modules/) dan [referensi hasil ekstraksi](../reference/).
