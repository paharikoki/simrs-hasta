<?php
use App\Models\Mapp;
use App\Libraries\Lapp;
use App\Libraries\Lsimrs;
$this->mapp = new Mapp();
$this->lapp = new Lapp();
$this->simrs = new Lsimrs();
$this->request = \Config\Services::request();
$qj = $this->mapp->qkontrak_pegawai($idemp,$id=0);

?>
<a class="btn btn-primary btn-sm mb-2" href="javascript:void(0)" id="btnadd_kontrak" title="Add"><i class="fa fa-plus"></i> Tambah</a>
<div class="table-responsive">
<table id="list_kontrak" class="table table-bordered table-striped table-hover" width="100%">
     <thead class="bg-gradient-lightblue">
     <tr>
          <td width="3%">No</td> 
          <td>Jenis</td>
          <td>No. SK</td>
          <td>Tgl Masuk</td>
          <td>Unit Masuk</td>
          <td>Jabatan Masuk</td>
          <td>Tgl Keluar</td>
          <td>Unit Terakhir</td>
          <td>Jabatan Terakhir</td>
          <td>Alasan Keluar</td>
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
          <td><?php  $array_item = jenis_kontrak(); echo extract_radio_single_1($rj['JENIS'], $array_item); ?></td>
          <td><?=$rj['NO_SK']?></td>
          <td><?=date_empty_1970(dateformatindo($rj['TGL_SK'],71))?></td>
          <td><?=$rj['unitmasuk']?></td>
          <td><?=$rj['jabatanmasuk']?></td>
          <td><?=date_empty_1970(dateformatindo($rj['TGL_SELESAI_KONTRAK'],71))?></td>
          <td><?=$rj['unitkeluar']?></td>
          <td><?=$rj['jabatankeluar']?></td>
          <td><?=$rj['ALASAN_KELUAR']?></td>
          <td><?php	
            $btn_act = '<a href="javascript:void(0)" id="btnedit_kontrak" kode="' . enc_dec(1,  $rj['ID']) . '" idemp="' .$rj['IDEMP'] . '" class="btn btn-info btn-xs"  data-toggle="tooltip" title="Edit"><i class="fa fa-edit"></i></a> 
			<a href="#" id="btndel_kontrak" kode="' . enc_dec(1,  $rj['ID']) . '" class="btn btn-danger btn-xs"  data-toggle="tooltip" title="Delete"><i class="fa fa-times"></i></a> ';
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
$('a#btnadd_kontrak').on('click',function(){
   open_modal('Form Riwayat Kontrak','<?=base_url()?>hrdkepegawaian/input_kontrak?idemp=<?=$idemp?>','<img src="<?=IMG_URL?>ajax-loader1.gif">');
   
 });

 $('a#btnedit_kontrak').on('click',function(){
    var id = $(this).attr('kode');
    var idemp = $(this).attr('idemp');
    open_modal('Form Edit Kontrak','<?=base_url()?>hrdkepegawaian/input_kontrak?mod=edit&id='+id+'&idemp='+idemp,'<img src="<?=IMG_URL?>ajax-loader1.gif">');
});

$('#list_kontrak tbody').on('click', '#btndel_kontrak', function() {
     if (confirm('Do You Want to Delete This Data?')) {
          var data = $(this).closest('tr')[0].cells;
          var kode = $(this).attr('kode');
          $.post('<?=base_url()?>hrdkepegawaian/kontrak_del', {
          kode: kode
          }, function(data) {
          location.reload();
          });
     }
}); 
</script>  