<?= $this->extend('tpl/main') ?>
<?= $this->section('content') ?>
<section class="content">
  <div class="card card-outline card-info">
    <div class="card-header">
      <h3 class="card-title">Data Semua Pasien</h3>
      <?=card_element()?>
    </div>
    <div class="card-body">
    <form role="form" name="myform1" id="myform1" method="post">
      <div class="row match-height pb-2">
        <div class="col-lg-3 col-md-3"><?=text_('txtnorm', '', '10', '','[NO RM]')?></div>
        <div class="col-lg-3 col-md-3"><?=text_('txtnama', '', '100', '','[Nama Pasien]')?></div>
        <div class="col-lg-3 col-md-3"><?=text_date('txttgl_lahir','','20','','[Tgl Lahir]')?></div>
        <div class="col-lg-3 col-md-3"><?=text_('txtno_ktp', '', '30', '','[NO KTP]')?></div>
      </div>  
      <div class="row match-height pb-2">
        <div class="col-lg-3 col-md-3"><?=text_('txtnama_ayah', '', '50', '','[Nama Ayah]')?></div>
        <div class="col-lg-3 col-md-3"><?=text_('txtnama_ibu', '', '50', '','[Nama Ibu]')?></div>
        <div class="col-lg-4 col-md-4"><?=btn_filter_small()?></div>
      </div>  
    </form>
    <p>&nbsp;</p>   
     <table id="listdata" class="table table-bordered table-striped table-hover table-responsive" cellspacing="0" width="100%" align="center">
        <thead class="bg-gradient-lightblue">
          <tr>         
            <th width="5%">No</th>
            <th width="10%">Action</th>
            <th width="12%">Nama Pasien</th>
            <th width="5%">No RM</th>
            <th width="7%"> Tgl Lahir</th>
            <th width="18%">Alamat</th>
            <th width="10%">NO KTP</th>
            <th width="3%">L/P</th>
            <th width="8%">No Telp</th>
            <th width="7%">Awal Daftar</th>
            <th width="7%">Nama Ayah</th>
            <th width="7%">Nama Ibu</th>
            <th width="7%">Cara Bayar</th>
          </tr>
        </thead> 
        <tbody>
        </tbody>
        <tfoot class="bg-gradient-lightblue">
          <tr>
            <th width="5%">No</th>
            <th width="10%">Action</th>
            <th width="12%">Nama Pasien</th>
            <th width="5%">No RM</th>
            <th width="7%">Tgl Lahir</th>
            <th width="18%">Alamat</th>
            <th width="10%">NO KTP</th>
            <th width="3%">L/P</th>
            <th width="8%">No Telp</th>
            <th width="7%">Awal Daftar</th>
            <th width="7%">Nama Ayah</th>
            <th width="7%">Nama Ibu</th>
            <th width="7%">Cara Bayar</th>
          </tr>
        </tfoot>           
    </table>  
    <p>&nbsp;</p>                         
    </div>
  </div>
</section>
<?= $this->endSection() ?>
<?= $this->section('add_script') ?>
<!-- DataTables  & Plugins -->
<script src="<?=PLUGIN_URL?>datatables/jquery.dataTables.min.js"></script>
<script src="<?=PLUGIN_URL?>datatables-bs4/js/dataTables.bootstrap4.min.js"></script>
<script src="<?=PLUGIN_URL?>datatables-responsive/js/dataTables.responsive.min.js"></script>
<script src="<?=PLUGIN_URL?>datatables-responsive/js/responsive.bootstrap4.min.js"></script>
<script src="<?=PLUGIN_URL?>datatables-buttons/js/dataTables.buttons.min.js"></script>
<script src="<?=PLUGIN_URL?>datatables-buttons/js/buttons.bootstrap4.min.js"></script>
<script src="<?=PLUGIN_URL?>datatables-select/js/dataTables.select.min.js"></script>
<script src="<?=PLUGIN_URL?>datatables-select/js/select.bootstrap4.min.js"></script>
<script src="<?=PLUGIN_URL?>jszip/jszip.min.js"></script>
<script src="<?=PLUGIN_URL?>pdfmake/pdfmake.min.js"></script>
<script src="<?=PLUGIN_URL?>pdfmake/vfs_fonts.js"></script>
<script src="<?=PLUGIN_URL?>datatables-buttons/js/buttons.html5.min.js"></script>
<script src="<?=PLUGIN_URL?>datatables-buttons/js/buttons.print.min.js"></script>
<script src="<?=PLUGIN_URL?>datatables-buttons/js/buttons.colVis.min.js"></script>
<script src="<?=PLUGIN_URL?>jquery-ui/daterangepicker.min.js"></script>
<script>
 $(document).ready(function() {
    $("#txttgl_lahir").datepicker({
        changeMonth: true,
        changeYear: true,
        dateFormat: "dd-mm-yy",
        yearRange: "-100:+0",
        defaultDate: "+1w",
        changeMonth: true,
        numberOfMonths: 1,
      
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
                  "url": "<?=base_url('registrasi/pasien_getdata')?>",
                  "type": "POST",
                  "data": function ( data ) {
                      data.norm= $('#txtnorm').val();
                      data.namapx = $('#txtnama').val();
                      data.tgllahir = $('#txttgl_lahir').val();
                      data.noktp = $('#txtno_ktp').val();
                      data.namaayah = $('#txtnama_ayah').val();
                      data.namaibu = $('#txtnama_ibu').val();
                      //console.log(data.norm);
                  },
                  "dataType": "json"
              },
              "order": [[2, "asc"]],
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