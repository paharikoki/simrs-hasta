<?php
/* Library for web app by irfani@gmail.com */

namespace App\Libraries;
use App\Models\Mreg;
use App\Models\Mapp;
use App\Models\Mrajal;
use App\Models\Mranap;
use App\Models\Mpenunjang;
use App\Libraries\Tree;
use CodeIgniter\HTTP\URI;
use CodeIgniter\HTTP\RequestInterface;

class Lsimrs
{
	protected $db;

	public function __construct()
	{
		$this->db = db_connect();
		$this->mreg = new Mreg();
		$this->mapp = new Mapp();
		$this->mrajal = new Mrajal();
		$this->mranap = new Mranap();
		$this->mpenunjang = new Mpenunjang();
	}


	
	public function current_url()
	{
			$request = service('request'); // Get the request instance
			$uri = current_url(); // Get the base URL
			$queryString = $request->getServer('QUERY_STRING'); // Get query string
	
			return !empty($queryString) ? $uri . '?' . $queryString : $uri;
	}
	
	public function dep_treeview($addwhere, $coldb = '')
	{
		$config['ul_class'] = 'treeview';
		$config['table'] = 'departments';
		$tree = new Tree($config);

		$output = '';
		$options = '';
		$output .= '<select name="selparent" id="selparent" class="required select2 form-control form-control-sm" style="width:100%;"  
		title="[Pilih Departemen]">';
		$output .= '<option value="">[Pilih Departemen]</option>';
		$output .= '<option value="0">-- Root -- </option>';
		$get_options = $tree->dep_getTree($addwhere, 0, 0);
		if (count((array)$get_options) > 0) {
			foreach ($get_options as $key => $value) {
				$sel = ($key == $coldb) ? ' selected' : '';
				$options .= "<option value=$key" . $sel . ">$value</option>\n";
			}
		}
		$output .= $options;
		$output .= '</select>';
		return $output;
	}

	public function dep_treeview_1($addwhere, $addname = '', $coldb = '')
	{
		$config['ul_class'] = 'treeview';
		$config['table'] = 'departments';
		$tree = new Tree($config);

		$output = '';
		$options = '';
		$output .= '<select name="' . $addname . '" id="' . $addname . '" class="required select2 form-control form-control-sm" style="width:100%;"  
		title="[Pilih Departemen]">';
		$output .= '<option value="">[Pilih Departemen]</option>';
		$output .= '<option value="0">-- Root -- </option>';
		$get_options = $tree->dep_getTree($addwhere, 0, 0);
		if (count((array)$get_options) > 0) {
			foreach ($get_options as $key => $value) {
				$sel = ($key == $coldb) ? ' selected' : '';
				$options .= "<option value=$key" . $sel . ">$value</option>\n";
			}
		}
		$output .= $options;
		$output .= '</select>';
		return $output;
	}

	public function dep_treeview_2($addwhere, $addname = '', $coldb = '', $isrequired = 1)
	{
		$config['ul_class'] = 'treeview';
		$config['table'] = 'departments';
		$tree = new Tree($config);

		$output = '';
		$options = '';
		$required = ($isrequired == 1) ? 'required' : '';
		$output .= '<select name="' . $addname . '" id="' . $addname . '" class="' . $required . ' select2 form-control form-control-sm" style="width:100%;"  
		title="[Pilih Departemen]">';
		$output .= '<option value="">[Pilih Departemen]</option>';
		$output .= '<option value="0">-- Root -- </option>';
		$get_options = $tree->dep_getTree($addwhere, 0, 0);
		if (count((array)$get_options) > 0) {
			foreach ($get_options as $key => $value) {
				$sel = ($key == $coldb) ? ' selected' : '';
				$options .= "<option value=$key" . $sel . ">$value</option>\n";
			}
		}
		$output .= $options;
		$output .= '</select>';
		return $output;
	}

	public function penjamin($val = '', $isrequired = 1)
	{

		$required = ($isrequired == 1) ? 'required' : '';
		$qcb = $this->mapp->qpenjamin(0);
		$output = '<select name="selpenjamin" id="selpenjamin" class="select2 form-control form-control-sm ' . $required . '" style="width:100%;" data-toggle="tooltip" 
		data-placement="top" title="[Pilih Penjamin]">';
		$output .=  '<option value="">[Pilih Penjamin]</option>';
		foreach ($qcb->getResult('array') as $rcb) {
			$sel = ($val == $rcb['ID']) ? ' selected' : '';
			$output .=  '<option value="' . $rcb['ID'] . '"' . $sel . '>' . $rcb['NAMA'] . '</option>';
		}
		$output .=  '</select>';
		return $output;
	}

	public function penjamin_spesifik($val = '', $isrequired = 1, $addwhere = '')
	{

		$required = ($isrequired == 1) ? 'required' : '';
		$qcb = $this->mapp->qpenjamin_1($addwhere);
		$output = '<select name="selpenjamin_sp" id="selpenjamin_sp" class="select2 form-control form-control-sm ' . $required . '" data-toggle="tooltip" 
		data-placement="top" title="[Pilih Penjamin]">';
		$output .=  '<option value="">[Pilih Penjamin]</option>';
		foreach ($qcb->getResult('array') as $rcb) {
			$sel = ($val == $rcb['ID']) ? ' selected' : '';
			$output .=  '<option value="' . $rcb['ID'] . '"' . $sel . '>' . $rcb['NAMA'] . '</option>';
		}
		$output .=  '</select>';
		return $output;
	}

	public function penjamin_spesifik_1($name = '', $val = '', $isrequired = 1, $addwhere = '')
	{

		$required = ($isrequired == 1) ? 'required' : '';
		$qcb = $this->mapp->qpenjamin_1($addwhere);
		$output = '<select name="' . $name . '" id="' . $name . '" class="select2 form-control form-control-sm ' . $required . '" data-toggle="tooltip" 
		data-placement="top" title="[Pilih Penjamin]">';
		$output .=  '<option value="">[Pilih Penjamin]</option>';
		foreach ($qcb->getResult('array') as $rcb) {
			$sel = ($val == $rcb['ID']) ? ' selected' : '';
			$output .=  '<option value="' . $rcb['ID'] . '"' . $sel . '>' . $rcb['NAMA'] . '</option>';
		}
		$output .=  '</select>';
		return $output;
	}

	public function penjamin_cob($val = '', $isrequired = 1)
	{

		$required = ($isrequired == 1) ? 'required' : '';
		$qcb = $this->mapp->qpenjamin_cob(0);
		$output = '<select name="selcob_penjamin_1" id="selcob_penjamin_1" class="select2 form-control form-control-sm ' . $required . '" style="width:100%;" data-toggle="tooltip" 
		data-placement="top" title="[Pilih Penjamin COB]">';
		$output .=  '<option value="">[Pilih Penjamin COB]</option>';
		foreach ($qcb->getResult('array') as $rcb) {
			$sel = ($val == $rcb['ID']) ? ' selected' : '';
			$output .=  '<option value="' . $rcb['ID'] . '"' . $sel . '>' . $rcb['NAMA'] . '</option>';
		}
		$output .=  '</select>';
		return $output;
	}

	public function profesi($isrequired = 1)
	{

		$required = ($isrequired == 1) ? 'required' : '';
		$q = $this->mapp->qprofesi(0);
		$output = '<select name="selprofesi" id="selprofesi" class="form-control form-control-sm ' . $required . '" data-toggle="tooltip" 
		data-placement="top" title="[Pilih Profesi]">';
		$output .=  '<option value="">[Pilih Profesi]</option>';
		foreach ($q->getResult('array') as $r) {
			$sel = ''; //($val == $val_)?' selected':'';	
			$output .=  '<option value="' . $r['ID'] . '"' . $sel . '>' . $r['NAME'] . '</option>';
		}
		$output .=  '</select>';
		return $output;
	}


	public function poliklinik($fsel = '', $isrequired = 1)
	{
		$required = ($isrequired == 1) ? 'required' : '';
		$output = '';
		$q = $this->mapp->qpoly(0);
		$output .= '<select name="selklinik" id="selklinik" class="select2 form-control form-control-sm ' . $required . '" style="width:100%;!important">';
		$output .= '<option value="">[Pilih Klinik]</option>';

		foreach ($q->getResultArray() as $row) {
			$sel = ($row['ID'] == $fsel) ? ' selected="selected"' : '';
			$output .= '<option value="' . $row['ID'] . '"' . $sel . '>' . $row['NAMA'] . '</option>';
		}
		$output .= '</select>';
		return $output;
	}

