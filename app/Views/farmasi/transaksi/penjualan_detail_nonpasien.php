<?php

use App\Helpers\BpjsHelper;
use App\Libraries\Lfarmasi;

$this->simrs = new Lfarmasi();
$this->helper = new BpjsHelper();
?>
<?= $this->extend('tpl/main_popup') ?>
<?= $this->section('content') ?>
<link href="<?= CSS_URL ?>spinner-overlay.css" rel="stylesheet" type="text/css">
<section class="content">
    <div class="card card-outline card-info">
        <div id="overlay">
            <div class="w-100 d-flex justify-content-center align-items-center">
                <div class="spinner"></div>
            </div>
        </div>
        <div class="card-header">
            <h3 class="card-title"><i class="fa fa-info-circle"></i> Detail Penjualan Nonpasien</h3>
            <div class="card-tools">
                <?= btn_custom_small('btnclose', 'Tutup', 'btn-primary', '<i class="fa fa-times"></i> Tutup') ?>
            </div>
        </div>
        <div class="card-body">
            <div class="row mb-3">
                <div class="col-md-6">
                    <table class="table table-sm table-borderless">
                        <tr>
                            <td>NAMA PASIEN</td>
                            <td>:</td>
                            <td><?= $billing['NAMA_PASIEN'] ?></td>
                        </tr>
                    </table>
                </div>
                <div class="col-md-6">
                    <table class="table table-sm table-borderless">
                        <tr>
                            <td>ALAMAT PASIEN</td>
                            <td>:</td>
                            <td><?= $billing['ALAMAT'] ?></td>
                        </tr>
                        <tr>
                            <td><strong>Status</strong></td>
                            <td>:</td>
                            <td><span class="badge badge-<?= $billing['STATUS'] === 'proses' ? 'warning' : 'success' ?>"><?= esc(strtoupper($billing['STATUS'])) ?></span></td>
                        </tr>
                    </table>
                </div>
            </div>
            <form role="form" name="formverifpenjualan" id="formverifpenjualan" method="post">
                <?= hidden_('khash', $billing['KHASH']) ?>
                <?= hidden_('depo', $billing['IDDEPO']) ?>
                <?= hidden_('kode', $billing['NOTRX_PENJUALAN']) ?>
                <?php if ($farmasi == true) { ?>
                    <?php if ($billing['STATUS'] == 'final') { ?>
                        <div class="text-right mt-3">
                            <button type="button" id="btnbtlfinal" class="btn btn-xs btn-danger"> <i class="fa fa-times"></i> Batal Selesai </button>
                        </div>
                    <?php } ?>
                    <?php if ($billing['STATUS'] == 'proses') { ?>
                        <div class="text-right mt-3">
                            <button type="button" id="btnfinal" class="btn btn-xs btn-primary" <?= (!empty($status) && $status == 0) ? 'disabled' : '' ?>> <i class="fa fa-check"></i> Selesai Obat </button>
                        </div>
                    <?php } ?>
                <?php } ?>
                <?php if (!empty($status) && $status == 0) {
                    echo '<div class="bg-red p-2 mt-3 mb-3">
                        ' . $message . '<br>Cek lagi stok obat pada resep!
                    </div>';
                } ?>
                <table class="table table-bordered mt-3">
                    <tr>
                        <td colspan="9">Data Obat</td>
                    </tr>
                    <tr>
                        <th>Nama Obat</th>
                        <th>No Batch</th>
                        <th>Expired</th>
                        <th>Jumlah</th>
                        <th>Harga</th>
                        <th>Gross</th>
                        <th>Diskon(%)</th>
                        <th>Diskon(Rp)</th>
                        <th>Sub Total</th>
                    </tr>
                    <tbody>
                        <?php
                        $index = 0;
                        $racikke = 1;
                        $totalAll = 0;
                        $diskonAll = 0;
                        foreach ($list_obat as $row) {
                            $subtotal = $row['HARGA'] * $row['JUMLAH'];
                            $diskon = $row['TOTAL_DISKON'] ?? ($subtotal * ($row['DISKON'] ?? 0) / 100);
                            $totalAll += $row['TOTAL'] ?? $subtotal - $diskon;
                            $diskonAll += $diskon;
                            $mulaiRacik = false;
                            if ($row['RACIKKE'] != '0' && $row['RACIKKE'] == $racikke) {
                                $mulaiRacik = true;
                                $racikke++;
                            }
                            if ($mulaiRacik) { ?>
                                <tr>
                                    <td colspan="3">RACIKAN (<?= $row['BENTUK_RACIK'] ?>)</td>
                                    <td><?= $row['JUMLAH_RACIK'] ?></td>
                                    <td>0</td>
                                    <td>0</td>
                                </tr>
                            <?php } ?>
                            <tr>
                                <td>
                                    <?php if ($row['ISRACIK'] != '0') echo '&nbsp;&nbsp;&nbsp;&nbsp;' ?>
                                    <?= $row['NAMA_OBAT'] ?>
                                </td>
                                <td><?= implode(', ', $batch[$index]) ?></td>
                                <td><?= implode(', ', $expired[$index]) ?></td>
                                <td><?= $this->helper->formatStok($row['JUMLAH']) ?></td>
                                <td><?= $this->helper->formatRupiah($row['HARGA']); ?></td>
                                <td><?= $this->helper->formatRupiah($subtotal); ?></td>
                                <td><?= $this->helper->formatRupiah($row['DISKON']); ?></td>
                                <td><?= $this->helper->formatRupiah($diskon); ?></td>
                                <td><?= $this->helper->formatRupiah($row['TOTAL']); ?></td>
                                <input type="hidden" name="obat_id[<?= $index ?>]" value="<?= $row['KODE_BATCH'] ?>">
                                <input type="hidden" name="obat_jumlah[<?= $index ?>]" value="<?= $row['JUMLAH_BATCH'] ?>">
                                <input type="hidden" name="expired[<?= $index ?>]" value="<?= $row['EXPIRED_DATE'] ?>">
                                <input type="hidden" name="status_mutasi[<?= $index ?>]" value="<?= $row['STATUS_MUTASI'] ?>">
                            </tr>
                        <?php $index++;
                        } ?>
                    </tbody>
                    <tfoot>
                        <tr>
                            <td colspan="7">Total</td>
                            <?= hidden_('total', $totalAll) ?>
                            <td><strong><?= $this->helper->formatRupiah($diskonAll) ?></strong></td>
                            <td><strong><?= $this->helper->formatRupiah($totalAll) ?></strong></td>
                        </tr>
                    </tfoot>
                </table>
                <?php
                $ppnRate = (float) ($billing['PPN'] ?? 0);
                $ppnNominal = round($totalAll * $ppnRate / 100, 2);
                ?>
                <?php if ($ppnRate > 0) : ?>
                    <div class="row justify-content-end">
                        <div class="col-md-4">
                            <table class="table table-sm table-bordered">
                                <tr>
                                    <td>Subtotal</td>
                                    <td class="text-right"><?= $this->helper->formatAngka($totalAll) ?></td>
                                </tr>
                                <tr>
                                    <td>PPN <?= rtrim(rtrim(number_format($ppnRate, 2, ',', '.'), '0'), ',') ?>%</td>
                                    <td class="text-right"><?= $this->helper->formatAngka($ppnNominal) ?></td>
                                </tr>
                                <tr>
                                    <td><strong>Total Tagihan</strong></td>
                                    <td class="text-right"><strong><?= $this->helper->formatAngka($totalAll + $ppnNominal) ?></strong></td>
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
            extraData: {
                status: 'final'
            },
            redirectAction: 'popup'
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