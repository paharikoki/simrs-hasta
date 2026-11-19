# Module: Dashboard

> **Phase 1** · domain `foundation` · legacy controller `Dashboard.php`
> Source of truth for conventions: `../AGENTS.md`, `../06-conventions.md`. Build order: `../03-migration-strategy.md`.

## At a glance

| Metric | Value |
|--------|-------|
| Legacy LOC | 116 |
| Legacy public methods | 7 |
| Legacy views | 4 |
| Menu IDs | 379, 381, 382, 383 |
| Risk / split | low — single controller OK |

## Tables touched (extracted — verify & complete from source)

_(see methods / verify in source)_

> Confirm each table's connection in `../04-database.md` (`mysql` / `antrian` / `farmasi` / `genlogs`)
> and create Eloquent models with `$connection`, `$table`, `$primaryKey`, casts.

## Permissions

Gate every route with `menu:<id>` middleware + a `DashboardPolicy` verb. Menu IDs: 379, 381, 382, 383.
See `../05-auth-and-rbac.md`.

## Actions → methods map (port each)

Every legacy public method needs a Laravel equivalent or an explicit "obsolete" note.

- `index()` → `// TODO map to action`
- `rajal()` → `// TODO map to action`
- `ranap()` → `// TODO map to action`
- `aplikasi()` → `// TODO map to action`
- `display_bed()` → `// TODO map to action`
- `get_rooms_data_ajax()` → `// TODO map to action`

## Views to port (AdminLTE → Blade)

- `aplikasi_view` → `resources/views/foundation/dashboard/aplikasi.blade.php`
- `display_bed_view` → `resources/views/foundation/dashboard/display_bed.blade.php`
- `rajal_view` → `resources/views/foundation/dashboard/rajal.blade.php`
- `ranap_view` → `resources/views/foundation/dashboard/ranap.blade.php`

## Routes (define explicit + named)

```php
// routes/foundation.php
Route::prefix('dashboard')->name('dashboard.')->middleware(['auth'/*, 'menu:<id>'*/])->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('index');
    // Route::get('/data', [DashboardController::class, 'data'])->name('data'); // DataTables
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
