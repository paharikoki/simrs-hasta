# Module: Warning / Access Denied

> **Phase 1** · domain `foundation` · legacy controller `Warning.php`
> Source of truth for conventions: `../AGENTS.md`, `../06-conventions.md`. Build order: `../03-migration-strategy.md`.

## At a glance

| Metric | Value |
|--------|-------|
| Legacy LOC | 10 |
| Legacy public methods | 1 |
| Legacy views | 1 |
| Menu IDs | _(none extracted — verify in source)_ |
| Risk / split | low — single controller OK |

## Tables touched (extracted — verify & complete from source)

_(see methods / verify in source)_

> Confirm each table's connection in `../04-database.md` (`mysql` / `antrian` / `farmasi` / `genlogs`)
> and create Eloquent models with `$connection`, `$table`, `$primaryKey`, casts.

## Permissions

Gate every route with `menu:<id>` middleware + a `WarningPolicy` verb. Menu IDs: _(none extracted — verify in source)_.
See `../05-auth-and-rbac.md`.

## Actions → methods map (port each)

Every legacy public method needs a Laravel equivalent or an explicit "obsolete" note.

- `alert()` → `// TODO map to action`

## Views to port (AdminLTE → Blade)

- `warning_view` → `resources/views/foundation/warning/warning.blade.php`

## Routes (define explicit + named)

```php
// routes/foundation.php
Route::prefix('warning')->name('warning.')->middleware(['auth'/*, 'menu:<id>'*/])->group(function () {
    Route::get('/', [WarningController::class, 'index'])->name('index');
    // Route::get('/data', [WarningController::class, 'data'])->name('data'); // DataTables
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
