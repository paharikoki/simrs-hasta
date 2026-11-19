<?php
namespace App\Controllers;

class Kendalimutubiaya extends SimrsController
{
    public function index()
	{
		return redirect()->to('/kendalimutubiaya/tarif_jkn_rs');
	}


	public function tarif_jkn_rs()
	{
		$menuid = 576;
        if (session()->get('logged_in')==FALSE && !session()->get('idp')) {
			return redirect()->to('login');
		}

        if (!$this->mapp->have_menu_access(session()->get('levelid'), $menuid)) {
            return redirect()->to(base_url('warning/alert/2'));
        }

		$data['content_title']='Tarif JKN Vs RS';
		$data['menunav'] =  $this->lapp->menu_navigation(576);
		$data['breadcrumb']= $this->lapp->breadcrumb($menuid);
		
        return view('mutu/tarif_jkn_rs_view',$data);
	}


}
