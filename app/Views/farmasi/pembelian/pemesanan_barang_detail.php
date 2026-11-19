<?= $this->extend('tpl/main_popup') ?>
<?= $this->section('content') ?>
<?php

use App\Helpers\BpjsHelper;

$helper = new BpjsHelper();
$badgeClass = 'secondary';
if ($pesanan['STATUS'] === 'draft') $badgeClass = 'warning';
elseif ($pesanan['STATUS'] === 'submitted') $badgeClass = 'primary';
elseif ($pesanan['STATUS'] === 'partially_received') $badgeClass = 'warning';
elseif ($pesanan['STATUS'] === 'fully_received') $badgeClass = 'success';
elseif ($pesanan['STATUS'] === 'over_received') $badgeClass = 'info';
$statusText = $helper->status_pemesanan()[$pesanan['STATUS']] ?? strtoupper($pesanan['STATUS']);
?>
<link href="<?= CSS_URL ?>spinner-overlay.css" rel="stylesheet" type="text/css">
<section class="content">
    <div class="card card-outline card-info">
        <div id="overlay">
            <div class="w-100 d-flex justify-content-center align-items-center">
                <div class="spinner"></div>
            </div>
        </div>
        <div class="card-header">
            <h3 class="card-title"><i class="fa fa-info-circle"></i> Detail Pemesanan Barang</h3>
            <div class="card-tools">
                <?= btn_custom_small('btnclose', 'Tutup', 'btn-primary', '<i class="fa fa-times"></i> Tutup') ?>
            </div>
        </div>
        <div class="card-body">
            <div class="row mb-3">
              <div class="col-md-6"><table class="table table-sm table-borderless">
                <tr>
                    <td>Kode Pesanan</td>
                    <td>&nbsp; : &nbsp;</td>
                    <td><?= $pesanan['KODE'] ?></td>
                </tr>
                <tr>
                    <td>Supplier</td>
                    <td>&nbsp; : &nbsp;</td>
                    <td><?= $pesanan['SUPPLIER'] ?></td>
                </tr>
              </table></div>
              <div class="col-md-6"><table class="table table-sm table-borderless">
                <tr>
                    <td>Tanggal Pesanan</td>
                    <td>&nbsp; : &nbsp;</td>
                    <td><?= dateformatindo($pesanan['TANGGAL'], 71) ?></td>
                </tr>
                <tr>
                    <td>Catatan</td>
                    <td>&nbsp; : &nbsp;</td>
                    <td><?= $pesanan['CATATAN'] ?></td>
                </tr>
                <tr>
                    <td><strong>Status</strong></td>
                    <td>&nbsp; : &nbsp;</td>
                    <td><span class="badge badge-<?= $badgeClass ?>"><?= esc(strtoupper($statusText)) ?></span></td>
                </tr>
              </table></div>
            </div>
            <?= hidden_('pesanan_id', $id) ?>
            <div class="text-right mt-3">
                <?php if($pesanan['STATUS'] == 'draft') { ?>
                <a href="<?= base_url('farmasilogistik/surat_pemesananbarang?id=' . enc_dec(1, $pesanan['ID']) . '&type=' . enc_dec(1, 'buat')) ?>" onclick="return confirm('Apakah Anda yakin ingin submit pesanan ini?')" class="btn btn-primary btn-xs"><i class="fa fa-check"></i> Submit Pesanan</a>
                <?php } else { ?>
                <button type="button" id="generatenewfaktur" class="btn btn-xs btn-warning"> <i class="fa fa-plus"></i> Generate Faktur Baru </button>
                <?php } ?>
            </div>
            <table class="table table-bordered mt-3" id="pesanan">
                <thead class="bg-light">
                    <tr>
                        <th colspan="7">Data Obat</th>
                    </tr>
                    <tr>
                        <th>Nama Barang</th>
                        <th class="text-right">Jumlah Pesanan</th>
                        <th class="text-right">Jumlah Diterima</th>
                        <th class="text-right">Sisa Pesanan</th>
                        <th class="text-right">Kelebihan</th>
                        <th>Satuan</th>
                        <th>Keterangan</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $index = 0;
                    foreach ($dataBarang as $row) {
                        $jmlPesan = (float)($row['JUMLAH'] ?? 0);
                        $sisaPesan = max(0.0, (float)($row['SISA_PESANAN'] ?? 0));
                        $lebihPesan = (float)($row['JUMLAH_LEBIH'] ?? 0);
                        $jmlDiterima = max(0.0, ($jmlPesan - $sisaPesan) + $lebihPesan);
                    ?>
                    <tr>
                        <td><?= esc($row['NAMA_BARANG']) ?></td>
                        <td class="text-right"><?= $helper->formatAngka($jmlPesan, 3) ?></td>
                        <td class="text-right"><?= $helper->formatAngka($jmlDiterima, 3) ?></td>
                        <td class="text-right"><?= $helper->formatAngka($sisaPesan, 3) ?></td>
                        <td class="text-right <?= $lebihPesan > 0.0005 ? 'text-info font-weight-bold' : 'text-muted' ?>"><?= $helper->formatAngka($lebihPesan, 3) ?></td>
                        <td><?= esc($row['SATUAN_PESANAN']) ?></td>
                        <td><?= esc($row['KETERANGAN']) ?></td>
                    </tr>
                    <?php $index++; } ?>
                </tbody>
            </table>
        </div>
    </div>
</section>
<?= $this->endSection() ?>

<?= $this->section('add_script') ?>
<script src="<?= JS_URL ?>helper.farmasi.js"></script>
<script type="text/javascript">
$(document).ready(function() {
    initConfirmAction({
        btnSelector: '#generatenewfaktur',
        submitUrl: "<?= base_url('farmasilogistik/generate_newfaktur') ?>",
        confirmMessage: 'Apakah anda yakin generate faktur baru untuk pesanan ini?',
        data: () => ({ id: $('#pesanan_id').val() }),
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
