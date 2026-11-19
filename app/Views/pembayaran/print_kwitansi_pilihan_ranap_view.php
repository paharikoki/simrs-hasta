<?php 
use App\Models\Mapp;
use App\Models\Mranap;
use App\Models\Mreg;
use App\Libraries\Lsimrs;
use App\Libraries\Lapp;
$this->request = \Config\Services::request();
$this->mapp = new Mapp();
$this->mranap = new Mranap();
$this->mreg = new Mreg();
$this->simrs = new Lsimrs();
$this->lapp = new Lapp();
$this->db = db_connect();

$idp = trim($this->request->getGet('idp'));
$norawat = trim($this->request->getGet('norawat'));
$ids_raw = trim($this->request->getGet('ids'));
$ids = array_values(array_filter(array_map('intval', explode(',', $ids_raw))));

if (count($ids)==0) { echo 'Tidak ada item yang dipilih'; return; }

$q_pasien = $this->mranap->get_pasien_ranap_2($idp,$norawat);
if ($q_pasien->getNumRows()==0) { echo 'Data pasien tidak ditemukan'; return; }
$userdata = $q_pasien->getRowArray();
$nomr = $userdata['NOMR'];
$idxdaftar = $userdata['IDXDAFTAR'];
$idxpasien = $userdata['IDXPASIEN'];
$namapasien = $userdata['namapasien'];
$namakamar = $userdata['namakamar'];
$nott = $userdata['NOTT'];
$kelaskamar = $userdata['kelaskamar'];
$dokterpj = $userdata['DOKTERPJ'];
$carabayar = $userdata['carabayar'];
$tglmasuk = $userdata['TGL_MASUKRS'];
$tglkeluar = $userdata['TGL_KELUARRS'];

