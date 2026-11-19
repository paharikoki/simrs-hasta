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
//echo strlen($this->request->getGet('idx'));


   
    $qpx = $this->mrajal->get_pasien_bykunjungan($idx,$idp);
    if (count($qpx->getResult()) > 0 ) {
      //if ($qpx->getResult()) {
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
      redirect()->to(base_url());
        exit();
    }

?>
<?=$this->include('tpl/header')?>
</head>
<body class="text-sm">
<!-- Site wrapper -->
<div class="wrapper">
 
    <section class="content">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title text-bold">Hasil Patologi Anatomi</h3>
            
            </div>
            <div class="card-body">
            <table width="100%" class="table table-bordered">
              <tr><td width="10%">No RM</td><td width="40%"> : <?=$nomr?></td>
              <td width="10%">Cara Bayar</td><td width="40%"> : <?php 
                  echo $carabayar;
              ?></td>
              </tr>
              <tr><td>Nama</td><td width="40%"> : <?=$namapx?></td>
						</tr>
            </table>
 <?php
    $qfile = $this->mpenunjang->list_uploadpa($idp,$idx);
    if ($qfile->getNumRows() > 0):
        ?>
        <h4>File yang telah diupload (<?=$qfile->getNumRows()?>)</h4>
        <div class="row">

            <?php foreach ($qfile->getResultArray() as $rfile) { ?>
                <div class="col-lg-3 col-md-4 col-xs-6 thumb">
                    <div class="thumbnail">
                        <a  href="<?=UPLOAD_URL?>files/lab/<?=$rfile['UPLOAD_PATH']?>/<?=$rfile['UPLOAD_FILE']?>" target="_blank">
                           <?  
			   $file_ext = pathinfo($rfile['UPLOAD_FILE'], PATHINFO_EXTENSION);
			      //echo strtolower($file_ext);
			   
			   if ($file_ext=='pdf') {
				  echo '<i class="fa fa-file-pdf fa-2x"> File PDF</i>';   
			   } else {
				   echo  '<img class="img-responsive" src="'.UPLOAD_URL.'files/lab/'.$rfile['UPLOAD_PATH'].'/thumb/t_'.$rfile['UPLOAD_FILE'].'" alt="">';
                  
			   }
			   ?>          
                        </a>
                        <div class = "caption">
                            <?=$rfile['CAPTION']?>
                           <em>( <?=$rfile['CREATED_DATE']?> | by <?=$this->simrs->get_nama_karyawan($rfile['CREATED_BY'])?> ) </em>
                        
                        </div>
                    </div>

                </div>

            <?php } ?>
          </div>
    <?php endif; ?>
    <?php
    $qexp = $this->mpenunjang->qhasil_pa_list($idp,$idx);
    if ($qexp->getNumRows() > 0):
        
    ?>
    <div class="text-bold text-md pb-2">Hasil PA </div>
    <table width="100%" class="table table-bordered table-hover table-striped">
      <thead>
        <tr class="bg-gradient-lightblue">
          <th width="10%">Tanggal</th>
          <th width="15%">Dokter</th>
           <th width="10%">Jenis Pemeriksaan</th>
          <th width="20%">Makroskopis</th>
          <th width="20%">Mikroskopis</th>
          <th width="25%">Kesimpulan</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($qexp->getResultArray() as $rexp) : 
        if ($rexp['JENIS_PA']=='1' ) {
          $jenis_pa = 'Sitologi';
           $btn = '<a  href="'.base_url().'prints/print_hasil_pasito?idt='.$rexp['ID'].'&print=ok" target="_blank" class="btn btn-sm btn-default"><i class="fa fa-print"></i></a>';
        } else {
          $jenis_pa = 'Histopatologi';
           $btn = '<a  href="'.base_url().'prints/print_hasil_pahisto?idt='.$rexp['ID'].'&print=ok" target="_blank" class="btn btn-sm btn-default"><i class="fa fa-print"></i></a>';
        }
        $makroskopis = str_replace(array('<p>','</p>'),array('','<br>'),$rexp['MAKROSKOPIS']).'';
        $mikroskopis = str_replace(array('<p>','</p>'),array('','<br>'),$rexp['MIKROSKOPIS']).'';
        $kesimpulan = str_replace(array('<p>','</p>'),array('','<br>'),$rexp['KESIMPULAN']).''; 
       
        ?>  
        <tr>
          <td><?=$rexp['TGLHASIL']?> <?=$btn?></td>
          <td><?=$this->simrs->get_nama_karyawan($rexp['KDDOKTER'])?></td>
          <td><?=$jenis_pa?></td>
          <td><?=$makroskopis?></td>
          <td><?=$mikroskopis?></td>
          <td><?=$kesimpulan?></td>
        </tr>
      <?php endforeach; ?>  
      </tbody>
    
    </table>         
    <?php endif; ?>       
            </div>
        </div> 
    </section>
 
    <?=$this->include('tpl/footer_popup')?>
<script>
$(document).ready(function(){
   <?=$add_js?>
});

</script>
</body>
</html>