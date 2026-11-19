<?php
$output = '';
if ($this->request->getGet('mod') == 'edit' && $this->request->getGet('id')) {
    $judul = '<i class="fa fa-edit"></i> Edit'; $card_element =  card_element();
    $collapse = '';
    $id = enc_dec(2, $this->request->getGet('id'));
    $q = $this->mapp->qketenagaan($id);
    //echo count($q->getResult());
    if (count($q->getResult()) > 0) {
        $row = $q->getResult('array');
        $id = $row[0]['ID'];
        $name = $row[0]['KETERANGAN'];
        $jenis = $row[0]['JENIS'];
    }
} else {
    $judul = '<i class="fa fa-plus"></i> Add'; $card_element =  card_element_1();
    $id = $name = $jenis = '';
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
        ' . text_('txtname', $name, '50', 'required','[Nama Ketenagaan]') . '	
        ' . hidden_('txtID', $id) . '
            </div>
            <div class="col-lg-4 col-md-4">';
            $array_item = ['TENAGA NON KESEHATAN','TENAGA KESEHATAN'];
           
        $output.=' '.select_('seljenis',$jenis,$array_item,'required','Jenis').'
     </div>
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