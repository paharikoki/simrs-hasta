<?php

use App\Helpers\BpjsHelper;
use App\Models\Mapp;
use App\Libraries\Lsimrs;
use App\Libraries\Lapp;
use App\Models\Mrajal;
use App\Models\Mranap;

$this->request = \Config\Services::request();
$this->mapp = new Mapp();
$this->mrajal = new Mrajal();
$this->mranap = new Mranap();
$this->simrs = new Lsimrs();
$this->lapp = new Lapp();
$this->db = db_connect();
$this->helper = new BpjsHelper();
?>
<?= $this->extend('tpl/main_popup') ?>
<?= $this->section('content') ?>
<link href="<?= CSS_URL ?>spinner-overlay.css" rel="stylesheet" type="text/css">
<?php include(APPPATH . 'Views/farmasi/transaksi/inc.pasien_bar_ranap.php'); ?>
<section class="content">
    <div id="overlay">
        <div class="w-100 d-flex justify-content-center align-items-center">
            <div class="spinner"></div>
        </div>
    </div>
    <form role="form" name="formAllObat" id="formAllObat" method="post">
        <input type="hidden" name="id_daftar" value="<?= $idx; ?>" id="idxdaftar">
        <input type="hidden" name="id_pasien" value="<?= $idp; ?>" id="idxpasien">
        <input type="hidden" name="id_billing_obat" value="<?= $idbill; ?>" id="id_billing_obat">
        <input type="hidden" name="id_depo" value="<?= $penjualan[0]['IDDEPO']; ?>" id="id_depo">
        <input type="hidden" name="khash" value="<?= $penjualan[0]['KHASH']; ?>" id="khash">
        <input type="hidden" name="jenis_rawat" value="<?= $penjualan[0]['JENIS_RAWAT']; ?>">
        <input type="hidden" name="statusID" id="statusId">
        <div class="card card-outline card-info">
            <div class="card-header">
                <h3 class="card-title">Tulis Resep Obat</h3>
                <div class="card-tools">
                    <?php if (!empty($list_obat)) { ?>
                    <button class="btn btn-primary" type="button" id="submitForm"> <i class="fa fa-save"></i> Simpan</button>
                    <?php } ?>
                    <button type="button" class="btn btn-tool btn-xs" data-card-widget="maximize">
                        <i class="fas fa-expand"></i>
                    </button>
                    <button type="button" class="btn btn-tool btn-xs" data-card-widget="collapse" title="Collapse">
                        <i class="fas fa-minus"></i>
                    </button>
                </div>
            </div>
            <div class="card-body">
                <table class="table table-bordered">
                    <td colspan="8">
                        Pemberian Obat / Infus
                    </td>
                    <tr>
                        <td></td>
                        <td>Nama Obat / Cairan</td>
                        <th>Batch</th>
                        <td>TGL Expired</td>
                        <td>Harga</td>
                        <td>Jumlah</td>
                        <td>Jumlah Retur</td>
                    </tr>
                    <tbody id="medicineTable">
                        <?php if (empty($list_obat)) { ?>
                            <tr class="items-obat">
                                <td colspan="6">Tidak ada barang.</td>
                            </tr>
                            <?php } else {
                            $rowCount = 1;
                            foreach ($list_obat as $obat) {
                            ?>
                                <tr class="items-obat">
                                    <td><?= $rowCount; ?>. <input type="hidden" name="id[]" value="<?= $obat['ID'] ?>"></td>
                                    <td><input type="text" id="obat_label<?= $rowCount ?>" class="obat form-control form-control-sm required"
                                        placeholder="Nama Obat" name="nama_obat[]" data-id="<?= $rowCount ?>" value="<?= $obat['NAMA_OBAT'] ?>" readonly>
                                        <input type="hidden" id="obat_value<?= $rowCount ?>" name="obat_id[]" value="<?= $obat['KODE_OBAT'] ?>">
                                        <input type="hidden" name="batch[]" value="<?= $obat['KODE_BATCH'] ?>">
                                        <input type="hidden" name="expired[]" value="<?= $obat['EXPIRED_DATE'] ?>">
                                    </td>
                                    <td><?= implode(', ', $batch[$rowCount-1] ?? []) ?? '' ?></td>
                                    <td><?= implode(', ', $expired[$rowCount-1] ?? []) ?></td>
                                    <td><input type="text" class="form-control form-control-sm required" name="harga[]"
                                            value="<?= $this->helper->formatAngka($obat['HARGA']) ?>" readonly></td>
                                    <td><input type="text" class="form-control form-control-sm required " name="jml[]"
                                            value="<?= $this->helper->formatAngka($obat['JUMLAH'], 3) ?>" readonly></td>
                                    <td><input type="text" data-max="<?= $obat['JUMLAH'] ?>"
                                            class="form-control form-control-sm required jumlah-retur" name="jml_retur[]">
                                    </td>
                                </tr>
                        <?php
                                $rowCount++;
                            }
                        } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </form>
</section>
<?= hidden_('allretur', '0') ?>
<script src="<?= JS_URL ?>helper.farmasi.js"></script>
<?php include(APPPATH . 'Views/farmasi/transaksi/datatables/retur_ranap.php'); ?>
<?= $this->endSection() ?>
<?= $this->section('add_script') ?>
<?= $js_notif ?>
<script type="text/javascript">
$(document).ready(function() {
    initConfirmAction({
        btnSelector: '#submitForm',
        formSelector: '#formAllObat',
        submitUrl: '<?= base_url('farmasilogistik/simpan_returobat') ?>',
        confirmMessage: 'Apakah anda yakin proses retur obat ini?',
        arrayFields: ['id', 'obat_id', 'nama_obat', 'jml', 'jml_retur', 'harga', 'batch', 'expired'],
        jsonFieldName: 'detail_retur',
        redirectAction: 'popup'
    });
    $(document).on("keyup", ".jumlah-retur", function() {
        let maxQty = parseFloat($(this).data("max"));
        let val = $(this).val();
        val = val.replace(/,(?=.*,)/g, '');
        $(this).val(val);
        if (val.endsWith(',')) return;
        if (/,\d*0$/.test(val)) return;
        let enteredQty = clearFormatAngka(val);
        $(this).val(formatAngka(enteredQty, 3));
        if (enteredQty > maxQty) {
            $(this).addClass("is-invalid");
            $(this).val('');
        } else if (enteredQty < 0) {
            $(this).addClass("is-invalid");
            $(this).val(0);
        } else {
            $(this).removeClass("is-invalid");
        }
    });
    $('#printallnota').click(function() {
        popUp('<?=base_url()?>farmasilogistik/returobat_print?khash=' + $(this).attr('data-khash'));
    });
});
function loading_start() {
    document.getElementById("overlay").style.display = "flex";
}
function loading_stop() {
    document.getElementById("overlay").style.display = "none";
}
</script>

<?= $this->endSection() ?>