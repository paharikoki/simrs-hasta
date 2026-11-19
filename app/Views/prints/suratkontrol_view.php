<?php
$this->db = $this->load->database( 'default', true );
if (strlen($this->request->getGet('idx'))>'9' OR ctype_digit($this->request->getGet('idx'))==FALSE) {
    redirect(base_url('rawatjalan'), 'refresh');
    exit();
} 
else if (ctype_digit($this->request->getGet('idp'))==FALSE) {
        redirect(base_url('rawatjalan'), 'refresh');
        exit();
} else {

    $idx=trim($this->request->getGet('idx'));
    $idp=trim($this->request->getGet('idp'));
    $khash=trim($this->request->getGet('khash'));
    $qpx = $this->mrajal->get_pasien_bykunjungan($idx,$idp);
    if ($qpx->getNumRows() > 0 ) {
        $rpx = $qpx->getResultArray();
        $namapx = $rpx[0]['NAMA'];
        $idxdaftar = $rpx[0]['id_mrs'];
        $idxpasien =  $rpx[0]['id_mr'];
        $nomr= $rpx[0]['no_mr'];
        $cara_masuk= $rpx[0]['cara_masuk'];
        $perujuk = $rpx[0]['perujuk'];
        $nama_perujuk = $rpx[0]['nama_perujuk'];
        $tgl_mrs = $rpx[0]['tgl_mrs'];
			 	$umur_th = $rpx[0]['umur_thn'];
			  $nama_kamar = $rpx[0]['nama_kamar'];
			  $kdpoly = $rpx[0]['id_kamar'];
			  $carabayar = $rpx[0]['pembayaran'];
			
			$qdiag = $this->mrajal->asmedis_1($idxpasien,$idxdaftar,$kdpoly);
			$rdiag = $qdiag->getResultArray();
			$tb = $rdiag[0]['TINGGI_BADAN'];
			$bb =  $rdiag[0]['BERAT_BADAN'];
			$created_by =  $rdiag[0]['CREATED_BY'];
			$tgl_asesmen = 	dateformatindo($rdiag[0]['TANGGAL'],71);
     
      
    } else {
        redirect(base_url('rawatjalan'), 'refresh');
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
		$qcek = $this->db->query("select * from m_no_suratkontrol where \"IDXDAFTAR\"='".$idxdaftar."' and \"TGL_DAFTAR\"='".$tgl_mrs."' limit 1");
		if ($qcek->getNumRows() > 0 ) {
		   $qupd = $this->db->query("update m_no_suratkontrol set \"PRINT_COUNTER\"=\"PRINT_COUNTER\"+1,\"LAST_PRINT_BY\"='".session()->get('idp')."',\"PRINT_DATE\"='".date('Y-m-d H:i:s')."'
		    where \"IDXDAFTAR\"='".$idxdaftar."' and \"TGL_DAFTAR\"='".$tgl_mrs."'");
		   	
		} else {
			$qmax = $this->db->query("select MAX(\"NOSURAT\") as maxno from m_no_suratkontrol where date_part('year',\"TGL_DAFTAR\")='".date('Y')."' limit 1");
			$rmax = $qmax->getResultArray();
			
			$nosurat = $rmax[0]['maxno']+1;
			
		   $data_ins = array('IDXDAFTAR'=>$idxdaftar,
		   'TGL_DAFTAR'=>$tgl_mrs,
		   'NOSURAT'=>$nosurat,
		   'PRINT_COUNTER'=>1,
		   'LAST_PRINT_BY'=>session()->get('idp')
		   ); 	
		  $this->db->set('PRINT_DATE',date('Y-m-d H:i:s'));		
		  $this->db->insert('m_no_suratkontrol', $data_ins);
		}
		
		//e: cek no surat			  
    include APPPATH.'Views/inc.header_label.php'; 
		$qcek1 = $this->db->query("select \"NOSURAT\",\"PRINT_COUNTER\" from m_no_suratkontrol where \"IDXDAFTAR\"='".$idxdaftar."' and \"TGL_DAFTAR\"='".$tgl_mrs."' limit 1");
		$rcek = $qcek1->getResultArray();
		$get_nosurat = sprintf("%06d",@$rcek[0]['NOSURAT']);

  
		
		?>
       
        <table width="100%" border="0" class="font12">
         
          <tr>
            <td align="center"><strong><u>SURAT KONTROL</u></strong><br>
NOMOR : RS.WAVA HUSADA/<? echo date('my',strtotime($tgl_mrs)); ?>/<?=$get_nosurat?> </td>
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
                <td width="30%" valign="top">: <?php echo $this->lapp->get_jeniskelamin($rpx[0]['sex']); ?></td>
                <td width="15%" valign="top">No. BPJS</td>
                <td width="30%" valign="top">: <?php if ($rpx[0]['pembayaran']=='Sendiri') {
					$carabayar = 'Bayar Sendiri';
				} else if ($rpx[0]['pembayaran']=='Kerja Sama'){
					if ($rpx[0]['admission']!='') {
						$carabayar = $rpx[0]['admission'];
					} else if($rpx[0]['asuransi']!='') {
						$carabayar = $rpx[0]['asuransi'];
					} else if ($rpx[0]['asuransi']=='' AND $rpx[0]['admission']==''){
						$carabayar =$rpx[0]['instansi'];
					}
				}

                if ($carabayar=='BPJS' OR $carabayar=='COVID') {
                   echo  $carabayar.'(No Kartu:'.$rpx[0]['no_bpjs'].', Kelas:'.$rpx[0]['kelas_bpjs'].')';   
                } else {
                    echo $carabayar;
                }
                ?></td>
              </tr>
              <tr>
                <td width="15%" valign="top">Riwayat Penyakit Sebelumnya</td>
                <td colspan="3" valign="top">: 
				        <?php $qrp = $this->db->query("select b.\"RIWAYAT_PENYAKIT\" from t_diagnosadanterapi a left join t_detail_diagnosadanterapi b on a.\"IDXTERAPI\"=b.\"IDXTERAPI\" where a.\"IDXPASIEN\"='".$idxpasien."' and a.\"IDXDAFTAR\"='".$idxdaftar."' limit 1");
										$rrp = $qrp->getResultArray();
									if ($qrp->getNumRows() > 0 ) :
									 echo $rrp[0]['RIWAYAT_PENYAKIT'];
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
				$qdiag = $this->db->query("select \"ICD_10DOK\" from t_diagnosadanterapi where \"IDXDAFTAR\"='".$idxdaftar."' limit 1");
				if ($qdiag->getNumRows() > 0 ) :
				$rdiag = $qdiag->getResultArray();
				 $getdiag = $this->mrajal->get_icd10($rdiag[0]['ICD_10DOK']);
				 echo  '1. '.$getdiag;
				
				endif;
				
		
				$qdiag1 = $this->db->query("select \"ICD_10DOK2\" from t_diagnosadanterapi where \"IDXDAFTAR\"='".$idxdaftar."' limit 1");
				if ($qdiag1->getNumRows() > 0 ) :
				$rdiag1 = $qdiag1->getResultArray();
				 $getdiag1 = $this->mrajal->get_icd10($rdiag1[0]['ICD_10DOK2']);
				 echo  '<br> &nbsp; 2. '.$getdiag1;
				
				endif;
				
				
				?></td>
              
            </tr>
              <tr>
              <td width="15%" valign="top">Tindakan</td>
               <td valign="top">: <?php
				$qdiag = $this->db->query("select \"ICD_9DOK\" from t_diagnosadanterapi where \"IDXDAFTAR\"='".$idxdaftar."' limit 1");
				if ($qdiag->getNumRows() > 0 ) :
				$rdiag = $qdiag->getResultArray();
				 $getdiag = $this->mrajal->get_icd9($rdiag[0]['ICD_9DOK']);
				 echo  '1. '.$getdiag;
				
				endif;
				
			
				$qdiag1 = $this->db->query("select \"ICD_9DOK2\" from t_diagnosadanterapi where \"IDXDAFTAR\"='".$idxdaftar."' limit 1");
				if ($qdiag1->getNumRows() > 0 ) :
				$rdiag1 = $qdiag1->getResultArray();
				 $getdiag1 = $this->mrajal->get_icd9($rdiag1[0]['ICD_9DOK2']);
				 echo  '<br> &nbsp; 2. '.$getdiag1;
				
				endif;
				
				
			
				$qdiag1 = $this->db->query("select \"ICD_9DOK3\" from t_diagnosadanterapi where \"IDXDAFTAR\"='".$idxdaftar."' limit 1");
				if ($qdiag1->getNumRows() > 0 ) :
				$rdiag1 = $qdiag1->getResultArray();
				 $getdiag1 = $this->mrajal->get_icd9($rdiag1[0]['ICD_9DOK3']);
				 echo  '<br> &nbsp; 3. '.$getdiag1;
				
				endif;
				
				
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
      $qtot1 = $this->mrajal->terapi_obat_racikan1($idxpasien,$idxdaftar,$khash);
      $total1 = $qtot1->getNumRows(); $j=$i;
       if ($total1 > 0) {         
              
        foreach ($qtot1->getResultArray() as $row1 ) { 
		  if ($row1['NAMA_OBAT']!='') :  
      ?>
                <table width="100%" border="1" cellspacing="0" cellpadding="2" class="font11">
                  <tr>
                    <td width="5%"><?=$j?></td>
                    <td width="40%"><? echo nl2br($row1['NAMA_OBAT']);?> <br>
                      <?=$row1['BENTUK_RACIKAN']?></td>
                    <td width="10%"><?=$row1['JUMLAH_HARI']?></td>
                    <td width="10%"><?=$row1['JUMLAH_DOSIS']?></td>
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
			 $qk = $this->db->query("select \"TGL_KONTROL\",\"CREATED_BY\" from t_diagnosadanterapi where \"IDXPASIEN\"='".$idxpasien."' and \"IDXDAFTAR\"='".$idxdaftar."' limit 1");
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
              <td width="5%">1.</td>
              <td>Harap datang sesuai dengan hari dan tanggal yang telah ditentukan</td>
            </tr>
            <tr>
              <td width="5%">2.</td>
              <td>Surat rujukan dari FKTP berlaku selama 1 (satu) bulan, jika masih diperlukan untuk pengobatan di RS, dokter membuat Surat Kontrol maksimal 2 (dua) kali selama 2 (dua) bulan, setelah itu harus minta rujukan baru ke FKTP</td>
            </tr>
            <tr>
              <td width="5%">3.</td>
              <td>Jika tidak ada surat kontrol harus minta rujukan lagi ke FKTP</td>
            </tr>
            <tr>
              <td>4.</td>
              <td>Pasien yang telah dirujuk balik, penanganan terapi dilanjutkan oleh FKTP minimal 3 (tiga) bulan.</td>
            </tr>
          </tbody>
        </table>
        <br>
        <table width="100%" border="0" class="font12">
          <tr>
            <td colspan="2" rowspan="6" valign="bottom" class="font11"><p class="font14"><strong>KONTROL KE : .......... ( ......................... )</strong>
            </p><br><p>&nbsp;</p><em>dicetak oleh <?=$this->session->userdata('user_fullname')?>, cetakan ke <?=$rcek[0]['PRINT_COUNTER']?></em></td>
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