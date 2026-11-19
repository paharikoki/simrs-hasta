# 00 — System Overview & Domain Glossary

## What the system does

SIMRS Hasta Husada manages the full lifecycle of a hospital visit, from registration through
clinical care, pharmacy, diagnostics, billing, and national-insurance claims.

### High-level system map

```
                         ┌─────────────────────────────┐
                         │        AUTH + RBAC          │  employees, user_level,
                         │  (menu-based permissions)   │  menu, level_x_menu
                         └──────────────┬──────────────┘
                                        │
        ┌───────────────────────────────┼───────────────────────────────┐
        │                               │                               │
┌───────▼────────┐            ┌─────────▼─────────┐            ┌─────────▼────────┐
│  REGISTRATION  │            │   CLINICAL CARE   │            │   DIAGNOSTICS    │
│ Registrasi     │            │ Rawatjalan(rajal) │            │ Laboratorium     │
│ Antrian(queue) │──pasien──▶ │ Rawatinap (ranap) │──order──▶  │ Radiologi        │
│ Reservasi      │            │ IGD (ER)          │            │ (PA/lab/rad)     │
└───────┬────────┘            │ Rekam Medis (EMR) │            └──────────────────┘
        │                     │ Askep/Askeb (SDKI)│
        │                     │ Kamar Operasi(OT) │
        │                     │ Gizi (nutrition)  │
        │                     └─────────┬─────────┘
        │                               │
        │                     ┌─────────▼─────────┐            ┌──────────────────┐
        │                     │     PHARMACY      │            │     BILLING      │
        └──────pendaftaran──▶ │ Farmasi Klinis    │──biaya──▶  │ Pembayaran       │
                              │ Farmasi Logistik  │            │ Keuangan         │
                              │ (resep,jual,stok) │            │ Deposit/Hutang   │
                              └─────────┬─────────┘            └────────┬─────────┘
                                        │                              │
                              ┌─────────▼──────────────────────────────▼─────────┐
                              │            EXTERNAL INTEGRATIONS                  │
                              │ BPJS VClaim · BPJS Antrean · e-Klaim/INA-CBG     │
                              │ SatuSehat · Aplicare (bed availability)          │
                              └──────────────────────────────────────────────────┘
```

## User roles (levels)

Roles live in `user_level`. Access is **per-menu**, not per-role-name — a level is granted a set of
menu IDs via `level_x_menu`. Typical roles seen in the codebase:

- Admin / IT
- Pendaftaran (registration clerk)
- Dokter (doctor / DPJP = attending physician)
- Perawat / Bidan (nurse / midwife)
- Farmasi (pharmacist), Gudang Farmasi (pharmacy warehouse)
- Laborat, Radiografer
- Kasir / Keuangan (cashier / finance)
- Koder / Casemix (BPJS claim coder)
- HRD, Gizi, MPP (case manager), PPI (infection control)

Permission model details: `05-auth-and-rbac.md`.

---

## Domain glossary (Indonesian ↔ English)

Keep these terms in Indonesian in code where they already exist (tables, columns, concepts).

### Patient journey
| Indonesian | English | Notes |
|-----------|---------|-------|
| Pasien | Patient | `m_pasien` |
| Pendaftaran | Registration / admission record | `t_pendaftaran` |
| Rajal (Rawat Jalan) | Outpatient | |
| Ranap (Rawat Inap) | Inpatient | `t_admission` |
| IGD | Emergency Room (ER) | |
| Reservasi | Appointment / reservation | |
| Antrian / Antrean | Queue | `esirs_rshasta_antrian` DB |
| Poly / Poli | Clinic / polyclinic | `m_poly` |
| Ruang | Ward / room | `m_ruang` |
| Tempat tidur (TT) | Bed | `m_ruang_tempat_tidur` |
| DPJP | Attending physician | "Dokter Penanggung Jawab Pasien" |
| Carabayar | Payment method | `m_carabayar` (Umum/BPJS/etc.) |

