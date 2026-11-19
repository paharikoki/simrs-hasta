<?php

use App\Models\Mapp;
use App\Models\Mrajal;
use App\Libraries\Lsimrs;
use App\Libraries\Lapp;

$this->request = \Config\Services::request();
$this->mapp = new Mapp();
$this->mrajal = new Mrajal();
$this->simrs = new Lsimrs();
$this->lapp = new Lapp();
?>
<?= $this->extend('tpl/main') ?>
<?= $this->section('content') ?>
<?php include(APPPATH . 'Views/farmasi/transaksi/inc.pasien_bar_rajal.php'); ?>
<section class="content">
    <form id="formAllObat">
        <input type="hidden" name="id_daftar" value="<?= $id_daftar; ?>" id="idxdaftar">
        <input type="hidden" name="id_pasien" value="<?= $id_pasien; ?>" id="idxpasien">
        <input type="hidden" name="id_billing_obat" value="<?= $id_billing_obat; ?>" id="id_billing_obat">
        <input type="hidden" name="statusID" id="statusId">
        <div class="card card-outline card-info">
            <div class="card-header">
                <h3 class="card-title">Penjualan Obat</h3>
                <div class="card-tools">
                    <button class="btn btn-primary" type="button" id="submitForm">Simpan</button>
                    <button class="btn btn-warning" type="button" id="finishForm">Final</button>
                    <button type="button" class="btn btn-tool btn-xs" data-card-widget="maximize">
                        <i class="fas fa-expand"></i>
                    </button>
                    <button type="button" class="btn btn-tool btn-xs" data-card-widget="collapse" title="Collapse">
                        <i class="fas fa-minus"></i>
                    </button>
                </div>
            </div>
            <div class="card-body">
                <!-- Obat  -->
                <table class="table table-bordered">
                    <td colspan="8">
                        Pemberian Obat / Infus <button class="btn btn-primary btn-sm" type="button"
                            id="addRow">Add</button>
                        <button class="btn btn-danger btn-sm" id="removeRow" type="button">Remove</button>
                    </td>
                    <tr>
                        <td></td>
                        <td>Nama Obat / Cairan</td>
                        <th>Batch</th>
                        <th>Sisa Stok</th>
                        <td>Jumlah</td>
                        <td>Harga</td>
                        <td>Diskon</td>
                        <td>Sub Total</td>
                        <td>TGL Expired</td>
                    </tr>
                    <tbody id="medicineTable">
                        <?php if (empty($list_obat)) { ?>
                            <tr class="items-obat">
                                <td>1.</td>
                                <td><input type="text" id="obat_label1" class="obat form-control form-control-sm required"
                                        placeholder="Nama Obat" name="nama_obat[]" data-id="1">
                                    <input type="hidden" id="obat_value1" name="obat_id[]">
                                </td>
                                <td>
                                    <select class="form-control form-control-sm required batch-select" name="batch[]">
                                        <option value="">Pilih Batch</option>
                                    </select>
                                </td>
                                <td></td>
                                <td><input type="number" class="form-control form-control-sm required" name="jml[]"></td>
                                <td><input type="number" class="form-control form-control-sm required" name="harga[]"></td>
                                <td><input type="date" class="form-control form-control-sm required" name="expired_date[]">
                                </td>
                            </tr>
                            <?php } else {
                            $rowCount = 1;
                            foreach ($list_obat as $obat) {
                            ?>
                                <tr class="items-obat">
                                    <td><?= $rowCount; ?>. <input type="hidden" name="id[]" value="<?= $obat['ID'] ?>"></td>
                                    <td><input type="text" id="obat_label<?= $rowCount ?>"
                                            class="obat form-control form-control-sm required" placeholder="Nama Obat"
                                            name="nama_obat[]" data-id="<?= $rowCount ?>" value="<?= $obat['NAMA_OBAT'] ?>">
                                        <input type="hidden" id="obat_value<?= $rowCount ?>" name="obat_id[]"
                                            value="<?= $obat['KODE_OBAT'] ?>">
                                    </td>
                                    <td>
                                        <select class="form-control form-control-sm batch-select" name="batch[]"
                                            id="batch<?= $rowCount ?>">
                                            <option value="">Pilih Batch</option>
                                            <?php
                                            $idObat = $obat['KODE_OBAT'] ?? '';
                                            $batchList = getBatchByIdObat($idObat);

                                            foreach ($batchList as $batch) {
                                                $isSelected = ($batch['NO_BATCH'] == $obat['BATCH']) ? 'selected' : '';
                                            ?>
                                                <option value='<?= $batch['NO_BATCH'] ?>' data-harga='<?= $batch['HARGA_JUAL'] ?>'
                                                    data-expired='<?= $batch['TGL_EXPIRED'] ?>' data-stok='<?= $batch['STOK'] ?>'
                                                    <?= $isSelected ?>>
                                                    <?= $batch['NO_BATCH'] ?>
                                                </option>
                                            <?php
                                            }
                                            ?>
                                        </select>
                                    </td>
                                    <td style="text-align: center;"><span class="sisa-stok"></span></td>
                                    <td><input type="number" class="form-control form-control-sm required" name="jml[]"
                                            value="<?= $obat['JUMLAH'] ?>"></td>
                                    <td><input type="number" class="form-control form-control-sm required" name="harga[]"
                                            value="<?= $obat['HARGA'] ?>"></td>
                                    <td><input type="number" class="form-control form-control-sm required" name="diskon[]"
                                            value="<?= $obat['DISKON'] ?>"></td>
                                    <td><input type="number" class="form-control form-control-sm required" name="total[]"
                                            value="<?= $obat['TOTAL'] ?>"></td>
                                    <td><input type="date" class="form-control form-control-sm required" name="expired_date[]"
                                            value="<?= $obat['EXPIRED_DATE'] ?>"></td>
                                </tr>
                        <?php
                                $rowCount++;
                            }
                        } ?>
                    </tbody>
                </table>


            </div>
        </div>
    </form>
