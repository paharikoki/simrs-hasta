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
                <h3 class="card-title text-bold">Hasil Laboratorium</h3>
            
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
    $qfile = $this->mpenunjang->list_uploadlab($idp,$idx);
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
   $qhasil = $this->mpenunjang->qhasil_lab_list($idp,$idx);
     $list_hasil = $qhasil->getResultArray();
    if ($qhasil->getNumRows() > 0):
        
    ?>
    <div class="text-bold text-md pb-2">Hasil Lab </div>
    <table width="100%" class="table table-bordered table-hover table-striped">
      <thead>
        <tr class="bg-gradient-lightblue">
          <td width="10%">No LAB</td> 
          <td width="15%">Tgl Hasil</td> 
          <td width="15%">Tgl Diambil</td> 
          <td width="15%">Analis</td> 
          <td width="15%">Dokter</td> 
          <td width="20%">Kesimpulan</td> 
          <td width="10%">Aksi</td> 
        </tr>
      </thead>
      <tbody>
        <?php  $no=1;
              foreach($list_hasil as $row) {
        ?>        
         <tr>
                <td><?=$row['NOHASIL']?></td>
                <td><?=dateformatindo($row['TGLHASIL'])?></td> 
                <td><?=dateformatindo($row['TGLDIAMBIL'])?></td> 
                <td><?=$this->simrs->get_nama_karyawan($row['KDANALIS_LAB'])?></td> 
                <td><?=$this->simrs->get_nama_karyawan($row['KDDOKTER'])?></td> 
                <td><?=$row['KESIMPULAN']?></td>              
                <td>
                <?php
                  if($row['CREATED_BY']==session()->get('idp')) :
                      echo '<a target="_blank" class="btn btn default btn-xs" href="'.base_url().'prints/print_hasillab?idt='.$row['ID'].'&idp='.$row['IDXPASIEN'].'&idx='.$row['IDXDAFTAR'].'&print=ok"><i class="fa fa-print"></i> Hasil Lab</a> ';

                  endif;  
                ?>

                </td>
              </tr>  
      <?php } ?>  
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