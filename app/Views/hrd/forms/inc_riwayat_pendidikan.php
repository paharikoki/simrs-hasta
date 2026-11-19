<?php
use App\Models\Mapp;
use App\Libraries\Lapp;
use App\Libraries\Lsimrs;
$this->mapp = new Mapp();
$this->lapp = new Lapp();
$this->simrs = new Lsimrs();
$this->request = \Config\Services::request();
$qj = $this->mapp->qpendidikan_pegawai($idemp,$id=0);
?>
<a class="btn btn-primary btn-sm mb-2" href="javascript:void(0)" id="btnadd_pendidikan" title="Add"><i class="fa fa-plus"></i> Tambah</a>
<div class="table-responsive">
<table id="list_pendidikan" class="table table-bordered table-striped table-hover" width="100%">
    <thead class="bg-gradient-lightblue">
    <tr>
        <td>No</td>
        <td>Pendidikan</td>
        <td>Nama Pendidikan</td>
        <td>Tempat</td>
        <td>Jurusan</td>
        <td>No Ijazah</td>
        <td>Tahun Ijazah</td>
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
        <td><?php 
        $qp = $this->mapp->qpendidikan($rj['IDPENDIDIKAN']); 
        $rp = $qp->getRowArray(); 
        echo $rp['PENDIDIKAN']; ?></td>
        <td><?=$rj['NAMA']?></td>
        <td><?=$rj['TEMPAT']?></td>
        <td><?=$rj['JURUSAN']?></td>
        <td><?=$rj['NO_IJAZAH']?></td>
        <td><?=$rj['TH_IJAZAH']?> <br>
        <?php if (!empty($rj['NAMA_FILE'])) { echo '<a class="btn btn-sm btn-default" href="'.UPLOAD_URL.'files/hrd/'.$rj['NAMA_FILE'].'" target="_blank"><i class="fa fa-file"></i>   Lihat File</a> '; } ?>
        </td>
        <td><?php	
            $btn_act = '<a href="javascript:void(0)" id="btnedit_pendidikan" kode="' . enc_dec(1,  $rj['ID']) . '" idemp="' .$rj['IDEMP'] . '" class="btn btn-info btn-xs"  data-toggle="tooltip" title="Edit"><i class="fa fa-edit"></i></a> 
			<a href="#" id="btndel_pendidikan" kode="' . enc_dec(1,  $rj['ID']) . '" class="btn btn-danger btn-xs"  data-toggle="tooltip" title="Delete"><i class="fa fa-times"></i></a> ';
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
$('a#btnadd_pendidikan').on('click',function(){
   open_modal('Form Riwayat Pendidikan','<?=base_url()?>hrdkepegawaian/input_pendidikan?idemp=<?=$idemp?>','<img src="<?=IMG_URL?>ajax-loader1.gif">');
}); 


$('a#btnedit_pendidikan').on('click',function(){
    var id = $(this).attr('kode');
    var idemp = $(this).attr('idemp');
    open_modal('Form Edit Pendidikan','<?=base_url()?>hrdkepegawaian/input_pendidikan?mod=edit&id='+id+'&idemp='+idemp,'<img src="<?=IMG_URL?>ajax-loader1.gif">');
});

$('#list_pendidikan tbody').on('click', '#btndel_pendidikan', function() {
     if (confirm('Do You Want to Delete This Data?')) {
          var data = $(this).closest('tr')[0].cells;
          var kode = $(this).attr('kode');
          $.post('<?=base_url()?>hrdkepegawaian/pendidikan_del', {
          kode: kode
          }, function(data) {
          location.reload();
          });
     }
}); 
</script>  



