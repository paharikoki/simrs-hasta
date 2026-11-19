# Module Catalog

> 43 legacy controllers (41 modules + 2 base classes documented in `../05-auth-and-rbac.md`).
> Each spec lists real methods, views, tables, and menu IDs extracted from the live codebase
> (`../reference/controllers.json`). Build them in phase order (`../03-migration-strategy.md`).
>
> **How to use a spec:** open it, follow the module recipe in `../06-conventions.md` §8,
> tick the `## Status` boxes, record deviations. Do not start the next module until DoD
> (`../AGENTS.md` §6) + parity (`../03-migration-strategy.md` §5).

## Totals

| Metric | Value |
|--------|-------|
| Modules documented | 41 |
| Total legacy LOC | 43,432 |
| Total legacy methods | 1,870 |
| Total legacy views | 694 |
| HIGH-risk (split) modules | 20 |


## Foundation (Phase 1)

| Module | LOC | Methods | Views | Menu IDs | Split? | Spec |
|--------|----:|--------:|------:|----------|:------:|------|
| Manage (Users / Levels / Menu / Settings) | 1113 | 43 | 8 | 339, 349, 388, 5, 6, 7, 8 | **yes** | [`manage.md`](./manage.md) |
| My Profile | 204 | 6 | 1 | 0 | no | [`myprofile.md`](./myprofile.md) |
| Static Pages | 119 | 7 | 4 | — | no | [`pages.md`](./pages.md) |
| Dashboard | 116 | 7 | 4 | 379, 381, 382, 383 | no | [`dashboard.md`](./dashboard.md) |
| Login & Authentication | 115 | 8 | 2 | — | no | [`login.md`](./login.md) |
| Help | 48 | 3 | 2 | — | no | [`help.md`](./help.md) |
| Home | 20 | 1 | 1 | — | no | [`home.md`](./home.md) |
| Warning / Access Denied | 10 | 1 | 1 | — | no | [`warning.md`](./warning.md) |

## Master data (Phase 2)

| Module | LOC | Methods | Views | Menu IDs | Split? | Spec |
|--------|----:|--------:|------:|----------|:------:|------|
| Master Data | 3226 | 149 | 38 | 131, 132, 167, 168, 190, 191, 224, 241, 242, 254, 255, 289, 326, 332, 333, 334, 337, 338, 344, 345, 346, 347, 348, 350, 364, 384, 488, 594, 648, 649, 680 | **yes** | [`master.md`](./master.md) |
| Browse (lookup pickers) | 2387 | 56 | 1 | — | **yes** | [`browse.md`](./browse.md) |
| Ajax Loaders (region + dropdowns) | 1826 | 27 | 6 | — | **yes** | [`ajaxload.md`](./ajaxload.md) |

## Registration & queue (Phase 3)

| Module | LOC | Methods | Views | Menu IDs | Split? | Spec |
|--------|----:|--------:|------:|----------|:------:|------|
| Registration (rajal/ranap/igd intake) | 2162 | 70 | 39 | 112, 124, 172, 173, 205, 584, 596, 597, 90, 91, 92, 93 | **yes** | [`registrasi.md`](./registrasi.md) |
| Antrian (queue management) | 1288 | 45 | 15 | 367, 368, 369, 370, 372, 373, 374, 377, 378, 379, 678 | **yes** | [`antrian.md`](./antrian.md) |
| Antrean (queue display/tickets) | 697 | 36 | 17 | 357, 358, 368, 369, 370 | no | [`antrean.md`](./antrean.md) |

## Outpatient, ER & records (Phase 4)

| Module | LOC | Methods | Views | Menu IDs | Split? | Spec |
|--------|----:|--------:|------:|----------|:------:|------|
| Rawat Jalan (outpatient) | 2643 | 170 | 60 | 200, 201, 79, 88 | **yes** | [`rawatjalan.md`](./rawatjalan.md) |
| IGD (emergency) | 1980 | 112 | 60 | 351, 352, 353, 385 | **yes** | [`igd.md`](./igd.md) |
| Rekam Medis (medical records) | 1972 | 51 | 15 | 208, 357, 358, 687, 688, 692, 693, 694, 724, 730, 741 | **yes** | [`rekammedis.md`](./rekammedis.md) |
| Rekam Medis Salah (corrections) | 1101 | 26 | 11 | 208, 357, 358, 687, 688, 692, 693, 694, 730 | **yes** | [`rekammedissalah.md`](./rekammedissalah.md) |
| OK Rajal (one-day care) | 497 | 29 | 14 | 193, 194, 601 | no | [`okrajal.md`](./okrajal.md) |

## Inpatient & related (Phase 5)

