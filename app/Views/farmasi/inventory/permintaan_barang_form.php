<?= $this->extend('tpl/main') ?>
<?= $this->section('content') ?>
<?php

use App\Helpers\BpjsHelper;
use App\Libraries\Lfarmasi;

$lib = new Lfarmasi();
$helper = new BpjsHelper();
?>
<link href="<?= CSS_URL ?>spinner-overlay.css" rel="stylesheet" type="text/css">
<link href="<?= CSS_URL ?>autocomplate-farmasi.css" rel="stylesheet" type="text/css">
<section class="content">
    <form role="form" name="formPermintaan" id="formPermintaan" method="post">
        <?php if (isset($permintaan)): ?>
        <input type="hidden" name="id_permintaan" value="<?= $permintaan['ID']; ?>">
        <?php endif; ?>
        <div id="overlay">
            <div class="w-100 d-flex justify-content-center align-items-center">
                <div class="spinner"></div>
            </div>
        </div>
        <div class="card card-outline card-info">
            <div class="card-header">
                <h3 class="card-title">Barang</h3>
                <div class="card-tools">
                    <button id="save" type="submit" class="btn btn-sm btn-primary" name="save" value="save"><i class="fa fa-save"></i> Simpan </button>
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
                            <label>Unit Asal</label>
                            <?= $lib->get_depo((isset($permintaan)) ? $permintaan['UNIT_ASAL'] : $unitasal, 'AND JENIS != "1"', 'unitasal', 1) ?>
                        </div>
                        <div class="my-3">
                            <label>Unit Tujuan</label>
                            <?= $lib->get_depo((isset($permintaan)) ? $permintaan['UNIT_TUJUAN'] : '', 'AND JENIS = "1"', 'unittujuan', 1) ?>
                        </div>
                        <div class="my-3">
                            <label>Tanggal Permintaan</label>
                            <?= text_date('tanggal', (isset($permintaan)) ? dateformatindo($permintaan['TANGGAL'], 71) : date('d-m-Y'), '20', 'required tgl-format', '[Tanggal Permintaan]') ?>
                        </div>
                        <div class="my-3">
                            <label>Catatan</label>
                            <textarea id="catatan" class="form-control form-control-sm" placeholder="Catatan"
                                name="catatan"><?= (isset($permintaan)) ? $permintaan['CATATAN'] : '' ?></textarea>
                        </div>
                    </div>
                </div>
                <table class="table table-bordered">
                    <td colspan="7">Barang</td>
                    <tr>
                        <td></td>
                        <td width="25%">Nama Barang</td>
                        <td>Satuan</td>
                        <td>Stok</td>
                        <td>Jumlah Minta</td>
                        <td>Keterangan</td>
                        <td>Aksi</td>
                    </tr>
                    <tbody id="medicineTable">
                        <?php if (empty($list_barang)) { ?>
                        <tr class="items-barang">
                            <td class="row-number">1.</td>
                            <td><input type="text" id="barang_label1"
                                    class="barang form-control form-control-sm required" placeholder="Nama barang"
                                    name="nama_barang[]" data-id="1">
                                <input type="hidden" id="barang_value1" name="barang_id[]">
                                <input type="hidden" id="harga_barang1" name="harga_barang[]">
                            </td>
                            <td><input type="text" id="satuan1" class="form-control form-control-sm" name="satuan[]" placeholder="Satuan" readonly></td>
                            <td><input type="number" id="stok1" class="form-control form-control-sm required" name="stok[]" placeholder="Stok" readonly></td>
                            <td><input type="number" id="jumlah1" class="form-control form-control-sm required jumlah-minta" data.stok="0" name="jumlah[]" placeholder="Jumlah Minta"></td>
                            <td><textarea class="form-control form-control-sm" name="keterangan[]" placeholder="Keterangan"></textarea></td>
                            <td class="text-center">
                                <button class="btn btn-danger btn-sm remove-barang-row" type="button"><i class="fa fa-times"></i></button>
                            </td>
                        </tr>
                        <?php } else {
                            $rowCount = 1;
                            foreach ($list_barang as $barang) {
                            ?>
                        <tr class="items-barang">
                            <td class="row-number"><?= $rowCount; ?>. <input type="hidden" name="id_permintaan_detail[]"
                                    value="<?= $barang['ID'] ?>"></td>
                            <td><input type="text" id="barang_label<?= $rowCount ?>"
                                    class="barang form-control form-control-sm required" placeholder="Nama barang"
                                    name="nama_barang[]" data-id="<?= $rowCount ?>" value="<?= $barang['NAMA_BARANG'] ?>">
                                <input type="hidden" id="barang_value<?= $rowCount ?>" name="barang_id[]" value="<?= $barang['ID_BARANG'] ?>">
                                <input type="hidden" id="harga_barang<?= $rowCount ?>" name="harga_barang[]" value="<?= $barang['HARGA_JUAL'] ?>">
                            </td>
                            <td><input type="text" id="satuan<?= $rowCount ?>" class="form-control form-control-sm" name="satuan[]" value="<?= $barang['SATUAN'] ?>" readonly></td>
                            <td><input type="text" id="stok<?= $rowCount ?>" class="form-control form-control-sm required" name="stok[]" value="<?= $helper->formatAngka($barang['STOK'], 3) ?>" readonly></td>
                            <td><input type="text" id="jumlah<?= $rowCount ?>" class="form-control form-control-sm required jumlah-minta" data.stok="<?= $barang['STOK'] ?>" name="jumlah[]" placeholder="Jumlah Minta" value="<?= $helper->formatAngka($barang['JUMLAH_MINTA'], 3) ?>"></td>
                            <td><textarea class="form-control form-control-sm" name="keterangan[]" placeholder="Keterangan"><?= $barang['KETERANGAN'] ?></textarea></td>
                            <td class="text-center">
                                <button class="btn btn-danger btn-sm remove-barang-row" type="button"><i class="fa fa-times"></i></button>
                            </td>
                        </tr>
                        <?php
                                $rowCount++;
                            }
                        } ?>
                    </tbody>
                    <td colspan="7">
                        <button class="btn btn-primary btn-sm" type="button" id="addRow">Add</button>
                    </td>
                </table>
            </div>
        </div>
    </form>
