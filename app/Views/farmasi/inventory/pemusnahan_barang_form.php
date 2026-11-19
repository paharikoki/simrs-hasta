<?= $this->extend('tpl/main') ?>
<?= $this->section('content') ?>
<?php

use App\Helpers\BpjsHelper;
use App\Libraries\Lfarmasi;

$helper = new BpjsHelper();
$lib = new Lfarmasi(); ?>
<link href="<?= CSS_URL ?>spinner-overlay.css" rel="stylesheet">
<form id="formPemusnahan" method="post">
    <section class="content">
        <div id="overlay" style="display:none">
            <div class="w-100 d-flex justify-content-center align-items-center">
                <div class="spinner"></div>
            </div>
        </div>
        <div class="card card-outline card-info">
            <div class="card-header">
                <h3 class="card-title">Form Pemusnahan Barang Farmasi</h3>
                <div class="card-tools">
                    <button id="save" type="button" class="btn btn-sm btn-primary"><i class="fa fa-save"></i> Simpan Draft</button>
                    <a href="<?= base_url('farmasilogistik/pemusnahan_farmasi') ?>" class="btn btn-sm btn-secondary"><i class="fa fa-arrow-left"></i> Kembali</a>
                </div>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <input type="hidden" id="id_pemusnahan" value="<?= esc($id ?? '') ?>">
                        <div class="form-group"><label>Depo / Gudang</label><?= $lib->list_depo_farmasi($depo['id'], 1) ?><button type="button" id="reloadDepo" class="btn btn-xs btn-primary mt-1"><i class="fa fa-spinner"></i> Load Data Depo</button></div>
                        <div class="form-group"><label>Tanggal Pemusnahan</label><?= text_date('tanggal_pemusnahan', $pemusnahan ? dateformatindo($pemusnahan['TANGGAL_PEMUSNAHAN'], 71) : date('d-m-Y'), '20', 'required tgl-format', '[Tanggal Pemusnahan]') ?></div>
                        <div class="form-group"><label>Nomor Berita Acara</label><input id="no_berita_acara" class="form-control form-control-sm" maxlength="100" value="<?= esc($pemusnahan['NO_BERITA_ACARA'] ?? '') ?>"><small class="form-text text-muted">Boleh dikosongkan saat menyimpan draft, tetapi wajib diisi sebelum submit.</small></div>
                        <div class="form-group"><label>Keterangan</label><textarea id="keterangan" class="form-control form-control-sm"><?= esc($pemusnahan['KETERANGAN'] ?? '') ?></textarea></div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <section class="content">
        <div class="card card-outline card-info">
            <div class="card-header">
                <h3 class="card-title">Data <?= esc($depo['nama']) ?></h3><?= card_element() ?>
            </div>
            <div class="card-body">
                <div class="alert alert-warning py-2"><i class="fa fa-exclamation-triangle"></i> Stok baru berkurang setelah dokumen disetujui. Periksa batch, kedaluwarsa, dan jumlah dengan teliti.</div>
                <table id="databarang" class="table table-bordered table-striped table-hover" width="100%">
                    <thead class="bg-gradient-cyan">
                        <tr>
                            <th>No</th>
                            <th>KODE</th>
                            <th>NAMA BARANG</th>
                            <th>BATCH</th>
                            <th>EXPIRED</th>
                            <th>STOK</th>
                            <th>JUMLAH DIMUSNAHKAN</th>
                            <th>ALASAN</th>
                            <th>KETERANGAN</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($barang as $i => $row): ?><tr data-index="<?= $i ?>">
                                <td><?= $i + 1 ?></td>
                                <td><?= esc($row['KODEOBAT']) ?></td>
                                <td><?= esc($row['BARANG_PROD']) ?><input type="hidden" data-field="batch_id" value="<?= $row['ID'] ?>"></td>
                                <td><?= esc($row['BATCH_FAKTUR']) ?></td>
                                <td><?= $row['TGL_EXPIRED'] ? dateformatindo($row['TGL_EXPIRED'], 71) : '' ?></td>
                                <td><?= $helper->formatAngka($row['STOK'], 3) ?></td>
                                <td><input class="form-control form-control-sm angka qty-musnah" data-field="jumlah" data-stok="<?= $row['STOK'] ?>" value="<?= $row['JUMLAH'] !== null ? $helper->formatAngka($row['JUMLAH'], 3) : '' ?>"></td>
                                <td><select class="form-control form-control-sm" data-field="alasan">
                                        <option value="">[Pilih]</option><?php foreach (['Kedaluwarsa', 'Rusak', 'Terkontaminasi', 'Recall / Penarikan', 'Lain-lain'] as $reason): ?><option value="<?= $reason ?>" <?= ($row['ALASAN'] ?? '') === $reason ? 'selected' : '' ?>><?= $reason ?></option><?php endforeach ?>
                                    </select></td>
                                <td><input class="form-control form-control-sm" data-field="keterangan_detail" value="<?= esc($row['KETERANGAN_DETAIL'] ?? '') ?>"></td>
                            </tr><?php endforeach ?>
                    </tbody>
                    <tfoot class="bg-gradient-cyan">
                        <tr>
                            <th>No</th>
                            <th>KODE</th>
                            <th>NAMA BARANG</th>
                            <th>BATCH</th>
                            <th>EXPIRED</th>
                            <th>STOK</th>
                            <th>JUMLAH DIMUSNAHKAN</th>
                            <th>ALASAN</th>
                            <th>KETERANGAN</th>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </section>
