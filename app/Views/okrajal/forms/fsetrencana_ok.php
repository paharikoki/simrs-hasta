<table width="100%" class="table table-bordered table-striped table-hover">
  <tbody>
    <tr>
      <td width="15%">Nama Operasi</td>
      <td width="35%"><?=text_('txtnama_operasi',$nama_operasi,'255','required','[Nama Operasi]')?></td>
      <td width="15%">Dokter Pengirim</td>
      <td><?php
        if ($drpengirim!='') {
          echo $this->simrs->get_nama_karyawan($drpengirim);
        } else {
          echo '';
        }  
        echo hidden_('txtdrpengirim',$drpengirim);
      ?></td>
    </tr>
    <tr>
      <td width="15%">Tgl Mulai Operasi</td>
      <td cwidth="35%"><?=text_datetime('txttgl_rencana',date('d-m-Y H:i:s',strtotime($tgl)),'20','required col-6','[Tgl Rencana Operasi]')?></td>
      <td width="15%">Ruang Operasi</td>
      <td><?php
      $qruang = $this->mok->qkamar_ok();
      echo '<select name="selidkamar_ok" id="selidkamar_ok" class="form-control form-control-sm select2 required">';
      echo '<option value="">[Pilih NoTT]</option>';
      foreach ($qruang->getResult() as $row) {
        $sel = ($row->NOTT==$nott_ok)?' selected':'';
        echo '<option value="'.$row->NOTT.'"'.$sel.'>'.$row->NOTT.'</option>';

      }  
      echo '</select>';
      ?></td>
    
    </tr>
  </tbody>
  </table>
  <table width="100%" class="table table-bordered table-striped table-hover">
  <tr>
      <td width="15%">Jenis Operasi</td>
      <td width="35%"><?php
      $array_item =['Cito'=>'c','Elektif'=>'e'];
			echo radio_keyval('seljenis',$jenis,$array_item,'required');
      ?></td>
       <td width="15%">Diagnosa Pra Bedah</td>
      <td width="35%"> <?=text_('txtdiag',$diagnosa,'255','required','[Diagnosa]')?></td>
    </tr>
    <tr>
      <td width="15%">Operator I</td>
      <td><?=$this->simrs->get_alldokter_1($operator,'1','seloperator')?></td>
      <td width="15%">Anestesi</td>
      <td><?=$this->simrs->get_alldokter_spesifik($anestesi,'0', 'selanestesi'," AND GELAR_BELAKANG LIKE '%Sp.An%'")?></td>
    </tr>
   
    <tr>
      <td width="15%">Asisten I</td>
      <td><?=$this->simrs->get_allperawat_1($asisten_1,'','selasisten_1')?></td>
      <td width="15%">Asisten II</td>
      <td><?=$this->simrs->get_allperawat_1($asisten_2,'','selasisten_2')?></td>
    </tr>
  
    <tr>
      <td width="15%">Instrumen</td>
      <td><?=$this->simrs->get_allperawat_1($instrumen,'','selinstrumen')?></td>
      <td width="15%">Operator II</td>
      <td><?=$this->simrs->get_alldokter_1($operator1,'','seloperator1')?></td>
    </tr>
    <tr>
      <td width="15%">Apakah Ada Join Operator?</td>
      <td><?=radio_ya_tidak_1('seljoin_op',$JOIN_OPERATOR,1)?></td>
      <td width="15%"></td>
      <td></td>
    </tr>
</table>