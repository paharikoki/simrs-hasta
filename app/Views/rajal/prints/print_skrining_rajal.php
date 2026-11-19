<?php
use App\Models\Mapp;
use App\Models\Mrajal;
use App\Libraries\Lsimrs;
use App\Libraries\Lapp;
$this->request = \Config\Services::request();
$this->mapp = new Mapp();
$this->mrajal = new Mrajal();
$this->simrs = new Lsimrs();
$this->lapp = new Lapp();
$this->db = db_connect();
?>
<html>
<link rel="stylesheet" type="text/css" href="<?=STATIC_PATH?>css/print.css">
<style>
@media print {
   thead {display: table-header-group;}
   tfoot {display: table-footer-group;}
   button {display: none;}
   body {margin: 0;}
}
.font11 {font-size: 11pt;}
.font10 {font-size: 10pt;}
.font9 {font-size: 9pt;}
.tdbox {border: 1px solid #000; padding: 2px 4px;}
.bb {border-bottom: 1px solid #000;}
</style>
<?php
$koderm = 'RM RJ 4';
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
      $umur_th = $rpx[0]['UMUR'];
      $kdpoly = $rpx[0]['KDPOLY'];
      $namaklinik =  $rpx[0]['namaklinik'];
      $carabayar =  $rpx[0]['carabayar'];
      $poskelamin = $rpx[0]['JENISKELAMIN'];
      $tgl_mrs = $rpx[0]['JAMREG'];
      $alamtx = $rpx[0]['ALAMAT'];
      $tgllhr = $rpx[0]['TGLLAHIR'];
      $kddokter = $rpx[0]['KDDOKTER'];
      $dpjp = $rpx[0]['DPJP'];
    } else {
      return  redirect()->to(base_url('rawatjalan'));
        exit();
    }
}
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
?>
<?php
$data=array();
$sql1 = $this->mrajal->skrining_rajal($idxpasien,$idxdaftar);
foreach ($sql1->getResultArray() as $rdata);
$total_rows = $sql1->getNumRows();
$_arrvar_skrining = ['CARA_DATANG','KONDISI_UMUM','KONDISI_UMUM_STATUS','KESADARAN','KESADARAN_STATUS','WARNA_KULIT','WARNA_KULIT_STATUS','PERNAFASAN_EV','PERNAFASAN_STATUS','KEMAMPUAN_JALAN','KEMAMPUAN_JALAN_STATUS','NYERI_HEBAT','NYERI_HEBAT_STATUS',
'KELUHAN_UTAMA','LAMA_KELUHAN','KUNJUNGAN_PERTAMA','KUNJUNGAN_KE','DIAGNOSIS_KUNJUNGAN',
'RIWAYAT_PENYAKIT_DAHULU','RIWAYAT_PENYAKIT_DAHULU_TEXT','RIWAYAT_ALERGI','RIWAYAT_ALERGI_TEXT',
'TD_SISTOLIK','TD_DIASTOLIK','NADI','RR','SUHU','SPO2',
'SKR_TBC','SKR_NYERI_NRS','SKR_NYERI_KATEGORI','SKR_JATUH','SKR_GERIATRI','SKOR_AMT',
'KEPUTUSAN','KEPUTUSAN_POLI','NIP_PERAWAT','NAMA_PERAWAT','TTD_PERAWAT','KDDOKTER','NAMA_DOKTER','TTD_DOKTER','ALASAN_KEPUTUSAN','TGL_SKRINING','JAM_SKRINING'];
foreach ( $_arrvar_skrining as $val) :
 ${$val} = (!empty($rdata[''.$val.'']) OR @$rdata[''.$val.'']!='')?@$rdata[''.$val.'']:'';
