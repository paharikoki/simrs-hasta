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
            <h3 class="card-title"><i class="fa fa-info-circle"></i> Detail Penjualan Rajal</h3>
            <div class="card-tools">
                <?= btn_custom_small('btnclose', 'Tutup', 'btn-primary', '<i class="fa fa-times"></i>') ?>
            </div>
        </div>
        <div class="card-body">
            <div class="row mb-3">
                <div class="col-md-6">
                    <table class="table table-sm table-borderless">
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
                    </table>
                </div>
                <div class="col-md-6">
                    <table class="table table-sm table-borderless">
                        <tr>
                            <td>NAMA PASIEN</td>
                            <td>:</td>
                            <td><?= $penjualan[0]['NAMA'] ?></td>
                        </tr>
                        <tr>
                            <td>NO RM</td>
                            <td>:</td>
                            <td><?= $penjualan[0]['NOMR'] ?></td>
                        </tr>
                        <tr>
                            <td>Poliklinik</td>
                            <td>:</td>
                            <td><?= $penjualan[0]['POLY'] ?></td>
                        </tr>
                        <tr>
                            <td><strong>Status</strong></td>
                            <td>:</td>
                            <td><span class="badge badge-<?= $penjualan[0]['STATUS'] === 'proses' ? 'warning' : 'success' ?>"><?= esc(strtoupper($penjualan[0]['STATUS'])) ?></span></td>
                        </tr>
                    </table>
                </div>
            </div>
            <form role="form" name="formverifpenjualan" id="formverifpenjualan" method="post">
                <?= hidden_('id_daftar', $penjualan[0]['IDXDAFTAR']) ?>
                <?= hidden_('id_pasien', $penjualan[0]['IDXPASIEN']) ?>
                <?= hidden_('khash', $penjualan[0]['KHASH']) ?>
                <?= hidden_('depo', $penjualan[0]['IDDEPO']) ?>
                <?= hidden_('kode', $penjualan[0]['NOTRX_PENJUALAN']) ?>
                <?= hidden_('jkn', $penjualan[0]['JKN']) ?>
                <?= hidden_('norawat', $penjualan[0]['NORAWAT']) ?>
                <div class="text-right mt-3">
                    <?php if ($penjualan[0]['STATUS'] == 'proses') { ?>
                        <button type="button" id="btnpending" class="btn btn-xs btn-danger"><i class="fa fa-times-circle"></i> Pending</button>
                    <?php } ?>
                    <?php if ($penjualan[0]['STATUS'] == 'final') { ?>
                        <button type="button" id="btnbtlfinal" class="btn btn-xs btn-danger"> <i class="fa fa-times"></i> Batal Selesai </button>
                        <button type="button" id="btnambil" class="btn btn-xs btn-primary"><i class="fa fa-<?= $panggil_antrian ? 'volume-up' : 'handshake' ?>"></i> <?= $panggil_antrian ? 'Panggil & Ambil' : 'Ambil' ?></button>
                    <?php } ?>
                    <?php if ($penjualan[0]['STATUS'] == 'ambil') { ?>
                        <button type="button" id="btnbatalambil" class="btn btn-xs btn-success"><i class="fa fa-times"></i> Batal Ambil</button>
                    <?php } ?>
                    <?php if ($penjualan[0]['STATUS'] == 'proses') { ?>
                        <button type="submit" id="btnfinal" class="btn btn-xs btn-primary" <?= (!empty($status) && $status == 0) ? 'disabled' : '' ?>> <i class="fa fa-check"></i> Selesai Obat </button>
                    <?php } ?>
                </div>
                <table class="table table-bordered mt-3">
                    <tr>
                        <td witdh="25%">Penerima</td>
                        <td witdh="25%">Penyiapan</td>
                        <td witdh="25%">Verifikator</td>
                        <td witdh="25%">Penyerahan</td>
                    </tr>
                    <tr>
                        <td><?= $this->helper->select_keyval('selpenerima', $penjualan[0]['IDPENERIMA'], $this->simrs->get_apoteker(), 'select2', 'Penerima', (($penjualan[0]['STATUS'] == 'final' || $penjualan[0]['STATUS'] == 'ambil') ? 'disabled' : '')) ?></td>
                        <td><?= $this->helper->select_keyval('selpenyiapan', $penjualan[0]['IDPENYIAPAN'], $this->simrs->get_apoteker(), 'select2', 'Penyiapan', (($penjualan[0]['STATUS'] == 'final' || $penjualan[0]['STATUS'] == 'ambil') ? 'disabled' : '')) ?></td>
                        <td><?= $this->helper->select_keyval('selverifikator', $penjualan[0]['IDVERIFIKATOR'], $this->simrs->get_apoteker(), 'select2', 'Verifikator', (($penjualan[0]['STATUS'] == 'final' || $penjualan[0]['STATUS'] == 'ambil') ? 'disabled' : '')) ?></td>
                        <td><?= $this->helper->select_keyval('selpenyerahan', $penjualan[0]['IDPENYERAHAN'], $this->simrs->get_apoteker(), 'select2', 'Penyerahan', (($penjualan[0]['STATUS'] == 'final' || $penjualan[0]['STATUS'] == 'ambil') ? 'disabled' : '')) ?></td>
                    </tr>
                </table>
                <?php if (!empty($status) && $status == 0) {
                    echo '<div class="bg-red p-2 mt-3 mb-3">
                        ' . $message . '<br>Cek lagi stok obat pada resep!
                    </div>';
                } ?>
                <div class="text-right mt-3">
                    <button type="button" id="btnlabel" class="btn btn-xs btn-success"><i class="fa fa-print"></i> Label Obat</button>
                    <a href="<?= base_url('farmasilogistik/penjualan_print?khash=' . $penjualan[0]['KHASH']) ?>" class="btn btn-secondary btn-xs"><i class="fa fa-print"></i> Nota Penjualan <?= $penjualan[0]['TOTAL_RETUR'] == '0' ? '' : 'Awal' ?></a>
                    <?php if ($penjualan[0]['TOTAL_RETUR'] != '0') { ?>
                        <a href="<?= base_url('farmasilogistik/penjualan_print?khash=' . $penjualan[0]['KHASH']) ?>&all=0" class="btn btn-secondary btn-xs"><i class="fa fa-print"></i> Nota Penjualan Bayar</a>
                        <a href="<?= base_url('farmasilogistik/returobat_print?khash=' . $penjualan[0]['KHASH']) ?>" class="btn btn-secondary btn-xs"><i class="fa fa-print"></i> Nota Retur</a>
                    <?php } ?>
                    <a href="<?= base_url('cetak/print_resep_obat?idp=' . $penjualan[0]['IDXPASIEN'] . '&idx=' . $penjualan[0]['IDXDAFTAR'] . '&khash=' . $penjualan[0]['KHASH'] . '&print=ok') ?>" class="btn btn-secondary btn-xs"><i class="fa fa-print"></i> E-resep</a>
                    <a href="<?= base_url('cetak/print_resep_obat_80?idp=' . $penjualan[0]['IDXPASIEN'] . '&idx=' . $penjualan[0]['IDXDAFTAR'] . '&khash=' . $penjualan[0]['KHASH'] . '&print=ok'); ?>" class="btn btn-secondary btn-xs"><i class="fa fa-print"></i> E-resep 80x80</a>
                </div>
                <table class="table table-bordered mt-3">
                    <tr>
                        <td colspan="<?= $penjualan[0]['JKN'] == 0 ? '12' : '18' ?>">Data Obat</td>
                    </tr>
                    <tr>
                        <th width="4%"><input class="center" type="checkbox" id="cboxprint" name="cboxprint" value="1"></th>
                        <th>Nama Obat</th>
                        <th>No Batch</th>
                        <th>Expired</th>
                        <th>BUD</th>
                        <?= $penjualan[0]['TOTAL_RETUR'] == '0' ? '<th>Jumlah</th>' : '<th>Jumlah Awal</th>' ?>
                        <?= $penjualan[0]['TOTAL_RETUR'] == '0' ? '' : '<th>Jumlah Retur</th> <th>Jumlah Bayar</th>' ?>
                        <th>Harga</th>
                        <?= $penjualan[0]['JKN'] == 0 ? '' : '<th>Signa</th> <th>Kronis</th> <th>Jumlah Inacbg</th> <th>Jumlah Apol</th>' ?>
                        <th>Jumlah Bmhp</th>
                        <th>Jumlah Alkes</th>
                        <?= $penjualan[0]['JKN'] == 0 ? '' : '<th>Subtotal Inacbg</th> <th>Subtotal Apol</th>' ?>
                        <th>Subtotal Bmhp</th>
                        <th>Subtotal Alkes</th>
                        <?= $penjualan[0]['TOTAL_RETUR'] == '0' ? '' : '<th>Subtotal Awal</th> <th>Subtotal Retur</th>' ?>
                        <th>Sub Total</th>
                    </tr>
                    <tbody>
                        <?php
                        $total = 0;
                        $totalInacbg = 0;
                        $totalApol = 0;
                        $totalBmhp = 0;
                        $totalAlkes = 0;
                        $totalHutang = 0;
                        $index = 0;
                        $racikke = 1;
                        $jRacik = 0;
                        foreach ($list_obat as $row) {
                            $total += $row['TOTAL'];
                            $totalInacbg += $row['TOTAL_INACBG'];
                            $totalApol += $row['TOTAL_APOL'];
                            $totalBmhp += $row['TOTAL_BMHP'];
                            $totalAlkes += $row['TOTAL_ALKES'];
                            $totalHutang += $row['TOTAL_HUTANG'];
                            $mulaiRacik = false;
                            $peruntukan = explode('#', $row['PERUNTUKAN']);
                            $bpjsKronis = in_array('5', $peruntukan) ? 1 : 0;
                            if ($row['RACIKKE'] != '0' && $row['RACIKKE'] == $racikke) {
                                $mulaiRacik = true;
                                if ($racikke > 1) {
                                    echo '<input type="hidden" id="jml_racik' . ($racikke - 1) . ' value="' . $jRacik . '"';
                                }
                                $racikke++;
                                $jRacik = 0;
                            }
                            $jRetur = '<td>' . $this->helper->formatAngka($row['JUMLAH_RETUR'], 3) . '</td>';
                            $jBayar = '<td>' . $this->helper->formatAngka($row['JUMLAH'], 3) . '</td>';
                            $signa = !$mulaiRacik ? '<td>' . $row['SIGNA'] . '</td>' : '<td></td>';
                            $checked = $row['KRONIS'] == '1' ? 'checked' : '';
                            $kronis = $row['ISRACIK'] != '1' ? (in_array($row['IDKATEGORI_BARANG'], ['2', '3']) ? '<td></td>' : '<td> <input class="center" type="checkbox" id="cboxkronis' . $index . '" name="cboxkronis[' . $index . ']" data-racik="' . ($racikke - 1) . '" data-index="' . $index . '" value="1" ' . $checked . ' ' . ((($penjualan[0]['STATUS'] == 'final' || $penjualan[0]['STATUS'] == 'ambil') || $penjualan[0]['STATUS'] == 'ambil') ? 'disabled' : '') . '></td>') : '<td></td>';
                            $jInacbg = '<td class="jInacbg' . ($racikke - 1) . $index . '">' . $this->helper->formatAngka($row['JUMLAH_INACBG'], 3) . '</td> <input type="hidden" name="jml_inacbg[]" id="jml_inacbg' . ($racikke - 1) . $index . '" value="' . $row['JUMLAH_INACBG'] . '">';
                            $jApol = '<td class="jApol' . ($racikke - 1) . $index . '">' . $this->helper->formatAngka($row['JUMLAH_APOL'], 3) . '</td> <input type="hidden" name="jml_apol[]" id="jml_apol' . ($racikke - 1) . $index . '" value="' . $row['JUMLAH_APOL'] . '">';
                            $stInacbg = '<td class="stInacbg' . ($racikke - 1) . $index . '">' . $this->helper->formatAngka($row['TOTAL_INACBG']) . '</td> <input type="hidden" name="st_inacbg[]" id="st_inacbg' . ($racikke - 1) . $index . '" value="' . ($row['JUMLAH_INACBG'] * $row['HARGA']) . '">';
                            $stApol = '<td class="stApol' . ($racikke - 1) . $index . '">' . $this->helper->formatAngka($row['TOTAL_APOL']) . '</td> <input type="hidden" name="st_apol[]" id="st_apol' . ($racikke - 1) . $index . '" value="' . ($row['JUMLAH_APOL'] * $row['HARGA']) . '">';
                            $stAwal = '<td>' . $this->helper->formatAngka($row['TOTAL_AWAL']) . '</td>';
                            $stRetur = '<td>' . $this->helper->formatAngka($row['TOTAL_RETUR']) . '</td>';
                            if ($mulaiRacik) {
                                $signaRacik = '<td>' . $row['SIGNA_RACIK'] . '</td>';
                                $checkedRacik = $row['KRONIS'] == 1 ? 'checked' : '';
                                $kronisRacik = '<td><input class="center" type="checkbox" id="cboxkronis' . $index . '" name="cboxkronis[' . $index . ']" data-racik="' . ($racikke - 1) . '" data-index="' . $index . '" value="1" ' . $checkedRacik . ' ' . (($penjualan[0]['STATUS'] == 'final' || $penjualan[0]['STATUS'] == 'ambil') ? 'disabled' : '') . '></td>'; ?>
                                <tr>
                                    <td></td>
                                    <td colspan="4">RACIKAN (<?= $row['BENTUK_RACIK'] ?>)</td>
                                    <td><?= $row['JUMLAH_RACIK'] ?></td>
                                    <td></td>
                                    <?= $penjualan[0]['JKN'] == 0 ? '' : $signaRacik . $kronisRacik ?>
                                    <td colspan="<?= $penjualan[0]['JKN'] == 0 ? '1' : '5' ?>"></td>
                                </tr>
                            <?php }
                            $jRacik = $row['ISRACIK'] == '1' ? $jRacik + 1 : $jRacik; ?>
                            <tr>
                                <td><?= $row['ISRACIK'] == '0' ? '<input class="center chk-obat" type="checkbox" value="' . $row['ID'] . '">' : '' ?></td>
                                <td>
                                    <?= $row['ISRACIK'] != '0' ? '&nbsp;&nbsp;&nbsp;&nbsp;' : '' ?>
                                    <?= $row['NAMA_OBAT'] ?>
                                </td>
                                <td><?= implode(', ', $batch[$index]) ?></td>
                                <td><?= implode(', ', $expired[$index]) ?></td>
                                <td><?= $row['ISRACIK'] == '0' ? $this->helper->text_date('bud', 'bud' . $index, '', '10', 'bud-input', 'BUD', 'data-id="' . $row['ID'] . '"') : '' ?></td>
                                <td><?= $this->helper->formatAngka($row['JUMLAH_AWAL'], 3) ?></td>
                                <?= $penjualan[0]['TOTAL_RETUR'] == '0' ? '' : $jRetur . $jBayar ?>
                                <td><?= $this->helper->formatAngka($row['HARGA']); ?></td>
                                <?= $penjualan[0]['JKN'] == 0 ? '' : $signa . $kronis . $jInacbg . $jApol ?>
                                <td><?= $this->helper->formatAngka($row['JUMLAH_BMHP'], 3); ?></td>
                                <td><?= $this->helper->formatAngka($row['JUMLAH_ALKES'], 3); ?></td>
                                <?= $penjualan[0]['JKN'] == 0 ? '' : $stInacbg . $stApol ?>
                                <td><?= $this->helper->formatAngka($row['TOTAL_BMHP']); ?></td>
                                <td><?= $this->helper->formatAngka($row['TOTAL_ALKES']); ?></td>
                                <?= $penjualan[0]['TOTAL_RETUR'] == '0' ? '' : $stAwal . $stRetur ?>
                                <td><?= $this->helper->formatAngka($row['TOTAL']); ?></td>
                                <input type="hidden" name="detail_id[<?= $index ?>]" value="<?= $row['ID'] ?>">
                                <input type="hidden" name="obat_id[<?= $index ?>]" value="<?= $row['KODE_BATCH'] ?>">
                                <input type="hidden" id="bpjsKronis<?= $index ?>" value="<?= $bpjsKronis ?>">
                                <input type="hidden" name="obat_jumlah[<?= $index ?>]" id="jml_obat<?= $index ?>" value="<?= $row['JUMLAH_BATCH'] ?>">
                                <input type="hidden" name="jml[<?= $index ?>]" id="jml<?= $index ?>" value="<?= $row['JUMLAH'] ?>">
                                <input type="hidden" id="harga_obat<?= $index ?>" value="<?= $row['HARGA'] ?>">
                                <input type="hidden" name="expired[<?= $index ?>]" value="<?= $row['EXPIRED_DATE'] ?>">
                                <input type="hidden" name="status_mutasi[<?= $index ?>]" value="<?= $row['STATUS_MUTASI'] ?>">
                                <input type="hidden" name="nilai_kronis[<?= $index ?>]" id="nilai_kronis<?= $index ?>" value="<?= $row['KRONIS'] ?>">
                            </tr>
                        <?php
                            $index++;
                        }
                        $tInacbg = '<td><strong class="tInacbg">' . $this->helper->formatAngka($totalInacbg) . '</strong></td>';
                        $tApol = '<td><strong class="tApol">' . $this->helper->formatAngka($totalApol) . '</strong></td>';
                        $tAwal = '<td><strong>' . $this->helper->formatAngka($penjualan[0]['TOTAL_AWAL']) . '</strong></td>';
                        $tRetur = '<td><strong>' . $this->helper->formatAngka($penjualan[0]['TOTAL_RETUR']) . '</strong></td>'; ?>
                        <input type="hidden" id="jml_racik<?= ($racikke - 1) ?>" value="<?= $jRacik ?>">
                    </tbody>
                    <tfoot>
                        <tr>
                            <td colspan="<?= $penjualan[0]['JKN'] == 0 ? ($penjualan[0]['TOTAL_RETUR'] == '0' ? '9' : '11') : ($penjualan[0]['TOTAL_RETUR'] == '0' ? '13' : '15') ?>"><strong>Total</strong></td>
                            <?= hidden_('total', $total) ?>
                            <?= hidden_('total_inacbg', $totalInacbg) ?>
                            <?= hidden_('total_apol', $totalApol) ?>
                            <?= hidden_('total_bmhp', $totalBmhp) ?>
                            <?= hidden_('total_alkes', $totalAlkes) ?>
                            <?= hidden_('total_hutang', $totalHutang) ?>
                            <?= $penjualan[0]['JKN'] == 0 ? '' : $tInacbg . $tApol ?>
                            <td><strong><?= $this->helper->formatAngka($totalBmhp) ?></strong></td>
                            <td><strong><?= $this->helper->formatAngka($totalAlkes) ?></strong></td>
                            <?= $penjualan[0]['TOTAL_RETUR'] == '0' ? '' : $tAwal . $tRetur ?>
                            <td><strong><?= $this->helper->formatAngka($total) ?></strong></td>
                        </tr>
                    </tfoot>
                </table>
                <?php
                $ppnRate = (float) ($penjualan[0]['PPN'] ?? 0);
                $ppnNominal = round($total * $ppnRate / 100, 2);
                ?>
                <?php if ($ppnRate > 0) : ?>
                    <div class="row justify-content-end">
                        <div class="col-md-4">
                            <table class="table table-sm table-bordered">
                                <tr>
                                    <td>Subtotal</td>
                                    <td class="text-right"><?= $this->helper->formatAngka($total) ?></td>
                                </tr>
                                <tr>
                                    <td>PPN <?= rtrim(rtrim(number_format($ppnRate, 2, ',', '.'), '0'), ',') ?>%</td>
                                    <td class="text-right"><?= $this->helper->formatAngka($ppnNominal) ?></td>
                                </tr>
                                <tr>
                                    <td><strong>Total Tagihan</strong></td>
                                    <td class="text-right"><strong><?= $this->helper->formatAngka($total + $ppnNominal) ?></strong></td>
                                </tr>
                            </table>
                        </div>
                    </div>
                <?php endif; ?>
            </form>
        </div>
    </div>
