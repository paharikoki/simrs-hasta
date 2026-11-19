# Module: BPJS Antrean

> **Phase 9** · domain `bpjs` · legacy controller `Bpjsantrean.php`
> Source of truth for conventions: `../AGENTS.md`, `../06-conventions.md`. Build order: `../03-migration-strategy.md`.

## At a glance

| Metric | Value |
|--------|-------|
| Legacy LOC | 865 |
| Legacy public methods | 22 |
| Legacy views | 8 |
| Menu IDs | 493, 494, 495, 496, 497, 498, 499 |
| Risk / split | **HIGH — split into multiple thin controllers** |

## Tables touched (extracted — verify & complete from source)

`antrian_register`, `log_task`, `reservasi`

> Confirm each table's connection in `../04-database.md` (`mysql` / `antrian` / `farmasi` / `genlogs`)
> and create Eloquent models with `$connection`, `$table`, `$primaryKey`, casts.

## Permissions

Gate every route with `menu:<id>` middleware + a `BpjsantreanPolicy` verb. Menu IDs: 493, 494, 495, 496, 497, 498, 499.
See `../05-auth-and-rbac.md`.

## Proposed controller split (HIGH risk — 22 methods)

This legacy controller is too large for one Laravel controller. Split by sub-feature, e.g.:

- `BpjsantreanController` — index/landing + shared list screens
- `Bpjsantrean<SubFeature>Controller` — group the write actions below by domain concern
- Move all SQL/business logic into `App\Services\Bpjs\*` (transactions).

> Fill in the concrete split after reading the legacy methods. Group writes that touch the same
> table-set into one controller + service.
## Actions → methods map (port each)

Every legacy public method needs a Laravel equivalent or an explicit "obsolete" note.

- `index()` → `// TODO map to action`
- `antreanpasien()` → `// TODO map to action`
- `antreanpasien_save()` → `// TODO map to action`
- `updatewaktu_antrean()` → `// TODO map to action`
- `antreanpasien_getdata()` → `// TODO map to action`
- `monitoringantrean()` → `// TODO map to action`
- `monitoringmjkn()` → `// TODO map to action`
- `monitoringmjkn_getdata()` → `// TODO map to action`
- `dashboardantrean()` → `// TODO map to action`
- `dashboardantrean_getdata()` → `// TODO map to action`
- `dataantrean()` → `// TODO map to action`
- `dataantrean_getdata()` → `// TODO map to action`
- `jadwaldokter()` → `// TODO map to action`
- `update_jadwal_dokter()` → `// TODO map to action`
- `jadwaldokter_getdata()` → `// TODO map to action`
- `referensipoli()` → `// TODO map to action`
- `poli_getdata()` → `// TODO map to action`
- `referensidokter()` → `// TODO map to action`
- `dokter_getdata()` → `// TODO map to action`
- `batalkan_antrean()` → `// TODO map to action`
- `checkin()` → `// TODO map to action`

## DataTables endpoints (server-side)

These legacy methods return `{draw, recordsTotal, recordsFiltered, data}` — port via `DataTableService` (`../06-conventions.md` §3):

- `antreanpasien_getdata()` → `GET .../data` 
- `monitoringmjkn_getdata()` → `GET .../data` 
- `dashboardantrean_getdata()` → `GET .../data` 
- `dataantrean_getdata()` → `GET .../data` 
- `jadwaldokter_getdata()` → `GET .../data` 
- `poli_getdata()` → `GET .../data` 
- `dokter_getdata()` → `GET .../data` 
## Write actions (need FormRequest + Policy + Service + transaction)

- `antreanpasien_save()`
- `updatewaktu_antrean()`
- `update_jadwal_dokter()`
- `batalkan_antrean()`
## Views to port (AdminLTE → Blade)

- `antreanpasien_view` → `resources/views/bpjs/bpjsantrean/antreanpasien.blade.php`
- `dashboardantrean_view` → `resources/views/bpjs/bpjsantrean/dashboardantrean.blade.php`
- `dataantrean_view` → `resources/views/bpjs/bpjsantrean/dataantrean.blade.php`
- `jadwaldokter_view` → `resources/views/bpjs/bpjsantrean/jadwaldokter.blade.php`
- `monitoringantrean_view` → `resources/views/bpjs/bpjsantrean/monitoringantrean.blade.php`
- `monitoringmjkn_view` → `resources/views/bpjs/bpjsantrean/monitoringmjkn.blade.php`
- `referensidokter_view` → `resources/views/bpjs/bpjsantrean/referensidokter.blade.php`
- `referensipoli_view` → `resources/views/bpjs/bpjsantrean/referensipoli.blade.php`

## Routes (define explicit + named)

```php
// routes/bpjs.php
Route::prefix('bpjsantrean')->name('bpjsantrean.')->middleware(['auth'/*, 'menu:<id>'*/])->group(function () {
    Route::get('/', [BpjsantreanController::class, 'index'])->name('index');
    // Route::get('/data', [BpjsantreanController::class, 'data'])->name('data'); // DataTables
    // …one route per action above
});
```

## Cross-DB joins

_(List any join into another database here — source conn, target `db.table`, keys, strategy.
See `../04-database.md` §4.)_

## Business rules / gotchas

- _(Capture documented rules here as you read the legacy method bodies. Leave `// TODO(verify)` for ambiguities.)_

## Schema changes

_(None unless a new/changed table is required. Record additive migrations here.)_

## Status

- [ ] Models on correct connection (casts/relations/fillable)
- [ ] Routes (explicit + named) gated by `menu:<id>` + Policy
- [ ] Controller(s) thin; logic in Services
- [ ] DataTables endpoints server-side
- [ ] FormRequest validation on writes
- [ ] Blade views under correct layout
- [ ] Feature tests: happy path + permission denied + validation failure
- [ ] Parity-checked vs legacy (`../03-migration-strategy.md` §5)
- [ ] Deviations documented above