</form>
<?= $this->endSection() ?>
<?= $this->section('add_script') ?><script src="<?= JS_URL ?>helper.farmasi.js"></script>
<script>
    $(function() {
        initDatepicker();
        const table = $('#databarang').DataTable({
            order: [
                [4, 'asc']
            ],
            lengthMenu: [
                [15, 30, 50],
                [15, 30, 50]
            ],
            columnDefs: [{
                targets: [0, 6, 7, 8],
                orderable: false
            }]
        });
        $('#reloadDepo').click(function() {
            loading_start();
            encrypt($('#seldepo').val()).then(async depo => {
                let u = '<?= base_url('farmasilogistik/form_pemusnahan_farmasi') ?>?depo=' + encodeURIComponent(depo);
                <?php if ($id): ?>u += '&id=' + encodeURIComponent(await encrypt('<?= $id ?>'));
                <?php endif ?>location.href = u;
            }).catch(() => {
                toastr.error('Gagal memuat data depo.');
                loading_stop();
            });
        });
        let payloadPemusnahan = null;
        initConfirmAction({
            btnSelector: '#save',
            validate: function() {
                if (String($('#seldepo').val()) !== '<?= $depo['id'] ?>') {
                    toastr.warning('Klik Load Data Depo setelah mengganti depo.');
                    return false;
                }
                let items = [], invalid = '';
                table.rows().nodes().each(function(row) {
                    const $r = $(row), q = $r.find('[data-field="jumlah"]').val();
                    if (!String(q || '').trim() || clearFormatAngka(q) <= 0) return;
                    const stok = parseFloat($r.find('[data-field="jumlah"]').data('stok')),
                        qty = clearFormatAngka(q), alasan = $r.find('[data-field="alasan"]').val();
                    if (qty > stok) invalid = 'Jumlah pemusnahan tidak boleh melebihi stok.';
                    if (!alasan) invalid = 'Alasan wajib dipilih untuk setiap barang.';
                    items.push({
                        batch_id: $r.find('[data-field="batch_id"]').val(), jumlah: q, alasan: alasan,
                        keterangan_detail: $r.find('[data-field="keterangan_detail"]').val()
                    });
                });
                if (invalid) {
                    toastr.warning(invalid);
                    return false;
                }
                if (!items.length) {
                    toastr.warning('Belum ada barang yang diisi.');
                    return false;
                }
                payloadPemusnahan = {
                    id_pemusnahan: $('#id_pemusnahan').val() || null,
                    tanggal_pemusnahan: $('#tanggal_pemusnahan').val(),
                    depo: $('#seldepo').val(),
                    no_berita_acara: $('#no_berita_acara').val(),
                    keterangan: $('#keterangan').val(),
                    items: items
                };
                return true;
            },
            action: () => postFetch('<?= base_url('farmasilogistik/simpan_pemusnahan_farmasi') ?>', payloadPemusnahan),
            redirectAction: 'href',
            redirectUrl: '<?= base_url('farmasilogistik/pemusnahan_farmasi') ?>'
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
