<?php
/* created at 22 nov 2023 by irfani@gmail.com */
namespace App\Controllers;
use App\Models\Mdt;
use App\Models\Mranap;
use App\Models\Mrajal;
use App\Models\Mpenunjang;


class Giziranap extends SimrsController
{

	protected $db;
	public function __construct()
	{
		$this->db = db_connect();
		$this->mranap = new Mranap();
		$this->mrajal = new Mrajal();
		$this->mpenunjang = new Mpenunjang();
		$this->fview = 'gizi_ranap/';
	}

	public function index()
	{
			return redirect()->to(base_url('giziranap/rawatinap'));
	}
	
	//s: gizi rawat inap
	public function rawatinap() {
		$data['menuid'] = $menuid = 251;
		if (!$this->mapp->have_menu_access(session()->get('levelid'), $menuid)) {
			return redirect()->to(base_url('warning/alert/2'));
		}
		$data['menunav'] = $this->lapp->menu_navigation($menuid);
		$data['content_title'] = 'Gizi Rawat Inap';
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['add_js'] = '';
		/*if ($this->request->getPost('save')) {
			return redirect()->to(base_url().'rawatjalan/asmedis_rajal?nomr='.$this->request->getPost('txtnomr').'&idx=123456', 'refresh');
		}*/
		
		return view($this->fview.'ranap_view',$data);
	}
	
	public function pasien_getdata_ranap()
	{
		$tbl = "t_admission a";
		$column_order = ['a.TGL_MASUKRS_AWAL','b.NOMR','a.NORAWAT','b.NAMA','a.DOKTERPJ','b.ALAMAT','b.TGLLAHIR','e.NAMA','c.NAMA'];
		$column_search = ['a.TGL_MASUKRS_AWAL','b.NOMR','a.NORAWAT','b.NAMA','a.DOKTERPJ','b.ALAMAT','b.TGLLAHIR','e.NAMA','c.NAMA'];
		$order = ['f.TGL_MASUKRS ' => 'DESC'];
		$addwhere = ['f.STATUSID' => '1'];
		if ($this->request->getPost()) {
			$lists = $this->mranap->get_dt_ranap($tbl, $column_search, $column_order, $order, $addwhere);
			$data = [];
			$no = $this->request->getPost("start");
			foreach ($lists as $arow) {
				$no++;
				$row = [];
				//$isbaru = ($arow->kunjungan=='Lama')?'0':'1';
				
				
				$btn_act1 = '<a href="'.base_url().'giziranap/asuhan_gizi?ida='.$arow->ID_ADMISSION.'" class="btn btn-primary btn-sm" type="button" title="Asesmen Keperawatan">
				Periksa </a>';
			
				if (trim($arow->DOKTERPJ)!='') {
					$nama_dokter = $this->simrs->get_nama_karyawan($arow->DOKTERPJ);
				} else {
					$nama_dokter = '';
				}

				$shortcut_medis = '<div class="btn-group"><a data-toggle="dropdown" class="btn btn-sm btn-outline-success dropdown-toggle ">
					Shortcut</a> 
					<div class="dropdown-menu">
					<a class="dropdown-item" href="'.base_url().'giziranap/edukasi_pasien?ida='.$arow->ID_ADMISSION.'">Edukasi Pasien</a>
					<a class="dropdown-item" href="'.base_url().'giziranap/cppt?ida='.$arow->ID_ADMISSION.'">CPPT</a>
					
					</div>';
					if  ($arow->IS_TITIPAN==1) {
						$titipan = '<span class="badge bg-success">Titipan</span>';
					} else {
						$titipan = '';
					}
				
				//$kunjungan_color = ($arow->kunjungan=='Lama')?'bg-secondary':'bg-success';
				$row[0] = $no;
				$row[1] = $btn_act1.'<br class="pt-1">'.$shortcut_medis;
				$row[2] = dateformatindo($arow->TGL_MASUKRS_AWAL,92);
				$row[3] = $arow->NOMR;
				$row[4] = $arow->NORAWAT;
				$row[5] =  $arow->TITLE.' '.$arow->namapasien.' &nbsp;  <span class="badge bg-primary">'.$arow->JENISKELAMIN.'</span>'.$titipan;
				$row[6] =  $arow->ALAMAT ;
				$row[7] =  dateformatindo($arow->TGLLAHIR,71);
				$row[8] =  $nama_dokter ;
				$row[9] = $arow->namakamar.' / '.$arow->NOTT;
				$row[10] = $arow->carabayar.' / '.$arow->kelas_asal;
				$row[11] = dateformatindo($arow->TGL_MASUKRS,92);
				$row[12] = date_empty_1970($arow->TGL_KELUARRS);
				$row[13] = $this->simrs->get_nama_karyawan($arow->NIP);
				$data[] = $row;
			}
			$output = [
				"draw" => $this->request->getPost('draw'),
				"recordsTotal" => $this->mranap->count_all_ranap($tbl, $addwhere),
				"recordsFiltered" => $this->mranap->count_filtered_ranap($tbl, $column_search, $column_order, $order, $addwhere),
				"data" => $data
			];
			echo json_encode($output);
		}
	}


