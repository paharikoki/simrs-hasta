# Module: Radiologi

> **Phase 6** · domain `diagnostics` · legacy controller `Radiologi.php`
> Source of truth for conventions: `../AGENTS.md`, `../06-conventions.md`. Build order: `../03-migration-strategy.md`.

## At a glance

| Metric | Value |
|--------|-------|
| Legacy LOC | 758 |
| Legacy public methods | 26 |
| Legacy views | 10 |
| Menu IDs | 186, 187, 197, 243, 361 |
| Risk / split | low — single controller OK |

## Tables touched (extracted — verify & complete from source)

`t_billing`, `t_billing_detail`, `t_orderrad_file`, `t_radiologi`

> Confirm each table's connection in `../04-database.md` (`mysql` / `antrian` / `farmasi` / `genlogs`)
> and create Eloquent models with `$connection`, `$table`, `$primaryKey`, casts.

## Permissions

Gate every route with `menu:<id>` middleware + a `RadiologiPolicy` verb. Menu IDs: 186, 187, 197, 243, 361.
See `../05-auth-and-rbac.md`.

## Actions → methods map (port each)

Every legacy public method needs a Laravel equivalent or an explicit "obsolete" note.

- `index()` → `// TODO map to action`
- `orderdaripendaftaran()` → `// TODO map to action`
- `listorderradiologi()` → `// TODO map to action`
- `formorder()` → `// TODO map to action`
- `save_addorderrad()` → `// TODO map to action`
- `save_periksarad()` → `// TODO map to action`
- `batal_order_all()` → `// TODO map to action`
- `batal_order()` → `// TODO map to action`
- `save_hasil_expertise()` → `// TODO map to action`
- `hapus_expertise()` → `// TODO map to action`
- `listpemeriksaanradiologi()` → `// TODO map to action`
- `hasilrad()` → `// TODO map to action`
- `do_upload()` → `// TODO map to action`
- `progress_upload()` → `// TODO map to action`
- `del_filerad()` → `// TODO map to action`
- `laporankegiatanlayanan()` → `// TODO map to action`
- `cppt()` → `// TODO map to action`
- `template_expertise()` → `// TODO map to action`
- `browse_tpl_expertise()` → `// TODO map to action`
- `tpl_expertise_getdata()` → `// TODO map to action`
- `tpl_expertise_save()` → `// TODO map to action`
- `tpl_expertise_del()` → `// TODO map to action`
- `order_keluar()` → `// TODO map to action`
- `tarifrad_eksternal_getdata()` → `// TODO map to action`
- `save_order_keluar()` → `// TODO map to action`

## DataTables endpoints (server-side)

These legacy methods return `{draw, recordsTotal, recordsFiltered, data}` — port via `DataTableService` (`../06-conventions.md` §3):

- `tpl_expertise_getdata()` → `GET .../data` 
- `tarifrad_eksternal_getdata()` → `GET .../data` 
## Write actions (need FormRequest + Policy + Service + transaction)

- `save_addorderrad()`
- `save_periksarad()`
- `batal_order_all()`
- `batal_order()`
- `save_hasil_expertise()`
- `hapus_expertise()`
- `del_filerad()`
- `tpl_expertise_save()`
- `tpl_expertise_del()`
- `save_order_keluar()`
## Views to port (AdminLTE → Blade)

- `browse_tplexp_view` → `resources/views/diagnostics/radiologi/browse_tplexp.blade.php`
- `cppt_view` → `resources/views/diagnostics/radiologi/cppt.blade.php`
- `formorder_rad_view` → `resources/views/diagnostics/radiologi/formorder_rad.blade.php`
- `hasilpemeriksaan_view` → `resources/views/diagnostics/radiologi/hasilpemeriksaan.blade.php`
- `lap_kegiatanlayanan_view` → `resources/views/diagnostics/radiologi/lap_kegiatanlayanan.blade.php`
- `order_dari_pendaftaran_view` → `resources/views/diagnostics/radiologi/order_dari_pendaftaran.blade.php`
- `order_keluar_view` → `resources/views/diagnostics/radiologi/order_keluar.blade.php`
- `order_rad_view` → `resources/views/diagnostics/radiologi/order_rad.blade.php`
- `pemeriksaan_rad_view` → `resources/views/diagnostics/radiologi/pemeriksaan_rad.blade.php`
- `progress_upload` → `resources/views/diagnostics/radiologi/progress_upload.blade.php`

## Routes (define explicit + named)

```php
// routes/diagnostics.php
Route::prefix('radiologi')->name('radiologi.')->middleware(['auth'/*, 'menu:<id>'*/])->group(function () {
    Route::get('/', [RadiologiController::class, 'index'])->name('index');
    // Route::get('/data', [RadiologiController::class, 'data'])->name('data'); // DataTables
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
