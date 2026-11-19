<?php 
namespace App\Controllers;
class Mastermapping extends SimrsController {
	
	protected $vfolder = 'satusehat/master/';

	public function index() {
		return redirect()->to('mastermapping/lab_loinc');
	}
	public function lab_loinc()
	{
		$data['menuid'] = $menuid = 725;
		$data = ['content_title' => 'Lab Loinc Mapping'];
		$data['menunav'] =  $this->lapp->menu_navigation(500);
		$data['breadcrumb']= $this->lapp->breadcrumb($menuid);
		$data['add_js'] = '';
		return view($this->vfolder.'lab_loinc_view',$data);
	}

	public function pa_loinc()
	{
		$data['menuid'] = $menuid = 726;
		$data = ['content_title' => 'PA Loinc Mapping'];
		$data['menunav'] =  $this->lapp->menu_navigation(500);
		$data['breadcrumb']= $this->lapp->breadcrumb($menuid);
		$data['add_js'] = '';
		return view($this->vfolder.'pa_loinc_view',$data);
	}

	public function rad_loinc()
	{
		$data['menuid'] = $menuid = 727;
		$data = ['content_title' => 'Radiologi Loinc Mapping'];
		$data['menunav'] =  $this->lapp->menu_navigation(500);
		$data['breadcrumb']= $this->lapp->breadcrumb($menuid);
		$data['add_js'] = '';
		return view($this->vfolder.'rad_loinc_view',$data);
	}

	public function obat_kfa()
	{
		$data['menuid'] = $menuid = 728;
		$data = ['content_title' => 'Obat KFA Mapping'];
		$data['menunav'] =  $this->lapp->menu_navigation(500);
		$data['breadcrumb']= $this->lapp->breadcrumb($menuid);
		$data['add_js'] = '';
		return view($this->vfolder.'obat_kfa_view',$data);
	}
}