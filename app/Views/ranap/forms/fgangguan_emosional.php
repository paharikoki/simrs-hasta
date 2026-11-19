<table width="100%" class="table table-bordered table-hover">
  <tr>
    <td width="20%">Tgl & Jam Asesmen</td>
    <td><?=text_datetime('txttgl_asesmen',$JAM_MULAI,'20','required','[Tanggal & Jam Asesmen]')?> </td>
    <td width="20%">Pemeriksa</td>
    <td><?=$this->lapp->getperawat($IDPERAWAT,'1')?></td>
  </tr>
</table>
<table width="100%" class="table table-bordered table-hover">
  <tbody>
    <tr class="bg-teal">
      <td colspan="6">Asesmen Risiko Bunuh Diri</td>
    </tr>
    <tr class="text-bold">
      <td width="20%" align="center">Riwayat</td>
      <td width="20%" align="center">&nbsp;</td>
      <td width="10%" align="center">Skor</td>
      <td width="20%" align="center">Saat Ini</td>
      <td width="20%" align="center">&nbsp;</td>
      <td width="10%" align="center">Skor</td>
    </tr>
    <tr>
      <td>Tinggal hidup sendiri</td>
      <td>
      <?php $array_item=['Ya'=>'1','Tidak'=>'0']; 
      	echo radio_keyval_simple_skoring('selbunuhdiri1_1',$BUNUHDIRI1_1,$array_item,'required');
        $tidak_tahu ='<label class="radio-inline font-weight-normal"><input type="radio" name="selbunuhdiri1_1" id="selbunuhdiri1_1" value="null" checked="" class="simple required" data-skor=""> Tidak Tahu &nbsp; </label>';
			  //echo $tidak_tahu;
      ?>
      </td>
      <td><span id="skor_bunuhdiri1_1"><?=$BUNUHDIRI1_1?></span</td>
      <td>Mengungkapkan ide bunuh diri</td>
      <td>  <?php 
      	echo radio_keyval_simple_skoring('selbunuhdiri2_1',$BUNUHDIRI2_1,$array_item,'required');
       
      ?></td>
		  <td><span id="skor_bunuhdiri2_1"><?=$BUNUHDIRI2_1?></span></td>
    </tr>
    <tr>
      <td>Riwayat upaya bunuh diri</td>
      <td><?=radio_keyval_simple_skoring('selbunuhdiri1_2',$BUNUHDIRI1_2,$array_item,'')?></td>
		<td><span id="skor_bunuhdiri1_2"><?=$BUNUHDIRI1_2?></span></td>
      <td>Memiliki rencana/maksud bunuh diri</td>
      <td><?=radio_keyval_simple_skoring('selbunuhdiri2_2',$BUNUHDIRI2_2,$array_item,'')?></td>
      <td><span id="skor_bunuhdiri2_2"><?=$BUNUHDIRI2_2?></span></td>
    </tr>
    <tr>
      <td>Riwayat keluarga bunuh diri</td>
      <td><?=radio_keyval_simple_skoring('selbunuhdiri1_3',$BUNUHDIRI1_3,$array_item,'')?></td>
      <td><span id="skor_bunuhdiri1_3"><?=$BUNUHDIRI1_3?></span></td>
      <td>Mengungkapkan stress yang berat</td>
      <td><?=radio_keyval_simple_skoring('selbunuhdiri2_3',$BUNUHDIRI2_3,$array_item,'')?></td>
      <td><span id="skor_bunuhdiri2_3"><?=$BUNUHDIRI2_3?></span></td>
    </tr>
    <tr>
      <td>Adanya diagnosa gangguan jiwa</td>
      <td><?=radio_keyval_simple_skoring('selbunuhdiri1_4',$BUNUHDIRI1_4,$array_item,'')?></td>
      <td><span id="skor_bunuhdiri1_4"><?=$BUNUHDIRI1_4?></span></td>
      <td>Keputusasaan</td>
      <td><?=radio_keyval_simple_skoring('selbunuhdiri2_4',$BUNUHDIRI2_4,$array_item,'')?></td>
      <td><span id="skor_bunuhdiri2_4"><?=$BUNUHDIRI2_4?></span></td>
    </tr>
    <tr>
      <td>Penyakit/disabilitas berat</td>
      <td><?=radio_keyval_simple_skoring('selbunuhdiri1_5',$BUNUHDIRI1_5,$array_item,'')?></td>
      <td><span id="skor_bunuhdiri1_5"><?=$BUNUHDIRI1_5?></span></td>
      <td>Peristiwa/kejadian signifikan akhir akfir ini</td>
      <td><?=radio_keyval_simple_skoring('selbunuhdiri2_5',$BUNUHDIRI2_5,$array_item,'')?></td>
      <td><span id="skor_bunuhdiri2_5"><?=$BUNUHDIRI2_5?></span></td>
    </tr>
    <tr>
      <td>Berpisah/duda/cerai</td>
      <td><?=radio_keyval_simple_skoring('selbunuhdiri1_6',$BUNUHDIRI1_6,$array_item,'')?></td>
      <td><span id="skor_bunuhdiri1_6"><?=$BUNUHDIRI1_6?></span></td>
      <td>Berkurangnya/kehilangan untuk kontrol diri</td>
      <td><?=radio_keyval_simple_skoring('selbunuhdiri2_6',$BUNUHDIRI2_6,$array_item,'')?></td>
      <td><span id="skor_bunuhdiri2_6"><?=$BUNUHDIRI2_6?></span></td>
    </tr>
    <tr>
      <td>Kehilangan pekerjaan/pensiun/tidak punya pekerjaan</td>
      <td><?=radio_keyval_simple_skoring('selbunuhdiri1_7',$BUNUHDIRI1_7,$array_item,'')?></td>
      <td><span id="skor_bunuhdiri1_7"><?=$BUNUHDIRI1_7?></span></td>
      <td>Penggunaan NAPZA</td>
      <td><?=radio_keyval_simple_skoring('selbunuhdiri2_7',$BUNUHDIRI2_7,$array_item,'')?></td>
      <td><span id="skor_bunuhdiri2_7"><?=$BUNUHDIRI2_7?></span></td>
    </tr>
    <tr>
      <td colspan="2" align="right">Skor</td>
      <td>
       
        <span id="total_bunuhdiri1" ><?=$BUNUHDIRI1_SKOR?></span></td>
      <td colspan="2" align="right">Skor</td>
     
      <td><span id="total_bunuhdiri2"><?=$BUNUHDIRI2_SKOR?></span></td>
    </tr>
    <tr>
      <td colspan="6">
      <?=hidden_('txttotal_bunuhdiri1',$BUNUHDIRI1_SKOR)?>  
      <?=hidden_('txttotal_bunuhdiri2',$BUNUHDIRI2_SKOR)?>
      <?=hidden_('txttotal_all_bunuhdiri',$BUNUHDIRI_TOTAL_SKOR)?>
		  Total Skor : <span id="total_all_bunuhdiri"  class="text-bold"><?=$BUNUHDIRI_TOTAL_SKOR?></span>
    
		  &nbsp; &nbsp; Kesimpulan : <span id="kesimpulan_bunuhdiri"  class="text-bold">
       <?php echo $this->lapp->skor_gangguan_emosi($BUNUHDIRI_TOTAL_SKOR); ?>
      </span></td>
    </tr>
  </tbody>
