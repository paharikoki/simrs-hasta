<?php
$output = '';
if ($this->request->getGet('mod') === 'edit' && $this->request->getGet('id')) {
    $judul = '<i class="fa fa-edit"></i> Edit';
    $collapse = ''; $card_element =  card_element();
    $id = enc_dec(2, $this->request->getGet('id'));
    $q = $this->mapp->qdetail_tarif($id);
    if (count($q->getResult()) > 0) {
        $row = $q->getResult('array');
        $id=$row[0]['ID'];
        $id_tarif=$row[0]['ID_TARIF'];
	    $id_sktarif = $row[0]['ID_SKTARIF'];
        $id_kelas=$row[0]['ID_KELAS'];
        $idkelompok_pasien = $row[0]['IDKELOMPOK_PASIEN'];
        $total_tarif = $row[0]['TOTAL_TARIF'];
        $masa_berlaku = date_empty_1970(dateformatindo($row[0]['MASA_BERLAKU'],71));
    }
} else {
    $judul = '<i class="fa fa-plus"></i> Add';  $card_element =  card_element_1();
    $id='';$id_kelas = 100; $masa_berlaku = '30-12-2030'; $id_sktarif =2;
    $id_tarif =   $total_tarif = '';
    $collapse = 'collapsed-card';
}

$output.='<section id="adddata" class="content">
    <div class="card '.$collapse.' card-outline card-secondary">
    <div class="card-header">
      <h3 class="card-title font-weight-bold"><a data-card-widget="collapse" style="cursor:pointer;">'.$judul.'</a></h3>
      '.$card_element.'
    </div>
    <div class="card-body">
    <form role="form" name="myform1" method="post" id="myform1">
    '.hidden_('txtID',@$id).'
  '.hidden_('txtidtarif',@$idtarif).'
    <div class="row match-height ">
        <div class="col-lg-2 col-md-3">';
             $qkelas = $this->mapp->qkelas(0);
             $output.='<select class="form-control form-control-sm required" name="selkelas" id="selkelas">
             <option value="">[ Pilih Kelas ]</option>';
             foreach ($qkelas->getResult() as $row) {
                $sel = (@$id_kelas==$row->ID)?'selected':'';    
                $output.='<option value="'.$row->ID.'" '.$sel.'>'.$row->KELAS.'</option>';  
             }   
             $output.='</select>';  
            
     
        $output.='</div>
        <div class="col-lg-2 col-md-2">
           '.text_number('txtnominal',@$total_tarif,'10','required','[Nominal]').'
        </div>
        <div class="col-lg-2 col-md-2">'.$this->simrs->kelompok_pasien(@$idkelompok_pasien,1).'</div>
        <div class="col-lg-3 col-md-3">';
        $qsk = $this->mapp->qsktarif(0);
        $output.='<select class="form-control form-control-sm required" name="selsktarif" id="selsktarif">
        <option value="">[ Pilih SK Tarif ]</option>';
        foreach ($qsk->getResult() as $rsk) {
           $sel = ( @$id_sktarif==$rsk->ID)?'selected':'';    
           $output.='<option value="'.$rsk->ID.'" '.$sel.'>'.$rsk->NO.'</option>';  
        }   
        $output.='</select>';  
       
       $output.='</div>
        <div class="col-lg-3 col-md-3">
        '.text_date('txttgl',@$masa_berlaku,'20','','[Masa Berlaku]').'
        </div>

    </div>
    <div class="row match-height pt-2">    
         <div class="col-lg-3 col-md-3">
            '.btn_submit().'
        </div>
    </div>
   

          
  
  

</form>
   
        <div id="hasilsimpan" class="mt-1"></div> 
           
    </div>
  </div>
</section>';
echo $output;
?>