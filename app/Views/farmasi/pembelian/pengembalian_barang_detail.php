<?= $this->extend('tpl/main_popup') ?>
<?= $this->section('content') ?>
<?php

use App\Helpers\BpjsHelper;

$helper = new BpjsHelper();
?>
<link href="<?= CSS_URL ?>spinner-overlay.css" rel="stylesheet" type="text/css">
<section class="content">
  <div id="overlay">
    <div class="w-100 d-flex justify-content-center align-items-center">
      <div class="spinner"></div>
    </div>
  </div>
  <div class="card card-outline card-info">
    <div class="card-header">
      <h3 class="card-title"><i class="fa fa-info-circle"></i> Detail Pengembalian Barang</h3>
      <div class="card-tools"><?= btn_custom_small('btnclose', 'Tutup', 'btn-primary', '<i class="fa fa-times"></i> Tutup') ?></div>
    </div>
    <div class="card-body">
      <form id="formretur" method="post">
        <?= hidden_('id', $retur['ID']) ?>
        <div class="row mb-3">
          <div class="col-md-6"><table class="table table-sm table-borderless">
          <tr>
            <td>Kode Retur</td>
            <td>:</td>
            <td><?= esc($retur['KODE_RETUR']) ?></td>
          </tr>
          <tr>
            <td>Kode Penerimaan</td>
            <td>:</td>
            <td><?= esc($retur['KODE_TERIMA']) ?></td>
          </tr>
          <tr>
            <td>Supplier</td>
            <td>:</td>
            <td><?= esc($retur['SUPPLIER']) ?></td>
          </tr>
          <tr>
            <td>Depo</td>
            <td>:</td>
            <td><?= esc($retur['DEPO']) ?></td>
          </tr>
          </table></div>
          <div class="col-md-6"><table class="table table-sm table-borderless">
          <tr>
            <td>Alasan Pengembalian</td>
            <td>:</td>
            <td><?= esc($helper->alasan_pengembalian_supplier()[(int)($retur['ID_ALASAN_PENGEMBALIAN'] ?? 0)] ?? '-') ?></td>
          </tr>
          <tr>
            <td>Status</td>
            <td>:</td>
            <td><span class="badge badge-<?= $retur['STATUS'] === 'final' ? 'success' : ($retur['STATUS'] === 'batal' ? 'danger' : 'warning') ?>"><?= esc(ucfirst($retur['STATUS'])) ?></span></td>
          </tr>
          </table></div>
        </div>
        <div class="text-right">
          <?php if ($retur['STATUS'] === 'proses'): ?>
            <a href="<?= base_url('farmasilogistik/form_pengembalianbarang?retur=' . enc_dec(1, $retur['ID'])) ?>" target="_blank" class="btn btn-xs btn-info"><i class="fa fa-edit"></i> Edit Pengembalian</a>
            <button type="button" id="btnapprove" class="btn btn-xs btn-primary"><i class="fa fa-check"></i> Accept Pengembalian</button>
            <button type="button" id="btnreject" class="btn btn-xs btn-danger"><i class="fa fa-times"></i> Reject Pengembalian</button>
          <?php elseif ($retur['STATUS'] === 'final'): ?>
            <button type="button" id="btncancelretur" class="btn btn-xs btn-danger"><i class="fa fa-undo"></i> Batal Pengembalian</button>
          <?php endif ?>
        </div>
        <table class="table table-bordered mt-3">
          <thead>
            <tr>
              <td colspan="6">Data Barang</td>
            </tr>
            <tr>
              <th>Barang</th>
              <th>Batch Asal</th>
              <th>Jumlah</th>
              <th>Qty Kecil</th>
              <th>Harga</th>
              <th>Total</th>
            </tr>
          </thead>
          <tbody><?php foreach ($details as $d): ?><tr>
                <td><?= esc($d['NAMA_BARANG']) ?></td>
                <td><?= esc($d['NO_BATCH']) ?></td>
                <td><?= $helper->formatAngka($d['JUMLAH_RETUR'], 3) ?> <?= esc($d['SATUAN_TERIMA']) ?></td>
                <td><?= $helper->formatAngka($d['QTY'], 3) ?></td>
                <td><?= $helper->formatAngka($d['HARGA']) ?></td>
                <td><?= $helper->formatAngka($d['TOTAL']) ?></td>
              </tr><?php endforeach ?></tbody>
          <tfoot>
            <tr>
              <th colspan="5" class="text-right">Total Retur</th>
              <th><?= $helper->formatAngka($retur['TOTAL']) ?></th>
            </tr>
          </tfoot>
        </table>
        <?php if ($batches): ?><h6 class="mt-4">Batch yang Diproses</h6>
          <table class="table table-bordered table-sm">
            <thead>
              <tr>
                <th>Batch</th>
                <th>Depo</th>
                <th>Expired</th>
                <th>Qty</th>
                <th>Stok Sebelum</th>
                <th>Stok Sesudah</th>
              </tr>
            </thead>
            <tbody><?php foreach ($batches as $b): ?><tr>
                  <td><?= esc($b['BATCH_FAKTUR']) ?></td>
                  <td><?= esc($b['NAMA_DEPO'] ?? '-') ?></td>
                  <td><?= !empty($b['TGL_EXPIRED']) ? dateformatindo($b['TGL_EXPIRED'], 71) : '-' ?></td>
                  <td><?= $helper->formatAngka($b['QTY_RETUR'], 3) ?></td>
                  <td><?= $helper->formatAngka($b['STOK_SEBELUM'], 3) ?></td>
                  <td><?= $helper->formatAngka($b['STOK_SESUDAH'], 3) ?></td>
                </tr><?php endforeach ?></tbody>
          </table><?php endif ?>
      </form>
    </div>
  </div>
