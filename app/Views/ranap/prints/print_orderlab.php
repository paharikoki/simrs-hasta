<?php
use App\Models\Mapp;
use App\Models\Mrajal;
use App\Models\Mranap;
use App\Models\Mpenunjang;
use App\Libraries\Lsimrs;
use App\Libraries\Lapp;
$this->request = \Config\Services::request();
$this->mapp = new Mapp();
$this->mrajal = new Mrajal();
$this->mranap = new Mranap();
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
 
 $this->db->query("update tmp_cartorderlab set PRINT_COUNTER=PRINT_COUNTER+1,LASTPRINT_BY='".session()->get('idp')."',LASTPRINT_DATE='".datenow()."' where IDXDAFTAR='".trim($this->request->getGet('idx'))."' and KHASH='".trim($this->request->getGet('khash'))."'"); 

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
          $diag_qry =$this->db->query("select * from tmp_cartorderlab where IDXDAFTAR='".$idxdaftar."' and KHASH='".$khash."'");
          foreach ($diag_qry->getResultArray() as $dvd);
          $total_rows =$diag_qry->getNumRows();
          $idxterapi	= !empty($dvd['IDXORDERLAB']) ? $dvd['IDXORDERLAB'] : '';
	 				$kddokter	= !empty($dvd['KDDOKTER']) ? $dvd['KDDOKTER'] : '';
					$idruang	= !empty($dvd['IDRUANG']) ? $dvd['IDRUANG'] : '';
					$tgl_pengambilan_sampel = (!empty($dvd['TGLPENGAMBILAN']) && $dvd['TGLPENGAMBILAN']!='1970-01-01 07:00:00') ? dateformatindo($dvd['TGLPENGAMBILAN'],92) : '';
	$_arrvar_lab = ['TGLDAFTAR','JENIS','DIAGNOSA','KET'];
foreach ( $_arrvar_lab as $val) :  
				${$val} = (!empty($dvd[''.$val.'']) OR @$dvd[''.$val.'']!='')?@$dvd[''.$val.'']:'';
endforeach;		
          
        
           include APPPATH.'Views/inc.header_label.php'; ?>
 <table width="100%" border="0" cellpadding="0" cellspacing="0" class="font11">
 <tr> 
    <td align="right">
         RM-37 &nbsp; &nbsp;
    </td>
 </tr>
  <tr>
    <td align="center">
           <span class="font14" align="center"><strong>PERMINTAAN PEMERIKSAAN LABORATORIUM<u></strong></span> 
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
						<td width="15%">Ruang / NOTT</td>

						<td> <?php 
						echo $namakamar.' / '.$nott;
						
						?></td>
					</tr>
					<tr>
						<td width="15%">Tgl MRS</td>

						<td> <?=dateformatindo($tgl_masukrs_awal)?></td>
					</tr>
					<tr>
						<td width="15%">Cara Bayar</td>

						<td><?php 
                    echo $carabayar;
               
                ?></td>
					</tr>
					<tr>
						<td width="15%">Tgl Permintaan</td>

						<td><?=dateformatindo($TGLDAFTAR,92)?></td>
					</tr>
					
					<tr>
						<td width="15%">Jenis Pemeriksaan</td>

						<td><?php
                  $qlab = $this->mpenunjang->gettarif_lab($khash);
                 if ($qlab->getNumRows() > 0) :
                     foreach ($qlab->getResultArray() as $rlab)
                         $qt = $this->mapp->gettarif($rlab['kodejasa']);
		 										foreach($qt->getResultArray() as $rt) {
													 echo '- '. $rt['NAMA_TARIF'].' <br>';
												}		
                    
                 endif;

                 ?></td>
					</tr>
					<tr>
						<td width="15%">Dokter yang meminta</td>

						<td><?php echo (@$kddokter!='')?$this->simrs->get_nama_karyawan($kddokter):''; ?></td>
					</tr>
					<tr>
						<td width="15%">Alasan Permintaan</td>

						<td><?=$KET?></td>
					</tr>
						<tr>
						<td width="15%">Diagnosa</td>

						<td><?=$DIAGNOSA?></td>
					</tr>
						<tr>
						<td width="15%">Jenis</td>

						<td><?php if ($JENIS=='c') {
				  echo 'Cito';	
				} else {
				  echo 'Elektif';	
				} ?></td>
					</tr>
					<tr>
						<td width="15%">Tgl Pengambilan Sampel</td>

						<td><?php echo $tgl_pengambilan_sampel; ?></td>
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
