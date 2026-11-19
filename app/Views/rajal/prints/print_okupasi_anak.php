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
$koderm = 'RM-130b';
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
     $RIWAYAT_PENYAKIT1 = (!empty($rdata['RIWAYAT_PENYAKIT1']) OR @$rdata['RIWAYAT_PENYAKIT1']!='')?$rdata['RIWAYAT_PENYAKIT1']:'';
     $PERKEMBANGAN_MILESTONE = (!empty($rdata['PERKEMBANGAN_MILESTONE']) OR @$rdata['PERKEMBANGAN_MILESTONE']!='')?$rdata['PERKEMBANGAN_MILESTONE']:'';
     
     $_arrvar_perawat = ['PERILAKU_1','PERILAKU_2','PERILAKU_3','PERILAKU_4','PERILAKU_5','PERILAKU_6','PERILAKU_7','PERILAKU_KET1','PERILAKU_KET2','PERILAKU_KET3','PERILAKU_KET4','PERILAKU_KET5','PERILAKU_KET6','PERILAKU_KET7'];
     foreach ( $_arrvar_perawat as $val) :  
     ${$val} = (!empty($rdata[''.$val.'']) OR @$rdata[''.$val.'']!='')?@$rdata[''.$val.'']:'';
     endforeach;
     $_arrvar_perawat = ['SENSOMOTOR_1','SENSOMOTOR_2','SENSOMOTOR_3','SENSOMOTOR_4','SENSOMOTOR_5','SENSOMOTOR_6','SENSOMOTOR_7','SENSOMOTOR_8','SENSOMOTOR_9','SENSOMOTOR_10','SENSOMOTOR_11',
     'SENSOMOTOR_12','SENSOMOTOR_13','SENSOMOTOR_14','SENSOMOTOR_15','SENSOMOTOR_16','SENSOMOTOR_17','SENSOMOTOR_KET1','SENSOMOTOR_KET2','SENSOMOTOR_KET3','SENSOMOTOR_KET4','SENSOMOTOR_KET5',
     'SENSOMOTOR_KET6','SENSOMOTOR_KET7','SENSOMOTOR_KET8','SENSOMOTOR_KET9','SENSOMOTOR_KET10','SENSOMOTOR_KET11','SENSOMOTOR_KET12','SENSOMOTOR_KET13','SENSOMOTOR_KET14','SENSOMOTOR_KET15',
     'SENSOMOTOR_KET16','SENSOMOTOR_KET17'];
     foreach ( $_arrvar_perawat as $val) :  
     ${$val} = (!empty($rdata[''.$val.'']) OR @$rdata[''.$val.'']!='')?@$rdata[''.$val.'']:'';
     endforeach;
     $_arrvar_perawat = ['KOGNITIF_1','KOGNITIF_2','KOGNITIF_3','KOGNITIF_4','KOGNITIF_5','KOGNITIF_KET1','KOGNITIF_KET2','KOGNITIF_KET3','KOGNITIF_KET4','KOGNITIF_KET5'];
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
           <span class="font14" align="center"><strong><u>ASESMEN OKUPASI TERAPI ANAK<u></strong></span> 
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
        <td width="20%">Riwayat Penyakit Sekarang (postnatal)</td>
        <td><?php
        echo $RIWAYAT_PENYAKIT;
        ?></td>
    </tr>
    <tr>
        <td width="20%">Riwayat Penyakit Dahulu (prenatal)</td>
        <td><?php
        echo $RIWAYAT_PENYAKIT1;
        ?></td>
    </tr>
    <tr>
        <td width="20%">Perkembangan Milestone</td>
        <td><?php
        echo $PERKEMBANGAN_MILESTONE;
        ?></td>
    </tr>
   
