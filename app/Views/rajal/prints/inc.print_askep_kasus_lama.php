<table border="1" cellpadding="2" cellspacing="0" class="font11" width="100%">
    <tr>
      <td colspan="2" ><strong>ASESMEN</strong></td>
    </tr>
    <tr>
      <td colspan="2" ><strong>Diagnosis Keperawatan</strong></td>
    </tr>
		
			<tr>
        <td width="15%">Diagnosis</td>
			<td width="85%" valign="top"><div id="diagnosispilih">
         <?php
			if ($id_diagnosis!=''):
			$_arrd = [];	
			$_arrd = explode('#',$id_diagnosis);
	
				for ($i=0;$i<count($_arrd);$i++) :
				$sql = $this->db->query("select * from askep_diagnosis where KODE='".@$_arrd[$i]."' order by KODE ASC");
				if($sql->getNumRows() > 0){
					foreach($sql->getResultArray() as $ds) {
						if(!empty($_arrd[$i])) {
							if($_arrd[$i]==$ds['KODE']){ echo ' - '.$ds['NAMA_DIAGNOSIS'].'<br>'; }
						} 
					}
					
				} else {
					echo 'Tidak ada diagnosis di kategori tersebut';
				}
				
				endfor;	
			endif;			
			?>
      </div></td>
    </tr>
</table>
