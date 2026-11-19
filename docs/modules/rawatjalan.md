# Module: Rawat Jalan (outpatient)

> **Phase 4** · domain `outpatient` · legacy controller `Rawatjalan.php`
> Source of truth for conventions: `../AGENTS.md`, `../06-conventions.md`. Build order: `../03-migration-strategy.md`.

## At a glance

| Metric | Value |
|--------|-------|
| Legacy LOC | 2643 |
| Legacy public methods | 170 |
| Legacy views | 60 |
| Menu IDs | 200, 201, 79, 88 |
| Risk / split | **HIGH — split into multiple thin controllers** |

## Tables touched (extracted — verify & complete from source)

`t_diagnosa_images`, `t_konsul_ranap`, `t_pendaftaran`

> Confirm each table's connection in `../04-database.md` (`mysql` / `antrian` / `farmasi` / `genlogs`)
> and create Eloquent models with `$connection`, `$table`, `$primaryKey`, casts.

## Permissions

Gate every route with `menu:<id>` middleware + a `RawatjalanPolicy` verb. Menu IDs: 200, 201, 79, 88.
See `../05-auth-and-rbac.md`.

## Proposed controller split (HIGH risk — 170 methods)

This legacy controller is too large for one Laravel controller. Split by sub-feature, e.g.:

- `RawatjalanController` — index/landing + shared list screens
- `Rawatjalan<SubFeature>Controller` — group the write actions below by domain concern
- Move all SQL/business logic into `App\Services\Outpatient\*` (transactions).

> Fill in the concrete split after reading the legacy methods. Group writes that touch the same
> table-set into one controller + service.
## Actions → methods map (port each)

Every legacy public method needs a Laravel equivalent or an explicit "obsolete" note.

