# Module: Farmasi Logistik

> **Phase 7** · domain `pharmacy` · legacy controller `Farmasilogistik.php`
> Source of truth for conventions: `../AGENTS.md`, `../06-conventions.md`. Build order: `../03-migration-strategy.md`.

## At a glance

| Metric | Value |
|--------|-------|
| Legacy LOC | 4901 |
| Legacy public methods | 186 |
| Legacy views | 60 |
| Menu IDs | 199, 225, 292, 293, 294, 296, 297, 298, 299, 300, 303, 305, 306, 307, 308, 309, 310, 311, 312, 328, 332, 340, 341, 585, 643, 657, 669, 670, 681 |
| Risk / split | **HIGH — split into multiple thin controllers** |

## Tables touched (extracted — verify & complete from source)

`employees e`, `f_depo`, `t_admission a`, `t_billing_obat`, `t_billing_obat a`, `t_billing_obat bo`, `t_billing_obat_detail`, `t_billing_obat_detail bod`, `t_hutang_obat_detail hod`, `t_opname`, `t_pemesanan_barang`, `t_pemesanan_barang_detail`, `t_pendaftaran p`, `t_penerimaan_barang a`, `t_penerimaan_barang_detail`, `t_penerimaan_barang_detail pbd`, `t_retur_obat`, `t_retur_obat a`, `t_retur_obat_detail`, `t_retur_obat_detail a`

> Confirm each table's connection in `../04-database.md` (`mysql` / `antrian` / `farmasi` / `genlogs`)
> and create Eloquent models with `$connection`, `$table`, `$primaryKey`, casts.

## Permissions

Gate every route with `menu:<id>` middleware + a `FarmasilogistikPolicy` verb. Menu IDs: 199, 225, 292, 293, 294, 296, 297, 298, 299, 300, 303, 305, 306, 307, 308, 309, 310, 311, 312, 328, 332, 340, 341, 585, 643, 657, 669, 670, 681.
See `../05-auth-and-rbac.md`.

## Proposed controller split (HIGH risk — 186 methods)

This legacy controller is too large for one Laravel controller. Split by sub-feature, e.g.:

- `FarmasilogistikController` — index/landing + shared list screens
- `Farmasilogistik<SubFeature>Controller` — group the write actions below by domain concern
- Move all SQL/business logic into `App\Services\Pharmacy\*` (transactions).

> Fill in the concrete split after reading the legacy methods. Group writes that touch the same
> table-set into one controller + service.
## Actions → methods map (port each)

Every legacy public method needs a Laravel equivalent or an explicit "obsolete" note.

