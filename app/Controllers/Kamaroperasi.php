<?php
/* controller for Kamar Operasi by irfani@gmail.com on 12 April 2023*/

namespace App\Controllers;
use App\Models\Mdt;
use App\Models\Mok;
use App\Models\Mpenunjang;
use CodeIgniter\HTTP\ResponseInterface;

class Kamaroperasi extends SimrsController
{

	protected $db;
	public function __construct()
	{
		$this->db = db_connect();
		$this->mok = new Mok();
		$this->mpenunjang = new Mpenunjang();
		$this->vfolder = 'kamaroperasi/';
	}

	public function index()
	{
		return redirect()->to('/kamaroperasi/listorderok');
	}

	
	//s : Order OK
	public function listorderok() {
		$menuid = 193;
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		if (!$this->mapp->have_menu_access(session()->get('levelid'), $menuid)) {
			return redirect()->to(base_url('warning/alert/2'));
		}

		$data['content_title'] = 'List Order OK Ranap';
		$data['menunav'] =  $this->lapp->menu_navigation(192);
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['main_content'] = '';
		$data['add_js'] = '';
		
		return view($this->vfolder.'order_operasi_view', $data);
	}

	public function pasien_getdata_orderok()
	{
		$tbl = "t_order_operasi a";
		$column_order = ['a.CREATED_DATE','a.TANGGAL_RENCANA','b.NOMR','b.NAMA','b.ALAMAT','b.TGLLAHIR','d.NAMA','a.NAMA_OPERASI','a.DIAGNOSA','a.JNSOPERASI','e.NAMA'];
		$column_search = ['a.CREATED_DATE','a.TANGGAL_RENCANA','b.NOMR','b.NAMA','b.ALAMAT','b.TGLLAHIR','d.NAMA','a.NAMA_OPERASI','a.DIAGNOSA','a.JNSOPERASI','e.NAMA'];
		$order = ['a.IDXDAFTAR' => 'asc'];
		$addwhere = "(a.JENIS_LAYANAN=4) and  a.STATUSID IN ('1','2') and d.STATUSID!=0";

		// if ($this->request->getPost()) {
			$lists = $this->mok->get_dt_orderok($tbl, $column_search, $column_order, $order, $addwhere);
			$data = [];
			$no = $this->request->getPost("start");
			foreach ($lists as $arow) {
				$no++;
				$row = [];
				// $isbaru = ($arow->PASIENBARU=='1')?'Baru':'Lama';
				
				// $kunjungan_color = ($arow->PASIENBARU=='1')?'bg-secondary':'bg-success';
				if ($arow->STATUSID=='1') {
					$status =  '<button type="button" name="btnproses_order" kode="'.$arow->ID.'" id="btnproses_order" class="btn btn-sm btn-info"> <i class="fa fa-calendar"></i> Set Rencana Ops </button> 
					<button type="button" name="btndel_order" kode="'.$arow->ID.'" id="btndel_order" class="btn btn-sm btn-warning"> <i class="fa fa-times"></i> Batal </button>';
				} else if ($arow->STATUSID=='2') {
					$status =  '<button type="button" name="btnproses_order" kode="'.$arow->ID.'" id="btnproses_order" class="btn btn-sm btn-success"> <i class="fa fa-check"></i> Sudah Diproses </button>';
				}
				$jns_operasi = ($arow->JNSOPERASI=='c')?'<span class="badge bg-warning">Cito</span>':'<span class="badge bg-secondary">Elektif</span>';
				
				$tgl_rencana = ($arow->TANGGAL_RENCANA_SET!='')?$arow->TANGGAL_RENCANA_SET:$arow->TANGGAL_RENCANA; 
				if (trim($arow->JOIN_OPERATOR)=='1') {
					$is_join =  '<br><span class="badge badge-warning">Ada Join Operator</span>';
				} else {
					$is_join = '';
				}

				$row[0] = $no;
				$row[1] = $arow->CREATED_DATE.'<br>'.$status;
				$row[2] = $tgl_rencana;
				$row[3] = $arow->NOMR;
				$row[4] = $arow->nama_lengkap.' &nbsp;  <span class="badge bg-primary">'.$arow->JENISKELAMIN.'</span>';
				$row[5] = $arow->ALAMAT;
				$row[6] =  dateformatindo($arow->tgl_lahir,71);
				$row[7] = $arow->nama_ruang.' / '.$arow->NOTT;
				$row[8] = $arow->DIAGNOSA;
				$row[9] = $arow->NAMA_OPERASI.' '.$is_join;
				$row[10] = $jns_operasi;
				$row[11] = $this->simrs->get_nama_karyawan($arow->DRPENGIRIM);
				$row[12] =  $arow->carabayar;
				$row[13] = $this->simrs->get_nama_karyawan($arow->CREATED_BY);
				$data[] = $row;
			}
			$output = [
				"draw" => $this->request->getPost('draw'),
				"recordsTotal" => $this->mok->count_all_orderok($tbl, $addwhere),
				"recordsFiltered" => $this->mok->count_filtered_orderok($tbl, $column_search, $column_order, $order, $addwhere),
				"data" => $data
			];
			echo json_encode($output);
		// }
	}
	public function proses_order_ok($id) {
		$data['content_title'] ='Proses Order OK';
		$data['id'] = $id;
		$data['add_js'] = '$(\'#myform\').validate();';
		return view($this->vfolder.'proses_order_ok_view',$data);
	}

