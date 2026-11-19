<?php
$fpost = $this->request->getPost();
$id= trim(@$fpost['txtidt']);
if (is_array(@$fpost['selshift'])):
  $selshift1 = array();
  foreach(@$fpost['selshift'] as $selshift) {
      $selshift1[] = $selshift;
  }
endif;

$waktu_makan ='';
if ($id=='') {
  $jml_selshift	= count(@$fpost['selshift']); 
  for($i=0; $i< $jml_selshift; $i++):
    if (@$selshift1[$i]=='I') {
      $waktu_makan ='09:00';
    } else if (@$selshift1[$i]=='II'){
      $waktu_makan ='14:00';
    } else if(@$selshift1[$i]=='III') {
      $waktu_makan ='19:00';
    }
    $data_ins[$i] = array(
    'IDXDAFTAR'=>trim(@$fpost['txtidxdaftar']),
    'IDXPASIEN'=>trim(@$fpost['txtidxpasien']),
    'TANGGAL'=>date_saveto_db(@$fpost['txttgl1']),
    'IDRUANG'=>trim(@$fpost['txtidruang']),
    'NOTT'=>trim(@$fpost['txtnott']),
    'WAKTU_MAKAN'=>$waktu_makan,
    'DIET'=>trim(@$fpost['txtdiet']),
    'BENTUK_MAKAN'=>trim(@$fpost['txtbentuk']),
    'SHIFT'=>@$selshift1[$i],
    'JENIS_RAWAT'=>trim(@$fpost['txtjenis_layanan']),
    'STATUSID'=>1,
    'CREATED_BY'=>session()->get('idp'),
    'CREATED_DATE'=>datenow()
    );   
    

  $this->db->table('t_diet_khusus')->insert($data_ins[$i]);

  endfor;

} else {

   if ($fpost['selshift']=='I') {
      $waktu_makan ='09:00';
    } else if ($fpost['selshift']=='II'){
      $waktu_makan ='14:00';
    } else if($fpost['selshift']=='III') {
      $waktu_makan ='19:00';
    }
	$data_upd = array(
  'TANGGAL'=>date_saveto_db(@$fpost['txttgl1']),
  'IDRUANG'=>trim(@$fpost['txtidruang']),
  'NOTT'=>trim(@$fpost['txtnott']),
  'WAKTU_MAKAN'=>$waktu_makan,
  'DIET'=>trim(@$fpost['txtdiet']),
  'BENTUK_MAKAN'=>trim(@$fpost['txtbentuk']),
  'SHIFT'=>trim(@$fpost['selshift']),
  'JENIS_RAWAT'=>trim(@$fpost['txtjenis_layanan']),
  'MOD_BY'=>session()->get('idp'),
  'MOD_DATE'=>datenow()
  );  	   

  $this->db->table('t_diet_khusus')->where('ID', $id)->update($data_upd);
}
?>