	public function asuhan_gizi() {
		$data['menuid'] = $menuid = 251;
		$data['current'] = $current = 660;
		if(!$this->mapp->have_menu_access(session()->get('levelid'),$current)){
			return redirect()->to(''.base_url('warning/alert/2').'');
		}
		$data['menunav'] = $this->lapp->menu_navigation($menuid);
		$data['content_title'] = 'Asuhan Gizi Rawat Inap';
		$data['breadcrumb'] = $this->lapp->breadcrumb(251);
		$data['id_gambar'] ='1';
		$data['add_js'] = 'add_qstring(\'ida='.trim($this->request->getGet('ida')).'\');';
		return view($this->fview.'asuhan_gizi_ranap_view',$data);
	}

	public function save_asuhan_gizi_ranap() {
		if ($this->request->getPost('save')) {
			$fpost = $this->request->getPost();
			$id 	= $fpost['txtID'];
			$idxdaftar = @$fpost['txtidxdaftar'];
			$idxpasien = @$fpost['txtidxpasien'];
			$masalah_saluran_cerna = hand_checkbox_with_text(@$fpost['selmasalah_cerna'],@$fpost['txtselmasalah_cerna']);
			$konsumsi_hewani = hand_radio_with_text(@$fpost['selkonsumsi_hewani'],trim(@$fpost['txtkonsumsi_hewani']),'Lainnya');
			$konsumsi_nabati =  hand_radio_with_text(@$fpost['selkonsumsi_nabati'],trim(@$fpost['txtkonsumsi_nabati']),'Lainnya');
			$konsumsi_sayur =  hand_radio_with_text(@$fpost['selkonsumsi_sayur'],trim(@$fpost['txtkonsumsi_sayur']),'Lainnya');
			$konsumsi_buah =  hand_radio_with_text(@$fpost['selkonsumsi_buah'],trim(@$fpost['txtkonsumsi_buah']),'Lainnya');
			$konsumsi_makanan_pokok =  hand_radio_with_text(@$fpost['selkonsumsi_makanan_pokok'],trim(@$fpost['txtkonsumsi_makanan_pokok']),'Lainnya');
			$riwayat_alergi = hand_radio_with_text(@$fpost['selalergi'],trim(@$fpost['txtalergi']),'1');
			$alergi_makanan = hand_radio_with_text(@$fpost['selalergi_makanan'],trim(@$fpost['txtalergi_makanan']),'1');
			$cara_pemasakan = hand_checkbox(@$fpost['selcara_pemasakan']);
			$food_additive = hand_checkbox(@$fpost['selfood_additive']);
			$masalah_ekonomi2 = hand_checkbox_with_text(@$fpost['selmasalah_ekonomi2'],@$fpost['txtselmasalah_ekonomi2']);
			$diag_intake_1 = hand_checkbox_with_text(@$fpost['selintake_1'],@$fpost['txtselintake_1']);
			$diag_intake_2 = hand_checkbox_with_text(@$fpost['selintake_2'],@$fpost['txtselintake_2']);
			$diag_intake_3 = hand_checkbox_with_text(@$fpost['selintake_3'],@$fpost['txtselintake_3']);
			$diag_klinik_1 = hand_checkbox_with_text(@$fpost['selklinik_1'],@$fpost['txtselklinik_1']);
			$diag_klinik_2 = hand_checkbox_with_text(@$fpost['selklinik_2'],@$fpost['txtselklinik_2']);
			$diag_klinik_3 = hand_checkbox_with_text(@$fpost['selklinik_3'],@$fpost['txtselklinik_3']);
			$diag_behaviour_1 = hand_checkbox_with_text(@$fpost['selbehaviour_1'],@$fpost['txtselbehaviour_1']);
			$diag_behaviour_2 = hand_checkbox_with_text(@$fpost['selbehaviour_2'],@$fpost['txtselbehaviour_2']);
			$diag_behaviour_3 = hand_checkbox_with_text(@$fpost['selbehaviour_3'],@$fpost['txtselbehaviour_3']);
			$tujuan_diet = hand_checkbox_with_text(@$fpost['seltujuan_diet'],@$fpost['txtseltujuan_diet']);
			$prinsip_diet_6 = hand_radio_with_text(@$fpost['selprinsip6'],trim(@$fpost['txtprinsip6']),'Dibatasi');
			$prinsip_diet_7 =  hand_radio_with_text(@$fpost['selprinsip7'],trim(@$fpost['txtprinsip7']),'Dibatasi');
			$terapi_diet2 = trim($fpost['txtterapi_diet2_1']).'#'.trim($fpost['txtterapi_diet2_2']);
			$terapi_diet3 = trim($fpost['txtterapi_diet3_1']).'#'.trim($fpost['txtterapi_diet3_2']);
			$terapi_diet4 = trim($fpost['txtterapi_diet4_1']).'#'.trim($fpost['txtterapi_diet4_2']);
			$rencana_tindak_lanjut =  hand_checkbox_with_text(@$fpost['seltindak_lanjut'],@$fpost['txtseltindak_lanjut']);
			$materi_konsultasi = hand_checkbox_with_text(@$fpost['selkonsultasi'],@$fpost['txtselkonsultasi']);
			$monev_1 = trim($fpost['txtmonev1_1']).'#'.trim($fpost['txtmonev1_2']).'#'.trim($fpost['txtmonev1_3']).'#'.trim($fpost['txtmonev1_4']).'#'.trim($fpost['txtmonev1_5']);
			$monev_2 = trim($fpost['txtmonev2_1']).'#'.trim($fpost['txtmonev2_2']).'#'.trim($fpost['txtmonev2_3']).'#'.trim($fpost['txtmonev2_4']).'#'.trim($fpost['txtmonev2_5']);
			$monev_3 = trim($fpost['txtmonev3_1']).'#'.trim($fpost['txtmonev3_2']).'#'.trim($fpost['txtmonev3_3']).'#'.trim($fpost['txtmonev3_4']).'#'.trim($fpost['txtmonev3_5']);
			$monev_4 = trim($fpost['txtmonev4_1']).'#'.trim($fpost['txtmonev4_2']).'#'.trim($fpost['txtmonev4_3']).'#'.trim($fpost['txtmonev4_4']).'#'.trim($fpost['txtmonev4_5']);
			$monev_5 = trim($fpost['txtmonev5_1']).'#'.trim($fpost['txtmonev5_2']).'#'.trim($fpost['txtmonev5_3']).'#'.trim($fpost['txtmonev5_4']).'#'.trim($fpost['txtmonev5_5']);
			$monev_6 = trim($fpost['txtmonev6_1']).'#'.trim($fpost['txtmonev6_2']).'#'.trim($fpost['txtmonev6_3']).'#'.trim($fpost['txtmonev6_4']).'#'.trim($fpost['txtmonev6_5']);
			$monev_lain_1 = trim($fpost['txtmonevlain_1']).'#'.trim($fpost['txtmonevlain_2']).'#'.trim($fpost['txtmonevlain_3']).'#'.trim($fpost['txtmonevlain_4']).'#'.trim($fpost['txtmonevlain_5']);

			$data_ins = array(  
				'IDXDAFTAR'=>$idxdaftar,
				'IDXPASIEN'=>$idxpasien,
				'RESIKO_MALNUTRISI'=>@$fpost['selrisiko_malnutri'],
				'DIAGNOSA'=>trim(@$fpost['seldiag']),
				'ALERGI_MAKANAN'=>$alergi_makanan,
				'PERKRIPSI_DIET'=>trim(@$fpost['selperkripsi']),
				'BB'=>trim(@$fpost['txtbb']),
				'TB'=>trim(@$fpost['txttb']),
				'IMT'=>trim(@$fpost['txtimt']),
				'BBI'=>trim(@$fpost['txtbbi']),
				'LLA'=>trim(@$fpost['txtlla']),
				'BBU'=>trim(@$fpost['txtbbu']),
				'TBU'=>trim(@$fpost['txttbu']),
				'BB_TB'=>trim(@$fpost['txtbb_tb']),
				'TINGGI_LUTUT'=>trim(@$fpost['txttinggi_lutut']),
				'STATUS_GIZI'=>trim(@$fpost['txtstatus_gizi']),
				'LABORATORIUM'=>trim(@$fpost['txtlab']),
				'KELUHAN_UTAMA'=>trim(@$fpost['txtkeluhan_utama']),
				'RIWAYAT_PENYAKIT'=>trim(@$fpost['txtriwayat_penyakit']),
				'KONDISI_UMUM'=>trim(@$fpost['txtkondisi_umum']),
				'NADI'=>trim(@$fpost['txtnadi']),
				'TENSI'=>trim(@$fpost['txttekanan_darah']),
				'TENSI_DIASTOLE'=>trim(@$fpost['txttekanan_darah_diastole']),
				'SUHU'=>trim(@$fpost['txtsuhu']),
				'PERNAFASAN'=>trim(@$fpost['txtpernafasan']),
				'MASALAH_SALURAN_CERNA'=>$masalah_saluran_cerna,
				'POLA_MAKAN'=>trim(@$fpost['txtpola_makan']),
				'KONSUMSI_HEWANI'=>$konsumsi_hewani,
				'KONSUMSI_NABATI'=>$konsumsi_nabati,
				'KONSUMSI_SAYUR'=>$konsumsi_sayur,
				'KONSUMSI_BUAH'=>$konsumsi_buah,
				'KONSUMSI_MAKANAN_POKOK'=>$konsumsi_makanan_pokok,
				'KONSUMSI_CAMILAN'=>trim(@$fpost['txtkonsumsi_camilan']),
				'CARA_PEMASAKAN'=>$cara_pemasakan,
				'FOOD_SUPLEMEN'=>trim(@$fpost['txtfood_suplemen']),
				'FOOD_ADDITIVE'=>@$food_additive,
				'RIWAYAT_ALERGI'=>$riwayat_alergi,
				'KEBIASAAN_OLAHRAGA'=>trim(@$fpost['txtkebiasaan_olahraga']),
				'LAIN_LAIN'=>trim(@$fpost['txtlainlain']),
				'SOSIAL_EKONOMI_1'=>trim(@$fpost['selmasalah_ekonomi1']),
				'SOSIAL_EKONOMI_2'=>$masalah_ekonomi2,
				'DIAG_INTAKE_1' =>$diag_intake_1,
				'DIAG_INTAKE_2' =>$diag_intake_2,
				'DIAG_INTAKE_3' =>$diag_intake_3,
				'DIAG_KLINIK_1' =>$diag_klinik_1,
				'DIAG_KLINIK_2' =>$diag_klinik_2,
				'DIAG_KLINIK_3' =>$diag_klinik_3,
				'DIAG_BEHAVIOUR_1' =>$diag_behaviour_1,
				'DIAG_BEHAVIOUR_2' =>$diag_behaviour_2,
				'DIAG_BEHAVIOUR_3' =>$diag_behaviour_3,
				'TUJUAN_DIET'=>$tujuan_diet,
				'PRINSIP_DIET_1' => @$fpost['txtprinsip1'],
				'PRINSIP_DIET_2' => @$fpost['selprinsip2'],
				'PRINSIP_DIET_3' => @$fpost['selprinsip3'],
				'PRINSIP_DIET_4' => @$fpost['selprinsip4'],
				'PRINSIP_DIET_5' => @$fpost['selprinsip5'],
				'PRINSIP_DIET_6' => $prinsip_diet_6,
				'PRINSIP_DIET_7' => $prinsip_diet_7,
				'TERAPI_DIET_1'=>trim(@$fpost['txtterapi_diet1']),
				'TERAPI_DIET_2'=>$terapi_diet2,
				'TERAPI_DIET_3'=>$terapi_diet3,
				'TERAPI_DIET_4'=>$terapi_diet4,
				'TERAPI_DIET_5'=>trim(@$fpost['txtterapi_diet5']),
				'TERAPI_DIET_6'=>trim(@$fpost['txtterapi_diet6']),
				'TERAPI_DIET_7'=>trim(@$fpost['txtterapi_diet7']),
				'PERUBAHAN_DIET'=>trim(@$fpost['txtperubahan_diet']),
				'RENCANA_TINDAK_LANJUT'=> $rencana_tindak_lanjut,
				'MATERI_KONSULTASI'=> $materi_konsultasi,
				'MONEV_1' => $monev_1,
				'MONEV_2' => $monev_2,
				'MONEV_3' => $monev_3,
				'MONEV_4' => $monev_4,
				'MONEV_5' => $monev_5,
				'MONEV_6' => $monev_6,
				'MONEV_LAIN' => trim(@$fpost['txtmonev_lain']),
				'MONEV_LAIN_1' =>$monev_lain_1,
				'KDDOKTER'=>NULL,
				'KODE_RM'=>trim(@$fpost['txtkode_rm'])
			);	

			 $this->db->transBegin();
       try{
			if (trim($id)=='') {
			// $jam_mulai = date_saveto_db($fpost['txttgl_periksa']);
			$data_ins += array('JENIS_LAYANAN'=>@$fpost['txtjenis_layanan'],
			'JAM_MULAI'=>date_saveto_db($fpost['txttgl_periksa']),
			'TANGGAL'=>date_saveto_db($fpost['txttgl_periksa'],1),
			'CREATED_BY'=>session()->get('idp'),
			'CREATED_DATE'=>datenow(),
			'JAM_SELESAI'=>datenow()
			);
			// print_r($data_ins);
			// exit();
			$this->db->table('t_asuhan_gizi')->insert($data_ins);
				
			} else {
			
			/* print_r($data_ins);  print_r($data_ins_detail); 
			exit();*/
			$data_ins += array('MOD_DATE'=>datenow());
			
			$this->db->table('t_asuhan_gizi')->where('ID', $id)->update($data_ins);
			/*print_r($data_upd); print_r($data_upd_detail);
			exit();*/
			
			}
				
		 $this->db->transCommit();
			} catch(\Exception $e){
					$this->db->transRollback();
					return $e->getMessage();
			}
					
				session()->setFlashdata('message', 'Simpan Data Sukses');
				return redirect()->to(base_url('giziranap/asuhan_gizi?ida='.$this->request->getPost('txtida').''));
			
		}
	}
	
