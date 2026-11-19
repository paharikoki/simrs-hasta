<table class="table table-bordered" width="100%">
		<tr class="bg-teal">
			<td width="20%">DIISI OLEH FISIOTERAPIS</td>
			<td>Tanggal : <input name="txttgl_periksa" type="text" id="txttgl_periksa" value="<?=$tanggal_diag?>" size="10" maxlength="10" /> 
			Jam : <input name="start_daftar" type="text" id="start_daftar" value="<?=$jam_mulai?>" size="10" maxlength="10" />
			Pemeriksa : <!-- <input name="idperawat" type="text" id="idperawat" value="" size="20" maxlength="100" /> -->
			<select name="perawat" id="perawat" class="required">
                  <?php
								 $qd = $this->mrajal->perawat_okupasi_terapi($idxdaftar,$idxpasien);
								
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
        <td width="20%">Riwayat Penyakit Sekarang (postnatal)</td>
        <td><?php
        echo textarea_('txtriwayat_penyakit',$RIWAYAT_PENYAKIT,'500','required ckeditor','[Riwayat Penyakit Sekarang]');
        ?></td>
    </tr>
    <tr>
        <td width="20%">Riwayat Penyakit Dahulu (prenatal)</td>
        <td><?php
        echo textarea_('txtriwayat_penyakit1',$RIWAYAT_PENYAKIT1,'500','required ckeditor','[Riwayat Penyakit Dahulu]');
        ?></td>
    </tr>
    <tr>
        <td width="20%">Perkembangan Milestone</td>
        <td><?php
        echo textarea_('txtperkembangan',$PERKEMBANGAN_MILESTONE,'500','required ckeditor','[Perkembangan Milestone]');
        ?></td>
    </tr>
   