	public function poliklinik_1($fsel = '', $isrequired = 1, $addname = '')
	{
		$required = ($isrequired == 1) ? 'required' : '';
		$output = '';
		$q = $this->mapp->qpoly(0);
		$output .= '<select name="' . $addname . '" id="' . $addname . '" class="select2 form-control form-control-sm ' . $required . '" style="width:100%;!important">';
		$output .= '<option value="">[Pilih Klinik]</option>';

		foreach ($q->getResultArray() as $row) {
			$sel = ($row['ID'] == $fsel) ? ' selected="selected"' : '';
			$output .= '<option value="' . $row['ID'] . '"' . $sel . '>' . $row['NAMA'] . '</option>';
		}
		$output .= '</select>';
		return $output;
	}

	public function poliklinik_2($fsel='',$isrequired=1,$addname='',$addwhere='') {
		$required = ($isrequired==1)?'required':'';
		$output='';
		$q = $this->mapp->qpoly_1($addwhere);
		$output.='<select name="'.$addname.'" id="'.$addname.'" class="select2 form-control form-control-sm '.$required.'" style="width:100%;!important" >';
		$output.='<option value="">[Pilih Klinik]</option>';
  
		foreach ($q->getResultArray() as $row) {
			$sel =($row['ID']==$fsel)?' selected="selected"':'';
			$output.='<option value="'.$row['ID'].'"'.$sel.'>'.$row['NAMA'].'</option>';
		 }
		$output.='</select>';
		return $output;
	}

	public function hubungan_dengan_pasien($fsel='',$isrequired=1,$addname='') {
		$required = ($isrequired==1)?'required':'';
		$output='';
		$qpekerjaan = $this->mapp->qhubungankeluarga(0);

		$output.= '<select name="'.$addname.'" id="'.$addname.'" class="select2 form-control form-control-sm '.$required.'">
		  <option value="">[Pilih Hubungan dengan Pasien]</option>';
		
		foreach ($qpekerjaan->getResultArray() as $rpek) {
			$sel = ($rpek['ID']==$fsel)?' selected="selected"':'';
		  $output.= '<option value="'.$rpek['ID'].'" '.$sel.'>'.$rpek['HUBUNGAN'].'</option>';
		}
		$output.= ' </select>';
		return $output;
	}


	public function pendidikan($fsel='',$isrequired=1) {
		$required = ($isrequired==1)?'required':'';
		$output='';
		$q = $this->mapp->qpendidikan(0);
		$output .= '<select name="selpendidikan" id="selpendidikan" class="select2 form-control form-control-sm ' . $required . '" data-toggle="tooltip" 
		data-placement="top" title="[Pilih Pendidikan]">';
		$output .= '<option value="">[Pilih Pendidikan]</option>';

		foreach ($q->getResultArray() as $row) {
			$sel = ($row['ID'] == $fsel) ? ' selected="selected"' : '';
			$output .= '<option value="' . $row['ID'] . '"' . $sel . '>' . $row['PENDIDIKAN'] . '</option>';
		}
		$output .= '</select>';
		return $output;
	}


	public function kualifikasi_pendidikan($fsel = '', $isrequired = 1)
	{
		$required = ($isrequired == 1) ? 'required' : '';
		$output = '';
		$q = $this->mapp->qkualifikasi_pendidikan(0);
		$output .= '<select name="selkualifikasi_pendidikan" id="selkualifikasi_pendidikan" class="select2 form-control form-control-sm ' . $required . '" data-toggle="tooltip" 
		data-placement="top" title="[Pilih Kualifikasi Pendidikan]">';
		$output .= '<option value="">[Pilih Kualifikasi Pend]</option>';

		foreach ($q->getResultArray() as $row) {
			$sel = ($row['ID'] == $fsel) ? ' selected="selected"' : '';
			$output .= '<option value="' . $row['ID'] . '"' . $sel . '>' . $row['NAME'] . '</option>';
		}
		$output .= '</select>';
		return $output;
	}

	public function pekerjaan($fsel = '', $addname = '', $isrequired = 1)
	{
		$required = ($isrequired == 1) ? 'required' : '';
		$output = '';
		$q = $this->mapp->qpekerjaan(0);
		$output .= '<select name="' . $addname . '" id="' . $addname . '" class="select2 form-control form-control-sm ' . $required . '" data-toggle="tooltip" 
		data-placement="top" title="[Pilih Pekerjaan]">';
		$output .= '<option value="">[Pilih Pekerjaan]</option>';

		foreach ($q->getResultArray() as $row) {
			$sel = ($row['ID'] == $fsel) ? ' selected="selected"' : '';
			$output .= '<option value="' . $row['ID'] . '"' . $sel . '>' . $row['PEKERJAAN'] . '</option>';
		}
		$output .= '</select>';
		return $output;
	}

	public function jobs($fsel = '', $addname = '', $isrequired = 1)
	{
		$required = ($isrequired == 1) ? 'required' : '';
		$output = '';
		$q = $this->mapp->qjobs(0);
		$output .= '<select name="' . $addname . '" id="' . $addname . '" class="select2 form-control form-control-sm ' . $required . '" data-toggle="tooltip" 
		data-placement="top" title="[Pilih Jabatan]">';
		$output .= '<option value="">[Pilih Jabatan]</option>';

		foreach ($q->getResultArray() as $row) {
			$sel = ($row['ID'] == $fsel) ? ' selected="selected"' : '';
			$output .= '<option value="' . $row['ID'] . '"' . $sel . '>' . $row['JOBTITLE'] . '</option>';
		}
		$output .= '</select>';
		return $output;
	}



	public function get_alldokter($fsel = '', $isrequired = 1)
	{
		$required = ($isrequired == 1) ? 'required' : '';
		$output = '';
		$q = $this->mapp->qdokter(0);
		$output .= '<select name="seldokter" id="seldokter" class="select2 form-control form-control-sm ' . $required . '">';
		$output .= '<option value="">[ Pilih Dokter ]</option>';

		foreach ($q->getResultArray() as $row) {
			$sel = ($row['ID'] == $fsel) ? ' selected="selected"' : '';
			$output .= '<option value="' . $row['ID'] . '"' . $sel . '>' . $row['fullname'] . '</option>';
		}
		$output .= '</select>';
		return $output;
	}

	public function get_alldokter_1($fsel = '', $isrequired = 1, $addname = '') {
		$required = ($isrequired == 1) ? 'required' : '';
		$output = '';
		$q = $this->mapp->qdokter(0);
		$output .= '<select name="' . $addname . '" id="' . $addname . '" class="select2 form-control form-control-sm ' . $required . '">';
		$output .= '<option value="">[ Pilih Dokter ]</option>';

		foreach ($q->getResultArray() as $row) {
			$sel = ($row['ID'] == $fsel) ? ' selected="selected"' : '';
			$output .= '<option value="' . $row['ID'] . '"' . $sel . '>' . $row['fullname'] . '</option>';
		}
		$output .= '</select>';
		return $output;
	}


	public function get_alldokter_spesifik($fsel = '', $isrequired = 1, $addname = '',$addwhere='') {
		$required = ($isrequired == 1) ? 'required' : '';
		$output = '';
		$q = $this->mapp->get_dokter_spesifik($addwhere);
		$output .= '<select name="' . $addname . '" id="' . $addname . '" class="select2 form-control form-control-sm ' . $required . '">';
		$output .= '<option value="">[ Pilih Dokter ]</option>';

		foreach ($q->getResultArray() as $row) {
			$sel = ($row['ID'] == $fsel) ? ' selected="selected"' : '';
			$output .= '<option value="' . $row['ID'] . '"' . $sel . '>' . $row['fullname'] . '</option>';
		}
		$output .= '</select>';
		return $output;
	}


	public function get_allperawat($fsel = '', $isrequired = 1) {
		$required = ($isrequired == 1) ? 'required' : '';
		$output = '';
		$q = $this->mapp->qperawat(0);
		$output .= '<select name="selperawat" id="selperawat" class="select2 form-control form-control-sm ' . $required . '">';
		$output .= '<option value="">[ Pilih Perawat / Bidan ]</option>';

		foreach ($q->getResultArray() as $row) {
			$sel = ($row['ID'] == $fsel) ? ' selected="selected"' : '';
			$output .= '<option value="' . $row['ID'] . '"' . $sel . '>' . $row['fullname'] . '</option>';
		}
		$output .= '</select>';
		return $output;
	}

