<?= $this->extend('tpl/main') ?>
<?= $this->section('content') ?>
<?php
use App\Models\Mapp;
$this->mapp = new Mapp();
$this->request = \Config\Services::request();
$get = $this->request->getGet();
$output ='';
echo $this->include('master/forms/fdesa');

?>
<section class="content">
  <div class="card card-info card-outline">
    <div class="card-header">
      <h3 class="card-title">Data</h3>

      <div class="card-tools">
      <button type="button" class="btn btn-tool" data-card-widget="maximize">
                    <i class="fas fa-expand"></i>
                  </button>
        <button type="button" class="btn btn-tool" data-card-widget="collapse" title="Collapse">
          <i class="fas fa-minus"></i>
        </button>
      
      </div>
    </div>
    <div class="card-body">
      <form role="form" name="myformFilter" id="myformFilter" method="post">
      <div class="row pb-4">
        <div class="col-3">
        <?php  
        $output.='<select name="selprovinsi_filter" id="selprovinsi_filter" class="select2 form-control form-control-sm" 
										title="[Pilih Provinsi]" style="width:100%;">
										<option value="">[Pilih Provinsi]</option>';
                   
                      $qprov = $this->mapp->qprovinsi(0);
                      foreach ($qprov->getResult('array') as $rprov) {
                      // $sel = ($rprov['IDPROVINSI']==$idprov)?' selected':'';  
                      $output.='<option value="'.$rprov['IDPROVINSI'].'">'.$rprov['NAMAPROVINSI'].'</option>';
                      }
                     
                 
									 
									 $output.='</select>
                    <input value="';
                     if (isset($get['KOTA'])) { $output.=$get['KOTA']; } $output.='" type="hidden" name="KOTAHIDDEN_FILTER" id="KOTAHIDDEN_FILTER" >';
                     $output.='<input value="';
                     if (isset($get['KECAMATAN'])) { $output.=$get['KECAMATAN']; } $output.='" type="hidden" name="KECAMATANHIDDEN_FILTER" id="KECAMATANHIDDEN_FILTER" >';
										 
                     echo $output;
          ?>           
        </div>
        <div class="col-3">
            <div id="kotapilih_filter">
            <select name="selkota_filter" title="[Pilih Kab/Kota]" class="form-control form-control-sm select2" id="selkota_filter" style="width:100%;">
            <option value="">[Pilih Kab/Kota]</option>
            </select>          
						</div>
        </div>
      
        <div class="col-3">
            <div id="kecamatanpilih_filter">
            <select name="selkecamatan_filter" title="[Pilih Kecamatan]" class="form-control form-control-sm select2" id="selkecamatan_filter"  style="width:100%;">
            <option value="">[Pilih Kecamatan]</option>
            </select>	
						</div>
        
        </div>
        <div class="col-3">
       
       <?=btn_filter_small()?>
        </div>
      </div>  
     
      </form>

      <table id="data" class="table table-bordered table-striped table-hover" width="100%">
        <thead class="bg-gradient-lightblue">
          <tr>
            <th width="5%">No</th>
            <th>Desa</th>
            <th>Kecamatan</th>
            <th>Provinsi > Kota</th>
            <th width="15%">Action</th>
          </tr>
        </thead>
        <tbody></tbody>
        <tfoot class="bg-gradient-lightblue"> 
          <tr>
            <th width="5%">No</th>
            <th>Desa</th>
            <th>Kecamatan</th>
            <th>Provinsi > Kota</th>
            <th width="15%">Action</th>
          </tr>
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
  var baseUrl = '<?=base_url()?>';

  function initFilterSelect2() {
    $('#selprovinsi_filter,#selkota_filter,#selkecamatan_filter').select2({ width: '100%' });
  }

  function resetKecamatanFilter() {
    $('#selkecamatan_filter').html('<option value="">[Pilih Kecamatan]</option>').val('').trigger('change.select2');
  }

  function loadKecamatanFilter(kdkota) {
    if (!kdkota) {
      resetKecamatanFilter();
      return;
    }

    $.post(baseUrl + 'ajaxload/load_kecamatan', { kdkota: kdkota, load_kecamatan: 'true' }, function(response) {
      var options = $('<div>').html(response).find('option');
      var $kec = $('#selkecamatan_filter');

      $kec.empty();
      if (options.length) {
        options.each(function() {
          $kec.append($(this).clone());
        });
      } else {
        $kec.append('<option value="">[Pilih Kecamatan]</option>');
      }

      var kecHidden = $('#KECAMATANHIDDEN_FILTER').val();
      if (kecHidden) {
        $kec.val(kecHidden);
        $('#KECAMATANHIDDEN_FILTER').val('');
      }

      $kec.trigger('change.select2');
    });
  }

  $(document).on('change', '#selprovinsi_filter', function() {
    var kdprov = $(this).val();
    var kotaHidden = $('#KOTAHIDDEN_FILTER').val();

    $.post(baseUrl + 'ajaxload/get_kota', { kdprov: kdprov, load_kota: 'true', kotaHidden: kotaHidden, kdkota: kotaHidden }, function(optionsHtml) {
      var $kota = $('#selkota_filter');
      $kota.html(optionsHtml);

      if (kotaHidden) {
        $kota.val(kotaHidden);
        $('#KOTAHIDDEN_FILTER').val('');
      } else {
        $kota.val('');
      }

      $kota.trigger('change');
    });
  });

  $(document).on('change', '#selkota_filter', function() {
    loadKecamatanFilter($(this).val());
  });

  initFilterSelect2();
  $('#selprovinsi_filter').trigger('change');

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
                  "url": "<?=base_url('master/desa_getdata')?>",
                  "type": "POST",
                  "data": function ( data ) {
                      data.provinsi = $('#selprovinsi_filter').val();
                      data.kota = $('#selkota_filter').val();
                      data.kec = $('#selkecamatan_filter').val();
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
                  "targets": [4],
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
          $('#myformFilter')[0].reset();
          $('#KOTAHIDDEN_FILTER,#KECAMATANHIDDEN_FILTER').val('');
          $('#selprovinsi_filter').val('').trigger('change');
          $('#selkota_filter').html('<option value="">[Pilih Kab/Kota]</option>').val('').trigger('change.select2');
          resetKecamatanFilter();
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