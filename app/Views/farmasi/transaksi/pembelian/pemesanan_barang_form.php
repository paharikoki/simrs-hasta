<?= $this->extend('tpl/main') ?>
<?= $this->section('content') ?>
<?php

use App\Helpers\BpjsHelper;

$lib = new App\Libraries\Lfarmasi();
$helper = new BpjsHelper()
?>
<section class="content">
    <form role="form" name="formPesanan" id="formPesanan" method="post">
        <?php if (isset($pesanan)): ?>
            <input type="hidden" name="id_pesanan" value="<?= $pesanan['ID']; ?>">
        <?php endif; ?>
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
                            <?= text_date('tanggal', (isset($pesanan)) ? dateformatindo($pesanan['TANGGAL'], 71) : date('d-m-Y'), '20', 'required', '[Tanggal Pemesanan Barang]') ?>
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
                    <td colspan="5">Barang / Obat / Infus</td>
                    <tr>
                        <td></td>
                        <td width="25%">Nama Barang / Obat / Cairan</td>
                        <td>Jumlah</td>
                        <td>Satuan</td>
                        <td>Keterangan</td>
                    </tr>
                    <tbody id="medicineTable">
                        <?php if (empty($dataBarang)) { ?>
                            <tr class="items-barang">
                                <td>1.</td>
                                <td><input type="text" id="barang_label1" class="barang form-control form-control-sm required"
                                        placeholder="Nama Barang / Obat / Infus" name="nama_barang[]" data-id="1">
                                    <input type="hidden" id="barang_value1" name="barang_id[]">
                                </td>
                                <td><input type="number" id="jumlah1" name="jumlah[]"
                                        class="form-control form-control-sm required"></td>
                                <input type="hidden" id="satuan_besar1" name="satuan_besar[]">
                                <input type="hidden" id="satuan_kecil1" name="satuan_kecil[]">
                                <input type="hidden" id="isi_satuan1" name="isi_satuan[]">
                                <td><select name="satuan_pesanan[]" id="satuan_pesanan1" class="form-control form-control-sm"></select></td>
                                <td><textarea class="form-control form-control-sm" name="keterangan[]" placeholder="Keterangan"></textarea></td>
                            </tr>
                            <?php } else {
                            $rowCount = 1;
                            foreach ($dataBarang as $barang) {
                            ?>
                                <tr class="items-barang">
                                    <td><?= $rowCount; ?>. <input type="hidden" name="id_detail_pesanan[]"
                                            value="<?= $barang['ID'] ?>"></td>
                                    <td><input type="text" id="<?= 'barang_label' . $rowCount ?>"
                                            class="barang form-control form-control-sm required" placeholder="Nama Barang / Obat / Infus"
                                            name="nama_barang[]" data-id="<?= $rowCount ?>" value="<?= $barang['NAMA_BARANG'] ?>">
                                        <input type="hidden" id="<?= 'barang_value' . $rowCount ?>" name="barang_id[]"
                                            value="<?= $barang['ID_BARANG'] ?>">
                                    </td>
                                    <td><input type="number" id="jumlah<?= $rowCount ?>" name="jumlah[]"
                                            class="form-control form-control-sm required" value="<?= $barang['JUMLAH'] ?>"></td>
                                    <input type="hidden" id="satuan_besar<?= $rowCount ?>" name="satuan_besar[]" value="<?= $barang['SATUAN_BESAR'] ?>">
                                    <input type="hidden" id="satuan_kecil<?= $rowCount ?>" name="satuan_kecil[]" value="<?= $barang['SATUAN_KECIL'] ?>">
                                    <input type="hidden" id="isi_satuan<?= $rowCount ?>" name="isi_satuan[]" value="<?= $barang['ISI_SATUAN'] ?>">
                                    <td><select name="satuan_pesanan[]" id="satuan_pesanan<?= $rowCount ?>" class="form-control form-control-sm">
                                        <option value="1" <?= $barang['STATUS_SATUAN'] == '1' ? 'selected' : '' ?>><?= $barang['SATUAN_BESAR'] ?></option>
                                        <option value="0" <?= $barang['STATUS_SATUAN'] == '0' ? 'selected' : '' ?>><?= $barang['SATUAN_KECIL'] ?></option>
                                    </select></td>
                                    <td><textarea class="form-control form-control-sm" name="keterangan[]" placeholder="Keterangan"><?= $barang['KETERANGAN'] ?></textarea></td>
                                </tr>
                        <?php
                                $rowCount++;
                            }
                        } ?>
                    </tbody>
                    <td colspan="8">
                        <button class="btn btn-primary btn-sm" type="button" id="addRow">Add</button>
                        <button class="btn btn-danger btn-sm" id="removeRow" type="button">Remove</button>
                    </td>
                </table>

            </div>
        </div>
    </form>
</section>
<?= $this->endSection() ?>

