<table class="table table-bordered table-hover" width="100%">
  <tbody>
    <tr>
      <td colspan="3" align="center"><strong>Status Opthalmologis Lengkap</strong></td>
    </tr>
     <tr>
      <td colspan="3" align="center"><div class="text-center"><img src="<?=UPLOAD_URL?>images/asesmen/gambar_asmedis_mata.png" class="img-fluid" alt="kacamata" style="width: 50%"></div></td>
    </tr>
    <tr>
      <td width="30%" align="center"><strong>OD</strong></td>
      <td width="40%" align="center"><strong>AV tanpa Koreksi</strong></td>
      <td width="30%" align="center"><strong>OS</strong></td>
    </tr>
    <tr>
      <td width="30%"><?=text_('txtav_nokoreksi_jauh_od',$MT_AV_NOKOREKSI_JAUH_OD,'50','','[AV Tanpa Koreksi Jauh OD]')?></td>
      <td width="40%" align="center">Jauh</td>
      <td width="30%"><?=text_('txtav_nokoreksi_jauh_os',$MT_AV_NOKOREKSI_JAUH_OS,'50','','[AV Tanpa Koreksi Jauh OS]')?></td>
    </tr>
    <tr>
      <td width="30%"><?=text_('txtav_nokoreksi_dekat_od',$MT_AV_NOKOREKSI_DEKAT_OD,'50','','[AV  Tanpa Koreksi Dekat OD]')?></td>
      <td width="40%" align="center">Dekat</td>
      <td width="30%"><?=text_('txtav_nokoreksi_dekat_os',$MT_AV_NOKOREKSI_DEKAT_OS,'50','','[AV Tanpa Koreksi Dekat OS]')?></td>
    </tr>
    <tr>
      <td width="30%">&nbsp;</td>
      <td width="40%" align="center"><strong>AV dengan Koreksi</strong></td>
      <td width="30%">&nbsp;</td>
    </tr>
     <tr>
      <td width="30%"><?=text_('txtav_koreksi_jauh_od',$MT_AV_KOREKSI_JAUH_OD,'50','','[AV Dengan Koreksi Jauh OD]')?></td>
      <td width="40%" align="center">Jauh</td>
      <td width="30%"><?=text_('txtav_koreksi_jauh_os',$MT_AV_KOREKSI_JAUH_OS,'50','','[AV Dengan Koreksi Jauh OS]')?></td>
    </tr>
    <tr>
      <td width="30%"><?=text_('txtav_koreksi_dekat_od',$MT_AV_KOREKSI_DEKAT_OD,'50','','[AV  Dengan Koreksi Dekat OD]')?></td>
      <td width="40%" align="center">Dekat</td>
      <td width="30%"><?=text_('txtav_koreksi_dekat_os',$MT_AV_KOREKSI_DEKAT_OS,'50','','[AV Dengan Koreksi Dekat OS]')?></td>
    </tr>
    <tr>
      <td width="30%"><?=text_('txtintraokuler_od',@$_ARR_MT_INTRAOKULER[0],'50','','[Tekanan Intra Okuler OD]')?></td>
      <td width="40%" align="center"><strong>Tekanan Intra Okuler</strong></td>
      <td width="30%"><?=text_('txtintraokuler_os',@$_ARR_MT_INTRAOKULER[1],'50','','[Tekanan Intra Okuler OS]')?></td>
    </tr>
    <tr>
      <td width="30%"><?=text_('txtkedudukan_od',@$_ARR_MT_KEDUDUKAN[0],'50','','[Kedudukan OD]')?></td>
      <td width="40%" align="center"><strong>Kedudukan</strong></td>
      <td width="30%"><?=text_('txtkedudukan_os',@$_ARR_MT_KEDUDUKAN[1],'50','','[Kedudukan OS]')?></td>
    </tr>
    <tr>
      <td width="30%"><?=text_('txtpergerakan_od',@$_ARR_MT_PERGERAKAN[0],'50','','[Pergerakan OD]')?></td>
      <td width="40%" align="center"><strong>Pergerakan</strong></td>
      <td width="30%"><?=text_('txtpergerakan_os',@$_ARR_MT_PERGERAKAN[1],'50','','[Pergerakan OS]')?></td>
    </tr>
    <tr>
      <td width="30%"><?=text_('txtpalpebra_od',@$_ARR_MT_PALPEBRA[0],'50','','[Palpebra OD]')?></td>
      <td width="40%" align="center"><strong>Palpebra</strong></td>
      <td width="30%"><?=text_('txtpalpebra_os',@$_ARR_MT_PALPEBRA[1],'50','','[Palpebra OS]')?></td>
    </tr>
    <tr>
      <td width="30%"><?=text_('txtconjunctiva_od',@$_ARR_MT_CONJUNCTIVA[0],'50','','[Conjunctiva OD]')?></td>
      <td width="40%" align="center"><strong>Conjunctiva</strong></td>
      <td width="30%"><?=text_('txtconjunctiva_os',@$_ARR_MT_CONJUNCTIVA[1],'50','','[Conjunctiva OS]')?></td>
    </tr>
    <tr>
      <td width="30%"><?=text_('txtcornea_od',@$_ARR_MT_CORNEA[0],'50','','[Cornea OD]')?></td>
      <td width="40%" align="center"><strong>Cornea</strong></td>
      <td width="30%"><?=text_('txtcornea_os',@$_ARR_MT_CORNEA[1],'50','','[Cornea OS]')?></td>
    </tr>
    <tr>
      <td width="30%"><?=text_('txtcoa_od',@$_ARR_MT_COA[0],'50','','[COA OD]')?></td>
      <td width="40%" align="center"><strong>COA</strong></td>
      <td width="30%"><?=text_('txtcoa_os',@$_ARR_MT_COA[1],'50','','[COA OS]')?></td>
    </tr>
    <tr>
      <td width="30%"><?=text_('txtiris_od',@$_ARR_MT_IRIS[0],'50','','[IRIS OD]')?></td>
      <td width="40%" align="center"><strong>Iris</strong></td>
      <td width="30%"><?=text_('txtiris_os',@$_ARR_MT_IRIS[1],'50','','[IRIS OS]')?></td>
    </tr>
    <tr>
      <td width="30%"><?=text_('txtpupil_od',@$_ARR_MT_PUPIL[0],'50','','[PUPIL OD]')?></td>
      <td width="40%" align="center"><strong>Pupil</strong></td>
      <td width="30%"><?=text_('txtpupil_os',@$_ARR_MT_PUPIL[1],'50','','[PUPIL OS]')?></td>
    </tr>
    <tr>
      <td width="30%"><?=text_('txtlensa_od',@$_ARR_MT_LENSA[0],'50','','[Lensa OD]')?></td>
      <td width="40%" align="center"><strong>Lensa</strong></td>
      <td width="30%"><?=text_('txtlensa_os',@$_ARR_MT_LENSA[1],'50','','[Lensa OS]')?></td>
    </tr>
    <tr>
      <td width="30%"><?=text_('txtvitreus_od',@$_ARR_MT_LENSA[0],'50','','[Vitreus OD]')?></td>
      <td width="40%" align="center"><strong>Vitreus</strong></td>
      <td width="30%"><?=text_('txtvitreus_os',@$_ARR_MT_LENSA[1],'50','','[Vitreus OS]')?></td>
    </tr>
    <tr>
      <td width="30%"><?=text_('txtfundus_od',@$_ARR_MT_FUNDUS[0],'50','','[Fundus OD]')?></td>
      <td width="40%" align="center"><strong>Fundus</strong></td>
      <td width="30%"><?=text_('txtfundus_os',@$_ARR_MT_FUNDUS[1],'50','','[Fundus OS]')?></td>
    </tr>
    <tr>
      <td><?=text_('txtlainlain_od',@$_ARR_MT_LAINLAIN[0],'50','','[Lain-lain OD]')?></td>
      <td align="center"><strong>Lain-lain</strong></td>
      <td><?=text_('txtlainlain_os',@$_ARR_MT_LAINLAIN[1],'50','','[Lain-lain OS]')?></td>
    </tr>
  </tbody>
</table>
	