</table>
<?php include (APPPATH."Views/rajal/forms/inc.ttv.fisio.php"); ?>
Pemeriksaan Spesifik
<table width="100%" class="table table-bordered table-hover">
  <tbody>
    <tr>
      <td width="5%" align="center" valign="top">No.</td>
      <td colspan="2" align="center" valign="top">Program</td>
      <td width="15%" align="center" valign="top">Nilai ( + / - )</td>
      <td width="30%" align="center" valign="top">Keterangan</td>
    </tr>
    <tr>
      <td width="5%" rowspan="8" align="center" valign="middle">A</td>
      <td colspan="4"><strong>Perilaku</strong></td>
    </tr>
    <tr>
      <td width="30%" rowspan="2">Kontak Mata</td>
      <td width="20%">1&quot;</td>
      <td align="center" valign="top"><?php 
           $array_item = ['+'=>'+','&mdash;'=>'-'];
            echo radio_keyval('selperilaku1',$PERILAKU_1,$array_item,'required'); 
        ?></td>
      <td><?=text_('selperilaku_ket1',$PERILAKU_KET1,'100','','[Ket 1"]')?></td>
    </tr>
    <tr>
      <td>-5&quot;</td>
      <td align="center" valign="top"><?php 
            echo radio_keyval('selperilaku2',$PERILAKU_2,$array_item,'required'); 
        ?></td>
      <td><?=text_('selperilaku_ket2',$PERILAKU_KET2,'100','','[Ket -5"]')?></td>
    </tr>
    <tr>
      <td rowspan="2">Kepatuhan</td>
      <td> Kooperatif</td>
      <td align="center" valign="top"><?php 
            echo radio_keyval('selperilaku3',$PERILAKU_3,$array_item,'required'); 
        ?></td>
      <td><?=text_('selperilaku_ket3',$PERILAKU_KET3,'100','','[Ket kooperatif]')?></td>
    </tr>
    <tr>
      <td>Non Kooperatif</td>
      <td align="center" valign="top"><?php 
            echo radio_keyval('selperilaku4',$PERILAKU_4,$array_item,'required'); 
        ?></td>
      <td><?=text_('selperilaku_ket4',$PERILAKU_KET4,'100','','[Ket Non Kooperatif]')?></td>
    </tr>
    <tr>
      <td rowspan="2">Interaksi Sosial</td>
      <td>Diadino (one on one)</td>
      <td align="center" valign="top"><?php 
            echo radio_keyval('selperilaku5',$PERILAKU_5,$array_item,'required'); 
        ?></td>
      <td><?=text_('selperilaku_ket5',$PERILAKU_KET5,'100','','[Ket Diadino (one on one)]')?></td>
    </tr>
    <tr>
      <td>Group</td>
      <td align="center" valign="top"><?php 
          
            echo radio_keyval('selperilaku6',$PERILAKU_6,$array_item,'required'); 
        ?></td>
      <td><?=text_('selperilaku_ket6',$PERILAKU_KET6,'100','','[Ket Group]')?></td>
    </tr>
    <tr>
      <td colspan="2">Stereotipe</td>
      <td align="center" valign="top"><?php 
          
            echo radio_keyval('selperilaku7',$PERILAKU_7,$array_item,'required'); 
        ?></td>
      <td><?=text_('selperilaku_ket7',$PERILAKU_KET7,'100','','[Ket Stereotipe]')?></td>
    </tr>
    <tr>
      <td rowspan="18" align="center" valign="middle">B</td>
      <td colspan="4"><strong>Kemampuan Sensomotor</strong></td>
    </tr>
    <tr>
      <td rowspan="2">ROM</td>
      <td>Normal</td>
      <td align="center" valign="top"><?php 
          
            echo radio_keyval('selsenso1',$SENSOMOTOR_1,$array_item,''); 
        ?></td>
      <td><?=text_('selsenso_ket1',$SENSOMOTOR_KET1,'100','','[Ket Normal]')?></td>
    </tr>
    <tr>
      <td>Ada Masalah</td>
      <td align="center" valign="top"><?php 
          
          echo radio_keyval('selsenso2',$SENSOMOTOR_2,$array_item,''); 
        ?></td>
      <td><?=text_('selsenso_ket2',$SENSOMOTOR_KET2,'100','','[Ket Ada Masalah]')?></td>
    </tr>
    <tr>
      <td rowspan="2">Integrasi Reflex</td>
      <td>Lengkap</td>
      <td align="center" valign="top"><?php 
          
          echo radio_keyval('selsenso3',$SENSOMOTOR_3,$array_item,''); 
        ?></td>
      <td><?=text_('selsenso_ket3',$SENSOMOTOR_KET3,'100','','[Ket Lengkap]')?></td>
    </tr>
    <tr>
      <td>Belum Lengkap</td>
      <td align="center" valign="top"><?php 
          
          echo radio_keyval('selsenso4',$SENSOMOTOR_4,$array_item,''); 
        ?></td>
      <td><?=text_('selsenso_ket4',$SENSOMOTOR_KET4,'100','','[Ket Belum Lengkap]')?></td>
    </tr>
    <tr>
      <td rowspan="2">Kekuatan Otot</td>
      <td>Adekuat</td>
      <td align="center" valign="top"><?php 
          
          echo radio_keyval('selsenso5',$SENSOMOTOR_5,$array_item,''); 
        ?></td>
      <td><?=text_('selsenso_ket5',$SENSOMOTOR_KET5,'100','','[Ket Adekuat]')?></td>
    </tr>
    <tr>
      <td>Tidak Adekuat</td>
      <td align="center" valign="top"><?php 
          
          echo radio_keyval('selsenso6',$SENSOMOTOR_6,$array_item,''); 
        ?></td>
      <td><?=text_('selsenso_ket6',$SENSOMOTOR_KET6,'100','','[Ket Tidak Adekuat]')?></td>
    </tr>
    <tr>
      <td rowspan="6">Koordinasi motorik halus</td>
      <td>Koordinasi mata</td>
      <td align="center" valign="top"><?php 
          
          echo radio_keyval('selsenso7',$SENSOMOTOR_7,$array_item,''); 
        ?></td>
      <td><?=text_('selsenso_ket7',$SENSOMOTOR_KET7,'100','','[Ket Koordinasi Mata]')?></td>
    </tr>
    <tr>
      <td>Koordinasi tangan</td>
      <td align="center" valign="top"><?php 
          
          echo radio_keyval('selsenso8',$SENSOMOTOR_8,$array_item,''); 
        ?></td>
      <td><?=text_('selsenso_ket8',$SENSOMOTOR_KET8,'100','','[Ket Koordinasi tangan]')?></td>
    </tr>
    <tr>
      <td>Menyilang midline tubuh</td>
      <td align="center" valign="top"><?php 
          
          echo radio_keyval('selsenso9',$SENSOMOTOR_9,$array_item,''); 
        ?></td>
      <td><?=text_('selsenso_ket9',$SENSOMOTOR_KET9,'100','','[Ket Menyilang midline tubuh]')?></td>
    </tr>
    <tr>
      <td>Meraih</td>
      <td align="center" valign="top"><?php 
          
          echo radio_keyval('selsenso10',$SENSOMOTOR_10,$array_item,''); 
        ?></td>
      <td><?=text_('selsenso_ket10',$SENSOMOTOR_KET10,'100','','[Ket Meraih]')?></td>
    </tr>
    <tr>
      <td>Menggenggam</td>
      <td align="center" valign="top"><?php 
          
          echo radio_keyval('selsenso11',$SENSOMOTOR_11,$array_item,''); 
        ?></td>
      <td><?=text_('selsenso_ket11',$SENSOMOTOR_KET11,'100','','[Ket Menggenggam]')?></td>
    </tr>
    <tr>
      <td>Menacapit melepas</td>
      <td align="center" valign="top"><?php 
          
          echo radio_keyval('selsenso12',$SENSOMOTOR_12,$array_item,''); 
        ?></td>
      <td><?=text_('selsenso_ket12',$SENSOMOTOR_KET12,'100','','[Ket Mencapit melepas]')?></td>
    </tr>
    <tr>
      <td rowspan="4">Koordinasi motorik kasar</td>
      <td>Lompat</td>
      <td align="center" valign="top"><?php 
          
          echo radio_keyval('selsenso13',$SENSOMOTOR_13,$array_item,''); 
        ?></td>
      <td><?=text_('selsenso_ket13',$SENSOMOTOR_KET13,'100','','[Ket Lompat]')?></td>
    </tr>
    <tr>
      <td>Jalan</td>
      <td align="center" valign="top"><?php 
          
          echo radio_keyval('selsenso14',$SENSOMOTOR_14,$array_item,''); 
        ?></td>
      <td><?=text_('selsenso_ket14',$SENSOMOTOR_KET14,'100','','[Ket Jalan]')?></td>
    </tr>
    <tr>
      <td>Merangkak</td>
      <td align="center" valign="top"><?php 
          
          echo radio_keyval('selsenso15',$SENSOMOTOR_15,$array_item,''); 
        ?></td>
      <td><?=text_('selsenso_ket15',$SENSOMOTOR_KET15,'100','','[Ket Merangkak]')?></td>
    </tr>
    <tr>
      <td>Berputar</td>
      <td align="center" valign="top"><?php 
          
          echo radio_keyval('selsenso16',$SENSOMOTOR_16,$array_item,''); 
        ?></td>
      <td><?=text_('selsenso_ket16',$SENSOMOTOR_KET16,'100','','[Ket Berputar]')?></td>
    </tr>
    <tr>
      <td colspan="2">Keseimbangan</td>
      <td align="center" valign="top"><?php 
          
          echo radio_keyval('selsenso17',$SENSOMOTOR_17,$array_item,''); 
        ?></td>
      <td><?=text_('selsenso_ket17',$SENSOMOTOR_KET17,'100','','[Ket Keseimbangan]')?></td>
    </tr>
    <tr>
      <td rowspan="6" align="center" valign="middle">C</td>
      <td colspan="4"><strong>Kemampuan Kognitif</strong></td>
    </tr>
    <tr>
      <td rowspan="3">Orientasi</td>
      <td>Orang</td>
      <td align="center" valign="top"><?php 
          
            echo radio_keyval('selkognitif1',$KOGNITIF_1,$array_item,''); 
        ?></td>
      <td><?=text_('selkognitif_ket1',$KOGNITIF_KET1,'100','','[Ket Orang]')?></td>
    </tr>
    <tr>
      <td>Tempat</td>
      <td align="center" valign="top"><?php 
          
            echo radio_keyval('selkognitif2',$KOGNITIF_2,$array_item,''); 
        ?></td>
      <td><?=text_('selkognitif_ket2',$KOGNITIF_KET2,'100','','[Ket Tempat]')?></td>
    </tr>
    <tr>
      <td>Waktu</td>
      <td align="center" valign="top"><?php 
          
          echo radio_keyval('selkognitif3',$KOGNITIF_3,$array_item,''); 
      ?></td>
    <td><?=text_('selkognitif_ket3',$KOGNITIF_KET3,'100','','[Ket Waktu]')?></td>
    </tr>
    <tr>
      <td rowspan="2">Pemahaman</td>
      <td>Konsentrasi</td>
      <td align="center" valign="top"><?php 
          
            echo radio_keyval('selkognitif4',$KOGNITIF_4,$array_item,''); 
        ?></td>
      <td><?=text_('selkognitif_ket4',$KOGNITIF_KET4,'100','','[Ket Konsentrasi]')?></td>
    </tr>
    <tr>
      <td>Atensi</td>
      <td align="center" valign="top"><?php 
          
          echo radio_keyval('selkognitif5',$KOGNITIF_5,$array_item,''); 
      ?></td>
    <td><?=text_('selkognitif_ket5',$KOGNITIF_KET5,'100','','[Ket Atensi]')?></td>
    </tr>
  </tbody>
