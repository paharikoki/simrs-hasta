# 03 — Migration Strategy: Build Order, Dependency Graph & Data Plan

> **This is the master roadmap.** `AGENTS.md` §1 rule 2 says "follow the build order in this file."
> Zero → hero, one module at a time. Don't start a module until the one before it meets the
> Definition of Done (`AGENTS.md` §6).

---

## 0. Strategy in one paragraph

Stand up an empty Laravel 11 app pointed at the **existing** 4 MySQL databases (read-mostly at
first). Build the **foundation** (auth, menu/RBAC, layout, shared services) so every later screen
has a gate, a layout, and a DataTable. Then walk the **patient journey** in dependency order:
master data → registration/queue → outpatient → inpatient → diagnostics → pharmacy → billing →
BPJS/claims → interop → reporting. Each module is delivered end-to-end (model→policy→controller→
routes→Blade→test) before the next begins. No big-bang cutover: the legacy app keeps running until
a module's Laravel replacement passes parity checks.

---

## 1. Dependency graph (what blocks what)

```
                          ┌──────────────────────────────┐
                          │  PHASE 0 — Bootstrap          │
                          │  Laravel skel, 4 DB conns,    │
                          │  layouts/app+popup, helpers,  │
                          │  DataTableService             │
                          └───────────────┬───────────────┘
                                          │
                          ┌───────────────▼───────────────┐
                          │  PHASE 1 — Foundation          │
                          │  Login/Auth · Menu/RBAC ·      │
                          │  Home/Dashboard · Myprofile ·  │
                          │  Manage (users/levels/menu) ·  │
                          │  Warning/Pages/Help            │
                          └───────────────┬───────────────┘
                                          │
                          ┌───────────────▼───────────────┐
                          │  PHASE 2 — Master data         │
                          │  Master (3,226 LOC) ·          │
                          │  Ajaxload (region/dropdowns) · │
                          │  Browse (lookup pickers)       │
                          └───────────────┬───────────────┘
                                          │
        ┌──────────────────┬──────────────┼───────────────┬──────────────────┐
        ▼                  ▼              ▼               ▼                  ▼
┌───────────────┐  ┌──────────────┐  ┌─────────┐  ┌──────────────┐  ┌──────────────┐
│ PHASE 3       │  │ PHASE 4      │  │ PHASE 5 │  │ PHASE 6      │  │ PHASE 7      │
│ Registration  │─▶│ Outpatient   │─▶│ Inpatient│ │ Diagnostics  │  │ Pharmacy     │
│ Registrasi    │  │ Rawatjalan   │  │ Rawatinap│ │ Laboratorium │  │ Farmasiklinis│
│ Antrian/Antrean│ │ Igd · Okrajal│  │ Kamarop. │ │ Radiologi    │  │ Farmasilogis.│
│ Reservasi     │  │ Rekammedis   │  │ Mpp· Ppi │ │              │  │ (4,901 LOC!) │
└───────┬───────┘  └──────┬───────┘  │ Gizi(ranap)         │       └──────┬───────┘
        │                 │          └────┬────┘  └──────┬───────┘         │
        │                 └───────────────┼─────────────┘                 │
        │                                 ▼                                │
        │                 ┌───────────────────────────────┐               │
        └────────────────▶│  PHASE 8 — Billing & finance   │◀──────────────┘
                          │  Pembayaran · Keuangan ·       │
                          │  Kendalimutubiaya              │
                          └───────────────┬───────────────┘
                                          ▼
                          ┌───────────────────────────────┐
                          │  PHASE 9 — BPJS / claims        │
                          │  Bpjsvclaim · Bpjsantrean ·    │
                          │  Casemixinacbgs (2,611 LOC)    │
                          └───────────────┬───────────────┘
                                          ▼
                          ┌───────────────────────────────┐
                          │  PHASE 10 — Interop & ops       │
                          │  Satusehat · Hrdkepegawaian ·  │
                          │  Laporan/Laporanrekap ·        │
                          │  Cetak/Prints · Rekammedissalah│
                          └───────────────────────────────┘
```

