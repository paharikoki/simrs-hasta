<?php
/* controller for Laporan by irfani@gmail.com on 19 Juli 2021*/

namespace App\Controllers;
use App\Models\Mapp;
use App\Models\Mlap;
use App\Models\Mranap;
use App\Models\Mdt;
use App\Libraries\Lsimrs;
use CodeIgniter\Debug\Toolbar\Collectors\Views;
class Laporan extends SimrsController
{

	protected $db;
	public function __construct()
	{
		$this->db = db_connect();
		$this->mapp = new Mapp();
		$this->mranap = new Mranap();
		$this->mlap = new Mlap();
		$this->simrs = new Lsimrs();
		$this->vfolder ='laporan/';
	}

	public function index()
	{
		return redirect()->to('/laporan/pengunjungrs');
	}

	public function laporanrawatjalan()
	{
		return redirect()->to('/laporan/pengunjungrs');
	}

	//s : Pengunjung RS
	public function pengunjungrs() {
		$menuid = 203;
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		if (!$this->mapp->have_menu_access(session()->get('levelid'), $menuid)) {
			return redirect()->to(base_url('warning/alert/2'));
		}

		$data['content_title'] = 'Pengunjung RS';
		$data['menunav'] =  $this->lapp->menu_navigation(120);
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['main_content'] = '';
		$data['add_js'] = '';
		
		return view($this->vfolder.'pengunjungrs_view', $data);
	}

	public function pengunjungrs_getdata() {
		$this->mdt = new Mlap();
		$tbl = "t_pendaftaran a";
		$column_order = [null,'a.JAMREG','b.NAMA','b.NOMR','c.NAMA','a.PASIENBARU','d.NAMA','a.KDRUJUK','b.JENISKELAMIN','b.AGAMA','b.STATUS_KAWIN','b.PENDIDIKAN','b.PEKERJAAN'];
		$column_search = ['a.JAMREG','b.NAMA','b.NOMR','c.NAMA','a.PASIENBARU','d.NAMA','a.KDRUJUK','b.JENISKELAMIN','b.AGAMA','b.STATUS_KAWIN','b.PENDIDIKAN','b.PEKERJAAN'];
		$order = ['a.JAMREG' => 'DESC'];
		$addwhere = ['a.STATUS_KELUAR!='=>'11'];
		if ($this->request->getPost()) { 
			$lists = $this->mdt->get_dt_pengunjung($tbl, $column_search, $column_order, $order, $addwhere);
			$data = [];
			$no = $this->request->getPost("start");
		
			foreach ($lists as $arow) {
				$no++;
				$row = [];
				
				$baru = ($arow->PASIENBARU==1)?'Baru':'Lama';
				$row[0] = $no;
				$row[1] = dateformatindo($arow->JAMREG,92);
				$row[2] = html_decode($arow->namapx);
				$row[3] = $arow->NOMR;
				$row[4] = $arow->nama_klinik;
				$row[5] = $baru;
				$row[6] = $arow->carabayar;
				$row[7] =  get_jenis_rujukan($arow->KDRUJUK);
				$row[8] =  $arow->JENISKELAMIN;
				$row[9] = get_agama($arow->AGAMA);
				$row[10] = get_status_kawin($arow->STATUS_KAWIN);
				$row[11] = $arow->namapendidikan;
				$row[12] = $arow->namapekerjaan;
				$row[13] = $arow->NAMAKELURAHAN;
				$row[14] = $arow->NAMAKECAMATAN;
				$row[15] = $arow->NAMAKOTA;
				$row[16] = $arow->NAMAPROVINSI;
				$row[17] = $this->simrs->get_nama_karyawan($arow->CREATED_BY);
				$data[] = $row;
			}
			$output = [
				"draw" => $this->request->getPost('draw'),
				"recordsTotal" => $this->mdt->count_all_pengunjung($tbl, $addwhere),
				"recordsFiltered" => $this->mdt->count_filtered_pengunjung($tbl, $column_search, $column_order, $order, $addwhere),
				"data" => $data
			];
			echo json_encode($output);
		} 
	}

	//e: Pengunjung RS

	//s : Kunjungan RS
	public function kunjunganrs() {
		$menuid = 204;
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		if (!$this->mapp->have_menu_access(session()->get('levelid'), $menuid)) {
			return redirect()->to(base_url('warning/alert/2'));
		}

		$data['content_title'] = 'Kunjungan RS';
		$data['menunav'] =  $this->lapp->menu_navigation(120);
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['main_content'] = '';
		$data['add_js'] = '';
		
		return view($this->vfolder.'kunjunganrs_view', $data);
	}

	public function kunjunganrs_getdata() {
		$this->mdt = new Mlap();
		$tbl = "t_diagnosadanterapi a";
		$column_order = [null,'b.JAMREG','c.NAMA','c.NOMR','c.TGLLAHIR','b.UMUR','c.ALAMAT','d.NAMA','c.JENISKELAMIN'];
		$column_search = ['b.JAMREG','c.NAMA','c.NOMR','c.TGLLAHIR','b.UMUR','c.ALAMAT','d.NAMA','c.JENISKELAMIN'];
		$order = ['b.JAMREG' => 'DESC'];
		$addwhere = ['b.STATUS_KELUAR!='=>'11','a.DPJP!=0'];
		// if ($this->request->getPost()) { 
			$lists = $this->mdt->get_dt_kunjungan($tbl, $column_search, $column_order, $order, $addwhere);
			$data = [];
			$no = $this->request->getPost("start");
		
			foreach ($lists as $arow) {
				$no++;
				$row = [];
				if (@$arow->id_diagnosis!='') {						
					$id_diagnosis = "'".str_replace("#","','",@$arow->id_diagnosis)."'";	
						
					$sql_askep	= $this->db->query("select GROUP_CONCAT(NAMA_DIAGNOSIS SEPARATOR ', ') as nama_diagnosis from askep_diagnosis where KODE IN (".$id_diagnosis.")");	
					$raskep = 	$sql_askep->getResultArray();
					$askep_diagnosis = @$raskep[0]['nama_diagnosis']; 
				} else {
					$askep_diagnosis = '';
				}

				$diagnosa_medis = ''; 
				if ($arow->DIAGNOSA_MEDIS2!='') {
					$diagnosa_medis = $arow->DIAGNOSA_MEDIS.',<br>'.$arow->DIAGNOSA_MEDIS2;
				} else {
					$diagnosa_medis = $arow->DIAGNOSA_MEDIS; 
				}

				$baru = ($arow->PASIENBARU==1)?'Baru':'Lama';
				$row[0] = $no;
				$row[1] = dateformatindo($arow->JAMREG,92);
				$row[2] = html_decode($arow->namapx);
				$row[3] = $arow->NOMR;
				$row[4] = dateformatindo($arow->TGLLAHIR,71);
				$row[5] = $arow->UMUR;
				$row[6] = $arow->ALAMAT;
				$row[7] =  $arow->nama_klinik;
				$row[8] =  $baru;
				$row[9] =  $arow->carabayar;
				$row[10] = $arow->JENISKELAMIN;
				$row[11] = $diagnosa_medis;
				$row[12] = $askep_diagnosis;
				$row[13] =  $arow->statuskeluar;
				$row[14] =  $arow->NAMADOKTER;
				$row[15] =  $this->simrs->get_nama_karyawan($arow->created_by);
				$data[] = $row;
			}
			$output = [
				"draw" => $this->request->getPost('draw'),
				"recordsTotal" => $this->mdt->count_all_kunjungan($tbl, $addwhere),
				"recordsFiltered" => $this->mdt->count_filtered_kunjungan($tbl, $column_search, $column_order, $order, $addwhere),
				"data" => $data
			];
			echo json_encode($output);
		// } 
	}

