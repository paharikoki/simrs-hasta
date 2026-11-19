<?php
/* controller for user auth by irfani@gmail.com */

namespace App\Controllers;

use App\Models\Mapp;

class Login extends SimrsController
{
	public function __construct()
	{
		$this->mapp = new Mapp();
	}

	public function index()
	{
		if (session()->get('logged_in') == TRUE && session()->get('idp'))
		{
			return redirect()->to('/home'); exit();
		}
		else
		{
			return view('login_view'); exit();
		}
		return view('login_view'); exit();
	}

	public function process()
	{
		$post = $this->request->getPost();
		if ($this->request->getPost() && trim($post['txtusername']) !== '' && trim($post['txtpassword']) !== '') {
		
			
			$username = trim($post['txtusername']);
			$password = trim($post['txtpassword']);
			$q = $this->mapp->users_auth($username, base64_encode($password));
			if (count($q->getResult())>0) {

				$row = $q->getResult('array');
				$data = array(
					'idp' => $row[0]['ID'], 'nip' => $row[0]['NIK'], 'nama' => $row[0]['FIRSTNAME'] . ' ' . $row[0]['LASTNAME'],
					'levelid' => $row[0]['LEVELID'], 'idprofesi' => $row[0]['PROFESI_ID'],'branchid' => $row[0]['BRANCHID'], 'deptid' => $row[0]['DEPTID'],
					'divisionid' => $row[0]['DIVISIONID'], 'photo' => $row[0]['PHOTO'], 'logged_in' => TRUE
				);

				session()->set($data);
				$this->mapp->update_login(session()->get('idp'));
				$this->mapp->insert_userlog();
				return redirect()->to('/home');
			} else {
				session()->setFlashdata('msg', 'Wrong Username or Password');
				return redirect()->to('/login');
				exit();
			}
		} else {
			session()->setFlashdata('msg', 'Username and Password must be filled');
			return redirect()->to('/login');
			exit();
		}
	}

	public function logas($id)
	{
		$id = enc_dec(2,$id);
		$quser = $this->mapp->users_select(trim($id));
		if ($quser->getResult()) {
			$this->mapp->end_login(session()->get('idp'));
			$this->mapp->update_userlog();
			$ruser = $quser->getResult('array');

			$username = $ruser[0]['NIK'];
			$password = $ruser[0]['PWD'];

			$q = $this->mapp->users_auth($username, $password);
			if (count($q->getResult())>0) {
				$row = $q->getResult('array');
				$data = array(
					'idp' => $row[0]['ID'], 'nip' => $row[0]['NIK'], 'nama' => $row[0]['FIRSTNAME'] . ' ' . $row[0]['LASTNAME'],
					'levelid' => $row[0]['LEVELID'], 'idprofesi' => $row[0]['PROFESI_ID'],'branchid' => $row[0]['BRANCHID'], 'deptid' => $row[0]['DEPTID'],
					'divisionid' => $row[0]['DIVISIONID'], 'photo' => $row[0]['PHOTO'], 'logged_in' => TRUE
				);
				session()->set($data);
				$this->mapp->update_login(session()->get('idp'));
				$this->mapp->insert_userlog();
				return redirect()->to(base_url());
			}
		} else {
			echo '<script type="text/javascript">';
			echo '<alert>User Tidak Ada</alert>';
			echo '</script>';
		}
	}
 
	public function forgotpassword()
	{
		$data = [];
		return view('forgot_password_view', $data);
	}

	public function logout()
	{
		$this->mapp->end_login(session()->get('idp'));
		$this->mapp->update_userlog();
		session()->destroy();
		return redirect()->to('/login');
	}

	
	public function encpass($var) {
		echo enc_dec(1,$var);
	}

	public function decpass($var) {
		echo enc_dec(2,$var);
	}
}