- `index()` → `// TODO map to action`
- `daftarkunjunganperiksa()` → `// TODO map to action`
- `pasien_getdata_rajal()` → `// TODO map to action`
- `kunjungandokter()` → `// TODO map to action`
- `getdata_kunjungan_dokter()` → `// TODO map to action`
- `kunjunganperawat()` → `// TODO map to action`
- `getdata_kunjungan_perawat()` → `// TODO map to action`
- `asmedis_rajal()` → `// TODO map to action`
- `save_asmedis_rajal()` → `// TODO map to action`
- `print_asmedis_baru()` → `// TODO map to action`
- `print_asmedis_lama()` → `// TODO map to action`
- `asmedis_pd()` → `// TODO map to action`
- `save_asmedis_pd()` → `// TODO map to action`
- `print_asmedis_pd_baru()` → `// TODO map to action`
- `print_asmedis_pd_lama()` → `// TODO map to action`
- `asmedis_anak()` → `// TODO map to action`
- `save_asmedis_anak()` → `// TODO map to action`
- `print_asmedis_anak_baru()` → `// TODO map to action`
- `print_asmedis_anak_lama()` → `// TODO map to action`
- `asmedis_bedah()` → `// TODO map to action`
- `save_asmedis_bedah()` → `// TODO map to action`
- `print_asmedis_bedah_baru()` → `// TODO map to action`
- `print_asmedis_bedah_lama()` → `// TODO map to action`
- `asmedis_obsgyn()` → `// TODO map to action`
- `save_asmedis_obsgyn()` → `// TODO map to action`
- `print_asmedis_obsgyn_baru()` → `// TODO map to action`
- `print_asmedis_obsgyn_lama()` → `// TODO map to action`
- `asmedis_gigi()` → `// TODO map to action`
- `save_asmedis_gigi()` → `// TODO map to action`
- `print_asmedis_gigi_baru()` → `// TODO map to action`
- `print_asmedis_gigi_lama()` → `// TODO map to action`
- `asmedis_mata()` → `// TODO map to action`
- `save_asmedis_mata()` → `// TODO map to action`
- `print_asmedis_mata_baru()` → `// TODO map to action`
- `print_asmedis_mata_lama()` → `// TODO map to action`
- `asmedis_tht()` → `// TODO map to action`
- `save_asmedis_tht()` → `// TODO map to action`
- `print_asmedis_tht_baru()` → `// TODO map to action`
- `print_asmedis_tht_lama()` → `// TODO map to action`
- `asmedis_rehab()` → `// TODO map to action`
- `save_asmedis_rehab()` → `// TODO map to action`
- `print_asmedis_rehab_baru()` → `// TODO map to action`
- `print_asmedis_rehab_lama()` → `// TODO map to action`
- `resep_kacamata()` → `// TODO map to action`
- `save_resep_kacamata()` → `// TODO map to action`
- `del_resep_kacamata()` → `// TODO map to action`
- `edukasi_pasien()` → `// TODO map to action`
- `save_edukasi()` → `// TODO map to action`
- `print_edukasi()` → `// TODO map to action`
- `form_edukasi_detail()` → `// TODO map to action`
- `save_edukasi_detail()` → `// TODO map to action`
- `edukasi_detail_del()` → `// TODO map to action`
- `transfer_pasien()` → `// TODO map to action`
- `save_transfer()` → `// TODO map to action`
- `print_transfer_rajal()` → `// TODO map to action`
- `asperawat_rajal()` → `// TODO map to action`
- `save_asperawat_dewasa()` → `// TODO map to action`
- `print_asperawat_dewasa_baru()` → `// TODO map to action`
- `print_asperawat_dewasa_lama()` → `// TODO map to action`
- `asperawat_anak()` → `// TODO map to action`
- `save_asperawat_anak()` → `// TODO map to action`
- `print_asperawat_anak_baru()` → `// TODO map to action`
- `print_asperawat_anak_lama()` → `// TODO map to action`
- `asperawat_kebidanan()` → `// TODO map to action`
- `save_asbidan_rajal()` → `// TODO map to action`
- `print_asbidan_baru()` → `// TODO map to action`
- `print_asbidan_lama()` → `// TODO map to action`
- `asperawat_geriatri()` → `// TODO map to action`
- `save_asperawat_geriatri()` → `// TODO map to action`
- `print_asperawat_geriatri_baru()` → `// TODO map to action`
- `print_asperawat_geriatri_lama()` → `// TODO map to action`
- `asperawat_homecare()` → `// TODO map to action`
- `save_asperawat_homecare()` → `// TODO map to action`
- `print_asperawat_homecare_baru()` → `// TODO map to action`
- `print_asperawat_homecare_lama()` → `// TODO map to action`
- `asperawat_kemoterapi()` → `// TODO map to action`
- `save_asperawat_kemoterapi()` → `// TODO map to action`
- `print_asperawat_kemoterapi_baru()` → `// TODO map to action`
- `print_asperawat_kemoterapi_lama()` → `// TODO map to action`
- `pencatatan_tindakan()` → `// TODO map to action`
- `save_pencatatan_tindakan()` → `// TODO map to action`
- `asperawat_fisioterapi()` → `// TODO map to action`
- `save_asperawat_fisioterapi()` → `// TODO map to action`
- `print_asperawat_fisioterapi_baru()` → `// TODO map to action`
- `print_asperawat_fisioterapi_lama()` → `// TODO map to action`
- `asperawat_terapi_wicara()` → `// TODO map to action`
- `save_asperawat_terapi_wicara()` → `// TODO map to action`
- `print_terapi_wicara()` → `// TODO map to action`
- `asperawat_okupasi_dewasa()` → `// TODO map to action`
- `save_asperawat_okupasi_dewasa()` → `// TODO map to action`
- `print_okupasi_dewasa()` → `// TODO map to action`
- `asperawat_okupasi_anak()` → `// TODO map to action`
- `save_asperawat_okupasi_anak()` → `// TODO map to action`
- `print_okupasi_anak()` → `// TODO map to action`
- `eresep()` → `// TODO map to action`
- `save_eresep()` → `// TODO map to action`
- `orderlab()` → `// TODO map to action`
- `save_order_lab()` → `// TODO map to action`
- `order_lab_print()` → `// TODO map to action`
- `order_lab_del()` → `// TODO map to action`
- `orderpa_sito()` → `// TODO map to action`
- `save_order_sito()` → `// TODO map to action`
- `orderpa_sito_print()` → `// TODO map to action`
- `orderpa_del()` → `// TODO map to action`
- `orderpa_histo()` → `// TODO map to action`
- `save_order_histo()` → `// TODO map to action`
- `orderpa_histo_print()` → `// TODO map to action`
- `orderrad()` → `// TODO map to action`
- `save_order_rad()` → `// TODO map to action`
- `orderrad_print()` → `// TODO map to action`
- `order_rad_del()` → `// TODO map to action`
- `penunjang_lainnya()` → `// TODO map to action`
- `save_penunjang_lainnya()` → `// TODO map to action`
- `penunjang_lainnya_del()` → `// TODO map to action`
- `riwayattindakanmedis()` → `// TODO map to action`
- `input_tindakan()` → `// TODO map to action`
- `riwayat_tindakan()` → `// TODO map to action`
- `orderok()` → `// TODO map to action`
- `save_order_ok()` → `// TODO map to action`
- `order_ok_del()` → `// TODO map to action`
- `persiapan_ok()` → `// TODO map to action`
- `save_persiapan_ok()` → `// TODO map to action`
- `skd_sakit()` → `// TODO map to action`
- `save_skd_sakit()` → `// TODO map to action`
- `skd_sakit_del()` → `// TODO map to action`
- `skd_sehat()` → `// TODO map to action`
- `save_skd_sehat()` → `// TODO map to action`
- `skd_sehat_del()` → `// TODO map to action`
- `skd_selesai_isolasi()` → `// TODO map to action`
- `skd_ket_kontrol()` → `// TODO map to action`
- `skd_penyebab_kematian()` → `// TODO map to action`
- `save_skd_kematian()` → `// TODO map to action`
- `skd_kematian_del()` → `// TODO map to action`
- `skd_kelahiran()` → `// TODO map to action`
- `save_skd_kelahiran()` → `// TODO map to action`
- `skd_kelahiran_del()` → `// TODO map to action`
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
- `alasan_rujuk()` → `// TODO map to action`
- `imgnotes()` → `// TODO map to action`
- `del_imgnotes()` → `// TODO map to action`
- `load_action_imgnotes()` → `// TODO map to action`
- `load_action_imgnotes_human()` → `// TODO map to action`
- `save_img_anno()` → `// TODO map to action`
- `upd_img_anno()` → `// TODO map to action`
- `del_img_anno()` → `// TODO map to action`
- `konsultasi_dokter()` → `// TODO map to action`
- `save_konsultasi()` → `// TODO map to action`
- `print_konsul_dokter()` → `// TODO map to action`
- `del_konsultasi()` → `// TODO map to action`
- `form_jawaban_konsul()` → `// TODO map to action`
- `save_jawaban_konsul()` → `// TODO map to action`
- `form_ppi()` → `// TODO map to action`
- `save_form_ppi()` → `// TODO map to action`
- `del_form_ppi()` → `// TODO map to action`
- `checklist_emr()` → `// TODO map to action`
- `do_insert_surkon()` → `// TODO map to action`

