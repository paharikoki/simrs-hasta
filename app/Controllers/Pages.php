<?php
/* created by irfani@gmail.com 22 Mar 2023 */
namespace App\Controllers;
use App\Models\Mapp;
use App\Models\Mdt;

class Pages extends SimrsController
{
    protected $db;
	public function __construct() {
		$this->db = db_connect();
		
	}

    public function dt()
    {
		$data['content_title'] = 'Data';
		$data['menunav'] =  $this->lapp->menu_navigation(0);
		$data['breadcrumb']= '';
		$data['add_js'] = '';
        return view('pages/dt_view',$data);
    }

    public function users_getdata()
	{
		$this->mdt = new Mdt();
		$tbl = "employees a";
		$column_order = ['ID', 'FIRSTNAME', 'LASTNAME', 'NIK', 'b.NAME', 'c.NAME', 'd.NAME'];
		$column_search = ['FIRSTNAME', 'LASTNAME', 'NIK', 'b.NAME', 'c.NAME', 'd.NAME'];
		$order = ['FIRSTNAME' => 'asc'];
		$addwhere = ['a.STATUSID' => '1'];
		if ($this->request->getMethod(true) == 'POST') {
			$lists = $this->mdt->get_dt_emp($tbl, $column_search, $column_order, $order, $addwhere);
			$data = [];
			$no = $this->request->getPost("start");
			foreach ($lists as $arow) {
				$no++;
				$row = [];
				$row[0] = $no;
				$row[1] = $arow->FIRSTNAME . ' ' . $arow->LASTNAME;
				$row[2] = $arow->NIK;
				$row[3] = $arow->groupname;
				$row[4] = $arow->jobname;
				$row[5] = $arow->depname;

				$btn_act = '
				  <a href="#" kode="'.$arow->ID.'" id="detail" class="btn btn-blue btn-xs tooltip-bg-black" title="Detail"><i class="fa fa-eye"></i></a>  
				  <a href="' . base_url() . '/login/logas/' . $arow->ID . '" id="btnlogas" class="btn btn-dark btn-xs" data-toggle="tooltip" title="Login As"><i class="fa fa-sign-in-alt"></i></a>  
				  <a href="?mod=edit&id=' . $arow->ID . '" id="btnedit" class="btn btn-info btn-xs"  data-toggle="tooltip" title="Edit"><i class="fa fa-edit"></i></a> 
				  <a href="#" id="btndel" kode="' .  $arow->ID . '" class="btn btn-danger btn-xs"  data-toggle="tooltip" title="Delete"><i class="fa fa-times"></i></a> ';
				$row[6] = $btn_act;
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

    public function dt_filter()
    {
       
		$data['content_title'] = 'Data';
		$data['menunav'] =  $this->lapp->menu_navigation(0);
		$data['breadcrumb']= '';
		$data['add_js'] = '';
        return view('pages/dt_filter_view',$data);
    }

    public function desa_getdata()
	{
		$this->mdt = new Mdt();
		$tbl = "m_kelurahan a";
		$column_order = ['a.IDKELURAHAN', 'a.NAMAKELURAHAN','b.NAMAKECAMATAN','c.NAMAKOTA','d.NAMAPROVINSI'];
		$column_search = ['a.NAMAKELURAHAN','b.NAMAKECAMATAN','c.NAMAKOTA','d.NAMAPROVINSI'];
		$order = ['a.NAMAKELURAHAN' => 'asc'];
		$addwhere = ['a.STATUSID' => '1'];
		
		if ($this->request->getMethod(true) == 'POST') {
			$lists = $this->mdt->get_dt_desa($tbl,$column_search,$column_order,$order,$addwhere);
			$data = [];
			$no = $this->request->getPost("start");
			foreach ($lists as $arow) {
				$no++;
				$row = [];
				$row[0] = $no;
				$row[1] = $arow->namakelurahan;
				$row[2] = $arow->namakecamatan;
				$row[3] = $arow->NAMAPROVINSI.' > '.$arow->NAMAKOTA;
				$btn_act = '<a href="?mod=edit&id=' . $arow->IDKELURAHAN . '" id="btnedit" class="btn btn-info btn-xs"><i class="fa fa-edit"></i></a> 
				  <a href="#" id="btndel" kode="' . $arow->IDKELURAHAN. '" class="btn btn-danger btn-xs"><i class="fa fa-times"></i></a> ';
				$row[4] = $btn_act;
				$data[] = $row;
			}
			$output = [
				"draw" => $this->request->getPost('draw'),
				"recordsTotal" => $this->mdt->count_all_desa($tbl,$addwhere),
				"recordsFiltered" => $this->mdt->count_filtered_desa($tbl,$column_search,$column_order,$order,$addwhere),
				"data" => $data
			];
			echo json_encode($output);
		}
	}

    public function dt_sticky()
    {
        $data['title_page'] = 'Data';
        return view('pages/dt_sticky_view',$data);
    }

    public function login() {
        $data['title_page'] = 'Data';
        return view('login_view',$data);
    }
}
