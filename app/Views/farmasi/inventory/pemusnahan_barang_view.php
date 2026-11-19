<?= $this->extend('tpl/main') ?>
<?= $this->section('content') ?>
<?php

use App\Helpers\BpjsHelper;

$helper = new BpjsHelper(); ?>
<section class="content">
  <div class="card">
    <a href="<?= base_url('farmasilogistik/form_pemusnahan_farmasi') ?>" class="btn btn-info btn-xs"><i class="fa fa-plus"></i> Buat Pemusnahan Barang</a>
  </div>
</section>
<section class="content">
  <div class="card card-outline card-info">
    <div class="card-header">
      <h3 class="card-title">Data Pemusnahan Barang Farmasi</h3><?= card_element() ?>
    </div>
    <div class="card-body">
      <form id="myform1" method="post">
        <div class="row match-height pb-2">
          <div class="col-lg-3"><?= text_date('txttgl_dari', date('d-m-Y'), '20', '', '[Tgl Dari]') ?></div>
          <div class="col-lg-3"><?= text_date('txttgl_sampai', date('d-m-Y'), '20', '', '[Tgl Sampai]') ?></div>
          <div class="col-lg-2"><?= $helper->select_keyval('selstatus', '', array_merge($helper->status_submit(), ['executed' => 'Executed']), '', 'Status') ?></div>
          <div class="col-lg-2"><?= btn_filter_small() ?></div>
        </div>
      </form>
      <table id="listdata" class="table table-bordered table-striped table-hover" width="100%">
        <thead class="bg-gradient-cyan">
          <tr>
            <th>No</th>
            <th>KODE PEMUSNAHAN</th>
            <th>DEPO</th>
            <th>TANGGAL</th>
            <th>NO. BERITA ACARA</th>
            <th>KETERANGAN</th>
            <th>STATUS</th>
            <th>SUBMITTED BY</th>
            <th>VALIDATED BY</th>
            <th>ACTION</th>
          </tr>
        </thead>
        <tfoot class="bg-gradient-cyan">
          <tr>
            <th>No</th>
            <th>KODE PEMUSNAHAN</th>
            <th>DEPO</th>
            <th>TANGGAL</th>
            <th>NO. BERITA ACARA</th>
            <th>KETERANGAN</th>
            <th>STATUS</th>
            <th>SUBMITTED BY</th>
            <th>VALIDATED BY</th>
            <th>ACTION</th>
          </tr>
        </tfoot>
      </table>
    </div>
  </div>
</section>
<?= $this->endSection() ?>
<?= $this->section('add_script') ?>
<script>
  $(function() {
    $('#txttgl_dari,#txttgl_sampai').datepicker({
      changeMonth: true,
      changeYear: true,
      dateFormat: 'dd-mm-yy'
    });
    const table = $('#listdata').DataTable({
      processing: true,
      serverSide: true,
      responsive: true,
      autoWidth: false,
      order: [
        [1, 'desc']
      ],
      lengthMenu: [
        [15, 30, 50],
        [15, 30, 50]
      ],
      ajax: {
        url: '<?= base_url('farmasilogistik/pemusnahanbarang_getdata') ?>',
        type: 'POST',
        data: function(d) {
          d.tgldari = $('#txttgl_dari').val();
          d.tglsampai = $('#txttgl_sampai').val();
          d.status = $('#selstatus').val();
        }
      },
      columnDefs: [{
        targets: [0, 9],
        orderable: false,
        searchable: false
      }]
    });
    $('#btn-filter,#btnreload').on('click', function() {
      table.draw()
    });
    $('#listdata tbody').on('click', '#btndetail', function(e) {
      e.preventDefault();
      popUp('<?= base_url('farmasilogistik/pemusnahan_farmasi_detail') ?>?id=' + $(this).data('id'));
    });
  });
</script>
<?= $this->endSection() ?>
