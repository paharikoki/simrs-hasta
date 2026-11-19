<?php

use App\Helpers\BpjsHelper;

$helper = new BpjsHelper();
?>
<?= $this->extend('tpl/main_popup') ?>
<?= $this->section('content') ?>
<section class="content">
    <div class="card card-outline card-info">
        <div class="card-header">
            <h3 class="card-title">Detail Penerimaan Barang</h3>
            <div class="text-right">
                <?= btn_custom_small('btnclose', 'close', 'btn-primary', '<i class="fa fa-times"></i>') ?>
            </div>
        </div>
        <div class="card-body">
            <table>
                <tr>
                    <td>Kode Penerimaan</td>
                    <td>&nbsp; : &nbsp;</td>
                    <td><?= $penerimaan['KODE'] ?></td>
                </tr>
                <tr>
                    <td>Kode Pesanan</td>
                    <td>&nbsp; : &nbsp;</td>
                    <td><?= $penerimaan['PESANAN'] ?></td>
                </tr>
                <tr>
                    <td>Supplier</td>
                    <td>&nbsp; : &nbsp;</td>
                    <td><?= $penerimaan['SUPPLIER'] ?></td>
                </tr>
                <tr>
                    <td>Gudang</td>
                    <td>&nbsp; : &nbsp;</td>
                    <td><?= $penerimaan['GUDANG'] ?></td>
                </tr>
                <tr>
                    <td>Tanggal Penerimaan</td>
                    <td>&nbsp; : &nbsp;</td>
                    <td><?= dateformatindo($penerimaan['TGL_TERIMA'], 71) ?></td>
                </tr>
                <tr>
                    <td>Catatan</td>
                    <td>&nbsp; : &nbsp;</td>
                    <td><?= $penerimaan['CATATAN'] ?></td>
                </tr>
            </table>
            <table class="table table-bordered mt-3">
                <tr>
                    <td colspan="10">Data Obat</td>
                </tr>
                <tr>
                    <th>No</th>
                    <th>Nama Barang</th>
                    <th>No Batch</th>
                    <th>Tgl Expired</th>
                    <th>Jumlah Pesanan</th>
                    <th>Jumlah Terima</th>
                    <th>Diskon</th>
                    <th>Harga</th>
                    <th>Total</th>
                    <th>Keterangan</th>
                </tr>
                <tbody>
                    <?php
                    foreach ($penerimaanDetail as $key => $row) { ?>
                    <tr>
                        <td><?= $key+1 ?></td>
                        <td><?= $row['NAMA_BARANG'] ?></td>
                        <td><?= $row['NO_BATCH'] ?></td>
                        <td><?= dateformatindo($row['TGL_EXPIRED'], 71) ?></td>
                        <td><?= numformat($row['JUMLAH_PESANAN']) . ' ' . $row['SATUAN_PESANAN'] ?></td>
                        <td><?= ($row['JUMLAH_TERIMA'] != null ? numformat($row['JUMLAH_TERIMA']) : '') . ' ' . $row['SATUAN_TERIMA'] ?></td>
                        <td><?= numformat($row['DISKON']) ?>%</td>
                        <td><?= numformat($row['HARGA']) ?></td>
                        <td><?= $helper->formatRupiah($row['SUB_TOTAL']) ?></td>
                        <td><?= $row['KETERANGAN'] ?></td>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>
            <table class="table table-bordered">
                <tr>
                    <th>Gross</th>
                    <th>Potongan</th>
                    <th>Sub Total</th>
                    <th>PPN</th>
                    <th>Jumlah Tagihan</th>
                </tr>
                <tr>
                    <td><?= $helper->formatRupiah($penerimaan['GROSS']) ?></td>
                    <td><?= $helper->formatRupiah($penerimaan['DISKON']) ?></td>
                    <td><?= $helper->formatRupiah($penerimaan['SUB_TOTAL']) ?></td>
                    <td><?= $helper->formatRupiah($penerimaan['PPN']) ?></td>
                    <td><?= $helper->formatRupiah($penerimaan['TAGIHAN']) ?></td>
                </tr>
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