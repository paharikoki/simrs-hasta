<?php 
use App\Models\Mapp;
use App\Models\Mreg;
use App\Libraries\Lsimrs;
$this->request = \Config\Services::request();
$this->mapp = new Mapp();
$this->mreg = new Mreg();
$this->simrs = new Lsimrs();
?>
<?= $this->extend('tpl/main') ?>
<?= $this->section('content') ?>
<section class="content">
  <div class="card card-outline card-info">
    <div class="card-header">
      <h3 class="card-title"><i class="fa fa-user-md"></i> Pendaftaran Rawat Inap</h3>

      <?=card_element()?>
    </div>
    <div class="card-body">
    <form role="form" name="myform1" id="myform1" method="post">
      <div class="row match-height pb-2">
        <div class="col-lg-3 col-md-3"><?=text_('txtnorm', '', '10', '','[NO RM]')?></div>
        <div class="col-lg-3 col-md-3"><?=text_('txtnama', '', '100', '','[Nama Pasien]')?></div>
        <div class="col-lg-3 col-md-3"><?=text_date('txttgl_daftar1',''.date('d-m-Y').'','20','','[Tgl Order Ranap 1]')?></div>
        <div class="col-lg-3 col-md-3"><?=text_date('txttgl_daftar2',''.date('d-m-Y').'','20','','[Tgl Order Ranap 2]')?></div>
      </div>  
      <div class="row match-height pb-2">
        <div class="col-lg-3 col-md-3"><?=$this->simrs->poliklinik('',0)?></div>
        <div class="col-lg-3 col-md-3"><?=$this->simrs->penjamin('',0)?></div>
        <div class="col-lg-4 col-md-4"><?=btn_filter_small()?></div>
      </div>  
    </form>
    <p>&nbsp;</p>   
     <table id="listdata" class="table table-bordered table-striped table-hover" cellspacing="0" width="100%">
        <thead class="bg-gradient-lightblue">
          <tr>         
            <th width="5%">No</th>
            <th width="7%">Tgl Rujuk/Order</th>
            <th width="10%">NORM</th>
            <th width="13%">Nama Pasien</th>
            <th width="7%"> Tgl Lahir</th>
            <th width="20%">Alamat</th>
            <th width="10%">Dari Klinik</th>
            <th width="8%">Nama Dokter</th>
            <th width="10%">Cara Bayar</th>
            <th width="10%">Daftar</th>
          
          </tr>
        </thead> 
        <tbody>
        </tbody>
        <tfoot class="bg-gradient-lightblue">
          <tr>
          <th width="5%">No</th>
          <th width="7%">Tgl Rujuk</th>
            <th width="10%">NORM</th>
            <th width="13%">Nama Pasien</th>
            <th width="7%"> Tgl Lahir</th>
            <th width="20%">Alamat</th>
            <th width="10%">Dari Klinik</th>
            <th width="8%">Nama Dokter</th>
            <th width="10%">Cara Bayar</th>
            <th width="10%">Daftar</th>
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


   $('#listdata tbody').on('click', 'input#btnbatal', function () {
	 if(confirm('Apakah Mau Membatalkan Pasien ini?')){
		var kode	= $(this).attr('kode');
		
		$.post('<?=base_url()?>registrasi/batal_order_ranap',{kode:kode},function(data){
			window.location="<?=base_url()?>registrasi/datapasienrawatinap";
		});
	 } 
	});
	
	$(".select2").select2();
 

   $( "#txttgl_daftar1" ).datepicker({
    changeMonth: true,
    changeYear: true,
    dateFormat: "dd-mm-yy", 
    yearRange: "-1:+0",
    defaultDate: "+1w",
    changeMonth: true,
    numberOfMonths: 1,
    onClose: function( selectedDate ) {
    $( "#txttgl_daftar2" ).datepicker( "option", "minDate", selectedDate );
    }
  });
  $( "#txttgl_daftar2" ).datepicker({
    changeMonth: true,
    changeYear: true,
    dateFormat: "dd-mm-yy", 
    yearRange: "-1:+0",
    defaultDate: "+1w",
    changeMonth: true,
    numberOfMonths: 1,
    onClose: function( selectedDate ) {
    $( "#txttgl_daftar1" ).datepicker( "option", "maxDate", selectedDate );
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
                  "url": "<?=base_url('registrasi/pasien_getdata_orderranap')?>",
                  "type": "POST",
                  "data": function ( data ) {
                      data.norm= $('#txtnorm').val();
                      data.namapx = $('#txtnama').val();
                      data.tgldaftar1 = $('#txttgl_daftar1').val();
                      data.tgldaftar2 = $('#txttgl_daftar2').val();
                      data.klinik = $('select#selklinik').val();
                      data.penjamin = $('select#selpenjamin').val();

                      console.log($('#txttgl_daftar2').val());
                     
                  },
                  "dataType": "json"
              },
              "order": [[1, "asc"]],
              "lengthMenu": [[15, 30, 50, -1], [15, 30, 50, "All"]],
              "columnDefs": [
              {
                  "targets": [0],
                  "searchable": false,
                  "orderable": false,
                  "visible": true
              },  {
                  "targets": [1],
                  "searchable": true,
                  "orderable": true,
                  "visible": true
              }],
              "initComplete": function(){ 
                 $("#listdata").show(); 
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
   
    <?php
$message=session()->get('message');
if ($message!='') { ?>
  toastr.options.positionClass = 'toast-bottom-full-width'; 
  toastr.success('<?=$message?>');
<?php }
?>
}); /* e: doc ready */
</script>
<?= $this->endSection() ?>