# Module: Casemix INA-CBG (e-Klaim)

> **Phase 9** · domain `bpjs` · legacy controller `Casemixinacbgs.php`
> Source of truth for conventions: `../AGENTS.md`, `../06-conventions.md`. Build order: `../03-migration-strategy.md`.

## At a glance

| Metric | Value |
|--------|-------|
| Legacy LOC | 2611 |
| Legacy public methods | 63 |
| Legacy views | 9 |
| Menu IDs | 113, 170, 172, 173 |
| Risk / split | **HIGH — split into multiple thin controllers** |

## Tables touched (extracted — verify & complete from source)

_(see methods / verify in source)_

> Confirm each table's connection in `../04-database.md` (`mysql` / `antrian` / `farmasi` / `genlogs`)
> and create Eloquent models with `$connection`, `$table`, `$primaryKey`, casts.

## Permissions

Gate every route with `menu:<id>` middleware + a `CasemixinacbgsPolicy` verb. Menu IDs: 113, 170, 172, 173.
See `../05-auth-and-rbac.md`.

## Proposed controller split (HIGH risk — 63 methods)

This legacy controller is too large for one Laravel controller. Split by sub-feature, e.g.:

- `CasemixinacbgsController` — index/landing + shared list screens
- `Casemixinacbgs<SubFeature>Controller` — group the write actions below by domain concern
- Move all SQL/business logic into `App\Services\Bpjs\*` (transactions).

> Fill in the concrete split after reading the legacy methods. Group writes that touch the same
> table-set into one controller + service.
## Actions → methods map (port each)

Every legacy public method needs a Laravel equivalent or an explicit "obsolete" note.

- `index()` → `// TODO map to action`
- `tracer()` → `// TODO map to action`
- `admklaimrajal()` → `// TODO map to action`
- `cbgrajal_getdata()` → `// TODO map to action`
- `admklaimranap()` → `// TODO map to action`
- `cbgranap_getdata()` → `// TODO map to action`
- `riwayatrajal()` → `// TODO map to action`
- `riwayatranap()` → `// TODO map to action`
- `autocomplete_diagnosa()` → `// TODO map to action`
- `autocomplete_diagnosa_inacbg()` → `// TODO map to action`
- `autocomplete_prosedur()` → `// TODO map to action`
- `autocomplete_prosedur_inacbg()` → `// TODO map to action`
- `coding()` → `// TODO map to action`
- `ajaxIDRG()` → `// TODO map to action`
- `ajaxINACBG()` → `// TODO map to action`
- `fillTarif()` → `// TODO map to action`
- `save()` → `// TODO map to action`
- `groupingIDRG()` → `// TODO map to action`
- `finalIDRG()` → `// TODO map to action`
- `editIDRG()` → `// TODO map to action`
- `importCoding()` → `// TODO map to action`
- `groupingINACBG()` → `// TODO map to action`
- `groupingINACBG2()` → `// TODO map to action`
- `finalINACBG()` → `// TODO map to action`
- `editINACBG()` → `// TODO map to action`
- `claimFinal()` → `// TODO map to action`
- `editClaim()` → `// TODO map to action`
- `printClaim()` → `// TODO map to action`
- `sendClaim()` → `// TODO map to action`
- `deleteClaim()` → `// TODO map to action`
- `validasiSITB()` → `// TODO map to action`
- `getClaimData()` → `// TODO map to action`
- `message()` → `// TODO map to action`
- `listUpload()` → `// TODO map to action`
- `upload()` → `// TODO map to action`
- `uploadFile()` → `// TODO map to action`
- `previewUpload()` → `// TODO map to action`
- `updateUpload()` → `// TODO map to action`
- `deleteUpload()` → `// TODO map to action`
- `downloadFile()` → `// TODO map to action`
- `uploadEKlaim()` → `// TODO map to action`
- `mergeFile()` → `// TODO map to action`
- `listPrint()` → `// TODO map to action`
- `print_sep()` → `// TODO map to action`
- `savePersalinan()` → `// TODO map to action`
- `deletePersalinan()` → `// TODO map to action`
- `getPersalinan()` → `// TODO map to action`
- `prediksi()` → `// TODO map to action`
- `prediksi_klaim()` → `// TODO map to action`
- `prediksi_data()` → `// TODO map to action`
- `save_prediksi()` → `// TODO map to action`
- `groupingIDRG_prediksi()` → `// TODO map to action`
- `finalIDRG_prediksi()` → `// TODO map to action`
- `editIDRG_prediksi()` → `// TODO map to action`
- `importCoding_prediksi()` → `// TODO map to action`
- `groupingINACBG_prediksi()` → `// TODO map to action`
- `groupingINACBG2_prediksi()` → `// TODO map to action`
- `finalINACBG_prediksi()` → `// TODO map to action`
- `editINACBG_prediksi()` → `// TODO map to action`
- `validasiSITB_prediksi()` → `// TODO map to action`
- `save_catatan_prediksi()` → `// TODO map to action`
- `cek()` → `// TODO map to action`

## DataTables endpoints (server-side)

These legacy methods return `{draw, recordsTotal, recordsFiltered, data}` — port via `DataTableService` (`../06-conventions.md` §3):

- `cbgrajal_getdata()` → `GET .../data` 
- `cbgranap_getdata()` → `GET .../data` 
## Write actions (need FormRequest + Policy + Service + transaction)

- `save()`
- `finalIDRG()`
- `finalINACBG()`
- `claimFinal()`
- `deleteClaim()`
- `validasiSITB()`
- `updateUpload()`
- `deleteUpload()`
- `savePersalinan()`
- `deletePersalinan()`
- `save_prediksi()`
- `finalIDRG_prediksi()`
- `finalINACBG_prediksi()`
- `validasiSITB_prediksi()`
- `save_catatan_prediksi()`
## Views to port (AdminLTE → Blade)

- `bpjsvclaim/print/sep` → `resources/views/bpjs/casemixinacbgs/bpjsvclaim_print_sep.blade.php`
- `form/fklaim_view` → `resources/views/bpjs/casemixinacbgs/form_fklaim.blade.php`
- `form/fprediksi_view` → `resources/views/bpjs/casemixinacbgs/form_fprediksi.blade.php`
- `klaim_rajal_view` → `resources/views/bpjs/casemixinacbgs/klaim_rajal.blade.php`
- `klaim_ranap_view` → `resources/views/bpjs/casemixinacbgs/klaim_ranap.blade.php`
- `prediksi_list_view` → `resources/views/bpjs/casemixinacbgs/prediksi_list.blade.php`
- `riwayat_rajal_view` → `resources/views/bpjs/casemixinacbgs/riwayat_rajal.blade.php`
- `riwayat_ranap_view` → `resources/views/bpjs/casemixinacbgs/riwayat_ranap.blade.php`
- `tracer_view` → `resources/views/bpjs/casemixinacbgs/tracer.blade.php`

## Routes (define explicit + named)

```php
// routes/bpjs.php
Route::prefix('casemixinacbgs')->name('casemixinacbgs.')->middleware(['auth'/*, 'menu:<id>'*/])->group(function () {
    Route::get('/', [CasemixinacbgsController::class, 'index'])->name('index');
    // Route::get('/data', [CasemixinacbgsController::class, 'data'])->name('data'); // DataTables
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