	//e: Kunjungan RS

	//s : Diagnosa dan tindakan pasien
	public function diagnosatindakanpasien() {
		$menuid = 246;
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		if (!$this->mapp->have_menu_access(session()->get('levelid'), $menuid)) {
			return redirect()->to(base_url('warning/alert/2'));
		}

		$data['content_title'] = 'Diagnosa & Tindakan Pasien';
		$data['menunav'] =  $this->lapp->menu_navigation(120);
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['main_content'] = '';
		$data['add_js'] = '';
		
		return view($this->vfolder.'diagnosatindakan_view', $data);
	}

	public function diagnosatindakan_getdata() {
		$this->mdt = new Mlap();
		$tbl = "t_diagnosadanterapi a";
		$column_order = [null,'b.JAMREG','c.NAMA','c.NOMR','c.TGLLAHIR','b.UMUR','c.ALAMAT','d.NAMA','c.JENISKELAMIN'];
		$column_search = ['b.JAMREG','c.NAMA','c.NOMR','c.TGLLAHIR','b.UMUR','c.ALAMAT','d.NAMA','c.JENISKELAMIN'];
		$order = ['b.JAMREG' => 'DESC'];
		$addwhere = ['b.STATUS_KELUAR!='=>'11','a.DPJP!=0'];
		if ($this->request->getPost()) { 
			$lists = $this->mdt->get_dt_diagnosatindakan($tbl, $column_search, $column_order, $order, $addwhere);
			$data = [];
			$no = $this->request->getPost("start");
		
			foreach ($lists as $arow) {
				$no++;
				$row = [];
			
				$diagnosa_medis = (trim($arow->DIAGNOSA_MEDIS)=='')?'':trim($arow->DIAGNOSA_MEDIS);
				$diagnosa_medis2 = (trim($arow->DIAGNOSA_MEDIS2)=='')?'':trim($arow->DIAGNOSA_MEDIS2);
				$diagnosa_medis3 = (trim($arow->DIAGNOSA_MEDIS3)=='')?'':trim($arow->DIAGNOSA_MEDIS3);
				$diagnosa_medis4 = (trim($arow->DIAGNOSA_MEDIS2)=='')?'':trim($arow->DIAGNOSA_MEDIS4);
				$diagnosa_medis5 = (trim($arow->DIAGNOSA_MEDIS2)=='')?'':trim($arow->DIAGNOSA_MEDIS5);	

				$prosedur1 = (trim($arow->NAMA_ICD9)=='')?'':trim($arow->NAMA_ICD9);
				$prosedur2= (trim($arow->NAMA_ICD92)=='')?'':trim($arow->NAMA_ICD92);
				$prosedur3= (trim($arow->NAMA_ICD93)=='')?'':trim($arow->NAMA_ICD93);
				$prosedur4= (trim($arow->NAMA_ICD94)=='')?'':trim($arow->NAMA_ICD94);
				$prosedur5= (trim($arow->NAMA_ICD95)=='')?'':trim($arow->NAMA_ICD95);

				$baru = ($arow->PASIENBARU==1)?'Baru':'Lama';
				$row[0] = $no;
				$row[1] = dateformatindo($arow->JAMREG,92);
				$row[2] = html_decode($arow->namapx);
				$row[3] = $arow->NOMR;
				$row[4] = dateformatindo($arow->TGLLAHIR,71);
				$row[5] =  $arow->nama_klinik;
				$row[6] =  $arow->NAMADOKTER;
				$row[7] =  $arow->statuskeluar;
				$row[8] = $diagnosa_medis;
				$row[9] = $diagnosa_medis2;
				$row[10] =  $diagnosa_medis3;
				$row[11] =  $diagnosa_medis4;
				$row[12] =  $diagnosa_medis5;
				$row[13] =  $prosedur1;
				$row[14] =  $prosedur2;
				$row[15] =  $prosedur3;
				$row[16] =  $prosedur4;
				$row[17] =  $prosedur5;
				$data[] = $row;
			}
			$output = [
				"draw" => $this->request->getPost('draw'),
				"recordsTotal" => $this->mdt->count_all_diagnosatindakan($tbl, $addwhere),
				"recordsFiltered" => $this->mdt->count_filtered_diagnosatindakan($tbl, $column_search, $column_order, $order, $addwhere),
				"data" => $data
			];
			echo json_encode($output);
		} 
	}
	//e: Diagnosa dan tindakan pasien

	//s : Lap Kegiatan dan Layanan
	public function kegiatanlayanan() {
		$menuid = 249;
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		if (!$this->mapp->have_menu_access(session()->get('levelid'), $menuid)) {
			return redirect()->to(base_url('warning/alert/2'));
		}

		$data['content_title'] = 'Lap Kegiatan & Layanan';
		$data['menunav'] =  $this->lapp->menu_navigation(120);
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['main_content'] = '';
		$data['add_js'] = '';
		
		return view($this->vfolder.'kegiatanlayanan_view', $data);
	}