## DataTables endpoints (server-side)

These legacy methods return `{draw, recordsTotal, recordsFiltered, data}` — port via `DataTableService` (`../06-conventions.md` §3):

- `pasien_getdata_rajal()` → `GET .../data` 
- `getdata_kunjungan_dokter()` → `GET .../data` 
- `getdata_kunjungan_perawat()` → `GET .../data` 
## Write actions (need FormRequest + Policy + Service + transaction)

- `save_asmedis_rajal()`
- `save_asmedis_pd()`
- `save_asmedis_anak()`
- `save_asmedis_bedah()`
- `save_asmedis_obsgyn()`
- `save_asmedis_gigi()`
- `save_asmedis_mata()`
- `save_asmedis_tht()`
- `save_asmedis_rehab()`
- `save_resep_kacamata()`
- `del_resep_kacamata()`
- `save_edukasi()`
- `save_edukasi_detail()`
- `edukasi_detail_del()`
- `save_transfer()`
- `save_asperawat_dewasa()`
- `save_asperawat_anak()`
- `save_asbidan_rajal()`
- `save_asperawat_geriatri()`
- `save_asperawat_homecare()`
- `save_asperawat_kemoterapi()`
- `save_pencatatan_tindakan()`
- `save_asperawat_fisioterapi()`
- `save_asperawat_terapi_wicara()`
- `save_asperawat_okupasi_dewasa()`
- `save_asperawat_okupasi_anak()`
- `save_eresep()`
- `save_order_lab()`
- `order_lab_del()`
- `save_order_sito()`
- `orderpa_del()`
- `save_order_histo()`
- `save_order_rad()`
- `order_rad_del()`
- `save_penunjang_lainnya()`
- `penunjang_lainnya_del()`
- `save_order_ok()`
- `order_ok_del()`
- `save_persiapan_ok()`
- `save_skd_sakit()`
- `skd_sakit_del()`
- `save_skd_sehat()`
- `skd_sehat_del()`
- `save_skd_kematian()`
- `skd_kematian_del()`
- `save_skd_kelahiran()`
- `skd_kelahiran_del()`
- `tolak_tindakan_dokter()`
- `tolak_anastesi_lokal()`
- `tolak_resusitasi()`
- `tolak_anastesi_regional()`
- `tolak_anastesi_general()`
- `tolak_sedasi()`
- `del_imgnotes()`
- `save_img_anno()`
- `upd_img_anno()`
- `del_img_anno()`
- `save_konsultasi()`
- `del_konsultasi()`
- `save_jawaban_konsul()`
- `save_form_ppi()`
- `del_form_ppi()`
- `do_insert_surkon()`
## Views to port (AdminLTE → Blade)

