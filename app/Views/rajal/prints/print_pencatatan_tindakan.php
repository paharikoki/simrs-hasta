<?php
use App\Models\Mapp;
use App\Models\Mrajal;
use App\Libraries\Lsimrs;
use App\Libraries\Lapp;
$this->request = \Config\Services::request();
$this->mapp = new Mapp();
$this->mrajal = new Mrajal();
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
      $nama_kamar =  $rpx[0]['namaklinik'];
      $carabayar =  $rpx[0]['carabayar'];
      $kunjungan = ($rpx[0]['PASIENBARU']=='1')?'Baru':'Lama';
      $kelompok_pasien =  $rpx[0]['namakelompok'];
      $cara_masuk = $rpx[0]['KDRUJUK'];
      $transportasi = $rpx[0]['TRANSPORTASI_DATANG'];
      $transportasi_lain = $rpx[0]['TRANSPORTASI_DATANG_LAIN'];
      $tgl_mrs = $rpx[0]['JAMREG'];
    } else {
        return redirect()->to(base_url('rawatjalan'));
        exit();
    }
} 
if ($this->request->getGet('print') && $this->request->getGet('print')=='ok') {
 
 $this->db->query("update t_pencatatan_tindakan set PRINT_COUNTER=PRINT_COUNTER+1,PRINT_BY='".session()->get('idp')."',PRINT_DATE='".datenow()."' where IDXDAFTAR='".trim($this->request->getGet('idx'))."'"); 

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
//echo strlen($this->request->getGet('idx'));
$id = enc_dec(2,$this->request->getGet('id'));
 $qry2 = $this->mrajal->qpencatatan_tindakan($id,$idxpasien,$idxdaftar);


$total_row = $qry2->getNumRows();
foreach ($qry2->getResultArray() as $rdata2);
$IDT	= !empty($rdata2['ID']) ? $rdata2['ID'] : '';
$TANGGAL	= !empty($rdata2['TANGGAL_TINDAKAN']) ? $rdata2['TANGGAL_TINDAKAN'] : datenow();
$_arrvar_obs = ['DIAGNOSA','NAMA_TINDAKAN',
'JENIS_ANASTESI',
'LAPORAN_TINDAKAN',
'DOKTER_OPERATOR','ASISTEN_OPERATOR','CREATED_BY'];		
foreach ( $_arrvar_obs as $val) :  
				${$val} = (!empty($rdata2[''.$val.'']) OR @$rdata2[''.$val.'']!='')?@$rdata2[''.$val.'']:'';
endforeach;	


        
           include APPPATH.'Views/inc.header_label.php'; ?>
 <table width="100%" border="0" cellpadding="2" cellspacing="0" class="font11">
 <tr> 
    <td align="right">
         RM-108 &nbsp; &nbsp;
    </td>
 </tr>
  <tr>
    <td align="center">
           <span class="font14" align="center"><strong><u>PENCATATAN TINDAKAN MEDIS<u></strong></span> 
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
      <td width="50%">Klinik / Ruang : <?=$nama_kamar?></td>
      
    
			<td width="50%">Tgl MRS : <?=dateformatindo($tgl_mrs,92)?></td>
      <td></td>
    </tr>
  </tbody>
</table>
<table width="100%" class="font11" border="1" cellpadding="2" cellspacing="2">
  <tbody>
    <tr>
      <td width="15%">Tgl & Jam </td>
      <td width="85%"><?=dateformatindo($TANGGAL)?></td>
    </tr>
    <tr>
      <td>Diagnosa</td>
      <td><?=$DIAGNOSA?></td>
    </tr>
		 <tr>
      <td>Nama Tindakan</td>
      <td><?=$NAMA_TINDAKAN?></td>
    </tr>
		<tr>
      <td>Jenis Anastesi</td>
      <?php 
$array_item = ['Lokal'=>'1'];
      ?>
      <td><?php
       if ($JENIS_ANASTESI!='') {
        $array_item = ['Lokal'=>'1'];
       echo extract_checkbox_val($JENIS_ANASTESI,$array_item);
       }

       ?></td>
    </tr>
    </tr>
		<tr>
      <td>Laporan Tindakan</td>
      <td><?=$LAPORAN_TINDAKAN?></td>
    </tr>
  
		 </tbody>
</table>
<p>&nbsp;</p>
<table width="100%" border="0" cellpadding="2" cellspacing="0" class="font11">
    <tr valign="top">
        <td align="center">
        ID PASIEN <br><img alt="<?=$idxpasien?>" src="<?=base_url()?>cetak/cetak_barcode?codetype=Code39&size=50&text=<?=$idxpasien?>" width="150"/>
        </td>
        <td width="30%" align="center">
         Kepanjen, <?=date('d-m-Y')?><br>
         Dokter Operator,<br>
         <?php
            if ($DOKTER_OPERATOR!='') :
				    echo '<p>'.$this->simrs->dsp_ttd_large($DOKTER_OPERATOR).'</p>';			 
             echo '('.$this->simrs->get_nama_karyawan($DOKTER_OPERATOR).')';
            endif; 
			?>
        </td>
        <td width="30%" align="center">
          
         Asisten Operator,<br>
         <?php
            if ($ASISTEN_OPERATOR!='') :
				    echo '<p>'.$this->simrs->dsp_ttd_large($ASISTEN_OPERATOR).'</p>';			 
             echo '('.$this->simrs->get_nama_karyawan($ASISTEN_OPERATOR).')';
            endif; 
			?>
        </td>
    </tr>
</table><br>
				<div class="font9"><em>dicetak  oleh:<?=session()->get('nama')?> tgl. <?=datenow()?> </em></div>
</div>
	 </td>
	</tr>
</tbody>



</table>				

</body>
</html>	