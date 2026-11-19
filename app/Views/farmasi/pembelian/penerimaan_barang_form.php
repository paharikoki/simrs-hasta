<?= $this->extend('tpl/main') ?>
<?= $this->section('content') ?>
<?php

use App\Helpers\BpjsHelper;
use App\Libraries\Lfarmasi;

$lib = new Lfarmasi();
$helper = new BpjsHelper();

$tglTerima = !empty($faktur['TGL_TERIMA']) ? date('d-m-Y', strtotime($faktur['TGL_TERIMA'])) : date('d-m-Y');
$tglFaktur = !empty($faktur['TGL_FAKTUR']) ? date('d-m-Y', strtotime($faktur['TGL_FAKTUR'])) : '';
$tempoHari = $faktur['TEMPO_HARI'] ?? '30';
$tglTempo  = !empty($faktur['TGL_JATUH_TEMPO']) ? date('d-m-Y', strtotime($faktur['TGL_JATUH_TEMPO'])) : date('d-m-Y', strtotime('+30 day'));
$isReceived = ($faktur['STATUS'] ?? '') == 'received';
$tagihanSistem = (float) ($faktur['TAGIHAN'] ?? 0);
$hasTagihanFakturTersimpan = isset($faktur['TAGIHAN_FAKTUR']) && $faktur['TAGIHAN_FAKTUR'] !== null && $faktur['TAGIHAN_FAKTUR'] !== ''
    && ((float) $faktur['TAGIHAN_FAKTUR'] != 0 || $tagihanSistem == 0);
$hasSelisihTagihanTersimpan = isset($faktur['SELISIH_TAGIHAN']) && $faktur['SELISIH_TAGIHAN'] !== null && $faktur['SELISIH_TAGIHAN'] !== ''
    && (float) $faktur['SELISIH_TAGIHAN'] != 0;
$tagihanFaktur = $hasTagihanFakturTersimpan
    ? (float) $faktur['TAGIHAN_FAKTUR']
    : $tagihanSistem;
$selisihTagihan = $hasSelisihTagihanTersimpan
    ? (float) $faktur['SELISIH_TAGIHAN']
    : ($tagihanFaktur - $tagihanSistem);
