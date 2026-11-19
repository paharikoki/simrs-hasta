<table border="1" cellpadding="2" cellspacing="0" class="font11" width="100%">
    <tr>
      <td colspan="2" ><strong>Diagnosis, Intervensi dan Implementasi Keperawatan</strong></td>
    </tr>
		<tr>
      <td width="15%">Sub Kategori</td>
			<td width="85%"><?php 
				$qkat = $this->db->query("select * from askep_kategori where \"STATUSID\"='1' order by \"NAMAKATEGORI\" ASC");
				$val_1 = explode("#",$id_kategori);  $i = 0;
				foreach ($qkat->getResultArray() as $rkat):
				
					if(!empty($val_1[$i])) {
					if($val_1[$i]==$rkat['ID']){ echo $rkat['NAMAKATEGORI'].'<br>'; $i++;}
					} 
				
				endforeach;
				?>
			</td>
    </tr>
			<tr>
        <td width="15%">Diagnosis</td>
			<td width="85%" valign="top"><div id="diagnosispilih">
         <?php
				 if ($id_kategori!=''):
			  $_arrk = explode("#",@$id_kategori); 
			
	for ($i=0;$i<count($_arrk);$i++) :
	  $qds = $this->db->query("select \"NAMAKATEGORI\" from askep_kategori where \"ID\"='".@$_arrk[$i]."'");
		  $rds = $qds->getResultArray();
			echo '<strong>'.@$rds[0]['NAMAKATEGORI'].'</strong><br>';	
				
			$sql	= $this->db->query("select * from askep_diagnosis where \"IDKATEGORI\"='".@$_arrk[$i]."' and \"STATUSID\"=1 order by \"KODE\" ASC");
	if($sql->getNumRows() > 0){
	$_arr = explode('#',$id_diagnosis);
		foreach($sql->getResultArray() as $ds){
			
			
				if(!empty($_arr[$i])) {
					if($_arr[$i]==$ds['KODE']){ echo $ds['KODE'].' - '.$ds['NAMA_DIAGNOSIS'].'<br>'; $i++;}
				} 
		}
		
	}else{
		echo 'Tidak ada diagnosis di kategori tersebut';
	}
	endfor;	
	endif;			
			?>
      </div></td>
    </tr>
		</table>
