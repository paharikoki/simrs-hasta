<?php

use App\Models\Mrajal;
use App\Libraries\Lsimrs;
use App\Libraries\Lapp;
$this->request = \Config\Services::request();
$this->mrajal = new Mrajal();
$this->simrs = new Lsimrs();
$this->db = db_connect();
?>
<html>
<link rel="stylesheet" type="text/css" href="<?=STATIC_PATH?>css/print.css">
<style>

.page-header, .page-header-space {
 
  height: 140px;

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

@page {
  margin-top:7px;
  margin-left: 5px;
	margin-right: 7px; 
  size: portrait;
}



@page :first {
  margin-top:7px;
  margin-left: 5px;
	margin-right: 7px;
  size: portrait;
}


.page {
  page-break-after: always;
}

.page1 { width: 99.9%;  page-break-after: always; }

 @media print {
   thead {display: table-header-group;} 
   tfoot {display: table-footer-group;}
   
   button {display: none;}
   
   body {margin: 0;}
 
   
} 

</style>
<?php 
 $idt = trim($this->request->getGet('idt'));
 $idp = trim($this->request->getGet('idp'));
$idx = trim($this->request->getGet('idx'));
 $q = $this->mrajal->qskd('t_skd_sehatfisik', $idp,$idt);
  if ($q->getNumRows() > 0) {
      $r = $q->getRowArray();
      $idt = $r['ID'];
      $TANGGAL = date('d-m-Y', strtotime($r['TANGGAL']));
      $KDDOKTER = $r['KDDOKTER'];
      $NOMER = $r['NOMER'];
      $KETERANGAN = $r['KETERANGAN'];
      $GOLDARAH = $r['GOLDARAH'];
      $TB = $r['TB'];
      $BB = $r['BB'];
      $BUTAWARNA = $r['BUTAWARNA'];
 
        $qpx = $this->mrajal->get_pasien_bykunjungan($idx,$idp);
        $rpx = $qpx->getRowArray();
      //if ($qpx->getResult()) {
        
        $namapx = html_decode($rpx['NAMA']);
        $idxdaftar = $rpx['IDXDAFTAR'];
        $idxpasien =  $rpx['IDXPASIEN'];
        $norawat = $rpx['NORAWAT'];
        $nomr= $rpx['NOMR'];
        $umur_th = $rpx['UMUR'];
         $umur_th_only = trim(substr($umur_th, 0, 3));
        $kdpoly = $idkamar  = $rpx['KDPOLY'];
        $namaklinik =  $rpx['namaklinik'];

  }  else {
    return redirect()->to(base_url());
    exit();
  }
if ($this->request->getGet('print') && $this->request->getGet('print')=='ok') {
 
 $this->db->query("update t_skd_sehatfisik set PRINT_COUNTER=PRINT_COUNTER+1,PRINT_BY='".session()->get('idp')."',PRINT_DATE='".datenow()."' where ID='".$idt."' limit 1"); 

?> 
<script type="text/javascript">
var lama = 1000000;
t = null;
function Tutup(){
window.print();
t = setTimeout("self.close()",lama);
}

</script>
<body class="font12"  OnLoad="Tutup()">
<?php
} else {
echo '<body class="font12" >';
}
?>
<div class="page-header">


        
<?php include APPPATH.'Views/headprint_nolabel_view.php'; ?>
 <table width="100%" border="0" cellpadding="2" cellspacing="0" class="font11">
 <tr> 
    <td align="right">
   
    </td>
 </tr>
  <tr>
    <td align="center">
           <span class="font14" align="center"><strong><u>SURAT KETERANGAN SEHAT</u></strong><br>
           RSKBHH / SKS / <?=str_pad($NOMER, 3, "0", STR_PAD_LEFT)?> / <?=number2roman(date('m',strtotime($TANGGAL)))?> / <?=date('Y',strtotime($TANGGAL))?>
          </span> 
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
 <p>Yang bertanda tangan dibawah ini  : <?=$this->simrs->get_nama_karyawan($KDDOKTER)?> </p>
</p>Dokter pada <strong>RUMAH SAKIT KHUSUS BEDAH "HASTA HUSADA"</strong> Kepanjen Kabupaten Malang menerangkan :</p>
<p>telah melakukan pemeriksaan kesehatan pada tanggal <?= $TANGGAL ?> atas diri : </p>
            <table width="100%" border="0" cellpadding="2" cellspacing="2" class="font11">
                <tr>
                  <td width="120" class="bold">Nama</td><td width="10">:</td>
                  <td><?=strtoupper($namapx)?></td>
                </tr>
                <tr>
                  <td class="bold">Umur</td><td>:</td>
                  <td> <?=$umur_th_only?> TAHUN</td>
                </tr>
                <tr>
                  <td class="bold">Jenis Kelamin</td><td>:</td>
                  <td><?=strtoupper(get_jenis_kelamin($rpx['JENISKELAMIN']))?></td>
                </tr>
                <tr>
                  <td class="bold">Alamat</td><td>:</td>
                  <td><?=strtoupper($rpx['ALAMAT'])?> <?=strtoupper($rpx['NAMAKECAMATAN'])?></td>
                </tr>
            </table>

            <p>
                dan berpendapat bahwa  yang bersangkutan tersebut memenuhi syarat untuk <?=$KETERANGAN?>
            </p>
<br>

<table width="100%" border="0" cellpadding="2" cellspacing="2" class="font11">
    <tr valign="top">
        <td width="50%" align="left">
       <table width="100%" border="0" cellpadding="2" cellspacing="2" class="font11">
       
        <tr>
            <td width="40%">Tinggi Badan</td><td width="10">:</td><td><?=$TB?> cm</td>
        </tr>
        <tr>
            <td width="40%">Berat Badan</td><td width="10">:</td><td><?=$BB?> kg</td>
        </tr>
         <tr>
            <td width="40%">Golongan Darah</td><td width="10">:</td><td><?=$GOLDARAH?></td>
        </tr>
        <tr>
            <td width="40%">Buta Warna</td><td width="10">:</td><td><?=$BUTAWARNA==1?'Ya':'Tidak'?></td>
        </tr>
       </table>
        </td>
        <td align="center">
        ID PASIEN <br><img alt="<?=$idxpasien?>" src="<?=base_url()?>cetak/cetak_barcode?codetype=Code39&size=50&text=<?=$idxpasien?>" width="150" height="100"/>
        </td>
        <td width="30%" align="center">
        Kepanjen, <?=dateformatindo($TANGGAL,71)?><br>
        Dokter<br>
       <?=$this->simrs->dsp_ttd_large($KDDOKTER)?> <br><br>
        <u><?=$this->simrs->get_nama_karyawan($KDDOKTER)?></u>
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