<div class="text-bold text-center pt-2 mb-2"> ---------- YANG BERSANGKUTAN DINYATAKAN TELAH MENINGGAL DUNIA ---------- </div>
<table class="table table-bordered table-hover" width="100%">
    <tr>
    <td width="15%">Status Kependudukan</td>
    <td width="35%"><?php 
		$array_item = ['Penduduk Tetap'=>'1','Bukan Penduduk Tetap'=>'2'];
		echo radio_keyval('selstatus_kependudukan', @$STATUS_KEPENDUDUKAN, $array_item, '');
		?></td>
    <td width="15%">Waktu Meninggal</td>
    <td width="35%"><?php echo text_datetime('txttgl_meninggal',@$TGL_MENINGGAL,'40','required','Waktu Meninggal'); ?> </td>
  </tr>
  <tr>
    <td>Umur Saat Meninggal</td>
    <td><?=text_('txtumur_meninggal',@$UMUR_MENINGGAL,'200','required','[Umur Saat Meninggal]')?></td>
    <td>Lahir Mati</td>
    <td><?=radio_ya_tidak_1('sellahir_mati',@$LAHIR_MATI,'')?></td>
  </tr>
    <tr>
    <td>Bila yang meninggal wanita umur 10-59 tahun, Almarhumah dalam keadaan</td>
    <td> <?php 
		$array_item = ['Hamil'=>'1','Bersalin'=>'2','Nifas (masa sampai 2 bln setelah bersalin/abortus)'=>'3','Lainnya'=>'4'];
		echo radio_with_text_1('meninggal_wanita',@$MENINGGAL_WANITA,$array_item,'');
		?></td>
    <td>Lama dirawat di Rumah Sakit</td>
    <td><?=text_('sellama_dirawat',@$LAMA_DIRAWAT,'100','required','[Lama dirawat di Rumah Sakit]')?> </td>
  </tr>
	</tr>
    <tr>
    <td>DOA</td>
    <td> <?=radio_ya_tidak_1('seldoa',@$DOA,'')?></td>
    <td>Tempat Meninggal</td>
    <td><?php		//$array_item = ['Rumah Sakit'=>'1','Rumah Bersalin'=>'2','Puskesmas'=>'3','Rumah Tinggal'=>'4','Lainnya (Termasuk meninggal di perjalanan/DOA)'=>'5'];
		$array_item = ['Rumah Sakit'=>'1','Lainnya (Termasuk meninggal di perjalanan/DOA)'=>'5'];
		echo radio_with_text_1('tempat_meninggal',@$TEMPAT_MENINGGAL,$array_item,'required');?></td>
  </tr>
</table>

<table class="table table-bordered table-hover" width="100%">
	<tr>
	  <td colspan="4">PENYEBAB KEMATIAN</td>
	</tr>
	<tr>
		<td width="15%">Dasar Diagnosa</td>
		<td width="35%"><?php		$array_item = ['Rekam Medis'=>'1','Pemeriksaan Luar Jenazah'=>'2','Autopsi Forensik'=>'3','Autopsi Verbal'=>'4',
'Pemeriksaan Luar Jenazah'=>'5','Surat Keterangan Lainnya'=>'6'];
		echo checkbox_1('seldasar_diagnosa',@$DASAR_DIAGNOSA,$array_item,'required');?> </td>
		<td width="15%">Kelompok Penyebab Kematian ( PENYAKIT / GANGGUAN ) </td>
		<td width="35%">
		<?php		$array_item = ['Penyakit khusus'=>'1','Cedera kecelakaan lalu lintas'=>'2','Penyakit menular'=>'3','Cedera kecelakaan kerja'=>'4',
		'Penyakit tidak menular'=>'5','Gangguan perinatal (0-6 hari)'=>'6','Gangguan maternal (kehamilan/persalinan/nifas)'=>'7','Cedera lainnya'=>'8'];
		echo radio_with_text_1('penyebab_kematian',@$KELOMPOK_PENYEBAB_KEMATIAN,$array_item,'required');?>  </td>
	</tr>