	public function get_allperawat_1($fsel = '', $isrequired = 1, $addname = '') {
		$required = ($isrequired == 1) ? 'required' : '';
		$output = '';
		$q = $this->mapp->qperawat(0);
		$output .= '<select name="' . $addname . '" id="' . $addname . '" class="select2 form-control form-control-sm ' . $required . '">';
		$output .= '<option value="">[ Pilih Perawat / Bidan ]</option>';

		foreach ($q->getResultArray() as $row) {
			$sel = ($row['ID'] == $fsel) ? ' selected="selected"' : '';
			$output .= '<option value="' . $row['ID'] . '"' . $sel . '>' . $row['fullname'] . '</option>';
		}
		$output .= '</select>';
		return $output;
	}

	public function get_ruang($val = '', $isrequired = 1) {

		$required = ($isrequired == 1) ? 'required' : '';
		$qcb = $this->mapp->qkamarkelas(0);
		$output = '<select name="selkamar" id="selkamar" class="select2 form-control form-control-sm ' . $required . '" style="width:100%;" data-toggle="tooltip" 
		data-placement="top" title="[Pilih Kamar/Ruang]">';
		$output .=  '<option value="">[Pilih Kamar/Ruang]</option>';
		foreach ($qcb->getResult('array') as $rcb) {
			$sel = ($val == $rcb['ID']) ? ' selected' : '';
			$output .=  '<option value="' . $rcb['ID'] . '"' . $sel . '>' . $rcb['NAMA'] . '</option>';
		}
		$output .=  '</select>';
		return $output;
	}

	public function get_statusmasukranap($fsel = '',$isrequired=1) {
		$output='';
		$isrequired = ($isrequired == 1) ? 'required' : '';
		$q = $this->mranap->qstatusmasukranap(0);
		$output.='<select name="selmasuk" id="selmasuk" class="select2 form-control form-control-sm '.$isrequired.'">';
		$output.='<option value="">[Pilih Status Masuk Ranap]</option>';
		foreach ($q->getResultArray() as $row) {
			$sel =($row['ID']==$fsel)?' selected="selected"':'';
			$output.='<option value="'.$row['ID'].'"'.$sel.'>'.$row['NAMASTATUS'].'</option>';
		}
		$output.='</select>';
		return $output;
	}

	public function get_statusmasukranap_multi($fsel = '')
	{
		$output='';
		$q = $this->mranap->qstatusmasukranap(0);
		$output.='<select name="selmasuk[]" id="selmasuk" class="required" multiple="multiple">';
			$_arr = explode(',',$fsel);
		foreach ($q->getResultArray() as $row) {
			$sel = (in_array($row['ID'],$_arr,true))?' checked="checked"':'';
			$output.='<option value="'.$row['ID'].'"'.$sel.'>'.$row['NAMASTATUS'].'</option>';
		}
		$output.='</select>';
		return $output;
	}

	public function get_statuskeluarranap($fsel='',$isrequired=1) {
		$output='';
		$isrequired = ($isrequired == 1) ? 'required' : '';
		$q = $this->mranap->qstatuskeluarranap(0);
		$output.='<select name="selkeluar" id="selkeluar" class="select2 form-control form-control-sm '.$isrequired.'">';
		$output.='<option value="">[Pilih Status Keluar Ranap]</option>';
		foreach ($q->getResultArray() as $row) {
			$sel =($row['ID']==$fsel)?' selected="selected"':'';
			$output.='<option value="'.$row['ID'].'"'.$sel.'>'.$row['NAMASTATUS'].'</option>';
		 }
		$output.='</select>';
		return $output;
	}

	public function get_statuskeluarranap_multi($fsel='') {
		$output='';
		$q = $this->mranap->qstatuskeluarranap(0);
		$output.='<select name="selkeluar[]" id="selkeluar" class="required" multiple="multiple">';
	
	  $sel = ($fsel=='all')?' selected="selected"':'';
	 foreach ($q->getResultArray() as $row) {
			$sel =($row['ID']==$fsel)?' selected="selected"':'';
			$output.='<option value="'.$row['ID'].'"'.$sel.'>'.$row['NAMASTATUS'].'</option>';
		 }
		$output.='</select>';
		return $output;
	}

	


	public function getLastNoBILL($p = 0)
	{

		$sql = $this->mreg->nobill_max($addwhere = '');
		if (count($sql->getResult()) > 0):
			$d	= $sql->getResult('array');
			$no	= $d[0]['maxid'] + $p;
		else:
			$no = 1;
		endif;
		return $no;
	}

	public function getLastIDXDAFTAR($p = 0)
	{

		$sql = $this->mreg->daftar_max_id();
		if (count($sql->getResult()) > 0):
			$d	= $sql->getResult('array');
			$no	= $d[0]['maxid'] + $p;
		else:
			$no = 1;
		endif;
		return $no;
	}

	public function getLastIDXPASIEN($p = 0)
	{

		$sql = $this->mreg->pasien_max_id();
		if (count($sql->getResult()) > 0):
			$d	= $sql->getResult('array');
			$no	= $d[0]['maxid'] + $p;
		else:
			$no = 1;
		endif;
		return $no;
	}

