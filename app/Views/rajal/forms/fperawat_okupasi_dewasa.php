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
                  if (trim($rd['CREATED_BY'])=='0' && session()->get('idprofesi')=='6') {
                   echo '<option value="'.session()->get('idp').'">'.$this->simrs->get_nama_karyawan(session()->get('idp')).'</option>';
                } else if (trim($rd['CREATED_BY'])!='0') {
                    echo '<option value="'.$rd['CREATED_BY'].'">'.$this->simrs->get_nama_karyawan($rd['CREATED_BY']).'</option>'; 
                } 
                
               } else if ($cekrow==0 ) {
                 if (session()->get('idprofesi')=='6') { 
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
					 <?=text_('txtdiagnosa',$DIAGNOSA,255,'required')?>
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
<table width="100%" class="table table-bordered table-hover">
  <tbody>
    <tr>
      <td width="15%">Oedema</td>
      <td width="35%"><?=radio_ya_tidak_1('selotot1',$OTOT_1,1)?></td>
      <td width="15%">Atropi</td>
      <td width="35%"><?=radio_ya_tidak_1('selotot2',$OTOT_2,1)?></td>
    </tr>
    <tr>
      <td>Pola Jalan</td>
      <td><?=radio_ya_tidak_1('selotot3',$OTOT_3,1)?></td>
      <td>Deformitas</td>
      <td><?=radio_ya_tidak_1('selotot4',$OTOT_4,1)?></td>
    </tr>
    <tr>
      <td>Tonus</td>
      <td><?=radio_ya_tidak_1('selotot5',$OTOT_5,1)?></td>
      <td>&nbsp;</td>
      <td>&nbsp;</td>
    </tr>
  </tbody>
</table>
<table width="100%" class="table table-bordered table-hover">
  <tbody>
    <tr class="bg-teal">
      <td colspan="4">Kemampuan Fungsional</td>
    </tr>
    <tr>
      <td width="15%">Kontrol Spincter</td>
      <td width="35%"><?=radio_ya_tidak_1('selfung1',$FUNGSIONAL_1,1)?></td>
      <td width="15%">Manajemen BAK</td>
      <td width="35%"><?=radio_ya_tidak_1('selfung2',$FUNGSIONAL_2,1)?></td>
    </tr>
    <tr>
      <td>Manajemen BAB</td>
      <td><?=radio_ya_tidak_1('selfung3',$FUNGSIONAL_3,1)?></td>
      <td>&nbsp;</td>
      <td>&nbsp;</td>
    </tr>
  </tbody>
</table>
<table width="100%" class="table table-bordered table-hover">
  <tbody>
    <tr class="bg-teal">
      <td colspan="4">Mobilitas</td>
    </tr>
    <tr>
      <td width="15%">Tempat tidur, kursi roda</td>
      <td width="35%"><?=radio_ya_tidak_1('selmob1',$MOBILITAS_1,1)?></td>
      <td width="15%">Locomotion</td>
      <td width="35%"><?=radio_ya_tidak_1('selmob2',$MOBILITAS_2,1)?></td>
    </tr>
    <tr>
      <td>Berjalan / kursi roda</td>
      <td><?=radio_ya_tidak_1('selmob3',$MOBILITAS_3,1)?></td>
      <td>Tangga</td>
      <td><?=radio_ya_tidak_1('selmob4',$MOBILITAS_4,1)?></td>
    </tr>
  </tbody>
</table>
<table width="100%" class="table table-bordered table-hover">
  <tbody>
    <tr>
      <td width="20%">Pemeriksaan Spesifik</td>
      <td width="80%"><?php  
      echo textarea_('txtpemeriksaan',$PEMERIKSAAN_SPESIFIK,'400','ckeditor','[Pemeriksaan Spesifik]'); ?></td>
    </tr>
    <tr class="bg-teal">
      <td colspan="2">Occupation Performance Area</td>
    </tr>
    <tr>
      <td>ADL</td>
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