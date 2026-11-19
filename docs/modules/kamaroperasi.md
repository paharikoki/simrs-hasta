# Module: Kamar Operasi (operating theatre)

> **Phase 5** · domain `inpatient` · legacy controller `Kamaroperasi.php`
> Source of truth for conventions: `../AGENTS.md`, `../06-conventions.md`. Build order: `../03-migration-strategy.md`.

## At a glance

| Metric | Value |
|--------|-------|
| Legacy LOC | 1172 |
| Legacy public methods | 88 |
| Legacy views | 50 |
| Menu IDs | 193, 194, 602 |
| Risk / split | **HIGH — split into multiple thin controllers** |

## Tables touched (extracted — verify & complete from source)

`t_cppt_ranap`, `t_cppt_tindakan`

> Confirm each table's connection in `../04-database.md` (`mysql` / `antrian` / `farmasi` / `genlogs`)
> and create Eloquent models with `$connection`, `$table`, `$primaryKey`, casts.

## Permissions

Gate every route with `menu:<id>` middleware + a `KamaroperasiPolicy` verb. Menu IDs: 193, 194, 602.
See `../05-auth-and-rbac.md`.

## Proposed controller split (HIGH risk — 88 methods)

This legacy controller is too large for one Laravel controller. Split by sub-feature, e.g.:

- `KamaroperasiController` — index/landing + shared list screens
- `Kamaroperasi<SubFeature>Controller` — group the write actions below by domain concern
- Move all SQL/business logic into `App\Services\Inpatient\*` (transactions).

> Fill in the concrete split after reading the legacy methods. Group writes that touch the same
> table-set into one controller + service.
## Actions → methods map (port each)

Every legacy public method needs a Laravel equivalent or an explicit "obsolete" note.

- `index()` → `// TODO map to action`
- `listorderok()` → `// TODO map to action`
- `pasien_getdata_orderok()` → `// TODO map to action`
- `proses_order_ok()` → `// TODO map to action`
- `batal_order_ok()` → `// TODO map to action`
- `listrencanaoperasi()` → `// TODO map to action`
- `save_setrencana_operasi()` → `// TODO map to action`
- `pasien_getdata_ok()` → `// TODO map to action`
- `dokter()` → `// TODO map to action`
- `asmedis_prabedah()` → `// TODO map to action`
- `asmedis_penandaan_lokasi()` → `// TODO map to action`
- `asmedis_pra_anestesi()` → `// TODO map to action`
- `asmedis_pra_induksi()` → `// TODO map to action`
- `simpan_asmedis_prainduksi()` → `// TODO map to action`
- `asmedis_catatan_prainduksi()` → `// TODO map to action`
- `asmedis_pasca_anestesi()` → `// TODO map to action`
- `asmedis_pasca_sedasi()` → `// TODO map to action`
- `asmedis_anestesi_lokal()` → `// TODO map to action`
- `asmedis_pra_sedasi()` → `// TODO map to action`
- `save_asmedis_prasedasi()` → `// TODO map to action`
- `print_asmedis_prasedasi()` → `// TODO map to action`
- `asmedis_pemantauan_sedasi()` → `// TODO map to action`
- `asmedis_pemantauan_anestesi()` → `// TODO map to action`
- `asmedis_laporan_operasi()` → `// TODO map to action`
- `save_laporan_operasi()` → `// TODO map to action`
- `print_laporan_operasi()` → `// TODO map to action`
- `eresep()` → `// TODO map to action`
- `save_eresep()` → `// TODO map to action`
- `transfer_pasien()` → `// TODO map to action`
- `save_transfer_ranap()` → `// TODO map to action`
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
- `orderpenunjang()` → `// TODO map to action`
- `orderlab()` → `// TODO map to action`
- `save_order_lab()` → `// TODO map to action`
- `order_lab_print()` → `// TODO map to action`
- `order_lab_del()` → `// TODO map to action`
- `orderpa_sito()` → `// TODO map to action`
- `save_order_sito()` → `// TODO map to action`
- `orderpa_sito_print()` → `// TODO map to action`
- `orderpa_sito_del()` → `// TODO map to action`
- `orderpa_histo()` → `// TODO map to action`
- `save_order_histo()` → `// TODO map to action`
- `orderpa_histo_print()` → `// TODO map to action`
- `orderpa_histo_del()` → `// TODO map to action`
- `orderrad()` → `// TODO map to action`
- `save_order_rad()` → `// TODO map to action`
- `orderrad_print()` → `// TODO map to action`
- `order_rad_del()` → `// TODO map to action`
- `penunjang_lainnya()` → `// TODO map to action`
- `save_penunjang_lainnya()` → `// TODO map to action`
- `penunjang_lainnya_del()` → `// TODO map to action`
- `srtpersetujuantindakan()` → `// TODO map to action`
- `setuju_tindakan_dokter()` → `// TODO map to action`
- `setuju_anastesi_lokal()` → `// TODO map to action`
- `setuju_anastesi_regional()` → `// TODO map to action`
- `setuju_anastesi_general()` → `// TODO map to action`
- `setuju_sedasi()` → `// TODO map to action`
- `setuju_homecare()` → `// TODO map to action`
- `srtpenolakantindakan()` → `// TODO map to action`
- `tolak_tindakan_dokter()` → `// TODO map to action`
- `tolak_anastesi_lokal()` → `// TODO map to action`
- `tolak_resusitasi()` → `// TODO map to action`
- `tolak_anastesi_regional()` → `// TODO map to action`
- `tolak_anastesi_general()` → `// TODO map to action`
- `tolak_sedasi()` → `// TODO map to action`
- `srtketdokter()` → `// TODO map to action`
- `skd_sakit()` → `// TODO map to action`
- `skd_sehat()` → `// TODO map to action`
- `skd_selesai_isolasi()` → `// TODO map to action`
- `skd_ket_kontrol()` → `// TODO map to action`
- `skd_penyebab_kematian()` → `// TODO map to action`
- `tindakanmedis()` → `// TODO map to action`
- `input_tindakan()` → `// TODO map to action`
- `riwayat_tindakan()` → `// TODO map to action`
- `add_laporan_operasi()` → `// TODO map to action`
- `save_add_laporan_operasi()` → `// TODO map to action`
- `edit_laporan_operasi()` → `// TODO map to action`
- `batal_laporan_operasi()` → `// TODO map to action`

