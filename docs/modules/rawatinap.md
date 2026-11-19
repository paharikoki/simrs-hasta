# Module: Rawat Inap (inpatient)

> **Phase 5** · domain `inpatient` · legacy controller `Rawatinap.php`
> Source of truth for conventions: `../AGENTS.md`, `../06-conventions.md`. Build order: `../03-migration-strategy.md`.

## At a glance

| Metric | Value |
|--------|-------|
| Legacy LOC | 2950 |
| Legacy public methods | 217 |
| Legacy views | 60 |
| Menu IDs | 359, 595, 80, 95, 96 |
| Risk / split | **HIGH — split into multiple thin controllers** |

## Tables touched (extracted — verify & complete from source)

`t_cppt_ranap`, `t_cppt_tindakan`, `t_diagnosa_images`, `t_diet_khusus`, `t_evaluasi_mpp`, `t_konsul_ranap`

> Confirm each table's connection in `../04-database.md` (`mysql` / `antrian` / `farmasi` / `genlogs`)
> and create Eloquent models with `$connection`, `$table`, `$primaryKey`, casts.

## Permissions

Gate every route with `menu:<id>` middleware + a `RawatinapPolicy` verb. Menu IDs: 359, 595, 80, 95, 96.
See `../05-auth-and-rbac.md`.

## Proposed controller split (HIGH risk — 217 methods)

This legacy controller is too large for one Laravel controller. Split by sub-feature, e.g.:

- `RawatinapController` — index/landing + shared list screens
- `Rawatinap<SubFeature>Controller` — group the write actions below by domain concern
- Move all SQL/business logic into `App\Services\Inpatient\*` (transactions).

> Fill in the concrete split after reading the legacy methods. Group writes that touch the same
> table-set into one controller + service.
## Actions → methods map (port each)

Every legacy public method needs a Laravel equivalent or an explicit "obsolete" note.

