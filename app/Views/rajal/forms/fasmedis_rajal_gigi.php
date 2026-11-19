<?php include (APPPATH."Views/rajal/forms/inc.header_asmedis.php"); ?>	
<table class="table table-bordered" width="100%">
  <?php include (APPPATH."Views/rajal/forms/inc.sumber_anamnesis.php"); ?>
  <tr>
    <td colspan="2" class="bg-teal">ANAMNESIS</td>
  </tr>
  <tr>
    <td width="20%">Keluhan Utama</td>
    <td width="80%"><?php
    echo textarea_( 'txtkeluhan_utama', $KELUHAN_UTAMA, '300', 'ckeditor required', '[Keluhan Utama]' );
    ?></td>
  </tr>
  <tr>
    <td width="20%">Riwayat Penyakit (Sekarang, dahulu dan keluarga )</td>
    <td><?php
    echo textarea_('txtriwayat_penyakit', $RIWAYAT_PENYAKIT, '300', 'ckeditor', '[Riwayat Penyakit]' );
    ?></td>
  </tr>

  <tr>
    <td width="20%">Riwayat Pengobatan Sebelumnya ( Termasuk konsumsi obat saat ini )</td>
    <td><?php
    echo textarea_( 'txtriwayat_obat', $RIWAYAT_PENGOBATAN, '300', 'ckeditor', '[Riwayat Pengobatan]' );
    ?></td>
  </tr>
	  <tr>
    <td width="20%">Riwayat Alergi</td>
    <td><?php
    $array_item = [ '0' => 'Tidak', '1' => 'Ya, Bahan Alergen' ];
    echo radio_with_text( 'alergi', $RIWAYAT_ALERGI, $array_item, '' );
    ?></td>
  </tr>
  
</table>
<?php include (APPPATH."Views/rajal/forms/inc.ttv_medis.php"); ?>
<table  class="table table-bordered" width="100%">
  <tr>
    <td width="20%">Kondisi Nutrisi</td>
    <td><?php
    $array_item = [ 'Obesitas' => 'Obesitas', 'Overweight' => 'Overweight', 'Normoweight' => 'Normoweight', 'Underweight' => 'Underweight' ];
    echo radio_( 'selkondisi_nutrisi', $KONDISI_NUTRISI, $array_item, '' );
    ?></td>
  </tr>
  <tr>
    <td width="20%">Kesadaran</td>
    <td><?php
    $array_item = [ 'compos mentis' => 'compos mentis', 'apatis' => 'apatis', 'delirium' => 'delirium', 'coma' => 'coma' ];
    echo checkbox_lain( 'selkesadaran', $KESADARAN, $array_item, '255', '', '20' );
    ?></td>
  </tr>
