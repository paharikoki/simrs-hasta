# Module: OK Rajal (one-day care)

> **Phase 4** · domain `outpatient` · legacy controller `Okrajal.php`
> Source of truth for conventions: `../AGENTS.md`, `../06-conventions.md`. Build order: `../03-migration-strategy.md`.

## At a glance

| Metric | Value |
|--------|-------|
| Legacy LOC | 497 |
| Legacy public methods | 29 |
| Legacy views | 14 |
| Menu IDs | 193, 194, 601 |
| Risk / split | low — single controller OK |

## Tables touched (extracted — verify & complete from source)

_(see methods / verify in source)_

> Confirm each table's connection in `../04-database.md` (`mysql` / `antrian` / `farmasi` / `genlogs`)
> and create Eloquent models with `$connection`, `$table`, `$primaryKey`, casts.

## Permissions

Gate every route with `menu:<id>` middleware + a `OkrajalPolicy` verb. Menu IDs: 193, 194, 601.
See `../05-auth-and-rbac.md`.

## Actions → methods map (port each)

Every legacy public method needs a Laravel equivalent or an explicit "obsolete" note.

- `index()` → `// TODO map to action`
- `listorderok()` → `// TODO map to action`
- `pasien_getdata_orderok()` → `// TODO map to action`
- `proses_order_ok()` → `// TODO map to action`
- `batal_order_ok()` → `// TODO map to action`
- `rencanaok_rajal()` → `// TODO map to action`
- `save_setrencana_operasi()` → `// TODO map to action`
- `pasien_getdata_ok()` → `// TODO map to action`
- `dokter()` → `// TODO map to action`
- `asmedis_penandaan_lokasi()` → `// TODO map to action`
- `asmedis_pra_sedasi()` → `// TODO map to action`
- `save_asmedis_prasedasi()` → `// TODO map to action`
- `print_asmedis_prasedasi()` → `// TODO map to action`
- `asmedis_laporan_operasi()` → `// TODO map to action`
- `save_laporan_operasi()` → `// TODO map to action`
- `add_laporan_operasi()` → `// TODO map to action`
- `save_add_laporan_operasi()` → `// TODO map to action`
- `edit_laporan_operasi()` → `// TODO map to action`
- `batal_laporan_operasi()` → `// TODO map to action`
- `print_laporan_operasi()` → `// TODO map to action`
- `eresep()` → `// TODO map to action`
- `save_eresep()` → `// TODO map to action`
- `tindakanmedis()` → `// TODO map to action`
- `input_tindakan()` → `// TODO map to action`
- `riwayat_tindakan()` → `// TODO map to action`
- `penunjang_lainnya()` → `// TODO map to action`
- `save_penunjang_lainnya()` → `// TODO map to action`
- `penunjang_lainnya_del()` → `// TODO map to action`

## DataTables endpoints (server-side)

These legacy methods return `{draw, recordsTotal, recordsFiltered, data}` — port via `DataTableService` (`../06-conventions.md` §3):

- `pasien_getdata_orderok()` → `GET .../data` 
- `pasien_getdata_ok()` → `GET .../data` 
## Write actions (need FormRequest + Policy + Service + transaction)

- `proses_order_ok()`
- `batal_order_ok()`
- `save_setrencana_operasi()`
- `save_asmedis_prasedasi()`
- `save_laporan_operasi()`
- `save_add_laporan_operasi()`
- `batal_laporan_operasi()`
- `save_eresep()`
- `save_penunjang_lainnya()`
- `penunjang_lainnya_del()`
## Views to port (AdminLTE → Blade)

- `add_laporan_operasi_view` → `resources/views/outpatient/okrajal/add_laporan_operasi.blade.php`
- `asmedis_laporan_operasi_view` → `resources/views/outpatient/okrajal/asmedis_laporan_operasi.blade.php`
- `asmedis_penandaan_lokasi_view` → `resources/views/outpatient/okrajal/asmedis_penandaan_lokasi.blade.php`
- `asmedis_pra_sedasi_view` → `resources/views/outpatient/okrajal/asmedis_pra_sedasi.blade.php`
- `edit_laporan_operasi_view` → `resources/views/outpatient/okrajal/edit_laporan_operasi.blade.php`
- `eresep_view` → `resources/views/outpatient/okrajal/eresep.blade.php`
- `input_tindakan` → `resources/views/outpatient/okrajal/input_tindakan.blade.php`
- `order_operasi_view` → `resources/views/outpatient/okrajal/order_operasi.blade.php`
- `penunjang_lainnya_view` → `resources/views/outpatient/okrajal/penunjang_lainnya.blade.php`
- `prints/print_asmedis_prasedasi.php` → `resources/views/outpatient/okrajal/prints_print_asmedis_prasedasi.php.blade.php`
- `prints/print_laporan_operasi` → `resources/views/outpatient/okrajal/prints_print_laporan_operasi.blade.php`
- `proses_order_ok_view` → `resources/views/outpatient/okrajal/proses_order_ok.blade.php`
- `rencana_operasi_view` → `resources/views/outpatient/okrajal/rencana_operasi.blade.php`
- `riwayat_tindakan` → `resources/views/outpatient/okrajal/riwayat_tindakan.blade.php`

## Routes (define explicit + named)

```php
// routes/outpatient.php
Route::prefix('okrajal')->name('okrajal.')->middleware(['auth'/*, 'menu:<id>'*/])->group(function () {
    Route::get('/', [OkrajalController::class, 'index'])->name('index');
    // Route::get('/data', [OkrajalController::class, 'data'])->name('data'); // DataTables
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