- `index()` → `// TODO map to action`
- `pemeriksaandokter()` → `// TODO map to action`
- `pasien_getdata_ranap()` → `// TODO map to action`
- `pemeriksaanperawat()` → `// TODO map to action`
- `pasien_getdata_ranap_perawat()` → `// TODO map to action`
- `pemeriksaanbidan()` → `// TODO map to action`
- `datakamar()` → `// TODO map to action`
- `datakamar_getdata()` → `// TODO map to action`
- `transfer_pasien()` → `// TODO map to action`
- `save_transfer_ranap()` → `// TODO map to action`
- `print_transfer()` → `// TODO map to action`
- `del_transfer_pasien()` → `// TODO map to action`
- `transfer_pasien_rajal()` → `// TODO map to action`
- `print_transfer_rajal()` → `// TODO map to action`
- `asmedis_ranap()` → `// TODO map to action`
- `save_asmedis_ranap()` → `// TODO map to action`
- `print_asmedis_ranap()` → `// TODO map to action`
- `asmedis_ranap_pd()` → `// TODO map to action`
- `save_asmedis_pd()` → `// TODO map to action`
- `print_asmedis_pd()` → `// TODO map to action`
- `asmedis_ranap_anak()` → `// TODO map to action`
- `save_asmedis_anak()` → `// TODO map to action`
- `print_asmedis_anak()` → `// TODO map to action`
- `asmedis_ranap_bedah()` → `// TODO map to action`
- `save_asmedis_bedah()` → `// TODO map to action`
- `print_asmedis_bedah()` → `// TODO map to action`
- `asmedis_ranap_obsgyn()` → `// TODO map to action`
- `save_asmedis_obsgyn()` → `// TODO map to action`
- `print_asmedis_obsgyn()` → `// TODO map to action`
- `asmedis_ranap_rehab()` → `// TODO map to action`
- `save_asmedis_rehab()` → `// TODO map to action`
- `print_asmedis_rehab()` → `// TODO map to action`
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
- `lihat_data_ews()` → `// TODO map to action`
- `lihat_eresep()` → `// TODO map to action`
- `lihat_data_diagnosis_keperawatan()` → `// TODO map to action`
- `discharge_planning()` → `// TODO map to action`
- `save_discharge()` → `// TODO map to action`
- `print_discharge()` → `// TODO map to action`
- `del_discharge()` → `// TODO map to action`
- `grafik_ttv()` → `// TODO map to action`
- `konsultasi_dokter()` → `// TODO map to action`
- `save_konsultasi()` → `// TODO map to action`
- `print_konsul_ranap()` → `// TODO map to action`
- `del_konsultasi()` → `// TODO map to action`
- `form_jawaban_konsul()` → `// TODO map to action`
- `save_jawaban_konsul()` → `// TODO map to action`
- `pasien_terminal()` → `// TODO map to action`
- `save_pasien_terminal()` → `// TODO map to action`
- `print_pasien_terminal()` → `// TODO map to action`
- `del_pasien_terminal()` → `// TODO map to action`
- `pemeriksaan_ttv()` → `// TODO map to action`
- `save_ttv()` → `// TODO map to action`
- `print_ttv()` → `// TODO map to action`
- `del_ttv()` → `// TODO map to action`
- `pemeriksaan_ttv_anak()` → `// TODO map to action`
- `save_ttv_anak()` → `// TODO map to action`
- `print_ttv_anak()` → `// TODO map to action`
- `pemeriksaan_ttv_neonatus()` → `// TODO map to action`
- `save_ttv_neonatus()` → `// TODO map to action`
- `print_ttv_neonatus()` → `// TODO map to action`
- `lembar_observasi_neonatal()` → `// TODO map to action`
- `save_lembar_observasi_neonatal()` → `// TODO map to action`
- `print_lembar_observasi_neonatal()` → `// TODO map to action`
- `edukasi_pasien()` → `// TODO map to action`
- `save_edukasi()` → `// TODO map to action`
- `print_edukasi()` → `// TODO map to action`
- `form_edukasi_detail()` → `// TODO map to action`
- `save_edukasi_detail()` → `// TODO map to action`
- `edukasi_detail_del()` → `// TODO map to action`
- `ringkasan_pulang()` → `// TODO map to action`
- `save_ringkasan_pulang()` → `// TODO map to action`
- `eresep()` → `// TODO map to action`
- `save_eresep()` → `// TODO map to action`
- `keperawatan()` → `// TODO map to action`
- `asperawat_ranap()` → `// TODO map to action`
- `save_asperawat_ranap()` → `// TODO map to action`
- `print_asperawat_dewasa()` → `// TODO map to action`
- `asperawat_ranap_anak()` → `// TODO map to action`
- `save_asperawat_anak()` → `// TODO map to action`
- `print_asperawat_anak()` → `// TODO map to action`
- `asperawat_ranap_geriatri()` → `// TODO map to action`
- `save_asperawat_geriatri()` → `// TODO map to action`
- `print_asperawat_geriatri()` → `// TODO map to action`
- `asperawat_ranap_bedah()` → `// TODO map to action`
- `save_asperawat_bedah()` → `// TODO map to action`
- `print_asperawat_bedah()` → `// TODO map to action`
- `asperawat_ranap_neonatus()` → `// TODO map to action`
- `save_asperawat_neonatus()` → `// TODO map to action`
- `print_asperawat_neonatus()` → `// TODO map to action`
- `handover_dewasa()` → `// TODO map to action`
- `pemberian_obat()` → `// TODO map to action`
- `save_pemberian_obat()` → `// TODO map to action`
- `gangguan_emosional()` → `// TODO map to action`
- `save_gangguan_emosional()` → `// TODO map to action`
- `print_gangguan_emosional()` → `// TODO map to action`
- `orderpenunjang()` → `// TODO map to action`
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
- `orderok()` → `// TODO map to action`
- `save_order_ok()` → `// TODO map to action`
- `order_ok_del()` → `// TODO map to action`
- `persiapan_ok()` → `// TODO map to action`
- `save_persiapan_ok()` → `// TODO map to action`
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
- `save_skd_sakit()` → `// TODO map to action`
- `skd_sehat()` → `// TODO map to action`
- `save_skd_sehat()` → `// TODO map to action`
- `skd_selesai_isolasi()` → `// TODO map to action`
- `skd_ket_kontrol()` → `// TODO map to action`
- `skd_penyebab_kematian()` → `// TODO map to action`
- `save_skd_kematian()` → `// TODO map to action`
- `skd_kelahiran()` → `// TODO map to action`
- `save_skd_kelahiran()` → `// TODO map to action`
- `tindakanmedis()` → `// TODO map to action`
- `input_tindakan()` → `// TODO map to action`
- `riwayat_tindakan()` → `// TODO map to action`
- `asuhan_gizi()` → `// TODO map to action`
- `save_asuhan_gizi_ranap()` → `// TODO map to action`
- `print_asuhan_gizi()` → `// TODO map to action`
- `imgnotes()` → `// TODO map to action`
- `del_imgnotes()` → `// TODO map to action`
- `load_action_imgnotes()` → `// TODO map to action`
- `load_action_imgnotes_human()` → `// TODO map to action`
- `save_img_anno()` → `// TODO map to action`
- `upd_img_anno()` → `// TODO map to action`
- `del_img_anno()` → `// TODO map to action`
- `implementasi_keperawatan()` → `// TODO map to action`
- `save_implementasi_kep()` → `// TODO map to action`
- `del_implementasi_kep()` → `// TODO map to action`
- `print_implementasi_kep()` → `// TODO map to action`
- `print_diagnosa_kep()` → `// TODO map to action`
- `asperawat_fisioterapi()` → `// TODO map to action`
- `save_asperawat_fisioterapi()` → `// TODO map to action`
- `print_asperawat_fisioterapi()` → `// TODO map to action`
- `asperawat_terapi_wicara()` → `// TODO map to action`
- `save_asperawat_terapi_wicara()` → `// TODO map to action`
- `print_terapi_wicara()` → `// TODO map to action`
- `asperawat_okupasi_dewasa()` → `// TODO map to action`
- `save_asperawat_okupasi_dewasa()` → `// TODO map to action`
- `print_okupasi_dewasa()` → `// TODO map to action`
- `asperawat_okupasi_anak()` → `// TODO map to action`
- `save_asperawat_okupasi_anak()` → `// TODO map to action`
- `print_okupasi_anak()` → `// TODO map to action`
- `pencatatan_tindakan()` → `// TODO map to action`
- `save_pencatatan_tindakan()` → `// TODO map to action`
- `pencatatan_tindakan_del()` → `// TODO map to action`
- `pencatatan_tindakan_print()` → `// TODO map to action`
- `mpp()` → `// TODO map to action`
- `save_mpp()` → `// TODO map to action`
- `del_mpp()` → `// TODO map to action`
- `print_mpp()` → `// TODO map to action`
- `terminasi_mpp()` → `// TODO map to action`
- `terminasi_mpp_konfirm()` → `// TODO map to action`
- `form_a_mpp()` → `// TODO map to action`
- `save_forma_mpp()` → `// TODO map to action`
- `forma_mpp_hapus()` → `// TODO map to action`
- `form_b_mpp()` → `// TODO map to action`
- `save_formb_mpp()` → `// TODO map to action`
- `formb_mpp_hapus()` → `// TODO map to action`
- `form_ppi()` → `// TODO map to action`
- `save_form_ppi()` → `// TODO map to action`
- `del_form_ppi()` → `// TODO map to action`
- `asbidan_kaber()` → `// TODO map to action`
- `save_asbidan_kaber()` → `// TODO map to action`
- `print_asbidan_kaber()` → `// TODO map to action`
- `implementasi_askeb()` → `// TODO map to action`
- `save_implementasi_keb()` → `// TODO map to action`
- `del_implementasi_keb()` → `// TODO map to action`
- `print_implementasi_keb()` → `// TODO map to action`
- `print_diagnosa_keb()` → `// TODO map to action`
- `order_diet()` → `// TODO map to action`
- `save_order_diet()` → `// TODO map to action`
- `print_order_diet()` → `// TODO map to action`
- `del_diet_khusus()` → `// TODO map to action`
- `checklist_emr()` → `// TODO map to action`

