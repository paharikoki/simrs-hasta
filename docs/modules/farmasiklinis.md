# Module: Farmasi Klinis

> **Phase 7** · domain `pharmacy` · legacy controller `Farmasiklinis.php`
> Source of truth for conventions: `../AGENTS.md`, `../06-conventions.md`. Build order: `../03-migration-strategy.md`.

## At a glance

| Metric | Value |
|--------|-------|
| Legacy LOC | 354 |
| Legacy public methods | 24 |
| Legacy views | 2 |
| Menu IDs | 654 |
| Risk / split | low — single controller OK |

## Tables touched (extracted — verify & complete from source)

`t_cppt_ranap`, `t_cppt_tindakan`, `t_rekonsiliasi_obat`

> Confirm each table's connection in `../04-database.md` (`mysql` / `antrian` / `farmasi` / `genlogs`)
> and create Eloquent models with `$connection`, `$table`, `$primaryKey`, casts.

## Permissions

Gate every route with `menu:<id>` middleware + a `FarmasiklinisPolicy` verb. Menu IDs: 654.
See `../05-auth-and-rbac.md`.

## Actions → methods map (port each)

Every legacy public method needs a Laravel equivalent or an explicit "obsolete" note.

- `index()` → `// TODO map to action`
- `rawatinap()` → `// TODO map to action`
- `pasien_getdata_ranap()` → `// TODO map to action`
- `formklinis()` → `// TODO map to action`
- `save_formklinis()` → `// TODO map to action`
- `print_rekonsiliasi_obat()` → `// TODO map to action`
- `del_formklinis()` → `// TODO map to action`
- `edukasi_pasien()` → `// TODO map to action`
- `save_edukasi()` → `// TODO map to action`
- `print_edukasi()` → `// TODO map to action`
- `form_edukasi_detail()` → `// TODO map to action`
- `save_edukasi_detail()` → `// TODO map to action`
- `edukasi_detail_del()` → `// TODO map to action`
- `cppt()` → `// TODO map to action`
- `save_cppt()` → `// TODO map to action`
- `verifikasi_cppt_cek()` → `// TODO map to action`
- `cppt_hapus()` → `// TODO map to action`
- `cppt_tindakan_hapus()` → `// TODO map to action`
- `input_tindakan_keperawatan_save()` → `// TODO map to action`
- `edit_tindakan_keperawatan_save()` → `// TODO map to action`
- `input_review_cppt_save()` → `// TODO map to action`
- `edit_review_cppt_save()` → `// TODO map to action`
- `save_catatan_cppt()` → `// TODO map to action`

## DataTables endpoints (server-side)

These legacy methods return `{draw, recordsTotal, recordsFiltered, data}` — port via `DataTableService` (`../06-conventions.md` §3):

- `pasien_getdata_ranap()` → `GET .../data` 
## Write actions (need FormRequest + Policy + Service + transaction)

- `save_formklinis()`
- `del_formklinis()`
- `save_edukasi()`
- `save_edukasi_detail()`
- `edukasi_detail_del()`
- `save_cppt()`
- `cppt_hapus()`
- `cppt_tindakan_hapus()`
- `input_tindakan_keperawatan_save()`
- `edit_tindakan_keperawatan_save()`
- `input_review_cppt_save()`
- `edit_review_cppt_save()`
- `save_catatan_cppt()`
## Views to port (AdminLTE → Blade)

- `ranap/forms/edukasi` → `resources/views/pharmacy/farmasiklinis/ranap_forms_edukasi.blade.php`
- `ranap/prints/print_edukasi` → `resources/views/pharmacy/farmasiklinis/ranap_prints_print_edukasi.blade.php`

## Routes (define explicit + named)

```php
// routes/pharmacy.php
Route::prefix('farmasiklinis')->name('farmasiklinis.')->middleware(['auth'/*, 'menu:<id>'*/])->group(function () {
    Route::get('/', [FarmasiklinisController::class, 'index'])->name('index');
    // Route::get('/data', [FarmasiklinisController::class, 'data'])->name('data'); // DataTables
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
