<?= $this->extend('tpl/main_popup') ?>
<?= $this->section('content') ?>
<?php
use App\Helpers\BpjsHelper;

$helper = new BpjsHelper();
?>
<link href="<?= CSS_URL ?>spinner-overlay.css" rel="stylesheet" type="text/css">
<section class="content">
    <div id="overlay">
        <div class="w-100 d-flex justify-content-center align-items-center">
            <div class="spinner"></div>
        </div>
    </div>
    <form role="form" name="formpermintaanunit" id="formpermintaanunit" method="post">
        <div class="card card-outline card-info">
            <div class="card-header">
                <h3 class="card-title"><i class="fa fa-info-circle"></i> Detail Pengajuan Permintaan Barang</h3>
                <div class="card-tools">
                    <?= btn_custom_small('btnclose', 'Tutup', 'btn-primary', '<i class="fa fa-times"></i> Tutup') ?>
                </div>
            </div>
            <div class="card-body">
                <div class="row mb-3">
                  <div class="col-md-6"><table class="table table-sm table-borderless">
                    <tr>
                        <td>No Trx Pengajuan</td>
                        <td>&nbsp; : &nbsp;</td>
                        <td><?= $permintaan[0]['KODE'] ?></td>
                    </tr>
                    <tr>
                        <td>Unit Asal</td>
                        <td>&nbsp; : &nbsp;</td>
                        <td><?= $permintaan[0]['UNITASAL'] ?></td>
                    </tr>
                  </table></div>
                  <div class="col-md-6"><table class="table table-sm table-borderless">
                    <tr>
                        <td>Unit Tujuan</td>
                        <td>&nbsp; : &nbsp;</td>
                        <td><?= $permintaan[0]['UNITTUJUAN'] ?></td>
                    </tr>
                    <tr>
                        <td>Catatan</td>
                        <td>&nbsp; : &nbsp;</td>
                        <td><?= $permintaan[0]['CATATAN'] ?></td>
                    </tr>
                    <tr><td><strong>Status</strong></td><td>&nbsp; : &nbsp;</td><td><span class="badge badge-<?= $permintaan[0]['STATUS'] === 'draft' ? 'warning' : ($permintaan[0]['STATUS'] === 'submitted' ? 'info' : 'success') ?>"><?= esc(strtoupper($permintaan[0]['STATUS'])) ?></span></td></tr>
                  </table></div>
                </div>
                <?= hidden_('permintaan_id', $permintaan[0]['ID']) ?>
                <div class="text-right">
                    <?php if($validasi == 0 && $permintaan[0]['STATUS'] == 'draft') { ?>
                        <button type="submit" id="btnsubmit" class="btn btn-xs btn-primary"> <i class="fa fa-check"></i> Submit Permintaan Unit </button>
                    <?php } ?>
                    <?php if($validasi == 1 && $permintaan[0]['STATUS'] == 'submitted') { ?>
                        <button type="submit" id="btnapprove" class="btn btn-xs btn-primary"> <i class="fa fa-check"></i> Approve Permintaan Unit </button>
                        <button type="button" id="btnreject" class="btn btn-xs btn-danger"> <i class="fa fa-times"></i> Reject Permintaan Unit </button>
                    <?php } ?>
                    <a href="<?= base_url('farmasilogistik/print_transferbarang?id=' . enc_dec(1, $permintaan[0]['ID']) . '&depo=' . enc_dec(1, $permintaan[0]['UNIT_TUJUAN'])) ?>" class="btn btn-secondary btn-xs"><i class="fa fa-print"></i> Print Permintaan Unit</a>
                </div>
                <table class="table table-bordered mt-3" id="permintaan">
                    <tr>
                        <td colspan="10">Data Obat</td>
                    </tr>
                    <tr>
                        <th>No</th>
                        <th>Kode Barang</th>
                        <th>Nama Barang</th>
                        <th>Satuan</th>
                        <th>Stok</th>
                        <th>Jumlah Minta</th>
                        <?php if($permintaan[0]['STATUS'] != 'draft' && ($permintaan[0]['STATUS'] != 'submitted' || $validasi == 1)) { ?>
                            <th>Jumlah Dikeluarkan</th>
                        <?php } ?>
                        <th>Keterangan</th>
                        <th>Harga</th>
                        <th>Sub Total</th>
                        <?php if($permintaan[0]['STATUS'] != 'draft' && ($permintaan[0]['STATUS'] != 'submitted' || $validasi == 1)) { ?>
                            <th>Sub Total Dikeluarkan</th>
                        <?php } ?>
                    </tr>
                    <tbody>
                        <?php
                        $total = 0;
                        $index = 0;
                        foreach ($list_barang as $row) {
                            $total += $row['TOTAL_MINTA'];
                        ?>
                        <tr>
                            <td><?= $index + 1 ?>.</td>
                            <td><?= $row['KODE_OBAT'] ?></td>
                            <td><?= $row['NAMA_BARANG'] ?></td>
                            <td><?= $row['SATUAN'] ?></td>
                            <td><?= $helper->formatAngka($row['STOK'], 3) ?></td>
                            <td><?= $helper->formatAngka($row['JUMLAH_MINTA'], 3) ?></td>
                            <?php if($permintaan[0]['STATUS'] != 'draft' && ($permintaan[0]['STATUS'] != 'submitted' || $validasi == 1)) { ?>
                                <td>
                                    <input type="text" class="form-control form-control-sm jumlah-approved"
                                        name="jumlah_terima[]" value="<?= $helper->formatAngka($row['JUMLAH_APPROVED'], 3) ?>"
                                        <?php if($validasi == 0 || $permintaan[0]['STATUS'] != 'submitted') { ?> readonly <?php } ?>>
                                    <?= hidden_('id_detail[]', $row['ID']) ?>
                                </td>
                            <?php } ?>
                            <td><?= $row['KETERANGAN']; ?></td>
                            <td><?= $helper->formatAngka($row['HARGA_BARANG']); ?></td>
                            <td><?= $helper->formatAngka($row['TOTAL_MINTA']); ?></td>
                            <?php if($permintaan[0]['STATUS'] != 'draft' && ($permintaan[0]['STATUS'] != 'submitted' || $validasi == 1)) { ?>
                                <td><?= $helper->formatAngka($row['TOTAL_APPROVED']); ?></td>
                            <?php } ?>
                        </tr>
                        <?php $index++; } ?>
                    </tbody>
                    <tfoot>
                        <tr>
                            <td colspan="<?php if($permintaan[0]['STATUS'] != 'draft' && ($permintaan[0]['STATUS'] != 'submitted' || $validasi == 1)) { echo 9; } else { echo 8; } ?>">Total</td>
                            <td><strong><?= $permintaan[0]['TOTAL_MINTA'] ? $helper->formatRupiah($permintaan[0]['TOTAL_MINTA']) : $helper->formatRupiah($total) ?></strong></td>
                            <?php if($permintaan[0]['STATUS'] != 'draft' && ($permintaan[0]['STATUS'] != 'submitted' || $validasi == 1)) { ?>
                                <td><strong><?= $helper->formatRupiah($permintaan[0]['TOTAL_APPROVED']) ?></strong></td>
                            <?php } ?>
                            <?= hidden_('total', $total) ?>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </form>
