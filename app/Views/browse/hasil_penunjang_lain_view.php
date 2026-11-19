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
$this->db = db_connect();

if (strlen($idx)>'9' OR ctype_digit($idx)==FALSE) {
  return redirect()->to('/rawatjalan');
    
    exit();
} 
else if (ctype_digit($idp)==FALSE) {
  return redirect()->to('/rawatjalan');
        exit();
} else {

    $idx=trim($idx);
    $idp=trim($idp);
    $qpx = $this->mrajal->get_pasien_bykunjungan($idx,$idp);
    if ($qpx->getNumRows() > 0 ) {
      $rpx = $qpx->getResultArray();
      $namapx = $rpx[0]['NAMA'];
      $idxdaftar = $rpx[0]['IDXDAFTAR'];
      $idxpasien =  $rpx[0]['IDXPASIEN'];
      $norawat = $rpx[0]['NORAWAT'];
      $nomr= $rpx[0]['NOMR'];
      $umur_th = $rpx[0]['UMUR'];
$umur_th_only = trim(substr($umur_th, 0, 3));
      $kdpoly = $idkamar  = $rpx[0]['KDPOLY'];
      $kddokter =  $rpx[0]['KDDOKTER'];
      $dpjp =  $rpx[0]['DPJP'];
      $namaklinik =  $rpx[0]['namaklinik'];
      $idcarabayar = $rpx[0]['IDCARABAYAR'];
      $carabayar =  $rpx[0]['carabayar'];
      $kunjungan = ($rpx[0]['PASIENBARU']=='1')?'Baru':'Lama';
      $kelompok_pasien =  $rpx[0]['namakelompok'];
      $cara_masuk = $rpx[0]['KDRUJUK'];
      $transportasi = $rpx[0]['TRANSPORTASI_DATANG'];
      $transportasi_lain = $rpx[0]['TRANSPORTASI_DATANG_LAIN'];
      $kelas = $rpx[0]['KELAS_RAWAT'];
    } else {
        return redirect()->to('/rawatjalan');
        exit();
    }
}
?>
<!DOCTYPE html>
<html>
<head><title>Hasil Penunjang Lainnya</title>
<?=$this->include('tpl/header')?>
</head>
<body class="hold-transition text-sm">
<div class="wrapper">
 
    <section class="content">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Hasil Penunjang Lainnya</h3>
            
            </div>
            <div class="card-body">
            <div align="right">&nbsp; <input type="button" name="back" id="close" value="Close" class="btn btn-warning btn-sm" onClick="javascript:window.close();">
</div><br>
<div class="content">
           <table width="100%" class="table table-bordered">
                <tr><td width="10%">No RM</td><td> : <?=$nomr?></td></tr>
                <tr><td>Nama</td><td> : <?=$namapx?></td></tr>
    </table>
  	<?php
        $qfile = $this->mpenunjang->qpenunjang_lainnya(0,$idp,$idx);
        if ($qfile->getNumRows() > 0):
        ?>
        <h5 class="pt-4">File yang telah diupload (<?=$qfile->getNumRows()?>)</h5>
        <div class="row">

            <? foreach ($qfile->getResultArray() as $rfile) { ?>
            <div class="col-lg-3 col-md-4 col-xs-6">
                <div class="img-thumbnail">
                <a  href="<?=UPLOAD_URL?>files/penunjang_lainnya/<?=$rfile['NAMA_FILE']?>" target="_blank">
               <?php  
			   $file_ext = pathinfo($rfile['NAMA_FILE'], PATHINFO_EXTENSION);
			      //echo strtolower($file_ext);
			   
			   if ($file_ext=='pdf') {
				  echo '<p><br><i class="fa fa-file-pdf fa-2x"> File PDF</i></p>';   
			   } else {
				   echo  '<img class="img-fluid" src="'.UPLOAD_URL.'files/penunjang_lainnya/thumb/t_'.$rfile['NAMA_FILE'].'" alt="">';
                  
			   }
			   ?>
                  </a>  
                   
                <div class = "caption">
                    <?=$rfile['JUDUL']?>
                    <em>( <?=$rfile['CREATED_DATE']?> | by <?=$this->simrs->get_nama_karyawan($rfile['CREATED_BY'])?> ) </em>
                    <? if($rfile['CREATED_BY']==session()->get('idp')) { ?>
                    <input type="button" name="btnbatal" id="btndel" value=" X " class="btn btn-danger btn-xs" kode="<?=$rfile['ID']?>" title="Hapus">
                    <? } ?>
                </div>
                </div>

            </div>

             <? } ?>

            </div>
        <? endif; ?>
        
      
</div>               
           
            </div>
        </div> 
    </section>
 
    <?=$this->include('tpl/footer_popup')?>

</body>
</html>