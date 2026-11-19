<?php
/* controller for Rawat Inap by irfani@gmail.com on 19 Juli 2021*/

namespace App\Controllers;
use App\Models\Mdt;
use App\Models\Mranap;
use App\Models\Mrajal;
use App\Models\Mpenunjang;

class Rawatinap extends SimrsController
{

	protected $db;
	public function __construct()
	{
		$this->db = db_connect();
		$this->mranap = new Mranap();
		$this->mrajal = new Mrajal();
		$this->mpenunjang = new Mpenunjang();
		$this->vfolder = 'ranap/';
	}

	public function index()
	{
		return redirect()->to('/rawatinap/pemeriksaandokter');
	}

	//s : Pemeriksaan Dokter
	public function pemeriksaandokter() {
		$menuid = 96;
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		if (!$this->mapp->have_menu_access(session()->get('levelid'), $menuid)) {
			return redirect()->to(base_url('warning/alert/2'));
		}

		$data['content_title'] = 'Pemeriksaan Dokter';
		$data['menunav'] =  $this->lapp->menu_navigation(80);
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['main_content'] = '';
		$data['add_js'] = '';
		
		return view($this->vfolder.'pemeriksaan_dokter_view', $data);
	}

	public function pasien_getdata_ranap()
	{
		$tbl = "t_admission a";
		// $column_order = ['a.TGL_MASUKRS_AWAL','b.NOMR','a.NORAWAT','b.NAMA','a.DOKTERPJ','b.ALAMAT','b.TGLLAHIR','e.NAMA','c.NAMA'];
		// $column_search = ['a.TGL_MASUKRS_AWAL','b.NOMR','a.NORAWAT','b.NAMA','a.DOKTERPJ','b.ALAMAT','b.TGLLAHIR','e.NAMA','c.NAMA'];
		$column_order = [null,null,'a.TGL_MASUKRS_AWAL','b.NOMR','a.NORAWAT','b.NAMA','b.ALAMAT','b.TGLLAHIR','a.DOKTERPJ','c.NAMA','a.ALASAN_MASUK','a.ALASAN_KELUAR','f.TGL_MASUKRS','f.TGL_KELUARRS','e.NAMA','e.NAMA','a.PJ_1','a.ALAMATPJ_1','a.TELP_PJ1','a.NIP'];
		$column_search = ['a.TGL_MASUKRS_AWAL','b.NOMR','a.NORAWAT','b.NAMA','b.ALAMAT','b.TGLLAHIR','a.DOKTERPJ','c.NAMA','a.ALASAN_MASUK','a.ALASAN_KELUAR','f.TGL_MASUKRS','f.TGL_KELUARRS','e.NAMA','a.PJ_1','a.ALAMATPJ_1','a.TELP_PJ1','a.NIP'];
		
		$order = ['f.TGL_MASUKRS ' => 'DESC'];
		$addwhere = ['f.STATUSID!='=>'0' ];
		//if ($this->input->method(TRUE) == 'POST') {
			$lists = $this->mranap->get_dt_ranap($tbl, $column_search, $column_order, $order, $addwhere);
			$data = [];
			$no = $this->request->getPost("start");
			foreach ($lists as $arow) {
				$no++;
				$row = [];
				//$isbaru = ($arow->kunjungan=='Lama')?'0':'1';
				
				
				$btn_act1 = '<a href="'.base_url().'rawatinap/asmedis_ranap?ida='.$arow->ID_ADMISSION.'" class="btn btn-primary btn-sm" type="button" title="Asesmen Dokter">
				Periksa </a>';
			
				if (trim($arow->DOKTERPJ)!='') {
					$nama_dokter = $this->simrs->get_nama_karyawan($arow->DOKTERPJ);
				} else {
					$nama_dokter = '';
				}
        $namakecamatan = '';
				if($arow->IDKECAMATAN!='') {
					$qkec = $this->mapp->qkecamatan($arow->IDKECAMATAN);
					if ($qkec->getNumRows() > 0) {
						$rkec = $qkec->getResultArray();
						$namakecamatan = 'Kec. '.@$rkec[0]['NAMAKECAMATAN'];
					} else {
						$namakecamatan = '';
					}
				}        

				$shortcut_medis = '<div class="btn-group"><a data-toggle="dropdown" class="btn btn-sm btn-outline-success dropdown-toggle ">
					Shortcut</a> 
					<div class="dropdown-menu">
					<a class="dropdown-item" href="'.base_url().'rawatinap/eresep?ida='.$arow->ID_ADMISSION.'">Eresep</a>
					<a class="dropdown-item" href="'.base_url().'rawatinap/cppt?ida='.$arow->ID_ADMISSION.'">CPPT</a>
					<a  class="dropdown-item" href="'.base_url().'rawatinap/ringkasan_pulang?ida='.$arow->ID_ADMISSION.'">Ringkasan Pulang</a>
					<a class="dropdown-item" href="'.base_url().'rawatinap/konsultasi_dokter?ida='.$arow->ID_ADMISSION.'">Konsul Dokter</a></div>
					</div>';
				
				if  ($arow->IS_TITIPAN==1) {
					$titipan = '<span class="badge bg-success">Titipan</span>';
				} else {
					$titipan = '';
				}
				//$kunjungan_color = ($arow->kunjungan=='Lama')?'bg-secondary':'bg-success';
				$row[0] = $no;
				$row[1] = $btn_act1.'<br class="pt-1">'.$shortcut_medis;
				$row[2] = dateformatindo($arow->TGL_MASUKRS_AWAL,92);
				$row[3] = $arow->NOMR;
				$row[4] = $arow->NORAWAT;
				$row[5] =  '<strong>'.$arow->TITLE.' '.html_decode($arow->namapasien).'</strong> &nbsp;  <span class="badge bg-primary">'.$arow->JENISKELAMIN.'</span><br>'.$titipan;
				$row[6] =  $arow->ALAMAT.' '.$namakecamatan ;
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
		//}
	}
	//e : Pemeriksaan Dokter

	//s : Pemeriksaan Perawat
	public function pemeriksaanperawat() {
		$menuid = 595;
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		if (!$this->mapp->have_menu_access(session()->get('levelid'), $menuid)) {
			return redirect()->to(base_url('warning/alert/2'));
		}

		$data['content_title'] = 'Pemeriksaan Perawat';
		$data['menunav'] =  $this->lapp->menu_navigation(80);
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['main_content'] = '';
		$data['add_js'] = '';
		
		return view($this->vfolder.'pemeriksaan_perawat_view', $data);
	}


	public function pasien_getdata_ranap_perawat()
	{
		$tbl = "t_admission a";
		// $column_order = ['a.TGL_MASUKRS_AWAL','b.NOMR','a.NORAWAT','b.NAMA','a.DOKTERPJ','b.ALAMAT','b.TGLLAHIR','e.NAMA','c.NAMA'];
		// $column_search = ['a.TGL_MASUKRS_AWAL','b.NOMR','a.NORAWAT','b.NAMA','a.DOKTERPJ','b.ALAMAT','b.TGLLAHIR','e.NAMA','c.NAMA'];
		$column_order = [null,null,'a.TGL_MASUKRS_AWAL','b.NOMR','a.NORAWAT','b.NAMA','b.ALAMAT','b.TGLLAHIR','a.DOKTERPJ','c.NAMA','a.ALASAN_MASUK','a.ALASAN_KELUAR','f.TGL_MASUKRS','f.TGL_KELUARRS','e.NAMA','e.NAMA','a.PJ_1','a.ALAMATPJ_1','a.TELP_PJ1','a.NIP'];
		$column_search = ['a.TGL_MASUKRS_AWAL','b.NOMR','a.NORAWAT','b.NAMA','b.ALAMAT','b.TGLLAHIR','a.DOKTERPJ','c.NAMA','a.ALASAN_MASUK','a.ALASAN_KELUAR','f.TGL_MASUKRS','f.TGL_KELUARRS','e.NAMA','a.PJ_1','a.ALAMATPJ_1','a.TELP_PJ1','a.NIP'];
		$order = ['f.TGL_MASUKRS ' => 'DESC'];
		$addwhere = ['f.STATUSID!=' => '0'];
		//if ($this->input->method(TRUE) == 'POST') {
			$lists = $this->mranap->get_dt_ranap($tbl, $column_search, $column_order, $order, $addwhere);
			$data = [];
			$no = $this->request->getPost("start");
			foreach ($lists as $arow) {
				$no++;
				$row = [];
				//$isbaru = ($arow->kunjungan=='Lama')?'0':'1';
				
				
				$btn_act1 = '<a href="'.base_url().'rawatinap/asperawat_ranap?ida='.$arow->ID_ADMISSION.'" class="btn btn-primary btn-sm" type="button" title="Asesmen Keperawatan">
				Periksa </a>';
			
				if (trim($arow->DOKTERPJ)!='') {
					$nama_dokter = $this->simrs->get_nama_karyawan($arow->DOKTERPJ);
				} else {
					$nama_dokter = '';
				}

				$shortcut_medis = '<div class="btn-group"><a data-toggle="dropdown" class="btn btn-sm btn-outline-success dropdown-toggle ">
					Shortcut</a> 
					<div class="dropdown-menu">
					<a class="dropdown-item" href="'.base_url().'rawatinap/eresep?ida='.$arow->ID_ADMISSION.'">Eresep</a>
					<a class="dropdown-item" href="'.base_url().'rawatinap/cppt?ida='.$arow->ID_ADMISSION.'">CPPT</a>
					
					</div>';
					if  ($arow->IS_TITIPAN==1) {
						$titipan = '<span class="badge bg-success">Titipan</span>';
					} else {
						$titipan = '';
					}
				
				//$kunjungan_color = ($arow->kunjungan=='Lama')?'bg-secondary':'bg-success';
				$row[0] = $no;
				$row[1] = $btn_act1.'<br class="pt-1">'.$shortcut_medis;
				$row[2] = dateformatindo($arow->TGL_MASUKRS_AWAL,92);
				$row[3] = $arow->NOMR;
				$row[4] = $arow->NORAWAT;
				$row[5] =  $arow->TITLE.' '.html_decode($arow->namapasien).' &nbsp;  <span class="badge bg-primary">'.$arow->JENISKELAMIN.'</span>'.$titipan;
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
		//}
	}
	//e : Pemeriksaan Perawat

	//s : Pemeriksaan Bidan
	public function pemeriksaanbidan() {
		$menuid = 359;
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		if (!$this->mapp->have_menu_access(session()->get('levelid'), $menuid)) {
			return redirect()->to(base_url('warning/alert/2'));
		}

		$data['content_title'] = 'Pemeriksaan Bidan';
		$data['menunav'] =  $this->lapp->menu_navigation(80);
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['main_content'] = '';
		$data['add_js'] = '';
		
		return view($this->vfolder.'pemeriksaan_bidan_view', $data);
	}
	//e : Pemeriksaan Bidan


	//s : Data Kamar
	public function datakamar() {
		$menuid = 95;
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		if (!$this->mapp->have_menu_access(session()->get('levelid'), $menuid)) {
			return redirect()->to(base_url('warning/alert/2'));
		}

		$data['content_title'] = 'Ketersediaan Tempat Tidur';
		$data['menunav'] =  $this->lapp->menu_navigation(80);
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['main_content'] = '';
		$data['add_js'] = '';
		$data['add_js'] .= $this->lapp->js_dt_set('rawatinap/datakamar_getdata', 5);
		
		
		return view($this->vfolder.'kamar_view', $data);
	}

	public function datakamar_getdata()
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
				$row[3] = $arow->FASILITAS;
				$row[4] = $arow->KETERANGAN;
				$harga = $this->simrs->get_tarif_nominal($arow->KODETARIF,'');
				$row[5] = numformat($harga,0,'');
				$detail ="select * from m_ruang_tempat_tidur where IDXRUANG='".$arow->ID."' and STATUSID=1 order by LENGTH(NOTT),NOTT asc";
			  $result= $this->db->query($detail);
			  $tt = '';
				foreach($result->getResultArray() as $ro)
				{
					$hasilseleksi=$this->mranap->cek_isi_nott($arow->ID,$ro['NOTT']);
					$jumlahseleksi=$hasilseleksi->getNumRows();
					if ($jumlahseleksi>0)
					{
						$rpx = $hasilseleksi->getResultArray();
						$nama_px = $rpx[0]['TITLE'].' '.$rpx[0]['namapx'];
					$tt .='<input data-toggle="tooltip" data-placement="top" data-original-title="'.$nama_px.'" class="btn btn-danger btn-sm mb-2" type="button" name="button" id="button" value="'.$ro['NOTT'].'"> &nbsp;';
					}
					else
					{  
					$tt .= '<a href="javascript:void(0);" id="pilih" data-idkamar="'.$ro['IDXRUANG'].'"  class=" mb-2 btn btn-sm btn-success" title="Tersedia"> '.$ro['NOTT'].' </a> &nbsp;';
					}
				}
				$row[6] = $tt;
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
	//e : Data Kamar

	//s: transfer pasien 
	public function transfer_pasien() {
		$data['menuid'] = $menuid =80;
		$data['current'] = $current = 207;

		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}
		
		if(!$this->mapp->have_menu_access(session()->get('levelid'),$current)){
			return redirect()->to(''.base_url('warning/alert/2').'');
		}
		$data['menunav'] = $this->lapp->menu_navigation($menuid);
		$data['content_title'] = 'Transfer Pasien Antar Unit';
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['add_js'] = 'add_qstring(\'ida='.trim($this->request->getGet('ida')).'\');';
		return view($this->vfolder.'transfer_pasien_view',$data);
	}

	public function save_transfer_ranap() {
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}
		
		if ($this->request->getPost('save')) {
			include (APPPATH."Views/ranap/forms/inc.post_transfer_ranap.php");		
			session()->setFlashdata('message', 'Simpan Data Sukses');
			return redirect()->to(base_url('rawatinap/transfer_pasien?ida='.$this->request->getPost('txtida').''));
		 }
	}

