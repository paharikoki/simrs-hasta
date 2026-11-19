<table width="100%" class="table table-hover table-bordered">
  <tr class="bg-teal">
    <td colspan="2" align="left"><strong>Status Fisik</strong></td>
		</tr>
  <tr>
  <tr>
     <td colspan="2" align="center">
          <div id="dspimgnotes">	
<table width="100%" class="table table-hover table-bordered" id="tblgambar" >

        <tr>
          <td width="50%" align="center"><img src="<?=$this->simrs->dsp_diag_img($id_gambar)?>"  alt="gambar asesmen" width="550" style="margin: auto;" id="tern"></td>
          <td  width="50%"> 
						<?php
             $qnotes = $this->mrajal->get_img_anno($idxpasien,$idxdaftar);

	$jumnotes = $qnotes->getNumRows();
	$z =1;
	foreach ($qnotes->getResultArray() as $rnotes) {
      
	  $dsp_note=trim($rnotes['note']);
	 echo $z.'. '.$dsp_note.'';
	 if (session()->get('idp')==$rnotes['CREATED_BY']): 
	 echo '<a href="#" id="delklik" kode="'.$rnotes['ID'].'" title="Hapus"> <i class="fas fa-times"> </i></a>';
	 endif;
	 echo '<input type="hidden" name="x'.$z.'" value="'.$rnotes['x1'].'" ><input type="hidden" name="y'.$z.'" value="'.$rnotes['y1'].'"><input type="hidden" name="h'.$z.'" value="'.$rnotes['height'].'"><input type="hidden" name="w'.$z.'" value="'.$rnotes['width'].'"><input type="hidden" name="n'.$z.'" value="'.$rnotes['note'].'">';
	 echo '<br><br>';
	 $z++;
     }
     ?> <p>Pemeriksaan Fisik : <br><?=textarea_('txtstatus_lokalis',$STATUS_LOKALIS,'700','','[Pemeriksaan Fisik]')?></p> </td>
	</tr>
</table>
</div>	

     </td>
  </tr>  
   
  <tr>  
    <td width="50%" align="center">
     
      <table class="table" width="100%">
       
        <tr>
          <td width="35%" align="center">OD</td>
          <td width="30%" align="center"></td>
          <td width="35%" align="center">OS</td>
        </tr>
        <tr>
          <td align="center"><?=text_('txtod','','100','[OD]')?></td>
          <td align="center">Kedudukan / gerak< bola mata</td>
          <td align="center"><?=text_('txtod','','100','[OD]')?></td>
        </tr>
         <tr>
          <td align="center"><?=text_('txtod','','100','[OD]')?></td>
          <td align="center">Palpebra</td>
          <td align="center"><?=text_('txtod','','100','[OD]')?></td>
        </tr>
         <tr>
          <td align="center"><?=text_('txtod','','100','[OD]')?></td>
          <td align="center">Conjuctiva</td>
          <td align="center"><?=text_('txtod','','100','[OD]')?></td>
        </tr>
         <tr>
          <td align="center"><?=text_('txtod','','100','[OD]')?></td>
          <td align="center">Cornea</td>
          <td align="center"><?=text_('txtod','','100','[OD]')?></td>
        </tr>
         <tr>
          <td align="center"><?=text_('txtod','','100','[OD]')?></td>
          <td align="center">COA</td>
          <td align="center"><?=text_('txtod','','100','[OD]')?></td>
        </tr>
         <tr>
          <td align="center"><?=text_('txtod','','100','[OD]')?></td>
          <td align="center">Iris</td>
          <td align="center"><?=text_('txtod','','100','[OD]')?></td>
        </tr>
         <tr>
          <td align="center"><?=text_('txtod','','100','[OD]')?></td>
          <td align="center">Pupil</td>
          <td align="center"><?=text_('txtod','','100','[OD]')?></td>
        </tr>
         <tr>
          <td align="center"><?=text_('txtod','','100','[OD]')?></td>
          <td align="center">Lensa</td>
          <td align="center"><?=text_('txtod','','100','[OD]')?></td>
        </tr>
         <tr>
          <td align="center"><?=text_('txtod','','100','[OD]')?></td>
          <td align="center">Vitreus</td>
          <td align="center"><?=text_('txtod','','100','[OD]')?></td>
        </tr>
         <tr>
          <td align="center"><?=text_('txtod','','100','[OD]')?></td>
          <td align="center">Retina / Pembuluh Darah</td>
          <td align="center"><?=text_('txtod','','100','[OD]')?></td>
        </tr>
        
      </table>
    </td>
    <td width="50%" align="center">
     <table class="table table-bordered" width="100%">
        <tr>
          <td width="15%">Kacamata Lama</td>
          <td><?=text_awalan_satuan('txtkacamata_lama',@$KACAMATA_LAMA,'50','col-6','[OD]','OD','')?> 
          <?=text_awalan_satuan('txtkacamata_lama',@$KACAMATA_LAMA,'50','col-6','[OS]','OS','')?></td>
        
        </tr>
          <tr>
          <td width="15%">Visus / Koreksi / Baca</td>
          <td><?=textarea_('txtvisus_koreksi',@$VISUS_KOREKSI,'200','','[Visus / Koreksi / Baca]')?></td>
        </tr>
          <tr>
          <td width="15%">Fundoskopi</td>
          <td><?=textarea_('txtfundoskopi',@$FUNDOSKOPI,'200','','[Fundoskopi]')?></td>
        </tr>
          <tr>
          <td width="15%">Tonometri</td>
          <td><?=text_awalan_satuan('txtkacamata_lama',@$KACAMATA_LAMA,'50','col-6','[OD]','OD','')?> 
          <?=text_awalan_satuan('txtkacamata_lama',@$KACAMATA_LAMA,'50','col-6','[OS]','OS','')?></td>
        </tr>
     </table>
    </td>
  </tr>
    </table>  