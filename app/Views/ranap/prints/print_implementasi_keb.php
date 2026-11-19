<?php
use App\Models\Mapp;
use App\Models\Mrajal;
use App\Models\Mranap;
use App\Libraries\Lsimrs;
use App\Libraries\Lapp;
$this->request = \Config\Services::request();
$this->mapp = new Mapp();
$this->mrajal = new Mrajal();
$this->mranap = new Mranap();
$this->simrs = new Lsimrs();
$this->db = db_connect();
?>
<html>
<link rel="stylesheet" type="text/css" href="<?=STATIC_PATH?>css/print.css">
<style>

.page-header, .page-header-space {
  height: 170px;
}

.page-footer, .page-footer-space {
  height: 20px;

}

.page-footer {
  position: fixed;
  bottom: 0;
  width: 100%;
  border-top: 1px solid black; 
  
}

.page-header {
  position: fixed;
  top: 0mm;
  width: 100%;
   
}

.page {
  page-break-after: always;
}

@page {
    margin-top:7px;
    margin-left: 5px;
	margin-right: 7px;
}

@media print {
   thead {display: table-header-group;} 
   tfoot {display: table-footer-group;}
   
   button {display: none;}
   
   body {margin: 0;}
   
   
}
</style>
<?php 
$koderm = 'RM-114'; 
if (strlen($this->request->getGet('idx'))>'9' OR ctype_digit($this->request->getGet('idx'))==FALSE) {
    return redirect()->to(base_url('rawatinap'));
    exit();
} 
else if (ctype_digit($this->request->getGet('idp'))==FALSE) {
    return redirect()->to(base_url('rawatinap'));
        exit();
} else {

    $idx=trim($this->request->getGet('idx'));
    $idp=trim($this->request->getGet('idp'));
    $qpx = $this->mranap->get_pasien_ranap_1($idx,$idp);
    if ($qpx->getNumRows() > 0 ) {
      $rpx = $qpx->getResultArray();
        $namapx = $rpx[0]['NAMA'];
        $ida = $rpx[0]['ID_ADMISSION'];
        $idxdaftar = $idx =  $rpx[0]['IDXDAFTAR'];
        $idxpasien =  $rpx[0]['IDXPASIEN'];
        $namapx = $rpx[0]['namapasien'];
        $norawat = $rpx[0]['NORAWAT'];
        $nomr= $rpx[0]['NOMR'];
        $umur_th = $rpx[0]['UMUR'];
        $umur_th_only = trim(substr($umur_th, 0, 3));
        $kdrujuk = $rpx[0]['KDRUJUK'];
    $kdpoly = $idkamar  = $rpx[0]['IDRUANG'];
        $dpjp =  $rpx[0]['DOKTERPJ'];
    $namakamar =  $rpx[0]['namakamar'];
        $nott = $rpx[0]['NOTT'];
        $kelaskamar = $rpx[0]['kelaskamar'];
        $idcarabayar = $rpx[0]['KDCARABAYAR'];
        $carabayar =  $rpx[0]['carabayar'];
        $kunjungan = ($rpx[0]['PASIENBARU']=='1')?'Baru':'Lama';
        $idkelompok_pasien =  $rpx[0]['IDKELOMPOK_PASIEN'];
        $cara_masuk = $rpx[0]['KDRUJUK'];
        $kelas = $rpx[0]['KELAS_RAWAT'];
        $tgl_masukrs_awal = $rpx[0]['TGL_MASUKRS_AWAL'];
        $tgl_masukrs = $rpx[0]['TGL_MASUKRS'];
        $titipan = $rpx[0]['IS_TITIPAN'];
        $kelas_asal = $rpx[0]['KELAS_ASAL'];
        $alamat = $rpx[0]['ALAMAT'];
        $idkecamatan = $rpx[0]['IDKECAMATAN'];
        $status_masuk = $rpx[0]['statusmasuk'];
        $status_keluar = $rpx[0]['statuskeluar'];
        
    } else {
        return redirect()->to(base_url('rawatinap'));
        exit();
    }
} 
if ($this->request->getGet('print') && $this->request->getGet('print')=='ok') {
 
 $this->db->query("update t_diagnosakeb_implementasi set PRINT_COUNTER=PRINT_COUNTER+1,PRINT_BY='".session()->get('idp')."',PRINT_DATE='".datenow()."' where IDXDAFTAR='".trim($this->request->getGet('idx'))."'"); 

?> 
<script type="text/javascript">
var lama = 1000000;
t = null;
function Tutup(){
window.print();
t = setTimeout("self.close()",lama);
}

</script>
<body OnLoad="Tutup()">
<?php
} else {
echo '<body>';
}
?>
<div class="page-header">


        
<?php include APPPATH.'Views/inc.header_label.php'; ?>
 <table width="100%" border="0" cellpadding="2" cellspacing="0" class="font11">
 <tr> 
    <td align="right">
        <?=$koderm?> &nbsp; &nbsp;
    </td>
 </tr>
  <tr>
    <td align="center">
           <span class="font14" align="center"><strong><u>IMPLEMENTASI KEBIDANAN DAN CATATAN PERKEMBANGAN<u></strong></span> 
    </td>
  </tr>
