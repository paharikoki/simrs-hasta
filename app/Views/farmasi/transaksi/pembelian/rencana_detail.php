<?= $this->extend('tpl/main') ?>
<?= $this->section('content') ?>
<section class="content">
    <div class="card card-outline card-info">
        <div class="card-header">
            <h3 class="card-title">Detail Rencana Pembelian Obat</h3>

            <?= card_element() ?>
        </div>
        <div class="card-body">
            <table class="table table-bordered">
                <tr>
                    <td><strong>No Pesanan Pembelian</strong></td>
                    <td><?= isset($pembelian[0]) ? $pembelian[0]['KODE_TRX'] : '-' ?></td>
                </tr>
                <tr>
                    <td><strong>Supplier</strong></td>
                    <td><?= isset($pembelian[0]) ? $pembelian[0]['NAMA_SUPPLIER'] : '-' ?></td>
                </tr>
                <tr>
                    <td><strong>Keterangan</strong></td>
                    <td><?= isset($pembelian[0]) ? $pembelian[0]['KETERANGAN'] : '-' ?></td>
                </tr>
                <tr>
                    <td><strong>Termin Bayar</strong></td>
                    <td><?= isset($pembelian[0]) ? ucfirst($pembelian[0]['TERMIN_BAYAR']) : '-' ?></td>
                </tr>
                <tr>
                    <td><strong>Jumlah Hari</strong></td>
                    <td><?= isset($pembelian[0]) ? $pembelian[0]['JUMLAH_HARI_TERMIN'] : '-' ?></td>
                </tr>
                <tr>
                    <td><strong>Uang Muka (%)</strong></td>
                    <td><?= isset($pembelian[0]) ? $pembelian[0]['UANG_MUKA'] . '%' : '-' ?></td>
                </tr>
                <tr>
                    <td><strong>Nominal Uang Muka</strong></td>
                    <td>Rp.
                        <?= isset($pembelian[0]) ? number_format($pembelian[0]['NOMINAL_UANG_MUKA'], 0, ',', '.') : '0' ?>
                    </td>
                </tr>
                <tr>
                    <td><strong>Jenis PPN</strong></td>
                    <td><?= isset($pembelian[0]) ? strtoupper($pembelian[0]['JENIS_PPN']) : '-' ?></td>
                </tr>
                <tr>
                    <td><strong>Tujuan Kirim</strong></td>
                    <td><?= isset($pembelian[0]) ? $pembelian[0]['TUJUAN_KIRIM'] : '-' ?></td>
                </tr>
                <tr>
                    <td><strong>Biaya Kirim</strong></td>
                    <td>Rp. <?= isset($pembelian[0]) ? number_format($pembelian[0]['BIAYA_KIRIM'], 0, ',', '.') : '0' ?>
                    </td>
                </tr>
                <tr>
                    <td><strong>Biaya Lain-lain</strong></td>
                    <td>Rp. <?= isset($pembelian[0]) ? number_format($pembelian[0]['BIAYA_LAIN'], 0, ',', '.') : '0' ?>
                    </td>
                </tr>
                <tr>
                    <td><strong>Apoteker</strong></td>
                    <td><?= isset($pembelian[0]) ? $pembelian[0]['NAMA_APOTEKER'] : '-' ?></td>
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