			public function lapkegiatanlayanan_getdata()
	{
		$this->mdt = new Mdt();
		$tbl = "t_billing_detail a";
		$column_order = [null,'a.MULAI','b.NAMA_TARIF','k.NAMA','c.NOMR','c.NAMA','c.ALAMAT','a.JENIS_LAYANAN','namaruang','e.NAMA','a.CREATED_BY'];
		$column_search = ['a.MULAI','b.NAMA_TARIF','k.NAMA','c.NOMR','c.NAMA','c.ALAMAT','a.JENIS_LAYANAN','namaruang','e.NAMA','a.CREATED_BY'];
		$order = ['a.MULAI' => 'desc'];
		$addwhere = ['a.STATUS!=' => 'BATAL'];
	
		
		if ($this->request->getPost()) {
			$lists = $this->mdt->get_dt_lapkegiatanlayanan($tbl,$column_search,$column_order,$order,$addwhere);
			$data = [];
			$no = $this->request->getPost("start");
			foreach ($lists as $arow) {
				$nott = ($arow->NOTT!='')?' / '.$arow->NOTT:'';
				$nama_petugas = ($arow->CREATED_BY!='')?html_decode($this->simrs->get_nama_karyawan($arow->CREATED_BY)):'';
				$no++;
				$row = [];
				$row[0] = $no;
				$row[1] = dateformatindo($arow->MULAI,92);
				$row[2] = $arow->NAMA_TARIF;
				$row[3] = $arow->namakelompok;
				$row[4] = $arow->NOMR;
				$row[5] = html_decode($arow->namapx).' <span class="badge badge-primary">'.$arow->JENISKELAMIN.'</span>';
				$row[6] = $arow->ALAMAT;
				$row[7] = $arow->jenislayanan;
				$row[8] = $arow->namaruang.$nott;
				$row[9] = $arow->carabayar.' / '.$arow->kelasrawat;
				$row[10] = $nama_petugas;
			
				$data[] = $row;
			}
			$output = [
				"draw" => $this->request->getPost('draw'),
				"recordsTotal" => $this->mdt->count_all_lapkegiatanlayanan($tbl,$addwhere),
				"recordsFiltered" => $this->mdt->count_filtered_lapkegiatanlayanan($tbl,$column_search,$column_order,$order,$addwhere),
				"data" => $data
			];
			echo json_encode($output);
		}
	}
	//e: Lap Kegiatan dan Layanan


	//s : Sensus Rawat Inap
	public function sensusrawatinap() {
		$menuid = 126;
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		if (!$this->mapp->have_menu_access(session()->get('levelid'), $menuid)) {
			return redirect()->to(base_url('warning/alert/2'));
		}

		$data['content_title'] = 'Sensus Rawat Inap';
		$data['menunav'] =  $this->lapp->menu_navigation(120);
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['main_content'] = '';
		$data['add_js'] = '';
		
		return view($this->vfolder.'sensusranap_view', $data);
	}
	//e: Sensus Rawat Inap

	//s : Pasien Rujukan
	public function pasienrujukan() {
		$menuid = 166;
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		if (!$this->mapp->have_menu_access(session()->get('levelid'), $menuid)) {
			return redirect()->to(base_url('warning/alert/2'));
		}

		$data['content_title'] = 'Pasien Rujukan dari Faskes Lain';
		$data['menunav'] =  $this->lapp->menu_navigation(120);
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['main_content'] = '';
		$data['add_js'] = '';
		
		return view($this->vfolder.'pasienrujukan_view', $data);
	}

		public function rujukan_getdata() {
		$this->mdt = new Mlap();
		$tbl = "t_pendaftaran a";
		$column_order = [null,'a.JAMREG','b.NAMA','a.NOMR','b.ALAMAT','c.NAMA','a.PASIENBARU','a.KDRUJUK','a.NAMA_PPK_RUJUK'];
		$column_search = ['a.JAMREG','b.NAMA','a.NOMR','b.ALAMAT','c.NAMA','a.PASIENBARU'];
		$order = ['a.JAMREG' => 'DESC'];
		$addwhere = ['a.STATUS_KELUAR!='=>'11','a.KDRUJUK!='=>'99'];
		// if ($this->request->getPost()) { 
			$lists = $this->mdt->get_dt_rujukan($tbl, $column_search, $column_order, $order, $addwhere);
			$data = [];
			$no = $this->request->getPost("start");
		
			foreach ($lists as $arow) {
				$no++;
				$row = [];

				$carabayar = ($arow->IDCARABAYAR==2)?$arow->carabayar.' ('.$arow->NOKARTU.')':$arow->carabayar;
				$ppk_rujuk = ($arow->KDRUJUK==100)?$arow->KDRUJUK_LAIN:$arow->KODE_PPK_RUJUK.' - '.$arow->NAMA_PPK_RUJUK;
				
				$baru = ($arow->PASIENBARU==1)?'<span class="badge badge-success">Baru</a>':'<span class="badge badge-secondary">Lama</span>';
				$row[0] = $no;
				$row[1] = dateformatindo($arow->JAMREG,92);
				$row[2] = html_decode($arow->namapx).' &nbsp; &nbsp; <span class="badge badge-primary">'.$arow->JENISKELAMIN.'</span>';
				$row[3] = $arow->NOMR;
				$row[4] = $arow->ALAMAT.' '.$arow->namakecamatan;
				$row[5] = $arow->namaklinik;
				$row[6] =  $baru;
				$row[7] = get_jenis_rujukan($arow->KDRUJUK);
				$row[8] = $ppk_rujuk;
				$row[9] = $arow->ICD_AWAL;
				$row[10] = $carabayar;
				$row[11] =  $this->simrs->get_nama_karyawan($arow->CREATED_BY);
				$data[] = $row;
			}
			$output = [
				"draw" => $this->request->getPost('draw'),
				"recordsTotal" => $this->mdt->count_all_rujukan($tbl, $addwhere),
				"recordsFiltered" => $this->mdt->count_filtered_rujukan($tbl, $column_search, $column_order, $order, $addwhere),
				"data" => $data
			];
			echo json_encode($output);
		// } 
	}
	//e: Pasien Rujukan

