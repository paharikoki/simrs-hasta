<?= $this->extend('tpl/main') ?>
<?= $this->section('content') ?>
<?php

use App\Helpers\BpjsHelper;
use App\Libraries\Lfarmasi;

$lib = new Lfarmasi();
$helper = new BpjsHelper();
?>
<section class="content">
    <form role="form" name="formPermintaan" id="formPermintaan" method="post">
        <?php if (isset($permintaan)): ?>
        <input type="hidden" name="id_permintaan" value="<?= $permintaan['ID']; ?>">
        <?php endif; ?>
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
                            <?= $lib->get_depo((isset($permintaan)) ? $permintaan['UNIT_ASAL'] : '', 'AND JENIS != "Gudang"', 'unitasal', 1) ?>
                        </div>
                        <div class="my-3">
                            <label>Unit Tujuan</label>
                            <?= $lib->get_depo((isset($permintaan)) ? $permintaan['UNIT_TUJUAN'] : '', 'AND JENIS = "Gudang"', 'unittujuan', 1) ?>
                        </div>
                        <div class="my-3">
                            <label>Tanggal Permintaan</label>
                            <?= text_date('tanggal', (isset($permintaan)) ? dateformatindo($permintaan['TANGGAL'], 71) : date('d-m-Y'), '20', 'required', '[Tanggal Permintaan]') ?>
                        </div>
                        <div class="my-3">
                            <label>Catatan</label>
                            <textarea id="catatan" class="form-control form-control-sm" placeholder="Catatan"
                                name="catatan"><?= (isset($permintaan)) ? $permintaan['CATATAN'] : '' ?></textarea>
                        </div>

                    </div>
                </div>

                <table class="table table-bordered">
                    <td colspan="6">Barang</td>
                    <tr>
                        <td></td>
                        <td width="25%">Nama Barang</td>
                        <td>Satuan</td>
                        <td>Stok</td>
                        <td>Jumlah Minta</td>
                        <td>Keterangan</td>
                    </tr>
                    <tbody id="medicineTable">
                        <?php if (empty($list_barang)) { ?>
                        <tr class="items-barang">
                            <td>1.</td>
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
                        </tr>
                        <?php } else {
                            $rowCount = 1;
                            foreach ($list_barang as $barang) {
                            ?>
                        <tr class="items-barang">
                            <td><?= $rowCount; ?>. <input type="hidden" name="id_permintaan_detail[]"
                                    value="<?= $barang['ID'] ?>"></td>
                            <td><input type="text" id="barang_label<?= $rowCount ?>"
                                    class="barang form-control form-control-sm required" placeholder="Nama barang"
                                    name="nama_barang[]" data-id="<?= $rowCount ?>" value="<?= $barang['NAMA_BARANG'] ?>">
                                <input type="hidden" id="barang_value<?= $rowCount ?>" name="barang_id[]" value="<?= $barang['ID_BARANG'] ?>">
                                <input type="hidden" id="harga_barang<?= $rowCount ?>" name="harga_barang[]" value="<?= $barang['HARGA_JUAL'] ?>">
                            </td>
                            <td><input type="text" id="satuan<?= $rowCount ?>" class="form-control form-control-sm" name="satuan[]" value="<?= $barang['SATUAN'] ?>" readonly></td>
                            <td><input type="number" id="stok<?= $rowCount ?>" class="form-control form-control-sm required" name="stok[]" value="<?= $helper->formatStok($barang['STOK']) ?>" readonly></td>
                            <td><input type="number" id="jumlah<?= $rowCount ?>" class="form-control form-control-sm required jumlah-minta" data.stok="<?= $barang['STOK'] ?>" name="jumlah[]" placeholder="Jumlah Minta" value="<?= $barang['JUMLAH_MINTA'] ?>"></td>
                            <td><textarea class="form-control form-control-sm" name="keterangan[]" placeholder="Keterangan"><?= $barang['KETERANGAN'] ?></textarea></td>
                        </tr>
                        <?php
                                $rowCount++;
                            }
                        } ?>
                    </tbody>
                    <td colspan="6">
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
<script>
$(document).ready(function() {
    $("#tanggal").datepicker({
        changeMonth: true,
        changeYear: true,
        dateFormat: "dd-mm-yy", 
        yearRange: "-1:+0",
        defaultDate: "+1w"
    });
    $(document).on("keyup", ".jumlah-minta", function() {
        let maxQty = parseInt($(this).data("stok")); // Jumlah maksimal yang diperbolehkan
        let enteredQty = parseInt($(this).val()) || 0; // Jumlah yang dimasukkan

        if (enteredQty > maxQty) {
            $(this).addClass("is-invalid"); // Tambahkan border merah
            $(this).val(''); // Reset input
        } else if (enteredQty < 0) {
            $(this).addClass("is-invalid"); // Tambahkan border merah
            $(this).val(0); // Reset ke 0 jika negatif
        } else {
            $(this).removeClass("is-invalid"); // Hapus border merah jika input valid
        }
    });
    $(".barang").autocomplete({
        source: function(request, response) {
            $.ajax({
                url: $('#unitasal').val() == '2' || $('#unitasal').val() == '8' ? "<?= base_url('farmasilogistik/autocomplete_obat'); ?>" : "<?= base_url('farmasilogistik/autocomplete_bmhp'); ?>", // Ganti dengan URL API yang sesuai
                dataType: "json",
                data: {
                    depo: $('#unittujuan').val(),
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
            const label = ui.item.label.split(' (')[0];
            $("#barang_value" + id).val(ui.item.value);
            $("#barang_label" + id).val(label);
            $("#satuan" + id).val(ui.item.satuan);
            $("#stok" + id).val(formatRupiah(ui.item.stock ?? 0, 3));
            $("#harga_barang" + id).val(ui.item.harga);
            $("#jumlah" + id).data("stok", ui.item.stock);
            return false;
        }
    });

    let rowCount = $('.items-barang').length;

    $("#addRow").click(function() {
        if (rowCount < 10) {
            rowCount++;
            let newRow = `
                        <tr class="items-barang">
                            <td>${rowCount}.</td>
                            <td>
                                <input type="text" id="barang_label${rowCount}" class="barang form-control form-control-sm required" name="nama_barang[]" placeholder="Nama barang" data-id="${rowCount}">
                                <input type="hidden" id="barang_value${rowCount}" name="barang_id[]">
                                <input type="hidden" id="harga_barang${rowCount}" name="harga_barang[]">
                            </td>
                            <td><input type="text" id="satuan${rowCount}" class="form-control form-control-sm" name="satuan[]" placeholder="Satuan" readonly></td>
                            <td><input type="number" id="stok${rowCount}" class="form-control form-control-sm required" name="stok[]" placeholder="Stok" readonly></td>
                            <td><input type="number" id="jumlah${rowCount}" class="form-control form-control-sm required jumlah-minta" data.stok="0" name="jumlah[]" placeholder="Jumlah Minta"></td>
                            <td><textarea class="form-control form-control-sm" name="keterangan[]" placeholder="Keterangan"></textarea></td>
                        </tr>
                    `;
            $("#medicineTable").append(newRow);

            $(document).on('input', `input[name="jml[]"], input[name="harga[]"]`, function() {
                calculateSubtotal();
            });

            $(".barang").autocomplete({
                source: function(request, response) {
                    $.ajax({
                        url: $('#unitasal').val() == '2' || $('#unitasal').val() == '8' ? "<?= base_url('farmasilogistik/autocomplete_obat'); ?>" : "<?= base_url('farmasilogistik/autocomplete_bmhp'); ?>", // Ganti dengan URL API yang sesuai
                        dataType: "json",
                        data: {
                            depo: $('#unittujuan').val(),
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
                    const label = ui.item.label.split(' (')[0];
                    $("#barang_value" + id).val(ui.item.value);
                    $("#barang_label" + id).val(label);
                    $("#satuan" + id).val(ui.item.satuan);
                    $("#stok" + id).val(formatRupiah(ui.item.stock ?? 0, 3));
                    $("#harga_barang" + id).val(ui.item.harga);
                    $("#jumlah" + id).data("stok", ui.item.stock);
                    return false;
                }
            });
        } else {
            alert("Maksimal 10 baris");
        }
    });

    $("#removeRow").click(function() {
        if (rowCount > 1) {
            $("#medicineTable tr:last").remove();
            rowCount--;
        } else {
            alert("Minimal 1 baris");
        }
    });

    function formatRupiah(angka, max = 2) {
        return new Intl.NumberFormat('id-ID', {
            minimumFractionDigits: 0,
            maximumFractionDigits: max
        }).format(angka);
    }

    $('#formPermintaan').validate({
        onkeyup:false,
        submitHandler: function(form) {
            var $this = $('button#save');
            $this.button('loading');
            $.ajax({
                url: '<?= base_url('farmasilogistik/simpan_pengajuan_barang') ?>',
                type: 'POST',
                data: $('form').serializeArray(),
                success:function(response) {
                    window.location.href = '<?= base_url('farmasilogistik/pengajuanpermintaanbarang') ?>';
                },
                error: function(xhr, status, error) {
                    let msg = xhr.responseJSON?.error || "Gagal Simpan Permintaan";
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