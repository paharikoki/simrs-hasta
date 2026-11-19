<?php

use App\Models\Mapp;
use App\Libraries\Lapp;
use App\Libraries\Lsimrs;
$this->mapp = new Mapp();
$this->lapp = new Lapp();
$this->simrs = new Lsimrs();
$this->request = \Config\Services::request();
// echo $idemp;
$qj = $this->mapp->qjabatan_pegawai($idemp,$id=0);

?>

<a class="btn btn-primary btn-sm mb-2" href="javascript:void(0)" id="btnadd_jabatan" title="Add"><i class="fa fa-plus"></i> Tambah</a>
<div class="table-responsive">
<table id="listjabatan" class="table table-bordered table-striped table-hover" width="100%">
    <thead class="bg-gradient-lightblue">
    <tr>
        <td>No</td>
        <td>Nama Jabatan</td>
        <td>Jenis</td>
        <td>Unit Kerja</td>
        <td>No SK</td>
        <td>Tgl SK</td>
        <td>PJ Unit</td>
        <td>Utama</td>
        <td>Status Jabatan</td>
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
        <td><?=$rj['JOBTITLE']?></td>
        <td><?php $jenis = $rj['IDJENIS']==1 ? 'Fungsional' : 'Struktural'; echo $jenis; ?></td>
        <td><?=$rj['namadept']?></td>
        <td><?=$rj['NO_SK']?></td>
        <td><?=date_empty_1970(dateformatindo($rj['TGL_SK'],71));?></td>
        <td><?=yesno_1($rj['PJ_UNIT'])?></td>
        <td><?=yesno_1($rj['UTAMA'])?></td>
        <td><?=status_aktif($rj['STATUS_JABATAN'])?></td>
        <td><?php	
            $btn_act = '<a href="javascript:void(0)" id="btnedit_jabatan" kode="' . enc_dec(1,  $rj['ID']) . '" idemp="' .$rj['IDEMP'] . '" class="btn btn-info btn-xs"  data-toggle="tooltip" title="Edit"><i class="fa fa-edit"></i></a> 
			<a href="#" id="btndel_jabatan" kode="' . enc_dec(1,  $rj['ID']) . '" class="btn btn-danger btn-xs"  data-toggle="tooltip" title="Delete"><i class="fa fa-times"></i></a> ';
            echo $btn_act;
            ?>
        </td>
    </tr>
    <?php 
    $no++;
    }
    ?>
    </tbody>
</table>
</div>
<script>
$('a#btnadd_jabatan').on('click',function(){
   open_modal('Form Jabatan','<?=base_url()?>hrdkepegawaian/input_jabatan?idemp=<?=$idemp?>','<img src="<?=IMG_URL?>ajax-loader1.gif">');
});
$('a#btnedit_jabatan').on('click',function(){
    var id = $(this).attr('kode');
    var idemp = $(this).attr('idemp');
    open_modal('Form Edit Jabatan','<?=base_url()?>hrdkepegawaian/input_jabatan?mod=edit&id='+id+'&idemp='+idemp,'<img src="<?=IMG_URL?>ajax-loader1.gif">');
});

$('#listjabatan tbody').on('click', '#btndel_jabatan', function() {
            if (confirm('Do You Want to Delete This Data?')) {
                var data = $(this).closest('tr')[0].cells;
                var kode = $(this).attr('kode');
                $.post('<?=base_url()?>hrdkepegawaian/jabatan_del', {
                    kode: kode
                }, function(data) {
                  location.reload();
                });
            }
        });
</script>  