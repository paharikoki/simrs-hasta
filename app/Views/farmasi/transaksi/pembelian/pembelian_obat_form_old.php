<?= $this->extend('tpl/main') ?>
<?= $this->section('content') ?>
<section class="content">
    <form id="formAllObat">
        <?php if (isset($pembelian)): ?>
            <input type="hidden" name="id_pembelian" value="<?= $pembelian['ID']; ?>">
            <input type="hidden" name="status_transaksi" id="status_transaksi" value="<?= $pembelian['STATUS']; ?>">
        <?php endif; ?>
        <div class="card card-outline card-info">
            <div class="card-header">
                <h3 class="card-title">Tulis Resep Obat</h3>
                <div class="card-tools">
                    <button class="btn btn-primary" type="button" id="submitForm">Simpan</button>
                    <button class="btn btn-warning" type="button" id="finishForm">Terima Barang</button>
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
                        <!-- Field Nama Supplier -->
                        <div class="my-1">
                            <label for="kode_rm">Nama Supplier</label>
                            <input type="text" id="supplier_label" class="form-control form-control-sm required"
                                placeholder="Nama Supplier" name="nama_supplier"
                                value="<?= (isset($pembelian)) ? $pembelian['NAMA_SUPPLIER'] : '' ?>">
                            <input type="hidden" id="supplier_value" name="id_supplier"
                                value="<?= (isset($pembelian)) ? $pembelian['ID_SUPPLIER'] : '' ?>">
                        </div>
                        <!-- Field Keterangan -->
                        <div class="my-1">
                            <label for="pasien">Keterangan</label>
                            <textarea id="keterangan" class="form-control form-control-sm required"
                                placeholder="Keterangan"
                                name="keterangan"><?= (isset($pembelian)) ? $pembelian['KETERANGAN'] : '' ?></textarea>
                        </div>

                        <div class="row">
                            <div class="col-md-9">
                                <!-- Field Termin Bayar -->
                                <div class="my-1">
                                    <label for="termin_bayar">Termin Bayar</label>
                                    <select class="form-control form-control-sm required" id="termin_bayar"
                                        name="termin_bayar">
                                        <option value="">--Pilih Termin Bayar--</option>
                                        <option value="kredit"
                                            <?= (isset($pembelian) && $pembelian['TERMIN_BAYAR'] == 'kredit') ? 'selected' : '' ?>>
                                            Kredit</option>
                                        <option value="tunai"
                                            <?= (isset($pembelian) && $pembelian['TERMIN_BAYAR'] == 'tunai') ? 'selected' : '' ?>>
                                            Tunai</option>
                                        <option value="bg"
                                            <?= (isset($pembelian) && $pembelian['TERMIN_BAYAR'] == 'bg') ? 'selected' : '' ?>>
                                            BG</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <!-- Field Jumlah Hari -->
                                <div class="my-1">
                                    <label for="jumlah_hari">Jumlah Hari</label>
                                    <input type="number" id="jumlah_hari" class="form-control form-control-sm"
                                        name="jumlah_hari" placeholder="Jumlah Hari"
                                        value="<?= (isset($pembelian)) ? $pembelian['JUMLAH_HARI_TERMIN'] : '' ?>">
                                </div>
                            </div>
                        </div>


                        <div class="row">
                            <div class="col-md-6">
                                <!-- Field Uang Muka (%) -->
                                <div class="my-1">
                                    <label for="uang_muka">Uang Muka (%)</label>
                                    <input type="number" id="uang_muka" class="form-control form-control-sm"
                                        name="uang_muka" placeholder="Uang Muka (%)"
                                        value="<?= (isset($pembelian)) ? $pembelian['UANG_MUKA'] : '' ?>">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <!-- Field Nominal Uang Muka -->
                                <div class="my-1">
                                    <label for="nominal_uang_muka">Nominal Uang Muka</label>
                                    <input type="number" id="nominal_uang_muka" class="form-control form-control-sm"
                                        name="nominal_uang_muka" placeholder="Nominal Uang Muka"
                                        value="<?= (isset($pembelian)) ? $pembelian['NOMINAL_UANG_MUKA'] : '' ?>">
                                </div>
                            </div>
                        </div>

                    </div>
                    <div class="col-md-6 col-lg-6">
                        <!-- Field Jenis PPN -->
                        <div class="my-1">
                            <label for="jenis_ppn">Jenis PPN</label>
                            <select class="form-control form-control-sm" id="jenis_ppn" name="jenis_ppn">
                                <option value="">--Pilih Jenis PPN--</option>
                                <option value="non_ppn"
                                    <?= (isset($pembelian) && $pembelian['JENIS_PPN'] == 'non_ppn') ? 'selected' : '' ?>>
                                    Non PPN</option>
                                <option value="ppn"
                                    <?= (isset($pembelian) && $pembelian['JENIS_PPN'] == 'ppn') ? 'selected' : '' ?>>PPN
                                </option>
                            </select>
                        </div>
                        <!-- Field Tujuan Kirim -->
                        <div class="my-1">
                            <label for="tujuan_kirim">Tujuan Kirim</label>
                            <select class="select2 form-control form-control-sm" id="tujuan_kirim" name="tujuan_kirim">
                                <option value="">--Pilih Tujuan Kirim--</option>
                                <?php foreach ($list_depo as $depo) { ?>
                                    <option value="<?= $depo['ID'] ?>"
                                        <?= (isset($pembelian) && $pembelian['TUJUAN_KIRIM'] == $depo['ID']) ? 'selected' : '' ?>>
                                        <?= $depo['NAMA'] ?>
                                    </option>
                                <?php } ?>
                            </select>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <!-- Field Biaya Kirim -->
                                <div class="my-1">
                                    <label for="biaya_kirim">Biaya Kirim</label>
                                    <input type="number" id="biaya_kirim" class="form-control form-control-sm"
                                        name="biaya_kirim" placeholder="Biaya Kirim"
                                        value="<?= (isset($pembelian)) ? $pembelian['BIAYA_KIRIM'] : '' ?>">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <!-- Field Biaya Lain-lain -->
                                <div class="my-1">
                                    <label for="biaya_lain">Biaya Lain - Lain</label>
                                    <input type="number" id="biaya_lain" class="form-control form-control-sm"
                                        name="biaya_lain" placeholder="Biaya Lain - Lain"
                                        value="<?= (isset($pembelian)) ? $pembelian['BIAYA_LAIN'] : '' ?>">
                                </div>
                            </div>
                        </div>
                        <!-- Field Apoteker -->
                        <div class="my-1">
                            <label for="apoteker">Apoteker</label>
                            <select class="select2 form-control form-control-sm" id="apoteker" name="apoteker">
                                <option value="">--Pilih Apoteker--</option>
                                <?php foreach ($list_apoteker as $row) { ?>
                                    <option value="<?= $row['ID'] ?>"
                                        <?= (isset($pembelian) && $pembelian['APOTEKER_ID'] == $row['ID']) ? 'selected' : '' ?>>
                                        <?= "{$row['GELAR_DEPAN']} {$row['FIRSTNAME']} {$row['LASTNAME']} {$row['GELAR_BELAKANG']}" ?>
                                    </option>
                                <?php } ?>
                            </select>
                            <input type="hidden" name="nama_apoteker" id="nama_apoteker"
                                value="<?= (isset($pembelian)) ? $pembelian['NAMA_APOTEKER'] : '' ?>">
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
                        <td>Jumlah</td>
                        <td>Harga</td>
                        <td>Diskon</td>
                        <td>Subtotal</td>
                        <td>Harga Jual</td>
                        <?php if (isset($pembelian) && $pembelian['STATUS'] == 'ordered') { ?>
                            <td>Batch</td>
                            <td>Expired</td>
                        <?php } ?>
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
                                    <select name="id_satuan[]" id="id_satuan1"
                                        class="form-control form-control-sm required select2" data-placement="top"
                                        title="Satuan" style="width:100%;">
                                        <option value="">Satuan</option>
                                        <?php
                                        foreach ($list_satuan as $row) {
                                            // $sel = ($row['ID'] == $id) ? ' selected' : '';
                                        ?>
                                            <option value="<?= $row['ID']; ?>"><?= $row['SATUAN']; ?></option>
                                        <?php } ?>
                                    </select>
                                </td>
                                <td><input type="number" class="form-control form-control-sm required" name="jml[]"></td>
                                <td><input type="number" class="form-control form-control-sm required" id="harga1"
                                        name="harga[]"></td>
                                <td><input type="number" class="form-control form-control-sm required" name="diskon[]"></td>
                                <td><input type="number" class="form-control form-control-sm required" name="subtotal[]"
                                        readonly></td>
                                <td><input type="number" class="form-control form-control-sm required" name="harga_jual[]">
                                </td>
                                <?php if (isset($pembelian) && $pembelian['STATUS'] == 'ordered') { ?>
                                    <td><input type="text" class="form-control form-control-sm required" name="batch[]"
                                            id="batch1"></td>
                                    <td><input type="date" class="form-control form-control-sm required" name="expired[]"></td>
                                <?php } ?>
                            </tr>
                            <?php } else {
                            $rowCount = 1;
                            foreach ($dataObat as $obat) {
                            ?>
                                <tr class="items-obat">
                                    <td><?= $rowCount; ?>. <input type="hidden" name="id_terapis_obat[]"
                                            value="<?= $obat['ID'] ?>"></td>
                                    <td><input type="text" id="obat_label1" class="obat form-control form-control-sm required"
                                            placeholder="Nama Obat" name="nama_obat[]" data-id="1"
                                            value="<?= $obat['NAMA_OBAT'] ?>">
                                        <input type="hidden" id="obat_value1" name="obat_id[]" value="<?= $obat['IDOBAT'] ?>">
                                    </td>
                                    <td>
                                        <select name="id_satuan[]" class="form-control form-control-sm required select2"
                                            data-placement="top" title="Satuan" style="width:100%;">
                                            <option value="">Satuan</option>
                                            <?php
                                            foreach ($list_satuan as $row) {
                                                $sel = ($row['ID'] == $obat['ID_SATUAN']) ? ' selected' : '';
                                            ?>
                                                <option value="<?= $row['ID']; ?>" <?= $sel; ?>><?= $row['SATUAN']; ?></option>
                                            <?php } ?>
                                        </select>
                                    </td>
                                    <td><input type="number" class="form-control form-control-sm required" name="jml[]"
                                            value="<?= $obat['JUMLAH'] ?>"></td>
                                    <td><input type="number" class="form-control form-control-sm required" name="harga[]"
                                            id="harga<?= $rowCount; ?>" value="<?= $obat['HARGA'] ?>"></td>
                                    <td><input type="number" class="form-control form-control-sm required" name="diskon[]"
                                            value="<?= $obat['DISKON'] ?>"></td>
                                    <td><input type="number" class="form-control form-control-sm required" name="subtotal[]"
                                            value="<?= $obat['TOTAL'] ?>" readonly></td>
                                    <td><input type="number" class="form-control form-control-sm required" name="harga_jual[]"
                                            value="<?= $obat['HARGA_JUAL'] ?>"></td>
                                    <?php if (isset($pembelian) && $pembelian['STATUS'] == 'ordered') { ?>
                                        <td><input type="text" class="form-control form-control-sm required" name="batch[]"
                                                id="batch<?= $rowCount; ?>" value="<?= generateKodeBatch($obat['KODE_OBAT']) ?>">
                                        </td>

                                        <td><input type="date" class="form-control form-control-sm required" name="expired[]"
                                                value="<?= $obat['EXPIRED_DATE'] ?>"></td>
                                    <?php } ?>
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
<script type="text/javascript" src="<?= PLUGIN_URL ?>sweetalert2/sweetalert2.all.min.js"></script>
<script>
    $(function() {

        function calculateSubtotal() {
            $(".items-obat").each(function() {
                const $row = $(this);
                const jumlah = parseFloat($row.find('input[name="jml[]"]').val()) || 0;
                const harga = parseFloat($row.find('input[name="harga[]"]').val()) || 0;
                const diskon = parseFloat($row.find('input[name="diskon[]"]').val()) || 0;

                let subtotal = (jumlah * harga) - diskon;
                subtotal = subtotal < 0 ? 0 : subtotal; // Pastikan tidak negatif

                $row.find('input[name="subtotal[]"]').val(subtotal.toFixed(2));
            });
        }

        // Jalankan ulang saat input harga, jumlah, atau diskon berubah
        $(document).on('input', 'input[name="jml[]"], input[name="harga[]"], input[name="diskon[]"]', function() {
            calculateSubtotal();
        });

        function generateKodeBatch(kodeObat) {
            let today = new Date();
            let yyyy = today.getFullYear();
            let mm = String(today.getMonth() + 1).padStart(2, '0'); // Bulan (01-12)
            let dd = String(today.getDate()).padStart(2, '0'); // Tanggal (01-31)

            return kodeObat + yyyy + mm + dd; // Format: KODE_OBATYYYYMMDD
        }

        $(document).on('input', 'input[name="jml[]"], input[name="harga[]"]', function() {
            calculateSubtotal();
        });

        $('#apoteker').on('change', function() {
            var selectedValue = $(this).val();
            var selectedText = $("#apoteker option:selected").text();
            $('#nama_apoteker').val(selectedText);
        });

        $("#supplier_label").autocomplete({
            source: function(request, response) {
                $.ajax({
                    url: "<?= base_url('farmasilogistik/autocomplete_supplier'); ?>",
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
                $("#supplier_label").val(ui.item.label);
                $("#supplier_value").val(ui.item.value);
                return false;
            }
        });



        $(".obat").autocomplete({
            source: function(request, response) {
                $.ajax({
                    url: "<?= base_url('farmasilogistik/autocomplete_oba_detail'); ?>", // Ganti dengan URL API yang sesuai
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
                let kodeObat = ui.item.kode;
                let kodeBatch = generateKodeBatch(kodeObat);

                $("#obat_value" + id).val(ui.item.value);
                $("#obat_label" + id).val(ui.item.label);
                $("#batch" + id).val(kodeBatch);
                $("#harga" + id).val(ui.item.harga);
                return false;
            }
        });

        let rowCount = $('.items-obat').length;

        $("#addRow").click(function() {
            const status_transaksi = $('#status_transaksi').val();
            if (rowCount < 10) {
                rowCount++;
                var newRow = `
                            <tr class="items-obat">
                            <td>${rowCount}.</td>
                            <td>
                                <input type="text" id="obat_label${rowCount}" class="obat form-control form-control-sm required" name="nama_obat[]" placeholder="Nama Obat" data-id="${rowCount}">
                                <input type="hidden" id="obat_value${rowCount}" name="obat_id[]">
                            </td>
                             <td>
                                    <select name="id_satuan[]" id="id_satuan${rowCount}"
                                        class="form-control form-control-sm required select2" data-placement="top"
                                        title="Satuan" style="width:100%;">
                                        <option value="">Satuan</option>
                                        <?php
                                        foreach ($list_satuan as $row) {
                                        ?>
                                            <option value="<?= $row['ID']; ?>"><?= $row['SATUAN']; ?></option>
                                        <?php } ?>
                                    </select>
                                </td>
                            <td><input type="number" class="form-control form-control-sm required" id="jumlah${rowCount}" name="jml[]"></td>
                            <td><input type="number" class="form-control form-control-sm required" id="harga${rowCount}" name="harga[]" id="harga${rowCount}"></td>
                            <td><input type="number" class="form-control form-control-sm required" id="diskon${rowCount}" name="diskon[]"></td>
                            <td><input type="number" class="form-control form-control-sm required" id="subtotal${rowCount}" name="subtotal[]" readonly></td>
                            <td><input type="number" class="form-control form-control-sm required" name="harga_jual[]"></td>
                                `;
                if (status_transaksi == 'ordered') {
                    newRow +=
                        `<td> <input type="text" class="form-control form-control-sm required" name="batch[]"></td> 
                            <td> <input type="date" class="form-control form-control-sm required" name="expired[]"></td>`;
                }

                newRow += `</tr>`;
                $("#medicineTable").append(newRow);

                $(document).on('input', `
                                    input[name = "jml[]"], input[name = "harga[]"] `, function() {
                    calculateSubtotal();
                });

                $(".obat").autocomplete({
                    source: function(request, response) {
                        $.ajax({
                            url: "<?= base_url('farmasilogistik/autocomplete_oba_detail'); ?>", // Ganti dengan URL API yang sesuai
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
                        $("#obat_value" + id).val(ui.item.value);
                        $("#obat_label" + id).val(ui.item.label);
                        $("#harga" + id).val(ui.item.harga);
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
                url: "<?= base_url('farmasilogistik/simpan_pembelian_obat') ?>",
                data: formData,
                success: function(response) {
                    toastr.success('Simpan Data Sukses');
                    window.location.href =
                        '<?= $redirect_url; ?>';
                },
                error: function(xhr, status, error) {
                    alert("An error occurred: " + error);
                }
            });
        });

        $('#finishForm').click(function() {

            Swal.fire({
                title: "Yakin ingin menerima pembelian ?",
                showDenyButton: false,
                showCancelButton: true,
                confirmButtonText: "Terima",
                denyButtonText: `Batal`
            }).then((result) => {
                $('#status_transaksi').val('received');
                let isValid = true;
                let errorMessage = "";

                // Loop semua input batch dan expired
                $('input[name="batch[]"]').each(function(i) {
                    if ($(this).val().trim() === "") {
                        isValid = false;
                        errorMessage = "Kode batch tidak boleh kosong di baris " + (i + 1);
                        $(this).addClass('is-invalid');
                    } else {
                        $(this).removeClass('is-invalid');
                    }
                });

                $('input[name="expired[]"]').each(function(i) {
                    if ($(this).val().trim() === "") {
                        isValid = false;
                        errorMessage = "Expired date tidak boleh kosong di baris " + (i +
                            1);
                        $(this).addClass('is-invalid');
                    } else {
                        $(this).removeClass('is-invalid');
                    }
                });

                // Jika validasi gagal, tampilkan error
                if (!isValid) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Validasi Gagal',
                        text: errorMessage
                    });
                    return;
                }

                let formData = $("#formAllObat").serializeArray();

                $.ajax({
                    type: "POST",
                    url: "<?= base_url('farmasilogistik/simpan_pembelian_obat') ?>",
                    data: formData,
                    success: function(response) {
                        toastr.success('Simpan Data Sukses');
                        window.location.href =
                            '<?= $redirect_url; ?>';
                    },
                    error: function(xhr, status, error) {
                        alert("An error occurred: " + error);
                    }
                });
            });
        });

    });
</script>

<?= $this->endSection() ?>