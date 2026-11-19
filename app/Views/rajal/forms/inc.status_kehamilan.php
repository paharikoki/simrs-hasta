<table class="table table-bordered table-hover" width="100%">
    <tr>
    <td valign="top" width="20%">Status Kehamilan </td>
    <td valign="top"><?php
	  $_arryes = array('0'=>'Tidak Hamil','1'=>'Hamil');
	  foreach ($_arryes as $key=>$val) :
	  
	 echo '<label class="radio-inline font-weight-normal"><input type="radio" name="selstatus_hamil" id="selstatus_hamil" value="'.$key.'" class="simple" data-skor="'.$key.'"'.get_checked(@$STATUS_HAMIL,$key).'>'.$val.' &nbsp;</label>';
	  endforeach;
	  ?>
    <div id="hamil_ya">
      <div class="row">
        <div class="col-4"><?=text_awalan_satuan('txtgravida',@$HAMIL_G,'100',$addclass='','[G.]','G.')?></div>
        <div class="col-4"><?=text_awalan_satuan('txtpenanda',@$HAMIL_P,'100',$addclass='','[P.]','P.')?></div>
        <div class="col-4"><?=text_awalan_satuan('txtabortus',@$HAMIL_AB,'100',$addclass='','[Ab.]','Ab.')?></div>
 
      </div>
			<div class="row pt-1">
			<div class="col-4">HPHT  : <?=text_date('txthpht', @$HPHT, '20', '', '[Tgl HPHT]')?></div>
			<div class="col-4">Usia Kehamilan <br><?php
						  echo text_number_satuan('txtusia_kehamilan',@$USIA_KEHAMILAN,'5','col-4','[Usia Kehamilan]','minggu');
							?> 
		 </div>
			</div>
        
					
         &nbsp;  
    </div></td>
  </tr>
</table>
<script>
function convertDateFormat(inputDate) {
  const parts = inputDate.split('-');
  if (parts.length === 3) {
    const day = parts[0];
    const month = parts[1];
    const year = parts[2];
    const newDate = `${year}-${month}-${day}`;
    return newDate;
  } else {
    return "Invalid date format";
  }
}

/* s: kehamilan ya */ 
<?php if ($STATUS_HAMIL==1) { ?>
$('div#hamil_ya').show();	
<?php }  else {
?>
$('div#hamil_ya').hide();
<?php } ?>
$('input:radio[name=selstatus_hamil]').change(function(event){
 	event.preventDefault();
 	var val = $('input:radio[name=selstatus_hamil]:checked'); 
     if (val.val()==1) {
     	$('div#hamil_ya').show();
     	$('#txtgravida,#txtpenanda,#txtabortus,#txtusia_kehamilan,#txthpht').addClass('required');
		
     } else {
     	$('div#hamil_ya').hide();
     	$('#txtgravida,#txtpenanda,#txtabortus,#txtusia_kehamilan,#txthpht').removeClass('required').val('');
	
     }

 }); 
 /* s: kehamilan ya */ 

$('#txthpht').on('input change',function(){
			const dat1 =  $('#txthpht').prop("value");
			const date1 = new Date(convertDateFormat(dat1)); //converts string to date object
			const dat2 = '<?=date('Y-m-d')?>';
			const date2 = new Date(dat2);
			const oneWeek = 24 * 60 * 60 * 1000 * 7; // hours*minutes*seconds*milliseconds * daysonweek
			const diffDays = Math.abs((date1.getTime() - date2.getTime()) / (oneWeek));
	    $('#txtusia_kehamilan').val(diffDays.toFixed(1));
			console.log(diffDays);
	
})
</script>	
