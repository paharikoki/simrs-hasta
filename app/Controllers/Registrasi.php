<?php
/* controller for Registrasi by irfani@gmail.com on 11 April 2023*/
namespace App\Controllers;

use App\Models\Mdt;
use App\Models\Mdt_reg;
use App\Models\Mreg;
use App\Models\Mranap;
use App\Models\Mpenunjang;
use App\Libraries\Tree;
use App\Libraries\Lsimrs;
use App\Libraries\Lantrian;
class Registrasi extends SimrsController
{

	protected $db;
	public function __construct()
	{
		$this->db = db_connect();
		$this->dbantrian = db_connect('dbantrian');
		$this->vfolder = 'registrasi';
		$this->mpenunjang = new Mpenunjang();
		$this->mranap = new Mranap();
		$this->mreg = new Mreg();
		$this->lantrian = new Lantrian();
		$this->simrs = new Lsimrs();
		
	}

	public function auth_valid() {
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}
		
	}

	protected function require_access($menuid)
	{
		if (!session()->get('logged_in') && !session()->get('idp')) {
			return redirect()->to('/login');
		}
		if (!$this->mapp->have_menu_access(session()->get('levelid'), $menuid)) {
			return redirect()->to(base_url('warning/alert/2'));
		}
		return null;
	}

	public function index()
	{
		return redirect()->to('/registrasi/pendaftaranrajal');
	}

	//s: Pendaftaran Rajal
	public function pendaftaranrajal()
	{
		$menuid = 90;
		if ($res = $this->require_access($menuid)) return $res;
		
		$data['content_title'] = 'Pendaftaran Pasien Rawat Jalan';
		$data['menunav'] =  $this->lapp->menu_navigation(3);
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['add_js'] = '';
		return view($this->vfolder.'/reg_rajal_view', $data);
	}

	public function registrasi_save() {
		$menuid = 90;
		if ($res = $this->require_access($menuid)) return $res;
		$data['content_title']='Registrasi Pasien';
		$data['menunav']= $this->lapp->menu_navigation(3);
		$data['breadcrumb']= $this->lapp->breadcrumb($menuid);
		$data['add_js'] = '';
   		return view($this->vfolder.'/reg_save_view', $data);
	}

	public function cariantrean() {
		$data = [];
		return view($this->vfolder.'/cariantrean_view', $data);
	}

	public function getdata_antrian() {
			$this->mdt = new Mdt_reg();
		$tbl = "antrian_register a";
		$column_order = ['a.ANTRIAN','a.JAM_AMBIL','a.JAM_PANGGIL','a.SELISIH_VALUE','b.JENIS','b.KODE','a.STATUS'];
		$column_search = ['a.ANTRIAN','a.JAM_AMBIL','a.JAM_PANGGIL','a.SELISIH_VALUE','b.JENIS','b.KODE','a.STATUS'];
		$order = ['a.TANGGAL' => 'DESC'];
		$addwhere = ['a.STATUS'=>'terpanggil'];
		//$addwhere = array('a.KDPOLY != 14  && `a.BATAL` =' => 0);
		if ($this->request->getPost()) {
			$lists = $this->mdt->get_dt_antrian($tbl, $column_search, $column_order, $order, $addwhere);
			$data = [];
			$no = $this->request->getPost("start");
			foreach ($lists as $arow) {
				$no++;
				$row = [];
				if ($arow->JENIS != '') {
					$jenis_reservasi =  get_jenis_reservasi($arow->JENIS);
				} else {
					$jenis_reservasi = '';
				}
			
				$row[0] = $no;
				$row[1] = $arow->ANTRIAN.'<br><button type="button" name="btn_pilih" class="btn btn-xs btn-info" id="btn_pilih" data-idantrian="'.$arow->ID.'" data-no="'.$arow->ANTRIAN.'" data-jam_ambil="'.$arow->JAM_AMBIL.'"  
				data-jam_panggil="'.$arow->JAM_PANGGIL.'" data-selisih="'.$arow->SELISIH_VALUE.'" data-jenis_resrevasi="'.$arow->JENIS.'" data-kode_reservasi="'.$arow->KODE.'">Pilih</butt>';
				$row[2] = date_empty_1970(dateformatindo($arow->JAM_AMBIL,92));
				$row[3] = date_empty_1970(dateformatindo($arow->JAM_PANGGIL,92));
				$row[4] = $arow->SELISIH_VALUE;
				$row[5] = $jenis_reservasi;
				$row[6] = $arow->KODE;
				$row[7] = '<div class="badge badge-success">'.$arow->STATUS.'</div>';
				$data[] = $row;
			}
			$output = [
				"draw" => $this->request->getPost('draw'),
				"recordsTotal" => $this->mdt->count_all_antrian($tbl, $addwhere),
				"recordsFiltered" => $this->mdt->count_filtered_antrian($tbl, $column_search, $column_order, $order, $addwhere),
				"data" => $data
			];
			echo json_encode($output);
		} 
	}

	public function carino_bpjs() {
		$data = [];
		return view($this->vfolder.'/carino_bpjs_view', $data);
	}

	public function carino_kontrol() {
		$data = [];
		return view($this->vfolder.'/carino_kontrol_view', $data);
	}

	public function cari_ppk() {
		$data = [];
		return view($this->vfolder.'/cari_ppk_view', $data);
	}

	public function carino_rujukan() {
		$data = [];
		return view($this->vfolder.'/carino_rujukan_view', $data);
	}

	public function carino_reservasi() {
		$data = [];
		return view($this->vfolder.'/carino_reservasi_view', $data);
	}

	public function buat_sep() {
		$data = [];
		return view($this->vfolder.'/buat_sep_view', $data);
	}

	public function buat_sep_ranap() {
		$data = [];
		return view($this->vfolder.'/buat_sep_ranap_view', $data);
	}
  //e: Pendaftaran Rajal

	//s: pendaftaran bayi lahir
	public function pendaftaran_bayi_lahir()
	{
		$menuid = 584;
		if ($res = $this->require_access($menuid)) return $res;
		
		$data['content_title'] = 'Pendaftaran Bayi Baru Lahir';
		$data['menunav'] =  $this->lapp->menu_navigation(3);
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['add_js'] = '';
		return view($this->vfolder.'/reg_bayi_view', $data);
	}

	public function pendaftaran_bayi_save() {
		$menuid = 584;
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		if (!$this->mapp->have_menu_access(session()->get('levelid'), $menuid)) {
			return redirect()->to(base_url('warning/alert/2'));
		}
		$data['content_title']='Pendaftaran Bayi';
		$data['menunav']= $this->lapp->menu_navigation(3);
		$data['breadcrumb']= $this->lapp->breadcrumb($menuid);
		$data['add_js'] = '';
   	return view($this->vfolder.'/reg_bayi_save_view', $data);
	}
	//e: pendaftaran bayi lahir

	//s: pendaftaran penunjang
	public function pendaftaran_penunjang()
	{
		$menuid = 596;
		if ($res = $this->require_access($menuid)) return $res;
		
		$data['content_title'] = 'Pendaftaran Penunjang';
		$data['menunav'] =  $this->lapp->menu_navigation(3);
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['add_js'] = '';
		return view($this->vfolder.'/reg_penunjang_view', $data);
	}

	public function pendaftaran_penunjang_save() {
		$menuid = 596;
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		if (!$this->mapp->have_menu_access(session()->get('levelid'), $menuid)) {
			return redirect()->to(base_url('warning/alert/2'));
		}
		$data['content_title']='Registrasi Pasien ke Penunjang Medis';
		$data['menunav']= $this->lapp->menu_navigation(3);
		$data['breadcrumb']= $this->lapp->breadcrumb($menuid);
		$data['add_js'] = '';
		return view($this->vfolder.'/reg_penunjang_save_view', $data);
	}
	//e: pendaftaran penunjang



	//s: pendaftaran ranap
	public function pendaftaran_ranap()
	{
		$menuid = 92;
		if ($res = $this->require_access($menuid)) return $res;
		
		$data['content_title'] = 'Pendaftaran Pasien Rawat Inap';
		$data['menunav'] =  $this->lapp->menu_navigation(3);
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['add_js'] = '';
		return view($this->vfolder.'/reg_ranap_view', $data);
	}

	public function pasien_getdata_orderranap() {
		$this->mdt = new Mdt_reg();
		$tbl = "t_orderadmission a";
		$column_order = ['a.TGLORDER','b.NOMR','b.NAMA','b.TGLLAHIR','b.ALAMAT','c.NAMA','d.fullname','e.NAMA'];
		$column_search = ['a.TGLORDER','b.NOMR','b.NAMA','b.TGLLAHIR','b.ALAMAT','c.NAMA','d.fullname','e.NAMA'];
		$order = ['a.IDXORDER' => 'DESC'];
		$addwhere = ['a.STATUS!=' => '1'];
		//$addwhere = array('a.KDPOLY != 14  && `a.BATAL` =' => 0);
		// if ($this->request->getPost()) {
			$lists = $this->mdt->get_dt_orderranap($tbl, $column_search, $column_order, $order, $addwhere);
			$data = [];
			$no = $this->request->getPost("start");
			foreach ($lists as $arow) {
				  $btn = '';
					if ($arow->STATUS=='0') { 
					$btn .= '<a href="'.base_url('registrasi/form_daftarranap').'?no='.$arow->IDXORDER.'" ><input type="button" class="btn btn-info btn-sm" value="Proses" /></a>
					<input type="button" class="btn btn-danger btn-sm" value="Batal" id="btnbatal" kode="'.$arow->IDXORDER.'"/>';
					} else if ($arow->STATUS=='2'){ 
					  $btn .= '<a href="'.base_url('registrasi/datapasienrawatinap').'" ><input type="button" class="btn btn-success btn-sm" value="Sudah diproses" /></a>'; 
				 }
				$no++;
				$row = [];
				$row[0] = $no;
				$row[1] =  dateformatindo($arow->TGLORDER,92);
				$row[2] = $arow->NOMR;
				$row[3] = html_decode($arow->namapx).' &nbsp;  <span class="badge bg-primary">'.$arow->JENISKELAMIN.'</span>';
				$row[4] =  dateformatindo($arow->TGLLAHIR,71);
				$row[5] = $arow->ALAMAT;
				$row[6] = $arow->namapoly;
				$row[7] =  $arow->namadokter;
				$row[8] = $arow->carabayar;
				$row[9] = $btn;
				$data[] = $row;
			}
			$output = [
				"draw" => $this->request->getPost('draw'),
				"recordsTotal" => $this->mdt->count_all_orderranap($tbl, $addwhere),
				"recordsFiltered" => $this->mdt->count_filtered_orderranap($tbl, $column_search, $column_order, $order, $addwhere),
				"data" => $data
			];
			echo json_encode($output);
		// } 
	}

	public function batal_order_ranap() {
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}
		if ($this->request->getPost('kode') && trim($this->request->getPost('kode'))!='') {
			$id = trim($this->request->getPost('kode'));
			$data_upd = ['STATUS'=>1,'MOD_DATE'=>datenow(),'MOD_BY'=>session()->get('idp')];
			$this->db->table('t_orderadmission')->where('IDXORDER',$id)->update($data_upd);
			
		}
	}
	
	public function form_daftarranap()
	{
		$menuid = 92;
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		if (!$this->mapp->have_menu_access(session()->get('levelid'), $menuid)) {
			return redirect()->to(base_url('warning/alert/2'));
		}
		
		$data['content_title'] = 'Pendaftaran Pasien Rawat Inap';
		$data['menunav'] =  $this->lapp->menu_navigation(3);
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['add_js'] = '';
		return view($this->vfolder.'/form_daftarranap_view', $data);
	}	

	public function save_daftarranap() {
		if ($this->request->getPost('simpan') ||  $this->request->getPost('simpan1') ) { 
			include APPPATH.'Views/registrasi/forms/inc.post_daftar_ranap.php';
			session()->setFlashdata('message', 'Simpan Data Sukses');
				
			if ($this->request->getPost('simpan')) {
				return redirect()->to(base_url('registrasi/datapasienrawatinap'));
			} else if ($this->request->getPost('simpan1')) {
				return redirect()->to(base_url('registrasi/pendaftaran_ranap'));
			}
		
	
		}
	}

	public function editadmisi_save() {
		if ($this->request->getPost('simpan') ) { 
			include APPPATH.'Views/registrasi/forms/inc.post_edit_pasien_ranap.php';
		  // exit(); 
			session()->setFlashdata('message', 'Simpan Data Sukses');	
			return redirect()->to(base_url('registrasi//editpasien_ranap?ida='.$this->request->getPost('txtida').''));
		}	
	}	
	
	public function admisi_ranap_del() {
		$id = $this->request->getPost('kode');
		$ida = $this->request->getPost('khash');
			
		$this->db->transBegin();
		try {
		/* s: update current ID_TRANSFER */
		//update t_history ranap status id = 0 
		$data_upd = array('STATUSID'=>0,'MOD_BY'=>session()->get('idp'),'MOD_DATE'=>datenow());
		$this->db->table('t_history_ranap')->where('ID', $id)->update($data_upd);
		
		
		//update t_billranap  status id = 0 join by IDHISRANAP
		$data_upd1 = array('STATUS'=>'BATAL','MOD_BY'=>session()->get('idp'),'MOD_DATE'=>datenow());
		$this->db->table('t_billing_detail')->where('IDHISRANAP', $id)->update($data_upd1);
		/* e: update current ID_TRANSFER */
		
		// update alasan keluar dan jam keluar 0 id history sebelumnya 
		$this->db->query("UPDATE t_history_ranap a,(select max(ID) maxid from t_history_ranap 
		where ID_ADMISSION='".$ida."' and STATUSID=1) b
		set a.TGL_KELUARRS='', a.ALASAN_KELUAR=0,a.MOD_DATE='".datenow()."',a.MOD_BY='".session()->get('idp')."' where a.ID=b.maxid");
		
		/* get latest id statusid=1*/
		$qget_his = $this->db->query("select * from t_history_ranap where ID_ADMISSION='".$ida."' and STATUSID=1 order by ID DESC limit 1");
		$rget_his = $qget_his->getRowArray();

		if (empty($rget_his)) {
    $this->db->transRollback();
    return 'Data history ranap tidak ditemukan untuk ID_ADMISSION: ' . $ida;
		}

		$idruang_latest = $rget_his['IDRUANG'] ?? '';
		$nott_latest = $rget_his['NOTT'] ?? '';
		$kelasrawat_latest= $rget_his['KELAS_RAWAT'] ?? '';
		
		
		if (($rget_his['ALASAN_MASUK'] ?? 0) == 5 || ($rget_his['ALASAN_MASUK'] ?? 0) == 6) {
			$qget_his1 = $this->db->query("select * from t_history_ranap where  ID_ADMISSION='".$ida."' AND ID < ".@$rget_his['ID']." and STATUSID=1 order by ID DESC limit 1");
			$rget_his1 = $qget_his1->getRowArray();
			$idruang_asal_mutasi =@$rget_his1['IDRUANG'];
			$nott_asal_mutasi =@$rget_his1['NOTT'];
			$tgl_pindah = @$rget_his1['TGL_KELUARRS'];
			$nip_pindah = @$rget_his1['NIP'];
		} else {
			$idruang_asal_mutasi ='';
			$nott_asal_mutasi ='';
			$tgl_pindah = '';
			$nip_pindah ='';
		}
		
		
		// update t_admission dengan mengambil kondisi t_history_ranap terakhir set idruang, nott, alasan masuk, alasan keluar dan jam keluar 0
		$data_upd2 = array('IDRUANG'=>$idruang_latest,
			'NOTT'=>$nott_latest,
			'KELAS_RAWAT'=>$kelasrawat_latest,
			'IDRUANG_ASAL'=>$idruang_asal_mutasi,
			'NOTT_ASAL'=>$nott_asal_mutasi,
			'TGL_MASUKRS'=>@$rget_his['TGL_MASUKRS'],
			'TGL_KELUARRS'=>'',
			'ALASAN_MASUK'=>@$rget_his['ALASAN_MASUK'],
			'ALASAN_KELUAR'=>0,
			'TGL_PINDAH'=>$tgl_pindah,
			'NIP_PINDAH'=>$nip_pindah,
			'DOKTERPJ'=>@$rget_his['DOKTERPJ'],
			'MOD_BY'=>session()->get('idp'),'MOD_DATE'=>datenow(),'STATUSID'=>1);

			$this->db->table('t_admission')->where('ID_ADMISSION', $ida)->update($data_upd2);

				$this->db->transCommit();
			} catch(\Exception $e){
				$this->db->transRollback();
				return $e->getMessage();
			}

			return redirect()->to(base_url().'registrasi/editpasien_ranap?ida='.$ida.'');
		
	}
	//e: pendaftaran ranap

	//s: data pasien rawat inap
	public function datapasienrawatinap()
	{
		$menuid = 124;
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		if (!$this->mapp->have_menu_access(session()->get('levelid'), $menuid)) {
			return redirect()->to(base_url('warning/alert/2'));
		}
		
		$data['content_title'] = 'Data Pasien Rawat Inap';
		$data['menunav'] =  $this->lapp->menu_navigation(3);
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['add_js'] = '';
		return view($this->vfolder.'/pasien_ranap_view', $data);
	}

	public function pasien_getdata_ranap()
	{
		$tbl = "t_admission a";
		$column_order = [null,null,'a.TGL_MASUKRS_AWAL','b.NOMR','a.NORAWAT','b.NAMA','b.ALAMAT','b.TGLLAHIR','a.DOKTERPJ','c.NAMA','a.ALASAN_MASUK','a.ALASAN_KELUAR','f.TGL_MASUKRS','f.TGL_KELUARRS','e.NAMA','e.NAMA','a.PJ_1','a.ALAMATPJ_1','a.TELP_PJ1','a.NIP'];
		$column_search = ['a.TGL_MASUKRS_AWAL','b.NOMR','a.NORAWAT','b.NAMA','b.ALAMAT','b.TGLLAHIR','a.DOKTERPJ','c.NAMA','a.ALASAN_MASUK','a.ALASAN_KELUAR','f.TGL_MASUKRS','f.TGL_KELUARRS','e.NAMA','a.PJ_1','a.ALAMATPJ_1','a.TELP_PJ1','a.NIP'];
		// $column_order = ['a.TGL_MASUKRS_AWAL','b.NOMR','a.NORAWAT','b.NAMA','a.DOKTERPJ','b.ALAMAT','b.TGLLAHIR','e.NAMA','c.NAMA'];
		// $column_search = ['a.TGL_MASUKRS_AWAL','b.NOMR','a.NORAWAT','b.NAMA','a.DOKTERPJ','b.ALAMAT','b.TGLLAHIR','e.NAMA','c.NAMA'];
		$order = ['f.TGL_MASUKRS ' => 'DESC'];
		$addwhere = ['f.STATUSID!=' => '0'];
		// if ($this->request->getPost()) {
			$lists = $this->mranap->get_dt_ranap($tbl, $column_search, $column_order, $order, $addwhere);
			$data = [];
			$no = $this->request->getPost("start");
			foreach ($lists as $arow) {
				$no++;
				$row = [];
				
				if (trim($arow->DOKTERPJ)!='') {
					$nama_dokter = $this->simrs->get_nama_karyawan($arow->DOKTERPJ);
				} else {
					$nama_dokter = '';
				}

				if($arow->IDKECAMATAN!='') {
					$qkec = $this->mapp->qkecamatan($arow->IDKECAMATAN);
					if ($qkec->getNumRows() > 0) {
						$rkec = $qkec->getResultArray();
						$namakecamatan = 'Kec. '.@$rkec[0]['NAMAKECAMATAN'];
					} else {
						$namakecamatan = '';
					}
				}    
				
				if ($arow->KDCARABAYAR=='2') {
					$btn_sep = (trim($arow->NOSEP)!='')?
					'<a href="'.base_url().'bpjsvclaim/print_sep?sep='.$arow->NOSEP.'" target="_blank" class="btn btn-xs btn-default"><i class="fa fa-print"></i> Cetak SEP</a>':
					'<a href="'.base_url().'registrasi/buat_sep_ranap?idp='.$arow->IDXPASIEN.'&idx='.$arow->IDXDAFTAR.'&print=ok" target="_blank" class="btn btn-xs btn-info">Buat SEP</a>';
				
					} else {
					$btn_sep = '';
				}

				$shortcut_medis = '<div class="btn-group"><a data-toggle="dropdown" class="btn btn-sm btn-outline-success dropdown-toggle ">
					Cetak Surat</a> 
					<div class="dropdown-menu ">
					<a class="dropdown-item text-yellow" href="'.base_url().'registrasi/surat_masukrs?ida='.$arow->ID_ADMISSION.'" target="_blank">1.Surat Pengantar MRS</a>
					<a class="dropdown-item text-yellow" href="'.base_url().'registrasi/surat_generalconsent?ida='.$arow->ID_ADMISSION.'" target="_blank">2.General Consent</a>
					<a  class="dropdown-item text-yellow" href="'.base_url().'registrasi/surat_hakkewajibanpasien?ida='.$arow->ID_ADMISSION.'" target="_blank">3.Hak & Kewajiban Pasien</a>
					<a  class="dropdown-item text-yellow" href="'.base_url().'registrasi/surat_rahasiakedokteran?ida='.$arow->ID_ADMISSION.'" target="_blank">4.Srt Rahasia Kedokteran</a>
					<a class="dropdown-item text-yellow" href="'.base_url().'registrasi/form_diagnosa_awal?ida='.$arow->ID_ADMISSION.'" target="_blank">5.Form Ket Diagnosa Awal</a>
					<a class="dropdown-item text-yellow" href="'.base_url().'cetak/cetak_gelang_pasien?idp='.$arow->IDXPASIEN.'" target="_blank">6.Cetak Label Gelang</a>
					</div></div>';
				
				if  ($arow->IS_TITIPAN==1) {
					$titipan = '<span class="badge bg-success">Titipan</span>';
				} else {
					$titipan = '';
				}

				if ($arow->TGL_KELUARRS!='' AND $arow->TGL_KELUARRS!='0000-00-00 00:00:00' ) {
					$tglkeluar = $arow->TGL_KELUARRS;
				} else {
					$tglkeluar=  datenow();
				}

				$jml_hari = $this->simrs->jmlhari($arow->TGL_MASUKRS_AWAL,$tglkeluar,$arow->KDCARABAYAR);

				$btn_edit = '<br><a href="'.base_url().'registrasi/editpasien_ranap?ida='.$arow->ID_ADMISSION.'" class="btn btn-sm btn-info"><i class="fas fa-pen"></i></a>';
				if($jml_hari <  1) { 
					$btn_edit .='&nbsp; <button type="button" class="btn btn-danger btn-sm" 
					title="Hapus Admission" id="btnbatal" kode="'.$row->ID_ADMISSION.'"><i class="fa fa-times"></i></button> &nbsp;';
				} 
				$btn_edit .='&nbsp; <button type="button" class="btn btn-warning btn-sm" title="Cetak Photo Pasien" id="btnphoto" 
				onClick="popUp(\''.base_url().'registrasi/print_photo_pasien/'.$arow->ID.'\')"><i class="fas fa-image"></i></button>';
				$qmasuk = $this->mranap->qstatusmasukranap($arow->ALASAN_MASUK);
				if ($qmasuk->getNumRows() > 0 ) {
					$rmasuk = $qmasuk->getResultArray();
					$alasan_masuk =  @$rmasuk[0]['NAMASTATUS'];
				} else {
					$alasan_masuk = '';
				}

				if (trim($arow->ALASAN_KELUAR)!='' && $arow->ALASAN_KELUAR!=0) {
					$qkeluar = $this->mranap->qstatuskeluarranap($arow->ALASAN_KELUAR);
					// $qkeluar->getNumRows() > 0 ) {	
					$rkeluar = $qkeluar->getResultArray();
					$alasan_keluar =  @$rkeluar[0]['NAMASTATUS'];
				} else {
					$alasan_keluar = '';
				}

				$row[0] = $no;
				$row[1] = $shortcut_medis.' '.$btn_edit.' '.$btn_sep;
				$row[2] = dateformatindo($arow->TGL_MASUKRS_AWAL,92);
				$row[3] = $arow->NOMR;
				$row[4] = $arow->NORAWAT;
				$row[5] =  $arow->TITLE.' '.html_decode($arow->namapasien).' &nbsp;  <span class="badge bg-primary">'.$arow->JENISKELAMIN.'</span><br>'.$titipan;
				$row[6] =  $arow->ALAMAT.' '.$namakecamatan ;
				$row[7] =  dateformatindo($arow->TGLLAHIR,71);
				$row[8] =  $nama_dokter ;
				$row[9] = $arow->carabayar.' / '.$arow->kelas_asal;
				$row[10] = $alasan_masuk;
				$row[11] = $alasan_keluar;
				$row[12] = dateformatindo($arow->TGL_MASUKRS,92);
				$row[13] = date_empty_1970(dateformatindo($arow->TGL_KELUARRS,92));
				$row[14] = $arow->namakamar.' / '.$arow->NOTT;
				$row[15] = $jml_hari;
				$row[16] = $arow->PJ_1;
				$row[17] = $arow->ALAMATPJ_1;
				$row[18] = $arow->TELP_PJ1;
				$row[19] = $this->simrs->get_nama_karyawan($arow->NIP);
				$data[] = $row;
			}
			$output = [
				"draw" => $this->request->getPost('draw'),
				"recordsTotal" => $this->mranap->count_all_ranap($tbl, $addwhere),
				"recordsFiltered" => $this->mranap->count_filtered_ranap($tbl, $column_search, $column_order, $order, $addwhere),
				"data" => $data
			];
			echo json_encode($output);
		// }
	}

	public function editpasien_ranap() {
		$menuid = 124;
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		if (!$this->mapp->have_menu_access(session()->get('levelid'), $menuid)) {
			return redirect()->to(base_url('warning/alert/2'));
		}
		
		$data['content_title'] = 'Edit Pendaftaran Pasien Rawat Inap';
		$data['menunav'] =  $this->lapp->menu_navigation(3);
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['add_js'] = '';
		return view($this->vfolder.'/editpasien_ranap_view', $data);
	}
	
	//e: data pasien rawat inap

	// s: edit history ranap 
  public function edit_history_ranap() {
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}
		 $data['add_js'] = '';
		 $data['content_title'] ='Edit History Ranap';
		return view($this->vfolder.'/edit_history_ranap_view',$data);	
	}

	public function edit_history_ranap_save() {
		if ($this->request->getPost('simpan')) :
			/* THE STEPS :
				1. update t_admission jika latest history
				2. update t_history_ranap
				3. update t_billranap. / t_billing_detail
				4. update t_bayarranap / t_billing
			*/
			$this->db->transBegin();
			try {
					$idkelompok_pasien = $this->request->getPost('txtidkelompok_pasien');
					$tgl_masuk = date_saveto_db($this->request->getPost('txttgl_masuk'));
					$tgl_keluar = ($this->request->getPost('txttgl_keluar') && $this->request->getPost('txttgl_keluar')!='')?date_saveto_db($this->request->getPost('txttgl_keluar')):'';
				
					$alasan_keluar = $this->request->getPost('selkeluar');
				
					$tarif = $this->simrs->get_tarif_nominal($this->request->getPost('txtkodetarif'),$this->request->getPost('txtidkelompok_pasien'));
					
					if ($this->request->getPost('seljenis_jaminan') >= 2) {
					$status='LUNAS';
					$status_bayar='LUNAS';
					} else {
					$status='BELUM';
					$status_bayar='BELUM';
					} 
					
					//get no billing
					$qmax = $this->db->query("select NORAWAT from t_billing where IDXDAFTAR='".$this->request->getPost('txtidxdaftar')."' and IDXPASIEN='".$this->request->getPost('txtidxpasien')."' limit 1");
						if ($qmax->getNumRows() > 0 ) {
								$rbill = $qmax->getResultArray();
								$nobill = @$rbill[0]['NORAWAT'];
						} 
					
					/* select max history */
					$qmax = $this->db->query("select max(ID) idhis from t_history_ranap where ID_ADMISSION='".$this->request->getPost('txtida')."' and IDXPASIEN='".$this->request->getPost('txtidxpasien')."' and STATUSID=1 limit 1");  
					$rmax = $qmax->getResultArray();
					if ($rmax[0]['idhis']==trim($this->request->getPost('txtidhis'))){ 
						if ($alasan_keluar=='5' || $alasan_keluar=='6') {
							
							if ($this->request->getPost('selkeluar')=='5') {
								$alasan_masuk_new = '6';
							} else if ($this->request->getPost('selkeluar')=='6'){
								$alasan_masuk_new = '7';
							}
					
							if ($this->request->getPost('seljenis_jaminan') >= 2) {
							$status='LUNAS';
							$status_bayar='LUNAS';
							} else {
							$status='BELUM';
							$status_bayar='BELUM';
							} 
							
							$data_upd = array('IDRUANG'=>$this->request->getPost('txtidruang1'),
							'NOTT'=>$this->request->getPost('txtnott1'),
							'KELAS_RAWAT'=>$this->request->getPost('txtkelas_perawatan1'),
							'KDCARABAYAR'=>$this->request->getPost('seljenis_jaminan'),
							'NOKARTU'=>$this->request->getPost('txtnokartu1'),
							'IDRUANG_ASAL'=>$this->request->getPost('txtidruang'),
							'NOTT_ASAL'=>$this->request->getPost('txtnott'),
							'ALASAN_KELUAR'=>$this->request->getPost('selkeluar'),
							'CATATAN'=>$this->request->getPost('txtcatatan'),
							'DOKTERPULANG'=>$this->request->getPost('txtkddokter_pj'),
							'TGL_PINDAH'=>$tgl_keluar,
							'NIP_PINDAH'=>session()->get('idp'),
							'MOD_BY'=>session()->get('idp'),
							'MOD_DATE'=>datenow()
							);
							
							$this->db->table('t_admission')->where('ID_ADMISSION', $this->request->getPost('txtida'))->update($data_upd);
								//print_r($data_upd);
								
								//update akomodasi lama
							
								$data_upd_ako = array('SELESAI'=>$tgl_keluar,'QTY'=>$qty,'MOD_BY'=>session()->get('idp'),'NOD_DATE'=>datenow());
							
								$this->db->table('t_billing_detail')->where(array('ID_ADMISSION'=>$this->request->getPost('txtida'),'IDTARIF'=>$this->request->getPost('txtkodetarif_awal'),'IDHISRANAP'=>$this->request->getPost('txtidhis')))->update($data_upd_ako); 
										//print_r($data_upd_ako);

							/* update history ranap */
							$data_upd_his = array('TGL_KELUARRS'=>$tgl_keluar,'ALASAN_KELUAR'=>$this->request->getPost('selkeluar'),
							'MOD_BY'=>session()->get('idp'),'MOD_DATE'=>datenow());
						
							$this->db->table('t_history_ranap')->where('ID', $this->request->getPost('txtidhis'))->update($data_upd_his);
							//print_r($data_upd_his);


							/* insert into tbl histori ranap */

							$data_ins1 = array('ID_ADMISSION'=>$this->request->getPost('txtida'),
							'IDXDAFTAR'=>$this->request->getPost('txtidxdaftar'),
							'IDXPASIEN'=>$this->request->getPost('txtidxpasien'),
							'KDCARABAYAR'=>$this->request->getPost('seljenis_jaminan'),
							'NOKARTU'=>$this->request->getPost('txtnokartu1'),
							'IDRUANG'=>$this->request->getPost('txtidruang1'),
							'NOTT'=>$this->request->getPost('txtnott1'),
							'KELAS_RAWAT'=>$this->request->getPost('txtkelas_perawatan1'),
							'TGL_MASUKRS'=>$tgl_keluar,
							'ALASAN_MASUK'=>$alasan_masuk_new,
							'NIP'=>session()->get('idp'),
							'DOKTERPJ'=>$this->request->getPost('txtkddokter_pj'),
							'STATUSID'=>1,
							'CATATAN'=>$this->request->getPost('txtcatatan'),
							'CREATED_DATE'=>datenow()
							);
									
							$this->db->table('t_history_ranap')->insert($data_ins1);
							
							//print_r($data_ins1);
							
							$qmaxhis1 = $this->db->query("select max(ID) maxid from t_history_ranap where ID_ADMISSION='".$this->request->getPost('txtida')."' and STATUSID=1 limit 1");
							$rhismax1 = $qmaxhis1->getResultArray();
							$idhisranap = @$rhismax1[0]['maxid'];
							
							//insert to billing detail
							$data_bill = array('IDTARIF'=>$this->request->getPost('txtkodetarif_awal'),	
							'ID_ADMISSION'=>$this->request->getPost('txtida'),	
							'IDXPASIEN'=>$this->request->getPost('txtidxpasien'),
							'SHIFT'=>1,	
							'NIP'=>session()->get('idp'),	
							'IDXDAFTAR'=>$this->request->getPost('txtidxdaftar'),	
							'NORAWAT'=>@$nobill,	
							'KDDOKTER'=>$this->request->getPost('txtkddokterpj'),	
							'KETERANGAN'=>'',	
							'STATUS'=>$status,	
							'CARABAYAR'=>$this->request->getPost('seljenis_jaminan'),	
							'QTY'=>1,
							'UNIT'=>1,	
							'TARIFRS'=>@$tarif,	
							'IDRUANG'=>$this->request->getPost('txtidruang1'),	
							'NOTT'=>	$this->request->getPost('txtnott1'),
							'MULAI'=>$tgl_keluar,
							'IDHISRANAP'=>$idhisranap,
							'JENIS_LAYANAN'=>4,
							'TANGGAL'=>curdate(),
							'CREATED_DATE'=>datenow()	
							);

							$this->db->table('t_billing_detail')->insert($data_bill);
							//print_r($data_bill);
							
						} else { //else bukan selain pindah ruang / mutasi
							
							//do update t_admission
							$data_upd1 = array(
							'KDCARABAYAR'=>$this->request->getPost('seljenis_jaminan'),
							'NOKARTU'=>$this->request->getPost('txtnokartu'),
							'IDRUANG'=>$this->request->getPost('txtidruang'),
							'NOTT'=>$this->request->getPost('txtnott'),
							'KELAS_RAWAT'=>$this->request->getPost('txtkelas_perawatan'),
							'TGL_MASUKRS'=>$tgl_masuk,
							'TGL_KELUARRS'=>$tgl_keluar,
							'ALASAN_MASUK'=>$this->request->getPost('selmasuk'),
							'ALASAN_KELUAR'=>$this->request->getPost('selkeluar'),
							'CATATAN'=>$this->request->getPost('txtcatatan'),
							'MOD_BY'=>session()->get('idp'),
							'MOD_DATE'=>datenow()
							);
							
							$this->db->table('t_admission')->where('ID_ADMISSION', $this->request->getPost('txtida'))->update($data_upd1); 
							
							$data_upd2 = array(
							'KDCARABAYAR'=>trim($this->request->getPost('seljenis_jaminan')),
							'NOKARTU'=>trim($this->request->getPost('txtnokartu')),
							'IDRUANG'=>trim($this->request->getPost('txtidruang')),
							'NOTT'=>trim($this->request->getPost('txtnott')),
							'KELAS_RAWAT'=>trim($this->request->getPost('txtkelas_perawatan')),
							'TGL_MASUKRS'=>$tgl_masuk,
							'TGL_KELUARRS'=>$tgl_keluar,
							'ALASAN_MASUK'=>$this->request->getPost('selmasuk'),
							'ALASAN_KELUAR'=>$this->request->getPost('selkeluar'),
							'STATUSID'=>1,
							'MOD_BY'=>session()->get('idp'),
							'CATATAN'=>$this->request->getPost('txtcatatan'),
							'MOD_DATE'=>datenow()
							);
							
					
							$this->db->table('t_history_ranap')->where('ID', $this->request->getPost('txtidhis'))->update($data_upd2); 
							
							$data_upd3 = array(
							'IDTARIF'=>trim($this->request->getPost('txtkodetarif')),
							'NORAWAT'=>@$nobill,
							'KDDOKTER'=>$this->request->getPost('txtkddokterpj'),	
							'SHIFT'=>1,	
							'MULAI'=>$tgl_masuk,
							'SELESAI'=>$tgl_keluar,
							'STATUS'=>$status,
							'CARABAYAR'=>trim($this->request->getPost('seljenis_jaminan')),
							'QTY'=>1,
							'UNIT'=>1,	
							'TARIFRS'=>@$tarif,
							'IDRUANG'=>trim($this->request->getPost('txtidruang')),
							'NOTT'=>trim($this->request->getPost('txtnott')),
							'JENIS_LAYANAN'=>4,
							'MOD_BY'=>session()->get('idp'),
							'MOD_DATE'=>datenow()
							);

						
							$this->db->table('t_billing_detail')->where('IDHISRANAP', $this->request->getPost('txtidhis'))->update( $data_upd3); 
						} //e: not pindah ruang / naik kelas
						
					} else {
						//no update admission	
						//update current id history and next id history
						$data_upd2 = array(
						'KDCARABAYAR'=>trim($this->request->getPost('seljenis_jaminan')),
						'NOKARTU'=>trim($this->request->getPost('txtnokartu')),
						'IDRUANG'=>trim($this->request->getPost('txtidruang')),
						'NOTT'=>trim($this->request->getPost('txtnott')),
						'KELAS_RAWAT'=>trim($this->request->getPost('txtkelas_perawatan')),
						'TGL_MASUKRS'=>$tgl_masuk,
						'TGL_KELUARRS'=>$tgl_keluar,
						'ALASAN_MASUK'=>$this->request->getPost('selmasuk'),
						'ALASAN_KELUAR'=>$this->request->getPost('selkeluar'),
						'STATUSID'=>1,
						'MOD_BY'=>session()->get('idp'),
						
						'CATATAN'=>$this->request->getPost('txtcatatan'),
						'MOD_DATE'=>datenow()
						);
							
						$this->db->table('t_history_ranap')->where('ID', $this->request->getPost('txtidhis'))->update($data_upd2); 
							//update current id billranap and next id billranap
						$data_upd3 = array(
						'IDTARIF'=>trim($this->request->getPost('txtkodetarif')),
						'NORAWAT'=>@$nobill,
						'MULAI'=>$tgl_masuk,
						'SELESAI'=>$tgl_keluar,
						'STATUS'=>$status,
						'CARABAYAR'=>trim($this->request->getPost('seljenis_jaminan')),
						'QTY'=>1,
						'TARIFRS'=>@$tarif[0]['tarif'],
						'IDRUANG'=>trim($this->request->getPost('txtidruang')),
						'NOTT'=>trim($this->request->getPost('txtnott')),
						'JENIS_LAYANAN'=>4,
						'MOD_BY'=>session()->get('idp'),
						'MOD_DATE'=>datenow()
						);
						$this->db->table('t_billing_detail')->where('IDHISRANAP', $this->request->getPost('txtidhis'))->update($data_upd3); 
					}
				
			if ($this->db->transStatus() === false) {
				print_r($this->db->error());
				$this->db->transRollback();
				exit('Query gagal');
			}

			$this->db->transCommit();
			} catch(\Exception $e){
			$this->db->transRollback();
			return $e->getMessage();
			}
		
				
			echo '<script type="text/javascript"> alert(\'Simpan Data Sukses\');
			if (window.opener && !window.opener.closed) {
					window.opener.location.reload();
					}  window.close();
			</script>';	
		endif;
	}
	//e : edit history ranap

	public function ranap_edit_carabayar_save() {
		if ($this->request->getPost('simpan1')) :
		
		//$tarif = $this->lportal->getTarif($this->request->getPost('txtkodetarif_awal'));
		$tarif = $this->simrs->get_tarif_nominal($this->request->getPost('txtkodetarif'),$this->request->getPost('txtidkelompok_pasien'));
		
		if ($this->request->getPost('txtkdcarabayar') >= 2) {
	 	$status='LUNAS';
	 	$status_bayar='LUNAS';
		} else {
	 	$status='BELUM';
	 	$status_bayar='BELUM';
		} 
	  
	    $a = datediff_($tgl_masuk, datenow());
        $qty = ($a[2]<=1)?1:$a[2];
		
		//update akomodasi lama selesai dengan menghitung lama rawat
		//$this->db->query("update t_billing set SELESAI=NOW(),STATUS='".$status."',MOD_DATE=NOW(),MOD_BY='".session()->get('idp')."' where ID_ADMISSION='".$this->request->getPost('txtida')."' and KODETARIF='".$this->request->getPost('txtkodetarif_awal')."'"); 
		$this->db->table('t_billing_detail')
    ->where('ID_ADMISSION', $this->request->getPost('txtida'))
    ->where('IDTARIF', $this->request->getPost('txtkodetarif_awal'))
    ->update([
        'SELESAI'  => datenow(),
        'STATUS'   => $status,
        'MOD_DATE' => datenow(),
        'MOD_BY'   => session()->get('idp'),
    ]);



		//insert akomodasi baru dengan cara bayar baru
		$data_ins = array(
			'ID_ADMISSION'=>	$this->request->getPost('txtida'),
			'IDTARIF'=>$this->request->getPost('txtkodetarif_awal'),	
			'IDXDAFTAR'=>$this->request->getPost('txtidxdaftar'),	
			'IDXPASIEN'=>	$this->request->getPost('txtidxpasien'),	
			'KDPOLY'	=>$this->request->getPost('klinik_asal'),
			'SHIFT'=>1,	
			'NIP'=>session()->get('idp'),	
			'NORAWAT'	=>$nobill,
			'KDDOKTER'=>$this->request->getPost('txtkddokter_pj'),
			'STATUS'=>$status,
			'CARABAYAR'=>$this->request->getPost('seljenis_jaminan'),	
			'QTY'=>1,	
			'UNIT'=>1,
			'TARIFRS'=>@$tarif,
			'IDRUANG'=>$this->request->getPost('txtidruang_awal'),
			'NOTT'=>	$this->request->getPost('txtnott_awal'),
			'TANGGAL'=>curdate(),
			'MULAI'=>datenow(),
			'CREATED_DATE'=>datenow()
			);
			$this->db->table('t_billing_detail')->insert($data_ins);
			
		//update cara bayar tabel admisi
		//$this->db->query("update t_admission set  KDCARABAYAR='',NOKARTU='' where ID_ADMISSION=''");
		$idAdmission = $this->request->getPost('txtida');
		$nokartu = trim($this->request->getPost('txtnokartu'));
		$this->db->table('t_admission')
			->where('ID_ADMISSION', $idAdmission)
			->update([
					'KDCARABAYAR' => $this->request->getPost('seljenis_jaminan'),
					'NOKARTU'     => $nokartu,
			]);

		
		//update cara bayar di history ranap
		//$this->db->query("update t_history_ranap set KDCARABAYAR='',NOKARTU='' where ID_ADMISSION=''");
		$this->db->table('t_history_ranap')
			->where('ID_ADMISSION', $idAdmission)
			->update([
					'KDCARABAYAR' => $this->request->getPost('seljenis_jaminan'),
					'NOKARTU'     => $nokartu,
			]);

			
			
				echo '<script type="text/javascript"> alert(\'Edit Carabayar Sukses\'); 
				window.location="'.base_url().'registrasi/editpasien_ranap?ida='.$this->request->getPost('txtida').'";
				
				</script>';
				
				
			endif;
	}
	
	public function ranap_keluar_save() {
		/* THE STEPS :
		1. UPDATE STATUS JADI KELUAR / AKTIF ( JIKA MUTASI (5), NAIK TURUN KELAS(6) ), ALASAN KELUAR, TGL KELUAR, di table T_ADMISSION 
		2.  SET AKOMODASI AWAL JADI SELESAI / INSERT AKOMODASI BARU DI BILL RANAP JIKA MUTASI (5), NAIK TURUN KELAS(6)
		3. INSERT INTO TABEL HISTORI RANAP
		
		*/
		if ($this->request->getPost('simpan3')) :

			$this->db->transBegin();
			try {
			$idkelompok_pasien = @$this->request->getPost('txtidkelompok_pasien');		
			$tgl_masuk = date_saveto_db($this->request->getPost('txttgl_masuk'));
			$tgl_keluar = date_saveto_db($this->request->getPost('txttgl_keluar'));
			
			$alasan_keluar = $this->request->getPost('selkeluar');
			//$tarif = $this->lportal->getTarif($this->request->getPost('txtkodetarif1'));
			$tarif = $this->simrs->get_tarif_nominal($this->request->getPost('txtkodetarif_awal'),@$idkelompok_pasien);
			
			if ($this->request->getPost('txtkdcarabayar_awal') >= 2) {
			$status='LUNAS';
			$status_bayar='LUNAS';
			} else {
			$status='BELUM';
			$status_bayar='BELUM';
			} 
			
				$a = datediff_($tgl_masuk, $tgl_keluar);
				$qty = ($a[2]<=1)?1:$a[2];
			
			//get no billing
			$qmax = $this->db->query("select NORAWAT from t_billing where IDXDAFTAR='".$this->request->getPost('txtidxdaftar')."' limit 1");
			if ($qmax->getNumRows() > 0 ) {
				$rbill = $qmax->getResultArray();
				$nobill = @$rbill[0]['NORAWAT'];
			} 
			
			
			if ($alasan_keluar=='5' || $alasan_keluar=='6') {
				
				if ($this->request->getPost('selkeluar')=='5') {
				$alasan_masuk_new = '6';
				} else if ($this->request->getPost('selkeluar')=='6'){
				$alasan_masuk_new = '7';
				}
			
				if ($this->request->getPost('txtkdcarabayar_awal') >= 2) {
				$status='LUNAS';
				$status_bayar='LUNAS';
				} else {
				$status='BELUM';
				$status_bayar='BELUM';
				} 
				
				$data_upd = array('IDRUANG'=>$this->request->getPost('txtidruang1'),
				'NOTT'=>$this->request->getPost('txtnott1'),
				'KELAS_RAWAT'=>$this->request->getPost('txtkelas_perawatan1'),
				'KDCARABAYAR'=>$this->request->getPost('txtkdcarabayar_awal'),
				'NOKARTU'=>$this->request->getPost('txtnokartu1'),
				'IDRUANG_ASAL'=>$this->request->getPost('txtidruang_awal'),
				'NOTT_ASAL'=>$this->request->getPost('txtnott_awal'),
				'ALASAN_KELUAR'=>$this->request->getPost('selkeluar'),
				'CATATAN'=>$this->request->getPost('txtcatatan'),
				'DOKTERPULANG'=>$this->request->getPost('dokterpj2'),
				'TGL_MASUKRS'=>$tgl_keluar,
				'TGL_PINDAH'=>$tgl_keluar,
				'NIP_PINDAH'=>session()->get('idp'),
				'MOD_BY'=>session()->get('idp'),
				'STATUSID'=>1,
				'MOD_DATE'=>datenow());

				
				$this->db->table('t_admission')->where('ID_ADMISSION', $this->request->getPost('txtida'))->update($data_upd); 
				//print_r($data_upd);

				//update akomodasi lama
				
				$data_upd_ako = array('SELESAI'=>$tgl_keluar,'QTY'=>$qty,'MOD_BY'=>session()->get('idp'),'MOD_DATE'=>datenow());
				$this->db->table('t_billing_detail')->where(array('ID_ADMISSION'=>$this->request->getPost('txtida'),'IDTARIF'=>$this->request->getPost('txtkodetarif_awal'),
				'IDHISRANAP'=>$this->request->getPost('txtidhis')))->update($data_upd_ako); 
				//print_r($data_upd_ako);

				/* update history ranap */
				$data_upd_his = array('TGL_KELUARRS'=>$tgl_keluar,'ALASAN_KELUAR'=>$this->request->getPost('selkeluar'),
				'MOD_BY'=>session()->get('idp'),'MOD_DATE'=>datenow());
				$this->db->table('t_history_ranap')->where('ID', $this->request->getPost('txtidhis'))->update($data_upd_his);
				//print_r($data_upd_his);


				/* insert into tbl histori ranap */

				$data_ins1 = array('ID_ADMISSION'=>$this->request->getPost('txtida'),
				'IDXDAFTAR'=>$this->request->getPost('txtidxdaftar'),
				'IDXPASIEN'=>$this->request->getPost('txtidxpasien'),
				'KDCARABAYAR'=>$this->request->getPost('seljenis_jaminan'),
				'NOKARTU'=>$this->request->getPost('txtnokartu1'),
				'IDRUANG'=>$this->request->getPost('txtidruang1'),
				'NOTT'=>$this->request->getPost('txtnott1'),
				'KELAS_RAWAT'=>$this->request->getPost('txtkelas_perawatan1'),
				'TGL_MASUKRS'=>$tgl_keluar,
				'ALASAN_MASUK'=>$alasan_masuk_new,
				'NIP'=>session()->get('idp'),
				'DOKTERPJ'=>$this->request->getPost('txtkddokter_pj'),
				'STATUSID'=>1,
				'CATATAN'=>$this->request->getPost('txtcatatan'),
				'CREATED_DATE'=>datenow()
				);
						
				$this->db->table('t_history_ranap')->insert($data_ins1);
				
				//print_r($data_ins1);
				
				$qmaxhis1 = $this->db->query("select max(ID) maxid from t_history_ranap where ID_ADMISSION='".$this->request->getPost('txtida')."' AND STATUSID=1 limit 1");
				$rhismax1 = $qmaxhis1->getResultArray();
				$idhisranap = @$rhismax1[0]['maxid'];
				
				//insert to bill ranap
				$data_bill = array('IDTARIF'=>$this->request->getPost('txtkodetarif_awal'),	
				'ID_ADMISSION'=>$this->request->getPost('txtida'),	
				'IDXDAFTAR'=>$this->request->getPost('txtidxdaftar'),	
				'IDXPASIEN'=>$this->request->getPost('txtidxpasien'),
				'KDPOLY'=>$this->request->getPost('klinik_asal'),	
				'SHIFT'=>1,	
				'NIP'=>session()->get('idp'),
				'NORAWAT'=>@$nobill,	
				'KDDOKTER'=>$this->request->getPost('dokterpj2'),	
				'KETERANGAN'=>'',	
				'STATUS'=>$status,	
				'CARABAYAR'=>$this->request->getPost('seljenis_jaminan'),	
				'QTY'=>1,
				'UNIT'=>1,	
				'TARIFRS'=>@$tarif,	
				'IDRUANG'=>$this->request->getPost('txtidruang1'),	
				'NOTT'=>	$this->request->getPost('txtnott1'),
				'MULAI'=>$tgl_keluar,
				'IDHISRANAP'=>$idhisranap,
				'TANGGAL'=>curdate(),
				'CREATED_DATE'=>datenow()
				);

		
				$this->db->table('t_billing_detail')->insert($data_bill);
				//print_r($data_bill);

		} else { //else bukan selain pindah ruang / mutasi
			
			$data_upd = array('TGL_KELUARRS'=>$tgl_keluar,'ALASAN_KELUAR'=>$this->request->getPost('selkeluar'),
			'DOKTERPULANG'=>$this->request->getPost('dokterpj2'),'MOD_BY'=>session()->get('idp'),'NIP_KELUAR'=>session()->get('idp'),'STATUSID'=>2,'MOD_DATE'=>datenow());
			$this->db->table('t_admission')->where('ID_ADMISSION', $this->request->getPost('txtida'))->update($data_upd); 
		  
		  // $this->db->query("update t_billing_detail set SELESAI=NOW(),QTY='".$qty."',STATUS='".$status."' where ID_ADMISSION='".$this->request->getPost('txtida')."' AND IDTARIF='".$this->request->getPost('txtkodetarif_awal')."' and IDHISRANAP='".$this->request->getPost('txtidhis')."'");
				
			// $db = \Config\Database::connect();

			// update t_billing_detail
			$this->db->table('t_billing_detail')
				->where('ID_ADMISSION', $this->request->getPost('txtida'))
				->where('IDTARIF', $this->request->getPost('txtkodetarif_awal'))
				->where('IDHISRANAP', $this->request->getPost('txtidhis'))
				->update([
						'SELESAI' => datenow(),
						'QTY'     => $qty,
						'STATUS'  => $status
				]);


				/* s: update history ranap */
					//$this->db->query("update t_history_ranap set TGL_KELUARRS='".$tgl_keluar."',ALASAN_KELUAR='".$this->request->getPost('selkeluar')."',MOD_DATE=NOW(),MOD_BY='".session()->get('idp')."',CATATAN='".$this->request->getPost('txtcatatan')."' where ID='".$this->request->getPost('txtidhis')."'");
				// update t_history_ranap
				$this->db->table('t_history_ranap')
					->where('ID', $this->request->getPost('txtidhis'))
					->update([
							'TGL_KELUARRS'   => $tgl_keluar,
							'ALASAN_KELUAR'  => $this->request->getPost('selkeluar'),
							'MOD_DATE'      => datenow(),
							'MOD_BY'        => session()->get('idp'),
							'CATATAN'       => $this->request->getPost('txtcatatan')
					]);

			
		}
			
			if ($this->db->transStatus() === false) {
				print_r($this->db->error());
				$this->db->transRollback();
				exit('Query gagal');
			}	
			
			$this->db->transCommit();
			} catch(\Exception $e){
			$this->db->transRollback();
			return $e->getMessage();
			}
			session()->setFlashdata('message', 'Simpan Data Sukses');
			return redirect()->to(base_url('registrasi/editpasien_ranap?ida='.$this->request->getPost('txtida').''));
			//echo '<script type="text/javascript"> alert(\'Simpan Proses Keluar Sukses\'); window.location="'.base_url().'registrasi/ranap_edit_admission?ida='.$this->request->getPost('txtida').'";</script>';
			
		endif;
	}

	// s: surat-surat ranap 
	public function surat_masukrs() {
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}
		$data = array();
		return view($this->vfolder.'/surat/surat_masukrs_view',$data);
 	}

	public function surat_mutasi() {
		 $data = array();
		 return view($this->vfolder.'/surat/surat_mutasi_view',$data);
	}
	

	public function surat_generalconsent() {
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}
		$data = array();
		return view($this->vfolder.'/surat/surat_generalconsent_view',$data);
	}

	public function surat_hakkewajibanpasien() {
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}
		$data = array();
		return view($this->vfolder.'/surat/surat_hakkewajiban_view',$data);
 	}

	public function surat_rahasiakedokteran() {
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}
		$data = array();
		return view($this->vfolder.'/surat/surat_rahasiakedokteran_view',$data);
 	}

	 public function surat_usulan_pulang() {
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}
		$data = array();
		return view($this->vfolder.'/surat/surat_masukrs_view',$data);
 	}

	 public function form_diagnosa_awal() {
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}
		$data = array();
		return view($this->vfolder.'/surat/form_diagnosaawal_view',$data);
 	}

	public function cetak_gelang_pasien() {
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}
		$data = array();
		return view($this->vfolder.'/surat/cetak_gelangpasien_view',$data);
 	}

	public function print_photo_pasien($id) {
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}
		
		$data = array();
		$data['idpasien'] = $id; 
		return view($this->vfolder.'/surat/print_photo_pasien_view',$data);
	}

	public function pilihpj_pulang() {
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}
	   $data = array();
		 $data['content_title'] = 'Pilih Penanggung Jawab Pulang';
	    return view($this->vfolder.'/surat/pilihpj_pulang_view',$data);
	}
	
	public function pilihpj_pulang_save() {
	  if ($this->request->getPost('save')) {
		$data_upd = array('PJ_PULANG	'=>trim($this->request->getPost('txtpj4')),
'HUBPJ_PULANG'=>trim($this->request->getPost('selhubungan4')),
'ALAMATPJ_PULANG'=>trim($this->request->getPost('txtpj_alamat4')),
'TELPPJ_PULANG'=>trim($this->request->getPost('txtpj_telp4')));
$this->db->table('t_admission')->where('ID_ADMISSION', $this->request->getPost('txtida'))->update($data_upd);
		
		return redirect()->to(base_url().'registrasi/surat_pernyataan_pulang?ida='.$this->request->getPost('txtida').'&hid='.$this->request->getPost('txthid').'&print=ok');   
	  }
	}

	// public function save_ubah_carabayar_awal() {
	// 	if ($this->request->getPost('simpan_carabayar')) {
	// 	$this->db->transBegin();
	// 	try {
	// $is_lunas = ($this->request->getPost('seljenis_jaminan')>1)?'LUNAS':'BELUM';
	// //1. upd data admisi
	// $this->db->query("update t_admission set NOKARTU='".$this->request->getPost('txtnokartu_cb')."',KDCARABAYAR='".$this->request->getPost('seljenis_jaminan')."',MOD_DATE='".datenow()."',MOD_BY='".$this->request->getGet('idp')."' where ID_ADMISSION='".$this->request->getPost('txtida')."'");
	
	// //2. upd data history admisi
	// $this->db->query("update t_history_ranap set NOKARTU='".$this->request->getPost('txtnokartu_cb')."',KDCARABAYAR='".$this->request->getPost('seljenis_jaminan')."',MOD_DATE='".datenow()."',MOD_BY='".$this->request->getGet('idp')."' where ID_ADMISSION='".$this->request->getPost('txtida')."'");
	
	// //3. upd data billranap
	// 	$this->db->query("update t_billranap set STATUS='".$is_lunas."',CARABAYAR='".$this->request->getPost('seljenis_jaminan')."',MOD_DATE='".datenow()."',MOD_BY='".$this->request->getGet('idp')."' where ID_ADMISSION='".$this->request->getPost('txtida')."'");
	
	
	
	// 	$this->db->transCommit();
	// 		} catch(\Exception $e){
	// 			$this->db->transRollback();
	// 			return $e->getMessage();
	// 		}
	
	// echo '<script type="text/javascript"> alert(\'Edit Data Sukses\'); window.location="'.base_url().'registrasi/editpasien_ranap?ida='.$this->request->getPost('txtida').'";</script>';
		
	// }
	// }

