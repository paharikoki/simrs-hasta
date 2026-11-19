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
            <h3 class="card-title"><i class="fa fa-info-circle"></i> Detail Repacking BHP / Obat</h3>
            <div class="card-tools">
                <button type="button" id="btnclose" class="btn btn-primary btn-xs"><i class="fa fa-times"></i> Tutup</button>
            </div>
        </div>
        <div class="card-body">
            <div class="row mb-3">
                <div class="col-md-6">
                    <table class="table table-sm table-borderless">
                        <tr>
                            <td width="35%"><strong>No. Repack</strong></td>
                            <td width="5%">:</td>
                            <td class="text-primary font-weight-bold"><?= $repack['NO_REPACK'] ?></td>
                        </tr>
                        <tr>
                            <td><strong>Depo/Gudang</strong></td>
                            <td>:</td>
                            <td><?= $repack['NAMADEPO'] ?></td>
                        </tr>
                        <tr>
                            <td><strong>Tanggal</strong></td>
                            <td>:</td>
                            <td><?= dateformatindo($repack['TANGGAL'], 71) ?></td>
                        </tr>
                    </table>
                </div>
                <div class="col-md-6">
                    <table class="table table-sm table-borderless">
                        <tr>
                            <td width="35%"><strong>Keterangan</strong></td>
                            <td width="5%">:</td>
                            <td><?= esc($repack['KETERANGAN']) ?: '-' ?></td>
                        </tr>
                        <tr>
                            <td><strong>Status</strong></td>
                            <td>:</td>
                            <td>
                                <?php if ($repack['STATUS'] === 'draft') : ?>
                                    <span class="badge badge-warning">DRAFT</span>
                                <?php else : ?>
                                    <span class="badge badge-success">POSTED</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php if (!empty($repack['POSTED_AT'])) : ?>
                            <tr>
                                <td><strong>Waktu Posting</strong></td>
                                <td>:</td>
                                <td><?= esc($repack['POSTED_AT']) ?></td>
                            </tr>
                        <?php endif; ?>
                        <?php if (!empty($repack['VOIDED_AT'])) : ?>
                            <tr>
                                <td><strong>Waktu Pembatalan</strong></td>
                                <td>:</td>
                                <td><?= esc($repack['VOIDED_AT']) ?></td>
                            </tr>
                        <?php endif; ?>
                    </table>
                </div>
            </div>

            <div class="text-right mb-3">
                <?php if ($repack['STATUS'] === 'draft') : ?>
                    <a href="<?= base_url('farmasilogistik/form_repacking?id=' . enc_dec(1, $repack['ID'])) ?>" target="_blank" class="btn btn-info btn-xs"><i class="fa fa-edit"></i> Edit Draft</a>
                    <button type="button" id="btnpost_detail" data-id="<?= enc_dec(1, $repack['ID']) ?>" class="btn btn-success btn-xs"><i class="fa fa-check-circle"></i> Posting Transaksi</button>
                <?php elseif ($repack['STATUS'] === 'posted') : ?>
                    <button type="button" id="btncancel_detail" data-id="<?= enc_dec(1, $repack['ID']) ?>" class="btn btn-danger btn-xs"><i class="fa fa-times-circle"></i> Batalkan Repacking</button>
                <?php endif; ?>
            </div>

            <h5 class="mb-2"><i class="fa fa-list"></i> Rincian Item</h5>
            <div class="table-responsive">
                <table class="table table-bordered table-sm table-striped">
                    <thead class="bg-cyan">
                        <tr>
                            <th>Peran</th>
                            <th>Kode</th>
                            <th>Nama Barang</th>
                            <th>No. Batch</th>
                            <th>Exp. Date</th>
                            <th class="text-right">Qty</th>
                            <th class="text-right">Hasil / 1 Qty Asal</th>
                            <th>Satuan Kecil</th>
                            <th>Konversi Satuan</th>
                            <th class="text-right">HPP</th>
                            <th class="text-right">HNA Besar</th>
                            <th class="text-right">HNA Kecil</th>
                            <th class="text-right">Margin</th>
                            <th class="text-right">PPN</th>
                            <th class="text-right">Harga Jual</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $qtyAsalRepack = 0;
                        $qtyHasilRepack = 0;
                        foreach ($repack['details'] as $itemDetail) {
                            if ($itemDetail['JENIS'] === 'ASAL') $qtyAsalRepack += (float)$itemDetail['QTY'];
                            if ($itemDetail['JENIS'] === 'HASIL') $qtyHasilRepack += (float)$itemDetail['QTY'];
                        }
                        $hasilPerQtyAsal = $qtyAsalRepack > 0 ? $qtyHasilRepack / $qtyAsalRepack : 0;
                        foreach ($repack['details'] as $detail) :
                            $isAsal = $detail['JENIS'] === 'ASAL';
                            $badgeColor = $isAsal ? 'badge-warning' : 'badge-success';
                            $labelRole = $isAsal ? 'ASAL (BULK)' : 'HASIL (REPACK)';
                        ?>
                            <tr>
                                <td><span class="badge <?= $badgeColor ?>"><?= $labelRole ?></span></td>
                                <td><?= esc($detail['KODE_OBAT']) ?: '-' ?></td>
                                <td><?= esc($detail['BARANG_PROD']) ?></td>
                                <td><?= esc($detail['BATCH_NO']) ?: '-' ?></td>
                                <td><?= $detail['TGL_EXPIRED'] ? dateformatindo($detail['TGL_EXPIRED'], 71) : '-' ?></td>
                                <td class="text-right"><strong><?= $helper->formatAngka($detail['QTY'], 3) ?></strong></td>
                                <td class="text-right"><?= $isAsal ? '-' : $helper->formatAngka($hasilPerQtyAsal, 3) ?></td>
								<td><?= esc($detail['SATUAN_KECIL'] ?? '-') ?></td>
                                <td>
                                    <?php if (!empty($detail['SATUAN_BESAR']) && (float)$detail['ISI_SATUAN'] > 0): ?>
                                        1 <?= esc($detail['SATUAN_BESAR']) ?> = <?= $helper->formatAngka($detail['ISI_SATUAN'], 3) ?> <?= esc($detail['SATUAN_KECIL'] ?? '') ?>
                                    <?php else: ?>-<?php endif ?>
                                </td>
                                <td class="text-right">Rp <?= $helper->formatAngka($detail['HPP']) ?></td>
                                <td class="text-right">Rp <?= $helper->formatAngka($detail['HNA_BESAR']) ?></td>
                                <td class="text-right">Rp <?= $helper->formatAngka($detail['HNA']) ?></td>
                                <td class="text-right"><?= $helper->formatAngka($detail['MARGIN'], 2) ?>%</td>
                                <td class="text-right"><?= $helper->formatAngka($detail['PPN'], 2) ?>%</td>
                                <td class="text-right">Rp <?= $helper->formatAngka($detail['HARGA_JUAL']) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</section>
