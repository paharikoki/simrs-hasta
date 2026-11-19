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

			$this->db->trans_begin();
			if (trim($id)=='') {
			
			$this->db->set('TANGGAL',date_saveto_db($fpost['txttgl_tindakan']));
			$this->db->set('CREATED_DATE', datenow());
			$this->db->set('CREATED_BY', session()->get('idp'));
			/*print_r($data_ins);
			//exit();*/
			$this->db->insert('t_pemberian_obat', $data_ins);
			
				
			} else {
				
			/* print_r($data_ins);
			exit();*/
			$this->db->set('MOD_DATE', datenow());
			$this->db->set('MOD_BY',session()->get('idp'));
			$this->db->where('ID', $id);
			$this->db->update('t_pemberian_obat', $data_ins);
				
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