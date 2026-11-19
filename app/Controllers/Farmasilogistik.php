<?php
/* controller for Farmasi & Logistik by irfani@gmail.com on 19 Juli 2021*/

namespace App\Controllers;

use App\Helpers\BpjsHelper;
use App\Libraries\Lsimrs;
use App\Libraries\Lsocket;
use App\Models\Mfarmasi;
use App\Models\Mdt_farmasi;
use App\Models\Mdt_antrian;
use CodeIgniter\HTTP\ResponseInterface;
use App\Libraries\Lfarmasi;
use App\Traits\MaintenanceTrait;

class Farmasilogistik extends SimrsController
{
	use MaintenanceTrait;
	protected bool $isMaintenance = false;
	protected ?string $maintenanceModule = 'Farmasi';
	protected ?string $maintenanceMessage = 'Modul Farmasi saat ini sedang dalam proses pemeliharaan sistem, pembaruan database, dan sinkronisasi stok. Silakan coba beberapa saat lagi.';
	protected ?string $maintenanceEstimatedTime = '15 - 30 Menit';

	private const FARMASI_MENU_ID = 84;

	protected $db, $mfarmasi, $helper, $vfolder, $dbfarmasi, $lib, $request, $mantrean, $dbantrian, $mdt, $libf;
	public function __construct()
	{
		$this->dbfarmasi = db_connect('dbfarmasi');
		$this->dbantrian = db_connect('dbantrian');
		$this->mfarmasi = new Mfarmasi();
		$this->helper = new BpjsHelper();
		$this->lib = new Lsimrs();
		$this->vfolder = 'farmasi/';
		$this->request = \Config\Services::request();
		$this->mantrean = new Mdt_antrian();
		$this->db = db_connect();
		$this->mdt = new Mdt_farmasi();
		$this->libf = new Lfarmasi();
	}

	public function index()
	{
		return redirect()->to('/farmasilogistik/jenisbarang');
	}

	public function master()
	{
		return redirect()->to('/farmasilogistik/jenisbarang');
	}

