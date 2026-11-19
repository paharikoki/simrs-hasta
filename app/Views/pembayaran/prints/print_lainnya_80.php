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
?>    
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Cetak Nota Penjualan</title>
   <style>
@page {
    size: 80mm auto; /* Lebar 80mm, tinggi otomatis */
    margin: 0;
}

@media print {
    body {
        font-family: """Courier New", monospace"";
        font-size: 13px;
        width: 80mm;
        margin: 0;
        padding: 0;
    }

    .no-print {
        display: none;
    }
}

body {
    font-family: "Courier New", monospace;
    font-size: 13px;
    width: 80mm;
    margin: 0;
    padding: 3px;
}

.center {
    text-align: center;
}

.right {
    text-align: right;
}

.line-top {
    border-top: 1px dashed #000;
    margin-top: 5px;
}

.padding-top {
    padding-top: 5px;
}

table {
    width: 100%;
    border-collapse: collapse;
}

td {
    vertical-align: top;
    word-break: break-word; /* Biar teks tidak melebar */
}

.table-header {
    border-top: 1px dashed #000;
    border-bottom: 1px dashed #000;
    margin: 5px 0;
}

.footer {
    padding-top: 15px;
}
</style>

</head>

<script>
var lama = 1000000;
t = null;
function Tutup(){
window.print();
t = setTimeout("self.close()",lama);
}

</script>
<body OnLoad="Tutup()">

    <div class="center">
        <strong><?=METATITLE?></strong><br>
           <?=CONTACT_ADDRESS?><br>
        Telp: <?=CONTACT_PHONE?>
    </div>
    <hr>
   
    <div class="center">
        <strong>NOTA PENJUALAN</strong><br>
    <?=dateformatindo($TGL)?> <br><br>
</div>

  
    <div style="font-size: 14px;" class="center"> <strong>NO NOTA : <?=$NOTRX?></strong> </div> <br>
   
    Nama : <?=$NAMA?> <br>
    Telp : <?=$TELP?>   <br>
 <br>
   <?php  $qdetail = $this->mreg->qbill_lainnya_detail($NOTRX); 
       if ($qdetail->getNumRows() > 0) {
       ?>
 <table>
        <thead class="table-header">
            <tr>
                <td width="50%"><strong>Nama Jasa</strong></td>
                <td width="20%" align="center"><strong>Jml</strong></td>
                <td width="30%" align="right"><strong>Total</strong></td>
            </tr>
        </thead>
        <tbody>
            <?php
          $subtotal=0; $total = 0; foreach($qdetail->getResultArray() as $rdata) {  
            $subtotal = ($rdata['TARIFRS'] * $rdata['QTY']);
            $total = $total + $subtotal;
              
                echo '<tr>';
                echo '<td>'.@$rdata['NAMA_TARIF'] .'</td>';
                echo '<td align="center">' . $rdata['QTY'] . '</td>';
                echo '<td align="right">' . numformat($subtotal) . '</td>';
                echo '</tr>';
            }
            ?>
            <tr>
                <td colspan="2" align="right"><strong>Total</strong></td>
                <td align="right"><strong><?= numformat($total) ?></strong></td>
            </tr>
        </tbody>
    </table>
    <?php } ?> <br>
     <div style="font-size: 11px;"> Cara Bayar  : <?= $BAYAR_DENGAN_CARA ?> <br>
     <?php if ($BAYAR_ADMIN_BANK!=0) : ?> Bayar Admin Bank  : <?= numformat($BAYAR_ADMIN_BANK) ?> <br> <?php endif; 
     $total_bayar = 0;
     $total_bayar = $total+$BAYAR_ADMIN_BANK;
     
     ?>
    
    <span style="font-size: 12px;font-weight: bold;">Total Bayar  : <?= numformat($total_bayar) ?></span> <br><br>
    <div style="font-size: 11px;"><small> Petugas  : <?= $this->simrs->get_nama_karyawan($petugas_kasir) ?> </small></div><br>
  
        <div class="center">
            <small>*** Terima Kasih ***</small>
        </div>
    <div class="no-print center" style="margin-top: 20px;">
        <button onclick="window.print()">Cetak Ulang</button>
    </div>

   <script>
       $(window).on('unload', function() {
  window.opener.location.reload();
});
    </script>
</body>
</html>