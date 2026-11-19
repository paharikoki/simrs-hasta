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
      <form method="get" name="cari" id="cari">
        <div class="row match-height">
          <div class="col-3">
              <?php echo $this->simrs->poliklinik($fsel = '', 1); ?> 
          </div>
          <div class="col-3">
              <?php echo text_date('txttgl1', date('d-m-Y'), '10', '','[Tanggal 1]'); ?>
          </div>
          <div class="col-3">
                <?php echo text_date('txttgl2', date('d-m-Y'), '10', '','[Tanggal 2]'); ?>
          </div>
          <div class="col-3">
              <?php echo $this->simrs->get_alldokter($fsel = '', ''); ?> 
          </div>
        </div>
        <div class="row match-height pt-2">
          <div class="col-3">
            <?php echo btn_filter_small(); ?>
          </div>
        </div>  
      </form>
      <p>&nbsp;</p>
    

    <table id="listdata" class="table table-bordered table-striped table-hover table-responsive" cellspacing="0" width="100%">
        <thead>
          <tr class="bg-gradient-lightblue">          
            <th width="3%">NO </th>
            <th width="7%">Tgl Periksa</th>
            <th width="15%">Nama Pasien</th>
            <th width="7%">NO RM</th>
            <th width="5%">Tgl Lahir</th>
            <th width="10%">Klinik</th>
            <th width="5%">Dokter</th>
            <th width="5%">Cara Keluar</th>
            <th width="5%">Dx 1</th>
            <th width="5%">Dx 2</th>
            <th width="5%">Dx 3</th>
            <th width="5%">Dx 4</th>
            <th width="5%">Dx 5</th> 
            <th width="5%">Prosedur 1</th>
            <th width="5%">Prosedur 2</th>
            <th width="5%">Prosedur 3</th>
            <th width="5%">Prosedur 4</th>
            <th width="5%">Prosedur 5</th> 
          </tr>
        </thead> 
        <tbody>
        </tbody>
        <tfoot>
          <tr class="bg-gradient-lightblue">
            <th width="3%">NO </th>
            <th width="7%">Tgl Periksa</th>
            <th width="15%">Nama Pasien</th>
            <th width="7%">NO RM</th>
            <th width="5%">Tgl Lahir</th>
            <th width="10%">Klinik</th>
            <th width="5%">Dokter</th>
            <th width="5%">Cara Keluar</th>
            <th width="5%">Dx 1</th>
            <th width="5%">Dx 2</th>
            <th width="5%">Dx 3</th>
            <th width="5%">Dx 4</th>
            <th width="5%">Dx 5</th> 
            <th width="5%">Prosedur 1</th>
            <th width="5%">Prosedur 2</th>
            <th width="5%">Prosedur 3</th>
            <th width="5%">Prosedur 4</th>
            <th width="5%">Prosedur 5</th> 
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
        "url": "<?=base_url('laporan/diagnosatindakan_getdata')?>",
        "type": "POST",
        "data": function ( data ) {
            data.klinik = $('#selklinik').val();
            data.tgl1 = $('#txttgl1').val();
            data.tgl2 = $('#txttgl2').val();
            data.dokter = $('#seldokter').val();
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

$( "#txttgl1" ).datepicker({
changeMonth: true,
changeYear: true,
dateFormat: "dd-mm-yy", 
yearRange: "-2:+0",
defaultDate: "+1w",
changeMonth: true,
numberOfMonths: 1,
onClose: function( selectedDate ) {
$( "#txttgl2" ).datepicker( "option", "minDate", selectedDate );
}
});
$( "#txttgl2" ).datepicker({
changeMonth: true,
changeYear: true,
dateFormat: "dd-mm-yy", 
yearRange: "-2:+0",
defaultDate: "+1w",
changeMonth: true,
numberOfMonths: 1,
onClose: function( selectedDate ) {
$( "#txttgl1" ).datepicker( "option", "maxDate", selectedDate );
}
});
});
</script>
<?= $this->endSection() ?>