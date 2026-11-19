<?php
/* controller for Registrasi by irfani@gmail.com on 11 April 2023*/

namespace App\Controllers;
use App\Models\Mdt;
use App\Models\Mdt_reg;
use App\Models\Mrajal;
use App\Models\Mpenunjang;
use App\Libraries\Tree;
use CodeIgniter\Debug\Toolbar\Collectors\Views;

class Igd extends SimrsController
{

	protected $db;
	public function __construct()
	{
		$this->db = db_connect();
		$this->mrajal = new Mrajal();
		$this->mpenunjang = new Mpenunjang();
		$this->vfolder ='igd/';
	}

	public function index()
	{
		return redirect()->to('/igd/daftarkunjunganperiksa');
	}

	//s : Daftar Kunjungan Periksa
	public function daftarkunjungan() {
		$data['menuid'] = $menuid = 352;
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		if (!$this->mapp->have_menu_access(session()->get('levelid'), $menuid)) {
			return redirect()->to(base_url('warning/alert/2'));
		}

		$data['content_title'] = 'Kunjungan Periksa';
		$data['menunav'] =  $this->lapp->menu_navigation(351);
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['main_content'] = '';
		$data['add_js'] = '';
		
		return view($this->vfolder.'kunjungan_gd_view', $data);
	}

