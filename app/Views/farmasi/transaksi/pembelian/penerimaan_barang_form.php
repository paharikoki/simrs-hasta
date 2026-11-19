<?= $this->extend('tpl/main') ?>
<?= $this->section('content') ?>
<?php

use App\Helpers\BpjsHelper;

$lib = new App\Libraries\Lfarmasi();
$helper = new BpjsHelper()
?>
<section class="content">
    <form role="form" name="formTerima" id="formTerima" method="post">
        <?php if (isset($faktur)): ?>
            <input type="hidden" name="id_terima" value="<?= $faktur['ID']; ?>">
        <?php endif; ?>
        <div class="card card-outline card-info">
            <div class="card-header">
                <h3 class="card-title">Tulis Resep Obat</h3>
                <div class="card-tools">
                    <button id="save" type="submit" class="btn btn-sm btn-primary" name="save" value="save"><i class="fa fa-save"></i> Submit Faktur </button>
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
                    <div class="col-md-6">
                        <div class="my-3">
                            <label>PBF / Supplier</label>
                            <?= $helper->text_readonly('supplier', isset($faktur) ? $faktur['SUPPLIER'] : '', '50', 'required', '[PBF / Supplier]') ?>
                            <?= hidden_('id_supplier', isset($faktur) ? $faktur['IDSUPPLIER'] : '') ?>
                            <?= hidden_('detail', '') ?>
                        </div>
                        <div class="my-3">
                            <label>Tanggal Penerimaan Barang</label>
                            <?= text_date('tgl_terima', date('d-m-Y'), '20', 'required', '[Tanggal Penerimaan Barang]') ?>
                        </div>
                        <div class="my-3 row">
                            <div class="col-md-6">
                            <label>Cara Bayar</label>
                            <?= $helper->select_keyval('cara_bayar', '1', $helper->cara_bayar_supplier(), 'required', 'Cara Bayar') ?>
                            </div>
                            <div class="col-md-6">
                            <label>Jatuh Tempo (Hari)</label>
                            <?= text_number('jatuh_tempo', '30', '20', 'required', '[Jatuh Tempo]') ?>
                            </div>
                        </div>
                        <div class="my-3">
                            <label>Gudang Tujuan</label>
                            <?= $lib->get_depo('', 'AND JENIS="Gudang"', 'depo') ?>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-6">
                        <div class="my-3">
                            <label>Nomor Faktur</label>
                            <?= text_('no_faktur', '', '50', 'required', '[Nomor Faktur]') ?>
                        </div>
                        <div class="my-3">
                            <label>Tanggal Faktur</label>
                            <?= text_date('tgl_faktur', date('d-m-Y'), '20', 'required', '[Tanggal Faktur]') ?>
                        </div>
                        <div class="my-3">
                            <label>Tanggal Jatuh Tempo</label>
                            <?= text_date('tgl_tempo', date('d-m-Y', strtotime('+30 day')), '20', 'required', '[Tanggal Jatuh Tempo]') ?>
                        </div>
                        <div class="my-3">
                            <label>Catatan</label>
                            <textarea id="catatan" class="form-control form-control-sm" placeholder="Catatan" name="catatan"></textarea>
                        </div>
                    </div>
                </div>

                <table class="table table-bordered mb-3 text-bold">
                    <tr>
                        <td class="bg-danger">Gross</td>
                        <td class="bg-danger">Diskon</td>
                        <td class="bg-danger">Sub Total</td>
                        <td class="bg-danger">PPN</td>
                        <td class="bg-danger">Jumlah Tagihan</td>
                    </tr>
                    <tr>
                        <td><input type="text" name="head_total" id="head_total" value="0" class="form-control form-control-sm text-bold" readonly></td>
                        <td><input type="text" name="head_diskon_total" id="head_diskon_total" value="0" class="form-control form-control-sm text-bold" readonly></td>
                        <td><input type="text" name="head_after_diskon_total" id="head_after_diskon_total" value="0" class="form-control form-control-sm text-bold" readonly></td>
                        <td><input type="text" name="head_ppn_total" id="head_ppn_total" value="0" class="form-control form-control-sm text-bold" readonly></td>
                        <td><input type="text" name="head_tagihan" id="head_tagihan" value="0" class="form-control form-control-sm text-bold" readonly></td>
                    </tr>
                </table>
                <?= hidden_('barangCount', count($dataBarang)) ?>
                <table class="table table-bordered">
                    <td colspan="8" class="bg-info">Barang / Obat / Infus</td>
                    <tbody id="medicineTable">
                        <?php $rowCount = 1;
                        foreach ($dataBarang as $barang) { ?>
                            <tr class="items-barang">
                                <td>
                                    <?= $rowCount; ?>. <br>
                                    <button class="btn btn-primary btn-sm" type="button" id="addRow<?= $rowCount ?>" data-id="<?= $rowCount ?>"><i class="fa fa-plus"></i></button>
                                    <input type="hidden" name="id_detail[]" id="id_detail<?= $rowCount ?>" value="<?= $barang['ID'] ?>">
                                </td>
                                <td>
                                    <table class="table table-bordered">
                                        <thead>
                                            <td>Nama Barang / Obat / Cairan</td>
                                            <td>Jumlah Pesanan</td>
                                            <td>Jumlah Diterima</td>
                                            <td>No Batch</td>
                                            <td>Expired Date</td>
                                            <td>Keterangan</td>
                                        </thead>
                                        <tbody>
                                            <td><input type="text" class="barang form-control form-control-sm" name="nama_barang[]" id="nama_barang<?= $rowCount ?>" value="<?= $barang['NAMA_BARANG'] ?>" readonly>
                                                <input type="hidden" name="id_barang[]" id="id_barang<?= $rowCount ?>" value="<?= $barang['ID_BARANG'] ?>">
                                            </td>
                                            <td>
                                                <input type="text" name="jumlah[]" class="form-control form-control-sm" value="<?= $barang['JUMLAH_PESANAN'] . ' ' . $barang['SATUAN_PESANAN'] ?>" readonly>
                                                <input type="hidden" name="jumlah_pesanan[]" id="jumlah_pesanan<?= $rowCount ?>" value="<?= $barang['JUMLAH_PESANAN'] ?>">
                                                <input type="hidden" name="satuan_pesanan[]" id="satuan_pesanan<?= $rowCount ?>" value="<?= $barang['SATUAN_PESANAN'] ?>">
                                                <input type="hidden" name="satuan_besar[]" id="satuan_besar<?= $rowCount ?>" value="<?= $barang['SATUAN_BESAR'] ?>">
                                                <input type="hidden" name="satuan_kecil[]" id="satuan_kecil<?= $rowCount ?>" value="<?= $barang['SATUAN_KECIL'] ?>">
                                                <input type="hidden" name="isi_satuan[]" id="isi_satuan<?= $rowCount ?>" value="<?= $barang['ISI_SATUAN'] ?>">
                                                <input type="hidden" name="status_satuan[]" id="status_satuan<?= $rowCount ?>" value="<?= $barang['STATUS_SATUAN'] ?>">
                                            </td>
                                            <td><input type="number" name="jml_terima[]" id="jml_terima<?= $rowCount ?>" class="form-control form-control-sm hitung" placeholder="Jumlah Terima" data-id="<?= $rowCount ?>" data-detail="<?= $barang['ID'] ?>"></td>
                                            <td><input type="text" name="no_batch[]" class="form-control form-control-sm" placeholder="Nomor Batch"></td>
                                            <td>
                                                <div class="input-group ">
                                                    <input type="text" name="expired[]" id="expired<?= $rowCount ?>" class="form-control form-control-sm" placeholder="Expired Date" value="<?= date('d-m-Y') ?>" data-toggle="tooltip" data-placement="top"/>
                                                    <label class="input-group-append btn btn-sm btn-light" for="expired" style="margin-bottom:0px;">
                                                        <span class="fa fa-calendar" style="padding-top:2px;"></span>
                                                    </label>
                                                </div>
                                            </td>
                                            <td><textarea class="form-control form-control-sm" name="keterangan[]" placeholder="Keterangan"><?= $barang['KETERANGAN'] ?></textarea></td>
                                        </tbody>
                                    </table>
                                    <table class="table table-bordered">
                                        <thead>
                                            <td>Satuan Terima<span> (Isi : <?= $barang['ISI_SATUAN'] ?>)</span></td>
                                            <td>Harga</td>
                                            <td>HNA</td>
                                            <td>HNA Besar</td>
                                            <td>Diskon (%)</td>
                                            <td>Margin (%)</td>
                                            <td>PPN (%)</td>
                                        </thead>
                                        <tbody>
                                            <td>
                                                <select name="satuan_terima[]" id="satuan_terima<?= $rowCount ?>" class="form-control form-control-sm hitung" data-id="<?= $rowCount ?>">
                                                    <option value="1" <?= $barang['STATUS_SATUAN'] == '1' ? 'selected' : '' ?>><?= $barang['SATUAN_BESAR'] ?> (Besar)</option>
                                                    <option value="0" <?= $barang['STATUS_SATUAN'] == '0' ? 'selected' : '' ?>><?= $barang['SATUAN_KECIL'] ?> (Kecil)</option>
                                                </select>
                                            </td>
                                            <td>
                                                <input type="number" class="form-control form-control-sm hitung" name="harga[]" placeholder="[HARGA]" id="harga<?= $rowCount ?>" data-id="<?= $rowCount ?>">
                                            </td>
                                            <td>
                                                <input type="text" class="form-control form-control-sm" name="hna[]" placeholder="[HNA]" id="hna<?= $rowCount ?>" readonly>
                                            </td>
                                            <td>
                                                <input type="text" class="form-control form-control-sm" name="hna_besar[]" placeholder="[HNA Besar]" id="hna_besar<?= $rowCount ?>" readonly>
                                            </td>
                                            <td>
                                                <input type="number" class="form-control form-control-sm hitung" name="diskon[]" placeholder="[Diskon (%)]" value="0" id="diskon<?= $rowCount ?>" data-id="<?= $rowCount ?>">
                                            </td>
                                            <td>
                                                <input type="number" class="form-control form-control-sm hitung" name="margin[]" placeholder="[Margin (%)]" value="30" id="margin<?= $rowCount ?>" data-id="<?= $rowCount ?>">
                                            </td>
                                            <td>
                                                <input type="number" class="form-control form-control-sm" name="ppn[]" placeholder="[PPN (%)]" id="ppn<?= $rowCount ?>" value="<?= ppn() ?>" readonly>
                                            </td>
                                        </tbody>
                                    </table>
                                    <table class="table table-bordered text-bold">
                                        <thead>
                                            <td class="bg-warning">Gross (Rp)</td>
                                            <td class="bg-warning">Diskon (Rp)</td>
                                            <td class="bg-warning">Sub Total (Rp)</td>
                                            <td class="bg-warning">PPN (Rp)</td>
                                            <td class="bg-warning">Total (Rp)</td>
                                        </thead>
                                        <tbody>
                                            <td><input type="text" class="form-control form-control-sm text-bold" placeholder="[Gross]" name="sub_total[]" id="sub_total<?= $rowCount ?>" readonly></td>
                                            <td><input type="text" class="form-control form-control-sm text-bold" placeholder="[Diskon]" name="diskon_total[]" id="diskon_total<?= $rowCount ?>" readonly></td>
                                            <td><input type="text" class="form-control form-control-sm text-bold" placeholder="[Sub Total]" name="after_diskon_total[]" id="after_diskon_total<?= $rowCount ?>" readonly></td>
                                            <td><input type="text" class="form-control form-control-sm text-bold" placeholder="[PPN]" name="ppn_total[]" id="ppn_total<?= $rowCount ?>" readonly></td>
                                            <td><input type="text" class="form-control form-control-sm text-bold" placeholder="[Total]" name="total[]" id="total<?= $rowCount ?>" readonly></td>
                                            <input type="hidden" name="jual_harga[]" id="jual_harga<?= $rowCount ?>">
                                            <input type="hidden" name="qty[]" id="qty<?= $rowCount ?>">
                                            <input type="hidden" name="hpp[]" id="hpp<?= $rowCount ?>">
                                        </tbody>
                                    </table>
                                </td>
                            </tr>
                        <?php $rowCount++; } ?>
                    </tbody>
                    <td colspan="8">
                        <button class="btn btn-danger btn-sm" id="removeRow" type="button">Remove</button>
                    </td>
                </table>

            </div>
        </div>
    </form>
