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
      $tgllahir = $rpx[0]['TGLLAHIR'];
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
      
			
			$qdiag = $this->mrajal->asmedis_1($idxpasien,$idxdaftar,$kdpoly);
			$rdiag = $qdiag->getResultArray();
			$tb = $rdiag[0]['TINGGI_BADAN'];
			$bb =  $rdiag[0]['BERAT_BADAN'];
      $diagnosa_medis1 =  $rdiag[0]['DIAGNOSA_MEDIS'];
      $icd_code1 =  $rdiag[0]['ICD_10DOK'];
      $dpjp_ranap =  $rdiag[0]['DPJP_RANAP'];
			$created_by =  $rdiag[0]['CREATED_BY'];
			$tgl_asesmen = 	dateformatindo($rdiag[0]['TANGGAL'],71);

			
    } else {
      return redirect()->to(base_url('rawatjalan'));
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

		//s: cek nomer surat
   $lastprint_by = (session()->get('idp')!='') ? session()->get('idp') : '1';
		$qcek = $this->db->query("select * from m_no_suratpengantar_ranap where IDXDAFTAR='".$idxdaftar."' and DATE_FORMAT(TGL_DAFTAR, '%Y-%m-%d')='".dateformatindo($tgl_mrs,6)."' limit 1");
		if ($qcek->getNumRows() > 0 ) {
		   $qupd = $this->db->query("update m_no_suratpengantar_ranap set PRINT_COUNTER=PRINT_COUNTER+1,LAST_PRINT_BY='".$lastprint_by."',PRINT_DATE='".datenow()."'
		    where IDXDAFTAR='".$idxdaftar."' and DATE_FORMAT(TGL_DAFTAR, '%Y-%m-%d')='".dateformatindo($tgl_mrs,6)."'");
		   	
		} else {
			$qmax = $this->db->query("select MAX(NOSURAT) as maxno from m_no_suratpengantar_ranap where DATE_FORMAT(TGL_DAFTAR, '%Y-%m')='".date('Y-m')."' limit 1");
			$rmax = $qmax->getResultArray();
			
			$nosurat = $rmax[0]['maxno']+1;
			
		   $data_ins = array('IDXDAFTAR'=>$idxdaftar,
		   'TGL_DAFTAR'=>$tgl_mrs,
		   'NOSURAT'=>$nosurat,
		   'PRINT_COUNTER'=>1,
		   'LAST_PRINT_BY'=>$lastprint_by
		   ); 	
      
       $data_ins += array('PRINT_DATE'=>datenow());
      $builder = $this->db->table('m_no_suratpengantar_ranap');
      $builder->insert($data_ins);
		}
		
		//e: cek no surat			  
    include APPPATH.'Views/inc.header_label.php'; 
		$qcek1 = $this->db->query("select NOSURAT,PRINT_COUNTER from m_no_suratpengantar_ranap where IDXDAFTAR='".$idxdaftar."' and DATE_FORMAT(TGL_DAFTAR, '%Y-%m-%d')='".dateformatindo($tgl_mrs,6)."' limit 1");
		$rcek = $qcek1->getResultArray();
		$get_nosurat = sprintf("%06d",@$rcek[0]['NOSURAT']);
		
		?>
       
        <table width="100%" border="0" class="font12">
         
          <tr>
            <td align="center"><strong><u>SURAT PENGANTAR RAWAT INAP</u></strong><br>
NOMOR : RS. KB HASTA HUSADA/<?php echo date('ym',strtotime($tgl_mrs)); ?>/<?=$get_nosurat?> </td>
          </tr>
          <tr>
            <td>&nbsp;</td>
          </tr>
          
          <tr>
            <td><table width="100%"  border="1" cellpadding="2" cellspacing="0">
              <tbody>
                <tr>
                  <td width="20%">Tanggal</td>
                  <td><?=$tgl_asesmen?></td>
                </tr>
                <tr>
                  <td colspan="2"><u>Pengirim</u></td>
                </tr>
                <tr>
                  <td>Dokter</td>
                  <td><?=$this->simrs->get_nama_karyawan(@$created_by)?></td>
                </tr>
                <tr>
                  <td>Unit</td>
                  <td><?=$nama_kamar?></td>
                </tr>
                <tr>
                  <td colspan="2">Mohon rawat inap pasien :</td>
                </tr>
                <tr>
                  <td>No. Rekam Medik</td>
                  <td><?=$nomr?></td>
                </tr>
                <tr>
                  <td>Nama Pasien</td>
                  <td><?=$namapx?></td>
                </tr>
                <tr>
                  <td>Tanggal Lahir</td>
                  <td><?=$tgllahir?></td>
                </tr>
                <tr>
                  <td>Diagnosa</td>
                  <td><?php
                   $icd10_name1 = $icd10_name1_1 = '';
            
                   $qicd10 = $this->mapp->get_icd10_1($icd_code1);
     
                   foreach ( $qicd10->getResultArray() as $ricd10 );
                   if ( $qicd10->getNumRows() > 0 ) {
                     $icd10_code1 = $ricd10[ 'KODE' ];
                     $icd10_name1 = $ricd10[ 'JENIS_PENYAKIT' ];
                     $icd10_name1_1 = $ricd10[ 'KODE' ] . ' - ' . $ricd10[ 'JENIS_PENYAKIT' ];
                   }

                   echo $diagnosa_medis1.' '.$icd10_name1_1;
                  ?></td>
                </tr>
                <tr>
                  <td>DPJP</td>
                  <td><?php if ($dpjp_ranap!='') { echo $this->simrs->get_nama_karyawan($dpjp_ranap); } ?></td>
                </tr>
                <tr>
                  <td>Cara Bayar</td>
                  <td><?=$carabayar?></td>
                </tr>
                <tr>
                  <td>Disarankan ke ruang</td>
                  <td><?php
                   $qt = $this->db->query("select a.NOTT_TUJUAN,b.NAMA as nama_kamar from t_transfer_internal a 
left join m_ruang b on a.IDRUANG_TUJUAN=b.ID
where a.IDXDAFTAR='".$idxdaftar."' AND a.JENIS_LAYANAN IN ('2','3') and a.STATUSID=1 limit 1");
                   if ($qt->getNumRows() > 0) {
                    foreach ($qt->getResultArray() as $rtr);

                   $nama_ruang_tujuan = $rtr['nama_kamar'].' / '.$rtr['NOTT_TUJUAN'];
                   } else {
                    $nama_ruang_tujuan = '';
                   }
                  echo $nama_ruang_tujuan;
                  ?></td>
                </tr>
               
              </tbody>
            </table></td>
          </tr>
         
        </table>
        </table>
        <br>
        <table width="100%" border="0" class="font12">
          <tr>
            <td colspan="2" rowspan="6" valign="bottom" align="left" class="font11">
            &nbsp; &nbsp; ID PASIEN <br><img alt="<?=$idxpasien?>" src="<?=base_url()?>cetak/cetak_barcode?codetype=Code39&size=50&text=<?=$idxpasien?>" width="150"/>  
            <p class="font14">&nbsp;</p><br><p>&nbsp;</p><em>dicetak oleh <?=session()->get('nama')?>, cetakan ke <?=$rcek[0]['PRINT_COUNTER']?></em></td>
            <td width="40%" valign="top">Kepanjen, <?php echo dateformatindo($tgl_mrs,2); ?></td>
          </tr>
          <tr>
            <td width="40%" valign="top">Dokter Pemeriksa</td>
          </tr>
          <tr>
            <td width="40%" valign="top"><?php
  						echo $this->simrs->dsp_ttd_large(@$created_by);
  ?></td>
          </tr>
       
          <tr>
            <td width="40%" valign="top">( <?=$this->simrs->get_nama_karyawan(@$created_by)?> )</td>
          </tr>
       
        </table>

</body>
</html>