	public function pasien_getdata_gd() {
		$this->mdt = new Mdt_reg();
		$tbl = "t_pendaftaran a";
		$column_order = [null,null,null,'a.JAMREG','a.NOMR','b.NAMA','b.TGLLAHIR','a.PASIENBARU','d.NAMA','f.JAM_MULAI','e.keterangan'];
		$column_search = ['a.JAMREG','a.NOMR','b.NAMA','b.TGLLAHIR','a.PASIENBARU','d.NAMA','f.JAM_MULAI','e.keterangan'];
		$order = ['a.JAMREG' => 'DESC'];
		$addwhere = ['a.KDPOLY'=>'14','a.BAYI_LAHIR !='=>'1','a.BATAL'=>'0'];
		// if ($this->request->getPost()) {
			$lists = $this->mdt->get_dt_kunjungan($tbl, $column_search, $column_order, $order, $addwhere);
			$data = [];
			$no = $this->request->getPost("start");
			foreach ($lists as $arow) {
				$no++;
				$row = [];
				$isbaru = ($arow->PASIENBARU=='0')?'Lama':'Baru';
				$qcek_perawat = $this->mrajal->cek_diagnosakep($arow->IDXDAFTAR);
				$_link_perawat = $this->mapp->linkasesmen_klinik($arow->KDPOLY,'2');
				
				$link_as_perawat = base_url().$_link_perawat.'?idx='.$arow->IDXDAFTAR.'&idp='.$arow->IDXPASIEN.'&baru='.$arow->PASIENBARU;
				if (count($qcek_perawat->getResult()) > 0 ) {
					$css_btn='btn-success'; $teks = ' Sudah ';
				} else {
				  	$css_btn='btn-primary'; $teks = ' Periksa ';
				}	
				$btn_act = '<a href="'.$link_as_perawat.'" class="btn '.$css_btn.' btn-sm" type="button" title="Asesmen Keperawatan">
					'.$teks.' </span></a>';
				
				$qcek_medis = $this->mrajal->cek_diagnosaterapi($arow->IDXDAFTAR);
			
				$_link_medis = $this->mapp->linkasesmen_klinik($arow->KDPOLY,'1');
				/* cek  link 9 asesmen dokter */
				$link_as_medis = base_url().$_link_medis.'?idx='.$arow->IDXDAFTAR.'&idp='.$arow->IDXPASIEN.'&baru='.$arow->PASIENBARU;
				if (count($qcek_medis->getResult()) > 0 ) {
					
					$css_btn='btn-success'; $teks = ' Sudah ';
				} else {
					$css_btn='btn-primary'; $teks = ' Periksa ';
					
				}
				$btn_act1 = '<a href="'.$link_as_medis.'" class="btn '.$css_btn.' btn-sm" type="button" title="Asesmen Dokter">
				'.$teks.' </span></a>';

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
				
					$start_daftar = (!empty($arow->START_DAFTAR) && $arow->START_DAFTAR!='')?date_empty_1970(dateformatindo($arow->START_DAFTAR,92)):'';
				$stop_daftar = (!empty($arow->STOP_DAFTAR) && $arow->STOP_DAFTAR!='')?date_empty_1970(dateformatindo($arow->STOP_DAFTAR,10)):'';
		
				$kunjungan_color = ($arow->PASIENBARU=='0')?'bg-secondary':'bg-success';
				$row[0] = $no;
				$row[1] = $btn_act;
				$row[2] = $btn_act1;
				//$row[3] = dateformatindo($arow->START_DAFTAR,92).' s/d '. dateformatindo($arow->STOP_DAFTAR,10);
				$row[3] = '<span data-order="'.$arow->JAMREG.'">'.$start_daftar.' s/d '. $stop_daftar.'</span>';
				$row[4] = $arow->NOMR;
				$row[5] = html_decode($arow->namapx).' &nbsp;  <span class="badge bg-primary">'.$arow->JENISKELAMIN.'</span>';
				$row[6] =  dateformatindo($arow->TGLLAHIR,71);
				$row[7] = '<span class="badge '.$kunjungan_color.'">'.$isbaru.'</span>';
				$row[8] = $arow->namapoly;
				$row[9] =  $jam_periksa;
				$row[10] =  $dokter;
				$row[11] = $arow->keterangan;
				$row[12] = $arow->carabayar;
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
	//e : Daftar Kunjungan Periksa

	//s : Kunjungan Dokter
	public function kunjungandokter() {
		$data['menuid'] = $menuid = 353;
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		if (!$this->mapp->have_menu_access(session()->get('levelid'), $menuid)) {
			return redirect()->to(base_url('warning/alert/2'));
		}

		$data['content_title'] = 'Kunjungan Dokter';
		$data['menunav'] =  $this->lapp->menu_navigation(351);
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['main_content'] = '';
		$data['add_js'] = '';
		
		return view($this->vfolder.'kunjungan_dokter_view', $data);
	}

	public function getdata_kunjungan_dokter() {
		$this->mdt = new Mdt_reg();
		$tbl = "t_diagnosadanterapi a";
		$column_order = [null,'g.START_DAFTAR','b.NOMR','b.NAMA','b.TGLLAHIR','a.DPJP','d.NAMA','a.JAM_MULAI','a.ICD_10DOK','f.PASIENBARU','e.keterangan'];
		$column_search = ['g.START_DAFTAR','b.NOMR','b.NAMA','b.TGLLAHIR','a.DPJP','d.NAMA','a.JAM_MULAI','a.ICD_10DOK','f.PASIENBARU','e.keterangan'];
		$order = ['g.START_DAFTAR' => 'DESC'];
		$addwhere = ['a.STATUSID'=>'1','f.BATAL'=>'0'];
		if ($this->request->getPost()) {
			$lists = $this->mdt->get_dt_kunjungan_dokter($tbl, $column_search, $column_order, $order, $addwhere);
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
				$row[5] =  $dokter;
				$row[6] = $arow->namapoly;
				$row[7] =  $jam_periksa;
				$row[8] =  $this->mapp->get_icd10(@$arow->ICD_10DOK);
				$row[9] = $arow->keterangan;
				$row[10] = '<span class="badge '.$kunjungan_color.'">'.$isbaru.'</span>';
				$row[11] = $arow->carabayar;
				$data[] = $row;
			}
			$output = [
				"draw" => $this->request->getPost('draw'),
				"recordsTotal" => $this->mdt->count_all_kunjungan_dokter($tbl, $addwhere),
				"recordsFiltered" => $this->mdt->count_filtered_kunjungan_dokter($tbl, $column_search, $column_order, $order, $addwhere),
				"data" => $data
			];
			echo json_encode($output);
		} 
	}
	//e : Kunjungan Dokter

	//s : Kunjungan Perawat
	public function kunjunganperawat() {
		$data['menuid'] = $menuid = 385;
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		if (!$this->mapp->have_menu_access(session()->get('levelid'), $menuid)) {
			return redirect()->to(base_url('warning/alert/2'));
		}

		$data['content_title'] = 'Kunjungan Perawat';
		$data['menunav'] =  $this->lapp->menu_navigation(351);
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['main_content'] = '';
		$data['add_js'] = '';
		
		return view($this->vfolder.'kunjungan_perawat_view', $data);
	}

	public function getdata_kunjungan_perawat() {
		$this->mdt = new Mdt_reg();
		$tbl = "t_diagnosakep a";
		$column_order = [null,'g.START_DAFTAR','b.NOMR','b.NAMA','b.TGLLAHIR','a.created_by','d.NAMA','a.jam_mulai','a.id_diagnosis','f.PASIENBARU','e.keterangan'];
		$column_search = ['g.START_DAFTAR','b.NOMR','b.NAMA','b.TGLLAHIR','a.created_by','d.NAMA','a.jam_mulai','a.id_diagnosis','f.PASIENBARU','e.keterangan'];
		$order = ['g.START_DAFTAR' => 'DESC'];
		$addwhere = ['a.STATUSID'=>'1','f.BATAL'=>'0'];
		if ($this->request->getPost()) {
			$lists = $this->mdt->get_dt_kunjungan_perawat($tbl, $column_search, $column_order, $order, $addwhere);
			$data = [];
			$no = $this->request->getPost("start");
			foreach ($lists as $arow) {
				$no++;
				$row = [];
				$isbaru = ($arow->PASIENBARU=='0')?'Lama':'Baru';
				
				if ($arow->created_by!='0' && $arow->created_by!='') {
					$perawat = $this->simrs->get_nama_karyawan($arow->created_by);					
				} else {
					$perawat = '';
				}

				if ($arow->jam_mulai!='') {
					if (dateformatindo($arow->jam_mulai,6) == dateformatindo($arow->jam_selesai,6) ) {
						$jam_periksa = dateformatindo($arow->jam_mulai,92).' s/d '.dateformatindo($arow->jam_selesai,10);
					} else {
						$jam_periksa = dateformatindo($arow->jam_mulai,92).' s/d '.dateformatindo($arow->jam_selesai,92);
					}
				} else {
					$jam_periksa ='';
				}

				if (@$arow->KODE_RM=='RM-43b') {
					$qd = $this->mrajal->get_diagnosakeb(@$arow->id_diagnosis);
					if ($qd->getNumRows()>0) {
						$rd = $qd->getResultArray();
						$nama_diagnosis = $rd[0]['NAMA_DIAGNOSIS'];
					} else {
						$nama_diagnosis = '';
					}
				} else {
					$qd = $this->mrajal->get_diagnosakep(@$arow->id_diagnosis);
					if ($qd->getNumRows()>0) {
						$rd = $qd->getResultArray();
						$nama_diagnosis = $rd[0]['NAMA_DIAGNOSIS'];
					} else {
						$nama_diagnosis = '';
					}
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
				$row[8] =  $perawat;
				$row[9] = $nama_diagnosis;
				$row[10] = $arow->carabayar;
				$data[] = $row;
			}
			$output = [
				"draw" => $this->request->getPost('draw'),
				"recordsTotal" => $this->mdt->count_all_kunjungan_perawat($tbl, $addwhere),
				"recordsFiltered" => $this->mdt->count_filtered_kunjungan_perawat($tbl, $column_search, $column_order, $order, $addwhere),
				"data" => $data
			];
			echo json_encode($output);
		} 
	}
	//e : Kunjungan Perawat

	// s: triase gd
	public function triase() {
	
		$data['menuid'] = $menuid = 351;
		$data['current'] = $current =452;
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		if (!$this->mapp->have_menu_access(session()->get('levelid'), $current)) {
			return redirect()->to(base_url('warning/alert/2'));
		}

		$data['content_title'] = 'Triase GD';
		$data['menunav'] =  $this->lapp->menu_navigation($menuid);
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['main_content'] = '';
		$get_baru =  ($this->request->getGet('baru') OR trim($this->request->getGet('baru'))!='')?$this->request->getGet('baru'):'0';
		$data['add_js'] = 'add_qstring(\'idx='.trim($this->request->getGet('idx')).'&idp='.trim($this->request->getGet('idp')).'&baru='.trim($get_baru).'\');';
		
		return view($this->vfolder.'triase_gd', $data);
	}

	public function save_triase_igd() {
		if ($this->request->getPost('save')) {
			include (APPPATH."Views/igd/forms/inc.post_triase.php");
			session()->setFlashdata('message', 'Simpan Data Sukses');
			return redirect()->to(base_url('igd/triase?idx='.$this->request->getPost('txtidxdaftar').'&idp='.$this->request->getPost('txtidxpasien').''));
		}
		
	}

	public function print_triase() {
		$data = array();
		return view($this->vfolder.'prints/print_triase',$data);
	}
	// e: triase gd

	//s: as medis gawat darurat
	public function asmedis_gd() {
	
		$data['menuid'] = $menuid = 351;
		$data['current'] = $current =450;
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		if (!$this->mapp->have_menu_access(session()->get('levelid'), $current)) {
			return redirect()->to(base_url('warning/alert/2'));
		}

		$data['content_title'] = 'Pengkajian Medis Gawat Darurat';
		$data['menunav'] =  $this->lapp->menu_navigation($menuid);
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['main_content'] = '';
		$data['id_gambar'] = 1;
		$get_baru =  ($this->request->getGet('baru') OR trim($this->request->getGet('baru'))!='')?$this->request->getGet('baru'):'0';
		$data['add_js'] = 'add_qstring(\'idx='.trim($this->request->getGet('idx')).'&idp='.trim($this->request->getGet('idp')).'&baru='.trim($get_baru).'\');';
		
		return view($this->vfolder.'asmedis_gd', $data);
	}

	public function save_asmedis_gd() {
		if ($this->request->getPost('save')) {
			include (APPPATH."Views/igd/forms/inc.post_asmedis_gd.php");
			session()->setFlashdata('message', 'Simpan Data Sukses');
			return redirect()->to(base_url('igd/asmedis_gd?idx='.$this->request->getPost('txtidxdaftar').'&idp='.$this->request->getPost('txtidxpasien').'&baru='.$this->request->getPost('baru').''));
		}
	}

	public function asmedis_gd_lanjutan($idx,$idp) {
		$data['menuid'] = $menuid = 351;
		$data['current'] = $current =450;
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		if (!$this->mapp->have_menu_access(session()->get('levelid'), $current)) {
			return redirect()->to(base_url('warning/alert/2'));
		}
		
		$data = ['idx'=>$idx,'idp'=>$idp];
		$data['id_gambar'] = 1;
		$data['content_title'] = 'Pengkajian Medis Gawat Darurat Lanjutan';
		$data['add_js'] = '';
		$data['add_js'] .= 'add_qstring(\'idx='.$idx.'&idp='.$idp.'\');';
		return view($this->vfolder.'asmedis_gd_lanjutan_view',$data);
	}

	public function save_asmedis_gd_lanjutan() {
		if ($this->request->getPost('save')) {
		
			include (APPPATH."Views/igd/forms/inc.post_asmedis_gd_lanjutan.php");	
			session()->setFlashdata('message', 'Simpan Data Sukses');
			return redirect()->to(base_url('igd/asmedis_gd_lanjutan/'.$this->request->getPost('txtidxdaftar').'/'.$this->request->getPost('txtidxpasien').''));
			
		}
	}
	//e: as medis gawat darurat
	//s: transfer pasien ke ranap
	public function transfer_pasien() {
		$data['menuid'] = $menuid = 351;
		$data['current'] = $current =453;
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		if (!$this->mapp->have_menu_access(session()->get('levelid'), $current)) {
			return redirect()->to(base_url('warning/alert/2'));
		}

		$data['content_title'] = 'Asesmen Keperawatan Gawat Darurat';
		$data['menunav'] =  $this->lapp->menu_navigation($menuid);
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['main_content'] = '';
		$get_baru =  ($this->request->getGet('baru') OR trim($this->request->getGet('baru'))!='')?$this->request->getGet('baru'):'0';
		$data['add_js'] = 'add_qstring(\'idx='.trim($this->request->getGet('idx')).'&idp='.trim($this->request->getGet('idp')).'&baru='.trim($get_baru).'\');';
		
		return view($this->vfolder.'transfer_pasien_view', $data);
	}

	public function save_transfer() {
		if ($this->request->getPost('save')) {
			include (APPPATH."Views/rajal/forms/inc.post_transfer_rajal.php");
			session()->setFlashdata('message', 'Simpan Data Sukses');
			return redirect()->to(base_url('igd/transfer_pasien?idx='.$this->request->getPost('txtidxdaftar').'&idp='.$this->request->getPost('txtidxpasien').''));
		}
	}

	public function print_transfer_rajal() {
		$data = array();
		return view('rajal/prints/print_transfer_rajal',$data);
	}
	//e: transfer pasien ke ranap
	
	//s: asesmen perawat gd
	public function asperawat_gd() {
		$data['menuid'] = $menuid = 351;
		$data['current'] = $current =451;
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		if (!$this->mapp->have_menu_access(session()->get('levelid'), $current)) {
			return redirect()->to(base_url('warning/alert/2'));
		}

		$data['content_title'] = 'Asesmen Keperawatan Gawat Darurat';
		$data['menunav'] =  $this->lapp->menu_navigation($menuid);
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['main_content'] = '';
		$get_baru =  ($this->request->getGet('baru') OR trim($this->request->getGet('baru'))!='')?$this->request->getGet('baru'):'0';
		$data['add_js'] = 'add_qstring(\'idx='.trim($this->request->getGet('idx')).'&idp='.trim($this->request->getGet('idp')).'&baru='.trim($get_baru).'\');';
		
		return view($this->vfolder.'asperawat_gd', $data);
	}

	public function save_asperawat_gd() {
		if ($this->request->getPost('save')) {
			include (APPPATH."Views/igd/forms/inc.post_asperawat_gd.php");
			session()->setFlashdata('message', 'Simpan Data Sukses');
			return redirect()->to(base_url('igd/asperawat_gd?idx='.$this->request->getPost('txtidxdaftar').'&idp='.$this->request->getPost('txtidxpasien').'&baru='.$this->request->getPost('baru').''));
		}
	}

	public function print_asperawat_gd() {
		$data = array();
		return view($this->vfolder.'prints/print_asperawat_gd',$data);
	}

	public function print_asperawat_gd_lanjutan() {
		$data = array();
		return view($this->vfolder.'prints/print_asperawat_gd_lanjutan',$data);
	}

	public function asbidan_ponek() {
		$data['menuid'] = $menuid = 351;
		$data['current'] = $current =451;
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		if (!$this->mapp->have_menu_access(session()->get('levelid'), $current)) {
			return redirect()->to(base_url('warning/alert/2'));
		}

		$data['content_title'] = 'Asesmen Kebidanan';
		$data['menunav'] =  $this->lapp->menu_navigation($menuid);
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['main_content'] = '';
		$get_baru =  ($this->request->getGet('baru') OR trim($this->request->getGet('baru'))!='')?$this->request->getGet('baru'):'0';
		$data['add_js'] = 'add_qstring(\'idx='.trim($this->request->getGet('idx')).'&idp='.trim($this->request->getGet('idp')).'&baru='.trim($get_baru).'\');';
		
		return view($this->vfolder.'asbidan_ponek_view', $data);
	}

	public function save_asbidan_ponek() {
		if ($this->request->getPost('save')) {
			include (APPPATH."Views/igd/forms/inc.post_asbidan_ponek.php");
			session()->setFlashdata('message', 'Simpan Data Sukses');
			return redirect()->to(base_url('igd/asbidan_ponek?idx='.$this->request->getPost('txtidxdaftar').'&idp='.$this->request->getPost('txtidxpasien').'&baru='.$this->request->getPost('baru').''));
		}
	}

	public function print_asbidan_gd() {
		$data = array();
		return view($this->vfolder.'prints/print_asbidan_ponek_gd',$data);
	}

	public function print_asbidan_gd_lanjutan() {
		$data = array();
		return view($this->vfolder.'prints/print_asbidan_ponek_gd_lanjutan',$data);
	}
	//e: asesmen perawat gawat darurat

	//s: eresep
	public function eresep() {
	
		$data['menuid'] = $menuid = 351;
		$data['current'] = $current =574;
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		if (!$this->mapp->have_menu_access(session()->get('levelid'), $current)) {
			return redirect()->to(base_url('warning/alert/2'));
		}

		$data['content_title'] = 'E-Resep';
		$data['menunav'] =  $this->lapp->menu_navigation($menuid);
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['main_content'] = '';
		$get_baru =  ($this->request->getGet('baru') OR trim($this->request->getGet('baru'))!='')?$this->request->getGet('baru'):'0';
		$data['add_js'] = 'add_qstring(\'idx='.trim($this->request->getGet('idx')).'&idp='.trim($this->request->getGet('idp')).'&baru='.trim($get_baru).'\');';
		
		return view($this->vfolder.'eresep', $data);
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
			return redirect()->to(base_url('igd/eresep?idx='.$this->request->getPost('txtidxdaftar').'&idp='.$this->request->getPost('txtidxpasien').'&baru='.$this->request->getPost('baru').''));
		}
	}
	//e: eresep

	//s: Order Penunjang
	public function orderlab() {
	
		$data['menuid'] = $menuid = 351;
		$data['current'] = $current =459;
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		if (!$this->mapp->have_menu_access(session()->get('levelid'), $current)) {
			return redirect()->to(base_url('warning/alert/2'));
		}

		$data['content_title'] = 'Order Laboratorium';
		$data['menunav'] =  $this->lapp->menu_navigation($menuid);
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['main_content'] = '';
		$get_baru =  ($this->request->getGet('baru') OR trim($this->request->getGet('baru'))!='')?$this->request->getGet('baru'):'0';
		$data['add_js'] = 'add_qstring(\'idx='.trim($this->request->getGet('idx')).'&idp='.trim($this->request->getGet('idp')).'&baru='.trim($get_baru).'\');';
		
		return view($this->vfolder.'orderlab_view', $data);
	}


	public function save_order_lab() {
		if ($this->request->getPost('save')) {
			$this->mpenunjang->order_lab_insert();
			session()->setFlashdata('message', 'Simpan Data Sukses');
			return redirect()->to(base_url('igd/orderlab?idx='.$this->request->getPost('txtidxdaftar').'&idp='.$this->request->getPost('txtidxpasien').''));
		}	
	}

	//s: order pa sitologi
	public function orderpa_sito() {
	
		$data['menuid'] = $menuid = 351;
		$data['current'] = $current =459;
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		if (!$this->mapp->have_menu_access(session()->get('levelid'), $current)) {
			return redirect()->to(base_url('warning/alert/2'));
		}

		$data['content_title'] = 'Order Patologi Anatomi Sitologi';
		$data['menunav'] =  $this->lapp->menu_navigation($menuid);
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['main_content'] = '';
		$get_baru =  ($this->request->getGet('baru') OR trim($this->request->getGet('baru'))!='')?$this->request->getGet('baru'):'0';
		$data['add_js'] = 'add_qstring(\'idx='.trim($this->request->getGet('idx')).'&idp='.trim($this->request->getGet('idp')).'&baru='.trim($get_baru).'\');';
		
		return view($this->vfolder.'orderpa_sito_view', $data);
	}

	public function save_order_sito() {
		if ($this->request->getPost('save')) {
			$this->mpenunjang->orderpa_sito_insert();
			session()->setFlashdata('message', 'Simpan Data Sukses');
			return redirect()->to(base_url('igd/orderpa_sito?idx='.$this->request->getPost('txtidxdaftar').'&idp='.$this->request->getPost('txtidxpasien').''));
		}	
	}
	//e: order pa sitologi

		//s: order pa histopatologi
	public function orderpa_histo() {
		$data['menuid'] = $menuid = 351;
		$data['current'] = $current = 459;
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		if (!$this->mapp->have_menu_access(session()->get('levelid'), $current)) {
			return redirect()->to(base_url('warning/alert/2'));
		}

		$data['menunav'] = $this->lapp->menu_navigation($menuid);
		$data['content_title'] = 'Pemintaan Patologi  Anatomi (Histopatologi)';
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['add_js'] = 'add_qstring(\'idx='.trim($this->request->getGet('idx')).'&idp='.trim($this->request->getGet('idp')).'\');';
		return view($this->vfolder.'orderpa_histo_view',$data);
	}

	public function save_order_histo() {
		if ($this->request->getPost('save')) {
			$this->mpenunjang->orderpa_histo_insert();
			session()->setFlashdata('message', 'Simpan Data Sukses');
			return redirect()->to(base_url('igd/orderpa_histo?idx='.$this->request->getPost('txtidxdaftar').'&idp='.$this->request->getPost('txtidxpasien').''));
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
	//e: order pa histopatologi

	public function orderrad() {
	
		$data['menuid'] = $menuid = 351;
		$data['current'] = $current =459;
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		if (!$this->mapp->have_menu_access(session()->get('levelid'), $current)) {
			return redirect()->to(base_url('warning/alert/2'));
		}

		$data['content_title'] = 'Order Radiologi';
		$data['menunav'] =  $this->lapp->menu_navigation($menuid);
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['main_content'] = '';
		$get_baru =  ($this->request->getGet('baru') OR trim($this->request->getGet('baru'))!='')?$this->request->getGet('baru'):'0';
		$data['add_js'] = 'add_qstring(\'idx='.trim($this->request->getGet('idx')).'&idp='.trim($this->request->getGet('idp')).'&baru='.trim($get_baru).'\');';
		
		return view($this->vfolder.'orderrad_view', $data);
	}

	public function save_order_rad() {
		if ($this->request->getPost('save')) {
			$this->mpenunjang->orderrad_insert();
			session()->setFlashdata('message', 'Simpan Data Sukses');
			return redirect()->to(base_url('igd/orderrad?idx='.$this->request->getPost('txtidxdaftar').'&idp='.$this->request->getPost('txtidxpasien').''));
		}	
	}

	public function penunjang_lainnya() {
	
		$data['menuid'] = $menuid = 351;
		$data['current'] = $current =464;
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		if (!$this->mapp->have_menu_access(session()->get('levelid'), $current)) {
			return redirect()->to(base_url('warning/alert/2'));
		}

		$data['content_title'] = 'Upload Penunjang Lainnya';
		$data['menunav'] =  $this->lapp->menu_navigation($menuid);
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
			return redirect()->to(base_url('igd/penunjang_lainnya?idx='.$this->request->getPost('txtidxdaftar').'&idp='.$this->request->getPost('txtidxpasien').''));
		}	
	}


	//e: Order Penunjang

	//s: Order OK
	public function orderok() {
	
		$data['menuid'] = $menuid = 351;
		$data['current'] = $current =458;
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		if (!$this->mapp->have_menu_access(session()->get('levelid'), $current)) {
			return redirect()->to(base_url('warning/alert/2'));
		}

		$data['content_title'] = 'Order Kamar Operasi';
		$data['menunav'] =  $this->lapp->menu_navigation($menuid);
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['main_content'] = '';
		$get_baru =  ($this->request->getGet('baru') OR trim($this->request->getGet('baru'))!='')?$this->request->getGet('baru'):'0';
		$data['add_js'] = 'add_qstring(\'idx='.trim($this->request->getGet('idx')).'&idp='.trim($this->request->getGet('idp')).'&baru='.trim($get_baru).'\');';
		
		return view($this->vfolder.'orderok_view', $data);
	}

	public function save_order_ok() {
		if ($this->request->getPost('save')) {	
			include (APPPATH."Views/rajal/forms/inc.post_orderok.php");
			session()->setFlashdata('message', 'Simpan Data Sukses');
			return redirect()->to(base_url('igd/orderok?idx='.$this->request->getPost('txtidxdaftar').'&idp='.$this->request->getPost('txtidxpasien').''));
		
	
			
		}
	}
	
	public function order_ok_del() {
		//$data = array();
		$id = enc_dec(2, $this->request->getPost('kode'));
		$this->mrajal->order_ok_del($id);
	}
	//e: Order OK

	//s: Order OK
	public function persiapan_ok() {
	
		$data['menuid'] = $menuid = 351;
		$data['current'] = $current =593;
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		if (!$this->mapp->have_menu_access(session()->get('levelid'), $current)) {
			return redirect()->to(base_url('warning/alert/2'));
		}

		$data['content_title'] = 'Order Kamar Operasi';
		$data['menunav'] =  $this->lapp->menu_navigation($menuid);
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['main_content'] = '';
		$get_baru =  ($this->request->getGet('baru') OR trim($this->request->getGet('baru'))!='')?$this->request->getGet('baru'):'0';
		$data['add_js'] = 'add_qstring(\'idx='.trim($this->request->getGet('idx')).'&idp='.trim($this->request->getGet('idp')).'&baru='.trim($get_baru).'\');';
		
		return view($this->vfolder.'persiapan_ok_view', $data);
	}

		public function save_persiapan_ok() {
		if ($this->request->getPost('save')) {	
			include (APPPATH."Views/rajal/forms/inc.post_form_persiapan_ok.php");	
			session()->setFlashdata('message', 'Simpan Data Sukses');
			return redirect()->to(base_url('igd/persiapan_ok?idx='.$this->request->getPost('txtidxdaftar').'&idp='.$this->request->getPost('txtidxpasien').''));
		} 	
	}
	//e: Order OK

	//s: Surat Keterangan Dokter

	public function skd_sakit() {
	
		$data['menuid'] = $menuid = 351;
		$data['current'] = $current =482;
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		if (!$this->mapp->have_menu_access(session()->get('levelid'), $current)) {
			return redirect()->to(base_url('warning/alert/2'));
		}

		$data['content_title'] = 'SKD Sakit';
		$data['menunav'] =  $this->lapp->menu_navigation($menuid);
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['main_content'] = '';
		$get_baru =  ($this->request->getGet('baru') OR trim($this->request->getGet('baru'))!='')?$this->request->getGet('baru'):'0';
		$data['add_js'] = 'add_qstring(\'idx='.trim($this->request->getGet('idx')).'&idp='.trim($this->request->getGet('idp')).'&baru='.trim($get_baru).'\');';
		
		return view($this->vfolder.'skd_sakit_view', $data);
	}

	public function skd_sehat() {
	
		$data['menuid'] = $menuid = 351;
		$data['current'] = $current =482;
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		if (!$this->mapp->have_menu_access(session()->get('levelid'), $current)) {
			return redirect()->to(base_url('warning/alert/2'));
		}

		$data['content_title'] = 'SKD Sehat';
		$data['menunav'] =  $this->lapp->menu_navigation($menuid);
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['main_content'] = '';
		$get_baru =  ($this->request->getGet('baru') OR trim($this->request->getGet('baru'))!='')?$this->request->getGet('baru'):'0';
		$data['add_js'] = 'add_qstring(\'idx='.trim($this->request->getGet('idx')).'&idp='.trim($this->request->getGet('idp')).'&baru='.trim($get_baru).'\');';
		
		return view($this->vfolder.'skd_sehat_view', $data);
	}

	
	public function skd_selesai_isolasi() {
	
		$data['menuid'] = $menuid = 351;
		$data['current'] = $current =482;
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		if (!$this->mapp->have_menu_access(session()->get('levelid'), $current)) {
			return redirect()->to(base_url('warning/alert/2'));
		}

		$data['content_title'] = 'Surat Keterangan Selsai Isolasi';
		$data['menunav'] =  $this->lapp->menu_navigation($menuid);
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['main_content'] = '';
		$get_baru =  ($this->request->getGet('baru') OR trim($this->request->getGet('baru'))!='')?$this->request->getGet('baru'):'0';
		$data['add_js'] = 'add_qstring(\'idx='.trim($this->request->getGet('idx')).'&idp='.trim($this->request->getGet('idp')).'&baru='.trim($get_baru).'\');';
		
		return view($this->vfolder.'skd_selesai_isolasi_view', $data);
	}

	public function skd_ket_kontrol() {
	
		$data['menuid'] = $menuid = 351;
		$data['current'] = $current =482;
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		if (!$this->mapp->have_menu_access(session()->get('levelid'), $current)) {
			return redirect()->to(base_url('warning/alert/2'));
		}

		$data['content_title'] = 'Surat Keterangan Kontrol';
		$data['menunav'] =  $this->lapp->menu_navigation($menuid);
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['main_content'] = '';
		$get_baru =  ($this->request->getGet('baru') OR trim($this->request->getGet('baru'))!='')?$this->request->getGet('baru'):'0';
		$data['add_js'] = 'add_qstring(\'idx='.trim($this->request->getGet('idx')).'&idp='.trim($this->request->getGet('idp')).'&baru='.trim($get_baru).'\');';
		
		return view($this->vfolder.'skd_kontrol_view.php', $data);
	}

	public function skd_penyebab_kematian() {
	
		$data['menuid'] = $menuid = 351;
		$data['current'] = $current =482;
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		if (!$this->mapp->have_menu_access(session()->get('levelid'), $current)) {
			return redirect()->to(base_url('warning/alert/2'));
		}

		$data['content_title'] = 'Sertifikat Medis Penyebab Kematian';
		$data['menunav'] =  $this->lapp->menu_navigation($menuid);
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['main_content'] = '';
		$get_baru =  ($this->request->getGet('baru') OR trim($this->request->getGet('baru'))!='')?$this->request->getGet('baru'):'0';
		$data['add_js'] = 'add_qstring(\'idx='.trim($this->request->getGet('idx')).'&idp='.trim($this->request->getGet('idp')).'&baru='.trim($get_baru).'\');';
		
		return view($this->vfolder.'skd_penyebab_kematian_view.php', $data);
	}
	//e: Surat Keterangan Dokter

	//s: Surat Persetujuan Tindakan

	public function srtpersetujuantindakan()
	{
		return redirect()->to('/igd/setuju_tindakan_dokter');
	}
	public function setuju_tindakan_dokter() {
	
		$data['menuid'] = $menuid = 351;
		$data['current'] = $current =465;
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		if (!$this->mapp->have_menu_access(session()->get('levelid'), $current)) {
			return redirect()->to(base_url('warning/alert/2'));
		}

		$data['content_title'] = 'Srt. Persetujuan Tindakan Kedokteran';
		$data['menunav'] =  $this->lapp->menu_navigation($menuid);
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['main_content'] = '';
		$get_baru =  ($this->request->getGet('baru') OR trim($this->request->getGet('baru'))!='')?$this->request->getGet('baru'):'0';
		$data['add_js'] = 'add_qstring(\'idx='.trim($this->request->getGet('idx')).'&idp='.trim($this->request->getGet('idp')).'&baru='.trim($get_baru).'\');';
		
		return view($this->vfolder.'setuju_tindakan_dokter_view', $data);
	}

	public function setuju_anastesi_lokal() {
	
		$data['menuid'] = $menuid = 351;
		$data['current'] = $current =465;
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		if (!$this->mapp->have_menu_access(session()->get('levelid'), $current)) {
			return redirect()->to(base_url('warning/alert/2'));
		}

		$data['content_title'] = 'Srt. Persetujuan Anastesi Lokal';
		$data['menunav'] =  $this->lapp->menu_navigation($menuid);
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['main_content'] = '';
		$get_baru =  ($this->request->getGet('baru') OR trim($this->request->getGet('baru'))!='')?$this->request->getGet('baru'):'0';
		$data['add_js'] = 'add_qstring(\'idx='.trim($this->request->getGet('idx')).'&idp='.trim($this->request->getGet('idp')).'&baru='.trim($get_baru).'\');';
		
		return view($this->vfolder.'setuju_anastesi_lokal_view', $data);
	}

	public function setuju_homecare() {
	
		$data['menuid'] = $menuid = 351;
		$data['current'] = $current =465;
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		if (!$this->mapp->have_menu_access(session()->get('levelid'), $current)) {
			return redirect()->to(base_url('warning/alert/2'));
		}

		$data['content_title'] = 'Srt. Persetujuan Homecare';
		$data['menunav'] =  $this->lapp->menu_navigation($menuid);
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['main_content'] = '';
		$get_baru =  ($this->request->getGet('baru') OR trim($this->request->getGet('baru'))!='')?$this->request->getGet('baru'):'0';
		$data['add_js'] = 'add_qstring(\'idx='.trim($this->request->getGet('idx')).'&idp='.trim($this->request->getGet('idp')).'&baru='.trim($get_baru).'\');';
		
		return view($this->vfolder.'setuju_homecare_view', $data);
	}

	public function setuju_anastesi_general() {
	
		$data['menuid'] = $menuid = 351;
		$data['current'] = $current =465;
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		if (!$this->mapp->have_menu_access(session()->get('levelid'), $current)) {
			return redirect()->to(base_url('warning/alert/2'));
		}

		$data['content_title'] = 'Srt. Persetujuan Anastesi General';
		$data['menunav'] =  $this->lapp->menu_navigation($menuid);
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['main_content'] = '';
		$get_baru =  ($this->request->getGet('baru') OR trim($this->request->getGet('baru'))!='')?$this->request->getGet('baru'):'0';
		$data['add_js'] = 'add_qstring(\'idx='.trim($this->request->getGet('idx')).'&idp='.trim($this->request->getGet('idp')).'&baru='.trim($get_baru).'\');';
		
		return view($this->vfolder.'setuju_anastesi_general_view', $data);
	}

	public function setuju_sedasi() {
	
		$data['menuid'] = $menuid = 351;
		$data['current'] = $current =465;
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		if (!$this->mapp->have_menu_access(session()->get('levelid'), $current)) {
			return redirect()->to(base_url('warning/alert/2'));
		}

		$data['content_title'] = 'Srt. Persetujuan Sedasi';
		$data['menunav'] =  $this->lapp->menu_navigation($menuid);
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['main_content'] = '';
		$get_baru =  ($this->request->getGet('baru') OR trim($this->request->getGet('baru'))!='')?$this->request->getGet('baru'):'0';
		$data['add_js'] = 'add_qstring(\'idx='.trim($this->request->getGet('idx')).'&idp='.trim($this->request->getGet('idp')).'&baru='.trim($get_baru).'\');';
		
		return view($this->vfolder.'setuju_sedasi_view', $data);
	}

	public function setuju_anastesi_regional() {
	
		$data['menuid'] = $menuid = 351;
		$data['current'] = $current =465;
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		if (!$this->mapp->have_menu_access(session()->get('levelid'), $current)) {
			return redirect()->to(base_url('warning/alert/2'));
		}

		$data['content_title'] = 'Srt. Persetujuan Anastesi Regional';
		$data['menunav'] =  $this->lapp->menu_navigation($menuid);
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['main_content'] = '';
		$get_baru =  ($this->request->getGet('baru') OR trim($this->request->getGet('baru'))!='')?$this->request->getGet('baru'):'0';
		$data['add_js'] = 'add_qstring(\'idx='.trim($this->request->getGet('idx')).'&idp='.trim($this->request->getGet('idp')).'&baru='.trim($get_baru).'\');';
		
		return view($this->vfolder.'setuju_anastesi_regional_view', $data);
	}
	//e: Surat Persetujuan Tindakan

	//s: Surat Penolakan Tindakan
	public function srtpenolakantindakan()
	{
		return redirect()->to('/igd/tolak_tindakan_dokter');
	}
	public function tolak_tindakan_dokter() {

		$data['menuid'] = $menuid = 351;
		$data['current'] = $current =475;
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		if (!$this->mapp->have_menu_access(session()->get('levelid'), $current)) {
			return redirect()->to(base_url('warning/alert/2'));
		}

		$data['content_title'] = 'Srt. Penolakan Tindakan Kedokteran';
		$data['menunav'] =  $this->lapp->menu_navigation($menuid);
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['main_content'] = '';
		$get_baru =  ($this->request->getGet('baru') OR trim($this->request->getGet('baru'))!='')?$this->request->getGet('baru'):'0';
		$data['add_js'] = 'add_qstring(\'idx='.trim($this->request->getGet('idx')).'&idp='.trim($this->request->getGet('idp')).'&baru='.trim($get_baru).'\');';
		
		return view($this->vfolder.'tolak_tindakan_dokter_view', $data);
	}

	public function tolak_anastesi_lokal() {

		$data['menuid'] = $menuid = 351;
		$data['current'] = $current =475;
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		if (!$this->mapp->have_menu_access(session()->get('levelid'), $current)) {
			return redirect()->to(base_url('warning/alert/2'));
		}

		$data['content_title'] = 'Srt. Penolakan Anastesi Lokal';
		$data['menunav'] =  $this->lapp->menu_navigation($menuid);
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['main_content'] = '';
		$get_baru =  ($this->request->getGet('baru') OR trim($this->request->getGet('baru'))!='')?$this->request->getGet('baru'):'0';
		$data['add_js'] = 'add_qstring(\'idx='.trim($this->request->getGet('idx')).'&idp='.trim($this->request->getGet('idp')).'&baru='.trim($get_baru).'\');';
		
		return view($this->vfolder.'tolak_anastesi_lokal_view', $data);
	}

	public function tolak_resusitasi() {

		$data['menuid'] = $menuid = 351;
		$data['current'] = $current =475;
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		if (!$this->mapp->have_menu_access(session()->get('levelid'), $current)) {
			return redirect()->to(base_url('warning/alert/2'));
		}

		$data['content_title'] = 'Srt. Penolakan Resusitasi';
		$data['menunav'] =  $this->lapp->menu_navigation($menuid);
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['main_content'] = '';
		$get_baru =  ($this->request->getGet('baru') OR trim($this->request->getGet('baru'))!='')?$this->request->getGet('baru'):'0';
		$data['add_js'] = 'add_qstring(\'idx='.trim($this->request->getGet('idx')).'&idp='.trim($this->request->getGet('idp')).'&baru='.trim($get_baru).'\');';
		
		return view($this->vfolder.'tolak_resusitasi_view', $data);
	}

	public function tolak_anastesi_regional() {

		$data['menuid'] = $menuid = 351;
		$data['current'] = $current =475;
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		if (!$this->mapp->have_menu_access(session()->get('levelid'), $current)) {
			return redirect()->to(base_url('warning/alert/2'));
		}

		$data['content_title'] = 'Srt. Penolakan Anastesi Regional';
		$data['menunav'] =  $this->lapp->menu_navigation($menuid);
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['main_content'] = '';
		$get_baru =  ($this->request->getGet('baru') OR trim($this->request->getGet('baru'))!='')?$this->request->getGet('baru'):'0';
		$data['add_js'] = 'add_qstring(\'idx='.trim($this->request->getGet('idx')).'&idp='.trim($this->request->getGet('idp')).'&baru='.trim($get_baru).'\');';
		
		return view($this->vfolder.'tolak_anastesi_regional_view', $data);
	}

	public function tolak_anastesi_general() {

		$data['menuid'] = $menuid = 351;
		$data['current'] = $current =475;
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		if (!$this->mapp->have_menu_access(session()->get('levelid'), $current)) {
			return redirect()->to(base_url('warning/alert/2'));
		}

		$data['content_title'] = 'Srt. Penolakan Anastesi General';
		$data['menunav'] =  $this->lapp->menu_navigation($menuid);
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['main_content'] = '';
		$get_baru =  ($this->request->getGet('baru') OR trim($this->request->getGet('baru'))!='')?$this->request->getGet('baru'):'0';
		$data['add_js'] = 'add_qstring(\'idx='.trim($this->request->getGet('idx')).'&idp='.trim($this->request->getGet('idp')).'&baru='.trim($get_baru).'\');';
		
		return view($this->vfolder.'tolak_anastesi_general_view', $data);
	}

	public function tolak_sedasi() {

		$data['menuid'] = $menuid = 351;
		$data['current'] = $current =475;
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		if (!$this->mapp->have_menu_access(session()->get('levelid'), $current)) {
			return redirect()->to(base_url('warning/alert/2'));
		}

		$data['content_title'] = 'Srt. Penolakan Sedasi';
		$data['menunav'] =  $this->lapp->menu_navigation($menuid);
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['main_content'] = '';
		$get_baru =  ($this->request->getGet('baru') OR trim($this->request->getGet('baru'))!='')?$this->request->getGet('baru'):'0';
		$data['add_js'] = 'add_qstring(\'idx='.trim($this->request->getGet('idx')).'&idp='.trim($this->request->getGet('idp')).'&baru='.trim($get_baru).'\');';
		
		return view($this->vfolder.'tolak_sedasi_view', $data);
	}
	//e: Surat Penolakan 
	
	

	//s: Riwayat Tindakan Medis
	public function riwayattindakanmedis()
	{
		return redirect()->to('/igd/riwayat_tindakan');
	}
	public function input_tindakan() {
	
		$data['menuid'] = $menuid = 351;
		$data['current'] = $current =472;
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		if (!$this->mapp->have_menu_access(session()->get('levelid'), $current)) {
			return redirect()->to(base_url('warning/alert/2'));
		}

		$data['content_title'] = 'Input Tindakan';
		$data['menunav'] =  $this->lapp->menu_navigation($menuid);
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['main_content'] = '';
		$get_baru =  ($this->request->getGet('baru') OR trim($this->request->getGet('baru'))!='')?$this->request->getGet('baru'):'0';
		$data['add_js'] = 'add_qstring(\'idx='.trim($this->request->getGet('idx')).'&idp='.trim($this->request->getGet('idp')).'&baru='.trim($get_baru).'\');';
		
		return view($this->vfolder.'input_tindakan', $data);
	}

	public function riwayat_tindakan() {
	
		$data['menuid'] = $menuid = 351;
		$data['current'] = $current =472;
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		if (!$this->mapp->have_menu_access(session()->get('levelid'), $current)) {
			return redirect()->to(base_url('warning/alert/2'));
		}

		$data['content_title'] = 'Riwayat Tindakan Medis';
		$data['menunav'] =  $this->lapp->menu_navigation($menuid);
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['main_content'] = '';
		$get_baru =  ($this->request->getGet('baru') OR trim($this->request->getGet('baru'))!='')?$this->request->getGet('baru'):'0';
		$data['add_js'] = 'add_qstring(\'idx='.trim($this->request->getGet('idx')).'&idp='.trim($this->request->getGet('idp')).'&baru='.trim($get_baru).'\');';
		
		return view($this->vfolder.'riwayat_tindakan', $data);
	}
	
	//e: Riwayat Tindakan Medis

	//s: Edukasi Pasien
	public function edukasi_pasien() {
	
		$data['menuid'] = $menuid = 351;
		$data['current'] = $current =451;
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		if (!$this->mapp->have_menu_access(session()->get('levelid'), $current)) {
			return redirect()->to(base_url('warning/alert/2'));
		}

		$data['content_title'] = 'Catatan Edukasi Pasien Terintegrasi';
		$data['menunav'] =  $this->lapp->menu_navigation($menuid);
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['main_content'] = '';
		$get_baru =  ($this->request->getGet('baru') OR trim($this->request->getGet('baru'))!='')?$this->request->getGet('baru'):'0';
		$data['add_js'] = 'add_qstring(\'idx='.trim($this->request->getGet('idx')).'&idp='.trim($this->request->getGet('idp')).'&baru='.trim($get_baru).'\');';
		
		return view($this->vfolder.'edukasi_pasien_view', $data);
	}

	public function save_edukasi() {
		if ($this->request->getPost('save')) {
			include (APPPATH."Views/rajal/forms/inc.post_insert_edukasi.php");			
			session()->setFlashdata('message', 'Simpan Data Sukses');
			return redirect()->to(base_url('igd/edukasi_pasien?idx='.$this->request->getPost('txtidxdaftar').'&idp='.$this->request->getPost('txtidxpasien').''));
			
		}
		
	}

	public function print_edukasi() {
		$data = array();
		return view('rajal/prints/print_edukasi',$data);
	}
	
	public function form_edukasi_detail($id,$idkamar) {
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		$data = array();
		$data['content_title'] = 'Catatan Edukasi Pasien Terintegrasi';
		$data['IDT'] = enc_dec(2,$id);
		$data['idkamar'] =$idkamar;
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
	//e: Edukasi Pasien

	//s: alasan rujuk
	public function alasan_rujuk() {
			$output=''; $falasan_tindak_lanjut = text_simple_size('txtcatatan_tindak_lanjut','','200','required','40');
			if ($this->request->getPost('status') && $this->request->getPost('load_status')=='true') {
				$status_rujuk =  $this->request->getPost('status');
				if ($status_rujuk=='6') {
				   $output.='<table width="98%" class="table table-hover">
			<tr>
				
				<td width="10%">Alasan Rujuk</td>
				<td width="25%">
					  <select name="alasan_rujuk" class="required"><option value="" >--Pilih--</option>';
						
						$sdasar	= $this->db->query('select * from m_dasarrujuk');
						foreach ($sdasar->getResultArray() as $dsr_rujuk){ 
						$output.='<option value="'.$dsr_rujuk['kode'].'">'.$dsr_rujuk['nama'].'</option>';
						 } 
					  $output.='</select></td>
				  <td width="10%">Nama Rumah Sakit</td>
				  <td>: '.$falasan_tindak_lanjut.'</td>
				 
				</tr>
		  </table>';
	
		  }elseif($status_rujuk == '5'){ 
			$sql_poly = $this->mapp->qpoly(0);
		
	
		$output.='<table width="98%" class="table table-hover">
			<tr>
				
				<td width="10%">Klinik</td>
				<td width="40%">
					  <select name="selklinikrujuk" class="required select2 form-control form-control-sm" id="selklinikrujuk">
						<option value="" >--Pilih Klinik--</option>';
						foreach ($sql_poly->getResultArray() as $dat_poly){ 
							$output.='<option value="'.$dat_poly['ID'].'" >'.$dat_poly['NAMA'].'</option>';
						 }  
					  $output.='</select></td>
				  <td width="10%">Alasan Konsul
				  <td> '.$falasan_tindak_lanjut.'</td>
				</tr>
				
		  </table>';
				
		 } elseif($status_rujuk >= '7'){ 
		
	
		$output.='<table width="98%" class="table table-hover">
			<tr>
				  <td width="10%">Catatan 
				  <td>: '.$falasan_tindak_lanjut.'</td>
				</tr>
		  </table>';
				} elseif ($status_rujuk=='2') {
				$output.='<table width="98%" class="table table-hover">
			<tr>
			<td>Dokter yang merawat : <select name="seldokter_ranap" id="seldokter_ranap" class="select2 required">
			<option value="">--Pilih Dokter--</option>';
			
			 $qdokter = $this->mapp->qdokter(0);
			 foreach ($qdokter->getResultArray() as $rk) {
				 $sel = ($rk['ID']==@$DPJP_RANAP)?' selected':'';
				 $output .='<option value="'.$rk['ID'].'"'.$sel.'>'.$rk['NAMA'].'</option>';	
			 }
			 $output.='
			</select></td></tr>';
		   $output.='<tr>
				  <td>Kebutuhan jenis pelayanan  : &nbsp; '; 
				  $_arrkebpel = array("Preventif"=>'1', "Kuratif"=>'2', "Paliatif"=>'3', "Rehabilitatif"=>'4');
			$output .=checkbox_1('selkeb_pelayanan','', $_arrkebpel, 'required');
			$output.='
		  </td></tr>';
		   $output.='</table>';	
				} elseif ($status_rujuk=='4') {
				$output.='<table width="98%" class="table table-hover">
			<tr>
				  <td>Alasan : Kondisi Stabil, tidak Memerlukan Perawatan lagi di RS</td>
				  <td>Nama RS/Puskesmas :  '.$falasan_tindak_lanjut.'</td></td>
				  </tr></table>';	
				}
				elseif ($status_rujuk=='10') {
				$output.='<table width="98%" class="table table-hover">
			<tr>
				  <td>Alasan Menolak Ranap: </td>
				  <td>'.$falasan_tindak_lanjut.'</td></td>
				  </tr></table>';	
				} elseif ($status_rujuk=='1') {
					$sel1 = (@$TGL_KONTROL=='')?'checked':'';
					$sel2 = (@$TGL_KONTROL!='')?'checked':'';
					$output.='<table width="98%" class="table table-hover">
				<tr>
				  <td width="15%">Perlu Kontrol Lagi? </td>
				  <td width="85%">
					<div class="col-md-8">
				  <label  class="radio-inline font-weight-normal">
				  <input type="radio" name="seltgl_kontrol" value="0" id="seltgl_kontrol" class="required simple" '.$sel1.'> Tidak &nbsp;
				  </label>
				  <label class="radio-inline font-weight-normal">   <input type="radio" name="seltgl_kontrol" value="1" id="seltgl_kontrol" class="simple required" '.$sel2.'> Ya &nbsp;
				  </label>
				  '.text_date('txttgl_kontrol',@$TGL_KONTROL,'20','','[Tgl Kontrol]').'
				 </div>
				 </td>
				  </tr></table>';	
				} elseif ($status_rujuk=='12') {
					$output.= $falasan_tindak_lanjut;
				}
		   
			$output.='<script type="text/javascript">';
			$output.='$( "#txttgl_kontrol" ).datepicker({
	changeMonth: true,
	changeYear: true,
	yearRange: "-1:+1",
	dateFormat: "dd-mm-yy"
	});
	$("input#seltgl_kontrol").on(\'change\',function(event) {
			event.preventDefault();
			var val = $(\'input:radio[name=seltgl_kontrol]:checked\'); 
		 if (val.val()==\'1\') {
			
			 $(\'#txttgl_kontrol\').addClass(\'required\');
		 } else {
			
			 $(\'#txttgl_kontrol\').removeClass(\'required\').val(\'\'); 
		 }
		});
		$(\'#selklinikrujuk,#seldokter_ranap\').select2({
			width: \'resolve\' });';
			$output.='</script>';
	
			echo $output;
		  }
	}
	/* e; tindak lanjut / alasan rujuk */

	//s: img annote 
	public function imgnotes() {
    	if ($this->request->getPost('idxpasien') && $this->request->getPost('idxdaftar')) {
	 
     $object = array('IDXPASIEN'=>$this->request->getPost('idxpasien'),
'IDXDAFTAR'=>$this->request->getPost('idxdaftar'),
'x1'=>$this->request->getPost('x1'),
'y1'=>$this->request->getPost('y1'),
'height'=>$this->request->getPost('height'),
'width'=>$this->request->getPost('width'),
'note'=>$this->request->getPost('note'),
'note1'=>'',//$this->request->getPost('note1'),
/*'CREATED_DATE'=>NOW(),*/
'CREATED_BY'=>session()->get('idp'),
'STATUSID'=>1 );
    $this->db->set('CREATED_DATE',datenow());
	$this->db->insert('t_diagnosa_images', $object);
	
	$qnotes = $this->db->query("select * from t_diagnosa_images where IDXPASIEN='".$_REQUEST['idxpasien']."' and IDXDAFTAR='".$_REQUEST['idxdaftar']."' and STATUSID='1' order by ID ASC");

	$jumnotes = $qnotes->getNumRows();
	$z =1;
	foreach ($qnotes->getResultArray() as $rnotes) {
		  $
	  $dsp_note=trim($rnotes['note']);
	 echo $z.'. '.$dsp_note.' ';
	 if (session()->get('idp')==$rnotes['CREATED_BY']): 
	 echo '<a href="#" id="delklik" kode="'.$rnotes['ID'].'"><i class="fa fa-times fa-2x"> </i></a>';
	 endif;
	 echo '<input type="hidden" name="x'.$z.'" value="'.$rnotes['x1'].'" ><input type="hidden" name="y'.$z.'" value="'.$rnotes['y1'].'"><input type="hidden" name="h'.$z.'" value="'.$rnotes['height'].'"><input type="hidden" name="w'.$z.'" value="'.$rnotes['width'].'"><input type="hidden" name="n'.$z.'" value="'.$rnotes['note'].'">';
	 echo '<br><br>';
	 $z++;
     }
    }
  	}
	
	
	public function del_imgnotes() {
    	if ($this->request->getPost('kode')) {
			$object = array('STATUSID'=>'0','MOD_BY'=>session()->get('idp'),'MOD_DATE'=>datenow());	 
		    $builder = $this->db->table('t_diagnosa_images');
			$builder->where('ID', $this->request->getPost('kode'));
			$builder->update($object);
			
			
			$qnotes = $this->mrajal->get_img_anno($_REQUEST['idxpasien'],$_REQUEST['idxdaftar']);

			$jumnotes = $qnotes->getNumRows();
			$z =1;
			foreach ($qnotes->getResultArray() as $rnotes) {
			
			$dsp_note=trim($rnotes['note']);
			echo $z.'. '.$dsp_note.' ';
			if (session()->get('idp')==$rnotes['CREATED_BY']): 
			echo '<a href="#" id="delklik" kode="'.$rnotes['ID'].'" title="Hapus"><i class="fa fa-times fa-2x"> </i></a>';
			endif;
			echo '<input type="hidden" name="x'.$z.'" value="'.$rnotes['x1'].'" ><input type="hidden" name="y'.$z.'" value="'.$rnotes['y1'].'"><input type="hidden" name="h'.$z.'" value="'.$rnotes['height'].'"><input type="hidden" name="w'.$z.'" value="'.$rnotes['width'].'"><input type="hidden" name="n'.$z.'" value="'.$rnotes['note'].'">';
			echo '<br><br>';
			$z++;
			}
		}
  	}
	
	 public function load_action_imgnotes($idxpasien,$idxdaftar,$id_gambar) {
		$data['id_gambar'] =$id_gambar;
		$data['idxpasien'] =$idxpasien;
		$data['idxdaftar'] =$idxdaftar;
		return view($this->vfolder.'load_imgnotes_view',$data);
	 }
	
	 public function load_action_imgnotes_human($idxpasien,$idxdaftar) {
		$data['idxpasien'] =$idxpasien;
		$data['idxdaftar'] =$idxdaftar;
		return view($this->vfolder.'load_imgnotes_human_view',$data);
	 }

	public function save_img_anno() {
		//echo $_POST['annotation'];
		$fpost = $this->request->getPost();
		if (session()->get('idprofesi')=='4' && trim(@$fpost['annotationtext'])!='') {
			
		$details = json_decode($fpost['annotationDetails'],true);	
		$data_ins = array(
		'IDXPASIEN'=>trim($fpost['idxpasien']),
		'IDXDAFTAR'=>trim($fpost['idxdaftar']),
		'x1'=>$details['x'],
		'y1'=>$details['y'],
		'height'=>$details['height'],
		'width'=>$details['width'],
		'note'=>trim($fpost['annotationtext']),
		'IDIMAGE'=>$fpost['id_gambar'],
		'CREATED_BY'=>session()->get('idp'),
		'STATUSID'=>'1',
		'CREATED_DATE'=>datenow());	

		/*print_r($data_ins); 
		exit();*/
	    $builder = $this->db->table('t_diagnosa_images');
		$builder->insert($data_ins);
	
		}
	}
	  
	public function upd_img_anno() {
		//print_r($_POST); 
		$fpost = $this->request->getPost();
		if (session()->get('idprofesi')=='4' && trim(@$fpost['annotationtext'])!='') {
			
		$details = json_decode($fpost['annotationDetails'],true);	
		$data_upd = array(
		'x1'=>$details['x'],
		'y1'=>$details['y'],
		'height'=>$details['height'],
		'width'=>$details['width'],
		'note'=>trim($_POST['annotationtext']),
		'MOD_BY'=>session()->get('idp'),
		'MOD_DATE'=>datenow());

		$builder = $this->db->table('t_diagnosa_images');
		$builder->where('ID', trim($this->request->getPost('annotationid')));
		$builder->update($data_upd);
	
		} 
	  }
	  
	public function del_img_anno() {
		$this->db = db_connect();  
		$this->db->query("update t_diagnosa_images set STATUSID='0' where ID='".$this->request->getPost('annotationid')."' ");
		
	}
	//e: img annote

	//s: Lembar Observasi
	public function lembar_observasi() {
		$data['menuid'] = $menuid = 351;
		$data['current'] = $current = 587;
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		if (!$this->mapp->have_menu_access(session()->get('levelid'), $current)) {
			return redirect()->to(base_url('warning/alert/2'));
		}

		$data['menunav'] = $this->lapp->menu_navigation($menuid);
		$data['content_title'] = 'Lembar Observasi';
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['add_js'] = 'add_qstring(\'idx='.trim($this->request->getGet('idx')).'&idp='.trim($this->request->getGet('idp')).'\');';
		return view($this->vfolder.'lembar_observasi_view',$data);
	}

	public function save_lembar_observasi() {
		if ($this->request->getPost('save')) {
			include (APPPATH."Views/igd/forms/inc.post_lembar_observasi.php");		
			session()->setFlashdata('message', 'Simpan Data Sukses');
			return redirect()->to(base_url('igd/lembar_observasi?idx='.$this->request->getPost('txtidxdaftar').'&idp='.$this->request->getPost('txtidxpasien').''));
		}	
	}	

	public function lembar_observasi_del() {
		$id = enc_dec(2, $this->request->getPost('kode'));
		$this->mrajal->lembar_observasi_del($id);
	}

	public function print_lembar_observasi() {
		$data = array();
		return view($this->vfolder.'prints/print_lembar_observasi',$data);
	}
	//e: Lembar Observasi

	//s: Pemberian Obat
	public function pemberian_obat() {
		$data['menuid'] = $menuid = 351;
		$data['current'] = $current = 588;
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		if (!$this->mapp->have_menu_access(session()->get('levelid'), $current)) {
			return redirect()->to(base_url('warning/alert/2'));
		}

		$data['menunav'] = $this->lapp->menu_navigation($menuid);
		$data['content_title'] = 'Pemberian Obat';
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['add_js'] = 'add_qstring(\'idx='.trim($this->request->getGet('idx')).'&idp='.trim($this->request->getGet('idp')).'\');';
		return view($this->vfolder.'pemberian_obat_view',$data);
	}

	public function save_pemberian_obat() {
		if ($this->request->getPost('save')) {
			include (APPPATH."Views/igd/forms/inc.post_pemberian_obat.php");
					
			session()->setFlashdata('message', 'Simpan Data Sukses');
			return redirect()->to(base_url('igd/pemberian_obat?idx='.$this->request->getPost('txtidxdaftar').'&idp='.$this->request->getPost('txtidxpasien').''));
		}	
	}	

	public function pemberian_obat_del() {
		//$data = array();
		$id = enc_dec(2, $this->request->getPost('kode'));
		$this->mrajal->pemberian_obat_del($id);
	}
	//e: Pemberian Obat

	//s: Kolaborasi Tindakan
	public function kolaborasi_tindakan() {
		$data['menuid'] = $menuid =351;
		$data['current'] = $current = 589;
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		if (!$this->mapp->have_menu_access(session()->get('levelid'), $current)) {
			return redirect()->to(base_url('warning/alert/2'));
		}

		$data['menunav'] = $this->lapp->menu_navigation($menuid);
		$data['content_title'] = 'Tindakan Kolaborasi';
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['add_js'] = 'add_qstring(\'idx='.trim($this->request->getGet('idx')).'&idp='.trim($this->request->getGet('idp')).'\');';
		return view($this->vfolder.'kolaborasi_tindakan_view',$data);
	}

	public function save_tindakan_kolaborasi() {
		if ($this->request->getPost('save')) {
			include (APPPATH."Views/igd/forms/inc.post_kolaborasi_tindakan.php");
			session()->setFlashdata('message', 'Simpan Data Sukses');
			return redirect()->to(base_url('igd/kolaborasi_tindakan?idx='.$this->request->getPost('txtidxdaftar').'&idp='.$this->request->getPost('txtidxpasien').''));
		}	
	}	

	public function tindakan_kolaborasi_del() {
		//$data = array();
		$id = enc_dec(2, $this->request->getPost('kode'));
		$this->mrajal->tindakan_kolaborasi_del($id);
	}
	//e: Kolaborasi Tindakan

	//s: Pemberian Cairan
	public function pemberian_cairan() {
		$data['menuid'] = $menuid = 351;
		$data['current'] = $current = 590;
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		if (!$this->mapp->have_menu_access(session()->get('levelid'), $current)) {
			return redirect()->to(base_url('warning/alert/2'));
		}

		$data['menunav'] = $this->lapp->menu_navigation($menuid);
		$data['content_title'] = 'Pemberian Cairan / Kontrol Cairan';
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['add_js'] = 'add_qstring(\'idx='.trim($this->request->getGet('idx')).'&idp='.trim($this->request->getGet('idp')).'\');';
		return view($this->vfolder.'pemberian_cairan_view',$data);
	}

	public function save_pemberian_cairan() {
		if ($this->request->getPost('save')) {
			include (APPPATH."Views/igd/forms/inc.post_pemberian_cairan.php");
			session()->setFlashdata('message', 'Simpan Data Sukses');
			return redirect()->to(base_url('igd/pemberian_cairan?idx='.$this->request->getPost('txtidxdaftar').'&idp='.$this->request->getPost('txtidxpasien').''));
		}	
	}	

	public function pemberian_cairan_del() {
		 $id = enc_dec(2, $this->request->getPost('kode'));
		$this->mrajal->pemberian_cairan_del($id);
	}
	//e: Pemberian Cairan

	//s: pencatatan tindakan medis */
	public function pencatatan_tindakan() {
		$data['menuid'] = $menuid = 351;
		$data['current'] = $current = 591;
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		if (!$this->mapp->have_menu_access(session()->get('levelid'), $current)) {
			return redirect()->to(base_url('warning/alert/2'));
		}

		$data['menunav'] = $this->lapp->menu_navigation($menuid);
		$data['content_title'] = 'Riwayat Tindakan Medis';
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['add_js'] = 'add_qstring(\'idx='.trim($this->request->getGet('idx')).'&idp='.trim($this->request->getGet('idp')).'\');';
		return view($this->vfolder.'pencatatan_tindakan_view',$data); 
	}

	public function save_pencatatan_tindakan() {
		if ($this->request->getPost('save')) {
			include (APPPATH."Views/igd/forms/inc.post_pencatatan_tindakan.php");
			session()->setFlashdata('message', 'Simpan Data Sukses');
			return redirect()->to(base_url('igd/pencatatan_tindakan?idx='.$this->request->getPost('txtidxdaftar').'&idp='.$this->request->getPost('txtidxpasien').''));
		}	
	}	

	public function pencatatan_tindakan_del() {
		//$data = array();
		$id = enc_dec(2, $this->request->getPost('kode'));
		$this->mrajal->pencatatan_tindakan_del($id);
	}

	public function pencatatan_tindakan_print() {
		$data = array();
		return view($this->vfolder.'prints/print_pencatatan_tindakan',$data);
	}
	//s: pencatatan tindakan medis */

	//s: Konsultasi Dokter
	public function konsultasi_dokter() {
	
		$data['menuid'] = $menuid = 351;
		$data['current'] = $current =592;
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		if (!$this->mapp->have_menu_access(session()->get('levelid'), $current)) {
			return redirect()->to(base_url('warning/alert/2'));
		}

		$data['content_title'] = 'Konsultasi Dokter';
		$data['menunav'] =  $this->lapp->menu_navigation($menuid);
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['main_content'] = '';
		$get_baru =  ($this->request->getGet('baru') OR trim($this->request->getGet('baru'))!='')?$this->request->getGet('baru'):'0';
		$data['add_js'] = 'add_qstring(\'idx='.trim($this->request->getGet('idx')).'&idp='.trim($this->request->getGet('idp')).'&baru='.trim($get_baru).'\');';
		
		return view($this->vfolder.'konsultasi_dokter_view', $data);
	}


	public function save_konsultasi() {
		if ($this->request->getPost('save')) {	
			include (APPPATH."Views/rajal/forms/inc.post_form_konsultasi.php");	
			session()->setFlashdata('message', 'Simpan Data Sukses');
			return redirect()->to(base_url('igd/konsultasi_dokter?idx='.$this->request->getPost('txtidxdaftar').'&idp='.$this->request->getPost('txtidxpasien').''));
		} 
		}
		
	public function print_konsul_dokter() {
			$data['menuid'] = $menuid = 351;
			$data['current'] = $current =592;
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		if (!$this->mapp->have_menu_access(session()->get('levelid'), $current)) {
			return redirect()->to(base_url('warning/alert/2'));
		}
		$data['add_js'] = '';
		return view($this->vfolder.'prints/print_konsul',$data);
	}
	
	public function del_konsultasi() {
		if ($this->request->getPost('kode') && trim($this->request->getPost('kode'))!='') {
			$this->mranap->del_konsul_ranap(trim($this->request->getPost('kode')));
		}
	}
	
	public function form_jawaban_konsul() {
		$data['add_js'] = '';
		$data['content_title'] = 'Form Jawaban Konsul';
		return view($this->vfolder.'form_jawaban_konsul_view',$data); 
	}
	
	public function save_jawaban_konsul() {
		if ($this->request->getPost('save')) {	
		
			$data_upd = array(
			'TGL_JAWAB'=>date_saveto_db(trim($this->request->getPost('txttgl'))),
			'JAWABAN'=>trim(@$this->request->getPost('txtjawaban')),
			'TAMBAHAN_JAWABAN'=>trim(@$this->request->getPost('txttambah_jawaban')),
			'JAWAB_NIP'=>session()->get('idp'));	   

			$builder = $this->db->table('t_konsul_ranap');
            $builder->where('ID', trim($this->request->getPost('txtidt')));
            $builder->update($data_upd);
		
					
			session()->setFlashdata('message', 'Simpan Data Sukses');
			return redirect()->to(base_url('igd/konsultasi_dokter?idx='.$this->request->getPost('txtidxdaftar').'&idp='.$this->request->getPost('txtidxpasien').''));
		} 
	}
	//e: konsultasi dokter

	//s: order diet 
	public function order_diet() {
		$data['menuid'] = $menuid = 351;
		$data['current'] = $current = 652;
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		if (!$this->mapp->have_menu_access(session()->get('levelid'), $current)) {
			return redirect()->to(base_url('warning/alert/2'));
		}
		$data['content_title'] = 'Order Diet';
		$data['menunav'] =  $this->lapp->menu_navigation($menuid);
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['main_content'] = '';
		$data['add_js'] = '';
		$get_baru =  ($this->request->getGet('baru') OR trim($this->request->getGet('baru'))!='')?$this->request->getGet('baru'):'0';
		$data['add_js'] .= 'add_qstring(\'idx='.trim($this->request->getGet('idx')).'&idp='.trim($this->request->getGet('idp')).'&baru='.trim($get_baru).'\');';
	
		return view($this->vfolder.'order_diet_view', $data);
	}


	public function save_order_diet() {
		if ($this->request->getPost('save')) {
			include (APPPATH."Views/ranap/forms/inc.post_order_diet.php");	
			session()->setFlashdata('message', 'Simpan Data Sukses');
			return redirect()->to(base_url('igd/order_diet?idx='.$this->request->getPost('txtidxdaftar').'&idp='.$this->request->getPost('txtidxpasien').''));
		}
	}

	public function print_order_diet() {
		$data['add_js'] = '';
		return view($this->vfolder.'print/print_order_diet', $data);

	}
	
	public function del_diet_khusus() {
		if ($this->request->getPost('kode') && trim($this->request->getPost('kode'))!='') {
				$data_upd = array(
				'MOD_BY'=>session()->get('idp'),
				'MOD_DATE'=>datenow(),
				'STATUSID'=>0
				);
	  
  			$this->db->table('t_diet_khusus')->where('ID', trim($this->request->getPost('kode')))->update($data_upd);
		}
	}

	//e: order diet

	//s: form ppi
	public function form_ppi() {
		$data['menuid'] = $menuid = 351;
		$data['current'] = $current = 451;
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		if (!$this->mapp->have_menu_access(session()->get('levelid'), $current)) {
			return redirect()->to(base_url('warning/alert/2'));
		}

		$data['menunav'] = $this->lapp->menu_navigation($menuid);
		$data['content_title'] = 'Form PPI';
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['add_js'] = 'add_qstring(\'idx='.trim($this->request->getGet('idx')).'&idp='.trim($this->request->getGet('idp')).'\');';
		return view($this->vfolder.'form_ppi_view',$data);
	}

	public function save_form_ppi() {
		if ($this->request->getPost('save')) {
			include (APPPATH."Views/ranap/forms/inc.post_form_ppi.php");
			session()->setFlashdata('message', 'Simpan Data Sukses');
			return redirect()->to(base_url('igd/form_ppi?idx='.trim($this->request->getPost('txtidxdaftar')).'&idp='.trim($this->request->getPost('txtidxpasien')).''));
		}	
	}	

	public function del_form_ppi() {
		//$data = array();
		$id = trim($this->request->getPost('kode'));
		$this->mrajal->form_ppi_del($id);
	}
	//e: form ppi

	public function checklist_emr() {
		
		$data['menuid'] = $menuid = 351;
		$data['current'] = $current = 351;	
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		if (!$this->mapp->have_menu_access(session()->get('levelid'), $menuid)) {
			return redirect()->to(base_url('warning/alert/2'));
		}
		$data['content_title'] = 'Checklist EMR';
		$data['menunav'] =  $this->lapp->menu_navigation($menuid);
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['add_js'] = 'add_qstring(\'idx='.trim($this->request->getGet('idx')).'&idp='.trim($this->request->getGet('idp')).'\');';
		return view($this->vfolder.'checklist_emr_view', $data);	
	}

}