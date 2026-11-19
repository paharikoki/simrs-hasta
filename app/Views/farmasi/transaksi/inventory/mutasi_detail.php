<?= $this->extend('tpl/main') ?>
<?= $this->section('content') ?>
<section class="content">
    <div class="card card-outline card-info">
        <div class="card-header">
            <h3 class="card-title">Detail Retur Obat</h3>

            <?= card_element() ?>
        </div>
        <div class="card-body">
            <table>
                <tr>
                    <td>No Trx mutasi</td>
                    <td>:</td>
                    <td><?= $mutasi['KODE_MUTASI'] ?></td>
                </tr>
                <tr>
                    <td>Tanggal Mutasi</td>
                    <td>:</td>
                    <td><?= $mutasi['TANGGAL'] ?></td>
                </tr>
                <tr>
                    <td>Depo Awal</td>
                    <td>:</td>
                    <td><?= $mutasi['NAMA_DEPO_ASAL'] ?></td>
                </tr>
                <tr>
                    <td>Depo Tujuan</td>
                    <td>:</td>
                    <td><?= $mutasi['NAMA_DEPO_TUJUAN'] ?></td>
                </tr>
                <tr>
                    <td>Keterangan</td>
                    <td>:</td>
                    <td><?= $mutasi['KETERANGAN'] ?></td>
                </tr>
            </table>

            <table class="table table-bordered mt-3">
                <tr>
                    <td colspan="6">Data Obat</td>
                </tr>
                <tr>
                    <th>Nama Obat</th>
                    <th>No Batch</th>
                    <th>Expired</th>
                    <th>Jumlah</th>
                    <th>Jumlah Mutasi</th>
                </tr>
                <tbody>
                    <?php
                    $total = 0;
                    foreach ($list_obat as $row) {
                    ?>
                    <tr>
                        <td><?= $row['NAMA_OBAT'] ?></td>
                        <td><?= $row['BATCH'] ?></td>
                        <td><?= $row['EXPIRED_DATE'] ?></td>
                        <td><?= $row['JUMLAH'] ?></td>
                        <td><?= $row['JUMLAH_MUTASI'] ?></td>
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