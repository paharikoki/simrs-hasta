<?php 
use App\Models\Mapp;
use App\Models\Mrajal;
use App\Models\Mranap;
use App\Models\Mreg;
use App\Libraries\Lsimrs;
use App\Libraries\Lapp;
$this->request = \Config\Services::request();
$this->mapp = new Mapp();
$this->mrajal = new Mrajal();
$this->mranap = new Mranap();
$this->mreg = new Mreg();
$this->simrs = new Lsimrs();
$this->lapp = new Lapp();
$this->db = db_connect();

$idp = trim($this->request->getGet('idp'));
$norawat = trim($this->request->getGet('norawat'));

$q_pasien = $this->mranap->get_pasien_ranap_2($idp,$norawat);
		foreach ($q_pasien->getResultArray() as $rpx);
        $ida = $rpx['ID_ADMISSION'];
        $idxdaftar = $rpx['IDXDAFTAR'];
        $idxpasien =  $rpx['IDXPASIEN'];
        $namapx = $rpx['namapasien'];
        $title = $rpx['TITLE'];
        $norawat = $rpx['NORAWAT'];
        $nomr= $rpx['NOMR'];
        $umur_th = $rpx['UMUR'];
        $umur_th_only = trim(substr($umur_th, 0, 3));
        $kdrujuk = $rpx['KDRUJUK'];
		    $kdpoly = $idkamar  = $rpx['IDRUANG'];
        $dpjp =  $rpx['DOKTERPJ'];
		    $namakamar =  $rpx['namakamar'];
        $nott = $rpx['NOTT'];
        $kelaskamar = $rpx['kelaskamar'];
        $idcarabayar = $kdcarabayar = $rpx['KDCARABAYAR'];
        $carabayar =  $rpx['carabayar'];
        $nokartu = $rpx['NOKARTU'];
        $kunjungan = ($rpx['PASIENBARU']=='1')?'Baru':'Lama';
        $idkelompok_pasien =  $rpx['IDKELOMPOK_PASIEN'];
        $cara_masuk = $rpx['KDRUJUK'];
        $kelas = $rpx['KELAS_RAWAT'];
        $tgl_masukrs_awal = $rpx['TGL_MASUKRS_AWAL'];
        $tgl_masukrs = $rpx['TGL_MASUKRS'];
        $tgl_keluarrs = $rpx['TGL_KELUARRS'];
        $titipan = $rpx['IS_TITIPAN'];
        $kelas_asal = $rpx['KELAS_ASAL'];
        $alamat = $rpx['ALAMAT'];
        $idkecamatan = $rpx['IDKECAMATAN'];
        $status_masuk = $rpx['statusmasuk'];
        $status_keluar = $rpx['statuskeluar'];

    $output='';
    $rs_cek = $this->mreg->qbillrajal_status($idp,$norawat,'LUNAS');
    // if ($rs_cek->getNumRows() > 0 ) { 