</table>
<table width="100%" class="table table-bordered table-hover">
  <tbody>
    <tr class="bg-teal">
      <td colspan="6">Asesmen Risiko Mencederai / Perilaku Kekerasan</td>
    </tr>
    <tr class="text-bold">
      <td width="20%" align="center">Riwayat</td>
      <td width="20%" align="center">&nbsp;</td>
      <td width="10%" align="center">Skor</td>
      <td width="20%" align="center">Saat Ini</td>
      <td width="20%" align="center">&nbsp;</td>
      <td width="10%" align="center">Skor</td>
    </tr>
    <tr>
      <td>Insiden kekerasan baru-baru ini</td>
      <td><?=radio_keyval_simple_skoring('selkekerasan1_1',$KEKERASAN1_1,$array_item,'required')?></td>
      <td><span id="skor_kekerasan1_1"><?=$KEKERASAN1_1?></span></td>
      <td>Mengekspresikan ide untuk melukai orang lain</td>
      <td><?=radio_keyval_simple_skoring('selkekerasan2_1',$KEKERASAN2_1,$array_item,'')?></td>
      <td><span id="skor_kekerasan1_1"><?=$KEKERASAN1_1?></span></td>
    </tr>
    <tr>
      <td>Riwayat penggunaan senjata</td>
      <td><?=radio_keyval_simple_skoring('selkekerasan1_2',$KEKERASAN1_2,$array_item,'')?></td>
      <td><span id="skor_kekerasan1_2"><?=$KEKERASAN1_2?></span></td>
      <td>Akses untuk melakukan tindakan kekerasan</td>
      <td><?=radio_keyval_simple_skoring('selkekerasan2_2',$KEKERASAN2_2,$array_item,'')?></td>
      <td><span id="skor_kekerasan2_2"><?=$KEKERASAN2_2?></span></td>
    </tr>
    <tr>
      <td>Laki-laki</td>
      <td><?=radio_keyval_simple_skoring('selkekerasan1_3',$KEKERASAN1_3,$array_item,'')?></td>
      <td><span id="skor_kekerasan1_3"><?=$KEKERASAN1_3?></span></td>
      <td>Ide paranoid atau lainnya</td>
      <td><?=radio_keyval_simple_skoring('selkekerasan2_3',$KEKERASAN2_3,$array_item,'')?></td>
      <td><span id="skor_kekerasan2_3"><?=$KEKERASAN2_3?></span></td>
    </tr>
    <tr>
      <td>Usia dibawah 35 tahun</td>
      <td><?=radio_keyval_simple_skoring('selkekerasan1_4',$KEKERASAN1_4,$array_item,'')?></td>
      <td><span id="skor_kekerasan1_4"><?=$KEKERASAN1_4?></span></td>
      <td>Perintah halusinasi untuk tindakan kekerasan</td>
      <td><?=radio_keyval_simple_skoring('selkekerasan2_4',$KEKERASAN2_4,$array_item,'')?></td>
      <td><span id="skor_kekerasan2_4"><?=$KEKERASAN2_4?></span></td>
    </tr>
    <tr>
      <td>Riwayat kriminal</td>
      <td><?=radio_keyval_simple_skoring('selkekerasan1_5',$KEKERASAN1_5,$array_item,'')?></td>
      <td><span id="skor_kekerasan1_5"><?=$KEKERASAN1_5?></span></td>
      <td>Kemarahan, frustasi atau agitasi</td>
      <td><?=radio_keyval_simple_skoring('selkekerasan2_5',$KEKERASAN2_5,$array_item,'')?></td>
      <td><span id="skor_kekerasan2_5"><?=$KEKERASAN2_5?></span></td>
    </tr>
    <tr>
      <td>Riwayatmelakukan tindakan berbahaya atau ide kekerasan</td>
      <td><?=radio_keyval_simple_skoring('selkekerasan1_6',$KEKERASAN1_6,$array_item,'')?></td>
      <td><span id="skor_kekerasan1_6"><?=$KEKERASAN1_6?></span></td>
      <td>Kesenangan untuk ide/tindakan kekerasan</td>
      <td><?=radio_keyval_simple_skoring('selkekerasan2_6',$KEKERASAN2_6,$array_item,'')?></td>
      <td><span id="skor_kekerasan2_6"><?=$KEKERASAN2_6?></span></td>
    </tr>
	<tr>
      <td>Riwayat kekerasan masa kanak - kanak</td>
      <td><?=radio_keyval_simple_skoring('selkekerasan1_7',$KEKERASAN1_7,$array_item,'')?></td>
      <td><span id="skor_kekerasan1_7"><?=$KEKERASAN1_7?></span></td>
      <td>Perilaku seksual yang tidak wajar</td>
      <td><?=radio_keyval_simple_skoring('selkekerasan2_7',$KEKERASAN2_7,$array_item,'')?></td>
      <td><span id="skor_kekerasan2_7"><?=$KEKERASAN2_7?></span></td>
    </tr>
    <tr>
      <td>Kurangnya peran dalam hidup (pekerjaan, hubungan)</td>
      <td><?=radio_keyval_simple_skoring('selkekerasan1_8',$KEKERASAN1_8,$array_item,'')?></td>
      <td><span id="skor_kekerasan1_8"><?=$KEKERASAN1_8?></span></td>
      <td>Berkurangnya/kehilangan untuk kontrol diri</td>
      <td><?=radio_keyval_simple_skoring('selkekerasan2_8',$KEKERASAN2_8,$array_item,'')?></td>
      <td><span id="skor_kekerasan2_8"><?=$KEKERASAN2_8?></span></td>
    </tr>
    <tr>
      <td>Riwayat penggunaan NAPZA</td>
      <td><?=radio_keyval_simple_skoring('selkekerasan1_9',$KEKERASAN1_9,$array_item,'')?></td>
      <td><span id="skor_kekerasan1_9"><?=$KEKERASAN1_9?></span></td>
      <td>Penggunaan NAPZA</td>
      <td><?=radio_keyval_simple_skoring('selkekerasan2_9',$KEKERASAN2_9,$array_item,'')?></td>
      <td><span id="skor_kekerasan2_9"><?=$KEKERASAN2_9?></span></td>
    </tr>
    <tr>
      <td colspan="2" align="right">Skor</td>
      <td>
       
        <span id="total_kekerasan1"><?=$KEKERASAN1_SKOR?></span></td>
      <td colspan="2" align="right">Skor</td>
     
      <td><span id="total_kekerasan2"><?=$KEKERASAN2_SKOR?></span></td>
    </tr>
    <tr>
      <td colspan="6">
      <?=hidden_('txttotal_kekerasan1',$KEKERASAN1_SKOR)?>  
      <?=hidden_('txttotal_kekerasan2',$KEKERASAN2_SKOR)?>
      <?=hidden_('txttotal_all_kekerasan',$KEKERASAN_TOTAL_SKOR)?>
		  Total Skor : <span id="total_all_kekerasan" class="text-bold"><?=$KEKERASAN_TOTAL_SKOR?></span>
    
		  &nbsp; &nbsp; Kesimpulan : <span id="kesimpulan_kekerasan"  class="text-bold">
       <?php echo $this->lapp->skor_gangguan_emosi($KEKERASAN_TOTAL_SKOR); ?>
      </span></td>
    </tr>
  </tbody>
