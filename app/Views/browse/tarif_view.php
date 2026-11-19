<?php

use App\Models\Mapp;
$this->mapp = new Mapp();
use App\Libraries\Lapp;
$this->lapp = new Lapp();
use App\Libraries\Lsimrs;
$this->lsimrs = new Lsimrs();
$this->request = \Config\Services::request();
?>
<section class="content text-sm">	
<form role="form" name="myform2" id="myform2" method="post">
                <div class="row match-height pb-3">
                  <div class="col-lg-3 col-md-3"><?=text_('txtnama1', '', '100', '','[Nama Tarif]')?></div>
                  <div class="col-lg-3 col-md-3"><select id="selkelompok_pasien1" name="selkelompok_pasien1"
        class="required form-control form-control-sm" data-toggle="tooltip"
        data-placement="top" title="[Pilih Kelompok Pasien]">
        <option value="">[Pilih Kelompok Pasien]</option>
<?php       
$qkel = $this->mapp->qkelompok_pasien();
foreach ($qkel->getResult('array') as $rkel) :
echo  '<option value="'.$rkel['ID'].'">'.$rkel['NAMA'].'</option>';
endforeach;
?> </select></div>
                  <div class="col-lg-3 col-md-3"><?php 
                $output=''; $qkel = $this->mapp->qkelompoktarif(0);
                $output .= '<select name="selkelompok_tarif" id="selkelompok_tarif1" class="form-control form-control-sm required" data-toggle="tooltip"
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
                                            <th width="10%">Kelompok Tarif</th>
                                            <th width="7%">Kelompok Eklaim</th>
                                        </tr>
                                    </thead>
                                    <tbody>

                                    </tbody>
                                      <tfoot class="bg-gradient-lightblue">
                                        <tr>
                                           
                                            <th width="15%">Nama Tarif</th>
                                            <th width="10%">Kelompok Tarif</th>
                                            <th width="7%">Kelompok Eklaim</th>
                                           
                                        </tr>
                                    </tfoot>
                                </table>
    </section>
 

<script>

$(document).ready(function(){


$(document).on('click', '#pilih', function(event) {
 var idnum	= $(this).attr('idnum');
var nama_tarif	= $(this).attr('nmtarif');	
var id_tarif	= $(this).attr('kode');		
		$('input#txttarif').val(nama_tarif);
		$('input#txtid_tarif').val(id_tarif);
		 $('#myModal').modal('hide');
   


  });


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
                "url": "<?=base_url()?>browse/tarif_getdata",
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


});
</script>
