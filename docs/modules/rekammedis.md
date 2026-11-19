# Module: Rekam Medis (medical records)

> **Phase 4** · domain `outpatient` · legacy controller `Rekammedis.php`
> Source of truth for conventions: `../AGENTS.md`, `../06-conventions.md`. Build order: `../03-migration-strategy.md`.

## At a glance

| Metric | Value |
|--------|-------|
| Legacy LOC | 1972 |
| Legacy public methods | 51 |
| Legacy views | 15 |
| Menu IDs | 208, 357, 358, 687, 688, 692, 693, 694, 724, 730, 741 |
| Risk / split | **HIGH — split into multiple thin controllers** |

## Tables touched (extracted — verify & complete from source)

`employees`, `t_koding`

> Confirm each table's connection in `../04-database.md` (`mysql` / `antrian` / `farmasi` / `genlogs`)
> and create Eloquent models with `$connection`, `$table`, `$primaryKey`, casts.

## Permissions

Gate every route with `menu:<id>` middleware + a `RekammedisPolicy` verb. Menu IDs: 208, 357, 358, 687, 688, 692, 693, 694, 724, 730, 741.
See `../05-auth-and-rbac.md`.

## Proposed controller split (HIGH risk — 51 methods)

This legacy controller is too large for one Laravel controller. Split by sub-feature, e.g.:

- `RekammedisController` — index/landing + shared list screens
- `Rekammedis<SubFeature>Controller` — group the write actions below by domain concern
- Move all SQL/business logic into `App\Services\Outpatient\*` (transactions).

> Fill in the concrete split after reading the legacy methods. Group writes that touch the same
> table-set into one controller + service.
## Actions → methods map (port each)

Every legacy public method needs a Laravel equivalent or an explicit "obsolete" note.

- `index()` → `// TODO map to action`
- `laporaninternal()` → `// TODO map to action`
- `lap_pengunjung()` → `// TODO map to action`
- `pengunjungrs_getdata()` → `// TODO map to action`
- `lap_kunjungan()` → `// TODO map to action`
- `kunjunganrajal_getdata()` → `// TODO map to action`
- `lap_kunjungan_gd()` → `// TODO map to action`
- `kunjungangd_getdata()` → `// TODO map to action`
- `lap_masuk_ranap()` → `// TODO map to action`
- `lap_masuk_ranap_getdata()` → `// TODO map to action`
- `lap_keluar_ranap()` → `// TODO map to action`
- `lap_keluar_ranap_getdata()` → `// TODO map to action`
- `sensus_harian()` → `// TODO map to action`
- `sensusharian_getdata()` → `// TODO map to action`
- `print_sensus_harian()` → `// TODO map to action`
- `carabayar_getdata()` → `// TODO map to action`
- `laporaneksternal()` → `// TODO map to action`
- `koding_rajal()` → `// TODO map to action`
- `koding_ranap()` → `// TODO map to action`
- `getKoding()` → `// TODO map to action`
- `saveKoding()` → `// TODO map to action`
- `message()` → `// TODO map to action`
- `autocomplete_diagnosis()` → `// TODO map to action`
- `autocomplete_prosedur()` → `// TODO map to action`
- `linkAsesmen()` → `// TODO map to action`
- `koding_data()` → `// TODO map to action`
- `diagnosa_medis()` → `// TODO map to action`
- `get_diagnosa_medis()` → `// TODO map to action`
- `lap_per_carabayar()` → `// TODO map to action`
- `rekap_poli_carabayar_data()` → `// TODO map to action`
- `print_cara_bayar()` → `// TODO map to action`
- `rl3_indikator_pelayanan()` → `// TODO map to action`
- `rl3_indikator_pelayanan()` → `// TODO map to action`
- `rl3_indikator_pelayanan()` → `// TODO map to action`
- `rl3_indikator_pelayanan()` → `// TODO map to action`
- `rl3_indikator_pelayanan()` → `// TODO map to action`
- `rl3_indikator_pelayanan()` → `// TODO map to action`
- `rl3_indikator_pelayanan()` → `// TODO map to action`
- `rl3_indikator_pelayanan()` → `// TODO map to action`
- `rl3_indikator_pelayanan()` → `// TODO map to action`
- `rl3_indikator_pelayanan()` → `// TODO map to action`
- `rl3_indikator_pelayanan()` → `// TODO map to action`
- `rl3_indikator_pelayanan()` → `// TODO map to action`
- `rl3_indikator_pelayanan()` → `// TODO map to action`
- `rl3_indikator_pelayanan()` → `// TODO map to action`
- `rl3_indikator_pelayanan()` → `// TODO map to action`
- `rl3_indikator_pelayanan()` → `// TODO map to action`
- `rl3_indikator_pelayanan()` → `// TODO map to action`
- `rl3_indikator_pelayanan()` → `// TODO map to action`
- `rl3_indikator_pelayanan()` → `// TODO map to action`

