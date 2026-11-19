<?= $this->extend('tpl/main') ?>
<?= $this->section('content') ?>
<?php

use App\Helpers\BpjsHelper;

$helper = new BpjsHelper();
$editAsal = $editHasil = null;
if (!empty($repack['details'])) {
    foreach ($repack['details'] as $detailEdit) {
        if ($detailEdit['JENIS'] === 'ASAL') $editAsal = $detailEdit;
        if ($detailEdit['JENIS'] === 'HASIL') $editHasil = $detailEdit;
    }
}
?>
<link href="<?= CSS_URL ?>spinner-overlay.css" rel="stylesheet" type="text/css">
<link href="<?= CSS_URL ?>autocomplate-farmasi.css" rel="stylesheet" type="text/css">
<div id="overlay">
    <div class="w-100 d-flex justify-content-center align-items-center">
        <div class="spinner"></div>
    </div>
</div>

<form role="form" id="formRepacking" method="post" autocomplete="off">
    <input type="hidden" id="repacking_id" value="<?= (int)($repack['ID'] ?? 0) ?>">
    <section class="content">
        <div class="card card-outline card-info">
            <div class="card-header">
                <h3 class="card-title"><i class="fa fa-boxes"></i> Transaksi Repacking BHP / Obat</h3>
                <div class="card-tools">
                    <button id="save" type="button" class="btn btn-sm btn-primary"><i class="fa fa-save"></i> Simpan Transaksi</button>
                    <a href="<?= base_url('farmasilogistik/repacking') ?>" class="btn btn-sm btn-secondary"><i class="fa fa-arrow-left"></i> Kembali</a>
                </div>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="depo">Depo / Gudang Lokasi Repacking</label>
                            <select id="depo" name="depo" class="form-control form-control-sm" required>
                                <option value="">[Pilih Depo]</option>
                                <?php foreach ($depo_list as $dp): ?>
                                    <option value="<?= $dp['ID'] ?>" <?= (string)($repack['IDDEPO'] ?? '') === (string)$dp['ID'] ? 'selected' : '' ?>><?= $dp['NAMA'] ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="tanggal">Tanggal Repacking</label>
                            <?= text_date('tanggal', !empty($repack['TANGGAL']) ? dateformatindo($repack['TANGGAL'], 71) : date('d-m-Y'), '20', 'required tgl-format', '[Tanggal]') ?>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="keterangan">Keterangan / Memo</label>
                            <textarea id="keterangan" name="keterangan" class="form-control form-control-sm" rows="1" placeholder="Masukkan keterangan (misal: repack alkohol 1L ke 100ml)"><?= esc($repack['KETERANGAN'] ?? '') ?></textarea>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <div class="row px-3">
        <!-- Panel Barang Asal -->
        <div class="col-md-6">
            <div class="card card-outline card-warning">
                <div class="card-header">
                    <h3 class="card-title text-warning"><i class="fa fa-arrow-circle-down"></i> 1. Barang Asal (Bulk / Bahan Baku)</h3>
                </div>
                <div class="card-body" style="min-height: 280px;">
                    <div class="form-group">
                        <label for="cari_barang_asal">Cari Barang Asal (Ketik nama/kode obat di depo terpilih)</label>
                        <input type="text" id="cari_barang_asal" class="form-control form-control-sm" value="<?= esc($editAsal['BARANG_PROD'] ?? '') ?>" placeholder="Ketik nama atau kode barang..." <?= empty($repack) ? 'disabled' : '' ?>>
                        <small class="text-muted">Pilih Depo terlebih dahulu untuk mengaktifkan pencarian.</small>
                    </div>

                    <input type="hidden" id="id_obat_asal" name="id_obat_asal" value="<?= esc($editAsal['ID_BARANG'] ?? '') ?>">
                    <input type="hidden" id="id_batch_asal" name="id_batch_asal" value="<?= esc($editAsal['KODE_BATCH_DETAIL'] ?? '') ?>">
                    <input type="hidden" id="hna_kecil_asal" name="hna_kecil_asal" value="<?= esc($editAsal['HNA_BATCH'] ?? $editAsal['HNA'] ?? '') ?>">

                    <div class="row mt-3">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>No. Batch</label>
                                <input type="text" id="batch_no_asal" class="form-control form-control-sm bg-light" value="<?= esc($editAsal['BATCH_NO'] ?? '') ?>" readonly>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Tanggal Expired</label>
                                <input type="text" id="tgl_expired_asal" class="form-control form-control-sm bg-light" value="<?= !empty($editAsal['TGL_EXPIRED']) ? dateformatindo($editAsal['TGL_EXPIRED'], 71) : '' ?>" readonly>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Stok Tersedia (Sistem)</label>
                                <div class="input-group input-group-sm">
                                    <input type="text" id="stok_asal" class="form-control bg-light" value="<?= isset($editAsal['STOK_BATCH']) ? $helper->formatAngka($editAsal['STOK_BATCH'], 3) : '' ?>" readonly>
                                    <div class="input-group-append">
                                        <span class="input-group-text" id="satuan_asal_lbl"><?= esc($editAsal['SATUAN_KECIL'] ?? '-') ?></span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="text-danger">Jumlah yang Di-repack (Qty Keluar)</label>
                                <input type="text" id="qty_asal" name="qty_asal" class="form-control form-control-sm angka text-danger font-weight-bold" value="<?= isset($editAsal['QTY']) ? $helper->formatAngka($editAsal['QTY'], 3) : '' ?>" placeholder="0" required>
                                <input type="hidden" id="hpp_asal" name="hpp_asal" value="<?= esc($editAsal['HPP_BATCH'] ?? $editAsal['HPP'] ?? '') ?>">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Panel Barang Hasil -->
        <div class="col-md-6">
            <div class="card card-outline card-success">
                <div class="card-header">
                    <h3 class="card-title text-success"><i class="fa fa-arrow-circle-up"></i> 2. Barang Hasil Repacking (Kemasan Baru)</h3>
                </div>
                <div class="card-body" style="min-height: 280px;">
                    <div class="form-group">
                        <label for="cari_barang_hasil">Cari Barang Hasil (Ketik nama/kode obat master)</label>
                        <input type="text" id="cari_barang_hasil" class="form-control form-control-sm" value="<?= esc($editHasil['BARANG_PROD'] ?? '') ?>" placeholder="Ketik nama atau kode barang hasil...">
                    </div>

                    <input type="hidden" id="id_obat_hasil" name="id_obat_hasil" value="<?= esc($editHasil['ID_BARANG'] ?? '') ?>">
                    <input type="hidden" id="isi_satuan_hasil" name="isi_satuan_hasil" value="<?= esc($editHasil['ISI_SATUAN'] ?? '') ?>">

                    <div class="row mt-3">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="text-primary">No. Batch Baru</label>
                                <input type="text" id="batch_hasil_no" name="batch_hasil_no" class="form-control form-control-sm text-primary font-weight-bold" value="<?= esc($editHasil['BATCH_NO'] ?? '') ?>" placeholder="Input nomor batch baru..." required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="text-primary">Tanggal Expired Baru</label>
                                <?= text_date('tgl_expired_hasil', !empty($editHasil['TGL_EXPIRED']) ? dateformatindo($editHasil['TGL_EXPIRED'], 71) : '', '20', 'required tgl-format', '[Tanggal Expired]', 'data-min-date="0d"') ?>
                            </div>
                        </div>
                    </div>

                    <div class="row align-items-end">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label class="text-success">Jumlah Hasil (Qty Masuk)</label>
                                <div class="input-group input-group-sm">
                                    <input type="text" id="qty_hasil" name="qty_hasil" class="form-control text-success font-weight-bold" value="<?= isset($editHasil['QTY']) ? $helper->formatAngka($editHasil['QTY'], 3) : '' ?>" placeholder="0" required>
                                    <div class="input-group-append">
                                        <span class="input-group-text" id="satuan_hasil_lbl"><?= esc($editHasil['SATUAN_KECIL'] ?? '-') ?></span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label class="text-primary">Margin Umum (%)</label>
                                <input type="text" id="margin_hasil" name="margin_hasil" class="form-control form-control-sm text-primary font-weight-bold" placeholder="0" value="<?= isset($editHasil['MARGIN']) ? $helper->formatAngka($editHasil['MARGIN'], 2) : '25' ?>">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label class="text-primary">Margin BPJS (%)</label>
                                <input type="text" id="margin_bpjs_hasil" name="margin_bpjs_hasil" class="form-control form-control-sm text-primary font-weight-bold" placeholder="0" value="<?= isset($editHasil['MARGIN_BPJS']) ? $helper->formatAngka($editHasil['MARGIN_BPJS'], 2) : '20' ?>">
                            </div>
                        </div>
                    </div>

                    <div class="row align-items-end mt-2">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label class="text-info">Estimasi HPP</label>
                                <div class="input-group input-group-sm">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text">Rp</span>
                                    </div>
                                    <input type="text" id="estimasi_hpp_lbl" class="form-control bg-light font-weight-bold text-info" readonly value="0">
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label class="text-info">Estimasi Jual Umum</label>
                                <div class="input-group input-group-sm">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text">Rp</span>
                                    </div>
                                    <input type="text" id="estimasi_harga_jual_lbl" class="form-control bg-light font-weight-bold text-info" readonly value="0">
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label class="text-info">Estimasi Jual BPJS</label>
                                <div class="input-group input-group-sm">
                                    <div class="input-group-prepend"><span class="input-group-text">Rp</span></div>
                                    <input type="text" id="estimasi_harga_bpjs_lbl" class="form-control bg-light font-weight-bold text-info" readonly value="0">
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row mt-2">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label class="text-success">Hasil per 1 Satuan Kecil Asal</label>
                                <div class="input-group input-group-sm">
                                    <input type="text" id="hasil_per_satuan_asal_lbl" class="form-control bg-light font-weight-bold text-success" readonly value="0">
                                    <div class="input-group-append"><span class="input-group-text" id="satuan_hasil_per_asal_lbl"><?= esc($editHasil['SATUAN_KECIL'] ?? '-') ?></span></div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label class="text-info">Estimasi HNA Kecil Hasil</label>
                                <div class="input-group input-group-sm">
                                    <div class="input-group-prepend"><span class="input-group-text">Rp</span></div>
                                    <input type="text" id="estimasi_hna_kecil_lbl" class="form-control bg-light font-weight-bold text-info" readonly value="0">
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label class="text-info">Estimasi HNA Besar Hasil</label>
                                <div class="input-group input-group-sm">
                                    <div class="input-group-prepend"><span class="input-group-text">Rp</span></div>
                                    <input type="text" id="estimasi_hna_besar_lbl" class="form-control bg-light font-weight-bold text-info" readonly value="0">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</form>