endforeach;
if ($total_rows==0) {
	echo 'Belum ada data skrining';
	exit();
}
$tgl_skrining_txt = !empty($TGL_SKRINING)?dateformatindo($TGL_SKRINING,71):datenow();
$_tmlahir = (!empty($tgllhr))?$tgllhr:'';
$nama_jenkel = get_jenis_kelamin($poskelamin);
$nip_perawat_txt = ($NIP_PERAWAT!='')?$NIP_PERAWAT:session()->get('idp');
$nama_perawat_txt = ($NAMA_PERAWAT!='')?$NAMA_PERAWAT:$this->simrs->get_nama_karyawan($nip_perawat_txt);
$iddokter_ttd = (trim($dpjp)!='')?$dpjp:$kddokter;
$nama_dokter_txt = ($NAMA_DOKTER!='')?$NAMA_DOKTER:$this->simrs->get_nama_karyawan($iddokter_ttd);
function box_skr($val,$cur) { return ($val==$cur)?'&#9746;':'&#9744;'; }
?>
<!-- ===== HALAMAN 1 ===== -->
<table width="100%" border="1" cellpadding="4" cellspacing="0" class="font10">
	<thead>
	<tr>
		<td width="22%" align="center" valign="middle">
			<img src="<?=UPLOAD_URL?>images/logo/<?=LOGO_BESAR?>" height="60">
		</td>
		<td align="center" valign="middle" colspan="2">
			<b>SKRINNING DALAM<br>PASIEN RAWAT JALAN/ POLIKLINIK</b>
		</td>
	</tr>
	<tr>
		<td>Nama Pasien : <b><?=$namapx?></b></td>
		<td>Tanggal : <?=$tgl_skrining_txt?></td>
		<td>Jam : <?=$JAM_SKRINING?></td>
	</tr>
	<tr>
		<td>No. RM : <b><?=$nomr?></b></td>
		<td>Usia : <?=$umur_th?></td>
		<td>Jenis Kelamin : <?=$nama_jenkel?></td>
	</tr>
	<tr>
		<td>Poli Tujuan : <?=$namaklinik?></td>
		<td>Cara Datang :<br>
			<?=box_skr('Sendiri',$CARA_DATANG)?> Sendiri<br>
			<?=box_skr('Rujukan',$CARA_DATANG)?> Rujukan<br>
			<?=box_skr('Ambulans',$CARA_DATANG)?> Ambulans
		</td>
		<td valign="top">Petugas screening:<br>
			<?php
			if ($nip_perawat_txt!='') {
				echo $this->simrs->dsp_ttd_large($nip_perawat_txt).'<br>('.$nama_perawat_txt.')';
			}
			?>
		</td>
	</tr>
	</thead>
	<tbody>
	<tr>
		<td colspan="3" align="center"><b>A. Evaluasi Visual Awal (petugas pendaftaran / perawat triase RJ)</b></td>
	</tr>
	<tr>
		<td align="center"><b>Parameter</b></td>
		<td align="center"><b>Temuan</b></td>
		<td align="center"><b>Status</b></td>
	</tr>
	<?php
	$_ev_print = [
		'KONDISI_UMUM' => ['label'=>'Kondisi umum pasien','temuan'=>['Baik','Lemah','Tampak sakit berat'],'status'=>['Normal','Perlu perhatian']],
		'KESADARAN' => ['label'=>'Kesadaran','temuan'=>['Sadar penuh','Mengantuk','Tidak sadar'],'status'=>['Normal','Perlu eskalasi segera']],
		'WARNA_KULIT' => ['label'=>'Warna kulit','temuan'=>['Normal','Pucat','Sianosis','Ikterik'],'status'=>['Normal','Perlu perhatian']],
		'PERNAFASAN_EV' => ['label'=>'Pernapasan','temuan'=>['Normal','Sesak','Nafas cepat','Gasping'],'status'=>['Normal','Perlu perlu segera ditangani']],
		'KEMAMPUAN_JALAN' => ['label'=>'Kemampuan berjalan','temuan'=>['Mandiri','Dengan alat bantu','Dibopong','Brankar'],'status'=>['Stabil','Perlu bantuan']],
		'NYERI_HEBAT' => ['label'=>'Tanda nyeri hebat','temuan'=>['Tidak ada','Meringis','Sangat kesakitan'],'status'=>['Normal','Skoring nyeri diperlukan']],
	];
	foreach ($_ev_print as $fieldprint => $rowprint) :
		$statfield = $fieldprint.'_STATUS'; ?>
	<tr>
		<td><?=$rowprint['label']?></td>
		<td><?php foreach ($rowprint['temuan'] as $t) : echo '<div>'.box_skr($t,$$fieldprint).' '.$t.'</div>'; endforeach; ?></td>
		<td><?php foreach ($rowprint['status'] as $s) : echo '<div>'.box_skr($s,$$statfield).' '.$s.'</div>'; endforeach; ?></td>
	</tr>
	<?php endforeach; ?>
	<tr>
		<td colspan="3" align="center"><b>B. Anamnesis skrining singkat (perawat/dokter)</b></td>
	</tr>
	<tr>
		<td>Keluhan utama</td>
		<td colspan="2"><?=nl2br($KELUHAN_UTAMA)?></td>
	</tr>
	<tr>
		<td>Lama keluhan</td>
		<td colspan="2">
			<?php
			$_arrlama_print = ['< 24 jam','1-7 hari','> 1 minggu','> 1 bulan','Kronis'];
			foreach ($_arrlama_print as $lp) : echo box_skr($lp,$LAMA_KELUHAN).' '.$lp.' &nbsp;'; endforeach;
			?>
		</td>
	</tr>
	<tr>
		<td>Apakah ini kunjungan pertama</td>
		<td colspan="2">
			<?=box_skr('1',$KUNJUNGAN_PERTAMA)?> Ya<br>
			<?=box_skr('0',$KUNJUNGAN_PERTAMA)?> Tidak------- kunjungan ke- <?=$KUNJUNGAN_KE?> &nbsp; untuk diagnosis: <?=$DIAGNOSIS_KUNJUNGAN?>
		</td>
	</tr>
	</tbody>