	public function print_asuhan_gizi() {
		$data = array();
		return view($this->fview.'prints/print_asuhan_gizi',$data);
	}

	//s: edukasi pasien
	public function edukasi_pasien() {
		$data['menuid'] = $menuid = 251;
		$data['current'] = $current = 666;
		if(!$this->mapp->have_menu_access(session()->get('levelid'),$current)){
			return redirect()->to(''.base_url('warning/alert/2').'');
		}
		$data['menunav'] = $this->lapp->menu_navigation($menuid);
		$data['content_title'] = 'Catatan Edukasi Pasien Terintegrasi';
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['add_js'] = 'add_qstring(\'ida='.trim($this->request->getGet('ida')).'\');';
		return view($this->fview.'edukasi_pasien_view',$data);
	}
	
	public function save_edukasi() {
		if ($this->request->getPost('save')) {
			include (APPPATH."Views/rajal/inc.post_insert_edukasi.php");		
			session()->setFlashdata('message', 'Simpan Data Sukses');
			return redirect()->to(base_url('giziranap/edukasi_pasien?ida='.$this->request->getPost('txtida').''));
			
		}
		
	}

	public function print_edukasi() {
		$data = array();
		return view('ranap/prints/print_edukasi',$data);
	}
	
	public function form_edukasi_detail($id,$idkamar) {
		$data = array();
		$data['IDT'] = enc_dec(2,$id);
		$data['idkamar'] =$idkamar;
		return view('ranap/forms/edukasi',$data);
	}
	