</section>
<?= $this->endSection() ?>

<?= $this->section('add_script') ?>
<script src="<?= JS_URL ?>helper.farmasi.js"></script>
<script type="text/javascript">
$(document).ready(function() {
    const updateStatusUrl = "<?= base_url('farmasilogistik/update_status_permintaan') ?>";
    initConfirmAction({
        btnSelector: '#btnsubmit',
        confirmMessage: 'Apakah anda yakin submit permintaan ini?',
        submitUrl: updateStatusUrl,
        data: () => {
            const params = new URLSearchParams();
            params.set('btn', 'submitted');
            params.set('permintaan_id', $('#permintaan_id').val());
            params.set('total', $('#total').val());
            return params;
        },
        redirectAction: 'popup'
    });
    initConfirmAction({
        btnSelector: '#btnapprove',
        confirmMessage: 'Apakah anda yakin approve permintaan ini?',
        submitUrl: updateStatusUrl,
        data: () => {
            const detail = collectDetailItems('#formpermintaanunit', ['id_detail', 'jumlah_terima']);
            const fd = new FormData();
            fd.append('btn', 'approved');
            fd.append('permintaan_id', $('#permintaan_id').val());
            fd.append('detail', JSON.stringify(detail));
            return fd;
        },
        redirectAction: 'popup'
    });
    initConfirmAction({
        btnSelector: '#btnreject',
        confirmMessage: 'Apakah anda yakin reject permintaan ini?',
        submitUrl: updateStatusUrl,
        data: () => {
            const params = new URLSearchParams();
            params.set('btn', 'rejected');
            params.set('permintaan_id', $('#permintaan_id').val());
            return params;
        },
        redirectAction: 'popup'
    });
    $('#btnclose').on('click', function() {
        window.close();
    });
    $(document).on("keyup", ".jumlah-approved", function() {
        let maxQty = parseInt($(this).data("minta"));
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
</script>
<?= $this->endSection() ?>
