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
//echo strlen($this->request->getGet('idx'));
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
    $qpx = $this->mrajal->get_pasien_bykunjungan($idx,$idp);
    if (count($qpx->getResult()) > 0 ) {
      //if ($qpx->getResult()) {
        $rpx = $qpx->getResultArray();
        $namapx = $rpx[0]['NAMA'];
        $idxdaftar = $rpx[0]['IDXDAFTAR'];
        $idxpasien =  $rpx[0]['IDXPASIEN'];
        $norawat = $rpx[0]['NORAWAT'];
        $nomr= $rpx[0]['NOMR'];
        $umur_th = $rpx[0]['UMUR'];
$umur_th_only = trim(substr($umur_th, 0, 3));
        $kdpoly = $idkamar  = $rpx[0]['KDPOLY'];
        $kddokter =  $rpx[0]['KDDOKTER'];
        $dpjp =  $rpx[0]['DPJP'];
        $namaklinik =  $rpx[0]['namaklinik'];
        $idcarabayar = $rpx[0]['IDCARABAYAR'];
        $carabayar =  $rpx[0]['carabayar'];
        $kunjungan = ($rpx[0]['PASIENBARU']=='1')?'Baru':'Lama';
        $kelompok_pasien =  $rpx[0]['namakelompok'];
        $cara_masuk = $rpx[0]['KDRUJUK'];
        $transportasi = $rpx[0]['TRANSPORTASI_DATANG'];
        $transportasi_lain = $rpx[0]['TRANSPORTASI_DATANG_LAIN'];
        $kelas = $rpx[0]['KELAS_RAWAT'];
    } else {
      redirect()->to(base_url('rawatjalan'));
        exit();
    }
}  
?>
<?=$this->include('tpl/header')?>
</head>
<body class="text-sm">
<!-- Site wrapper -->
<div class="wrapper">
 
    <section class="content">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title text-bold">Status Pembayaran</h3>
            
            </div>
            <div class="card-body">
            <table width="100%" class="table table-bordered">
                <tr><td width="10%">No RM</td><td width="40%"> : <?=$nomr?></td>
							  <td width="10%">Cara Bayar</td><td width="40%"> : <?php 
                    echo $carabayar;
                ?></td>
							  </tr>
                <tr><td>Nama</td><td width="40%"> : <?=$namapx?></td>
						</tr>
            </table>

<?php
$sql = $this->mrajal->status_pembayaran($idxdaftar,$idxpasien);
$subtotal =0;
if ($sql->getNumRows() > 0){
	echo '  <table class="table table-bordered table-hover table-striped" width="100%" title="Status Pembayaran Pasien">';
	echo '<tr><thead  class="bg-gradient-cyan"><th>No</th><th>Nama Jasa</th><th>Qty</th><th>Tarif (Rp)</th><th>Jumlah (Rp)</th><th>Klinik/ Ruang</th><th>Operator</th></thead></tr><tbody>';
	$i = 1; $total = 0;
	foreach($sql->getResultArray() as $rdata){
    if ($rdata['JENIS_LAYANAN']=='4' && trim($rdata['IDRUANG'])!='') {
      $qk = $this->mapp->qkamarkelas($rdata['IDRUANG']);
      $rk = $qk->getResultArray();
      $nama_kamar = $rk[0]['NAMA'].'/'.$rdata['NOTT'];
    }  else {
      $qk = $this->mapp->qpoly($rdata['KDPOLY']);
      $rk = $qk->getResultArray();
      $nama_kamar = $rk[0]['NAMA'];
    }   

    $subtotal = $rdata['tarif'] * $rdata['qty'];

		echo '<tr><td>'.$i.'</td><td>'.$rdata['NAMA_TARIF'].' &nbsp;&nbsp;';
		echo '<td>'.$rdata['qty'].'</td>
		<td class="text-right">'.numformat($rdata['tarif'],0).'</td>
    <td class="text-right"> '.numformat($subtotal,0).'</td>
    <td>'.$nama_kamar.'</td>
    <td>'.$this->simrs->get_nama_karyawan($rdata['PETUGAS_INPUT']).'</td></tr>';
		$total = $total + $rdata['qty'] * $rdata['tarif'];
		$i++;
	}
	echo '</tbody>
	<tfooter>
	<tr>
	<td></td>
	<td colspan="3" class="text-right text-bold">Total</td>
	<td class="text-right text-bold">Rp. '.numformat($total,0).'</td>
	<td></td>
	<td></td>
	</tr>
	</tfooter>
	</table>';
}
?>
           
            </div>
        </div> 
    </section>
 
    <?=$this->include('tpl/footer_popup')?>
<script>
$(document).ready(function(){
   <?=$add_js?>
  
 
	
});

</script>
</body>
</html>