# AGENTS.md — Operating manual for the AI agent rebuilding this system

This file governs how an autonomous coding agent should rebuild the SIMRS in Laravel.
Read it fully before writing any code. Treat it as the source of truth for conventions and process.

---

## 0. Mission

Recreate the CodeIgniter 4 SIMRS (documented in this `docs/` folder) as a **Laravel 11**
application that is feature-equivalent, module by module. The legacy app and its 4 MySQL
databases remain available for reference and data migration.

**You are NOT doing a line-by-line port.** You are re-implementing the same *behavior* with
idiomatic Laravel. Preserve: database schema, business rules, BPJS/SatuSehat contracts, the
AdminLTE UI, and the menu-based permission model. Replace: routing style, query builder usage,
session handling, view layer, and ad-hoc helpers.

---

## 1. Golden rules

1. **One module at a time, end to end.** Do not start a new module until the current one
   has: migrations (or DB connection mapping), models, policies, controller(s), routes, Blade
   views, and at least a happy-path feature test. Definition of done is in §6.
2. **Follow the build order** in `03-migration-strategy.md`. Foundation modules
   (auth, RBAC/menu, master data) come first because everything depends on them.
3. **Do not invent schema.** The 295 tables already exist. Map to them. If a table genuinely
   needs changing, write it as a new migration and note it in the module's `## Schema changes`.
4. **Keep the 4-database split.** Use Laravel's multiple DB connections (see `04-database.md`).
   Never assume a single database.
5. **Preserve `enc_dec` URL ID obfuscation semantics** at boundaries, but prefer Laravel route
   model binding + signed URLs internally. See `05-auth-and-rbac.md`.
6. **Indonesian domain terms stay in Indonesian** for table/column names and existing concepts
   (e.g. `rajal`, `ranap`, `obat`, `permintaan`). English only for new Laravel-side class names
   where it improves clarity. The glossary is in `00-overview.md`.
7. **Money & stock are integers/decimals — never floats in business logic.** Use `decimal` casts.
8. **Every list screen uses the server-side DataTables pattern** (see `06-conventions.md`).
   Do not load thousands of rows into Blade.

---

## 2. Tech stack (locked decisions)

| Concern | Choice |
|---------|--------|
| Framework | Laravel 11, PHP 8.2+ |
| DB | MySQL 8, 4 connections (`mysql`, `antrian`, `farmasi`, `genlogs`) |
| Auth | Laravel Fortify (custom login against `employees`) |
| RBAC | Menu-based, ported to `spatie/laravel-permission` + a `menu`/`level_x_menu` bridge |
| UI | Blade + AdminLTE 3 (reuse existing assets under `/assets`) |
| Tables | jQuery DataTables, server-side, via a reusable `DataTableService` |
| PDF | `barryvdh/laravel-dompdf` |
| HTTP (BPJS/SatuSehat) | Laravel HTTP client + dedicated service classes + queued jobs |
| Realtime (queue display) | Laravel Echo + Reverb (replaces the existing Node socket) — optional, phase 2 |
| Testing | Pest or PHPUnit, feature tests per module |

Rationale and per-feature mapping: `02-tech-stack-mapping.md`.

---

## 3. Directory layout (target)

```
app/
  Http/
    Controllers/<Domain>/<Module>Controller.php
    Requests/<Module>/<Action>Request.php
    Middleware/CheckMenuAccess.php
  Models/<Domain>/<Table>.php            # grouped by domain, mirrors legacy Models/Table
  Services/
    DataTableService.php
    Bpjs/{VClaimService,AntreanService,EklaimService}.php
    SatuSehat/SatuSehatService.php
    Farmasi/{StokService,PenjualanService,...}.php
  Policies/<Module>Policy.php
  Support/Helpers.php                    # enc_dec, formatRupiah, dateformatindo, etc.
database/
  migrations/                            # only for NEW/changed tables; existing schema documented
  seeders/
resources/views/
  layouts/{app,popup}.blade.php          # = legacy tpl/main, tpl/main_popup
  <domain>/<module>/...                  # mirrors legacy Views/ structure
routes/
  web.php, <domain>.php                  # split route files per domain
```

