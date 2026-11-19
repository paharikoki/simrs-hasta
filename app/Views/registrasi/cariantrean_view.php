<?php 
use App\Libraries\Lapp;
use App\Libraries\Lsimrs;
  $this->db2 = db_connect('dbantrian');
  $this->simrs = new Lsimrs();
  $this->request = \Config\Services::request();
  $q = $this->db2->query("SELECT a.* FROM antrian_register a WHERE a.STATUS!='terpanggil'");
?>
<dic class="row match-height mt-1 mb-3">
	<div class="col-3"><?=text_date('txttgl_mrs1',date('d-m-Y'),'10','','[Tgl Ambil 1]')?></div>
	<div class="col-3"><?=text_date('txttgl_mrs2',date('d-m-Y'),'10','','[Tgl Ambil 2]')?></div>
	<div class="col-6">
		<?=btn_filter_small()?>
			<?=btn_custom_small('btnreload','Reload Data','btn-success','<i class="fas fa-sync-alt"></i>')?>
	</div>
	
</dic>
<table id="listdata" class="table table-bordered table-hover" width="100%">
    <thead>
        <tr class="bg-gradient-lightblue">
					<th width="5%">No</th>
					<th width="10%">No. Antrian</th>
					<th width="15%">Tgl/Jam Ambil</th>
					<th width="15%">Tgl/Jam Panggil</th>
					<th width="15%">Selisih</th>
					<th width="15%">Jenis</th>
					<th width="15%">Reservasi</th>
					<th width="10%">Status</th>
        </tr>
    </thead>
    <tbody>
   
    </tbody>
</table>    
<script type="text/javascript">
$(document).ready(function() {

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
                  "url": "<?=base_url('registrasi/getdata_antrian')?>",
                  "type": "POST",
                  "data": function ( data ) {
                      data.tglmrs1 = $('#txttgl_mrs1').val();
                      data.tglmrs2 = $('#txttgl_mrs2').val();
                      console.log(data);
                     
                  },
                  "dataType": "json"
              },
              "order": [[3, "desc"]],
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
                searchTerm = ($(item).val() || '').trim();
                otable.search(searchTerm).draw(); // change to new api
                searchWait = 0;
            }
            searchWait++;
        },200);

    });


		 $('#listdata tbody').on('click', 'button#btn_pilih', function() {
        var idantrian = $(this).data('idantrian'); 
        var antrian = $(this).data('no');
				var jam_ambil = $(this).data('jam_ambil');
				var jam_panggil = $(this).data('jam_panggil');
				var selisih = $(this).data('selisih');
        var jenis_reservasi = $(this).data('jenis_reservasi') || $(this).data('jenis_resrevasi') || '';
				var kode_reservasi = $(this).data('kode_reservasi');
        $('#txt_idantrian').val(idantrian);
				$('#txt_noantrian').val(antrian);
				$('#txt_ambilantrian').val(jam_ambil);
				$('#txt_panggilantrian').val(jam_panggil);
				$('#txt_selisihantrian').val(selisih);
					if (kode_reservasi!='') {
						$('#regonline').prop('checked',true);
						if (jenis_reservasi !== '') {
							$('#seljenis_reservasi').val(jenis_reservasi).trigger('change');
						} else {
							$('#seljenis_reservasi').val('').trigger('change');
						}
						$('#txt_noreservasi').val(kode_reservasi);
						$('#noreservasi').show();
					}  else {
							$('#regonline').prop('checked',false);
							$('#txt_noreservasi').val('');
							$('#noreservasi').hide();
					}
			
				$('#myModal').modal('hide');
      });
});
</script>
