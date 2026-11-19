<?php
use App\Models\Mapp;
use App\Libraries\Lsimrs;
use App\Libraries\Lapp;
$this->request = \Config\Services::request();
$this->mapp = new Mapp();
$this->simrs = new Lsimrs();
$this->lapp = new Lapp();
$this->db = db_connect();
?>
<?= $this->extend('tpl/main') ?>
<?= $this->section('content') ?>
<section class="content">
  <div class="card card-outline card-info">
    <div class="card-header">
      <h3 class="card-title">Data</h3>
      <?=card_element()?>
    </div>
    <div class="card-body">
      <?php $qcarabayar = $this->db->query("SELECT ID,NAMA FROM m_carabayar ORDER BY NAMA ASC")->getResultArray(); ?>
      <?php $qruangranap = $this->db->query("SELECT ID,NAMA FROM m_ruang WHERE STATUSID=1 ORDER BY NAMA ASC")->getResultArray(); ?>
      <form method="get" name="cari" id="cari">
        <div class="row match-height">
          <div class="col-3">
            <?php echo text_date('txttgl1', date('d-m-Y'), '10', '','[Tanggal]'); ?>
            <?php echo text_date('txttgl2', date('d-m-Y'), '10', '','[Tanggal]'); ?>
          </div>
          <div class="col-3">
            <select name="selcarabayar" id="selcarabayar" class="form-control form-control-sm">
              <option value="">[Cara Bayar]</option>
              <?php foreach ($qcarabayar as $cb) { ?>
                <option value="<?= $cb['ID'] ?>"><?= $cb['NAMA'] ?></option>
              <?php } ?>
            </select>
          </div>
          <div class="col-3">
            <select name="selruangranap" id="selruangranap" class="form-control form-control-sm">
              <option value="">[Ruangan Ranap]</option>
              <?php foreach ($qruangranap as $rr) { ?>
                <option value="<?= $rr['ID'] ?>"><?= $rr['NAMA'] ?></option>
              <?php } ?>
            </select>
          </div>
          <div class="col-3">
            <?php echo btn_filter_small(); ?>
          </div>
        </div>
      </form>

      <p>&nbsp;</p>
      <table id="listdata" class="table table-bordered table-striped table-hover" cellspacing="0" width="100%">
        <thead>
          <tr class="bg-gradient-lightblue">
            <th width="2%">NO</th>
            <th width="7%">NO RM</th>
            <th width="14%">NAMA PASIEN</th>
            <th width="6%">JENIS KELAMIN</th>
            <th width="6%">UMUR (tahun)</th>
            <th width="8%">CARA BAYAR</th>
            <th width="9%">TGL MRS</th>
            <th width="9%">TGL KRS</th>
            <th width="5%">LOS (HARI)</th>
            <th width="8%">KUNJUNGAN</th>
            <th width="10%">JENIS SPESIALISASI</th>
            <th width="12%">RUANG PERAWATAN</th>
            <th width="12%">DPJP</th>
            <th width="10%">ASAL RUJUKAN</th>
            <th width="8%">CARA KELUAR</th>
          </tr>
        </thead>
        <tbody></tbody>
      </table>
      <p>&nbsp;</p>
    </div>
  </div>
</section>
<?= $this->endSection() ?>
<?= $this->section('add_script') ?>
<script type="text/javascript">
$(document).ready(function () {
  <?=$add_js?>
  var otable = $("#listdata").DataTable({
    dom: '<"container-fluid"<"row"<"col"l><"col"B><"col"f>>>rt<"container-fluid"<"row"<"col"i><"col"p>>>',
    processing: true,
    serverSide: true,
    responsive: false,
    scrollX: true,
    autoWidth: false,
    orderCellsTop: true,
    fixedHeader: true,
    select: true,
    buttons: [
      { extend: 'collection', text: 'Export', className: 'btn-primary btn-xs', buttons: ['copyHtml5', 'excelHtml5', 'csvHtml5', 'pdfHtml5'] },
      { text: 'Select all', className: 'btn btn-xs', action: function() { otable.rows().select(); } },
      { text: 'Select none', className: 'btn btn-xs btn-default', action: function() { otable.rows().deselect(); } },
      { extend: 'colvis', text: 'ColVis', className: 'btn btn-xs btn-primary' }
    ],
    ajax: {
      url: "<?=base_url('rekammedis/lap_keluar_ranap_getdata')?>",
      type: "POST",
      data: function (data) {
        var tgl1 = $('#txttgl1').val();
        var tgl2 = $('#txttgl2').val();
        data.tglkrs1 = tgl1;
        data.tglkrs2 = tgl2 !== '' ? tgl2 : tgl1;
        data.penjamin = $('#selcarabayar').val();
        data.idkamar = $('#selruangranap').val();
      },
      dataType: "json"
    },
    order: [[1, "desc"]],
    lengthMenu: [[15, 30, 50, -1], [15, 30, 50, "All"]],
    columnDefs: [
      { targets: [0], searchable: false, orderable: false, visible: true }
    ],
    initComplete: function() {
      $("#listdata").show();
    }
  });

  otable.buttons().container().appendTo('#listdata_wrapper .col-sm-6:eq(0)');

  $('#btn-filter').click(function(){
    otable.draw();
  });

  $('input[name="txttgl1"]').datepicker({
    changeMonth: true,
    changeYear: true,
    dateFormat: "dd-mm-yy",
    yearRange: "-5:+0",
    defaultDate: new Date(new Date().getFullYear(), new Date().getMonth(), 1),
    numberOfMonths: 1
  });
  
  $('input[name="txttgl2"]').datepicker({
    changeMonth: true,
    changeYear: true,
    dateFormat: "dd-mm-yy",
    yearRange: "-5:+0",
    defaultDate: new Date(new Date().getFullYear(), new Date().getMonth(), 1),
    numberOfMonths: 1
  });
});
</script>
<?= $this->endSection() ?>