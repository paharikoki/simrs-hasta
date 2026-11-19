<?php
/* controller for Gizi by irfani@gmail.com on 12 April 2023*/
namespace App\Controllers;
use App\Models\Mdt;
use App\Models\Mapp;
use CodeIgniter\Config\View;

class Hrdkepegawaian extends SimrsController
{
	protected $db;
	public function __construct()
	{
		$this->db = db_connect();
		$this->mapp = new Mapp();
		$this->vfolder = 'hrd/';
	}

	public function index()
	{
		return redirect()->to('/hrdkepegawaian/datapegawai');
	}

		//s: manage users
	public function datapegawai()
	{
		$menuid = 364;
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		if (!$this->mapp->have_menu_access(session()->get('levelid'), $menuid)) {
			return redirect()->to(base_url('warning/alert/2'));
		}

		$data['content_title'] = 'Kepegawaian';
		$data['menunav'] =  $this->lapp->menu_navigation(363);
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['add_js'] = '';
		$data['add_js'] .= $this->lapp->js_dt_set('hrdkepegawaian/users_getdata', 7);
		$data['add_js'] .= $this->lapp->js_dt_del(base_url('hrdkepegawaian/users_del'));

		
		return view($this->vfolder .'pegawai_view', $data);
	}


	public function users_getdata()
	{
		$this->mdt = new Mdt();
		$tbl = "employees a";
		$column_order = ['a.ID', 'a.FIRSTNAME', 'a.LASTNAME', 'a.NIK', 'b.NAME', 'c.NAME', 'd.NAME', 'e.NAME'];
		$column_search = ['a.FIRSTNAME', 'a.LASTNAME', 'a.NIK', 'b.NAME', 'c.NAME', 'd.NAME', 'e.NAME'];
		$order = ['a.FIRSTNAME' => 'asc'];
		$addwhere = ['a.ID != '=>1,'a.STATUSID' => '1'];
		// if ($this->request->getPost()) {
			$lists = $this->mdt->get_dt_emp($tbl, $column_search, $column_order, $order, $addwhere);
			$data = [];
			$no = $this->request->getPost("start");
			foreach ($lists as $arow) {
				$no++;
				$row = [];
				$gelar_depan = ($arow->GELAR_DEPAN != '') ? $arow->GELAR_DEPAN . '. ' : '';
				$gelar_belakang = ($arow->GELAR_BELAKANG != '') ? ',' . $arow->GELAR_BELAKANG : '';
				$nama_lengkap = $gelar_depan . $arow->FIRSTNAME . ' ' . $arow->LASTNAME . $gelar_belakang;
				$row[0] = $no;
				$row[1] = $nama_lengkap;
				$row[2] = $arow->NIK_ASLI;
				$row[3] = $arow->jobname;
				$row[4] =  $arow->depname;
				$row[5] = $arow->profesi;
				$ttd = (trim($arow->TTD)!='')?'<i class="fa fa-check text-success"></i>':'<i class="fa fa-times text-danger"></i>';
				$row[6] =$ttd;
				$akses_simrs = (trim($arow->PWD)!='' && trim($arow->LEVELID)!='')?'<i class="fa fa-check text-success"></i>':'<i class="fa fa-times text-danger"></i>';
				$row[7] = $akses_simrs ;
				if ($arow->ID!=1) {
					$btn_act = '
					<a href="#" kode="'.$arow->ID.'" id="detail" class="btn btn-secondary btn-xs tooltip-bg-black" title="Detail"><i class="fa fa-eye"></i></a>  
					<a href="?mod=edit&id=' . enc_dec(1, $arow->ID) . '" id="btnedit" class="btn btn-info btn-xs"  data-toggle="tooltip" title="Edit"><i class="fa fa-edit"></i></a> 
					<a href="#" id="btndel" kode="' . enc_dec(1, $arow->ID) . '" class="btn btn-danger btn-xs"  data-toggle="tooltip" title="Delete"><i class="fa fa-times"></i></a> ';
				}  else {
					$btn_act='';
				}
				
				$row[8] = $btn_act;
				$data[] = $row;
			}
			$output = [
				"draw" => $this->request->getPost('draw'),
				"recordsTotal" => $this->mdt->count_all_emp($tbl, $addwhere),
				"recordsFiltered" => $this->mdt->count_filtered_emp($tbl, $column_search, $column_order, $order, $addwhere),
				"data" => $data
			];
			echo json_encode($output);
		// }
	}

