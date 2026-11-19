# Module: Laporan (reports)

> **Phase 10** · domain `interop` · legacy controller `Laporan.php`
> Source of truth for conventions: `../AGENTS.md`, `../06-conventions.md`. Build order: `../03-migration-strategy.md`.

## At a glance

| Metric | Value |
|--------|-------|
| Legacy LOC | 417 |
| Legacy public methods | 14 |
| Legacy views | 6 |
| Menu IDs | 126, 166, 203, 204, 246, 249 |
| Risk / split | low — single controller OK |

## Tables touched (extracted — verify & complete from source)

_(see methods / verify in source)_

> Confirm each table's connection in `../04-database.md` (`mysql` / `antrian` / `farmasi` / `genlogs`)
> and create Eloquent models with `$connection`, `$table`, `$primaryKey`, casts.

## Permissions

Gate every route with `menu:<id>` middleware + a `LaporanPolicy` verb. Menu IDs: 126, 166, 203, 204, 246, 249.
See `../05-auth-and-rbac.md`.

## Actions → methods map (port each)

Every legacy public method needs a Laravel equivalent or an explicit "obsolete" note.

- `index()` → `// TODO map to action`
- `laporanrawatjalan()` → `// TODO map to action`
- `pengunjungrs()` → `// TODO map to action`
- `pengunjungrs_getdata()` → `// TODO map to action`
- `kunjunganrs()` → `// TODO map to action`
- `kunjunganrs_getdata()` → `// TODO map to action`
- `diagnosatindakanpasien()` → `// TODO map to action`
- `diagnosatindakan_getdata()` → `// TODO map to action`
- `kegiatanlayanan()` → `// TODO map to action`
- `lapkegiatanlayanan_getdata()` → `// TODO map to action`
- `sensusrawatinap()` → `// TODO map to action`
- `pasienrujukan()` → `// TODO map to action`
- `rujukan_getdata()` → `// TODO map to action`

## DataTables endpoints (server-side)

These legacy methods return `{draw, recordsTotal, recordsFiltered, data}` — port via `DataTableService` (`../06-conventions.md` §3):

- `pengunjungrs_getdata()` → `GET .../data` 
- `kunjunganrs_getdata()` → `GET .../data` 
- `diagnosatindakan_getdata()` → `GET .../data` 
- `lapkegiatanlayanan_getdata()` → `GET .../data` 
- `rujukan_getdata()` → `GET .../data` 
## Views to port (AdminLTE → Blade)

- `diagnosatindakan_view` → `resources/views/interop/laporan/diagnosatindakan.blade.php`
- `kegiatanlayanan_view` → `resources/views/interop/laporan/kegiatanlayanan.blade.php`
- `kunjunganrs_view` → `resources/views/interop/laporan/kunjunganrs.blade.php`
- `pasienrujukan_view` → `resources/views/interop/laporan/pasienrujukan.blade.php`
- `pengunjungrs_view` → `resources/views/interop/laporan/pengunjungrs.blade.php`
- `sensusranap_view` → `resources/views/interop/laporan/sensusranap.blade.php`

## Routes (define explicit + named)

```php
// routes/interop.php
Route::prefix('laporan')->name('laporan.')->middleware(['auth'/*, 'menu:<id>'*/])->group(function () {
    Route::get('/', [LaporanController::class, 'index'])->name('index');
    // Route::get('/data', [LaporanController::class, 'data'])->name('data'); // DataTables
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
