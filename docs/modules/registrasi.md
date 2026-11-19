# Module: Registration (rajal/ranap/igd intake)

> **Phase 3** · domain `registration` · legacy controller `Registrasi.php`
> Source of truth for conventions: `../AGENTS.md`, `../06-conventions.md`. Build order: `../03-migration-strategy.md`.

## At a glance

| Metric | Value |
|--------|-------|
| Legacy LOC | 2162 |
| Legacy public methods | 70 |
| Legacy views | 39 |
| Menu IDs | 112, 124, 172, 173, 205, 584, 596, 597, 90, 91, 92, 93 |
| Risk / split | **HIGH — split into multiple thin controllers** |

## Tables touched (extracted — verify & complete from source)

`m_pasien`, `t_admission`, `t_billing`, `t_billing_detail`, `t_history_ranap`, `t_orderadmission`, `t_reservasi`

> Confirm each table's connection in `../04-database.md` (`mysql` / `antrian` / `farmasi` / `genlogs`)
> and create Eloquent models with `$connection`, `$table`, `$primaryKey`, casts.

## Permissions

Gate every route with `menu:<id>` middleware + a `RegistrasiPolicy` verb. Menu IDs: 112, 124, 172, 173, 205, 584, 596, 597, 90, 91, 92, 93.
See `../05-auth-and-rbac.md`.

## Proposed controller split (HIGH risk — 70 methods)

This legacy controller is too large for one Laravel controller. Split by sub-feature, e.g.:

- `RegistrasiController` — index/landing + shared list screens
- `Registrasi<SubFeature>Controller` — group the write actions below by domain concern
- Move all SQL/business logic into `App\Services\Registration\*` (transactions).

> Fill in the concrete split after reading the legacy methods. Group writes that touch the same
> table-set into one controller + service.
## Actions → methods map (port each)

Every legacy public method needs a Laravel equivalent or an explicit "obsolete" note.

- `auth_valid()` → `// TODO map to action`
- `index()` → `// TODO map to action`
- `pendaftaranrajal()` → `// TODO map to action`
- `registrasi_save()` → `// TODO map to action`
- `cariantrean()` → `// TODO map to action`
- `getdata_antrian()` → `// TODO map to action`
- `carino_bpjs()` → `// TODO map to action`
- `carino_kontrol()` → `// TODO map to action`
- `cari_ppk()` → `// TODO map to action`
- `carino_rujukan()` → `// TODO map to action`
- `carino_reservasi()` → `// TODO map to action`
- `buat_sep()` → `// TODO map to action`
- `buat_sep_ranap()` → `// TODO map to action`
- `pendaftaran_bayi_lahir()` → `// TODO map to action`
- `pendaftaran_bayi_save()` → `// TODO map to action`
- `pendaftaran_penunjang()` → `// TODO map to action`
- `pendaftaran_penunjang_save()` → `// TODO map to action`
- `pendaftaran_ranap()` → `// TODO map to action`
- `pasien_getdata_orderranap()` → `// TODO map to action`
- `batal_order_ranap()` → `// TODO map to action`
- `form_daftarranap()` → `// TODO map to action`
- `save_daftarranap()` → `// TODO map to action`
- `editadmisi_save()` → `// TODO map to action`
- `admisi_ranap_del()` → `// TODO map to action`
- `datapasienrawatinap()` → `// TODO map to action`
- `pasien_getdata_ranap()` → `// TODO map to action`
- `editpasien_ranap()` → `// TODO map to action`
- `edit_history_ranap()` → `// TODO map to action`
- `edit_history_ranap_save()` → `// TODO map to action`
- `ranap_edit_carabayar_save()` → `// TODO map to action`
- `ranap_keluar_save()` → `// TODO map to action`
- `surat_masukrs()` → `// TODO map to action`
- `surat_mutasi()` → `// TODO map to action`
- `surat_generalconsent()` → `// TODO map to action`
- `surat_hakkewajibanpasien()` → `// TODO map to action`
- `surat_rahasiakedokteran()` → `// TODO map to action`
- `surat_usulan_pulang()` → `// TODO map to action`
- `form_diagnosa_awal()` → `// TODO map to action`
- `cetak_gelang_pasien()` → `// TODO map to action`
- `print_photo_pasien()` → `// TODO map to action`
- `pilihpj_pulang()` → `// TODO map to action`
- `pilihpj_pulang_save()` → `// TODO map to action`
- `save_ubah_carabayar_awal()` → `// TODO map to action`
- `save_ubah_carabayar_awal()` → `// TODO map to action`
- `surat_pernyataan_pulang()` → `// TODO map to action`
- `datasemuapasien()` → `// TODO map to action`
- `pasien_getdata()` → `// TODO map to action`
- `editpasien()` → `// TODO map to action`
- `editpasien_save()` → `// TODO map to action`
- `datapasienrawatjalan()` → `// TODO map to action`
- `pasien_rajal_getdata()` → `// TODO map to action`
- `editpasien_rajal()` → `// TODO map to action`
- `save_editpasien_rajal()` → `// TODO map to action`
- `batal_daftar()` → `// TODO map to action`
- `reservasi()` → `// TODO map to action`
- `reservasi_save()` → `// TODO map to action`
- `datareservasi()` → `// TODO map to action`
- `pasien_reservasi_getdata()` → `// TODO map to action`
- `update_reservasi()` → `// TODO map to action`
- `batal_reservasi()` → `// TODO map to action`
- `pasienasuransi()` → `// TODO map to action`
- `pasien_getdata_asuransi()` → `// TODO map to action`
- `bantuan_jenis_pa()` → `// TODO map to action`
- `ppk_rujukan_getdata()` → `// TODO map to action`
- `batalpulang_ranap()` → `// TODO map to action`
- `riwayatrajal()` → `// TODO map to action`
- `riwayat_rajal_getdata()` → `// TODO map to action`
- `riwayatranap()` → `// TODO map to action`
- `riwayat_getdata_ranap()` → `// TODO map to action`