	public function user_check()
	{
		$nik = trim($this->request->getGet('txtnip'));
		$q = $this->db->query("select NIK_ASLI from employees where NIK_ASLI='" . $nik . "' limit 1");
		if (count($q->getResult()) > 0) {
			$r = $q->getResult('array');
			$nik = $r[0]['NIK_ASLI'];
			$valid = 'false';
		} else {
			$valid = 'true';
		}
		echo $valid;
	}


	public function users_save()
	{
		if ($this->request->getPost('save') OR $this->request->getPost('save_edit') ) {
			$id = trim($this->request->getPost('txtID'));
			$fpost = $this->request->getPost();
			if (trim($this->request->getPost('txtphoto')) !== '') {
				$_exphoto = explode('/', trim($this->request->getPost('txtphoto')));
				$photo = end($_exphoto);
			} else {
				$photo = '';
			}
	
			if (trim($this->request->getPost('txtttd')) !== '') {
				$_exphoto = explode('/', trim($this->request->getPost('txtttd')));
				$ttd = end($_exphoto);
			} else {
				$ttd = '';
			}
	
			if (trim($this->request->getPost('txtparaf')) !== '') {
				$_exphoto = explode('/', trim($this->request->getPost('txtparaf')));
				$paraf = end($_exphoto);
			} else {
				$paraf = '';
			}

			$tgl_lahir = (trim($this->request->getPost('txttgl_lahir'))=='')?NULL:date_saveto_db(trim($this->request->getPost('txttgl_lahir')));
			$data_ins = array(
				'NIK_ASLI' => trim(@$fpost['txtnip']),
				'FIRSTNAME' => trim(@$fpost['txtfirstname']),
				'LASTNAME' => trim(@$fpost['txtlastname']),
				'GELAR_DEPAN' => trim(@$fpost['txtgelar_depan']),
				'GELAR_BELAKANG' => trim(@$fpost['txtgelar_belakang']),
				'NAMA_PANGGILAN' => trim(@$fpost['txtnama_panggilan']),
				'GENDER' => @$fpost['selgender'],
				'PHONEHOME' => trim(@$fpost['txtphone_home']),
				'PHONEMOBILE' => trim(@$fpost['txtmobile']),
				'PHONEOFFICE' => trim($fpost['txtphone_office']),
				'JOBID' => trim($fpost['seljob']),
				'PROFESI_ID' => trim($fpost['selprofesi']),
				'DEPTID' => trim($fpost['selparent']),
				'EMAIL' => trim($fpost['txtemail']),
				'BRANCHID' => 1,
				'BIRTH_DATE' => @$tgl_lahir,
				'BIRTH_PLACE' => trim($fpost['txttempatlahir']),
				'BLOOD_TYPE' => trim($fpost['selgoldarah']),
				'ADDRESSHOME' => trim($fpost['txtalamat']),
				'RTHOME' => trim($fpost['txtrt']),
				'RWHOME' => trim($fpost['txtrw']),
				'KODEPOSHOME' => trim($fpost['txtkodepos']),
				'PROVHOME' => trim($fpost['selprovinsi']),
				'CITYHOME' => trim($fpost['selkota']),
				'KECAMATANHOME' => trim($fpost['selkecamatan']),
				'KELURAHANHOME' => trim($fpost['selkelurahan']),
				'ADDRESSDOMISILI' => trim($fpost['txtalamat1']),
				'RTDOMISILI' => trim($fpost['txtrt1']),
				'RWDOMISILI' => trim($fpost['txtrw1']),
				'KODEPOSDOMISILI' => trim($fpost['txtkodepos1']),
				'PROVDOMISILI' => trim($fpost['selprovinsi1']),
				'CITYDOMISILI' => trim($fpost['selkota1']),
				'KECAMATANDOMISILI' => trim($fpost['selkecamatan1']),
				'KELURAHANDOMISILI' => trim($fpost['selkelurahan1']),
				'STATUS_KAWIN' => trim($fpost['selstatus_perkawinan']),
				'PENDIDIKAN' => trim($fpost['selpendidikan']),
				'KUALIFIKASI_PENDIDIKAN' => trim($fpost['selkualifikasi_pendidikan']),
				'PENGALAMAN_KERJA' => trim($fpost['txtpengalaman_kerja']),
				'PHOTO' => $photo,
				'TTD' => $ttd,
				'PARAF' => $paraf,
				'RELIGION' => trim($fpost['selagama']),
				'JENIS_IDENTITAS' => trim($fpost['selidentitas']),
				'NO_IDENTITAS' => trim($fpost['txtno_identitas'])
				
			);
			if ($id != '') {
				$data_ins+= array('MODDATE' => datenow(),
				'MODBY' => session()->get('idp')
				);
				$builder = $this->db->table('employees');
				$builder->where('ID', $id);
				$builder->update($data_ins);
				$last_id = $id;
			} else {
				$data_ins+= array('CREATEDDATE' => datenow(),
				'CREATEDBY' => session()->get('idp'),
				'STATUSID' => 1);
				// print_r($data_ins);
				// exit();
				$builder = $this->db->table('employees');
				$builder->insert($data_ins);
				$last_id = $this->db->insertID();
				// $this->mapp->users_insert();
			}

			session()->setFlashdata('msg', 'save data success');
			if ($this->request->getPost('save')) {
				return redirect()->to('/hrdkepegawaian/datapegawai');
			} else {
				return redirect()->to('/hrdkepegawaian/datapegawai?mod=edit&id=' . enc_dec(1, $last_id));
			}
			
		}

	}

