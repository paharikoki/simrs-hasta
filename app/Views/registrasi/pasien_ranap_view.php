<?php
use App\Models\Mapp;
use App\Libraries\Lsimrs;
$this->request = \Config\Services::request();
$this->mapp = new Mapp();
$this->simrs = new Lsimrs();
?>
<?= $this->extend('tpl/main') ?>
<?= $this->section('content') ?>
<section class="content">
  <div class="card card-outline card-info">
    <div class="card-header">
      <h3 class="card-title">Data Pasien Rawat Inap</h3>

      <?=card_element()?>
    </div>
    <div class="card-body">
    <div class="card-body">
          <form role="form" name="myform1" id="myform1" method="post">
                <div class="row match-height pb-2">
                  <div class="col-lg-3 col-md-3"><?=text_('txtnorm', '', '8', '','[NO RM]')?></div>
                  <div class="col-lg-3 col-md-3"><?=text_('txtnama', '', '100', '','[Nama Pasien]')?></div>
                  <div class="col-lg-3 col-md-3"> <?php echo $this->simrs->penjamin(); ?></div>
                  <div class="col-lg-3 col-md-3"><?=$this->simrs->get_alldokter()?></div>
                </div>  
                <div class="row match-height pb-2">
									<div class="col-lg-3 col-md-3">
									<?=$this->simrs->get_ruang('','')?>

									</div>
									
										<div class="col-lg-3 col-md-3">
										<?=text_date('txttgl_mrs1','','10','','[Tgl MRS 1]')?>
										</div>
                    <div class="col-lg-3 col-md-3">
                    <?=text_date('txttgl_mrs2','','10','','[Tgl MRS 2]')?>
                    </div>
                    <div class="col-lg-3 col-md-3">
											<?php echo $this->simrs->get_statusmasukranap_multi($fsel=''); ?>
										</div>
								
							</div>
							<div class="row match-height pb-2">
            
									<div class="col-lg-3 col-md-3">
                    	<?=text_date('txttgl_krs1','','10','','[Tgl KRS 1]')?>
                 	</div>
								  <div class="col-lg-3 col-md-3">
                    	<?=text_date('txttgl_krs2','','10','','[Tgl KRS 2]')?>
                 	</div>

                  <div class="col-lg-3 col-md-3">
                  <label for="cekbelum" class="font-weight-normal"><input type="checkbox" value="1" name="cekbelum" id="cekbelum" class="text" checked> Belum Keluar</label><br>
                    
                    
                  </div>
                  <div class="col-lg-3 col-md-3">
                  <?php echo $this->simrs->get_statuskeluarranap_multi($fsel=''); ?>
                  </div>
              </div>  
							<div class="row match-height pt-1">
								  <div class="col-lg-3 col-md-3">
                    <?=btn_filter_small()?>
                  </div> 
                  <div class="col-lg-2 col-md-2">
                  <?=btn_custom_small('btnreload','Reload Data','btn-success','<i class="fas fa-sync-alt"></i>')?>
                  </div>
							 </div>	
            </form>
            <p>&nbsp;</p>  
      <table id="listdata" class="table table-bordered table-hover table-striped" cellspacing="0" width="100%">
        <thead class="bg-gradient-lightblue">
          <tr>
            <th width="3%">NO </th>
            <th width="6%">Surat</th> 
            <th>Tgl MRS Awal</th>
            <th width="6%">NO RM</th>
            <th width="6%">No Rawat</th>
            <th>Nama Pasien</th>
            <th>Alamat</th>
            <th>Tgl Lahir</th>
            <th>DPJP</th>
            <th>Cara Bayar / Kelas</th>
            <th>Status Masuk</th>
            <th>Status Keluar</th>
            <th>Tgl Masuk Kamar</th>
            <th>Tgl Keluar</th>
            <th>Nama Kamar / NoTT</th>
            <th>LOS</th>
            <th>PJ Pasien</th> 
            <th>PJ Alamat</th> 
            <th>PJ Telp</th>
            <th>Petugas</th>         
          </tr>
        </thead> 
        <tbody>
        </tbody>
        <tfoot class="bg-gradient-lightblue">
          <tr>
            <th width="3%">NO </th>
            <th width="6%">Surat</th> 
            <th>Tgl MRS Awal</th>
            <th width="6%">NO RM</th>
            <th width="6%">No Rawat</th>
            <th>Nama Pasien</th>
            <th>Alamat</th>
            <th>Tgl Lahir</th>
            <th>DPJP</th>
            <th>Cara Bayar / Kelas</th>
            <th>Status Masuk</th>
            <th>Status Keluar</th>
            <th>Tgl Masuk Kamar</th>
            <th>Tgl Keluar</th>
            <th>Nama Kamar / NoTT</th>
            <th>LOS</th>
            <th>PJ Pasien</th> 
            <th>PJ Alamat</th> 
            <th>PJ Telp</th>
            <th>Petugas</th>        
          </tr>
        </tfoot>           
    </table>                                               
      <p>&nbsp;</p>
    </div>
  </div>
