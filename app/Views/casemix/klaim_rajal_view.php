<?php

use App\Models\Mapp;
use App\Libraries\Lsimrs;

$this->mapp = new Mapp();
$this->request = \Config\Services::request();
$this->simrs = new Lsimrs();
?>
<?= $this->extend('tpl/main') ?>
<?= $this->section('content') ?>

<style>
  .my-badge {
    font-size: 0.9em;
  }
</style>

<section class="content">
  <div class="card card-outline card-info">
    <div class="card-header">
      <h3 class="card-title">Data Rawat Jalan</h3>
      <?= card_element() ?>
    </div>
    <div class="card-body">
      <form method="get" id="myform" name="myform" action="">
        <?= hidden_('txtshift', 1) ?>
        <div class="row match-height pb-2">
          <div class="col-lg-3 col-md-3"><?= text_('txtnorm', '', '8', '', '[NO RM]') ?></div>
          <div class="col-lg-3 col-md-3"><?= text_('txtnama', '', '100', '', '[Nama Pasien]') ?></div>
          <div class="col-lg-3 col-md-3"><?= text_date('txttgl1', date('d-m-Y'), '10', '', '[Tanggal Pulang 1]') ?></div>
          <div class="col-lg-3 col-md-3"><?= text_date('txttgl2', date('d-m-Y'), '10', '', '[Tanggal Pulang 2]') ?></div>
        </div>
        <div class="row match-height pb-2">
          <div class="col-lg-3 col-md-3"><?= $this->simrs->poliklinik(); ?></div>
          <div class="col-lg-3 col-md-3"><?= $this->simrs->penjamin(2); ?></div>
          <div class="col-lg-3 col-md-3 text-center"><?= btn_filter_small() ?></div>
          <div class="col-lg-2 col-md-2">
            <?= btn_custom_small('btnreload', 'Reload Data', 'btn-success', '<i class="fas fa-sync-alt"></i>') ?>
          </div>
        </div>

      </form>
      <p>&nbsp;</p>
      <table id="listdata" class="table table-bordered table-striped" cellspacing="0" width="98%" align="center">
        <thead>
          <tr class="bg-gradient-lightblue">
            <th width="3%">NO</th>
            <th>Proses</th>
            <th>Tgl Pulang</th>
            <th>NO RM</th>
            <th>Nama Pasien</th>
            <th>Tgl Lahir</th>
            <th>B/L</th>
            <th>Klinik</th>
            <th>Dokter</th>
            <th>Cara Bayar</th>
            <th>Status Keluar</th>
            <th>Status Klaim</th>
            <th>Diagnosa</th>
            <th>Tarif Klaim</th>
            <th>Tarif RS</th>
            <th>Selisih</th>
            <th>%</th>
            <th>CBG Code</th>
            <th>CBG Desc</th>
            <th>DRG Code</th>
            <th>DRG Desc</th>
            <th>Cost Weight</th>
            <th>NBR</th>
          </tr>
        </thead>
        <tbody></tbody>
        <!-- <tfoot>
          <tr class="bg-gradient-lightblue">
            <th width="3%">NO</th>
            <th>Proses</th>
            <th>Tgl Pulang</th>
            <th>NO RM</th>
            <th>Nama Pasien</th>
            <th>Tgl Lahir</th>
            <th>B/L</th>
            <th>Klinik</th>
            <th>Dokter</th>
            <th>Cara Bayar</th>
            <th>Status Keluar</th>
          </tr>
        </tfoot> -->
      </table>
      <p>&nbsp;</p>

      <!-- <label class="checkbox-inline">
        <input type="checkbox" id="checkAll" class="simple" /> <strong>Check All</strong> </label> &nbsp; | With Checked : <input type="submit" name="Grouping_Cek" value="Grouping INACBG" class="btn btn-sm btn-primary" id="btnbayar_all" />
      <input type="submit" name="Batal_Cek" value="Batal" class="btn btn-sm btn-danger" id="btnbatal_all" /> -->
      <hr>
      <div class="form-check form-check-inline">
        <input class="form-check-input" type="checkbox" id="rawat_inap" name="rawat_inap" value="1">
        <label class="form-check-label" for="rawat_inap">&nbsp; Rujuk Rawat Inap &emsp;</label>
      </div>

    </div>


  </div>
