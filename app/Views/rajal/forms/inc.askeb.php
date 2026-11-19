   
<table class="table table-bordered table-hover" width="100%">
    <tr>
      <td colspan="2"><strong>Diagnosis, Intervensi dan Implementasi Keperawatan</strong></td>
    </tr>
		<tr>
      <td width="15%">Sub Kategori</td>
			<td width="85%"><?php 
				$qkat = $this->db->query("select * from askep_kategori where \"STATUSID\"='1' order by \"NAMAKATEGORI\" ASC");
				$val_1 = explode("#",$id_kategori); $i = 0;
				foreach ($qkat->getResultArray() as $rkat):
				echo ' <label class="checkbox-inline font-weight-normal">
				  <input type="checkbox" class="required" name="askep_kategori[]" id="askep_kategori" value="'.$rkat['ID'].'"'; if(!empty($val_1[$i])) {
					if($val_1[$i]==$rkat['ID']){ echo "Checked"; $i++;}
					} 
				echo '> '.$rkat['NAMAKATEGORI'].' </label> &nbsp; ';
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
	
		foreach($sql->getResultArray() as $ds){
			$_arr = explode('#',$id_diagnosis);
			echo '<label class="checkbox-inline font-weight-normal"><input type="checkbox" name="askep_diagnosis[]" id="askep_diagnosis" value="'.$ds['KODE'].'" class="simple required"';
				$sel = (in_array($ds['KODE'],$_arr,true))?' checked':'';
				echo $sel; 
			echo '> '.$ds['KODE'].' - '.$ds['NAMA_DIAGNOSIS'].' </label><br>';
		}
		
	}else{
		echo 'Tidak ada diagnosis di kategori tersebut';
	}
	endfor;	
	endif;			
			?>
      </div>
				<?=textarea_('txtdiagnosis_keb',$DIAGNOSIS_KEB,'200','','[Diagnosis Kebidanan]')?>
				
				</td>
    </tr>
		</table>