</table>
<?php include (APPPATH."Views/rajal/prints/inc.print_ttv_fisio.php"); ?>
Pemeriksaan Spesifik
<table width="100%" border="1" cellpadding="2" cellspacing="0" class="font11">
  <tbody>
    <tr>
      <td width="5%" align="center" valign="top">No.</td>
      <td colspan="2" align="center" valign="top">Program</td>
      <td width="15%" align="center" valign="top">Nilai ( + / - )</td>
      <td width="30%" align="center" valign="top">Keterangan</td>
    </tr>
    <tr>
      <td width="5%" rowspan="8" align="center" valign="middle">A</td>
      <td colspan="4"><strong>Perilaku</strong></td>
    </tr>
    <tr>
      <td width="30%" rowspan="2">Kontak Mata</td>
      <td width="20%">1&quot;</td>
      <td align="center" valign="top" class="font14"><?php 
            echo $PERILAKU_1; 
        ?></td>
      <td><?=$PERILAKU_KET1?></td>
    </tr>
    <tr>
      <td>-5&quot;</td>
      <td align="center" valign="top" class="font14"><?php 
            echo $PERILAKU_2; 
        ?></td>
      <td><?=$PERILAKU_KET2?></td>
    </tr>
    <tr>
      <td rowspan="2">Kepatuhan</td>
      <td> Kooperatif</td>
      <td align="center" valign="top" class="font14"><?php 
            echo $PERILAKU_3; 
        ?></td>
      <td><?=$PERILAKU_KET3?></td>
    </tr>
    <tr>
      <td>Non Kooperatif</td>
      <td align="center" valign="top" class="font14"><?php 
            echo $PERILAKU_4; 
        ?></td>
      <td><?=$PERILAKU_KET4?></td>
    </tr>
    <tr>
      <td rowspan="2">Interaksi Sosial</td>
      <td>Diadino (one on one)</td>
      <td align="center" valign="top" class="font14"><?php 
            echo $PERILAKU_5; 
        ?></td>
      <td><?=$PERILAKU_KET5?></td>
    </tr>
    <tr>
      <td>Group</td>
      <td align="center" valign="top" class="font14"><?php 
          
            echo $PERILAKU_6; 
        ?></td>
      <td><?=$PERILAKU_KET6?></td>
    </tr>
    <tr>
      <td colspan="2">Stereotipe</td>
      <td align="center" valign="top" class="font14"><?php 
          
            echo $PERILAKU_7; 
        ?></td>
      <td><?=$PERILAKU_KET7?></td>
    </tr>
    <tr>
      <td rowspan="18" align="center" valign="middle">B</td>
      <td colspan="4"><strong>Kemampuan Sensomotor</strong></td>
    </tr>
    <tr>
      <td rowspan="2">ROM</td>
      <td>Normal</td>
      <td align="center" valign="top" class="font14"><?php 
          
            echo $SENSOMOTOR_1;
        ?></td>
      <td><?=$SENSOMOTOR_KET1?></td>
    </tr>
    <tr>
      <td>Ada Masalah</td>
      <td align="center" valign="top" class="font14"><?php 
          
          echo $SENSOMOTOR_2;
        ?></td>
      <td><?=$SENSOMOTOR_KET2?></td>
    </tr>
    <tr>
      <td rowspan="2">Integrasi Reflex</td>
      <td>Lengkap</td>
      <td align="center" valign="top" class="font14"><?php 
          
          echo $SENSOMOTOR_3;
        ?></td>
      <td><?=$SENSOMOTOR_KET3?></td>
    </tr>
    <tr>
      <td>Belum Lengkap</td>
      <td align="center" valign="top" class="font14"><?php 
          
          echo $SENSOMOTOR_4;
        ?></td>
      <td><?=$SENSOMOTOR_KET4?></td>
    </tr>
    <tr>
      <td rowspan="2">Kekuatan Otot</td>
      <td>Adekuat</td>
      <td align="center" valign="top" class="font14"><?php 
          
          echo $SENSOMOTOR_5;
        ?></td>
      <td><?=$SENSOMOTOR_KET5?></td>
    </tr>
    <tr>
      <td>Tidak Adekuat</td>
      <td align="center" valign="top" class="font14"><?php 
          
          echo $SENSOMOTOR_6;
        ?></td>
      <td><?=$SENSOMOTOR_KET6?></td>
    </tr>
    <tr>
      <td rowspan="6">Koordinasi motorik halus</td>
      <td>Koordinasi mata</td>
      <td align="center" valign="top" class="font14"><?php 
          
          echo $SENSOMOTOR_7;
        ?></td>
      <td><?=$SENSOMOTOR_KET7?></td>
    </tr>
    <tr>
      <td>Koordinasi tangan</td>
      <td align="center" valign="top" class="font14"><?php 
          
          echo $SENSOMOTOR_8;
        ?></td>
      <td><?=$SENSOMOTOR_KET8?></td>
    </tr>
    <tr>
      <td>Menyilang midline tubuh</td>
      <td align="center" valign="top" class="font14"><?php 
          
          echo $SENSOMOTOR_9;
        ?></td>
      <td><?=$SENSOMOTOR_KET9?></td>
    </tr>
    <tr>
      <td>Meraih</td>
      <td align="center" valign="top" class="font14"><?php 
          
          echo $SENSOMOTOR_10;
        ?></td>
      <td><?=$SENSOMOTOR_KET10?></td>
    </tr>
    <tr>
      <td>Menggenggam</td>
      <td align="center" valign="top" class="font14"><?php 
          
          echo $SENSOMOTOR_11;
        ?></td>
      <td><?=$SENSOMOTOR_KET11?></td>
    </tr>
    <tr>
      <td>Menacapit melepas</td>
      <td align="center" valign="top" class="font14"><?php 
          
          echo $SENSOMOTOR_12;
        ?></td>
      <td><?=$SENSOMOTOR_KET12?></td>
    </tr>
    <tr>
      <td rowspan="4">Koordinasi motorik kasar</td>
      <td>Lompat</td>
      <td align="center" valign="top" class="font14"><?php 
          
          echo $SENSOMOTOR_13;
        ?></td>
      <td><?=$SENSOMOTOR_KET13?></td>
    </tr>
    <tr>
      <td>Jalan</td>
      <td align="center" valign="top" class="font14"><?php 
          
          echo $SENSOMOTOR_14;
        ?></td>
      <td><?=$SENSOMOTOR_KET14?></td>
    </tr>
    <tr>
      <td>Merangkak</td>
      <td align="center" valign="top" class="font14"><?php 
          
          echo $SENSOMOTOR_15;
        ?></td>
      <td><?=$SENSOMOTOR_KET15?></td>
    </tr>
    <tr>
      <td>Berputar</td>
      <td align="center" valign="top" class="font14"><?php 
          
          echo $SENSOMOTOR_16;
        ?></td>
      <td><?=$SENSOMOTOR_KET16?></td>
    </tr>
    <tr>
      <td colspan="2">Keseimbangan</td>
      <td align="center" valign="top" class="font14"><?php 
          
          echo $SENSOMOTOR_17;
        ?></td>
      <td><?=$SENSOMOTOR_KET17?></td>
    </tr>
    <tr>
      <td rowspan="6" align="center" valign="middle">C</td>
      <td colspan="4"><strong>Kemampuan Kognitif</strong></td>
    </tr>
    <tr>
      <td rowspan="3">Orientasi</td>
      <td>Orang</td>
      <td align="center" valign="top" class="font14"><?php 
          
            echo $KOGNITIF_1;
        ?></td>
      <td><?=$KOGNITIF_KET1?></td>
    </tr>
    <tr>
      <td>Tempat</td>
      <td align="center" valign="top" class="font14"><?php 
          
            echo $KOGNITIF_2;
        ?></td>
      <td><?=$KOGNITIF_KET2?></td>
    </tr>
    <tr>
      <td>Waktu</td>
      <td align="center" valign="top" class="font14"><?php 
          
          echo $KOGNITIF_3;
      ?></td>
    <td><?=$KOGNITIF_KET3?></td>
    </tr>
    <tr>
      <td rowspan="2">Pemahaman</td>
      <td>Konsentrasi</td>
      <td align="center" valign="top"><?php 
          
            echo $KOGNITIF_4;
        ?></td>
      <td><?=$KOGNITIF_KET4?></td>
    </tr>
    <tr>
      <td>Atensi</td>
      <td align="center" valign="top"><?php 
          
          echo $KOGNITIF_5;
      ?></td>
    <td><?=$KOGNITIF_KET5?></td>
    </tr>
  </tbody>
</table>

<table width="100%" border="1" cellpadding="2" cellspacing="0" class="font11">
  <tbody>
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