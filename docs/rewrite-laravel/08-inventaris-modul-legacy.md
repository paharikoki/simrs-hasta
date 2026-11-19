# 08 — Inventaris Modul Legacy ke Domain Baru

Sumber perilaku: [41 spesifikasi modul](../modules/), [inventaris tabel](../reference/db_tables.json), dan [inventaris model](../reference/models.json). Jangan port mentah; pecah fat controller jadi vertical slice domain.

Legenda edisi: KM klinik mandiri, PK puskesmas, KR klinik ranap, RS rumah sakit. W wajib, O opsional, — nonaktif.

## 1. Foundation

| Legacy | LOC/metode | Domain baru | KM/PK/KR/RS | Catatan |
|---|---:|---|---|---|
| `Manage.php` users/level/menu/setting | 1113/43 | Foundation | W/W/W/W | mapping `level_x_menu` → Spatie permission + capability |
| `Login.php` | 115/8 | Foundation | W/W/W/W | buang base64 pwd, bcrypt + reset paksa |
| `SimrsController` encrypted | 77/— | Foundation | W/W/W/W | kontrak direkonstruksi di auth; jangan port enkripsi |
| `BaseController` | 58/— | Foundation | W/W/W/W | ganti base Controller tipis |
| `Myprofile.php` | 204/6 | Foundation | W/W/W/W | |
| `Dashboard.php` | 116/7 | Foundation/Reporting | W/W/W/W | widget per capability |
| `Home/Pages/Help/Warning.php` | 197/12 | Foundation | W/W/W/W | statis, sederhanakan |

## 2. Master + lookup

| Legacy | LOC/metode | Domain baru | KM/PK/KR/RS | Catatan |
|---|---:|---|---|---|
| `Master.php` | 3226/149 | MasterData | W/W/W/W | split: wilayah, nakes, poli/ruang, tarif, ICD |
| `Browse.php` picker | 2387/56 | MasterData/Search | W/W/W/W | ganti endpoint lookup scoped |
| `Ajaxload.php` region/dropdown | 1826/27 | MasterData | W/W/W/W | cache referensi, hapus duplikasi |

## 3. Registrasi dan antrean

| Legacy | LOC/metode | Domain baru | KM/PK/KR/RS | Catatan |
|---|---:|---|---|---|
| `Registrasi.php` | 2162/70 | Registration | W/W/W/W | split rajal/ranap/IGD/bayi/penunjang/SEP-intake |
| `Antrian.php` manajemen | 1288/45 | AppointmentQueue | O/W/W/W | gabung logika dengan antrean display |
| `Antrean.php` display/tiket | 697/36 | AppointmentQueue | O/W/W/W | Reverb ganti socket Node |
| Node `antrean-api,socketantrean,socketuser` | — | AppointmentQueue/Realtime | O/W/W/W | pensiunkan, pindah ke Queue DB + Reverb |

## 4. Rajal, IGD, rekam medis

| Legacy | LOC/metode | Domain baru | KM/PK/KR/RS | Catatan |
|---|---:|---|---|---|
| `Rawatjalan.php` | 2643/170 | Clinical.Outpatient | W/W/W/W | split SOAP/TTV/diagnosis/tindakan/resume |
| `Igd.php` | 1980/112 | Clinical.Emergency | —/O/W/W | triase, asesmen IGD, observasi |
| `Rekammedis.php` | 1972/51 | Clinical.MedicalRecord | W/W/W/W | akses log + audit buka RM |
| `Rekammedissalah.php` koreksi | 1101/26 | Clinical.MedicalRecord | W/W/W/W | koreksi via entry baru, bukan update history |
| `Okrajal.php` one-day care | 497/29 | Clinical.Outpatient/OK | —/—/O/W | klasifikasikan ke tindakan/OK kecil |

## 5. Ranap dan terkait

