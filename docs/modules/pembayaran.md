# Module: Pembayaran (billing/cashier)

> **Phase 8** · domain `billing` · legacy controller `Pembayaran.php`
> Source of truth for conventions: `../AGENTS.md`, `../06-conventions.md`. Build order: `../03-migration-strategy.md`.

## At a glance

| Metric | Value |
|--------|-------|
| Legacy LOC | 1459 |
| Legacy public methods | 64 |
| Legacy views | 35 |
| Menu IDs | 106, 108, 238, 239, 240, 248, 682, 97 |
| Risk / split | **HIGH — split into multiple thin controllers** |

## Tables touched (extracted — verify & complete from source)

`t_bayar_nonpasien`, `t_billing_detail`, `t_billing_detail_lain`, `t_billing_lain`, `t_deposit_ranap`, `tmp_cartbayar`

> Confirm each table's connection in `../04-database.md` (`mysql` / `antrian` / `farmasi` / `genlogs`)
> and create Eloquent models with `$connection`, `$table`, `$primaryKey`, casts.

## Permissions

Gate every route with `menu:<id>` middleware + a `PembayaranPolicy` verb. Menu IDs: 106, 108, 238, 239, 240, 248, 682, 97.
See `../05-auth-and-rbac.md`.

## Proposed controller split (HIGH risk — 64 methods)

This legacy controller is too large for one Laravel controller. Split by sub-feature, e.g.:

- `PembayaranController` — index/landing + shared list screens
- `Pembayaran<SubFeature>Controller` — group the write actions below by domain concern
- Move all SQL/business logic into `App\Services\Billing\*` (transactions).

> Fill in the concrete split after reading the legacy methods. Group writes that touch the same
> table-set into one controller + service.
## Actions → methods map (port each)

Every legacy public method needs a Laravel equivalent or an explicit "obsolete" note.

- `index()` → `// TODO map to action`
- `billrawatjalan()` → `// TODO map to action`
- `billrajal_getdata()` → `// TODO map to action`
- `billrajal_proses()` → `// TODO map to action`
- `print_kwitansi_bank()` → `// TODO map to action`
- `print_kwitansi_bayar()` → `// TODO map to action`
- `print_kwitansi_bayar_a4()` → `// TODO map to action`
- `print_kwitansi_detail()` → `// TODO map to action`
- `print_kwitansi_sementara()` → `// TODO map to action`
- `form_keringanan()` → `// TODO map to action`
- `proses_keringanan()` → `// TODO map to action`
- `set_batal()` → `// TODO map to action`
- `set_lunas()` → `// TODO map to action`
- `proses_cek()` → `// TODO map to action`
- `input_tindakan_rajal()` → `// TODO map to action`
- `billrawatinap()` → `// TODO map to action`
- `pasien_getdata_billranap()` → `// TODO map to action`
- `billranap_proses()` → `// TODO map to action`
- `print_kwitansi_bank_ranap()` → `// TODO map to action`
- `print_kwitansi_bayar_ranap()` → `// TODO map to action`
- `print_kwitansi_kategori_ranap()` → `// TODO map to action`
- `print_kwitansi_sementara_ranap()` → `// TODO map to action`
- `input_tindakan_ranap()` → `// TODO map to action`
- `depositrawatinap()` → `// TODO map to action`
- `pasien_getdata_deposit()` → `// TODO map to action`
- `tambahdeposit()` → `// TODO map to action`
- `proses_deposit_ranap()` → `// TODO map to action`
- `deposit_delete()` → `// TODO map to action`
- `cetak_deposit_ranap()` → `// TODO map to action`
- `hutangpasien()` → `// TODO map to action`
- `pasien_getdata_hutang()` → `// TODO map to action`
- `hutangpasien_save()` → `// TODO map to action`
- `hutangpasien_save_1()` → `// TODO map to action`
- `hutangpasien_del()` → `// TODO map to action`
- `input_hutang()` → `// TODO map to action`
- `rekapperpetugas()` → `// TODO map to action`
- `rekaprajal()` → `// TODO map to action`
- `rekaprajal_getdata()` → `// TODO map to action`
- `rekapranap()` → `// TODO map to action`
- `rekapranap_getdata()` → `// TODO map to action`
- `cartbill_tmp_save()` → `// TODO map to action`
- `cartbill_tmp_save_ranap()` → `// TODO map to action`
- `cartbill_tmp()` → `// TODO map to action`
- `cartbill_tmp_batal()` → `// TODO map to action`
- `cartbill_save_bayar()` → `// TODO map to action`
- `cartbill_save_bayar_ranap()` → `// TODO map to action`
- `bill_farmasi_nonpasien()` → `// TODO map to action`
- `bill_nonpasien_getdata()` → `// TODO map to action`
- `bill_nonpasien_proses()` → `// TODO map to action`
- `save_bayar_nonpasien()` → `// TODO map to action`
- `bill_nonpasien_unlock()` → `// TODO map to action`
- `unlock_bayar_nonpasien_save()` → `// TODO map to action`
- `cetak_kwitansi_nonpasien()` → `// TODO map to action`
- `cetak_kwitansi_nonpasien_dot()` → `// TODO map to action`
- `bill_lainnya()` → `// TODO map to action`
- `bill_lainnya_getdata()` → `// TODO map to action`
- `bill_lainnya_save()` → `// TODO map to action`
- `bill_lainnya_del()` → `// TODO map to action`
- `bill_lainnya_detail()` → `// TODO map to action`
- `print_lainnya_carbon()` → `// TODO map to action`
- `print_lainnya_80()` → `// TODO map to action`
- `bill_lainnya_unlock()` → `// TODO map to action`
- `unlock_lainnya_nonpasien_save()` → `// TODO map to action`

