<?php
namespace App\Controllers;

class Help extends SimrsController
{
	public function index()
	{
		if (session()->get('logged_in')==FALSE && !session()->get('idp')) {
			return redirect()->to('login');
		}

		if(!$this->mapp->have_menu_access(session()->get('levelid'),4)){
			return redirect()->to(base_url('warning/alert/2'));
		}

		$data['content_title']='Help';
		$data['menunav'] =  $this->lapp->menu_navigation(4);
		$data['breadcrumb']= $this->lapp->breadcrumb(4);
		
        return view('help/help_view',$data);
	}

	public function about()
	{
		if (session()->get('logged_in')==FALSE && !session()->get('idp')) {
			return redirect()->to('login');
		}

		$data['content_title']='About';
		$data['menunav'] =  $this->lapp->menu_navigation(4);
		$data['breadcrumb']= $this->lapp->breadcrumb(12);
		
        return view('help/help_view',$data);
	}

	public function applicationhelp()
	{
		if (session()->get('logged_in')==FALSE && !session()->get('idp')) {
			return redirect()->to('login');
		}

		$data['content_title']='App Help';
		$data['menunav'] =  $this->lapp->menu_navigation(4);
		$data['breadcrumb']= $this->lapp->breadcrumb(70);
		
        return view('help/apphelp_view',$data);
	}
}