</section>
<?= $this->endSection() ?>

<?= $this->section('add_script') ?>
<script src="<?= JS_URL ?>helper.farmasi.js"></script>
<script>
let rowCount = 1;
$(document).ready(function() {
    initDatepicker();
    initObatAutocomplete(
        '.barang',
        function () {
            const unit = $('#unitasal').val();
            return unit == '2' || unit == '8'
                ? '<?= base_url('farmasilogistik/autocomplete_obat') ?>'
                : '<?= base_url('farmasilogistik/autocomplete_bmhp') ?>';
        },
        function () { return $('#unittujuan').val(); }
    );
    initValidateForm({
        formSelector: '#formPermintaan',
        btnSelector: '#save',
        submitUrl: '<?= base_url('farmasilogistik/simpan_pengajuan_barang') ?>',
        redirectUrl: '<?= base_url('farmasilogistik/pengajuanpermintaanbarang') ?>',
        redirectAction: 'href',
        arrayFields: ['barang_id', 'nama_barang', 'harga_barang', 'jumlah', 'keterangan'],
        jsonFieldName: 'detail_barang'
    });

    $(document).on("keyup", ".jumlah-minta", function() {
        let maxQty = parseInt($(this).data("stok"));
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
    rowCount = $('.items-barang').length;
    refreshBarangRows();
    $("#addRow").click(function() {
        rowCount++;
        let newRow = `
            <tr class="items-barang">
                <td class="row-number">${rowCount}. <input type="hidden" name="id_permintaan_detail[]" value=""></td>
                <td>
                    <input type="text" id="barang_label${rowCount}" class="barang form-control form-control-sm required" name="nama_barang[]" placeholder="Nama barang" data-id="${rowCount}">
                    <input type="hidden" id="barang_value${rowCount}" name="barang_id[]">
                    <input type="hidden" id="harga_barang${rowCount}" name="harga_barang[]">
                </td>
                <td><input type="text" id="satuan${rowCount}" class="form-control form-control-sm" name="satuan[]" placeholder="Satuan" readonly></td>
                <td><input type="text" id="stok${rowCount}" class="form-control form-control-sm required" name="stok[]" placeholder="Stok" readonly></td>
                <td><input type="text" id="jumlah${rowCount}" class="form-control form-control-sm required jumlah-minta" data.stok="0" name="jumlah[]" placeholder="Jumlah Minta"></td>
                <td><textarea class="form-control form-control-sm" name="keterangan[]" placeholder="Keterangan"></textarea></td>
                <td class="text-center">
                    <button class="btn btn-danger btn-sm remove-barang-row" type="button"><i class="fa fa-times"></i></button>
                </td>
            </tr>
        `;
        $("#medicineTable").append(newRow);
        refreshBarangRows();
    });
    $(document).on('click', '.remove-barang-row', function() {
        if ($('.items-barang').length <= 1) {
            alert("Minimal 1 baris");
            return;
        }
        $(this).closest('.items-barang').remove();
        refreshBarangRows();
    });
});

function loading_start() {
    document.getElementById("overlay").style.display = "flex";
}
function loading_stop() {
    document.getElementById("overlay").style.display = "none";
}
function refreshBarangRows() {
    rowCount = $('.items-barang').length;
    $('.items-barang').each(function(index) {
        const id = index + 1;
        const row = $(this);
        row.find('.row-number').contents().first()[0].textContent = id + '. ';
        row.find('input[name="nama_barang[]"]').attr('id', 'barang_label' + id).attr('data-id', id).data('id', id);
        row.find('input[name="barang_id[]"]').attr('id', 'barang_value' + id);
        row.find('input[name="harga_barang[]"]').attr('id', 'harga_barang' + id);
        row.find('input[name="satuan[]"]').attr('id', 'satuan' + id);
        row.find('input[name="stok[]"]').attr('id', 'stok' + id);
        row.find('input[name="jumlah[]"]').attr('id', 'jumlah' + id);
    });
    $('.remove-barang-row').prop('disabled', rowCount <= 1);
}
function setObatData(id, item, type) {
    $("#barang_value" + id).val(item.value);
    $("#barang_label" + id).val(item.label);
    $("#satuan" + id).val(item.satuan);
    $("#stok" + id).val(formatAngka(item.stock, 3));
    $("#harga_barang" + id).val(item.harga);
    $("#jumlah" + id).data("stok", item.stock);
}
</script>

<?= $this->endSection() ?>
