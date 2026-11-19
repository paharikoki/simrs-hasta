<?php
$fpost = $this->request->getPost();
			$id 	= $fpost['txtID'];
			$idxdaftar = $fpost['txtidxdaftar'];
			$idxpasien = $fpost['txtidxpasien'];
			$data_ins = ['IDXPASIEN'=>$idxpasien,
			'IDXDAFTAR'=>$idxdaftar,
			'TENSI'=>trim(@$fpost['txttensi']),
			'NADI'=>trim(@$fpost['txtnadi']),
			'RR'=>trim(@$fpost['txtrr']),
			'SUHU'=>trim(@$fpost['txtsuhu']),
			'SPO2'=>trim(@$fpost['txtspo2']),
			'CAIRAN'=>trim(@$fpost['txtcairan']),
			'DARAH'=>trim(@$fpost['txtdarah']),
			'NGT'=>trim(@$fpost['txtngt']),
			'URINE'=>trim(@$fpost['txturine']),
			'MUNTAH'=>trim(@$fpost['txtmuntah']),
			'FESES'=>trim(@$fpost['txtfeses']),
			'IWL'=>trim(@$fpost['txtiwl']),	
			'KEADAAN_UMUM'=>trim(@$fpost['txtkeadaan']),
			'DEXTRA_SINISTRA'=>trim(@$fpost['txtds']),
      'TINDAKAN'=>trim(@$fpost['txttindakan']),
      'KETERANGAN'=>trim(@$fpost['txtketerangan']),
      'PLANNING'=>trim(@$fpost['txtplanning']),
			'PETUGAS_MEDIS'=>@$fpost['selkaryawan']
			];

$this->db->transBegin();
try{
			if (trim($id)=='') {
			
			$data_ins += ['TANGGAL'=>date_saveto_db($fpost['txttgl_tindakan']),
			'CREATED_DATE'=>datenow(),
			'CREATED_BY'=>session()->get('idp')];
			/*print_r($data_ins);
			//exit();*/
            $builder = $this->db->table('t_lembar_observasi');
			$builder->insert($data_ins);
			
				
			} else {
				
			/* print_r($data_ins);
			exit();*/
            $data_ins +=['MOD_DATE'=>datenow(),'MOD_BY'=>session()->get('idp')];
            $builder = $this->db->table('t_lembar_observasi');
            $builder->where('ID', $id);
            $builder->update($data_ins);
            
				
			}
				
$this->db->transCommit();
} catch(\Exception $e){
$this->db->transRollback();
return $e->getMessage();
}
?>            