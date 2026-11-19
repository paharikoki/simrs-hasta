<?php
use App\Models\Mapp;
use App\Models\Mrajal;
use App\Libraries\Lsimrs;
use App\Libraries\Lapp;
$this->request = \Config\Services::request();
$this->mapp = new Mapp();
$this->mrajal = new Mrajal();
$this->simrs = new Lsimrs();
$this->lapp = new Lapp();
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
$koderm = 'RM-130c';
if (strlen($this->request->getGet('idx'))>'9' OR ctype_digit($this->request->getGet('idx'))==FALSE) {
    return redirect()->to(base_url('rawatjalan'));
     exit();
 } 
 else if (ctype_digit($this->request->getGet('idp'))==FALSE) {
        return redirect()->to(base_url('rawatjalan'));
         exit();
 } else {
 
     $idx=trim($this->request->getGet('idx'));
     $idp=trim($this->request->getGet('idp'));
     $qpx = $this->mrajal->get_pasien_bykunjungan($idx,$idp);
     if ($qpx->getNumRows() > 0 ) {
         $rpx = $qpx->getResultArray();
         $namapx = $rpx[0]['NAMA'];
       $idxdaftar = $rpx[0]['IDXDAFTAR'];
       $idxpasien =  $rpx[0]['IDXPASIEN'];
       $nomr= $rpx[0]['NOMR'];
       $umur_th = $rpx[0]['UMUR'];
$umur_th_only = trim(substr($umur_th, 0, 3));
       $kdpoly = $rpx[0]['KDPOLY'];
       $namaklinik = $nama_kamar =  $rpx[0]['namaklinik'];
       $carabayar =  $rpx[0]['carabayar'];
       $kunjungan = ($rpx[0]['PASIENBARU']=='1')?'Baru':'Lama';
       $kelompok_pasien =  $rpx[0]['namakelompok'];
       $cara_masuk = $rpx[0]['KDRUJUK'];
       $transportasi = $rpx[0]['TRANSPORTASI_DATANG'];
       $transportasi_lain = $rpx[0]['TRANSPORTASI_DATANG_LAIN'];
       $tgl_mrs = $rpx[0]['JAMREG'];
     } else {
        return redirect()->to()->to(base_url('rawatjalan'), 'refresh');
         exit();
     }
 } 
 if ($this->request->getGet('print') && $this->request->getGet('print')=='ok') {
  
  $this->db->query("update t_okupasi_terapi set PRINT_COUNTER=PRINT_COUNTER+1,PRINT_BY='".session()->get('idp')."',PRINT_DATE='".datenow()."' where IDXDAFTAR='".trim($this->request->getGet('idx'))."' and STATUSID='1'"); 
 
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
$sql1 = $this->mrajal->qokupasi_terapi($idxdaftar,$idxpasien);
     foreach ($sql1->getResultArray() as $rdata);
     $total_rows = $sql1->getNumRows();
     $ID	= (!empty($rdata['ID']) OR @$rdata['ID']!='') ? $rdata['ID'] : '';
     $IDRUANG = (!empty($rdata['IDRUANG']) OR @$rdata['IDRUANG']!='')?$rdata['IDRUANG']:$idkamar;
     $KASUS_BL = (!empty($rdata['KASUS_BL']) OR @$rdata['KASUS_BL']!='')?$rdata['KASUS_BL']:'';
     $DIAGNOSA = (!empty($rdata['DIAGNOSA']) OR @$rdata['DIAGNOSA']!='')?$rdata['DIAGNOSA']:'';
     $DOKTER_PENGIRIM = (!empty($rdata['DOKTER_PENGIRIM']) OR @$rdata['DOKTER_PENGIRIM']!='')?$rdata['DOKTER_PENGIRIM']:'';
     $KELUHAN_UTAMA = (!empty($rdata['KELUHAN_UTAMA']) OR @$rdata['KELUHAN_UTAMA']!='')?$rdata['KELUHAN_UTAMA']:'';
     $RIWAYAT_PENYAKIT = (!empty($rdata['RIWAYAT_PENYAKIT']) OR @$rdata['RIWAYAT_PENYAKIT']!='')?$rdata['RIWAYAT_PENYAKIT']:'';
     $PEMERIKSAAN_SPESIFIK = (!empty($rdata['PEMERIKSAAN_SPESIFIK']) OR @$rdata['PEMERIKSAAN_SPESIFIK']!='')?$rdata['PEMERIKSAAN_SPESIFIK']:'';
     
     $_arrvar_perawat = ['OTOT_1','OTOT_2','OTOT_3','OTOT_4','OTOT_5','FUNGSIONAL_1','FUNGSIONAL_2','FUNGSIONAL_3','MOBILITAS_1','MOBILITAS_2','MOBILITAS_3','MOBILITAS_4'];
     foreach ( $_arrvar_perawat as $val) :  
     ${$val} = (!empty($rdata[''.$val.'']) OR @$rdata[''.$val.'']!='')?@$rdata[''.$val.'']:'';
     endforeach;
     
     
     $_arrvar_perawat = ['OPA_1','OPA_2','OPA_3'];
     foreach ( $_arrvar_perawat as $val) :  
     ${$val} = (!empty($rdata[''.$val.'']) OR @$rdata[''.$val.'']!='')?@$rdata[''.$val.'']:'';
     endforeach;
     
     $_arrvar_perawat = ['TEKANAN_DARAH',
     'TEKANAN_DARAH_DIASTOLE',
     'NADI_NOTE',											
     'NADI',
     'SUHU'];
     foreach ( $_arrvar_perawat as $val) :  
             ${$val} = (!empty($rdata[''.$val.'']) OR @$rdata[''.$val.'']!='')?@$rdata[''.$val.'']:'';
     endforeach;		
     
     $DIAGNOSA_TERAPI = (!empty($rdata['DIAGNOSA_TERAPI']) OR @$rdata['DIAGNOSA_TERAPI']!='')?$rdata['DIAGNOSA_TERAPI']:'';
     $RENCANA_INTERVENSI = (!empty($rdata['RENCANA_INTERVENSI']) OR @$rdata['RENCANA_INTERVENSI']!='')?$rdata['RENCANA_INTERVENSI']:'';
     $INTERVENSI = (!empty($rdata['INTERVENSI']) OR @$rdata['INTERVENSI']!='')?$rdata['INTERVENSI']:'';
     $tanggal_diag =!empty($rdata['TGL_ASESMEN']) ? date('Y-m-d',strtotime($rdata['TGL_ASESMEN'] )): date('Y-m-d');
    $jam_mulai =  !empty($rdata['JAM_MULAI']) ? date('H:i:s',strtotime($rdata['JAM_MULAI'])) : '';
    $jam_selesai=  !empty($rdata['JAM_SELESAI']) ? date('H:i:s',strtotime($rdata['JAM_SELESAI'])) : '';
    $CREATED_BY = (!empty($rdata['CREATED_BY']) OR  @$rdata['CREATED_BY']!='') ? $rdata['CREATED_BY'] : '';

        
           include APPPATH.'Views/inc.header_label.php'; ?>

 <table width="100%" border="0" cellpadding="2" cellspacing="0" class="font11">
 <tr> 
    <td align="right">
       <?=$koderm?> &nbsp; &nbsp;
    </td>
 </tr>
  <tr>
    <td align="center">
           <span class="font14" align="center"><strong><u>ASESMEN OKUPASI TERAPI DEWASA<u></strong></span> 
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
    
				<table width="100%" border="0">
  <tbody>
    <tr>
      <td width="10%">Klinik / Ruang</td>
      <td width="40%">: <?=$nama_kamar?></td>
			<td width="10%">Tgl MRS</td>
      <td>: <?=dateformatindo($tgl_mrs,92)?></td>
    </tr>
  </tbody>
</table>
<table  border="1" cellpadding="2" cellspacing="0" class="font11" width="100%">
		<tr>
			<td width="20%"><strong>DIISI OLEH FISIOTERAPIS</strong></td>
			<td>Tanggal : <?=$tanggal_diag?>
			Jam : <?=$jam_mulai?> s/d  <?=$jam_selesai?>
			Pemeriksa : 
                  <?php
								 $qd = $this->mrajal->perawat_okupasi_terapi($idxdaftar,$idxpasien);
								 $cekrow = $qd->getNumRows();
								 foreach ($qd->getResultArray() as $rd);
								 if ($cekrow > 0 ) {
								     if (trim($rd['CREATED_BY'])=='0' && (session()->get('idprofesi')=='6' || session()->get('idprofesi')=='13')) {
									    echo session()->get('nama');
									 } else if (trim($rd['CREATED_BY'])!='0') {
                                        echo $this->simrs->get_nama_karyawan($rd['CREATED_BY']);
									 } 
									 
								  } else if ($cekrow==0 ) {
								    if (session()->get('idprofesi')=='6' || session()->get('idprofesi')=='13') { 
								    echo session()->get('nama');
									  } else {
									   echo 'Belum Ada Perawat Yang Menangani';
									  }
								  }
								 ?>
            
			</td>
		</tr>	 
</table>	 
<table width="100%" border="1" cellpadding="2" cellspacing="0" class="font11">

    <tr>
        <td colspan="2" class="bg-teal">Anamnesis</td>
    </tr>
    <tr>
			<td>Diagnosa Medis</td>
			<td><div class="row">
			   <div class="col-xs-4 col-sm-4 col-md-4 col-lg-4">
					 <?=$DIAGNOSA?>
				</div>
				<div class="col-xs-3 col-sm-3 col-md-3 col-lg-3 text-right">	
					Dokter pengirim 
				</div>
        <div class="col-xs-5 col-sm-5 col-md-5 col-lg-5">	
					<?=$this->simrs->get_nama_karyawan($DOKTER_PENGIRIM)?>
				</div>
				</div>
		  </td>
		</tr>
		
    <tr>
        <td width="20%">Keluhan Utama</td>
        <td width="80%"><?php
        echo $KELUHAN_UTAMA;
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
<table width="100%" border="1" cellpadding="2" cellspacing="0" class="font11">
  <tbody>
    <tr>
      <td width="15%">Oedema</td>
      <td width="35%"><?=yesno($OTOT_1)?></td>
      <td width="15%">Atropi</td>
      <td width="35%"><?=yesno($OTOT_2)?></td>
    </tr>
    <tr>
      <td>Pola Jalan</td>
      <td><?=yesno($OTOT_3)?></td>
      <td>Deformitas</td>
      <td><?=yesno($OTOT_4)?></td>
    </tr>
    <tr>
      <td>Tonus</td>
      <td><?=yesno($OTOT_5)?></td>
      <td>&nbsp;</td>
      <td>&nbsp;</td>
    </tr>
  </tbody>
</table>
<table width="100%" border="1" cellpadding="2" cellspacing="0" class="font11">
  <tbody>
    <tr class="bg-teal">
      <td colspan="4">Kemampuan Fungsional</td>
    </tr>
    <tr>
      <td width="15%">Kontrol Spincter</td>
      <td width="35%"><?=yesno($FUNGSIONAL_1)?></td>
      <td width="15%">Manajemen BAK</td>
      <td width="35%"><?=yesno($FUNGSIONAL_2)?></td>
    </tr>
    <tr>
      <td>Manajemen BAB</td>
      <td><?=yesno($FUNGSIONAL_3)?></td>
      <td>&nbsp;</td>
      <td>&nbsp;</td>
    </tr>
  </tbody>
</table>
<table width="100%" border="1" cellpadding="2" cellspacing="0" class="font11">
  <tbody>
    <tr class="bg-teal">
      <td colspan="4">Mobilitas</td>
    </tr>
    <tr>
      <td width="15%">Tempat tidur, kursi roda</td>
      <td width="35%"><?=yesno($MOBILITAS_1)?></td>
      <td width="15%">Locomotion</td>
      <td width="35%"><?=yesno($MOBILITAS_2)?></td>
    </tr>
    <tr>
      <td>Berjalan / kursi roda</td>
      <td><?=yesno($MOBILITAS_3)?></td>
      <td>Tangga</td>
      <td><?=yesno($MOBILITAS_4)?></td>
    </tr>
  </tbody>
</table>
<table width="100%" border="1" cellpadding="2" cellspacing="0" class="font11">
  <tbody>
    <tr>
      <td width="20%">Pemeriksaan Spesifik</td>
      <td width="80%"><?php  
      echo $PEMERIKSAAN_SPESIFIK; ?></td>
    </tr>
    <tr class="bg-teal">
      <td colspan="2">Occupation Performance Area</td>
    </tr>
    <tr>
      <td>ADL</td>
      <td> <?=$OPA_1?></td>
    </tr>
    <tr>
      <td>Productivity</td>
      <td><?=$OPA_2?></td>
    </tr>
    <tr>
      <td>Leisure</td>
      <td><?=$OPA_3?></td>
    </tr>
  </tbody>
</table>
<table width="100%" border="1" cellpadding="2" cellspacing="0" class="font11">
  <tr>
      <td width="20%">Diagnosa Okupasi Terapi</td>
      <td width="80%"><?php
      echo $DIAGNOSA_TERAPI;
      ?>
      </td>
  </tr>
  <tr>
      <td width="20%">Rencana Intervensi Okupasi Terapi</td>
      <td><?php
      echo $RENCANA_INTERVENSI;
      ?></td>
  </tr>
  <tr>
      <td width="20%">Intervensi</td>
      <td><?php
      echo $INTERVENSI;
      ?></td>
  </tr>
   
</table>
<table width="100%" border="0" cellpadding="2" cellspacing="0" class="font11">
    <tr>
        <td align="center">
        ID PASIEN <br><img alt="<?=$idxpasien?>" src="<?=base_url()?>cetak/cetak_barcode?codetype=Code39&size=50&text=<?=$idxpasien?>" width="150"/>
        </td>
        <td width="30%" align="center" valign="top">
         Kepanjen, <?=date('d-m-Y')?><br>
         Fisioterapis,<br>
         <?php
            if ($CREATED_BY!='') :
				    echo '<p>'.$this->simrs->dsp_ttd_large($CREATED_BY).'</p>';			 
            echo '('.$this->simrs->get_nama_karyawan($CREATED_BY).')';
            endif; 
			?>
        </td>
    </tr>
</table>

<br>
 <div class="font9"><em>dicetak oleh:<?=session()->get('nama')?> tgl. <?=datenow()?> </em></div>
      </div>
	 </td>
	</tr>
</tbody>


</table>

</body>
</html>	