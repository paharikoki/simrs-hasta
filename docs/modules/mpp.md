# Module: MPP (case management)

> **Phase 5** · domain `inpatient` · legacy controller `Mpp.php`
> Source of truth for conventions: `../AGENTS.md`, `../06-conventions.md`. Build order: `../03-migration-strategy.md`.

## At a glance

| Metric | Value |
|--------|-------|
| Legacy LOC | 94 |
| Legacy public methods | 4 |
| Legacy views | 1 |
| Menu IDs | 576 |
| Risk / split | low — single controller OK |

## Tables touched (extracted — verify & complete from source)

_(see methods / verify in source)_

> Confirm each table's connection in `../04-database.md` (`mysql` / `antrian` / `farmasi` / `genlogs`)
> and create Eloquent models with `$connection`, `$table`, `$primaryKey`, casts.

## Permissions

Gate every route with `menu:<id>` middleware + a `MppPolicy` verb. Menu IDs: 576.
See `../05-auth-and-rbac.md`.

## Actions → methods map (port each)

Every legacy public method needs a Laravel equivalent or an explicit "obsolete" note.

- `index()` → `// TODO map to action`
- `laporan_mpp()` → `// TODO map to action`
- `mpp_getdata()` → `// TODO map to action`

## DataTables endpoints (server-side)

These legacy methods return `{draw, recordsTotal, recordsFiltered, data}` — port via `DataTableService` (`../06-conventions.md` §3):

- `mpp_getdata()` → `GET .../data` 
## Views to port (AdminLTE → Blade)

- `mpp/laporan_mpp_view` → `resources/views/inpatient/mpp/mpp_laporan_mpp.blade.php`

## Routes (define explicit + named)

```php
// routes/inpatient.php
Route::prefix('mpp')->name('mpp.')->middleware(['auth'/*, 'menu:<id>'*/])->group(function () {
    Route::get('/', [MppController::class, 'index'])->name('index');
    // Route::get('/data', [MppController::class, 'data'])->name('data'); // DataTables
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