$output.='<html>
<meta http-equiv="Content-Type" content="text/html;charset=utf-8" />
<style type="text/css">
.font12 { font-family:Arial, Helvetica, sans-serif; font-size:16px; color:#000000; }
.font14 { font-family:Arial, Helvetica, sans-serif; font-size:14px; color:#000000; }
.font12 { font-family:Arial, Helvetica, sans-serif; font-size:12px; color:#000000; }
.font11 { font-family:Arial, Helvetica, sans-serif; font-size:11px; color:#000000; }
.font10 { font-family:Arial, Helvetica, sans-serif; font-size:10px; color:#000000; }
table {
    border-collapse: collapse;
}

.border_bottom { border-bottom:1px solid #000; }
';

/*page[size="A4"] {
  background: white;
  width: 10cm;
  height: 21cm;
  display: block;
  margin: 0 auto;
  margin-bottom: 0.5cm;
  /*box-shadow: 0 0 0.5cm rgba(0,0,0,0.5);
}
@media print {
  body, page[size="A4"] {
    margin: 2px;
    box-shadow: 0;
  }
}*/
$output.='@page {
    margin-top: 10px;
	margin-left: 7px;
	margin-right: 7px;
	margin-bottom: 10px;
}
</style>';


$output.='<script type="text/javascript">
var lama = 100000;
t = null;
function Tutup(){
window.print();
t = setTimeout("self.close()",lama);
}

</script>
<body OnLoad="Tutup()">';
?>
<!-- <body> -->
<?php
$output.='<page size="A4">';
$output.='<table width="100%" border="0" class="font10" cellpadding="2" cellspacing="0">
          <tr>
            <td width="10%" align="center" valign="top"> <img src="'.UPLOAD_URL.'images/logo/'.LOGO_BESAR.'" height="60"></td>
            <td align="left" valign="top" class="font10">
			 <strong>'.METATITLE.'</strong><br>
		 '.CONTACT_ADDRESS.'<br> Telp. '.CONTACT_PHONE.' <br>
            email : '.CONTACT_EMAIL.'
			</td>
          </tr>
</table>
       <hr noshade color="#666666">';
$output.='<p class="font12" align="center"><strong><u>REKAP BIAYA RAWAT INAP</u></strong></p>';
  
  $i=1;
  if ($idcarabayar=='2') {
    $no_kartu = ' ('.$nokartu.')';
  } else {
    $no_kartu = '';
  }
       $output.='<table width="100%" border="0" cellspacing="0" cellpadding="2" class="font10">
         <tbody>
           <tr>
             <td width="20%">No RM</td>
             <td>: '.$nomr.'</td>
             <td>Ruang / No TT</td>
             <td>: '.$namakamar.' / '.$nott.'</td>
           </tr>
           <tr>
             <td width="20%">Nama</td>
             <td>: '.$title.' '.html_decode($namapx).'</td>
             <td width="20%">Tgl Masuk RS</td>
             <td>: '.dateformatindo($tgl_masukrs_awal).' s/d '.date_empty_1970(dateformatindo($tgl_keluarrs)).'</td>
           </tr>
           <tr>
             <td width="20%">Cara Bayar</td>
             <td>: '.$carabayar.' '.$no_kartu.'</td>
             <td width="20%">DPJP</td>
             <td>: '.$this->simrs->get_nama_karyawan($dpjp).'</td>
           </tr>
         </tbody>
       </table>';



     $output.='<div class="font10" align="right" style="margin-right:10px;">NO TRANSAKSI : <strong>'.$norawat.'</strong></div> <!-- s : billing list -->';

 

		  $subtotal = 0; $total_biaya = $total_keringanan = 0;$total_bayar=0;$total_deposit=0;
		  $total_akomodasi = $total_visite = $total_lab = $total_rad =  $total_lain = 0;
		  $keringanan_akomodasi = $keringanan_visite = $keringanan_lab = $keringanan_rad = $keringanan_elm = $keringanan_lain = $total_jmlhari = 0;
		  
		  $total_keringanan_akomodasi = $total_keringanan_visite = $total_keringanan_lab = $total_keringanan_rad =  $total_keringanan_lain = 0;
		  
		$total_biaya_all = $total_keringanan_all =0;
    $i=1;
    $rs = $this->mreg->qbillrajal_1($idxpasien,$norawat);
       $subtotal_rj = 0; $total_biaya_rj = $keringanan_rj = $total_keringanan_rj = 0;$total_bayar_rj=0;
   if ($rs->getNumRows() > 0 ) :
    $output.='<!-- s: billing rawat jalan -->
		 <div class="font11"><strong>Biaya Rawat Jalan</strong></div>';
  
      

 $output.='<table id="data" class="font11" cellspacing="0" cellpadding="2" border="1" width="100%" align="center">
       <thead>
        <tr style="background-color:#eaeaea;">
          <th width="3%">No.</th>
             <th width="5%">Tanggal</th>
            <th width="30%">Nama Jasa</th>
            <th width="10%">Tarif(Rp)</th>
            <th width="5%">Qty</th>
            <th width="10%">Total(Rp)</th>
        </tr>
       </thead> 
       <tbody>';
   
   
      foreach ($rs->getResultArray() as $row) {
      $subtotal_rj = $row['harga']*$row['QTY'];
      $keringanan_rj = $row['KERINGANAN'];
       if ($row['ID_KELOMPOK']==28) {
        if ($row['KDDOKTER']=='' OR $row['KDDOKTER']==0) {
        
          $qdok = $this->db->query("select KDDOKTER,DPJP from t_pendaftaran where IDXDAFTAR='".$row['IDXDAFTAR']."' order by IDXDAFTAR ASC limit 1");
          $rdok = $qdok->getRowArray();
          $nama_dokter = (trim(@$rdok['DPJP']) == '') ? $this->simrs->get_nama_karyawan($rdok['KDDOKTER']) :  $this->simrs->get_nama_karyawan($rdok['DPJP']);
         } else {
          $nama_dokter = $this->simrs->get_nama_karyawan($row['KDDOKTER']);
        }
        $nama_jasa = $row['nama_jasa'].' <br>('.@$nama_dokter.')';
      } else {
        $nama_jasa = $row['nama_jasa'];
      }
  
      $output.='<tr>
        <td width="3%">'.$i.'</td>
        <td width="3%">'.date_empty_1970(dateformatindo($row['CREATED_DATE'],92)).'</td>  
        <td width="20%">'.$nama_jasa.'</td>
        <td width="10%" align="right">'.numformat($row['harga']).'</td>
        <td width="7%">'.$row['QTY'].'</td>
        <td width="10%" align="right">'.numformat($subtotal_rj).'</td>
        </tr>';
      $i++; 
    $total_biaya_rj = $total_biaya_rj + $subtotal_rj;
    $total_keringanan_rj = $total_keringanan_rj + $keringanan_rj;
    $total_bayar_rj = $total_biaya_rj - $total_keringanan_rj;
    }
    
        
        $output.='<tr>
          <td width="3%"></td>
          <td width="5%"></td>
          <td width="30%"><strong>Sub Total</strong></td>
          <td width="10%"></td>
          <td width="5%"></td>
          <td width="10%" align="right">'.numformat($total_bayar_rj).'</td>
        </tr>
       </tbody>
   </table>
   <br>
       ';
		endif;
     $rs = $this->mreg->qbillranap_akomodasi($idxpasien,$norawat);
		
		  if ($rs->getNumRows() > 0 ) :
		
    $output.='<!-- e: billing ranap akomodasi --><div class="font11"><strong>Akomodasi Rawat Inap</strong></div>
    <table id="data" class="font11" cellspacing="0" cellpadding="2" border="1" width="100%" align="center">
        <thead>
          <tr style="background-color:#eaeaea;">
             <th width="3%"> No.</th>
             <th width="5%">Tanggal</th>
            <th width="30%">Nama Jasa</th>
            <th width="10%">Tgl Masuk</th>
            <th width="10%">Tgl Keluar</th>
            <th width="10%">Tarif(Rp)</th>
            <th width="5%">Lama Rawat</th>
            <th width="10%">Total(Rp)</th>
           </tr>
        </thead> 
        <tbody>';
       foreach ($rs->getResultArray() as $row) {
    		$total_deposit = $row['DEPOSIT'];	 
			$qhis = $this->mranap->get_hisranap($row['IDHISRANAP']);
			$rhis = $qhis->getResultArray();
			
			
			 if (@$rhis[0]['TGL_KELUARRS']!='' && @$rhis[0]['TGL_KELUARRS']!='0000-00-00 00:00:00' ) {
			    $tgl_keluar1 = $rhis[0]['TGL_KELUARRS']; 
			 } else {
				 $tgl_keluar1 = date('Y-m-d H:i:s');
			 }
			
			/*$jml_hari = $this->lall->date_substact1(date('Y-n-d H:i:s', strtotime($rhis[0]['TGL_MASUKRS'])),$tgl_keluar1,1)+1;*/
			/*$a = datediff_getday($rhis[0]['TGL_MASUKRS'], $tgl_keluar1);
            $jml_hari = ($a<1)?1:$a;*/
		    if ($rs->getNumRows()==$i) {
			$jml_hari = $this->simrs->jmlhari($rhis[0]['TGL_MASUKRS'],$tgl_keluar1,$rhis[0]['KDCARABAYAR']);
			} else {
			//$jml_hari = jmlhari($rhis[0]['TGL_MASUKRS'],$tgl_keluar1,'1');	
			//$jml_hari = datediff_getday(@$rhis[0]['TGL_MASUKRS'], $tgl_keluar1);
       $a = datediff_getday(@$rhis[0]['TGL_MASUKRS'], $tgl_keluar1);
       $jml_hari = ($a<1)?1:$a;
			}
			 $subtotal_akomodasi = $row['harga']*$jml_hari;
			 $keringanan_akomodasi = $row['KERINGANAN'];
        
        $output.='<tr>
                      
            <td width="3%">'.$i.'</td>
            <td width="3%">'.date_empty_1970(dateformatindo($row['CREATED_DATE'],92)).'</td>  
            <td width="20%">'.$row['nama_jasa'].' ( Ruang '.$row['nmruang'].' )</td>
             <td width="10%">'.date('d-m-Y H:i:s', strtotime($rhis[0]['TGL_MASUKRS'])).'</td>
            <td width="10%">'.date('d-m-Y H:i:s', strtotime($tgl_keluar1)).'</td>
            <td width="10%" align="right">'.numformat($row['harga']).'</td>
            <td width="7%">'.$jml_hari.' hari</td>
            <td width="10%" align="right">'.numformat($subtotal_akomodasi).'</td>
                       
          </tr>';

     $i++; 
		 $total_jmlhari = $total_jmlhari + $jml_hari;
		 $total_akomodasi = $total_akomodasi + $subtotal_akomodasi;
		 $total_keringanan_akomodasi = $total_keringanan_akomodasi + $keringanan_akomodasi;
		 }
//        $qtotal_hari = $this->db->query("SELECT 
//     TGL_MASUKRS_AWAL,
//     TGL_KELUARRS,
//     TIMESTAMPDIFF(
//         DAY,
//          TGL_MASUKRS_AWAL,
//         COALESCE(NULLIF(TGL_KELUARRS, '0000-00-00 00:00:00'), NOW())
//     ) + 1 AS SELISIH_HARI
// FROM t_admission where IDXDAFTAR='$idxdaftar' and NORAWAT='$norawat'")->getRowArray();
//  $qtotal_hari = $this->db->query("
//     SELECT
//         TGL_MASUKRS_AWAL,
//         TGL_KELUARRS,
//         CAST(
//             GREATEST(
//                 1,
//                 CEIL(
//                     TIMESTAMPDIFF(
//                         SECOND,
//                         TGL_MASUKRS_AWAL,
//                         COALESCE(NULLIF(TGL_KELUARRS, '0000-00-00 00:00:00'), NOW())
//                     ) / 86400
//                 )
//             ) AS UNSIGNED
//         ) AS SELISIH_HARI
//     FROM t_admission
//     WHERE IDXDAFTAR = '$idxdaftar'
//       AND NORAWAT = '$norawat'
// ")->getRowArray();
$qtotal_hari = $this->db->query("SELECT
    TGL_MASUKRS_AWAL,
    TGL_KELUARRS,
    GREATEST(
        1,
        DATEDIFF(
            DATE(COALESCE(NULLIF(TGL_KELUARRS, '0000-00-00 00:00:00'), NOW())),
            DATE(TGL_MASUKRS_AWAL)
        ) + 1
    ) AS SELISIH_HARI
FROM t_admission
    WHERE IDXDAFTAR = '$idxdaftar'
      AND NORAWAT = '$norawat'
")->getRowArray();

$total_jmlhari1 = (int) $qtotal_hari['SELISIH_HARI'];
     $output.='<tr>
  <td>&nbsp;</td>
  <td>&nbsp;</td>
   <td>&nbsp;</td>
    <td>&nbsp;</td>
  <td><strong>Sub Total</strong></td>
  <td align="right">&nbsp;</td>
  <td>'.$total_jmlhari1.' hari</td>
  <td align="right">'.numformat($total_akomodasi).'</td>

</tr>
        </tbody>
    </table>';
    endif;
    $output.='<br>
     <!-- E: grup akomodasi -->
    <!-- S: grup visite dokter -->
    ';
    $rs = $this->mreg->qbillranap_by_group($idxpasien,$norawat,28);
		
		  if ($rs->getNumRows() > 0 ) :
		  $output.=' <div class="font11"><strong>Visite Dokter</strong></div>
    <table id="data" class="font11" cellspacing="0" cellpadding="2" border="1" width="100%" align="center">
        <thead>
          <tr  style="background-color:#eaeaea;">
             <th width="3%">No.</th>
             <th width="5%">Tanggal</th>
            <th width="30%">Nama Jasa</th>
            <th width="10%">Tarif(Rp)</th>
            <th width="5%">Qty</th>
            <th width="10%">Total(Rp)</th>
                 
           </tr>
        </thead> 
        <tbody>';
        foreach ($rs->getResultArray() as $row) {
			 $subtotal_visite = $row['harga']*$row['QTY'];
			 $keringanan_visite = $row['KERINGANAN'];
			 $dokter = (!empty($row['KDDOKTER']) AND $row['KDDOKTER']!='') ? $this->simrs->get_nama_karyawan($row['KDDOKTER']) : $this->simrs->get_nama_karyawan($row['CREATED_BY']);

        $output.='<tr>
            <td width="3%">'.$i.'</td>
            <td width="3%">'.date_empty_1970(dateformatindo($row['CREATED_DATE'],92)).'</td>  
            <td width="20%">'.$row['nama_jasa'].' <br>('.$dokter.')</td>
            <td width="10%" align="right">'.numformat($row['harga']).'</td>
            <td width="7%">'.$row['QTY'].'</td>
            <td width="10%" align="right">'.numformat($subtotal_visite).'</td>';
                        
         
      $i++; 
		  $total_visite = $total_visite + $subtotal_visite;
		 $total_keringanan_visite = $total_keringanan_visite + $keringanan_visite;
		
		
		 }
        $output.='</tr>
<tr>
  <td>&nbsp;</td>
  <td>&nbsp;</td>
  <td><strong>Sub Total</strong></td>
  <td align="right">&nbsp;</td>
  <td>&nbsp;</td>
  <td align="right">'.numformat($total_visite).'</td>
  
</tr>
        </tbody>
    </table>';
  endif; 
    $output.='<br>
    <!-- E: grup visite dokter -->
   
   <!-- S: grup laboratorium -->';
   
    $rs = $this->mreg->qbillranap_by_group($idxpasien,$norawat,'15,34');
		
		  if ($rs->getNumRows() > 0 ) :
	
    $output.=' <div class="font11"><strong>Laboratorium</strong></div>
    <table id="data" class="font11" cellspacing="0" cellpadding="2" border="1" width="100%" align="center">
        <thead>
          <tr  style="background-color:#eaeaea;">
             <th width="3%"> No.</th>
             <th width="5%">Tanggal</th>
            <th width="30%">Nama Jasa</th>
            <th width="10%">Tarif(Rp)</th>
            <th width="5%">Qty</th>
            <th width="10%">Total(Rp)</th>
          </tr>
        </thead> 
        <tbody>';
       foreach ($rs->getResultArray() as $row) {
			 $subtotal_lab= $row['harga']*$row['QTY'];
			 $keringanan_lab = $row['KERINGANAN'];
			 
      $output.='<tr>
              <td width="3%">'.$i.'</td>
              <td width="3%">'.date_empty_1970(dateformatindo($row['CREATED_DATE'],92)).'</td>  
            <td width="20%">'.$row['nama_jasa'].'</td>
            <td width="10%" align="right">'.numformat($row['harga']).'</td>
            <td width="7%">'.$row['QTY'].'</td>
            <td width="10%" align="right">'.numformat($subtotal_lab).'</td>';
            
           
         
      $i++; 
		  $total_lab = $total_lab + $subtotal_lab;
		 $total_keringanan_lab = $total_keringanan_lab + $keringanan_lab;
		 }
         $output.='</tr>
<tr>
  <td>&nbsp;</td>
  <td>&nbsp;</td>
  <td><strong>Sub Total</strong></td>
  <td align="right">&nbsp;</td>
  <td>&nbsp;</td>
  <td align="right">'.numformat($total_lab).'</td>
 
</tr>
        </tbody>
    </table><br>';
    endif;
    $output.='
    <!-- E: grup laboratorium -->
    
    <!-- S: grup radiologi -->';
   
    $rs = $this->mreg->qbillranap_by_group_1($idxpasien,$norawat,'19,20,21');
		
		  if ($rs->getNumRows() > 0 ) :
		  $output.=' <div class="font11"><strong>Radiologi</strong></div>
    <table id="data" class="font11" cellspacing="0" cellpadding="2" border="1" width="100%" align="center">
        <thead>
          <tr  style="background-color:#eaeaea;">
             <th width="3%">No.</th>
             <th width="5%">Tanggal</th>
            <th width="30%">Nama Jasa</th>
            <th width="10%">Tarif(Rp)</th>
            <th width="5%">Qty</th>
            <th width="10%">Total(Rp)</th>
          </tr>
        </thead> 
        <tbody>';
      foreach ($rs->getResultArray() as $row) {
			 $subtotal_rad = $row['harga']*$row['QTY'];
			 $keringanan_rad = $row['KERINGANAN'];
			 
        
        $output.='<tr>
            <td width="3%">'.$i.'</td>
            <td width="3%">'.date_empty_1970(dateformatindo($row['CREATED_DATE'],92)).'</td>  
            <td width="20%">'.$row['nama_jasa'].'</td>
            <td width="10%" align="right">'.numformat($row['harga']).'</td>
            <td width="7%">'.$row['QTY'].'</td>
            <td width="10%" align="right">'.numformat($subtotal_rad).'</td>';
            
         
      $i++; 
		  $total_rad = $total_rad + $subtotal_rad;
		 $total_keringanan_rad = $total_keringanan_rad + $keringanan_rad;
		
		
		 }
         $output.='</tr>
<tr>
  <td>&nbsp;</td>
  <td>&nbsp;</td>
  <td><strong>Sub Total</strong></td>
  <td align="right">&nbsp;</td>
  <td>&nbsp;</td>
  <td align="right">'.numformat($total_rad).'</td>

  
</tr>
        </tbody>
    </table><br>';
    endif;
    $output.='
    <!-- E: grup radiologi -->  
    <!-- S: grup lain -lain -->
    ';
    $rs = $this->mreg->qbillranap_by_group_lain($idxpasien,$norawat,'2,4,15,19,20,21,28,34,35,36,37');
		
		  if ($rs->getNumRows() > 0 ) :
		 $output.=' <div class="font11"><strong>Lainnya</strong></div>
    <table id="data" class="font11" cellspacing="0" cellpadding="2" border="1" width="100%" align="center">
        <thead>
          <tr  style="background-color:#eaeaea;">
             <th width="3%">No.</th>
             <th width="5%">Tanggal</th>
            <th width="30%">Nama Jasa</th>
            <th width="10%">Tarif(Rp)</th>
            <th width="5%">Qty</th>
            <th width="10%">Total(Rp)</th>
           </tr>
        </thead> 
        <tbody>';
       foreach ($rs->getResultArray() as $row) {
			 $subtotal_lain= $row['harga']*$row['QTY'];
			 $keringanan_lain = $row['KERINGANAN'];
			$output.='<tr>
                      
            <td width="3%">'.$i.'</label></td>
            <td width="3%">'.date_empty_1970(dateformatindo($row['CREATED_DATE'],92)).'</td>  
            <td width="20%">'.$row['nama_jasa'].'</td>
            <td width="10%" align="right">'.numformat($row['harga']).'</td>
            <td width="7%">'.$row['QTY'].'</td>
            <td width="10%" align="right">'.numformat($subtotal_lain).'</td>';
            
          
         
     $i++; 
		  $total_lain = $total_lain + $subtotal_lain;
		 $total_keringanan_lain = $total_keringanan_lain + $keringanan_lain;
		
		 }
         $output.='</tr>
<tr>
  <td>&nbsp;</td>
  <td>&nbsp;</td>
  <td><strong>Sub Total</strong></td>
  <td align="right">&nbsp;</td>
  <td>&nbsp;</td>
  <td align="right">'.numformat($total_lain).'</td>
 
</tr>
        </tbody>
    </table>
     <br>';
    endif;
    
    $output.='<!-- E: grup lain lain --> 
  
    <!-- S: DAFTAR PEMBERIAN OBAT -->';

  $total_obat_all =0;	$total_obat =0; $total_retur =0;

    $rs = $this->mreg->qobat_apotik_1($idxpasien,$idxdaftar);
  
    if ($rs->getNumRows() > 0 ) {
        $i=1;
 
  $output.= ' <div class="font11"><strong>Daftar Pemberian Obat</strong></div>';
  $output.='<table id="data" class="font11" cellspacing="0" cellpadding="2" border="1" width="100%" align="center">
     <thead>
      <tr style="background-color:#eaeaea;">
     
        <th width="5%">No.</th>
        <th width="10%">Tgl Jual</th>
        <th>Nota</th>
        <th width="15%">Asal Order -> Depo</th>
        <th width="10%">Total(Rp)</th>
        <th width="10%">Total Retur(Rp)</th>
       
      </tr>
      </thead>';  
  foreach ($rs->getResultArray()  as $rnota ) {

        
        $total_obat = $total_obat + $rnota['TOTAL'];
        $total_retur = $total_retur + $rnota['TOTAL_RETUR'];
    
      $output.='<tr>
        <td width="5%">
        '.$i.'
       </td>
        <td width="10%">
          '.dateformatindo($rnota['CREATED_DATE'],92).'
        </td>
        <td>
          '.$rnota['NOTRX_PENJUALAN'].'
        </td>
        <td width="15%">';
        if ($rnota['JENIS_RAWAT']=='4') {
          $qr = $this->mapp->qkamarkelas($rnota['IDRUANG'])->getRowArray();
          $output.= @$qr['NAMA'].' / '.@$rnota['NOTT'];
        } else {
          $qr = $this->mapp->qpoly($rnota['IDRUANG'])->getRowArray();
          $output.= @$qr['NAMA'];
        }
        $output.=' -> '.$rnota['namadepo'].'</td>
        <td width="10%" align="right">
        '.numformat($rnota['TOTAL']).'
       </td>
        <td align="right">
          '.numformat($rnota['TOTAL_RETUR']).'
      </td>
     
      </tr>
      <tr>
        <td width="5%">&nbsp;</td>
        <td colspan="5"><table id="data" class="font11" cellspacing="0" cellpadding="2" border="1" width="100%" align="center">
          <tbody>
          <tr>
            <td width="5%" align="center"><strong>No</strong></td>
            <td align="center"><strong>Nama Obat</strong></td>
            <td align="center" width="5%"><strong>Jumlah </strong></td>
            <td align="center"  width="10%"><strong>Harga</strong></td>
            <td align="center" width="10%"><strong>Subtotal</strong></td>
            <td align="center" width="25%"><strong>Nama Dokter</strong></td>
          </tr>';
       
          $qdetobat = $this->mreg->get_detail_obat_apotik($rnota['ID']);
          $j=1;
          foreach ($qdetobat->getResultArray() as $rdet) :
          $nama_dokter = (trim($rnota['KODE_DOKTER'])!='') ? $this->simrs->get_nama_karyawan($rnota['KODE_DOKTER']) : '';
          $output.='<tr>
            <td width="5%">'.$j.'</td>
            <td>'.$rdet['NAMA_OBAT'].'</td>
            <td align="right">'.number_format($rdet['JUMLAH'],2,',','.').'</td>
            <td align="right">'.numformat($rdet['HARGA']).'</td>
            <td align="right">'.numformat($rdet['TOTAL']).'</td>
            <td>'.$nama_dokter.'</td>
          </tr>';
          $j++;  endforeach; 
        $output.='</tbody>
      </table></th>
      </tr>';
      $i++; }
       $output.='<tr>
          <td width="3%">&nbsp;</td>
          <td width="5%">&nbsp;</td>
          <td></td>
          <th width="15%"><strong>Sub Total Pemberian Obat</strong></th>
          <td width="10%" align="right"><strong>
          '.numformat($total_obat).'
          </strong></td>
          <td width="10%" align="right"><strong>
            '.numformat($total_retur).'
          </strong></td>
          
        </tr>
    </table>
 
    <br>  <!-- e: DAFTAR PEMBERIAN OBAT --> <!-- s: DAFTAR BMHP & ALKES -->';
   } 

   $total_bmhp_all =0;	$total_bmhp =0; $total_retur_bmhp =0;

    $rs = $this->mreg->qobat_apotik_2($idxpasien,$idxdaftar);
  
    if ($rs->getNumRows() > 0 ) {
        $i=1;
 
  $output.= ' <div class="font11"><strong>BMHP & Alkes</strong></div>';
  $output.='<table id="data" class="font11" cellspacing="0" cellpadding="2" border="1" width="100%" align="center">
     <thead>
      <tr style="background-color:#eaeaea;">
     
        <th width="5%">No.</th>
        <th width="10%">Tgl Jual</th>
        <th>Nota</th>
        <th width="15%">Asal Order -> Depo</th>
        <th width="10%">Total(Rp)</th>
        <th width="10%">Total Retur(Rp)</th>
       
      </tr>
      </thead>';  
  foreach ($rs->getResultArray()  as $rnota ) {
        
        $total_bmhp = $total_bmhp + $rnota['TOTAL'];
        $total_retur_bmhp = $total_retur_bmhp + $rnota['TOTAL_RETUR'];
    
      $output.='<tr>
        <td width="5%">
        '.$i.'
       </td>
        <td width="10%">
          '.dateformatindo($rnota['CREATED_DATE'],92).'
        </td>
        <td>
          '.$rnota['NOTRX_PENJUALAN'].'
        </td>
        <td width="15%">';
        if ($rnota['JENIS_RAWAT']=='4') {
          $qr = $this->mapp->qkamarkelas($rnota['IDRUANG'])->getRowArray();
          $output.= @$qr['NAMA'].' / '.@$rnota['NOTT'];
        } else {
          $qr = $this->mapp->qpoly($rnota['IDRUANG'])->getRowArray();
          $output.= @$qr['NAMA'];
        }
        $output.=' -> '.$rnota['namadepo'].'</td>
        <td width="10%" align="right">
        '.numformat($rnota['TOTAL']).'
       </td>
        <td align="right">
          '.numformat($rnota['TOTAL_RETUR']).'
      </td>
     
      </tr>
      <tr>
        <td width="5%">&nbsp;</td>
        <td colspan="5"><table id="data" class="font11" cellspacing="0" cellpadding="2" border="1" width="100%" align="center">
          <tbody>
          <tr>
            <td width="5%" align="center"><strong>No</strong></td>
            <td align="center"><strong>Nama Obat</strong></td>
            <td align="center" width="5%"><strong>Jumlah </strong></td>
            <td align="center"  width="10%"><strong>Harga</strong></td>
            <td align="center" width="10%"><strong>Subtotal</strong></td>
            <td align="center" width="25%"><strong>Nama Dokter</strong></td>
          </tr>';
       
          $qdetobat = $this->mreg->get_detail_obat_apotik($rnota['ID']);
          $j=1;
          foreach ($qdetobat->getResultArray() as $rdet) :
          $nama_dokter = (trim($rnota['KODE_DOKTER'])!='') ? $this->simrs->get_nama_karyawan($rnota['KODE_DOKTER']) : '';
          $output.='<tr>
            <td width="5%">'.$j.'</td>
            <td>'.$rdet['NAMA_OBAT'].'</td>
            <td align="right">'.number_format($rdet['JUMLAH'],2,',','.').'</td>
            <td align="right">'.numformat($rdet['HARGA']).'</td>
            <td align="right">'.numformat($rdet['TOTAL']).'</td>
            <td>'.$nama_dokter.'</td>
          </tr>';
          $j++;  endforeach; 
        $output.='</tbody>
      </table></th>
      </tr>';
      $i++; }
       $output.='<tr>
          <td width="3%">&nbsp;</td>
          <td width="5%">&nbsp;</td>
          <td></td>
          <th width="15%"><strong>Sub Total BMHP & Alkes</strong></th>
          <td width="10%" align="right"><strong>
          '.numformat($total_bmhp).'
          </strong></td>
          <td width="10%" align="right"><strong>
            '.numformat($total_retur_bmhp).'
          </strong></td>
          
        
        </tr>
    </table>
 
    <br>';
   } 
   // E: DAFTAR BMHP & ALKES -->
   $qb = $this->db->query("select * from t_billing where NORAWAT='".$norawat."' limit 1"); 
  $rb = $qb->getRow();
  if (trim($rb->BAYAR_ADMIN_BANK_RANAP)!=='') {
    $biaya_admin_bank = $rb->BAYAR_ADMIN_BANK_RANAP;
   
  } else {
    $biaya_admin_bank = 0;
  
  }
  $print_counter = $rb->PRINT_COUNTER+1;
  $khash = enc_dec(1,$norawat.$idxpasien.session()->get('idp').datenow());
  if (trim($rb->KHASH)!=='') {
    $security_code = $rb->KHASH;
  } else {
   $security_code = $khash;
  } 

   
  
  $total_biaya_all = $total_biaya_all +  $total_bayar_rj + $total_akomodasi + $total_visite + $total_lab + $total_rad + $total_lain;
  $total_keringanan_all = $total_keringanan_all + $total_keringanan_akomodasi + $total_keringanan_visite + $total_keringanan_lab+ $total_keringanan_rad+  $total_keringanan_lain;
  //$total_obat_all = $total_obat - $total_retur;
  $total_obat_all = $total_obat + $total_bmhp;
  $total_bayar = ($total_biaya_all+$total_obat_all)- ($total_keringanan_all+$total_deposit) + $biaya_admin_bank;

  // $output.='<p class="font11">
  //   Total Biaya : <strong>Rp. '.numformat($total_biaya_all).'</strong> <em>('.Terbilang($total_biaya_all).' rupiah)</em><br>
  //   Total Uang Titipan Ranap : <strong>Rp. '.numformat($total_deposit).'</strong> <em>('.Terbilang($total_deposit).' rupiah)</em><br>
  //   Total Biaya Obat : <strong>Rp. '.numformat($total_obat_all).'</strong> <em>('.Terbilang($total_obat_all).' rupiah)</em><br>
  //   Total Bayar : <strong>Rp. '.numformat($total_bayar).'</strong> <em>('.Terbilang($total_bayar).' rupiah)</em>
  //    </p>';
    $output.='<table width="100%" border="0" cellspacing="0" cellpadding="2" class="font10">
  <tbody>
    <tr>
      <td width="20%">&nbsp;</td>
      <td width="15%">Jumlah (Rp)</td>
      <td>Terbilang</td>
    </tr>
    <tr>
      <td width="20%">Total Biaya</td>
      <td width="15%">
        '.numformat($total_biaya_all).'
      </td>
      <td><em>'.Terbilang($total_biaya_all).' rupiah</em></td>
    </tr>';
     $output.='<tr>
      <td width="20%">Total Keringanan</td>
      <td width="15%">
        '.numformat($total_keringanan_all).'
      </td>
      <td><em>';
	 
	  if ($total_keringanan_all!=0) :
	  
	  $output.=Terbilang($total_keringanan_all ). ' rupiah'; 
	  endif;
	  
	  $output.='</em></td>
    </tr>';
   $output.='<tr>
      <td width="20%">Total Uang Titipan Ranap</td>
      <td width="15%">
        '.numformat($total_deposit).'
      </td>
      <td><em>';
	 
	  if ($total_deposit!=0) :
	  
	  $output.=Terbilang($total_deposit ). ' rupiah'; 
	  endif;
	  
	  $output.='</em></td>
    </tr>';
     $output.='<tr>
      <td width="20%">Total Biaya Obat, BHMP & Alkes</td>
      <td width="15%">
        '.numformat( $total_obat_all).'
      </td>
      <td><em>';
	 
	  if ($total_obat_all!=0) :
	  
	  $output.=Terbilang( $total_obat_all ). ' rupiah'; 
	  endif;
	  
	  $output.='</em></td>
    </tr>';
    $output.='<tr>
      <td width="20%">Admin Bank</td>
      <td width="15%">
        '.numformat($biaya_admin_bank).'
      </td>
      <td><em>';
	 
	  if ($biaya_admin_bank!=0) :
	  
	  $output.=Terbilang($biaya_admin_bank). ' rupiah'; 
	  endif;
	  
	  $output.='</em></td>
    </tr>';
    $output.='<tr>
      <td width="20%"><strong>Jumlah Bayar</strong></td>
      <td width="15%">
        <strong>'.numformat($total_bayar).'</strong>
      </td>
      <td><strong><em>'.Terbilang($total_bayar).' rupiah</em></strong></td>
    </tr>
  </tbody>
</table><br>';  
$output.='<table width="100%" border="0" cellspacing="0" cellpadding="2" class="font10">
<tr>
<td width="30%">
'.KOTARS.', '.dateformatindo(datenow(),2).'<br>
Administrasi Keuangan<br>';
if  ($idcarabayar == '2') {
$output.=$this->simrs->dsp_ttd_small(686).'<br>('.$this->simrs->get_nama_karyawan(686).')';
} else {
  $idp = session()->get('idp');
  $output.=$this->simrs->dsp_ttd_small($idp).'<br>('.$this->simrs->get_nama_karyawan($idp).')';
}
$output.='</td>
<td width="40%">
Metode Pembayaran <br>
'.@$rb->BAYAR_DENGAN_CARA.'

<p>Cetakan Ke-'.$print_counter.'</p>
<td>
<td width="30%">
Security Code <br>
'.@$security_code.'


<td>
</tr>
</table>';
// update total bayar rajal 
$qupd = $this->db->query("update t_billing set 
TGLBAYAR=curdate(),
JAMBAYAR=curtime(),
JMLBAYAR='".$total_bayar."',
SHIFT=1,
NOBAYAR=NOBAYAR+1,
NORAWAT='".$norawat."',
TOTALKERINGANAN='".$total_keringanan_all."',
TOTTARIFRS='".$total_bayar."',
LUNAS=1,
CARABAYAR='".$kdcarabayar."',
STATUS='SELESAI',
PRINT_COUNTER=PRINT_COUNTER+1,
PRINT_DATE = '".datenow()."',
PRINT_BY = '".session()->get('idp')."',
KHASH = '".$security_code."',
UNIT='".$kdpoly."' where NORAWAT='".$norawat."' and IDXPASIEN='".$idxpasien."'");


$output.='</page> 
</body>
</html>';
//  }
// else {
// $output.='Belum ada Transaksi yang Lunas';
// }

echo $output;


?>