</section>
<?= $this->endSection() ?>
<?= $this->section('add_script') ?>
<link rel="stylesheet" href="<?=PLUGIN_URL?>bs-multiselect/css/bootstrap-multiselect.css" type="text/css">
<script type="text/javascript" src="<?=PLUGIN_URL?>bs-multiselect/js/bootstrap-multiselect.js"></script>
<script type="text/javascript">
$(document).ready( function () {
   <?=$add_js?>

    $('#selmasuk').multiselect({
        nonSelectedText: '[Pilih Cara Masuk]',
        buttonWidth: 200,
        includeSelectAllOption: true,
        enableCaseInsensitiveFiltering: true,
        enableClickableOptGroups: true,
        filterPlaceholder: 'Cari...',
        enableFiltering: true,
        maxHeight: 450
    });

    $('#selkeluar').multiselect({
        nonSelectedText: '[Pilih Cara Keluar]',
        buttonWidth: 200,
        includeSelectAllOption: true,
        enableCaseInsensitiveFiltering: true,
        enableClickableOptGroups: true,
        filterPlaceholder: 'Cari...',
        enableFiltering: true,
        maxHeight: 450
    });
	
	var data = '<?=@$masuk1?>';
        var valArr = data.split(",");
        var i = 0, size = valArr.length;
        for (i; i < size; i++) {
            $('#selmasuk').multiselect('select', valArr[i]);
       }
	   
	var data1 = '<?=@$keluar1?>';
        var valArr = data1.split(",");
        var i = 0, size = valArr.length;
        for (i; i < size; i++) {
            $('#selkeluar').multiselect('select', valArr[i]);
       }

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
 
  $( "#txttgl_krs1" ).datepicker({
  changeMonth: true,
  changeYear: true,
  dateFormat: "dd-mm-yy", 
  yearRange: "-1:+0",
  defaultDate: "+1w",
  changeMonth: true,
  numberOfMonths: 1,
  onClose: function( selectedDate ) {
  $( "#txttgl_krs2" ).datepicker( "option", "minDate", selectedDate );
  }
});
$( "#txttgl_krs2" ).datepicker({
  changeMonth: true,
  changeYear: true,
  dateFormat: "dd-mm-yy", 
  yearRange: "-1:+0",
  defaultDate: "+1w",
  changeMonth: true,
  numberOfMonths: 1,
  onClose: function( selectedDate ) {
  $( "#txttgl_krs1" ).datepicker( "option", "maxDate", selectedDate );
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
                "url": "<?=base_url('registrasi/pasien_getdata_ranap')?>",
                "type": "POST",
                "data": function ( data ) {
                    data.norm= $('#txtnorm').val();
                    data.namapx = $('#txtnama').val();
                    data.tglmrs1 = $('#txttgl_mrs1').val();
                    data.tglmrs2 = $('#txttgl_mrs2').val();
                    data.idkamar = $('#selkamar').val();
                    data.tglkrs1 = $('#txttgl_krs1').val();
                    data.tglkrs2 = $('#txttgl_krs2').val();
                    data.cekbelum = $('#cekbelum:checked').val();
                    data.penjamin = $('select#selpenjamin').val();
                    data.dokter = $('#seldokter').val();
                    data.selmasuk = $('#selmasuk').val();
                    data.selkeluar = $('#selkeluar').val();
                   
                },
                "dataType": "json"
            },
            "order": [[2, "desc"]],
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
            "rowCallback": function( row, data, index ) {
                if ( data[13] != "" )
                {
                    $('td', row).css('background-color', '#ecc9c9');
                }
               
            },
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