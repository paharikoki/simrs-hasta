<?= $this->extend('tpl/main') ?>
<?= $this->section('content') ?>
<section class="content">
    <form id="formAllObat">
        <?php if (isset($mutasi)): ?>
            <input type="hidden" name="id_mutasi" value="<?= $mutasi['ID']; ?>">
        <?php endif; ?>
        <div class="card card-outline card-info">
            <div class="card-header">
                <h3 class="card-title">Mutasi Stok</h3>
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
                            <label for="kode_rm">Depo Asal</label>
                            <input type="text" id="depo_asal_label" class="form-control form-control-sm required"
                                placeholder="Nama Depo Asal" name="nama_depo_asal" autocomplete="off"
                                value="<?= (isset($mutasi)) ? $mutasi['NAMA_DEPO_ASAL'] : '' ?>">
                            <input type="hidden" id="depo_asal_value" name="id_asal_depo"
                                value="<?= (isset($mutasi)) ? $mutasi['ID_DEPO_ASAL'] : '' ?>">
                        </div>
                        <div class="my-3">
                            <label for="kode_rm">Depo Tujuan</label>
                            <input type="text" id="depo_tujuan_label" class="form-control form-control-sm required"
                                placeholder="Nama Depo Tujuan" name="nama_depo_tujuan" autocomplete="off"
                                value="<?= (isset($mutasi)) ? $mutasi['NAMA_DEPO_TUJUAN'] : '' ?>">
                            <input type="hidden" id="depo_tujuan_value" name="id_tujuan_depo"
                                value="<?= (isset($mutasi)) ? $mutasi['ID_DEPO_TUJUAN'] : '' ?>">
                        </div>
                        <div class="my-3">
                            <label for="pasien">Tanggal Mutasi</label>
                            <input id="tanggal" type="date" class="form-control form-control-sm required"
                                placeholder="Tanggal Opname" value="<?= (isset($mutasi)) ? $mutasi['TANGGAL'] : '' ?>"
                                name="tanggal_mutasi" />
                        </div>
                        <div class="my-3">
                            <label for="pasien">Keterangan</label>
                            <textarea id="keterangan" class="form-control form-control-sm required"
                                placeholder="Keterangan"
                                name="keterangan"><?= (isset($mutasi)) ? $mutasi['KETERANGAN'] : '' ?></textarea>
                        </div>

                    </div>
                </div>

                <table class="table table-bordered">
                    <td colspan="8">
                        Obat / Infus <button class="btn btn-primary btn-sm" type="button" id="addRow">Add</button>
                        <button class="btn btn-danger btn-sm" id="removeRow" type="button">Remove</button>
                    </td>
                    <tr>
                        <td></td>
                        <td>Nama Obat / Cairan</td>
                        <td>Satuan</td>
                        <td>Batch</td>
                        <td>Harga</td>
                        <td>Sisa Stok</td>
                        <td>Jumlah Mutasi</td>
                        <td>Expired</td>
                    </tr>
                    <tbody id="medicineTable">
                        <?php if (empty($dataObat)) { ?>
                            <tr class="items-obat">
                                <td>1.</td>
                                <td><input type="text" id="obat_label1" class="obat form-control form-control-sm required"
                                        placeholder="Nama Obat" name="nama_obat[]" data-id="1">
                                    <input type="hidden" id="obat_value1" name="obat_id[]">
                                </td>
                                <td>
                                    <p id="satuan1"></p>
                                    <input type="hidden" id="satuan_id1" name="satuan_id[]">
                                </td>
                                <td><select id="batch1" class="form-control form-control-sm required" name="batch[]">
                                        <option value="">Batch</option>
                                    </select></td>
                                <td><input type="number" id="harga1" name="harga"
                                        class="form-control form-control-sm required" readonly></td>
                                <td><input type="number" id="jumlah_obat1" name="jumlah[]"
                                        class="form-control form-control-sm required" readonly></td>
                                <td><input type="number" id="jumlah_mutasi1" name="jumlah_mutasi[]"
                                        class="form-control form-control-sm required"></td>
                                <td><input type="date" class="form-control form-control-sm required" id="expired1"
                                        name="expired[]" readonly></td>
                            </tr>
                            <?php } else {
                            $rowCount = 1;
                            foreach ($dataObat as $obat) {
                            ?>
                                <tr class="items-obat">
                                    <td><?= $rowCount; ?>. <input type="hidden" name="id_detail_opname[]"
                                            value="<?= $obat['ID'] ?>"></td>
                                    <td><input type="text" id="<?= 'obat_label' . $rowCount ?>"
                                            class="obat form-control form-control-sm required" placeholder="Nama Obat"
                                            name="nama_obat[]" data-id="1" value="<?= $obat['NAMA_OBAT'] ?>">
                                        <input type="hidden" id="<?= 'obat_value' . $rowCount ?>" name="obat_id[]"
                                            value="<?= $obat['ID_OBAT'] ?>">
                                    </td>
                                    <td>
                                        <select id="<?= 'batch' . $rowCount ?>" id="obat_value<?= $obat['ID']; ?>"
                                            class="form-control form-control-sm required" name="batch[]">
                                            <?php
                                            $listBatch = getDetailObat($obat['ID_OBAT']);
                                            foreach ($listBatch as $row) {
                                                $selected = ($obat['BATCH'] == $row['NO_BATCH']) ? 'selected' : '';
                                                echo "<option value='" . $row['ID'] . "' " . $selected . ">" . $row['NO_BATCH'] . "</option>";
                                            }
                                            ?>
                                        </select>
                                    </td>
                                    <td><input type="number" id="<?= 'jumlah_obat' . $rowCount ?>" name="jumlah[]"
                                            class="form-control form-control-sm required" value="<?= $obat['JUMLAH'] ?>"
                                            readonly></td>
                                    <td><input type="number" id="<?= 'jumlah_mutasi' . $rowCount ?>" name="jumlah_mutasi[]"
                                            class="form-control form-control-sm required" value="<?= $obat['JUMLAH_MUTASI'] ?>">
                                    </td>
                                    <td><input type="text" id="<?= 'expired' . $rowCount ?>"
                                            class="form-control form-control-sm required" name="expired[]"
                                            value="<?= $obat['EXPIRED_DATE'] ?>" readonly></td>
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
            $(".items-obat").each(function() {
                const $row = $(this);
                const jumlah = parseFloat($row.find('input[name="jml[]"]').val()) || 0;
                const harga = parseFloat($row.find('input[name="harga[]"]').val()) || 0;
                const subtotal = jumlah * harga;
                $row.find('input[name="subtotal[]"]').val(subtotal.toFixed(
                    2)); // Set subtotal with 2 decimal points
            });
        }

        function getDetailObat(noid, id_obat, id_detail_obat = '') {
            $.ajax({
                url: "<?= base_url('farmasilogistik/get_obat_batch'); ?>",
                dataType: "json",
                type: "GET",
                data: {
                    id_obat: id_obat,
                    id_detail_obat: id_detail_obat,
                },
                success: function(data) {
                    let batchSelect = $("#batch" + noid);
                    batchSelect.empty();

                    data.forEach(function(item) {
                        if (data.length == 1) {
                            console.log(item);
                            $('#jumlah_obat' + noid).val(item.STOK);
                            $('#expired' + noid).val(item.TGL_EXPIRED);
                            $('#harga' + noid).val(item.HARGA_JUAL);
                            $('#satuan' + noid).text(item.NAMA_SATUAN);
                            $('#satuan_id' + noid).val(item.SATUAN);
                        }
                        batchSelect.append(new Option(item.NO_BATCH, item.ID));
                    });
                },
                error: function(xhr, status, error) {
                    console.log("Error: " + error);
                }
            });
        }

        $(document).on('input', 'input[name="jml[]"], input[name="harga[]"]', function() {
            calculateSubtotal();
        });

        $("#depo_asal_label").autocomplete({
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
            minLength: 2, // Jumlah karakter minimal sebelum autocomplete dipicu
            select: function(event, ui) {
                $("#depo_asal_label").val(ui.item.label);
                $("#depo_asal_value").val(ui.item.value);
                return false;
            }
        });

        $("#depo_tujuan_label").autocomplete({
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
            minLength: 2, // Jumlah karakter minimal sebelum autocomplete dipicu
            select: function(event, ui) {
                $("#depo_tujuan_label").val(ui.item.label);
                $("#depo_tujuan_value").val(ui.item.value);
                return false;
            }
        });

        $(".obat").autocomplete({
            source: function(request, response) {
                $.ajax({
                    url: "<?= base_url('farmasilogistik/autocomplete_obat'); ?>", // Ganti dengan URL API yang sesuai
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
                const label = ui.item.label.split(' (');
                $("#obat_value" + id).val(ui.item.value);
                $("#obat_label" + id).val(label[0]);
                getDetailObat(id, ui.item.value);
                return false;
            }
        });

        $('#batch1').on('change', function() {
            const id = 1;
            const id_obat = $("#obat_value" + id).val();
            const id_detail_obat = $(this).val();
            getDetailObat(id, id_obat, id_detail_obat);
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
                                    <p id="satuan${rowCount}"></p>
                                    <input type="hidden" id="satuan_id${rowCount}" name="satuan_id[]">
                            </td>
                            <td>
                                    <select id="batch${rowCount}" class="form-control form-control-sm required" name="batch[]">
                                        <option value="">Batch</option>
                                    </select>
                            </td>
                            <td><input type="number" class="form-control form-control-sm required" id="harga${rowCount}" name="harga[]" readonly></td>
                            <td><input type="number" class="form-control form-control-sm required" id="jumlah_obat${rowCount}" name="jumlah[]" readonly></td>
                            <td><input type="number" class="form-control form-control-sm required" id="jumlah_mutasi${rowCount}" name="jumlah_mutasi[]"></td>
                            <td><input type="date" class="form-control form-control-sm required" id="expired1" name="expired[]" readonly></td>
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
                url: "<?= base_url('farmasilogistik/simpan_mutasi_stok') ?>",
                data: formData,
                success: function(response) {
                    toastr.success('Simpan Data Sukses');
                    window.location.href =
                        '<?= base_url('farmasilogistik/mutasistokfarmasi'); ?>';
                },
                error: function(xhr, status, error) {
                    alert("An error occurred: " + error);
                }
            });
        });

    });
</script>

<?= $this->endSection() ?>