<?= $this->extend('tpl/main') ?>
<?= $this->section('content') ?>
<?php
use App\Models\Mapp;
$this->mapp = new Mapp();
use App\Libraries\Lapp;
$this->lapp = new Lapp();
use App\Libraries\Lsimrs;
$this->simrs = new Lsimrs();
$this->request = \Config\Services::request();
echo $this->include('master/forms/fjadwal_dokter');
?>
<section class="content">
  <div class="card card-outline card-info">
    <div class="card-header">
      <h3 class="card-title">Data</h3>
      <?=card_element()?>
    </div>
    <div class="card-body">
    <form role="form" name="myform1" id="myform1" method="post">
      <div class="row pb-4">
        <div class="col-3">
        <?=$this->simrs->get_alldokter_1('','','seldokter1')?>	
        </div>
        <div class="col-3">
        <?=$this->simrs->poliklinik_1('','','selklinik1')?>	
        </div>
      
        <div class="col-3">
       <?php $array_item = nama_hari();
        echo  select_keyval('selhari','',$array_item,'','Hari'); ?>
        
        </div>
        <div class="col-3">
       
       <?=btn_filter_small()?>
        </div>
      </div>  
     
      </form>
                <table id="data" class="table table-bordered table-striped table-hover table-responsive" width="100%">
                  <thead class="bg-gradient-lightblue">
                    <tr>
                      <th width="5%">No</th>
                      <th width="20%">Dokter</th>
                      <th>Klinik</th>
                      <th>Hari</th>
                      <th>Jam</th>
                      <th>Kuota Pengunjung</th>
                      <th>Kuota JKN</th>
                      <th>Kuota Non JKN</th>
                      <th>Status Praktik</th>
                      <th>Catatan</th>
                      <th></th>
			          
                      
                    </tr>
                  </thead>
                  <tbody></tbody>
                  <tfoot class="bg-gradient-lightblue">
                    <tr>
                    <th width="5%">No</th>
                      <th width="20%">Dokter</th>
                      <th>Klinik</th>
                      <th>Hari</th>
                      <th>Jam</th>
                      <th>Kuota Pengunjung</th>
                      <th>Kuota JKN</th>
                      <th>Kuota Non JKN</th>
                      <th>Status Praktik</th>
                      <th>Catatan</th>
                      <th></th>
                  </tfoot>
                </table>
                </div>
  </div>
</section>
<?= $this->endSection() ?>
<?= $this->section('add_script') ?>
<script>
$(document).ready(function() {
    <?=$add_js?>
    var otable = $("#data").DataTable({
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
                  "url": "<?=base_url('master/jadwaldokter_getdata')?>",
                  "type": "POST",
                  "data": function ( data ) {
                      data.dokter = $('#seldokter1').val();
                      data.klinik = $('#selklinik1').val();
                      data.hari = $('#selhari').val();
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

    $('#txtkuota_jkn').on('keyup input',function(){	
      var kuota_jkn = $('#txtkuota_jkn').val();
      var kuota = $('#txtkuota').val();
      var selisih = parseInt(kuota) - parseInt(kuota_jkn);
      $('#txtkuota_nonjkn').val(selisih);
	  });
}); /* e: doc ready */
</script>

<?= $this->endSection() ?>