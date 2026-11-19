# Module: PPI (infection control)

> **Phase 5** · domain `inpatient` · legacy controller `Ppi.php`
> Source of truth for conventions: `../AGENTS.md`, `../06-conventions.md`. Build order: `../03-migration-strategy.md`.

## At a glance

| Metric | Value |
|--------|-------|
| Legacy LOC | 380 |
| Legacy public methods | 6 |
| Legacy views | 2 |
| Menu IDs | 579, 581 |
| Risk / split | low — single controller OK |

## Tables touched (extracted — verify & complete from source)

`t_ppi a`

> Confirm each table's connection in `../04-database.md` (`mysql` / `antrian` / `farmasi` / `genlogs`)
> and create Eloquent models with `$connection`, `$table`, `$primaryKey`, casts.

## Permissions

Gate every route with `menu:<id>` middleware + a `PpiPolicy` verb. Menu IDs: 579, 581.
See `../05-auth-and-rbac.md`.

## Actions → methods map (port each)

Every legacy public method needs a Laravel equivalent or an explicit "obsolete" note.

- `index()` → `// TODO map to action`
- `laphais_ruangan()` → `// TODO map to action`
- `get_data_laphais_ruangan()` → `// TODO map to action`
- `lap_jenis()` → `// TODO map to action`
- `get_data_laphais_jenis()` → `// TODO map to action`

## Views to port (AdminLTE → Blade)

- `ppi/lap_hais_view` → `resources/views/inpatient/ppi/ppi_lap_hais.blade.php`
- `ppi/lap_jenis_view` → `resources/views/inpatient/ppi/ppi_lap_jenis.blade.php`

## Routes (define explicit + named)

```php
// routes/inpatient.php
Route::prefix('ppi')->name('ppi.')->middleware(['auth'/*, 'menu:<id>'*/])->group(function () {
    Route::get('/', [PpiController::class, 'index'])->name('index');
    // Route::get('/data', [PpiController::class, 'data'])->name('data'); // DataTables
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