	//s : Kategori Barang
	public function kategoribarang()
	{
		$menuid = 341;
		if (!$this->isLoggedIn()) {
			return redirect()->to('/login');
		}

		if (!$this->hasMenuAccess($menuid)) {
			return redirect()->to(base_url('warning/alert/2'));
		}

		$data['content_title'] = 'Kategori Barang';
		$data['menunav'] = $this->lapp->menu_navigation(self::FARMASI_MENU_ID);
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['main_content'] = '';
		$data['add_js'] = '';
		$data['add_js'] .= $this->lapp->js_dt_set('farmasilogistik/kategoribarang_getdata', 3);
		$data['add_js'] .= $this->lapp->js_dt_del(base_url('farmasilogistik/kategoribarang_del'));
		$data['add_js'] .= $this->lapp->js_post_validasi(base_url('farmasilogistik/kategoribarang_save'));

		return view($this->vfolder . 'kategori_barang_view', $data);
	}
	public function kategoribarang_getdata()
	{
		$tbl = "f_kategori_barang";
		$column_order = ['ID', 'NAMA', 'SINGKATAN', 'STATUSID'];
		$column_search = ['NAMA', 'SINGKATAN'];
		$order = ['NAMA' => 'asc'];
		$addwhere = [];
		if ($this->request->getPost()) {
			$lists = $this->mdt->get_dt($tbl, $column_search, $column_order, $order, $addwhere);
			$data = [];
			$no = $this->request->getPost("start");
			foreach ($lists as $arow) {
				$no++;
				$row = [];
				$row[0] = $no;
				$row[1] = $arow->NAMA;
				$row[2] = $arow->SINGKATAN;
				$row[3] = $arow->STATUSID == '1' ? 'Aktif' : 'Tidak Aktif';
				$btn_act = '<a href="?mod=edit&id=' . enc_dec(1, $arow->ID) . '" id="btnedit" class="btn btn-info btn-xs"><i class="fa fa-edit"></i></a> 
				  <a href="#" id="btndel" kode="' . enc_dec(1, $arow->ID) . '" class="btn btn-danger btn-xs"><i class="fa fa-times"></i></a> ';
				$row[4] = $btn_act;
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
	public function kategoribarang_save()
	{
		if ($this->request->getPost('save')) {
			$id = trim($this->request->getPost('txtID'));
			if ($id != '') {
				$this->mfarmasi->kategoribarang_upd($id);
			} else {
				$this->mfarmasi->kategoribarang_insert();
			}
		}
	}
	public function kategoribarang_del()
	{
		$id = enc_dec(2, $this->request->getPost('kode'));
		$this->mfarmasi->kategoribarang_del($id);
	}
	//e : Kategori Barang

	//s : Golongan Obat
	public function golonganobat()
	{
		$menuid = 669;
		if (!$this->isLoggedIn()) {
			return redirect()->to('/login');
		}

		if (!$this->hasMenuAccess($menuid)) {
			return redirect()->to(base_url('warning/alert/2'));
		}

		$data['content_title'] = 'Golongan Obat';
		$data['menunav'] = $this->lapp->menu_navigation(self::FARMASI_MENU_ID);
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['main_content'] = '';
		$data['add_js'] = '';
		$data['add_js'] .= $this->lapp->js_dt_set('farmasilogistik/golonganobat_getdata', 3);
		$data['add_js'] .= $this->lapp->js_dt_del(base_url('farmasilogistik/golonganobat_del'));
		$data['add_js'] .= $this->lapp->js_post_validasi(base_url('farmasilogistik/golonganobat_save'));

		return view($this->vfolder . 'golongan_obat_view', $data);
	}
	public function golonganobat_getdata()
	{
		$tbl = "f_golongan_obat";
		$column_order = ['ID', 'NAMA_GOLONGAN', 'DESKRIPSI', 'STATUSID'];
		$column_search = ['NAMA_GOLONGAN', 'DESKRIPSI'];
		$order = ['NAMA_GOLONGAN' => 'asc'];
		$addwhere = [];
		if ($this->request->getPost()) {
			$lists = $this->mdt->get_dt($tbl, $column_search, $column_order, $order, $addwhere);
			$data = [];
			$no = $this->request->getPost("start");
			foreach ($lists as $arow) {
				$no++;
				$row = [];
				$row[0] = $no;
				$row[1] = $arow->NAMA_GOLONGAN;
				$row[2] = $arow->DESKRIPSI;
				$row[3] = $arow->STATUSID == '1' ? 'Aktif' : 'Tidak Aktif';
				$btn_act = '<a href="?mod=edit&id=' . enc_dec(1, $arow->ID) . '" id="btnedit" class="btn btn-info btn-xs"><i class="fa fa-edit"></i></a> 
				  <a href="#" id="btndel" kode="' . enc_dec(1, $arow->ID) . '" class="btn btn-danger btn-xs"><i class="fa fa-times"></i></a> ';
				$row[4] = $btn_act;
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
	public function golonganobat_save()
	{
		if ($this->request->getPost('save')) {
			$id = trim($this->request->getPost('txtID'));
			if ($id != '') {
				$this->mfarmasi->golonganobat_upd($id);
			} else {
				$this->mfarmasi->golonganobat_insert();
			}
		}
	}
	public function golonganobat_del()
	{
		$id = enc_dec(2, $this->request->getPost('kode'));
		$this->mfarmasi->golonganobat_del($id);
	}
	//e : Golongan Obat

	//s : Produsen Obat
	public function produsenobat()
	{
		$menuid = 585;
		if (!$this->isLoggedIn()) {
			return redirect()->to('/login');
		}

		if (!$this->hasMenuAccess($menuid)) {
			return redirect()->to(base_url('warning/alert/2'));
		}

		$data['content_title'] = 'Produsen Obat';
		$data['menunav'] = $this->lapp->menu_navigation(self::FARMASI_MENU_ID);
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['main_content'] = '';
		$data['add_js'] = '';
		$data['add_js'] .= $this->lapp->js_dt_set('farmasilogistik/produsenobat_getdata', 3);
		$data['add_js'] .= $this->lapp->js_dt_del(base_url('farmasilogistik/produsenobat_del'));
		$data['add_js'] .= $this->lapp->js_post_validasi(base_url('farmasilogistik/produsenobat_save'));

		return view($this->vfolder . 'produsen_obat_view', $data);
	}
	public function produsenobat_getdata()
	{
		$tbl = "f_produsen";
		$column_order = ['ID', 'NAMA_PRODUSEN', 'PT', 'STATUSID'];
		$column_search = ['NAMA_PRODUSEN', 'PT'];
		$order = ['NAMA_PRODUSEN' => 'asc'];
		$addwhere = ['STATUSID' => '1'];
		if ($this->request->getPost()) {
			$lists = $this->mdt->get_dt($tbl, $column_search, $column_order, $order, $addwhere);
			$data = [];
			$no = $this->request->getPost("start");
			foreach ($lists as $arow) {
				$no++;
				$row = [];
				$row[0] = $no;
				$row[1] = $arow->NAMA_PRODUSEN;
				$row[2] = $arow->PT;
				$row[3] = $arow->STATUSID == '1' ? 'Aktif' : 'Tidak Aktif';
				$btn_act = '<a href="?mod=edit&id=' . enc_dec(1, $arow->ID) . '" id="btnedit" class="btn btn-info btn-xs"><i class="fa fa-edit"></i></a> 
				  <a href="#" id="btndel" kode="' . enc_dec(1, $arow->ID) . '" class="btn btn-danger btn-xs"><i class="fa fa-times"></i></a> ';
				$row[4] = $btn_act;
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
	public function produsenobat_save()
	{
		if ($this->request->getPost('save')) {
			$id = trim($this->request->getPost('txtID'));
			if ($id != '') {
				$this->mfarmasi->produsenobat_upd($id);
			} else {
				$this->mfarmasi->produsenobat_insert();
			}
		}
	}
	public function produsenobat_del()
	{
		$id = enc_dec(2, $this->request->getPost('kode'));
		$this->mfarmasi->produsenobat_del($id);
	}
	//e : Produsen Obat

	//s : Jenis Barang
	public function jenisbarang()
	{
		$menuid = 341;
		if (!$this->isLoggedIn()) {
			return redirect()->to('/login');
		}

		if (!$this->hasMenuAccess($menuid)) {
			return redirect()->to(base_url('warning/alert/2'));
		}

		$data['content_title'] = 'Jenis Barang';
		$data['menunav'] = $this->lapp->menu_navigation(self::FARMASI_MENU_ID);
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['main_content'] = '';
		$data['add_js'] = '';
		$data['add_js'] .= $this->lapp->js_dt_set('farmasilogistik/jenisbarang_getdata', 3);
		$data['add_js'] .= $this->lapp->js_dt_del(base_url('farmasilogistik/jenisbarang_del'));
		$data['add_js'] .= $this->lapp->js_post_validasi(base_url('farmasilogistik/jenisbarang_save'));

		return view($this->vfolder . 'jenis_barang_view', $data);
	}
	public function jenisbarang_getdata()
	{
		$tbl = "f_jenis_barang";
		$column_order = ['ID', 'SATUAN', 'JENIS', 'DESKRIPSI'];
		$column_search = ['SATUAN', 'JENIS', 'DESKRIPSI'];
		$order = ['SATUAN' => 'asc'];
		$addwhere = ['STATUSID' => '1'];
		if ($this->request->getPost()) {
			$lists = $this->mdt->get_dt($tbl, $column_search, $column_order, $order, $addwhere);
			$data = [];
			$no = $this->request->getPost("start");
			foreach ($lists as $arow) {
				$no++;
				$row = [];
				$row[0] = $no;
				$row[1] = $arow->SATUAN;
				$row[2] = $arow->JENIS;
				$row[3] = $arow->DESKRIPSI;
				$btn_act = '<a href="?mod=edit&id=' . enc_dec(1, $arow->ID) . '" id="btnedit" class="btn btn-info btn-xs"><i class="fa fa-edit"></i></a> 
				  <a href="#" id="btndel" kode="' . enc_dec(1, $arow->ID) . '" class="btn btn-danger btn-xs"><i class="fa fa-times"></i></a> ';
				$row[4] = $btn_act;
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
	public function jenisbarang_save()
	{
		if ($this->request->getPost('save')) {
			$id = trim($this->request->getPost('txtID'));
			if ($id != '') {
				$this->mfarmasi->jenisbarang_upd($id);
			} else {
				$this->mfarmasi->jenisbarang_insert();
			}
		}
	}
	public function jenisbarang_del()
	{
		$id = enc_dec(2, $this->request->getPost('kode'));
		$this->mfarmasi->jenisbarang_del($id);
	}
	//e: Jenis Barang

	// s : Master Volume
	public function volume()
	{
		$menuid = 341; // Ganti dengan ID menu untuk master volume
		if (!$this->isLoggedIn()) {
			return redirect()->to('/login');
		}

		if (!$this->hasMenuAccess($menuid)) {
			return redirect()->to(base_url('warning/alert/2'));
		}

		$data['content_title'] = 'Master Volume';
		$data['menunav'] = $this->lapp->menu_navigation(self::FARMASI_MENU_ID);
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['main_content'] = '';
		$data['add_js'] = '';
		$data['add_js'] .= $this->lapp->js_dt_set('farmasilogistik/volume_getdata', 2);
		$data['add_js'] .= $this->lapp->js_dt_del(base_url('farmasilogistik/volume_del'));
		$data['add_js'] .= $this->lapp->js_post_validasi(base_url('farmasilogistik/volume_save'));

		return view($this->vfolder . 'volume_view', $data);
	}
	public function volume_getdata()
	{
		$tbl = "f_volume_barang";
		$column_order = ['ID', 'NAMA_VOLUME', 'KETERANGAN'];
		$column_search = ['NAMA_VOLUME', 'KETERANGAN'];
		$order = ['NAMA_VOLUME' => 'asc'];
		$addwhere = ['STATUSID' => '1'];

		// if ($this->request->getPost()) {
		$lists = $this->mdt->get_dt($tbl, $column_search, $column_order, $order, $addwhere);
		$data = [];
		$no = $this->request->getPost("start");
		foreach ($lists as $arow) {
			$no++;
			$row = [];
			$row[0] = $no;
			$row[1] = $arow->NAMA_VOLUME;
			$row[2] = $arow->KETERANGAN;
			$btn_act = '<a href="?mod=edit&id=' . enc_dec(1, $arow->ID) . '" id="btnedit" class="btn btn-info btn-xs"><i class="fa fa-edit"></i></a> 
				<a href="#" id="btndel" kode="' . enc_dec(2, $arow->ID) . '" class="btn btn-danger btn-xs"><i class="fa fa-times"></i></a>';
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
		// }
	}
	public function volume_save()
	{
		if ($this->request->getPost('save')) {
			$id = trim($this->request->getPost('txtID'));
			if ($id != '') {
				$this->mfarmasi->volume_upd($id); // update
			} else {
				$this->mfarmasi->volume_insert(); // insert
			}
		}
	}
	public function volume_del()
	{
		$id = enc_dec(2, $this->request->getPost('kode'));
		$this->mfarmasi->volume_del($id);
	}
	// e: Master Volume

	//s : Signa
	public function signa()
	{
		$menuid = 341;
		if (!$this->isLoggedIn()) {
			return redirect()->to('/login');
		}

		if (!$this->hasMenuAccess($menuid)) {
			return redirect()->to(base_url('warning/alert/2'));
		}

		$data['content_title'] = 'Signa';
		$data['menunav'] = $this->lapp->menu_navigation(self::FARMASI_MENU_ID);
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['main_content'] = '';
		$data['add_js'] = '';
		$data['add_js'] .= $this->lapp->js_dt_set('farmasilogistik/signa_getdata', 3);
		$data['add_js'] .= $this->lapp->js_dt_del(base_url('farmasilogistik/signa_del'));
		$data['add_js'] .= $this->lapp->js_post_validasi(base_url('farmasilogistik/signa_save'));

		return view($this->vfolder . 'signa_view', $data);
	}
	public function signa_getdata()
	{
		$tbl = "f_signa";
		$column_order = ['ID', 'NAMA', 'JUMLAH', 'KETERANGAN'];
		$column_search = ['NAMA', 'KETERANGAN'];
		$order = ['NAMA' => 'asc'];
		$addwhere = [];
		if ($this->request->getPost()) {
			$lists = $this->mdt->get_dt($tbl, $column_search, $column_order, $order, $addwhere);
			$data = [];
			$no = $this->request->getPost("start");
			foreach ($lists as $arow) {
				$no++;
				$row = [];
				$row[0] = $no;
				$row[1] = $arow->NAMA;
				$row[2] = $arow->JUMLAH;
				$row[3] = $arow->KETERANGAN;
				$row[4] = $arow->STATUSID == '1' ? 'Aktif' : 'Tidak Aktif';
				$btn_act = '<a href="?mod=edit&id=' . enc_dec(1, $arow->ID) . '" id="btnedit" class="btn btn-info btn-xs"><i class="fa fa-edit"></i></a> 
				  <a href="#" id="btndel" kode="' . enc_dec(1, $arow->ID) . '" class="btn btn-danger btn-xs"><i class="fa fa-times"></i></a> ';
				$row[5] = $btn_act;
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
	public function signa_save()
	{
		if ($this->request->getPost('save')) {
			$id = trim($this->request->getPost('txtID'));
			if ($id != '') {
				$this->mfarmasi->signa_upd($id);
			} else {
				$this->mfarmasi->signa_insert();
			}
		}
	}
	public function signa_del()
	{
		$id = enc_dec(2, $this->request->getPost('kode'));
		$this->mfarmasi->signa_del($id);
	}
	//e : Signa

	//s : Barang Non Farmasi
	public function barangnonfarmasi()
	{
		$menuid = 332;
		if (!$this->isLoggedIn()) {
			return redirect()->to('/login');
		}

		if (!$this->hasMenuAccess($menuid)) {
			return redirect()->to(base_url('warning/alert/2'));
		}

		$data['content_title'] = 'Barang Non Farmasi';
		$data['menunav'] =  $this->lapp->menu_navigation(self::FARMASI_MENU_ID);
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['main_content'] = '';
		$data['add_js'] = '';

		return view($this->vfolder . 'barang_nonfarmasi_view', $data);
	}
	//e: Barang Non Farmasi

	//s : Barang Farmasi
	public function barangfarmasi()
	{
		$menuid = 340;
		if (!$this->isLoggedIn()) {
			return redirect()->to('/login');
		}

		if (!$this->hasMenuAccess($menuid)) {
			return redirect()->to(base_url('warning/alert/2'));
		}

		$data['content_title'] = 'Barang Farmasi';
		$data['menunav'] =  $this->lapp->menu_navigation(self::FARMASI_MENU_ID);
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['add_js'] = '';
		$data['add_js'] .= $this->lapp->js_dt_del(base_url('farmasilogistik/obat_del'));
		$data['add_js'] .= $this->lapp->js_post_validasi(base_url('farmasilogistik/obat_save'));

		return view($this->vfolder . 'barang_farmasi_view', $data);
	}
	public function obat_getdata()
	{
		$this->mfarmasi = new Mfarmasi();
		$tbl = "f_obat a";
		$column_order = ['a.ID', 'a.KODE_OBAT', 'a.NAMA_OBAT', 'b.NAMA_PRODUSEN', 'a.IDJENIS', 'c.NAMA', 'd.NAMA_GOLONGAN', $this->request->getPost("depo") != '' ? 'e.STOK' : 'a.STOK_ALL_DEPO', 'f.SATUAN', 'a.HNA', 'a.HNA_BESAR', 'a.DISKON', 'a.HPP', 'a.HARGA_JUAL', 'a.HARGA_JUAL_BPJS', 'g.HARGA', 'a.KOMPOSISI', 'a.ID'];
		$column_search = ['a.NAMA_OBAT', 'b.NAMA_PRODUSEN', 'c.NAMA', 'd.NAMA_GOLONGAN', 'a.KOMPOSISI'];
		$order = ['a.NAMA_OBAT' => 'asc'];

		$status = trim($this->request->getPost("status") ?? '1');
		if ($status === '') {
			$status = '1';
		}
		$addwhere = ['a.STATUSID' => $status];

		if ($this->request->getPost()) {
			$lists = $this->mdt->get_dt_obat($tbl, $column_search, $column_order, $order, $addwhere);
			$data = [];
			$no = $this->request->getPost("start");
			foreach ($lists as $arow) {
				$no++;
				$row = [];
				$row[0] = $no;
				$row[1] = $arow->KODE_OBAT;
				$row[2] = $arow->NAMA_OBAT;
				$row[3] = $arow->NAMA_PRODUSEN;
				$row[4] = jenis_obat()[$arow->IDJENIS] ?? '';
				$row[5] = $arow->NAMA;
				$row[6] = $arow->NAMA_GOLONGAN;
				$row[7] = $this->helper->formatAngka($this->request->getPost("depo") != '' ? $arow->STOK_DEPO : $arow->STOK_ALL_DEPO, 3);
				$row[8] = $arow->NAMA_SATUAN;
				$row[9] = $this->helper->formatAngka($arow->HNA);
				$row[10] = $this->helper->formatAngka($arow->HNA_BESAR);
				$row[11] = $this->helper->formatAngka($arow->DISKON);
				$row[12] = $this->helper->formatAngka($arow->HPP);
				$row[13] = $this->helper->formatAngka($arow->HARGA_JUAL);
				$row[14] = $this->helper->formatAngka($arow->HARGA_JUAL_BPJS);
				$row[15] = $this->helper->formatAngka($arow->HARGA_APOL);
				$row[16] = $arow->KOMPOSISI;
				if ($status == '1') {
					$btn_act = '<a href="#" id="detail_obat" data-id="' . $arow->ID . '" class="btn btn-primary btn-xs" title="Detail"><i class="fa fa-info-circle"></i></a> 
								<a href="?mod=edit&id=' . enc_dec(1, $arow->ID) . '" id="btnedit" class="btn btn-info btn-xs" title="Edit"><i class="fa fa-edit"></i></a> 
								<a href="?mod=copy&id=' . enc_dec(1, $arow->ID) . '" id="btncopy" class="btn btn-warning btn-xs" title="Copy"><i class="fa fa-copy"></i></a> 
								<a href="#" id="btndel" kode="' . enc_dec(1, $arow->ID) . '" class="btn btn-danger btn-xs" title="Hapus"><i class="fa fa-times"></i></a> ';
				} else {
					$btn_act = '<a href="#" id="detail_obat" data-id="' . $arow->ID . '" class="btn btn-primary btn-xs" title="Detail"><i class="fa fa-info-circle"></i></a> 
								<a href="?mod=edit&id=' . enc_dec(1, $arow->ID) . '" id="btnedit" class="btn btn-info btn-xs" title="Edit"><i class="fa fa-edit"></i></a> 
								<a href="?mod=copy&id=' . enc_dec(1, $arow->ID) . '" id="btncopy" class="btn btn-warning btn-xs" title="Copy"><i class="fa fa-copy"></i></a> 
								<a href="#" id="btnaktifkan" kode="' . enc_dec(1, $arow->ID) . '" class="btn btn-success btn-xs" title="Aktifkan"><i class="fa fa-check"></i></a> ';
				}
				$row[17] = $btn_act;
				$data[] = $row;
			}
			$output = [
				"draw" => $this->request->getPost('draw'),
				"recordsTotal" => $this->mdt->count_all_obat($tbl, $addwhere, $this->request->getPost("depo")),
				"recordsFiltered" => $this->mdt->count_filtered_obat($tbl, $column_search, $column_order, $order, $addwhere),
				"data" => $data
			];
			echo json_encode($output);
		}
	}
	public function obat_save()
	{
		try {
			if ($this->request->getPost('save')) {
				$id = trim($this->request->getPost('txtID'));
				if ($id != '') {
					$model = $this->mfarmasi->obat_upd($id);
				} else {
					$model = $this->mfarmasi->obat_insert();
				}
				if ($model['status'] == false) {
					throw new \Exception($model['message']);
				}
			}
		} catch (\Exception $e) {
			return $this->response->setStatusCode(500)->setJSON(['error' => $e->getMessage()]);
		}
	}
	public function obat_del()
	{
		try {
			$id = enc_dec(2, $this->request->getPost('kode'));
			$model = $this->mfarmasi->obat_del($id);
			if ($model['status'] == false) {
				throw new \Exception($model['message']);
			}
			return $this->response->setJSON($model);
		} catch (\Exception $e) {
			return $this->response->setStatusCode(500)->setJSON(['error' => $e->getMessage()]);
		}
	}
	public function obat_active()
	{
		try {
			$id = enc_dec(2, $this->request->getPost('kode'));
			$this->mfarmasi = new Mfarmasi();
			$model = $this->mfarmasi->obat_active($id);
			if ($model['status'] == false) {
				throw new \Exception($model['message']);
			}
			return $this->response->setJSON($model);
		} catch (\Exception $e) {
			return $this->response->setStatusCode(500)->setJSON(['error' => $e->getMessage()]);
		}
	}
	public function detail_obat($id)
	{
		if (!$this->isLoggedIn()) {
			return redirect()->to('/login');
		}
		$data['id'] = $id;
		$data['add_js'] = '';
		$data['content_title'] = 'Barang Farmasi';
		return view($this->vfolder . 'detail_obat_view', $data);
	}
	public function detail_obat_save()
	{
		try {
			if ($this->request->getPost('save')) {
				$id = $this->request->getPost('txtID');
				if ($id != '') {
					$model = $this->mfarmasi->detail_obat_upd($id);
				} else {
					$model = $this->mfarmasi->detail_obat_insert();
				}
				if ($model['status'] == false) {
					throw new \Exception($model['message']);
				}
				return json_encode(['status' => true, 'message' => $model['message']]);
			}
		} catch (\Exception $e) {
			return $this->response->setStatusCode(500)->setJSON(['error' => $e->getMessage()]);
		}
	}
	public function detail_obat_del_not_used()
	{
		$id = enc_dec(2, $this->request->getPost('kode'));
		$idobat = $this->request->getPost('idobat');
		$model = $this->mfarmasi->detail_obat_del($id, $idobat);
		if ($model) {
			return $this->response->setJSON([
				'status' => 'success',
				'message' => 'Data berhasil dihapus'
			])->setStatusCode(ResponseInterface::HTTP_OK);
		} else {
			return $this->response->setJSON([
				'status' => 'error',
				'message' => 'Update stok gagal, cek log'
			])->setStatusCode(ResponseInterface::HTTP_INTERNAL_SERVER_ERROR);
		}
	}
	//e: Barang Farmasi

	//s : Gudang / Depo
	public function gudangdepo()
	{
		$menuid = 298;
		if (!$this->isLoggedIn()) {
			return redirect()->to('/login');
		}

		if (!$this->hasMenuAccess($menuid)) {
			return redirect()->to(base_url('warning/alert/2'));
		}

		$data['content_title'] = 'Gudang / Depo';
		$data['menunav'] =  $this->lapp->menu_navigation(self::FARMASI_MENU_ID);
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['main_content'] = '';
		$data['add_js'] = '';
		$data['add_js'] .= $this->lapp->js_dt_set('farmasilogistik/depo_getdata', 4);
		$data['add_js'] .= $this->lapp->js_dt_del(base_url('farmasilogistik/depo_del'));
		$data['add_js'] .= $this->lapp->js_post_validasi(base_url('farmasilogistik/depo_save'));
		return view($this->vfolder . 'depo_view', $data);
	}
	public function depo_getdata()
	{
		$tbl = "f_depo";
		$column_order = ['ID', 'NAMA', 'JENIS', 'DESKRIPSI', 'IDDEPT'];
		$column_search = ['NAMA', 'JENIS', 'DESKRIPSI'];
		$order = ['JENIS' => 'ASC'];
		$addwhere = ['STATUSID' => '1'];
		if ($this->request->getPost()) {
			$lists = $this->mdt->get_dt($tbl, $column_search, $column_order, $order, $addwhere);
			$data = [];
			$no = $this->request->getPost("start");
			foreach ($lists as $arow) {
				$no++;
				$row = [];
				$row[0] = $no;
				$row[1] = $arow->NAMA;
				$row[2] = $this->libf->jenis_depo()[$arow->JENIS] ?? '';
				$row[3] = $arow->DESKRIPSI;
				$qdep = $this->mapp->qdep($arow->IDDEPT);
				if (count($qdep->getResult()) > 0) {
					$dep = $qdep->getRow();
					$depname = $dep->NAME;
				} else {
					$depname = '';
				}
				$row[4] = $depname;
				$btn_act = '<a href="?mod=edit&id=' . enc_dec(1, $arow->ID) . '" id="btnedit" class="btn btn-info btn-xs"><i class="fa fa-edit"></i></a> 
				  <a href="#" id="btndel" kode="' . enc_dec(1, $arow->ID) . '" class="btn btn-danger btn-xs"><i class="fa fa-times"></i></a> ';
				$row[5] = $btn_act;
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
	public function depo_save()
	{
		if ($this->request->getPost('save')) {
			$id = trim($this->request->getPost('txtID'));
			if ($id != '') {
				$this->mfarmasi->depo_upd($id);
			} else {
				$this->mfarmasi->depo_insert();
			}
		}
	}
	public function depo_del()
	{
		$id = enc_dec(2, $this->request->getPost('kode'));
		$this->mfarmasi->depo_del($id);
	}
	//e: Gudang / Depo

	//s : Supplier 
	public function supplier()
	{
		$menuid = 299;
		if (!$this->isLoggedIn()) {
			return redirect()->to('/login');
		}

		if (!$this->hasMenuAccess($menuid)) {
			return redirect()->to(base_url('warning/alert/2'));
		}

		$data['content_title'] = 'Supplier Barang';
		$data['menunav'] =  $this->lapp->menu_navigation(self::FARMASI_MENU_ID);
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['main_content'] = '';
		$data['add_js'] = '';
		$data['add_js'] .= $this->lapp->js_dt_set('farmasilogistik/supplier_getdata', 8);
		$data['add_js'] .= $this->lapp->js_dt_del(base_url('farmasilogistik/supplier_del'));
		$data['add_js'] .= $this->lapp->js_post_validasi(base_url('farmasilogistik/supplier_save'));
		return view($this->vfolder . 'supplier_view', $data);
	}
	public function supplier_getdata()
	{
		$tbl = "f_supplier";
		$column_order = ['ID', 'KODE', 'NAMA', 'KONTAK', 'ALAMAT', 'NOTELP1', 'TYPE', 'NOREK', 'NPWP'];
		$column_search = ['KODE', 'NAMA', 'KONTAK', 'ALAMAT', 'NOREK', 'NAMA_BANK', 'NOTELP1', 'NOTELP2', 'FAX', 'TYPE', 'NPWP'];
		$order = ['NAMA' => 'asc'];
		$addwhere = ['STATUSID' => '1'];
		if ($this->request->getPost()) {
			$lists = $this->mdt->get_dt($tbl, $column_search, $column_order, $order, $addwhere);
			$data = [];
			$no = $this->request->getPost("start");
			foreach ($lists as $arow) {
				$no++;
				$row = [];
				$row[0] = $no;
				$row[1] = $arow->KODE;
				$row[2] = $arow->NAMA;
				$row[3] = $arow->KONTAK;
				$row[4] = $arow->ALAMAT;
				$notelp2 = (trim($arow->NOTELP2) != '') ? ' , ' . $arow->NOTELP2 : '';
				$fax = (trim($arow->FAX) != '') ? ' / ' . $arow->FAX : '';
				$row[5] = $arow->NOTELP1 . $notelp2 . $fax;
				$row[6] = $this->libf->jenis_supplier()[$arow->TYPE] ?? '-';
				$row[7] = $arow->NOREK . ' ' . $arow->NAMA_BANK . ' ';
				$row[8] = $arow->NPWP;
				$btn_act = '<a href="?mod=edit&id=' . enc_dec(1, $arow->ID) . '" id="btnedit" class="btn btn-info btn-xs"><i class="fa fa-edit"></i></a> 
				  <a href="#" id="btndel" kode="' . enc_dec(1, $arow->ID) . '" class="btn btn-danger btn-xs"><i class="fa fa-times"></i></a> ';
				$row[9] = $btn_act;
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
	public function supplier_save()
	{
		if ($this->request->getPost('save')) {
			$id = trim($this->request->getPost('txtID'));
			if ($id != '') {
				$this->mfarmasi->supplier_upd($id);
			} else {
				$this->mfarmasi->supplier_insert();
			}
		}
	}
	public function supplier_del()
	{
		$id = enc_dec(2, $this->request->getPost('kode'));
		$this->mfarmasi->supplier_del($id);
	}
	//e: supplier

	//s : Satuan Obat
	public function satuanobat()
	{
		$menuid = 297;
		if (!$this->isLoggedIn()) {
			return redirect()->to('/login');
		}

		if (!$this->hasMenuAccess($menuid)) {
			return redirect()->to(base_url('warning/alert/2'));
		}

		$data['content_title'] = 'Satuan Obat';
		$data['menunav'] =  $this->lapp->menu_navigation(self::FARMASI_MENU_ID);
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['main_content'] = '';
		$data['add_js'] = '';
		$data['add_js'] .= $this->lapp->js_dt_set('farmasilogistik/satuanobat_getdata', 2);
		$data['add_js'] .= $this->lapp->js_dt_del(base_url('farmasilogistik/satuanobat_del'));
		$data['add_js'] .= $this->lapp->js_post_validasi(base_url('farmasilogistik/satuanobat_save'));
		return view($this->vfolder . 'satuan_obat_view', $data);
	}
	public function satuanobat_getdata()
	{
		$tbl = "f_satuan_obat";
		$column_order = ['ID', 'SATUAN', 'DESKRIPSI'];
		$column_search = ['SATUAN', 'DESKRIPSI'];
		$order = ['SATUAN' => 'asc'];
		$addwhere = ['STATUSID' => '1'];
		if ($this->request->getPost()) {
			$lists = $this->mdt->get_dt($tbl, $column_search, $column_order, $order, $addwhere);
			$data = [];
			$no = $this->request->getPost("start");
			foreach ($lists as $arow) {
				$no++;
				$row = [];
				$row[0] = $no;
				$row[1] = $arow->SATUAN;
				$row[2] = $arow->DESKRIPSI;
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
	public function satuanobat_save()
	{
		if ($this->request->getPost('save')) {
			$id = trim($this->request->getPost('txtID'));
			if ($id != '') {
				$this->mfarmasi->satuanobat_upd($id);
			} else {
				$this->mfarmasi->satuanobat_insert();
			}
		}
	}
	public function satuanobat_del()
	{
		$id = enc_dec(2, $this->request->getPost('kode'));
		$this->mfarmasi->satuanobat_del($id);
	}
	//e: Satuan Obat

	//s : Group Obat
	public function groupobat()
	{
		$menuid = 300;
		if (!$this->isLoggedIn()) {
			return redirect()->to('/login');
		}

		if (!$this->hasMenuAccess($menuid)) {
			return redirect()->to(base_url('warning/alert/2'));
		}

		$data['content_title'] = 'Group Obat';
		$data['menunav'] =  $this->lapp->menu_navigation(self::FARMASI_MENU_ID);
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['main_content'] = '';
		$data['add_js'] = '';
		$data['add_js'] .= $this->lapp->js_dt_set('farmasilogistik/groupobat_getdata', 2);
		$data['add_js'] .= $this->lapp->js_dt_del(base_url('farmasilogistik/groupobat_del'));
		$data['add_js'] .= $this->lapp->js_post_validasi(base_url('farmasilogistik/groupobat_save'));
		return view($this->vfolder . 'group_obat_view', $data);
	}
	public function groupobat_getdata()
	{
		$tbl = "f_group_obat";
		$column_order = ['ID', 'SATUAN', 'DESKRIPSI'];
		$column_search = ['SATUAN', 'DESKRIPSI'];
		$order = ['SATUAN' => 'asc'];
		$addwhere = ['STATUSID' => '1'];
		if ($this->request->getPost()) {
			$lists = $this->mdt->get_dt($tbl, $column_search, $column_order, $order, $addwhere);
			$data = [];
			$no = $this->request->getPost("start");
			foreach ($lists as $arow) {
				$no++;
				$row = [];
				$row[0] = $no;
				$row[1] = $arow->SATUAN;
				$row[2] = $arow->DESKRIPSI;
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
	public function groupobat_save()
	{
		if ($this->request->getPost('save')) {
			$id = trim($this->request->getPost('txtID'));
			if ($id != '') {
				$this->mfarmasi->groupobat_upd($id);
			} else {
				$this->mfarmasi->groupobat_insert();
			}
		}
	}
	public function groupobat_del()
	{
		$id = enc_dec(2, $this->request->getPost('kode'));
		$this->mfarmasi->groupobat_del($id);
	}
	//e: Group Obat

	//s : Kelompok Terapi
	public function kelompokterapi()
	{
		$menuid = 328;
		if (!$this->isLoggedIn()) {
			return redirect()->to('/login');
		}

		if (!$this->hasMenuAccess($menuid)) {
			return redirect()->to(base_url('warning/alert/2'));
		}

		$data['content_title'] = 'Kelompok Terapi Obat';
		$data['menunav'] =  $this->lapp->menu_navigation(self::FARMASI_MENU_ID);
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['main_content'] = '';
		$data['add_js'] = '';
		$data['add_js'] .= $this->lapp->js_dt_set('farmasilogistik/kelompokterapi_getdata', 2);
		$data['add_js'] .= $this->lapp->js_dt_del(base_url('farmasilogistik/kelompokterapi_del'));
		$data['add_js'] .= $this->lapp->js_post_validasi(base_url('farmasilogistik/kelompokterapi_save'));
		return view($this->vfolder . 'kelompok_terapi_view', $data);
	}
	public function kelompokterapi_getdata()
	{
		$tbl = "f_kelompok_terapi_obat";
		$column_order = ['ID', 'NAMA', 'DESKRIPSI'];
		$column_search = ['NAMA', 'DESKRIPSI'];
		$order = ['NAMA' => 'asc'];
		$addwhere = ['STATUSID' => '1'];
		if ($this->request->getPost()) {
			$lists = $this->mdt->get_dt($tbl, $column_search, $column_order, $order, $addwhere);
			$data = [];
			$no = $this->request->getPost("start");
			foreach ($lists as $arow) {
				$no++;
				$row = [];
				$row[0] = $no;
				$row[1] = $arow->NAMA;
				$row[2] = $arow->DESKRIPSI;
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
	public function kelompokterapi_save()
	{
		if ($this->request->getPost('save')) {
			$id = trim($this->request->getPost('txtID'));
			if ($id != '') {
				$this->mfarmasi->kelompok_terapi_upd($id);
			} else {
				$this->mfarmasi->kelompok_terapi_insert();
			}
		}
	}
	public function kelompokterapi_del()
	{
		$id = enc_dec(2, $this->request->getPost('kode'));
		$this->mfarmasi->kelompok_terapi_del($id);
	}
	//e: Kelompok Terapi

	//s: transaksi
	public function transaksi()
	{
		return redirect()->to('/farmasilogistik/resepobatrajal');
	}
	//s : Resep Obat Rajal
	public function resepobatrajal()
	{

		$menuid = 199;
		if (!$this->isLoggedIn()) {
			return redirect()->to('/login');
		}

		if (!$this->hasMenuAccess($menuid)) {
			return redirect()->to(base_url('warning/alert/2'));
		}

		$data['content_title'] = 'Resep Obat Rajal';
		$data['menunav'] =  $this->lapp->menu_navigation(self::FARMASI_MENU_ID);
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['main_content'] = '';
		$data['add_js'] = '';
		$socket = new Lsocket();
		$data['js_notif'] = $socket->js_notif('farmasi');

		return view($this->vfolder . 'transaksi/resep_rajal_view', $data);
	}
	public function form_resepobatrajal()
	{
		$menuid = 199;
		if (!$this->isLoggedIn()) {
			return redirect()->to('/login');
		}

		if (!$this->hasMenuAccess($menuid)) {
			return redirect()->to(base_url('warning/alert/2'));
		}

		$data['content_title'] = 'Resep Obat Rajal';
		$data['menunav'] =  $this->lapp->menu_navigation(self::FARMASI_MENU_ID);
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['main_content'] = '';
		$data['add_js'] = '';
		$socket = new Lsocket();
		$data['js_notif'] = $socket->js_notif('farmasi');

		$data['idx'] = $this->request->getVar('idx');
		$data['idp'] = $this->request->getVar('idp');
		$data['khash'] = $this->request->getVar('khash');
		$data['rutes'] = rute_obat();
		$where = [
			'IDXDAFTAR' => $data['idx'],
			'IDXPASIEN' => $data['idp'],
			'KHASH' => $data['khash']
		];
		$getObat = $this->mfarmasi->get_list_data('t_terapi_obat', $where);
		$getObatRacik = $this->mfarmasi->get_list_data('t_terapi_obat_racikan', $where);
		$pasien = $this->mfarmasi->detail_penjualan('esirs_rshasta.t_pendaftaran a', ['a.IDXDAFTAR' => $data['idx'], 'a.IDXPASIEN' => $data['idp']]);
		$data['iter'] = !empty($getObat) ? $getObat[0]['ITERASI'] : (!empty($getObatRacik) ? $getObatRacik[0]['ITERASI'] : 0);

		$depoId = '';
		$tglResep = '';
		$jenisRawat = '';
		$detailObat = array();
		if (!empty($getObat)) {
			foreach ($getObat as $obat) {
				$depoId = $depoId == '' ? $obat['IDDEPO'] : $depoId;
				$tglResep = $tglResep == '' ? $obat['TGL_RESEP'] : $tglResep;
				$jenisRawat = $jenisRawat == '' ? $obat['JENIS_RAWAT'] : $jenisRawat;
				$detailObat[] = $this->mfarmasi->qobat_stokdepo($obat['KODE_OBAT'], $depoId, '')->getResultArray()[0] ?? [];
			}
		}
		$detailRacik = array();
		$index = 0;
		if (!empty($getObatRacik)) {
			foreach ($getObatRacik as $racik) {
				$depoId = $depoId == '' ? $racik['IDDEPO'] : $depoId;
				$tglResep = $tglResep == '' ? $racik['TGL_RESEP'] : $tglResep;
				$jenisRawat = $jenisRawat == '' ? $racik['JENIS_RAWAT'] : $jenisRawat;
				$ex = explode('#', $racik['KODE_OBAT']);
				foreach ($ex as $obat) {
					$detailRacik[$index][] = $this->mfarmasi->qobat_stokdepo($obat, $depoId, '')->getResultArray()[0] ?? [];
				}
				$index++;
			}
		}
		$getObatFarmasi = $this->mfarmasi->get_list_data_farmasi('t_terapi_obat', $where);
		$getObatRacikFarmasi = $this->mfarmasi->get_list_data_farmasi('t_terapi_obat_racikan', $where);
		$hasResepFarmasi = !empty($getObatFarmasi) || !empty($getObatRacikFarmasi);
		$selectedResepSource = $this->request->getVar('source') === 'utama' ? 'utama' : 'farmasi';
		if (!$hasResepFarmasi) {
			$selectedResepSource = 'utama';
		}
		$detailObatFarmasi = array();
		if (!empty($getObatFarmasi)) {
			foreach ($getObatFarmasi as $obat) {
				$obatDepoId = $obat['IDDEPO'] ?? $depoId;
				if ($selectedResepSource === 'farmasi') {
					$depoId = $obatDepoId;
					$tglResep = $obat['TGL_RESEP'];
					$jenisRawat = $obat['JENIS_RAWAT'];
				} elseif ($depoId == '') {
					$depoId = $obatDepoId;
				}
				$detailObatFarmasi[] = $this->mfarmasi->qobat_stokdepo($obat['KODE_OBAT'], $obatDepoId, '')->getResultArray()[0] ?? [];
			}
		}
		$detailRacikFarmasi = array();
		$index = 0;
		if (!empty($getObatRacikFarmasi)) {
			foreach ($getObatRacikFarmasi as $racik) {
				$racikDepoId = $racik['IDDEPO'] ?? $depoId;
				if ($selectedResepSource === 'farmasi') {
					$depoId = $racikDepoId;
					$tglResep = $racik['TGL_RESEP'];
					$jenisRawat = $racik['JENIS_RAWAT'];
				} elseif ($depoId == '') {
					$depoId = $racikDepoId;
				}
				$ex = explode('#', $racik['KODE_OBAT']);
				foreach ($ex as $obat) {
					$detailRacikFarmasi[$index][] = $this->mfarmasi->qobat_stokdepo($obat, $racikDepoId, '')->getResultArray()[0] ?? [];
				}
				$index++;
			}
		}
		$depoPilih = $this->dbfarmasi->table('f_depo')->where('ID', $depoId)->get()->getRowArray();
		$depo['id'] = $depoId;
		$depo['nama'] = $depoPilih['NAMA'] ?? '';
		$data['signa'] = $this->mfarmasi->qsigna()->getResultArray();
		$data['dataObat'] = $getObat;
		$data['dataObatRacik'] = $getObatRacik;
		$data['detailRacik'] = $detailRacik;
		$data['detailObat'] = $detailObat;
		$data['dataObatFarmasi'] = $getObatFarmasi;
		$data['dataObatRacikFarmasi'] = $getObatRacikFarmasi;
		$data['detailRacikFarmasi'] = $detailRacikFarmasi;
		$data['detailObatFarmasi'] = $detailObatFarmasi;
		$data['selectedResepSource'] = $selectedResepSource;
		$data['hasResepFarmasi'] = $hasResepFarmasi;
		$data['hasResepUtama'] = !empty($getObat) || !empty($getObatRacik);
		$data['depo'] = $depo;
		$data['tglResep'] = $tglResep;
		$data['jenisRawat'] = $jenisRawat;
		$data['pasien'] = $pasien;
		return view($this->vfolder . 'transaksi/resep_rajal_update', $data);
	}
	public function resepobatrajal_getdata()
	{
		$tbl = "v_resep_new a";
		$column_order = ['a.IDXDAFTAR', 'a.KODE_RM', 'b.NOMR', 'c.NAMA', 'd.NAMA', 'e.NAMA', 'a.TGL_RESEP', 'f.NAMA', 'a.ALASAN_TIDAKLAYANI'];
		$column_search = ['a.KODE_RM', 'a.NORESEP', 'b.NOMR', 'c.NAMA', 'd.NAMA', 'e.NAMA', 'f.NAMA'];
		$order = [
			'COALESCE(a.URUTAN_PRIORITAS, 999)' => 'ASC',
			'(CASE WHEN a.ALASAN_TIDAKLAYANI IS NULL OR a.ALASAN_TIDAKLAYANI = "" THEN 0 ELSE 1 END)' => 'ASC',
			'a.TGL_RESEP' => 'DESC'
		];
		$addwhere = "(a.JENIS_RAWAT = '2' OR a.JENIS_RAWAT = '3')";
		if ($this->request->getPost()) {
			$lists = $this->mdt->get_dt_penjualan_rajal($tbl, $column_search, $column_order, $order, $addwhere, false);
			$data = [];
			$no = $this->request->getPost("start");
			foreach ($lists as $arow) {
				$edit = base_url('farmasilogistik/form_resepobatrajal?idx=' . $arow->IDXDAFTAR . '&idp=' . $arow->IDXPASIEN . '&khash=' . $arow->KHASH);
				$eresep = base_url('cetak/print_resep_obat?idp=' . $arow->IDXPASIEN . '&idx=' . $arow->IDXDAFTAR . '&khash=' . $arow->KHASH . '&print=ok');
				$eresep_80 = base_url('cetak/print_resep_obat_80?idp=' . $arow->IDXPASIEN . '&idx=' . $arow->IDXDAFTAR . '&khash=' . $arow->KHASH . '&print=ok');
				$nota = base_url('farmasilogistik/penjualan_print?khash=' . $arow->KHASH);
				$no++;
				$badge_khusus = '';
				if (!empty($arow->URUTAN_PRIORITAS)) {
					if ($arow->URUTAN_PRIORITAS == '1') {
						$badge_khusus .= ' <span class="badge badge-danger bg-danger" style="font-weight:600;"><i class="fa fa-exclamation-circle"></i> CITO</span>';
					}
					if ($arow->URUTAN_PRIORITAS == '2') {
						$badge_khusus .= ' <span class="badge badge-warning bg-warning text-white" style="background-color: #f39c12 !important; font-weight:600;"><i class="fa fa-share-alt"></i> TAPERING</span>';
					}
					if ($arow->URUTAN_PRIORITAS == '3') {
						$badge_khusus .= ' <span class="badge bg-purple" style="background-color: #6f42c1 !important; color: #fff; font-weight:600;"><i class="fa fa-clock-o"></i> ASO</span>';
					}
				}
				$row = [];
				$row['DT_RowClass'] = !empty($arow->WARNA) ? 'table-' . $arow->WARNA : '';
				$row[0] = $no;
				$row[1] = $arow->KODE_RM . ' (' . $arow->NORESEP . ')' . $badge_khusus;
				$row[2] = $arow->NOMR;
				$row[3] = $arow->PASIEN . ' <span class="badge bg-primary">' . $arow->JENISKELAMIN . '</span>';
				$row[4] = $arow->CARABAYAR;
				$row[5] = $arow->NAMAPOLY;
				$row[6] = dateformatindo($arow->TGL_RESEP, 92);
				$row[7] = $arow->NAMADEPO;
				$row[8] = $arow->ALASAN_TIDAKLAYANI;
				$btn_act = '';
				if ($arow->ISDIKERJAKAN != 1) {
					$btn_act .= '<a href="' . $edit . '" id="btnedit" class="btn btn-info btn-xs"><i class="fa fa-edit"></i></a> 
                            <a href="#" id="btndel" data-khash="' . $arow->KHASH . '" class="btn btn-danger btn-xs"><i class="fa fa-times"></i></a> ';
				} else {
					$btn_act .= '<a href="' . $nota . '" target="_blank" id="btnprint" class="btn btn-secondary btn-xs"><i class="fa fa-print"></i> Nota</a> ';
				}
				$btn_act .= '<a href="' . $eresep . '" target="_blank" id="btnprint" class="btn btn-secondary btn-xs"><i class="fa fa-print"></i> E-resep</a> ';
				$btn_act .= '<a href="' . $eresep_80 . '" target="_blank" id="btnprint" class="btn btn-secondary btn-xs"><i class="fa fa-print"></i> E-resep 80x80</a> ';
				$row[9] = $btn_act;
				$data[] = $row;
			}
			$output = [
				"draw" => $this->request->getPost('draw'),
				"recordsTotal" => $this->mdt->count_all_penjualan_rajal($tbl, $addwhere, false),
				"recordsFiltered" => $this->mdt->count_filtered_penjualan_rajal($tbl, $column_search, $column_order, $order, $addwhere, false),
				"data" => $data
			];
			echo json_encode($output);
		}
	}
	//e: Resep Obat Rajal

	//s: Resep Obat Ranap
	public function resepobatranap()
	{
		$menuid = 225;
		if (!$this->isLoggedIn()) {
			return redirect()->to('/login');
		}

		if (!$this->hasMenuAccess($menuid)) {
			return redirect()->to(base_url('warning/alert/2'));
		}

		$data['content_title'] = 'Resep Obat Ranap';
		$data['menunav'] =  $this->lapp->menu_navigation(self::FARMASI_MENU_ID);
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['main_content'] = '';
		$data['add_js'] = '';
		$socket = new Lsocket();
		$data['js_notif'] = $socket->js_notif('farmasi');

		return view($this->vfolder . 'transaksi/resep_ranap_view', $data);
	}
	public function form_resepobatranap()
	{
		$menuid = 225;
		if (!$this->isLoggedIn()) {
			return redirect()->to('/login');
		}

		if (!$this->hasMenuAccess($menuid)) {
			return redirect()->to(base_url('warning/alert/2'));
		}

		$data['content_title'] = 'Resep Obat Ranap';
		$data['menunav'] =  $this->lapp->menu_navigation(self::FARMASI_MENU_ID);
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['rutes'] = rute_obat();
		$data['main_content'] = '';
		$data['add_js'] = '';
		$socket = new Lsocket();
		$data['js_notif'] = $socket->js_notif('farmasi');

		$data['idx'] = $this->request->getVar('idx');
		$data['idp'] = $this->request->getVar('idp');
		$data['khash'] = $this->request->getVar('khash');
		$where = [
			'IDXDAFTAR' => $data['idx'],
			'IDXPASIEN' => $data['idp'],
			'KHASH' => $data['khash']
		];
		$getObat = $this->mfarmasi->get_list_data('t_terapi_obat', $where);
		$getObatRacik = $this->mfarmasi->get_list_data('t_terapi_obat_racikan', $where);
		$pasien = $this->mfarmasi->detail_penjualan('esirs_rshasta.t_pendaftaran a', ['a.IDXDAFTAR' => $data['idx'], 'a.IDXPASIEN' => $data['idp']]);
		$data['iter'] = !empty($getObat) ? $getObat[0]['ITERASI'] : (!empty($getObatRacik) ? $getObatRacik[0]['ITERASI'] : 0);

		$depoId = '';
		$tglResep = '';
		$jenisRawat = '';
		$detailObat = array();
		if (!empty($getObat)) {
			foreach ($getObat as $obat) {
				$depoId = $depoId == '' ? $obat['IDDEPO'] : $depoId;
				$tglResep = $tglResep == '' ? $obat['TGL_RESEP'] : $tglResep;
				$jenisRawat = $jenisRawat == '' ? $obat['JENIS_RAWAT'] : $jenisRawat;
				$detailObat[] = $this->mfarmasi->qobat_stokdepo($obat['KODE_OBAT'], $depoId, '')->getResultArray()[0] ?? [];
			}
		}
		$detailRacik = array();
		$index = 0;
		if (!empty($getObatRacik)) {
			foreach ($getObatRacik as $racik) {
				$depoId = $depoId == '' ? $racik['IDDEPO'] : $depoId;
				$tglResep = $tglResep == '' ? $racik['TGL_RESEP'] : $tglResep;
				$jenisRawat = $jenisRawat == '' ? $racik['JENIS_RAWAT'] : $jenisRawat;
				$ex = explode('#', $racik['KODE_OBAT']);
				foreach ($ex as $obat) {
					$detailRacik[$index][] = $this->mfarmasi->qobat_stokdepo($obat, $depoId, '')->getResultArray()[0] ?? [];
				}
				$index++;
			}
		}
		$getObatFarmasi = $this->mfarmasi->get_list_data_farmasi('t_terapi_obat', $where);
		$getObatRacikFarmasi = $this->mfarmasi->get_list_data_farmasi('t_terapi_obat_racikan', $where);
		$hasResepFarmasi = !empty($getObatFarmasi) || !empty($getObatRacikFarmasi);
		$selectedResepSource = $this->request->getVar('source') === 'utama' ? 'utama' : 'farmasi';
		if (!$hasResepFarmasi) {
			$selectedResepSource = 'utama';
		}
		$detailObatFarmasi = array();
		if (!empty($getObatFarmasi)) {
			foreach ($getObatFarmasi as $obat) {
				$obatDepoId = $obat['IDDEPO'] ?? $depoId;
				if ($selectedResepSource === 'farmasi') {
					$depoId = $obatDepoId;
					$tglResep = $obat['TGL_RESEP'];
					$jenisRawat = $obat['JENIS_RAWAT'];
				} elseif ($depoId == '') {
					$depoId = $obatDepoId;
				}
				$detailObatFarmasi[] = $this->mfarmasi->qobat_stokdepo($obat['KODE_OBAT'], $obatDepoId, '')->getResultArray()[0] ?? [];
			}
		}
		$detailRacikFarmasi = array();
		$index = 0;
		if (!empty($getObatRacikFarmasi)) {
			foreach ($getObatRacikFarmasi as $racik) {
				$racikDepoId = $racik['IDDEPO'] ?? $depoId;
				if ($selectedResepSource === 'farmasi') {
					$depoId = $racikDepoId;
					$tglResep = $racik['TGL_RESEP'];
					$jenisRawat = $racik['JENIS_RAWAT'];
				} elseif ($depoId == '') {
					$depoId = $racikDepoId;
				}
				$ex = explode('#', $racik['KODE_OBAT']);
				foreach ($ex as $obat) {
					$detailRacikFarmasi[$index][] = $this->mfarmasi->qobat_stokdepo($obat, $racikDepoId, '')->getResultArray()[0] ?? [];
				}
				$index++;
			}
		}
		$depoPilih = $this->dbfarmasi->table('f_depo')->where('ID', $depoId)->get()->getRowArray();
		$depo['id'] = $depoId;
		$depo['nama'] = $depoPilih['NAMA'] ?? '';
		$data['signa'] = $this->mfarmasi->qsigna()->getResultArray();
		$data['dataObat'] = $getObat;
		$data['dataObatRacik'] = $getObatRacik;
		$data['detailRacik'] = $detailRacik;
		$data['detailObat'] = $detailObat;
		$data['dataObatFarmasi'] = $getObatFarmasi;
		$data['dataObatRacikFarmasi'] = $getObatRacikFarmasi;
		$data['detailRacikFarmasi'] = $detailRacikFarmasi;
		$data['detailObatFarmasi'] = $detailObatFarmasi;
		$data['selectedResepSource'] = $selectedResepSource;
		$data['hasResepFarmasi'] = $hasResepFarmasi;
		$data['hasResepUtama'] = !empty($getObat) || !empty($getObatRacik);
		$data['depo'] = $depo;
		$data['tglResep'] = $tglResep;
		$data['jenisRawat'] = $jenisRawat;
		$data['pasien'] = $pasien;
		return view($this->vfolder . 'transaksi/resep_ranap_update', $data);
	}
	public function resepobatranap_getdata()
	{
		$tbl = "v_resep_new a";
		$column_order = ['a.IDXDAFTAR', 'a.KODE_RM', 'b.NOMR', 'c.NAMA', 'd.NAMA', 'f.NAMA', 'a.NOTT', 'a.TGL_RESEP', 'g.NAMA', 'a.ALASAN_TIDAKLAYANI'];
		$column_search = ['a.KODE_RM', 'a.NORESEP', 'b.NOMR', 'c.NAMA', 'd.NAMA', 'f.NAMA', 'g.NAMA'];
		$order = [
			'COALESCE(a.URUTAN_PRIORITAS, 999)' => 'ASC',
			'(CASE WHEN a.ALASAN_TIDAKLAYANI IS NULL OR a.ALASAN_TIDAKLAYANI = "" THEN 0 ELSE 1 END)' => 'ASC',
			'a.TGL_RESEP' => 'DESC'
		];
		$addwhere = "a.JENIS_RAWAT = 4";
		if ($this->request->getPost()) {
			$lists = $this->mdt->get_dt_penjualan_ranap($tbl, $column_search, $column_order, $order, $addwhere, false);
			$data = [];
			$no = $this->request->getPost("start");
			foreach ($lists as $arow) {
				$link = base_url('farmasilogistik/form_resepobatranap?idx=' . $arow->IDXDAFTAR . '&idp=' . $arow->IDXPASIEN . '&khash=' . $arow->KHASH);
				$eresep = base_url('cetak/print_resep_obat_ranap?idp=' . $arow->IDXPASIEN . '&idx=' . $arow->IDXDAFTAR . '&khash=' . $arow->KHASH . '&print=ok');
				$eresep_80 = base_url('cetak/print_resep_obat_ranap_80?idp=' . $arow->IDXPASIEN . '&idx=' . $arow->IDXDAFTAR . '&khash=' . $arow->KHASH . '&print=ok');
				$nota = base_url('farmasilogistik/penjualan_print?khash=' . $arow->KHASH);
				$no++;
				$badge_khusus = '';
				if (!empty($arow->URUTAN_PRIORITAS)) {
					if ($arow->URUTAN_PRIORITAS == '1') {
						$badge_khusus .= ' <span class="badge badge-danger bg-danger" style="font-weight:600;"><i class="fa fa-exclamation-circle"></i> CITO</span>';
					}
					if ($arow->URUTAN_PRIORITAS == '2') {
						$badge_khusus .= ' <span class="badge badge-warning bg-warning text-white" style="background-color: #f39c12 !important; font-weight:600;"><i class="fa fa-share-alt"></i> TAPERING</span>';
					}
					if ($arow->URUTAN_PRIORITAS == '3') {
						$badge_khusus .= ' <span class="badge bg-purple" style="background-color: #6f42c1 !important; color: #fff; font-weight:600;"><i class="fa fa-clock-o"></i> ASO</span>';
					}
				}
				$row = [];
				$row['DT_RowClass'] = !empty($arow->WARNA) ? 'table-' . $arow->WARNA : '';
				$row[0] = $no;
				$row[1] = $arow->KODE_RM . ' (' . $arow->NORESEP . ')' . $badge_khusus;
				$row[2] = $arow->NOMR;
				$row[3] = $arow->PASIEN . ' <span class="badge bg-primary">' . $arow->JENISKELAMIN . '</span>';
				$row[4] = $arow->CARABAYAR;
				$row[5] = $arow->NAMARUANG;
				$row[6] = $arow->NOTT;
				$row[7] = dateformatindo($arow->TGL_RESEP, 92);
				$row[8] = $arow->NAMADEPO;
				$row[9] = $arow->ALASAN_TIDAKLAYANI;
				$btn_act = '';
				if ($arow->ISDIKERJAKAN != '1') {
					$btn_act = '<a href="' . $link . '" id="btnedit" class="btn btn-info btn-xs"><i class="fa fa-edit"></i></a> 
						<a href="#" id="btndel" data-khash="' . $arow->KHASH . '" class="btn btn-danger btn-xs"><i class="fa fa-times"></i></a> ';
				} else {
					$btn_act .= '<a href="' . $nota . '" target="_blank" id="btnprint" class="btn btn-secondary btn-xs"><i class="fa fa-print"></i> Nota</a> ';
				}
				$btn_act .= '<a href="' . $eresep . '" target="_blank" id="btnprint" class="btn btn-secondary btn-xs"><i class="fa fa-print"></i> E-resep</a> ';
				$btn_act .= '<a href="' . $eresep_80 . '" target="_blank" id="btnprint" class="btn btn-secondary btn-xs"><i class="fa fa-print"></i> E-resep 80x80</a> ';
				$row[10] = $btn_act;
				$data[] = $row;
			}
			$output = [
				"draw" => $this->request->getPost('draw'),
				"recordsTotal" => $this->mdt->count_all_penjualan_ranap($tbl, $addwhere, false),
				"recordsFiltered" => $this->mdt->count_filtered_penjualan_ranap($tbl, $column_search, $column_order, $order, $addwhere, false),
				"data" => $data
			];
			echo json_encode($output);
		}
	}
	//e : Resep Obat Ranap

	//s: Action Resep
	public function resepobat_alasan()
	{
		$db = \Config\Database::connect();
		$db->transBegin();
		try {
			$khash = $this->request->getVar('khash');
			$alasan = $this->request->getVar('alasan');
			$update = $this->db->table('t_terapi_obat')->where('KHASH', $khash)->update(['ALASAN_TIDAKLAYANI' => $alasan]);
			if ($update === false) throw new \Exception('Alasan gagal diupdate');
			$update = $this->db->table('t_terapi_obat_racikan')->where('KHASH', $khash)->update(['ALASAN_TIDAKLAYANI' => $alasan]);
			if ($update === false) throw new \Exception('Alasan gagal diupdate');
			$db->transCommit();
			return $this->response->setJSON(['status' => true, 'message' => 'Alasan Berhasil di Simpan']);
		} catch (\Exception $e) {
			$db->transRollback();
			return $this->response->setStatusCode(500)->setJSON(['error' => $e->getMessage()]);
		}
	}
	public function simpan_resepobat()
	{
		$dbfarmasi = \Config\Database::connect('dbfarmasi');
		$dbfarmasi->transBegin();
		$db = \Config\Database::connect();
		$db->transBegin();
		try {
			$this->assertBillingPasienBelumLunas(['idx' => $this->request->getPost('idx')]);
			$obat = $this->mfarmasi->saveResepObat($db, $dbfarmasi);
			if ($obat['status'] === false) throw new \Exception($obat['message']);
			$racik = $this->mfarmasi->saveResepObatRacik($db, $dbfarmasi);
			if ($racik['status'] === false) throw new \Exception($racik['message']);
			$dbfarmasi->transCommit();
			$db->transCommit();
			return $this->response->setJSON(['status' => true, 'message' => 'Resep Berhasil di Simpan']);
		} catch (\Exception $e) {
			$dbfarmasi->transRollback();
			$db->transRollback();
			return $this->response->setStatusCode(500)->setJSON(['error' => $e->getMessage()]);
		}
	}
	public function update_statusresepobat()
	{
		$idx = trim($this->request->getPost('idx'));
		$idp = trim($this->request->getPost('idp'));
		$khash = trim($this->request->getPost('khash'));
		$jenisRawat = $this->request->getPost('jenis_rawat');
		$totalAll = $this->request->getPost('total_all') ?? null;
		$jkn = $this->request->getPost('jkn') ?? 0;
		$where = [
			'IDXDAFTAR' => $idx,
			'IDXPASIEN' => $idp,
			'KHASH' => $khash
		];
		try {
			$this->assertBillingPasienBelumLunas(['idx' => $idx]);
			$resepStore = $this->mfarmasi->storeResepPenjualan($where, $jkn, $jenisRawat, $totalAll);
			if ($resepStore['status'] === false) throw new \Exception($resepStore['message']);
			return $this->response->setJSON(['status' => true, 'message' => $resepStore['message']]);
		} catch (\Exception $e) {
			return $this->response->setStatusCode(500)->setJSON(['error' => $e->getMessage()]);
		}
	}
	public function list_resep_khash_pending()
	{
		try {
			$tables = ['t_terapi_obat', 't_terapi_obat_racikan'];
			$khashes = [];
			$rajal = [];
			$ranap = [];

			foreach ($tables as $table) {
				$rows = $this->db->table($table)
					->select('KHASH, JENIS_RAWAT')
					->where('STATUSID', 1)
					->where('KHASH IS NOT NULL', null, false)
					->where('KHASH !=', '')
					->groupStart()
					->where('ALASAN_TIDAKLAYANI IS NULL', null, false)
					->orWhere('ALASAN_TIDAKLAYANI', '')
					->groupEnd()
					->groupStart()
					->where('ISDIKERJAKAN !=', 1)
					->orWhere('ISDIKERJAKAN IS NULL', null, false)
					->groupEnd()
					->groupBy('KHASH, JENIS_RAWAT')
					->get()
					->getResultArray();

				foreach ($rows as $row) {
					$khashes[] = $row['KHASH'];
					if (in_array((string) $row['JENIS_RAWAT'], ['2', '3'], true)) {
						$rajal[$row['KHASH']] = true;
					}
					if ((string) $row['JENIS_RAWAT'] === '4') {
						$ranap[$row['KHASH']] = true;
					}
				}
			}

			return $this->response->setJSON([
				'status' => true,
				'data' => array_values(array_unique($khashes)),
				'summary' => [
					'rajal' => count($rajal),
					'ranap' => count($ranap),
				],
			]);
		} catch (\Exception $e) {
			return $this->response->setStatusCode(500)->setJSON(['error' => $e->getMessage()]);
		}
	}
	//e: Action Resep

	//s : Penjualan Obat Rajal
	public function penjualanobatrajal()
	{
		$data['response'] = session()->getFlashdata();
		$menuid = 292;
		if (!$this->isLoggedIn()) {
			return redirect()->to('/login');
		}

		if (!$this->hasMenuAccess($menuid)) {
			return redirect()->to(base_url('warning/alert/2'));
		}

		$data['content_title'] = 'Penjualan Obat Rajal';
		$data['menunav'] =  $this->lapp->menu_navigation(self::FARMASI_MENU_ID);
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['main_content'] = '';
		$data['add_js'] = '';
		$socket = new Lsocket();
		$data['js_notif'] = $socket->js_notif('farmasi');

		return view($this->vfolder . 'transaksi/penjualan_rajal_view', $data);
	}
	public function penjualanrajal_getdata()
	{
		$tbl = "t_billing_obat a";
		$column_order = ['a.ID', 'a.KODE_RM', 'b.NOMR', 'a.NOTRX_PENJUALAN', 'c.NAMA', 'd.NAMA', 'e.NAMA', 'a.TGL_PENJUALAN', 'f.NAMA', 'a.TOTAL', 'a.STATUS'];
		$column_search = ['a.KODE_RM', 'a.NORESEP', 'b.NOMR', 'a.NOTRX_PENJUALAN', 'c.NAMA', 'd.NAMA', 'e.NAMA', 'f.NAMA', 'a.STATUS'];
		$order = ['a.NOTRX_PENJUALAN' => 'DESC'];
		$addwhere = "(a.JENIS_RAWAT = '2' OR a.JENIS_RAWAT = '3') AND a.ISOBAT = '1'";
		if ($this->request->getPost()) {
			$lists = $this->mdt->get_dt_penjualan_rajal($tbl, $column_search, $column_order, $order, $addwhere);
			$data = [];
			$no = $this->request->getPost("start");
			foreach ($lists as $arow) {
				$no++;
				$row = [];
				$row[0] = $no;
				$row[1] = $arow->KODE_RM . ' (' . $arow->NORESEP . ')';
				$row[2] = $arow->NOMR;
				$row[3] = $arow->NOTRX_PENJUALAN;
				$row[4] = $arow->PASIEN . ' <span class="badge bg-primary">' . $arow->JENISKELAMIN . '</span>';
				$row[5] = $arow->CARABAYAR;
				$row[6] = $arow->NAMAPOLY;
				$row[7] = dateformatindo($arow->TGL_PENJUALAN, 92);
				$row[8] = $arow->NAMADEPO;
				$row[9] = $this->helper->formatRupiah($arow->TOTAL);
				$statusClass = ['pending' => 'secondary', 'proses' => 'warning', 'final' => 'success', 'ambil' => 'primary'];
				$statusLabel = ['pending' => 'Pending', 'proses' => 'Proses', 'final' => 'Selesai', 'ambil' => 'Diambil'];
				$row[10] = '<span class="badge badge-' . ($statusClass[$arow->STATUS] ?? 'secondary') . '">' . ($statusLabel[$arow->STATUS] ?? ucfirst($arow->STATUS)) . '</span>';
				$hasretur = 0;
				if ($arow->STATUS == 'final' || $arow->STATUS == 'ambil') {
					$hasretur = $this->dbfarmasi->table('t_retur_obat')
						->where(['ID_BILLING_OBAT' => $arow->ID, 'STATUS' => 'proses'])
						->countAllResults();
				}
				if ($hasretur > 0) {
					$row['DT_RowClass'] = 'table-warning';
				}
				$btn_act = '<a href="#" id="btndetail" data-id="' . enc_dec(1, $arow->ID) . '" class="btn btn-info btn-xs"><i class="fa fa-info-circle"></i></a> ';
				if ($arow->STATUS == 'final' || $arow->STATUS == 'ambil') $btn_act .= '<a href="#" id="btnretur" data-khash="' . $arow->KHASH . '" class="btn btn-warning btn-xs"><i class="fa fa-info-circle"></i> Retur</a> ';
				$row[11] = $btn_act;
				$data[] = $row;
			}
			$output = [
				"draw" => $this->request->getPost('draw'),
				"recordsTotal" => $this->mdt->count_all_penjualan_rajal($tbl, $addwhere),
				"recordsFiltered" => $this->mdt->count_filtered_penjualan_rajal($tbl, $column_search, $column_order, $order, $addwhere),
				"data" => $data
			];
			echo json_encode($output);
		}
	}
	public function penjualanrajal_detail()
	{
		$menuid = 292;
		if (!$this->isLoggedIn()) {
			return redirect()->to('/login');
		}
		if (!$this->hasMenuAccess($menuid)) {
			return redirect()->to(base_url('warning/alert/2'));
		}
		$id = enc_dec(2, $this->request->getVar('id'));
		$data = $this->detailPenjualan($id);

		$data['content_title'] = 'Penjualan Obat Rajal';
		$data['menunav'] =  $this->lapp->menu_navigation(self::FARMASI_MENU_ID);
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['main_content'] = '';
		return view($this->vfolder . 'transaksi/penjualan_detail_rajal', $data);
	}
	//e: Penjualan Obat Rajal

	//s : Penjualan Obat Ranap
	public function penjualanobatranap()
	{
		$data['response'] = session()->getFlashdata();
		$menuid = 293;
		if (!$this->isLoggedIn()) {
			return redirect()->to('/login');
		}

		if (!$this->hasMenuAccess($menuid)) {
			return redirect()->to(base_url('warning/alert/2'));
		}

		$data['content_title'] = 'Penjualan Obat Ranap';
		$data['menunav'] =  $this->lapp->menu_navigation(self::FARMASI_MENU_ID);
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['main_content'] = '';
		$data['add_js'] = '';
		$socket = new Lsocket();
		$data['js_notif'] = $socket->js_notif('farmasi');

		return view($this->vfolder . 'transaksi/penjualan_ranap_view', $data);
	}
	public function penjualanranap_getdata()
	{
		$tbl = "t_billing_obat a";
		$column_order = ['a.ID', 'a.KODE_RM', 'b.NOMR', 'a.NOTRX_PENJUALAN', 'c.NAMA', 'd.NAMA', 'f.NAMA', 'e.NOTT', 'a.TGL_PENJUALAN', 'g.NAMA', 'a.TOTAL', 'a.STATUS'];
		$column_search = ['a.KODE_RM', 'a.NORESEP', 'b.NOMR', 'a.NOTRX_PENJUALAN', 'c.NAMA', 'd.NAMA', 'f.NAMA', 'g.NAMA', 'a.STATUS'];
		$order = ['a.NOTRX_PENJUALAN' => 'DESC'];
		$addwhere = "a.JENIS_RAWAT = '4' AND a.STATUS != 'pending' AND ISOBAT = '1'";
		if ($this->request->getPost()) {
			$lists = $this->mdt->get_dt_penjualan_ranap($tbl, $column_search, $column_order, $order, $addwhere);
			$data = [];
			$no = $this->request->getPost("start");
			foreach ($lists as $arow) {
				$no++;
				$row = [];
				$row[0] = $no;
				$row[1] = $arow->KODE_RM . ' (' . $arow->NORESEP . ')';
				$row[2] = $arow->NOMR;
				$row[3] = $arow->NOTRX_PENJUALAN;
				$row[4] = $arow->PASIEN . ' <span class="badge bg-primary">' . $arow->JENISKELAMIN . '</span>';
				$row[5] = $arow->CARABAYAR;
				$row[6] = $arow->NAMARUANG;
				$row[7] = $arow->NOTTRUANG;
				$row[8] = dateformatindo($arow->TGL_PENJUALAN, 92);
				$row[9] = $arow->NAMADEPO;
				$row[10] = $this->helper->formatRupiah($arow->TOTAL);
				$statusClass = ['pending' => 'secondary', 'proses' => 'warning', 'final' => 'success', 'ambil' => 'primary'];
				$statusLabel = ['pending' => 'Pending', 'proses' => 'Proses', 'final' => 'Selesai', 'ambil' => 'Diambil'];
				$row[11] = '<span class="badge badge-' . ($statusClass[$arow->STATUS] ?? 'secondary') . '">' . ($statusLabel[$arow->STATUS] ?? ucfirst($arow->STATUS)) . '</span>';
				$hasretur = 0;
				if ($arow->STATUS == 'final' || $arow->STATUS == 'ambil') {
					$hasretur = $this->dbfarmasi->table('t_retur_obat')
						->where(['ID_BILLING_OBAT' => $arow->ID, 'STATUS' => 'proses'])
						->countAllResults();
				}
				if ($hasretur > 0) {
					$row['DT_RowClass'] = 'table-warning';
				}
				$btn_act = '<a href="#" id="btndetail" data-id="' . enc_dec(1, $arow->ID) . '" class="btn btn-info btn-xs"><i class="fa fa-info-circle"></i></a> ';
				if ($arow->STATUS == 'final' || $arow->STATUS == 'ambil') $btn_act .= '<a href="#" id="btnretur" data-khash="' . $arow->KHASH . '" class="btn btn-warning btn-xs"><i class="fa fa-info-circle"></i> Retur</a> ';
				$row[12] = $btn_act;
				$data[] = $row;
			}
			$output = [
				"draw" => $this->request->getPost('draw'),
				"recordsTotal" => $this->mdt->count_all_penjualan_ranap($tbl, $addwhere),
				"recordsFiltered" => $this->mdt->count_filtered_penjualan_ranap($tbl, $column_search, $column_order, $order, $addwhere),
				"data" => $data
			];
			echo json_encode($output);
		}
	}
	public function penjualanranap_detail()
	{
		$menuid = 293;
		if (!$this->isLoggedIn()) {
			return redirect()->to('/login');
		}
		if (!$this->hasMenuAccess($menuid)) {
			return redirect()->to(base_url('warning/alert/2'));
		}

		$id = enc_dec(2, $this->request->getVar('id'));
		$data = $this->detailPenjualan($id, false);

		$data['content_title'] = 'Penjualan Obat Ranap';
		$data['menunav'] =  $this->lapp->menu_navigation(self::FARMASI_MENU_ID);
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['main_content'] = '';
		return view($this->vfolder . 'transaksi/penjualan_detail_ranap', $data);
	}
	//e: Penjualan Obat Ranap

	//s : Penjualan BMHP ALKES Rajal
	public function penjualanalkesrajal()
	{
		$menuid = 225;
		if (!$this->isLoggedIn()) {
			return redirect()->to('/login');
		}

		if (!$this->hasMenuAccess($menuid)) {
			return redirect()->to(base_url('warning/alert/2'));
		}

		$data['content_title'] = 'Penjualan Bmhp & Alkes Rajal';
		$data['menunav'] =  $this->lapp->menu_navigation(self::FARMASI_MENU_ID);
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['main_content'] = '';
		$data['add_js'] = '';
		$socket = new Lsocket();
		$data['js_notif'] = $socket->js_notif('farmasi');

		return view($this->vfolder . 'transaksi/penjualanalkes_rajal_view', $data);
	}
	public function form_penjualanalkesrajal()
	{
		$menuid = 225;
		$data['idx'] = $this->request->getVar('idx');
		$data['idp'] = $this->request->getVar('idp');
		$data['khash'] = $this->request->getVar('khash');
		$where = [
			'p.IDXDAFTAR' => $data['idx'],
			'p.IDXPASIEN' => $data['idp']
		];
		$pasien = $this->db->table('t_pendaftaran p')->select('p.NORAWAT, p.KDPOLY, p.DPJP, cb.NAMA as CARABAYAR, cb.JKN')
			->join('m_carabayar cb', 'p.IDCARABAYAR = cb.ID')
			->where($where)->get()->getRowArray();
		$data['pasien'] = $pasien;
		$data['jenisrawat'] = $pasien['KDPOLY'] == '14' ? 2 : 3;
		$depoPilih = $this->dbfarmasi->table('f_depo')->where('UNIT', $pasien['KDPOLY'])->get()->getRowArray();
		if (empty($depoPilih)) return redirect()->to(base_url('warning/alert/3?message=Depo unit ini belum ditambahkan, silahkan hubungi unit farmasi'));
		$depo['id'] = $depoPilih['ID'];
		$depo['nama'] = $depoPilih['NAMA'];
		$data['depo'] = $depo;
		$idalkes = '';
		if (!empty($data['khash'])) {
			$data['alkes'] = $this->dbfarmasi->table('t_billing_obat bo')
				->select('bod.*')
				->join('t_billing_obat_detail bod', 'bod.ID_BILLING_OBAT = bo.ID')
				->where('bo.KHASH', $data['khash'])
				->get()->getResultArray();
			$detailAlkes = array();
			if (!empty($data['alkes'])) {
				foreach ($data['alkes'] as $alkes) {
					$idalkes = $alkes['ID_BILLING_OBAT'];
					$detailAlkes[] = $this->mfarmasi->qobat_stokdepo($alkes['KODE_OBAT'], $depo['id'], '')->getResultArray()[0] ?? [];
				}
			}
			$data['detailalkes'] = $detailAlkes;
		}
		$data['idalkes'] = $idalkes;
		$data['content_title'] = 'Bmhp & Alkes Rajal';
		$data['menunav'] =  $this->lapp->menu_navigation(self::FARMASI_MENU_ID);
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['main_content'] = '';
		$data['add_js'] = '';
		$socket = new Lsocket();
		$data['js_notif'] = $socket->js_notif('farmasi');
		return view($this->vfolder . 'transaksi/penjualanalkes_rajal_update', $data);
	}
	public function penjualanalkesrajal_getdata()
	{
		$tbl = "t_billing_obat a";
		$column_order = ['a.ID', 'a.NOTRX_PENJUALAN', 'b.NOMR', 'c.NAMA', 'd.NAMA', 'e.NAMA', 'a.TGL_PENJUALAN', 'f.NAMA', 'a.TOTAL', 'a.STATUS'];
		$column_search = ['a.NOTRX_PENJUALAN', 'b.NOMR', 'c.NAMA', 'd.NAMA', 'e.NAMA', 'f.NAMA'];
		$order = ['a.NOTRX_PENJUALAN' => 'DESC'];
		$addwhere = "(a.JENIS_RAWAT = '2' OR a.JENIS_RAWAT = '3') AND a.ISOBAT = '0'";
		if ($this->request->getPost()) {
			$lists = $this->mdt->get_dt_penjualan_rajal($tbl, $column_search, $column_order, $order, $addwhere);
			$data = [];
			$no = $this->request->getPost("start");
			$allalkes = $this->request->getPost("allalkes");
			foreach ($lists as $arow) {
				$no++;
				$edit = base_url('farmasilogistik/form_penjualanalkesrajal?idx=' . $arow->IDXDAFTAR . '&idp=' . $arow->IDXPASIEN . '&khash=' . $arow->KHASH);
				$row = [];
				$row[0] = $no;
				$row[1] = $arow->NOTRX_PENJUALAN;
				$row[2] = $arow->NOMR;
				$row[3] = $arow->PASIEN . ' <span class="badge bg-primary">' . $arow->JENISKELAMIN . '</span>';
				$row[4] = $arow->CARABAYAR;
				$row[5] = $arow->NAMAPOLY;
				$row[6] = dateformatindo($arow->TGL_PENJUALAN, 92);
				$row[7] = $arow->NAMADEPO;
				$row[8] = $this->helper->formatAngka($arow->TOTAL);
				$row[9] = $arow->STATUS == 'final' ? 'Selesai' : 'Proses';
				$hasretur = 0;
				if ($arow->STATUS == 'final') {
					$hasretur = $this->dbfarmasi->table('t_retur_obat')
						->where(['ID_BILLING_OBAT' => $arow->ID, 'STATUS' => 'proses'])
						->countAllResults();
				}
				if ($hasretur > 0) {
					$row['DT_RowClass'] = 'table-warning';
				}
				$btn_act = '<a href="#" id="btndetail" data-id="' . enc_dec(1, $arow->ID) . '" class="btn btn-info btn-xs"><i class="fa fa-info-circle"></i></a> ';
				if ($arow->STATUS == 'proses' && $allalkes == '0') $btn_act .= '<a href="' . $edit . '" id="btnedit" class="btn btn-info btn-xs"><i class="fa fa-edit"></i></a> ';
				$row[10] = $btn_act;
				$data[] = $row;
			}
			$output = [
				"draw" => $this->request->getPost('draw'),
				"recordsTotal" => $this->mdt->count_all_penjualan_rajal($tbl, $addwhere),
				"recordsFiltered" => $this->mdt->count_filtered_penjualan_rajal($tbl, $column_search, $column_order, $order, $addwhere),
				"data" => $data
			];
			echo json_encode($output);
		}
	}
	public function penjualanalkesrajal_detail()
	{
		$menuid = 292;
		if (!$this->isLoggedIn()) {
			return redirect()->to('/login');
		}
		if (!$this->hasMenuAccess($menuid)) {
			return redirect()->to(base_url('warning/alert/2'));
		}

		$id = enc_dec(2, $this->request->getVar('id'));
		$data = $this->detailPenjualan($id);
		$data['allalkes'] = $this->request->getVar('allalkes');

		$data['content_title'] = 'Penjualan Bmhp & Alkes Rajal';
		$data['menunav'] =  $this->lapp->menu_navigation(self::FARMASI_MENU_ID);
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['main_content'] = '';
		return view($this->vfolder . 'transaksi/penjualanalkes_detail_rajal', $data);
	}
	//e : Penjualan BMHP ALKES Rajal

	//s : Penjualan BMHP ALKES Ranap
	public function penjualanalkesranap()
	{
		$menuid = 225;
		if (!$this->isLoggedIn()) {
			return redirect()->to('/login');
		}

		if (!$this->hasMenuAccess($menuid)) {
			return redirect()->to(base_url('warning/alert/2'));
		}

		$data['content_title'] = 'Penjualan Bmhp & Alkes Ranap';
		$data['menunav'] =  $this->lapp->menu_navigation(self::FARMASI_MENU_ID);
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['main_content'] = '';
		$data['add_js'] = '';
		$socket = new Lsocket();
		$data['js_notif'] = $socket->js_notif('farmasi');

		return view($this->vfolder . 'transaksi/penjualanalkes_ranap_view', $data);
	}
	public function form_penjualanalkesranap()
	{
		$menuid = 225;
		$data['idx'] = $this->request->getVar('idx');
		$data['idp'] = $this->request->getVar('idp');
		$data['khash'] = $this->request->getVar('khash');
		$where = [
			'a.IDXDAFTAR' => $data['idx'],
			'a.IDXPASIEN' => $data['idp']
		];
		$pasien = $this->db->table('t_admission a')->select('a.NORAWAT, a.IDRUANG, a.NOTT, r.KODERUANG_UNIT, r.RUANG_UNIT, cb.NAMA as CARABAYAR, cb.JKN')
			->join('m_carabayar cb', 'a.KDCARABAYAR = cb.ID')
			->join('m_ruang r', 'a.IDRUANG = r.ID')
			->where($where)->get()->getRowArray();
		$data['pasien'] = $pasien;
		$data['jenisrawat'] = 4;
		$depoPilih = $this->dbfarmasi->table('f_depo')->where('UNIT', $pasien['KODERUANG_UNIT'])->get()->getRowArray();
		if (empty($depoPilih)) return redirect()->to(base_url('warning/alert/3?message=Depo unit ini belum ditambahkan, silahkan hubungi unit farmasi'));
		$depo['id'] = $depoPilih['ID'];
		$depo['nama'] = $depoPilih['NAMA'];
		$data['depo'] = $depo;
		$idalkes = '';
		if (!empty($data['khash'])) {
			$data['alkes'] = $this->dbfarmasi->table('t_billing_obat bo')
				->select('bod.*')
				->join('t_billing_obat_detail bod', 'bod.ID_BILLING_OBAT = bo.ID')
				->where('bo.KHASH', $data['khash'])
				->get()->getResultArray();
			$detailAlkes = array();
			if (!empty($data['alkes'])) {
				foreach ($data['alkes'] as $alkes) {
					$idalkes = $alkes['ID_BILLING_OBAT'];
					$detailAlkes[] = $this->mfarmasi->qobat_stokdepo($alkes['KODE_OBAT'], $depo['id'], '')->getResultArray()[0] ?? [];
				}
			}
			$data['detailalkes'] = $detailAlkes;
		}
		$data['idalkes'] = $idalkes;
		$data['content_title'] = 'Bmhp & Alkes Ranap';
		$data['menunav'] =  $this->lapp->menu_navigation(self::FARMASI_MENU_ID);
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['main_content'] = '';
		$data['add_js'] = '';
		$socket = new Lsocket();
		$data['js_notif'] = $socket->js_notif('farmasi');
		return view($this->vfolder . 'transaksi/penjualanalkes_ranap_update', $data);
	}
	public function penjualanalkesranap_getdata()
	{
		$tbl = "t_billing_obat a";
		$column_order = ['a.ID', 'a.NOTRX_PENJUALAN', 'b.NOMR', 'c.NAMA', 'd.NAMA', 'f.NAMA', 'e.NOTT', 'a.TGL_RESEP', 'f.RUANG_UNIT'];
		$column_search = ['a.NOTRX_PENJUALAN', 'b.NOMR', 'c.NAMA', 'd.NAMA', 'f.NAMA', 'g.NAMA'];
		$order = ['a.NOTRX_PENJUALAN' => 'DESC'];
		$addwhere = "a.JENIS_RAWAT = 4 AND a.ISOBAT = 0";
		if ($this->request->getPost()) {
			$lists = $this->mdt->get_dt_penjualan_ranap($tbl, $column_search, $column_order, $order, $addwhere);
			$data = [];
			$no = $this->request->getPost("start");
			$allalkes = $this->request->getPost("allalkes");
			foreach ($lists as $arow) {
				$no++;
				$edit = base_url('farmasilogistik/form_penjualanalkesranap?idx=' . $arow->IDXDAFTAR . '&idp=' . $arow->IDXPASIEN . '&khash=' . $arow->KHASH);
				$row = [];
				$row[0] = $no;
				$row[1] = $arow->NOTRX_PENJUALAN;
				$row[2] = $arow->NOMR;
				$row[3] = $arow->PASIEN . ' <span class="badge bg-primary">' . $arow->JENISKELAMIN . '</span>';
				$row[4] = $arow->CARABAYAR;
				$row[5] = $arow->NAMARUANG;
				$row[6] = $arow->NOTTRUANG;
				$row[7] = dateformatindo($arow->TGL_PENJUALAN, 92);
				$row[8] = $arow->NAMADEPO;
				$row[9] = $this->helper->formatAngka($arow->TOTAL);
				$row[10] = $arow->STATUS == 'final' ? 'Selesai' : 'Proses';
				$hasretur = 0;
				if ($arow->STATUS == 'final') {
					$hasretur = $this->dbfarmasi->table('t_retur_obat')
						->where(['ID_BILLING_OBAT' => $arow->ID, 'STATUS' => 'proses'])
						->countAllResults();
				}
				if ($hasretur > 0) {
					$row['DT_RowClass'] = 'table-warning';
				}
				$btn_act = '<a href="#" id="btndetail" data-id="' . enc_dec(1, $arow->ID) . '" class="btn btn-info btn-xs"><i class="fa fa-info-circle"></i></a> ';
				if ($arow->STATUS == 'proses' && $allalkes == '0') $btn_act .= '<a href="' . $edit . '" id="btnedit" class="btn btn-info btn-xs"><i class="fa fa-edit"></i></a> ';
				$row[11] = $btn_act;
				$data[] = $row;
			}
			$output = [
				"draw" => $this->request->getPost('draw'),
				"recordsTotal" => $this->mdt->count_all_penjualan_ranap($tbl, $addwhere),
				"recordsFiltered" => $this->mdt->count_filtered_penjualan_ranap($tbl, $column_search, $column_order, $order, $addwhere),
				"data" => $data
			];
			echo json_encode($output);
		}
	}
	public function penjualanalkesranap_detail()
	{
		$menuid = 292;
		$id = enc_dec(2, $this->request->getVar('id'));
		$data = $this->detailPenjualan($id);
		$data['allalkes'] = $this->request->getVar('allalkes');

		$data['content_title'] = 'Penjualan Bmhp & Alkes Ranap';
		$data['menunav'] =  $this->lapp->menu_navigation(self::FARMASI_MENU_ID);
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['main_content'] = '';
		return view($this->vfolder . 'transaksi/penjualanalkes_detail_ranap', $data);
	}
	//e : Penjualan BMHP ALKES Ranap

	//s : Hutang Obat
	public function hutang_obat()
	{
		$data['response'] = session()->getFlashdata();
		$menuid = 292;
		if (!$this->isLoggedIn()) {
			return redirect()->to('/login');
		}

		if (!$this->hasMenuAccess($menuid)) {
			return redirect()->to(base_url('warning/alert/2'));
		}

		$data['content_title'] = 'Hutang Obat Pasien';
		$data['menunav'] =  $this->lapp->menu_navigation(self::FARMASI_MENU_ID);
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['main_content'] = '';
		$data['add_js'] = '';
		$socket = new Lsocket();
		$data['js_notif'] = $socket->js_notif('farmasi');

		return view($this->vfolder . 'transaksi/penjualan_hutangobat_view', $data);
	}
	public function penjualan_hutangobat()
	{
		$data = [];
		return view($this->vfolder . 'transaksi/datatables/penjualanhutangobat', $data);
	}
	public function hutangobat_getdata()
	{
		$tbl = "t_billing_obat a";
		$column_order = ['a.ID', 'a.NOTRX_PENJUALAN', 'b.NOMR', 'c.NAMA', 'd.NAMA', 'a.TGL_PENJUALAN', 'f.NAMA', 'obathutang.OBAT_HUTANG', 'a.TOTAL_HUTANG'];
		$column_search = ['b.NOMR', 'a.NOTRX_PENJUALAN', 'c.NAMA', 'd.NAMA', 'f.NAMA', 'obathutang.OBAT_HUTANG'];
		$order = ['a.NOTRX_PENJUALAN' => 'DESC'];
		$addwhere = "(a.TOTAL_HUTANG IS NOT NULL AND a.TOTAL_HUTANG != '0') AND a.ISOBAT = '1' AND a.STATUS IN('final', 'ambil')";
		if ($this->request->getPost()) {
			$lists = $this->mdt->get_dt_penjualan_rajal($tbl, $column_search, $column_order, $order, $addwhere);
			$data = [];
			$no = $this->request->getPost("start");
			foreach ($lists as $arow) {
				$no++;
				$row = [];
				$row[0] = $no;
				$row[1] = $arow->NOTRX_PENJUALAN;
				$row[2] = $arow->NOMR;
				$row[3] = $arow->PASIEN . ' <span class="badge bg-primary">' . $arow->JENISKELAMIN . '</span>';
				$row[4] = $arow->CARABAYAR;
				$row[5] = dateformatindo($arow->TGL_PENJUALAN, 92);
				$row[6] = $arow->NAMADEPO;
				$row[7] = nl2br(esc($arow->OBAT_HUTANG ?? ''));
				$row[8] = $this->helper->formatRupiah($arow->TOTAL_HUTANG);
				$btn_act = '<a href="#" id="btndetail" data-id="' . enc_dec(1, $arow->ID) . '" data-history="' . enc_dec(1, 0) . '" class="btn btn-info btn-xs"><i class="fa fa-info-circle"></i></a> ';
				$row[9] = $btn_act;
				$data[] = $row;
			}
			$output = [
				"draw" => $this->request->getPost('draw'),
				"recordsTotal" => $this->mdt->count_all_penjualan_rajal($tbl, $addwhere),
				"recordsFiltered" => $this->mdt->count_filtered_penjualan_rajal($tbl, $column_search, $column_order, $order, $addwhere),
				"data" => $data
			];
			echo json_encode($output);
		}
	}
	public function penjualanhutangobat_detail()
	{
		$id = enc_dec(2, $this->request->getVar('id'));
		$history = enc_dec(2, $this->request->getVar('history'));
		$data['history'] = $history;
		$addwhere = [
			'a.ID' => $id,
		];
		$table = $history == '0' ? 't_billing_obat as a' : 't_hutang_obat as a';
		$get = $this->mfarmasi->detail_penjualan($table, $addwhere);
		if ($history == '0') {
			$hutang = $this->dbfarmasi->table('t_billing_obat_detail bod')->select('bod.*, o.KODE_OBAT as KODEOBAT')
				->join('t_billing_obat bo', 'bo.ID = bod.ID_BILLING_OBAT')
				->join('f_obat o', 'o.ID = bod.KODE_OBAT')
				->where(['bo.ID' => $id, 'bod.JUMLAH_HUTANG !=' => '0'])
				->get()->getResultArray();
		} else {
			$hutang = $this->dbfarmasi->table('t_hutang_obat_detail hod')->select('hod.*, bod.ISRACIK, bod.RACIKKE, bod.JUMLAH_RACIK, bod.BENTUK_RACIK, o.KODE_OBAT as KODEOBAT')
				->join('t_billing_obat_detail bod', 'bod.ID = hod.IDBILL_DETAIL')
				->join('t_hutang_obat ho', 'ho.ID = hod.IDHUTANG')
				->join('f_obat o', 'o.ID = hod.KODE_OBAT')
				->where('ho.ID', $id)->get()->getResultArray();
		}
		$menuid = 292;
		$batchexpired = $this->mfarmasi->detail_batchexpired($hutang);
		$data['content_title'] = 'Detail Hutang Obat';
		$data['menunav'] =  $this->lapp->menu_navigation(self::FARMASI_MENU_ID);
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['main_content'] = '';
		$data['penjualan'] = $get;
		$data['hutang'] = $hutang;
		$data['batch'] = $batchexpired['batch'];
		$data['expired'] = $batchexpired['expired'];
		return view($this->vfolder . 'transaksi/penjualanhutangobat_detail', $data);
	}
	public function penjualanhutangobat_save()
	{
		try {
			$update = $this->mfarmasi->saveHutangObat();
			if ($update['status'] == false) throw new \Exception($update['message']);
			return $this->response->setJSON(['status' => true, 'message' => $update['message']]);
		} catch (\Exception $e) {
			return $this->response->setStatusCode(500)->setJSON(['error' => $e->getMessage()]);
		}
	}
	public function history_hutangobat()
	{
		$data = [];
		return view($this->vfolder . 'transaksi/datatables/historyhutangobat', $data);
	}
	public function historyhutangobat_getdata()
	{
		$tbl = "t_hutang_obat a";
		$column_order = ['a.ID', 'a.KODE_TRX', 'b.NOMR', 'c.NAMA', 'd.NAMA', 'a.CREATED_DATE', 'f.NAMA', 'a.TOTAL', 'a.STATUS'];
		$column_search = ['b.NOMR', 'a.KODE_TRX', 'c.NAMA', 'd.NAMA', 'f.NAMA', 'a.STATUS'];
		$order = ['a.KODE_TRX' => 'DESC'];
		$addwhere = [];
		if ($this->request->getPost()) {
			$lists = $this->mdt->get_dt_penjualan_rajal($tbl, $column_search, $column_order, $order, $addwhere);
			$data = [];
			$no = $this->request->getPost("start");
			foreach ($lists as $arow) {
				$no++;
				$row = [];
				$row[0] = $no;
				$row[1] = $arow->KODE_TRX;
				$row[2] = $arow->NOMR;
				$row[3] = $arow->PASIEN . ' <span class="badge bg-primary">' . $arow->JENISKELAMIN . '</span>';
				$row[4] = $arow->CARABAYAR;
				$row[5] = dateformatindo($arow->CREATED_DATE, 92);
				$row[6] = $arow->NAMADEPO;
				$row[7] = $this->helper->formatRupiah($arow->TOTAL);
				$row[8] = $arow->STATUS === 'batal'
					? '<span class="badge badge-danger">BATAL</span><br><small>' . esc($arow->ALASAN_BATAL ?? '') . '</small>'
					: '<span class="badge badge-success">FINAL</span>';
				$btn_act = '<a href="#" id="btndetail" data-id="' . enc_dec(1, $arow->ID) . '" data-history="' . enc_dec(1, 1) . '" class="btn btn-info btn-xs"><i class="fa fa-info-circle"></i></a> ';
				$detailTidakValid = $this->dbfarmasi->table('t_hutang_obat_detail')
					->where('IDHUTANG', $arow->ID)
					->groupStart()
					->where('BISA_DIBATALKAN !=', 1)
					->orWhere('BISA_DIBATALKAN IS NULL', null, false)
					->groupEnd()
					->countAllResults();
				if ($arow->STATUS === 'final' && $detailTidakValid === 0) {
					$btn_act .= '<a href="#" id="btnbatalhutang" data-id="' . enc_dec(1, $arow->ID) . '" class="btn btn-danger btn-xs" title="Batalkan pelunasan"><i class="fa fa-times"></i></a>';
				}
				$row[9] = $btn_act;
				$data[] = $row;
			}
			$output = [
				"draw" => $this->request->getPost('draw'),
				"recordsTotal" => $this->mdt->count_all_penjualan_rajal($tbl, $addwhere),
				"recordsFiltered" => $this->mdt->count_filtered_penjualan_rajal($tbl, $column_search, $column_order, $order, $addwhere),
				"data" => $data
			];
			echo json_encode($output);
		}
	}

	public function batal_hutangobat()
	{
		try {
			$id = (int)enc_dec(2, $this->request->getPost('id'));
			$alasan = trim((string)$this->request->getPost('alasan'));
			$result = $this->mfarmasi->batalHutangObat($id, $alasan);
			if ($result['status'] === false) throw new \Exception($result['message']);
			return $this->response->setJSON($result);
		} catch (\Throwable $e) {
			return $this->response->setStatusCode(500)->setJSON(['error' => $e->getMessage()]);
		}
	}
	//e : Hutang Obat

	//s : Penjualan Obat Iter
	public function penjualanobatiter()
	{
		$data['response'] = session()->getFlashdata();
		$menuid = 681;
		if (!$this->isLoggedIn()) {
			return redirect()->to('/login');
		}

		if (!$this->hasMenuAccess($menuid)) {
			return redirect()->to(base_url('warning/alert/2'));
		}

		$data['content_title'] = 'Penjualan Obat Iterasi';
		$data['menunav'] =  $this->lapp->menu_navigation(self::FARMASI_MENU_ID);
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['main_content'] = '';
		$data['add_js'] = '';
		$socket = new Lsocket();
		$data['js_notif'] = $socket->js_notif('farmasi');

		return view($this->vfolder . 'transaksi/penjualan_iter_view', $data);
	}
	public function penjualaniter_getdata()
	{
		$tbl = "t_billing_obat a";
		$column_order = ['a.ID', 'b.NO_SEP', 'a.NOTRX_PENJUALAN', 'c.NAMA', 'a.TGL_PENJUALAN', 'f.NAMA'];
		$column_search = ['b.NO_SEP', 'a.NOTRX_PENJUALAN', 'c.NAMA', 'd.NAMA', 'f.NAMA'];
		$order = ['a.NOTRX_PENJUALAN' => 'DESC'];
		$addwhere = "a.JENIS_RAWAT IS NULL AND ITERASIKE IS NOT NULL";
		if ($this->request->getPost()) {
			$lists = $this->mdt->get_dt_penjualan_rajal($tbl, $column_search, $column_order, $order, $addwhere);
			$data = [];
			$no = $this->request->getPost("start");
			foreach ($lists as $arow) {
				$ambil = base_url('farmasilogistik/ambilobat?id=' . enc_dec(1, $arow->ID) . '&ambil=' . enc_dec(1, 1) . '&rawat=' . enc_dec(1, 'iter'));
				$btlambil = base_url('farmasilogistik/ambilobat?id=' . enc_dec(1, $arow->ID) . '&ambil=' . enc_dec(1, 0) . '&rawat=' . enc_dec(1, 'iter'));
				$no++;
				$row = [];
				$row[0] = $no;
				$row[1] = $arow->NOTRX_PENJUALAN;
				$row[2] = $arow->ITERASIKE;
				$row[3] = $arow->NO_SEP;
				$row[4] = $arow->PASIEN . ' <span class="badge bg-primary">' . $arow->JENISKELAMIN . '</span>';
				$row[5] = dateformatindo($arow->TGL_PENJUALAN, 92);
				$row[6] = $arow->NAMADEPO;
				$btn_act = '<a href="#" id="btndetail" data-id="' . enc_dec(1, $arow->ID) . '" class="btn btn-info btn-xs"><i class="fa fa-info-circle"></i></a> ';
				if ($arow->STATUS == 'final') {
					$btn_act .= '<a href="' . $ambil . '" onclick="return confirm(\'Apakah Anda yakin ingin obat ini diambil?\')" class="btn btn-primary btn-xs"><i class="fa fa-handshake"></i> Ambil</a> ';
				} elseif ($arow->STATUS == 'ambil') {
					$btn_act .= '<a href="' . $btlambil . '" onclick="return confirm(\'Apakah Anda yakin ingin obat ini batal diambil?\')" class="btn btn-danger btn-xs"><i class="fa fa-times"></i> Batal Ambil</a> ';
				}
				$row[7] = $btn_act;
				$data[] = $row;
			}
			$output = [
				"draw" => $this->request->getPost('draw'),
				"recordsTotal" => $this->mdt->count_all_penjualan_rajal($tbl, $addwhere),
				"recordsFiltered" => $this->mdt->count_filtered_penjualan_rajal($tbl, $column_search, $column_order, $order, $addwhere),
				"data" => $data
			];
			echo json_encode($output);
		}
	}
	public function penjualaniter_detail()
	{
		$menuid = 681;
		if (!$this->isLoggedIn()) {
			return redirect()->to('/login');
		}

		if (!$this->hasMenuAccess($menuid)) {
			return redirect()->to(base_url('warning/alert/2'));
		}

		$id = enc_dec(2, $this->request->getVar('id'));

		$addwhere = [
			'a.ID' => $id,
		];
		$get = $this->mfarmasi->detail_penjualan('t_billing_obat as a', $addwhere);

		if ($get[0]['STATUS'] == 'proses') {
			$selBatch = $this->mfarmasi->selectBatchPenjualan($id, 1);
			$data['status'] = $selBatch['status'] == 'true' ? 1 : 0;
			$data['message'] = $selBatch['message'];
		}

		$where = [
			'ID_BILLING_OBAT' => $id
		];

		$dataObat = $this->mfarmasi->detail_obatresep($where);

		$batchexpired = $this->mfarmasi->detail_batchexpired($dataObat);

		$data['content_title'] = 'Penjualan Obat Iter';
		$data['menunav'] =  $this->lapp->menu_navigation(self::FARMASI_MENU_ID);
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['main_content'] = '';
		$data['penjualan'] = $get;
		$data['list_obat'] = $dataObat;
		$data['batch'] = $batchexpired['batch'];
		$data['expired'] = $batchexpired['expired'];
		return view($this->vfolder . 'transaksi/penjualan_detail_iter', $data);
	}
	//e: Penjualan Obat Iter

	//s : Penjualan Non-Pasien
	public function penjualannonpasien()
	{
		$data['response'] = session()->getFlashdata();
		$menuid = 670;
		if (!$this->isLoggedIn()) {
			return redirect()->to('/login');
		}

		if (!$this->hasMenuAccess($menuid)) {
			return redirect()->to(base_url('warning/alert/2'));
		}

		$data['content_title'] = 'Penjualan Obat Non-Pasien';
		$data['menunav'] =  $this->lapp->menu_navigation(self::FARMASI_MENU_ID);
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['main_content'] = '';
		$data['add_js'] = '';
		$socket = new Lsocket();
		$data['js_notif'] = $socket->js_notif('farmasi');

		return view($this->vfolder . 'transaksi/penjualan_nonpasien_view', $data);
	}
	public function penjualannonpasien_getdata()
	{
		$tbl = "t_billing_obat a";
		$column_order = ['a.ID', 'a.NOTRX_PENJUALAN', 'a.NAMA_PASIEN', 'a.TGL_PENJUALAN'];
		$column_search = ['a.NOTRX_PENJUALAN', 'a.NAMA_PASIEN'];
		$order = ['a.NOTRX_PENJUALAN' => 'DESC'];
		$addwhere = 'a.NON_PASIEN = 1';
		if ($this->request->getPost()) {
			$lists = $this->mdt->get_dt_penjualan_rajal($tbl, $column_search, $column_order, $order, $addwhere);
			$data = [];
			$no = $this->request->getPost("start");
			foreach ($lists as $arow) {
				$no++;
				$linkedit = base_url('farmasilogistik/penjualannonpasien_edit?id=' . enc_dec(1, $arow->ID));
				$nota = base_url('farmasilogistik/penjualan_print?khash=' . $arow->KHASH);
				$row = [];
				$row[0] = $no;
				$row[1] = $arow->NOTRX_PENJUALAN;
				$row[2] = $arow->NAMA_PASIEN;
				$row[3] = dateformatindo($arow->TGL_PENJUALAN, 92);
				$row[4] = $this->helper->formatRupiah($arow->TOTALOBAT);
				$btn_act = '<a href="#" id="btndetail" data-id="' . enc_dec(1, $arow->ID) . '" class="btn btn-info btn-xs"><i class="fa fa-info-circle"></i></a> ';
				if ($arow->STATUS == 'final' || $arow->STATUS == 'ambil') {
					$btn_act .= '<a href="' . $nota . '" target="_blank" class="btn btn-default btn-xs"><i class="fa fa-print"></i> Nota</a> ';
				}
				if ($arow->STATUS == 'proses') {
					$btn_act .= '<a href="' . $linkedit . '" class="btn btn-primary btn-xs"><i class="fa fa-edit"></i></a> ';
				}
				$row[5] = $btn_act;
				$data[] = $row;
			}
			$output = [
				"draw" => $this->request->getPost('draw'),
				"recordsTotal" => $this->mdt->count_all_penjualan_rajal($tbl, $addwhere),
				"recordsFiltered" => $this->mdt->count_filtered_penjualan_rajal($tbl, $column_search, $column_order, $order, $addwhere),
				"data" => $data
			];
			echo json_encode($output);
		}
	}
	public function penjualannonpasien_edit()
	{
		$data['id'] = enc_dec(2, $this->request->getVar('id')) ?? null;
		$menuid = 670;
		$data['content_title'] = 'Penjualan Obat Non-Pasien';
		$data['menunav'] =  $this->lapp->menu_navigation(self::FARMASI_MENU_ID);
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['rutes'] = rute_obat();
		$data['main_content'] = '';
		$data['add_js'] = '';
		$socket = new Lsocket();
		$data['js_notif'] = $socket->js_notif('farmasi');

		$data['billing'] = $this->dbfarmasi->table('t_billing_obat')->where('ID', $data['id'])->get(1)->getRowArray();
		$getObat = $this->mfarmasi->detail_obatresep(['a.ID_BILLING_OBAT' => $data['id'], 'a.ISRACIK' => '0']);
		$getObatRacik = $this->mfarmasi->detail_obatresep(['a.ID_BILLING_OBAT' => $data['id'], 'a.ISRACIK' => '1']);
		$depo = '2';
		$detailObat = array();
		if (!empty($getObat)) {
			foreach ($getObat as $index => $obat) {
				$dObat = $this->mfarmasi->qobat_stokdepo($obat['KODE_OBAT'], $depo, '')->getResultArray()[0];
				$detailObat[$index] = $dObat;
			}
		}
		$detailRacik = array();
		$jumlahRacik = array();
		$racikke = 1;
		$count = 1;
		if (!empty($getObatRacik)) {
			foreach ($getObatRacik as $racik) {
				if ($racik['RACIKKE'] == $racikke) {
					$dRacik = $this->mfarmasi->qobat_stokdepo($racik['KODE_OBAT'], $depo, '')->getResultArray()[0];
					$detailRacik[$racikke - 1][$count - 1] = $dRacik;
					$jumlahRacik[$racikke - 1] = $count;
					$count++;
				} else {
					$racikke = $racik['RACIKKE'];
					$count = 1;
					$dRacik = $this->mfarmasi->qobat_stokdepo($racik['KODE_OBAT'], $depo, '')->getResultArray()[0];
					$detailRacik[$racikke - 1][$count - 1] = $dRacik;
					$jumlahRacik[$racikke - 1] = $count;
					$count++;
				}
			}
		}

		$totalRacik = $this->dbfarmasi->table('t_billing_obat_detail')
			->where(['ID_BILLING_OBAT' => $data['id'], 'ISRACIK' => '1'])
			->orderBy('RACIKKE', 'DESC')->get(1)->getRowArray();
		$data['dataObat'] = $getObat;
		$data['dataObatRacik'] = $getObatRacik;
		$data['detailObat'] = $detailObat;
		$data['detailRacik'] = $detailRacik;
		$data['jumlahRacik'] = $jumlahRacik;
		$data['totalRacik'] = $totalRacik;
		$data['depo'] = $depo;
		return view($this->vfolder . 'transaksi/penjualan_nonpasien_edit', $data);
	}
	public function penjualannonpasien_save()
	{
		if ($this->request->getPost('save')) {
			try {
				$update = $this->mfarmasi->storePenjualanNonpasien();
				if ($update['status'] === false) {
					throw new \Exception($update['message']);
				}
				return $this->response->setJSON(['status' => true, 'message' => 'Penjualan Non Pasien Berhasil Dibuat']);
			} catch (\Exception $e) {
				return $this->response->setStatusCode(500)->setJSON(['error' => $e->getMessage()]);
			}
		}
	}
	public function penjualannonpasien_detail()
	{
		$menuid = 670;
		if (!$this->isLoggedIn()) {
			return redirect()->to('/login');
		}

		if (!$this->hasMenuAccess($menuid)) {
			return redirect()->to(base_url('warning/alert/2'));
		}

		$data['id'] = enc_dec(2, $this->request->getVar('id'));
		$data['farmasi'] = $this->request->getVar('farmasi') ?? false;

		$where = [
			'a.ID_BILLING_OBAT' => $data['id']
		];

		$dataObat = $this->mfarmasi->detail_obatresep($where);

		$dataBilling = $this->dbfarmasi->table('t_billing_obat')->where('ID', $data['id'])->get(1)->getRowArray();

		if ($dataBilling['STATUS'] == 'proses') {
			$selBatch = $this->mfarmasi->selectBatchPenjualan($data['id'], 0);
			$data['status'] = $selBatch['status'] == 'true' ? 1 : 0;
			$data['message'] = $selBatch['message'];
		}

		$billingdb = $this->dbfarmasi->table('t_billing_obat_detail')->select('ID_BILLING_OBAT as ID, SUM(TOTAL) as TOTAL')->where('ID_BILLING_OBAT', $data['id'])->get()->getRowArray();
		if ($billingdb['TOTAL'] != $dataBilling['TOTAL']) {
			$this->dbfarmasi->table('t_billing_obat')->where('ID', $data['id'])->update(['TOTAL' => $billingdb['TOTAL']]);
		}

		$batchexpired = $this->mfarmasi->detail_batchexpired($dataObat);

		$data['content_title'] = 'Penjualan Obat Non Pasien';
		$data['menunav'] =  $this->lapp->menu_navigation(self::FARMASI_MENU_ID);
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['main_content'] = '';
		$data['list_obat'] = $dataObat;
		$data['billing'] = $dataBilling;
		$data['batch'] = $batchexpired['batch'];
		$data['expired'] = $batchexpired['expired'];
		return view($this->vfolder . 'transaksi/penjualan_detail_nonpasien', $data);
	}
	//e : Penjualan Non-Pasien

	//s: Label Penjualan Obat
	public function print_labelobat()
	{
		$raw = $this->request->getGet('data');
		$idp = $this->request->getGet('idp');
		$idx = $this->request->getGet('idx');
		$norawat = $this->request->getGet('norawat');
		$pairs = explode(',', $raw);
		$idMap = [];
		$budMap = [];
		foreach ($pairs as $p) {
			[$id, $bud] = explode('|', $p);
			$idMap[] = $id;
			$budMap[$id] = $bud;
		}
		$ids = implode(',', $idMap);
		$data['bud'] = $budMap;
		$data['norawat'] = $norawat;
		$data['obat'] = $this->mfarmasi->detail_obatpenjualan("b.IDXDAFTAR='{$idx}' AND b.IDXPASIEN='{$idp}' AND a.ID in({$ids})");
		return view($this->vfolder . 'print/label_obat', $data);
	}
	//e: Label Penjualan Obat

	//s: Action Penjualan
	private function detailPenjualan($id, $rajal = true, $retur = false, $khash = '')
	{
		$addwhere = $retur ? ['a.KHASH' => $khash] : ['a.ID' => $id];
		$get = $this->mfarmasi->detail_penjualan('t_billing_obat as a', $addwhere);
		$id = $retur ? ($get[0]['ID'] ?? '') : $id;
		$data['idbill'] = $id;
		$data['kode_rm'] = $get[0]['KODE_RM'];
		$data['idp'] = $get[0]['IDXPASIEN'];
		$data['idx'] = $get[0]['IDXDAFTAR'];
		$data['statusbill'] = $get[0]['STATUS'];
		$data['panggil_antrian'] = 0;
		if ($rajal && $data['statusbill'] == 'final') {
			$antrean = $this->dbfarmasi->table('t_billing_obat a')
				->select('ar.TANGGAL, af.STATUS')
				->join('esirs_rshasta.t_pendaftaran b', 'b.IDXDAFTAR = a.IDXDAFTAR AND b.IDXPASIEN = a.IDXPASIEN', 'left')
				->join('esirs_rshasta_antrian.antrian_register ar', 'ar.ID = b.ID_ANTREAN', 'left')
				->join('esirs_rshasta_antrian.antrian_farmasi af', 'af.IDREG_ANTRIAN = ar.ID', 'left')
				->where('a.ID', $id)
				->orderBy('af.ID', 'DESC')
				->get()->getRowArray();
			$data['panggil_antrian'] = (($antrean['STATUS'] ?? '') == 'siap' && ($antrean['TANGGAL'] ?? '') == date('Y-m-d')) ? 1 : 0;
		}
		$data['hasretur'] = 0;
		if ($data['statusbill'] == 'proses' && !$retur) {
			$selBatch = $this->mfarmasi->selectBatchPenjualan($id, $rajal == true ? $get[0]['JKN'] : $get[0]['JKN_RANAP']);
			$data['status'] = $selBatch['status'] == 'true' ? 1 : 0;
			$data['message'] = $selBatch['message'];
		}
		$where = $retur ? ['a.ID_BILLING_OBAT' => $id, 'a.ISRACIK' => '0', 'a.JUMLAH !=' => '0'] : ['a.ID_BILLING_OBAT' => $id];
		$dataObat = $this->mfarmasi->detail_obatresep($where);
		$batchexpired = $this->mfarmasi->detail_batchexpired($dataObat);
		$data['penjualan'] = $get;
		$data['list_obat'] = $dataObat;
		$data['batch'] = $batchexpired['batch'];
		$data['expired'] = $batchexpired['expired'];
		return $data;
	}
	public function pendingpenjualan()
	{
		$khash = $this->request->getVar('khash');
		$rawat = enc_dec(2, $this->request->getVar('rawat'));
		try {
			$this->assertBillingPasienBelumLunas(['khash' => $khash]);
			$pending = $this->mfarmasi->pendingPenjualan($khash);
		} catch (\Throwable $e) {
			$pending = ['status' => false, 'message' => $e->getMessage()];
		}
		if ($this->request->getMethod() === 'post') {
			if (!$pending['status']) return $this->response->setStatusCode(500)->setJSON(['error' => $pending['message']]);
			return $this->response->setJSON(['status' => true, 'message' => $pending['message']]);
		}
		session()->setFlashdata('status', $pending['status']);
		session()->setFlashdata('message', $pending['message']);

		if ($rawat == 'rajal') return redirect()->to(base_url('farmasilogistik/penjualanobatrajal'));
		else return redirect()->to(base_url('farmasilogistik/penjualanobatranap'));
	}
	public function update_penjualan_farmasi()
	{
		try {
			$this->assertBillingPasienBelumLunas(['khash' => $this->request->getPost('khash')]);
			$update = $this->mfarmasi->selesaiPenjualan();
			if ($update['status'] === false) throw new \Exception($update['message']);
			return $this->response->setJSON(['status' => true, 'message' => $update['message']]);
		} catch (\Exception $e) {
			return $this->response->setStatusCode(500)->setJSON(['error' => $e->getMessage()]);
		}
	}
	public function ambilobat()
	{
		$id = enc_dec(2, $this->request->getVar('id'));
		$ambil = enc_dec(2, $this->request->getVar('ambil'));
		$rawat = enc_dec(2, $this->request->getVar('rawat'));
		$panggil = $this->request->getVar('panggil') != '' ? enc_dec(2, $this->request->getVar('panggil')) : 0;
		$update = $this->mfarmasi->ambilObat($id, $ambil);
		if ($update['status'] && $ambil == 1 && $panggil == 1) {
			$updatePanggil = $this->panggilAntrianFarmasiByBilling($id);
			if ($updatePanggil['status'] === false) {
				$update = $updatePanggil;
			}
		}
		if ($this->request->getMethod() === 'post') {
			if (!$update['status']) return $this->response->setStatusCode(500)->setJSON(['error' => $update['message']]);
			return $this->response->setJSON(['status' => true, 'message' => $update['message']]);
		}
		session()->setFlashdata('status', $update['status'] ? 1 : 0);
		session()->setFlashdata('message', $update['message']);

		if ($rawat == 'rajal') return redirect()->to(base_url('farmasilogistik/penjualanobatrajal'));
		elseif ($rawat == 'ranap') return redirect()->to(base_url('farmasilogistik/penjualanobatranap'));
		elseif ($rawat == 'iter') return redirect()->to(base_url('farmasilogistik/penjualanobatiter'));
		else return redirect()->to(base_url('farmasilogistik/penjualannonpasien'));
	}

	private function panggilAntrianFarmasiByBilling($idBilling)
	{
		try {
			$antrean = $this->dbfarmasi->table('t_billing_obat a')
				->select('ar.ANTRIAN, af.ID AS IDFARMASI, af.STATUS AS STATUSFARMASI, af.JAM_MULAI')
				->join('esirs_rshasta.t_pendaftaran b', 'b.IDXDAFTAR = a.IDXDAFTAR AND b.IDXPASIEN = a.IDXPASIEN', 'left')
				->join('esirs_rshasta_antrian.antrian_register ar', 'ar.ID = b.ID_ANTREAN', 'left')
				->join('esirs_rshasta_antrian.antrian_farmasi af', 'af.IDREG_ANTRIAN = ar.ID', 'left')
				->where('a.ID', $idBilling)
				->orderBy('af.ID', 'DESC')
				->get()
				->getRowArray();
			if (empty($antrean['IDFARMASI']) || $antrean['STATUSFARMASI'] != 'siap') {
				return ['status' => true, 'message' => 'Ambil Resep Obat Berhasil di Proses'];
			}
			$split = explode('-', $antrean['ANTRIAN']);
			$code = $split[0] ?? '';
			$nomor = $split[1] ?? '';
			$jamPanggil = new \DateTime();
			$jamMulai = new \DateTime($antrean['JAM_MULAI']);
			$interval = $jamMulai->diff($jamPanggil);
			$selisihDetik = ($interval->h * 3600) + ($interval->i * 60) + $interval->s;
			$selisihValue = "{$interval->h} Jam {$interval->i} Menit {$interval->s} Detik";
			$update = $this->dbantrian->table('antrian_farmasi')
				->where('ID', $antrean['IDFARMASI'])
				->update([
					'STATUS' => 'terpanggil',
					'JAM_PANGGIL' => $jamPanggil->format('Y-m-d H:i:s'),
					'SELISIH_DETIK' => $selisihDetik,
					'SELISIH_VALUE' => $selisihValue,
				]);
			if ($update === false) {
				throw new \Exception('Gagal memanggil antrean farmasi');
			}
			$lsocket = new Lsocket();
			$socket = $lsocket->sendSocket([
				'queue_id' => rand(),
				'action' => 'call-farmasi',
				'nomor' => $nomor,
				'code' => $code,
			], 'updateQueueFarmasi');
			$result = json_decode($socket, true);
			if (isset($result['status']) && $result['status'] == false) {
				throw new \Exception('Socket error: ' . ($result['message'] ?? ''));
			}
			return ['status' => true, 'message' => 'Ambil Resep Obat dan panggil antrean berhasil di proses'];
		} catch (\Exception $e) {
			return ['status' => false, 'message' => $e->getMessage()];
		}
	}
	public function penjualan_print()
	{
		$khash = $this->request->getGet('khash');
		$data['all'] = $this->request->getGet('all') ?? 1;
		$data['transaksi'] = $this->dbfarmasi->table('t_billing_obat a')->select('a.*, b.FIRSTNAME, b.LASTNAME, b.GELAR_BELAKANG, b.GELAR_DEPAN, c.fullname as DPJP')
			->join('esirs_rshasta.employees b', 'b.ID = a.CREATED_BY', 'left')
			->join('esirs_rshasta.v_alldokter c', 'c.ID = a.KODE_DOKTER', 'left')
			->where('a.KHASH', $khash)->get()->getRowArray();
		if (!$data['transaksi']) {
			session()->setFlashdata('status', 0);
			session()->setFlashdata('message', 'Transaksi tidak ditemukan untuk menampilkan nota penjualan ini');
			return redirect()->back();
		}
		$data['detailObat'] = $this->dbfarmasi->table('t_billing_obat_detail')->where('ID_BILLING_OBAT', $data['transaksi']['ID'])->get()->getResultArray();
		return view($this->vfolder . 'print/struk_penjualan', $data);
	}
	public function simpan_alkes()
	{
		try {
			$save = $this->mfarmasi->saveAlkes();
			if ($save['status'] === false) throw new \Exception($save['message']);
			return $this->response->setJSON(['status' => true, 'message' => $save['message']]);
		} catch (\Exception $e) {
			return $this->response->setStatusCode(500)->setJSON(['error' => $e->getMessage()]);
		}
	}
	private function assertBillingPasienBelumLunas(array $identifier = []): void
	{
		$idx = $identifier['idx'] ?? null;
		$rawat = null;

		if (!empty($idx)) {
			$resepobat = $this->db->table('t_terapi_obat')
				->select('JENIS_RAWAT')
				->where('IDXDAFTAR', $idx)
				->where('JENIS_RAWAT IS NOT NULL')
				->get()->getRowArray();
			$rawat = $resepobat['JENIS_RAWAT'] ?? null;
			if (empty($rawat)) {
				$resepracik = $this->db->table('t_terapi_obat_racikan')
					->select('JENIS_RAWAT')
					->where('IDXDAFTAR', $idx)
					->where('JENIS_RAWAT IS NOT NULL')
					->get()->getRowArray();
				$rawat = $resepracik['JENIS_RAWAT'] ?? null;
			}
		}
		if (empty($idx) && !empty($identifier['id_retur_obat'])) {
			$retur = $this->dbfarmasi->table('t_retur_obat')
				->select('IDXDAFTAR, JENIS_RAWAT')
				->where('ID', $identifier['id_retur_obat'])
				->get()->getRowArray();
			$idx = $retur['IDXDAFTAR'];
			$rawat = $retur['JENIS_RAWAT'];
		}
		if (empty($idx) && !empty($identifier['khash'])) {
			$billing = $this->dbfarmasi->table('t_billing_obat')
				->select('IDXDAFTAR, JENIS_RAWAT')
				->where('KHASH', $identifier['khash'])
				->get()->getRowArray();
			$idx = $billing['IDXDAFTAR'];
			$rawat = $billing['JENIS_RAWAT'];
		}

		if (empty($rawat)) return;

		if ($rawat == '4') {
			$sudahLunas = $this->db->table('t_billing a')
				->select('a.*')
				->join('t_admission b', 'b.IDXDAFTAR = a.IDXDAFTAR', 'left')
				->where([
					'a.IDXDAFTAR' => $idx,
					'a.STATUS'    => 'SELESAI',
					'a.LUNAS'     => 1,
					'b.STATUSID'  => 2
				])
				->countAllResults() > 0;
		} else {
			$sudahLunas = $this->db->table('t_billing a')
				->select('a.*')
				->join('t_pendaftaran b', 'b.IDXDAFTAR = a.IDXDAFTAR', 'left')
				->where([
					'a.IDXDAFTAR' => $idx,
					'a.STATUS'    => 'SELESAI',
					'a.LUNAS'     => 1,
					'b.STATUS_KELUAR!='  => ''
				])
				->countAllResults() > 0;
		}

		if ($sudahLunas) {
			throw new \RuntimeException(
				'Transaksi farmasi tidak dapat diproses atau dibatalkan karena pasien sudah lunas di kasir.'
			);
		}
	}
	//e: Action Penjualan

	//s : Retur Obat
	public function returobatrajal()
	{
		$menuid = 310;
		if (!$this->isLoggedIn()) {
			return redirect()->to('/login');
		}

		if (!$this->hasMenuAccess($menuid)) {
			return redirect()->to(base_url('warning/alert/2'));
		}

		$data['content_title'] = 'Retur Obat Rajal';
		$data['menunav'] =  $this->lapp->menu_navigation(self::FARMASI_MENU_ID);
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['main_content'] = '';
		$data['add_js'] = '';
		$socket = new Lsocket();
		$data['js_notif'] = $socket->js_notif('farmasi');

		return view($this->vfolder . 'transaksi/retur_rajal_view', $data);
	}
	public function returobatrajal_getdata()
	{
		$tbl = "t_retur_obat a";
		$column_order = ['a.ID', 'a.KODE_TRX', 'b.NOMR', 'c.NAMA', 'd.NAMA', 'e.NAMA', 'a.CREATED_DATE', 'f.NAMA'];
		$column_search = ['b.NOMR', 'a.KODE_TRX', 'c.NAMA', 'd.NAMA', 'e.NAMA', 'f.NAMA'];
		$order = ['a.KODE_TRX' => 'DESC'];
		$addwhere = "(a.JENIS_RAWAT = '2' OR a.JENIS_RAWAT = '3')";
		if ($this->request->getPost()) {
			$lists = $this->mdt->get_dt_penjualan_rajal($tbl, $column_search, $column_order, $order, $addwhere);
			$data = [];
			$no = $this->request->getPost("start");
			$allretur = $this->request->getPost("allretur");
			foreach ($lists as $arow) {
				$no++;
				$nota = base_url('farmasilogistik/returobat_print?id=' . $arow->ID);
				$row = [];
				$row[0] = $no;
				$row[1] = $arow->KODE_TRX;
				$row[2] = $arow->NOMR;
				$row[3] = $arow->PASIEN . ' <span class="badge bg-primary">' . $arow->JENISKELAMIN . '</span>';
				$row[4] = $arow->CARABAYAR;
				$row[5] = $arow->NAMAPOLY;
				$row[6] = dateformatindo($arow->CREATED_DATE, 92);
				$row[7] = $arow->NAMADEPO;
				$row[8] = $this->helper->formatAngka($arow->TOTAL);
				$row[9] = $this->helper->status_retur()[$arow->STATUS];
				$btn_act = '<a href="#" id="btndetail" data-id="' . enc_dec(1, $arow->ID) . '" class="btn btn-info btn-xs"><i class="fa fa-info-circle"></i></a> ';
				if ($arow->STATUS == 'final') $btn_act .= '<a href="' . $nota . '" target="_blank" id="btnprint" class="btn btn-secondary btn-xs"><i class="fa fa-print"></i> Nota</a> ';
				$row[10] = $btn_act;
				$data[] = $row;
			}
			$output = [
				"draw" => $this->request->getPost('draw'),
				"recordsTotal" => $this->mdt->count_all_penjualan_rajal($tbl, $addwhere),
				"recordsFiltered" => $this->mdt->count_filtered_penjualan_rajal($tbl, $column_search, $column_order, $order, $addwhere),
				"data" => $data
			];
			echo json_encode($output);
		}
	}
	public function returobatranap()
	{
		$menuid = 294;
		if (!$this->isLoggedIn()) {
			return redirect()->to('/login');
		}

		if (!$this->hasMenuAccess($menuid)) {
			return redirect()->to(base_url('warning/alert/2'));
		}

		$data['content_title'] = 'Retur Obat Ranap';
		$data['menunav'] =  $this->lapp->menu_navigation(self::FARMASI_MENU_ID);
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['main_content'] = '';
		$data['add_js'] = '';
		$socket = new Lsocket();
		$data['js_notif'] = $socket->js_notif('farmasi');

		return view($this->vfolder . 'transaksi/retur_ranap_view', $data);
	}
	public function returobatranap_getdata()
	{
		$tbl = "t_retur_obat a";
		$column_order = ['a.ID', 'a.KODE_TRX', 'b.NOMR', 'c.NAMA', 'd.NAMA', 'f.NAMA', 'a.CREATED_DATE', 'g.NAMA', 'a.TOTAL', 'a.STATUS'];
		$column_search = ['a.KODE_TRX', 'b.NOMR', 'c.NAMA', 'd.NAMA', 'f.NAMA'];
		$order = ['a.KODE_TRX' => 'DESC'];
		$addwhere = ['a.JENIS_RAWAT' => '4'];
		if ($this->request->getPost()) {
			$lists = $this->mdt->get_dt_penjualan_ranap($tbl, $column_search, $column_order, $order, $addwhere, true);
			$data = [];
			$no = $this->request->getPost("start");
			$allretur = $this->request->getPost("allretur");
			foreach ($lists as $arow) {
				$no++;
				$nota = base_url('farmasilogistik/returobat_print?id=' . $arow->ID);
				$row = [];
				$row[0] = $no;
				$row[1] = $arow->KODE_TRX;
				$row[2] = $arow->NOMR;
				$row[3] = $arow->PASIEN . ' <span class="badge bg-primary">' . $arow->JENISKELAMIN . '</span>';
				$row[4] = $arow->CARABAYAR;
				$row[5] = $arow->NAMARUANG;
				$row[6] = dateformatindo($arow->CREATED_DATE, 92);
				$row[7] = $arow->NAMADEPO;
				$row[8] = $this->helper->formatAngka($arow->TOTAL);
				$row[9] = $this->helper->status_retur()[$arow->STATUS];
				$btn_act = '<a href="#" id="btndetail" data-id="' . enc_dec(1, $arow->ID) . '" class="btn btn-info btn-xs"><i class="fa fa-info-circle"></i></a> ';
				if ($arow->STATUS == 'final') $btn_act .= '<a href="' . $nota . '" target="_blank" id="btnprint" class="btn btn-secondary btn-xs"><i class="fa fa-print"></i> Nota</a> ';
				$row[10] = $btn_act;
				$data[] = $row;
			}
			$output = [
				"draw" => $this->request->getPost('draw'),
				"recordsTotal" => $this->mdt->count_all_penjualan_rajal($tbl, $addwhere, true),
				"recordsFiltered" => $this->mdt->count_filtered_penjualan_rajal($tbl, $column_search, $column_order, $order, $addwhere, true),
				"data" => $data
			];
			echo json_encode($output);
		}
	}
	public function form_returrajal()
	{
		if (empty($this->request->getVar('khash'))) return redirect()->to(base_url('warning/alert/3?message=Parameter tidak ditemukan'));
		$khash = $this->request->getVar('khash');
		$data = $this->detailPenjualan(0, true, true, $khash);
		if (empty($data['statusbill']) || ($data['statusbill'] != 'final' && $data['statusbill'] != 'ambil')) return redirect()->to(base_url('warning/alert/3?message=Resep belum di proses oleh farmasi'));
		$data['returobat'] = $this->mfarmasi->detail_penjualan('t_retur_obat as a', ['a.KHASH' => $khash]);

		$menuid = 310;
		$data['content_title'] = 'Retur Obat Rajal';
		$data['menunav'] =  $this->lapp->menu_navigation(self::FARMASI_MENU_ID);
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['main_content'] = '';
		$data['add_js'] = '';
		$socket = new Lsocket();
		$data['js_notif'] = $socket->js_notif('farmasi');

		return view($this->vfolder . 'transaksi/retur_rajal_form', $data);
	}
	public function form_returranap()
	{
		if (empty($this->request->getVar('khash'))) return redirect()->to(base_url('warning/alert/3?message=Parameter tidak ditemukan'));
		$khash = $this->request->getVar('khash');
		$data = $this->detailPenjualan(0, false, true, $khash);
		if (empty($data['statusbill']) || ($data['statusbill'] != 'final' && $data['statusbill'] != 'ambil')) return redirect()->to(base_url('warning/alert/3?message=Resep belum di proses oleh farmasi'));
		$data['returobat'] = $this->mfarmasi->detail_penjualan('t_retur_obat as a', ['a.KHASH' => $khash]);

		$menuid = 294;
		$data['content_title'] = 'Retur Obat Ranap';
		$data['menunav'] =  $this->lapp->menu_navigation(self::FARMASI_MENU_ID);
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['main_content'] = '';
		$data['add_js'] = '';
		$socket = new Lsocket();
		$data['js_notif'] = $socket->js_notif('farmasi');

		return view($this->vfolder . 'transaksi/retur_ranap_form', $data);
	}
	public function returrajal_detail()
	{
		$menuid = 310;
		if (!$this->isLoggedIn()) {
			return redirect()->to('/login');
		}
		if (!$this->hasMenuAccess($menuid)) {
			return redirect()->to(base_url('warning/alert/2'));
		}

		$id = enc_dec(2, $this->request->getVar('id'));
		$addwhere = [
			'a.ID' => $id,
		];
		$get = $this->mfarmasi->detail_penjualan('t_retur_obat as a', $addwhere);
		$listObat = $this->mfarmasi->detail_obatretur('t_retur_obat_detail as a', ['a.IDRETUR' => $id]);
		$batchexpired = $this->mfarmasi->detail_batchexpired($listObat);
		$data['allretur'] = $this->request->getVar('allretur');
		$group = $this->db->table('employees e')
			->select('g.NAME')
			->join('user_level g', 'g.ID = e.LEVELID')
			->where('e.ID', session()->get('idp'))
			->get()->getRowArray();
		$verif = 1;
		if (in_array($group['NAME'], $this->helper->permission_group())) $verif = 1;
		$data['verif'] = $verif;

		$data['content_title'] = 'Detail Retur Obat Rajal';
		$data['menunav'] =  $this->lapp->menu_navigation(self::FARMASI_MENU_ID);
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['main_content'] = '';
		$data['penjualan'] = $get;
		$data['list_obat'] = $listObat;
		$data['batch'] = $batchexpired['batch'];
		$data['expired'] = $batchexpired['expired'];
		return view($this->vfolder . 'transaksi/retur_detail_rajal', $data);
	}
	public function returranap_detail()
	{
		$menuid = 294;
		if (!$this->isLoggedIn()) {
			return redirect()->to('/login');
		}
		if (!$this->hasMenuAccess($menuid)) {
			return redirect()->to(base_url('warning/alert/2'));
		}

		$id = enc_dec(2, $this->request->getVar('id'));
		$addwhere = [
			'a.ID' => $id,
		];
		$get = $this->mfarmasi->detail_penjualan('t_retur_obat as a', $addwhere);
		$listObat = $this->mfarmasi->detail_obatretur('t_retur_obat_detail as a', ['a.IDRETUR' => $id]);
		$batchexpired = $this->mfarmasi->detail_batchexpired($listObat);
		$data['allretur'] = $this->request->getVar('allretur');
		$group = $this->db->table('employees e')
			->select('g.NAME')
			->join('user_level g', 'g.ID = e.LEVELID')
			->where('e.ID', session()->get('idp'))
			->get()->getRowArray();
		$verif = 0;
		if (in_array($group['NAME'], $this->helper->permission_group())) $verif = 1;
		$data['verif'] = $verif;

		$data['content_title'] = 'Detail Retur Obat Ranap';
		$data['menunav'] =  $this->lapp->menu_navigation(self::FARMASI_MENU_ID);
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['main_content'] = '';
		$data['penjualan'] = $get;
		$data['list_obat'] = $listObat;
		$data['batch'] = $batchexpired['batch'];
		$data['expired'] = $batchexpired['expired'];
		return view($this->vfolder . 'transaksi/retur_detail_ranap', $data);
	}
	public function simpan_returobat()
	{
		try {
			$this->assertBillingPasienBelumLunas(['khash' => $this->request->getPost('khash')]);
			$model = $this->mfarmasi->saveReturObat();
			if ($model['status'] === false) throw new \Exception($model['message']);
			return $this->response->setJSON(['status' => true, 'message' => $model['message']]);
		} catch (\Exception $e) {
			return $this->response->setStatusCode(500)->setJSON(['error' => $e->getMessage()]);
		}
	}
	public function update_returobat()
	{
		try {
			$this->assertBillingPasienBelumLunas(['id_retur_obat' => $this->request->getPost('id')]);
			$model = $this->mfarmasi->updateReturObat();
			if ($model['status'] === false) throw new \Exception($model['message']);
			return $this->response->setJSON(['status' => true, 'message' => $model['message']]);
		} catch (\Exception $e) {
			return $this->response->setStatusCode(500)->setJSON(['error' => $e->getMessage()]);
		}
	}
	public function batal_returobat()
	{
		try {
			$id = (int)$this->request->getPost('id');
			if ($id <= 0) throw new \Exception('ID retur tidak valid.');
			$this->assertBillingPasienBelumLunas(['id_retur_obat' => $id]);
			$model = $this->mfarmasi->cancelReturObat($id);
			if ($model['status'] === false) throw new \Exception($model['message']);
			return $this->response->setJSON($model);
		} catch (\Throwable $e) {
			return $this->response->setStatusCode(422)->setJSON(['status' => false, 'message' => $e->getMessage()]);
		}
	}
	public function returobat_print()
	{
		$id = $this->request->getVar('id');
		$khash = $this->request->getVar('khash');
		$data = [];
		if (!empty($id)) {
			$data['transaksi'] = $this->dbfarmasi->table('t_retur_obat a')->select('a.*, b.FIRSTNAME, b.LASTNAME, b.GELAR_BELAKANG, b.GELAR_DEPAN, d.fullname as DPJP')
				->join('esirs_rshasta.employees b', 'b.ID = a.CREATED_BY', 'left')
				->join('t_billing_obat c', 'c.ID = a.ID_BILLING_OBAT', 'left')
				->join('esirs_rshasta.v_alldokter d', 'd.ID = c.KODE_DOKTER', 'left')
				->where('a.ID', $id)->get()->getRowArray();
			if (empty($data['transaksi'])) {
				session()->setFlashdata('status', 0);
				session()->setFlashdata('message', 'Transaksi tidak ditemukan untuk menampilkan nota retur ini');
				return redirect()->back();
			}
			$data['detailObat'] = $this->dbfarmasi->table('t_retur_obat_detail')->where('IDRETUR', $data['transaksi']['ID'])->get()->getResultArray();
		} elseif (!empty($khash)) {
			$data['transaksi'] = $this->dbfarmasi->table('t_retur_obat a')
				->select('c.NOTRX_PENJUALAN as KODE_TRX, c.TOTAL_RETUR as TOTAL, a.ID, a.UPDATED_DATE, a.UPDATED_BY, a.CREATED_DATE, a.CREATED_BY, a.IDXPASIEN, a.IDXDAFTAR, a.JENIS_RAWAT, b.FIRSTNAME, b.LASTNAME, b.GELAR_BELAKANG, b.GELAR_DEPAN, d.fullname as DPJP')
				->join('esirs_rshasta.employees b', 'b.ID = a.CREATED_BY', 'left')
				->join('t_billing_obat c', 'c.ID = a.ID_BILLING_OBAT', 'left')
				->join('esirs_rshasta.v_alldokter d', 'd.ID = c.KODE_DOKTER', 'left')
				->where('a.KHASH', $khash)->where('a.STATUS', 'final')->get()->getRowArray();
			if (empty($data['transaksi'])) {
				session()->setFlashdata('status', 0);
				session()->setFlashdata('message', 'Transaksi tidak ditemukan untuk menampilkan nota retur ini');
				return redirect()->back();
			}
			$data['detailObat'] = $this->dbfarmasi->table('t_retur_obat_detail a')
				->select('a.KODE_OBAT, a.NAMA_OBAT, a.HARGA, SUM(a.JUMLAHRETUR_VERIF) as JUMLAHRETUR_VERIF, SUM(a.TOTAL) as TOTAL')
				->join('t_retur_obat b', 'b.ID = a.IDRETUR')
				->where('b.KHASH', $khash)->where('b.STATUS', 'final')
				->groupBy('a.KODE_OBAT, a.NAMA_OBAT, a.HARGA')->get()->getResultArray();
		}
		return view($this->vfolder . 'print/nota_retur', $data);
	}
	//e: Retur Obat

	//s: Pengadaan Barang
	//s: Pemesanan Barang
	public function pemesananbarang()
	{
		$menuid = 303;
		if (!$this->isLoggedIn()) {
			return redirect()->to('/login');
		}

		if (!$this->hasMenuAccess($menuid)) {
			return redirect()->to(base_url('warning/alert/2'));
		}

		$data['content_title'] = 'Pemesanan Barang';
		$data['menunav'] =  $this->lapp->menu_navigation(self::FARMASI_MENU_ID);
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['main_content'] = '';
		$data['add_js'] = '';
		return view($this->vfolder . 'pembelian/pemesanan_barang_view', $data);
	}
	public function pemesananbarang_getdata()
	{
		$tbl = "t_pemesanan_barang a";
		$column_order = ['a.ID', 'a.KODE', 'b.NAMA', 'a.TANGGAL', 'a.CATATAN', 'a.STATUS', 'a.SUBMITTED_BY'];
		$column_search = ['a.KODE', 'b.NAMA', 'a.TANGGAL', 'a.CATATAN', 'a.STATUS'];
		$order = ['a.KODE' => 'DESC'];
		$addwhere = '';
		if ($this->request->getPost()) {
			$lists = $this->mdt->get_dt_pemesanan_barang($tbl, $column_search, $column_order, $order, $addwhere);
			$data = [];
			$no = $this->request->getPost("start");
			foreach ($lists as $arow) {
				$no++;
				$link_edit = base_url('farmasilogistik/form_pemesananbarang?id=' . enc_dec(1, $arow->ID));
				$lihat_surat = base_url('farmasilogistik/surat_pemesananbarang?id=' . enc_dec(1, $arow->ID) . '&type=' . enc_dec(1, 'lihat'));
				$row = [];
				$row[0] = $no;
				$row[1] = $arow->KODE;
				$row[2] = $arow->NAMA;
				$row[3] = dateformatindo($arow->TANGGAL, 71);
				$row[4] = $arow->CATATAN;
				$row[5] = $this->helper->status_pemesanan()[$arow->STATUS];
				$row[6] = $arow->SUBMITTED_BY ? $this->lib->get_nama_karyawan($arow->SUBMITTED_BY) : '';
				$btn_act = '<a href="#" id="btndetail" data-id="' . enc_dec(1, $arow->ID) . '" class="btn btn-secondary btn-xs"><i class="fa fa-info-circle"></i></a> ';
				if ($arow->STATUS == 'draft') $btn_act .= '<a href="' . $link_edit . '" class="btn btn-info btn-xs"><i class="fa fa-edit"></i></a> ';
				$btn_act .= '<a href="' . $lihat_surat . '" target="_blank" class="btn btn-secondary btn-xs"><i class="fa fa-print"></i> Surat Pesanan</a> ';
				$row[7] = $btn_act;
				$data[] = $row;
			}
			$output = [
				"draw" => $this->request->getPost('draw'),
				"recordsTotal" => $this->mdt->count_all_pemesanan_barang($tbl, $addwhere),
				"recordsFiltered" => $this->mdt->count_filtered_pemesanan_barang($tbl, $column_search, $column_order, $order, $addwhere),
				"data" => $data
			];
			echo json_encode($output);
		}
	}
	public function form_pemesananbarang()
	{
		$menuid = 303;
		$data['content_title'] = 'Pemesanan Barang';
		$data['menunav'] =  $this->lapp->menu_navigation(self::FARMASI_MENU_ID);
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['main_content'] = '';
		$data['add_js'] = '';
		if (!empty($this->request->getVar('id'))) {
			$data['id'] 		 = enc_dec(2, $this->request->getVar('id'));
			$listBarang 		 = $this->dbfarmasi->table('t_pemesanan_barang_detail')->where('ID_PESANAN', $data['id'])->get()->getResultArray();
			$pesanan             = $this->dbfarmasi->table('t_pemesanan_barang')->where('ID', $data['id'])->get()->getRowArray();
			$data['dataBarang']  = $listBarang;
			$data['pesanan']     = $pesanan;

			if ($data['pesanan']['STATUS'] == 'draft')
				return view($this->vfolder . 'pembelian/pemesanan_barang_form', $data);
			else
				return view($this->vfolder . 'pembelian/pemesanan_barang_view', $data);
		}
		return view($this->vfolder . 'pembelian/pemesanan_barang_form', $data);
	}
	public function simpan_pemesananbarang()
	{
		try {
			$model = $this->mfarmasi->savePemesananBarang();
			if ($model['status'] === false) throw new \Exception($model['message']);
			return $this->response->setJSON(['status' => true, 'message' => $model['message']]);
		} catch (\Exception $e) {
			return $this->response->setStatusCode(500)->setJSON(['error' => $e->getMessage()]);
		}
	}
	public function pemesananbarang_detail()
	{
		$data['id'] 		 = enc_dec(2, $this->request->getVar('id'));
		$listBarang 		 = $this->dbfarmasi->table('t_pemesanan_barang_detail')->where('ID_PESANAN', $data['id'])->get()->getResultArray();
		$pesanan             = $this->mfarmasi->pesanan_barang($data['id']);
		$data['dataBarang']  = $listBarang;
		$data['pesanan']     = $pesanan;
		$menuid = 303;
		$data['content_title'] = 'Pemesanan Barang';
		$data['menunav'] =  $this->lapp->menu_navigation(self::FARMASI_MENU_ID);
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['main_content'] = '';
		$data['add_js'] = '';
		return view($this->vfolder . 'pembelian/pemesanan_barang_detail', $data);
	}
	public function surat_pemesananbarang()
	{
		$menuid = 303;
		if (!$this->isLoggedIn()) {
			return redirect()->to('/login');
		}

		if (!$this->hasMenuAccess($menuid)) {
			return redirect()->to(base_url('warning/alert/2'));
		}
		$id = enc_dec(2, $this->request->getVar('id'));
		$type = enc_dec(2, $this->request->getVar('type'));

		if ($type == 'buat') {
			$submit = $this->mfarmasi->submit_pesanan_barang($id);
			if ($submit['status'] === false) {
				return redirect()->to(base_url('warning/alert/3?message=' . $submit['message']));
			}
		}

		$get = $this->mfarmasi->pesanan_barang($id);
		$listObat = $this->dbfarmasi->table('t_pemesanan_barang_detail')->where('ID_PESANAN', $id)->get()->getResultArray();

		$data['pesanan'] = $get;
		$data['list_obat'] = $listObat;
		return view($this->vfolder . 'print/surat_pesanan', $data);
	}
	public function generate_newfaktur()
	{
		try {
			$body = json_decode($this->request->getBody(), true);
			$id = $body['id'] ?? null;
			$generate = $this->mfarmasi->savePenerimaanBarang($id, true);
			if ($generate['status'] === false) throw new \Exception($generate['message']);
			return $this->response->setJSON(['status' => true, 'message' => $generate['message']]);
		} catch (\Exception $e) {
			return $this->response->setStatusCode(500)->setJSON(['error' => $e->getMessage()]);
		}
	}
	//e: Pemesanan Barang

	//s: Penerimaan Barang
	public function penerimaanbarang()
	{
		$menuid = 305;
		if (!$this->isLoggedIn()) {
			return redirect()->to('/login');
		}

		if (!$this->hasMenuAccess($menuid)) {
			return redirect()->to(base_url('warning/alert/2'));
		}

		$data['content_title'] = 'Penerimaan Barang';
		$data['menunav'] =  $this->lapp->menu_navigation(self::FARMASI_MENU_ID);
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['main_content'] = '';
		$data['add_js'] = '';
		return view($this->vfolder . 'pembelian/penerimaan_barang_view', $data);
	}
	public function penerimaanbarang_getdata()
	{
		$tbl = "t_penerimaan_barang a";
		$column_order = ['a.ID', 'a.KODE', 'c.KODE', 'a.NO_FAKTUR', 'b.NAMA', 'a.TGL_TERIMA', 'a.CATATAN', 'a.STATUS', 'a.RECEIVED_BY', 'a.TAGIHAN', 'a.SELISIH_TAGIHAN', 'a.TAGIHAN_FAKTUR'];
		$column_search = ['a.KODE', 'c.KODE', 'a.NO_FAKTUR', 'b.NAMA', 'a.TGL_TERIMA', 'a.CATATAN', 'a.STATUS'];
		$order = ['a.KODE' => 'DESC'];
		$addwhere = '';
		if ($this->request->getPost()) {
			$lists = $this->mdt->get_dt_penerimaan_barang($tbl, $column_search, $column_order, $order, $addwhere);
			$data = [];
			$no = $this->request->getPost("start");
			foreach ($lists as $arow) {
				$no++;
				$faktur = base_url('farmasilogistik/form_penerimaanbarang?id=' . enc_dec(1, $arow->ID));
				$row = [];
				$row[0] = $no;
				$row[1] = $arow->KODE;
				$row[2] = $arow->PESANAN;
				$row[3] = $arow->NO_FAKTUR;
				$row[4] = $arow->NAMA;
				$row[5] = $arow->TGL_TERIMA ? dateformatindo($arow->TGL_TERIMA, 71) : '';
				$row[6] = $arow->CATATAN;
				$row[7] = $this->helper->status_po()[$arow->STATUS];
				$row[8] = $arow->RECEIVED_BY ? $this->lib->get_nama_karyawan($arow->RECEIVED_BY) : '';
				$row[9] = $this->helper->formatAngka($arow->TAGIHAN);
				$row[10] = $this->helper->formatAngka($arow->SELISIH_TAGIHAN ?? 0);
				$row[11] = $this->helper->formatAngka($arow->TAGIHAN_FAKTUR ?? $arow->TAGIHAN);
				$btn_act = '<a href="#" id="btndetail" data-id="' . enc_dec(1, $arow->ID) . '" class="btn btn-secondary btn-xs"><i class="fa fa-info-circle"></i></a> ';
				if ($arow->STATUS == 'ordered') {
					$btn_act .= '<a href="' . $faktur . '" id="btnedit" class="btn btn-info btn-xs"><i class="fa fa-edit"></i> Input Faktur</a> ';
				} else {
					$btn_act .= '<a href="' . $faktur . '" id="btnedit" class="btn btn-info btn-xs"><i class="fa fa-edit"></i> Edit Faktur</a> ';
					$btn_act .= '<a href="#" id="btnretur" data-id="' . enc_dec(1, $arow->ID) . '" class="btn btn-warning btn-xs"><i class="fa fa-undo"></i> Retur</a> ';
				}
				$row[12] = $btn_act;
				$data[] = $row;
			}
			$output = [
				"draw" => $this->request->getPost('draw'),
				"recordsTotal" => $this->mdt->count_all_penerimaan_barang($tbl, $addwhere),
				"recordsFiltered" => $this->mdt->count_filtered_penerimaan_barang($tbl, $column_search, $column_order, $order, $addwhere),
				"data" => $data
			];
			echo json_encode($output);
		}
	}
	public function form_penerimaanbarang()
	{
		$menuid = 305;
		if (!$this->isLoggedIn()) {
			return redirect()->to('/login');
		}

		if (!$this->hasMenuAccess($menuid)) {
			return redirect()->to(base_url('warning/alert/2'));
		}

		$data['content_title'] = 'Penerimaan Barang';
		$data['menunav'] =  $this->lapp->menu_navigation(self::FARMASI_MENU_ID);
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['main_content'] = '';
		$data['add_js'] = '';
		$id = enc_dec(2, $this->request->getVar('id'));
		$faktur = $this->dbfarmasi->table('t_penerimaan_barang a')
			->select('a.*, b.NAMA as SUPPLIER, b.INCLUDEPPN')
			->join('f_supplier b', 'b.ID = a.IDSUPPLIER')
			->where('a.ID', $id)->get()->getRowArray();
		$listBarangBuilder = $this->dbfarmasi->table('t_penerimaan_barang_detail pbd')
			->select('pbd.*, o.HNA as HNA_OBAT, o.HNA_BESAR as HNAB_OBAT, o.DISKON as DISKON_OBAT, o.ISI_SATUAN as ISI_SATUAN_MASTER, ppbd.SISA_PESANAN, ppbd.JUMLAH_LEBIH as JUMLAH_LEBIH_PESANAN, ppbd.STATUS_SATUAN as STATUS_SATUAN_PESANAN')
			->join('t_pemesanan_barang_detail ppbd', 'ppbd.ID = pbd.ID_PESANAN_DETAIL')
			->join('f_obat o', 'o.ID = pbd.ID_BARANG')
			->where('pbd.ID_TERIMA', $id);
		if (($faktur['STATUS'] ?? '') == 'received') {
			$listBarangBuilder->groupStart()
				->where('pbd.KODE_BATCH IS NOT NULL', null, false)
				->orWhere('pbd.JUMLAH_TERIMA >', 0)
				->groupEnd();
		}
		$listBarang = $listBarangBuilder->get()->getResultArray();
		if (($faktur['STATUS'] ?? '') != 'received') {
			foreach ($listBarang as &$barang) {
				$isiMaster = (float) ($barang['ISI_SATUAN_MASTER'] ?? 0);
				if ($isiMaster > 0) {
					$barang['ISI_SATUAN'] = $isiMaster;
				}
			}
			unset($barang);
		}
		$data['dataBarang'] = $listBarang;
		$data['faktur']    	= $faktur;
		return view($this->vfolder . 'pembelian/penerimaan_barang_form', $data);
	}
	public function simpan_penerimaanbarang()
	{
		try {
			$model = $this->mfarmasi->savePenerimaanBarang(0);
			if ($model['status'] === false) throw new \Exception($model['message']);
			return $this->response->setJSON(['status' => true, 'message' => 'Penerimaan Barang Berhasil di Simpan']);
		} catch (\Throwable $e) {
			return $this->response->setStatusCode(500)->setJSON(['error' => $e->getMessage()]);
		}
	}
	public function penerimaanbarang_detail()
	{
		$id 		 				= enc_dec(2, $this->request->getVar('id'));
		$penerimaan             	= $this->mfarmasi->penerimaan_barang($id);
		$penerimaanDetail 			= $this->dbfarmasi->table('t_penerimaan_barang_detail')->where('ID_TERIMA', $id)->where('JUMLAH_TERIMA >', 0)->get()->getResultArray();
		$data['penerimaan'] 		= $penerimaan;
		$data['penerimaanDetail']	= $penerimaanDetail;

		$menuid = 305;
		$data['content_title'] = 'Penerimaan Barang';
		$data['menunav'] =  $this->lapp->menu_navigation(self::FARMASI_MENU_ID);
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['main_content'] = '';
		$data['add_js'] = '';
		return view($this->vfolder . 'pembelian/penerimaan_barang_detail', $data);
	}
	public function submit_penerimaanbarang()
	{
		try {
			$body = $this->request->getJSON(true) ?? [];
			$id = $this->request->getPost('id_terima') ?? ($body['id_terima'] ?? null);
			$model = $this->mfarmasi->submitPenerimaanBarang($id);
			if ($model['status'] === false) throw new \Exception($model['message']);
			return $this->response->setJSON(['status' => true, 'message' => $model['message']]);
		} catch (\Throwable $e) {
			return $this->response->setStatusCode(500)->setJSON(['error' => $e->getMessage()]);
		}
	}
	public function batal_penerimaanbarang()
	{
		try {
			$body = $this->request->getJSON(true) ?? [];
			$id = (int)($body['id_terima'] ?? $this->request->getPost('id_terima') ?? 0);
			if ($id <= 0) throw new \Exception('ID penerimaan tidak valid.');
			$model = $this->mfarmasi->cancelPenerimaanBarang($id);
			if ($model['status'] === false) throw new \Exception($model['message']);
			return $this->response->setJSON($model);
		} catch (\Throwable $e) {
			return $this->response->setStatusCode(422)->setJSON(['status' => false, 'message' => $e->getMessage()]);
		}
	}
	//e: Penerimaan Barang

	//s: Pengembalian Barang
	public function pengembalianbarang()
	{
		$menuid = 311;
		if (!$this->isLoggedIn()) {
			return redirect()->to('/login');
		}

		if (!$this->hasMenuAccess($menuid)) {
			return redirect()->to(base_url('warning/alert/2'));
		}

		$data['content_title'] = 'Pengembalian Barang';
		$data['menunav'] =  $this->lapp->menu_navigation(self::FARMASI_MENU_ID);
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['main_content'] = '';
		$data['add_js'] = '';
		return view($this->vfolder . 'pembelian/pengembalian_barang_view', $data);
	}
	public function pengembalianbarang_getdata()
	{
		$column_order = ['a.ID', 'a.KODE_RETUR', 'p.KODE', 'b.NAMA', 'a.TGL_RETUR', 'a.CATATAN', 'a.STATUS', 'a.CREATED_BY'];
		$column_search = ['a.KODE_RETUR', 'p.KODE', 'b.NAMA', 'a.TGL_RETUR', 'a.CATATAN', 'a.STATUS'];
		if ($this->request->getPost()) {
			$baseBuilder = $this->dbfarmasi->table('t_pengembalian_barang a')->select('a.*, p.KODE AS PENERIMAAN, b.NAMA AS SUPPLIER')
				->join('t_penerimaan_barang p', 'p.ID=a.ID_TERIMA')->join('f_supplier b', 'b.ID=p.IDSUPPLIER', 'left');
			$tglDariPost = trim((string)$this->request->getPost('tgldari'));
			$tglSampaiPost = trim((string)$this->request->getPost('tglsampai'));
			$tglDari = $tglDariPost !== '' ? date_saveto_db($tglDariPost, 1) : null;
			$tglSampai = $tglSampaiPost !== '' ? date_saveto_db($tglSampaiPost, 1) : null;
			$status = trim((string)$this->request->getPost('status'));
			if ($tglDari) $baseBuilder->where('DATE(a.TGL_RETUR) >=', $tglDari);
			if ($tglSampai) $baseBuilder->where('DATE(a.TGL_RETUR) <=', $tglSampai);
			if (in_array($status, ['proses', 'final', 'batal'], true)) $baseBuilder->where('a.STATUS', $status);

			$recordsTotal = (clone $baseBuilder)->countAllResults();
			$search = trim((string)($this->request->getPost('search')['value'] ?? ''));
			if ($search !== '') {
				$baseBuilder->groupStart();
				foreach ($column_search as $index => $column) {
					$index === 0 ? $baseBuilder->like($column, $search) : $baseBuilder->orLike($column, $search);
				}
				$baseBuilder->groupEnd();
			}
			$recordsFiltered = (clone $baseBuilder)->countAllResults();
			$orderPost = $this->request->getPost('order')[0] ?? [];
			$orderColumn = $column_order[(int)($orderPost['column'] ?? 1)] ?? 'a.ID';
			$orderDirection = strtolower((string)($orderPost['dir'] ?? 'desc')) === 'asc' ? 'ASC' : 'DESC';
			$start = max(0, (int)$this->request->getPost('start'));
			$length = (int)$this->request->getPost('length');
			$baseBuilder->orderBy($orderColumn, $orderDirection);
			if ($length !== -1) $baseBuilder->limit($length > 0 ? $length : 15, $start);
			$lists = $baseBuilder->get()->getResult();
			$data = [];
			$no = $start;
			foreach ($lists as $arow) {
				$no++;
				$row = [];
				$row[0] = $no;
				$row[1] = $arow->KODE_RETUR;
				$row[2] = $arow->PENERIMAAN;
				$row[3] = $arow->SUPPLIER;
				$row[4] = $arow->TGL_RETUR ? dateformatindo($arow->TGL_RETUR, 71) : '';
				$row[5] = $arow->CATATAN;
				$row[6] = ucfirst($arow->STATUS);
				$row[7] = $arow->CREATED_BY ? $this->lib->get_nama_karyawan($arow->CREATED_BY) : '';
				$btn_act = '<a href="#" id="btndetail" data-id="' . enc_dec(1, $arow->ID) . '" class="btn btn-secondary btn-xs"><i class="fa fa-info-circle"></i> Detail</a> ';
				if ($arow->STATUS === 'proses') {
					$btn_act .= '<a href="' . base_url('farmasilogistik/form_pengembalianbarang?retur=' . enc_dec(1, $arow->ID)) . '" class="btn btn-info btn-xs"><i class="fa fa-edit"></i> Edit</a>';
				}
				$row[8] = $btn_act;
				$data[] = $row;
			}
			$output = [
				"draw" => $this->request->getPost('draw'),
				"recordsTotal" => $recordsTotal,
				"recordsFiltered" => $recordsFiltered,
				"data" => $data
			];
			echo json_encode($output);
		}
	}
	public function form_pengembalianbarang()
	{
		$menuid = 311;
		if (!$this->isLoggedIn()) {
			return redirect()->to('/login');
		}

		if (!$this->hasMenuAccess($menuid)) {
			return redirect()->to(base_url('warning/alert/2'));
		}

		$data['content_title'] = 'Pengembalian Barang';
		$data['menunav'] =  $this->lapp->menu_navigation(self::FARMASI_MENU_ID);
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['main_content'] = '';
		$data['add_js'] = '';
		$idRetur = $this->request->getGet('retur') ? (int)enc_dec(2, $this->request->getGet('retur')) : 0;
		$editRetur = null;
		$editDetailMap = [];
		if ($idRetur > 0) {
			$editRetur = $this->dbfarmasi->table('t_pengembalian_barang')->where('ID', $idRetur)->get()->getRowArray();
			if (!$editRetur || $editRetur['STATUS'] !== 'proses') return redirect()->to(base_url('farmasilogistik/pengembalianbarang'));
			$id = (int)$editRetur['ID_TERIMA'];
			foreach ($this->dbfarmasi->table('t_pengembalian_barang_detail')->where('ID_PENGEMBALIAN', $idRetur)->get()->getResultArray() as $editDetail) {
				$editDetailMap[(int)$editDetail['ID_PENERIMAAN_DETAIL']] = (float)$editDetail['JUMLAH_RETUR'];
			}
		} else {
			$id = (int)enc_dec(2, $this->request->getVar('id'));
		}
		$listBarang 		= $this->dbfarmasi->table('t_penerimaan_barang_detail pbd')
			->select('pbd.*, COALESCE(NULLIF(od.BATCH_FAKTUR, \'\'), pbd.NO_BATCH) AS BATCH_FAKTUR, COALESCE(SUM(CASE WHEN r.STATUS IN (\'proses\',\'final\') AND r.ID != ' . (int)$idRetur . ' THEN rd.JUMLAH_RETUR ELSE 0 END),0) AS JUMLAH_RETUR_DOKUMEN')
			->join('f_obat_detail od', 'od.ID = pbd.KODE_BATCH')
			->join('t_pengembalian_barang_detail rd', 'rd.ID_PENERIMAAN_DETAIL=pbd.ID', 'left')
			->join('t_pengembalian_barang r', 'r.ID=rd.ID_PENGEMBALIAN', 'left')
			->where('pbd.ID_TERIMA', $id)
			->groupBy('pbd.ID')
			->having('(pbd.JUMLAH_TERIMA - JUMLAH_RETUR_DOKUMEN) > 0', null, false)
			->get()->getResultArray();
		foreach ($listBarang as &$barangRetur) $barangRetur['JUMLAH_RETUR_EDIT'] = $editDetailMap[(int)$barangRetur['ID']] ?? 0;
		unset($barangRetur);
		$faktur             = $this->dbfarmasi->table('t_penerimaan_barang a')
			->select('a.*, b.NAMA as SUPPLIER, c.NAMA as DEPO')
			->join('f_supplier b', 'b.ID = a.IDSUPPLIER', 'left')
			->join('f_depo c', 'c.ID = a.IDDEPO', 'left')
			->where('a.ID', $id)->get()->getRowArray();
		$data['dataBarang'] = $listBarang;
		$data['faktur']    	= $faktur;
		$data['editRetur'] = $editRetur;
		return view($this->vfolder . 'pembelian/pengembalian_barang_form', $data);
	}
	public function simpan_pengembalianbarang()
	{
		try {
			$model = $this->mfarmasi->savePengembalianBarang();
			if ($model['status'] === false) throw new \Exception($model['message']);

			return $this->response->setJSON(['status' => true, 'message' => $model['message']]);
		} catch (\Exception $e) {
			return $this->response->setStatusCode(500)->setJSON(['error' => $e->getMessage()]);
		}
	}
	//e: Pengembalian Barang
	//e: Pengadaan Barang

	//s: Inventory
	//s: Opname
	public function opname_farmasi()
	{
		$menuid = 308;
		if (!$this->isLoggedIn()) {
			return redirect()->to('/login');
		}

		if (!$this->hasMenuAccess($menuid)) {
			return redirect()->to(base_url('warning/alert/2'));
		}

		$data['content_title'] = 'Opname Obat';
		$data['menunav'] =  $this->lapp->menu_navigation(self::FARMASI_MENU_ID);
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['main_content'] = '';
		$data['add_js'] = '';
		return view($this->vfolder . 'inventory/stok_opname_view', $data);
	}
	public function opnamebarang_getdata()
	{
		$tbl = "t_opname a";
		$column_order = ['a.ID', 'a.KODE_OPNAME', 'b.NAMA', 'a.TANGGAL_OPNAME', 'a.KETERANGAN', 'a.STATUS', 'a.SUBMITTED_BY', 'a.VALIDATED_BY'];
		$column_search = ['a.KODE_OPNAME', 'b.NAMA', 'a.TANGGAL_OPNAME', 'a.KETERANGAN', 'a.STATUS'];
		$order = ['a.KODE_OPNAME' => 'DESC'];
		$addwhere = '';
		if ($this->request->getPost()) {
			$lists = $this->mdt->get_dt_opname($tbl, $column_search, $column_order, $order, $addwhere);
			$data = [];
			$no = $this->request->getPost("start");
			foreach ($lists as $arow) {
				$no++;
				$link_edit = base_url('farmasilogistik/form_opname_farmasi?id=' . enc_dec(1, $arow->ID)) . '&depo=' . enc_dec(1, $arow->IDDEPO);
				$row = [];
				$row[0] = $no;
				$row[1] = $arow->KODE_OPNAME;
				$row[2] = $arow->NAMADEPO;
				$row[3] = dateformatindo($arow->TANGGAL_OPNAME, 71);
				$row[4] = $arow->KETERANGAN;
				$row[5] = $this->helper->status_submit()[$arow->STATUS];
				$row[6] = $arow->SUBMITTED_BY ? $this->lib->get_nama_karyawan($arow->SUBMITTED_BY) : '';
				$row[7] = $arow->VALIDATED_BY ? $this->lib->get_nama_karyawan($arow->VALIDATED_BY) : '';
				$btn_act = '<a href="#" id="btndetail" data-id="' . enc_dec(1, $arow->ID) . '" class="btn btn-secondary btn-xs"><i class="fa fa-info-circle"></i></a> ';
				if ($arow->STATUS == 'draft') {
					$btn_act .= '<a href="' . $link_edit . '" id="btnedit" class="btn btn-info btn-xs"><i class="fa fa-edit"></i></a> ';
				}
				$row[8] = $btn_act;
				$data[] = $row;
			}
			$output = [
				"draw" => $this->request->getPost('draw'),
				"recordsTotal" => $this->mdt->count_all_opname($tbl, $addwhere),
				"recordsFiltered" => $this->mdt->count_filtered_opname($tbl, $column_search, $column_order, $order, $addwhere),
				"data" => $data
			];
			echo json_encode($output);
		}
	}
	public function form_opname_farmasi()
	{
		$depo = empty($this->request->getGet('depo')) ? 2 : enc_dec(2, $this->request->getGet('depo'));
		$depopilih = $this->dbfarmasi->table('f_depo')->where('ID', $depo)->get()->getRowArray();
		$data['depo']['id'] = $depo;
		$data['depo']['nama'] = $depopilih['NAMA'];
		$data['id'] = enc_dec(2, $this->request->getGet('id'));
		$data['opname'] = $this->dbfarmasi->table('t_opname')->where('ID', $data['id'])->get()->getRowArray();
		$sql = "
			SELECT od.*, o.KODE_OBAT as KODEOBAT, o.BARANG_PROD, op.EXPIRED_DATE as EXPIRED_OPNAME, op.STOK_AKTUAL, op.BATCH_FAKTUR as BATCH_OPNAME
			FROM f_obat_detail od
			LEFT JOIN f_obat o ON o.ID = od.IDOBAT
			LEFT JOIN (
				SELECT * FROM t_opname_detail WHERE ID_OPNAME = ?
			) op ON op.KODE_BATCH = od.ID
			WHERE od.IDDEPO = ? AND o.STATUSID = '1'
			ORDER BY o.KODE_OBAT
		";
		$data['barang'] = $this->dbfarmasi
			->query($sql, [$data['id'], $depo])
			->getResultArray();
		$menuid = 308;
		$data['content_title'] = 'Form Opname Obat';
		$data['menunav'] =  $this->lapp->menu_navigation(self::FARMASI_MENU_ID);
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['main_content'] = '';
		$data['add_js'] = '';
		return view($this->vfolder . 'inventory/stok_opname_form', $data);
	}
	public function get_obat_batch()
	{
		$id_obat = $this->request->getVar('id_obat');
		$depo = $this->request->getVar('depo');

		$query = $this->dbfarmasi->table('f_obat')
			->select('f_obat_detail.ID, f_obat.ID as ID_OBAT, f_obat.NAMA_OBAT, f_obat.BARANG_PROD, f_obat.SATUAN, f_obat_detail.KODE_BATCH, f_obat_detail.NO_BATCH, f_obat_detail.NO_FAKTUR, f_obat_detail.BATCH_FAKTUR, f_obat_detail.STOK, f_obat_detail.TGL_EXPIRED, f_obat_detail.HARGA_JUAL, f_obat_detail.HPP, f_satuan_obat.SATUAN as NAMA_SATUAN')
			->join('f_obat_detail', 'f_obat.ID = f_obat_detail.IDOBAT', 'left')
			->join('f_satuan_obat', 'f_obat.SATUAN = f_satuan_obat.ID', 'left')
			->where('f_obat_detail.STATUSID', 1)->where('DATE(f_obat_detail.TGL_EXPIRED) >= CURDATE()')->where('f_obat_detail.IDDEPO', $depo);

		if (!empty($this->request->getVar('id_detail_obat'))) {
			$query->where('f_obat_detail.ID', $this->request->getVar('id_detail_obat'));
		}

		$obat = $query->where('f_obat_detail.IDOBAT', $id_obat)->get()->getResultArray();

		return $this->response->setJSON($obat);
	}
	public function opname_farmasi_detail()
	{
		$data['id'] = enc_dec(2, $this->request->getVar('id'));
		$opname = $this->dbfarmasi->table('t_opname')->select('t_opname.*, f_depo.NAMA as NAMADEPO')
			->join('f_depo', 'f_depo.ID=t_opname.IDDEPO')->where('t_opname.ID', $data['id'])->get()->getRowArray();
		$listObat = $this->mfarmasi->detail_opnamebarang('t_opname_detail as a', ['a.ID_OPNAME' => $data['id']]);
		if ($opname['STATUS'] == 'submitted') {
			if (!empty($listObat)) {
				$cases = [
					'STOK_SISTEM'       => '',
					'SELISIH'           => '',
					'STATUS'            => '',
					'SUB_TOTAL_SELISIH' => '',
				];
				$ids = [];
				$totalSelisih = 0;
				foreach ($listObat as $item) {
					$selisih 	= (float) $item['STOK_AKTUAL'] - (float) $item['STOK'];
					$status 	= $selisih > 0 ? 1 : 0;
					$totalSelisih += $selisih * (float) $item['HPP'];
					$id      	= $item['ID'];
					$ids[] 		= $id;
					$cases['STOK_SISTEM']       .= "WHEN {$id} THEN {$item['STOK']} ";
					$cases['SELISIH']           .= "WHEN {$id} THEN {$selisih} ";
					$cases['STATUS']            .= "WHEN {$id} THEN {$status} ";
					$cases['SUB_TOTAL_SELISIH'] .= "WHEN {$id} THEN " . ($selisih * $item['HPP']) . " ";
				}
				$idList = implode(',', $ids);
				$sql = "UPDATE t_opname_detail SET
					STOK_SISTEM       = CASE ID {$cases['STOK_SISTEM']}       END,
					SELISIH           = CASE ID {$cases['SELISIH']}           END,
					STATUS            = CASE ID {$cases['STATUS']}            END,
					SUB_TOTAL_SELISIH = CASE ID {$cases['SUB_TOTAL_SELISIH']} END
				WHERE ID IN ({$idList})";
				$this->dbfarmasi->query($sql);
				$this->dbfarmasi->table('t_opname')->where('ID', $data['id'])->update([
					'TOTAL_SELISIH' => $totalSelisih,
				]);
				$opname['TOTAL_SELISIH'] = $totalSelisih;
				$listObat = $this->mfarmasi->detail_opnamebarang('t_opname_detail as a', ['a.ID_OPNAME' => $data['id']]);
			}
		}
		$data['dataObat'] = $listObat;
		$data['opname'] = $opname;
		$menuid = 308;
		$data['rutes'] = rute_obat();
		$data['content_title'] = 'Detail Opname Obat';
		$data['menunav'] =  $this->lapp->menu_navigation(self::FARMASI_MENU_ID);
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['rutes'] = rute_obat();
		$data['main_content'] = '';
		$data['add_js'] = '';
		return view($this->vfolder . 'inventory/stok_opname_detail', $data);
	}
	public function simpan_opname_farmasi()
	{
		try {
			$model = $this->mfarmasi->saveOpname();
			if ($model['status'] === false) throw new \Exception($model['message']);

			return $this->response->setJSON(['status' => true, 'message' => $model['message']]);
		} catch (\Exception $e) {
			return $this->response->setStatusCode(500)->setJSON(['error' => $e->getMessage()]);
		}
	}
	public function update_status_opname()
	{
		try {
			$model = $this->mfarmasi->updateStatusOpname();
			if ($model['status'] === false) throw new \Exception($model['message']);

			return $this->response->setJSON(['status' => true, 'message' => $model['message']]);
		} catch (\Exception $e) {
			return $this->response->setStatusCode(500)->setJSON(['error' => $e->getMessage()]);
		}
	}
	public function batal_opname_farmasi()
	{
		try {
			$body = $this->request->getJSON(true) ?? [];
			$id = (int)($body['id'] ?? $this->request->getPost('id') ?? 0);
			if ($id <= 0) throw new \Exception('ID stok opname tidak valid.');
			$model = $this->mfarmasi->cancelOpname($id);
			if ($model['status'] === false) throw new \Exception($model['message']);
			return $this->response->setJSON($model);
		} catch (\Throwable $e) {
			return $this->response->setStatusCode(422)->setJSON(['status' => false, 'message' => $e->getMessage()]);
		}
	}
	public function print_opname_farmasi()
	{
		$data['id'] = enc_dec(2, $this->request->getVar('id'));
		$listObat = $this->mfarmasi->detail_opnamebarang('t_opname_detail as a', ['a.ID_OPNAME' => $data['id']]);
		$opname = $this->dbfarmasi->table('t_opname')
			->select('t_opname.*, f_depo.NAMA as NAMADEPO')
			->join('f_depo', 'f_depo.ID=t_opname.IDDEPO')
			->where('t_opname.ID', $data['id'])->get(1)->getRowArray();
		$data['dataObat'] = $listObat;
		$data['opname'] = $opname;
		return view($this->vfolder . 'print/opname_barang', $data);
	}
	//e: Opname

	//s: Pemusnahan barang farmasi
	public function pemusnahan_farmasi()
	{
		$menuid = 308;
		if (!$this->isLoggedIn()) return redirect()->to('/login');
		if (!$this->hasMenuAccess($menuid)) return redirect()->to(base_url('warning/alert/2'));
		$data['content_title'] = 'Pemusnahan Barang Farmasi';
		$data['menunav'] = $this->lapp->menu_navigation(self::FARMASI_MENU_ID);
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['main_content'] = $data['add_js'] = '';
		return view($this->vfolder . 'inventory/pemusnahan_barang_view', $data);
	}
	public function pengembalianbarang_detail()
	{
		$id = enc_dec(2, $this->request->getVar('id'));
		$data['retur'] = $this->dbfarmasi->table('t_pengembalian_barang r')->select('r.*,p.KODE AS KODE_TERIMA,p.NO_FAKTUR,s.NAMA AS SUPPLIER,d.NAMA AS DEPO')
			->join('t_penerimaan_barang p', 'p.ID=r.ID_TERIMA')->join('f_supplier s', 's.ID=p.IDSUPPLIER', 'left')->join('f_depo d', 'd.ID=r.IDDEPO', 'left')->where('r.ID', $id)->get()->getRowArray();
		if (!$data['retur']) throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
		$data['details'] = $this->dbfarmasi->table('t_pengembalian_barang_detail')->where('ID_PENGEMBALIAN', $id)->get()->getResultArray();
		$data['batches'] = $this->dbfarmasi->table('t_pengembalian_barang_batch pb')
			->select('pb.*, COALESCE(NULLIF(od.BATCH_FAKTUR, \'\'), pb.KODE_BATCH) AS BATCH_FAKTUR, dp.NAMA AS NAMA_DEPO')
			->join('f_obat_detail od', 'od.ID=pb.ID_BATCH', 'left')
			->join('f_depo dp', 'dp.ID=pb.IDDEPO', 'left')
			->where('pb.ID_PENGEMBALIAN', $id)->get()->getResultArray();
		$data['content_title'] = 'Detail Pengembalian Barang';
		$data['menunav'] = $this->lapp->menu_navigation(self::FARMASI_MENU_ID);
		$data['breadcrumb'] = $this->lapp->breadcrumb(311);
		return view($this->vfolder . 'pembelian/pengembalian_barang_detail', $data);
	}
	public function proses_pengembalianbarang()
	{
		try {
			// initConfirmAction mengirim URLSearchParams sebagai form-urlencoded.
			// Jangan memanggil getJSON() lebih dulu karena CI akan melempar parse error.
			$body = $this->request->getPost();
			if (empty($body) && stripos((string)$this->request->getHeaderLine('Content-Type'), 'application/json') !== false) {
				$body = $this->request->getJSON(true) ?? [];
			}
			$result = $this->mfarmasi->updatePengembalianBarang(
				(int)($body['id'] ?? 0),
				(string)($body['action'] ?? '')
			);
			return $this->response->setStatusCode($result['status'] ? 200 : 422)->setJSON($result);
		} catch (\Throwable $e) {
			return $this->response->setStatusCode(422)->setJSON(['status' => false, 'message' => $e->getMessage()]);
		}
	}
	public function batal_pengembalianbarang()
	{
		try {
			$body = $this->request->getJSON(true) ?? $this->request->getPost();
			$id = (int)($body['id'] ?? 0);
			if ($id <= 0) throw new \Exception('ID pengembalian tidak valid.');
			$result = $this->mfarmasi->cancelPengembalianBarang($id);
			if ($result['status'] === false) throw new \Exception($result['message']);
			return $this->response->setJSON($result);
		} catch (\Throwable $e) {
			return $this->response->setStatusCode(422)->setJSON(['status' => false, 'message' => $e->getMessage()]);
		}
	}

	public function pemusnahanbarang_getdata()
	{
		$builder = $this->dbfarmasi->table('t_pemusnahan_barang a')
			->select('a.*, b.NAMA AS NAMADEPO')->join('f_depo b', 'b.ID=a.IDDEPO', 'left');
		$tgldari = $this->request->getPost('tgldari');
		$tglsampai = $this->request->getPost('tglsampai');
		$status = $this->request->getPost('status');
		if ($tgldari) $builder->where('a.TANGGAL_PEMUSNAHAN >=', date_saveto_db($tgldari, 1));
		if ($tglsampai) $builder->where('a.TANGGAL_PEMUSNAHAN <=', date_saveto_db($tglsampai, 1));
		if ($status) $builder->where('a.STATUS', $status);
		$search = trim((string) ($this->request->getPost('search')['value'] ?? ''));
		if ($search !== '') {
			$builder->groupStart()->like('a.KODE_PEMUSNAHAN', $search)->orLike('b.NAMA', $search)
				->orLike('a.KETERANGAN', $search)->orLike('a.NO_BERITA_ACARA', $search)->groupEnd();
		}
		$totalBuilder = clone $builder;
		$total = $totalBuilder->countAllResults();
		$start = (int) $this->request->getPost('start');
		$length = (int) $this->request->getPost('length');
		$builder->orderBy('a.ID', 'DESC');
		if ($length > 0) $builder->limit($length, $start);
		$rows = [];
		foreach ($builder->get()->getResultArray() as $i => $item) {
			$encId = enc_dec(1, $item['ID']);
			$action = '<a href="#" id="btndetail" data-id="' . $encId . '" class="btn btn-secondary btn-xs"><i class="fa fa-info-circle"></i></a> ';
			if ($item['STATUS'] === 'draft') {
				$action .= '<a href="' . base_url('farmasilogistik/form_pemusnahan_farmasi?id=' . $encId . '&depo=' . enc_dec(1, $item['IDDEPO'])) . '" class="btn btn-info btn-xs"><i class="fa fa-edit"></i></a>';
			}
			$statusLabel = $item['STATUS'] === 'executed'
				? '<span class="badge badge-dark">Executed</span>'
				: ($this->helper->status_submit()[$item['STATUS']] ?? '<span class="badge badge-secondary">' . esc($item['STATUS']) . '</span>');
			$rows[] = [$start + $i + 1, $item['KODE_PEMUSNAHAN'], $item['NAMADEPO'], dateformatindo($item['TANGGAL_PEMUSNAHAN'], 71), $item['NO_BERITA_ACARA'], $item['KETERANGAN'], $statusLabel, $item['SUBMITTED_BY'] ? $this->lib->get_nama_karyawan($item['SUBMITTED_BY']) : '', $item['VALIDATED_BY'] ? $this->lib->get_nama_karyawan($item['VALIDATED_BY']) : '', $action];
		}
		return $this->response->setJSON(['draw' => (int) $this->request->getPost('draw'), 'recordsTotal' => $total, 'recordsFiltered' => $total, 'data' => $rows]);
	}

	public function form_pemusnahan_farmasi()
	{
		$depo = empty($this->request->getGet('depo')) ? 2 : enc_dec(2, $this->request->getGet('depo'));
		$id = empty($this->request->getGet('id')) ? null : enc_dec(2, $this->request->getGet('id'));
		$data['id'] = $id;
		$data['pemusnahan'] = $id ? $this->dbfarmasi->table('t_pemusnahan_barang')->where('ID', $id)->get()->getRowArray() : null;
		$depoRow = $this->dbfarmasi->table('f_depo')->where('ID', $depo)->get()->getRowArray();
		$data['depo'] = ['id' => $depo, 'nama' => $depoRow['NAMA'] ?? 'Depo'];
		$data['barang'] = $this->dbfarmasi->query("SELECT od.*, o.KODE_OBAT AS KODEOBAT, o.BARANG_PROD, pd.JUMLAH, pd.ALASAN, pd.KETERANGAN AS KETERANGAN_DETAIL FROM f_obat_detail od JOIN f_obat o ON o.ID=od.IDOBAT LEFT JOIN t_pemusnahan_barang_detail pd ON pd.KODE_BATCH=od.ID AND pd.ID_PEMUSNAHAN=? WHERE od.IDDEPO=? AND od.STATUSID=1 AND o.STATUSID=1 AND (od.STOK>0 OR pd.ID IS NOT NULL) ORDER BY o.KODE_OBAT, od.TGL_EXPIRED", [$id ?: 0, $depo])->getResultArray();
		$menuid = 308;
		$data['content_title'] = 'Form Pemusnahan Barang Farmasi';
		$data['menunav'] = $this->lapp->menu_navigation(self::FARMASI_MENU_ID);
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['main_content'] = $data['add_js'] = '';
		return view($this->vfolder . 'inventory/pemusnahan_barang_form', $data);
	}

	public function simpan_pemusnahan_farmasi()
	{
		$result = $this->mfarmasi->savePemusnahanBarang();
		return $this->response->setStatusCode($result['status'] ? 200 : 422)->setJSON($result);
	}

	public function pemusnahan_farmasi_detail()
	{
		$id = enc_dec(2, $this->request->getVar('id'));
		$data['pemusnahan'] = $this->dbfarmasi->table('t_pemusnahan_barang a')->select('a.*, d.NAMA AS NAMADEPO')->join('f_depo d', 'd.ID=a.IDDEPO', 'left')->where('a.ID', $id)->get()->getRowArray();
		if (!$data['pemusnahan']) throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
		$data['dataBarang'] = $this->dbfarmasi->table('t_pemusnahan_barang_detail pd')->select('pd.*, o.KODE_OBAT, o.BARANG_PROD')->join('f_obat o', 'o.ID=pd.ID_OBAT', 'left')->where('pd.ID_PEMUSNAHAN', $id)->get()->getResultArray();
		return view($this->vfolder . 'inventory/pemusnahan_barang_detail', $data);
	}

	public function print_pemusnahan_farmasi()
	{
		$id = (int)enc_dec(2, $this->request->getGet('id'));
		if ($id <= 0) throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
		$data['pemusnahan'] = $this->dbfarmasi->table('t_pemusnahan_barang a')
			->select('a.*, d.NAMA AS NAMADEPO')->join('f_depo d', 'd.ID=a.IDDEPO', 'left')
			->where('a.ID', $id)->get()->getRowArray();
		if (!$data['pemusnahan']) throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
		if ($data['pemusnahan']['STATUS'] !== 'executed') {
			throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Berita acara hanya tersedia setelah pemusnahan selesai dieksekusi.');
		}
		$data['dataBarang'] = $this->dbfarmasi->table('t_pemusnahan_barang_detail pd')
			->select('pd.*, o.KODE_OBAT, o.BARANG_PROD')->join('f_obat o', 'o.ID=pd.ID_OBAT', 'left')
			->where('pd.ID_PEMUSNAHAN', $id)->orderBy('o.KODE_OBAT', 'ASC')->get()->getResultArray();
		$data['namaPembuat'] = $data['pemusnahan']['CREATED_BY'] ? $this->lib->get_nama_karyawan($data['pemusnahan']['CREATED_BY']) : '';
		$data['namaPengaju'] = $data['pemusnahan']['SUBMITTED_BY'] ? $this->lib->get_nama_karyawan($data['pemusnahan']['SUBMITTED_BY']) : '';
		$data['namaValidator'] = $data['pemusnahan']['VALIDATED_BY'] ? $this->lib->get_nama_karyawan($data['pemusnahan']['VALIDATED_BY']) : '';
		$data['namaPelaksana'] = ($data['pemusnahan']['EXECUTED_BY'] ?? null) ? $this->lib->get_nama_karyawan($data['pemusnahan']['EXECUTED_BY']) : '';
		return view($this->vfolder . 'print/berita_acara_pemusnahan', $data);
	}

	public function update_status_pemusnahan()
	{
		$result = $this->mfarmasi->updateStatusPemusnahan();
		return $this->response->setStatusCode($result['status'] ? 200 : 422)->setJSON($result);
	}

	public function batal_pemusnahan_farmasi()
	{
		try {
			$body = $this->request->getJSON(true) ?? [];
			$id = (int)($body['id'] ?? $this->request->getPost('id') ?? 0);
			if ($id <= 0) throw new \Exception('ID pemusnahan tidak valid.');
			$result = $this->mfarmasi->cancelPemusnahan($id);
			if ($result['status'] === false) throw new \Exception($result['message']);
			return $this->response->setJSON($result);
		} catch (\Throwable $e) {
			return $this->response->setStatusCode(422)->setJSON(['status' => false, 'message' => $e->getMessage()]);
		}
	}
	//e: Pemusnahan barang farmasi

	//s: Repacking
	public function repacking()
	{
		$menuid = 744;
		if (!$this->isLoggedIn()) {
			return redirect()->to('/login');
		}

		if (!$this->hasMenuAccess($menuid)) {
			return redirect()->to(base_url('warning/alert/2'));
		}

		$data['content_title'] = 'Repacking BHP / Obat';
		$data['menunav'] = $this->lapp->menu_navigation(self::FARMASI_MENU_ID);
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['main_content'] = '';
		$data['add_js'] = '';
		return view($this->vfolder . 'inventory/repacking_view', $data);
	}

	public function repacking_getdata()
	{
		if ($this->request->getPost()) {
			$builder = $this->dbfarmasi->table('f_repacking a')
				->select('a.*, b.NAMA AS NAMADEPO')
				->join('f_depo b', 'b.ID = a.IDDEPO', 'left');
			$recordsTotal = $this->dbfarmasi->table('f_repacking')->countAllResults();
			$tglDari = trim((string)$this->request->getPost('tgldari'));
			$tglSampai = trim((string)$this->request->getPost('tglsampai'));
			$status = trim((string)$this->request->getPost('status'));
			if ($tglDari !== '') $builder->where('a.TANGGAL >=', date_saveto_db($tglDari, 1));
			if ($tglSampai !== '') $builder->where('a.TANGGAL <=', date_saveto_db($tglSampai, 1));
			if (in_array($status, ['draft', 'posted'], true)) $builder->where('a.STATUS', $status);

			$search = trim((string)($this->request->getPost('search')['value'] ?? ''));
			if ($search !== '') {
				$builder->groupStart()
					->like('a.NO_REPACK', $search)
					->orLike('b.NAMA', $search)
					->orLike('a.KETERANGAN', $search)
					->orLike('a.STATUS', $search)
					->groupEnd();
			}
			$recordsFiltered = (clone $builder)->countAllResults();
			$start = (int)$this->request->getPost('start');
			$length = (int)$this->request->getPost('length');
			$builder->orderBy('a.ID', 'DESC');
			if ($length > 0) $builder->limit($length, $start);
			$lists = $builder->get()->getResult();
			$data = [];
			$no = $start;
			foreach ($lists as $arow) {
				$no++;
				$row = [];
				$row[0] = $no;
				$row[1] = $arow->NO_REPACK;
				$row[2] = $arow->NAMADEPO;
				$row[3] = dateformatindo($arow->TANGGAL, 71);
				$row[4] = $arow->KETERANGAN;
				if ($arow->STATUS === 'draft') {
					$row[5] = '<span class="badge badge-warning">Draft</span>';
				} else {
					$row[5] = '<span class="badge badge-success">Posted</span>';
				}

				$btn_act = '<a href="#" id="btndetail" data-id="' . enc_dec(1, $arow->ID) . '" class="btn btn-secondary btn-xs"><i class="fa fa-info-circle"></i></a> ';
				if ($arow->STATUS === 'draft') {
					$btn_act .= '<a href="' . base_url('farmasilogistik/form_repacking?id=' . enc_dec(1, $arow->ID)) . '" class="btn btn-info btn-xs"><i class="fa fa-edit"></i></a>';
				}
				$row[6] = $btn_act;
				$data[] = $row;
			}
			$output = [
				"draw" => $this->request->getPost('draw'),
				"recordsTotal" => $recordsTotal,
				"recordsFiltered" => $recordsFiltered,
				"data" => $data
			];
			return $this->response->setJSON($output);
		}
	}

	public function form_repacking()
	{
		$menuid = 744;
		if (!$this->isLoggedIn()) {
			return redirect()->to('/login');
		}

		if (!$this->hasMenuAccess($menuid)) {
			return redirect()->to(base_url('warning/alert/2'));
		}

		$data['content_title'] = 'Form Repacking BHP / Obat';
		$data['menunav'] = $this->lapp->menu_navigation(self::FARMASI_MENU_ID);
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);

		// Load active depo list for dropdown
		$data['depo_list'] = $this->dbfarmasi->table('f_depo')->where('STATUSID', 1)->get()->getResultArray();
		$data['repack'] = null;
		$idEnc = (string)$this->request->getGet('id');
		if ($idEnc !== '') {
			$idRepack = (int)enc_dec(2, $idEnc);
			$data['repack'] = $this->mfarmasi->getDetailRepacking($idRepack);
			if (!$data['repack'] || $data['repack']['STATUS'] !== 'draft') {
				return redirect()->to(base_url('farmasilogistik/repacking'));
			}
		}

		return view($this->vfolder . 'inventory/repacking_form', $data);
	}

	public function simpan_repacking()
	{
		if (!$this->isLoggedIn()) {
			return $this->response->setStatusCode(401)->setJSON(['status' => false, 'message' => 'Sessi login habis. Silakan login kembali.']);
		}

		$result = $this->mfarmasi->saveRepacking();
		return $this->response->setStatusCode($result['status'] ? 200 : 422)->setJSON($result);
	}

	public function repacking_detail_json()
	{
		$id_repack = enc_dec(2, $this->request->getGet('id'));
		if (empty($id_repack)) {
			return $this->response->setStatusCode(422)->setJSON(['status' => false, 'message' => 'ID tidak valid.']);
		}

		$data = $this->mfarmasi->getDetailRepacking($id_repack);
		if (!$data) {
			return $this->response->setStatusCode(404)->setJSON(['status' => false, 'message' => 'Data tidak ditemukan.']);
		}

		return $this->response->setJSON(['status' => true, 'data' => $data]);
	}

	public function post_repacking()
	{
		if (!$this->isLoggedIn()) {
			return $this->response->setStatusCode(401)->setJSON(['status' => false, 'message' => 'Sessi login habis. Silakan login kembali.']);
		}

		$id_repack = enc_dec(2, $this->request->getPost('id'));
		if (empty($id_repack)) {
			return $this->response->setStatusCode(422)->setJSON(['status' => false, 'message' => 'ID tidak valid.']);
		}

		$result = $this->mfarmasi->postRepacking($id_repack);
		return $this->response->setStatusCode($result['status'] ? 200 : 422)->setJSON($result);
	}

	public function batal_repacking()
	{
		if (!$this->isLoggedIn()) {
			return $this->response->setStatusCode(401)->setJSON(['status' => false, 'message' => 'Sessi login habis. Silakan login kembali.']);
		}

		$id_repack = enc_dec(2, $this->request->getPost('id'));
		if (empty($id_repack)) {
			return $this->response->setStatusCode(422)->setJSON(['status' => false, 'message' => 'ID tidak valid.']);
		}

		$result = $this->mfarmasi->cancelRepacking($id_repack);
		return $this->response->setStatusCode($result['status'] ? 200 : 422)->setJSON($result);
	}

	public function repacking_detail()
	{
		$menuid = 744;
		if (!$this->isLoggedIn()) {
			return redirect()->to('/login');
		}

		if (!$this->hasMenuAccess($menuid)) {
			return redirect()->to(base_url('warning/alert/2'));
		}

		$data['content_title'] = 'Detail Repacking BHP / Obat';
		$data['menunav'] = $this->lapp->menu_navigation(self::FARMASI_MENU_ID);
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);

		$id_repack = enc_dec(2, $this->request->getGet('id'));
		if (empty($id_repack)) {
			return "ID tidak valid.";
		}

		$data['repack'] = $this->mfarmasi->getDetailRepacking($id_repack);
		if (!$data['repack']) {
			return "Data tidak ditemukan.";
		}

		return view($this->vfolder . 'inventory/repacking_detail_view', $data);
	}

	public function cari_barang_depo_json()
	{
		$depo = $this->request->getGet('depo');
		$term = $this->request->getGet('q');

		if (empty($depo)) {
			return $this->response->setJSON([]);
		}

		// Cari barang yang memiliki stok di depo tersebut
		$builder = $this->dbfarmasi->table('f_obat_detail od')
			->select('od.ID as ID_BATCH_DETAIL, od.BATCH_FAKTUR, od.TGL_EXPIRED, od.STOK, od.HPP, od.HARGA_JUAL, od.HARGA_JUAL_BPJS, od.HNA, od.HNA_BESAR, od.MARGIN, od.MARGIN_BPJS, o.ID as ID_OBAT, o.KODE_OBAT, o.BARANG_PROD, o.KOMPOSISI, s.SATUAN as NAMA_SATUAN, g.NAMA_GOLONGAN')
			->join('f_obat o', 'o.ID = od.IDOBAT')
			->join('f_satuan_obat s', 's.ID = o.SATUAN', 'left')
			->join('f_golongan_obat g', 'g.ID = o.IDGOLONGAN', 'left')
			->where('od.IDDEPO', $depo)
			->where('od.STOK >', 0)
			->where('o.STATUSID', 1);

		if (!empty($term)) {
			$builder->groupStart()
				->like('o.BARANG_PROD', $term)
				->orLike('o.KODE_OBAT', $term)
				->orLike('od.BATCH_FAKTUR', $term)
				->groupEnd();
		}

		$results = $builder->limit(20)->get()->getResultArray();

		$data = [];
		foreach ($results as $item) {
			$data[] = [
				'label'     => $item['BARANG_PROD'],
				'value'     => $item['ID_OBAT'],
				'id_batch'  => $item['ID_BATCH_DETAIL'],
				'batch_no'  => $item['BATCH_FAKTUR'],
				'tgl_exp'   => $item['TGL_EXPIRED'],
				'kode'      => $item['KODE_OBAT'],
				'stock'     => $item['STOK'],
				'harga'     => $item['HARGA_JUAL'],
				'harga_bpjs' => $item['HARGA_JUAL_BPJS'],
				'hpp'       => $item['HPP'],
				'hna'       => $item['HNA'],
				'hna_besar' => $item['HNA_BESAR'],
				'margin'    => $item['MARGIN'],
				'margin_bpjs' => $item['MARGIN_BPJS'],
				'komposisi' => $item['KOMPOSISI'] ?? '',
				'satuan'    => $item['NAMA_SATUAN'] ?? '',
				'golongan'  => $item['NAMA_GOLONGAN'] ?? '',
			];
		}

		return $this->response->setJSON($data);
	}

	public function cari_barang_hasil_json()
	{
		$term = $this->request->getGet('q');

		// Cari semua barang aktif di master f_obat
		$builder = $this->dbfarmasi->table('f_obat o')
			->select('o.ID as ID_OBAT, o.KODE_OBAT, o.BARANG_PROD, o.HARGA_JUAL, o.HARGA_JUAL_BPJS, o.ISI_SATUAN, o.KOMPOSISI, s.SATUAN as NAMA_SATUAN, g.NAMA_GOLONGAN')
			->join('f_satuan_obat s', 's.ID = o.SATUAN', 'left')
			->join('f_golongan_obat g', 'g.ID = o.IDGOLONGAN', 'left')
			->where('o.STATUSID', 1)
			->where('o.IS_REPACKING', 1);

		if (!empty($term)) {
			$builder->groupStart()
				->like('o.BARANG_PROD', $term)
				->orLike('o.KODE_OBAT', $term)
				->groupEnd();
		}

		$builder->orderBy('o.IS_REPACKING', 'DESC');
		$results = $builder->limit(20)->get()->getResultArray();

		$data = [];
		foreach ($results as $item) {
			$data[] = [
				'label'     => $item['BARANG_PROD'],
				'value'     => $item['ID_OBAT'],
				'kode'      => $item['KODE_OBAT'],
				'stock'     => 0,
				'harga'     => $item['HARGA_JUAL'],
				'komposisi' => $item['KOMPOSISI'] ?? '',
				'satuan'    => $item['NAMA_SATUAN'] ?? '',
				'golongan'  => $item['NAMA_GOLONGAN'] ?? '',
				'isi_satuan' => $item['ISI_SATUAN'],
				'margin'    => 25,
				'margin_bpjs' => 20,
			];
		}

		return $this->response->setJSON($data);
	}
	//e: Repacking

	//s: Permintaan Barang Unit
	public function pengajuanpermintaanbarang()
	{
		$menuid = 312;
		if (!$this->isLoggedIn()) {
			return redirect()->to('/login');
		}
		if (!$this->hasMenuAccess($menuid)) {
			return redirect()->to(base_url('warning/alert/2'));
		}
		$data['content_title'] = 'Permintaan Barang Unit';
		$data['menunav'] =  $this->lapp->menu_navigation(self::FARMASI_MENU_ID);
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['main_content'] = '';
		$data['add_js'] = '';
		return view($this->vfolder . 'inventory/permintaan_barang_view', $data);
	}
	public function validasi_permintaan()
	{
		$menuid = 309;
		if (!$this->isLoggedIn()) {
			return redirect()->to('/login');
		}
		if (!$this->hasMenuAccess($menuid)) {
			return redirect()->to(base_url('warning/alert/2'));
		}
		$data['content_title'] = 'Validasi Permintaan Barang Unit';
		$data['menunav'] =  $this->lapp->menu_navigation(self::FARMASI_MENU_ID);
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['main_content'] = '';
		$data['add_js'] = '';
		return view($this->vfolder . 'inventory/permintaan_barang_validasi_view', $data);
	}
	public function pengajuanbarang_getdata()
	{
		$tbl = "t_permintaan_unit a";
		$column_order = ['a.ID', 'a.KODE', 'b.NAMA', 'c.NAMA', 'a.TANGGAL', 'a.CATATAN', 'a.TOTAL_MINTA', 'a.TOTAL_APPROVED', 'a.STATUS', 'a.SUBMITTED_BY', 'a.VALIDATED_BY'];
		$column_search = ['a.KODE', 'b.NAMA', 'c.NAMA', 'a.TANGGAL', 'a.CATATAN', 'a.TOTAL_MINTA', 'a.TOTAL_APPROVED', 'a.STATUS'];
		$order = ['a.KODE' => 'DESC'];
		$addwhere = '';
		if ($this->request->getPost()) {
			$validasi = $this->request->getPost('validasi') == '1' ? true : false;
			$lists = $this->mdt->get_dt_permintaan_unit($tbl, $column_search, $column_order, $order, $addwhere, $validasi);
			$data = [];
			$no = $this->request->getPost("start");
			foreach ($lists as $arow) {
				$no++;
				$link_edit = base_url('farmasilogistik/form_pengajuan_barang?id=' . enc_dec(1, $arow->ID) . '&depo=' . enc_dec(1, $arow->UNIT_TUJUAN));
				$row = [];
				$row[0] = $no;
				$row[1] = $arow->KODE;
				$row[2] = $arow->UNITASAL;
				$row[3] = $arow->UNITTUJUAN;
				$row[4] = dateformatindo($arow->TANGGAL, 71);
				$row[5] = $arow->CATATAN;
				$row[6] = $arow->TOTAL_MINTA ? numformat($arow->TOTAL_MINTA) : '';
				$row[7] = $arow->TOTAL_APPROVED ? numformat($arow->TOTAL_APPROVED) : '';
				$row[8] = $this->helper->status_submit()[$arow->STATUS];
				$row[9] = $this->lib->get_nama_karyawan($arow->CREATED_BY) . '<br>' . dateformatindo($arow->CREATED_AT, 92);
				$row[10] = $arow->SUBMITTED_BY ? $this->lib->get_nama_karyawan($arow->SUBMITTED_BY) : '';
				$row[11] = $arow->VALIDATED_BY ? $this->lib->get_nama_karyawan($arow->VALIDATED_BY) : '';
				$btn_act = '<a href="#" id="btndetail" data-id="' . enc_dec(1, $arow->ID) . '" data-depo="' . enc_dec(1, $arow->UNIT_TUJUAN) . '" class="btn btn-secondary btn-xs"><i class="fa fa-info-circle"></i></a> ';
				if ($arow->STATUS == 'draft') {
					$btn_act .= '<a href="' . $link_edit . '" id="btnedit" class="btn btn-info btn-xs"><i class="fa fa-edit"></i></a> ';
				}
				$row[12] = $btn_act;
				$data[] = $row;
			}
			$output = [
				"draw" => $this->request->getPost('draw'),
				"recordsTotal" => $this->mdt->count_all_permintaan_unit($tbl, $addwhere, $validasi),
				"recordsFiltered" => $this->mdt->count_filtered_permintaan_unit($tbl, $column_search, $column_order, $order, $addwhere, $validasi),
				"data" => $data
			];
			echo json_encode($output);
		}
	}
	public function form_pengajuan_barang()
	{
		if (!empty($this->request->getVar('id'))) {
			$data['id'] = enc_dec(2, $this->request->getVar('id'));
			$data['depo'] = enc_dec(2, $this->request->getVar('depo'));
			$listBarang = $this->mfarmasi->detail_permintaanunit('t_permintaan_unit_detail as a', ['a.ID_PERMINTAANUNIT' => $data['id'], 'ds.IDDEPO' => $data['depo']]);
			$permintaan = $this->dbfarmasi->table('t_permintaan_unit')->where('ID', $data['id'])->get(1)->getRowArray();
			$data['list_barang'] = $listBarang;
			$data['permintaan'] = $permintaan;
		}

		$menuid = 312;
		$data['content_title'] = 'Permintaan Barang Unit';
		$data['menunav'] =  $this->lapp->menu_navigation(self::FARMASI_MENU_ID);
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['rutes'] = rute_obat();
		$data['main_content'] = '';
		$data['add_js'] = '';
		$data['unitasal'] = empty($this->request->getVar('unit')) ? '2' : enc_dec(2, $this->request->getVar('unit'));
		return view($this->vfolder . 'inventory/permintaan_barang_form', $data);
	}
	public function simpan_pengajuan_barang()
	{
		try {
			$model = $this->mfarmasi->savePermintaanUnit();
			if ($model['status'] === false) throw new \Exception($model['message']);

			return $this->response->setJSON(['status' => true, 'message' => $model['message']]);
		} catch (\Exception $e) {
			return $this->response->setStatusCode(500)->setJSON(['error' => $e->getMessage()]);
		}
	}
	public function pengajuan_barang_detail()
	{
		$menuid = 312;
		if (!$this->isLoggedIn()) {
			return redirect()->to('/login');
		}
		if (!$this->hasMenuAccess($menuid)) {
			return redirect()->to(base_url('warning/alert/2'));
		}
		$data['id'] = enc_dec(2, $this->request->getVar('id'));
		$data['depo'] = enc_dec(2, $this->request->getVar('depo'));
		$data['validasi'] = $this->request->getVar('validasi');
		$listBarang = $this->mfarmasi->detail_permintaanunit('t_permintaan_unit_detail as a', ['a.ID_PERMINTAANUNIT' => $data['id'], 'ds.IDDEPO' => $data['depo']]);
		$permintaan = $this->mfarmasi->get_permintaanunit(['a.ID' => $data['id']]);
		$data['list_barang'] = $listBarang;
		$data['permintaan'] = $permintaan;
		$data['content_title'] = 'Detail Pengajuan Permintaan Barang';
		$data['menunav'] =  $this->lapp->menu_navigation(self::FARMASI_MENU_ID);
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['main_content'] = '';
		return view($this->vfolder . 'inventory/permintaan_barang_detail', $data);
	}
	public function update_status_permintaan()
	{
		try {
			$model = $this->mfarmasi->updateStatusPermintaanUnit();
			if ($model['status'] === false) throw new \Exception($model['message']);
			return $this->response->setJSON(['status' => true, 'message' => $model['message']]);
		} catch (\Exception $e) {
			return $this->response->setStatusCode(500)->setJSON(['error' => $e->getMessage()]);
		}
	}
	public function print_transferbarang()
	{
		$data['id'] = enc_dec(2, $this->request->getVar('id'));
		$data['depo'] = enc_dec(2, $this->request->getVar('depo'));
		$listBarang = $this->mfarmasi->detail_permintaanunit('t_permintaan_unit_detail as a', ['a.ID_PERMINTAANUNIT' => $data['id'], 'ds.IDDEPO' => $data['depo']]);
		$permintaan = $this->mfarmasi->get_permintaanunit(['a.ID' => $data['id']]);
		$data['list_barang'] = $listBarang;
		$data['permintaan'] = $permintaan;

		return view($this->vfolder . 'print/transfer_barang', $data);
	}
	//e: Permintaan Barang Unit

	//s: Monitoring Stok
	public function monitoring_stok()
	{
		$menuid = 657;
		if (!$this->isLoggedIn()) {
			return redirect()->to('/login');
		}
		if (!$this->hasMenuAccess($menuid)) {
			return redirect()->to(base_url('warning/alert/2'));
		}
		$data['content_title'] = 'Monitoring Stok';
		$data['menunav'] =  $this->lapp->menu_navigation(self::FARMASI_MENU_ID);
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['main_content'] = '';
		$data['add_js'] = '';
		return view($this->vfolder . 'inventory/monitoring_stok_view', $data);
	}
	public function monitoring_stok_getdata()
	{
		$column_order = ['a.ID_MUTASI', 'c.KODE_RELASI', 'd.NAMA', 'c.TANGGAL', 'e.KODE_OBAT', 'a.NAMA_BARANG', 'f.NAMA', 'g.NAMA_GOLONGAN', 'a.SALDO_DEPO'];
		$column_search = ['c.KODE_RELASI', 'd.NAMA', 'c.TANGGAL', 'a.NAMA_BARANG', 'f.NAMA', 'g.NAMA_GOLONGAN', 'a.SALDO_DEPO'];
		$order = ['c.KODE' => 'DESC'];
		$addwhere = ['e.STATUSID' => 1];
		if ($this->request->getPost()) {
			$lists = $this->mdt->get_dt_monitoring_stok($column_search, $column_order, $order, $addwhere);
			$data = [];
			$no = $this->request->getPost("start");
			foreach ($lists as $arow) {
				$no++;
				$row = [];
				$row[0] = $no;
				$row[1] = $arow->KODE_RELASI;
				$row[2] = $arow->DEPO;
				$row[3] = dateformatindo($arow->TANGGAL, 71);
				$row[4] = $arow->KODE_OBAT;
				$row[5] = $arow->NAMA_BARANG;
				$row[6] = $arow->NAMA_KATEGORI;
				$row[7] = $arow->NAMA_GOLONGAN;
				$row[8] = $this->helper->formatAngka($arow->SALDO_DEPO, 3);
				$btn_act = '<a href="#" id="btndetail" data-id="' . enc_dec(1, $arow->ID_BARANG) . '" data-depo="' . enc_dec(1, $arow->IDDEPO) . '" data-tgl="' . enc_dec(1, $this->request->getPost('tgl')) . '" class="btn btn-secondary btn-xs"><i class="fa fa-info-circle"></i></a> ';
				$row[9] = $btn_act;
				$data[] = $row;
			}
			$output = [
				"draw" => $this->request->getPost('draw'),
				"recordsTotal" => $this->mdt->count_all_monitoring_stok($addwhere),
				"recordsFiltered" => $this->mdt->count_filtered_monitoring_stok($column_search, $column_order, $order, $addwhere),
				"data" => $data
			];
			return $this->response->setJSON($output);
		}
	}
	public function monitoring_stok_detail()
	{
		$menuid = 657;
		if (!$this->isLoggedIn()) {
			return redirect()->to('/login');
		}
		if (!$this->hasMenuAccess($menuid)) {
			return redirect()->to(base_url('warning/alert/2'));
		}
		$data['id'] = enc_dec(2, $this->request->getVar('id'));
		$data['depo'] = enc_dec(2, $this->request->getVar('depo'));
		$data['tgl'] = enc_dec(2, $this->request->getVar('tgl'));
		$data['content_title'] = 'Monitoring Stok Detail';
		$data['menunav'] =  $this->lapp->menu_navigation(self::FARMASI_MENU_ID);
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['main_content'] = '';
		$data['add_js'] = '';
		return view($this->vfolder . 'inventory/monitoring_stok_detail', $data);
	}
	public function monitoring_stok_detail_getdata()
	{
		$column_order = ['a.ID', 'b.KODE_RELASI', 'c.NAMA', 'd.NAMA', 'b.CREATED_AT', 'a.NAMA_BARANG', 'e.NAMA', 'a.QTY_MASUK', 'a.QTY_KELUAR', 'a.SALDO_DEPO'];
		$column_search = ['b.KODE_RELASI', 'b.TANGGAL', 'b.CREATED_BY'];
		$order = ['b.CREATED_AT' => 'DESC'];
		$addwhere = '';
		if ($this->request->getPost()) {
			$lists = $this->mdt->get_dt_monitoring_stok_detail($column_search, $column_order, $order, $addwhere);
			$data = [];
			$no = $this->request->getPost("start");
			foreach ($lists as $arow) {
				$no++;
				$row = [];
				$row[0] = $no;
				$row[1] = $arow->KODE_RELASI;
				$row[2] = $arow->DEPOASAL;
				$row[3] = $arow->DEPOTUJUAN;
				$row[4] = dateformatindo($arow->CREATED_AT, 92);
				$row[5] = $arow->CREATED_BY ? $this->lib->get_nama_karyawan($arow->CREATED_BY) : '';
				$row[6] = $arow->NAMA_BARANG;
				$row[7] = $arow->MUTASI;
				$row[8] = $this->helper->formatAngka($arow->QTY_MASUK);
				$row[9] = $this->helper->formatAngka($arow->QTY_KELUAR);
				$row[10] = $this->helper->formatAngka($arow->SALDO_DEPO);
				$data[] = $row;
			}
			$output = [
				"draw" => $this->request->getPost('draw'),
				"recordsTotal" => $this->mdt->count_all_monitoring_stok_detail($addwhere),
				"recordsFiltered" => $this->mdt->count_filtered_monitoring_stok_detail($column_search, $column_order, $order, $addwhere),
				"data" => $data
			];
			return $this->response->setJSON($output);
		}
	}
	//e: Monitoring Stok
	//e: Inventory

	// s: Laporan
	// s: Laporan Penjualan
	public function lap_penjualan()
	{
		$menuid = 307;
		if (!$this->isLoggedIn()) {
			return redirect()->to('/login');
		}
		if (!$this->hasMenuAccess($menuid)) {
			return redirect()->to(base_url('warning/alert/2'));
		}
		$data['content_title'] = 'Laporan Penjualan';
		$data['menunav'] =  $this->lapp->menu_navigation(self::FARMASI_MENU_ID);
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['main_content'] = '';
		$data['add_js'] = '';
		return view($this->vfolder . 'laporan/laporan_penjualan_view', $data);
	}
	public function laporan_penjualanbarang()
	{
		$data = [];
		return view($this->vfolder . 'laporan/penjualan/laporan_penjualanbarang_view', $data);
	}
	public function laporan_penjualanbarang_getdata()
	{
		$tbl = "t_billing_obat_detail bod";
		$column_order = ['o.ID', 'o.KODE_OBAT', 'o.BARANG_PROD', 'so.SATUAN', 'JUMLAH', 'RATA_RATA', 'TOTAL'];
		$column_search = ['o.BARANG_PROD', 'o.KODE_OBAT'];
		$order = ['o.ID' => 'ASC'];
		$addwhere = [];
		if ($this->request->getPost()) {
			$lists = $this->mdt->get_dt_laporan_penjualanbarang($tbl, $column_search, $column_order, $order, $addwhere);
			$data = [];
			$no = $this->request->getPost("start");
			$grandTotalJumlah  = 0;
			$grandTotalNominal = 0;
			foreach ($lists as $arow) {
				$no++;
				$row = [];
				$row[0] = $no;
				$row[1] = $arow->KODE_OBAT;
				$row[2] = $arow->BARANG_PROD;
				$row[3] = $arow->SATUAN;
				$row[4] = $this->helper->formatAngka($arow->JUMLAH, 3);
				$row[5] = $this->helper->formatAngka($arow->RATA_RATA, 3);
				$row[6] = $this->helper->formatAngka($arow->TOTAL);
				$data[] = $row;
				$grandTotalJumlah  += $arow->JUMLAH;
				$grandTotalNominal += $arow->TOTAL;
			}
			$data[] = [
				'',
				'<strong>GRAND TOTAL</strong>',
				'',
				'',
				'<strong>' . $this->helper->formatAngka($grandTotalJumlah, 3) . '</strong>',
				'',
				'<strong>' . $this->helper->formatAngka($grandTotalNominal) . '</strong>',
				'DT_RowClass' => 'table-dark text-white',
			];
			$output = [
				"draw" => $this->request->getPost('draw'),
				"recordsTotal" => $this->mdt->count_all_laporan_penjualanbarang($tbl, $addwhere),
				"recordsFiltered" => $this->mdt->count_filtered_laporan_penjualanbarang($tbl, $column_search, $column_order, $order, $addwhere),
				"data" => $data
			];
			echo json_encode($output);
		}
	}
	public function laporan_penjualannota()
	{
		$data = [];
		return view($this->vfolder . 'laporan/penjualan/laporan_penjualannota_view', $data);
	}
	public function laporan_penjualannota_getdata()
	{
		$tbl = "t_billing_obat_detail bod";
		$column_order = ['bo.TGL_PENJUALAN', 'bo.NOTRX_PENJUALAN', 'ps.NAMA', 'pd.NOMR', 'pl.NAMA', 'dk.fullname', 'cb.NAMA', 'pd.NOKARTU', 'pd.NO_SEP', 'o.KODE_OBAT', 'o.BARANG_PROD', 'so.SATUAN', 'bod.JUMLAH', 'bod.HARGA', 'bod.DISKON', 'SUB_TOTAL', 'PPN', 'bod.TOTAL'];
		$column_search = ['bo.NOTRX_PENJUALAN', 'ps.NAMA', 'pd.NOMR', 'pl.NAMA', 'dk.fullname', 'cb.NAMA', 'pd.NOKARTU', 'pd.NO_SEP', 'o.KODE_OBAT', 'o.BARANG_PROD'];
		$order = ['bo.TGL_PENJUALAN' => 'DESC', 'bo.NOTRX_PENJUALAN' => 'ASC'];
		$addwhere = [];
		if ($this->request->getPost()) {
			$lists = $this->mdt->get_dt_laporan_penjualannota($tbl, $column_search, $column_order, $order, $addwhere);
			$data = [];
			$no = $this->request->getPost("start");
			$grouped = [];
			foreach ($lists as $arow) {
				$grouped[$arow->NOTA][] = $arow;
			}
			$grandJumlah = 0;
			$grandDiskon = 0;
			$grandSubTotal = 0;
			$grandPPN = 0;
			$grandTotal = 0;
			foreach ($grouped as $nota => $rows) {
				$totalJumlah = 0;
				$totalDiskon = 0;
				$totalSubTotal = 0;
				$totalPPN = 0;
				$totalTotal = 0;
				foreach ($rows as $arow) {
					$no++;
					$totalJumlah += $arow->JUMLAH;
					$totalDiskon += $arow->DISKON;
					$totalSubTotal += $arow->SUB_TOTAL;
					$totalPPN += $arow->PPN;
					$totalTotal += $arow->TOTAL;

					$row = [];
					$row[0] = $no;
					$row[1] = $arow->TGL ? dateformatindo($arow->TGL, 71) : '';
					$row[2] = $arow->NOTA;
					$row[3] = $arow->PASIEN;
					$row[4] = $arow->NOMR;
					$row[5] = $arow->UNIT;
					$row[6] = $arow->DOKTER;
					$row[7] = $arow->CARABAYAR;
					$row[8] = $arow->NOKARTU;
					$row[9] = $arow->NO_SEP;
					$row[10] = $arow->KODE_OBAT;
					$row[11] = $arow->BARANG_PROD;
					$row[12] = $arow->SATUAN;
					$row[13] = $this->helper->formatAngka($arow->JUMLAH, 3);
					$row[14] = $this->helper->formatAngka($arow->HARGA);
					$row[15] = $this->helper->formatAngka($arow->DISKON);
					$row[16] = $this->helper->formatAngka($arow->SUB_TOTAL);
					$row[17] = $this->helper->formatAngka($arow->PPN);
					$row[18] = $this->helper->formatAngka($arow->TOTAL);
					$data[] = $row;
				}
				$data[] = [
					'',
					'<strong>Total ' . $rows[0]->NOTA . '</strong>',
					'',
					'',
					'',
					'',
					'',
					'',
					'',
					'',
					'',
					'',
					'',
					'<strong>' . $this->helper->formatAngka($totalJumlah, 3) . '</strong>',
					'',
					'<strong>' . $this->helper->formatAngka($totalDiskon) . '</strong>',
					'<strong>' . $this->helper->formatAngka($totalSubTotal) . '</strong>',
					'<strong>' . $this->helper->formatAngka($totalPPN) . '</strong>',
					'<strong>' . $this->helper->formatAngka($totalTotal) . '</strong>',
				];
				$grandJumlah += $totalJumlah;
				$grandDiskon += $totalDiskon;
				$grandSubTotal += $totalSubTotal;
				$grandPPN += $totalPPN;
				$grandTotal += $totalTotal;
			}
			if (!empty($lists)) {
				$data[] = [
					'',
					'<strong>GRAND TOTAL</strong>',
					'',
					'',
					'',
					'',
					'',
					'',
					'',
					'',
					'',
					'',
					'',
					'<strong>' . $this->helper->formatAngka($grandJumlah, 3) . '</strong>',
					'',
					'<strong>' . $this->helper->formatAngka($grandDiskon) . '</strong>',
					'<strong>' . $this->helper->formatAngka($grandSubTotal) . '</strong>',
					'<strong>' . $this->helper->formatAngka($grandPPN) . '</strong>',
					'<strong>' . $this->helper->formatAngka($grandTotal) . '</strong>',
					'DT_RowClass' => 'table-dark text-white',
				];
			}
			$output = [
				"draw" => $this->request->getPost('draw'),
				"recordsTotal" => $this->mdt->count_all_laporan_penjualannota($tbl, $addwhere),
				"recordsFiltered" => $this->mdt->count_filtered_laporan_penjualannota($tbl, $column_search, $column_order, $order, $addwhere),
				"data" => $data
			];
			echo json_encode($output);
		}
	}
	public function laporan_penjualankronis()
	{
		$data = [];
		return view($this->vfolder . 'laporan/penjualan/laporan_penjualankronis_view', $data);
	}
	public function laporan_penjualankronis_getdata()
	{
		$tbl = "t_billing_obat bo";
		$column_order = ['d.IDXDAFTAR', 'd.TGLREG', 'd.NOMR', 'p.NAMA', 'po.NAMA', 'd.NO_SEP', 'bo.NOTRX_PENJUALAN', 'o.KODE_OBAT', 'o.BARANG_PROD', 'so.SATUAN', 'bod.JUMLAH', 'bod.JUMLAH_INACBG', 'bod.JUMLAH_APOL', 'bod.TOTAL', 'bod.TOTAL_INACBG', 'bod.TOTAL_APOL'];
		$column_search = ['d.TGLREG', 'd.NOMR', 'p.NAMA', 'po.NAMA', 'd.NO_SEP', 'bo.NOTRX_PENJUALAN', 'o.KODE_OBAT', 'o.BARANG_PROD'];
		$order = ['d.JAMREG' => 'ASC'];
		$addwhere = [];
		if ($this->request->getPost()) {
			$lists = $this->mdt->get_dt_laporan_penjualankronis($tbl, $column_search, $column_order, $order, $addwhere);
			$data = [];
			$no = $this->request->getPost("start");
			$grandTotalJumlah  = 0;
			$grandTotalJumlahInacbg  = 0;
			$grandTotalJumlahApol  = 0;
			$grandTotalNominal = 0;
			$grandTotalNominalInacbg = 0;
			$grandTotalNominalApol = 0;
			foreach ($lists as $arow) {
				$no++;
				$row = [];
				$row[0] = $no;
				$row[1] = dateformatindo($arow->TGLREG, 71);
				$row[2] = $arow->NOMR;
				$row[3] = $arow->PASIEN;
				$row[4] = $arow->UNIT_ASAL;
				$row[5] = $arow->NO_JAMINAN;
				$row[6] = $arow->NO_NOTA;
				$row[7] = $arow->KODE_OBAT;
				$row[8] = $arow->OBAT;
				$row[9] = $arow->SATUAN;
				$row[10] = $this->helper->formatAngka($arow->JUMLAH, 3);
				$row[11] = $this->helper->formatAngka($arow->JUMLAH_INACBG, 3);
				$row[12] = $this->helper->formatAngka($arow->JUMLAH_APOL, 3);
				$row[13] = $this->helper->formatAngka($arow->TOTAL);
				$row[14] = $this->helper->formatAngka($arow->TOTAL_INACBG);
				$row[15] = $this->helper->formatAngka($arow->TOTAL_APOL);
				$data[] = $row;
				$grandTotalJumlah  += $arow->JUMLAH;
				$grandTotalJumlahInacbg  += $arow->JUMLAH_INACBG;
				$grandTotalJumlahApol  += $arow->JUMLAH_APOL;
				$grandTotalNominal += $arow->TOTAL;
				$grandTotalNominalInacbg += $arow->TOTAL_INACBG;
				$grandTotalNominalApol += $arow->TOTAL_APOL;
			}
			$data[] = [
				'',
				'<strong>GRAND TOTAL</strong>',
				'',
				'',
				'',
				'',
				'',
				'',
				'',
				'',
				'<strong>' . $this->helper->formatAngka($grandTotalJumlah, 3) . '</strong>',
				'<strong>' . $this->helper->formatAngka($grandTotalJumlahInacbg, 3) . '</strong>',
				'<strong>' . $this->helper->formatAngka($grandTotalJumlahApol, 3) . '</strong>',
				'<strong>' . $this->helper->formatAngka($grandTotalNominal) . '</strong>',
				'<strong>' . $this->helper->formatAngka($grandTotalNominalInacbg) . '</strong>',
				'<strong>' . $this->helper->formatAngka($grandTotalNominalApol) . '</strong>',
				'DT_RowClass' => 'table-dark text-white',
			];
			$output = [
				"draw" => $this->request->getPost('draw'),
				"recordsTotal" => $this->mdt->count_all_laporan_penjualankronis($tbl, $addwhere),
				"recordsFiltered" => $this->mdt->count_filtered_laporan_penjualankronis($tbl, $column_search, $column_order, $order, $addwhere),
				"data" => $data
			];
			echo json_encode($output);
		}
	}
	public function laporan_penjualanklaimrajal()
	{
		$data = [];
		return view($this->vfolder . 'laporan/penjualan/laporan_penjualanklaimrajal_view', $data);
	}
	public function laporan_penjualanklaimrajal_getdata()
	{
		$tbl = "t_billing_obat bo";
		$column_order = ['d.IDXDAFTAR', 'd.TGLREG', 'd.NOMR', 'p.NAMA', 'po.NAMA', 'd.NO_SEP', 'bo.NOTRX_PENJUALAN', 'o.KODE_OBAT', 'o.BARANG_PROD', 'so.SATUAN', 'bod.JUMLAH', 'bod.JUMLAH_INACBG', 'bod.JUMLAH_APOL', 'bod.TOTAL', 'bod.TOTAL_INACBG', 'bod.TOTAL_APOL'];
		$column_search = ['d.TGLREG', 'd.NOMR', 'p.NAMA', 'po.NAMA', 'd.NO_SEP', 'bo.NOTRX_PENJUALAN', 'o.KODE_OBAT', 'o.BARANG_PROD'];
		$order = ['d.JAMREG' => 'ASC'];
		$addwhere = [];
		if ($this->request->getPost()) {
			$lists = $this->mdt->get_dt_laporan_penjualanklaimrajal($tbl, $column_search, $column_order, $order, $addwhere);
			$data = [];
			$no = $this->request->getPost("start");
			$grandTotalJumlah  = 0;
			$grandTotalJumlahInacbg  = 0;
			$grandTotalJumlahApol  = 0;
			$grandTotalNominal = 0;
			$grandTotalNominalInacbg = 0;
			$grandTotalNominalApol = 0;
			foreach ($lists as $arow) {
				$no++;
				$row = [];
				$row[0] = $no;
				$row[1] = dateformatindo($arow->TGLREG, 71);
				$row[2] = $arow->NOMR;
				$row[3] = $arow->PASIEN;
				$row[4] = $arow->UNIT_ASAL;
				$row[5] = $arow->NO_JAMINAN;
				$row[6] = $arow->NO_NOTA;
				$row[7] = $arow->KODE_OBAT;
				$row[8] = $arow->OBAT;
				$row[9] = $arow->SATUAN;
				$row[10] = $this->helper->formatAngka($arow->JUMLAH, 3);
				$row[11] = $this->helper->formatAngka($arow->JUMLAH_INACBG, 3);
				$row[12] = $this->helper->formatAngka($arow->JUMLAH_APOL, 3);
				$row[13] = $this->helper->formatAngka($arow->TOTAL);
				$row[14] = $this->helper->formatAngka($arow->TOTAL_INACBG);
				$row[15] = $this->helper->formatAngka($arow->TOTAL_APOL);
				$data[] = $row;
				$grandTotalJumlah  += $arow->JUMLAH;
				$grandTotalJumlahInacbg  += $arow->JUMLAH_INACBG;
				$grandTotalJumlahApol  += $arow->JUMLAH_APOL;
				$grandTotalNominal += $arow->TOTAL;
				$grandTotalNominalInacbg += $arow->TOTAL_INACBG;
				$grandTotalNominalApol += $arow->TOTAL_APOL;
			}
			$data[] = [
				'',
				'<strong>GRAND TOTAL</strong>',
				'',
				'',
				'',
				'',
				'',
				'',
				'',
				'',
				'<strong>' . $this->helper->formatAngka($grandTotalJumlah, 3) . '</strong>',
				'<strong>' . $this->helper->formatAngka($grandTotalJumlahInacbg, 3) . '</strong>',
				'<strong>' . $this->helper->formatAngka($grandTotalJumlahApol, 3) . '</strong>',
				'<strong>' . $this->helper->formatAngka($grandTotalNominal) . '</strong>',
				'<strong>' . $this->helper->formatAngka($grandTotalNominalInacbg) . '</strong>',
				'<strong>' . $this->helper->formatAngka($grandTotalNominalApol) . '</strong>',
				'DT_RowClass' => 'table-dark text-white',
			];
			$output = [
				"draw" => $this->request->getPost('draw'),
				"recordsTotal" => $this->mdt->count_all_laporan_penjualanklaimrajal($tbl, $addwhere),
				"recordsFiltered" => $this->mdt->count_filtered_laporan_penjualanklaimrajal($tbl, $column_search, $column_order, $order, $addwhere),
				"data" => $data
			];
			echo json_encode($output);
		}
	}
	public function laporan_penjualannarkotika()
	{
		$data = [];
		return view($this->vfolder . 'laporan/penjualan/laporan_penjualannarkotika_view', $data);
	}
	public function laporan_penjualannarkotika_getdata()
	{
		$tbl = "t_billing_obat_detail bod";
		$column_order = ['go.ID', 'go.NAMA_GOLONGAN', 'o.KODE_OBAT', 'o.BARANG_PROD', 'd.TGLREG', 'd.NOMR', 'p.NAMA', 'p.ALAMAT', 'dt.fullname', 'JUMLAH'];
		$column_search = ['go.NAMA_GOLONGAN', 'o.KODE_OBAT', 'o.BARANG_PROD', 'd.TGLREG', 'd.NOMR', 'p.NAMA', 'p.ALAMAT', 'dt.fullname'];
		$order = ['go.ID' => 'ASC', 'o.BARANG_PROD' => 'ASC', 'd.IDXDAFTAR' => 'ASC'];
		$addwhere = [];
		if ($this->request->getPost()) {
			$lists = $this->mdt->get_dt_laporan_penjualannarkotika($tbl, $column_search, $column_order, $order, $addwhere);

			$data = [];
			$no   = $this->request->getPost("start");
			$grouped = [];
			foreach ($lists as $arow) {
				$grouped[$arow->IDGOLONGAN][$arow->IDOBAT][] = $arow;
			}
			$grandTotalJumlah  = 0;
			foreach ($grouped as $idGolongan => $obatGroup) {
				$totalGolongan = 0;
				$namaGolongan  = '';

				foreach ($obatGroup as $idObat => $rows) {
					$totalObat    = 0;
					$namaGolongan = $rows[0]->GOLONGAN;

					foreach ($rows as $arow) {
						$no++;
						$totalObat    += $arow->JUMLAH;

						$data[] = [
							$no,
							$arow->GOLONGAN,
							$arow->KODE_OBAT,
							$arow->OBAT,
							dateformatindo($arow->TGLREG, 71),
							$arow->NOMR,
							$arow->PASIEN,
							$arow->ALAMAT,
							$arow->DPJP,
							$this->helper->formatAngka($arow->JUMLAH, 3),
						];
					}
					$totalGolongan += $totalObat;
					$data[] = [
						'',
						'',
						'',
						'<strong>Total ' . $rows[0]->OBAT . '</strong>',
						'',
						'',
						'',
						'',
						'',
						'<strong>' . $this->helper->formatAngka($totalObat, 3) . '</strong>',
					];
				}
				$data[] = [
					'',
					'<strong>Total ' . $namaGolongan . '</strong>',
					'',
					'',
					'',
					'',
					'',
					'',
					'',
					'<strong>' . $this->helper->formatAngka($totalGolongan, 3) . '</strong>',
				];
				$grandTotalJumlah += $totalGolongan;
			}
			$data[] = [
				'',
				'<strong>GRAND TOTAL</strong>',
				'',
				'',
				'',
				'',
				'',
				'',
				'',
				'<strong>' . $this->helper->formatAngka($grandTotalJumlah, 3) . '</strong>',
				'DT_RowClass' => 'table-dark text-white',
			];
			$output = [
				"draw"            => $this->request->getPost('draw'),
				"recordsTotal"    => $this->mdt->count_all_laporan_penjualannarkotika($tbl, $addwhere),
				"recordsFiltered" => $this->mdt->count_filtered_laporan_penjualannarkotika($tbl, $column_search, $column_order, $order, $addwhere),
				"data"            => $data,
			];
			echo json_encode($output);
		}
	}
	public function laporan_penjualandpjp()
	{
		$data = [];
		return view($this->vfolder . 'laporan/penjualan/laporan_penjualandpjp_view', $data);
	}
	public function laporan_penjualandpjp_getdata()
	{
		$tbl = "t_billing_obat_detail bod";
		$column_order = ['d.ID', 'd.fullname', 'o.KODE_OBAT', 'o.BARANG_PROD', 'so.SATUAN', 'JUMLAH', 'TOTAL'];
		$column_search = ['d.fullname', 'o.KODE_OBAT', 'o.BARANG_PROD'];
		$order = ['d.ID' => 'ASC', 'o.ID' => 'ASC'];
		$addwhere = [];
		if ($this->request->getPost()) {
			$lists = $this->mdt->get_dt_laporan_penjualandpjp($tbl, $column_search, $column_order, $order, $addwhere);
			$data = [];
			$no = $this->request->getPost("start");
			$grouped = [];
			foreach ($lists as $arow) {
				$grouped[$arow->IDDPJP][] = $arow;
			}
			$grandTotalJumlah  = 0;
			$grandTotalNominal = 0;
			foreach ($grouped as $idDpjp => $rows) {
				$totalJumlah = 0;
				$totalNominal = 0;
				foreach ($rows as $arow) {
					$no++;
					$totalJumlah  += $arow->JUMLAH;
					$totalNominal += $arow->TOTAL;

					$row    = [];
					$row[0] = $no;
					$row[1] = $arow->DPJP;
					$row[2] = $arow->KODE_OBAT;
					$row[3] = $arow->OBAT;
					$row[4] = $arow->SATUAN;
					$row[5] = $this->helper->formatAngka($arow->JUMLAH, 3);
					$row[6] = $this->helper->formatAngka($arow->TOTAL);
					$data[] = $row;
				}
				$data[] = [
					'',
					'<strong>Total ' . $rows[0]->DPJP . '</strong>',
					'',
					'',
					'',
					'<strong>' . $this->helper->formatAngka($totalJumlah, 3)  . '</strong>',
					'<strong>' . $this->helper->formatAngka($totalNominal) . '</strong>',
				];
				$grandTotalJumlah  += $totalJumlah;
				$grandTotalNominal += $totalNominal;
			}
			$data[] = [
				'',
				'<strong>GRAND TOTAL</strong>',
				'',
				'',
				'',
				'<strong>' . $this->helper->formatAngka($grandTotalJumlah, 3) . '</strong>',
				'<strong>' . $this->helper->formatAngka($grandTotalNominal) . '</strong>',
				'DT_RowClass' => 'table-dark text-white',
			];
			$output = [
				"draw"            => $this->request->getPost('draw'),
				"recordsTotal"    => $this->mdt->count_all_laporan_penjualandpjp($tbl, $addwhere),
				"recordsFiltered" => $this->mdt->count_filtered_laporan_penjualandpjp($tbl, $column_search, $column_order, $order, $addwhere),
				"data"            => $data,
			];
			echo json_encode($output);
		}
	}
	public function laporan_penjualanbayar()
	{
		$data = [];
		return view($this->vfolder . 'laporan/penjualan/laporan_penjualanbayar_view', $data);
	}
	public function laporan_penjualanbayar_getdata()
	{
		$tbl = "t_billing_obat_detail bod";
		$column_order = ['b.ID', 'b.NAMA', 'o.KODE_OBAT', 'o.BARANG_PROD', 'so.SATUAN', 'JUMLAH', 'TOTAL'];
		$column_search = ['b.NAMA', 'o.KODE_OBAT', 'o.BARANG_PROD'];
		$order = ['b.ID' => 'ASC', 'o.ID' => 'ASC'];
		$addwhere = [];
		if ($this->request->getPost()) {
			$lists = $this->mdt->get_dt_laporan_penjualanbayar($tbl, $column_search, $column_order, $order, $addwhere);
			$data = [];
			$no = $this->request->getPost("start");
			$grouped = [];
			foreach ($lists as $arow) {
				$grouped[$arow->IDBAYAR][] = $arow;
			}
			$grandTotalJumlah  = 0;
			$grandTotalNominal = 0;
			foreach ($grouped as $idBayar => $rows) {
				$totalJumlah = 0;
				$totalNominal = 0;
				foreach ($rows as $arow) {
					$no++;
					$totalJumlah  += $arow->JUMLAH;
					$totalNominal += $arow->TOTAL;

					$row    = [];
					$row[0] = $no;
					$row[1] = $arow->BAYAR;
					$row[2] = $arow->KODE_OBAT;
					$row[3] = $arow->OBAT;
					$row[4] = $arow->SATUAN;
					$row[5] = $this->helper->formatAngka($arow->JUMLAH, 3);
					$row[6] = $this->helper->formatAngka($arow->TOTAL);
					$data[] = $row;
				}
				$data[] = [
					'',
					'<strong>Total ' . $rows[0]->BAYAR . '</strong>',
					'',
					'',
					'',
					'<strong>' . $this->helper->formatAngka($totalJumlah, 3)  . '</strong>',
					'<strong>' . $this->helper->formatAngka($totalNominal) . '</strong>',
				];
				$grandTotalJumlah  += $totalJumlah;
				$grandTotalNominal += $totalNominal;
			}
			$data[] = [
				'',
				'<strong>GRAND TOTAL</strong>',
				'',
				'',
				'',
				'<strong>' . $this->helper->formatAngka($grandTotalJumlah, 3) . '</strong>',
				'<strong>' . $this->helper->formatAngka($grandTotalNominal) . '</strong>',
				'DT_RowClass' => 'table-dark text-white',
			];
			$output = [
				"draw"            => $this->request->getPost('draw'),
				"recordsTotal"    => $this->mdt->count_all_laporan_penjualanbayar($tbl, $addwhere),
				"recordsFiltered" => $this->mdt->count_filtered_laporan_penjualanbayar($tbl, $column_search, $column_order, $order, $addwhere),
				"data"            => $data,
			];
			echo json_encode($output);
		}
	}
	public function laporan_penjualanrajal()
	{
		$data = [];
		return view($this->vfolder . 'laporan/penjualan/laporan_penjualanrajal_view', $data);
	}
	public function laporan_penjualanrajal_getdata()
	{
		$tbl = "t_billing_obat_detail bod";
		$column_order = ['d.ID', 'd.NAMA', 'p.NAMA', 'JUMLAH', 'TOTAL'];
		$column_search = ['d.NAMA', 'p.NAMA'];
		$order = ['d.ID' => 'ASC', 'p.ID' => 'ASC'];
		$addwhere = [];
		if ($this->request->getPost()) {
			$lists = $this->mdt->get_dt_laporan_penjualanrajal($tbl, $column_search, $column_order, $order, $addwhere);
			$data = [];
			$no = $this->request->getPost("start");
			$grandTotalJumlah  = 0;
			$grandTotalNominal = 0;
			foreach ($lists as $arow) {
				$no++;
				$row = [];
				$row[0] = $no;
				$row[1] = $arow->DEPO;
				$row[2] = $arow->POLI;
				$row[3] = $this->helper->formatAngka($arow->JUMLAH, 3);
				$row[4] = $this->helper->formatAngka($arow->TOTAL);
				$data[] = $row;
			}
			$output = [
				"draw" => $this->request->getPost('draw'),
				"recordsTotal" => $this->mdt->count_all_laporan_penjualanrajal($tbl, $addwhere),
				"recordsFiltered" => $this->mdt->count_filtered_laporan_penjualanrajal($tbl, $column_search, $column_order, $order, $addwhere),
				"data" => $data
			];
			echo json_encode($output);
		}
	}
	public function laporan_penjualanranap()
	{
		$data = [];
		return view($this->vfolder . 'laporan/penjualan/laporan_penjualanranap_view', $data);
	}
	public function laporan_penjualanranap_getdata()
	{
		$column_order = ['resep.IDDEPO', 'resep.DEPO', 'resep.RUANG', 'resep.JUMLAH', 'resep.TOTAL'];
		$column_search = ['resep.DEPO', 'resep.RUANG'];
		$order = ['resep.IDDEPO' => 'ASC', 'resep.IDRUANG' => 'ASC'];
		if ($this->request->getPost()) {
			$lists = $this->mdt->get_dt_laporan_penjualanranap($column_search, $column_order, $order);
			$data = [];
			$no = $this->request->getPost("start");
			$grandTotalJumlah  = 0;
			$grandTotalNominal = 0;
			foreach ($lists as $arow) {
				$no++;
				$row = [];
				$row[0] = $no;
				$row[1] = $arow->DEPO;
				$row[2] = $arow->RUANG;
				$row[3] = $this->helper->formatAngka($arow->JUMLAH, 3);
				$row[4] = $this->helper->formatAngka($arow->TOTAL);
				$data[] = $row;
				$grandTotalJumlah  += $arow->JUMLAH;
				$grandTotalNominal += $arow->TOTAL;
			}
			$data[] = [
				'',
				'<strong>GRAND TOTAL</strong>',
				'',
				'<strong>' . $this->helper->formatAngka($grandTotalJumlah, 3) . '</strong>',
				'<strong>' . $this->helper->formatAngka($grandTotalNominal) . '</strong>',
				'DT_RowClass' => 'table-dark text-white',
			];
			$output = [
				"draw" => $this->request->getPost('draw'),
				"recordsTotal" => $this->mdt->count_all_laporan_penjualanranap(),
				"recordsFiltered" => $this->mdt->count_filtered_laporan_penjualanranap($column_search, $column_order, $order),
				"data" => $data
			];
			echo json_encode($output);
		}
	}
	public function laporan_kunjunganresep()
	{
		$data = [];
		return view($this->vfolder . 'laporan/penjualan/laporan_kunjunganresep_view', $data);
	}
	public function laporan_kunjunganresep_getdata()
	{
		$column_order = ['BULAN_SORT', 'UMUM', 'JKN', 'RANAP', 'RAJAL', 'TOTAL'];
		$column_search = ['BULAN'];
		$order = ['BULAN_SORT' => 'ASC'];
		if ($this->request->getPost()) {
			$lists = $this->mdt->get_dt_laporan_kunjunganresep($column_search, $column_order, $order);
			$data = [];
			$grandUmum = 0;
			$grandJkn = 0;
			$grandRanap = 0;
			$grandRajal = 0;
			$grandTotal = 0;
			foreach ($lists as $arow) {
				$row = [];
				$row[0] = $arow->BULAN;
				$row[1] = $this->helper->formatAngka($arow->UMUM);
				$row[2] = $this->helper->formatAngka($arow->JKN);
				$row[3] = $this->helper->formatAngka($arow->RANAP);
				$row[4] = $this->helper->formatAngka($arow->RAJAL);
				$row[5] = '<strong>' . $this->helper->formatAngka($arow->TOTAL) . '</strong>';
				$data[] = $row;

				$grandUmum += $arow->UMUM;
				$grandJkn += $arow->JKN;
				$grandRanap += $arow->RANAP;
				$grandRajal += $arow->RAJAL;
				$grandTotal += $arow->TOTAL;
			}
			$data[] = [
				'<strong>GRAND TOTAL</strong>',
				'<strong>' . $this->helper->formatAngka($grandUmum) . '</strong>',
				'<strong>' . $this->helper->formatAngka($grandJkn) . '</strong>',
				'<strong>' . $this->helper->formatAngka($grandRanap) . '</strong>',
				'<strong>' . $this->helper->formatAngka($grandRajal) . '</strong>',
				'<strong>' . $this->helper->formatAngka($grandTotal) . '</strong>',
				'DT_RowClass' => 'table-dark text-white',
			];
			$output = [
				"draw" => $this->request->getPost('draw'),
				"recordsTotal" => $this->mdt->count_all_laporan_kunjunganresep(),
				"recordsFiltered" => $this->mdt->count_filtered_laporan_kunjunganresep($column_search, $column_order, $order),
				"data" => $data
			];
			echo json_encode($output);
		}
	}
	// e: Laporan Penjualan

	// s: Laporan Pengadaan
	public function lap_pembelian()
	{
		$menuid = 643;
		if (!$this->isLoggedIn()) {
			return redirect()->to('/login');
		}
		if (!$this->hasMenuAccess($menuid)) {
			return redirect()->to(base_url('warning/alert/2'));
		}
		$data['content_title'] = 'Laporan Pembelian';
		$data['menunav'] =  $this->lapp->menu_navigation(self::FARMASI_MENU_ID);
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['main_content'] = '';
		$data['add_js'] = '';
		return view($this->vfolder . 'laporan/laporan_pembelian_view', $data);
	}
	public function laporan_penerimaanbarang()
	{
		$data = [];
		return view($this->vfolder . 'laporan/pembelian/laporan_penerimaanbarang_view', $data);
	}
	public function laporan_penerimaanbarang_getdata()
	{
		$tbl = "t_penerimaan_barang_detail pbd";
		$column_order = ['pbd.ID', 's.NAMA', 'pb.KODE', 'pb.TGL_TERIMA', 'o.KODE_OBAT', 'pbd.NAMA_BARANG', 'pb.NO_FAKTUR', 'pbd.JUMLAH_TERIMA', 'pbd.SATUAN_TERIMA', 'pbd.HARGA', 'pbd.GROSS', 'pbd.DISKON', 'pbd.SUB_TOTAL', 'TOTAL'];
		$column_search = ['o.KODE_OBAT', 'pbd.NAMA_BARANG', 'pb.NO_FAKTUR'];
		$order = ['pb.IDSUPPLIER' => 'ASC', 'pbd.NAMA_BARANG' => 'ASC'];
		$addwhere = ['pbd.STATUS' => '1', 'pbd.JUMLAH_TERIMA >' => 0];
		if ($this->request->getPost()) {
			$lists = $this->mdt->get_dt_laporan_penerimaanbarang($tbl, $column_search, $column_order, $order, $addwhere);
			$data = [];
			$no = $this->request->getPost("start");
			$grouped = [];
			foreach ($lists as $arow) {
				$grouped[$arow->IDSUPPLIER][] = $arow;
			}
			$grandTotalJumlah  = 0;
			$grandGross  = 0;
			$grandSubtotal = 0;
			$grandTotal = 0;
			foreach ($grouped as $idSupp => $rows) {
				$jumlah = 0;
				$gross = 0;
				$subtotal = 0;
				$total = 0;
				foreach ($rows as $arow) {
					$no++;
					$jumlah  += $arow->JUMLAH_TERIMA;
					$gross  += $arow->GROSS;
					$subtotal += $arow->SUB_TOTAL;
					$total += $arow->TOTAL;

					$row    = [];
					$row[0] = $no;
					$row[1] = $arow->NAMASUPPLIER;
					$row[2] = $arow->KODE;
					$row[3] = dateformatindo($arow->TGL_TERIMA, 71);
					$row[4] = $arow->KODE_OBAT;
					$row[5] = $arow->NAMA_BARANG;
					$row[6] = $arow->NO_FAKTUR;
					$row[7] = $this->helper->formatAngka($arow->JUMLAH_TERIMA, 3);
					$row[8] = $arow->SATUAN_TERIMA;
					$row[9] = $this->helper->formatAngka($arow->HARGA);
					$row[10] = $this->helper->formatAngka($arow->GROSS);
					$row[11] = $this->helper->formatAngka($arow->DISKON);
					$row[12] = $this->helper->formatAngka($arow->SUB_TOTAL);
					$row[13] = $this->helper->formatAngka($arow->TOTAL);
					$data[] = $row;
				}
				$data[] = [
					'',
					'<strong>Total ' . $rows[0]->NAMASUPPLIER . '</strong>',
					'',
					'',
					'',
					'',
					'',
					'<strong>' . $this->helper->formatAngka($jumlah, 3)  . '</strong>',
					'',
					'',
					'<strong>' . $this->helper->formatAngka($gross) . '</strong>',
					'',
					'<strong>' . $this->helper->formatAngka($subtotal) . '</strong>',
					'<strong>' . $this->helper->formatAngka($total) . '</strong>',
				];
				$grandTotalJumlah  += $jumlah;
				$grandGross += $gross;
				$grandSubtotal += $subtotal;
				$grandTotal += $total;
			}
			$data[] = [
				'',
				'<strong>GRAND TOTAL</strong>',
				'',
				'',
				'',
				'',
				'',
				'<strong>' . $this->helper->formatAngka($grandTotalJumlah, 3)  . '</strong>',
				'',
				'',
				'<strong>' . $this->helper->formatAngka($grandGross) . '</strong>',
				'',
				'<strong>' . $this->helper->formatAngka($grandSubtotal) . '</strong>',
				'<strong>' . $this->helper->formatAngka($grandTotal) . '</strong>',
				'DT_RowClass' => 'table-dark text-white',
			];
			$output = [
				"draw"            => $this->request->getPost('draw'),
				"recordsTotal"    => $this->mdt->count_all_laporan_penerimaanbarang($tbl, $addwhere),
				"recordsFiltered" => $this->mdt->count_filtered_laporan_penerimaanbarang($tbl, $column_search, $column_order, $order, $addwhere),
				"data"            => $data,
			];
			echo json_encode($output);
		}
	}
	// e: Laporan Pengadaan

	// s: Laporan Inventory
	public function lap_inventory()
	{
		$menuid = 306;
		if (!$this->isLoggedIn()) {
			return redirect()->to('/login');
		}
		if (!$this->hasMenuAccess($menuid)) {
			return redirect()->to(base_url('warning/alert/2'));
		}
		$data['content_title'] = 'Laporan Inventory';
		$data['menunav'] =  $this->lapp->menu_navigation(self::FARMASI_MENU_ID);
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['main_content'] = '';
		$data['add_js'] = '';
		return view($this->vfolder . 'laporan/laporan_inventory_view', $data);
	}
	public function laporan_kartustok()
	{
		$data = [];
		return view($this->vfolder . 'laporan/inventory/laporan_kartustok_view', $data);
	}
	public function laporan_kartustok_getdata()
	{
		if ($this->request->getPost()) {
			$lists = $this->mdt->get_dt_laporan_kartustok();
			$data = [];
			$start = (int) $this->request->getPost("start");
			$hasSaldoAwal = $this->request->getPost('tgldari') != '' && $this->request->getPost('depo') != '' && $this->request->getPost('obat') != '' && (($this->request->getPost('search')['value'] ?? '') == '');
			$no = max(0, $start - ($hasSaldoAwal && $start > 0 ? 1 : 0));
			foreach ($lists as $arow) {
				$row = [];
				if ($arow->JENIS_ROW == 'SALDO AWAL') {
					$row[0] = '';
					$row[1] = '';
					$row[2] = '';
					$row[3] = '';
					$row[4] = '';
					$row[5] = $arow->KODE_OBAT;
					$row[6] = '<strong>SALDO AWAL - ' . $arow->NAMA_BARANG . '</strong>';
					$row[7] = $arow->SATUAN;
					$row[8] = '';
					$row[9] = '';
					$row[10] = '<strong>SALDO AWAL</strong>';
					$row[11] = $this->helper->formatAngka(0, 3);
					$row[12] = $this->helper->formatAngka(0, 3);
					$row[13] = '<strong>' . $this->helper->formatAngka($arow->SALDO_DEPO, 3) . '</strong>';
					$row['DT_RowClass'] = 'table-info';
				} else {
					$no++;
					$row[0] = $no;
					$row[1] = dateformatindo($arow->TANGGAL, 71);
					$row[2] = $arow->KODE_RELASI;
					$row[3] = $arow->DEPO_ASAL;
					$row[4] = $arow->DEPO_TUJUAN;
					$row[5] = $arow->KODE_OBAT;
					$row[6] = $arow->NAMA_BARANG;
					$row[7] = $arow->SATUAN;
					$row[8] = $arow->BATCH_FAKTUR;
					$row[9] = $arow->EXPIRED_DATE ? dateformatindo($arow->EXPIRED_DATE, 71) : '';
					$row[10] = $arow->MUTASI;
					$row[11] = $this->helper->formatAngka($arow->QTY_MASUK, 3);
					$row[12] = $this->helper->formatAngka($arow->QTY_KELUAR, 3);
					$row[13] = $this->helper->formatAngka($arow->SALDO_DEPO, 3);
				}
				$data[] = $row;
			}
			$output = [
				"draw" => $this->request->getPost('draw'),
				"recordsTotal" => $this->mdt->count_all_laporan_kartustok(),
				"recordsFiltered" => $this->mdt->count_filtered_laporan_kartustok(),
				"data" => $data
			];
			echo json_encode($output);
		}
	}
	public function laporan_stokopname()
	{
		$data = [];
		return view($this->vfolder . 'laporan/inventory/laporan_stokopname_view', $data);
	}

	public function laporan_fastslow()
	{
		return view($this->vfolder . 'laporan/inventory/laporan_fastslow_view');
	}

	public function laporan_fastslow_getdata()
	{
		if (!$this->request->getPost()) {
			return $this->response->setStatusCode(405)->setJSON(['data' => []]);
		}

		$rows = $this->mdt->get_laporan_fastslow();
		$data = [];
		$no = 0;

		foreach ($rows as $item) {
			$no++;
			$badge = [
				'FAST MOVING' => 'success',
				'SLOW MOVING' => 'warning',
				'NON MOVING'  => 'danger',
			][$item->KLASIFIKASI] ?? 'secondary';

			$data[] = [
				$no,
				$item->KODE_OBAT,
				$item->BARANG_PROD,
				$item->KATEGORI,
				$item->SATUAN,
				$this->helper->formatAngka($item->PERSEDIAAN_AWAL, 3),
				$this->helper->formatAngka($item->BARANG_MASUK, 3),
				$this->helper->formatAngka($item->BARANG_KELUAR, 3),
				$this->helper->formatAngka($item->PERSEDIAAN_AKHIR, 3),
				$this->helper->formatAngka($item->RATA_RATA_PERSEDIAAN, 3),
				$item->TURN_OVER_RATIO === null ? '-' : $this->helper->formatAngka($item->TURN_OVER_RATIO, 3),
				'<span class="badge badge-' . $badge . '">' . $item->KLASIFIKASI . '</span>',
				$item->KLASIFIKASI,
			];
		}

		return $this->response->setJSON(['data' => $data]);
	}
	public function laporan_stokopname_getdata()
	{
		$tbl = "t_opname_detail opd";
		$column_order = ['opd.ID', 'o.KODE_OBAT', 'opd.NAMA_OBAT', 'so.SATUAN', 'opd.HPP', 'opd.EXPIRED_DATE', 'od.BATCH_FAKTUR', 'opd.STOK_SISTEM', 'opd.STOK_AKTUAL', 'opd.SELISIH', 'opd.SUB_TOTAL_AKTUAL', 'opd.SUB_TOTAL_SELISIH'];
		$column_search = ['o.BARANG_PROD', 'o.KODE_OBAT'];
		$order = ['opd.ID' => 'ASC'];
		$addwhere = ['op.STATUS' => 'approved'];
		if ($this->request->getPost()) {
			$lists = $this->mdt->get_dt_laporan_stokopname($tbl, $column_search, $column_order, $order, $addwhere);
			$data = [];
			$no = $this->request->getPost("start");
			$grandTotalSistem  = 0;
			$grandTotalAktual  = 0;
			$grandTotalSelisih  = 0;
			$grandTotalKurang = 0;
			$grandTotalLebih = 0;
			$grandTotalHargaAktual = 0;
			$grandTotalHargaSelisih = 0;
			foreach ($lists as $arow) {
				$no++;
				$row = [];
				$row[0] = $no;
				$row[1] = $arow->KODE_OBAT;
				$row[2] = $arow->NAMA_OBAT;
				$row[3] = $arow->SATUAN;
				$row[4] = $this->helper->formatAngka($arow->HPP);
				$row[5] = dateformatindo($arow->EXPIRED_DATE, 71);
				$row[6] = $arow->BATCH_FAKTUR;
				$row[7] = $this->helper->formatAngka($arow->STOK_SISTEM, 3);
				$row[8] = $this->helper->formatAngka($arow->STOK_AKTUAL, 3);
				$row[9] = $this->helper->formatAngka($arow->SELISIH, 3);
				$row[10] = $this->helper->formatAngka($arow->SUB_TOTAL_AKTUAL);
				$row[11] = $this->helper->formatAngka($arow->SUB_TOTAL_SELISIH);
				$data[] = $row;
				$grandTotalSistem  += $arow->STOK_SISTEM;
				$grandTotalAktual  += $arow->STOK_AKTUAL;
				$grandTotalSelisih  += $arow->SELISIH;
				if ($arow->SELISIH < 0) {
					$grandTotalKurang += abs($arow->SELISIH);
				} else {
					$grandTotalLebih += $arow->SELISIH;
				}
				$grandTotalHargaAktual += $arow->SUB_TOTAL_AKTUAL;
				$grandTotalHargaSelisih += $arow->SUB_TOTAL_SELISIH;
			}
			$data[] = [
				'',
				'',
				'<strong>GRAND TOTAL</strong>',
				'',
				'',
				'',
				'',
				'<strong>' . $this->helper->formatAngka($grandTotalSistem, 3) . '</strong>',
				'<strong>' . $this->helper->formatAngka($grandTotalAktual, 3) . '</strong>',
				'<strong>Neto: ' . $this->helper->formatAngka($grandTotalSelisih, 3) . '</strong><br>' .
					'<small>Kurang: ' . $this->helper->formatAngka($grandTotalKurang, 3) .
					' | Lebih: ' . $this->helper->formatAngka($grandTotalLebih, 3) . '</small>',
				'<strong>' . $this->helper->formatAngka($grandTotalHargaAktual) . '</strong>',
				'<strong>' . $this->helper->formatAngka($grandTotalHargaSelisih) . '</strong>',
				'DT_RowClass' => 'table-dark text-white',
			];
			$output = [
				"draw" => $this->request->getPost('draw'),
				"recordsTotal" => $this->mdt->count_all_laporan_stokopname($tbl, $addwhere),
				"recordsFiltered" => $this->mdt->count_filtered_laporan_stokopname($tbl, $column_search, $column_order, $order, $addwhere),
				"data" => $data
			];
			echo json_encode($output);
		}
	}
	// e: Laporan Inventory
	// e: Laporan

	//s: Autocomplete
	public function autocomplete_obat()
	{
		$term  	= $this->request->getVar('query');
		$depo  	= $this->request->getVar('depo');
		$jkn  	= $this->request->getVar('jkn') == '' || $this->request->getVar('jkn') == null ? '0' : $this->request->getVar('jkn');
		$nama_obat = explode(' - ', $this->request->getVar('nama_obat'))[0];
		if (!empty($nama_obat)) {
			$where = " AND a.NAMA_OBAT LIKE '%" . $nama_obat . "%' ";
		} else {
			$where 	= " AND (a.BARANG_PROD LIKE '%" . $term . "%' OR a.KOMPOSISI LIKE '%" . $term . "%') ";
		}

		$obat = $this->mfarmasi->qobat_stokdepo(0, $depo, $where)->getResult();

		$data = [];
		foreach ($obat as $item) {
			$data[] = [
				'label'     => $item->BARANG_PROD,
				'value'     => $item->ID,
				'kode'      => $item->KODE_OBAT,
				'obat'      => $item->NAMA_OBAT,
				'stock'     => $item->STOK,
				'harga'     => $jkn == '1' ? $item->HARGA_JUAL_BPJS : $item->HARGA_JUAL,
				'komposisi' => $item->KOMPOSISI ?? '',
				'volume'    => $item->VOLUME,
				'satuan'    => $item->NAMA_SATUAN,
				'golongan'  => $item->NAMA_GOLONGAN,
			];
		}

		return $this->response->setJSON($data);
	}
	public function autocomplete_bmhp()
	{
		$term  	= $this->request->getVar('query');
		$depo  	= $this->request->getVar('depo');
		$jkn  	= $this->request->getVar('jkn') == '' || $this->request->getVar('jkn') == null ? '0' : $this->request->getVar('jkn');
		$where 	= " AND (a.BARANG_PROD LIKE '%" . $term . "%' OR a.KOMPOSISI LIKE '%" . $term . "%') AND (a.IDKATEGORI_BARANG = '3' OR a.IDKATEGORI_BARANG = '2') ";

		$obat = $this->mfarmasi->qobat_stokdepo(0, $depo, $where)->getResult();

		$data = [];
		foreach ($obat as $item) {
			$data[] = [
				'label'     => $item->BARANG_PROD,
				'value'     => $item->ID,
				'kode'      => $item->KODE_OBAT,
				'obat'      => $item->NAMA_OBAT,
				'stock'     => $item->STOK,
				'harga'     => $jkn == '1' ? $item->HARGA_JUAL_BPJS : $item->HARGA_JUAL,
				'komposisi' => $item->KOMPOSISI,
				'volume'    => $item->VOLUME,
				'satuan'    => $item->NAMA_SATUAN,
				'golongan'  => $item->NAMA_GOLONGAN,
			];
		}

		return $this->response->setJSON($data);
	}
	public function autocomplete_barang_supplier()
	{
		$term     = $this->request->getVar('query');
		$supplier = $this->request->getVar('supplier');
		$depo  	  = $this->request->getVar('depo');
		$where    = " AND (a.BARANG_PROD LIKE '%" . $term . "%' OR a.KOMPOSISI LIKE '%" . $term . "%') AND a.IDSUPPLIER LIKE '%" . $supplier . "%' ";

		$obat = $this->mfarmasi->qobat_stokdepo(0, $depo, $where)->getResult();

		$data = [];
		foreach ($obat as $item) {
			$data[] = [
				'label'     	=> $item->BARANG_PROD,
				'value'        	=> $item->ID,
				'kode'      	=> $item->KODE_OBAT,
				'obat'         	=> $item->NAMA_OBAT,
				'stock'        	=> $item->STOK,
				'harga'        	=> $item->HARGA_JUAL,
				'komposisi'    	=> $item->KOMPOSISI,
				'volume'       	=> $item->VOLUME,
				'isi'       	=> $item->ISI_SATUAN,
				'idsatuan'     	=> $item->SATUAN,
				'satuan'       	=> $item->NAMA_SATUAN,
				'idsatuanbesar'	=> $item->SATUAN_BESAR,
				'satuanbesar'  	=> $item->NAMA_SATUAN_BESAR,
				'golongan'  	=> $item->NAMA_GOLONGAN,
			];
		}

		return $this->response->setJSON($data);
	}

	public function template_resep()
	{
		$menuid = 656;
		if (!$this->isLoggedIn()) {
			return redirect()->to('/login');
		}

		if (!$this->hasMenuAccess($menuid)) {
			return redirect()->to(base_url('warning/alert/2'));
		}

		helper('myref');
		$data['menuid'] = $menuid;
		$data['title'] = 'Template Resep';
		$data['content_title'] = 'Template Resep';
		$data['menunav'] = $this->lapp->menu_navigation(self::FARMASI_MENU_ID);
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['main_content'] = '';
		$data['add_js'] = '';
		$data['modul'] = trim((string) $this->request->getGet('modul'));
		$data += $this->templateResepFormReferences();

		return view($this->vfolder . 'template_resep_view', $data);
	}

	public function browse_template_resep()
	{
		if (!$this->isLoggedIn()) {
			return redirect()->to('/login');
		}

		$data = [
			'embeddedTemplate' => true,
			'modul' => trim((string) ($this->request->getGet('modul') ?? 'resep')) ?: 'resep',
			'typeFilter' => (int) ($this->request->getGet('type') ?? 0),
			'dokterFilter' => (int) ($this->request->getGet('iddokter') ?? $this->request->getGet('dokter') ?? 0),
			'klinikFilter' => (int) ($this->request->getGet('idklinik') ?? $this->request->getGet('klinik') ?? 0),
			'tindakanFilter' => (int) ($this->request->getGet('idtindakan') ?? $this->request->getGet('tindakan') ?? 0),
		];
		$data += $this->templateResepFormReferences();
		return view($this->vfolder . 'template_resep_view', $data);

		$depo = (int) ($this->request->getGet('depo') ?? 0);
		$typeFilter = (int) ($this->request->getGet('type') ?? 0);
		$dokterFilter = (int) ($this->request->getGet('iddokter') ?? $this->request->getGet('dokter') ?? 0);
		$klinikFilter = (int) ($this->request->getGet('idklinik') ?? $this->request->getGet('klinik') ?? 0);
		$tindakanFilter = (int) ($this->request->getGet('idtindakan') ?? $this->request->getGet('tindakan') ?? 0);

		$references = $this->templateResepLabelReferences();
		$types = $references['types'];
		$builder = $this->dbfarmasi->table('f_template_resep tr')
			->select('tr.*, COALESCE(SUM(CASE WHEN d.JENIS_DETAIL = 2 THEN COALESCE(d.JUMLAH_AKTUAL, 0) ELSE COALESCE(d.JUMLAH, 0) END * COALESCE(o.HARGA_JUAL, 0)), 0) AS ESTIMASI_TOTAL_UMUM, COALESCE(SUM(CASE WHEN d.JENIS_DETAIL = 2 THEN COALESCE(d.JUMLAH_AKTUAL, 0) ELSE COALESCE(d.JUMLAH, 0) END * COALESCE(o.HARGA_JUAL_BPJS, 0)), 0) AS ESTIMASI_TOTAL_BPJS', false)
			->join('f_template_resep_detail d', 'd.IDTEMPLATE = tr.ID', 'left')
			->join('f_obat o', 'o.ID = d.IDOBAT', 'left')
			->where('tr.STATUSID', 1);

		if ($typeFilter > 0) {
			$builder->where('tr.TYPE_TEMPLATE', $typeFilter);
		}
		if ($dokterFilter > 0) {
			$builder->groupStart()
				->where('tr.IDDOKTER', $dokterFilter)
				->orWhere('tr.IDDOKTER', 0)
				->groupEnd();
		}
		if ($klinikFilter > 0) {
			$builder->groupStart()
				->where('tr.IDKLINIK', $klinikFilter)
				->orWhere('tr.IDKLINIK', 0)
				->groupEnd();
		}
		if ($tindakanFilter > 0) {
			$builder->where('tr.IDTINDAKAN', $tindakanFilter);
		}

		$rows = $builder->groupBy('tr.ID')
			->orderBy('tr.ID', 'DESC')
			->get()->getResultArray();

		$dokters = $references['dokters'];
		$kliniks = $references['kliniks'];
		$tindakans = $references['tindakans'];
		$stokBuilder = $this->dbfarmasi->table('f_depo_stok')
			->select('IDOBAT, SUM(STOK) AS STOK', false)
			->groupBy('IDOBAT');
		if ($depo > 0) {
			$stokBuilder->where('IDDEPO', $depo);
		}
		$stokMap = array_column($stokBuilder->get()->getResultArray(), 'STOK', 'IDOBAT');

		foreach ($rows as &$row) {
			$row['NAMA_LABEL'] = !empty($row['NAMA_TEMPLATE']) ? $row['NAMA_TEMPLATE'] : $row['KETERANGAN'];
			$row['TYPE_LABEL'] = $types[(int) $row['TYPE_TEMPLATE']] ?? '-';
			$row['DOKTER_LABEL'] = $dokters[$row['IDDOKTER']] ?? '';
			$row['KLINIK_LABEL'] = $kliniks[$row['IDKLINIK']] ?? '';
			$row['TINDAKAN_LABEL'] = $tindakans[$row['IDTINDAKAN']] ?? '';

			$details = $this->dbfarmasi->table('f_template_resep_detail d')
				->select('d.*, o.KODE_OBAT, o.BARANG_PROD, o.KOMPOSISI, o.VOLUME, COALESCE(p.NAMA_PRODUSEN, "") AS NAMA_PRODUSEN, COALESCE(o.HARGA_JUAL, 0) AS HARGA_JUAL, COALESCE(o.HARGA_JUAL_BPJS, 0) AS HARGA_JUAL_BPJS, COALESCE(so.SATUAN, "") AS NAMA_SATUAN', false)
				->join('f_obat o', 'o.ID = d.IDOBAT', 'left')
				->join('f_produsen p', 'p.ID = o.IDPROD', 'left')
				->join('f_satuan_obat so', 'so.ID = o.SATUAN', 'left')
				->where('d.IDTEMPLATE', $row['ID'])
				->orderBy('d.URUTAN')
				->get()->getResultArray();

			foreach ($details as &$dt) {
				$dt['STOK'] = (float) ($stokMap[$dt['IDOBAT']] ?? 0);
			}
			$row['details'] = $details;
		}

		$data = [
			'modul' => trim((string) ($this->request->getGet('modul') ?? 'resep')) ?: 'resep',
			'types' => $types,
			'templates' => $rows,
			'depo' => $depo,
			'typeFilter' => $typeFilter,
			'dokterFilter' => $dokterFilter,
			'klinikFilter' => $klinikFilter,
			'tindakanFilter' => $tindakanFilter,
			'dokters' => $dokters,
			'kliniks' => $kliniks,
			'tindakans' => $tindakans,
		];

		return view($this->vfolder . 'transaksi/browse_template_resep_view', $data);
	}


	public function template_resep_getdata()

	{
		if (!$this->hasTemplateResepAccess()) return $this->response->setStatusCode(403)->setJSON(['status' => false, 'message' => 'Akses ditolak.']);
		$references = $this->templateResepLabelReferences();
		$types = $references['types'];
		$typeFilter = (int) ($this->request->getGet('type') ?? 0);
		$dokterFilter = (int) ($this->request->getGet('iddokter') ?? 0);
		$klinikFilter = (int) ($this->request->getGet('idklinik') ?? 0);
		$tindakanFilter = (int) ($this->request->getGet('idtindakan') ?? 0);
		$builder = $this->dbfarmasi->table('f_template_resep tr')
			->select('tr.*, COALESCE(SUM(CASE WHEN d.JENIS_DETAIL = 2 THEN COALESCE(d.JUMLAH_AKTUAL, 0) ELSE COALESCE(d.JUMLAH, 0) END * COALESCE(o.HARGA_JUAL, 0)), 0) AS ESTIMASI_TOTAL_UMUM, COALESCE(SUM(CASE WHEN d.JENIS_DETAIL = 2 THEN COALESCE(d.JUMLAH_AKTUAL, 0) ELSE COALESCE(d.JUMLAH, 0) END * COALESCE(o.HARGA_JUAL_BPJS, 0)), 0) AS ESTIMASI_TOTAL_BPJS', false)
			->join('f_template_resep_detail d', 'd.IDTEMPLATE = tr.ID', 'left')
			->join('f_obat o', 'o.ID = d.IDOBAT', 'left')
			->where('tr.STATUSID', 1);
		if ($typeFilter > 0) $builder->where('tr.TYPE_TEMPLATE', $typeFilter);
		if ($typeFilter === 1 && $dokterFilter > 0) {
			$builder->groupStart()->where('tr.IDDOKTER', $dokterFilter)->orWhere('tr.IDDOKTER', 0)->orWhere('tr.IDDOKTER', null)->groupEnd();
		}
		if ($typeFilter === 1 && $klinikFilter > 0) {
			$builder->groupStart()->where('tr.IDKLINIK', $klinikFilter)->orWhere('tr.IDKLINIK', 0)->orWhere('tr.IDKLINIK', null)->groupEnd();
		}
		if ($typeFilter === 2 && $tindakanFilter > 0) $builder->where('tr.IDTINDAKAN', $tindakanFilter);
		$rows = $builder->groupBy('tr.ID')->orderBy('tr.ID', 'DESC')->get()->getResultArray();
		$dokters = $references['dokters'];
		$kliniks = $references['kliniks'];
		$tindakans = $references['tindakans'];
		foreach ($rows as &$row) {
			$row['NAMA_LABEL'] = !empty($row['NAMA_TEMPLATE']) ? $row['NAMA_TEMPLATE'] : $row['KETERANGAN'];
			$row['TYPE_LABEL'] = $types[(int) $row['TYPE_TEMPLATE']] ?? '-';
			$row['DOKTER_LABEL'] = $dokters[$row['IDDOKTER']] ?? '';
			$row['KLINIK_LABEL'] = $kliniks[$row['IDKLINIK']] ?? '';
			$row['TINDAKAN_LABEL'] = $tindakans[$row['IDTINDAKAN']] ?? '';
			$row['KODE'] = enc_dec(1, $row['ID']);
		}
		return $this->response->setJSON(['data' => $rows]);
	}

	public function template_resep_detail($kode = '')
	{
		if (!$this->hasTemplateResepAccess()) return $this->response->setStatusCode(403)->setJSON(['status' => false, 'message' => 'Akses ditolak.']);
		$id = enc_dec(2, $kode);
		$header = $this->dbfarmasi->table('f_template_resep')->where(['ID' => $id, 'STATUSID' => 1])->get()->getRowArray();
		if (!$header) return $this->response->setStatusCode(404)->setJSON(['status' => false, 'message' => 'Template tidak ditemukan.']);
		$header['NAMA_LABEL'] = !empty($header['NAMA_TEMPLATE']) ? $header['NAMA_TEMPLATE'] : ($header['KETERANGAN'] ?? '');
		$depo = (int) ($this->request->getGet('depo') ?? 0);
		$header['details'] = $this->dbfarmasi->table('f_template_resep_detail d')
			->select('d.*, o.KODE_OBAT, o.BARANG_PROD, o.KOMPOSISI, o.VOLUME, COALESCE(o.HARGA_JUAL, 0) AS HARGA_JUAL, COALESCE(o.HARGA_JUAL_BPJS, 0) AS HARGA_JUAL_BPJS, COALESCE(p.NAMA_PRODUSEN, "") AS NAMA_PRODUSEN, COALESCE(so.SATUAN, "") AS NAMA_SATUAN, (CASE WHEN d.JENIS_DETAIL = 2 THEN COALESCE(d.JUMLAH_AKTUAL, 0) ELSE COALESCE(d.JUMLAH, 0) END * COALESCE(o.HARGA_JUAL, 0)) AS SUBTOTAL_UMUM, (CASE WHEN d.JENIS_DETAIL = 2 THEN COALESCE(d.JUMLAH_AKTUAL, 0) ELSE COALESCE(d.JUMLAH, 0) END * COALESCE(o.HARGA_JUAL_BPJS, 0)) AS SUBTOTAL_BPJS', false)
			->join('f_obat o', 'o.ID = d.IDOBAT', 'left')
			->join('f_produsen p', 'p.ID = o.IDPROD', 'left')
			->join('f_satuan_obat so', 'so.ID = o.SATUAN', 'left')
			->where('d.IDTEMPLATE', $id)->orderBy('d.URUTAN')->get()->getResultArray();
		$stokBuilder = $this->dbfarmasi->table('f_depo_stok')->select('IDOBAT, SUM(STOK) AS STOK', false)->groupBy('IDOBAT');
		if ($depo > 0) $stokBuilder->where('IDDEPO', $depo);
		$stokMap = array_column($stokBuilder->get()->getResultArray(), 'STOK', 'IDOBAT');
		foreach ($header['details'] as &$detail) $detail['STOK'] = (float) ($stokMap[$detail['IDOBAT']] ?? 0);
		$header['KODE'] = $kode;
		return $this->response->setJSON(['status' => true, 'data' => $header]);
	}

	public function template_resep_obat()
	{
		if (!$this->hasTemplateResepAccess()) return $this->response->setStatusCode(403)->setJSON(['status' => false, 'message' => 'Akses ditolak.']);
		$term = trim((string) ($this->request->getGet('term') ?? $this->request->getGet('query')));
		$builder = $this->dbfarmasi->table('f_obat o')
			->select('o.ID, o.KODE_OBAT, o.NAMA_OBAT, o.BARANG_PROD, o.KOMPOSISI, o.VOLUME, COALESCE(o.HARGA_JUAL, 0) AS HARGA_JUAL, COALESCE(o.HARGA_JUAL_BPJS, 0) AS HARGA_JUAL_BPJS, COALESCE(SUM(ds.STOK), 0) AS STOK, so.SATUAN AS NAMA_SATUAN, go.NAMA_GOLONGAN', false)
			->join('f_depo_stok ds', 'ds.IDOBAT = o.ID', 'left')->join('f_satuan_obat so', 'so.ID = o.SATUAN', 'left')->join('f_golongan_obat go', 'go.ID = o.IDGOLONGAN', 'left')
			->where('o.STATUSID', 1)->groupBy('o.ID')->orderBy('o.NAMA_OBAT')->limit(30);
		if ($term !== '') $builder->groupStart()->like('o.BARANG_PROD', $term)->orLike('o.KOMPOSISI', $term)->groupEnd();
		$rows = $builder->get()->getResultArray();
		return $this->response->setJSON(array_map(static fn($row) => [
			'id' => $row['ID'],
			'label' => $row['BARANG_PROD'],
			'value' => $row['ID'],
			'kode' => $row['KODE_OBAT'],
			'obat' => $row['NAMA_OBAT'],
			'stock' => (float) $row['STOK'],
			'harga' => (float) $row['HARGA_JUAL'],
			'harga_umum' => (float) $row['HARGA_JUAL'],
			'harga_bpjs' => (float) $row['HARGA_JUAL_BPJS'],
			'komposisi' => $row['KOMPOSISI'] ?? '',
			'volume' => $row['VOLUME'],
			'satuan' => $row['NAMA_SATUAN'] ?? '',
			'golongan' => $row['NAMA_GOLONGAN'] ?? '',
		], $rows));
	}

	public function template_resep_save()
	{
		if (!$this->hasTemplateResepAccess()) return $this->response->setStatusCode(403)->setJSON(['status' => false, 'message' => 'Akses ditolak.']);
		$type = (int) $this->request->getPost('type_template');
		$types = $this->libf->template_resep_type();
		$details = json_decode((string) $this->request->getPost('details'), true);
		if (!isset($types[$type])) return $this->response->setStatusCode(422)->setJSON(['status' => false, 'message' => 'Tipe template tidak valid.']);

		$namaTemplate = trim((string) $this->request->getPost('nama_template'));
		$keterangan = trim((string) $this->request->getPost('keterangan'));
		if ($namaTemplate === '' && $keterangan !== '') {
			$namaTemplate = $keterangan;
		}
		if ($namaTemplate === '') return $this->response->setStatusCode(422)->setJSON(['status' => false, 'message' => 'Nama template wajib diisi.']);
		if (!is_array($details) || !$details) return $this->response->setStatusCode(422)->setJSON(['status' => false, 'message' => 'Minimal satu detail obat wajib diisi.']);

		$kode = trim((string) $this->request->getPost('kode'));
		$id = $kode !== '' ? (int) enc_dec(2, $kode) : 0;
		$now = date('Y-m-d H:i:s');
		$user = (int) (session()->get('id') ?: session()->get('userid'));
		$this->dbfarmasi->transBegin();
		try {
			$header = [
				'TYPE_TEMPLATE' => $type,
				'IDDOKTER' => $type === 1 ? ((int) $this->request->getPost('iddokter') ?: null) : null,
				'IDKLINIK' => $type === 1 ? ((int) $this->request->getPost('idklinik') ?: null) : null,
				'IDTINDAKAN' => $type === 2 ? ((int) $this->request->getPost('idtindakan') ?: null) : null,
				'NAMA_TEMPLATE' => $namaTemplate,
				'KETERANGAN' => $keterangan,
			];

			if ($id) {
				$header += ['MOD_DATE' => $now, 'MOD_BY' => $user];
				if (!$this->dbfarmasi->table('f_template_resep')->where(['ID' => $id, 'STATUSID' => 1])->update($header)) throw new \RuntimeException('Gagal memperbarui template.');
				$this->dbfarmasi->table('f_template_resep_detail')->where('IDTEMPLATE', $id)->delete();
			} else {
				$header += ['STATUSID' => 1, 'CREATED_DATE' => $now, 'CREATED_BY' => $user];
				if (!$this->dbfarmasi->table('f_template_resep')->insert($header)) throw new \RuntimeException('Gagal menyimpan template.');
				$id = (int) $this->dbfarmasi->insertID();
			}
			foreach (array_values($details) as $urut => $item) {
				$jenis = (int) ($item['jenis_detail'] ?? 0);
				$idobat = (int) ($item['idobat'] ?? 0);
				if (!in_array($jenis, [1, 2], true) || !$idobat || trim((string) ($item['nama_obat'] ?? '')) === '') throw new \InvalidArgumentException('Detail obat ke-' . ($urut + 1) . ' tidak lengkap.');
				if ((float) ($item['jumlah'] ?? 0) <= 0) throw new \InvalidArgumentException('Jumlah detail obat ke-' . ($urut + 1) . ' harus lebih dari nol.');
				if ($jenis === 2 && ((trim((string) ($item['bagian_racik'] ?? '')) === '' && trim((string) ($item['volume_racik'] ?? '')) === '') || trim((string) ($item['bentuk_racikan'] ?? '')) === '')) throw new \InvalidArgumentException('Bagian/volume dan bentuk racikan ke-' . ($urut + 1) . ' wajib diisi.');
				$bagianRacik = $jenis === 2 ? trim((string) ($item['bagian_racik'] ?? '')) : '';
				$volumeRacik = $jenis === 2 && $bagianRacik === '' && ($item['volume_racik'] ?? '') !== '' ? (float) $item['volume_racik'] : null;
				$detail = [
					'IDTEMPLATE' => $id,
					'JENIS_DETAIL' => $jenis,
					'NO_RACIKAN' => $jenis === 2 ? (int) ($item['no_racikan'] ?? 1) : null,
					'IDOBAT' => $idobat,
					'NAMA_OBAT' => trim((string) $item['nama_obat']),
					'JUMLAH' => ($item['jumlah'] ?? '') !== '' ? (float) $item['jumlah'] : null,
					'BAGIAN_RACIK' => $jenis === 2 ? $bagianRacik : null,
					'VOLUME_RACIK' => $volumeRacik,
					'JUMLAH_AKTUAL' => $jenis === 2 && ($item['jumlah_aktual'] ?? '') !== '' ? (float) $item['jumlah_aktual'] : null,
					'BENTUK_RACIKAN' => $jenis === 2 ? trim((string) ($item['bentuk_racikan'] ?? '')) : null,
					'SIGNA1' => trim((string) ($item['signa1'] ?? '')),
					'SIGNA2' => trim((string) ($item['signa2'] ?? '')),
					'RUTE' => $jenis === 1 ? trim((string) ($item['rute'] ?? '')) : null,
					'ETIKET' => trim((string) ($item['etiket'] ?? '')),
					'URUTAN' => $urut + 1,
				];
				if (!$this->dbfarmasi->table('f_template_resep_detail')->insert($detail)) throw new \RuntimeException('Gagal menyimpan detail obat.');
			}
			if ($this->dbfarmasi->transStatus() === false) throw new \RuntimeException('Transaksi database gagal.');
			$this->dbfarmasi->transCommit();
			return $this->response->setJSON(['status' => true, 'message' => 'Template resep berhasil disimpan.']);
		} catch (\Throwable $e) {
			$this->dbfarmasi->transRollback();
			return $this->response->setStatusCode(422)->setJSON(['status' => false, 'message' => $e->getMessage()]);
		}
	}

	public function template_resep_del()
	{
		if (!$this->hasTemplateResepAccess()) return $this->response->setStatusCode(403)->setJSON(['status' => false, 'message' => 'Akses ditolak.']);
		$id = (int) enc_dec(2, (string) $this->request->getPost('kode'));
		if (!$id || !$this->dbfarmasi->table('f_template_resep')->where('ID', $id)->update(['STATUSID' => 0, 'MOD_DATE' => date('Y-m-d H:i:s')])) {
			return $this->response->setStatusCode(422)->setJSON(['status' => false, 'message' => 'Template gagal dinonaktifkan.']);
		}
		return $this->response->setJSON(['status' => true, 'message' => 'Template berhasil dinonaktifkan.']);
	}

	private function isLoggedIn(): bool
	{
		return session()->get('logged_in') != false || (bool) session()->get('idp');
	}

	private function hasMenuAccess(int $menuid): bool
	{
		return $this->isLoggedIn()
			&& $this->mapp->have_menu_access(session()->get('levelid'), $menuid);
	}

	private function hasTemplateResepAccess(): bool
	{
		$modul = trim((string) ($this->request->getGet('modul') ?? $this->request->getPost('modul')));
		return $this->hasMenuAccess(656) || ($this->isLoggedIn() && $modul === 'resep');
	}

	private function templateResepFormReferences(): array
	{
		return [
			'types' => $this->libf->template_resep_type(),
			'dokters' => $this->db->table('v_alldokter')
				->select('ID, fullname')
				->where('STATUSID', 1)
				->orderBy('fullname')
				->get()->getResultArray(),
			'kliniks' => $this->mapp->qpoly(0)->getResultArray(),
			'tindakans' => $this->db->table('m_tarif')
				->select('ID, NAMA_TARIF')
				->where('STATUSID', 1)
				->orderBy('NAMA_TARIF')
				->get()->getResultArray(),
			'signas' => $this->dbfarmasi->table('f_signa')
				->select('ID, NAMA, JUMLAH, KETERANGAN, STATUSID')
				->where('STATUSID', 1)
				->orderBy('ID')
				->get()->getResultArray(),
			'rutes' => function_exists('rute_obat') ? rute_obat() : [],
		];
	}

	private function templateResepLabelReferences(): array
	{
		return [
			'types' => $this->libf->template_resep_type(),
			'dokters' => array_column(
				$this->db->table('v_alldokter')->select('ID, fullname')->get()->getResultArray(),
				'fullname',
				'ID'
			),
			'kliniks' => array_column($this->mapp->qpoly(0)->getResultArray(), 'NAMA', 'ID'),
			'tindakans' => array_column(
				$this->db->table('m_tarif')->select('ID, NAMA_TARIF')->get()->getResultArray(),
				'NAMA_TARIF',
				'ID'
			),
		];
	}
	//e: Autocomplete
}
