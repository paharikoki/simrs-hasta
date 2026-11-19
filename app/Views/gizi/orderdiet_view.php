<?php
use App\Models\Mapp;
use App\Models\Mpenunjang;
use App\Models\Mrajal;
use App\Models\Mranap;
use App\Libraries\Lsimrs;
$this->request = \Config\Services::request();
$this->db = db_connect();
$this->mapp = new Mapp();
$this->mpenunjang = new Mpenunjang();
$this->mrajal = new Mrajal();
$this->mranap = new Mranap();
$this->simrs = new Lsimrs();
?>
<?= $this->extend('tpl/main') ?>
<?= $this->section('content') ?>
<section class="content">
  <div class="card card-outline card-info">
    <div class="card-header">
      <h3 class="card-title">Data Permintaan Diet Khusus</h3>

      <?=card_element()?>
    </div>
    <div class="card-body">
       <form role="form" name="myform1" id="myform1" method="get">
                <div class="row match-height pb-2">
                <?php
                $get_norm = ($this->request->getGet('txtnorm') != '')?trim($this->request->getGet('txtnorm')):'';
                $get_nama = ($this->request->getGet('txtnama') != '')?trim($this->request->getGet('txtnama')):'';
                $get_layanan = ($this->request->getGet('sellayanan') != '')?trim($this->request->getGet('sellayanan')):'';
                $get_ruang = ($this->request->getGet('selruangranap') != '')?trim($this->request->getGet('selruangranap')):'';
                $get_shift = ($this->request->getGet('selshift') != '')?trim($this->request->getGet('selshift')):'';
                $get_tgl1 = ($this->request->getGet('txttgl1') != '')?trim($this->request->getGet('txttgl1')):date('d-m-Y');
                $get_tgl2 = ($this->request->getGet('txttgl2') != '')?trim($this->request->getGet('txttgl2')):date('d-m-Y');
                $qruangranap = $this->db->query("SELECT ID,NAMA FROM m_ruang WHERE STATUSID=1 ORDER BY NAMA ASC")->getResultArray();
                ?>
                  <div class="col-lg-3 col-md-3"><?=text_('txtnorm', $get_norm, '8', '','[NO RM]')?></div>
                  <div class="col-lg-3 col-md-3"><?=text_('txtnama', $get_nama, '100', '','[Nama Pasien]')?></div>
									 <div class="col-lg-2 col-md-2">

             <input type="hidden" name="cektgl" value="0">
             <label class="checkbox-inline font-weight-normal"> <input type="checkbox" value="1" name="cektgl" id="cektgl"  <?php if( $this->request->getGet('cektgl')!='0') echo 'checked'; ?>> &nbsp; Tanggal Diet </label> </div>
            <input type="hidden" name="cari" value="cari">

                  <div class="col-lg-2 col-md-2"><?=text_date('txttgl1',$get_tgl1,'10','','[Tgl Diet 1]')?></div>
                  <div class="col-lg-2 col-md-2"><?=text_date('txttgl2',$get_tgl2,'10','','[Tgl Diet 2]')?></div>
                </div>
                <div class="row match-height pb-2">
                  <div class="col-lg-3 col-md-3">
                    <?php $_array_item = ['IGD'=>'2','Rawat Inap'=>'4'];
                    echo select_keyval('sellayanan',@$get_layanan,$_array_item,'','Jenis Rawat') ?>
                  </div>
                  <div class="col-lg-3 col-md-3">
                    <select name="selruangranap" id="selruangranap" class="form-control form-control-sm">
                      <option value="">[Ruangan Ranap]</option>
                      <?php foreach ($qruangranap as $rr) { ?>
                        <option value="<?= $rr['ID'] ?>" <?php if($get_ruang==$rr['ID']) echo 'selected'; ?>><?= $rr['NAMA'] ?></option>
                      <?php } ?>
                    </select>
                  </div>
                  <div class="col-lg-3 col-md-3">
                    <?php $_array_shift = ['Pagi'=>'I','Siang'=>'II','Malam'=>'III'];
                    echo select_keyval('selshift',@$get_shift,$_array_shift,'','Shift') ?>
                  </div>
                </div>
                 <div class="row match-height pb-2">
                  <div class="col-lg-12 col-md-12">

                  <button type="submit" class="btn btn-primary btn-sm">Cari</button>
                  <button type="reset" name="reset" id="reset" class="btn btn-warning btn-sm" onclick="window.location = window.location.pathname;">Reset</button>
                  <!-- <?=btn_custom_small('btnreload','Reload Data','btn-success','<i class="fas fa-sync-alt"></i>')?> -->
						  </div>
						</div>
            </form>
            <p>&nbsp;</p>

      <?php

