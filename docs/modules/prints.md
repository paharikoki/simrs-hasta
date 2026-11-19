# Module: Prints (print catalog)

> **Phase 10** · domain `interop` · legacy controller `Prints.php`
> Source of truth for conventions: `../AGENTS.md`, `../06-conventions.md`. Build order: `../03-migration-strategy.md`.

## At a glance

| Metric | Value |
|--------|-------|
| Legacy LOC | 349 |
| Legacy public methods | 61 |
| Legacy views | 59 |
| Menu IDs | _(none extracted — verify in source)_ |
| Risk / split | **HIGH — split into multiple thin controllers** |

## Tables touched (extracted — verify & complete from source)

_(see methods / verify in source)_

> Confirm each table's connection in `../04-database.md` (`mysql` / `antrian` / `farmasi` / `genlogs`)
> and create Eloquent models with `$connection`, `$table`, `$primaryKey`, casts.

## Permissions

Gate every route with `menu:<id>` middleware + a `PrintsPolicy` verb. Menu IDs: _(none extracted — verify in source)_.
See `../05-auth-and-rbac.md`.

## Proposed controller split (HIGH risk — 61 methods)

This legacy controller is too large for one Laravel controller. Split by sub-feature, e.g.:

- `PrintsController` — index/landing + shared list screens
- `Prints<SubFeature>Controller` — group the write actions below by domain concern
- Move all SQL/business logic into `App\Services\Interop\*` (transactions).

> Fill in the concrete split after reading the legacy methods. Group writes that touch the same
> table-set into one controller + service.
## Actions → methods map (port each)

Every legacy public method needs a Laravel equivalent or an explicit "obsolete" note.

- `index()` → `// TODO map to action`
- `print_triase()` → `// TODO map to action`
- `print_asmedis_gd()` → `// TODO map to action`
- `print_asperawat_gd()` → `// TODO map to action`
- `print_asmedis_baru()` → `// TODO map to action`
- `print_asmedis_lama()` → `// TODO map to action`
- `print_asmedis_pd_baru()` → `// TODO map to action`
- `print_asmedis_pd_lama()` → `// TODO map to action`
- `print_asmedis_anak_baru()` → `// TODO map to action`
- `print_asmedis_anak_lama()` → `// TODO map to action`
- `print_asmedis_bedah_baru()` → `// TODO map to action`
- `print_asmedis_bedah_lama()` → `// TODO map to action`
- `print_asmedis_obgyn_baru()` → `// TODO map to action`
- `print_asmedis_obgyn_lama()` → `// TODO map to action`
- `print_asmedis_gigi_baru()` → `// TODO map to action`
- `print_asmedis_gigi_lama()` → `// TODO map to action`
- `print_asmedis_mata_baru()` → `// TODO map to action`
- `print_asmedis_mata_lama()` → `// TODO map to action`
- `print_asmedis_tht_baru()` → `// TODO map to action`
- `print_asmedis_tht_lama()` → `// TODO map to action`
- `print_asmedis_rehab_baru()` → `// TODO map to action`
- `print_asmedis_rehab_lama()` → `// TODO map to action`
- `print_asperawat_dewasa_baru()` → `// TODO map to action`
- `print_asperawat_dewasa_lama()` → `// TODO map to action`
- `print_asperawat_anak_baru()` → `// TODO map to action`
- `print_asperawat_anak_lama()` → `// TODO map to action`
- `print_asbidan_baru()` → `// TODO map to action`
- `print_asbidan_lama()` → `// TODO map to action`
- `print_asperawat_geriatri_baru()` → `// TODO map to action`
- `print_asperawat_geriatri_lama()` → `// TODO map to action`
- `print_asperawat_homecare_baru()` → `// TODO map to action`
- `print_asperawat_homecare_lama()` → `// TODO map to action`
- `print_asperawat_kemoterapi_baru()` → `// TODO map to action`
- `print_asperawat_kemoterapi_lama()` → `// TODO map to action`
- `print_asperawat_fisioterapi_baru()` → `// TODO map to action`
- `print_asperawat_fisioterapi_lama()` → `// TODO map to action`
- `print_asbidan_kaber_baru()` → `// TODO map to action`
- `print_asbidan_kaber_lama()` → `// TODO map to action`
- `surat_pengantar_ranap()` → `// TODO map to action`
- `print_asmedis_ranap()` → `// TODO map to action`
- `print_asmedis_pd()` → `// TODO map to action`
- `print_asmedis_anak()` → `// TODO map to action`
- `print_asmedis_bedah()` → `// TODO map to action`
- `print_asmedis_rehab()` → `// TODO map to action`
- `print_asperawat_dewasa()` → `// TODO map to action`
- `print_asperawat_anak()` → `// TODO map to action`
- `print_asperawat_geriatri()` → `// TODO map to action`
- `print_konsul_ranap()` → `// TODO map to action`
- `print_ringkasan_pulang()` → `// TODO map to action`
- `print_laporan_operasi()` → `// TODO map to action`
- `print_monitoring_hd()` → `// TODO map to action`
- `print_orderhd()` → `// TODO map to action`
- `print_stiker_obat()` → `// TODO map to action`
- `print_persiapan_ok()` → `// TODO map to action`
- `print_persiapan_ok_ranap()` → `// TODO map to action`
- `print_hasil_expertise()` → `// TODO map to action`
- `print_hasil_pasito()` → `// TODO map to action`
- `print_hasil_pahisto()` → `// TODO map to action`
- `print_perdosri()` → `// TODO map to action`
- `print_hasillab()` → `// TODO map to action`