</table>
<table class="table table-bordered table-hover" width="100%">
	<tr>
		<td width="5%">A.</td>
		<td width="45%"> Kematian 7 (tujuh) hari ke atas</td>
		<td width="25%">Selang waktu mulai terjadinya penyakit sampai meninggal</td>
		<td width="25%">ICD Code</td>
	</tr>
	<tr>
		<td>I</td>
		<td>Penyebab Kematian</td>
		<td></td>
		<td></td>
	</tr>
	<tr>
		<td>a)</td>
		<td><?=text_('txtpenyebab_kematian_1',@$penyebab_kematian[0],'100','required','[Penyebab Kematian]')?></td>
		<td><?=text_('txtselang_waktu_1',@$selang_waktu[0],'100','required','[Selang Waktu]')?></td>
		<td><?=text_('txticd_code_1',@$icd_code[0],'100','','[ICD Code]')?></td>
	</tr>
	<tr>
		<td>b)</td>
		<td><?=text_('txtpenyebab_kematian_2',@$penyebab_kematian[1],'100','','[Penyebab Kematian]')?></td>
		<td><?=text_('txtselang_waktu_2',@$selang_waktu[1],'100','','[Selang Waktu]')?></td>
		<td><?=text_('txticd_code_2',@$icd_code[1],'100','','[ICD Code]')?></td>
	</tr>
	<tr>
		<td>c)</td>
		<td><?=text_('txtpenyebab_kematian_3',@$penyebab_kematian[2],'100','','[Penyebab Kematian]')?></td>
		<td><?=text_('txtselang_waktu_3',@$selang_waktu[2],'100','','[Selang Waktu]')?></td>
		<td><?=text_('txticd_code_3',@$icd_code[2],'100','','[ICD Code]')?></td>
	</tr>
	<tr>
		<td>d)</td>
		<td><?=text_('txtpenyebab_kematian_4',@$penyebab_kematian[3],'100','','[Penyebab Kematian]')?></td>
		<td><?=text_('txtselang_waktu_4',@$selang_waktu[3],'100','','[Selang Waktu]')?></td>
		<td><?=text_('txticd_code_4',@$icd_code[3],'100','','[ICD Code]')?></td>
	</tr>
	<tr>
		<td>II</td>
		<td>Penyakit/kondisi lain yang berkontribusi namun dak berhubungan dengan I ( a - d ) <br>
				<?=text_('txtpenyakit_lain',@$PENYAKIT_LAIN,'200','','[Penyakit Lain]')?>
		</td>
		<td><br><?=text_('txtselang_waktu_lain',@$SELANG_WAKTU_LAIN,'200','','[Selang Waktu Lain]')?></td>
		<td><br><?=text_('txticd_code_lain',@$ICD_CODE_LAIN,'200','','[ICD Code Lain]')?></td>
	</tr>
	<tr>
		<td>B</td>
		<td>Kematian 0-6 hari, termasuk lahir mati</td>
		<td></td>
		<td></td>
	</tr>
	<tr>
		<td>a)</td>
		<td>Penyebab Utama Bayi <br>
	<?=text_('txtpenyebab_utama_bayi',@$PENYEBAB_UTAMA_BAYI,'200','','[Penyebab Utama Bayi]')?>
		</td>
		<td><br><?=text_('txtwaktu_utama_bayi',@$WAKTU_UTAMA_BAYI,'200','','Selang Waktu Utama Bayi]')?></td>
		<td><br><?=text_('txticd_utama_bayi',@$ICD_UTAMA_BAYI,'200','','[ICD Code Utama Bayi]')?></td>
	</tr>
	<tr>
		<td>b)</td>
		<td>Penyebab Lain Bayi <br> <?=text_('txtpenyebab_lain_bayi',@$PENYEBAB_LAIN_BAYI,'200','','[Penyebab Lain Bayi]')?></td>
		<td><br> <?=text_('txtwaktu_lain_bayi',@$WAKTU_LAIN_BAYI,'200','','[Selang Waktu Lain Bayi]')?></td>
		<td><br> <?=text_('txticd_lain_bayi',@$ICD_LAIN_BAYI,'200','','[ICD Code Lain Bayi]')?></td>
	</tr>
	<tr>
		<td>c)</td>
		<td>Penyebab Utama Ibu <br> <?=text_('txtpenyebab_utama_ibu',@$PENYEBAB_UTAMA_IBU,'200','','[Penyebab Utama Ibu]')?></td>
		<td><br><?=text_('txtwaktu_utama_ibu',@$WAKTU_UTAMA_IBU,'200','','[Selang Waktu Utama Ibu]')?></td>
		<td><br><?=text_('txticd_utama_ibu',@$ICD_UTAMA_IBU,'200','','[ICD Code Utama Ibu]')?></td>
	</tr>
	<tr>
		<td>d)</td>
		<td>Penyebab Lain Ibu <br> <?=text_('txtpenyebab_lain_ibu',@$PENYEBAB_LAIN_IBU,'200','','[Penyebab Lain Ibu]')?></td>
		<td><br><?=text_('txtwaktu_lain_ibu',@$WAKTU_LAIN_IBU,'200','','[Selang Waktu Lain Ibu]')?></td>
		<td><br><?=text_('txticd_lain_ibu',@$ICD_LAIN_IBU,'200','','[ICD Code Lain Ibu]')?></td>
	</tr>
	
