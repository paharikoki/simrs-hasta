# 02 — Tech Stack Mapping (CI4 → Laravel)

A feature-by-feature mapping so the agent always knows the Laravel equivalent of a legacy construct.

## Framework primitives

| CodeIgniter 4 | Laravel 11 | Notes |
|---------------|-----------|-------|
| `app/Controllers/*` (auto-routed) | `app/Http/Controllers/*` + explicit routes | Replace `?mod=edit&id=` with REST |
| `extends SimrsController` | `extends Controller` + middleware/traits | Base magic → middleware + view composer |
| `app/Models/*` (Query Builder) | Eloquent models + Services | Split data access vs. business logic |
| `app/Models/Table/*` (CI Model) | Eloquent models | Closest 1:1 mapping |
| `$this->db`, `db_connect('x')` | `DB::connection('x')`, model `$connection` | 4 connections preserved |
| `$builder->table()->get()->getResultArray()` | `->get()->toArray()` / Eloquent | |
| `view('x', $data)` | `view('x', $data)` (Blade) | `.php` → `.blade.php` |
| `$this->extend('tpl/main')` + sections | `@extends('layouts.app')` + `@section` | |
| `Config/Routes.php` | `routes/web.php` + per-domain files | |
| `Config/Filters.php` | Middleware | |
| `Config/Database.php` | `config/database.php` | |
| `Config/Services.php` | Service container bindings / providers | |
| `helper('x')` / autoloaded helpers | `App\Support\Helpers` + composer `files` autoload | |
| `session()->get('idp')` | `session('idp')` / `Auth::user()` | Prefer Auth once migrated |
| `$this->request->getPost('x')` | `$request->input('x')` / FormRequest | |
| `$this->response->setJSON(...)` | `response()->json(...)` | |
| `redirect()->to('/x')` | `redirect()->route('x')` | Use named routes |
| `session()->setFlashdata('msg', ...)` | `->with('msg', ...)` / `session()->flash()` | |
| CI4 Validation | FormRequest rules | |
| `Config\Services::request()` | `request()` helper | |

## Auth & security

| Legacy | Laravel | Action |
|--------|---------|--------|
| `Login::process()` against `employees.PWD` (base64) | Fortify custom login | Re-hash to bcrypt on first login |
| `session('logged_in')`, `session('idp')`, `levelid` | Laravel auth guard + session | `employees` becomes the `User` model |
| `have_menu_access($levelid, $menuid)` | `CheckMenuAccess` middleware + Gate | Bridge `level_x_menu` → permissions |
| `enc_dec(1/2, $id)` AES-128-CTR hardcoded | Route-model binding + signed URLs | Keep `enc_dec` shim only for legacy links |
| `warning/alert/2` on deny | `403` view / redirect | |
| `Login::logas($id)` (impersonate) | `lab404/laravel-impersonate` or custom | Admin "login as" |

## Data tables / lists

| Legacy | Laravel |
|--------|---------|
| jQuery DataTables server-side + `Mdt_*::get_dt*()` | jQuery DataTables + `App\Services\DataTableService` |
| `{draw, recordsTotal, recordsFiltered, data}` | Same JSON contract (keep DataTables front-end) |
| `column_order`, `column_search`, `$order`, `$addwhere` arrays | Pass to `DataTableService::handle($query, $request, $columns)` |

> Keep the existing DataTables JS and JSON shape. Only the backend builder changes. This minimizes
> view rewrites. See `06-conventions.md` for the `DataTableService` signature.

## Views & front-end

| Legacy | Laravel | Notes |
|--------|---------|-------|
| AdminLTE 3 templates (`tpl/main`, `tpl/main_popup`) | `layouts/app.blade.php`, `layouts/popup.blade.php` | Reuse `/assets` |
| `tpl/sidebar`, `tpl/navbar`, `tpl/breads` | Blade partials + menu view composer | Menu from `menu`/`level_x_menu` |
| jQuery + toastr + select2 + DataTables | Same libraries (keep) | Optionally add Livewire later |
| Helper funcs in views (`card_element()`, `btn_custom_small()`, `hidden_()`) | Blade components | `<x-card>`, `<x-btn>`, `<x-hidden>` |
| `formatRupiah`, `formatStok`, `formatAngka` (BpjsHelper) | Blade `@money`, helper, or `Number::` | Preserve number formatting |
| `dateformatindo($d, 92)` | Helper / Carbon macro | Indonesian date formats |

**UI decision:** Default to **Blade + jQuery DataTables** (lowest-risk port, reuses existing JS).
Adopt **Livewire 3** only for new interactive screens or where it clearly simplifies a complex form
(e.g. the prescription/racikan builder). Do not rewrite all 1,461 views into Livewire.

## Integrations

| Legacy library | Laravel target |
|----------------|----------------|
| `Lbpjs_vclaim` / `Lbridgevclaim` | `App\Services\Bpjs\VClaimService` (HTTP client) |
| `Lbridgeantrean` / `Bpjsantrean` | `App\Services\Bpjs\AntreanService` |
| `Lbridgeeklaim` / `Casemixinacbgs` | `App\Services\Casemix\EklaimService` |
| `Lbridgesatusehat` / `Satusehat` | `App\Services\SatuSehat\SatuSehatService` |
| `Lsocket` (Node socket for queue display) | Laravel Reverb + Echo (phase 2) |
| `dompdf` (bundled) | `barryvdh/laravel-dompdf` |
| `ThermalPrinter`, `PrintLabel`, `BarcodeGenerator` | Keep as Services; `picqer/php-barcode-generator` |
| `Lapp` (menu/breadcrumb/JS builders) | View composers + Blade components |
| `Lsimrs`, `Lfarmasi` (domain libs) | Domain Services |

## Background work

| Concern | Laravel |
|---------|---------|
| BPJS/SatuSehat pushes done inline | Queued Jobs (`database` or `redis` driver) |
| Logs (`esirs_rshasta_genlogs`) | Keep `genlogs` connection; write via Job/Observer |
| Scheduled tasks (claim sync, etc.) | `routes/console.php` scheduler |

## Recommended composer packages

```
laravel/framework: ^11
laravel/fortify            # auth scaffolding (custom login)
spatie/laravel-permission  # RBAC bridge for menu permissions
barryvdh/laravel-dompdf    # PDF
yajra/laravel-datatables-oracle  # optional: DataTables helper (or custom DataTableService)
picqer/php-barcode-generator     # barcodes/labels
guzzlehttp/guzzle          # (bundled with HTTP client) for BPJS/SatuSehat
laravel/reverb + laravel/echo    # phase 2 realtime queue display
pestphp/pest               # testing
barryvdh/laravel-ide-helper# dev
```

> `yajra/laravel-datatables` can replace a hand-rolled `DataTableService`. Either is fine; pick one
> and use it consistently. The module docs assume a generic `DataTableService` interface.
