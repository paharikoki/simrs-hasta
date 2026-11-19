<?php

use App\Helpers\BpjsHelper;
use App\Libraries\Lsimrs;

$helper = new BpjsHelper();
$lib = new Lsimrs();
?>
<?= $this->extend('tpl/main_popup') ?>
<?= $this->section('content') ?>
<link href="<?= CSS_URL ?>spinner-overlay.css" rel="stylesheet" type="text/css">
<section class="content">
    <div id="overlay">
        <div class="w-100 d-flex justify-content-center align-items-center">
            <div class="spinner"></div>
        </div>
    </div>
    <div class="card card-outline card-info">
        <div class="card-header">
            <h3 class="card-title"><i class="fa fa-info-circle"></i> Detail Retur Ranap</h3>
            <div class="card-tools">
                <?= btn_custom_small('btnclose', 'Tutup', 'btn-primary', '<i class="fa fa-times"></i> Tutup') ?>
            </div>
        </div>
        <div class="card-body">
            <form role="form" name="formretur" id="formretur" method="post">
                <div class="row mb-3"><div class="col-md-6"><table class="table table-sm table-borderless">
                    <tr>
                        <td>No Transaksi</td>
                        <td>:</td>
                        <td><?= $penjualan[0]['KODE_TRX'] ?></td>
                    </tr>
                    <tr>
                        <td>Cara Bayar</td>
                        <td>:</td>
                        <td><?= $penjualan[0]['CARABAYAR'] ?></td>
                    </tr>
                    <tr>
                        <td>Nama Pasien</td>
                        <td>:</td>
                        <td><?= $penjualan[0]['NAMA'] ?></td>
                    </tr>
                </table></div><div class="col-md-6"><table class="table table-sm table-borderless">
                    <tr>
                        <td>NO RM</td>
                        <td>:</td>
                        <td><?= $penjualan[0]['NOMR'] ?></td>
                    </tr>
                    <tr>
                        <td>Poliklinik</td>
                        <td>:</td>
                        <td><?= $penjualan[0]['NAMA_RUANG'] ?></td>
                    </tr>
                    <?php if($penjualan[0]['STATUS'] != 'proses') { ?>
                    <tr>
                        <td>Di Proses Oleh</td>
                        <td>:</td>
                        <td><?= $lib->get_nama_karyawan($penjualan[0]['UPDATED_BY']) ?></td>
                    </tr>
                    <?php } ?>
                    <tr><td><strong>Status</strong></td><td>:</td><td><span class="badge badge-<?= $penjualan[0]['STATUS'] === 'proses' ? 'warning' : 'success' ?>"><?= esc(strtoupper($penjualan[0]['STATUS'])) ?></span></td></tr>
                </table></div></div>
                <?= hidden_('id', $penjualan[0]['ID']) ?>
                <?= hidden_('khash', $penjualan[0]['KHASH']) ?>
                <?= hidden_('allretur', $allretur) ?>
                <div class="text-right">
                    <?php if($penjualan[0]['STATUS'] == 'proses' && $verif === 1) { ?>
                        <button type="button" id="btnapprove" class="btn btn-xs btn-primary"> <i class="fa fa-check"></i> Approve Retur Unit </button>
                        <button type="button" id="btnreject" class="btn btn-xs btn-danger"> <i class="fa fa-times"></i> Reject Retur Unit </button>
                    <?php } ?>
                    <?php if($penjualan[0]['STATUS'] == 'final' && $verif === 1) { ?>
                        <button type="button" id="btncancelretur" class="btn btn-xs btn-danger"><i class="fa fa-undo"></i> Batal Retur</button>
                    <?php } ?>
                </div>
                <table class="table table-bordered mt-3">
                    <tr>
                        <td colspan="5">Data Obat</td>
                    </tr>
                    <tr>
                        <th>Nama Obat</th>
                        <th>No Batch</th>
                        <th>Expired</th>
                        <th>Jumlah</th>
                        <th>Jumlah Retur Unit</th>
                        <th>Jumlah Retur Farmasi</th>
                    </tr>
                    <tbody>
                        <?php
                        $index = 0;
                        foreach ($list_obat as $row) {
                            $jumlah = $penjualan[0]['STATUS'] == 'proses' ? $row['JUMLAH_BILL'] : $row['JUMLAH']; ?>
                            <tr>
                                <td><?= $row['NAMA_OBAT'] ?></td>
                                <td><?= implode(', ', $batch[$index] ?? []) ?></td>
                                <td><?= implode(', ', $expired[$index] ?? []) ?></td>
                                <td><?= $helper->formatAngka($jumlah, 3) ?></td>
                                <td><?= $helper->formatAngka($row['JUMLAHRETUR_MINTA'], 3) ?></td>
                                <td><input type="text" class="form-control form-control-sm jumlah-approved"
                                    data-jml="<?= $jumlah ?>"
                                    name="jumlah_verif[]" value="<?= $penjualan[0]['STATUS'] == 'proses' ? $helper->formatAngka(($row['JUMLAHRETUR_MINTA'] > $jumlah ? $jumlah : $row['JUMLAHRETUR_MINTA']), 3) : $helper->formatAngka($row['JUMLAHRETUR_VERIF'], 3) ?>"
                                    <?php if($penjualan[0]['STATUS'] != 'proses' || $verif === 0) { ?> readonly <?php } ?>>
                                </td>
                                <?= hidden_('idretur[]', $row['ID']) ?>
                            </tr>
                        <?php $index++; } ?>
                    </tbody>
                </table>
            </form>
        </div>
    </div>