| Legacy | LOC/metode | Domain baru | KM/PK/KR/RS | Catatan |
|---|---:|---|---|---|
| `Rawatinap.php` | 2950/217 | Inpatient + Clinical.Inpatient | —/—/W/W | split admission/bed/mutasi/CPPT/EWS/discharge |
| `Kamaroperasi.php` | 1172/88 | Inpatient.OK | —/—/O/W | scheduling OK, time-out, laporan operasi |
| `Giziranap.php`/`Gizi.php` | 852/42 | Clinical.Nutrition | —/—/O/W | skrining, asesmen, monitoring |
| `Ppi.php` | 380/6 | Clinical.PPI | —/—/O/W | surveilans HAIs |
| `Mpp.php` | 94/4 | Clinical.CaseMgmt | —/—/O/W | manajer pelayanan pasien |

## 6. Diagnostik

| Legacy | LOC/metode | Domain baru | KM/PK/KR/RS | Catatan |
|---|---:|---|---|---|
| `Laboratorium.php` | 1665/49 | Diagnostics.Laboratory | O/O/O/W | order-spesimen-validasi-hasil |
| `Radiologi.php` | 758/26 | Diagnostics.Radiology | —/—/O/W | Orthanc reference, tanpa DICOM di Laravel |

## 7. Farmasi

| Legacy | LOC/metode | Domain baru | KM/PK/KR/RS | Catatan |
|---|---:|---|---|---|
| `Farmasilogistik.php` | 4901/186 | Pharmacy.Inventory+Procurement | O/W/W/W | modul terbesar; split stok/depo/pengadaan/retur |
| `Farmasiklinis.php` | 354/24 | Pharmacy.Clinical | W/W/W/W | skrining resep, interaksi, konseling |

## 8. Billing dan keuangan

| Legacy | LOC/metode | Domain baru | KM/PK/KR/RS | Catatan |
|---|---:|---|---|---|
| `Pembayaran.php` kasir | 1459/64 | Billing | W/O/W/W | charge→invoice→bayar→deposit; numeric |
| `Keuangan.php` | 66/4 | Billing.Finance | O/O/W/W | kas, hutang/piutang |
| `Kendalimutubiaya.php` | 31/2 | Billing.CostControl | —/—/O/W | verifikasi biaya pra-klaim |

## 9. BPJS dan casemix

| Legacy | LOC/metode | Domain baru | KM/PK/KR/RS | Catatan |
|---|---:|---|---|---|
| `Bpjsvclaim.php` | 1307/68 | Claims.Bpjs | O/W/W/W | SEP/rujukan/peserta; job idempoten |
| `Bpjsantrean.php` | 865/22 | Claims.Bpjs + Queue | O/W/W/W | sinkron antrean BPJS via scheduler |
| `Casemixinacbgs.php` e-Klaim | 2611/63 | Claims.Casemix | —/—/O/W | grouping, TXT e-Klaim, verifikasi |

## 10. Interop, SDM, laporan, cetak

| Legacy | LOC/metode | Domain baru | KM/PK/KR/RS | Catatan |
|---|---:|---|---|---|
| `Satusehat.php` | 59/4 | Interoperability | W/W/W/W | FHIR R4 JSONB, OAuth2, retry |
| `Hrdkepegawaian.php` | 992/52 | Workforce | —/O/O/W | pegawai, kredensial, jadwal dinas |
| `Laporan.php` + `Laporanrekap.php` | 498/18 | Reporting | O/W/O/W | pindah agregat ke reporting schema |
| `Cetak.php` + `Prints.php` | 894/84 | Shared printing | W/W/W/W | satu layout engine cetak, bukan 74 view duplikat |

## 11. Aturan port

1. Satu legacy HIGH-risk selalu split; tak ada controller baru >500 LOC target.
2. SQL inline pindah ke Action + Eloquent/query builder scoped.
3. Menu id lama hanya referensi migrasi permission, bukan id permanen.
4. Modul Puskesmas (`CommunityHealth`: KIA/imunisasi/gizi/TB/surveilans/P-Care) belum ada di legacy; discovery sebelum bangun.
5. Setiap modul tutup dengan parity checklist: data, cetak, permission, audit, integrasi.