	public function batal_order_ok() {
		if ($this->request->getPost('kode') && is_numeric($this->request->getPost('kode')) ):
		
			$this->db->query("update t_order_operasi set STATUSID='0',MOD_DATE='".datenow()."',MOD_BY='".session()->get('idp')."' where 
			ID='".$this->request->getPost('kode')."'");
			
			endif;
	}
	//e: Order OK

	//s : List Rencana Operasi
	public function listrencanaoperasi() {
		$menuid = 194;
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		if (!$this->mapp->have_menu_access(session()->get('levelid'), $menuid)) {
			return redirect()->to(base_url('warning/alert/2'));
		}

		$data['content_title'] = 'List Rencana Operasi';
		$data['menunav'] =  $this->lapp->menu_navigation(192);
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['main_content'] = '';
		$data['add_js'] = '';
		
		return view($this->vfolder.'rencana_operasi_view', $data);
	}

	public function save_setrencana_operasi()
	{
		if ($this->request->getPost('save')) {
			include APPPATH.'Views/okrajal/forms/inc.post_setrencana_ok.php';
			session()->setFlashdata('message', 'Simpan Data Sukses');
			return redirect()->to(base_url('kamaroperasi/proses_order_ok/'.$fpost['txtID'].''));
		
	 	}
	} 

	public function pasien_getdata_ok()
	{
		$tbl = "t_operasi a";
		$column_order = ['a.TANGGAL_OP','a.NAMA_TINDAKAN','b.NOMR','b.NAMA','b.ALAMAT','b.TGLLAHIR','d.NAMA','a.NOTT_OK','e.NAMA'];
		$column_search = ['a.TANGGAL_OP','a.NAMA_TINDAKAN','b.NOMR','b.NAMA','b.ALAMAT','b.TGLLAHIR','d.NAMA','a.NOTT_OK','e.NAMA'];
		$order = ['a.IDXDAFTAR' => 'asc'];
		$addwhere = "a.STATUSID IN ('1','2') and (a.JENIS_LAYANAN=4)";

		// if ($this->request->getPost()) {
			$lists = $this->mok->get_dt_ok($tbl, $column_search, $column_order, $order, $addwhere);
			$data = [];
			$no = $this->request->getPost("start");
			foreach ($lists as $arow) {
				$no++;
				$row = [];
			

				if ($arow->STATUSID=='1') {
					$status =  '<a href="'.base_url().'kamaroperasi/asmedis_laporan_operasi?ida='.$arow->ID_ADMISSION.'" class="btn btn-sm btn-primary">  Periksa </a> 
					';
				} else if ($arow->STATUSID=='2') {
					$status =  '<a href="'.base_url().'kamaroperasi/asmedis_laporan_operasi?ida='.$arow->ID_ADMISSION.'" class="btn btn-sm btn-success"> <i class="fa fa-check"></i> Sudah Di Operasi</a>';
				}


				if (trim($arow->JOIN_OPERATOR)=='1') {
					$is_join =  '<br><span class="badge badge-warning">Ada Join Operator</span>';
				} else {
					$is_join = '';
				}
				
				$row[0] = $no;
				$row[1] = $arow->JAM_MULAI.'<br>'.$status;
				$row[2] = $arow->NAMA_TINDAKAN.' '.$is_join;
				$row[3] = $arow->NOMR;
				$row[4] = $arow->nama_lengkap.' &nbsp;  <span class="badge bg-primary">'.$arow->JENISKELAMIN.'</span>';
				$row[5] = $arow->ALAMAT;
				$row[6] =  dateformatindo($arow->TGLLAHIR,71);
				$row[7] = $arow->nama_ruang.' / '.$arow->NOTT;
				$row[8] = $arow->NOTT_OK;
				$row[9] = $this->simrs->get_nama_karyawan($arow->KDDOKTER);
				$row[10] =  $arow->carabayar;
				$row[11] = $this->simrs->get_nama_karyawan($arow->CREATED_BY);
				
				$data[] = $row;
			}
			$output = [
				"draw" => $this->request->getPost('draw'),
				"recordsTotal" => $this->mok->count_all_ok($tbl, $addwhere),
				"recordsFiltered" => $this->mok->count_filtered_ok($tbl, $column_search, $column_order, $order, $addwhere),
				"data" => $data
			];
			echo json_encode($output);
		// }
	}
	//e:List Rencana Operasi
	
	//s: dokter
	public function dokter() {
		return redirect()->to(base_url('kamaroperasi/asmedis_prabedah'));
	}

	public function asmedis_prabedah() {
		$data['menuid'] = $menuid = 602;
		$data['current'] = $current = 604;
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		if(!$this->mapp->have_menu_access(session()->get('levelid'),$current)){
			return redirect()->to(''.base_url('warning/alert/2').'');
		}
		$data['menunav'] = $this->lapp->menu_navigation(192);
		$data['content_title'] = 'Asesmen Medis Pra Bedah';
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['add_js'] = 'add_qstring(\'ida='.trim($this->request->getGet('ida')).'\');';
		return view($this->vfolder.'asmedis_prabedah_view',$data);
	}

	public function asmedis_penandaan_lokasi() {
		$data['menuid'] = $menuid = 602;
		$data['current'] = $current = 604;
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}
		if(!$this->mapp->have_menu_access(session()->get('levelid'),$current)){
			return redirect()->to(''.base_url('warning/alert/2').'');
		}
		$data['menunav'] = $this->lapp->menu_navigation(192);
		$data['content_title'] = 'Form Penandaan Lokasi Operasi';
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['add_js'] = 'add_qstring(\'ida='.trim($this->request->getGet('ida')).'\');';
		return view($this->vfolder.'asmedis_penandaan_lokasi_view',$data);
	}