	public function users_del()
	{
		$id = enc_dec(2, $this->request->getPost('kode'));
		$this->mapp->users_del($id);
	}



	public function users_detail($id)
	{
		if ($id!=''): 
		$output ='';
		/*$output.='Hello '.$id;*/
		$q = $this->mapp->users_select($id);
		$row = $q->getResultArray();
		foreach ($q->getResultArray() as $row);
		$gelar_depan =  ($row['GELAR_DEPAN']!='') ? $row['GELAR_DEPAN'].' ' : '';
		$gelar_belakang = ($row['GELAR_BELAKANG']!='') ? ' '.$row['GELAR_BELAKANG'] : '';		
		$nama_lengkap = $gelar_depan.strtoupper($row['FIRSTNAME']).' '.strtoupper($row['LASTNAME']).$gelar_belakang;
		if (trim($row['PHOTO'])!='') {
			$photo_profile ='<img style="width:70%" src="'.UPLOAD_URL.'images/photo_profile/'.$row['PHOTO'].'" class="img-rounded img-fluid img-thumbnail" alt="'.$nama_lengkap.'">'; 
			}  else {
			$photo_profile = '<img style="width:70%" src="'.UPLOAD_URL.'images/photo_profile/profile_avatar.jpg" class="img-rounded img-fluid img-thumbnail" alt="'.$nama_lengkap.'">'; 
			}	
			
			if (trim($row['TTD'])!='') {
			$ttd ='<img src="'.UPLOAD_URL.'images/ttd/'.$row['TTD'].'" class="img-fluid" alt="'.$nama_lengkap.'" style="width:60%">'; 
			}  else {
			$ttd = ''; 
			}	
			$qj = $this->mapp->qjobs($row['JOBID']);
			if (count($qj->getResult())>0) {
			$jobs = $qj->getRow()->JOBTITLE;
			} else {
			$jobs ='';
			}
			$qp = $this->mapp->qprofesi($row['PROFESI_ID']);
			if (count($qp->getResult())>0) {
			$profesi = $qp->getRow()->NAME;
			} else {
			$profesi ='';
			}
			$qdep = $this->mapp->qdep($row['DEPTID']);
			if (count($qdep->getResult())>0) {
			$dept = $qdep->getRow()->NAME;
			} else {
			$dept ='';
			} 

			$qkota = $this->mapp->qkota($row['CITYHOME']);
			if (count($qkota->getResult())>0) {
			$kota = $qkota->getRow()->NAMAKOTA;
			} else {
			$kota ='';
			}

			$qkec = $this->mapp->qkecamatan($row['KECAMATANHOME']);
			if (count($qkec->getResult())>0) {
			$kecamatan = $qkec->getRow()->NAMAKECAMATAN;
			} else {
			$kecamatan ='';
			}

			$qkota1 = $this->mapp->qkota($row['CITYDOMISILI']);
			if (count($qkota1->getResult())>0) {
			$kota1 = $qkota1->getRow()->NAMAKOTA;
			} else {
			$kota1 ='';
			}

			$qkec1 = $this->mapp->qkecamatan($row['KECAMATANDOMISILI']);
			if (count($qkec1->getResult())>0) {
			$kecamatan1 = $qkec1->getRow()->NAMAKECAMATAN;
			} else {
			$kecamatan1 ='';
			}
			$tgl_lahir = (trim($row['BIRTH_DATE'])=='')?'':dateformatindo($row['BIRTH_DATE'],71);
		$output .='<secton class="content">
			<div class="row match-height">
				<div class="col-3 col-md-3 text-center">
					'.$photo_profile.' <br><br>
					<strong>'.$nama_lengkap.'</strong> <br>
					('.$row['NIK_ASLI'].')<br>
						'.$ttd.'
				</div>
				<div class="col-9 col-md-9">
					<div class="row match-height border-bottom">
						<div class="col-3 col-md-3 text-bold">Nama Panggilan</div>
						<div class="col-9 col-md-9">'.$row['NAMA_PANGGILAN'].'</div>
					</div>
					<div class="row match-height border-bottom pt-2">
						<div class="col-3 col-md-3 text-bold">Jenis Kelamin</div>
						<div class="col-9 col-md-9">'.get_jenis_kelamin($row['GENDER']).'</div>
					</div>
					<div class="row match-height border-bottom pt-2">
						<div class="col-3 col-md-3 text-bold">Tempat, Tgl Lahir</div>
						<div class="col-9 col-md-9">'.$row['BIRTH_PLACE'].', '.$tgl_lahir.'</div>
					</div>
					<div class="row match-height border-bottom pt-2">
						<div class="col-3 col-md-3 text-bold">No. NIK / KTP</div>
						<div class="col-9 col-md-9">'.$row['NO_IDENTITAS'].'</div>
					</div>
					<div class="row match-height border-bottom pt-2">
						<div class="col-3 col-md-3 text-bold">Alamat</div>
						<div class="col-9 col-md-9">'.$row['ADDRESSHOME'].' '.$kecamatan.' '.$kota.'</div>
					</div>
					<div class="row match-height border-bottom pt-2">
						<div class="col-3 col-md-3 text-bold">Alamat Domisili</div>
						<div class="col-9 col-md-9">'.$row['ADDRESSDOMISILI'].' '.$kecamatan1.' '.$kota1.'</div>
					</div>
					<div class="row match-height border-bottom pt-2">
						<div class="col-3 col-md-3 text-bold">Telp Rumah / No HP</div>
						<div class="col-9 col-md-9">'.$row['PHONEHOME'].' / '.$row['PHONEMOBILE'].'</div>
					</div>
					<div class="row match-height border-bottom pt-2">
						<div class="col-3 col-md-3 text-bold">Golongan Darah</div>
						<div class="col-9 col-md-9">'.$row['BLOOD_TYPE'].'</div>
					</div>
					<div class="row match-height border-bottom pt-2">
						<div class="col-3 col-md-3 text-bold">Profesi</div>
						<div class="col-9 col-md-9">'.$profesi.'</div>
					</div>
					
					<div class="row match-height border-bottom pt-2">
						<div class="col-3 col-md-3 text-bold">Departemen</div>
						<div class="col-9 col-md-9">'.$dept.'</div>
					</div>
					<div class="row match-height border-bottom pt-2">
						<div class="col-3 col-md-3 text-bold">Pekerjaan</div>
						<div class="col-9 col-md-9">'.$jobs.'</div>
					</div>
					
				</div>
			</div>
		</section>';
		echo $output;
		endif;
	}

