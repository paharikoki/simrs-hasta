<?php 

use App\Libraries\Lsimrs;
$this->request = \Config\Services::request();
$this->simrs = new Lsimrs();
$this->db = db_connect();
$this->dbfarmasi = db_connect('dbfarmasi');
$output='';

$id = trim($this->request->getGet('idbill'));
$qk = $this->dbfarmasi->query("
select a.ID,a.NAMA_PASIEN,a.ALAMAT,a.NOTRX_PENJUALAN,a.TOTAL,a.STATUS,a.IDPENYIAPAN,b.*,c.TGL_PEMBAYARAN,
c.PETUGAS_KASIR,c.BAYAR_DENGAN_CARA,c.BAYAR_NAMA_BANK,c.TOTAL_TAGIHAN,c.ADMIN_BANK,JUMLAH_BAYAR,c.JUMLAH_DUIT_PASIEN,c.JUMLAH_KEMBALIAN 
from v_bill_nonpasien a 
left join t_billing_obat_detail b on a.ID=b.ID_BILLING_OBAT
left join t_bayar_nonpasien c on a.ID=c.IDBILL_OBAT
where a.ID='".$id."' and a.STATUS IN ('final','diambil') order by ISRACIK ASC");
$rk = $qk->getResultArray();
if ($qk->getNumRows() > 0) {
  if ($this->request->getGet('print') && $this->request->getGet('print')=='ok') 
  {
    $this->dbfarmasi->query("update t_bayar_nonpasien set PRINT_COUNTER=PRINT_COUNTER+1,PRINT_BY='".session()->get('idp')."',PRINT_DATE='".datenow()."' where IDBILL_OBAT='".$id."'");

  }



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
$output.='<p class="font12" align="center"><u>NOTA PENJUALAN RESEP</u></p>';
  
       $output.='<table width="100%" border="0" cellspacing="0" cellpadding="2" class="font12">
         <tbody>
        
           <tr>
             <td width="50%">Nama : '.html_decode(@$rk[0]['NAMA_PASIEN']).'</td>
             <td width="50%">Tgl Bayar : '.dateformatindo($rk[0]['TGL_PEMBAYARAN'],8).'</td>
             </tr>
           
         </tbody>
       </table>';



     $output.='<div class="font12" align="right" style="margin-right:10px;">NO TRANSAKSI :  '.$rk[0]['NOTRX_PENJUALAN'].'</div>
<table id="data" class="font12" cellspacing="1" cellpadding="3" width="98%" align="center">
       
          <tr class="border_bottom">
            <td width="50%">Nama Obat</td>
            <td width="10%">Jumlah</td>
            <td width="20%">Subtotal(Rp)</td>
          
          </tr>
       
        <tbody>';
       
		    $racikke = 1;
         foreach ($rk as $item) {
			      $mulaiRacik = false;
            if($item['RACIKKE'] != '0' && $item['RACIKKE'] == $racikke) {
                $mulaiRacik = true;
                $racikke++;
            }
            if($mulaiRacik) {
	        $output.='<tr><td align="left">RACIKAN ('.$item['BENTUK_RACIK'].')</td>
            <td align="center">'.numformat($item['JUMLAH_RACIK'],2).'</td>
            <td align="right">0</td>`
          
                   
          </tr>';
            }
            $output.='<tr>
                <td align="left">';
                    if($item['ISRACIK'] != '0') $output.='&nbsp;&nbsp;';
                    $output.='
                    '. $item['NAMA_OBAT'] .'
                </td>
                <td align="center">'. numformat($item['JUMLAH'],2) .'</td>
                <td align="right">'. numformat($item['JUMLAH'] * $item['HARGA']) .'</td>
               
            </tr>';
         }
     $output.=' </tbody>
    </table>
    <br>';
  $output.='<table width="100%" border="0" cellspacing="0" cellpadding="2" class="font12">';

        if (@$rk[0]['BAYAR_DENGAN_CARA'] == 'Cash/Tunai') {
            
        $output.='<tr valign="top">
            <td width="10%">Cara Bayar</td>
            <td width="20%" align="right">'.@$rk[0]['BAYAR_DENGAN_CARA'].'</td>
             <td width="3%">&nbsp;</td>
            <td>&nbsp;</td>
        </tr> 
        <tr>
            <td>Total Bayar (Rp)</td>
            <td align="right">'.numformat(@$rk[0]['JUMLAH_BAYAR']).'</td>
            <td width="3%">&nbsp;</td>
            <td><em>'.Terbilang(@$rk[0]['JUMLAH_BAYAR']).' rupiah</em></td>
        </tr>
        <tr>
            <td width="10%">Uang Pasien</td>
            <td width="20%" align="right">'.numformat(@$rk[0]['JUMLAH_DUIT_PASIEN']).'</td>
            <td width="3%">&nbsp;</td>
            <td><em>'.Terbilang(@$rk[0]['JUMLAH_DUIT_PASIEN']).' rupiah</em></td>
        </tr>
          <tr>
            <td width="10%">Kembali</td>
            <td width="20%" align="right">'.numformat(@$rk[0]['JUMLAH_KEMBALIAN']).'</td>
            <td width="3%">&nbsp;</td>
            <td><em>'.Terbilang(@$rk[0]['JUMLAH_KEMBALIAN']).' rupiah</em></td>
        </tr>';
        } else {
        $output.=' <tr>
            <td width="10%">Cara Bayar</td>
            <td width="20%" align="right">'.@$rk[0]['BAYAR_DENGAN_CARA'].' ('.@$rk[0]['BAYAR_NAMA_BANK'].')</td>
            <td width="3%">&nbsp;</td>
            <td>&nbsp;</td>
        </tr>    
        <tr>
            <td width="10%">Admin Bank</td>
            <td width="20%" align="right">'.numformat(@$rk[0]['ADMIN_BANK']).'</td>
            <td width="3%">&nbsp;</td>
            <td><em>'.Terbilang(@$rk[0]['ADMIN_BANK']).' rupiah</em></td>
        </tr>  
         <tr>
            <td>Total Bayar (Rp)</td>
            <td align="right">'.numformat(@$rk[0]['JUMLAH_BAYAR']).'</td>
            <td width="3%">&nbsp;</td>
            <td><em>'.Terbilang(@$rk[0]['JUMLAH_BAYAR']).' rupiah</em></td>
        </tr> ';
          } 
   
    $output.='

</table><br>';
$output.='<table width="100%" border="0" cellspacing="0" cellpadding="2" class="font12">
<tr>
<td width="30%">
Kepanjen, '.dateformatindo(datenow(),2).'<br>
Kasir<br>

<br><br>

('.$this->simrs->get_nama_karyawan(@$rk[0]['PETUGAS_KASIR']).')
</td>
<td width="40%">
*) Barang tidak dapat ditukar/dikembalikan
<td>
<td width="30%">

<td>
</tr>
</table>';
$output.='</page> 
</body>
</html>';
 } else {
$output.='Belum ada Transaksi';
}

echo $output;

?>