	public function asmedis_pra_anestesi() {
		$data['menuid'] = $menuid = 602;
		$data['current'] = $current = 604;
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}
		if(!$this->mapp->have_menu_access(session()->get('levelid'),$current)){
			return redirect()->to(''.base_url('warning/alert/2').'');
		}
		$data['menunav'] = $this->lapp->menu_navigation(192);
		$data['content_title'] = 'Asesmen Medis Pra Anestesi';
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['add_js'] = 'add_qstring(\'ida='.trim($this->request->getGet('ida')).'\');';
		return view($this->vfolder.'asmedis_pra_anestesi_view',$data);
	}

	public function asmedis_pra_induksi() {
		$data['menuid'] = $menuid = 602;
		$data['current'] = $current = 604;
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}
		if(!$this->mapp->have_menu_access(session()->get('levelid'),$current)){
			return redirect()->to(''.base_url('warning/alert/2').'');
		}
		$data['menunav'] = $this->lapp->menu_navigation(192);
		$data['content_title'] = 'Asesmen Medis Pra Induksi ';
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['add_js'] = 'add_qstring(\'ida='.trim($this->request->getGet('ida')).'\');';
		return view($this->vfolder.'asmedis_pra_induksi_view',$data);
	}

	public function simpan_asmedis_prainduksi() {
		$save = $this->mok->save_prainduksi();
		if ($save['status'] === false) {
			return $this->response->setJSON([
				'status'  => 'error',
				'message' => $save['message']
			])->setStatusCode(ResponseInterface::HTTP_INTERNAL_SERVER_ERROR);
		}
		return $this->response->setJSON([
			'status'  => 'success',
			'message' => 'Data berhasil disimpan'
		]);
	}

	public function asmedis_catatan_prainduksi() {
		$data['menuid'] = $menuid = 602;
		$data['current'] = $current = 604;
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}
		if(!$this->mapp->have_menu_access(session()->get('levelid'),$current)){
			return redirect()->to(''.base_url('warning/alert/2').'');
		}
		$data['menunav'] = $this->lapp->menu_navigation(192);
		$data['content_title'] = 'Asesmen Medis Catatan Pra Induksi';
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['add_js'] = 'add_qstring(\'ida='.trim($this->request->getGet('ida')).'\');';
		return view($this->vfolder.'asmedis_catatan_prainduksi_view',$data);
	}

	public function asmedis_pasca_anestesi() {
		$data['menuid'] = $menuid = 602;
		$data['current'] = $current = 604;
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}
		if(!$this->mapp->have_menu_access(session()->get('levelid'),$current)){
			return redirect()->to(''.base_url('warning/alert/2').'');
		}
		$data['menunav'] = $this->lapp->menu_navigation(192);
		$data['content_title'] = 'Asesmen Medis Pasca Anestesi';
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['add_js'] = 'add_qstring(\'ida='.trim($this->request->getGet('ida')).'\');';
		return view($this->vfolder.'asmedis_pasca_anestesi_view',$data);
	}

	public function asmedis_pasca_sedasi() {
		$data['menuid'] = $menuid = 602;
		$data['current'] = $current = 604;
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}
		if(!$this->mapp->have_menu_access(session()->get('levelid'),$current)){
			return redirect()->to(''.base_url('warning/alert/2').'');
		}
		$data['menunav'] = $this->lapp->menu_navigation(192);
		$data['content_title'] = 'Asesmen Medis Pasca Sedasi';
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['add_js'] = 'add_qstring(\'ida='.trim($this->request->getGet('ida')).'\');';
		return view($this->vfolder.'asmedis_pasca_sedasi_view',$data);
	}

	public function asmedis_anestesi_lokal() {
		$data['menuid'] = $menuid = 602;
		$data['current'] = $current = 604;
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}
		if(!$this->mapp->have_menu_access(session()->get('levelid'),$current)){
			return redirect()->to(''.base_url('warning/alert/2').'');
		}
		$data['menunav'] = $this->lapp->menu_navigation(192);
		$data['content_title'] = 'Asesmen Medis Anestesi Lokal';
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['add_js'] = 'add_qstring(\'ida='.trim($this->request->getGet('ida')).'\');';
		return view($this->vfolder.'asmedis_anestesi_lokal_view',$data);
	}

	//s: as medis pra sedasi
	public function asmedis_pra_sedasi() {
		$data['menuid'] = $menuid = 602;
		$data['current'] = $current = 604;
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}
		if(!$this->mapp->have_menu_access(session()->get('levelid'),$current)){
			return redirect()->to(''.base_url('warning/alert/2').'');
		}
		$data['menunav'] = $this->lapp->menu_navigation(192);
		$data['content_title'] = 'Asesmen Medis Pra Sedasi';
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['add_js'] = 'add_qstring(\'ida='.trim($this->request->getGet('ida')).'\');';
		return view($this->vfolder.'asmedis_pra_sedasi_view',$data);
	}

	public function save_asmedis_prasedasi() {
		if ($this->request->getPost('save')) {
		
		  include APPPATH.'Views/okrajal/forms/inc.post_asmedis_prasedasi.php';
	
		session()->setFlashdata('message', 'Simpan Data Sukses');
		return redirect()->to(base_url('kamaroperasi/asmedis_pra_sedasi?ida='.$this->request->getPost('txtida').''));
		
	 	}
	}

	public function print_asmedis_prasedasi() {
		$data = [];
		return view($this->vfolder.'prints/print_asmedis_prasedasi.php');
	}
	//e: as medis pra sedasi

	public function asmedis_pemantauan_sedasi() {
		$data['menuid'] = $menuid = 602;
		$data['current'] = $current = 604;
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}
		if(!$this->mapp->have_menu_access(session()->get('levelid'),$current)){
			return redirect()->to(''.base_url('warning/alert/2').'');
		}
		$data['menunav'] = $this->lapp->menu_navigation(192);
		$data['content_title'] = 'Asesmen Medis Pemantauan Sedasi';
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['add_js'] = 'add_qstring(\'ida='.trim($this->request->getGet('ida')).'\');';
		return view($this->vfolder.'asmedis_pemantauan_sedasi_view',$data);
	}

	public function asmedis_pemantauan_anestesi() {
		$data['menuid'] = $menuid = 602;
		$data['current'] = $current = 604;
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}
		if(!$this->mapp->have_menu_access(session()->get('levelid'),$current)){
			return redirect()->to(''.base_url('warning/alert/2').'');
		}
		$data['menunav'] = $this->lapp->menu_navigation(192);
		$data['content_title'] = 'Asesmen Medis Pemantauan Anestesi';
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['add_js'] = 'add_qstring(\'ida='.trim($this->request->getGet('ida')).'\');';
		return view($this->vfolder.'asmedis_pemantauan_anestesi_view',$data);
	}

	public function asmedis_laporan_operasi() {
		$data['menuid'] = $menuid = 602;
		$data['current'] = $current = 604;
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}
		if(!$this->mapp->have_menu_access(session()->get('levelid'),$current)){
			return redirect()->to(''.base_url('warning/alert/2').'');
		}
		$data['menunav'] = $this->lapp->menu_navigation(192);
		$data['content_title'] = 'Laporan Operasi';
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['add_js'] = 'add_qstring(\'ida='.trim($this->request->getGet('ida')).'\');';
		return view($this->vfolder.'asmedis_laporan_operasi_view',$data);
	}

	public function save_laporan_operasi() {
		if ($this->request->getPost('save')) {
			include (APPPATH.'Views/okrajal/forms/inc.post_laporan_operasi.php');
			session()->setFlashdata('message', 'Simpan Data Sukses');
			return redirect()->to(base_url('kamaroperasi/asmedis_laporan_operasi?ida='.$this->request->getPost('txtida').''));	
		}
	}

	public function print_laporan_operasi() {
		$data['add_js'] = '';
		return view($this->vfolder.'prints/print_laporan_operasi',$data);
	}

	public function eresep() {
		$data['menuid'] = $menuid = 602;
		$data['current'] = $current = 604;
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}
		if(!$this->mapp->have_menu_access(session()->get('levelid'),$current)){
			return redirect()->to(''.base_url('warning/alert/2').'');
		}
		$data['menunav'] = $this->lapp->menu_navigation(192);
		$data['content_title'] = 'E-Resep';
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['add_js'] = 'add_qstring(\'ida='.trim($this->request->getGet('ida')).'\');';
		return view($this->vfolder.'eresep_view',$data);
	}

	public function save_eresep() {
		if ($this->request->getPost('save')) {
			$fpost =$this->request->getPost();
			$id 	= $fpost['txtID'];
			$khash = @$fpost['txtkhash'];
			$idxdaftar = @$fpost['txtidxdaftar'];
			$idxpasien = @$fpost['txtidxpasien'];
			
			$jumlah_item_3 =$this->request->getPost('jumlah_item_3');
			$jumlah_item_4 =$this->request->getPost('jumlah_item_4');
	
			$jumlah3 = $jumlah_item_3+1;
			$jumlah4 = $jumlah_item_4+1;

			$this->db->transBegin();
		try{
			if (trim($this->request->getPost('txtmod'))=='') {
				$qnr = $this->db->query("select DISTINCT KHASH from t_terapi_obat WHERE IDXPASIEN = '".$idxpasien."'  AND IDXDAFTAR = '".$idxdaftar."' AND JENIS_RAWAT='".@$fpost['txtjenis_layanan']."' 
				UNION 
				select DISTINCT KHASH from t_terapi_obat_racikan WHERE IDXPASIEN = '".$idxpasien."'   AND IDXDAFTAR = '".$idxdaftar."' AND JENIS_RAWAT='".@$fpost['txtjenis_layanan']."'");
				$tnr = $qnr->getNumRows();
				$rnr = $qnr->getResultArray();
				//echo $rnr[0]['khash_count'];
				$seq = 0;
				if ($tnr > 0 ) {
					$seq = $tnr+1;
					$noresep =  $idxdaftar.'RI'.$seq;
					// echo $noresep;
					// exit();
				} else {
					$noresep = $idxdaftar.'RI1';
				}
				include (APPPATH."Views/rajal/forms/inc.post_insert_obat_eresep_new.php");	
						
			} else {
				$noresep = $fpost['txtnoresep'];
				include (APPPATH."Views/rajal/forms/inc.post_update_obat_eresep_new.php");
			} 

		$this->db->transCommit();
		} catch(\Exception $e){
			$this->db->transRollback();
			return $e->getMessage();
		}

			session()->setFlashdata('message', 'Simpan Data Sukses');
			return redirect()->to(base_url('kamaroperasi/eresep?ida='.$this->request->getPost('txtida').''));	
		}	
	}
	//e : dokter

	//s: keperawatan
	public function transfer_pasien() {
		$data['menuid'] = $menuid = 602;
		$data['current'] = $current = 619;
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}
		if(!$this->mapp->have_menu_access(session()->get('levelid'),$current)){
			return redirect()->to(''.base_url('warning/alert/2').'');
		}
		$data['menunav'] = $this->lapp->menu_navigation(192);
		$data['content_title'] = 'Transfer Pasien';
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['add_js'] = 'add_qstring(\'ida='.trim($this->request->getGet('ida')).'\');';
		return view($this->vfolder.'transfer_pasien_view',$data);
	}

	public function save_transfer_ranap() {
		if ($this->request->getPost('save')) {
			include (APPPATH."Views/ranap/forms/inc.post_transfer_ranap.php");		
			session()->setFlashdata('message', 'Simpan Data Sukses');
			return redirect()->to(base_url('kamaroperasi/transfer_pasien?ida='.$this->request->getPost('txtida').''));
		 }
	}

	
	public function cppt() {
		$data['menuid'] = $menuid =602;
		$data['current'] = $current = 604;
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}
		if(!$this->mapp->have_menu_access(session()->get('levelid'),$current)){
			return redirect()->to(''.base_url('warning/alert/2').'');
		}
		$data['menunav'] = $this->lapp->menu_navigation(192);
		$data['content_title'] = 'Catatan Perkembangan Pasien Terintegrasi';
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['add_js'] = 'add_qstring(\'ida='.trim($this->request->getGet('ida')).'\');';
		return view($this->vfolder.'cppt_view',$data);
	}
		public function save_cppt() {
		if ($this->request->getPost('save')) {
			include (APPPATH."Views/ranap/forms/inc.post_cppt.php");
		session()->setFlashdata('message', 'Simpan Data Sukses');
		return redirect()->to(base_url('kamaroperasi/cppt?ida='.$this->request->getPost('txtida').''));	
		}
	}
	
		public function verifikasi_cppt_cek() {
		$data['add_js'] = '';
		$data['content_title'] ='Verikasi CPPT';
		return view(''.$this->vfolder.'verifikasicppt_prosescek_view',$data);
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
		  return redirect()->to(base_url('kamaroperasi/cppt?ida='.$this->request->getPost('txtida').''));	
		
		}
		}
 //e: keperawatan

	//s: order penunjang
	public function orderpenunjang() {
		return redirect()->to(base_url('kamaroperasi/orderlab'));
	}

	public function orderlab() {
		$data['menuid'] = $menuid = 602;
		$data['current'] = $current = 622;
		if(!$this->mapp->have_menu_access(session()->get('levelid'),$current)){
			return redirect()->to(''.base_url('warning/alert/2').'');
		}
		$data['menunav'] = $this->lapp->menu_navigation(192);
		$data['content_title'] = 'Permintaan Lab';
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['add_js'] = 'add_qstring(\'ida='.trim($this->request->getGet('ida')).'\');';
		return view($this->vfolder.'orderlab_view',$data);
	}

	public function save_order_lab() {
		if ($this->request->getPost('save')) {
			$this->mpenunjang->order_lab_insert();
			session()->setFlashdata('message', 'Simpan Data Sukses');
			return redirect()->to(base_url('kamaroperasi/orderlab?idx='.$this->request->getPost('txtidxdaftar').'&idp='.$this->request->getPost('txtidxpasien').''));
		}	
	}

	public function order_lab_print() {
		$data = array();
		return view('rajal/prints/print_orderlab',$data);
	}

	public function order_lab_del() {
		$id = trim($this->request->getPost('kode'));
		$this->mpenunjang->order_lab_del($id);
	}

	//e: order lab

	public function orderpa_sito() {
		$data['menuid'] = $menuid = 602;
		$data['current'] = $current = 622;
		if(!$this->mapp->have_menu_access(session()->get('levelid'),$current)){
			return redirect()->to(''.base_url('warning/alert/2').'');
		}
		$data['menunav'] = $this->lapp->menu_navigation(192);
		$data['content_title'] = 'Order PA ( Sitologi ) ';
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['add_js'] = 'add_qstring(\'ida='.trim($this->request->getGet('ida')).'\');';
		return view($this->vfolder.'orderpa_sito_view',$data);
	}

	public function save_order_sito() {
		if ($this->request->getPost('save')) {
			$this->mpenunjang->orderpa_sito_insert();
			session()->setFlashdata('message', 'Simpan Data Sukses');
			return redirect()->to(base_url('kamaroperasi/orderpa_sitologi?ida'.$this->request->getPost('txtida').''));
		}	
	}

	public function orderpa_sito_print() {
		$data = array();
		return view($this->vfolder.'prints/print_pa_sito',$data);
	}

	public function orderpa_sito_del() {
		$id = trim($this->request->getPost('kode'));
		$this->mpenunjang->orderpa_sito_del($id);
	}
	//e: order pa sitologi

	public function orderpa_histo() {
		$data['menuid'] = $menuid = 602;
		$data['current'] = $current = 622;
		if(!$this->mapp->have_menu_access(session()->get('levelid'),$current)){
			return redirect()->to(''.base_url('warning/alert/2').'');
		}
		$data['menunav'] = $this->lapp->menu_navigation(192);
		$data['content_title'] = 'Order PA Histopatologi';
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['add_js'] = 'add_qstring(\'ida='.trim($this->request->getGet('ida')).'\');';
		return view($this->vfolder.'orderpa_histo_view',$data);
	}

	public function save_order_histo() {
		if ($this->request->getPost('save')) {
			$this->mpenunjang->orderpa_histo_insert();
			session()->setFlashdata('message', 'Simpan Data Sukses');
			return redirect()->to(base_url('kamaroperasi/orderpa_histo?ida'.$this->request->getPost('txtida').''));
		}	
	}

	public function orderpa_histo_print() {
		$data = array();
		return view($this->vfolder.'prints/print_pa_histo',$data);
	}

	public function orderpa_histo_del() {
		$id = trim($this->request->getPost('kode'));
		$this->mpenunjang->orderpa_histo_del($id);
	}
	//e: order pa histo

	public function orderrad() {
		$data['menuid'] = $menuid = 602;
		$data['current'] = $current = 622;
		if(!$this->mapp->have_menu_access(session()->get('levelid'),$current)){
			return redirect()->to(''.base_url('warning/alert/2').'');
		}
		$data['menunav'] = $this->lapp->menu_navigation(192);
		$data['content_title'] = 'Permintaan Radiologi';
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['add_js'] = 'add_qstring(\'ida='.trim($this->request->getGet('ida')).'\');';
		return view($this->vfolder.'orderrad_view',$data);
	}

	public function save_order_rad() {
		if ($this->request->getPost('save')) {
			$this->mpenunjang->orderrad_insert();
			session()->setFlashdata('message', 'Simpan Data Sukses');
			return redirect()->to(base_url('kamaroperasi/orderrad?ida='.$this->request->getPost('txtida').''));
		}	
	}

	public function orderrad_print() {
		$data = array();
		return view('ranap/prints/print_rad',$data);
	}

	public function order_rad_del() {
		$id = trim($this->request->getPost('kode'));
		$this->mpenunjang->order_rad_del($id);
	}
	
	//s: order penunjang lainnya
	public function penunjang_lainnya() {
		$data['menuid'] = $menuid = 602;
		$data['current'] = $current = 629;
		if(!$this->mapp->have_menu_access(session()->get('levelid'),$current)){
			return redirect()->to(''.base_url('warning/alert/2').'');
		}
		if(!$this->mapp->have_menu_access(session()->get('levelid'),$current)){
			return redirect()->to(''.base_url('warning/alert/2').'');
		}
		$data['menunav'] = $this->lapp->menu_navigation(192);
		$data['content_title'] = 'Penunjang Lainnya';
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['add_js'] = 'add_qstring(\'ida='.trim($this->request->getGet('ida')).'\');';
		return view($this->vfolder.'penunjang_lainnya_view',$data);
	}

	public function save_penunjang_lainnya() {
		if ($this->request->getPost('save')) {
				$id = trim($this->request->getPost('txtID'));
				if ($id != '') {
					$this->mpenunjang->penunjang_lainnya_upd($id);
				} else {
					$this->mpenunjang->penunjang_lainnya_insert();
					
				}
					
			session()->setFlashdata('message', 'Simpan Data Sukses');
			return redirect()->to(base_url('kamaroperasi/penunjang_lainnya?idx='.$this->request->getPost('txtidxdaftar').'&idp='.$this->request->getPost('txtidxpasien').''));
		}	
	}

	public function penunjang_lainnya_del() {
		//$data = array();
		$id = enc_dec(2, $this->request->getPost('kode'));
		$this->mpenunjang->penunjang_lainnya_del($id);
	}
	//e: order penunjang lainnya
	//e: order penunjang

	
	//s: Surat Persetujuan Tindakan
	public function srtpersetujuantindakan() {
		return redirect()->to(base_url('kamaroperasi/setuju_tindakan_dokter'));
	}

	public function setuju_tindakan_dokter() {
		$data['menuid'] = $menuid = 602;
		$data['current'] = 95;
		$data['menunav'] = $this->lapp->menu_navigation(192);
		$data['content_title'] = 'Surat Persetujuan Tindakan Dokter';
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['add_js'] = '';
		return view($this->vfolder.'setuju_tindakan_view',$data);
	}

	public function setuju_anastesi_lokal() {
		$data['menuid'] = $menuid = 602;
		$data['current'] = $current = 95;
		if(!$this->mapp->have_menu_access(session()->get('levelid'),$current)){
			return redirect()->to(''.base_url('warning/alert/2').'');
		}
		$data['menunav'] = $this->lapp->menu_navigation(192);
		$data['content_title'] = 'Surat Persetujuan Anastesi Lokal';
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['add_js'] = 'add_qstring(\'ida='.trim($this->request->getGet('ida')).'\');';
		return view($this->vfolder.'setuju_anastesi_lokal_view',$data);
	}

	public function setuju_anastesi_regional() {
		$data['menuid'] = $menuid = 602;
		$data['current'] = $current = 95;
		if(!$this->mapp->have_menu_access(session()->get('levelid'),$current)){
			return redirect()->to(''.base_url('warning/alert/2').'');
		}
		$data['menunav'] = $this->lapp->menu_navigation(192);
		$data['content_title'] = 'Surat Persetujuan Anastesi Regional';
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['add_js'] = 'add_qstring(\'ida='.trim($this->request->getGet('ida')).'\');';
		return view($this->vfolder.'setuju_anastesi_regional_view',$data);
	}

	public function setuju_anastesi_general() {
		$data['menuid'] = $menuid = 602;
		$data['current'] = $current = 95;
		if(!$this->mapp->have_menu_access(session()->get('levelid'),$current)){
			return redirect()->to(''.base_url('warning/alert/2').'');
		}
		$data['menunav'] = $this->lapp->menu_navigation(192);
		$data['content_title'] = 'Surat Persetujuan Anastesi General';
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['add_js'] = 'add_qstring(\'ida='.trim($this->request->getGet('ida')).'\');';
		return view($this->vfolder.'setuju_anastesi_general_view',$data);
	}

	public function setuju_sedasi() {
		$data['menuid'] = $menuid = 602;
		$data['current'] = $current = 95;
		if(!$this->mapp->have_menu_access(session()->get('levelid'),$current)){
			return redirect()->to(''.base_url('warning/alert/2').'');
		}
		$data['menunav'] = $this->lapp->menu_navigation(192);
		$data['content_title'] = 'Surat Persetujuan Sedasi';
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['add_js'] = 'add_qstring(\'ida='.trim($this->request->getGet('ida')).'\');';
		return view($this->vfolder.'setuju_sedasi_view',$data);
	}

	public function setuju_homecare() {
		$data['menuid'] = $menuid = 602;
		$data['current'] = $current = 95;
		if(!$this->mapp->have_menu_access(session()->get('levelid'),$current)){
			return redirect()->to(''.base_url('warning/alert/2').'');
		}
		$data['menunav'] = $this->lapp->menu_navigation(192);
		$data['content_title'] = 'Surat Persetujuan Homecare';
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['add_js'] = 'add_qstring(\'ida='.trim($this->request->getGet('ida')).'\');';
		return view($this->vfolder.'setuju_homecare_view',$data);
	}
	//e: Surat Persetujuan Tindakan

	//s: Surat Penolakan Tindakan
	public function srtpenolakantindakan() {
		return redirect()->to(base_url('kamaroperasi/tolak_tindakan_dokter'));
	}

	public function tolak_tindakan_dokter() {
		$data['menuid'] = $menuid = 602;
		$data['current'] = $current = 96;
		if(!$this->mapp->have_menu_access(session()->get('levelid'),$current)){
			return redirect()->to(''.base_url('warning/alert/2').'');
		}
		$data['menunav'] = $this->lapp->menu_navigation(192);
		$data['content_title'] = 'Surat Penolakan Tindakan Dokter';
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['add_js'] = 'add_qstring(\'ida='.trim($this->request->getGet('ida')).'\');';
		return view($this->vfolder.'tolak_tindakan_view',$data);
	}

	public function tolak_anastesi_lokal() {
		$data['menuid'] = $menuid = 602;
		$data['current'] = $current = 96;
		if(!$this->mapp->have_menu_access(session()->get('levelid'),$current)){
			return redirect()->to(''.base_url('warning/alert/2').'');
		}
		$data['menunav'] = $this->lapp->menu_navigation(192);
		$data['content_title'] = 'Surat Penolakan Anestesi Lokal';
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['add_js'] = 'add_qstring(\'ida='.trim($this->request->getGet('ida')).'\');';
		return view($this->vfolder.'tolak_anastesi_lokal_view',$data);
	}

	public function tolak_resusitasi() {
		$data['menuid'] = $menuid = 602;
		$data['current'] = $current = 96;
		if(!$this->mapp->have_menu_access(session()->get('levelid'),$current)){
			return redirect()->to(''.base_url('warning/alert/2').'');
		}
		$data['menunav'] = $this->lapp->menu_navigation(192);
		$data['content_title'] = 'Surat Penolakan Resusitasi';
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['add_js'] = 'add_qstring(\'ida='.trim($this->request->getGet('ida')).'\');';
		return view($this->vfolder.'tolak_resusitasi_view',$data);
	}

	public function tolak_anastesi_regional() {
		$data['menuid'] = $menuid = 602;
		$data['current'] = $current = 96;
		if(!$this->mapp->have_menu_access(session()->get('levelid'),$current)){
			return redirect()->to(''.base_url('warning/alert/2').'');
		}
		$data['menunav'] = $this->lapp->menu_navigation(192);
		$data['content_title'] = 'Surat Penolakan Anestesi Regional';
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['add_js'] = 'add_qstring(\'ida='.trim($this->request->getGet('ida')).'\');';
		return view($this->vfolder.'tolak_anastesi_regional_view',$data);
	}

	public function tolak_anastesi_general() {
		$data['menuid'] = $menuid = 602;
		$data['current'] = $current = 96;
		if(!$this->mapp->have_menu_access(session()->get('levelid'),$current)){
			return redirect()->to(''.base_url('warning/alert/2').'');
		}
		$data['menunav'] = $this->lapp->menu_navigation(192);
		$data['content_title'] = 'Surat Penolakan Anestesi General';
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['add_js'] = 'add_qstring(\'ida='.trim($this->request->getGet('ida')).'\');';
		return view($this->vfolder.'tolak_anastesi_general_view',$data);
	}

	public function tolak_sedasi() {
		$data['menuid'] = $menuid = 602;
		$data['current'] = $current = 96;
		if(!$this->mapp->have_menu_access(session()->get('levelid'),$current)){
			return redirect()->to(''.base_url('warning/alert/2').'');
		}
		$data['menunav'] = $this->lapp->menu_navigation(192);
		$data['content_title'] = 'Surat Penolakan Sedasi';
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['add_js'] = 'add_qstring(\'ida='.trim($this->request->getGet('ida')).'\');';
		return view($this->vfolder.'tolak_sedasi_view',$data);
	}

	//e: Surat Penolakan Tindakan

	//s: Surat Keterangan Dokter
	public function srtketdokter() {
		return redirect()->to(base_url('kamaroperasi/tolak_tindakan_dokter'));
	}

	public function skd_sakit() {
	
		$data['menuid'] = $menuid = 602;
		$data['current'] = $current = 97;
		if(!$this->mapp->have_menu_access(session()->get('levelid'),$current)){
			return redirect()->to(''.base_url('warning/alert/2').'');
		}
		$data['menunav'] = $this->lapp->menu_navigation(192);
		$data['content_title'] = 'Surat Sakit';
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['add_js'] = 'add_qstring(\'ida='.trim($this->request->getGet('ida')).'\');';
		return view($this->vfolder.'skd_sakit_view',$data);
	}

	public function skd_sehat() {
		$data['menuid'] = $menuid = 602;
		$data['current'] = $current = 97;
		if(!$this->mapp->have_menu_access(session()->get('levelid'),$current)){
			return redirect()->to(''.base_url('warning/alert/2').'');
		}
		$data['menunav'] = $this->lapp->menu_navigation(192);
		$data['content_title'] = 'Surat Sehat';
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['add_js'] = 'add_qstring(\'ida='.trim($this->request->getGet('ida')).'\');';
		return view($this->vfolder.'skd_sehat_view',$data);
	}

	public function skd_selesai_isolasi() {
		$data['menuid'] = $menuid = 602;
		$data['current'] = $current = 97;
		if(!$this->mapp->have_menu_access(session()->get('levelid'),$current)){
			return redirect()->to(''.base_url('warning/alert/2').'');
		}
		$data['menunav'] = $this->lapp->menu_navigation(192);
		$data['content_title'] = 'Surat Ket. Selesai Isolasi';
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['add_js'] = 'add_qstring(\'ida='.trim($this->request->getGet('ida')).'\');';
		return view($this->vfolder.'skd_selesai_isolasi_view',$data);
	}

	public function skd_ket_kontrol() {
		$data['menuid'] = $menuid = 602;
		$data['current'] = $current = 97;
		if(!$this->mapp->have_menu_access(session()->get('levelid'),$current)){
			return redirect()->to(''.base_url('warning/alert/2').'');
		}
		$data['menunav'] = $this->lapp->menu_navigation(192);
		$data['content_title'] = 'Surat Keterangan Kontrol';
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['add_js'] = 'add_qstring(\'ida='.trim($this->request->getGet('ida')).'\');';
		return view($this->vfolder.'skd_kontrol_view',$data);
	}

	public function skd_penyebab_kematian() {
		$data['menuid'] = $menuid = 602;
		$data['current'] = $current = 97;
		if(!$this->mapp->have_menu_access(session()->get('levelid'),$current)){
			return redirect()->to(''.base_url('warning/alert/2').'');
		}
		$data['menunav'] = $this->lapp->menu_navigation(192);
		$data['content_title'] = 'Surat Penyebab Kematian';
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['add_js'] = 'add_qstring(\'ida='.trim($this->request->getGet('ida')).'\');';
		return view($this->vfolder.'skd_penyebab_kematian_view',$data);
	}
	//e: Surat Keterangan Dokter

	//s: Tindakan Medis
	public function tindakanmedis() {
		return redirect()->to(base_url('kamaroperasi/add_tindakan'));
	}

	public function input_tindakan() {
		$data['menuid'] = $menuid = 602;
		$data['current'] = 626;
		$data['menunav'] = $this->lapp->menu_navigation(192);
		$data['content_title'] = 'Input Tindakan';
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['add_js'] = 'add_qstring(\'ida='.trim($this->request->getGet('ida')).'\');';
		return view($this->vfolder.'input_tindakan',$data);
	}

	public function riwayat_tindakan() {
		$data['menuid'] = $menuid = 602;
		$data['current'] = $current = 626;
		if(!$this->mapp->have_menu_access(session()->get('levelid'),$current)){
			return redirect()->to(''.base_url('warning/alert/2').'');
		}
		$data['menunav'] = $this->lapp->menu_navigation(192);
		$data['content_title'] = 'Riwayat Tindakan Medis';
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['add_js'] = 'add_qstring(\'ida='.trim($this->request->getGet('ida')).'\');';
		return view($this->vfolder.'riwayat_tindakan',$data);
	}
	//e: Tindakan Medis


	public function add_laporan_operasi($idxdaftar,$idxpasien) {
		$data['idxdaftar'] = $idxdaftar;
		$data['idxpasien'] = $idxpasien;
		$data['add_js'] = '';
		return view($this->vfolder.'add_laporan_operasi_view',$data);
	}

	public function save_add_laporan_operasi() {
		if ($this->request->getPost('save')) {
			include (APPPATH.'views/ok/inc.post_laporan_operasi.php');
			session()->setFlashdata('message', 'Simpan Data Sukses');
			return redirect()->to(base_url('kamaroperasi/asmedis_laporan_operasi?idx='.$this->request->getPost('txtidxdaftar').'&idp='.$this->request->getPost('txtidxpasien').''));	
		}
	}

	public function edit_laporan_operasi($idxdaftar,$idxpasien) {
		$data['idxdaftar'] = $idxdaftar;
		$data['idxpasien'] = $idxpasien;
		$data['add_js'] = '';
		return view($this->vfolder.'edit_laporan_operasi_view',$data);
	}

	public function batal_laporan_operasi() {

		$id = enc_dec(2, $this->request->getPost('kode'));
		if ($id!='' && ctype_digit($id)==TRUE) {
			$this->mok->batal_laporan_ok_del($id);
		}
		
	}	
}