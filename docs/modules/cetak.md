# Module: Cetak (print catalog)

> **Phase 10** · domain `interop` · legacy controller `Cetak.php`
> Source of truth for conventions: `../AGENTS.md`, `../06-conventions.md`. Build order: `../03-migration-strategy.md`.

## At a glance

| Metric | Value |
|--------|-------|
| Legacy LOC | 545 |
| Legacy public methods | 23 |
| Legacy views | 15 |
| Menu IDs | _(none extracted — verify in source)_ |
| Risk / split | low — single controller OK |

## Tables touched (extracted — verify & complete from source)

_(see methods / verify in source)_

> Confirm each table's connection in `../04-database.md` (`mysql` / `antrian` / `farmasi` / `genlogs`)
> and create Eloquent models with `$connection`, `$table`, `$primaryKey`, casts.

## Permissions

Gate every route with `menu:<id>` middleware + a `CetakPolicy` verb. Menu IDs: _(none extracted — verify in source)_.
See `../05-auth-and-rbac.md`.

## Actions → methods map (port each)

Every legacy public method needs a Laravel equivalent or an explicit "obsolete" note.

- `index()` → `// TODO map to action`
- `generateBarcode()` → `// TODO map to action`
- `kartupasien()` → `// TODO map to action`
- `kartupasien_back()` → `// TODO map to action`
- `cetak_gelang_pasien()` → `// TODO map to action`
- `general_consent()` → `// TODO map to action`
- `print_status_daftar()` → `// TODO map to action`
- `print_status_daftar_80()` → `// TODO map to action`
- `print_stiker_pasien()` → `// TODO map to action`
- `print_status_reservasi()` → `// TODO map to action`
- `cetak_barcode()` → `// TODO map to action`
- `print_resep_obat()` → `// TODO map to action`
- `print_resep_obat_ranap()` → `// TODO map to action`
- `print_resep_obat_80()` → `// TODO map to action`
- `print_resep_obat_ranap_80()` → `// TODO map to action`
- `print_pdf()` → `// TODO map to action`
- `suratkontrol()` → `// TODO map to action`
- `print_ringkasan_pulang()` → `// TODO map to action`
- `print_ringkasan_pulang_rajal()` → `// TODO map to action`
- `print_ppi()` → `// TODO map to action`
- `print_form_cppt()` → `// TODO map to action`
- `print_operan_dinas()` → `// TODO map to action`

## Views to port (AdminLTE → Blade)

- `/cetak_stiker_pasien_view` → `resources/views/interop/cetak/_cetak_stiker_pasien.blade.php`
- `/print_eresep_80_view` → `resources/views/interop/cetak/_print_eresep_80.blade.php`
- `/print_eresep_ranap_80_view` → `resources/views/interop/cetak/_print_eresep_ranap_80.blade.php`
- `/print_eresep_ranap_view` → `resources/views/interop/cetak/_print_eresep_ranap.blade.php`
- `/print_eresep_view` → `resources/views/interop/cetak/_print_eresep.blade.php`
- `/print_pdf_view` → `resources/views/interop/cetak/_print_pdf.blade.php`
- `/print_statusdaftar_80_view` → `resources/views/interop/cetak/_print_statusdaftar_80.blade.php`
- `/print_statusdaftar_view` → `resources/views/interop/cetak/_print_statusdaftar.blade.php`
- `cetak/general_consent_view` → `resources/views/interop/cetak/cetak_general_consent.blade.php`
- `cetak/print_statusreservasi_view` → `resources/views/interop/cetak/cetak_print_statusreservasi.blade.php`
- `prints/print_cppt` → `resources/views/interop/cetak/prints_print_cppt.blade.php`
- `prints/print_operan_dinas` → `resources/views/interop/cetak/prints_print_operan_dinas.blade.php`
- `prints/print_ppi_view` → `resources/views/interop/cetak/prints_print_ppi.blade.php`
- `prints/print_ringkasan_pulang` → `resources/views/interop/cetak/prints_print_ringkasan_pulang.blade.php`
- `prints/print_ringkasan_pulang_rajal` → `resources/views/interop/cetak/prints_print_ringkasan_pulang_rajal.blade.php`

## Routes (define explicit + named)

```php
// routes/interop.php
Route::prefix('cetak')->name('cetak.')->middleware(['auth'/*, 'menu:<id>'*/])->group(function () {
    Route::get('/', [CetakController::class, 'index'])->name('index');
    // Route::get('/data', [CetakController::class, 'data'])->name('data'); // DataTables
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
