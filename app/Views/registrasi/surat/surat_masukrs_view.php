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
 <script src="<?=PLUGIN_URL?>jquery/jquery.min.js"></script>

<?php 
$koderm = '';
if (strlen($this->request->getGet('ida'))>'9' OR ctype_digit($this->request->getGet('ida'))==FALSE) {
  return redirect()->to(base_url('registrasi/datapasienrawatinap'));
    exit();

} 

if ($this->request->getGet('print') && $this->request->getGet('print')=='ok') {
 
 
?> 
<script type="text/javascript">
var lama = 1000000;
t = null;
function Tutup(){
window.print();
t = setTimeout("self.close()",lama);
}

</script>`
<body OnLoad="Tutup()">
<?php
} else {
echo '<body>';
}
$ida = trim($this->request->getGet('ida'));

$query = $this->mranap->get_pasien_ranap($ida);
$rpx = $query->getResultArray();
$idxdaftar = $rpx[0]['IDXDAFTAR'];
$idxpasien = $rpx[0]['IDXPASIEN'];
$nomr = $rpx[0]['NOMR'];
$tglreg= date('Y-m-d',strtotime($rpx[0]['TGLREG']));
//s: cek nomer surat
		$qcek = $this->db->query("select * from m_no_suratpengantar_ranap where IDXDAFTAR='".$idxdaftar."' and DATE(TGL_DAFTAR)='".$tglreg."' limit 1");
		if ($qcek->getNumRows() > 0 ) {
		   $qupd = $this->db->query("update m_no_suratpengantar_ranap set PRINT_COUNTER=PRINT_COUNTER+1,LAST_PRINT_BY='".session()->get('idp')."',PRINT_DATE='".datenow()."'
		    where IDXDAFTAR='".$idxdaftar."' and TGL_DAFTAR='".$tglreg."'");
		   	
		} else {
			$qmax = $this->db->query("select MAX(NOSURAT) maxno from m_no_suratpengantar_ranap where YEAR(TGL_DAFTAR)='".date('Y')."' limit 1");
			$rmax = $qmax->getResultArray();
			$nosurat = $rmax[0]['maxno']+1;
			
		  $data_ins = array('IDXDAFTAR'=>$idxdaftar,
		   'TGL_DAFTAR'=>$tglreg,
		   'NOSURAT'=>$nosurat,
		   'PRINT_COUNTER'=>1,
		   'LAST_PRINT_BY'=>session()->get('idp'),
       'PRINT_DATE'=>datenow()
		  ); 	
		  $this->db->table('m_no_suratpengantar_ranap')->insert($data_ins);
		}
		
		//e: cek no surat			  


  $qcek1 = $this->db->query("select NOSURAT,PRINT_COUNTER from m_no_suratpengantar_ranap where IDXDAFTAR='".$idxdaftar."' and DATE(TGL_DAFTAR)='".$tglreg."' limit 1");
  $rcek = $qcek1->getResultArray();
  $get_nosurat = sprintf("%06d",@$rcek[0]['NOSURAT']);
?>

<div class="page-header">

        
<?php include APPPATH.'Views/inc.header_label.php'; ?>
 <table width="100%" border="0" cellpadding="2" cellspacing="0" class="font11">
 <tr> 
    <td align="right"> <?=$koderm?>
    </td>
 </tr>
  <tr>
    <td align="center">
           <span class="font14" align="center"><strong><u>SURAT PENGANTAR MASUK RUMAH SAKIT (MRS)<u></strong></span> 
           <div align="center" class="font12">NOMOR : RSHH / <?=$rpx[0]['KODE_BPJS']?> / <?php echo date('my',strtotime( $tglreg)).' / '.$get_nosurat; ?></div><br><br>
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
      <table width="100%" cellpadding="2" cellspacing="0" class="font12">
              <tr>
                <td width="15%" valign="top">Nomer MR</td>
                <td width="35%" valign="top">:
                  <?=$rpx[0]['NOMR'];?>
                  </td>
                <td width="15%" valign="top">Masuk AWAL RS</td>
                <td width="35%" valign="top">: 
                <?=dateformatindo($rpx[0]['TGL_MASUKRS_AWAL'])?>
                 </td>
              </tr>
              <tr>
                <td valign="top">Nama Pasien</td>
                <td width="35%" valign="top">: <?php echo html_decode($rpx[0]['NAMA']); ?></td>
                <td valign="top">&nbsp;</td>
                <td width="35%" valign="top">&nbsp;</td>
              </tr>
              <tr>
                <td valign="top">Tempat / Tgl Lahir</td>
                <td width="35%" valign="top">: <? echo $rpx[0]['TEMPAT'];?> / <? echo $rpx[0]['TGLLAHIR'];?></td>
                <td valign="top">Nama Kamar / NoTT</td>
                <td width="35%" valign="top">: <?php
				 $qk = $this->mapp->qkamarkelas($rpx[0]['IDRUANG']);
				 if ($qk->getNumRows() > 0 ) :
				 foreach ($qk->getResultArray() as $rk) {
					 echo $rk['NAMA']; 
				 }
				 endif;
         echo ' / '.$rpx[0]['NOTT'];
				 ?></td>
              </tr>
              <tr>
                <td valign="top">Umur</td>
                <td width="35%" valign="top">:
                  <?=$rpx[0]['UMUR']?>
                </td>
                <td valign="top">Kelas</td>
                <td width="35%" valign="top">: <?php echo $this->mapp->get_kelas($rpx[0]['KELAS_RAWAT']); ?></td>
              </tr>
              <tr>
                <td valign="top">Jenis Kelamin</td>
                <td width="35%" valign="top">: <?php echo get_jenis_kelamin($rpx[0]['JENISKELAMIN']); ?></td>
                <td valign="top"></td>
                <td width="35%" valign="top">
                </td>
              </tr>
              <tr>
                <td valign="top">Alamat Pasien</td>
                <?php date('Y/m/d',mktime(date('H'),date('i'),date('s'),date('m'),date('d'),date('Y'))); ?>
                <td width="35%" valign="top">: <?php echo $rpx[0]['ALAMAT'];?>
                  <?php
                                         if ($rpx[0]['IDKECAMATAN']!='0' || $rpx[0]['IDKECAMATAN']!='' ):
                                         $qkec = $this->mapp->qkecamatan($rpx[0]['IDKECAMATAN']);
                                         if ($qkec->getNumRows() > 0) {
                                          $rkec = $qkec->getRow();
                                          echo  $rkec->NAMAKECAMATAN.'&nbsp; ';
                                         } 
                                         endif;

                                        //  if ($rpx[0]['KOTA']!='0' || $rpx[0]['KOTA']!='' ):
                                        //  $qkota = $this->mapp->qkota($rpx[0]['KOTA']);
                                        //  if ($qkota->getNumRows() > 0) {
                                        //   $rkota = $qkota->getRow();
                                        //   echo str_replace('KABUPATEN', 'Kab. ', $rkota->NAMAKOTA);
                                        //  } 
                                        //  endif;

                                         ?></td>
                <td valign="top">Diagnosis Masuk</td>
                <td width="35%" valign="top">
                <?php 
                $qdm = $this->db->query("select DIAGNOSA_MEDIS,DIAGNOSA_MEDIS2 from t_diagnosadanterapi where STATUSID=1 and IDXDAFTAR='".$idxdaftar."' and IDXPASIEN='".$idxpasien."' limit 1")->getRowArray();
                if (empty($qdm)) {
                  $qdm1 = $this->db->query("select DIAGNOSA_MEDIS,DIAGNOSA_MEDIS2 from t_diagnosaterapi_ranap where STATUSID=1 and IDXDAFTAR='".$idxdaftar."' limit 1")->getRowArray();
                  $diag_medis = $qdm1['DIAGNOSA_MEDIS'] ?? '';
                  $diag_medis2 = $qdm1['DIAGNOSA_MEDIS2'] ?? '';
                } else {
                  $diag_medis = $qdm['DIAGNOSA_MEDIS'] ?? '';
                  $diag_medis2 = $qdm['DIAGNOSA_MEDIS2'] ?? '';
                }
                ?>  
                
                1. <?php echo $diag_medis;?>
                  <br>
2. <?php echo $diag_medis2; ?>
&nbsp;</td>
              </tr>
              <tr>
                <td valign="top">Dokter Pemeriksa  Klinik</td>
                <td width="35%" valign="top">: <?php if ($rpx[0]['DPJP']!='') echo $this->simrs->get_nama_karyawan($rpx[0]['DPJP']); ?>
                </td>
                <td valign="top">Status Masuk Ranap</td>
                <td width="35%" valign="top">:
                <? 	
				$qstatus = $this->mranap->qstatusmasukranap($rpx[0]['ALASAN_MASUK']); 
				if ($qstatus->getNumRows() > 0 ) :
				foreach ($qstatus->getResultArray() as $rstatus) {
				echo $rstatus['NAMASTATUS']; 
				}
				endif;
				?></td>
              </tr>
              <tr>
                <td valign="top">Asal Pasien</td>
                <td width="35%" valign="top">:  <?=get_jenis_rujukan($rpx[0]['KDRUJUK'])?>
                <?php
                  if ($rpx[0]['NAMA_PPK_RUJUK']!='') {
                    echo ', Dari : '.$rpx[0]['NAMA_PPK_RUJUK'];
                  }
                ?>

                </td>
                <td valign="top">Dokter Penangung Jawab</td>
                <td width="35%" valign="top">:  <?=$this->simrs->get_nama_karyawan($rpx[0]['DOKTERPJ'])?>
                 </td>
              </tr>
              <tr>
                <td valign="top">Cara Bayar</td>
                <td width="35%" valign="top">: <?php echo $rpx[0]['carabayar'];?>
                 </td>
                <td valign="top">&nbsp;</td>
                <td width="35%" valign="top">&nbsp;</td>
              </tr>
              <tr>
                <td valign="top">Asal Klinik</td>
                <td width="35%" valign="top">: <?php echo $rpx[0]['POLY'];?>
                 </td>
                <td valign="top">&nbsp;</td>
                <td width="35%" valign="top">&nbsp;</td>
              </tr>
              <tr>
                <td valign="top">Penanggung Jawab Pasien</td>
                <td width="35%" valign="top">: <?=$rpx[0]['PJ_1']?></td>
                
              </tr>
              <tr>
                <td valign="top">Hubungan</td>
                <td width="35%" valign="top">: <?php if ($rpx[0]['HUBPJ_1']!='') { $qh = $this->mapp->qhubungankeluarga($rpx[0]['HUBPJ_1'])->getRowArray(); echo $qh['HUBUNGAN']; } ?></td>
               
              </tr>
              <tr>
                <td valign="top">Alamat</td>
                <td width="35%" valign="top">: <?=$rpx[0]['ALAMATPJ_1']?></td>
             
              </tr>
              <tr>
                <td valign="top">No Telp / HP</td>
                <td width="35%" valign="top">: <?=$rpx[0]['TELP_PJ1']?></td>
               
              </tr>
              
              <tr>
                <td valign="top">&nbsp;</td>
                <td valign="top">&nbsp;</td>
                <td valign="top">&nbsp;</td>
                <td valign="top">&nbsp;</td>
              </tr>
            </table>

<br><br>
<table width="100%" border="0" cellpadding="2" cellspacing="0" class="font11">
    <tr>
        <td align="center">
        ID PASIEN <br><img alt="<?=$idxpasien?>" src="<?=base_url()?>cetak/cetak_barcode?codetype=Code39&size=50&text=<?=$idxpasien?>" width="150"/>
        </td>
        <td width="30%" align="center">
        <p>Dokter Penanggung Jawab,</p>
        <?php echo $this->simrs->dsp_ttd_large($rpx[0]['DOKTERPJ']).'<p>';
        echo $this->simrs->get_nama_karyawan($rpx[0]['DOKTERPJ']);  
        ?>
        </td>  
        <td width="30%" align="center">
        Kepanjen, <?= dateformatindo($rpx[0]['TGL_MASUKRS_AWAL'],71)?><br>
        Petugas,<br>
       
        <?php echo $this->simrs->dsp_ttd_large($rpx[0]['NIP']).'<br>'; 
        echo $this->simrs->get_nama_karyawan($rpx[0]['NIP']);  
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