<?= $this->endSection() ?>

<?= $this->section('add_script') ?>
<script src="<?= JS_URL ?>helper.farmasi.js"></script>
<script type="text/javascript">
    $(document).ready(function() {
        $('#btnclose').on('click', function() {
            if (window.opener && !window.opener.closed) {
                window.opener.location.reload();
            }
            window.close();
        });

        initConfirmAction({
            btnSelector: '#btnpost_detail',
            confirmType: 'native',
            confirmMessage: 'Apakah Anda yakin ingin memposting transaksi repacking ini? Stok barang akan segera dipotong/disesuaikan.',
            submitUrl: "<?= base_url('farmasilogistik/post_repacking') ?>",
            data: () => new URLSearchParams({
                id: $('#btnpost_detail').data('id')
            }),
            redirectAction: 'reload',
            onSuccess: reloadOpener
        });

        initConfirmAction({
            btnSelector: '#btncancel_detail',
            confirmType: 'native',
            confirmMessage: 'Batalkan posting repacking ini? Stok akan dikembalikan dan dokumen kembali menjadi draft agar dapat diedit.',
            submitUrl: "<?= base_url('farmasilogistik/batal_repacking') ?>",
            data: () => new URLSearchParams({
                id: $('#btncancel_detail').data('id')
            }),
            redirectAction: 'reload',
            onSuccess: reloadOpener
        });

        function reloadOpener() {
            if (window.opener && !window.opener.closed) window.opener.location.reload();
        }
    });

    function loading_start() {
        $('#overlay').css('display', 'flex');
    }

    function loading_stop() {
        $('#overlay').hide();
    }
</script>
<?= $this->endSection() ?>