	public function save_edukasi_detail() {
		if ($this->request->getPost('save')) {
			include (APPPATH."Views/rajal/inc.post_insert_edukasi_detail.php");	
		}
	}
	
	public function edukasi_detail_del() {
		//$data = array();
		$id = enc_dec(2, $this->request->getPost('kode'));
		$this->mrajal->edukasi_detail_del($id);
	}
	
	public function cppt() {
		$data['menuid'] = $menuid =251;
		$data['current'] = $current =661;

		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		if(!$this->mapp->have_menu_access(session()->get('levelid'),$current)){
			return redirect()->to(''.base_url('warning/alert/2').'');
		}
		$data['menunav'] = $this->lapp->menu_navigation($menuid);
		$data['content_title'] = 'Catatan Perkembangan Pasien Terintegrasi';
		$data['breadcrumb'] = $this->lapp->breadcrumb($current);
		$data['add_js'] = 'add_qstring(\'ida='.trim($this->request->getGet('ida')).'\');';
		return view($this->fview.'cppt_view',$data);
	}
	public function save_cppt() {
		if ($this->request->getPost('save')) {
			include (APPPATH."Views/ranap/forms/inc.post_cppt.php");
		session()->setFlashdata('message', 'Simpan Data Sukses');
		return redirect()->to(base_url('giziranap/cppt?ida='.$this->request->getPost('txtida').''));	
		}
	}
	
