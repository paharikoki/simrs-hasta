<?php
/* created at 22 nov 2023 by irfani@gmail.com */
namespace App\Controllers;
use App\Models\Mdt;
use App\Models\Mranap;
use App\Models\Mrajal;
use App\Models\Mpenunjang;

class Farmasiklinis extends SimrsController
{

	protected $db;
	public function __construct()
	{
		$this->db = db_connect();
		$this->mranap = new Mranap();
		$this->mrajal = new Mrajal();
		$this->mpenunjang = new Mpenunjang();
		$this->fview = 'farmasi_klinis/';
	}


  public function index()
	{
			return redirect()->to(base_url('farmasiklinis/rawatinap'));
	}

	public function rawatinap()
	{
		$data['menuid'] = $menuid =654;
		$data['current'] = $current = 655;
		if(!$this->mapp->have_menu_access(session()->get('levelid'),$current)){
			return redirect()->to(''.base_url('warning/alert/2').'');
		}
		$data['menunav'] = $this->lapp->menu_navigation($menuid);
		$data['content_title'] = 'Rawat Inap';
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['add_js'] = 'add_qstring(\'ida='.trim($this->request->getGet('idx')).'\');';
		return view($this->fview.'ranap_view',$data);
	}
	
public function pasien_getdata_ranap()
	{
		$tbl = "t_admission a";
		$column_order = ['a.TGL_MASUKRS_AWAL','b.NOMR','a.NORAWAT','b.NAMA','a.DOKTERPJ','b.ALAMAT','b.TGLLAHIR','e.NAMA','c.NAMA'];
		$column_search = ['a.TGL_MASUKRS_AWAL','b.NOMR','a.NORAWAT','b.NAMA','a.DOKTERPJ','b.ALAMAT','b.TGLLAHIR','e.NAMA','c.NAMA'];
		$order = ['f.TGL_MASUKRS ' => 'DESC'];
		$addwhere = ['f.STATUSID' => '1'];
		if ($this->request->getPost()) {
			$lists = $this->mranap->get_dt_ranap($tbl, $column_search, $column_order, $order, $addwhere);
			$data = [];
			$no = $this->request->getPost("start");
			foreach ($lists as $arow) {
				$no++;
				$row = [];
				//$isbaru = ($arow->kunjungan=='Lama')?'0':'1';
				
				
				$btn_act1 = '<a href="'.base_url().'farmasiklinis/formklinis?ida='.$arow->ID_ADMISSION.'" class="btn btn-primary btn-sm" type="button" title="Asesmen Keperawatan">
				Periksa </a>';
			
				if (trim($arow->DOKTERPJ)!='') {
					$nama_dokter = $this->simrs->get_nama_karyawan($arow->DOKTERPJ);
				} else {
					$nama_dokter = '';
				}

				
					if  ($arow->IS_TITIPAN==1) {
						$titipan = '<span class="badge bg-success">Titipan</span>';
					} else {
						$titipan = '';
					}
				
				//$kunjungan_color = ($arow->kunjungan=='Lama')?'bg-secondary':'bg-success';
				$row[0] = $no;
				$row[1] = $btn_act1;
				$row[2] = dateformatindo($arow->TGL_MASUKRS_AWAL,92);
				$row[3] = $arow->NOMR;
				$row[4] = $arow->NORAWAT;
				$row[5] =  $arow->TITLE.' '.$arow->namapasien.' &nbsp;  <span class="badge bg-primary">'.$arow->JENISKELAMIN.'</span>'.$titipan;
				$row[6] =  $arow->ALAMAT ;
				$row[7] =  dateformatindo($arow->TGLLAHIR,71);
				$row[8] =  $nama_dokter ;
				$row[9] = $arow->namakamar.' / '.$arow->NOTT;
				$row[10] = $arow->carabayar.' / '.$arow->kelas_asal;
				$row[11] = dateformatindo($arow->TGL_MASUKRS,92);
				$row[12] = date_empty_1970($arow->TGL_KELUARRS);
				$row[13] = $this->simrs->get_nama_karyawan($arow->NIP);
				$data[] = $row;
			}
			$output = [
				"draw" => $this->request->getPost('draw'),
				"recordsTotal" => $this->mranap->count_all_ranap($tbl, $addwhere),
				"recordsFiltered" => $this->mranap->count_filtered_ranap($tbl, $column_search, $column_order, $order, $addwhere),
				"data" => $data
			];
			echo json_encode($output);
		}
	}

	//s: form klinis
	public function formklinis() {
		$data['menuid'] = $menuid =654;
		$data['current'] = $current = 663;
		if(!$this->mapp->have_menu_access(session()->get('levelid'),$current)){
			return redirect()->to(''.base_url('warning/alert/2').'');
		}
		$data['menunav'] = $this->lapp->menu_navigation($menuid);
		$data['content_title'] = 'Form Rekonsiliasi';
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['id_gambar'] ='7';
		$data['add_js'] = 'add_qstring(\'ida='.trim($this->request->getGet('ida')).'\');';
		return view($this->fview.'form_klinis_view',$data);
	}


	public function save_formklinis() {
		if ($this->request->getPost('save')) {
			
			include (APPPATH."Views/farmasi_klinis/forms/inc.post_formklinis.php");			
				session()->setFlashdata('message', 'Simpan Data Sukses');
				return redirect()->to(base_url('farmasiklinis/formklinis?ida='.$this->request->getPost('txtida').''));
			
		}
	}

	public function print_rekonsiliasi_obat() {
		$data = array();
		return view($this->fview.'prints/print_rekonsiliasi_obat',$data);
	}

