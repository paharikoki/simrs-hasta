<?= $this->extend('tpl/main') ?>
<?= $this->section('content') ?>
<?php

use App\Helpers\BpjsHelper;

$helper = new BpjsHelper();
?>
<section class="content">
    <div class="card">
        <a href="<?= base_url('farmasilogistik/form_repacking'); ?>" id="btnprint" class="btn btn-info btn-xs"><i class="fa fa-plus"></i> Buat Repacking Baru</a>
    </div>
</section>
<section class="content">
    <div class="card card-outline card-info">
        <div class="card-header">
            <h3 class="card-title"><i class="fa fa-list"></i> Riwayat Repacking BHP / Obat</h3>
            <?= card_element() ?>
        </div>
        <div class="card-body">
            <form id="formfilter" method="post">
                <div class="row match-height pb-2">
                    <div class="col-lg-3 col-md-3"><?= text_date('txttgl_dari', date('d-m-Y'), '20', '', '[Tanggal Dari]') ?></div>
                    <div class="col-lg-3 col-md-3"><?= text_date('txttgl_sampai', date('d-m-Y'), '20', '', '[Tanggal Sampai]') ?></div>
                    <div class="col-lg-3 col-md-3">
                        <select id="selstatus" class="form-control form-control-sm">
                            <option value="">Semua Status</option>
                            <option value="draft">Draft</option>
                            <option value="posted">Posted</option>
                        </select>
                    </div>
                    <div class="col-lg-2 col-md-3"><?= btn_filter_small() ?></div>
                </div>
            </form>
            <table id="listdata" class="table table-bordered table-striped table-hover" width="100%">
                <thead class="bg-gradient-cyan">
                    <tr>
                        <th width="5%">No</th>
                        <th width="20%">No. Repack</th>
                        <th width="20%">Depo/Gudang</th>
                        <th width="15%">Tanggal</th>
                        <th>Keterangan</th>
                        <th width="10%">Status</th>
                        <th width="10%">Action</th>
                    </tr>
                </thead>
                <tbody></tbody>
                <tfoot class="bg-gradient-cyan">
                    <tr>
                        <th>No</th>
                        <th>No. Repack</th>
                        <th>Depo/Gudang</th>
                        <th>Tanggal</th>
                        <th>Keterangan</th>
                        <th>Status</th>
                        <th>Action</th>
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
        $('#txttgl_dari,#txttgl_sampai').datepicker({
            changeMonth: true,
            changeYear: true,
            dateFormat: 'dd-mm-yy'
        });

        let otable = $("#listdata").DataTable({
            "processing": true,
            "serverSide": true,
            "responsive": true,
            "autoWidth": false,
            "ajax": {
                "url": "<?= base_url('farmasilogistik/repacking_getdata') ?>",
                "type": "POST",
                "dataType": "json",
                "data": function(data) {
                    data.tgldari = $('#txttgl_dari').val();
                    data.tglsampai = $('#txttgl_sampai').val();
                    data.status = $('#selstatus').val();
                }
            },
            "order": [
                [1, "desc"]
            ],
            "lengthMenu": [
                [15, 30, 50, -1],
                [15, 30, 50, "All"]
            ],
            "columnDefs": [{
                "targets": [0, 6],
                "searchable": false,
                "orderable": false
            }]
        });

        $('#btn-filter').on('click', function(e) {
            e.preventDefault();
            otable.draw();
        });

        $('#formfilter').on('submit', function(e) {
            e.preventDefault();
            otable.draw();
        });

        // Handle Detail Button Click
        $('#listdata tbody').on('click', '#btndetail', function(e) {
            e.preventDefault();
            const idEnc = $(this).attr('data-id');
            popUp('<?= base_url('farmasilogistik/repacking_detail') ?>?id=' + idEnc);
        });

    });
</script>
<?= $this->endSection() ?>
