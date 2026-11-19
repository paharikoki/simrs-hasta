<?php

use App\Helpers\BpjsHelper;
use App\Libraries\Lfarmasi;

$this->simrs = new Lfarmasi();
$this->helper = new BpjsHelper();
?>
<?= $this->extend('tpl/main_popup') ?>
<?= $this->section('content') ?>
<style>
    .center {
        margin: 0 40%;
    }
</style>
<section class="content">
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Detail Penjualan Rajal</h3>
            <div class="text-right">
                <?= btn_custom_small('btnclose', 'close', 'btn-primary', '<i class="fa fa-times"></i>') ?>
            </div>
        </div>
        <div class="card-body">
            <table>
                <tr>
                    <td>KODE RM</td>
                    <td>:</td>
                    <td><?= $penjualan[0]['KODE_RM'] ?></td>
                </tr>
                <tr>
                    <td>No Transaksi Penjualan</td>
                    <td>:</td>
                    <td><?= $penjualan[0]['NOTRX_PENJUALAN'] ?></td>
                </tr>
                <tr>
                    <td>Cara Bayar</td>
                    <td>:</td>
                    <td><?= $penjualan[0]['CARABAYAR'] ?></td>
                </tr>
                <tr>
                    <td>NAMA PASIEN</td>
                    <td>:</td>
                    <td><?= $penjualan[0]['NAMA'] ?></td>
                </tr>
            </table>
            <?= hidden_('id_daftar', $penjualan[0]['IDXDAFTAR']) ?>
            <?= hidden_('id_pasien', $penjualan[0]['IDXPASIEN']) ?>
            <?= hidden_('khash', $penjualan[0]['KHASH']) ?>
            <?= hidden_('depo', $penjualan[0]['IDDEPO']) ?>
            <?= hidden_('kode', $penjualan[0]['NOTRX_PENJUALAN']) ?>
            <?= hidden_('jkn', $penjualan[0]['JKN']) ?>
            <?php if(!empty($status) && $status == 0) {
                echo '<div class="bg-red p-2 mt-3 mb-3">
                    '.$message.'<br>Cek lagi stok obat pada resep!
                </div>';
            } ?>
            <table class="table table-bordered mt-3">
                <tr>
                    <td></td>
                    <td colspan="7">Data Obat</td>
                </tr>
                <tr>
                    <th width="4%"></th>
                    <th width="26%">Nama Obat</th>
                    <th width="15%">No Batch</th>
                    <th width="15%">Expired</th>
                    <th width="15%">Beyond Use Date</th>
                    <th width="5%">Jumlah</th>
                    <th width="10%">Harga</th>
                    <th width="10%">Sub Total</th>
                </tr>
                <tbody>
                    <?php
                    $total = 0;
                    $index = 0;
                    $racikke = 1;
                    $jRacik = 0;
                    foreach ($list_obat as $row) {
                        $total += $row['TOTAL'];
                        $mulaiRacik = false;
                        if($row['RACIKKE'] != '0' && $row['RACIKKE'] == $racikke) {
                            $mulaiRacik = true;
                            if($racikke > 1) {
                                echo '<input type="hidden" id="jml_racik'.($racikke-1).' value="'.$jRacik.'"';
                            }
                            $racikke++;
                            $jRacik = 0;
                        }
                        $signa = !$mulaiRacik ? '<td>'. $row['SIGNA'] .'</td>' : '<td></td>';
                        if($mulaiRacik) {
                            $signaRacik = '<td>'. $row['SIGNA_RACIK'] .'</td>'; ?>
                        <tr>
                            <td></td>
                            <td colspan="4">RACIKAN (<?= $row['BENTUK_RACIK'] ?>)</td>
                            <td><?= $row['JUMLAH_RACIK'] ?></td>
                            <td colspan="2"></td>
                        </tr>
                        <?php } $jRacik = $row['ISRACIK'] == '1' ? $jRacik+1 : $jRacik; ?>
                        <tr>
                            <td></td>
                            <td>
                                <?= $row['ISRACIK'] != '0' ? '&nbsp;&nbsp;&nbsp;&nbsp;' : '' ?>
                                <?= $row['NAMA_OBAT'] ?>
                            </td>
                            <td><?= implode(', ', $batch[$index]) ?></td>
                            <td><?= implode(', ', $expired[$index]) ?></td>
                            <td><?= $row['ISRACIK'] == '1' ? '' : text_date('tglbud', '', '10', '', 'BUD') ?></td>
                            <td><?= $row['JUMLAH'] ?></td>
                            <td><?= rupiah($row['HARGA']); ?></td>
                            <td><?= rupiah($row['TOTAL']); ?></td>
                            <input type="hidden" name="detail_id[<?= $index ?>]" value="<?= $row['ID'] ?>">
                        </tr>
                        <?php 
                        $index++; 
                    } ?>
                    <input type="hidden" id="jml_racik<?= ($racikke-1) ?>" value="<?= $jRacik ?>">
                </tbody>
                <tfoot>
                    <tr>
                        <td colspan="7">Total</td>
                        <?= hidden_('total', $total) ?>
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
    $('#tglbud').datepicker({
        changeMonth: true,
        changeYear: true,
        dateFormat: 'yy-mm-dd',
        yearRange: "-100:+1",
    });
    $('#btnclose').on('click', function() {
        window.close();
    });
}); /* e: doc ready */
</script>
<?= $this->endSection() ?>