<?php 
use App\Models\Mapp;
use App\Models\Mrajal;
use App\Models\Mreg;
use App\Libraries\Lsimrs;
use App\Libraries\Lapp;
$this->request = \Config\Services::request();
$this->mapp = new Mapp();
$this->mrajal = new Mrajal();
$this->mreg = new Mreg();
$this->simrs = new Lsimrs();
$this->lapp = new Lapp();
$this->db = db_connect();

$idp = trim($this->request->getGet('idp'));
$norawat = trim($this->request->getGet('norawat'));

$q_pasien = $this->mrajal->get_pasien_bykunjungan_1($idp,$norawat);
		foreach ($q_pasien->getResultArray() as $userdata) 	
    $nomr=$userdata['NOMR'];
    $idxdaftar=$userdata['IDXDAFTAR'];
    $idxpasien=$userdata['IDXPASIEN'];
    $kdpoly=$userdata['KDPOLY'];
    $namaklinik=$userdata['namaklinik'];
    $kddokter=$userdata['KDDOKTER'];
    $dpjp = $userdata['DPJP'];
    $tglreg=$userdata['TGLREG'];
    $kdcarabayar = $userdata['IDCARABAYAR'];
    $carabayar = $userdata['carabayar'];
    $kdrujuk = $userdata['KDRUJUK'];
    $namapasien=$userdata['NAMA'];
    $is_baru = $userdata['PASIENBARU'];
    $jenis_kasus = $userdata['JENISKASUS'];	

    $output='';
    $rs = $this->mreg->qbillrajal_status($idp,$norawat,'LUNAS');
    if ($rs->getNumRows() > 0 ) { 


$output.='<html>
<meta http-equiv="Content-Type" content="text/html;charset=utf-8" />
<style type="text/css">

@font-face {
  font-family: "kitfont";
  src: url("'.STATIC_PATH.'fonts/DotMatrixBold.ttf");
}  


body {
  font-family: kitfont, monospace;
  font-size: 13px;
}

.font16 { font-family:kitfont; font-size:16px; color:#000000; }
.font14 { font-family:kitfont; font-size:14px; color:#000000; }
.font12 { font-family:kitfont; font-size:13px; color:#000000; }
.font11 { font-family:kitfont; font-size:11px; color:#000000; }
.font10 { font-family:kitfont; font-size:10px; color:#000000; }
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
$output.='<table width="100%" border="0" class="font12" cellpadding="2" cellspacing="0">
          <tr>
          
            <td align="left" valign="top" class="font12">
			 '.METATITLE.'<br>
		 '.CONTACT_ADDRESS.', Telp. '.CONTACT_PHONE.' 
            email : '.CONTACT_EMAIL.'
			</td>
          </tr>
</table>
       <hr noshade color="#666666">';
$output.='<p class="font12" align="center"><u>REKAP BIAYA RAWAT JALAN</u></p>';
  
  $i=1;
  
       $output.='<table width="100%" border="0" cellspacing="0" cellpadding="2" class="font12">
         <tbody>
           <tr>
             <td width="20%">No RM</td>
             <td>: '.$nomr.'</td>
             <td>Klinik</td>
             <td>: '.$namaklinik.'</td>
           </tr>
           <tr>
             <td width="20%">Nama</td>
             <td>: '.html_decode($namapasien).'</td>
             <td width="20%">Cara Bayar</td>
             <td>: '.$carabayar.'</td>
            <tr>
             <td width="20%">Tgl Registrasi</td>
             <td>: '.dateformatindo($tglreg,8).'</td>
             <td width="20%">Dokter</td>
             <td>: ';  
             if (trim($dpjp)=='') { $output.=$this->simrs->get_nama_karyawan($kddokter); } else { $output.=$this->simrs->get_nama_karyawan($dpjp); }
           $output.='</td></tr>
         </tbody>
       </table>';

     $output.='<div class="font12" align="right" style="margin-right:10px;">NO TRANSAKSI : '.$norawat.'</div>
<table id="data" class="font12" cellspacing="1" cellpadding="3" width="98%" align="center">
       
          <tr class="border_bottom">
             <td width="3%">NO </td>
             <td width="10%">Tanggal</td>
            <td width="50%">Nama Jasa</td>
            <td width="5%">Qty</td>
            <td width="10%" align="center">Total(Rp)</td>
           <!--  <td width="10%">Keringanan (Rp)</td> -->
            <td width="10%" align="center">Status Bayar</td>
          </tr>
       
        <tbody>';
       
		   $subtotal = 0; $total_biaya = $total_keringanan = 0;$total_bayar=0; $total_obat=0;
         foreach ($rs->getResultArray() as $row) {
			 $subtotal = $row['TARIFRS']*$row['QTY'];
			 $keringanan = $row['KERINGANAN'];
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
            <td>'.$i.'</td>
            <td>'.date_empty_1970(dateformatindo($row['CREATED_DATE'],92)).'</td>  
            <td>'.$nama_jasa.'</td>
            <td>'.$row['QTY'].' X</td>
            <td align="right">'.numformat($subtotal).'</td>
             <!-- <td align="right">'.numformat($keringanan).'</td> -->
          <td align="center">';
         $output.=$row['STATUS'];
		  
          $output.='</a></td>
                   
          </tr>';
         $i++; 
		 
		$qb = $this->db->query("select * from t_billing where NORAWAT='".$norawat."' limit 1"); 
  $rb = $qb->getRow();
  if (trim($rb->BAYAR_ADMIN_BANK_RAJAL)!=='') {
    $biaya_admin_bank = $rb->BAYAR_ADMIN_BANK_RAJAL;
   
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


  

$total_retur = 0; $total_obat = 0; $total_bmhp = 0;
   $qs = $this->mreg->qobat_apotik($idxpasien,$idxdaftar);
   if ($qs->getNumRows() > 0 ) {
    foreach ($qs->getResultArray() as $rs) {
      $total_obat = $total_obat + $rs['TOTAL'];
    }
   }
   $bmhp = $this->mreg->qobat_apotik_2($idxpasien,$idxdaftar);
   if ($bmhp->getNumRows() > 0 ) {
    foreach ($bmhp->getResultArray() as $rbmhp) {
      $total_bmhp = $total_bmhp + $rbmhp['TOTAL'];
    }
   }
   $total_obat = $total_obat + $total_bmhp;

		 $total_biaya = $total_biaya + $subtotal;
		 $total_keringanan = $total_keringanan + $keringanan;
		 $total_bayar = ($total_biaya - $total_keringanan) + $total_obat + $biaya_admin_bank;
		 }
          
     $output.=' </tbody>
    </table>
    <br>';
$output.='<table width="100%" border="0" cellspacing="0" cellpadding="2" class="font12">
  <tbody>
    <tr>
      <td width="20%">&nbsp;</td>
      <td width="15%">Jumlah (Rp)</td>
      <td>Terbilang</td>
    </tr>
    <tr>
      <td width="20%">Total Biaya</td>
      <td width="15%">
        '.numformat($total_biaya).'
      </td>
      <td><em>'.Terbilang($total_biaya).' rupiah</em></td>
    </tr>';
   $output.='<tr>
      <td width="20%">Total Keringanan</td>
      <td width="15%">
        '.numformat($total_keringanan).'
      </td>
      <td><em>';
	 
	  if ($total_keringanan!=0) :
	  
	  $output.=Terbilang($total_keringanan). ' rupiah'; 
	  endif;
	  
	  $output.='</em></td>
    </tr>';
     $output.='<tr>
      <td width="20%">Total Biaya Obat dan Alkes</td>
      <td width="15%">
        '.numformat($total_obat).'
      </td>
      <td><em>';
	 
	  if ($total_obat!=0) :
	  
	  $output.=Terbilang($total_obat). ' rupiah'; 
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
    
$output.='<table width="100%" border="0" cellspacing="0" cellpadding="2" class="font12">
<tr>
<td width="30%">
'.KOTARS.', '.dateformatindo(datenow(),92).'<br>
Administrasi Keuangan<br>';
if  ($kdcarabayar == '2') {
$output.=$this->simrs->dsp_ttd_small(686).'<br>('.$this->simrs->get_nama_karyawan(686).')';
} else {
  $idp = session()->get('idp');
  $output.=$this->simrs->dsp_ttd_small($idp).'<br>('.$this->simrs->get_nama_karyawan($idp).')';
}
$output.='
</td>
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
TOTALKERINGANAN='".$total_keringanan."',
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
 }
else {
$output.='Belum ada Transaksi yang Lunas';
}

echo $output;


?>