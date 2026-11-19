
<table id="dtaform" class="table table-hover table-bordered" width="100%">
	<tr>
    <td width="10%">Tanggal Input</td>
    <td width="40%">
    <?=text_datetime('txttgl',$TGL_INPUT,'20','required','yyyy-mm-dd hh:mm')?>  
    </td>
    <td width="10%">Profesi</td>
    <td><?php echo $this->simrs->profesi_cppt($PROFESI); ?></td>
    </tr>
</table>              
<table id="dataisian" class="table table-hover table-bordered">
			<tr>
				<td width="50%">Subyektif<br>
 <textarea name="txtevaluasi_s" cols="50" rows="5" id="txtevaluasi_s" class="required ckeditor"><?=$EVALUASI_S?></textarea>
				</td>
				<td>Obyektif<br>
 <textarea name="txtevaluasi_o" cols="50" rows="5" id="txtevaluasi_o" class="required ckeditor"><?=$EVALUASI_O?></textarea>
 <br>
   <a href="#" class="btn btn-sm btn-info" title="Lihat Data TTV / EWS" id="lihat_cppt" OnCLick="popUp('<?=base_url()?>rawatinap/lihat_data_ews?idp=<?=$idxpasien?>&idx=<?=$idxdaftar?>');"><i class="fa fa-search"> Lihat Isian TTV</i></a>
                
 </td>
			</tr>
			<tr>
				<td>Asesmen<br>
 <textarea name="txtevaluasi_a" cols="50" rows="5" id="txtevaluasi_a" class="required ckeditor"><?=$EVALUASI_A?></textarea>
 <br>
   <a href="#" class="btn btn-sm btn-info" title="Lihat Diagnosis Keperawatan" id="lihat_diag_keperawatan" OnCLick="popUp('<?=base_url()?>rawatinap/lihat_data_diagnosis_keperawatan?idp=<?=$idxpasien?>&idx=<?=$idxdaftar?>');"><i class="fa fa-search"> Lihat Diagnosis Keperawatan</i></a>
</td>
				<td>Planning<br>
 <textarea name="txtevaluasi_p" cols="50" rows="5" id="txtevaluasi_p" class="required ckeditor"><?=$EVALUASI_P?></textarea>
				 <br>
   <a href="#" class="btn btn-sm btn-info" title="Lihat Eresep" id="lihat_eresep" OnCLick="popUp('<?=base_url()?>rawatinap/lihat_eresep?idp=<?=$idxpasien?>&idx=<?=$idxdaftar?>');"><i class="fa fa-search"> Lihat Eresep</i></a>
				</td>
			</tr>
            <tr>
				<td>Instruksi PPA (termasuk Pasca Bedah)<br>
 <textarea name="txtinstruksi" cols="50" rows="5" id="txtinstruksi" class="ckeditor form-control form-control-sm"><?=$INSTRUKSI?></textarea></td>
				<td valign="top">Operan <br>
        <?php 
        echo radio_ya_tidak('seloperan',$OPERAN,1);
     	   ?>
     	  
           <p>
        <div id="operan_ya">
           <p>Tgl Operan<br>
           <?=text_datetime('txttgl_operan',$TGLOPERAN,'20','required','yyyy-mm-dd hh:mm')?>
          </p>     
           <p>Shift<br>
                <select name="selshift" id="selshift" class="required form-control form-control-sm">
                <option value="">[Pilih Shift]</option>
                <?php
                $qshift = $this->simrs->shift_jaga();
                foreach($qshift as $key=>$val):
                $sel = ($SHIFT==$val)?' selected':'';
                echo '<option value="'.$val.'"'.$sel.'>'.$key.'</option>';
                endforeach;
                ?>
                </select>
         </div>
          </p>
 
 <br>
   <a href="<?=base_url()?>rawatinap/handover_dewasa?ida=<?=$ida?>" class="btn btn-sm btn-info" title="Lihat Data Operan" id="lihat_operan" target="_blank"><i class="fa fa-search"> Lihat Data Operan</i></a>
        </td>
</table>