</section>
<?= $this->endSection() ?>

<?= $this->section('add_script') ?>
<script type="text/javascript" src="<?= PLUGIN_URL ?>sweetalert2/sweetalert2.all.min.js"></script>
<link href="<?=PLUGIN_URL?>jquery-ui/jquery-ui-timepicker-addon.min.css" rel="stylesheet" type="text/css">
<script src="<?=PLUGIN_URL?>jquery-ui/jquery-ui-timepicker-addon.min.js"></script>
<script>
$(document).ready(function() {
    let rowCount = $('.items-barang').length;
    $("button[id^='addRow']").click(function() {
        let id = $(this).data('id');
        rowCount++;
        let newRow = `
            <tr class="items-barang">
                <td>
                    ${rowCount}.
                    <input type="hidden" name="id_detail[]" value="${$('#id_detail' + id).val()}">
                </td>
                <td>
                    <table class="table table-bordered">
                        <thead>
                            <td>Nama Barang / Obat / Cairan</td>
                            <td>Jumlah Pesanan</td>
                            <td>Jumlah Diterima</td>
                            <td>No Batch</td>
                            <td>Expired Date</td>
                            <td>Keterangan</td>
                        </thead>
                        <tbody>
                            <td><input type="text" class="barang form-control form-control-sm" name="nama_barang[]" value="${$('#nama_barang' + id).val()}" readonly>
                                <input type="hidden" name="id_barang[]" value="${$('#id_barang' + id).val()}">
                            </td>
                            <td>
                                <input type="text" name="jumlah[]" class="form-control form-control-sm" value="${$('#jumlah_pesanan' + id).val()} ${$('#satuan_pesanan' + id).val()}" readonly>
                                <input type="hidden" name="jumlah_pesanan[]" id="jumlah_pesanan${rowCount}" value="${$('#jumlah_pesanan' + id).val()}">
                                <input type="hidden" name="satuan_pesanan[]" value="${$('#satuan_pesanan' + id).val()}">
                                <input type="hidden" name="satuan_besar[]" value="${$('#satuan_besar' + id).val()}">
                                <input type="hidden" name="satuan_kecil[]" value="${$('#satuan_kecil' + id).val()}">
                                <input type="hidden" name="isi_satuan[]" id="isi_satuan${rowCount}" value="${$('#isi_satuan' + id).val()}">
                                <input type="hidden" name="status_satuan[]" id="status_satuan${rowCount}" value="${$('#status_satuan' + id).val()}">
                            </td>
                            <td><input type="number" name="jml_terima[]" id="jml_terima${rowCount}" class="form-control form-control-sm hitung" placeholder="Jumlah Terima" data-id="${rowCount}" data-detail="${$('#id_barang' + id).val()}"></td>
                            <td><input type="text" name="no_batch[]" class="form-control form-control-sm" placeholder="Nomor Batch"></td>
                            <td>
                                <div class="input-group ">
                                    <input type="text" name="expired[]" class="form-control form-control-sm" placeholder="Expired Date" value="${$('#expired' + id).val()}" data-toggle="tooltip" data-placement="top"/>
                                    <label class="input-group-append btn btn-sm btn-light" for="expired" style="margin-bottom:0px;">
                                        <span class="fa fa-calendar" style="padding-top:2px;"></span>
                                    </label>
                                </div>
                            </td>
                            <td><textarea class="form-control form-control-sm" name="keterangan[]" placeholder="Keterangan"></textarea></td>
                        </tbody>
                    </table>
                    <table class="table table-bordered">
                        <thead>
                            <td>Satuan Terima<span> (Isi : ${$('#isi_satuan' + id).val()})</span></td>
                            <td>Harga</td>
                            <td>HNA</td>
                            <td>HNA Besar</td>
                            <td>Diskon (%)</td>
                            <td>Margin (%)</td>
                            <td>PPN (%)</td>
                        </thead>
                        <tbody>
                            <td>
                                <select name="satuan_terima[]" id="satuan_terima${rowCount}" class="form-control form-control-sm hitung" data-id="${rowCount}">
                                    <option value="1" ${$('#status_satuan' + id).val() == '1' ? 'selected' : ''}>${$('#satuan_besar' + id).val()} (Besar)</option>
                                    <option value="0" ${$('#status_satuan' + id).val() == '0' ? 'selected' : ''}>${$('#satuan_kecil' + id).val()} (Kecil)</option>
                                </select>
                            </td>
                            <td>
                                <input type="number" class="form-control form-control-sm hitung" name="harga[]" placeholder="[HARGA]" id="harga${rowCount}" data-id="${rowCount}">
                            </td>
                            <td>
                                <input type="text" class="form-control form-control-sm" name="hna[]" placeholder="[HNA]" id="hna${rowCount}" readonly>
                            </td>
                            <td>
                                <input type="text" class="form-control form-control-sm" name="hna_besar[]" placeholder="[HNA Besar]" id="hna_besar${rowCount}" readonly>
                            </td>
                            <td>
                                <input type="number" class="form-control form-control-sm hitung" name="diskon[]" placeholder="[Diskon (%)]" value="${$('#diskon' + id).val()}" id="diskon${rowCount}" data-id="${rowCount}">
                            </td>
                            <td>
                                <input type="number" class="form-control form-control-sm hitung" name="margin[]" placeholder="[Margin (%)]" value="${$('#margin' + id).val()}" id="margin${rowCount}" data-id="${rowCount}">
                            </td>
                            <td>
                                <input type="number" class="form-control form-control-sm" name="ppn[]" placeholder="[PPN (%)]" id="ppn${rowCount}" value="${$('#ppn' + id).val()}" readonly>
                            </td>
                        </tbody>
                    </table>
                    <table class="table table-bordered text-bold">
                        <thead>
                            <td class="bg-warning">Gross (Rp)</td>
                            <td class="bg-warning">Diskon (Rp)</td>
                            <td class="bg-warning">Sub Total (Rp)</td>
                            <td class="bg-warning">PPN (Rp)</td>
                            <td class="bg-warning">Total (Rp)</td>
                        </thead>
                        <tbody>
                            <td><input type="text" class="form-control form-control-sm text-bold" placeholder="[Gross]" name="sub_total[]" id="sub_total${rowCount}" readonly></td>
                            <td><input type="text" class="form-control form-control-sm text-bold" placeholder="[Diskon]" name="diskon_total[]" id="diskon_total${rowCount}" readonly></td>
                            <td><input type="text" class="form-control form-control-sm text-bold" placeholder="[Sub Total]" name="after_diskon_total[]" id="after_diskon_total${rowCount}" readonly></td>
                            <td><input type="text" class="form-control form-control-sm text-bold" placeholder="[PPN]" name="ppn_total[]" id="ppn_total${rowCount}" readonly></td>
                            <td><input type="text" class="form-control form-control-sm text-bold" placeholder="[Total]" name="total[]" id="total${rowCount}" readonly></td>
                            <input type="hidden" name="jual_harga[]" id="jual_harga${rowCount}">
                            <input type="hidden" name="qty[]" id="qty${rowCount}">
                            <input type="hidden" name="hpp[]" id="hpp${rowCount}">
                        </tbody>
                    </table>
                </td>
            </tr>
        `;
        $("#medicineTable").append(newRow);
        $("input[name^='expired']").datepicker({
            changeMonth: true,
            changeYear: true,
            dateFormat: "dd-mm-yy", 
            yearRange: "-1:+5",
            defaultDate: "+1w",
            minDate: 0
        });
    });
    $("#removeRow").click(function() {
        let barangCount = parseInt($('#barangCount').val());
        if (rowCount > barangCount) {
            $("#medicineTable tr.items-barang:last").remove();
            rowCount--;
            hitung(rowCount);
        } else {
            alert("Minimal " + barangCount + " baris");
        }
    });
    $("#tgl_terima, #tgl_faktur, #tgl_tempo").datepicker({
        changeMonth: true,
        changeYear: true,
        dateFormat: "dd-mm-yy", 
        yearRange: "-1:+0",
        defaultDate: "+1w"
    });
    $("input[name^='expired']").datepicker({
        changeMonth: true,
        changeYear: true,
        dateFormat: "dd-mm-yy", 
        yearRange: "-1:+5",
        defaultDate: "+1w",
        minDate: 0
    });
    $(document).on("keyup", ".hitung", function() {
        let id = parseInt($(this).data("id"));
        hitung(id);
        // terima_cek(id);
    });
    $(document).on('change', '[id^="satuan_terima"]', function() {
        let id = $(this).data('id');
        hitung(id);
        // terima_cek(id);
    });
    function roundUpToHundred(angka) {
        return Math.ceil(angka / 100) * 100;
    }
    function hitung(id) {
        const jumlah_terima = parseInt($('#jml_terima' + id).val());
        const satuan_terima = parseInt($('#satuan_terima' + id).val());
        const isi_satuan = parseInt($('#isi_satuan' + id).val());
        const harga = parseInt($('#harga' + id).val());
        const diskon = parseInt($('#diskon' + id).val());
        const margin = parseInt($('#margin' + id).val());
        const ppn = parseInt($('#ppn' + id).val());
        let hna = harga || 0;
        let hna_besar = (hna * isi_satuan) || 0;
        let qty = jumlah_terima || 0;
        if(satuan_terima == 1) {
            hna_besar = harga || 0;
            hna = (hna_besar / isi_satuan) || 0;
            qty = (jumlah_terima * isi_satuan) || 0;
        }
        const sub_total = (jumlah_terima * harga) || 0;
        const total_diskon = (sub_total * diskon / 100) || 0;
        const total_setelah_diskon = (sub_total - total_diskon) || 0;
        const total_ppn = (total_setelah_diskon * ppn / 100) || 0;
        const total = (sub_total - total_diskon + total_ppn) || 0;

        let hpp = hna;
        hpp = hpp - (hpp * (diskon/100));
        hpp = hpp + (hpp * (ppn/100));
        let jual = hna;
        jual = jual + (jual * (ppn/100));
        jual = jual + (jual * (margin/100));
        const harga_jual = roundUpToHundred(jual);
        
        $('#hna' + id).val(hna);
        $('#hna_besar' + id).val(hna_besar);
        $('#sub_total' + id).val(formatRupiah(sub_total));
        $('#diskon_total' + id).val(formatRupiah(total_diskon));
        $('#after_diskon_total' + id).val(formatRupiah(total_setelah_diskon));
        $('#ppn_total' + id).val(formatRupiah(total_ppn));
        $('#total' + id).val(formatRupiah(total));
        $('#jual_harga' + id).val(harga_jual);
        $('#qty' + id).val(qty);
        $('#hpp' + id).val(hpp);

        const sub_total_all = sumInputs('input[name^="sub_total"]:not([name="total"])');
        const total_diskon_all = sumInputs('input[name^="diskon_total"]:not([name="head_diskon_total"])');
        const total_setelah_diskon_all = sumInputs('input[name^="after_diskon_total"]:not([name="head_after_diskon_total"])');
        const total_ppn_all = sumInputs('input[name^="ppn_total"]:not([name="head_ppn_total"])');
        const total_all = sumInputs('input[name^="total"]:not([name="sub_total"])');
        console.log(sub_total_all, total_diskon_all, total_setelah_diskon_all, total_ppn_all, total_all);

        $('#head_total').val(formatRupiah(sub_total_all));
        $('#head_diskon_total').val(formatRupiah(total_diskon_all));
        $('#head_after_diskon_total').val(formatRupiah(total_setelah_diskon_all));
        $('#head_ppn_total').val(formatRupiah(total_ppn_all));
        $('#head_tagihan').val(formatRupiah(total_all));
    }
    function sumInputs(selector) {
        let total = 0;
        $(selector).each(function() {
            const value = Number($(this).val().replace(/\./g, '').replace(',', '.')) || 0;
            total += value;
        });
        return total;
    }
    function formatRupiah(angka) {
        return new Intl.NumberFormat('id-ID', {
            minimumFractionDigits: 0,
            maximumFractionDigits: 2
        }).format(angka);
    }
    function terima_cek(id) {
        let isi_satuan = parseInt($('#isi_satuan' + id).val());
        let satuan_terima = $('#satuan_terima' + id).val() || 1;
        let status_satuan = $('#status_satuan' + id).val() || 1;
        let jumlah = parseInt($('#jumlah_pesanan' + id).val()) || 0;
        let maxQty = satuan_terima == status_satuan ? jumlah : (satuan_terima == 0 ? jumlah * isi_satuan : parseInt(isi_satuan / jumlah));
        let enteredQty = parseInt($('#jml_terima' + id).val()) || 0;

        if (enteredQty > maxQty) {
            $('#jml_terima' + id).addClass("is-invalid"); // Tambahkan border merah
            $('#jml_terima' + id).val(''); // Reset input
        } else if (enteredQty < 0) {
            $('#jml_terima' + id).addClass("is-invalid"); // Tambahkan border merah
            $('#jml_terima' + id).val(0); // Reset ke 0 jika negatif
        } else {
            $('#jml_terima' + id).removeClass("is-invalid"); // Hapus border merah jika input valid
        }
    }
    $('#formTerima').validate({
        onkeyup:false,
        submitHandler: function(form) {
            var $this = $('button#save');
            $this.button('loading');
            let detail = [];
            $('input[name^="jml_terima"]').each(function() {
                const val = parseFloat($(this).val());
                if (!isNaN(val) && val > 0) {
                    const iddetail = $(this).data('detail');
                    detail.push(iddetail);
                }
            });
            $('#detail').val(detail.join('#'));

            Swal.fire({
                title: "Apa anda yakin submit faktur ini?",
                showDenyButton: false,
                showCancelButton: true,
                confirmButtonText: "Save",
                denyButtonText: `Don't save`
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: '<?= base_url('farmasilogistik/simpan_penerimaanbarang') ?>',
                        type: 'POST',
                        data: $('form').serializeArray(),
                        dataType: 'json',
                        success:function(response) {
                            toastr.success(response.message);
                            window.location.href = '<?= base_url('farmasilogistik/penerimaanbarang') ?>';
                        },
                        error: function(xhr, status, error) {
                            let msg = xhr.responseJSON?.error || "Gagal Simpan Penerimaan Barang";
                            toastr.error(msg);
                        },
                    });
                    return false;
                }
            });
        },
        errorElement: 'span',
        errorPlacement: function (error, element) {
            error.addClass('invalid-feedback');
            element.closest('.form-group').append(error);
        },
        highlight: function (element, errorClass, validClass) {
            $(element).addClass('is-invalid');
        },
        unhighlight: function (element, errorClass, validClass) {
            $(element).removeClass('is-invalid');
        }
    });
});
</script>

<?= $this->endSection() ?>