# Module: IGD (emergency)

> **Phase 4** · domain `outpatient` · legacy controller `Igd.php`
> Source of truth for conventions: `../AGENTS.md`, `../06-conventions.md`. Build order: `../03-migration-strategy.md`.

## At a glance

| Metric | Value |
|--------|-------|
| Legacy LOC | 1980 |
| Legacy public methods | 112 |
| Legacy views | 60 |
| Menu IDs | 351, 352, 353, 385 |
| Risk / split | **HIGH — split into multiple thin controllers** |

## Tables touched (extracted — verify & complete from source)

`t_diagnosa_images`, `t_diet_khusus`, `t_konsul_ranap`

> Confirm each table's connection in `../04-database.md` (`mysql` / `antrian` / `farmasi` / `genlogs`)
> and create Eloquent models with `$connection`, `$table`, `$primaryKey`, casts.

## Permissions

Gate every route with `menu:<id>` middleware + a `IgdPolicy` verb. Menu IDs: 351, 352, 353, 385.
See `../05-auth-and-rbac.md`.

## Proposed controller split (HIGH risk — 112 methods)

This legacy controller is too large for one Laravel controller. Split by sub-feature, e.g.:

- `IgdController` — index/landing + shared list screens
- `Igd<SubFeature>Controller` — group the write actions below by domain concern
- Move all SQL/business logic into `App\Services\Outpatient\*` (transactions).

> Fill in the concrete split after reading the legacy methods. Group writes that touch the same
> table-set into one controller + service.
## Actions → methods map (port each)

Every legacy public method needs a Laravel equivalent or an explicit "obsolete" note.

