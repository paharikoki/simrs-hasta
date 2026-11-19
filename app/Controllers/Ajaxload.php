<?php
/* by irfani@gmail.com 25 agustus 2021 */
namespace App\Controllers;

use App\Models\Mapp;
use App\Models\Mreg;
use App\Models\Mdt;
use App\Models\Mrajal;

class Ajaxload extends SimrsController
{

	protected $db;
	public function __construct()
	{
		$this->db = db_connect();
		$this->dbfarmasi = db_connect('dbfarmasi');
		$this->mapp = new Mapp();
		$this->mreg = new Mreg();
		$this->mrajal = new Mrajal();
	}

	
// s: auto complete icd-10 full
public function  autocomplete_icd10_full() {

 
	/* if the 'term' variable is not sent with the request, exit */
	if ( !isset($_REQUEST['term']) ) {
		exit;
	}
	 
	/* retrieve the search term that autocomplete sends */
	$term = trim(strip_tags(strtolower($this->request->getGet('term'))));
	/* replace multiple spaces with one */
	$term = preg_replace('/\s+/', ' ', $term);
	 
	$a_json = array();
	$a_json_row = array();
	 
	//$a_json_invalid = array(array("id" => "#", "value" => $pid, "label" => "Only letters and digits are permitted..."));
	$a_json_invalid = array(array("id" => "#", "value" => $term, "label" => "Only letters and digits are permitted..."));
	$json_invalid = json_encode($a_json_invalid);
	 
	/* SECURITY HOLE *************************************************************** */
	/* allow space, any unicode letter and digit, underscore and dash                */
	if(preg_match("/[^\040\pL\pN,_.-]/u", $term)) {
	  print $json_invalid;
	  exit;
	}
	/* ***************************************************************************** */
		  
		
		  $q="SELECT KODE,JENIS_PENYAKIT FROM icd10 WHERE STATUSID=1 and (LOWER(KODE) LIKE '%".$term."%' OR LOWER(JENIS_PENYAKIT) LIKE '%".$term."%') group by KODE,JENIS_PENYAKIT ORDER BY JENIS_PENYAKIT asc limit 100";
		if ($data = $this->db->query($q) ){
		foreach($data->getResultArray() as $row) {
			$id = htmlentities(stripslashes($row['KODE']));
			$nama = htmlentities(stripslashes($row['JENIS_PENYAKIT']));
			$a_json_row["id"] = $id;
			$a_json_row["value"] = $id.'-'.trim($nama);
		  $a_json_row["idnya"] = $id;
			array_push($a_json, $a_json_row);
		}
	}
	 
	/* jQuery wants JSON data */
	echo json_encode($a_json);
	  }
	
	
	public function  autocomplete_icd10_full_1() {
	
	
	 
	if ( !isset($_REQUEST['term']) ) {
		exit;
	}
	 
	
	$term = trim(strip_tags(strtolower($this->request->getGet('term'))));
	$term = preg_replace('/\s+/', ' ', $term);
	 
	$a_json = array();
	$a_json_row = array();
	 
	//$a_json_invalid = array(array("id" => "#", "value" => $pid, "label" => "Only letters and digits are permitted..."));
	$a_json_invalid = array(array("id" => "#", "value" => $term, "label" => "Only letters and digits are permitted..."));
	$json_invalid = json_encode($a_json_invalid);
	 
	
	if(preg_match("/[^\040\pL\pN,_.-]/u", $term)) {
	  print $json_invalid;
	  exit;
	}
	
	$q="SELECT KODE,JENIS_PENYAKIT FROM icd10 WHERE STATUSID=1 and (LOWER(KODE) LIKE '%".$term."%' OR LOWER(JENIS_PENYAKIT) LIKE '%".$term."%') group by KODE,JENIS_PENYAKIT ORDER BY JENIS_PENYAKIT asc limit 100";
		
	if ($data = $this->db->query($q) ){
		foreach($data->getResultArray() as $row) {
			$id = htmlentities(stripslashes($row['KODE']));
			$nama = htmlentities(stripslashes($row['JENIS_PENYAKIT']));
			$a_json_row["id"] = $id;
			$a_json_row["value"] = $id.'-'.trim($nama);
			$a_json_row["idnya"] = $id;
			array_push($a_json, $a_json_row);
		}
	}
	 
	
	echo json_encode($a_json);
	  }
	  // e:  auto complte icd-10 full
	  // 
	  //   // s: auto complete icd-9 full
	public function  autocomplete_icd9_full() {
	 
	if ( !isset($_REQUEST['term']) ) {
		exit;
	}
	 
	$term = trim(strip_tags(strtolower($_GET['term']))); 
	$term = preg_replace('/\s+/', ' ', $term);
	 
	$a_json = array();
	$a_json_row = array();
	 
	$a_json_invalid = array(array("id" => "#", "value" => $term, "label" => "Only letters and digits are permitted..."));
	$json_invalid = json_encode($a_json_invalid);
	 
	if(preg_match("/[^\040\pL\pN,_.-]/u", $term)) {
	  print $json_invalid;
	  exit;
	}
	
	$q="SELECT DISTINCT(DESKRIPSI_PANJANG),KODE FROM icd9 WHERE LOWER(DESKRIPSI_PANJANG) LIKE '%".$term."%' OR LOWER(KODE) LIKE '%".$term."%' ORDER BY DESKRIPSI_PANJANG ASC limit 50";
		 
		
	if ($data = $this->db->query($q) ){
		foreach($data->getResultArray() as $row) {
			$id = htmlentities(stripslashes($row['KODE']));
			$nama = htmlentities(stripslashes($row['DESKRIPSI_PANJANG']));
			$a_json_row["id"] = $id;
			$a_json_row["value"] = $id.'-'.trim($nama);
			$a_json_row["idnya"] = $id;
			array_push($a_json, $a_json_row);
		}
	}
	 
	/* jQuery wants JSON data */
	echo json_encode($a_json);
	  }
	  // e:  auto complte icd-9 full
	  // 

   // s:  load lokasi
  	public function lokasi() {
	$data = array(); $output='';
 
	if($this->request->getPost('load_kota')=='true'){
	 $kdprov	= $_REQUEST['kdprov'];
	
	 $sql = $this->mapp->qkota_x_propinsi($kdprov);
	if(count($sql->getResult()) > 0){
		 $output.= '<select name="selkota" title="[Pilih Kab/Kota]" class="form-control form-control-sm select2" id="selkota" style="width:100%;">
		 <option value="0"> - </option>';
			 foreach($sql->getResult('array') as $data){	
				 if($_REQUEST['kdkota'] == $data['IDKOTA']): $sel = " selected=selected"; else: $sel = ''; endif;
				 $output.='<option value="'.$data['IDKOTA'].'" '.$sel.' > '.$data['NAMAKOTA'].'</option>';
			 }
		 $output.= '</select>';
	}else{
		 $output.= 'Tidak ada kota di provinsi tersebut';
	}
	}

	if($this->request->getPost('load_kecamatan')=='true'){
	 $kdkota	= $this->request->getVar('kdkota');
	 $sql1 = $this->mapp->qkecamatan_x_kota($kdkota);
	 if(count($sql1->getResult()) > 0 ){
		 $output.='<select name="selkecamatan" title="[Pilih Kecamatan]" class="form-control form-control-sm select2" id="selkecamatan"  style="width:100%;"><option value="0"> - </option>';
			 foreach($sql1->getResult('array') as $data){	
			 if($this->request->getVar('kdkecamatan') == $data['IDKECAMATAN']): $sel = " selected=selected"; else: $sel = ''; endif;	
				 $output.='<option value="'.$data['IDKECAMATAN'].'"'.$sel.'>'.$data['NAMAKECAMATAN'].'</option>';
			 }
		 $output.='</select> ';
	} else {
		 $output.= '<select name="selkecamatan" title="[Pilih Kecamatan]" class="form-control form-control-sm select2" id="selkecamatan"  style="width:100%;">';
	}
	}
 
  
	if($this->request->getPost('load_kelurahan')=='true'){
	 	$kdkecamatan	= $_REQUEST['kdkecamatan'];
		$sql2 = $this->mapp->qkelurahan_x_kecamatan($kdkecamatan);
	if(count($sql2->getResult()) > 0){
		 $output.= '<select name="selkelurahan" title="[Pilih Desa/Kelurahan]" class="form-control form-control-sm select2" id="selkelurahan"  style="width:100%;"><option value="0"> - </option>';
			 foreach($sql2->getResult('array') as $data){	
			 
				 $output.='<option value="'.$data['IDKELURAHAN'].'">'.$data['NAMAKELURAHAN'].'</option>';
			 }
		 $output.= '</select>';
	}else{
		 $output.= '<select name="selkelurahan" title="[Pilih Desa/Kelurahan]" class="form-control form-control-sm select2" id="selkelurahan"  style="width:100%;">';
	}
	}
	$data['output'] = $output;
	return view('lokasi_view',$data);
   }

	 
   // e : load lokasi

   // s:  load lokasi 1
   public function lokasi1() {
	$data = array(); $output='';
 
	if($this->request->getPost('load_kota1')=='true'){
	 $kdprov	= $_REQUEST['kdprov1'];
	
	 $sql = $this->mapp->qkota_x_propinsi($kdprov);
	if(count($sql->getResult()) > 0){
		 $output.= '<select name="selkota1" title="[Pilih Kab/Kota]" class="form-control form-control-sm" id="selkota1" style="width:100%;">
		 <option value="0"> - </option>';
			 foreach($sql->getResult('array') as $data){	
				 if($_REQUEST['kdkota1'] == $data['IDKOTA']): $sel = " selected=selected"; else: $sel = ''; endif;
				 $output.='<option value="'.$data['IDKOTA'].'" '.$sel.' > '.$data['NAMAKOTA'].'</option>';
			 }
		 $output.= '</select>';
	}else{
		 $output.= 'Tidak ada kota di provinsi tersebut';
	}
	}

	if($this->request->getPost('load_kecamatan1')=='true'){
	 $kdkota	= $this->request->getVar('kdkota1');
	 $sql1 = $this->mapp->qkecamatan_x_kota($kdkota);
	 if(count($sql1->getResult()) > 0 ){
		 $output.='<select name="selkecamatan1" title="[Pilih Kecamatan]" class="form-control form-control-sm " id="selkecamatan1"  style="width:100%;"><option value="0"> - </option>';
			 foreach($sql1->getResult('array') as $data){	
			 if($this->request->getVar('kdkecamatan1') == $data['IDKECAMATAN']): $sel = " selected=selected"; else: $sel = ''; endif;	
				 $output.='<option value="'.$data['IDKECAMATAN'].'"'.$sel.'>'.$data['NAMAKECAMATAN'].'</option>';
			 }
		 $output.='</select> ';
	} else {
		 $output.= 'Tidak ada kecamatan di kota tersebut';
	}
	}
 
  
	if($this->request->getPost('load_kelurahan1')=='true'){
	 $kdkecamatan	= $_REQUEST['kdkecamatan1'];
	 $sql2 = $this->mapp->qkelurahan_x_kecamatan($kdkecamatan);
	if(count($sql2->getResult()) > 0){
		 $output.= '<select name="selkelurahan1" title="[Pilih Desa/Kelurahan]" class="form-control form-control-sm" id="selkelurahan1"  style="width:100%;"><option value="0"> - </option>';
			 foreach($sql2->getResult('array') as $data){	
			 
				 $output.='<option value="'.$data['IDKELURAHAN'].'">'.$data['NAMAKELURAHAN'].'</option>';
			 }
		 $output.= '</select>';
	}else{
		 $output.= 'Tidak ada kelurahan di kecamatan tersebut';
	}
	}
	$data['output'] = $output;
	return view('lokasi1_view',$data);
   }
	 