<table class="table table-bordered table-hover" width="100%">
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
				if ($id_diagnosis!=''):
				$_arrd = explode('#',$id_diagnosis);
		  for ($i=0;$i<count($_arrd);$i++) :
	      $qds = $this->db->query("select \"NAMA_DIAGNOSIS\" from askep_diagnosis where \"KODE\"='".$_arrd[$i]."'");
		  $rds = $qds->getResultArray();
		  
			
			$sql	= $this->db->query("select * from askep_penyebab where \"KODEDIAGNOSIS\"='".$_arrd[$i]."' and \"STATUSID\"='1' order by \"KODE\" ASC");
	if($sql->getNumRows() > 0){
		echo '<strong>'.@$rds[0]['NAMA_DIAGNOSIS'].'</strong><br>';	
		foreach($sql->getResultArray() as $ds){
			$_arr = explode('#',$id_penyebab);
			echo '<label class="checkbox-inline font-weight-normal"><input type="checkbox" name="askep_penyebab[]" id="askep_penyebab" value="'.$ds['KODE'].'" class="simple required"';
			$sel = (in_array($ds['KODE'],$_arr,true))?' checked':'';
				echo $sel; 
			echo '> '.$ds['KODE'].' - '.$ds['PENYEBAB'].' </label><br>';
		}
		
		
	}else{
		echo 'Tidak ada Penyebab di diagnosis tersebut<br>';
	}
	endfor;
				endif;	
			?>
     </div>	
			
					<div id="gejalapilih">
						<strong class="text-success">- Gejala</strong> <br>
					 <?php
				if ($id_diagnosis!=''):
				$_arrd = explode('#',$id_diagnosis);
		  for ($i=0;$i<count($_arrd);$i++) :
	      $qds = $this->db->query("select \"NAMA_DIAGNOSIS\" from askep_diagnosis where \"KODE\"='".$_arrd[$i]."'");
		  $rds = $qds->getResultArray();
		  
		
			  $ss	= $this->db->query("select * from askep_penanda where \"KODEDIAGNOSIS\" = '".$_arrd[$i]."' order by \"KODE\" ASC");
			 
			  if($ss->getNumRows() > 0){
						echo '<strong>'.@$rds[0]['NAMA_DIAGNOSIS'].'</strong><br>';			
				  foreach($ss->getResultArray() as $ds){
						$_arr = explode('#',$id_gejala);	
					echo '<label class="checkbox-inline font-weight-normal"><input type="checkbox" class="simple" name="askep_gejala[]" id="askep_gejala" value="'.$ds['KODE'].'" ';
					$sel = (in_array($ds['KODE'],$_arr,true))?' checked':'';
				  echo $sel;
					echo '> '.$ds['KODE'].' - '.$ds['TANDA_GEJALA'].'</label><br>';
				  }
			  }else{
				echo 'Tidak ada daftar gejala di diagnosis tersebut';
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
					if ($id_diagnosis!=''):
				$_arrd = explode('#',$id_diagnosis);
		  for ($i=0;$i<count($_arrd);$i++) :
	      $qds = $this->db->query("select \"NAMA_DIAGNOSIS\" from askep_diagnosis where \"KODE\"='".$_arrd[$i]."'");
		  $rds = $qds->getResultArray();
							
			  $ss	= $this->db->query("select * from askep_luaran where \"KODEDIAGNOSIS\" = '".$_arrd[$i]."' order by \"KODE\" ASC");

			  if($ss->getNumRows() > 0){
						echo '<strong>'.@$rds[0]['NAMA_DIAGNOSIS'].'</strong><br>';			
				  foreach($ss->getResultArray() as $ds){
						$_arr = explode('#',$id_kriteria_luaran);		
					echo '<label class="checkbox-inline font-weight-normal"><input type="checkbox" class="simple" name="askep_luaran[]" id="askep_luaran" value="'.$ds['KODE'].'" ';
					$sel = (in_array($ds['KODE'],$_arr,true))?' checked':'';
				  echo $sel;
					echo '> '.$ds['KODE'].' - '.$ds['LUARAN'].'</label><br>';
				  }
			  }else{
				echo 'Tidak ada daftar luaran di diagnosis tersebut';
  			  }
			 endfor;		
				endif;				
			?>
     </div>	
				
				<div id="kriteriahasilpilih">
						<strong class="text-success">- Kriteria Hasil</strong><br>
					 <?php
						if ($id_diagnosis!=''):
				$_arrd = explode('#',$id_diagnosis);
		  for ($i=0;$i<count($_arrd);$i++) :
	      $qds = $this->db->query("select \"NAMA_DIAGNOSIS\" from askep_diagnosis where \"KODE\"='".$_arrd[$i]."'");
		  $rds = $qds->getResultArray();
					
			 $ss	= $this->db->query("select * from askep_kriteria_hasil where \"KODEDIAGNOSIS\" = '".$_arrd[$i]."' order by \"KODE\" ASC");
			 
			  if($ss->getNumRows() > 0){
						echo '<strong>'.@$rds[0]['NAMA_DIAGNOSIS'].'</strong><br>';		
				  foreach($ss->getResultArray() as $ds){
							$_arr = explode('#',$id_kriteria_hasil);	
					echo '<label class="checkbox-inline font-weight-normal"><input type="checkbox" class="simple" name="askep_kriteriahasil[]" id="askep_kriteriahasil" value="'.$ds['KODE'].'" ';
					$sel = (in_array($ds['KODE'],$_arr,true))?' checked':'';
				  echo $sel;
					echo '> '.$ds['KODE'].' - '.$ds['KRITERIA'].'</label><br>';
				  }
			  }else{
				echo 'Tidak ada daftar kriteria hasil  di diagnosis tersebut';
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
							if ($id_diagnosis!=''):
				$_arrd = explode('#',$id_diagnosis);
		  for ($i=0;$i<count($_arrd);$i++) :
	      $qds = $this->db->query("select \"NAMA_DIAGNOSIS\" from askep_diagnosis where \"KODE\"='".$_arrd[$i]."'");
		  $rds = $qds->getResultArray();
							
			  $ss	= $this->db->query("select * from askep_int_observasi where \"KODEDIAGNOSIS\" = '".$_arrd[$i]."' order by \"KODE\" ASC");
			 
			  if($ss->getNumRows() > 0){
					echo '<strong>'.@$rds[0]['NAMA_DIAGNOSIS'].'</strong><br>';		
				  foreach($ss->getResultArray() as $ds){
							$_arr = explode('#',$id_int_observasi);	
					echo '<label class="checkbox-inline font-weight-normal"><input type="checkbox" class="simple" name="askep_int_observasi[]" id="askep_int_observasi" value="'.$ds['KODE'].'" ';
					$sel = (in_array($ds['KODE'],$_arr,true))?' checked':'';
				  echo $sel;
					echo '> '.$ds['KODE'].' - '.$ds['OBSERVASI'].'</label><br>';
				  }
			  }else{
				echo 'Tidak ada daftar  Intervensi-Observasi   di diagnosis tersebut';
  			  }
					endfor;		
				endif;			
			?>
     </div>	
				
					<div id="int_terapeutikpilih">
							<strong class="text-success">- Terapeutik </strong><br>
					 <?php
						if ($id_diagnosis!=''):
				$_arrd = explode('#',$id_diagnosis);
		  for ($i=0;$i<count($_arrd);$i++) :
	      $qds = $this->db->query("select \"NAMA_DIAGNOSIS\" from askep_diagnosis where \"KODE\"='".$_arrd[$i]."'");
		  $rds = $qds->getResultArray();
						
			  $ss	= $this->db->query("select * from askep_int_terapi where \"KODEDIAGNOSIS\" = '".$_arrd[$i]."' order by \"KODE\" ASC");
			 
			  if($ss->getNumRows() > 0){
					echo '<strong>'.@$rds[0]['NAMA_DIAGNOSIS'].'</strong><br>';		
				  foreach($ss->getResultArray() as $ds){
							$_arr = explode('#',$id_int_terapeutik);	
					echo '<label class="checkbox-inline font-weight-normal"><input type="checkbox" class="simple" name="askep_int_terapi[]" id="askep_int_terapi" value="'.$ds['KODE'].'" ';
				 $sel = (in_array($ds['KODE'],$_arr,true))?' checked':'';
				  echo $sel;
					echo '> '.$ds['KODE'].' - '.$ds['TERAPI'].'</label><br>';
				  }
			  }else{
				echo 'Tidak ada daftar  Intervensi-Terapeutik   di diagnosis tersebut';
  			  }
				endfor;		
				endif;
			?>
     </div>	
					
					<div id="int_edukasipilih">
						<strong class="text-success">- Edukasi</strong> <br>
					 <?php
				if ($id_diagnosis!=''):
				$_arrd = explode('#',$id_diagnosis);
		  for ($i=0;$i<count($_arrd);$i++) :
	      $qds = $this->db->query("select \"NAMA_DIAGNOSIS\" from askep_diagnosis where \"KODE\"='".$_arrd[$i]."'");
		  $rds = $qds->getResultArray();
						
			  $ss	= $this->db->query("select * from askep_int_edukasi where \"KODEDIAGNOSIS\" = '".$_arrd[$i]."' order by \"KODE\" ASC");
			
			  if($ss->getNumRows() > 0){
					echo '<strong>'.@$rds[0]['NAMA_DIAGNOSIS'].'</strong><br>';
				  foreach($ss->getResultArray() as $ds){
								$_arr = explode('#',$id_int_edukasi);	
					echo '<label class="checkbox-inline font-weight-normal"><input type="checkbox" class="simple" name="askep_int_edukasi[]" id="askep_int_edukasi" value="'.$ds['KODE'].'" ';
 $sel = (in_array($ds['KODE'],$_arr,true))?' checked':'';
				  echo $sel;
					echo '> '.$ds['KODE'].' - '.$ds['EDUKASI'].'</label><br>';
				  }
			  }else{
				echo 'Tidak ada daftar  Intervensi-Edukasi   di diagnosis tersebut';
  			  }
				endfor;		
				endif;
			?>
     </div>	
					
					<div id="int_kolaborasipilih">
						<strong class="text-success">- Kolaborasi</strong> <br>
					 <?php
						if ($id_diagnosis!=''):
				$_arrd = explode('#',$id_diagnosis);
		  for ($i=0;$i<count($_arrd);$i++) :
	      $qds = $this->db->query("select \"NAMA_DIAGNOSIS\" from askep_diagnosis where \"KODE\"='".$_arrd[$i]."'");
		  $rds = $qds->getResultArray();
						
			  $ss	= $this->db->query("select * from askep_int_kolaborasi where \"KODEDIAGNOSIS\" = '".$_arrd[$i]."' order by \"KODE\" ASC");
			
			  if($ss->getNumRows() > 0){
						echo '<strong>'.@$rds[0]['NAMA_DIAGNOSIS'].'</strong><br>';
				  foreach($ss->getResultArray() as $ds){
							$_arr = explode('#',$id_int_kolaborasi);	
					echo '<label class="checkbox-inline font-weight-normal"><input type="checkbox" class="simple" name="askep_int_kolaborasi[]"  id="askep_int_kolaborasi[]" value="'.$ds['KODE'].'" ';
					$sel = (in_array($ds['KODE'],$_arr,true))?' checked':'';
				  echo $sel;
					echo '> '.$ds['KODE'].' - '.$ds['KOLABORASI'].'</label><br>';
				  }
			  }else{
				echo 'Tidak ada daftar Intervensi-Kolaborasi  di diagnosis tersebut';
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
						if ($id_diagnosis!=''):
				$_arrd = explode('#',$id_diagnosis);
		  for ($i=0;$i<count($_arrd);$i++) :
	      $qds = $this->db->query("select \"NAMA_DIAGNOSIS\" from askep_diagnosis where \"KODE\"='".$_arrd[$i]."'");
		  $rds = $qds->getResultArray();
						
			  $ss	= $this->db->query("select * from askep_imp_observasi where \"KODEDIAGNOSIS\" = '".$_arrd[$i]."' order by \"KODE\" ASC");
			
			  if($ss->getNumRows() > 0){
						echo '<strong>'.@$rds[0]['NAMA_DIAGNOSIS'].'</strong><br>';
				  foreach($ss->getResultArray() as $ds){
							$_arr = explode('#',$id_imp_observasi);	
					echo '<label class="checkbox-inline font-weight-normal"><input type="checkbox" class="simple" name="askep_imp_observasi[]" id="askep_imp_observasi" value="'.$ds['KODE'].'" ';
					$sel = (in_array($ds['KODE'],$_arr,true))?' checked':'';
				  echo $sel;
					echo '> '.$ds['KODE'].' - '.$ds['OBSERVASI'].'</label><br>';
				  }
			  }else{
				echo 'Tidak ada daftar Implementasi-Observasi  di diagnosis tersebut';
  			  }
					endfor;		
				endif;	
			?>
     </div>	
					
					<div id="imp_terapeutikpilih">
						<strong class="text-success">- Terapeutik</strong> <br>
					 <?php
							if ($id_diagnosis!=''):
				$_arrd = explode('#',$id_diagnosis);
		  for ($i=0;$i<count($_arrd);$i++) :
	      $qds = $this->db->query("select \"NAMA_DIAGNOSIS\" from askep_diagnosis where \"KODE\"='".$_arrd[$i]."'");
		  $rds = $qds->getResultArray();
						
			  $ss	= $this->db->query("select * from askep_imp_terapi where \"KODEDIAGNOSIS\" = '".$_arrd[$i]."' order by \"KODE\" ASC");
			 
			  if($ss->getNumRows() > 0){
					echo '<strong>'.@$rds[0]['NAMA_DIAGNOSIS'].'</strong><br>';
				  foreach($ss->getResultArray() as $ds){
							$_arr = explode('#',$id_imp_terapeutik);	
					echo '<label class="checkbox-inline font-weight-normal"><input type="checkbox" class="simple" name="askep_imp_terapi[]" id="askep_imp_terapi" value="'.$ds['KODE'].'" ';
				$sel = (in_array($ds['KODE'],$_arr,true))?' checked':'';
				  echo $sel;
					echo '> '.$ds['KODE'].' - '.$ds['TERAPI'].'</label><br>';
				  }
			  }else{
				echo 'Tidak ada daftar Implementasi-Terapeutik  di diagnosis tersebut';
  			  }
						endfor;		
				endif;	
			?>
     </div>	
					
					<div id="imp_edukasipilih">
						<strong class="text-success">- Edukasi</strong> <br>
					 <?php
							if ($id_diagnosis!=''):
				$_arrd = explode('#',$id_diagnosis);
		  for ($i=0;$i<count($_arrd);$i++) :
	      $qds = $this->db->query("select \"NAMA_DIAGNOSIS\" from askep_diagnosis where \"KODE\"='".$_arrd[$i]."'");
		  $rds = $qds->getResultArray();
						
			  $ss	= $this->db->query("select * from askep_imp_edukasi where \"KODEDIAGNOSIS\" = '".$_arrd[$i]."' order by \"KODE\" ASC");
			
			  if($ss->getNumRows() > 0){
						echo '<strong>'.@$rds[0]['NAMA_DIAGNOSIS'].'</strong><br>';
				  foreach($ss->getResultArray() as $ds){
							$_arr = explode('#',$id_imp_edukasi);
					echo '<label class="checkbox-inline font-weight-normal"><input type="checkbox" class="simple" name="askep_imp_edukasi[]" id="askep_imp_edukasi" value="'.$ds['KODE'].'" ';
					$sel = (in_array($ds['KODE'],$_arr,true))?' checked':'';
				  echo $sel;
					echo '> '.$ds['KODE'].' - '.$ds['EDUKASI'].'</label><br>';
				  }
			  }else{
				echo 'Tidak ada daftar Implementasi-Edukasi  di diagnosis tersebut';
  			  }
						endfor;		
				endif;
			?>
     </div>	
					
			<div id="imp_kolaborasipilih">
				<strong class="text-success">- Kolaborasi</strong> <br>
					 <?php
				if ($id_diagnosis!=''):
				$_arrd = explode('#',$id_diagnosis);
		  for ($i=0;$i<count($_arrd);$i++) :
	      $qds = $this->db->query("select \"NAMA_DIAGNOSIS\" from askep_diagnosis where \"KODE\"='".$_arrd[$i]."'");
		  $rds = $qds->getResultArray();
				
			  $ss	= $this->db->query("select * from askep_imp_kolaborasi where \"KODEDIAGNOSIS\" = '".$_arrd[$i]."' order by \"KODE\" ASC");
			 
			  if($ss->getNumRows() > 0){
					echo '<strong>'.@$rds[0]['NAMA_DIAGNOSIS'].'</strong><br>';
				  foreach($ss->getResultArray() as $ds){
							$_arr = explode('#',$id_imp_kolaborasi);
					echo '<label class="checkbox-inline font-weight-normal"><input type="checkbox" class="simple" name="askep_imp_kolaborasi[]" id="askep_imp_kolaborasi" value="'.$ds['KODE'].'" ';
					$sel = (in_array($ds['KODE'],$_arr,true))?' checked':'';
				  echo $sel;
					echo '> '.$ds['KODE'].' - '.$ds['KOLABORASI'].'</label><br>';
				  }
			  }else{
				echo 'Tidak ada daftar Implementasi-Kolaborasi  di diagnosis tersebut';
  			  }
					endfor;		
				endif;
			?>
     </div>	
			</td>
      
    </tr>
   
</table>
<table class="table table-bordered table-hover" width="100%">
    <tr>
        <td colspan="4" class="bg-teal">Evaluasi Keperawatan</td>
    </tr>
    <tr>
        <td width="10%">Subyektif</td>
        <td width="40%"><?php
        echo textarea_('txtsubyektif',$EVALUASI_S,'500','ckeditor','[Subyektif]');
        ?></td>
        <td >Obyektif</td>
        <td width="40%"><?php
        echo textarea_('txtobyektif',$EVALUASI_O,'500','ckeditor','[Obyektif]');
        ?></td>
    </tr>
    <tr>
        <td width="10%">Asesmen</td>
        <td width="40%"><?php
        echo textarea_('txtasesmen',$EVALUASI_A,'500','ckeditor','[Asesmen]');
        ?></td>
        <td>Planning</td>
        <td width="40%"><?php
        echo textarea_('txtplanning',$EVALUASI_P,'500','ckeditor','[Planning]');
        ?></td>
    </tr>
    </table>