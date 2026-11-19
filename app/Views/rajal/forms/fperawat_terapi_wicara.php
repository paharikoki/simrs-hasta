<table class="table table-bordered" width="100%">
		<tr class="bg-teal">
			<td width="20%">DIISI OLEH FISIOTERAPIS</td>
			<td>Tanggal : <input name="txttgl_periksa" type="text" id="txttgl_periksa" value="<?=$tanggal_diag?>" size="10" maxlength="10" /> 
			Jam : <input name="start_daftar" type="text" id="start_daftar" value="<?=$jam_mulai?>" size="10" maxlength="10" />
			Pemeriksa : <!-- <input name="idperawat" type="text" id="idperawat" value="" size="20" maxlength="100" /> -->
			<select name="perawat" id="perawat" class="required">
                  <?php
								 $qd = $this->mrajal->perawat_terapi_wicara($idxdaftar,$idxpasien);
								
								 $cekrow = $qd->getNumRows();
								 foreach ($qd->getResultArray() as $rd);
								 if ($cekrow > 0 ) {
								     if (trim($rd['CREATED_BY'])=='0' && (session()->get('idprofesi')=='6' || session()->get('idprofesi')=='13')) {
									    echo '<option value="'.session()->get('idp').'">'.$this->simrs->get_nama_karyawan(session()->get('idp')).'</option>';
									 } else if (trim($rd['CREATED_BY'])!='0') {
										 	echo '<option value="'.$rd['CREATED_BY'].'">'.$this->simrs->get_nama_karyawan($rd['CREATED_BY']).'</option>'; 
									 } 
									 
								  } else if ($cekrow==0 ) {
								    if (session()->get('idprofesi')=='6' || session()->get('idprofesi')=='13') { 
								    echo '<option value="'.session()->get('idp').'">'.$this->simrs->get_nama_karyawan(session()->get('idp')).'</option>';
									  } else {
									   echo '<option value="0">Belum Ada Fisioterapis  Yang Menangani</option>';
									  }
								  }
								 ?>
								 
                            </select>
            
			</td>
		</tr>	 
</table>	
<table class="table table-bordered table-hover" width="100%">

    <tr>
        <td colspan="2" class="bg-teal">Anamnesis</td>
    </tr>
    <tr>
			<td>Diagnosa Medis</td>
			<td><div class="row">
			   <div class="col-xs-4 col-sm-4 col-md-4 col-lg-4">
					 <?=text_('txtdiagnosa',$DIAGNOSA,'255','required')?>
				</div>
				<div class="col-xs-3 col-sm-3 col-md-3 col-lg-3 text-right">	
					Dokter pengirim 
				</div>
        <div class="col-xs-5 col-sm-5 col-md-5 col-lg-5">	
					<?=$this->simrs->get_alldokter($DOKTER_PENGIRIM,'1')?>
				</div>
				</div>
		  </td>
		</tr>
		
    <tr>
        <td width="20%">Keluhan Utama</td>
        <td width="80%"><?php
        echo textarea_('txtkeluhan_utama',$KELUHAN_UTAMA,'500','required ckeditor','[Keluhan Utama]');
        ?>
       </td>
    </tr>
     <tr>
        <td width="20%">Riwayat Penyakit (Sekarang, dahulu dan keluarga )</td>
        <td><?php
        echo textarea_('txtriwayat_penyakit',$RIWAYAT_PENYAKIT,'500','required ckeditor','[Riwayat Penyakit]');
        ?></td>
    </tr>
   
