<?php
use App\Models\Mreg;
use App\Libraries\Lsimrs;
$this->request = \Config\Services::request();
$this->mreg = new Mreg();
$this->simrs = new Lsimrs();
$this->db = db_connect();
$id = trim($this->request->getGet('idbill'));
$notrx = trim($this->request->getGet('notrx'));

if (!$this->request->getGet('idbill')) {  exit(); } 
    $id = enc_dec(2, $this->request->getGet('idbill'));
    $q = $this->mreg->qbill_lainnya($id);
    if ($q->getNumRows() == 0) { exit(); }
    $row = $q->getResult('array');
    $id = $row[0]['ID'];
    $petugas_kasir = $row[0]['IDPETUGAS'];
    $NAMA = $row[0]['NAMA'];
    $ALAMAT = $row[0]['ALAMAT'];
    $TELP = $row[0]['TELP'];
    $NOTRX = $row[0]['NOTRX'];
    $TGL = date_empty_1970(dateformatindo($row[0]['TGLBAYAR'],92));
    $BAYAR_DENGAN_CARA = trim($row[0]['BAYAR_DENGAN_CARA']);
    $TOTTARIFRS = $row[0]['TOTTARIFRS'];
    $JMLBAYAR = $row[0]['JMLBAYAR'];
    $JUMLAH_UANG_PASIEN = $row[0]['JUMLAH_UANG_PASIEN'];
    $JUMLAH_UANG_KEMBALIAN = $row[0]['JUMLAH_UANG_KEMBALIAN'];
    $BAYAR_NAMA_BANK = $row[0]['BAYAR_NAMA_BANK'];
    $BAYAR_NO_KARTU = $row[0]['BAYAR_NO_KARTU'];
    $BAYAR_ADMIN_BANK = $row[0]['BAYAR_ADMIN_BANK'];
    $CATATAN = $row[0]['CATATAN'];
    $CREATED_BY = $row[0]['CREATED_BY'];
    $CREATED_DATE = $row[0]['CREATED_DATE'];
    $CATATAN = $row[0]['CATATAN'];
    $STATUS = $row[0]['STATUS'];
    $PRINT_COUNTER = $row[0]['PRINT_COUNTER'];

$output='';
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
$output.='<p class="font12" align="center"><u>NOTA PENJUALAN</u></p>';
  
  $i=1;
  
       $output.='<table width="100%" border="0" cellspacing="0" cellpadding="2" class="font12">
         <tbody>
           <tr>
             <td width="25%">Tgl Bayar : <br>'.dateformatindo($TGL,92).'</td>
             <td width="25%">Nama : <br>'.$NAMA.'</td>
             <td width="25%">Alamat : <br>'.$ALAMAT.'</td>
             <td width="25%">Telp : <br>'.$TELP.'</td>
           </tr>
         
         </tbody>
       </table>';



     $output.='<div class="font12" align="right" style="margin-right:10px;">NO TRANSAKSI : '.$NOTRX.'</div>

    <br>';
$qdetail = $this->mreg->qbill_lainnya_detail($NOTRX); 
       if ($qdetail->getNumRows() > 0) {
    
        $output.='<table width="100%" border="0" cellspacing="1" cellpadding="3" class="font12">                                  
        <thead>
        <tr class="bg-gradient-lightblue">
      
        <th width="40%">Nama Jasa</th>
        <th width="10%">Qty</th>
        <th width="10%">Tarif</th>
        <th width="10%">Subtotal</th>

        </tr>
        </thead>

        <tbody>';
        $subtotal=0; $total = 0; foreach($qdetail->getResultArray() as $rdata) {  
            $subtotal = ($rdata['TARIFRS'] * $rdata['QTY']);
            $total = $total + $subtotal;
          
        $output.='<tr>
            
            <td>'.@$rdata['NAMA_TARIF'] .'</td>
            <td align="center">'.@$rdata['QTY'] .'</td>
            <td align="right">'.numformat(@$rdata['TARIFRS']).'</td>
            <td align="right">'.numformat($subtotal,2).'</td>
        </tr>';
         } 
       $output.='</tbody>
       
        </table><br>';
        }     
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
        '.numformat($total).'
      </td>
      <td><em>'.Terbilang($total).' rupiah</em></td>
    </tr>';
  
   if ($BAYAR_ADMIN_BANK!=0) :
	  
    $output.='<tr>
      <td width="20%">Admin Bank</td>
      <td width="15%">
        '.numformat($BAYAR_ADMIN_BANK).'
      </td>
      <td><em>';
	 
	  
	  $output.=Terbilang($BAYAR_ADMIN_BANK). ' rupiah'; 
	 
	  
	  $output.='</em></td>
    </tr>'; endif;
   $total_bayar = 0;
   
   $total_bayar = $total + $BAYAR_ADMIN_BANK;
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
'.KOTARS.', '.dateformatindo($TGL,71).'<br>
Petugas<br>';

 
  $output.=$this->simrs->dsp_ttd_small($petugas_kasir).'<br>('.$this->simrs->get_nama_karyawan($petugas_kasir).')';
$print_counter = $PRINT_COUNTER + 1;
$output.='
</td>
<td width="40%">
Metode Pembayaran <br>
'.@$BAYAR_DENGAN_CARA.'

<p>Cetakan Ke-'.@$print_counter.'</p>
<td>
<td width="30%">



<td>
</tr>
</table>';

$this->db->table('t_billing_lain')->where('ID', $id)->update(array('PRINT_DATE' => datenow(),'PRINT_COUNTER' => $print_counter,'PRINT_BY' => session()->get('idp')));


$output.='</page> 
</body>
</html>';


echo $output;


?>