- `index()` → `// TODO map to action`
- `daftarkunjungan()` → `// TODO map to action`
- `pasien_getdata_gd()` → `// TODO map to action`
- `kunjungandokter()` → `// TODO map to action`
- `getdata_kunjungan_dokter()` → `// TODO map to action`
- `kunjunganperawat()` → `// TODO map to action`
- `getdata_kunjungan_perawat()` → `// TODO map to action`
- `triase()` → `// TODO map to action`
- `save_triase_igd()` → `// TODO map to action`
- `print_triase()` → `// TODO map to action`
- `asmedis_gd()` → `// TODO map to action`
- `save_asmedis_gd()` → `// TODO map to action`
- `asmedis_gd_lanjutan()` → `// TODO map to action`
- `save_asmedis_gd_lanjutan()` → `// TODO map to action`
- `transfer_pasien()` → `// TODO map to action`
- `save_transfer()` → `// TODO map to action`
- `print_transfer_rajal()` → `// TODO map to action`
- `asperawat_gd()` → `// TODO map to action`
- `save_asperawat_gd()` → `// TODO map to action`
- `print_asperawat_gd()` → `// TODO map to action`
- `print_asperawat_gd_lanjutan()` → `// TODO map to action`
- `asbidan_ponek()` → `// TODO map to action`
- `save_asbidan_ponek()` → `// TODO map to action`
- `print_asbidan_gd()` → `// TODO map to action`
- `print_asbidan_gd_lanjutan()` → `// TODO map to action`
- `eresep()` → `// TODO map to action`
- `save_eresep()` → `// TODO map to action`
- `orderlab()` → `// TODO map to action`
- `save_order_lab()` → `// TODO map to action`
- `orderpa_sito()` → `// TODO map to action`
- `save_order_sito()` → `// TODO map to action`
- `orderpa_histo()` → `// TODO map to action`
- `save_order_histo()` → `// TODO map to action`
- `orderpa_histo_print()` → `// TODO map to action`
- `orderpa_histo_del()` → `// TODO map to action`
- `orderrad()` → `// TODO map to action`
- `save_order_rad()` → `// TODO map to action`
- `penunjang_lainnya()` → `// TODO map to action`
- `save_penunjang_lainnya()` → `// TODO map to action`
- `orderok()` → `// TODO map to action`
- `save_order_ok()` → `// TODO map to action`
- `order_ok_del()` → `// TODO map to action`
- `persiapan_ok()` → `// TODO map to action`
- `save_persiapan_ok()` → `// TODO map to action`
- `skd_sakit()` → `// TODO map to action`
- `skd_sehat()` → `// TODO map to action`
- `skd_selesai_isolasi()` → `// TODO map to action`
- `skd_ket_kontrol()` → `// TODO map to action`
- `skd_penyebab_kematian()` → `// TODO map to action`
- `srtpersetujuantindakan()` → `// TODO map to action`
- `setuju_tindakan_dokter()` → `// TODO map to action`
- `setuju_anastesi_lokal()` → `// TODO map to action`
- `setuju_homecare()` → `// TODO map to action`
- `setuju_anastesi_general()` → `// TODO map to action`
- `setuju_sedasi()` → `// TODO map to action`
- `setuju_anastesi_regional()` → `// TODO map to action`
- `srtpenolakantindakan()` → `// TODO map to action`
- `tolak_tindakan_dokter()` → `// TODO map to action`
- `tolak_anastesi_lokal()` → `// TODO map to action`
- `tolak_resusitasi()` → `// TODO map to action`
- `tolak_anastesi_regional()` → `// TODO map to action`
- `tolak_anastesi_general()` → `// TODO map to action`
- `tolak_sedasi()` → `// TODO map to action`
- `riwayattindakanmedis()` → `// TODO map to action`
- `input_tindakan()` → `// TODO map to action`
- `riwayat_tindakan()` → `// TODO map to action`
- `edukasi_pasien()` → `// TODO map to action`
- `save_edukasi()` → `// TODO map to action`
- `print_edukasi()` → `// TODO map to action`
- `form_edukasi_detail()` → `// TODO map to action`
- `save_edukasi_detail()` → `// TODO map to action`
- `edukasi_detail_del()` → `// TODO map to action`
- `alasan_rujuk()` → `// TODO map to action`
- `imgnotes()` → `// TODO map to action`
- `del_imgnotes()` → `// TODO map to action`
- `load_action_imgnotes()` → `// TODO map to action`
- `load_action_imgnotes_human()` → `// TODO map to action`
- `save_img_anno()` → `// TODO map to action`
- `upd_img_anno()` → `// TODO map to action`
- `del_img_anno()` → `// TODO map to action`
- `lembar_observasi()` → `// TODO map to action`
- `save_lembar_observasi()` → `// TODO map to action`
- `lembar_observasi_del()` → `// TODO map to action`
- `print_lembar_observasi()` → `// TODO map to action`
- `pemberian_obat()` → `// TODO map to action`
- `save_pemberian_obat()` → `// TODO map to action`
- `pemberian_obat_del()` → `// TODO map to action`
- `kolaborasi_tindakan()` → `// TODO map to action`
- `save_tindakan_kolaborasi()` → `// TODO map to action`
- `tindakan_kolaborasi_del()` → `// TODO map to action`
- `pemberian_cairan()` → `// TODO map to action`
- `save_pemberian_cairan()` → `// TODO map to action`
- `pemberian_cairan_del()` → `// TODO map to action`
- `pencatatan_tindakan()` → `// TODO map to action`
- `save_pencatatan_tindakan()` → `// TODO map to action`
- `pencatatan_tindakan_del()` → `// TODO map to action`
- `pencatatan_tindakan_print()` → `// TODO map to action`
- `konsultasi_dokter()` → `// TODO map to action`
- `save_konsultasi()` → `// TODO map to action`
- `print_konsul_dokter()` → `// TODO map to action`
- `del_konsultasi()` → `// TODO map to action`
- `form_jawaban_konsul()` → `// TODO map to action`
- `save_jawaban_konsul()` → `// TODO map to action`
- `order_diet()` → `// TODO map to action`
- `save_order_diet()` → `// TODO map to action`
- `print_order_diet()` → `// TODO map to action`
- `del_diet_khusus()` → `// TODO map to action`
- `form_ppi()` → `// TODO map to action`
- `save_form_ppi()` → `// TODO map to action`
- `del_form_ppi()` → `// TODO map to action`
- `checklist_emr()` → `// TODO map to action`

## DataTables endpoints (server-side)

These legacy methods return `{draw, recordsTotal, recordsFiltered, data}` — port via `DataTableService` (`../06-conventions.md` §3):

- `pasien_getdata_gd()` → `GET .../data` 
- `getdata_kunjungan_dokter()` → `GET .../data` 
- `getdata_kunjungan_perawat()` → `GET .../data` 
## Write actions (need FormRequest + Policy + Service + transaction)

