<?php
$output='';
if ($this->request->getGet('mod') == 'edit' && is_numeric($this->request->getGet('id')) === TRUE) {
    $judul = '<i class="fa  fa-pencil"></i> Edit Data'; $card_element =  card_element();

    $q = $this->mapp->qGetMenu($this->request->getGet('id'));
    if (count($q->getResult()) > 0) {
        $row = $q->getResult('array');

        $id = $row[0]['MENUID'];
        $name = $row[0]['NAME'];
        $parentid = $row[0]['PARENTID'];
        $linkpage = $row[0]['LINKPAGE'];
        $target = $row[0]['TARGET'];
        $seq = $row[0]['SEQ'];
		$kode_rm = $row[0]['KODE_RM'];
        $icon = $row[0]['ICON'];
        $mainmenu = $row[0]['ISMAINMENU'];
        $collapse = 'show';
        if ($parentid == 0) {
            $name_parent = 'Root';
        } else {
            $qp = $this->mapp->qGetMenu($parentid);
            $rp = $qp->getResult('array');
            $name_parent = $rp[0]['NAME'];
        }
    }
} else {
    $judul = '<i class="fa  fa-plus"></i> Add Data'; $card_element =  card_element_1();
    $icon = 'fa-folder';
    $id = $name = $parentid = $linkpage = $target = $name_parent = $seq =  $kode_rm = $mainmenu = '';
    $collapse = 'collapsed-card';
}
$output.='<section id="adddata" class="content">
    <div class="card '.$collapse.' card-outline card-secondary">
    <div class="card-header">
      <h3 class="card-title font-weight-bold"><a data-card-widget="collapse" style="cursor:pointer;">'.$judul.'</a></h3>
      '.$card_element.'
    </div>
    <div class="card-body">
    <form role="form" name="myform" id="myform" action="' . base_url('manage/frontendmenu_save') . '" method="post">
    <div class="row match-height">
    <div class="col-4">
        ' . text_('txtname', $name, '50', 'required','[Nama Menu]') . '	
        ' . hidden_('txtID', $id) . '' . hidden_('txtParentID', $parentid) . '
    </div>	
   
    <div class="col-5">
    '.text_('txtlink', $linkpage, '100', '','[Link Page]').'		  
    </div>';
    $array_item = ['Is Main Menu?'=>'1'];
$output .= '<div class="col-3">'.checkbox_1('selmainmenu',$mainmenu,$array_item,'').'</div>
    </div>
    <div class="row match-height pt-1 pb-1">
    <div class="col-4">
    '.text_('txticon', $icon, '50', 'icp','[Pilih Icon]').'

    </div><div class="col-3">';
$_arrtarget = array('_blank', '_self', '_parent', '_top');
$output .= '<select name="txttarget" id="txttarget" class="form-control form-control-sm">';
$output .= '<option value="">[ Pilih Target ]</option>';
foreach ($_arrtarget as $val) {
$sel = ($val == $target) ? ' selected' : '';
$output .= '<option value="' . $val . '"' . $sel . '>' . $val . '</option>';
}
$output .= '</select>';
$output .= '</div>';

$output .= '<div class="col-5">'; 
$qkode = $this->mapp->qkodefom_rm(0);
$output .= '<select name="txtkode_rm" id="txtkode_rm" class="select2 form-control form-control-sm">';
$output .= '<option value="">[ Pilih Kode RM ]</option>';
foreach ($qkode->getResult('array') as $row) {
$sel = ($row['KODE'] == $kode_rm) ? ' selected' : '';
$output .= '<option value="' . $row['KODE'] . '"' . $sel . '>' . $row['KODE'] . ' - ' . $row['NAMA'] . '</option>';
}
$output .= '</select>';

$output.='</div>';
$output .= '</div>';
$output .='<div class="box-footer">
    '.btn_submit().'
</div>
</form>
        <div id="hasilsimpan" class="mt-1"></div> 
           
    </div>
  </div>
</section>';
echo $output;
?>