**Why this order:** Nothing renders without a layout + menu (Phase 0–1). No transactional screen
works without master data — poly, ruang, tarif, obat, dokter, carabayar (Phase 2). Every clinical
module reads a `t_pendaftaran` row, so registration (Phase 3) precedes care. Pharmacy and billing
consume orders produced by care modules. BPJS/claims consume completed encounters + bills.

---

## 2. Build order with size & risk (from `_ctrl_extract.json`)

Ordered as you should build them. LOC = legacy controller size; split heavy ones per `AGENTS.md` §5.

| # | Phase | Module (legacy ctrl) | LOC | Methods | Risk | Split? |
|---|-------|----------------------|-----|---------|------|--------|
| — | 0 | *(scaffold, no ctrl)* | — | — | — | — |
| 1 | 1 | Login | 115 | — | low | no |
| 2 | 1 | Home | 20 | — | low | no |
| 3 | 1 | Dashboard | 116 | — | low | no |
| 4 | 1 | Warning | 10 | — | low | no |
| 5 | 1 | Pages | 119 | — | low | no |
| 6 | 1 | Help | 48 | — | low | no |
| 7 | 1 | Myprofile | 204 | — | low | no |
| 8 | 1 | Manage (users/levels/menu) | 1,113 | — | **high** | yes — Users / Levels / Menu |
| 9 | 2 | Master | 3,226 | — | **high** | yes — one ctrl per master entity |
| 10 | 2 | Ajaxload (region + dropdowns) | 1,826 | 27 | med | yes — group by lookup type |
| 11 | 2 | Browse (lookup pickers) | 2,387 | — | med | yes — by entity |
| 12 | 3 | Registrasi | 2,162 | — | **high** | yes — rajal/ranap/igd intake |
| 13 | 3 | Antrian | 1,288 | — | med | yes |
| 14 | 3 | Antrean | 697 | 36 | med | no |
| 15 | 3 | Reservasi *(in Registrasi/Antrean)* | — | — | low | — |
| 16 | 4 | Rawatjalan | 2,643 | — | **high** | yes — by sub-feature |
| 17 | 4 | Igd | 1,980 | — | **high** | yes — triase/care/disposition |
| 18 | 4 | Okrajal (one-day care) | 497 | — | low | no |
| 19 | 4/5 | Rekammedis | 1,972 | — | **high** | yes — by document type |
| 20 | 4 | Rekammedissalah (corrections) | 1,101 | — | med | yes |
| 21 | 5 | Rawatinap | 2,950 | 217 | **highest** | yes — admission/CPPT/discharge |
| 22 | 5 | Kamaroperasi (OT) | 1,172 | — | med | yes |
| 23 | 5 | Mpp (case mgmt) | 94 | — | low | no |
| 24 | 5 | Ppi (infection ctrl) | 380 | — | low | no |
| 25 | 5 | Giziranap | 532 | — | low | no |
| 26 | 5 | Gizi (nutrition) | 320 | — | low | no |
| 27 | 6 | Laboratorium | 1,665 | — | med | yes — order/result/master |
| 28 | 6 | Radiologi | 758 | — | med | no |
| 29 | 7 | Farmasiklinis | 354 | — | med | no |
| 30 | 7 | Farmasilogistik | 4,901 | 186 | **highest** | yes — stok/PO/penerimaan/mutasi/opname/retur |
| 31 | 8 | Pembayaran | 1,459 | — | **high** | yes — billing/kasir/deposit |
| 32 | 8 | Keuangan | 66 | — | low | no |
| 33 | 8 | Kendalimutubiaya | 31 | — | low | no |
| 34 | 9 | Bpjsvclaim | 1,307 | — | **high** | yes — SEP/rujukan/peserta |
| 35 | 9 | Bpjsantrean | 865 | — | med | yes |
| 36 | 9 | Casemixinacbgs (e-Klaim) | 2,611 | — | **high** | yes — koding/grouping/klaim |
| 37 | 10 | Satusehat | 59 | — | med | no (thin ctrl, fat service) |
| 38 | 10 | Hrdkepegawaian | 992 | — | med | yes |
| 39 | 10 | Laporan | 417 | — | low | no |
| 40 | 10 | Laporanrekap | 81 | — | low | no |
| 41 | 10 | Cetak | 545 | — | low | no |
| 42 | 10 | Prints | 349 | — | low | no |