- `index()` → `// TODO map to action`
- `master()` → `// TODO map to action`
- `kategoribarang()` → `// TODO map to action`
- `kategoribarang_getdata()` → `// TODO map to action`
- `kategoribarang_save()` → `// TODO map to action`
- `kategoribarang_del()` → `// TODO map to action`
- `golonganobat()` → `// TODO map to action`
- `golonganobat_getdata()` → `// TODO map to action`
- `golonganobat_save()` → `// TODO map to action`
- `golonganobat_del()` → `// TODO map to action`
- `produsenobat()` → `// TODO map to action`
- `produsenobat_getdata()` → `// TODO map to action`
- `produsenobat_save()` → `// TODO map to action`
- `produsenobat_del()` → `// TODO map to action`
- `jenisbarang()` → `// TODO map to action`
- `jenisbarang_getdata()` → `// TODO map to action`
- `jenisbarang_save()` → `// TODO map to action`
- `jenisbarang_del()` → `// TODO map to action`
- `volume()` → `// TODO map to action`
- `volume_getdata()` → `// TODO map to action`
- `volume_save()` → `// TODO map to action`
- `volume_del()` → `// TODO map to action`
- `signa()` → `// TODO map to action`
- `signa_getdata()` → `// TODO map to action`
- `signa_save()` → `// TODO map to action`
- `signa_del()` → `// TODO map to action`
- `barangnonfarmasi()` → `// TODO map to action`
- `barangfarmasi()` → `// TODO map to action`
- `obat_getdata()` → `// TODO map to action`
- `obat_save()` → `// TODO map to action`
- `obat_del()` → `// TODO map to action`
- `detail_obat()` → `// TODO map to action`
- `detail_obat_save()` → `// TODO map to action`
- `detail_obat_del_not_used()` → `// TODO map to action`
- `barang_nonfarmasi()` → `// TODO map to action`
- `barang_non_farmasi_getdata()` → `// TODO map to action`
- `gudangdepo()` → `// TODO map to action`
- `depo_getdata()` → `// TODO map to action`
- `depo_save()` → `// TODO map to action`
- `depo_del()` → `// TODO map to action`
- `supplier()` → `// TODO map to action`
- `supplier_getdata()` → `// TODO map to action`
- `supplier_save()` → `// TODO map to action`
- `supplier_del()` → `// TODO map to action`
- `satuanobat()` → `// TODO map to action`
- `satuanobat_getdata()` → `// TODO map to action`
- `satuanobat_save()` → `// TODO map to action`
- `satuanobat_del()` → `// TODO map to action`
- `groupobat()` → `// TODO map to action`
- `groupobat_getdata()` → `// TODO map to action`
- `groupobat_save()` → `// TODO map to action`
- `groupobat_del()` → `// TODO map to action`
- `kelompokterapi()` → `// TODO map to action`
- `kelompokterapi_getdata()` → `// TODO map to action`
- `kelompokterapi_save()` → `// TODO map to action`
- `kelompokterapi_del()` → `// TODO map to action`
- `transaksi()` → `// TODO map to action`
- `resepobatrajal()` → `// TODO map to action`
- `form_resepobatrajal()` → `// TODO map to action`
- `resepobatrajal_getdata()` → `// TODO map to action`
- `resepobatranap()` → `// TODO map to action`
- `form_resepobatranap()` → `// TODO map to action`
- `resepobatranap_getdata()` → `// TODO map to action`
- `simpan_resepobatrajal()` → `// TODO map to action`
- `update_statusresepobat()` → `// TODO map to action`
- `penjualanobatrajal()` → `// TODO map to action`
- `penjualanrajal_getdata()` → `// TODO map to action`
- `penjualanrajal_detail()` → `// TODO map to action`
- `penjualanobatranap()` → `// TODO map to action`
- `penjualanranap_getdata()` → `// TODO map to action`
- `penjualanranap_detail()` → `// TODO map to action`
- `penjualanalkesrajal()` → `// TODO map to action`
- `form_penjualanalkesrajal()` → `// TODO map to action`
- `penjualanalkesrajal_getdata()` → `// TODO map to action`
- `penjualanalkesrajal_detail()` → `// TODO map to action`
- `penjualanalkesranap()` → `// TODO map to action`
- `form_penjualanalkesranap()` → `// TODO map to action`
- `penjualanalkesranap_getdata()` → `// TODO map to action`
- `penjualanalkesranap_detail()` → `// TODO map to action`
- `hutang_obat()` → `// TODO map to action`
- `penjualan_hutangobat()` → `// TODO map to action`
- `hutangobat_getdata()` → `// TODO map to action`
- `penjualanhutangobat_detail()` → `// TODO map to action`
- `penjualanhutangobat_save()` → `// TODO map to action`
- `history_hutangobat()` → `// TODO map to action`
- `historyhutangobat_getdata()` → `// TODO map to action`
- `penjualanobatiter()` → `// TODO map to action`
- `penjualaniter_getdata()` → `// TODO map to action`
- `penjualaniter_detail()` → `// TODO map to action`
- `penjualannonpasien()` → `// TODO map to action`
- `penjualannonpasien_getdata()` → `// TODO map to action`
- `penjualannonpasien_edit()` → `// TODO map to action`
- `penjualannonpasien_save()` → `// TODO map to action`
- `penjualannonpasien_detail()` → `// TODO map to action`
- `print_labelobat()` → `// TODO map to action`
- `pendingpenjualan()` → `// TODO map to action`
- `update_penjualan_farmasi()` → `// TODO map to action`
- `ambilobat()` → `// TODO map to action`
- `penjualan_print()` → `// TODO map to action`
- `simpan_alkes()` → `// TODO map to action`
- `returobatrajal()` → `// TODO map to action`
- `returobatrajal_getdata()` → `// TODO map to action`
- `returobatranap()` → `// TODO map to action`
- `returobatranap_getdata()` → `// TODO map to action`
- `form_returrajal()` → `// TODO map to action`
- `form_returranap()` → `// TODO map to action`
- `returrajal_detail()` → `// TODO map to action`
- `returranap_detail()` → `// TODO map to action`
- `simpan_returobat()` → `// TODO map to action`
- `update_returobat()` → `// TODO map to action`
- `returobat_print()` → `// TODO map to action`
- `pemesananbarang()` → `// TODO map to action`
- `pemesananbarang_getdata()` → `// TODO map to action`
- `form_pemesananbarang()` → `// TODO map to action`
- `simpan_pemesananbarang()` → `// TODO map to action`
- `pemesananbarang_detail()` → `// TODO map to action`
- `surat_pemesananbarang()` → `// TODO map to action`
- `generate_newfaktur()` → `// TODO map to action`
- `penerimaanbarang()` → `// TODO map to action`
- `penerimaanbarang_getdata()` → `// TODO map to action`
- `form_penerimaanbarang()` → `// TODO map to action`
- `simpan_penerimaanbarang()` → `// TODO map to action`
- `penerimaanbarang_detail()` → `// TODO map to action`
- `pengembalianbarang()` → `// TODO map to action`
- `pengembalianbarang_getdata()` → `// TODO map to action`
- `form_pengembalianbarang()` → `// TODO map to action`
- `simpan_pengembalianbarang()` → `// TODO map to action`
- `opname_farmasi()` → `// TODO map to action`
- `opnamebarang_getdata()` → `// TODO map to action`
- `form_opname_farmasi()` → `// TODO map to action`
- `get_obat_batch()` → `// TODO map to action`
- `opname_farmasi_detail()` → `// TODO map to action`
- `simpan_opname_farmasi()` → `// TODO map to action`
- `update_status_opname()` → `// TODO map to action`
- `print_opname_farmasi()` → `// TODO map to action`
- `pengajuanpermintaanbarang()` → `// TODO map to action`
- `validasi_permintaan()` → `// TODO map to action`
- `pengajuanbarang_getdata()` → `// TODO map to action`
- `form_pengajuan_barang()` → `// TODO map to action`
- `simpan_pengajuan_barang()` → `// TODO map to action`
- `pengajuan_barang_detail()` → `// TODO map to action`
- `update_status_permintaan()` → `// TODO map to action`
- `print_transferbarang()` → `// TODO map to action`
- `monitoring_stok()` → `// TODO map to action`
- `monitoring_stok_getdata()` → `// TODO map to action`
- `monitoring_stok_detail()` → `// TODO map to action`
- `monitoring_stok_detail_getdata()` → `// TODO map to action`
- `lap_penjualan()` → `// TODO map to action`
- `laporan_penjualanbarang()` → `// TODO map to action`
- `laporan_penjualanbarang_getdata()` → `// TODO map to action`
- `laporan_penjualankronis()` → `// TODO map to action`
- `laporan_penjualankronis_getdata()` → `// TODO map to action`
- `laporan_penjualannarkotika()` → `// TODO map to action`
- `laporan_penjualannarkotika_getdata()` → `// TODO map to action`
- `laporan_penjualandpjp()` → `// TODO map to action`
- `laporan_penjualandpjp_getdata()` → `// TODO map to action`
- `laporan_penjualanbayar()` → `// TODO map to action`
- `laporan_penjualanbayar_getdata()` → `// TODO map to action`
- `laporan_penjualanrajal()` → `// TODO map to action`
- `laporan_penjualanrajal_getdata()` → `// TODO map to action`
- `laporan_penjualanranap()` → `// TODO map to action`
- `laporan_penjualanranap_getdata()` → `// TODO map to action`
- `lap_pembelian()` → `// TODO map to action`
- `laporan_penerimaanbarang()` → `// TODO map to action`
- `laporan_penerimaanbarang_getdata()` → `// TODO map to action`
- `lap_inventory()` → `// TODO map to action`
- `laporan_kartustok()` → `// TODO map to action`
- `laporan_stokopname()` → `// TODO map to action`
- `laporan_stokopname_getdata()` → `// TODO map to action`
- `lap_kartustokfarmasi()` → `// TODO map to action`
- `laporankartustok_getdata()` → `// TODO map to action`
- `laporankartustok_detail()` → `// TODO map to action`
- `lap_penjualanfarmasi()` → `// TODO map to action`
- `lap_penjualan_getdata()` → `// TODO map to action`
- `lap_jumlahpemakaian()` → `// TODO map to action`
- `lap_jmlpemakaian_getdata()` → `// TODO map to action`
- `lap_stokfarmasi()` → `// TODO map to action`
- `lap_stokfarmasi_getdata()` → `// TODO map to action`
- `autocomplete_obat()` → `// TODO map to action`
- `autocomplete_bmhp()` → `// TODO map to action`
- `autocomplete_barang_supplier()` → `// TODO map to action`
- `autocomplete_depo()` → `// TODO map to action`
- `autocomplete_supplier()` → `// TODO map to action`
- `autocomplete_oba_detail()` → `// TODO map to action`
- `autocomplete_koderm()` → `// TODO map to action`