## DataTables endpoints (server-side)

These legacy methods return `{draw, recordsTotal, recordsFiltered, data}` — port via `DataTableService` (`../06-conventions.md` §3):

- `pasien_getdata_orderok()` → `GET .../data` 
- `pasien_getdata_ok()` → `GET .../data` 
## Write actions (need FormRequest + Policy + Service + transaction)

- `proses_order_ok()`
- `batal_order_ok()`
- `save_setrencana_operasi()`
- `simpan_asmedis_prainduksi()`
- `save_asmedis_prasedasi()`
- `save_laporan_operasi()`
- `save_eresep()`
- `save_transfer_ranap()`
- `save_cppt()`
- `cppt_hapus()`
- `cppt_tindakan_hapus()`
- `input_tindakan_keperawatan_save()`
- `edit_tindakan_keperawatan_save()`
- `input_review_cppt_save()`
- `edit_review_cppt_save()`
- `save_catatan_cppt()`
- `save_order_lab()`
- `order_lab_del()`
- `save_order_sito()`
- `orderpa_sito_del()`
- `save_order_histo()`
- `orderpa_histo_del()`
- `save_order_rad()`
- `order_rad_del()`
- `save_penunjang_lainnya()`
- `penunjang_lainnya_del()`
- `tolak_tindakan_dokter()`
- `tolak_anastesi_lokal()`
- `tolak_resusitasi()`
- `tolak_anastesi_regional()`
- `tolak_anastesi_general()`
- `tolak_sedasi()`
- `save_add_laporan_operasi()`
- `batal_laporan_operasi()`
## Views to port (AdminLTE → Blade)

