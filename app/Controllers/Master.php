<?php
/* controller for Master by irfani@gmail.com on 1 April 2023*/

namespace App\Controllers;

use App\Models\Mdt;
use App\Libraries\Tree;

class Master extends SimrsController
{

	protected $db;
	public function __construct()
	{
		$this->db = db_connect();
	}

	public function index()
	{
		return redirect()->to('/master/profesi');
	}

	

	//s: profesi
	public function profesi()
	{
		$menuid = 347;
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		if (!$this->mapp->have_menu_access(session()->get('levelid'), $menuid)) {
			return redirect()->to(base_url('warning/alert/2'));
		}

		$data['content_title'] = 'Profesi';
		$data['menunav'] =  $this->lapp->menu_navigation(2);
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['add_js'] = '';
		$data['add_js'] .= $this->lapp->js_dt_set('master/profesi_getdata', 1);
		$data['add_js'] .= $this->lapp->js_dt_del(base_url('master/profesi_del'));
		$data['add_js'] .= $this->lapp->js_post_validasi(base_url('master/profesi_save'));
		return view('master/profesi_view', $data);
	}

	
	public function profesi_getdata()
	{
		$this->mdt = new Mdt();
		$tbl = "profesi";
		$column_order = ['ID', 'CODE', 'NAME'];
		$column_search = ['CODE', 'NAME'];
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

	public function profesi_save()
	{
		if ($this->request->getPost('save')) {
			$id = trim($this->request->getPost('txtID'));
			if ($id != '') {
				$this->mapp->profesi_upd($id);
			} else {
				$this->mapp->profesi_insert();
			}
		}
	}

	public function profesi_del()
	{
		$id = enc_dec(2, $this->request->getPost('kode'));
		$this->mapp->profesi_del($id);
	}
	//e: profesi

	//s: data dokter
	public function datadokter()
	{
		$menuid = 167;
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		if (!$this->mapp->have_menu_access(session()->get('levelid'), $menuid)) {
			return redirect()->to(base_url('warning/alert/2'));
		}

		$data['content_title'] = 'Data Dokter';
		$data['menunav'] =  $this->lapp->menu_navigation(2);
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['add_js'] = '';
		/*$data['add_js'] .= $this->lapp->js_dt_set('master/datadokter_getdata', 4);
		/*$$data['add_js'] .= $this->lapp->js_dt_del(base_url('master/datadokter_del'));
		$data['add_js'] .= ''; this->lapp->js_post_validasi(base_url('master/datadokter_save'));*/
		return view('master/dokter_view', $data);
	}

	public function datadokter_getdata()
	{
		$this->mdt = new Mdt();
		$tbl = "v_alldokter a";
		$column_order = ['a.ID', 'a.fullname', 'b.PENDIDIKAN','c.NAME'];
		$column_search = ['a.fullname', 'b.PENDIDIKAN','c.NAME'];
		$order = ['a.fullname' => 'asc'];
	
		if ($this->request->getPost()) {
			$lists = $this->mdt->get_dt_dokter($tbl, $column_search, $column_order, $order);
			$data = [];
			$no = $this->request->getPost("start");
			
			$izin_profesi= '';
			foreach ($lists as $arow) {
				$no++;
				$row = [];
				$photo_profile = ($arow->PHOTO!='')?'<img src="'.UPLOAD_URL.'images/photo_profile/'.$arow->PHOTO.'" width="80">':'';
				$qp = $this->mapp->qizinprofesi_pegawai($arow->ID,0);
				if ($qp->getNumRows() > 0) {
					foreach ($qp->getResultArray() as $rp) {
						$array_item = jenis_izin_profesi();
						$jenis = extract_radio_single_1($rp['JENIS'], $array_item);
						$izin_profesi.='<strong>'.$jenis.'</strong> : '.$rp['NOMOR'].' ( tgl berlaku : '.dateformatindo($rp['TGL_BERLAKU_AWAL'],71).' s/d '.dateformatindo($rp['TGL_BERLAKU_AKHIR'],71).')<br>';	
					}
				} else {
					$izin_profesi='';
				}

				if (trim($arow->KDPOLY)!='') {
					$qklinik = $this->mapp->qpoly(trim($arow->KDPOLY));
					$klinik = ($qklinik->getNumRows() > 0) ? '<br><span class="badge badge-success badge-pill">'.$qklinik->getRow()->NAMA.'</span>' : '';
				
				} else {
					$klinik = '';
				}
				
				$row[0] = $no;
				$row[1] = $photo_profile;
				$row[2] = $arow->fullname.$klinik.'<br><button type="button" name="btnsetklinik" id="btnsetklinik" class="btn btn-xs btn-info" data-idemp="'.$arow->ID.'"> <i class="fas fa-check"></i> Set Klinik </button> &nbsp;';
				$row[3] = $arow->pendidikan;
				$row[4] = $arow->kualifikasi;
				$row[5] = $izin_profesi;
			
				$data[] = $row;
			}
			$output = [
				"draw" => $this->request->getPost('draw'),
				"recordsTotal" => $this->mdt->count_all_dokter($tbl),
				"recordsFiltered" => $this->mdt->count_filtered_dokter($tbl, $column_search, $column_order, $order),
				"data" => $data
			];
			echo json_encode($output);
		}
	}

	public function dokter_setklinik($idemp) {
		$data['idemp'] = $idemp;
		return view('master/dokter_setklinik_view', $data);
	}

	public function dokter_setklinik_save() {
		$idemp = $this->request->getPost('txtID');
		$kdpoly = $this->request->getPost('selklinik');
		$this->mapp->dokter_setklinik($idemp, $kdpoly);
		echo json_encode(['status'=>'success', 'message'=>'Klinik berhasil diset']);
	}

	public function datadokter_save()
	{
		if ($this->request->getPost('save')) {
			$id = trim($this->request->getPost('txtID'));
			if ($id != '') {
				$this->mapp->dokter_upd($id);
			} else {
				$this->mapp->dokter_insert();
			}
			
		}
	}

	public function datadokter_del()
	{
		$id = enc_dec(2, $this->request->getPost('kode'));
		$this->mapp->dokter_del($id);
	}

	//e : data dokter

	//s: jadwal dokter
	public function jadwaldokter()
	{
		$menuid = 488;
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		if (!$this->mapp->have_menu_access(session()->get('levelid'), $menuid)) {
			return redirect()->to(base_url('warning/alert/2'));
		}

		$data['content_title'] = 'Jadwal Dokter';
		$data['menunav'] =  $this->lapp->menu_navigation(2);
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['add_js'] = '';
		// $data['add_js'] .= $this->lapp->js_dt_set('master/jadwaldokter_getdata', 1);
		$data['add_js'] .= $this->lapp->js_dt_del(base_url('master/jadwaldokter_del'));
		$data['add_js'] .= $this->lapp->js_post_validasi(base_url('master/jadwaldokter_save'));
		return view('master/jadwal_dokter_view', $data);
	}

	public function jadwaldokter_getdata()
	{
		
		$this->mdt = new Mdt();
		$tbl = "m_jadwal_dokter a";
		$column_order = ['b.fullname', 'c.NAMA','a.HARI','a.JAM_MULAI','a.JAM_SELESAI','a.KUOTA_PENGUNJUNG','a.KUOTA_JKN','a.KUOTA_NONJKN'];
		$column_search = ['b.fullname', 'c.NAMA','a.HARI','a.JAM_MULAI','a.JAM_SELESAI','a.KUOTA_PENGUNJUNG','a.KUOTA_JKN','a.KUOTA_NONJKN'];
		$order = ['b.fullname' => 'asc'];
		$addwhere = ['a.STATUSID' => '1'];
		
		if ($this->request->getMethod(true) == 'POST') {
			$lists = $this->mdt->get_dt_jadwaldokter($tbl,$column_search,$column_order,$order,$addwhere);
			$data = [];
			$no = $this->request->getPost("start");
			foreach ($lists as $arow) {
				$no++;
				$row = [];
				$status_praktik = ($arow->STATUS_PRAKTIK==1)?'<span class="badge badge-info">Ada</span>':'<span class="badge badge-danger">Tidak Praktik</span>';
				$row[0] = $no;
				$row[1] = $arow->fullname;
				$row[2] = $arow->NAMA;
				$row[3] = $arow->HARI;
				$row[4] = $arow->JAM_MULAI. ' s/d '. $arow->JAM_SELESAI;
				$row[5] = $arow->KUOTA_PENGUNJUNG;
				$row[6] = $arow->KUOTA_JKN;
				$row[7] = $arow->KUOTA_NONJKN;
				$row[8] = $status_praktik;
				$row[9] = $arow->CATATAN;
				$btn_act = '<a href="?mod=edit&id=' . enc_dec(1,$arow->ID) . '" id="btnedit" class="btn btn-success btn-xs"><i class="fa fa-edit"></i></a> 
				  <a href="#" id="btndel" kode="' . enc_dec(1,$arow->ID). '" class="btn btn-danger btn-xs"><i class="fa fa-times"></i></a> ';
				$row[10] = $btn_act;
				$data[] = $row;
			}
			$output = [
				"draw" => $this->request->getPost('draw'),
				"recordsTotal" => $this->mdt->count_all_jadwaldokter($tbl,$addwhere),
				"recordsFiltered" => $this->mdt->count_filtered_jadwaldokter($tbl,$column_search,$column_order,$order,$addwhere),
				"data" => $data
			];
			echo json_encode($output);
		}
	

	}

	public function jadwaldokter_save()
	{
		if ($this->request->getPost('save')) {
			$id = trim($this->request->getPost('txtID'));
			if ($id != '') {
				$this->mapp->jadwaldokter_upd($id);
			} else {
				$this->mapp->jadwaldokter_insert();
			}
			echo pesan_sukses();
		}
	}

	public function jadwaldokter_del()
	{
		$id = enc_dec(2, $this->request->getPost('kode'));
		$this->mapp->jadwaldokter_del($id);
	}

	//e: jadwal dokter

	//s: data perawat
	public function dataperawat()
	{
		$menuid = 168;
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		if (!$this->mapp->have_menu_access(session()->get('levelid'), $menuid)) {
			return redirect()->to(base_url('warning/alert/2'));
		}

		$data['content_title'] = 'Data Perawat / Bidan';
		$data['menunav'] =  $this->lapp->menu_navigation(2);
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['add_js'] = '';
		// $data['add_js'] .= $this->lapp->js_dt_set('master/dataperawat_getdata', 3);
		// $data['add_js'] .= $this->lapp->js_dt_del(base_url('master/dataperawat_del'));
		// $data['add_js'] .= $this->lapp->js_post_validasi(base_url('master/dataperawat_save'));
		return view('master/perawat_view', $data);
	}

	
	public function dataperawat_getdata()
	{
		$this->mdt = new Mdt();
		$tbl = "v_allperawat a";
		$column_order = ['a.ID', 'a.fullname', 'b.PENDIDIKAN','c.NAME'];
		$column_search = ['a.fullname', 'b.PENDIDIKAN','c.NAME'];
		$order = ['a.fullname' => 'asc'];
	
		if ($this->request->getPost()) {
			$lists = $this->mdt->get_dt_perawat($tbl, $column_search, $column_order, $order);
			$data = [];
			$no = $this->request->getPost("start");
			
			$izin_profesi= '';
			foreach ($lists as $arow) {
				$no++;
				$row = [];
				$photo_profile = ($arow->PHOTO!='')?'<img src="'.UPLOAD_URL.'images/photo_profile/'.$arow->PHOTO.'" width="80">':'';
				$qp = $this->mapp->qizinprofesi_pegawai($arow->ID,0);
				if ($qp->getNumRows() > 0) {
					foreach ($qp->getResultArray() as $rp) {
						$array_item = jenis_izin_profesi();
						$jenis = extract_radio_single_1($rp['JENIS'], $array_item);
						$izin_profesi.='<strong>'.$jenis.'</strong> : '.$rp['NOMOR'].' ( tgl berlaku : '.dateformatindo($rp['TGL_BERLAKU_AWAL'],71).' s/d '.dateformatindo($rp['TGL_BERLAKU_AKHIR'],71).')<br>';	
					}	
				} else {
					$izin_profesi='';
				}
				$row[0] = $no;
				$row[1] = $photo_profile;
				$row[2] = $arow->fullname;
				$row[3] = $arow->pendidikan;
				$row[4] = $arow->kualifikasi;
				$row[5] = $izin_profesi;
			
				$data[] = $row;
			}
			$output = [
				"draw" => $this->request->getPost('draw'),
				"recordsTotal" => $this->mdt->count_all_perawat($tbl),
				"recordsFiltered" => $this->mdt->count_filtered_perawat($tbl, $column_search, $column_order, $order),
				"data" => $data
			];
			echo json_encode($output);
		}
	}

	public function dataperawat_save()
	{
		if ($this->request->getPost('save')) {
			$id = trim($this->request->getPost('txtID'));
			if ($id != '') {
				$this->mapp->perawat_upd($id);
			} else {
				$this->mapp->perawat_insert();
			}
			echo pesan_sukses();
		}
	}

	public function dataperawat_del()
	{
		$id = enc_dec(2, $this->request->getPost('kode'));
		$this->mapp->perawat_del($id);
	}
	//e : data perawat

	//s: poliklinik
	public function poliklinik()
	{
		$menuid = 190;
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		if (!$this->mapp->have_menu_access(session()->get('levelid'), $menuid)) {
			return redirect()->to(base_url('warning/alert/2'));
		}

		$data['content_title'] = 'Poliklinik & Layanan';
		$data['menunav'] =  $this->lapp->menu_navigation(2);
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['add_js'] = '';
		$data['add_js'] .= $this->lapp->js_dt_set('master/poliklinik_getdata', 5);
		$data['add_js'] .= $this->lapp->js_dt_del(base_url('master/poliklinik_del'));
		$data['add_js'] .= $this->lapp->js_post_validasi(base_url('master/poliklinik_save'));
		return view('master/klinik_view', $data);
	}

	public function poliklinik_getdata()
	{
		$this->mdt = new Mdt();
		$tbl = "m_poly a";
		$select_field = 'a.*,b.NAME';
		$tbl_join = 'departments b';
		$join_on = 'b.ID = a.DEPTID';
		$column_order = ['a.ID', 'a.NAMA', 'b.NAME'];
		$column_search = ['a.NAMA', 'b.NAME'];
		$order = ['a.NAMA' => 'asc'];
		$addwhere = ['a.STATUSID' => '1'];
		//if($this->request->getMethod(true)=='POST'){
		$lists = $this->mdt->get_dt_join2($tbl, $select_field, $tbl_join, $join_on, $column_search, $column_order, $order, $addwhere);
		$data = [];
		$no = $this->request->getPost("start");
		foreach ($lists as $arow) {
			$fingerprint = ($arow->FINGERPRINT == 1) ? 'Ada' : 'Tidak Ada';
			$eksekutif = ($arow->EKSEKUTIF == 1) ? 'Ya' : 'Tidak';
			$no++;
			$row = [];
			$row[0] = $no;
			$row[1] = $arow->NAMA;
			$row[2] = $arow->NAME;
			$_arr = jenis_klinik();
			$jenis_klinik = array_keys($_arr,$arow->JENISPOLY);
			$row[3] = $jenis_klinik;
			$row[4] = $arow->KODE_BPJS;
			$row[5] =  $arow->WAKTU_LAYANAN;
			$row[6] =  $arow->PROPORSI_JKN;
			$row[7] = $eksekutif;
			$row[8] = $fingerprint;
			$btn_act = '<a href="?mod=edit&id=' . enc_dec(1, $arow->ID) . '" id="btnedit" class="btn btn-info btn-xs tooltip-bg-black" data-toggle="tooltip" title="Edit"><i class="fa fa-edit"></i></a> 
				  	<a href="#" id="btndel" kode="' . enc_dec(1, $arow->ID) . '" class="btn btn-danger btn-xs tooltip-bg-black"  data-toggle="tooltip" title="Delete"><i class="fa fa-times"></i></a> 
				    <a href="#" id="btnkapasitas" kode="' . enc_dec(1, $arow->ID) . '" class="btn btn-info btn-xs tooltip-bg-black"  data-toggle="tooltip" title="Kapasitas"><i class="fa fa-circle"></i></a>';
			$row[9] = $btn_act;
			$data[] = $row;
		}
		$output = [
			"draw" => $this->request->getPost('draw'),
			"recordsTotal" => $this->mdt->count_all_join2($tbl, $select_field, $tbl_join, $join_on, $addwhere),
			"recordsFiltered" => $this->mdt->count_filtered_join2($tbl, $select_field, $tbl_join, $join_on, $column_search, $column_order, $order, $addwhere),
			"data" => $data
		];
		echo json_encode($output);
		//}
	}

	public function poliklinik_save()
	{
		if ($this->request->getPost('save')) {
			$id = trim($this->request->getPost('txtID'));
			if ($id != '') {
				$this->mapp->poly_upd($id);
			} else {
				$this->mapp->poly_insert();
			}
			
		}
	}

	public function poliklinik_del()
	{
		$id = enc_dec(2, $this->request->getPost('kode'));
		$this->mapp->poly_del($id);
	}
	//e : poliklinik

	//s: unit
	public function unit()
	{
		$menuid = 350;
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		if (!$this->mapp->have_menu_access(session()->get('levelid'), $menuid)) {
			return redirect()->to(base_url('warning/alert/2'));
		}

		$data['content_title'] = 'Unit';
		$data['menunav'] =  $this->lapp->menu_navigation(2);
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['main_content'] = $this->unit_content();
		$data['add_js'] = '';
		$data['add_js'] .= $this->lapp->js_dt_set('master/unit_getdata', 2);
		$data['add_js'] .= $this->lapp->js_dt_del(base_url('master/unit_del'));
		$data['add_js'] .= $this->lapp->js_post_validasi(base_url('master/unit_save'));
		return view('master/unit_view', $data);
	}

	public function unit_content()
	{
		$output = '';
		$output .= '<section id ="adddata" class="card border-top-primary">
		<div class="card-header">';
		if ($this->request->getGet('mod') == 'edit' && $this->request->getGet('id')) {
			$judul = '<i class="fa  fa-pencil"></i> Edit';
			$collapse = 'show';
			$id = enc_dec(2, $this->request->getGet('id'));
			$q = $this->mapp->qunit($id);
			//echo count($q->getResult());
			if (count($q->getResult()) > 0) {
				$row = $q->getResult('array');
				$id = $row[0]['ID'];
				$code = $row[0]['CODE'];
				$name = $row[0]['NAME'];
				
			}
		} else {
			$judul = '<i class="ft-plus"></i> Add';
			$id = $name = $code = '';
			$collapse = '';
		}

		$output .= '<a data-action="collapse"><h4 class="card-title">' . $judul . '</h4></a>
					<a class="heading-elements-toggle"><i class="fa fa-ellipsis-v font-medium-3"></i></a>
					<div class="heading-elements">' . card_element() . ' 
					</div>
					</div>
					<!-- form start -->
					<div class="card-content collapse ' . $collapse . '">
		 				<div class="card-body">
							<form role="form" name="myform1" id="myform1" method="post">
								<div class="row match-height">
									<div class="col-lg-4 col-md-4">
									' . text_('txtkode', $code, '20', 'required','[Kode]') . '	
									' . hidden_('txtID', $id) . '
                        	 	 	</div>
								  	<div class="col-lg-4 col-md-4">
									' . text_('txtname', $name, '100', 'required','[Nama Unit]') . '	
                          		 	</div>
								  <div class="col-lg-4 col-md-4">
								  ' . btn_submit_small() . '
							 	 </div>
								</div>
									
							</form>
							<div id="hasilsimpan" class="mt-1"></div> 
						</div>
					</div>
					</section>';

		return $output;
	}

	public function unit_getdata()
	{
		$this->mdt = new Mdt();
		$tbl = "unit";
		$column_order = ['ID', 'CODE', 'NAME'];
		$column_search = ['CODE', 'NAME'];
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
				$row[1] = $arow->CODE;
				$row[2] = $arow->NAME;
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

	public function unit_save()
	{
		if ($this->request->getPost('save')) {
			$id = trim($this->request->getPost('txtID'));
			if ($id != '') {
				$this->mapp->unit_upd($id);
			} else {
				$this->mapp->unit_insert();
			}
			echo pesan_sukses();
		}
	}

	public function unit_del()
	{
		$id = enc_dec(2, $this->request->getPost('kode'));
		$this->mapp->unit_del($id);
	}
	//e : unit

	//s : Kamar kelas
	public function kamarkelas() {
		$menuid = 191;
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		if (!$this->mapp->have_menu_access(session()->get('levelid'), $menuid)) {
			return redirect()->to(base_url('warning/alert/2'));
		}

		$data['content_title'] = 'Kamar Rawat Inap';
		$data['menunav'] =  $this->lapp->menu_navigation(2);
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['add_js'] = '';
		$data['add_js'] .= $this->lapp->js_dt_set('master/kamarkelas_getdata', 8);
		$data['add_js'] .= $this->lapp->js_dt_del(base_url('master/kamarkelas_del'));
		$data['add_js'] .= $this->lapp->js_post_validasi(base_url('master/kamarkelas_save'));
		
		return view('master/kamar_view', $data);
	}	

	public function kamarkelas_content()
	{
		$output = '';
		$output .= '<section id ="adddata" class="card border-top-primary">
		<div class="card-header">';
		if ($this->request->getGet('mod') == 'edit' && $this->request->getGet('id')) {
			$judul = '<i class="fa  fa-pencil"></i> Edit';
			$collapse = 'show';
			$id = enc_dec(2, $this->request->getGet('id'));
			$q = $this->mapp->qkamarkelas($id);
			//echo count($q->getResult());
			if (count($q->getResult()) > 0) {
				$row = $q->getResult('array');
				$id = $row[0]['ID'];
				$name = $row[0]['NAMA'];
				$kelas = $row[0]['KELAS'];
				$deptid = $row[0]['DEPTID'];
				$jumlah_tt = $row[0]['JUMLAH_TT'];
				$extra_bed = $row[0]['EXTRA_BED'];
				$fasilitas = $row[0]['FASILITAS'];
				$keterangan = $row[0]['KETERANGAN'];
				$no_ruang = $row[0]['NO_RUANG'];
				$kelompoktarif = $row[0]['KELOMPOKTARIF'];
				$kodetarif = $row[0]['KODETARIF'];
			}
		} else {
			$judul = '<i class="ft-plus"></i> Add';
			$id = $name = $kelas = $deptid = $jumlah_tt = $extra_bed = $fasilitas = $keterangan ='';
			$no_ruang = $kodetarif = $kelompoktarif = '';
			$collapse = '';
		}

		$output .= '<a data-action="collapse"><h4 class="card-title">' . $judul . '</h4></a>
					<a class="heading-elements-toggle"><i class="fa fa-ellipsis-v font-medium-3"></i></a>
					<div class="heading-elements">' . card_element() . ' 
					</div>
					</div>
					<!-- form start -->
					<div class="card-content collapse ' . $collapse . '">
		 				<div class="card-body">
							<form role="form" name="myform1" id="myform1" method="post">
								<div class="row match-height">
								<div class="col-lg-5 col-md-5">
									' . text_('txtname', $name, '100', 'required','[Nama Kamar]') . '	
									' . hidden_('txtID', $id) . '
                        		</div>
								<div class="col-lg-3 col-md-3">
								<select name="selkelas" id="selkelas" class="form-control-sm form-control required" data-toggle="tooltip"
								data-placement="top" title="[Pilih Kelas]">
													   <option value="">[Pilih Kelas]</option>';
													  
								   $qkelas = $this->mapp->qkelas($id = 0);
								   foreach ($qkelas->getResult('array') as $rkelas ):
								   $sel = ($kelas==$rkelas['ID'])?' selected':'';
								   $output.= '<option value="'.$rkelas['ID'].'"'.$sel.'>'.$rkelas['KELAS'].'</option>';
								   endforeach;
								 $output.='</select>
								 </div>
								 <div class="col-lg-4 col-md-4">
									' . $this->dep_treeview($addwhere = '', $deptid) . '	
							 		 </div>
								 </div>  
								  <div class="row match-height mt-1">
									
								
								 	 <div class="col-lg-4 col-md-4">
									  ' . text_('txtfasilitas', $fasilitas, '100', '','[Fasilitas]') . '
							 		 </div>
									  <div class="col-lg-4 col-md-4">
									  ' . text_('txtketerangan', $keterangan, '100', '','[Keterangan]') . '
							 		 </div>
									  <div class="col-lg-2 col-md-2">
								' . text_('txtno_ruang', $no_ruang, '10', '','[No Ruang]') . '
								  </div>
								</div>
								<div class="row match-height mt-1">
								
								  <div class="col-lg-3 col-md-3">';
								  $qkel = $this->mapp->qkelompoktarif(0);
											$output.= '<select name="selkelompok_tarif" id="selkelompok_tarif" class="select2-size-sm form-control form-control-sm required" data-toggle="tooltip"
											 data-placement="top" title="[Pilih Kelompok Tarif]" style="width:100%;">';
											 $output.= '<option value="">[Pilih Kelompok Tarif]</option>';
											 foreach ( $qkel->getResult('array') as $rkel) {
												 $sel = ($rkel['ID'] == $kelompoktarif)?' selected':'';
												 $output.= '<option value="'.$rkel['ID'].'"'.$sel.'>'.$rkel['KODE'].'. '.$rkel['NAMA'].'</option>';

											 }
											 $output.= '</select>';
								  $output.='</div>
								  <div class="col-lg-4 col-md-4">
								 <div id="tarifpilih">
								  <select name="seltarif" id="seltarif" class="select2-size-sm form-control form-control-sm" 
								  title="[Pilih Tarif & Tindakan]" style="width:100%;">
									  <option value="0">[Pilih Tarif & Tindakan]</option>';
									  if ($this->request->getGet('mod') == 'edit' && $this->request->getGet('id')) :
										$addwhere=" AND KODE_KELOMPOK='17'";
										$sql = $this->mapp->qtarif_1($addwhere);
										foreach ($sql->getResult('array') as $row) {
											  $sel = ($kodetarif==$row['KODE_TARIF'])?' selected':'';
											  $output.='<option value="'.$row['KODE_TARIF'].'"'.$sel.'>'.$row['NAMA_TARIF'].'</option>';
									    }
									   endif;
									$output.='</select>
									</div>
								  </div>
								  <div class="col-lg-3 col-md-3">
								  ' . btn_submit_small() . '
								  </div>
							</div>
									
							</form>
							<div id="hasilsimpan" class="mt-1"></div> 
						</div>
					</div>
					</section>';

		return $output;
	}

	public function kamarkelas_getdata()
	{
		$this->mdt = new Mdt();
		$tbl = "m_ruang a";
		$column_order = ['a.ID', 'a.NAMA', 'b.KELAS','c.NAME','a.JUMLAH_TT','a.EXTRA_BED','a.FASILITAS','a.KETERANGAN','a.NO_RUANG'];
		$column_search = ['a.NAMA', 'b.KELAS','c.NAME','a.JUMLAH_TT','a.EXTRA_BED','a.FASILITAS','a.KETERANGAN','a.NO_RUANG'];
		$order = ['a.NAMA' => 'asc'];
		$addwhere = ['a.STATUSID' => '1'];
		if ($this->request->getPost()) {
			$lists = $this->mdt->get_dt_kamar($tbl,$column_search,$column_order,$order,$addwhere);
			$data = [];
			$no = $this->request->getPost("start");
			foreach ($lists as $arow) {
				$no++;
				$row = [];
				$row[0] = $no;
				$row[1] = $arow->NAMA;
				$row[2] = $arow->namakelas;
				$row[3] = $arow->namadep;
				$row[4] = '<span class="text-right">'.$arow->JUMLAH_TT.'</span>';
				$row[5] = $arow->FASILITAS;
				$row[6] = $arow->KETERANGAN;
				$row[7] = $arow->NO_RUANG;
				$harga = $this->simrs->get_tarif_nominal($arow->KODETARIF,'');
				$row[8] = numformat($harga,0,'');
				$btn_act = '<button type="button" kode="'.$arow->ID.'" id="btnadd" class="btn btn-success btn-sm"><i class="fa fa-bed"></i></button> <a href="?mod=edit&id=' . enc_dec(1, $arow->ID) . '" id="btnedit" class="btn btn-info btn-xs"><i class="fa fa-edit"></i></a> 
				  <a href="#" id="btndel" kode="' . enc_dec(1, $arow->ID) . '" class="btn btn-danger btn-xs"><i class="fa fa-times"></i></a> ';
				if (session()->get('levelid')==1) {
					$row[9] = $btn_act;
				} else {
					$row[9] = '';
				}
				$data[] = $row;
			}
			$output = [
				"draw" => $this->request->getPost('draw'),
				"recordsTotal" => $this->mdt->count_all_kamar($tbl,$addwhere),
				"recordsFiltered" => $this->mdt->count_filtered_kamar($tbl,$column_search,$column_order,$order,$addwhere),
				"data" => $data
			];
			echo json_encode($output);
		}
	}

	public function kamarkelas_save()
	{
		if ($this->request->getPost('save')) {
			$id = trim($this->request->getPost('txtID'));
			if ($id != '') {
				$this->mapp->kamarkelas_upd($id);
			} else {
				$this->mapp->kamarkelas_insert();
			}
			echo pesan_sukses();
		}
	}

	public function kamarkelas_del()
	{
		$id = enc_dec(2, $this->request->getPost('kode'));
		$this->mapp->kamarkelas_del($id);
	}

	public function kamarkelas_check() {
		
		$kode = trim($this->request->getGet('txtname'));
		$q = $this->db->query("select NAMA from m_ruang where NAMA='".$kode."' limit 1");
		if (count($q->getResult()) > 0 ) {
		$r = $q->getResult('array');
		$nik = $r[0]['NAMA'];
		$valid = 'false';
		}
		 else { $valid = 'true';  }
		echo $valid;
	
	}

	public function listruang($id) {
		$output='';
		$output.='<table class="table table-bordered table-responsive">
		<tr>
		<thead>
		<th>NO TT</th>
		<th>Status</th>
		<th>Ditempati Pasien?</th>
		</thead>
		</tr>';
	
		  
			$detail ="Select * from m_ruang_tempat_tidur where IDXRUANG='".$id."' order by LENGTH(NOTT),NOTT";
			  $result= $this->db->query($detail);
		   foreach($result->getResult('array') as $brs)
			{
		
		$output.='<tr>
		
		<td><input type="checkbox" id="check" value="'; 
		
		$output.=trim($brs['NOTT']).'#'.$brs['STATUSID'].'"'; 
		$output.=' name="check[]" class="simple">  '.$brs['NOTT'].'</td>
		<td>'; if ($brs['STATUSID']==1) { $output.='Aktif'; } else { $output.='Tidak Aktif'; }
		
		$output.='</td>
		<td>';
	
		$qcek = $this->db->query("select ID_ADMISSION from t_admission where STATUSID=1 AND IDRUANG='".$id."' and NOTT='".$brs['NOTT']."'");
		if (count($qcek->getResult()) > 0 ) {
			$output.='Ya';	
		} else {
			$output.='Tidak';	
		}
		
		$output.='</td>
		</tr>';
		}
		$output.='</table>';
		return $output;
	}
	
	public function detail_ruang($id) {
			//$id = $this->request->getGet('id');
			$data['id'] =$id;
			 $q = $this->mapp->qkamarkelas(trim($id));
			 if (count($q->getResult()) > 0) {
			 $data['row'] = $q->getResultArray();
			
			 return view('master/detail_ruang_view',$data);
			}
	}
	
	public function detail_ruang_save() {
		
		if (trim($this->request->getPost('txtno'))!=='') {
			
		$getdata = array(
	   'IDXRUANG' => trim($this->request->getPost('txtID')),
	   'NOTT' => trim($this->request->getPost('txtno')),
	   'STATUSID'=>1
		);
	
		$builder = $this->db->table('m_ruang_tempat_tidur');
		$builder->insert($getdata);
  	   $this->db->query("update m_ruang set JUMLAH_TT=JUMLAH_TT+1 where ID=".trim($this->request->getPost('txtID'))."");
		echo 'sukses';
			 }
			
	}

	public function detail_ruang_cek_save() {
		
		if ($this->request->getPost('aktifkan') && !empty($this->request->getPost('check'))) :
		
		$cek = $this->request->getPost('check');
		foreach ($cek as $val) {
			$_arrval = explode('#',$val);
			$this->db->query("update m_ruang_tempat_tidur set STATUSID=1,MOD_DATE='".date('Y-m-d H:i:s')."',MOD_BY='".session()->get('idp')."' 
			where IDXRUANG='".$this->request->getPost('txtID')."' and NOTT='".$_arrval[0]."'  and STATUSID='".$_arrval[1]."'");
		
		   echo 'Sukses Aktifkan';	
		
		}
		endif;
		
		if ($this->request->getPost('nonaktifkan')  && !empty($this->request->getPost('check'))) :
	
		$cek = $this->request->getPost('check');
		foreach ($cek as $val) {
			$_arrval = explode('#',$val);
				$this->db->query("update m_ruang_tempat_tidur set STATUSID=0,MOD_DATE='".date('Y-m-d H:i:s')."',MOD_BY='".session()->get('idp')."' 
			where IDXRUANG='".$this->request->getPost('txtID')."' and NOTT='".$_arrval[0]."'  and STATUSID='".$_arrval[1]."'");
			 echo 'Sukses Non Aktifkan';	
		
		}
		endif;
			
		if ($this->request->getPost('hapuspermanen')  && !empty($this->request->getPost('check'))) :
		$cek = $this->request->getPost('check');
		foreach ($cek as $val) {
			$_arrval = explode('#',$val);
				$this->db->query("delete from m_ruang_tempat_tidur where IDXRUANG='".$this->request->getPost('txtID')."' and NOTT='".$_arrval[0]."'  and STATUSID='".$_arrval[1]."'");
			 echo 'Sukses Hapus';	
		
		}
		endif;	
			
			
		$this->db->query("update m_ruang set JUMLAH_TT=(SELECT count(NOTT) as total
	  	FROM m_ruang_tempat_tidur where IDXRUANG='".$this->request->getPost('txtID')."' and STATUSID=1)
		where ID='".$this->request->getPost('txtID')."'");	
			
		
	}
	//e : kamar 

    
	//s : kelas
	public function kelas() {
		$menuid = 334;
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		if (!$this->mapp->have_menu_access(session()->get('levelid'), $menuid)) {
			return redirect()->to(base_url('warning/alert/2'));
		}

		$data['content_title'] = 'Kelas';
		$data['menunav'] =  $this->lapp->menu_navigation(2);
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['add_js'] = '';
		$data['add_js'] .= $this->lapp->js_dt_set('master/kelas_getdata', 1);
		$data['add_js'] .= $this->lapp->js_dt_del(base_url('master/kelas_del'));
		$data['add_js'] .= $this->lapp->js_post_validasi(base_url('master/kelas_save'));
		
		return view('master/kelas_view', $data);
	}	

	public function kelas_getdata()
	{
		$this->mdt = new Mdt();
		$tbl = "m_kelas";
		$column_order = ['ID', 'KELAS'];
		$column_search = ['KELAS'];
		$order = ['ID' => 'asc'];
		$addwhere = ['STATUSID' => '1'];
		if ($this->request->getPost()) {
			$lists = $this->mdt->get_dt($tbl, $column_search, $column_order, $order, $addwhere);
			$data = [];
			$no = $this->request->getPost("start");
			foreach ($lists as $arow) {
				$no++;
				$row = [];
				$row[0] = $no;
				$row[1] = $arow->KELAS;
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

	public function kelas_save()
	{
		if ($this->request->getPost('save')) {
			$id = trim($this->request->getPost('txtID'));
			if ($id != '') {
				$this->mapp->kelas_upd($id);
			} else {
				$this->mapp->kelas_insert();
			}
			
		}
	}

	public function kelas_del()
	{
		$id = enc_dec(2, $this->request->getPost('kode'));
		$this->mapp->kelas_del($id);
	}
	//e : kelas

	//s : penjamin
	public function penjamin() {
		$menuid = 332;
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		if (!$this->mapp->have_menu_access(session()->get('levelid'), $menuid)) {
			return redirect()->to(base_url('warning/alert/2'));
		}

		$data['content_title'] = 'Penjamin';
		$data['menunav'] =  $this->lapp->menu_navigation(2);
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['add_js'] ='';
		$data['add_js'] .= $this->lapp->js_dt_set('master/penjamin_getdata', 5);
		$data['add_js'] .= $this->lapp->js_dt_del(base_url('master/penjamin_del'));
		$data['add_js'] .= $this->lapp->js_post_validasi(base_url('master/penjamin_save'));
		return view('master/penjamin_view', $data);
	}

	public function penjamin_getdata()
	{
		$this->mdt = new Mdt();
		$tbl = "m_carabayar";
		$column_order = ['ID', 'NAMA', 'ORDERS','JKN','ASURANSI','STATUSID'];
		$column_search = ['NAMA'];
		$order = ['ID' => 'asc'];
		$addwhere = '';
		if ($this->request->getPost()) {
			$lists = $this->mdt->get_dt($tbl, $column_search, $column_order, $order, $addwhere);
			$data = [];
			$no = $this->request->getPost("start");
			foreach ($lists as $arow) {
				$no++;
				$row = [];
				$row[0] = $no;
				$row[1] = $arow->NAMA;
				$row[2] = $arow->ORDERS;
				$row[3] =  yesno($arow->JKN);
				$row[4] = yesno($arow->ASURANSI);
				$row[5] = yesno_check($arow->STATUSID);
				$btn_act = '<a href="?mod=edit&id=' . enc_dec(1, $arow->ID) . '" id="btnedit" class="btn btn-info btn-xs"><i class="fa fa-edit"></i></a> 
				  <a href="#" id="btndel" kode="' . enc_dec(1, $arow->ID) . '" class="btn btn-danger btn-xs"><i class="fa fa-times"></i></a> ';
				$row[6] = $btn_act;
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

	public function penjamin_save()
	{
		if ($this->request->getPost('save')) {
			$id = trim($this->request->getPost('txtID'));
			if ($id != '') {
				$this->mapp->penjamin_upd($id);
			} else {
				$this->mapp->penjamin_insert();
			}
			
		}
	}

	public function penjamin_del()
	{
		$id = enc_dec(2, $this->request->getPost('kode'));
		$this->mapp->penjamin_del($id);
	}
	//e : penjamin
    
	//s : icd
	public function icd() {
		return redirect()->to('/master/icd9');
	}
	//e : icd

	//s: icd 9 
	public function icd9()
	{
		$menuid = 131;
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		if (!$this->mapp->have_menu_access(session()->get('levelid'), $menuid)) {
			return redirect()->to(base_url('warning/alert/2'));
		}

		$data['content_title'] = 'ICD 9';
		$data['menunav'] =  $this->lapp->menu_navigation(2);
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['add_js'] = '';
		$data['add_js'] .= $this->lapp->js_dt_set('master/icd9_getdata', 3);
		$data['add_js'] .= $this->lapp->js_dt_del(base_url('master/icd9_del'));
		$data['add_js'] .= $this->lapp->js_post_validasi(base_url('master/icd9_save'));
		return view('master/icd9_view', $data);
	}

	public function icd9_getdata()
	{
		$this->mdt = new Mdt();
		$tbl = "icd9";
		$column_order = ['','KODE', 'DESKRIPSI_PANJANG', 'DESKRIPSI_PENDEK'];
		$column_search = ['KODE', 'DESKRIPSI_PANJANG','DESKRIPSI_PENDEK'];
		$order = ['KODE' => 'asc'];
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
				$row[2] = $arow->DESKRIPSI_PANJANG;
				$row[3] = $arow->DESKRIPSI_PENDEK;
				$btn_act = '<a href="?mod=edit&id=' . enc_dec(1, $arow->KODE) . '" id="btnedit" class="btn btn-info btn-xs"><i class="fa fa-edit"></i></a> 
				  <a href="#" id="btndel" kode="' . enc_dec(1, $arow->KODE) . '" class="btn btn-danger btn-xs"><i class="fa fa-times"></i></a> ';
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

	public function icd9_save()
	{
		if ($this->request->getPost('save')) {
			$id = trim($this->request->getPost('txtID'));
			if ($id != '') {
				$this->mapp->icd9_upd($id);
			} else {
				$this->mapp->icd9_insert();
			}
		}
	}

	public function icd9_del()
	{
		$id = enc_dec(2, $this->request->getPost('kode'));
		$this->mapp->icd9_del($id);
	}
	//s: icd 9 

    //s: icd 10
	public function icd10()
	{
		$menuid = 132;
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		if (!$this->mapp->have_menu_access(session()->get('levelid'), $menuid)) {
			return redirect()->to(base_url('warning/alert/2'));
		}

		$data['content_title'] = 'ICD 10';
		$data['menunav'] =  $this->lapp->menu_navigation(2);
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['add_js'] = '';
		$data['add_js'] .= $this->lapp->js_dt_set('master/icd10_getdata', 5);
		$data['add_js'] .= $this->lapp->js_dt_del(base_url('master/icd10_del'));
		$data['add_js'] .= $this->lapp->js_post_validasi(base_url('master/icd10_save'));
		return view('master/icd10_view', $data);
	}

	public function icd10_getdata()
	{
		$this->mdt = new Mdt();
		$tbl = "icd10";
		$column_order = ['ID','KODE', 'JENIS_PENYAKIT', 'JENIS_PENYAKIT_LOKAL','DTD','SEBAB_PENYAKIT'];
		$column_search = ['KODE', 'JENIS_PENYAKIT', 'JENIS_PENYAKIT_LOKAL','DTD','SEBAB_PENYAKIT'];
		$order = ['KODE' => 'asc'];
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
				$row[2] = $arow->JENIS_PENYAKIT;
				$row[3] = $arow->JENIS_PENYAKIT_LOKAL;
				$row[4] = $arow->DTD;
				$row[5] = $arow->SEBAB_PENYAKIT;
				$btn_act = '<a href="?mod=edit&id=' . enc_dec(1, $arow->ID) . '" id="btnedit" class="btn btn-info btn-xs"><i class="fa fa-edit"></i></a> 
				  <a href="#" id="btndel" kode="' . enc_dec(1, $arow->ID) . '" class="btn btn-danger btn-xs"><i class="fa fa-times"></i></a> ';
				$row[6] = $btn_act;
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

	public function icd10_save()
	{
		if ($this->request->getPost('save')) {
			$id = trim($this->request->getPost('txtID'));
			if ($id != '') {
				$this->mapp->icd10_upd($id);
			} else {
				$this->mapp->icd10_insert();
			}
		}
	}

	public function icd10_del()
	{
		$id = enc_dec(2, $this->request->getPost('kode'));
		$this->mapp->icd10_del($id);
	}
	//e: icd 10

	//s : tarif tindakan
	public function tariftindakan() {
		return redirect()->to('/master/datatarif');
	}
	//e : tarif tindakan

	//s : data tarif tindakan
	public function datatarif() {
		$menuid = 344;
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		if (!$this->mapp->have_menu_access(session()->get('levelid'), $menuid)) {
			return redirect()->to(base_url('warning/alert/2'));
		}

		$data['content_title'] = 'Data Tarif & Tindakan';
		$data['menunav'] =  $this->lapp->menu_navigation(2);
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['penjamin'] = $this->simrs->penjamin(0);
		$data['profesi'] = $this->simrs->profesi(0);
		$data['main_content'] = '';
		$data['add_js'] = $this->lapp->js_post_validasi(base_url('master/datatarif_save'));
		// $data['add_js'] .= $this->lapp->js_dt_del(base_url('master/tarif_del'));
		return view('master/tarif_view', $data);
	}

	public function datatarif_save()
	{
		if ($this->request->getPost('save')) {
			$id = trim($this->request->getPost('txtID'));
			if ($id != '') {
				$this->mapp->tarif_upd($id);
			} else {
				$this->mapp->tarif_insert();
			}
			echo pesan_sukses();
		}
	}

	public function tarif_getdata()
	{
		$this->mdt = new Mdt();
		$tbl = "m_tarif a";
		$column_order = ['a.NAMA_TARIF','a.ID','b.NAMA','c.NAMA', 'f.NAMA', 'a.STATUSID'];
		$column_search = ['a.NAMA_TARIF','a.ID','b.NAMA','c.NAMA','a.STATUSID'];
		$order = ['NAMA_TARIF' => 'desc'];
		$addwhere = '';
		if ($this->request->getPost()) {
			$lists = $this->mdt->get_dt_tarif($tbl, $column_search, $column_order, $order, $addwhere='');
			$data = [];
			$no = $this->request->getPost("start");
			foreach ($lists as $arow) {
				$no++;
				$row = [];
				$btn_act = '
				<a href="#" id="detail_tarif" data-id="' . $arow->ID . '" class="btn btn-info btn-xs"><i class="fa fa-info-circle"></i></a> 
				<a href="?mod=edit&id=' . enc_dec(1, $arow->ID) . '" id="btnedit" class="btn btn-info btn-xs"><i class="fa fa-edit"></i></a> 
				  <a href="#" id="btndel" kode="' . enc_dec(1, $arow->ID) . '" class="btn btn-danger btn-xs"><i class="fa fa-times"></i></a> 
				  ';
				$status = ($arow->STATUSID=='1')?'<span class="badge badge-success">Aktif</span>':'<span class="badge badge-secondary">Tidak Aktif</span>';
				$kelompok = explode('#', $arow->kelompok_pasien);
				$kelas = explode('#', $arow->kelas_tarif);
				$total = explode('#', $arow->total_tarif);
				$tarif = '';
				foreach ($kelompok as $key => $kel) {
					$tarif .= $kel.' : Rp. '.number_format($total[$key], 0, ',', '.').' ('.$kelas[$key].')<br>';
				}

				$row[0] = $arow->NAMA_TARIF.'<br>'.$btn_act;
				$row[1] = $arow->ID;
				$row[2] = $arow->namakelompok;
				$row[3] = $arow->namakelompok_eklaim;
				$row[4] = $tarif;
				$row[5] = $status;
				$data[] = $row;
			}
			$output = [
				"draw" => $this->request->getPost('draw'),
				"recordsTotal" => $this->mdt->count_all_tarif($tbl, $addwhere),
				"recordsFiltered" => $this->mdt->count_filtered_tarif($tbl, $column_search, $column_order, $order, $addwhere),
				"data" => $data
			];
			echo json_encode($output);
		} 
	}

	public function tarif_del()
	{
		$id = enc_dec(2, $this->request->getPost('kode'));
		$this->mapp->tarif_del($id);
	}

	public function detail_tarif($id) {
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}
	
		// $q = $this->mapp->qtarif_1($addwhere=" AND ID='".trim($id)."'");
		// if ($q->getNumRows()> 0) {
		// $data['row'] = $q->getResultArray();
		$data['add_js'] = $this->lapp->js_post_validasi(base_url('master/detail_tarif_save'));
		$data['content_title'] = 'Detail Tarif';
		$data['idtarif'] =$id;
		return view('master/detail_tarif_view',$data);
	//    }
	}

	public function detail_tarif_getdata($id_tarif) {
		$this->mdt = new Mdt();
		$tbl = "m_tarif_detail a";
		$column_order = ['a.ID_TARIF','a.IDKELOMPOK_PASIEN', 'b.KELAS','a.TOTAL_TARIF'];
		$column_search = ['a.ID_TARIF', 'a.IDKELOMPOK_PASIEN','b.KELAS','a.TOTAL_TARIF'];
		$order = ['a.ID' => 'asc'];
		$addwhere = ['a.STATUSID' => '1','a.ID_TARIF' => $id_tarif];
		$select_field = 'a.*,b.KELAS';
		$tbl_join ='m_kelas b';
		$join_on = 'a.ID_KELAS=b.ID';
		
		if ($this->request->getPost()) {
			$lists = $this->mdt->get_dt_join2($tbl,$select_field,$tbl_join,$join_on,$column_search,$column_order,$order,$addwhere);
			$data = [];
			$no = $this->request->getPost("start");
			foreach ($lists as $arow) {
				$no++;
				$row = [];
				$row[0] = $arow->ID;
				$row[1] = $arow->ID_TARIF;
				$row[2] = $arow->KELAS;
				$qk = $this->mapp->qkelompok_pasien($arow->IDKELOMPOK_PASIEN);
				if ($qk->getNumRows() > 0 ) {
					$rk = $qk->getResultArray();
					$namakelompok = @$rk[0]['NAMA'];
				} else {
					$namakelompok = '';
				}
				$row[3] = $namakelompok;
				
				$row[4] = numformat($arow->TOTAL_TARIF,0,'');
				$btn_act = '<a href="?mod=edit&id=' . enc_dec(1, $arow->ID) . '" id="btnedit" class="btn btn-info btn-xs"><i class="fa fa-edit"></i></a> 
				  <a href="#" id="btndel" kode="' . enc_dec(1, $arow->ID) . '" class="btn btn-danger btn-xs"><i class="fa fa-times"></i></a> 
				 <button type="button" name="btnadd_jasa" id="btnadd_jasa" OnClick="open_modal(\'Add Jasa\',\''.base_url().'master/detail_tarif_add_jasa/'. $arow->ID.'/'.$arow->ID_TARIF.'\',\'Loading...\')" class="btn btn-sm btn btn-sm btn-info"> <i class="fa fa-plus"></i> Add jasa </button><br> 
				  ';
				$row[5] = $btn_act;
				$data[] = $row;
			}
			$output = [
				"draw" => $this->request->getPost('draw'),
				"recordsTotal" => $this->mdt->count_all_join2($tbl,$select_field,$tbl_join,$join_on,$addwhere),
				"recordsFiltered" => $this->mdt->count_filtered_join2($tbl,$select_field,$tbl_join,$join_on,$column_search,$column_order,$order,$addwhere),
				"data" => $data
			];
			echo json_encode($output);
		}
  
	}

	public function detail_tarif_del() {
		$id = enc_dec(2, $this->request->getPost('kode'));
		$this->mapp->detail_tarif_del($id);
	}

	public function detail_tarif_save() {
		if ($this->request->getPost('save')) {
			$id = trim($this->request->getPost('txtID'));
			if ($id != '') {
				$this->mapp->detail_tarif_upd($id);
			} else {
				$this->mapp->detail_tarif_insert();
			}
			echo pesan_sukses();
		}
	}



	public function detail_tarif_getdata_1() {
		
        $builder = $this->db->table('m_kelas_x_komponen_tarif a');
        $detail_id = $this->request->getPost('detail_id');

        if (!$detail_id) {
            return $this->response->setStatusCode(400)->setBody("Order ID is required");
        }

       
		$builder->select('a.*, b.NAMA_JASA')
		->join('m_komponen_tarif b', 'a.IDKOMPONEN = b.ID', 'left');


        $builder->where(['a.IDDETAIL' => $detail_id, 'a.STATUSID' => '1']);
        $details = $builder->get()->getResultArray();
		$total_prosen = 0;
        $html = '
		<table class="table table-striped" width="70%" id="table_jasa">';
        $html .= '<thead><tr><th>Nama Jasa</th><th width="20%">Nominal</th><th width="20%">Prosentase</th><th width="20%"></th></tr></thead><tbody>';
		$total_jasa = 0;
        foreach ($details as $detail) {
					$nilai_prosen = esc($detail['PROSENTASE']) * 100;
			$btn_act = '<a href="#"  id="btnedit_jasa" class="btn btn-info btn-xs" OnClick="open_modal(\'Edit Jasa\',\''.base_url().'master/detail_tarif_add_jasa/'.$detail['IDDETAIL'].'/'.$detail['IDTARIF'].'?mod=edit&id=' . $detail['ID'] . '\',\'Loading...\')"><i class="fa fa-edit"></i></a> 
			<a href="#" id="btndel_jasa" kode="' . $detail['ID'] . '" class="btn btn-danger btn-xs"><i class="fa fa-times"></i></a> ';
          
            $html .= '<tr>';
            $html .= '<td>' . esc($detail['NAMA_JASA']) . '</td>';
			$html .= '<td>' . numformat(esc($detail['NOMINAL']),0,'') . '</td>';
            $html .= '<td>' . esc($detail['PROSENTASE']) . ' ('.numformat($nilai_prosen,0).'%)</td>';
      		$html .= '<td>' . $btn_act . '</td>';
            $html .= '</tr>';
			$total_jasa = $total_jasa + $detail['NOMINAL'];
			$total_prosen = $total_prosen + $detail['PROSENTASE'];
        }
		$html .= '</tbody><tfoot><tr><th class="text-right">Total</th><th>'.numformat($total_jasa,0,'').'</th><th>'.numformat($total_prosen,2,'').'</th><th></th></tr></tfoot>';
        $html .= '</table>';
		$html.='<script>
		

		$(\'a#btndel_jasa\').on(\'click\',  function() {
            if (confirm(\'Apakah anda mau menghapus data jasa ini?\')) {
               const kode = $(this).attr(\'kode\');
			   

                $.post(\''.base_url().'master/detail_tarif_jasa_del\', {
                    kode: kode
				
                }, function(data) {
                   location.reload();
                });
            }

        });

		</script>';

        return $this->response->setBody($html);
  
  
	}

	
	public function detail_tarif_add_jasa($iddetail,$idtarif) {
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}
		$data['iddetail'] = $iddetail;
		$data['idtarif'] = $idtarif;
		$data['content_title'] = 'Add Jasa';
		return view('master/detail_tarif_add_jasa', $data);
		
	}

	public function detail_tarif_jasa_save() {
		if ($this->request->getPost('save')) {
			$id = trim($this->request->getPost('txtID'));
			
			if ($id != '') {
				$this->mapp->detail_tarif_jasa_upd($id);
			} else {
				$this->mapp->detail_tarif_jasa_insert();
			}
			echo pesan_sukses();
		}
	}

	public function detail_tarif_jasa_del() {
		$id = trim($this->request->getPost('kode'));
		$this->mapp->detail_tarif_jasa_del($id);
	}

	
	//e : data tarif

	//s : kelompoktarif
	public function kelompoktarif() {
		$menuid = 345;
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		if (!$this->mapp->have_menu_access(session()->get('levelid'), $menuid)) {
			return redirect()->to(base_url('warning/alert/2'));
		}

		$data['content_title'] = 'Kelompok Tarif & Tindakan';
		$data['menunav'] =  $this->lapp->menu_navigation(2);
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['add_js'] = '';
		$data['add_js'] = 'txtnominal.addEventListener(\'keyup\', function(e){
			txtnominal.value = formatRupiah(this.value); });';
		$data['add_js'] .= $this->lapp->js_dt_set('master/kelompoktarif_getdata', 5);
		$data['add_js'] .= $this->lapp->js_dt_del(base_url('master/kelompoktarif_del'));
		$data['add_js'] .= $this->lapp->js_post_validasi(base_url('master/kelompoktarif_save'));
		return view('master/kelompok_tarif_view', $data);
	}

	public function kelompoktarif_getdata()
	{
		$this->mdt = new Mdt();
		$tbl = "m_kelompok_tarif";
		$column_order = ['ID', 'NAMA', 'DEFINISI','KODE','NOMINAL','ISPAKET'];
		$column_search = ['NAMA', 'DEFINISI','KODE','NOMINAL'];
		$order = ['KODE' => 'asc'];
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
				$row[3] = $arow->DEFINISI;
				$row[4] = numformat($arow->NOMINAL,0,'');
				$ispaket = ($arow->ISPAKET==0)?'Tidak':'Ya';
				$row[5] = $ispaket;
				$btn_act = '<a href="?mod=edit&id=' . enc_dec(1, $arow->ID) . '" id="btnedit" class="btn btn-info btn-xs"><i class="fa fa-edit"></i></a> 
				  <a href="#" id="btndel" kode="' . enc_dec(1, $arow->ID) . '" class="btn btn-danger btn-xs"><i class="fa fa-times"></i></a> ';
				$row[6] = $btn_act;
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

	public function kelompoktarif_save()
	{
		if ($this->request->getPost('save')) {
			$id = trim($this->request->getPost('txtID'));
			if ($id != '') {
				$this->mapp->kelompoktarif_upd($id);
			} else {
				$this->mapp->kelompoktarif_insert();
			}
		}
	}

	public function kelompoktarif_del()
	{
		$id = enc_dec(2, $this->request->getPost('kode'));
		$this->mapp->kelompoktarif_del($id);
	}
	//e : Kelompok tarif

	//s : komponentarif
	public function komponentarif() {
		$menuid = 594;
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		if (!$this->mapp->have_menu_access(session()->get('levelid'), $menuid)) {
			return redirect()->to(base_url('warning/alert/2'));
		}

		$data['content_title'] = 'Komponen Tarif & Tindakan';
		$data['menunav'] =  $this->lapp->menu_navigation(2);
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['add_js'] = '';
		$data['add_js'] .= $this->lapp->js_dt_set('master/komponentarif_getdata', 3);
		$data['add_js'] .= $this->lapp->js_dt_del(base_url('master/komponentarif_del'));
		$data['add_js'] .= $this->lapp->js_post_validasi(base_url('master/komponentarif_save'));
		return view('master/komponen_tarif_view', $data);
	}

	public function komponentarif_getdata()
	{
		$this->mdt = new Mdt();
		$tbl = "m_komponen_tarif";
		$column_order = ['ID', 'NAMA_JASA', 'SINGKATAN','GROUP'];
		$column_search = [ 'NAMA_JASA', 'SINGKATAN','GROUP'];
		$order = ['NAMA_JASA' => 'asc'];
		$addwhere = ['STATUSID' => '1'];
		if ($this->request->getPost()) {
			$lists = $this->mdt->get_dt($tbl, $column_search, $column_order, $order, $addwhere);
			$data = [];
			$no = $this->request->getPost("start");
			foreach ($lists as $arow) {
				$no++;
				$row = [];
				$row[0] = $no;
				$row[1] = $arow->NAMA_JASA;
				$row[2] = $arow->SINGKATAN;
				$row[3] = $arow->GROUP;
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

	public function komponentarif_save()
	{
		if ($this->request->getPost('save')) {
			$id = trim($this->request->getPost('txtID'));
			if ($id != '') {
				$this->mapp->komponentarif_upd($id);
			} else {
				$this->mapp->komponentarif_insert();
			}
		}
	}

	public function komponentarif_del()
	{
		$id = enc_dec(2, $this->request->getPost('kode'));
		$this->mapp->komponentarif_del($id);
	}
	//e : komponen tarif

	//s : kelompok tarif eklaim
	public function kelompoktarifeklaim() {
		$menuid = 346;
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		if (!$this->mapp->have_menu_access(session()->get('levelid'), $menuid)) {
			return redirect()->to(base_url('warning/alert/2'));
		}

		$data['content_title'] = 'Kelompok Tarif Eklaim';
		$data['menunav'] =  $this->lapp->menu_navigation(2);
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['add_js'] = '';
		$data['add_js'] .= $this->lapp->js_dt_set('master/kelompoktarifeklaim_getdata', 2);
		$data['add_js'] .= $this->lapp->js_dt_del(base_url('master/kelompoktarifeklaim_del'));
		$data['add_js'] .= $this->lapp->js_post_validasi(base_url('master/kelompoktarifeklaim_save'));
		
		return view('master/kelompok_tarif_eklaim_view', $data);
	}

	public function kelompoktarifeklaim_getdata()
	{
		$this->mdt = new Mdt();
		$tbl = "m_kelompok_tarif_eklaim";
		$column_order = ['ID', 'NAMA', 'DEFINISI'];
		$column_search = ['NAMA', 'DEFINISI'];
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
				$row[2] = $arow->DEFINISI;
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

	public function kelompoktarifeklaim_save()
	{
		if ($this->request->getPost('save')) {
			$id = trim($this->request->getPost('txtID'));
			if ($id != '') {
				$this->mapp->kelompoktarifeklaim_upd($id);
			} else {
				$this->mapp->kelompoktarifeklaim_insert();
			}
		}
	}

	public function kelompoktarifeklaim_del()
	{
		$id = enc_dec(2, $this->request->getPost('kode'));
		$this->mapp->kelompoktarifeklaim_del($id);
	}
	//e : Kelompok tarif eklaim

	//s : SK tarif
	public function sktarif() {
		$menuid = 348;
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		if (!$this->mapp->have_menu_access(session()->get('levelid'), $menuid)) {
			return redirect()->to(base_url('warning/alert/2'));
		}

		$data['content_title'] = 'SK Tarif';
		$data['menunav'] =  $this->lapp->menu_navigation(2);
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['add_js'] = '';
		$data['add_js'] .= $this->lapp->js_dt_set('master/sktarif_getdata', 4);
		$data['add_js'] .= $this->lapp->js_dt_del(base_url('master/sktarif_del'));
		$data['add_js'] .= $this->lapp->js_post_validasi(base_url('master/sktarif_save'));
		return view('master/sk_tarif_view', $data);
	}

	
	public function sktarif_getdata()
	{
		$this->mdt = new Mdt();
		$tbl = "m_sk_tarif";
		$column_order = ['ID', 'NO', 'JUDUL','INSTANSI','CATATAN'];
		$column_search = ['NO', 'JUDUL','INSTANSI','CATATAN'];
		$order = ['NO' => 'asc'];
		$addwhere = ['STATUSID' => '1'];
		if ($this->request->getPost()) {
			$lists = $this->mdt->get_dt($tbl, $column_search, $column_order, $order, $addwhere);
			$data = [];
			$no = $this->request->getPost("start");
			foreach ($lists as $arow) {
				$no++;
				$row = [];
				$row[0] = $no;
				$row[1] = $arow->NO;
				$row[2] = $arow->JUDUL;
				$row[3] = $arow->INSTANSI;
				$row[4] =  $arow->CATATAN;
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

	public function sktarif_save()
	{
		if ($this->request->getPost('save')) {
			$id = trim($this->request->getPost('txtID'));
			if ($id != '') {
				$this->mapp->sktarif_upd($id);
			} else {
				$this->mapp->sktarif_insert();
			}
		
		}
	}

	public function sktarif_del()
	{
		$id = enc_dec(2, $this->request->getPost('kode'));
		$this->mapp->sktarif_del($id);
	}
	//e : SK tarif

	//s : Set Default Tarif
	public function set_default_tarif() {
		$menuid = 364;
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		if (!$this->mapp->have_menu_access(session()->get('levelid'), $menuid)) {
			return redirect()->to(base_url('warning/alert/2'));
		}

		$data['content_title'] = 'Set Default Tarif Rawat Jalan';
		$data['menunav'] =  $this->lapp->menu_navigation(2);
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['add_js'] = '';
		$data['add_js'] .= $this->lapp->js_dt_set('master/set_default_tarif_getdata', 3);
		$data['add_js'] .= $this->lapp->js_dt_del(base_url('master/set_default_tarif_del'));
		$data['add_js'] .= $this->lapp->js_post_validasi(base_url('master/set_default_tarif_save'));
		return view('master/set_default_tarif_view', $data);
	}

	
	public function set_default_tarif_getdata()
	{
		$this->mdt = new Mdt();
		$tbl = "m_default_tarif a";
		$column_order = ['a.ID','b.NAMA','d.NAMA'];
		$column_search = ['a.ID','b.NAMA','d.NAMA'];
		$order = ['b.NAMA' => 'asc'];
		$addwhere = ['a.STATUSID' => '1'];
		if ($this->request->getPost()) {
			$lists = $this->mdt->get_dt_default_tarif($tbl,$column_search,$column_order,$order,$addwhere='');
			$data = [];
			$no = $this->request->getPost("start");
			foreach ($lists as $arow) {
				$no++;
				$row = [];
				$row[0] = $no;
				$kodetarif=  $nama_tarif_list = [];
				if ($arow->ID_TARIF != '') {
			
				$qget = $this->db->query("select a.ID,a.NAMA_TARIF from v_tarif_aktif a  where a.ID IN(".$arow->ID_TARIF.") ORDER BY a.ID ASC");
				foreach  ($qget->getResultArray() as $rget) {
					// $nama_tarif1 = @$rget['NAMA_TARIF'] .' ('.@$rget['TOTAL_TARIF'].'), ';
					$nama_tarif_list[] = ucwords(strtolower(@$rget['NAMA_TARIF'])) . ' (<strong>' .numformat($this->simrs->get_tarif_nominal(@$rget['ID'],$arow->ID_KELOMPOK_PASIEN)) . '</strong>)';
					
				}
				$nama_tarif = implode('<br> ', $nama_tarif_list);
			
				} else {
					$nama_tarif = '';
					
				}
				$row[1] = $arow->nama_klinik;
				$row[2] = $arow->nama_kelompok_pasien;
				$row[3] = $nama_tarif;
			
				$btn_act = '<a href="?mod=edit&id=' . enc_dec(1, $arow->ID) . '" id="btnedit" class="btn btn-info btn-xs"><i class="fa fa-edit"></i></a> 
				  <a href="#" id="btndel" kode="' . enc_dec(1, $arow->ID) . '" class="btn btn-danger btn-xs"><i class="fa fa-times"></i></a> ';
				$row[4] = $btn_act;
				$data[] = $row;
			}
			$output = [
				"draw" => $this->request->getPost('draw'),
				"recordsTotal" => $this->mdt->count_all_default_tarif($tbl, $addwhere),
				"recordsFiltered" => $this->mdt->count_filtered_default_tarif($tbl, $column_search, $column_order, $order, $addwhere),
				"data" => $data
			];
			echo json_encode($output);
		}
	}

	public function set_default_tarif_save()
	{
		if ($this->request->getPost('save')) {
			$id = trim($this->request->getPost('txtID'));
			if ($id != '') {
				$this->mapp->default_tarif_upd($id);
			} else {
				$this->mapp->default_tarif_insert();
			}
		
		}
	}

	public function set_default_tarif_del()
	{
		$id = enc_dec(2, $this->request->getPost('kode'));
		$this->mapp->default_tarif_del($id);
	}
	//e : Set Default Tarif

	//s : Paket tarif
	public function pakettarif() {
		$menuid = 326;
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		if (!$this->mapp->have_menu_access(session()->get('levelid'), $menuid)) {
			return redirect()->to(base_url('warning/alert/2'));
		}

		$data['content_title'] = 'Paket Tarif';
		$data['menunav'] =  $this->lapp->menu_navigation(2);
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['main_content'] = '';
		$data['add_js'] = '';
		
		return view('master/tarif_paket_view', $data);
	}
	//e : Paket tarif


	//s : Kelompok tarif Lab
	public function kelompoktariflaboratorium() {
		$menuid = 254;
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		if (!$this->mapp->have_menu_access(session()->get('levelid'), $menuid)) {
			return redirect()->to(base_url('warning/alert/2'));
		}

		$data['content_title'] = 'Kelompok Tarif Lab';
		$data['menunav'] =  $this->lapp->menu_navigation(2);
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['main_content'] = '';
		$data['add_js'] = '';
		$data['add_js'] .= $this->lapp->js_dt_set('master/keltariflab_getdata', 2);
		$data['add_js'] .= $this->lapp->js_dt_del(base_url('master/keltariflab_del'));
		$data['add_js'] .= $this->lapp->js_post_validasi(base_url('master/keltariflab_save'));
		return view('master/kelompok_lab_view', $data);
	}

	public function keltariflab_getdata()
	{
		$this->mdt = new Mdt();
		$tbl = "m_lab_kelompok";
		$column_order = ['ID', 'NAMA', 'KODETARIF'];
		$column_search = ['NAMA', 'KODETARIF'];
		$order = ['NAMA' => 'asc'];
		$addwhere = ['STATUSID' => '1'];
		//if ($this->request->getPost()) {
			$lists = $this->mdt->get_dt($tbl, $column_search, $column_order, $order, $addwhere);
			$data = [];
			$no = $this->request->getPost("start");
			foreach ($lists as $arow) {
				$no++;
				$row = [];
				$row[0] = $no;
				$kodetarif='';
				if ($arow->KODETARIF != '') {
					
				$kodetarif=split_string(',',$arow->KODETARIF);
				$kodetarif=substr_replace($kodetarif ,"'",-1);
				$qget = $this->db->query("select GROUP_CONCAT(NAMA_TARIF) nama_tarif from v_tarif_lab where ID IN(".@$kodetarif.") ORDER BY ID ASC");
				$rget = $qget->getResultArray();
				$nama_tarif = @$rget[0]['nama_tarif'];
				} else {
					$nama_tarif = '';
				}
				$row[1] = $arow->NAMA;
				$row[2] = $nama_tarif;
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
		//}
	}

	public function keltariflab_save()
	{
		if ($this->request->getPost('save')) {
			$id = trim($this->request->getPost('txtID'));
			if ($id != '') {
				$this->mapp->keltariflab_upd($id);
			} else {
				$this->mapp->keltariflab_insert();
			}
		
		}
	}

	public function keltariflab_del()
	{
		$id = enc_dec(2, $this->request->getPost('kode'));
		$this->mapp->keltariflab_del($id);
	}
	//e : Kelompok tarif Lab

	//s : Nilai Rujukan Lab
	public function nilairujukanlaboratorium() {
		$menuid = 255;
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		if (!$this->mapp->have_menu_access(session()->get('levelid'), $menuid)) {
			return redirect()->to(base_url('warning/alert/2'));
		}

		$data['content_title'] = 'Nilai Rujukan Lab';
		$data['menunav'] =  $this->lapp->menu_navigation(2);
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['main_content'] = '';
		$data['add_js'] = '';
		//$data['add_js'] .= ''; //$this->lapp->js_dt_set('master/nilairujukanlab_getdata', 5);
		// $data['add_js'] .= $this->lapp->js_dt_del(base_url('master/nilairujukanlab_del'));
		// $data['add_js'] .= $this->lapp->js_post_validasi(base_url('master/nilairujukanlab_save'));
		$data['kategori'] = $this->db->table('m_lab_kelompok')
		    ->where('STATUSID', '1')
        ->orderBy('URUTAN','ASC')
        ->get()->getResult();

    $data['sub'] = $this->db->query("select a.*,b.NAMA_TARIF as namatarif from m_lab_nilairujukan a left join v_tarif_lab b on a.KODETARIF=b.ID where a.STATUSID=1 order by URUTAN ASC")->getResult();

    return view('master/nilai_rujukan_lab_view', $data);
		
	}

	public function load_tree()
{
    	$data['kategori'] = $this->db->table('m_lab_kelompok')
		    ->where('STATUSID', '1')
        ->orderBy('URUTAN','ASC')
        ->get()->getResult();

    $data['sub'] = $this->db->query("select a.*,b.NAMA_TARIF as namatarif from m_lab_nilairujukan a left join v_tarif_lab b on a.KODETARIF=b.ID where a.STATUSID=1 order by URUTAN ASC")->getResult();
    return view('master/nilairujukanlab_partial',$data);
}




	public function nilairujukanlab_getdata()
	{
		$this->mdt = new Mdt();
		$tbl = "m_lab_nilairujukan a";
		$column_order = ['a.ID','b.NAMA','c.NAMA_TARIF','a.NAMA_PEMERIKSAAN','a.SATUAN','a.KETERANGAN'];
		$column_search = ['b.NAMA','c.NAMA_TARIF','a.NAMA_PEMERIKSAAN','a.SATUAN','a.KETERANGAN'];
		$order = ['b.NAMA' => 'asc'];
		$addwhere = ['a.STATUSID' => '1'];
		//if ($this->request->getPost()) {
			$lists = $this->mdt->get_dt_nilairujukanlab($tbl, $column_search, $column_order, $order, $addwhere);
			$data = [];
			$no = $this->request->getPost("start");
			foreach ($lists as $arow) {
				$no++;
				$row = [];
				$row[0] = $arow->ID;
				$row[1] = $arow->NAMA;
				$row[2] = $arow->NAMA_TARIF;
				$row[3] = $arow->NAMA_PEMERIKSAAN;
				$row[4] = $arow->SATUAN;
				$row[5] = $arow->KETERANGAN;
				$btn_act = '<a href="?mod=edit&id=' . enc_dec(1, $arow->ID) . '" id="btnedit" class="btn btn-info btn-xs"><i class="fa fa-edit"></i></a> 
				  <a href="#" id="btndel" kode="' . enc_dec(1, $arow->ID) . '" class="btn btn-danger btn-xs"><i class="fa fa-times"></i></a> 
					 <button type="button" name="btnadd_param" id="btnadd_param" OnClick="open_modal(\'Add Detail Parameter\',\''.base_url().'master/detail_nilairujukanlab_add/'. $arow->ID.'\',\'Loading...\')" class="btn btn-sm btn btn-sm btn-info"> <i class="fa fa-plus"></i> Add Param </button><br> ';
				$row[6] = $btn_act;
				$data[] = $row;
			}
			$output = [
				"draw" => $this->request->getPost('draw'),
				"recordsTotal" => $this->mdt->count_all_nilairujukanlab($tbl, $addwhere),
				"recordsFiltered" => $this->mdt->count_filtered_nilairujukanlab($tbl, $column_search, $column_order, $order, $addwhere),
				"data" => $data
			];
			echo json_encode($output);
		//}
	}

	public function nilairujukanlab_save()
	{
		if ($this->request->getPost('save')) {
			$id = trim($this->request->getPost('txtID'));
			if ($id != '') {
				$this->mapp->nilairujukanlab_upd($id);
			} else {
				$this->mapp->nilairujukanlab_insert();
			}
		
		}
	}

	// public function nilairujukanlab_save1() {
	// 	$data = json_decode($this->request->getVar('data'));
	// 	$readbleArray = $this->parseJsonArray($data);
	// 	$i=0;
	// 	foreach($readbleArray as $row){
	// 	  $i++;
			
	// 		$this->db->query("update m_lab_nilairujukan set IDKELOMPOK = '".$row['kategoriID']."', PARENTID = '".$row['parentID']."', URUTAN = '".$i."' where ID = '".$row['id']."' ");
	// 	}
		
	// }

	public function nilairujukanlab_save1()
{
    $json = json_decode($this->request->getVar('data'), true);

    $rows = [];
    foreach ($json as $kategori) {
        $this->flattenTree(
            $kategori['children'],
            $kategori['idkat'],   // kategori ROOT
            0,
            $rows
        );
    }

    $this->db->transStart();

    foreach ($rows as $r) {
        $this->db->query(
            "UPDATE m_lab_nilairujukan 
             SET IDKELOMPOK = ?, 
                 PARENTID = ?, 
                 URUTAN = ?
             WHERE ID = ?",
            [
                $r['kategoriID'],
                $r['parentID'],
                $r['urutan'],
                $r['id']
            ]
        );
    }

    $this->db->transComplete();
}

private function flattenTree(array $nodes, int $kategoriID, int $parentID, array &$result)
{
    $urutan = 0;

    foreach ($nodes as $node) {

        $urutan++;

        $currentID = $node['id'];

        $result[] = [
            'id'         => $currentID,
            'kategoriID' => $kategoriID,
            'parentID'   => $parentID,
            'urutan'     => $urutan
        ];

        if (!empty($node['children'])) {
            $this->flattenTree(
                $node['children'],
                $kategoriID,
                $currentID,
                $result
            );
        }
    }
}



	// public function parseJsonArray($jsonArray, $parentID = 0) {

	// 	$return = array();
	// 	foreach ($jsonArray as $subArray) {
	// 	$returnSubSubArray = array();
	// 	if (isset($subArray->children)) {
	// 		$returnSubSubArray = $this->parseJsonArray($subArray->children, $subArray->id ??'');
	// 	}

	// 	$return[] = array('kategoriID' => $subArray->idkat ?? '', 'id' => $subArray->id ?? '', 'parentID' => $parentID ?? '');
	// 	$return = array_merge($return, $returnSubSubArray);
	// 	}
	// 	return $return;
	// }

	public function nilairujukanlab_del()
	{
		//$id = enc_dec(2, $this->request->getPost('kode'));
		$id = trim($this->request->getPost('kode'));
		$this->mapp->nilairujukanlab_del($id);
	}



	public function detail_nilairujukanlab_getdata($id = null){
		$builder = $this->db->table('m_lab_nilairujukan_detail a');
		$detail_id = $id ? $id : $this->request->getPost('detail_id');

		if (!$detail_id) {
				//return $this->response->setStatusCode(400)->setBody("ID Nilai is required");
				return "ID Nilai is required";
		}

	 
$builder->select('a.*, b.NAMA_PEMERIKSAAN')
->join('m_lab_nilairujukan b', 'b.ID = a.IDNILAI_RUJUKAN', 'left');


		$builder->where(['a.IDNILAI_RUJUKAN' => $detail_id, 'a.STATUSID' => '1']);
		$details = $builder->get()->getResultArray();

		$html = '
<table class="table table-striped" width="100%" id="tbl_param">';
		$html .= '<thead><tr class="bg-gradient-gray">
		<th width="20%">Jenis Kelamin</th>
		<th width="20%">Umur</th>
		<th width="20%">Nilai Rujukan</th>
		<th width="20%">Nilai Kritis</th>
		<th width="20%"></th></tr></thead><tbody>';

		foreach ($details as $detail) {
			if (trim($detail['NILAI_BAWAH']) == '') {
				$nilai_normal = esc($detail['NILAI_ATAS']);
			} else {
				$nilai_normal = esc($detail['NILAI_BAWAH']) . ' - ' . esc($detail['NILAI_ATAS']);
			}

			if ($this->request->getGet('lab') == '1') {
				$btn_pilih = '<button type="button" name="btnpilih_param" id="btnpilih_param" data-jk=' . $detail['JENIS_KELAMIN'] . '  data-id="' . $detail['ID'] . '" data-idpemeriksaan="' . $detail['IDNILAI_RUJUKAN'] . '" data-nilainormal="' . $nilai_normal . '" class="btn btn-xs btn-info"> <i class="fa fa-check"></i> Pilih </button><br>';
			} else {
				$btn_pilih = '';
			}
			
	$btn_act = '<a href="#"  id="btnedit_param" class="btn btn-info btn-xs" OnClick="open_modal(\'Form Nilai Rujukan\',\''.base_url().'master/detail_nilairujukanlab_add/'.$detail['IDNILAI_RUJUKAN'].'?mod=edit&id=' . $detail['ID'] . '&lab=1\',\'Loading...\')"><i class="fa fa-edit"></i></a> 
	<a href="#" id="btndel_param" kode="' . $detail['ID'] . '" class="btn btn-danger btn-xs"><i class="fa fa-times"></i></a> ';
			
				$html .= '<tr>';
				$html .= '<td>' .  esc($detail['JENIS_KELAMIN']) . '  '.$btn_pilih.'</td>';
				$html .= '<td>' . esc($detail['UMUR_BAWAH']) . ' - ' . esc($detail['UMUR_ATAS']) . ' ' . esc($detail['UMUR_SATUAN']) . '</td>';
				$html .= '<td>' .$nilai_normal . ' </td>';
				$html .= '<td>' . esc($detail['NILAI_KRITIS_BAWAH']) . ' - ' . esc($detail['NILAI_KRITIS_ATAS']) . ' </td>';
			$html .= '<td>' . $btn_act . '</td>';
				$html .= '</tr>';

		}
$html .= '</tbody>';
		$html .= '</table>';
$html.='<script>
/*var ptable = $("#tbl_param").DataTable();*/

$(\'a#btndel_param\').on(\'click\',  function() {
				if (confirm(\'Apakah anda mau menghapus data Parameter ini?\')) {
					 const kode = $(this).attr(\'kode\');
		 
						$.post(\''.base_url().'master/detail_nilairujukanlab_del\', {
								kode: kode
		
						}, function(data) {
							 location.reload();
						});
				}

		});

		$(document).on(\'click\', \'table#tbl_param tbody #btnpilih_param\', function() {
				const id = $(this).data(\'idpemeriksaan\');
				const nilainormal = $(this).data(\'nilainormal\');
				const jk = $(this).data(\'jk\');
			  $(\'input.nilainormal_\' + id).val(nilainormal);
				$(\'input.jenis_kelamin_\' + id).val(jk);
				$(\'#myModal\').modal(\'hide\');
		});

</script>';

		//return $this->response->setBody($html);
		return $html;
	}


	public function detail_nilairujukanlab_add($id) {
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}
		$data['idrujukan'] = $id;
	
		$data['content_title'] = 'Add Nilai Parameter Nilai';
		$data['detail_data'] = $this->detail_nilairujukanlab_getdata($id);
		return view('master/detail_nilairujukanlab_add_view', $data);
		
	}

	public function detail_nilairujukanlab_save() {
		if ($this->request->getPost('save')) {
			$id = trim($this->request->getPost('txtID'));
			
			if ($id != '') {
				$this->mapp->detail_nilairujukanlab_upd($id);
			} else {
				$this->mapp->detail_nilairujukanlab_insert();
			}
			echo pesan_sukses();
		}
	}

	public function detail_nilairujukanlab_del() {
		$id = trim($this->request->getPost('kode'));
		$this->mapp->detail_nilairujukanlab_del($id);
	}
	//e : Nilai Rujukan Lab
	
	//s : Kelompok Tarif Radiologi
	public function kelompoktarifradiologi() {
		$menuid = 332;
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		if (!$this->mapp->have_menu_access(session()->get('levelid'), $menuid)) {
			return redirect()->to(base_url('warning/alert/2'));
		}

		$data['content_title'] = 'Kelompok Tarif Radiologi';
		$data['menunav'] =  $this->lapp->menu_navigation(2);
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['main_content'] = '';
		$data['add_js'] = '';
		
		return view('master/kelompok_radiologi_view', $data);
	}
	//e : Kelompok Tarif Radiologi

	//s : referensi
	public function referensi() {
		return redirect()->to('/master/pekerjaan');
	}
	//e : referensi

	//s : Ref Pekerjaan
	public function pekerjaan() {
		$menuid = 224;
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		if (!$this->mapp->have_menu_access(session()->get('levelid'), $menuid)) {
			return redirect()->to(base_url('warning/alert/2'));
		}

		$data['content_title'] = 'Pekerjaan <small class="text-gray text-sm">Referensi</small>';
		$data['menunav'] =  $this->lapp->menu_navigation(2);
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['add_js'] = '';
		$data['add_js'] .= $this->lapp->js_dt_set('master/pekerjaan_getdata', 1);
		$data['add_js'] .= $this->lapp->js_dt_del(base_url('master/pekerjaan_del'));
		$data['add_js'] .= $this->lapp->js_post_validasi(base_url('master/pekerjaan_save'));
		
		return view('master/ref_pekerjaan_view', $data);
	}

	public function pekerjaan_getdata()
	{
		$this->mdt = new Mdt();
		$tbl = "m_pekerjaan";
		$column_order = ['ID', 'PEKERJAAN'];
		$column_search = ['PEKERJAAN'];
		$order = ['ID' => 'asc'];
		$addwhere = ['STATUSID' => '1'];
		if ($this->request->getPost()) {
			$lists = $this->mdt->get_dt($tbl, $column_search, $column_order, $order, $addwhere);
			$data = [];
			$no = $this->request->getPost("start");
			foreach ($lists as $arow) {
				$no++;
				$row = [];
				$row[0] = $no;
				$row[1] = $arow->PEKERJAAN;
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

	public function pekerjaan_save()
	{
		if ($this->request->getPost('save')) {
			$id = trim($this->request->getPost('txtID'));
			if ($id != '') {
				$this->mapp->pekerjaan_upd($id);
			} else {
				$this->mapp->pekerjaan_insert();
			}
			
		}
	}

	public function pekerjaan_del()
	{
		$id = enc_dec(2, $this->request->getPost('kode'));
		$this->mapp->pekerjaan_del($id);
	}
	//e : Ref Pekerjaan

	//s : Ref Pendidikan
	public function pendidikan() {
		$menuid = 337;
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		if (!$this->mapp->have_menu_access(session()->get('levelid'), $menuid)) {
			return redirect()->to(base_url('warning/alert/2'));
		}

		$data['content_title'] = 'Pendidikan <small class="text-gray text-sm">Referensi</small>';
		$data['menunav'] =  $this->lapp->menu_navigation(2);
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['add_js'] = '';
		$data['add_js'] .= $this->lapp->js_dt_set('master/pendidikan_getdata', 1);
		$data['add_js'] .= $this->lapp->js_dt_del(base_url('master/pendidikan_del'));
		$data['add_js'] .= $this->lapp->js_post_validasi(base_url('master/pendidikan_save'));
		
		return view('master/ref_pendidikan_view', $data);
	}

	public function pendidikan_getdata()
	{
		$this->mdt = new Mdt();
		$tbl = "m_pendidikan";
		$column_order = ['ID', 'PENDIDIKAN'];
		$column_search = ['PENDIDIKAN'];
		$order = ['ID' => 'asc'];
		$addwhere = ['STATUSID' => '1'];
		if ($this->request->getPost()) {
			$lists = $this->mdt->get_dt($tbl, $column_search, $column_order, $order, $addwhere);
			$data = [];
			$no = $this->request->getPost("start");
			foreach ($lists as $arow) {
				$no++;
				$row = [];
				$row[0] = $no;
				$row[1] = $arow->PENDIDIKAN;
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

	public function pendidikan_save()
	{
		if ($this->request->getPost('save')) {
			$id = trim($this->request->getPost('txtID'));
			if ($id != '') {
				$this->mapp->pendidikan_upd($id);
			} else {
				$this->mapp->pendidikan_insert();
			}
			
		}
	}

	public function pendidikan_del()
	{
		$id = enc_dec(2, $this->request->getPost('kode'));
		$this->mapp->pendidikan_del($id);
	}
	//e : Ref Pendidikan

	//s : Ref Hubungan Keluarga
	public function hubungankeluarga() {
		$menuid = 338;
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		if (!$this->mapp->have_menu_access(session()->get('levelid'), $menuid)) {
			return redirect()->to(base_url('warning/alert/2'));
		}

		$data['content_title'] = 'Hubungan Keluarga <small class="text-gray text-sm">Referensi</small>';
		$data['menunav'] =  $this->lapp->menu_navigation(2);
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['add_js'] = '';
		$data['add_js'] .= $this->lapp->js_dt_set('master/hubungankeluarga_getdata', 1);
		$data['add_js'] .= $this->lapp->js_dt_del(base_url('master/hubungankeluarga_del'));
		$data['add_js'] .= $this->lapp->js_post_validasi(base_url('master/hubungankeluarga_save'));
		
		return view('master/ref_hubungan_keluarga_view', $data);
	}

	public function hubungankeluarga_getdata()
	{
		$this->mdt = new Mdt();
		$tbl = "m_hubungan_keluarga";
		$column_order = ['ID', 'HUBUNGAN'];
		$column_search = ['HUBUNGAN'];
		$order = ['ID' => 'asc'];
		$addwhere = ['STATUSID' => '1'];
		if ($this->request->getPost()) {
			$lists = $this->mdt->get_dt($tbl, $column_search, $column_order, $order, $addwhere);
			$data = [];
			$no = $this->request->getPost("start");
			foreach ($lists as $arow) {
				$no++;
				$row = [];
				$row[0] = $no;
				$row[1] = $arow->HUBUNGAN;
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

	public function hubungankeluarga_save()
	{
		if ($this->request->getPost('save')) {
			$id = trim($this->request->getPost('txtID'));
			if ($id != '') {
				$this->mapp->hubungankeluarga_upd($id);
			} else {
				$this->mapp->hubungankeluarga_insert();
			}
			echo pesan_sukses();
		}
	}

	public function hubungankeluarga_del()
	{
		$id = enc_dec(2, $this->request->getPost('kode'));
		$this->mapp->hubungankeluarga_del($id);
	}
	//e : Ref Hubungan Keluarga

	//s : Wilayah
	public function wilayah() {
		return redirect()->to('/master/provinsi');
	}
	//e : Wilayah

	//s : Provinsi
	public function provinsi() {
		$menuid = 333;
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		if (!$this->mapp->have_menu_access(session()->get('levelid'), $menuid)) {
			return redirect()->to(base_url('warning/alert/2'));
		}

		$data['content_title'] = 'Provinsi';
		$data['menunav'] =  $this->lapp->menu_navigation(2);
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['add_js'] = '';
		$data['add_js'] .= $this->lapp->js_dt_set('master/provinsi_getdata', 1);
		$data['add_js'] .= $this->lapp->js_dt_del(base_url('master/provinsi_del'));
		$data['add_js'] .= $this->lapp->js_post_validasi(base_url('master/provinsi_save'));
		
		return view('master/wil_provinsi_view', $data);
	}

	public function provinsi_getdata()
	{
		$this->mdt = new Mdt();
		$tbl = "m_provinsi";
		$column_order = ['IDPROVINSI', 'NAMAPROVINSI'];
		$column_search = ['NAMAPROVINSI'];
		$order = ['NAMAPROVINSI' => 'asc'];
		$addwhere = ['STATUSID' => '1'];
		if ($this->request->getPost()) {
			$lists = $this->mdt->get_dt($tbl, $column_search, $column_order, $order, $addwhere);
			$data = [];
			$no = $this->request->getPost("start");
			foreach ($lists as $arow) {
				$no++;
				$row = [];
				$row[0] = $no;
				$row[1] = $arow->NAMAPROVINSI;
				$btn_act = '<a href="?mod=edit&id=' . enc_dec(1, $arow->IDPROVINSI) . '" id="btnedit" class="btn btn-info btn-xs"><i class="fa fa-edit"></i></a> 
				  <a href="#" id="btndel" kode="' . enc_dec(1, $arow->IDPROVINSI) . '" class="btn btn-danger btn-xs"><i class="fa fa-times"></i></a> ';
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

	public function provinsi_save()
	{
		if ($this->request->getPost('save')) {
			$id = trim($this->request->getPost('txtID'));
			if ($id != '') {
				$this->mapp->provinsi_upd($id);
			} else {
				$this->mapp->provinsi_insert();
			}
			
		}
	}

	public function provinsi_del()
	{
		$id = enc_dec(2, $this->request->getPost('kode'));
		$this->mapp->provinsi_del($id);
	}
	//e : Provinsi

	//s : Kabupaten Kota
	public function kota() {
		$menuid = 289;
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		if (!$this->mapp->have_menu_access(session()->get('levelid'), $menuid)) {
			return redirect()->to(base_url('warning/alert/2'));
		}

		$data['content_title'] = 'Kabupaten / Kota';
		$data['menunav'] =  $this->lapp->menu_navigation(2);
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['add_js'] = '';
		$data['add_js'] .= $this->lapp->js_dt_set('master/kota_getdata', 2);
		$data['add_js'] .= $this->lapp->js_dt_del(base_url('master/kota_del'));
		$data['add_js'] .= $this->lapp->js_post_validasi(base_url('master/kota_save'));
		
		return view('master/wil_kabupaten_view', $data);
	}

	public function kota_getdata()
	{
		$this->mdt = new Mdt();
		$tbl = "m_kota a";
		$column_order = ['a.IDKOTA', 'a.NAMAKOTA','b.NAMAPROVINSI'];
		$column_search = ['a.NAMAKOTA','b.NAMAPROVINSI'];
		$order = ['a.NAMAKOTA' => 'asc'];
		$addwhere = ['a.STATUSID' => '1'];
		$select_field = 'a.*,b.NAMAPROVINSI';
		$tbl_join ='m_provinsi b';
		$join_on = 'a.IDPROVINSI=b.IDPROVINSI';
		
		if ($this->request->getPost()) {
			$lists = $this->mdt->get_dt_join2($tbl,$select_field,$tbl_join,$join_on,$column_search,$column_order,$order,$addwhere);
			$data = [];
			$no = $this->request->getPost("start");
			foreach ($lists as $arow) {
				$no++;
				$row = [];
				$row[0] = $no;
				$row[1] = $arow->NAMAKOTA;
				$row[2] = $arow->NAMAPROVINSI;
				$btn_act = '<a href="?mod=edit&id=' . enc_dec(1, $arow->IDKOTA) . '" id="btnedit" class="btn btn-info btn-xs"><i class="fa fa-edit"></i></a> 
				  <a href="#" id="btndel" kode="' . enc_dec(1, $arow->IDKOTA) . '" class="btn btn-danger btn-xs"><i class="fa fa-times"></i></a> ';
				$row[3] = $btn_act;
				$data[] = $row;
			}
			$output = [
				"draw" => $this->request->getPost('draw'),
				"recordsTotal" => $this->mdt->count_all_join2($tbl,$select_field,$tbl_join,$join_on,$addwhere),
				"recordsFiltered" => $this->mdt->count_filtered_join2($tbl,$select_field,$tbl_join,$join_on,$column_search,$column_order,$order,$addwhere),
				"data" => $data
			];
			echo json_encode($output);
		}
	}

	public function kota_save()
	{
		if ($this->request->getPost('save')) {
			$id = trim($this->request->getPost('txtID'));
			if ($id != '') {
				$this->mapp->kota_upd($id);
			} else {
				$this->mapp->kota_insert();
			}
			
		}
	}

	public function kota_del()
	{
		$id = enc_dec(2, $this->request->getPost('kode'));
		$this->mapp->kota_del($id);
	}

	//e : Kabupaten  Kota

	//s : Kecamatan
	public function kecamatan() {
		$menuid = 241;
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		if (!$this->mapp->have_menu_access(session()->get('levelid'), $menuid)) {
			return redirect()->to(base_url('warning/alert/2'));
		}

		$data['content_title'] = 'Kecamatan';
		$data['menunav'] =  $this->lapp->menu_navigation(2);
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['add_js'] = '';
		$data['add_js'] .= $this->lapp->js_dt_set('master/kecamatan_getdata', 2);
		$data['add_js'] .= $this->lapp->js_dt_del(base_url('master/kecamatan_del'));
		$data['add_js'] .= $this->lapp->js_post_validasi(base_url('master/kecamatan_save'));
		
		return view('master/wil_kecamatan_view', $data);
	}

	public function kecamatan_getdata()
	{
		$this->mdt = new Mdt();
		$tbl = "m_kecamatan a";
		$column_order = ['a.IDKECAMATAN', 'a.NAMAKECAMATAN','b.NAMAKOTA'];
		$column_search = ['a.NAMAKECAMATAN','b.NAMAKOTA'];
		$order = ['a.NAMAKECAMATAN' => 'asc'];
		$addwhere = ['a.STATUSID' => '1'];
		$select_field = 'a.*,b.NAMAKOTA';
		$tbl_join ='m_kota b';
		$join_on = 'a.IDKOTA=b.IDKOTA';
		
		if ($this->request->getPost()) {
			$lists = $this->mdt->get_dt_join2($tbl,$select_field,$tbl_join,$join_on,$column_search,$column_order,$order,$addwhere);
			$data = [];
			$no = $this->request->getPost("start");
			foreach ($lists as $arow) {
				$no++;
				$row = [];
				$row[0] = $no;
				$row[1] = $arow->NAMAKECAMATAN;
				$row[2] = $arow->NAMAKOTA;
				$btn_act = '<a href="?mod=edit&id=' . enc_dec(1, $arow->IDKECAMATAN) . '" id="btnedit" class="btn btn-info btn-xs"><i class="fa fa-edit"></i></a> 
				  <a href="#" id="btndel" kode="' . enc_dec(1, $arow->IDKECAMATAN) . '" class="btn btn-danger btn-xs"><i class="fa fa-times"></i></a> ';
				$row[3] = $btn_act;
				$data[] = $row;
			}
			$output = [
				"draw" => $this->request->getPost('draw'),
				"recordsTotal" => $this->mdt->count_all_join2($tbl,$select_field,$tbl_join,$join_on,$addwhere),
				"recordsFiltered" => $this->mdt->count_filtered_join2($tbl,$select_field,$tbl_join,$join_on,$column_search,$column_order,$order,$addwhere),
				"data" => $data
			];
			echo json_encode($output);
		}
	}

	public function kecamatan_save()
	{
		if ($this->request->getPost('save')) {
			$id = trim($this->request->getPost('txtID'));
			if ($id != '') {
				$this->mapp->kecamatan_upd($id);
			} else {
				$this->mapp->kecamatan_insert();
			}
			
		}
	}

	public function kecamatan_del()
	{
		$id = enc_dec(2, $this->request->getPost('kode'));
		$this->mapp->kecamatan_del($id);
	}

	//e : Kecamatan

	//s : Desa
	public function desa() {
		$menuid = 242;
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		if (!$this->mapp->have_menu_access(session()->get('levelid'), $menuid)) {
			return redirect()->to(base_url('warning/alert/2'));
		}

		$data['content_title'] = 'Desa / Kelurahan';
		$data['menunav'] =  $this->lapp->menu_navigation(2);
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['add_js'] = '';
	
		$data['add_js'] .= $this->lapp->js_dt_del(base_url('master/desa_del'));
		$data['add_js'] .= $this->lapp->js_post_validasi(base_url('master/desa_save'));
		$data['add_js'] .='
		$("#selkota").change(function(){
			var kdkota = $("#selkota").val();
		   var posting = $.post(\''.base_url().'/ajaxload/load_kecamatan\',{kdkota:kdkota, load_kecamatan:\'true\'});
			posting.done(function(data){
			  $(\'#kecamatanpilih\').html(data);
			}) }); ';
		return view('master/wil_desa_view', $data);
	}

	
	public function desa_getdata()
	{
		$this->mdt = new Mdt();
		$tbl = "m_kelurahan a";
		$column_order = ['a.IDKELURAHAN', 'a.NAMAKELURAHAN','b.NAMAKECAMATAN','c.NAMAKOTA','d.NAMAPROVINSI'];
		$column_search = ['a.NAMAKELURAHAN','b.NAMAKECAMATAN','c.NAMAKOTA','d.NAMAPROVINSI'];
		$order = ['a.NAMAKELURAHAN' => 'asc'];
		$addwhere = ['a.STATUSID' => '1'];
		
		if ($this->request->getMethod(true) == 'POST') {
			$lists = $this->mdt->get_dt_desa($tbl,$column_search,$column_order,$order,$addwhere);
			$data = [];
			$no = $this->request->getPost("start");
			foreach ($lists as $arow) {
				$no++;
				$row = [];
				$row[0] = $no;
				$row[1] = $arow->namakelurahan;
				$row[2] = $arow->namakecamatan;
				$row[3] = $arow->NAMAPROVINSI.' > '.$arow->NAMAKOTA;
				$btn_act = '<a href="?mod=edit&id=' . $arow->IDKELURAHAN . '" id="btnedit" class="btn btn-info btn-xs"><i class="fa fa-edit"></i></a> 
				  <a href="#" id="btndel" kode="' . $arow->IDKELURAHAN. '" class="btn btn-danger btn-xs"><i class="fa fa-times"></i></a> ';
				$row[4] = $btn_act;
				$data[] = $row;
			}
			$output = [
				"draw" => $this->request->getPost('draw'),
				"recordsTotal" => $this->mdt->count_all_desa($tbl,$addwhere),
				"recordsFiltered" => $this->mdt->count_filtered_desa($tbl,$column_search,$column_order,$order,$addwhere),
				"data" => $data
			];
			echo json_encode($output);
		}
	}

	public function desa_save()
	{
		if ($this->request->getPost('save')) {
			$id = trim($this->request->getPost('txtID'));
			if ($id != '') {
				$this->mapp->kelurahan_upd($id);
			} else {
				$this->mapp->kelurahan_insert();
			}
			
		}
	}

	public function desa_del()
	{
		$id = enc_dec(2, $this->request->getPost('kode'));
		$this->mapp->kelurahan_del($id);
	}

	//e : Desa

	//s: link asesmen
	public function link_asesmen() {
		$menuid = 384;
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		if (!$this->mapp->have_menu_access(session()->get('levelid'), $menuid)) {
			return redirect()->to(base_url('warning/alert/2'));
		}

		$data['content_title'] = 'Link Asesmen';
		$data['menunav'] =  $this->lapp->menu_navigation(2);
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['add_js'] = '';
		// $data['add_js'] .= $this->lapp->js_dt_set('master/linkasesmen_getdata', 1);
		// $data['add_js'] .= $this->lapp->js_dt_del(base_url('master/linkasesmen_del'));
		// $data['add_js'] .= $this->lapp->js_post_validasi(base_url('master/linkasesmen_save'));
		
		return view('master/linkasesmen_view', $data);
	}

	public function linkasesmen_getdata()
	{
		$this->mdt = new Mdt();
		$tbl = "m_link_asesmen";
		$column_order = ['a.ID','a.IDKAMAR','LOWER(a."NAMA_KAMAR")','a.JENIS_LAYANAN','a.LINK_AS_DOKTER','a.LINK_AS_PERAWAT','a.PRINT_AS_MEDIS_LAMA','a.PRINT_AS_MEDIS_BARU','a.PRINT_AS_PERAWAT_LAMA','a.PRINT_AS_PERAWAT_BARU'];
		$column_search = ['LOWER(a."NAMA_KAMAR")','a.LINK_AS_DOKTER','a.LINK_AS_PERAWAT'];
		$order = ['LOWER(a."NAMA_KAMAR")' => 'asc'];
		$addwhere = ['a.STATUSID' => '1'];
		if ($this->request->getPost()) {
			$lists = $this->mdt->get_dt_la($tbl, $column_search, $column_order, $order, $addwhere);
			$data = [];
			$no = $this->request->getPost("start");
			foreach ($lists as $arow) {
				$no++;
				$row = [];
				$row[0] = $no;
				$row[1] = $arow->NAMA_KAMAR;
				$row[2] = $arow->IDKAMAR;
				$ql = $this->mapp->qjenis_layanan($arow->JENIS_LAYANAN);
				if ($ql->getNumRows() > 0) {
					$jenis_layanan = $ql->getRow()->LAYANAN;
				} else {
					$jenis_layanan = '';
				}
				$row[3] = @$jenis_layanan;
				$row[4] = $arow->LINK_AS_DOKTER;
				$row[5] = $arow->PRINT_AS_MEDIS_BARU;
				$row[6] = $arow->PRINT_AS_MEDIS_LAMA;
				$row[7] = $arow->LINK_AS_PERAWAT;
				$row[8] = $arow->PRINT_AS_PERAWAT_BARU;
				$row[9] = $arow->PRINT_AS_PERAWAT_LAMA;
				$btn_act = '
				<a href="?mod=edit&id=' . enc_dec(1, $arow->ID) . '" id="btnedit" class="btn btn-info btn-xs"><i class="fa fa-edit"></i></a> 
				 <a href="#" id="btndel" kode="' . enc_dec(1, $arow->ID) . '" class="btn btn-danger btn-xs"><i class="fa fa-times"></i></a> ';
				$row[10] = $btn_act;
				$data[] = $row;
			}
			$output = [
				"draw" => $this->request->getPost('draw'),
				"recordsTotal" => $this->mdt->count_all_la($tbl, $addwhere),
				"recordsFiltered" => $this->mdt->count_filtered_la($tbl, $column_search, $column_order, $order, $addwhere),
				"data" => $data
			];
			echo json_encode($output);
		}
	}

	public function linkasesmen_save()
	{
		if ($this->request->getPost('save')) {
			$id = trim($this->request->getPost('txtID'));
			if ($id != '') {
				$this->mapp->linkasesmen_upd($id);
			} else {
				$this->mapp->linkasesmen_insert();
			}
			echo pesan_sukses();
		}
	}

	public function linkasesmen_del()
	{
		$id = enc_dec(2, $this->request->getPost('kode'));
		$this->mapp->linkasesmen_del($id);
	}
	//e: link asesmen

	//s : taif lab
	public function tarif_lab() {
		$menuid = 648;
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		if (!$this->mapp->have_menu_access(session()->get('levelid'), $menuid)) {
			return redirect()->to(base_url('warning/alert/2'));
		}

		$data['content_title'] = 'Tarif & Tindakan Lab';
		$data['menunav'] =  $this->lapp->menu_navigation(2);
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['penjamin'] = $this->simrs->penjamin(0);
		$data['profesi'] = $this->simrs->profesi(0);
		$data['main_content'] = '';
		$data['add_js'] = $this->lapp->js_post_validasi(base_url('master/datatarif_save'));
		// $data['add_js'] .= $this->lapp->js_dt_del(base_url('master/tarif_del'));
		return view('master/tariflab_view', $data);
	}

	public function tariflab_getdata()
	{
		$this->mdt = new Mdt();
		$tbl = "m_tarif a";
		$column_order = ['a.NAMA_TARIF','a.ID','b.NAMA','c.NAMA', 'f.NAMA', 'a.STATUSID'];
		$column_search = ['a.NAMA_TARIF','a.ID','b.NAMA','c.NAMA','a.STATUSID'];
		$order = ['a.NAMA_TARIF' => 'desc'];
		$addwhere = ' a.ID_KELOMPOK IN (15,34,35,36)';
		if ($this->request->getPost()) {
			$lists = $this->mdt->get_dt_tarif($tbl, $column_search, $column_order, $order, $addwhere);
			$data = [];
			$no = $this->request->getPost("start");
			foreach ($lists as $arow) {
				$no++;
				$row = [];
				$btn_act = '
				<a href="#" id="detail_tarif" data-id="' . $arow->ID . '" class="btn btn-info btn-xs"><i class="fa fa-info-circle"></i></a> 
				<a href="?mod=edit&id=' . enc_dec(1, $arow->ID) . '" id="btnedit" class="btn btn-info btn-xs"><i class="fa fa-edit"></i></a> 
				  <a href="#" id="btndel" kode="' . enc_dec(1, $arow->ID) . '" class="btn btn-danger btn-xs"><i class="fa fa-times"></i></a> 
				  ';
				$status = ($arow->STATUSID=='1')?'<span class="badge badge-success">Aktif</span>':'<span class="badge badge-secondary">Tidak Aktif</span>';
				$kelompok = explode('#', $arow->kelompok_pasien);
				$kelas = explode('#', $arow->kelas_tarif);
				$total = explode('#', $arow->total_tarif);
				$tarif = '';
				foreach ($kelompok as $key => $kel) {
					$tarif .= $kel.' : Rp. '.number_format($total[$key], 0, ',', '.').' ('.$kelas[$key].')<br>';
				}

				$row[0] = $arow->NAMA_TARIF.'<br>'.$btn_act;
				$row[1] = $arow->ID;
				$row[2] = $arow->namakelompok;
				$row[3] = $arow->namakelompok_eklaim;
				$row[4] = $tarif;
				$row[5] = $status;
				$data[] = $row;
			}
			$output = [
				"draw" => $this->request->getPost('draw'),
				"recordsTotal" => $this->mdt->count_all_tarif($tbl, $addwhere),
				"recordsFiltered" => $this->mdt->count_filtered_tarif($tbl, $column_search, $column_order, $order, $addwhere),
				"data" => $data
			];
			echo json_encode($output);
		} 
	}

	//s : taif radiologi
	public function tarif_rad() {
		$menuid = 649;
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		if (!$this->mapp->have_menu_access(session()->get('levelid'), $menuid)) {
			return redirect()->to(base_url('warning/alert/2'));
		}

		$data['content_title'] = 'Tarif & Tindakan Radiologi';
		$data['menunav'] =  $this->lapp->menu_navigation(2);
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['penjamin'] = $this->simrs->penjamin(0);
		$data['profesi'] = $this->simrs->profesi(0);
		$data['main_content'] = '';
		$data['add_js'] = $this->lapp->js_post_validasi(base_url('master/datatarif_save'));
		// $data['add_js'] .= $this->lapp->js_dt_del(base_url('master/tarif_del'));
		return view('master/tarifrad_view', $data);
	}

   	public function tarifrad_getdata()
	{
		$this->mdt = new Mdt();
		$tbl = "m_tarif a";
		$column_order = ['a.NAMA_TARIF','a.ID','b.NAMA','c.NAMA', 'f.NAMA', 'a.STATUSID'];
		$column_search = ['a.NAMA_TARIF','a.ID','b.NAMA','c.NAMA','a.STATUSID'];
		$order = ['a.NAMA_TARIF' => 'desc'];
		$addwhere = ' a.ID_KELOMPOK IN (19,20,21,37)';
		if ($this->request->getPost()) {
			$lists = $this->mdt->get_dt_tarif($tbl, $column_search, $column_order, $order, $addwhere);
			$data = [];
			$no = $this->request->getPost("start");
			foreach ($lists as $arow) {
				$no++;
				$row = [];
				$btn_act = '
				<a href="#" id="detail_tarif" data-id="' . $arow->ID . '" class="btn btn-info btn-xs"><i class="fa fa-info-circle"></i></a> 
				<a href="?mod=edit&id=' . enc_dec(1, $arow->ID) . '" id="btnedit" class="btn btn-info btn-xs"><i class="fa fa-edit"></i></a> 
				  <a href="#" id="btndel" kode="' . enc_dec(1, $arow->ID) . '" class="btn btn-danger btn-xs"><i class="fa fa-times"></i></a> 
				  ';
				$status = ($arow->STATUSID=='1')?'<span class="badge badge-success">Aktif</span>':'<span class="badge badge-secondary">Tidak Aktif</span>';
				$kelompok = explode('#', $arow->kelompok_pasien);
				$kelas = explode('#', $arow->kelas_tarif);
				$total = explode('#', $arow->total_tarif);
				$tarif = '';
				foreach ($kelompok as $key => $kel) {
					$tarif .= $kel.' : Rp. '.number_format($total[$key], 0, ',', '.').' ('.$kelas[$key].')<br>';
				}

				$row[0] = $arow->NAMA_TARIF.'<br>'.$btn_act;
				$row[1] = $arow->ID;
				$row[2] = $arow->namakelompok;
				$row[3] = $arow->namakelompok_eklaim;
				$row[4] = $tarif;
				$row[5] = $status;
				$data[] = $row;
			}
			$output = [
				"draw" => $this->request->getPost('draw'),
				"recordsTotal" => $this->mdt->count_all_tarif($tbl, $addwhere),
				"recordsFiltered" => $this->mdt->count_filtered_tarif($tbl, $column_search, $column_order, $order, $addwhere),
				"data" => $data
			];
			echo json_encode($output);
		} 
	}

	//s : ppk / faskes
	public function ppk_rujukan() {
		$menuid = 680;
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		if (!$this->mapp->have_menu_access(session()->get('levelid'), $menuid)) {
			return redirect()->to(base_url('warning/alert/2'));
		}

		$data['content_title'] = 'PPK / Faskes Rujukan';
		$data['menunav'] =  $this->lapp->menu_navigation(2);
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['main_content'] = '';
		$data['add_js'] = $this->lapp->js_post_validasi(base_url('master/ppk_rujukan_save'));
		// $data['add_js'] .= $this->lapp->js_dt_del(base_url('master/tarif_del'));
		return view('master/ppk_rujukan_view', $data);
	}

  public function ppk_rujukan_getdata()
	{
		$this->mdt = new Mdt();
		$tbl = "m_faskes a";
		$column_order = ['','a.kd_instansi','a.nama_instansi','a.alamat','a.kota', 'a.no_telp', 'b.nama_jns_ins','c.nama_tipe_ins', 'a.asal_data'];
		$column_search = ['a.kd_instansi','a.nama_instansi','a.alamat','a.kota', 'a.no_telp','b.nama_jns_ins','c.nama_tipe_ins','a.asal_data'];
		$order = ['a.nama_instansi' => 'asc'];
		$addwhere = ['is_del'=>'f','is_aktif'=>'t'];
		if ($this->request->getPost()) {
			$lists = $this->mdt->get_dt_ppk_rujukan($tbl, $column_search, $column_order, $order, $addwhere);
			$data = []; $asal ='';
			$no = $this->request->getPost("start");
			foreach ($lists as $arow) {
				$no++; 
				$row = [];
				$btn_act = '
				<a href="?mod=edit&id=' . enc_dec(1, $arow->ID) . '" id="btnedit" class="btn btn-info btn-xs"><i class="fa fa-edit"></i></a> 
				<a href="#" id="btndel" kode="' . enc_dec(1, $arow->ID) . '" class="btn btn-danger btn-xs"><i class="fa fa-times"></i></a> 
				';

				$asal = ($arow->asal_data=='1')?'Entry':'BPJS';
			
				$row[0] = $no;
				$row[1] = $arow->kd_instansi;
				$row[2] = $arow->nama_instansi;
				$row[3] = $arow->alamat;
				$row[4] = $arow->kota;
				$row[5] = $arow->no_telp;
				$row[6] = $arow->nama_jns_ins;
				$row[7] = $arow->nama_tipe_ins;
				$row[8] = $asal;
				$row[9] = $btn_act;
				$data[] = $row;
			}
			$output = [
				"draw" => $this->request->getPost('draw'),
				"recordsTotal" => $this->mdt->count_all_ppk_rujukan($tbl, $addwhere),
				"recordsFiltered" => $this->mdt->count_filtered_ppk_rujukan($tbl, $column_search, $column_order, $order, $addwhere),
				"data" => $data
			];
			echo json_encode($output);
		} 
	}

	public function ppk_rujukan_save()
	{
		if ($this->request->getPost('save')) {
			$id = trim($this->request->getPost('txtID'));
			if ($id != '') {
				$this->mapp->ppk_rujukan_upd($id);
			} else {
				$this->mapp->ppk_rujukan_insert();
			}
			
		}
	}

	public function ppk_rujukan_del()
	{
		$id = enc_dec(2, $this->request->getPost('kode'));
		$this->mapp->ppk_rujukan_del($id);
	}
	//e: ppk / faskes


} // e: class