</table>
<table width="100%" class="table table-bordered table-hover">
  <tbody>
    <tr class="bg-teal">
      <td colspan="6">Asesmen Risiko Melarikan Diri</td>
    </tr>
    <tr>
      <td width="20%" align="center">Riwayat</td>
      <td width="20%" align="center">&nbsp;</td>
      <td width="10%" align="center">Skor</td>
      <td width="20%" align="center">Saat Ini</td>
      <td width="20%" align="center">&nbsp;</td>
      <td width="10%" align="center">Skor</td>
    </tr>
    <tr>
      <td>Riwayat melarikan diri</td>
      <td><?=radio_keyval_simple_skoring('sellari1_1',$LARI1_1,$array_item,'required')?></td>
      <td><span id="skor_lari1_1"><?=$LARI1_1?></span></td>
      <td>Anti treatment/insigth jelek</td>
      <td><?=radio_keyval_simple_skoring('sellari2_1',$LARI2_1,$array_item,'')?></td>
      <td><span id="skor_lari2_1"><?=$LARI2_1?></span></td>
    </tr>
    <tr>
      <td>Riwayat penolakan pengobatan/ketidakpatuhan</td>
      <td><?=radio_keyval_simple_skoring('sellari1_2',$LARI1_2,$array_item,'')?></td>
      <td><span id="skor_lari1_2"><?=$LARI1_2?></span></td>
      <td>Penggunaan NAPZA</td>
      <td><?=radio_keyval_simple_skoring('sellari2_2',$LARI2_2,$array_item,'')?></td>
      <td><span id="skor_lari2_2"><?=$LARI2_2?></span></td>
    </tr>
    <tr>
      <td>Usia ≤ 35 tahun</td>
      <td><?=radio_keyval_simple_skoring('sellari1_3',$LARI1_3,$array_item,'')?></td>
      <td><span id="skor_lari1_3"><?=$LARI1_3?></span></td>
      <td>Kebosanan</td>
      <td><?=radio_keyval_simple_skoring('sellari2_3',$LARI2_3,$array_item,'')?></td>
      <td><span id="skor_lari2_3"><?=$LARI2_3?></span></td>
    </tr>
    <tr>
      <td>Laki -laki</td>
      <td><?=radio_keyval_simple_skoring('sellari1_4',$LARI1_4,$array_item,'')?></td>
      <td><span id="skor_lari1_4"><?=$LARI1_4?></span></td>
      <td>Perintah halusnasi untuk melarikan diri</td>
      <td><?=radio_keyval_simple_skoring('sellari2_4',$LARI2_4,$array_item,'')?></td>
      <td><span id="skor_lari2_4"><?=$LARI2_4?></span></td>
    </tr>
    <tr>
      <td>Diagnosis shizophrenia</td>
      <td><?=radio_keyval_simple_skoring('sellari1_5',$LARI1_5,$array_item,'')?></td>
      <td><span id="skor_lari1_5"><?=$LARI1_5?></span></td>
      <td>Berkurangnya/kehilangan kontrol diri (dementia)</td>
      <td><?=radio_keyval_simple_skoring('sellari2_5',$LARI2_5,$array_item,'')?></td>
      <td><span id="skor_lari2_5"><?=$LARI2_5?></span></td>
    </tr>
    <tr>
      <td>Belum nikah</td>
      <td><?=radio_keyval_simple_skoring('sellari1_6',$LARI1_6,$array_item,'')?></td>
      <td><span id="skor_lari1_6"><?=$LARI1_6?></span></td>
      <td>Perilaku seksual yang tidak wajar</td>
      <td><?=radio_keyval_simple_skoring('sellari2_6',$LARI2_6,$array_item,'')?></td>
      <td><span id="skor_lari2_6"><?=$LARI2_6?></span></td>
    </tr>
	  <tr>
      <td>Riwayat penggunaan NAPZA</td>
      <td><?=radio_keyval_simple_skoring('sellari1_7',$LARI1_7,$array_item,'')?></td>
      <td><span id="skor_lari1_7"><?=$LARI1_7?></span></td>
      <td>Kemarahan/frustasi</td>
      <td><?=radio_keyval_simple_skoring('sellari2_7',$LARI2_7,$array_item,'')?></td>
      <td><span id="skor_lari2_7"><?=$LARI2_7?></span></td>
    </tr>
    <tr>
      <td>Diagnosis gangguan kepribadian</td>
      <td><?=radio_keyval_simple_skoring('sellari1_8',$LARI1_8,$array_item,'')?></td>
      <td><span id="skor_lari1_8"><?=$LARI1_8?></span></td>
      <td>Ketakutan perawatan</td>
      <td><?=radio_keyval_simple_skoring('sellari2_8',$LARI2_8,$array_item,'')?></td>
      <td><span id="skor_lari2_8"><?=$LARI2_8?></span></td>
    </tr>  
    <tr>
      <td>Riwayat kriminal</td>
      <td><?=radio_keyval_simple_skoring('sellari1_9',$LARI1_9,$array_item,'required')?></td>
      <td><span id="skor_lari1_9"><?=$LARI1_9?></span></td>
      <td>Berencana untuk melarikan diri</td>
      <td><?=radio_keyval_simple_skoring('sellari2_9',$LARI2_9,$array_item,'required')?></td>
      <td><span id="skor_lari2_9"><?=$LARI2_9?></span></td>
    </tr>
    <tr>
      <td colspan="2" align="right">Skor</td>
      <td>
       
        <span id="total_lari1"><?=$LARI1_SKOR?></span></td>
      <td colspan="2" align="right">Skor</td>
     
      <td><span id="total_lari2"><?=$LARI2_SKOR?></span></td>
    </tr>
    <tr>
      <td colspan="6">
      <?=hidden_('txttotal_lari1',$LARI1_SKOR)?>  
      <?=hidden_('txttotal_lari2',$LARII2_SKOR)?>
      <?=hidden_('txttotal_all_lari',$LARI_TOTAL_SKOR)?>
		  Total Skor : <span id="total_all_lari" class="text-bold"><?=$LARI_TOTAL_SKOR?></span>
    
		  &nbsp; &nbsp; Kesimpulan : <span id="kesimpulan_lari"  class="text-bold">
       <?php echo $this->lapp->skor_gangguan_emosi($LARI_TOTAL_SKOR); ?>
      </span></td>
    </tr>
  </tbody>
