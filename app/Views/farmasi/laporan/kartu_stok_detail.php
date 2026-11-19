<?= $this->extend('tpl/main') ?>
<?= $this->section('content') ?>
<section class="content">
    <div class="card card-outline card-info">
        <div class="card-header">
            <h3 class="card-title">Detail Kartu Stok</h3>

            <?= card_element() ?>
        </div>
        <div class="card-body">

            <table class="table table-bordered mt-3">
                <tr>
                    <td>Nama Obat</td>
                    <td colspan="5"><strong><?= $kartu_stok[0]['NAMA_OBAT']; ?></strong></td>
                </tr>
                <tr>
                    <th>Tanggal</th>
                    <th>Keterangan</th>
                    <th>Batch</th>
                    <th>Expired Date</th>
                    <th>Stok Masuk</th>
                    <th>Stok Keluar</th>
                    <th>Sisa Stok</th>
                </tr>
                <tbody>
                    <?php
                    $total = 0;
                    foreach ($kartu_stok as $row) {
                    ?>
                    <tr>
                        <td><?= $row['TANGGAL'] ?></td>
                        <td><?= $row['KETERANGAN'] ?></td>
                        <td><?= $row['BATCH'] ?></td>
                        <td><?= $row['EXPIRED_DATE'] ?></td>
                        <td><?= $row['IN'] ?></td>
                        <td><?= $row['OUT'] ?></td>
                        <td><?= $row['TOTAL'] ?></td>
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