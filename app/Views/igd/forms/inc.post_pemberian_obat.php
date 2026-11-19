<?php
$fpost = $this->request->getPost();
			$id 	= $fpost['txtID'];
			$_arr_nama_obat = explode('#',trim(@$fpost['txtnama_obat']));
			$nama_obat = $_arr_nama_obat[0];
			$idxdaftar = $fpost['txtidxdaftar'];
			$idxpasien = $fpost['txtidxpasien'];
			$data_ins = ['IDXPASIEN'=>$idxpasien,
			'IDXDAFTAR'=>$idxdaftar,
			'NAMA_OBAT'=>$nama_obat,
			'DOSIS_RUTE'=>trim(@$fpost['txtdosis']),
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
				$builder = $this->db->table('t_pemberian_obat');
				$builder->insert($data_ins);
				
			} else {
				
			/* print_r($data_ins);
			exit();*/
			$data_ins += ['MOD_DATE'=>datenow(),
			'MOD_BY'=>session()->get('idp')];
			$builder = $this->db->table('t_pemberian_obat');
			$builder->where('ID', $id);
			$builder->update($data_ins);
				
			}
				
$this->db->transCommit();
} catch(\Exception $e){
$this->db->transRollback();
return $e->getMessage();
}
?>            