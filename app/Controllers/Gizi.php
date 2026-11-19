<?php
/* controller for Gizi by irfani@gmail.com on 12 April 2023*/
namespace App\Controllers;
use App\Models\Mdt;
use App\Models\Mdt_reg;
use App\Models\Mranap;
use App\Models\Mrajal;
use App\Models\Mpenunjang;
use App\Models\MGizi;

class Gizi extends SimrsController
{
	protected $db;
	public function __construct()
	{
		$this->db = db_connect();
		$this->mranap = new Mranap();
		$this->mrajal = new Mrajal();
		$this->mpenunjang = new Mpenunjang();
		$this->mgizi = new MGizi();
		$this->fview = 'gizi/';
	}

	public function index()
	{
		return redirect()->to('/gizi/rawatjalan');
	}

	public function rawatjalan()
	{
		$menuid = 354;
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		if (!$this->mapp->have_menu_access(session()->get('levelid'), $menuid)) {
			return redirect()->to(base_url('warning/alert/2'));
		}

		$data['content_title'] = 'Konsultasi Gizi Rajal';
		$data['menunav'] =  $this->lapp->menu_navigation(251);
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['main_content'] = '';
		$data['add_js'] = '';

    return view($this->fview.'konsultasi_view',$data);
	}

	public function pasien_getdata_rajal() {
		$this->mdt = new Mdt_reg();
		$tbl = "t_pendaftaran a";
		$column_order = ['a.TGLREG','a.NOMR','b.NAMA','b.TGLLAHIR','a.PASIENBARU','d.NAMA','f.JAM_MULAI','e.keterangan'];
		$column_search = ['a.TGLREG','a.NOMR','b.NAMA','b.TGLLAHIR','a.PASIENBARU','d.NAMA','f.JAM_MULAI','e.keterangan'];
		$order = ['a.TGLREG' => 'DESC'];
		$addwhere = ['a.KDPOLY'=>'5','a.BAYI_LAHIR !='=>'1','a.BATAL'=>'0'];
		if ($this->request->getPost()) {
			$lists = $this->mdt->get_dt_kunjungan($tbl, $column_search, $column_order, $order, $addwhere);
			$data = [];
			$no = $this->request->getPost("start");
			foreach ($lists as $arow) {
				$no++;
				$row = [];
				$isbaru = ($arow->PASIENBARU=='0')?'Lama':'Baru';

				if ($arow->DPJP!='0' && $arow->DPJP!='') {
					$dokter = $this->simrs->get_nama_karyawan($arow->DPJP);
				} else {
					$dokter = '';
				}

				if ($arow->JAM_MULAI!='') {
					if (dateformatindo($arow->JAM_MULAI,6) == dateformatindo($arow->JAM_SELESAI,6) ) {
						$jam_periksa = dateformatindo($arow->JAM_MULAI,92).' s/d '.dateformatindo($arow->JAM_SELESAI,10);
					} else {
						$jam_periksa = dateformatindo($arow->JAM_MULAI,92).' s/d '.dateformatindo($arow->JAM_SELESAI,92);
					}
				} else {
					$jam_periksa ='';
				}
				$qcek_perawat = $this->mpenunjang->get_asuhan_gizi($arow->IDXDAFTAR,0);
				$link_as_perawat = base_url().'gizi/asuhan_gizi?idx='.$arow->IDXDAFTAR.'&idp='.$arow->IDXPASIEN.'&baru='.$arow->PASIENBARU;
				if (count($qcek_perawat->getResult()) > 0 ) {
					$css_btn='btn-success'; $teks = ' Sudah ';
				} else {
				  	$css_btn='btn-primary'; $teks = ' Periksa ';
				}

				$btn_act = '<a href="'.$link_as_perawat.'" class="btn '.$css_btn.' btn-sm" type="button" title="Asuhan Gizi">
					'.$teks.' </span></a>';

				$kunjungan_color = ($arow->PASIENBARU=='0')?'bg-secondary':'bg-success';
				$row[0] = $no;
				$row[1] = $btn_act;
				$row[2] = dateformatindo($arow->START_DAFTAR,92).' s/d '. dateformatindo($arow->STOP_DAFTAR,10);
				$row[3] = $arow->NOMR;
				$row[4] = $arow->namapx.' &nbsp;  <span class="badge bg-primary">'.$arow->JENISKELAMIN.'</span>';
				$row[5] =  dateformatindo($arow->TGLLAHIR,71);
				$row[6] = '<span class="badge '.$kunjungan_color.'">'.$isbaru.'</span>';
				$row[7] = $arow->namapoly;
				$row[8] =  $jam_periksa;
				$row[9] =  $dokter;
				$row[10] = $arow->keterangan;
				$row[11] = $arow->carabayar;
				$data[] = $row;
			}
			$output = [
				"draw" => $this->request->getPost('draw'),
				"recordsTotal" => $this->mdt->count_all_kunjungan($tbl, $addwhere),
				"recordsFiltered" => $this->mdt->count_filtered_kunjungan($tbl, $column_search, $column_order, $order, $addwhere),
				"data" => $data
			];
			echo json_encode($output);
		}
	}

