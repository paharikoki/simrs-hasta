<?php

use App\Helpers\BpjsHelper;
use App\Libraries\Lfarmasi;

$this->simrs = new Lfarmasi();
$this->helper = new BpjsHelper();
?>
<?= $this->extend('tpl/main_popup') ?>
<?= $this->section('content') ?>
<link href="<?= CSS_URL ?>spinner-overlay.css" rel="stylesheet" type="text/css">
<section class="content">
    <div id="overlay" style="display:flex;">
        <div class="w-100 d-flex justify-content-center align-items-center">
            <div class="spinner"></div>
        </div>
    </div>
    <div class="card card-outline card-info">
        <div class="card-header">
            <h3 class="card-title"><i class="fa fa-info-circle"></i> Detail Stok Opname</h3>
            <div class="card-tools">
                <?= btn_custom_small('btnclose', 'Tutup', 'btn-primary', '<i class="fa fa-times"></i> Tutup') ?>
            </div>
        </div>
        <div class="card-body">
            <div class="row mb-3">
              <div class="col-md-6"><table class="table table-sm table-borderless">
                <tr>
                    <td>Depo / Gudang</td>
                    <td>&nbsp; : &nbsp;</td>
                    <td><?= $opname['NAMADEPO'] ?></td>
                </tr>
                <tr>
                    <td>Tanggal Opname</td>
                    <td>&nbsp; : &nbsp;</td>
                    <td><?= dateformatindo($opname['TANGGAL_OPNAME'], 71) ?></td>
                </tr>
              </table></div>
              <div class="col-md-6"><table class="table table-sm table-borderless">
                <tr>
                    <td>Keterangan</td>
                    <td>&nbsp; : &nbsp;</td>
                    <td><?= $opname['KETERANGAN'] ?></td>
                </tr>
                <tr><td><strong>Status</strong></td><td>&nbsp; : &nbsp;</td><td><span class="badge badge-<?= $opname['STATUS'] === 'draft' ? 'warning' : ($opname['STATUS'] === 'submitted' ? 'info' : 'success') ?>"><?= esc(strtoupper($opname['STATUS'])) ?></span></td></tr>
              </table></div>
            </div>
            <?= hidden_('opname_id', $opname['ID']) ?>
            <div class="text-right mb-3">
                <?php if($opname['STATUS'] == 'draft') { ?>
                    <button type="button" id="btnsubmit" class="btn btn-xs btn-primary"> <i class="fa fa-check"></i> Submit Opname </button>
                <?php } elseif($opname['STATUS'] == 'submitted') { ?>
                    <button type="button" id="btnapprove" class="btn btn-xs btn-primary"> <i class="fa fa-check"></i> Approve Opname </button>
                    <button type="button" id="btnreject" class="btn btn-xs btn-danger"> <i class="fa fa-times"></i> Reject Opname </button>
                <?php } elseif($opname['STATUS'] == 'approved') { ?>
                    <button type="button" id="btncancelopname" class="btn btn-xs btn-danger"><i class="fa fa-undo"></i> Batal Opname</button>
                <?php } ?>
                <a href="<?= base_url('farmasilogistik/print_opname_farmasi?id=' . enc_dec(1, $opname['ID'])) ?>" class="btn btn-secondary btn-xs"><i class="fa fa-print"></i> Print Opnme</a>
            </div>
            <table class="table table-bordered mt-3" id="data">
                <thead class="bg-gradient-lightblue">
                    <tr>
                        <th>Kode</th>
                        <th>Nama Barang</th>
                        <th>Batch</th>
                        <th>Stok Sistem</th>
                        <th>Stok Fisik</th>
                        <th>Selisih (+/-)</th>
                        <th>Expired</th>
                        <th>Alasan</th>
                        <th>Sub Total Fisik</th>
                        <th>Sub Total Selisih Neto</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $index = 0;
                    $totalKurang = 0;
                    $totalLebih = 0;
                    foreach ($dataObat as $row) { ?>
                        <?php
                        if ((float) $row['SELISIH'] < 0) {
                            $totalKurang += abs((float) $row['SELISIH']);
                        } else {
                            $totalLebih += (float) $row['SELISIH'];
                        }
                        ?>
                        <tr>
                            <td><?= $row['KODEOBAT'] ?></td>
                            <td><?= $row['NAMA_OBAT'] ?></td>
                            <td><?= $row['BATCH_FAKTUR'] ?></td>
                            <td><?= $this->helper->formatAngka($row['STOK_SISTEM'], 3) ?></td>
                            <td><?= $this->helper->formatAngka($row['STOK_AKTUAL'], 3) ?></td>
                            <td><?= $this->helper->formatAngka($row['SELISIH'], 3) ?></td>
                            <td><?= dateformatindo($row['EXPIRED_DATE'], 71) ?></td>
                            <td><?= $this->simrs->get_status_mutasi(['KATEGORI' => 'Penyesuaian'])[$row['STATUS_MUTASI']] ?></td>
                            <td><?= $this->helper->formatAngka($row['SUB_TOTAL_AKTUAL']) ?></td>
                            <td><?= $this->helper->formatAngka($row['SUB_TOTAL_SELISIH']) ?></td>
                        </tr>
                    <?php $index++; } ?>
                </tbody>
                <tfoot>
                    <tr>
                        <td colspan="8">Total</td>
                        <td><strong><?= $this->helper->formatAngka($opname['TOTAL_AKTUAL']) ?></strong></td>
                        <td><strong><?= $this->helper->formatAngka($opname['TOTAL_SELISIH']) ?></strong></td>
                    </tr>
                </tfoot>
            </table>
            <small class="text-muted">
                Selisih unit — Kurang: <strong><?= $this->helper->formatAngka($totalKurang, 3) ?></strong>,
                Lebih: <strong><?= $this->helper->formatAngka($totalLebih, 3) ?></strong>,
                Neto: <strong><?= $this->helper->formatAngka($totalLebih - $totalKurang, 3) ?></strong>
            </small>
        </div>
    </div>