## Views to port (AdminLTE → Blade)

- `hd/prints/print_monitoring` → `resources/views/interop/prints/hd_prints_print_monitoring.blade.php`
- `igd/prints/print_asmedis` → `resources/views/interop/prints/igd_prints_print_asmedis.blade.php`
- `igd/prints/print_asperawat_gd` → `resources/views/interop/prints/igd_prints_print_asperawat_gd.blade.php`
- `igd/prints/print_triase` → `resources/views/interop/prints/igd_prints_print_triase.blade.php`
- `ok/prints/print_laporan_operasi` → `resources/views/interop/prints/ok_prints_print_laporan_operasi.blade.php`
- `prints/print_hasil_expertise` → `resources/views/interop/prints/prints_print_hasil_expertise.blade.php`
- `prints/print_hasil_pahisto` → `resources/views/interop/prints/prints_print_hasil_pahisto.blade.php`
- `prints/print_hasil_pasito` → `resources/views/interop/prints/prints_print_hasil_pasito.blade.php`
- `prints/print_hasillab_view` → `resources/views/interop/prints/prints_print_hasillab.blade.php`
- `prints/print_orderhd` → `resources/views/interop/prints/prints_print_orderhd.blade.php`
- `prints/print_perdosri_view` → `resources/views/interop/prints/prints_print_perdosri.blade.php`
- `prints/print_persiapan_ok` → `resources/views/interop/prints/prints_print_persiapan_ok.blade.php`
- `prints/print_persiapan_ok_ranap` → `resources/views/interop/prints/prints_print_persiapan_ok_ranap.blade.php`
- `prints/print_ringkasan_pulang` → `resources/views/interop/prints/prints_print_ringkasan_pulang.blade.php`
- `prints/print_stiker_obat_view` → `resources/views/interop/prints/prints_print_stiker_obat.blade.php`
- `prints/surat_pengantar_ranap` → `resources/views/interop/prints/prints_surat_pengantar_ranap.blade.php`
- `rajal/prints/print_asbidan_baru` → `resources/views/interop/prints/rajal_prints_print_asbidan_baru.blade.php`
- `rajal/prints/print_asbidan_kaber_baru` → `resources/views/interop/prints/rajal_prints_print_asbidan_kaber_baru.blade.php`
- `rajal/prints/print_asbidan_kaber_lama` → `resources/views/interop/prints/rajal_prints_print_asbidan_kaber_lama.blade.php`
- `rajal/prints/print_asbidan_lama` → `resources/views/interop/prints/rajal_prints_print_asbidan_lama.blade.php`
- `rajal/prints/print_asmedis_anak_baru` → `resources/views/interop/prints/rajal_prints_print_asmedis_anak_baru.blade.php`
- `rajal/prints/print_asmedis_anak_lama` → `resources/views/interop/prints/rajal_prints_print_asmedis_anak_lama.blade.php`
- `rajal/prints/print_asmedis_baru` → `resources/views/interop/prints/rajal_prints_print_asmedis_baru.blade.php`
- `rajal/prints/print_asmedis_bedah_baru` → `resources/views/interop/prints/rajal_prints_print_asmedis_bedah_baru.blade.php`
- `rajal/prints/print_asmedis_bedah_lama` → `resources/views/interop/prints/rajal_prints_print_asmedis_bedah_lama.blade.php`
- `rajal/prints/print_asmedis_gigi_baru` → `resources/views/interop/prints/rajal_prints_print_asmedis_gigi_baru.blade.php`
- `rajal/prints/print_asmedis_gigi_lama` → `resources/views/interop/prints/rajal_prints_print_asmedis_gigi_lama.blade.php`
- `rajal/prints/print_asmedis_lama` → `resources/views/interop/prints/rajal_prints_print_asmedis_lama.blade.php`
- `rajal/prints/print_asmedis_mata_baru` → `resources/views/interop/prints/rajal_prints_print_asmedis_mata_baru.blade.php`
- `rajal/prints/print_asmedis_mata_lama` → `resources/views/interop/prints/rajal_prints_print_asmedis_mata_lama.blade.php`
- `rajal/prints/print_asmedis_obgyn_baru` → `resources/views/interop/prints/rajal_prints_print_asmedis_obgyn_baru.blade.php`
- `rajal/prints/print_asmedis_obgyn_lama` → `resources/views/interop/prints/rajal_prints_print_asmedis_obgyn_lama.blade.php`
- `rajal/prints/print_asmedis_pd_baru` → `resources/views/interop/prints/rajal_prints_print_asmedis_pd_baru.blade.php`
- `rajal/prints/print_asmedis_pd_lama` → `resources/views/interop/prints/rajal_prints_print_asmedis_pd_lama.blade.php`
- `rajal/prints/print_asmedis_rehab_baru` → `resources/views/interop/prints/rajal_prints_print_asmedis_rehab_baru.blade.php`
- `rajal/prints/print_asmedis_rehab_lama` → `resources/views/interop/prints/rajal_prints_print_asmedis_rehab_lama.blade.php`
- `rajal/prints/print_asmedis_tht_baru` → `resources/views/interop/prints/rajal_prints_print_asmedis_tht_baru.blade.php`
- `rajal/prints/print_asmedis_tht_lama` → `resources/views/interop/prints/rajal_prints_print_asmedis_tht_lama.blade.php`
- `rajal/prints/print_asperawat_anak_baru` → `resources/views/interop/prints/rajal_prints_print_asperawat_anak_baru.blade.php`
- `rajal/prints/print_asperawat_anak_lama` → `resources/views/interop/prints/rajal_prints_print_asperawat_anak_lama.blade.php`
- `rajal/prints/print_asperawat_dewasa_baru` → `resources/views/interop/prints/rajal_prints_print_asperawat_dewasa_baru.blade.php`
- `rajal/prints/print_asperawat_dewasa_lama` → `resources/views/interop/prints/rajal_prints_print_asperawat_dewasa_lama.blade.php`
- `rajal/prints/print_asperawat_fisioterapi_baru` → `resources/views/interop/prints/rajal_prints_print_asperawat_fisioterapi_baru.blade.php`
- `rajal/prints/print_asperawat_fisioterapi_lama` → `resources/views/interop/prints/rajal_prints_print_asperawat_fisioterapi_lama.blade.php`
- `rajal/prints/print_asperawat_geriatri_baru` → `resources/views/interop/prints/rajal_prints_print_asperawat_geriatri_baru.blade.php`
- `rajal/prints/print_asperawat_geriatri_lama` → `resources/views/interop/prints/rajal_prints_print_asperawat_geriatri_lama.blade.php`
- `rajal/prints/print_asperawat_homecare_baru` → `resources/views/interop/prints/rajal_prints_print_asperawat_homecare_baru.blade.php`
- `rajal/prints/print_asperawat_homecare_lama` → `resources/views/interop/prints/rajal_prints_print_asperawat_homecare_lama.blade.php`
- `rajal/prints/print_asperawat_kemoterapi_baru` → `resources/views/interop/prints/rajal_prints_print_asperawat_kemoterapi_baru.blade.php`
- `rajal/prints/print_asperawat_kemoterapi_lama` → `resources/views/interop/prints/rajal_prints_print_asperawat_kemoterapi_lama.blade.php`
- `ranap/prints/print_asmedis_anak` → `resources/views/interop/prints/ranap_prints_print_asmedis_anak.blade.php`
- `ranap/prints/print_asmedis_bedah` → `resources/views/interop/prints/ranap_prints_print_asmedis_bedah.blade.php`
- `ranap/prints/print_asmedis_pd` → `resources/views/interop/prints/ranap_prints_print_asmedis_pd.blade.php`
- `ranap/prints/print_asmedis_ranap` → `resources/views/interop/prints/ranap_prints_print_asmedis_ranap.blade.php`
- `ranap/prints/print_asmedis_rehab` → `resources/views/interop/prints/ranap_prints_print_asmedis_rehab.blade.php`
- `ranap/prints/print_asperawat_anak` → `resources/views/interop/prints/ranap_prints_print_asperawat_anak.blade.php`
- `ranap/prints/print_asperawat_ranap_dewasa` → `resources/views/interop/prints/ranap_prints_print_asperawat_ranap_dewasa.blade.php`
- `ranap/prints/print_asperawat_ranap_geriatri` → `resources/views/interop/prints/ranap_prints_print_asperawat_ranap_geriatri.blade.php`
- `ranap/prints/print_konsul` → `resources/views/interop/prints/ranap_prints_print_konsul.blade.php`

## Routes (define explicit + named)

```php
// routes/interop.php
Route::prefix('prints')->name('prints.')->middleware(['auth'/*, 'menu:<id>'*/])->group(function () {
    Route::get('/', [PrintsController::class, 'index'])->name('index');
    // Route::get('/data', [PrintsController::class, 'data'])->name('data'); // DataTables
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
