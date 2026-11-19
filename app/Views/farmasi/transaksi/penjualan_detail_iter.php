<?php

use App\Helpers\BpjsHelper;
use App\Libraries\Lfarmasi;

$this->simrs = new Lfarmasi();
$this->helper = new BpjsHelper();
?>
<?= $this->extend('tpl/main_popup') ?>
<?= $this->section('content') ?>
<link href="<?= CSS_URL ?>spinner-overlay.css" rel="stylesheet" type="text/css">
<style>
    .center {
        margin: 0 40%;
    }
</style>
<section class="content">
    <div class="card card-outline card-info">
        <div id="overlay">
            <div class="w-100 d-flex justify-content-center align-items-center">
                <div class="spinner"></div>
            </div>
        </div>
        <div class="card-header">
            <h3 class="card-title"><i class="fa fa-info-circle"></i> Detail Penjualan Resep Iter</h3>
            <div class="card-tools">
                <?= btn_custom_small('btnclose', 'Tutup', 'btn-primary', '<i class="fa fa-times"></i> Tutup') ?>
            </div>
        </div>
        <div class="card-body">
            <div class="row mb-3">
                <div class="col-md-6">
                    <table class="table table-sm table-borderless">
                        <tr><td><strong>No Transaksi Penjualan</strong></td><td>:</td><td class="text-primary font-weight-bold"><?= esc($penjualan[0]['NOTRX_PENJUALAN']) ?></td></tr>
                        <tr><td><strong>Nama Pasien</strong></td><td>:</td><td><?= esc($penjualan[0]['NAMA']) ?></td></tr>
                    </table>
                </div>
                <div class="col-md-6">
                    <table class="table table-sm table-borderless">
                        <tr><td><strong>No. RM</strong></td><td>:</td><td><?= esc($penjualan[0]['NOMR']) ?></td></tr>
                        <tr><td><strong>Status</strong></td><td>:</td><td><span class="badge badge-<?= $penjualan[0]['STATUS'] === 'proses' ? 'warning' : 'success' ?>"><?= esc(strtoupper($penjualan[0]['STATUS'])) ?></span></td></tr>
                    </table>
                </div>
            </div>
            <form role="form" name="formverifpenjualan" id="formverifpenjualan" method="post">
                <?= hidden_('khash', $penjualan[0]['KHASH']) ?>
                <?= hidden_('depo', $penjualan[0]['IDDEPO']) ?>
                <?= hidden_('kode', $penjualan[0]['NOTRX_PENJUALAN']) ?>
                <?= hidden_('jkn', empty($penjualan[0]['NAMA_RUANG']) ? $penjualan[0]['JKN'] : $penjualan[0]['JKN_RANAP']) ?>
                <?php if($penjualan[0]['STATUS'] == 'final') { ?>
                    <div class="text-right mt-3">
                        <button type="button" id="btnbtlfinal" class="btn btn-xs btn-danger"> <i class="fa fa-times"></i> Batal Selesai </button>
                    </div>
                <?php } ?>
                <?php if($penjualan[0]['STATUS'] == 'proses') { ?>
                    <div class="text-right mt-3">
                        <button type="submit" id="btnfinal" class="btn btn-xs btn-primary" <?= (!empty($status) && $status == 0) ? 'disabled' : '' ?>> <i class="fa fa-check"></i> Selesai Obat </button>
                    </div>
                <?php } ?>
                <table class="table table-bordered mt-3">
                    <tr>
                        <td witdh="25%">Penerima</td>
                        <td witdh="25%">Penyiapan</td>
                        <td witdh="25%">Verifikator</td>
                        <td witdh="25%">Penyerahan</td>
                    </tr>
                    <tr>
                        <td><?= $this->helper->select_keyval('selpenerima', $penjualan[0]['IDPENERIMA'], $this->simrs->get_apoteker(), 'select2', 'Penerima', (($penjualan[0]['STATUS']=='final' || $penjualan[0]['STATUS']=='ambil') ? 'disabled' : '')) ?></td>
                        <td><?= $this->helper->select_keyval('selpenyiapan', $penjualan[0]['IDPENYIAPAN'], $this->simrs->get_apoteker(), 'select2', 'Penyiapan', (($penjualan[0]['STATUS']=='final' || $penjualan[0]['STATUS']=='ambil') ? 'disabled' : '')) ?></td>
                        <td><?= $this->helper->select_keyval('selverifikator', $penjualan[0]['IDVERIFIKATOR'], $this->simrs->get_apoteker(), 'select2', 'Verifikator', (($penjualan[0]['STATUS']=='final' || $penjualan[0]['STATUS']=='ambil') ? 'disabled' : '')) ?></td>
                        <td><?= $this->helper->select_keyval('selpenyerahan', $penjualan[0]['IDPENYERAHAN'], $this->simrs->get_apoteker(), 'select2', 'Penyerahan', (($penjualan[0]['STATUS']=='final' || $penjualan[0]['STATUS']=='ambil') ? 'disabled' : '')) ?></td>
                    </tr>
                </table>
                <?php if(!empty($status) && $status == 0) {
                    echo '<div class="bg-red p-2 mt-3 mb-3">
                        '.$message.'<br>Cek lagi stok obat pada resep!
                    </div>';
                } ?>
                <table class="table table-bordered mt-3">
                    <tr>
                        <td colspan="12">Data Obat</td>
                    </tr>
                    <tr>
                        <th>Nama Obat</th>
                        <th>No Batch</th>
                        <th>Expired</th>
                        <th>Jumlah</th>
                        <th>Harga</th>
                        <th>Signa</th>
                        <th>Kronis</th>
                        <th>Jumlah Inacbg</th>
                        <th>Jumlah Apol</th>
                        <th>Sub Total Inacbg</th>
                        <th>Sub Total Apol</th>
                        <th>Sub Total</th>
                    </tr>
                    <tbody>
                        <?php
                        $total = 0;
                        $totalInacbg = 0;
                        $totalApol = 0;
                        $index = 0;
                        $racikke = 1;
                        $jRacik = 0;
                        foreach ($list_obat as $row) {
                            $total += $row['TOTAL'];
                            $totalInacbg += $row['TOTAL_INACBG'];
                            $totalApol += $row['TOTAL_APOL'];
                            $mulaiRacik = false;
                            $peruntukan = explode('#', $row['PERUNTUKAN']);
                            $bpjsKronis = in_array('5', $peruntukan) ? 1 : 0;
                            if($row['RACIKKE'] != '0' && $row['RACIKKE'] == $racikke) {
                                $mulaiRacik = true;
                                if($racikke > 1) {
                                    echo '<input type="hidden" id="jml_racik'.($racikke-1).' value="'.$jRacik.'"';
                                }
                                $racikke++;
                                $jRacik = 0;
                            }
                            $signa = !$mulaiRacik ? '<td>'. $row['SIGNA'] .'</td>' : '<td></td>';
                            $kronis = $row['ISRACIK'] != '1' ? '<td> <input class="center" type="checkbox" id="cboxkronis'.$index.'" name="cboxkronis['.$index.']" data-racik="'.($racikke-1).'" data-index="'.$index.'" value="1" checked disabled></td>' : '<td></td>';
                            $jInacbg = '<td class="jInacbg'.($racikke-1).$index.'">'. $this->helper->formatStok($row['JUMLAH_INACBG']) .'</td> <input type="hidden" name="jml_inacbg[]" id="jml_inacbg'.($racikke-1).$index.'" value="'.$row['JUMLAH_INACBG'].'">';
                            $jApol = '<td class="jApol'.($racikke-1).$index.'">'. $this->helper->formatStok($row['JUMLAH_APOL'] ?? 0) .'</td> <input type="hidden" name="jml_apol[]" id="jml_apol'.($racikke-1).$index.'" value="'.$row['JUMLAH_APOL'].'">';
                            $stInacbg = '<td class="stInacbg'.($racikke-1).$index.'">'. $this->helper->formatRupiah($row['TOTAL_INACBG']) .'</td> <input type="hidden" name="st_inacbg[]" id="st_inacbg'.($racikke-1).$index.'" value="'.($row['JUMLAH_INACBG'] * $row['HARGA']).'">';
                            $stApol = '<td class="stApol'.($racikke-1).$index.'">'. $this->helper->formatRupiah($row['TOTAL_APOL']) .'</td> <input type="hidden" name="st_apol[]" id="st_apol'.($racikke-1).$index.'" value="'.($row['JUMLAH_APOL'] * $row['HARGA']).'">';
                            if($mulaiRacik) {
                                $signaRacik = '<td>'. $row['SIGNA_RACIK'] .'</td>';
                                $kronisRacik = '<td><input class="center" type="checkbox" id="cboxkronis'.$index.'" name="cboxkronis['.$index.']" data-racik="'.($racikke-1).'" data-index="'.$index.'" value="1" checked disabled></td>'; ?>
                            <tr>
                                <td colspan="3">RACIKAN (<?= $row['BENTUK_RACIK'] ?>)</td>
                                <td><?= $row['JUMLAH_RACIK'] ?></td>
                                <td></td>
                                <?= $signaRacik.$kronisRacik ?>
                                <td colspan="5"></td>
                            </tr>
                            <?php } $jRacik = $row['ISRACIK'] == '1' ? $jRacik+1 : $jRacik; ?>
                            <tr>
                                <td>
                                    <?= $row['ISRACIK'] != '0' ? '&nbsp;&nbsp;&nbsp;&nbsp;' : '' ?>
                                    <?= $row['NAMA_OBAT'] ?>
                                </td>
                                <td><?= implode(', ', $batch[$index]) ?></td>
                                <td><?= implode(', ', $expired[$index]) ?></td>
                                <td><?= $this->helper->formatStok($row['JUMLAH']) ?></td>
                                <td><?= $this->helper->formatRupiah($row['HARGA']); ?></td>
                                <?= $signa.$kronis.$jInacbg.$jApol.$stInacbg.$stApol ?>
                                <td><?= $this->helper->formatRupiah($row['TOTAL']); ?></td>
                                <input type="hidden" name="detail_id[<?= $index ?>]" value="<?= $row['ID'] ?>">
                                <input type="hidden" name="obat_id[<?= $index ?>]" value="<?= $row['KODE_BATCH'] ?>">
                                <input type="hidden" id="bpjsKronis<?= $index ?>" value="<?= $bpjsKronis ?>">
                                <input type="hidden" name="obat_jumlah[<?= $index ?>]" id="jml_obat<?= $index ?>" value="<?= $row['JUMLAH_BATCH'] ?>">
                                <input type="hidden" id="harga_obat<?= $index ?>" value="<?= $row['HARGA'] ?>">
                                <input type="hidden" name="expired[<?= $index ?>]" value="<?= $row['EXPIRED_DATE'] ?>">
                                <input type="hidden" name="status_mutasi[<?= $index ?>]" value="<?= $row['STATUS_MUTASI'] ?>">
                                <input type="hidden" name="nilai_kronis[<?= $index ?>]" id="nilai_kronis<?= $index ?>" value="<?= $row['KRONIS'] ?>">
                            </tr>
                            <?php 
                            $index++; 
                        }
                        $tInacbg = '<td><strong class="tInacbg">'. $this->helper->formatRupiah($totalInacbg) .'</strong></td>';
                        $tApol = '<td><strong class="tApol">'. $this->helper->formatRupiah($totalApol) .'</strong></td>'; ?>
                        <input type="hidden" id="jml_racik<?= ($racikke-1) ?>" value="<?= $jRacik ?>">
                    </tbody>
                    <tfoot>
                        <tr>
                            <td colspan="9">Total</td>
                            <?= hidden_('total', $total) ?>
                            <?= hidden_('total_inacbg', $totalInacbg) ?>
                            <?= hidden_('total_apol', $totalApol) ?>
                            <?= $tInacbg.$tApol ?>
                            <td><strong><?= $this->helper->formatRupiah($total) ?></strong></td>
                        </tr>
                    </tfoot>
                </table>
            </form>
        </div>
    </div>