**Base/shared (not standalone modules):** `BaseController` (58), `SimrsController` (77 —
ionCube, reconstruct per `05-auth-and-rbac.md`), `Mapp` model (254 methods → split into Services).

> **Heuristic for "Split?":** any controller > ~800 LOC or > ~40 methods gets broken into several
> thin Laravel controllers grouped by sub-feature. The module docs in `modules/` propose the exact
> split; if a module doc doesn't exist yet, write the split proposal into it before coding.

---

## 3. Phase-by-phase checklists

### Phase 0 — Bootstrap (no business features)
- [ ] `composer create-project laravel/laravel`; PHP 8.2+, Laravel 11.
- [ ] Define 4 connections in `config/database.php`: `mysql`, `antrian`, `farmasi`, `genlogs`
      (point at the existing DBs — see `04-database.md`). **Read-only credentials first.**
- [ ] Install locked packages (`02-tech-stack-mapping.md` §"Recommended composer packages").
- [ ] `layouts/app.blade.php` + `layouts/popup.blade.php` from legacy `tpl/main` / `tpl/main_popup`;
      copy `/assets` (AdminLTE 3, jQuery, DataTables, select2, toastr) verbatim.
- [ ] `App\Support\Helpers`: `enc_dec` shim, `formatRupiah`, `formatStok`, `formatAngka`,
      `dateformatindo` (`06-conventions.md`). Register via composer `files` autoload.
- [ ] `App\Services\DataTableService` (server-side `{draw, recordsTotal, recordsFiltered, data}`).
- [ ] `CheckMenuAccess` middleware (stub: allow-all until Phase 1 wires `level_x_menu`).
- [ ] CI: pint + phpstan + pest green on an empty app.
- **DoD:** a blank authed-stub page renders inside AdminLTE layout with a working DataTable demo.

### Phase 1 — Foundation (auth + RBAC + shell)
- [ ] `User` model on `employees`; Fortify custom login (`05-auth-and-rbac.md`). **Re-hash base64
      → bcrypt on first successful login**; never persist base64.
- [ ] Menu/RBAC: bridge `menu` + `level_x_menu` → `CheckMenuAccess` + Gate. Menu view composer
      injects `menunav`/`breadcrumb`/`content_title` into the layout.
- [ ] Manage split: `UsersController`, `LevelsController`, `MenuController` (+ `level_x_menu` editor).
- [ ] Home, Dashboard, Myprofile, Warning (403/deny), Pages, Help.
- **DoD:** real login works, menu renders per level, denied menu → 403, password upgraded to bcrypt.

### Phase 2 — Master data
- [ ] One thin controller per master entity (poly, ruang, tempat_tidur, tarif, carabayar, dokter,
      pegawai, obat/`f_obat`, signa, depo, ICD-9/10, etc.). Don't recreate the 3,226-line god ctrl.
- [ ] Ajaxload region cascade (propinsi→kota→kecamatan→kelurahan) + dropdown JSON endpoints.
- [ ] Browse: reusable lookup-picker modals/endpoints used by every transactional screen.
- **DoD:** every dropdown/lookup a later module needs returns correct data server-side.

### Phases 3–10
Each follows the same module recipe (`AGENTS.md` §4). Per-module specs live in `modules/<x>.md`.
Definition of Done per module is `AGENTS.md` §6. Do **not** advance a phase until every module in it
is DoD-complete and parity-checked (§5 below).

---

## 4. Data migration plan

The 4 databases (295 tables) **already exist and stay**. There is no schema migration for existing
tables — Laravel maps onto them. Plan:

1. **Connect, don't copy.** Point Laravel at the live DBs (read-only creds in early phases).
   Eloquent models set `$connection`, `$table`, `$primaryKey`, `$timestamps=false` where the
   legacy tables lack `created_at/updated_at`.