   // e : load lokasi 1

	 //s; lokasi kll
 	public function lokasi_kll() {
	$data = array(); $output='';
 
	if($this->request->getPost('load_kota')=='true'){
	 $kdprov	= $_REQUEST['kdprov'];
	
	 $sql = $this->mapp->qkota_x_propinsi($kdprov);
	if(count($sql->getResult()) > 0){
		 $output.= '<select name="selkota_kll" title="[Pilih Kab/Kota]" class="form-control form-control-sm select2" id="selkota_kll" style="width:100%;">
		 <option value="0"> - </option>';
			 foreach($sql->getResult('array') as $data){	
				 if($_REQUEST['kdkota'] == $data['IDKOTA']): $sel = " selected=selected"; else: $sel = ''; endif;
				 $output.='<option value="'.$data['IDKOTA'].'" '.$sel.' > '.$data['NAMAKOTA'].'</option>';
			 }
		 $output.= '</select>';
	}else{
		 $output.= 'Tidak ada kota di provinsi tersebut';
	}
	}

	if($this->request->getPost('load_kecamatan')=='true'){
	 $kdkota	= $this->request->getVar('kdkota');
	 $sql1 = $this->mapp->qkecamatan_x_kota($kdkota);
	 if(count($sql1->getResult()) > 0 ){
		 $output.='<select name="selkecamatan_kll" title="[Pilih Kecamatan]" class="form-control form-control-sm select2" id="selkecamatan_kll"  style="width:100%;"><option value="0"> - </option>';
			 foreach($sql1->getResult('array') as $data){	
			 if($this->request->getVar('kdkecamatan') == $data['IDKECAMATAN']): $sel = " selected=selected"; else: $sel = ''; endif;	
				 $output.='<option value="'.$data['IDKECAMATAN'].'"'.$sel.'>'.$data['NAMAKECAMATAN'].'</option>';
			 }
		 $output.='</select> ';
	} else {
		 $output.= '<select name="selkecamatan_kll" title="[Pilih Kecamatan]" class="form-control form-control-sm select2" id="selkecamatan_kll"  style="width:100%;">';
	}
	}
 
  
	
	$data['output'] = $output;
	return view('lokasi_kll_view',$data);
   }
	 //e: lokasi kll

   //s: load kecamatan
	public function load_kecamatan()
	{
		
		if($this->request->getPost('load_kecamatan')!= ''){
	
	$id	= $this->request->getPost('kdkota');
	
	$q = $this->mapp->qkecamatan_x_kota($id);
	if(count($q->getResult()) > 0){
		#$data	= mysql_fetch_array($sql);
		echo '<select style="width:100%;" name="selkecamatan" id="selkecamatan" class="select2-size-sm form-control form-control-sm required" title="[Pilih Kecamatan]">';
		echo '<option value="">[Pilih Kecamatan]</option>';
			foreach ($q->getResult('array') as $row) {
				echo '<option value="'.$row['IDKECAMATAN'].'">'.$row['NAMAKECAMATAN'].'</option>';
			}
		echo '</select>';
		
	}else{
		
		echo '<select style="width:100%;" name="selkecamatan" id="selkecamatan" class="select2-size-sm form-control form-control-sm required" title="[Pilih Kecamatan]">';
		echo '<option value="">[Pilih Kecamatan]</option>';
		echo '</select>';
	}

	echo '<script type="text/javascript"> 	$("#selkota,#selkecamatan,#selkelurahan").select2({
	containerCssClass: \'select-sm\'
});</script>';	
	}
		
	}
	//e :load kecamatan

   //s: load lokasi new
	public function get_propinsi() {
	}

	public function get_kota() {
	$output='';

	if($this->request->getVar('load_kota')=='true'){
	$kdprov	= $this->request->getVar('kdprov');
	$output.= '<option value="">[Pilih Kabupaten/Kota]</option><option value="0"> - </option>';
	$sql = $this->mapp->qkota_x_propinsi($kdprov);
	
	if(count($sql->getResult()) > 0){
		
			foreach($sql->getResult('array') as $data){	
			$sel = ($this->request->getVar('kdkota')==$this->request->getVar('kotaHidden'))?" selected":"";
			$output.='<option value="'.$data['IDKOTA'].'" '.$sel.' > '.$data['NAMAKOTA'].'</option>';
			}
		
	}else{
		//$output.= 'Tidak ada kota di provinsi tersebut';
		$output.= '';
	}
	echo $output;
	}
	}

	public function get_kecamatan() {
	$output='';
	if($this->request->getVar('load_kecamatan')=='true'){
		$kdkota	= ($this->request->getVar('kdkota')!='')?$this->request->getVar('kdkota'):$this->request->getVar('kotaHidden');
		$output.= '<option value="">[Pilih Kecamatan]</option><option value="0"> - </option>';
		$sql1 = $this->mapp->qkecamatan_x_kota($kdkota);
		if(count($sql1->getResult()) > 0 ){
			
				foreach($sql1->getResult('array') as $data){	
				if($this->request->getVar('kdkecamatan') == $this->request->getVar('kecHidden')): $sel = " selected=selected"; else: $sel = ''; endif;	
					$output.='<option value="'.$data['IDKECAMATAN'].'"'.$sel.'>'.$data['NAMAKECAMATAN'].'</option>';
				}
		
		} else {
			$output.= '';
		}
	echo $output;
	}
		
	}

	public function get_kelurahan() {
	$output='';
	if($this->request->getVar('load_kelurahan')=='true'){
		$kdkecamatan	= ($this->request->getVar('kdkec')!='')?$this->request->getVar('kdkec'):$this->request->getPost('kecHidden');
		$output.= '<option value="">[Pilih Kelurahan]</option><option value="0"> - </option>';
		$sql2 = $this->mapp->qkelurahan_x_kecamatan($kdkecamatan);
		if(count($sql2->getResult()) > 0){
			
				foreach($sql2->getResult('array') as $data){	
				if($this->request->getVar('kdkel') == $this->request->getVar('kelHidden')): $sel = " selected=selected"; else: $sel = ''; endif;	
					$output.='<option value="'.$data['IDKELURAHAN'].'" >'.$data['NAMAKELURAHAN'].'</option>';
				}
	
		}else{
			$output.= '';
		}
		echo $output;
	} 
	}
