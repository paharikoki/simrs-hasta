<?= $this->extend('tpl/main') ?>
<?= $this->section('content') ?>
<?php

use App\Helpers\BpjsHelper;

$lib = new App\Libraries\Lfarmasi();
$helper = new BpjsHelper()
?>
<section class="content">
    <form role="form" name="formOpname" id="formOpname" method="post">
        <?php if (isset($opname)): ?>
            <input type="hidden" name="id_opname" value="<?= $opname['ID']; ?>">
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
                            <label for="kode_rm">Depo / Gudang</label>
                            <?= $lib->list_depo_farmasi(isset($opname) ? $opname['IDDEPO'] : 2, 1) ?>
                        </div>
                        <div class="my-3">
                            <label for="pasien">Tanggal Opname</label>
                            <?= text_date('tanggal_opname', (isset($opname)) ? dateformatindo($opname['TANGGAL_OPNAME'], 71) : date('d-m-Y'), '20', 'required', '[Tanggal Opname]') ?>
                        </div>
                        <div class="my-3">
                            <label for="pasien">Keterangan</label>
                            <textarea id="keterangan" class="form-control form-control-sm"
                                placeholder="Keterangan"
                                name="keterangan"><?= (isset($opname)) ? $opname['KETERANGAN'] : '' ?></textarea>
                        </div>

                    </div>
                </div>

                <table class="table table-bordered">
                    <td colspan="8">Obat / Infus</td>
                    <tr>
                        <td></td>
                        <td width="25%">Nama Obat / Cairan</td>
                        <td>Batch</td>
                        <td>Stok Sistem</td>
                        <td>Stok Fisik</td>
                        <td>Expired</td>
                        <td>Alasan</td>
                    </tr>
                    <tbody id="medicineTable">
                        <?php if (empty($dataObat)) { ?>
                            <tr class="items-obat">
                                <td>1.</td>
                                <td><input type="text" id="obat_label1" class="obat form-control form-control-sm required"
                                        placeholder="Nama Obat" name="nama_obat[]" data-id="1">
                                    <input type="hidden" id="obat_value1" name="obat_id[]">
                                    <input type="hidden" id="hpp1" name="hpp[]">
                                </td>
                                <td><input type="text" id="batch1" name="batch[]"
                                        class="form-control form-control-sm required" readonly>
                                    <input type="hidden" id="batch_id1" name="batch_id[]"></td>
                                <td><input type="number" id="jumlah_obat1" name="jumlah[]"
                                        class="form-control form-control-sm required" readonly></td>
                                <td><input type="number" id="jumlah_aktual1" name="jumlah_aktual[]"
                                        class="form-control form-control-sm required"></td>
                                <td><input type="date" class="form-control form-control-sm required" id="expired1"
                                        name="expired[]" readonly></td>
                                <td><select name="alasan[]" id="alasan1" class="form-control form-control-sm">
                                        <option value="">[Pilih Alasan]</option>
                                        <?php foreach ($lib->get_status_mutasi(['KATEGORI' => 'Penyesuaian']) as $index => $alasan) { ?>
                                            <option value="<?= $index ?>" <?php if ($index == '12') { ?> selected <?php } ?>><?= $alasan ?></option>
                                        <?php } ?>
                                    </select></td>
                            </tr>
                            <?php } else {
                            $rowCount = 1;
                            $idObatNow = 0;
                            foreach ($dataObat as $obat) {
                            $batch = $obat['KODE'] . '' . (str_pad($obat['NO'], 7, "0", STR_PAD_LEFT));
                            ?>
                                <tr class="items-obat">
                                    <td><?= $rowCount; ?>. <input type="hidden" name="id_detail_opname[]"
                                            value="<?= $obat['ID'] ?>"></td>
                                    <td>
                                        <?php if ($obat['ID_OBAT'] != $idObatNow) {
                                            $idObatNow = $obat['ID_OBAT']; ?>
                                            <input type="text" id="<?= 'obat_label' . $rowCount ?>"
                                            class="obat form-control form-control-sm required" placeholder="Nama Obat"
                                            name="nama_obat[]" data-id="<?= $rowCount ?>" value="<?= $obat['NAMA_OBAT'] ?>">
                                        <?php } else { ?>
                                            <input type="hidden" id="<?= 'obat_label' . $rowCount ?>" name="nama_obat[]"
                                            data-id="<?= $rowCount ?>" value="<?= $obat['NAMA_OBAT'] ?>">
                                        <?php } ?>
                                        <input type="hidden" id="<?= 'obat_value' . $rowCount ?>" name="obat_id[]"
                                            value="<?= $obat['ID_OBAT'] ?>">
                                        <input type="hidden" id="<?= 'hpp' . $rowCount ?>" name="hpp[]"
                                            value="<?= $obat['HPP'] ?>">
                                    </td>
                                    <td><input type="text" id="<?= 'batch' . $rowCount ?>" name="batch[]"
                                            class="form-control form-control-sm required" value="<?= $batch ?>"
                                            readonly>
                                        <input type="hidden" id="<?= 'batch_id' . $rowCount ?>" name="batch_id[]"
                                            value="<?= $obat['KODE_BATCH'] ?>"></td>
                                    <td><input type="number" id="<?= 'jumlah_obat' . $rowCount ?>" name="jumlah[]"
                                            class="form-control form-control-sm required" value="<?= $obat['STOK_SISTEM'] ?>"
                                            readonly></td>
                                    <td><input type="number" id="<?= 'jumlah_aktual' . $rowCount ?>" name="jumlah_aktual[]"
                                            class="form-control form-control-sm required" value="<?= $obat['STOK_AKTUAL'] ?>">
                                    </td>
                                    <td><input type="date" id="<?= 'expired' . $rowCount ?>"
                                            class="form-control form-control-sm required" name="expired[]"
                                            value="<?= $obat['EXPIRED_DATE'] ?>" readonly></td>
                                    <td><select name="alasan[]" id="alasan1" class="form-control form-control-sm">
                                            <option value="">[Pilih Alasan]</option>
                                            <?php foreach ($lib->get_status_mutasi(['KATEGORI' => 'Penyesuaian']) as $index => $alasan) { ?>
                                                <option value="<?= $index ?>" <?php if ($obat['STATUS_MUTASI'] == $index) { ?> selected <?php } ?>><?= $alasan ?></option>
                                            <?php } ?>
                                        </select></td>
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
    $("#tanggal_opname").datepicker({
        changeMonth: true,
        changeYear: true,
        dateFormat: "dd-mm-yy", 
        yearRange: "-1:+0",
        defaultDate: "+1w"
    });
    $(function() {
        function calculateSubtotal() {
            $(".items-obat").each(function() {
                const $row = $(this);
                const jumlah = parseFloat($row.find('input[name="jml[]"]').val()) || 0;
                const harga = parseFloat($row.find('input[name="harga[]"]').val()) || 0;
                const subtotal = jumlah * harga;
                $row.find('input[name="subtotal[]"]').val(subtotal.toFixed(
                    2)); // Set subtotal with 2 decimal points
            });
        }

        let rowCount = $('.items-obat').length;

        function getDetailObat(noid, id_obat, id_detail_obat = '') {
            $.ajax({
                url: "<?= base_url('farmasilogistik/get_obat_batch'); ?>",
                dataType: "json",
                type: "GET",
                data: {
                    id_obat: id_obat,
                    id_detail_obat: id_detail_obat,
                    depo: $('#seldepo').val()
                },
                success: function(data) {
                    index = 0;
                    data.forEach(function(item) {
                        let noBatch = item.KODE_BATCH + String(item.NO_BATCH).padStart(7, "0");
                        if (index == 0) {
                            console.log(item);
                            $('#batch' + noid).val(noBatch);
                            $('#batch_id' + noid).val(item.ID);
                            $('#jumlah_obat' + noid).val(formatRupiah(item.STOK, 3));
                            $('#hpp' + noid).val(item.HPP);
                            $('#expired' + noid).val(item.TGL_EXPIRED);
                            if(item.TGL_EXPIRED < moment().format('YYYY-MM-DD')) {
                                $('#jumlah_aktual' + noid).val(item.STOK);
                                $('#alasan' + noid).val('9');
                            }
                        } else {
                            rowBatch(id_obat, item.BARANG_PROD, noBatch, item.ID, item.STOK, item.TGL_EXPIRED, item.HPP);
                        }
                        index++;
                    });
                },
                error: function(xhr, status, error) {
                    console.log("Error: " + error);
                }
            });
        }

        function rowBatch(idObat, namaObat, noBatch, idBatch, stok, expired, hpp) {
            rowCount++;
            let alasan = 12;
            if (moment(expired).isBefore(moment(), 'day')) alasan = '9';
            let alasanArr = <?= json_encode($lib->get_status_mutasi(['KATEGORI' => 'Penyesuaian'])) ?>;
            let alasanOption = `
                <select name="alasan[]" id="alasan${rowCount}" class="form-control form-control-sm">
                    <option value="">[Pilih Alasan]</option>
                    ${Object.entries(alasanArr).map(([key, value]) => `
                        <option value="${key}" ${alasan == key ? 'selected' : ''}>
                            ${value}
                        </option>
                    `).join('')}
                </select>
            `;
            let aktual = expired < moment().format('YYYY-MM-DD') ? '0' : '';
            let newRow = `
                    <tr class="items-obat">
                        <td>${rowCount}.</td>
                        <td>
                            <input type="hidden" id="obat_label${rowCount}" name="nama_obat[]" value="${namaObat}" data-id="${rowCount}">
                            <input type="hidden" id="obat_value${rowCount}" name="obat_id[]" value="${idObat}">
                            <input type="hidden" id="hpp${rowCount}" name="hpp[]" value="${hpp}">
                        </td>
                        <td>
                            <input type="text" class="form-control form-control-sm required" name="batch[]" id="batch${rowCount}" readonly value="${noBatch}">
                            <input type="hidden" id="batch_id${rowCount}" name="batch_id[]" value="${idBatch}">
                        </td>
                        <td><input type="number" class="form-control form-control-sm required" name="jumlah[]" id="jumlah_obat${rowCount}" readonly value="${formatRupiah(stok, 3)}"></td>
                        <td><input type="text" class="form-control form-control-sm required" name="jumlah_aktual[]" id="jumlah_aktual${rowCount}" value="${aktual}"></td>
                        <td><input type="date" class="form-control form-control-sm required" name="expired[]" id="expired${rowCount}" readonly value="${expired}"></td>
                        <td>${alasanOption}</td>
                    </tr>
                `;
            $("#medicineTable").append(newRow);
        }

        $(document).on('input', 'input[name="jml[]"], input[name="harga[]"]', function() {
            calculateSubtotal();
        });

        $(".obat").autocomplete({
            source: function(request, response) {
                $.ajax({
                    url: "<?= base_url('farmasilogistik/autocomplete_obat'); ?>", // Ganti dengan URL API yang sesuai
                    dataType: "json",
                    data: {
                        depo: $('#seldepo').val(),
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
                const label = ui.item.label.split(' (');
                $("#obat_value" + id).val(ui.item.value);
                $("#obat_label" + id).val(label[0]);
                getDetailObat(id, ui.item.value);
                return false;
            }
        });

        $("#addRow").click(function() {
            rowCount++;
            let alasanArr = <?= json_encode($lib->get_status_mutasi(['KATEGORI' => 'Penyesuaian'])) ?>;
            let alasanOption = `
                <select name="alasan[]" id="alasan${rowCount}" class="form-control form-control-sm">
                    <option value="">[Pilih Alasan]</option>
                    ${Object.entries(alasanArr).map(([key, value]) => `
                        <option value="${key}" ${key == '12' ? 'selected' : ''}>
                            ${value}
                        </option>
                    `).join('')}
                </select>
            `;
            let newRow = `
                    <tr class="items-obat">
                        <td>${rowCount}.</td>
                        <td>
                            <input type="text" id="obat_label${rowCount}" class="obat form-control form-control-sm required" name="nama_obat[]" placeholder="Nama Obat" data-id="${rowCount}">
                            <input type="hidden" id="obat_value${rowCount}" name="obat_id[]">
                            <input type="hidden" id="hpp${rowCount}" name="hpp[]">
                        </td>
                        <td>
                            <input type="text" class="form-control form-control-sm required" name="batch[]" id="batch${rowCount}" readonly>
                            <input type="hidden" id="batch_id${rowCount}" name="batch_id[]">
                        </td>
                        <td><input type="number" class="form-control form-control-sm required" name="jumlah[]" id="jumlah_obat${rowCount}" readonly></td>
                        <td><input type="text" class="form-control form-control-sm required" name="jumlah_aktual[]" id="jumlah_aktual${rowCount}"></td>
                        <td><input type="date" class="form-control form-control-sm required" name="expired[]" id="expired${rowCount}" readonly></td>
                        <td>${alasanOption}</td>
                    </tr>
                `;
            $("#medicineTable").append(newRow);

            $(document).on('input', `input[name="jml[]"], input[name="harga[]"]`, function() {
                calculateSubtotal();
            });

            $(".obat").autocomplete({
                source: function(request, response) {
                    $.ajax({
                        url: "<?= base_url('farmasilogistik/autocomplete_obat'); ?>", // Ganti dengan URL API yang sesuai
                        dataType: "json",
                        data: {
                            depo: $('#seldepo').val(),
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
                    const label = ui.item.label.split(' (');
                    $("#obat_value" + id).val(ui.item.value);
                    $("#obat_label" + id).val(label[0]);
                    getDetailObat(id, ui.item.value);
                    return false;
                }
            });
        });

        $("#removeRow").click(function() {
            if (rowCount > 1) {
                let id = $("#obat_value" + rowCount).val();
                while (rowCount > 0) {
                    if($("#obat_value" + rowCount).val() != id) break;
                    if (rowCount > 1) {
                        $("#medicineTable tr:last").remove();
                        rowCount--;
                    } else {
                        $("#obat_label" + rowCount).val("");
                        $("#obat_value" + rowCount).val("");
                        $("#batch" + rowCount).val("");
                        $("#produsen" + rowCount).val("");
                        $("#jumlah_obat" + rowCount).val("");
                        $("#jumlah_aktual" + rowCount).val("");
                        $("#expired" + rowCount).val("");
                        break;
                    }
                }
            } else {
                $("#obat_label" + rowCount).val("");
                $("#obat_value" + rowCount).val("");
                $("#batch" + rowCount).val("");
                $("#produsen" + rowCount).val("");
                $("#jumlah_obat" + rowCount).val("");
                $("#jumlah_aktual" + rowCount).val("");
                $("#expired" + rowCount).val("");
                alert("Minimal 1 baris");
            }
        });

        function formatRupiah(angka, max = 2) {
            return new Intl.NumberFormat('id-ID', {
                minimumFractionDigits: 0,
                maximumFractionDigits: max
            }).format(angka);
        }

        $('#formOpname').validate({
            onkeyup:false,
            submitHandler: function(form) {
                var $this = $('button#save');
                $this.button('loading');
                $.ajax({
                    url: '<?= base_url('farmasilogistik/simpan_opname_farmasi') ?>',
                    type: 'POST',
                    data: $('form').serializeArray(),
                    success:function(response) {
                        window.location.href = '<?= base_url('farmasilogistik/opname_farmasi') ?>';
                    },
                    error: function() {
                        toastr.error('Gagal Simpan Data');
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