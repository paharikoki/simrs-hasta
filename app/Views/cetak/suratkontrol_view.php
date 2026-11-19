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

if (strlen($this->request->getGet('idx'))>'9' OR ctype_digit($this->request->getGet('idx'))==FALSE) {
    redirect()->to(base_url('rawatjalan'));
    exit();
} 
else if (ctype_digit($this->request->getGet('idp'))==FALSE) {
        redirect()->to(base_url('rawatjalan'));
        exit();
} else {

    $idx=trim($this->request->getGet('idx'));
    $idp=trim($this->request->getGet('idp'));
    $khash = trim($this->request->getGet('khash'));
    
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
        $idcarabayar = $rpx[0]['IDCARABAYAR'];
        $carabayar =  $rpx[0]['carabayar'];
        $kunjungan = ($rpx[0]['PASIENBARU']=='1')?'Baru':'Lama';
        $kelompok_pasien =  $rpx[0]['namakelompok'];
        $cara_masuk = $rpx[0]['KDRUJUK'];
        $transportasi = $rpx[0]['TRANSPORTASI_DATANG'];
        $transportasi_lain = $rpx[0]['TRANSPORTASI_DATANG_LAIN'];
        $tgl_mrs = $rpx[0]['JAMREG'];
      
			$qdiag = $this->mrajal->asmedis_1($idxpasien,$idxdaftar,$kdpoly);
			$rdiag = $qdiag->getResultArray();
			$tb = $rdiag[0]['TINGGI_BADAN'];
			$bb =  $rdiag[0]['BERAT_BADAN'];
			$created_by =  $rdiag[0]['CREATED_BY'];
			$tgl_asesmen = 	dateformatindo($rdiag[0]['TANGGAL'],71);
     
      
        } else {
            redirect()->to(base_url('rawatjalan'));
            exit();
        }
}
   
?>
<html>
	<link rel="stylesheet" type="text/css" href="<?=STATIC_PATH?>css/print.css">
<style>

@page {
    margin-left: 0.5cm;
	margin-right: 0.5cm;
}

