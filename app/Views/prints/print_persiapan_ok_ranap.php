<?php
use App\Models\Mapp;
use App\Models\Mrajal;
use App\Models\Mranap;
use App\Models\Mok;
use App\Libraries\Lsimrs;
use App\Libraries\Lapp;
$this->request = \Config\Services::request();
$this->mapp = new Mapp();
$this->mrajal = new Mrajal();
$this->mranap = new Mranap();
$this->mok = new Mok();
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
if (strlen($this->request->getGet('idx'))>'9' OR ctype_digit($this->request->getGet('idx'))==FALSE) {
  redirect()->to(base_url('rawatinap'));
    exit();
} 
else if (ctype_digit($this->request->getGet('idp'))==FALSE) {
      redirect()->to(base_url('rawatinap'));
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
      redirect()->to(base_url('rawatinap'));
        exit();
    }
} 
if ($this->request->getGet('print') && $this->request->getGet('print')=='ok') {
 
 $this->db->query("update t_persiapan_ok set PRINT_COUNTER=PRINT_COUNTER+1,PRINT_BY='".session()->get('idp')."',PRINT_DATE='".datenow()."' where IDXDAFTAR='".trim($this->request->getGet('idx'))."'"); 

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
$koderm = 'RM-76a';
//echo strlen($this->request->getGet('idx'));
 
$sql1 = $this->mrajal->persiapan_ok($idxdaftar,$idxpasien);
foreach ($sql1->getResultArray() as $rdata);		
$total_rows = $sql1->getNumRows();	
$ID = (!empty($rdata['ID']) OR @$rdata['ID']!='')?@$rdata['ID']:'';
$ID_OPERATOR =  (!empty($rdata['ID_OPERATOR']) OR @$rdata['ID_OPERATOR']!='')? $rdata['ID_OPERATOR'] : '';
$ID_ANESTESI =  (!empty($rdata['ID_ANESTESI']) OR @$rdata['ID_ANESTESI']!='')? $rdata['ID_ANESTESI'] : '';
$IDTARIF =  (!empty($rdata['IDTARIF']) OR @$rdata['IDTARIF']!='')? $rdata['IDTARIF'] : '';
$RENCANA_OPERASI =  (!empty($rdata['RENCANA_OPERASI']) OR @$rdata['RENCANA_OPERASI']!='')? $rdata['RENCANA_OPERASI'] : '';
$RENCANA_PEMBIUSAN =  (!empty($rdata['RENCANA_PEMBIUSAN']) OR @$rdata['RENCANA_PEMBIUSAN']!='')? $rdata['RENCANA_PEMBIUSAN'] : '';
$TANGGAL_OPERASI =  (!empty($rdata['TANGGAL_OPERASI']) OR @$rdata['TANGGAL_OPERASI']!='')? $rdata['TANGGAL_OPERASI'] : '';

$_arrvar = ['P1','P2','P3','P4','P5','P6','P7','P8','P9','P10','P11','P12'];
foreach ( $_arrvar as $val) :  
	${$val} = (!empty($rdata[''.$val.'']) OR @$rdata[''.$val.'']!='')?@$rdata[''.$val.'']:'';
endforeach;	
$_arrvar = ['DOK_ANREG_1','DOK_ANREG_2','DOK_ANREG_3','DOK_ANREG_4','DOK_ANREG_5','DOK_ANREG_6','DOK_ANREG_7'];
foreach ( $_arrvar as $val) :  
	${$val} = (!empty($rdata[''.$val.'']) OR @$rdata[''.$val.'']!='')?@$rdata[''.$val.'']:'';
endforeach;	
$_arrvar = ['DOK_ANLOKAL_1','DOK_ANLOKAL_2','DOK_ANLOKAL_3','DOK_ANLOKAL_4','DOK_ANLOKAL_5','DOK_ANLOKAL_6','DOK_ANLOKAL_7','DOK_ANLOKAL_8'];
foreach ( $_arrvar as $val) :  
	${$val} = (!empty($rdata[''.$val.'']) OR @$rdata[''.$val.'']!='')?@$rdata[''.$val.'']:'';
endforeach;	
$_arrvar = ['DOK_SEDASI_1','DOK_SEDASI_2','DOK_SEDASI_3','DOK_SEDASI_4','DOK_SEDASI_5','DOK_SEDASI_6'];
foreach ( $_arrvar as $val) :  
	${$val} = (!empty($rdata[''.$val.'']) OR @$rdata[''.$val.'']!='')?@$rdata[''.$val.'']:'';
endforeach;	
$ALAT_BANTU =  (!empty($rdata['ALAT_BANTU']) OR @$rdata['ALAT_BANTU']!='')? $rdata['ALAT_BANTU'] : '';
$_arrvar = ['ALAT_BANTU_YA_1','ALAT_BANTU_YA_2','ALAT_BANTU_YA_3'];
foreach ( $_arrvar as $val) :  
	${$val} = (!empty($rdata[''.$val.'']) OR @$rdata[''.$val.'']!='')?@$rdata[''.$val.'']:'';
endforeach;	
$CATATAN =  (!empty($rdata['CATATAN']) OR @$rdata['CATATAN']!='')? $rdata['CATATAN'] : '';
$PERAWAT_PEMINDAH =  (!empty($rdata['PERAWAT_PEMINDAH']) OR @$rdata['PERAWAT_PEMINDAH']!='')? $rdata['PERAWAT_PEMINDAH'] : '';
$PERAWAT_PENERIMA =  (!empty($rdata['PERAWAT_PENERIMA']) OR @$rdata['PERAWAT_PENERIMA']!='')? $rdata['PERAWAT_PENERIMA'] : '';
$CREATED_BY =  (!empty($rdata['CREATED_BY']) OR @$rdata['CREATED_BY']!='')? $rdata['CREATED_BY'] : '';

$_alatbantu_ya1 = explode('#',$ALAT_BANTU_YA_1,2); $alat1 = @$_alatbantu_ya1[0]; $alat1_jumlah = @$_alatbantu_ya1[1]; 
$_alatbantu_ya2 = explode('#',$ALAT_BANTU_YA_2,2); $alat2 = @$_alatbantu_ya2[0]; $alat2_jumlah = @$_alatbantu_ya2[1];
$_alatbantu_ya3 = explode('#',$ALAT_BANTU_YA_3,2); $alat3 = @$_alatbantu_ya3[0]; $alat3_jumlah = @$_alatbantu_ya3[1];         
        
           include APPPATH.'Views/inc.header_label.php'; ?>
 <table width="100%" border="0" cellpadding="0" cellspacing="0">
 <tr> 
    <td align="right">
	  <?=$koderm?> &nbsp; &nbsp;
    </td>
 </tr>
  <tr>
    <td align="center">
           <span class="font14" align="center"><strong>PERSIAPAN TINDAKAN OPERASI<u></strong></span> 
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
      <td width="10%">Kamar / NoTT</td>
      <td width="40%">: <?=$namakamar?> / <?=$nott?></td>
			<td width="10%">Tgl MRS Awal</td>
      <td>: <?=dateformatindo($tgl_masukrs_awal,92)?></td>
    </tr>
  </tbody>
</table>
			<table width="100%" border="1" cellpadding="2" cellspacing="0" class="font11">
    <tr>
        <td width="15%">Dokter Bedah</td>
        <td width="35%">  <?=$this->simrs->get_nama_karyawan($ID_OPERATOR)?></td>
        <td width="15%">Dokter Anestesi</td>
        <td width="35%">  <?=$this->simrs->get_nama_karyawan($ID_ANESTESI)?></td>
    </tr>
    <tr>
        <td width="15%">Rencana Operasi</td>
        <td width="35%"><?=$RENCANA_OPERASI?></td>
        <td width="15%">Rencana Pembiusan</td>
        <td width="35%"><?=$RENCANA_PEMBIUSAN?></td>
    </tr>
    <tr>
        <td width="15%">Tgl. Operasi</td>
        <td width="35%"><?=$TANGGAL_OPERASI?></td>
        <td width="15%"></td>
        <td width="35%"></td>
    </tr>
</table>    
<table width="100%" border="1" cellpadding="2" cellspacing="0" class="font11">
    <tr class="bg-teal">
        <td colspan="4">Persiapan Operasi</td>
       
    </tr>
    <tr>
        <td width="15%">Gelang Pasien</td>
        <td width="35%"><?=yesno_1($P1)?></td>
        <td width="15%">Penandaan</td>
        <td width="35%"><?=yesno_1($P2)?></td>
    </tr>
    <tr>
        <td>Puasa</td>
        <td><?php 
		if ($P3==0) { echo 'Tidak'; } else {
      	echo str_replace(['1|'],['Ya, Mulai Jam : '],$P3);
		}
        ?>
        </td>
        <td>Profilaksis</td>
        <td><?=yesno_1($P4)?></td>
    </tr>
    <tr>
        <td>Cukur</td>
        <td><?=yesno_1($P5)?></td>
        <td>Lavemen</td>
        <td><?php 
		if ($P6==0) { echo 'Tidak'; } else {
      	echo str_replace(['1|'],['Ya, Jelaskan : '],$P6);
		}
        ?>
      	</td>
    </tr>
    <tr>
        <td>Personal Hygiene</td>
        <td><?=yesno_1($P7)?></td>
        <td>Gigi Palsu</td>
        <td><?php 
		if ($P8==0) { echo 'Tidak'; } else {
      	echo str_replace(['1|'],['Ya, Lepas / Tidak : '],$P8);
		}
        ?></td>
    </tr>
    <tr>
        <td>Soft Lens</td>
        <td><?php
        if ($P9==0) { echo 'Tidak'; } else {
			echo str_replace(['1|'],['Ya, Lepas / Tidak : '],$P9);
		}	
        ?></td>
        <td>Cat Kuku</td>
        <td><?=yesno_1($P10)?></td>
    </tr>
    <tr>
        <td>Aksesoris</td>
        <td><?=yesno_1($P11)?></td>
        <td>Tampon</td>
        <td><?php 
		if ($P12==0) { echo 'Tidak'; } else {
			echo str_replace(['1|'],['Ya, di bagian : '],$P12);
		}	
      ?></td>
    </tr>
</table>    
<table width="100%" border="1" cellpadding="2" cellspacing="0" class="font11">
    <tr class="bg-teal">
        <td colspan="4">Dokumen RM Anestesi Regional/General</td>
       
    </tr>
    <tr>
        <td width="15%">Hand Over</td>
        <td width="35%"><?=yesno_1($DOK_ANLOKAL_1)?></td>
        <td width="15%">Asesmen Pra Anestesi</td>
        <td width="35%"><?=yesno_1($DOK_ANREG_2)?></td>
    </tr>
    <tr>
        <td>Asesmen Pra Bedah</td>
        <td><?=yesno_1($DOK_ANREG_3)?></td>
        <td>Persetujuan Tindakan</td>
        <td><?=yesno_1($DOK_ANREG_4)?></td>
    </tr>
    <tr>
        <td>Persetujuan Anestesi Regional</td>
        <td><?=yesno_1($DOK_ANREG_5)?></td>
        <td>Persetujuan Anestesi General</td>
        <td><?=yesno_1($DOK_ANREG_6)?></td>
    </tr>
    <tr>
        <td>Pembayaran</td>
        <td>
        <?php
        $_dok_anreg_7 = explode ('|', $DOK_ANREG_7,2);
        $array_item = array('BPJS'=>'1','Umum'=>'2','Asuransi'=>'3');
		echo extract_radio_single_1($_dok_anreg_7[0], $array_item);
        echo '<br>Motivasi biaya : '.$_dok_anreg_7[1];
       ?></td>
        <td></td>
        <td></td>
    </tr>
   
</table>    
<table width="100%" border="1" cellpadding="2" cellspacing="0" class="font11">
    <tr class="bg-teal">
        <td colspan="4">Dokumen RM Anestesi Lokal</td>
       
    </tr>
    <tr>
        <td width="15%">Hand Over</td>
        <td width="35%"><?=yesno_1($DOK_ANLOKAL_1)?></td>
        <td width="15%">Asesmen Pra Anestesi Lokal</td>
        <td width="35%"><?=yesno_1($DOK_ANLOKAL_2)?></td>
    </tr>
    <tr>
        <td>Asesmen Pra Bedah</td>
        <td><?=yesno_1($DOK_ANLOKAL_3)?></td>
        <td>Persetujuan Tindakan</td>
        <td><?=yesno_1($DOK_ANLOKAL_4)?></td>
    </tr>
    <tr>
        <td>Persetujuan Anestesi Lokal</td>
        <td><?=yesno_1($DOK_ANLOKAL_5)?></td>
        <td>SSC Anestesi Lokal</td>
        <td><?=yesno_1($DOK_ANLOKAL_6)?></td>
    </tr>
    <tr>
        <td>Pemantauan Anestesi Lokal</td>
        <td><?=yesno_1($DOK_ANLOKAL_7)?></td>
        <td>Pembayaran</td>
        <td><?php 
      $_dok_anlokal_8 = explode ('|', $DOK_ANLOKAL_8,2);
      $array_item = array('BPJS'=>'1','Umum'=>'2','Asuransi'=>'3');
      echo extract_radio_single_1($_dok_anlokal_8[0], $array_item);
      echo '<br>Motivasi biaya : '.$_dok_anlokal_8[1];
       ?>
       
    </tr>
   
</table>    
<table width="100%" border="1" cellpadding="2" cellspacing="0" class="font11">

    <tr class="bg-teal">
        <td colspan="4">Dokumen RM Sedasi</td>
       
    </tr>
    <tr>
        <td width="15%">Hand Over</td>
        <td width="35%"><?=yesno_1($DOK_SEDASI_1)?></td>
        <td width="15%">Asesmen Pra Sedasi</td>
        <td width="35%"><?=yesno_1($DOK_SEDASI_2)?></td>
    </tr>
    <tr>
        <td>Persetujuan Sedasi</td>
        <td><?=yesno_1($DOK_SEDASI_3)?></td>
        <td>Catatan Pemantauan Sedasi</td>
        <td><?=yesno_1($DOK_SEDASI_4)?></td>
    </tr>
    <tr>
        <td>Catatan Pemantauan Pasca Sedasi</td>
        <td><?=yesno_1($DOK_SEDASI_5)?></td>
        <td>Pembayaran</td>
        <td>
        <?php 
         $_dok_sedasi_6 = explode ('|', $DOK_SEDASI_6,2);
         $array_item = array('BPJS'=>'1','Umum'=>'2','Asuransi'=>'3');
         echo extract_radio_single_1($_dok_sedasi_6[0], $array_item);
         echo '<br>Motivasi biaya : '.$_dok_sedasi_6[1];
        ?>    
       </td>
    </tr>
</table>    
<table width="100%" border="1" cellpadding="2" cellspacing="0" class="font11">

    <tr valign="top">
        <td width="15%">Alat / Barang yang dibawakan ke IB</td>
        <td width="85%"><?=yesno_1($ALAT_BANTU)?>
		    <?php if ($ALAT_BANTU=='1') { ?>
            <table border="1" cellpadding="2" cellspacing="0" class="font11"  width="80%">
                <tr>
                    <td width=7%">No</td>
                    <td width="50%">Nama Alat Bantu</td>
                    <td width="23%">Jumlah</td>  
                </tr>
                <tr>
                    <td>1.</td>
                    <td><?=$alat1?></td>
                    <td><?=$alat1_jumlah?></td>  
                </tr>
                <tr>
                    <td>2.</td>
                    <td><?=$alat2?></td>
                    <td><?=$alat2_jumlah?></td>  
                </tr>
                <tr>
                    <td>3.</td>
                    <td><?=$alat3?></td>
                    <td><?=$alat3_jumlah?></td>  
                </tr>
               
            </table>    
			<?php } ?>
        </td>
    </tr>
    <tr>
        <td>Catatan</td>
        <td><?=$CATATAN?></td>
    </tr>
</table> 
	
				<br><br>
<table width="100%" border="0" cellpadding="2" cellspacing="0" class="font11">
    <tr valign="top">
        <td align="center">
        ID PASIEN <br><img alt="<?=$idxpasien?>" src="<?=base_url()?>cetak/cetak_barcode?codetype=Code39&size=50&text=<?=$idxpasien?>" width="150"/>
        </td>
        <td width="30%" align="center">
         Kepanjen, <?=date('d-m-Y')?><br>
         Perawat yang memindahkan,<br>
       

         <?php
            if ($PERAWAT_PEMINDAH!='') :
           
						echo '<p>'.$this->simrs->dsp_ttd_large($PERAWAT_PEMINDAH).'</p>';			 
            echo '('.$this->simrs->get_nama_karyawan($PERAWAT_PEMINDAH).')';
            endif; 
			?>
        </td>
		<td width="30%" align="center">
       <br>
         Perawat yang menerima,<br>
       

         <?php
            if ($PERAWAT_PENERIMA!='') :
           
						echo '<p>'.$this->simrs->dsp_ttd_large($PERAWAT_PENERIMA).'</p>';			 
            echo '('.$this->simrs->get_nama_karyawan($PERAWAT_PENERIMA).')';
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
