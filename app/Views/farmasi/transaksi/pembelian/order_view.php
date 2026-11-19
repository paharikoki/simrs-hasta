<?= $this->extend('tpl/main') ?>
<?= $this->section('content') ?>
<section class="content">
    <div class="card card-outline card-info">
        <div class="card-header">
            <h3 class="card-title">Data</h3>

            <?= card_element() ?>
        </div>
        <div class="card-body">
            <table id="data" class="table table-bordered table-striped table-hover" width="100%">
                <thead class="bg-gradient-cyan">
                    <tr>
                        <th width="8%">No</th>
                        <th>KODE TRX</th>
                        <th>SUPPLIER</th>
                        <th>TGL DIBUAT</th>
                        <th>TGL REQUEST</th>
                        <th>TGL ORDER</th>
                        <th width="15%">Action</th>
                    </tr>
                </thead>
                <tbody></tbody>
                <tfoot class="bg-gradient-cyan">
                    <tr>
                        <th width="8%">No</th>
                        <th>KODE TRX</th>
                        <th>SUPPLIER</th>
                        <th>TGL DIBUAT</th>
                        <th>TGL REQUEST</th>
                        <th>TGL ORDER</th>
                        <th width="15%">Action</th>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>

    <!-- Modal untuk memilih gudang -->
    <div class="modal fade" id="gudangModal" tabindex="-1" aria-labelledby="gudangModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="gudangModalLabel">Pilih Depo / Gudang</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form id="formTerima">
                        <input type="hidden" id="pembelianId" name="pembelian_id">
                        <div class="form-group">
                            <label for="nama_gudang">Nama Gudang/Depo</label>
                            <select class="form-control" id="id_depo" name="id_depo" required>
                                <option value="">Pilih Gudang/Depo</option>
                                <?php foreach ($depo as $row): ?>
                                <option value="<?= $row->ID; ?>"><?= $row->NAMA; ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <button type="submit" class="btn btn-primary">Submit</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

</section>
<?= $this->endSection() ?>

<?= $this->section('add_script') ?>
<script type="text/javascript">
$(document).ready(function() {
    <?= $add_js ?>

    $(document).on('click', '.btn-approve', function() {
        let pembelian_id = $(this).data('key');
        $('#pembelianId').val(pembelian_id); // Set pembelian_id ke input hidden
        $('#gudangModal').modal('show'); // Tampilkan modal
    });

    // Event listener ketika form di submit
    $('#formTerima').submit(function(e) {
        e.preventDefault(); // Prevent form dari reload halaman

        let pembelian_id = $('#pembelianId').val();
        let id_depo = $('#id_depo').val();

        if (id_depo === "") {
            alert("Pilih Depo/Gudang terlebih dahulu.");
            return;
        }

        $.ajax({
            type: "POST",
            url: "<?= base_url('farmasilogistik/update_status') ?>", // URL backend
            data: {
                pembelian_id: pembelian_id,
                id_depo: id_depo,
                status: 'received',
            },
            success: function(response) {
                toastr.success('Barang berhasil diterima');
                $('#gudangModal').modal('hide');
                toastr.success('Berhasil Approve Rencana Pembelian');
                location.reload();
            },
            error: function(xhr, status, error) {
                alert("Terjadi kesalahan: " + error);
            }
        });
    });

}); /* e: doc ready */
</script>
<?= $this->endSection() ?>