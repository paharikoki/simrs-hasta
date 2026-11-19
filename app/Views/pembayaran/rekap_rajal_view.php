<?php
use App\Models\Mapp;
use App\Models\Mreg;
use App\Models\Mrajal;
use App\Models\Mranap;
use App\Libraries\Lsimrs;
use App\Libraries\Lapp;
$this->request = \Config\Services::request();
$this->mapp = new Mapp();
$this->mreg = new Mreg();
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
      <h3 class="card-title">Rekap Petugas Rawat Jalan</h3>

      <?=card_element()?>
    </div>
    <div class="card-body">
    <form method="get" name="cari" id="cari">
      <div class="row match-height pb-2">
        <div class="col-lg-3 col-md-3">
        <select name="selpetugas" id="selpetugas" class="form-control form-control-sm select2">
           <option value="">[ Pilih Petugas ]</option>
          <?php 
            foreach ($this->db->query("select ID,FIRSTNAME,LASTNAME from employees where STATUSID=1 and LEVELID IN(1,2,3,6) order by FIRSTNAME ASC")->getResult() as $row) {
              echo '<option value="'.$row->ID.'">'.$row->FIRSTNAME.' '.$row->LASTNAME.'</option>';
            }
          ?>
           </select>
        </div>
        <div class="col-lg-2 col-md-2">
          <?=text_date('txttgl1',date('d-m-Y H:i'),'10','','[Periode 1]')?>
        </div>
        <div class="col-lg-2 col-md-2">
        <?=text_date('txttgl2',date('d-m-Y H:i'),'10','','[Periode 2]')?>
        </div>
        <div class="col-lg-3 col-md-3">
          <select name="selkelompok_tarif" id="selkelompok_tarif" class="form-control form-control-sm select2">
            <option value="">[ Pilih Kelompok Tarif ]</option>
            <?php 
            foreach ($this->db->query("select ID,NAMA from m_kelompok_tarif where STATUSID=1  order by NAMA ASC")->getResult() as $row) {
              echo '<option value="'.$row->ID.'">'.$row->NAMA.'</option>';
            }
          ?>
          </select>
        </div>
        <div class="col-md-2 col-2">
          <?= $this->simrs->penjamin_spesifik_1('selpenjamin', '', '', $addwhere = " AND ID<>'2' ") ?>
        </div>
      </div>  
      <duv class="row match-height pb-2">
        <div class="col-lg-3 col-md-3">
          <?=btn_filter_small()?>
        </div>
         <div class="col-lg-2 col-md-2">
         <?=btn_custom_small('btnreload','Reload Data','btn-success','<i class="fas fa-sync-alt"></i>')?>
        </div>
      </duv>
    </form>
      <p>&nbsp;</p>     
        
     
      <table id="listdata" class="table table-bordered table-striped table-hover table-responsive" cellspacing="0" width="100%" align="center">
        <thead class="bg-gradient-lightblue">
          <tr>
            <th width="3%">NO </th>
            <th width="8%">TANGGAL</th>
            <th width="10%">PETUGAS</th>
            <th width="19%">TINDAKAN</th>
            <th width="19%">GRUP TARIF</th>
            <th width="5%" align="right">Qty</th>
            <th width="10%" align="right">TARIF</th>
            <th width="10%" align="right">SUBTOTAL</th>
            <th width="10%">NAMA PASIEN</th>
            <th width="10%">NOMR</th>
            <th width="10%">KLINIK</th>
            <th width="15%">CARA BAYAR</th>
            <th width="15%">STATUS BAYAR</th>
          </tr>
        </thead> 
        <tbody>
        </tbody>

       <tfoot>
        <tr>
        <th colspan="7" style="text-align:right">TOTAL :</th>
        <th id="total_subtotal"></th>
        <th colspan="5"></th>
        </tr>
        </tfoot>           
      </table>                                               
        <p>&nbsp;</p>
    </div>
  </div>
</section>
<?= $this->endSection() ?>
<?= $this->section('add_script') ?>
<style>
  .text-end{
text-align:right;
}
</style>
<link rel="stylesheet" href="<?=PLUGIN_URL?>bs-multiselect/css/bootstrap-multiselect.css" type="text/css">
<script type="text/javascript" src="<?=PLUGIN_URL?>bs-multiselect/js/bootstrap-multiselect.js"></script>
<link href="<?=PLUGIN_URL?>jquery-ui/jquery-ui-timepicker-addon.min.css" rel="stylesheet" type="text/css">
<script src="<?=PLUGIN_URL?>jquery-ui/jquery-ui-timepicker-addon.min.js"></script> 
<script type="text/javascript">
$(document).ready( function () {
   <?=$add_js?>

$( "#txttgl1" ).datetimepicker({
changeMonth: true,
changeYear: true,
dateFormat: "dd-mm-yy", 
yearRange: "-2:+0",
defaultDate: "+1w",
changeMonth: true,
numberOfMonths: 1,
onClose: function( selectedDate ) {
$( "#txttgl2" ).datetimepicker( "option", "minDate", selectedDate );
}
});
$( "#txttgl2" ).datetimepicker({
changeMonth: true,
changeYear: true,
dateFormat: "dd-mm-yy", 
yearRange: "-2:+0",
defaultDate: "+1w",
changeMonth: true,
numberOfMonths: 1,
onClose: function( selectedDate ) {
$( "#txttgl1" ).datetimepicker( "option", "maxDate", selectedDate );
}
});

function rupiah(num)
{
return new Intl.NumberFormat('id-ID', {
minimumFractionDigits:2,
maximumFractionDigits:2
}).format(num);
}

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
                "url": "<?=base_url('pembayaran/rekaprajal_getdata')?>",
                "type": "POST",
                "data": function ( data ) {
                    data.petugas = $('#selpetugas').val();
                    data.tgl1 = $('#txttgl1').val();
                    data.tgl2 = $('#txttgl2').val();
                    data.kelompoktarif = $('#selkelompok_tarif').val();
                    data.penjamin = $('select#selpenjamin').val();
                  
                   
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
            },
            {
              "targets":6,
                render:function(data){
                return rupiah(data);
              },
               "className":"text-end"
            },
            {
              "targets":7,
                render:function(data){
                return rupiah(data);
              },
               "className":"text-end"
            },
            {
              "targets":5,
              "className":"text-end"
            }
            ],


            "initComplete": function(){ 
               $("#listdata").show(); 
            },
           footerCallback:function(row,data,start,end,display){

var api = this.api();

var total = api
.column(7,{page:'current'})
.data()
.reduce(function(a,b){
return Number(a) + Number(b);
},0);

$('#total_subtotal').html(rupiah(total));

}

        });
    otable.buttons().container()
      .appendTo( '#listdata_wrapper .col-sm-6:eq(0)' );
    $('#btn-filter,#btnreload').on('click',function(){ 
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
  



}); /* e: doc ready */
</script>
<?= $this->endSection() ?>