	public function print_transfer() {
		$data = array();
		return view($this->vfolder.'prints/print_transfer',$data);
	}

	public function del_transfer_pasien() {
		$id = $this->request->getPost('kode');
		$this->mranap->del_transfer_pasien($id);
	}

	public function transfer_pasien_rajal() {
		$data['menuid'] = $menuid =80;
		$data['current'] = $current = 207;

		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		if(!$this->mapp->have_menu_access(session()->get('levelid'),$current)){
			return redirect()->to(''.base_url('warning/alert/2').'');
		}
		$data['menunav'] = $this->lapp->menu_navigation($menuid);
		$data['content_title'] = 'Transfer Pasien dari IGD/Rajal';
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['add_js'] = 'add_qstring(\'ida='.trim($this->request->getGet('ida')).'\');';
		return view($this->vfolder.'transfer_pasien_rajal_view',$data);
	}

	public function print_transfer_rajal() {
		$data = array();
		return view($this->vfolder.'prints/print_transfer_rajal',$data);
	}		


	//e: transfer pasien

	//s: as medis ranap
	public function asmedis_ranap() {
		$data['menuid'] = $menuid =80;
		$data['current'] = $current = 206;
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		if (!$this->mapp->have_menu_access(session()->get('levelid'), $menuid)) {
			return redirect()->to(base_url('warning/alert/2'));
		}

		$data['menunav'] = $this->lapp->menu_navigation($menuid);
		$data['content_title'] = 'Pengkajian Medis Rawat Inap';
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['id_gambar'] ='7';
		$data['add_js'] = 'add_qstring(\'ida='.trim($this->request->getGet('ida')).'\');';
		return view($this->vfolder.'asmedis_ranap_view',$data);
	}


	public function save_asmedis_ranap() {
		if ($this->request->getPost('save')) {
			
			include (APPPATH."Views/ranap/forms/inc.post_asmedis_ranap.php");			
				session()->setFlashdata('message', 'Simpan Data Sukses');
				return redirect()->to(base_url('rawatinap/asmedis_ranap?ida='.$this->request->getPost('txtida').''));
			
		}
	}

	public function print_asmedis_ranap() {
		$data = array();
		return view($this->vfolder.'prints/print_asmedis_ranap',$data);
	}

	public function asmedis_ranap_pd() {
		$data['menuid'] = $menuid =80;
		$data['current'] = $current = 206;

		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		if(!$this->mapp->have_menu_access(session()->get('levelid'),$current)){
			return redirect()->to(''.base_url('warning/alert/2').'');
		}
		$data['menunav'] = $this->lapp->menu_navigation($menuid);
		$data['content_title'] = 'Pengkajian Medis Rawat Inap Penyakit Dalam';
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['id_gambar'] ='7';
		$data['add_js'] = 'add_qstring(\'ida='.trim($this->request->getGet('ida')).'\');';
		return view($this->vfolder.'asmedis_ranap_pd_view',$data);
	}

	public function save_asmedis_pd() {
		if ($this->request->getPost('save')) {
			include (APPPATH."Views/ranap/forms/inc.post_asmedis_ranap.php");		
			session()->setFlashdata('message', 'Simpan Data Sukses');
			return redirect()->to(base_url('rawatinap/asmedis_ranap_pd?ida='.$this->request->getPost('txtida').''));
		}
	}

	public function print_asmedis_pd() {
		$data = array();
		return view($this->vfolder.'prints/print_asmedis_pd',$data);
	}

	public function asmedis_ranap_anak() {
		$data['menuid'] = $menuid =80;
		$data['current'] = $current = 206;

		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		if(!$this->mapp->have_menu_access(session()->get('levelid'),$current)){
			return redirect()->to(''.base_url('warning/alert/2').'');
		}
		$data['menunav'] = $this->lapp->menu_navigation($menuid);
		$data['content_title'] = 'Pengkajian Medis Rawat Inap Anak';
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['id_gambar'] ='7';
		$data['add_js'] = 'add_qstring(\'ida='.trim($this->request->getGet('ida')).'\');';
		return view($this->vfolder.'asmedis_ranap_anak_view',$data);
	}

	public function save_asmedis_anak() {
		if ($this->request->getPost('save')) {
			include (APPPATH."Views/ranap/forms/inc.post_asmedis_anak.php");		
			session()->setFlashdata('message', 'Simpan Data Sukses');
			return redirect()->to(base_url('rawatinap/asmedis_ranap_anak?ida='.$this->request->getPost('txtida').''));
			
		}
	}

	public function print_asmedis_anak() {
		$data = array();
		return view($this->vfolder.'prints/print_asmedis_anak',$data);
	}


	public function asmedis_ranap_bedah() {
		$data['menuid'] = $menuid =80;
		$data['current'] = $current =206;

		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		if(!$this->mapp->have_menu_access(session()->get('levelid'),$current)){
			return redirect()->to(''.base_url('warning/alert/2').'');
		}
		$data['menunav'] = $this->lapp->menu_navigation($menuid);
		$data['content_title'] = 'Pengkajian Medis Rawat Inap Bedah';
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['id_gambar'] ='8';
		$data['add_js'] = 'add_qstring(\'ida='.trim($this->request->getGet('ida')).'\');';
		return view($this->vfolder.'asmedis_ranap_bedah_view',$data);
	}

	public function save_asmedis_bedah() {
		if ($this->request->getPost('save')) {
			include (APPPATH."Views/ranap/forms/inc.post_asmedis_ranap.php");		
			session()->setFlashdata('message', 'Simpan Data Sukses');
			return redirect()->to(base_url('rawatinap/asmedis_ranap_bedah?ida='.$this->request->getPost('txtida').''));
			
		}
	}

	public function print_asmedis_bedah() {
		$data = array();
		return view($this->vfolder.'prints/print_asmedis_bedah',$data);
	}

	public function asmedis_ranap_obsgyn() {
		$data['menuid'] = $menuid =80;
		$data['current'] = $current =206;

		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		if(!$this->mapp->have_menu_access(session()->get('levelid'),$current)){
			return redirect()->to(''.base_url('warning/alert/2').'');
		}
		$data['menunav'] = $this->lapp->menu_navigation($menuid);
		$data['content_title'] = 'Pengkajian Medis Rawat Inap Bedah';
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['id_gambar'] ='3';
		$data['add_js'] = 'add_qstring(\'ida='.trim($this->request->getGet('ida')).'\');';
		return view($this->vfolder.'asmedis_ranap_obsgyn_view',$data);
	}

	public function save_asmedis_obsgyn() {
		if ($this->request->getPost('save')) {
			include (APPPATH."Views/ranap/forms/inc.post_asmedis_obsgyn.php");		
			session()->setFlashdata('message', 'Simpan Data Sukses');
			return redirect()->to(base_url('rawatinap/asmedis_ranap_obsgyn?ida='.$this->request->getPost('txtida').''));
			
		}
	}

	public function print_asmedis_obsgyn() {
		$data = array();
		$data['id_gambar'] ='3';
		return view($this->vfolder.'prints/print_asmedis_obsgyn',$data);
	}
	

	public function asmedis_ranap_rehab() {
		$data['menuid'] = $menuid =80;
		$data['current'] = $current =206;

		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		if(!$this->mapp->have_menu_access(session()->get('levelid'),$current)){
			return redirect()->to(''.base_url('warning/alert/2').'');
		}
		$data['menunav'] = $this->lapp->menu_navigation($menuid);
		$data['content_title'] = 'Pengkajian Medis Rawat Inap Rehabilitasi Medik';
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['id_gambar'] ='7';
		$data['add_js'] = 'add_qstring(\'ida='.trim($this->request->getGet('ida')).'\');';
		return view($this->vfolder.'asmedis_ranap_rehab_view',$data);
	}

	public function save_asmedis_rehab() {
		if ($this->request->getPost('save')) {
			include (APPPATH."Views/ranap/forms/inc.post_asmedis_rehab.php");		
			session()->setFlashdata('message', 'Simpan Data Sukses');
			return redirect()->to(base_url('rawatinap/asmedis_ranap_rehab?ida='.$this->request->getPost('txtida').''));
			
		}
	}

	public function print_asmedis_rehab() {
		$data = array();
		return view($this->vfolder.'prints/print_asmedis_rehab',$data);
	}

	//s: cppt
	public function cppt() {
		$data['menuid'] = $menuid =80;
		$data['current'] = $current =206;

		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		if(!$this->mapp->have_menu_access(session()->get('levelid'),$current)){
			return redirect()->to(''.base_url('warning/alert/2').'');
		}
		$data['menunav'] = $this->lapp->menu_navigation($menuid);
		$data['content_title'] = 'Catatan Perkembangan Pasien Terintegrasi';
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['add_js'] = 'add_qstring(\'ida='.trim($this->request->getGet('ida')).'\');';
		return view($this->vfolder.'cppt_view',$data);
	}
	public function save_cppt() {
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		if ($this->request->getPost('save')) {
			include (APPPATH."Views/ranap/forms/inc.post_cppt.php");
			session()->setFlashdata('message', 'Simpan Data Sukses');
			return redirect()->to(base_url('rawatinap/cppt?ida='.$this->request->getPost('txtida').''));	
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
			if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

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
		  return redirect()->to(base_url('rawatinap/cppt?ida='.$this->request->getPost('txtida').''));	
		
		}
		}

	public function lihat_data_ews() {
		$data['add_js'] = '';
		$data['content_title']='Lihat Data EWS';
		return view($this->vfolder.'lihat_ews_view',$data);
	}

	public function lihat_eresep() {
		$data['add_js'] = '';
		$data['content_title']='Lihat Data Eresep';
		return view($this->vfolder.'lihat_eresep_view',$data);
	}

	public function lihat_data_diagnosis_keperawatan() {
		$data['add_js'] = '';
		$data['content_title']='Lihat Data Diagnosis Keperawatan';
		return view($this->vfolder.'lihat_diagnosis_keperawatan_view',$data);
	}
	//e: cppt

	public function discharge_planning() {
		$data['menuid'] = $menuid =80;
		$data['current'] = $current =207;

		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		if (!$this->mapp->have_menu_access(session()->get('levelid'), $menuid)) {
			return redirect()->to(base_url('warning/alert/2'));
		}
		$data['menunav'] = $this->lapp->menu_navigation($menuid);
		$data['content_title'] = 'Discharge Planning';
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['add_js'] = 'add_qstring(\'ida='.trim($this->request->getGet('ida')).'\');';
		return view($this->vfolder.'discharge_planning_view',$data);
	}