## DataTables endpoints (server-side)

These legacy methods return `{draw, recordsTotal, recordsFiltered, data}` — port via `DataTableService` (`../06-conventions.md` §3):

- `pasien_getdata_ranap()` → `GET .../data` 
- `pasien_getdata_ranap_perawat()` → `GET .../data` 
- `datakamar_getdata()` → `GET .../data` 
## Write actions (need FormRequest + Policy + Service + transaction)

- `save_transfer_ranap()`
- `del_transfer_pasien()`
- `save_asmedis_ranap()`
- `save_asmedis_pd()`
- `save_asmedis_anak()`
- `save_asmedis_bedah()`
- `save_asmedis_obsgyn()`
- `save_asmedis_rehab()`
- `save_cppt()`
- `cppt_hapus()`
- `cppt_tindakan_hapus()`
- `input_tindakan_keperawatan_save()`
- `edit_tindakan_keperawatan_save()`
- `input_review_cppt_save()`
- `edit_review_cppt_save()`
- `save_catatan_cppt()`
- `save_discharge()`
- `del_discharge()`
- `save_konsultasi()`
- `del_konsultasi()`
- `save_jawaban_konsul()`
- `save_pasien_terminal()`
- `del_pasien_terminal()`
- `save_ttv()`
- `del_ttv()`
- `save_ttv_anak()`
- `save_ttv_neonatus()`
- `save_lembar_observasi_neonatal()`
- `save_edukasi()`
- `save_edukasi_detail()`
- `edukasi_detail_del()`
- `save_ringkasan_pulang()`
- `save_eresep()`
- `save_asperawat_ranap()`
- `save_asperawat_anak()`
- `save_asperawat_geriatri()`
- `save_asperawat_bedah()`
- `save_asperawat_neonatus()`
- `save_pemberian_obat()`
- `save_gangguan_emosional()`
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
- `tolak_tindakan_dokter()`
- `tolak_anastesi_lokal()`
- `tolak_resusitasi()`
- `tolak_anastesi_regional()`
- `tolak_anastesi_general()`
- `tolak_sedasi()`
- `save_skd_sakit()`
- `save_skd_sehat()`
- `save_skd_kematian()`
- `save_skd_kelahiran()`
- `save_asuhan_gizi_ranap()`
- `del_imgnotes()`
- `save_img_anno()`
- `upd_img_anno()`
- `del_img_anno()`
- `save_implementasi_kep()`
- `del_implementasi_kep()`
- `save_asperawat_fisioterapi()`
- `save_asperawat_terapi_wicara()`
- `save_asperawat_okupasi_dewasa()`
- `save_asperawat_okupasi_anak()`
- `save_pencatatan_tindakan()`
- `pencatatan_tindakan_del()`
- `save_mpp()`
- `del_mpp()`
- `save_forma_mpp()`
- `forma_mpp_hapus()`
- `save_formb_mpp()`
- `formb_mpp_hapus()`
- `save_form_ppi()`
- `del_form_ppi()`
- `save_asbidan_kaber()`
- `save_implementasi_keb()`
- `del_implementasi_keb()`
- `save_order_diet()`
- `del_diet_khusus()`
## Views to port (AdminLTE → Blade)

