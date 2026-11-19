<?php
/* controller for Antrian by irfani@gmail.com on 23 Maret 2023*/

namespace App\Controllers;

use App\Models\Mdt_antrian;
use Pusher\Pusher;

class Antrean extends SimrsController
{
	protected $db;
	public function __construct()
	{
		$this->db = db_connect('dbantrian');
		$this->vfolder = 'antrian/';
	}

	public function index()
	{
		return redirect()->to('/rekammedis/laporaninternal');
	}

	public function laporaninternal()
	{
		$menuid = 357;
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		if (!$this->mapp->have_menu_access(session()->get('levelid'), $menuid)) {
			return redirect()->to(base_url('warning/alert/2'));
		}

		$data['content_title'] = 'Laporan Internal';
		$data['menunav'] =  $this->lapp->menu_navigation(208);
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['main_content'] = '';
		$data['add_js'] = '';

		return view($this->vfolder . 'lapinternal_view', $data);
	}

	public function laporaneksternal()
	{
		$menuid = 358;
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		if (!$this->mapp->have_menu_access(session()->get('levelid'), $menuid)) {
			return redirect()->to(base_url('warning/alert/2'));
		}

		$data['content_title'] = 'Laporan Eksternal';
		$data['menunav'] =  $this->lapp->menu_navigation(208);
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['main_content'] = '';
		$data['add_js'] = '';

		return view($this->vfolder . 'lapeksternal_view', $data);
	}

	public function reg_panggil()
	{

		$this->db = db_connect('dbantrian');


		$this->mdt = new Mdt_antrian();
		$table = 'loket_register';
		$join_antrian = 'antrian_register';
		$lists = $this->mdt->panggilan_get($table, $join_antrian);

		$menuid = 368;
		$data['content_title'] = 'Panggil Antrian Pendaftaran';
		$data['menunav'] =  $this->lapp->menu_navigation(365);
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['main_content'] = '';
		$data['add_js'] = '';
		$data['lists'] = $lists;

		return view($this->vfolder . 'reg_panggil', $data);
	}

	public function klinik_panggil()
	{
		$this->db = db_connect('dbantrian');


		$this->mdt = new Mdt_antrian();
		$table = 'loket_klinik';
		$join_antrian = 'antrian_klinik';
		$lists = $this->mdt->panggilan_get($table, $join_antrian);

		$menuid = 368;
		$data['content_title'] = 'Panggil Antrian Klinik';
		$data['menunav'] =  $this->lapp->menu_navigation(365);
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['main_content'] = '';
		$data['add_js'] = '';
		$data['lists'] = $lists;

		return view($this->vfolder . 'klinik_panggil', $data);
	}

	public function farmasi_panggil()
	{
		$this->db = db_connect('dbantrian');


		$this->mdt = new Mdt_antrian();
		$table = 'loket_farmasi';
		$join_antrian = 'antrian_farmasi';
		$lists = $this->mdt->panggilan_get($table, $join_antrian);

		$menuid = 368;
		$data['content_title'] = 'Panggil Antrian Farmasi';
		$data['menunav'] =  $this->lapp->menu_navigation(365);
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['main_content'] = '';
		$data['add_js'] = '';
		$data['lists'] = $lists;

		return view($this->vfolder . 'farmasi_panggil', $data);
	}

	public function update_panggilan_register()
	{
		$loket_id = $this->request->getVar('loket_id');
		$nomor_antrian = $this->request->getVar('antrian');

		$this->db = db_connect('dbantrian');
		if ($this->db->table('antrian_register')->where('ID_LOKET', $loket_id)->where('NOMOR_ANTRIAN', $nomor_antrian)->update(['STATUS' => 'terpanggil'])) {
			$data = $this->db->table('antrian_register')->where('ID_LOKET', $loket_id)->where('STATUS', 'terpanggil')->where('DATE(CREATEDDATE)', date('Y-m-d'))->get()->getRowArray();
			$dataPusher = [
				'id' => $loket_id,
				'loket' => 'Loket ' . $loket_id,
				'nomor' => $nomor_antrian
			];
			$this->pusher($dataPusher, 'my-channel');
			$antrian = $this->db->table('antrian_register')->where('ID_LOKET', $loket_id)->where('DATE(CREATEDDATE)', date('Y-m-d'))->where('STATUS', 'belum')->get()->getRowArray();
			return json_encode(['status' => true, 'message' => 'Berhasil update status antrian regular', 'data' => $antrian]);
		}
	}

