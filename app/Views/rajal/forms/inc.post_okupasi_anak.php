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
				'KELUHAN_UTAMA'=>trim(addslashes(@$fpost['txtkeluhan_utama'])),
				'RIWAYAT_PENYAKIT'=>trim(addslashes(@$fpost['txtriwayat_penyakit'])),
				'RIWAYAT_PENYAKIT1'=>trim(addslashes(@$fpost['txtriwayat_penyakit1'])),
				'PERKEMBANGAN_MILESTONE'=>trim(addslashes(@$fpost['txtperkembangan'])),
				'TEKANAN_DARAH'=>trim(@$fpost['txttekanan_darah']),
				'NADI'=>trim(@$fpost['txtnadi']),
				'SUHU'=>trim(@$fpost['txtsuhu']),
				'TEKANAN_DARAH_DIASTOLE'=>trim(@$fpost['txttekanan_darah_diastole']),
				'NADI_NOTE'=>trim(@$fpost['selnadi_note']),
				'PERILAKU_1'=>trim(@$fpost['selperilaku1']),
				'PERILAKU_2'=>trim(@$fpost['selperilaku2']),
				'PERILAKU_3'=>trim(@$fpost['selperilaku3']),
				'PERILAKU_4'=>trim(@$fpost['selperilaku4']),
				'PERILAKU_5'=>trim(@$fpost['selperilaku5']),
				'PERILAKU_6'=>trim(@$fpost['selperilaku6']),
				'PERILAKU_7'=>trim(@$fpost['selperilaku7']),
				'PERILAKU_KET1'=>trim(@$fpost['selperilaku_ket1']),
				'PERILAKU_KET2'=>trim(@$fpost['selperilaku_ket2']),
				'PERILAKU_KET3'=>trim(@$fpost['selperilaku_ket3']),
				'PERILAKU_KET4'=>trim(@$fpost['selperilaku_ket4']),
				'PERILAKU_KET5'=>trim(@$fpost['selperilaku_ket5']),
				'PERILAKU_KET6'=>trim(@$fpost['selperilaku_ket6']),
				'PERILAKU_KET7'=>trim(@$fpost['selperilaku_ket7']),
				'SENSOMOTOR_1'=>trim(@$fpost['selsenso1']),	
				'SENSOMOTOR_2'=>trim(@$fpost['selsenso2']),
				'SENSOMOTOR_3'=>trim(@$fpost['selsenso3']),
				'SENSOMOTOR_4'=>trim(@$fpost['selsenso4']),
				'SENSOMOTOR_5'=>trim(@$fpost['selsenso5']),
				'SENSOMOTOR_6'=>trim(@$fpost['selsenso6']),
				'SENSOMOTOR_7'=>trim(@$fpost['selsenso7']),
				'SENSOMOTOR_8'=>trim(@$fpost['selsenso8']),
				'SENSOMOTOR_9'=>trim(@$fpost['selsenso9']),
				'SENSOMOTOR_10'=>trim(@$fpost['selsenso10']),
				'SENSOMOTOR_11'=>trim(@$fpost['selsenso11']),
				'SENSOMOTOR_12'=>trim(@$fpost['selsenso12']),
				'SENSOMOTOR_13'=>trim(@$fpost['selsenso13']),
				'SENSOMOTOR_14'=>trim(@$fpost['selsenso14']),
				'SENSOMOTOR_15'=>trim(@$fpost['selsenso15']),
				'SENSOMOTOR_16'=>trim(@$fpost['selsenso16']),
				'SENSOMOTOR_17'=>trim(@$fpost['selsenso17']),
				'SENSOMOTOR_KET1'=>trim(@$fpost['selsenso_ket1']),
				'SENSOMOTOR_KET2'=>trim(@$fpost['selsenso_ket2']),
				'SENSOMOTOR_KET3'=>trim(@$fpost['selsenso_ket3']),
				'SENSOMOTOR_KET4'=>trim(@$fpost['selsenso_ket4']),
				'SENSOMOTOR_KET5'=>trim(@$fpost['selsenso_ket5']),
				'SENSOMOTOR_KET6'=>trim(@$fpost['selsenso_ket6']),
				'SENSOMOTOR_KET7'=>trim(@$fpost['selsenso_ket7']),
				'SENSOMOTOR_KET8'=>trim(@$fpost['selsenso_ket8']),
				'SENSOMOTOR_KET9'=>trim(@$fpost['selsenso_ket9']),
				'SENSOMOTOR_KET10'=>trim(@$fpost['selsenso_ket10']),
				'SENSOMOTOR_KET11'=>trim(@$fpost['selsenso_ket11']),
				'SENSOMOTOR_KET12'=>trim(@$fpost['selsenso_ket12']),
				'SENSOMOTOR_KET13'=>trim(@$fpost['selsenso_ket13']),
				'SENSOMOTOR_KET14'=>trim(@$fpost['selsenso_ket14']),
				'SENSOMOTOR_KET15'=>trim(@$fpost['selsenso_ket15']),
				'SENSOMOTOR_KET16'=>trim(@$fpost['selsenso_ket16']),
				'SENSOMOTOR_KET17'=>trim(@$fpost['selsenso_ket17']),
				'KOGNITIF_1'=>trim(@$fpost['selkognitif1']),
				'KOGNITIF_2'=>trim(@$fpost['selkognitif2']),
				'KOGNITIF_3'=>trim(@$fpost['selkognitif3']),
				'KOGNITIF_4'=>trim(@$fpost['selkognitif4']),
				'KOGNITIF_5'=>trim(@$fpost['selkognitif5']),
				'KOGNITIF_KET1'=>trim(@$fpost['selkognitif_ket1']),
				'KOGNITIF_KET2'=>trim(@$fpost['selkognitif_ket2']),
				'KOGNITIF_KET3'=>trim(@$fpost['selkognitif_ket3']),
				'KOGNITIF_KET4'=>trim(@$fpost['selkognitif_ket4']),
				'KOGNITIF_KET5'=>trim(@$fpost['selkognitif_ket5']),			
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