<?php
/* controller for Kamar Operasi by irfani@gmail.com on 12 April 2023*/

namespace App\Controllers;
use App\Models\Mdt;
use App\Models\Mok;
use App\Models\Mpenunjang;
use Config\App;

class Okrajal extends SimrsController
{

	protected $db;
	public function __construct()
	{
		$this->db = db_connect();
		$this->mok = new Mok();
		$this->mpenunjang = new Mpenunjang();
		$this->vfolder = 'okrajal/';
	}

	public function index()
	{
		return redirect()->to('/okrajal/listorderok');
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

		$data['content_title'] = 'List Order OK Rajal';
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
		$addwhere = "a.STATUSID IN ('1','2') and (a.JENIS_LAYANAN=2 OR a.JENIS_LAYANAN=3)";

		if ($this->request->getPost()) {
			$lists = $this->mok->get_dt_orderok_rajal($tbl, $column_search, $column_order, $order, $addwhere);
			$data = [];
			$no = $this->request->getPost("start");
			foreach ($lists as $arow) {
				$no++;
				$row = [];
				$isbaru = ($arow->PASIENBARU=='1')?'Baru':'Lama';
				
				$kunjungan_color = ($arow->PASIENBARU=='1')?'bg-secondary':'bg-success';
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
				$row[7] = $arow->nama_poly;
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
				"recordsTotal" => $this->mok->count_all_orderok_rajal($tbl, $addwhere),
				"recordsFiltered" => $this->mok->count_filtered_orderok_rajal($tbl, $column_search, $column_order, $order, $addwhere),
				"data" => $data
			];
			echo json_encode($output);
		}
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
	public function rencanaok_rajal() {
		$menuid = 194;
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		if (!$this->mapp->have_menu_access(session()->get('levelid'), $menuid)) {
			return redirect()->to(base_url('warning/alert/2'));
		}

		$data['content_title'] = 'List Rencana Operasi Rajal';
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
			return redirect()->to(base_url('okrajal/proses_order_ok/'.$fpost['txtID'].''));
		
		}
	} 

	public function pasien_getdata_ok()
	{
		$tbl = "t_operasi a";
		$column_order = ['a.TANGGAL_OP','a.NAMA_TINDAKAN','b.NOMR','b.NAMA','b.ALAMAT','b.TGLLAHIR','d.NAMA','a.NOTT_OK','e.NAMA'];
		$column_search = ['a.TANGGAL_OP','a.NAMA_TINDAKAN','b.NOMR','b.NAMA','b.ALAMAT','b.TGLLAHIR','d.NAMA','a.NOTT_OK','e.NAMA'];
		$order = ['a.IDXDAFTAR' => 'asc'];
		$addwhere = "a.STATUSID IN ('1','2') and (a.JENIS_LAYANAN=2 OR a.JENIS_LAYANAN=3)";

		// if ($this->request->getPost()) {
			$lists = $this->mok->get_dt_ok_rajal($tbl, $column_search, $column_order, $order, $addwhere);
			$data = [];
			$no = $this->request->getPost("start");
			foreach ($lists as $arow) {
				$no++;
				$row = [];
				
				if ($arow->STATUSID=='1') {
					$status =  '<a href="'.base_url().'okrajal/asmedis_laporan_operasi?idx='.$arow->IDXDAFTAR.'&idp='.$arow->IDXPASIEN.'" class="btn btn-sm btn-primary">  Periksa </a> 
					';
				} else if ($arow->STATUSID=='2') {
					$status =  '<a href="'.base_url().'okrajal/asmedis_laporan_operasi?idx='.$arow->IDXDAFTAR.'&idp='.$arow->IDXPASIEN.'" class="btn btn-sm btn-success"> <i class="fa fa-check"></i> Sudah Di Operasi</a>';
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
				$row[7] = $arow->nama_poly;
				$row[8] = $arow->NOTT_OK;
				$row[9] = $this->simrs->get_nama_karyawan($arow->KDDOKTER);
				$row[10] = $arow->carabayar;
				$row[11] = $this->simrs->get_nama_karyawan($arow->CREATED_BY);
				
				$data[] = $row;
			}
			$output = [
				"draw" => $this->request->getPost('draw'),
				"recordsTotal" => $this->mok->count_all_ok_rajal($tbl, $addwhere),
				"recordsFiltered" => $this->mok->count_filtered_ok_rajal($tbl, $column_search, $column_order, $order, $addwhere),
				"data" => $data
			];
			echo json_encode($output);
		// }
	}
	//e:List Rencana Operasi
	
	//s: dokter
	public function dokter() {
		return redirect()->to(base_url('okrajal/asmedis_laporan_operasi'));
	}

	public function asmedis_penandaan_lokasi() {
		$data['menuid'] = $menuid = 601;
		$data['current'] = $current = 630;
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}
		if(!$this->mapp->have_menu_access(session()->get('levelid'),$current)){
			return redirect()->to(''.base_url('warning/alert/2').'');
		}
		$data['menunav'] = $this->lapp->menu_navigation(192);
		$data['content_title'] = 'Form Penandaan Lokasi Operasi';
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['add_js'] = 'add_qstring(\'idx='.trim($this->request->getGet('idx')).'&idp='.trim($this->request->getGet('idp')).'\');';
		return view($this->vfolder.'asmedis_penandaan_lokasi_view',$data);
	}