## DataTables endpoints (server-side)

These legacy methods return `{draw, recordsTotal, recordsFiltered, data}` — port via `DataTableService` (`../06-conventions.md` §3):

- `pengunjungrs_getdata()` → `GET .../data` 
- `kunjunganrajal_getdata()` → `GET .../data` 
- `kunjungangd_getdata()` → `GET .../data` 
- `lap_masuk_ranap_getdata()` → `GET .../data` 
- `lap_keluar_ranap_getdata()` → `GET .../data` 
- `sensusharian_getdata()` → `GET .../data` 
- `carabayar_getdata()` → `GET .../data` 
## Write actions (need FormRequest + Policy + Service + transaction)

- `saveKoding()`
## Views to port (AdminLTE → Blade)

- `RL3/rl3_indikator_pelayanan_view` → `resources/views/outpatient/rekammedis/RL3_rl3_indikator_pelayanan.blade.php`
- `diagnosa_medis_view` → `resources/views/outpatient/rekammedis/diagnosa_medis.blade.php`
- `koding_form_view` → `resources/views/outpatient/rekammedis/koding_form.blade.php`
- `koding_view` → `resources/views/outpatient/rekammedis/koding.blade.php`
- `kunjungangd_view` → `resources/views/outpatient/rekammedis/kunjungangd.blade.php`
- `kunjunganrajal_view` → `resources/views/outpatient/rekammedis/kunjunganrajal.blade.php`
- `lap_keluar_ranap_view` → `resources/views/outpatient/rekammedis/lap_keluar_ranap.blade.php`
- `lap_masuk_ranap_view` → `resources/views/outpatient/rekammedis/lap_masuk_ranap.blade.php`
- `lapeksternal_view` → `resources/views/outpatient/rekammedis/lapeksternal.blade.php`
- `lapinternal_view` → `resources/views/outpatient/rekammedis/lapinternal.blade.php`
- `laporan_ringkas_carabayar` → `resources/views/outpatient/rekammedis/laporan_ringkas_carabayar.blade.php`
- `pengunjung_view` → `resources/views/outpatient/rekammedis/pengunjung.blade.php`
- `print/print_cara_bayar` → `resources/views/outpatient/rekammedis/print_print_cara_bayar.blade.php`
- `print/print_sensus_harian` → `resources/views/outpatient/rekammedis/print_print_sensus_harian.blade.php`
- `sensus_harian_view` → `resources/views/outpatient/rekammedis/sensus_harian.blade.php`

## Routes (define explicit + named)

```php
// routes/outpatient.php
Route::prefix('rekammedis')->name('rekammedis.')->middleware(['auth'/*, 'menu:<id>'*/])->group(function () {
    Route::get('/', [RekammedisController::class, 'index'])->name('index');
    // Route::get('/data', [RekammedisController::class, 'data'])->name('data'); // DataTables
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
