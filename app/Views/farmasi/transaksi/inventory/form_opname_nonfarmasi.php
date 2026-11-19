<?= $this->extend('tpl/main') ?>
<?= $this->section('content') ?>
<section class="content">
    <form id="formAllbarang">
        <?php if (isset($opname)): ?>
        <input type="hidden" name="id_opname" value="<?= $opname['ID']; ?>">
        <?php endif; ?>
        <div class="card card-outline card-info">
            <div class="card-header">
                <h3 class="card-title">Barang Non Farmasi</h3>
                <div class="card-tools">
                    <button class="btn btn-primary" type="button" id="submitForm">Simpan</button>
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
                            <input type="text" id="depo_label" class="form-control form-control-sm required"
                                placeholder="Nama Depo" name="nama_depo"
                                value="<?= (isset($opname)) ? $opname['NAMA_DEPO'] : '' ?>">
                            <input type="hidden" id="depo_value" name="id_depo"
                                value="<?= (isset($opname)) ? $opname['ID_DEPO'] : '' ?>">
                        </div>
                        <div class="my-3">
                            <label for="pasien">Tanggal Opname</label>
                            <input id="keterangan" type="date" class="form-control form-control-sm required"
                                placeholder="Tanggal Opname"
                                value="<?= (isset($opname)) ? $opname['TANGGAL_OPNAME'] : '' ?>"
                                name="tanggal_opname" />
                        </div>
                        <div class="my-3">
                            <label for="pasien">Keterangan</label>
                            <textarea id="keterangan" class="form-control form-control-sm required"
                                placeholder="Keterangan"
                                name="keterangan"><?= (isset($opname)) ? $opname['KETERANGAN'] : '' ?></textarea>
                        </div>

                    </div>
                </div>

                <table class="table table-bordered">
                    <td colspan="8">
                        Barang <button class="btn btn-primary btn-sm" type="button" id="addRow">Add</button>
                        <button class="btn btn-danger btn-sm" id="removeRow" type="button">Remove</button>
                    </td>
                    <tr>
                        <td></td>
                        <td>Nama Barang</td>
                        <td>Jumlah</td>
                        <td>Jumlah Aktual</td>
                    </tr>
                    <tbody id="medicineTable">
                        <?php if (empty($dataBarang)) { ?>
                        <tr class="items-barang">
                            <td>1.</td>
                            <td><input type="text" id="barang_label1"
                                    class="barang form-control form-control-sm required" placeholder="Nama barang"
                                    name="nama_barang[]" data-id="1">
                                <input type="hidden" id="barang_value1" name="barang_id[]">
                            </td>
                            <td><input type="number" id="jumlah_barang1" name="jumlah[]"
                                    class="form-control form-control-sm required" readonly></td>
                            <td><input type="number" id="jumlah_aktual1" name="jumlah_aktual[]"
                                    class="form-control form-control-sm required"></td>
                        </tr>
                        <?php } else {
                            $rowCount = 1;
                            foreach ($dataBarang as $barang) {
                            ?>
                        <tr class="items-barang">
                            <td><?= $rowCount; ?>. <input type="hidden" name="id_detail_opname[]"
                                    value="<?= $barang['ID'] ?>"></td>
                            <td><input type="text" id="<?= 'barang_label' . $rowCount ?>"
                                    class="barang form-control form-control-sm required" placeholder="Nama barang"
                                    name="nama_barang[]" data-id="1" value="<?= $barang['NAMA_BARANG'] ?>">
                                <input type="hidden" id="<?= 'barang_value' . $rowCount ?>" name="barang_id[]"
                                    value="<?= $barang['ID_BARANG'] ?>">
                            </td>
                            <td><input type="number" id="<?= 'jumlah_barang' . $rowCount ?>" name="jumlah[]"
                                    class="form-control form-control-sm required" value="<?= $barang['STOK_SISTEM'] ?>"
                                    readonly></td>
                            <td><input type="number" id="<?= 'jumlah_aktual' . $rowCount ?>" name="jumlah_aktual[]"
                                    class="form-control form-control-sm required" value="<?= $barang['STOK_AKTUAL'] ?>">
                            </td>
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
<script>
$(function() {

    function calculateSubtotal() {
        $(".items-barang").each(function() {
            const $row = $(this);
            const jumlah = parseFloat($row.find('input[name="jml[]"]').val()) || 0;
            const harga = parseFloat($row.find('input[name="harga[]"]').val()) || 0;
            const subtotal = jumlah * harga;
            $row.find('input[name="subtotal[]"]').val(subtotal.toFixed(
                2)); // Set subtotal with 2 decimal points
        });
    }

    function getDetailBarang(id, idBarang) {

        if (idBarang) {
            $.ajax({
                url: "<?= base_url('farmasilogistik/getStokBarang'); ?>" + '/' + idBarang,
                type: 'GET',
                dataType: 'json',
                success: function(response) {
                    console.log(id, response[0].TOTAL);
                    $('#jumlah_barang' + id).val(response[0].TOTAL);
                },
                error: function() {

                }
            });
        } else {
            $('#stokBarangResult').html('');
        }
    }

    $(document).on('input', 'input[name="jml[]"], input[name="harga[]"]', function() {
        calculateSubtotal();
    });

    $("#depo_label").autocomplete({
        source: function(request, response) {
            $.ajax({
                url: "<?= base_url('farmasilogistik/autocomplete_depo'); ?>",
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
            $("#depo_label").val(ui.item.label);
            $("#depo_value").val(ui.item.value);
            return false;
        }
    });

    $(".barang").autocomplete({
        source: function(request, response) {
            $.ajax({
                url: "<?= base_url('farmasilogistik/autocomplete_barang'); ?>", // Ganti dengan URL API yang sesuai
                dataType: "json",
                data: {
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
            getDetailBarang(id, ui.item.value);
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
                            </td>
                            <td><input type="number" id="jumlah_barang${rowCount}" class="form-control form-control-sm required" name="jumlah[]" readonly></td>
                            <td><input type="number" class="form-control form-control-sm required" name="jumlah_aktual[]"></td>
                        </tr>
                    `;
            $("#medicineTable").append(newRow);

            $(document).on('input', `input[name="jml[]"], input[name="harga[]"]`, function() {
                calculateSubtotal();
            });

            $(".barang").autocomplete({
                source: function(request, response) {
                    $.ajax({
                        url: "<?= base_url('farmasilogistik/autocomplete_barang'); ?>",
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
                    $("#barang_value" + id).val(ui.item.value);
                    $("#barang_label" + id).val(ui.item.label);
                    getDetailBarang(id, ui.item.value);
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
        let formData = $("#formAllbarang").serializeArray();

        $.ajax({
            type: "POST",
            url: "<?= base_url('farmasilogistik/simpan_opname_nonfarmasi') ?>",
            data: formData,
            success: function(response) {
                toastr.success('Simpan Data Sukses');
                window.location.href =
                    '<?= base_url('farmasilogistik/opname_nonfarmasi'); ?>';
            },
            error: function(xhr, status, error) {
                alert("An error occurred: " + error);
            }
        });
    });

});
</script>

<?= $this->endSection() ?>