## DataTables endpoints (server-side)

These legacy methods return `{draw, recordsTotal, recordsFiltered, data}` — port via `DataTableService` (`../06-conventions.md` §3):

- `getdata_antrian()` → `GET .../data` 
- `pasien_getdata_orderranap()` → `GET .../data` 
- `pasien_getdata_ranap()` → `GET .../data` 
- `pasien_getdata()` → `GET .../data` 
- `pasien_rajal_getdata()` → `GET .../data` 
- `pasien_reservasi_getdata()` → `GET .../data` 
- `pasien_getdata_asuransi()` → `GET .../data` 
- `ppk_rujukan_getdata()` → `GET .../data` 
- `riwayat_rajal_getdata()` → `GET .../data` 
- `riwayat_getdata_ranap()` → `GET .../data` 
## Write actions (need FormRequest + Policy + Service + transaction)

- `registrasi_save()`
- `pendaftaran_bayi_save()`
- `pendaftaran_penunjang_save()`
- `batal_order_ranap()`
- `save_daftarranap()`
- `editadmisi_save()`
- `admisi_ranap_del()`
- `edit_history_ranap_save()`
- `ranap_edit_carabayar_save()`
- `ranap_keluar_save()`
- `pilihpj_pulang_save()`
- `save_ubah_carabayar_awal()`
- `save_ubah_carabayar_awal()`
- `editpasien_save()`
- `save_editpasien_rajal()`
- `batal_daftar()`
- `reservasi_save()`
- `update_reservasi()`
- `batal_reservasi()`
- `batalpulang_ranap()`
## Views to port (AdminLTE → Blade)