$kondisi=$knama=$knomr=$kruang=$kshift=$waktu='';$addwhere='';$masuk1 = $keluar1 = $kbelum = $kjenis= $limit= '';
if (trim(@$this->request->getGet('selruangranap'))!=""){
  $kruang=" and xx.IDRUANG='".trim(@$this->request->getGet('selruangranap'))."'";
}
if (trim(@$this->request->getGet('selshift'))!=""){
  $kshift=" and xx.SHIFT='".trim(@$this->request->getGet('selshift'))."'";
}


if (trim(@$this->request->getGet('txtnama'))!=""){
  $knama=" and b.NAMA like '%".trim(@$this->request->getGet('txtnama'))."%'";
}
if (trim(@$this->request->getGet('txtnorm'))!=""){
  $knomr=" and b.NOMR LIKE '%".trim(@$this->request->getGet('txtnorm'))."%'";
}

if (@$this->request->getGet('cektgl') && trim(@$this->request->getGet('cektgl'))==1){
$start  = "'".date('Y-m-d 00:00:00')."'";
$end  =  "'".date('Y-m-d 23:59:59')."'";
if (@$this->request->getGet('txttgl1') && trim(@$this->request->getGet('txttgl1'))!=""){
  $start  = "'".date('Y-m-d 00:00:00',strtotime(trim(@$this->request->getGet('txttgl1'))))."'";
}
if (@$this->request->getGet('txttgl2') && @$this->request->getGet('txttgl2')!=""){
  $end  = "'".date('Y-m-d 23:59:59',strtotime(trim(@$this->request->getGet('txttgl2'))))."'";
}
$waktu  = " AND (xx.TANGGAL between ".$start." and ".$end.")";
} else {
  $waktu ='';
}

// if (@$this->request->getGet('cekbelum') && trim(@$this->request->getGet('cekbelum'))==1){
//   $kbelum=' and a.STATUSID=1';
// }

if (trim(@$this->request->getGet('sellayanan'))!=""){
  $kjenis=" and xx.JENIS_RAWAT = '".trim(@$this->request->getGet('sellayanan'))."'";
}

$limit = "";
//$kondisi.=$waktu.$knama.$knomr.$kruang.$kbyr.$kpulang;
$kondisi.=$knama.$knomr.$kruang.$kshift.$waktu.$kjenis;
//echo $kondisi;
$addwhere .= "where xx.STATUSID='1' ".$kondisi."";

$rs = $this->mpenunjang->qdiet_makanan($addwhere,$limit);
	//echo $keluar1;
