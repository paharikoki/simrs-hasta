<?php
/* Form Skrining Dalam Rawat Jalan / Poliklinik - format 2 halaman sesuai dokumen AKP 1 EP 2 */
$tanggal_diag = !empty($TGL_SKRINING) ? $TGL_SKRINING : date('Y-m-d');
$jam_mulai = !empty($JAM_SKRINING) ? $JAM_SKRINING : '';
?>
<?php if ($total_rows==0) { ?>
<table class="table table-bordered" width="100%">
	<tr class="bg-teal">
		<td>Tanggal : <input name="txttgl_periksa" type="text" id="txttgl_periksa" value="<?=date('d-m-Y')?>" size="10" maxlength="10" readonly />
		Jam : <input name="start_daftar" type="text" id="start_daftar" value="<?=$jam_mulai?>" size="10" maxlength="10" readonly />
		Petugas Skrining : <strong><?=session()->get('nama')?></strong>
		<?=hidden_('txttgl_skrining_db', $tanggal_diag)?>
		<?=hidden_('txtjam_skrining_db', $jam_mulai)?>
		</td>
	</tr>
</table>
<?php } else { ?>
<table class="table table-bordered" width="100%">
	<tr class="bg-teal">
		<td>Tanggal : <input name="txttgl_periksa" type="text" id="txttgl_periksa" value="<?=date('d-m-Y',strtotime($TGL_SKRINING))?>" size="10" maxlength="10" readonly />
		Jam : <input name="start_daftar" type="text" id="start_daftar" value="<?=$JAM_SKRINING?>" size="10" maxlength="10" readonly />
		Petugas Skrining : <strong><?=$this->simrs->get_nama_karyawan($NIP_PERAWAT)?></strong>
		<?=hidden_('txttgl_skrining_db', $tanggal_diag)?>
		<?=hidden_('txtjam_skrining_db', $JAM_SKRINING)?>
		</td>
	</tr>
</table>
<?php } ?>

<table class="table table-bordered table-hover table-sm" width="100%">
	<tr class="bg-teal">
		<td colspan="3"><strong>IDENTITAS</strong></td>
	</tr>
	<tr>
		<td width="25%">Cara Datang <span class="text-danger">*</span></td>
		<td colspan="2">
			<?php
			$_arrcara = ['Sendiri'=>'Sendiri','Rujukan'=>'Rujukan','Ambulans'=>'Ambulans'];
			foreach ($_arrcara as $k=>$v) :
				$sel = ($CARA_DATANG==$k)?' checked':'';
				echo '<label class="radio-inline font-weight-normal"><input type="radio" class="required simple" value="'.$k.'" name="selcara_datang" '.$sel.'> '.$v.'</label> &nbsp;';
			endforeach;
			?>
		</td>
	</tr>
</table>

<table class="table table-bordered table-hover table-sm" width="100%">
	<tr class="bg-teal">
		<td colspan="3"><strong>A. Evaluasi Visual Awal (petugas pendaftaran / perawat triase RJ)</strong></td>
	</tr>
	<tr class="bg-light">
		<td width="25%" align="center"><strong>Parameter</strong></td>
		<td width="40%" align="center"><strong>Temuan</strong></td>
		<td width="35%" align="center"><strong>Status</strong></td>
	</tr>
	<?php
	//s: definisi parameter evaluasi visual
	$_ev_visual = [
		'KONDISI_UMUM' => ['label'=>'Kondisi umum pasien','temuan'=>['Baik','Lemah','Tampak sakit berat'],'status'=>['Normal','Perlu perhatian']],
		'KESADARAN' => ['label'=>'Kesadaran','temuan'=>['Sadar penuh','Mengantuk','Tidak sadar'],'status'=>['Normal','Perlu eskalasi segera']],
		'WARNA_KULIT' => ['label'=>'Warna kulit','temuan'=>['Normal','Pucat','Sianosis','Ikterik'],'status'=>['Normal','Perlu perhatian']],
		'PERNAFASAN_EV' => ['label'=>'Pernapasan','statfield'=>'PERNAFASAN_STATUS','temuan'=>['Normal','Sesak','Nafas cepat','Gasping'],'status'=>['Normal','Perlu perlu segera ditangani']],
		'KEMAMPUAN_JALAN' => ['label'=>'Kemampuan berjalan','temuan'=>['Mandiri','Dengan alat bantu','Dibopong','Brankar'],'status'=>['Stabil','Perlu bantuan']],
		'NYERI_HEBAT' => ['label'=>'Tanda nyeri hebat','temuan'=>['Tidak ada','Meringis','Sangat kesakitan'],'status'=>['Normal','Skoring nyeri diperlukan']],
	];
	//e: definisi parameter evaluasi visual
	foreach ($_ev_visual as $field => $rowvis) : ?>
	<tr>
		<td><?=$rowvis['label']?></td>
		<td>
			<?php foreach ($rowvis['temuan'] as $temuan) :
				$sel = ($$field==$temuan)?' checked':'';
				echo '<div><label class="radio-inline font-weight-normal"><input type="radio" class="simple ev-param" data-field="'.$field.'" value="'.htmlspecialchars($temuan).'" name="sel'.$field.'" '.$sel.'> '.$temuan.'</label></div>';
			endforeach; ?>
		</td>
		<td>
			<?php foreach ($rowvis['status'] as $status) :
				$statfield = $rowvis['statfield'] ?? $field.'_STATUS';
				$sel = ($$statfield==$status)?' checked':'';
				echo '<div><label class="radio-inline font-weight-normal"><input type="radio" class="simple" value="'.htmlspecialchars($status).'" name="sel'.$field.'_STATUS" '.$sel.'> '.$status.'</label></div>';
			endforeach; ?>
		</td>
	</tr>
	<?php endforeach; ?>
