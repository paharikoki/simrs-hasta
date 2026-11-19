# 01 — Architecture: As-Is (CI4) → Target (Laravel)

## 1. As-is: CodeIgniter 4 architecture

```
Browser ──HTTP──▶ public/index.php ──▶ CI4 Router (AUTO-ROUTE legacy)
                                          │
                                          ▼
                              App\Controllers\<Name>::<method>()
                                  extends SimrsController (ionCube-encrypted)
                                          │
              ┌───────────────────────────┼───────────────────────────┐
              ▼                           ▼                           ▼
     $this->mapp (Mapp)        $this->mdt (Mdt*)            $this->lapp (Lapp lib)
     core app queries          DataTables queries           menu/breadcrumb/JS helpers
              │                           │                           │
              ▼                           ▼                           ▼
      domain Models (Mfarmasi, Mrajal, Mranap, Table/* Eloquent-ish)
              │
              ▼
   4 MySQL connections: default | dbantrian | dbfarmasi | dbgenlogs
              │
              ▼
      Views (PHP templates) extending tpl/main or tpl/main_popup (AdminLTE 3)
```

### Key characteristics of the legacy app

- **Auto-routing (legacy)** is ON (`setAutoRoute(true)`). URLs map directly to
  `Controller::method`. Almost no explicit routes — `Routes.php` only defines `/`.
  Sub-actions are passed via query string: `?mod=edit&id=<enc>`.
- **Base controller is encrypted** (ionCube). All controllers `extend SimrsController`, which
  injects `$this->mapp`, `$this->lapp`, `$this->mdt`, the `request`, and session/menu helpers.
- **Two model styles coexist:**
  - "Fat" query models: `Mfarmasi` (4,527 LOC), `Mapp` (3,636 LOC), `Mdt_*` (DataTables SQL).
    These use the Query Builder directly and return arrays.
  - "Table" models under `Models/Table/*` extend CI4 `Model` with `$table`, `$allowedFields`
    (closest to Eloquent).
- **DataTables everywhere.** Every list screen has a `*_getdata()` method returning
  `{draw, recordsTotal, recordsFiltered, data}` for jQuery DataTables server-side mode. The SQL
  (search columns, order columns, filters) lives in `Mdt_*` models.
- **Permissions are menu-based.** Each protected method starts with:
  ```php
  if (session()->get('logged_in') == FALSE && !session()->get('idp'))
      return redirect()->to('/login');
  if (!$this->mapp->have_menu_access(session()->get('levelid'), $menuid))
      return redirect()->to(base_url('warning/alert/2'));
  ```
- **ID obfuscation:** primary keys in URLs are encrypted with `enc_dec(1,$id)` (AES-128-CTR,
  hardcoded key) and decrypted with `enc_dec(2,$x)`.
- **Views** are PHP files using `$this->extend('tpl/main')` + sections, AdminLTE 3 markup,
  jQuery, toastr, select2, DataTables.
- **External integrations** are libraries: `Lbpjs_vclaim`, `Lbridgeantrean`, `Lbridgeeklaim`,
  `Lbridgesatusehat`, `Satusehat`, plus a Node socket (`Lsocket`) for live queue displays.
- **PDF/printing** via bundled `dompdf` and thermal-printer helpers.

### Pain points to fix in the rebuild
- Auto-routing → explicit, named, REST routes.
- Encrypted base controller → native middleware + base controller.
- Plaintext-ish passwords (base64) → bcrypt/Argon.
- Hardcoded crypto key for IDs → route-model-binding + signed URLs.
- 4,901-line controllers → split by sub-feature, thin controllers + services.
- Raw SQL string concatenation in some DataTables/search → query builder + bindings (SQLi risk).

---

## 2. Target: Laravel 11 architecture

```
Browser ──HTTP──▶ public/index.php ──▶ Laravel Router (explicit, named, per-domain files)
                                          │
                    middleware: auth, CheckMenuAccess(menuId), (web/csrf)
                                          ▼
                     App\Http\Controllers\<Domain>\<Module>Controller
                              (thin; authorizes via Policy)
                                          │
              ┌───────────────────────────┼───────────────────────────┐
              ▼                           ▼                           ▼
     FormRequest (validation)   App\Services\* (business logic)   App\Support\Helpers
                                          │
              ┌───────────────────────────┼───────────────────────────┐
              ▼                           ▼                           ▼
     Eloquent Models           DataTableService              Integration Services
     (per DB connection)       (server-side DataTables)      (BPJS, SatuSehat) + Jobs
              │
              ▼
   4 MySQL connections: mysql | antrian | farmasi | genlogs (config/database.php)
              │
              ▼
   Blade views: layouts/app, layouts/popup (= AdminLTE 3) + domain view folders
```

### Layer responsibilities

| Layer | Responsibility | Replaces |
|-------|----------------|----------|
| Routes (`routes/*.php`) | Explicit named routes per domain | CI4 auto-route |
| Middleware `CheckMenuAccess` | `session.logged_in` + `have_menu_access(level, menuId)` | inline `if` blocks |
| Controllers | HTTP orchestration only | fat CI4 controllers |
| FormRequests | Validation + authorization | inline `$this->request->getPost()` checks |
| Policies | Per-action authorization | `have_menu_access` calls |
| Services | Business logic, transactions, integrations | logic stuffed in controllers/models |
| Eloquent Models | Data access, relations, casts | `Mfarmasi`/`Table/*` mix |
| `DataTableService` | Server-side list pagination/search/order | `Mdt_*` models |
| Blade + AdminLTE | Presentation | `tpl/*` PHP templates |
| Jobs/Queues | Async BPJS/SatuSehat pushes, logging | synchronous library calls |

### Base controller contract (native re-implementation)

The legacy `SimrsController` magic is replaced by:
- **`auth` + `CheckMenuAccess` middleware** for the login + permission gate.
- A small **`HandlesMenu`** trait or **View Composer** that injects `menunav`, `breadcrumb`,
  and `content_title` into every layout (replacing `$this->lapp->menu_navigation()` etc.).
- Base `Controller` stays thin; shared helpers move to `App\Support\Helpers` and Services.

Full contract reconstruction: `05-auth-and-rbac.md`.

### Multi-database strategy

Keep all four MySQL databases. Define four connections in `config/database.php`
(`mysql`, `antrian`, `farmasi`, `genlogs`). Each Eloquent model sets
`protected $connection = '<group>'`. Cross-database joins from the legacy code (e.g. farmasi
joining `esirs_rshasta.t_pendaftaran`) are documented per module; implement them as either
fully-qualified joins on the same MySQL server or as read-only DB views. Details: `04-database.md`.

### Where business logic lives

- **Stock movements, dispensing, billing math** → `App\Services\Farmasi\*`, wrapped in DB
  transactions, mirroring the legacy `Mfarmasi` methods (`savePenjualan`, `selectBatchPenjualan`,
  `saveReturObat`, `updateStatusPermintaanUnit`, etc.).
- **BPJS/SatuSehat** → `App\Services\Bpjs\*`, `App\Services\SatuSehat\*` + queued Jobs.
- **Claim grouping (INA-CBG)** → `App\Services\Casemix\*`.

Each module doc lists the exact legacy methods to fold into services.