	public function personal($id='') {
		$data = [];
		// if (trim($id)!='') {
		// 	$data['id'] =$id;
		// } else {
		// 	$data['id'] ='';
		// }
		$data['id'] =$id;
	return view($this->vfolder .'forms/inc_personal', $data);

	}

	public function kontrak_pegawai($id='') {
		$data = [];
		$data['idemp'] =$id;
	
	return view($this->vfolder .'forms/inc_kontrak', $data);

	}

	public function input_kontrak($idemp='') {
		$data = [];
		$data['idemp'] = enc_dec(2,$this->request->getGet('idemp'));
	return view($this->vfolder .'forms/form_kontrak', $data);

	}

	public function kontrak_save() {
		if ($this->request->getPost('save')) {
			$id = trim($this->request->getPost('txtID'));
			if ($id=='') {
				$this->mapp->kontrakpegawai_insert($id);
			} else {
				$this->mapp->kontrakpegawai_upd($id);
			}
			
		}
	}

	public function kontrak_del()
	{
		$id = enc_dec(2, $this->request->getPost('kode'));
		$this->mapp->kontrakpegawai_del($id);
	}


	public function riwayat_jabatan($id='') {
		$data = [];
		$data['idemp'] =$id;
	return view($this->vfolder .'forms/inc_jabatan', $data);
	}
	public function input_jabatan() {
		$data = [];
		$data['idemp'] = enc_dec(2,$this->request->getGet('idemp'));

	return view($this->vfolder .'forms/form_jabatan', $data);
	}

