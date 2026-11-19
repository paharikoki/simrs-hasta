<?= $this->extend('tpl/main') ?>
<?= $this->section('content') ?>
<section class="content">
    <div class="card card-outline card-info">
        <div class="card-header">
            <h3 class="card-title">Data</h3>

            <?= card_element() ?>
        </div>
        <div class="card-body">
            <div class="mb-3 text-right"><a href="<?= base_url('farmasilogistik/form_opname_nonfarmasi') ?>"
                    class="btn btn-primary">Buat Opname Nonfarmasi</a></div>
            <table id="data" class="table table-bordered table-striped table-hover" width="100%">
                <thead class="bg-gradient-cyan">
                    <tr>
                        <th width="8%">No</th>
                        <th>KODE OPNAME</th>
                        <th>DEPO</th>
                        <th>TGL OPNAME</th>
                        <th>KETERANGAN</th>
                        <th>STATUS</th>
                        <th width="15%">Action</th>
                    </tr>
                </thead>
                <tbody></tbody>
                <tfoot class="bg-gradient-cyan">
                    <tr>
                        <th width="8%">No</th>
                        <th>KODE OPNAME</th>
                        <th>DEPO</th>
                        <th>TGL OPNAME</th>
                        <th>KETERANGAN</th>
                        <th>STATUS</th>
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
        let opname_id = $(this).data('key');

        let confirmation = confirm("Apakah Anda yakin ingin menyetujui opname ini?");

        if (confirmation) {
            $.ajax({
                type: "POST",
                url: "<?= base_url('farmasilogistik/update_status_opname_nonfarmasi') ?>",
                data: {
                    opname_id: opname_id,
                    status: 'approved',
                },
                success: function(response) {
                    toastr.success('Berhasil Approve Opanme Non Farmasi');
                    location.reload();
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