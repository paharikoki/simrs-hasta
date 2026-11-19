<table class="table table-bordered table-stripped" width="100%">
  <tr class="bg-gradient-greylight">
    <td width="3%">No</td> 
    <td> 
      Kelompok  Pemeriksaan &nbsp;
       &nbsp; <a href="javascript:;" id="add_button" onclick="return add_kelompoklab(10);" class="btn btn-info btn-sm">Add</a> 
            <a href="javascript:;" id="remove_button" onclick="return removeElement_new('kelompoklabDiv','jumlah_item_1','add_item_1');" class="btn btn-info btn-sm">Remove</a>
    </td>
    
  </tr>
   </table>

 <?php 
  if ($this->request->getGet('mod')=='edit' && is_numeric($this->request->getGet('idt'))) { 
     $i=1;
    $qhl = $this->mpenunjang->qhasil_lab_header($idexp)->getResultArray();
    $jumlah = count($qhl);
    foreach ($qhl as $rhl) {
     
      
  
       
    ?>
  <table class="table table-bordered table-stripped table-hover" width="100%">
  <tr>
    <td width="3%"><?=$i?></td> 
    <td> 
      <select name="seljenis_pemeriksaan_<?=$i?>" id="seljenis_pemeriksaan_<?=$i?>" class="select2 jenis_pemeriksaan required form-control form-control-sm col-8"><option value="">[Pilih]</option>
        <?php
        $qkel = $this->mapp->qkeltariflab(0);
          foreach ($qkel->getResultArray() as $rkel) {
            $sel = (@$rhl['IDKELOMPOKLAB']==$rkel['ID'])?' selected':''; 		 
            echo '<option value="'.$rkel['ID'].'"'.$sel.'>'.$rkel['NAMA'].'</option>';
          }
        ?>           
        </select>
        
    </td>
  </tr>  
</table>

 <div class="hasil_nilairujukan_<?=$i?>">
<?php 
$output='';
$addwhere = '';

		$idkelompok = @$rhl['IDKELOMPOKLAB'];
		$nomer = $i;
  $jk =  @$jenis_kelamin;
  $th =  @$umur_tahun;
  $bln =  @$umur_bulan;
  $hr = @$umur_hari;
		if ($th!='' && $th > 0){
			$addwhere .=" and (".$th." BETWEEN a.UMUR_BAWAH and a.UMUR_ATAS) ";
			$satuan = 'Th';
		} 	
		else if ($th=='0' && $bln > 0){
			$addwhere .=" and (".$bln." BETWEEN a.UMUR_BAWAH and a.UMUR_ATAS) ";
			$satuan = 'Bln';
		} 	
		else if ( $bln=='0' && $hr > 0){
			$addwhere .=" and (".$hr." BETWEEN a.UMUR_BAWAH and a.UMUR_ATAS) ";
			$satuan = 'Hr';
		}


$hasil_lab = $this->mpenunjang->qhasil_lab_detail($idexp)->getResultArray();
$map_hasil = [];
foreach ($hasil_lab as $hl) {
    $map_hasil[$hl['IDJENIS_PEMERIKSAAN']] = $hl;
}

$q = $this->db->query(" select a.* from m_lab_nilairujukan a 
		where a.IDKELOMPOK='".$idkelompok."' and a.STATUSID=1  and  a.IS_HAVE_PARAM=1 order by a.PARENTID ASC,a.URUTAN ASC");

		$output .= ' <div style="max-height:450px; overflow-y:auto;"><table class="table table-bordered table-stripped table-hover m-2" width="100%" id="nilai_rujukan_lab">
								<thead>
                  <tr class="bg-gradient-lightblue">
										<td width="25%">Jenis Pemeriksaan</td> 
										<td width="15%">Metode</td> 
										<td width="15%">Hasil</td> 
										<td width="10%">Satuan</td> 
										<td width="25%">Nilai Rujukan</td> 
										<td width="5%">Hasil Ubnormal?</td> 
										<td width="5%">Tampil</td> 
									</tr>
								</thead><tbody>';
			foreach ($q->getResultArray() as $row) {

				

   
    $metode = '';
    $nilai_hasil = '';
    $nilai_bawah = '';
    $jenis_kelamin ='';
    $is_ubnormal = '';
    $tampil = '';
   

    if (isset($map_hasil[$row['ID']])) {
        $metode = $map_hasil[$row['ID']]['METODE'];
        $nilai_hasil = $map_hasil[$row['ID']]['NILAI_HASIL'];
        $nilai_rujukan = $map_hasil[$row['ID']]['NILAI_RUJUKAN_ATAS'];
        $jenis_kelamin= $map_hasil[$row['ID']]['JENIS_KELAMIN'];
        $is_ubnormal = $map_hasil[$row['ID']]['IS_UBNORMAL'] ? 'checked' : '';
        $tampil = $map_hasil[$row['ID']]['TAMPIL'] ? 'checked' : '';
      
    }

		      $output.='
                <tr>
								
									'.hidden_('txtidpemeriksaan_'.$nomer.'['.@$row['ID'].']',@$row['ID']).'
									'.hidden_('txtnamapemeriksaan_'.$nomer.'['.@$row['ID'].']',@$row['NAMA_PEMERIKSAAN']).'
									'.hidden_('txtsatuan_'.$nomer.'['.@$row['ID'].']',@$row['SATUAN']).'
									<input type="hidden" name="txtjenis_kelamin_'.$nomer.'['.@$row['ID'].']" id="txtjenis_kelamin_'.$nomer.'['.@$row['ID'].']" class="jenis_kelamin_'.@$row['ID'].'"  value="'.@$jenis_kelamin.'">
							
								 </td> 
                <td width="25%">'.$row['NAMA_PEMERIKSAAN'].'
               
                </td> 
								<td width="15%"><input type="text" placeholder="[Metode]" class="form-control form-control-sm " name="txtmetode_'.$nomer.'['.@$row['ID'].']" id="txtmetode_'.$nomer.'_'.$row['ID'].'" maxlength="40" value="'.@$metode.'" size="20" data-toggle="tooltip" data-placement="top" title="" data-original-title="[Metode]"></td> 
                <td width="15%">
               	<input type="text" placeholder="[Hasil Pemeriksaan]" class="form-control form-control-sm " name="txthasil_pemeriksaan_'.$nomer.'['.@$row['ID'].']" id="txthasil_pemeriksaan_'.$nomer.'_'.$row['ID'].'" maxlength="40" value="'.@$nilai_hasil.'" size="20" data-toggle="tooltip" data-placement="top" title="" data-original-title="[Hasil Pemeriksaan]">
                </td> 
                <td width="10%">'.$row['SATUAN'].'</td> 
                	<td width="25%">
										<div class="input-group">
						<input type="text" name="txtnilai_normal_'.$nomer.'['.@$row['ID'].']" id="txtnilai_normal_'.$nomer.'['.@$row['ID'].']" class="form-control form-control-sm nilainormal_'.@$row['ID'].'"   value="'.@$nilai_rujukan.'" maxlength="100" placeholder="[Nilai Normal]">
						<span class="input-group-append">
							<button id="btncari" data-idpemeriksaan="'.$row['ID'].'" data-idkelompok="'.$idkelompok.'" data-nomer="'.$nomer.'" type="button" class="btn btn-default btn-sm"><i class="fa fa-search"></i></button>
						</span>
					</div>';
             
    $output.='<td width="5%"><input type="checkbox" name="txtsel_ubnormal_'.$nomer.'['.@$row['ID'].']" id="txtsel_ubnormal_'.$nomer.'_'.$row['ID'].'" class="simple" value="1" '.$is_ubnormal.'></td> 
                <td width="5%"><input type="checkbox" name="txttampil_'.$nomer.'[]" id="txttampil_'.$nomer.'_'.$row['ID'].'" class="simple required" value="1" '.$tampil.'>   </tr>
              ';  
			}	
     				
    $output .= '</tbody></table></div><br>'; 	 echo $output;?>
 </div>
 <?php $i++;  } ?>   
<div id="add_item_1"></div>
<input type="hidden"  id="jumlah_item_1" name="jumlah_item_1" value="<?=$jumlah?>"/>
<?php } else {
 ?>  
<table class="table table-bordered table-stripped table-hover" width="100%">
  <tr>
    <td width="3%">1</td> 
    <td> 
      <select name="seljenis_pemeriksaan_1" id="seljenis_pemeriksaan_1" class="select2 jenis_pemeriksaan required form-control form-control-sm col-8"><option value="">[Pilih]</option>
        <?php
        $qkel = $this->mapp->qkeltariflab(0);
          foreach ($qkel->getResultArray() as $rkel) {
            $sel = (@$kelompok==$rkel['ID'])?' selected':''; 		 
            echo '<option value="'.$rkel['ID'].'"'.$sel.'>'.$rkel['NAMA'].'</option>';
          }
        ?>           
        </select>
        
    </td>
  </tr>  
</table>
 <div class="hasil_nilairujukan_1"></div>   
<div id="add_item_1"></div>
<input type="hidden"  id="jumlah_item_1" name="jumlah_item_1" value="1"/>

<?php } ?>