</table>
<div style="page-break-after: always;"></div>
<!-- ===== HALAMAN 2 ===== -->
<table width="100%" border="1" cellpadding="4" cellspacing="0" class="font10">
	<tbody>
	<tr>
		<td width="35%">Riwayat penyakit dahulu</td>
		<td><?=box_skr('0',$RIWAYAT_PENYAKIT_DAHULU)?> Tidak ada<br><?=box_skr('1',$RIWAYAT_PENYAKIT_DAHULU)?> Ada : <?=$RIWAYAT_PENYAKIT_DAHULU_TEXT?></td>
	</tr>
	<tr>
		<td>Alergi</td>
		<td><?=box_skr('0',$RIWAYAT_ALERGI)?> Tidak ada<br><?=box_skr('1',$RIWAYAT_ALERGI)?> Ada : <?=$RIWAYAT_ALERGI_TEXT?></td>
	</tr>
	<tr>
		<td>TTV</td>
		<td>TD : <?=$TD_SISTOLIK?> / <?=$TD_DIASTOLIK?> mmHg &nbsp; N: <?=$NADI?> /mnt &nbsp; RR: <?=$RR?> /mnt<br>
		S: <?=$SUHU?> °C &nbsp; SpO2: <?=$SPO2?> %</td>
	</tr>
	<tr>
		<td colspan="2" align="center"><b>C. Skrining khusus rawat jalan</b></td>
	</tr>
	<tr>
		<td>Skrining TBC (batuk ≥2 mgg, Demam, BB turun, keringat malam)</td>
		<td>
			<?=box_skr('Tidak ada gejala',$SKR_TBC)?> Tidak ada gejala &nbsp; <?=box_skr('Ada 1 gejala',$SKR_TBC)?> Ada 1 gejala<br>
			<?=box_skr('Ada >= 2 gejala',$SKR_TBC)?> Ada ≥ 2 gejala → pisahkan,pakai masker, koordinasi dengan poli TB
		</td>
	</tr>
	<tr>
		<td>Skrining nyeri</td>
		<td>Skala nyeri (NRS): <?=$SKR_NYERI_NRS?> /10 &nbsp; <?=box_skr('0',$SKR_NYERI_KATEGORI)?> Tidak nyeri (0)<br>
			<?=box_skr('Ringan (1-3)',$SKR_NYERI_KATEGORI)?> Ringan (1-3)<br>
			<?=box_skr('Sedang (4-6)',$SKR_NYERI_KATEGORI)?> Sedang (4-6) &nbsp; <?=box_skr('Berat (7-10)',$SKR_NYERI_KATEGORI)?> Berat (7-10)
		</td>
	</tr>
	<tr>
		<td>Skrining risiko jatuh</td>
		<td>
			<?=box_skr('Risiko rendah',$SKR_JATUH)?> Risiko rendah &nbsp; <?=box_skr('Risiko sedang',$SKR_JATUH)?> Risiko sedang<br>
			<?=box_skr('Risiko tinggi',$SKR_JATUH)?> Risiko tinggi → pasang gelang kuning, berikan pendampingan
		</td>
	</tr>
	<tr>
		<td>Skrining geriatric (usia ≥ 60 th)</td>
		<td>
			<?=box_skr('Tidak berlaku',$SKR_GERIATRI)?> Tidak berlaku &nbsp; <?=box_skr('Tidak ada gangguan',$SKR_GERIATRI)?> diterapkan → Skor AMT: <?=$SKOR_AMT?> /10<br>
			<?=box_skr('Tidak ada gangguan',$SKR_GERIATRI)?> Tidak ada gangguan<br>
			<?=box_skr('Gangguan kognitif',$SKR_GERIATRI)?> Gangguan kognitif → rujuk poli geriatri
		</td>
	</tr>
	<tr>
		<td colspan="2" align="center"><b>D. Keputusan Skrining Rawat jalan</b></td>
	</tr>
	<tr>
		<td colspan="2">
			<table width="100%" border="1" cellpadding="4" cellspacing="0" class="font10">
				<tr>
					<td align="center"><?=box_skr('LAYANI DI POLI TUJUAN',$KEPUTUSAN)?><br>LAYANI DI POLI TUJUAN</td>
					<td align="center"><?=box_skr('ALIHKAN KE POLI LAIN',$KEPUTUSAN)?><br>ALIHKAN KE POLI LAIN</td>
					<td align="center"><?=box_skr('RAWAT INAP',$KEPUTUSAN)?><br>RAWAT INAP</td>
					<td align="center"><?=box_skr('RUJUK RS LAIN',$KEPUTUSAN)?><br>RUJUK RS LAIN</td>
				</tr>
			</table>
			Alasan Keputusan : <?=nl2br($ALASAN_KEPUTUSAN)?>
		</td>
	</tr>
	<tr>
		<td align="center"><b>Nama & TTD Perawat</b><br><br>
			<?php
			if ($nip_perawat_txt!='') {
				echo $this->simrs->dsp_ttd_large($nip_perawat_txt).'<br>('.$nama_perawat_txt.')';
			}
			?>
		</td>
		<td align="center"><b>Nama & TTD Dokter</b><br><br>
			<?php
			if ($iddokter_ttd!='') {
				echo $this->simrs->dsp_ttd_large($iddokter_ttd).'<br>('.$nama_dokter_txt.')';
			}
			?>
		</td>
	</tr>
	</tbody>
</table>
<br>
<div class="font9"><em>dicetak oleh:<?=session()->get('nama')?> tgl. <?=datenow()?></em></div>
</body>
</html>