- `save_triase_igd()`
- `save_asmedis_gd()`
- `save_asmedis_gd_lanjutan()`
- `save_transfer()`
- `save_asperawat_gd()`
- `save_asbidan_ponek()`
- `save_eresep()`
- `save_order_lab()`
- `save_order_sito()`
- `save_order_histo()`
- `orderpa_histo_del()`
- `save_order_rad()`
- `save_penunjang_lainnya()`
- `save_order_ok()`
- `order_ok_del()`
- `save_persiapan_ok()`
- `tolak_tindakan_dokter()`
- `tolak_anastesi_lokal()`
- `tolak_resusitasi()`
- `tolak_anastesi_regional()`
- `tolak_anastesi_general()`
- `tolak_sedasi()`
- `save_edukasi()`
- `save_edukasi_detail()`
- `edukasi_detail_del()`
- `del_imgnotes()`
- `save_img_anno()`
- `upd_img_anno()`
- `del_img_anno()`
- `save_lembar_observasi()`
- `lembar_observasi_del()`
- `save_pemberian_obat()`
- `pemberian_obat_del()`
- `save_tindakan_kolaborasi()`
- `tindakan_kolaborasi_del()`
- `save_pemberian_cairan()`
- `pemberian_cairan_del()`
- `save_pencatatan_tindakan()`
- `pencatatan_tindakan_del()`
- `save_konsultasi()`
- `del_konsultasi()`
- `save_jawaban_konsul()`
- `save_order_diet()`
- `del_diet_khusus()`
- `save_form_ppi()`
- `del_form_ppi()`
## Views to port (AdminLTE → Blade)

