<?php
$fpost = $this->request->getPost();
$id = trim($fpost['txtID']);
    $tgl_meninggal = (trim(@$fpost['txttgl_meninggal'])=='')? null:date_saveto_db($fpost['txttgl_meninggal']);
    $meninggal_wanita = hand_radio_with_text(@$fpost['selmeninggal_wanita'],trim(@$fpost['txtmeninggal_wanita']),'4');
    $tempat_meninggal = hand_radio_with_text(@$fpost['seltempat_meninggal'],trim(@$fpost['txttempat_meninggal']),'5');
	$dasar_diagnosa = hand_checkbox(@$fpost['seldasar_diagnosa']);
    $kelompok_kematian =hand_radio_with_text(@$fpost['selpenyebab_kematian'],trim(@$fpost['txtpenyebab_kematian']),'8');
    $penyebab_kematian = @$fpost['txtpenyebab_kematian_1'].'#'.@$fpost['txtpenyebab_kematian_2'].'#'.@$fpost['txtpenyebab_kematian_3'].'#'.@$fpost['txtpenyebab_kematian_4'];
	$selang_waktu = @$fpost['txtselang_waktu_1'].'#'.@$fpost['txtselang_waktu_2'].'#'.@$fpost['txtselang_waktu_3'].'#'.@$fpost['txtselang_waktu_4'];
	$icd_code = @$fpost['txticd_code_1'].'#'.@$fpost['txticd_code_2'].'#'.@$fpost['txticd_code_3'].'#'.@$fpost['txticd_code_4'];
   
    $data_ins = array('IDXDAFTAR'=>trim($fpost['txtidxdaftar']),
      'IDXPASIEN'=>trim(@$fpost['txtidxpasien']),
	  'IDRUANG'=>trim(@$fpost['txtidkamar']),
      'NOTT'=>trim(@$fpost['txtnott']),	
      'JENIS_LAYANAN'=>trim(@$fpost['txtjenis_layanan']),	
      'STATUS_KEPENDUDUKAN'=>trim(@$fpost['selstatus_kependudukan']),	
      'TGL_MENINGGAL'=>@$tgl_meninggal,	
      'UMUR_MENINGGAL'=>trim(@$fpost['txtumur_meninggal']),	
      'LAHIR_MATI'=>trim(@$fpost['sellahir_mati']),	
      'MENINGGAL_WANITA'=>@$meninggal_wanita,		
      'LAMA_DIRAWAT'=>trim(@$fpost['sellama_dirawat']),		
      'DOA'=>trim(@$fpost['seldoa']),	
      'TEMPAT_MENINGGAL'=>@$tempat_meninggal,		
      'DASAR_DIAGNOSA'=>@$dasar_diagnosa,		
      'KELOMPOK_PENYEBAB_KEMATIAN'=>@$kelompok_kematian,		
      'PENYEBAB_KEMATIAN'=>@$penyebab_kematian,		
      'SELANG_WAKTU'=>@$selang_waktu,		
      'ICD_CODE'=>@$icd_code,		
      'PENYAKIT_LAIN'=>trim(@$fpost['txtpenyakit_lain']),
	  'SELANG_WAKTU_LAIN'=>trim(@$fpost['txtselang_waktu_lain']),
	  'ICD_CODE_LAIN'=>trim(@$fpost['txticd_code_lain']),		
      'PENYEBAB_UTAMA_BAYI'=>trim(@$fpost['txtpenyebab_utama_bayi']),		
      'WAKTU_UTAMA_BAYI'=>trim(@$fpost['txtwaktu_utama_bayi']),		
      'ICD_UTAMA_BAYI'=>trim(@$fpost['txticd_utama_bayi']),		
      'PENYEBAB_LAIN_BAYI'=>trim(@$fpost['txtpenyebab_lain_bayi']),		
      'WAKTU_LAIN_BAYI'=>trim(@$fpost['txtwaktu_lain_bayi']),		
      'ICD_LAIN_BAYI'=>trim(@$fpost['txticd_lain_bayi']),		
	  'PENYEBAB_UTAMA_IBU'=>trim(@$fpost['txtpenyebab_utama_ibu']),		
      'WAKTU_UTAMA_IBU'=>trim(@$fpost['txtwaktu_utama_ibu']),		
      'ICD_UTAMA_IBU'=>trim(@$fpost['txticd_utama_ibu']),		
      'PENYEBAB_LAIN_IBU'=>trim(@$fpost['txtpenyebab_lain_ibu']),		
      'WAKTU_LAIN_IBU'=>trim(@$fpost['txtwaktu_lain_ibu']),		
      'ICD_LAIN_IBU'=>trim(@$fpost['txticd_lain_ibu']),		
      'FUCOD'=>trim(@$fpost['txtfucod']),		
      'ICD_FUCOD'=>trim(@$fpost['txticd_fucod']),		
      'PIHAK_YANG_MENERIMA'=>trim(@$fpost['txtpihak_menerima']),		
      'HUBUNGAN_DENGAN_JENAZAH'=>trim(@$fpost['txthubungan_jenazah']),		
      'KDDOKTER'=>trim(@$fpost['seldokter_pemeriksa']),
	  'STATUSID'=>1
    );

	// print_r($data_ins);
    // exit();
        
    
  $this->db->transBegin();
try {
if (trim($id)=='') {
     $nomer = $this->mrajal->update_nomer_skd('MATI',date('Y'));
    $data_ins += array('CREATED_BY'=>session()->get('idp'),'CREATED_DATE'=>datenow(), 'NOMER'=> $nomer);
    $this->db->table('t_skd_kematian')->insert($data_ins);
} else {
/* print_r($data_ins);
exit();*/
    $data_ins += array('MOD_BY'=>session()->get('idp'),'MOD_DATE'=>datenow());
    $this->db->table('t_skd_kematian')->where('ID', $id)->update($data_ins);

}
        
 $this->db->transCommit();
} catch (\Exception $e) {
  $this->db->transRollback();
  throw $e;
}		
?>            
