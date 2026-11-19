# Module: Login & Authentication

> **Phase 1** · domain `foundation` · legacy controller `Login.php`
> Source of truth for conventions: `../AGENTS.md`, `../06-conventions.md`. Build order: `../03-migration-strategy.md`.

## At a glance

| Metric | Value |
|--------|-------|
| Legacy LOC | 115 |
| Legacy public methods | 8 |
| Legacy views | 2 |
| Menu IDs | _(none extracted — verify in source)_ |
| Risk / split | low — single controller OK |

## Tables touched (extracted — verify & complete from source)

_(see methods / verify in source)_

> Confirm each table's connection in `../04-database.md` (`mysql` / `antrian` / `farmasi` / `genlogs`)
> and create Eloquent models with `$connection`, `$table`, `$primaryKey`, casts.

## Permissions

Gate every route with `menu:<id>` middleware + a `LoginPolicy` verb. Menu IDs: _(none extracted — verify in source)_.
See `../05-auth-and-rbac.md`.

## Actions → methods map (port each)

Every legacy public method needs a Laravel equivalent or an explicit "obsolete" note.

- `index()` → `// TODO map to action`
- `process()` → `// TODO map to action`
- `logas()` → `// TODO map to action`
- `forgotpassword()` → `// TODO map to action`
- `logout()` → `// TODO map to action`
- `encpass()` → `// TODO map to action`
- `decpass()` → `// TODO map to action`

## Views to port (AdminLTE → Blade)

- `forgot_password_view` → `resources/views/foundation/login/forgot_password.blade.php`
- `login_view` → `resources/views/foundation/login/login.blade.php`

## Routes (define explicit + named)

```php
// routes/foundation.php
Route::prefix('login')->name('login.')->middleware(['auth'/*, 'menu:<id>'*/])->group(function () {
    Route::get('/', [LoginController::class, 'index'])->name('index');
    // Route::get('/data', [LoginController::class, 'data'])->name('data'); // DataTables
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
