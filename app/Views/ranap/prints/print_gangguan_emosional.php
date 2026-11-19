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
    $qpx = $this->mranap->get_pasien_bykunjungan_ranap($idx,$idp);
    if ($qpx->getNumRows() > 0 ) {
      $rpx = $qpx->getResultArray();
        $namapx = $rpx[0]['NAMA'];
        $idxdaftar = $rpx[0]['id_mrs'];
        $idxpasien =  $rpx[0]['id_mr'];
        $nomr= $rpx[0]['no_mr'];
        $cara_masuk= $rpx[0]['cara_masuk'];
        $perujuk = $rpx[0]['perujuk'];
        $nama_perujuk = $rpx[0]['nama_perujuk'];
			  $umur_th = $rpx[0]['umur_thn'];
			  $idkamar = $rpx[0]['id_kamar'];
        $namakamar = $rpx[0]['nama_kamar'];
			 	$kelas= $rpx[0]['kelas'];
				$idunit = $rpx[0]['id_unit'];
        $namaunit = $rpx[0]['nama_unit'];
        
    } else {
        return redirect()->to(base_url('rawatinap'));
        exit();
    }
} 
if ($this->request->getGet('print') && $this->request->getGet('print')=='ok') {
 
 $this->db->query("update t_gangguan_emosi set \"PRINT_COUNTER\"=\"PRINT_COUNTER\"+1,\"PRINT_BY\"='".$this->session->userdata('user_id')."',\"PRINT_DATE\"='".datenow()."' where \"IDXDAFTAR\"='".trim($this->request->getGet('idx'))."'"); 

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
    <?php
    $koderm = 'RM-139';				
    echo $koderm.'&nbsp; &nbsp;';
    ?>
    </td>
 </tr>
  <tr>
    <td align="center">
           <span class="font14" align="center"><strong><u>ASESMEN PASIEN DENGAN GANGGUAN EMOSIONAL<u></strong></span> 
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
				
<?php

     
      $diag_qry = $this->db->query("select * from t_gangguan_emosi where \"IDXDAFTAR\"='".$idxdaftar."' and \"IDXPASIEN\"='".$idxpasien."' and \"STATUSID\"='1' limit 1");		
      foreach ($diag_qry->getResultArray() as $rdata);
      $total_rows = $diag_qry->getNumRows();
      $id = (!empty($rdata['ID']) OR @$rdata['ID']!='')?@$rdata['ID']:'';	
      $BUNUHDIRI1_1 = (!empty($rdata['BUNUHDIRI1_1']) OR @$rdata['BUNUHDIRI1_1']!='')?@$rdata['BUNUHDIRI1_1']:'';	
      $BUNUHDIRI1_2 = (!empty($rdata['BUNUHDIRI1_2']) OR @$rdata['BUNUHDIRI1_2']!='')?@$rdata['BUNUHDIRI1_2']:'';
      $BUNUHDIRI1_3 = (!empty($rdata['BUNUHDIRI1_3']) OR @$rdata['BUNUHDIRI1_3']!='')?@$rdata['BUNUHDIRI1_3']:'';
      $BUNUHDIRI1_4 = (!empty($rdata['BUNUHDIRI1_4']) OR @$rdata['BUNUHDIRI1_4']!='')?@$rdata['BUNUHDIRI1_4']:'';
      $BUNUHDIRI1_5 = (!empty($rdata['BUNUHDIRI1_5']) OR @$rdata['BUNUHDIRI1_5']!='')?@$rdata['BUNUHDIRI1_5']:'';
      $BUNUHDIRI1_6 = (!empty($rdata['BUNUHDIRI1_6']) OR @$rdata['BUNUHDIRI1_6']!='')?@$rdata['BUNUHDIRI1_6']:'';
      $BUNUHDIRI1_7 = (!empty($rdata['BUNUHDIRI1_7']) OR @$rdata['BUNUHDIRI1_7']!='')?@$rdata['BUNUHDIRI1_7']:'';
      $BUNUHDIRI2_1 = (!empty($rdata['BUNUHDIRI2_1']) OR @$rdata['BUNUHDIRI2_1']!='')?@$rdata['BUNUHDIRI2_1']:'';
      $BUNUHDIRI2_2 = (!empty($rdata['BUNUHDIRI2_2']) OR @$rdata['BUNUHDIRI2_2']!='')?@$rdata['BUNUHDIRI2_2']:'';
      $BUNUHDIRI2_3 = (!empty($rdata['BUNUHDIRI2_3']) OR @$rdata['BUNUHDIRI2_3']!='')?@$rdata['BUNUHDIRI2_3']:'';
      $BUNUHDIRI2_4 = (!empty($rdata['BUNUHDIRI2_4']) OR @$rdata['BUNUHDIRI2_4']!='')?@$rdata['BUNUHDIRI2_4']:'';
      $BUNUHDIRI2_5 = (!empty($rdata['BUNUHDIRI2_5']) OR @$rdata['BUNUHDIRI2_5']!='')?@$rdata['BUNUHDIRI2_5']:'';
      $BUNUHDIRI2_6 = (!empty($rdata['BUNUHDIRI2_6']) OR @$rdata['BUNUHDIRI2_6']!='')?@$rdata['BUNUHDIRI2_6']:'';
      $BUNUHDIRI2_7 = (!empty($rdata['BUNUHDIRI2_7']) OR @$rdata['BUNUHDIRI2_7']!='')?@$rdata['BUNUHDIRI2_7']:'';
      $BUNUHDIRI1_SKOR = (!empty($rdata['BUNUHDIRI1_SKOR']) OR @$rdata['BUNUHDIRI1_SKOR']!='')?@$rdata['BUNUHDIRI1_SKOR']:'';
      $BUNUHDIRI2_SKOR = (!empty($rdata['BUNUHDIRI2_SKOR']) OR @$rdata['BUNUHDIRI2_SKOR']!='')?@$rdata['BUNUHDIRI2_SKOR']:'';
      $BUNUHDIRI_TOTAL_SKOR = (!empty($rdata['BUNUHDIRI_TOTAL_SKOR']) OR @$rdata['BUNUHDIRI_TOTAL_SKOR']!='')?@$rdata['BUNUHDIRI_TOTAL_SKOR']:'';
      $KEKERASAN1_1 = (!empty($rdata['KEKERASAN1_1']) OR @$rdata['KEKERASAN1_1']!='')?@$rdata['KEKERASAN1_1']:'';
      $KEKERASAN1_2 = (!empty($rdata['KEKERASAN1_2']) OR @$rdata['KEKERASAN1_2']!='')?@$rdata['KEKERASAN1_2']:'';
      $KEKERASAN1_3 = (!empty($rdata['KEKERASAN1_3']) OR @$rdata['KEKERASAN1_3']!='')?@$rdata['KEKERASAN1_3']:'';
      $KEKERASAN1_4 = (!empty($rdata['KEKERASAN1_4']) OR @$rdata['KEKERASAN1_4']!='')?@$rdata['KEKERASAN1_4']:'';
      $KEKERASAN1_5 = (!empty($rdata['KEKERASAN1_5']) OR @$rdata['KEKERASAN1_5']!='')?@$rdata['KEKERASAN1_5']:'';
      $KEKERASAN1_6 = (!empty($rdata['KEKERASAN1_6']) OR @$rdata['KEKERASAN1_6']!='')?@$rdata['KEKERASAN1_6']:'';
      $KEKERASAN1_7 = (!empty($rdata['KEKERASAN1_7']) OR @$rdata['KEKERASAN1_7']!='')?@$rdata['KEKERASAN1_7']:'';
      $KEKERASAN1_8 = (!empty($rdata['KEKERASAN1_8']) OR @$rdata['KEKERASAN1_8']!='')?@$rdata['KEKERASAN1_8']:'';
      $KEKERASAN1_9 = (!empty($rdata['KEKERASAN1_9']) OR @$rdata['KEKERASAN1_9']!='')?@$rdata['KEKERASAN1_9']:'';
      $KEKERASAN2_1 = (!empty($rdata['KEKERASAN2_1']) OR @$rdata['KEKERASAN2_1']!='')?@$rdata['KEKERASAN2_1']:'';
      $KEKERASAN2_2 = (!empty($rdata['KEKERASAN2_2']) OR @$rdata['KEKERASAN2_2']!='')?@$rdata['KEKERASAN2_2']:'';
      $KEKERASAN2_3 = (!empty($rdata['KEKERASAN2_3']) OR @$rdata['KEKERASAN2_3']!='')?@$rdata['KEKERASAN2_3']:'';
      $KEKERASAN2_4 = (!empty($rdata['KEKERASAN2_4']) OR @$rdata['KEKERASAN2_4']!='')?@$rdata['KEKERASAN2_4']:'';
      $KEKERASAN2_5 = (!empty($rdata['KEKERASAN2_5']) OR @$rdata['KEKERASAN2_5']!='')?@$rdata['KEKERASAN2_5']:'';
      $KEKERASAN2_6 = (!empty($rdata['KEKERASAN2_6']) OR @$rdata['KEKERASAN2_6']!='')?@$rdata['KEKERASAN2_6']:'';
      $KEKERASAN2_7 = (!empty($rdata['KEKERASAN2_7']) OR @$rdata['KEKERASAN2_7']!='')?@$rdata['KEKERASAN2_7']:'';
      $KEKERASAN2_8 = (!empty($rdata['KEKERASAN2_8']) OR @$rdata['KEKERASAN2_8']!='')?@$rdata['KEKERASAN2_8']:'';
      $KEKERASAN2_9 = (!empty($rdata['KEKERASAN2_9']) OR @$rdata['KEKERASAN2_9']!='')?@$rdata['KEKERASAN2_9']:'';
      $KEKERASAN1_SKOR = (!empty($rdata['KEKERASAN1_SKOR']) OR @$rdata['KEKERASAN1_SKOR']!='')?@$rdata['KEKERASAN1_SKOR']:'';
      $KEKERASAN2_SKOR = (!empty($rdata['KEKERASAN2_SKOR']) OR @$rdata['KEKERASAN2_SKOR']!='')?@$rdata['KEKERASAN2_SKOR']:'';
      $KEKERASAN_TOTAL_SKOR = (!empty($rdata['KEKERASAN_TOTAL_SKOR']) OR @$rdata['KEKERASAN_TOTAL_SKOR']!='')?@$rdata['KEKERASAN_TOTAL_SKOR']:'';
      $LARI1_1 = (!empty($rdata['LARI1_1']) OR @$rdata['LARI1_1']!='')?@$rdata['LARI1_1']:'';
      $LARI1_2 = (!empty($rdata['LARI1_2']) OR @$rdata['LARI1_2']!='')?@$rdata['LARI1_2']:'';
      $LARI1_3 = (!empty($rdata['LARI1_3']) OR @$rdata['LARI1_3']!='')?@$rdata['LARI1_3']:'';
      $LARI1_4 = (!empty($rdata['LARI1_4']) OR @$rdata['LARI1_4']!='')?@$rdata['LARI1_4']:'';
      $LARI1_5 = (!empty($rdata['LARI1_5']) OR @$rdata['LARI1_5']!='')?@$rdata['LARI1_5']:'';
      $LARI1_6 = (!empty($rdata['LARI1_6']) OR @$rdata['LARI1_6']!='')?@$rdata['LARI1_6']:'';
      $LARI1_7 = (!empty($rdata['LARI1_7']) OR @$rdata['LARI1_7']!='')?@$rdata['LARI1_7']:'';
      $LARI1_8 = (!empty($rdata['LARI1_8']) OR @$rdata['LARI1_8']!='')?@$rdata['LARI1_8']:'';
      $LARI1_9 = (!empty($rdata['LARI1_9']) OR @$rdata['LARI1_9']!='')?@$rdata['LARI1_9']:'';
      $LARI2_1 = (!empty($rdata['LARI2_1']) OR @$rdata['LARI2_1']!='')?@$rdata['LARI2_1']:'';
      $LARI2_2 = (!empty($rdata['LARI2_2']) OR @$rdata['LARI2_2']!='')?@$rdata['LARI2_2']:'';
      $LARI2_3 = (!empty($rdata['LARI2_3']) OR @$rdata['LARI2_3']!='')?@$rdata['LARI2_3']:'';
      $LARI2_4 = (!empty($rdata['LARI2_4']) OR @$rdata['LARI2_4']!='')?@$rdata['LARI2_4']:'';
      $LARI2_5 = (!empty($rdata['LARI2_5']) OR @$rdata['LARI2_5']!='')?@$rdata['LARI2_5']:'';
      $LARI2_6 = (!empty($rdata['LARI2_6']) OR @$rdata['LARI2_6']!='')?@$rdata['LARI2_6']:'';
      $LARI2_7 = (!empty($rdata['LARI2_7']) OR @$rdata['LARI2_7']!='')?@$rdata['LARI2_7']:'';
      $LARI2_8 = (!empty($rdata['LARI2_8']) OR @$rdata['LARI2_8']!='')?@$rdata['LARI2_8']:'';
      $LARI2_9 = (!empty($rdata['LARI2_9']) OR @$rdata['LARI2_9']!='')?@$rdata['LARI2_9']:'';
      $LARI1_SKOR = (!empty($rdata['LARI1_SKOR']) OR @$rdata['LARI1_SKOR']!='')?@$rdata['LARI1_SKOR']:'';
      $LARI2_SKOR = (!empty($rdata['LARI2_SKOR']) OR @$rdata['LARI2_SKOR']!='')?@$rdata['LARI2_SKOR']:'';
      $LARI_TOTAL_SKOR = (!empty($rdata['LARI_TOTAL_SKOR']) OR @$rdata['LARI_TOTAL_SKOR']!='')?@$rdata['LARI_TOTAL_SKOR']:'';
      $CREATED_BY = (!empty($rdata['CREATED_BY']) OR @$rdata['CREATED_BY']!='')?@$rdata['CREATED_BY']:'';
      $DIAGNOSA_KEPERAWATAN = (!empty($rdata['DIAGNOSA_KEPERAWATAN']) OR @$rdata['DIAGNOSA_KEPERAWATAN']!='')?@$rdata['DIAGNOSA_KEPERAWATAN']:'';
      $JAM_MULAI = (!empty($rdata['JAM_MULAI']) OR @$rdata['JAM_MULAI']!='')?@$rdata['JAM_MULAI']:'';
      $JAM_SELESAI = (!empty($rdata['JAM_SELESAI']) OR @$rdata['JAM_SELESAI']!='')?@$rdata['JAM_SELESAI']:'';
      $IDPERAWAT = (!empty($rdata['IDPERAWAT']) OR @$rdata['IDPERAWAT']!='')?@$rdata['IDPERAWAT']: $this->session->userdata('user_id');
   
?>
<table width="100%" border="0" cellpadding="2" cellspacing="0" class="font11">
  <tbody>
    <tr>
      <td width="15%">Ruang / NO TT </td>
      <td width="35%"><?=$namaunit?> / <?=$namakamar?></td>
			 <td width="15%">Tgl MRS</td>
      <td><?=dateformatindo($rpx[0]['tgl_mrs'])?></td>
    </tr>
  </tbody>
</table>
<table width="100%" border="0" cellpadding="2" cellspacing="0" class="font11">
  <tr>
    <td width="15%">Tgl & Jam Asesmen</td>
    <td width="35%"><?=$JAM_MULAI?> s/d <?=$JAM_SELESAI?></td>
    <td width="15%">Pemeriksa</td>
    <td><?=$this->simrs->get_nama_karyawan($IDPERAWAT)?></td>
  </tr>
</table>
<table width="100%" border="1" cellpadding="2" cellspacing="0" class="font11">
  <tbody>
    <tr class="bg-teal">
      <td colspan="6">Asesmen Risiko Bunuh Diri</td>
    </tr>
    <tr class="text-bold">
      <td width="20%" align="center">Riwayat</td>
      <td width="20%" align="center">&nbsp;</td>
      <td width="10%" align="center">Skor</td>
      <td width="20%" align="center">Saat Ini</td>
      <td width="20%" align="center">&nbsp;</td>
      <td width="10%" align="center">Skor</td>
    </tr>
    <tr>
      <td>Tinggal hidup sendiri</td>
      <td>
      <?php $array_item=['Ya'=>'1','Tidak'=>'0']; 
      	echo yesno($BUNUHDIRI1_1);
      
      ?>
      </td>
      <td><span id="skor_bunuhdiri1_1"><?=$BUNUHDIRI1_1?></span</td>
      <td>Mengungkapkan ide bunuh diri</td>
      <td>  <?php 
      	echo yesno($BUNUHDIRI2_1);
       
      ?></td>
		  <td><span id="skor_bunuhdiri2_1"><?=$BUNUHDIRI2_1?></span></td>
    </tr>
    <tr>
      <td>Riwayat upaya bunuh diri</td>
      <td><?=yesno($BUNUHDIRI1_2)?></td>
		<td><span id="skor_bunuhdiri1_2"><?=$BUNUHDIRI1_2?></span></td>
      <td>Memiliki rencana/maksud bunuh diri</td>
      <td><?=yesno($BUNUHDIRI2_2)?></td>
      <td><span id="skor_bunuhdiri2_2"><?=$BUNUHDIRI2_2?></span></td>
    </tr>
    <tr>
      <td>Riwayat keluarga bunuh diri</td>
      <td><?=yesno($BUNUHDIRI1_3)?></td>
      <td><span id="skor_bunuhdiri1_3"><?=$BUNUHDIRI1_3?></span></td>
      <td>Mengungkapkan stress yang berat</td>
      <td><?=yesno($BUNUHDIRI2_3)?></td>
      <td><span id="skor_bunuhdiri2_3"><?=$BUNUHDIRI2_3?></span></td>
    </tr>
    <tr>
      <td>Adanya diagnosa gangguan jiwa</td>
      <td><?=yesno($BUNUHDIRI1_4)?></td>
      <td><span id="skor_bunuhdiri1_4"><?=$BUNUHDIRI1_4?></span></td>
      <td>Keputusasaan</td>
      <td><?=yesno($BUNUHDIRI2_4)?></td>
      <td><span id="skor_bunuhdiri2_4"><?=$BUNUHDIRI2_4?></span></td>
    </tr>
    <tr>
      <td>Penyakit/disabilitas berat</td>
      <td><?=yesno($BUNUHDIRI1_5)?></td>
      <td><span id="skor_bunuhdiri1_5"><?=$BUNUHDIRI1_5?></span></td>
      <td>Peristiwa/kejadian signifikan akhir akfir ini</td>
      <td><?=yesno($BUNUHDIRI2_5)?></td>
      <td><span id="skor_bunuhdiri2_5"><?=$BUNUHDIRI2_5?></span></td>
    </tr>
    <tr>
      <td>Berpisah/duda/cerai</td>
      <td><?=yesno($BUNUHDIRI1_6)?></td>
      <td><span id="skor_bunuhdiri1_6"><?=$BUNUHDIRI1_6?></span></td>
      <td>Berkurangnya/kehilangan untuk kontrol diri</td>
      <td><?=yesno($BUNUHDIRI2_6)?></td>
      <td><span id="skor_bunuhdiri2_6"><?=$BUNUHDIRI2_6?></span></td>
    </tr>
    <tr>
      <td>Kehilangan pekerjaan/pensiun/tidak punya pekerjaan</td>
      <td><?=yesno($BUNUHDIRI1_7)?></td>
      <td><span id="skor_bunuhdiri1_7"><?=$BUNUHDIRI1_7?></span></td>
      <td>Penggunaan NAPZA</td>
      <td><?=yesno($BUNUHDIRI2_7)?></td>
      <td><span id="skor_bunuhdiri2_7"><?=$BUNUHDIRI2_7?></span></td>
    </tr>
    <tr>
      <td colspan="2" align="right">Skor</td>
      <td>
       
        <span id="total_bunuhdiri1" ><?=$BUNUHDIRI1_SKOR?></span></td>
      <td colspan="2" align="right">Skor</td>
     
      <td><span id="total_bunuhdiri2"><?=$BUNUHDIRI2_SKOR?></span></td>
    </tr>
    <tr>
      <td colspan="6">
   
		  Total Skor : <span id="total_all_bunuhdiri"  class="text-bold"><?=$BUNUHDIRI_TOTAL_SKOR?></span>
    
		  &nbsp; &nbsp; Kesimpulan : <span id="kesimpulan_bunuhdiri"  class="text-bold">
       <?php echo $this->lapp->skor_gangguan_emosi($BUNUHDIRI_TOTAL_SKOR); ?>
      </span></td>
    </tr>
  </tbody>
</table>				
<table width="100%" border="1" cellpadding="2" cellspacing="0" class="font11">
  <tbody>
    <tr class="bg-teal">
      <td colspan="6">Asesmen Risiko Mencederai / Perilaku Kekerasan</td>
    </tr>
    <tr class="text-bold">
      <td width="20%" align="center">Riwayat</td>
      <td width="20%" align="center">&nbsp;</td>
      <td width="10%" align="center">Skor</td>
      <td width="20%" align="center">Saat Ini</td>
      <td width="20%" align="center">&nbsp;</td>
      <td width="10%" align="center">Skor</td>
    </tr>
    <tr>
      <td>Insiden kekerasan baru-baru ini</td>
      <td><?=yesno($KEKERASAN1_1)?></td>
      <td><span id="skor_kekerasan1_1"><?=$KEKERASAN1_1?></span></td>
      <td>Mengekspresikan ide untuk melukai orang lain</td>
      <td><?=yesno($KEKERASAN2_1)?></td>
      <td><span id="skor_kekerasan1_1"><?=$KEKERASAN1_1?></span></td>
    </tr>
    <tr>
      <td>Riwayat penggunaan senjata</td>
      <td><?=yesno($KEKERASAN1_2)?></td>
      <td><span id="skor_kekerasan1_2"><?=$KEKERASAN1_2?></span></td>
      <td>Akses untuk melakukan tindakan kekerasan</td>
      <td><?=yesno($KEKERASAN2_2)?></td>
      <td><span id="skor_kekerasan2_2"><?=$KEKERASAN2_2?></span></td>
    </tr>
    <tr>
      <td>Laki-laki</td>
      <td><?=yesno($KEKERASAN1_3)?></td>
      <td><span id="skor_kekerasan1_3"><?=$KEKERASAN1_3?></span></td>
      <td>Ide paranoid atau lainnya</td>
      <td><?=yesno($KEKERASAN2_3)?></td>
      <td><span id="skor_kekerasan2_3"><?=$KEKERASAN2_3?></span></td>
    </tr>
    <tr>
      <td>Usia dibawah 35 tahun</td>
      <td><?=yesno($KEKERASAN1_4)?></td>
      <td><span id="skor_kekerasan1_4"><?=$KEKERASAN1_4?></span></td>
      <td>Perintah halusinasi untuk tindakan kekerasan</td>
      <td><?=yesno($KEKERASAN2_4)?></td>
      <td><span id="skor_kekerasan2_4"><?=$KEKERASAN2_4?></span></td>
    </tr>
    <tr>
      <td>Riwayat kriminal</td>
      <td><?=yesno($KEKERASAN1_5)?></td>
      <td><span id="skor_kekerasan1_5"><?=$KEKERASAN1_5?></span></td>
      <td>Kemarahan, frustasi atau agitasi</td>
      <td><?=yesno($KEKERASAN2_5)?></td>
      <td><span id="skor_kekerasan2_5"><?=$KEKERASAN2_5?></span></td>
    </tr>
    <tr>
      <td>Riwayatmelakukan tindakan berbahaya atau ide kekerasan</td>
      <td><?=yesno($KEKERASAN1_6)?></td>
      <td><span id="skor_kekerasan1_6"><?=$KEKERASAN1_6?></span></td>
      <td>Kesenangan untuk ide/tindakan kekerasan</td>
      <td><?=yesno($KEKERASAN2_6)?></td>
      <td><span id="skor_kekerasan2_6"><?=$KEKERASAN2_6?></span></td>
    </tr>
	<tr>
      <td>Riwayat kekerasan masa kanak - kanak</td>
      <td><?=yesno($KEKERASAN1_7)?></td>
      <td><span id="skor_kekerasan1_7"><?=$KEKERASAN1_7?></span></td>
      <td>Perilaku seksual yang tidak wajar</td>
      <td><?=yesno($KEKERASAN2_7)?></td>
      <td><span id="skor_kekerasan2_7"><?=$KEKERASAN2_7?></span></td>
    </tr>
    <tr>
      <td>Kurangnya peran dalam hidup (pekerjaan, hubungan)</td>
      <td><?=yesno($KEKERASAN1_8)?></td>
      <td><span id="skor_kekerasan1_8"><?=$KEKERASAN1_8?></span></td>
      <td>Berkurangnya/kehilangan untuk kontrol diri</td>
      <td><?=yesno($KEKERASAN2_8)?></td>
      <td><span id="skor_kekerasan2_8"><?=$KEKERASAN2_8?></span></td>
    </tr>
    <tr>
      <td>Riwayat penggunaan NAPZA</td>
      <td><?=yesno($KEKERASAN1_9)?></td>
      <td><span id="skor_kekerasan1_9"><?=$KEKERASAN1_9?></span></td>
      <td>Penggunaan NAPZA</td>
      <td><?=yesno($KEKERASAN2_9)?></td>
      <td><span id="skor_kekerasan2_9"><?=$KEKERASAN2_9?></span></td>
    </tr>
    <tr>
      <td colspan="2" align="right">Skor</td>
      <td>
       
        <span id="total_kekerasan1"><?=$KEKERASAN1_SKOR?></span></td>
      <td colspan="2" align="right">Skor</td>
     
      <td><span id="total_kekerasan2"><?=$KEKERASAN2_SKOR?></span></td>
    </tr>
    <tr>
      <td colspan="6">
    
		  Total Skor : <span id="total_all_kekerasan" class="text-bold"><?=$KEKERASAN_TOTAL_SKOR?></span>
    
		  &nbsp; &nbsp; Kesimpulan : <span id="kesimpulan_kekerasan"  class="text-bold">
       <?php echo $this->lapp->skor_gangguan_emosi($KEKERASAN_TOTAL_SKOR); ?>
      </span></td>
    </tr>
  </tbody>
</table>
<table width="100%" border="1" cellpadding="2" cellspacing="0" class="font11">
  <tbody>
    <tr class="bg-teal">
      <td colspan="6">Asesmen Risiko Melarikan Diri</td>
    </tr>
    <tr>
      <td width="20%" align="center">Riwayat</td>
      <td width="20%" align="center">&nbsp;</td>
      <td width="10%" align="center">Skor</td>
      <td width="20%" align="center">Saat Ini</td>
      <td width="20%" align="center">&nbsp;</td>
      <td width="10%" align="center">Skor</td>
    </tr>
    <tr>
      <td>Riwayat melarikan diri</td>
      <td><?=yesno($LARI1_1)?></td>
      <td><span id="skor_lari1_1"><?=$LARI1_1?></span></td>
      <td>Anti treatment/insigth jelek</td>
      <td><?=yesno($LARI2_1)?></td>
      <td><span id="skor_lari2_1"><?=$LARI2_1?></span></td>
    </tr>
    <tr>
      <td>Riwayat penolakan pengobatan/ketidakpatuhan</td>
      <td><?=yesno($LARI1_2)?></td>
      <td><span id="skor_lari1_2"><?=$LARI1_2?></span></td>
      <td>Penggunaan NAPZA</td>
      <td><?=yesno($LARI2_2)?></td>
      <td><span id="skor_lari2_2"><?=$LARI2_2?></span></td>
    </tr>
    <tr>
      <td>Usia ≤ 35 tahun</td>
      <td><?=yesno($LARI1_3)?></td>
      <td><span id="skor_lari1_3"><?=$LARI1_3?></span></td>
      <td>Kebosanan</td>
      <td><?=yesno($LARI2_3)?></td>
      <td><span id="skor_lari2_3"><?=$LARI2_3?></span></td>
    </tr>
    <tr>
      <td>Laki -laki</td>
      <td><?=yesno($LARI1_4)?></td>
      <td><span id="skor_lari1_4"><?=$LARI1_4?></span></td>
      <td>Perintah halusnasi untuk melarikan diri</td>
      <td><?=yesno($LARI2_4)?></td>
      <td><span id="skor_lari2_4"><?=$LARI2_4?></span></td>
    </tr>
    <tr>
      <td>Diagnosis shizophrenia</td>
      <td><?=yesno($LARI1_5)?></td>
      <td><span id="skor_lari1_5"><?=$LARI1_5?></span></td>
      <td>Berkurangnya/kehilangan kontrol diri (dementia)</td>
      <td><?=yesno($LARI2_5)?></td>
      <td><span id="skor_lari2_5"><?=$LARI2_5?></span></td>
    </tr>
    <tr>
      <td>Belum nikah</td>
      <td><?=yesno($LARI1_6)?></td>
      <td><span id="skor_lari1_6"><?=$LARI1_6?></span></td>
      <td>Perilaku seksual yang tidak wajar</td>
      <td><?=yesno($LARI2_6)?></td>
      <td><span id="skor_lari2_6"><?=$LARI2_6?></span></td>
    </tr>
	  <tr>
      <td>Riwayat penggunaan NAPZA</td>
      <td><?=yesno($LARI1_7)?></td>
      <td><span id="skor_lari1_7"><?=$LARI1_7?></span></td>
      <td>Kemarahan/frustasi</td>
      <td><?=yesno($LARI2_7)?></td>
      <td><span id="skor_lari2_7"><?=$LARI2_7?></span></td>
    </tr>
    <tr>
      <td>Diagnosis gangguan kepribadian</td>
      <td><?=yesno($LARI1_8)?></td>
      <td><span id="skor_lari1_8"><?=$LARI1_8?></span></td>
      <td>Ketakutan perawatan</td>
      <td><?=yesno($LARI2_8)?></td>
      <td><span id="skor_lari2_8"><?=$LARI2_8?></span></td>
    </tr>  
    <tr>
      <td>Riwayat kriminal</td>
      <td><?=yesno($LARI1_9)?></td>
      <td><span id="skor_lari1_9"><?=$LARI1_9?></span></td>
      <td>Berencana untuk melarikan diri</td>
      <td><?=yesno($LARI2_9)?></td>
      <td><span id="skor_lari2_9"><?=$LARI2_9?></span></td>
    </tr>
    <tr>
      <td colspan="2" align="right">Skor</td>
      <td>
       
        <span id="total_lari1"><?=$LARI1_SKOR?></span></td>
      <td colspan="2" align="right">Skor</td>
     
      <td><span id="total_lari2"><?=$LARI2_SKOR?></span></td>
    </tr>
    <tr>
      <td colspan="6">
   	  Total Skor : <span id="total_all_lari" class="text-bold"><?=$LARI_TOTAL_SKOR?></span>
    
		  &nbsp; &nbsp; Kesimpulan : <span id="kesimpulan_lari"  class="text-bold">
       <?php echo $this->lapp->skor_gangguan_emosi($LARI_TOTAL_SKOR); ?>
      </span></td>
    </tr>
  </tbody>
</table>				
<table width="100%" border="1" cellpadding="2" cellspacing="0" class="font11">
  <tr>
    <td width="20%">Diagnosa Keperawatan</td>
    <td>  <?php
				 if ($DIAGNOSA_KEPERAWATAN!=''):
			  $_arrk = explode("#",@$DIAGNOSA_KEPERAWATAN); 
			
	for ($i=0;$i<count($_arrk);$i++) :
	
				
	$sql	= $this->db->query("select * from askep_diagnosis where \"KODE\"='".@$_arrk[$i]."' and \"STATUSID\"=1 order by \"KODE\" ASC");
	if($sql->getNumRows() > 0){
	
		foreach($sql->getResultArray() as $ds){
		
			echo $ds['NAMA_DIAGNOSIS'].', ';
		}
		
	}else{
		echo 'Tidak ada diagnosis di kategori tersebut';
	}
	endfor;	
	endif;			
			?></td>
  </tr>
</table>    

<br><br>
<table width="100%" border="0" cellpadding="2" cellspacing="0" class="font11">
    <tr>
        <td align="center">
        ID PASIEN <br><img alt="<?=$idxpasien?>" src="<?=base_url()?>cetak/cetak_barcode?codetype=Code39&size=50&text=<?=$idxpasien?>" width="150"/>
        </td>
        <td width="30%" align="center">
         Kepanjen, <?=date('d-m-Y')?><br>
         Perawat Pemeriksa,<br>
         <?php
            if ($CREATED_BY!='') :
				    echo '<p>'.$this->simrs->dsp_ttd_large($CREATED_BY).'</p>';			 
            echo '('.$this->simrs->get_nama_karyawan($CREATED_BY).')';
            endif; 
				?>
       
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