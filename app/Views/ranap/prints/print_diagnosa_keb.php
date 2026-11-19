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
 
 $this->db->query("update t_diagnosakep_implementasi set PRINT_COUNTER=PRINT_COUNTER+1,PRINT_BY='".session()->get('idp')."',PRINT_DATE='".datenow()."' where IDXDAFTAR='".trim($this->request->getGet('idx'))."'"); 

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
           <span class="font14" align="center"><strong><u>RENCANA KEBIDANAN<u></strong></span> 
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
      <td width="15%">Kamar / NO TT </td>
      <td width="35%"><?=$namakamar?> / <?=$nott?></td>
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
      <th width="15%">Penyebab - Gejala</th>
      <th width="15%">Luaran - Kriteria Hasil</th>
      <th width="20%">Intervensi</th>  
	  <th width="15%">Keterangan</th> 
      <th width="15%">Pemeriksa</th>  
    </tr>
    </thead>
      <tbody>
    <?php foreach ($qt->getResultArray() as $rt) : 
     $id_diagnosis = $rt['id_diagnosis'];
     $id_penyebab = $rt['id_penyebab'];
     $id_gejala = $rt['id_gejala'];
     $id_kriteria_hasil = $rt['id_kriteria_hasil'];    
	 $id_kriteria_luaran = $rt['id_kriteria_luaran'];    
     $id_int_observasi = $rt['id_int_observasi'];
     $id_int_terapeutik = $rt['id_int_terapeutik'];
     $id_int_edukasi = $rt['id_int_edukasi'];
     $id_int_kolaborasi = $rt['id_int_kolaborasi'];
	 $keterangan = $rt['KETERANGAN'];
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
    <td>	<strong class="text-success">- Penyebab</strong> <br>
       <?php
				if ($id_diagnosis!='' && $id_penyebab!='0'):
				$_arrd = explode('#',$id_diagnosis); 	 
		  for ($i=0;$i<count($_arrd);$i++) :
	      $qds = $this->db->query("select KODE,NAMA_DIAGNOSIS from askeb_diagnosis where KODE='".$_arrd[$i]."'");
		  $rds = $qds->getResultArray();
		echo '<strong>'.@$rds[0]['NAMA_DIAGNOSIS'].'</strong><br>';	
					$_arr = explode('#',$id_penyebab); 
			for ($j=0;$j<count($_arr);$j++) {
					$sql	= $this->db->query("select * from askeb_penyebab where KODE='".@$_arr[$j]."'  and STATUSID=1 order by KODE ASC");
					  $ds = $sql->getResultArray();
			  if (@$rds[0]['KODE']==@$ds[0]['KODEDIAGNOSIS']) :
					 echo '- '.$ds[0]['PENYEBAB'].'<br>'; 
				endif;		
				 
				}
		endfor;
		endif;	
			?>
            
            <br>
					<div id="gejalapilih">
						<strong>- Gejala</strong> <br>
					 <?php
				if ($id_diagnosis!='' && $id_gejala!='0'):
				$_arrd = explode('#',$id_diagnosis);
		  for ($i=0;$i<count($_arrd);$i++) :
	      $qds = $this->db->query("select KODE,NAMA_DIAGNOSIS from askeb_diagnosis where KODE='".$_arrd[$i]."'");
		  $rds = $qds->getResultArray();
		  	echo '<strong>'.@$rds[0]['NAMA_DIAGNOSIS'].'</strong><br>';		
						$_arr = explode('#',$id_gejala);
		  for ($j=0;$j<count($_arr);$j++) {
			 $sql	= $this->db->query("select * from askeb_penanda where KODE='".@$_arr[$j]."'  and STATUSID=1 order by KODE ASC");
			   $ds = $sql->getResultArray();
			  if (@$rds[0]['KODE']==@$ds[0]['KODEDIAGNOSIS']) :
					 echo '- '.$ds[0]['TANDA_GEJALA'].'<br>'; 
				endif;	
			
			}
				endfor;		
				endif;		
			?>
     </div>	</td>
     <td><div id="luaranpilih">
							<strong class="text-success">- Luaran</strong> <br>
					 <?php
					if ($id_diagnosis!='' && $id_kriteria_luaran!='0'):
					$_arrd = explode('#',$id_diagnosis);
		  for ($i=0;$i<count($_arrd);$i++) :
	      $qds = $this->db->query("select KODE,NAMA_DIAGNOSIS from askeb_diagnosis where KODE='".$_arrd[$i]."'");
		  $rds = $qds->getResultArray();
		  	echo '<strong>'.@$rds[0]['NAMA_DIAGNOSIS'].'</strong><br>';		
						$_arr = explode('#',$id_kriteria_luaran);
		  for ($j=0;$j<count($_arr);$j++) {
			  $sql	= $this->db->query("select * from askeb_luaran where KODE = '".$_arr[$j]."' order by KODE ASC");
			   $ds = $sql->getResultArray();
			  if (@$rds[0]['KODE']==@$ds[0]['KODEDIAGNOSIS']) :
					 echo '- '.$ds[0]['LUARAN'].'<br>'; 
				endif;	
			
			}
				endfor;		
				endif;				
			?>
     </div>	
				<br>
				<div id="kriteriahasilpilih">
						<strong class="text-success">- Kriteria Hasil</strong><br>
					 <?php
						if ($id_diagnosis!='' && $id_kriteria_hasil!='0'):
				$_arrd = explode('#',$id_diagnosis);
		  for ($i=0;$i<count($_arrd);$i++) :
	      $qds = $this->db->query("select KODE,NAMA_DIAGNOSIS from askeb_diagnosis where KODE='".$_arrd[$i]."'");
		  $rds = $qds->getResultArray();
		  	echo '<strong>'.@$rds[0]['NAMA_DIAGNOSIS'].'</strong><br>';		
						$_arr = explode('#',$id_kriteria_hasil);
		  for ($j=0;$j<count($_arr);$j++) {
			  $sql	= $this->db->query("select * from askeb_kriteria_hasil where KODE = '".$_arr[$j]."' order by KODE ASC");
			   $ds = $sql->getResultArray();
			  if (@$rds[0]['KODE']==@$ds[0]['KODEDIAGNOSIS']) :
					 echo '- '.$ds[0]['KRITERIA'].'<br>'; 
				endif;	
			
			}
				endfor;		
				endif;
			?>
     </div>	 </td>
     <td> 	<div id="int_observasipilih">
							<strong class="text-success">- Monitor</strong> <br>
					 <?php
							if ($id_diagnosis!='' && $id_int_observasi!='0'):
								$_arrd = explode('#',$id_diagnosis);
		  for ($i=0;$i<count($_arrd);$i++) :
	      $qds = $this->db->query("select KODE,NAMA_DIAGNOSIS from askeb_diagnosis where KODE='".$_arrd[$i]."'");
		  $rds = $qds->getResultArray();
		  	echo '<strong>'.@$rds[0]['NAMA_DIAGNOSIS'].'</strong><br>';		
						$_arr = explode('#',$id_int_observasi);
		  for ($j=0;$j<count($_arr);$j++) {
			  $sql	= $this->db->query("select * from askeb_int_observasi where KODE = '".$_arr[$j]."' order by KODE ASC");
			   $ds = $sql->getResultArray();
			  if (@$rds[0]['KODE']==@$ds[0]['KODEDIAGNOSIS']) :
					 echo '- '.$ds[0]['OBSERVASI'].'<br>'; 
				endif;	
			
			}
				endfor;		
			
				endif;			
			?>
     </div>	
				 <br>
					<div id="int_terapeutikpilih">
							<strong class="text-success">- Observasi </strong><br>
					 <?php
						if ($id_diagnosis!='' && $id_int_terapeutik!='0'):
							$_arrd = explode('#',$id_diagnosis);
		  for ($i=0;$i<count($_arrd);$i++) :
	      $qds = $this->db->query("select KODE,NAMA_DIAGNOSIS from askeb_diagnosis where KODE='".$_arrd[$i]."'");
		  $rds = $qds->getResultArray();
		  	echo '<strong>'.@$rds[0]['NAMA_DIAGNOSIS'].'</strong><br>';		
						$_arr = explode('#',$id_int_terapeutik);
		  for ($j=0;$j<count($_arr);$j++) {
			  $sql	= $this->db->query("select * from askeb_int_terapi where KODE = '".$_arr[$j]."' order by KODE ASC");
			   $ds = $sql->getResultArray();
			  if (@$rds[0]['KODE']==@$ds[0]['KODEDIAGNOSIS']) :
					 echo '- '.$ds[0]['TERAPI'].'<br>'; 
				endif;	
			
			}
				endfor;		
						
				endif;
			?>
     </div>	
					<br>
					<div id="int_edukasipilih">
						<strong class="text-success">- Edukasi</strong> <br>
					 <?php
					
						if ($id_diagnosis!='' && $id_int_edukasi!='0'):
							$_arrd = explode('#',$id_diagnosis);
		  for ($i=0;$i<count($_arrd);$i++) :
	      $qds = $this->db->query("select KODE,NAMA_DIAGNOSIS from askeb_diagnosis where KODE='".$_arrd[$i]."'");
		  $rds = $qds->getResultArray();
		  	echo '<strong>'.@$rds[0]['NAMA_DIAGNOSIS'].'</strong><br>';		
						$_arr = explode('#',$id_int_edukasi);
		  for ($j=0;$j<count($_arr);$j++) {
			  $sql	= $this->db->query("select * from askeb_int_edukasi where KODE = '".$_arr[$j]."' order by KODE ASC");
			   $ds = $sql->getResultArray();
			  if (@$rds[0]['KODE']==@$ds[0]['KODEDIAGNOSIS']) :
					 echo '- '.$ds[0]['EDUKASI'].'<br>'; 
				endif;	
			
			}
				endfor;		
						
		
				endif;
			?>
     </div>	
					<br>
					<div id="int_kolaborasipilih">
						<strong class="text-success">- Kolaborasi</strong> <br>
					 <?php
						if ($id_diagnosis!='' && $id_int_kolaborasi!='0'):
							$_arrd = explode('#',$id_diagnosis);
		  for ($i=0;$i<count($_arrd);$i++) :
	      $qds = $this->db->query("select KODE,NAMA_DIAGNOSIS from askeb_diagnosis where KODE='".$_arrd[$i]."'");
		  $rds = $qds->getResultArray();
		  	echo '<strong>'.@$rds[0]['NAMA_DIAGNOSIS'].'</strong><br>';		
						$_arr = explode('#',$id_int_kolaborasi);
		  for ($j=0;$j<count($_arr);$j++) {
			  $sql	= $this->db->query("select * from askeb_int_kolaborasi where KODE = '".$_arr[$j]."' order by KODE ASC");
			   $ds = $sql->getResultArray();
			  if (@$rds[0]['KODE']==@$ds[0]['KODEDIAGNOSIS']) :
					 echo '- '.$ds[0]['KOLABORASI'].'<br>'; 
				endif;	
			
			}
				endfor;		
						
				endif;
			?>
     </div>	</td>
	 <td><?=$rt['KETERANGAN']?></td>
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