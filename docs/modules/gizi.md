# Module: Gizi (nutrition)

> **Phase 5** · domain `inpatient` · legacy controller `Gizi.php`
> Source of truth for conventions: `../AGENTS.md`, `../06-conventions.md`. Build order: `../03-migration-strategy.md`.

## At a glance

| Metric | Value |
|--------|-------|
| Legacy LOC | 320 |
| Legacy public methods | 15 |
| Legacy views | 2 |
| Menu IDs | 251, 354, 355 |
| Risk / split | low — single controller OK |

## Tables touched (extracted — verify & complete from source)

`t_asuhan_gizi`

> Confirm each table's connection in `../04-database.md` (`mysql` / `antrian` / `farmasi` / `genlogs`)
> and create Eloquent models with `$connection`, `$table`, `$primaryKey`, casts.

## Permissions

Gate every route with `menu:<id>` middleware + a `GiziPolicy` verb. Menu IDs: 251, 354, 355.
See `../05-auth-and-rbac.md`.

## Actions → methods map (port each)

Every legacy public method needs a Laravel equivalent or an explicit "obsolete" note.

- `index()` → `// TODO map to action`
- `rawatjalan()` → `// TODO map to action`
- `pasien_getdata_rajal()` → `// TODO map to action`
- `asuhan_gizi()` → `// TODO map to action`
- `save_asuhan_gizi_rajal()` → `// TODO map to action`
- `print_asuhan_gizi()` → `// TODO map to action`
- `edukasi_pasien()` → `// TODO map to action`
- `save_edukasi()` → `// TODO map to action`
- `print_edukasi()` → `// TODO map to action`
- `form_edukasi_detail()` → `// TODO map to action`
- `save_edukasi_detail()` → `// TODO map to action`
- `edukasi_detail_del()` → `// TODO map to action`
- `listorderdiet()` → `// TODO map to action`
- `print_makanan_diet()` → `// TODO map to action`

## DataTables endpoints (server-side)

These legacy methods return `{draw, recordsTotal, recordsFiltered, data}` — port via `DataTableService` (`../06-conventions.md` §3):

- `pasien_getdata_rajal()` → `GET .../data` 
## Write actions (need FormRequest + Policy + Service + transaction)

- `save_asuhan_gizi_rajal()`
- `save_edukasi()`
- `save_edukasi_detail()`
- `edukasi_detail_del()`
## Views to port (AdminLTE → Blade)

- `rajal/forms/edukasi` → `resources/views/inpatient/gizi/rajal_forms_edukasi.blade.php`
- `rajal/prints/print_edukasi` → `resources/views/inpatient/gizi/rajal_prints_print_edukasi.blade.php`

## Routes (define explicit + named)

```php
// routes/inpatient.php
Route::prefix('gizi')->name('gizi.')->middleware(['auth'/*, 'menu:<id>'*/])->group(function () {
    Route::get('/', [GiziController::class, 'index'])->name('index');
    // Route::get('/data', [GiziController::class, 'data'])->name('data'); // DataTables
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
