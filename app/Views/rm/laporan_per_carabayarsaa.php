<?php
use App\Models\Mapp;
use App\Models\Mlap;
use App\Models\Mrajal;
use App\Models\Mranap;
use App\Libraries\Lsimrs;
use App\Libraries\Lapp;
$this->request = \Config\Services::request();
$this->mapp = new Mapp();
$this->mlap = new Mlap();
$this->mrajal = new Mrajal();
$this->mranap = new Mranap();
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
     <form method="get" name="cari" id="cari">
        <div class="row gap-1">
          <div class="col-3">
            <div class="gap-2 d-flex flex-column">
              <?php echo text_date('txttgl1', date('d-m-Y'), '10', '','[Tanggal]'); ?>
              <?php echo text_date('txttgl2', date('d-m-Y'), '10', '','[Tanggal]'); ?>
            </div>
          </div>
          <div class="col-3">
            <label class="form-label">Klinik (Multi-select)</label>
            <select name="selklinik[]" id="selklinik" class="form-control form-control-sm" multiple style="height: 70px;">
              <option value="">[Pilih Klinik]</option>
              <?php 
              $qklinik = $this->db->query("SELECT ID, NAMA FROM m_poly WHERE STATUSID = 1 AND JENISPOLY NOT IN (1,6) ORDER BY NAMA ASC")->getResultArray();
              foreach ($qklinik as $k) { ?>
                <option value="<?= $k['ID'] ?>"><?= $k['NAMA'] ?></option>
              <?php } ?>
            </select>
            <?php echo $this->simrs->get_alldokter($fsel = '', ''); ?> 
          </div>
          <div class="col-3">
            <select name="selcarabayar[]" id="selcarabayar" class="form-control form-control-sm" multiple style="height: 70px;">
              <option value="">[Cara Bayar - Multi-select]</option>
              <?php foreach ($qcarabayar as $cb) { ?>
                <option value="<?= $cb['ID'] ?>"><?= $cb['NAMA'] ?></option>
              <?php } ?>
            </select>
          </div>
        </div>
        <input type="hidden" id="txttgl2" name="txttgl2" value="">
        <input type="hidden" id="txttgl3" name="txttgl3" value="">
        <div class="row gap-1 pt-2">
          <div class="col-3">
            <?php echo btn_filter_small(); ?>
          </div>
        </div>  
      </form>

      <p>&nbsp;</p>
      <div id="summaryContainer" class="alert alert-info" style="display:none;">
        <strong>Ringkasan:</strong> Total <span id="totalRecords">0</span> data | 
        Cara Bayar: <span id="filterCaraBayar">-</span> | 
        Klinik: <span id="filterKlinik">-</span>
      </div>
      <p>&nbsp;</p>
      <table id="listdata" class="table table-bordered table-striped table-hover table-responsive" cellspacing="0" width="100%" >
        <thead>
          <tr class="bg-gradient-lightblue">
                      
            <th width="3%">NO </th>
            <th width="7%">Tgl Daftar</th>
            <th width="7%">NO RM</th>
            <th width="15%">Nama Pasien</th>
            <th width="3%">Jenis Kelamin</th>
            <th width="5%">Umur</th>
            <th width="5%">Cara Bayar</th>
            <th width="10%">Klinik</th>
            <th width="8%">Kunjungan B/L</th>
            <th width="8%">Jenis Kasus B/L</th>
            <th width="5%">Dokter</th>
            <th width="5%">Cara Keluar</th>
          </tr>
        </thead> 
        <tbody>
        </tbody>
        <tfoot>
          <tr class="bg-gradient-lightblue">
            <th width="3%">NO </th>
            <th width="7%">Tgl Daftar</th>
            <th width="7%">NO RM</th>
            <th width="15%">Nama Pasien</th>
            <th width="3%">Jenis Kelamin</th>
            <th width="5%">Umur</th>
            <th width="5%">Cara Bayar</th>
            <th width="10%">Klinik</th>
            <th width="8%">Kunjungan B/L</th>
            <th width="8%">Jenis Kasus B/L</th>
            <th width="5%">Dokter</th>
            <th width="5%">Cara Keluar</th>
           </tr>
        </tfoot>           
    </table>                                               
      <p>&nbsp;</p>
    </div>
  </div>
