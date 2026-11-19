<?php

use App\Helpers\BpjsHelper;
use App\Libraries\Lfarmasi;

$this->simrs = new Lfarmasi();
$this->helper = new BpjsHelper();
?>
<?= $this->extend('tpl/main_popup') ?>
<?= $this->section('content') ?>
<section class="content">
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Detail Opname</h3>
            <div class="text-right">
                <?= btn_custom_small('btnclose', 'close', 'btn-primary', '<i class="fa fa-times"></i>') ?>
            </div>
        </div>
        <div class="card-body">
            <table>
                <tr>
                    <td>Depo / Gudang</td>
                    <td>&nbsp; : &nbsp;</td>
                    <td><?= $opname['NAMADEPO'] ?></td>
                </tr>
                <tr>
                    <td>Tanggal Opname</td>
                    <td>&nbsp; : &nbsp;</td>
                    <td><?= dateformatindo($opname['TANGGAL_OPNAME'], 8) ?></td>
                </tr>
                <tr>
                    <td>Keterangan</td>
                    <td>&nbsp; : &nbsp;</td>
                    <td><?= $opname['KETERANGAN'] ?></td>
                </tr>
            </table>
            <?= hidden_('opname_id', $opname['ID']) ?>
            <?= hidden_('depo', $opname['IDDEPO']) ?>
            <?= hidden_('kode', $opname['KODE_OPNAME']) ?>
            <div class="text-right">
                <?php if($opname['STATUS'] == 'draft') { ?>
                    <button type="submit" id="btnsubmit" class="btn btn-xs btn-primary"> <i class="fa fa-check"></i> Submit Opname </button>
                <?php } elseif($opname['STATUS'] == 'submitted') { ?>
                    <button type="submit" id="btnapprove" class="btn btn-xs btn-primary"> <i class="fa fa-check"></i> Approve Opname </button>
                    <button type="button" id="btnreject" class="btn btn-xs btn-danger"> <i class="fa fa-times"></i> Reject Opname </button>
                <?php } ?>
            </div>
            <table class="table table-bordered mt-3">
                <tr>
                    <td colspan="8">Data Obat</td>
                </tr>
                <tr>
                    <th>Nama Obat / Cairan</th>
                    <th>Batch</th>
                    <th>Stok Sistem</th>
                    <th>Stok Fisik</th>
                    <th>Selisih</th>
                    <th>Expired</th>
                    <th>Alasan</th>
                    <th>Sub Total</th>
                </tr>
                <tbody>
                    <?php
                    $index = 0;
                    foreach ($dataObat as $row) {
                        $batch = $row['KODE'] . '' . (str_pad($row['NO'], 7, "0", STR_PAD_LEFT)); ?>
                        <tr>
                            <td><?= $row['NAMA_OBAT'] ?></td>
                            <td><?= $batch ?></td>
                            <td><?= $row['STOK_SISTEM'] ?></td>
                            <td><?= $row['STOK_AKTUAL'] ?></td>
                            <td><?= $row['SELISIH'] ?></td>
                            <td><?= dateformatindo($row['EXPIRED_DATE'], 8) ?></td>
                            <td><?= $this->simrs->get_status_mutasi(['KATEGORI' => 'Penyesuaian'])[$row['STATUS_MUTASI']] ?></td>
                            <input type="hidden" name="obat_id[<?= $index ?>]" value="<?= $row['KODE_BATCH'] ?>">
                            <input type="hidden" name="obat_jumlah[<?= $index ?>]" value="<?= $row['SELISIH'] ?>">
                            <input type="hidden" name="expired[<?= $index ?>]" value="<?= $row['EXPIRED_DATE'] ?>">
                            <input type="hidden" name="status_mutasi[<?= $index ?>]" value="<?= $row['STATUS_MUTASI'] ?>">
                            <input type="hidden" name="status_tambah_kurang[<?= $index ?>]" value="<?= $row['STATUS'] ?>">
                            <td><?= numformat($row['SUB_TOTAL_AKTUAL']) ?></td>
                        </tr>
                    <?php $index++; } ?>
                </tbody>
                <tfoot>
                    <tr>
                        <td colspan="7">Total</td>
                        <td><strong><?= numformat($opname['TOTAL_AKTUAL']) ?></strong></td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
</section>
<?= $this->endSection() ?>

<?= $this->section('add_script') ?>
<script type="text/javascript">
$(document).ready(function() {
    $('#btnclose').on('click', function() {
        window.close();
    });
    $('#btnsubmit').on('click', function() {
        if(confirm('Apakah anda yakin submit opname ini?')) {
            $.ajax({
                url: "<?= base_url('farmasilogistik/update_status_opname') ?>",
                type: 'POST',
                data: {
                    btn: 'submitted',
                    id: $('#opname_id').val()
                },
                success: function(response) {
                    toastr.success('Simpan Data Sukses');
                    window.opener.location.reload(true);
                    window.close();
                },
                error: function(xhr, status, error) {
                    alert("An error occurred: " + error);
                }
            })
        }
    });
    $('#btnapprove').on('click', function() {
        if(confirm('Apakah anda yakin approve opname ini?')) {
            let obat_id = [];
            let obat_jumlah = [];
            let expired = [];
            let status_mutasi = [];
            let status_tambah_kurang = [];
            $('input[name^="obat_id"]').each(function() {
                obat_id.push($(this).val());
            });
            $('input[name^="obat_jumlah"]').each(function() {
                obat_jumlah.push($(this).val());
            });
            $('input[name^="expired"]').each(function() {
                expired.push($(this).val());
            });
            $('input[name^="status_mutasi"]').each(function() {
                status_mutasi.push($(this).val());
            });
            $('input[name^="status_tambah_kurang"]').each(function() {
                status_tambah_kurang.push($(this).val());
            });
            $.ajax({
                url: "<?= base_url('farmasilogistik/update_status_opname') ?>",
                type: 'POST',
                data: {
                    btn: 'approved',
                    id: $('#opname_id').val(),
                    depo: $('#depo').val(),
                    kode: $('#kode').val(),
                    obat_id: obat_id,
                    obat_jumlah: obat_jumlah,
                    expired: expired,
                    status_mutasi: status_mutasi,
                    status: status_tambah_kurang
                },
                success: function(response) {
                    toastr.success('Simpan Data Sukses');
                    window.opener.location.reload(true);
                    window.close();
                },
                error: function(xhr, status, error) {
                    alert("An error occurred: " + error);
                }
            })
        }
    });
    $('#btnreject').on('click', function() {
        if(confirm('Apakah anda yakin reject opname ini?')) {
            $.ajax({
                url: "<?= base_url('farmasilogistik/update_status_opname') ?>",
                type: 'POST',
                data: {
                    btn: 'rejected',
                    id: $('#opname_id').val()
                },
                success: function(response) {
                    toastr.success('Simpan Data Sukses');
                    window.opener.location.reload(true);
                    window.close();
                },
                error: function(xhr, status, error) {
                    alert("An error occurred: " + error);
                }
            })
        }
    });
}); /* e: doc ready */
</script>
<?= $this->endSection() ?>