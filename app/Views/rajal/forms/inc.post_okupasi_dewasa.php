<?php
$fpost = $this->request->getPost();
			$id 	= $fpost['txtID'];
			$idxdaftar = $fpost['txtidxdaftar'];
			$idxpasien = $fpost['txtidxpasien'];
			
			$data_ins = array( 'IDXDAFTAR'=>$fpost['txtidxdaftar'],'IDXPASIEN'=>$fpost['txtidxpasien'],'IDRUANG'=>$fpost['txtidkamar'],
				'KASUS_BL'=>@$fpost['seljenis_kasus'],
				'NIP_PERAWAT'=>session()->get('idp'),
				'DIAGNOSA'=>@$fpost['txtdiagnosa'],
				'DOKTER_PENGIRIM'=>@$fpost['seldokter'],
				'KELUHAN_UTAMA'=>trim(addslashes(@$fpost['txtkeluhan_utama'])),
				'RIWAYAT_PENYAKIT'=>trim(addslashes(@$fpost['txtriwayat_penyakit'])),
				'TEKANAN_DARAH'=>trim(@$fpost['txttekanan_darah']),
				'NADI'=>trim(@$fpost['txtnadi']),
				'SUHU'=>trim(@$fpost['txtsuhu']),
				'TEKANAN_DARAH_DIASTOLE'=>trim(@$fpost['txttekanan_darah_diastole']),
				'NADI_NOTE'=>trim(@$fpost['selnadi_note']),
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
				'PEMERIKSAAN_SPESIFIK' => trim(@$fpost['txtpemeriksaan']),
				'OPA_1' => trim(@$fpost['txtopa1']),
				'OPA_2' => trim(@$fpost['txtopa2']),
				'OPA_3' => trim(@$fpost['txtopa3']),
				'DIAGNOSA_TERAPI'=> trim(@$fpost['txtdiag_terapi']),
				'RENCANA_INTERVENSI'=> trim(@$fpost['txtrencana']),
				'INTERVENSI'=> trim(@$fpost['txtintervensi'])
			);	

            $this->db->transBegin();
            try{
			if (trim($id)=='') {
			
		     $data_ins += ['JENIS_LAYANAN'=>'3',
            'JAM_MULAI'=>date_saveto_db($fpost['start_daftar']),
            'CREATED_BY'=>session()->get('idp'),
            'TGL_ASESMEN'=>date_saveto_db($fpost['txttgl_periksa']),
            'CREATED_DATE'=>datenow(),
            'JAM_SELESAI'=>datenow()
            ];
        
        
        /*print_r($data_ins);
        exit();*/
        $builder = $this->db->table('t_okupasi_terapi');
        $builder->insert($data_ins);
        
				
			} else {
                $data_ins += ['MOD_DATE'=>datenow()];
                $builder = $this->db->table('t_okupasi_terapi');
                $builder->where('ID', $id);
                $builder->update($data_ins);
			/*print_r($data_upd); print_r($data_upd_detail);
			exit();*/
			
			
			}
				
       $this->db->transCommit();
        } catch(\Exception $e){
        $this->db->transRollback();
        return $e->getMessage();
        }
        ?>       