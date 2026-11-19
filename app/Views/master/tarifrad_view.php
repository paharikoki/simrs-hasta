<?= $this->extend('tpl/main') ?>
<?= $this->section('content') ?>
<?php
use App\Models\Mapp;
$this->mapp = new Mapp();
use App\Libraries\Lapp;
$this->lapp = new Lapp();
use App\Libraries\Lsimrs;
$this->lsimrs = new Lsimrs();
$this->request = \Config\Services::request();
if(session()->getFlashdata('msg')):
    echo '<div class="alert alert-success">'.session()->getFlashdata('msg').'</div>';
endif;
echo $this->include('master/forms/ftarif_rad');
?>
<section class="content">
  <div class="card card-outline card-info">
    <div class="card-header">
      <h3 class="card-title">Data</h3>
      <?=card_element()?>
    </div>
    <div class="card-body">
     
     <div class="row match-height">
        <div class="col-lg-12 col-md-12">
    <form role="form" name="myform2" id="myform2" method="post">
                <div class="row match-height pb-3">
                  <div class="col-lg-3 col-md-3"><?=text_('txtnama1', '', '50', '','[Nama Tarif]')?></div>
                  <div class="col-lg-3 col-md-3"><?php $array_item=['Aktif'=>1,'Tidak Aktif'=>0]; echo select_keyval('selstatus1','',$array_item,'','Status'); ?></div>
                  <div class="col-lg-3 col-md-3"><?php 
                $output=''; $qkel = $this->mapp->qkelompoktarif_1($addwhere=' AND ID IN (19,20,21,37)');
                $output .= '<select name="selkelompok_tarif1" id="selkelompok_tarif1" class="select2 form-control form-control-sm required" data-toggle="tooltip"
                 data-placement="top" title="[Pilih Kelompok Tarif]">';
                 $output .=  '<option value="">[Pilih Kelompok Tarif]</option>';
                 foreach ( $qkel->getResult('array') as $rkel) {
                     $output .=  '<option value="'.$rkel['ID'].'">'.$rkel['KODE'].'. '.$rkel['NAMA'].'</option>';

                 }
                 $output .=  '</select>';
                 echo $output; 
                 ?>

                 </div>
                  <div class="col-lg-3 col-md-3"><?=btn_filter_small()?></div>
                </div>  
</form>        
                                <table id="listdata" class="table table-bordered table-striped table-hover table-responsive"
                                    cellspacing="0" width="100%" align="center">
                                    <thead class="bg-gradient-lightblue">
                                        <tr>
                                          
                                            <th width="15%">Nama Tarif</th>
                                            <th width="10%">ID Tarif</th>
                                            <th width="10%">Kelompok Tarif</th>
                                            <th width="7%">Kelompok Eklaim</th>
                                            <th width="10%">Tarif</th>
                                            <th width="7%">Status</th>
                                        </tr>
                                    </thead>
                                    <tbody>

                                    </tbody>
                                      <tfoot class="bg-gradient-lightblue">
                                        <tr>
                                           
                                            <th width="15%">Nama Tarif</th>
                                            <th width="10%">ID Tarif</th>
                                            <th width="10%">Kelompok Tarif</th>
                                            <th width="7%">Kelompok Eklaim</th>
                                            <th width="10%">Tarif</th>
                                            <th width="7%">Status</th>
                                           
                                        </tr>
                                    </tfoot>
                                </table>
                                </div>
 
    
     </div>
                                </div>
  </div>
</section>
<?= $this->endSection() ?>
<?= $this->section('add_script') ?>
<script src="<?=PLUGIN_URL?>jquery-ui/jquery-ui-timepicker-addon.min.js"></script>
<script type="text/javascript">
$(document).ready( function () {
   <?=$add_js?>
    
       var otable = $("#listdata").DataTable({
            dom: '<"container-fluid"<"row"<"col"l><"col"B><"col"f>>>rt<"container-fluid"<"row"<"col"i><"col"p>>>',
			"processing": true,
			"serverSide": true,
			"responsive": true,  
			"autoWidth": false,
		
            buttons: [
				{
					extend: 'collection',
					text: 'Export',
					className: 'btn-primary btn-xs',
					buttons: ['copyHtml5', 'excelHtml5', 'csvHtml5', 'pdfHtml5']
				}
			],
            "ajax": {
                "url": "<?=base_url()?>master/tarifrad_getdata",
                "type": "POST",
                "data": function ( data ) {
                    data.nama = $('#txtnama1').val();
                    data.status = $('select#selstatus1').val();
                    data.kelompok_tarif = $('select#selkelompok_tarif1').val();
                //    console.log(data.nama);
                  },
                "dataType": "json"
            },
            "order": [
                [0, "asc"]
            ],
            "lengthMenu": [
                [15, 30, 50, -1],[15, 30, 50, "All"]
            ],
            "columnDefs": [{
                    "targets": [0],
                    "searchable": true,
                    "orderable": true,
                    "visible": true
                },
                {
                    "targets": [1],
                    "searchable": true,
                    "orderable": true,
                    "visible": true
                },
                {
                    "targets": [2],
                    "searchable": true,
                    "orderable": true,
                    "visible": true
                },
                {
                    "targets": [3],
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
      $('#btn-filter').click(function(){ 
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

    $('#listdata tbody').on('click', 'tr', function () {
        if ($(this).hasClass('selected')) {
            $(this).removeClass('selected');
        }
        else {
            otable.$('tr.selected').removeClass('selected');
            $(this).addClass('selected');
        }
        var data = otable.row( this ).data();
        var id =  data[0];
        console.log( data[0] );
        
    });

    

    $('#listdata tbody').on('click', '#btndel', function() {
            if (confirm('Apakah anda mau menghapus data ini?')) {
                var data = otable.rows($(this).closest('tr')[0]);
                var kode = $(this).attr('kode');
                $.post('<?=base_url()?>master/tarif_del', {
                    kode: kode
                }, function(data) {
                    otable.ajax.reload();
                });
            }
        });

        $( "#txttgl" ).datepicker({
changeMonth: true,
changeYear: true,
yearRange: "-1:+10",
dateFormat: "dd-mm-yy",
timeFormat: "HH:mm"
});

   

  $('#listdata tbody').on('click', '#detail_tarif', function () {
    var id = $(this).attr('data-id');
    popUp('<?=base_url()?>master/detail_tarif/'+id);
//   open_modal('Detail Tarif','<?=base_url()?>master/detail_tarif/'+id,'loading..');	
   
})
}); /* e: doc ready */
</script>
<?= $this->endSection() ?>