$in_ids = implode(',', $ids);
$rs = $this->db->query("SELECT a.*, b.NAMA_TARIF AS nama_jasa, b.ID_KELOMPOK
FROM t_billing_detail a
LEFT JOIN m_tarif b ON a.IDTARIF = b.ID
WHERE a.IDXBILL IN (".$in_ids.") AND a.IDXPASIEN='".$idxpasien."' AND a.NORAWAT='".$norawat."' AND a.STATUS!='BATAL'
order by a.CREATED_DATE ASC");
if ($rs->getNumRows()==0) { echo 'Item pilihan tidak ditemukan'; return; }

$output='<html>
<meta http-equiv="Content-Type" content="text/html;charset=utf-8" />
<style type="text/css">
@font-face {
  font-family: "kitfont";
  src: url("'.STATIC_PATH.'fonts/DotMatrixBold.ttf");
}
body { font-family: kitfont, monospace; font-size: 13px; }
.font16 { font-family:kitfont; font-size:16px; color:#000000; }
.font14 { font-family:kitfont; font-size:14px; color:#000000; }
.font12 { font-family:kitfont; font-size:13px; color:#000000; }
.font11 { font-family:kitfont; font-size:11px; color:#000000; }
.font10 { font-family:kitfont; font-size:10px; color:#000000; }
table { border-collapse: collapse; }
.border_bottom { border-bottom:1px solid #000; }
@page {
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
$output.='<p class="font12" align="center"><u>KWITANSI PEMBAYARAN (PILIHAN) - RAWAT INAP</u></p>';

$output.='<table width="100%" border="0" cellspacing="0" cellpadding="2" class="font12">
         <tbody>
           <tr>
             <td width="20%">No RM</td>
             <td>: '.$nomr.'</td>
             <td width="20%">Ruang / Kamar</td>
             <td>: '.$namakamar.' / '.$nott.'</td>
           </tr>
           <tr>
             <td width="20%">Nama</td>
             <td>: '.html_decode($namapasien).'</td>
             <td width="20%">Kelas</td>
             <td>: '.$kelaskamar.'</td>
           </tr>
           <tr>
             <td width="20%">Tgl Masuk</td>
             <td>: '.date_empty_1970(dateformatindo($tglmasuk,92)).'</td>
             <td width="20%">Cara Bayar</td>
             <td>: '.$carabayar.'</td>
           </tr>
           <tr>
             <td width="20%">Tgl Keluar</td>
             <td>: '.date_empty_1970(dateformatindo($tglkeluar,92)).'</td>
             <td width="20%">Dokter PJ</td>
             <td>: '.$this->simrs->get_nama_karyawan($dokterpj).'</td>
           </tr>
         </tbody>
       </table>';
$output.='<div class="font12" align="right" style="margin-right:10px;">NO TRANSAKSI : '.$norawat.'</div>
<table id="data" class="font12" cellspacing="1" cellpadding="3" width="98%" align="center">
          <tr class="border_bottom">
             <td width="3%">NO </td>
             <td width="10%">Tanggal</td>
            <td width="55%">Nama Jasa</td>
            <td width="5%">Qty</td>
            <td width="12%" align="center">Total(Rp)</td>
            <td width="15%" align="center">Status Bayar</td>
          </tr>
        <tbody>';

$i=1; $total_biaya = 0; $total_keringanan = 0;
foreach ($rs->getResultArray() as $row) {
	$subtotal = $row['TARIFRS']*$row['QTY'];
	$keringanan = (float)$row['KERINGANAN'];
	if ($row['ID_KELOMPOK']==28) {
		if ($row['KDDOKTER']=='' OR $row['KDDOKTER']==0) {
			$qdok = $this->db->query("select KDDOKTER,DPJP from t_pendaftaran where IDXDAFTAR='".$row['IDXDAFTAR']."' order by IDXDAFTAR ASC limit 1");
			$rdok = $qdok->getRowArray();
			$nama_dokter = (trim(@$rdok['DPJP']) == '') ? $this->simrs->get_nama_karyawan(@$rdok['KDDOKTER']) : $this->simrs->get_nama_karyawan($rdok['DPJP']);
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
            <td align="center">LUNAS</td>
          </tr>';
	$i++;
	$total_biaya = $total_biaya + $subtotal;
	$total_keringanan = $total_keringanan + $keringanan;
}
$total_bayar = $total_biaya - $total_keringanan;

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
      <td width="15%">'.numformat($total_biaya).'</td>
      <td><em>'.Terbilang($total_biaya).' rupiah</em></td>
    </tr>
    <tr>
      <td width="20%">Total Keringanan</td>
      <td width="15%">'.numformat($total_keringanan).'</td>
      <td><em>';
if ($total_keringanan!=0) { $output.=Terbilang($total_keringanan).' rupiah'; }
$output.='</em></td>
    </tr>
    <tr>
      <td width="20%"><strong>Jumlah Bayar</strong></td>
      <td width="15%"><strong>'.numformat($total_bayar).'</strong></td>
      <td><strong><em>'.Terbilang($total_bayar).' rupiah</em></strong></td>
    </tr>
  </tbody>
</table><br>';

$qb = $this->db->query("select * from t_billing where NORAWAT='".$norawat."' limit 1");
$rb = $qb->getRow();

$khash_item = enc_dec(1,$norawat.$idxpasien.implode('-',$ids).session()->get('idp').datenow());
$qmax = $this->db->query("select MAX(IFNULL(PRINT_COUNTER,0)) as pc from t_billing_detail where IDXBILL IN (".$in_ids.")")->getRowArray();
$print_counter = (int)@$qmax['pc'] + 1;

$output.='<table width="100%" border="0" cellspacing="0" cellpadding="2" class="font12">
<tr>
<td width="30%">
'.KOTARS.', '.dateformatindo(datenow(),92).'<br>
Administrasi Keuangan<br>';
$idpetugas = session()->get('idp');
$output.=$this->simrs->dsp_ttd_small($idpetugas).'<br>('.$this->simrs->get_nama_karyawan($idpetugas).')';
$output.='
</td>
<td width="40%">
Metode Pembayaran <br>
'.@$rb->BAYAR_DENGAN_CARA.'
<p>Cetakan Ke-'.$print_counter.'</p>
</td>
<td width="30%">
Security Code <br>
'.$khash_item.'
</td>
</tr>
</table>';

// set lunas + catat print info per item yang dipilih
$idp_print = session()->get('idp');
$now_print = datenow();
$this->db->query("update t_billing_detail set
STATUS='LUNAS',
SELESAI=IFNULL(SELESAI,'".$now_print."'),
TGL_BAYAR=curdate(),
PRINT_COUNTER=IFNULL(PRINT_COUNTER,0)+1,
PRINT_DATE='".$now_print."',
PRINT_BY='".$idp_print."',
KWITANSI_KHASH='".$khash_item."'
where IDXBILL IN (".$in_ids.")");

// log riwayat cetak kwitansi pilihan (trace siapa cetak apa & kapan)
$this->db->table('t_kwitansi_pilihan_log')->insert([
  'NORAWAT'          => $norawat,
  'IDXPASIEN'        => $idxpasien,
  'IDXDAFTAR'        => $idxdaftar,
  'JENIS_RAWAT'      => 'RANAP',
  'IDS_BILL'         => $in_ids,
  'JUMLAH_ITEM'      => count($ids),
  'TOTAL_BIAYA'      => $total_biaya,
  'TOTAL_KERINGANAN' => $total_keringanan,
  'TOTAL_BAYAR'      => $total_bayar,
  'CETAKAN_KE'       => $print_counter,
  'KHASH'            => $khash_item,
  'PRINT_BY'         => $idp_print,
  'PRINT_DATE'       => $now_print,
]);

$output.='</page>
</body>
</html>';

echo $output;