</section>
<?= $this->endSection() ?>
<?= $this->section('add_script') ?>
<script src="<?= JS_URL ?>helper.farmasi.js"></script>
<script>
  initConfirmAction({
    btnSelector: '#btnapprove',
    submitUrl: '<?= base_url('farmasilogistik/proses_pengembalianbarang') ?>',
    confirmType: 'native',
    confirmMessage: 'Apakah anda yakin accept pengembalian ini?',
    data: () => new URLSearchParams({
      id: '<?= (int)$retur['ID'] ?>',
      action: 'accept'
    }),
    redirectAction: 'none',
    onSuccess: handleReturRedirect
  });
  initConfirmAction({
    btnSelector: '#btnreject',
    submitUrl: '<?= base_url('farmasilogistik/proses_pengembalianbarang') ?>',
    confirmType: 'native',
    confirmMessage: 'Apakah anda yakin reject pengembalian ini?',
    data: () => new URLSearchParams({
      id: '<?= (int)$retur['ID'] ?>',
      action: 'reject'
    }),
    redirectAction: 'none',
    onSuccess: handleReturRedirect
  });
  initConfirmAction({
    btnSelector: '#btncancelretur',
    submitUrl: '<?= base_url('farmasilogistik/batal_pengembalianbarang') ?>',
    confirmType: 'native',
    confirmMessage: 'Batalkan pengembalian ini? Stok akan dikembalikan dan dokumen dapat diedit kembali.',
    data: () => new URLSearchParams({ id: '<?= (int)$retur['ID'] ?>' }),
    redirectAction: 'none',
    onSuccess: handleReturRedirect
  });
  $('#btnclose').on('click', handleReturRedirect);

  function handleReturRedirect() {
    if (window.opener && !window.opener.closed) window.opener.location.reload(true);
    window.close();
  }

  function loading_start() {
    $('#overlay').css('display', 'flex');
  }

  function loading_stop() {
    $('#overlay').hide();
  }
</script>
<?= $this->endSection() ?>