	public function save_discharge() {
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		if ($this->request->getPost('save')) {	
			include (APPPATH."Views/ranap/forms/inc.post_discharge_planning.php");	
		   session()->setFlashdata('message', 'Simpan Data Sukses');
		   return redirect()->to(base_url('rawatinap/discharge_planning?ida='.$this->request->getPost('txtida').''));
		} 
	}

	public function print_discharge() {
		$data['add_js'] = '';
		return view(''.$this->vfolder.'prints/print_discharge',$data);	
	}

	public function del_discharge() {
		if ($this->request->getPost('kode') && trim($this->request->getPost('kode'))!='') {
			$id = enc_dec(2, trim($this->request->getPost('kode')));
			$this->mranap->del_discharge($id);
		}		
	}

	public function grafik_ttv() {
		$data['menuid'] = $menuid =80;
		$data['current'] = $current =206;
		if (!$this->mapp->have_menu_access(session()->get('levelid'), $menuid)) {
			return redirect()->to(base_url('warning/alert/2'));
		}
		$data['menunav'] = $this->lapp->menu_navigation($menuid);
		$data['content_title'] = 'Grafik TTV';
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['add_js'] = 'add_qstring(\'ida='.trim($this->request->getGet('ida')).'\');';
		return view($this->vfolder.'grafik_ttv_view',$data);
	}

	//s: konsultasi dokter
	public function konsultasi_dokter() {
		$data['menuid'] = $menuid =80;
		$data['current'] = $current =206;
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		if (!$this->mapp->have_menu_access(session()->get('levelid'), $menuid)) {
			return redirect()->to(base_url('warning/alert/2'));
		}
		$data['menunav'] = $this->lapp->menu_navigation($menuid);
		$data['content_title'] = 'Konsultasi Dokter';
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['add_js'] = 'add_qstring(\'ida='.trim($this->request->getGet('ida')).'\');';
		return view($this->vfolder.'konsultasi_dokter_view',$data);
	}
	public function save_konsultasi() {
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		if ($this->request->getPost('save')) {	
			include (APPPATH."Views/ranap/forms/inc.post_form_konsultasi.php");	
		   session()->setFlashdata('message', 'Simpan Data Sukses');
		   return redirect()->to(base_url('rawatinap/konsultasi_dokter?ida='.$this->request->getPost('txtida').''));
		} 
	 }
	 