	//s: asesmen pra sedasi
	public function asmedis_pra_sedasi() {
		$data['menuid'] = $menuid = 601;
		$data['current'] = $current = 630;
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		if (!$this->mapp->have_menu_access(session()->get('levelid'), $menuid)) {
			return redirect()->to(base_url('warning/alert/2'));
		}
		$data['menunav'] = $this->lapp->menu_navigation(192);
		$data['content_title'] = 'Asesmen Medis Pra Sedasi';
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['add_js'] = 'add_qstring(\'idx='.trim($this->request->getGet('idx')).'&idp='.trim($this->request->getGet('idp')).'\');';
		return view($this->vfolder.'asmedis_pra_sedasi_view',$data);
	}

	public function save_asmedis_prasedasi() {
		if ($this->request->getPost('save')) {
		
		  include APPPATH.'Views/okrajal/forms/inc.post_asmedis_prasedasi.php';
	
		session()->setFlashdata('message', 'Simpan Data Sukses');
		return redirect()->to(base_url('okrajal/asmedis_pra_sedasi?idx='.$this->request->getPost('txtidxdaftar').'&idp='.$this->request->getPost('txtidxpasien').''));
		
	 	}
	}

	public function print_asmedis_prasedasi() {
		$data = [];
		return view($this->vfolder.'prints/print_asmedis_prasedasi.php');
	}

	//e: asesmen pra sedasi


	public function asmedis_laporan_operasi() {
		$data['menuid'] = $menuid = 601;
		$data['current'] = $current = 630;
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		if (!$this->mapp->have_menu_access(session()->get('levelid'), $menuid)) {
			return redirect()->to(base_url('warning/alert/2'));
		}
		$data['menunav'] = $this->lapp->menu_navigation(192);
		$data['content_title'] = 'Laporan Operasi';
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['add_js'] = 'add_qstring(\'idx='.trim($this->request->getGet('idx')).'&idp='.trim($this->request->getGet('idp')).'\');';
		return view($this->vfolder.'asmedis_laporan_operasi_view',$data);
	}

	public function save_laporan_operasi() {
		if ($this->request->getPost('save')) {
			include (APPPATH.'Views/okrajal/forms/inc.post_laporan_operasi.php');
			session()->setFlashdata('message', 'Simpan Data Sukses');
			return redirect()->to(base_url('okrajal/asmedis_laporan_operasi?idx='.$this->request->getPost('txtidxdaftar').'&idp='.$this->request->getPost('txtidxpasien').''));	
		}
	}
	
	public function add_laporan_operasi($idxdaftar,$idxpasien) {
		$data['content_title'] = 'Add Laporan Operasi';
		$data['idxdaftar'] = $idxdaftar;
		$data['idxpasien'] = $idxpasien;
		$data['mod_edit'] = '0';
		$data['add_js'] = '';
		return view($this->vfolder.'add_laporan_operasi_view',$data);
	}

	public function save_add_laporan_operasi() {
		if ($this->request->getPost('save')) {
			include (APPPATH.'Views/okrajal/forms/inc.post_laporan_operasi.php');
			session()->setFlashdata('message', 'Simpan Data Sukses');
			if ($this->request->getPost('txtmod_edit')=='1') {
				return redirect()->to(base_url('okrajal/edit_laporan_operasi/'.$this->request->getPost('txtidxdaftar').'/'.$this->request->getPost('txtidxpasien').'?id='.enc_dec(1, $this->request->getPost('txtID')).''));	
			} else {
				return redirect()->to(base_url('okrajal/add_laporan_operasi/'.$this->request->getPost('txtidxdaftar').'/'.$this->request->getPost('txtidxpasien').''));
			}
		
		}
	}