	public function update_panggilan_klinik()
	{
		$loket_id = $this->request->getVar('loket_id');
		$nomor_antrian = $this->request->getVar('antrian');

		$this->db = db_connect('dbantrian');
		if ($this->db->table('antrian_klinik')->where('ID_LOKET', $loket_id)->where('NOMOR_ANTRIAN', $nomor_antrian)->update(['STATUS' => 'terpanggil'])) {
			$data = $this->db->table('antrian_klinik')->where('ID_LOKET', $loket_id)->where('STATUS', 'terpanggil')->where('DATE(CREATEDDATE)', date('Y-m-d'))->get()->getRowArray();
			$dataPusher = [
				'id' => $loket_id,
				'loket' => 'Loket ' . $loket_id,
				'nomor' => $nomor_antrian
			];
			$this->pusher($dataPusher, 'display-klinik');
			$antrian = $this->db->table('antrian_klinik')->where('ID_LOKET', $loket_id)->where('DATE(CREATEDDATE)', date('Y-m-d'))->where('STATUS', 'belum')->get()->getRowArray();
			return json_encode(['status' => true, 'message' => 'Berhasil update status antrian regular', 'data' => $antrian]);
		}
	}

	public function update_panggilan_farmasi()
	{
		$loket_id = $this->request->getVar('loket_id');
		$nomor_antrian = $this->request->getVar('antrian');

		$this->db = db_connect('dbantrian');
		if ($this->db->table('antrian_farmasi')->where('ID_LOKET', $loket_id)->where('NOMOR_ANTRIAN', $nomor_antrian)->update(['STATUS' => 'terpanggil'])) {
			$data = $this->db->table('antrian_farmasi')->where('ID_LOKET', $loket_id)->where('STATUS', 'terpanggil')->where('DATE(CREATEDDATE)', date('Y-m-d'))->get()->getRowArray();
			$dataPusher = [
				'id' => $loket_id,
				'loket' => 'Loket ' . $loket_id,
				'nomor' => $nomor_antrian
			];
			$this->pusher($dataPusher, 'display-farmasi');
			$antrian = $this->db->table('antrian_farmasi')->where('ID_LOKET', $loket_id)->where('DATE(CREATEDDATE)', date('Y-m-d'))->where('STATUS', 'belum')->get()->getRowArray();
			return json_encode(['status' => true, 'message' => 'Berhasil update status antrian regular', 'data' => $antrian]);
		}
	}

	public function reg_display()
	{
		$this->db = db_connect('dbantrian');
		$this->mdt = new Mdt_antrian();
		$table = 'loket_register';
		$join_antrian = 'antrian_register';
		$lists = $this->mdt->display_get($table, $join_antrian);

		$setting_req = $this->db->table('setting_register')->where('STATUSID', 1)->get()->getRowArray();

		$menuid = 369;
		$data['content_title'] = 'Display Antrian Pendaftaran';
		$data['menunav'] =  $this->lapp->menu_navigation(365);
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['main_content'] = '';
		$data['add_js'] = '';
		$data['loket'] = $lists;
		$data['setting'] = [
			'id' => $setting_req['ID'],
			'link' => $setting_req['SOURCE_VIDEO']
		];

		return view($this->vfolder . 'reg_display', $data);
	}

	public function klinik_display()
	{
		$this->db = db_connect('dbantrian');
		$this->mdt = new Mdt_antrian();
		$table = 'loket_klinik';
		$join_antrian = 'antrian_klinik';
		$lists = $this->mdt->display_get($table, $join_antrian);

		$setting_req = $this->db->table('setting_klinik')->where('STATUSID', 1)->get()->getRowArray();

		$menuid = 369;
		$data['content_title'] = 'Display Antrian Klinik';
		$data['menunav'] =  $this->lapp->menu_navigation(365);
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['main_content'] = '';
		$data['add_js'] = '';
		$data['loket'] = $lists;
		$data['setting'] = [
			'id' => $setting_req['ID'],
			'link' => $setting_req['SOURCE_VIDEO']
		];

		return view($this->vfolder . 'klinik_display', $data);
	}