2. **New tables only via migrations.** Laravel-specific tables — `jobs`, `failed_jobs`, `sessions`
   (if DB sessions), `cache`, `password_reset_tokens`, Spatie permission tables — go in
   `database/migrations/`. Document any change to an existing table under the module's
   `## Schema changes`. Never `php artisan migrate:fresh` against the real DBs.
3. **Auth data.** `employees.PWD` is `base64_encode($plain)` — **not** hashed. Two options
   (pick one, document it): (a) force a password reset campaign, or (b) lazy re-hash: on login,
   if stored value validates as base64-plain, verify then overwrite with `bcrypt`. Option (b) is
   the default. Add a nullable `password_algo`/flag column if needed to track upgraded rows.
4. **ID obfuscation.** Keep an `enc_dec` compat shim only for inbound legacy URLs/bookmarks.
   Internally use route-model binding + signed URLs (`05-auth-and-rbac.md`).
5. **Cross-DB joins.** Legacy farmasi joins `esirs_rshasta.t_pendaftaran`. Same MySQL server →
   fully-qualified joins work; otherwise create read-only DB views. Document each in `04-database.md`.
6. **Cutover per module, not big-bang.** When a Laravel module passes parity (§5), route its menu
   entries to the new app (reverse proxy or menu URL swap). Legacy stays live for the rest. Both
   write to the **same** DBs, so a half-migrated system stays consistent. Watch for double-writes:
   only one app owns "write" for a given screen at a time.

---

## 5. Parity & verification (gate between phases)

Before marking a module done and cutting its menu over:

- [ ] **Feature tests** pass: happy path + permission-denied + one validation failure (`AGENTS.md` §6).
- [ ] **DataTable parity:** same columns, order, search behavior, and row counts as legacy for a
      known dataset.
- [ ] **Write parity:** a create/update through the new screen produces a DB row byte-equivalent
      (minus audit columns) to the legacy screen. Diff against a captured legacy fixture.
- [ ] **Permission parity:** a level that could/couldn't see the legacy menu sees/doesn't see it now.
- [ ] **Integration contracts** (BPJS/SatuSehat) unchanged: request/response shapes match
      `07-integrations.md`. Run against sandbox first.
- [ ] **Print parity:** PDFs/labels visually match legacy output (spot-check key documents).

---

## 6. Estimating & sequencing notes

- **Critical path is the longest modules:** Farmasilogistik (4,901), Master (3,226), Rawatinap
  (2,950), Rawatjalan (2,643), Casemixinacbgs (2,611), Browse (2,387), Registrasi (2,162). Start
  these early within their phase and budget multiple sub-modules each.
- **Parallelizable once Phase 2 is done:** Diagnostics (6), Pharmacy (7), and BPJS read-only
  screens can progress alongside care modules if you have more than one builder — but billing (8)
  must wait for the care + pharmacy modules that produce its charges.
- **Thin controllers, fat services.** The legacy LOC lives mostly in query/business logic; in
  Laravel that moves to `App\Services\*` + Eloquent, so per-controller LOC drops sharply. Track
  progress by **methods ported**, not lines written.
- **Don't gold-plate.** Per `AGENTS.md` §7: re-implement documented behavior, leave
  `// TODO(verify)` for ambiguities, surface them in the module report — don't guess silently.

---

## 7. Status tracker

Update as phases complete. (Tick a phase only when every module in it is DoD + parity-checked.)

- [ ] Phase 0 — Bootstrap
- [ ] Phase 1 — Foundation (auth/RBAC/shell)
- [ ] Phase 2 — Master data
- [ ] Phase 3 — Registration & queue
- [ ] Phase 4 — Outpatient & ER
- [ ] Phase 5 — Inpatient & related
- [ ] Phase 6 — Diagnostics
- [ ] Phase 7 — Pharmacy
- [ ] Phase 8 — Billing & finance
- [ ] Phase 9 — BPJS / claims
- [ ] Phase 10 — Interop, HR, reporting, printing
