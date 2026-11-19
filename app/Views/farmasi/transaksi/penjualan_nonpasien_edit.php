<?php

use App\Helpers\BpjsHelper;
use App\Helpers\FarmasiHelper;
use App\Models\Mapp;
use App\Models\Mrajal;
use App\Libraries\Lsimrs;
use App\Libraries\Lapp;

$this->request = \Config\Services::request();
$this->mapp = new Mapp();
$this->mrajal = new Mrajal();
$this->simrs = new Lsimrs();
$this->lapp = new Lapp();
$this->helper = new BpjsHelper();
$this->farmasihelper = new FarmasiHelper();
?>
<?= $this->extend('tpl/main') ?>
<?= $this->section('content') ?>
<link href="<?= CSS_URL ?>spinner-overlay.css" rel="stylesheet" type="text/css">
<link href="<?= CSS_URL ?>autocomplate-farmasi.css" rel="stylesheet" type="text/css">
<section class="content">
    <form role="form" name="formObat" id="formObat" method="post">
        <div id="overlay">
            <div class="w-100 d-flex justify-content-center align-items-center">
                <div class="spinner"></div>
            </div>
        </div>
        <input type="hidden" name="txtID" id="txtID" value="<?= $id ?>">
        <input type="hidden" name="txtDepo" id="txtDepo" value="<?= $depo ?>">
        <div class="card card-outline card-info">
            <div class="card-header">
                <h3 class="card-title">Tulis Resep Obat</h3>
                <div class="card-tools">
                    <button id="save" type="submit" class="btn btn-sm btn-primary" name="save" value="save"><i class="fa fa-save"></i> Simpan </button>
                    <button type="button" class="btn btn-tool btn-xs" data-card-widget="maximize">
                        <i class="fas fa-expand"></i>
                    </button>
                    <button type="button" class="btn btn-tool btn-xs" data-card-widget="collapse" title="Collapse">
                        <i class="fas fa-minus"></i>
                    </button>
                </div>
            </div>
            <div class="card-body" id="cardObat">
                <!-- Obat  -->
                <table class="table table-bordered">
                    <tr>
                        <td width="20%">Tanggal Penjualan</td>
                        <td><?= text_datetime('txttgl', ($billing['TGL_PENJUALAN'] ?? date('d-m-Y H:i')), '20', 'required waktu-format', '[Tanggal Penjualan]') ?></td>
                    </tr>
                    <tr>
                        <td width="20%">Nama Pasien</td>
                        <td><?= text_('txtpasien', ($billing['NAMA_PASIEN'] ?? ''), '255', 'required', '[Nama Pasien]') ?></td>
                    </tr>
                    <tr>
                        <td width="20%">Alamat Pasien</td>
                        <td><?= text_('txtalamat', ($billing['ALAMAT'] ?? ''), '255', 'required', '[Alamat Pasien]') ?></td>
                    </tr>
                    <tr style="font-weight:bold; font-size: 20px">
                        <td width="20%">Total</td>
                        <?= hidden_('totalAll', 0) ?>
                        <td id="totalView"></td>
                    </tr>
                </table>

                <!-- Obat -->
                <table class="table table-bordered">
                    <td colspan="6">
                        Pemberian Obat / Infus <button class="btn btn-info btn-sm" type="button"
                            id="addRow">Add</button>
                        <?= $this->farmasihelper->btnTemplateResep(
                            text: 'Template Resep',
                        ); ?>
                    </td>
                    <tr>
                        <td></td>
                        <td>Nama Obat / Cairan</td>
                        <td>Jumlah</td>
                        <td>Diskon (%)</td>
                        <td>Sub Total (Rp)</td>
                        <td>Aksi</td>
                    </tr>
                    <tbody id="medicineTable">
                        <?php if (!empty($dataObat)) {
                            $rowCount = 1;
                            foreach ($dataObat as $obat) {
                                $rowCountIndex = $rowCount - 1;
                                $stockSafe = $obat['JUMLAH'] > ($detailObat[$rowCountIndex]['STOK'] ?? 0) ? false : (($detailObat[$rowCountIndex]['STOK'] ?? 0) == 0 ? false : true); ?>
                                <tr class="items-obat">
                                    <td class="row-number"><?= $rowCount; ?>.</td>
                                    <td>
                                        <input type="text" id="obat_label<?= $rowCount ?>" class="obat form-control form-control-sm required" placeholder="Nama Obat"
                                            name="nama_obat[]" data-id="<?= $rowCount ?>" value="<?= $detailObat[$rowCountIndex]['BARANG_PROD'] ?? $obat['NAMA_OBAT'] ?>">
                                        <input type="hidden" id="obat_value<?= $rowCount ?>" name="obat_id[]" value="<?= $obat['KODE_OBAT'] ?>">
                                        <input type="hidden" id="obat_nama<?= $rowCount ?>" name="obat_nama[]" value="<?= $detailObat[$rowCountIndex]['NAMA_OBAT'] ?? $obat['NAMA_OBAT'] ?>">
                                        <input type="hidden" id="obat_stock<?= $rowCount ?>" name="obat_stock[]" value="<?= $detailObat[$rowCountIndex]['STOK'] ?? 0 ?>">
                                        <input type="hidden" id="obat_harga<?= $rowCount ?>" name="obat_harga[]" value="<?= $detailObat[$rowCountIndex]['HARGA_JUAL'] ?? 0 ?>">
                                        Stock : <span id="stock_obat<?= $rowCount ?>"><?= $this->helper->formatAngka($detailObat[$rowCountIndex]['STOK'], 3) ?></span><br>
                                        Harga : <span id="harga_obat<?= $rowCount ?>"><?= $this->helper->formatAngka($detailObat[$rowCountIndex]['HARGA_JUAL']) ?></span><br>
                                        Komposisi : <span id="komposisi_obat<?= $rowCount ?>"><?= $detailObat[$rowCountIndex]['KOMPOSISI'] ?? '' ?></span>
                                    </td>
                                    <td><input type="text" class="form-control form-control-sm required angkaobat" id="jml<?= $rowCount ?>" name="jml[]"
                                            value="<?= $this->helper->formatAngka($obat['JUMLAH'], 3) ?>" data-id="<?= $rowCount ?>" <?= (!$stockSafe) ? 'style="background-color: red;"' : '' ?>></td>
                                    <td><input type="text" class="form-control form-control-sm angkaobat" id="diskon<?= $rowCount ?>" name="diskon[]" value="<?= $this->helper->formatAngka($obat['DISKON']) ?>" data-id="<?= $rowCount ?>"></td>
                                    <td><input type="text" class="form-control form-control-sm" id="sub_total_obat<?= $rowCount ?>" name="sub_total_obat[]" value="<?= $this->helper->formatAngka($obat['TOTAL']) ?>" readonly></td>
                                    <td class="text-center">
                                        <button class="btn btn-danger btn-sm remove-obat-row" type="button"><i class="fa fa-times"></i></button>
                                    </td>
                                </tr>
                        <?php $rowCount++;
                            }
                        } ?>
                    </tbody>
                </table>

                <!-- Obat Racikan -->
                <table class="table table-bordered">
                    <td colspan="6">
                        Pemberian Obat Racikan
                        <button class="btn btn-info btn-sm" id="addRowRacik" type="button">Add</button>
                    </td>
                    <tr>
                        <td></td>
                        <td>Nama Obat / Cairan</td>
                        <td>Bentuk Racikan</td>
                        <td>Jumlah</td>
                        <td>Sub Total</td>
                        <td>Aksi</td>
                    </tr>
                    <tbody id="medicineRacikTable">
                        <?php if (!empty($dataObatRacik)) {
                            $total = $totalRacik['RACIKKE'];
                            $rowData = 0;
                            for ($rowCountRacik = 1; $rowCountRacik <= $total; $rowCountRacik++) {
                                $rowCountRacikIndex = $rowCountRacik - 1;
                                $subtotal = 0; ?>
                                <tr class="items-racik">
                                    <td class="racik-row-number"><?= $rowCountRacik; ?>.</td>
                                    <td>
                                        <table class="table table-template">
                                            <thead>
                                                <tr>
                                                    <th class="bg-info text-white" width="60%">Item Obat</th>
                                                    <th class="bg-info text-white" width="10%">Bagian</th>
                                                    <th class="bg-info text-white" width="10%">Vol/mg</th>
                                                    <th class="bg-info text-white" width="10%">Jumlah</th>
                                                    <th class="bg-info text-white text-center" width="10%">Actions</th>
                                                </tr>
                                            </thead>
                                            <tbody id="obatContainer">
                                                <?php for ($rowCountObatRacik = 1; $rowCountObatRacik <= $jumlahRacik[$rowCountRacikIndex]; $rowCountObatRacik++) {
                                                    $subtotal += $dataObatRacik[$rowData]['TOTAL'];
                                                    $rowCountObatRacikIndex = $rowCountObatRacik - 1;
                                                    $kodeObat = $dataObatRacik[$rowData]['KODE_OBAT'] ?? '';
                                                    $namaObat = $dataObatRacik[$rowData]['NAMA_OBAT'] ?? '';
                                                    $hasil = 0;
                                                    $decimal = 0;
                                                    $volume = $dataObatRacik[$rowData]['VOLUME_RACIK'] ?? null;
                                                    $bagian = $dataObatRacik[$rowData]['BAGIAN_RACIK'] ?? null;
                                                    $volumeObat = ($detailRacik[$rowCountRacikIndex][$rowCountObatRacikIndex]['VOLUME'] ?? 0) == 0 ? 1 : $detailRacik[$rowCountRacikIndex][$rowCountObatRacikIndex]['VOLUME'];
                                                    if ($bagian != null) {
                                                        $splitDosis = str_split($bagian);
                                                        if (strpos($bagian, '/') !== false) {
                                                            list($numerator, $denominator) = explode('/', $bagian);
                                                            if (is_numeric($numerator) && is_numeric($denominator) && $denominator != 0) {
                                                                $decimal = floatval($numerator) / floatval($denominator);
                                                            }
                                                        } else if (is_numeric($splitDosis[0]) && !isset($splitDosis[1])) {
                                                            $decimal = $bagian;
                                                        } elseif (preg_match('/^[0-9],[0-9]+$/', $bagian) || preg_match('/^[0-9].[0-9]+$/', $bagian)) {
                                                            $decimal = floatval(str_replace(',', '.', $bagian));
                                                        }
                                                        $hasil = $decimal * $dataObatRacik[$rowData]['JUMLAH_RACIK'] * $volumeObat;
                                                    } elseif ($volume != null) {
                                                        $vol = floatval($volume);
                                                        if (!is_nan($vol)) {
                                                            $hasil = $vol * $dataObatRacik[$rowData]['JUMLAH_RACIK'];
                                                        }
                                                    }
                                                    $result = 0;
                                                    if ($hasil > 0 && $volumeObat > 0) {
                                                        $result = ceil($hasil / $volumeObat);
                                                    } ?>
                                                    <tr class="obat-row">
                                                        <td>
                                                            <input type="text" class="obatracik form-control form-control-sm required" placeholder="Nama Obat"
                                                                name="nama_obat_racik[<?= $rowCountRacik; ?>][]" value="<?= $detailRacik[$rowCountRacikIndex][$rowCountObatRacikIndex]['BARANG_PROD'] ?? $namaObat ?>"
                                                                id="obat_racik<?= $rowCountRacik . "-" . $rowCountObatRacik ?>" data-id="<?= $rowCountRacik . "-" . $rowCountObatRacik ?>" data-racikId="<?= $rowCountRacik ?>">
                                                            <input type="hidden" name="obat_racik_nama[<?= $rowCountRacik; ?>][]"
                                                                value="<?= $detailRacik[$rowCountRacikIndex][$rowCountObatRacikIndex]['NAMA_OBAT'] ?? $namaObat ?>"
                                                                id="obat_racik_nama<?= $rowCountRacik . "-" . $rowCountObatRacik ?>">
                                                            <input type="hidden" name="obat_racik_id[<?= $rowCountRacik; ?>][]"
                                                                value="<?= $kodeObat ?>"
                                                                id="obat_racik_value<?= $rowCountRacik . "-" . $rowCountObatRacik ?>">
                                                            <input type="hidden" name="volume_racik[<?= $rowCountRacik; ?>][]"
                                                                value="<?= $volumeObat ?>"
                                                                id="volume_racik<?= $rowCountRacik . "-" . $rowCountObatRacik ?>">
                                                            <input type="hidden" name="racik_stock[<?= $rowCountRacik; ?>][]"
                                                                value="<?= $detailRacik[$rowCountRacikIndex][$rowCountObatRacikIndex]['STOK'] ?? 0 ?>"
                                                                id="racik_stock<?= $rowCountRacik . "-" . $rowCountObatRacik ?>">
                                                            <input type="hidden" name="racik_harga[<?= $rowCountRacik; ?>][]"
                                                                value="<?= $detailRacik[$rowCountRacikIndex][$rowCountObatRacikIndex]['HARGA_JUAL'] ?? 0 ?>"
                                                                id="racik_harga<?= $rowCountRacik . "-" . $rowCountObatRacik ?>">
                                                            <input type="hidden" name="jumlah_id[<?= $rowCountRacik; ?>][]" value="<?= $result; ?>" id="jumlah_id<?= $rowCountRacik . "-" . $rowCountObatRacik ?>">
                                                            Stock : <span id="stock_racik<?= $rowCountRacik . "-" . $rowCountObatRacik ?>"><?= $detailRacik[$rowCountRacikIndex][$rowCountObatRacikIndex]['STOK'] ?? 0 ?></span><br>
                                                            Harga : <span id="harga_racik<?= $rowCountRacik . "-" . $rowCountObatRacik ?>"><?= $detailRacik[$rowCountRacikIndex][$rowCountObatRacikIndex]['HARGA_JUAL'] ?? 0 ?></span><br>
                                                            Volume : <span id="volume_racik_detail<?= $rowCountRacik . "-" . $rowCountObatRacik ?>"><?= $detailRacik[$rowCountRacikIndex][$rowCountObatRacikIndex]['VOLUME'] ?? 0 ?></span><br>
                                                            Komposisi : <span id="komposisi_racik<?= $rowCountRacik . "-" . $rowCountObatRacik ?>"><?= $detailRacik[$rowCountRacikIndex][$rowCountObatRacikIndex]['KOMPOSISI'] ?? '' ?></span>
                                                        </td>
                                                        <td><input type="text" class="form-control form-control-sm angkaracik" placeholder="Bagian" name="bagian_obat[<?= $rowCountRacik; ?>][]" id="bagian_obat<?= $rowCountRacik . "-" . $rowCountObatRacik ?>"
                                                                <?= $bagian != null ? 'value="' . $bagian . '"' : '' ?> data-id="<?= $rowCountRacik . "-" . $rowCountObatRacik ?>" /></td>
                                                        <td><input type="text" class="form-control form-control-sm angkaracik" placeholder="Volume" name="volume_obat[<?= $rowCountRacik; ?>][]" id="volume_obat<?= $rowCountRacik . "-" . $rowCountObatRacik ?>"
                                                                <?= $volume != null ? 'value="' . $this->helper->formatAngka($volume, 3) . '"' : '' ?> data-id="<?= $rowCountRacik . "-" . $rowCountObatRacik ?>" /></td>
                                                        <td id="jumlah<?= $rowCountRacik . "-" . $rowCountObatRacik ?>"
                                                            <?= $result > ($detailRacik[$rowCountRacikIndex][$rowCountObatRacikIndex]['STOK'] ?? 0) ? 'style="background-color: red;"' : (($detailRacik[$rowCountRacikIndex][$rowCountObatRacikIndex]['STOK'] ?? 0) == 0 ? 'style="background-color: red;"' : '') ?>>
                                                            <?= $this->helper->formatRupiah($result, 3); ?>
                                                        </td>
                                                        <td class="text-center action-buttons">
                                                            <?php if ($rowCountObatRacik == $jumlahRacik[$rowCountRacikIndex]) { ?>
                                                                <button type="button" class="btn btn-info btn-sm addRow"
                                                                    data-array="<?= $rowCountRacik; ?>"><b>+</b></button>
                                                                <button type="button" class="btn btn-danger btn-sm removeRow"
                                                                    data-array="<?= $rowCountRacik; ?>"><b>-</b></button>
                                                            <?php } ?>
                                                        </td>
                                                    </tr>
                                                <?php $rowData++;
                                                } ?>
                                            </tbody>
                                        </table>
                                    </td>
                                    <td><input type="text" class="form-control form-control-sm required" name="bentuk_racikan[]" value="<?= $dataObatRacik[$rowData - 1]['BENTUK_RACIK'] ?>"></td>
                                    <td><input type="text" class="form-control form-control-sm required angkaracik" name="jml_racik[]" id="jml_racik<?= $rowCountRacik ?>" data-id="<?= $rowCountRacik ?>" value="<?= $this->helper->formatAngka($dataObatRacik[$rowData - 1]['JUMLAH_RACIK'], 3) ?>"></td>
                                    <td><input type="text" class="form-control form-control-sm" id="sub_total_racikan<?= $rowCountRacik ?>" name="sub_total_racikan[]" value="<?= $this->helper->formatRupiah($subtotal) ?>" readonly></td>
                                    <td class="text-center">
                                        <button class="btn btn-danger btn-sm remove-racik-row" type="button"><i class="fa fa-times"></i></button>
                                    </td>
                                </tr>
                        <?php
                            }
                        } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </form>