	public function jabatan_save()
	{
		if ($this->request->getPost('save')) {
			$id = trim($this->request->getPost('txtID'));
			$this->mapp->jabatanpegawai_insert($id);
		}
	}

	public function jabatan_del()
	{
		$id = enc_dec(2, $this->request->getPost('kode'));
		$this->mapp->jabatanpegawai_del($id);
	}

	public function izin_profesi($id='') {
		$data = [];
		$data['idemp'] =$id;
		return view('hrd/forms/inc_izin_profesi', $data);
	}

	public function input_izinprofesi() {
		$data = [];
		$data['idemp'] = enc_dec(2,$this->request->getGet('idemp'));
	return view($this->vfolder .'forms/form_izin_profesi', $data);
	}

	public function izinprofesi_save()
	{
		if ($this->request->getPost('save')) {
			$id = trim($this->request->getPost('txtID'));
			if ($id=='') {
				$this->mapp->izinprofesipegawai_insert($id);
			} else {
				$this->mapp->izinprofesipegawai_upd($id);
			}
		
		}
	}

	public function izinprofesi_del()
	{
		$id = enc_dec(2, $this->request->getPost('kode'));
		$this->mapp->izinprofesipegawai_del($id);
	}

	public function riwayat_pendidikan($id='') {
		$data = [];
		$data['idemp'] =$id;
	return view($this->vfolder .'forms/inc_riwayat_pendidikan', $data);

	}

	public function input_pendidikan() {
		$data = [];
		$data['idemp'] = enc_dec(2, $this->request->getGet('idemp'));
		
	return view($this->vfolder .'forms/form_pendidikan', $data);
	}

	public function pendidikan_save() {
		if ($this->request->getPost('save')) {
			$id = trim($this->request->getPost('txtID'));
			if ($id=='') {
				$this->mapp->pendidikanpegawai_insert($id);
			} else {
				$this->mapp->pendidikanpegawai_upd($id);
			}
			
		}
	}

	public function pendidikan_del()
	{
		$id = enc_dec(2, $this->request->getPost('kode'));
		$this->mapp->pendidikanpegawai_del($id);
	}


	public function riwayat_pekerjaan($id='') {
		$data = [];
		$data['idemp'] =$id;
	return view($this->vfolder .'forms/inc_riwayat_pekerjaan', $data);

	}

	public function input_pekerjaan() {
		$data = [];
		$data['idemp'] = enc_dec(2, $this->request->getGet('idemp'));
	return view($this->vfolder .'forms/form_pekerjaan', $data);
	}

	public function pekerjaan_save() {
		if ($this->request->getPost('save')) {
			$id = trim($this->request->getPost('txtID'));
			$this->mapp->pekerjaanpegawai_insert($id);
			
		}
	}

	public function pekerjaan_del()
	{
		$id = enc_dec(2, $this->request->getPost('kode'));
		$this->mapp->pekerjaanpegawai_del($id);
	}

	public function diklat($id='') {
		$data = [];
		$data['idemp'] = $id;
	return view($this->vfolder .'forms/inc_diklat', $data);

	}

	public function input_diklat() {
		$data = [];
		$data['idemp'] = enc_dec(2, $this->request->getGet('idemp'));
		return view('hrd/forms/form_diklat', $data);
	}

	public function diklat_save()
	{
		if ($this->request->getPost('save')) {
			$id = trim($this->request->getPost('txtID'));
			if ($id=='') {
				$this->mapp->diklatpegawai_insert($id);
			} else {
				$this->mapp->diklatpegawai_upd($id);
			}
		}
	}

	public function diklat_del()
	{
		$id = enc_dec(2, $this->request->getPost('kode'));
		$this->mapp->diklatpegawai_del($id);
	}

	//e: data pegawai

