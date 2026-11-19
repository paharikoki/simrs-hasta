# Module: BPJS VClaim

> **Phase 9** · domain `bpjs` · legacy controller `Bpjsvclaim.php`
> Source of truth for conventions: `../AGENTS.md`, `../06-conventions.md`. Build order: `../03-migration-strategy.md`.

## At a glance

| Metric | Value |
|--------|-------|
| Legacy LOC | 1307 |
| Legacy public methods | 68 |
| Legacy views | 30 |
| Menu IDs | 387, 388, 389, 390, 391, 392, 393, 394, 395 |
| Risk / split | **HIGH — split into multiple thin controllers** |

## Tables touched (extracted — verify & complete from source)

`icd10`, `m_poly`, `t_pendaftaran`

> Confirm each table's connection in `../04-database.md` (`mysql` / `antrian` / `farmasi` / `genlogs`)
> and create Eloquent models with `$connection`, `$table`, `$primaryKey`, casts.

## Permissions

Gate every route with `menu:<id>` middleware + a `BpjsvclaimPolicy` verb. Menu IDs: 387, 388, 389, 390, 391, 392, 393, 394, 395.
See `../05-auth-and-rbac.md`.

## Proposed controller split (HIGH risk — 68 methods)

This legacy controller is too large for one Laravel controller. Split by sub-feature, e.g.:

- `BpjsvclaimController` — index/landing + shared list screens
- `Bpjsvclaim<SubFeature>Controller` — group the write actions below by domain concern
- Move all SQL/business logic into `App\Services\Bpjs\*` (transactions).

> Fill in the concrete split after reading the legacy methods. Group writes that touch the same
> table-set into one controller + service.
## Actions → methods map (port each)

Every legacy public method needs a Laravel equivalent or an explicit "obsolete" note.

- `index()` → `// TODO map to action`
- `buatsep()` → `// TODO map to action`
- `get_peserta()` → `// TODO map to action`
- `get_rujukanByPeserta()` → `// TODO map to action`
- `get_rujukanByRujukan()` → `// TODO map to action`
- `get_sepBySep()` → `// TODO map to action`
- `get_search()` → `// TODO map to action`
- `autocomplete_search()` → `// TODO map to action`
- `save_sep()` → `// TODO map to action`
- `update_sep()` → `// TODO map to action`
- `delete_sep()` → `// TODO map to action`
- `histori_sep()` → `// TODO map to action`
- `print_sep()` → `// TODO map to action`
- `get_rujukanMulti()` → `// TODO map to action`
- `listrujukan()` → `// TODO map to action`
- `sepinternal()` → `// TODO map to action`
- `rujukan()` → `// TODO map to action`
- `get_sep()` → `// TODO map to action`
- `get_rujukan_keluar()` → `// TODO map to action`
- `get_srb()` → `// TODO map to action`
- `get_rujukan()` → `// TODO map to action`
- `save_rujukan()` → `// TODO map to action`
- `update_rujukan()` → `// TODO map to action`
- `delete_rujukan()` → `// TODO map to action`
- `save_rk()` → `// TODO map to action`
- `delete_rk()` → `// TODO map to action`
- `save_prb()` → `// TODO map to action`
- `update_prb()` → `// TODO map to action`
- `delete_prb()` → `// TODO map to action`
- `rujukan_list()` → `// TODO map to action`
- `prb_list()` → `// TODO map to action`
- `rujukan_sarana_list()` → `// TODO map to action`
- `rujukan_spesialis_list()` → `// TODO map to action`
- `rujukan_khusus_list()` → `// TODO map to action`
- `print_rujukan()` → `// TODO map to action`
- `print_srb()` → `// TODO map to action`
- `rencana_kontrol()` → `// TODO map to action`
- `kontrol_list()` → `// TODO map to action`
- `get_kontrolBySep()` → `// TODO map to action`
- `get_kontrolByKontrol()` → `// TODO map to action`
- `save_rencana_kontrol()` → `// TODO map to action`
- `update_rencana_kontrol()` → `// TODO map to action`
- `delete_rencana_kontrol()` → `// TODO map to action`
- `save_spri()` → `// TODO map to action`
- `update_spri()` → `// TODO map to action`
- `print_surkon()` → `// TODO map to action`
- `monitoring()` → `// TODO map to action`
- `monitoring_kunjungan()` → `// TODO map to action`
- `monitoring_histori()` → `// TODO map to action`
- `monitoring_klaim()` → `// TODO map to action`
- `monitoring_raharja()` → `// TODO map to action`
- `ranap_pulang()` → `// TODO map to action`
- `pulang_update()` → `// TODO map to action`
- `pulang_histori()` → `// TODO map to action`
- `input_pulang()` → `// TODO map to action`
- `update_pulang()` → `// TODO map to action`
- `sep_penjaminan()` → `// TODO map to action`
- `buatsep_penjaminan()` → `// TODO map to action`
- `listsep_penjaminan()` → `// TODO map to action`
- `sep_finger()` → `// TODO map to action`
- `finger_cek()` → `// TODO map to action`
- `finger_list()` → `// TODO map to action`
- `cek_koneksi()` → `// TODO map to action`
- `load_koneksi()` → `// TODO map to action`
- `referensi()` → `// TODO map to action`
- `load_referensi()` → `// TODO map to action`
- `list_referensi()` → `// TODO map to action`

