<?php
/* controller for Manage by irfani@gmail.com on 30 Mar 2023*/

namespace App\Controllers;

use App\Models\Mdt;
use App\Libraries\Tree;

class Manage extends SimrsController
{
	protected $db;
	public function __construct()
	{
		$this->db = db_connect();
		$this->mdt = new Mdt();
	}

	public function index()
	{
		return redirect()->to('/manage/users');
		exit();
	}

	//s: manage users
	public function users()
	{
		$menuid = 5;
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		if (!$this->mapp->have_menu_access(session()->get('levelid'), $menuid)) {
			return redirect()->to(base_url('warning/alert/2'));
		}

		$data['content_title'] = 'Pengguna SIMRS';
		$data['menunav'] =  $this->lapp->menu_navigation(1);
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['add_js'] = '';
		$data['add_js'] .= '$(\'#myform1\').validate({
			onkeyup:false,
		 rules: {';
		if (!$this->request->getGet('mod')) :
			$data['add_js'] .= 'txtnik: {
			required:true,
			minlength:6,
			maxlength:100,
		   remote: { url:"' . base_url('manage/user_check') . '"}
		  },';
		endif;
		$data['add_js'] .= 'txtpassword: {
				required: true,
				minlength: 6,
				maxlength:20
				},
		  txtrepassword: {
				required: true,
				equalTo: "#txtpassword"
			}		
			}, //end rules

		messages: {
			txtnik: {
				required:" Username required",
				minlength:" Min 6 char",
				maxlength:" Max 50 char",
				remote: "Username Already Exist"
			},
			txtpassword: {
				required: " Password required",
				minlength: " Min 6 char",
				maxlength: "Max 20 char"
			},
			txtrepassword: {
				required: " Retype Password Required",
				equalTo: " Password dan Retype password must same"
			}	
		},
		submitHandler: function(form) { 
			var $this = $(\'input#save\');
			$this.button(\'loading\');
			$.ajax({
				url: \'' . base_url('manage/users_save') . '\',
				type: \'POST\',
				data: $(\'form\').serialize(),
				success:function(response) {
				var res = response;
				$(\'#hasilsimpan\').html(res).fadeIn();
				$(\'#hasilsimpan\').html(res).fadeOut(4000);
				$this.button(\'reset\');
				otable.ajax.reload(); 
			},
				error: function() { alert(\'Failed to Save\'); }
			})
			return false;
			}
		});';
		$data['add_js'] .= $this->lapp->js_dt_set('manage/users_getdata', 6);
		$data['add_js'] .= $this->lapp->js_dt_del(base_url('manage/users_del'));

		
		return view('manage/users_view', $data);
	}

	public function user_check()
	{
		$nik = trim($this->request->getGet('txtnik'));
		$q = $this->db->query("select NIK from employees where NIK='" . $nik . "' limit 1");
		if (count($q->getResult()) > 0) {
			$r = $q->getResult('array');
			$nik = $r[0]['NIK'];
			$valid = 'false';
		} else {
			$valid = 'true';
		}
		echo $valid;
	}

	public function users_getdata()
	{
		$this->mdt = new Mdt();
		$tbl = "employees a";
		$column_order = ['a.ID', 'a.FIRSTNAME', 'a.LASTNAME', 'a.NIK', 'b.NAME', 'c.NAME', 'd.NAME', 'e.NAME'];
		$column_search = ['a.FIRSTNAME', 'a.LASTNAME', 'a.NIK', 'b.NAME', 'c.NAME', 'd.NAME', 'e.NAME'];
		$order = ['a.FIRSTNAME' => 'asc'];
		$addwhere = ['a.ID != '=>1,'a.STATUSID' => '1'];
		if ($this->request->getPost()) {
			$lists = $this->mdt->get_dt_emp($tbl, $column_search, $column_order, $order, $addwhere);
			$data = [];
			$no = $this->request->getPost("start");
			foreach ($lists as $arow) {
				$no++;
				$btn_act1 = $btn_act = '';
				$row = [];
				$row[0] = $no;
				$row[1] = $arow->FIRSTNAME . ' ' . $arow->LASTNAME;
				$row[2] = $arow->NIK;
				$row[3] = $arow->groupname;
				$row[4] = $arow->profesi;
				$row[5] = $arow->depname;
				if ($arow->STATUSID==1 && $arow->NIK!='') {
					$btn_status =	'<span class="badge badge-success">Aktif</span>';
					//$btn_act1 = ' <a href="#" id="btndel" kode="' . enc_dec(1, $arow->ID) . '" class="btn btn-danger btn-xs"  data-toggle="tooltip" title="Non Aktifkan"><i class="fa fa-times"></i></a>';
				} else {
					$btn_status = '<span class="badge badge-secondary">Tidak Aktif</span>';
					//$btn_act1 = ' <a href="#" id="btnaktif" kode="' . enc_dec(1, $arow->ID) . '" class="btn btn-success btn-xs"  data-toggle="tooltip" title="Aktifkan"><i class="fa fa-check"></i></a>'; 
				}
				$row[6] = $btn_status;
				if ($arow->ID!=1) {
					if ($arow->STATUSID==1 && $arow->NIK!='') {
						$btn_act .= ' <a href="' . base_url() . 'login/logas/' . enc_dec(1, $arow->ID) . '" id="btnlogas" class="btn btn-dark btn-xs" data-toggle="tooltip" title="Login As"><i class="fa fa-sign-in-alt"></i></a>  ';
					} 
					$btn_act .= '
				 
				  <a href="?mod=edit&id=' . enc_dec(1, $arow->ID) . '" id="btnedit" class="btn btn-info btn-xs"  data-toggle="tooltip" title="Edit"><i class="fa fa-edit"></i></a> 
				  '.$btn_act1;
				}  else {
					$btn_act='';
					
				}
				
				$row[7] = $btn_act;
				$data[] = $row;
			}
			$output = [
				"draw" => $this->request->getPost('draw'),
				"recordsTotal" => $this->mdt->count_all_emp($tbl, $addwhere),
				"recordsFiltered" => $this->mdt->count_filtered_emp($tbl, $column_search, $column_order, $order, $addwhere),
				"data" => $data
			];
			echo json_encode($output);
		}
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

	public function dep_treeview($addwhere, $coldb = '')
	{
		$config['ul_class'] = 'treeview';
		$config['table'] = 'departments';
		$tree = new Tree($config);
		$output = '';
		$options = '';
		$output .= '<select name="seldep" id="seldep" class="required select2-size-sm form-control form-control-sm" style="width:100%;" title="[Pilih Departemen]">';
		$output .= '<option value="">[Pilih Departemen] </option>';

		$get_options = $tree->dep_getTree($addwhere, 0, 0);
		if (count((array)$get_options) > 0) {
			foreach ($get_options as $key => $value) {
				$sel = ($key == $coldb) ? ' selected' : '';
				$options .= "<option value=\"$key\"" . $sel . ">$value</option>";
			}
		}
		$output .= $options;
		$output .= '</select>';
		return $output;
	}


	public function users_save()
	{
		if ($this->request->getPost('save')) {
			$id = trim($this->request->getPost('txtID'));
			
			$this->mapp->username_upd($id);  
			
			echo pesan_sukses();
		}

	}

	public function users_del()
	{
		$id = enc_dec(2, $this->request->getPost('kode'));
		$this->mapp->users_del($id);
	}
	public function users_aktif()
	{
		$id = enc_dec(2, $this->request->getPost('kode'));
		$this->mapp->users_aktif($id);
	}
	//e : users

	//s: manage groups
	public function groups()
	{
		$menuid = 6;
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		if (!$this->mapp->have_menu_access(session()->get('levelid'), $menuid)) {
			return redirect()->to(base_url('warning/alert/2'));
		}

		$data['content_title'] = 'User Groups';
		$data['menunav'] =  $this->lapp->menu_navigation(1);
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['add_js'] = '';
		$data['add_js'] .= $this->lapp->js_dt_set('manage/groups_getdata', 1);
		$data['add_js'] .= $this->lapp->js_dt_del(base_url('manage/groups_del'));
		$data['add_js'] .= $this->lapp->js_post_validasi(base_url('manage/groups_save'));
		return view('manage/groups_view', $data);
	}

	
	public function groups_getdata()
	{
		$this->mdt = new Mdt();
		$tbl = "user_level";
		$column_order = ['ID', 'NAME'];
		$column_search = ['NAME'];
		$order = ['NAME' => 'asc'];
		$addwhere = ['STATUSID' => '1'];
		//if ($this->request->getMethod(true) == 'POST') {
			$lists = $this->mdt->get_dt($tbl, $column_search, $column_order, $order, $addwhere);
			$data = [];
			$no = $this->request->getPost("start");
			foreach ($lists as $arow) {
				$no++;
				$row = [];
				$row[0] = $no;
				$row[1] = $arow->NAME;
				$btn_act = '<a href="' . base_url('manage/groups_access/' . $arow->ID . '') . '" id="btnaccess" class="btn btn-success btn-xs" title="Set Akses"><i class="fa fa-shield-alt"></i></a>
				<a href="?mod=edit&id=' . enc_dec(1, $arow->ID) . '" id="btnedit" class="btn btn-info btn-xs"><i class="fa fa-edit"></i></a> 
				 <a href="#" id="btndel" kode="' . enc_dec(1, $arow->ID) . '" class="btn btn-danger btn-xs"><i class="fa fa-times"></i></a> ';
				if ($arow->ID != '1') {
					$row[2] = $btn_act;
				} else {
					$row[2] = '';
				}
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

	public function groups_save()
	{
		if ($this->request->getPost('save')) {
			$id = trim($this->request->getPost('txtID'));
			if ($id != '') {
				$this->mapp->groups_upd($id);
			} else {
				$this->mapp->groups_insert();
			}
			//echo pesan_sukses();
		}
	}

	public function groups_del()
	{
		$id = enc_dec(2, $this->request->getPost('kode'));
		$this->mapp->groups_del($id);
	}

	public function groups_access($id)
	{
		$menuid = 6;
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		if (!$this->mapp->have_menu_access(session()->get('levelid'), $menuid)) {
			return redirect()->to(base_url('warning/alert/2'));
		}

		$data['content_title'] = 'Group : Akses Menu';
		$data['menunav'] =  $this->lapp->menu_navigation(1);
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['main_content'] = $this->groups_access_content($id);
		
		$data['add_js'] = ' 
		 $(\'button#btnexp\').click(function() {
		$(\'.tree\').treegrid(\'expandAll\');
		 });
		 $(\'button#btncol\').click(function() {
		$(\'.tree\').treegrid(\'collapseAll\');
		 });
		
		$(\'.tree\').treegrid({
          \'initialState\': \'collapsed\',
		  expanderExpandedClass: \'fa fa-minus-square\',
         expanderCollapsedClass: \'fa fa-plus-square\'
        });';
		return view('manage/group_access_view', $data);
	}

	public function groups_access_content($id)
	{
		$output = '';
		$img = '';
		$qg = $this->mapp->qgroups($id);
		$rg = $qg->getResult('array');

		$output .= ' <div class="box-title">Set Menu Untuk Grup ' . $rg[0]['NAME'] . '</div>
                                <!-- form start -->
								<p><button class="btn btn-success btn-sm" name="btnexp" id="btnexp">Expand</button> <button class="btn btn-success btn-sm" name="btncol" id="btncol">Collapse</button></p>
                 <form method="post" name="myform" id="myform" action="' . base_url('manage/groups_access_save') . '">
                    <table class="table tree">
               		<tr>
                    <td><i class="fa fa-desktop"></i> Root</td><td></td>
               		 </tr>';
		$qmenu = $this->mapp->selectMenuAll();
		$i = 1;
		$addtree = '';
		foreach ($qmenu->getResult('array') as $row) {
			if ($row['PARENTID'] != 0) {
				$addtree = ' treegrid-parent-' . $row['PARENTID'] . '';
			} else {
				$addtree = '';
			}

			$output .= '<tr class="treegrid-' . $row['MENUID'] . '' . $addtree . '">
                    <td>' . $row['NAME'] . '</td>
					<td>';

			$qcekdata = $this->mapp->cekAccess($id, 1);

			if ($this->isExist($qcekdata, $row['MENUID'])) {
				$img = '<a href="' . base_url('manage/qmenuaccess/' . $id . '/' . $row['MENUID'] . '') . '" id="btnedit" class="btn btn-success btn-sm" title="Set Akses"><i class="fa fa-check-circle"></i></a> ';
				$sel = 'checked';
			} else {
				$img = '<a href="' . base_url('manage/qmenuaccess/' . $id . '/' . $row['MENUID'] . '') . '" id="btnedit" class="btn btn-danger btn-sm" title="Set Akses"><i class="fa  fa-times-circle"></i></a>';
				$sel = '';
			}

			$output .= $img . '  &nbsp; &nbsp; <input type="checkbox" name="selcek[]" id="selcek" value="' . $row['MENUID'] . '"' . $sel . '>';
			$output .= '</td>
                </tr>';
			$i++;
		}
		$output .= '</table> 
            With Selected : <input type="hidden" name="txtID" value="' . $id . '"><input type="submit" class="btn btn-primary btn-md" value="Simpan" name="save" id="save"></form>	';
		return $output;
	}

	public function isExist($data, $idaccess)
	{
		$var = false;
		foreach ($data->getResult('array') as $row) {
			if ($row['MENUID'] == $idaccess) {
				$var = true;
				break;
			}
		}
		return $var;
	}

	public function qmenuaccess($idgroup, $idaccess)
	{
		$this->mapp->insertAccessMenu($idgroup, $idaccess, 1);
		return redirect()->to('/manage/groups_access/' . $idgroup);
	}

	public function groups_access_save()
	{
		if ($this->request->getPost('save')) {
			$id_groups = trim($this->request->getPost('txtID'));
			$this->mapp->groups_access_insert($id_groups);
			session()->setFlashdata('msg', 'save data success');
			return redirect()->to('/manage/groups_access/' . $id_groups . '');
		}
	}
	//e : groups

	//s: manage menu
	public function menu()
	{
		$menuid = 7;
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		if (!$this->mapp->have_menu_access(session()->get('levelid'), $menuid)) {
			return redirect()->to(base_url('warning/alert/2'));
		}

		$data['content_title'] = 'Menu';
		$data['menunav'] =  $this->lapp->menu_navigation(1);
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		
		$data['add_js'] = '$(\'#myform\').validate();';
		$data['main_content'] = ''; //$this->menu_content();
		/*$data['add_js'] .= '  $(\'.tree, .tree1\').treegrid({
          \'initialState\': \'collapsed\',
		  expanderExpandedClass: \'fa fa-minus-square\',
         expanderCollapsedClass: \'fa fa-plus-square\'
        });
		$(\'button#btnexp\').click(function() {
			$(\'.tree1\').treegrid(\'expandAll\');
			 });
			 $(\'button#btncol\').click(function() {
			$(\'.tree1\').treegrid(\'collapseAll\');
			 });
		';

		$data['add_js'] .= '$(\'.tree td\').on(\'click\', \'#menuselect\', function () {
  		var kode 	= jQuery(this).attr(\'kode\');
   		var menuname 	= jQuery(this).attr(\'name\');
   		getParent(kode,menuname);
   		});';
		$data['add_js'] .= '$(\'#myform\').validate();
	 	jQuery(\'.tree1 td\').on(\'click\', \'#btndel\', function () {
	 	if(confirm(\'Do You Want to Delete This Data?\')){
       	var kode 	= jQuery(this).attr(\'kode1\');
		jQuery.post(\'' . base_url('manage/menu_del') . '\',{kode:kode},function(){
			//alert(\'delete sukses\');
			window.location="' . base_url('manage/menu') . '";
		});
	 	} 
		});
	  
	  '; */
		return view('manage/menu_view', $data);
	}

	/*public function menu_content()
	{
		$output = '';
		$judul = '';
		$qmenu = $this->mapp->selectMenuAll();
		$output .= ' <p><button class="btn btn-success btn-sm" name="btnexp" id="btnexp">Expand</button> 
		<button class="btn btn-success btn-sm" name="btncol" id="btncol">Collapse</button></p>
		<table class="table tree1">
				   <tr>
						<td><i class="fa fa-desktop"></i> Root</td><td></td><td></td><td></td>
					</tr>';
		foreach ($qmenu->getResult('array') as $row) {
			if ($row['PARENTID'] != 0) {
				$addtree = ' treegrid-parent-' . $row['PARENTID'] . '';
			} else {
				$addtree = '';
			}

			$output .= '<tr class="treegrid-' . $row['MENUID'] . '' . $addtree . '">
						<td>' . $row['NAME'] . '</td>
						<td>' . $row['SEQ'] . '</td>
						<td>' . $row['LINKPAGE'] . '</td>
						<td><a href="?mod=edit&id=' . $row['MENUID'] . '" id="btnedit" class="btn btn-success btn-xs" title="Edit Data"><i class="fa fa-edit"></i></a> 
						<a href="#" id="btndel" kode1="' . $row['MENUID'] . '" class="btn btn-danger btn-xs" title="Delete"><i class="fa  fa-times"></i></a></td></tr>';
		}
		$output .= '</table>	';

		return $output;
	}

	public function menu_save()
	{
		if ($this->request->getPost('save')) {
			try {
				$id = trim($this->request->getPost('txtID'));
				if ($id != '') {
					$this->mapp->menu_upd($id);
				} else {
					$this->mapp->menu_insert();
				}
				return $this->response->setJSON(['success' => true, 'message' => 'save data success']);
			} catch (\Exception $e) {
				return $this->response->setJSON(['success' => false, 'message' => $e->getMessage()]);
			}
		}
		return $this->response->setJSON(['success' => false, 'message' => 'Invalid request']);
	}

	public function menu_del()
	{
		$id = $this->request->getPost('kode');
		$this->mapp->menu_del($id);
	}*/

	public function parseJsonArray($jsonArray, $parentID = 0) {

		$return = array();
		foreach ($jsonArray as $subArray) {
		$returnSubSubArray = array();
		if (isset($subArray->children)) {
			$returnSubSubArray = $this->parseJsonArray($subArray->children, $subArray->id);
		}

		$return[] = array('id' => $subArray->id, 'parentID' => $parentID);
		$return = array_merge($return, $returnSubSubArray);
		}
		return $return;
	}

	public function frontendmenu_save() {
		if ($this->request->getPost('save')) {
			$id = trim($this->request->getPost('txtID'));
			if ($id != '') {
				$this->mapp->frontmenu_upd($id);
			} else {
				$this->mapp->frontmenu_insert();
			}
			session()->setFlashdata('msg', 'save data success');
			return redirect()->to('/manage/menu');
		}
	}
		
	public function frontendmenu_save1() {
		$data = json_decode($this->request->getVar('data'));
		$readbleArray = $this->parseJsonArray($data);
		$i=0;
		foreach($readbleArray as $row){
		  $i++;
			$this->db->query("update menu set PARENTID = '".$row['parentID']."', SEQ = '".$i."' where MENUID = '".$row['id']."' ");
		}
	}

	public function recursiveDelete($id) {
		$q = $this->db->query("select * from menu where PARENTID = '".$id."' ");
		if (count($q->getResult()) > 0) {
		   foreach($q->getResult('array') as $current) {
				$this->recursiveDelete(@$current['ID']);
		   }
		}
		$this->db->query("update menu set STATUSID=0 where MENUID='".$id."'");
	}

	public function frontendmenu_del(){ 
		$id = $this->request->getPost('id');
		$this->recursiveDelete($id);
		return redirect()->to('/manage/menu');
	}	
	public function menu_del()
	{
		$menuid = 7;
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return $this->response->setJSON(['success' => false, 'message' => 'Unauthorized']);
		}

		if (!$this->mapp->have_menu_access(session()->get('levelid'), $menuid)) {
			return $this->response->setJSON(['success' => false, 'message' => 'Access denied']);
		}

		$id = $this->request->getPost('kode');
		if ($id) {
			$this->recursiveDelete($id);
			return $this->response->setJSON(['success' => true, 'message' => 'Menu deleted']);
		}
		return $this->response->setJSON(['success' => false, 'message' => 'Invalid menu ID']);
	}
	//e : menu
	//s: menu JSON API for drag-drop
	public function menu_json()
	{
		$menuid = 7;
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return $this->response->setJSON(['success' => false, 'message' => 'Unauthorized']);
		}

		if (!$this->mapp->have_menu_access(session()->get('levelid'), $menuid)) {
			return $this->response->setJSON(['success' => false, 'message' => 'Access denied']);
		}

		$qmenu = $this->mapp->selectMenuAll();
		$menuItems = $qmenu->getResult('array');

		return $this->response->setJSON([
			'success' => true,
			'data' => $menuItems
		]);
	}

	public function menu_get($id)
	{
		$menuid = 7;
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return $this->response->setJSON(['success' => false, 'message' => 'Unauthorized']);
		}

		if (!$this->mapp->have_menu_access(session()->get('levelid'), $menuid)) {
			return $this->response->setJSON(['success' => false, 'message' => 'Access denied']);
		}

		$qmenu = $this->mapp->selectMenu($id);
		$menuItem = $qmenu->getResult('array');

		if ($menuItem) {
			return $this->response->setJSON(['success' => true, 'data' => $menuItem[0]]);
		} else {
			return $this->response->setJSON(['success' => false, 'message' => 'Menu not found']);
		}
	}

	public function menu_reorder()
	{
		$menuid = 7;
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return $this->response->setJSON(['success' => false, 'message' => 'Unauthorized']);
		}

		if (!$this->mapp->have_menu_access(session()->get('levelid'), $menuid)) {
			return $this->response->setJSON(['success' => false, 'message' => 'Access denied']);
		}

		$items = $this->request->getJSON(true)['items'] ?? $this->request->getPost('items');
		
		if (!$items || !is_array($items)) {
			return $this->response->setJSON(['success' => false, 'message' => 'Invalid data']);
		}

		// Update each item's parent and sequence
		foreach ($items as $item) {
			$id = $item['id'] ?? 0;
			$parentId = $item['parent_id'] ?? 0;
			$seq = $item['seq'] ?? 0;
			
			if ($id) {
				$builder = $this->db->table('menu');
				$builder->where('MENUID', $id);
				$builder->update([
					'PARENTID' => $parentId,
					'SEQ' => $seq,
					'MODDATE' => datenow(),
					'MODBY' => session()->get('idp')
				]);
				
				// Update lineage
				if ($parentId != 0) {
					$qparentlineage = $this->db->query("select LINEAGE from menu Where MENUID=" . $parentId);
					$rparentlineage = $qparentlineage->getResult('array');
					$vparentlineage = $rparentlineage[0]['LINEAGE'] . ',' . $id;
				} else {
					$vparentlineage = $parentId . ',' . $id;
				}
				$this->db->query("update menu set LINEAGE='" . $vparentlineage . "' Where MENUID=" . $id);
			}
		}

		return $this->response->setJSON(['success' => true, 'message' => 'Menu order updated']);
	}
	//e : menu
	//s: menu save/del
	public function menu_save()
	{
		$menuid = 7;
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return $this->response->setJSON(['success' => false, 'message' => 'Unauthorized']);
		}
		if (!$this->mapp->have_menu_access(session()->get('levelid'), $menuid)) {
			return $this->response->setJSON(['success' => false, 'message' => 'Access denied']);
		}
		$id = trim($this->request->getPost('txtID') ?? '');
		try {
			if ($id !== '') {
				$this->mapp->menu_upd($id);
			} else {
				$this->mapp->menu_insert();
			}
			return $this->response->setJSON(['success' => true, 'message' => 'Menu saved']);
		} catch (\Exception $e) {
			return $this->response->setJSON(['success' => false, 'message' => $e->getMessage()]);
		}
	}
	public function menu_del()
	{
		$menuid = 7;
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return $this->response->setJSON(['success' => false, 'message' => 'Unauthorized']);
		}
		if (!$this->mapp->have_menu_access(session()->get('levelid'), $menuid)) {
			return $this->response->setJSON(['success' => false, 'message' => 'Access denied']);
		}
		$id = $this->request->getPost('kode');
		if ($id) {
			$this->recursiveDelete($id);
			return $this->response->setJSON(['success' => true, 'message' => 'Menu deleted']);
		}
		return $this->response->setJSON(['success' => false, 'message' => 'Invalid menu ID']);
	}
	//e: menu save/del

	//s: manage setting
	public function setting()
	{
		$menuid = 8;
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		if (!$this->mapp->have_menu_access(session()->get('levelid'), $menuid)) {
			return redirect()->to(base_url('warning/alert/2'));
		}

		$data['content_title'] = 'Setting';
		$data['menunav'] =  $this->lapp->menu_navigation(1);
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['add_js'] = '';
		return view('manage/setting_view', $data);
	}

	public function appsetting_save()
	{
		if ($this->request->getMethod() === 'post' && $this->request->getPost('save')) {
			if (trim($this->request->getPost('txtlogo')) !== '') {
				$_exphoto = explode('/', trim($this->request->getPost('txtlogo')));
				$logo = end($_exphoto);
			} else {
				$logo = '';
			}

			if (trim($this->request->getPost('txtlogo_small')) !== '') {
				$_exphoto = explode('/', trim($this->request->getPost('txtlogo_small')));
				$logo_small = end($_exphoto);
			} else {
				$logo_small = '';
			}

			if (trim($this->request->getPost('txticon')) !== '') {
				$_exphoto = explode('/', trim($this->request->getPost('txticon')));
				$icon = end($_exphoto);
			} else {
				$icon = '';
			}

			if (trim($this->request->getPost('txtbg')) !== '') {
				$_exphoto = explode('/', trim($this->request->getPost('txtbg')));
				$bg = end($_exphoto);
			} else {
				$bg = '';
			}
			$id = trim($this->request->getPost('txtID'));
			$data_ins = [
				'METATITLE' => trim($this->request->getPost('txttitle')),
				'METADESC' => trim($this->request->getPost('txtdesc')),
				'METAKEYWORD' => trim($this->request->getPost('txtkeyword')),
				'CONTACT_ADDRESS'=> trim($this->request->getPost('txtalamat')),
				'CONTACT_NAME' => trim($this->request->getPost('txtcontact_name')),
				'CONTACT_EMAIL' => trim($this->request->getPost('txtcontact_email')),
				'CONTACT_PHONE' => trim($this->request->getPost('txtcontact_phone')),
				'CONTACT_FAX' => trim($this->request->getPost('txtcontact_fax')),
				'WEBSITE' => trim($this->request->getPost('txtalamat_web')),
				'FOOTER' => trim($this->request->getPost('txtfooter')),
				'LINK_ANDROID' => trim($this->request->getPost('txtlink_android')),
				'LINK_IOS' => trim($this->request->getPost('txtlink_ios')),
				'LOGO_BESAR' => $logo,
				'LOGO_KECIL' => $logo_small,
				'LOGO_ICON' => $icon,
				'GA_CODE' => trim($this->request->getPost('txtga')),
				'BGROUND' => $bg,
  				'KODE_RS' => trim($this->request->getPost('txtkode_rs')),
  				'KODE_BPJS' => trim($this->request->getPost('txtkode_bpjs')),
			];
			/*print_r($data_ins);
			exit;*/

			$builder = $this->db->table('app_setting');
			$builder->where('ID', $id);
			$builder->update($data_ins);

			session()->setFlashdata('msg', 'save data success');
			return redirect()->to('/manage/setting');
		}
	}
	//e : app setting

	//s: bridging api
	public function bridgingapi() {
		$menuid = 339;
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		if (!$this->mapp->have_menu_access(session()->get('levelid'), $menuid)) {
			return redirect()->to(base_url('warning/alert/2'));
		}

		$data['content_title'] = 'Bridging API';
		$data['menunav'] =  $this->lapp->menu_navigation(1);
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['add_js'] = '';
		$data['add_js'] .= $this->lapp->js_dt_set('manage/bridging_getdata', 6);
		$data['add_js'] .= $this->lapp->js_dt_del(base_url('manage/bridging_del'));
		$data['add_js'] .= $this->lapp->js_post_validasi(base_url('manage/bridging_save'));
		return view('manage/bridging_view', $data);
	}

	public function bridging_content() {
		$output = '';
		$output .= '<section id ="adddata" class="card border-top-primary">
		<div class="card-header">';
		if ($this->request->getGet('mod') == 'edit' && $this->request->getGet('id')) {
			$judul = '<i class="fa  fa-pencil"></i> Edit';
			$collapse = 'show';
			$id = enc_dec(2, $this->request->getGet('id'));
			$q = $this->mapp->qbridging($id);
			//echo count($q->getResult());
			if (count($q->getResult()) > 0) {
				$row = $q->getResult('array');
				$id = $row[0]['ID'];
				$name = $row[0]['NAMA'];
				$instansi = $row[0]['INSTANSI'];
				$url = $row[0]['URL_REST'];
				$user = $row[0]['USERNAME'];
				$pwd = $row[0]['PASSWD'];
				$token = $row[0]['TOKEN_KEY'];
			}
		} else {
			$judul = '<i class="ft-plus"></i> Add';
			$id = $name = $instansi = $url = $user = $pwd = $token = '';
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
										' . text_('txtname', $name, '100', 'required','[Nama]') . '	
										' . hidden_('txtID', $id) . '
                        	 	 	</div>
									<div class="col-lg-4 col-md-4">
									    ' . text_('txtinstansi', $instansi, '100', 'required','[Instansi]') . '	
									</div>
									<div class="col-lg-4 col-md-4">
									    ' . text_('txturl', $url, '100', 'required','[URL Rest]') . '	
									</div>


								</div>
								<div class="row match-height pt-1">
								<div class="col-lg-3 col-md-3">
									' . text_('txtuser', $user, '100', 'required','[Username]') . '	
									
							 	 </div>
								<div class="col-lg-3 col-md-3">
									' . text_('txtpwd', $pwd, '100', 'required','[Password]') . '	
									
							 	 </div>
								<div class="col-lg-3 col-md-3">
									' . text_('txttoken', $token, '100', 'required','[Token Key]') . '	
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

	public function bridging_getdata() {
		$this->mdt = new Mdt();
		$tbl = "setting_bridging";
		$column_order = ['ID', 'NAMA', 'INSTANSI','URL_REST','USERNAME','PASSWD','TOKEN_KEY'];
		$column_search = ['NAMA', 'INSTANSI', 'URL_REST', 'USERNAME', 'PASSWD', 'TOKEN_KEY'];
		$order = ['NAMA' => 'asc'];
		$addwhere = ['STATUSID' => '1'];
		if ($this->request->getMethod(true) == 'POST') {
			$lists = $this->mdt->get_dt($tbl, $column_search, $column_order, $order, $addwhere);
			$data = [];
			$no = $this->request->getPost("start");
			foreach ($lists as $arow) {
				$no++;
				$row = [];
				$row[0] = $no;
				$row[1] = $arow->NAMA;
				$row[2] = $arow->INSTANSI;
				$row[3] = $arow->URL_REST;
				$row[4] = $arow->USERNAME;
				$row[5] = $arow->PASSWD;
				$row[6] = $arow->TOKEN_KEY;
				$btn_act = '<a href="?mod=edit&id=' . enc_dec(1, $arow->ID) . '" id="btnedit" class="btn btn-info btn-xs"><i class="fa fa-edit"></i></a> 
				  <a href="#" id="btndel" kode="' . enc_dec(1, $arow->ID) . '" class="btn btn-danger btn-xs"><i class="fa fa-times"></i></a> ';
				$row[7] = $btn_act;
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

	public function bridging_save()
	{
		if ($this->request->getPost('save')) {
			$id = trim($this->request->getPost('txtID'));
			if ($id != '') {
				$this->mapp->bridging_upd($id);
			} else {
				$this->mapp->bridging_insert();
			}
			
		}
	}

	public function bridging_del()
	{
		$id = enc_dec(2, $this->request->getPost('kode'));
		$this->mapp->bridging_del($id);
	}
    //e: bridging api

	//s: backupdb
	public function backupdb()
	{
		$menuid = 349;
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		if (!$this->mapp->have_menu_access(session()->get('levelid'), $menuid)) {
			return redirect()->to(base_url('warning/alert/2'));
		}

		$data['content_title'] = 'Backup Databases';
		$data['menunav'] =  $this->lapp->menu_navigation(1);
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['list_file'] = $this->list_file();
		$data['add_js'] = '';
		return view('manage/backupdb_view', $data);
	}

	// public function dobackup(){
	// 	helper('filesystem');
	// 	$db = db_connect();
	// 	$dbname = $db->database;
	// 	$path = UPLOAD_PATH.'backupdb/';   	       
	// 	$filename = $dbname.'_'.date('dMy_Hi').'.sql.gz';   
	// 	// if (!is_dir($path)) {
	// 	// 	mkdir($path, 0777, true);
	// 	// }
	
	// 	$prefs = [
	// 			'format'   => 'gzip',
	// 			'filename' => $filename
	// 	]; 
	// 	$util = \Config\Database::utils();
	// 	$backup = $util->backup($prefs,$db);	
	// 	write_file($path . $filename, $backup); 
	// 	return $this->response->download($path . $filename, null);
	// }

	public function dobackup() {
		helper('filesystem');

		$db = db_connect();
		$dbname = escapeshellarg($db->database);
		$username = escapeshellarg($db->username);
		$password = escapeshellarg($db->password);
		$hostname = escapeshellarg($db->hostname);

		$path = UPLOAD_PATH . 'backupdb/'; // Ensure WRITEPATH is used
		$filename = 'esirs_rshasta_' . date('dMy_Hi') . '.sql.gz'; // Compressed file
		$backupFile = $path . $filename;

		// Ensure the backup directory exists
		if (!is_dir($path)) {
				mkdir($path, 0777, true);
		}

		// Use full path to mysqldump (adjust if needed)
		$mysqldump = '/usr/local/mysql/bin/mysqldump'; // Adjust for Windows: "C:\\Program Files\\MySQL\\MySQL Server 8.0\\bin\\mysqldump.exe"

		// Construct and run the command
		$command = "$mysqldump --user=$username --password=$password --host=$hostname $dbname | gzip > $backupFile 2>&1";
		exec($command, $output, $result);


		if ($result !== 0) {
				return $this->response->setStatusCode(500)->setBody('Database backup failed.');
		}

		// Return the download response
		return $this->response->download($backupFile, null);
	}

	
	public function list_file() {
	 	helper('filesystem');
		$output ='';	
		//$files = directory_map(UPLOAD_PATH.'backupdb',1);
		$dir = UPLOAD_PATH.'backupdb';
		$files  = scandir($dir,1);
		asort($files);
		
			
		foreach($files as $file){
			$path_file = $dir.'/'.$file;
			$filesize = filesize($path_file) / 1048576;
			if ($file != '.' && $file != '..' && $file != 'index.html') {
				$output .= '<div class="text-md"> <a href="'.$path_file.'" target="_blank"><i class="fa fa-file-archive"></i> '.$file.' ( '.number_format($filesize,2).' MB )</a></div>';
			} 
		} 

		return $output;
	 
	}
    //e: backupdb

	//s: link asesmen
	public function link_asesmen() {
		$menuid = 388;
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		if (!$this->mapp->have_menu_access(session()->get('levelid'), $menuid)) {
			return redirect()->to(base_url('warning/alert/2'));
		}
		$data['content_title'] = 'Link Asesmen';
		$data['menunav'] =  $this->lapp->menu_navigation(1);
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['main_content'] = '';
		$data['add_js'] ='';
		$data['add_js'] .= $this->lapp->js_dt_set('manage/la_getdata', 6);
		$data['add_js'] .= $this->lapp->js_dt_del(base_url('manage/la_del'));
		$data['add_js'] .= $this->lapp->js_post_validasi(base_url('manage/la_save'));
		return view('manage/linkasesmen_view',$data);
	}

	public function la_getdata()
	{
		
		$tbl = "m_link_asesmen a";
		$column_order = ['a.ID','a.IDKAMAR','a.NAMA_KAMAR','a.LINK_AS_DOKTER','a.LINK_AS_PERAWAT','a.PRINT_AS_MEDIS_LAMA','a.PRINT_AS_MEDIS_BARU','a.PRINT_AS_PERAWAT_LAMA','a.PRINT_AS_PERAWAT_BARU'];
		$column_search = ['a.NAMA_KAMAR','a.LINK_AS_DOKTER','a.LINK_AS_PERAWAT'];
		$order = ['a.NAMA_KAMAR' => 'asc'];
		$addwhere = ['a.STATUSID' => '1'];
		if ( $this->request->getPost()) {
			$lists = $this->mdt->get_dt($tbl, $column_search, $column_order, $order,$addwhere);
			$data = [];
			$no = $this->request->getPost("start");
			foreach ($lists as $arow) {
				$no++;
				$row = [];
				$row[0] = $no;
				$row[1] = $arow->NAMA_KAMAR;
				$row[2] = $arow->IDKAMAR;
				$row[3] = $arow->LINK_AS_DOKTER;
				$row[4] = $arow->PRINT_AS_MEDIS_BARU;
				$row[5] = $arow->PRINT_AS_MEDIS_LAMA;
				$row[6] = $arow->LINK_AS_PERAWAT;
				$row[7] = $arow->PRINT_AS_PERAWAT_BARU;
				$row[8] = $arow->PRINT_AS_PERAWAT_LAMA;
				$btn_act = '
				<a href="?mod=edit&id=' . enc_dec(1, $arow->ID) . '" id="btnedit" class="btn btn-info btn-xs"><i class="fa fa-edit"></i></a> 
				 <a href="#" id="btndel" kode="' . enc_dec(1, $arow->ID) . '" class="btn btn-danger btn-xs"><i class="fa fa-times"></i></a> ';
				$row[9] = $btn_act;
				$data[] = $row;
			}
			$output = [
				"draw" => $this->request->getPost('draw'),
				"recordsTotal" => $this->mdt->count_all($tbl,$addwhere),
				"recordsFiltered" => $this->mdt->count_filtered($tbl, $column_search, $column_order, $order,$addwhere),
				"data" => $data
			];
			echo json_encode($output);
		}
	}

	public function la_save()
	{
		if ($this->request->getPost('save')) {
			$id = trim($this->request->getPost('txtID'));
			if ($id != '') {
				$this->mapp->linkasesmen_upd($id);
			} else {
				$this->mapp->linkasesmen_insert();
			}
		}
	}

	public function la_del()
	{
		$id = $this->request->getPost('kode');
		$this->mapp->la_del($id);
	}

	//e: link asesmen
	
}