// e : load lokasi new


   //s: load tarif by kelompok
   public function kelompoktarif() {
	$output='';
 
	if($this->request->getPost('load_tarif')=='true'){
	 $kdkelompok	= $this->request->getPost('kdkelompok');
	
	 $sql = $this->mapp->qtarif_1($addwhere = " AND ID_KELOMPOK='".$kdkelompok."'");
	 $output.= '<option value="">[Pilih Kelompok Tarif]</option>';
	if(count($sql->getResult()) > 0){
		 
			 foreach($sql->getResult('array') as $data){	
				 if($this->request->getPost('kdkelompok') == $data['ID']): $sel = " selected=selected"; else: $sel = ''; endif;
				 $output.='<option value="'.$data['ID'].'" '.$sel.' > '.$data['NAMA_TARIF'].'</option>';
			 }
		 $output.= '';
	}else{
		 $output.= '';
	}
	}  
	
	echo $output;
   }
   //e: load tarif by kelompok

  public function pasien() {
			helper(['myapp']);
			$lihat = $title=''; $a = [];
			//echo $_REQUEST['psn'];
			if(trim($this->request->getGet('psn'))!=''){
			$sql =  $this->mreg->pasien_nomr(trim($this->request->getGet('psn')));

			foreach ($sql->getResultArray() as $data) {
				
			//print_r($data);
			//$lihat = str_pad($this->request->getGet('psn'),DIGIT_NOMR,"0",STR_PAD_LEFT);       
			$lihat = trim($this->request->getGet('psn'));
			
			if($lihat == trim($data['NOMR'])){
			#if(mysql_getNumRows($qry) > 0){
			$r	= 0;
			$a= datediff_($data['TGLLAHIR'],date("Y-m-d"));
			//echo $a;

			$umur = $a[0]." tahun ".$a[1]." bulan ".$a[2]." hari";
	
			$nama	= explode(',',str_replace('.',' ',$data['NAMA']));
			$CleanArray = TrimArray($nama[0]);
			
			$hutang =''; 
			$photo = '';
			$pathfile = 'images/photo_pasien/'.$data['FILE_PHOTO'];
				if ($data['FILE_PHOTO']!='') {
				$photo = '<img src="'.UPLOAD_URL.$pathfile.'"  height="140"  class="thumbnail">';
				} else {
				$photo = 'Photo Belum Ada';
				
				}
				$ssql = $this->db->query("select * from t_hutang_pasien where NOMR='".trim($data['NOMR'])."' and STATUSID=1 limit 1");
				if ($ssql->getNumRows() > 0 ) :
				$rsql = $ssql->getResultArray();
		
				$hutang ='<div class="alert alert-danger">
				<strong> Pasien ini Masih Memiliki Hutang Sebesar Rp. '.numformat($rsql[0]['HUTANG']).'</a> </strong>
				</div> ';
				endif;    
			
											
			if($data['IDCARABAYAR']==1){
				$cb= 1; }
			else{
				$cb= ''; }
				echo $r.'|'. //0
				$cb.'|'. //1
				$data['ID'].'|'. //2
				$data['NOMR'].'|'. //3
				$nama[0].'|'. //4
				$data['TITLE'].'|'. //5
				$data['IDCARABAYAR'].'|'. //6
				$data['TEMPAT'].'|'. //7
				$data['TGLLAHIR'].'|'. //8
				$umur.'|'. //9
				strtoupper($data['JENISKELAMIN']).'|'. //10
				$data['WARGA_NEGARA'].'|'. //11
				$data['ASAL_WNA'].'|'. //12
				$data['STATUS_KAWIN'].'|'. //13
				$data['ISTRISUAMI'].'|'. //14
				$data['PENDIDIKAN'].'|'. //15
				$data['SUKU_BANGSA'].'|'. //16
				$data['BAHASA'].'|'. //17
				$data['AGAMA'].'|'. //18
				$data['CACAT_FISIK'].'|'. //19
				$data['PEKERJAAN'].'|'. //20
				$data['NOKTP'].'|'. //21
				$data['ALAMAT'].'|'. //22
				$data['ALAMAT_KTP'].'|'. //23
				$data['IDPROVINSI'].'|'. //24
				$data['IDKOTA'].'|'. //25
				$data['IDKECAMATAN'].'|'. //26
				$data['IDKELURAHAN'].'|'. //27
				$data['NOHP'].'|'. //28
				$data['NOTELP'].'|'. //29
				$data['NAMA_AYAH'].'|'. //30
				$data['NAMA_IBU'].'|'. //31
				$data['PEKERJAAN_ORTU'].'|'. //32
				$data['PJ_NAMA'].'|'. //33
				$data['PJ_JENIS_KELAMIN'].'|'. //34
				$data['PJ_TGL_LAHIR'].'|'. //35
				$data['PJ_HUBUNGAN'].'|'. //36
				$data['PJ_ALAMAT'].'|'. //37
				$data['PJ_PHONE'].'|'. //38
				$data['PJ_PHONE_1'].'|'. //39
				$data['PJ_PEKERJAAN'].'|'. //40
				$data['NO_KARTU'].'|'. //41
				$photo.'|'.//42
				
				$data['PASIEN_IS_PJ'].'|'.//43
				$hutang;
					
			}else{
			$r 	= 1;
			echo $r.'|'.$data['NOMR'].'|'.$data['NAMA'];
			}
		}
		}
		return;
	}

	public function pasien_perempuan() {
		helper(['myapp']);
		$lihat = $title=''; $a = [];
		//echo $_REQUEST['psn'];
		if(trim($this->request->getGet('psn'))!=''){
		$sql =  $this->mreg->pasien_nomr(trim($this->request->getGet('psn')));

		foreach ($sql->getResultArray() as $data) {
			
		//print_r($data);
		$lihat = str_pad($this->request->getGet('psn'),DIGIT_NOMR,"0",STR_PAD_LEFT);       
		
		if($lihat == $data['NOMR']){
		#if(mysql_getNumRows($qry) > 0){
		$r	= 0;
		$a= datediff_($data['TGLLAHIR'],date("Y-m-d"));
		//echo $a;

		$umur = $a[0]." tahun ".$a[1]." bulan ".$a[2]." hari";
		$nama	= explode(',',str_replace('.',' ',$data['NAMA']));
		$CleanArray = TrimArray($nama[0]);
		
		$hutang =''; 
		$photo = '';
		$pathfile = 'images/photo_pasien/'.$data['FILE_PHOTO'];
			if ($data['FILE_PHOTO']!='') {
			$photo = '<img src="'.UPLOAD_URL.$pathfile.'"  height="140"  class="thumbnail">';
			} else {
			$photo = 'Photo Belum Ada';
			}
	
										
		if($data['IDCARABAYAR']==1){
			$cb= 1; }
		else{
			$cb= ''; }
			echo $r.'|'. //0
			$cb.'|'. //1
			$data['ID'].'|'. //2
			$data['NOMR'].'|'. //3
			$nama[0].'|'. //4
			$data['TITLE'].'|'. //5
			$data['IDCARABAYAR'].'|'. //6
			$data['TEMPAT'].'|'. //7
			$data['TGLLAHIR'].'|'. //8
			$umur.'|'. //9
			strtoupper($data['JENISKELAMIN']).'|'. //10
			$data['WARGA_NEGARA'].'|'. //11
			$data['ASAL_WNA'].'|'. //12
			$data['STATUS_KAWIN'].'|'. //13
			$data['ISTRISUAMI'].'|'. //14
			$data['PENDIDIKAN'].'|'. //15
			$data['SUKU_BANGSA'].'|'. //16
			$data['BAHASA'].'|'. //17
			$data['AGAMA'].'|'. //18
			$data['CACAT_FISIK'].'|'. //19
			$data['PEKERJAAN'].'|'. //20
			$data['NOKTP'].'|'. //21
			$data['ALAMAT'].'|'. //22
			$data['ALAMAT_KTP'].'|'. //23
			$data['IDPROVINSI'].'|'. //24
			$data['IDKOTA'].'|'. //25
			$data['IDKECAMATAN'].'|'. //26
			$data['IDKELURAHAN'].'|'. //27
			$data['NOHP'].'|'. //28
			$data['NOTELP'].'|'. //29
			$data['NAMA_AYAH'].'|'. //30
			$data['NAMA_IBU'].'|'. //31
			$data['PEKERJAAN_ORTU'].'|'. //32
			$data['PJ_NAMA'].'|'. //33
			$data['PJ_JENIS_KELAMIN'].'|'. //34
			$data['PJ_TGL_LAHIR'].'|'. //35
			$data['PJ_HUBUNGAN'].'|'. //36
			$data['PJ_ALAMAT'].'|'. //37
			$data['PJ_PHONE'].'|'. //38
			$data['PJ_PHONE_1'].'|'. //39
			$data['PJ_PEKERJAAN'].'|'. //40
			$data['NO_KARTU'].'|'. //41
			$photo.'|'.//42
			
			$data['PASIEN_IS_PJ'].'|'.//43
			$hutang;
				
		}else{
		$r 	= 1;
		echo $r.'|'.$data['NOMR'].'|'.$data['NAMA'];
		}
	}
	}
	return;
}

	public function save_photo_pegawai() {
		$folderPath = UPLOAD_URL . 'images/photo_profile/';
		$image_parts = explode(";base64,", $_POST['image']);
		$image_type_aux = explode("image/", $image_parts[0]);
		$image_type = $image_type_aux[1];
		$image_base64 = base64_decode($image_parts[1]);
		$nama_file = $_POST['txtID'];
		$file = $folderPath . $nama_file . '.jpg';
		file_put_contents($file, $image_base64);
		echo json_encode(["Image uploaded successfully."]);
	}

	public function load_alldokter() {
		$output='';
		
		if($this->request->getVar('load_alldokter')=='true'){
			$output.= '<option value="">[Pilih Dokter]</option>';
			$sql = $this->mapp->qdokter($id=0);
			foreach($sql->getResult('array') as $data){	
				$output.='<option value="'.$data['ID'].'"  > '.$data['fullname'].'</option>';
			}
		
			echo $output;
		}
	}	 

	public function load_alldokter_perday() {
		$output='';
		
		if($this->request->getVar('load_dokter')=='true'){
			$hari	= $this->request->getVar('hari');
			$poly	= $this->request->getVar('poly');
			$output.= '<option value="">[Pilih Dokter]</option>';
			$sql = $this->mapp->qdokter_perday_poly($hari,$poly);
			foreach($sql->getResult('array') as $data){	
				$output.='<option value="'.$data['IDDOKTER'].'"  > '.$data['fullname'].' ('.$data['JAM_MULAI'].'-'.$data['JAM_SELESAI'].')</option>';
			}
		
			echo $output;
		}
	}	

	public function load_alldokter_hfis() {
		$output='';
		
		if($this->request->getVar('load_dokter')=='true'){
			
			$output.= '<option value="">[Pilih Dokter]</option>';
			$sql = $this->mapp->get_dokter_spesifik(' AND KDDOKTER_HFIS!=\'\' ');
			foreach($sql->getResult('array') as $data){	
				$output.='<option value="'.$data['ID'].'"  > '.$data['fullname'].'</option>';
			}
		
			echo $output;
		}
	}	

	public function load_klinik_eksekutif () {
		$output='';
		
		if($this->request->getVar('load_klinik')=='true' && trim($this->request->getVar('poly'))!=''){
		  $q = $this->db->query("select EKSEKUTIF from m_poly where ID='".$this->request->getVar('poly')."' limit 1")->getRow();
			echo $q->EKSEKUTIF;
		}
	}

	public function getpoly() {
		$output='';
		
		if($this->request->getVar('load_kamar')=='true'){
			
			$sql = $this->mapp->qpoly(0);
			$output.='  <option value="">[Pilih Klinik]</option>';
			foreach($sql->getResult('array') as $data){	
				$output.='<option value="'.$data['ID'].'"> '.$data['NAMA'].'</option>';
			}
		
			echo $output;
		}
	}	

	public function getkamar() {
		$output='';
		
		if($this->request->getVar('load_kamar')=='true'){
			
			$sql = $this->mapp->qkamarkelas(0);
			$output.='  <option value="">[Pilih Kamar]</option>';
			foreach($sql->getResult('array') as $data){	
				$output.='<option value="'.$data['ID'].'"> '.$data['NAMA'].'</option>';
			}
		
			echo $output;
		}
	}


	public function askep2_1() {
		$data = array(); $output='';
		//s: penyebab
	if(isset($_REQUEST['load_penyebab']) && $_REQUEST['load_penyebab'] != ''){
			
		$iddiagnosis	= ($_REQUEST['iddiagnosis']!='')?$_REQUEST['iddiagnosis']:0;
	// print_r ($_REQUEST['iddiagnosis']);
		echo '<strong class="text-success">- Penyebab</strong><br>';
			$_arr = explode('#',$iddiagnosis);
			for ($i=0;$i<count($_arr);$i++) :
			$qds = $this->db->query("select NAMA_DIAGNOSIS from askep_diagnosis where KODE='".$_arr[$i]."'");
			$rds = $qds->getResultArray();
			
				echo '<strong>'.@$rds[0]['NAMA_DIAGNOSIS'].'</strong><br>';	
				$sql	= $this->db->query("select * from askep_penyebab where KODEDIAGNOSIS='".$_arr[$i]."' and STATUSID='1' order by KODE ASC");
		if($sql->getNumRows() > 0){
			foreach($sql->getResultArray() as $ds){
				echo '<label class="checkbox-inline font-weight-normal"><input type="checkbox" name="askep_penyebab[]" id="askep_penyebab" value="'.$ds['KODE'].'" class="simple"';
				//if($val_1[$i]==$ds['id_sub_var1']){echo "Checked"; $i++;} 
				echo '> '.$ds['PENYEBAB'].' </label><br>';
			}
			
			
		}else{
			echo 'Tidak ada Penyebab di diagnosis tersebut<br>';
		}
		endfor;
	}
//e: penyebab
	
	
//s: gejala
if(isset($_REQUEST['load_gejala']) && $_REQUEST['load_gejala'] != ''){
	$iddiagnosis	= ($_REQUEST['iddiagnosis']!='')?$_REQUEST['iddiagnosis']:0;
	echo '<strong class="text-success">- Gejala</strong><br>';
		$_arr = explode('#',$iddiagnosis);
		for ($i=0;$i<count($_arr);$i++) :
		$qds = $this->db->query("select NAMA_DIAGNOSIS from askep_diagnosis where KODE='".$_arr[$i]."'");
		$rds = $qds->getResultArray();
		
			echo '<strong>'.@$rds[0]['NAMA_DIAGNOSIS'].'</strong><br>';	
			
	$sql	= $this->db->query("select * from askep_penanda where KODEDIAGNOSIS='".$_arr[$i]."' and STATUSID='1' order by KODE ASC");
	if($sql->getNumRows() > 0){
		//$val_1 = split(",",$data['sub_var1']); $i = 0;
		foreach($sql->getResultArray() as $ds){	
			echo '<label class="checkbox-inline font-weight-normal"><input type="checkbox" name="askep_gejala[]" id="askep_gejala" value="'.$ds['KODE'].'" class="simple"';
			//if($val_1[$i]==$ds['id_sub_var1']){echo "Checked"; $i++;} 
			echo '>  '.$ds['TANDA_GEJALA'].' </label><br>';
		}
	}else{
		echo 'Tidak ada daftar Gejala di diagnosis tersebut<br>';
	}
	endfor;
}
//s: gejala	
	
	//s: luaran
if(isset($_REQUEST['load_luaran']) && $_REQUEST['load_luaran'] != ''){
	$iddiagnosis	= ($_REQUEST['iddiagnosis']!='')?$_REQUEST['iddiagnosis']:0;
	echo '<strong class="text-success">- Luaran</strong><br>';
		$_arr = explode('#',$iddiagnosis);
		for ($i=0;$i<count($_arr);$i++) :
		$qds = $this->db->query("select NAMA_DIAGNOSIS from askep_diagnosis where KODE='".$_arr[$i]."'");
		$rds = $qds->getResultArray();
		
			echo '<strong>'.@$rds[0]['NAMA_DIAGNOSIS'].'</strong><br>';	
			
	$sql	= $this->db->query("select * from askep_luaran where KODEDIAGNOSIS='".$_arr[$i]."' and STATUSID='1' order by KODE ASC");
	if($sql->getNumRows() > 0){
		//$val_1 = split(",",$data['sub_var1']); $i = 0;
		foreach($sql->getResultArray() as $ds){	
			echo '<label class="checkbox-inline font-weight-normal"><input type="checkbox" name="askep_luaran[]" id="askep_luaran" value="'.$ds['KODE'].'" class="simple"';
			//if($val_1[$i]==$ds['id_sub_var1']){echo "Checked"; $i++;} 
			echo '>  '.$ds['LUARAN'].' </label><br>';
		}
	}else{
		echo 'Tidak ada daftar Luaran di diagnosis tersebut<br>';
	}
	endfor;
}
//s: luaran
	
//s: kriteria hasil
if(isset($_REQUEST['load_kriteriahasil']) && $_REQUEST['load_kriteriahasil'] != ''){
	$iddiagnosis	= ($_REQUEST['iddiagnosis']!='')?$_REQUEST['iddiagnosis']:0;
	echo '<strong class="text-success">- Kriteria Hasil</strong><br>';
		$_arr = explode('#',$iddiagnosis);
		for ($i=0;$i<count($_arr);$i++) :
		$qds = $this->db->query("select NAMA_DIAGNOSIS from askep_diagnosis where KODE='".$_arr[$i]."'");
		$rds = $qds->getResultArray();
		
			echo '<strong>'.@$rds[0]['NAMA_DIAGNOSIS'].'</strong><br>';	
			
	$sql	= $this->db->query("select * from askep_kriteria_hasil where KODEDIAGNOSIS='".$_arr[$i]."' and STATUSID='1' order by KODE ASC");
	if($sql->getNumRows() > 0){
		//$val_1 = split(",",$data['sub_var1']); $i = 0;
		foreach($sql->getResultArray() as $ds){	
			echo '<label class="checkbox-inline font-weight-normal"><input type="checkbox" name="askep_kriteriahasil[]" id="askep_kriteriahasil" value="'.$ds['KODE'].'" class="simple"';
			//if($val_1[$i]==$ds['id_sub_var1']){echo "Checked"; $i++;} 
			echo '>  '.$ds['KRITERIA'].' </label><br>';
		}
	}else{
		echo 'Tidak ada daftar Kriteria Hasil di diagnosis tersebut<br>';
	}
	endfor;
}
//s: kriteria hasil
	

//s: intervensi observasi
if(isset($_REQUEST['load_int_observasi']) && $_REQUEST['load_int_observasi'] != ''){
	$iddiagnosis	= ($_REQUEST['iddiagnosis']!='')?$_REQUEST['iddiagnosis']:0;
	echo '<strong class="text-success">- Observasi</strong><br>';
		$_arr = explode('#',$iddiagnosis);
		for ($i=0;$i<count($_arr);$i++) :
		$qds = $this->db->query("select NAMA_DIAGNOSIS from askep_diagnosis where KODE='".$_arr[$i]."'");
		$rds = $qds->getResultArray();
		
			echo '<strong>'.@$rds[0]['NAMA_DIAGNOSIS'].'</strong><br>';	
			
	$sql	= $this->db->query("select * from askep_int_observasi where KODEDIAGNOSIS='".$_arr[$i]."' and STATUSID='1' order by KODE ASC");
	if($sql->getNumRows() > 0){
		//$val_1 = split(",",$data['sub_var1']); $i = 0;
		foreach($sql->getResultArray() as $ds){	
			echo '<label class="checkbox-inline font-weight-normal"><input type="checkbox" name="askep_int_observasi[]" id="askep_int_observasi" value="'.$ds['KODE'].'" class="simple"';
			//if($val_1[$i]==$ds['id_sub_var1']){echo "Checked"; $i++;} 
			echo '>  '.$ds['OBSERVASI'].' </label><br>';
		}
	}else{
		echo 'Tidak ada daftar Intervensi-Observasi di diagnosis tersebut<br>';
	}
	endfor;
}
//s: intervensi observasi
	
//s:intervensi terapeutik
if(isset($_REQUEST['load_int_terapeutik']) && $_REQUEST['load_int_terapeutik'] != ''){
	$iddiagnosis	= ($_REQUEST['iddiagnosis']!='')?$_REQUEST['iddiagnosis']:0;
	echo '<strong class="text-success">- Terapeutik</strong><br>';
		$_arr = explode('#',$iddiagnosis);
		for ($i=0;$i<count($_arr);$i++) :
		$qds = $this->db->query("select NAMA_DIAGNOSIS from askep_diagnosis where KODE='".$_arr[$i]."'");
		$rds = $qds->getResultArray();
		
			echo '<strong>'.@$rds[0]['NAMA_DIAGNOSIS'].'</strong><br>';	
			
	$sql	= $this->db->query("select * from askep_int_terapi where KODEDIAGNOSIS='".$_arr[$i]."' and STATUSID='1' order by KODE ASC");
	if($sql->getNumRows() > 0){
		//$val_1 = split(",",$data['sub_var1']); $i = 0;
		foreach($sql->getResultArray() as $ds){	
			echo '<label class="checkbox-inline font-weight-normal"><input type="checkbox" name="askep_int_terapi[]" id="askep_int_terapi" value="'.$ds['KODE'].'" class="simple"';
			//if($val_1[$i]==$ds['id_sub_var1']){echo "Checked"; $i++;} 
			echo '>  '.$ds['TERAPI'].' </label><br>';
		}
	}else{
		echo 'Tidak ada daftar Intervensi-Terapeutik Hasil di diagnosis tersebut<br>';
	}
	endfor;
}
//e: intervensi terapeutik		
	
//s: intervensi edukasi
if(isset($_REQUEST['load_int_edukasi']) && $_REQUEST['load_int_edukasi'] != ''){
	$iddiagnosis	= ($_REQUEST['iddiagnosis']!='')?$_REQUEST['iddiagnosis']:0;
	echo '<strong class="text-success">- Edukasi</strong><br>';
		$_arr = explode('#',$iddiagnosis);
		for ($i=0;$i<count($_arr);$i++) :
		$qds = $this->db->query("select NAMA_DIAGNOSIS from askep_diagnosis where KODE='".$_arr[$i]."'");
		$rds = $qds->getResultArray();
		
			echo '<strong>'.@$rds[0]['NAMA_DIAGNOSIS'].'</strong><br>';	
			
	$sql	= $this->db->query("select * from askep_int_edukasi where KODEDIAGNOSIS='".$_arr[$i]."' and STATUSID='1' order by KODE ASC");
	if($sql->getNumRows() > 0){
		//$val_1 = split(",",$data['sub_var1']); $i = 0;
		foreach($sql->getResultArray() as $ds){	
			echo '<label class="checkbox-inline font-weight-normal"><input type="checkbox" name="askep_int_edukasi[]" id="askep_int_edukasi" value="'.$ds['KODE'].'" class="simple"';
			//if($val_1[$i]==$ds['id_sub_var1']){echo "Checked"; $i++;} 
			echo '>  '.$ds['EDUKASI'].' </label><br>';
		}
	}else{
		echo 'Tidak ada daftar Intervensi-Edukasi di diagnosis tersebut<br>';
	}
	endfor;
}
//e: edukasi
	
//s: intervensi kolaborasi
if(isset($_REQUEST['load_int_kolaborasi']) && $_REQUEST['load_int_kolaborasi'] != ''){
	$iddiagnosis	= ($_REQUEST['iddiagnosis']!='')?$_REQUEST['iddiagnosis']:0;
	echo '<strong class="text-success">- Kolaborasi</strong><br>';
		$_arr = explode('#',$iddiagnosis);
		for ($i=0;$i<count($_arr);$i++) :
		$qds = $this->db->query("select NAMA_DIAGNOSIS from askep_diagnosis where KODE='".$_arr[$i]."'");
		$rds = $qds->getResultArray();
		
			echo '<strong>'.@$rds[0]['NAMA_DIAGNOSIS'].'</strong><br>';	
			
	$sql	= $this->db->query("select * from askep_int_kolaborasi where KODEDIAGNOSIS='".$_arr[$i]."' and STATUSID='1' order by KODE ASC");
	if($sql->getNumRows() > 0){
		//$val_1 = split(",",$data['sub_var1']); $i = 0;
		foreach($sql->getResultArray() as $ds){	
			echo '<label class="checkbox-inline font-weight-normal"><input type="checkbox" name="askep_int_kolaborasi[]" id="askep_int_kolaborasi" value="'.$ds['KODE'].'" class="simple"';
			//if($val_1[$i]==$ds['id_sub_var1']){echo "Checked"; $i++;} 
			echo '>  '.$ds['KOLABORASI'].' </label><br>';
		}
	}else{
		echo 'Tidak ada daftar Intervensi-Kolaborasi di diagnosis tersebut<br>';
	}
	endfor;
}
//e: kolaborasi
	
		
//s: implementasi observasi
if(isset($_REQUEST['load_imp_observasi']) && $_REQUEST['load_imp_observasi'] != ''){
	$iddiagnosis	= ($_REQUEST['iddiagnosis']!='')?$_REQUEST['iddiagnosis']:0;
	echo '<strong class="text-success">- Observasi</strong><br>';
		$_arr = explode('#',$iddiagnosis);
		for ($i=0;$i<count($_arr);$i++) :
		$qds = $this->db->query("select NAMA_DIAGNOSIS from askep_diagnosis where KODE='".$_arr[$i]."'");
		$rds = $qds->getResultArray();
		
			echo '<strong>'.@$rds[0]['NAMA_DIAGNOSIS'].'</strong><br>';	
			
	$sql	= $this->db->query("select * from askep_imp_observasi where KODEDIAGNOSIS='".$_arr[$i]."' and STATUSID='1' order by KODE ASC");
	if($sql->getNumRows() > 0){
		//$val_1 = split(",",$data['sub_var1']); $i = 0;
		foreach($sql->getResultArray() as $ds){	
			echo '<label class="checkbox-inline font-weight-normal"><input type="checkbox" name="askep_imp_observasi[]" id="askep_imp_observasi" value="'.$ds['KODE'].'" class="simple"';
			//if($val_1[$i]==$ds['id_sub_var1']){echo "Checked"; $i++;} 
			echo '>  '.$ds['OBSERVASI'].' </label><br>';
		}
	}else{
		echo 'Tidak ada daftar Implementasi-Observasi di diagnosis tersebut<br>';
	}
	endfor;
}
//s: implementasi observasi
	
//s:implementasi terapeutik
if(isset($_REQUEST['load_imp_terapeutik']) && $_REQUEST['load_imp_terapeutik'] != ''){
	$iddiagnosis	= ($_REQUEST['iddiagnosis']!='')?$_REQUEST['iddiagnosis']:0;
	echo '<strong class="text-success">- Terapeutik</strong><br>';
		$_arr = explode('#',$iddiagnosis);
		for ($i=0;$i<count($_arr);$i++) :
		$qds = $this->db->query("select NAMA_DIAGNOSIS from askep_diagnosis where KODE='".$_arr[$i]."'");
		$rds = $qds->getResultArray();
		
			echo '<strong>'.@$rds[0]['NAMA_DIAGNOSIS'].'</strong><br>';	
			
	$sql	= $this->db->query("select * from askep_imp_terapi where KODEDIAGNOSIS='".$_arr[$i]."' and STATUSID='1' order by KODE ASC");
	if($sql->getNumRows() > 0){
		//$val_1 = split(",",$data['sub_var1']); $i = 0;
		foreach($sql->getResultArray() as $ds){	
			echo '<label class="checkbox-inline font-weight-normal"><input type="checkbox" name="askep_imp_terapi[]" id="askep_imp_terapi" value="'.$ds['KODE'].'" class="simple"';
			//if($val_1[$i]==$ds['id_sub_var1']){echo "Checked"; $i++;} 
			echo '>  '.$ds['TERAPI'].' </label><br>';
		}
	}else{
		echo 'Tidak ada daftar Implementasi-Terapeutik Hasil di diagnosis tersebut<br>';
	}
	endfor;
}
//e: implementasi terapeutik		
	
//s: implementasi edukasi
if(isset($_REQUEST['load_imp_edukasi']) && $_REQUEST['load_imp_edukasi'] != ''){
	$iddiagnosis	= ($_REQUEST['iddiagnosis']!='')?$_REQUEST['iddiagnosis']:0;
	echo '<strong class="text-success">- Edukasi</strong><br>';
		$_arr = explode('#',$iddiagnosis);
		for ($i=0;$i<count($_arr);$i++) :
		$qds = $this->db->query("select NAMA_DIAGNOSIS from askep_diagnosis where KODE='".$_arr[$i]."'");
		$rds = $qds->getResultArray();
		
			echo '<strong>'.@$rds[0]['NAMA_DIAGNOSIS'].'</strong><br>';	
			
	$sql	= $this->db->query("select * from askep_imp_edukasi where KODEDIAGNOSIS='".$_arr[$i]."' and STATUSID='1' order by KODE ASC");
	if($sql->getNumRows() > 0){
		//$val_1 = split(",",$data['sub_var1']); $i = 0;
		foreach($sql->getResultArray() as $ds){	
			echo '<label class="checkbox-inline font-weight-normal"><input type="checkbox" name="askep_imp_edukasi[]" id="askep_imp_edukasi" value="'.$ds['KODE'].'" class="simple"';
			//if($val_1[$i]==$ds['id_sub_var1']){echo "Checked"; $i++;} 
			echo '>  '.$ds['EDUKASI'].' </label><br>';
		}
	}else{
		echo 'Tidak ada daftar Implementasi-Edukasi di diagnosis tersebut<br>';
	}
	endfor;
}
//e: edukasi
	
//s: implementasi kolaborasi
if(isset($_REQUEST['load_imp_kolaborasi']) && $_REQUEST['load_imp_kolaborasi'] != ''){
	$iddiagnosis	= ($_REQUEST['iddiagnosis']!='')?$_REQUEST['iddiagnosis']:0;
	echo '<strong class="text-success">- Kolaborasi</strong><br>';
		$_arr = explode('#',$iddiagnosis);
		for ($i=0;$i<count($_arr);$i++) :
		$qds = $this->db->query("select NAMA_DIAGNOSIS from askep_diagnosis where KODE='".$_arr[$i]."'");
		$rds = $qds->getResultArray();
		
			echo '<strong>'.@$rds[0]['NAMA_DIAGNOSIS'].'</strong><br>';	
			
	$sql	= $this->db->query("select * from askep_imp_kolaborasi where KODEDIAGNOSIS='".$_arr[$i]."' and STATUSID='1' order by KODE ASC");
	if($sql->getNumRows() > 0){
		//$val_1 = split(",",$data['sub_var1']); $i = 0;
		foreach($sql->getResultArray() as $ds){	
			echo '<label class="checkbox-inline font-weight-normal"><input type="checkbox" name="askep_imp_kolaborasi[]" id="askep_imp_kolaborasi" value="'.$ds['KODE'].'" class="simple"';
			//if($val_1[$i]==$ds['id_sub_var1']){echo "Checked"; $i++;} 
			echo '>  '.$ds['KOLABORASI'].' </label><br>';
		}
	}else{
		echo 'Tidak ada daftar Implementasi-Kolaborasi di diagnosis tersebut<br>';
	}
	endfor;
}
//e: kolaborasi

$data['output'] = '';
return view('askep2_view',$data);

}
 //s: askep 2 - 1