	public function asuhan_gizi() {
		$data['menuid'] = $menuid = 251;
		$data['current'] = $current = 658;
		if(!$this->mapp->have_menu_access(session()->get('levelid'),$current)){
			return redirect()->to(''.base_url('warning/alert/2').'');
		}
		$data['menunav'] = $this->lapp->menu_navigation($menuid);
		$data['content_title'] = 'Asuhan Gizi Rawat Jalan';
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['id_gambar'] ='1';
		$data['add_js'] = 'add_qstring(\'idx='.trim($this->request->getGet('idx')).'&idp='.trim($this->request->getGet('idp')).'&baru='.trim($this->request->getGet('baru')).'\');';
		return view($this->fview.'asuhan_gizi_view',$data);
	}

	public function save_asuhan_gizi_rajal() {
		if ($this->request->getPost('save')) {
			$fpost = $this->request->getPost();
			$id 	= $fpost['txtID'];
			$idxdaftar = @$fpost['txtidxdaftar'];
			$idxpasien = @$fpost['txtidxpasien'];
			$masalah_saluran_cerna = hand_checkbox_with_text(@$fpost['selmasalah_saluran_cerna'],@$fpost['txtselmasalah_saluran_cerna']);
			$konsumsi_hewani = hand_radio_with_text(@$fpost['selkonsumsi_hewani'],trim(@$fpost['txtkonsumsi_hewani']),'Lainnya');
			$konsumsi_nabati =  hand_radio_with_text(@$fpost['selkonsumsi_nabati'],trim(@$fpost['txtkonsumsi_nabati']),'Lainnya');
			$konsumsi_sayur =  hand_radio_with_text(@$fpost['selkonsumsi_sayur'],trim(@$fpost['txtkonsumsi_sayur']),'Lainnya');
			$konsumsi_buah =  hand_radio_with_text(@$fpost['selkonsumsi_buah'],trim(@$fpost['txtkonsumsi_buah']),'Lainnya');
			$konsumsi_makanan_pokok =  hand_radio_with_text(@$fpost['selkonsumsi_makanan_pokok'],trim(@$fpost['txtkonsumsi_makanan_pokok']),'Lainnya');
			$riwayat_alergi = hand_radio_with_text(@$fpost['selalergi'],trim(@$fpost['txtalergi']),'1');


			$data_ins = array(
				'IDXDAFTAR'=>$idxdaftar,
				'IDXPASIEN'=>$idxpasien,
				'KASUS_BL'=>@$fpost['baru'],
				'KELUHAN_UTAMA'=>trim(@$fpost['txtkeluhan_utama']),
				'RIWAYAT_PENYAKIT'=>trim(@$fpost['txtriwayat_penyakit']),
				'RIWAYAT_PENGOBATAN'=>trim(@$fpost['txtriwayat_obat']),
				'KDDOKTER'=>trim(@$fpost['seldokter']),
				'DIAGNOSA'=>trim(@$fpost['txtdiag']),
				'BB'=>trim(@$fpost['txtbb']),
				'TB'=>trim(@$fpost['txttb']),
				'IMT'=>trim(@$fpost['txtimt']),
				'BBI'=>trim(@$fpost['txtbbi']),
				'LLA'=>trim(@$fpost['txtlla']),
				'BBU'=>trim(@$fpost['txtbbu']),
				'TBU'=>trim(@$fpost['txttbu']),
				'BB_TB'=>trim(@$fpost['txtbb_tb']),
				'STATUS_GIZI'=>trim(@$fpost['txtstatus_gizi']),
				'LABORATORIUM'=>trim(@$fpost['txtlab']),
				'TENSI'=>trim(@$fpost['txttekanan_darah']),
				'TENSI_DIASTOLE'=>trim(@$fpost['txttekanan_darah_diastole']),
				'SUHU'=>trim(@$fpost['txtsuhu']),
				'MASALAH_SALURAN_CERNA'=>$masalah_saluran_cerna,
				'POLA_MAKAN'=>trim(@$fpost['txtpola_makan']),
				'KONSUMSI_HEWANI'=>$konsumsi_hewani,
				'KONSUMSI_NABATI'=>$konsumsi_nabati,
				'KONSUMSI_SAYUR'=>$konsumsi_sayur,
				'KONSUMSI_BUAH'=>$konsumsi_buah,
				'KONSUMSI_MAKANAN_POKOK'=>$konsumsi_makanan_pokok,
				'KONSUMSI_CAMILAN'=>trim(@$fpost['txtkonsumsi_camilan']),
				'CARA_PEMASAKAN'=>trim(@$fpost['txtcara_pemasakan']),
				'FOOD_SUPLEMEN'=>trim(@$fpost['txtfood_suplemen']),
				'FOOD_ADDITIVE'=>trim(@$fpost['txtfood_additive']),
				'RIWAYAT_ALERGI'=>$riwayat_alergi,
				'KEBIASAAN_OLAHRAGA'=>trim(@$fpost['txtkebiasaan_olahraga']),
				'LAIN_LAIN'=>trim(@$fpost['txtlainlain']),
				'SOSIAL_EKONOMI'=>trim(@$fpost['txtsosial_ekonomi']),
				'DIAGNOSIS_GIZI'=>trim(@$fpost['txtdiag_gizi']),
				'TUJUAN_DIET'=>trim(@$fpost['txttujuan_diet']),
				'PRINSIP_DIET'=>trim(@$fpost['txtprinsip_diet']),
				'RENCANA_TERAPI'=>trim(@$fpost['txtrencana_terapi']),
				'JAWABAN_1'=>trim(@$fpost['seljawaban1']),
				'JAWABAN_2'=>trim(@$fpost['seljawaban2']),
				'JAWABAN_3'=>trim(@$fpost['seljawaban3']),
				'JAWABAN_4'=>trim(@$fpost['seljawaban4']),
				'JAWABAN_5'=>trim(@$fpost['seljawaban5']),
				'MATERI_KONSULTASI'=>trim(@$fpost['txtmateri_konsultasi']),
				'KODE_RM'=>trim(@$fpost['txtkode_rm'])
			);


			$this->db->transBegin();
			try{
			if (trim($id)=='') {
			$data_ins += array('JENIS_LAYANAN'=>@$fpost['txtjenis_layanan'],
			'JAM_MULAI'=>date_saveto_db($fpost['txttgl_periksa']),
			'TANGGAL'=>date_saveto_db($fpost['txttgl_periksa'],1),
			'CREATED_BY'=>session()->get('idp'),
			'CREATED_DATE'=>datenow(),
			'JAM_SELESAI'=>datenow()
			);


			//print_r($data_ins);
			//exit();
			$this->db->table('t_asuhan_gizi')->insert($data_ins);

			} else {

			/* print_r($data_ins);  print_r($data_ins_detail);
			exit();*/
			$data_ins += array('MOD_DATE'=>datenow());
			$this->db->table('t_asuhan_gizi')->where('ID', $id)->update($data_ins);
			}

			$this->db->transCommit();
			} catch(\Exception $e){
					$this->db->transRollback();
					return $e->getMessage();
			}

				session()->setFlashdata('message', 'Simpan Data Sukses');
				return redirect()->to(base_url('gizi/asuhan_gizi?idx='.$this->request->getPost('txtidxdaftar').'&idp='.$this->request->getPost('txtidxpasien').'&baru='.$this->request->getPost('baru').''));

		}

	}