- `asbidan_ponek_view` → `resources/views/outpatient/igd/asbidan_ponek.blade.php`
- `asmedis_gd` → `resources/views/outpatient/igd/asmedis_gd.blade.php`
- `asmedis_gd_lanjutan_view` → `resources/views/outpatient/igd/asmedis_gd_lanjutan.blade.php`
- `asperawat_gd` → `resources/views/outpatient/igd/asperawat_gd.blade.php`
- `checklist_emr_view` → `resources/views/outpatient/igd/checklist_emr.blade.php`
- `edukasi_pasien_view` → `resources/views/outpatient/igd/edukasi_pasien.blade.php`
- `eresep` → `resources/views/outpatient/igd/eresep.blade.php`
- `form_jawaban_konsul_view` → `resources/views/outpatient/igd/form_jawaban_konsul.blade.php`
- `form_ppi_view` → `resources/views/outpatient/igd/form_ppi.blade.php`
- `input_tindakan` → `resources/views/outpatient/igd/input_tindakan.blade.php`
- `kolaborasi_tindakan_view` → `resources/views/outpatient/igd/kolaborasi_tindakan.blade.php`
- `konsultasi_dokter_view` → `resources/views/outpatient/igd/konsultasi_dokter.blade.php`
- `kunjungan_dokter_view` → `resources/views/outpatient/igd/kunjungan_dokter.blade.php`
- `kunjungan_gd_view` → `resources/views/outpatient/igd/kunjungan_gd.blade.php`
- `kunjungan_perawat_view` → `resources/views/outpatient/igd/kunjungan_perawat.blade.php`
- `lembar_observasi_view` → `resources/views/outpatient/igd/lembar_observasi.blade.php`
- `load_imgnotes_human_view` → `resources/views/outpatient/igd/load_imgnotes_human.blade.php`
- `load_imgnotes_view` → `resources/views/outpatient/igd/load_imgnotes.blade.php`
- `order_diet_view` → `resources/views/outpatient/igd/order_diet.blade.php`
- `orderlab_view` → `resources/views/outpatient/igd/orderlab.blade.php`
- `orderok_view` → `resources/views/outpatient/igd/orderok.blade.php`
- `orderpa_histo_view` → `resources/views/outpatient/igd/orderpa_histo.blade.php`
- `orderpa_sito_view` → `resources/views/outpatient/igd/orderpa_sito.blade.php`
- `orderrad_view` → `resources/views/outpatient/igd/orderrad.blade.php`
- `pemberian_cairan_view` → `resources/views/outpatient/igd/pemberian_cairan.blade.php`
- `pemberian_obat_view` → `resources/views/outpatient/igd/pemberian_obat.blade.php`
- `pencatatan_tindakan_view` → `resources/views/outpatient/igd/pencatatan_tindakan.blade.php`
- `penunjang_lainnya_view` → `resources/views/outpatient/igd/penunjang_lainnya.blade.php`
- `persiapan_ok_view` → `resources/views/outpatient/igd/persiapan_ok.blade.php`
- `print/print_order_diet` → `resources/views/outpatient/igd/print_print_order_diet.blade.php`
- `prints/print_asbidan_ponek_gd` → `resources/views/outpatient/igd/prints_print_asbidan_ponek_gd.blade.php`
- `prints/print_asbidan_ponek_gd_lanjutan` → `resources/views/outpatient/igd/prints_print_asbidan_ponek_gd_lanjutan.blade.php`
- `prints/print_asperawat_gd` → `resources/views/outpatient/igd/prints_print_asperawat_gd.blade.php`
- `prints/print_asperawat_gd_lanjutan` → `resources/views/outpatient/igd/prints_print_asperawat_gd_lanjutan.blade.php`
- `prints/print_konsul` → `resources/views/outpatient/igd/prints_print_konsul.blade.php`
- `prints/print_lembar_observasi` → `resources/views/outpatient/igd/prints_print_lembar_observasi.blade.php`
- `prints/print_pa_histo` → `resources/views/outpatient/igd/prints_print_pa_histo.blade.php`
- `prints/print_pencatatan_tindakan` → `resources/views/outpatient/igd/prints_print_pencatatan_tindakan.blade.php`
- `prints/print_triase` → `resources/views/outpatient/igd/prints_print_triase.blade.php`
- `rajal/forms/edukasi` → `resources/views/outpatient/igd/rajal_forms_edukasi.blade.php`
- `rajal/prints/print_edukasi` → `resources/views/outpatient/igd/rajal_prints_print_edukasi.blade.php`
- `rajal/prints/print_transfer_rajal` → `resources/views/outpatient/igd/rajal_prints_print_transfer_rajal.blade.php`
- `riwayat_tindakan` → `resources/views/outpatient/igd/riwayat_tindakan.blade.php`
- `setuju_anastesi_general_view` → `resources/views/outpatient/igd/setuju_anastesi_general.blade.php`
- `setuju_anastesi_lokal_view` → `resources/views/outpatient/igd/setuju_anastesi_lokal.blade.php`
- `setuju_anastesi_regional_view` → `resources/views/outpatient/igd/setuju_anastesi_regional.blade.php`
- `setuju_homecare_view` → `resources/views/outpatient/igd/setuju_homecare.blade.php`
- `setuju_sedasi_view` → `resources/views/outpatient/igd/setuju_sedasi.blade.php`
- `setuju_tindakan_dokter_view` → `resources/views/outpatient/igd/setuju_tindakan_dokter.blade.php`
- `skd_kontrol_view.php` → `resources/views/outpatient/igd/skd_kontrol_view.php.blade.php`
- `skd_penyebab_kematian_view.php` → `resources/views/outpatient/igd/skd_penyebab_kematian_view.php.blade.php`
- `skd_sakit_view` → `resources/views/outpatient/igd/skd_sakit.blade.php`
- `skd_sehat_view` → `resources/views/outpatient/igd/skd_sehat.blade.php`
- `skd_selesai_isolasi_view` → `resources/views/outpatient/igd/skd_selesai_isolasi.blade.php`
- `tolak_anastesi_general_view` → `resources/views/outpatient/igd/tolak_anastesi_general.blade.php`
- `tolak_anastesi_lokal_view` → `resources/views/outpatient/igd/tolak_anastesi_lokal.blade.php`
- `tolak_anastesi_regional_view` → `resources/views/outpatient/igd/tolak_anastesi_regional.blade.php`
- `tolak_resusitasi_view` → `resources/views/outpatient/igd/tolak_resusitasi.blade.php`
- `tolak_sedasi_view` → `resources/views/outpatient/igd/tolak_sedasi.blade.php`
- `tolak_tindakan_dokter_view` → `resources/views/outpatient/igd/tolak_tindakan_dokter.blade.php`

## Routes (define explicit + named)

```php
// routes/outpatient.php
Route::prefix('igd')->name('igd.')->middleware(['auth'/*, 'menu:<id>'*/])->group(function () {
    Route::get('/', [IgdController::class, 'index'])->name('index');
    // Route::get('/data', [IgdController::class, 'data'])->name('data'); // DataTables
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