	public function verifikasi_cppt_cek() {
		$data['add_js'] = '';
		$data['content_title'] ='Verikasi CPPT';
		return view(''.$this->fview.'verifikasicppt_prosescek_view',$data);
	}
	
	public function cppt_hapus() {
		$id = $this->request->getPost('kode');
		$this->db->query("update t_cppt_ranap set STATUSID=0 where ID='".$id."' ");
	 
	}

	public function cppt_tindakan_hapus() {
		$id = $this->request->getPost('kode');
		$this->db->query("update t_cppt_tindakan set STATUSID=0 where ID='".$id."' ");
	}
		
	public function input_tindakan_keperawatan_save() {
			 if ($this->request->getPost('simpan')) :
		
			$data_ins = array(
			'IDCPPT'=>$this->request->getPost('txtidt'),
			'TINDAKAN'=>$this->request->getPost('txttindakan'),
			'TANGGAL'=>date_saveto_db($this->request->getPost('txttgl_tindakan')),
			'CREATED_BY'=>session()->get('idp'),
			'STATUSID'=>1,
			'CREATED_DATE'=>datenow()
			);
		  
		 	$this->db->table('t_cppt_tindakan')->insert($data_ins); 
			
			echo '<div class="alert alert-success">Input Data Sukses</div>';
			endif;
	
	}
		
