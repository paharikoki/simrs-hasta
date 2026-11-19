# Module: Laboratorium

> **Phase 6** · domain `diagnostics` · legacy controller `Laboratorium.php`
> Source of truth for conventions: `../AGENTS.md`, `../06-conventions.md`. Build order: `../03-migration-strategy.md`.

## At a glance

| Metric | Value |
|--------|-------|
| Legacy LOC | 1665 |
| Legacy public methods | 49 |
| Legacy views | 18 |
| Menu IDs | 177, 178, 196, 244, 360, 586, 599, 639, 640 |
| Risk / split | **HIGH — split into multiple thin controllers** |

## Tables touched (extracted — verify & complete from source)

`t_billing`, `t_billing_detail`, `t_orderlab`, `t_orderlab_file`, `t_orderpa`, `t_orderpa_file`

> Confirm each table's connection in `../04-database.md` (`mysql` / `antrian` / `farmasi` / `genlogs`)
> and create Eloquent models with `$connection`, `$table`, `$primaryKey`, casts.

## Permissions

Gate every route with `menu:<id>` middleware + a `LaboratoriumPolicy` verb. Menu IDs: 177, 178, 196, 244, 360, 586, 599, 639, 640.
See `../05-auth-and-rbac.md`.

## Proposed controller split (HIGH risk — 49 methods)

This legacy controller is too large for one Laravel controller. Split by sub-feature, e.g.:

- `LaboratoriumController` — index/landing + shared list screens
- `Laboratorium<SubFeature>Controller` — group the write actions below by domain concern
- Move all SQL/business logic into `App\Services\Diagnostics\*` (transactions).

> Fill in the concrete split after reading the legacy methods. Group writes that touch the same
> table-set into one controller + service.
## Actions → methods map (port each)

Every legacy public method needs a Laravel equivalent or an explicit "obsolete" note.

- `index()` → `// TODO map to action`
- `orderdaripendaftaran()` → `// TODO map to action`
- `listorderlab()` → `// TODO map to action`
- `formorder()` → `// TODO map to action`
- `save_addorderlab()` → `// TODO map to action`
- `save_periksalab()` → `// TODO map to action`
- `batal_order_all()` → `// TODO map to action`
- `batal_order()` → `// TODO map to action`
- `listpemeriksaanlab()` → `// TODO map to action`
- `hasillab()` → `// TODO map to action`
- `do_upload()` → `// TODO map to action`
- `progress_upload()` → `// TODO map to action`
- `del_filelab()` → `// TODO map to action`
- `save_hasil_lab()` → `// TODO map to action`
- `del_hasillab()` → `// TODO map to action`
- `listorderpa_sito()` → `// TODO map to action`
- `formorderpa_sito()` → `// TODO map to action`
- `save_addorderpa_sito()` → `// TODO map to action`
- `save_periksapa_sito()` → `// TODO map to action`
- `batal_order_all_pa()` → `// TODO map to action`
- `batal_order_pa()` → `// TODO map to action`
- `listpemeriksaanpa_sito()` → `// TODO map to action`
- `hasilpa_sito()` → `// TODO map to action`
- `do_upload_pasito()` → `// TODO map to action`
- `progress_upload_pa()` → `// TODO map to action`
- `del_filepa()` → `// TODO map to action`
- `save_hasil_pasito()` → `// TODO map to action`
- `hapus_hasilpa()` → `// TODO map to action`
- `listorderpa_histo()` → `// TODO map to action`
- `formorderpa_histo()` → `// TODO map to action`
- `save_addorderpa_histo()` → `// TODO map to action`
- `save_periksapa_histo()` → `// TODO map to action`
- `batal_order_all_pa_histo()` → `// TODO map to action`
- `batal_order_pa_histo()` → `// TODO map to action`
- `listpemeriksaanpa_histo()` → `// TODO map to action`
- `hasilpa_histo()` → `// TODO map to action`
- `do_upload_pahisto()` → `// TODO map to action`
- `progress_upload_pa_histo()` → `// TODO map to action`
- `del_filepa_histo()` → `// TODO map to action`
- `save_hasil_pahisto()` → `// TODO map to action`
- `laporan_kegiatan_lab()` → `// TODO map to action`
- `lapkegiatanlab_getdata()` → `// TODO map to action`
- `laporan_kegiatan_pa()` → `// TODO map to action`
- `lapkegiatanpa_getdata()` → `// TODO map to action`
- `cppt()` → `// TODO map to action`
- `order_keluar()` → `// TODO map to action`
- `tariflab_eksternal_getdata()` → `// TODO map to action`
- `save_order_keluar()` → `// TODO map to action`