<?= $this->section('add_script') ?>
<link href="<?=PLUGIN_URL?>jquery-ui/jquery-ui-timepicker-addon.min.css" rel="stylesheet" type="text/css">
<script src="<?=PLUGIN_URL?>jquery-ui/jquery-ui-timepicker-addon.min.js"></script>
<script>
$(document).ready(function() {
    $("#tanggal").datepicker({
        changeMonth: true,
        changeYear: true,
        dateFormat: "dd-mm-yy", 
        yearRange: "-1:+0",
        defaultDate: "+1w"
    });
    $(".barang").autocomplete({
        source: function(request, response) {
            $.ajax({
                url: "<?= base_url('farmasilogistik/autocomplete_barang_supplier'); ?>", // Ganti dengan URL API yang sesuai
                dataType: "json",
                data: {
                    supplier: $('#selsupplier').val(),
                    query: request.term // Parameter yang dikirim ke server untuk pencarian
                },
                success: function(data) {
                    response(data); // Mengembalikan data ke fungsi autocomplete
                },
                error: function(xhr, status, error) {
                    console.log("Error: " + error);
                }
            });
        },
        minLength: 2, // Jumlah karakter minimal sebelum autocomplete dipicu
        select: function(event, ui) {
            let id = $(this).data('id');
            $("#barang_value" + id).val(ui.item.value);
            $("#barang_label" + id).val(ui.item.label);
            $("#satuan_besar" + id).val(ui.item.satuanbesar);
            $("#satuan_kecil" + id).val(ui.item.satuan);
            $("#isi_satuan" + id).val(ui.item.isi);
            $("#satuan_pesanan" + id).empty();
            $("#satuan_pesanan" + id).each(function() {
                $(this).append('<option value="1">'+ui.item.satuanbesar+'</option>');
                $(this).append('<option value="0">'+ui.item.satuan+'</option>');
            });
            return false;
        }
    });

    let rowCount = $('.items-barang').length;

    $("#addRow").click(function() {
        rowCount++;
        let newRow = `
                <tr class="items-barang">
                    <td>${rowCount}.</td>
                    <td>
                        <input type="text" id="barang_label${rowCount}" class="barang form-control form-control-sm required" name="nama_barang[]" placeholder="Nama Barang / Obat / Infus" data-id="${rowCount}">
                        <input type="hidden" id="barang_value${rowCount}" name="barang_id[]">
                    </td>
                    <td><input type="number" id="jumlah${rowCount}" name="jumlah[]" class="form-control form-control-sm required"></td>
                    <input type="hidden" id="satuan_besar${rowCount}" name="satuan_besar[]">
                    <input type="hidden" id="satuan_kecil${rowCount}" name="satuan_kecil[]">
                    <input type="hidden" id="isi_satuan${rowCount}" name="isi_satuan[]">
                    <td><select name="satuan_pesanan[]" id="satuan_pesanan${rowCount}" class="form-control form-control-sm"></select></td>
                    <td><textarea class="form-control form-control-sm" name="keterangan[]" placeholder="Keterangan"></textarea></td>
                </tr>
            `;
        $("#medicineTable").append(newRow);

        $(".barang").autocomplete({
            source: function(request, response) {
                $.ajax({
                    url: "<?= base_url('farmasilogistik/autocomplete_barang_supplier'); ?>", // Ganti dengan URL API yang sesuai
                    dataType: "json",
                    data: {
                        supplier: $('#selsupplier').val(),
                        query: request
                            .term // Parameter yang dikirim ke server untuk pencarian
                    },
                    success: function(data) {
                        response(
                            data
                        ); // Mengembalikan data ke fungsi autocomplete
                    },
                    error: function(xhr, status, error) {
                        console.log("Error: " + error);
                    }
                });
            },
            minLength: 2, // Jumlah karakter minimal sebelum autocomplete dipicu
            select: function(event, ui) {
                let id = $(this).data('id');
                $("#barang_value" + id).val(ui.item.value);
                $("#barang_label" + id).val(ui.item.label);
                $("#satuan_besar" + id).val(ui.item.satuanbesar);
                $("#satuan_kecil" + id).val(ui.item.satuan);
                $("#isi_satuan" + id).val(ui.item.isi);
                $("#satuan_pesanan" + id).empty();
                $("#satuan_pesanan" + id).each(function() {
                    $(this).append('<option value="1">'+ui.item.satuanbesar+'</option>');
                    $(this).append('<option value="0">'+ui.item.satuan+'</option>');
                });
                return false;
            }
        });
    });

    $("#removeRow").click(function() {
        if (rowCount > 1) {
            $("#medicineTable tr:last").remove();
            rowCount--;
        } else {
            alert("Minimal 1 baris");
        }
    });

    $('#formPesanan').validate({
        onkeyup:false,
        submitHandler: function(form) {
            var $this = $('button#save');
            $this.button('loading');
            $.ajax({
                url: '<?= base_url('farmasilogistik/simpan_pemesananbarang') ?>',
                type: 'POST',
                data: $('form').serializeArray(),
                dataType: 'json',
                success:function(response) {
                    toastr.success(response.message);
                    window.location.href = '<?= base_url('farmasilogistik/pemesananbarang') ?>';
                },
                error: function(xhr, status, error) {
                    let msg = xhr.responseJSON?.error || "Gagal Simpan Pemesanan Barang";
		            toastr.error(msg);
                },
            })
            return false;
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