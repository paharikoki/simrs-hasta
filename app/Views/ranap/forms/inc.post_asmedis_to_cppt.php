<?php      
        $fpost = $this->request->getPost();
      

        $subyektif = '<p>'.trim(@$fpost['txtkeluhan_utama']).'</p>';
        $rr = (trim(@$fpost['txtrr'])!='') ? 'Rr : '.$fpost['txtrr'].' x/menit <br>' : '';
        $suhu = (trim(@$fpost['txtsuhu'])!='') ? 'Suhu : '.trim($fpost['txtsuhu']).' <sup>o</sup>C <br>' : '';
        $nadi = (trim(@$fpost['txtnadi'])!='') ? 'Nadi : '.trim($fpost['txtnadi']).' mmHg <br>' : '';
        $spo2 = (trim(@$fpost['txtspo2'])!='') ? 'SpO2 : '.trim($fpost['txtspo2']).'% tanpa O2 <br>' : '';
        $td = (trim(@$fpost['txttekanan_darah'])!='') ? 'TD : '.trim($fpost['txttekanan_darah']).'/'.trim($fpost['txttekanan_darah_diastole']). ' mmHg <br>' : '';
        $pemeriksaan_fisik = (trim(@$fpost['txtstatus_lokalis'])!='') ? 'Pemeriksaan Fisik : '.trim($fpost['txtstatus_lokalis']).' <br>' : '';
        $obyektif =  $rr.$suhu.$nadi.$td.$spo2.$pemeriksaan_fisik;
        $diagosa_medis1 = (trim(@$fpost['txticd10x_1'])!='') ? trim($fpost['txticd10x_1']) : '';
        $diagosa_medis2 = (trim(@$fpost['txticd10x_2'])!='') ? trim($fpost['txticd10x_2']) : '';
        $asesmen = $diagnosa_medis1.', '.$diagnosa_medis2;
        $planning = trim(@$fpost['txtplancare']);

		$data_ins = array(
			'IDXPASIEN'=>@$fpost['txtidxpasien'],
			'IDXDAFTAR'=>@$fpost['txtidxdaftar'],
			'IDRUANG'=>@$fpost['txtidkamar'],
			'NOTT'=>@$fpost['txtnott'],
			'EVALUASI_S	'=>$subyektif,
			'EVALUASI_O	'=>$obyektif,
			'EVALUASI_A	'=>$asesmen,
			'EVALUASI_P	'=>$planning,
			'PROFESI'=>4,	
			'STATUSID'=>1,
            'OPERAN'=>'Tidak',
			'CREATED_DATE'=>date_saveto_db($fpost['start_daftar'])
        );
		   
$this->db->transBegin();
try {
	$data_ins += ['CREATED_BY'=>session()->get('idp')]; 
	$this->db->table('t_cppt_ranap')->insert($data_ins);
		
$this->db->transCommit();
} catch(\Exception $e){
$this->db->transRollback();
return $e->getMessage();
}
?>        