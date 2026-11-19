<?php
$output = '';
if ($this->request->getGet('mod') === 'edit' && $this->request->getGet('id')) {
    $judul = '<i class="fa fa-edit"></i> Edit';
    $collapse = ''; $card_element =  card_element();
    $id = enc_dec(2, $this->request->getGet('id'));
    $q = $this->mapp->qbridging($id);
    if (count($q->getResult()) > 0) {
        $row = $q->getResult('array');
        $name = $row[0]['NAMA'];
        $instansi = $row[0]['INSTANSI'];
        $url = $row[0]['URL_REST'];
        $user = $row[0]['USERNAME'];
        $pwd = $row[0]['PASSWD'];
        $token = $row[0]['TOKEN_KEY'];
    }
} else {
    $judul = '<i class="fa fa-plus"></i> Add';  $card_element =  card_element_1();
    $id = $name = $instansi = $url = $user = $pwd = $token = '';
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
            ' . text_('txtname', $name, '100', 'required','[Nama]') . '	
            ' . hidden_('txtID', $id) . '
          </div>
        <div class="col-lg-4 col-md-4">
            ' . text_('txtinstansi', $instansi, '100', 'required','[Instansi]') . '	
        </div>
        <div class="col-lg-4 col-md-4">
            ' . text_('txturl', $url, '100', 'required','[URL Rest]') . '	
        </div>


    </div>
    <div class="row match-height pt-1">
    <div class="col-lg-3 col-md-3">
        ' . text_('txtuser', $user, '100', 'required','[Username]') . '	
        
      </div>
    <div class="col-lg-3 col-md-3">
        ' . text_('txtpwd', $pwd, '100', 'required','[Password]') . '	
        
      </div>
    <div class="col-lg-3 col-md-3">
        ' . text_('txttoken', $token, '100', 'required','[Token Key]') . '	
     </div>
    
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