## Write actions (need FormRequest + Policy + Service + transaction)

- `save_sep()`
- `update_sep()`
- `delete_sep()`
- `save_rujukan()`
- `update_rujukan()`
- `delete_rujukan()`
- `save_rk()`
- `delete_rk()`
- `save_prb()`
- `update_prb()`
- `delete_prb()`
- `save_rencana_kontrol()`
- `update_rencana_kontrol()`
- `delete_rencana_kontrol()`
- `save_spri()`
- `update_spri()`
- `pulang_update()`
- `update_pulang()`
## Views to port (AdminLTE → Blade)

- `/buatsep_view` → `resources/views/bpjs/bpjsvclaim/_buatsep.blade.php`
- `/cek_koneksi_view` → `resources/views/bpjs/bpjsvclaim/_cek_koneksi.blade.php`
- `/list_rujukan_view` → `resources/views/bpjs/bpjsvclaim/_list_rujukan.blade.php`
- `/monitoring_view` → `resources/views/bpjs/bpjsvclaim/_monitoring.blade.php`
- `/ranap_pulang_view` → `resources/views/bpjs/bpjsvclaim/_ranap_pulang.blade.php`
- `/referensi_view` → `resources/views/bpjs/bpjsvclaim/_referensi.blade.php`
- `/rencana_kontrol_view` → `resources/views/bpjs/bpjsvclaim/_rencana_kontrol.blade.php`
- `/rujukan_view` → `resources/views/bpjs/bpjsvclaim/_rujukan.blade.php`
- `/sep_finger_view` → `resources/views/bpjs/bpjsvclaim/_sep_finger.blade.php`
- `/sep_internal_view` → `resources/views/bpjs/bpjsvclaim/_sep_internal.blade.php`
- `/sep_penjaminan_view` → `resources/views/bpjs/bpjsvclaim/_sep_penjaminan.blade.php`
- `finger_form/fcek` → `resources/views/bpjs/bpjsvclaim/finger_form_fcek.blade.php`
- `finger_form/flist` → `resources/views/bpjs/bpjsvclaim/finger_form_flist.blade.php`
- `kontrol_form/flist` → `resources/views/bpjs/bpjsvclaim/kontrol_form_flist.blade.php`
- `monitoring_form/fhistori` → `resources/views/bpjs/bpjsvclaim/monitoring_form_fhistori.blade.php`
- `monitoring_form/fklaim` → `resources/views/bpjs/bpjsvclaim/monitoring_form_fklaim.blade.php`
- `monitoring_form/fkunjungan` → `resources/views/bpjs/bpjsvclaim/monitoring_form_fkunjungan.blade.php`
- `monitoring_form/fraharja` → `resources/views/bpjs/bpjsvclaim/monitoring_form_fraharja.blade.php`
- `print/rujukan` → `resources/views/bpjs/bpjsvclaim/print_rujukan.blade.php`
- `print/sep` → `resources/views/bpjs/bpjsvclaim/print_sep.blade.php`
- `print/srb` → `resources/views/bpjs/bpjsvclaim/print_srb.blade.php`
- `print/surkon` → `resources/views/bpjs/bpjsvclaim/print_surkon.blade.php`
- `pulang_form/fhistori` → `resources/views/bpjs/bpjsvclaim/pulang_form_fhistori.blade.php`
- `pulang_form/fpulang` → `resources/views/bpjs/bpjsvclaim/pulang_form_fpulang.blade.php`
- `pulang_form/fupdate_pulang` → `resources/views/bpjs/bpjsvclaim/pulang_form_fupdate_pulang.blade.php`
- `rujukan_form/fkhusus` → `resources/views/bpjs/bpjsvclaim/rujukan_form_fkhusus.blade.php`
- `rujukan_form/fprb` → `resources/views/bpjs/bpjsvclaim/rujukan_form_fprb.blade.php`
- `rujukan_form/frujukan` → `resources/views/bpjs/bpjsvclaim/rujukan_form_frujukan.blade.php`
- `rujukan_form/fsarana` → `resources/views/bpjs/bpjsvclaim/rujukan_form_fsarana.blade.php`
- `rujukan_form/fspesialis` → `resources/views/bpjs/bpjsvclaim/rujukan_form_fspesialis.blade.php`

## Routes (define explicit + named)

```php
// routes/bpjs.php
Route::prefix('bpjsvclaim')->name('bpjsvclaim.')->middleware(['auth'/*, 'menu:<id>'*/])->group(function () {
    Route::get('/', [BpjsvclaimController::class, 'index'])->name('index');
    // Route::get('/data', [BpjsvclaimController::class, 'data'])->name('data'); // DataTables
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