</table>
<table class="table table-bordered table-hover" width="100%">
	<tr>
		<td width="15%">FUCoD</td>
		<td width="35%"><?=text_('txtfucod',@$FUCOD,'200','','[FUCoD]')?></td>
		<td width="15%">ICD Code FUCoD</td>
		<td width="35%"><?=text_('txticd_fucod',@$ICD_FUCOD,'200','','[ICD Code FUCoD]')?></td>
	</tr>
	<tr>
		<td>Pihak yang menerima</td>
		<td><?=text_('txtpihak_menerima',@$PIHAK_YANG_MENERIMA,'200','required','[Pihak yang menerima]')?>
		<div id="dsp_ttd"><?=$this->simrs->dsp_ttd_pj_pasien($idxpasien)?></div>
	  <?=btn_custom_small('btn_ttd','Ambil TTD','btn-info mt-2','<i class="fa fa-signature"></i>')?>
	</td>
		<td>Dokter yang menerangkan</td>
		<td><?=$this->simrs->get_alldokter_1(@$KDDOKTER,1,'seldokter_pemeriksa')?></td>
	</tr>
		<tr>
		<td>Hubungan dengan Jenazah</td>
		<td><?=text_('txthubungan_jenazah',@$HUBUNGAN_DENGAN_JENAZAH,'200','required','[Hubungan Dengan Jenazah]')?></td>
		<td></td>
		<td></td>
	</tr>
</table>	
<script>
	var cache = {}; 
$("input[name^='txticd_code_'],input[name^='txticd_utama_bayi'],input[name^='txticd_lain_bayi'],input[name^='txticd_utama_ibu'],input[name^='txticd_lain_ibu'],input[name^='txticd_fucod']").autocomplete({
minLength: 3,
delay: 300,
source: function( request, response ) {

var term = request.term;
if ( term in cache ) {
response( cache[ term ] );
return;
}
$.getJSON( "<?=base_url()?>ajaxload/autocomplete_icd10_full", request, function( data, status, xhr ) {
cache[ term ] = data;
response( data );
 
});
},
select: function(event, ui) {
      $(this).val(ui.item.value);
      
 },
  
 close: function( event, ui ) {
    $(this).data().term = null;
 } 

});

</script>
