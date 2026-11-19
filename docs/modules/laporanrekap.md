# Module: Laporan Rekap

> **Phase 10** · domain `interop` · legacy controller `Laporanrekap.php`
> Source of truth for conventions: `../AGENTS.md`, `../06-conventions.md`. Build order: `../03-migration-strategy.md`.

## At a glance

| Metric | Value |
|--------|-------|
| Legacy LOC | 81 |
| Legacy public methods | 4 |
| Legacy views | 1 |
| Menu IDs | _(none extracted — verify in source)_ |
| Risk / split | low — single controller OK |

## Tables touched (extracted — verify & complete from source)

_(see methods / verify in source)_

> Confirm each table's connection in `../04-database.md` (`mysql` / `antrian` / `farmasi` / `genlogs`)
> and create Eloquent models with `$connection`, `$table`, `$primaryKey`, casts.

## Permissions

Gate every route with `menu:<id>` middleware + a `LaporanrekapPolicy` verb. Menu IDs: _(none extracted — verify in source)_.
See `../05-auth-and-rbac.md`.

## Actions → methods map (port each)

Every legacy public method needs a Laravel equivalent or an explicit "obsolete" note.

- `index()` → `// TODO map to action`
- `poli_carabayar()` → `// TODO map to action`
- `poli_carabayar_getdata()` → `// TODO map to action`

## DataTables endpoints (server-side)

These legacy methods return `{draw, recordsTotal, recordsFiltered, data}` — port via `DataTableService` (`../06-conventions.md` §3):

- `poli_carabayar_getdata()` → `GET .../data` 
## Views to port (AdminLTE → Blade)

- `laporan_poli_carabayar` → `resources/views/interop/laporanrekap/laporan_poli_carabayar.blade.php`

## Routes (define explicit + named)

```php
// routes/interop.php
Route::prefix('laporanrekap')->name('laporanrekap.')->middleware(['auth'/*, 'menu:<id>'*/])->group(function () {
    Route::get('/', [LaporanrekapController::class, 'index'])->name('index');
    // Route::get('/data', [LaporanrekapController::class, 'data'])->name('data'); // DataTables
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