?>
    <div class="row mb-2">
      <div class="col-lg-12">
        <!-- Fitur approve terpilih di-hide dulu (next prompt)
        <button type="button" class="btn btn-success btn-sm" id="btnApprove" title="Approve diet terpilih (next prompt)">
          <i class="fas fa-check"></i> Approve Terpilih
        </button>
        -->
        <button type="button" class="btn btn-outline-secondary btn-sm" id="btnToggleKeluar" title="Tampilkan/sembunyikan pasien sudah keluar">
          <i class="fas fa-eye-slash"></i> Tampil Keluar
        </button>
        <select id="selPaperSize" class="form-control form-control-sm d-inline-block" style="width:72px;">
          <option value="f4">F4</option>
          <option value="a4">A4</option>
        </select>
        <button type="button" class="btn btn-info btn-sm" id="btnPrintF4" title="Cetak F4/A4 sesuai checklist">
          <i class="fas fa-print"></i> Cetak F4/A4
        </button>
        <button type="button" class="btn btn-secondary btn-sm" id="btnPrintStiker" title="Cetak stiker sesuai checklist">
          <i class="fas fa-print"></i> Cetak Stiker
        </button>
      </div>
    </div>
    <style>
      #listdata { width: 100% !important; table-layout: auto; }
      #listdata_wrapper { width: 100% !important; }
      #listdata th, #listdata td { white-space: nowrap; padding: 4px 6px; }
      #listdata td.text-wrap { white-space: normal; word-break: break-word; }
    </style>
    <table id="listdata" class="table table-sm table-bordered table-hover" cellspacing="0" width="100%">
         <thead>
          <tr class="bg-gradient-lightblue">
           <th class="text-center" style="width: 30px;"><input type="checkbox" name="cek_all" id="cek_all" value="1"></th>
             <th class="text-center" style="width: 40px;">NO</th>
              <th style="min-width: 100px;">Tanggal Diet</th>
              <th style="min-width: 120px;">Ruang / NOTT</th>
             <th style="min-width: 150px;">Nama Pasien</th>
             <th class="text-center" style="min-width: 80px;">Tgl Lahir</th>
             <th class="text-center" style="min-width: 70px;">NO RM</th>
             <th class="text-center" style="min-width: 50px;">Kelas</th>
             <th style="min-width: 120px;">Tgl Keluar Ruang</th>
            <th style="min-width: 150px;">Diet</th>
            <th style="min-width: 120px;">Bentuk Makan</th>
            <th class="text-center" style="min-width: 50px;">Shift</th>
            <!--<th class="text-center" style="min-width: 80px;">Aksi</th>            -->
          </tr>

      </thead>
        <tbody>
         <?php
        $i = 1;
        // cache shift sekali saja di luar loop
        $_arr_shift = $this->simrs->shift_jaga();
        if ($rs->getNumRows() > 0 ) {

        foreach ($rs->getResultArray() as $row) {


if ($row['JENIS_RAWAT']=='4'){
  $qcek = $this->db->query("select TGL_KELUARRS,KELAS_RAWAT from t_history_ranap where IDXDAFTAR='".$row['IDXDAFTAR']."' and (IDRUANG='".$row['IDRUANG']."' and NOTT='".$row['NOTT']."') and STATUSID=1 order by ID DESC LIMIT 1");
	$rcek = $qcek->getResultArray();
  $nama_ruang =   @$row['namaruang'].' / '.$row['NOTT'];
  $kelas_rawat = (trim(@$rcek[0]['KELAS_RAWAT'])!='')?$this->mapp->get_kelas(@$rcek[0]['KELAS_RAWAT']):'';
  $tgl_keluar_rs = @$rcek[0]['TGL_KELUARRS'];
} else {

  $qcek1 = $this->db->query("select KELUARPOLY,KELAS_RAWAT from t_pendaftaran where IDXDAFTAR='".$row['IDXDAFTAR']."' and KDPOLY='".$row['IDRUANG']."' and BATAL='0' order by IDXDAFTAR DESC LIMIT 1");
	$rcek1 = $qcek1->getResultArray();

  $nama_ruang = @$row['namaruang'];
  $kelas_rawat = (trim(@$rcek1[0]['KELAS_RAWAT'])!='')?$this->mapp->get_kelas(@$rcek1[0]['KELAS_RAWAT']):'';
  $tgl_keluar_rs = @$rcek1[0]['KELUARPOLY'];
}

$is_keluar = ($tgl_keluar_rs!='0000-00-00 00:00:00' AND $tgl_keluar_rs!='');
$bg = $is_keluar?'style="background-color:#ecc9c9;"':'';
$row_class = $is_keluar?'row-keluar':'';
$nama_shift = '';
foreach ($_arr_shift as $key => $val) {
  if ($val == $row['SHIFT']) { $nama_shift = $key; break; }
}
?>
            <tr <?=$bg?> class="<?=$row_class?>" data-keluar="<?=$is_keluar ? '1' : '0'?>">
            <td class="text-center"><input type="checkbox" name="cek_item[]" value="<?=$row['ID']?>"></td>
            <td class="text-center"><?=$i?></td>
            <td><?=$row['TANGGAL']?></td>
            <td><?=$nama_ruang?></td>
            <td class="text-wrap"><?=$row['namapasien']?></td>
            <td class="text-center"><?=dateformatindo($row['TGLLAHIR'],71)?></td>
            <td class="text-center"><?=$row['NOMR']?></td>
            <td class="text-center"><?=$kelas_rawat?></td>
            <td><?=@$tgl_keluar_rs?></td>
            <td class="text-wrap"><?=$row['DIET']?></td>
            <td class="text-wrap"><?=$row['BENTUK_MAKAN']?></td>
            <td class="text-center"><?=$nama_shift?></td>
            <!--<td class="text-center">
              <button type="button" class="btn btn-warning btn-xs" title="Edit / Koreksi Diet"
                data-toggle="modal" data-target="#modalEditDiet"
                data-action="edit"
                data-id="<?=$row['ID']?>"
                data-nama="<?=$row['namapasien']?>"
                data-tgl="<?=$row['TANGGAL']?>"
                data-norm="<?=$row['NOMR']?>"
                data-diet="<?=$row['DIET']?>"
                data-bentuk="<?=$row['BENTUK_MAKAN']?>">
                <i class="fas fa-edit"></i>
              </button>
              <button type="button" class="btn btn-danger btn-xs" title="Reject Diet"
                data-toggle="modal" data-target="#modalEditDiet"
                data-action="reject"
                data-id="<?=$row['ID']?>"
                data-nama="<?=$row['namapasien']?>"
                data-tgl="<?=$row['TANGGAL']?>"
                data-norm="<?=$row['NOMR']?>"
                data-diet="<?=$row['DIET']?>"
                data-bentuk="<?=$row['BENTUK_MAKAN']?>">
                <i class="fas fa-times"></i>
              </button>
            </td>-->
          </tr>
          <?php $i++; } } ?>
        </tbody>
        <tfoot>
          <tr class="bg-gradient-lightblue">
           <th class="text-center" style="width: 30px;"><input type="checkbox" id="ceksemua" title="Pilih Semua"></th>
           <th class="text-center" style="width: 40px;">NO</th>
            <th style="min-width: 100px;">Tanggal Diet</th>
            <th style="min-width: 120px;">Ruang / NOTT</th>
            <th style="min-width: 150px;">Nama Pasien</th>
            <th class="text-center" style="min-width: 80px;">Tgl Lahir</th>
            <th class="text-center" style="min-width: 70px;">NO RM</th>
            <th class="text-center" style="min-width: 50px;">Kelas</th>
            <th style="min-width: 120px;">Tgl Keluar Ruang</th>
            <th style="min-width: 150px;">Diet</th>
            <th style="min-width: 120px;">Bentuk Makan</th>
            <th class="text-center" style="min-width: 50px;">Shift</th>
            <!--<th class="text-center" style="min-width: 80px;">Aksi</th>-->
          </tr>
        </tfoot>
    </table>
       <p>&nbsp;</p>
  </div>