<?= $this->endSection() ?>

<?= $this->section('add_script') ?>
<link href="<?= PLUGIN_URL ?>jquery-ui/jquery-ui-timepicker-addon.min.css" rel="stylesheet" type="text/css">
<script src="<?= PLUGIN_URL ?>jquery-ui/jquery-ui-timepicker-addon.min.js"></script>
<script src="<?= JS_URL ?>helper.farmasi.js"></script>
<script type="text/javascript">
    $(document).ready(function() {
        initDatepicker();
        hitungHppEstimasi();

        // Enable/Disable pencarian barang asal berdasarkan depo
        $('#depo').change(function() {
            const val = $(this).val();
            if (val) {
                $('#cari_barang_asal').prop('disabled', false).attr('placeholder', 'Cari obat asal...');
                // Reset input barang asal
                resetBarangAsal();
            } else {
                $('#cari_barang_asal').prop('disabled', true).val('').attr('placeholder', 'Pilih Depo terlebih dahulu untuk mengaktifkan pencarian.');
                resetBarangAsal();
            }
        });

        // Reset barang asal
        function resetBarangAsal() {
            $('#id_obat_asal').val('');
            $('#id_batch_asal').val('');
            $('#hna_kecil_asal').val('');
            $('#batch_no_asal').val('');
            $('#tgl_expired_asal').val('');
            $('#stok_asal').val('');
            $('#satuan_asal_lbl').text('-');
            $('#qty_asal').val('');
            $('#hpp_asal').val('');
            hitungHppEstimasi();
        }

        // Reset barang hasil
        function resetBarangHasil() {
            $('#id_obat_hasil').val('');
            $('#isi_satuan_hasil').val('');
            $('#satuan_hasil_lbl').text('-');
            $('#satuan_hasil_per_asal_lbl').text('-');
            $('#qty_hasil').val('');
            $('#margin_hasil').val('25');
            $('#margin_bpjs_hasil').val('20');
            $('#batch_hasil_no').val('');
            $('#tgl_expired_hasil').val('');
            hitungHppEstimasi();
        }

        // Autocomplete Barang Asal
        const autocompleteAsal = $('#cari_barang_asal').autocomplete({
            source: function(request, response) {
                const depoVal = $('#depo').val();
                $.ajax({
                    url: "<?= base_url('farmasilogistik/cari_barang_depo_json') ?>",
                    type: "GET",
                    dataType: "json",
                    data: {
                        depo: depoVal,
                        q: request.term
                    },
                    success: function(data) {
                        response(data);
                    }
                });
            },
            minLength: 2,
            select: function(event, ui) {
                const item = ui.item;
                $('#id_obat_asal').val(item.value);
                $('#id_batch_asal').val(item.id_batch);
                $('#batch_no_asal').val(item.batch_no);

                // Format expired date to d-m-Y if needed
                let exp = item.tgl_exp;
                if (exp) {
                    const parts = exp.split('-');
                    if (parts.length === 3) {
                        exp = parts[2] + '-' + parts[1] + '-' + parts[0];
                    }
                }
                $('#tgl_expired_asal').val(exp);
                $('#stok_asal').val(formatAngka(item.stock, 3));
                $('#satuan_asal_lbl').text(item.satuan);
                $('#hpp_asal').val(item.hpp);
                $('#hna_kecil_asal').val(item.hna);

                // Pre-fill barang hasil's expired & batch for user convenience
                $('#tgl_expired_hasil').val(exp);
                $('#batch_hasil_no').val(item.batch_no + '-RPK');

                // Set input value to name of medicine
                $('#cari_barang_asal').val(item.label);

                hitungHppEstimasi();
                return false;
            }
        });

        const instanceAsal = autocompleteAsal.autocomplete('instance');
        instanceAsal._renderMenu = function(ul, items) {
            const $header = $(`
            <li class="ui-autocomplete-header ui-state-disabled">
                <div class="autocomplete-row">
                    <div class="col-kode">Kode</div>
                    <div class="col-nama">Nama Obat</div>
                    <div class="col-satuan">Satuan</div>
                    <div class="col-stok">Stok</div>
                    <div class="col-harga">Harga</div>
                    <div class="col-golongan">Golongan</div>
                    <div class="col-komposisi">Komposisi</div>
                </div>
            </li>
        `);
            $header.data('ui-autocomplete-item', {
                label: '',
                value: ''
            }).attr('aria-disabled', 'true');
            $header.appendTo(ul);

            const that = this;
            $.each(items, function(index, item) {
                that._renderItemData(ul, item);
            });
        };
        instanceAsal._renderItem = function(ul, item) {
            return $(`
            <li>
                <div class="autocomplete-row">
                    <div class="col-kode">${item.kode}</div>
                    <div class="col-nama">${item.label} [Batch: ${item.batch_no}]</div>
                    <div class="col-satuan">${item.satuan ?? '-'}</div>
                    <div class="col-stok">${formatAngka(item.stock, 3)}</div>
                    <div class="col-harga">${formatAngka(item.harga)}</div>
                    <div class="col-golongan">${item.golongan ?? '-'}</div>
                    <div class="col-komposisi">${item.komposisi ?? '-'}</div>
                </div>
            </li>
        `).appendTo(ul);
        };

        // Autocomplete Barang Hasil
        const autocompleteHasil = $('#cari_barang_hasil').autocomplete({
            source: function(request, response) {
                $.ajax({
                    url: "<?= base_url('farmasilogistik/cari_barang_hasil_json') ?>",
                    type: "GET",
                    dataType: "json",
                    data: {
                        q: request.term
                    },
                    success: function(data) {
                        response(data);
                    }
                });
            },
            minLength: 2,
            select: function(event, ui) {
                const item = ui.item;
                $('#id_obat_hasil').val(item.value);
                $('#isi_satuan_hasil').val(item.isi_satuan || '');
                $('#satuan_hasil_lbl').text(item.satuan);
                $('#satuan_hasil_per_asal_lbl').text(item.satuan || '-');
                $('#margin_hasil').val(item.margin || '25');
                $('#margin_bpjs_hasil').val(item.margin_bpjs || '20');
                $('#cari_barang_hasil').val(item.label);

                hitungHppEstimasi();
                return false;
            }
        });

        const instanceHasil = autocompleteHasil.autocomplete('instance');
        instanceHasil._renderMenu = function(ul, items) {
            const $header = $(`
            <li class="ui-autocomplete-header ui-state-disabled">
                <div class="autocomplete-row">
                    <div class="col-kode">Kode</div>
                    <div class="col-nama">Nama Obat</div>
                    <div class="col-satuan">Satuan</div>
                    <div class="col-stok">Stok</div>
                    <div class="col-harga">Harga</div>
                    <div class="col-golongan">Golongan</div>
                    <div class="col-komposisi">Komposisi</div>
                </div>
            </li>
        `);
            $header.data('ui-autocomplete-item', {
                label: '',
                value: ''
            }).attr('aria-disabled', 'true');
            $header.appendTo(ul);

            const that = this;
            $.each(items, function(index, item) {
                that._renderItemData(ul, item);
            });
        };
        instanceHasil._renderItem = function(ul, item) {
            return $(`
            <li>
                <div class="autocomplete-row">
                    <div class="col-kode">${item.kode}</div>
                    <div class="col-nama">${item.label}</div>
                    <div class="col-satuan">${item.satuan ?? '-'}</div>
                    <div class="col-stok">-</div>
                    <div class="col-harga">${formatAngka(item.harga)}</div>
                    <div class="col-golongan">${item.golongan ?? '-'}</div>
                    <div class="col-komposisi">${item.komposisi ?? '-'}</div>
                </div>
            </li>
        `).appendTo(ul);
        };

        // Realtime HPP & Harga Jual Calculator
        $('#qty_asal, #qty_hasil, #margin_hasil, #margin_bpjs_hasil').on('keyup', function() {
            let val = $(this).val();
            val = val.replace(/,(?=.*,)/g, '');
            $(this).val(val);
            if (val.endsWith(',')) return;
            if (/,[0-9]*0$/.test(val)) return;

            const maxDecimal = this.id === 'margin_hasil' || this.id === 'margin_bpjs_hasil' ? 2 : 3;
            $(this).val(formatAngka(clearFormatAngka(val), maxDecimal));

            hitungHppEstimasi();
        });

        function hitungHppEstimasi() {
            const qtyAsal = clearFormatAngka($('#qty_asal').val());
            const hppAsal = parseFloat($('#hpp_asal').val()) || 0;
            const qtyHasil = clearFormatAngka($('#qty_hasil').val());
            const hnaAsal = parseFloat($('#hna_kecil_asal').val()) || 0;
            const isiSatuanHasil = parseFloat($('#isi_satuan_hasil').val()) || 0;
            const marginHasil = clearFormatAngka($('#margin_hasil').val());
            const marginBpjsHasil = clearFormatAngka($('#margin_bpjs_hasil').val());
            const ppnVal = <?= (float)ppn() ?>;

            if (qtyAsal > 0 && qtyHasil > 0) {
                $('#hasil_per_satuan_asal_lbl').val(formatAngka(qtyHasil / qtyAsal, 3));
            } else {
                $('#hasil_per_satuan_asal_lbl').val('0');
            }

            // Calculate HPP
            if (qtyAsal > 0 && hppAsal > 0 && qtyHasil > 0) {
                const totalCost = qtyAsal * hppAsal;
                const hppHasil = totalCost / qtyHasil;
                $('#estimasi_hpp_lbl').val(formatAngka(hppHasil, 2));
            } else {
                $('#estimasi_hpp_lbl').val('0');
            }

            // Calculate Harga Jual
            if (hnaAsal > 0 && qtyAsal > 0 && qtyHasil > 0 && isiSatuanHasil > 0) {
                const totalHnaAsal = qtyAsal * hnaAsal;
                const qtyBesarHasil = qtyHasil / isiSatuanHasil;
                const hnaBesarHasil = totalHnaAsal / qtyBesarHasil;
                const hnaHasil = hnaBesarHasil / isiSatuanHasil;
                $('#estimasi_hna_kecil_lbl').val(formatAngka(hnaHasil, 2));
                $('#estimasi_hna_besar_lbl').val(formatAngka(hnaBesarHasil, 2));
                const pricing = calculateFarmasiPricing({
                    hna: hnaHasil,
                    diskon: 0,
                    margin: marginHasil,
                    marginBpjs: marginBpjsHasil,
                    ppn: ppnVal
                });
                $('#estimasi_harga_jual_lbl').val(formatAngka(pricing.harga_jual));
                $('#estimasi_harga_bpjs_lbl').val(formatAngka(pricing.harga_jual_bpjs));
            } else {
                $('#estimasi_hna_kecil_lbl').val('0');
                $('#estimasi_hna_besar_lbl').val('0');
                $('#estimasi_harga_jual_lbl').val('0');
                $('#estimasi_harga_bpjs_lbl').val('0');
            }
        }

        function validateRepacking() {
            const depo = $('#depo').val();
            const idObatAsal = $('#id_obat_asal').val();
            const idBatchAsal = $('#id_batch_asal').val();
            const qtyAsal = clearFormatAngka($('#qty_asal').val());
            const stokAsal = clearFormatAngka($('#stok_asal').val());

            const idObatHasil = $('#id_obat_hasil').val();
            const qtyHasil = clearFormatAngka($('#qty_hasil').val());
            const batchHasilNo = $('#batch_hasil_no').val();
            const tglExpiredHasil = $('#tgl_expired_hasil').val();

            if (!depo) {
                alert('Silakan pilih Depo terlebih dahulu.');
                return false;
            }
            if (!idObatAsal || !idBatchAsal) {
                alert('Silakan pilih Barang Asal yang valid.');
                return false;
            }
            if (qtyAsal <= 0) {
                alert('Jumlah barang asal harus lebih dari 0.');
                return false;
            }
            if (qtyAsal > stokAsal) {
                alert('Jumlah yang di-repack melebihi stok yang tersedia (' + stokAsal + ').');
                return false;
            }
            if (!idObatHasil) {
                alert('Silakan pilih Barang Hasil yang valid.');
                return false;
            }
            if ((parseFloat($('#isi_satuan_hasil').val()) || 0) <= 0) {
                alert('Isi satuan barang hasil belum diatur pada master barang.');
                return false;
            }
            if (qtyHasil <= 0) {
                alert('Jumlah hasil repacking harus lebih dari 0.');
                return false;
            }
            if (!batchHasilNo) {
                alert('Silakan input nomor batch barang hasil.');
                return false;
            }
            if (!tglExpiredHasil) {
                alert('Silakan input tanggal expired barang hasil.');
                return false;
            }

            if (idObatAsal == idObatHasil) {
                if (!confirm('Barang asal dan barang hasil sama. Apakah Anda yakin ingin memecah barang dengan nama yang sama?')) {
                    return false;
                }
            }
            return true;
        }

        initConfirmAction({
            btnSelector: '#save',
            validate: validateRepacking,
            confirmType: 'native',
            confirmMessage: 'Apakah anda yakin menyimpan transaksi repacking ini?',
            submitUrl: "<?= base_url('farmasilogistik/simpan_repacking') ?>",
            data: function() {
                return {
                    repacking_id: $('#repacking_id').val(),
                    depo: $('#depo').val(),
                    tanggal: $('#tanggal').val(),
                    keterangan: $('#keterangan').val(),
                    id_obat_asal: $('#id_obat_asal').val(),
                    id_batch_asal: $('#id_batch_asal').val(),
                    qty_asal: clearFormatAngka($('#qty_asal').val()),
                    hna_kecil_asal: parseFloat($('#hna_kecil_asal').val()) || 0,
                    id_obat_hasil: $('#id_obat_hasil').val(),
                    qty_hasil: clearFormatAngka($('#qty_hasil').val()),
                    margin_hasil: clearFormatAngka($('#margin_hasil').val()),
                    margin_bpjs_hasil: clearFormatAngka($('#margin_bpjs_hasil').val()),
                    batch_hasil_no: $('#batch_hasil_no').val(),
                    tgl_expired_hasil: $('#tgl_expired_hasil').val()
                };
            },
            redirectAction: 'href',
            redirectUrl: "<?= base_url('farmasilogistik/repacking') ?>"
        });
    });

    function loading_start() {
        document.getElementById('overlay').style.display = 'flex';
    }

    function loading_stop() {
        document.getElementById('overlay').style.display = 'none';
    }
</script>
<?= $this->endSection() ?>