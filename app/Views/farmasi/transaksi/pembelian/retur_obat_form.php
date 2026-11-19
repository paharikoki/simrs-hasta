<?= $this->extend('tpl/main') ?>
<?= $this->section('content') ?>
<section class="content">
    <form id="formAllObat">
        <?php if (isset($pembelian)): ?>
            <input type="hidden" name="id_pembelian" value="<?= $pembelian['ID']; ?>">
        <?php endif; ?>
        <div class="card card-outline card-info">
            <div class="card-header">
                <h3 class="card-title">Tulis Resep Obat</h3>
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
                            <label for="kode_rm">Nama Supplier</label>
                            <input type="text" id="supplier_label" class="form-control form-control-sm required"
                                placeholder="Nama Supplier" name="nama_supplier"
                                value="<?= (isset($pembelian)) ? $pembelian['NAMA_SUPPLIER'] : '' ?>" readonly>
                            <input type="hidden" id="supplier_value" name="id_supplier"
                                value="<?= (isset($pembelian)) ? $pembelian['ID_SUPPLIER'] : '' ?>">
                        </div>
                        <div class="my-3">
                            <label for="pasien">Keterangan</label>
                            <textarea id="keterangan" class="form-control form-control-sm required"
                                placeholder="Keterangan" readonly
                                name="keterangan"><?= (isset($pembelian)) ? $pembelian['KETERANGAN'] : '' ?></textarea>
                        </div>

                    </div>
                </div>

                <table class="table table-bordered">
                    <td colspan="8">
                        Obat / Infus
                    </td>
                    <tr>
                        <td></td>
                        <td>Nama Obat / Cairan</td>
                        <td>Jumlah</td>
                        <td>Harga</td>
                        <td>Subtotal</td>
                        <td>Harga Jual</td>
                        <td>Batch</td>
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
                                <td><input type="number" class="form-control form-control-sm required" name="jml[]"></td>
                                <td><input type="number" class="form-control form-control-sm required" name="harga[]"></td>
                                <td><input type="number" class="form-control form-control-sm required" name="subtotal[]"
                                        readonly></td>
                                <td><input type="number" class="form-control form-control-sm required" name="harga_jual[]">
                                </td>
                                <td><input type="text" class="form-control form-control-sm required" name="batch[]"></td>
                                <td><input type="date" class="form-control form-control-sm required" name="expired[]"></td>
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
                                    <td><input type="number" class="form-control form-control-sm required" name="jml[]"
                                            value="<?= $obat['JUMLAH'] ?>"></td>
                                    <td><input type="number" class="form-control form-control-sm required" name="harga[]"
                                            value="<?= $obat['HARGA'] ?>"></td>
                                    <td><input type="number" class="form-control form-control-sm required" name="subtotal[]"
                                            value="<?= $obat['TOTAL'] ?>" readonly></td>
                                    <td><input type="number" class="form-control form-control-sm required" name="harga_jual[]"
                                            value="<?= $obat['HARGA_JUAL'] ?>"></td>
                                    <td><input type="text" class="form-control form-control-sm required" name="batch[]"
                                            value="<?= $obat['BATCH'] ?>"></td>

                                    <td><input type="text" class="form-control form-control-sm required" name="expired[]"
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

        $(document).on('input', 'input[name="jml[]"], input[name="harga[]"]', function() {
            calculateSubtotal();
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
                return false;
            }
        });



        $("#submitForm").click(function() {
            let formData = $("#formAllObat").serializeArray();

            $.ajax({
                type: "POST",
                url: "<?= base_url('farmasilogistik/simpan_retur_obat') ?>",
                data: formData,
                success: function(response) {
                    toastr.success('Simpan Data Sukses');
                    window.location.href =
                        '<?= base_url('farmasilogistik/pengembalianbarang'); ?>';
                },
                error: function(xhr, status, error) {
                    alert("An error occurred: " + error);
                }
            });
        });

    });
</script>

<?= $this->endSection() ?>