</section>
<?= $this->endSection() ?>
<?= $this->section('add_script') ?>
<script src="<?= JS_URL ?>helper.farmasi.js"></script>
<script type="text/javascript">
    $(document).ready(function() {
        const reloadListPenjualan = function() {
            if (window.opener && window.opener.otable) window.opener.otable.ajax.reload(null, false);
        };
        initValidateForm({
            formSelector: '#formverifpenjualan',
            submitUrl: "<?= base_url('farmasilogistik/update_penjualan_farmasi') ?>",
            btnSelector: 'button#btnfinal',
            redirectAction: 'reload',
            onSuccess: reloadListPenjualan,
            confirmType: 'native',
            confirmMessage: 'Apakah anda yakin menyelesaikan obat ini?',
            arrayFields: [
                'detail_id', 'obat_id', 'obat_jumlah', 'expired', 'status_mutasi',
                'nilai_kronis', 'jml_inacbg', 'jml_apol', 'st_inacbg', 'st_apol'
            ],
            jsonFieldName: 'detail_items',
            extraData: {
                status: 'final'
            }
        });
        initConfirmAction({
            btnSelector: '#btnbtlfinal',
            formSelector: '#formverifpenjualan',
            submitUrl: "<?= base_url('farmasilogistik/update_penjualan_farmasi') ?>",
            confirmMessage: 'Apakah anda yakin membatalkan penyelesaian obat ini?',
            arrayFields: ['obat_id', 'obat_jumlah', 'expired', 'status_mutasi'],
            extraData: {
                status: 'btlfinal'
            },
            redirectAction: 'reload',
            onSuccess: reloadListPenjualan
        });
        initConfirmAction({
            btnSelector: '#btnpending',
            submitUrl: "<?= base_url('farmasilogistik/pendingpenjualan') ?>",
            confirmMessage: 'Apakah anda yakin ingin mem-pending penjualan ini?',
            data: new URLSearchParams({
                khash: '<?= esc($penjualan[0]['KHASH'], 'js') ?>',
                rawat: '<?= enc_dec(1, 'rajal') ?>'
            }),
            redirectAction: 'reload',
            onSuccess: reloadListPenjualan
        });
        initConfirmAction({
            btnSelector: '#btnambil',
            submitUrl: "<?= base_url('farmasilogistik/ambilobat') ?>",
            confirmMessage: '<?= $panggil_antrian ? 'Apakah anda yakin ingin memanggil antrian dan mengambil obat ini?' : 'Apakah anda yakin ingin mengambil obat ini?' ?>',
            data: new URLSearchParams({
                id: '<?= enc_dec(1, $penjualan[0]['ID']) ?>',
                ambil: '<?= enc_dec(1, 1) ?>',
                rawat: '<?= enc_dec(1, 'rajal') ?>',
                panggil: '<?= enc_dec(1, $panggil_antrian) ?>'
            }),
            redirectAction: 'reload',
            onSuccess: reloadListPenjualan
        });
        initConfirmAction({
            btnSelector: '#btnbatalambil',
            submitUrl: "<?= base_url('farmasilogistik/ambilobat') ?>",
            confirmMessage: 'Apakah anda yakin ingin membatalkan pengambilan obat ini?',
            data: new URLSearchParams({
                id: '<?= enc_dec(1, $penjualan[0]['ID']) ?>',
                ambil: '<?= enc_dec(1, 0) ?>',
                rawat: '<?= enc_dec(1, 'rajal') ?>'
            }),
            redirectAction: 'reload',
            onSuccess: reloadListPenjualan
        });
        $('.bud-input').datepicker({
            changeMonth: true,
            changeYear: true,
            dateFormat: 'yy-mm-dd',
            yearRange: "-100:+1",
        });

        $(document).on('change', '[id^="cboxkronis"]', function() {
            const racik = $(this).data('racik');
            const index = $(this).data('index');
            let jml = $('#jml' + index).val();
            let harga = $('#harga_obat' + index).val();
            let bpjsKronis = $('#bpjsKronis' + index).val();
            const checked = $(this).is(':checked');
            if (checked) {
                if (racik == 0) {
                    const jInacbg = bpjsKronis == 1 ? 1 : Math.floor((jml / 30) * 7);
                    const jApol = bpjsKronis == 1 ? jml - 1 : Math.ceil((jml / 30) * 23);
                    hitung(racik, index, jInacbg, jApol, harga, checked);
                } else {
                    const indexMax = index + parseInt($('#jml_racik' + racik).val());
                    for (let i = index; i < indexMax; i++) {
                        jml = $('#jml' + i).val();
                        harga = $('#harga_obat' + i).val();
                        const jInacbg = bpjsKronis == 1 ? 1 : Math.floor((jml / 30) * 7);
                        const jApol = bpjsKronis == 1 ? jml - 1 : Math.ceil((jml / 30) * 23);
                        hitung(racik, i, jInacbg, jApol, harga, checked);
                    }
                }
            } else {
                if (racik == 0) {
                    hitung(racik, index, jml, 0, harga, checked);
                } else {
                    const indexMax = index + parseInt($('#jml_racik' + racik).val());
                    for (let i = index; i < indexMax; i++) {
                        jml = $('#jml' + i).val();
                        harga = $('#harga_obat' + i).val();
                        hitung(racik, i, jml, 0, harga, checked);
                    }
                }
            }
        });
        $('#btnclose').on('click', function() {
            window.close();
        });
        $('#cboxprint').on('change', function() {
            $('.chk-obat').prop('checked', this.checked);
        });
        $(document).on('change', '.chk-obat', function() {
            const total = $('.chk-obat').length;
            const checked = $('.chk-obat:checked').length;
            $('#cboxprint').prop('checked', total === checked);
        });
        $('#btnlabel').on('click', async function() {
            let params = [];
            $('.chk-obat:checked').each(function() {
                const id = $(this).val();
                const bud = $('.bud-input[data-id="' + id + '"]').val() ?? '';
                params.push(id + '|' + bud);
            });
            if (params.length === 0) {
                toastr.error('Pilih obat terlebih dahulu!');
                return;
            }
            const dataString = params.join(',');
            const idx = $('#id_daftar').val();
            const idp = $('#id_pasien').val();
            const norawat = $('#norawat').val();
            window.location.href = "<?= base_url() ?>farmasilogistik/print_labelobat?data=" + dataString + "&idx=" + idx + "&idp=" + idp + "&norawat=" + norawat;
        });
    });

    function loading_start() {
        document.getElementById("overlay").style.display = "flex";
    }

    function loading_stop() {
        document.getElementById("overlay").style.display = "none";
    }

    function hitung(racik, index, jInacbg, jApol, harga, checked) {
        $('.jInacbg' + racik + index).html(formatAngka(jInacbg, 3));
        $('.jApol' + racik + index).html(formatAngka(jApol, 3));
        $('#jml_inacbg' + racik + index).val(jInacbg);
        $('#jml_apol' + racik + index).val(jApol);
        const stInacbg = jInacbg * harga;
        const stApol = jApol * harga;
        $('.stInacbg' + racik + index).html(formatAngka(stInacbg));
        $('.stApol' + racik + index).html(formatAngka(stApol));
        $('#st_inacbg' + racik + index).val(stInacbg);
        $('#st_apol' + racik + index).val(stApol);
        const tInacbg = sumInputs('input[name^="st_inacbg"]', false);
        const tApol = sumInputs('input[name^="st_apol"]', false);
        $('.tInacbg').html(formatAngka(tInacbg));
        $('.tApol').html(formatAngka(tApol));
        $('#total_inacbg').val(tInacbg);
        $('#total_apol').val(tApol);
        if (checked) {
            $('#nilai_kronis' + index).val(1);
        } else {
            $('#nilai_kronis' + index).val(0);
        }
    }
</script>
<script>

</script>
<?= $this->endSection() ?>