</table>
<table class="table table-bordered table-hover" width="100%">
  <tr>
    <td width="20%">Diagnosa Keperawatan</td>
    <td><?php $i =1;

$qh = $this->mrajal->get_diagnosakep();

if ($qh->getNumRows() > 0 ) { 
?>
<table width="100%" class="table table-bordered table-hover table-striped" id="listdata">
  
  <thead>
    <tr class="bg-cyan">
      <th width="5%">No</th>
      <th width="60%">Nama Diagnosis</th>
      <th width="35%">Kategori</th>
    </tr>
    </thead>
    <tbody>
   <?php foreach ($qh->getResultArray() as $rh) { 
     $_arrk = explode("#",@$DIAGNOSA_KEPERAWATAN); 
     $sel = (in_array($rh['KODE'],$_arrk,true))?' checked':'';
    ?>
    <tr>
      <td><?=$i?></td>
      <td><label class="checkbox-inline font-weight-normal">
      <input type="checkbox" name="seldiag[]" id="seldiag" class="text" value="<?=trim($rh['KODE'])?>" <?=$sel?>> <?=$rh['NAMA_DIAGNOSIS']?></label></td>
      <td><?=$rh['NAMAKATEGORI']?></td>
    </tr>
    <?php $i++; } ?>
   </tbody>
</table> 
<?php } ?></td>
  </tr>
