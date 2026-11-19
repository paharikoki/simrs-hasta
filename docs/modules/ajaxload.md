# Module: Ajax Loaders (region + dropdowns)

> **Phase 2** · domain `master` · legacy controller `Ajaxload.php`
> Source of truth for conventions: `../AGENTS.md`, `../06-conventions.md`. Build order: `../03-migration-strategy.md`.

## At a glance

| Metric | Value |
|--------|-------|
| Legacy LOC | 1826 |
| Legacy public methods | 27 |
| Legacy views | 6 |
| Menu IDs | _(none extracted — verify in source)_ |
| Risk / split | **HIGH — split into multiple thin controllers** |

## Tables touched (extracted — verify & complete from source)

_(see methods / verify in source)_

> Confirm each table's connection in `../04-database.md` (`mysql` / `antrian` / `farmasi` / `genlogs`)
> and create Eloquent models with `$connection`, `$table`, `$primaryKey`, casts.

## Permissions

Gate every route with `menu:<id>` middleware + a `AjaxloadPolicy` verb. Menu IDs: _(none extracted — verify in source)_.
See `../05-auth-and-rbac.md`.

## Proposed controller split (HIGH risk — 27 methods)

This legacy controller is too large for one Laravel controller. Split by sub-feature, e.g.:

- `AjaxloadController` — index/landing + shared list screens
- `Ajaxload<SubFeature>Controller` — group the write actions below by domain concern
- Move all SQL/business logic into `App\Services\Master\*` (transactions).

> Fill in the concrete split after reading the legacy methods. Group writes that touch the same
> table-set into one controller + service.
## Actions → methods map (port each)

Every legacy public method needs a Laravel equivalent or an explicit "obsolete" note.

- `lokasi()` → `// TODO map to action`
- `lokasi1()` → `// TODO map to action`
- `lokasi_kll()` → `// TODO map to action`
- `load_kecamatan()` → `// TODO map to action`
- `get_propinsi()` → `// TODO map to action`
- `get_kota()` → `// TODO map to action`
- `get_kecamatan()` → `// TODO map to action`
- `get_kelurahan()` → `// TODO map to action`
- `kelompoktarif()` → `// TODO map to action`
- `pasien()` → `// TODO map to action`
- `pasien_perempuan()` → `// TODO map to action`
- `save_photo_pegawai()` → `// TODO map to action`
- `load_alldokter()` → `// TODO map to action`
- `load_alldokter_perday()` → `// TODO map to action`
- `load_alldokter_hfis()` → `// TODO map to action`
- `load_klinik_eksekutif()` → `// TODO map to action`
- `getpoly()` → `// TODO map to action`
- `getkamar()` → `// TODO map to action`
- `askep2_1()` → `// TODO map to action`
- `get_kamar_tpp()` → `// TODO map to action`
- `askeb2_1()` → `// TODO map to action`
- `get_tpl_obat_racikan()` → `// TODO map to action`
- `load_eresepto_asmedis()` → `// TODO map to action`
- `load_imgnotes_teks()` → `// TODO map to action`
- `get_nilai_rujukan_lab_old()` → `// TODO map to action`
- `get_nilai_rujukan_lab()` → `// TODO map to action`

## Write actions (need FormRequest + Policy + Service + transaction)

- `save_photo_pegawai()`
## Views to port (AdminLTE → Blade)

- `askeb2_view` → `resources/views/master/ajaxload/askeb2.blade.php`
- `askep2_view` → `resources/views/master/ajaxload/askep2.blade.php`
- `browse/eresepto_asmedis_view` → `resources/views/master/ajaxload/browse_eresepto_asmedis.blade.php`
- `lokasi1_view` → `resources/views/master/ajaxload/lokasi1.blade.php`
- `lokasi_kll_view` → `resources/views/master/ajaxload/lokasi_kll.blade.php`
- `lokasi_view` → `resources/views/master/ajaxload/lokasi.blade.php`

## Routes (define explicit + named)

```php
// routes/master.php
Route::prefix('ajaxload')->name('ajaxload.')->middleware(['auth'/*, 'menu:<id>'*/])->group(function () {
    Route::get('/', [AjaxloadController::class, 'index'])->name('index');
    // Route::get('/data', [AjaxloadController::class, 'data'])->name('data'); // DataTables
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