</table>

<table class="table table-bordered table-hover table-sm" width="100%">
	<tr class="bg-teal">
		<td colspan="2"><strong>B. Anamnesis skrining singkat (perawat/dokter)</strong></td>
	</tr>
	<tr>
		<td width="25%">Keluhan utama</td>
		<td><?=textarea_('txtkeluhan_utama',$KELUHAN_UTAMA,'500','','[Keluhan Utama]')?></td>
	</tr>
	<tr>
		<td>Lama keluhan</td>
		<td>
			<?php
			$_arrlama = ['< 24 jam','1-7 hari','> 1 minggu','> 1 bulan','Kronis'];
			foreach ($_arrlama as $lama) :
				$sel = ($LAMA_KELUHAN==$lama)?' checked':'';
				echo '<label class="radio-inline font-weight-normal"><input type="radio" class="simple" value="'.htmlspecialchars($lama).'" name="sellama_keluhan" '.$sel.'> '.$lama.'</label> &nbsp;';
			endforeach;
			?>
		</td>
	</tr>
	<tr>
		<td>Apakah ini kunjungan pertama</td>
		<td>
			<?php
			$_arrpertama = ['1'=>'Ya','0'=>'Tidak'];
			foreach ($_arrpertama as $k=>$v) :
				$sel = ($KUNJUNGAN_PERTAMA==$k)?' checked':'';
				echo '<label class="radio-inline font-weight-normal"><input type="radio" class="simple" value="'.$k.'" name="selkunjungan_pertama" '.$sel.'> '.$v.'</label> &nbsp;';
			endforeach;
			?>
			<div id="kunjungan_ke_div" style="<?=($KUNJUNGAN_PERTAMA=='0')?'':'display:none;'?>">
				kunjungan ke- <?=text_('txtkunjungan_ke',$KUNJUNGAN_KE,'10','','[Kunjungan Ke]')?>
				untuk diagnosis: <?=text_('txtdiagnosis_kunjungan',$DIAGNOSIS_KUNJUNGAN,'200','','[Diagnosis Kunjungan]')?>
			</div>
		</td>
	</tr>
	<tr>
		<td>Riwayat penyakit dahulu</td>
		<td>
			<?php
			$_arrdahulu = ['0'=>'Tidak ada','1'=>'Ada :'];
			foreach ($_arrdahulu as $k=>$v) :
				$sel = ($RIWAYAT_PENYAKIT_DAHULU==$k)?' checked':'';
				echo '<label class="radio-inline font-weight-normal"><input type="radio" class="simple" value="'.$k.'" name="selriwayat_dahulu" '.$sel.'> '.$v.'</label> &nbsp;';
			endforeach;
			?>
			<?=text_('txtriwayat_dahulu',$RIWAYAT_PENYAKIT_DAHULU_TEXT,'255','','[Riwayat Penyakit Dahulu]')?>
		</td>
	</tr>
	<tr>
		<td>Alergi</td>
		<td>
			<?php
			foreach ($_arrdahulu as $k=>$v) :
				$sel = ($RIWAYAT_ALERGI==$k)?' checked':'';
				echo '<label class="radio-inline font-weight-normal"><input type="radio" class="simple" value="'.$k.'" name="selalergi_skrining" '.$sel.'> '.$v.'</label> &nbsp;';
			endforeach;
			?>
			<?=text_('txtalergi_skrining',$RIWAYAT_ALERGI_TEXT,'255','','[Alergi]')?>
		</td>
	</tr>
	<tr>
		<td>TTV</td>
		<td>
			<table width="100%" class="table-sm">
				<tr>
					<td>TD : <?=text_awalan_satuan('txttd_sistole',$TD_SISTOLIK,'5','required col-3','[Tekanan Darah Sistole]','Sistole','mmHg')?>
						<?=text_awalan_satuan('txttd_diastole',$TD_DIASTOLIK,'5','required col-3','[Tekanan Darah Diastole]','Diastole','mmHg')?></td>
					<td>N: <?=text_number_satuan('txtnadi',$NADI,'5','required col-3','[Nadi]','x/menit')?></td>
					<td>RR: <?=text_number_satuan('txtrr',$RR,'5','required col-3','[RR]','x/menit')?></td>
				</tr>
				<tr>
					<td>S: <?=text_number_satuan('txtsuhu',$SUHU,'5','required col-3','[Suhu]','<sup style="margin-top:0.7em">o</sup>C')?></td>
					<td>SpO2: <?=text_number_satuan('txtspo2',$SPO2,'5','required col-3','[SpO2]',' % ')?></td>
					<td></td>
				</tr>
			</table>
		</td>
	</tr>
