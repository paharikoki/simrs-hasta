<table class="table table-bordered table-hover" width="100%">
  <tr>
    <td colspan="2" class="bg-teal">Asesmen Nyeri</td>
  </tr>
  <tr>
    <td valign="top" width="20%"><p>Apakah Ada Keluhan Nyeri ?</p>
      <?php
     $array_item=['Tidak'=>'0','Ya'=>'1']; 
    echo radio_keyval('selnyeri',$NYERI,$array_item,'required');
    ?></td>
    <td valign="top"><?php
        if ($umur_th_only < 14) {
            echo '<img src="'.UPLOAD_URL.'images/asesmen/wong-baker-faces-scale.png" class="img-fluid text-center">';
        } else {
            echo '<img src="'.UPLOAD_URL.'images/asesmen/Skala-Nyeri-FIX.jpg" class="img-fluid text-center">';
        }
        ?>
      <div id="adanyeri">
        <table class="table table-bordered table-hover" id="tblnyeri" width="100%">
          <tr>
            <td width="15%">Skor Nyeri</td>
            <td width="35%"><?php
     echo '<select name="selskor_nyeri" id="selskor_nyeri">';
      echo '<option value="">--Pilih Skor--</option>';
     for  ($i=1;$i<=10;$i++) :
			$sel = ($i==$SKOR_NYERI)?' selected':'';
      echo '<option value="'.$i.'"'.$sel.'>'.$i.'</option>';
     endfor;
     echo '</select> &nbsp; &nbsp;';
   
    ?></td>
            <td width="15%">Skala Nyeri</td>
            <td width="35%"><?php  
								$_arr_p1 =array('Ringan','Sedang','Berat');
   							echo radio_simple('selskala_nyeri',$SKALA_NYERI,$_arr_p1,'');
     ?></td>
          </tr>
          <tr>
            <td width="15%">Frekuensi Nyeri</td>
            <td width="35%"><?php
     $array_item=['Jarang'=>'1','Hilang timbul'=>'2','Terus Menerus'=>'3']; 
    echo radio_keyval('selfrekuensi_nyeri',$FREKUENSI_NYERI,$array_item,'');
    ?></td>
            <td width="15%">Lama Nyeri</td>
            <td width="35%"><?php echo text_('txtlama_nyeri',$LAMA_NYERI,'10','','[Lama Nyeri]'); ?></td>
          </tr>
          <tr>
            <td width="15%">Menjalar</td>
            <td width="35%"><?php $array_item=['0'=>'Tidak','1'=>'Ya, ke']; 
        echo radio_with_text('menjalar_nyeri',$MENJALAR_NYERI,$array_item,''); ?></td>
            <td width="15%">Kualitas Nyeri</td>
            <td width="35%"><?php
     $array_item=['Tumpul'=>'1','Tajam'=>'2','Panas/terbakar Faktor'=>'3']; 
    echo radio_keyval('selkualitas_nyeri',$KUALITAS_NYERI,$array_item,'');
    ?></td>
          </tr>
          <tr>
            <td width="15%">Pemicu</td>
            <td width="35%"><?php echo text_('txtpemicu_nyeri',$PEMICU_NYERI,'100','','[Pemicu/yang memperberat]'); ?></td>
            <td width="15%">Faktor pengurang / penghilang nyeri</td>
            <td width="35%"><?php echo text_('txtfaktor_nyeri',$FAKTOR_NYERI,'100','','[Faktor pengurang / penghilang nyeri]'); ?></td>
          </tr>
          <tr>
            <td width="15%">Lokasi Nyeri</td>
            <td width="35%"><?php echo text_('txtlokasi_nyeri',$LOKASI_NYERI,'100','','[Lokasi Nyeri]'); ?></td>
            <td width="15%"></td>
            <td width="35%"></td>
          </tr>
        </table>
      </div></td>
  </tr>
</table>
<script>
  /* s: nyeri */
<?php if ($NYERI==1) { ?>
$('div#adanyeri').show();	
<?php }  else {
?>
$('div#adanyeri').hide();
<?php } ?>
$('input:radio[name=selnyeri]').change(function(event){
 	event.preventDefault();
 	var val = $('input:radio[name=selnyeri]:checked'); 
     if (val.val()==1) {
     	$('div#adanyeri').show();
     	$('#selskor_nyeri,#selskala_nyeri').addClass('required');
	   } else {
     	$('div#adanyeri').hide();
     	$('#selskor_nyeri').removeClass('required').val('');
		  $('#selskala_nyeri').removeClass('required').removeAttr('checked');
     }

 }); 
/* e: nyeri */	
</script>