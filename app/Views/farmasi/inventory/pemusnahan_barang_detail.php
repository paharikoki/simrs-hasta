<?= $this->extend('tpl/main_popup') ?><?= $this->section('content') ?>
<?php

use App\Helpers\BpjsHelper;

$helper = new BpjsHelper(); ?>
<link href="<?= CSS_URL ?>spinner-overlay.css" rel="stylesheet">
<section class="content">
    <div id="overlay" style="display:none">
        <div class="w-100 d-flex justify-content-center align-items-center"><div class="spinner"></div></div>
    </div>
    <div class="card card-outline card-info">
        <div class="card-header">
            <h3 class="card-title"><i class="fa fa-info-circle"></i> Detail Pemusnahan Barang</h3>
            <div class="card-tools"><button type="button" id="btnclose" class="btn btn-primary btn-xs"><i class="fa fa-times"></i> Tutup</button></div>
        </div>
        <div class="card-body">
            <div class="row mb-3">
                <div class="col-md-6">
                    <table class="table table-sm table-borderless">
                        <tr>
                            <td>Kode</td>
                            <td>&nbsp;:&nbsp;</td>
                            <td><?= esc($pemusnahan['KODE_PEMUSNAHAN']) ?></td>
                        </tr>
                        <tr>
                            <td>Depo / Gudang</td>
                            <td>&nbsp;:&nbsp;</td>
                            <td><?= esc($pemusnahan['NAMADEPO']) ?></td>
                        </tr>
                        <tr>
                            <td>Tanggal</td>
                            <td>&nbsp;:&nbsp;</td>
                            <td><?= dateformatindo($pemusnahan['TANGGAL_PEMUSNAHAN'], 71) ?></td>
                        </tr>
                    </table>
                </div>
                <div class="col-md-6">
                    <table class="table table-sm table-borderless">
                        <tr>
                            <td>No. Berita Acara</td>
                            <td>&nbsp;:&nbsp;</td>
                            <td><?= esc($pemusnahan['NO_BERITA_ACARA']) ?></td>
                        </tr>
                        <tr>
                            <td>Keterangan</td>
                            <td>&nbsp;:&nbsp;</td>
                            <td><?= esc($pemusnahan['KETERANGAN']) ?></td>
                        </tr>
                        <tr>
                            <td><strong>Status</strong></td>
                            <td>&nbsp;:&nbsp;</td>
                            <td><span class="badge badge-<?= $pemusnahan['STATUS'] === 'draft' ? 'warning' : ($pemusnahan['STATUS'] === 'submitted' ? 'info' : ($pemusnahan['STATUS'] === 'approved' ? 'success' : ($pemusnahan['STATUS'] === 'executed' ? 'dark' : 'danger'))) ?>"><?= esc(strtoupper($pemusnahan['STATUS'])) ?></span></td>
                        </tr>
                    </table>
                </div>
            </div>
            <input type="hidden" id="pemusnahan_id" value="<?= $pemusnahan['ID'] ?>">
            <div class="text-right mb-3">
                <?php if ($pemusnahan['STATUS'] === 'draft' && trim((string) ($pemusnahan['NO_BERITA_ACARA'] ?? '')) !== ''): ?><button id="btnsubmit" class="btn btn-primary btn-xs"><i class="fa fa-check"></i> Submit Pemusnahan</button><?php elseif ($pemusnahan['STATUS'] === 'draft'): ?><span class="badge badge-warning"><i class="fa fa-exclamation-triangle"></i> Lengkapi nomor berita acara sebelum submit</span><?php elseif ($pemusnahan['STATUS'] === 'submitted'): ?><button id="btnapprove" class="btn btn-success btn-xs"><i class="fa fa-check"></i> Approve & Kurangi Stok</button> <button id="btnreject" class="btn btn-danger btn-xs"><i class="fa fa-times"></i> Reject</button><?php elseif ($pemusnahan['STATUS'] === 'approved'): ?><button id="btnexecute" class="btn btn-dark btn-xs"><i class="fa fa-check"></i> Tandai Sudah Dimusnahkan</button> <button id="btncancel" class="btn btn-warning btn-xs"><i class="fa fa-undo"></i> Batalkan Approval</button><?php elseif ($pemusnahan['STATUS'] === 'executed'): ?><span class="badge badge-dark"><i class="fa fa-lock"></i> Final — barang telah dimusnahkan</span><?php endif ?>
                <?php if ($pemusnahan['STATUS'] === 'executed'): ?><a href="<?= base_url('farmasilogistik/print_pemusnahan_farmasi?id=' . enc_dec(1, $pemusnahan['ID'])) ?>" target="_blank" class="btn btn-secondary btn-xs"><i class="fa fa-print"></i> Berita Acara</a><?php endif ?>
            </div>
            <table id="data" class="table table-bordered">
                <thead class="bg-gradient-lightblue">
                    <tr>
                        <th>Kode</th>
                        <th>Nama Barang</th>
                        <th>Batch</th>
                        <th>Expired</th>
                        <th>Stok Saat Draft</th>
                        <th>Jumlah</th>
                        <th>Alasan</th>
                        <th>Keterangan</th>
                        <th>Nilai</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($dataBarang as $row): ?><tr>
                            <td><?= esc($row['KODE_OBAT']) ?></td>
                            <td><?= esc($row['NAMA_BARANG']) ?></td>
                            <td><?= esc($row['BATCH_FAKTUR']) ?></td>
                            <td><?= $row['EXPIRED_DATE'] ? dateformatindo($row['EXPIRED_DATE'], 71) : '' ?></td>
                            <td><?= $helper->formatAngka($row['STOK_SISTEM'], 3) ?></td>
                            <td><?= $helper->formatAngka($row['JUMLAH'], 3) ?></td>
                            <td><?= esc($row['ALASAN']) ?></td>
                            <td><?= esc($row['KETERANGAN']) ?></td>
                            <td><?= $helper->formatAngka($row['SUB_TOTAL']) ?></td>
                        </tr><?php endforeach ?>
                </tbody>
                <tfoot>
                    <tr>
                        <th colspan="5">Total</th>
                        <th><?= $helper->formatAngka($pemusnahan['TOTAL_QTY'], 3) ?></th>
                        <th colspan="2"></th>
                        <th><?= $helper->formatAngka($pemusnahan['TOTAL_NILAI']) ?></th>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