</table>

  <table width="100%" class="table table-bordered table-hover">
    <tbody>
      <tr>
        <td colspan="4" align="center"><strong>Pemeriksaan Gigi dan Mulut</strong></td>
      </tr>
      <tr>
        <td width="15%" align="center">11 (51)</td>
        <td width="35%"><?=text_('txtgigi_atas1',@$_ARR_GI_ATAS_1[0],'100','','11 (51)')?></td>
        <td width="35%"><?=text_('txtgigi_atas2',@$_ARR_GI_ATAS_1[1],'100','','(61) 21')?></td>
        <td width="15%" align="center">(61) 21</td>
      </tr>
      <tr>
        <td width="15%" align="center">12 (52)</td>
        <td width="35%"><?=text_('txtgigi_atas3',@$_ARR_GI_ATAS_2[0],'100','','12 (52)')?></td>
        <td width="35%"><?=text_('txtgigi_atas4',@$_ARR_GI_ATAS_2[1],'100','','(62) 22')?></td>
        <td width="15%" align="center">(62) 22</td>
      </tr>
      <tr>
        <td width="15%" align="center">13 (53)</td>
        <td width="35%"><?=text_('txtgigi_atas5',@$_ARR_GI_ATAS_3[0],'100','','13 (53)')?></td>
        <td width="35%"><?=text_('txtgigi_atas6',@$_ARR_GI_ATAS_3[1],'100','','(63) 23')?></td>
        <td width="15%" align="center">(63) 23</td>
      </tr>
      <tr>
        <td width="15%" align="center">14 (54)</td>
        <td width="35%"><?=text_('txtgigi_atas7',@$_ARR_GI_ATAS_4[0],'100','','14 (54)')?></td>
        <td width="35%"><?=text_('txtgigi_atas8',@$_ARR_GI_ATAS_4[1],'100','','(64) 24')?></td>
        <td width="15%" align="center">(64) 24</td>
      </tr>
      <tr>
        <td width="15%" align="center">15 (55)</td>
        <td width="35%"><?=text_('txtgigi_atas9',@$_ARR_GI_ATAS_5[0],'100','','15 (55)')?></td>
        <td width="35%"><?=text_('txtgigi_atas10',@$_ARR_GI_ATAS_5[1],'100','','(65) 25')?></td>
        <td width="15%" align="center">(65) 25</td>
      </tr>
      <tr>
        <td width="15%" align="center">16</td>
        <td width="35%"><?=text_('txtgigi_atas11',@$_ARR_GI_ATAS_6[0],'100','','16')?></td>
        <td width="35%"><?=text_('txtgigi_atas12',@$_ARR_GI_ATAS_6[1],'100','','26')?></td>
        <td width="15%" align="center">26</td>
      </tr>
      <tr>
        <td width="15%" align="center">17</td>
        <td width="35%"><?=text_('txtgigi_atas13',@$_ARR_GI_ATAS_7[0],'100','','17')?></td>
        <td width="35%"><?=text_('txtgigi_atas14',@$_ARR_GI_ATAS_7[1],'100','','27')?></td>
        <td width="15%" align="center">27</td>
      </tr>
      <tr>
        <td width="15%" align="center">18</td>
        <td width="35%"><?=text_('txtgigi_atas15',@$_ARR_GI_ATAS_8[0],'100','','18')?></td>
        <td width="35%"><?=text_('txtgigi_atas16',@$_ARR_GI_ATAS_8[1],'100','','28')?></td>
        <td width="15%" align="center">28</td>
      </tr>
      <tr>
        <td colspan="4" align="center"><img src="<?=$this->simrs->dsp_diag_img($id_gambar)?>"  alt="gambar asesmen" width="700" style="margin: auto;" id="tern">
				<p>Pemeriksaan Fisik : <br><?=textarea_('txtstatus_lokalis',$STATUS_LOKALIS,'700','','[Pemeriksaan Fisik]')?></p> 
				</td>
      </tr>
      <tr>
        <td width="15%" align="center">48</td>
        <td width="35%"><?=text_('txtgigi_bawah1',@$_ARR_GI_BAWAH_1[0],'100','','48')?></td>
        <td width="35%"><?=text_('txtgigi_bawah2',@$_ARR_GI_BAWAH_1[1],'100','','38')?></td>
        <td width="15%" align="center">38</td>
      </tr>
      <tr>
        <td width="15%" align="center">47</td>
        <td width="35%"><?=text_('txtgigi_bawah3',@$_ARR_GI_BAWAH_2[0],'100','','47')?></td>
        <td width="35%"><?=text_('txtgigi_bawah4',@$_ARR_GI_BAWAH_2[1],'100','','37')?></td>
        <td width="15%" align="center">37</td>
      </tr>
      <tr>
        <td width="15%" align="center">46</td>
        <td width="35%"><?=text_('txtgigi_bawah5',@$_ARR_GI_BAWAH_3[0],'100','','46')?></td>
        <td width="35%"><?=text_('txtgigi_bawah6',@$_ARR_GI_BAWAH_3[1],'100','','35')?></td>
        <td width="15%" align="center">36</td>
      </tr>
      <tr>
        <td width="15%" align="center">45 (85)</td>
        <td width="35%"><?=text_('txtgigi_bawah7',@$_ARR_GI_BAWAH_4[0],'100','','45 (85)')?></td>
        <td width="35%"><?=text_('txtgigi_bawah8',@$_ARR_GI_BAWAH_4[1],'100','','(75) 35')?></td>
        <td width="15%" align="center">(75) 35</td>
      </tr>
      <tr>
        <td width="15%" align="center">44 (84)</td>
        <td width="35%"><?=text_('txtgigi_bawah9',@$_ARR_GI_BAWAH_5[0],'100','','44 (84)')?></td>
        <td width="35%"><?=text_('txtgigi_bawah10',@$_ARR_GI_BAWAH_5[1],'100','','(74) 34')?></td>
        <td width="15%" align="center">(74) 34</td>
      </tr>
      <tr>
        <td width="15%" align="center">43 (83)</td>
        <td width="35%"><?=text_('txtgigi_bawah11',@$_ARR_GI_BAWAH_6[0],'100','','43 (83)')?></td>
        <td width="35%"><?=text_('txtgigi_bawah12',@$_ARR_GI_BAWAH_6[1],'100','','(73) 33')?></td>
        <td width="15%" align="center">(73) 33</td>
      </tr>
      <tr>
        <td width="15%" align="center">42 (82)</td>
        <td width="35%"><?=text_('txtgigi_bawah13',@$_ARR_GI_BAWAH_7[0],'100','','42 (82)')?></td>
        <td width="35%"><?=text_('txtgigi_bawah14',@$_ARR_GI_BAWAH_7[1],'100','','(72) 32')?></td>
        <td width="15%" align="center">(72) 32</td>
      </tr>
      <tr>
        <td width="15%" align="center">41 (81)</td>
        <td width="35%"><?=text_('txtgigi_bawah15',@$_ARR_GI_ATAS_8[0],'100','','41 (81)')?></td>
        <td width="35%"><?=text_('txtgigi_bawah16',@$_ARR_GI_ATAS_8[1],'100','','(71) 31')?></td>
        <td width="15%" align="center">(71) 31</td>
      </tr>
    </tbody>
  </table>
	<table width="100%"  class="table table-bordered table-hover">
  <tbody>
    <tr>
      <td width="15%">Lain-lain</td>
      <td><?=text_('txtgigi_lain',$GI_LAINLAIN,'100','','Lain-lain')?></td>
    </tr>
  </tbody>
