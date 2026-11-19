<?php
/* controller for Rawatjalan by irfani@gmail.com on 11 April 2023 */

namespace App\Controllers;
use App\Models\Mdt;
use App\Models\Mdt_reg;
use App\Models\Mrajal;
use App\Models\Mpenunjang;
use App\Libraries\Tree;
use App\Libraries\Lbpjs_vclaim;
use CodeIgniter\Debug\Toolbar\Collectors\Views;


class Rawatjalan extends SimrsController
{

	protected $db;
	public function __construct()
	{
		$this->db = db_connect();
		$this->dbantrian = db_connect('dbantrian');
		$this->mrajal = new Mrajal();
		$this->mpenunjang = new Mpenunjang();
		$this->lbpjs_vclaim = new Lbpjs_vclaim();
		$this->vfolder ='rajal/';
	}

	public function index()
	{
		return redirect()->to('/rawatjalan/daftarkunjunganperiksa');
	}

	//s : Daftar Kunjungan Periksa
	public function daftarkunjunganperiksa() {
		$menuid = 88;
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
			exit();
		}

		if (!$this->mapp->have_menu_access(session()->get('levelid'), $menuid)) {
			return redirect()->to(base_url('warning/alert/2'));
		}

		$data['content_title'] = 'Kunjungan Periksa';
		$data['menunav'] =  $this->lapp->menu_navigation(79);
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['main_content'] = '';
		$data['add_js'] = '';
		
