<?php
$fpost = $this->request->getPost();
			$id 	= $fpost['txtID'];
			$idxdaftar = $fpost['txtidxdaftar'];
			$idxpasien = $fpost['txtidxpasien'];
			
			$data_ins = array( 'IDXDAFTAR'=>$fpost['txtidxdaftar'],'IDXPASIEN'=>$fpost['txtidxpasien'],'IDRUANG'=>$fpost['txtidkamar'],
				'KASUS_BL'=>$fpost['seljenis_kasus'],
				'NIP_PERAWAT'=>session()->get('idp'),
				'DIAGNOSA'=>@$fpost['txtdiagnosa'],
				'DOKTER_PENGIRIM'=>@$fpost['seldokter'],
				'KELUHAN_UTAMA'=>trim(addslashes($fpost['txtkeluhan_utama'])),
				'RIWAYAT_PENYAKIT'=>trim(addslashes(@$fpost['txtriwayat_penyakit'])),
				'TEKANAN_DARAH'=>trim($fpost['txttekanan_darah']),
				'NADI'=>trim($fpost['txtnadi']),
				'SUHU'=>trim($fpost['txtsuhu']),
				'TEKANAN_DARAH_DIASTOLE'=>trim($fpost['txttekanan_darah_diastole']),
				'NADI_NOTE'=>trim($fpost['selnadi_note']),
				'OTOT_1' => trim(@$fpost['selotot1']),
				'OTOT_2' => trim(@$fpost['selotot2']),
				'OTOT_3' => trim(@$fpost['selotot3']),
				'OTOT_4' => trim(@$fpost['selotot4']),
				'OTOT_5' => trim(@$fpost['selotot5']),
				'FUNGSIONAL_1' => trim(@$fpost['selfung1']),
				'FUNGSIONAL_2' => trim(@$fpost['selfung2']),
				'FUNGSIONAL_3' => trim(@$fpost['selfung3']),
				'MOBILITAS_1' => trim(@$fpost['selmob1']),
				'MOBILITAS_2' => trim(@$fpost['selmob2']),
				'MOBILITAS_3' => trim(@$fpost['selmob3']),
				'MOBILITAS_4' => trim(@$fpost['selmob4']),
				'PEMERIKSAAN_SPESIFIK' => trim($fpost['txtpemeriksaan']),
				'OPA_1' => trim($fpost['txtopa1']),
				'OPA_2' => trim($fpost['txtopa2']),
				'OPA_3' => trim($fpost['txtopa3']),
				'DIAGNOSA_TERAPI'=> trim($fpost['txtdiag_terapi']),
				'RENCANA_INTERVENSI'=> trim($fpost['txtrencana']),
				'INTERVENSI'=> trim($fpost['txtintervensi'])
			);	

			$this->db->transBegin();
try {
			if (trim($id)=='') {
			
			$this->db->set('JENIS_LAYANAN','4');
			$this->db->set('JAM_MULAI',date_saveto_db($fpost['start_daftar']));
			$this->db->set('CREATED_BY',session()->get('idp'));
			$this->db->set('TGL_ASESMEN',date_saveto_db($fpost['txttgl_periksa']));
			$this->db->set('CREATED_DATE', datenow());
			$this->db->set('JAM_SELESAI', datenow());
			//print_r($data_ins);
			//exit();
			$this->db->insert('t_okupasi_terapi', $data_ins);
				
			} else {
			$this->db->set('MOD_DATE', datenow());
			$this->db->set('MOD_BY', session()->get('idp'));
			$this->db->where('ID', $id);
			$this->db->update('t_okupasi_terapi', $data_ins);
			
			/*print_r($data_upd); print_r($data_upd_detail);
			exit();*/
			
			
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