	public function print_asuhan_gizi() {
		$data = array();
		return view($this->fview.'prints/print_asuhan_gizi',$data);
	}


	//s: edukasi pasien
	public function edukasi_pasien() {
		$data['menuid'] = $menuid = 251;
		$data['current'] = $current = 659;
		if(!$this->mapp->have_menu_access(session()->get('levelid'),$current)){
			return redirect()->to(''.base_url('warning/alert/2').'');
		}
		$data['menunav'] = $this->lapp->menu_navigation($menuid);
		$data['content_title'] = 'Catatan Edukasi Pasien Terintegrasi';
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$get_baru =  ($this->request->getGet('baru') OR trim($this->request->getGet('baru'))!='')?$this->request->getGet('baru'):'0';
		$data['add_js'] = 'add_qstring(\'idx='.trim($this->request->getGet('idx')).'&idp='.trim($this->request->getGet('idp')).'&baru='.trim($get_baru).'\');';
		return view($this->fview.'edukasi_pasien_view',$data);
	}

	public function save_edukasi() {
		if ($this->request->getPost('save')) {

			include (APPPATH."Views/rajal/forms/inc.post_insert_edukasi.php");
			session()->setFlashdata('message', 'Simpan Data Sukses');
			return redirect()->to(base_url('gizi/edukasi_pasien?idx='.$this->request->getPost('txtidxdaftar').'&idp='.$this->request->getPost('txtidxpasien').'&baru='.$this->request->getPost('baru').''));

		}

	}

