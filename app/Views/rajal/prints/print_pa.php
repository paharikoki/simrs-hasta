<?php
use App\Models\Mapp;
use App\Models\Mrajal;
use App\Models\Mpenunjang;
use App\Libraries\Lsimrs;
use App\Libraries\Lapp;
$this->request = \Config\Services::request();
$this->mapp = new Mapp();
$this->mrajal = new Mrajal();
$this->mpenunjang = new Mpenunjang();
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
    return redirect()->to('rawatjalan');
    exit();
} 
else if (ctype_digit($this->request->getGet('idp'))==FALSE) {
        return redirect()->to('rawatjalan');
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
        return redirect()->to('rawatjalan');
        exit();
    }
} 
if ($this->request->getGet('print') && $this->request->getGet('print')=='ok') {
 
 $this->db->query("update tmp_cartorderpa set PRINT_COUNTER=PRINT_COUNTER+1,LASTPRINT_BY='".session()->get('idp')."',LASTPRINT_DATE='".datenow()."' where IDXDAFTAR='".trim($this->request->getGet('idx'))."' and KHASH='".trim($this->request->getGet('khash'))."'"); 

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
 
$khash = trim($this->request->getGet('khash')); 

$diag_qry =$this->db->query("select * from tmp_cartorderpa where IDXDAFTAR='".$idxdaftar."' and KHASH='".$khash."'");
foreach ($diag_qry->getResultArray() as $dvd);
$total_rows =$diag_qry->getNumRows();
$idxterapi	= !empty($dvd['IDXORDER']) ? $dvd['IDXORDER'] : '';
$kddokter	= !empty($dvd['KDDOKTER']) ? $dvd['KDDOKTER'] : '';
$idruang	= !empty($dvd['IDRUANG']) ? $dvd['IDRUANG'] : '';
$_arrvar_lab = ['TGLDAFTAR','JENIS_TINDAKAN','DIAGNOSA','KET','LOKASI_SPESIMEN','FIKSASI','PEMERIKSAAN_SEBELUMNYA'];
foreach (	$_arrvar_lab as $val) :  
				${$val} = (!empty($dvd[''.$val.'']) OR @$dvd[''.$val.'']!='')?@$dvd[''.$val.'']:'';
endforeach;		
          
        
           include APPPATH.'Views/inc.header_label.php'; ?>
 <table width="100%" border="0" cellpadding="0" cellspacing="0" class="font11">
 <tr> 
    <td align="right">
         RM-06a &nbsp; &nbsp;
    </td>
 </tr>
  <tr>
    <td align="center">
           <span class="font14" align="center"><strong>PERMINTAAN PEMERIKSAAN PATOLOGI ANATOMI<u></strong></span> 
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
				<p>Kepada Yth.<br>
				  Dokter Spesialis Patologi Anatomi<br>
				  Laboratorium PA <?=METATITLE?><br>
				  <br>
				  Dengan ini mengirimkan bahan sediaan cairan untuk pemeriksaan patologi anatomi: <br><br>
					<?php
                 $qlab = $this->mpenunjang->gettarifpa($khash);
                 if ($qlab->getNumRows() > 0) :
                     foreach ($qlab->getResultArray() as $rlab)
                         $qt = $this->mapp->gettarif($rlab['kodejasa']);
		 										foreach($qt->getResultArray() as $rt) {
													 echo '- '. $rt['NAMA_TARIF'].'<br>';
												}		
                    
                 endif;

                 ?>
				  </p>
				Dengan identitas sebagai berikut :
				<table width="100%" border="1" cellpadding="2" cellspacing="0" class="font11">
  <tr>
						<td width="15%">No Rekam Medis</td>

						<td> <?=$nomr?></td>
					</tr>
					<tr>
						<td width="15%">Nama Pasien</td>

						<td> <?=$namapx?></td>
					</tr>
					<tr>
					  <td width="15%">Klinik / Ruang</td>
					  
					  <td><?php 
								$qk = $this->mapp->qpoly($kdpoly);
                                if ($qk->getNumRows()>0) {
                                    foreach ($qk->getResultArray() as $rk) {
                                        echo $rk['NAMA'];
                                    }
                                } else {
                                    echo '';
                                }
						
						?></td>
					  </tr>
						<tr>
					  <td width="15%">Tgl Permintaan</td>
					  
					  <td><?=dateformatindo($TGLDAFTAR,92)?></td>
					  </tr>
					<tr>
						<td width="15%">Lokasi pengambilan spesimen</td>

						<td><?=$LOKASI_SPESIMEN?></td>
					</tr>
					<tr>
						<td width="15%">Jenis Tindakan</td>

						<td><?=$JENIS_TINDAKAN?></td>
					</tr>
					<tr>
						<td width="15%">Alasan Permintaan</td>

						<td><?=$KET?></td>
					</tr>
						<tr>
						<td width="15%">Diagnosa Klinis</td>

						<td><?=$DIAGNOSA?></td>
					</tr>
						<tr>
						<td width="15%">Pemeriksaan PA sebelumnya</td>

						<td><?php echo $PEMERIKSAAN_SEBELUMNYA; ?></td>
					</tr>
					</table>
				Keterangan :<br>
				Pengiriman bahan untuk pemeriksaan PA telah diberikan fiksasi sesuai prosedur Fiksasi :
				<br>
				<?php
					$array_item =['Sitologi Sputum : Alkohol 70%'=>'1','Sitologi asites / urine / pleura / washing brushing : Alkohol 50%'=>'2','Formalin 10% / Netral buﬀer formalin (NBF) 10% (Keseluruhan jaringan masuk kedalam formalin)'=>'3'];
				echo extract_checkbox_val($FIKSASI,$array_item);
				?>
				<br>
<table width="100%" border="0" cellpadding="2" cellspacing="0" class="font11">
    <tr>
        <td align="center">
        ID PASIEN <br><img alt="<?=$idxpasien?>" src="<?=base_url()?>cetak/cetak_barcode?codetype=Code39&size=50&text=<?=$idxpasien?>" width="150"/>
        </td>
        <td width="30%" align="center">
         Kepanjen, <?=date('d-m-Y')?><br>
         Dokter Pengirim,<br>
       

         <?php
            if ($kddokter!='') :
           
						echo '<p>'.$this->simrs->dsp_ttd_large($kddokter).'</p>';			 
            echo '('.$this->simrs->get_nama_karyawan($kddokter).')';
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