</section>
<?= $this->endSection() ?>
<?= $this->section('add_script') ?>
<script type="text/javascript">
$(document).ready( function () {
   <?=$add_js?>

   // Sembunyikan opsi IGD dari dropdown poliklinik
   $('#selklinik option').each(function() {
       if($(this).text().toUpperCase().indexOf('IGD') !== -1) {
           $(this).remove();
       }
   });

   //datatables
var otable = $("#listdata").DataTable({
    dom: '<"container-fluid"<"row"<"col"l><"col"B><"col"f>>>rt<"container-fluid"<"row"<"col"i><"col"p>>>',
    "processing": true,
    "serverSide": true,
    "responsive": true,  
    "autoWidth": false,
    orderCellsTop: "true",
    fixedHeader: "true",
    select: "true",
    buttons: [
    {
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
      text : 'ColVis',
      className: 'btn btn-xs btn-primary'
    }
    ],
    "ajax": {
      "url": "<?=base_url('rekammedis/carabayar_getdata')?>",
        "type": "POST",
        "data": function ( data ) {
            var tgl1 = $('#txttgl1').val();
            var tgl2 = $('#txttgl2').val();
            var klinik = $('#selklinik').val() || [];
            var carabayar = $('#selcarabayar').val() || [];
            
            data.klinik = klinik;
            data.tgl1 = tgl1;
            data.tgl2 = tgl2 !== '' ? tgl2 : tgl1;
            data.tgl3 = $('#txttgl3').val();
            data.dokter = $('#seldokter').val();
            data.carabayar = carabayar;
            
            // Update summary display
            updateSummary();
        },
        "dataType": "json"
    },
    "order": [[1, "desc"]],
    "lengthMenu": [[15, 30, 50, -1], [15, 30, 50, "All"]],
    "columnDefs": [
    {
        "targets": [0],
        "searchable": false,
        "orderable": false,
        "visible": true
    },  {
        "targets": [10],
        "searchable": false,
        "orderable": false,
        "visible": true
    }],
    "initComplete": function(){ 
      $("#listdata").show();
      updateSummary();
    }
  });
//otable.buttons().container().appendTo('#data_wrapper .col-md-6:eq(0)');  
otable.buttons().container()
  .appendTo( '#listdata_wrapper .col-sm-6:eq(0)' );
$('#btn-filter').click(function(){ 
  otable.draw();
});
$('#btn-reset').click(function(){ 
    $('#myform1')[0].reset();
    otable.draw();  
    
});
var searchWait = 0;
var searchWaitInterval;
$('.dataTables_filter input')
.unbind() // leave empty here
.bind('input', function(e){ //leave input
  var item = $(this);
  searchWait = 0;
  if(!searchWaitInterval) searchWaitInterval = setInterval(function(){
      if(searchWait >= 3){
          clearInterval(searchWaitInterval);
          searchWaitInterval = '';
          searchTerm = $(item).val();
          otable.search(searchTerm).draw(); // change to new api
          searchWait = 0;
      }
      searchWait++;
  },200);
});
// initial datepicker
$('input[name="txttgl1"]').datepicker({
  changeMonth: true,
  changeYear: true,
  dateFormat: "dd-mm-yy", 
  yearRange: "-5:+0",
  defaultDate: "+1w",
  numberOfMonths: 1
});
$('input[name="txttgl2"]').datepicker({
  changeMonth: true,
  changeYear: true,
  dateFormat: "dd-mm-yy", 
  yearRange: "-5:+0",
  defaultDate: "+1w",
  numberOfMonths: 1
});

// Function to update summary display
function updateSummary() {
  var klinik = $('#selklinik').val() || [];
  var carabayar = $('#selcarabayar').val() || [];
  var totalRecords = $('#listdata tbody tr').length;
  
  // Get display names
  var klinikNames = [];
  $('#selklinik option:selected').each(function() {
    if ($(this).val() !== '') {
      klinikNames.push($(this).text());
    }
  });
  
  var carabayarNames = [];
  $('#selcarabayar option:selected').each(function() {
    if ($(this).val() !== '') {
      carabayarNames.push($(this).text());
    }
  });
  
  var klinikText = klinikNames.length > 0 ? klinikNames.join(', ') : 'Semua';
  var carabayarText = carabayarNames.length > 0 ? carabayarNames.join(', ') : 'Semua';
  
  $('#totalRecords').text(totalRecords);
  $('#filterKlinik').text(klinikText);
  $('#filterCaraBayar').text(carabayarText);
  $('#summaryContainer').show();
}
});

</script>
<?= $this->endSection() ?>