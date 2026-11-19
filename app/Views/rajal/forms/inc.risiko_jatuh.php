<strong>Asesmen Risiko Jatuh (get up and go test)</strong>
<table class="table table-bordered" width="100%">
        <tr>
                <td width="80%">Parameter</td>
              <td width="20%"></td>
                
            </tr>
            <tr>
                <td>a. Cara berjalan pasien tidak seimbang/sempoyongan/limbung/menggunakan alat bantu</td>
                <td><?php $array_item=['Ya'=>'1','Tidak'=>'0']; 
									$sel = get_skor($RESIKO_JATUH_1);
       						echo radio_keyval_simple_skoring('selresiko_jatuh_1',$RESIKO_JATUH_1,$array_item,'required');
									?></td>
                
            </tr>
					  <tr>
                <td>b. Menompang saat akan duduk (memegang pinggiran kursi/tempat tidur/ benda lain saat akan duduk )</td>
                <td><?php $array_item=['Ya'=>'1','Tidak'=>'0']; 
        	echo radio_keyval_simple_skoring('selresiko_jatuh_2',$RESIKO_JATUH_2,$array_item,'required'); ?></td>
                
            </tr>
					<tr>
                <td>Kesimpulan</td>
                <td><strong class="text-sm text-success"><div id="resiko_jatuh_skor">
    <?php
	if ($RESIKO_JATUH_SKOR==1) {
		 echo 'Risiko Rendah';	
	  
	} else  if ($RESIKO_JATUH_SKOR==2) {
	   
		 echo 'Risiko Tinggi';	
	}  else if ($RESIKO_JATUH_SKOR==0 && $RESIKO_JATUH_SKOR!='') {
	  echo 'Tidak Berisiko';	
	}  
	?>
    </div></strong>
    <?=hidden_('txtresiko_jatuh_skor',$RESIKO_JATUH_SKOR)?>
    </td>
                
    </tr>
</table>
      

<script>
    /* s: skoring resiko jatuh */
    $('input#selresiko_jatuh_1,input#selresiko_jatuh_2').on('change', function() {

    var test = $('input#selresiko_jatuh_2').val();
    //console.log(test);
<?php 
for ($i=1;$i<=2;$i++) :  

echo 'var resiko_jatuh'.$i.' = $(\'input#selresiko_jatuh_'.$i.':checked\').attr(\'data-skor\');'; 

    endfor; ?>

    var total = getNum(parseInt(resiko_jatuh1))+getNum(parseInt(resiko_jatuh2));
    
    if (total==1) {
        var hasil_jatuh ='Resiko Rendah';
    } else if (total==2){
    var hasil_jatuh ='Resiko Tinggi';	 
    } else if (total==0 && total==''){
    var hasil_jatuh = 'Tidak Beresiko'; 	 
    }
    
    $('#resiko_jatuh_skor').text(hasil_jatuh);	

    $('input#txtresiko_jatuh_skor').val(total);	
    
});
/* e: skoring resiko jatuh */
</script>