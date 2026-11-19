# Module: Master Data

> **Phase 2** · domain `master` · legacy controller `Master.php`
> Source of truth for conventions: `../AGENTS.md`, `../06-conventions.md`. Build order: `../03-migration-strategy.md`.

## At a glance

| Metric | Value |
|--------|-------|
| Legacy LOC | 3226 |
| Legacy public methods | 149 |
| Legacy views | 38 |
| Menu IDs | 131, 132, 167, 168, 190, 191, 224, 241, 242, 254, 255, 289, 326, 332, 333, 334, 337, 338, 344, 345, 346, 347, 348, 350, 364, 384, 488, 594, 648, 649, 680 |
| Risk / split | **HIGH — split into multiple thin controllers** |

## Tables touched (extracted — verify & complete from source)

`m_kelas_x_komponen_tarif a`, `m_lab_kelompok`, `m_lab_nilairujukan_detail a`, `m_ruang_tempat_tidur`

> Confirm each table's connection in `../04-database.md` (`mysql` / `antrian` / `farmasi` / `genlogs`)
> and create Eloquent models with `$connection`, `$table`, `$primaryKey`, casts.

## Permissions

Gate every route with `menu:<id>` middleware + a `MasterPolicy` verb. Menu IDs: 131, 132, 167, 168, 190, 191, 224, 241, 242, 254, 255, 289, 326, 332, 333, 334, 337, 338, 344, 345, 346, 347, 348, 350, 364, 384, 488, 594, 648, 649, 680.
See `../05-auth-and-rbac.md`.

## Proposed controller split (HIGH risk — 149 methods)

This legacy controller is too large for one Laravel controller. Split by sub-feature, e.g.:

- `MasterController` — index/landing + shared list screens
- `Master<SubFeature>Controller` — group the write actions below by domain concern
- Move all SQL/business logic into `App\Services\Master\*` (transactions).

> Fill in the concrete split after reading the legacy methods. Group writes that touch the same
> table-set into one controller + service.
## Actions → methods map (port each)

Every legacy public method needs a Laravel equivalent or an explicit "obsolete" note.