	 public function print_konsul_ranap() {
		$data['current'] = $current =206;
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}
		$data['add_js'] = '';
		return view(''.$this->vfolder.'prints/print_konsul',$data);
	}
	
	public function del_konsultasi() {
		if ($this->request->getPost('kode') && trim($this->request->getPost('kode'))!='') {
			$this->mranap->del_konsul_ranap(trim($this->request->getPost('kode')));
		}
	}
	
	public function form_jawaban_konsul() {
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}
		$data['content_title'] ='Form Jawaban Konsul';
		$data['add_js'] = '';
		return view(''.$this->vfolder.'form_jawaban_konsul_view',$data); 
	}
	
	public function save_jawaban_konsul() {
		if ($this->request->getPost('save')) {	
		
			$data_upd = array(
			'TGL_JAWAB'=>date_saveto_db(trim($this->request->getPost('txttgl'))),
			'JAWABAN'=>trim(@$this->request->getPost('txtjawaban')),
			'TAMBAHAN_JAWABAN'=>trim(@$this->request->getPost('txttambah_jawaban')),
			'JAWAB_NIP'=>session()->get('idp'));	   

			// $this->db->where('ID', trim($this->request->getPost('txtidt')));
			$this->db->table('t_konsul_ranap')->where('ID', trim($this->request->getPost('txtidt')))->update($data_upd);	   
					
			session()->setFlashdata('message', 'Simpan Data Sukses');
			return redirect()->to(base_url('rawatinap/konsultasi_dokter?ida='.$this->request->getPost('txtida').''));
		} 
	}
	//e: konsultasi dokter

	//s: Pasien Tahap Terminal
	public function pasien_terminal() {
		$data['menuid'] = $menuid =80;
		$data['current'] = $current =207;
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		if (!$this->mapp->have_menu_access(session()->get('levelid'), $menuid)) {
			return redirect()->to(base_url('warning/alert/2'));
		}
		$data['menunav'] = $this->lapp->menu_navigation($menuid);
		$data['content_title'] = 'Form Akhir Kehidupan';
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['add_js'] = 'add_qstring(\'ida='.trim($this->request->getGet('ida')).'\');';
		return view($this->vfolder.'pasien_terminal_view',$data);
	}
	public function save_pasien_terminal() {
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		if ($this->request->getPost('save')) {	
			include (APPPATH."Views/ranap/forms/inc.post_pasien_terminal.php");	
		   session()->setFlashdata('message', 'Simpan Data Sukses');
		   return redirect()->to(base_url('rawatinap/pasien_terminal?ida='.$this->request->getPost('txtida').''));
		} 
	 }
	 
	 public function print_pasien_terminal() {
		$data['current'] = $current =206;
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}
		$data['add_js'] = '';
		return view(''.$this->vfolder.'prints/print_pasien_terminal',$data);
	}
	
	public function del_pasien_terminal() {
		if ($this->request->getPost('kode') && trim($this->request->getPost('kode'))!='') {
			$this->mranap->del_pasien_terminal(trim($this->request->getPost('kode')));
		}
	}
	//e: Pasien Tahap Terminal

	// s: pemeriksaan ttv
	public function pemeriksaan_ttv() {
		$data['menuid'] = $menuid =80;
		$data['current'] = $current = 207;
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		if (!$this->mapp->have_menu_access(session()->get('levelid'), $menuid)) {
			return redirect()->to(base_url('warning/alert/2'));
		}
		$data['menunav'] = $this->lapp->menu_navigation($menuid);
		$data['content_title'] = 'Pemeriksaan TTV';
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['add_js'] = 'add_qstring(\'ida='.trim($this->request->getGet('ida')).'\');';
		return view($this->vfolder.'pemeriksaan_ttv_view',$data);
	}

	public function save_ttv() {
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		if ($this->request->getPost('save')) {
			include (APPPATH."Views/ranap/forms/inc.post_form_ttv.php");		
			session()->setFlashdata('message', 'Simpan Data Sukses');
			return redirect()->to(base_url('rawatinap/pemeriksaan_ttv?ida='.$this->request->getPost('txtida').''));
		 }
	}

	public function print_ttv() {
		$data = array();
		return view($this->vfolder.'prints/print_ttv',$data);
	}

	public function del_ttv() {
			//$data = array();
			$id = $this->request->getPost('kode');
			$this->mranap->del_ttv($id);
	}

	//s; Pemeriksaan ttv anak
	public function pemeriksaan_ttv_anak() {
		$data['menuid'] = $menuid =80;
		$data['current'] = $current = 207;
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		if (!$this->mapp->have_menu_access(session()->get('levelid'), $menuid)) {
			return redirect()->to(base_url('warning/alert/2'));
		}
		$data['menunav'] = $this->lapp->menu_navigation($menuid);
		$data['content_title'] = 'Pemeriksaan TTV Anak';
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['add_js'] = 'add_qstring(\'ida='.trim($this->request->getGet('ida')).'\');';
		return view($this->vfolder.'pemeriksaan_ttv_anak_view',$data);
	}

	public function save_ttv_anak() {
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		if ($this->request->getPost('save')) {
			include (APPPATH."Views/ranap/forms/inc.post_form_ttv_anak.php");		
			session()->setFlashdata('message', 'Simpan Data Sukses');
			return redirect()->to(base_url('rawatinap/pemeriksaan_ttv_anak?ida='.$this->request->getPost('txtida').''));
		 }
	}

	public function print_ttv_anak() {
		$data = array();
		return view($this->vfolder.'prints/print_ttv_anak',$data);
	}

	// s: pemeriksaan ttv anak

		//s; Pemeriksaan ttv neonatal
	public function pemeriksaan_ttv_neonatus() {
		$data['menuid'] = $menuid =80;
		$data['current'] = $current = 207;
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		if (!$this->mapp->have_menu_access(session()->get('levelid'), $menuid)) {
			return redirect()->to(base_url('warning/alert/2'));
		}
		$data['menunav'] = $this->lapp->menu_navigation($menuid);
		$data['content_title'] = 'Pemeriksaan TTV Neonatus';
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['add_js'] = 'add_qstring(\'ida='.trim($this->request->getGet('ida')).'\');';
		return view($this->vfolder.'pemeriksaan_ttv_neonatus_view',$data);
	}

	public function save_ttv_neonatus() {
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		if ($this->request->getPost('save')) {
			include (APPPATH."Views/ranap/forms/inc.post_form_ttv_neonatus.php");		
			session()->setFlashdata('message', 'Simpan Data Sukses');
			return redirect()->to(base_url('rawatinap/pemeriksaan_ttv_neonatus?ida='.$this->request->getPost('txtida').''));
		 }
	}

	public function print_ttv_neonatus() {
		$data = array();
		return view($this->vfolder.'prints/print_ttv_neonatus',$data);
	}

	// s: pemeriksaan ttv neonatus

	//s: Lembar Observasi Neonatal
	public function lembar_observasi_neonatal() {
			$data['menuid'] = $menuid =80;
			$data['current'] = $current = 207;
			if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
				return redirect()->to('/login');
			}

			if (!$this->mapp->have_menu_access(session()->get('levelid'), $menuid)) {
				return redirect()->to(base_url('warning/alert/2'));
			}
			$data['menunav'] = $this->lapp->menu_navigation($menuid);
			$data['content_title'] = 'Pemeriksaan TTV Anak';
			$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
			$data['add_js'] = 'add_qstring(\'ida='.trim($this->request->getGet('ida')).'\');';
			return view($this->vfolder.'lembar_observasi_neonatal_view',$data);
		}

	public function save_lembar_observasi_neonatal() {
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		if ($this->request->getPost('save')) {
			include (APPPATH."Views/ranap/forms/inc.post_form_lembar_observasi_neonatal.php");		
			session()->setFlashdata('message', 'Simpan Data Sukses');
			return redirect()->to(base_url('rawatinap/lembar_observasi_neonatal?ida='.$this->request->getPost('txtida').''));
		 }
	}

	public function print_lembar_observasi_neonatal() {
		$data = array();
		return view($this->vfolder.'prints/print_lembar_observasi_neonatal',$data);
	}
	//e: Lembar Observasi Neonatal

	public function edukasi_pasien() {
		$data['menuid'] = $menuid =80;
		$data['current'] = $current =207;
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		if (!$this->mapp->have_menu_access(session()->get('levelid'), $menuid)) {
			return redirect()->to(base_url('warning/alert/2'));
		}
		$data['menunav'] = $this->lapp->menu_navigation($menuid);
		$data['content_title'] = 'Catatan Edukasi Pasien Terintegrasi';
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['add_js'] = 'add_qstring(\'ida='.trim($this->request->getGet('ida')).'\');';
		return view($this->vfolder.'edukasi_pasien_view',$data);
	}

	public function save_edukasi() {
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		if ($this->request->getPost('save')) {
			include (APPPATH."Views/rajal/forms/inc.post_insert_edukasi.php");		
			session()->setFlashdata('message', 'Simpan Data Sukses');
			return redirect()->to(base_url('rawatinap/edukasi_pasien?ida='.$this->request->getPost('txtida').''));
			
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
	//e: edukasi pasien

	//s: ringkasan pulang
	public function ringkasan_pulang() {
		$data['menuid'] = $menuid =80;
		$data['current'] = $current =206;
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		if (!$this->mapp->have_menu_access(session()->get('levelid'), $menuid)) {
			return redirect()->to(base_url('warning/alert/2'));
		}
		$data['menunav'] = $this->lapp->menu_navigation($menuid);
		$data['content_title'] = 'Ringkasan Pulang';
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['add_js'] = 'add_qstring(\'ida='.trim($this->request->getGet('ida')).'\');';
		return view($this->vfolder.'ringkasan_pulang_view',$data);
	}

	public function save_ringkasan_pulang() {
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		if ($this->request->getPost('save')) {
		include (APPPATH."Views/ranap/forms/inc.post_ringkasan_pulang.php");
		   session()->setFlashdata('message', 'Simpan Data Sukses');
		   return redirect()->to(base_url('rawatinap/ringkasan_pulang?ida='.$this->request->getPost('txtida').''));	
	
		}
	}

	//e: ringkasan pulang

	public function eresep() {
		$data['menuid'] = $menuid =80;
		$data['current'] = $current =206;
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		if (!$this->mapp->have_menu_access(session()->get('levelid'), $menuid)) {
			return redirect()->to(base_url('warning/alert/2'));
		}
		$data['menunav'] = $this->lapp->menu_navigation($menuid);
		$data['content_title'] = 'E-Resep';
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['add_js'] = 'add_qstring(\'ida='.trim($this->request->getGet('ida')).'\');';
		return view($this->vfolder.'eresep_view',$data);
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
			return redirect()->to(base_url('rawatinap/eresep?ida='.$this->request->getPost('txtida').''));	
		}	
	}
	//e : dokter

	//s: keperawatan
	public function keperawatan() {
		return redirect()->to(base_url('rawatinap/asperawat_ranap'));
	}

	
	public function asperawat_ranap() {
		$data['menuid'] = $menuid =80;
		$data['current'] = $current = 207;
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		if (!$this->mapp->have_menu_access(session()->get('levelid'), $menuid)) {
			return redirect()->to(base_url('warning/alert/2'));
		}
		$data['menunav'] = $this->lapp->menu_navigation($menuid);
		$data['content_title'] = 'Asesmen Keperawatan Rawat Inap';
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['add_js'] = 'add_qstring(\'ida='.trim($this->request->getGet('ida')).'\');';
		return view($this->vfolder.'asperawat_ranap_view',$data);
	}

	public function save_asperawat_ranap() {
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		if ($this->request->getPost('save')) {
			include (APPPATH."Views/ranap/forms/inc.post_asperawat_dewasa.php");	
			session()->setFlashdata('message', 'Simpan Data Sukses');
			return redirect()->to(base_url('rawatinap/asperawat_ranap?ida='.$this->request->getPost('txtida').''));
		
		}
	}
	public function print_asperawat_dewasa() {
		$data = array();
		return view($this->vfolder.'prints/print_asperawat_ranap_dewasa',$data);
	}

	public function asperawat_ranap_anak() {
		$data['menuid'] = $menuid =80;
		$data['current'] = $current = 207;

		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}


		if (!$this->mapp->have_menu_access(session()->get('levelid'), $menuid)) {
			return redirect()->to(base_url('warning/alert/2'));
		}
		$data['menunav'] = $this->lapp->menu_navigation($menuid);
		$data['content_title'] = 'Asesmen Keperawatan Rawat Inap Anak';
		$data['id_gambar'] = 1;
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['add_js'] = 'add_qstring(\'ida='.trim($this->request->getGet('ida')).'\');';
		return view($this->vfolder.'asperawat_ranap_anak_view',$data);
	}

	public function save_asperawat_anak() {
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		if ($this->request->getPost('save')) {
			include (APPPATH."Views/ranap/forms/inc.post_asperawat_anak.php");	
			session()->setFlashdata('message', 'Simpan Data Sukses');
			return redirect()->to(base_url('rawatinap/asperawat_ranap_anak?ida='.$this->request->getPost('txtida').''));
		
		}
	}
	public function print_asperawat_anak() {
		$data = array();
		return view($this->vfolder.'prints/print_asperawat_anak',$data);
	}

	public function asperawat_ranap_geriatri() {
		$data['menuid'] = $menuid =80;
		$data['current'] = $current = 207;
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		if (!$this->mapp->have_menu_access(session()->get('levelid'), $menuid)) {
			return redirect()->to(base_url('warning/alert/2'));
		}
		$data['menunav'] = $this->lapp->menu_navigation($menuid);
		$data['content_title'] = 'Asesmen Keperawatan Rawat Inap Geriatri';
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['add_js'] = 'add_qstring(\'ida='.trim($this->request->getGet('ida')).'\');';
		return view($this->vfolder.'asperawat_ranap_geriatri_view',$data);
	}

	public function save_asperawat_geriatri() {
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		if ($this->request->getPost('save')) {
			include (APPPATH."Views/ranap/forms/inc.post_asperawat_geriatri.php");	
			session()->setFlashdata('message', 'Simpan Data Sukses');
			return redirect()->to(base_url('rawatinap/asperawat_ranap_geriatri?ida='.$this->request->getPost('txtida').''));
		
		}
	}
	public function print_asperawat_geriatri() {
		$data = array();
		return view($this->vfolder.'prints/print_asperawat_ranap_geriatri',$data);
	}

	public function asperawat_ranap_bedah() {
		$data['menuid'] = $menuid =80;
		$data['current'] = $current = 207;

		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		if (!$this->mapp->have_menu_access(session()->get('levelid'), $menuid)) {
			return redirect()->to(base_url('warning/alert/2'));
		}
		$data['menunav'] = $this->lapp->menu_navigation($menuid);
		$data['content_title'] = 'Asesmen Keperawatan Rawat Inap Bedah';
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['add_js'] = 'add_qstring(\'ida='.trim($this->request->getGet('ida')).'\');';
		return view($this->vfolder.'asperawat_ranap_bedah_view',$data);
	}

	public function save_asperawat_bedah() {
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		if ($this->request->getPost('save')) {
			include (APPPATH."Views/ranap/forms/inc.post_asperawat_dewasa.php");	
			session()->setFlashdata('message', 'Simpan Data Sukses');
			return redirect()->to(base_url('rawatinap/asperawat_ranap_bedah?ida='.$this->request->getPost('txtida').''));
		
		}
	}
	public function print_asperawat_bedah() {
		$data = array();
		return view($this->vfolder.'prints/print_asperawat_ranap_geriatri',$data);
	}

	public function asperawat_ranap_neonatus() {
		$data['menuid'] = $menuid = 80;
		$data['current'] = $current = 207;
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		if (!$this->mapp->have_menu_access(session()->get('levelid'), $menuid)) {
			return redirect()->to(base_url('warning/alert/2'));
		}
		$data['menunav'] = $this->lapp->menu_navigation($menuid);
		$data['content_title'] = 'Asesmen Keperawatan Rawat Inap Neonatus';
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['add_js'] = 'add_qstring(\'ida='.trim($this->request->getGet('ida')).'\');';
		return view($this->vfolder.'asperawat_ranap_neonatus_view',$data);
	}


	public function save_asperawat_neonatus() {
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		if ($this->request->getPost('save')) {
			include (APPPATH."Views/ranap/forms/inc.post_asperawat_neonatus.php");	
			session()->setFlashdata('message', 'Simpan Data Sukses');
			return redirect()->to(base_url('rawatinap/asperawat_ranap_neonatus?ida='.$this->request->getPost('txtida').''));
		
		}
	}
	public function print_asperawat_neonatus() {
		$data = array();
		return view($this->vfolder.'prints/print_asperawat_ranap_neonatus',$data);
	}


	//s: hand over / operan dinas
	public function handover_dewasa() {
		$data['menuid'] = $menuid =80;
		$data['current'] = $current = 207;

		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		if (!$this->mapp->have_menu_access(session()->get('levelid'), $menuid)) {
			return redirect()->to(base_url('warning/alert/2'));
		}
		$data['menunav'] = $this->lapp->menu_navigation($menuid);
		$data['content_title'] = 'Hand Over Dewasa';
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['add_js'] = 'add_qstring(\'ida='.trim($this->request->getGet('ida')).'\');';
		return view($this->vfolder.'handover_dewasa_view',$data);
	}


	//e:  hand over / operan dinas

	//s: pemberian obat
	public function pemberian_obat() {
		$data['menuid'] = $menuid =80;
		$data['current'] = $current = 207;

		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		if (!$this->mapp->have_menu_access(session()->get('levelid'), $menuid)) {
			return redirect()->to(base_url('warning/alert/2'));
		}
		$data['menunav'] = $this->lapp->menu_navigation($menuid);
		$data['content_title'] = 'Rekam Pemberian Obat';
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['add_js'] = 'add_qstring(\'ida='.trim($this->request->getGet('ida')).'\');';
		return view($this->vfolder.'pemberian_obat_view',$data);
	}

	public function save_pemberian_obat() {
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		if ($this->request->getPost('save')) {
			include (APPPATH."Views/igd/forms/inc.post_pemberian_obat.php");
					
			session()->setFlashdata('message', 'Simpan Data Sukses');
			return redirect()->to(base_url('rawatinap/pemberian_obat?ida='.$this->request->getPost('txtida').''));
		}	
	}	
	//e: pemberian obat

	//s: gangguan emosional
	public function gangguan_emosional() {
		$data['menuid'] = $menuid =80;
		$data['current'] = $current = 207;
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		if (!$this->mapp->have_menu_access(session()->get('levelid'), $menuid)) {
			return redirect()->to(base_url('warning/alert/2'));
		}
		$data['menunav'] = $this->lapp->menu_navigation($menuid);
		$data['content_title'] = 'Form Gangguan Emosional';
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['add_js'] = 'add_qstring(\'ida='.trim($this->request->getGet('ida')).'\');';
		return view($this->vfolder.'gangguan_emosional_view',$data);
	}

	public function save_gangguan_emosional() {
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		if ($this->request->getPost('save')) {
		    include (APPPATH."Views/ranap/inc.post_gangguan_emosional.php");
			session()->setFlashdata('message', 'Simpan Data Sukses');
			return redirect()->to(base_url('rawatinap/gangguan_emosional?ida='.$this->request->getPost('txtida').''));
		}	
	}

	public function print_gangguan_emosional() {
		$data = array();
		return view($this->vfolder.'prints/print_gangguan_emosional',$data);
	}

	//e: gangguan emosional


	//s: order penunjang
	public function orderpenunjang() {
		return redirect()->to(base_url('rawatinap/orderlab'), 'refresh');
	}

	public function orderlab() {
		$data['menuid'] = $menuid =80;
		$data['current'] = $current = 503;
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		if (!$this->mapp->have_menu_access(session()->get('levelid'), $current)) {
			return redirect()->to(base_url('warning/alert/2'));
		}
		$data['menunav'] = $this->lapp->menu_navigation($menuid);
		$data['content_title'] = 'Pemintaan Laboratorium';
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['add_js'] = 'add_qstring(\'ida='.trim($this->request->getGet('ida')).'\');';
		return view($this->vfolder.'orderlab_view',$data);
	}

	public function save_order_lab() {
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		if ($this->request->getPost('save')) {
			$this->mpenunjang->order_lab_insert();
			session()->setFlashdata('message', 'Simpan Data Sukses');
			return redirect()->to(base_url('rawatinap/orderlab?ida='.$this->request->getPost('txtida').''));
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
	
		$data['menuid'] = $menuid = 80;
		$data['current'] = $current =503;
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
		$data['add_js'] = 'add_qstring(\'ida='.trim($this->request->getGet('ida')).'\');';
		
		return view($this->vfolder.'orderpa_sito_view', $data);
	}

	public function save_order_sito() {
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		if ($this->request->getPost('save')) {
			$this->mpenunjang->orderpa_sito_insert();
			session()->setFlashdata('message', 'Simpan Data Sukses');
			return redirect()->to(base_url('rawatinap/orderpa_sito?ida='.$this->request->getPost('txtida').''));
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
		$data['menuid'] = $menuid = 80;
	$data['current'] = $current =503;
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		if (!$this->mapp->have_menu_access(session()->get('levelid'), $current)) {
			return redirect()->to(base_url('warning/alert/2'));
		}

		$data['menunav'] = $this->lapp->menu_navigation($menuid);
		$data['content_title'] = 'Pemintaan Patologi  Anatomi (Histopatologi)';
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['add_js'] = 'add_qstring(\'ida='.trim($this->request->getGet('ida')).'\');';
		return view($this->vfolder.'orderpa_histo_view',$data);
	}

	public function save_order_histo() {
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		if ($this->request->getPost('save')) {
			$this->mpenunjang->orderpa_histo_insert();
			session()->setFlashdata('message', 'Simpan Data Sukses');
			return redirect()->to(base_url('rawatinap/orderpa_histo?ida='.$this->request->getPost('txtida').''));
		}	
	}

	public function orderpa_histo_print() {
		$data = array();
		return view($this->vfolder.'prints/print_pa_histo',$data);
	}
	
	//e: order pa histopatologi


	//s: order radiologi

	public function orderrad() {
		$data['menuid'] = $menuid =80;
		$data['current'] = $current = 503;
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		if (!$this->mapp->have_menu_access(session()->get('levelid'), $current)) {
			return redirect()->to(base_url('warning/alert/2'));
		}
		$data['menunav'] = $this->lapp->menu_navigation($menuid);
		$data['content_title'] = 'Pemintaan Radiologi';
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['add_js'] = 'add_qstring(\'ida='.trim($this->request->getGet('ida')).'\');';
		return view($this->vfolder.'orderrad_view',$data);
	}

	public function save_order_rad() {
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		if ($this->request->getPost('save')) {
			$this->mpenunjang->orderrad_insert();
			session()->setFlashdata('message', 'Simpan Data Sukses');
			return redirect()->to(base_url('rawatinap/orderrad?ida='.$this->request->getPost('txtida').''));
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
	
	//s: order penunjang lainnya
	public function penunjang_lainnya() {
		$data['menuid'] = $menuid = 80;
		$data['current'] = $current = 510;
		if (!$this->mapp->have_menu_access(session()->get('levelid'), $menuid)) {
			return redirect()->to(base_url('warning/alert/2'));
		}
		$data['menunav'] = $this->lapp->menu_navigation($menuid);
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
			return redirect()->to(base_url('rawatinap/penunjang_lainnya?ida='.$this->request->getPost('txtida').''));
		}	
	}

	public function penunjang_lainnya_del() {
		//$data = array();
		$id = enc_dec(2, $this->request->getPost('kode'));
		$this->mpenunjang->penunjang_lainnya_del($id);
	}
	//e: order penunjang lainnya
	
	//s: order ok
	public function orderok() {
		$data['menuid'] = $menuid =80;
		$data['current'] = $current = 504;
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		if (!$this->mapp->have_menu_access(session()->get('levelid'), $menuid)) {
			return redirect()->to(base_url('warning/alert/2'));
		}
		$data['menunav'] = $this->lapp->menu_navigation($menuid);
		$data['content_title'] = 'Order Kamar Operasi';
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['add_js'] = 'add_qstring(\'ida='.trim($this->request->getGet('ida')).'\');';
		return view($this->vfolder.'orderok_view',$data);
	}

	public function save_order_ok() {
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		if ($this->request->getPost('save')) {	
			include (APPPATH."Views/rajal/forms/inc.post_orderok.php");
			
			session()->setFlashdata('message', 'Simpan Data Sukses');
			return redirect()->to(base_url('rawatinap/orderok?ida='.$this->request->getPost('txtida').''));
			
		}
	}

	public function order_ok_del() {
		//$data = array();
		$id = enc_dec(2, $this->request->getPost('kode'));
		$this->mrajal->order_ok_del($id);
	}
	//e: order ok


	//s; Persiapan ok 
	public function persiapan_ok() {
		$data['menuid'] = $menuid =80;
		$data['current'] = $current = 511;

		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		if (!$this->mapp->have_menu_access(session()->get('levelid'), $menuid)) {
			return redirect()->to(base_url('warning/alert/2'));
		}
		$data['menunav'] = $this->lapp->menu_navigation($menuid);
		$data['content_title'] = 'Persiapan Tindakan Operasi';
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['add_js'] = 'add_qstring(\'ida='.trim($this->request->getGet('ida')).'\');';
		return view($this->vfolder.'persiapan_ok_view',$data);
	}


	public function save_persiapan_ok() {
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		if ($this->request->getPost('save')) {	
			include (APPPATH."Views/rajal/forms/inc.post_form_persiapan_ok.php");	
			session()->setFlashdata('message', 'Simpan Data Sukses');
			return redirect()->to(base_url('rawatinap/persiapan_ok?ida='.$this->request->getPost('txtida').''));
		} 	
	}
	//e: persiapan ok

	//s: Surat Persetujuan Tindakan
	public function srtpersetujuantindakan() {
		return redirect()->to(base_url('rawatinap/setuju_tindakan_dokter'));
	}

	public function setuju_tindakan_dokter() {
		$data['menuid'] = $menuid =80;
		$data['current'] = $current = 506;
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		if (!$this->mapp->have_menu_access(session()->get('levelid'), $menuid)) {
			return redirect()->to(base_url('warning/alert/2'));
		}
		$data['menunav'] = $this->lapp->menu_navigation($menuid);
		$data['content_title'] = 'Surat Persetujuan Tindakan Dokter';
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['add_js'] = 'add_qstring(\'ida='.trim($this->request->getGet('ida')).'\');';
		return view($this->vfolder.'setuju_tindakan_dokter_view',$data);
	}

	public function setuju_anastesi_lokal() {
		$data['menuid'] = $menuid =80;
		$data['current'] = $current = 506;
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		if (!$this->mapp->have_menu_access(session()->get('levelid'), $menuid)) {
			return redirect()->to(base_url('warning/alert/2'));
		}
		$data['menunav'] = $this->lapp->menu_navigation($menuid);
		$data['content_title'] = 'Surat Persetujuan Anastesi Lokal';
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['add_js'] = 'add_qstring(\'ida='.trim($this->request->getGet('ida')).'\');';
		return view($this->vfolder.'setuju_anastesi_lokal_view',$data);
	}

	public function setuju_anastesi_regional() {
		$data['menuid'] = $menuid =80;
		$data['current'] = $current = 506;
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}
		
		if (!$this->mapp->have_menu_access(session()->get('levelid'), $menuid)) {
			return redirect()->to(base_url('warning/alert/2'));
		}
		$data['menunav'] = $this->lapp->menu_navigation($menuid);
		$data['content_title'] = 'Surat Persetujuan Anastesi Regional';
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['add_js'] = 'add_qstring(\'ida='.trim($this->request->getGet('ida')).'\');';
		return view($this->vfolder.'setuju_anastesi_regional_view',$data);
	}

	public function setuju_anastesi_general() {
		$data['menuid'] = $menuid =80;
		$data['current'] = $current = 506;
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}
		
		if (!$this->mapp->have_menu_access(session()->get('levelid'), $menuid)) {
			return redirect()->to(base_url('warning/alert/2'));
		}
		$data['menunav'] = $this->lapp->menu_navigation($menuid);
		$data['content_title'] = 'Surat Persetujuan Anastesi General';
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['add_js'] = 'add_qstring(\'ida='.trim($this->request->getGet('ida')).'\');';
		return view($this->vfolder.'setuju_anastesi_general_view',$data);
	}

	public function setuju_sedasi() {
		$data['menuid'] = $menuid =80;
		$data['current'] = $current = 506;
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}
		if (!$this->mapp->have_menu_access(session()->get('levelid'), $menuid)) {
			return redirect()->to(base_url('warning/alert/2'));
		}
		$data['menunav'] = $this->lapp->menu_navigation($menuid);
		$data['content_title'] = 'Surat Persetujuan Sedasi';
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['add_js'] = 'add_qstring(\'ida='.trim($this->request->getGet('ida')).'\');';
		return view($this->vfolder.'setuju_sedasi_view',$data);
	}

	public function setuju_homecare() {
		$data['menuid'] = $menuid =80;
		$data['current'] = $current = 506;
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		if (!$this->mapp->have_menu_access(session()->get('levelid'), $menuid)) {
			return redirect()->to(base_url('warning/alert/2'));
		}
		$data['menunav'] = $this->lapp->menu_navigation($menuid);
		$data['content_title'] = 'Surat Persetujuan Homecare';
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['add_js'] = 'add_qstring(\'ida='.trim($this->request->getGet('ida')).'\');';
		return view($this->vfolder.'setuju_homecare_view',$data);
	}
	//e: Surat Persetujuan Tindakan

	//s: Surat Penolakan Tindakan
	public function srtpenolakantindakan() {
		return redirect()->to(base_url('rawatinap/tolak_tindakan_dokter'));
	}

	public function tolak_tindakan_dokter() {
		$data['menuid'] = $menuid =80;
		$data['current'] = $current = 507;
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		if (!$this->mapp->have_menu_access(session()->get('levelid'), $menuid)) {
			return redirect()->to(base_url('warning/alert/2'));
		}
		$data['menunav'] = $this->lapp->menu_navigation($menuid);
		$data['content_title'] = 'Surat Penolakan Tindakan Dokter';
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['add_js'] = 'add_qstring(\'ida='.trim($this->request->getGet('ida')).'\');';
		return view($this->vfolder.'tolak_tindakan_dokter_view',$data);
	}

	public function tolak_anastesi_lokal() {
		$data['menuid'] = $menuid =80;
		$data['current'] = $current = 507;
		if (!$this->mapp->have_menu_access(session()->get('levelid'), $menuid)) {
			return redirect()->to(base_url('warning/alert/2'));
		}
		$data['menunav'] = $this->lapp->menu_navigation($menuid);
		$data['content_title'] = 'Surat Penolakan Anastesi Lokal';
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['add_js'] = 'add_qstring(\'ida='.trim($this->request->getGet('ida')).'\');';
		return view($this->vfolder.'tolak_anastesi_lokal_view',$data);
	}

	public function tolak_resusitasi() {
		$data['menuid'] = $menuid =80;
		$data['current'] = $current = 507;
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		if (!$this->mapp->have_menu_access(session()->get('levelid'), $menuid)) {
			return redirect()->to(base_url('warning/alert/2'));
		}
		$data['menunav'] = $this->lapp->menu_navigation($menuid);
		$data['content_title'] = 'Surat Penolakan Resusitasi';
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['add_js'] = 'add_qstring(\'ida='.trim($this->request->getGet('ida')).'\');';
		return view($this->vfolder.'tolak_resusitasi_view',$data);
	}

	public function tolak_anastesi_regional() {
		$data['menuid'] = $menuid =80;
		$data['current'] = $current = 507;
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}
		if (!$this->mapp->have_menu_access(session()->get('levelid'), $menuid)) {
			return redirect()->to(base_url('warning/alert/2'));
		}
		$data['menunav'] = $this->lapp->menu_navigation($menuid);
		$data['content_title'] = 'Surat Penolakan Anastesi Regional';
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['add_js'] = 'add_qstring(\'ida='.trim($this->request->getGet('ida')).'\');';
		return view($this->vfolder.'tolak_anastesi_regional_view',$data);
	}

	public function tolak_anastesi_general() {
		$data['menuid'] = $menuid =80;
		$data['current'] = $current = 507;
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}
		if (!$this->mapp->have_menu_access(session()->get('levelid'), $menuid)) {
			return redirect()->to(base_url('warning/alert/2'));
		}
		$data['menunav'] = $this->lapp->menu_navigation($menuid);
		$data['content_title'] = 'Surat Penolakan Anastesi General';
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['add_js'] = 'add_qstring(\'ida='.trim($this->request->getGet('ida')).'\');';
		return view($this->vfolder.'tolak_anastesi_general_view',$data);
	}

	public function tolak_sedasi() {
		$data['menuid'] = $menuid =80;
		$data['current'] = $current = 507;
		if (!$this->mapp->have_menu_access(session()->get('levelid'), $menuid)) {
			return redirect()->to(base_url('warning/alert/2'));
		}
		$data['menunav'] = $this->lapp->menu_navigation($menuid);
		$data['content_title'] = 'Surat Penolakan Sedasi';
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['add_js'] = 'add_qstring(\'ida='.trim($this->request->getGet('ida')).'\');';
		return view($this->vfolder.'tolak_sedasi_view',$data);
	}

	//e: Surat Penolakan Tindakan

	//s: Surat Keterangan Dokter
	public function srtketdokter() {
		return redirect()->to(base_url('rawatinap/tolak_tindakan_dokter'));
	}

	public function skd_sakit() {
		$data['menuid'] = $menuid =80;
		$data['current'] = $current = 508;
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		if (!$this->mapp->have_menu_access(session()->get('levelid'), $menuid)) {
			return redirect()->to(base_url('warning/alert/2'));
		}
		$data['menunav'] = $this->lapp->menu_navigation($menuid);
		$data['content_title'] = 'Surat Sakit';
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['add_js'] = 'add_qstring(\'ida='.trim($this->request->getGet('ida')).'\');';
		return view($this->vfolder.'skd_sakit_view',$data);
	}

	public function save_skd_sakit() {
		if ($this->request->getPost('save')) {
			include (APPPATH."Views/rajal/forms/inc.post_skd_sakit.php");		
			session()->setFlashdata('message', 'Simpan Data Sukses');
			return redirect()->to(base_url('rawatinap/skd_sakit?ida='.$this->request->getPost('txtida').''));
		}
	}

	public function skd_sehat() {
		$data['menuid'] = $menuid =80;
		$data['current'] = $current = 508;
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		if (!$this->mapp->have_menu_access(session()->get('levelid'), $menuid)) {
			return redirect()->to(base_url('warning/alert/2'));
		}
		$data['menunav'] = $this->lapp->menu_navigation($menuid);
		$data['content_title'] = 'Surat Sehat';
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['add_js'] = 'add_qstring(\'ida='.trim($this->request->getGet('ida')).'\');';
		return view($this->vfolder.'skd_sehat_view',$data);
	}

	public function save_skd_sehat() {
		if ($this->request->getPost('save')) {
			include (APPPATH."Views/rajal/forms/inc.post_skd_sehat.php");		
			session()->setFlashdata('message', 'Simpan Data Sukses');
			return redirect()->to(base_url('rawatinap/skd_sehat?ida='.$this->request->getPost('txtida').''));
		}
	}

	public function skd_selesai_isolasi() {
		$data['menuid'] = $menuid =80;
		$data['current'] = $current = 508;
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		if (!$this->mapp->have_menu_access(session()->get('levelid'), $menuid)) {
			return redirect()->to(base_url('warning/alert/2'));
		}
		$data['menunav'] = $this->lapp->menu_navigation($menuid);
		$data['content_title'] = 'Surat Ket. Selesai Isolasi';
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['add_js'] = 'add_qstring(\'ida='.trim($this->request->getGet('ida')).'\');';
		return view($this->vfolder.'skd_selesai_isolasi_view',$data);
	}

	public function skd_ket_kontrol() {
		$data['menuid'] = $menuid =80;
		$data['current'] = $current = 508;
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		if (!$this->mapp->have_menu_access(session()->get('levelid'), $menuid)) {
			return redirect()->to(base_url('warning/alert/2'));
		}
		$data['menunav'] = $this->lapp->menu_navigation($menuid);
		$data['content_title'] = 'Surat Keterangan Kontrol';
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['add_js'] = 'add_qstring(\'ida='.trim($this->request->getGet('ida')).'\');';
		return view($this->vfolder.'skd_kontrol_view',$data);
	}

	public function skd_penyebab_kematian() {
		$data['menuid'] = $menuid =80;
		$data['current'] = $current = 508;
		if (!$this->mapp->have_menu_access(session()->get('levelid'), $menuid)) {
			return redirect()->to(base_url('warning/alert/2'));
		}
		$data['menunav'] = $this->lapp->menu_navigation($menuid);
		$data['content_title'] = 'Sertifikat Medis Penyebab Kematian';
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['add_js'] = 'add_qstring(\'ida='.trim($this->request->getGet('ida')).'\');';
		return view($this->vfolder.'skd_penyebab_kematian_view',$data);
	}

		public function save_skd_kematian() {
		if ($this->request->getPost('save')) {
			include (APPPATH."Views/rajal/forms/inc.post_skd_kematian.php");		
			session()->setFlashdata('message', 'Simpan Data Sukses');
			return redirect()->to(base_url('rawatinap/skd_penyebab_kematian?ida='.$this->request->getPost('txtida').''));
		}
	}

	public function skd_kelahiran() {
	
		$data['menuid'] = $menuid =80;
		$data['current'] = $current = 508;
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
		$data['add_js'] = 'add_qstring(\'ida='.trim($this->request->getGet('ida')).'\');';	
		return view($this->vfolder.'skd_kelahiran_view.php', $data);
	}

	public function save_skd_kelahiran() {
		if ($this->request->getPost('save')) {
			include (APPPATH."Views/rajal/forms/inc.post_skd_kelahiran.php");		
			session()->setFlashdata('message', 'Simpan Data Sukses');
			return redirect()->to(base_url('rawatinap/skd_kelahiran?ida='.$this->request->getPost('txtida').''));
		}
	}

	public function surat_keterangan_rawat_inap() {
		$data['menuid'] = $menuid = 80;
		$data['current'] = $current = 569;
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		if (!$this->mapp->have_menu_access(session()->get('levelid'), $menuid)) {
			return redirect()->to(base_url('warning/alert/2'));
		}

		$data['menunav'] = $this->lapp->menu_navigation($menuid);
		$data['content_title'] = 'Surat Keterangan Rawat Inap';
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['add_js'] = 'add_qstring(\'ida='.trim($this->request->getGet('ida')).'\');';
		return view($this->vfolder.'sk_ranap_view', $data);
	}

	public function print_surat_keterangan_rawat_inap() {
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		return view($this->vfolder.'prints/print_sk_ranap');
	}

	//e: Surat Keterangan Dokter

	//s: Tindakan Medis
	public function tindakanmedis() {
		return redirect()->to(base_url('rawatinap/add_tindakan'));
	}

	public function input_tindakan() {
		$data['menuid'] = $menuid =80;
		$data['current'] = $current = 509;
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		if (!$this->mapp->have_menu_access(session()->get('levelid'), $menuid)) {
			return redirect()->to(base_url('warning/alert/2'));
		}
		$data['menunav'] = $this->lapp->menu_navigation($menuid);
		$data['content_title'] = 'Input Tindakan';
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['add_js'] = 'add_qstring(\'ida='.trim($this->request->getGet('ida')).'\');';
		return view($this->vfolder.'input_tindakan',$data);
	}

	public function riwayat_tindakan() {
		$data['menuid'] = $menuid =80;
		$data['current'] = $current = 509;
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		if (!$this->mapp->have_menu_access(session()->get('levelid'), $menuid)) {
			return redirect()->to(base_url('warning/alert/2'));
		}
		$data['menunav'] = $this->lapp->menu_navigation($menuid);
		$data['content_title'] = 'Riwayat Tindakan Medis';
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['add_js'] = 'add_qstring(\'ida='.trim($this->request->getGet('ida')).'\');';
		return view($this->vfolder.'riwayat_tindakan',$data);
	}
	//e: Tindakan Medis\
	
	//s: asahan gizi
	public function asuhan_gizi() {
		$data['menuid'] = $menuid =80;
		$data['current'] = $current = 521;
		if (!$this->mapp->have_menu_access(session()->get('levelid'), $menuid)) {
			return redirect()->to(base_url('warning/alert/2'));
		}
		$data['menunav'] = $this->lapp->menu_navigation($menuid);
		$data['content_title'] = 'Asuhan Gizi Ranap';
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['add_js'] = 'add_qstring(\'ida='.trim($this->request->getGet('ida')).'\');';
		return view($this->vfolder.'asuhan_gizi_ranap_view',$data);

	}

	public function save_asuhan_gizi_ranap() {
		if ($this->request->getPost('save')) {
			$fpost = $this->request->getPost();
			$id 	= $fpost['txtID'];
			$idxdaftar = @$fpost['txtidxdaftar'];
			$idxpasien = @$fpost['txtidxpasien'];
			$masalah_saluran_cerna = hand_checkbox_with_text(@$fpost['selmasalah_saluran_cerna'],@$fpost['txtselmasalah_saluran_cerna']);
			$konsumsi_hewani = hand_radio_with_text(@$fpost['selkonsumsi_hewani'],trim(@$fpost['txtkonsumsi_hewani']),'Lainnya');
			$konsumsi_nabati =  hand_radio_with_text(@$fpost['selkonsumsi_nabati'],trim(@$fpost['txtkonsumsi_nabati']),'Lainnya');
			$konsumsi_sayur =  hand_radio_with_text(@$fpost['selkonsumsi_sayur'],trim(@$fpost['txtkonsumsi_sayur']),'Lainnya');
			$konsumsi_buah =  hand_radio_with_text(@$fpost['selkonsumsi_buah'],trim(@$fpost['txtkonsumsi_buah']),'Lainnya');
			$konsumsi_makanan_pokok =  hand_radio_with_text(@$fpost['selkonsumsi_makanan_pokok'],trim(@$fpost['txtkonsumsi_makanan_pokok']),'Lainnya');
			$riwayat_alergi = hand_radio_with_text(@$fpost['selalergi'],trim(@$fpost['txtalergi']),'1');

			$data_ins = array(  
				'IDXDAFTAR'=>$idxdaftar,
				'IDXPASIEN'=>$idxpasien,
				'KASUS_BL'=>@$fpost['baru'],
				'KELUHAN_UTAMA'=>trim(@$fpost['txtkeluhan_utama']),
				'RIWAYAT_PENYAKIT'=>trim(@$fpost['txtriwayat_penyakit']),
				'RIWAYAT_PENGOBATAN'=>trim(@$fpost['txtriwayat_obat']),
				'KDDOKTER'=>trim(@$fpost['seldokter']),
				'DIAGNOSA'=>trim(@$fpost['txtdiag']),
				'BB'=>trim(@$fpost['txtbb']),
				'TB'=>trim(@$fpost['txttb']),
				'IMT'=>trim(@$fpost['txtimt']),
				'BBI'=>trim(@$fpost['txtbbi']),
				'LLA'=>trim(@$fpost['txtlla']),
				'BBU'=>trim(@$fpost['txtbbu']),
				'TBU'=>trim(@$fpost['txttbu']),
				'BB_TB'=>trim(@$fpost['txtbb_tb']),
				'STATUS_GIZI'=>trim(@$fpost['txtstatus_gizi']),
				'LABORATORIUM'=>trim(@$fpost['txtlab']),
				'TENSI'=>trim(@$fpost['txttekanan_darah']),
				'TENSI_DIASTOLE'=>trim(@$fpost['txttekanan_darah_diastole']),
				'SUHU'=>trim(@$fpost['txtsuhu']),
				'MASALAH_SALURAN_CERNA'=>$masalah_saluran_cerna,
				'POLA_MAKAN'=>trim(@$fpost['txtpola_makan']),
				'KONSUMSI_HEWANI'=>$konsumsi_hewani,
				'KONSUMSI_NABATI'=>$konsumsi_nabati,
				'KONSUMSI_SAYUR'=>$konsumsi_sayur,
				'KONSUMSI_BUAH'=>$konsumsi_buah,
				'KONSUMSI_MAKANAN_POKOK'=>$konsumsi_makanan_pokok,
				'KONSUMSI_CAMILAN'=>trim(@$fpost['txtkonsumsi_camilan']),
				'CARA_PEMASAKAN'=>trim(@$fpost['txtcara_pemasakan']),
				'FOOD_SUPLEMEN'=>trim(@$fpost['txtfood_suplemen']),
				'FOOD_ADDITIVE'=>trim(@$fpost['txtfood_additive']),
				'RIWAYAT_ALERGI'=>$riwayat_alergi,
				'KEBIASAAN_OLAHRAGA'=>trim(@$fpost['txtkebiasaan_olahraga']),
				'LAIN_LAIN'=>trim(@$fpost['txtlainlain']),
				'SOSIAL_EKONOMI'=>trim(@$fpost['txtsosial_ekonomi']),
				'DIAGNOSIS_GIZI'=>trim(@$fpost['txtdiag_gizi']),
				'TUJUAN_DIET'=>trim(@$fpost['txttujuan_diet']),
				'PRINSIP_DIET'=>trim(@$fpost['txtprinsip_diet']),
				'RENCANA_TERAPI'=>trim(@$fpost['txtrencana_terapi']),
				'JAWABAN_1'=>trim(@$fpost['seljawaban1']),
				'JAWABAN_2'=>trim(@$fpost['seljawaban2']),
				'JAWABAN_3'=>trim(@$fpost['seljawaban3']),
				'JAWABAN_4'=>trim(@$fpost['seljawaban4']),
				'JAWABAN_5'=>trim(@$fpost['seljawaban5']),
				'MATERI_KONSULTASI'=>trim(@$fpost['txtmateri_konsultasi']),
				'KODE_RM'=>trim(@$fpost['txtkode_rm'])
			);	

		

			$this->db->trans_begin();
			if (trim($id)=='') {
			
			$this->db->set('JENIS_LAYANAN',@$fpost['txtjenis_layanan']);
			$this->db->set('JAM_MULAI',date_saveto_db($fpost['start_daftar']));
			$this->db->set('CREATED_BY',session()->get('idp'));
			$this->db->set('TANGGAL',date_saveto_db($fpost['txttgl_periksa']));
			$this->db->set('CREATED_DATE', datenow());
			$this->db->set('JAM_SELESAI', datenow());
			
			//print_r($data_ins);
			//exit();
			$this->db->insert('t_asuhan_gizi', $data_ins);
				
			} else {
			
			/* print_r($data_ins);  print_r($data_ins_detail); 
			exit();*/
			$this->db->set('MOD_DATE', datenow());
			$this->db->where('ID', $id);
			
			
			/*print_r($data_upd); print_r($data_upd_detail);
			exit();*/
			$this->db->update('t_asuhan_gizi', $data_ins);
			}
				
			if ($this->db->trans_status() === FALSE)
			{
				$this->db->trans_rollback();
			}
			else
			{
				$this->db->trans_commit();
			}
					
				session()->setFlashdata('message', 'Simpan Data Sukses');
				return redirect()->to(base_url('gizi/asuhan_gizi?ida='.$this->request->getPost('txtida').''));
			
		}
	}
	
	public function print_asuhan_gizi() {
		$data = array();
		return view($this->vfolder.'prints/print_asuhan_gizi',$data);
	}

	//e: asuhan gizi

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
			'note1'=>'',
			'CREATED_BY'=>session()->get('idp'),
			'STATUSID'=>1,'CREATED_DATE'=>datenow() );
			
			$this->db->table('t_diagnosa_images')->insert($object);
			
			$qnotes = $this->db->query("select * from t_diagnosa_images where IDXPASIEN='".$_REQUEST['idxpasien']."' and IDXDAFTAR='".$_REQUEST['idxdaftar']."' and STATUSID='1' order by ID ASC");

			$jumnotes = $qnotes->getNumRows();
			$z =1;
			foreach ($qnotes->getResultArray() as $rnotes) {
					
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
		    $this->builder = $this->db->table('t_diagnosa_images');
			$this->builder->where('ID', $this->request->getPost('kode'));
			$this->builder->update($object);
			
			$qnotes = $this->mranap->get_img_anno($_REQUEST['idxpasien'],$_REQUEST['idxdaftar'],$_REQUEST['id_gambar']);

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
		$this->db->query("update t_diagnosa_images set STATUSID='0' where ID='".$this->request->getPost('annotationid')."' ");
		
	}
	//e: img annote

	//s: implementasi keperawatan
	public function implementasi_keperawatan() {
		$data['menuid'] = $menuid =80;
		$data['current'] = $current = 207;

		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		if (!$this->mapp->have_menu_access(session()->get('levelid'), $menuid)) {
			return redirect()->to(base_url('warning/alert/2'));
		}
		$data['menunav'] = $this->lapp->menu_navigation($menuid);
		$data['content_title'] = 'Implementasi Keperawatan Rawat Inap';
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['add_js'] = 'add_qstring(\'ida='.trim($this->request->getGet('ida')).'\');';
		return view($this->vfolder.'implementasi_asperawat_view',$data);
	}

	public function save_implementasi_kep() {
		if ($this->request->getPost('save')) {
			include (APPPATH."Views/ranap/forms/inc.post_implementasi_kep.php");	
			session()->setFlashdata('message', 'Simpan Data Sukses');
			return redirect()->to(base_url('rawatinap/implementasi_keperawatan?ida='.$this->request->getPost('txtida').''));
		}
	}

	public function del_implementasi_kep() {
		$id = enc_dec(2,trim($this->request->getPost('kode')));
		$this->mranap->del_implementasi_kep($id);
	}

	public function print_implementasi_kep() {
		$data = array();
		return view($this->vfolder.'prints/print_implementasi_kep',$data);
	}

	
	public function print_diagnosa_kep() {
		$data = array();
		return view($this->vfolder.'prints/print_diagnosa_kep',$data);
	}
	//e: implementasi keperawatan

	//s: asesmen fisio rehab medis

	public function asperawat_fisioterapi() {
		$data['menuid'] = $menuid = 80;
		$data['current'] = $current = 505;

		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		if (!$this->mapp->have_menu_access(session()->get('levelid'), $menuid)) {
			return redirect()->to(base_url('warning/alert/2'));
		}
		$data['menunav'] = $this->lapp->menu_navigation($menuid);
		$data['content_title'] = 'Asesmen Fisioterapi';
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		
		$data['add_js'] = 'add_qstring(\'ida='.trim($this->request->getGet('ida')).'\');';
		return view($this->vfolder.'asperawat_fisioterapi',$data);
	}


	public function save_asperawat_fisioterapi() {
		if ($this->request->getPost('save')) {
				include (APPPATH."Views/ranap/forms/inc.post_asperawat_fisioterapi.php");	
				session()->setFlashdata('message', 'Simpan Data Sukses');
				return redirect()->to(base_url('rawatinap/asperawat_fisioterapi?ida='.$this->request->getPost('txtida').''));
			
		}
	}

	public function print_asperawat_fisioterapi() {
		$data = array();
		return view($this->vfolder.'prints/print_asperawat_fisioterapi',$data);
	}

		//s: terapi wicara
		public function asperawat_terapi_wicara() {
			$data['menuid'] = $menuid = 80;
			$data['current'] = $current = 505;
			if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
				return redirect()->to('/login');
			}

			if(!$this->mapp->have_menu_access(session()->get('levelid'),$current)){
				redirect(''.base_url('warning/alert/2').'');
			}
			$data['menunav'] = $this->lapp->menu_navigation($menuid);
			$data['content_title'] = 'Asesmen Rehab Medis - Terapi Wicara';
			$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
			
			$data['add_js'] = 'add_qstring(\'ida='.trim($this->request->getGet('ida')).'\');';
			return view($this->vfolder.'asperawat_terapi_wicara',$data);
		}
	
		public function save_asperawat_terapi_wicara() {
			if ($this->request->getPost('save')) {
					include (APPPATH.'Views/rajal/forms/inc.post_terapi_wicara.php');
					session()->setFlashdata('message', 'Simpan Data Sukses');
					return redirect()->to(base_url('rawatinap/asperawat_terapi_wicara?ida='.$this->request->getPost('txtida').''));
				
			}
		}
	
		public function print_terapi_wicara() {
			$data = array();
			return view($this->vfolder.'prints/print_terapi_wicara',$data);
		}
	
		//e: terapi wicara
	
		//s: okupasi terapi dewasa
		public function asperawat_okupasi_dewasa() {
			$data['menuid'] = $menuid = 80;
			$data['current'] = $current = 505;
			if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
				return redirect()->to('/login');
			}

			if(!$this->mapp->have_menu_access(session()->get('levelid'),$current)){
				redirect(''.base_url('warning/alert/2').'');
			}
			$data['menunav'] = $this->lapp->menu_navigation($menuid);
			$data['content_title'] = 'Asesmen Rehab Medis - Okupasi Terapi Dewasa';
			$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
			
			$data['add_js'] = 'add_qstring(\'ida='.trim($this->request->getGet('ida')).'\');';
			return view($this->vfolder.'asperawat_okupasi_dewasa',$data);
		}
	
		public function save_asperawat_okupasi_dewasa() {
			if ($this->request->getPost('save')) {
					include (APPPATH.'Views/rajal/forms/inc.post_okupasi_dewasa.php');
					session()->setFlashdata('message', 'Simpan Data Sukses');
					return redirect()->to(base_url('rawatinap/asperawat_okupasi_dewasa?ida='.$this->request->getPost('txtida').''));
				
			}
		}
	
		public function print_okupasi_dewasa() {
			$data = array();
			return view($this->vfolder.'prints/print_okupasi_dewasa',$data);
		}
	
		//e: okupasi terapi dewasa
		//s: okupasi terapi anak
		public function asperawat_okupasi_anak() {
			$data['menuid'] = $menuid = 80;
			$data['current'] = $current =505;

			if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
				return redirect()->to('/login');
			}

			if(!$this->mapp->have_menu_access(session()->get('levelid'),$current)){
				redirect(''.base_url('warning/alert/2').'');
			}
			$data['menunav'] = $this->lapp->menu_navigation($menuid);
			$data['content_title'] = 'Asesmen Rehab Medis - Okupasi Terapi Anak';
			$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
			
			$data['add_js'] = 'add_qstring(\'ida='.trim($this->request->getGet('ida')).'\');';
			return view($this->vfolder.'asperawat_okupasi_anak',$data);
		}
	
		public function save_asperawat_okupasi_anak() {
			if ($this->request->getPost('save')) {
					include (APPPATH.'views/ranap/inc.post_okupasi_anak.php');
					session()->setFlashdata('message', 'Simpan Data Sukses');
					return redirect()->to(base_url('rawatinap/asperawat_okupasi_anak?ida='.$this->request->getPost('txtida').''));
				
			}
		}
	
		public function print_okupasi_anak() {
			$data = array();
			return view($this->vfolder.'prints/print_okupasi_anak',$data);
		}
	
		//e: okupasi terapi anak
		//e: asesmen fisio rehab medis



	//s: pencatatan tindakan medis */
	public function pencatatan_tindakan() {
		$data['menuid'] = $menuid = 80;
		$data['current'] = $current = 207;
		if (!$this->mapp->have_menu_access(session()->get('levelid'), $menuid)) {
			return redirect()->to(base_url('warning/alert/2'));
		}
		$data['menunav'] = $this->lapp->menu_navigation($menuid);
		$data['content_title'] = 'Riwayat Tindakan Medis';
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		
		$data['add_js'] = 'add_qstring(\'ida='.trim($this->request->getGet('ida')).'\');';
		return view(''.$this->vfolder.'pencatatan_tindakan_view',$data); 
	}

	public function save_pencatatan_tindakan() {
		if ($this->request->getPost('save')) {
			include (APPPATH."Views/rajal/forms/inc.post_pencatatan_tindakan.php");
			session()->setFlashdata('message', 'Simpan Data Sukses');
			return redirect()->to(base_url('rawatinap/pencatatan_tindakan?ida='.$this->request->getPost('txtida').''));
		}	
	}	

	public function pencatatan_tindakan_del() {
		//$data = array();
		$id = enc_dec(2, $this->request->getPost('kode'));
		$this->mrajal->pencatatan_tindakan_del($id);
	}

	public function pencatatan_tindakan_print() {
		$data = array();
		return view('igd/prints/print_pencatatan_tindakan',$data);
	}
	//e: pencatatan tindakan medis */


	//s: Manajemen Pelayanan Pasien */
	public function mpp() {
		$data['menuid'] = $menuid = 80;
		$data['current'] = $current = 207;

		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		if (!$this->mapp->have_menu_access(session()->get('levelid'), $menuid)) {
			return redirect()->to(base_url('warning/alert/2'));
		}
		$data['menunav'] = $this->lapp->menu_navigation($menuid);
		$data['content_title'] = 'Manajer Pelayanan Pasien (MPP)';
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		
		$data['add_js'] = 'add_qstring(\'ida='.trim($this->request->getGet('ida')).'\');';
		return view(''.$this->vfolder.'mpp_view',$data); 
	}

	public function save_mpp() {
		if ($this->request->getPost('save')) {
			include (APPPATH."Views/ranap/forms/inc.post_mpp.php");
			session()->setFlashdata('message', 'Simpan Data Sukses');
			return redirect()->to(base_url('rawatinap/mpp?ida='.$this->request->getPost('txtida').''));
		}	
	}	

	public function del_mpp() {
		//$data = array();
		$id = trim($this->request->getPost('kode'));
		$this->mranap->mpp_del($id);
	}

	public function print_mpp() {
		$data = array();
		return view('ranap/prints/print_mpp',$data);
	}
	public function terminasi_mpp() {
		if ($this->request->getPost('simpan')) {
			$tgl_terminasi = date_saveto_db($this->request->getPost('txttglterminasi'));
			
			$this->db->query("UPDATE  t_mpp AS a JOIN
      ( SELECT MAX(ID) AS max_id 
        FROM t_mpp
        WHERE IDXDAFTAR='".trim($this->request->getPost('kode'))."'
      ) AS b
    ON b.max_id = a.ID SET a.TERMINASI_ALERT = 1,TERMINASI_DATE='".$tgl_terminasi."',TERMINASI_BY='".session()->get('idp')."'");
		}
	}
	
	  public function terminasi_mpp_konfirm($kode) {
	
	$output='';
	$output.='<form class="form" id="myform" name="myform" method="post">
	'.hidden_('kode',$kode).'
	';		
    
	$output.='<div class="row"><div class=" col-md-4"><div class="controls">
	 Tgl Terminasi * '.text_date('txttglterminasi',datenow(),'20','required col-6','[Tgl Terminasi]');
											 
		$output.='<br><br>
	<div class="form-group">
		<div>
		Anda Yakin Mau Terminasi?
			<input class="btn btn-danger" id="simpan" type="submit" name="simpan" value="Terminasi"> <button class="reset btn btn-warning" id="reset" type="reset" name="reset">Reset</button>	<button class="btn btn-primary" id="btnclose" type="button" name="btnclose" data-dismiss="modal">Close</button>	
		</div>
	</div>

</form>
 <div id="result" class="alert alert-sucess"></div>';		
     $output.=' <link href="'.PLUGIN_URL.'jquery-ui/jquery-ui-timepicker-addon.min.css" rel="stylesheet" type="text/css">
      <script src="'.PLUGIN_URL.'jquery-ui/jquery-ui-timepicker-addon.min.js"></script>';							 
	 $output.='<script type="text/javascript"> $(document).ready(function(){';
	 $output.='$( "#txttglterminasi" ).datetimepicker({
changeMonth: true,
changeYear: true,
yearRange: "-10:+1",
dateFormat: "yy-mm-dd",
timeFormat: "HH:mm"
});';
	$output.=' $("#myform").validate({
      submitHandler: function (form) {
              $.ajax({
                url: \''.base_url().'rawatinap/terminasi_mpp\',
                type: \'POST\',
                data: $(\'form#myform\').serialize(),
                success: function(data){
				   				/* $(\'#result\').html(data); */     
                   $(\'#myModal .modal-body\').html(data);
                   $(\'#myModal\').modal(\'show\');
                  location.reload();
                }
            });
                     /*form.submit();*/
                          }
                      });';
 
	$output.='$.clearInput = function () {
        $(\'form#cari\').find(\'input[type=text], input[type=password], input[type=number], input[type=email], textarea\').val(\'\');
};';
    $output.='$(\'input#reset\').on(\'click\', function(e){
            e.preventDefault();
			 $.clearInput();
	});
			';
     $output.='}) </script>';                 
	echo $output;
  }
	//e: mpp */

	 //s: evaluasi mpp 
	 public function form_a_mpp() {
    $data['content_title'] ='Form A MPP';
    $data['add_js'] = '';
    return view($this->vfolder.'forms/form_a_mpp_view',$data); 
	 }
	 
	 public function save_forma_mpp() {
      if ($this->request->getPost('save')) {	
        $fpost = $this->request->getPost();
        $id = $fpost['txtidt'];
        $data_ins = array(
          'IDXDAFTAR'=>trim(@$fpost['txtidxdaftar']),
          'IDXPASIEN'=>trim(@$fpost['txtidxpasien']),
          'TGL_INPUT'=>date_saveto_db(@$fpost['txttgl']),
          'ASESMEN_MPP'=>trim(@$fpost['txtas_mpp']),
          'IDENTIFIKASI_MASALAH'=>trim(@$fpost['txtidentifikasi_masalah']),
          'PERENCANAAN_MPP'=>trim(@$fpost['txtperencenaan_mpp']),
          'STATUSID'=>1
          );  
        if ($id=='') {
          $data_ins+=['CREATED_BY'=>session()->get('idp'),'CREATED_DATE'=>datenow()];
          $this->db->table('t_evaluasi_mpp')->insert($data_ins);

        } else {
          $data_ins+=['MOD_BY'=>session()->get('idp'),'MOD_DATE'=>datenow()];
          $this->db->table('t_evaluasi_mpp')->where('ID',$id)->update($data_ins);	   
        }
        session()->setFlashdata('message', 'Simpan Data Sukses');
        return redirect()->to(base_url('rawatinap/form_a_mpp?ida='.$this->request->getPost('txtida').''));
      } 
	 }
	 
	 public function forma_mpp_hapus() {
	  $id = $this->request->getPost('kode');
    $this->db->query("update t_evaluasi_mpp set STATUSID=0,MOD_BY='".session()->get('idp')."',MOD_DATE='".datenow()."' where ID='".$id."' LIMIT 1");
	}
	
	public function  print_forma_mpp() {
		$data['add_js'] = '';
		return view($this->vfolder.'prints/print_forma_mpp_view',$data);
	}
	
	
	public function form_b_mpp() {
    $data['content_title'] ='Form B MPP';
		$data['add_js'] = '';
		return view($this->vfolder.'forms/form_b_mpp_view',$data); 
	}
	 
	public function save_formb_mpp() {
		if ($this->request->getPost('save')) {	
      $fpost = $this->request->getPost();
      $id = $fpost['txtidt'];
      $data_ins = array(
        'IDXDAFTAR'=>trim($fpost['txtidxdaftar']),
        'IDXPASIEN'=>trim($fpost['txtidxpasien']),
        'TGL_INPUT'=>date_saveto_db($fpost['txttgl']),
        'CATATAN'=>trim($fpost['txtcatatan']),
        'STATUSID'=>1
        );   
        
		   if ($id=='') {
          $data_ins+=['CREATED_DATE'=>datenow(), 'CREATED_BY'=>session()->get('idp')];
          $this->db->table('t_evaluasi_mpp')->insert($data_ins);
		   } else {
          $data_ins+=['MOD_DATE'=>datenow(), 'MOD_BY'=>session()->get('idp')];
          $this->db->table('t_evaluasi_mpp')->where('ID',$id)->update($data_ins);	   
		   }
       session()->setFlashdata('message', 'Simpan Data Sukses');
        return redirect()->to(base_url('rawatinap/form_b_mpp?ida='.$this->request->getPost('txtida').''));
		} 
	}
	 
	public function formb_mpp_hapus() {
	    $id = $this->request->getPost('kode');
    $this->db->query("update t_evaluasi_mpp set STATUSID=0,MOD_BY='".session()->get('idp')."',MOD_DATE='".datenow()."' where ID='".$id."' LIMIT 1");
	}
	
	public function  print_formb_mpp() {
		$data['add_js'] = '';
		return view($this->vfolder.'prints/print_formb_mpp_view',$data);
	}
	//e: evaluasi mpp 

	//s: form ppi
	public function form_ppi() {
		$data['menuid'] = $menuid = 80;
		$data['current'] = $current = 207;
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		if (!$this->mapp->have_menu_access(session()->get('levelid'), $current)) {
			return redirect()->to(base_url('warning/alert/2'));
		}

		$data['menunav'] = $this->lapp->menu_navigation($menuid);
		$data['content_title'] = 'Form PPI';
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['add_js'] = 'add_qstring(\'ida='.trim($this->request->getGet('ida')).'\');';
		return view($this->vfolder.'form_ppi_view',$data);
	}

	public function save_form_ppi() {
		if ($this->request->getPost('save')) {
			include (APPPATH."Views/ranap/forms/inc.post_form_ppi.php");
			session()->setFlashdata('message', 'Simpan Data Sukses');
			return redirect()->to(base_url('rawatinap/form_ppi?ida='.$this->request->getPost('txtida').''));
		}	
	}	

	public function del_form_ppi() {
		//$data = array();
		$id = trim($this->request->getPost('kode'));
		$this->mrajal->form_ppi_del($id);
	}
	//e: form ppi
	// s: asbidan kaber
	public function asbidan_kaber() {
		$data['menuid'] = $menuid = 80;
		$data['current'] = $current = 359;
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		if (!$this->mapp->have_menu_access(session()->get('levelid'), $menuid)) {
			return redirect()->to(base_url('warning/alert/2'));
		}
		$data['menunav'] = $this->lapp->menu_navigation($menuid);
		$data['content_title'] = 'Asesmen Kamar Bersalin Rawat Jalan';
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['add_js'] = 'add_qstring(\'ida='.trim($this->request->getGet('ida')).'\');';
		return view($this->vfolder.'asbidan_kaber_view',$data);
	}

	public function save_asbidan_kaber() {
		if ($this->request->getPost('save')) {
			    include  APPPATH.'Views/ranap/forms/inc.post_asbidan_kaber.php';
					
				session()->setFlashdata('message', 'Simpan Data Sukses');
				return redirect()->to(base_url('rawatinap/asbidan_kaber?ida='.$this->request->getPost('txtida').''));
			
		}
	}

	public function print_asbidan_kaber() {
		$data = array();
		return view($this->vfolder.'prints/print_asbidan_kaber',$data);
	}
	

	//e: as bidan kaber

	//s: rencana dan implementasi kebidanan
	public function implementasi_askeb() {
		$data['menuid'] = $menuid = 80;
		$data['current'] = 359;
		$data['menunav'] = $this->lapp->menu_navigation($menuid);
		$data['content_title'] = 'Rencana & Implementasi Kebidanan';
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['add_js'] = 'add_qstring(\'ida='.trim($this->request->getGet('ida')).'\');';
		return view($this->vfolder.'implementasi_askeb_view',$data);
	}

	public function save_implementasi_keb() {
		if ($this->request->getPost('save')) {
			include (APPPATH."Views/ranap/forms/inc.post_implementasi_askeb.php");	
			session()->setFlashdata('message', 'Simpan Data Sukses');
			return redirect()->to(base_url('rawatinap/implementasi_askeb?ida='.$this->request->getPost('txtida').''));
		}
	}

	public function del_implementasi_keb() {
		$id = enc_dec(2,trim($this->request->getPost('kode')));
		$this->mranap->del_implementasi_keb($id);
	}

	public function print_implementasi_keb() {
		$data = array();
		return view($this->vfolder.'prints/print_implementasi_keb',$data);
	}

	
	public function print_diagnosa_keb() {
		$data = array();
		return view($this->vfolder.'prints/print_diagnosa_keb',$data);
	}
	//e: rencana dan implementasi kebidanan

	//s: order diet 
	public function order_diet() {
		$data['menuid'] = $menuid = 80;
		$data['current'] = $current = 651;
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
		$data['add_js'] = 'add_qstring(\'ida='.trim($this->request->getGet('ida')).'\');';
		return view($this->vfolder.'order_diet_view', $data);
	}

	public function save_order_diet() {
		if ($this->request->getPost('save')) {
			include (APPPATH."Views/ranap/forms/inc.post_order_diet.php");	
			session()->setFlashdata('message', 'Simpan Data Sukses');
			return redirect()->to(base_url('rawatinap/order_diet?ida='.$this->request->getPost('txtida').''));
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

	public function checklist_emr() {
		
		$data['menuid'] = $menuid = 80;
		$data['current'] = $current = 80;	
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		if (!$this->mapp->have_menu_access(session()->get('levelid'), $menuid)) {
			return redirect()->to(base_url('warning/alert/2'));
		}
		$data['content_title'] = 'Checklist EMR';
		$data['menunav'] =  $this->lapp->menu_navigation($menuid);
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['main_content'] = '';
		$data['add_js'] = 'add_qstring(\'ida='.trim($this->request->getGet('ida')).'\');';
		return view($this->vfolder.'checklist_emr_view', $data);	
	}

} //e: class