Map legacy → target using each module doc's `## File map`.

---

## 4. How to implement a module (step by step)

For module `X` (e.g. `farmasi-logistik`):

1. **Open** `docs/modules/<X>.md`. It lists routes, actions, tables, views, and rules.
2. **DB:** Confirm tables exist (`docs/reference/db_tables.json`). Create Eloquent models on the
   correct connection. Only write migrations for *new* tables.
3. **Auth/Policy:** Add the menu IDs from the doc to the permission map. Gate every action with
   `CheckMenuAccess` middleware + a Policy.
4. **Controller:** One resourceful/invokable controller per screen group. Thin controllers —
   push logic into Services. Mirror each legacy public method's behavior (the doc maps them).
5. **DataTables endpoints:** Implement the `*_getdata` methods as JSON endpoints using
   `DataTableService` (search/order/paginate server-side). The column order is in the doc.
6. **Views:** Port the AdminLTE Blade. Reuse `layouts/app` and `layouts/popup`. Keep element IDs
   (`#btnsubmit`, `#listdata`, etc.) so existing JS patterns map cleanly.
7. **Validation:** FormRequest per write action. Mirror legacy server-side checks.
8. **Test:** Feature test the happy path + one guard (permission denied) + one validation failure.
9. **Update** the module doc's `## Status` checklist and note deviations.

---

## 5. Things that will bite you (read before coding)

- **`SimrsController` is ionCube-encrypted** in the legacy app. You cannot read its source.
  Its contract is reconstructed in `05-auth-and-rbac.md` from call sites: it provides
  `$this->mapp` (Mapp model), `$this->lapp` (Lapp library: menu/breadcrumb), `$this->mdt`
  (DataTables model), and session/menu-access helpers. Re-implement that contract natively.
- **Passwords** are stored as `base64_encode($plain)` in `employees.PWD` (NOT hashed). The legacy
  `users_auth` compares base64. **Do not copy this.** On migration, force a password reset or
  re-hash with bcrypt on first login (see `05-auth-and-rbac.md`).
- **`enc_dec`** uses AES-128-CTR with a **hardcoded key/IV** in `myapp_helper.php`. It's
  obfuscation, not security. Replace with route-model-binding + signed URLs; keep a compat shim
  only where external links/bookmarks must keep working.
- **Four databases, cross-DB joins.** The legacy code does `esirs_rshasta.t_pendaftaran` joins from
  the farmasi connection. Document each cross-DB join; in Laravel prefer app-level joins or DB views.
- **Views with `?mod=edit&id=...`** query-string routing is a CI4 auto-route habit. Convert to
  proper REST routes (`/resource/{id}/edit`).
- **Heavy controllers** (Farmasilogistik = 4,901 LOC / 186 methods, Rawatinap = 217 methods).
  Split these into several Laravel controllers grouped by sub-feature; the module docs already
  propose the split.

---

## 6. Definition of done (per module)

- [ ] All routes from the module doc exist and are named.
- [ ] Every legacy public method has a Laravel equivalent (or is explicitly marked obsolete).
- [ ] Models on the correct DB connection, with casts, relations, fillable.
- [ ] Every screen gated by menu-permission middleware + policy.
- [ ] DataTables list endpoints paginate/search/order server-side.
- [ ] Blade views render under the correct layout, AdminLTE-styled.
- [ ] FormRequest validation on all writes.
- [ ] Feature tests: happy path + permission guard + one validation failure.
- [ ] BPJS/SatuSehat calls (if any) go through a Service + queued Job, with logging.
- [ ] Module doc `## Status` updated.

---

## 7. Output discipline

- Write code, migrations, and tests. Do **not** create extra planning/markdown files unless asked.
- When a module is done, report: what was built, deviations from the doc, and any schema changes.
- If a legacy behavior is ambiguous, prefer the documented business rule; if still unclear, leave a
  `// TODO(verify): ...` and surface it in your summary rather than guessing silently.
