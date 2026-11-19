# 02 — Edisi dan Modul

## 1. Model produk

Satu aplikasi mendukung empat kelas fasilitas. Nama internal edisi:

- `klinik_mandiri`
- `puskesmas`
- `klinik_ranap`
- `rumah_sakit`

Edisi bukan role. Role mengatur siapa boleh memakai fitur; edisi menentukan fitur tersedia pada instalasi.

## 2. Matriks modul

Legenda: **W** wajib, **O** opsional, **—** tidak aktif.

| Modul | Klinik Mandiri | Puskesmas | Klinik Ranap | Rumah Sakit |
|---|:---:|:---:|:---:|:---:|
| Auth, RBAC, menu, audit | W | W | W | W |
| Fasilitas, user, tenaga kesehatan | W | W | W | W |
| Master pasien/MPI | W | W | W | W |
| Jadwal dan reservasi | O | W | W | W |
| Antrean lokal | O | W | W | W |
| Registrasi rawat jalan | W | W | W | W |
| Rekam medis rawat jalan | W | W | W | W |
| E-resep sederhana | W | W | W | W |
| Farmasi stok/depo | O | W | W | W |
| Billing/kasir | W | O | W | W |
| BPJS VClaim/Antrean | O | W | W | W |
| SatuSehat FHIR | W | W | W | W |
| Program kesehatan masyarakat | — | W | O | O |
| KIA, imunisasi, gizi komunitas | O | W | O | O |
| IGD | — | O | W | W |
| Admission/bed/rawat inap | — | — | W | W |
| CPPT, EWS, discharge planning | — | — | W | W |
| Gizi rawat inap | — | — | O | W |
| Laboratorium internal | O | O | O | W |
| Radiologi + Orthanc | — | — | O | W |
| Kamar operasi | — | — | O | W |
| PPI/HAIs | — | — | O | W |
| MPP/case management | — | — | O | W |
| Casemix INA-CBG/e-Klaim | — | — | O | W |
| Farmasi procurement lengkap | — | O | O | W |
| HRD lengkap | — | O | O | W |
| RL/sensus/laporan RS | — | — | O | W |

## 3. Paket opsi

### Paket 1 — Klinik Mandiri Lite

Pasien, jadwal opsional, registrasi rajal, SOAP/asesmen, diagnosis ICD-10, tindakan, resep, billing, cetak, SatuSehat, audit. Cocok untuk dokter praktik/klinik kecil satu lokasi.

### Paket 2 — Puskesmas

Paket Klinik + antrean, BPJS, farmasi, KIA, imunisasi, gizi komunitas, program kesehatan, pelaporan wilayah. Billing dapat dinonaktifkan bila pelayanan tidak memakai kasir penuh.

### Paket 3 — Klinik Rawat Inap

Paket Klinik + IGD, admission, kamar/bed, CPPT, EWS, mutasi, discharge, deposit, farmasi multi-depo. Lab/radiologi/operasi/casemix dapat diaktifkan per fasilitas.

### Paket 4 — Rumah Sakit

Semua domain: rajal, IGD, ranap, OK, diagnostik, Orthanc, farmasi lengkap, billing, BPJS, casemix, PPI, MPP, gizi, HRD, laporan, SatuSehat.

## 4. Manifest fitur

Simpan konfigurasi edisi sebagai PHP agar dapat direview dan di-cache:

```text
config/
  edition.php
  editions/
    klinik_mandiri.php
    puskesmas.php
    klinik_ranap.php
    rumah_sakit.php
```

Setiap manifest berisi daftar capability, bukan daftar URL:

```php
return [
    'name' => 'klinik_ranap',
    'capabilities' => [
        'patient', 'registration.outpatient', 'clinical.outpatient',
        'emergency', 'inpatient', 'pharmacy', 'billing',
        'satusehat', 'audit',
    ],
];
```

Satu `EnsureCapability` middleware menolak route modul nonaktif. Menu builder hanya menampilkan menu bila capability aktif dan user memiliki permission.

## 5. Aktivasi modul

Urutan pemeriksaan akses:

1. Capability tersedia untuk edisi.
2. Fitur diaktifkan untuk fasilitas/lokasi.
3. User memiliki permission Spatie.
4. Policy memvalidasi konteks data: unit, pasien, status encounter, ownership.

Jangan memakai `if ($edition === 'rumah_sakit')` tersebar di controller. Semua pemeriksaan edisi lewat `Capability` service/middleware.

## 6. Naik kelas fasilitas

Upgrade edisi harus additive:

1. Backup.
2. Jalankan migration modul baru.
3. Seed permission/menu/id referensi.
4. Aktifkan capability.
5. Konfigurasi unit, tarif, ruang/bed, integrasi.
6. Smoke test.

Downgrade hanya menonaktifkan UI/write. Data historis tetap dapat dibaca oleh auditor/admin; tidak dihapus.

## 7. Modul khusus Puskesmas

Aplikasi legacy berorientasi rumah sakit; fitur Puskesmas belum lengkap. Sebelum implementasi, lakukan discovery terpisah untuk:

- UKM dan program berbasis wilayah;
- KIA/KB, imunisasi, gizi, TB, HIV, surveilans;
- P-Care bila dibutuhkan;
- pelaporan Dinkes;
- kunjungan keluarga/posyandu.

`ponytail:` blueprint hanya menyediakan slot domain `CommunityHealth`; detail workflow ditambahkan setelah discovery regulasi dan kebutuhan fasilitas nyata.