public function  autocomplete_obat() {
	 
	/* if the 'term' variable is not sent with the request, exit */
	if ( !isset($_REQUEST['term']) ) {
		exit;
	}
	 
	
	$term = trim(strip_tags(strtolower($_GET['term']))); 
	$term = preg_replace('/\s+/', ' ', $term);
	 
	$a_json = array();
	$a_json_row = array();
	 
	//$a_json_invalid = array(array("id" => "#", "value" => $pid, "label" => "Only letters and digits are permitted..."));
	$a_json_invalid = array(array("id" => "#", "value" => $term, "label" => "Only letters and digits are permitted..."));
	$json_invalid = json_encode($a_json_invalid);
	 
	/* SECURITY HOLE *************************************************************** */
	/* allow space, any unicode letter and digit, underscore and dash                */
	if(preg_match("/[^\040\pL\pN,_.-\/]/u", $term)) {
	  print $json_invalid;
	  exit;
	}

		$q = $this->mrajal->qobat($term);
		
	if ($q->getNumRows() > 0){
		foreach($q->getResultArray() as $row) {
			$id = htmlentities(stripslashes($row['ID']));
			$nama = htmlentities(stripslashes($row['NAMA_OBAT']));
			$a_json_row["id"] = $id;
			$a_json_row["value"] = trim($nama);
			$a_json_row["idnya"] =  $id.'-'.trim($nama);
			
			
			array_push($a_json, $a_json_row);
		}
	}
	 
	/* jQuery wants JSON data */
	echo json_encode($a_json);
	  }
	  
	   public function  autocomplete_dokter() {
	
	
	
	if ( !isset($_REQUEST['term']) ) {
		exit;
	}
	 
	$term = trim(strip_tags($_GET['term'])); 
	$term = preg_replace('/\s+/', ' ', $term);
	 
	$a_json = array();
	$a_json_row = array();
	 
	$a_json_invalid = array(array("id" => "#", "value" => $term, "label" => "Only letters and digits are permitted..."));
	$json_invalid = json_encode($a_json_invalid);
	 
	if(preg_match("/[^\040\pL\pN,_.-]/u", $term)) {
	  print $json_invalid;
	  exit;
	}
		$q=$this->db->query("select * from v_alldokter WHERE fullname LIKE '%".$term."%' order by FIRSTNAME ASC limit 50");
		
		
	if ($q->getNumRows() > 0){
		foreach($q->getResultArray() as $row) {
			$id = htmlentities(stripslashes($row['ID']));
			$nama = htmlentities(stripslashes($row['fullname']));
			$a_json_row["id"] = $id;
			$a_json_row["value"] = trim($nama);
			$a_json_row["idnya"] =  trim($nama);
			array_push($a_json, $a_json_row);
		}
	}
	 
	/* jQuery wants JSON data */
	echo json_encode($a_json);
	  }
	  public function  autocomplete_pemberian_obat($idxdaftar) {

		
		if ( !isset($_REQUEST['term']) ) {
			exit;
		}
		 
		$term = trim(strip_tags(strtolower($_GET['term']))); 
		$term = preg_replace('/\s+/', ' ', $term);
		 
		$a_json = array();
		$a_json_row = array();
		$a_json_invalid = array(array("id" => "#", "value" => $term, "label" => "Only letters and digits are permitted..."));
		$json_invalid = json_encode($a_json_invalid);
		 
		
		if(preg_match("/[^\040\pL\pN,_.-\/]/u", $term)) {
		  print $json_invalid;
		  exit;
		}
		/* ***************************************************************************** */
			
			$q = $this->mrajal->load_pemberian_obat($idxdaftar,$term);
			
		if ($q->getNumRows() > 0){
			foreach($q->getResultArray() as $row) {
				$id = htmlentities(stripslashes($row['ID']));
				$nama = htmlentities(stripslashes($row['NAMA_OBAT']));
				$a_json_row["id"] = $id;
				$a_json_row["value"] = trim($nama);
				$a_json_row["idnya"] =  $id.'-'.trim($nama);
				
				array_push($a_json, $a_json_row);
			}
		}
		 
		/* jQuery wants JSON data */
		echo json_encode($a_json);
	}
	
	public function get_kamar_tpp() {
			$idxdaftar  = $_REQUEST['idx'];
			$a_json = array();
			$a_json_row = array();
			$q = $this->db->query("SELECT dk.id_kamar, k.nama_kamar, dk.kelas from tpp.distribusi_kamar dk 
			JOIN keu.m_kamar k on dk.id_kamar = k.id_kamar
			where id_mrs = '".$idxdaftar."' AND is_transfer = 0::bit AND is_cancel = 0::bit
			");
			foreach($q->getResultArray() as $row) { 
				$id = htmlentities(stripslashes($row['id_kamar']));
				$nama = htmlentities(stripslashes($row['nama_kamar']));
				$kelas = htmlentities(stripslashes($row['kelas']));
				$a_json_row["id_kamar"] = $id;
				$a_json_row["nama_kamar"] = trim($nama);
				$a_json_row["kelas"] =  $kelas;
				array_push($a_json, $a_json_row);
			}	
			echo json_encode($a_json);
		}
	
		
	
		  public function askeb2_1() {
			$data = array(); $output='';
			//s: penyebab
		 if(isset($_REQUEST['load_penyebab']) && $_REQUEST['load_penyebab'] != ''){
			  
			$iddiagnosis    = ($_REQUEST['iddiagnosis']!='')?$_REQUEST['iddiagnosis']:0;
		// print_r ($_REQUEST['iddiagnosis']);
			echo '<strong class="text-success">- Penyebab</strong><br>';
				$_arr = explode('#',$iddiagnosis);
				for ($i=0;$i<count($_arr);$i++) :
				$qds = $this->db->query("select NAMA_DIAGNOSIS from askeb_diagnosis where KODE='".$_arr[$i]."'");
				$rds = $qds->getResultArray();
				
					echo '<strong>'.@$rds[0]['NAMA_DIAGNOSIS'].'</strong><br>'; 
					$sql    = $this->db->query("select * from askeb_penyebab where KODEDIAGNOSIS='".$_arr[$i]."' and STATUSID='1' order by KODE ASC");
			if($sql->getNumRows() > 0){
				foreach($sql->getResultArray() as $ds){
					echo '<label class="checkbox-inline font-weight-normal"><input type="checkbox" name="askep_penyebab[]" id="askep_penyebab" value="'.$ds['KODE'].'" class="simple"';
					//if($val_1[$i]==$ds['id_sub_var1']){echo "Checked"; $i++;} 
					echo '> '.$ds['PENYEBAB'].' </label><br>';
				}
				
				
			}else{
				echo 'Tidak ada Penyebab di diagnosis tersebut<br>';
			}
			endfor;
		}
		//e: penyebab
			
			
		//s: gejala
		if(isset($_REQUEST['load_gejala']) && $_REQUEST['load_gejala'] != ''){
			$iddiagnosis    = ($_REQUEST['iddiagnosis']!='')?$_REQUEST['iddiagnosis']:0;
			echo '<strong class="text-success">- Gejala</strong><br>';
				$_arr = explode('#',$iddiagnosis);
				for ($i=0;$i<count($_arr);$i++) :
				$qds = $this->db->query("select NAMA_DIAGNOSIS from askeb_diagnosis where KODE='".$_arr[$i]."'");
				$rds = $qds->getResultArray();
				
					echo '<strong>'.@$rds[0]['NAMA_DIAGNOSIS'].'</strong><br>'; 
					
			$sql    = $this->db->query("select * from askeb_penanda where KODEDIAGNOSIS='".$_arr[$i]."' and STATUSID='1' order by KODE ASC");
			if($sql->getNumRows() > 0){
				//$val_1 = split(",",$data['sub_var1']); $i = 0;
				foreach($sql->getResultArray() as $ds){   
					echo '<label class="checkbox-inline font-weight-normal"><input type="checkbox" name="askep_gejala[]" id="askep_gejala" value="'.$ds['KODE'].'" class="simple"';
					//if($val_1[$i]==$ds['id_sub_var1']){echo "Checked"; $i++;} 
					echo '>  '.$ds['TANDA_GEJALA'].' </label><br>';
				}
			}else{
				echo 'Tidak ada daftar Gejala di diagnosis tersebut<br>';
			}
			endfor;
		}
		//s: gejala 
			
			//s: luaran
		if(isset($_REQUEST['load_luaran']) && $_REQUEST['load_luaran'] != ''){
			$iddiagnosis    = ($_REQUEST['iddiagnosis']!='')?$_REQUEST['iddiagnosis']:0;
			echo '<strong class="text-success">- Luaran</strong><br>';
				$_arr = explode('#',$iddiagnosis);
				for ($i=0;$i<count($_arr);$i++) :
				$qds = $this->db->query("select NAMA_DIAGNOSIS from askeb_diagnosis where KODE='".$_arr[$i]."'");
				$rds = $qds->getResultArray();
				
					echo '<strong>'.@$rds[0]['NAMA_DIAGNOSIS'].'</strong><br>'; 
					
			$sql    = $this->db->query("select * from askeb_luaran where KODEDIAGNOSIS='".$_arr[$i]."' and STATUSID='1' order by KODE ASC");
			if($sql->getNumRows() > 0){
				//$val_1 = split(",",$data['sub_var1']); $i = 0;
				foreach($sql->getResultArray() as $ds){   
					echo '<label class="checkbox-inline font-weight-normal"><input type="checkbox" name="askep_luaran[]" id="askep_luaran" value="'.$ds['KODE'].'" class="simple"';
					//if($val_1[$i]==$ds['id_sub_var1']){echo "Checked"; $i++;} 
					echo '>  '.$ds['LUARAN'].' </label><br>';
				}
			}else{
				echo 'Tidak ada daftar Luaran di diagnosis tersebut<br>';
			}
			endfor;
		}
		//s: luaran
			
		//s: kriteria hasil
		if(isset($_REQUEST['load_kriteriahasil']) && $_REQUEST['load_kriteriahasil'] != ''){
			$iddiagnosis    = ($_REQUEST['iddiagnosis']!='')?$_REQUEST['iddiagnosis']:0;
			echo '<strong class="text-success">- Kriteria Hasil</strong><br>';
				$_arr = explode('#',$iddiagnosis);
				for ($i=0;$i<count($_arr);$i++) :
				$qds = $this->db->query("select NAMA_DIAGNOSIS from askeb_diagnosis where KODE='".$_arr[$i]."'");
				$rds = $qds->getResultArray();
				
					echo '<strong>'.@$rds[0]['NAMA_DIAGNOSIS'].'</strong><br>'; 
					
			$sql    = $this->db->query("select * from askeb_kriteria_hasil where KODEDIAGNOSIS='".$_arr[$i]."' and STATUSID='1' order by KODE ASC");
			if($sql->getNumRows() > 0){
				//$val_1 = split(",",$data['sub_var1']); $i = 0;
				foreach($sql->getResultArray() as $ds){   
					echo '<label class="checkbox-inline font-weight-normal"><input type="checkbox" name="askep_kriteriahasil[]" id="askep_kriteriahasil" value="'.$ds['KODE'].'" class="simple"';
					//if($val_1[$i]==$ds['id_sub_var1']){echo "Checked"; $i++;} 
					echo '>  '.$ds['KRITERIA'].' </label><br>';
				}
			}else{
				echo 'Tidak ada daftar Kriteria Hasil di diagnosis tersebut<br>';
			}
			endfor;
		}
		//s: kriteria hasil
			
		
		//s: intervensi observasi
		if(isset($_REQUEST['load_int_observasi']) && $_REQUEST['load_int_observasi'] != ''){
			$iddiagnosis    = ($_REQUEST['iddiagnosis']!='')?$_REQUEST['iddiagnosis']:0;
			echo '<strong class="text-success">- Observasi</strong><br>';
				$_arr = explode('#',$iddiagnosis);
				for ($i=0;$i<count($_arr);$i++) :
				$qds = $this->db->query("select NAMA_DIAGNOSIS from askeb_diagnosis where KODE='".$_arr[$i]."'");
				$rds = $qds->getResultArray();
				
					echo '<strong>'.@$rds[0]['NAMA_DIAGNOSIS'].'</strong><br>'; 
					
			$sql    = $this->db->query("select * from askeb_int_observasi where KODEDIAGNOSIS='".$_arr[$i]."' and STATUSID='1' order by KODE ASC");
			if($sql->getNumRows() > 0){
				//$val_1 = split(",",$data['sub_var1']); $i = 0;
				foreach($sql->getResultArray() as $ds){   
					echo '<label class="checkbox-inline font-weight-normal"><input type="checkbox" name="askep_int_observasi[]" id="askep_int_observasi" value="'.$ds['KODE'].'" class="simple"';
					//if($val_1[$i]==$ds['id_sub_var1']){echo "Checked"; $i++;} 
					echo '>  '.$ds['OBSERVASI'].' </label><br>';
				}
			}else{
				echo 'Tidak ada daftar Intervensi-Observasi di diagnosis tersebut<br>';
			}
			endfor;
		}
		//s: intervensi observasi
			
		//s:intervensi terapeutik
		if(isset($_REQUEST['load_int_terapeutik']) && $_REQUEST['load_int_terapeutik'] != ''){
			$iddiagnosis    = ($_REQUEST['iddiagnosis']!='')?$_REQUEST['iddiagnosis']:0;
			echo '<strong class="text-success">- Terapeutik</strong><br>';
				$_arr = explode('#',$iddiagnosis);
				for ($i=0;$i<count($_arr);$i++) :
				$qds = $this->db->query("select NAMA_DIAGNOSIS from askeb_diagnosis where KODE='".$_arr[$i]."'");
				$rds = $qds->getResultArray();
				
					echo '<strong>'.@$rds[0]['NAMA_DIAGNOSIS'].'</strong><br>'; 
					
			$sql    = $this->db->query("select * from askeb_int_terapi where KODEDIAGNOSIS='".$_arr[$i]."' and STATUSID='1' order by KODE ASC");
			if($sql->getNumRows() > 0){
				//$val_1 = split(",",$data['sub_var1']); $i = 0;
				foreach($sql->getResultArray() as $ds){   
					echo '<label class="checkbox-inline font-weight-normal"><input type="checkbox" name="askep_int_terapi[]" id="askep_int_terapi" value="'.$ds['KODE'].'" class="simple"';
					//if($val_1[$i]==$ds['id_sub_var1']){echo "Checked"; $i++;} 
					echo '>  '.$ds['TERAPI'].' </label><br>';
				}
			}else{
				echo 'Tidak ada daftar Intervensi-Terapeutik Hasil di diagnosis tersebut<br>';
			}
			endfor;
		}
		//e: intervensi terapeutik      
			
		//s: intervensi edukasi
		if(isset($_REQUEST['load_int_edukasi']) && $_REQUEST['load_int_edukasi'] != ''){
			$iddiagnosis    = ($_REQUEST['iddiagnosis']!='')?$_REQUEST['iddiagnosis']:0;
			echo '<strong class="text-success">- Edukasi</strong><br>';
				$_arr = explode('#',$iddiagnosis);
				for ($i=0;$i<count($_arr);$i++) :
				$qds = $this->db->query("select NAMA_DIAGNOSIS from askeb_diagnosis where KODE='".$_arr[$i]."'");
				$rds = $qds->getResultArray();
				
					echo '<strong>'.@$rds[0]['NAMA_DIAGNOSIS'].'</strong><br>'; 
					
			$sql    = $this->db->query("select * from askeb_int_edukasi where KODEDIAGNOSIS='".$_arr[$i]."' and STATUSID='1' order by KODE ASC");
			if($sql->getNumRows() > 0){
				//$val_1 = split(",",$data['sub_var1']); $i = 0;
				foreach($sql->getResultArray() as $ds){   
					echo '<label class="checkbox-inline font-weight-normal"><input type="checkbox" name="askep_int_edukasi[]" id="askep_int_edukasi" value="'.$ds['KODE'].'" class="simple"';
					//if($val_1[$i]==$ds['id_sub_var1']){echo "Checked"; $i++;} 
					echo '>  '.$ds['EDUKASI'].' </label><br>';
				}
			}else{
				echo 'Tidak ada daftar Intervensi-Edukasi di diagnosis tersebut<br>';
			}
			endfor;
		}
		//e: edukasi
			
		//s: intervensi kolaborasi
		if(isset($_REQUEST['load_int_kolaborasi']) && $_REQUEST['load_int_kolaborasi'] != ''){
			$iddiagnosis    = ($_REQUEST['iddiagnosis']!='')?$_REQUEST['iddiagnosis']:0;
			echo '<strong class="text-success">- Kolaborasi</strong><br>';
				$_arr = explode('#',$iddiagnosis);
				for ($i=0;$i<count($_arr);$i++) :
				$qds = $this->db->query("select NAMA_DIAGNOSIS from askeb_diagnosis where KODE='".$_arr[$i]."'");
				$rds = $qds->getResultArray();
				
					echo '<strong>'.@$rds[0]['NAMA_DIAGNOSIS'].'</strong><br>'; 
					
			$sql    = $this->db->query("select * from askeb_int_kolaborasi where KODEDIAGNOSIS='".$_arr[$i]."' and STATUSID='1' order by KODE ASC");
			if($sql->getNumRows() > 0){
				//$val_1 = split(",",$data['sub_var1']); $i = 0;
				foreach($sql->getResultArray() as $ds){   
					echo '<label class="checkbox-inline font-weight-normal"><input type="checkbox" name="askep_int_kolaborasi[]" id="askep_int_kolaborasi" value="'.$ds['KODE'].'" class="simple"';
					//if($val_1[$i]==$ds['id_sub_var1']){echo "Checked"; $i++;} 
					echo '>  '.$ds['KOLABORASI'].' </label><br>';
				}
			}else{
				echo 'Tidak ada daftar Intervensi-Kolaborasi di diagnosis tersebut<br>';
			}
			endfor;
		}
		//e: kolaborasi
			
				
		//s: implementasi observasi
		if(isset($_REQUEST['load_imp_observasi']) && $_REQUEST['load_imp_observasi'] != ''){
			$iddiagnosis    = ($_REQUEST['iddiagnosis']!='')?$_REQUEST['iddiagnosis']:0;
			echo '<strong class="text-success">- Observasi</strong><br>';
				$_arr = explode('#',$iddiagnosis);
				for ($i=0;$i<count($_arr);$i++) :
				$qds = $this->db->query("select NAMA_DIAGNOSIS from askeb_diagnosis where KODE='".$_arr[$i]."'");
				$rds = $qds->getResultArray();
				
					echo '<strong>'.@$rds[0]['NAMA_DIAGNOSIS'].'</strong><br>'; 
					
			$sql    = $this->db->query("select * from askeb_imp_observasi where KODEDIAGNOSIS='".$_arr[$i]."' and STATUSID='1' order by KODE ASC");
			if($sql->getNumRows() > 0){
				//$val_1 = split(",",$data['sub_var1']); $i = 0;
				foreach($sql->getResultArray() as $ds){   
					echo '<label class="checkbox-inline font-weight-normal"><input type="checkbox" name="askep_imp_observasi[]" id="askep_imp_observasi" value="'.$ds['KODE'].'" class="simple"';
					//if($val_1[$i]==$ds['id_sub_var1']){echo "Checked"; $i++;} 
					echo '>  '.$ds['OBSERVASI'].' </label><br>';
				}
			}else{
				echo 'Tidak ada daftar Implementasi-Observasi di diagnosis tersebut<br>';
			}
			endfor;
		}
		//s: implementasi observasi
			
		//s:implementasi terapeutik
		if(isset($_REQUEST['load_imp_terapeutik']) && $_REQUEST['load_imp_terapeutik'] != ''){
			$iddiagnosis    = ($_REQUEST['iddiagnosis']!='')?$_REQUEST['iddiagnosis']:0;
			echo '<strong class="text-success">- Terapeutik</strong><br>';
				$_arr = explode('#',$iddiagnosis);
				for ($i=0;$i<count($_arr);$i++) :
				$qds = $this->db->query("select NAMA_DIAGNOSIS from askeb_diagnosis where KODE='".$_arr[$i]."'");
				$rds = $qds->getResultArray();
				
					echo '<strong>'.@$rds[0]['NAMA_DIAGNOSIS'].'</strong><br>'; 
					
			$sql    = $this->db->query("select * from askeb_imp_terapi where KODEDIAGNOSIS='".$_arr[$i]."' and STATUSID='1' order by KODE ASC");
			if($sql->getNumRows() > 0){
				//$val_1 = split(",",$data['sub_var1']); $i = 0;
				foreach($sql->getResultArray() as $ds){   
					echo '<label class="checkbox-inline font-weight-normal"><input type="checkbox" name="askep_imp_terapi[]" id="askep_imp_terapi" value="'.$ds['KODE'].'" class="simple"';
					//if($val_1[$i]==$ds['id_sub_var1']){echo "Checked"; $i++;} 
					echo '>  '.$ds['TERAPI'].' </label><br>';
				}
			}else{
				echo 'Tidak ada daftar Implementasi-Terapeutik Hasil di diagnosis tersebut<br>';
			}
			endfor;
		}
		//e: implementasi terapeutik        
			
		//s: implementasi edukasi
		if(isset($_REQUEST['load_imp_edukasi']) && $_REQUEST['load_imp_edukasi'] != ''){
			$iddiagnosis    = ($_REQUEST['iddiagnosis']!='')?$_REQUEST['iddiagnosis']:0;
			echo '<strong class="text-success">- Edukasi</strong><br>';
				$_arr = explode('#',$iddiagnosis);
				for ($i=0;$i<count($_arr);$i++) :
				$qds = $this->db->query("select NAMA_DIAGNOSIS from askeb_diagnosis where KODE='".$_arr[$i]."'");
				$rds = $qds->getResultArray();
				
					echo '<strong>'.@$rds[0]['NAMA_DIAGNOSIS'].'</strong><br>'; 
					
			$sql    = $this->db->query("select * from askeb_imp_edukasi where KODEDIAGNOSIS='".$_arr[$i]."' and STATUSID='1' order by KODE ASC");
			if($sql->getNumRows() > 0){
				//$val_1 = split(",",$data['sub_var1']); $i = 0;
				foreach($sql->getResultArray() as $ds){   
					echo '<label class="checkbox-inline font-weight-normal"><input type="checkbox" name="askep_imp_edukasi[]" id="askep_imp_edukasi" value="'.$ds['KODE'].'" class="simple"';
					//if($val_1[$i]==$ds['id_sub_var1']){echo "Checked"; $i++;} 
					echo '>  '.$ds['EDUKASI'].' </label><br>';
				}
			}else{
				echo 'Tidak ada daftar Implementasi-Edukasi di diagnosis tersebut<br>';
			}
			endfor;
		}
		//e: edukasi
			
		//s: implementasi kolaborasi
		if(isset($_REQUEST['load_imp_kolaborasi']) && $_REQUEST['load_imp_kolaborasi'] != ''){
			$iddiagnosis    = ($_REQUEST['iddiagnosis']!='')?$_REQUEST['iddiagnosis']:0;
			echo '<strong class="text-success">- Kolaborasi</strong><br>';
				$_arr = explode('#',$iddiagnosis);
				for ($i=0;$i<count($_arr);$i++) :
				$qds = $this->db->query("select NAMA_DIAGNOSIS from askeb_diagnosis where KODE='".$_arr[$i]."'");
				$rds = $qds->getResultArray();
				
					echo '<strong>'.@$rds[0]['NAMA_DIAGNOSIS'].'</strong><br>'; 
					
			$sql    = $this->db->query("select * from askeb_imp_kolaborasi where KODEDIAGNOSIS='".$_arr[$i]."' and STATUSID='1' order by KODE ASC");
			if($sql->getNumRows() > 0){
				//$val_1 = split(",",$data['sub_var1']); $i = 0;
				foreach($sql->getResultArray() as $ds){   
					echo '<label class="checkbox-inline font-weight-normal"><input type="checkbox" name="askep_imp_kolaborasi[]" id="askep_imp_kolaborasi" value="'.$ds['KODE'].'" class="simple"';
					//if($val_1[$i]==$ds['id_sub_var1']){echo "Checked"; $i++;} 
					echo '>  '.$ds['KOLABORASI'].' </label><br>';
				}
			}else{
				echo 'Tidak ada daftar Implementasi-Kolaborasi di diagnosis tersebut<br>';
			}
			endfor;
		}
		//e: kolaborasi
		
		$data['output'] = '';
		return view('askeb2_view',$data);
		
	}	  

	public function get_tpl_obat_racikan(){
		$nama_racikan = trim($this->request->getGet('nama_racikan'));
		$iddokter = session()->get('idp');
		$no_tabel = trim($this->request->getGet('no_tabel'));
		$output = $body = '';
		//$q = $this->db->query("select * from emr.e_resep_tmp  where aktif='1' and nama like '%".$nama_racikan."%' order by lower(nama) asc");
		$q = $this->dbfarmasi->query("select * from f_template_obat  where STATUSID='1' and TRIM(NAMA_RACIKAN)='".$nama_racikan."' and IDDOKTER='".$iddokter."' order by NAMA_RACIKAN asc");
		if ($q->getNumRows() > 0) {
			$no = 1;
		$header = $body = '';	
 foreach ($q->getResultArray() as $row) {
	 	
	
	if ($no == 1) {
		$obat_item_1 = $row['NAMA_OBAT'];
		$obat_itemkode_1 = $row['IDOBAT'];
		$obat_itemdosis_1 = $row['DOSIS'];
		$obat_itemcatatan_1 = $row['CATATAN'];
		
	} else {
		$body.='<table width="100%" id="obatitemDiv_'.$no_tabel.'" class="table table-bordered"><tr>
		<td width="45%"><input type="text" name="txtobat_item_'.$no_tabel.'_'.$no.'" id="txtobat_item_'.$no_tabel.'_'.$no.'" class="form-control-sm form-control" value="'.$row['NAMA_OBAT'].'">
		<input type="hidden" name="txtobat_itemkode_'.$no_tabel.'_'.$no.'" id="txtobat_itemkode_'.$no_tabel.'_'.$no.'" value="'.$row['IDOBAT'].'"> </td>
		<td width="15%"><input type="text" maxlength="6" name="txtobat_item_dosis_'.$no_tabel.'_'.$no.'" id="txtobat_item_dosis_'.$no_tabel.'_'.$no.'" class="form-control-sm form-control" value="'.$row['DOSIS'].'"></td>
		<td width="20%"><input type="text" maxlength="100" name="txtobat_item_catatan_'.$no_tabel.'_'.$no.'" id="txtobat_item_catatan_'.$no_tabel.'_'.$no.'" class="form-control-sm form-control" value="'.$row['CATATAN'].'"></td>
		<td width="20%"></td>
		</tr></table>
		';
		
	  }
		$no++;
 }	
 $footer ='';
$nama_racikan = $row['NAMA_RACIKAN'];			
$bentuk_racikan = $row['BENTUK_RACIKAN'];
$jumlah  = $row['QTY'];
$signa = $row['SIGNA'];
$total = $q->getNumRows();
 
}
echo $nama_racikan.'#'.$bentuk_racikan.'#'.$jumlah.'#'.$signa.'#'.$total.'#'.$obat_item_1.'#'.$obat_itemkode_1.'#'.$obat_itemdosis_1.'#'.$obat_itemcatatan_1.'#'.$body;
	}

	public function load_eresepto_asmedis(){
		$data = [];
		$data['idxpasien_1']=trim($this->request->getGet('idp'));
		$data['idxdaftar_1']=trim($this->request->getGet('idx'));
		$data['khash_1'] = trim($this->request->getGet('khash'));
		return view('browse/eresepto_asmedis_view',$data);
	}


	public function load_imgnotes_teks($idxpasien,$idxdaftar){
		$qnotes = $this->mrajal->get_img_anno($idxpasien,$idxdaftar);
		$jumnotes = $qnotes->getNumRows();
		$z =1;
		foreach ($qnotes->getResultArray() as $rnotes) {
			$dsp_note=trim($rnotes['note']);
			echo $z.'. '.$dsp_note.'';
			if (session()->get('idp')==$rnotes['CREATED_BY']): 
			echo '<a href="#" id="delklik" kode="'.$rnotes['ID'].'" title="Hapus"> <i class="fas fa-times"> </i> </i></a>';
			endif;
			echo '<input type="hidden" name="x'.$z.'" value="'.$rnotes['x1'].'" ><input type="hidden" name="y'.$z.'" value="'.$rnotes['y1'].'"><input type="hidden" name="h'.$z.'" value="'.$rnotes['height'].'"><input type="hidden" name="w'.$z.'" value="'.$rnotes['width'].'"><input type="hidden" name="n'.$z.'" value="'.$rnotes['note'].'">';
			echo '<br><br>';
			$z++;
		}
	}

	public function get_nilai_rujukan_lab_old(){
		$addwhere = '';
		$output = '';
		$satuan = '';
		$idkelompok = trim($this->request->getPost('idkelompok'));
		$nomer = trim($this->request->getPost('no'));
		$jk = trim($this->request->getPost('jk'));
		$th = trim($this->request->getPost('th'));
		$bln = trim($this->request->getPost('bln'));
		$hr = trim($this->request->getPost('hr'));
		if ($th!='' && $th > 0){
			$addwhere .=" and (".$th." BETWEEN a.UMUR_BAWAH and a.UMUR_ATAS) ";
			$satuan = 'Th';
		} 	
		else if ($th=='0' && $bln > 0){
			$addwhere .=" and (".$bln." BETWEEN a.UMUR_BAWAH and a.UMUR_ATAS) ";
			$satuan = 'Bln';
		} 	
		else if ( $bln=='0' && $hr > 0){
			$addwhere .=" and (".$hr." BETWEEN a.UMUR_BAWAH and a.UMUR_ATAS) ";
			$satuan = 'Hr';
		}
			$q = $this->db->query(" select b.NAMA_PEMERIKSAAN,b.SATUAN,a.* from m_lab_nilairujukan_detail a 
		left join m_lab_nilairujukan b on b.ID=a.IDNILAI_RUJUKAN
		where b.IDKELOMPOK='".$idkelompok."' and a.STATUSID=1 and (a.JENIS_KELAMIN='".$jk."' OR a.JENIS_KELAMIN='L/P') 
		and (a.UMUR_SATUAN='".$satuan."')
		".$addwhere."
		order by b.NAMA_PEMERIKSAAN ASC");
			$output .= ' <div style="max-height:450px; overflow-y:auto;"><table class="table table-bordered table-stripped table-hover m-2" width="100%" id="nilai_rujukan_lab">
									<thead>
									<tr class="bg-gradient-lightblue">
									
										<td width="20%">Jenis Pemeriksaan</td> 
										<td width="5%">Jenis Kelamin</td> 
										<td width="15%">Hasil</td> 
										<td width="10%">Satuan</td> 
										<td width="20%">Nilai Rujukan</td> 
										<td width="20%">Keterangan</td> 
										<td width="5%">Hasil Ubnormal?</td> 
										<td width="5%">Tampil</td> 
									</tr>
									</thead><tbody>';
				foreach ($q->getResultArray() as $row) {
						$nilai_rujukan = trim($row['NILAI_BAWAH']).' - '.trim($row['NILAI_ATAS']);
						$nilai_rujukan_bawah = trim($row['NILAI_BAWAH']);
						$nilai_rujukan_atas = trim($row['NILAI_ATAS']);
					
											$array_item =[''=>'1']; 
			$output.='
									<tr>
									
									'.hidden_('txtidpemeriksaan_'.$nomer.'['.@$row['ID'].']',@$row['ID']).'
									'.hidden_('txtnamapemeriksaan_'.$nomer.'['.@$row['ID'].']',@$row['NAMA_PEMERIKSAAN']).'
									'.hidden_('txtjenis_kelamin_'.$nomer.'['.@$row['ID'].']',@$row['JENIS_KELAMIN']).'
									'.hidden_('txtsatuan_'.$nomer.'['.@$row['ID'].']',@$row['SATUAN']).'
									'.hidden_('txtnilai_rujukan_bawah_'.$nomer.'['.@$row['ID'].']',@$nilai_rujukan_bawah).'
									'.hidden_('txtnilai_rujukan_atas_'.$nomer.'['.@$row['ID'].']',@$nilai_rujukan_atas).'
									</td> 
									<td width="25%">'.$row['NAMA_PEMERIKSAAN'].'
								
									</td> 
									<td width="5%">'.$row['JENIS_KELAMIN'].'</td> 
									<td width="15%"><input type="text" placeholder="[Hasil Pemeriksaan]" class="form-control form-control-sm " name="txthasil_pemeriksaan_'.$nomer.'['.@$row['ID'].']" id="txthasil_pemeriksaan" maxlength="40" value="'.@$hasil_pemeriksaan.'" size="20" data-toggle="tooltip" data-placement="top" title="" data-original-title="[Hasil Pemeriksaan]" readonly="">
									</td> 
									<td width="10%">'.$row['SATUAN'].'</td> 
									<td width="20%">'.$nilai_rujukan.'</td>
									<td width="20%"><input type="text" placeholder="[Keterangan]" class="form-control form-control-sm" name="txtketerangan_'.$nomer.'['.@$row['ID'].']" id="txtketerangan" maxlength="255" value="'.@$keterangan.'" size="20" data-toggle="tooltip" data-placement="top" title="" data-original-title="[Keterangan]" readonly=""></td> '; 
								$array_item =[''=>'1']; 
			$output.='<td width="5%"><input type="checkbox" name="txtsel_ubnormal_'.$nomer.'['.@$row['ID'].']" id="txtsel_ubnormal" class="simple" value="1"></td> 
			<td width="5%"><input type="checkbox" name="txttampil_'.$nomer.'[]" id="txttampil" class="simple required" value="1">  
									</tr>
								';  
				}					
			$output .= '</tbody></table></div><br>';
			$output .= '<script>
			var btable = $(\'#nilai_rujukan_lab\').DataTable( {
			destroy: true, 
			paging:false,
			responsive: false,
			scrollX: false,
			searching: true,
			autoWidth: false,
			fixedColumns: true,
			fixedHeader: true
			
			} );';
		$output.='	 $(document).on(\'click\',\'table#nilai_rujukan_lab tbody #txtcheck\',function() {
			let isChecked = $(this).is(\':checked\');
			let row = $(this).closest(\'tr\');
			if (isChecked) {
					row.find(\'input[type="text"]\').prop(\'readonly\', false);
					// row.find(\'input[id="txthasil_pemeriksaan"]\').addClass(\'required\');
				
				
			} else {
					row.find(\'input[type="text"]\').prop(\'readonly\', true);
					row.find(\'input[type="text"]\').val(\'\');
					row.find(\'input[type="checkbox"]\').prop(\'checked\', false);
						// row.find(\'input[id="txthasil_pemeriksaan"]\').removeClass(\'required\');
			
			}	
		});';
			
			$output .= '</script>';
			return $output;
	}	

		public function get_nilai_rujukan_lab(){
		$addwhere = '';
		$output = '';
		$satuan = '';
		$idkelompok = trim($this->request->getPost('idkelompok'));
		$nomer = trim($this->request->getPost('no'));
		$jk = trim($this->request->getPost('jk'));
		$th = trim($this->request->getPost('th'));
		$bln = trim($this->request->getPost('bln'));
		$hr = trim($this->request->getPost('hr'));
		if ($th!='' && $th > 0){
			$addwhere .=" and (".$th." BETWEEN UMUR_BAWAH and UMUR_ATAS) ";
			$satuan = 'Th';
		} 	
		else if ($th=='0' && $bln > 0){
			$addwhere .=" and (".$bln." BETWEEN UMUR_BAWAH and UMUR_ATAS) ";
			$satuan = 'Bln';
		} 	
		else if ( $bln=='0' && $hr > 0){
			$addwhere .=" and (".$hr." BETWEEN UMUR_BAWAH and UMUR_ATAS) ";
			$satuan = 'Hr';
		}

		$sql = "select a.* from m_lab_nilairujukan a 
		where a.IDKELOMPOK='".$idkelompok."' and a.STATUSID=1  and  a.IS_HAVE_PARAM=1 order by a.PARENTID ASC,a.URUTAN ASC";

		// $sql1 = "select b.NAMA_PEMERIKSAAN,b.SATUAN,a.* from m_lab_nilairujukan b 
		// left join m_lab_nilairujukan_detail  a on b.ID=a.IDNILAI_RUJUKAN
		// where b.IDKELOMPOK='".$idkelompok."' and a.STATUSID=1 and a.JENIS_KELAMIN='L/P'
		// ".$addwhere."
		// and  b.IS_HAVE_PARAM=1 order by b.URUTAN ASC";
    
		// if ($this->db->query($sql)->getNumRows() > 0) {
		// 	$q = $this->db->query($sql);
		// } else {
		// 	$q = $this->db->query($sql1);
		// }	
		$q = $this->db->query($sql);
			$output .= ' <div style="max-height:450px; overflow-y:auto;"><table class="table table-bordered table-stripped table-hover m-2" width="100%" id="nilai_rujukan_lab">
									<thead>
									<tr class="bg-gradient-lightblue">
										<td width="25%">Jenis Pemeriksaan</td> 
										<td width="15%">Metode</td> 
										<td width="15%">Hasil</td> 
										<td width="10%">Satuan</td> 
										<td width="25%">Nilai Rujukan</td> 
										<td width="5%">Hasil Ubnormal?</td> 
										<td width="5%">Tampil</td> 
									</tr>
									</thead><tbody>';
				foreach ($q->getResultArray() as $row) {
						$qparent = $this->db->query("select NAMA_PEMERIKSAAN from m_lab_nilairujukan where ID='".$row['PARENTID']."' limit 1");
						$rparent = $qparent->getRow();
						if ($qparent->getNumRows() > 0) {
						$nama_pemeriksaan='<span class="badge badge-default">'.@$rparent->NAMA_PEMERIKSAAN.'</span>';
						} else {
						$nama_pemeriksaan ='';
						}
		$nilai_rujukan = '';			
		$sql1 = $this->db->query("select * from m_lab_nilairujukan_detail where IDNILAI_RUJUKAN='".$row['ID']."' and (JENIS_KELAMIN='".$jk."' OR JENIS_KELAMIN='L/P')
		".($satuan ? "and UMUR_SATUAN='".$satuan."'" : "")."
		".$addwhere." and STATUSID=1 ORDER BY (UMUR_ATAS - UMUR_BAWAH) ASC limit 1");				
		if ($sql1->getNumRows() > 0) {
			$r1 = $sql1->getRow();
			$nilai_rujukan = (trim($r1->NILAI_BAWAH)!='' ? trim($r1->NILAI_BAWAH).' - '.trim($r1->NILAI_ATAS) : trim($r1->NILAI_ATAS));
			$jenis_kelamin = $r1->JENIS_KELAMIN;
		} else {
			$sql2 = $this->db->query("select * from m_lab_nilairujukan_detail where IDNILAI_RUJUKAN='".$row['ID']."' and STATUSID=1 limit 1");		
			if ($sql2->getNumRows() > 0) {
			$r2 = $sql2->getRow();
			$nilai_rujukan = (trim($r2->NILAI_BAWAH)!='' ? trim($r2->NILAI_BAWAH).' - '.trim($r2->NILAI_ATAS) : trim($r2->NILAI_ATAS));
			$jenis_kelamin = $r2->JENIS_KELAMIN;
			} else {
			$nilai_rujukan = '';
			$jenis_kelamin = @$jk;
			}
		}	
						
			$output.='
									<tr>
									
									'.hidden_('txtidpemeriksaan_'.$nomer.'['.@$row['ID'].']',@$row['ID']).'
									'.hidden_('txtnamapemeriksaan_'.$nomer.'['.@$row['ID'].']',@$row['NAMA_PEMERIKSAAN']).'
									'.hidden_('txtsatuan_'.$nomer.'['.@$row['ID'].']',@$row['SATUAN']).'
									<input type="hidden" name="txtjenis_kelamin_'.$nomer.'['.@$row['ID'].']" id="txtjenis_kelamin_'.$nomer.'['.@$row['ID'].']" class="jenis_kelamin_'.@$row['ID'].'"  value="'.@$jenis_kelamin.'">
								 
									<td width="25%">'.$row['NAMA_PEMERIKSAAN'].'  '.$nama_pemeriksaan.'
									</td> 
									<td width="15%"><input type="text" placeholder="[Metode]" class="form-control form-control-sm " name="txtmetode_'.$nomer.'['.@$row['ID'].']" id="txtmetode_'.$nomer.'_'.$row['ID'].'" maxlength="40" value="'.@$metode.'" size="20" data-toggle="tooltip" data-placement="top" title="" data-original-title="[Metode]">
									</td> 
									<td width="15%"><input type="text" placeholder="[Hasil Pemeriksaan]" class="form-control form-control-sm " name="txthasil_pemeriksaan_'.$nomer.'['.@$row['ID'].']" id="txthasil_pemeriksaan" maxlength="40" value="'.@$hasil_pemeriksaan.'" size="20" data-toggle="tooltip" data-placement="top" title="" data-original-title="[Hasil Pemeriksaan]">
									</td> 
									<td width="10%">'.$row['SATUAN'].'</td> 
									<td width="25%">
										<div class="input-group">
						<input type="text" name="txtnilai_normal_'.$nomer.'['.@$row['ID'].']" id="txtnilai_normal_'.$nomer.'['.@$row['ID'].']" class="form-control form-control-sm nilainormal_'.@$row['ID'].'"   value="'.@$nilai_rujukan.'" maxlength="100" placeholder="[Nilai Normal]">
						<span class="input-group-append">
							<button id="btncari" data-idpemeriksaan="'.$row['ID'].'" data-idkelompok="'.$idkelompok.'" data-nomer="'.$nomer.'" type="button" class="btn btn-default btn-sm"><i class="fa fa-search"></i></button>
						</span>
					</div>';
			$output.='<td width="5%"><input type="checkbox" name="txtsel_ubnormal_'.$nomer.'['.@$row['ID'].']" id="txtsel_ubnormal" class="simple" value="1"></td> 
			<td width="5%"><input type="checkbox" name="txttampil_'.$nomer.'['.@$row['ID'].']" id="txttampil" class="simple" value="1">  
									</tr>
								';  
				}					
			$output .= '</tbody></table></div><br>';
			$output .= '<script>
			var btable = $(\'#nilai_rujukan_lab\').DataTable( {
			destroy: true, 
			paging:false,
			responsive: false,
			scrollX: false,
			searching: true,
			autoWidth: false,
			fixedColumns: true,
			ordering: false,
			fixedHeader: true
			
			} );
	
			';

			$output .= '</script>';
			return $output;
	}	
}
