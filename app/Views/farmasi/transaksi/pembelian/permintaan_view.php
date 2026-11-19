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
                        <th width="15%">Action</th>
                    </tr>
                </tfoot>
            </table>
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

            let confirmation = confirm("Apakah Anda yakin ingin menyetujui permintaan pembelian ini?");

            if (confirmation) {
                $.ajax({
                    type: "POST",
                    url: "<?= base_url('farmasilogistik/update_status') ?>",
                    data: {
                        pembelian_id: pembelian_id,
                        status: 'ordered',
                    },
                    success: function(response) {
                        toastr.success('Berhasil Approve Rencana Pembelian');
                        location.reload(); // Reload halaman setelah berhasil
                    },
                    error: function(xhr, status, error) {
                        alert("Terjadi kesalahan: " + error);
                    }
                });
            }
        });

    }); /* e: doc ready */
</script>
<?= $this->endSection() ?>