?>
<link href="<?= CSS_URL ?>spinner-overlay.css" rel="stylesheet" type="text/css">
<section class="content">
    <form role="form" name="formTerima" id="formTerima" method="post">
        <?php if (isset($faktur)): ?>
            <input type="hidden" name="id_terima" value="<?= $faktur['ID']; ?>">
        <?php endif; ?>
        <div id="overlay">
            <div class="w-100 d-flex justify-content-center align-items-center">
                <div class="spinner"></div>
            </div>
        </div>
        <div class="card card-outline card-info">
            <div class="card-header">
                <h3 class="card-title">Penerimaan Barang</h3>
                <div class="card-tools">
                    <button id="save" type="submit" class="btn btn-sm btn-primary" name="save" value="save"><i class="fa fa-save"></i> Simpan Faktur </button>
                    <button type="button" class="btn btn-tool btn-xs" data-card-widget="maximize">
                        <i class="fas fa-expand"></i>
                    </button>
                    <button type="button" class="btn btn-tool btn-xs" data-card-widget="collapse" title="Collapse">
                        <i class="fas fa-minus"></i>
                    </button>
                </div>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <div class="my-3">
                            <label>PBF / Supplier</label>
                            <?= $helper->text_readonly('supplier', isset($faktur) ? $faktur['SUPPLIER'] : '', '50', 'required', '[PBF / Supplier]') ?>
                            <?= hidden_('id_supplier', isset($faktur) ? $faktur['IDSUPPLIER'] : '') ?>
                            <?= hidden_('detail', '') ?>
                        </div>
                        <div class="my-3">
                            <label>Tanggal Penerimaan Barang</label>
                            <?= $helper->text_date('tgl_terima', 'tgl_terima', $tglTerima, '10', 'required tgl-format', 'Tanggal Penerimaan Barang', 'data-min-date="0d"') ?>
                        </div>
                        <div class="my-3 row">
                            <div class="col-md-6">
                                <label>Cara Bayar</label>
                                <?= $helper->select_keyval('cara_bayar', $faktur['CARA_BAYAR'] ?? '1', $helper->cara_bayar_supplier(), 'required', 'Cara Bayar') ?>
                            </div>
                            <div class="col-md-6">
                                <label>Jatuh Tempo (Hari)</label>
                                <?= text_number('jatuh_tempo', $tempoHari, '20', 'required tempo', '[Jatuh Tempo]') ?>
                            </div>
                        </div>
                        <div class="my-3">
                            <label>Gudang Tujuan</label>
                            <?= $lib->get_depo($faktur['IDDEPO'] ?? '', 'AND JENIS="1"', 'depo') ?>
                            <?php if ($isReceived): ?>
                                <input type="hidden" name="depo" value="<?= $faktur['IDDEPO'] ?? '' ?>">
                            <?php endif; ?>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-6">
                        <div class="my-3">
                            <label>Nomor Faktur</label>
                            <?= text_('no_faktur', $faktur['NO_FAKTUR'] ?? '', '50', 'required', '[Nomor Faktur]') ?>
                        </div>
                        <div class="my-3">
                            <label>Tanggal Faktur</label>
                            <?= $helper->text_date('tgl_faktur', 'tgl_faktur', $tglFaktur, '10', 'required tgl-format', 'Tanggal Faktur') ?>
                        </div>
                        <div class="my-3">
                            <label>Tanggal Jatuh Tempo</label>
                            <?= $helper->text_date('tgl_tempo', 'tgl_tempo', $tglTempo, '10', 'required tgl-format', 'Tanggal Jatuh Tempo', 'data-min-date="0d"') ?>
                        </div>
                        <div class="my-3">
                            <label>Catatan</label>
                            <textarea id="catatan" class="form-control form-control-sm" placeholder="Catatan" name="catatan"><?= $faktur['CATATAN'] ?? '' ?></textarea>
                        </div>
                    </div>
                </div>
                <?= hidden_('barangCount', count($dataBarang)) ?>
                <table class="table table-bordered mb-3 text-bold">
                    <tr>
                        <td class="bg-danger">Gross</td>
                        <td class="bg-danger">Diskon</td>
                        <td class="bg-danger">Sub Total</td>
                        <td class="bg-danger">PPN</td>
                        <td class="bg-danger">Tagihan Sistem</td>
                        <td class="bg-danger">Selisih</td>
                        <td class="bg-danger">Tagihan Faktur</td>
                    </tr>
                    <tr>
                        <td><input type="text" id="head_total_top" value="0" class="form-control form-control-sm text-bold" readonly></td>
                        <td><input type="text" id="head_diskon_total_top" value="0" class="form-control form-control-sm text-bold" readonly></td>
                        <td><input type="text" id="head_after_diskon_total_top" value="0" class="form-control form-control-sm text-bold" readonly></td>
                        <td><input type="text" id="head_ppn_total_top" value="0" class="form-control form-control-sm text-bold" readonly></td>
                        <td><input type="text" id="head_tagihan_top" value="0" class="form-control form-control-sm text-bold" readonly></td>
                        <td><input type="text" id="head_selisih_tagihan_top" value="<?= $helper->formatAngka($selisihTagihan) ?>" class="head-adjustment form-control form-control-sm text-bold" data-field="selisih"></td>
                        <td><input type="text" id="head_tagihan_faktur_top" value="<?= $helper->formatAngka($tagihanFaktur) ?>" class="head-adjustment form-control form-control-sm text-bold" data-field="faktur"></td>
                    </tr>
                </table>
                <table class="table table-bordered">
                    <td colspan="8" class="bg-info">Barang / Obat / Infus</td>
                    <tbody id="medicineTable">
                        <?php $rowCount = 1;
                        foreach ($dataBarang as $barang) {
                            $statusSatuanPesanan = $barang['STATUS_SATUAN_PESANAN'] ?? $barang['STATUS_SATUAN'];
                            $satuanTerima = $barang['STATUS_SATUAN'] ?? $statusSatuanPesanan;
                            $harga = isset($barang['HARGA']) && $barang['HARGA'] !== null && $barang['HARGA'] !== ''
                                ? $barang['HARGA']
                                : ($satuanTerima == '1' ? $barang['HNAB_OBAT'] : $barang['HNA_OBAT']);
                            $diskon = isset($barang['DISKON']) && $barang['DISKON'] !== null && $barang['DISKON'] !== ''
                                ? $barang['DISKON']
                                : $barang['DISKON_OBAT'];
                            $margin = isset($barang['MARGIN']) && $barang['MARGIN'] !== null && $barang['MARGIN'] !== ''
                                ? $barang['MARGIN']
                                : 25;
                            $marginBpjs = isset($barang['MARGIN_BPJS']) && $barang['MARGIN_BPJS'] !== null && $barang['MARGIN_BPJS'] !== ''
                                ? $barang['MARGIN_BPJS']
                                : 20;
                            $ppn = isset($barang['PPN']) && $barang['PPN'] !== null && $barang['PPN'] !== ''
                                ? $barang['PPN']
                                : (($faktur['INCLUDEPPN'] ?? '0') == '1' ? '0' : ppn());
                            $expired = !empty($barang['TGL_EXPIRED']) ? date('d-m-Y', strtotime($barang['TGL_EXPIRED'])) : '';
                        ?>
                            <tr class="items-barang">
                                <td>
                                    <?= $rowCount; ?>. <br>
                                    <?php if (!$isReceived): ?>
                                        <button class="btn btn-primary btn-sm" type="button" id="addRow<?= $rowCount ?>" data-id="<?= $rowCount ?>"><i class="fa fa-plus"></i></button>
                                    <?php endif; ?>
                                    <input type="hidden" name="id_detail[]" id="id_detail<?= $rowCount ?>" value="<?= $barang['ID'] ?>">
                                </td>
                                <td>
                                    <table class="table table-bordered">
                                        <thead>
                                            <td>Nama Barang / Obat / Cairan</td>
                                            <td>Jumlah Pesanan</td>
                                            <td>Jumlah Diterima</td>
                                            <td>No Batch</td>
                                            <td>Expired Date</td>
                                            <td>Keterangan</td>
                                        </thead>
                                        <tbody>
                                            <td><input type="text" class="barang form-control form-control-sm" name="nama_barang[]" id="nama_barang<?= $rowCount ?>" value="<?= $barang['NAMA_BARANG'] ?>" readonly>
                                                <input type="hidden" name="id_barang[]" id="id_barang<?= $rowCount ?>" value="<?= $barang['ID_BARANG'] ?>">
                                                <input type="hidden" name="iddetailpesan[]" id="iddetailpesan<?= $rowCount ?>" value="<?= $barang['ID_PESANAN_DETAIL'] ?>">
                                                <input type="hidden" name="sisapesan[]" id="sisapesan<?= $rowCount ?>" value="<?= $barang['SISA_PESANAN'] ?>">
                                            </td>
                                            <td>
                                                <?php
                                                $sisaInfo = max(0.0, (float)($barang['SISA_PESANAN'] ?? 0));
                                                $lebihInfo = (float)($barang['JUMLAH_LEBIH_PESANAN'] ?? 0);
                                                $extraInfo = ' (Sisa: ' . $helper->formatAngka($sisaInfo, 3);
                                                if ($lebihInfo > 0.0005) {
                                                    $extraInfo .= ', Lebih: ' . $helper->formatAngka($lebihInfo, 3);
                                                }
                                                $extraInfo .= ')';
                                                ?>
                                                <input type="text" name="jumlah[]" class="form-control form-control-sm" value="<?= $barang['JUMLAH_PESANAN'] . ' ' . $barang['SATUAN_PESANAN'] . $extraInfo ?>" readonly>
                                                <input type="hidden" name="jumlah_pesanan[]" id="jumlah_pesanan<?= $rowCount ?>" value="<?= $barang['JUMLAH_PESANAN'] ?>">
                                                <input type="hidden" name="satuan_pesanan[]" id="satuan_pesanan<?= $rowCount ?>" value="<?= $barang['SATUAN_PESANAN'] ?>">
                                                <input type="hidden" name="satuan_besar[]" id="satuan_besar<?= $rowCount ?>" value="<?= $barang['SATUAN_BESAR'] ?>">
                                                <input type="hidden" name="satuan_kecil[]" id="satuan_kecil<?= $rowCount ?>" value="<?= $barang['SATUAN_KECIL'] ?>">
                                                <input type="hidden" name="isi_satuan[]" id="isi_satuan<?= $rowCount ?>" value="<?= $barang['ISI_SATUAN'] ?>">
                                                <input type="hidden" name="status_satuan[]" id="status_satuan<?= $rowCount ?>" value="<?= $statusSatuanPesanan ?>">
                                                <input type="hidden" name="hnab_obat[]" id="hnab_obat<?= $rowCount ?>" value="<?= $barang['HNAB_OBAT'] ?>">
                                                <input type="hidden" name="hna_obat[]" id="hna_obat<?= $rowCount ?>" value="<?= $barang['HNA_OBAT'] ?>">
                                            </td>
                                            <td><input type="text" name="jml_terima[]" id="jml_terima<?= $rowCount ?>" class="form-control form-control-sm hitung" placeholder="Jumlah Terima" data-id="<?= $rowCount ?>" data-detail="<?= $barang['ID_PESANAN_DETAIL'] ?>" value="<?= isset($barang['JUMLAH_TERIMA']) ? $helper->formatAngka($barang['JUMLAH_TERIMA'], 3) : '' ?>" <?= $isReceived ? 'readonly' : '' ?>></td>
                                            <td><input type="text" name="no_batch[]" class="form-control form-control-sm" placeholder="Nomor Batch" value="<?= $barang['NO_BATCH'] ?? '' ?>"></td>
                                            <td>
                                                <?= $helper->text_date('expired[]', 'expired' . $rowCount, $expired, '10', 'tgl-format', 'Tanggal Expired', 'data-min-date="0d"') ?>
                                            </td>
                                            <td><textarea class="form-control form-control-sm" name="keterangan[]" placeholder="Keterangan"><?= $barang['KETERANGAN'] ?></textarea></td>
                                        </tbody>
                                    </table>
                                    <table class="table table-bordered">
                                        <thead>
                                            <td>Satuan Terima<span> (Isi : <?= $barang['ISI_SATUAN'] ?>)</span></td>
                                            <td>Harga</td>
                                            <td>HNA</td>
                                            <td>HNA Besar</td>
                                            <td>Diskon (%)</td>
                                            <td>Margin Umum (%)</td>
                                            <td>Margin BPJS (%)</td>
                                            <td>PPN (%)</td>
                                        </thead>
                                        <tbody>
                                            <td>
                                                <select name="satuan_terima[]" id="satuan_terima<?= $rowCount ?>" class="form-control form-control-sm hitung" data-id="<?= $rowCount ?>" <?= $isReceived ? 'disabled' : '' ?>>
                                                    <option value="1" <?= $satuanTerima == '1' ? 'selected' : '' ?>><?= $barang['SATUAN_BESAR'] ?> (Besar)</option>
                                                    <option value="0" <?= $satuanTerima == '0' ? 'selected' : '' ?>><?= $barang['SATUAN_KECIL'] ?> (Kecil)</option>
                                                </select>
                                            </td>
                                            <td>
                                                <input type="text" class="form-control form-control-sm hitung" name="harga[]" placeholder="[HARGA]" id="harga<?= $rowCount ?>" data-id="<?= $rowCount ?>" value="<?= $helper->formatAngka($harga) ?>">
                                            </td>
                                            <td>
                                                <input type="text" class="form-control form-control-sm" name="hna[]" placeholder="[HNA]" id="hna<?= $rowCount ?>" readonly>
                                            </td>
                                            <td>
                                                <input type="text" class="form-control form-control-sm" name="hna_besar[]" placeholder="[HNA Besar]" id="hna_besar<?= $rowCount ?>" readonly>
                                            </td>
                                            <td>
                                                <input type="text" class="form-control form-control-sm hitung" name="diskon[]" placeholder="[Diskon (%)]" id="diskon<?= $rowCount ?>" data-id="<?= $rowCount ?>" value="<?= $helper->formatAngka($diskon) ?>">
                                            </td>
                                            <td>
                                                <input type="text" class="form-control form-control-sm hitung" name="margin[]" placeholder="[Margin (%)]" value="<?= $helper->formatAngka($margin) ?>" id="margin<?= $rowCount ?>" data-id="<?= $rowCount ?>">
                                            </td>
                                            <td>
                                                <input type="text" class="form-control form-control-sm hitung" name="margin_bpjs[]" placeholder="[Margin BPJS (%)]" value="<?= $helper->formatAngka($marginBpjs) ?>" id="margin_bpjs<?= $rowCount ?>" data-id="<?= $rowCount ?>">
                                            </td>
                                            <td>
                                                <input type="text" class="form-control form-control-sm" name="ppn[]" placeholder="[PPN (%)]" id="ppn<?= $rowCount ?>" value="<?= $helper->formatAngka($ppn) ?>" readonly>
                                            </td>
                                        </tbody>
                                    </table>
                                    <table class="table table-bordered text-bold">
                                        <thead>
                                            <td class="bg-warning">Gross (Rp)</td>
                                            <td class="bg-warning">Diskon (Rp)</td>
                                            <td class="bg-warning">Sub Total (Rp)</td>
                                            <td class="bg-warning">PPN (Rp)</td>
                                            <td class="bg-warning">Total (Rp)</td>
                                        </thead>
                                        <tbody>
                                            <td><input type="text" class="form-control form-control-sm text-bold" placeholder="[Gross]" name="sub_total[]" id="sub_total<?= $rowCount ?>" readonly></td>
                                            <td><input type="text" class="form-control form-control-sm text-bold" placeholder="[Diskon]" name="diskon_total[]" id="diskon_total<?= $rowCount ?>" readonly></td>
                                            <td><input type="text" class="form-control form-control-sm text-bold" placeholder="[Sub Total]" name="after_diskon_total[]" id="after_diskon_total<?= $rowCount ?>" readonly></td>
                                            <td><input type="text" class="form-control form-control-sm text-bold" placeholder="[PPN]" name="ppn_total[]" id="ppn_total<?= $rowCount ?>" readonly></td>
                                            <td><input type="text" class="form-control form-control-sm text-bold" placeholder="[Total]" name="total[]" id="total<?= $rowCount ?>" readonly></td>
                                            <input type="hidden" name="jual_harga[]" id="jual_harga<?= $rowCount ?>">
                                            <input type="hidden" name="jual_harga_bpjs[]" id="jual_harga_bpjs<?= $rowCount ?>">
                                            <input type="hidden" name="qty[]" id="qty<?= $rowCount ?>">
                                            <input type="hidden" name="hpp[]" id="hpp<?= $rowCount ?>">
                                        </tbody>
                                    </table>
                                </td>
                            </tr>
                        <?php $rowCount++;
                        } ?>
                    </tbody>
                    <?php if (!$isReceived): ?>
                        <td colspan="8">
                            <button class="btn btn-danger btn-sm" id="removeRow" type="button">Remove</button>
                        </td>
                    <?php endif; ?>
                </table>
                <table class="table table-bordered mb-3 text-bold">
                    <tr>
                        <td class="bg-danger">Gross</td>
                        <td class="bg-danger">Diskon</td>
                        <td class="bg-danger">Sub Total</td>
                        <td class="bg-danger">PPN</td>
                        <td class="bg-danger">Tagihan Sistem</td>
                        <td class="bg-danger">Selisih</td>
                        <td class="bg-danger">Tagihan Faktur</td>
                    </tr>
                    <tr>
                        <td><input type="text" name="head_total" id="head_total" value="0" class="form-control form-control-sm text-bold" readonly></td>
                        <td><input type="text" name="head_diskon_total" id="head_diskon_total" value="0" class="form-control form-control-sm text-bold" readonly></td>
                        <td><input type="text" name="head_after_diskon_total" id="head_after_diskon_total" value="0" class="form-control form-control-sm text-bold" readonly></td>
                        <td><input type="text" name="head_ppn_total" id="head_ppn_total" value="0" class="form-control form-control-sm text-bold" readonly></td>
                        <td><input type="text" name="head_tagihan" id="head_tagihan" value="0" class="form-control form-control-sm text-bold" readonly></td>
                        <td><input type="text" name="head_selisih_tagihan" id="head_selisih_tagihan" value="<?= $helper->formatAngka($selisihTagihan) ?>" class="head-adjustment form-control form-control-sm text-bold" data-field="selisih"></td>
                        <td><input type="text" name="head_tagihan_faktur" id="head_tagihan_faktur" value="<?= $helper->formatAngka($tagihanFaktur) ?>" class="head-adjustment form-control form-control-sm text-bold" data-field="faktur"></td>
                    </tr>
                </table>
            </div>
        </div>
    </form>