</section>
<?= $this->endSection() ?>
<?= $this->section('add_script') ?>
<script src="<?= JS_URL ?>helper.farmasi.js"></script>
<script type="text/javascript">
$(document).ready(function() {
    initValidateForm({
        formSelector: '#formverifpenjualan',
        submitUrl: "<?= base_url('farmasilogistik/update_penjualan_farmasi') ?>",
        btnSelector: 'button#btnfinal',
        redirectAction: 'popup',
        confirmType: 'native',
        confirmMessage: 'Apakah anda yakin menyelesaikan obat ini?',
        arrayFields: [
            'detail_id', 'obat_id', 'obat_jumlah', 'expired', 'status_mutasi',
            'nilai_kronis', 'jml_inacbg', 'jml_apol', 'st_inacbg', 'st_apol'
        ],
        jsonFieldName: 'detail_items',
        extraData: { status: 'final' }
    });
    initConfirmAction({
        btnSelector: '#btnbtlfinal',
        formSelector: '#formverifpenjualan',
        submitUrl: "<?= base_url('farmasilogistik/update_penjualan_farmasi') ?>",
        confirmMessage: 'Apakah anda yakin membatalkan penyelesaian obat ini?',
        arrayFields: ['obat_id', 'obat_jumlah', 'expired', 'status_mutasi'],
        extraData: { status: 'btlfinal' },
        redirectAction: 'popup'
    });
    $('#btnclose').on('click', function() {
        window.close();
    });
});
function loading_start() {
    document.getElementById("overlay").style.display = "flex";
}
function loading_stop() {
    document.getElementById("overlay").style.display = "none";
}
</script>
<?= $this->endSection() ?>
