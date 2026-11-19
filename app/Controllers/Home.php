<?php
/* created by irfani@gmail.com 12 Maret 2024 */
namespace App\Controllers;

class Home extends SimrsController
{
  public function index() {
		
		if (session()->get('logged_in')!== true && !session()->get('idp')) {
			return redirect()->to('login');
			exit();
		}

		$data['content_title'] = 'Selamat Datang Di  '.METATITLE;
		$data['menunav'] =  $this->lapp->menu_navigation(0);
		$data['breadcrumb']= '';
		$data['add_js'] = '';
    return view('home_view',$data);
  }

}