</table>

<table width="100%" class="table table-bordered table-hover">
  <tbody>
   
    <tr class="bg-teal">
      <td colspan="2">Occupation Performance Area</td>
    </tr>
    <tr>
      <td width="20%">ADL</td>
      <td> <?=text_('txtopa1',$OPA_1,'255','','[ADL]')?></td>
    </tr>
    <tr>
      <td>Productivity</td>
      <td><?=text_('txtopa2',$OPA_2,'255','','[Productivity]')?></td>
    </tr>
    <tr>
      <td>Leisure</td>
      <td><?=text_('txtopa3',$OPA_3,'255','','[Leisure]')?></td>
    </tr>
  </tbody>
</table>
<table class="table table-bordered table-hover" width="100%">
  <tr>
      <td width="20%">Diagnosa Okupasi Terapi</td>
      <td width="80%"><?php
      echo text_('txtdiag_terapi',$DIAGNOSA_TERAPI,'255','required','[Diagnosa Okupasi Terapi]');
      ?>
      </td>
  </tr>
  <tr>
      <td width="20%">Rencana Intervensi Okupasi terapi</td>
      <td><?php
      echo text_('txtrencana',$RENCANA_INTERVENSI,'255','required','[Rencana Intervensi Okupasi terapi]');
      ?></td>
  </tr>
  <tr>
      <td width="20%">Intervensi Okupasi terapi</td>
      <td><?php
      echo text_('txtintervensi',$INTERVENSI,'255','required','[Intervensi]');
      ?></td>
  </tr>
   
</table>