</section>

<!-- Modal Edit/Reject Diet -->
<div class="modal fade" id="modalEditDiet" tabindex="-1" role="dialog" aria-labelledby="modalEditDietLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered" role="document">
    <div class="modal-content">
      <form id="formEditDiet">
        <?= csrf_field() ?>
        <div class="modal-header bg-warning">
          <h5 class="modal-title" id="modalEditDietLabel"><i class="fas fa-edit"></i> &nbsp;Edit / Reject Diet</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body">
          <input type="hidden" name="edit_id" id="edit_id">
          <input type="hidden" name="edit_action" id="edit_action" value="edit">
          <div class="form-group row">
            <label class="col-sm-4 col-form-label">Nama Pasien</label>
            <div class="col-sm-8">
              <input type="text" class="form-control form-control-sm" id="edit_namapasien" readonly>
            </div>
          </div>
          <div class="form-group row">
            <label class="col-sm-4 col-form-label">Tanggal Diet</label>
            <div class="col-sm-8">
              <input type="text" class="form-control form-control-sm" id="edit_tanggal" readonly>
            </div>
          </div>
          <div class="form-group row">
            <label class="col-sm-4 col-form-label">NO RM</label>
            <div class="col-sm-8">
              <input type="text" class="form-control form-control-sm" id="edit_norm" readonly>
            </div>
          </div>
          <div class="form-group row">
            <label class="col-sm-4 col-form-label">Diet (lama)</label>
            <div class="col-sm-8">
              <input type="text" class="form-control form-control-sm" id="edit_diet_lama" readonly>
            </div>
          </div>
          <div class="form-group row">
            <label class="col-sm-4 col-form-label">Bentuk Makan (lama)</label>
            <div class="col-sm-8">
              <input type="text" class="form-control form-control-sm" id="edit_bentuk_lama" readonly>
            </div>
          </div>
          <hr>
          <div class="form-group row">
            <label class="col-sm-4 col-form-label">Diet Baru</label>
            <div class="col-sm-8">
              <input type="text" class="form-control form-control-sm" name="edit_diet_baru" id="edit_diet_baru" placeholder="Input diet baru" required>
            </div>
          </div>
          <div class="form-group row">
            <label class="col-sm-4 col-form-label">Bentuk Makan Baru</label>
            <div class="col-sm-8">
              <input type="text" class="form-control form-control-sm" name="edit_bentuk_baru" id="edit_bentuk_baru" placeholder="Input bentuk makan baru" required>
            </div>
          </div>
          <div class="form-group row">
            <label class="col-sm-4 col-form-label">Catatan / Alasan</label>
            <div class="col-sm-8">
              <textarea class="form-control form-control-sm" name="edit_catatan" id="edit_catatan" rows="2" placeholder="Alasan reject/edit..."></textarea>
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal">Batal</button>
          <button type="button" class="btn btn-warning btn-sm" id="btnSaveEditDiet"><i class="fas fa-save"></i> Simpan Perubahan</button>
        </div>
      </form>
    </div>
  </div>