</table>
<?php include (APPPATH."Views/rajal/forms/inc.ttv.fisio.php"); ?>
<table class="table table-bordered" width="100%">
  <tbody>
    <tr>
      <td width="5%" align="center" valign="top"><strong>No.</strong></td>
      <td width="30%" align="center" valign="top"><strong>Program</strong></td>
      <td width="15%" align="center" valign="top"><strong>Nilai ( + / - )</strong></td>
      <td width="50%" align="center" valign="top"><strong>Keterangan</strong></td>
    </tr>
    <tr>
      <td width="5%" rowspan="3" valign="top">A</td>
      <td colspan="3"><strong>Bahasa</strong></td>
    </tr>
    <tr>
      <td width="30%" align="center" valign="top">Reseptif</td>
      <td width="15%" align="center" valign="top"><?php 
           $array_item = ['+'=>'+','&mdash;'=>'-'];
            echo radio_keyval('selbahasa1',$BAHASA_1,$array_item,'required'); 
        ?></td>
      <td width="50%"><?=text_('selbahasa_ket1',$BAHASA_KET_1,'200','','[Ket Reseptif]')?></td>
    </tr>
    <tr>
      <td width="30%" align="center" valign="top">
              Ekspresif
      </td>
      <td width="15%" align="center" valign="top"><?php 
           $array_item = ['+'=>'+','&mdash;'=>'-'];
            echo radio_keyval('selbahasa2',$BAHASA_2,$array_item,'required'); 
        ?></td>
      <td width="50%"><?=text_('selbahasa_ket2',$BAHASA_KET_2,'200','','[Ket Ekspresif]')?></td>
    </tr>
    <tr>
      <td width="5%" rowspan="6" valign="top">B</td>
      <td colspan="3"><strong>Bicara</strong></td>
    </tr>
    <tr>
      <td width="30%" align="center" valign="top">
              Vocal 
           </td>
      <td width="15%" align="center" valign="top"><?php 
           $array_item = ['+'=>'+','&mdash;'=>'-'];
            echo radio_keyval('selbicara1',$BICARA_1,$array_item,'rquired'); 
        ?></td>
      <td width="50%"><?=text_('selbicara_ket1',$BICARA_KET_1,'200','','[Ket Vocal]')?></td>
    </tr>
    <tr>
      <td width="30%" align="center" valign="top">Konsonan </td>
      <td width="15%" align="center" valign="top"><?php 
           $array_item = ['+'=>'+','&mdash;'=>'-'];
            echo radio_keyval('selbicara2',$BICARA_2,$array_item,'required'); 
        ?></td>
      <td width="50%"><?=text_('selbicara_ket2',$BICARA_KET_2,'200','','[Ket Konsonan]')?></td>
    </tr>
    <tr>
      <td width="30%" align="center" valign="top">Syllable </td>
      <td width="15%" align="center" valign="top"><?php 
           $array_item = ['+'=>'+','&mdash;'=>'-'];
            echo radio_keyval('selbicara3',$BICARA_3,$array_item,''); 
        ?></td>
      <td width="50%"><?=text_('selbicara_ket3',$BICARA_KET_3,'200','','[Ket Syllable]')?></td>
    </tr>
    <tr>
      <td width="30%" align="center" valign="top">Kata</td>
      <td width="15%" align="center" valign="top"><?php 
           $array_item = ['+'=>'+','&mdash;'=>'-'];
            echo radio_keyval('selbicara4',$BICARA_4,$array_item,''); 
        ?></td>
      <td width="50%"><?=text_('selbicara_ket4',$BICARA_KET_4,'200','','[Ket Kata]')?></td>
    </tr>
    <tr>
      <td width="30%" align="center" valign="top">Kalimat</td>
      <td width="15%" align="center" valign="top"><?php 
           $array_item = ['+'=>'+','&mdash;'=>'-'];
            echo radio_keyval('selbicara5',$BICARA_5,$array_item,''); 
        ?></td>
      <td width="50%"><?=text_('selbicara_ket5',$BICARA_KET_5,'200','','[Ket Kalimat]')?></td>
    </tr>
    <tr>
      <td width="5%">C</td>
      <td width="30%"><strong>Suara</strong></td>
      <td width="15%" align="center" valign="top"><?php 
           $array_item = ['+'=>'+','&mdash;'=>'-'];
            echo radio_keyval('selsuara1',$SUARA_1,$array_item,'required'); 
        ?></td>
      <td width="50%"><?=text_('selsuara_ket1',$SUARA_KET_1,'200','','[Ket Suara]')?></td>
    </tr>
    <tr>
      <td width="5%">D</td>
      <td width="30%"><strong>Irama Kelancaran</strong></td>
      <td width="15%" align="center" valign="top"><?php 
           $array_item = ['+'=>'+','&mdash;'=>'-'];
            echo radio_keyval('selirama1',$IRAMA_1,$array_item,'required'); 
        ?></td>
      <td width="50%"><?=text_('selirama_ket1',$IRAMA_KET_1,'200','','[Ket Irama Kelancaran]')?></td>
    </tr>
    <tr>
      <td width="5%" rowspan="5" valign="top">E</td>
      <td colspan="3"><strong>Oral Motor</strong></td>
    </tr>
    <tr>
      <td width="30%" align="center" valign="top">Lip protussion </td>
      <td width="15%" align="center" valign="top"><?php 
           $array_item = ['+'=>'+','&mdash;'=>'-'];
            echo radio_keyval('seloral1',$ORAL_1,$array_item,''); 
        ?></td>
      <td width="50%"><?=text_('seloral_ket1',$ORAL_KET_1,'200','','[Ket Lip Protussion]')?></td>
    </tr>
    <tr>
      <td width="30%" align="center" valign="top">Lip retraction </td>
      <td width="15%" align="center" valign="top"><?php 
           $array_item = ['+'=>'+','&mdash;'=>'-'];
            echo radio_keyval('seloral2',$ORAL_2,$array_item,''); 
        ?></td>
      <td width="50%"><?=text_('seloral_ket2',$ORAL_KET_2,'200','','[Ket Lip Retraction]')?></td>
    </tr>
    <tr>
      <td width="30%" align="center" valign="top">Tongue movement</td>
      <td width="15%" align="center" valign="top"><?php 
           $array_item = ['+'=>'+','&mdash;'=>'-'];
            echo radio_keyval('seloral3',$ORAL_3,$array_item,''); 
        ?></td>
      <td width="50%"><?=text_('seloral_ket3',$ORAL_KET_3,'200','','[Ket Tongue Movement]')?></td>
    </tr>
    <tr>
      <td width="30%" align="center" valign="top">Jaw movement </td>
      <td width="15%" align="center" valign="top"><?php 
           $array_item = ['+'=>'+','&mdash;'=>'-'];
            echo radio_keyval('seloral4',$ORAL_4,$array_item,''); 
        ?></td>
      <td width="50%"><?=text_('seloral_ket4',$ORAL_KET_4,'200','','[Ket Jaw Movement]')?></td>
    </tr>
    <tr>
      <td width="5%" rowspan="7" valign="top">F</td>
      <td colspan="3"><strong>Makan dan Menelan </strong></td>
    </tr>
    <tr>
      <td width="30%" align="center" valign="top">Fase Oral </td>
      <td width="15%" align="center" valign="top"><?php 
           $array_item = ['+'=>'+','&mdash;'=>'-'];
            echo radio_keyval('selmakan1',$MAKAN_1,$array_item,''); 
        ?></td>
      <td width="50%"><?=text_('selmakan_ket1',$MAKAN_KET_1,'200','','[Ket Fase Oral]')?></td>
    </tr>
    <tr>
      <td width="30%" align="right" valign="top">Chewing </td>
      <td width="15%" align="center" valign="top"><?php 
           $array_item = ['+'=>'+','&mdash;'=>'-'];
            echo radio_keyval('selmakan2',$MAKAN_2,$array_item,''); 
        ?></td>
      <td width="50%"><?=text_('selmakan_ket2',$MAKAN_KET_2,'200','','[Ket Chewing]')?></td>
    </tr>
    <tr>
      <td width="30%" align="right" valign="top">Sucking </td>
      <td width="15%" align="center" valign="top"><?php 
           $array_item = ['+'=>'+','&mdash;'=>'-'];
            echo radio_keyval('selmakan3',$MAKAN_3,$array_item,''); 
        ?></td>
      <td width="50%"><?=text_('selmakan_ket3',$MAKAN_KET_1,'200','','[Ket Sucking]')?></td>
    </tr>
    <tr>
      <td width="30%" align="right" valign="top">Moving </td>
      <td width="15%" align="center" valign="top"><?php 
           $array_item = ['+'=>'+','&mdash;'=>'-'];
            echo radio_keyval('selmakan4',$MAKAN_4,$array_item,''); 
        ?></td>
      <td width="50%"><?=text_('selmakan_ket4',$MAKAN_KET_4,'200','','[Ket Moving]')?></td>
    </tr>
    <tr>
      <td width="30%" align="center" valign="top">Fase faringeal </td>
      <td width="15%" align="center" valign="top"><?php 
           $array_item = ['+'=>'+','&mdash;'=>'-'];
            echo radio_keyval('selmakan5',$MAKAN_5,$array_item,''); 
        ?></td>
      <td width="50%"><?=text_('selmakan_ket5',$MAKAN_KET_5,'200','','[Ket Fase faringeal]')?></td>
    </tr>
    <tr>
      <td width="30%" align="center" valign="top">Fase esophageal </td>
      <td width="15%" align="center" valign="top"><?php 
           $array_item = ['+'=>'+','&mdash;'=>'-'];
            echo radio_keyval('selmakan6',$MAKAN_6,$array_item,''); 
        ?></td>
      <td width="50%"><?=text_('selmakan_ket6',$MAKAN_KET_6,'200','','[Ket Fase esophageal]')?></td>
    </tr>
  </tbody>
</table>
<table class="table table-bordered table-hover" width="100%">
  <tr>
      <td width="20%">Diagnosa Terapi Wicara</td>
      <td width="80%"><?php
      echo text_('txtdiag_terapi',$DIAGNOSA_TERAPI,'255','required','[Diagnosa Terapi Wicara]');
      ?>
      </td>
  </tr>
  <tr>
      <td width="20%">Program Terapi Wicara</td>
      <td><?php
      echo text_('txtprogram',$PROGRAM_TERAPI,'255','required','[Program Terapi Wicara]');
      ?></td>
  </tr>
  <tr>
      <td width="20%">Intervensi</td>
      <td><?php
      echo text_('txtintervensi',$INTERVENSI,'255','required','[Intervensi]');
      ?></td>
  </tr>
   
</table>