# Module: HRD Kepegawaian

> **Phase 10** · domain `interop` · legacy controller `Hrdkepegawaian.php`
> Source of truth for conventions: `../AGENTS.md`, `../06-conventions.md`. Build order: `../03-migration-strategy.md`.

## At a glance

| Metric | Value |
|--------|-------|
| Legacy LOC | 992 |
| Legacy public methods | 52 |
| Legacy views | 19 |
| Menu IDs | 10, 11, 364, 490, 491 |
| Risk / split | **HIGH — split into multiple thin controllers** |

## Tables touched (extracted — verify & complete from source)

`employees`

> Confirm each table's connection in `../04-database.md` (`mysql` / `antrian` / `farmasi` / `genlogs`)
> and create Eloquent models with `$connection`, `$table`, `$primaryKey`, casts.

## Permissions

Gate every route with `menu:<id>` middleware + a `HrdkepegawaianPolicy` verb. Menu IDs: 10, 11, 364, 490, 491.
See `../05-auth-and-rbac.md`.

## Proposed controller split (HIGH risk — 52 methods)

This legacy controller is too large for one Laravel controller. Split by sub-feature, e.g.:

- `HrdkepegawaianController` — index/landing + shared list screens
- `Hrdkepegawaian<SubFeature>Controller` — group the write actions below by domain concern
- Move all SQL/business logic into `App\Services\Interop\*` (transactions).

> Fill in the concrete split after reading the legacy methods. Group writes that touch the same
> table-set into one controller + service.
## Actions → methods map (port each)

Every legacy public method needs a Laravel equivalent or an explicit "obsolete" note.

- `index()` → `// TODO map to action`
- `datapegawai()` → `// TODO map to action`
- `users_getdata()` → `// TODO map to action`
- `user_check()` → `// TODO map to action`
- `users_save()` → `// TODO map to action`
- `users_del()` → `// TODO map to action`
- `users_detail()` → `// TODO map to action`
- `personal()` → `// TODO map to action`
- `kontrak_pegawai()` → `// TODO map to action`
- `input_kontrak()` → `// TODO map to action`
- `kontrak_save()` → `// TODO map to action`
- `kontrak_del()` → `// TODO map to action`
- `riwayat_jabatan()` → `// TODO map to action`
- `input_jabatan()` → `// TODO map to action`
- `jabatan_save()` → `// TODO map to action`
- `jabatan_del()` → `// TODO map to action`
- `izin_profesi()` → `// TODO map to action`
- `input_izinprofesi()` → `// TODO map to action`
- `izinprofesi_save()` → `// TODO map to action`
- `izinprofesi_del()` → `// TODO map to action`
- `riwayat_pendidikan()` → `// TODO map to action`
- `input_pendidikan()` → `// TODO map to action`
- `pendidikan_save()` → `// TODO map to action`
- `pendidikan_del()` → `// TODO map to action`
- `riwayat_pekerjaan()` → `// TODO map to action`
- `input_pekerjaan()` → `// TODO map to action`
- `pekerjaan_save()` → `// TODO map to action`
- `pekerjaan_del()` → `// TODO map to action`
- `diklat()` → `// TODO map to action`
- `input_diklat()` → `// TODO map to action`
- `diklat_save()` → `// TODO map to action`
- `diklat_del()` → `// TODO map to action`
- `departments()` → `// TODO map to action`
- `dep_save()` → `// TODO map to action`
- `dep_del()` → `// TODO map to action`
- `jobsdescription()` → `// TODO map to action`
- `jobs_getdata()` → `// TODO map to action`
- `jobs_save()` → `// TODO map to action`
- `jobs_del()` → `// TODO map to action`
- `tng_pegawai()` → `// TODO map to action`
- `tng_pegawai_getdata()` → `// TODO map to action`
- `tng_pegawai_save()` → `// TODO map to action`
- `tng_pegawai_del()` → `// TODO map to action`
- `kualifikasi_pendidikan()` → `// TODO map to action`
- `kualifikasi_pendidikan_getdata()` → `// TODO map to action`
- `kualifikasi_pendidikan_save()` → `// TODO map to action`
- `kualifikasi_pendidikan_del()` → `// TODO map to action`
- `cam_pegawai()` → `// TODO map to action`
- `save_photo_pegawai()` → `// TODO map to action`
- `save_tandatangan()` → `// TODO map to action`
- `save_paraf()` → `// TODO map to action`