</table>
<?=hidden_('txtdiagpilih',$DIAGNOSA_KEPERAWATAN)?>
<p>&nbsp;</p>
<script>
 /* s: skoring risiko bunuh diri */
$('input[id^="selbunuhdiri1_"], input[id^="selbunuhdiri2_"]').on('change', function() { 
	var total_bunuhdiri1  = 0;
	var bunuhdiri1 =0 ;
	$('input[id^="selbunuhdiri1_"]:checked').each(function() {
			var bunuhdiri1 = getNum(parseInt($(this).attr('data-skor'))) || 0;
			total_bunuhdiri1 += bunuhdiri1;
			var id1 = $(this).attr('id').split('_');
			$('span#skor_bunuhdiri1_' + id1[1]).text(bunuhdiri1);
	});
  $('#total_bunuhdiri1').text(total_bunuhdiri1);

  var total_bunuhdiri2  = 0;
	var bunuhdiri2 =0 ;
	$('input[id^="selbunuhdiri2_"]:checked').each(function() {
			var bunuhdiri2 = getNum(parseInt($(this).attr('data-skor'))) || 0;
			total_bunuhdiri2 += bunuhdiri2;
			var id2 = $(this).attr('id').split('_');
			$('span#skor_bunuhdiri2_' + id2[1]).text(bunuhdiri2);
	});
  $('#total_bunuhdiri1').text(total_bunuhdiri1);
  $('#total_bunuhdiri2').text(total_bunuhdiri2);
  var total_all = '';
  var total_all = total_bunuhdiri1 + total_bunuhdiri2;

	$('span#total_all_bunuhdiri').text(total_all);
	if (total_all!='' && total_all< 7) {
		 var hasil_bunuhdiri ='Risiko Rendah';
     var kesimpulan = '<br>Asuhan Keperawatan:<br>1. Rawat jalan dan pemberian terapi<br> 2. Advise untuk mengenali tanda-tanda perburukan dan segera datang untuk kontrol ulang<br>3. Psikoterapi<br>';
	 } else if (total_all>=7 && total_all< 14){
			var hasil_bunuhdiri ='Risiko Sedang';	 
      var kesimpulan = '<br> Rencana Asuhan : <br>1. Pertimbangkan untuk rawat inap dengan memperhatikan faktor risiko : tinggal sendiri / adanya riwayat bunuh diri / kekerasan / melarikan diri sebelumnya<br>2. Pemakaian restrain<br>';
	 } else if (total_all>=14){
			var hasil_bunuhdiri = 'Risiko Tinggi'; 	
      var kesimpulan = '<br> Rencana Asuhan : <br>1. Sangat direkomendasiakn untuk rawat inap <br> 2. Ruang isolasi<br> 3. Pemakaian restrain<br> 4. Observasi ketat<br>'; 
	 } 

	 $('#kesimpulan_bunuhdiri').html(hasil_bunuhdiri+' '+kesimpulan);	

	 $('input#txttotal_bunuhdiri1').val(total_bunuhdiri1);	
   $('input#txttotal_bunuhdiri2').val(total_bunuhdiri2);	
   $('input#txttotal_all_bunuhdiri').val(total_all);	

});
 /* e: skoring risiko bunuh diri */
 /* s: skoring risiko kekerasan */
