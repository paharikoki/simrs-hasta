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
echo $this->include('master/forms/ftarif');
?>
<section class="content">
  <div class="card card-outline card-info">
    <div class="card-header">
      <h3 class="card-title">Data</h3>
      <?=card_element()?>
    </div>
    <div class="card-body">
     
     
    <form role="form" name="myform2" id="myform2" method="post">
                <div class="row match-height pb-3">
                  <div class="col-lg-3 col-md-3"><?=text_('txtnama1', '', '50', '','[Nama Tarif]')?></div>
                  <div class="col-lg-3 col-md-3"> <select id="selkelompok_pasien1" name="selkelompok_pasien1"
        class="required form-control form-control-sm" data-toggle="tooltip"
        data-placement="top" title="[Pilih Kelompok Pasien]">
        <option value="">[Pilih Kelompok Pasien]</option>
<?php       
$qkel = $this->mapp->qkelompok_pasien();
foreach ($qkel->getResult('array') as $rkel) :
echo  '<option value="'.$rkel['ID'].'">'.$rkel['NAMA'].'</option>';
endforeach;
?>
                </select></div>
                  <div class="col-lg-3 col-md-3"><?php 
                $output=''; $qkel = $this->mapp->qkelompoktarif(0);
                $output .= '<select name="selkelompok_tarif1" id="selkelompok_tarif1" class="form-control form-control-sm required" data-toggle="tooltip"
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
                                    <thead class="bg-gradient-cyan">
                                        <tr>
                                            <th width="15%">Kode Tarif</th>
                                            <th width="15%">Nama Tarif</th>
                                            <th width="7%">Kelompok Pasien</th>
                                            <th width="10%">Kelompok Tarif</th>
                                            <th width="7%">Kelompok Eklaim</th>
                                            <th width="10%">Departemen</th>
                                            <th width="7%">Satuan</th>
                                            <th width="7%">Tarif</th>
                                            <th width="7%">Status</th>
                                        </tr>
                                    </thead>
                                    <tbody>

                                    </tbody>
                                      <tfoot class="bg-gradient-cyan">
                                        <tr>
                                            <th width="15%">Kode Tarif</th>
                                            <th width="15%">Nama Tarif</th>
                                            <th width="7%">Kelompok Pasien</th>
                                            <th width="10%">Kelompok Tarif</th>
                                            <th width="7%">Kelompok Eklaim</th>
                                            <th width="10%">Departemen</th>
                                            <th width="7%">Satuan</th>
                                            <th width="7%">Tarif</th>
                                            <th width="7%">Status</th>
                                           
                                        </tr>
                                    </tfoot>
                                </table>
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
                "url": "<?=base_url()?>/master/tarif_getdata",
                "type": "POST",
                "data": function ( data ) {
                    data.nama = $('#txtnama1').val();
                    data.kelompok_pasien = $('select#selkelompok_pasien1').val();
                    data.kelompok_tarif = $('select#selkelompok_tarif1').val();
                   console.log(data.nama);
                  },
                "dataType": "json"
            },
            "order": [
                [0, "desc"]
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
                },
                {
                    "targets": [4],
                    "searchable": true,
                    "orderable": true,
                    "visible": true
                },
                {
                    "targets": [5],
                    "searchable": true,
                    "orderable": true,
                    "visible": true
                },
                {
                    "targets": [6],
                    "searchable": true,
                    "orderable": true,
                    "visible": true
                },
                {
                    "targets": [7],
                    "searchable": true,
                    "orderable": true,
                    "visible": true
                },
                {
                    "targets": [8],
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

       

}); /* e: doc ready */
</script>
<?= $this->endSection() ?>