### Clinical / EMR
| Indonesian | English | Notes |
|-----------|---------|-------|
| Rekam Medis (RM) | Medical record | |
| Askep | Nursing care plan | based on SDKI/SLKI/SIKI |
| Askeb | Midwifery care plan | |
| Diagnosa | Diagnosis | ICD-10 = `icd10` |
| Prosedur / Tindakan | Procedure / action | ICD-9 = `icd9` |
| CPPT | Integrated progress notes | `t_cppt_ranap` |
| TTV | Vital signs | `t_pemeriksaan_ttv` |
| Resume Medis | Discharge summary | `t_resumemedis_ranap` |
| Triase | Triage (IGD) | `t_triase_igd` |
| Rekonsiliasi obat | Medication reconciliation | `t_rekonsiliasi_obat` |
| Edukasi pasien | Patient education | `t_edukasi_pasien` |

### Pharmacy
| Indonesian | English | Notes |
|-----------|---------|-------|
| Obat | Drug / medicine | `f_obat` |
| Resep | Prescription | `t_terapi_obat`, `v_resep` |
| Racikan | Compounded drug | `t_terapi_obat_racikan` |
| Signa | Dosage instruction | `f_signa` |
| Depo / Gudang | Depot / warehouse | `f_depo` |
| Stok | Stock | `f_depo_stok`, `f_obat_detail` (batch) |
| Penjualan | Sale (dispensing) | `t_billing_obat` |
| Retur | Return | `t_retur_obat` |
| Mutasi stok | Stock transfer/movement | `t_mutasi_stok` |
| Opname | Stock-taking | `t_opname` |
| Pemesanan | Purchase order | `t_pemesanan_barang` |
| Penerimaan | Goods receipt | `t_penerimaan_barang` |
| Permintaan unit | Inter-unit stock request | `t_permintaan_unit` |
| Pengajuan | Submission / request | |
| Batch / Expired | Batch / expiry | `f_obat_detail` |
| BMHP / Alkes | Medical consumables / devices | |
| Kartu stok | Stock ledger card | `t_kartu_stok` |

### Billing & insurance
| Indonesian | English | Notes |
|-----------|---------|-------|
| Billing / Tagihan | Bill / charges | `t_billing`, `t_billing_detail` |
| Tarif | Tariff / price | `m_tarif` |
| Deposit | Deposit | `t_deposit_ranap` |
| Hutang | Debt / unpaid | `t_hutang_pasien`, `t_hutang_obat` |
| Klaim | Insurance claim | `t_klaim` |
| Casemix / INA-CBG | DRG grouping for BPJS | `m_inacbg`, `res_cbg` |
| SEP | Insurance eligibility letter | BPJS "Surat Eligibilitas Peserta" |
| Koding | Coding (diagnoses for claim) | `t_koding` |

### Status & workflow words
| Indonesian | English |
|-----------|---------|
| draft | draft |
| submitted / diajukan | submitted |
| approved / disetujui | approved |
| rejected / ditolak | rejected |
| final | finalized |
| proses | in process |
| ambil / diambil | taken / collected |
| validasi | validation |
| simpan | save |
| hapus | delete |
| ubah / edit | edit |
| cetak / print | print |
| laporan | report |

---

## The 43 modules (controllers)

Grouped by domain. Full per-module specs in `modules/`.

**Foundation:** Login, Home, Dashboard, Manage, Master, Myprofile, Warning, Pages, Help
**Registration & queue:** Registrasi, Antrian, Antrean, Bpjsantrean, Reservasi
**Outpatient/ER:** Rawatjalan, Igd, Okrajal (one-day care rajal)
**Inpatient:** Rawatinap, Kamaroperasi, Mpp, Ppi
**Medical records:** Rekammedis, Rekammedissalah (corrections)
**Diagnostics:** Laboratorium, Radiologi
**Nutrition:** Gizi, Giziranap
**Pharmacy:** Farmasiklinis, Farmasilogistik
**Billing/finance:** Pembayaran, Keuangan, Kendalimutubiaya
**BPJS/claims:** Bpjsvclaim, Casemixinacbgs
**Interop:** Satusehat
**HR:** Hrdkepegawaian
**Reporting/printing:** Laporan, Laporanrekap, Prints, Cetak
**Utility/AJAX:** Ajaxload, Browse, SimrsController (base), BaseController

See `modules/README.md` for the catalog with sizes and menu IDs.
