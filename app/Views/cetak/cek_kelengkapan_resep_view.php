<div class="font12" align="center"><strong>Formulir Skrining Resep dan Telaah Penyerahan Obat<br>
 <?=METATITLE?>
</strong></div>
<table width="100%" border="1" cellpadding="1" cellspacing="0" class="font10">
  <tbody>
    <tr>
      <td width="5%" align="center"><strong>No</strong></td>
      <td colspan="2" align="center"><strong>Skrining Resep</strong></td>
      <td width="20%" align="center"><strong>Ya (&#10003;) / Tidak (X)</strong></td>
    </tr>
    <tr>
      <td width="5%" rowspan="10" align="center">1.</td>
      <td colspan="2"><strong>Persyaratan Administrasi</strong></td>
      <td width="15%">&nbsp;</td>
    </tr>
    <tr>
      <td width="5%" align="center">a.</td>
      <td width="70%">Nama pasien</td>
      <td width="20%" align="center">
       <?=@$S1_1?>
      </td>
    </tr>
    <tr>
      <td width="5%" align="center">b.</td>
      <td width="70%">Umur pasien</td>
      <td width="20%" align="center">
        <?=@$S1_2?>
      </td>
    </tr>
    <tr>
      <td width="5%" align="center">c.</td>
      <td width="70%">Jenis Kelamin pasien</td>
      <td width="20%" align="center">
         <?=@$S1_3?>
      </td>
    </tr>
    <tr>
      <td width="5%" align="center">d.</td>
      <td width="70%">Berat badan pasien</td>
      <td width="20%" align="center">
         <?=@$S1_4?>
      </td>
    </tr>
    <tr>
      <td width="5%" align="center">e.</td>
      <td width="70%">Nama dokter</td>
      <td width="20%" align="center">
         <?=@$S1_5?>
      </td>
    </tr>
    <tr>
      <td width="5%" align="center">f.</td>
      <td width="70%">Nomor ijin dokter</td>
      <td width="20%" align="center">
         <?=@$S1_6?>
      </td>
    </tr>
    <tr>
      <td width="5%" align="center">g.</td>
      <td width="70%">Paraf dokter</td>
      <td width="20%" align="center">
         <?=@$S1_7?>
      </td>
    </tr>
    <tr>
      <td width="5%" align="center">h.</td>
      <td width="70%">Tanggal penulisan resep</td>
      <td width="20%" align="center">
         <?=@$S1_8?>
      </td>
    </tr>
    <tr>
      <td width="5%" align="center">i.</td>
      <td width="70%">Ruang/unit asal resep</td>
      <td width="20%" align="center">
         <?=@$S1_9?>
      </td>
    </tr>
  </tbody>
</table>
<table width="100%" border="1" cellpadding="1" cellspacing="0" class="font10">
  <tbody>
    <tr>
      <td><?=$delimiter_space?>  Tindak Lanjut : <?=@$S1_TL?>
        
      </td>
    </tr>
  </tbody>
</table>
<table width="100%" border="1" cellpadding="1" cellspacing="0" class="font10">
  <tbody>
    <tr>
      <td width="5%" rowspan="10" align="center">2.</td>
      <td colspan="2"><strong>Persyaratan Farmasetik</strong></td>
      <td width="15%">&nbsp;</td>
    </tr>
    <tr>
      <td width="5%" align="center">a.</td>
      <td width="70%">Nama obat</td>
      <td width="20%" align="center">
       <?=@$S2_1?>
      </td>
    </tr>
    <tr>
      <td width="5%" align="center">b.</td>
      <td width="70%">Bentuk obat</td>
      <td width="20%" align="center">
        <?=@$S2_2?>
      </td>
    </tr>
    <tr>
      <td width="5%" align="center">c.</td>
      <td width="70%">Kekuatan sedian obat</td>
      <td width="20%" align="center">
        <?=@$S2_3?>
      </td>
    </tr>
    <tr>
      <td width="5%" align="center">d.</td>
      <td width="70%">Dosis obat</td>
      <td width="20%" align="center">
       <?=@$S2_4?>
      </td>
    </tr>
    <tr>
      <td width="5%" align="center">e.</td>
      <td width="70%">Jumlah obat</td>
      <td width="20%" align="center">
         <?=@$S2_5?>
      </td>
    </tr>
    <tr>
      <td width="5%" align="center">f.</td>
      <td width="70%">Stabilitas obat</td>
      <td width="20%" align="center">
       <?=@$S2_6?>
      </td>
    </tr>
    <tr>
      <td width="5%" align="center">g.</td>
      <td width="70%">Aturan dan cara penggunaan obat</td>
      <td width="20%" align="center">
        <?=@$S2_6?>
      </td>
    </tr>
    
  </tbody>
</table>
<table width="100%" border="1" cellpadding="1" cellspacing="0" class="font10">
  <tbody>
    <tr>
      <td><?=$delimiter_space?>  Tindak Lanjut :
        <?=@$S2_TL?></td>
    </tr>
  </tbody>
</table>
<table width="100%" border="1" cellpadding="1" cellspacing="0" class="font10">
  <tbody>
    <tr>
      <td width="5%" rowspan="10" align="center">3.</td>
      <td colspan="2"><strong>Persyaratan Klinis</strong></td>
      <td width="15%">&nbsp;</td>
    </tr>
    <tr>
      <td width="5%" align="center">a.</td>
      <td width="70%">Tepat indikasi</td>
      <td width="20%" align="center">
       <?=@$S3_1?>
      </td>
    </tr>
    <tr>
      <td width="5%" align="center">b.</td>
      <td width="70%">Tepat dosis</td>
      <td width="20%" align="center">
        <?=@$S3_2?>
      </td>
    </tr>
    <tr>
      <td width="5%" align="center">c.</td>
      <td width="70%">Tepat waktu</td>
      <td width="20%" align="center">
        <?=@$S3_3?>
      </td>
    </tr>
    <tr>
      <td width="5%" align="center">d.</td>
      <td width="70%">Duplikasi</td>
      <td width="20%" align="center">
        <?=@$S3_4?>
      </td>
    </tr>
    <tr>
      <td width="5%" align="center">e.</td>
      <td width="70%">Alergi</td>
      <td width="20%" align="center">
        <?php
        $q = $this->mrajal->qget_alergi($idp, '1');
        $alergi_checked = ($q->getNumRows() > 0) ? 1 : 0;
        ?>
        <?= $alergi_checked == 1 ? '&#10003;' : '' ?>
        <?= $alergi_checked == 0 ? 'X' : '' ?>
      </td>
    </tr>
    <tr>
      <td width="5%" align="center">f.</td>
      <td width="70%">Reaksi obat yang tidak dikehendaki</td>
      <td width="20%" align="center">
        <?=@$S3_6?>
      </td>
    </tr>
   
  </tbody>
</table>
<table width="100%" border="1" cellpadding="1" cellspacing="0" class="font10">
  <tbody>
    <tr>
      <td><?=$delimiter_space?>  Tindak Lanjut :
        <?=@$S3_TL?></td>
    </tr>
  </tbody>
</table>
<table width="100%" border="1" cellpadding="0" cellspacing="1" class="font10">
  <tr>
<td width="50%" valign="top" align="center">Nama dan Paraf Apoteker
<br>
<?=@$TTD_APOTEKER ?>
<p><?=@$APOTEKER ?></p>
</td>
<td width="50%" valign="top" align="center">Pasien / Keluarga Pasien
<br> 
<?=@$TTD_WALI?><p><?=@$NAMA_WALI?></p>
</td>
</tr>
</table><br>
<table width="100%" border="1" cellpadding="1" cellspacing="0" class="font10">
  <tbody>
    <tr>
      <td width="5%"><strong>No</strong></td>
      <td width="70%"><strong>Telaah Obat</strong></td>
      <td width="20%" align="center"><strong>Ya (&#10003;) / Tidak (X)</strong></td>
    </tr>
    <tr>
      <td width="5%" align="center">1.</td>
      <td width="70%">Identitas pasien</td>
      <td width="20%" align="center">
       <?=@$T1?>
      </td>
    </tr>
    <tr>
      <td width="5%" align="center">2.</td>
      <td width="70%">Obat sesuai resep</td>
      <td width="20%" align="center">
       <?=@$T2?>
      </td>
    </tr>
    <tr>
      <td width="5%" align="center">3.</td>
      <td width="70%">Jumlah/Obat sesuai resep</td>
      <td width="20%" align="center">
       <?=@$T3?>
      </td>
    </tr>
    <tr>
      <td width="5%" align="center">4</td>
      <td width="70%">Rute sesuai resep</td>
      <td width="20%" align="center">
      <?=@$T4?>
      </td>
    </tr>
		<tr>
      <td width="5%" align="center">5</td>
      <td width="70%">Waktu &amp; frekuensi sesuai resep</td>
      <td width="20%" align="center">
       <?=@$T5?>
      </td>
    </tr>
  </tbody>
</table>
<table width="100%" border="1" cellpadding="0" cellspacing="1" class="font10">
  <tr>
    <td width="50%" align="center" valign="top">Nama dan Paraf Apoteker
      <br>
      <?=@$TTD_APOTEKER?>
      <p><?=@$APOTEKER?></p></td>
    <td width="50%" align="center" valign="top">Pasien / Keluarga Pasien
      <br>  <?=@$TTD_WALI?>
      <p><?=@$NAMA_WALI?></p></td>
  </tr>
</table><br>
<style>
@media print {
  .no-print {
    display: none !important;
  }
}
</style>
<div class="no-print">
<?php echo $telaah_note; ?>

  <button name="btn_telaah"  id="btn_telaah" type="button" class="bold" style="color:red;border:1px;border-color:#dadada;padding:4px;cursor:pointer;font-size:12px"> Lakukan Telaah </button>
</div>
<script src="<?=PLUGIN_URL?>jquery/jquery.min.js"></script>
<script>
  function popUp(URL) {
        day = new Date();
        id = day.getDate();
        eval("page" + id + " = window.open(URL, '" + id + "', 'toolbar=0,scrollbars=1,location=0,statusbar=0,menubar=0,resizable=1,width=1000,height=500,left=50,top=50');");
    }
$(document).ready(function(){
	


  $('button#btn_telaah').on('click', function(event){
    event.preventDefault();
		popUp('<?=base_url()?>browse/telaah_eresep?idx=<?=$idxdaftar?>&idp=<?=$idxpasien?>&khash=<?=$khash?>&s=<?=$jenis_layanan?>');
  })

	
});

</script>