</section><?= $this->endSection() ?>
<?= $this->section('add_script') ?><script src="<?= JS_URL ?>helper.farmasi.js"></script>
<script>
    $(function() {
        $('#data').DataTable({
            pageLength: 10,
            order: [
                [0, 'asc']
            ]
        });
        $('#btnclose').click(() => window.close());

        [
            ['#btnsubmit', 'submitted', 'Submit dokumen pemusnahan ini?'],
            ['#btnapprove', 'approved', 'Setujui pemusnahan dan kurangi stok? Approval masih dapat dibatalkan sebelum pelaksanaan fisik.'],
            ['#btnreject', 'rejected', 'Tolak dokumen pemusnahan ini?'],
            ['#btnexecute', 'executed', 'Konfirmasi barang sudah benar-benar dimusnahkan? Dokumen akan menjadi final dan tidak dapat dibatalkan.']
        ].forEach(function(config) {
            initConfirmAction({
                btnSelector: config[0],
                submitUrl: '<?= base_url('farmasilogistik/update_status_pemusnahan') ?>',
                confirmMessage: config[2],
                data: () => ({btn: config[1], id: $('#pemusnahan_id').val()}),
                redirectAction: 'reload',
                onSuccess: () => { if (window.opener) window.opener.location.reload(true); }
            });
        });
        initConfirmAction({
            btnSelector: '#btncancel',
            submitUrl: '<?= base_url('farmasilogistik/batal_pemusnahan_farmasi') ?>',
            confirmMessage: 'Batalkan approval sebelum barang dimusnahkan? Stok akan dikembalikan dan dokumen kembali menjadi submitted.',
            data: () => ({id: $('#pemusnahan_id').val()}),
            redirectAction: 'reload',
            onSuccess: () => { if (window.opener) window.opener.location.reload(true); }
        });
        loading_stop();
    });
    function loading_start() {
        document.getElementById('overlay').style.display = 'flex';
    }
    function loading_stop() {
        document.getElementById('overlay').style.display = 'none';
    }
</script><?= $this->endSection() ?>
