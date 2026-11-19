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
            <h3 class="card-title"><i class="fa fa-info-circle"></i> Detail Penjualan BMHP &amp; Alkes Ranap</h3>
            <div class="card-tools">
                <?= btn_custom_small('btnclose', 'Tutup', 'btn-primary', '<i class="fa fa-times"></i> Tutup') ?>
            </div>
        </div>
        <div class="card-body">
            <div class="row mb-3">
                <div class="col-md-6">
                    <table class="table table-sm table-borderless">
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
                            <td>RUANG / NOTT</td>
                            <td>:</td>
                            <td><?= $penjualan[0]['NAMA_RUANG'] ?> / <?= $penjualan[0]['NOTTRUANG'] ?></td>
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
                <?= hidden_('allalkes', $allalkes) ?>
                <div class="text-right mt-3">
                    <?php if ($penjualan[0]['STATUS'] == 'final' && $allalkes == '0') { ?>
                        <button type="button" id="btnbtlfinal" class="btn btn-xs btn-danger"> <i class="fa fa-times"></i> Batal Selesai </button>
                    <?php } elseif ($penjualan[0]['STATUS'] == 'proses' && $allalkes == '0') { ?>
                        <button type="button" id="btnfinal" class="btn btn-xs btn-primary" <?= (!empty($status) && $status == 0) ? 'disabled' : '' ?>> <i class="fa fa-check"></i> Selesai Obat </button>
                    <?php } ?>
                </div>
                <?php if (!empty($status) && $status == 0) {
                    echo '<div class="bg-red p-2 mt-3 mb-3">
                        ' . $message . '<br>Cek lagi stok obat pada resep!
                    </div>';
                } ?>
                <div class="text-right mt-3">
                    <button id="btnlabel" class="btn btn-xs btn-success"><i class="fa fa-print"></i> Label Obat</button>
                    <a href="<?= base_url('farmasilogistik/penjualan_print?khash=' . $penjualan[0]['KHASH']) ?>" class="btn btn-secondary btn-xs"><i class="fa fa-print"></i> Nota Penjualan <?= $penjualan[0]['TOTAL_RETUR'] == '0' ? '' : 'Awal' ?></a>
                    <?php if ($penjualan[0]['TOTAL_RETUR'] != '0') { ?>
                        <a href="<?= base_url('farmasilogistik/penjualan_print?khash=' . $penjualan[0]['KHASH']) ?>&all=0" class="btn btn-secondary btn-xs"><i class="fa fa-print"></i> Nota Penjualan Bayar</a>
                        <a href="<?= base_url('farmasilogistik/returobat_print?khash=' . $penjualan[0]['KHASH']) ?>" class="btn btn-secondary btn-xs"><i class="fa fa-print"></i> Nota Retur</a>
                    <?php } ?>
                </div>
                <table class="table table-bordered mt-3">
                    <tr>
                        <td colspan="10">Data Obat</td>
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
                        <?= $penjualan[0]['TOTAL_RETUR'] == '0' ? '' : '<th>Sub Total Awal</th> <th>Sub Total Retur</th>' ?>
                        <th>Sub Total</th>
                    </tr>
                    <tbody>
                        <?php
                        $total = 0;
                        $totalbmhp = 0;
                        $totalalkes = 0;
                        $index = 0;
                        foreach ($list_obat as $row) {
                            $total += $row['TOTAL'];
                            if ($row['IDKATEGORI_BARANG'] === '3') $totalbmhp += $row['TOTAL'];
                            else $totalalkes += $row['TOTAL'];
                            $jRetur = '<td>' . $this->helper->formatAngka($row['JUMLAH_RETUR'], 3) . '</td>';
                            $jBayar = '<td>' . $this->helper->formatAngka($row['JUMLAH'], 3) . '</td>';
                            $stAwal = '<td>' . $this->helper->formatAngka($row['TOTAL_AWAL']) . '</td>';
                            $stRetur = '<td>' . $this->helper->formatAngka($row['TOTAL_RETUR']) . '</td>'; ?>
                            <tr>
                                <td><input class="center chk-obat" type="checkbox" value="<?= $row['ID'] ?>"></td>
                                <td><?= $row['NAMA_OBAT'] ?></td>
                                <td><?= implode(', ', $batch[$index]) ?></td>
                                <td><?= implode(', ', $expired[$index]) ?></td>
                                <td><?= $this->helper->text_date('bud', 'bud' . $index, '', '10', 'bud-input', 'BUD', 'data-id="' . $row['ID'] . '"') ?></td>
                                <td><?= $this->helper->formatAngka($row['JUMLAH_AWAL'], 3) ?></td>
                                <?= $penjualan[0]['TOTAL_RETUR'] == '0' ? '' : $jRetur . $jBayar ?>
                                <td><?= $this->helper->formatAngka($row['HARGA']); ?></td>
                                <?= $penjualan[0]['TOTAL_RETUR'] == '0' ? '' : $stAwal . $stRetur ?>
                                <td><?= $this->helper->formatAngka($row['TOTAL']); ?></td>
                                <input type="hidden" name="detail_id[<?= $index ?>]" value="<?= $row['ID'] ?>">
                                <input type="hidden" name="obat_id[<?= $index ?>]" value="<?= $row['KODE_BATCH'] ?>">
                                <input type="hidden" name="obat_jumlah[<?= $index ?>]" id="jml_obat<?= $index ?>" value="<?= $row['JUMLAH_BATCH'] ?>">
                                <input type="hidden" id="harga_obat<?= $index ?>" value="<?= $row['HARGA'] ?>">
                                <input type="hidden" name="expired[<?= $index ?>]" value="<?= $row['EXPIRED_DATE'] ?>">
                                <input type="hidden" name="status_mutasi[<?= $index ?>]" value="<?= $row['STATUS_MUTASI'] ?>">
                            </tr>
                        <?php
                            $index++;
                        }
                        $tAwal = '<td><strong>' . $this->helper->formatAngka($penjualan[0]['TOTAL_AWAL']) . '</strong></td>';
                        $tRetur = '<td><strong>' . $this->helper->formatAngka($penjualan[0]['TOTAL_RETUR']) . '</strong></td>'; ?>
                    </tbody>
                    <tfoot>
                        <tr>
                            <td colspan="<?= $penjualan[0]['TOTAL_RETUR'] == '0' ? '7' : '9' ?>"><strong>Total</strong></td>
                            <?= hidden_('total', $total) ?>
                            <?= $penjualan[0]['TOTAL_RETUR'] == '0' ? '' : $tAwal . $tRetur ?>
                            <td><strong><?= $this->helper->formatAngka($total) ?></strong></td>
                        </tr>
                        <tr>
                            <td colspan="<?= $penjualan[0]['TOTAL_RETUR'] == '0' ? '7' : '9' ?>"><strong>Total Bmhp</strong></td>
                            <?= hidden_('total_bmhp', $totalbmhp) ?>
                            <td><strong><?= $this->helper->formatAngka($totalbmhp) ?></strong></td>
                        </tr>
                        <tr>
                            <td colspan="<?= $penjualan[0]['TOTAL_RETUR'] == '0' ? '7' : '9' ?>"><strong>Total Alkes</strong></td>
                            <?= hidden_('total_alkes', $totalalkes) ?>
                            <td><strong><?= $this->helper->formatAngka($totalalkes) ?></strong></td>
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
        initConfirmAction({
            btnSelector: '#btnfinal',
            formSelector: '#formverifpenjualan',
            submitUrl: "<?= base_url('farmasilogistik/update_penjualan_farmasi') ?>",
            confirmMessage: 'Apakah anda yakin menyelesaikan obat ini?',
            arrayFields: ['detail_id', 'obat_id', 'obat_jumlah', 'expired', 'status_mutasi'],
            jsonFieldName: 'detail_items',
            extraData: {
                status: 'final',
                isobat: '0'
            },
            redirectAction: 'none',
            onSuccess: function() {
                const allalkes = $('#allalkes').val();
                if (allalkes == '1') {
                    if (window.opener) window.opener.location.reload(true);
                    window.close();
                } else {
                    window.location.href = "<?= base_url('farmasilogistik/form_penjualanalkesranap') ?>?idx=" + $('#id_daftar').val() + "&idp=" + $('#id_pasien').val();
                }
            }
        });
        initConfirmAction({
            btnSelector: '#btnbtlfinal',
            formSelector: '#formverifpenjualan',
            submitUrl: "<?= base_url('farmasilogistik/update_penjualan_farmasi') ?>",
            confirmMessage: 'Apakah anda yakin membatalkan penyelesaian obat ini?',
            arrayFields: ['obat_id', 'obat_jumlah', 'expired', 'status_mutasi'],
            extraData: {
                status: 'btlfinal',
                isobat: '0'
            },
            redirectAction: 'none',
            onSuccess: function() {
                const allalkes = $('#allalkes').val();
                if (allalkes == '1') {
                    if (window.opener) window.opener.location.reload(true);
                    window.close();
                } else {
                    window.location.href = "<?= base_url('farmasilogistik/form_penjualanalkesranap') ?>?idx=" + $('#id_daftar').val() + "&idp=" + $('#id_pasien').val();
                }
            }
        });
        $('.bud-input').datepicker({
            changeMonth: true,
            changeYear: true,
            dateFormat: 'yy-mm-dd',
            yearRange: "-100:+1",
        });
        $('#btnclose').on('click', function() {
            const allalkes = $('#allalkes').val();
            if (allalkes == '1') {
                window.close();
            } else {
                window.location.href = "<?= base_url('farmasilogistik/form_penjualanalkesranap') ?>?idx=" + $('#id_daftar').val() + "&idp=" + $('#id_pasien').val();
            }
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
</script>
<?= $this->endSection() ?>