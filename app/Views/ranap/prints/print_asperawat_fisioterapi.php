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
$koderm = 'RM-59';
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
 
 $this->db->query("update t_diagnosakep_ranap set PRINT_COUNTER=PRINT_COUNTER+1,PRINT_BY='".session()->get('idp')."',PRINT_DATE='".datenow()."' where IDXDAFTAR='".trim($this->request->getGet('idx'))."' and STATUSID='1'"); 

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

<?php
$data=array(); 
$sql1 = $this->db->query("SELECT a.*,b.* FROM t_diagnosakep_ranap a 
left join t_detail_diagnosakep_ranap b on a.id_diagnosakep=b.ID_DIAGNOSAKEP
	WHERE a.IDXPASIEN ='".$idxpasien."' and a.IDXDAFTAR='".$idxdaftar."' and STATUSID='1' and KODE_RM='".$koderm."' ORDER BY a.id_diagnosakep limit 1");		
     foreach ($sql1->getResultArray() as $rdata);
     $total_rows = $sql1->getNumRows();
     $id_diagnosakep	= !empty($rdata['id_diagnosakep']) ? $rdata['id_diagnosakep'] : '';

						
     $KASUS_BL_PERAWAT = !empty($rdata['KASUS_BL'])?$rdata['KASUS_BL']:'';
     $ANAMNESIS	= !empty($rdata['ANAMNESIS']) ? $rdata['ANAMNESIS'] : '';
     $AUTO_ANAMNESIS	= !empty($rdata['AUTO_ANAMNESIS']) ? $rdata['AUTO_ANAMNESIS'] : '';
     $HETERO_ANAMNESIS	= !empty($rdata['HETERO_ANAMNESIS']) ? $rdata['HETERO_ANAMNESIS'] : '';
     $HETERO_ANAMNESIS_DARI	= !empty($rdata['HETERO_ANAMNESIS_DARI']) ? $rdata['HETERO_ANAMNESIS_DARI'] : '';
     $HETERO_ANAMNESIS_HUBUNGAN	= !empty($rdata['HETERO_ANAMNESIS_HUBUNGAN']) ? $rdata['HETERO_ANAMNESIS_HUBUNGAN'] : '';
     $CARA_MASUK	= !empty($rdata['CARA_MASUK']) ? $rdata['CARA_MASUK'] : '';
		 $KDPOLY= !empty($rdata['KDPOLY']) ? $rdata['KDPOLY'] : '';
		 $created_by= !empty($rdata['created_by']) ? $rdata['created_by'] : '';	
		 $ID_DETAIL= !empty($rdata['ID_DETAIL']) ? $rdata['ID_DETAIL'] : '';	
						

		$_arrvar_perawat = ['RIWAYAT_PENYAKIT',
		'RIWAYAT_PENGOBATAN',
		'RIWAYAT_ALERGI'];
		 foreach ( $_arrvar_perawat as $val) :  
				${$val} = (!empty($rdata[''.$val.'']) OR @$rdata[''.$val.'']!='')?@$rdata[''.$val.'']:'';
		 endforeach;

$_arrvar_perawat = ['GCS',
'TEKANAN_DARAH',
'TEKANAN_DARAH_DIASTOLE',
'NADI_NOTE',										
'SPO2',
'TINGGI_BADAN',
'BERAT_BADAN',
'IMT',
'NADI',
'SUHU',
'PERNAFASAN'];
foreach ( $_arrvar_perawat as $val) :  
				${$val} = (!empty($rdata[''.$val.'']) OR @$rdata[''.$val.'']!='')?@$rdata[''.$val.'']:'';
endforeach;						
												
	
$_arrvar_perawat =['PEMERIKSAAN_PENUNJANG','OEDEM',	
'ATROPI',	
'DEKUBITUS',	
'TONUS',
'APHASIA',	
'NERVUS_CRANIALIS',	
'AUSKULTASI',	
'PEMERIKSAAN_KHUSUS',	
'IMPARTEMENT',	
'FUNCTIONAL_LIMITATION',	
'RENCANA_INTERVENSI',	
'INTERVENSI'];	
foreach ( $_arrvar_perawat as $val) :  
				${$val} = (!empty($rdata[''.$val.'']) OR @$rdata[''.$val.'']!='')?@$rdata[''.$val.'']:'';
endforeach;						
						
	     $TGL_KONTROL =!empty($rdata['TGL_KONTROL']) ? date('d-m-Y',strtotime($rdata['TGL_KONTROL'] )): '';
		  $tanggal_diag =!empty($rdata['TGL_ASESMEN']) ? date('Y-m-d',strtotime($rdata['TGL_ASESMEN'] )): date('Y-m-d');
      $jam_mulai =  !empty($rdata['jam_mulai']) ? date('H:i:s',strtotime($rdata['jam_mulai'])) : '';
	     $jam_selesai =  !empty($rdata['jam_selesai']) ? date('H:i:s',strtotime($rdata['jam_selesai'])) : '';

        
           include APPPATH.'Views/inc.header_label.php'; ?>

 <table width="100%" border="0" cellpadding="2" cellspacing="0" class="font11">
 <tr> 
    <td align="right">
       <?=$koderm?> &nbsp; &nbsp;
    </td>
 </tr>
  <tr>
    <td align="center">
           <span class="font14" align="center"><strong><u>PENGKAJIAN FISIOTERAPI<u></strong></span> 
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

	<tbody>		<tr>
			<td>  
			<div class="page">  
    
				<table width="100%" border="0">
  <tbody>
    <tr>
      <td width="10%">Kamar / NOTT</td>
      <td width="40%">: <?=$namakamar?> / <?=$nott?></td>
			<td width="10%">Tgl MRS</td>
      <td>: <?=dateformatindo($tgl_masukrs_awal,92)?></td>
    </tr>
  </tbody>
</table>
<table  width="100%" cellspacing="0" cellpadding="2">
		<tr>
			<td width="20%"><strong>DIISI OLEH FISIOTERAPIS</strong></td>
			<td>Tanggal : <?=$tanggal_diag?>
			Jam : <?=$jam_mulai?> s/d  <?=$jam_selesai?>
			Pemeriksa : 
                  <?php
								 $qd = $this->mranap->perawat_x_diagnosis($idxdaftar,$koderm);
								
                 $cekrow = $qd->getNumRows();
								 foreach ($qd->getResultArray() as $rd);
								 if ($cekrow > 0 ) {
								     if (trim($rd['created_by'])=='0' && (session()->get('idprofesi')==6 OR session()->get('idprofesi')==13)) {
									    echo session()->get('nama');
									 } else if (trim($rd['created_by'])!='0') {
                    					echo $this->simrs->get_nama_karyawan($rd['created_by']);
									 } 
									 
								  } else if ($cekrow==0 ) {
								    if (session()->get('idprofesi')==6 OR session()->get('idprofesi')==13) { 
								    echo session()->get('nama');
									  } else {
									   echo 'Belum Ada Fisioterapis Yang Menangani';
									  }
								  }
								 ?>
                         
            
			</td>
		</tr>	 
</table>	 
<table border="1" cellpadding="2" cellspacing="0" class="font11" width="100%">

    <tr>
        <td colspan="2" class="font12 bold"><strong>Anamnesis</strong></td>
    </tr>
	<tr>
        <td width="20%">Jenis Kasus</td>
		<td><?php if ($KASUS_BL_PERAWAT==1) echo 'Baru'; else echo 'Lama'; ?></td>
    </tr>
    <tr>
			<td>Informasi di dapat dari</td>
			<td><input type="checkbox" class="simple" value="1" name="selauto_anamnesis" <? if($AUTO_ANAMNESIS==1) echo'checked="checked"';  else echo''; ?>>
					Auto Anamnesis <br><input type="checkbox" class="simple" value="1" name="selhetero_anamnesis" <? if($HETERO_ANAMNESIS==1) echo'checked="checked"';  else echo''; ?>>
					Hetero Anamnesis dari : <?=$HETERO_ANAMNESIS_DARI?> <br>
				
				  Hubungan :  <?=$HETERO_ANAMNESIS_HUBUNGAN?>
				
		  </td>
		</tr>
	
    <tr>
        <td width="20%">Keluhan Utama</td>
        <td width="80%"><?php
        echo $ANAMNESIS;
        ?>
       </td>
    </tr>
    <tr>
        <td width="20%">Riwayat Penyakit (Sekarang, dahulu dan keluarga )</td>
        <td><?php
        echo $RIWAYAT_PENYAKIT;
        ?></td>
    </tr>
    
   
  
</table>
	<?php include (APPPATH."Views/rajal/prints/inc.print_ttv_fisio.php"); ?>	
<table border="1" cellpadding="2" cellspacing="0" class="font11" width="100%">

    <tr>
        <td width="20%">Jalan</td>
        <td><?php
       
        echo $CARA_MASUK;
        ?></td>
    </tr>
   
    <tr>
        <td width="20%">Oedem</td>
        <td><?php 
        $array_item=['0'=>'Tidak','1'=>'Ya, di']; 
				 echo str_replace(['0','1|'],['Tidak','Ya, di : '],$OEDEM);
        ?></td>
    </tr>
    <tr>
        <td width="20%">Atropi</td>
        <td><?php 
        $array_item=['0'=>'Tidak','1'=>'Ya, di']; 
					 echo str_replace(['0','1|'],['Tidak','Ada, di : '],$ATROPI);
         ?></td>
    </tr>
    <tr>
        <td width="20%">Dekubitus</td>
        <td><?php 
        $array_item=['0'=>'Tidak','1'=>'Ya, di']; 
						 echo str_replace(['0','1|'],['Tidak','Ya, di : '],$DEKUBITUS);
         ?></td>
    </tr>
    <tr>
        <td width="20%">Tonus</td>
        <td><?php
      
        echo $TONUS;
        ?></td>
    </tr>
    <tr>
        <td width="20%">Aphasia</td>
        <td><?php
        echo $APHASIA;
        ?></td>
    </tr>
    <tr>
        <td width="20%">Nervus Cranialis</td>
        <td><?php
       
        echo $NERVUS_CRANIALIS;
        ?></td>
    </tr>
	<tr>
        <td width="20%">Auskultasi</td>
        <td><?php
       
        echo $AUSKULTASI;
        ?></td>
    </tr>
  </table>

<table border="1" cellpadding="2" cellspacing="0" class="font11" width="100%">
  <tr>
        
		<td   width="50%"><strong>Pemeriksaan Penunjang</strong></td>
    </tr>
    <tr>
       
		  <td>  <?=$this->simrs->button_hasil_lab($idxpasien,$idxdaftar,'1')?> &nbsp;
			<?=$this->simrs->button_hasilpa($idxpasien,$idxdaftar,'1')?> &nbsp;
			<?=$this->simrs->button_hasil_rad($idxpasien,$idxdaftar,'1')?> &nbsp;
			<?=$this->simrs->button_hasil_ecg($idxpasien,$idxdaftar,'1')?>	 &nbsp; 
				<?=$this->simrs->button_hasil_penunjang_lain($idxpasien,$idxdaftar,'1')?> <br>
			 <?php
        echo $PEMERIKSAAN_PENUNJANG;
        ?></td>
    </tr>
	  <tr>
        
			<td   width="50%"><strong>Pemeriksaan Khusus</strong></td>
    </tr>
    <tr>
       
			 <td><?php
        echo $PEMERIKSAAN_KHUSUS;
        ?></td>
    </tr>
    </table>
<table border="1" cellpadding="2" cellspacing="0" class="font11" width="100%">
  <tr>
        
		<td colspan="2"   width="50%"><strong>Diagnosa Fisioterapi</strong></td>
  </tr>
    <tr>
       
		  <td width="10%"><strong>Impartement</strong></td>
			 <td><?php
        echo $IMPARTEMENT;
        ?></td>
    </tr>
	   <tr>
       
			 <td width="10%"><strong>Functional Limitation</strong></td>
			 <td><?php
        echo $FUNCTIONAL_LIMITATION;
        ?></td>
    </tr>
</table>

<table border="1" cellpadding="2" cellspacing="0" class="font11" width="100%">
  <tr>
        
		<td ><strong>Rencana Intervensi Fisioterapi</strong></td>
  </tr>
    <tr>
       
			 <td><?php
        echo $RENCANA_INTERVENSI;
        ?></td>
    </tr>
	  <tr>
        
			<td ><strong>Intervensi Fisioterapi</strong></td>
    </tr>
    <tr>
       
			 <td><?php
        echo $INTERVENSI;
        ?></td>
    </tr>
	<td>Tanggal Kontrol : 
			<?php 
				echo @$TGL_KONTROL;
				
			?>	
			</td>
</table>

<table width="100%" border="0" cellpadding="2" cellspacing="0" class="font11">
    <tr>
        <td align="center">
        ID PASIEN <br><img alt="<?=$idxpasien?>" src="<?=base_url()?>cetak/cetak_barcode?codetype=Code39&size=50&text=<?=$idxpasien?>" width="150"/>
        </td>
        <td width="30%" align="center" valign="top">
         Kepanjen, <?=date('d-m-Y')?><br>
         Fisioterapis ,<br>
         <?php
            if ($created_by!='') :
				    echo '<p>'.$this->simrs->dsp_ttd_large($created_by).'</p>';			 
            echo '('.$this->simrs->get_nama_karyawan($created_by).')';
            endif; 
			?>
        </td>
    </tr>
</table>

<br>
<div class="font9"><em>dicetak ke-<?php echo $this->mranap->asperawat_print_counter($idxpasien,$idxdaftar,$koderm); ?> oleh:<?=session()->get('nama')?> tgl. <?=datenow()?> </em></div>
	 </td>
	</tr>
</tbody>


</table>

</body>
</html>	