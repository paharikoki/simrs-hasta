# Module: My Profile

> **Phase 1** · domain `foundation` · legacy controller `Myprofile.php`
> Source of truth for conventions: `../AGENTS.md`, `../06-conventions.md`. Build order: `../03-migration-strategy.md`.

## At a glance

| Metric | Value |
|--------|-------|
| Legacy LOC | 204 |
| Legacy public methods | 6 |
| Legacy views | 1 |
| Menu IDs | 0 |
| Risk / split | low — single controller OK |

## Tables touched (extracted — verify & complete from source)

_(see methods / verify in source)_

> Confirm each table's connection in `../04-database.md` (`mysql` / `antrian` / `farmasi` / `genlogs`)
> and create Eloquent models with `$connection`, `$table`, `$primaryKey`, casts.

## Permissions

Gate every route with `menu:<id>` middleware + a `MyprofilePolicy` verb. Menu IDs: 0.
See `../05-auth-and-rbac.md`.

## Actions → methods map (port each)

Every legacy public method needs a Laravel equivalent or an explicit "obsolete" note.

- `index()` → `// TODO map to action`
- `myprofile_content()` → `// TODO map to action`
- `profile_save()` → `// TODO map to action`
- `password_save()` → `// TODO map to action`
- `password_check()` → `// TODO map to action`

## Write actions (need FormRequest + Policy + Service + transaction)

- `profile_save()`
- `password_save()`
## Views to port (AdminLTE → Blade)

- `myprofile_view` → `resources/views/foundation/myprofile/myprofile.blade.php`

## Routes (define explicit + named)

```php
// routes/foundation.php
Route::prefix('myprofile')->name('myprofile.')->middleware(['auth'/*, 'menu:<id>'*/])->group(function () {
    Route::get('/', [MyprofileController::class, 'index'])->name('index');
    // Route::get('/data', [MyprofileController::class, 'data'])->name('data'); // DataTables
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
