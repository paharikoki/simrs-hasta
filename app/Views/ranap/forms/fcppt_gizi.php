
<table id="dtaform" class="table table-hover table-bordered" width="100%">
	<tr>
    <td width="10%">Tanggal Input</td>
    <td width="40%">
    <?=text_datetime('txttgl',@$TGL_INPUT,'20','required','yyyy-mm-dd hh:mm')?>  
    </td>
    <td width="10%">Profesi</td>
    <td><?php echo $this->simrs->profesi_cppt(@$PROFESI); ?></td>
    </tr>
</table>              
<table id="dataisian" class="table table-hover table-bordered">
			<tr>
				<td width="50%">Asesmen<br>
 <textarea name="txtevaluasi_s" cols="50" rows="5" id="txtevaluasi_s" class="required ckeditor"><?=@$EVALUASI_S?></textarea>
				</td>
				<td>Diagnosis<br>
 <textarea name="txtevaluasi_o" cols="50" rows="5" id="txtevaluasi_o" class="required ckeditor"><?=@$EVALUASI_O?></textarea>
                 
 </td>
			</tr>
			<tr>
				<td>Intervensi<br>
 <textarea name="txtevaluasi_a" cols="50" rows="5" id="txtevaluasi_a" class="required ckeditor"><?=@$EVALUASI_A?></textarea>
 
</td>
				<td>Monitoring & Evaluasi<br>
 <textarea name="txtevaluasi_p" cols="50" rows="5" id="txtevaluasi_p" class="required ckeditor"><?=@$EVALUASI_P?></textarea>
				 
  				</td>
			</tr>
            <tr>
				<td>Instruksi PPA (termasuk Pasca Bedah)<br>
 <textarea name="txtinstruksi" cols="50" rows="5" id="txtinstruksi" class="ckeditor form-control form-control-sm"><?=@$INSTRUKSI?></textarea></td>
				<td valign="top">Operan <br>
        <?php 
        echo radio_ya_tidak('seloperan',@$OPERAN,1);
     	   ?>
     	  
           <p>
        <div id="operan_ya">
           <p>Tgl Operan<br>
           <?=text_datetime('txttgl_operan',@$TGLOPERAN,'20','required','yyyy-mm-dd hh:mm')?>
          </p>     
           <p>Shift<br>
                <select name="selshift" id="selshift" class="required form-control form-control-sm">
                <option value="">--Pilih--</option>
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
 
   </td>
</table>