- `index()` → `// TODO map to action`
- `profesi()` → `// TODO map to action`
- `profesi_getdata()` → `// TODO map to action`
- `profesi_save()` → `// TODO map to action`
- `profesi_del()` → `// TODO map to action`
- `datadokter()` → `// TODO map to action`
- `datadokter_getdata()` → `// TODO map to action`
- `dokter_setklinik()` → `// TODO map to action`
- `dokter_setklinik_save()` → `// TODO map to action`
- `datadokter_save()` → `// TODO map to action`
- `datadokter_del()` → `// TODO map to action`
- `jadwaldokter()` → `// TODO map to action`
- `jadwaldokter_getdata()` → `// TODO map to action`
- `jadwaldokter_save()` → `// TODO map to action`
- `jadwaldokter_del()` → `// TODO map to action`
- `dataperawat()` → `// TODO map to action`
- `dataperawat_getdata()` → `// TODO map to action`
- `dataperawat_save()` → `// TODO map to action`
- `dataperawat_del()` → `// TODO map to action`
- `poliklinik()` → `// TODO map to action`
- `poliklinik_getdata()` → `// TODO map to action`
- `poliklinik_save()` → `// TODO map to action`
- `poliklinik_del()` → `// TODO map to action`
- `unit()` → `// TODO map to action`
- `unit_content()` → `// TODO map to action`
- `unit_getdata()` → `// TODO map to action`
- `unit_save()` → `// TODO map to action`
- `unit_del()` → `// TODO map to action`
- `kamarkelas()` → `// TODO map to action`
- `kamarkelas_content()` → `// TODO map to action`
- `kamarkelas_getdata()` → `// TODO map to action`
- `kamarkelas_save()` → `// TODO map to action`
- `kamarkelas_del()` → `// TODO map to action`
- `kamarkelas_check()` → `// TODO map to action`
- `listruang()` → `// TODO map to action`
- `detail_ruang()` → `// TODO map to action`
- `detail_ruang_save()` → `// TODO map to action`
- `detail_ruang_cek_save()` → `// TODO map to action`
- `kelas()` → `// TODO map to action`
- `kelas_getdata()` → `// TODO map to action`
- `kelas_save()` → `// TODO map to action`
- `kelas_del()` → `// TODO map to action`
- `penjamin()` → `// TODO map to action`
- `penjamin_getdata()` → `// TODO map to action`
- `penjamin_save()` → `// TODO map to action`
- `penjamin_del()` → `// TODO map to action`
- `icd()` → `// TODO map to action`
- `icd9()` → `// TODO map to action`
- `icd9_getdata()` → `// TODO map to action`
- `icd9_save()` → `// TODO map to action`
- `icd9_del()` → `// TODO map to action`
- `icd10()` → `// TODO map to action`
- `icd10_getdata()` → `// TODO map to action`
- `icd10_save()` → `// TODO map to action`
- `icd10_del()` → `// TODO map to action`
- `tariftindakan()` → `// TODO map to action`
- `datatarif()` → `// TODO map to action`
- `datatarif_save()` → `// TODO map to action`
- `tarif_getdata()` → `// TODO map to action`
- `tarif_del()` → `// TODO map to action`
- `detail_tarif()` → `// TODO map to action`
- `detail_tarif_getdata()` → `// TODO map to action`
- `detail_tarif_del()` → `// TODO map to action`
- `detail_tarif_save()` → `// TODO map to action`
- `detail_tarif_getdata_1()` → `// TODO map to action`
- `detail_tarif_add_jasa()` → `// TODO map to action`
- `detail_tarif_jasa_save()` → `// TODO map to action`
- `detail_tarif_jasa_del()` → `// TODO map to action`
- `kelompoktarif()` → `// TODO map to action`
- `kelompoktarif_getdata()` → `// TODO map to action`
- `kelompoktarif_save()` → `// TODO map to action`
- `kelompoktarif_del()` → `// TODO map to action`
- `komponentarif()` → `// TODO map to action`
- `komponentarif_getdata()` → `// TODO map to action`
- `komponentarif_save()` → `// TODO map to action`
- `komponentarif_del()` → `// TODO map to action`
- `kelompoktarifeklaim()` → `// TODO map to action`
- `kelompoktarifeklaim_getdata()` → `// TODO map to action`
- `kelompoktarifeklaim_save()` → `// TODO map to action`
- `kelompoktarifeklaim_del()` → `// TODO map to action`
- `sktarif()` → `// TODO map to action`
- `sktarif_getdata()` → `// TODO map to action`
- `sktarif_save()` → `// TODO map to action`
- `sktarif_del()` → `// TODO map to action`
- `set_default_tarif()` → `// TODO map to action`
- `set_default_tarif_getdata()` → `// TODO map to action`
- `set_default_tarif_save()` → `// TODO map to action`
- `set_default_tarif_del()` → `// TODO map to action`
- `pakettarif()` → `// TODO map to action`
- `kelompoktariflaboratorium()` → `// TODO map to action`
- `keltariflab_getdata()` → `// TODO map to action`
- `keltariflab_save()` → `// TODO map to action`
- `keltariflab_del()` → `// TODO map to action`
- `nilairujukanlaboratorium()` → `// TODO map to action`
- `load_tree()` → `// TODO map to action`
- `nilairujukanlab_getdata()` → `// TODO map to action`
- `nilairujukanlab_save()` → `// TODO map to action`
- `nilairujukanlab_save1()` → `// TODO map to action`
- `nilairujukanlab_save1()` → `// TODO map to action`
- `parseJsonArray()` → `// TODO map to action`
- `nilairujukanlab_del()` → `// TODO map to action`
- `detail_nilairujukanlab_getdata()` → `// TODO map to action`
- `detail_nilairujukanlab_add()` → `// TODO map to action`
- `detail_nilairujukanlab_save()` → `// TODO map to action`
- `detail_nilairujukanlab_del()` → `// TODO map to action`
- `kelompoktarifradiologi()` → `// TODO map to action`
- `referensi()` → `// TODO map to action`
- `pekerjaan()` → `// TODO map to action`
- `pekerjaan_getdata()` → `// TODO map to action`
- `pekerjaan_save()` → `// TODO map to action`
- `pekerjaan_del()` → `// TODO map to action`
- `pendidikan()` → `// TODO map to action`
- `pendidikan_getdata()` → `// TODO map to action`
- `pendidikan_save()` → `// TODO map to action`
- `pendidikan_del()` → `// TODO map to action`
- `hubungankeluarga()` → `// TODO map to action`
- `hubungankeluarga_getdata()` → `// TODO map to action`
- `hubungankeluarga_save()` → `// TODO map to action`
- `hubungankeluarga_del()` → `// TODO map to action`
- `wilayah()` → `// TODO map to action`
- `provinsi()` → `// TODO map to action`
- `provinsi_getdata()` → `// TODO map to action`
- `provinsi_save()` → `// TODO map to action`
- `provinsi_del()` → `// TODO map to action`
- `kota()` → `// TODO map to action`
- `kota_getdata()` → `// TODO map to action`
- `kota_save()` → `// TODO map to action`
- `kota_del()` → `// TODO map to action`
- `kecamatan()` → `// TODO map to action`
- `kecamatan_getdata()` → `// TODO map to action`
- `kecamatan_save()` → `// TODO map to action`
- `kecamatan_del()` → `// TODO map to action`
- `desa()` → `// TODO map to action`
- `desa_getdata()` → `// TODO map to action`
- `desa_save()` → `// TODO map to action`
- `desa_del()` → `// TODO map to action`
- `link_asesmen()` → `// TODO map to action`
- `linkasesmen_getdata()` → `// TODO map to action`
- `linkasesmen_save()` → `// TODO map to action`
- `linkasesmen_del()` → `// TODO map to action`
- `tarif_lab()` → `// TODO map to action`
- `tariflab_getdata()` → `// TODO map to action`
- `tarif_rad()` → `// TODO map to action`
- `tarifrad_getdata()` → `// TODO map to action`
- `ppk_rujukan()` → `// TODO map to action`
- `ppk_rujukan_getdata()` → `// TODO map to action`
- `ppk_rujukan_save()` → `// TODO map to action`
- `ppk_rujukan_del()` → `// TODO map to action`

