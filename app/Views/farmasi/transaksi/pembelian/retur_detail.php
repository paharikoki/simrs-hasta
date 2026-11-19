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
                    <td>No Trx Pembelian</td>
                    <td>:</td>
                    <td><?= $pembelian[0]['KODE_TRX'] ?></td>
                </tr>
                <tr>
                    <td>Supplier</td>
                    <td>:</td>
                    <td><?= $pembelian[0]['NAMA'] ?></td>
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
                    <th>Harga</th>
                    <th>Sub Total</th>
                </tr>
                <tbody>
                    <?php
                    $total = 0;
                    foreach ($list_obat as $row) {
                        $total += $row['JUMLAH'] * $row['HARGA'];
                    ?>
                        <tr>
                            <td><?= $row['NAMA_OBAT'] ?></td>
                            <td><?= $row['BATCH'] ?></td>
                            <td><?= $row['EXPIRED_DATE'] ?></td>
                            <td><?= $row['JUMLAH'] ?></td>
                            <td><?= rupiah($row['HARGA']); ?></td>
                            <td><?= rupiah($total); ?></td>
                        </tr>
                    <?php } ?>
                </tbody>
                <tfoot>
                    <tr>
                        <td colspan="5">Total</td>
                        <td><strong><?= rupiah($total) ?></strong></td>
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

    }); /* e: doc ready */
</script>
<?= $this->endSection() ?>