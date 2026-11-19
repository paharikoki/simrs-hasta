<?php
$output = '';
if ($this->request->getGet('mod') === 'edit' && $this->request->getGet('id')) {
    $judul = '<i class="fa fa-edit"></i> Edit';
    $collapse = ''; $card_element =  card_element();
    $id = enc_dec(2, $this->request->getGet('id'));
    $q = $this->mapp->qpenjamin_all($id);
    if (count($q->getResult()) > 0) {
        $row = $q->getResult('array');
        $id = $row[0]['ID'];
				$name = $row[0]['NAMA'];
				$orders = $row[0]['ORDERS'];
				$jkn = $row[0]['JKN'];
				$asuransi = $row[0]['ASURANSI'];
				$statusid = $row[0]['STATUSID'];
    }
} else {
    $judul = '<i class="fa fa-plus"></i> Add';  $card_element =  card_element_1();
    $id = $name = $orders = $jkn = $asuransi = ''; $statusid = 1;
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
								<div class="col-lg-3 col-md-3">
								
								' . text_('txtname', $name, '100', 'required','[Nama Penjamin]') . '	
										  ' . hidden_('txtID', $id) . '
                        		
							 	 </div>
								  <div class="col-lg-2 col-md-2">
								
								' . text_('txtorders', $orders, '100', 'required','[Urutan]') . '	
								 </div>
								  <div class="col-lg-2 col-md-2">';
								  $array_item = ['Ya'=>'1','Tidak'=>'0'];
								  $output.=select_keyval('seljkn',$jkn,$array_item,'required','Apakah JKN?');
								  $output.='</div>
									<div class="col-lg-2 col-md-2">';
								
									$array_item = ['Ya'=>'1','Tidak'=>'0'];
									$output.=select_keyval('selasuransi',$asuransi,$array_item,'required','Apakah Asuransi?');
											  
									
									$output.='</div>	
								<div class="col-lg-2 col-md-2">';
								  $array_item = ['Aktif'=>'1','Tidak Aktif'=>'0'];
								  $output.=select_keyval('selstatus',$statusid,$array_item,'required','Aktid / Tidak Aktif?');
								  $output.='</div>
								
								</div>
								<div class="row match-height">
								  <div class="col-lg-3 col-md-3">
								  ' . btn_submit_small() . '
							 	 </div>
								</div	
							</form>
        <div id="hasilsimpan" class="mt-1"></div> 
           
    </div>
  </div>
</section>';
echo $output;
?>