	public function getLastNORAWAT()
	{
		$tanggal = date("Y-m-d");
		$q = $this->db->query("SELECT LAST_NUMBER AS qty FROM t_pendaftaran_log WHERE TANGGAL='" . $tanggal . "'");
		if (count($q->getResult()) > 0) {
			$r = $q->getResult('array');
			$number = $r[0]['qty'] + 1;
			$nourut = date('ymd') . str_pad($number, DIGIT_NORAWAT, '0', STR_PAD_LEFT);
			$this->db->query("UPDATE t_pendaftaran_log SET LAST_NUMBER='" . $number . "' WHERE TANGGAL='" . $tanggal . "'");
			return $nourut;
		} else {
			$number = 1;
			$nourut = date('ymd') . str_pad($number, DIGIT_NORAWAT, '0', STR_PAD_LEFT);
			$this->db->query("INSERT INTO t_pendaftaran_log (TANGGAL,LAST_NUMBER)
		VALUES ('" . $tanggal . "', '" . $number . "')");
			return $nourut;
		}
	}

	public function kelompok_pasien($id = '', $isrequired = 1)
	{
		$output = '';
		$required = ($isrequired == 1) ? 'required' : '';
		$output .= '<select id="selkelompok_pasien" name="selkelompok_pasien"
		class="' . $required . ' form-control form-control-sm" data-toggle="tooltip"
		data-placement="top" title="[Pilih Kelompok Pasien]">
		<option value="">[Pilih Kelompok Pasien]</option>';
		$qkel = $this->mapp->qkelompok_pasien();
		foreach ($qkel->getResult('array') as $rkel) :
			$sel = ($rkel['ID'] == $id) ? ' selected' : '';
			$output .=  '<option value="' . $rkel['ID'] . '"' . $sel . '>' . $rkel['NAMA'] . '</option>';
		endforeach;

		$output .= '</select>';
		return $output;
	}

	public function get_nama_karyawan($id)
	{
		$nama_lengkap = '';
		if (!empty($id)) {
				$q = $this->mapp->users_select($id);
			if ($q && $q->getNumRows() > 0) {
				
					$row = $q->getRow();

							$nama = $row->FIRSTNAME . ' ' . $row->LASTNAME;
							$gelar_depan = ($row->GELAR_DEPAN == '') ? '' : $row->GELAR_DEPAN . '.';
							$gelar_belakang = ($row->GELAR_BELAKANG == '') ? '' : ',' . $row->GELAR_BELAKANG;

							$nama_lengkap = trim($gelar_depan . ' ' . ucwords(strtolower($nama)) . $gelar_belakang);
			} 
		} 
		return $nama_lengkap;
	}

	public function get_nama_karyawan_1($id)
	{
		// if ($id!='') {
		// 	$q = $this->mapp->users_select($id);
		// 	if (count($q->getResult()) > 0) {
		// 		$nama = $q->getRow()->FIRSTNAME.' '.$q->getRow()->LASTNAME;
		// 		$nik = $q->getRow()->NIK_ASLI;
		// 		$gelar_depan = ($q->getRow()->GELAR_DEPAN=='')?'':$q->getRow()->GELAR_DEPAN.'.';
		// 		$gelar_belakang = ($q->getRow()->GELAR_BELAKANG=='')?'':','.$q->getRow()->GELAR_BELAKANG;
		// 		$nama_lengkap = $gelar_depan.' '.ucwords(strtolower($nama)).''.$gelar_belakang.'<br> NIK. '.$nik;
		// 	}	
		// } else {
		// 	$nama_lengkap = '';
		// }
		// return $nama_lengkap;
		$nama_lengkap = '';
		if (!empty($id)) {
				$q = $this->mapp->users_select($id);
			if ($q && $q->getNumRows() > 0) {
				
					$row = $q->getRow();

							$nama = $row->FIRSTNAME . ' ' . $row->LASTNAME;
							$gelar_depan = ($row->GELAR_DEPAN == '') ? '' : $row->GELAR_DEPAN . '.';
							$gelar_belakang = ($row->GELAR_BELAKANG == '') ? '' : ',' . $row->GELAR_BELAKANG;

							$nama_lengkap = '<u>' . trim($gelar_depan . ' ' . ucwords(strtolower($nama)) . $gelar_belakang) . '</u><br> NIK. ' . $row->NIK_ASLI;
			} 
		} 
		return $nama_lengkap;
	}

	public function get_karyawan_medis($fsel = '', $isrequired = 1)
	{
		$required = ($isrequired == 1) ? 'required' : '';
		$output = '';
		$idprofesi = '1,7';
		$q = $this->mapp->users_profesi_medis($idprofesi);
		$output .= '<select name="selkaryawan" id="selkaryawan" class="select2 form-control form-control-sm ' . $required . '">';
		$output .= '<option value="">[Pilih Karyawan]</option>';

		foreach ($q->getResultArray() as $row) {
			$nama = $row['FIRSTNAME'].' '.$row['LASTNAME'];
			$gelar_depan = ($row['GELAR_DEPAN']=='')?'':$row['GELAR_DEPAN'].'.';
			$gelar_belakang = ($row['GELAR_BELAKANG']=='')?'':','.$row['GELAR_BELAKANG'];
			$nama_lengkap = $gelar_depan.' '.ucwords(strtolower($nama)).' '.$gelar_belakang;
			$sel =($row['ID']==$fsel)?' selected="selected"':'';
			$output.='<option value="'.$row['ID'].'"'.$sel.'>'.$nama_lengkap.'</option>';
		 }
		$output.='</select>';
		return $output;
	}

	public function get_karyawan_group($fsel = '', $isrequired = 1,$idgroup,$namaselect='')
	{
		$required = ($isrequired == 1) ? 'required' : '';
		$output = '';
		$q = $this->mapp->users_by_group($idgroup);
		$output .= '<select name="'.$namaselect.'" id="'.$namaselect.'" class="select2 form-control form-control-sm ' . $required . '">';
		$output .= '<option value="">[Pilih Karyawan]</option>';

		foreach ($q->getResultArray() as $row) {
			$nama = $row['FIRSTNAME'].' '.$row['LASTNAME'];
			$gelar_depan = ($row['GELAR_DEPAN']=='')?'':$row['GELAR_DEPAN'].'.';
			$gelar_belakang = ($row['GELAR_BELAKANG']=='')?'':','.$row['GELAR_BELAKANG'];
			$nama_lengkap = $gelar_depan.' '.ucwords(strtolower($nama)).' '.$gelar_belakang;
			$sel =($row['ID']==$fsel)?' selected="selected"':'';
			$output.='<option value="'.$row['ID'].'"'.$sel.'>'.$nama_lengkap.'</option>';
		 }
		$output.='</select>';
		return $output;
	}

		public function get_karyawan_spesifik($fsel = '', $isrequired = 1,$idprofesi,$namaselect='')
	{
		$required = ($isrequired == 1) ? 'required' : '';
		$output = '';
		$q = $this->mapp->users_profesi($idprofesi);
		$output .= '<select name="'.$namaselect.'" id="'.$namaselect.'" class="select2 form-control form-control-sm ' . $required . '">';
		$output .= '<option value="">[Pilih Karyawan]</option>';

		foreach ($q->getResultArray() as $row) {
			$nama = $row['FIRSTNAME'].' '.$row['LASTNAME'];
			$gelar_depan = ($row['GELAR_DEPAN']=='')?'':$row['GELAR_DEPAN'].'.';
			$gelar_belakang = ($row['GELAR_BELAKANG']=='')?'':','.$row['GELAR_BELAKANG'];
			$nama_lengkap = $gelar_depan.' '.ucwords(strtolower($nama)).' '.$gelar_belakang;
			$sel =($row['ID']==$fsel)?' selected="selected"':'';
			$output.='<option value="'.$row['ID'].'"'.$sel.'>'.$nama_lengkap.'</option>';
		 }
		$output.='</select>';
		return $output;
	}

	//s: button lab
	public function button_hasil_lab($idxpasien, $idxdaftar, $isprint = '0')
	{
		$output = '';
		$qceklist = $this->db->query("select TGL_SELESAI, STATUSID from t_orderlab where IDXPASIEN='" . $idxpasien . "' AND IDXDAFTAR='" . $idxdaftar . "' and STATUSID='2'");

		$qfile = $this->mpenunjang->list_uploadlab($idxpasien, $idxdaftar);
		if ($qfile->getNumRows() > 0 or $qceklist->getNumRows() > 0) {
			$txt_btn_lab = ($isprint == '1') ? 'Ada Hasil Lab' : 'Hasil Lab';
			//$output.=  btn_custom_small('hasil_lab',$txt_btn_lab,'btn-success','');
			$output .= '<a href="javascript:void(0);" id="hasil_lab" class="btn btn-xs btn-success">' . $txt_btn_lab . '</a>';
		} else {
			$output .= '';
		}

		return $output;
	}

	public function button_hasilpa($idxpasien, $idxdaftar, $isprint = '0')
	{
		$output = '';
		$qceklist = $this->db->query("select TGL_SELESAI, STATUSID from t_orderpa where IDXPASIEN='" . $idxpasien . "' AND IDXDAFTAR='" . $idxdaftar . "'  and STATUSID='2'");

		$qfile = $this->mpenunjang->list_uploadpa($idxpasien, $idxdaftar);
		if ($qfile->getNumRows() > 0 or $qceklist->getNumRows() > 0) {
			$txt_btn_lab = ($isprint == '1') ? 'Ada Hasil Patologi Anatomi' : 'Hasil PA';
			//$output.=  btn_custom_small('hasil_pahisto',$txt_btn_lab,'btn-success','');
			$output .= '<a href="javascript:void(0);" id="hasil_pa" class="btn btn-xs btn-success">' . $txt_btn_lab . '</a>';
		} else {
			$output .= '';
		}

		return $output;
	}

	public function button_hasil_rad($idxpasien, $idxdaftar, $isprint = '0')
	{
		$output = '';

		$qceklist = $this->db->query("select TGL_SELESAI, STATUSID from t_radiologi where IDXPASIEN='" . $idxpasien . "' AND IDXDAFTAR='" . $idxdaftar . "' and STATUSID='2'");

		$qfile = $this->mpenunjang->list_uploadrad($idxpasien, $idxdaftar);
		if ($qfile->getNumRows() > 0 or $qceklist->getNumRows() > 0) {
			$txt_btn_lab = ($isprint == '1') ? 'Ada Hasil Radiologi' : 'Hasil Radiologi';
			//$output.=  btn_custom_small('hasil_rad',$txt_btn_lab,'btn-success','');
			$output .= '<a href="javascript:void(0);" id="hasil_rad" class="btn btn-xs btn-success">' . $txt_btn_lab . '</a>';
		} else {
			$output .= '';
		}

		return $output;
	}


	public function button_hasil_ecg($idxpasien, $idxdaftar, $isprint = '0')
	{
		$output = '';

		$qceklist = $this->db->query("select IDXDAFTAR,IDXPASIEN, STATUSID from t_penunjang_lainnya where IDXPASIEN='" . $idxpasien . "' AND IDXDAFTAR='" . $idxdaftar . "' and JENIS='1' and STATUSID='1'");

		$qfile = $this->mpenunjang->qpenunjang_ecg($idxpasien, $idxdaftar);
		if ($qfile->getNumRows() > 0 or $qceklist->getNumRows() > 0) {
			$txt_btn_lab = ($isprint == '1') ? 'Ada Hasil ECG' : 'Hasil ECG';
			//$output.=  btn_custom_small('hasil_ecg',$txt_btn_lab,'btn-success','');
			$output .= '<a href="javascript:void(0);" id="hasil_ecg" class="btn btn-xs btn-success">' . $txt_btn_lab . '</a>';
		} else {
			$output .= '';
		}

		return $output;
	}


	public function button_hasil_penunjang_lain($idxpasien, $idxdaftar, $isprint = '0')
	{
		$output = '';
		$qceklist = $this->db->query("select IDXDAFTAR,IDXPASIEN, STATUSID from t_penunjang_lainnya where IDXPASIEN='" . $idxpasien . "' AND IDXDAFTAR='" . $idxdaftar . "' and STATUSID='1'");

		$qfile = $this->mpenunjang->qpenunjang_lainnya(0, $idxpasien, $idxdaftar);
		if ($qfile->getNumRows() > 0 or $qceklist->getNumRows() > 0) {
			$txt_btn_lab = ($isprint == '1') ? 'Ada Hasil Penunjang Lainnya' : 'Hasil Penunjang Lainnya';
			//$output.=  btn_custom_small('hasil_penunjang_lainnya',$txt_btn_lab,'btn-success','');
			$output .= '<a href="javascript:void(0);" id="hasil_penunjang_lainnya" class="btn btn-xs btn-success">' . $txt_btn_lab . '</a>';
		} else {
			$output .= '';
		}

		return $output;
	}

	public function btn_order_penunjangmedis($idxdaftar) {
		$output='Catatan Order Penunjang Medis : ';

	 	$qfile = $this->db->query("select * from tmp_cartorderlab where IDXDAFTAR='".$idxdaftar."' limit 1");
	 	if ($qfile->getNumRows() > 0 ) :
 		foreach ($qfile->getResultArray() as $row);
	 		$output.=  '<a href="'.base_url().'rawatjalan/order_lab_print?idp='.$row['IDXPASIEN'].'&idx='.$row['IDXDAFTAR'].'&khash='.$row['KHASH'].'" target="_blank"> <input type="button" id="hasil_lab" class="btn btn-info btn-sm" value="Ada Order Lab "> </a>';
		endif;

		$qfile1 = $this->db->query("select * from tmp_cartorderpa where IDXDAFTAR='".$idxdaftar."' limit 1");
		if ($qfile1->getNumRows() > 0 ) :
			foreach ($qfile1->getResultArray() as $row);
				$output.=  ' <a href="javascript:void(0);" id="hasil_pa" target="_blank"><input type="button" id="hasil_pa" class="btn btn-info btn-sm" value="Ada Order PA"></a>';
		endif;

		$qfile2 = $this->db->query("select * from tmp_cartorderrad where IDXDAFTAR='".$idxdaftar."' limit 1");
		if ($qfile2->getNumRows() > 0 ) :
			foreach ($qfile2->getResultArray() as $row);
				$output.=  '<a href="'.base_url().'rawatjalan/orderrad_print?idp='.$row['IDXPASIEN'].'&idx='.$row['IDXDAFTAR'].'&khash='.$row['KHASH'].'" target="_blank"> <input type="button" id="hasil_rad" class="btn btn-info btn-sm" value="Ada Order Radiologi"></a>';
		endif;

	 return $output;
	}
	//e: button lab


	public function dsp_ttd_small($id)
	{
		$output = '';
		$q = $this->mrajal->get_ttd($id);
		if ($q->getNumRows() > 0) {
			$row = $q->getResultArray();
			$output .= '<img src="' . UPLOAD_URL . 'images/ttd/' . $row[0]['TTD'] . '" width="50" alt="' . $row[0]['ID'] . '">';
		} else {
			$output .= '';
		}
		return $output;
	}


	public function dsp_ttd_large($id)
	{
		$output = '';
		$q = $this->mrajal->get_ttd($id);
		if ($q->getNumRows() > 0) {
			$row = $q->getResultArray();
			$output .= '<img src="' . UPLOAD_URL . 'images/ttd/' . $row[0]['TTD'] . '" width="100" alt="' . $row[0]['ID'] . '">';
		} else {
			$output .= '';
		}
		return $output;
	}

	public function dsp_diag_img($id)
	{
		$output = '';
		$q = $this->mrajal->qdiag_images($id);
		if ($q->getNumRows() > 0) {
			$row = $q->getResultArray();
			$output .= UPLOAD_URL . '' . $row[0]['PATH'] . '' . $row[0]['FILENAME'];
		} else {
			$output .= '';
		}
		return $output;
	}


	public function get_alergi($idp)
	{
		$alergi = '';
		$output = '';
		$i = 1;
		$q = $this->mrajal->qget_alergi($idp, '2');
		foreach ($q->getResultArray() as $row) {
			$alergi = str_replace(['1|'],[''],$row['riwayat_alergi']);
			$oleh = $this->get_nama_karyawan($row['createdby']);
			$tgl = $row['tanggal'];
			 $output.= '- '.$alergi. ' <em class="text-xs">(Diperiksa: '.$oleh.' - '.$tgl.' )</em><br>';	
		$i++;	
		}
		//return substr_replace($alergi,"",-2);
		return $output;
	}

	//s: alert display
	public function dsp_alert()
	{
		$output = '';
		$output.=$this->ews_alert();
		$output.=$this->konsul_igd_alert();
		$output .= $this->konsul_rajal_alert();
		$output.=$this->konsul_ranap_alert();
		//$output.=$this->mutasi_ruang_alert();
		if (session()->get('levelid')==2 OR session()->get('levelid')==3) {
			
		$output.=$this->ringkasan_pulang_alert();
		}
		return $output;
	}

	public function konsul_rajal_alert()
	{
		$output = '';
		$addwhere = '';
		if (session()->get('idprofesi')=='4') {
			$addwhere =" AND a.JENIS_LAYANAN='3' AND a.TGL_JAWAB IS NULL AND (a.KDDOKTER='".session()->get('idp')."')"; 
			} else {
			$addwhere ="  AND a.JENIS_LAYANAN='3' AND a.TGL_JAWAB IS NULL"; 	
			}
		$q = $this->mrajal->get_konsul_rajal($addwhere);
		$jumlah = $q->getNumRows();
		if ($jumlah  > 0) {
			$open = 'closed'; //(current_url() == base_url()) ? 'closed' : 'closed';
			$output='<li class="nav-item dropdown '.$open.'">
			<a class="nav-link" data-toggle="dropdown" href="#" aria-expanded="false">
			Konsul Rajal
			<i class="fa fa-user-md"></i>
			<span class="badge badge-warning navbar-badge">'.$jumlah.'</span>
	
			</a>
			<div class="dropdown-menu dropdown-menu-lg dropdown-menu-right '.$open.'" style="left: inherit; right: 0px;">
			<span class="dropdown-header"> Data 25 Konsultasi IGD terakhir</span><div class="dropdown-divider"></div>';
			foreach ($q->getResultArray() as $row) {   
				if($row['TGL_JAWAB']=='') {
					$jawab = '<strong class="text-danger">Belum Verif</strong>';	 
					if (session()->get('idp')==$row['KDDOKTER']) {
					  $link ='#';  
$link_click = 'OnCLick="popUp(\''.base_url().'rawatjalan/form_jawaban_konsul?idx='.$row['IDXDAFTAR'].'&idp='.$row['IDXPASIEN'].'&idt='.$row['ID'].'\');"';
					} else {
					  $link =base_url('rawatjalan/konsultasi_dokter?idx='.$row['IDXDAFTAR'].'&idp='.$row['IDXPASIEN'].'');  
					  $link_click = 'target="_blank"';  
					}
				} else {
					$jawab = '<strong class="text-success">Sudah Verif</strong>';	
					$link =base_url('rawatjalan/konsultasi_dokter?idx='.$row['IDXDAFTAR'].'&idp='.$row['IDXPASIEN'].'');  
					  $link_click = 'target="_blank"';  
				  }
			$output.='
			<a href="'.$link.'" class="dropdown-item text-sm" '.$link_click.'>
			'.$row['nama_lengkap'].' / '.$row['NOMR'].' <br>
			<small> to. '.$this->get_nama_karyawan($row['KDDOKTER']).' / '.$row['nama_klinik'].' 
            (<i class="fa fa-clock"></i> '.dateformatindo($row['TANGGAL'],4).' ) </small>
			</a>';
			}
		}	
		return $output;
	}

	public function ews_alert() {
		$output='';$addwhere='';
		$day_ago = date('Y-m-d',strtotime(dayago_new(date('Y-m-d'),3)));
		$addwhere = " AND a.TANGGAL >='".$day_ago." 00:00:00'"; 
		
		$q = $this->mranap->get_ews($addwhere);
		$jumlah = $q->getNumRows();
		if ($jumlah  > 0 ) {
		$open = 'closed'; //($this->current_url()==base_url())?'closed':'closed';
		$output.='<li class="nav-item dropdown '.$open.' bg-gray">
		<a class="nav-link" data-toggle="dropdown" href="#" aria-expanded="false">
		EWS Alert
		<i class="far fa-bell"></i>
		<span class="badge badge-warning navbar-badge">'.$jumlah.'</span>
  
		</a>
		<div class="dropdown-menu dropdown-menu-lg dropdown-menu-right '.$open.'" style="left: inherit; right: 0px;">
		<span class="dropdown-header">Data 3 Hari Terakhir</span>
		<div class="dropdown-divider"></div>';
		foreach ($q->getResultArray() as $row) {   
			$int_score='';
			if($row['TOTAL_SCORE']<='1') {
			$int_score ='LOW (RENDAH) ';
			$bgcolor='#77db7c';     
			}
			else if($row['TOTAL_SCORE'] > '1' && $row['TOTAL_SCORE'] <= '4') {
			$int_score ='LOW';
			$bgcolor='#f6ff00';     
			} else if($row['TOTAL_SCORE'] >= '5' && $row['TOTAL_SCORE'] <='6') {
			$int_score ='MEDIUM';
			$bgcolor='#ff9103';     
			}
			else if($row['TOTAL_SCORE'] >= '7') {
			$int_score ='HIGH';
			$bgcolor='#ff0000';     
			}		 
			if ($row['RETRAKSI_DADA']!='') {
				$go_url = 'pemeriksaan_ttv_anak';
			} else {
				$go_url = 'pemeriksaan_ttv';
			}
		$output.='<div style="background-color:'.$bgcolor.';"><a href="'.base_url().'rawatinap/'.$go_url.'?ida='.$row['ID_ADMISSION'].'" class="dropdown-item">
		'.$row['nmpasien'].' / '.$row['NOMR'].'  <br>
		<small style="color:black;">'.$row['nmruang'].' 
		 (<i class="fa fa-clock"></i> '.dateformatindo($row['TANGGAL'],1).' )</small>
		</a></div>
		<div class="dropdown-divider"></div>';
		}
		$output.='</li>';
		}
		return $output;
	}

	public function konsul_igd_alert() {
		$output='';$addwhere='';
		if (session()->get('idprofesi')=='4') {
		$addwhere =" AND a.JENIS_LAYANAN='2' AND a.TGL_JAWAB IS NULL AND (a.KDDOKTER='".session()->get('idp')."')"; 
		} else {
		$addwhere ="  AND a.JENIS_LAYANAN='2' AND a.TGL_JAWAB IS NULL"; 	
		}
		$q = $this->mrajal->get_konsul_rajal($addwhere);
		$jumlah = $q->getNumRows();
		if ($jumlah  > 0 ) {
		$open = 'closed'; //($this->current_url()==base_url())?'closed':'closed';
			$output='<li class="nav-item dropdown '.$open.'">
			<a class="nav-link" data-toggle="dropdown" href="#" aria-expanded="false">
			Konsul IGD
			<i class="fa fa-user-md"></i>
			<span class="badge badge-warning navbar-badge">'.$jumlah.'</span>
	
			</a>
			<div class="dropdown-menu dropdown-menu-lg dropdown-menu-right '.$open.'" style="left: inherit; right: 0px;">
			<span class="dropdown-header"> Data 25 Konsultasi IGD terakhir</span><div class="dropdown-divider"></div>';
			foreach ($q->getResultArray() as $row) {   
				if($row['TGL_JAWAB']=='') {
					$jawab = '<strong class="text-danger">Belum Verif</strong>';	 
					if (session()->get('idp')==$row['KDDOKTER']) {
					  $link ='#';  
$link_click = 'OnCLick="popUp(\''.base_url().'igd/form_jawaban_konsul?idx='.$row['IDXDAFTAR'].'&idp='.$row['IDXPASIEN'].'&idt='.$row['ID'].'\');"';
					} else {
					  $link =base_url('igd/konsultasi_dokter?idx='.$row['IDXDAFTAR'].'&idp='.$row['IDXPASIEN'].'');  
					  $link_click = 'target="_blank"';  
					}
				} else {
					$jawab = '<strong class="text-success">Sudah Verif</strong>';	
					$link =base_url('igd/konsultasi_dokter?idx='.$row['IDXDAFTAR'].'&idp='.$row['IDXPASIEN'].'');  
					  $link_click = 'target="_blank"';  
				  }
			$output.='
			<a href="'.$link.'" class="dropdown-item" '.$link_click.'>
			'.$row['nama_lengkap'].' / '.$row['NOMR'].' <br>
			<small> to. '.$this->get_nama_karyawan($row['KDDOKTER']).' / '.$row['nama_klinik'].' 
            (<i class="fa fa-clock"></i> '.dateformatindo($row['TANGGAL'],4).' ) </small>
			</a>';
			}
		}	
		return $output;
	}
	
	public function konsul_ranap_alert() {
		$output='';$addwhere='';
		if (session()->get('idprofesi')=='4') {
		$addwhere ="  AND a.JENIS_LAYANAN='4' AND a.TGL_JAWAB IS NULL AND (a.KDDOKTER='".session()->get('idp')."')"; 
		} else {
		$addwhere =" AND  a.JENIS_LAYANAN='4' AND a.TGL_JAWAB IS NULL"; 	
		}
		$q = $this->mranap->get_konsul_ranap($addwhere);
		$jumlah = $q->getNumRows();
		if ($jumlah  > 0 ) {
		$open = 'closed'; //($this->current_url()==base_url())?'closed':'closed';
			$output='<li class="nav-item dropdown '.$open.'">
			<a class="nav-link" data-toggle="dropdown" href="#" aria-expanded="false">
			Konsul Ranap
			<i class="fa fa-user-md"></i>
			<span class="badge badge-warning navbar-badge">'.$jumlah.'</span>
	
			</a>
			<div class="dropdown-menu dropdown-menu-lg dropdown-menu-right '.$open.'" style="left: inherit; right: 0px;">
			<span class="dropdown-header"> Data 25 Konsultasi Ranap terakhir</span><div class="dropdown-divider"></div>';
			foreach ($q->getResultArray() as $row) {   
				if($row['TGL_JAWAB']=='') {
					$jawab = '<strong class="text-danger">Belum Verif</strong>';	 
					if (session()->get('idp')==$row['KDDOKTER']) {
					  $link ='#';  
//$link_click = 'OnCLick="popUp(\''.base_url().'rawatinap/form_jawaban_konsul?idx='.$row['IDXDAFTAR'].'&idp='.$row['IDXPASIEN'].'&idt='.$row['ID'].'\');"';
$link_click = 'OnCLick="popUp(\''.base_url().'rawatinap/form_jawaban_konsul?ida='.$row['ID_ADMISSION'].'&idt='.$row['ID'].'\');"';

} else {
					  $link =base_url('rawatinap/konsultasi_dokter?ida='.$row['ID_ADMISSION'].'');  
					  $link_click = 'target="_blank"';  
					}
				} else {
					$jawab = '<strong class="text-success">Sudah Verif</strong>';	
					$link =base_url('rawatinap/konsultasi_dokter?ida='.$row['ID_ADMISSION'].'');  
					  $link_click = 'target="_blank"';  
				  }
			$output.='
			<a href="'.$link.'" class="dropdown-item text-sm" '.$link_click.'>
			'.$row['nama_lengkap'].' / '.$row['NOMR'].' <br>
			<small> to. '.$this->get_nama_karyawan($row['KDDOKTER']).' / '.$row['nama_ruang'].' 
            (<i class="fa fa-clock"></i> '.dateformatindo($row['TANGGAL'],4).' )</small>
			</a>';
			}
		}	
		return $output;
	}
	
	
	public function mutasi_ruang_alert() {
		$output='';$addwhere ='';
		$day_ago = date('Y-m-d',strtotime(dayago_new(date('Y-m-d'),1)));
		$addwhere ="AND a.TGL_TRANSFER>='".$day_ago." 00:00'"; 
		$q = $this->mranap->get_mutasi_ruang($addwhere);
		$jumlah = $q->getNumRows();
		if ($jumlah  > 0 ) {
		$open = ($this->current_url()==base_url())?'closed':'closed';
		$output.='<li class="nav-item dropdown '.$open.'">
		<a class="nav-link" data-toggle="dropdown" href="#" aria-expanded="false">
		Pindah Ruang / Kelas
		<i class="fa fa-user-md"></i>
		<span class="badge badge-primary navbar-badge">'.$jumlah.'</span>
  		</a>
		<div class="dropdown-menu dropdown-menu-lg dropdown-menu-right '.$open.'" style="left: inherit; right: 0px;">
		<span class="dropdown-header">Data 1 Hari Terakhir</span>
		<div class="dropdown-divider"></div>';
			foreach ($q->getResultArray() as $row) {         
			$output.='<a href="#" class="dropdown-item">
			'.$row['nmpasien'].' / '.$row['no_mr'].' <br>
			<small>Dari R. '.$row['nmruang'].'  <strong class="text-danger">Ke '.$row['nmruang_tujuan'].' </strong>
             (<i class="fa fa-clock"></i> '.dateformatindo($row['TGL_TRANSFER'],4).' )</small>
			</a>
			<div class="dropdown-divider"></div>';
			}
		$output.='</li>';
		}
		return $output;
	}

	public function ringkasan_pulang_alert() {
		$output='';$addwhere='';
		$day_ago = date('Y-m-d',strtotime(dayago_new(date('Y-m-d'),3)));
		$addwhere =" AND a.TGL_KRS>='".$day_ago." 00:00'"; 
		
		$q = $this->mranap->get_resume_pulang($addwhere);
		$jumlah = $q->getNumRows();
		if ($jumlah  > 0 ) {
		$open = 'closed';// ($this->current_url()==base_url())?'closed':'closed';
		$output.='<li class="nav-item dropdown '.$open.' bg-info">
		<a class="nav-link" data-toggle="dropdown" href="#" aria-expanded="false">
	   Ringkasan Pulang
		<i class="fa fa-user-md"></i>
		<span class="badge badge-primary navbar-badge">'.$jumlah.'</span>
  
		</a>
		<div class="dropdown-menu dropdown-menu-lg dropdown-menu-right '.$open.'" style="left: inherit; right: 0px;">
		<span class="dropdown-header">Data 3 Hari terkahir</span>
		<div class="dropdown-divider"></div>';
			foreach ($q->getResultArray() as $row) {  
			$output.='<a href="'.base_url().'rawatinap/ringkasan_pulang?ida='.$row['ID_ADMISSION'].'" class="dropdown-item">
			'.$row['nmpasien'].' / '.$row['NOMR'].' <br>
			<small>R. '.$row['nmruang'].' 
            (<i class="fa fa-clock"></i> '.dateformatindo($row['TGL_KRS'],4).' )</small>
			</a>
			<div class="dropdown-divider"></div>';
			}
		$output.='</li>';
		}
		return $output;
	}
	//e: alert display

	public function getTarif($idtarif)
	{

		$sql = $this->mapp->qtarif($idtarif);
		$data	= $sql->getResultArray();
		return $data;
	}

	public function get_tarif_nominal($idtarif,$idkelompok_pasien)
	{
		$nominal_tarif =0;
		$q = $this->mapp->qdetail_tarif_kelompokpasien($idtarif,$idkelompok_pasien);
		$row	= $q->getResultArray();
		if ($q->getNumRows()>0 && numformat($row[0]['TOTAL_TARIF'])!=0) {
			$nominal_tarif = @$row[0]['TOTAL_TARIF'];
		} else {
			$q1 = $this->mapp->qdetail_tarif_kelompokpasien($idtarif);
			$row1	= $q1->getResultArray();
			$nominal_tarif = @$row1[0]['TOTAL_TARIF'];
		} 
		
		return $nominal_tarif;
	}

	// public function get_tarif_nominal_kelas($idtarif,$idkelompok_pasien,$kelas)
	// {
	// 	$nominal_tarif =0;
	// 	$q = $this->mapp->qdetail_tarif_kelompokpasien_kelas($idtarif,$idkelompok_pasien,$kelas);
	// 	$row	= $q->getResultArray();
	// 	if ($q->getNumRows()>0 && numformat($row[0]['TOTAL_TARIF'])!=0) {
	// 		$nominal_tarif = @$row[0]['TOTAL_TARIF'];
	// 	} else {
	// 		$q1 = $this->mapp->qdetail_tarif_kelompokpasien($idtarif,$idkelompok_pasien);
	// 			$row1	= $q1->getResultArray();
	// 		if ($q1->getNumRows()>0 && numformat($row1[0]['TOTAL_TARIF'])!=0) {
		
	// 			$nominal_tarif = @$row1[0]['TOTAL_TARIF'];
	// 		} else {
	// 			$q2 = $this->mapp->qdetail_tarif_kelompokpasien($idtarif,'');
	// 			$row2	= $q2->getResultArray();
	// 			$nominal_tarif = @$row2[0]['TOTAL_TARIF'];
	// 		}
	// 	} 
		
	// 	return $nominal_tarif;
	// }

// 	public function get_tarif_nominal_kelas($idtarif, $idkelompok_pasien, $kelas)
// {
//     $nominal_tarif = 0;

//     // 1. Prioritas: tarif + kelompok pasien + kelas
//     $q = $this->mapp->qdetail_tarif_kelompokpasien_kelas($idtarif, $idkelompok_pasien, $kelas);
//     $row = $q->getResultArray();

//     if ($q->getNumRows() > 0 && (float)($row[0]['TOTAL_TARIF'] ?? 0) > 0) {
//         return $row[0]['TOTAL_TARIF'];
//     }

//     // 2. Fallback: tarif + kelompok pasien
//     $q1 = $this->mapp->qdetail_tarif_kelompokpasien($idtarif, $idkelompok_pasien);
//     $row1 = $q1->getResultArray();

//     if ($q1->getNumRows() > 0 && (float)($row1[0]['TOTAL_TARIF'] ?? 0) > 0) {
//         return $row1[0]['TOTAL_TARIF'];
//     }

//     // 3. Fallback terakhir: tarif umum
//     $q2 = $this->mapp->qdetail_tarif_kelompokpasien($idtarif, '');
//     $row2 = $q2->getResultArray();

//     return $row2[0]['TOTAL_TARIF'] ?? 0;
// }

public function get_tarif_nominal_kelas($idtarif, $idkelompok_pasien, $kelas)
{
    // 1. Prioritas: tarif + kelompok pasien + kelas
    $row = $this->mapp->qdetail_tarif_kelompokpasien_kelas($idtarif, $idkelompok_pasien, $kelas)->getResultArray();
    if (!empty($row) && (float)($row[0]['TOTAL_TARIF'] ?? 0) > 0) {
        return $row[0]['TOTAL_TARIF'];
    }

    // 2. Fallback: tarif + kelompok pasien
    $row1 = $this->mapp->qdetail_tarif_kelompokpasien($idtarif, $idkelompok_pasien)->getResultArray();
    if (!empty($row1) && (float)($row1[0]['TOTAL_TARIF'] ?? 0) > 0) {
        return $row1[0]['TOTAL_TARIF'];
    }

    // 3. Fallback terakhir: tarif umum
    $row2 = $this->mapp->qdetail_tarif_kelompokpasien($idtarif, '')->getResultArray();
    return (float)($row2[0]['TOTAL_TARIF'] ?? 0);
}

	public function get_kode_poliklinik($fsel = '', $isrequired = 1)
	{
		$required = ($isrequired == 1) ? 'required' : '';
		$output = '';
		$q = $this->mapp->qpoly(0);
		$output .= '<select name="kode_poli" id="kode_poli" class="select2 form-control form-control-sm ' . $required . '" data-toggle="tooltip" 
		data-placement="top" title="[Pilih Klinik]">';
		$output .= '<option value="">[Pilih Klinik]</option>';

		foreach ($q->getResultArray() as $row) {
			$sel = ($row['KODE_BPJS'] == $fsel) ? ' selected="selected"' : '';
			$output .= '<option value="' . $row['KODE_BPJS'] . '"' . $sel . '>' . $row['NAMA'] . '</option>';
		}
		$output .= '</select>';
		return $output;
	}

	public function shift_jaga() {
		$_arrgrup = array("Pagi"=>"I","Siang"=>"II","Malam"=>"III");	
		return $_arrgrup;
	}
	public function profesi_cppt($fsel='') {
		$output='';	
		$output.= '<select name="selprofesi" id="selprofesi" class="required form-control form-control-sm">';
			$output.=  '<option value="">[Pilih Profesi]</option>';
			$qp  = $this->mapp->qprofesi(0);
			
			foreach ($qp->getResultArray() as $value) {
				$sel = ($fsel==$value['ID'])?' selected':'';
				$output.=  '<option value="'.$value['ID'].'"'.$sel.'>'.$value['NAME'].'</option>';
			}
			$output.=  '</select>';	
			
			return $output;
	}

	public function seltpl_obat_dokter($id, $fsel='') {
		$output='';	
		$q = $this->mrajal->tpl_obat_racikan_dokter($id);
	
		$output.= '<select name="seltpl_obat" id="seltpl_obat" class="form-control form-control-sm">';
			$output.=  '<option value="">[Pilih]</option>';
			
			foreach ($q->getResultArray() as $row) {
				$sel = ($fsel==$row['NAMA_RACIKAN'])?' selected':'';
				$output.=  '<option value="'.$row['NAMA_RACIKAN'].'"'.$sel.'>'.$row['NAMA_RACIKAN'].'</option>';
			}
			// for ($i=1;$i<=10;$i++) {
			// 	$output.=  '<option value="R'.$i.'">R'.$i.'</option>';
			// }
			$output.=  '</select>';	
			
			return $output;
	}
	
	public function dsp_qrcode($teks='',$filepath=''){
		require APPPATH . 'ThirdParty/qrcode/qrlib.php';
		$filepath = ($filepath='')?UPLOAD_PATH.'images/qrcode_dokter.png':$filepath;
		\QRcode::png($teks, $filepath,"H", 6, 2, 0, '0,0,0', '255,255,255', UPLOAD_PATH."images/logo.png"); 
		return '<img src="'.IMG_URL.'qrcode_dokter.png" width="50" height="50">';
	}

	// public function jmlhari($tglmrs,$tglkrs,$kdcarabayar) {
	// 	$a = datediff_getday($tglmrs,$tglkrs);
	// 	//$jml_hari = ($a<1)?1:$a+1;	
	// $jml_hari = ($a<1)?1:$a;	
		 
	// 	return $jml_hari;	 
	// }

	function jmlhari($tglMasuk, $tglKeluar,$kdcarabayar='')
{
    $masuk = new \DateTime($tglMasuk);
    $keluar = $tglKeluar ? new \DateTime($tglKeluar) : new \DateTime(); // NOW() kalau belum pulang

    $tglMasukOnly = $masuk->format('Y-m-d');
    $tglKeluarOnly = $keluar->format('Y-m-d');

    $diff = (new \DateTime($tglMasukOnly))->diff(new \DateTime($tglKeluarOnly))->days;

    return max(1, $diff + 1);
}



	public function dsp_ttd_pasien($id)
	{
		$output = '';
		$q = $this->mreg->qpasien($id);
		if ($q->getNumRows() > 0) {
			$row = $q->getResultArray();
			if ($row[0]['FILE_TTD']!='') {
			$output .= '<img src="' . UPLOAD_URL . 'images/ttd_pasien/' . $row[0]['FILE_TTD'] . '" width="100" alt="' . $row[0]['ID'] . '">';
			} else {
				$output .= '';
			}
		} else {
			$output .= '';
		}
		return $output;
	}

		public function dsp_photo_pasien($id)
	{
		$output = '';
		$q = $this->mreg->qpasien($id);
		if ($q->getNumRows() > 0) {
			$row = $q->getResultArray();
			if ($row[0]['FILE_PHOTO']!='') {
			$output .= '<img src="' . UPLOAD_URL . 'images/photo_pasien/' . $row[0]['FILE_PHOTO'] . '" width="100" alt="' . $row[0]['ID'] . '">';
			} else {
				$output .= '';
			}
		} else {
			$output .= '';
		}
		return $output;
	}

	public function dsp_ttd_pj_pasien($idp) {
		$output ='';
		$q = $this->db->query("select * from m_ttd_pasien where IDXPASIEN='$idp' limit 1");
		if ($q->getNumRows() > 0) {
		$row = $q->getResultArray();
		$output .='<img src="'.UPLOAD_URL.'images/ttd_pj_pasien/'.$row[0]['FILE_TTD_PJ'].'?v='.time().'" width="100" alt="'.$row[0]['NAMA_PJ'].'">';
		} else {
			$output.='';
		}
		return $output;
		
	}

	public function dsp_ttd_pj_pasien_base64($idp) {
		$output ='';
		$q = $this->db->query("select * from m_ttd_pasien where \"IDXPASIEN\"='$idp' limit 1");
		if ($q->getNumRows() > 0) {
		$row = $q->getResultArray();
		$output .=image_base64(UPLOAD_PATH.'images/ttd_pj_pasien/'.$row[0]['FILE_TTD_PJ']);
		} else {
			$output.='';
		}
		return $output;
		
	}

		public function nama_pj_pasien($idp) {
		$output ='';
		$q = $this->db->query("select * from m_ttd_pasien where IDXPASIEN='$idp' limit 1");
		if ($q->getNumRows() > 0) {
		$row = $q->getResultArray();
		$output .= $row[0]['NAMA_PJ'];
		} else {
			$output.='';
		}
		return $output;
		
	}



	public function getspesimen($var='',$is_required='',$addname='') {
		$output ='';
		$selected_ids = array();
		
		$required = ($is_required=='1')?' required':'';
		$qspesimen = spesimen_lab();
		$output .='<select name="'.$addname.'[]" id="'.$addname.'" class="select2 form-control form-control-xs '.$required.'" multiple="multiple">';
		//$output .='<option value="">[Pilih Dokter]</option>';
		foreach ($qspesimen as $key => $value) {
		if (is_array($var)) {
			$selected_ids = $var;
		} else {
			$var_str = trim((string)$var);
			if ($var_str !== '') {
				if (strpos($var_str, '#') !== false) {
					$selected_ids = array_filter(explode('#', $var_str), function($v){ return $v!==''; });
				} elseif (strpos($var_str, ',') !== false) {
					$selected_ids = array_filter(explode(',', $var_str), function($v){ return $v!==''; });
				} else {
					$selected_ids = array($var_str);
				}
			}
		}
			$sel = in_array((string)$value, $selected_ids, true) ? ' selected' : '';
			$output .='<option value="'.$key.'"'.$sel.'>'.$value.'</option>';				
		}	
			$output .='</select>';
		return $output;
		
	}

	public function getspesimen_edit($var='',$is_required='',$addname='') {
    $output ='';
    $required = ($is_required=='1')?' required':'';
    $selected_ids = [];
    if (!empty($var)) {
        $selected_ids = explode('#', $var);
    }

    $qspesimen = spesimen_lab();

    $spesimen = [];
  	foreach ($qspesimen as $key => $value) {
        $spesimen[$key] = $value;
    }

    $output .= '<select name="'.$addname.'[]" id="'.$addname.'" class="select2 form-control form-control-xs" multiple>';
 		foreach ($selected_ids as $key) {
        if (isset($spesimen[$key])) {
            $value = $spesimen[$key];
            $output .= '<option value="'.$key.'" selected>'.$value.'</option>';
        }
    }
		foreach ($spesimen as $key => $rk) {
        if (!in_array($key, $selected_ids)) {
            $output .= '<option value="'.$key.'">'.$rk.'</option>';
        }
    }

    $output .= '</select>';

    return $output;
	}

	//s: cek row available 
	public function cek_row_available($table,$addwhere='',$links) {
		$output='';
		$q = $this->db->query("select * from ".$table." where STATUSID=1 ".$addwhere." limit 1");
		$row = $q->getResultArray();
		 	if ($q->getNumRows() > 0) {
				$output .= '<a href="'.base_url().$links.'" id="link" class="btn btn-xs btn-outline-success" target="_blank"><fa class="fa fa-check"></fa> Ada</a>';
			}  else {
				$output .= '<a href="'.base_url().$links.'" id="link" class="btn btn-xs btn-outline-danger" target="_blank"><fa class="fa fa-times"></fa> Belum Ada</a>';
			}
		return $output;
	}
	//e: cek row available
} //end class