	public function farmasi_display()
	{
		$this->db = db_connect('dbantrian');
		$this->mdt = new Mdt_antrian();
		$table = 'loket_farmasi';
		$join_antrian = 'antrian_farmasi';
		$lists = $this->mdt->display_get($table, $join_antrian);

		$setting_req = $this->db->table('setting_register')->where('STATUSID', 1)->get()->getRowArray();

		$menuid = 369;
		$data['content_title'] = 'Display Antrian Farmasi';
		$data['menunav'] =  $this->lapp->menu_navigation(365);
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['main_content'] = '';
		$data['add_js'] = '';
		$data['loket'] = $lists;
		$data['setting'] = [
			'id' => $setting_req['ID'],
			'link' => $setting_req['SOURCE_VIDEO']
		];

		return view($this->vfolder . 'farmasi_display', $data);
	}

	public function pusher($data, $channel)
	{
		$options = array(
			'cluster' => 'ap1',
			'useTLS' => true
		);
		$pusher = new Pusher(
			'c2177a77519fbd07a547',
			'10d5ab8d1634f7b04e0c',
			'1806291',
			$options
		);

		$pusher->trigger('my-channel', 'my-event', $data);
	}

	public function reg_setting_loket()
	{
		$menuid = 370;
		$data['content_title'] = 'Setting Loket Pendaftaran';
		$data['menunav'] =  $this->lapp->menu_navigation(365);
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['add_js'] = '';
		$data['add_js'] .= $this->lapp->js_dt_set('antrian/loket_regular_getdata', 1);
		$data['add_js'] .= $this->lapp->js_dt_del(base_url('master/profesi_del'));
		$data['add_js'] .= $this->lapp->js_post_validasi(base_url('antrian/save_loket_reg'));
		return view($this->vfolder . 'req_setting_loket', $data);
	}

	public function reg_setting()
	{
		$menuid = 370;
		$data['content_title'] = 'Setting Antrian Pendaftaran';
		$data['menunav'] =  $this->lapp->menu_navigation(365);
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['add_js'] = '';
		$data['add_js'] .= $this->lapp->js_dt_set('antrian/setting_regular_getdata', 1);
		$data['add_js'] .= $this->lapp->js_dt_del(base_url('master/profesi_del'));
		$data['add_js'] .= $this->lapp->js_post_validasi(base_url('antrian/save_setting_register'));
		return view($this->vfolder . 'req_setting', $data);
	}

	public function klinik_setting()
	{
		$menuid = 370;
		$data['content_title'] = 'Setting Antrian Klinik';
		$data['menunav'] =  $this->lapp->menu_navigation(365);
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['add_js'] = '';
		$data['add_js'] .= $this->lapp->js_dt_set('antrian/setting_klinik_getdata', 1);
		$data['add_js'] .= $this->lapp->js_dt_del(base_url('master/profesi_del'));
		$data['add_js'] .= $this->lapp->js_post_validasi(base_url('antrian/save_setting_klinik'));
		return view($this->vfolder . 'klinik_setting', $data);
	}

	public function klinik_setting_loket()
	{
		$menuid = 370;
		$data['content_title'] = 'Setting Antrian Klinik';
		$data['menunav'] =  $this->lapp->menu_navigation(365);
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['add_js'] = '';
		$data['add_js'] .= $this->lapp->js_dt_set('antrian/loket_klinik_getdata', 1);
		$data['add_js'] .= $this->lapp->js_dt_del(base_url('master/profesi_del'));
		$data['add_js'] .= $this->lapp->js_post_validasi(base_url('antrian/save_loket_klinik'));
		return view($this->vfolder . 'klinik_setting_loket', $data);
	}

	public function farmasi_setting()
	{
		$menuid = 370;
		$data['content_title'] = 'Setting Antrian Farmasi';
		$data['menunav'] =  $this->lapp->menu_navigation(365);
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['add_js'] = '';
		$data['add_js'] .= $this->lapp->js_dt_set('antrian/setting_farmasi_getdata', 1);
		$data['add_js'] .= $this->lapp->js_dt_del(base_url('master/profesi_del'));
		$data['add_js'] .= $this->lapp->js_post_validasi(base_url('antrian/save_farmasi_setting'));
		return view($this->vfolder . 'farmasi_setting', $data);
	}

	public function farmasi_setting_loket()
	{
		$menuid = 370;
		$data['content_title'] = 'Setting Antrian Farmasi';
		$data['menunav'] =  $this->lapp->menu_navigation(365);
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['add_js'] = '';
		$data['add_js'] .= $this->lapp->js_dt_set('antrian/loket_farmasi_getdata', 1);
		$data['add_js'] .= $this->lapp->js_dt_del(base_url('master/profesi_del'));
		$data['add_js'] .= $this->lapp->js_post_validasi(base_url('antrian/save_farmasi_reg'));
		return view($this->vfolder . 'farmasi_setting_loket', $data);
	}

