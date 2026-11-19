<?php
/* controller for Laboratorium by irfani@gmail.com on 12 April 2023*/

namespace App\Controllers;
use App\Models\Mdt;
use App\Models\Mpenunjang;

class Laboratorium extends SimrsController
{

	protected $db;
	public function __construct()
	{
		$this->db = db_connect();
		$this->mpenunjang = new Mpenunjang();
		$this->vfolder = 'lab/';
	}

	public function index()
	{
		return redirect()->to('/laboratorium/listorderlab');
	}

	//s: order dari pendaftaran
	public function orderdaripendaftaran() {
		$data['menuid'] = $menuid = 196;
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
			exit();
		}

		if (!$this->mapp->have_menu_access(session()->get('levelid'), $menuid)) {
			return redirect()->to(base_url('warning/alert/2'));
		}

		$data['content_title'] = 'Order Lab & PA dari Pendaftaran';
		$data['menunav'] =  $this->lapp->menu_navigation(121);
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['main_content'] = '';
		$data['add_js'] = '';
		$data['add_js'] .=$this->lapp->js_dt_batal_3(base_url('laboratorium/batal_order_all'),base_url('laboratorium/permintaanlab'),'btndel_all');
	
		return view($this->vfolder.'order_dari_pendaftaran_view', $data);
	}
	//e: order dari pendaftaran

	//s : List Order Lab
	public function listorderlab() {
		$data['menuid'] = $menuid = 177;
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
			exit();
		}

		if (!$this->mapp->have_menu_access(session()->get('levelid'), $menuid)) {
			return redirect()->to(base_url('warning/alert/2'));
		}

		$data['content_title'] = 'List Order Lab';
		$data['menunav'] =  $this->lapp->menu_navigation(121);
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['main_content'] = '';
		$data['add_js'] = '';
		$data['add_js'] .=$this->lapp->js_dt_batal_3(base_url('laboratorium/batal_order_all'),base_url('laboratorium/listorderlab'),'btndel_all');
	
		return view($this->vfolder.'order_lab_view', $data);
	}
	//e: List Order Lab

	public function formorder() {
		$data['menuid'] = $menuid = 177;

		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
			exit();
		}

		if(!$this->mapp->have_menu_access(session()->get('levelid'),$menuid)){
			return redirect()->to(base_url('warning/alert/2'));
		}
		$data['menunav'] = $this->lapp->menu_navigation(121);
		$data['content_title'] = 'Permintaan Lab';
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['main_content'] = '';
		$data['add_js'] = ''; //$this->lapp->js_dt_batal_2(base_url('laboratorium/batal_order_all'),base_url('laboratorium/listorderlab'),'btndel_all');
		
		return view($this->vfolder.'formorder_lab_view',$data);
	}

	public function save_addorderlab() {
		if ($this->request->getPost('save')) {

			$this->mpenunjang->save_add_orderlab();	
			session()->setFlashdata('message', 'Simpan Data Sukses');
			return redirect()->to(base_url('laboratorium/formorder?s='.$this->request->getPost('txtjenis_layanan').'&idx='.$this->request->getPost('txtidxdaftar').'&idp='.$this->request->getPost('txtidxpasien').'&khash='.$this->request->getPost('txtkhash').''));
		}
	}
	//e:perintaan lab

	//s : save periksa lab
	public function save_periksalab() {
		if ($this->request->getPost('Submit')) {
			
				$this->db->transBegin();
				try {
				$fpost = $this->request->getPost();
				$idxdaftar = @$fpost['txtidxdaftar'];
				$idxpasien = @$fpost['txtidxpasien'];
				$tglorder = date_saveto_db($fpost['txttgl_order']);
				$tglperiksa = date_saveto_db($fpost['txttgl_periksa']);
	 
				if (is_array(@$fpost['txtkodejasa'])):
				$kodejasa1 = array();
				foreach(@$fpost['txtkodejasa'] as $kodejasa) {
					$kodejasa1[] = $kodejasa;
				}
				endif;
	 
				if (is_array(@$fpost['txtqty'])):
				$qty1 = array();
				foreach(@$fpost['txtqty'] as $qty) {
					$qty1[] = $qty;
				}
				endif;
	 
				if (is_array(@$fpost['txttarif'])):
					$tarif1 = array();
					foreach(@$fpost['txttarif'] as $tarif) {
						$tarif1[] = $tarif;
					}
				endif;
	 
				if (@$fpost['txtkddokter'] && is_array(@$fpost['txtkddokter'])):
				$kddokter1 = array();
				foreach(@$fpost['txtkddokter'] as $kddokter) {
					$kddokter1[] = $kddokter;
				}
				endif;
	 
				if (@$fpost['txtdrpengirim'] && is_array(@$fpost['txtdrpengirim'])):
					$drpengirim1 = array();
					foreach(@$fpost['txtdrpengirim'] as $drpengirim) {
						$drpengirim1[] = $drpengirim;
					}
				endif;
	 
				if (is_array(@$fpost['txtcatatan_add'])):
				$catatan1 = array();
				foreach(@$fpost['txtcatatan_add'] as $catatan) {
					$catatan1[] = $catatan;
				}
				endif;
				
				if (is_array(@$fpost['txtidruang'])):
				$idruang1 = array();
				foreach(@$fpost['txtidruang'] as $idruang) {
					$idruang1[] = $idruang;
				}
				endif;
				
				if (is_array(@$fpost['txtnott'])):
				$nott1 = array();
				foreach(@$fpost['txtnott'] as $nott) {
					$nott1[] = $nott;
				}
				endif;
	 
				$ip	= get_ip();
				$kdcarabayar=$fpost['txtkdcarabayar'];
				if ($kdcarabayar==2) {
				$kelompok_pasien = 2;
				$status_bayar = 'LUNAS';
				$is_lunas = 1;
				$selesai = datenow();
			} else if ($kdcarabayar==7) {
				$kelompok_pasien = 3;
				$status_bayar = 'BELUM';
				$is_lunas = 0;
				$selesai = '';
			} else {
				$kelompok_pasien = 1;
				$status_bayar = 'BELUM';
				$is_lunas = 0;
				$selesai = '';
			}

				$jml_kode	= is_array(@$fpost['txtkodejasa']) ? count($fpost['txtkodejasa']) : 0;

				$sql_nourut = $this->mpenunjang->getmax_nomer_penunjang(date('ym'),1);
				if ($sql_nourut->getNumRows() > 0 ) {
					$dat_nourut = $sql_nourut->getResultArray();
					$nourut = $dat_nourut[0]['maxno'] + 1;
					$nolab = date('ym').$nourut;
				} else {
					$nourut = 1;
					$nolab = date('ym').$nourut;
					$this->mpenunjang->ins_nomer_penunjang($nourut,1);
				}

				if (@$fpost['txtjenis_layanan'] == '4') {
					$qget_ida = $this->db->query("select ID_ADMISSION from t_admission where IDXDAFTAR='".$idxdaftar."' and IDXPASIEN='".$idxpasien."' and  STATUSID!=0 limit 1");
			  	foreach ($qget_ida->getResultArray() as $rida);
			  	$id_admission=$rida['ID_ADMISSION']; 
					$kdpoly = '';
				} else {
					$id_admission='';
					$kdpoly = @$idruang1[$i];
				}
				
				for($i=0; $i<$jml_kode; $i++):
			  // insert t_orderlab with process status
				$data_ins[$i] = array('KODEJASA'=>$kodejasa1[$i],
					'QTY'=>$qty1[$i],
					'TARIFRS'=>$tarif1[$i],
					'IDXDAFTAR'=>trim(@$fpost['txtidxdaftar']),
					'IDXPASIEN'=>trim(@$fpost['txtidxpasien']),
					'TANGGAL_ORDER'=>$tglorder,
					'KDDOKTER'=>@$kddokter1[$i],
					'STATUSID'=>'1',
					'PETUGAS'=>session()->get('idp'),
					'JENIS'=>@$fpost['seljenis'],
					'CREATED_BY'=>session()->get('idp'),
					'JENIS_LAYANAN'=>trim(@$fpost['txtjenis_layanan']),
					'DRPENGIRIM'=>@$drpengirim1[$i],
					'CARABAYAR' =>@$fpost['txtkdcarabayar'],
					'DIAGNOSA'=>trim(@$fpost['txtdiag']),
					'KET'=>trim(@$fpost['txtalasan_permintaan']),
					'CATATAN_ADDORDER'=>@$catatan1[$i],
					'IDRUANG'=>@$idruang1[$i],
					'NOTT'=>@$nott1[$i],
					'KHASH'=>@$fpost['txtkhash'],
					'TGL_MULAI'=>$tglperiksa,
					'NOPERIKSA'=>trim($fpost['txtno_periksa']),
					'IP'=>$ip,
					'KELAS'=>trim(@$fpost['txtkelas']),
					'NOLAB'=>$nolab,
					'TGLPENGAMBILAN'=>date_saveto_db($fpost['txttgl_pengambilan']),
					'CREATED_DATE'=>datenow()
	 			);
				
					//print_r($data_ins[$i]);
					//exit();
					$this->db->table('t_orderlab')->insert($data_ins[$i]);
			   //var_dump($data_ins);

				 //insert billing detail
				$data_ins_bill = array('IDTARIF'=>$kodejasa1[$i],
				'NORAWAT'=>@$fpost['txtnorawat'],
				'ID_ADMISSION'=>@$id_admission,
				'IDXDAFTAR'=>$idxdaftar,
				'IDXPASIEN'=>$idxpasien,
				'KDPOLY'=>@$kdpoly,
				'IDRUANG'=>@$idruang1[$i],
				'NOTT'=>@$nott1[$i],
				'TGL_BAYAR'=>curdate(),
				'SHIFT'=>1,
				'PETUGAS_INPUT'=>session()->get('idp'),
				'MULAI'=>datenow(),
				'SELESAI'=>$selesai,
				'STATUS'=>$status_bayar,
				'CARABAYAR'=>@$fpost['txtkdcarabayar'],
				'UNIT'=>29,
				'QTY'=>$qty1[$i],
				'TARIFRS'=>$tarif1[$i],
				'KDDOKTER'=>@$kddokter1[$i],
				'JENIS_LAYANAN'=>trim(@$fpost['txtjenis_layanan']),
				'CREATED_BY'=>session()->get('idp'),
				'CREATED_DATE'=>datenow()
				);
				
				$this->db->table('t_billing_detail')->insert($data_ins_bill);
			endfor;
			
				// update tmp_cartorderlab with STATUSID=2
				$this->db->query("update tmp_cartorderlab set STATUSID='2',KET='".trim(@$fpost['txtalasan_permintaan'])."',TGLDAFTAR='".$tglorder."',JENIS='".@$fpost['seljenis']."',DIAGNOSA='".@$fpost['txtdiag']."',
				TGL_MULAI_PERIKSA='".$tglperiksa."',NOPERIKSA='".trim($this->request->getPost('txtno_periksa'))."' where STATUSID!=0 and KHASH='".$fpost['txtkhash']."'");
				$this->db->query("update no_penunjang set nomer='".$nourut."' where tanggal='".date('ym')."' and jenis='1'");

			//update billing bayar

			 $qtot = $this->db->query("select SUM(KERINGANAN) keringanan,SUM(TARIFRS) totaltarif from t_billing_detail where NORAWAT ='".$fpost['txtnorawat']."'  and IDXDAFTAR='".$idxdaftar."'");
		   $rtot = $qtot->getResultArray();
		   $tot_keringanan = $rtot[0]['keringanan'];
		   $tottarifs = $rtot[0]['totaltarif'];
		   $jmbayar = $tottarifs - $tot_keringanan;
		   

			$data_bayar  = array('IDXPASIEN' =>$idxpasien,
				'IDXDAFTAR' =>$idxdaftar,
				'NORAWAT' =>@$fpost['txtnorawat'],
				'TOTTARIFRS' =>@$tottarifs,
				'TOTCOSTSHARING'=> @$tot_keringanan,
				'CARABAYAR' =>@$fpost['txtkdcarabayar'],
				'JMBAYAR'=>$jmbayar,
				'SHIFT'=>1, 
				'UNIT'=>29,
				'LUNAS'=>$is_lunas,
				'STATUS' => $status_bayar,
				'TGLBAYAR'=>curdate(),
				'JAMBAYAR'=>datenow(),
				'MOD_DATE'=>datenow(),
				'MOD_BY'=>session()->get('idp')
			);

				$this->db->table('t_billing')->where('NORAWAT',@$fpost['txtnorawat'])->update($data_bayar);

				$this->db->transCommit();
			} catch(\Exception $e){
			$this->db->transRollback();
			return $e->getMessage();
			}
			
			session()->setFlashdata('message', 'Simpan Data Sukses, Cek Data di Pemeriksaan Lab');
			return redirect()->to(base_url('laboratorium/formorder?s='.$this->request->getPost('txtjenis_layanan').'&idx='.$this->request->getPost('txtidxdaftar').'&idp='.$this->request->getPost('txtidxpasien').'&khash='.$this->request->getPost('txtkhash').''));
		}
	}

	//e: permintaan lab

	//s: batal order lab
	public function batal_order_all() {
	
		if ($this->request->getPost('kode') && is_numeric($this->request->getPost('kode')) && $this->request->getPost('khash')):
		
		$this->db->query("update tmp_cartorderlab set STATUSID='0',MOD_DATE='".datenow()."',MOD_BY='".session()->get('idp')."' where 
		IDXDAFTAR='".$this->request->getPost('kode')."' and KHASH='".$this->request->getPost('khash')."'");
		
		endif;
	}
		
	public function batal_order() {
		if ($this->request->getPost('kode') && is_numeric($this->request->getPost('kode'))):
		
		$this->db->query("update tmp_cartorderlab set STATUSID='0',MOD_DATE='".datenow()."',MOD_BY='".session()->get('idp')."' where IDXORDERLAB='".$this->request->getPost('kode')."'");
		
		endif;	
	}
			
	//e: batal order lab


	//s : List Pemeriksaan Lab
	public function listpemeriksaanlab() {
		$menuid = 178;
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		if (!$this->mapp->have_menu_access(session()->get('levelid'), $menuid)) {
			return redirect()->to(base_url('warning/alert/2'));
		}

		$data['content_title'] = 'List Pemeriksaan Lab';
		$data['menunav'] =  $this->lapp->menu_navigation(121);
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['main_content'] = '';
		$data['add_js'] = '';
		
		return view($this->vfolder.'pemeriksaan_lab_view', $data);
	}

	//s : hasil lab
public function hasillab()
{
	$data['menuid'] = $menuid = 178;
	if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
		return redirect()->to('/login');
	}

	if (!$this->mapp->have_menu_access(session()->get('levelid'), $menuid)) {
		return redirect()->to(base_url('warning/alert/2'));
	}

	$data['content_title']='Upload Hasil Laboratorium';
	$data['menunav'] = $this->lapp->menu_navigation(121);
	$data['breadcrumb']=$this->lapp->breadcrumb($menuid);
	$data['add_js'] = '
	$(\'input#btndel\').on(\'click\',function (){

	 if(confirm(\'Apakah Kamu mau menghapus data ini?\')){
	var kode 	= $(this).attr(\'kode\');
	$.post(\''.base_url('laboratorium/del_filelab').'\',{kode:kode},function(data){
		window.location="'.base_url('laboratorium/hasillab?s='.$this->request->getGet('s').'&idx='.$this->request->getGet('idx').'&idp='.$this->request->getGet('idp').'&khash='.$this->request->getGet('khash').'').'";
	});
	}
	});';
	return view($this->vfolder.'hasilpemeriksaan_view',$data);
}


public function do_upload() {
	if (!isset($_FILES["item_file"]['name']))
		die ("Error: no files uploaded!");
	$output='';
	$file_count = count($_FILES["item_file"]['name']);

	if (is_array($this->request->getPost('txtcaption'))):
		$caption1 = array();
		foreach($this->request->getPost('txtcaption') as $caption) {
			$caption1[] = $caption;
		}
	endif;

	$output .= $file_count . " terupload...";

	if(count($_FILES["item_file"]['name'])>0) { //check if any file uploaded

		for($j=0; $j < count($_FILES["item_file"]['name']); $j++) { //loop the uploaded file array

			$filen = $_FILES["item_file"]['name'][$j];
			$newfile = $this->request->getPost('txtjenis_layanan').'_'.$this->request->getPost('txtidxdaftar').'_'.$this->request->getPost('txtidxpasien').'_'.date('s').cleanteks($filen);

			// ingore empty input fields
			if ($filen!="")
			{

				//$path = "uploads/" . $filen;
				$datenow = date('Ymd');
				$foldername = UPLOAD_PATH.'files/lab/'.$datenow;
				createDir_2($foldername);
				$path = UPLOAD_PATH.'files/lab/'.$datenow .'/'.$newfile;

				$folder_thumb = UPLOAD_PATH.'files/lab/'.$datenow.'/thumb/';
				createDir_2($folder_thumb);

			   /* $foldername = date('Ymd');
				$namafile	= date('Ymd').'-'.$_GET['idx'].'-'.$_GET['nomr'];*/
				

				if(@move_uploaded_file($_FILES["item_file"]['tmp_name']["$j"],$path)) {
					 $file_ext = pathinfo($newfile);
					if (strtolower($file_ext['extension'])!='pdf') {
						$this->lapp->imgresize($path,$folder_thumb.'t_'.$newfile,"100","250",$str='');
					}
					$output.= "File# ".($j+1)." ($filen) upload sukses!,";

					$data_ins_file  = [
						'IDXPASIEN'=>$this->request->getPost('txtidxpasien'),
						'IDXDAFTAR'=>$this->request->getPost('txtidxdaftar'),
						'UPLOAD_PATH'=>$datenow,
						'UPLOAD_FILE'=>$newfile,
						'CAPTION'=>$caption1[$j],
						'CREATED_BY'=>session()->get('idp'),
						'CREATED_DATE'=>datenow(),
						'STATUSID'=>1
					];
					$this->db->table('t_orderlab_file')->insert($data_ins_file);
					
				} else {
					$output.=  "Error saat file upload!";
				}
			}
			// $this->db->query("update t_orderlab set STATUSID=2,NOPERIKSA='".trim($this->request->getPost('txtnoperiksa'))."',
			// 		TGL_SELESAI='".date_saveto_db(trim($this->request->getPost('txttgl_periksa')))."',TGLPENGAMBILAN='".date_saveto_db(trim($this->request->getPost('txttgl_pengambilan')))."' where KHASH='".$this->request->getPost('txtkhash')."'
			// 		and IDXDAFTAR='".$this->request->getPost('txtidxdaftar')."' AND STATUSID!=0");

			$this->db->table('t_orderlab')
    ->set([
        'STATUSID'        => 2,
        'NOPERIKSA'       => trim(@$this->request->getPost('txtnoperiksa')),
        'TGL_SELESAI'     => date_saveto_db(trim($this->request->getPost('txttgl_periksa'))),
        'TGLPENGAMBILAN'  => date_saveto_db(trim($this->request->getPost('txttgl_pengambilan'))),
    ])
    ->where('KHASH', $this->request->getPost('txtkhash'))
    ->where('IDXDAFTAR', $this->request->getPost('txtidxdaftar'))
    ->where('STATUSID !=', 0)
    ->update();		

		}

		session()->setFlashdata('message', $output);
		return redirect()->to(base_url('laboratorium/hasillab?s='.$this->request->getPost('txtjenis_layanan').'&idx='.$this->request->getPost('txtidxdaftar').'&idp='.$this->request->getPost('txtidxpasien').'&khash='.$this->request->getPost('txtkhash').''));
	   
	} else {

		// $this->db->query("update t_orderlab set STATUSID=2,NOPERIKSA='".trim($this->request->getPost('txtnoperiksa'))."',
		// TGL_SELESAI='".date_saveto_db(trim($this->request->getPost('txttgl_periksa')))."',TGLPENGAMBILAN='".date_saveto_db(trim($this->request->getPost('txttgl_pengambilan')))."' where KHASH='".$this->request->getPost('txtkhash')."'
		// and IDXDAFTAR='".$this->request->getPost('txtidxdaftar')."' AND STATUSID!=0");

		$this->db->table('t_orderlab')
    ->set([
        'STATUSID'        => 2,
        'NOPERIKSA'       => trim(@$this->request->getPost('txtnoperiksa')),
        'TGL_SELESAI'     => date_saveto_db(trim($this->request->getPost('txttgl_periksa'))),
        'TGLPENGAMBILAN'  => date_saveto_db(trim($this->request->getPost('txttgl_pengambilan'))),
    ])
    ->where('KHASH', $this->request->getPost('txtkhash'))
    ->where('IDXDAFTAR', $this->request->getPost('txtidxdaftar'))
    ->where('STATUSID !=', 0)
    ->update();

		session()->setFlashdata('message', $output);
		return redirect()->to(base_url('laboratorium/hasillab?s='.$this->request->getPost('txtjenis_layanan').'&idx='.$this->request->getPost('txtidxdaftar').'&idp='.$this->request->getPost('txtidxpasien').'&khash='.$this->request->getPost('txtkhash').''));	
	}
}

public function progress_upload() {
	$data['add_js'] = '';
	return view($this->vfolder.'progress_upload',$data);
}

public function del_filelab() {
	if ($this->request->getPost('kode') && is_numeric($this->request->getPost('kode'))):
		$this->db->query("update t_orderlab_file set STATUSID='0',
		MOD_DATE='".datenow()."',
		MOD_BY='".session()->get('idp')."' 
		where ID='".$this->request->getPost('kode')."'");

	endif;
}


public function save_hasil_lab() {
	if ($this->request->getPost('save') OR $this->request->getPost('save1')):
     include APPPATH.'Views/lab/forms/inc.post_hasil_lab.php';
		 session()->setFlashdata('message', 'Simpan Data Sukses');
			if ($this->request->getPost('save1')) {
				return redirect()->to(base_url('laboratorium/hasillab?s='.$this->request->getPost('txtjenis_layanan').'&idx='.$this->request->getPost('txtidxdaftar').'&idp='.$this->request->getPost('txtidxpasien').'&khash='.$this->request->getPost('txtkhash').'&mod=edit&idt='.$this->request->getPost('txtID').''));
			} else {
				return redirect()->to(base_url('laboratorium/hasillab?s='.$this->request->getPost('txtjenis_layanan').'&idx='.$this->request->getPost('txtidxdaftar').'&idp='.$this->request->getPost('txtidxpasien').'&khash='.$this->request->getPost('txtkhash').''));
			}
		endif;	
}


public function del_hasillab() {
	if ($this->request->getPost('kode') && is_numeric($this->request->getPost('kode'))):
		$this->db->query("update t_hasillab set STATUSID='0',
		MOD_DATE='".datenow()."',
		MOD_BY='".session()->get('idp')."' 
		where ID='".$this->request->getPost('kode')."'");

	$this->db->query("update t_hasillab_detail set STATUSID='0' where IDHASIL='".$this->request->getPost('kode')."'");

	endif;
}

	//e: List Pemeriksaan Lab

	//s: permintaan pa sitologi
	public function listorderpa_sito() {

		$data['menuid'] = $menuid = 360;

		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
			exit();
		}

		if (!$this->mapp->have_menu_access(session()->get('levelid'), $menuid)) {
			return redirect()->to(''.base_url('warning/alert/2').'');
		}
		$data['menunav'] = $this->lapp->menu_navigation(121);
		$data['content_title'] = 'Permintaan PA Sitologi';
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['main_content'] = '';
		$data['add_js'] ='';
		$data['add_js'] .=$this->lapp->js_dt_batal_3(base_url('laboratorium/batal_order_all_pa'),base_url('laboratorium/listorderpa_sito'),'btndel_all');
		
		
		return view($this->vfolder.'order_pa_sito_view',$data);
	}
	//e: permintaan pa sitologi

	public function formorderpa_sito() {
		$data['menuid'] = $menuid = 360;
		if (!$this->mapp->have_menu_access(session()->get('levelid'), $menuid)) {
			return redirect()->to(''.base_url('warning/alert/2').'');
		}
		$data['menunav'] = $this->lapp->menu_navigation(121);
		$data['content_title'] = 'Permintaan PA Sitologi';
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['main_content'] = '';
		$data['add_js'] ='';
		/*$data['add_js'] .=$this->lapp->js_dt_batal_3(base_url('laboratorium/batal_order_all_pasito'),base_url('laboratorium/permintaan_sitologi'),'btndel_all');*/
		
		return view($this->vfolder.'formorder_pa_sito_view',$data);
	}

	public function save_addorderpa_sito() {
		if ($this->request->getPost('save')) {

			$this->mpenunjang->save_add_orderpasito();	
			session()->setFlashdata('message', 'Simpan Data Sukses');
			return redirect()->to(base_url('laboratorium/formorderpa_sito?s='.$this->request->getPost('txtjenis_layanan').'&idx='.$this->request->getPost('txtidxdaftar').'&idp='.$this->request->getPost('txtidxpasien').'&khash='.$this->request->getPost('txtkhash').''));
		}
	}

	//s : save periksa pa sito
	public function save_periksapa_sito() {
		if ($this->request->getPost('Submit')) {
			$this->db->transBegin();
			try {
			$fpost = $this->request->getPost();
			$idxdaftar = @$fpost['txtidxdaftar'];
			$idxpasien = @$fpost['txtidxpasien'];
			$fiksasi = hand_checkbox(@$fpost['selfiksasi']);
			$tglorder = date_saveto_db($fpost['txttgl_order']);
			$tglperiksa = date_saveto_db($fpost['txttgl_periksa']);
		
 
			if (is_array(@$fpost['txtkodejasa'])):
			$kodejasa1 = array();
			foreach(@$fpost['txtkodejasa'] as $kodejasa) {
				$kodejasa1[] = $kodejasa;
			}
			endif;
 
			if (is_array(@$fpost['txtqty'])):
			$qty1 = array();
			foreach(@$fpost['txtqty'] as $qty) {
				$qty1[] = $qty;
			}
			endif;
 
			if (is_array(@$fpost['txttarif'])):
				$tarif1 = array();
				foreach(@$fpost['txttarif'] as $tarif) {
					$tarif1[] = $tarif;
				}
			endif;
 
			if (@$fpost['txtkddokter'] && is_array(@$fpost['txtkddokter'])):
			$kddokter1 = array();
			foreach(@$fpost['txtkddokter'] as $kddokter) {
				$kddokter1[] = $kddokter;
			}
			endif;
 
			if (@$fpost['txtdrpengirim'] && is_array(@$fpost['txtdrpengirim'])):
				$drpengirim1 = array();
				foreach(@$fpost['txtdrpengirim'] as $drpengirim) {
					$drpengirim1[] = $drpengirim;
				}
			endif;
 
			if (is_array(@$fpost['txtcatatan_add'])):
			$catatan1 = array();
			foreach(@$fpost['txtcatatan_add'] as $catatan) {
				$catatan1[] = $catatan;
			}
			endif;
			
			if (is_array(@$fpost['txtidruang'])):
			$idruang1 = array();
			foreach(@$fpost['txtidruang'] as $idruang) {
				$idruang1[] = $idruang;
			}
			endif;
			
			if (is_array(@$fpost['txtnott'])):
			$nott1 = array();
			foreach(@$fpost['txtnott'] as $nott) {
				$nott1[] = $nott;
			}
			endif;
 
				$ip	= get_ip();
				$kdcarabayar=$fpost['txtkdcarabayar'];
				if ($kdcarabayar==2) {
				$kelompok_pasien = 2;
				$status_bayar = 'LUNAS';
				$is_lunas = 1;
				$selesai = datenow();
			} else if ($kdcarabayar==7) {
				$kelompok_pasien = 3;
				$status_bayar = 'BELUM';
				$is_lunas = 0;
				$selesai = '';
			} else {
				$kelompok_pasien = 1;
				$status_bayar = 'BELUM';
				$is_lunas = 0;
				$selesai = '';
			}
			$jml_kode	= count(@$fpost['txtkodejasa']) ?? 0;
			$sql_nourut = $this->mpenunjang->getmax_nomer_penunjang(date('ym'),1);
			if ($sql_nourut->getNumRows() > 0 ) {
				$dat_nourut = $sql_nourut->getResultArray();
				$nourut = $dat_nourut[0]['maxno'] + 1;
				$nolab = date('ym').$nourut;
			} else {
				$nourut = 1;
				$nolab = date('ym').$nourut;
				$this->mpenunjang->ins_nomer_penunjang($nourut,1);
			}
			
			for($i=0; $i<$jml_kode; $i++):
		  // insert t_orderlab with process status
			$data_ins[$i] = array('KODEJASA'=>$kodejasa1[$i],
				'QTY'=>$qty1[$i],
				'TARIFRS'=>$tarif1[$i],
				'IDXDAFTAR'=>trim(@$fpost['txtidxdaftar']),
				'IDXPASIEN'=>trim(@$fpost['txtidxpasien']),
				'TANGGAL_ORDER'=>$tglorder,
				'KDDOKTER'=>@$kddokter1[$i],
				'STATUSID'=>'1',
				'PETUGAS'=>session()->get('idp'),
				'JENIS'=>@$fpost['seljenis'],
				'CREATED_BY'=>session()->get('idp'),
				'JENIS_LAYANAN'=>trim(@$fpost['txtjenis_layanan']),
				'DRPENGIRIM'=>@$drpengirim1[$i],
				'CARABAYAR' =>@$fpost['txtkdcarabayar'],
				'DIAGNOSA'=>trim(@$fpost['txtdiag']),
				'KET'=>trim(@$fpost['txtalasan_permintaan']),
				'CATATAN_ADDORDER'=>@$catatan1[$i],
				'IDRUANG'=>@$idruang1[$i],
				'NOTT'=>@$nott1[$i],
				'KHASH'=>@$fpost['txtkhash'],
				'TGL_MULAI'=>$tglperiksa,
				'NOPERIKSA'=>trim($fpost['txtno_periksa']),
				'IP'=>$ip,
				'KELAS'=>trim(@$fpost['txtkelas']),
				'NOLAB'=>$nolab,
				'JENIS_PA'=>'1',
				'LOKASI_SPESIMEN'=>@$fpost['txtlokasi_spesimen'],
				'FIKSASI'=>@$fiksasi,
				'PEMERIKSAAN_SEBELUMNYA'=>@$fpost['txtpemeriksaan_sebelumnya'],
				'JENIS_TINDAKAN'=>@$fpost['txtjenis_tindakan'],
				'TGLPENGAMBILAN'=>date_saveto_db($fpost['txttgl_pengambilan']),
				'CREATED_DATE'=>datenow()
			 );
			 	//print_r($data_ins[$i]);
				//exit();
				$this->db->table('t_orderpa')->insert($data_ins[$i]);
			 
			 	//insert billing detail
				$kdpoly = (trim(@$fpost['txtjenis_layanan'])=='4')?'':@$idruang1[$i];
				$data_ins_bill = array('IDTARIF'=>$kodejasa1[$i],
				'NORAWAT'=>@$fpost['txtnorawat'],
				'ID_ADMISSION'=>@$id_admission,
				'IDXDAFTAR'=>$idxdaftar,
				'IDXPASIEN'=>$idxpasien,
				'KDPOLY'=>@$kdpoly,
				'IDRUANG'=>@$idruang1[$i],
				'NOTT'=>@$nott1[$i],
				'TGL_BAYAR'=>curdate(),
				'SHIFT'=>1,
				'PETUGAS_INPUT'=>session()->get('idp'),
				'MULAI'=>datenow(),
				'SELESAI'=>$selesai,
				'STATUS'=>$status_bayar,
				'CARABAYAR'=>@$fpost['txtkdcarabayar'],
				'UNIT'=>29,
				'QTY'=>$qty1[$i],
				'TARIFRS'=>$tarif1[$i],
				'KDDOKTER'=>@$kddokter1[$i],
				'JENIS_LAYANAN'=>trim(@$fpost['txtjenis_layanan']),
				'CREATED_BY'=>session()->get('idp'),
				'CREATED_DATE'=>datenow()
				);
				
				$this->db->table('t_billing_detail')->insert($data_ins_bill);
			

		  
		endfor;
		
			// update tmp_cartorderlab with STATUSID=2
			$this->db->query("update tmp_cartorderpa set STATUSID='2',KET='".trim(@$fpost['txtalasan_permintaan'])."',TGLDAFTAR='".$tglorder."',
			JENIS='".@$fpost['seljenis']."',DIAGNOSA='".@$fpost['txtdiag']."',LOKASI_SPESIMEN='".@$fpost['txtlokasi_spesimen']."',FIKSASI='".@$fiksasi."',
			PEMERIKSAAN_SEBELUMNYA='".@$fpost['txtpemeriksaan_sebelumnya']."',JENIS_TINDAKAN='".@$fpost['txtjenis_tindakan']."',TGLPENGAMBILAN='".date_saveto_db($fpost['txttgl_pengambilan'])."',
			TGL_MULAI_PERIKSA='".$tglperiksa."',NOPERIKSA='".trim($this->request->getPost('txtno_periksa'))."' where STATUSID!=0 and KHASH='".$fpost['txtkhash']."' and JENIS_PA='1'");
			
			$this->db->query("update no_penunjang set nomer='".$nourut."' where tanggal='".date('ym')."' and jenis='1'");

			//update billing bayar

			 $qtot = $this->db->query("select SUM(KERINGANAN) keringanan,SUM(TARIFRS) totaltarif from t_billing_detail where NORAWAT ='".$fpost['txtnorawat']."'  and IDXDAFTAR='".$idxdaftar."'");
		   $rtot = $qtot->getResultArray();
		   $tot_keringanan = $rtot[0]['keringanan'];
		   $tottarifs = $rtot[0]['totaltarif'];
		   $jmbayar = $tottarifs - $tot_keringanan;
		  
			$data_bayar  = array('IDXPASIEN' =>$idxpasien,
				'IDXDAFTAR' =>$idxdaftar,
				'NORAWAT' =>@$fpost['txtnorawat'],
				'TOTTARIFRS' =>@$tottarifs,
				'TOTCOSTSHARING'=> @$tot_keringanan,
				'CARABAYAR' =>@$fpost['txtkdcarabayar'],
				'JMBAYAR'=>$jmbayar,
				'SHIFT'=>1, 
				'UNIT'=>29,
				'LUNAS'=>$is_lunas,
				'STATUS' => $status_bayar,
				'TGLBAYAR'=>curdate(),
				'JAMBAYAR'=>datenow(),
				'MOD_DATE'=>datenow(),
				'MOD_BY'=>session()->get('idp')
			);

				$this->db->table('t_billing')->where('NORAWAT',@$fpost['txtnorawat'])->update($data_bayar);
 
			$this->db->transCommit();
			} catch(\Exception $e){
			$this->db->transRollback();
			return $e->getMessage();
			}
 
		
			session()->setFlashdata('message', 'Simpan Data Sukses, Cek Data di Pemeriksaan PA Sitologi');
			return redirect()->to(base_url('laboratorium/formorderpa_sito?s='.$this->request->getPost('txtjenis_layanan').'&idx='.$this->request->getPost('txtidxdaftar').'&idp='.$this->request->getPost('txtidxpasien').'&khash='.$this->request->getPost('txtkhash').''));
		}
	}
	//e : save periksa pa sito

	//s: batal order pa 
	public function batal_order_all_pa() {
	
		if ($this->request->getPost('kode') && is_numeric($this->request->getPost('kode')) && $this->request->getPost('khash')):
		
		$this->db->query("update tmp_cartorderpa set STATUSID='0',MOD_DATE='".datenow()."',MOD_BY='".session()->get('idp')."' where 
		IDXDAFTAR='".$this->request->getPost('kode')."' and KHASH='".$this->request->getPost('khash')."'");
		
		endif;
	}
		
	
	public function batal_order_pa() {
		if ($this->request->getPost('kode') && is_numeric($this->request->getPost('kode'))):
		
		$this->db->query("update tmp_cartorderpa set STATUSID='0',MOD_DATE='".datenow()."',MOD_BY='".session()->get('idp')."' 
		where IDXORDER='".$this->request->getPost('kode')."'");
		
		endif;	
	}
	//e: batal order pa 

	//s: pemeriksaan pa sito
	public function listpemeriksaanpa_sito() {
		$data['menuid'] = $menuid = 586;

		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
			exit();
		}
		if (!$this->mapp->have_menu_access(session()->get('levelid'), $menuid)) {
			return redirect()->to(''.base_url('warning/alert/2').'');
		}
		$data['menunav'] = $this->lapp->menu_navigation(121);
		$data['content_title'] = 'Pemeriksaan PA Sitologi';
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['main_content'] = '';
		$data['add_js'] ='';
		
		return view($this->vfolder.'pemeriksaan_pa_sito_view',$data);
	}

	//s : hasil pa sito
  public function hasilpa_sito()
    {
    $data['menuid'] = $menuid = 586;
		
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
			exit();
		}

		if (!$this->mapp->have_menu_access(session()->get('levelid'), $menuid)) {
			return redirect()->to(''.base_url('warning/alert/2').'');
		}

        $data['content_title']='Upload Hasil PA';
		$data['menunav'] = $this->lapp->menu_navigation(121);
        $data['breadcrumb']=$this->lapp->breadcrumb($menuid);
        $data['add_js'] = '
        $(\'input#btndel\').on(\'click\',function (){

	     if(confirm(\'Apakah Kamu mau menghapus data ini?\')){
		var kode 	= $(this).attr(\'kode\');
		$.post(\''.base_url('laboratorium/del_filepa').'\',{kode:kode},function(data){
			window.location="'.base_url('laboratorium/hasilpa_sito?s='.$this->request->getGet('s').'&idx='.$this->request->getGet('idx').'&idp='.$this->request->getGet('idp').'&khash='.$this->request->getGet('khash').'').'";
		});
	    }
	    });';
       return view($this->vfolder.'hasilpemeriksaan_pasito_view',$data);
    }

    public function do_upload_pasito() {
        if (!isset($_FILES["item_file"]['name']))
            die ("Error: no files uploaded!");
        $output='';
        
        $file_count = count($_FILES["item_file"]['name']);

        if (is_array($this->request->getPost('txtcaption'))):
            $caption1 = array();
            foreach($this->request->getPost('txtcaption') as $caption) {
                $caption1[] = $caption;
            }
        endif;

        $output .= $file_count . " terupload...";

        if(count($_FILES["item_file"]['name'])>0) { 

            for($j=0; $j < count($_FILES["item_file"]['name']); $j++) { 

                $filen = $_FILES["item_file"]['name'][$j];
                $newfile = $this->request->getPost('txtjenis_layanan').'_'.$this->request->getPost('txtidxdaftar').'_'.$this->request->getPost('txtidxpasien').'_'.date('s').cleanteks($filen);

                if ($filen!="")
                {

                    //$path = "uploads/" . $filen;
                    $datenow = date('Ymd');
                    $foldername = UPLOAD_PATH.'files/lab/'.$datenow;
                    createDir_2($foldername);
                    $path = UPLOAD_PATH.'files/lab/'.$datenow .'/'.$newfile;

                    $folder_thumb = UPLOAD_PATH.'files/lab/'.$datenow.'/thumb/';
                    createDir_2($folder_thumb);

                   /* $foldername = date('Ymd');
                    $namafile	= date('Ymd').'-'.$_GET['idx'].'-'.$_GET['nomr'];*/
                    

                    if(@move_uploaded_file($_FILES["item_file"]['tmp_name']["$j"],$path)) {
						 $file_ext = pathinfo($newfile);
                        if (strtolower($file_ext['extension'])!='pdf') {
							$this->lapp->imgresize($path,$folder_thumb.'t_'.$newfile,"100","250",$str='');
						
						}
                        $output.= "File# ".($j+1)." ($filen) upload sukses!,";

						$data_ins_file  = [
							'IDXPASIEN'=>$this->request->getPost('txtidxpasien'),
							'IDXDAFTAR'=>$this->request->getPost('txtidxdaftar'),
							'UPLOAD_PATH'=>$datenow,
							'UPLOAD_FILE'=>$newfile,
							'CAPTION'=>$caption1[$j],
							'CREATED_BY'=>session()->get('idp'),
							'CREATED_DATE'=>datenow(),
							'STATUSID'=>1,
							'JENIS_PA'=>'1'
						];
						$this->db->table('t_orderpa_file')->insert($data_ins_file);

            // $this->db->query("update t_orderpa set STATUSID=2,NOPERIKSA='".trim($this->request->getPost('txtnoperiksa'))."',
						// TGL_SELESAI='".trim($this->request->getPost('txttgl_periksa'))."' where KHASH='".$this->request->getPost('txtkhash')."' and JENIS_PA='1' AND STATUSID!=0");
					
                    } else
                    {
                        $output.=  "Error saat file upload!";
                    }
                }

            }
				$this->db->table('t_orderpa')->set([
							'STATUSID'     => 2,
							'NOPERIKSA'    => trim(@$this->request->getPost('txtnoperiksa')),
							'TGL_SELESAI'  => date_saveto_db(trim($this->request->getPost('txttgl_periksa'))),
					])
					->where('KHASH', $this->request->getPost('txtkhash'))
					->where('JENIS_PA', '1')
					->where('STATUSID !=', 0)
					->update();
									
			session()->setFlashdata('message', $output);
			return redirect()->to(base_url('laboratorium/hasilpa_sito?s='.$this->request->getPost('txtjenis_layanan').'&idx='.$this->request->getPost('txtidxdaftar').'&idp='.$this->request->getPost('txtidxpasien').'&khash='.$this->request->getPost('txtkhash').''));
           
        }
    }

	public function progress_upload_pa() {
			$data['add_js'] = '';
			return view($this->vfolder.'progress_upload',$data);
	}

	public function del_filepa() {
			if ($this->request->getPost('kode') && is_numeric($this->request->getPost('kode'))):
					$this->db->query("update t_orderpa_file set STATUSID='0',
		MOD_DATE='".datenow()."',
		MOD_BY='".session()->get('idp')."' 
		where ID='".$this->request->getPost('kode')."'");

			endif;
	}

	
	//s: save hasil pa sito
	public function save_hasil_pasito() {
		if ($this->request->getPost('save')) {
			$this->mpenunjang->save_hasil_pasito();
			session()->setFlashdata('message', 'Simpan Data Sukses');
			return redirect()->to(base_url('laboratorium/hasilpa_sito?s='.$this->request->getPost('txtjenis_layanan').'&idx='.$this->request->getPost('txtidxdaftar').'&idp='.$this->request->getPost('txtidxpasien').'&khash='.$this->request->getPost('txtkhash').''));
		}
	}
	
	public function hapus_hasilpa() {
		if ($this->request->getPost('kode') && is_numeric($this->request->getPost('kode'))):
		
		$this->db->query("update t_hasilpa set STATUSID='0',MOD_DATE='".datenow()."',MOD_BY='".session()->get('idp')."' where ID='".$this->request->getPost('kode')."'");
		
		endif;	
	}
	//e: save_hasil_pa sito	
	//e: pemeriksaan pa sitologi

  //s: permintaan pa Histopatologi
	public function listorderpa_histo() {

		$data['menuid'] = $menuid = 639;

		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
			exit();
		}

		if (!$this->mapp->have_menu_access(session()->get('levelid'), $menuid)) {
			return redirect()->to(''.base_url('warning/alert/2').'');
		}
		$data['menunav'] = $this->lapp->menu_navigation(121);
		$data['content_title'] = 'Permintaan PA Histopatologi';
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['main_content'] = '';
		$data['add_js'] ='';
		$data['add_js'] .=$this->lapp->js_dt_batal_3(base_url('laboratorium/batal_order_all_pa'),base_url('laboratorium/listorderpa_histo'),'btndel_all');
		
		
		return view($this->vfolder.'order_pa_histo_view',$data);
	}
	//e: permintaan pa histopatologi

	public function formorderpa_histo() {
		$data['menuid'] = $menuid = 639;

		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
			exit();
		}

		if (!$this->mapp->have_menu_access(session()->get('levelid'), $menuid)) {
			return redirect()->to(''.base_url('warning/alert/2').'');
		}
		$data['menunav'] = $this->lapp->menu_navigation(121);
		$data['content_title'] = 'Permintaan PA Histopatologi';
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['main_content'] = '';
		$data['add_js'] ='';

		return view($this->vfolder.'formorder_pa_histo_view',$data);
	}

	public function save_addorderpa_histo() {
		if ($this->request->getPost('save')) {

			$this->mpenunjang->save_add_orderpahisto();	
 
			session()->setFlashdata('message', 'Simpan Data Sukses');
			return redirect()->to(base_url('laboratorium/formorderpa_histo?s='.$this->request->getPost('txtjenis_layanan').'&idx='.$this->request->getPost('txtidxdaftar').'&idp='.$this->request->getPost('txtidxpasien').'&khash='.$this->request->getPost('txtkhash').''));
		}
	}

	//s : save periksa pa histo
	public function save_periksapa_histo() {
	if ($this->request->getPost('Submit')) {
			$this->db->transBegin();
			try {
			$fpost = $this->request->getPost();
			$idxdaftar = @$fpost['txtidxdaftar'];
			$idxpasien = @$fpost['txtidxpasien'];
			$fiksasi = hand_checkbox(@$fpost['selfiksasi']);
			$tglorder = date_saveto_db($fpost['txttgl_order']);
			$tglperiksa = date_saveto_db($fpost['txttgl_periksa']);
 
			if (is_array(@$fpost['txtkodejasa'])):
			$kodejasa1 = array();
			foreach(@$fpost['txtkodejasa'] as $kodejasa) {
				$kodejasa1[] = $kodejasa;
			}
			endif;
 
			if (is_array(@$fpost['txtqty'])):
			$qty1 = array();
			foreach(@$fpost['txtqty'] as $qty) {
				$qty1[] = $qty;
			}
			endif;
 
			if (is_array(@$fpost['txttarif'])):
				$tarif1 = array();
				foreach(@$fpost['txttarif'] as $tarif) {
					$tarif1[] = $tarif;
				}
			endif;
 
			if (@$fpost['txtkddokter'] && is_array(@$fpost['txtkddokter'])):
			$kddokter1 = array();
			foreach(@$fpost['txtkddokter'] as $kddokter) {
				$kddokter1[] = $kddokter;
			}
			endif;
 
			if (@$fpost['txtdrpengirim'] && is_array(@$fpost['txtdrpengirim'])):
				$drpengirim1 = array();
				foreach(@$fpost['txtdrpengirim'] as $drpengirim) {
					$drpengirim1[] = $drpengirim;
				}
			endif;
 
			if (is_array(@$fpost['txtcatatan_add'])):
			$catatan1 = array();
			foreach(@$fpost['txtcatatan_add'] as $catatan) {
				$catatan1[] = $catatan;
			}
			endif;
			
			if (is_array(@$fpost['txtidruang'])):
			$idruang1 = array();
			foreach(@$fpost['txtidruang'] as $idruang) {
				$idruang1[] = $idruang;
			}
			endif;
			
			if (is_array(@$fpost['txtnott'])):
			$nott1 = array();
			foreach(@$fpost['txtnott'] as $nott) {
				$nott1[] = $nott;
			}
			endif;
 
				$ip	= get_ip();
				$kdcarabayar=$fpost['txtkdcarabayar'];
				if ($kdcarabayar==2) {
				$kelompok_pasien = 2;
				$status_bayar = 'LUNAS';
				$is_lunas = 1;
				$selesai = datenow();
			} else if ($kdcarabayar==7) {
				$kelompok_pasien = 3;
				$status_bayar = 'BELUM';
				$is_lunas = 0;
				$selesai = '';
			} else {
				$kelompok_pasien = 1;
				$status_bayar = 'BELUM';
				$is_lunas = 0;
				$selesai = '';
			}
			$jml_kode	= count(@$fpost['txtkodejasa']) ?? 0;
			$sql_nourut = $this->mpenunjang->getmax_nomer_penunjang(date('ym'),1);
			if ($sql_nourut->getNumRows() > 0 ) {
				$dat_nourut = $sql_nourut->getResultArray();
				$nourut = $dat_nourut[0]['maxno'] + 1;
				$nolab = date('ym').$nourut;
			} else {
				$nourut = 1;
				$nolab = date('ym').$nourut;
				$this->mpenunjang->ins_nomer_penunjang($nourut,1);
			}
			
			for($i=0; $i<$jml_kode; $i++):
		  // insert t_orderlab with process status
			$data_ins[$i] = array('KODEJASA'=>$kodejasa1[$i],
				'QTY'=>$qty1[$i],
				'TARIFRS'=>$tarif1[$i],
				'IDXDAFTAR'=>trim(@$fpost['txtidxdaftar']),
				'IDXPASIEN'=>trim(@$fpost['txtidxpasien']),
				'TANGGAL_ORDER'=>$tglorder,
				'KDDOKTER'=>@$kddokter1[$i],
				'STATUSID'=>'1',
				'PETUGAS'=>session()->get('idp'),
				'JENIS'=>@$fpost['seljenis'],
				'CREATED_BY'=>session()->get('idp'),
				'JENIS_LAYANAN'=>trim(@$fpost['txtjenis_layanan']),
				'DRPENGIRIM'=>@$drpengirim1[$i],
				'DIAGNOSA'=>trim(@$fpost['txtdiag']),
				'KET'=>trim(@$fpost['txtalasan_permintaan']),
				'CATATAN_ADDORDER'=>@$catatan1[$i],
				'IDRUANG'=>@$idruang1[$i],
				'NOTT'=>@$nott1[$i],
				'KHASH'=>@$fpost['txtkhash'],
				'TGL_MULAI'=>$tglperiksa,
				'NOPERIKSA'=>trim($fpost['txtno_periksa']),
				'IP'=>$ip,
				'KELAS'=>trim(@$fpost['txtkelas']),
				'NOLAB'=>$nolab,
				'JENIS_PA'=>'2',
				'LOKASI_SPESIMEN'=>@$fpost['txtlokasi_spesimen'],
				'FIKSASI'=>@$fiksasi,
				'PEMERIKSAAN_SEBELUMNYA'=>@$fpost['txtpemeriksaan_sebelumnya'],
				'JENIS_TINDAKAN'=>@$fpost['txtjenis_tindakan'],
				'TGLPENGAMBILAN'=>date_saveto_db($fpost['txttgl_pengambilan']),
				'CREATED_DATE'=>datenow()
			 );
			 	//print_r($data_ins[$i]);
				//exit();
				$this->db->table('t_orderpa')->insert($data_ins[$i]);
			 
			 	//insert billing detail
				$kdpoly = (trim(@$fpost['txtjenis_layanan'])=='4')?'':@$idruang1[$i];
				$data_ins_bill = array('IDTARIF'=>$kodejasa1[$i],
				'NORAWAT'=>@$fpost['txtnorawat'],
				'ID_ADMISSION'=>@$id_admission,
				'IDXDAFTAR'=>$idxdaftar,
				'IDXPASIEN'=>$idxpasien,
				'KDPOLY'=>@$kdpoly,
				'IDRUANG'=>@$idruang1[$i],
				'NOTT'=>@$nott1[$i],
				'TGL_BAYAR'=>curdate(),
				'SHIFT'=>1,
				'PETUGAS_INPUT'=>session()->get('idp'),
				'MULAI'=>datenow(),
				'SELESAI'=>$selesai,
				'STATUS'=>$status_bayar,
				'CARABAYAR'=>@$fpost['txtkdcarabayar'],
				'UNIT'=>29,
				'QTY'=>$qty1[$i],
				'TARIFRS'=>$tarif1[$i],
				'KDDOKTER'=>@$kddokter1[$i],
				'JENIS_LAYANAN'=>trim(@$fpost['txtjenis_layanan']),
				'CREATED_BY'=>session()->get('idp'),
				'CREATED_DATE'=>datenow()
				);
				
				$this->db->table('t_billing_detail')->insert($data_ins_bill);
			

		  
		endfor;
		
			// update tmp_cartorderlab with STATUSID=2
			$this->db->query("update tmp_cartorderpa set STATUSID='2',KET='".trim(@$fpost['txtalasan_permintaan'])."',TGLDAFTAR='".$tglorder."',
			JENIS='".@$fpost['seljenis']."',DIAGNOSA='".@$fpost['txtdiag']."',LOKASI_SPESIMEN='".@$fpost['txtlokasi_spesimen']."',FIKSASI='".@$fiksasi."',
			PEMERIKSAAN_SEBELUMNYA='".@$fpost['txtpemeriksaan_sebelumnya']."',JENIS_TINDAKAN='".@$fpost['txtjenis_tindakan']."',TGLPENGAMBILAN='".date_saveto_db($fpost['txttgl_pengambilan'])."',
			TGL_MULAI_PERIKSA='".$tglperiksa."',NOPERIKSA='".trim($this->request->getPost('txtno_periksa'))."' where STATUSID!=0 and KHASH='".$fpost['txtkhash']."' and JENIS_PA='2'");
			
			$this->db->query("update no_penunjang set nomer='".$nourut."' where tanggal='".date('ym')."' and jenis='1'");

			//update billing bayar

			 $qtot = $this->db->query("select SUM(KERINGANAN) keringanan,SUM(TARIFRS) totaltarif from t_billing_detail where NORAWAT ='".$fpost['txtnorawat']."'  and IDXDAFTAR='".$idxdaftar."'");
		   $rtot = $qtot->getResultArray();
		   $tot_keringanan = $rtot[0]['keringanan'];
		   $tottarifs = $rtot[0]['totaltarif'];
		   $jmbayar = $tottarifs - $tot_keringanan;
		  
			$data_bayar  = array('IDXPASIEN' =>$idxpasien,
				'IDXDAFTAR' =>$idxdaftar,
				'NORAWAT' =>@$fpost['txtnorawat'],
				'TOTTARIFRS' =>@$tottarifs,
				'TOTCOSTSHARING'=> @$tot_keringanan,
				'CARABAYAR' =>@$fpost['txtkdcarabayar'],
				'JMBAYAR'=>$jmbayar,
				'SHIFT'=>1, 
				'UNIT'=>29,
				'LUNAS'=>$is_lunas,
				'STATUS' => $status_bayar,
				'TGLBAYAR'=>curdate(),
				'JAMBAYAR'=>datenow(),
				'MOD_DATE'=>datenow(),
				'MOD_BY'=>session()->get('idp')
			);

				$this->db->table('t_billing')->where('NORAWAT',@$fpost['txtnorawat'])->update($data_bayar);
 
			$this->db->transCommit();
			} catch(\Exception $e){
			$this->db->transRollback();
			return $e->getMessage();
			}
 
		
			session()->setFlashdata('message', 'Simpan Data Sukses, Cek Data di Pemeriksaan PA Sitologi');
			return redirect()->to(base_url('laboratorium/formorderpa_histo?s='.$this->request->getPost('txtjenis_layanan').'&idx='.$this->request->getPost('txtidxdaftar').'&idp='.$this->request->getPost('txtidxpasien').'&khash='.$this->request->getPost('txtkhash').''));
		}
	}
	//e : save periksa pa histo

	// //s: batal order pa histo
	// public function batal_order_all_pa_histo() {
	
	// 	if ($this->request->getPost('kode') && is_numeric($this->request->getPost('kode')) && $this->request->getPost('khash')):
		
	// 	$this->db->query("update tmp_cartorderpa set STATUSID='0',MOD_DATE='".datenow()."',MOD_BY='".session()->get('idp')."' where 
	// 	IDXDAFTAR='".$this->request->getPost('kode')."' and KHASH='".$this->request->getPost('khash')."'");
		
	// 	endif;
	// 	}
		
	
	// 	public function batal_order_pa_histo() {
	// 	if ($this->request->getPost('kode') && is_numeric($this->request->getPost('kode'))):
		
	// 	$this->db->query("update tmp_cartorderpa set STATUSID='0',MOD_DATE='".datenow()."',MOD_BY='".session()->get('idp')."' 
	// 	where IDXORDER='".$this->request->getPost('kode')."'");
		
	// 	endif;	
	// }
	// //e: batal order pa histo

	//s: pemeriksaan pa histo
	public function listpemeriksaanpa_histo() {
		$data['menuid'] = $menuid = 640;
		if (!$this->mapp->have_menu_access(session()->get('levelid'), $menuid)) {
			return redirect()->to(''.base_url('warning/alert/2').'');
		}
		$data['menunav'] = $this->lapp->menu_navigation(121);
		$data['content_title'] = 'Pemeriksaan PA Histopatologi';
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['main_content'] = '';
		$data['add_js'] ='';
		
		return view($this->vfolder.'pemeriksaan_pa_histo_view',$data);
	}

	//s : hasil pa sito
  public function hasilpa_histo()
    {
        $data['menuid'] = $menuid = 640;
		if (!$this->mapp->have_menu_access(session()->get('levelid'), $menuid)) {
			return redirect()->to(''.base_url('warning/alert/2').'');
		}

        $data['content_title']='Upload Hasil PA Histopatologi';
		$data['menunav'] = $this->lapp->menu_navigation(121);
        $data['breadcrumb']=$this->lapp->breadcrumb($menuid);
        $data['add_js'] = '
        $(\'input#btndel\').on(\'click\',function (){

	     if(confirm(\'Apakah Kamu mau menghapus data ini?\')){
		var kode 	= $(this).attr(\'kode\');
		$.post(\''.base_url('laboratorium/del_filepa').'\',{kode:kode},function(data){
			window.location="'.base_url('laboratorium/hasilpa_histo?s='.$this->request->getGet('s').'&idx='.$this->request->getGet('idx').'&idp='.$this->request->getGet('idp').'&khash='.$this->request->getGet('khash').'').'";
		});
	    }
	    });';
       return view($this->vfolder.'hasilpemeriksaan_pahisto_view',$data);
    }

    public function do_upload_pahisto() {
      if (!isset($_FILES["item_file"]['name']))
        die ("Error: no files uploaded!");
        $output='';
        
        $file_count = count($_FILES["item_file"]['name']);

        if (is_array($this->request->getPost('txtcaption'))):
            $caption1 = array();
            foreach($this->request->getPost('txtcaption') as $caption) {
                $caption1[] = $caption;
            }
        endif;

        $output .= $file_count . " terupload...";

        if(count($_FILES["item_file"]['name'])>0) { 

            for($j=0; $j < count($_FILES["item_file"]['name']); $j++) { 

							$filen = $_FILES["item_file"]['name'][$j];
							$newfile = $this->request->getPost('txtjenis_layanan').'_'.$this->request->getPost('txtidxdaftar').'_'.$this->request->getPost('txtidxpasien').'_'.date('s').cleanteks($filen);

							if ($filen!="")
							{

								//$path = "uploads/" . $filen;
								$datenow = date('Ymd');
								$foldername = UPLOAD_PATH.'files/lab/'.$datenow;
								createDir_2($foldername);
								$path = UPLOAD_PATH.'files/lab/'.$datenow .'/'.$newfile;

								$folder_thumb = UPLOAD_PATH.'files/lab/'.$datenow.'/thumb/';
								createDir_2($folder_thumb);

								/* $foldername = date('Ymd');
								$namafile	= date('Ymd').'-'.$_GET['idx'].'-'.$_GET['nomr'];*/
								

								if (@move_uploaded_file($_FILES["item_file"]['tmp_name']["$j"],$path)) {
						 			$file_ext = pathinfo($newfile);
                    if (strtolower($file_ext['extension'])!='pdf') {
											$this->lapp->imgresize($path,$folder_thumb.'t_'.$newfile,"100","250",$str='');
						
										}
                      $output.= "File# ".($j+1)." ($filen) upload sukses!,";

									$data_ins_file  = [
										'IDXPASIEN'=>$this->request->getPost('txtidxpasien'),
										'IDXDAFTAR'=>$this->request->getPost('txtidxdaftar'),
										'UPLOAD_PATH'=>$datenow,
										'UPLOAD_FILE'=>$newfile,
										'CAPTION'=>$caption1[$j],
										'CREATED_BY'=>session()->get('idp'),
										'CREATED_DATE'=>datenow(),
										'STATUSID'=>1,
										'JENIS_PA'=>'2'
									];
									$this->db->table('t_orderpa_file')->insert($data_ins_file);

                    
						// $this->db->query("update t_orderpa set STATUSID=2,NOPERIKSA='".trim($this->request->getPost('txtnoperiksa'))."',
						// TGL_SELESAI='".trim($this->request->getPost('txttgl_periksa'))."' where KHASH='".$this->request->getPost('txtkhash')."'
						// and JENIS_PA='2' AND STATUSID!=0");


                } else {
                  $output.=  "Error saat file upload!";
                }
            } //e: for

        } //e: count


				$this->db->table('t_orderpa')->set([
						'STATUSID'     => 2,
						'NOPERIKSA'    => trim(@$this->request->getPost('txtnoperiksa')),
						'TGL_SELESAI'  => date_saveto_db(trim($this->request->getPost('txttgl_periksa'))),
				])
				->where('KHASH', $this->request->getPost('txtkhash'))
				->where('JENIS_PA', '2')
				->where('STATUSID !=', 0)
				->update();
				session()->setFlashdata('message', $output);
				return redirect()->to(base_url('laboratorium/hasilpa_histo?s='.$this->request->getPost('txtjenis_layanan').'&idx='.$this->request->getPost('txtidxdaftar').'&idp='.$this->request->getPost('txtidxpasien').'&khash='.$this->request->getPost('txtkhash').''));
						
      }
    }

    public function progress_upload_pa_histo() {
        $data['add_js'] = '';
       return view($this->vfolder.'progress_upload',$data);
    }

    public function del_filepa_histo() {
        if ($this->request->getPost('kode') && is_numeric($this->request->getPost('kode'))):
            $this->db->query("update t_orderpa_file set STATUSID='0',
			MOD_DATE='".datenow()."',
			MOD_BY='".session()->get('idp')."' 
			where ID='".$this->request->getPost('kode')."'");

        endif;
    }

			//s: save hasil pa histo
	public function save_hasil_pahisto() {
		if ($this->request->getPost('save')) {
			$this->mpenunjang->save_hasil_pahisto();
			session()->setFlashdata('message', 'Simpan Data Sukses');
			return redirect()->to(base_url('laboratorium/hasilpa_histo?s='.$this->request->getPost('txtjenis_layanan').'&idx='.$this->request->getPost('txtidxdaftar').'&idp='.$this->request->getPost('txtidxpasien').'&khash='.$this->request->getPost('txtkhash').''));
		}
	}
	//e: pemeriksaan pa histopatologi


	//s : Laporan Kegiatan dan Layanan
	public function laporan_kegiatan_lab() {
		$menuid = 244;
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		if (!$this->mapp->have_menu_access(session()->get('levelid'), $menuid)) {
			return redirect()->to(base_url('warning/alert/2'));
		}

		$data['content_title'] = 'Laporan Kegiatan & Layanan Lab';
		$data['menunav'] =  $this->lapp->menu_navigation(121);
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['main_content'] = '';
		$data['add_js'] = '';
		
		return view($this->vfolder.'lap_kegiatanlayanan_view', $data);
	}

		public function lapkegiatanlab_getdata()
	{
		$this->mdt = new Mdt();
		$tbl = "t_orderlab a";
		$column_order = [null,'a.TGL_MULAI','b.NAMA_TARIF','c.NOMR','c.NAMA','c.ALAMAT','a.JENIS_LAYANAN','namaruang','e.NAMA','a.CREATED_BY'];
		$column_search = ['a.TGL_MULAI','b.NAMA_TARIF','c.NOMR','c.NAMA','c.ALAMAT','a.JENIS_LAYANAN','namaruang','e.NAMA','a.CREATED_BY'];
		$order = ['a.TGL_MULAI' => 'desc'];
		$addwhere = ['a.STATUSID!=' => '0'];
	
		
		if ($this->request->getPost()) {
			$lists = $this->mdt->get_dt_lapkegiatanlab($tbl,$column_search,$column_order,$order,$addwhere);
			$data = [];
			$no = $this->request->getPost("start");
			foreach ($lists as $arow) {
				$nott = ($arow->NOTT!='')?' / '.$arow->NOTT:'';
				$order_keluar = ($arow->ORDER_KELUAR==1)?'<span class="badge badge-info">Order Keluar</span>':'';
			
				$nama_petugas = ($arow->CREATED_BY!='')?html_decode($this->simrs->get_nama_karyawan($arow->CREATED_BY)):'';
				$no++;
				$row = [];
				$row[0] = $no;
				$row[1] = dateformatindo($arow->TGL_MULAI,92);
				$row[2] = $arow->NAMA_TARIF.$order_keluar;
				$row[3] = $arow->NOMR;
				$row[4] = html_decode($arow->namapx).' <span class="badge badge-primary">'.$arow->JENISKELAMIN.'</span>';
				$row[5] = $arow->ALAMAT;
				$row[6] = $arow->jenislayanan;
				$row[7] = $arow->namaruang.$nott;
				$row[8] = $arow->carabayar.' / '.$arow->kelasrawat;
				$row[9] = $nama_petugas;
			
				$data[] = $row;
			}
			$output = [
				"draw" => $this->request->getPost('draw'),
				"recordsTotal" => $this->mdt->count_all_lapkegiatanlab($tbl,$addwhere),
				"recordsFiltered" => $this->mdt->count_filtered_lapkegiatanlab($tbl,$column_search,$column_order,$order,$addwhere),
				"data" => $data
			];
			echo json_encode($output);
		}
	}

	public function laporan_kegiatan_pa() {
		$menuid = 599;
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		if (!$this->mapp->have_menu_access(session()->get('levelid'), $menuid)) {
			return redirect()->to(base_url('warning/alert/2'));
		}

		$data['content_title'] = 'Laporan Kegiatan & Layanan PA';
		$data['menunav'] =  $this->lapp->menu_navigation(121);
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['main_content'] = '';
		$data['add_js'] = '';
		
		return view($this->vfolder.'lap_kegiatanlayanan_pa_view', $data);
	}

	public function lapkegiatanpa_getdata()
	{
		$this->mdt = new Mdt();
		$tbl = "t_orderpa a";
		$column_order = [null,'a.TGL_MULAI','b.NAMA_TARIF','c.NOMR','c.NAMA','c.ALAMAT','a.JENIS_LAYANAN','namaruang','e.NAMA','a.CREATED_BY'];
		$column_search = ['a.TGL_MULAI','b.NAMA_TARIF','c.NOMR','c.NAMA','c.ALAMAT','a.JENIS_LAYANAN','namaruang','e.NAMA','a.CREATED_BY'];
		$order = ['a.TGL_MULAI' => 'desc'];
		$addwhere = ['a.STATUSID!=' => '0'];
	
		
		// if ($this->request->getPost()) {
			$lists = $this->mdt->get_dt_lapkegiatanpa($tbl,$column_search,$column_order,$order,$addwhere);
			$data = [];
			$no = $this->request->getPost("start");
			foreach ($lists as $arow) {
				$nott = ($arow->NOTT!='')?' / '.$arow->NOTT:'';
				
			
				$nama_petugas = ($arow->CREATED_BY!='')?html_decode($this->simrs->get_nama_karyawan($arow->CREATED_BY)):'';
				$no++;
				$row = [];
				$row[0] = $no;
				$row[1] = dateformatindo($arow->TGL_MULAI,92);
				$row[2] = $arow->NAMA_TARIF;
				$row[3] = $arow->NOMR;
				$row[4] = html_decode($arow->namapx).' <span class="badge badge-primary">'.$arow->JENISKELAMIN.'</span>';
				$row[5] = $arow->ALAMAT;
				$row[6] = $arow->jenislayanan;
				$row[7] = $arow->namaruang.$nott;
				$row[8] = $arow->carabayar.' / '.$arow->kelasrawat;
				$row[9] = $nama_petugas;
			
				$data[] = $row;
			}
			$output = [
				"draw" => $this->request->getPost('draw'),
				"recordsTotal" => $this->mdt->count_all_lapkegiatanpa($tbl,$addwhere),
				"recordsFiltered" => $this->mdt->count_filtered_lapkegiatanpa($tbl,$column_search,$column_order,$order,$addwhere),
				"data" => $data
			];
			echo json_encode($output);
		// }
	}
	//e: Laporan Kegiatan dan Layanan

	//s: cppt 
	public function cppt()
	{
		$menuid = 360;
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		if (!$this->mapp->have_menu_access(session()->get('levelid'), $menuid)) {
			return redirect()->to(base_url('warning/alert/2'));
		}

		$data['content_title'] = 'CPPT';
		$data['menunav'] =  $this->lapp->menu_navigation(121);
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['main_content'] = '';
		$data['add_js'] = '';
		
        return view($this->vfolder.'cppt_view',$data);
	}
	//s: cppt 

	//s: order keluar rs
	public function order_keluar()
	{
		$menuid = 196;
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		if (!$this->mapp->have_menu_access(session()->get('levelid'), $menuid)) {
			return redirect()->to(base_url('warning/alert/2'));
		}

		$data['content_title'] = 'Order Lab / PA Keluar RS';
		$data['menunav'] =  $this->lapp->menu_navigation(121);
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['main_content'] = '';
		$data['add_js'] = '';
		
        return view($this->vfolder.'order_keluar_view',$data);
	}

	public function tariflab_eksternal_getdata()
	{
		$this->mdt = new Mdt();
		$tbl = "v_tarif_aktif a";
		$column_order = ['a.NAMA_TARIF','a.ID','b.NAMA','c.NAMA','a.STATUSID'];
		$column_search = ['a.NAMA_TARIF','a.ID','b.NAMA','c.NAMA','a.STATUSID'];
		$order = ['a.NAMA_TARIF' => 'desc'];
		$addwhere = ' a.ID_KELOMPOK IN (35,36)';
		if ($this->request->getPost()) {
			$lists = $this->mdt->get_dt_tarif($tbl, $column_search, $column_order, $order, $addwhere);
			$data = [];
			$no = $this->request->getPost("start");
			foreach ($lists as $arow) {
				$no++;
				$row = [];
			  $nominal_tarif = $this->simrs->get_tarif_nominal($arow->ID,$this->request->getPost('idkelompok_pasien'));
			
				$row[0] = '<input type="checkbox" id="kodetarif" name="kodetarif[]"  style="transform: scale(1.3);" class="required" value="'.$arow->ID.'">';
				$row[1] = $arow->NAMA_TARIF;
				$row[2] = numformat($nominal_tarif);
				$data[] = $row;
			}
			$output = [
				"draw" => $this->request->getPost('draw'),
				"recordsTotal" => $this->mdt->count_all_tarif($tbl, $addwhere),
				"recordsFiltered" => $this->mdt->count_filtered_tarif($tbl, $column_search, $column_order, $order, $addwhere),
				"data" => $data
			];
			echo json_encode($output);
		} 
	}

	public function save_order_keluar()
	{
		if ($this->request->getPost('simpan') || $this->request->getPost('simpan1')) {
		  include (APPPATH.'Views/lab/forms/inc.post_order_keluar.php'); 
			session()->setFlashdata('message', 'Simpan Data Sukses');
			if ($this->request->getPost('simpan1')) {
				return redirect()->to(base_url('laboratorium/order_keluar'));
			} else {		
				return redirect()->to(base_url('laboratorium/listpemeriksaanlab'));	
			}
			 
		}
	}
	//s: order keluar RS 


}	//e : class