		return view($this->vfolder.'kunjungan_rajal_view', $data);
	}

	public function pasien_getdata_rajal() {
		$this->mdt = new Mdt_reg();
		$tbl = "t_pendaftaran a";
		$column_order = [null,null,null,'g.START_DAFTAR','a.NOMR','b.NAMA','b.TGLLAHIR','a.PASIENBARU','d.NAMA','f.JAM_MULAI','a.DPJP','e.keterangan','c.NAMA'];
		$column_search = ['g.START_DAFTAR','a.NOMR','a.NO_ANTREAN','b.NAMA','b.TGLLAHIR','a.PASIENBARU','d.NAMA','f.JAM_MULAI','e.keterangan','c.NAMA'];
		$order = ['a.JAMREG' => 'DESC'];
		$addwhere = ['a.BATAL'=>'0','a.BAYI_LAHIR !='=>'1','a.KDPOLY !='=>'14'];


		//$addwhere = array('a.KDPOLY != 14  && `a.BATAL` =' => 0);
		if ($this->request->getPost()) {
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
				$btn_act = '<a href="'.$link_as_perawat.'" class="btn '.$css_btn.' btn-sm" type="button" title="Asesmen Keperawatan" target="_blank">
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
				$btn_act1 = '<a href="'.$link_as_medis.'" class="btn '.$css_btn.' btn-sm" type="button" title="Asesmen Dokter" target="_blank">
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
				$row[3] = '<span data-order="'.$arow->START_DAFTAR.'">'.$start_daftar.' s/d '. $stop_daftar.'</span>';
				//$row[3] = '<span data-order="'.$arow->JAMREG.'">'.dateformatindo($arow->JAMREG,92).'</span>';
				$row[4] = $arow->NOMR;
				$row[5] = '<strong>'.$arow->TITLE.' '.html_decode($arow->namapx).'</strong> &nbsp;  <span class="badge bg-primary">'.$arow->JENISKELAMIN.'</span>';
				$row[6] =  dateformatindo($arow->TGLLAHIR,71);
				$row[7] = '<span class="badge '.$kunjungan_color.'">'.$isbaru.'</span>';
				$row[8] = $arow->namapoly.'<br><span class="badge badge-md badge-info">'.$arow->NO_ANTREAN.'</span>';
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
		} 
	}
	//e : Daftar Kunjungan Periksa

	//s : Kunjungan Dokter
	public function kunjungandokter() {
		$menuid = 200;
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		if (!$this->mapp->have_menu_access(session()->get('levelid'), $menuid)) {
			return redirect()->to(base_url('warning/alert/2'));
		}

		$data['content_title'] = 'Kunjungan Dokter';
		$data['menunav'] =  $this->lapp->menu_navigation(79);
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['main_content'] = '';
		$data['add_js'] = '';
		
		return view($this->vfolder.'kunjungan_dokter_view', $data);
	}
	public function getdata_kunjungan_dokter() {
		$this->mdt = new Mdt_reg();
		$tbl = "t_diagnosadanterapi a";
		$column_order = [null,'g.START_DAFTAR','b.NOMR','b.NAMA','b.TGLLAHIR','a.DPJP','d.NAMA','a.JAM_MULAI','a.DIAGNOSA_MEDIS','f.PASIENBARU','e.keterangan'];
		$column_search = ['g.START_DAFTAR','b.NOMR','b.NAMA','b.TGLLAHIR','a.DPJP','d.NAMA','a.JAM_MULAI','a.DIAGNOSA_MEDIS','f.PASIENBARU','e.keterangan'];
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

				$diagnosa_medis2 = ($arow->DIAGNOSA_MEDIS2!='')? '<br> '.$arow->DIAGNOSA_MEDIS2 :'';
				
				$kunjungan_color = ($arow->PASIENBARU=='0')?'bg-secondary':'bg-success';
				$row[0] = $no;
				$row[1] = dateformatindo($arow->START_DAFTAR,92).' s/d '. dateformatindo($arow->STOP_DAFTAR,10);
				$row[2] = $arow->NOMR;
				$row[3] = html_decode($arow->namapx).' &nbsp;  <span class="badge bg-primary">'.$arow->JENISKELAMIN.'</span>';
				$row[4] =  dateformatindo($arow->TGLLAHIR,71);
				$row[5] =  $dokter;
				$row[6] = $arow->namapoly;
				$row[7] =  $jam_periksa;
				//$row[8] =  $this->mapp->get_icd10(@$arow->ICD_10DOK);
				$row[8] =  $arow->DIAGNOSA_MEDIS.$diagnosa_medis2;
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
		$menuid = 201;
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		if (!$this->mapp->have_menu_access(session()->get('levelid'), $menuid)) {
			return redirect()->to(base_url('warning/alert/2'));
		}

		$data['content_title'] = 'Kunjungan Perawat';
		$data['menunav'] =  $this->lapp->menu_navigation(79);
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

	//s: asesmen medis rajal
	public function asmedis_rajal() {
	
		$data['menuid'] = $menuid = 79;
		$data['current'] = $current =396;
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		if (!$this->mapp->have_menu_access(session()->get('levelid'), $current)) {
			return redirect()->to(base_url('warning/alert/2'));
		}

		$data['content_title'] = 'Pengkajian Medis Rawat Jalan';
		$data['menunav'] =  $this->lapp->menu_navigation($menuid);
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['main_content'] = '';
		$get_baru =  ($this->request->getGet('baru') OR trim($this->request->getGet('baru'))!='')?$this->request->getGet('baru'):'0';
		$data['add_js'] = 'add_qstring(\'idx='.trim($this->request->getGet('idx')).'&idp='.trim($this->request->getGet('idp')).'&baru='.trim($get_baru).'\');';
		$data['id_gambar'] = 1;
		return view($this->vfolder.'asmedis_rajal', $data);
	}

	public function save_asmedis_rajal() {
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		if ($this->request->getPost('save')) {
			include (APPPATH."Views/rajal/forms/inc.post_asmedis.php");
			session()->setFlashdata('message', 'Simpan Data Sukses');
			return redirect()->to(base_url('rawatjalan/asmedis_rajal?idx='.$this->request->getPost('txtidxdaftar').'&idp='.$this->request->getPost('txtidxpasien').'&baru='.$this->request->getPost('baru').''));
		}
	}


	public function print_asmedis_baru() {
		$data = array();
		return view($this->vfolder.'prints/print_asmedis_baru',$data);
	}

	public function print_asmedis_lama() {
		$data = array();
		return view($this->vfolder.'prints/print_asmedis_lama',$data);
	}

	public function asmedis_pd() {
	
		$data['menuid'] = $menuid = 79;
		$data['current'] = $current =396;
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		if (!$this->mapp->have_menu_access(session()->get('levelid'), $current)) {
			return redirect()->to(base_url('warning/alert/2'));
		}

		$data['content_title'] = 'Pengkajian Medis Penyakit Dalam Rawat Jalan';
		$data['menunav'] =  $this->lapp->menu_navigation($menuid);
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['main_content'] = '';
		$get_baru =  ($this->request->getGet('baru') OR trim($this->request->getGet('baru'))!='')?$this->request->getGet('baru'):'0';
		$data['add_js'] = 'add_qstring(\'idx='.trim($this->request->getGet('idx')).'&idp='.trim($this->request->getGet('idp')).'&baru='.trim($get_baru).'\');';
		$data['id_gambar'] = 1;
		return view($this->vfolder.'asmedis_pd', $data);
	}

	public function save_asmedis_pd() {
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		if ($this->request->getPost('save')) {
			include (APPPATH."Views/rajal/forms/inc.post_asmedis_pd.php");
			session()->setFlashdata('message', 'Simpan Data Sukses');
			return redirect()->to(base_url('rawatjalan/asmedis_pd?idx='.$this->request->getPost('txtidxdaftar').'&idp='.$this->request->getPost('txtidxpasien').'&baru='.$this->request->getPost('baru').''));
		}
	}


	public function print_asmedis_pd_baru() {
		$data = array();
		return view($this->vfolder.'prints/print_asmedis_pd_baru',$data);
	}

	public function print_asmedis_pd_lama() {
		$data = array();
		return view($this->vfolder.'prints/print_asmedis_pd_lama',$data);
	}

	public function asmedis_anak() {
	
		$data['menuid'] = $menuid = 79;
		$data['current'] = $current =396;
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		if (!$this->mapp->have_menu_access(session()->get('levelid'), $current)) {
			return redirect()->to(base_url('warning/alert/2'));
		}

		$data['content_title'] = 'Pengkajian Medis Anak Rawat Jalan';
		$data['menunav'] =  $this->lapp->menu_navigation($menuid);
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['main_content'] = '';
		$get_baru =  ($this->request->getGet('baru') OR trim($this->request->getGet('baru'))!='')?$this->request->getGet('baru'):'0';
		$data['add_js'] = 'add_qstring(\'idx='.trim($this->request->getGet('idx')).'&idp='.trim($this->request->getGet('idp')).'&baru='.trim($get_baru).'\');';
		$data['id_gambar'] = 1;
		return view($this->vfolder.'asmedis_anak', $data);
	}

	public function save_asmedis_anak() {
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		if ($this->request->getPost('save')) {
			include (APPPATH."Views/rajal/forms/inc.post_asmedis_anak.php");
			session()->setFlashdata('message', 'Simpan Data Sukses');
			return redirect()->to(base_url('rawatjalan/asmedis_anak?idx='.$this->request->getPost('txtidxdaftar').'&idp='.$this->request->getPost('txtidxpasien').'&baru='.$this->request->getPost('baru').''));
		}
	}


	public function print_asmedis_anak_baru() {
		$data = array();
		return view($this->vfolder.'prints/print_asmedis_anak_baru',$data);
	}

	public function print_asmedis_anak_lama() {
		$data = array();
		return view($this->vfolder.'prints/print_asmedis_anak_lama',$data);
	}

	public function asmedis_bedah() {
	
		$data['menuid'] = $menuid = 79;
		$data['current'] = $current =396;
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		if (!$this->mapp->have_menu_access(session()->get('levelid'), $current)) {
			return redirect()->to(base_url('warning/alert/2'));
		}

		$data['content_title'] = 'Pengkajian Medis Bedah Rawat Jalan';
		$data['menunav'] =  $this->lapp->menu_navigation($menuid);
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['main_content'] = '';
		$get_baru =  ($this->request->getGet('baru') OR trim($this->request->getGet('baru'))!='')?$this->request->getGet('baru'):'0';
		$data['add_js'] = 'add_qstring(\'idx='.trim($this->request->getGet('idx')).'&idp='.trim($this->request->getGet('idp')).'&baru='.trim($get_baru).'\');';
		$data['id_gambar'] = 2;
		return view($this->vfolder.'asmedis_bedah', $data);
	}

	public function save_asmedis_bedah() {
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		if ($this->request->getPost('save')) {
			include (APPPATH."Views/rajal/forms/inc.post_asmedis_bedah.php");
			session()->setFlashdata('message', 'Simpan Data Sukses');
			return redirect()->to(base_url('rawatjalan/asmedis_bedah?idx='.$this->request->getPost('txtidxdaftar').'&idp='.$this->request->getPost('txtidxpasien').'&baru='.$this->request->getPost('baru').''));
		}
	}

	public function print_asmedis_bedah_baru() {
		$data = array();
		return view($this->vfolder.'prints/print_asmedis_bedah_baru',$data);
	}

	public function print_asmedis_bedah_lama() {
		$data = array();
		return view($this->vfolder.'prints/print_asmedis_bedah_lama',$data);
	}

	public function asmedis_obsgyn() {
	
		$data['menuid'] = $menuid = 79;
		$data['current'] = $current =396;
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		if (!$this->mapp->have_menu_access(session()->get('levelid'), $current)) {
			return redirect()->to(base_url('warning/alert/2'));
		}

		$data['content_title'] = 'Pengkajian Medis Obsgyn Rawat Jalan';
		$data['menunav'] =  $this->lapp->menu_navigation($menuid);
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['main_content'] = '';
		$get_baru =  ($this->request->getGet('baru') OR trim($this->request->getGet('baru'))!='')?$this->request->getGet('baru'):'0';
		$data['add_js'] = 'add_qstring(\'idx='.trim($this->request->getGet('idx')).'&idp='.trim($this->request->getGet('idp')).'&baru='.trim($get_baru).'\');';
		$data['id_gambar'] = 3;
		return view($this->vfolder.'asmedis_obsgyn', $data);
	}

	public function save_asmedis_obsgyn() {
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		if ($this->request->getPost('save')) {
			include (APPPATH."Views/rajal/forms/inc.post_asmedis_obsgyn.php");
			session()->setFlashdata('message', 'Simpan Data Sukses');
			return redirect()->to(base_url('rawatjalan/asmedis_obsgyn?idx='.$this->request->getPost('txtidxdaftar').'&idp='.$this->request->getPost('txtidxpasien').'&baru='.$this->request->getPost('baru').''));
		}
	}


	public function print_asmedis_obsgyn_baru() {
		$data = array();
		return view($this->vfolder.'prints/print_asmedis_obgyn_baru',$data);
	}

	public function print_asmedis_obsgyn_lama() {
		$data = array();
		return view($this->vfolder.'prints/print_asmedis_obgyn_lama',$data);
	}

	public function asmedis_gigi() {
	
		$data['menuid'] = $menuid = 79;
		$data['current'] = $current =396;
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		if (!$this->mapp->have_menu_access(session()->get('levelid'), $current)) {
			return redirect()->to(base_url('warning/alert/2'));
		}

		$data['content_title'] = 'Pengkajian Medis Gigi Rawat Jalan';
		$data['menunav'] =  $this->lapp->menu_navigation($menuid);
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['main_content'] = '';
		$get_baru =  ($this->request->getGet('baru') OR trim($this->request->getGet('baru'))!='')?$this->request->getGet('baru'):'0';
		$data['add_js'] = 'add_qstring(\'idx='.trim($this->request->getGet('idx')).'&idp='.trim($this->request->getGet('idp')).'&baru='.trim($get_baru).'\');';
		$data['id_gambar'] = 4;
		return view($this->vfolder.'asmedis_gigi', $data);
	}

	public function save_asmedis_gigi() {
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		if ($this->request->getPost('save')) {
			include (APPPATH."Views/rajal/forms/inc.post_asmedis_gigi.php");
			session()->setFlashdata('message', 'Simpan Data Sukses');
			return redirect()->to(base_url('rawatjalan/asmedis_gigi?idx='.$this->request->getPost('txtidxdaftar').'&idp='.$this->request->getPost('txtidxpasien').'&baru='.$this->request->getPost('baru').''));
		}
	}


	public function print_asmedis_gigi_baru() {
		$data = array();
		return view($this->vfolder.'prints/print_asmedis_gigi_baru',$data);
	}

	public function print_asmedis_gigi_lama() {
		$data = array();
		return view($this->vfolder.'prints/print_asmedis_gigi_lama',$data);
	}

	public function asmedis_mata() {
	
		$data['menuid'] = $menuid = 79;
		$data['current'] = $current =396;
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		if (!$this->mapp->have_menu_access(session()->get('levelid'), $current)) {
			return redirect()->to(base_url('warning/alert/2'));
		}

		$data['content_title'] = 'Pengkajian Medis Mata Rawat Jalan';
		$data['menunav'] =  $this->lapp->menu_navigation($menuid);
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['main_content'] = '';
		$get_baru =  ($this->request->getGet('baru') OR trim($this->request->getGet('baru'))!='')?$this->request->getGet('baru'):'0';
		$data['add_js'] = 'add_qstring(\'idx='.trim($this->request->getGet('idx')).'&idp='.trim($this->request->getGet('idp')).'&baru='.trim($get_baru).'\');';
		$data['id_gambar'] = 5;
		return view($this->vfolder.'asmedis_mata', $data);
	}

	public function save_asmedis_mata() {
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		if ($this->request->getPost('save')) {
			include (APPPATH."Views/rajal/forms/inc.post_asmedis_mata.php");
			session()->setFlashdata('message', 'Simpan Data Sukses');
			return redirect()->to(base_url('rawatjalan/asmedis_mata?idx='.$this->request->getPost('txtidxdaftar').'&idp='.$this->request->getPost('txtidxpasien').'&baru='.$this->request->getPost('baru').''));
		}
	}


	public function print_asmedis_mata_baru() {
		$data = array();
		return view($this->vfolder.'prints/print_asmedis_mata_baru',$data);
	}

	public function print_asmedis_mata_lama() {
		$data = array();
		return view($this->vfolder.'prints/print_asmedis_mata_lama',$data);
	}

	public function asmedis_tht() {
	
		$data['menuid'] = $menuid = 79;
		$data['current'] = $current =396;
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		if (!$this->mapp->have_menu_access(session()->get('levelid'), $current)) {
			return redirect()->to(base_url('warning/alert/2'));
		}

		$data['content_title'] = 'Pengkajian Medis THT Rawat Jalan';
		$data['menunav'] =  $this->lapp->menu_navigation($menuid);
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['main_content'] = '';
		$get_baru =  ($this->request->getGet('baru') OR trim($this->request->getGet('baru'))!='')?$this->request->getGet('baru'):'0';
		$data['add_js'] = 'add_qstring(\'idx='.trim($this->request->getGet('idx')).'&idp='.trim($this->request->getGet('idp')).'&baru='.trim($get_baru).'\');';
		$data['id_gambar'] = 6;
		return view($this->vfolder.'asmedis_tht', $data);
	}

	public function save_asmedis_tht() {
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		if ($this->request->getPost('save')) {
			include (APPPATH."Views/rajal/forms/inc.post_asmedis_tht.php");
			session()->setFlashdata('message', 'Simpan Data Sukses');
			return redirect()->to(base_url('rawatjalan/asmedis_tht?idx='.$this->request->getPost('txtidxdaftar').'&idp='.$this->request->getPost('txtidxpasien').'&baru='.$this->request->getPost('baru').''));
		}
	}


	public function print_asmedis_tht_baru() {
		$data = array();
		return view($this->vfolder.'prints/print_asmedis_tht_baru',$data);
	}

	public function print_asmedis_tht_lama() {
		$data = array();
		return view($this->vfolder.'prints/print_asmedis_tht_lama',$data);
	}

	public function asmedis_rehab() {
	
		$data['menuid'] = $menuid = 79;
		$data['current'] = $current =396;
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		if (!$this->mapp->have_menu_access(session()->get('levelid'), $current)) {
			return redirect()->to(base_url('warning/alert/2'));
		}

		$data['content_title'] = 'Asesmen Rehabilitasi Medis Rawat Jalan';
		$data['menunav'] =  $this->lapp->menu_navigation($menuid);
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['main_content'] = '';
		$get_baru =  ($this->request->getGet('baru') OR trim($this->request->getGet('baru'))!='')?$this->request->getGet('baru'):'0';
		$data['add_js'] = 'add_qstring(\'idx='.trim($this->request->getGet('idx')).'&idp='.trim($this->request->getGet('idp')).'&baru='.trim($get_baru).'\');';
		$data['id_gambar'] = 1;
		return view($this->vfolder.'asmedis_rehab', $data);
	}

	public function save_asmedis_rehab() {
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		if ($this->request->getPost('save')) {
			include (APPPATH."Views/rajal/forms/inc.post_asmedis_rehab.php");
			session()->setFlashdata('message', 'Simpan Data Sukses');
			return redirect()->to(base_url('rawatjalan/asmedis_rehab?idx='.$this->request->getPost('txtidxdaftar').'&idp='.$this->request->getPost('txtidxpasien').'&baru='.$this->request->getPost('baru').''));
		}
	}


	public function print_asmedis_rehab_baru() {
		$data = array();
		return view($this->vfolder.'prints/print_asmedis_rehab_baru',$data);
	}

	public function print_asmedis_rehab_lama() {
		$data = array();
		return view($this->vfolder.'prints/print_asmedis_rehab_lama',$data);
	}

	public function resep_kacamata() {
		$data['menuid'] = $menuid = 79;
		$data['current'] = $current =396;
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		if (!$this->mapp->have_menu_access(session()->get('levelid'), $current)) {
			return redirect()->to(base_url('warning/alert/2'));
		}

		$data['content_title'] = 'Resep Kacamata';
		$data['menunav'] =  $this->lapp->menu_navigation($menuid);
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['main_content'] = '';
		$get_baru =  ($this->request->getGet('baru') OR trim($this->request->getGet('baru'))!='')?$this->request->getGet('baru'):'0';
		$data['add_js'] = 'add_qstring(\'idx='.trim($this->request->getGet('idx')).'&idp='.trim($this->request->getGet('idp')).'&baru='.trim($get_baru).'\');';
		return view($this->vfolder.'resep_kacamata',$data);
	}

	public function save_resep_kacamata() {
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		if ($this->request->getPost('save')) {
			include (APPPATH."Views/rajal/forms/inc.post_resep_kacamata.php");
			session()->setFlashdata('message', 'Simpan Data Sukses');
			return redirect()->to(base_url('rawatjalan/resep_kacamata?idx='.$this->request->getPost('txtidxdaftar').'&idp='.$this->request->getPost('txtidxpasien').'&baru='.$this->request->getPost('baru').''));
		}
	}

	public function del_resep_kacamata() {
		if ($this->request->getPost('kode') && trim($this->request->getPost('kode'))!='') {
			$this->mrajal->del_resep_kacamata(trim($this->request->getPost('kode')));
		}
	}

	//e: as medis rajal

		//s: Edukasi Pasien
		public function edukasi_pasien() {
	
			$data['menuid'] = $menuid = 79;
			$data['current'] = $current =405;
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
			if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
			}
			if ($this->request->getPost('save')) {
				include (APPPATH."Views/rajal/forms/inc.post_insert_edukasi.php");		
				session()->setFlashdata('message', 'Simpan Data Sukses');
				return redirect()->to(base_url('rawatjalan/edukasi_pasien?idx='.$this->request->getPost('txtidxdaftar').'&idp='.$this->request->getPost('txtidxpasien').'&baru='.$this->request->getPost('baru').''));
				
			}
			
		}
	
		public function print_edukasi() {
			$data = array();
			return view($this->vfolder.'prints/print_edukasi',$data);
		}
		
		public function form_edukasi_detail($id,$idkamar) {
			if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
				return redirect()->to('/login');
			}
	
			$data = array();
			$data['content_title'] = 'Catatan Edukasi Pasien Terintegrasi';
			$data['IDT'] = enc_dec(2,$id);
			$data['idkamar'] =$idkamar;
			return view($this->vfolder.'forms/edukasi',$data);
		}
		
		public function save_edukasi_detail() {
			if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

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

		//s: transfer pasien ke ranap
	public function transfer_pasien() {
		$data['menuid'] = $menuid = 79;
		$data['current'] = $current = 406;
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		if (!$this->mapp->have_menu_access(session()->get('levelid'), $current)) {
			return redirect()->to(base_url('warning/alert/2'));
		}

		$data['content_title'] = 'Transfer Pasien';
		$data['menunav'] =  $this->lapp->menu_navigation($menuid);
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['main_content'] = '';
		$get_baru =  ($this->request->getGet('baru') OR trim($this->request->getGet('baru'))!='')?$this->request->getGet('baru'):'0';
		$data['add_js'] = 'add_qstring(\'idx='.trim($this->request->getGet('idx')).'&idp='.trim($this->request->getGet('idp')).'&baru='.trim($get_baru).'\');';
		
		return view($this->vfolder.'transfer_pasien_view', $data);
	}

	public function save_transfer() {
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		if ($this->request->getPost('save')) {
			include (APPPATH."Views/rajal/forms/inc.post_transfer_rajal.php");
			session()->setFlashdata('message', 'Simpan Data Sukses');
			return redirect()->to(base_url('rawatjalan/transfer_pasien?idx='.$this->request->getPost('txtidxdaftar').'&idp='.$this->request->getPost('txtidxpasien').'&baru='.$this->request->getPost('baru').''));
		}
	}

	public function print_transfer_rajal() {
		$data = array();
		return view($this->vfolder.'prints/print_transfer_rajal',$data);
	}
	//e: transfer pasien ke ranap

	//s: as perawat rajal
	public function asperawat_rajal() {
		$data['menuid'] = $menuid = 79;
		$data['current'] = $current = 397;
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		if (!$this->mapp->have_menu_access(session()->get('levelid'), $current)) {
			return redirect()->to(base_url('warning/alert/2'));
		}

		$data['content_title'] = 'Asesmen Keperawatan Rawat Jalan Dewasa';
		$data['menunav'] =  $this->lapp->menu_navigation($menuid);
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['main_content'] = '';
		$get_baru =  ($this->request->getGet('baru') OR trim($this->request->getGet('baru'))!='')?$this->request->getGet('baru'):'0';
		$data['add_js'] = 'add_qstring(\'idx='.trim($this->request->getGet('idx')).'&idp='.trim($this->request->getGet('idp')).'&baru='.trim($get_baru).'\');';
		
		return view($this->vfolder.'asperawat_rajal', $data);
	}

	public function save_asperawat_dewasa() {
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		if ($this->request->getPost('save')) {
			include (APPPATH."Views/rajal/forms/inc.post_asperawat_dewasa.php");
			session()->setFlashdata('message', 'Simpan Data Sukses');
			return redirect()->to(base_url('rawatjalan/asperawat_rajal?idx='.$this->request->getPost('txtidxdaftar').'&idp='.$this->request->getPost('txtidxpasien').'&baru='.$this->request->getPost('baru').''));
		}
	}


	public function print_asperawat_dewasa_baru() {
		$data = array();
		return view($this->vfolder.'prints/print_asperawat_dewasa_baru',$data);
	}

	public function print_asperawat_dewasa_lama() {
		$data = array();
		return view($this->vfolder.'prints/print_asperawat_dewasa_lama',$data);
	}

	//s: Skrining Rawat Jalan (RM RJ 4)
	public function skrining_rajal() {
		$data['menuid'] = $menuid = 79;
		$data['current'] = $current = 750;
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		if (!$this->mapp->have_menu_access(session()->get('levelid'), $current)) {
			return redirect()->to(base_url('warning/alert/2'));
		}

		$data['content_title'] = 'Skrining Rawat Jalan';
		$data['menunav'] =  $this->lapp->menu_navigation($menuid);
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['main_content'] = '';
		$get_baru =  ($this->request->getGet('baru') OR trim($this->request->getGet('baru'))!='')?$this->request->getGet('baru'):'0';
		$data['add_js'] = 'add_qstring(\'idx='.trim($this->request->getGet('idx')).'&idp='.trim($this->request->getGet('idp')).'&baru='.trim($get_baru).'\');';

		return view($this->vfolder.'skrining_rajal', $data);
	}

	public function save_skrining_rajal() {
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		if ($this->request->getPost('save')) {
			include (APPPATH."Views/rajal/forms/inc.post_skrining_rajal.php");
			session()->setFlashdata('message', 'Simpan Data Sukses');
			return redirect()->to(base_url('rawatjalan/skrining_rajal?idx='.$this->request->getPost('txtidxdaftar').'&idp='.$this->request->getPost('txtidxpasien').''));
		}
	}

	public function print_skrining_rajal() {
		$data = array();
		return view($this->vfolder.'prints/print_skrining_rajal',$data);
	}
	//e: Skrining Rawat Jalan

	public function asperawat_anak() {
		$data['menuid'] = $menuid = 79;
		$data['current'] = $current = 397;
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		if (!$this->mapp->have_menu_access(session()->get('levelid'), $current)) {
			return redirect()->to(base_url('warning/alert/2'));
		}

		$data['content_title'] = 'Asesmen Keperawatan Rawat Jalan Anak';
		$data['menunav'] =  $this->lapp->menu_navigation($menuid);
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['main_content'] = '';
		$get_baru =  ($this->request->getGet('baru') OR trim($this->request->getGet('baru'))!='')?$this->request->getGet('baru'):'0';
		$data['add_js'] = 'add_qstring(\'idx='.trim($this->request->getGet('idx')).'&idp='.trim($this->request->getGet('idp')).'&baru='.trim($get_baru).'\');';
		
		return view($this->vfolder.'asperawat_anak', $data);
	}

	public function save_asperawat_anak() {
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		if ($this->request->getPost('save')) {
			include (APPPATH."Views/rajal/forms/inc.post_asperawat_anak.php");
			session()->setFlashdata('message', 'Simpan Data Sukses');
			return redirect()->to(base_url('rawatjalan/asperawat_anak?idx='.$this->request->getPost('txtidxdaftar').'&idp='.$this->request->getPost('txtidxpasien').'&baru='.$this->request->getPost('baru').''));
		}
	}


	public function print_asperawat_anak_baru() {
		$data = array();
		return view($this->vfolder.'prints/print_asperawat_anak_baru',$data);
	}

	public function print_asperawat_anak_lama() {
		$data = array();
		return view($this->vfolder.'prints/print_asperawat_anak_lama',$data);
	}

	public function asperawat_kebidanan() {
		$data['menuid'] = $menuid = 79;
		$data['current'] = $current = 397;
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		if (!$this->mapp->have_menu_access(session()->get('levelid'), $current)) {
			return redirect()->to(base_url('warning/alert/2'));
		}

		$data['content_title'] = 'Asesmen Kebidanan Rawat Jalan';
		$data['menunav'] =  $this->lapp->menu_navigation($menuid);
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['main_content'] = '';
		$get_baru =  ($this->request->getGet('baru') OR trim($this->request->getGet('baru'))!='')?$this->request->getGet('baru'):'0';
		$data['add_js'] = 'add_qstring(\'idx='.trim($this->request->getGet('idx')).'&idp='.trim($this->request->getGet('idp')).'&baru='.trim($get_baru).'\');';
		
		return view($this->vfolder.'asbidan_rajal', $data);
	}

	public function save_asbidan_rajal() {
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		if ($this->request->getPost('save')) {
			include (APPPATH."Views/rajal/forms/inc.post_asbidan_rajal.php");
			session()->setFlashdata('message', 'Simpan Data Sukses');
			return redirect()->to(base_url('rawatjalan/asperawat_kebidanan?idx='.$this->request->getPost('txtidxdaftar').'&idp='.$this->request->getPost('txtidxpasien').'&baru='.$this->request->getPost('baru').''));
		}
	}


	public function print_asbidan_baru() {
		$data = array();
		return view($this->vfolder.'prints/print_asbidan_rajal_baru',$data);
	}

	public function print_asbidan_lama() {
		$data = array();
		return view($this->vfolder.'prints/print_asbidan_rajal_lama',$data);
	}

	public function asperawat_geriatri() {
		$data['menuid'] = $menuid = 79;
		$data['current'] = $current = 397;
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		if (!$this->mapp->have_menu_access(session()->get('levelid'), $current)) {
			return redirect()->to(base_url('warning/alert/2'));
		}

		$data['content_title'] = 'Asesmen Keperawatan Rawat Jalan Geriatri';
		$data['menunav'] =  $this->lapp->menu_navigation($menuid);
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['main_content'] = '';
		$get_baru =  ($this->request->getGet('baru') OR trim($this->request->getGet('baru'))!='')?$this->request->getGet('baru'):'0';
		$data['add_js'] = 'add_qstring(\'idx='.trim($this->request->getGet('idx')).'&idp='.trim($this->request->getGet('idp')).'&baru='.trim($get_baru).'\');';
		
		return view($this->vfolder.'asperawat_geriatri', $data);
	}

	public function save_asperawat_geriatri() {
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		if ($this->request->getPost('save')) {
			include (APPPATH."Views/rajal/forms/inc.post_asperawat_geriatri.php");
			session()->setFlashdata('message', 'Simpan Data Sukses');
			return redirect()->to(base_url('rawatjalan/asperawat_geriatri?idx='.$this->request->getPost('txtidxdaftar').'&idp='.$this->request->getPost('txtidxpasien').'&baru='.$this->request->getPost('baru').''));
		}
	}


	public function print_asperawat_geriatri_baru() {
		$data = array();
		return view($this->vfolder.'prints/print_asperawat_geriatri_baru',$data);
	}

	public function print_asperawat_geriatri_lama() {
		$data = array();
		return view($this->vfolder.'prints/print_asperawat_geriatri_lama',$data);
	}

	public function asperawat_homecare() {
		$data['menuid'] = $menuid = 79;
		$data['current'] = $current = 397;
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		if (!$this->mapp->have_menu_access(session()->get('levelid'), $current)) {
			return redirect()->to(base_url('warning/alert/2'));
		}

		$data['content_title'] = 'Asesmen Keperawatan Rawat Jalan Homecare';
		$data['menunav'] =  $this->lapp->menu_navigation($menuid);
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['main_content'] = '';
		$get_baru =  ($this->request->getGet('baru') OR trim($this->request->getGet('baru'))!='')?$this->request->getGet('baru'):'0';
		$data['add_js'] = 'add_qstring(\'idx='.trim($this->request->getGet('idx')).'&idp='.trim($this->request->getGet('idp')).'&baru='.trim($get_baru).'\');';
		
		return view($this->vfolder.'asperawat_homecare', $data);
	}

	public function save_asperawat_homecare() {
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		if ($this->request->getPost('save')) {
			include (APPPATH."Views/rajal/forms/inc.post_asperawat_homecare.php");
			session()->setFlashdata('message', 'Simpan Data Sukses');
			return redirect()->to(base_url('rawatjalan/asperawat_homecare?idx='.$this->request->getPost('txtidxdaftar').'&idp='.$this->request->getPost('txtidxpasien').'&baru='.$this->request->getPost('baru').''));
		}
	}


	public function print_asperawat_homecare_baru() {
		$data = array();
		return view($this->vfolder.'prints/print_asperawat_homecare_baru',$data);
	}

	public function print_asperawat_homecare_lama() {
		$data = array();
		return view($this->vfolder.'prints/print_asperawat_homecare_lama',$data);
	}

	public function asperawat_kemoterapi() {
		$data['menuid'] = $menuid = 79;
		$data['current'] = $current = 397;
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		if (!$this->mapp->have_menu_access(session()->get('levelid'), $current)) {
			return redirect()->to(base_url('warning/alert/2'));
		}

		$data['content_title'] = 'Asesmen Keperawatan Rawat Jalan Kemoterapi';
		$data['menunav'] =  $this->lapp->menu_navigation($menuid);
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['main_content'] = '';
		$get_baru =  ($this->request->getGet('baru') OR trim($this->request->getGet('baru'))!='')?$this->request->getGet('baru'):'0';
		$data['add_js'] = 'add_qstring(\'idx='.trim($this->request->getGet('idx')).'&idp='.trim($this->request->getGet('idp')).'&baru='.trim($get_baru).'\');';
		
		return view($this->vfolder.'asperawat_kemoterapi', $data);
	}

	public function save_asperawat_kemoterapi() {
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		if ($this->request->getPost('save')) {
			include (APPPATH."Views/rajal/forms/inc.post_asperawat_kemoterapi.php");
			session()->setFlashdata('message', 'Simpan Data Sukses');
			return redirect()->to(base_url('rawatjalan/asperawat_kemoterapi?idx='.$this->request->getPost('txtidxdaftar').'&idp='.$this->request->getPost('txtidxpasien').'&baru='.$this->request->getPost('baru').''));
		}
	}


	public function print_asperawat_kemoterapi_baru() {
		$data = array();
		return view($this->vfolder.'prints/print_asperawat_kemoterapi_baru',$data);
	}

	public function print_asperawat_kemoterapi_lama() {
		$data = array();
		return view($this->vfolder.'prints/print_asperawat_kemoterapi_lama',$data);
	}
	//e: as perawat rajal

	
 //s: pencatatan tindakan medis */
	public function pencatatan_tindakan() {
		$data['menuid'] = $menuid = 79;
		$data['current'] = $current =721;
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		if (!$this->mapp->have_menu_access(session()->get('levelid'), $current)) {
			return redirect()->to(base_url('warning/alert/2'));
		}

		$data['menunav'] = $this->lapp->menu_navigation($menuid);
		$data['content_title'] = 'Pencatatan Tindakan Medis';
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$get_baru =  ($this->request->getGet('baru') OR trim($this->request->getGet('baru'))!='')?$this->request->getGet('baru'):'0';
		$data['add_js'] = 'add_qstring(\'idx='.trim($this->request->getGet('idx')).'&idp='.trim($this->request->getGet('idp')).'&baru='.trim($get_baru).'\');';
		return view($this->vfolder.'pencatatan_tindakan_view',$data); 
	}

	public function save_pencatatan_tindakan() {
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		if ($this->request->getPost('save')) {
			include (APPPATH."Views/igd/forms/inc.post_pencatatan_tindakan.php");
			session()->setFlashdata('message', 'Simpan Data Sukses');
			return redirect()->to(base_url('rawatjalan/pencatatan_tindakan?idx='.$this->request->getPost('txtidxdaftar').'&idp='.$this->request->getPost('txtidxpasien').'&baru='.$this->request->getPost('baru').''));
		}	
	}	

	//s: pencatatan tindakan medis */ 


	//s: as rehab medis
	public function asperawat_fisioterapi() {
		$data['menuid'] = $menuid = 79;
		$data['current'] = $current = 398;
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		if (!$this->mapp->have_menu_access(session()->get('levelid'), $current)) {
			return redirect()->to(base_url('warning/alert/2'));
		}

		$data['content_title'] = 'Asesmen Keperawatan Rawat Jalan Fisioterapi';
		$data['menunav'] =  $this->lapp->menu_navigation($menuid);
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['main_content'] = '';
		$get_baru =  ($this->request->getGet('baru') OR trim($this->request->getGet('baru'))!='')?$this->request->getGet('baru'):'0';
		$data['add_js'] = 'add_qstring(\'idx='.trim($this->request->getGet('idx')).'&idp='.trim($this->request->getGet('idp')).'&baru='.trim($get_baru).'\');';
		
		return view($this->vfolder.'asperawat_fisioterapi', $data);
	}

	public function save_asperawat_fisioterapi() {
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		if ($this->request->getPost('save')) {
			include (APPPATH."Views/rajal/forms/inc.post_asperawat_fisioterapi.php");
			session()->setFlashdata('message', 'Simpan Data Sukses');
			return redirect()->to(base_url('rawatjalan/asperawat_fisioterapi?idx='.$this->request->getPost('txtidxdaftar').'&idp='.$this->request->getPost('txtidxpasien').'&baru='.$this->request->getPost('baru').''));
		}
	}


	public function print_asperawat_fisioterapi_baru() {
		$data = array();
		return view($this->vfolder.'prints/print_asperawat_fisioterapi_baru',$data);
	}

	public function print_asperawat_fisioterapi_lama() {
		$data = array();
		return view($this->vfolder.'prints/print_asperawat_fisioterapi_lama',$data);
	}

	public function asperawat_terapi_wicara() {
		$data['menuid'] = $menuid = 79;
		$data['current'] = $current = 398;
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		if (!$this->mapp->have_menu_access(session()->get('levelid'), $current)) {
			return redirect()->to(base_url('warning/alert/2'));
		}

		$data['content_title'] = 'Asesmen Rawat Jalan Terapi Wicara';
		$data['menunav'] =  $this->lapp->menu_navigation($menuid);
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['main_content'] = '';
		$get_baru =  ($this->request->getGet('baru') OR trim($this->request->getGet('baru'))!='')?$this->request->getGet('baru'):'0';
		$data['add_js'] = 'add_qstring(\'idx='.trim($this->request->getGet('idx')).'&idp='.trim($this->request->getGet('idp')).'&baru='.trim($get_baru).'\');';
		
		return view($this->vfolder.'asperawat_terapi_wicara', $data);
	}

	public function save_asperawat_terapi_wicara() {
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

	
		if ($this->request->getPost('save')) {
			include (APPPATH."Views/rajal/forms/inc.post_terapi_wicara.php");
			session()->setFlashdata('message', 'Simpan Data Sukses');
			return redirect()->to(base_url('rawatjalan/asperawat_terapi_wicara?idx='.$this->request->getPost('txtidxdaftar').'&idp='.$this->request->getPost('txtidxpasien').'&baru='.$this->request->getPost('baru').''));
		}
	}


	public function print_terapi_wicara() {
		$data = array();
		return view($this->vfolder.'prints/print_terapi_wicara',$data);
	}

	

	public function asperawat_okupasi_dewasa() {
		$data['menuid'] = $menuid = 79;
		$data['current'] = $current = 398;
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		if (!$this->mapp->have_menu_access(session()->get('levelid'), $current)) {
			return redirect()->to(base_url('warning/alert/2'));
		}

		$data['content_title'] = 'Asesmen Rawat Jalan Okupasi Dewasa';
		$data['menunav'] =  $this->lapp->menu_navigation($menuid);
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['main_content'] = '';
		$get_baru =  ($this->request->getGet('baru') OR trim($this->request->getGet('baru'))!='')?$this->request->getGet('baru'):'0';
		$data['add_js'] = 'add_qstring(\'idx='.trim($this->request->getGet('idx')).'&idp='.trim($this->request->getGet('idp')).'&baru='.trim($get_baru).'\');';
		
		return view($this->vfolder.'asperawat_okupasi_dewasa', $data);
	}

	public function save_asperawat_okupasi_dewasa() {
		if ($this->request->getPost('save')) {
			include (APPPATH."Views/rajal/forms/inc.post_okupasi_dewasa.php");
			session()->setFlashdata('message', 'Simpan Data Sukses');
			return redirect()->to(base_url('rawatjalan/asperawat_okupasi_dewasa?idx='.$this->request->getPost('txtidxdaftar').'&idp='.$this->request->getPost('txtidxpasien').'&baru='.$this->request->getPost('baru').''));
		}
	}


	public function print_okupasi_dewasa() {
		$data = array();
		return view($this->vfolder.'prints/print_okupasi_dewasa',$data);
	}



	public function asperawat_okupasi_anak() {
		$data['menuid'] = $menuid = 79;
		$data['current'] = $current = 398;
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		if (!$this->mapp->have_menu_access(session()->get('levelid'), $current)) {
			return redirect()->to(base_url('warning/alert/2'));
		}

		$data['content_title'] = 'Asesmen Rawat Jalan Okupasi Anak';
		$data['menunav'] =  $this->lapp->menu_navigation($menuid);
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['main_content'] = '';
		$get_baru =  ($this->request->getGet('baru') OR trim($this->request->getGet('baru'))!='')?$this->request->getGet('baru'):'0';
		$data['add_js'] = 'add_qstring(\'idx='.trim($this->request->getGet('idx')).'&idp='.trim($this->request->getGet('idp')).'&baru='.trim($get_baru).'\');';
		
		return view($this->vfolder.'asperawat_okupasi_anak', $data);
	}

	public function save_asperawat_okupasi_anak() {
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		if ($this->request->getPost('save')) {
			include (APPPATH."Views/rajal/forms/inc.post_okupasi_anak.php");
			session()->setFlashdata('message', 'Simpan Data Sukses');
			return redirect()->to(base_url('rawatjalan/asperawat_okupasi_anak?idx='.$this->request->getPost('txtidxdaftar').'&idp='.$this->request->getPost('txtidxpasien').'&baru='.$this->request->getPost('baru').''));
		}
	}


	public function print_okupasi_anak() {
		$data = array();
		return view($this->vfolder.'prints/print_okupasi_anak',$data);
	}
	//e: as rehab medis

	//s: eresep
	public function eresep() {
	
		$data['menuid'] = $menuid = 79;
		$data['current'] = $current =573;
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
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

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
			return redirect()->to(base_url('rawatjalan/eresep?idx='.$this->request->getPost('txtidxdaftar').'&idp='.$this->request->getPost('txtidxpasien').'&baru='.$this->request->getPost('baru').''));
		}
	}
	//e: eresep

	

	//s: Order Penunjang
	//s: order lab
	public function orderlab() {
	
		$data['menuid'] = $menuid = 79;
		$data['current'] = $current =400;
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
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		if ($this->request->getPost('save')) {
			$this->mpenunjang->order_lab_insert();
			session()->setFlashdata('message', 'Simpan Data Sukses');
			return redirect()->to(base_url('rawatjalan/orderlab?idx='.$this->request->getPost('txtidxdaftar').'&idp='.$this->request->getPost('txtidxpasien').''));
		}	
	}

	public function order_lab_print() {
		$data = array();
		return view($this->vfolder.'prints/print_orderlab',$data);
	}

	public function order_lab_del() {
		$id = trim($this->request->getPost('kode'));
		$this->mpenunjang->order_lab_del($id);
	}

	//e: order lab

	//s: order pa sitologi
	public function orderpa_sito() {
	
		$data['menuid'] = $menuid = 79;
		$data['current'] = $current =400;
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
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		if ($this->request->getPost('save')) {
			$this->mpenunjang->orderpa_sito_insert();
			session()->setFlashdata('message', 'Simpan Data Sukses');
			return redirect()->to(base_url('rawatjalan/orderpa_sito?idx='.$this->request->getPost('txtidxdaftar').'&idp='.$this->request->getPost('txtidxpasien').''));
		}	
	}

	public function orderpa_sito_print() {
		$data = array();
		return view($this->vfolder.'prints/print_pa_sito',$data);
	}

	public function orderpa_del() {
		$id = trim($this->request->getPost('kode'));
		$this->mpenunjang->orderpa_del($id);
	}

	//s: order pa sitologi

	//s: order pa histopatologi
	public function orderpa_histo() {
		$data['menuid'] = $menuid = 79;
	$data['current'] = $current =400;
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
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		if ($this->request->getPost('save')) {
			$this->mpenunjang->orderpa_histo_insert();
			session()->setFlashdata('message', 'Simpan Data Sukses');
			return redirect()->to(base_url('rawatjalan/orderpa_histo?idx='.$this->request->getPost('txtidxdaftar').'&idp='.$this->request->getPost('txtidxpasien').''));
		}	
	}

	public function orderpa_histo_print() {
		$data = array();
		return view($this->vfolder.'prints/print_pa_histo',$data);
	}
	
		//e: order pa histopatologi

	//s: order radiologi
	public function orderrad() {
	
		$data['menuid'] = $menuid = 79;
		$data['current'] = $current =400;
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
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		if ($this->request->getPost('save')) {
			$this->mpenunjang->orderrad_insert();
			session()->setFlashdata('message', 'Simpan Data Sukses');
			return redirect()->to(base_url('rawatjalan/orderrad?idx='.$this->request->getPost('txtidxdaftar').'&idp='.$this->request->getPost('txtidxpasien').''));
		}	
	}

	public function orderrad_print() {
		$data = array();
		return view($this->vfolder.'prints/print_rad',$data);
	}

	public function order_rad_del() {
		$id = trim($this->request->getPost('kode'));
		$this->mpenunjang->order_rad_del($id);
	}

	//e: order radiologi

	public function penunjang_lainnya() {
	
		$data['menuid'] = $menuid = 79;
		$data['current'] = $current =426;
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
			return redirect()->to(base_url('rawatjalan/penunjang_lainnya?idx='.$this->request->getPost('txtidxdaftar').'&idp='.$this->request->getPost('txtidxpasien').''));
		}	
	}

	public function penunjang_lainnya_del() {
		//$data = array();
		$id = enc_dec(2, $this->request->getPost('kode'));
		$this->mpenunjang->penunjang_lainnya_del($id);
	}

	//e: Order Penunjang

	//s: Riwayat Tindakan Medis
	public function riwayattindakanmedis()
	{
		return redirect()->to('/rawatjalan/riwayat_tindakan');
	}
	public function input_tindakan() {
	
		$data['menuid'] = $menuid = 79;
		$data['current'] = $current =401;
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
	
		$data['menuid'] = $menuid = 79;
		$data['current'] = $current =401;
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


	//s: Order OK
	public function orderok() {
	
		$data['menuid'] = $menuid = 79;
		$data['current'] = $current =399;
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
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		if ($this->request->getPost('save')) {	
			include (APPPATH."Views/rajal/forms/inc.post_orderok.php");
			session()->setFlashdata('message', 'Simpan Data Sukses');
			return redirect()->to(base_url('rawatjalan/orderok?idx='.$this->request->getPost('txtidxdaftar').'&idp='.$this->request->getPost('txtidxpasien').''));
			
		}
	}
	
	public function order_ok_del() {
		//$data = array();
		$id = enc_dec(2, $this->request->getPost('kode'));
		$this->mrajal->order_ok_del($id);
	}
	//e: Order OK

	//s: Persiapan OK
	public function persiapan_ok() {
	
		$data['menuid'] = $menuid = 79;
		$data['current'] = $current =575;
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
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		if ($this->request->getPost('save')) {	
			include (APPPATH."Views/rajal/forms/inc.post_form_persiapan_ok.php");	
			session()->setFlashdata('message', 'Simpan Data Sukses');
			return redirect()->to(base_url('rawatjalan/persiapan_ok?idx='.$this->request->getPost('txtidxdaftar').'&idp='.$this->request->getPost('txtidxpasien').'&baru='.$this->request->getPost('baru').''));
		} 	
	}
	//e: Persiapan OK

	//s: Surat Keterangan Dokter

	public function skd_sakit() {
	
		$data['menuid'] = $menuid = 79;
		$data['current'] = $current =404;
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		if (!$this->mapp->have_menu_access(session()->get('levelid'), $current)) {
			return redirect()->to(base_url('warning/alert/2'));
		}

		$data['content_title'] = 'SKD Sakit / Istirahat';
		$data['menunav'] =  $this->lapp->menu_navigation($menuid);
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['main_content'] = '';
		$get_baru =  ($this->request->getGet('baru') OR trim($this->request->getGet('baru'))!='')?$this->request->getGet('baru'):'0';
		$data['add_js'] = 'add_qstring(\'idx='.trim($this->request->getGet('idx')).'&idp='.trim($this->request->getGet('idp')).'&baru='.trim($get_baru).'\');';
		
		return view($this->vfolder.'skd_sakit_view', $data);
	}

	public function save_skd_sakit() {
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		if ($this->request->getPost('save')) {
			include (APPPATH."Views/rajal/forms/inc.post_skd_sakit.php");		
			session()->setFlashdata('message', 'Simpan Data Sukses');
			return redirect()->to(base_url('rawatjalan/skd_sakit?idx='.$this->request->getPost('txtidxdaftar').'&idp='.$this->request->getPost('txtidxpasien').'&baru='.$this->request->getPost('baru').''));
		}
	}

	public function skd_sakit_del() {
		$id = $this->request->getPost('kode');
		$this->mrajal->del_skd('t_skd_istirahat',$id);
	}

	public function skd_sehat() {
	
		$data['menuid'] = $menuid = 79;
		$data['current'] = $current =404;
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


	public function save_skd_sehat() {
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		if ($this->request->getPost('save')) {
			include (APPPATH."Views/rajal/forms/inc.post_skd_sehat.php");		
			session()->setFlashdata('message', 'Simpan Data Sukses');
			return redirect()->to(base_url('rawatjalan/skd_sehat?idx='.$this->request->getPost('txtidxdaftar').'&idp='.$this->request->getPost('txtidxpasien').'&baru='.$this->request->getPost('baru').''));
		}
	}

	public function skd_sehat_del() {
		$id = $this->request->getPost('kode');
		$this->mrajal->del_skd('t_skd_sehatfisik',$id);
	}

	
	public function skd_selesai_isolasi() {
	
		$data['menuid'] = $menuid = 79;
		$data['current'] = $current =404;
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
	
		$data['menuid'] = $menuid = 79;
		$data['current'] = $current =404;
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
	
		$data['menuid'] = $menuid = 79;
		$data['current'] = $current =404;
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

	public function save_skd_kematian() {
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		if ($this->request->getPost('save')) {
			include (APPPATH."Views/rajal/forms/inc.post_skd_kematian.php");		
			session()->setFlashdata('message', 'Simpan Data Sukses');
			return redirect()->to(base_url('rawatjalan/skd_penyebab_kematian?idx='.$this->request->getPost('txtidxdaftar').'&idp='.$this->request->getPost('txtidxpasien').'&baru='.$this->request->getPost('baru').''));
		}
	}

	public function skd_kematian_del() {
		$id = $this->request->getPost('kode');
		$this->mrajal->del_skd_kematian($id);
	}

	public function skd_kelahiran() {
	
		$data['menuid'] = $menuid = 79;
		$data['current'] = $current =404;
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		if (!$this->mapp->have_menu_access(session()->get('levelid'), $current)) {
			return redirect()->to(base_url('warning/alert/2'));
		}

		$data['content_title'] = 'Surat Keterangan Kelahiran';
		$data['menunav'] =  $this->lapp->menu_navigation($menuid);
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['main_content'] = '';
		$get_baru =  ($this->request->getGet('baru') OR trim($this->request->getGet('baru'))!='')?$this->request->getGet('baru'):'0';
		$data['add_js'] = 'add_qstring(\'idx='.trim($this->request->getGet('idx')).'&idp='.trim($this->request->getGet('idp')).'&baru='.trim($get_baru).'\');';
		
		return view($this->vfolder.'skd_kelahiran_view.php', $data);
	}

	public function save_skd_kelahiran() {
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}
		
		if ($this->request->getPost('save')) {
			include (APPPATH."Views/rajal/forms/inc.post_skd_kelahiran.php");		
			session()->setFlashdata('message', 'Simpan Data Sukses');
			return redirect()->to(base_url('rawatjalan/skd_kelahiran?idx='.$this->request->getPost('txtidxdaftar').'&idp='.$this->request->getPost('txtidxpasien').'&baru='.$this->request->getPost('baru').''));
		}
	}

	public function skd_kelahiran_del() {
		$id = $this->request->getPost('kode');
		$this->mrajal->del_skd('t_skd_kelahiran',$id);
	}
	//e: Surat Keterangan Dokter

	//s: Surat Persetujuan Tindakan

	public function srtpersetujuantindakan()
	{
		return redirect()->to('/rawatjalan/setuju_tindakan_dokter');
	}
	public function setuju_tindakan_dokter() {
	
		$data['menuid'] = $menuid = 79;
		$data['current'] = $current =402;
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
	
		$data['menuid'] = $menuid = 79;
		$data['current'] = $current =402;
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
	
		$data['menuid'] = $menuid = 79;
		$data['current'] = $current =402;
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
	
		$data['menuid'] = $menuid = 79;
		$data['current'] = $current =402;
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
	
		$data['menuid'] = $menuid = 79;
		$data['current'] = $current =402;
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
	
		$data['menuid'] = $menuid = 79;
		$data['current'] = $current =402;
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
		return redirect()->to('/rawatjalan/tolak_tindakan_dokter');
	}
	public function tolak_tindakan_dokter() {

		$data['menuid'] = $menuid = 79;
		$data['current'] = $current =403;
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

		$data['menuid'] = $menuid = 79;
		$data['current'] = $current =403;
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

		$data['menuid'] = $menuid = 79;
		$data['current'] = $current =403;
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

		$data['menuid'] = $menuid = 79;
		$data['current'] = $current =403;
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

		$data['menuid'] = $menuid = 79;
		$data['current'] = $current =403;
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

		$data['menuid'] = $menuid = 79;
		$data['current'] = $current =403;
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
	
	

	//s: alasan rujuk
	public function alasan_rujuk() {
			$output=''; $falasan_tindak_lanjut = text_('txtcatatan_tindak_lanjut',@$CATATAN_TINDAK_LANJUT,'200','required col-10','[Catatan/Keterangan]');
			if ($this->request->getPost('status') && $this->request->getPost('load_status')=='true') {
				$status_rujuk =  $this->request->getPost('status');
				if ($status_rujuk=='1') {
					$sel1 = (@$TGL_KONTROL=='')?'checked':'';
					$sel2 = (@$TGL_KONTROL!='')?'checked':'';
					$output.='<table width="98%" class="table table-hover">
				<tr>
				  <td width="15%">Perlu Kontrol Lagi? </td>
				  <td width="35%">
					<div class="col-md-8">
				  <label  class="radio-inline font-weight-normal">
				  <input type="radio" name="seltgl_kontrol" value="0" id="seltgl_kontrol" class="required simple" '.$sel1.'> Tidak &nbsp;
				  </label>
				  <label class="radio-inline font-weight-normal">   <input type="radio" name="seltgl_kontrol" value="1" id="seltgl_kontrol" class="simple required" '.$sel2.'> Ya &nbsp;
				  </label>
				  '.text_date('txttgl_kontrol',@$TGL_KONTROL,'20','','[Tgl Kontrol]').'
				 </div>
				 </td>
				
				 <td width="15%">Kontrol di Klinik
				  </td><td>
				 '.$this->simrs->poliklinik_2(@$POLY_KONTROL,'','selklinikkontrol',' AND JENISPOLY!=6').' 
				  </td></tr>
				  </table>';	
					if (!empty(@$TGL_KONTROL) && @$TGL_KONTROL!='' && @$carabayar=='JKN'):
						$output.='<button type="button" name="btn_insert_surkon" id="btn_insert_surkon" class="btn btn-md btn btn-primary" data-idxterapi="'.@$IDXTERAPI.'"
						data-idx="'.$idxdaftar.'" data-idp="'.$idxpasien.'" data-sep="'.@$no_sep.'" data-norujukan="'.@$no_rujukan.'" data-kddokter="'.@$dvd['CREATED_BY'].'" data-kdpoly="'.@$idkamar.'" data-tglkontrol="' . @$TGL_KONTROL . '" data-user="'.@session()->get('nama').'"> 
						<i class="fa fa-user-shield"></i> Insert Surkon </button><br>';
						if ($tl_nosurkon!='') {
						$output.='<a href="'.base_url('bpjsvclaim/print_surkon?no='.$tl_nosurkon.'&kartu='.$noka.'').'" target="_blank" class="btn btn-sm btn-success mt-2"><i class="fa fa-print"></i> Cetak Surkon : '.$tl_nosurkon.'</a>';
						}	
					endif;

				} elseif ($status_rujuk=='2') {
					$output.='<table width="98%" class="table table-hover">
				<tr>
				<td width="15%">Dokter yang merawat </td> 
				<td width="35%"> '.$this->simrs->get_alldokter_1('',1,'seldokter_ranap').'</td>';
			   $output.='
					  <td width="15%">Kebutuhan jenis pelayanan </td><td> '; 
					  $_arrkebpel = array("Preventif"=>'1', "Kuratif"=>'2', "Paliatif"=>'3', "Rehabilitatif"=>'4');
				$output .=checkbox_('selkeb_pelayanan','', $_arrkebpel, 'required');
				$output.='
			  </td></tr>';
			   $output.='</table>';	
				} elseif ($status_rujuk=='4') {
					$output.='<table width="98%" class="table table-hover">
				<tr>
					  <td width="40%">Alasan : Kondisi Stabil, tidak Memerlukan Perawatan lagi di RS</td>
					  <td>Nama RS/Puskesmas :  '.$falasan_tindak_lanjut.'</td></td>
					  </tr></table>';	
				} elseif($status_rujuk == '5'){ 
					$output.='<table width="98%" class="table table-hover">
						<tr>
							
							<td width="35%">Klinik '.$this->simrs->poliklinik_2(@$KDPOLYRUJUK,1,'selklinikrujuk',' AND JENISPOLY!=6').'</td>
							<td width="35%">
							Dokter
								'.$this->simrs->get_alldokter_1(@$KDDOKTER_RUJUK_KLINIK, 1, 'seldokterrujuk').'</td>
							 
							  <td> Alasan Rujuk'.$falasan_tindak_lanjut.'</td>
							</tr>
							
					  </table>';
							
				} elseif ($status_rujuk=='6') {
				   $output.='<table width="98%" class="table table-hover">
			<tr>
				
				<td width="15%">Alasan Rujuk</td>
				<td width="35%">
					  <select name="alasan_rujuk" class="form-control form-control-sm required"><option value="">[ Pilih ]</option>';
						
						$sdasar	= $this->db->query('select * from m_dasarrujuk');
						foreach ($sdasar->getResultArray() as $dsr_rujuk){ 
						$output.='<option value="'.$dsr_rujuk['kode'].'">'.$dsr_rujuk['nama'].'</option>';
						 } 
					  $output.='</select></td>
				  <td width="15%">Nama Rumah Sakit</td>
				  <td>'.$falasan_tindak_lanjut.'</td>
				 
				</tr>
		  </table>';
	
		  } elseif($status_rujuk >= '7' && $status_rujuk <= '9'){ 
		$output.='<table width="98%" class="table table-hover">
			<tr>
				  <td width="15%">Catatan 
				  <td>'.$falasan_tindak_lanjut.'</td>
				</tr>
		  </table>';
			}  elseif ($status_rujuk=='10') {
				$output.='<table width="98%" class="table table-hover">
			<tr>
				  <td width="15%">Alasan Menolak Ranap: </td>
				  <td>'.$falasan_tindak_lanjut.'</td></td>
				  </tr></table>';	
				}  elseif ($status_rujuk=='12') {
					$output.= $falasan_tindak_lanjut;
				} elseif ($status_rujuk=='13') {
					$output.='<table width="98%" class="table table-hover">
					<tr>
						
						<td width="35%">Klinik '.$this->simrs->poliklinik_2(@$KDPOLYRUJUK,1,'selklinikrujuk',' AND JENISPOLY!=6').'</td>
						<td width="35%">
						Dokter
							'.$this->simrs->get_alldokter_1(@$KDDOKTER_RUJUK_KLINIK, 1, 'seldokterrujuk').'</td>
						 
						  <td> Alasan Rujuk'.$falasan_tindak_lanjut.'</td>
						</tr>
						
				  </table>';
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
		$(\'#selklinikrujuk,#seldokter_ranap,#selklinikkontrol\').select2({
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
		'note'=>trim(@$fpost['annotationtext']),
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

		//s: Konsultasi Dokter
	public function konsultasi_dokter() {

		$data['menuid'] = $menuid = 79;
		$data['current'] = $current =572;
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
			return redirect()->to(base_url('rawatjalan/konsultasi_dokter?idx='.$this->request->getPost('txtidxdaftar').'&idp='.$this->request->getPost('txtidxpasien').''));
		} 
		}
		
	public function print_konsul_dokter() {
		$data['menuid'] = $menuid = 79;
		$data['current'] = $current =572;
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
			$this->mrajal->del_konsul_rajal(trim($this->request->getPost('kode')));
		}
	}
	
	public function form_jawaban_konsul() {
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		$data['content_title'] ='Form Jawaban Konsul';
		$data['add_js'] = '';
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
			return redirect()->to(base_url('rawatjalan/konsultasi_dokter?idx='.$this->request->getPost('txtidxdaftar').'&idp='.$this->request->getPost('txtidxpasien').''));
		} 
	}
	//e: konsultasi dokter

	//s: form ppi
	public function form_ppi() {
		$data['menuid'] = $menuid = 79;
		$data['current'] = $current = 397;
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		if (!$this->mapp->have_menu_access(session()->get('levelid'), $current)) {
			return redirect()->to(base_url('warning/alert/2'));
		}

		$data['menunav'] = $this->lapp->menu_navigation($menuid);
		$data['content_title'] = 'Form PPI';
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$get_baru =  ($this->request->getGet('baru') OR trim($this->request->getGet('baru'))!='')?$this->request->getGet('baru'):'0';
		$data['add_js'] = 'add_qstring(\'idx='.trim($this->request->getGet('idx')).'&idp='.trim($this->request->getGet('idp')).'&baru='.trim($get_baru).'\');';

		return view($this->vfolder.'form_ppi_view',$data);
	}

	public function save_form_ppi() {
		if ($this->request->getPost('save')) {
			include (APPPATH."Views/ranap/forms/inc.post_form_ppi.php");
			session()->setFlashdata('message', 'Simpan Data Sukses');
			return redirect()->to(base_url('rawatjalan/form_ppi?idx='.trim($this->request->getPost('txtidxdaftar')).'&idp='.trim($this->request->getPost('txtidxpasien')).'&baru='.trim($this->request->getPost('baru')).''));
		}	
	}	

	public function del_form_ppi() {
		//$data = array();
		$id = trim($this->request->getPost('kode'));
		$this->mrajal->form_ppi_del($id);
	}
	//e: form ppi

	public function checklist_emr() {
		
		$data['menuid'] = $menuid = 79;
		$data['current'] = $current = 79;	
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		if (!$this->mapp->have_menu_access(session()->get('levelid'), $menuid)) {
			return redirect()->to(base_url('warning/alert/2'));
		}
		$data['content_title'] = 'Checklist EMR';
		$data['menunav'] =  $this->lapp->menu_navigation($menuid);
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$get_baru =  ($this->request->getGet('baru') OR trim($this->request->getGet('baru'))!='')?$this->request->getGet('baru'):'0';
		$data['add_js'] = 'add_qstring(\'idx='.trim($this->request->getGet('idx')).'&idp='.trim($this->request->getGet('idp')).'&baru='.trim($get_baru).'\');';

		return view($this->vfolder.'checklist_emr_view', $data);	
	}

	//s: surkon bpjs


	public function do_insert_surkon() {
	$message ='';
	$idxterapi = trim($this->request->getGet('idxterapi'));
	$idxpasien = trim($this->request->getGet('idp'));
	$idxdaftar = trim($this->request->getGet('idx'));
	$nosep = trim($this->request->getGet('sep'));
	$norujukan = trim($this->request->getGet('norujukan'));
	$kddokter = trim($this->request->getGet('kddokter'));
	$idkamar = trim($this->request->getGet('kdpoly'));
	$tglkontrol = $this->request->getGet('tglkontrol');
	$nama_user = $this->request->getGet('user');
	$qdokter_bpjs = $this->mapp->qdokter($kddokter);
	$rdokter_bpjs = $qdokter_bpjs->getRowArray();
  $kd_dokter_bpjs = (!empty($rdokter_bpjs['KDDOKTER_HFIS']))?$rdokter_bpjs['KDDOKTER_HFIS']: '';

	$qpoly_bpjs = $this->mapp->qpoly($idkamar);
	$rpoly_bpjs = $qpoly_bpjs->getRowArray();
  $kd_poli_bpjs = (!empty($rpoly_bpjs['KODE_BPJS']))?$rpoly_bpjs['KODE_BPJS']: '';


	// $nosep ='1324R0070924V002779';
	// $kd_dokter = 59; //dr sinda
	// $id_kamar = 63; //klinik bedah
	// $tglkontrol = '2024-10-26';
	//$kd_dokter_bpjs = '39659'; //$this->get_dokter_bpjs($kd_dokter);
	$idxterapi_insert = $idxterapi;
	$idxpasien = $idxpasien;
	$nosep = $nosep;
	$norujukan = $norujukan;
	$kddokter = $kddokter;
	$idkamar = $idkamar;
	$kd_dokter_bpjs = $kd_dokter_bpjs;
	$kdpoly_bpjs = $kd_poli_bpjs;
	$tglkontrol = date('Y-m-d',strtotime($tglkontrol));
	$nama_user = urldecode($nama_user);
	
	// $postdata = array('request'=>
  //   array(
  //       'noSEP' => $nosep,
  //       'kodeDokter' => $kd_dokter_bpjs,
  //       'poliKontrol' => $kdpoly_bpjs,
  //       'tglRencanaKontrol' => $tglkontrol,
  //       'user' => $nama_user
  //   ));

	// print_r(json_encode($postdata));
  //   exit();

	$post_data = $this->lbpjs_vclaim->save_surkon($nosep,$kd_dokter_bpjs,$kdpoly_bpjs,$tglkontrol);
	//save_surkon($noSep, $kodeDokter, $poliKontrol, $tglRencanaKontrol)
	//return $post_data;
	// print_r($post_data);
	//exit();
	if ($post_data['status'] == true) {
		
		
		//do insert apm 
		$idxterapi_insert = $idxterapi;
		// echo $idxterapi_insert;
		// exit();
		$id_mr = $idxpasien; //'132006';	
		$id_mrs = null;
		$id_kamar = $idkamar;
		$tgl_rencana =  date('Y-m-d',strtotime($tglkontrol));
		$hari = dateformatindo($tgl_rencana,13);
		$jam = datenow();
		$poli = $idkamar;
		$dokter = $kddokter;
		$keterangan = 'Dari RME';
		$no_rujukan = $norujukan; //'0187B0320924P000078';
		$kd_dpjp = $kd_dokter_bpjs;
		$no_surkon = $post_data['data']['noSuratKontrol']; //1324R0071024K01136;
		$noka = $post_data['data']['noKartu'];
    $message .= 'Insert Surkon Berhasil '.$no_surkon;

		$this->db->table('t_pendaftaran')->where('IDXDAFTAR', $idxdaftar)->update(
			array(
				'TL_SURKON'=>$no_surkon 
			)
		);

    //return redirect()->to(base_url('bpjsvclaim/print_surkon?no='.$no_surkon.'&kartu='.$noka.''));
		return $this->response->setJSON(array('status'=>true,'message'=>$message,'no_surkon'=>$no_surkon,'noka'=>$noka));
		
	} else {
		$message .= 'Insert Surkon Gagal, '.$post_data['message'];
		return $this->response->setStatusCode(500)->setJSON(array('status'=>false,'message'=>$message));
		
	
		//$message .= print_r($post_data);
	}	

	echo $message;
}

}
?>