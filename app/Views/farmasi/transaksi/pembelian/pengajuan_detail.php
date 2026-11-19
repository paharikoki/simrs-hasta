<?= $this->extend('tpl/main_popup') ?>
<?= $this->section('content') ?>
<?php
use App\Helpers\BpjsHelper;

$helper = new BpjsHelper();
?>
<section class="content">
    <div class="card card-outline card-info">
        <div class="card-header">
            <h3 class="card-title">Detail Pengajuan Permintaan Barang</h3>
            <div class="text-right">
                <?= btn_custom_small('btnclose', 'close', 'btn-primary', '<i class="fa fa-times"></i>') ?>
            </div>
        </div>
        <div class="card-body">
            <table>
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
            </table>
            <?= hidden_('permintaan_id', $permintaan[0]['ID']) ?>
            <?= hidden_('unit_asal', $permintaan[0]['UNIT_ASAL']) ?>
            <?= hidden_('unit_tujuan', $permintaan[0]['UNIT_TUJUAN']) ?>
            <?= hidden_('kode', $permintaan[0]['KODE']) ?>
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
                    <td colspan="8">Data Obat</td>
                </tr>
                <tr>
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
                        <th>Sub Total Diterima</th>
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
                        <td><?= $row['NAMA_BARANG'] ?></td>
                        <td><?= $row['SATUAN'] ?></td>
                        <td><?= $helper->formatStok($row['STOK']) ?></td>
                        <td><?= $helper->formatStok($row['JUMLAH_MINTA']) ?></td>
                        <?php if($permintaan[0]['STATUS'] != 'draft' && ($permintaan[0]['STATUS'] != 'submitted' || $validasi == 1)) { ?>
                            <td><input type="number" class="form-control form-control-sm jumlah-approved"
                                data-batch="<?= $row['KODE_BATCH'] ?>"
                                data-jumlah="<?= $row['JUMLAH_BATCH'] ?>"
                                data-expired="<?= $row['EXPIRED_BATCH'] ?>"
                                data-status="<?= $row['STATUS_MUTASI'] ?>"
                                data-harga="<?= $row['HARGA_BARANG'] ?>"
                                data-minta="<?= $row['JUMLAH_MINTA'] ?>"
                                data-id="<?= $row['ID'] ?>"
                                name="jumlah_diterima" value="<?= $helper->formatStok($row['JUMLAH_APPROVED']) ?>"
                                <?php if($validasi == 0 || $permintaan[0]['STATUS'] != 'submitted') { ?> readonly <?php } ?>>
                            </td>
                        <?php } ?>
                        <td><?= $row['KETERANGAN']; ?></td>
                        <td><?= $helper->formatRupiah($row['HARGA_BARANG']); ?></td>
                        <td><?= $helper->formatRupiah($row['TOTAL_MINTA']); ?></td>
                        <?php if($permintaan[0]['STATUS'] != 'draft' && ($permintaan[0]['STATUS'] != 'submitted' || $validasi == 1)) { ?>
                            <td><?= $helper->formatRupiah($row['TOTAL_APPROVED']); ?></td>
                        <?php } ?>
                    </tr>
                    <?php $index++; } ?>
                </tbody>
                <tfoot>
                    <tr>
                        <td colspan="<?php if($permintaan[0]['STATUS'] != 'draft' && ($permintaan[0]['STATUS'] != 'submitted' || $validasi == 1)) { echo 7; } else { echo 6; } ?>">Total</td>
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
</section>
<?= $this->endSection() ?>

<?= $this->section('add_script') ?>
<script type="text/javascript">
$(document).ready(function() {
    $('#btnclose').on('click', function() {
        window.close();
    });
    $(document).on("keyup", ".jumlah-approved", function() {
        let maxQty = parseInt($(this).data("minta")); // Jumlah maksimal yang diperbolehkan
        let enteredQty = parseInt($(this).val()) || 0; // Jumlah yang dimasukkan

        if (enteredQty > maxQty) {
            $(this).addClass("is-invalid"); // Tambahkan border merah
            $(this).val(''); // Reset input
        } else if (enteredQty < 0) {
            $(this).addClass("is-invalid"); // Tambahkan border merah
            $(this).val(0); // Reset ke 0 jika negatif
        } else {
            $(this).removeClass("is-invalid"); // Hapus border merah jika input valid
        }
    });
    $('#btnsubmit').on('click', function() {
        if(confirm('Apakah anda yakin submit permintaan ini?')) {
            $.ajax({
                url: "<?= base_url('farmasilogistik/update_status_permintaan') ?>",
                type: 'POST',
                data: {
                    btn: 'submitted',
                    id: $('#permintaan_id').val(),
                    total: $('#total').val()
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
        if(confirm('Apakah anda yakin approve permintaan ini?')) {
            let id_detail     = [];
            let jumlah_terima = [];
            let total_terima  = [];
            let barang_id     = [];
            let jumlah        = [];
            let expired       = [];
            let status_mutasi = [];
            let total_all     = 0;
            $('input[name^="jumlah_diterima"]').each(function() {
                const val = $(this).val();
                if(val && val !== '' && parseFloat(val) > 0) {
                    jumlah_terima.push(val);
                    id_detail.push($(this).data('id'));
                    let total = $(this).data('harga') * val;
                    total_terima.push(total);
                    barang_id.push($(this).data('batch'));
                    jumlah.push($(this).data('jumlah'));
                    expired.push($(this).data('expired'));
                    status_mutasi.push($(this).data('status'));
                    total_all += total;
                }
            });
            $.ajax({
                url: "<?= base_url('farmasilogistik/update_status_permintaan') ?>",
                type: 'POST',
                data: {
                    btn           : 'approved',
                    id            : $('#permintaan_id').val(),
                    unit_asal     : $('#unit_asal').val(),
                    unit_tujuan   : $('#unit_tujuan').val(),
                    kode          : $('#kode').val(),
                    total         : total_all,
                    barang_id     : barang_id,
                    jumlah        : jumlah,
                    expired       : expired,
                    status_mutasi : status_mutasi,
                    jumlah_terima : jumlah_terima,
                    total_terima  : total_terima,
                    id_detail     : id_detail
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
        if(confirm('Apakah anda yakin reject permintaan ini?')) {
            $.ajax({
                url: "<?= base_url('farmasilogistik/update_status_permintaan') ?>",
                type: 'POST',
                data: {
                    btn: 'rejected',
                    id: $('#permintaan_id').val(),
                    total: $('#total').val()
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