- `asbidan_kaber_view` → `resources/views/inpatient/rawatinap/asbidan_kaber.blade.php`
- `asmedis_ranap_anak_view` → `resources/views/inpatient/rawatinap/asmedis_ranap_anak.blade.php`
- `asmedis_ranap_bedah_view` → `resources/views/inpatient/rawatinap/asmedis_ranap_bedah.blade.php`
- `asmedis_ranap_obsgyn_view` → `resources/views/inpatient/rawatinap/asmedis_ranap_obsgyn.blade.php`
- `asmedis_ranap_pd_view` → `resources/views/inpatient/rawatinap/asmedis_ranap_pd.blade.php`
- `asmedis_ranap_rehab_view` → `resources/views/inpatient/rawatinap/asmedis_ranap_rehab.blade.php`
- `asmedis_ranap_view` → `resources/views/inpatient/rawatinap/asmedis_ranap.blade.php`
- `asperawat_fisioterapi` → `resources/views/inpatient/rawatinap/asperawat_fisioterapi.blade.php`
- `asperawat_okupasi_anak` → `resources/views/inpatient/rawatinap/asperawat_okupasi_anak.blade.php`
- `asperawat_okupasi_dewasa` → `resources/views/inpatient/rawatinap/asperawat_okupasi_dewasa.blade.php`
- `asperawat_ranap_anak_view` → `resources/views/inpatient/rawatinap/asperawat_ranap_anak.blade.php`
- `asperawat_ranap_bedah_view` → `resources/views/inpatient/rawatinap/asperawat_ranap_bedah.blade.php`
- `asperawat_ranap_geriatri_view` → `resources/views/inpatient/rawatinap/asperawat_ranap_geriatri.blade.php`
- `asperawat_ranap_neonatus_view` → `resources/views/inpatient/rawatinap/asperawat_ranap_neonatus.blade.php`
- `asperawat_ranap_view` → `resources/views/inpatient/rawatinap/asperawat_ranap.blade.php`
- `asperawat_terapi_wicara` → `resources/views/inpatient/rawatinap/asperawat_terapi_wicara.blade.php`
- `asuhan_gizi_ranap_view` → `resources/views/inpatient/rawatinap/asuhan_gizi_ranap.blade.php`
- `checklist_emr_view` → `resources/views/inpatient/rawatinap/checklist_emr.blade.php`
- `cppt_view` → `resources/views/inpatient/rawatinap/cppt.blade.php`
- `discharge_planning_view` → `resources/views/inpatient/rawatinap/discharge_planning.blade.php`
- `edukasi_pasien_view` → `resources/views/inpatient/rawatinap/edukasi_pasien.blade.php`
- `eresep_view` → `resources/views/inpatient/rawatinap/eresep.blade.php`
- `form_ppi_view` → `resources/views/inpatient/rawatinap/form_ppi.blade.php`
- `forms/edukasi` → `resources/views/inpatient/rawatinap/forms_edukasi.blade.php`
- `forms/form_a_mpp_view` → `resources/views/inpatient/rawatinap/forms_form_a_mpp.blade.php`
- `forms/form_b_mpp_view` → `resources/views/inpatient/rawatinap/forms_form_b_mpp.blade.php`
- `gangguan_emosional_view` → `resources/views/inpatient/rawatinap/gangguan_emosional.blade.php`
- `grafik_ttv_view` → `resources/views/inpatient/rawatinap/grafik_ttv.blade.php`
- `handover_dewasa_view` → `resources/views/inpatient/rawatinap/handover_dewasa.blade.php`
- `igd/prints/print_pencatatan_tindakan` → `resources/views/inpatient/rawatinap/igd_prints_print_pencatatan_tindakan.blade.php`
- `implementasi_askeb_view` → `resources/views/inpatient/rawatinap/implementasi_askeb.blade.php`
- `implementasi_asperawat_view` → `resources/views/inpatient/rawatinap/implementasi_asperawat.blade.php`
- `input_tindakan` → `resources/views/inpatient/rawatinap/input_tindakan.blade.php`
- `kamar_view` → `resources/views/inpatient/rawatinap/kamar.blade.php`
- `konsultasi_dokter_view` → `resources/views/inpatient/rawatinap/konsultasi_dokter.blade.php`
- `lembar_observasi_neonatal_view` → `resources/views/inpatient/rawatinap/lembar_observasi_neonatal.blade.php`
- `lihat_diagnosis_keperawatan_view` → `resources/views/inpatient/rawatinap/lihat_diagnosis_keperawatan.blade.php`
- `lihat_eresep_view` → `resources/views/inpatient/rawatinap/lihat_eresep.blade.php`
- `lihat_ews_view` → `resources/views/inpatient/rawatinap/lihat_ews.blade.php`
- `load_imgnotes_human_view` → `resources/views/inpatient/rawatinap/load_imgnotes_human.blade.php`
- `load_imgnotes_view` → `resources/views/inpatient/rawatinap/load_imgnotes.blade.php`
- `order_diet_view` → `resources/views/inpatient/rawatinap/order_diet.blade.php`
- `orderlab_view` → `resources/views/inpatient/rawatinap/orderlab.blade.php`
- `orderok_view` → `resources/views/inpatient/rawatinap/orderok.blade.php`
- `orderpa_histo_view` → `resources/views/inpatient/rawatinap/orderpa_histo.blade.php`
- `orderpa_sito_view` → `resources/views/inpatient/rawatinap/orderpa_sito.blade.php`
- `orderrad_view` → `resources/views/inpatient/rawatinap/orderrad.blade.php`
- `pasien_terminal_view` → `resources/views/inpatient/rawatinap/pasien_terminal.blade.php`
- `pemberian_obat_view` → `resources/views/inpatient/rawatinap/pemberian_obat.blade.php`
- `pemeriksaan_bidan_view` → `resources/views/inpatient/rawatinap/pemeriksaan_bidan.blade.php`
- `pemeriksaan_dokter_view` → `resources/views/inpatient/rawatinap/pemeriksaan_dokter.blade.php`
- `pemeriksaan_perawat_view` → `resources/views/inpatient/rawatinap/pemeriksaan_perawat.blade.php`
- `pemeriksaan_ttv_anak_view` → `resources/views/inpatient/rawatinap/pemeriksaan_ttv_anak.blade.php`
- `pemeriksaan_ttv_neonatus_view` → `resources/views/inpatient/rawatinap/pemeriksaan_ttv_neonatus.blade.php`
- `pemeriksaan_ttv_view` → `resources/views/inpatient/rawatinap/pemeriksaan_ttv.blade.php`
- `penunjang_lainnya_view` → `resources/views/inpatient/rawatinap/penunjang_lainnya.blade.php`
- `persiapan_ok_view` → `resources/views/inpatient/rawatinap/persiapan_ok.blade.php`
- `print/print_order_diet` → `resources/views/inpatient/rawatinap/print_print_order_diet.blade.php`
- `prints/print_asbidan_kaber` → `resources/views/inpatient/rawatinap/prints_print_asbidan_kaber.blade.php`
- `prints/print_asmedis_anak` → `resources/views/inpatient/rawatinap/prints_print_asmedis_anak.blade.php`

## Routes (define explicit + named)

```php
// routes/inpatient.php
Route::prefix('rawatinap')->name('rawatinap.')->middleware(['auth'/*, 'menu:<id>'*/])->group(function () {
    Route::get('/', [RawatinapController::class, 'index'])->name('index');
    // Route::get('/data', [RawatinapController::class, 'data'])->name('data'); // DataTables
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
