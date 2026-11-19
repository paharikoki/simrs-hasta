<?php
/* controller for Keuangan by irfani@gmail.com on 11 April 2023*/

namespace App\Controllers;
use App\Models\Mdt;
use App\Libraries\Tree;

class Keuangan extends SimrsController
{

	protected $db;
	public function __construct()
	{
		$this->db = db_connect();
		$this->vfolder = 'keuangan/';
	}

	public function index()
	{
		return redirect()->to('/keuangan/pendapatanunit');
	}

	//s : Rekap Pendapatan Per Unit
	public function pendapatanunit() {
		$menuid = 175;
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
			exit();
		}

		if (!$this->mapp->have_menu_access(session()->get('levelid'), $menuid)) {
			return redirect()->to(base_url('warning/alert/2'));
		}

		$data['content_title'] = 'Pendapatan Per Unit';
		$data['menunav'] =  $this->lapp->menu_navigation(83);
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['main_content'] = '';
		$data['add_js'] = '';
		
		return view($this->vfolder.'pendapatan_unit_view', $data);
	}
	//e Rekap Pendapatan Per Unit

	//s : Rekap Pendapatan Per Cara Bayar
	public function pendapatancarabayar() {
		$menuid = 176;
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		if (!$this->mapp->have_menu_access(session()->get('levelid'), $menuid)) {
			return redirect()->to(base_url('warning/alert/2'));
		}

		$data['content_title'] = 'Pendapatan Per Cara Bayar';
		$data['menunav'] =  $this->lapp->menu_navigation(83);
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['main_content'] = '';
		$data['add_js'] = '';
		
		return view($this->vfolder.'pendapatan_carabayar_view', $data);
	}
	//e Rekap Pendapatan Per Cara Bayar


}