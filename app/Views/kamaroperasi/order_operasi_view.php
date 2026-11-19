<?php
use App\Models\Mapp;
use App\Models\Mrajal;
use App\Models\Mok;
use App\Libraries\Lsimrs;
use App\Libraries\Lapp;
$this->request = \Config\Services::request();
$this->mapp = new Mapp();
$this->mrajal = new Mrajal();
$this->mok = new Mok();
$this->simrs = new Lsimrs();
$this->lapp = new Lapp();
$this->db = db_connect();
?>
<?= $this->extend('tpl/main') ?>
<?= $this->section('content') ?>
<section class="content">
  <div class="card card-outline card-info">
    <div class="card-header">
      <h3 class="card-title">Data Order Kamar Operasi</h3>

      <?=card_element()?>
    </div>
    <div class="card-body">
    <form role="form" name="myform1" id="myform1" method="post">
                <div class="row match-height pb-2">
                  <div class="col-lg-3 col-md-3"><?=text_('txtnorm', '', '8', '','[NO RM]')?></div>
                  <div class="col-lg-3 col-md-3"><?=text_('txtnama', '', '100', '','[Nama Pasien]')?></div>
                  <div class="col-lg-3 col-md-3"><?=text_date('txttgl_mrs1',date('d-m-Y'),'10','','[Tgl Permintaan 1]')?></div>
                  <div class="col-lg-3 col-md-3"><?=text_date('txttgl_mrs2',date('d-m-Y'),'10','','[Tgl Permintaan 2]')?></div>
                </div>  
                <div class="row match-height pb-2">
								
                  <div class="col-lg-3 col-md-3"> 
                    
                    <?php
                      echo $this->simrs->penjamin();
                    ?>  
                
                  </div>
									<div class="col-lg-3 col-md-3">
                  
                    <?=btn_filter_small()?>
                  </div>
								  <div class="col-lg-2 col-md-2">
									  <?=btn_custom_small('btnreload','Reload Data','btn-success','<i class="fas fa-sync-alt"></i>')?>
									</div>
							</div>
					
							
            </form>
            <p>&nbsp;</p>  

            <table id="listdata" class="table table-bordered table-striped table-hover table-responsive" cellspacing="0" width="100%" align="center">
            <thead class="bg-gradient-lightblue">
              <tr>
                <th width="3%">NO </th>
								<th width="15%">Tgl Order</th>
								<th width="7%">Tgl Rencana Operasi</th>
                <th width="7%">NO RM</th>
                <th width="15%">Nama Pasien</th>
                <th width="15%">Alamat</th>	
								<th width="8%">Tgl Lahir </th>
								<th width="10%">Asal Order / NOTT</th>
                <th width="20%">Nama Operasi</th>
                <th width="10%">Diagnosa</th>
                <th width="10%">C/E</th>
								<th width="10%">Dokter Pengirim</th>
								<th width="10%">Cara Bayar / Kelas</th>
                <th width="10%">Diorder Oleh</th>
              </tr>
                      
            </thead> 
            <tbody> </tbody>
            <tfoot class="bg-gradient-lightblue">
              <tr>
                <th width="3%">NO </th>
								<th width="15%">Tgl Order</th>
								<th width="7%">Tgl Rencana Operasi</th>
                <th width="7%">NO RM</th>
                <th width="15%">Nama Pasien</th>
                <th width="15%">Alamat</th>	
								<th width="8%">Tgl Lahir </th>
								<th width="10%">Asal Order / NOTT</th>
                <th width="20%">Nama Operasi</th>
                <th width="10%">Diagnosa</th>
                <th width="10%">C/E</th>
								<th width="10%">Dokter Pengirim</th>
								<th width="10%">Cara Bayar / Kelas</th>
                <th width="10%">Diorder Oleh</th>
              </tr>
            </tfoot>           
            </table>                          
            <p>&nbsp;</p>
    </div>
  </div>
</section>
<?= $this->endSection() ?>
<?= $this->section('add_script') ?>
<link href="<?=PLUGIN_URL?>jquery-ui/jquery-ui-timepicker-addon.min.css" rel="stylesheet" type="text/css">
<script src="<?=PLUGIN_URL?>jquery-ui/jquery-ui-timepicker-addon.min.js"></script> 
<script type="text/javascript">
$(document).ready( function () {
  <?=$add_js?>
  $.ajaxSetup({
  async: true,
  cache: true 
  });

  $(".select2").select2();
  
  $( "#txttgl_mrs1" ).datepicker({
    changeMonth: true,
    changeYear: true,
    dateFormat: "dd-mm-yy", 
    yearRange: "-1:+0",
    defaultDate: "+1w",
    changeMonth: true,
    numberOfMonths: 1,
    onClose: function( selectedDate ) {
    $( "#txttgl_mrs2" ).datepicker( "option", "minDate", selectedDate );
    }
  });
  $( "#txttgl_mrs2" ).datepicker({
    changeMonth: true,
    changeYear: true,
    dateFormat: "dd-mm-yy", 
    yearRange: "-1:+0",
    defaultDate: "+1w",
    changeMonth: true,
    numberOfMonths: 1,
    onClose: function( selectedDate ) {
    $( "#txttgl_mrs1" ).datepicker( "option", "maxDate", selectedDate );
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
                extend: 'colvis',
                text : 'ColVis',
                className: 'btn btn-xs btn-primary'
              }
              ],
              "ajax": {
                  "url": "<?=base_url('kamaroperasi/pasien_getdata_orderok')?>",
                  "type": "POST",
                  "data": function ( data ) {
                      data.norm= $('#txtnorm').val();
                      data.namapx = $('#txtnama').val();
                      data.tglmrs1 = $('#txttgl_mrs1').val();
                      data.tglmrs2 = $('#txttgl_mrs2').val();
                      data.jnspenjamin = $('select#seljenis_penjamin').val();
                    
                      console.log(data.jnspenjamin);  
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
                  "targets": [1],
                  "searchable": false,
                  "orderable": false,
                  "visible": true
              }],
              "initComplete": function(){ 
                $("#listdata").show(); 
              }
          });
      otable.buttons().container()
        .appendTo( '#listdata_wrapper .col-sm-6:eq(0)' );
      $('#btn-filter,#btnreload').on('click', function(){ 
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

    
  $('#listdata tbody').on('click', 'button#btnproses_order', function (e) {  
    e.preventDefault();
    var kode = $(this).attr('kode');
    popUp('<?=base_url()?>kamaroperasi/proses_order_ok/'+kode);
  })


  $('#listdata tbody').on('click', 'button#btndel_order', function () {    
		if(confirm('Apakah Mau Membatalkan Order ini?')){
			var kode 	= $(this).attr('kode');
			$.post('<?=base_url()?>kamaroperasi/batal_order_ok',{kode:kode},function(data){
				/*window.location="<?=base_url()?>kamaroperasi";*/
        otable.draw();
			});
		} 
	});
}); /* e: doc ready */
</script>
<?= $this->endSection() ?>