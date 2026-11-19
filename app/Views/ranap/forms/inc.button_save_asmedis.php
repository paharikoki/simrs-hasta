<div class="text-left p-2 sticky-save-button">
   
<?php
$btn_reset_all = ' <input type="reset" class="pl-2 btn btn-md btn-danger btn_reset_empty" name="btnreset" value="Kosongkan Form"> ';
if ($total_rows > 0 ) {
                            if (session()->get('idprofesi')!='4') {
                            echo '';
                            }
                        else  if (trim($dvd['CREATED_BY'])!='0' && $dvd['CREATED_BY']==session()->get('idp') && session()->get('idprofesi')=='4') {
                            echo btn_submit().$btn_reset_all;
                            }
                            else  if (trim($dvd['CREATED_BY'])=='0' && session()->get('idprofesi')=='4') {
                            echo btn_submit().$btn_reset_all;
                            }  
                            else  if (trim($dvd['CREATED_BY'])!='0' && $dvd['CREATED_BY']!=session()->get('idp') && session()->get('idprofesi')=='4') {
                            echo '';
                            }  
                            
                        } else if ($total_rows==0 ) {
                        if (session()->get('idprofesi')=='4') { 
                        echo btn_submit().$btn_reset_all;
                        } else {
                        echo '';
                        }
}
?>
</div>
<p>&nbsp;</p>