## DataTables endpoints (server-side)

These legacy methods return `{draw, recordsTotal, recordsFiltered, data}` — port via `DataTableService` (`../06-conventions.md` §3):

- `kategoribarang_getdata()` → `GET .../data` 
- `golonganobat_getdata()` → `GET .../data` 
- `produsenobat_getdata()` → `GET .../data` 
- `jenisbarang_getdata()` → `GET .../data` 
- `volume_getdata()` → `GET .../data` 
- `signa_getdata()` → `GET .../data` 
- `obat_getdata()` → `GET .../data` 
- `barang_non_farmasi_getdata()` → `GET .../data` 
- `depo_getdata()` → `GET .../data` 
- `supplier_getdata()` → `GET .../data` 
- `satuanobat_getdata()` → `GET .../data` 
- `groupobat_getdata()` → `GET .../data` 
- `kelompokterapi_getdata()` → `GET .../data` 
- `resepobatrajal_getdata()` → `GET .../data` 
- `resepobatranap_getdata()` → `GET .../data` 
- `penjualanrajal_getdata()` → `GET .../data` 
- `penjualanranap_getdata()` → `GET .../data` 
- `penjualanalkesrajal_getdata()` → `GET .../data` 
- `penjualanalkesranap_getdata()` → `GET .../data` 
- `hutangobat_getdata()` → `GET .../data` 
- `historyhutangobat_getdata()` → `GET .../data` 
- `penjualaniter_getdata()` → `GET .../data` 
- `penjualannonpasien_getdata()` → `GET .../data` 
- `returobatrajal_getdata()` → `GET .../data` 
- `returobatranap_getdata()` → `GET .../data` 
- `pemesananbarang_getdata()` → `GET .../data` 
- `penerimaanbarang_getdata()` → `GET .../data` 
- `pengembalianbarang_getdata()` → `GET .../data` 
- `opnamebarang_getdata()` → `GET .../data` 
- `pengajuanbarang_getdata()` → `GET .../data` 
- `monitoring_stok_getdata()` → `GET .../data` 
- `monitoring_stok_detail_getdata()` → `GET .../data` 
- `laporan_penjualanbarang_getdata()` → `GET .../data` 
- `laporan_penjualankronis_getdata()` → `GET .../data` 
- `laporan_penjualannarkotika_getdata()` → `GET .../data` 
- `laporan_penjualandpjp_getdata()` → `GET .../data` 
- `laporan_penjualanbayar_getdata()` → `GET .../data` 
- `laporan_penjualanrajal_getdata()` → `GET .../data` 
- `laporan_penjualanranap_getdata()` → `GET .../data` 
- `laporan_penerimaanbarang_getdata()` → `GET .../data` 
- `laporan_stokopname_getdata()` → `GET .../data` 
- `laporankartustok_getdata()` → `GET .../data` 
- `lap_penjualan_getdata()` → `GET .../data` 
- `lap_jmlpemakaian_getdata()` → `GET .../data` 
- `lap_stokfarmasi_getdata()` → `GET .../data` 
## Write actions (need FormRequest + Policy + Service + transaction)