	public function loket_regular_getdata()
	{
		$this->mdt = new Mdt_antrian();
		$tbl = "loket_register";
		$column_order = ['ID',  'NAME', 'TYPE'];
		$column_search = ['NAME', 'TYPE'];
		$order = ['NAME' => 'asc'];
		$addwhere = ['STATUSID' => '1'];
		if ($this->request->getPost()) {
			$lists = $this->mdt->get_dt($tbl, $column_search, $column_order, $order, $addwhere);
			$data = [];
			$no = $this->request->getPost("start");
			foreach ($lists as $arow) {
				$no++;
				$row = [];
				$row[0] = $no;
				$row[1] = $arow->NAME;
				$row[2] = $arow->TYPE;
				$btn_act = '<a href="?mod=edit&id=' . enc_dec(1, $arow->ID) . '" id="btnedit" class="btn btn-info btn-xs"><i class="fa fa-edit"></i></a> 
				  <a href="#" id="btndel" kode="' . enc_dec(1, $arow->ID) . '" class="btn btn-danger btn-xs"><i class="fa fa-times"></i></a> ';
				$row[3] = $btn_act;
				$data[] = $row;
			}
			$output = [
				"draw" => $this->request->getPost('draw'),
				"recordsTotal" => $this->mdt->count_all($tbl, $addwhere),
				"recordsFiltered" => $this->mdt->count_filtered($tbl, $column_search, $column_order, $order, $addwhere),
				"data" => $data
			];
			echo json_encode($output);
		}
	}

	public function setting_regular_getdata()
	{
		$this->mdt = new Mdt_antrian();
		$tbl = "setting_register";
		$column_order = ['ID',  'SOURCE_VIDEO'];
		$column_search = ['SOURCE_VIDEO'];
		$order = ['SOURCE_VIDEO' => 'asc'];
		$addwhere = ['STATUSID' => '1'];
		if ($this->request->getPost()) {
			$lists = $this->mdt->get_dt($tbl, $column_search, $column_order, $order, $addwhere);
			$data = [];
			$no = $this->request->getPost("start");
			foreach ($lists as $arow) {
				$no++;
				$row = [];
				$row[0] = $no;
				$row[1] = $arow->SOURCE_VIDEO;
				$btn_act = '<a href="?mod=edit&id=' . enc_dec(1, $arow->ID) . '" id="btnedit" class="btn btn-info btn-xs"><i class="fa fa-edit"></i></a> 
				  <a href="#" id="btndel" kode="' . enc_dec(1, $arow->ID) . '" class="btn btn-danger btn-xs"><i class="fa fa-times"></i></a> ';
				$row[2] = $btn_act;
				$data[] = $row;
			}
			$output = [
				"draw" => $this->request->getPost('draw'),
				"recordsTotal" => $this->mdt->count_all($tbl, $addwhere),
				"recordsFiltered" => $this->mdt->count_filtered($tbl, $column_search, $column_order, $order, $addwhere),
				"data" => $data
			];
			echo json_encode($output);
		}
	}

	public function setting_farmasi_getdata()
	{
		$this->mdt = new Mdt_antrian();
		$tbl = "setting_farmasi";
		$column_order = ['ID',  'SOURCE_VIDEO'];
		$column_search = ['SOURCE_VIDEO'];
		$order = ['SOURCE_VIDEO' => 'asc'];
		$addwhere = ['STATUSID' => '1'];
		if ($this->request->getPost()) {
			$lists = $this->mdt->get_dt($tbl, $column_search, $column_order, $order, $addwhere);
			$data = [];
			$no = $this->request->getPost("start");
			foreach ($lists as $arow) {
				$no++;
				$row = [];
				$row[0] = $no;
				$row[1] = $arow->SOURCE_VIDEO;
				$btn_act = '<a href="?mod=edit&id=' . enc_dec(1, $arow->ID) . '" id="btnedit" class="btn btn-info btn-xs"><i class="fa fa-edit"></i></a> 
				  <a href="#" id="btndel" kode="' . enc_dec(1, $arow->ID) . '" class="btn btn-danger btn-xs"><i class="fa fa-times"></i></a> ';
				$row[2] = $btn_act;
				$data[] = $row;
			}
			$output = [
				"draw" => $this->request->getPost('draw'),
				"recordsTotal" => $this->mdt->count_all($tbl, $addwhere),
				"recordsFiltered" => $this->mdt->count_filtered($tbl, $column_search, $column_order, $order, $addwhere),
				"data" => $data
			];
			echo json_encode($output);
		}
	}