</table>

<table class="table table-bordered table-hover table-sm" width="100%">
	<tr class="bg-teal">
		<td colspan="2"><strong>C. Skrining khusus rawat jalan</strong></td>
	</tr>
	<tr>
		<td width="25%">Skrining TBC (batuk >2 minggu, Demam, BB turun, keringat malam)</td>
		<td>
			<?php
			$_arrtbc = ['Tidak ada gejala'=>'Tidak ada gejala','Ada 1 gejala'=>'Ada 1 gejala','Ada >= 2 gejala'=>'Ada ≥ 2 gejala → pisahkan, pakai masker, koordinasi dengan poli TB'];
			foreach ($_arrtbc as $k=>$v) :
				$sel = ($SKR_TBC==$k)?' checked':'';
				echo '<div><label class="radio-inline font-weight-normal"><input type="radio" class="simple" value="'.htmlspecialchars($k).'" name="selskr_tbc" '.$sel.'> '.$v.'</label></div>';
			endforeach;
			?>
		</td>
	</tr>
	<tr>
		<td>Skrining nyeri</td>
		<td>
			Skala nyeri (NRS): <?=text_number('txtskr_nyeri_nrs',$SKR_NYERI_NRS,'3','col-2','[Skala Nyeri 0-10]')?> /10<br>
			<?php
			$_arrnyeri = ['0'=>'Tidak nyeri (0)','Ringan (1-3)'=>'Ringan (1-3)','Sedang (4-6)'=>'Sedang (4-6)','Berat (7-10)'=>'Berat (7-10)'];
			foreach ($_arrnyeri as $k=>$v) :
				$sel = ($SKR_NYERI_KATEGORI==$k)?' checked':'';
				echo '<label class="radio-inline font-weight-normal"><input type="radio" class="simple" value="'.htmlspecialchars($k).'" name="selskr_nyeri_kat" '.$sel.'> '.$v.'</label> &nbsp;';
			endforeach;
			?>
		</td>
	</tr>
	<tr>
		<td>Skrining risiko jatuh</td>
		<td>
			<?php
			$_arrjatuh = ['Risiko rendah'=>'Risiko rendah','Risiko sedang'=>'Risiko sedang','Risiko tinggi'=>'Risiko tinggi → pasang gelang kuning, berikan pendampingan'];
			foreach ($_arrjatuh as $k=>$v) :
				$sel = ($SKR_JATUH==$k)?' checked':'';
				echo '<div><label class="radio-inline font-weight-normal"><input type="radio" class="simple" value="'.htmlspecialchars($k).'" name="selskr_jatuh" '.$sel.'> '.$v.'</label></div>';
			endforeach;
			?>
		</td>
	</tr>
	<tr>
		<td>Skrining geriatri (usia ≥ 60 th)</td>
		<td>
			<?php
			$_arrgeri = ['Tidak berlaku'=>'Tidak berlaku','Tidak ada gangguan'=>'Tidak ada gangguan','Gangguan kognitif'=>'Gangguan kognitif → rujuk poli geriatri'];
			foreach ($_arrgeri as $k=>$v) :
				$sel = ($SKR_GERIATRI==$k)?' checked':'';
				echo '<div><label class="radio-inline font-weight-normal"><input type="radio" class="simple" value="'.htmlspecialchars($k).'" name="selskr_geriatri" '.$sel.'> '.$v.'</label></div>';
			endforeach;
			?>
			<div>diterapkan → Skor AMT: <?=text_number('txtskor_amt',$SKOR_AMT,'3','col-2','[Skor AMT 0-10]')?> /10</div>
		</td>
	</tr>
</table>

<table class="table table-bordered table-hover table-sm" width="100%">
	<tr class="bg-teal">
		<td colspan="2"><strong>D. Keputusan Skrining</strong></td>
	</tr>
	<tr>
		<td colspan="2">
			<?php
			$_arrkeputusan = ['LAYANI DI POLI TUJUAN'=>'LAYANI DI POLI TUJUAN','ALIHKAN KE POLI LAIN'=>'ALIHKAN KE POLI LAIN','RAWAT INAP'=>'RAWAT INAP','RUJUK RS LAIN'=>'RUJUK RS LAIN'];
			foreach ($_arrkeputusan as $k=>$v) :
				$sel = ($KEPUTUSAN==$k)?' checked':'';
				echo '<label class="radio-inline font-weight-normal"><input type="radio" class="simple required" value="'.htmlspecialchars($k).'" name="selkeputusan" '.$sel.'> '.$v.'</label> &nbsp;';
			endforeach;
			?>
			<div class="mt-1">Alasan Keputusan :</div>
			<?=textarea_('txtalasan_keputusan',$ALASAN_KEPUTUSAN,'255','')?>
		</td>
	</tr>
	
</table>