</section>
<?= $this->endSection() ?>

<?= $this->section('add_script') ?>
<script src="<?= JS_URL ?>helper.farmasi.js"></script>
<script type="text/javascript">
$(document).ready(function() {
    initConfirmAction({
        btnSelector: '#btnapprove',
        confirmType: 'native',
        confirmMessage: 'Apakah anda yakin approve retur ini?',
        submitUrl: '<?= base_url('farmasilogistik/update_returobat') ?>',
        formSelector: '#formretur',
        arrayFields: ['idretur', 'jumlah_verif'],
        jsonFieldName: 'detail_retur',
        extraData: { status: 'final' },
        redirectAction: 'none',
        onSuccess: handleReturRedirect
    });
    initConfirmAction({
        btnSelector: '#btnreject',
        confirmType: 'native',
        confirmMessage: 'Apakah anda yakin reject retur ini?',
        submitUrl: '<?= base_url('farmasilogistik/update_returobat') ?>',
        data: () => {
            const params = new URLSearchParams();
            params.set('status', 'batal');
            params.set('id', $('#id').val());
            return params;
        },
        redirectAction: 'none',
        onSuccess: handleReturRedirect
    });
    initConfirmAction({
        btnSelector: '#btncancelretur',
        confirmType: 'native',
        confirmMessage: 'Batalkan retur ini? Stok dan billing akan dikembalikan, lalu retur dapat diproses ulang.',
        submitUrl: '<?= base_url('farmasilogistik/batal_returobat') ?>',
        data: () => new URLSearchParams({ id: $('#id').val() }),
        redirectAction: 'none',
        onSuccess: handleReturRedirect
    });
    $('#btnclose').on('click', function() {
        handleReturRedirect();
    });
    $(document).on("keyup", ".jumlah-approved", function() {
        let maxQty = parseInt($(this).data("jml"));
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
});
function loading_start() {
    document.getElementById("overlay").style.display = "flex";
}
function loading_stop() {
    document.getElementById("overlay").style.display = "none";
}
function handleReturRedirect() {
    const allretur = $('#allretur').val();
    if (allretur == '1') {
        window.opener.location.reload(true);
        window.close();
    } else {
        window.location.href = '<?= base_url('farmasilogistik/form_returranap') ?>?khash=' + $('#khash').val();
    }
}
</script>
<?= $this->endSection() ?>
