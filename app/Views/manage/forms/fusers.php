<?php
$output = '';
if ($this->request->getGet('mod') === 'edit' && $this->request->getGet('id')) {

    $collapse = ''; $card_element =  card_element();
    $id = enc_dec(2, $this->request->getGet('id'));
    $q = $this->mapp->users_select($id);
        if (count($q->getResult()) > 0) {
            $row = $q->getResult('array');
            $id = $row[0]['ID'];
            $nama = $row[0]['FIRSTNAME'];
            $nik = $row[0]['NIK'];
            $nip = $row[0]['NIK_ASLI'];
            $password = base64_decode($row[0]['PWD']);
            $groupid = $row[0]['LEVELID'];
            $jenis_usr = $row[0]['JENIS_USER'];
      
    
$output.='<section id="adddata" class="content">
    <div class="card '.$collapse.' card-outline card-secondary">
    <div class="card-header">
      <h3 class="card-title font-weight-bold"><a data-card-widget="collapse" style="cursor:pointer;"><i class="fa fa-edit"></i> Edit</a></h3>
      '.$card_element.'
    </div>
    <div class="card-body">
    <form role="form" name="myform1" id="myform1" action="' . base_url('manage/users_save') . '" method="post">
   
    <div class="row match-height pt-1">
        <div class="col-lg-2 col-md-2">
            Nama : '.$nama.'<br>
            NIP : '.$nip.'
            ' .hidden_('txtnip',$nip) . '
            ' .hidden_('txtID',$id) . '
             	
        </div>
       
        <div class="col-lg-2 col-md-2">
                ' . text_('txtnik', $nik, '100', 'required','[User Name]') . '	
                   <label for="selceknik" class="checkbox-inline">
                <input type="checkbox" class="" name="selceknik" id="selceknik" value="1"> Use NIP as User Login 
                </label>
         </div>
        <div class="col-lg-2 col-md-2">
            '.password_('txtpassword',$password,'20','required','[Password]').'
        </div>
        <div class="col-lg-2 col-md-2">
            '.password_('txtrepassword',$password,'20','required','[Ulangi Password]').'
        </div>
        <div class="col-lg-2 col-md-2">';
        $qul = $this->mapp->qgroups(0);
        $output .= '<select name="selgroup" id="selgroup" class="select2 required form-control form-control-sm">';
        $output .= '<option value="">[Pilih User Group]</option>';
        foreach ($qul->getResult('array') as $rul) {
            $sel = ($rul['ID'] == $groupid) ? ' selected' : '';
            $output .= '<option value="' . $rul['ID'] . '"' . $sel . '>' . $rul['NAME'] . '</option>';
        }
        $output .= '</select></div> <div class="col-lg-2 col-md-2">';
        $array_item = jenis_user();
        $output.= select_keyval('seljenis_user',$jenis_usr,$array_item,'required','Jenis User');
        
        $output .= '</div>';
        $output.='
        </div> 
   
  
   
            ' . btn_submit() . '
    </form>
        <div id="hasilsimpan" class="mt-1"></div> 
           
    </div>
  </div>
</section>
';
echo $output;
 }
}
?>