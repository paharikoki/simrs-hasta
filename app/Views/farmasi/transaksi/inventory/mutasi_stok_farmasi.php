<?= $this->extend('tpl/main') ?>
<?= $this->section('content') ?>
<section class="content">
    <div class="card">
        <a href="<?= base_url('farmasilogistik/form_mutasi_stok_farmasi'); ?>" class="btn btn-info btn-xs"><i class="fa fa-plus"></i> Buat Mutasi Stok</a>
    </div>
</section>
<section class="content">
    <div class="card card-outline card-info">
        <div class="card-header">
            <h3 class="card-title">Data Mutasi Stok</h3>

            <?= card_element() ?>
        </div>
        <div class="card-body">
            <table id="data" class="table table-bordered table-striped table-hover" width="100%">
                <thead class="bg-gradient-cyan">
                    <tr>
                        <th width="8%">No</th>
                        <th>TANGGAL</th>
                        <th>DEPO ASAL</th>
                        <th>DEPO_TUJUAN</th>
                        <th>KETERANGAN</th>
                        <th>CREATED DATE</th>
                        <th width="15%">Action</th>
                    </tr>
                </thead>
                <tbody></tbody>
                <tfoot class="bg-gradient-cyan">
                    <tr>
                        <th width="8%">No</th>
                        <th>TANGGAL</th>
                        <th>DEPO ASAL</th>
                        <th>DEPO_TUJUAN</th>
                        <th>KETERANGAN</th>
                        <th>CREATED DATE</th>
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

}); /* e: doc ready */
</script>
<?= $this->endSection() ?>