		public function edit_tindakan_keperawatan_save() {
			 if ($this->request->getPost('simpan')) :
		
			$data_upd = array(
			'TANGGAL'=>date_saveto_db($this->request->getPost('txttgl_tindakan')),
			'TINDAKAN'=>$this->request->getPost('txttindakan'),
			'STATUSID'=>1,
			'MOD_DATE'=>datenow()
			);
				
		 
			$this->db->table('t_cppt_tindakan')->where('ID', $this->request->getPost('txtid'))->update($data_upd);
		
		   echo '<div class="alert alert-success">Edit Data Sukses</div>';
			endif;
	
		}
		
		public function input_review_cppt_save() {
			 if ($this->request->getPost('simpan')) :
		
			$data_upd = array(
			'REVIEW'=>$this->request->getPost('txtreview'),
			'REVIEW_DATE'=>date_saveto_db($this->request->getPost('txttgl_tindakan')),
			'REVIEW_NIP'=>session()->get('idp')
			);
				
			$this->db->table('t_cppt_ranap')->where('ID', $this->request->getPost('txtidt'))->update($data_upd);
			
			echo '<div class="alert alert-success">Input Data Sukses</div>';
			endif;
	
		}
		
		public function edit_review_cppt_save() {
			 if ($this->request->getPost('simpan')) :
		
			$data_upd = array(
			'REVIEW_DATE'=>date_saveto_db($this->request->getPost('txttgl_tindakan')),
			'REVIEW'=>$this->request->getPost('txtreview')
			);
			
			$this->db->table('t_cppt_ranap')->where('ID', $this->request->getPost('txtidt'))->update($data_upd);
				
				echo '<div class="alert alert-success">Edit Data Sukses</div>';
				endif;
	
		}
		