public function save_ubah_carabayar_awal()
{
    if ($this->request->getPost('simpan_carabayar')) {

			$db = \Config\Database::connect();
			$this->db->transBegin();
			try {

				$jenisJaminan = $this->request->getPost('selpenjamin');
				$noKartu      = $this->request->getPost('txtnokartu_cb');
				$idAdmission  = $this->request->getPost('txtida');
				$userId       = session()->get('idp');

				$isLunas = ($jenisJaminan > 1) ? 'LUNAS' : 'BELUM';

				$data = [
						'NOKARTU'     => $noKartu,
						'KDCARABAYAR' => $jenisJaminan,
						'MOD_DATE'   => datenow(), // pastikan fungsi ini ada
						'MOD_BY'     => $userId
				];

				// 1. Update t_admission
				$db->table('t_admission')
						->where('ID_ADMISSION', $idAdmission)
						->update($data);

				// 2. Update t_history_ranap
				$db->table('t_history_ranap')
						->where('ID_ADMISSION', $idAdmission)
						->update($data);

				// 3. Update t_billranap
				$db->table('t_billing')
						->where('ID_ADMISSION', $idAdmission)
						->update([
								'STATUS'     => $isLunas,
								'CARABAYAR'  => $jenisJaminan,
								'MOD_DATE'  => datenow(),
								'MOD_BY'    => $userId
						]);

     		$db->transCommit();
			} catch(\Exception $e){
					$db->transRollback();
					return $e->getMessage();
			}

      session()->setFlashdata('message', 'Simpan Data Sukses');
			return redirect()->to(base_url('registrasi/editpasien_ranap?ida='.$this->request->getPost('txtida').''));
    }
	}

	
	public function surat_pernyataan_pulang()
	{
    $ida = $this->request->getGet('ida');

    $q = $this->mranap->get_pasien_ranap($ida);

    if ($q && $q->getNumRows() > 0) {

        $row = $q->getResultArray();
        $r   = $row[0];

        $data = [];

        $data['norm']        = $r['NOMR'] ?? '';
        $data['namapasien']  = $r['NAMAPASIEN'] ?? '';
        $data['tgllahir']    = date('d-m-Y', strtotime($r['TGLLAHIR'] ?? ''));
        $data['tglmrs']      = date('d-m-Y', strtotime($r['TGL_MASUKRS'] ?? ''));

        $data['tglmrs_awal'] = dateformatindo($r['TGL_MASUKRS_AWAL'] ?? '', 2);

        $data['tglkeluar'] = dateformatindo($r['TGL_KELUARRS'] ?? '', 2);
        $data['jamkeluar'] = dateformatindo($r['TGL_KELUARRS'] ?? '', 10);

        $data['ruang'] = ($r['namaruang'] ?? '') . ' / ' . ($r['NOTT'] ?? '');

        $data['kelas_rawat'] = number2roman($r['KELAS_RAWAT'] ?? '');

        $data['tanggal'] = dateformatindo(date('Y-m-d'), 2);
        $data['jam']     = dateformatindo(date('H:i'), 10);

        $data['penanggungjawab'] = '( ' . strtoupper($r['PJ_PULANG'] ?? '') . ' )';
        $data['pemberi']         = '( ' . strtoupper(session()->get('nama')) . ' )';
        $data['saksi']           = '( ............................. ) ';

        $data['namapj']    = strtoupper($r['PJ_PULANG'] ?? '');
        $data['alamatpj']  = strtoupper($r['ALAMATPJ_PULANG'] ?? '');

        /* Jenis Kelamin */
        $data['jk'] = get_jenis_kelamin($r['JENISKELAMIN'] ?? '');

        /* Umur */
        
        $data['umur'] =$r['UMUR'];


        /* Kecamatan & Kota */
        $kecamatan = '';
        $kota      = '';

        if (!empty($r['KDKECAMATAN'])) {

            $qkec = $this->mapp->qkecamatan($r['KDKECAMATAN']);

            if ($qkec && $qkec->getNumRows() > 0) {

                $rkec = $qkec->getRow();

                $kecamatan = str_replace(
                    'Kecamatan',
                    'Kec. ',
                    $rkec->namakecamatan
                ) . ' ';
            }
        }

        if (!empty($r['KOTA'])) {

            $qkota = $this->mapp->qkota($r['KOTA']);

            if ($qkota && $qkota->getNumRows() > 0) {

                $rkota = $qkota->getRow();

                $kota = str_replace(
                    'Kabupaten',
                    'Kab. ',
                    $rkota->namakota
                );
            }
        }

        $data['kota']   = strtoupper($kota);
        $data['alamat'] = ($r['ALAMAT'] ?? '') . ' ' . $kecamatan . ' ' . $kota;

        $data['carabayar']     = strtoupper($r['CARABAYAR'] ?? '');
        $data['alasan_keluar'] = $r['statuskeluar'] ?? '';

        /* TTD */
        $data['ttdpetugas'] = $this->simrs->dsp_ttd_large(
            session()->get('idp')
        );

        return view(
            $this->vfolder . '/surat/surat_pernyataanpulang_view',
            $data
        );
    }

    // Jika data tidak ditemukan
    return redirect()->back()->with('error', 'Data pasien tidak ditemukan');
	}

 	// e: surat-surat ranap 


	//s: Semua Pasien
	public function datasemuapasien()
	{
		$menuid = 91;
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		if (!$this->mapp->have_menu_access(session()->get('levelid'), $menuid)) {
			return redirect()->to(base_url('warning/alert/2'));
		}

		$data['content_title'] = 'Data Semua Pasien';
		$data['menunav'] =  $this->lapp->menu_navigation(3);
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['add_js'] = '';
		return view($this->vfolder.'/pasien_view', $data);
	}

	public function pasien_getdata()
	{
		$this->mdt = new Mdt_reg();
		$tbl = "m_pasien a";
		$column_order = ['a.ID', 'a.NOMR', 'a.NAMA','a.TGLLAHIR','a.ALAMAT','a.NOKTP','a.JENISKELAMIN','a.NOTELP','a.TGLDAFTAR','a.NAMA_AYAH','a.NAMA_IBU','b.NAMA'];
		$column_search = ['a.NOMR', 'a.NAMA','a.TGLLAHIR','a.ALAMAT','a.NOKTP','a.JENISKELAMIN','a.NOTELP','a.TGLDAFTAR','a.NAMA_AYAH','a.NAMA_IBU','b.NAMA'];
		$order = ['a.NAMA' => 'asc'];
		$addwhere = ['a.STATUSID' => '1'];
		if ($this->request->getMethod(true) == 'POST') {
			$lists = $this->mdt->get_dt_pasien($tbl, $column_search, $column_order, $order, $addwhere);
			$data = [];
			$no = $this->request->getPost("start");
			foreach ($lists as $arow) {
				$no++;
				$row = [];
				$btn_act = '<div class="btn-group">
				<button class="btn btn-default btn-sm dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
				  Action <span class="caret"></span>
				</button>
				<ul class="dropdown-menu">
				<li class="nav-link"><a href="'.base_url().'registrasi/editpasien/'.$arow->ID.'" class="text-yellow">Edit</a></li>
				<li class="nav-link"><a href="'.base_url().'cetak/kartupasien?idp='.$arow->ID.'" target="_blank" class="text-yellow">Cetak Kartu</a></li>
				<li class="nav-link"><a href="'.base_url().'cetak/print_stiker_pasien?idp='.$arow->ID.'&print=ok" target="_blank" class="text-yellow">Cetak Stiker</a></li>
				</ul>
				</div>';
				$row[0] = $no;
				$row[1] = $btn_act;
				$row[2] = $arow->NAMA;
				$row[3] = $arow->NOMR;
				$row[4] = dateformatindo($arow->TGLLAHIR,71);
				$row[5] = $arow->ALAMAT;
				$row[6] = $arow->NOKTP;
				$row[7] = $arow->JENISKELAMIN;
				$row[8] = $arow->NOTELP;
				$row[9] = dateformatindo($arow->TGLDAFTAR,71);
				$row[10] = $arow->NAMA_AYAH;
				$row[11] = $arow->NAMA_IBU;
				$row[12] = $arow->carabayar;
				$data[] = $row;
			}
			$output = [
				"draw" => $this->request->getPost('draw'),
				"recordsTotal" => $this->mdt->count_all_pasien($tbl, $addwhere),
				"recordsFiltered" => $this->mdt->count_filtered_pasien($tbl, $column_search, $column_order, $order, $addwhere),
				"data" => $data
			];
			echo json_encode($output);
		}
	}

	public function editpasien($id) {
		$menuid = 91;
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		if (!$this->mapp->have_menu_access(session()->get('levelid'), $menuid)) {
			return redirect()->to(base_url('warning/alert/2'));
		}

		
		$data['content_title'] = 'Edit Data Pasien';
		$data['menunav'] =  $this->lapp->menu_navigation(3);
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['add_js'] = '';
		$q = $this->mreg->qpasien($id);
		if ($q->getNumRows() > 0) {
			$data['row']	= $q->getResultArray(); 
		} else {
			return redirect()->to (''.base_url().'registrasi/datasemuapasien');	 
		}
		return view($this->vfolder.'/editpasien_view',$data);
	}

	public function editpasien_save() {
		if ($this->request->getPost('simpan') || $this->request->getPost('simpan1')) {
				$fpost = $this->request->getPost();
				$id = trim($fpost['txtID']);
				$data_pasien = array('TITLE'=>@$fpost['seltitle'],
				'NAMA'=>trim(esc(@$fpost['txtnama'])),	
				'TEMPAT'=>trim(@$fpost['txttempat_lahir']),
				'TGLLAHIR'=>date_saveto_db(@$fpost['txttgl_lahir'],1),
				'JENISKELAMIN'=>trim(@$fpost['selgender']),
				'WARGA_NEGARA'=>@$fpost['selwn'],
				'ASAL_WNA'=>@$fpost['txtnegara'],
				'STATUS_KAWIN'=>@$fpost['selstatus_kawin'],
				'ISTRISUAMI'=>@$fpost['txtnama_pasangan'],
				'PENDIDIKAN'=>@$fpost['selpendidikan'],
				'SUKU_BANGSA'=>@$fpost['selsuku'],
				'BAHASA'=>@$fpost['selbahasa'],
				'AGAMA'=>@$fpost['selagama'],
				'CACAT_FISIK'=>@$fpost['selcacat'],
				'PEKERJAAN'=>@$fpost['selpekerjaan'],
				'NAMA_AYAH'=>@$fpost['txtayah'],
				'NAMA_IBU'=>@$fpost['txtibu'],
				'PEKERJAAN_ORTU'=>@$fpost['selpekerjaan_ortu'],
				'NOKTP'=>@$fpost['txtnik'],
				'ALAMAT_KTP'=>@$fpost['txtalamat_ktp'],
				'ALAMAT'=>trim(@$fpost['txtalamat']),
				'IDKELURAHAN'=>trim(@$fpost['selkelurahan']),
				'IDKECAMATAN'=>trim(@$fpost['selkecamatan']),	
				'IDKOTA'=>trim(@$fpost['selkota']),
				'IDPROVINSI'=>trim(@$fpost['selprovinsi']),
				'NOHP'=>@$fpost['txtno_hp'],	
				'NOTELP'=>@$fpost['txtno_telp'],	
				'PASIEN_IS_PJ'=>@$fpost['pasien_is_pj'],	
				'PJ_NAMA'=>@$fpost['txtnama_pj'],
				'PJ_HUBUNGAN'=>@$fpost['selhubungan_pj'],
				'PJ_ALAMAT'=>@$fpost['txtalamat_pj'],
				'PJ_PHONE'=>@$fpost['txthp_pj'],
				'MOD_BY'=>session()->get('idp'),
				'MOD_DATE'=>datenow()
		);

				// print_r($data_pasien);
				// exit();
			$this->db->table('m_pasien')->where('ID', $id)->update($data_pasien); 
			session()->setFlashdata('message', 'Simpan Data Sukses');
			if ($this->request->getPost('simpan')) {
				return redirect()->to (''.base_url().'registrasi/datasemuapasien');
			} else {
				return redirect()->to (''.base_url().'registrasi/editpasien/'.$this->request->getPost('txtID').'');
				
			}
		}
		
	}
  //e: Semua Pasien

	//s: Pasien Rajal
	public function datapasienrawatjalan()
	{
		$menuid = 112;
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		if (!$this->mapp->have_menu_access(session()->get('levelid'), $menuid)) {
			return redirect()->to(base_url('warning/alert/2'));
		}

		$data['content_title'] = 'Data Pasien Rawat Jalan';
		$data['menunav'] =  $this->lapp->menu_navigation(3);
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['add_js'] = '';
		return view($this->vfolder.'/pasien_rajal_view', $data);
	}

	public function pasien_rajal_getdata()
	{
		$this->mdt = new Mdt_reg();
		$tbl = "t_pendaftaran a";
		$column_order = [null,null,'a.JAMREG', 'a.NOMR', 'b.NAMA','b.JENISKELAMIN','b.TGLLAHIR','a.PASIENBARU','c.NAMA','a.MASUKPOLY','a.KELUARPOLY','a.STATUS_KELUAR','b.NAMA','a.CREATED_BY'];
		$column_search = ['a.JAMREG', 'a.NOMR', 'b.NAMA','b.JENISKELAMIN','b.TGLLAHIR','a.PASIENBARU','c.NAMA','a.MASUKPOLY','a.KELUARPOLY','a.STATUS_KELUAR','b.NAMA','a.CREATED_BY'];
		$order = ['a.JAMREG' => 'desc'];
		$addwhere = ['a.BATAL' => '0'];
		if ($this->request->getPost()) {
			$lists = $this->mdt->get_dt_rajal($tbl, $column_search, $column_order, $order, $addwhere);
			$data = [];
			$no = $this->request->getPost("start");
			foreach ($lists as $arow) {
				$no++;
			$row = [];
			
			// Cek apakah data pra admisi sudah ada
			$builderPraAdmisi = $this->db->table('t_pra_admisi');
			$praAdmisiExists = $builderPraAdmisi->where([
				'IDXPASIEN' => $arow->ID,
				'IDXDAFTAR' => $arow->IDXDAFTAR
			])->countAllResults() > 0;
			
			// Button cetak hanya muncul jika data pra admisi sudah ada
			$btnIsiForm = '<li class="nav-link"><a href="#" class="text-info isi-form-praadmisi" data-idp="'.$arow->ID.'" data-idx="'.$arow->IDXDAFTAR.'"><i class="fas fa-edit"></i> Isi Form Pra Admisi</a></li>';
			$btnCetakGC = $praAdmisiExists ? '<li class="nav-link"><a href="'.base_url().'cetak/general_consent?idp='.$arow->ID.'&idx='.$arow->IDXDAFTAR.'" target="_blank" class="text-success"><i class="fas fa-print"></i> Cetak General Consent</a></li>' : '';
			
			$btn_act = '<div class="btn-group">
			<button class="btn btn-default btn-sm dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
			  Action <span class="caret"></span>
			</button>
			<ul class="dropdown-menu">
			<li class="nav-link"><a href="'.base_url().'registrasi/editpasien_rajal?idp='.$arow->ID.'&idx='.$arow->IDXDAFTAR.'" class="text-yellow">Edit</a></li>
			'.$btnIsiForm.'
			'.$btnCetakGC.'
			<li class="nav-link"><a href="'.base_url().'cetak/kartupasien?idp='.$arow->ID.'" target="_blank" class="text-yellow">Cetak Kartu</a></li>
				<li class="nav-link"><a href="'.base_url().'cetak/print_status_daftar?idp='.$arow->ID.'&idx='.$arow->IDXDAFTAR.'&print=ok" target="_blank" class="text-yellow">Cetak Bukti Daftar</a></li>
				<li class="nav-link"><a href="'.base_url().'cetak/print_status_daftar_80?idp='.$arow->ID.'&idx='.$arow->IDXDAFTAR.'&print=ok" target="_blank" class="text-yellow">Cetak Bukti Daftar (80x80)</a></li>
				<li class="nav-link"><a href="'.base_url().'cetak/print_stiker_pasien?idp='.$arow->ID.'&idx='.$arow->IDXDAFTAR.'&print=ok" target="_blank" class="text-yellow">Cetak Stiker</a></li>
				<li class="nav-link"><a href="#" idx="'.$arow->IDXDAFTAR.'" id="batal_daftar" class="text-yellow">Batal Daftar</a></li>
				</ul>
				</div>';
				$kunjungan_color = ($arow->PASIENBARU=='0')?'bg-secondary':'bg-success';
				$isbaru = ($arow->PASIENBARU=='0')?'Lama':'Baru';
				$carabayar = (trim($arow->IDCARABAYAR)!=='2')?$arow->carabayar:$arow->carabayar.' ('.$arow->NOKARTU.')';
				if ($arow->IDCARABAYAR=='2') {
					$btn_sep = (trim($arow->NO_SEP)!='')?
					'<a href="'.base_url().'bpjsvclaim/print_sep?sep='.$arow->NO_SEP.'" target="_blank" class="btn btn-xs btn-default"><i class="fa fa-print"></i> Cetak SEP</a>':
					'<a href="'.base_url().'registrasi/buat_sep?idp='.$arow->ID.'&idx='.$arow->IDXDAFTAR.'&print=ok" target="_blank" class="btn btn-xs btn-info">Buat SEP</a>';
				
					} else {
					$btn_sep = '';
				}

				if ($arow->IDCARABAYAR=='2') {
					$btn_surkon = (trim($arow->TL_SURKON)!='')?
					'<a href="'.base_url().'bpjsvclaim/print_surkon?no='.$arow->TL_SURKON.'&kartu='.$arow->NOKARTU.'" target="_blank" class="btn btn-xs btn-success"><i class="fa fa-print"></i> Cetak Surkon</a>':'';
					
					} else {
					$btn_surkon = '';
				}

			
			
				$row[0] = $no;
				$row[1] = $btn_act.$btn_sep.$btn_surkon;
				// $row[2] = '<span data-order="'.$arow->TGLREG.'">'. dateformatindo($arow->TGLREG, 71).'</span>';
				$row[2] = '<span data-order="'.$arow->JAMREG.'">'. dateformatindo($arow->JAMREG, 92).'</span>';
				$row[3] = $arow->NOMR;
				$row[4] = html_decode($arow->namapx).'&nbsp;  <span class="badge bg-primary">'.$arow->JENISKELAMIN.'</span>';;
				$row[5] = dateformatindo($arow->TGLLAHIR,71);
				$row[6] = '<span class="badge '.$kunjungan_color.'">'.$isbaru.'</span>';
				$row[7] = $arow->namapoly;
				$row[8] = $arow->MASUKPOLY;
				$row[9] = $arow->KELUARPOLY;
				$row[10] = $arow->keterangan;
				$row[11] = $carabayar;
				$row[12] = $this->simrs->get_nama_karyawan($arow->CREATED_BY);
				$data[] = $row;
			}
			$output = [
				"draw" => $this->request->getPost('draw'),
				"recordsTotal" => $this->mdt->count_all_rajal($tbl, $addwhere),
				"recordsFiltered" => $this->mdt->count_filtered_rajal($tbl, $column_search, $column_order, $order, $addwhere),
				"data" => $data
			];
			echo json_encode($output);
		}
	}

	public function editpasien_rajal() {
		$menuid = 112;
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		if (!$this->mapp->have_menu_access(session()->get('levelid'), $menuid)) {
			return redirect()->to(base_url('warning/alert/2'));
		}

		$data['content_title'] = 'Edit Data Pasien Rajal';
		$data['menunav'] =  $this->lapp->menu_navigation(3);
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['add_js'] = '';
		$idx = trim($this->request->getGet('idx'));
		$idp = trim($this->request->getGet('idp'));
		$q = $this->mreg->qpendaftaran_x_pasien($idx);
		if ($q->getNumRows() > 0) {
			$data['row']	= $q->getResultArray(); 
		} else {
			return redirect()->to (''.base_url().'registrasi/datapasienrawatjalan');	 
		}
		
		return view($this->vfolder.'/editpasien_rajal_view',$data);
	}

	//s: edit pasien rajal save
	public function save_editpasien_rajal() {
	
		if ($this->request->getPost('simpan') ||  $this->request->getPost('simpan1') ) :
			include APPPATH.'Views/registrasi/forms/inc.post_edit_pasien_rajal.php';
			session()->setFlashdata('message', 'Simpan Data Sukses');
			if ($this->request->getPost('simpan')) {
				return redirect()->to(base_url('registrasi/datapasienrawatjalan'));
		  } else {
			return redirect()->to(base_url('registrasi/editpasien_rajal?idp='.$this->request->getPost('txtidxpasien').'&idx='.$this->request->getPost('txtidxdaftar').''));
			}
		endif;
	}
