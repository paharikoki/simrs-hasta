<?php
$output = '';
if ($this->request->getGet('mod') === 'edit' && $this->request->getGet('id')) {
    $judul = '<i class="fa fa-edit"></i> Edit';
    $collapse = ''; $card_element =  card_element();
    $id = enc_dec(2, $this->request->getGet('id'));
    $q = $this->mapp->qperawat($id);
    if (count($q->getResult()) > 0) {
        $row = $q->getResult('array');
        $id = $row[0]['ID'];
				$idp = $row[0]['IDEMP'];
				$nama = $row[0]['NAMA'];
				$nosip = $row[0]['NO_SIP'];
				$nostr = $row[0]['NO_STR'];
    }
} else {
    $judul = '<i class="fa fa-plus"></i> Add';  $card_element =  card_element_1();
    $id = $idp = $nama =  $nosip = $nostr = '';
    $collapse = 'collapsed-card';
}
$output.='<section id="adddata" class="content">
    <div class="card '.$collapse.' card-outline card-secondary">
    <div class="card-header">
      <h3 class="card-title font-weight-bold"><a data-card-widget="collapse" style="cursor:pointer;">'.$judul.'</a></h3>
      '.$card_element.'
    </div>
    <div class="card-body">
    <form role="form" name="myform1" id="myform1" action="' . base_url('master/perawat_save') . '" method="post">
    <div class="row match-height">
    <div class="col-lg-4 col-md-4">
    <select name="selusers" id="selusers" class="select2 required" title="[Pilih Perawat/Bidan]" style="width:100%">
    <option value="">[Pilih Perawat/Bidan]</option>';
    $idprofesi = "'3','6','10','11','12','13'";
    $qup = $this->mapp->users_profesi($idprofesi);
    foreach ($qup->getResult('array') as $rup):
      $sel = ($idp == $rup['ID'])?' selected':'';
      $nama_users = $rup['GELAR_DEPAN'].' '.$rup['FIRSTNAME'].' '.$rup['LASTNAME'].' '.$rup['GELAR_BELAKANG'];
      $output.='<option value="'.$rup['ID'].'"'.$sel.'>'.$nama_users.'</option>';
    endforeach;	
      
      $output.='</select>	
    
      ' . hidden_('txtID', $id) . '
    </div>
    <div class="col-lg-4 col-md-4">
    ' .  text_simple_size_readonly('txtnama',$nama,'255','required',$size='',$placeholder='').'
   
    </div>
    <div class="col-lg-2 col-md-2">
      ' . text_('txtnostr', $nostr, '50', '','[No STR]') . '	
    </div>
      <div class="col-lg-2 col-md-2">
      ' . text_('txtnosip', $nosip, '50', '','[No SIPP]') . '	
      </div>
      </div>
      <div class="row match-height mt-1">
     
      <div class="col-lg-4 col-md-4">
       ' . btn_submit_small() . '	
      </div>
      </div>
     
    
      
  </form>
        <div id="hasilsimpan" class="mt-1"></div> 
           
    </div>
  </div>
</section>';
echo $output;
?>