		public function save_catatan_cppt() {
			if ($this->request->getPost('save')) {
			$tgl_input_1 = (trim($this->request->getPost('txttgl_catatan'))=='')?NULL:date_saveto_db(trim($this->request->getPost('txttgl_catatan')));
		
		  if ($this->request->getPost('txtidt')=='') {
			  
			$data_ins = array(
			'IDXPASIEN'=>$this->request->getPost('txtidxpasien'),
			'IDXDAFTAR'=>$this->request->getPost('txtidxdaftar'),
			'IDRUANG'=>$this->request->getPost('txtidruang'),
			'NOTT'=>$this->request->getPost('txtnott'),
			'PROFESI'=>'4',	
			'CREATED_BY'=>session()->get('idp'),
			'STATUSID'=>1,
			'CATATAN_DPJP'=>trim($this->request->getPost('txtcatatan')),
			'CATATAN_DPJP_ID'=>session()->get('idp'),
			'CATATAN_DPJP_DATE'=> datenow(),
			'CREATED_DATE'=>$tgl_input_1
			);
					
			   $this->db->table('t_cppt_ranap')->insert($data_ins);
			   $this->db->query("update t_cppt_ranap set VERIFIKASI=1,VERIFIKASI_ID='".session()->get('idp')."',VERIFIKASI_DATE='".datenow()."' WHERE IDXDAFTAR='".$this->request->getPost('txtidxdaftar')."' AND STATUSID=1 AND DATE(CREATED_DATE)='".date_saveto_db($tgl_input_1,1)."' ");
		   
	 
		  } else {
				//do update
			$data_upd = array(
			'CATATAN_DPJP'=>trim($this->request->getPost('txtcatatan')),
			'CATATAN_DPJP_ID'=>session()->get('idp'),
			'CREATED_DATE'=>$tgl_input_1 
			);
	    $data_upd +=['MOD_DATE'=>datenow()];
	
			$this->db->table('t_cppt_ranap')->where('ID', trim($this->request->getPost('txtidt')))->update($data_upd);
	 
			$this->db->query("update t_cppt_ranap set VERIFIKASI=1,VERIFIKASI_ID=".session()->get('idp').",VERIFIKASI_DATE='".datenow()."' WHERE IDXDAFTAR='".$this->request->getPost('txtidxdaftar')."' AND STATUSID=1 AND DATE(CREATED_DATE)='".date_saveto_db($tgl_input_1,1)."' ");
					   
		  }
			
		  session()->setFlashdata('message', 'Simpan Data Sukses');
		  return redirect()->to(base_url('giziranap/cppt?ida='.$this->request->getPost('txtida').''));	
		
		}
	}

	//e: cppt	


	public function discharge_planning() {
		$data['menuid'] = $menuid = 251;
		$data['current'] = $current = 662;
		if(!$this->mapp->have_menu_access(session()->get('levelid'),$current)){
			return redirect()->to(''.base_url('warning/alert/2').'');
		}
		$data['menunav'] = $this->lapp->menu_navigation($menuid);
		$data['content_title'] = 'Discharge Planning';
		$data['breadcrumb'] = $this->lapp->breadcrumb($current);
		$data['add_js'] = 'add_qstring(\'ida='.trim($this->request->getGet('ida')).'\');';
		return view($this->fview.'discharge_planning_view',$data);
	}

	public function save_discharge() {
		if ($this->request->getPost('save')) {	
			include (APPPATH."Views/ranap/forms/inc.post_discharge_planning.php");	
		   session()->setFlashdata('message', 'Simpan Data Sukses');
		   return redirect()->to(base_url('giziranap/discharge_planning?ida='.$this->request->getPost('txtida').''));
		} 
	}

	public function print_discharge() {
		$data['add_js'] = '';
		return view('ranap/prints/print_discharge',$data);	
	}

	public function del_discharge() {
		if ($this->request->getPost('kode') && trim($this->request->getPost('kode'))!='') {
			$id = enc_dec(2, trim($this->request->getPost('kode')));
			$this->mranap->del_discharge($id);
		}		
	}

}
?>