//e: edit pasien rajal save


	public function batal_daftar() {
		$idx = $this->request->getPost('idx');
		if ($idx!='') :
		$this->db->query("update t_pendaftaran set STATUS_KELUAR='11',BATAL='1',MOD_DATE='".datenow()."',MOD_BY='".session()->get('idp')."' where IDXDAFTAR='".$idx."' limit 1");
		endif;
	}
    //e: Pasien Rajal

	//s: reservasi pasien
	public function reservasi() {
		$menuid = 205;
		if ($res = $this->require_access($menuid)) return $res;

		$data['content_title'] = 'Reservasi Pasien';
		$data['menunav'] =  $this->lapp->menu_navigation(3);
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['add_js'] = '';
		
		return view($this->vfolder.'/reg_reservasi_view',$data);
	}

	public function reservasi_save() {
		$menuid = 205;
		if ($res = $this->require_access($menuid)) return $res;
		$data['content_title']='Reservasi Pasien';
		$data['menunav']= $this->lapp->menu_navigation(3);
		$data['breadcrumb']= $this->lapp->breadcrumb($menuid);
		$data['add_js'] = '';
   		return view($this->vfolder.'/reservasi_save_view', $data);
	}

	public function datareservasi() {
		$menuid = 597;
		if ($res = $this->require_access($menuid)) return $res;

		$data['content_title'] = 'Data Reservasi ';
		$data['menunav'] =  $this->lapp->menu_navigation(3);
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['add_js'] = '';
		
		return view($this->vfolder.'/datareservasi_view',$data);
	}

	public function pasien_reservasi_getdata()
	{
		$this->mdt = new Mdt_reg();
		$tbl = "t_reservasi a";
		$column_order = [null,null.'a.TGLREG', 'a.NOMR', 'b.NAMA','b.JENISKELAMIN','b.TGLLAHIR','a.PASIENBARU','c.NAMA','a.JENIS_RESERVASI','a.KODE_RESERVASI','a.IDXDAFTAR','b.NAMA','a.CREATED_BY'];
		$column_search = ['a.TGLREG', 'a.NOMR', 'b.NAMA','b.JENISKELAMIN','b.TGLLAHIR','a.PASIENBARU','c.NAMA','a.JENIS_RESERVASI','a.KODE_RESERVASI','a.IDXDAFTAR','b.NAMA','a.CREATED_BY'];
		$order = ['a.TGLREG' => 'desc'];
		$addwhere = ['a.BATAL' => '0'];
		// if ($this->request->getPost()) {
			$lists = $this->mdt->get_dt_reservasi($tbl, $column_search, $column_order, $order, $addwhere);
			$data = [];
			$no = $this->request->getPost("start");
			foreach ($lists as $arow) {
				$no++;
				$row = [];
				$qsp = $this->db->query("select TGLREG,CREATED_BY from t_pendaftaran where IDXPASIEN='".$arow->IDXPASIEN."' AND DATE(TGLREG)='".$arow->TGLREG."' AND KDPOLY='".$arow->KDPOLY."' AND BATAL!=1 order by IDXDAFTAR DESC");
				$rsp = $qsp->getNumRows();
				if ($rsp==0) {
					$status_daftar = '<span class="badge badge-secondary mb-1">Belum</span>';
					//$btn_daftar = '<button idx="'.$arow->ID.'" id="proses_daftar" class="btn btn-xs btn-primary">Proses Daftar</button>';
					$btn_daftar = '';
				
				} else {
					$status_daftar = '<span class="badge badge-success mb-1">Sudah</span>';
					$btn_daftar = 'Diproses oleh : '.$this->simrs->get_nama_karyawan($arow->CREATED_BY);
				}
        $qc = $this->dbantrian->query("select IDXPASIEN,KODE from reservasi where IDXPASIEN='".$arow->IDXPASIEN."' AND KODE='".$arow->KODE_RESERVASI."' AND STATUS='in' order by ID DESC");
				$rc = $qc->getNumRows();
				$btn_checkin = ($rc==0)?'<button type="button" name="btn_checkin" id="btn_checkin" kodebooking="'.$arow->KODE_RESERVASI.'" class="btn btn-xs btn-outline-info mb-1">Checkin</button>':'<span class="btn btn-xs btn-success mb-1">Sudah Checkin</span>';
				
				$btn_act = '
			
				<button idx="'.$arow->ID.'" kodebooking="'.$arow->KODE_RESERVASI.'" id="batal_daftar" class="btn btn-sm btn-danger">Batal</button>
				<button idx="'.$arow->ID.'" idant="'.$arow->ID_ANTRIAN.'" id="cetak_antrean" class="btn btn-xs btn-default"><i class="fa fa-print"></i> Cetak Antrean</button>
				';
				  $array_item = ['On Site ( Ke Petugas Pendaftaran ) '=>'2','Via WhatsApp'=>'3'];
					$dari = extract_radio_single_1($arow->JENIS_RESERVASI, $array_item);
				$kunjungan_color = ($arow->PASIENBARU=='0')?'bg-secondary':'bg-success';
				$isbaru = ($arow->PASIENBARU=='0')?'Lama':'Baru';
				$row[0] = $no;
				$row[1] = $btn_checkin.' <br> '.$btn_act;
				$row[2] = dateformatindo($arow->TGLREG,71);
				$row[3] = $arow->NOMR;
				$row[4] = html_decode($arow->namapx).'&nbsp;  <span class="badge bg-primary">'.$arow->JENISKELAMIN.'</span>';;
				$row[5] = dateformatindo($arow->TGLLAHIR,71);
				$row[6] = '<span class="badge '.$kunjungan_color.'">'.$isbaru.'</span>';
				$row[7] = $arow->namapoly.'<br> ( '. $this->simrs->get_nama_karyawan($arow->KDDOKTER).' )';
				$row[8] = $dari;
				$row[9] = $arow->KODE_RESERVASI;
				$row[10] = $arow->NO_ANTRIAN.' <br> '.$status_daftar.'<br> '.$btn_daftar;
				$row[11] = $arow->carabayar;
				$row[12] = $this->simrs->get_nama_karyawan($arow->CREATED_BY);
				$data[] = $row;
			}
			$output = [
				"draw" => $this->request->getPost('draw'),
				"recordsTotal" => $this->mdt->count_all_reservasi($tbl, $addwhere),
				"recordsFiltered" => $this->mdt->count_filtered_reservasi($tbl, $column_search, $column_order, $order, $addwhere),
				"data" => $data
			];
			echo json_encode($output);
		// }
	}

	public function update_reservasi() {
		if ($this->request->getPost('update')=='true'	) {
			$fpost = $this->request->getPost();
			$data_update = array('KODE_RESERVASI' => $fpost['kode_booking'],'NO_ANTRIAN' => $fpost['nomor_antrian'],'ID_ANTRIAN' => $fpost['id_antrian']);
			$this->db->table('t_reservasi')->where(['IDXPASIEN' => $fpost['id_pasien'],'ID' => $fpost['id_reservasi']])->update($data_update);

			
		}
	
	}

	public function batal_reservasi() {

		$idx = $this->request->getPost('idx');
		if ($idx!='') :
		$this->db->query("update t_reservasi set BATAL='1',MOD_DATE='".datenow()."',MOD_BY='".session()->get('idp')."' where ID='".$idx."' limit 1");
		endif;

	}
	//e: reservasi pasien

	//s: pasien asuransi
	public function pasienasuransi() {
		$menuid = 93;
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}	

		if (!$this->mapp->have_menu_access(session()->get('levelid'), $menuid)) {
			return redirect()->to(base_url('warning/alert/2'));
		}
		
		$data['content_title'] = 'Pasien Asuransi';
		$data['menunav'] =  $this->lapp->menu_navigation(3);
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['add_js'] = '';
		
		return view($this->vfolder.'/pasien_asuransi_view',$data);
	}

	public function pasien_getdata_asuransi() {
		$this->mdt = new Mdt_reg();
		$tbl = "t_pendaftaran a";
		$column_order = [null,'a.TGLREG','a.NOMR','b.NAMA','b.TGLLAHIR','a.PASIENBARU','d.NAMA','f.JAM_MULAI','e.keterangan','c.NAMA',null];
		$column_search = [null,'a.TGLREG','a.NOMR','b.NAMA','b.TGLLAHIR','a.PASIENBARU','d.NAMA','f.JAM_MULAI','e.keterangan','c.NAMA',null];
		$order = ['a.TGLREG' => 'DESC'];
		$addwhere = ['a.BATAL'=>'0','c.ASURANSI'=> '1'];
		//$addwhere = array('a.KDPOLY != 14  && `a.BATAL` =' => 0);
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
				
				$kunjungan_color = ($arow->PASIENBARU=='0')?'bg-secondary':'bg-success';
				$row[0] = $no;
				$row[1] = dateformatindo($arow->START_DAFTAR,92).' s/d '. dateformatindo($arow->STOP_DAFTAR,10);
				$row[2] = $arow->NOMR;
				$row[3] = html_decode($arow->namapx).' &nbsp;  <span class="badge bg-primary">'.$arow->JENISKELAMIN.'</span>';
				$row[4] =  dateformatindo($arow->TGLLAHIR,71);
				$row[5] = '<span class="badge '.$kunjungan_color.'">'.$isbaru.'</span>';
				$row[6] = $arow->namapoly;
				$row[7] =  $jam_periksa;
				$row[8] =  $dokter;
				$row[9] = $arow->keterangan;
				$row[10] = $arow->carabayar;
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
	//e: pasien asuransi
	

	//s: bantuan jenis PA
	public function bantuan_jenis_pa() {
		return view($this->vfolder.'/bantuan_jenis_pa_view');
	}	
	//e : bantuan jenis PA

	//s: browse ppk / faskes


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
				$btn_act = '<button type="button" name="btn_pilih" id="btn_pilih" data-kode="'.$arow->ID.'" data-kdppk="'.$arow->kd_instansi.'" data-namappk="'.addslashes($arow->nama_instansi).'" class="btn btn-sm btn-info"> <i class="fas fa-check"></i> Pilih </button>';

				$asal = ($arow->asal_data=='1')?'Entry':'BPJS';
			
				$row[0] = $no;
				$row[1] = $arow->kd_instansi.'<br>'.$btn_act;
				$row[2] = $arow->nama_instansi;
				$row[3] = $arow->alamat;
				$row[4] = $arow->kota;
				$row[5] = $arow->no_telp;
				$row[6] = $arow->nama_jns_ins;
				$row[7] = $arow->nama_tipe_ins;
				$row[8] = $asal;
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
	//e: browse ppk / faskes


	public function batalpulang_ranap() {
		$ida = $this->request->getPost('ida');
		$idhis = $this->request->getPost('idhis');
		/*the steps :
		1. update data admisi menjadi aktif
		2. update data his ranap
		3. update data billing ranap
		*/
		$data_upd = array(
			'TGL_KELUARRS' => null,
			'ALASAN_KELUAR' => '',
			'STATUSID' => 1,
			'MOD_DATE' => datenow(),
			'MOD_BY' => session()->get('idp')
		);
		$this->db->table('t_admission')->where('ID_ADMISSION', $ida)->update($data_upd);
		$this->db->table('t_history_ranap')->where('ID', $idhis)->where('ID_ADMISSION', $ida)->update($data_upd);
		
		$data_upd1 = array(
			'SELESAI' => '',
			'MOD_DATE' => datenow(),
			'MOD_BY' => session()->get('idp')
		);
		$this->db->table('t_billing_detail')->where('ID_ADMISSION', $ida)->where('IDHISRANAP', $idhis)->update($data_upd1);
		  
  }

	public function riwayatrajal()
	{
		$menuid = 172;
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		if (!$this->mapp->have_menu_access(session()->get('levelid'), $menuid)) {
			return redirect()->to(base_url('warning/alert/2'));
		}

		$data['content_title'] = 'Riwayat Pasien Rajal';
		$data['menunav'] =  $this->lapp->menu_navigation(3);
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['main_content'] = '';
		$data['add_js'] = '';

		return view($this->vfolder . '/riwayat_rajal_view', $data);
	}

		public function riwayat_rajal_getdata()
	{
		$this->mdt = new Mdt_reg();
		$tbl = "t_pendaftaran a";
		$column_order = [null,'a.JAMREG', 'a.NOMR', 'b.NAMA','b.JENISKELAMIN','b.TGLLAHIR','a.PASIENBARU','c.NAMA','a.MASUKPOLY','a.KELUARPOLY','a.STATUS_KELUAR','b.NAMA','a.CREATED_BY'];
		$column_search = ['a.JAMREG', 'a.NOMR', 'b.NAMA','b.JENISKELAMIN','b.TGLLAHIR','a.PASIENBARU','c.NAMA','a.MASUKPOLY','a.KELUARPOLY','a.STATUS_KELUAR','b.NAMA','a.CREATED_BY'];
		$order = ['a.JAMREG' => 'desc'];
		$addwhere = ['a.BATAL' => '0'];
		if ($this->request->getPost()) {
			$lists = $this->mdt->get_dt_rajal($tbl, $column_search, $column_order, $order, $addwhere);
			$data = [];
			$no = $this->request->getPost("start");
			foreach ($lists as $arow) {
				$no++;
				$row = [];
			
				$kunjungan_color = ($arow->PASIENBARU=='0')?'bg-secondary':'bg-success';
				$isbaru = ($arow->PASIENBARU=='0')?'Lama':'Baru';
				$carabayar = (trim($arow->IDCARABAYAR)!=='2')?$arow->carabayar:$arow->carabayar.' ('.$arow->NOKARTU.')';
			
			
				$row[0] = $no;
				$row[1] = '<span data-order="'.$arow->JAMREG.'">'. dateformatindo($arow->JAMREG, 92).'</span>';
				$row[2] = $arow->NOMR;
				$row[3] = html_decode($arow->namapx).'&nbsp;  <span class="badge bg-primary">'.$arow->JENISKELAMIN.'</span>';;
				$row[4] = dateformatindo($arow->TGLLAHIR,71);
				$row[5] = '<span class="badge '.$kunjungan_color.'">'.$isbaru.'</span>';
				$row[6] = $arow->namapoly;
				$row[7] = $arow->MASUKPOLY;
				$row[8] = $arow->KELUARPOLY;
				$row[9] = $arow->keterangan;
				$row[10] = $carabayar;
				$row[11] = $this->simrs->get_nama_karyawan($arow->CREATED_BY);
				$data[] = $row;
			}
			$output = [
				"draw" => $this->request->getPost('draw'),
				"recordsTotal" => $this->mdt->count_all_rajal($tbl, $addwhere),
				"recordsFiltered" => $this->mdt->count_filtered_rajal($tbl, $column_search, $column_order, $order, $addwhere),
				"data" => $data
			];
			echo json_encode($output);
		}
	}


	public function riwayatranap()
	{
		$menuid = 173;
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		if (!$this->mapp->have_menu_access(session()->get('levelid'), $menuid)) {
			return redirect()->to(base_url('warning/alert/2'));
		}

		$data['content_title'] = 'Riwayat Pasien Ranap';
		$data['menunav'] =  $this->lapp->menu_navigation(3);
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['main_content'] = '';
		$data['add_js'] = '';

		return view($this->vfolder . '/riwayat_ranap_view', $data);
	}

		public function riwayat_getdata_ranap()
	{
		$tbl = "t_admission a";
		$column_order = [null,'a.TGL_MASUKRS_AWAL','b.NOMR','a.NORAWAT','b.NAMA','b.ALAMAT','b.TGLLAHIR','a.DOKTERPJ','c.NAMA','a.ALASAN_MASUK','a.ALASAN_KELUAR','f.TGL_MASUKRS','f.TGL_KELUARRS','e.NAMA','e.NAMA','a.PJ_1','a.ALAMATPJ_1','a.TELP_PJ1','a.NIP'];
		$column_search = ['a.TGL_MASUKRS_AWAL','b.NOMR','a.NORAWAT','b.NAMA','b.ALAMAT','b.TGLLAHIR','a.DOKTERPJ','c.NAMA','a.ALASAN_MASUK','a.ALASAN_KELUAR','f.TGL_MASUKRS','f.TGL_KELUARRS','e.NAMA','a.PJ_1','a.ALAMATPJ_1','a.TELP_PJ1','a.NIP'];
		$order = ['f.TGL_MASUKRS ' => 'DESC'];
		$addwhere = ['f.STATUSID!=' => '0'];
		// if ($this->request->getPost()) {
			$lists = $this->mranap->get_dt_ranap($tbl, $column_search, $column_order, $order, $addwhere);
			$data = [];
			$no = $this->request->getPost("start");
			foreach ($lists as $arow) {
				$no++;
				$row = [];
				
				if (trim($arow->DOKTERPJ)!='') {
					$nama_dokter = $this->simrs->get_nama_karyawan($arow->DOKTERPJ);
				} else {
					$nama_dokter = '';
				}

				if($arow->IDKECAMATAN!='') {
					$qkec = $this->mapp->qkecamatan($arow->IDKECAMATAN);
					if ($qkec->getNumRows() > 0) {
						$rkec = $qkec->getResultArray();
						$namakecamatan = 'Kec. '.@$rkec[0]['NAMAKECAMATAN'];
					} else {
						$namakecamatan = '';
					}
				}    
				
				if ($arow->TGL_KELUARRS!='' AND $arow->TGL_KELUARRS!='0000-00-00 00:00:00' ) {
					$tglkeluar = $arow->TGL_KELUARRS;
				} else {
					$tglkeluar=  datenow();
				}
			
				$jml_hari = $this->simrs->jmlhari($arow->TGL_MASUKRS_AWAL,$tglkeluar,$arow->KDCARABAYAR);
				
				if  ($arow->IS_TITIPAN==1) {
					$titipan = '<span class="badge bg-success">Titipan</span>';
				} else {
					$titipan = '';
				}

				if ($arow->TGL_KELUARRS!='' AND $arow->TGL_KELUARRS!='0000-00-00 00:00:00' ) {
					$tglkeluar = $arow->TGL_KELUARRS;
				} else {
					$tglkeluar=  datenow();
				}

			
				$qmasuk = $this->mranap->qstatusmasukranap($arow->ALASAN_MASUK);
				if ($qmasuk->getNumRows() > 0 ) {
					$rmasuk = $qmasuk->getResultArray();
					$alasan_masuk =  @$rmasuk[0]['NAMASTATUS'];
				} else {
					$alasan_masuk = '';
				}

				if (trim($arow->ALASAN_KELUAR)!='' && $arow->ALASAN_KELUAR!=0) {
					$qkeluar = $this->mranap->qstatuskeluarranap($arow->ALASAN_KELUAR);
					// $qkeluar->getNumRows() > 0 ) {	
					$rkeluar = $qkeluar->getResultArray();
					$alasan_keluar =  @$rkeluar[0]['NAMASTATUS'];
				} else {
					$alasan_keluar = '';
				}

				$row[0] = $no;
				$row[1] = dateformatindo($arow->TGL_MASUKRS_AWAL,92);
				$row[2] = $arow->NOMR;
				$row[3] = $arow->NORAWAT;
				$row[4] =  $arow->TITLE.' '.html_decode($arow->namapasien).' &nbsp;  <span class="badge bg-primary">'.$arow->JENISKELAMIN.'</span><br>'.$titipan;
				$row[5] =  $arow->ALAMAT.' '.$namakecamatan ;
				$row[6] =  dateformatindo($arow->TGLLAHIR,71);
				$row[7] =  $nama_dokter ;
				$row[8] = $arow->carabayar.' / '.$arow->kelas_asal;
				$row[9] = $alasan_masuk;
				$row[10] = $alasan_keluar;
				$row[11] = dateformatindo($arow->TGL_MASUKRS,92);
				$row[12] = date_empty_1970(dateformatindo($arow->TGL_KELUARRS,92));
				$row[13] = $arow->namakamar.' / '.$arow->NOTT;
				$row[14] = $jml_hari;
				$row[15] = $arow->PJ_1;
				$row[16] = $arow->ALAMATPJ_1;
				$row[17] = $arow->TELP_PJ1;
				$row[18] = $this->simrs->get_nama_karyawan($arow->NIP);
				$data[] = $row;
			}
			$output = [
				"draw" => $this->request->getPost('draw'),
				"recordsTotal" => $this->mranap->count_all_ranap($tbl, $addwhere),
				"recordsFiltered" => $this->mranap->count_filtered_ranap($tbl, $column_search, $column_order, $order, $addwhere),
				"data" => $data
			];
			echo json_encode($output);
		// }
	}
	
	public function add_antrean_bpjs()
	{
			$idx = $this->request->getPost('sidxdaftar');
			//$datas = json_encode($this->request->getPost());
			//echo $datas['sidxdaftar'];
		// 	 return $this->response->setJSON([
    //     'status' => true,
    //     'message' => 'debug',
    //     'idx' => $idx
    // ]);
    //exit();

			if ($idx=='') {
					return $this->response->setJSON([
							'status' => false,
							'message' => 'IDXDAFTAR tidak ditemukan'
					])->setStatusCode(400);
			}

			$send = $this->lantrian->antreanreservasi_pendaftaran($idx);
			return $this->response->setJSON($send);

			// if ($send['status'] === true) {
			//              return $this->response->setJSON($send);
			// } else {
			//              return $this->response->setJSON($send)->setStatusCode(422);
			// }
	}

	// Method untuk save data pra admisi
	public function save_pra_admisi()
	{
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return $this->response->setJSON([
				'status' => 'error',
				'message' => 'Unauthorized'
			]);
		}

		$post = $this->request->getPost();
		
		// Process ijin penjelasan array
		$ijinPenjelasan = [];
		if(isset($post['ijin_penjelasan_nama']) && is_array($post['ijin_penjelasan_nama'])) {
			foreach($post['ijin_penjelasan_nama'] as $index => $nama) {
				if(!empty($nama) && isset($post['ijin_penjelasan_hubungan'][$index])) {
					$ijinPenjelasan[] = [
						'nama' => $nama,
						'hubungan' => $post['ijin_penjelasan_hubungan'][$index]
					];
				}
			}
		}
		
		$data = [
			'IDXPASIEN' => $post['idxpasien'],
			'IDXDAFTAR' => $post['idxdaftar'],
			'TIDAK_PULANG_SABTU' => isset($post['tidak_pulang_sabtu']) ? 1 : 0,
			'VEGETARIAN' => isset($post['vegetarian']) ? 1 : 0,
			'TOLAK_TRANSFUSI' => isset($post['tolak_transfusi']) ? 1 : 0,
			'TOLAK_OBAT_BABI' => isset($post['tolak_obat_babi']) ? 1 : 0,
			'TOLAK_IMUNISASI_BAYI' => isset($post['tolak_imunisasi_bayi']) ? 1 : 0,
			'TOLAK_ASUHAN_LAKI' => isset($post['tolak_asuhan_laki']) ? 1 : 0,
			'TOLAK_ASUHAN_PEREMPUAN' => isset($post['tolak_asuhan_perempuan']) ? 1 : 0,
			'TOLAK_TINDAKAN_HARI' => $post['tolak_tindakan_hari'] ?? null,
			'TOLAK_KAMAR_ANGKA' => $post['tolak_kamar_angka'] ?? null,
			'IBU_PASCA_LAHIR_TOLAK' => $post['ibu_pasca_lahir_tolak'] ?? null,
			'LAIN_NILAI_KEYAKINAN' => $post['lain_nilai_keyakinan'] ?? null,
			'TIDAK_DIKETAHUI_KEBERADAAN' => isset($post['tidak_diketahui_keberadaan']) ? 1 : 0,
			'TIDAK_DIKUNJUNGI' => isset($post['tidak_dikunjungi']) ? 1 : 0,
			'TIDAK_TERIMA_TELP' => isset($post['tidak_terima_telp']) ? 1 : 0,
			'TIDAK_IJIN_PENJELASAN' => isset($post['tidak_ijin_penjelasan']) ? 1 : 0,
			'IJIN_PENJELASAN_JSON' => !empty($ijinPenjelasan) ? json_encode($ijinPenjelasan) : null,
			'LAIN_PRIVASI' => $post['lain_privasi'] ?? null,
			'PRIVASI_KHUSUS_1' => $post['privasi_khusus_1'] ?? null,
			'PRIVASI_KHUSUS_2' => $post['privasi_khusus_2'] ?? null,
			'PRIVASI_KHUSUS_3' => $post['privasi_khusus_3'] ?? null,
			'PELEPASAN_INFO_NAMA_1' => $post['pelepasan_info_nama_1'] ?? null,
			'PELEPASAN_INFO_HUBUNGAN_1' => $post['pelepasan_info_hubungan_1'] ?? null,
			'PELEPASAN_INFO_NAMA_2' => $post['pelepasan_info_nama_2'] ?? null,
			'PELEPASAN_INFO_HUBUNGAN_2' => $post['pelepasan_info_hubungan_2'] ?? null,
			'CREATED_BY' => session()->get('idp'),
			'UPDATED_BY' => session()->get('idp')
		];

		$builder = $this->db->table('t_pra_admisi');
		
		// Check if data exists
		$existing = $builder->where([
			'IDXPASIEN' => $data['IDXPASIEN'],
			'IDXDAFTAR' => $data['IDXDAFTAR']
		])->get()->getRowArray();

		try {
			if ($existing) {
				// Update
				unset($data['CREATED_BY']);
				$builder->where([
					'IDXPASIEN' => $data['IDXPASIEN'],
					'IDXDAFTAR' => $data['IDXDAFTAR']
				])->update($data);
			} else {
				// Insert
				$builder->insert($data);
			}

			return $this->response->setJSON([
				'status' => 'success',
				'message' => 'Data berhasil disimpan'
			]);
		} catch (\Exception $e) {
			return $this->response->setJSON([
				'status' => 'error',
				'message' => 'Gagal menyimpan data: ' . $e->getMessage()
			]);
		}
	}

	// Method untuk get data pra admisi
	public function get_pra_admisi()
	{
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return $this->response->setJSON([
				'status' => 'error',
				'message' => 'Unauthorized'
			]);
		}

		$idp = $this->request->getGet('idp');
		$idx = $this->request->getGet('idx');

		$builder = $this->db->table('t_pra_admisi');
		$data = $builder->where([
			'IDXPASIEN' => $idp,
			'IDXDAFTAR' => $idx
		])->get()->getRowArray();

		if ($data) {
			return $this->response->setJSON([
				'status' => 'success',
				'data' => $data
			]);
		} else {
			return $this->response->setJSON([
				'status' => 'success',
				'data' => null
			]);
		}
	}
}