	public function del_formklinis() {
		if ($this->request->getPost('kode') && trim($this->request->getPost('kode'))!='') {
				$data_upd = array(
				'MOD_BY'=>session()->get('idp'),
				'MOD_DATE'=>datenow(),
				'STATUSID'=>0
				);
	  
  			$this->db->table('t_rekonsiliasi_obat')->where('ID', trim($this->request->getPost('kode')))->update($data_upd);
		}
	}

	//e: form klinis

	//s: edukasi pasien
	public function edukasi_pasien() {
		$data['menuid'] = $menuid = 654;
		$data['current'] = $current = 664;
		if(!$this->mapp->have_menu_access(session()->get('levelid'),$current)){
			return redirect()->to(''.base_url('warning/alert/2').'');
		}
		$data['menunav'] = $this->lapp->menu_navigation($menuid);
		$data['content_title'] = 'Catatan Edukasi Pasien Terintegrasi';
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['add_js'] = 'add_qstring(\'ida='.trim($this->request->getGet('ida')).'\');';
		return view($this->fview.'edukasi_pasien_view',$data);
	}
	
	public function save_edukasi() {
		if ($this->request->getPost('save')) {
			include (APPPATH."Views/rajal/forms/inc.post_insert_edukasi.php");		
			session()->setFlashdata('message', 'Simpan Data Sukses');
			return redirect()->to(base_url('farmasiklinis/edukasi_pasien?ida='.$this->request->getPost('txtida').''));
			
		}
		
	}

	public function print_edukasi() {
		$data = array();
		return view('ranap/prints/print_edukasi',$data);
	}
	
	public function form_edukasi_detail($id,$idkamar) {
		$data = array();
		$data['IDT'] = enc_dec(2,$id);
		$data['idkamar'] =$idkamar;
		$data['content_title'] = 'Catatan Edukasi Pasien Terintegrasi';
		return view('ranap/forms/edukasi',$data);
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
	
	public function cppt() {
		$data['menuid'] = $menuid =654;
		$data['current'] = $current =665;

		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		if(!$this->mapp->have_menu_access(session()->get('levelid'),$current)){
			return redirect()->to(''.base_url('warning/alert/2').'');
		}
		$data['menunav'] = $this->lapp->menu_navigation($menuid);
		$data['content_title'] = 'Catatan Perkembangan Pasien Terintegrasi';
		$data['breadcrumb'] = $this->lapp->breadcrumb($current);
		$data['add_js'] = 'add_qstring(\'ida='.trim($this->request->getGet('ida')).'\');';
		return view($this->fview.'cppt_view',$data);
	}
	public function save_cppt() {
		if ($this->request->getPost('save')) {
			include (APPPATH."Views/ranap/forms/inc.post_cppt.php");
		session()->setFlashdata('message', 'Simpan Data Sukses');
		return redirect()->to(base_url('farmasiklinis/cppt?ida='.$this->request->getPost('txtida').''));	
		}
	}
	
	public function verifikasi_cppt_cek() {
		$data['add_js'] = '';
		$data['content_title'] ='Verikasi CPPT';
		return view(''.$this->fview.'verifikasicppt_prosescek_view',$data);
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
		  return redirect()->to(base_url('farmasiklinis/cppt?ida='.$this->request->getPost('txtida').''));	
		
		}
	}

	//e: cppt	

	//s: pemantauan obat
  public function pemantauan_obat() {
		$data['menuid'] = $menuid =654;
		$data['current'] = $current = 749;
		if(!$this->mapp->have_menu_access(session()->get('levelid'),$current)){
			return redirect()->to(''.base_url('warning/alert/2').'');
		}
		$data['menunav'] = $this->lapp->menu_navigation($menuid);
		$data['content_title'] = 'Form Rekonsiliasi';
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['add_js'] = 'add_qstring(\'ida='.trim($this->request->getGet('ida')).'\');';
		return view($this->fview.'pemantauan_obat_view',$data);
	}


	public function save_pemantauan_obat() {
		if ($this->request->getPost('save')) {
			
			include (APPPATH."Views/farmasi_klinis/forms/inc.post_pemantauan_obat.php");			
				session()->setFlashdata('message', 'Simpan Data Sukses');
				return redirect()->to(base_url('farmasiklinis/pemantauan_obat?ida='.$this->request->getPost('txtida').''));
			
		}
	}

	public function print_pemantauan_obat() {
		$data = array();
		return view($this->fview.'prints/print_pemantauan_obat',$data);
	}
	//e:pemantauan obat

	//s: penilaian obat
  public function penilaian_obat() {
		$data['menuid'] = $menuid =654;
		$data['current'] = $current = 748;
		if(!$this->mapp->have_menu_access(session()->get('levelid'),$current)){
			return redirect()->to(''.base_url('warning/alert/2').'');
		}
		$data['menunav'] = $this->lapp->menu_navigation($menuid);
		$data['content_title'] = 'Form Rekonsiliasi';
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['add_js'] = 'add_qstring(\'ida='.trim($this->request->getGet('ida')).'\');';
		return view($this->fview.'penilaian_obat_view',$data);
	}


	public function save_penilaian_obat() {
		if ($this->request->getPost('save')) {
			
			include (APPPATH."Views/farmasi_klinis/forms/inc.post_penilaian_obat.php");			
				session()->setFlashdata('message', 'Simpan Data Sukses');
				return redirect()->to(base_url('farmasiklinis/penilaian_obat?ida='.$this->request->getPost('txtida').''));
			
		}
	}

	public function print_penilaian_obat() {
		$data = array();
		return view($this->fview.'prints/print_penilaian_obat',$data);
	}
	//e; penilaian obat



}
?>