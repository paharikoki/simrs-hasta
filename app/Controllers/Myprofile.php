<?php
/* myprofile controller create by irfani@gmail 13 apr 2023 */
namespace App\Controllers;

class Myprofile extends SimrsController
{
	protected $db;
	public function __construct()
	{
		$this->db = db_connect();
	}

	public function index()
	{
		$menuid = 0;
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}
		
		$data['content_title']='My Profile';
		$data['menunav']=$this->lapp->menu_navigation(0);
		$data['breadcrumb']='';
		$data['main_content'] =  $this->myprofile_content();
		$data['add_js']='$(\'#myform\').validate();
	  
	  $(\'#myform1\').validate({
	   onkeyup:false,
    rules: {

    txtold_password: {
       required:true,
       minlength:6,
       maxlength:12,
      remote: { url:"'.base_url('myprofile/password_check/'.session()->get('idp').'').'", async:false }
     },
	 txtnew_password: {
			required: true,
			minlength: 6,
		    maxlength:12
			},
	 txtrenew_password: {
			required: true,
		    equalTo: "#txtnew_password"
			}		
	 
     }, //end rules

    messages: {
        txtold_password: {
			required: " Silahkan Isi Password",
            minlength: "Minimal 6 karakter",
            maxlength: " Maksimal 12 karakter",
           remote: " Password Lama salah"
     },
	 txtnew_password: {
				required: " Silahkan Isi Password Baru",
				minlength: "Minimal 6 karakter",
				maxlength: " Maksimal 12 karakter"
			},
	 txtrenew_password: {
				required: " Silahkan Isi Ulangi Password",
			    equalTo: " Password dan Ulangi password harus sama"
			}	
     }
	  });';
		return view('myprofile_view',$data);	

	}
  	
	public function myprofile_content() {
		$output='';
		$output.=add_error_css(); 
		$q = $this->mapp->users_select(session()->get('idp'));
		
		$row = $q->getResultArray();
		
		$id=$row[0]['ID'];
		$firstname=$row[0]['FIRSTNAME'];
		$lastname=$row[0]['LASTNAME'];
		$mobile_phone=$row[0]['PHONEMOBILE'];
		
			$output.='<div class="col-md-12">
								<!-- Custom Tabs -->
								<div class="nav-tabs-custom">
									<ul class="nav nav-tabs" role="tablist" >
										<li class="nav-item"><a class="nav-link active" href="#tab_1" data-toggle="tab">My Profile</a></li>
										<li class="nav-item"><a class="nav-link" href="#tab_2" data-toggle="tab">Change Password</a></li>
									</ul>
									<div class="tab-content pt-2">
										<div class="tab-pane active" id="tab_1">
											
									<form role="form" name="myform" id="myform" action="'.base_url('myprofile/profile_save').'" method="post">		 
									<div class="table-responsive">
									<table class="table table-bordered table-hover table-responsive">
											<tbody>
											<tr>
												<td width="15%">Nama Depan</td>
												<td>
												<div class="col-sm-5">
												'.text_('txtfirstname',$firstname,'50','required','[Nama Depan]').'
												'.hidden_('txtID',$id).'
												</div></td>
												
											</tr>
											<tr>
												<td width="15%">Nama Belakang</td>
												<td>
												<div class="col-sm-5">
												'.text_('txtlastname',$lastname,'50','required','[Nama Belakang]').'
												</div>
												</td>
												
											</tr>
											<tr>
												<td width="15%">Mobile Phone</tdd>
												<td><div class="col-sm-5">'.text_('txtmobile_phone',$mobile_phone,'50','required','[Mobile Phone]').'</div></td>		
											</tr>
										</tbody></table>
										</div>
										<div class="box-footer mt-2">
											<input type="submit" class="btn btn-primary btn-sm" name="save" value="S a v e"> &nbsp;
											<input type="reset" class="btn btn-warning btn-sm" name="reset" value="Reset">
										</div>
									</form>
										</div><!-- /.tab-pane -->
										
										
										<div class="tab-pane" id="tab_2">
										
										<form role="form" name="myform1" id="myform1" action="'.base_url('myprofile/password_save').'" method="post">		                                   
										<div class="table-responsive">
									<table class="table table-bordered">
											<tbody>
											<tr>
												<td width="15%">Password Lama</td>
												<td><div class="col-sm-5">
												'.password_('txtold_password','','12','required','[Password Lama]').'
												'.hidden_('txtID',$id).'</div></td>
												
											</tr>
											<tr>
												<td width="15%">Password Baru</td>
												<td><div class="col-sm-5">
												'.password_('txtnew_password','','12','required','[Password Baru]').'
												</div></td>
												
											</tr>
											<tr>
												<td width="15%">Ulangi Password Baru</tdd>
												<td><div class="col-sm-5">
												'.password_('txtrenew_password','','12','required','[Ulangi Password Baru]').'
												</div></td>
												
											</tr>
											
										</tbody></table>
										</div>
										<div class="box-footer mt-2">
											<input type="submit" class="btn btn-primary btn-sm" name="save" value="S a v e"> &nbsp;
											<input type="reset" class="btn btn-warning btn-sm" name="reset" value="Reset">
										</div>
									</form>
										</div><!-- /.tab-pane -->
									</div><!-- /.tab-content -->
								</div><!-- nav-tabs-custom -->
							</div>';						
		return $output;
	}
	
	public function profile_save () {
		if ($this->request->getPost('save')) {
			$id = trim($this->request->getPost('txtID'));
			$this->mapp->profile_upd($id);	
			//echo pesan_sukses();
			session()->setFlashdata('message', 'Simpan Data Sukses');
			return redirect()->to(base_url('myprofile'));
		} 
	}
	
	public function password_save() {
		if ($this->request->getPost('save')) {
			$id = trim($this->request->getPost('txtID'));
			$this->mapp->password_upd($id);
			// echo pesan_sukses();
			session()->setFlashdata('message', 'Simpan Data Sukses');
			return redirect()->to(base_url('myprofile'));
		} 
	
	}
	
	public function password_check($id) {
		
		$pass = base64_encode(trim($this->request->getGet('txtold_password')));

		$q = $this->db->query("SELECT ID,PWD from employees where ID='".$id."' and PWD='".$pass."' limit 1");
		if (count($q->getResult()) > 0 ) {
		$r = $q->getResultArray();
		$password = $r[0]['PWD']; 
		$valid = 'true'; 
		}
		else { $valid = 'false';  }
		echo $valid;
	}
	
}