	public function print_edukasi() {
		$data = array();
		return view('rajal/prints/print_edukasi',$data);
	}

	public function form_edukasi_detail($id,$idkamar) {
		$data = array();
		$data['IDT'] = enc_dec(2,$id);
		$data['idkamar'] =$idkamar;
		$data['content_title'] = 'Catatan Edukasi Pasien Terintegrasi';
		return view('rajal/forms/edukasi',$data);
	}

	public function save_edukasi_detail() {
		if ($this->request->getPost('save')) {
			include (APPPATH."Views/rajal/forms/inc.post_insert_edukasi_detail.php");
		}
	}

	public function edukasi_detail_del() {
		//$data = array();
		$id = enc_dec(2, $this->request->getPost('kode'));
		$this->mrajal->edukasi_detail_del($id);
	}



		//s: order diet
	public function listorderdiet()
	{
		$menuid = 355;
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		if (!$this->mapp->have_menu_access(session()->get('levelid'), $menuid)) {
			return redirect()->to(base_url('warning/alert/2'));
		}

		$data['content_title'] = 'Order Diet';
		$data['menunav'] =  $this->lapp->menu_navigation(251);
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['main_content'] = '';
		$data['add_js'] = '';

        return view($this->fview.'orderdiet_view',$data);
	}

	public function get_listorderdiet() {
		$data = array();
		$data['listorderdiet'] = $this->mgizi->_dt_query_listorderdiet();
		return $data['listorderdiet'];
	}

	public function print_makanan_diet() {
		$data['print_type'] = $this->request->getGet('print') ?: 'f4';
		return view($this->fview.'prints/print_makanan_diet',$data);
	}

	public function print_stiker_diet() {
		$data['print_type'] = 'stiker';
		return view($this->fview.'prints/print_stiker_diet',$data);
	}

	// update diet & bentuk makan (edit/reject)
	public function update_diet() {
		if ($this->request->getPost()) {
			$id       = $this->request->getPost('id');
			$diet     = $this->request->getPost('diet');
			$bentuk   = $this->request->getPost('bentuk_makan');
			$catatan  = $this->request->getPost('catatan');
			$edit_by  = session()->get('idp');

			if ($id) {
				$builder = $this->db->table('t_diet_khusus');
				$builder->where('ID', $id);
				$builder->update([
					'DIET'         => $diet,
					'BENTUK_MAKAN' => $bentuk,
					'CATATAN_EDIT' => $catatan,
					'EDIT_BY'      => $edit_by,
					'EDIT_DATE'    => date('Y-m-d H:i:s'),
				]);
				return $this->response->setJSON(['status'=>'ok']);
			}
		}
		return $this->response->setJSON(['status'=>'error']);
	}
//e: order diet




}
