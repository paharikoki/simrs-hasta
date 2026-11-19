<?php
$output = '';
if ($this->request->getGet('mod') === 'edit' && $this->request->getGet('id')) {
    $judul = '<i class="fa fa-edit"></i> Edit';
    $collapse = ''; $card_element =  card_element();
    $id = enc_dec(2, $this->request->getGet('id'));
    $q = $this->mapp->qdefault_tarif($id);
    if (count($q->getResult()) > 0) {
      $row = $q->getResult('array');
      $id = $row[0]['ID'];
      $idklinik = $row[0]['ID_KLINIK'];
      $idtarif = $row[0]['ID_TARIF'];
      $id_kelompok_pasien =  $row[0]['ID_KELOMPOK_PASIEN'];
      // $qtarif = $this->mapp->qtarif($idtarif);
      // if (count($qtarif->getResult()) > 0) {
      //   $row = $qtarif->getResult('array');
      //   $nama_tarif = $row[0]['NAMA_TARIF'];
      // } 

    }
} else {
    $judul = '<i class="fa fa-plus"></i> Add';  $card_element =  card_element_1();
    $id = $idklinik = $idtarif ='';
    $id_kelompok_pasien = $nama_tarif = '';
    $collapse = 'collapsed-card';
}
$output.='<section id="adddata" class="content">
    <div class="card '.$collapse.' card-outline card-secondary">
    <div class="card-header">
      <h3 class="card-title font-weight-bold"><a data-card-widget="collapse" style="cursor:pointer;">'.$judul.'</a></h3>
      '.$card_element.'
    </div>
    <div class="card-body">
    <form role="form" name="myform1" id="myform1" method="post">
    <div class="row match-height">
     <div class="col-lg-4 col-md-4">
      '.$this->simrs->poliklinik($idklinik,1).'
      ' . hidden_('txtID', $id) . '
                
      </div>
      <div class="col-lg-3 col-md-3">';
      // $query = $this->db->table('m_kelompok_pasien')->select('ID, NAMA')->where('STATUSID','1');
      // $array_item = $query->get()->getResultArray();
      // $array_item = array_column($array_item, 'ID', 'NAMA');
      //$output.=checkbox_('selkelompok_pasien', @$id_kelompok_pasien,$array_item,'required');
    $output.=$this->simrs->kelompok_pasien(@$id_kelompok_pasien,'required');
     $output.= '</div>
      <div class="col-lg-5 col-md-5">
     
       <select name="selkodetarif[]" id="selkodetarif" class="required col-12" multiple="multiple">
';
		
	  $qlist = $this->db->query("select * from v_tarif_aktif  where STATUSID='1' and ID_KELOMPOK IN (2,28,29) order by NAMA_TARIF ASC");
	 foreach ($qlist->getResultArray() as $rl) {
    
	  $output.='<option value="'.$rl['ID'].'">'.ucwords(strtolower($rl['NAMA_TARIF'])).'</option>';
	 }
	
	
											
	$output.='</select>
      </div>
    </div>
    <div class="row match-height pt-1">
        <div class="col-lg-3 col-md-3">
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