## DataTables endpoints (server-side)

These legacy methods return `{draw, recordsTotal, recordsFiltered, data}` — port via `DataTableService` (`../06-conventions.md` §3):

- `profesi_getdata()` → `GET .../data` 
- `datadokter_getdata()` → `GET .../data` 
- `jadwaldokter_getdata()` → `GET .../data` 
- `dataperawat_getdata()` → `GET .../data` 
- `poliklinik_getdata()` → `GET .../data` 
- `unit_getdata()` → `GET .../data` 
- `kamarkelas_getdata()` → `GET .../data` 
- `kelas_getdata()` → `GET .../data` 
- `penjamin_getdata()` → `GET .../data` 
- `icd9_getdata()` → `GET .../data` 
- `icd10_getdata()` → `GET .../data` 
- `tarif_getdata()` → `GET .../data` 
- `detail_tarif_getdata()` → `GET .../data` 
- `detail_tarif_getdata_1()` → `GET .../data` 
- `kelompoktarif_getdata()` → `GET .../data` 
- `komponentarif_getdata()` → `GET .../data` 
- `kelompoktarifeklaim_getdata()` → `GET .../data` 
- `sktarif_getdata()` → `GET .../data` 
- `set_default_tarif_getdata()` → `GET .../data` 
- `keltariflab_getdata()` → `GET .../data` 
- `nilairujukanlab_getdata()` → `GET .../data` 
- `detail_nilairujukanlab_getdata()` → `GET .../data` 
- `pekerjaan_getdata()` → `GET .../data` 
- `pendidikan_getdata()` → `GET .../data` 
- `hubungankeluarga_getdata()` → `GET .../data` 
- `provinsi_getdata()` → `GET .../data` 
- `kota_getdata()` → `GET .../data` 
- `kecamatan_getdata()` → `GET .../data` 
- `desa_getdata()` → `GET .../data` 
- `linkasesmen_getdata()` → `GET .../data` 
- `tariflab_getdata()` → `GET .../data` 
- `tarifrad_getdata()` → `GET .../data` 
- `ppk_rujukan_getdata()` → `GET .../data` 
## Write actions (need FormRequest + Policy + Service + transaction)

- `profesi_save()`
- `profesi_del()`
- `dokter_setklinik_save()`
- `datadokter_save()`
- `datadokter_del()`
- `jadwaldokter_save()`
- `jadwaldokter_del()`
- `dataperawat_save()`
- `dataperawat_del()`
- `poliklinik_save()`
- `poliklinik_del()`
- `unit_save()`
- `unit_del()`
- `kamarkelas_save()`
- `kamarkelas_del()`
- `detail_ruang_save()`
- `detail_ruang_cek_save()`
- `kelas_save()`
- `kelas_del()`
- `penjamin_save()`
- `penjamin_del()`
- `icd9_save()`
- `icd9_del()`
- `icd10_save()`
- `icd10_del()`
- `datatarif_save()`
- `tarif_del()`
- `detail_tarif_del()`
- `detail_tarif_save()`
- `detail_tarif_jasa_save()`
- `detail_tarif_jasa_del()`
- `kelompoktarif_save()`
- `kelompoktarif_del()`
- `komponentarif_save()`
- `komponentarif_del()`
- `kelompoktarifeklaim_save()`
- `kelompoktarifeklaim_del()`
- `sktarif_save()`
- `sktarif_del()`
- `set_default_tarif_save()`
- `set_default_tarif_del()`
- `keltariflab_save()`
- `keltariflab_del()`
- `nilairujukanlab_save()`
- `nilairujukanlab_save1()`
- `nilairujukanlab_save1()`
- `nilairujukanlab_del()`
- `detail_nilairujukanlab_save()`
- `detail_nilairujukanlab_del()`
- `pekerjaan_save()`
- `pekerjaan_del()`
- `pendidikan_save()`
- `pendidikan_del()`
- `hubungankeluarga_save()`
- `hubungankeluarga_del()`
- `provinsi_save()`
- `provinsi_del()`
- `kota_save()`
- `kota_del()`
- `kecamatan_save()`
- `kecamatan_del()`
- `desa_save()`
- `desa_del()`
- `linkasesmen_save()`
- `linkasesmen_del()`
- `ppk_rujukan_save()`
- `ppk_rujukan_del()`
## Views to port (AdminLTE → Blade)