- `add_laporan_operasi_view` → `resources/views/inpatient/kamaroperasi/add_laporan_operasi.blade.php`
- `asmedis_anestesi_lokal_view` → `resources/views/inpatient/kamaroperasi/asmedis_anestesi_lokal.blade.php`
- `asmedis_catatan_prainduksi_view` → `resources/views/inpatient/kamaroperasi/asmedis_catatan_prainduksi.blade.php`
- `asmedis_laporan_operasi_view` → `resources/views/inpatient/kamaroperasi/asmedis_laporan_operasi.blade.php`
- `asmedis_pasca_anestesi_view` → `resources/views/inpatient/kamaroperasi/asmedis_pasca_anestesi.blade.php`
- `asmedis_pasca_sedasi_view` → `resources/views/inpatient/kamaroperasi/asmedis_pasca_sedasi.blade.php`
- `asmedis_pemantauan_anestesi_view` → `resources/views/inpatient/kamaroperasi/asmedis_pemantauan_anestesi.blade.php`
- `asmedis_pemantauan_sedasi_view` → `resources/views/inpatient/kamaroperasi/asmedis_pemantauan_sedasi.blade.php`
- `asmedis_penandaan_lokasi_view` → `resources/views/inpatient/kamaroperasi/asmedis_penandaan_lokasi.blade.php`
- `asmedis_pra_anestesi_view` → `resources/views/inpatient/kamaroperasi/asmedis_pra_anestesi.blade.php`
- `asmedis_pra_induksi_view` → `resources/views/inpatient/kamaroperasi/asmedis_pra_induksi.blade.php`
- `asmedis_pra_sedasi_view` → `resources/views/inpatient/kamaroperasi/asmedis_pra_sedasi.blade.php`
- `asmedis_prabedah_view` → `resources/views/inpatient/kamaroperasi/asmedis_prabedah.blade.php`
- `cppt_view` → `resources/views/inpatient/kamaroperasi/cppt.blade.php`
- `edit_laporan_operasi_view` → `resources/views/inpatient/kamaroperasi/edit_laporan_operasi.blade.php`
- `eresep_view` → `resources/views/inpatient/kamaroperasi/eresep.blade.php`
- `input_tindakan` → `resources/views/inpatient/kamaroperasi/input_tindakan.blade.php`
- `order_operasi_view` → `resources/views/inpatient/kamaroperasi/order_operasi.blade.php`
- `orderlab_view` → `resources/views/inpatient/kamaroperasi/orderlab.blade.php`
- `orderpa_histo_view` → `resources/views/inpatient/kamaroperasi/orderpa_histo.blade.php`
- `orderpa_sito_view` → `resources/views/inpatient/kamaroperasi/orderpa_sito.blade.php`
- `orderrad_view` → `resources/views/inpatient/kamaroperasi/orderrad.blade.php`
- `penunjang_lainnya_view` → `resources/views/inpatient/kamaroperasi/penunjang_lainnya.blade.php`
- `prints/print_asmedis_prasedasi.php` → `resources/views/inpatient/kamaroperasi/prints_print_asmedis_prasedasi.php.blade.php`
- `prints/print_laporan_operasi` → `resources/views/inpatient/kamaroperasi/prints_print_laporan_operasi.blade.php`
- `prints/print_pa_histo` → `resources/views/inpatient/kamaroperasi/prints_print_pa_histo.blade.php`
- `prints/print_pa_sito` → `resources/views/inpatient/kamaroperasi/prints_print_pa_sito.blade.php`
- `proses_order_ok_view` → `resources/views/inpatient/kamaroperasi/proses_order_ok.blade.php`
- `rajal/prints/print_orderlab` → `resources/views/inpatient/kamaroperasi/rajal_prints_print_orderlab.blade.php`
- `ranap/prints/print_rad` → `resources/views/inpatient/kamaroperasi/ranap_prints_print_rad.blade.php`
- `rencana_operasi_view` → `resources/views/inpatient/kamaroperasi/rencana_operasi.blade.php`
- `riwayat_tindakan` → `resources/views/inpatient/kamaroperasi/riwayat_tindakan.blade.php`
- `setuju_anastesi_general_view` → `resources/views/inpatient/kamaroperasi/setuju_anastesi_general.blade.php`
- `setuju_anastesi_lokal_view` → `resources/views/inpatient/kamaroperasi/setuju_anastesi_lokal.blade.php`
- `setuju_anastesi_regional_view` → `resources/views/inpatient/kamaroperasi/setuju_anastesi_regional.blade.php`
- `setuju_homecare_view` → `resources/views/inpatient/kamaroperasi/setuju_homecare.blade.php`
- `setuju_sedasi_view` → `resources/views/inpatient/kamaroperasi/setuju_sedasi.blade.php`
- `setuju_tindakan_view` → `resources/views/inpatient/kamaroperasi/setuju_tindakan.blade.php`
- `skd_kontrol_view` → `resources/views/inpatient/kamaroperasi/skd_kontrol.blade.php`
- `skd_penyebab_kematian_view` → `resources/views/inpatient/kamaroperasi/skd_penyebab_kematian.blade.php`
- `skd_sakit_view` → `resources/views/inpatient/kamaroperasi/skd_sakit.blade.php`
- `skd_sehat_view` → `resources/views/inpatient/kamaroperasi/skd_sehat.blade.php`
- `skd_selesai_isolasi_view` → `resources/views/inpatient/kamaroperasi/skd_selesai_isolasi.blade.php`
- `tolak_anastesi_general_view` → `resources/views/inpatient/kamaroperasi/tolak_anastesi_general.blade.php`
- `tolak_anastesi_lokal_view` → `resources/views/inpatient/kamaroperasi/tolak_anastesi_lokal.blade.php`
- `tolak_anastesi_regional_view` → `resources/views/inpatient/kamaroperasi/tolak_anastesi_regional.blade.php`
- `tolak_resusitasi_view` → `resources/views/inpatient/kamaroperasi/tolak_resusitasi.blade.php`
- `tolak_sedasi_view` → `resources/views/inpatient/kamaroperasi/tolak_sedasi.blade.php`
- `tolak_tindakan_view` → `resources/views/inpatient/kamaroperasi/tolak_tindakan.blade.php`
- `transfer_pasien_view` → `resources/views/inpatient/kamaroperasi/transfer_pasien.blade.php`

## Routes (define explicit + named)

```php
// routes/inpatient.php
Route::prefix('kamaroperasi')->name('kamaroperasi.')->middleware(['auth'/*, 'menu:<id>'*/])->group(function () {
    Route::get('/', [KamaroperasiController::class, 'index'])->name('index');
    // Route::get('/data', [KamaroperasiController::class, 'data'])->name('data'); // DataTables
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
