<?php
/* by irfani@gmail.com */
namespace App\Controllers;
use App\Models\Mlap;
use App\Models\Mranap;
use App\Libraries\Lsimrs;
use CodeIgniter\Debug\Toolbar\Collectors\Views;
class Mpp extends SimrsController
{
  
	protected $db;
	public function __construct()
	{
		$this->db = db_connect();
		$this->mranap = new Mranap();
		$this->mlap = new Mlap();
		$this->simrs = new Lsimrs();
		$this->vfolder ='mpp/';
	}
	public function index()
	{
		return redirect()->to('/mpp/laporan_mpp');
	}


	public function laporan_mpp()
	{
	
		$data['menuid'] = $menuid = 576;
		$data['current'] = $current = 577;
    if (session()->get('logged_in')==FALSE && !session()->get('idp')) {
			return redirect()->to('login');
		}

		if (!$this->mapp->have_menu_access(session()->get('levelid'), $menuid)) {
			return redirect()->to(base_url('warning/alert/2'));
		}

		$data['content_title']='Laporan MPP';
		$data['menunav'] =  $this->lapp->menu_navigation($menuid);
		$data['breadcrumb']= $this->lapp->breadcrumb($current);
		$data['add_js'] = ''; 
    return view('mpp/laporan_mpp_view',$data);
	}

	public function mpp_getdata() {
		$this->mdt = new Mlap();
		$tbl = "t_mpp a";
		$column_order = [null,'a.TANGGAL','b.NAMA','b.NOMR','c.NAMA','a.KELOLA_MPP','a.CREATED_BY','a.TERMINASI_DATE','a.TERMINASI_BY'];
		$column_search = ['a.TANGGAL','b.NAMA','b.NOMR','c.NAMA','a.KELOLA_MPP','a.CREATED_BY','a.TERMINASI_DATE','a.TERMINASI_BY'];
		$order = ['a.TANGGAL' => 'DESC'];
		$addwhere = ['a.STATUSID'=>'1'];
		if ($this->request->getPost()) {
			$lists = $this->mdt->get_dt_mpp($tbl, $column_search, $column_order, $order, $addwhere);
			$data = [];
			$no = $this->request->getPost("start");
			$kelola_mpp=''; $form_a = ''; $form_b = '';
			foreach ($lists as $arow) {
				$no++;
				$row = [];
				if ($arow->KESIMPULAN_MPP==1) { 
					$jml_mpp = $this->mranap->get_evaluasi_mpp($arow->IDXDAFTAR," and CATATAN IS NULL")->getNumRows();
					$jml_mpp1 = $this->mranap->get_evaluasi_mpp($arow->IDXDAFTAR," and CATATAN IS NOT NULL")->getNumRows();
					$form_a = '<a href="#" id="forma_mpp" kida="'.$arow->ID_ADMISSION.'" class="btn btn-sm btn-info"><i class="fa fa-file"></i> Evaluasi Awal <span class="badge bg-success">'.$jml_mpp.'</span></a>';
					$form_b = '<a href="#" id="formb_mpp" kida="'.$arow->ID_ADMISSION.'" class="btn btn-sm btn-info"><i class="fa fa-file"></i> Catatan <span class="badge bg-success">'.$jml_mpp1.'</span></a>';
				}

				$array_item = kelola_mpp();
     		$mpp =   extract_checkbox_val($arow->KELOLA_MPP,$array_item);
				$row[0] = $no;
				$row[1] = dateformatindo($arow->TANGGAL,92);
				$row[2] = $arow->namapx.' &nbsp;  <span class="badge bg-primary">'.$arow->JENISKELAMIN.'</span>';
				$row[3] = $arow->NOMR;
				$row[4] = $arow->nama_ruang.' / '.$arow->NOTT;
				$row[5] = $mpp;
				$row[6] = $this->simrs->dsp_ttd_small($arow->CREATED_BY).'<br>'.$this->simrs->get_nama_karyawan($arow->CREATED_BY);
				$row[7] =  dateformatindo($arow->TERMINASI_DATE,92); 
				$row[8] =  $this->simrs->dsp_ttd_small($arow->TERMINASI_BY).'<br>'.$this->simrs->get_nama_karyawan($arow->TERMINASI_BY);
				$row[9] = $form_a;
				$row[10] = $form_b;
				$data[] = $row;
			}
			$output = [
				"draw" => $this->request->getPost('draw'),
				"recordsTotal" => $this->mdt->count_all_mpp($tbl, $addwhere),
				"recordsFiltered" => $this->mdt->count_filtered_mpp($tbl, $column_search, $column_order, $order, $addwhere),
				"data" => $data
			];
			echo json_encode($output);
		} 
	}



}