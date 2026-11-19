<?php

use App\Libraries\Lsimrs;

$this->simrs = new Lsimrs();
$this->request = \Config\Services::request();
$this->dbfarmasi = db_connect('dbfarmasi');
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Cetak Struk Non Pasien</title>
    <style>
  @page {
    size: 80mm auto; /* Lebar 80mm, tinggi otomatis */
    margin: 0;
}

@media print {
    body {
        font-family: """Courier New", monospace"";
        font-size: 12px;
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
    font-size: 12px;
    width: 80mm;
    margin: 0;
    padding: 3px;
}
    .center {
        text-align: center;
    }
    .line-top {
        border-top: 1px dashed #000;
        margin-top: 5px;
    }
    .padding-top {
        padding-top: 5px;
    }
    .right {
        text-align: right;
    }
    table {
        width: 100%;
        border-collapse: collapse;
    }
    td {
        vertical-align: top;
    }
    .table-header {
        border-top: 1px dashed #000;
        border-bottom: 1px dashed #000;
        margin: 5px 0;
    }
    .footer {
        padding-top: 30px;
    }
    </style>
</head>
<?php

      $id = trim($this->request->getGet('idbill'));
     $qk = $this->dbfarmasi->query("
select a.ID,a.NAMA_PASIEN,a.ALAMAT,a.NOTRX_PENJUALAN,a.TOTAL,a.STATUS,a.IDPENYIAPAN,b.*,c.TGL_PEMBAYARAN,
c.PETUGAS_KASIR,c.BAYAR_DENGAN_CARA,c.BAYAR_NAMA_BANK,c.TOTAL_TAGIHAN,c.ADMIN_BANK,JUMLAH_BAYAR,c.JUMLAH_DUIT_PASIEN,c.JUMLAH_KEMBALIAN 
from v_bill_nonpasien a 
left join t_billing_obat_detail b on a.ID=b.ID_BILLING_OBAT
left join t_bayar_nonpasien c on a.ID=c.IDBILL_OBAT
where a.ID='".$id."' and a.STATUS IN ('final','diambil') order by ISRACIK ASC");
$rk = $qk->getResultArray();

if ($this->request->getGet('print') && $this->request->getGet('print')=='ok') {
 
  $this->dbfarmasi->query("update t_bayar_nonpasien set PRINT_COUNTER=PRINT_COUNTER+1,PRINT_BY='".session()->get('idp')."',PRINT_DATE='".datenow()."' where IDBILL_OBAT='".$id."'");

?> 
<script>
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
    <div class="center">
        <strong><?=METATITLE?></strong><br>
       <?=CONTACT_ADDRESS?><br>
        Telp: <?=CONTACT_PHONE?>
    </div>
    <hr>
   
    <div class="center">
        <strong>NOTA PENJUALAN RESEP</strong><br>
       Tgl Bayar : <?= dateformatindo(@$rk[0]['TGL_PEMBAYARAN'],92) ?>
    </div>
    <p>
        No. Transaksi: <?= @$rk[0]['NOTRX_PENJUALAN'] ?><br>
        Nama: <?=html_decode(@$rk[0]['NAMA_PASIEN'])?>
      
    </p>

    <table>
        <thead class="table-header">
            <tr>
                <td><strong>Nama Obat</strong></td>
                <td align="center"><strong>Jml</strong></td>
                <td align="right"><strong>Total</strong></td>
            </tr>
        </thead>
        <tbody>
            <?php
            $racikke = 1;
            foreach ($rk as $item): ?>
            <?php
            $mulaiRacik = false;
            if($item['RACIKKE'] != '0' && $item['RACIKKE'] == $racikke) {
                $mulaiRacik = true;
                $racikke++;
            }
            if($mulaiRacik) { ?>
            <tr>
                <td>RACIKAN (<?= $item['BENTUK_RACIK'] ?>)</td>
                <td align="center"><?= numformat($item['JUMLAH_RACIK'],2) ?></td>
                <td align="right">0</td>
            </tr>
            <?php } ?>
            <tr>
                <td>
                    <?php if($item['ISRACIK'] != '0') echo '&nbsp;&nbsp;' ?>
                    <?= $item['NAMA_OBAT'] ?>
                </td>

                <td align="center"><?= numformat($item['JUMLAH'],2) ?></td>
                <td align="right"><?= numformat($item['JUMLAH'] * $item['HARGA']) ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <table class="line-top">
        <tr>
            <td class="center padding-top"></td>
            <td class="right padding-top">Total: Rp <?= numformat(@$rk[0]['TOTAL_TAGIHAN']) ?></td>
        </tr>
       
    </table>
     <table class="line-top">
       
        <?php
        if (@$rk[0]['BAYAR_DENGAN_CARA'] == 'Cash/Tunai') {
            
      
        ?>
          <tr>
            <td class="padding-top">Cara Bayar</td>
            <td class="padding-top" align="right"><?=@$rk[0]['BAYAR_DENGAN_CARA']?></td>
        </tr> 
        <tr>
            <td class="padding-top">Total Bayar (Rp)</td>
            <td class="padding-top" align="right"><strong><?= numformat(@$rk[0]['JUMLAH_BAYAR']) ?></strong></td>
        </tr>
        <tr>
            <td class="padding-top">Uang Pasien</td>
            <td class="padding-top" align="right"><?= numformat(@$rk[0]['JUMLAH_DUIT_PASIEN']) ?></td>
        </tr>
          <tr>
            <td class="padding-top">Kembali</td>
            <td class="padding-top" align="right"><?= numformat(@$rk[0]['JUMLAH_KEMBALIAN']) ?></td>
        </tr>
         <?php } else {?>
         <tr>
            <td class="padding-top">Cara Bayar</td>
            <td class="padding-top" align="right"><?=@$rk[0]['BAYAR_DENGAN_CARA']?> (<?=@$rk[0]['BAYAR_NAMA_BANK']?>)</td>
        </tr>    
        <tr>
            <td class="padding-top">Admin Bank</td>
            <td class="padding-top" align="right"><?= numformat(@$rk[0]['ADMIN_BANK']) ?></td>
        </tr>  
         <tr>
            <td class="padding-top">Total Bayar (Rp)</td>
            <td class="padding-top" align="right"><strong><?= numformat(@$rk[0]['JUMLAH_BAYAR']) ?></strong></td>
        </tr>
         <?php } ?>   
    </table>
    Kasir : <?=$this->simrs->get_nama_karyawan(@$rk[0]['PETUGAS_KASIR'])?>
    <div class="center line-top padding-top">
        <small style="padding-top: 10px;">Barang tidak dapat ditukar/dikembalikan</small>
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