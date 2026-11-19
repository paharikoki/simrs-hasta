<table class="table table-bordered" width="100%">
  <tr>
    <td colspan="4"><strong>Pengkajian Restrain</strong></td>
  </tr>
	<tr>
    <td width="15%">Indikasi Pemasangan</td>
    <td width="35%"><?php
				$array_item = ['Gelisah'=>'1','Menyerang/berontak'=>'2','Ketidakmampuan dalam mengikuti perintah untuk meninggalkan tempat'=>'3'];
				echo checkbox_1('selrestrain1',$RESTRAIN_1,$array_item,'');
				?></td>
    <td width="15%">Pertimbangan Klinis</td>
    <td width="35%"><?php
				$array_item = ['Membahayakan diri sendiri'=>'1','Membahayakan orang lain'=>'2'];
				echo radio_keyval_simple('selrestrain2',$RESTRAIN_2,$array_item,'');
				?></td>
  </tr>
	<tr>
    <td width="15%">Risiko melarikan diri</td>
    <td width="35%"><?php 	$array_item = ['Tidak'=>'0','Ya, Risiko Karena'=>'1'];
				echo radio_keyval_simple('selrestrain3',$RESTRAIN_3,$array_item,'');?>
		  <div id="risiko_melarikan_diri_ya">
			<?php
				$array_item = ['Gangguan status mental'=>'1','Bingung'=>'2','Dementia'=>'3','Menolak tinggal di RS'=>'4','Tinggal lingkungan yang diawasi'=>'4'];
				echo checkbox_1('selrestrain3_ya',$RESTRAIN_3_YA,$array_item,'');
				?>
			</div>
		
		</td>
    <td width="15%">Restrain terdahulu</td>
    <td width="35%"><?php 
        $array_item=['0'=>'Tidak ada','1'=>'Ada, Jenis dan Lokasi']; 
        echo radio_with_text('restrain4',$RESTRAIN_4,$array_item,''); ?></td>
  </tr>
	<tr>
    <td width="15%">Rencana pemasangan restrain</td>
    <td width="35%"><?php 
        $array_item=['0'=>'Tidak','1'=>'Ya, Jenis dan Lokasi']; 
        echo radio_with_text('restrain5',$RESTRAIN_5,$array_item,''); ?></td>
    <td width="15%"></td>
    <td width="35%"></td>
  </tr>
</table>	
<script>
<?php if($RESTRAIN_3=='1') { ?>
	$('#risiko_melarikan_diri_ya').show();
	 $('#selrestrain3_ya').addClass('required');
  <?php } else { ?>
	$('#risiko_melarikan_diri_ya').hide();
	 $('#selrestrain3_ya').prop('checked', false).removeClass('required');
	<?php } ?>
	 $('input#selrestrain3').on('change',function(){
		var selrestrain3 = $('input#selrestrain3:checked').val();

		if (selrestrain3==1) {
		$('#risiko_melarikan_diri_ya').show();
		$('#selrestrain3_ya').addClass('required');
		} else  {
		$('#risiko_melarikan_diri_ya').hide();
		$('#selrestrain3_ya').prop('checked', false).removeClass('required');
		}	
	})
</script>	