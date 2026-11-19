<?php
/* controller for Radiologi by irfani@gmail.com on 12 April 2023*/

namespace App\Controllers;
use App\Models\Mdt;
use App\Models\Mpenunjang;

class Radiologi extends SimrsController
{

	protected $db;

	public function __construct()
	{
		$this->db = db_connect();
		$this->mpenunjang = new Mpenunjang();
		$this->vfolder = 'radiologi/';
	}

	public function index()
	{
		return redirect()->to('/radiologi/listorderradiologi');
	}

	//s: order dari pendaftaran
	public function orderdaripendaftaran() {
		$data['menuid'] = $menuid = 197;
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
			exit();
		}

		if (!$this->mapp->have_menu_access(session()->get('levelid'), $menuid)) {
			return redirect()->to(base_url('warning/alert/2'));
		}

		$data['content_title'] = 'Order Radiologi  dari Pendaftaran';
		$data['menunav'] =  $this->lapp->menu_navigation(122);
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['main_content'] = '';
		$data['add_js'] = '';
		$data['add_js'] .=$this->lapp->js_dt_batal_3(base_url('radiologi/batal_order_all'),base_url('radiologi/permintaanlab'),'btndel_all');
	
		return view($this->vfolder.'order_dari_pendaftaran_view', $data);
	}
	//e: order dari pendaftaran

	//s : List Order Rad
	public function listorderradiologi() {
		$menuid = 186;
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		if (!$this->mapp->have_menu_access(session()->get('levelid'), $menuid)) {
			return redirect()->to(base_url('warning/alert/2'));
		}

		$data['content_title'] = 'Order/Permintaan Radiologi';
		$data['menunav'] =  $this->lapp->menu_navigation(122);
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['main_content'] = '';
		$data['add_js'] = '';
		$data['add_js'] .=$this->lapp->js_dt_batal_3(base_url('radiologi/batal_order_all'),base_url('radiologi/listorderradiologi'),'btndel_all');
	
		return view($this->vfolder.'order_rad_view', $data);
	}

	public function formorder() {
		$data['menuid'] = $menuid = 186;
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		if (!$this->mapp->have_menu_access(session()->get('levelid'), $menuid)) {
			return redirect()->to(base_url('warning/alert/2'));
		}
		$data['menunav'] = $this->lapp->menu_navigation(122);
		$data['content_title'] = 'Order/Permintaan Radiologi';
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['main_content'] = '';
		$data['add_js'] ='';
		return view($this->vfolder.'formorder_rad_view',$data);
	}

	public function save_addorderrad() {
		if ($this->request->getPost('save')) {

			$this->mpenunjang->save_add_orderrad();	
 
			session()->setFlashdata('message', 'Simpan Data Sukses');
			return redirect()->to(base_url('radiologi/formorder?s='.$this->request->getPost('txtjenis_layanan').'&idx='.$this->request->getPost('txtidxdaftar').'&idp='.$this->request->getPost('txtidxpasien').'&khash='.$this->request->getPost('txtkhash').''));
		}
	}

	//s : save periksa radiologi
	public function save_periksarad() {
		if ($this->request->getPost('Submit')) {
			$this->db->transBegin();
			try {
				$fpost = $this->request->getPost();
				$idxdaftar = @$fpost['txtidxdaftar'];
				$idxpasien = @$fpost['txtidxpasien'];
				$tglorder = date_saveto_db(@$fpost['txttgl_order']);
				$tglperiksa = date_saveto_db(@$fpost['txttgl_periksa']);
		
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

				$jml_kode	= count(@$fpost['txtkodejasa']);

				$sql_nourut = $this->mpenunjang->getmax_nomer_penunjang(date('ym'),2);
				if ($sql_nourut->getNumRows() > 0 ) {
					$dat_nourut = $sql_nourut->getResultArray();
					$nourut = $dat_nourut[0]['maxno'] + 1;
					$nolab = date('ym').$nourut;
				} else {
					$nourut = 1;
					$nolab = date('ym').$nourut;
					$this->mpenunjang->ins_nomer_penunjang($nourut,2);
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
					'PEMERIKSAAN_SEBELUMNYA'=>@$fpost['txtpemeriksaan_sebelumnya'],
					'CREATED_BY'=>session()->get('idp'),
					'JENIS_LAYANAN'=>trim(@$fpost['txtjenis_layanan']),
					'DRPENGIRIM'=>@$drpengirim1[$i],
					'CARABAYAR'=>@$fpost['txtkdcarabayar'],
					'DIAGNOSA'=>trim(@$fpost['txtdiag']),
					'KET'=>trim(@$fpost['txtalasan_permintaan']),
					'CATATAN_ADDORDER'=>@$catatan1[$i],
					'IDRUANG'=>@$idruang1[$i],
					'NOTT'=>@$nott1[$i],
					'KHASH'=>@$fpost['txtkhash'],
					'TGL_MULAI'=>$tglperiksa,
					'NOPERIKSA'=>trim(@$fpost['txtno_periksa']),
					'KDDOKTER_PEMBACA'=>trim(@$fpost['seldokter_pembaca']),
					'UKURAN_FILM'=>trim($fpost['txtukuran_film']),
					'IP'=>$ip,
					'KELAS'=>trim(@$fpost['txtkelas']),
					'NORAD'=>$nolab,
					'CREATED_DATE'=>datenow()
					);
		
					//print_r($data_ins[$i]);
					//exit();
					$this->db->table('t_radiologi')->insert($data_ins[$i]);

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
				'UNIT'=>28,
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
				$this->db->query("update tmp_cartorderrad set STATUSID='2',KET='".trim(@$fpost['txtalasan_permintaan'])."',TGLDAFTAR='".$tglorder."',
				PEMERIKSAAN_SEBELUMNYA='".@$fpost['txtpemeriksaan_sebelumnya']."',DIAGNOSA='".@$fpost['txtdiag']."',
				TGL_MULAI_PERIKSA='".$tglperiksa."',NOPERIKSA='".trim($this->request->getPost('txtno_periksa'))."',
				KDDOKTER_PEMBACA='".trim($fpost['seldokter_pembaca']).",UKURAN_FILM='".trim($fpost['txtukuran_film'])."' where STATUSID!=0 and KHASH='".$fpost['txtkhash']."'");
				
				$this->db->query("update no_penunjang set nomer='".$nourut."' where tanggal='".date('ym')."' and jenis='2'");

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
				'UNIT'=>28,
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
		
			
				session()->setFlashdata('message', 'Simpan Data Sukses, Cek Data di Pemeriksaan Radiologi');
				return redirect()->to(base_url('radiologi/formorder?s='.$this->request->getPost('txtjenis_layanan').'&idx='.$this->request->getPost('txtidxdaftar').'&idp='.$this->request->getPost('txtidxpasien').'&khash='.$this->request->getPost('txtkhash').''));
		}
	}


	//s: batal order radiologi
	public function batal_order_all() {
	
		if ($this->request->getPost('kode') && is_numeric($this->request->getPost('kode')) && $this->request->getPost('khash')):
		
		$this->db->query("update tmp_cartorderrad set STATUSID='0',MOD_DATE='".datenow()."',MOD_BY='".session()->get('idp')."' where 
		IDXDAFTAR='".$this->request->getPost('kode')."' and KHASH='".$this->request->getPost('khash')."'");
		
		endif;
		}
		
	public function batal_order() {
		if ($this->request->getPost('kode') && is_numeric($this->request->getPost('kode'))):
		
		$this->db->query("update tmp_cartorderrad set STATUSID='0',MOD_DATE='".datenow()."',MOD_BY='".session()->get('idp')."' 
		where IDXORDERRAD='".$this->request->getPost('kode')."'");
		
		endif;	
	}
			
	//e: batal order radiologi

	//s: save hasil expert 
	public function save_hasil_expertise() {
		if ($this->request->getPost('save')) {
			$this->mpenunjang->save_hasil_expertise();
			session()->setFlashdata('message', 'Simpan Data Sukses');
			return redirect()->to(base_url('radiologi/hasilrad?s='.$this->request->getPost('txtjenis_layanan').'&idx='.$this->request->getPost('txtidxdaftar').'&idp='.$this->request->getPost('txtidxpasien').'&khash='.$this->request->getPost('txtkhash').''));
		}
	}
	
	public function hapus_expertise() {
		if ($this->request->getPost('kode') && is_numeric($this->request->getPost('kode'))):
		
		$this->db->query("update t_radiologi_expertise set STATUSID='0',MOD_DATE='".datenow()."',MOD_BY='".session()->get('idp')."' where ID='".$this->request->getPost('kode')."'");
		
		endif;	
	}
	//e: save_hasil_expertise
	//e: List Order radio

	//s : List Pemeriksaan Radi
	public function listpemeriksaanradiologi() {
		$menuid = 187;
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		if (!$this->mapp->have_menu_access(session()->get('levelid'), $menuid)) {
			return redirect()->to(base_url('warning/alert/2'));
		}

		$data['content_title'] = 'List Pemeriksaan Radiologi';
		$data['menunav'] =  $this->lapp->menu_navigation(122);
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['main_content'] = '';
		$data['add_js'] = '';
		
		return view($this->vfolder.'pemeriksaan_rad_view', $data);
	}

	//s : hasil radio
public function hasilrad()
{
	$data['menuid'] = $menuid = 187;
	if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
		return redirect()->to('/login');
	}

	if (!$this->mapp->have_menu_access(session()->get('levelid'), $menuid)) {
		return redirect()->to(base_url('warning/alert/2'));
	}

	$data['content_title']='Upload Hasil Radiologi';
	$data['menunav'] = $this->lapp->menu_navigation(122);
	$data['breadcrumb']=$this->lapp->breadcrumb($menuid);
	$data['add_js'] = '
	$(\'input#btndel\').on(\'click\',function (){

	 if(confirm(\'Apakah Kamu mau menghapus data ini?\')){
	var kode 	= $(this).attr(\'kode\');
	$.post(\''.base_url('radiologi/del_filerad').'\',{kode:kode},function(data){
		window.location="'.base_url('radiologi/hasilrad?s='.$this->request->getGet('s').'&idx='.$this->request->getGet('idx').'&idp='.$this->request->getGet('idp').'&khash='.$this->request->getGet('khash').'').'";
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
				$foldername = UPLOAD_PATH.'files/rad/'.$datenow;
				createDir_2($foldername);
				$path = UPLOAD_PATH.'files/rad/'.$datenow .'/'.$newfile;

				$folder_thumb = UPLOAD_PATH.'files/rad/'.$datenow.'/thumb/';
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
					$this->db->table('t_orderrad_file')->insert($data_ins_file);
					
				} else {
					$output.=  "Error saat file upload!";
				}
			}
			$this->db->query("update t_radiologi set STATUSID=2,
					TGL_SELESAI='".date_saveto_db(trim($this->request->getPost('txttgl_periksa')))."',TGLPENGAMBILAN='".date_saveto_db(trim($this->request->getPost('txttgl_pengambilan')))."' where KHASH='".$this->request->getPost('txtkhash')."'
					and IDXDAFTAR='".$this->request->getPost('txtidxdaftar')."' AND STATUSID!=0");

		}

		session()->setFlashdata('message', $output);
		return redirect()->to(base_url('radiologi/hasilrad?s='.$this->request->getPost('txtjenis_layanan').'&idx='.$this->request->getPost('txtidxdaftar').'&idp='.$this->request->getPost('txtidxpasien').'&khash='.$this->request->getPost('txtkhash').''));
	   
	} else {

		$this->db->query("update t_radiologi set STATUSID=2,
		TGL_SELESAI='".date_saveto_db(trim($this->request->getPost('txttgl_periksa')))."',TGLPENGAMBILAN='".date_saveto_db(trim($this->request->getPost('txttgl_pengambilan')))."' where KHASH='".$this->request->getPost('txtkhash')."'
		and IDXDAFTAR='".$this->request->getPost('txtidxdaftar')."' AND STATUSID!=0");

		session()->setFlashdata('message', $output);
		return redirect()->to(base_url('radiologi/hasilrad?s='.$this->request->getPost('txtjenis_layanan').'&idx='.$this->request->getPost('txtidxdaftar').'&idp='.$this->request->getPost('txtidxpasien').'&khash='.$this->request->getPost('txtkhash').''));	
	}
}

public function progress_upload() {
	$data['add_js'] = '';
	return view($this->vfolder.'progress_upload',$data);
}

public function del_filerad() {
	if ($this->request->getPost('kode') && is_numeric($this->request->getPost('kode'))):
		$this->db->query("update t_orderrad_file set STATUSID='0',
		MOD_DATE='".datenow()."',
		MOD_BY='".session()->get('idp')."' 
		where ID='".$this->request->getPost('kode')."'");

	endif;
}

	//e: List Pemeriksaan radiologi

	
	
	//s : Laporan Kegiatan dan Layanan
	public function laporankegiatanlayanan() {
		$menuid = 243;
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		if (!$this->mapp->have_menu_access(session()->get('levelid'), $menuid)) {
			return redirect()->to(base_url('warning/alert/2'));
		}

		$data['content_title'] = 'Laporan Kegiatan & Layanan';
		$data['menunav'] =  $this->lapp->menu_navigation(122);
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['main_content'] = '';
		$data['add_js'] = '';
		
		return view($this->vfolder.'lap_kegiatanlayanan_view', $data);
	}
	//e: Laporan Kegiatan dan Layanan

	//s: cppt 
	public function cppt()
	{
		$menuid = 361;
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		if (!$this->mapp->have_menu_access(session()->get('levelid'), $menuid)) {
			return redirect()->to(base_url('warning/alert/2'));
		}

		$data['content_title'] = 'CPPT';
		$data['menunav'] =  $this->lapp->menu_navigation(251);
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['main_content'] = '';
		$data['add_js'] = '';
		
    return view($this->vfolder.'cppt_view',$data);
	}
	//s: cppt 

	//s: template_expertise
	public function template_expertise() {
		
		$output='';
		$q = $this->db->query("select * from m_radiologi_template where STATUSID=1 order by JUDUL ASC");
		$output.='<section id="adddata" class="content">
    <div class="card card-outline card-secondary">
    <div class="card-header">
      <h3 class="card-title font-weight-bold"><a data-card-widget="collapse" style="cursor:pointer;"> Add data</a></h3>

    </div>
    <div class="card-body">
    <form role="form" name="myform1" id="myform1" method="post">
    <div class="row match-height">
			<div class="col-lg-4 col-md-4">
				' . text_('txtjudul', '', '100', 'required','[Judul Template]') . '	
			</div>
			<div class="col-lg-4 col-md-4">
    		' . textarea_('txthasil', '', '2000', 'required','[Hasil]') . '	
      </div>
			<div class="col-lg-4 col-md-4">
    		' . textarea_('txtkesimpulan', '', '2000', 'required','[Kesimpulan]') . '	
      </div>
    </div>
		<div class="row match-height">
		 <div class="col-lg-4 col-md-4">
      ' . btn_submit_small() . '
      </div>
		</div>
      
  </form>
        <div id="hasilsimpan" class="mt-1"></div> 
           
    </div>
  </div>
</section>';	
		$output.='
		<table width="98%" class="table table-bordered table-hover" id="datatpl">        
			<tr class="bg-teal">
				<td width="10%" align="center"></td>
				<td width="10%" align="center">Judul</td>
				<td align="center">Hasil</td>
				<td width="20%" align="center">Kesimpulan</td>
				
			</tr>';
		foreach($q->getResultArray() as $r) {
			$output.='
				<tr valign="top">
				<td><a class="btn btn-sm btn-info" id="pilih">Pilih</a>
				<button type="button" class="btn btn-sm btn-info" id="btnedit"><i class="fa fa-edit"></i></button>
				<button type="button" class="btn btn-sm btn-danger" id="btndel"><i class="fa fa-time"></i></button>
				</td>
				<td>'.$r['JUDUL'].'</td>
				<td>'.$r['KETERANGAN'].'</td>
				<td>'.$r['KESIMPULAN'].'</td>
				
			</tr>';
		}	
		$output.='</table>';	
		$output.='<script>
			$("#datatpl").DataTable();
		</script>';
		echo $output;

	}	

	public function browse_tpl_expertise() {
		
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		$data = array();
		$data['content_title'] = 'Browse Template Expertise';
		$data['add_js'] = '';
		$data['add_js'] .= $this->lapp->js_dt_set('radiologi/tpl_expertise_getdata', 3);
		$data['add_js'] .= $this->lapp->js_dt_del(base_url('radiologi/tpl_expertise_del'));
		// $data['add_js'] .= $this->lapp->js_post_validasi(base_url('radiologi/tpl_expertise_save'));
		return  view($this->vfolder.'browse_tplexp_view', $data);
	}

	public function tpl_expertise_getdata()
	{
		$this->mdt = new Mdt();
		$tbl = "m_radiologi_template";
		$column_order = ['ID', 'JUDUL','KETERANGAN','KESIMPULAN'];
		$column_search = ['JUDUL','KETERANGAN','KESIMPULAN'];
		$order = ['JUDUL' => 'asc'];
		$addwhere = ['STATUSID' => '1'];
		if ($this->request->getPost()) {
			$lists = $this->mdt->get_dt($tbl, $column_search, $column_order, $order, $addwhere);
			$data = [];
			$no = $this->request->getPost("start");
			foreach ($lists as $arow) {
				$no++;
				$row = [];
				$row[0] = $no;
				$row[1] = $arow->JUDUL;
				$row[2] = str_replace(array('<p>','</p>'),array('','<br>'),$arow->KETERANGAN);
				$row[3] = str_replace(array('<p>','</p>'),array('','<br>'),$arow->KESIMPULAN);
				$btn_act = '<button type="button" class="btn btn-xs btn-primary" id="pilih" data-hasil="'.$arow->KETERANGAN.'" data-kesimpulan="'. $arow->KESIMPULAN.'">Pilih</button> 
				<a href="?mod=edit&id=' . enc_dec(1, $arow->ID) . '" id="btnedit" class="btn btn-info btn-xs"><i class="fa fa-edit"></i></a> 
				  <a href="#" id="btndel" kode="' . enc_dec(1, $arow->ID) . '" class="btn btn-danger btn-xs"><i class="fa fa-times"></i></a> ';
				$row[4] = $btn_act;
				$data[] = $row;
			}
			$output = [
				"draw" => $this->request->getPost('draw'),
				"recordsTotal" => $this->mdt->count_all($tbl, $addwhere),
				"recordsFiltered" => $this->mdt->count_filtered($tbl, $column_search, $column_order, $order, $addwhere),
				"data" => $data
			];
			echo json_encode($output);
		}
	}

	public function tpl_expertise_save()
	{
		if ($this->request->getPost('save')) {
			$id = trim($this->request->getPost('txtID'));
			if ($id != '') {
				$this->mpenunjang->tpl_expertise_upd($id);
			} else {
				$this->mpenunjang->tpl_expertise_insert();
			}
			
		}
	}

	public function tpl_expertise_del()
	{
		$id = enc_dec(2, $this->request->getPost('kode'));
		$this->mpenunjang->tpl_expertise_del($id);
	}
	//e: template_expertise

		//s: ordder keluar RS
	public function order_keluar()
	{
		$menuid = 197;
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		if (!$this->mapp->have_menu_access(session()->get('levelid'), $menuid)) {
			return redirect()->to(base_url('warning/alert/2'));
		}

		$data['content_title'] = 'Order Radiologi Keluar RS';
		$data['menunav'] =  $this->lapp->menu_navigation(251);
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['main_content'] = '';
		$data['add_js'] = '';
		
        return view($this->vfolder.'order_keluar_view',$data);
	}

	public function tarifrad_eksternal_getdata()
	{
		$this->mdt = new Mdt();
		$tbl = "v_tarif_aktif a";
		$column_order = ['a.NAMA_TARIF','a.ID','b.NAMA','c.NAMA','a.STATUSID'];
		$column_search = ['a.NAMA_TARIF','a.ID','b.NAMA','c.NAMA','a.STATUSID'];
		$order = ['a.NAMA_TARIF' => 'desc'];
		$addwhere = ' a.ID_KELOMPOK IN (37)';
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
		  include (APPPATH.'Views/radiologi/forms/inc.post_order_keluar.php'); 
			session()->setFlashdata('message', 'Simpan Data Sukses');
			if ($this->request->getPost('simpan1')) {
				return redirect()->to(base_url('radiologi/order_keluar'));
			} else {		
				return redirect()->to(base_url('radiologi/listpemeriksaanradiologi'));	
			}
			 
		}
	}
	//e: order Keluar RS

}