## DataTables endpoints (server-side)

These legacy methods return `{draw, recordsTotal, recordsFiltered, data}` — port via `DataTableService` (`../06-conventions.md` §3):

- `billrajal_getdata()` → `GET .../data` 
- `pasien_getdata_billranap()` → `GET .../data` 
- `pasien_getdata_deposit()` → `GET .../data` 
- `pasien_getdata_hutang()` → `GET .../data` 
- `rekaprajal_getdata()` → `GET .../data` 
- `rekapranap_getdata()` → `GET .../data` 
- `bill_nonpasien_getdata()` → `GET .../data` 
- `bill_lainnya_getdata()` → `GET .../data` 
## Write actions (need FormRequest + Policy + Service + transaction)

- `billrajal_proses()`
- `proses_keringanan()`
- `set_batal()`
- `proses_cek()`
- `billranap_proses()`
- `proses_deposit_ranap()`
- `deposit_delete()`
- `hutangpasien_save()`
- `hutangpasien_save_1()`
- `hutangpasien_del()`
- `cartbill_tmp_save()`
- `cartbill_tmp_save_ranap()`
- `cartbill_tmp_batal()`
- `cartbill_save_bayar()`
- `cartbill_save_bayar_ranap()`
- `bill_nonpasien_proses()`
- `save_bayar_nonpasien()`
- `unlock_bayar_nonpasien_save()`
- `bill_lainnya_save()`
- `bill_lainnya_del()`
- `unlock_lainnya_nonpasien_save()`
## Views to port (AdminLTE → Blade)

