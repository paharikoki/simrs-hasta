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
      <h3 class="card-title">Form Order Radiologi Ke Luar RS</h3>

      <?=card_element()?>
    </div>
    <div class="card-body">
      <form method="post" id="myform1" name="myform1" class="form-horizontal" action="<?=base_url('radiologi/save_order_keluar')?>">
        <?=hidden_('txtidxdaftar','')?>
        <?=hidden_('txtidxpasien','')?>
        <?=hidden_('txtida','')?>
        <?=hidden_('txtjenis_layanan','')?>
        <?=hidden_('txtkelas','')?>
        <?=hidden_('txtnorawat','')?>
        <?=hidden_('txtkhash','')?>
        <?=hidden_('txtkdcarabayar','')?>
        <?=hidden_('txtidkamar','')?>
        <?=hidden_('txtnott','')?>
        <?=hidden_('txtid_kelompok_pasien','')?>
   
      <div class="row match-height">
        <div class="col-4">
           <strong>Pilih Pemeriksaan</strong>
           <div style="max-height:450px; overflow-y:auto;">
           <table id="listdata" class="table table-bordered table-hover" width="100%">
            <thead>
              <tr class="bg-gradient-lightblue">
                <th width="5%"></th>
                <th width="60%">Nama Tarif</th>
                <th width="35%">Tarif</th>
              </tr>
            </thead>
            <tbody>
            </tbody>
          
          </table>
           </div> 

        </div>
        <div class="col-8">
            <div class="row match-height">
        <div class="col-4">
          <?php 
          $array_item = ['IGD'=>'2','Rawat Jalan'=>'3','Rawat Inap'=>'4'];
          echo radio_keyval('seljenis','3',$array_item,'required');
          ?>
        </div>
      
        <div class="col-3">
          <button type="button" name=btn-cari" id="btn-cari" class="btn btn-primary btn-sm"><i class="fas fa-search"></i> Cari </button> 
          <button type="reset" name="reset" id="reset" class="btn btn-warning btn-sm" 
          OnClick="window.location = window.location.pathname;">Reset</button>
          <div class="loader"></div>
        </div>
      </div>
        <div class="row match-height mb-4">
          <div class="col-3">
            Nama Pasien :  
          <?=text_simple_size_readonly('txtnamapx','','200','required form-control form-control-sm','10','[Nama Pasien]')?>
          </div>
          <div class="col-3">
            NO RM :
            <?=text_simple_size_readonly('txtnomr1','','10','required form-control form-control-sm','10','[NOMR]')?>
          </div>
          <div class="col-3">
            Klinik / Ruang : 
            <?=text_simple_size_readonly('txtnama_kamar','','100','required form-control form-control-sm','10','[Nama Klinik / Ruang]')?>
          </div>
          <div class="col-3">
          Cara Bayar : 
            <?=text_simple_size_readonly('txtcara_bayar','','100','required form-control form-control-sm','10','[Cara Bayar]')?>
          </div>
        </div>
              <table class="table table-bordered table-striped table-hover" width="100%">
                <tr>
                <td width="10%">Tgl Periksa</td>
                <td width="40%"><?php 
                  echo text_date('txttgl_periksa',dateformatindo(datenow(),92),'20','col-12','[Tgl Periksa]'); ?></td>
                <td width="10%">No Periksa</td>
            
                <td width="40%"><?=text_('txtno_periksa','','10','col-12','[No Periksa]')?></td>
                </tr>
                <tr>
                  <td>Tgl Permintaan</td>
                  <td><?php 
                  echo text_date('txttgl_order',dateformatindo(datenow(),92),'20','col-12','[Tgl Order]')?></td>
                  <td>Alasan Permintaan</td>
                  <td><?=text_('txtalasan_permintaan','','255','required','[Alasan Permintaan]')?></td>
                </tr>
                <tr>
                  <td>Diagnosa</td>
                  <td><?=text_('txtdiag','','255','required','[Diagnosa]')?></td>
                  <td>Pemeriksaan Radiologi Sebelumnya</td>
                  <td><?=text_('txtpemeriksaan_sebelumnya','','255','','[Pemeriksaan Radiologi Sebelumnya]')?>
                  </td>
                </tr>
                <tr>
                  <td>Dokter Pembaca</td>
                  <td>
                  <?=$this->simrs->get_alldokter_spesifik('', 1, 'seldokter_pembaca',' AND GELAR_BELAKANG LIKE "%Rad%"')?></td>
                  <td>Ukuran Film</td>
                  <td><?=text_('txtukuran_film','','255','','[Ukuran Film]')?></td>
                </tr>
                   <tr>
                  <td>Dokter Pengirim</td>
                  <td>
                  <?=$this->simrs->get_alldokter('', 1)?></td>
                  <td></td>
                  <td></td>
                </tr>
                <tr>
                  <td colspan="4">
                    <input type="submit" name="simpan" id="simpan" value="Simpan & Proses Periksa" class="btn btn-primary btn-sm">
                    <input type="submit" name="simpan1" id="simpan1" value="Simpan & Add Order" class="btn btn-primary btn-sm">
				          </td>

                </tr>
              </table>
	
        </div>
      </div>

      </form>
    </div>
  </div>
