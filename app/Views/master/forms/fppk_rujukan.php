<?php
$output = '';
if ($this->request->getGet('mod') === 'edit' && $this->request->getGet('id')) {
    $judul = '<i class="fa fa-edit"></i> Edit';
    $collapse = ''; $card_element =  card_element();
    $id = enc_dec(2, $this->request->getGet('id'));
    $q = $this->mapp->qppk_rujukan($id);
    if (count($q->getResult()) > 0) {
        $row = $q->getResult('array');
        $id = $row[0]['ID'];
        $kd_instansi = $row[0]['kd_instansi'];
        $nama_instansi = $row[0]['nama_instansi'];
				$alamat = $row[0]['alamat'];
        $kota = $row[0]['kota'];
        $propinsi = $row[0]['propinsi'];
        $no_telp = $row[0]['no_telp'];
        $no_fax = $row[0]['no_fax'];
        $kd_tipe_ins = $row[0]['kd_tipe_ins'];
        $kd_jns_ins = $row[0]['kd_jns_ins'];
        $asal_data = $row[0]['asal_data'];
    }
} else {
    $judul = '<i class="fa fa-plus"></i> Add';  $card_element =  card_element_1();
    $id = $kd_tipe_ins = $kd_jns_ins = ''; $asal_data=1; $propinsi = 'JAWA TIMUR';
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
      <div class="col-lg-2 col-md-2">
        ' . text_('txtkode',@$kd_instansi, '100', 'required','[Kode Instansi]') . '	
        ' . hidden_('txtID', @$id) . '
                    
      </div>
      <div class="col-lg-3 col-md-3">
        ' . text_('txtnama', @$nama_instansi, '100', 'required','[Nama Instansi]') . '	
      </div>
      <div class="col-lg-3 col-md-3">
        ' . text_('txtalamat', @$alamat, '100', 'required','[Alamat]') . '	
      </div>
      <div class="col-lg-2 col-md-2">
        ' . text_('txtkota', @$kota, '100', 'required','[Kota]') . '  
      </div>
       <div class="col-lg-2 col-md-2">
        ' . text_('txtpropinsi', @$propinsi, '100', 'required','[Propinsi]') . '  
      </div>
    </div>
    <div class="row match-height mt-2">
      <div class="col-lg-2 col-md-2">
        ' . text_('txttelp', @$no_telp, '30', 'required','[No Telp]') . '	
      </div>
      <div class="col-lg-2 col-md-2">
        ' . text_('txtfax', @$no_fax, '60', '','[No Fax]') . '	
      </div>
      <div class="col-lg-3 col-md-3">';
        $qjenis = $this->mapp->jenis_faskes();
        $array_item = [];
        foreach ($qjenis->getResult() as $arjenis) {
            $array_item[$arjenis->nama_jns_ins] = $arjenis->kd_jns_ins;
        }
        $output.=select_keyval('seljenis',@$kd_jns_ins,@$array_item,'select2 required','Jenis Instansi') . '  
      </div>
      <div class="col-lg-3 col-md-3">';
        $qtipe = $this->mapp->tipe_faskes();
        $array_item = [];
        foreach ($qtipe->getResult() as $artipe) {
            $array_item[$artipe->nama_tipe_ins] = $artipe->kd_tipe_ins;
        }
        $output.=select_keyval('seltipe',@$kd_tipe_ins,@$array_item,'select2 required','Tipe Instansi') . '  
      </div>
  
      <div class="col-lg-2 col-md-2 text-center">';
         $array_item = ['Entry'=>'1','BPJS'=>'2'];
        $output.=radio_keyval('selasal_data',@$asal_data,$array_item,'required') . '  
      </div>
    </div>
    <div class="row match-height mt-2">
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