- `bill_farmasi_nonpasien_view` → `resources/views/billing/pembayaran/bill_farmasi_nonpasien.blade.php`
- `bill_lainnya_detail_view` → `resources/views/billing/pembayaran/bill_lainnya_detail.blade.php`
- `bill_lainnya_view` → `resources/views/billing/pembayaran/bill_lainnya.blade.php`
- `bill_nonpasien_proses_view` → `resources/views/billing/pembayaran/bill_nonpasien_proses.blade.php`
- `bill_rajal_proses_view` → `resources/views/billing/pembayaran/bill_rajal_proses.blade.php`
- `bill_rajal_view` → `resources/views/billing/pembayaran/bill_rajal.blade.php`
- `bill_ranap_proses_view` → `resources/views/billing/pembayaran/bill_ranap_proses.blade.php`
- `bill_ranap_view` → `resources/views/billing/pembayaran/bill_ranap.blade.php`
- `billrajal_prosescek_view` → `resources/views/billing/pembayaran/billrajal_prosescek.blade.php`
- `cartbill_tmp_view` → `resources/views/billing/pembayaran/cartbill_tmp.blade.php`
- `cetak_deposit_ranap_view` → `resources/views/billing/pembayaran/cetak_deposit_ranap.blade.php`
- `cetak_kwitansi_nonpasien_dot_view` → `resources/views/billing/pembayaran/cetak_kwitansi_nonpasien_dot.blade.php`
- `cetak_kwitansi_nonpasien_view` → `resources/views/billing/pembayaran/cetak_kwitansi_nonpasien.blade.php`
- `deposit_ranap_view` → `resources/views/billing/pembayaran/deposit_ranap.blade.php`
- `form_keringanan_view` → `resources/views/billing/pembayaran/form_keringanan.blade.php`
- `hutang_pasien_view` → `resources/views/billing/pembayaran/hutang_pasien.blade.php`
- `input_hutang_pasien_view` → `resources/views/billing/pembayaran/input_hutang_pasien.blade.php`
- `input_tindakan_rajal_view` → `resources/views/billing/pembayaran/input_tindakan_rajal.blade.php`
- `input_tindakan_ranap_view` → `resources/views/billing/pembayaran/input_tindakan_ranap.blade.php`
- `print_kwitansi_bank_ranap_view` → `resources/views/billing/pembayaran/print_kwitansi_bank_ranap.blade.php`
- `print_kwitansi_bank_view` → `resources/views/billing/pembayaran/print_kwitansi_bank.blade.php`
- `print_kwitansi_bayar_a4_view` → `resources/views/billing/pembayaran/print_kwitansi_bayar_a4.blade.php`
- `print_kwitansi_bayar_ranap_view` → `resources/views/billing/pembayaran/print_kwitansi_bayar_ranap.blade.php`
- `print_kwitansi_bayar_view` → `resources/views/billing/pembayaran/print_kwitansi_bayar.blade.php`
- `print_kwitansi_detail_view` → `resources/views/billing/pembayaran/print_kwitansi_detail.blade.php`
- `print_kwitansi_kategori_ranap_view` → `resources/views/billing/pembayaran/print_kwitansi_kategori_ranap.blade.php`
- `print_kwitansi_sementara_ranap_view` → `resources/views/billing/pembayaran/print_kwitansi_sementara_ranap.blade.php`
- `print_kwitansi_sementara_view` → `resources/views/billing/pembayaran/print_kwitansi_sementara.blade.php`
- `prints/print_lainnya_80` → `resources/views/billing/pembayaran/prints_print_lainnya_80.blade.php`
- `prints/print_lainnya_carbon` → `resources/views/billing/pembayaran/prints_print_lainnya_carbon.blade.php`
- `rekap_rajal_view` → `resources/views/billing/pembayaran/rekap_rajal.blade.php`
- `rekap_ranap_view` → `resources/views/billing/pembayaran/rekap_ranap.blade.php`
- `tambahdeposit_view` → `resources/views/billing/pembayaran/tambahdeposit.blade.php`
- `unlock_bayar_nonpasien` → `resources/views/billing/pembayaran/unlock_bayar_nonpasien.blade.php`
- `unlock_lainnya_nonpasien` → `resources/views/billing/pembayaran/unlock_lainnya_nonpasien.blade.php`

## Routes (define explicit + named)

```php
// routes/billing.php
Route::prefix('pembayaran')->name('pembayaran.')->middleware(['auth'/*, 'menu:<id>'*/])->group(function () {
    Route::get('/', [PembayaranController::class, 'index'])->name('index');
    // Route::get('/data', [PembayaranController::class, 'data'])->name('data'); // DataTables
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
