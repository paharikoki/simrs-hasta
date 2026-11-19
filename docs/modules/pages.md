# Module: Static Pages

> **Phase 1** · domain `foundation` · legacy controller `Pages.php`
> Source of truth for conventions: `../AGENTS.md`, `../06-conventions.md`. Build order: `../03-migration-strategy.md`.

## At a glance

| Metric | Value |
|--------|-------|
| Legacy LOC | 119 |
| Legacy public methods | 7 |
| Legacy views | 4 |
| Menu IDs | _(none extracted — verify in source)_ |
| Risk / split | low — single controller OK |

## Tables touched (extracted — verify & complete from source)

_(see methods / verify in source)_

> Confirm each table's connection in `../04-database.md` (`mysql` / `antrian` / `farmasi` / `genlogs`)
> and create Eloquent models with `$connection`, `$table`, `$primaryKey`, casts.

## Permissions

Gate every route with `menu:<id>` middleware + a `PagesPolicy` verb. Menu IDs: _(none extracted — verify in source)_.
See `../05-auth-and-rbac.md`.

## Actions → methods map (port each)

Every legacy public method needs a Laravel equivalent or an explicit "obsolete" note.

- `dt()` → `// TODO map to action`
- `users_getdata()` → `// TODO map to action`
- `dt_filter()` → `// TODO map to action`
- `desa_getdata()` → `// TODO map to action`
- `dt_sticky()` → `// TODO map to action`
- `login()` → `// TODO map to action`

## DataTables endpoints (server-side)

These legacy methods return `{draw, recordsTotal, recordsFiltered, data}` — port via `DataTableService` (`../06-conventions.md` §3):

- `users_getdata()` → `GET .../data` 
- `desa_getdata()` → `GET .../data` 
## Views to port (AdminLTE → Blade)

- `login_view` → `resources/views/foundation/pages/login.blade.php`
- `pages/dt_filter_view` → `resources/views/foundation/pages/pages_dt_filter.blade.php`
- `pages/dt_sticky_view` → `resources/views/foundation/pages/pages_dt_sticky.blade.php`
- `pages/dt_view` → `resources/views/foundation/pages/pages_dt.blade.php`

## Routes (define explicit + named)

```php
// routes/foundation.php
Route::prefix('pages')->name('pages.')->middleware(['auth'/*, 'menu:<id>'*/])->group(function () {
    Route::get('/', [PagesController::class, 'index'])->name('index');
    // Route::get('/data', [PagesController::class, 'data'])->name('data'); // DataTables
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