</style>
<?php 
if ($this->request->getGet('print') && $this->request->getGet('print')=='ok') {
 

?> 
<script type="text/javascript">
var lama = 10000;
t = null;
function Tutup(){
window.print();
t = setTimeout("self.close()",lama);
}

</script>
<body>
<?php
} else {
echo '<body>';
}
		//s: cek nomer surat
		$qcek = $this->db->query("select * from m_no_suratkontrol where IDXDAFTAR='".$idxdaftar."' and TGL_DAFTAR='".$tgl_mrs."' limit 1");
		if ($qcek->getNumRows() > 0 ) {
		   $qupd = $this->db->query("update m_no_suratkontrol set PRINT_COUNTER=PRINT_COUNTER+1,LAST_PRINT_BY='".session()->get('idp')."',PRINT_DATE='".datenow()."'
		    where IDXDAFTAR='".$idxdaftar."' and TGL_DAFTAR='".$tgl_mrs."'");
		   	
		} else {
			$qmax = $this->db->query("select MAX(NOSURAT) as maxno from m_no_suratkontrol where DATE_FORMAT(TGL_DAFTAR,'%Y')='".date('Y')."' limit 1");
			$rmax = $qmax->getResultArray();
			
			$nosurat = $rmax[0]['maxno']+1;
			
		   $data_ins = array('IDXDAFTAR'=>$idxdaftar,
		   'TGL_DAFTAR'=>$tgl_mrs,
		   'NOSURAT'=>$nosurat,
		   'PRINT_COUNTER'=>1,
		   'LAST_PRINT_BY'=>session()->get('idp')
		   ); 	

           $data_ins += array('PRINT_DATE'=>datenow());		
           $builder = $this->db->table('m_no_suratkontrol');
           $builder->insert($data_ins);
		
		
		}
		
		//e: cek no surat			  
    include APPPATH.'Views/inc.header_label.php'; 
		$qcek1 = $this->db->query("select NOSURAT,PRINT_COUNTER from m_no_suratkontrol where IDXDAFTAR='".$idxdaftar."' and TGL_DAFTAR='".$tgl_mrs."' limit 1");
		$rcek = $qcek1->getResultArray();
		$get_nosurat = sprintf("%06d",@$rcek[0]['NOSURAT']);

  		?>
       
        <table width="100%" border="0" class="font12">
         
          <tr>
            <td align="center"><strong><u>SURAT KONTROL</u></strong><br>
NOMOR : RS. KB HASTA HUSADA/<? echo date('my',strtotime($tgl_mrs)); ?>/<?=$get_nosurat?> <br>
<?php if ($idcarabayar==2) { echo "No. Surkon JKN : ".$rpx[0]['NO_KONTROL']; } ?></td>
          </tr>
          <tr>
            <td>&nbsp;</td>
          </tr>
          
          <tr>
            <td><table width="90%" border="0" align="left" class="font12">
              <tr>
                <td width="15%" valign="top">Nama</td>
                <td width="30%" valign="top">: <?=$namapx?></td>
                <td width="15%" valign="top">No. RM</td>
                <td width="30%" valign="top">:
                <?=$nomr?></td>
              </tr>
              <tr>
                <td width="15%" valign="top">Jenis Kelamin</td>
                <td width="30%" valign="top">: <?php echo get_jenis_kelamin($rpx[0]['JENISKELAMIN']); ?></td>
                <td width="15%" valign="top">Cara Bayar</td>
                <td width="30%" valign="top">: <?=$carabayar?> ( <?=$rpx[0]['NOKARTU']?> ) 
                
                </td>
              </tr>
              <tr>
                <td width="15%" valign="top">Riwayat Penyakit</td>
                <td colspan="3" valign="top">: 
				        <?php $qrp = $this->db->query("select b.RIWAYAT_PENYAKIT from t_diagnosadanterapi a left join t_detail_diagnosadanterapi b on a.IDXTERAPI=b.IDXTERAPI where a.IDXPASIEN='".$idxpasien."' and a.IDXDAFTAR='".$idxdaftar."' limit 1");
										$rrp = $qrp->getResultArray();
									if ($qrp->getNumRows() > 0 ) :
									 echo strip_tags($rrp[0]['RIWAYAT_PENYAKIT']);
									endif;
								?>	
				        
				</td>
              </tr>
              
            </table></td>
          </tr>
         
        </table>
        </table>
        <table width="100%" border="0" class="font12">
          <tbody>
            <tr>
              <td width="15%" valign="top">Diagnosa</td>
               <td valign="top">:  <?php
				$qdiag = $this->db->query("select DIAGNOSA_MEDIS,DIAGNOSA_MEDIS2 from t_diagnosadanterapi where IDXDAFTAR='".$idxdaftar."' and KDPOLY='".$kdpoly."' and STATUSID=1 limit 1");
				if ($qdiag->getNumRows() > 0 ) {
				$rdiag = $qdiag->getResultArray();
				
          echo  '1. '.@$rdiag[0]['DIAGNOSA_MEDIS'].'<br>';
          echo  '&nbsp;  2. '.@$rdiag[0]['DIAGNOSA_MEDIS2'];
				
        } else {
          echo '';
        }
				?></td>
              
            </tr>
              <tr>
              <td width="15%" valign="top">Tindakan</td>
               <td valign="top">: <?php
				$qdiag = $this->db->query("select NAMA_ICD9,NAMA_ICD92 from t_diagnosadanterapi where IDXDAFTAR='".$idxdaftar."' and KDPOLY='".$kdpoly."' and STATUSID=1 limit 1");
				if ($qdiag->getNumRows() > 0 ) {
				$rdiag = $qdiag->getResultArray();
			   echo  '1. '.@$rdiag[0]['NAMA_ICD9'].'<br>';
          echo  '&nbsp;  2. '.@$rdiag[0]['NAMA_ICD92'];
				
        } else {
          echo '';
        }
			
			
				?>
                </td>
              
            </tr>
              <tr>
                <td colspan="2" valign="top">Penanganan yang di berikan (beri tanda <strong>&#10003;</strong> pada kotak yang tersedia ) :</td>
              </tr>
          </tbody>
         </table>
        <table width="100%" border="0" class="font12">
          <tbody>
            <tr>
              <td width="5%" height="20" class="box">&nbsp;</td>
              <td height="20">Pengobatan dengan obat-obatan (diisi dengan jelas nama obat dan dosis terapi) : </td>
            </tr>
            <tr>
              <td width="5%"></td>
              <td><table width="100%" border="1" cellspacing="0" cellpadding="2" class="font11">
                <tr>
                  <td width="5%">No.</td>
                  <td width="40%">Nama Obat / Cairan</td>
                  <td width="10%">Jumlah</td>
                </tr>
              </table>
                <?php
               
      $qtot = $this->mrajal->terapi_obat1($idxpasien,$idxdaftar,$khash);
      $total = $qtot->getNumRows(); $i=1;
       if ($total > 0) {         
              
        foreach ($qtot->getResultArray() as $row ) { 
		  if ($row['NAMA_OBAT']!='') :  
      ?>
                <table width="100%" border="1" cellspacing="0" cellpadding="2" class="font11">
                  <tr>
                    <td width="5%"><?=$i?></td>
                    <td width="40%"><?=$row['NAMA_OBAT']?></td>
                  
                    <td width="10%"><?=$row['JUMLAH']?></td>
                  </tr>
                </table>
                <?php endif; $i++; }  } ?>
                <?php
      $qtot1 = $this->db->query("select NAMA_OBAT, JUMLAH,NULL from t_terapi_obat where IDXDAFTAR=43 AND IDXPASIEN=6 and JENIS_RAWAT!=4 and STATUSID=1
UNION ALL
select NAMA_OBAT, JUMLAH,BENTUK_RACIKAN from t_terapi_obat_racikan where IDXDAFTAR=43 AND IDXPASIEN=6  and STATUSID=1");
      $total1 = $qtot1->getNumRows(); $j=$i;
       if ($total1 > 0) {         
              
        foreach ($qtot1->getResultArray() as $row1 ) { 
		  if ($row1['NAMA_OBAT']!='') :  
      ?>
                <table width="100%" border="1" cellspacing="0" cellpadding="2" class="font11">
                  <tr>
                    <td width="5%"><?=$j?></td>
                    <td width="40%"><?php echo nl2br(str_replace(['#'],[' + '],$row1['NAMA_OBAT']));?> <br>
                      <?=@$row1['BENTUK_RACIKAN']?></td>
                    <td width="10%"><?=$row1['JUMLAH']?></td>
                  </tr>
                </table>
                <? endif; $j++; }  } ?></td>
            </tr>
            <tr>
              <td width="5%" height="20" class="box">&nbsp;</td>
              <td height="20">Masih dalam perawatan oleh dokter spesialis di RS (khusus kasus kronis), Kontrol lagi <br>
                <?php
			 $tgl_kontrol ='';
			 $qk = $this->db->query("select TGL_KONTROL,CREATED_BY from t_diagnosadanterapi where IDXPASIEN='".$idxpasien."' and IDXDAFTAR='".$idxdaftar."' limit 1");
			  if ($qk->getNumRows() > 0 ) {
				$rk = $qk->getResultArray();
		$tgl_kontrol = (@$rk[0]['TGL_KONTROL']!='' && @$rk[0]['TGL_KONTROL']!='0000-00-00')?dateformatindo(@$rk[0]['TGL_KONTROL'],3):' ................................ ';  
				    
			  }
			 ?>
                hari dan tanggal : <strong>
                  <?=$tgl_kontrol?>
                  </strong> di klinik :
                <?=$nama_kamar?></td>
            </tr>
            <tr>
              <td width="5%" height="20" class="box">&nbsp;</td>
              <td height="20">Memperbaharui Rujukan ke Fasilitas Kesehatan Tingkat Pertama (FKTP)</td>
            </tr>
            <tr>
              <td width="5%" height="20" class="box">&nbsp;</td>
              <td height="20">Kondisi pasien stabil, dirujuk balik ke Fasilitas Kesehatan Tingkat Pertama (FKTP)</td>
            </tr>
          </tbody>
        </table>
        <table width="100%" border="0" class="font12">
          <tbody>
            <tr>
              <td colspan="2">Keterangan : </td>
            </tr>
            <tr>
              <td width="5%">*)</td>
              <td>Harap datang sesuai dengan hari dan tanggal yang telah ditentukan</td>
            </tr>
           
          </tbody>
        </table>
        <br>
        <table width="100%" border="0" class="font12">
          <tr>
            <td colspan="2" rowspan="6" valign="bottom" class="font11"><p>&nbsp;</p><em>dicetak oleh <?=session()->get('nama')?>, cetakan ke <?=$rcek[0]['PRINT_COUNTER']?></em></td>
            <td width="40%" valign="top">Kepanjen, <?php echo dateformatindo($tgl_mrs,2); ?></td>
          </tr>
          <tr>
            <td width="40%" valign="top">Dokter Penanggung Jawab Pasien</td>
          </tr>
          <tr>
            <td width="40%" valign="top"><?php
  						echo $this->simrs->dsp_ttd_large(@$rk[0]['CREATED_BY']);
  ?></td>
          </tr>
       
          <tr>
            <td width="40%" valign="top">( <?=$this->simrs->get_nama_karyawan(@$rk[0]['CREATED_BY'])?> )</td>
          </tr>
       
        </table>

</body>
</html>