</section>
<?= $this->endSection() ?>
<?= $this->section('add_script') ?>
<script type="text/javascript">
  $(document).ready(function() {
    <?= $add_js ?>

    $("#txttgl1").datepicker({
      changeMonth: true,
      changeYear: true,
      dateFormat: "dd-mm-yy",
      yearRange: "-10:+0",
      defaultDate: "+1w",
      changeMonth: true,
      numberOfMonths: 1,
      onClose: function(selectedDate) {
        $("#txttgl2").datepicker("option", "minDate", selectedDate);
      }
    });
    $("#txttgl2").datepicker({
      changeMonth: true,
      changeYear: true,
      dateFormat: "dd-mm-yy",
      yearRange: "-10:+0",
      defaultDate: "+1w",
      changeMonth: true,
      numberOfMonths: 1,
      onClose: function(selectedDate) {
        $("#txttgl1").datepicker("option", "maxDate", selectedDate);
      }
    });

    var otable = $("#listdata").DataTable({
      dom: '<"container-fluid"<"row"<"col"l><"col"B><"col"f>>>rt<"container-fluid"<"row"<"col"i><"col"p>>>',
      "processing": true,
      "serverSide": true,
      "responsive": true,
      "autoWidth": false,
      orderCellsTop: "true",
      fixedHeader: "true",
      select: "true",
      buttons: [{
          extend: 'collection',
          text: 'Export',
          className: 'btn-primary btn-xs',
          buttons: ['copyHtml5', 'excelHtml5', 'csvHtml5', 'pdfHtml5']
        },
        {
          text: 'Select all',
          className: 'btn btn-xs',
          action: function() {
            otable.rows().select();
          }
        },
        {
          text: 'Select none',
          className: 'btn btn-xs btn-default',
          action: function() {
            otable.rows().deselect();
          }
        },
        {
          extend: 'colvis',
          text: 'ColVis',
          className: 'btn btn-xs btn-primary'
        }
      ],
      "ajax": {
        "url": "<?= base_url('casemixinacbgs/cbgrajal_getdata') ?>",
        "type": "POST",
        "data": function(data) {
          //data.dokter = $('select#seldokter').val();
          //data.jenispx = $('select#seljenis_px').val();
          data.norm = $('#txtnorm').val();
          data.nama = $('#txtnama').val();
          data.tgl1 = $('#txttgl1').val();
          data.tgl2 = $('#txttgl2').val();
          data.klinik = $('select#selklinik').val();
          data.penjamin = $('select#selpenjamin').val();
          data.rawat_inap = $('#rawat_inap').is(":checked") ? 1 : 0;
          //console.log(data);

        },
        "dataType": "json"
      },
      "order": [
        [2, "desc"]
      ],
      "lengthMenu": [
        [15, 30, 50, -1],
        [15, 30, 50, "All"]
      ],
      "columnDefs": [{
        "targets": [0],
        "searchable": false,
        "orderable": false,
        "visible": true
      }, {
        "targets": [1],
        "searchable": false,
        "orderable": false,
        "visible": true
      }],
      "initComplete": function() {
        $("#listdata").show();
      }
    });
    otable.buttons().container()
      .appendTo('#listdata_wrapper .col-sm-6:eq(0)');
    $('#btn-filter,#btnreload').on('click', function() {
      otable.draw();
    });

    var searchWait = 0;
    var searchWaitInterval;
    $('.dataTables_filter input')
      .unbind() // leave empty here
      .bind('input', function(e) { //leave input
        var item = $(this);
        searchWait = 0;
        if (!searchWaitInterval) searchWaitInterval = setInterval(function() {
          if (searchWait >= 3) {
            clearInterval(searchWaitInterval);
            searchWaitInterval = '';
            searchTerm = $(item).val();
            otable.search(searchTerm).draw(); // change to new api
            searchWait = 0;
          }
          searchWait++;
        }, 200);

      });


    $("#checkAll").change(function() {
      $("input#check").prop('checked', $(this).prop("checked"));
    });

  });
</script>
<?= $this->endSection() ?>