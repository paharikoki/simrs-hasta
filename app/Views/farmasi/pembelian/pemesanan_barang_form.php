<?= $this->extend('tpl/main') ?>
<?= $this->section('content') ?>
<?php

use App\Helpers\BpjsHelper;

$lib = new App\Libraries\Lfarmasi();
$helper = new BpjsHelper()
?>
<link href="<?= CSS_URL ?>autocomplate-farmasi.css" rel="stylesheet" type="text/css">
<link href="<?= CSS_URL ?>spinner-overlay.css" rel="stylesheet" type="text/css">
<section class="content">
    <form role="form" name="formPesanan" id="formPesanan" method="post">
        <?php if (isset($pesanan)): ?>
            <input type="hidden" name="id_pesanan" value="<?= $pesanan['ID']; ?>">
        <?php endif; ?>
        <div id="overlay">
            <div class="w-100 d-flex justify-content-center align-items-center">
                <div class="spinner"></div>
            </div>
        </div>
        <div class="card card-outline card-info">
            <div class="card-header">
                <h3 class="card-title">Tulis Resep Obat</h3>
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
                            <label for="kode_rm">PBF / Supplier</label>
                            <?= $lib->get_supplier(isset($pesanan) ? $pesanan['IDSUPPLIER'] : '', [], 1) ?>
                        </div>
                        <div class="my-3">
                            <label for="pasien">Tanggal Pemesanan Barang</label>
                            <?= text_date('tanggal', (isset($pesanan)) ? dateformatindo($pesanan['TANGGAL'], 71) : date('d-m-Y'), '20', 'required tgl-format', '[Tanggal Pemesanan Barang]') ?>
                        </div>
                        <div class="my-3">
                            <label for="pasien">Catatan</label>
                            <textarea id="catatan" class="form-control form-control-sm"
                                placeholder="Catatan"
                                name="catatan"><?= (isset($pesanan)) ? $pesanan['CATATAN'] : '' ?></textarea>
                        </div>
                    </div>
                </div>
                <table class="table table-bordered">
                    <td colspan="6">Barang / Obat / Infus</td>
                    <tr>
                        <td></td>
                        <td width="25%">Nama Barang / Obat / Cairan</td>
                        <td>Jumlah</td>
                        <td>Satuan</td>
                        <td>Keterangan</td>
                        <td>Aksi</td>
                    </tr>
                    <tbody id="medicineTable">
                        <?php if (empty($dataBarang)) { ?>
                            <tr class="items-barang">
                                <td class="row-number">1.</td>
                                <td><input type="text" id="barang_label1" class="barang form-control form-control-sm required"
                                        placeholder="Nama Barang / Obat / Infus" name="nama_barang[]" data-id="1">
                                    <input type="hidden" id="barang_value1" name="barang_id[]">
                                </td>
                                <td><input type="text" id="jumlah1" name="jumlah[]"
                                        class="form-control form-control-sm required angka"></td>
                                <input type="hidden" id="satuan_besar1" name="satuan_besar[]">
                                <input type="hidden" id="satuan_kecil1" name="satuan_kecil[]">
                                <input type="hidden" id="isi_satuan1" name="isi_satuan[]">
                                <td><select name="satuan_pesanan[]" id="satuan_pesanan1" class="form-control form-control-sm"></select></td>
                                <td><textarea class="form-control form-control-sm" name="keterangan[]" placeholder="Keterangan"></textarea></td>
                                <td class="text-center">
                                    <button class="btn btn-danger btn-sm remove-barang-row" type="button"><i class="fa fa-times"></i></button>
                                </td>
                            </tr>
                            <?php } else {
                            $rowCount = 1;
                            foreach ($dataBarang as $barang) {
                            ?>
                                <tr class="items-barang">
                                    <td class="row-number"><?= $rowCount; ?>. <input type="hidden" name="id_detail_pesanan[]"
                                            value="<?= $barang['ID'] ?>"></td>
                                    <td><input type="text" id="<?= 'barang_label' . $rowCount ?>"
                                            class="barang form-control form-control-sm required" placeholder="Nama Barang / Obat / Infus"
                                            name="nama_barang[]" data-id="<?= $rowCount ?>" value="<?= $barang['NAMA_BARANG'] ?>">
                                        <input type="hidden" id="<?= 'barang_value' . $rowCount ?>" name="barang_id[]"
                                            value="<?= $barang['ID_BARANG'] ?>">
                                    </td>
                                    <td><input type="text" id="jumlah<?= $rowCount ?>" name="jumlah[]"
                                            class="form-control form-control-sm required angka" value="<?= $helper->formatAngka($barang['JUMLAH'], 3) ?>"></td>
                                    <input type="hidden" id="satuan_besar<?= $rowCount ?>" name="satuan_besar[]" value="<?= $barang['SATUAN_BESAR'] ?>">
                                    <input type="hidden" id="satuan_kecil<?= $rowCount ?>" name="satuan_kecil[]" value="<?= $barang['SATUAN_KECIL'] ?>">
                                    <input type="hidden" id="isi_satuan<?= $rowCount ?>" name="isi_satuan[]" value="<?= $barang['ISI_SATUAN'] ?>">
                                    <td><select name="satuan_pesanan[]" id="satuan_pesanan<?= $rowCount ?>" class="form-control form-control-sm">
                                            <option value="1" <?= $barang['STATUS_SATUAN'] == '1' ? 'selected' : '' ?>><?= $barang['SATUAN_BESAR'] ?></option>
                                            <option value="0" <?= $barang['STATUS_SATUAN'] == '0' ? 'selected' : '' ?>><?= $barang['SATUAN_KECIL'] ?></option>
                                        </select></td>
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
                    <td colspan="6">
                        <button class="btn btn-primary btn-sm" type="button" id="addRow">Add</button>
                    </td>
                </table>
            </div>
        </div>
    </form>
</section>
<?= $this->endSection() ?>

<?= $this->section('add_script') ?>
<link href="<?= PLUGIN_URL ?>jquery-ui/jquery-ui-timepicker-addon.min.css" rel="stylesheet" type="text/css">
<script src="<?= PLUGIN_URL ?>jquery-ui/jquery-ui-timepicker-addon.min.js"></script>
<script src="<?= JS_URL ?>helper.farmasi.js"></script>
<script>
    $(document).ready(function() {
        initDatepicker();
        initObatAutocomplete('.barang', "<?= base_url('farmasilogistik/autocomplete_barang_supplier'); ?>", 1, function() {
            return $('#selsupplier').val();
        });
        initValidateForm({
            formSelector: '#formPesanan',
            btnSelector: '#save',
            submitUrl: '<?= base_url('farmasilogistik/simpan_pemesananbarang') ?>',
            redirectUrl: '<?= base_url('farmasilogistik/pemesananbarang') ?>',
            redirectAction: 'href',
            arrayFields: ['barang_id', 'nama_barang', 'jumlah', 'satuan_pesanan', 'satuan_besar', 'satuan_kecil', 'isi_satuan', 'keterangan'],
            jsonFieldName: 'detail_barang',
        });

        $(document).on("keyup", ".angka", function() {
            let val = $(this).val();
            let id = $(this).attr('id');
            val = val.replace(/,(?=.*,)/g, '');
            $(this).val(val);
            if (val.endsWith(',')) return;
            if (/,\d*0$/.test(val)) return;
            let raw = clearFormatAngka(val);
            $(this).val(formatAngka(raw, 3));
        });
        let rowCount = $('.items-barang').length;
        refreshBarangRows();
        $("#addRow").click(function() {
            rowCount++;
            let newRow = `
                <tr class="items-barang">
                    <td class="row-number">${rowCount}. <input type="hidden" name="id_detail_pesanan[]" value=""></td>
                    <td>
                        <input type="text" id="barang_label${rowCount}" class="barang form-control form-control-sm required" name="nama_barang[]" placeholder="Nama Barang / Obat / Infus" data-id="${rowCount}">
                        <input type="hidden" id="barang_value${rowCount}" name="barang_id[]">
                    </td>
                    <td><input type="text" id="jumlah${rowCount}" name="jumlah[]" class="form-control form-control-sm required angka"></td>
                    <input type="hidden" id="satuan_besar${rowCount}" name="satuan_besar[]">
                    <input type="hidden" id="satuan_kecil${rowCount}" name="satuan_kecil[]">
                    <input type="hidden" id="isi_satuan${rowCount}" name="isi_satuan[]">
                    <td><select name="satuan_pesanan[]" id="satuan_pesanan${rowCount}" class="form-control form-control-sm"></select></td>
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
        const rowCount = $('.items-barang').length;
        $('.items-barang').each(function(index) {
            const id = index + 1;
            const row = $(this);
            row.find('.row-number').contents().first()[0].textContent = id + '. ';
            row.find('input[name="nama_barang[]"]').attr('id', 'barang_label' + id).attr('data-id', id).data('id', id);
            row.find('input[name="barang_id[]"]').attr('id', 'barang_value' + id);
            row.find('input[name="jumlah[]"]').attr('id', 'jumlah' + id);
            row.find('input[name="satuan_besar[]"]').attr('id', 'satuan_besar' + id);
            row.find('input[name="satuan_kecil[]"]').attr('id', 'satuan_kecil' + id);
            row.find('input[name="isi_satuan[]"]').attr('id', 'isi_satuan' + id);
            row.find('select[name="satuan_pesanan[]"]').attr('id', 'satuan_pesanan' + id);
        });
        $('.remove-barang-row').prop('disabled', rowCount <= 1);
    }

    function setObatData(id, item, type) {
        $("#barang_value" + id).val(item.value);
        $("#barang_label" + id).val(item.label);
        $("#satuan_besar" + id).val(item.satuanbesar);
        $("#satuan_kecil" + id).val(item.satuan);
        $("#isi_satuan" + id).val(item.isi);
        $("#satuan_pesanan" + id).empty();
        $("#satuan_pesanan" + id).each(function() {
            $(this).append('<option value="1">' + item.satuanbesar + ' (' + item.isi + ' ' + item.satuan + ')</option>');
            $(this).append('<option value="0">' + item.satuan + '</option>');
        });
    }
</script>

<?= $this->endSection() ?>