<?php 
namespace App\Controllers;
class Warning extends SimrsController {
	
	public function alert($type)
	{
		$data['type']=$type;
		$data['message']= $this->request->getVar('message') ?? '';
		return view('warning_view',$data);
	}
}