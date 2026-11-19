<?php

use App\Models\Mapp;
use App\Libraries\Lapp;
use App\Libraries\Lsimrs;
$this->mapp = new Mapp();
$this->lapp = new Lapp();
$this->simrs = new Lsimrs();
$this->request = \Config\Services::request();

$qj = $this->mapp->qizinprofesi_pegawai($idemp,$id=0);

?>
<a class="btn btn-primary btn-sm mb-2" href="javascript:void(0)" id="btnadd_izin" title="Add"><i class="fa fa-plus"></i> Tambah</a>
<div class="table-responsive">
<table id="list_izin" class="table table-bordered table-striped table-hover" width="100%">
    <thead class="bg-gradient-lightblue">
    <tr>
        <td>No</td>
        <td>Jenis</td>
        <td>Nomor</td>
        <td>Tgl Awal Berlaku</td>
        <td>Tgl Akhir Berlaku</td>
        <td>Keterangan</td>
        <td>File</td>
        <td>Status</td>
        <td>Aksi</td>
    </tr>
    </thead>
    <tbody>
    <?php
    $no = 1;
    foreach($qj->getResultArray() as $rj){
    ?>
    <tr>
        <td><?=$no?></td>
        <td><?php  $array_item=jenis_izin_profesi();  echo extract_radio_single_1($rj['JENIS'], $array_item)?></td>
        <td><?=$rj['NOMOR']?></td>
        <td><?=date_empty_1970(dateformatindo($rj['TGL_BERLAKU_AWAL'],71))?></td>
        <td><?=date_empty_1970(dateformatindo($rj['TGL_BERLAKU_AKHIR'],71))?></td>
        <td><?=$rj['KETERANGAN']?></td>
        <td><?php if (!empty($rj['NAMA_FILE'])) { echo '<a class="btn btn-sm btn-default" href="'.UPLOAD_URL.'files/hrd/'.$rj['NAMA_FILE'].'" target="_blank"><i class="fa fa-file"></i>   Lihat File</a> '; } ?></td>
        <td><?=status_aktif($rj['STATUS_BERLAKU'])?></td>
        <td><?php	
            $btn_act = '<a href="javascript:void(0)" id="btnedit_profesi" kode="' . enc_dec(1,  $rj['ID']) . '" idemp="' .$rj['IDEMP'] . '" class="btn btn-info btn-xs"  data-toggle="tooltip" title="Edit"> <i class="fa fa-edit"></i></a> 
			<a href="#" id="btndel_izinprofesi" kode="' . enc_dec(1,  $rj['ID']) . '" class="btn btn-danger btn-xs"  data-toggle="tooltip" title="Delete"><i class="fa fa-times"></i></a> ';
            echo $btn_act;
            ?></td>
        
    </tr>
    <?php 
    $no++;
    }
    ?>
    </tbody>
</table>
</div>
<script>
$('a#btnadd_izin').on('click',function(){
   open_modal('Form Izin Profesi','<?=base_url()?>hrdkepegawaian/input_izinprofesi?idemp=<?=$idemp?>','<img src="<?=IMG_URL?>ajax-loader1.gif">');
   
  }); 


 $('a#btnedit_profesi').on('click',function(){
    var id = $(this).attr('kode');
    var idemp = $(this).attr('idemp');
    open_modal('Form Edit Izin Profesi','<?=base_url()?>hrdkepegawaian/input_izinprofesi?mod=edit&id='+id+'&idemp='+idemp,'<img src="<?=IMG_URL?>ajax-loader1.gif">');
});

$('#list_izin tbody').on('click', '#btndel_izinprofesi', function() {
     if (confirm('Do You Want to Delete This Data?')) {
          var data = $(this).closest('tr')[0].cells;
          var kode = $(this).attr('kode');
          $.post('<?=base_url()?>hrdkepegawaian/izinprofesi_del', {
          kode: kode
          }, function(data) {
          location.reload();
          });
     }
}); 
</script>  