- `/bantuan_jenis_pa_view` → `resources/views/registration/registrasi/_bantuan_jenis_pa.blade.php`
- `/buat_sep_ranap_view` → `resources/views/registration/registrasi/_buat_sep_ranap.blade.php`
- `/buat_sep_view` → `resources/views/registration/registrasi/_buat_sep.blade.php`
- `/cari_ppk_view` → `resources/views/registration/registrasi/_cari_ppk.blade.php`
- `/cariantrean_view` → `resources/views/registration/registrasi/_cariantrean.blade.php`
- `/carino_bpjs_view` → `resources/views/registration/registrasi/_carino_bpjs.blade.php`
- `/carino_kontrol_view` → `resources/views/registration/registrasi/_carino_kontrol.blade.php`
- `/carino_reservasi_view` → `resources/views/registration/registrasi/_carino_reservasi.blade.php`
- `/carino_rujukan_view` → `resources/views/registration/registrasi/_carino_rujukan.blade.php`
- `/datareservasi_view` → `resources/views/registration/registrasi/_datareservasi.blade.php`
- `/edit_history_ranap_view` → `resources/views/registration/registrasi/_edit_history_ranap.blade.php`
- `/editpasien_rajal_view` → `resources/views/registration/registrasi/_editpasien_rajal.blade.php`
- `/editpasien_ranap_view` → `resources/views/registration/registrasi/_editpasien_ranap.blade.php`
- `/editpasien_view` → `resources/views/registration/registrasi/_editpasien.blade.php`
- `/form_daftarranap_view` → `resources/views/registration/registrasi/_form_daftarranap.blade.php`
- `/pasien_asuransi_view` → `resources/views/registration/registrasi/_pasien_asuransi.blade.php`
- `/pasien_rajal_view` → `resources/views/registration/registrasi/_pasien_rajal.blade.php`
- `/pasien_ranap_view` → `resources/views/registration/registrasi/_pasien_ranap.blade.php`
- `/pasien_view` → `resources/views/registration/registrasi/_pasien.blade.php`
- `/reg_bayi_save_view` → `resources/views/registration/registrasi/_reg_bayi_save.blade.php`
- `/reg_bayi_view` → `resources/views/registration/registrasi/_reg_bayi.blade.php`
- `/reg_penunjang_save_view` → `resources/views/registration/registrasi/_reg_penunjang_save.blade.php`
- `/reg_penunjang_view` → `resources/views/registration/registrasi/_reg_penunjang.blade.php`
- `/reg_rajal_view` → `resources/views/registration/registrasi/_reg_rajal.blade.php`
- `/reg_ranap_view` → `resources/views/registration/registrasi/_reg_ranap.blade.php`
- `/reg_reservasi_view` → `resources/views/registration/registrasi/_reg_reservasi.blade.php`
- `/reg_save_view` → `resources/views/registration/registrasi/_reg_save.blade.php`
- `/reservasi_save_view` → `resources/views/registration/registrasi/_reservasi_save.blade.php`
- `/riwayat_rajal_view` → `resources/views/registration/registrasi/_riwayat_rajal.blade.php`
- `/riwayat_ranap_view` → `resources/views/registration/registrasi/_riwayat_ranap.blade.php`
- `/surat/cetak_gelangpasien_view` → `resources/views/registration/registrasi/_surat_cetak_gelangpasien.blade.php`
- `/surat/form_diagnosaawal_view` → `resources/views/registration/registrasi/_surat_form_diagnosaawal.blade.php`
- `/surat/pilihpj_pulang_view` → `resources/views/registration/registrasi/_surat_pilihpj_pulang.blade.php`
- `/surat/print_photo_pasien_view` → `resources/views/registration/registrasi/_surat_print_photo_pasien.blade.php`
- `/surat/surat_generalconsent_view` → `resources/views/registration/registrasi/_surat_surat_generalconsent.blade.php`
- `/surat/surat_hakkewajiban_view` → `resources/views/registration/registrasi/_surat_surat_hakkewajiban.blade.php`
- `/surat/surat_masukrs_view` → `resources/views/registration/registrasi/_surat_surat_masukrs.blade.php`
- `/surat/surat_mutasi_view` → `resources/views/registration/registrasi/_surat_surat_mutasi.blade.php`
- `/surat/surat_rahasiakedokteran_view` → `resources/views/registration/registrasi/_surat_surat_rahasiakedokteran.blade.php`

## Routes (define explicit + named)

```php
// routes/registration.php
Route::prefix('registrasi')->name('registrasi.')->middleware(['auth'/*, 'menu:<id>'*/])->group(function () {
    Route::get('/', [RegistrasiController::class, 'index'])->name('index');
    // Route::get('/data', [RegistrasiController::class, 'data'])->name('data'); // DataTables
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