</table>
	

<?php include (APPPATH."Views/rajal/forms/inc.hasil_penunjang.php"); ?>
<?php include (APPPATH."Views/rajal/forms/inc.diagnosa_new.php"); ?>
<table class="table table-bordered table-hover" width="100%">
  <tr>
    <td width="20%">Permasalahan Medis</td>
    <td width="80%"><?php
    echo textarea_( 'txtmasalah_medis', $MASALAH_MEDIS, '300', '', '[Permasalahan / Daftar masalah Medis]' );
    ?></td>
  </tr>
  <tr>
    <td width="20%">Permasalahan Keperawatan</td>
    <td width="80%"><?php
    echo textarea_( 'txtmasalah_keperawatan', $MASALAH_KEPERAWATAN, '300', '', '[Keperawatan]' );
    ?></td>
  </tr>
</table>
<?php include (APPPATH."Views/rajal/forms/inc.penatalaksanaan_new.php"); ?>
<table class="table table-bordered table-hover" width="100%">
  <tr>
    <td width="20%">Saran / Anjuran / Instruksi</td>
    <td width="80%"><?php
    echo textarea_( 'txtsaran', $SARAN, '300', '', '[Saran/Anjuran]' );
    ?></td>
  </tr>
</table>	
 <?php include (APPPATH."Views/rajal/forms/inc.tindak_lanjut.php"); ?>
<?php include (APPPATH."Views/rajal/forms/inc.imgnotes_script.php"); ?>	