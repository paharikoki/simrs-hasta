<?= $this->extend('tpl/main_popup') ?>
<?= $this->section('content') ?>
<section class="content">
    <div class="card card-outline card-info">
        <div class="card-header">
            <h3 class="card-title">Detail Pemesanan Barang</h3>
            <div class="text-right">
                <?= btn_custom_small('btnclose', 'close', 'btn-primary', '<i class="fa fa-times"></i>') ?>
            </div>
        </div>
        <div class="card-body">
            <table>
                <tr>
                    <td>Kode Pesanan</td>
                    <td>&nbsp; : &nbsp;</td>
                    <td><?= $pesanan['KODE'] ?></td>
                </tr>
                <tr>
                    <td>Supplier</td>
                    <td>&nbsp; : &nbsp;</td>
                    <td><?= $pesanan['SUPPLIER'] ?></td>
                </tr>
                <tr>
                    <td>Tanggal Pesanan</td>
                    <td>&nbsp; : &nbsp;</td>
                    <td><?= dateformatindo($pesanan['TANGGAL'], 71) ?></td>
                </tr>
                <tr>
                    <td>Catatan</td>
                    <td>&nbsp; : &nbsp;</td>
                    <td><?= $pesanan['CATATAN'] ?></td>
                </tr>
            </table>
            <table class="table table-bordered mt-3" id="pesanan">
                <tr>
                    <td colspan="8">Data Obat</td>
                </tr>
                <tr>
                    <th>Nama Barang</th>
                    <th>Jumlah</th>
                    <th>Satuan</th>
                    <th>Keterangan</th>
                </tr>
                <tbody>
                    <?php
                    $index = 0;
                    foreach ($dataBarang as $row) { ?>
                    <tr>
                        <td><?= $row['NAMA_BARANG'] ?></td>
                        <td><?= numformat($row['JUMLAH']) ?></td>
                        <td><?= $row['SATUAN_PESANAN'] ?></td>
                        <td><?= $row['KETERANGAN'] ?></td>
                    </tr>
                    <?php $index++; } ?>
                </tbody>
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
}); /* e: doc ready */
</script>
<?= $this->endSection() ?>