$('input[id^="selkekerasan1_"], input[id^="selkekerasan2_"]').on('change', function() { 
	var total_kekerasan1  = 0;
	var kekerasan1 =0 ;
	$('input[id^="selkekerasan1_"]:checked').each(function() {
			var kekerasan1 = getNum(parseInt($(this).attr('data-skor'))) || 0;
			total_kekerasan1 += kekerasan1;
			var id1 = $(this).attr('id').split('_');
			$('span#skor_kekerasan1_' + id1[1]).text(kekerasan1);
	});
  $('#total_kekerasan1').text(total_kekerasan1);

  var total_kekerasan2  = 0;
	var kekerasan2 =0 ;
	$('input[id^="selkekerasan2_"]:checked').each(function() {
			var kekerasan2 = getNum(parseInt($(this).attr('data-skor'))) || 0;
			total_kekerasan2 += kekerasan2;
			var id2 = $(this).attr('id').split('_');
			$('span#skor_kekerasan2_' + id2[1]).text(kekerasan2);
	});
  $('#total_kekerasan1').text(total_kekerasan1);
  $('#total_kekerasan2').text(total_kekerasan2);
  var total_all = '';
  var total_all = total_kekerasan1 + total_kekerasan2;

	$('span#total_all_kekerasan').text(total_all);
	if (total_all!='' && total_all< 7) {
		 var hasil_kekerasan ='Risiko Rendah';
     var kesimpulan = '<br>Asuhan Keperawatan:<br>1. Rawat jalan dan pemberian terapi<br> 2. Advise untuk mengenali tanda-tanda perburukan dan segera datang untuk kontrol ulang<br>3. Psikoterapi<br>';
	 } else if (total_all>=7 && total_all< 14){
			var hasil_kekerasan ='Risiko Sedang';	 
      var kesimpulan = '<br> Rencana Asuhan : <br>1. Pertimbangkan untuk rawat inap dengan memperhatikan faktor risiko : tinggal sendiri / adanya riwayat bunuh diri / kekerasan / melarikan diri sebelumnya<br>2. Pemakaian restrain<br>';
	 } else if (total_all>=14){
			var hasil_kekerasan = 'Risiko Tinggi'; 	
      var kesimpulan = '<br> Rencana Asuhan : <br>1. Sangat direkomendasiakn untuk rawat inap <br> 2. Ruang isolasi<br> 3. Pemakaian restrain<br> 4. Observasi ketat<br>'; 
	 } 

	 $('#kesimpulan_kekerasan').html(hasil_kekerasan+' '+kesimpulan);	

	 $('input#txttotal_kekerasan1').val(total_kekerasan1);	
   $('input#txttotal_kekerasan2').val(total_kekerasan2);	
   $('input#txttotal_all_kekerasan').val(total_all);	

});
 /* e: skoring risiko kekerasan */
 /* s: skoring risiko melarikan diri */