- `kategoribarang_save()`
- `kategoribarang_del()`
- `golonganobat_save()`
- `golonganobat_del()`
- `produsenobat_save()`
- `produsenobat_del()`
- `jenisbarang_save()`
- `jenisbarang_del()`
- `volume_save()`
- `volume_del()`
- `signa_save()`
- `signa_del()`
- `obat_save()`
- `obat_del()`
- `detail_obat_save()`
- `detail_obat_del_not_used()`
- `depo_save()`
- `depo_del()`
- `supplier_save()`
- `supplier_del()`
- `satuanobat_save()`
- `satuanobat_del()`
- `groupobat_save()`
- `groupobat_del()`
- `kelompokterapi_save()`
- `kelompokterapi_del()`
- `simpan_resepobatrajal()`
- `update_statusresepobat()`
- `penjualanhutangobat_save()`
- `penjualannonpasien_save()`
- `update_penjualan_farmasi()`
- `simpan_alkes()`
- `simpan_returobat()`
- `update_returobat()`
- `simpan_pemesananbarang()`
- `simpan_penerimaanbarang()`
- `simpan_pengembalianbarang()`
- `simpan_opname_farmasi()`
- `update_status_opname()`
- `validasi_permintaan()`
- `simpan_pengajuan_barang()`
- `update_status_permintaan()`
## Views to port (AdminLTE → Blade)

