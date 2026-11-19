<?php
    $fpost = $this->request->getPost();
    $id 	= trim(@$fpost['txtID']);
    //echo $this->request->getPost('txtdiagpilih');
    $diagnosa_kep = trim(@$fpost['txtdiagpilih']);
    // print_r(@$fpost['seldiag']);
    // exit();

   $data_ins = array(
  'IDXPASIEN'=>trim(@$fpost['txtidxpasien']),
  'IDXDAFTAR'=>trim(@$fpost['txtidxdaftar']),
  'JENIS_LAYANAN'=>trim(@$fpost['txtjenis_layanan']),
  'JAM_MULAI'=>date_saveto_db($fpost['txttgl_asesmen']),
  'IDKAMAR'=>trim(@$fpost['txtidkamar']),
  'BUNUHDIRI1_1'=>trim(@$fpost['selbunuhdiri1_1']),
  'BUNUHDIRI1_2'=>trim(@$fpost['selbunuhdiri1_2']),
  'BUNUHDIRI1_3'=>trim(@$fpost['selbunuhdiri1_3']),
  'BUNUHDIRI1_4'=>trim(@$fpost['selbunuhdiri1_4']),
  'BUNUHDIRI1_5'=>trim(@$fpost['selbunuhdiri1_5']),
  'BUNUHDIRI1_6'=>trim(@$fpost['selbunuhdiri1_6']),
  'BUNUHDIRI1_7'=>trim(@$fpost['selbunuhdiri1_7']),
  'BUNUHDIRI2_1'=>trim(@$fpost['selbunuhdiri2_1']),
  'BUNUHDIRI2_2'=>trim(@$fpost['selbunuhdiri2_2']),
  'BUNUHDIRI2_3'=>trim(@$fpost['selbunuhdiri2_3']),
  'BUNUHDIRI2_4'=>trim(@$fpost['selbunuhdiri2_4']),
  'BUNUHDIRI2_5'=>trim(@$fpost['selbunuhdiri2_5']),
  'BUNUHDIRI2_6'=>trim(@$fpost['selbunuhdiri2_6']),
  'BUNUHDIRI2_7'=>trim(@$fpost['selbunuhdiri2_7']),
  'BUNUHDIRI1_SKOR'=>trim(@$fpost['txttotal_bunuhdiri1']),
  'BUNUHDIRI2_SKOR'=>trim(@$fpost['txttotal_bunuhdiri2']),
  'BUNUHDIRI_TOTAL_SKOR'=>trim(@$fpost['txttotal_all_bunuhdiri']),
  'KEKERASAN1_1'=>trim(@$fpost['selkekerasan1_1']),
  'KEKERASAN1_2'=>trim(@$fpost['selkekerasan1_2']),
  'KEKERASAN1_3'=>trim(@$fpost['selkekerasan1_3']),
  'KEKERASAN1_4'=>trim(@$fpost['selkekerasan1_4']),
  'KEKERASAN1_5'=>trim(@$fpost['selkekerasan1_5']),
  'KEKERASAN1_6'=>trim(@$fpost['selkekerasan1_6']),
  'KEKERASAN1_7'=>trim(@$fpost['selkekerasan1_7']),
  'KEKERASAN1_8'=>trim(@$fpost['selkekerasan1_8']),
  'KEKERASAN1_9'=>trim(@$fpost['selkekerasan1_9']),
  'KEKERASAN2_1'=>trim(@$fpost['selkekerasan2_1']),
  'KEKERASAN2_2'=>trim(@$fpost['selkekerasan2_2']),
  'KEKERASAN2_3'=>trim(@$fpost['selkekerasan2_3']),
  'KEKERASAN2_4'=>trim(@$fpost['selkekerasan2_4']),
  'KEKERASAN2_5'=>trim(@$fpost['selkekerasan2_5']),
  'KEKERASAN2_6'=>trim(@$fpost['selkekerasan2_6']),
  'KEKERASAN2_7'=>trim(@$fpost['selkekerasan2_7']),
  'KEKERASAN2_8'=>trim(@$fpost['selkekerasan2_8']),
  'KEKERASAN2_9'=>trim(@$fpost['selkekerasan2_9']),
  'KEKERASAN1_SKOR'=>trim(@$fpost['txttotal_kekerasan1']),
  'KEKERASAN2_SKOR'=>trim(@$fpost['txttotal_kekerasan2']),
  'KEKERASAN_TOTAL_SKOR'=>trim(@$fpost['txttotal_all_kekerasan']),
  'LARI1_1'=>trim(@$fpost['sellari1_1']),
  'LARI1_2'=>trim(@$fpost['sellari1_2']),
  'LARI1_3'=>trim(@$fpost['sellari1_3']),
  'LARI1_4'=>trim(@$fpost['sellari1_4']),
  'LARI1_5'=>trim(@$fpost['sellari1_5']),
  'LARI1_6'=>trim(@$fpost['sellari1_6']),
  'LARI1_7'=>trim(@$fpost['sellari1_7']),
  'LARI1_8'=>trim(@$fpost['sellari1_8']),
  'LARI1_9'=>trim(@$fpost['sellari1_9']),
  'LARI2_1'=>trim(@$fpost['sellari2_1']),
  'LARI2_2'=>trim(@$fpost['sellari2_2']),
  'LARI2_3'=>trim(@$fpost['sellari2_3']),
  'LARI2_4'=>trim(@$fpost['sellari2_4']),
  'LARI2_5'=>trim(@$fpost['sellari2_5']),
  'LARI2_6'=>trim(@$fpost['sellari2_6']),
  'LARI2_7'=>trim(@$fpost['sellari2_7']),
  'LARI2_8'=>trim(@$fpost['sellari2_8']),
  'LARI2_9'=>trim(@$fpost['sellari2_9']),
  'LARI1_SKOR'=>trim(@$fpost['txttotal_lari1']),
  'LARI2_SKOR'=>trim(@$fpost['txttotal_lari2']),
  'LARI_TOTAL_SKOR'=>trim(@$fpost['txttotal_all_lari']),
  'DIAGNOSA_KEPERAWATAN'=>@$diagnosa_kep,
  'IDPERAWAT'=>trim(@$fpost['selperawat'])
  ); 
        
    
    $this->db->transBegin();
try {
    if (trim($id)=='') {
    $this->db->set('JAM_SELESAI', datenow());    
    $this->db->set('CREATED_BY',session()->get('idp'));
    $this->db->set('CREATED_DATE', datenow());
    $this->db->set('STATUSID', 1);
    //print_r($data_ins);
    //exit();
    $this->db->insert('t_gangguan_emosi', $data_ins);
    
    } else {
    
    /* print_r($data_ins);
    exit();*/
    $this->db->set('MOD_DATE', datenow());
    $this->db->set('MOD_BY',session()->get('idp'));	
    $this->db->where('ID', $id);
    $this->db->update('t_gangguan_emosi', $data_ins);
        
    }
        
    if ($this->db->trans_status() === FALSE)
    {
        $this->db->trans_rollback();
    }
    else
    {
        $this->db->trans_commit();
    }
?>            