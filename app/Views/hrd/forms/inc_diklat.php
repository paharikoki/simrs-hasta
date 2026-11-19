<?php
use App\Models\Mapp;
use App\Libraries\Lapp;
use App\Libraries\Lsimrs;
$this->mapp = new Mapp();
$this->lapp = new Lapp();
$this->simrs = new Lsimrs();
$this->request = \Config\Services::request();
$qj = $this->mapp->qdiklat_pegawai($idemp,$id=0);
?>
<a class="btn btn-primary btn-sm mb-2" href="javascript:void(0)" id="btnadd_diklat" title="Add"><i class="fa fa-plus"></i> Tambah</a>
<div class="table-responsive">
<table id="list_diklat" class="table table-bordered table-striped table-hover" width="100%"> 
<thead class="bg-gradient-lightblue">    
<tr>
        <td>Tipe Diklat</td>
        <td>Nama Diklat</td>
        <td>Penyelenggara</td>
        <td>Tempat</td>
        <td>Tanggal</td>
        <td>Lama Diklat</td>
        <td>No Sertifikat</td>
        <td>Tgl Sertifikat</td>
        <td>Catatan</td>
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
        <td><?=$rj['NAMA_DIKLAT']?></td>
        <td><?=$rj['PENYELENGGARA']?></td>
        <td><?=$rj['TEMPAT']?></td>
        <td><?=date_empty_1970(dateformatindo($rj['TGL_MULAI'],71))?></td>
        <td><?=$rj['LAMA_DIKLAT']?></td>
        <td><?=$rj['NO_SERTIFIKAT']?></td>
        <td><?=date_empty_1970(dateformatindo($rj['TGL_SERTIFIKAT'],71))?><br>
        <?php if (!empty($rj['NAMA_FILE'])) { echo '<a class="btn btn-sm btn-default" href="'.UPLOAD_URL.'files/hrd/'.$rj['NAMA_FILE'].'" target="_blank"><i class="fa fa-file"></i>   Lihat File</a> '; } ?>
        </td>
        <td><?=$rj['CATATAN']?></td>
        <td><?php	
            $btn_act = '<a href="javascript:void(0)" id="btnedit_diklat" kode="' . enc_dec(1,  $rj['ID']) . '" idemp="' .$rj['IDEMP'] . '" class="btn btn-info btn-xs"  data-toggle="tooltip" title="Edit"> <i class="fa fa-edit"></i></a> 
			<a href="#" id="btndel_diklat" kode="' . enc_dec(1,  $rj['ID']) . '" class="btn btn-danger btn-xs"  data-toggle="tooltip" title="Delete"><i class="fa fa-times"></i></a> ';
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
$('a#btnadd_diklat').on('click',function(){
   open_modal('Form Diklat/Seminar','<?=base_url()?>hrdkepegawaian/input_diklat?idemp=<?=$idemp?>','<img src="<?=IMG_URL?>ajax-loader1.gif">');
   
  }); 
 
  $('a#btnedit_diklat').on('click',function(){
    var id = $(this).attr('kode');
    var idemp = $(this).attr('idemp');
    open_modal('Form Edit Diklat/Seminar','<?=base_url()?>hrdkepegawaian/input_diklat?mod=edit&id='+id+'&idemp='+idemp,'<img src="<?=IMG_URL?>ajax-loader1.gif">');
});

$('#list_diklat tbody').on('click', '#btndel_diklat', function() {
     if (confirm('Do You Want to Delete This Data?')) {
          var data = $(this).closest('tr')[0].cells;
          var kode = $(this).attr('kode');
          $.post('<?=base_url()?>hrdkepegawaian/diklat_del', {
          kode: kode
          }, function(data) {
          location.reload();
          });
     }
}); 
</script>  

