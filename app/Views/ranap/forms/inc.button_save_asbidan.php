<div class=" p-2 sticky-save-button">
		 <?php
		
		if ($total_rows > 0 ) {
			if (session()->get('idprofesi')!='6' && session()->get('idprofesi')!='3') {
			echo '';
			}
			else  if (trim($rdata['created_by'])!='0' && $rdata['created_by']==session()->get('idp') && (session()->get('idprofesi')=='6' || session()->get('idprofesi')=='3')) {
			echo btn_submit();
			}
			else  if (trim($rdata['created_by'])=='0' && (session()->get('idprofesi')=='6' || session()->get('idprofesi')=='3')) {
			echo btn_submit();
			}  
			else  if (trim($rdata['created_by'])!='0' && $rdata['created_by']!=session()->get('idp') && (session()->get('idprofesi')!='6' || session()->get('idprofesi')!='3')) {
			echo '';
			}  
		
			} else if ($total_rows==0 ) {
			if (session()->get('idprofesi')=='6' || session()->get('idprofesi')=='3') { 
			echo btn_submit();
			} else {
			echo '';
			}
		}
		?>
		
</div>