	//s: manage departments
	public function departments()
	{
		$menuid = 10;
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		if (!$this->mapp->have_menu_access(session()->get('levelid'), $menuid)) {
			return redirect()->to(base_url('warning/alert/2'));
		}

		$data['content_title'] = 'Departemen';
		$data['menunav'] =  $this->lapp->menu_navigation(363);
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['add_js'] = '';
		$data['add_js'] .= '  $(\'.tree, .tree1\').treegrid({
			\'initialState\': \'collapsed\',
			expanderExpandedClass: \'fa fa-minus-square\',
			expanderCollapsedClass: \'fa fa-plus-square\'
			});';
			$data['add_js'] .= ' 
			$(\'button#btnexp\').click(function() {
			$(\'.tree1\').treegrid(\'expandAll\');
			});
			$(\'button#btncol\').click(function() {
			$(\'.tree1\').treegrid(\'collapseAll\');
			});
			
			$(\'.tree1\').treegrid({
			\'initialState\': \'expanded\',
			expanderExpandedClass: \'fa fa-minus-square\',
			expanderCollapsedClass: \'fa fa-plus-square\'
			});';
			$data['add_js'] .= '$(\'.tree td\').on(\'click\', \'#menuselect\', function () {
			var kode 	= jQuery(this).attr(\'kode\');
				var menuname 	= jQuery(this).attr(\'name\');
				getParent(kode,menuname);
				});';
			$data['add_js'] .= '$(\'#myform\').validate();
			jQuery(\'.tree1 td\').on(\'click\', \'#btndel\', function () {
			if(confirm(\'Do You Want to Delete This Data?\')){
				var kode 	= jQuery(this).attr(\'kode1\');
			jQuery.post(\'' . base_url('hrdkepegawaian/dep_del') . '\',{kode:kode},function(){
				/*alert(\'delete sukses\');*/
				window.location="' . base_url('hrdkepegawaian/departments') . '";
			});
			} 
			});
		
		';
		return view('master/departments_view', $data);
	}

	public function dep_save()
	{
		if ($this->request->getPost('save')) {
			$id = trim($this->request->getPost('txtID'));
			if ($id != '') {
				$this->mapp->dep_upd($id);
			} else {
				$this->mapp->dep_insert();
			}
			session()->setFlashdata('msg', 'save data success');
			return redirect()->to('/hrdkepegawaian/departments');
		}
	}

	public function dep_del()
	{
		$id = enc_dec(2, $this->request->getPost('kode'));
		$this->mapp->dep_del($id);
	}
	//e : departemens

	//s: manage jobs
	public function jobsdescription()
	{
		$menuid = 11;
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		if (!$this->mapp->have_menu_access(session()->get('levelid'), $menuid)) {
			return redirect()->to(base_url('warning/alert/2'));
		}

		$data['content_title'] = 'Jobs Description';
		$data['menunav'] =  $this->lapp->menu_navigation(363);
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['add_js'] = '';
		$data['add_js'] .= $this->lapp->js_dt_set('hrdkepegawaian/jobs_getdata', 2);
		$data['add_js'] .= $this->lapp->js_dt_del(base_url('hrdkepegawaian/jobs_del'));
		$data['add_js'] .= $this->lapp->js_post_validasi(base_url('hrdkepegawaian/jobs_save'));
		return view('master/jobs_view', $data);
	}

	public function jobs_getdata()
	{
		$this->mdt = new Mdt();
		$tbl = "jobs";
		$column_order = ['ID', 'NAME', 'JOBTITLE'];
		$column_search = ['NAME', 'JOBTITLE'];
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
				$row[2] = $arow->JOBTITLE;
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

	public function jobs_save()
	{
		if ($this->request->getPost('save')) {
			$id = trim($this->request->getPost('txtID'));
			if ($id != '') {
				$this->mapp->jobs_upd($id);
			} else {
				$this->mapp->jobs_insert();
			}
			
		}
	}

	public function jobs_del()
	{
		$id = enc_dec(2, $this->request->getPost('kode'));
		$this->mapp->jobs_del($id);
	}
	//e : jobs

	//s: manage ketenagaan
	public function tng_pegawai()
	{
		$menuid = 491;
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		if (!$this->mapp->have_menu_access(session()->get('levelid'), $menuid)) {
			return redirect()->to(base_url('warning/alert/2'));
		}

		$data['content_title'] = 'Ketenagaan';
		$data['menunav'] =  $this->lapp->menu_navigation(363);
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['add_js'] = '';
		$data['add_js'] .= $this->lapp->js_dt_set('hrdkepegawaian/tng_pegawai_getdata', 2);
		$data['add_js'] .= $this->lapp->js_dt_del(base_url('hrdkepegawaian/tng_pegawai_del'));
		$data['add_js'] .= $this->lapp->js_post_validasi(base_url('hrdkepegawaian/tng_pegawai_save'));
	return view($this->vfolder .'ketenagaan_view', $data);
	}

	public function tng_pegawai_getdata()
	{
		$this->mdt = new Mdt();
		$tbl = "m_ketenagaan";
		$column_order = ['ID', 'KETERANGAN', 'JENIS'];
		$column_search = ['KETERANGAN', 'JENIS'];
		$order = ['KETERANGAN' => 'asc'];
		$addwhere = ['STATUSID' => '1'];
		if ($this->request->getPost()) {
			$lists = $this->mdt->get_dt($tbl, $column_search, $column_order, $order, $addwhere);
			$data = [];
			$no = $this->request->getPost("start");
			foreach ($lists as $arow) {
				$no++;
				$row = [];
				$row[0] = $no;
				$row[1] = $arow->KETERANGAN;
				$row[2] = $arow->JENIS;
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

	public function tng_pegawai_save()
	{
		if ($this->request->getPost('save')) {
			$id = trim($this->request->getPost('txtID'));
			if ($id != '') {
				$this->mapp->ketenagaan_upd($id);
			} else {
				$this->mapp->ketenagaan_insert();
			}
			
		}
	}

	public function tng_pegawai_del()
	{
		$id = enc_dec(2, $this->request->getPost('kode'));
		$this->mapp->ketenagaan_del($id);
	}
	//e : ketenagaan

	//s: manage kualifikasi pendidikan
	public function kualifikasi_pendidikan()
	{
		$menuid = 490;
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		if (!$this->mapp->have_menu_access(session()->get('levelid'), $menuid)) {
			return redirect()->to(base_url('warning/alert/2'));
		}

		$data['content_title'] = 'Kualifikasi Pendidikan';
		$data['menunav'] =  $this->lapp->menu_navigation(363);
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['add_js'] = '';
		$data['add_js'] .= $this->lapp->js_dt_set('hrdkepegawaian/kualifikasi_pendidikan_getdata', 4);
		$data['add_js'] .= $this->lapp->js_dt_del(base_url('hrdkepegawaian/kualifikasi_pendidikan_del'));
		$data['add_js'] .= $this->lapp->js_post_validasi(base_url('hrdkepegawaian/kualifikasi_pendidikan_save'));
	return view($this->vfolder .'kualifikasi_pendidikan_view', $data);
	}

	public function kualifikasi_pendidikan_getdata()
	{
		$this->mdt = new Mdt();
		$tbl = "m_kualifikasi_pendidikan a";
		$select_field = 'a.*,b.KETERANGAN';
		$tbl_join = 'm_ketenagaan b';
		$join_on = 'b.ID = a.IDKETENAGAAN';
		$column_order = ['a.ID', 'a.NAME', 'a.IDKETENAGAAN','a.KUALIFIKASI_RL','a.DR_SPESIALIS'];
		$column_search = ['a.NAME', 'a.IDKETENAGAAN','a.KUALIFIKASI_RL','a.DR_SPESIALIS'];
		$order = ['a.NAME' => 'asc'];
		$addwhere = ['a.STATUSID' => '1'];
		if ($this->request->getPost()) {
			$lists = $this->mdt->get_dt_join2($tbl,$select_field,$tbl_join,$join_on,$column_search,$column_order,$order,$addwhere);
			$data = [];
			$no = $this->request->getPost("start");
			foreach ($lists as $arow) {
				$no++;
				$row = [];
				$row[0] = $no;
				$row[1] = $arow->NAME;
				$row[2] = $arow->KETERANGAN;
				$row[3] = $arow->KUALIFIKASI_RL;
				$row[4] = yesno_1($arow->DR_SPESIALIS);
				$btn_act = '<a href="?mod=edit&id=' . enc_dec(1, $arow->ID) . '" id="btnedit" class="btn btn-info btn-xs"><i class="fa fa-edit"></i></a> 
					<a href="#" id="btndel" kode="' . enc_dec(1, $arow->ID) . '" class="btn btn-danger btn-xs"><i class="fa fa-times"></i></a> ';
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

	public function kualifikasi_pendidikan_save()
	{
		if ($this->request->getPost('save')) {
			$id = trim($this->request->getPost('txtID'));
			if ($id != '') {
				$this->mapp->kualifikasi_pendidikan_upd($id);
			} else {
				$this->mapp->kualifikasi_pendidikan_insert();
			}
			
		}
	}

	public function kualifikasi_pendidikan_del()
	{
		$id = enc_dec(2, $this->request->getPost('kode'));
		$this->mapp->kualifikasi_pendidikan_del($id);
	}
		//e : ketenagaan

		
	//s: photo cam pegawai
	public function cam_pegawai() {
		$data = [];
		return view($this->vfolder .'cam_pegawai_view',$data);
	}

	public function save_photo_pegawai() {

		if ($this->request->getPost('simpan')) {
			$id= trim($this->request->getPost('id_pegawai'));
			if (trim($this->request->getPost('image')) !== '') {
				$folderPath = UPLOAD_PATH."images/photo_profile/";
				$image_parts = explode(";base64,", trim($this->request->getPost('image')));
				$image_type_aux = explode("image/", $image_parts[0]);
				$image_type = $image_type_aux[1];
				$image_base64 = base64_decode($image_parts[1]);
				$file = $folderPath . 'p_'.$id.'.'. $image_type;
				@file_put_contents($file, $image_base64);
				$file_photo = 'p_'. $id .'.'. $image_type;
			
				
				$data_upd = [
					'PHOTO' => $file_photo
				];
				$this->db->table('employees')->update($data_upd, ['ID' => $id]);
				
				header('Content-Type: application/json');
				echo json_encode([
					'status' => 'success',
					'message' => 'Simpan Data Sukses'
				]);
			}	else {
				header('Content-Type: application/json');
				echo json_encode([
					'status' => 'error',
					'message' => 'Gagal Simpan Data'
				]);
			}
		}
	}	
	//e: photo cam pegawai

	//s: tandatangan dan paraf
	public function save_tandatangan() {
		if ($this->request->getPost('save')) {
			$file = "";
			$id= trim($this->request->getPost('id_pegawai'));
			$ttd_lama = trim($this->request->getPost('ttd_lama'));
			$ttd_baru = trim($this->request->getPost('ttd_baru'));
			if (trim($this->request->getPost('ttd_baru')) !== '') {
				$folderPath = UPLOAD_PATH."images/ttd/";
				$image_parts = explode(";base64,", trim($this->request->getPost('ttd_baru')));
				$image_type_aux = explode("image/", $image_parts[0]);
			
				$image_type = $image_type_aux[1];
			
				$image_base64 = base64_decode($image_parts[1]);
			
				$file = $folderPath . "ttd_" . $id . '.' . $image_type;
				@file_put_contents($file, $image_base64);
	
				$file_ttd = "ttd_" . $id . '.' . $image_type;
			} else {
				$file_ttd = $ttd_lama;
			}
			
			$data_upd = [
				'TTD' => $file_ttd
			];
			$this->db->table('employees')->update($data_upd, ['ID' => $id]);
			$new_ttd_content = '<img src="'.UPLOAD_URL.'images/ttd/'.$file_ttd.'" class="img-fluid" alt="Tanda tangan pegawai '.$id.'" style="width:40%">';
			header('Content-Type: application/json');
			echo json_encode([
				'status' => 'success',
				'message' => $new_ttd_content
			]);
		}	else {
			header('Content-Type: application/json');
			echo json_encode([
				'status' => 'error',
				'message' => 'Gagal Simpan Data'
			]);
		}
		
	}

	public function save_paraf() {
		if ($this->request->getPost('save')) {
			$file = "";
			$id= trim($this->request->getPost('id_pegawai'));
			$ttd_lama = trim($this->request->getPost('ttd_lama'));
			$ttd_baru = trim($this->request->getPost('ttd_baru'));
			if (trim($this->request->getPost('ttd_baru')) !== '') {
				$folderPath = UPLOAD_PATH."images/paraf/";
				$image_parts = explode(";base64,", trim($this->request->getPost('ttd_baru')));
				$image_type_aux = explode("image/", $image_parts[0]);
			
				$image_type = $image_type_aux[1];
			
				$image_base64 = base64_decode($image_parts[1]);
			
				$file = $folderPath . "paraf_" . $id . '.' . $image_type;
				@file_put_contents($file, $image_base64);
	
				$file_ttd = "paraf_" . $id . '.' . $image_type;
			} else {
				$file_ttd = $ttd_lama;
			}
			
			$data_upd = [
				'PARAF' => $file_ttd
			];
			$this->db->table('employees')->update($data_upd, ['ID' => $id]);
			$new_ttd_content = '<img src="'.UPLOAD_URL.'images/paraf/'.$file_ttd.'" class="img-fluid" alt="Paraf pegawai '.$id.'" style="width:40%">';
			header('Content-Type: application/json');
			echo json_encode([
				'status' => 'success',
				'message' => $new_ttd_content
			]);
		}	else {
			header('Content-Type: application/json');
			echo json_encode([
				'status' => 'error',
				'message' => 'Gagal Simpan Data'
			]);
		}
	}

	//e:tandatangan dan paraf

	
  

	
}
