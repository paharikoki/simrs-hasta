<?php

use App\Helpers\BpjsHelper;

$helper = new BpjsHelper();
?>
<?= $this->extend('tpl/main_popup') ?>
<?= $this->section('content') ?>
<link href="<?= CSS_URL ?>spinner-overlay.css" rel="stylesheet" type="text/css">
<section class="content">
    <div id="overlay">
        <div class="w-100 d-flex justify-content-center align-items-center">
            <div class="spinner"></div>
        </div>
    </div>
    <div class="card card-outline card-info">
        <div class="card-header">
            <h3 class="card-title"><i class="fa fa-info-circle"></i> Detail Penerimaan Barang</h3>
            <div class="card-tools">
                <?= btn_custom_small('btnclose', 'Tutup', 'btn-primary', '<i class="fa fa-times"></i>') ?>
            </div>
        </div>
        <div class="card-body">
            <div class="row mb-3">
                <div class="col-md-6">
                    <table class="table table-sm table-borderless mb-0">
                        <tr>
                            <td>Kode Penerimaan</td>
                            <td>&nbsp; : &nbsp;</td>
                            <td><?= esc($penerimaan['KODE']) ?></td>
                        </tr>
                        <tr>
                            <td>Kode Pesanan</td>
                            <td>&nbsp; : &nbsp;</td>
                            <td><?= esc($penerimaan['PESANAN']) ?></td>
                        </tr>
                        <tr>
                            <td>Nomor Faktur</td>
                            <td>&nbsp; : &nbsp;</td>
                            <td><?= esc($penerimaan['NO_FAKTUR']) ?></td>
                        </tr>
                        <tr>
                            <td>Supplier</td>
                            <td>&nbsp; : &nbsp;</td>
                            <td><?= esc($penerimaan['SUPPLIER']) ?></td>
                        </tr>
                    </table>
                </div>
                <div class="col-md-6">
                    <table class="table table-sm table-borderless mb-0">
                        <tr>
                            <td>Gudang</td>
                            <td>&nbsp; : &nbsp;</td>
                            <td><?= esc($penerimaan['GUDANG']) ?></td>
                        </tr>
                        <tr>
                            <td>Tanggal Penerimaan</td>
                            <td>&nbsp; : &nbsp;</td>
                            <td><?= dateformatindo($penerimaan['TGL_TERIMA'], 71) ?></td>
                        </tr>
                        <tr>
                            <td>Tanggal Faktur</td>
                            <td>&nbsp; : &nbsp;</td>
                            <td><?= dateformatindo($penerimaan['TGL_FAKTUR'], 71) ?></td>
                        </tr>
                        <tr>
                            <td>Tanggal Jatuh Tempo</td>
                            <td>&nbsp; : &nbsp;</td>
                            <td><?= dateformatindo($penerimaan['TGL_JATUH_TEMPO'], 71) ?></td>
                        </tr>
                        <tr>
                            <td>Catatan</td>
                            <td>&nbsp; : &nbsp;</td>
                            <td><?= esc($penerimaan['CATATAN']) ?></td>
                        </tr>
                    </table>
                </div>
            </div>
            <div class="text-right mt-3">
                <?php if ($penerimaan['STATUS'] != 'received'): ?>
                    <button type="button" id="btnverif" class="btn btn-primary btn-xs"><i class="fa fa-check"></i> Submit Penerimaan</button>
                <?php else: ?>
                    <button type="button" id="btnbatalterima" class="btn btn-danger btn-xs"><i class="fa fa-undo"></i> Batal Penerimaan</button>
                <?php endif; ?>
            </div>
            <div class="table-responsive mt-3">
                <table id="detailPenerimaan" class="table table-sm table-bordered table-striped table-hover text-nowrap mb-0" style="width:100%">
                    <thead class="bg-gradient-cyan">
                        <tr>
                            <th colspan="11" class="text-left">Data Obat</th>
                        </tr>
                        <tr>
                            <th class="text-center">No</th>
                            <th>Nama Barang</th>
                            <th>No Batch</th>
                            <th>Tgl Expired</th>
                            <th class="text-right">Jumlah Pesanan</th>
                            <th class="text-right">Jumlah Terima</th>
                            <th class="text-right">Kelebihan</th>
                            <th class="text-right">Diskon</th>
                            <th class="text-right">Harga</th>
                            <th class="text-right">Total</th>
                            <th>Keterangan</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        foreach ($penerimaanDetail as $key => $row) {
                            $lebihItem = (float)($row['JUMLAH_LEBIH'] ?? 0);
                        ?>
                            <tr>
                                <td class="text-center"><?= $key + 1 ?></td>
                                <td><?= esc($row['NAMA_BARANG']) ?></td>
                                <td><?= esc($row['NO_BATCH']) ?></td>
                                <td><?= dateformatindo($row['TGL_EXPIRED'], 71) ?></td>
                                <td class="text-right"><?= $helper->formatAngka($row['JUMLAH_PESANAN'], 3) . ' ' . esc($row['SATUAN_PESANAN']) ?></td>
                                <td class="text-right"><?= ($row['JUMLAH_TERIMA'] != null ? $helper->formatAngka($row['JUMLAH_TERIMA'], 3) : '') . ' ' . esc($row['SATUAN_TERIMA']) ?></td>
                                <td class="text-right <?= $lebihItem > 0.0005 ? 'text-info font-weight-bold' : 'text-muted' ?>"><?= $helper->formatAngka($lebihItem, 3) ?></td>
                                <td class="text-right"><?= $helper->formatAngka($row['DISKON']) ?>%</td>
                                <td class="text-right"><?= $helper->formatAngka($row['HARGA']) ?></td>
                                <td class="text-right"><?= $helper->formatAngka($row['SUB_TOTAL']) ?></td>
                                <td class="text-wrap"><?= esc($row['KETERANGAN']) ?></td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
            <div class="table-responsive mt-3">
                <table class="table table-sm table-bordered mb-0 text-nowrap">
                    <thead class="bg-light">
                        <tr>
                            <th>Gross</th>
                            <th>Potongan</th>
                            <th>Sub Total</th>
                            <th>PPN</th>
                            <th>Tagihan Sistem</th>
                            <th>Selisih</th>
                            <th>Tagihan Faktur</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td class="text-right"><?= $helper->formatAngka($penerimaan['GROSS']) ?></td>
                            <td class="text-right"><?= $helper->formatAngka($penerimaan['DISKON']) ?></td>
                            <td class="text-right"><?= $helper->formatAngka($penerimaan['SUB_TOTAL']) ?></td>
                            <td class="text-right"><?= $helper->formatAngka($penerimaan['PPN']) ?></td>
                            <td class="text-right"><?= $helper->formatAngka($penerimaan['TAGIHAN']) ?></td>
                            <td class="text-right"><?= $helper->formatAngka($penerimaan['SELISIH_TAGIHAN'] ?? 0) ?></td>
                            <td class="text-right"><?= $helper->formatAngka($penerimaan['TAGIHAN_FAKTUR'] ?? $penerimaan['TAGIHAN']) ?></td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <div class="text-right mt-2"><strong>Status:</strong> <span class="badge badge-<?= $penerimaan['STATUS'] === 'received' ? 'success' : 'warning' ?>"><?= esc(strtoupper($penerimaan['STATUS'])) ?></span></div>
        </div>
    </div>
</section>
<?= $this->endSection() ?>

<?= $this->section('add_script') ?>
<script src="<?= JS_URL ?>helper.farmasi.js"></script>
<script type="text/javascript">
    $(document).ready(function() {
        $('#btnclose').on('click', function() {
            window.close();
        });
        initConfirmAction({
            btnSelector: '#btnverif',
            submitUrl: '<?= base_url('farmasilogistik/submit_penerimaanbarang') ?>',
            confirmType: 'native',
            confirmMessage: 'Submit penerimaan barang ini?',
            data: () => ({
                id_terima: '<?= $penerimaan['ID'] ?>'
            }),
            redirectAction: 'popup'
        });
        initConfirmAction({
            btnSelector: '#btnbatalterima',
            submitUrl: '<?= base_url('farmasilogistik/batal_penerimaanbarang') ?>',
            confirmType: 'native',
            confirmMessage: 'Batalkan penerimaan ini? Proses hanya dapat dilakukan jika stok seluruh batch belum berkurang.',
            data: () => ({
                id_terima: '<?= $penerimaan['ID'] ?>'
            }),
            redirectAction: 'popup'
        });
        loading_stop();
    }); /* e: doc ready */
    function loading_start() {
        if (document.getElementById("overlay")) document.getElementById("overlay").style.display = "flex";
    }

    function loading_stop() {
        if (document.getElementById("overlay")) document.getElementById("overlay").style.display = "none";
    }
</script>
<?= $this->endSection() ?>