## DataTables endpoints (server-side)

These legacy methods return `{draw, recordsTotal, recordsFiltered, data}` — port via `DataTableService` (`../06-conventions.md` §3):

- `lapkegiatanlab_getdata()` → `GET .../data` 
- `lapkegiatanpa_getdata()` → `GET .../data` 
- `tariflab_eksternal_getdata()` → `GET .../data` 
## Write actions (need FormRequest + Policy + Service + transaction)

- `save_addorderlab()`
- `save_periksalab()`
- `batal_order_all()`
- `batal_order()`
- `del_filelab()`
- `save_hasil_lab()`
- `del_hasillab()`
- `save_addorderpa_sito()`
- `save_periksapa_sito()`
- `batal_order_all_pa()`
- `batal_order_pa()`
- `del_filepa()`
- `save_hasil_pasito()`
- `hapus_hasilpa()`
- `save_addorderpa_histo()`
- `save_periksapa_histo()`
- `batal_order_all_pa_histo()`
- `batal_order_pa_histo()`
- `del_filepa_histo()`
- `save_hasil_pahisto()`
- `save_order_keluar()`
## Views to port (AdminLTE → Blade)

- `cppt_view` → `resources/views/diagnostics/laboratorium/cppt.blade.php`
- `formorder_lab_view` → `resources/views/diagnostics/laboratorium/formorder_lab.blade.php`
- `formorder_pa_histo_view` → `resources/views/diagnostics/laboratorium/formorder_pa_histo.blade.php`
- `formorder_pa_sito_view` → `resources/views/diagnostics/laboratorium/formorder_pa_sito.blade.php`
- `hasilpemeriksaan_pahisto_view` → `resources/views/diagnostics/laboratorium/hasilpemeriksaan_pahisto.blade.php`
- `hasilpemeriksaan_pasito_view` → `resources/views/diagnostics/laboratorium/hasilpemeriksaan_pasito.blade.php`
- `hasilpemeriksaan_view` → `resources/views/diagnostics/laboratorium/hasilpemeriksaan.blade.php`
- `lap_kegiatanlayanan_pa_view` → `resources/views/diagnostics/laboratorium/lap_kegiatanlayanan_pa.blade.php`
- `lap_kegiatanlayanan_view` → `resources/views/diagnostics/laboratorium/lap_kegiatanlayanan.blade.php`
- `order_dari_pendaftaran_view` → `resources/views/diagnostics/laboratorium/order_dari_pendaftaran.blade.php`
- `order_keluar_view` → `resources/views/diagnostics/laboratorium/order_keluar.blade.php`
- `order_lab_view` → `resources/views/diagnostics/laboratorium/order_lab.blade.php`
- `order_pa_histo_view` → `resources/views/diagnostics/laboratorium/order_pa_histo.blade.php`
- `order_pa_sito_view` → `resources/views/diagnostics/laboratorium/order_pa_sito.blade.php`
- `pemeriksaan_lab_view` → `resources/views/diagnostics/laboratorium/pemeriksaan_lab.blade.php`
- `pemeriksaan_pa_histo_view` → `resources/views/diagnostics/laboratorium/pemeriksaan_pa_histo.blade.php`
- `pemeriksaan_pa_sito_view` → `resources/views/diagnostics/laboratorium/pemeriksaan_pa_sito.blade.php`
- `progress_upload` → `resources/views/diagnostics/laboratorium/progress_upload.blade.php`

## Routes (define explicit + named)

```php
// routes/diagnostics.php
Route::prefix('laboratorium')->name('laboratorium.')->middleware(['auth'/*, 'menu:<id>'*/])->group(function () {
    Route::get('/', [LaboratoriumController::class, 'index'])->name('index');
    // Route::get('/data', [LaboratoriumController::class, 'data'])->name('data'); // DataTables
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
