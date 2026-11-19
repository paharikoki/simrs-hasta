<?php
use App\Models\Mapp;
use App\Libraries\Lapp;
use App\Libraries\Lsimrs;
$this->mapp = new Mapp();
$this->lapp = new Lapp();
$this->simrs = new Lsimrs();
$this->request = \Config\Services::request();
$qj = $this->mapp->qpekerjaan_pegawai($idemp,$id=0);
?>
<a class="btn btn-primary btn-sm mb-2" href="javascript:void(0)" id="btnadd_pekerjaan" title="Add"><i class="fa fa-plus"></i> Tambah</a>
<div class="table-responsive">
<table id="list_pekerjaan" class="table table-bordered table-striped table-hover" width="100%">
    <thead class="bg-gradient-lightblue">
    <tr>
        <td>No</td>
        <td>Nama Pekerjaan / Jabatan</td>
        <td>Nama Perusahaan</td>
        <td>Alamat</td>
        <td>Tgl Masuk</td>
        <td>Tgl Keluar</td>
        <td>Alasan Keluar</td>
        <td>Keterangan</td>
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
        <td><?=$rj['JABATAN']?></td>
        <td><?=$rj['NAMA_PERUSAHAAN']?></td>
        <td><?=$rj['ALAMAT']?></td>
        <td><?=date_empty_1970(dateformatindo($rj['TGL_MASUK'],71))?></td>
        <td><?=date_empty_1970(dateformatindo($rj['TGL_KELUAR'],71))?></td>
        <td><?=$rj['ALASAN_KELUAR']?></td>
        <td><?=$rj['KETERANGAN']?></td>
        <td><?php	
            $btn_act = '<a href="javascript:void(0)" id="btnedit_pekerjaan" kode="' . enc_dec(1,  $rj['ID']) . '" idemp="' .$rj['IDEMP'] . '" class="btn btn-info btn-xs"  data-toggle="tooltip" title="Edit"> <i class="fa fa-edit"></i></a> 
			<a href="#" id="btndel_pekerjaan" kode="' . enc_dec(1,  $rj['ID']) . '" class="btn btn-danger btn-xs"  data-toggle="tooltip" title="Delete"><i class="fa fa-times"></i></a> ';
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
$('a#btnadd_pekerjaan').on('click',function(){
   open_modal('Form Riwayat Pekerjaan','<?=base_url()?>hrdkepegawaian/input_pekerjaan?idemp=<?=$idemp?>','<img src="<?=IMG_URL?>ajax-loader1.gif">');
   
  }); 
  $('a#btnedit_pekerjaan').on('click',function(){
    var id = $(this).attr('kode');
    var idemp = $(this).attr('idemp');
    open_modal('Form Edit Pekerjaan','<?=base_url()?>hrdkepegawaian/input_pekerjaan?mod=edit&id='+id+'&idemp='+idemp,'<img src="<?=IMG_URL?>ajax-loader1.gif">');
});

$('#list_pekerjaan tbody').on('click', '#btndel_pekerjaan', function() {
     if (confirm('Do You Want to Delete This Data?')) {
          var data = $(this).closest('tr')[0].cells;
          var kode = $(this).attr('kode');
          $.post('<?=base_url()?>hrdkepegawaian/pekerjaan_del', {
          kode: kode
          }, function(data) {
          location.reload();
          });
     }
}); 
</script>  