## DataTables endpoints (server-side)

These legacy methods return `{draw, recordsTotal, recordsFiltered, data}` — port via `DataTableService` (`../06-conventions.md` §3):

- `users_getdata()` → `GET .../data` 
- `jobs_getdata()` → `GET .../data` 
- `tng_pegawai_getdata()` → `GET .../data` 
- `kualifikasi_pendidikan_getdata()` → `GET .../data` 
## Write actions (need FormRequest + Policy + Service + transaction)

- `users_save()`
- `users_del()`
- `kontrak_save()`
- `kontrak_del()`
- `jabatan_save()`
- `jabatan_del()`
- `izinprofesi_save()`
- `izinprofesi_del()`
- `pendidikan_save()`
- `pendidikan_del()`
- `pekerjaan_save()`
- `pekerjaan_del()`
- `diklat_save()`
- `diklat_del()`
- `dep_save()`
- `dep_del()`
- `jobs_save()`
- `jobs_del()`
- `tng_pegawai_save()`
- `tng_pegawai_del()`
- `kualifikasi_pendidikan_save()`
- `kualifikasi_pendidikan_del()`
- `save_photo_pegawai()`
- `save_tandatangan()`
- `save_paraf()`
## Views to port (AdminLTE → Blade)

- `cam_pegawai_view` → `resources/views/interop/hrdkepegawaian/cam_pegawai.blade.php`
- `forms/form_izin_profesi` → `resources/views/interop/hrdkepegawaian/forms_form_izin_profesi.blade.php`
- `forms/form_jabatan` → `resources/views/interop/hrdkepegawaian/forms_form_jabatan.blade.php`
- `forms/form_kontrak` → `resources/views/interop/hrdkepegawaian/forms_form_kontrak.blade.php`
- `forms/form_pekerjaan` → `resources/views/interop/hrdkepegawaian/forms_form_pekerjaan.blade.php`
- `forms/form_pendidikan` → `resources/views/interop/hrdkepegawaian/forms_form_pendidikan.blade.php`
- `forms/inc_diklat` → `resources/views/interop/hrdkepegawaian/forms_inc_diklat.blade.php`
- `forms/inc_jabatan` → `resources/views/interop/hrdkepegawaian/forms_inc_jabatan.blade.php`
- `forms/inc_kontrak` → `resources/views/interop/hrdkepegawaian/forms_inc_kontrak.blade.php`
- `forms/inc_personal` → `resources/views/interop/hrdkepegawaian/forms_inc_personal.blade.php`
- `forms/inc_riwayat_pekerjaan` → `resources/views/interop/hrdkepegawaian/forms_inc_riwayat_pekerjaan.blade.php`
- `forms/inc_riwayat_pendidikan` → `resources/views/interop/hrdkepegawaian/forms_inc_riwayat_pendidikan.blade.php`
- `hrd/forms/form_diklat` → `resources/views/interop/hrdkepegawaian/hrd_forms_form_diklat.blade.php`
- `hrd/forms/inc_izin_profesi` → `resources/views/interop/hrdkepegawaian/hrd_forms_inc_izin_profesi.blade.php`
- `ketenagaan_view` → `resources/views/interop/hrdkepegawaian/ketenagaan.blade.php`
- `kualifikasi_pendidikan_view` → `resources/views/interop/hrdkepegawaian/kualifikasi_pendidikan.blade.php`
- `master/departments_view` → `resources/views/interop/hrdkepegawaian/master_departments.blade.php`
- `master/jobs_view` → `resources/views/interop/hrdkepegawaian/master_jobs.blade.php`
- `pegawai_view` → `resources/views/interop/hrdkepegawaian/pegawai.blade.php`

## Routes (define explicit + named)

```php
// routes/interop.php
Route::prefix('hrdkepegawaian')->name('hrdkepegawaian.')->middleware(['auth'/*, 'menu:<id>'*/])->group(function () {
    Route::get('/', [HrdkepegawaianController::class, 'index'])->name('index');
    // Route::get('/data', [HrdkepegawaianController::class, 'data'])->name('data'); // DataTables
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