</table>   
<p>&nbsp;</p>  
  
</div>
	<table width="100%">
<thead>
		<tr>
			<td>
				<!--place holder for the fixed-position header-->
				<div class="page-header-space"></div>
			</td>
		</tr>
	</thead>

	<tbody>
		<tr>
			<td>  
			<div class="page">  
				

<table width="100%" border="0" cellpadding="2" cellspacing="0" class="font11">
  <tbody>
    <tr>
      <td width="15%">Ruang / NO TT </td>
      <td width="35%"> <?=$namakamar?> / <?=$nott?></td>
			 <td width="15%">Tgl MRS</td>
      <td><?=dateformatindo($tgl_masukrs_awal)?></td>
    </tr>
  </tbody>
</table>
				
				
<?php
 $i=1;
  $qt = $this->mranap->qimplementasi_keb($id=0,$idxpasien,$idxdaftar);
?>
  <table width="100%" border="1" cellspacing="0" cellpadding="2" class="font11">
<thead>
    <tr>
      <th width="10%">Tanggal & Jam</th>
      <th width="15%">Diagnosa</th>
      <th width="15%">Observasi</th>
      <th width="15%">Terapeutik</th>
      <th width="15%">Edukasi</th>  
      <th width="15%">Kolaborasi</th>  
      <th width="15%">Pemeriksa</th>  
    </tr>
    </thead>
      <tbody>
    <?php foreach ($qt->getResultArray() as $rt) : 
     $id_diagnosis = $rt['id_diagnosis'];
     $id_imp_observasi = $rt['id_imp_observasi'];
     $id_imp_terapeutik = $rt['id_imp_terapeutik'];
     $id_imp_edukasi = $rt['id_imp_edukasi'];
     $id_imp_kolaborasi = $rt['id_imp_kolaborasi']; 
    ?>    
    <tr valign="top">
      <td><?=dateformatindo($rt['TGL_ASESMEN'],92)?> <br> 
      <?php $array_item = $this->simrs->shift_jaga(); echo ' Shift : '. extract_radio_single($rt['SHIFT'], $array_item); ?> </td>
      <td>    <?php
			if ($id_diagnosis!=''):
			$_arrd = [];	
			$_arrd = explode('#',$id_diagnosis);
	
				for ($i=0;$i<count($_arrd);$i++) :
				$sql = $this->db->query("select * from askeb_diagnosis where KODE='".@$_arrd[$i]."' order by KODE ASC");
				if($sql->getNumRows() > 0){
					foreach($sql->getResultArray() as $ds) {
						if(!empty($_arrd[$i])) {
							if($_arrd[$i]==$ds['KODE']){ echo ' - '.$ds['NAMA_DIAGNOSIS'].'<br>'; }
						} 
					}
					
				} else {
					echo 'Tidak ada diagnosis di kategori tersebut';
				}
				
				endfor;	
			endif;			
			?></td>
      <td>
					 <?php 
						if ($id_diagnosis!='' && $id_imp_observasi!='0'):
							$_arrd = explode('#',$id_diagnosis);
		  for ($i=0;$i<count($_arrd);$i++) :
	      $qds = $this->db->query("select KODE,NAMA_DIAGNOSIS from askeb_diagnosis where KODE='".$_arrd[$i]."'");
		  $rds = $qds->getResultArray();
		  	echo '<strong>'.@$rds[0]['NAMA_DIAGNOSIS'].'</strong><br>';		
						$_arr = explode('#',$id_imp_observasi);
		  for ($j=0;$j<count($_arr);$j++) {
			  $sql	= $this->db->query("select * from askeb_imp_observasi where KODE = '".$_arr[$j]."' order by KODE ASC");
			   $ds = $sql->getResultArray();
			  if (@$rds[0]['KODE']==@$ds[0]['KODEDIAGNOSIS']) :
					 echo '- '.$ds[0]['OBSERVASI'].'<br>'; 
				endif;	
			
			}
				endfor;		
						
			
				endif;	
			?></td>
      <td>
					 <?php
							if ($id_diagnosis!=''  && $id_imp_terapeutik!='0'):
							$_arrd = explode('#',$id_diagnosis);
		  for ($i=0;$i<count($_arrd);$i++) :
	      $qds = $this->db->query("select KODE,NAMA_DIAGNOSIS from askeb_diagnosis where KODE='".$_arrd[$i]."'");
		  $rds = $qds->getResultArray();
		  	echo '<strong>'.@$rds[0]['NAMA_DIAGNOSIS'].'</strong><br>';		
						$_arr = explode('#',$id_imp_terapeutik);
		  for ($j=0;$j<count($_arr);$j++) {
			  $sql	= $this->db->query("select * from askeb_imp_terapi where KODE = '".$_arr[$j]."' order by KODE ASC");
			   $ds = $sql->getResultArray();
			  if (@$rds[0]['KODE']==@$ds[0]['KODEDIAGNOSIS']) :
					 echo '- '.$ds[0]['TERAPI'].'<br>'; 
				endif;	
			
			}
				endfor;		
						
			
				endif;	
			?></td>
      <td>
					 <?php
							if ($id_diagnosis!='' && $id_imp_edukasi!='0'):
							$_arrd = explode('#',$id_diagnosis);
		  for ($i=0;$i<count($_arrd);$i++) :
	      $qds = $this->db->query("select KODE,NAMA_DIAGNOSIS from askeb_diagnosis where KODE='".$_arrd[$i]."'");
		  $rds = $qds->getResultArray();
		  	echo '<strong>'.@$rds[0]['NAMA_DIAGNOSIS'].'</strong><br>';		
						$_arr = explode('#',$id_imp_edukasi);
		  for ($j=0;$j<count($_arr);$j++) {
			  $sql	= $this->db->query("select * from askeb_imp_edukasi where KODE = '".$_arr[$j]."' order by KODE ASC");
			   $ds = $sql->getResultArray();
			  if (@$rds[0]['KODE']==@$ds[0]['KODEDIAGNOSIS']) :
					 echo '- '.$ds[0]['EDUKASI'].'<br>'; 
				endif;	
			
			}
				endfor;		
						
				endif;
			?></td>
      <td>	
					 <?php
				if ($id_diagnosis!='' && $id_imp_kolaborasi!='0'):
					$_arrd = explode('#',$id_diagnosis);
		  for ($i=0;$i<count($_arrd);$i++) :
	      $qds = $this->db->query("select KODE,NAMA_DIAGNOSIS from askeb_diagnosis where KODE='".$_arrd[$i]."'");
		  $rds = $qds->getResultArray();
		  	echo '<strong>'.@$rds[0]['NAMA_DIAGNOSIS'].'</strong><br>';		
						$_arr = explode('#',$id_imp_kolaborasi);
		  for ($j=0;$j<count($_arr);$j++) {
			  $sql	= $this->db->query("select * from askeb_imp_kolaborasi where KODE = '".$_arr[$j]."' order by KODE ASC");
			   $ds = $sql->getResultArray();
			  if (@$rds[0]['KODE']==@$ds[0]['KODEDIAGNOSIS']) :
					 echo '- '.$ds[0]['KOLABORASI'].'<br>'; 
				endif;	
			
			}
				endfor;		
				
				endif;
			?></td>
      <td align="center">  <?php	echo '<p>'.$this->simrs->dsp_ttd_large($rt['CREATED_BY']).'</p>';			 
      echo '('.$this->simrs->get_nama_karyawan($rt['CREATED_BY']).')'; ?>
	 </td> 
     
    </tr>
      <? $i++; endforeach; ?>
  </tbody>

</table>

<br><br>
<table width="100%" border="0" cellpadding="2" cellspacing="0" class="font11">
    <tr>
        <td align="center">
        ID PASIEN <br><img alt="<?=$idxpasien?>" src="<?=base_url()?>cetak/cetak_barcode?codetype=Code39&size=50&text=<?=$idxpasien?>" width="150"/>
        </td>
        <td width="30%" align="center">
         Kepanjen, <?=date('d-m-Y')?><br>
       
       
        </td>
    </tr>
</table><br>
	<div class="font9"><em>dicetak oleh:<?=session()->get('nama')?> tgl. <?=datenow()?> </em></div>
</div>
	 </td>
	</tr>
</tbody>



</table>				

</body>
</html>	