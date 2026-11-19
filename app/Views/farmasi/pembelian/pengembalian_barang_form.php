<?= $this->extend('tpl/main_popup') ?>
<?= $this->section('content') ?>
<?php

use App\Helpers\BpjsHelper;

$helper = new BpjsHelper;
?>
<link href="<?= CSS_URL ?>spinner-overlay.css" rel="stylesheet" type="text/css">
<section class="content">
    <form role="form" name="formRetur" id="formRetur" method="post">
        <input type="hidden" name="pengembalian_id" value="<?= (int)($editRetur['ID'] ?? 0) ?>">
        <?php if (isset($faktur)): ?>
            <input type="hidden" name="id_terima" value="<?= $faktur['ID']; ?>">
            <input type="hidden" name="depo" value="<?= $faktur['IDDEPO']; ?>">
            <input type="hidden" name="kode" value="<?= $faktur['KODE']; ?>">
        <?php endif; ?>
        <div id="overlay">
            <div class="w-100 d-flex justify-content-center align-items-center">
                <div class="spinner"></div>
            </div>
        </div>
        <div class="card card-outline card-info">
            <div class="card-header">
                <h3 class="card-title">Pengembalian Barang</h3>
                <div class="card-tools">
                    <?php if (!empty($dataBarang)): ?>
                        <button id="save" type="submit" class="btn btn-primary" name="save" value="save"><i class="fa fa-save"></i> Simpan</button>
                    <?php endif ?>
                    <button type="button" class="btn btn-tool btn-xs" data-card-widget="maximize">
                        <i class="fas fa-expand"></i>
                    </button>
                    <button type="button" class="btn btn-tool btn-xs" data-card-widget="collapse" title="Collapse">
                        <i class="fas fa-minus"></i>
                    </button>
                </div>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6 col-lg-6">
                        <div class="my-3">
                            <label>Supplier</label>
                            <input type="text" class="form-control form-control-sm required" value="<?= esc($faktur['SUPPLIER'] ?? '') ?>" readonly>
                        </div>
                        <div class="my-3">
                            <label>Depo / Gudang</label>
                            <input type="text" class="form-control form-control-sm required" value="<?= esc($faktur['DEPO'] ?? '') ?>" readonly>
                        </div>
                        <div class="my-3">
                            <label>Alasan Pengembalian Supplier</label>
                            <?= $helper->select_keyval('id_alasan_pengembalian', $editRetur['ID_ALASAN_PENGEMBALIAN'] ?? '', $helper->alasan_pengembalian_supplier(), 'required', 'Pilih Alasan Pengembalian') ?>
                        </div>
                        <div class="my-3">
                            <label>Keterangan</label>
                            <textarea id="keterangan" class="form-control form-control-sm" placeholder="Keterangan" name="keterangan"><?= esc($editRetur['CATATAN'] ?? '') ?></textarea>
                        </div>
                    </div>
                </div>
                <?= hidden_('detail', '') ?>
                <table class="table table-bordered mt-3">
                    <td colspan="8">
                        Data Barang / Obat / Infus
                    </td>
                    <tr>
                        <td></td>
                        <td width="20%">Nama Barang / Obat / Cairan</td>
                        <td>Batch</td>
                        <td>Expired</td>
                        <td>Jumlah Terima</td>
                        <td>Jumlah Retur</td>
                        <td>Harga</td>
                        <td>Sub Total</td>
                    </tr>
                    <tbody id="medicineTable">
                        <?php if (empty($dataBarang)): ?>
                            <tr>
                                <td colspan="8">Tidak ada barang yang dapat dikembalikan.</td>
                            </tr>
                            <?php else: $rowCount = 1;
                            foreach ($dataBarang as $obat) {
                                $nobatch = $obat['BATCH_FAKTUR'] ?? $obat['NO_BATCH'] ?? '';
                                $sisaRetur = (float)$obat['JUMLAH_TERIMA'] - (float)($obat['JUMLAH_RETUR_DOKUMEN'] ?? 0);
                                $terima = $sisaRetur . ' ' . $obat['SATUAN_TERIMA']; ?>
                                <tr class="items-obat">
                                    <td><?= $rowCount ?>.</td>
                                    <input type="hidden" name="id_detail[]" value="<?= $obat['ID'] ?>">
                                    <input type="hidden" name="id_obat[]" value="<?= $obat['KODE_BATCH'] ?>">
                                    <td><input type="text" class="form-control form-control-sm" name="barang[]" value="<?= $obat['NAMA_BARANG'] ?>" readonly></td>
                                    <td><input type="text" class="form-control form-control-sm" name="batch[]" value="<?= $nobatch ?>" readonly></td>
                                    <td><input type="text" class="form-control form-control-sm" name="expired[]" value="<?= dateformatindo($obat['TGL_EXPIRED'], 71) ?>" readonly></td>
                                    <td><input type="text" class="form-control form-control-sm" value="<?= $terima ?>" readonly></td>
                                    <td><input type="text" class="form-control form-control-sm jml" name="jumlah[]" value="<?= (float)($obat['JUMLAH_RETUR_EDIT'] ?? 0) > 0 ? $helper->formatAngka($obat['JUMLAH_RETUR_EDIT'], 3) : '' ?>" data-jumlah="<?= $sisaRetur ?>" data-detail="<?= $obat['ID'] ?>"></td>
                                    <td><input type="text" class="form-control form-control-sm" name="harga[]" id="harga<?= $rowCount ?>" value="<?= $helper->formatAngka($obat['HARGA']) ?>" readonly></td>
                                    <td><input type="text" class="form-control form-control-sm" id="sub_total<?= $rowCount ?>" value="<?= $helper->formatAngka($obat['SUB_TOTAL']) ?>" readonly></td>
                                </tr>
                        <?php $rowCount++;
                            }
                        endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </form>
</section>
<?= $this->endSection() ?>

<?= $this->section('add_script') ?>
<script src="<?= JS_URL ?>helper.farmasi.js"></script>
<script>
    $(document).ready(function() {
        initValidateForm({
            formSelector: '#formRetur',
            btnSelector: '#save',
            submitUrl: '<?= base_url('farmasilogistik/simpan_pengembalianbarang') ?>',
            redirectAction: 'popup',
            confirmType: 'native',
            confirmMessage: 'Apa anda yakin submit retur ini?',
            arrayFields: ['id_detail', 'jumlah'],
            jsonFieldName: 'detail_retur'
        });

        $(document).on("keyup", ".jml", function() {
            let maxQty = parseFloat($(this).attr("data-jumlah")) || 0;
            let val = $(this).val();
            val = val.replace(/,(?=.*,)/g, '');
            $(this).val(val);
            if (val.endsWith(',')) return;
            if (/,\d*0$/.test(val)) return;
            let enteredQty = clearFormatAngka(val);
            $(this).val(formatAngka(enteredQty, 3));
            if (enteredQty > maxQty) {
                $(this).addClass("is-invalid");
                $(this).val('');
            } else if (enteredQty < 0) {
                $(this).addClass("is-invalid");
                $(this).val(0);
            } else {
                $(this).removeClass("is-invalid");
            }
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
