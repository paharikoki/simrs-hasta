# Module: SatuSehat

> **Phase 10** · domain `interop` · legacy controller `Satusehat.php`
> Source of truth for conventions: `../AGENTS.md`, `../06-conventions.md`. Build order: `../03-migration-strategy.md`.

## At a glance

| Metric | Value |
|--------|-------|
| Legacy LOC | 59 |
| Legacy public methods | 4 |
| Legacy views | 2 |
| Menu IDs | 501, 502 |
| Risk / split | low — single controller OK |

## Tables touched (extracted — verify & complete from source)

_(see methods / verify in source)_

> Confirm each table's connection in `../04-database.md` (`mysql` / `antrian` / `farmasi` / `genlogs`)
> and create Eloquent models with `$connection`, `$table`, `$primaryKey`, casts.

## Permissions

Gate every route with `menu:<id>` middleware + a `SatusehatPolicy` verb. Menu IDs: 501, 502.
See `../05-auth-and-rbac.md`.

## Actions → methods map (port each)

Every legacy public method needs a Laravel equivalent or an explicit "obsolete" note.

- `index()` → `// TODO map to action`
- `datas()` → `// TODO map to action`
- `kyc()` → `// TODO map to action`

## Views to port (AdminLTE → Blade)

- `data_satusehat_view` → `resources/views/interop/satusehat/data_satusehat.blade.php`
- `kyc_view` → `resources/views/interop/satusehat/kyc.blade.php`

## Routes (define explicit + named)

```php
// routes/interop.php
Route::prefix('satusehat')->name('satusehat.')->middleware(['auth'/*, 'menu:<id>'*/])->group(function () {
    Route::get('/', [SatusehatController::class, 'index'])->name('index');
    // Route::get('/data', [SatusehatController::class, 'data'])->name('data'); // DataTables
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