| Module | LOC | Methods | Views | Menu IDs | Split? | Spec |
|--------|----:|--------:|------:|----------|:------:|------|
| Rawat Inap (inpatient) | 2950 | 217 | 60 | 359, 595, 80, 95, 96 | **yes** | [`rawatinap.md`](./rawatinap.md) |
| Kamar Operasi (operating theatre) | 1172 | 88 | 50 | 193, 194, 602 | **yes** | [`kamaroperasi.md`](./kamaroperasi.md) |
| Gizi Ranap (inpatient nutrition) | 532 | 27 | 3 | 251 | no | [`giziranap.md`](./giziranap.md) |
| PPI (infection control) | 380 | 6 | 2 | 579, 581 | no | [`ppi.md`](./ppi.md) |
| Gizi (nutrition) | 320 | 15 | 2 | 251, 354, 355 | no | [`gizi.md`](./gizi.md) |
| MPP (case management) | 94 | 4 | 1 | 576 | no | [`mpp.md`](./mpp.md) |

## Diagnostics (Phase 6)

| Module | LOC | Methods | Views | Menu IDs | Split? | Spec |
|--------|----:|--------:|------:|----------|:------:|------|
| Laboratorium | 1665 | 49 | 18 | 177, 178, 196, 244, 360, 586, 599, 639, 640 | **yes** | [`laboratorium.md`](./laboratorium.md) |
| Radiologi | 758 | 26 | 10 | 186, 187, 197, 243, 361 | no | [`radiologi.md`](./radiologi.md) |

## Pharmacy (Phase 7)

| Module | LOC | Methods | Views | Menu IDs | Split? | Spec |
|--------|----:|--------:|------:|----------|:------:|------|
| Farmasi Logistik | 4901 | 186 | 60 | 199, 225, 292, 293, 294, 296, 297, 298, 299, 300, 303, 305, 306, 307, 308, 309, 310, 311, 312, 328, 332, 340, 341, 585, 643, 657, 669, 670, 681 | **yes** | [`farmasilogistik.md`](./farmasilogistik.md) |
| Farmasi Klinis | 354 | 24 | 2 | 654 | no | [`farmasiklinis.md`](./farmasiklinis.md) |

## Billing & finance (Phase 8)

| Module | LOC | Methods | Views | Menu IDs | Split? | Spec |
|--------|----:|--------:|------:|----------|:------:|------|
| Pembayaran (billing/cashier) | 1459 | 64 | 35 | 106, 108, 238, 239, 240, 248, 682, 97 | **yes** | [`pembayaran.md`](./pembayaran.md) |
| Keuangan (finance) | 66 | 4 | 2 | 175, 176 | no | [`keuangan.md`](./keuangan.md) |
| Kendali Mutu Biaya | 31 | 2 | 1 | 576 | no | [`kendalimutubiaya.md`](./kendalimutubiaya.md) |

## BPJS / claims (Phase 9)

| Module | LOC | Methods | Views | Menu IDs | Split? | Spec |
|--------|----:|--------:|------:|----------|:------:|------|
| Casemix INA-CBG (e-Klaim) | 2611 | 63 | 9 | 113, 170, 172, 173 | **yes** | [`casemixinacbgs.md`](./casemixinacbgs.md) |
| BPJS VClaim | 1307 | 68 | 30 | 387, 388, 389, 390, 391, 392, 393, 394, 395 | **yes** | [`bpjsvclaim.md`](./bpjsvclaim.md) |
| BPJS Antrean | 865 | 22 | 8 | 493, 494, 495, 496, 497, 498, 499 | **yes** | [`bpjsantrean.md`](./bpjsantrean.md) |

## Interop, HR, reporting, printing (Phase 10)

| Module | LOC | Methods | Views | Menu IDs | Split? | Spec |
|--------|----:|--------:|------:|----------|:------:|------|
| HRD Kepegawaian | 992 | 52 | 19 | 10, 11, 364, 490, 491 | **yes** | [`hrdkepegawaian.md`](./hrdkepegawaian.md) |
| Cetak (print catalog) | 545 | 23 | 15 | — | no | [`cetak.md`](./cetak.md) |
| Laporan (reports) | 417 | 14 | 6 | 126, 166, 203, 204, 246, 249 | no | [`laporan.md`](./laporan.md) |
| Prints (print catalog) | 349 | 61 | 59 | — | **yes** | [`prints.md`](./prints.md) |
| Laporan Rekap | 81 | 4 | 1 | — | no | [`laporanrekap.md`](./laporanrekap.md) |
| SatuSehat | 59 | 4 | 2 | 501, 502 | no | [`satusehat.md`](./satusehat.md) |

## Base classes (not modules)

- `BaseController` (58 LOC) — Laravel base `Controller` stays thin.
- `SimrsController` (77 LOC, ionCube-encrypted) — contract reconstructed in `../05-auth-and-rbac.md`.