</section>
<?= $this->endSection() ?>
<?= $this->section('add_script') ?>
<style>
#listdata td:nth-child(3),
#listdata th:nth-child(3) {
  text-align: right;
}
</style>
<link href="<?=PLUGIN_URL?>jquery-ui/jquery-ui-timepicker-addon.min.css" rel="stylesheet" type="text/css">
<script src="<?=PLUGIN_URL?>jquery-ui/jquery-ui-timepicker-addon.min.js"></script> 
<script type="text/javascript">
$(document).ready( function () {
   <?=$add_js?>
    $('select').select2({ width: '100%' });
    $("form#myform1").validate();
   	$('#btn-cari').on('click', function(event){
      event.preventDefault();
      const jenis = $('input[name="seljenis"]:checked').val();
      open_modal('Cari Data Pasien','<?=base_url()?>browse/all_pasien_aktif?jenis='+jenis,'<img src="<?=IMG_URL?>loading_1.gif">','<img src="<?=IMG_URL?>loading_1.gif">');
    })
    // $('button#btn-cari').on('click',function(){
    var idkelompok_pasien = '1';
      var otable_tarif = $("#listdata").DataTable({
      dom: '<"container-fluid"<"row"<"col"l><"col"B><"col"f>>>rt<"container-fluid"<"row"<"col"i><"col"p>>>',
			"processing": true,
			"serverSide": true,
			"autoWidth": false,
      "paging":   false,
      "scrollCollapse": false,
      // searchDelay: 200,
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
                "url": "<?=base_url()?>radiologi/tarifrad_eksternal_getdata",
                "type": "POST",
                data: function(d) {
                    d.idkelompok_pasien = $('#txtid_kelompok_pasien').val() || '1';
                 },
                "dataType": "json"
            },
            "order": [
                [1, "asc"]
            ],
            "lengthMenu": [
                [-1],["All"]
            ],
            "columnDefs": [{
                    "targets": [0],
                    "searchable": false,
                    "orderable": false,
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
      // otable_tarif.buttons().container()
      //   .appendTo( '#listdata_wrapper .col-sm-6:eq(0)' );
      otable_tarif.buttons().container().appendTo('#listdata_wrapper .col-sm-6:eq(0)');
     
      
otable_tarif.on('draw.dt', function() {
  // pastikan event tidak dobel
  $('.dataTables_filter input').off('input.customSearch')
    .on('input.customSearch', function() {
      var item = $(this);
      var searchWait = 0;
      var searchWaitInterval = setInterval(function() {
        if (searchWait >= 3) {
          clearInterval(searchWaitInterval);
          let searchTerm = item.val();
          otable_tarif.search(searchTerm).draw();
        }
        searchWait++;
      }, 200);
    });
});

    // )};

  // Jika input txtid_kelompok_pasien berubah → update var dan reload tabel
  $(document).on('change', '#txtid_kelompok_pasien', function() {
    idkelompok_pasien = $(this).val() || '1';  // default jika kosong
    otable_tarif.ajax.reload(null, false);
  });

  // atau langsung pas klik tombol pilih di modal
  $(document).on('click', '#pilih', function(e) {
    e.preventDefault();
    var idkel = $(this).data('idkelompok_pasien');
    $('input#txtid_kelompok_pasien').val(idkel).trigger('change'); 
    $('#myModal').modal('hide');
  });



  $( "#txttgl_periksa,#txttgl_order,#txttgl_pengambilan" ).datetimepicker({
  changeMonth: true,
  changeYear: true,
  yearRange: "-1:+1",
  dateFormat: "dd-mm-yy",
  timeFormat: "HH:mm"
  });

<?php
  $message=session()->get('message');
if ($message!='') { ?>
  toastr.options.positionClass = 'toast-bottom-full-width'; 
  toastr.success('<?=$message?>');
<?php }
?>   


}); /* e: doc ready */
</script>
<?= $this->endSection() ?>