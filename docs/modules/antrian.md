# Module: Antrian (queue management)

> **Phase 3** · domain `registration` · legacy controller `Antrian.php`
> Source of truth for conventions: `../AGENTS.md`, `../06-conventions.md`. Build order: `../03-migration-strategy.md`.

## At a glance

| Metric | Value |
|--------|-------|
| Legacy LOC | 1288 |
| Legacy public methods | 45 |
| Legacy views | 15 |
| Menu IDs | 367, 368, 369, 370, 372, 373, 374, 377, 378, 379, 678 |
| Risk / split | **HIGH — split into multiple thin controllers** |

## Tables touched (extracted — verify & complete from source)

`antrian_farmasi`, `antrian_klinik`, `antrian_register`, `log_task`, `m_jadwal_dokter a`, `setting_register`, `update_antrian_klinik`

> Confirm each table's connection in `../04-database.md` (`mysql` / `antrian` / `farmasi` / `genlogs`)
> and create Eloquent models with `$connection`, `$table`, `$primaryKey`, casts.

## Permissions

Gate every route with `menu:<id>` middleware + a `AntrianPolicy` verb. Menu IDs: 367, 368, 369, 370, 372, 373, 374, 377, 378, 379, 678.
See `../05-auth-and-rbac.md`.

## Proposed controller split (HIGH risk — 45 methods)

This legacy controller is too large for one Laravel controller. Split by sub-feature, e.g.:

- `AntrianController` — index/landing + shared list screens
- `Antrian<SubFeature>Controller` — group the write actions below by domain concern
- Move all SQL/business logic into `App\Services\Registration\*` (transactions).

> Fill in the concrete split after reading the legacy methods. Group writes that touch the same
> table-set into one controller + service.
## Actions → methods map (port each)

Every legacy public method needs a Laravel equivalent or an explicit "obsolete" note.

- `getDeviceId()` → `// TODO map to action`
- `getPrinters()` → `// TODO map to action`
- `reg_ambiltiket()` → `// TODO map to action`
- `get_jadwal()` → `// TODO map to action`
- `send_antrean_register()` → `// TODO map to action`
- `create_antrian_regular()` → `// TODO map to action`
- `reg_panggil()` → `// TODO map to action`
- `panggilan_register_channel()` → `// TODO map to action`
- `update_panggilan_register()` → `// TODO map to action`
- `listantreanskip()` → `// TODO map to action`
- `antreanskip_getdata()` → `// TODO map to action`
- `reg_display()` → `// TODO map to action`
- `reg_setting_loket()` → `// TODO map to action`
- `loket_regular_getdata()` → `// TODO map to action`
- `save_loket_reg()` → `// TODO map to action`
- `reg_setting()` → `// TODO map to action`
- `setting_regular_getdata()` → `// TODO map to action`
- `save_setting_register()` → `// TODO map to action`
- `setting_regular_del()` → `// TODO map to action`
- `klinik_panggil()` → `// TODO map to action`
- `klinik_panggil_getdata()` → `// TODO map to action`
- `update_panggilan_klinik()` → `// TODO map to action`
- `klinik_display()` → `// TODO map to action`
- `update_klinik_display()` → `// TODO map to action`
- `klinik_setting()` → `// TODO map to action`
- `farmasi_panggil()` → `// TODO map to action`
- `farmasi_panggil_getdata()` → `// TODO map to action`
- `update_panggilan_farmasi()` → `// TODO map to action`
- `farmasi_display()` → `// TODO map to action`
- `t_tidur()` → `// TODO map to action`
- `get_rooms_data_ajax()` → `// TODO map to action`
- `update_farmasi_display()` → `// TODO map to action`
- `farmasi_setting()` → `// TODO map to action`
- `kode_antrian()` → `// TODO map to action`
- `kodeantrian_getdata()` → `// TODO map to action`
- `get_dpjp()` → `// TODO map to action`
- `kodeantrian_save()` → `// TODO map to action`
- `kodeantrian_del()` → `// TODO map to action`
- `task_id()` → `// TODO map to action`
- `taskid_getdata()` → `// TODO map to action`
- `getPoli()` → `// TODO map to action`
- `getDpjp()` → `// TODO map to action`
- `getJadwal()` → `// TODO map to action`
- `getPasienbyrm()` → `// TODO map to action`

## DataTables endpoints (server-side)

These legacy methods return `{draw, recordsTotal, recordsFiltered, data}` — port via `DataTableService` (`../06-conventions.md` §3):

- `antreanskip_getdata()` → `GET .../data` 
- `loket_regular_getdata()` → `GET .../data` 
- `setting_regular_getdata()` → `GET .../data` 
- `klinik_panggil_getdata()` → `GET .../data` 
- `farmasi_panggil_getdata()` → `GET .../data` 
- `kodeantrian_getdata()` → `GET .../data` 
- `taskid_getdata()` → `GET .../data` 
## Write actions (need FormRequest + Policy + Service + transaction)

- `update_panggilan_register()`
- `save_loket_reg()`
- `save_setting_register()`
- `setting_regular_del()`
- `update_panggilan_klinik()`
- `update_klinik_display()`
- `update_panggilan_farmasi()`
- `update_farmasi_display()`
- `kodeantrian_save()`
- `kodeantrian_del()`
## Views to port (AdminLTE → Blade)

- `/list_antrean_skip_view` → `resources/views/registration/antrian/_list_antrean_skip.blade.php`
- `ambiltiket/regular` → `resources/views/registration/antrian/ambiltiket_regular.blade.php`
- `farmasi_display` → `resources/views/registration/antrian/farmasi_display.blade.php`
- `farmasi_panggil` → `resources/views/registration/antrian/farmasi_panggil.blade.php`
- `farmasi_setting` → `resources/views/registration/antrian/farmasi_setting.blade.php`
- `klinik_display` → `resources/views/registration/antrian/klinik_display.blade.php`
- `klinik_panggil` → `resources/views/registration/antrian/klinik_panggil.blade.php`
- `klinik_setting` → `resources/views/registration/antrian/klinik_setting.blade.php`
- `master/kodeantrian_view` → `resources/views/registration/antrian/master_kodeantrian.blade.php`
- `master/taskid_view` → `resources/views/registration/antrian/master_taskid.blade.php`
- `reg_display` → `resources/views/registration/antrian/reg_display.blade.php`
- `reg_panggil` → `resources/views/registration/antrian/reg_panggil.blade.php`
- `req_setting` → `resources/views/registration/antrian/req_setting.blade.php`
- `req_setting_loket` → `resources/views/registration/antrian/req_setting_loket.blade.php`
- `t_tidur_display` → `resources/views/registration/antrian/t_tidur_display.blade.php`

## Routes (define explicit + named)

```php
// routes/registration.php
Route::prefix('antrian')->name('antrian.')->middleware(['auth'/*, 'menu:<id>'*/])->group(function () {
    Route::get('/', [AntrianController::class, 'index'])->name('index');
    // Route::get('/data', [AntrianController::class, 'data'])->name('data'); // DataTables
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
