<?= $this->extend('tpl/main') ?>
<?= $this->section('content') ?>
<section class="content">
    <div class="card card-outline card-info">
        <div class="card-header">
            <h3 class="card-title">Detail Opname Non Farmmasi</h3>

            <?= card_element() ?>
        </div>
        <div class="card-body">
            <table>
                <tr>
                    <td>No Trx Opname</td>
                    <td>:</td>
                    <td><?= $opname['KODE_OPNAME'] ?></td>
                </tr>
                <tr>
                    <td>Tanggal Opname</td>
                    <td>:</td>
                    <td><?= $opname['TANGGAL_OPNAME'] ?></td>
                </tr>
                <tr>
                    <td>Keterangan</td>
                    <td>:</td>
                    <td><?= $opname['KETERANGAN'] ?></td>
                </tr>
            </table>

            <table class="table table-bordered mt-3">
                <tr>
                    <td colspan="6">Data Barang</td>
                </tr>
                <tr>
                    <th>Nama Barang</th>
                    <th>Stok Sistem</th>
                    <th>Stok Aktual</th>
                    <th>Selisih Stok</th>
                </tr>
                <tbody>
                    <?php
                    $total = 0;
                    foreach ($list_barang as $row) {
                    ?>
                    <tr>
                        <td><?= $row['NAMA_BARANG'] ?></td>
                        <td><?= $row['STOK_SISTEM'] ?></td>
                        <td><?= $row['STOK_AKTUAL'] ?></td>
                        <td><?= $row['SELISIH'] ?></td>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</section>
<?= $this->endSection() ?>

<?= $this->section('add_script') ?>
<script type="text/javascript">
$(document).ready(function() {

}); /* e: doc ready */
</script>
<?= $this->endSection() ?>