$('input[id^="sellari1_"], input[id^="sellari2_"]').on('change', function() { 
	var total_lari1  = 0;
	var lari1 =0 ;
	$('input[id^="sellari1_"]:checked').each(function() {
			var lari1 = getNum(parseInt($(this).attr('data-skor'))) || 0;
			total_lari1 += lari1;
			var id1 = $(this).attr('id').split('_');
			$('span#skor_lari1_' + id1[1]).text(lari1);
	});
  $('#total_lari1').text(total_lari1);

  var total_lari2  = 0;
	var lari2 =0 ;
	$('input[id^="sellari2_"]:checked').each(function() {
			var lari2 = getNum(parseInt($(this).attr('data-skor'))) || 0;
			total_lari2 += lari2;
			var id2 = $(this).attr('id').split('_');
			$('span#skor_lari2_' + id2[1]).text(lari2);
	});
  $('#total_lari1').text(total_lari1);
  $('#total_lari2').text(total_lari2);
  var total_all = '';
  var total_all = total_lari1 + total_lari2;

	$('span#total_all_lari').text(total_all);
	if (total_all!='' && total_all< 7) {
		 var hasil_lari ='Risiko Rendah';
     var kesimpulan = '<br>Asuhan Keperawatan:<br>1. Rawat jalan dan pemberian terapi<br> 2. Advise untuk mengenali tanda-tanda perburukan dan segera datang untuk kontrol ulang<br>3. Psikoterapi<br>';
	 } else if (total_all>=7 && total_all< 14){
			var hasil_lari ='Risiko Sedang';	 
      var kesimpulan = '<br> Rencana Asuhan : <br>1. Pertimbangkan untuk rawat inap dengan memperhatikan faktor risiko : tinggal sendiri / adanya riwayat bunuh diri / lari / melarikan diri sebelumnya<br>2. Pemakaian restrain<br>';
	 } else if (total_all>=14){
			var hasil_lari = 'Risiko Tinggi'; 	
      var kesimpulan = '<br> Rencana Asuhan : <br>1. Sangat direkomendasiakn untuk rawat inap <br> 2. Ruang isolasi<br> 3. Pemakaian restrain<br> 4. Observasi ketat<br>'; 
	 } 

	 $('#kesimpulan_lari').html(hasil_lari+' '+kesimpulan);	

	 $('input#txttotal_lari1').val(total_lari1);	
   $('input#txttotal_lari2').val(total_lari2);	
   $('input#txttotal_all_lari').val(total_all);	

});
 /* e: skoring risiko melarikan diri */
 $('#listdata tbody td input[name="seldiag[]"]').on('change',function(){
        var selected = [];
        $('input[name="seldiag[]"]').each(function(){
            if($(this).is(":checked")){
                selected.push($(this).val());
            }
        });
        var concatenated = selected.join('#');
        $('#txtdiagpilih').val(concatenated);
    });
 </script>