</section>
<?= $this->endSection() ?>

<?= $this->section('add_script') ?>
<?= $js_notif ?>
<script type="text/javascript" src="<?= PLUGIN_URL ?>sweetalert2/sweetalert2.all.min.js"></script>
<script>
    $(function() {
        $(".obat").autocomplete({
            source: function(request, response) {
                $.ajax({
                    url: "<?= base_url('farmasilogistik/autocomplete_obat'); ?>",
                    dataType: "json",
                    data: {
                        query: request.term
                    },
                    success: function(data) {
                        response(data);
                    },
                    error: function(xhr, status, error) {
                        console.log("Error: " + error);
                    }
                });
            },
            minLength: 2,
            select: function(event, ui) {
                let id = $(this).data('id');
                let kodeObat = ui.item.value;
                $("#obat_value" + id).val(ui.item.value);
                $("#obat_label" + id).val(ui.item.label);

                $.ajax({
                    url: "<?= base_url('farmasilogistik/get_batch_by_obat'); ?>",
                    type: "POST",
                    dataType: "json",
                    data: {
                        kode_obat: kodeObat
                    },
                    success: function(response) {

                        let batchSelect = $("#batch" + id);
                        batchSelect.empty().append('<option value="">Pilih Batch</option>');

                        $.each(response, function(index, item) {
                            batchSelect.append(
                                `<option value="${item.NO_BATCH}" data-harga="${item.HARGA_JUAL}" data-expired="${item.TGL_EXPIRED}" data-stok="${item.STOK}">
                                ${item.NO_BATCH}
                            </option>`
                            );
                        });

                        batchSelect.trigger(
                            "change"); // Memicu perubahan agar harga & expired terupdate
                    },
                    error: function(xhr, status, error) {
                        console.log("Error: " + error);
                    }
                });

                return false;
            }
        });

        $(document).on('change', '.batch-select', function() {
            let row = $(this).closest('tr'); // Dapatkan row tempat batch dipilih
            let selectedOption = $(this).find('option:selected');

            let harga = selectedOption.data('harga') || 0;
            let expired = selectedOption.data('expired') || '';
            let stok = selectedOption.data('stok') || 0;

            row.find('input[name="harga[]"]').val(harga);
            row.find('input[name="expired_date[]"]').val(expired);
            row.find('.sisa-stok').text(stok);
        });

        $(document).on('keyup change', 'input[name="diskon[]"], input[name="jml[]"], input[name="harga[]"]',
            function() {
                const row = $(this).closest('tr'); // Ambil baris yang sedang aktif
                const jumlah = parseFloat(row.find('input[name="jml[]"]').val()) || 0;
                const harga = parseFloat(row.find('input[name="harga[]"]').val()) || 0;
                const diskon = parseFloat(row.find('input[name="diskon[]"]').val()) || 0;

                const total = (harga * jumlah) - diskon;

                row.find('input[name="total[]"]').val(total >= 0 ? total : 0);
            });

        let rowCount = $('.items-obat').length;
        $("#addRow").click(function() {
            if (rowCount < 10) {
                rowCount++;
                let newRow = `
                        <tr class="items-obat">
                            <td>${rowCount}.</td>
                            <td>
                                <input type="text" id="obat_label${rowCount}" class="obat form-control form-control-sm required" name="nama_obat[]" placeholder="Nama Obat" data-id="${rowCount}">
                                <input type="hidden" id="obat_value${rowCount}" name="obat_id[]">
                            </td>
                            <td>
                                <select class="form-control form-control-sm required batch-select" name="batch[]" id="batch${rowCount}">
                                    <option value="">Pilih Batch</option>
                                </select>
                            </td>
                            <td><span class="sisa-stok"></span></td>
                            <td><input type="text" class="form-control form-control-sm required" name="jml[]"></td>
                            <td><input type="number" class="form-control form-control-sm required" name="harga[]"></td>
                            <td><input type="number" class="form-control form-control-sm required" name="diskon[]"></td>
                            <td><input type="number" class="form-control form-control-sm required" name="total[]"></td>
                            <td><input type="date" class="form-control form-control-sm required" name="expired_date[]"></td>
                        </tr>
                    `;
                $("#medicineTable").append(newRow);

                $(".obat").autocomplete({
                    source: function(request, response) {
                        $.ajax({
                            url: "<?= base_url('farmasilogistik/autocomplete_obat'); ?>",
                            dataType: "json",
                            data: {
                                query: request
                                    .term
                            },
                            success: function(data) {
                                response(
                                    data
                                );
                            },
                            error: function(xhr, status, error) {
                                console.log("Error: " + error);
                            }
                        });
                    },
                    minLength: 2,
                    select: function(event, ui) {
                        let id = $(this).data('id');
                        let kodeObat = ui.item.value;
                        $("#obat_value" + id).val(ui.item.value);
                        $("#obat_label" + id).val(ui.item.label);

                        $.ajax({
                            url: "<?= base_url('farmasilogistik/get_batch_by_obat'); ?>",
                            type: "POST",
                            dataType: "json",
                            data: {
                                kode_obat: kodeObat
                            },
                            success: function(response) {

                                let batchSelect = $("#batch" + id);
                                batchSelect.empty().append(
                                    '<option value="">Pilih Batch</option>');

                                $.each(response, function(index, item) {
                                    batchSelect.append(
                                        `<option value="${item.NO_BATCH}" data-harga="${item.HARGA_JUAL}" data-expired="${item.TGL_EXPIRED}">
                                ${item.NO_BATCH}
                            </option>`
                                    );
                                });

                                batchSelect.trigger(
                                    "change"
                                ); // Memicu perubahan agar harga & expired terupdate
                            },
                            error: function(xhr, status, error) {
                                console.log("Error: " + error);
                            }
                        });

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

        $("#submitForm").click(function() {
            let formData = $("#formAllObat").serializeArray();

            $.ajax({
                type: "POST",
                url: "<?= base_url('farmasilogistik/update_penjualan_farmasi') ?>",
                data: formData,
                success: function(response) {
                    toastr.success('Simpan Data Sukses');
                    window.location.href =
                        '<?= base_url('farmasilogistik/penjualanobatrajal'); ?>';
                },
                error: function(xhr, status, error) {
                    alert("An error occurred: " + error);
                }
            });
        });

        $("#finishForm").click(function() {
            Swal.fire({
                title: "Do you want to save the changes?",
                showDenyButton: false,
                showCancelButton: true,
                confirmButtonText: "Save",
                denyButtonText: `Don't save`
            }).then((result) => {
                if (result.isConfirmed) {
                    $('#statusId').val('final');
                    let formData = $("#formAllObat").serializeArray();

                    $.ajax({
                        type: "POST",
                        url: "<?= base_url('farmasilogistik/update_penjualan_farmasi') ?>",
                        data: formData,
                        success: function(response) {
                            toastr.success('Simpan Data Sukses');
                            window.location.href =
                                '<?= base_url('farmasilogistik/penjualanobatrajal'); ?>';

                        },
                        error: function(xhr, status, error) {
                            alert("An error occurred: " + error);
                        }
                    });
                }
            });

        });

    });
</script>
<?= $this->endSection() ?>