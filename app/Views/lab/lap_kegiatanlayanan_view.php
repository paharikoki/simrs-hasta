<?php
use App\Models\Mapp;
use App\Models\Mrajal;
use App\Models\Mpenunjang;
use App\Libraries\Lsimrs;
use App\Libraries\Lapp;
$this->request = \Config\Services::request();
$this->mapp = new Mapp();
$this->mrajal = new Mrajal();
$this->mpenunjang = new Mpenunjang();
$this->simrs = new Lsimrs();
$this->lapp = new Lapp();
$this->db = db_connect();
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
     <form method="post" name="cari" id="cari">
        <div class="row match-height">
          <div class="col-2 col-md-2"><?=text_date('txttgl1', date('Y-m'), '10', 'form-control form-control-sm', '[Bulan]')?></div>
          <div class="col-2 col-md-2"> <?php
              $_arr = array('2'=>'IGD','3'=>'Rajal','4'=>'Ranap');
              echo '<select name="seljenis" id="seljenis" class="form-control form-control-sm"><option value="">[Pilih Layanan]</option>';
            
              foreach ($_arr as $key=>$val) :
              echo '<option value="'.$key.'">'.$val.'</option>';
              endforeach;
              echo '</select>';
              ?>
          </div>
          <div class="col-5 col-md-5"> 
         <select name="selkegiatan[]" id="selkegiatan" class="form-control form-control-xs" multiple="multiple">

<?php
	 $_arrgrup = $this->mapp->qkeltariflab_1();		
   $h = 1;
					foreach ($_arrgrup->getResultArray() as $rgrup ) :
          echo '<optgroup label="'.$rgrup['NAMA'].'" class="group-'.$h.'" style="background-color:#dadada;color:blue;">';
          $kode = (trim($rgrup['KODETARIF'])!=='')?' AND  ID IN ('.$rgrup['KODETARIF'].')':'';
	$sql_sub = $this->db->query("select * from v_tarif_lab where STATUSID=1 ".$kode." order by NAMA_TARIF asc");
	
							 if($sql_sub->getNumRows() > 0){
								
								 foreach($sql_sub->getResultArray() as $dsub ){
				
				 echo '<option value="'.$dsub['ID'].'">'.$dsub['NAMA_TARIF'].'</option>';
				
					}
					} 
          $h++;
          endforeach;


