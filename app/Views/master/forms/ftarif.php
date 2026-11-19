<?php
$output = '';
if ($this->request->getGet('mod') === 'edit' && $this->request->getGet('id')) {
    $judul = '<i class="fa fa-edit"></i> Edit';
    $collapse = ''; $card_element =  card_element();
    $id = enc_dec(2, $this->request->getGet('id'));
    $q = $this->mapp->qtarif($id);
    if (count($q->getResult()) > 0) {
        $row = $q->getResult('array');
        $id=$row[0]['ID'];
        $kode_tarif=$row[0]['KODE_TARIF'];
		$name=$row[0]['NAMA_TARIF'];
		$kelompok_tarif=$row[0]['ID_KELOMPOK'];
		$tarif= number_format((float) $row[0]['TARIF'],0,'','');
		$unit =$row[0]['ID_UNIT'];
		$kelompok_eklaim =$row[0]['ID_KELOMPOK_EKLAIM'];
        $kelompok_pasien =$row[0]['ID_KELOMPOK_PASIEN'];
		$satuan =$row[0]['SATUAN'];
        $catatan = $row[0]['CATATAN'];
        $statusid = $row[0]['STATUSID'];
    }
} else {
    $judul = '<i class="fa fa-plus"></i> Add';  $card_element =  card_element_1();
    $id=$name=$unit=$tarif=$kelompok_eklaim=$catatan =''; $statusid = 1;
    $satuan = $kelompok_tarif =''; $id_sktarif = 2; $masa_berlaku = '30-12-2030'; $id_kelas =100; $kelompok_pasien = 1;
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
    '.hidden_('txtID',$id).'

    <div class="row match-height ">
        <div class="col-lg-3 col-md-3">';
            
                $qkel = $this->mapp->qkelompoktarif(0);
                $output .= '<select name="selkelompok_tarif" id="selkelompok_tarif" class="select2 form-control form-control-sm required" data-toggle="tooltip"
                 data-placement="top" title="[Pilih Kelompok Tarif]">';
                 $output .=  '<option value="">[Pilih Kelompok Tarif]</option>';
                 foreach ( $qkel->getResult('array') as $rkel) {
                     $sel = ($kelompok_tarif == $rkel['ID'])?' selected':'';
                     $output .=  '<option value="'.$rkel['ID'].'"'.$sel.'>'.$rkel['KODE'].'. '.$rkel['NAMA'].'</option>';

                 }
                 $output .=  '</select>
     
        </div>
        <div class="col-lg-4 col-md-4">
           '.text_('txtnama',$name,'255','required','[Nama Tarif]').'
        </div>
        <div class="col-lg-3 col-md-3">
        <select name="selsatuan" class="form-control-sm form-control required"
        id="selsatuan" data-toggle="tooltip" data-placement="top"
        title="[Pilih Satuan]">
        <option value="">[Pilih Satuan]</option>';
            $_arrsatuan = array("Per Tindakan","Per Jam","Per Hari","Per Lembar","Per KM","Per Liter","Per Kunjungan");
            foreach ($_arrsatuan as $val) :
            $sel = ($val==$satuan)?' selected':'';
            $output .= '<option value="'.$val.'"'.$sel.'>'.$val.'</option>';
            endforeach;
            $output .= '</select>
        </div>
        <div class="col-lg-2 col-md-2">';
        $array_item = array("Aktif" => "1", "Tidak Aktif" => "0");
         $output .= radio_keyval('selstatus',@$statusid,$array_item,'').'
       </div>
    </div>
    <div class="row match-height pt-1">
        <div class="col-lg-3 col-md-3">
        <select id="selkelompok_eklaim" name="selkelompok_eklaim"
        class="select2 required form-control form-control-sm" data-toggle="tooltip"
        data-placement="top" title="[Pilih Kelompok Eklaim]">
        <option value="">[Pilih Kelompok Eklaim]</option>';
       
            $qkel = $this->mapp->qkelompoktarifeklaim();
            foreach ($qkel->getResult('array') as $rkel) :
            $sel = ($rkel['ID']==$kelompok_eklaim)?' selected':'';
            $output .=  '<option value="'.$rkel['ID'].'"'.$sel.'>'.$rkel['NAMA'].'</option>';
            endforeach;
           
$output .= '</select>
        </div>
      
        <div class="col-lg-2 col-md-2">
        <select id="selkelompok_pasien" name="selkelompok_pasien"
        class="required form-control form-control-sm" data-toggle="tooltip"
        data-placement="top" title="[Pilih Kelompok Pasien]">
        <option value="">[Pilih Kelompok Pasien]</option>';
       
$qkel = $this->mapp->qkelompok_pasien();
foreach ($qkel->getResult('array') as $rkel) :
$sel = ($rkel['ID']==$kelompok_pasien)?' selected':'';
$output .=  '<option value="'.$rkel['ID'].'"'.$sel.'>'.$rkel['NAMA'].'</option>';
endforeach;

$output .= '</select></div>
        <div class="col-lg-4 col-md-4">';
           
        $output.='' . $this->lapp->dep_treeview($addwhere = '', $unit) . '	       
        
                </div>


    <div class="col-md-3 col-3">'.textarea_('txtcatatan',$catatan,'200','col-12','[Catatan]').'</div>

     </div>';
    if (!$this->request->getGet('mod') == 'edit' && !$this->request->getGet('id')) {
        $output.='<div class="border-top col-12 mt-1">&nbsp;</div>
        <div class="row match-height ">
        <div class="col-lg-3 col-md-3">';
             $qkelas = $this->mapp->qkelas(0);
             $output.='<select class="form-control form-control-sm required" name="selkelas" id="selkelas">
             <option value="">[ Pilih Kelas ]</option>';
             foreach ($qkelas->getResult() as $row) {
                $sel = (@$id_kelas==$row->ID)?'selected':'';    
                $output.='<option value="'.$row->ID.'" '.$sel.'>'.$row->KELAS.'</option>';  
             }   
             $output.='</select>';  
            
     
        $output.='</div>
        <div class="col-lg-3 col-md-3">
           '.text_number('txtnominal',@$total_tarif,'10','required','[Nominal]').'
        </div>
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

    </div>';
          
    }   
     
          
    $output.='<div class="border-bottom col-12 mb-1">&nbsp;</div>
    '.btn_submit().'

</form>
   
        <div id="hasilsimpan" class="mt-1"></div> 
           
    </div>
  </div>
</section>';
echo $output;
?>