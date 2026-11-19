<?php
use App\Models\Mapp;
use App\Libraries\Lsimrs;
use App\Helpers\BpjsHelper;
$this->request = \Config\Services::request();
$this->mapp = new Mapp();
$this->simrs = new Lsimrs();
$this->bpjshelper = new BpjsHelper();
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
  
      <form role="form" name="myform1" id="myform1" method="post">
      <div class="row match-height pb-2">
        <div class="col-lg-3 col-md-3"><?=text_('txtnorm', '', '10', '','[NO RM]')?></div>
        <div class="col-lg-3 col-md-3"><?=text_('txtnama', '', '100', '','[Nama Pasien]')?></div>
        <div class="col-lg-3 col-md-3"><?=text_date('txttgl_daftar1',date('d-m-Y'),'10','','[Tgl Kunjungan 1]')?></div>
        <div class="col-lg-3 col-md-3"><?=text_date('txttgl_daftar2',date('d-m-Y'),'10','','[Tgl Kunjungan 2]')?></div>
      </div>  
      <div class="row match-height pb-2">
        <div class="col-lg-3 col-md-3"><?php echo $this->simrs->poliklinik(); ?></div>
        <div class="col-lg-3 col-md-3"><?php echo $this->simrs->penjamin(); ?></div>
        <div class="col-lg-4 col-md-4"><?=btn_filter_small()?></div>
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
            <th width="10%">Proses</th>        
            <th width="7%">Tgl Kunjungan</th>
            <th width="7%">NO RM</th>
            <th width="19%">Nama Pasien</th>
            <th width="5%">Tgl Lahir</th>
            <th width="5%">B/L</th>
            <th width="10%">Klinik</th>
            <th width="8%">Reservasi Dari</th>
            <th width="7%">Kode Reservasi</th>
            <th width="10%">Status Pendaftaran</th>
            <th width="10%">Cara Bayar</th>
            <th width="15%">Petugas</th>
          </tr>
        </thead> 
       <tbody> </tbody>
        <tfoot class="bg-gradient-lightblue">
          <tr>
            <th width="3%">NO </th>
            <th width="10%">Proses</th>                  
            <th width="7%">Tgl Kunjungan</th>
            <th width="7%">NO RM</th>
            <th width="19%">Nama Pasien</th>
            <th width="5%">Tgl Lahir</th>
            <th width="5%">B/L</th>
            <th width="10%">Klinik</th>
            <th width="8%">Reservasi Dari</th>
            <th width="7%">Kode Reservasi</th>
            <th width="10%">Status Pendaftaran</th>
            <th width="10%">Cara Bayar</th>
            <th width="15%">Petugas</th>
          </tr>
        </tfoot>           
      </table>                                               
      <p>&nbsp;</p>
    </div>
  </div>
</section>
<?= $this->endSection() ?>
<?= $this->section('add_script') ?>
<script src="<?=PLUGIN_URL?>jquery-ui/daterangepicker.min.js"></script>
<script>
 $(document).ready(function() {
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
                  "url": "<?=base_url('registrasi/pasien_reservasi_getdata')?>",
                  "type": "POST",
                  "data": function ( data ) {
                      data.norm= $('#txtnorm').val();
                      data.namapx = $('#txtnama').val();
                      data.tglmrs1= $('#txttgl_daftar1').val();
                      data.tglmrs2= $('#txttgl_daftar2').val();
                      data.klinik = $('select#selklinik').val();
                      data.penjamin = $('select#selpenjamin').val();
                     
                      //console.log(data.norm);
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

    $('#listdata tbody').on('click', 'button#batal_daftar', function () {
      if(confirm('Apakah Mau Membatalkan Reservasi Pasien ini?')){
        var idx	= $(this).attr('idx');
        var kodebooking = $(this).attr('kodebooking');
        var keterangan ='batal reservasi pasien';
        $.post('<?=base_url()?>registrasi/batal_reservasi',{idx:idx})
                    .done(function(data) {
                        toastr.success("Berhasil Hapus Data");
                        otable.ajax.reload();
                  $.ajax({
									url: "<?= site_url('bpjsantrean/batalkan_antrean') ?>",
									type: "POST",
									dataType: "json",
									data: {
										kodebooking: kodebooking,
										keterangan: keterangan
									
									},
									success: function(result){
										console.log(result);
									}
								});

                    })
                    .fail(function(xhr) {
                        let msg = xhr.responseJSON?.error || "Gagal Hapus Data";
                        toastr.error(msg)
                    });
      }            
	  });

    $('#listdata tbody').on('click', 'button#btn_checkin', function () {
      
      	var kodebooking =  $(this).attr('kodebooking');
	var statusreservasi ='in';
   		$.ajax({
						url: "<?= site_url('bpjsantrean/checkin') ?>",
						type: "POST",
						dataType: "json",
						data: {
							booking: kodebooking,
							status : statusreservasi
						
						},
						success: function(result){
							toastr.success('Checkin Berhasil');
							console.log(result);
						},
						error: function(xhr){
					let msg = xhr.responseJSON?.error || "Gagal Checkin";
            toastr.error(msg);
						
					}
		        
								});
                  
	  });

     $('#listdata tbody').on('click', 'button#cetak_antrean', function () {
      var id_ant =  $(this).attr('idant');
      let urlCetak = "<?= site_url('antrian/cetak_antrean') ?>?id_ant=" + id_ant;
      window.open(urlCetak, '_blank', 'width=300,height=300');
    });
      
}); /* e: doc ready */     
</script>
<?= $this->endSection() ?>