	public function edit_laporan_operasi($idxdaftar,$idxpasien) {
		$data['content_title'] = 'Edit Laporan Operasi';
		$data['idxdaftar'] = $idxdaftar;
		$data['idxpasien'] = $idxpasien;
		$data['mod_edit'] = '1';
		$data['add_js'] = '';
		return view($this->vfolder.'edit_laporan_operasi_view',$data);
	}

	public function batal_laporan_operasi() {

		$id = enc_dec(2, $this->request->getPost('kode'));
		if ($id!='' && ctype_digit($id)==TRUE) {
			$this->mok->batal_laporan_ok_del($id);
		}
		
	}	

	public function print_laporan_operasi() {
		$data['add_js'] = '';
		return view($this->vfolder.'prints/print_laporan_operasi',$data);
	}

	public function eresep() {
		$data['menuid'] = $menuid = 601;
		$data['current'] = $current = 630;
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		if(!$this->mapp->have_menu_access(session()->get('levelid'),$current)){
			return redirect()->to(''.base_url('warning/alert/2').'');
		}
		$data['menunav'] = $this->lapp->menu_navigation(192);
		$data['content_title'] = 'E-Resep';
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['add_js'] = 'add_qstring(\'idx='.trim($this->request->getGet('idx')).'&idp='.trim($this->request->getGet('idp')).'\');';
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
					$noresep =  $idxdaftar.'RJ'.$seq;
					// echo $noresep;
					// exit();
				} else {
					$noresep = $idxdaftar.'RJ1';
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
			return redirect()->to(base_url('okrajal/eresep?idx='.$this->request->getPost('txtidxdaftar').'&idp='.$this->request->getPost('txtidxpasien').'&baru='.$this->request->getPost('baru').''));	
		}	
	}
	//e: dokter


	//s: Tindakan Medis
	public function tindakanmedis() {
		return redirect()->to(base_url('okrajal/input_tindakan'));
	}

	public function input_tindakan() {
		$data['menuid'] = $menuid = 601;
		$data['current'] = $current = 633;
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		if (!$this->mapp->have_menu_access(session()->get('levelid'), $menuid)) {
			return redirect()->to(base_url('warning/alert/2'));
		}
		$data['menunav'] = $this->lapp->menu_navigation(192);
		$data['content_title'] = 'Input Tindakan';
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['add_js'] = 'add_qstring(\'idx='.trim($this->request->getGet('idx')).'&idp='.trim($this->request->getGet('idp')).'\');';
		return view($this->vfolder.'input_tindakan',$data);
	}

	public function riwayat_tindakan() {
		$data['menuid'] = $menuid = 601;
		$data['current'] = $current = 633;
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		if (!$this->mapp->have_menu_access(session()->get('levelid'), $menuid)) {
			return redirect()->to(base_url('warning/alert/2'));
		}
		
		$data['menunav'] = $this->lapp->menu_navigation(192);
		$data['content_title'] = 'Riwayat Tindakan Medis';
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['add_js'] = 'add_qstring(\'idx='.trim($this->request->getGet('idx')).'&idp='.trim($this->request->getGet('idp')).'\');';
		return view($this->vfolder.'riwayat_tindakan',$data);
	}
	//e: Tindakan Medis

	//s: upload dokumen
	public function penunjang_lainnya() {
	
		$data['menuid'] = $menuid = 601;
		$data['current'] = $current =636;
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		if (!$this->mapp->have_menu_access(session()->get('levelid'), $current)) {
			return redirect()->to(base_url('warning/alert/2'));
		}

		$data['content_title'] = 'Upload Penunjang Lainnya';
		$data['menunav'] =  $this->lapp->menu_navigation(192);
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['main_content'] = '';
		$get_baru =  ($this->request->getGet('baru') OR trim($this->request->getGet('baru'))!='')?$this->request->getGet('baru'):'0';
		$data['add_js'] = 'add_qstring(\'idx='.trim($this->request->getGet('idx')).'&idp='.trim($this->request->getGet('idp')).'&baru='.trim($get_baru).'\');';
		
		return view($this->vfolder.'penunjang_lainnya_view', $data);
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
			return redirect()->to(base_url('okrajal/penunjang_lainnya?idx='.$this->request->getPost('txtidxdaftar').'&idp='.$this->request->getPost('txtidxpasien').''));
		}	
	}

	public function penunjang_lainnya_del() {
		//$data = array();
		$id = enc_dec(2, $this->request->getPost('kode'));
		$this->mpenunjang->penunjang_lainnya_del($id);
	}
// e: upload dokumen


}	

	