</section>
<?= $this->endSection() ?>
<?= $this->section('add_script') ?>
<?= $js_notif ?>
<script type="text/javascript" src="<?= PLUGIN_URL ?>sweetalert2/sweetalert2.all.min.js"></script>
<link href="<?= PLUGIN_URL ?>jquery-ui/jquery-ui-timepicker-addon.min.css" rel="stylesheet" type="text/css">
<script src="<?= PLUGIN_URL ?>jquery-ui/jquery-ui-timepicker-addon.min.js"></script>
<script src="<?= JS_URL ?>helper.farmasi.js"></script>
<script type="text/javascript">
    let rowCount = 0;
    let rowCountRacik = 0;
    const obatFields = [
        'nama_obat', 'obat_id', 'obat_nama', 'obat_stock',
        'obat_harga', 'jml', 'diskon', 'sub_total_obat'
    ];
    const racikParentFields = [
        'bentuk_racikan', 'jml_racik', 'sub_total_racikan'
    ];
    const racikChildFields = [
        'nama_obat_racik', 'obat_racik_nama', 'obat_racik_id', 'volume_racik',
        'racik_stock', 'racik_harga', 'jumlah_id', 'bagian_obat', 'volume_obat'
    ];
    $(document).ready(function() {
        initObatAutocomplete('.obat', '<?= base_url('farmasilogistik/autocomplete_obat') ?>', $('#txtDepo').val(), 0, 0, 'obat');
        initObatAutocomplete('.obatracik', '<?= base_url('farmasilogistik/autocomplete_obat') ?>', $('#txtDepo').val(), 0, 0, 'racik');
        initValidateForm({
            formSelector: '#formObat',
            submitUrl: '<?= base_url('farmasilogistik/penjualannonpasien_save') ?>',
            redirectAction: 'href',
            redirectUrl: '<?= base_url('farmasilogistik/penjualannonpasien') ?>',
            btnSelector: 'button#save',
            detailGroups: [{
                    jsonFieldName: 'detail_obat',
                    fields: obatFields
                },
                {
                    jsonFieldName: 'detail_racik',
                    fields: racikParentFields,
                    nested: {
                        key: 'detail_obat_racik',
                        fields: racikChildFields
                    }
                },
            ]
        });
        initTimepicker();
        totalAll();

        rowCount = $('.items-obat').length;
        refreshObatRows();
        $("#addRow").click(function() {
            rowCount++;
            let newRow = `
                <tr class="items-obat">
                    <td class="row-number">${rowCount}.</td>
                    <td>
                        <input type="text" id="obat_label${rowCount}" class="obat form-control form-control-sm required" name="nama_obat[]" placeholder="Nama Obat" data-id="${rowCount}">
                        <input type="hidden" id="obat_value${rowCount}" name="obat_id[]">
                        <input type="hidden" id="obat_nama${rowCount}" name="obat_nama[]">
                        <input type="hidden" id="obat_stock${rowCount}" name="obat_stock[]">
                        <input type="hidden" id="obat_harga${rowCount}" name="obat_harga[]">
                        Stock : <span id="stock_obat${rowCount}"></span><br>
                        Harga : <span id="harga_obat${rowCount}"></span><br>
                        Komposisi : <span id="komposisi_obat${rowCount}"></span>
                    </td>
                    <td><input type="text" style="background-color: red;" class="form-control form-control-sm required angkaobat" id="jml${rowCount}" data-id="${rowCount}" name="jml[]"></td>
                    <td><input type="text" class="form-control form-control-sm angkaobat" id="diskon${rowCount}" data-id="${rowCount}" name="diskon[]"></td>
                    <td><input type="text" class="form-control form-control-sm" id="sub_total_obat${rowCount}" name="sub_total_obat[]" readonly></td>
                    <td class="text-center">
                        <button class="btn btn-danger btn-sm remove-obat-row" type="button"><i class="fa fa-times"></i></button>
                    </td>
                </tr>
            `;
            $("#medicineTable").append(newRow);
            refreshObatRows();
        });
        rowCountRacik = $('.items-racik').length;
        refreshRacikRows();
        updateButtons();
        $("#addRowRacik").click(function() {
            rowCountRacik++;
            let newRow = `
                <tr class="items-racik">
                    <td class="racik-row-number">${rowCountRacik}.</td>
                    <td>
                        <table class="table table-template">
                            <thead>
                                <tr>
                                    <th class="bg-info text-white" width="60%">Item Obat</th>
                                    <th class="bg-info text-white" width="10%">Bagian</th>
                                    <th class="bg-info text-white" width="10%">Vol/mg</th>
                                    <th class="bg-info text-white" width="10%">Jumlah</th>
                                    <th class="bg-info text-white text-center" width="10%">Actions</th>
                                </tr>
                            </thead>
                            <tbody id="obatContainer">
                                <tr class="obat-row">
                                    <td>
                                        <input type="text" class="obatracik form-control form-control-sm required"
                                            placeholder="Nama Obat" name="nama_obat_racik[${rowCountRacik}][]"
                                            id="obat_racik${rowCountRacik}-1" data-id="${rowCountRacik}-1" data-racikId="${rowCountRacik}">
                                        <input type="hidden" name="obat_racik_id[${rowCountRacik}][]"
                                            id="obat_racik_value${rowCountRacik}-1">
                                        <input type="hidden" name="obat_racik_nama[${rowCountRacik}][]"
                                            id="obat_racik_nama${rowCountRacik}-1">
                                        <input type="hidden" name="volume_racik[${rowCountRacik}][]"
                                            id="volume_racik${rowCountRacik}-1">
                                        <input type="hidden" name="racik_stock[${rowCountRacik}][]"
                                            id="racik_stock${rowCountRacik}-1">
                                        <input type="hidden" name="racik_harga[${rowCountRacik}][]"
                                            id="racik_harga${rowCountRacik}-1">
                                        <input type="hidden" name="jumlah_id[${rowCountRacik}][]" id="jumlah_id${rowCountRacik}-1">
                                        Stock : <span id="stock_racik${rowCountRacik}-1"></span><br>
                                        Harga : <span id="harga_racik${rowCountRacik}-1"></span><br>
                                        Volume : <span id="volume_racik_detail${rowCountRacik}-1"></span><br>
                                        Komposisi : <span id="komposisi_racik${rowCountRacik}-1"></span>
                                    </td>
                                    <td><input type="text" class="form-control form-control-sm angkaracik"
                                            placeholder="Bagian" name="bagian_obat[${rowCountRacik}][]"
                                            id="bagian_obat${rowCountRacik}-1" data-id="${rowCountRacik}-1" /></td>
                                    <td><input type="text" class="form-control form-control-sm angkaracik"
                                            placeholder="Volume" name="volume_obat[${rowCountRacik}][]"
                                            id="volume_obat${rowCountRacik}-1" data-id="${rowCountRacik}-1" /></td>
                                    <td id="jumlah${rowCountRacik}-1" style="background-color: red;">0</td>
                                    <td class="text-center action-buttons">
                                        <button type="button" class="btn btn-info btn-sm addRow"
                                            data-array="${rowCountRacik}"><b>+</b></button>
                                        <button type="button" class="btn btn-danger btn-sm removeRow"
                                            data-array="${rowCountRacik}"><b>-</b></button>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </td>
                    <td><input type="text" class="form-control form-control-sm required" name="bentuk_racikan[]"></td>
                    <td><input type="text" class="form-control form-control-sm required angkaracik" name="jml_racik[]" 
                        id="jml_racik${rowCountRacik}" data-id="${rowCountRacik}"></td>
                    <td><input type="text" class="form-control form-control-sm required" name="sub_total_racikan[]" 
                        id="sub_total_racikan${rowCountRacik}" readonly></td>
                    <td class="text-center">
                        <button class="btn btn-danger btn-sm remove-racik-row" type="button"><i class="fa fa-times"></i></button>
                    </td>
                </tr>
            `;
            $("#medicineRacikTable").append(newRow);
            refreshRacikRows();
            updateButtons();
        });
        // Fungsi untuk menambahkan row baru
        $(document).on('click', '.addRow', function() {
            let table = $(this).closest('table'); // Cari tabel yang sesuai
            let rowCountRacik = $(this).data('array');
            let rowCountObatRacik = table.find('.obat-row').length + 1; // Hitung jumlah row dalam tabel ini

            let newRow = `
            <tr class="obat-row">
                <td>
                    <input type="text" class="obatracik form-control form-control-sm required"
                        placeholder="Nama Obat" name="nama_obat_racik[${rowCountRacik}][]"
                        id="obat_racik${rowCountRacik}-${rowCountObatRacik}" data-id="${rowCountRacik}-${rowCountObatRacik}" data-racikId="${rowCountRacik}">
                    <input type="hidden" name="obat_racik_id[${rowCountRacik}][]"
                        id="obat_racik_value${rowCountRacik}-${rowCountObatRacik}">
                    <input type="hidden" name="obat_racik_nama[${rowCountRacik}][]"
                        id="obat_racik_nama${rowCountRacik}-${rowCountObatRacik}">
                    <input type="hidden" name="volume_racik[${rowCountRacik}][]"
                        id="volume_racik${rowCountRacik}-${rowCountObatRacik}">
                    <input type="hidden" name="racik_stock[${rowCountRacik}][]"
                        id="racik_stock${rowCountRacik}-${rowCountObatRacik}">
                    <input type="hidden" name="racik_harga[${rowCountRacik}][]"
                        id="racik_harga${rowCountRacik}-${rowCountObatRacik}">
                    <input type="hidden" name="jumlah_id[${rowCountRacik}][]" id="jumlah_id${rowCountRacik}-${rowCountObatRacik}">
                    Stock : <span id="stock_racik${rowCountRacik}-${rowCountObatRacik}"></span><br>
                    Harga : <span id="harga_racik${rowCountRacik}-${rowCountObatRacik}"></span><br>
                    Volume : <span id="volume_racik_detail${rowCountRacik}-${rowCountObatRacik}"></span><br>
                    Komposisi : <span id="komposisi_racik${rowCountRacik}-${rowCountObatRacik}"></span>
                </td>
                <td><input type="text" class="form-control form-control-sm angkaracik"
                        placeholder="Bagian" name="bagian_obat[${rowCountRacik}][]"
                        id="bagian_obat${rowCountRacik}-${rowCountObatRacik}" data-id="${rowCountRacik}-${rowCountObatRacik}" /></td>
                <td><input type="text" class="form-control form-control-sm angkaracik"
                        placeholder="Volume" name="volume_obat[${rowCountRacik}][]"
                        id="volume_obat${rowCountRacik}-${rowCountObatRacik}" data-id="${rowCountRacik}-${rowCountObatRacik}" /></td>
                <td id="jumlah${rowCountRacik}-${rowCountObatRacik}" style="background-color: red;">0</td>
                <td class="text-center action-buttons">
                    <button type="button" class="btn btn-info btn-sm addRow"
                        data-array="${rowCountRacik}"><b>+</b></button>
                    <button type="button" class="btn btn-danger btn-sm removeRow"
                        data-array="${rowCountRacik}"><b>-</b></button>
                </td>
            </tr>
        `;

            table.find('tbody').append(newRow); // Tambahkan row ke template yang sesuai
            refreshRacikRows();
            updateButtons();
        });
        // Fungsi untuk menghapus row
        $(document).on('click', '.removeRow', function() {
            let table = $(this).closest('table');
            let racikId = $(this).data('array');
            if (table.find('.obat-row').length <= 1) {
                alert("Minimal 1 baris");
                return;
            }
            $(this).closest('.obat-row').remove();
            refreshRacikRows();
            updateButtons();
            subTotalRacik(racikId);
        });

        $(document).on('click', '.remove-obat-row', function() {
            $(this).closest('.items-obat').remove();
            refreshObatRows();
            totalAll();
        });

        $(document).on('click', '.remove-racik-row', function() {
            $(this).closest('.items-racik').remove();
            refreshRacikRows();
            updateButtons();
            totalAll();
        });
        $(document).on("keyup", ".angkaobat", function() {
            let val = $(this).val();
            let iddom = $(this).attr('id').replace(/\d+$/, '');
            let id = $(this).data("id");
            val = val.replace(/,(?=.*,)/g, '');
            $(this).val(val);
            if (val.endsWith(',')) return;
            if (/,\d*0$/.test(val)) return;
            let raw = clearFormatAngka(val);
            if (isNaN(raw)) return;
            if (iddom === 'diskon' && raw > 100) {
                raw = 100;
            }
            $(this).val(formatAngka(raw, 3));
            updateJumlahObat(id);
        });
        $(document).on("keyup", ".angkaracik", function() {
            let val = $(this).val();
            let iddom = $(this).attr('id').replace(/[\d-]+$/, '');
            let id = $(this).data("id");
            if (iddom == 'jml_racik' || iddom == 'volume_obat') {
                val = val.replace(/,(?=.*,)/g, '');
                $(this).val(val);
                if (val.endsWith(',')) return;
                if (/,\d*0$/.test(val)) return;
                let raw = clearFormatAngka(val);
                if (isNaN(raw)) return;
                $(this).val(formatAngka(raw, 3));
                if (iddom == 'volume_obat') {
                    document.getElementById(`bagian_obat${id}`).value = '';
                    id = id.split('-')[0];
                }
            }
            if (iddom == 'bagian_obat') {
                document.getElementById(`volume_obat${id}`).value = '';
                id = id.split('-')[0];
            }
            subTotalRacik(id);
        });
    });

    function loading_start() {
        document.getElementById("overlay").style.display = "flex";
    }

    function loading_stop() {
        document.getElementById("overlay").style.display = "none";
    }

    function refreshObatRows() {
        rowCount = $('.items-obat').length;
        $('.items-obat').each(function(index) {
            const id = index + 1;
            const row = $(this);
            row.find('.row-number').text(id + '.');
            row.find('input[name="nama_obat[]"]').attr('id', 'obat_label' + id).attr('data-id', id).data('id', id);
            row.find('input[name="obat_id[]"]').attr('id', 'obat_value' + id);
            row.find('input[name="obat_nama[]"]').attr('id', 'obat_nama' + id);
            row.find('input[name="obat_stock[]"]').attr('id', 'obat_stock' + id);
            row.find('input[name="obat_harga[]"]').attr('id', 'obat_harga' + id);
            row.find('span[id^="stock_obat"]').attr('id', 'stock_obat' + id);
            row.find('span[id^="harga_obat"]').attr('id', 'harga_obat' + id);
            row.find('span[id^="komposisi_obat"]').attr('id', 'komposisi_obat' + id);
            row.find('input[name="jml[]"]').attr('id', 'jml' + id).attr('data-id', id).data('id', id);
            row.find('input[name="diskon[]"]').attr('id', 'diskon' + id).attr('data-id', id).data('id', id);
            row.find('input[name="sub_total_obat[]"]').attr('id', 'sub_total_obat' + id);
        });
    }

    function refreshRacikRows() {
        rowCountRacik = $('.items-racik').length;
        $('.items-racik').each(function(index) {
            const racikId = index + 1;
            const row = $(this);
            row.find('.racik-row-number').text(racikId + '.');
            row.find('input[name="jml_racik[]"]').attr('id', 'jml_racik' + racikId).attr('data-id', racikId).data('id', racikId);
            row.find('input[name="sub_total_racikan[]"]').attr('id', 'sub_total_racikan' + racikId);

            row.find('.obat-row').each(function(childIndex) {
                const childId = childIndex + 1;
                const dataId = racikId + '-' + childId;
                const child = $(this);

                child.find('input.obatracik')
                    .attr('name', `nama_obat_racik[${racikId}][]`)
                    .attr('id', 'obat_racik' + dataId)
                    .attr('data-id', dataId)
                    .attr('data-racikId', racikId)
                    .data('id', dataId)
                    .data('racikId', racikId);
                child.find('input[name^="obat_racik_nama["]')
                    .attr('name', `obat_racik_nama[${racikId}][]`)
                    .attr('id', 'obat_racik_nama' + dataId);
                child.find('input[name^="obat_racik_id["]')
                    .attr('name', `obat_racik_id[${racikId}][]`)
                    .attr('id', 'obat_racik_value' + dataId);
                child.find('input[name^="volume_racik["]')
                    .attr('name', `volume_racik[${racikId}][]`)
                    .attr('id', 'volume_racik' + dataId);
                child.find('input[name^="racik_stock["]')
                    .attr('name', `racik_stock[${racikId}][]`)
                    .attr('id', 'racik_stock' + dataId);
                child.find('input[name^="racik_harga["]')
                    .attr('name', `racik_harga[${racikId}][]`)
                    .attr('id', 'racik_harga' + dataId);
                child.find('input[name^="jumlah_id["]')
                    .attr('name', `jumlah_id[${racikId}][]`)
                    .attr('id', 'jumlah_id' + dataId);
                child.find('input[name^="bagian_obat["]')
                    .attr('name', `bagian_obat[${racikId}][]`)
                    .attr('id', 'bagian_obat' + dataId)
                    .attr('data-id', dataId)
                    .data('id', dataId);
                child.find('input[name^="volume_obat["]')
                    .attr('name', `volume_obat[${racikId}][]`)
                    .attr('id', 'volume_obat' + dataId)
                    .attr('data-id', dataId)
                    .data('id', dataId);
                child.find('td[id^="jumlah"]').attr('id', 'jumlah' + dataId);
                child.find('span[id^="stock_racik"]').attr('id', 'stock_racik' + dataId);
                child.find('span[id^="harga_racik"]').attr('id', 'harga_racik' + dataId);
                child.find('span[id^="volume_racik_detail"]').attr('id', 'volume_racik_detail' + dataId);
                child.find('span[id^="komposisi_racik"]').attr('id', 'komposisi_racik' + dataId);
                child.find('.addRow, .removeRow').attr('data-array', racikId).data('array', racikId);
            });
        });
    }

    function setObatData(id, item, type) {
        if (type === 'obat') {
            $(`#obat_value${id}`).val(item.value);
            $(`#obat_label${id}`).val(item.label);
            $(`#obat_nama${id}`).val(item.obat);
            $(`#obat_stock${id}`).val(item.stock);
            $(`#obat_harga${id}`).val(item.harga);
            $(`#stock_obat${id}`).text(formatAngka(item.stock ?? 0, 3));
            $(`#harga_obat${id}`).text(formatAngka(item.harga ?? 0));
            $(`#komposisi_obat${id}`).text(item.komposisi ?? '');
            updateJumlahObat(id);
        } else {
            $(`#obat_racik_value${id}`).val(item.value);
            $(`#obat_racik${id}`).val(item.label);
            $(`#obat_racik_nama${id}`).val(item.obat);
            $(`#volume_racik${id}`).val(item.volume ?? 0);
            $(`#racik_stock${id}`).val(item.stock ?? 0);
            $(`#racik_harga${id}`).val(item.harga);
            $(`#stock_racik${id}`).text(formatAngka(item.stock ?? 0, 3));
            $(`#harga_racik${id}`).text(formatAngka(item.harga ?? 0));
            $(`#volume_racik_detail${id}`).text(item.volume ?? 0);
            $(`#komposisi_racik${id}`).text(item.komposisi ?? '');
            subTotalRacik(id.split('-')[0]);
        }
    }

    function updateButtons() {
        $('.table-template').each(function(index) {
            let table = $(this);
            let nomorTemplate = index + 1;
            let rowLength = table.find('.obat-row').length;
            table.find('.obat-row').each(function(rowIndex) {
                let actionButtons = $(this).find('.action-buttons');
                let isLast = rowIndex === rowLength - 1;
                actionButtons.html(`
                ${isLast ? `<button type="button" class="btn btn-info btn-sm addRow" data-array="${nomorTemplate}"><b>+</b></button>` : ''}
                <button type="button" class="btn btn-danger btn-sm removeRow" data-array="${nomorTemplate}" ${rowLength <= 1 ? 'disabled' : ''}><b>-</b></button>
            `);
            });
        });
    }

    function updateJumlahObat(dataId) {
        const stok = document.querySelector(`#obat_stock${dataId}`);
        const jmlInput = document.querySelector(`#jml${dataId}`);
        const jml = clearFormatAngka(jmlInput?.value);
        const harga = document.querySelector(`#obat_harga${dataId}`)?.value ?? 0;
        const diskon = clearFormatAngka(document.querySelector(`#diskon${dataId}`)?.value);
        let subTotal = jml * harga;
        subTotal = subTotal - (subTotal * diskon / 100);
        document.querySelector(`#sub_total_obat${dataId}`).value = formatAngka(subTotal);
        if (jml > stok.value || jml <= 0) jmlInput.style.backgroundColor = "red";
        else jmlInput.style.backgroundColor = "";
        totalAll();
    }

    function updateJumlah(dataId) {
        const bagianInput = document.querySelector(`#bagian_obat${dataId}`);
        const volumeInput = document.querySelector(`#volume_obat${dataId}`);
        const racikId = dataId.split('-')[0];
        const jmlInput = document.querySelector(`#jml_racik${racikId}`);
        const jmlRacik = clearFormatAngka(jmlInput?.value);
        const jumlahTd = document.querySelector(`#jumlah${dataId}`);
        const jumlahHidden = document.querySelector(`#jumlah_id${dataId}`);
        const volumeRacik = document.querySelector(`#volume_racik${dataId}`);
        const stokObat = document.querySelector(`#racik_stock${dataId}`);
        const hargaObat = document.querySelector(`#racik_harga${dataId}`)?.value || 0;
        if (!volumeRacik) return; // Jika volume racik tidak ditemukan, hentikan
        const volRacikValue = volumeRacik.value || 1;
        let result = 0;
        if (bagianInput && bagianInput.value.trim() !== '') {
            const decimal = fractionToDecimal(bagianInput.value.trim());
            result = Math.ceil(decimal * jmlRacik);
        } else if (volumeInput && volumeInput.value.trim() !== '') {
            const vol = clearFormatAngka(volumeInput.value);
            result = Math.ceil((vol * jmlRacik) / volRacikValue);
        } else if (jumlahHidden?.dataset.templateActual !== undefined && jumlahHidden.dataset.templateActual !== '') {
            result = clearFormatAngka(jumlahHidden.dataset.templateActual);
        }
        if (jumlahTd) jumlahTd.textContent = formatAngka(result, 3);
        if (jumlahHidden) jumlahHidden.value = result;
        if (result > stokObat.value || result <= 0) jumlahTd.style.backgroundColor = "red";
        else jumlahTd.style.backgroundColor = "";
        return result * hargaObat;
    }

    function totalAll() {
        const obat = sumInputs('input[name="sub_total_obat[]"]');
        const racik = sumInputs('input[name="sub_total_racikan[]"]');
        const total = obat + racik;
        $(`#totalAll`).val(total);
        $(`#totalView`).text(formatAngka(total));
    }

    function subTotalRacik(dataId) {
        let subTotalRacik = 0;
        $(`[data-racikId="${dataId}"]`).each(function() {
            subTotalRacik += updateJumlah(this.dataset.id);
        });
        $(`#sub_total_racikan${dataId}`).val(formatAngka(subTotalRacik));
        totalAll();
    }
</script>
<?= $this->endSection() ?>