- `barang_farmasi_view` → `resources/views/pharmacy/farmasilogistik/barang_farmasi.blade.php`
- `barang_nonfarmasi_view` → `resources/views/pharmacy/farmasilogistik/barang_nonfarmasi.blade.php`
- `depo_view` → `resources/views/pharmacy/farmasilogistik/depo.blade.php`
- `detail_obat_view` → `resources/views/pharmacy/farmasilogistik/detail_obat.blade.php`
- `golongan_obat_view` → `resources/views/pharmacy/farmasilogistik/golongan_obat.blade.php`
- `group_obat_view` → `resources/views/pharmacy/farmasilogistik/group_obat.blade.php`
- `inventory/monitoring_stok_detail` → `resources/views/pharmacy/farmasilogistik/inventory_monitoring_stok_detail.blade.php`
- `inventory/monitoring_stok_view` → `resources/views/pharmacy/farmasilogistik/inventory_monitoring_stok.blade.php`
- `inventory/permintaan_barang_detail` → `resources/views/pharmacy/farmasilogistik/inventory_permintaan_barang_detail.blade.php`
- `inventory/permintaan_barang_form` → `resources/views/pharmacy/farmasilogistik/inventory_permintaan_barang_form.blade.php`
- `inventory/permintaan_barang_validasi_view` → `resources/views/pharmacy/farmasilogistik/inventory_permintaan_barang_validasi.blade.php`
- `inventory/permintaan_barang_view` → `resources/views/pharmacy/farmasilogistik/inventory_permintaan_barang.blade.php`
- `inventory/stok_opname_detail` → `resources/views/pharmacy/farmasilogistik/inventory_stok_opname_detail.blade.php`
- `inventory/stok_opname_form` → `resources/views/pharmacy/farmasilogistik/inventory_stok_opname_form.blade.php`
- `inventory/stok_opname_view` → `resources/views/pharmacy/farmasilogistik/inventory_stok_opname.blade.php`
- `jenis_barang_view` → `resources/views/pharmacy/farmasilogistik/jenis_barang.blade.php`
- `kategori_barang_view` → `resources/views/pharmacy/farmasilogistik/kategori_barang.blade.php`
- `kelompok_terapi_view` → `resources/views/pharmacy/farmasilogistik/kelompok_terapi.blade.php`
- `laporan/inventory/laporan_kartustok_view` → `resources/views/pharmacy/farmasilogistik/laporan_inventory_laporan_kartustok.blade.php`
- `laporan/inventory/laporan_stokopname_view` → `resources/views/pharmacy/farmasilogistik/laporan_inventory_laporan_stokopname.blade.php`
- `laporan/kartu_stok_detail` → `resources/views/pharmacy/farmasilogistik/laporan_kartu_stok_detail.blade.php`
- `laporan/lap_jumlah_pemakaian` → `resources/views/pharmacy/farmasilogistik/laporan_lap_jumlah_pemakaian.blade.php`
- `laporan/lap_kartustok_view` → `resources/views/pharmacy/farmasilogistik/laporan_lap_kartustok.blade.php`
- `laporan/lap_penjualan_farmasi_view` → `resources/views/pharmacy/farmasilogistik/laporan_lap_penjualan_farmasi.blade.php`
- `laporan/lap_stok_farmasi` → `resources/views/pharmacy/farmasilogistik/laporan_lap_stok_farmasi.blade.php`
- `laporan/laporan_inventory_view` → `resources/views/pharmacy/farmasilogistik/laporan_laporan_inventory.blade.php`
- `laporan/laporan_pembelian_view` → `resources/views/pharmacy/farmasilogistik/laporan_laporan_pembelian.blade.php`
- `laporan/laporan_penjualan_view` → `resources/views/pharmacy/farmasilogistik/laporan_laporan_penjualan.blade.php`
- `laporan/pembelian/laporan_penerimaanbarang_view` → `resources/views/pharmacy/farmasilogistik/laporan_pembelian_laporan_penerimaanbarang.blade.php`
- `laporan/penjualan/laporan_penjualanbarang_view` → `resources/views/pharmacy/farmasilogistik/laporan_penjualan_laporan_penjualanbarang.blade.php`
- `laporan/penjualan/laporan_penjualanbayar_view` → `resources/views/pharmacy/farmasilogistik/laporan_penjualan_laporan_penjualanbayar.blade.php`
- `laporan/penjualan/laporan_penjualandpjp_view` → `resources/views/pharmacy/farmasilogistik/laporan_penjualan_laporan_penjualandpjp.blade.php`
- `laporan/penjualan/laporan_penjualankronis_view` → `resources/views/pharmacy/farmasilogistik/laporan_penjualan_laporan_penjualankronis.blade.php`
- `laporan/penjualan/laporan_penjualannarkotika_view` → `resources/views/pharmacy/farmasilogistik/laporan_penjualan_laporan_penjualannarkotika.blade.php`
- `laporan/penjualan/laporan_penjualanrajal_view` → `resources/views/pharmacy/farmasilogistik/laporan_penjualan_laporan_penjualanrajal.blade.php`
- `laporan/penjualan/laporan_penjualanranap_view` → `resources/views/pharmacy/farmasilogistik/laporan_penjualan_laporan_penjualanranap.blade.php`
- `pembelian/pemesanan_barang_detail` → `resources/views/pharmacy/farmasilogistik/pembelian_pemesanan_barang_detail.blade.php`
- `pembelian/pemesanan_barang_form` → `resources/views/pharmacy/farmasilogistik/pembelian_pemesanan_barang_form.blade.php`
- `pembelian/pemesanan_barang_view` → `resources/views/pharmacy/farmasilogistik/pembelian_pemesanan_barang.blade.php`
- `pembelian/penerimaan_barang_detail` → `resources/views/pharmacy/farmasilogistik/pembelian_penerimaan_barang_detail.blade.php`
- `pembelian/penerimaan_barang_form` → `resources/views/pharmacy/farmasilogistik/pembelian_penerimaan_barang_form.blade.php`
- `pembelian/penerimaan_barang_view` → `resources/views/pharmacy/farmasilogistik/pembelian_penerimaan_barang.blade.php`
- `pembelian/pengembalian_barang_form` → `resources/views/pharmacy/farmasilogistik/pembelian_pengembalian_barang_form.blade.php`
- `pembelian/pengembalian_barang_view` → `resources/views/pharmacy/farmasilogistik/pembelian_pengembalian_barang.blade.php`
- `print/label_obat` → `resources/views/pharmacy/farmasilogistik/print_label_obat.blade.php`
- `print/nota_retur` → `resources/views/pharmacy/farmasilogistik/print_nota_retur.blade.php`
- `print/opname_barang` → `resources/views/pharmacy/farmasilogistik/print_opname_barang.blade.php`
- `print/struk_penjualan` → `resources/views/pharmacy/farmasilogistik/print_struk_penjualan.blade.php`
- `print/surat_pesanan` → `resources/views/pharmacy/farmasilogistik/print_surat_pesanan.blade.php`
- `print/transfer_barang` → `resources/views/pharmacy/farmasilogistik/print_transfer_barang.blade.php`
- `produsen_obat_view` → `resources/views/pharmacy/farmasilogistik/produsen_obat.blade.php`
- `satuan_obat_view` → `resources/views/pharmacy/farmasilogistik/satuan_obat.blade.php`
- `signa_view` → `resources/views/pharmacy/farmasilogistik/signa.blade.php`
- `supplier_view` → `resources/views/pharmacy/farmasilogistik/supplier.blade.php`
- `transaksi/datatables/historyhutangobat` → `resources/views/pharmacy/farmasilogistik/transaksi_datatables_historyhutangobat.blade.php`
- `transaksi/datatables/penjualanhutangobat` → `resources/views/pharmacy/farmasilogistik/transaksi_datatables_penjualanhutangobat.blade.php`
- `transaksi/penjualan_detail_iter` → `resources/views/pharmacy/farmasilogistik/transaksi_penjualan_detail_iter.blade.php`
- `transaksi/penjualan_detail_nonpasien` → `resources/views/pharmacy/farmasilogistik/transaksi_penjualan_detail_nonpasien.blade.php`
- `transaksi/penjualan_detail_rajal` → `resources/views/pharmacy/farmasilogistik/transaksi_penjualan_detail_rajal.blade.php`
- `transaksi/penjualan_detail_ranap` → `resources/views/pharmacy/farmasilogistik/transaksi_penjualan_detail_ranap.blade.php`

## Routes (define explicit + named)

```php
// routes/pharmacy.php
Route::prefix('farmasilogistik')->name('farmasilogistik.')->middleware(['auth'/*, 'menu:<id>'*/])->group(function () {
    Route::get('/', [FarmasilogistikController::class, 'index'])->name('index');
    // Route::get('/data', [FarmasilogistikController::class, 'data'])->name('data'); // DataTables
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