- `master/detail_nilairujukanlab_add_view` → `resources/views/master/master/master_detail_nilairujukanlab_add.blade.php`
- `master/detail_ruang_view` → `resources/views/master/master/master_detail_ruang.blade.php`
- `master/detail_tarif_add_jasa` → `resources/views/master/master/master_detail_tarif_add_jasa.blade.php`
- `master/detail_tarif_view` → `resources/views/master/master/master_detail_tarif.blade.php`
- `master/dokter_setklinik_view` → `resources/views/master/master/master_dokter_setklinik.blade.php`
- `master/dokter_view` → `resources/views/master/master/master_dokter.blade.php`
- `master/icd10_view` → `resources/views/master/master/master_icd10.blade.php`
- `master/icd9_view` → `resources/views/master/master/master_icd9.blade.php`
- `master/jadwal_dokter_view` → `resources/views/master/master/master_jadwal_dokter.blade.php`
- `master/kamar_view` → `resources/views/master/master/master_kamar.blade.php`
- `master/kelas_view` → `resources/views/master/master/master_kelas.blade.php`
- `master/kelompok_lab_view` → `resources/views/master/master/master_kelompok_lab.blade.php`
- `master/kelompok_radiologi_view` → `resources/views/master/master/master_kelompok_radiologi.blade.php`
- `master/kelompok_tarif_eklaim_view` → `resources/views/master/master/master_kelompok_tarif_eklaim.blade.php`
- `master/kelompok_tarif_view` → `resources/views/master/master/master_kelompok_tarif.blade.php`
- `master/klinik_view` → `resources/views/master/master/master_klinik.blade.php`
- `master/komponen_tarif_view` → `resources/views/master/master/master_komponen_tarif.blade.php`
- `master/linkasesmen_view` → `resources/views/master/master/master_linkasesmen.blade.php`
- `master/nilai_rujukan_lab_view` → `resources/views/master/master/master_nilai_rujukan_lab.blade.php`
- `master/nilairujukanlab_partial` → `resources/views/master/master/master_nilairujukanlab_partial.blade.php`
- `master/penjamin_view` → `resources/views/master/master/master_penjamin.blade.php`
- `master/perawat_view` → `resources/views/master/master/master_perawat.blade.php`
- `master/ppk_rujukan_view` → `resources/views/master/master/master_ppk_rujukan.blade.php`
- `master/profesi_view` → `resources/views/master/master/master_profesi.blade.php`
- `master/ref_hubungan_keluarga_view` → `resources/views/master/master/master_ref_hubungan_keluarga.blade.php`
- `master/ref_pekerjaan_view` → `resources/views/master/master/master_ref_pekerjaan.blade.php`
- `master/ref_pendidikan_view` → `resources/views/master/master/master_ref_pendidikan.blade.php`
- `master/set_default_tarif_view` → `resources/views/master/master/master_set_default_tarif.blade.php`
- `master/sk_tarif_view` → `resources/views/master/master/master_sk_tarif.blade.php`
- `master/tarif_paket_view` → `resources/views/master/master/master_tarif_paket.blade.php`
- `master/tarif_view` → `resources/views/master/master/master_tarif.blade.php`
- `master/tariflab_view` → `resources/views/master/master/master_tariflab.blade.php`
- `master/tarifrad_view` → `resources/views/master/master/master_tarifrad.blade.php`
- `master/unit_view` → `resources/views/master/master/master_unit.blade.php`
- `master/wil_desa_view` → `resources/views/master/master/master_wil_desa.blade.php`
- `master/wil_kabupaten_view` → `resources/views/master/master/master_wil_kabupaten.blade.php`
- `master/wil_kecamatan_view` → `resources/views/master/master/master_wil_kecamatan.blade.php`
- `master/wil_provinsi_view` → `resources/views/master/master/master_wil_provinsi.blade.php`

## Routes (define explicit + named)

```php
// routes/master.php
Route::prefix('master')->name('master.')->middleware(['auth'/*, 'menu:<id>'*/])->group(function () {
    Route::get('/', [MasterController::class, 'index'])->name('index');
    // Route::get('/data', [MasterController::class, 'data'])->name('data'); // DataTables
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