	//s; lap surat keterangan dokter
 //s: surat sehat
  public  function surat_sehat() {
		$menuid = 250;
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}		
		if (!$this->mapp->have_menu_access(session()->get('levelid'), $menuid)) {
			return redirect()->to(base_url('warning/alert/2'));
		}
		$data['content_title'] = 'Lap Surat Keterangan Dokter Sehat';
		$data['menunav'] =  $this->lapp->menu_navigation(120);
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['main_content'] = '';
		$data['add_js'] = '';
		return view($this->vfolder.'surat/surat_sehat_view', $data);
	}

	public  function surat_sehat_getdata() {
		$this->mdt = new Mlap();
		$tbl = "t_skd_sehatfisik a";
		$column_order = [null,'a.TANGGAL','a.NOMER','c.NAMA','c.NOMR','c.TGLLAHIR','nama_ruang','d.fullname','a.KETERANGAN','a.GOLDARAH'];
		$column_search = ['a.TANGGAL','a.NOMER','c.NAMA','c.NOMR','c.TGLLAHIR','COALESCE(e.NAMA, f.NAMA)','d.fullname','a.KETERANGAN','a.GOLDARAH'];
		$order = ['a.TANGGAL' => 'DESC'];
		$addwhere = ['a.STATUSID'=>'1'];

		if ($this->request->getPost()) {
			$lists = $this->mdt->get_dt_surat_sehat($tbl, $column_search, $column_order, $order, $addwhere);
			$data = [];
			$no = $this->request->getPost("start");
			foreach ($lists as $arow) {
				$no++;

				$link_button = '<a target="_blank" href="'.base_url().'prints/print_skd_sehat?idp='.$arow->IDXPASIEN.'&idx='.$arow->IDXDAFTAR.'&idt='.$arow->ID.'" class="btn btn-sm btn-default" target="_blank"> <i class="fa fa-print"></i> Cetak</a>';

				$row = [];
				$row[0] = $no;
				$row[1] = dateformatindo($arow->TANGGAL,71).' <br> '.$link_button;
				$row[2] = str_pad($arow->NOMER, 3, "0", STR_PAD_LEFT).'/ '.number2roman(date('m',strtotime($arow->TANGGAL))).' / '.date('Y',strtotime($arow->TANGGAL));
				$row[3] = html_decode($arow->namapx).' &nbsp;  <span class="badge bg-primary">'.$arow->JENISKELAMIN.'</span>';
				$row[4] = $arow->NOMR;
				$row[5] =  dateformatindo($arow->TGLLAHIR,71);
				$row[6] = $arow->nama_ruang;
				$row[7] = $arow->namadokter;
				$row[8] = $arow->KETERANGAN;
				$row[9] = $arow->GOLDARAH;
				$data[] = $row;
			
			}
			$output = [
				"draw" => $this->request->getPost('draw'),
				"recordsTotal" => $this->mdt->count_all_surat_sehat($tbl, $addwhere),
				"recordsFiltered" => $this->mdt->count_filtered_surat_sehat($tbl, $column_search, $column_order, $order, $addwhere),
				"data" => $data
			];
			echo json_encode($output);
		} 
	}
	 //s: surat sehat

	 //s: surat sakit
	public  function surat_sakit() {
		$menuid = 250;
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}		
		if (!$this->mapp->have_menu_access(session()->get('levelid'), $menuid)) {
			return redirect()->to(base_url('warning/alert/2'));
		}
		$data['content_title'] = 'Lap Surat Keterangan Sakit';
		$data['menunav'] =  $this->lapp->menu_navigation(120);
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['main_content'] = '';
		$data['add_js'] = '';
		return view($this->vfolder.'surat/surat_sakit_view', $data);
	}

	public  function surat_sakit_getdata() {
		$this->mdt = new Mlap();
		$tbl = "t_skd_istirahat a";
		$column_order = [null,'a.TANGGAL','a.NOMER','c.NAMA','c.NOMR','c.TGLLAHIR','nama_ruang','d.fullname','a.TGL1','a.LAMA'];
		$column_search = ['a.TANGGAL','a.NOMER','c.NAMA','c.NOMR','c.TGLLAHIR','COALESCE(e.NAMA, f.NAMA)','d.fullname','a.TGL1','a.LAMA'];
		$order = ['a.TANGGAL' => 'DESC'];
		$addwhere = ['a.STATUSID'=>'1'];

		if ($this->request->getPost()) {
			$lists = $this->mdt->get_dt_surat_sakit($tbl, $column_search, $column_order, $order, $addwhere);
			$data = [];
			$no = $this->request->getPost("start");
			foreach ($lists as $arow) {
				$no++;
				$link_button = '<a target="_blank" href="'.base_url().'prints/print_skd_sakit?idp='.$arow->IDXPASIEN.'&idx='.$arow->IDXDAFTAR.'&idt='.$arow->ID.'" class="btn btn-sm btn-default" target="_blank"> <i class="fa fa-print"></i> Cetak</a>';

				$row = [];
				$row[0] = $no;
				$row[1] = dateformatindo($arow->TANGGAL,71).' <br> '.$link_button;
				$row[2] = str_pad($arow->NOMER, 3, "0", STR_PAD_LEFT).'/ '.number2roman(date('m',strtotime($arow->TANGGAL))).' / '.date('Y',strtotime($arow->TANGGAL));
				$row[3] = html_decode($arow->namapx).' &nbsp;  <span class="badge bg-primary">'.$arow->JENISKELAMIN.'</span>';
				$row[4] = $arow->NOMR;
				$row[5] =  dateformatindo($arow->TGLLAHIR,71);
				$row[6] = $arow->nama_ruang;
				$row[7] = $arow->namadokter;
				$row[8] = dateformatindo($arow->TGL1,71).' s/d '.dateformatindo($arow->TGL2,71);
				$row[9] = $arow->LAMA;
				$data[] = $row;
			
			}
			$output = [
				"draw" => $this->request->getPost('draw'),
				"recordsTotal" => $this->mdt->count_all_surat_sakit($tbl, $addwhere),
				"recordsFiltered" => $this->mdt->count_filtered_surat_sakit($tbl, $column_search, $column_order, $order, $addwhere),
				"data" => $data
			];
			echo json_encode($output);
		} 
	}

	//e: surat sakit

	//s; surat kelahiran
	public  function surat_kelahiran() {
		$menuid = 250;
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}		
		if (!$this->mapp->have_menu_access(session()->get('levelid'), $menuid)) {
			return redirect()->to(base_url('warning/alert/2'));
		}
		$data['content_title'] = 'Lap Surat Keterangan Kelahiran';
		$data['menunav'] =  $this->lapp->menu_navigation(120);
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['main_content'] = '';
		$data['add_js'] = '';
		return view($this->vfolder.'surat/surat_kelahiran_view', $data);
	}

	public  function surat_kelahiran_getdata() {
		$this->mdt = new Mlap();
		$tbl = "t_skd_kelahiran a";
		$column_order = [null,'a.TANGGAL','a.NOMER','c.NAMA_BAYI','c.TGLLAHIR','nama_ruang','d.fullname','a.NAMA_IBU','a.STATUS_BAYI','a.ANAK_KE','a.PB'];
		$column_search = ['a.TANGGAL','a.NOMER','c.NAMA_BAYI','c.TGLLAHIR','COALESCE(e.NAMA, f.NAMA)','d.fullname','a.NAMA_IBU','a.STATUS_BAYI','a.ANAK_KE','a.PB'];
		$order = ['a.TANGGAL' => 'DESC'];
		$addwhere = ['a.STATUSID'=>'1'];

		if ($this->request->getPost()) {
			$lists = $this->mdt->get_dt_surat_kelahiran($tbl, $column_search, $column_order, $order, $addwhere);
			$data = [];
			$no = $this->request->getPost("start");
			foreach ($lists as $arow) {
				$no++;
				$link_button = '<a target="_blank" href="'.base_url().'prints/print_skd_kelahiran?idp='.$arow->IDXPASIEN.'&idx='.$arow->IDXDAFTAR.'&idt='.$arow->ID.'" class="btn btn-sm btn-default" target="_blank"> <i class="fa fa-print"></i> Cetak</a>';
				$row = [];
				$row[0] = $no;
				$row[1] = dateformatindo($arow->TANGGAL,71).' <br> '.$link_button;
				$row[2] = str_pad($arow->NOMER, 3, "0", STR_PAD_LEFT).'/ '.number2roman(date('m',strtotime($arow->TANGGAL))).' / '.date('Y',strtotime($arow->TANGGAL));
				$row[3] = html_decode($arow->NAMA_BAYI).' &nbsp;  <span class="badge bg-primary">'.$arow->JENIS_KELAMIN.'</span>';
				$row[4] =  dateformatindo($arow->TGL_LAHIR,71);
				$row[5] = $arow->nama_ruang;
				$row[6] = $arow->namadokter;
				$row[7] = $arow->NAMA_AYAH.' / '.$arow->NAMA_IBU;
				$row[8] = $arow->STATUS_BAYI;
				$row[9] = $arow->ANAK_KE;
				$row[10] = $arow->PB.' cm / '.$arow->BB.' gram';
				$data[] = $row;
			
			}
			$output = [
				"draw" => $this->request->getPost('draw'),
				"recordsTotal" => $this->mdt->count_all_surat_kelahiran($tbl, $addwhere),
				"recordsFiltered" => $this->mdt->count_filtered_surat_kelahiran($tbl, $column_search, $column_order, $order, $addwhere),
				"data" => $data
			];
			echo json_encode($output);
		} 
	}
	//e: surat kelahiran

	public  function surat_kematian() {
		$menuid = 250;
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}		
		if (!$this->mapp->have_menu_access(session()->get('levelid'), $menuid)) {
			return redirect()->to(base_url('warning/alert/2'));
		}
		$data['content_title'] = 'Lap Surat Keterangan Kematian';
		$data['menunav'] =  $this->lapp->menu_navigation(120);
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['main_content'] = '';
		$data['add_js'] = '';
		return view($this->vfolder.'surat/surat_kematian_view', $data);
	}

	public  function surat_kematian_getdata() {
		$this->mdt = new Mlap();
		$tbl = "t_skd_kematian a";
		$column_order = [null,'a.TGL_MENINGGAL','a.NOMER','c.NAMA','c.NOMR','c.TGLLAHIR','nama_ruang','d.fullname'];
		$column_search = ['a.TGL_MENINGGAL','a.NOMER','c.NAMA','c.NOMR','c.TGLLAHIR','COALESCE(e.NAMA, f.NAMA)','d.fullname'];
		$order = ['a.TGL_MENINGGAL' => 'DESC'];
		$addwhere = ['a.STATUSID'=>'1'];

		if ($this->request->getPost()) {
			$lists = $this->mdt->get_dt_surat_kematian($tbl, $column_search, $column_order, $order, $addwhere);
			$data = [];
			$no = $this->request->getPost("start");
			foreach ($lists as $arow) {
				$no++;

				$array_item = ['Rumah Sakit'=>'1','Lainnya (Termasuk meninggal di perjalanan/DOA)'=>'5'];
				$tempat_meninggal = extract_radio_with_text($arow->TEMPAT_MENINGGAL, $array_item);

				$_arr_dasar_diagnosa = ['Rekam Medis'=>'1','Pemeriksaan Luar Jenazah'=>'2','Autopsi Forensik'=>'3','Autopsi Verbal'=>'4',
'Pemeriksaan Luar Jenazah'=>'5','Surat Keterangan Lainnya'=>'6'];
				$dasar_diagnosa = extract_checkbox_val($arow->DASAR_DIAGNOSA, $_arr_dasar_diagnosa);

				$penyebab_kematian = implode(', ', array_filter(explode('#', $arow->PENYEBAB_KEMATIAN))) ?? '';

				$link_button = '<a target="_blank" href="'.base_url().'prints/print_skd_kematian?idp='.$arow->IDXPASIEN.'&idx='.$arow->IDXDAFTAR.'" class="btn btn-sm btn-default" target="_blank"> <i class="fa fa-print"></i> Cetak</a>';

				$row = [];
				$row[0] = $no;
				$row[1] = dateformatindo($arow->TGL_MENINGGAL,71).'<br>'.$link_button;
				$row[2] = str_pad($arow->NOMER, 3, "0", STR_PAD_LEFT).'/ '.number2roman(date('m',strtotime($arow->TGL_MENINGGAL))).' / '.date('Y',strtotime($arow->TGL_MENINGGAL));
				$row[3] = html_decode($arow->namapx).' &nbsp;  <span class="badge bg-primary">'.$arow->JENISKELAMIN.'</span>';
				$row[4] = $arow->NOMR;
				$row[5] =  dateformatindo($arow->TGLLAHIR,71);
				$row[6] = $arow->nama_ruang;
				$row[7] = $arow->namadokter;
				$row[8] = $tempat_meninggal;
				$row[9] = $dasar_diagnosa;
				$row[10] = $penyebab_kematian;
				$row[11] = $arow->FUCOD;
				$data[] = $row;
			
			}
			$output = [
				"draw" => $this->request->getPost('draw'),
				"recordsTotal" => $this->mdt->count_all_surat_kematian($tbl, $addwhere),
				"recordsFiltered" => $this->mdt->count_filtered_surat_kematian($tbl, $column_search, $column_order, $order, $addwhere),
				"data" => $data
			];
			echo json_encode($output);
		} 
	}
	//e: lap surat kematian

	//s: Rekapitulasi Kunjungan Pasien Laboratorium
	public function lab_rekapitulasi_pasien() {
		$menuid = 244;
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		if (!$this->mapp->have_menu_access(session()->get('levelid'), $menuid)) {
			return redirect()->to(base_url('warning/alert/2'));
		}

		$data['content_title'] = 'Rekapitulasi Kunjungan Pasien Lab';
		$data['menunav'] =  $this->lapp->menu_navigation(120);
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['main_content'] = '';
		$data['add_js'] = '';

		return view($this->vfolder.'lab/lab_rekapitulasi_pasien', $data);
	}

	/*
	 * Ambil parameter periode dari request.
	 * Mode 'bulan' memakai input YYYY-MM lalu dikonversi ke tanggal awal - akhir bulan.
	 * Mode 'tanggal' memakai rentang dd-mm-yyyy.
	 */
	private function _periode_rekap_lab($method = 'post') {
		$get = ($method == 'get');
		$mode  = $get ? $this->request->getGet('mode')  : $this->request->getPost('mode');
		$bulan = $get ? $this->request->getGet('bulan') : $this->request->getPost('bulan');
		$tgl1  = $get ? $this->request->getGet('tgl1')  : $this->request->getPost('tgl1');
		$tgl2  = $get ? $this->request->getGet('tgl2')  : $this->request->getPost('tgl2');

		if ($mode == 'tanggal' && trim($tgl1) != '' && trim($tgl2) != '') {
			$tgl1_db = date_saveto_db($tgl1, 1);
			$tgl2_db = date_saveto_db($tgl2, 1);
			$label   = dateformatindo($tgl1_db, 71).' s/d '.dateformatindo($tgl2_db, 71);
		} else {
			$bulan   = (trim($bulan) != '') ? trim($bulan) : date('Y-m');
			$tgl1_db = date('Y-m-01', strtotime($bulan.'-01'));
			$tgl2_db = date('Y-m-t', strtotime($bulan.'-01'));
			// dateformatindo type 5 menghasilkan "Februari 2026"
			$nama_bulan = explode(' ', dateformatindo($tgl1_db, 5));
			$label   = 'BULAN '.strtoupper($nama_bulan[0]).' TAHUN '.$nama_bulan[1];
		}

		return [
			'tgl1'  => $tgl1_db,
			'tgl2'  => $tgl2_db,
			'label' => $label
		];
	}

	/*
	 * Susun hasil query flat menjadi struktur bertingkat:
	 * unit kegiatan (jenis layanan) -> detail unit -> total per jenis layanan.
	 */
	private function _grup_rekap_lab($rows) {
		$grup = [];
		foreach ($rows as $row) {
			$key = $row['id_layanan'] ?? '0';
			if (!isset($grup[$key])) {
				$grup[$key] = [
					'nama_layanan' => $row['nama_layanan'] ?: 'TANPA JENIS LAYANAN',
					'detail'       => [],
					'total'        => 0
				];
			}
			$grup[$key]['detail'][] = [
				'nama_unit' => $row['nama_unit'],
				'jumlah'    => (int) $row['jumlah']
			];
			$grup[$key]['total'] += (int) $row['jumlah'];
		}
		return $grup;
	}

	public function lab_rekapitulasi_pasien_getdata() {
		$periode = $this->_periode_rekap_lab('post');
		$jenis = $this->request->getPost('jenis');
		$penjamin = $this->request->getPost('penjamin');

		$where = "a.STATUSID = 2 AND DATE(a.TGL_SELESAI) >= " . $this->db->escape($periode['tgl1']) . " AND DATE(a.TGL_SELESAI) <= " . $this->db->escape($periode['tgl2']);
		if ($jenis != '') $where .= " AND a.JENIS_LAYANAN = " . $this->db->escape($jenis);
		if ($penjamin != '') $where .= " AND a.CARABAYAR = " . $this->db->escape($penjamin);

		$sql = "SELECT j.ID AS id_layanan, j.LAYANAN AS nama_layanan,
				COALESCE(CASE WHEN a.JENIS_LAYANAN = 4 THEN r.NAMA ELSE p.NAMA END, 'TANPA UNIT') AS nama_unit,
				COUNT(DISTINCT a.IDXPASIEN) AS jumlah
			FROM t_orderlab a
			LEFT JOIN jenis_layanan j ON j.ID = a.JENIS_LAYANAN
			LEFT JOIN m_ruang r ON r.ID = a.IDRUANG
			LEFT JOIN m_poly p ON p.ID = a.IDRUANG
			WHERE {$where}
			GROUP BY j.ID, j.LAYANAN, nama_unit
			ORDER BY j.ID ASC, nama_unit ASC";
		$rows = $this->db->query($sql)->getResultArray();

		$grup = $this->_grup_rekap_lab($rows);

		$data = [];
		$grand_total = 0;
		$no_unit = 0;
		foreach ($grup as $g) {
			$no_unit++;
			// baris header unit kegiatan
			$data[] = [
				'tipe'    => 'header',
				'no'      => $no_unit,
				'uraian'  => $g['nama_layanan'],
				'jumlah'  => ''
			];
			$no_detail = 0;
			foreach ($g['detail'] as $d) {
				$no_detail++;
				$data[] = [
					'tipe'   => 'detail',
					'no'     => $no_detail,
					'uraian' => $d['nama_unit'],
					'jumlah' => $d['jumlah']
				];
			}
			// baris total per unit kegiatan
			$data[] = [
				'tipe'   => 'total',
				'no'     => '',
				'uraian' => 'TOTAL',
				'jumlah' => $g['total']
			];
			$grand_total += $g['total'];
		}

		return $this->response->setJSON([
			'status'      => 'success',
			'periode'     => $periode['label'],
			'grand_total' => $grand_total,
			'data'        => $data
		]);
	}

	public function print_lab_rekapitulasi_pasien() {
		$periode = $this->_periode_rekap_lab('get');
		$jenis = $this->request->getGet('jenis');
		$penjamin = $this->request->getGet('penjamin');

		$where = "a.STATUSID = 2 AND DATE(a.TGL_SELESAI) >= " . $this->db->escape($periode['tgl1']) . " AND DATE(a.TGL_SELESAI) <= " . $this->db->escape($periode['tgl2']);
		if ($jenis != '') $where .= " AND a.JENIS_LAYANAN = " . $this->db->escape($jenis);
		if ($penjamin != '') $where .= " AND a.CARABAYAR = " . $this->db->escape($penjamin);

		$sql = "SELECT j.ID AS id_layanan, j.LAYANAN AS nama_layanan,
				COALESCE(CASE WHEN a.JENIS_LAYANAN = 4 THEN r.NAMA ELSE p.NAMA END, 'TANPA UNIT') AS nama_unit,
				COUNT(DISTINCT a.IDXPASIEN) AS jumlah
			FROM t_orderlab a
			LEFT JOIN jenis_layanan j ON j.ID = a.JENIS_LAYANAN
			LEFT JOIN m_ruang r ON r.ID = a.IDRUANG
			LEFT JOIN m_poly p ON p.ID = a.IDRUANG
			WHERE {$where}
			GROUP BY j.ID, j.LAYANAN, nama_unit
			ORDER BY j.ID ASC, nama_unit ASC";
		$rows = $this->db->query($sql)->getResultArray();

		$data['grup']        = $this->_grup_rekap_lab($rows);
		$data['periode']     = $periode['label'];
		$data['grand_total'] = array_sum(array_column($data['grup'], 'total'));

		return view($this->vfolder.'lab/print/print_lab_rekapitulasi_pasien', $data);
	}
	//s: Rincian Kunjungan Laboratorium
	public function lab_rincian_pasien() {
		$data['content_title'] = 'Rincian Kunjungan Laboratorium';
		$data['menunav'] = $this->lapp->menu_navigation(120);
		$data['breadcrumb'] = $this->lapp->breadcrumb(245);
		$data['main_content'] = '';
		$data['add_js'] = '';
		$data['carabayar'] = $this->db->table('m_carabayar')->select('ID,NAMA')->orderBy('NAMA', 'ASC')->get()->getResultArray();
		return view($this->vfolder.'lab/lab_kunjungan_pasien', $data);
	}

	private function _data_kunjungan_lab($tgl1, $tgl2, $jenis = '', $carabayar = '') {
		$where = "a.STATUSID != 0 AND DATE(a.TGLPENGAMBILAN) BETWEEN " . $this->db->escape($tgl1) . " AND " . $this->db->escape($tgl2);
		if ($jenis != '') $where .= " AND a.JENIS_LAYANAN = " . $this->db->escape($jenis);
		if ($carabayar != '') $where .= " AND COALESCE(f.IDCARABAYAR, a.CARABAYAR) = " . $this->db->escape($carabayar);

		$sql = "SELECT COALESCE(a.NOPERIKSA, a.IDXORDERLAB) AS no_lab, b.NAMA AS nama_pasien,
				b.JENISKELAMIN AS sex, b.TGLLAHIR, COALESCE(b.ALAMAT, '') AS alamat, b.NOMR AS nomr,
				a.JENIS_LAYANAN, a.KDDOKTER, a.TGLPENGAMBILAN AS tgl_pengambilan,
				COALESCE(f.IDCARABAYAR, a.CARABAYAR) AS id_carabayar,
				cb.NAMA AS nama_carabayar, p.NAMA AS asal,
				TIMESTAMPDIFF(YEAR, b.TGLLAHIR, a.TGLPENGAMBILAN) AS umur_tahun,
				TIMESTAMPDIFF(MONTH, b.TGLLAHIR, a.TGLPENGAMBILAN) % 12 AS umur_bulan,
				TIMESTAMPDIFF(DAY, DATE_ADD(b.TGLLAHIR, INTERVAL TIMESTAMPDIFF(MONTH, b.TGLLAHIR, a.TGLPENGAMBILAN) MONTH), a.TGLPENGAMBILAN) AS umur_hari
			FROM tmp_cartorderlab a
			LEFT JOIN m_pasien b ON b.ID = a.IDXPASIEN
			LEFT JOIN m_poly p ON p.ID = a.IDRUANG
			LEFT JOIN t_pendaftaran f ON f.IDXDAFTAR = a.IDXDAFTAR
			LEFT JOIN m_carabayar cb ON cb.ID = COALESCE(f.IDCARABAYAR, a.CARABAYAR)
			WHERE {$where}
			GROUP BY a.IDXPASIEN, a.TGLPENGAMBILAN, b.NOMR
			ORDER BY a.TGLPENGAMBILAN ASC, a.NOPERIKSA ASC";
		$rows = $this->db->query($sql)->getResultArray();
		foreach ($rows as &$row) {
			$row['nama_dokter'] = $this->simrs->get_nama_karyawan($row['KDDOKTER'] ?? '');
			$row['tgl_pengambilan'] = dateformatindo($row['tgl_pengambilan'], 4);
		}
		return $rows;
	}

	private function _periode_kunjungan_lab($request) {
		$mode = $request->getPost('mode');
		if ($mode == 'tanggal') {
			$tgl1 = date_saveto_db($request->getPost('tgl1'), 1);
			$tgl2 = date_saveto_db($request->getPost('tgl2'), 1);
		} else {
			$bulan = $request->getPost('bulan') ?: date('Y-m');
			$tgl1 = date('Y-m-01', strtotime($bulan . '-01'));
			$tgl2 = date('Y-m-t', strtotime($bulan . '-01'));
		}
		return [$tgl1, $tgl2];
	}

	public function lab_kunjungan_pasien_getdata() {
		[$tgl1, $tgl2] = $this->_periode_kunjungan_lab($this->request);
		$data = $this->_data_kunjungan_lab($tgl1, $tgl2, $this->request->getPost('jenis'), $this->request->getPost('carabayar'));
		return $this->response->setJSON(['status' => 'success', 'data' => $data]);
	}

	public function print_lab_kunjungan_pasien() {
		$request = $this->request;
		$mode = $request->getGet('mode');
		$bulan = $request->getGet('bulan') ?: date('Y-m');
		if ($mode == 'tanggal') {
			$tgl1 = date_saveto_db($request->getGet('tgl1'), 1);
			$tgl2 = date_saveto_db($request->getGet('tgl2'), 1);
			$periode = dateformatindo($tgl1, 5) . ' s/d ' . dateformatindo($tgl2, 5);
		} else {
			$tgl1 = date('Y-m-01', strtotime($bulan . '-01'));
			$tgl2 = date('Y-m-t', strtotime($bulan . '-01'));
			$periode = 'BULAN ' . strtoupper(dateformatindo($tgl1, 5));
		}
		$data['rows'] = $this->_data_kunjungan_lab($tgl1, $tgl2, $request->getGet('jenis'), $request->getGet('carabayar'));
		$data['periode'] = $periode;
		return view($this->vfolder.'lab/print/print_lab_kunjungan_pasien', $data);
	}
	//e: Rincian Kunjungan Laboratorium

	//s: Rincian Pelayanan Per Cara Bayar
	// Unit pelayanan pada t_billing_detail.UNIT (29 = Laboratorium, 28 = Radiologi, dst)
	private $unit_pelayanan_carabayar = 29;

	public function rincian_pelayanan_carabayar() {
		$data['content_title'] = 'Rincian Pelayanan Per Cara Bayar';
		$data['menunav'] = $this->lapp->menu_navigation(120);
		$data['breadcrumb'] = $this->lapp->breadcrumb(246);
		$data['main_content'] = '';
		$data['add_js'] = '';
		$data['unit'] = $this->unit_pelayanan_carabayar;
		$data['carabayar'] = $this->db->table('m_carabayar')->select('ID,NAMA')->orderBy('NAMA', 'ASC')->get()->getResultArray();
		return view($this->vfolder.'lab/rincian_pelayanan_carabayar', $data);
	}

	/*
	 * Rincian pelayanan (tindakan) dari t_billing_detail.
	 * TARIFRS = harga, QTY = jml, KERINGANAN = diskon, SELESAI = tgl selesai.
	 * $unit memfilter unit pelayanan (t_billing_detail.UNIT) agar laporan bisa dipakai unit lain.
	 */
	private function _data_pelayanan_carabayar($tgl1, $tgl2, $carabayar = '', $jenis = '', $unit = '') {
		$where = "a.STATUS != 'BATAL' AND DATE(a.SELESAI) BETWEEN " . $this->db->escape($tgl1) . " AND " . $this->db->escape($tgl2);
		if ($unit != '') $where .= " AND a.UNIT = " . $this->db->escape($unit);
		if ($carabayar != '') $where .= " AND a.CARABAYAR = " . $this->db->escape($carabayar);
		if ($jenis != '') $where .= " AND a.JENIS_LAYANAN = " . $this->db->escape($jenis);

		$sql = "SELECT COALESCE(cb.ID, 0) AS id_carabayar,
				COALESCE(cb.NAMA, 'TANPA CARA BAYAR') AS nama_carabayar,
				COALESCE(r.NAMA, p.NAMA, 'TANPA UNIT') AS unit_kerja,
				a.SELESAI AS tgl_selesai, ps.NOMR AS nomr, ps.NAMA AS nama_pasien,
				COALESCE(ps.ALAMAT, '') AS alamat, t.NAMA_TARIF AS nama_pelayanan,
				COALESCE(a.TARIFRS, 0) AS harga, COALESCE(a.QTY, 1) AS qty,
				COALESCE(a.KERINGANAN, 0) AS diskon,
				(COALESCE(a.TARIFRS, 0) * COALESCE(a.QTY, 1)) - COALESCE(a.KERINGANAN, 0) AS total
			FROM t_billing_detail a
			LEFT JOIN m_pasien ps ON ps.ID = a.IDXPASIEN
			LEFT JOIN m_tarif t ON t.ID = a.IDTARIF
			LEFT JOIN m_carabayar cb ON cb.ID = a.CARABAYAR
			LEFT JOIN m_ruang r ON r.ID = a.IDRUANG
			LEFT JOIN m_poly p ON p.ID = a.KDPOLY
			WHERE {$where}
			ORDER BY nama_carabayar ASC, unit_kerja ASC, a.SELESAI ASC, ps.NOMR ASC, a.IDXBILL ASC";
		return $this->db->query($sql)->getResultArray();
	}

	/*
	 * Susun: cara bayar -> unit kerja -> baris pelayanan, plus sub total unit.
	 */
	private function _grup_pelayanan_carabayar($rows) {
		$grup = [];
		foreach ($rows as $row) {
			$cb = $row['nama_carabayar'];
			$unit = $row['unit_kerja'];
			if (!isset($grup[$cb])) $grup[$cb] = ['unit' => [], 'total' => 0];
			if (!isset($grup[$cb]['unit'][$unit])) $grup[$cb]['unit'][$unit] = ['rows' => [], 'subtotal' => 0];
			$grup[$cb]['unit'][$unit]['rows'][] = [
				'tgl_selesai'    => $row['tgl_selesai'] ? dateformatindo($row['tgl_selesai'], 4) : '',
				'nomr'           => $row['nomr'],
				'nama_pasien'    => $row['nama_pasien'],
				'alamat'         => $row['alamat'],
				'nama_pelayanan' => $row['nama_pelayanan'],
				'harga'          => (float) $row['harga'],
				'qty'            => (int) $row['qty'],
				'diskon'         => (float) $row['diskon'],
				'total'          => (float) $row['total']
			];
			$grup[$cb]['unit'][$unit]['subtotal'] += (float) $row['total'];
			$grup[$cb]['total'] += (float) $row['total'];
		}
		return $grup;
	}

	private function _periode_pelayanan_carabayar($method = 'post') {
		$get = ($method == 'get');
		$mode  = $get ? $this->request->getGet('mode')  : $this->request->getPost('mode');
		$bulan = $get ? $this->request->getGet('bulan') : $this->request->getPost('bulan');
		$tgl1  = $get ? $this->request->getGet('tgl1')  : $this->request->getPost('tgl1');
		$tgl2  = $get ? $this->request->getGet('tgl2')  : $this->request->getPost('tgl2');

		if ($mode == 'tanggal' && trim($tgl1) != '' && trim($tgl2) != '') {
			$tgl1_db = date_saveto_db($tgl1, 1);
			$tgl2_db = date_saveto_db($tgl2, 1);
			$label   = dateformatindo($tgl1_db, 71).' s/d '.dateformatindo($tgl2_db, 71);
		} else {
			$bulan   = (trim($bulan) != '') ? trim($bulan) : date('Y-m');
			$tgl1_db = date('Y-m-01', strtotime($bulan.'-01'));
			$tgl2_db = date('Y-m-t', strtotime($bulan.'-01'));
			$nama_bulan = explode(' ', dateformatindo($tgl1_db, 5));
			$label   = 'BULAN '.strtoupper($nama_bulan[0]).' TAHUN '.$nama_bulan[1];
		}

		return ['tgl1' => $tgl1_db, 'tgl2' => $tgl2_db, 'label' => $label];
	}

	public function rincian_pelayanan_carabayar_getdata() {
		$periode = $this->_periode_pelayanan_carabayar('post');
		$unit = $this->request->getPost('unit');
		if (trim((string) $unit) == '') $unit = $this->unit_pelayanan_carabayar;
		$rows = $this->_data_pelayanan_carabayar($periode['tgl1'], $periode['tgl2'], $this->request->getPost('carabayar'), $this->request->getPost('jenis'), $unit);
		$grup = $this->_grup_pelayanan_carabayar($rows);

		return $this->response->setJSON([
			'status'      => 'success',
			'periode'     => $periode['label'],
			'grup'        => $grup,
			'grand_total' => array_sum(array_column($grup, 'total'))
		]);
	}

	public function print_rincian_pelayanan_carabayar() {
		$periode = $this->_periode_pelayanan_carabayar('get');
		$unit = $this->request->getGet('unit');
		if (trim((string) $unit) == '') $unit = $this->unit_pelayanan_carabayar;
		$rows = $this->_data_pelayanan_carabayar($periode['tgl1'], $periode['tgl2'], $this->request->getGet('carabayar'), $this->request->getGet('jenis'), $unit);

		$data['grup']        = $this->_grup_pelayanan_carabayar($rows);
		$data['periode']     = $periode['label'];
		$data['grand_total'] = array_sum(array_column($data['grup'], 'total'));

		return view($this->vfolder.'lab/print/print_rincian_pelayanan_carabayar', $data);
	}
	//e: Rincian Pelayanan Per Cara Bayar

} //e: class