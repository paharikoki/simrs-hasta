# Module: Browse (lookup pickers)

> **Phase 2** · domain `master` · legacy controller `Browse.php`
> Source of truth for conventions: `../AGENTS.md`, `../06-conventions.md`. Build order: `../03-migration-strategy.md`.

## At a glance

| Metric | Value |
|--------|-------|
| Legacy LOC | 2387 |
| Legacy public methods | 56 |
| Legacy views | 1 |
| Menu IDs | _(none extracted — verify in source)_ |
| Risk / split | **HIGH — split into multiple thin controllers** |

## Tables touched (extracted — verify & complete from source)

`m_pasien`, `m_ttd_pasien`, `t_billing_detail`, `t_transfer_internal`

> Confirm each table's connection in `../04-database.md` (`mysql` / `antrian` / `farmasi` / `genlogs`)
> and create Eloquent models with `$connection`, `$table`, `$primaryKey`, casts.

## Permissions

Gate every route with `menu:<id>` middleware + a `BrowsePolicy` verb. Menu IDs: _(none extracted — verify in source)_.
See `../05-auth-and-rbac.md`.

## Proposed controller split (HIGH risk — 56 methods)

This legacy controller is too large for one Laravel controller. Split by sub-feature, e.g.:

- `BrowseController` — index/landing + shared list screens
- `Browse<SubFeature>Controller` — group the write actions below by domain concern
- Move all SQL/business logic into `App\Services\Master\*` (transactions).

> Fill in the concrete split after reading the legacy methods. Group writes that touch the same
> table-set into one controller + service.
## Actions → methods map (port each)

Every legacy public method needs a Laravel equivalent or an explicit "obsolete" note.

- `all_pasien()` → `// TODO map to action`
- `all_pasien_perempuan()` → `// TODO map to action`
- `gettarif()` → `// TODO map to action`
- `tarif_getdata()` → `// TODO map to action`
- `riwayat_pasien()` → `// TODO map to action`
- `riwayat_emr_lama()` → `// TODO map to action`
- `riwayat_uploaddokumen()` → `// TODO map to action`
- `riwayatpasien_ekspor()` → `// TODO map to action`
- `status_pembayaran()` → `// TODO map to action`
- `pmrj()` → `// TODO map to action`
- `prmrj_ekspor()` → `// TODO map to action`
- `icare()` → `// TODO map to action`
- `hasillab()` → `// TODO map to action`
- `hasilpa()` → `// TODO map to action`
- `hasil_ecg()` → `// TODO map to action`
- `hasilrad()` → `// TODO map to action`
- `hasil_penunjang_lain()` → `// TODO map to action`
- `tpl_obat_racikan()` → `// TODO map to action`
- `add_tpl_obat_racikan()` → `// TODO map to action`
- `pilih_kamar_ranap()` → `// TODO map to action`
- `pilih_kamar_ranap_daftar()` → `// TODO map to action`
- `pilih_peserta_bpjs()` → `// TODO map to action`
- `cam_pasien()` → `// TODO map to action`
- `save_photo_pasien()` → `// TODO map to action`
- `save_tandatangan_pasien()` → `// TODO map to action`
- `terima_transfer_rajalranap()` → `// TODO map to action`
- `terima_transfer_save()` → `// TODO map to action`
- `copy_resep()` → `// TODO map to action`
- `save_eresep()` → `// TODO map to action`
- `eresep_del()` → `// TODO map to action`
- `batal_tindakan()` → `// TODO map to action`
- `batal_tindakan_save()` → `// TODO map to action`
- `riwayat_rajal()` → `// TODO map to action`
- `riwayat_ranap()` → `// TODO map to action`
- `riwayat_operasi()` → `// TODO map to action`
- `riwayat_obat()` → `// TODO map to action`
- `riwayat_lab()` → `// TODO map to action`
- `riwayat_radiologi()` → `// TODO map to action`
- `riwayat_rehab()` → `// TODO map to action`
- `riwayat_lama()` → `// TODO map to action`
- `riwayat_obatlama()` → `// TODO map to action`
- `do_upload()` → `// TODO map to action`
- `progress_upload()` → `// TODO map to action`
- `del_filephoto()` → `// TODO map to action`
- `ttd_pj_pasien()` → `// TODO map to action`
- `save_tandatangan_pj_pasien()` → `// TODO map to action`
- `all_pasien_aktif()` → `// TODO map to action`
- `all_pasien_aktif_igd()` → `// TODO map to action`
- `pasien_getdata_gd()` → `// TODO map to action`
- `all_pasien_aktif_rajal()` → `// TODO map to action`
- `pasien_getdata_rajal()` → `// TODO map to action`
- `all_pasien_aktif_ranap()` → `// TODO map to action`
- `pasien_getdata_ranap()` → `// TODO map to action`
- `kamar()` → `// TODO map to action`
- `kamar_mutasi()` → `// TODO map to action`

## DataTables endpoints (server-side)

These legacy methods return `{draw, recordsTotal, recordsFiltered, data}` — port via `DataTableService` (`../06-conventions.md` §3):

- `tarif_getdata()` → `GET .../data` 
- `pasien_getdata_gd()` → `GET .../data` 
- `pasien_getdata_rajal()` → `GET .../data` 
- `pasien_getdata_ranap()` → `GET .../data` 
## Write actions (need FormRequest + Policy + Service + transaction)

- `save_photo_pasien()`
- `save_tandatangan_pasien()`
- `terima_transfer_save()`
- `save_eresep()`
- `eresep_del()`
- `batal_tindakan()`
- `batal_tindakan_save()`
- `del_filephoto()`
- `save_tandatangan_pj_pasien()`
## Views to port (AdminLTE → Blade)

- `browse/inc_riwayat_rajal` → `resources/views/master/browse/browse_inc_riwayat_rajal.blade.php`

## Routes (define explicit + named)

```php
// routes/master.php
Route::prefix('browse')->name('browse.')->middleware(['auth'/*, 'menu:<id>'*/])->group(function () {
    Route::get('/', [BrowseController::class, 'index'])->name('index');
    // Route::get('/data', [BrowseController::class, 'data'])->name('data'); // DataTables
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
