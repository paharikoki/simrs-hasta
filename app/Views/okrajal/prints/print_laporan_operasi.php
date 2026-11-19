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
    return redirect()->to(base_url('okrajal'));
    exit();
} 
else if (ctype_digit($this->request->getGet('idp'))==FALSE) {
        return redirect()->to(base_url('okrajal'));
        exit(); 
} else {

    $idx=trim($this->request->getGet('idx'));
    $idp=trim($this->request->getGet('idp'));
    $qpx = $this->mrajal->get_pasien_bykunjungan($idx,$idp);
    if ($qpx->getNumRows() > 0 ) {
      $rpx = $qpx->getResult('array');
      $namapx = $rpx[0]['NAMA'];
      $idxdaftar = $rpx[0]['IDXDAFTAR'];
      $idxpasien =  $rpx[0]['IDXPASIEN'];
      $norawat = $rpx[0]['NORAWAT'];
      $nomr= $rpx[0]['NOMR'];
      $umur_th = $rpx[0]['UMUR'];
      $umur_th_only = trim(substr($umur_th, 0, 3));
      $kdrujuk = $rpx[0]['KDRUJUK'];
      $kdpoly = $idkamar  = $rpx[0]['KDPOLY'];
      $kddokter =  $rpx[0]['KDDOKTER'];
      $dpjp =  $rpx[0]['DPJP'];
      $namaklinik =  $rpx[0]['namaklinik'];
      $idcarabayar = $rpx[0]['IDCARABAYAR'];
      $carabayar =  $rpx[0]['carabayar'];
      $kunjungan = ($rpx[0]['PASIENBARU']=='1')?'Baru':'Lama';
      $idkelompok_pasien =  $rpx[0]['ID_KELOMPOK_PASIEN'];
      $kelompok_pasien =  $rpx[0]['namakelompok'];
      $cara_masuk = $rpx[0]['KDRUJUK'];
      $transportasi = $rpx[0]['TRANSPORTASI_DATANG'];
      $transportasi_lain = $rpx[0]['TRANSPORTASI_DATANG_LAIN'];
      $kelas = $rpx[0]['KELAS_RAWAT'];
       $tgl_mrs = $rpx[0]['JAMREG'];
    } else {
        return redirect()->to(base_url('okrajal'));
        exit();
    }
} 
if ($this->request->getGet('print') && $this->request->getGet('print')=='ok') {
  if (ctype_digit($this->request->getGet('idt'))==TRUE && trim($this->request->getGet('idt'))!='') {
    $idt = trim($this->request->getGet('idt'));
    $this->db->query("update t_laporan_operasi set PRINT_COUNTER=PRINT_COUNTER+1,LASTPRINT_BY='".session()->get('idp')."',LASTPRINT_DATE='".datenow()."' where ID='".$idt."'"); 
  } else {
    $this->db->query("update t_laporan_operasi set PRINT_COUNTER=PRINT_COUNTER+1,LASTPRINT_BY='".session()->get('idp')."',LASTPRINT_DATE='".datenow()."' where IDXDAFTAR='".trim($this->request->getGet('idx'))."'"); 
  }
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
 
$koderm = 'RM-28';
if (ctype_digit($this->request->getGet('idt'))==TRUE && trim($this->request->getGet('idt'))!='') {
  $idt = trim($this->request->getGet('idt'));
  $diag_qry = $this->mok->get_laporan_operasi_1($idt); 
} else {
  $diag_qry = $this->mok->qlaporan_operasi($idxdaftar,$idxpasien,$koderm);
}
foreach ($diag_qry->getResultArray() as $dvd);
 $total_rows = $diag_qry->getNumRows(); 


$sql1 = $this->mok->get_operasi_1($idxdaftar,$idxpasien);
 foreach ($sql1->getResultArray() as $rdata);	

$id= !empty($dvd['ID']) ? $dvd['ID'] :  '';
$idoperasi= (!empty($dvd['IDOPERASI']) OR @$dvd['IDOPERASI']!='') ? $dvd['IDOPERASI'] :  @$rdata['ID'];
$nama_operasi	= !empty($dvd['NAMA_TINDAKAN']) ? $dvd['NAMA_TINDAKAN'] : @$rdata['NAMA_TINDAKAN'];
$idkamar_ok= !empty($dvd['IDKAMAR_OK']) ? $dvd['IDKAMAR_OK'] :  @$rdata['IDKAMAR_OK'];
$nott_ok= !empty($dvd['NOTT_OK']) ? $dvd['NOTT_OK'] :  '';
$jam_mulai	= !empty($dvd['JAM_MULAI']) ? $dvd['JAM_MULAI'] : @$rdata['JAM_MULAI'];
$jam_selesai	= !empty($dvd['JAM_SELESAI']) ? $dvd['JAM_SELESAI'] : datenow();
$waktu	= !empty($dvd['WAKTU']) ? $dvd['WAKTU'] : '';
$jenis = !empty($dvd['JENIS_OP']) ? $dvd['JENIS_OP'] : @$rdata['JENIS_OP'];
$diag_pra_bedah = !empty($dvd['DIAG_PRA_BEDAH']) ? $dvd['DIAG_PRA_BEDAH'] : @$rdata['DIAG_PRA_BEDAH'];
$diag_pasca_bedah = !empty($dvd['DIAG_PASCA_BEDAH']) ? $dvd['DIAG_PASCA_BEDAH'] : '';
$operator	= !empty($dvd['KDDOKTER']) ? $dvd['KDDOKTER'] : @$rdata['KDDOKTER'];
$anestesi = !empty($dvd['KDDOKTER_AN']) ? $dvd['KDDOKTER_AN'] : @$rdata['KDDOKTER_AN'];
$asisten_1= !empty($dvd['ASISTEN_1']) ? $dvd['ASISTEN_1'] : @$rdata['ASISTEN_1'];
$asisten_2 = !empty($dvd['ASISTEN_2']) ? $dvd['ASISTEN_2'] : @$rdata['ASISTEN_2'];
$instrumen = !empty($dvd['ID_INSTRUMEN']) ? $dvd['ID_INSTRUMEN'] : @$rdata['ID_INSTRUMEN'];
$_arrvar_dokter = ['GOLONGAN_OP','JENIS_ANESTESI','JENIS_IMPLAN','PERDARAHAN','DRAIN_TAMPON','TRANFUSI','JARINGAN_SISI','KOMPLIKASI','DIKIRIM_PEMERIKSAAN',
'DIKIRIM_PEMERIKSAAN_YA','LAPORAN_RINCIAN','INSTRUKSI_PASCA','WAKTU'];
foreach ( $_arrvar_dokter as $val) :  
       ${$val} = (!empty($dvd[''.$val.'']) OR @$dvd[''.$val.'']!='')?@$dvd[''.$val.'']:'';
endforeach;		
$join_operator =  !empty($dvd['JOIN_OPERATOR']) ? $dvd['JOIN_OPERATOR'] : '';
$created_by = !empty($dvd['CREATED_BY']) ? $dvd['CREATED_BY'] : '';
$created_date = !empty($dvd['CREATED_DATE']) ? $dvd['CREATED_DATE'] : '';

           include APPPATH.'Views/inc.header_label.php'; ?>
 <table width="100%" border="0" cellpadding="0" cellspacing="0" class="font11">
 <tr> 
    <td align="right">
         <?=$koderm?> &nbsp; &nbsp;
    </td>
 </tr>
  <tr>
    <td align="center">
           <span class="font14" align="center"><strong>LAPORAN OPERASI<u></strong></span> 
           <?php if ($join_operator==1) echo " <br>(Join Operator)"; ?>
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
      <table width="100%" border="1" cellpadding="2" cellspacing="0" class="font11">
					<tr>
						<td width="15%">Klinik / Ruang</td>

						<td> <?=$namaklinik?></td>
					</tr>
					<tr>
						<td width="15%">Tgl MRS</td>

						<td> <?=dateformatindo($tgl_mrs,92)?></td>
					</tr>
					<tr>
						<td width="15%">Cara Bayar</td>

						<td><?php 
                 if ($idcarabayar=='2') {
                  echo  $carabayar.'(No Kartu:'.substr_replace($rpx[0]['NOKARTU'],'***',-5).', Kelas:'.$rpx[0]['KELAS_JKN'].')';   
               } else {
                  echo $carabayar;
               }
                ?></td>
					</tr>
          </table>				
<table width="100%" border="1" cellpadding="2" cellspacing="0" class="font11">
    <tr>
        <td width="15%">Nama Operasi</td>
        <td width="35%"><?=$nama_operasi?></td>
        <td width="15%">Ruang Operasi</td>
        <td width="35%"><?php
        echo $nott_ok;
      ?></td>
    </tr>
    <tr valign="top">
        <td width="15%">Tanggal</td>
        <td width="35%"><?=date('d-m-Y',strtotime($jam_mulai))?></td>
        <td width="15%">Jam</td>
        <td width="35%">Mulai : <?=date('d-m-Y H:i',strtotime($jam_mulai))?> <br>
        Selesai : <?=date('d-m-Y H:i',strtotime($jam_selesai))?> ( <?php
        if ($WAKTU=='') {
          echo date_substract($jam_mulai,$jam_selesai,2);
        } else { echo $WAKTU; }
        ?> )
      </td>
    </tr>
    <tr>
        <td width="15%">Jenis Operasi</td>
        <td width="35%"><?php
      $array_item =['Cito'=>'c','Elektif'=>'e'];
			echo extract_radio_single_1($jenis, $array_item);
      ?></td>
        <td width="15%">Golongan Operasi</td>
        <td width="35%"><?php
      $array_item =['Kecil'=>'1','Sedang'=>'2','Besar'=>'3','Khusus'=>'4'];
	    echo extract_checkbox_val($GOLONGAN_OP,$array_item);
      ?></td>
    </tr>
    <tr>
        <td width="15%">Jenis Anestesi</td>
        <td width="35%"><?php
      $array_item =['General'=>'1','Regional'=>'2','Lokal'=>'3'];
		
      echo extract_checkbox_val($JENIS_ANESTESI,$array_item);
      ?></td>
        <td width="15%">Komplikasi</td>
        <td width="35%">
        <?php
        $array_item =['0'=>'Tidak','1'=>'Ya, Sebutkan'];
        if ($KOMPLIKASI=='0') {
         echo 'Tidak';
        } else {
          echo str_replace('1|','Ya : ',$KOMPLIKASI);
        }
       
        ?>

        </td>
    </tr>
    <tr>
        <td width="15%">Dikirim Untuk Pemeriksaan</td>
        <td width="35%"><?=$DIKIRIM_PEMERIKSAAN?>
            <div id="dikirim_ya">
            <?php
            if ($DIKIRIM_PEMERIKSAAN_YA!='') {
              $array_item = ['PA'=>'1','VC'=>'2','Kultur'=>'3','Analisa'=>'4'];
             echo  extract_checkbox_val($DIKIRIM_PEMERIKSAAN_YA,$array_item);
             
            }
           
            ?>
            </div>
        </td>
        <td width="15%">Jaringan yang di eksisi / insisi</td>
        <td width="35%"><?=$JARINGAN_SISI?></td>
    </tr>
    <tr>
        <td width="15%">Transfusi</td>
        <td width="35%"><?=$TRANFUSI?>
            Labu
        </td>
        <td width="15%">Drain/Tampon</td>
        <td width="35%"><?php echo $DRAIN_TAMPON; ?></td>
    </tr>
    <tr>
        <td width="15%">Perdarahan</td>
        <td width="35%"><?=$PERDARAHAN?></td>
        <td width="15%">Nomor dan Jenis Implan</td>
        <td width="35%"><?=$JENIS_IMPLAN?></td>
    </tr>

</table>
<table width="100%" border="1" cellpadding="2" cellspacing="0" class="font11">
    <tr>
        <td width="15%">Operator</td>
        <td width="35%"><?=$this->simrs->get_nama_karyawan($operator)?></td>
        <td width="15%">Anestesi</td>
        <td width="35%"><?=$this->simrs->get_nama_karyawan($anestesi)?></td>
    </tr>
    <tr>
        <td width="15%">Asisten I</td>
        <td width="35%"><?=$this->simrs->get_nama_karyawan($asisten_1)?></td>
        <td width="15%">Asisten II</td>
        <td width="35%"><?php if ($asisten_2=='') { echo ''; } else { echo $this->simrs->get_nama_karyawan($asisten_2); } ?></td>
    </tr>
    <tr>
        <td width="15%">Instrumen</td>
        <td width="35%"><?php if($instrumen=='') { echo ''; } else { echo $this->simrs->get_nama_karyawan($instrumen); } ?></td>
        <td width="15%"></td>
        <td width="35%"></td>
    </tr>
</table>
<table width="100%" border="1" cellpadding="2" cellspacing="0" class="font11">
    <tr>
        <td colspan="4">Diagnosa</td>
    </tr>
    <tr>
        <td width="15%">Diagnosa pra bedah</td>
        <td width="35%"><?=$diag_pra_bedah?></td>
        <td width="15%">Diagnosa pasca bedah</td>
        <td width="35%"><?=$diag_pasca_bedah?></td>
    </tr>
   
</table>
<table width="100%" border="1" cellpadding="2" cellspacing="0" class="font11">
 
    <tr valign="top"> 
        <td width="15%">Laporan Prosedur Operasi dan Rincian Temuan</td>
        <td width="35%"><?=$LAPORAN_RINCIAN?></td>
        <td width="15%">Instruksi Pasca Bedah</td>
        <td width="35%"><?=$INSTRUKSI_PASCA?></td>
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
         Operator,<br>
       

         <?php
            if ($operator!='') :
           
						echo '<p>'.$this->simrs->dsp_ttd_large($operator).'</p>';			 
            echo '('.$this->simrs->get_nama_karyawan($operator).')';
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