</section>
<?= $this->endSection() ?>

<?= $this->section('add_script') ?>
<script type="text/javascript" src="<?= PLUGIN_URL ?>sweetalert2/sweetalert2.all.min.js"></script>
<link href="<?= PLUGIN_URL ?>jquery-ui/jquery-ui-timepicker-addon.min.css" rel="stylesheet" type="text/css">
<script src="<?= PLUGIN_URL ?>jquery-ui/jquery-ui-timepicker-addon.min.js"></script>
<script src="<?= JS_URL ?>helper.farmasi.js"></script>
<script>
    let rowCount = 1;
    const isReceived = <?= $isReceived ? 'true' : 'false' ?>;
    let hasManualTagihanFaktur = <?= ($hasTagihanFakturTersimpan || $hasSelisihTagihanTersimpan) ? 'true' : 'false' ?>;
    $(document).ready(function() {
        initValidateForm({
            formSelector: '#formTerima',
            submitUrl: '<?= base_url('farmasilogistik/simpan_penerimaanbarang') ?>',
            redirectAction: 'href',
            redirectUrl: '<?= base_url('farmasilogistik/penerimaanbarang') ?>',
            arrayFields: [
                'id_detail', 'iddetailpesan', 'id_barang', 'sisapesan', 'nama_barang',
                'jumlah_pesanan', 'satuan_pesanan', 'satuan_besar', 'satuan_kecil',
                'isi_satuan', 'status_satuan', 'jml_terima', 'no_batch', 'expired',
                'keterangan', 'satuan_terima', 'harga', 'hna', 'hna_besar', 'diskon',
                'margin', 'margin_bpjs', 'ppn', 'sub_total', 'after_diskon_total', 'hpp', 'jual_harga', 'jual_harga_bpjs', 'qty'
            ]
        });
        initDatepicker();
        if (isReceived) $('#depo').prop('disabled', true);

        rowCount = $('.items-barang').length;
        hitungSemuaBaris();
        $("button[id^='addRow']").click(function() {
            let id = $(this).data('id');
            rowCount++;
            let newRow = `
            <tr class="items-barang">
                <td>
                    ${rowCount}.
                    <input type="hidden" name="id_detail[]" value="${$('#id_detail' + id).val()}">
                </td>
                <td>
                    <table class="table table-bordered">
                        <thead>
                            <td>Nama Barang / Obat / Cairan</td>
                            <td>Jumlah Pesanan</td>
                            <td>Jumlah Diterima</td>
                            <td>No Batch</td>
                            <td>Expired Date</td>
                            <td>Keterangan</td>
                        </thead>
                        <tbody>
                            <td><input type="text" class="barang form-control form-control-sm" name="nama_barang[]" value="${$('#nama_barang' + id).val()}" readonly>
                                <input type="hidden" name="id_barang[]" value="${$('#id_barang' + id).val()}">
                                <input type="hidden" name="iddetailpesan[]" value="${$('#iddetailpesan' + id).val()}">
                                <input type="hidden" name="sisapesan[]" value="${$('#sisapesan' + id).val()}">
                            </td>
                            <td>
                                <input type="text" name="jumlah[]" class="form-control form-control-sm" value="${$('#jumlah_pesanan' + id).val()} ${$('#satuan_pesanan' + id).val()}" readonly>
                                <input type="hidden" name="jumlah_pesanan[]" id="jumlah_pesanan${rowCount}" value="${$('#jumlah_pesanan' + id).val()}">
                                <input type="hidden" name="satuan_pesanan[]" value="${$('#satuan_pesanan' + id).val()}">
                                <input type="hidden" name="satuan_besar[]" value="${$('#satuan_besar' + id).val()}">
                                <input type="hidden" name="satuan_kecil[]" value="${$('#satuan_kecil' + id).val()}">
                                <input type="hidden" name="isi_satuan[]" id="isi_satuan${rowCount}" value="${$('#isi_satuan' + id).val()}">
                                <input type="hidden" name="status_satuan[]" id="status_satuan${rowCount}" value="${$('#status_satuan' + id).val()}">
                                <input type="hidden" name="hnab_obat[]" id="hnab_obat${rowCount}" value="${$('#hnab_obat' + id).val()}">
                                <input type="hidden" name="hna_obat[]" id="hna_obat${rowCount}" value="${$('#hna_obat' + id).val()}">
                            </td>
                            <td><input type="text" name="jml_terima[]" id="jml_terima${rowCount}" class="form-control form-control-sm hitung" placeholder="Jumlah Terima" data-id="${rowCount}" data-detail="${$('#iddetailpesan' + id).val()}"></td>
                            <td><input type="text" name="no_batch[]" class="form-control form-control-sm" placeholder="Nomor Batch"></td>
                            <td>
                                ${text_date('expired[]', `expired${rowCount}`, $('#expired' + id).val(), '10', 'tgl-format', '[Tanggal Expired]', 'data-min-date="0d"')}
                            </td>
                            <td><textarea class="form-control form-control-sm" name="keterangan[]" placeholder="Keterangan"></textarea></td>
                        </tbody>
                    </table>
                    <table class="table table-bordered">
                        <thead>
                            <td>Satuan Terima<span> (Isi : ${$('#isi_satuan' + id).val()})</span></td>
                            <td>Harga</td>
                            <td>HNA</td>
                            <td>HNA Besar</td>
                            <td>Diskon (%)</td>
                            <td>Margin (%)</td>
                            <td>Margin BPJS (%)</td>
                            <td>PPN (%)</td>
                        </thead>
                        <tbody>
                            <td>
                                <select name="satuan_terima[]" id="satuan_terima${rowCount}" class="form-control form-control-sm hitung" data-id="${rowCount}">
                                    <option value="1" ${$('#status_satuan' + id).val() == '1' ? 'selected' : ''}>${$('#satuan_besar' + id).val()} (Besar)</option>
                                    <option value="0" ${$('#status_satuan' + id).val() == '0' ? 'selected' : ''}>${$('#satuan_kecil' + id).val()} (Kecil)</option>
                                </select>
                            </td>
                            <td>
                                <input type="text" class="form-control form-control-sm hitung" name="harga[]" placeholder="[HARGA]" id="harga${rowCount}" data-id="${rowCount}" value="${formatAngka($('#status_satuan' + id).val() == '1' ? $('#hnab_obat' + id).val() : $('#hna_obat' + id).val())}">
                            </td>
                            <td>
                                <input type="text" class="form-control form-control-sm" name="hna[]" placeholder="[HNA]" id="hna${rowCount}" readonly>
                            </td>
                            <td>
                                <input type="text" class="form-control form-control-sm" name="hna_besar[]" placeholder="[HNA Besar]" id="hna_besar${rowCount}" readonly>
                            </td>
                            <td>
                                <input type="text" class="form-control form-control-sm hitung" name="diskon[]" placeholder="[Diskon (%)]" value="${$('#diskon' + id).val()}" id="diskon${rowCount}" data-id="${rowCount}">
                            </td>
                            <td>
                                <input type="text" class="form-control form-control-sm hitung" name="margin[]" placeholder="[Margin (%)]" value="${$('#margin' + id).val()}" id="margin${rowCount}" data-id="${rowCount}">
                            </td>
                            <td>
                                <input type="text" class="form-control form-control-sm hitung" name="margin_bpjs[]" placeholder="[Margin BPJS (%)]" value="${$('#margin_bpjs' + id).val() || '20'}" id="margin_bpjs${rowCount}" data-id="${rowCount}">
                            </td>
                            <td>
                                <input type="text" class="form-control form-control-sm" name="ppn[]" placeholder="[PPN (%)]" id="ppn${rowCount}" value="${$('#ppn' + id).val()}" readonly>
                            </td>
                        </tbody>
                    </table>
                    <table class="table table-bordered text-bold">
                        <thead>
                            <td class="bg-warning">Gross (Rp)</td>
                            <td class="bg-warning">Diskon (Rp)</td>
                            <td class="bg-warning">Sub Total (Rp)</td>
                            <td class="bg-warning">PPN (Rp)</td>
                            <td class="bg-warning">Total (Rp)</td>
                        </thead>
                        <tbody>
                            <td><input type="text" class="form-control form-control-sm text-bold" placeholder="[Gross]" name="sub_total[]" id="sub_total${rowCount}" readonly></td>
                            <td><input type="text" class="form-control form-control-sm text-bold" placeholder="[Diskon]" name="diskon_total[]" id="diskon_total${rowCount}" readonly></td>
                            <td><input type="text" class="form-control form-control-sm text-bold" placeholder="[Sub Total]" name="after_diskon_total[]" id="after_diskon_total${rowCount}" readonly></td>
                            <td><input type="text" class="form-control form-control-sm text-bold" placeholder="[PPN]" name="ppn_total[]" id="ppn_total${rowCount}" readonly></td>
                            <td><input type="text" class="form-control form-control-sm text-bold" placeholder="[Total]" name="total[]" id="total${rowCount}" readonly></td>
                            <input type="hidden" name="jual_harga[]" id="jual_harga${rowCount}">
                            <input type="hidden" name="jual_harga_bpjs[]" id="jual_harga_bpjs${rowCount}">
                            <input type="hidden" name="qty[]" id="qty${rowCount}">
                            <input type="hidden" name="hpp[]" id="hpp${rowCount}">
                        </tbody>
                    </table>
                </td>
            </tr>
        `;
            $("#medicineTable").append(newRow);
            initDatepicker();
            hitung(rowCount);
        });
        $("#removeRow").click(function() {
            let barangCount = parseInt($('#barangCount').val());
            if (rowCount > barangCount) {
                $("#medicineTable tr.items-barang:last").remove();
                rowCount--;
                hitung(rowCount);
            } else {
                alert("Minimal " + barangCount + " baris");
            }
        });
        $(document).on("input", ".hitung", function() {
            let val = $(this).val();
            let iddom = $(this).attr('id');
            iddom = iddom.replace(/\d+$/, '');
            let id = parseInt($(this).data("id"));
            if (iddom != 'satuan_terima') {
                val = val.replace(/,(?=.*,)/g, '');
                $(this).val(val);
                if (val.endsWith(',')) return;
                if (/,\d*0$/.test(val)) return;
                let raw = clearFormatAngka(val);
                let maxangka = iddom == 'jml_terima' ? 3 : 2;
                $(this).val(formatAngka(raw, maxangka));
            }
            // Perubahan jumlah terima membentuk ulang nilai faktur. Selama proses input
            // penerimaan, tagihan faktur harus kembali mengikuti tagihan sistem.
            if (iddom === 'jml_terima' && !isReceived) {
                hasManualTagihanFaktur = false;
            }
            hitung(id);
            // terima_cek(id);
        });
        $(document).on("keyup", ".tempo", function() {
            const val = parseInt($(this).val()) || 0;
            const tglfaktur = $('#tgl_faktur').val();
            const date = getDatePlus(val, tglfaktur);
            $('#tgl_tempo').val(date);
        });
        $('#tgl_faktur').on('change', function() {
            const val = parseInt($('#jatuh_tempo').val()) || 0;
            const tglfaktur = $(this).val();
            const date = getDatePlus(val, tglfaktur);
            $('#tgl_tempo').val(date);
        });
        $(document).on('change', '[id^="satuan_terima"]', function() {
            if (isReceived) return;
            let id = $(this).data('id');
            let val = $(this).val();
            console.log(val);
            let harga = val == '1' ? $('#hnab_obat' + id).val() : $('#hna_obat' + id).val();
            $('#harga' + id).val(formatAngka(harga));
            hitung(id);
            // terima_cek(id);
        });
        $(document).on("keyup", ".head-adjustment", function() {
            let val = $(this).val();
            val = val.replace(/,(?=.*,)/g, '');
            $(this).val(val);
            if (val.endsWith(',')) return;
            if (/,\d*0$/.test(val)) return;
            const raw = clearFormatAngka(val);
            if (isNaN(raw)) return;
            hasManualTagihanFaktur = true;
            updateTagihanAdjustment($(this).data('field'), raw);
        });
    });

    function loading_start() {
        document.getElementById("overlay").style.display = "flex";
    }

    function loading_stop() {
        document.getElementById("overlay").style.display = "none";
    }

    function hitungSemuaBaris() {
        $('.items-barang').each(function() {
            const id = parseInt($(this).find('input[id^="harga"][data-id]').data('id'));
            if (!Number.isNaN(id)) hitung(id);
        });
    }

    function hitung(id) {
        const jumlah_terima = clearFormatAngka($('#jml_terima' + id).val());
        const satuan_terima = parseInt($('#satuan_terima' + id).val());
        const isi_satuan = parseInt($('#isi_satuan' + id).val());
        const harga = clearFormatAngka($('#harga' + id).val());
        const diskon = clearFormatAngka($('#diskon' + id).val());
        const margin = clearFormatAngka($('#margin' + id).val());
        const marginBpjs = clearFormatAngka($('#margin_bpjs' + id).val());
        const ppn = clearFormatAngka($('#ppn' + id).val());
        let hna = harga || 0;
        let hna_besar = (hna * isi_satuan) || 0;
        let qty = jumlah_terima || 0;
        if (satuan_terima == 1) {
            hna_besar = harga || 0;
            hna = (hna_besar / isi_satuan) || 0;
            qty = (jumlah_terima * isi_satuan) || 0;
        }
        const sub_total = (jumlah_terima * harga) || 0;
        const total_diskon = (sub_total * diskon / 100) || 0;
        const total_setelah_diskon = (sub_total - total_diskon) || 0;
        const total_ppn = (total_setelah_diskon * ppn / 100) || 0;
        const total = (sub_total - total_diskon + total_ppn) || 0;

        const pricing = calculateFarmasiPricing({
            hna,
            diskon,
            margin,
            marginBpjs,
            ppn
        });

        $('#hna' + id).val(formatAngka(hna));
        $('#hna_besar' + id).val(formatAngka(hna_besar));
        $('#sub_total' + id).val(formatAngka(sub_total));
        $('#diskon_total' + id).val(formatAngka(total_diskon));
        $('#after_diskon_total' + id).val(formatAngka(total_setelah_diskon));
        $('#ppn_total' + id).val(formatAngka(total_ppn));
        $('#total' + id).val(formatAngka(total));
        $('#jual_harga' + id).val(pricing.harga_jual);
        $('#jual_harga_bpjs' + id).val(pricing.harga_jual_bpjs);
        $('#qty' + id).val(qty);
        $('#hpp' + id).val(pricing.hpp);

        const sub_total_all = sumInputs('input[name^="sub_total"]:not([name="total"])');
        const total_diskon_all = sumInputs('input[name^="diskon_total"]:not([name="head_diskon_total"])');
        const total_setelah_diskon_all = sumInputs('input[name^="after_diskon_total"]:not([name="head_after_diskon_total"])');
        const total_ppn_all = sumInputs('input[name^="ppn_total"]:not([name="head_ppn_total"])');
        const total_all = sumInputs('input[name^="total"]:not([name="sub_total"])');
        console.log(sub_total_all, total_diskon_all, total_setelah_diskon_all, total_ppn_all, total_all);

        setHeadSummary(sub_total_all, total_diskon_all, total_setelah_diskon_all, total_ppn_all, total_all);
    }

    function setHeadSummary(gross, diskon, subTotal, ppn, tagihan) {
        const values = {
            head_total: gross,
            head_diskon_total: diskon,
            head_after_diskon_total: subTotal,
            head_ppn_total: ppn,
            head_tagihan: tagihan
        };
        Object.keys(values).forEach(function(id) {
            const formattedValue = formatAngka(values[id]);
            $('#' + id).val(formattedValue);
            $('#' + id + '_top').val(formattedValue);
        });
        if (!hasManualTagihanFaktur) {
            setTagihanFaktur(tagihan);
            setSelisihTagihan(0);
            return;
        }
        const tagihanFaktur = clearFormatAngka($('#head_tagihan_faktur').val());
        setSelisihTagihan(tagihanFaktur - tagihan);
    }

    function updateTagihanAdjustment(field, value) {
        const tagihanSistem = clearFormatAngka($('#head_tagihan').val());
        if (field === 'selisih') {
            setSelisihTagihan(value);
            setTagihanFaktur(tagihanSistem + value);
            return;
        }
        setTagihanFaktur(value);
        setSelisihTagihan(value - tagihanSistem);
    }

    function setSelisihTagihan(value) {
        const formattedValue = formatAngka(value);
        $('#head_selisih_tagihan').val(formattedValue);
        $('#head_selisih_tagihan_top').val(formattedValue);
    }

    function setTagihanFaktur(value) {
        const formattedValue = formatAngka(value);
        $('#head_tagihan_faktur').val(formattedValue);
        $('#head_tagihan_faktur_top').val(formattedValue);
    }

    function sumInputs(selector) {
        let total = 0;
        $(selector).each(function() {
            const value = clearFormatAngka($(this).val());
            total += value;
        });
        return total;
    }

    function terima_cek(id) {
        const isiSatuan = clearFormatAngka($('#isi_satuan' + id).val()) || 1;
        const satuanTerima = String($('#satuan_terima' + id).val() ?? '1');
        const satuanPesanan = String($('#status_satuan' + id).val() ?? '1');
        const sisaPesanan = clearFormatAngka($('#sisapesan' + id).val()) || 0;
        let maxQty = sisaPesanan;
        if (satuanTerima !== satuanPesanan) {
            maxQty = satuanTerima === '0'
                ? sisaPesanan * isiSatuan
                : sisaPesanan / isiSatuan;
        }
        const enteredQty = clearFormatAngka($('#jml_terima' + id).val()) || 0;

        if (enteredQty > maxQty + 0.0005) {
            $('#jml_terima' + id).addClass("is-invalid");
            $('#jml_terima' + id).val('');
        } else if (enteredQty < 0) {
            $('#jml_terima' + id).addClass("is-invalid");
            $('#jml_terima' + id).val(0);
        } else {
            $('#jml_terima' + id).removeClass("is-invalid");
        }
    }
</script>

<?= $this->endSection() ?>
