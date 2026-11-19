<div class="text-left p-2 sticky-save-button">
<?php
if ($total_rows > 0 ) {
                            if (session()->get('idprofesi')!='4') {
                            echo '';
                            }
                        else  if (trim($dvd['CREATED_BY'])!='0' && $dvd['CREATED_BY']==session()->get('idp') && session()->get('idprofesi')=='4') {
                            echo btn_submit();
                            }
                            else  if (trim($dvd['CREATED_BY'])=='0' && session()->get('idprofesi')=='4') {
                            echo btn_submit();
                            }  
                            else  if (trim($dvd['CREATED_BY'])!='0' && $dvd['CREATED_BY']!=session()->get('idp') && session()->get('idprofesi')=='4') {
                            echo '';
                            }  
                            
                        } else if ($total_rows==0 ) {
                        if (session()->get('idprofesi')=='4') { 
                        echo btn_submit();
                        } else {
                        echo '';
                        }
}
?>
		 
</div>
<p>&nbsp;</p>