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
      <h3 class="card-title">Data</h3>

      <?=card_element()?>
    </div>
    <div class="card-body">
    <form role="form" name="myform1" id="myform1" method="post">
      <div class="row match-height pb-2">
        <div class="col-lg-2 col-md-2"><?=text_('txtnorm', '', '8', '','[NO RM]')?></div>
        <div class="col-lg-3 col-md-3"><?=text_('txtnama', '', '100', '','[Nama Pasien]')?></div>
        <div class="col-lg-3 col-md-3">	<?=$this->simrs->get_ruang('','')?></div>
        <div class="col-lg-4 col-md-4"><?=btn_filter_small()?> 	<?=btn_custom_small('btnreload','Reload Data','btn-success','<i class="fas fa-sync-alt"></i>')?></div>
      </div>
    </form>
    <p>&nbsp;</p>              
    <table id="listdata" class="table table-bordered table-striped table-hover table-responsive" cellspacing="0" width="100%">
        <thead class="bg-gradient-lightblue">
          <tr>
            <th width="3%">NO </th>
            <th width="7%">NO RM</th>
            <th width="15%">Nama Pasien</th>
            <th width="20%">Alamat</th>
            <th width="5%">Tgl Lahir</th>
            <th width="10%">Cara Bayar</th>
            <th width="8%">Tgl Masuk</th>
            <th width="8%">Tgl Keluar</th>
            <th width="15%">Nama Ruang</th>
            <th width="6%">No TT</th> 
            <th width="15%">Deposit</th>            
          </tr>
        </thead> 
        <tbody>
        </tbody>
        <tfoot class="bg-gradient-lightblue">
          <tr>
            <th width="3%">NO </th>
            <th width="7%">NO RM</th>
            <th width="15%">Nama Pasien</th>
            <th width="20%">Alamat</th>
            <th width="5%">Tgl Lahir</th>
            <th width="10%">Cara Bayar</th>
            <th width="8%">Tgl Masuk</th>
            <th width="8%">Tgl Keluar</th>
            <th width="15%">Nama Ruang</th>
            <th width="6%">No TT</th> 
            <th width="15%">Deposit</th>              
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
            "url": "<?=base_url('pembayaran/pasien_getdata_deposit')?>",
            "type": "POST",
            "data": function ( data ) {
                data.norm= $('#txtnorm').val();
                data.namapx = $('#txtnama').val(); 
                data.idkamar = $('#selkamar').val();
                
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
            if ( data[7] != "" )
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
   
}); /* e: doc ready */
</script>
<?= $this->endSection() ?>