$groups = $this->mapp->qkelompoktarif_1($addwhere=' AND ID IN (35)')->getResultArray();
$g = 1;
foreach ($groups as $gr) {
  $groupName = strtoupper($gr['NAMA']);       
  $sql = $this->db->query("
      SELECT ID, NAMA_TARIF
      FROM v_tarif_lab where ID_KELOMPOK='".$gr['ID']."' and STATUSID='1'
      ORDER BY NAMA_TARIF ASC
  ");
$allTarif = $sql->getResultArray();
    echo '<optgroup label="'.$groupName.'" class="group-'.$g.'" style="background-color:#dadada;color:blue;">';

    foreach ($allTarif as $row) {
      echo '<option value="'.$row['ID'].'">'.$row['NAMA_TARIF'].'</option>';

    }
    echo '</optgroup>';
    $g++;
}
?>
</select></div>
          <div class="col-3 col-md-3"><?=$this->simrs->penjamin() ?></div> 
        </div>
        <div class="row match-height mt-2">
          <div class="col-3 col-md-3"><?=btn_filter_small()?> </div>
          	<div class="col-lg-2 col-md-2">
									<?=btn_custom_small('btnreload','Reload Data','btn-success','<i class="fas fa-sync-alt"></i>')?>
						</div>
        </div>
      </form>  
      <p>&nbsp;</p>
      <table id="listdata" class="table table-bordered table-hover table-striped" cellspacing="0" width="100%" align="center">
        <thead class="bg-gradient-lightblue">
          <tr>
            <th width="3%">NO </th>
            <th width="7%">Tanggal</th>
            <th width="13%">Jenis Kegiatan</th>
            <th width="7%">NOMR</th>
            <th width="19%">Nama Pasien</th>
            <th width="21%">Alamat</th>
            <th width="5%">Jenis Rawat</th>
            <th width="10%">Klinik / Ruang</th>
            <th width="5%">Cara Bayar / Kelas</th>
            <th width="10%">Petugas</th>
          </tr>
        </thead> 
        <tbody> 
        </tbody>
        <tfoot class="bg-gradient-lightblue">
          <tr>
            <th width="3%">NO </th>
            <th width="7%">Tanggal</th>
            <th width="13%">Jenis Kegiatan</th>
            <th width="7%">NOMR</th>
            <th width="19%">Nama Pasien</th>
            <th width="21%">Alamat</th>
            <th width="5%">Jenis Rawat</th>
            <th width="10%">Klinik / Ruang</th>
            <th width="5%">Cara Bayar / Kelas</th>
            <th width="10%">Petugas</th>
      </tr>
        </tfoot>           
    </table>
    <p>&nbsp;</p>
    <p>&nbsp;</p>
    </div>
  </div>
</section>
<?= $this->endSection() ?>
<?= $this->section('add_script') ?>
<link href="<?=PLUGIN_URL?>jquery-ui/jquery-ui-timepicker-addon.min.css" rel="stylesheet" type="text/css">
<link rel="stylesheet" href="<?=PLUGIN_URL?>bs-multiselect/css/bootstrap-multiselect.min.css" type="text/css">
<script type="text/javascript" src="<?=PLUGIN_URL?>bs-multiselect/js/bootstrap-multiselect.min.js" ></script>
<link href="<?=PLUGIN_URL?>jquery-ui/jquery-ui-timepicker-addon.min.css" rel="stylesheet" type="text/css">
<script src="<?=PLUGIN_URL?>jquery-ui/jquery-ui-timepicker-addon.min.js"></script> 
<script>
 $(document).ready(function(){
   <?=$add_js?>
    $('select#selkegiatan optgroup').each(function () {
      if ($(this).find('option').length == 0) {
          $(this).remove(); // atau .hide()
      }
    });

    $('#selkegiatan').multiselect({
         nonSelectedText: '[Pilih Tarif]',
          buttonWidth: '98%',
          includeSelectAllOption: true,
          enableCaseInsensitiveFiltering: true,
          enableClickableOptGroups: true,
          filterPlaceholder: 'Cari...',
          enableFiltering: true,
          maxHeight: 450      
    });
	
	  

    $("#txttgl1").datepicker({
      dateFormat: 'yy-mm',
      yearRange: "-1:+0",
      changeMonth: true,
      changeYear: true,
      showButtonPanel: false,

      onClose: function(dateText, inst) {
          var month = $("#ui-datepicker-div .ui-datepicker-month :selected").val();
          var year = $("#ui-datepicker-div .ui-datepicker-year :selected").val();
          $(this).val($.datepicker.formatDate('yy-mm', new Date(year, month, 1)));
      }
    });

    $("#txttgl1").focus(function () {
        $(".ui-datepicker-calendar").hide();
        $("#ui-datepicker-div").position({
            my: "center top",
            at: "center bottom",
            of: $(this)
        });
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
                "url": "<?=base_url('laboratorium/lapkegiatanlab_getdata')?>",
                "type": "POST",
                "data": function ( data ) {
                    data.bulan = $('#txttgl1').val();
                    data.jenis = $('#seljenis').val();
                    data.tarif = $('#selkegiatan').val().join(',');
                    data.penjamin = $('select#selpenjamin').val();
                   

                },
                "dataType": "json"
            },
            "order": [[1, "desc"]],
            "lengthMenu": [[15, 30, 50, -1], [15, 30, 50, "All"]],
          
            "columnDefs": [
               {
                "targets": [0],
                "searchable": false,
                "orderable": false,
                "visible": true
            }
            ],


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

  }); 
 </script>
<?= $this->endSection() ?>  