</section>
<?= $this->endSection() ?>

<?= $this->section('add_script') ?>
<script src="<?= JS_URL ?>helper.farmasi.js"></script>
<script type="text/javascript">
$(document).ready(function() {
    $("#data").dataTable({
        dom: '<"container-fluid"<"row"<"col"l><"col"B><"col"f>>>rt<"container-fluid"<"row"<"col"i><"col"p>>>',
        "responsive": true,
        select: {
            style: 'single'  
        },
        buttons: [
            {
                extend: 'collection',
                text: 'Export',
                className: 'btn-primary btn-xs',
                buttons: [
                    'copyHtml5',
                    {
                        extend: 'excelHtml5',
                        exportOptions: {
                            format: {
                                body: function (data, row, column, node) {
                                    arr = [3, 4, 5, 8, 9];
                                    if ((arr.includes(column))) {
                                        return clearFormatAngka(data);
                                    }
                                    return data;
                                }
                            }
                        }
                    },
                    'csvHtml5',
                    'pdfHtml5'
                ]
            },
        ],
        "order": [[ 0, "asc" ]],
        pageLength: 10
    });
    $('#btnclose').on('click', function() {
        window.close();
    });
    initConfirmAction({
        btnSelector: '#btnsubmit',
        submitUrl: "<?= base_url('farmasilogistik/update_status_opname') ?>",
        confirmMessage: 'Apakah anda yakin submit opname ini?',
        data: () => ({ btn: 'submitted', id: $('#opname_id').val() }),
        redirectAction: 'popup'
    });
    initConfirmAction({
        btnSelector: '#btnapprove',
        submitUrl: "<?= base_url('farmasilogistik/update_status_opname') ?>",
        confirmMessage: 'Apakah anda yakin approve opname ini?',
        data: () => ({ btn: 'approved', id: $('#opname_id').val() }),
        redirectAction: 'popup'
    });
    initConfirmAction({
        btnSelector: '#btnreject',
        submitUrl: "<?= base_url('farmasilogistik/update_status_opname') ?>",
        confirmMessage: 'Apakah anda yakin reject opname ini?',
        data: () => ({ btn: 'rejected', id: $('#opname_id').val() }),
        redirectAction: 'popup'
    });
    initConfirmAction({
        btnSelector: '#btncancelopname',
        confirmType: 'native',
        submitUrl: "<?= base_url('farmasilogistik/batal_opname_farmasi') ?>",
        confirmMessage: 'Batalkan approval stok opname ini? Penyesuaian stok akan dibalik dan dokumen kembali menjadi draft.',
        data: () => ({ id: $('#opname_id').val() }),
        redirectAction: 'popup'
    });
    loading_stop();
});
function loading_start() {
    document.getElementById("overlay").style.display = "flex";
}
function loading_stop() {
    document.getElementById("overlay").style.display = "none";
}
</script>
<?= $this->endSection() ?>