- `asbidan_rajal` → `resources/views/outpatient/rawatjalan/asbidan_rajal.blade.php`
- `asmedis_anak` → `resources/views/outpatient/rawatjalan/asmedis_anak.blade.php`
- `asmedis_bedah` → `resources/views/outpatient/rawatjalan/asmedis_bedah.blade.php`
- `asmedis_gigi` → `resources/views/outpatient/rawatjalan/asmedis_gigi.blade.php`
- `asmedis_mata` → `resources/views/outpatient/rawatjalan/asmedis_mata.blade.php`
- `asmedis_obsgyn` → `resources/views/outpatient/rawatjalan/asmedis_obsgyn.blade.php`
- `asmedis_pd` → `resources/views/outpatient/rawatjalan/asmedis_pd.blade.php`
- `asmedis_rajal` → `resources/views/outpatient/rawatjalan/asmedis_rajal.blade.php`
- `asmedis_rehab` → `resources/views/outpatient/rawatjalan/asmedis_rehab.blade.php`
- `asmedis_tht` → `resources/views/outpatient/rawatjalan/asmedis_tht.blade.php`
- `asperawat_anak` → `resources/views/outpatient/rawatjalan/asperawat_anak.blade.php`
- `asperawat_fisioterapi` → `resources/views/outpatient/rawatjalan/asperawat_fisioterapi.blade.php`
- `asperawat_geriatri` → `resources/views/outpatient/rawatjalan/asperawat_geriatri.blade.php`
- `asperawat_homecare` → `resources/views/outpatient/rawatjalan/asperawat_homecare.blade.php`
- `asperawat_kemoterapi` → `resources/views/outpatient/rawatjalan/asperawat_kemoterapi.blade.php`
- `asperawat_okupasi_anak` → `resources/views/outpatient/rawatjalan/asperawat_okupasi_anak.blade.php`
- `asperawat_okupasi_dewasa` → `resources/views/outpatient/rawatjalan/asperawat_okupasi_dewasa.blade.php`
- `asperawat_rajal` → `resources/views/outpatient/rawatjalan/asperawat_rajal.blade.php`
- `asperawat_terapi_wicara` → `resources/views/outpatient/rawatjalan/asperawat_terapi_wicara.blade.php`
- `checklist_emr_view` → `resources/views/outpatient/rawatjalan/checklist_emr.blade.php`
- `edukasi_pasien_view` → `resources/views/outpatient/rawatjalan/edukasi_pasien.blade.php`
- `eresep` → `resources/views/outpatient/rawatjalan/eresep.blade.php`
- `form_jawaban_konsul_view` → `resources/views/outpatient/rawatjalan/form_jawaban_konsul.blade.php`
- `form_ppi_view` → `resources/views/outpatient/rawatjalan/form_ppi.blade.php`
- `forms/edukasi` → `resources/views/outpatient/rawatjalan/forms_edukasi.blade.php`
- `input_tindakan` → `resources/views/outpatient/rawatjalan/input_tindakan.blade.php`
- `konsultasi_dokter_view` → `resources/views/outpatient/rawatjalan/konsultasi_dokter.blade.php`
- `kunjungan_dokter_view` → `resources/views/outpatient/rawatjalan/kunjungan_dokter.blade.php`
- `kunjungan_perawat_view` → `resources/views/outpatient/rawatjalan/kunjungan_perawat.blade.php`
- `kunjungan_rajal_view` → `resources/views/outpatient/rawatjalan/kunjungan_rajal.blade.php`
- `load_imgnotes_human_view` → `resources/views/outpatient/rawatjalan/load_imgnotes_human.blade.php`
- `load_imgnotes_view` → `resources/views/outpatient/rawatjalan/load_imgnotes.blade.php`
- `orderlab_view` → `resources/views/outpatient/rawatjalan/orderlab.blade.php`
- `orderok_view` → `resources/views/outpatient/rawatjalan/orderok.blade.php`
- `orderpa_histo_view` → `resources/views/outpatient/rawatjalan/orderpa_histo.blade.php`
- `orderpa_sito_view` → `resources/views/outpatient/rawatjalan/orderpa_sito.blade.php`
- `orderrad_view` → `resources/views/outpatient/rawatjalan/orderrad.blade.php`
- `pencatatan_tindakan_view` → `resources/views/outpatient/rawatjalan/pencatatan_tindakan.blade.php`
- `penunjang_lainnya_view` → `resources/views/outpatient/rawatjalan/penunjang_lainnya.blade.php`
- `persiapan_ok_view` → `resources/views/outpatient/rawatjalan/persiapan_ok.blade.php`
- `prints/print_asbidan_rajal_baru` → `resources/views/outpatient/rawatjalan/prints_print_asbidan_rajal_baru.blade.php`
- `prints/print_asbidan_rajal_lama` → `resources/views/outpatient/rawatjalan/prints_print_asbidan_rajal_lama.blade.php`
- `prints/print_asmedis_anak_baru` → `resources/views/outpatient/rawatjalan/prints_print_asmedis_anak_baru.blade.php`
- `prints/print_asmedis_anak_lama` → `resources/views/outpatient/rawatjalan/prints_print_asmedis_anak_lama.blade.php`
- `prints/print_asmedis_baru` → `resources/views/outpatient/rawatjalan/prints_print_asmedis_baru.blade.php`
- `prints/print_asmedis_bedah_baru` → `resources/views/outpatient/rawatjalan/prints_print_asmedis_bedah_baru.blade.php`
- `prints/print_asmedis_bedah_lama` → `resources/views/outpatient/rawatjalan/prints_print_asmedis_bedah_lama.blade.php`
- `prints/print_asmedis_gigi_baru` → `resources/views/outpatient/rawatjalan/prints_print_asmedis_gigi_baru.blade.php`
- `prints/print_asmedis_gigi_lama` → `resources/views/outpatient/rawatjalan/prints_print_asmedis_gigi_lama.blade.php`
- `prints/print_asmedis_lama` → `resources/views/outpatient/rawatjalan/prints_print_asmedis_lama.blade.php`
- `prints/print_asmedis_mata_baru` → `resources/views/outpatient/rawatjalan/prints_print_asmedis_mata_baru.blade.php`
- `prints/print_asmedis_mata_lama` → `resources/views/outpatient/rawatjalan/prints_print_asmedis_mata_lama.blade.php`
- `prints/print_asmedis_obgyn_baru` → `resources/views/outpatient/rawatjalan/prints_print_asmedis_obgyn_baru.blade.php`
- `prints/print_asmedis_obgyn_lama` → `resources/views/outpatient/rawatjalan/prints_print_asmedis_obgyn_lama.blade.php`
- `prints/print_asmedis_pd_baru` → `resources/views/outpatient/rawatjalan/prints_print_asmedis_pd_baru.blade.php`
- `prints/print_asmedis_pd_lama` → `resources/views/outpatient/rawatjalan/prints_print_asmedis_pd_lama.blade.php`
- `prints/print_asmedis_rehab_baru` → `resources/views/outpatient/rawatjalan/prints_print_asmedis_rehab_baru.blade.php`
- `prints/print_asmedis_rehab_lama` → `resources/views/outpatient/rawatjalan/prints_print_asmedis_rehab_lama.blade.php`
- `prints/print_asmedis_tht_baru` → `resources/views/outpatient/rawatjalan/prints_print_asmedis_tht_baru.blade.php`
- `prints/print_asmedis_tht_lama` → `resources/views/outpatient/rawatjalan/prints_print_asmedis_tht_lama.blade.php`

## Routes (define explicit + named)

```php
// routes/outpatient.php
Route::prefix('rawatjalan')->name('rawatjalan.')->middleware(['auth'/*, 'menu:<id>'*/])->group(function () {
    Route::get('/', [RawatjalanController::class, 'index'])->name('index');
    // Route::get('/data', [RawatjalanController::class, 'data'])->name('data'); // DataTables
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