	public function setting_klinik_getdata()
	{
		$this->mdt = new Mdt_antrian();
		$tbl = "setting_klinik";
		$column_order = ['ID',  'SOURCE_VIDEO'];
		$column_search = ['SOURCE_VIDEO'];
		$order = ['SOURCE_VIDEO' => 'asc'];
		$addwhere = ['STATUSID' => '1'];
		if ($this->request->getPost()) {
			$lists = $this->mdt->get_dt($tbl, $column_search, $column_order, $order, $addwhere);
			$data = [];
			$no = $this->request->getPost("start");
			foreach ($lists as $arow) {
				$no++;
				$row = [];
				$row[0] = $no;
				$row[1] = $arow->SOURCE_VIDEO;
				$btn_act = '<a href="?mod=edit&id=' . enc_dec(1, $arow->ID) . '" id="btnedit" class="btn btn-info btn-xs"><i class="fa fa-edit"></i></a> 
				  <a href="#" id="btndel" kode="' . enc_dec(1, $arow->ID) . '" class="btn btn-danger btn-xs"><i class="fa fa-times"></i></a> ';
				$row[2] = $btn_act;
				$data[] = $row;
			}
			$output = [
				"draw" => $this->request->getPost('draw'),
				"recordsTotal" => $this->mdt->count_all($tbl, $addwhere),
				"recordsFiltered" => $this->mdt->count_filtered($tbl, $column_search, $column_order, $order, $addwhere),
				"data" => $data
			];
			echo json_encode($output);
		}
	}


	public function loket_klinik_getdata()
	{
		$this->mdt = new Mdt_antrian();
		$tbl = "loket_klinik";
		$column_order = ['ID',  'NAME', 'TYPE'];
		$column_search = ['NAME', 'TYPE'];
		$order = ['NAME' => 'asc'];
		$addwhere = ['STATUSID' => '1'];
		if ($this->request->getPost()) {
			$lists = $this->mdt->get_dt($tbl, $column_search, $column_order, $order, $addwhere);
			$data = [];
			$no = $this->request->getPost("start");
			foreach ($lists as $arow) {
				$no++;
				$row = [];
				$row[0] = $no;
				$row[1] = $arow->NAME;
				$row[2] = $arow->TYPE;
				$btn_act = '<a href="?mod=edit&id=' . enc_dec(1, $arow->ID) . '" id="btnedit" class="btn btn-info btn-xs"><i class="fa fa-edit"></i></a> 
				  <a href="#" id="btndel" kode="' . enc_dec(1, $arow->ID) . '" class="btn btn-danger btn-xs"><i class="fa fa-times"></i></a> ';
				$row[3] = $btn_act;
				$data[] = $row;
			}
			$output = [
				"draw" => $this->request->getPost('draw'),
				"recordsTotal" => $this->mdt->count_all($tbl, $addwhere),
				"recordsFiltered" => $this->mdt->count_filtered($tbl, $column_search, $column_order, $order, $addwhere),
				"data" => $data
			];
			echo json_encode($output);
		}
	}

	public function loket_farmasi_getdata()
	{
		$this->mdt = new Mdt_antrian();
		$tbl = "loket_farmasi";
		$column_order = ['ID',  'NAME', 'TYPE'];
		$column_search = ['NAME'];
		$order = ['NAME' => 'asc'];
		$addwhere = ['STATUSID' => '1'];
		if ($this->request->getPost()) {
			$lists = $this->mdt->get_dt($tbl, $column_search, $column_order, $order, $addwhere);
			$data = [];
			$no = $this->request->getPost("start");
			foreach ($lists as $arow) {
				$no++;
				$row = [];
				$row[0] = $no;
				$row[1] = $arow->NAME;
				$row[2] = $arow->TYPE;
				$btn_act = '<a href="?mod=edit&id=' . enc_dec(1, $arow->ID) . '" id="btnedit" class="btn btn-info btn-xs"><i class="fa fa-edit"></i></a> 
				  <a href="#" id="btndel" kode="' . enc_dec(1, $arow->ID) . '" class="btn btn-danger btn-xs"><i class="fa fa-times"></i></a> ';
				$row[3] = $btn_act;
				$data[] = $row;
			}
			$output = [
				"draw" => $this->request->getPost('draw'),
				"recordsTotal" => $this->mdt->count_all($tbl, $addwhere),
				"recordsFiltered" => $this->mdt->count_filtered($tbl, $column_search, $column_order, $order, $addwhere),
				"data" => $data
			];
			echo json_encode($output);
		}
	}

