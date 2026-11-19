 <?php     
	$fpost = $this->request->getPost();
	$id = @$fpost['txtidt'];
	$tgl_input = date_saveto_db(trim(@$fpost['txttgl']));
	$tgl_operan = date_saveto_db(trim(@$fpost['txttgl_operan']));
	$jenis_penjamin =  trim(@$fpost['txtkdcarabayar']);
	$kelas = trim(@$fpost['txtkelas']);
	$data_ins = array(
	'IDXPASIEN'=>@$fpost['txtidxpasien'],
	'IDXDAFTAR'=>@$fpost['txtidxdaftar'],
	'IDRUANG'=>@$fpost['txtidruang'],
	'NOTT'=>@$fpost['txtnott'],
	'EVALUASI_S'=>trim(@$fpost['txtevaluasi_s']),
	'EVALUASI_O'=>trim(@$fpost['txtevaluasi_o']),
	'EVALUASI_A'=>trim(@$fpost['txtevaluasi_a']),
	'EVALUASI_P'=>trim(@$fpost['txtevaluasi_p']),
	'PROFESI'=>@$fpost['selprofesi'],	
	'STATUSID'=>1,
	'INSTRUKSI'=>trim(@$fpost['txtinstruksi']),
	'OPERAN'=>trim(@$fpost['seloperan']),
	'TGLOPERAN'=>$tgl_operan,
	'SHIFT'=>trim(@$fpost['selshift']),
	'CREATED_DATE'=>$tgl_input
	);
$this->db->transBegin();
try {
		if ($id=='') {
			$data_ins+=['CREATED_BY'=>session()->get('idp')];
			$this->db->table('t_cppt_ranap')->insert($data_ins);
   	
		
			/* insert bill visite */
			if (session()->get('idprofesi')=='4') {

			
				if ($jenis_penjamin=='2') {
					$kelompok_pasien = 2;
					$status_bayar = 'LUNAS';
					$is_lunas = 1;
					$selesai = datenow();
				} else if ($jenis_penjamin=='7') {
					$kelompok_pasien = 3;
					$status_bayar = 'BELUM';
					$is_lunas = 0;
					$selesai = '';
				} else {
					$kelompok_pasien = 1;
					$status_bayar = 'BELUM';
					$is_lunas = 0;
					$selesai = '';
				}

			  // if (session()->get('jobid')=='6') { // 6 :dr spesialis, 7 : dr umum
				// 	//tarif visite di ruang bayi kode 1756
				// 	if (@$fpost['txtidruang']=='11' || @$fpost['txtidruang']=='12') {
				// 			$kdtarif = '1756';
				// 	} else {
				// 			$kdtarif = (@$fpost['txtidruang']=='8' || @$fpost['txtidruang']=='9')?'1457':'80';
				// 	}
					
				// 		$nominal_tarif= $this->simrs->get_tarif_nominal_kelas($kdtarif,$kelompok_pasien,$kelas);
					
				// } else {
        // 	$kdtarif = (@$fpost['txtidruang']=='8' || @$fpost['txtidruang']=='9')?'1547':'1548';
				// 	$nominal_tarif= $this->simrs->get_tarif_nominal_kelas($kdtarif,$kelompok_pasien,$kelas);
 
				// }

				$isSpesialis = session()->get('jobid') == '6';
				$idRuang = @$fpost['txtidruang'];
				$isRuangBayi = in_array($idRuang, ['11', '12']);
				$isRuangICU  = in_array($idRuang, ['8', '9']);
				$isRuangISO = in_array($idRuang, ['5']);

				if ($isSpesialis) {
						//$kdtarif = $isRuangBayi ? '1756' : ($isRuangICU ? '1457' : '80');
						$kdtarif = $isRuangBayi ? '1756' : ($isRuangICU ? '1457' : ($isRuangISO ? '1761' : '80'));
				} else {
						$kdtarif = $isRuangICU ? '1547' : '1548';
				}

				$nominal_tarif = $this->simrs->get_tarif_nominal_kelas($kdtarif, $kelompok_pasien, $kelas);
				// echo $nominal_tarif;
				// exit();
				//insert to bill ranap
				
				$data_ins_bill = array('IDTARIF'=>$kdtarif,
				'NORAWAT'=>@$fpost['txtnorawat'],
				'ID_ADMISSION'=>@$fpost['txtida'],
				'IDXDAFTAR'=>@$fpost['txtidxdaftar'],
				'IDXPASIEN'=>@$fpost['txtidxpasien'],
				'KDPOLY'=>'',
				'IDRUANG'=>@$fpost['txtidruang'],
				'NOTT'=>@$fpost['txtnott'],
				'TGL_BAYAR'=>curdate(),
				'SHIFT'=>1,
				'PETUGAS_INPUT'=>session()->get('idp'),
				'MULAI'=>datenow(),
				'SELESAI'=>$selesai,
				'STATUS'=>$status_bayar,
				'CARABAYAR'=>@$fpost['txtkdcarabayar'],
				'UNIT'=>14,
				'QTY'=>1,
				'TARIFRS'=>@$nominal_tarif,
				'KDDOKTER'=>session()->get('idp'),
				'JENIS_LAYANAN'=>trim(@$fpost['txtjenis_layanan']),
				'CREATED_BY'=>session()->get('idp'),
				'CREATED_DATE'=>datenow()
				);
				// print_r($data_ins_bill);
				// exit();
				$this->db->table('t_billing_detail')->insert($data_ins_bill);
			}
			 
		} else {

			$data_ins+=['MOD_DATE'=>datenow()];
			$this->db->table('t_cppt_ranap')->where('ID', $id)->update($data_ins);
		}
	
$this->db->transCommit();
} catch(\Exception $e){
$this->db->transRollback();
return $e->getMessage();
}
?>        