<table border="1" cellpadding="2" cellspacing="0" class="font11" width="100%">
    <tr class="text-success font-weight-bold">
        <td width="25%">Penyebab - Gejala</td>
			  <td width="25%">Luaran - Kriteria Hasil</td>
        <td width="25%">Intervensi</td>
        <td width="25%">Implementasi</td>
      
    </tr>
		<tr>
        <td width="25%" valign="top">
				<div id="penyebabpilih">
					<strong class="text-success">- Penyebab</strong> <br>
       <?php
				if ($id_diagnosis!='' && $id_penyebab!='0'):
				$_arrd = explode('#',$id_diagnosis); 	 
		  for ($i=0;$i<count($_arrd);$i++) :
	      $qds = $this->db->query("select \"KODE\",\"NAMA_DIAGNOSIS\" from askep_diagnosis where \"KODE\"='".$_arrd[$i]."'");
		  $rds = $qds->getResultArray();
		echo '<strong>'.@$rds[0]['NAMA_DIAGNOSIS'].'</strong><br>';	
					$_arr = explode('#',$id_penyebab); 
			for ($j=0;$j<count($_arr);$j++) {
					$sql	= $this->db->query("select * from askep_penyebab where \"KODE\"='".@$_arr[$j]."'  and \"STATUSID\"=1 order by \"KODE\" ASC");
					  $ds = $sql->getResultArray();
			  if ($rds[0]['KODE']==$ds[0]['KODEDIAGNOSIS']) :
					 echo @$ds[0]['KODE'].' - '.$ds[0]['PENYEBAB'].'<br>'; 
				endif;		
				 
				}
		endfor;
		endif;	
			?>
     </div>	
			    <br>
					<div id="gejalapilih">
						<strong>- Gejala</strong> <br>
					 <?php
				if ($id_diagnosis!='' && $id_gejala!='0'):
				$_arrd = explode('#',$id_diagnosis);
		  for ($i=0;$i<count($_arrd);$i++) :
	      $qds = $this->db->query("select \"KODE\",\"NAMA_DIAGNOSIS\" from askep_diagnosis where \"KODE\"='".$_arrd[$i]."'");
		  $rds = $qds->getResultArray();
		  	echo '<strong>'.@$rds[0]['NAMA_DIAGNOSIS'].'</strong><br>';		
						$_arr = explode('#',$id_gejala);
		  for ($j=0;$j<count($_arr);$j++) {
			 $sql	= $this->db->query("select * from askep_penanda where \"KODE\"='".@$_arr[$j]."'  and \"STATUSID\"=1 order by \"KODE\" ASC");
			   $ds = $sql->getResultArray();
			  if (@$rds[0]['KODE']==@$ds[0]['KODEDIAGNOSIS']) :
					 echo @$ds[0]['KODE'].' - '.$ds[0]['TANDA_GEJALA'].'<br>'; 
				endif;	
			
			}
				endfor;		
				endif;		
			?>
     </div>	
			  </td>
			  <td width="25%" valign="top">
						<div id="luaranpilih">
							<strong class="text-success">- Luaran</strong> <br>
					 <?php
					if ($id_diagnosis!='' && $id_kriteria_luaran!='0'):
					$_arrd = explode('#',$id_diagnosis);
		  for ($i=0;$i<count($_arrd);$i++) :
	      $qds = $this->db->query("select \"KODE\",\"NAMA_DIAGNOSIS\" from askep_diagnosis where \"KODE\"='".$_arrd[$i]."'");
		  $rds = $qds->getResultArray();
		  	echo '<strong>'.@$rds[0]['NAMA_DIAGNOSIS'].'</strong><br>';		
						$_arr = explode('#',$id_kriteria_luaran);
		  for ($j=0;$j<count($_arr);$j++) {
			  $sql	= $this->db->query("select * from askep_luaran where \"KODE\" = '".$_arr[$j]."' order by \"KODE\" ASC");
			   $ds = $sql->getResultArray();
			  if ($rds[0]['KODE']==$ds[0]['KODEDIAGNOSIS']) :
					 echo @$ds[0]['KODE'].' - '.$ds[0]['LUARAN'].'<br>'; 
				endif;	
			
			}
				endfor;		
				endif;				
			?>
     </div>	
				<br>
				<div id="kriteriahasilpilih">
						<strong class="text-success">- Kriteria Hasil</strong><br>
					 <?php
						if ($id_diagnosis!='' && $id_kriteria_hasil!='0'):
				$_arrd = explode('#',$id_diagnosis);
		  for ($i=0;$i<count($_arrd);$i++) :
	      $qds = $this->db->query("select \"KODE\",\"NAMA_DIAGNOSIS\" from askep_diagnosis where \"KODE\"='".$_arrd[$i]."'");
		  $rds = $qds->getResultArray();
		  	echo '<strong>'.@$rds[0]['NAMA_DIAGNOSIS'].'</strong><br>';		
						$_arr = explode('#',$id_kriteria_hasil);
		  for ($j=0;$j<count($_arr);$j++) {
			  $sql	= $this->db->query("select * from askep_kriteria_hasil where \"KODE\" = '".$_arr[$j]."' order by \"KODE\" ASC");
			   $ds = $sql->getResultArray();
			  if (@$rds[0]['KODE']==@$ds[0]['KODEDIAGNOSIS']) :
					 echo @$ds[0]['KODE'].' - '.$ds[0]['KRITERIA'].'<br>'; 
				endif;	
			
			}
				endfor;		
				endif;
			?>
     </div>	
			</td>
        <td width="25%" valign="top">
						<div id="int_observasipilih">
							<strong class="text-success">- Observasi</strong> <br>
					 <?php
							if ($id_diagnosis!='' && $id_int_observasi!='0'):
								$_arrd = explode('#',$id_diagnosis);
		  for ($i=0;$i<count($_arrd);$i++) :
	      $qds = $this->db->query("select \"KODE\",\"NAMA_DIAGNOSIS\" from askep_diagnosis where \"KODE\"='".$_arrd[$i]."'");
		  $rds = $qds->getResultArray();
		  	echo '<strong>'.@$rds[0]['NAMA_DIAGNOSIS'].'</strong><br>';		
						$_arr = explode('#',$id_int_observasi);
		  for ($j=0;$j<count($_arr);$j++) {
			  $sql	= $this->db->query("select * from askep_int_observasi where \"KODE\" = '".$_arr[$j]."' order by \"KODE\" ASC");
			   $ds = $sql->getResultArray();
			  if ($rds[0]['KODE']==$ds[0]['KODEDIAGNOSIS']) :
					 echo @$ds[0]['KODE'].' - '.$ds[0]['OBSERVASI'].'<br>'; 
				endif;	
			
			}
				endfor;		
			
				endif;			
			?>
     </div>	
				 <br>
					<div id="int_terapeutikpilih">
							<strong class="text-success">- Terapeutik </strong><br>
					 <?php
						if ($id_diagnosis!='' && $id_int_terapeutik!='0'):
							$_arrd = explode('#',$id_diagnosis);
		  for ($i=0;$i<count($_arrd);$i++) :
	      $qds = $this->db->query("select \"KODE\",\"NAMA_DIAGNOSIS\" from askep_diagnosis where \"KODE\"='".$_arrd[$i]."'");
		  $rds = $qds->getResultArray();
		  	echo '<strong>'.@$rds[0]['NAMA_DIAGNOSIS'].'</strong><br>';		
						$_arr = explode('#',$id_int_terapeutik);
		  for ($j=0;$j<count($_arr);$j++) {
			  $sql	= $this->db->query("select * from askep_int_terapi where \"KODE\" = '".$_arr[$j]."' order by \"KODE\" ASC");
			   $ds = $sql->getResultArray();
			  if (@$rds[0]['KODE']==@$ds[0]['KODEDIAGNOSIS']) :
					 echo @$ds[0]['KODE'].' - '.$ds[0]['TERAPI'].'<br>'; 
				endif;	
			
			}
				endfor;		
						
				endif;
			?>
     </div>	
					<br>
					<div id="int_edukasipilih">
						<strong class="text-success">- Edukasi</strong> <br>
					 <?php
					
						if ($id_diagnosis!='' && $id_int_edukasi!='0'):
							$_arrd = explode('#',$id_diagnosis);
		  for ($i=0;$i<count($_arrd);$i++) :
	      $qds = $this->db->query("select \"KODE\",\"NAMA_DIAGNOSIS\" from askep_diagnosis where \"KODE\"='".$_arrd[$i]."'");
		  $rds = $qds->getResultArray();
		  	echo '<strong>'.@$rds[0]['NAMA_DIAGNOSIS'].'</strong><br>';		
						$_arr = explode('#',$id_int_edukasi);
		  for ($j=0;$j<count($_arr);$j++) {
			  $sql	= $this->db->query("select * from askep_int_edukasi where \"KODE\" = '".$_arr[$j]."' order by \"KODE\" ASC");
			   $ds = $sql->getResultArray();
			  if (@$rds[0]['KODE']==@$ds[0]['KODEDIAGNOSIS']) :
					 echo @$ds[0]['KODE'].' - '.$ds[0]['EDUKASI'].'<br>'; 
				endif;	
			
			}
				endfor;		
						
		
				endif;
			?>
     </div>	
					<br>
					<div id="int_kolaborasipilih">
						<strong class="text-success">- Kolaborasi</strong> <br>
					 <?php
						if ($id_diagnosis!='' && $id_int_kolaborasi!='0'):
							$_arrd = explode('#',$id_diagnosis);
		  for ($i=0;$i<count($_arrd);$i++) :
	      $qds = $this->db->query("select \"KODE\",\"NAMA_DIAGNOSIS\" from askep_diagnosis where \"KODE\"='".$_arrd[$i]."'");
		  $rds = $qds->getResultArray();
		  	echo '<strong>'.@$rds[0]['NAMA_DIAGNOSIS'].'</strong><br>';		
						$_arr = explode('#',$id_int_kolaborasi);
		  for ($j=0;$j<count($_arr);$j++) {
			  $sql	= $this->db->query("select * from askep_int_kolaborasi where \"KODE\" = '".$_arr[$j]."' order by \"KODE\" ASC");
			   $ds = $sql->getResultArray();
			  if (@$rds[0]['KODE']==@$ds[0]['KODEDIAGNOSIS']) :
					 echo @$ds[0]['KODE'].' - '.$ds[0]['KOLABORASI'].'<br>'; 
				endif;	
			
			}
				endfor;		
						
				endif;
			?>
     </div>	
				</td>
        <td width="25%" valign="top">
					<div id="imp_observasipilih">
							<strong class="text-success">- Observasi</strong> <br>
					 <?php 
						if ($id_diagnosis!='' && $id_imp_observasi!='0'):
							$_arrd = explode('#',$id_diagnosis);
		  for ($i=0;$i<count($_arrd);$i++) :
	      $qds = $this->db->query("select \"KODE\",\"NAMA_DIAGNOSIS\" from askep_diagnosis where \"KODE\"='".$_arrd[$i]."'");
		  $rds = $qds->getResultArray();
		  	echo '<strong>'.@$rds[0]['NAMA_DIAGNOSIS'].'</strong><br>';		
						$_arr = explode('#',$id_imp_observasi);
		  for ($j=0;$j<count($_arr);$j++) {
			  $sql	= $this->db->query("select * from askep_imp_observasi where \"KODE\" = '".$_arr[$j]."' order by \"KODE\" ASC");
			   $ds = $sql->getResultArray();
			  if ($rds[0]['KODE']==$ds[0]['KODEDIAGNOSIS']) :
					 echo @$ds[0]['KODE'].' - '.$ds[0]['OBSERVASI'].'<br>'; 
				endif;	
			
			}
				endfor;		
						
			
				endif;	
			?>
     </div>	
					<br>
					<div id="imp_terapeutikpilih">
						<strong class="text-success">- Terapeutik</strong> <br>
					 <?php
							if ($id_diagnosis!=''  && $id_imp_terapeutik!='0'):
							$_arrd = explode('#',$id_diagnosis);
		  for ($i=0;$i<count($_arrd);$i++) :
	      $qds = $this->db->query("select \"KODE\",\"NAMA_DIAGNOSIS\" from askep_diagnosis where \"KODE\"='".$_arrd[$i]."'");
		  $rds = $qds->getResultArray();
		  	echo '<strong>'.@$rds[0]['NAMA_DIAGNOSIS'].'</strong><br>';		
						$_arr = explode('#',$id_imp_terapeutik);
		  for ($j=0;$j<count($_arr);$j++) {
			  $sql	= $this->db->query("select * from askep_imp_terapi where \"KODE\" = '".$_arr[$j]."' order by \"KODE\" ASC");
			   $ds = $sql->getResultArray();
			  if (@$rds[0]['KODE']==@$ds[0]['KODEDIAGNOSIS']) :
					 echo @$ds[0]['KODE'].' - '.$ds[0]['TERAPI'].'<br>'; 
				endif;	
			
			}
				endfor;		
						
			
				endif;	
			?>
     </div>	
					<br>
					<div id="imp_edukasipilih">
						<strong class="text-success">- Edukasi</strong> <br>
					 <?php
							if ($id_diagnosis!='' && $id_imp_edukasi!='0'):
							$_arrd = explode('#',$id_diagnosis);
		  for ($i=0;$i<count($_arrd);$i++) :
	      $qds = $this->db->query("select \"KODE\",\"NAMA_DIAGNOSIS\" from askep_diagnosis where \"KODE\"='".$_arrd[$i]."'");
		  $rds = $qds->getResultArray();
		  	echo '<strong>'.@$rds[0]['NAMA_DIAGNOSIS'].'</strong><br>';		
						$_arr = explode('#',$id_imp_edukasi);
		  for ($j=0;$j<count($_arr);$j++) {
			  $sql	= $this->db->query("select * from askep_imp_edukasi where \"KODE\" = '".$_arr[$j]."' order by \"KODE\" ASC");
			   $ds = $sql->getResultArray();
			  if (@$rds[0]['KODE']==@$ds[0]['KODEDIAGNOSIS']) :
					 echo @$ds[0]['KODE'].' - '.$ds[0]['EDUKASI'].'<br>'; 
				endif;	
			
			}
				endfor;		
						
				endif;
			?>
     </div>	
				<br>	
			<div id="imp_kolaborasipilih">
				<strong class="text-success">- Kolaborasi</strong> <br>
					 <?php
				if ($id_diagnosis!='' && $id_imp_kolaborasi!='0'):
					$_arrd = explode('#',$id_diagnosis);
		  for ($i=0;$i<count($_arrd);$i++) :
	      $qds = $this->db->query("select \"KODE\",\"NAMA_DIAGNOSIS\" from askep_diagnosis where \"KODE\"='".$_arrd[$i]."'");
		  $rds = $qds->getResultArray();
		  	echo '<strong>'.@$rds[0]['NAMA_DIAGNOSIS'].'</strong><br>';		
						$_arr = explode('#',$id_imp_kolaborasi);
		  for ($j=0;$j<count($_arr);$j++) {
			  $sql	= $this->db->query("select * from askep_imp_kolaborasi where \"KODE\" = '".$_arr[$j]."' order by \"KODE\" ASC");
			   $ds = $sql->getResultArray();
			  if (@$rds[0]['KODE']==@$ds[0]['KODEDIAGNOSIS']) :
					 echo @$ds[0]['KODE'].' - '.$ds[0]['KOLABORASI'].'<br>'; 
				endif;	
			
			}
				endfor;		
				
				endif;
			?>
     </div>	
			</td>
      
    </tr>
   
</table>
   