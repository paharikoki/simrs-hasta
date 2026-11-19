<?php
$output = '';
if ($this->request->getGet('mod') === 'edit' && $this->request->getGet('id')) {
    $judul = '<i class="fa fa-edit"></i> Edit';
    $collapse = ''; $card_element =  card_element();
    $id = enc_dec(2, $this->request->getGet('id'));
    $q = $this->mapp->qdep($id);
    if (count($q->getResult()) > 0) {
        $row = $q->getResult('array');
        $id = $row[0]['ID'];
		$name = $row[0]['NAME'];
        $parentid = $row[0]['PARENTID'];
        $kode = $row[0]['KODE'];
        $seq = $row[0]['SEQ'];
        $collapse = 'show';
        if ($parentid == 0) {
            $name_parent = 'Root';
        } else {
            $qp = $this->mapp->qgetdep($parentid);
            $rp = $qp->getResult('array');
            $name_parent = $rp[0]['NAME'];
        }
    }
} else {
    $judul = '<i class="fa fa-plus"></i> Add';  $card_element =  card_element_1();
    $id = $name = $parentid = $kode =  $name_parent = $seq = '';
    $collapse = 'collapsed-card';
}
if(session()->getFlashdata('msg')):
    echo '<div class="alert alert-success">'.session()->getFlashdata('msg').'</div>';
endif;
$output.='<section id="adddata" class="content">
    <div class="card '.$collapse.' card-outline card-secondary">
    <div class="card-header">
      <h3 class="card-title font-weight-bold"><a data-card-widget="collapse" style="cursor:pointer;">'.$judul.'</a></h3>
      '.$card_element.'
    </div>
    <div class="card-body">
    <form role="form" name="myform" id="myform" action="' . base_url('hrdkepegawaian/dep_save') . '" method="post">
        <div class="row match-height">
        <div class="col-4">
            ' . text_('txtname', $name, '50', 'required','[Nama Departemen]') . '	
            ' . hidden_('txtID', $id) . '' . hidden_('txtParentID', $parentid) . '
        </div>	
        <div class="col-2">
        '.text_('txtkode', $kode, '100', 'required','[Kode]').'		  
        </div>
        <div class="col-2">
            '.text_('txtseq', $seq, '10', 'required','[Urutan, ex: A, B, AA]').'	
        </div>	
        
        <div class="col-4">
        '.text_simple_size_readonly('txtparent',$name_parent,'255','form-control form-control-sm required','','[Pilih Parent Menu Dibawah Ini]').' 
        </div>
        </div>';
		$output .= '<table class="table tree mt-1">
				   <tr>
						<td><i class="fa fa-desktop"></i> <a href="#" id="menuselect" kode="0" name="Root">Root</a></td><td></td>
					</tr>';
		$qmenu = $this->mapp->qdep(0);
		$i = 1;
		$addtree = '';
		foreach ($qmenu->getResult('array') as $row) {

			if ($row['PARENTID'] != 0) {
				$addtree = ' treegrid-parent-' . $row['PARENTID'] . '';
			} else {
				$addtree = '';
			}

			$output .= '<tr class="treegrid-' . $row['ID'] . '' . $addtree . '">
						<td><a href="#" id="menuselect" kode="' . $row['ID'] . '" name="' . $row['NAME'] . '">' . $row['NAME'] . '</a></td>
						<td></td></tr>';
		}
		$output .= '</table> <div class="box-footer">
											'.btn_submit().'
										</div>
	</form>';
   
    

        $output.='<div id="hasilsimpan" class="mt-1"></div> 
           
    </div>
  </div>
</section>';
echo $output;
?>