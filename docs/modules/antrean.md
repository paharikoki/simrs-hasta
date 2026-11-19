# Module: Antrean (queue display/tickets)

> **Phase 3** · domain `registration` · legacy controller `Antrean.php`
> Source of truth for conventions: `../AGENTS.md`, `../06-conventions.md`. Build order: `../03-migration-strategy.md`.

## At a glance

| Metric | Value |
|--------|-------|
| Legacy LOC | 697 |
| Legacy public methods | 36 |
| Legacy views | 17 |
| Menu IDs | 357, 358, 368, 369, 370 |
| Risk / split | low — single controller OK |

## Tables touched (extracted — verify & complete from source)

`antrian_farmasi`, `antrian_klinik`, `antrian_register`, `setting_klinik`, `setting_register`

> Confirm each table's connection in `../04-database.md` (`mysql` / `antrian` / `farmasi` / `genlogs`)
> and create Eloquent models with `$connection`, `$table`, `$primaryKey`, casts.

## Permissions

Gate every route with `menu:<id>` middleware + a `AntreanPolicy` verb. Menu IDs: 357, 358, 368, 369, 370.
See `../05-auth-and-rbac.md`.

## Actions → methods map (port each)

Every legacy public method needs a Laravel equivalent or an explicit "obsolete" note.

- `index()` → `// TODO map to action`
- `laporaninternal()` → `// TODO map to action`
- `laporaneksternal()` → `// TODO map to action`
- `reg_panggil()` → `// TODO map to action`
- `klinik_panggil()` → `// TODO map to action`
- `farmasi_panggil()` → `// TODO map to action`
- `update_panggilan_register()` → `// TODO map to action`
- `update_panggilan_klinik()` → `// TODO map to action`
- `update_panggilan_farmasi()` → `// TODO map to action`
- `reg_display()` → `// TODO map to action`
- `klinik_display()` → `// TODO map to action`
- `farmasi_display()` → `// TODO map to action`
- `pusher()` → `// TODO map to action`
- `reg_setting_loket()` → `// TODO map to action`
- `reg_setting()` → `// TODO map to action`
- `klinik_setting()` → `// TODO map to action`
- `klinik_setting_loket()` → `// TODO map to action`
- `farmasi_setting()` → `// TODO map to action`
- `farmasi_setting_loket()` → `// TODO map to action`
- `loket_regular_getdata()` → `// TODO map to action`
- `setting_regular_getdata()` → `// TODO map to action`
- `setting_farmasi_getdata()` → `// TODO map to action`
- `setting_klinik_getdata()` → `// TODO map to action`
- `loket_klinik_getdata()` → `// TODO map to action`
- `loket_farmasi_getdata()` → `// TODO map to action`
- `save_loket_reg()` → `// TODO map to action`
- `save_setting_register()` → `// TODO map to action`
- `save_setting_klinik()` → `// TODO map to action`
- `save_farmasi_setting()` → `// TODO map to action`
- `save_loket_klinik()` → `// TODO map to action`
- `save_farmasi_reg()` → `// TODO map to action`
- `reg_ambiltiket()` → `// TODO map to action`
- `farmasi_ambiltiket()` → `// TODO map to action`
- `print_antrian()` → `// TODO map to action`
- `create_antrian_regular()` → `// TODO map to action`

## DataTables endpoints (server-side)

These legacy methods return `{draw, recordsTotal, recordsFiltered, data}` — port via `DataTableService` (`../06-conventions.md` §3):

- `loket_regular_getdata()` → `GET .../data` 
- `setting_regular_getdata()` → `GET .../data` 
- `setting_farmasi_getdata()` → `GET .../data` 
- `setting_klinik_getdata()` → `GET .../data` 
- `loket_klinik_getdata()` → `GET .../data` 
- `loket_farmasi_getdata()` → `GET .../data` 
## Write actions (need FormRequest + Policy + Service + transaction)

- `update_panggilan_register()`
- `update_panggilan_klinik()`
- `update_panggilan_farmasi()`
- `save_loket_reg()`
- `save_setting_register()`
- `save_setting_klinik()`
- `save_farmasi_setting()`
- `save_loket_klinik()`
- `save_farmasi_reg()`
## Views to port (AdminLTE → Blade)

- `/print/antrian` → `resources/views/registration/antrean/_print_antrian.blade.php`
- `ambiltiket/farmasi` → `resources/views/registration/antrean/ambiltiket_farmasi.blade.php`
- `ambiltiket/regular` → `resources/views/registration/antrean/ambiltiket_regular.blade.php`
- `farmasi_display` → `resources/views/registration/antrean/farmasi_display.blade.php`
- `farmasi_panggil` → `resources/views/registration/antrean/farmasi_panggil.blade.php`
- `farmasi_setting` → `resources/views/registration/antrean/farmasi_setting.blade.php`
- `farmasi_setting_loket` → `resources/views/registration/antrean/farmasi_setting_loket.blade.php`
- `klinik_display` → `resources/views/registration/antrean/klinik_display.blade.php`
- `klinik_panggil` → `resources/views/registration/antrean/klinik_panggil.blade.php`
- `klinik_setting` → `resources/views/registration/antrean/klinik_setting.blade.php`
- `klinik_setting_loket` → `resources/views/registration/antrean/klinik_setting_loket.blade.php`
- `lapeksternal_view` → `resources/views/registration/antrean/lapeksternal.blade.php`
- `lapinternal_view` → `resources/views/registration/antrean/lapinternal.blade.php`
- `reg_display` → `resources/views/registration/antrean/reg_display.blade.php`
- `reg_panggil` → `resources/views/registration/antrean/reg_panggil.blade.php`
- `req_setting` → `resources/views/registration/antrean/req_setting.blade.php`
- `req_setting_loket` → `resources/views/registration/antrean/req_setting_loket.blade.php`

## Routes (define explicit + named)

```php
// routes/registration.php
Route::prefix('antrean')->name('antrean.')->middleware(['auth'/*, 'menu:<id>'*/])->group(function () {
    Route::get('/', [AntreanController::class, 'index'])->name('index');
    // Route::get('/data', [AntreanController::class, 'data'])->name('data'); // DataTables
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