	public function save_loket_reg()
	{
		$table = 'loket_register';
		if ($this->request->getPost('save')) {
			$this->mdt = new Mdt_antrian();
			$id = trim($this->request->getPost('txtID'));
			if ($id != '') {
				$this->mdt->loket_upd($table, $id);
			} else {
				$this->mdt->loket_insert($table);
			}
		}
	}

	public function save_setting_register()
	{
		$table = 'setting_register';
		if ($this->request->getPost('save')) {
			$this->mdt = new Mdt_antrian();
			$id = trim($this->request->getPost('txtID'));
			if ($id != '') {
				$this->mdt->setting_upd($table, $id);
			} else {
				$this->mdt->setting_insert($table);
			}
		}
	}

	public function save_setting_klinik()
	{
		$table = 'setting_klinik';
		if ($this->request->getPost('save')) {
			$this->mdt = new Mdt_antrian();
			$id = trim($this->request->getPost('txtID'));
			if ($id != '') {
				$this->mdt->setting_upd($table, $id);
			} else {
				$this->mdt->setting_insert($table);
			}
		}
	}

	public function save_farmasi_setting()
	{
		$table = 'setting_farmasi';
		if ($this->request->getPost('save')) {
			$this->mdt = new Mdt_antrian();
			$id = trim($this->request->getPost('txtID'));
			if ($id != '') {
				$this->mdt->setting_upd($table, $id);
			} else {
				$this->mdt->setting_insert($table);
			}
		}
	}

	public function save_loket_klinik()
	{
		$table = 'loket_klinik';
		if ($this->request->getPost('save')) {
			$this->mdt = new Mdt_antrian();
			$id = trim($this->request->getPost('txtID'));
			if ($id != '') {
				$this->mdt->loket_upd($table, $id);
			} else {
				$this->mdt->loket_insert($table);
			}
		}
	}

	public function save_farmasi_reg()
	{
		$table = 'loket_farmasi';
		if ($this->request->getPost('save')) {
			$this->mdt = new Mdt_antrian();
			$id = trim($this->request->getPost('txtID'));
			if ($id != '') {
				$this->mdt->loket_upd($table, $id);
			} else {
				$this->mdt->loket_insert($table);
			}
		}
	}

	public function reg_ambiltiket()
	{
		$this->db = db_connect('dbantrian');
		$this->mdt = new Mdt_antrian();
		$table = 'loket_register';
		$join_antrian = 'antrian_register';
		$lists = $this->mdt->get_loket($table, $join_antrian);

		$menuid = 369;
		$data['content_title'] = '';
		$data['menunav'] =  $this->lapp->menu_navigation(365);
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['main_content'] = '';
		$data['add_js'] = '';
		$data['loket'] = $lists;


		return view($this->vfolder . 'ambiltiket/regular', $data);
	}

	public function farmasi_ambiltiket()
	{
		$this->db = db_connect('dbantrian');
		$this->mdt = new Mdt_antrian();
		$table = 'loket_farmasi';
		$join_antrian = 'antrian_farmasi';
		$lists = $this->mdt->get_loket($table, $join_antrian);

		$menuid = 369;
		$data['content_title'] = '';
		$data['menunav'] =  $this->lapp->menu_navigation(365);
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['main_content'] = '';
		$data['add_js'] = '';
		$data['loket'] = $lists;


		return view($this->vfolder . 'ambiltiket/farmasi', $data);
	}

	public function print_antrian()
	{
		$antrian_id = $this->request->getVar('antrian_id');
		$table = 'antrian_register';
		$join = 'loket_register';
		$this->mdt = new Mdt_antrian();
		$get = $this->mdt->antrian_get($table, $join, $antrian_id);

		$data['antrian'] = $get;
		return view($this->vfolder . '/print/antrian', $data);
	}

	public function create_antrian_regular()
	{
		$table = 'antrian_register';
		$this->mdt = new Mdt_antrian();

		try {
			$antirian_id = $this->mdt->antrian_insert($table);
			return json_encode(['status' => true, 'message' => 'Antrian Berhasil dibuat', 'antrian_id' => $antirian_id]);
		} catch (\Throwable $th) {
			throw $th;
		}
	}
}