</div>

<?= $this->endSection() ?>
<?= $this->section('add_script') ?>
<link href="<?=PLUGIN_URL?>jquery-ui/jquery-ui-timepicker-addon.min.css" rel="stylesheet" type="text/css">
<script src="<?=PLUGIN_URL?>jquery-ui/jquery-ui-timepicker-addon.min.js"></script>
<script>
 $(document).ready(function(){
   <?=$add_js?>

// ===== Penyimpanan ID terpilih (persist lintas halaman/pagination DataTable) =====
var selectedIds = {};

// ===== Handler tombol print (delegation, dibind paling awal agar selalu aktif) =====
$(document).on('click', '#btnPrintF4', function(){
  var ids = getSelectedIds();
  if(ids.length === 0){ alert('Pilih data yang akan dicetak!'); return; }
  var paperSize = $('#selPaperSize').val() || 'f4';
  window.open('<?=base_url("gizi/print_makanan_diet")?>?print='+paperSize+'&ids='+ids.join(','),'_blank');
});
$(document).on('click', '#btnPrintStiker', function(){
  var ids = getSelectedIds();
  if(ids.length === 0){ alert('Pilih data yang akan dicetak!'); return; }
  window.open('<?=base_url("gizi/print_stiker_diet")?>?print=stiker&ids='+ids.join(','),'_blank');
});




$( "#txttgl1" ).datepicker({
changeMonth: true,
changeYear: true,
dateFormat: "dd-mm-yy",
yearRange: "-5:+1",
defaultDate: "+1w",
changeMonth: true,
numberOfMonths: 1,
onClose: function( selectedDate ) {
$( "#txttgl2" ).datepicker( "option", "minDate", selectedDate );
}
});
$( "#txttgl2" ).datepicker({
changeMonth: true,
changeYear: true,
dateFormat: "dd-mm-yy",
yearRange: "-5:+1",
defaultDate: "+1w",
changeMonth: true,
numberOfMonths: 1,
onClose: function( selectedDate ) {
$( "#txttgl1" ).datepicker( "option", "maxDate", selectedDate );
}
});

  var showKeluar = false;
  $.fn.dataTable.ext.search.push(function(settings, data, dataIndex){
    if (settings.nTable.id !== 'listdata') {
      return true;
    }
    if (showKeluar) {
      return true;
    }
    var rowNode = settings.aoData[dataIndex] ? settings.aoData[dataIndex].nTr : null;
    if (!rowNode) {
      return true;
    }
    return $(rowNode).data('keluar') != 1;
  });

  var otable = $("#listdata").DataTable({
              dom: '<"container-fluid"<"row"<"col"l><"col"B><"col"f>>>rt<"container-fluid"<"row"<"col"i><"col"p>>>',
              "processing": true,
              "serverSide": false,
              "scrollX": true,
              "scrollCollapse": true,
              "autoWidth": false,
              "pageLength": 25,
              orderCellsTop: true,
              fixedHeader: true,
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
             /* "ajax": {
                  "url": "<?=base_url('laboratorium/orderlab_getdata')?>",
                  "type": "POST",
                  "data": function ( data ) {
                      data.norm= $('#txtnorm').val();
                      data.namapx = $('#txtnama').val();
                      data.tglmrs1 = $('#txttgl_mrs1').val();
                      data.tglmrs2 = $('#txttgl_mrs2').val();

                  },
                  "dataType": "json"
              },*/
              "order": [[2, "desc"]],
              "lengthMenu": [[15, 30, 50, -1], [15, 30, 50, "All"]],
              "columnDefs": [
              {
                  "targets": [0],
                  "searchable": false,
                  "orderable": false,
                  "className": "text-center",
                  "width": "30px"
              },  {
                  "targets": [1],
                  "searchable": false,
                  "orderable": false,
                  "className": "text-center",
                  "width": "40px"
              }],
              "initComplete": function(){
                 $("#listdata").show();
              }
          });
          otable.buttons().container()
        .appendTo( '#listdata_wrapper .col-sm-6:eq(0)' );
      $('#btn-filter').on('click',function(){
        otable.draw();
        // alert('test');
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

setInterval(function(){
  // jangan reload bila ada data terpilih (agar pilihan tidak hilang)
  if (Object.keys(selectedIds).length === 0) {
    location.reload(true);
  }
}, 60000);

$('#btnreload').on('click',function(){
  location.reload(true);
});

// default: Tanggal Diet aktif (checked), jadi datepicker enabled
if (!$('input:checkbox[name=cektgl]').is(':checked')) {
  $("#txttgl1,#txttgl2").attr('disabled','disabled');
}
$('input:checkbox[name=cektgl]').on('change', function (e) {
  e.preventDefault();
  if ($(this).is(':checked')) {
    $("#txttgl1,#txttgl2").removeAttr('disabled');
  } else {
    $("#txttgl1,#txttgl2").attr('disabled','disabled');
  }
});

// ===== Toggle tampilkan baris yang sudah keluar (merah) =====
$('#btnToggleKeluar').on('click', function(){
  var btn = $(this);
  if(btn.hasClass('active')){
    showKeluar = false;
    btn.removeClass('active btn-warning').addClass('btn-outline-secondary');
    btn.html('<i class="fas fa-eye-slash"></i> Tampil Keluar');
  } else {
    showKeluar = true;
    btn.addClass('active btn-warning').removeClass('btn-outline-secondary');
    btn.html('<i class="fas fa-eye"></i> Sembunyi Keluar');
  }
  otable.draw(false);
});

// ===== Checkbox select-all di tabel (persist lintas halaman) =====
$(document).on('click', '#cek_all', function(){
  var checked = this.checked;
  // Terapkan ke SEMUA baris (termasuk yang tidak sedang tampil di DataTable)
  otable.rows({ search: 'applied' }).every(function(){
    var node = this.node();
    var cb = $(node).find('input[name="cek_item[]"]');
    if (cb.length) {
      var id = cb.val();
      cb.prop('checked', checked);
      if (checked) { selectedIds[id] = 1; } else { delete selectedIds[id]; }
    }
  });
});

$(document).on('change','input[name="cek_item[]"]', function(){
  var id = $(this).val();
  if (this.checked) { selectedIds[id] = 1; } else { delete selectedIds[id]; }
  // update status cek_all sesuai jumlah baris hasil filter
  var totalRows = otable.rows({ search: 'applied' }).count();
  var totalChecked = Object.keys(selectedIds).length;
  $('#cek_all').prop('checked', (totalRows > 0 && totalRows === totalChecked));
});

// Kembalikan status checkbox setiap kali DataTable digambar ulang (ganti halaman/search)
otable.on('draw', function(){
  $('input[name="cek_item[]"]').each(function(){
    $(this).prop('checked', !!selectedIds[$(this).val()]);
  });
});

// ===== Modal Edit/Reject Diet =====
$('#modalEditDiet').on('show.bs.modal', function (event) {
  var button = $(event.relatedTarget); // tombol pemicu
  var id    = button.data('id');
  var nama  = button.data('nama');
  var tgl   = button.data('tgl');
  var norm  = button.data('norm');
  var diet  = button.data('diet');
  var bm    = button.data('bentuk');
  var act   = button.data('action'); // edit / reject

  var modal = $(this);
  modal.find('#edit_id').val(id);
  modal.find('#edit_action').val(act);
  modal.find('#edit_namapasien').val(nama);
  modal.find('#edit_tanggal').val(tgl);
  modal.find('#edit_norm').val(norm);
  modal.find('#edit_diet_lama').val(diet);
  modal.find('#edit_bentuk_lama').val(bm);
  modal.find('#edit_diet_baru').val(diet);
  modal.find('#edit_bentuk_baru').val(bm);
  modal.find('#edit_catatan').val('');

  if (act === 'reject') {
    modal.find('#modalEditTitle').text('Reject / Koreksi Diet');
    modal.find('#edit_diet_baru').attr('placeholder','Input diet pengganti');
    modal.find('#edit_bentuk_baru').attr('placeholder','Input bentuk makan pengganti');
  } else {
    modal.find('#modalEditTitle').text('Edit Diet');
  }
});

$('#btnSaveEditDiet').on('click', function(){
  var id    = $('#edit_id').val();
  var diet  = $('#edit_diet_baru').val();
  var bm    = $('#edit_bentuk_baru').val();
  var catat = $('#edit_catatan').val();
  $.ajax({
    url: '<?=base_url("gizi/update_diet")?>',
    type: 'POST',
    data: { id:id, diet:diet, bentuk_makan:bm, catatan:catat },
    success: function(res){
      $('#modalEditDiet').modal('hide');
      location.reload(true);
    },
    error: function(){ alert('Gagal menyimpan perubahan.'); }
  });
});

// ===== Print sesuai checklist =====
function getSelectedIds(){
  var ids = {};
  otable.$('input[name="cek_item[]"]:checked').each(function(){
    ids[$(this).val()] = 1;
  });
  $.each(selectedIds, function(id){
    ids[id] = 1;
  });
  return Object.keys(ids);
}

// ===== Approve terpilih (di-hide dulu, akan diaktifkan next prompt) =====
/*
$('#btnApprove').on('click', function(){
  var ids = getSelectedIds();
  if(ids.length === 0){ alert('Pilih data yang akan di-approve!'); return; }
  // TODO: implement approval via AJAX (next prompt)
  alert('Approve ' + ids.length + ' data (fitur approval akan diaktifkan next prompt)');
});
*/

});
</script>
<?= $this->endSection() ?>
