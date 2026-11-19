<?php
/* by irfani@gmail.com 30 agustus 2021 */
namespace App\Controllers;

use App\Models\Mdt;
use App\Models\Mdt_reg;
use App\Libraries\Tree;
use App\Models\Mrajal;
use App\Models\Mranap;
use App\Libraries\Licare;
class Browse extends SimrsController
{

	protected $db;
	public function __construct()
	{
		$this->db = db_connect();
		$this->mrajal = new Mrajal();
		$this->mranap = new Mranap();
		$this->fview = 'browse/';
	}

	public function all_pasien() {		
		$output='';
   
		$output.='<form name="myform1" id="myform1" class="pb-2">
			<table width="90%" class="table table-bordered table-hover" cellspacing="0" cellpadding="0">        
				<tr>
				<td width="15%">NO RM</td>
				<td><input type="text" name="txtno_RM" id="txtno_RM" class="form-control form-control-sm" value="';
					
				if($this->request->getPost('txtno_RM') != ''): $output.=$this->request->getPost('txtno_RM'); else: $output.=''; endif;
				
				$output.='"></td>
					<td width="15%">Nama Ayah</td>
				<td><input type="text" name="txtnama_ayah" id="txtnama_ayah" class="form-control form-control-sm" value="'; if($this->request->getPost('txtnama_ayah') != ''): $output.=$this->request->getPost('txtnama_ayah'); else: $output.=''; endif;
				$output.='"></td>
				</tr>
				<tr>
				<td width="15%">Nama Pasien</td>
				<td><input type="text" name="txtnama" id="txtnama" class="form-control form-control-sm" value="';
				if($this->request->getPost('txtnama') != ''): $output.=$this->request->getPost('txtnama'); else: $output.=''; endif; 
				$output.='"></td>
				<td width="15%">Nama Ibu</td>
				<td><input type="text" name="txtnama_ibu" id="txtnama_ibu" class="form-control form-control-sm" value="'; if($this->request->getPost('txtnama_ibu') != ''): $output.=$this->request->getPost('txtnama_ibu'); else: $output.=''; endif; 
				$output.='"></td>
				</tr>
				<tr>
				<td width="15%">Tgl Lahir</td>';
				$post_tgl = ($this->request->getPost('txttgl1') != '')?$this->request->getPost('txttgl1'):'';
				$output.='<td> '.text_date('txttgl1',$post_tgl,'20','','[dd-mm-yyyy]').'
		
		</td>
				<td width="15%">No KTP</td>
				<td><input type="text" name="txtno_ktp" id="txtno_ktp" class="form-control form-control-sm" value="';
					if($this->request->getPost('txtno_ktp') != ''):$output.=$this->request->getPost('txtno_ktp'); else: $output.=''; endif; $output.='"></td>
				</tr>
				<tr>
				<td width="15%">Alamat</td>
				<td>

						<input class="form-control form-control-sm required" type="text" name="txtalamat" id="txtalamat" placeholder="Alamat" value="'; 
						if($this->request->getPost('txtalamat') != ''): $output.=$this->request->getPost('txtalamat'); else: $output.=''; endif;
						$output.='">
				
		</td>
				<td width="15%"> </td>
				<td></td>
				</tr>
				<tr>
				
				<td colspan="4">
				<input type="submit" name="cari" id="cari" class="btn btn-primary btn-sm" value="Cari"> 
					<input type="reset" name="reset" id="reset" class="btn btn-warning btn-sm" value="Reset Filter">
				</tr>
			</table>
			</form> <br>';

		
		$kondisi=$knama=$knomr=$ktgl=$kayah=$kibu=$kktp=$kalamat='';$addwhere='';
		if ($this->request->getPost('txtno_RM') || $this->request->getPost('txtnama') || $this->request->getPost('txttgl1') || $this->request->getPost('txtnama_ayah') || $this->request->getPost('txtnama_ibu') || $this->request->getPost('txtno_ktp') || $this->request->getPost('txtalamat')) {
			
		if (trim($this->request->getPost('txtnama'))!=""){
		$knama=" and NAMA like '%".trim($this->request->getPost('txtnama'))."%'";
		}
		if (trim($this->request->getPost('txtno_RM'))!=""){
		$knomr=" and NOMR = '".trim($this->request->getPost('txtno_RM'))."'";
		}	
		if (trim($this->request->getPost('txttgl1'))!=""){
		$ktgl=" and TGLLAHIR= '".date('Y-m-d',strtotime(trim($this->request->getPost('txttgl1'))))."'";
		} 
		if (trim($this->request->getPost('txtnama_ayah'))!=""){
		$kayah=" and NAMA_AYAH like  '%".trim($this->request->getPost('txtnama_ayah'))."%'";
		}  
		if (trim($this->request->getPost('txtnama_ibu'))!=""){
		$kibu=" and NAMA_IBU like '%".trim($this->request->getPost('txtnama_ibu'))."%'";
		}
		if (trim($this->request->getPost('txtno_ktp'))!=""){
		$kktp=" and NOKTP='".trim($this->request->getPost('txtno_ktp'))."'";
		}
		if (trim($this->request->getPost('txtalamat'))!=""){
		$kalamat=" and ALAMAT LIKE '%".trim($this->request->getPost('txtalamat'))."%'";
		}

		$kondisi.=$knama.$knomr.$ktgl.$kayah.$kibu.$kktp.$kalamat;
		}
		$rs = $this->db->query("select ID,NOMR,NAMA,TGLLAHIR,ALAMAT,NOKTP,JENISKELAMIN,NOTELP,TGLDAFTAR,ISTRISUAMI,IDCARABAYAR,NAMA_AYAH,NAMA_IBU,IDKOTA from m_pasien where STATUSID='1' ".$kondisi." order by ID DESC,NAMA ASC limit 100");
								
		$output.='
		<table id="datalist" class="table table-bordered table-striped table-hover table-responsive" width="98%">
			<thead class="bg-gradient-cyan">
				<tr width="98%">
					<th width="5%">NO RM</th>
					<th width="15%">Nama</th>
					<th width="10%">Tgl Lahir</th>
					<th width="15%">Alamat</th>
					<th width="10%">No KTP</th>
					<th width="5%">L/P</th>
					<th width="10%">No Telp</th>
					<th width="15%">Nama Ayah / Ibu</th>
					
				</tr>
			</thead>
			<tbody>';
		$i=1; foreach ($rs->getResultArray() as $row) { 
			$kelompok_pasien ='';
			$output.='<tr>
					<td><a href="#" class="btn btn-primary btn-sm" id="pilih" kode="'.$row['NOMR'].'">'.$row['NOMR'].'</a></td>
					<td>'.$row['NAMA'].' <badge class="badge badge-info">'.$kelompok_pasien.'</badge></td>
					<td>'.$row['TGLLAHIR'].'</td>
					<td>'.$row['ALAMAT'].'</td>
					<td>'.$row['NOKTP'].'</td>
					<td>'.$row['JENISKELAMIN'].'</td>
					<td>'.$row['NOTELP'].'</td>
					<td>'.$row['NAMA_AYAH'].' / '.$row['NAMA_IBU'].'</td>
					
				</tr>';   
			$i++; }
			$output.='</tbody>
			<tfoot class="bg-gradient-cyan"> <tr width="98%">
			
					<th width="5%">NO RM</th>
					<th width="15%">Nama</th>
					<th width="10%">Tgl Lahir</th>
					<th width="15%">Alamat</th>
					<th width="10%">No KTP</th>
					<th width="5%">L/P</th>
					<th width="10%">No Telp</th>
					<th width="15%">Nama Ayah / Ibu</th>
				</tr></tfoot>
		</table>

								<!-- /.box-body -->
									<!-- /.box -->';
								
			$output.='<script type="text/javascript"> $(document).ready(function(){';
			$output.='$(\'#datalist tbody\').on(\'click\', \'#pilih\', function () {
			var nomr = $(this).attr(\'kode\');
			$(\'input#txtnomr\').val(nomr);
			$(\'#myModal\').modal(\'hide\');
			$(\'input#txtnomr\').focus();
		});';
			$output.='$("#datalist").DataTable();';
		
			$output.='$( "#txttgl1" ).datepicker({
		changeMonth: true,
		changeYear: true,
		dateFormat: "dd-mm-yy", 
		yearRange: "-100:+0",
		defaultDate: "+1w",
		changeMonth: true,
		numberOfMonths: 1
		});';
			
			$output.='$(\'form#myform1\').on(\'submit\', function(e){
					e.preventDefault();
					$.ajax({
						url: \''.base_url().'browse/all_pasien\',
						type: \'POST\',
						data: $(\'form#myform1\').serialize(),
						success: function(data){
						$(\'#myModal .modal-body\').html(data);
						$(\'#myModal\').modal(\'show\');
							
						}
					});
				});';
			
			$output.='$.clearInput = function () {
				$(\'form#myform1\').find(\'input[type=text], input[type=password], input[type=number], input[type=email], textarea\').val(\'\');
		};';
			$output.='$(\'input#reset\').on(\'click\', function(e){
					e.preventDefault();
					$.clearInput();
			});
					';
			$output.='}) </script>';                       
			echo $output;
	}

	public function all_pasien_perempuan() {		
		$output='';
   
		$output.='<form name="myform1" id="myform1" class="pb-2">
			<table width="90%" class="table table-bordered table-hover" cellspacing="0" cellpadding="0">        
				<tr>
				<td width="15%">NO RM</td>
				<td><input type="text" name="txtno_RM" id="txtno_RM" class="form-control form-control-sm" value="';
					
				if($this->request->getPost('txtno_RM') != ''): $output.=$this->request->getPost('txtno_RM'); else: $output.=''; endif;
				
				$output.='"></td>
					<td width="15%">Nama Ayah</td>
				<td><input type="text" name="txtnama_ayah" id="txtnama_ayah" class="form-control form-control-sm" value="'; if($this->request->getPost('txtnama_ayah') != ''): $output.=$this->request->getPost('txtnama_ayah'); else: $output.=''; endif;
				$output.='"></td>
				</tr>
				<tr>
				<td width="15%">Nama Pasien</td>
				<td><input type="text" name="txtnama" id="txtnama" class="form-control form-control-sm" value="';
				if($this->request->getPost('txtnama') != ''): $output.=$this->request->getPost('txtnama'); else: $output.=''; endif; 
				$output.='"></td>
				<td width="15%">Nama Ibu</td>
				<td><input type="text" name="txtnama_ibu" id="txtnama_ibu" class="form-control form-control-sm" value="'; if($this->request->getPost('txtnama_ibu') != ''): $output.=$this->request->getPost('txtnama_ibu'); else: $output.=''; endif; 
				$output.='"></td>
				</tr>
				<tr>
				<td width="15%">Tgl Lahir</td>';
				$post_tgl = ($this->request->getPost('txttgl1') != '')?$this->request->getPost('txttgl1'):'';
				$output.='<td> '.text_date('txttgl1',$post_tgl,'20','','[dd-mm-yyyy]').'
		
		</td>
				<td width="15%">No KTP</td>
				<td><input type="text" name="txtno_ktp" id="txtno_ktp" class="form-control form-control-sm" value="';
					if($this->request->getPost('txtno_ktp') != ''):$output.=$this->request->getPost('txtno_ktp'); else: $output.=''; endif; $output.='"></td>
				</tr>
				<tr>
				<td width="15%">Alamat</td>
				<td>

						<input class="form-control form-control-sm required" type="text" name="txtalamat" id="txtalamat" placeholder="Alamat" value="'; 
						if($this->request->getPost('txtalamat') != ''): $output.=$this->request->getPost('txtalamat'); else: $output.=''; endif;
						$output.='">
				
		</td>
				<td width="15%"> </td>
				<td></td>
				</tr>
				<tr>
				
				<td colspan="4">
				<input type="submit" name="cari" id="cari" class="btn btn-primary btn-sm" value="Cari"> 
					<input type="reset" name="reset" id="reset" class="btn btn-warning btn-sm" value="Reset Filter">
				</tr>
			</table>
			</form> <br>';

		
		$kondisi=$knama=$knomr=$ktgl=$kayah=$kibu=$kktp=$kalamat='';$addwhere='';
		if ($this->request->getPost('txtno_RM') || $this->request->getPost('txtnama') || $this->request->getPost('txttgl1') || $this->request->getPost('txtnama_ayah') || $this->request->getPost('txtnama_ibu') || $this->request->getPost('txtno_ktp') || $this->request->getPost('txtalamat')) {
			
		if (trim($this->request->getPost('txtnama'))!=""){
		$knama=" and NAMA like '%".trim($this->request->getPost('txtnama'))."%'";
		}
		if (trim($this->request->getPost('txtno_RM'))!=""){
		$knomr=" and NOMR = '".trim($this->request->getPost('txtno_RM'))."'";
		}	
		if (trim($this->request->getPost('txttgl1'))!=""){
		$ktgl=" and TGLLAHIR= '".date('Y-m-d',strtotime(trim($this->request->getPost('txttgl1'))))."'";
		} 
		if (trim($this->request->getPost('txtnama_ayah'))!=""){
		$kayah=" and NAMA_AYAH like  '%".trim($this->request->getPost('txtnama_ayah'))."%'";
		}  
		if (trim($this->request->getPost('txtnama_ibu'))!=""){
		$kibu=" and NAMA_IBU like '%".trim($this->request->getPost('txtnama_ibu'))."%'";
		}
		if (trim($this->request->getPost('txtno_ktp'))!=""){
		$kktp=" and NOKTP='".trim($this->request->getPost('txtno_ktp'))."'";
		}
		if (trim($this->request->getPost('txtalamat'))!=""){
		$kalamat=" and ALAMAT LIKE '%".trim($this->request->getPost('txtalamat'))."%'";
		}

		$kondisi.=$knama.$knomr.$ktgl.$kayah.$kibu.$kktp.$kalamat;
		}
		$rs = $this->db->query("select ID,NOMR,NAMA,TGLLAHIR,ALAMAT,NOKTP,JENISKELAMIN,NOTELP,TGLDAFTAR,ISTRISUAMI,IDCARABAYAR,NAMA_AYAH,NAMA_IBU,IDKOTA from m_pasien where JENISKELAMIN='P' and STATUSID='1' ".$kondisi." order by ID DESC,NAMA ASC limit 100");
								
		$output.='
		<table id="datalist" class="table table-bordered table-striped table-hover table-responsive" width="98%">
			<thead class="bg-gradient-cyan">
				<tr width="98%">
					<th width="5%">NO RM</th>
					<th width="15%">Nama</th>
					<th width="10%">Tgl Lahir</th>
					<th width="15%">Alamat</th>
					<th width="10%">No KTP</th>
					<th width="5%">L/P</th>
					<th width="10%">No Telp</th>
					<th width="15%">Nama Ayah / Ibu</th>
					
				</tr>
			</thead>
			<tbody>';
		$i=1; foreach ($rs->getResultArray() as $row) { 
			$kelompok_pasien ='';
			$output.='<tr>
					<td><a href="#" class="btn btn-primary btn-sm" id="pilih" kode="'.$row['NOMR'].'">'.$row['NOMR'].'</a></td>
					<td>'.$row['NAMA'].' <badge class="badge badge-info">'.$kelompok_pasien.'</badge></td>
					<td>'.$row['TGLLAHIR'].'</td>
					<td>'.$row['ALAMAT'].'</td>
					<td>'.$row['NOKTP'].'</td>
					<td>'.$row['JENISKELAMIN'].'</td>
					<td>'.$row['NOTELP'].'</td>
					<td>'.$row['NAMA_AYAH'].' / '.$row['NAMA_IBU'].'</td>
					
				</tr>';   
			$i++; }
			$output.='</tbody>
			<tfoot class="bg-gradient-cyan"> <tr width="98%">
			
					<th width="5%">NO RM</th>
					<th width="15%">Nama</th>
					<th width="10%">Tgl Lahir</th>
					<th width="15%">Alamat</th>
					<th width="10%">No KTP</th>
					<th width="5%">L/P</th>
					<th width="10%">No Telp</th>
					<th width="15%">Nama Ayah / Ibu</th>
				</tr></tfoot>
		</table>

								<!-- /.box-body -->
									<!-- /.box -->';
								
			$output.='<script type="text/javascript"> $(document).ready(function(){';
			$output.='$(\'#datalist tbody\').on(\'click\', \'#pilih\', function () {
			var nomr = $(this).attr(\'kode\');
			$(\'input#txtnomr_ibu\').val(nomr);
			$(\'#myModal\').modal(\'hide\');
			$(\'input#txtnomr_ibu\').focus();
		});';
			$output.='$("#datalist").DataTable();';
		
			$output.='$( "#txttgl1" ).datepicker({
		changeMonth: true,
		changeYear: true,
		dateFormat: "dd-mm-yy", 
		yearRange: "-100:+0",
		defaultDate: "+1w",
		changeMonth: true,
		numberOfMonths: 1
		});';
			
			$output.='$(\'form#myform1\').on(\'submit\', function(e){
					e.preventDefault();
					$.ajax({
						url: \''.base_url().'browse/all_pasien_perempuan\',
						type: \'POST\',
						data: $(\'form#myform1\').serialize(),
						success: function(data){
						$(\'#myModal .modal-body\').html(data);
						$(\'#myModal\').modal(\'show\');
							
						}
					});
				});';
			
			$output.='$.clearInput = function () {
				$(\'form#myform1\').find(\'input[type=text], input[type=password], input[type=number], input[type=email], textarea\').val(\'\');
		};';
			$output.='$(\'input#reset\').on(\'click\', function(e){
					e.preventDefault();
					$.clearInput();
			});
					';
			$output.='}) </script>';                       
			echo $output;
	}


	public function gettarif() {
		$data = array();
		return view($this->fview.'tarif_view', $data);
	}

	public function tarif_getdata()
	{
		$this->mdt = new Mdt();
		$tbl = "m_tarif a";
		$column_order = ['a.NAMA_TARIF','a.ID','b.NAMA','c.NAMA','a.STATUSID'];
		$column_search = ['a.NAMA_TARIF','a.ID','b.NAMA','c.NAMA','a.STATUSID'];
		$order = ['NAMA_TARIF' => 'desc'];
		$addwhere = ['a.STATUSID'=>1];
		//if ($this->request->getPost()) {
			$lists = $this->mdt->get_dt_tarif($tbl, $column_search, $column_order, $order, $addwhere='');
			$data = [];
			$no = $this->request->getPost("start");
			foreach ($lists as $arow) {
				$no++;
				$row = [];
				$btn_act = '
				   <a href="#" id="pilih" kode="' .$arow->ID. '" nmtarif="' . $arow->NAMA_TARIF. '" class="btn btn-info btn-xs">Pilih</a> 
				  ';
			

				$row[0] = $arow->NAMA_TARIF.'<br>'.$btn_act;
				$row[1] = $arow->namakelompok;
				$row[2] = $arow->namakelompok_eklaim;
				$data[] = $row;
			}
			$output = [
				"draw" => $this->request->getPost('draw'),
				"recordsTotal" => $this->mdt->count_all_tarif($tbl, $addwhere),
				"recordsFiltered" => $this->mdt->count_filtered_tarif($tbl, $column_search, $column_order, $order, $addwhere),
				"data" => $data
			];
			echo json_encode($output);
		//} 
	}
	

	public function riwayat_pasien($idx,$idp) {
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}
		$data['content_title'] = 'Riwayat Pasien';
		$data['idx'] = $idx;	
		$data['idp'] = $idp;
		// $data = array('idx'=>$idx,'idp'=>$idp);

		return view($this->fview.'riwayat_pasien_view', $data);
	  }
	
	public function riwayat_emr_lama($idx,$idp) {
		$data = array('idx'=>$idx,'idp'=>$idp);
		return view($this->fview.'riwayat_emr_lama_view', $data);
	}

	public function riwayat_uploaddokumen($idp) {
		$data = array();
		$data['content_title'] ='Riwayat Upload Dokumen';
		$data['idp'] = $idp;
		return view($this->fview.'inc_riwayat_uploaddokumen',$data);
	}
	  
	   public function riwayatpasien_ekspor($idx,$idp) {
			 $output = $this->riwayat_pasien($idx,$idp);
		   header("Content-type: application/octet-stream");
			header("Content-Disposition: attachment; filename=simrs_riwayatpasien".date("YmdHi").".xls");
			header("Pragma: no-cache");
			header("Expires: 0");
		 echo $output;
	  
		}
	
		public function status_pembayaran()
		{
			if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
				return redirect()->to('/login');
			}
			$data['content_title'] = 'Status Pembayaran';
			$data['add_js'] = "";
			return view($this->fview.'status_pembayaran_view',$data);
		}
	
		public function pmrj($idx,$idp)
		{
			
			if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
				return redirect()->to('/login');
			}
			$data['content_title'] = 'PMRJ';
			$data['idx'] = $idx;	
			$data['idp'] = $idp;
			
			return view($this->fview.'pmrj_view',$data);
		}
		
	public function prmrj_ekspor($idx,$idp) {
		$output = $this->pmrj($idx,$idp);
		header("Content-type: application/octet-stream");
		header("Content-Disposition: attachment; filename=simrs_prmrj".date("YmdHi").".xls");
		header("Pragma: no-cache");
		header("Expires: 0");
		echo $output;
	}


	public function icare()
	{
		
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}
		 		
		 

				$this->icare = new Licare();
				$param       = $this->request->getGet('param');
        $kodedokter  = $this->request->getGet('kodedokter');
        $jenis       = $this->request->getGet('jenis') ?? 'fkrtl';

        if (empty($param) || empty($kodedokter)) {
            return "No Kartu BPJS  dan kodedokter HFIS harus ada";
						exit();
        }

       
        $payload = [
            "param"       => $param,
            "kodedokter"  => (int)$kodedokter
        ];

       
        if ($jenis == 'fktp') {
            $res = $this->icare->fktp($payload);
        } else {
            $res = $this->icare->fkrtl($payload);
        }

       
        $url = null;
        $error = null;
				$token = null;

				//print_r($res); // Debug: Tampilkan respons dari API

        if ($res['code'] == '200') {

            
               $resp = json_decode($res['response'], true);

    $url = $resp['url'] ?? null;
            

           

        } else {
            $error = $res['response'];
        }

        return view($this->fview.'icare_view', ['content_title' => 'ICare JKN',
            'url'   => $url,
            'error' => $error
        ]);
    
		
	}
	
	public function hasillab($idx,$idp)
	{
		$data = ['idx'=>$idx,'idp'=>$idp];
		$data['content_title'] = 'Hasil Lab';
		$data['add_js'] = "";

		return view($this->fview.'hasillab_view',$data);
	}

	public function hasilpa($idx,$idp)
	{
		$data = ['idx'=>$idx,'idp'=>$idp];
		$data['content_title'] ='Hasil PA Sitologi';
		$data['add_js'] = "";
		
		return view($this->fview.'hasilpa_view',$data);
	}

	
	public function hasil_ecg($idx,$idp)
	{
		$data = ['idx'=>$idx,'idp'=>$idp];
		$data['content_title'] ='Hasil ECG';
		$data['add_js'] = "";
		
		return view($this->fview.'hasil_ecg_view',$data);
	}

	public function hasilrad($idx,$idp)
	{
		$data = ['idx'=>$idx,'idp'=>$idp];
		$data['content_title'] ='Hasil Radiologi';
		$data['add_js'] = "";
		
		return view($this->fview.'hasilrad_view',$data);
	}
	
	public function hasil_penunjang_lain($idx,$idp)
	{
		$data = ['idx'=>$idx,'idp'=>$idp];
		$data['content_title'] ='Hasil Penunjang Lainya';
		$data['add_js'] = "";
		
		return view($this->fview.'hasil_penunjang_lain_view',$data);
	}

	public function tpl_obat_racikan($i) {
		$data['content_title'] ='Template Obat Racikan';
		$data['loop'] = $i;
		$data['add_js'] = "";
		return view($this->fview.'tpl_obat_racikan_view',$data);
	} 

	public function add_tpl_obat_racikan($i) {
		$data['content_title'] ='Template Obat Racikan';
		$data['loop'] = $i;
		$data['add_js'] = "";
		return view($this->fview.'add_tpl_obat_racikan_view',$data);
	} 
	
	public function pilih_kamar_ranap($num) {
		
		$output='';	 
		$qruang = $this->mapp->qkamarkelas(0); 
		$output.=' 
		<div class="table-responsive">
		<table id="tbldata" class="table table-bordered table-striped" cellspacing="0" width="98%" align="center">
		<thead class="bg-gradient-lightblue">
			<tr>
			<th width="3%">NO </th>
			<th width="19%">Nama</th>
			<th width="5%">Kelas</th>
			<th width="10%">Ket Ruang</th>
			<th width="10%">Tarif</th>
			<th>Jumlah Tempat Tidur</th>

			</tr>
				
		</thead> 
		<tbody>';

		$i=1;
		foreach ($qruang->getResultArray() as $row) {
			$kelas = $this->mapp->get_kelas($row['KELAS']);
			$kode_tarif = $row['KODETARIF'];

		$harga = $this->simrs->get_tarif_nominal($kode_tarif,'');

		$output.='<tr>
				<td width="3%">'.$i.'</td>
			<td width="19%">'.$row['NAMA'].'</td>
			<td width="5%">'.$kelas.'</td>
			<td width="10%">'.$row['KETERANGAN'].'</td>
			<td width="10%">Rp.  '.numformat($harga,0,'').'</td>
			<td> ';
		$idruang=$row['ID'];
		$namarg=$row['NAMA'];
		$detail="Select IDXRUANG,NOTT from m_ruang_tempat_tidur where IDXRUANG='".$idruang."' and STATUSID=1 order by LENGTH(NOTT),NOTT";
		$result=$this->db->query($detail);
		foreach($result->getResultArray() as $brs)
		{
		$hasilseleksi=$this->mranap->cek_isi_nott($idruang,$brs['NOTT']);
		$jumlahseleksi=$hasilseleksi->getNumRows();
		if ($jumlahseleksi>0)
		{
			$rpx = $hasilseleksi->getResultArray();
			$nama_px = $rpx[0]['TITLE'].' '.$rpx[0]['namapx'];
		$output.='<input  data-toggle="tooltip" data-placement="top" data-original-title="'.$nama_px.'" class="btn btn-danger btn-sm mb-2" type="button" name="button" id="button" value="'.$brs['NOTT'].'" title="Sudah Terisi"> &nbsp;';
		}
		else
		{  

		$output.='<input style="margin-bottom:2px;" class="btn btn-success btn-sm mb-2" type="button" name="button" id="pilih"  value="'.$brs['NOTT'].'" kode="'.$brs['NOTT'].'" idruang="'.$idruang.'" nmruang="'.$namarg.'" kodetarif="'.$kode_tarif.'" kelasrawat="'.$row['KELAS'].'" title="Masih Kosong"> &nbsp;';

		}

		}
		$output.='</td>    
							
			</tr>';
			$i++; }  
		$output.='</tbody>

		<tfoot class="bg-gradient-lightblue">
			<tr>
				<th width="3%">NO </th>
			<th width="19%">Nama</th>
			<th width="5%">Kelas</th>
			<th width="10%">Ket Ruang</th>
			
			<th width="10%">Tarif</th>
			<th>Jumlah Tempat Tidur</th>    
							
					</tr>
		</tfoot>           
		</table>                                               
		<p>&nbsp;</p>

							</div><!-- /.box-body -->
							<!-- /.box -->';
							
		$output.='<script type="text/javascript"> $(document).ready(function(){';
		$output.=' $(\'input#pilih\').click(function() {
		var nott = $(this).attr(\'kode\');
		var namaruang = $(this).attr(\'nmruang\');
		var idruang = $(this).attr(\'idruang\');
		var kodetarif = $(this).attr(\'kodetarif\');
		var kelasrawat = $(this).attr(\'kelasrawat\');

		$(\'input#txtkamar_tujuan\').val(namaruang);
		$(\'input#txtnott_tujuan\').val(nott);
		$(\'input#txtidkamar_tujuan\').val(idruang);
		$(\'input#txtkodetarif\').val(kodetarif);
		$(\'input#txtkelas_tujuan\').val(kelasrawat);
		$(\'#myModal\').modal(\'hide\');
		$(\'input#txtkamar_tujuan\').focus();
		});

		$(\'#tbldata\').dataTable();';
		$output.='}) </script>';                       
		echo $output;

	}

	public function pilih_kamar_ranap_daftar() {
		
		$output='';	 
		$qruang = $this->mapp->qkamarkelas(0); 
		$output.=' 
		<div class="table-responsive">
		<table id="tbldata" class="table table-bordered table-striped" cellspacing="0" width="98%" align="center">
		<thead class="bg-gradient-lightblue">
			<tr>
			<th width="3%">NO </th>
			<th width="19%">Nama</th>
			<th width="5%">Kelas</th>
			<th width="10%">Ket Ruang</th>
			<th width="10%">Tarif</th>
			<th>Jumlah Tempat Tidur</th>

			</tr>
				
		</thead> 
		<tbody>';

		$i=1;
		foreach ($qruang->getResultArray() as $row) {
			$kelas = $this->mapp->get_kelas($row['KELAS']);
			$kode_tarif = $row['KODETARIF'];

		$harga = $this->simrs->get_tarif_nominal($kode_tarif,'');

		$output.='<tr>
				<td width="3%">'.$i.'</td>
			<td width="19%">'.$row['NAMA'].'</td>
			<td width="5%">'.$kelas.'</td>
			<td width="10%">'.$row['KETERANGAN'].'</td>
			<td width="10%">Rp.  '.numformat($harga,0,'').'</td>
			<td> ';
		$idruang=$row['ID'];
		$namarg=$row['NAMA'];
		$detail="Select IDXRUANG,NOTT from m_ruang_tempat_tidur where IDXRUANG='".$idruang."' and STATUSID=1 order by LENGTH(NOTT),NOTT";
		$result=$this->db->query($detail);
		foreach($result->getResultArray() as $brs)
		{
		$hasilseleksi=$this->mranap->cek_isi_nott($idruang,$brs['NOTT']);
		$jumlahseleksi=$hasilseleksi->getNumRows();
		if ($jumlahseleksi>0)
		{
		$output.='<input class="btn btn-danger btn-sm mb-2" type="button" name="button" id="button" value="'.$brs['NOTT'].'" title="Sudah Terisi"> &nbsp;';
		}
		else
		{  

		$output.='<input style="margin-bottom:2px;" class="btn btn-success btn-sm mb-2" type="button" name="button" id="pilih"  value="'.$brs['NOTT'].'" kode="'.$brs['NOTT'].'" idruang="'.$idruang.'" nmruang="'.$namarg.'" kodetarif="'.$kode_tarif.'" kelasrawat="'.$row['KELAS'].'" title="Masih Kosong"> &nbsp;';

		}

		}
		$output.='</td>    
							
			</tr>';
			$i++; }  
		$output.='</tbody>

		<tfoot class="bg-gradient-lightblue">
			<tr>
				<th width="3%">NO </th>
			<th width="19%">Nama</th>
			<th width="5%">Kelas</th>
			<th width="10%">Ket Ruang</th>
			
			<th width="10%">Tarif</th>
			<th>Jumlah Tempat Tidur</th>    
							
					</tr>
		</tfoot>           
		</table>                                               
		<p>&nbsp;</p>

							</div><!-- /.box-body -->
							<!-- /.box -->';
							
		$output.='<script type="text/javascript"> $(document).ready(function(){';
		$output.=' $(\'input#pilih\').click(function() {
		var nott = $(this).attr(\'kode\');
		var namaruang = $(this).attr(\'nmruang\');
		var idruang = $(this).attr(\'idruang\');
		var kodetarif = $(this).attr(\'kodetarif\');
		var kelasrawat = $(this).attr(\'kelasrawat\');

		$(\'input#txtnama_kamar\').val(namaruang);
		$(\'input#txtnott\').val(nott);
		$(\'input#txtidkamar\').val(idruang);
		$(\'input#txtkodetarif\').val(kodetarif);
		$(\'select#selkelas_rawat\').val(kelasrawat);
		$(\'#myModal\').modal(\'hide\');
		$(\'input#txtnama_kamar\').focus();
		});

		$(\'#tbldata\').dataTable();';
		$output.='}) </script>';                       
		echo $output;

	}

	public function pilih_peserta_bpjs($nokartu) {
		echo 'helo';
	}
//s: photo cam pegawai
public function cam_pasien() {
	$data = [];
	return view($this->fview .'cam_pasien_view',$data);
}

public function save_photo_pasien() {

	if ($this->request->getPost('simpan')) {
		$id= trim($this->request->getPost('id_pasien'));
		if (trim($this->request->getPost('image')) !== '') {
			$folderPath = FCPATH."public/uploads/images/photo_pasien/";
			$image_parts = explode(";base64,", trim($this->request->getPost('image')));
			$image_type_aux = explode("image/", $image_parts[0]);
			$image_type = $image_type_aux[1];
			$image_base64 = base64_decode($image_parts[1]);
			$file = $folderPath . 'p_'.$id.'.'. $image_type;
			@file_put_contents($file, $image_base64);
			$file_photo = 'p_'. $id .'.'. $image_type;
		
			
			$data_upd = [
				'FILE_PHOTO' => $file_photo,
				'MOD_DATE'=>datenow(),
				'MOD_BY'=>session()->get('idp')
			];
			$this->db->table('m_pasien')->update($data_upd, ['ID' => $id]);
			
			header('Content-Type: application/json');
			echo json_encode([
				'status' => 'success',
				'message' => 'Simpan Data Sukses'
			]);
		}	else {
			header('Content-Type: application/json');
			echo json_encode([
				'status' => 'error',
				'message' => 'Gagal Simpan Data'
			]);
		}
	}
}	
//e: photo cam pegawai

//s: tandatangan dan paraf
public function save_tandatangan_pasien() {
	if ($this->request->getPost('save')) {
		$file = "";
		$nama_ttd = trim($this->request->getPost('ttd_nama'));
		$id= trim($this->request->getPost('id_pasien'));
		$ttd_lama = trim($this->request->getPost('ttd_lama'));
		$ttd_baru = trim($this->request->getPost('ttd_baru'));
		if (trim($this->request->getPost('ttd_baru')) !== '') {
			$folderPath = FCPATH."public/uploads/images/ttd_pasien/";
			$image_parts = explode(";base64,", trim($this->request->getPost('ttd_baru')));
			$image_type_aux = explode("image/", $image_parts[0]);
		
			$image_type = $image_type_aux[1];
		
			$image_base64 = base64_decode($image_parts[1]);
		
			$file = $folderPath . "ttd_" . $id . '.' . $image_type;
			@file_put_contents($file, $image_base64);

			$file_ttd = "ttd_" . $id . '.' . $image_type;
		} else {
			$file_ttd = $ttd_lama;
		}
		
		$data_upd = [
			'FILE_TTD' => $file_ttd,
			'NAMA_TTD' => $nama_ttd
		];
		$this->db->table('m_pasien')->update($data_upd, ['ID' => $id]);
		$new_ttd_content = '<img src="'.UPLOAD_URL.'images/ttd_pasien/'.$file_ttd.'" class="img-fluid" alt="Tanda tangan Pasien '.$id.'" style="width:40%">';
		header('Content-Type: application/json');
		echo json_encode([
			'status' => 'success',
			'message' => $new_ttd_content
		]);
	}	else {
		header('Content-Type: application/json');
		echo json_encode([
			'status' => 'error',
			'message' => 'Gagal Simpan Data'
		]);
	}
	
}

public function terima_transfer_rajalranap() {
	if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
		return redirect()->to('/login');
	}
	$data = array(); 
	$data['content_title'] ='Form Penerima Transfer';
	$data['add_js']='';
	return view($this->fview.'terima_transfer_rajalranap_view',$data);
}

public function terima_transfer_save() {
	if ($this->request->getPost('txtID') && trim($this->request->getPost('txtID'))!=='') {
		$fpost = $this->request->getPost();
		$data_upd= array(
			'TGL_TERIMA' => date_saveto_db(@$fpost['txttgl_terima']),
			'PERNAFASAN_AFTER' =>trim(@$fpost['txtrr_after']),
			'TENSI_AFTER' =>trim(@$fpost['txttekanan_darah_after']),
			'TENSI_DIASTOLE_AFTER' =>trim(@$fpost['txttekanan_darah_diastole_after']),
			'NADI_AFTER' =>trim(@$fpost['txtnadi_after']),
			'NADI_NOTE_AFTER' =>trim(@$fpost['selnadi_note_after']),
			'SPO2_AFTER' =>trim(@$fpost['txtspo2_after']),
			'SUHU_AFTER' =>trim(@$fpost['txtsuhu_after']),
			'GCS_AFTER' =>trim(@$fpost['txtgcs_after']),
			'NYERI_AFTER' =>trim(@$fpost['txtskala_nyeri_after']),
			'PUPIL_AFTER' =>trim(@$fpost['txtpupil_after']),
			'REFLEK_CAHAYA_AFTER' =>trim(@$fpost['txtreflek_cahaya_after']),
			'PETUGAS_PENERIMA'=>trim(@$fpost['selperawat_penerima'])
			
		);
		if (trim($fpost['txtpenerima_formby'])=='') {
			$data_upd += array(
				'PENERIMA_FORMBY'=>session()->get('idp'),
				'PENERIMA_CREATED_DATE'=>datenow(),
				'PENERIMA_MOD_DATE'=>datenow()
			);
		
		} else {
			$data_upd += array('PENERIMA_MOD_DATE'=>datenow());
		}
		//print_r($data_upd);
		//exit();
		$builder = $this->db->table('t_transfer_internal');
		$builder->where('ID', $this->request->getPost('txtID'));
		$builder->update($data_upd);
		session()->setFlashdata('message', 'Simpan Data Sukses');
		return redirect()->to(base_url('browse/terima_transfer_rajalranap?idt='.trim($this->request->getPost('txtID')).''));
	}
}

public function copy_resep($idx,$idp) {
	$data['content_title'] ='Copy Eresep';
	$data['add_js'] = '';
	$data['idx'] = $idx;
	$data['idp'] = $idp;
	return view($this->fview.'copy_eresep_view',$data);
}	


public function save_eresep() {
	if ($this->request->getPost('save')) {
		$fpost = $this->request->getPost();
		$id 	= $fpost['txtID'];
		$khash = @$fpost['txtkhash'];
		$idxdaftar = @$fpost['txtidxdaftar'];
		$idxpasien = @$fpost['txtidxpasien'];
		$kode_rm = @$fpost['txtkode_rm'];
		
		$jumlah_item_3 = $this->request->getPost('jumlah_item_3');
		$jumlah_item_4 = $this->request->getPost('jumlah_item_4');

		$jumlah3 = $jumlah_item_3+1;
		$jumlah4 = $jumlah_item_4+1;

	
		$qnr = $this->db->query("select DISTINCT KHASH from t_terapi_obat WHERE IDXPASIEN = '".$idxpasien."'  AND IDXDAFTAR = '".$idxdaftar."' AND JENIS_RAWAT='".@$fpost['txtjenis_layanan']."' 
				UNION 
				select DISTINCT KHASH from t_terapi_obat_racikan WHERE IDXPASIEN = '".$idxpasien."'   AND IDXDAFTAR = '".$idxdaftar."' AND JENIS_RAWAT='".@$fpost['txtjenis_layanan']."'");
				$tnr = $qnr->getNumRows();
				$rnr = $qnr->getResultArray();
				//echo $rnr[0]['khash_count'];
				$seq = 0;
			if ($tnr > 0 ) {
				$seq = $tnr+1;
				$noresep =  $idxdaftar.$kode_rm.$seq;
				// echo $noresep;
				// exit();
			} else {
				$noresep = $idxdaftar.$kode_rm.'1';
			}
	
			
			include (APPPATH."Views/rajal/forms/inc.post_insert_obat_eresep_new.php");	
					
		echo '<script> 
		alert("Copy Resep Sukses");
		window.opener.location.reload();
		  window.close(); </script>';
		//$this->session->set_flashdata('message', 'Simpan Data Sukses');
		//redirect(base_url('browse/copy_resep/'.$this->request->getPost('txtidxdaftar').'/'.$this->request->getPost('txtidxpasien').'?mod=edit_resep&khash='.$this->request->getPost('txtkhash').''));	
	}	
}

public function eresep_del() {
	$data = array();
	
	$khash = trim($this->request->getPost('khash'));
	$idx = trim($this->request->getPost('idx'));
	$this->mrajal->eresep_del($khash,$idx);
}


//s: bata; tindakan
public function batal_tindakan($kode,$namat) {
	$output='';
	$output.='<form class="form" id="myform" name="myform" method="post">
	<input type="hidden" name="txtid" value="'.$kode.'">
	Nama Tindakan : '.base64_decode($namat).'
	<br>';		
    
	$output.='<div class="form-group"><label class="control-label" for="txtalasan_batal">Alasan Batal *</label>
	<div>';	
											 $output.='<input class="required form-control form-control-sm col-6" placeholder="" name="txtalasan_batal" id="txtalasan_batal" maxlength="255" type="text"></div></div>';
											 
		$output.='
	<div class="form-group">
		<div>
		Anda Yakin Mau Membatalkan Tindakan Ini?
			<input class="btn btn-primary" id="simpan" type="submit" name="simpan" value="Batalkan"> <button class="reset btn btn-warning" id="reset" type="reset" name="reset">Reset</button>	
		</div>
	</div>

</form>
 <div id="result" class="alert alert-sucess"></div>';									 
	 $output.='<script type="text/javascript"> $(document).ready(function(){';
	$output.=' $("#myform").validate({
      submitHandler: function (form) {
                    $.ajax({
                url: \''.base_url().'browse/batal_tindakan_save\',
                type: \'POST\',
                data: $(\'form#myform\').serialize(),
                success: function(data){
				   $(\'#result\').html(data);     
                   $(\'#myModal .modal-body\').html(data);
                   $(\'#myModal\').modal(\'show\');
                  location.reload();
                }
            });
                     /*form.submit();*/
                          }
                      });';
  
	$output.='$.clearInput = function () {
        $(\'form#cari\').find(\'input[type=text], input[type=password], input[type=number], input[type=email], textarea\').val(\'\');
};';
    $output.='$(\'input#reset\').on(\'click\', function(e){
            e.preventDefault();
			 $.clearInput();
	});
			';
     $output.='}) </script>';                 
	echo $output;
  }

public function batal_tindakan_save() {
	if ($this->request->getPost('simpan')) :

	$data_upd = array(
	'MOD_BY'=>session()->get('idp'),
	'MOD_DATE'=>datenow(),
	'STATUS'=>'BATAL',
	'ALASAN_BATAL'=>$this->request->getPost('txtalasan_batal')
	);
		
	$this->db->table('t_billing_detail')->where('IDXBILL', trim($this->request->getPost('txtid')))->update($data_upd);
	echo '<div class="alert alert-success">Batalkan Sukses</div>';
	endif;
}
//e: batal tindakan

//s: riwayat pasien
public function riwayat_rajal($idp) {
	$data = array();
	$data['content_title'] ='Riwayat Rajal';
	$data['idp'] = $idp;
	return view('browse/inc_riwayat_rajal', $data);
}


public function riwayat_ranap($idp) {
	$data = array();
	$data['content_title'] ='Riwayat Ranap';
	$data['idp'] = $idp;
	return view($this->fview.'inc_riwayat_ranap',$data);
}	

public function riwayat_operasi($idp) {
	$data = array();
	$data['content_title'] ='Riwayat Operasi';
	$data['idp'] = $idp;

	return view($this->fview.'inc_riwayat_operasi',$data);
}	

public function riwayat_obat($idp) {
	$data = array();
	$data['content_title'] ='Riwayat Pengobatan';
	$data['idp'] = $idp;
	$data['jenis_layanan'] = trim($this->request->getGet('s'));

	return view($this->fview.'inc_riwayat_obat',$data);
}	

public function riwayat_lab($idp) {
	$data = array();
	$data['content_title'] ='Riwayat  Lab';

		$data['idp'] = $idp;

	return view($this->fview.'inc_riwayat_lab',$data);
}	

public function riwayat_radiologi($idp) {
	$data = array();
	$data['idp'] = $idp;
	$data['content_title'] ='Riwayat Radiologi';
	return view($this->fview.'inc_riwayat_radiologi',$data);
}	

public function riwayat_rehab($idp) {
	$data = array();
	$data['content_title'] ='Riwayat Rehab';
	$data['idp'] = $idp;
	return view($this->fview.'inc_riwayat_rehab',$data);
}	

public function riwayat_lama($nomr) {
	$data = array();
	$data['content_title'] ='Riwayat Emr Lama';
	$data['nomr'] = $nomr;
	return view($this->fview.'inc_riwayat_lama',$data);
}

public function riwayat_obatlama($nomr) {
	$data = array();
	$data['content_title'] ='Riwayat Obat Lama';
	$data['nomr'] = $nomr;
	return view($this->fview.'inc_riwayatobat_lama',$data);
}



//e: riwayat pasien

//s: do upload photo pasien
public function do_upload() {
	if (!isset($_FILES["item_file"]))
			die ("Error: no files uploaded!");
	$output='';


	if(count($_FILES["item_file"]['name'])>0) { //check if any file uploaded
	$file_count = count($_FILES["item_file"]['name']);
	$output .= $file_count . " terupload...";

 

			for($j=0; $j < count($_FILES["item_file"]['name']); $j++) { //loop the uploaded file array

					$filen = $_FILES["item_file"]['name'][$j];
					$newfile = 'p_'.$this->request->getPost('txtID');

					// ingore empty input fields
					if ($filen!="")
					{

							$path =UPLOAD_PATH.'images/photo_pasien/'.$newfile.'.jpeg';
							if(@move_uploaded_file($_FILES["item_file"]['tmp_name']["$j"],$path)) {
									$output.= "File# ".($j+1)." ($filen) upload sukses!,";
							} else
							{
									$output.=  "Error saat file upload!";
							}
					}

			}
			$this->db->query("update m_pasien set FILE_PHOTO='".$newfile.".jpeg' where ID='".$this->request->getPost('txtID')."' limit 1");
	} else {
$output.='Upload Photo Gagal';	
}
echo '<script type="text/javascript">
alert("'.$output.'");
window.location="'.$this->request->getPost('txturl').'";
</script>';
}

public function progress_upload() {
	$data['add_js'] = '';
	return view($this->fview.'progress_upload',$data);
}

public function del_filephoto() {
	if ($this->request->getPost('kode')):
		$this->db->query("update m_pasien set FILE_PHOTO='' where ID='".$this->request->getPost('idpasien')."' limit 1");
		rename ($this->request->getPost('kode'), $this->request->getPost('kode').'_delby_'.session()->get('nip'));
	endif;
}
//e:  do upload photo pasien

//s: ttd pasien
	public function ttd_pj_pasien($idp) {
		$data = array();
		$data['content_title'] = 'Tanda Tangan Pasien';
		$data['idp'] = $idp;
		return view($this->fview.'ttd_pj_pasien_view',$data);
	}

	public function ttd_pj_pasien_modal($idp) {
		$data = array();
		$data['content_title'] = 'Tanda Tangan Pasien';
		$data['idp'] = $idp;
		return view($this->fview.'ttd_pj_pasien_modal_view',$data);
	}

	public function save_tandatangan_pj_pasien() {
		$is_save = ($this->request->getPost('save') === 'true') || ($this->request->getPost('save_ttd') === 'true');

	if ($is_save) {
	
		$file = "";
		$nama_ttd = trim($this->request->getPost('ttd_nama'));
		$id_ttd= trim($this->request->getPost('id_ttd'));
		$idp= trim($this->request->getPost('id_pasien'));
		$ttd_lama = trim($this->request->getPost('ttd_lama'));
		$ttd_baru = trim($this->request->getPost('ttd_baru'));
		if (trim($this->request->getPost('ttd_baru')) !== '') {
			$folderPath = UPLOAD_PATH."images/ttd_pj_pasien/";
			$image_parts = explode(";base64,", trim($this->request->getPost('ttd_baru')));
			$image_type_aux = explode("image/", $image_parts[0]);
		
			$image_type = $image_type_aux[1];
		
			$image_base64 = base64_decode($image_parts[1]);
		
			$file = $folderPath . "ttd_pj_" . $idp . '.' . $image_type;
			@file_put_contents($file, $image_base64);

			$file_ttd = "ttd_pj_" . $idp . '.' . $image_type;
		} else {
			$file_ttd = $ttd_lama;
		}
		
		$data_ins = ['IDXPASIEN'=>$idp,'FILE_TTD_PJ' => $file_ttd,'NAMA_PJ' => $nama_ttd];
		if ($id_ttd=='') {
			$data_ins['CREATED_DATE'] = datenow();
			$data_ins['CREATED_BY'] = session()->get('idp');
			
			$this->db->table('m_ttd_pasien')->insert($data_ins);
		} else {
			$data_ins['MOD_DATE'] = datenow();
   		$data_ins['MOD_BY'] = session()->get('idp');

			$this->db->table('m_ttd_pasien')->where('IDXPASIEN', $idp)->update($data_ins);	
		}
		
		$new_ttd_content = '<img src="'.UPLOAD_URL.'images/ttd_pj_pasien/'.$file_ttd.'" class="img-fluid" alt="Tanda tangan PJ Pasien '.$idp.'" style="width:40%">';
		header('Content-Type: application/json');
		echo json_encode([
			'status' => 'success',
			'message' => $new_ttd_content
		]);
		
	}	else {
		header('Content-Type: application/json');
		echo json_encode([
			'status' => 'error',
			'message' => 'Gagal Simpan Data'
		]);
	}
	}
//e: ttd pasien

//s: all pasien aktif
public function all_pasien_aktif() {
	$data = array();
	if ($this->request->getGet('jenis') && trim($this->request->getGet('jenis'))=='2') {
		$data['content_title'] ='Cari Pasien IGD';
		$data['all_pasien_aktif'] = $this->all_pasien_aktif_igd();
	} else if ($this->request->getGet('jenis') && trim($this->request->getGet('jenis'))=='3') {
		$data['content_title'] ='Cari Pasien Rawat Jalan';
		$data['all_pasien_aktif'] = $this->all_pasien_aktif_rajal();
	} else {
		$data['content_title'] ='Cari Pasien Rawat Inap';
		$data['all_pasien_aktif'] = $this->all_pasien_aktif_ranap();
	}
	$data['add_js']='';
	return view($this->fview.'all_pasien_aktif_view',$data);
}

public function all_pasien_aktif_igd() {		
			$output='';
   	$output.='<form role="form" name="myform2" id="myform2" class="pb-2">
		 <div class="row match-height pb-2">
                  <div class="col-lg-3 col-md-3">'.text_('txtnorm', '', '8', '','[NO RM]').'</div>
                  <div class="col-lg-3 col-md-3">'.text_('txtnama', '', '100', '','[Nama Pasien]').'</div>
                  <div class="col-lg-3 col-md-3">'.text_date('txttgl_mrs1',date('d-m-Y'),'10','','[Tgl Daftar 1]').'</div>
                  <div class="col-lg-3 col-md-3">'.text_date('txttgl_mrs2',date('d-m-Y'),'10','','[Tgl Daftar 2]').'</div>
                </div>  
                <div class="row match-height pb-2">

                  <div class="col-lg-3 col-md-3">
                    '.$this->simrs->penjamin($addwhere='').'
                  </div>
                
                  <div class="col-lg-3 col-md-3  text-center">
                    '.btn_filter_small().'
                  </div>
									<div class="col-lg-2 col-md-2">
							
									</div>		
                </div>  
			</form> <br>';
		$output.='
		<table id="datalist" class="table table-bordered table-striped table-hover table-responsive" width="98%">
			<thead class="bg-gradient-cyan">
				<tr width="98%">
					<th width="5%">NO RM</th>
					<th width="15%">Nama</th>
					<th width="15%">Tgl Daftar</th>
					<th width="10%">Tgl Lahir</th>
					<th width="15%">Alamat</th>
					<th width="10%">Klinik</th>
					<th width="5%">Dokter</th>
					<th width="10%">Status Keluar</th>
					<th width="15%">Cara Bayar</th>
					
				</tr>
			</thead>
			<tbody>';
	
			$output.='</tbody>
				<tfoot class="bg-gradient-cyan"> 
					<tr width="98%">
						<th width="5%">NO RM</th>
						<th width="15%">Nama</th>
						<th width="15%">Tgl Daftar</th>
						<th width="10%">Tgl Lahir</th>
						<th width="15%">Alamat</th>
						<th width="10%">Klinik</th>
						<th width="5%">Dokter</th>
						<th width="10%">Status Keluar</th>
						<th width="15%">Cara Bayar</th>
					</tr>
				</tfoot>
		</table>

								<!-- /.box-body -->
									<!-- /.box -->';
								
			$output.='<script> $(document).ready(function(){';
			$output.='$(\'#datalist tbody\').on(\'click\', \'#pilih\', function () {
			var nomr = $(this).data(\'nomr\');
			$(\'input#txtnomr1\').val(nomr);
			$(\'input#txtidxdaftar\').val($(this).data(\'idx\'));
			$(\'input#txtidxpasien\').val($(this).data(\'idp\'));
			$(\'input#txtjenis_layanan\').val($(this).data(\'jenis_layanan\'));
			$(\'input#txtkelas\').val($(this).data(\'kelas\'));
			$(\'input#txtnorawat\').val($(this).data(\'norawat\'));
			$(\'input#txtkdcarabayar\').val($(this).data(\'kdcarabayar\'));
			$(\'input#txtcara_bayar\').val($(this).data(\'carabayar\'));
			$(\'input#txtidkamar\').val($(this).data(\'idkamar\'));
			$(\'input#txtnama_kamar\').val($(this).data(\'klinik\'));
			$(\'input#txtnamapx\').val($(this).data(\'namapx\'));
			$(\'input#txtid_kelompok_pasien\').val($(this).data(\'idkelompok_pasien\'));
			$(\'input#txtkhash\').val($(this).data(\'khash\'));
			$(\'select#seldokter\').val($(this).data(\'iddokter\')).trigger(\'change\');
		
			$(\'#myModal\').modal(\'hide\');
			
		});';
			
		
			$output.='	$(".select2").select2();
   $( "#txttgl_mrs1" ).datepicker({
    changeMonth: true,
    changeYear: true,
    dateFormat: "dd-mm-yy", 
    yearRange: "-1:+0",
    defaultDate: "+1w",
    changeMonth: true,
    numberOfMonths: 1,
    onClose: function( selectedDate ) {
    $( "#txttgl_mrs2" ).datepicker( "option", "minDate", selectedDate );
    }
  });
  $( "#txttgl_mrs2" ).datepicker({
    changeMonth: true,
    changeYear: true,
    dateFormat: "dd-mm-yy", 
    yearRange: "-1:+0",
    defaultDate: "+1w",
    changeMonth: true,
    numberOfMonths: 1,
    onClose: function( selectedDate ) {
    $( "#txttgl_mrs1" ).datepicker( "option", "maxDate", selectedDate );
    }
  });';

	$output.='var otable = $("#datalist").DataTable({
              dom: \'<"container-fluid"<"row"<"col"l><"col"B><"col"f>>>rt<"container-fluid"<"row"<"col"i><"col"p>>>\',
              "processing": true,
              "serverSide": true,
              "responsive": true,  
              "autoWidth": false,
              orderCellsTop: "true",
              fixedHeader: "true",
              select: "true",
              buttons: [
              {
                  extend: \'collection\',
                  text: \'Export\',
                  className: \'btn-primary btn-xs\',
                  buttons: [\'copyHtml5\', \'excelHtml5\', \'csvHtml5\', \'pdfHtml5\']
              },
              {
                  text: \'Select all\',
                  className: \'btn btn-xs\',
                  action: function() {
                      otable.rows().select();
                  }
              },
              {
                  text: \'Select none\',
                  className: \'btn btn-xs btn-default\',
                  action: function() {
                    otable.rows().deselect();
                  }
              },
              {
                extend: \'colvis\',
                text : \'ColVis\',
                className: \'btn btn-xs btn-primary\'
              }
              ],
              "ajax": {
							 	  "url": "'.base_url('browse/pasien_getdata_gd').'",
                  "type": "POST",
								  "data": function ( data ) {
                      data.norm= $(\'#txtnorm\').val();
                      data.namapx = $(\'#txtnama\').val();
                      data.tglmrs1 = $(\'#txttgl_mrs1\').val();
                      data.tglmrs2 = $(\'#txttgl_mrs2\').val();
                      data.klinik = $(\'select#selklinik\').val();
                      data.penjamin = $(\'select#selpenjamin\').val();
                
                  },
                  "dataType": "json"
              },
              "order": [[1, "desc" ]],
              "lengthMenu": [[15, 30, 50, -1], [15, 30, 50, "All"]],
              "columnDefs": [
              {
                  "targets": [0],
                  "searchable": true,
                  "orderable": true,
                  "visible": true
              },  {
                  "targets": [1],
                  "searchable": true,
                  "orderable": true,
                  "visible": true
              },  {
                  "targets": [2],
                  "searchable": true,
                  "orderable": true,
                  "visible": true
              }],
              "initComplete": function(){ 
                $("#datalist").show(); 
              }
          });
      otable.buttons().container()
        .appendTo( \'#datalist_wrapper .col-sm-6:eq(0)\' );
			$(\'#btn-filter,#btnreload\').on(\'click\',function(){ 
        otable.draw();
      });
	
    var searchWait = 0;
    var searchWaitInterval;
    $(\'.dataTables_filter input\')
    .unbind() 
    .bind(\'input\', function(e){ 
        var item = $(this);
        searchWait = 0;
        if(!searchWaitInterval) searchWaitInterval = setInterval(function(){
            if(searchWait >= 3){
                clearInterval(searchWaitInterval);
                searchWaitInterval = \'\';
                searchTerm = $(item).val();
                otable.search(searchTerm).draw(); 
                searchWait = 0;
            }
            searchWait++;
        },200);

    });';
			
	
			
			$output.='$.clearInput = function () {
				$(\'form#myform2\').find(\'input[type=text], input[type=password], input[type=number], input[type=email], textarea\').val(\'\');
		};';
			$output.='$(\'input#reset\').on(\'click\', function(e){
					e.preventDefault();
					$.clearInput();
			});
					';
			$output.='}) </script>';                       
			return $output;
}

	public function pasien_getdata_gd() {
		$this->mdt = new Mdt_reg();
		$tbl = "t_pendaftaran a";
		$column_order = ['a.TGLREG','a.NOMR','b.NAMA','b.TGLLAHIR','a.PASIENBARU','d.NAMA','f.JAM_MULAI','e.keterangan'];
		$column_search = ['a.TGLREG','a.NOMR','b.NAMA','b.TGLLAHIR','a.PASIENBARU','d.NAMA','f.JAM_MULAI','e.keterangan'];
		$order = ['a.TGLREG' => 'DESC'];
		$addwhere = ['a.KDPOLY'=>'14','a.BAYI_LAHIR !='=>'1','a.BATAL'=>'0'];
		if ($this->request->getPost()) {
			$lists = $this->mdt->get_dt_kunjungan($tbl, $column_search, $column_order, $order, $addwhere);
			$data = [];
			$no = $this->request->getPost("start");
			foreach ($lists as $arow) {
				$no++;
				$row = [];
				$isbaru = ($arow->PASIENBARU=='0')?'Lama':'Baru';
					
				if ($arow->DPJP!='0' && $arow->DPJP!='') {
					$dokter = $this->simrs->get_nama_karyawan($arow->DPJP);					
				} else {
					$dokter = '';
				}

				$khash = enc_dec(1,date('ymdHi').$arow->IDXDAFTAR.'2'.$arow->DPJP.session()->get('idp'));
				$khash = str_replace('+','',$khash);
						
				$row[0] = '<a href="#" class="btn btn-primary btn-sm" id="pilih" data-idx="'.$arow->IDXDAFTAR.'" data-idp="'.$arow->IDXPASIEN.'" data-nomr="'.$arow->NOMR.'" 
				data-namapx="'.$arow->namapx.'" data-norawat="'.$arow->NORAWAT.'" data-kelas="'.$arow->KELAS_RAWAT.'"  data-idkamar="'.$arow->KDPOLY.'" data-klinik="'.$arow->namapoly.'" 
				data-iddokter="'.$arow->DPJP.'" data-dokter="'.$dokter.'" data-kdcarabayar="'.$arow->IDCARABAYAR.'" data-carabayar="'.$arow->carabayar.'" data-idkelompok_pasien="'.$arow->IDKELOMPOK_PASIEN.'" data-jenis_layanan="2" data-khash="'.$khash.'">'.$arow->NOMR.'</a>';
				$row[1] = html_decode($arow->namapx).' &nbsp;  <span class="badge bg-primary">'.$arow->JENISKELAMIN.'</span>';
				$row[2] =  dateformatindo($arow->JAMREG,92);
				$row[3] =  dateformatindo($arow->TGLLAHIR,71);
				$row[4] = $arow->ALAMAT;
				$row[5] = $arow->namapoly;
				$row[6] = $dokter;
				$row[7] = $arow->keterangan;
				$row[8] = $arow->carabayar;
				$data[] = $row;
			}
			$output = [
				"draw" => $this->request->getPost('draw'),
				"recordsTotal" => $this->mdt->count_all_kunjungan($tbl, $addwhere),
				"recordsFiltered" => $this->mdt->count_filtered_kunjungan($tbl, $column_search, $column_order, $order, $addwhere),
				"data" => $data
			];
			echo json_encode($output);
		} 
	}
public function all_pasien_aktif_rajal() {		
		$output='';
   	$output.='<form role="form" name="myform2" id="myform2" class="pb-2">
		 <div class="row match-height pb-2">
                  <div class="col-lg-3 col-md-3">'.text_('txtnorm', '', '8', '','[NO RM]').'</div>
                  <div class="col-lg-3 col-md-3">'.text_('txtnama', '', '100', '','[Nama Pasien]').'</div>
                  <div class="col-lg-3 col-md-3">'.text_date('txttgl_mrs1',date('d-m-Y'),'10','','[Tgl Daftar 1]').'</div>
                  <div class="col-lg-3 col-md-3">'.text_date('txttgl_mrs2',date('d-m-Y'),'10','','[Tgl Daftar 2]').'</div>
                </div>  
                <div class="row match-height pb-2">
                <div class="col-lg-3 col-md-3">
                '.$this->simrs->poliklinik_2('',0,'selklinik',' AND JENISPOLY NOT IN (1,6)').'
                  
                </div>
                  <div class="col-lg-3 col-md-3">
                    '.$this->simrs->penjamin($addwhere='').'
                  </div>
                
                  <div class="col-lg-3 col-md-3  text-center">
                    '.btn_filter_small().'
                  </div>
									<div class="col-lg-2 col-md-2">
							
									</div>		
                </div>  
			</form> <br>';
		$output.='
		<table id="datalist1" class="table table-bordered table-striped table-hover table-responsive" width="98%">
			<thead class="bg-gradient-cyan">
				<tr width="98%">
					<th width="5%">NO RM</th>
					<th width="15%">Nama</th>
					<th width="15%">Tgl Daftar</th>
					<th width="10%">Tgl Lahir</th>
					<th width="15%">Alamat</th>
					<th width="10%">Klinik</th>
					<th width="5%">Dokter</th>
					<th width="10%">Status Keluar</th>
					<th width="15%">Cara Bayar</th>
					
				</tr>
			</thead>
			<tbody>';
	
			$output.='</tbody>
				<tfoot class="bg-gradient-cyan"> 
					<tr width="98%">
						<th width="5%">NO RM</th>
						<th width="15%">Nama</th>
						<th width="15%">Tgl Daftar</th>
						<th width="10%">Tgl Lahir</th>
						<th width="15%">Alamat</th>
						<th width="10%">Klinik</th>
						<th width="5%">Dokter</th>
						<th width="10%">Status Keluar</th>
						<th width="15%">Cara Bayar</th>
					</tr>
				</tfoot>
		</table>

								<!-- /.box-body -->
									<!-- /.box -->';
								
			$output.='<script> $(document).ready(function(){';
			$output.='$(\'#datalist1 tbody\').on(\'click\', \'#pilih\', function () {
			var nomr = $(this).data(\'nomr\');
			$(\'input#txtnomr1\').val(nomr);
			$(\'input#txtidxdaftar\').val($(this).data(\'idx\'));
			$(\'input#txtidxpasien\').val($(this).data(\'idp\'));
			$(\'input#txtjenis_layanan\').val($(this).data(\'jenis_layanan\'));
			$(\'input#txtkelas\').val($(this).data(\'kelas\'));
			$(\'input#txtnorawat\').val($(this).data(\'norawat\'));
			$(\'input#txtkdcarabayar\').val($(this).data(\'kdcarabayar\'));
			$(\'input#txtcara_bayar\').val($(this).data(\'carabayar\'));
			$(\'input#txtidkamar\').val($(this).data(\'idkamar\'));
			$(\'input#txtnama_kamar\').val($(this).data(\'klinik\'));
			$(\'input#txtnamapx\').val($(this).data(\'namapx\'));
			$(\'input#txtid_kelompok_pasien\').val($(this).data(\'idkelompok_pasien\'));
			$(\'input#txtkhash\').val($(this).data(\'khash\'));
			$(\'select#seldokter\').val($(this).data(\'iddokter\')).trigger(\'change\');
			$(\'#myModal\').modal(\'hide\');
			
		});';

		$output.='	$(".select2").select2();
   $( "#txttgl_mrs1" ).datepicker({
    changeMonth: true,
    changeYear: true,
    dateFormat: "dd-mm-yy", 
    yearRange: "-1:+0",
    defaultDate: "+1w",
    changeMonth: true,
    numberOfMonths: 1,
    onClose: function( selectedDate ) {
    $( "#txttgl_mrs2" ).datepicker( "option", "minDate", selectedDate );
    }
  });
  $( "#txttgl_mrs2" ).datepicker({
    changeMonth: true,
    changeYear: true,
    dateFormat: "dd-mm-yy", 
    yearRange: "-1:+0",
    defaultDate: "+1w",
    changeMonth: true,
    numberOfMonths: 1,
    onClose: function( selectedDate ) {
    $( "#txttgl_mrs1" ).datepicker( "option", "maxDate", selectedDate );
    }
  });';

	$output.='var otable = $("#datalist1").DataTable({
              dom: \'<"container-fluid"<"row"<"col"l><"col"B><"col"f>>>rt<"container-fluid"<"row"<"col"i><"col"p>>>\',
              "processing": true,
              "serverSide": true,
              "responsive": true,  
              "autoWidth": false,
              orderCellsTop: "true",
              fixedHeader: "true",
              select: "true",
              buttons: [
              {
                  extend: \'collection\',
                  text: \'Export\',
                  className: \'btn-primary btn-xs\',
                  buttons: [\'copyHtml5\', \'excelHtml5\', \'csvHtml5\', \'pdfHtml5\']
              },
              {
                  text: \'Select all\',
                  className: \'btn btn-xs\',
                  action: function() {
                      otable.rows().select();
                  }
              },
              {
                  text: \'Select none\',
                  className: \'btn btn-xs btn-default\',
                  action: function() {
                    otable.rows().deselect();
                  }
              },
              {
                extend: \'colvis\',
                text : \'ColVis\',
                className: \'btn btn-xs btn-primary\'
              }
              ],
              "ajax": {
								
                  "url": "'.base_url('browse/pasien_getdata_rajal').'",
                  "type": "POST",
								  "data": function ( data ) {
                      data.norm= $(\'#txtnorm\').val();
                      data.namapx = $(\'#txtnama\').val();
                      data.tglmrs1 = $(\'#txttgl_mrs1\').val();
                      data.tglmrs2 = $(\'#txttgl_mrs2\').val();
                      data.klinik = $(\'select#selklinik\').val();
                      data.penjamin = $(\'select#selpenjamin\').val();
											
                
                  },
                  "dataType": "json"
              },
              "order": [[1, "desc"]],
              "lengthMenu": [[15, 30, 50, -1], [15, 30, 50, "All"]],
              "columnDefs": [
              {
                  "targets": [0],
                  "searchable": true,
                  "orderable": true,
                  "visible": true
              },  {
                  "targets": [1],
                  "searchable": true,
                  "orderable": true,
                  "visible": true
              }],
              "initComplete": function(){ 
                $("#datalist1").show(); 
              }
          });
      otable.buttons().container()
        .appendTo( \'#datalist1_wrapper .col-sm-6:eq(0)\' );
			$(\'#btn-filter,#btnreload\').on(\'click\',function(){ 
        otable.draw();
      });
	
    var searchWait = 0;
    var searchWaitInterval;
    $(\'.dataTables_filter input\')
    .unbind() 
    .bind(\'input\', function(e){ 
        var item = $(this);
        searchWait = 0;
        if(!searchWaitInterval) searchWaitInterval = setInterval(function(){
            if(searchWait >= 3){
                clearInterval(searchWaitInterval);
                searchWaitInterval = \'\';
                searchTerm = $(item).val();
                otable.search(searchTerm).draw(); 
                searchWait = 0;
            }
            searchWait++;
        },200);

    });';
			
	
			
			$output.='$.clearInput = function () {
				$(\'form#myform2\').find(\'input[type=text], input[type=password], input[type=number], input[type=email], textarea\').val(\'\');
		};';
			$output.='$(\'input#reset\').on(\'click\', function(e){
					e.preventDefault();
					$.clearInput();
			});
					';
			$output.='}) </script>';                       
			return $output;
	}

	public function pasien_getdata_rajal() {
		$this->mdt = new Mdt_reg();
		$tbl = "t_pendaftaran a";
		$column_order = ['a.TGLREG','a.NOMR','b.NAMA','b.TGLLAHIR','a.PASIENBARU','d.NAMA','f.JAM_MULAI','e.keterangan'];
		$column_search = ['a.TGLREG','a.NOMR','b.NAMA','b.TGLLAHIR','a.PASIENBARU','d.NAMA','f.JAM_MULAI','e.keterangan'];
		$order = ['a.TGLREG' => 'DESC'];
		$addwhere = ['a.BATAL'=>'0','a.BAYI_LAHIR !='=>'1','a.KDPOLY !='=> '14'];
		//$addwhere = array('a.KDPOLY != 14  && `a.BATAL` =' => 0);
		// if ($this->request->getPost()) {
			$lists = $this->mdt->get_dt_kunjungan($tbl, $column_search, $column_order, $order, $addwhere);
			$data = [];
			$no = $this->request->getPost("start");
			foreach ($lists as $arow) {
				$no++;
				$row = [];
				$isbaru = ($arow->PASIENBARU=='0')?'Lama':'Baru';
				
				if ($arow->DPJP!='0' && $arow->DPJP!='') {
					$dokter = $this->simrs->get_nama_karyawan($arow->DPJP);					
				} else {
					$dokter = '';
				}

				$khash = enc_dec(1,date('ymdHi').$arow->IDXDAFTAR.'2'.$arow->DPJP.session()->get('idp'));
				$khash = str_replace('+','',$khash);
						
				$row[0] = '<a href="#" class="btn btn-primary btn-sm" id="pilih" data-idx="'.$arow->IDXDAFTAR.'" data-idp="'.$arow->IDXPASIEN.'" data-nomr="'.$arow->NOMR.'" 
				data-namapx="'.$arow->namapx.'" data-norawat="'.$arow->NORAWAT.'" data-kelas="'.$arow->KELAS_RAWAT.'"  data-idkamar="'.$arow->KDPOLY.'" data-klinik="'.$arow->namapoly.'" 
				data-iddokter="'.$arow->DPJP.'" data-dokter="'.$dokter.'" data-kdcarabayar="'.$arow->IDCARABAYAR.'" data-carabayar="'.$arow->carabayar.'" data-idkelompok_pasien="'.$arow->IDKELOMPOK_PASIEN.'" data-jenis_layanan="3" data-khash="'.$khash.'">'.$arow->NOMR.'</a>';
				$row[1] = html_decode($arow->namapx).' &nbsp;  <span class="badge bg-primary">'.$arow->JENISKELAMIN.'</span>';
				$row[2] =  dateformatindo($arow->JAMREG,92);
				$row[3] =  dateformatindo($arow->TGLLAHIR,71);
				$row[4] = $arow->ALAMAT;
				$row[5] = $arow->namapoly;
				$row[6] = $dokter;
				$row[7] = $arow->keterangan;
				$row[8] = $arow->carabayar;
				$data[] = $row;
			}
			$output = [
				"draw" => $this->request->getPost('draw'),
				"recordsTotal" => $this->mdt->count_all_kunjungan($tbl, $addwhere),
				"recordsFiltered" => $this->mdt->count_filtered_kunjungan($tbl, $column_search, $column_order, $order, $addwhere),
				"data" => $data
			];
			echo json_encode($output);
		// } 
	}

	public function all_pasien_aktif_ranap() {		
		$output='';
   	$output.='  <form role="form" name="myform2" id="myform2" method="post">
                <div class="row match-height pb-2">
                  <div class="col-lg-3 col-md-3">'.text_('txtnorm', '', '8', '','[NO RM]').'</div>
                  <div class="col-lg-3 col-md-3">'.text_('txtnama', '', '100', '','[Nama Pasien]').'</div>
                  <div class="col-lg-3 col-md-3"> '.$this->simrs->penjamin().'</div>
                  <div class="col-lg-3 col-md-3">'.$this->simrs->get_alldokter().'</div>
                </div>  
                <div class="row match-height pb-2">
									<div class="col-lg-3 col-md-3">
									'.$this->simrs->get_ruang('','').'

									</div>
									
										<div class="col-lg-3 col-md-3">
										'.text_date('txttgl_mrs1','','10','','[Tgl MRS 1]').'
										</div>
                    <div class="col-lg-3 col-md-3">
                    '.text_date('txttgl_mrs2','','10','','[Tgl MRS 2]').'
                    </div>
                    <div class="col-lg-3 col-md-3">
											'.$this->simrs->get_statusmasukranap_multi($fsel='').'
										</div>
								
							</div>
							<div class="row match-height pb-2">
            
									<div class="col-lg-3 col-md-3">
                    	'.text_date('txttgl_krs1','','10','','[Tgl KRS 1]').'
                 	</div>
								  <div class="col-lg-3 col-md-3">
                    	'.text_date('txttgl_krs2','','10','','[Tgl KRS 2]').'
                 	</div>

                  <div class="col-lg-3 col-md-3">
                  <label for="cekbelum" class="font-weight-normal"><input type="checkbox" value="1" name="cekbelum" id="cekbelum" class="text" checked> Belum Keluar</label><br>
                    
                    
                  </div>
                  <div class="col-lg-3 col-md-3">
                  '.$this->simrs->get_statuskeluarranap_multi($fsel='').'
                  </div>
              </div>  
							<div class="row match-height pt-1">
								  <div class="col-lg-3 col-md-3">
                  
                    '.btn_filter_small().'
                  </div>
                  <div class="col-lg-2col-md-2">
									'.btn_custom_small('btnreload','Reload Data','btn-success','<i class="fas fa-sync-alt"></i>').'
									</div>
							 </div>	
            </form>
            <p>&nbsp;</p>   <br>';
		$output.='
	   <table id="datalist2" class="table table-bordered table-hover table-striped" cellspacing="0" width="100%">
        <thead class="bg-gradient-lightblue">
          <tr>
            <th width="6%">NO RM</th>
						<th>Tgl MRS Awal</th>
            <th width="6%">No Rawat</th>
            <th>Nama Pasien</th>
            <th>Alamat</th>
            <th>Tgl Lahir</th>
            <th>DPJP</th>
            <th>Nama Kamar / NoTT</th>
            <th>Cara Bayar / Kelas</th>
            <th>Tgl Masuk Kamar</th>
            <th>Tgl Keluar</th>
                    
          </tr>
        </thead> 
        <tbody>
        </tbody>
        <tfoot class="bg-gradient-lightblue">
          <tr>
            <th width="6%">NO RM</th>
						<th>Tgl MRS Awal</th>
            <th width="6%">No Rawat</th>
            <th>Nama Pasien</th>
            <th>Alamat</th>
            <th>Tgl Lahir</th>
            <th>DPJP</th>
            <th>Nama Kamar / NoTT</th>
            <th>Cara Bayar / Kelas</th>
            <th>Tgl Masuk Kamar</th>
            <th>Tgl Keluar</th>
          </tr>
        </tfoot>           
    </table> 

								<!-- /.box-body -->
									<!-- /.box -->';
			$output.='<link rel="stylesheet" href="'.PLUGIN_URL.'bs-multiselect/css/bootstrap-multiselect.css" type="text/css">
<script type="text/javascript" src="'.PLUGIN_URL.'bs-multiselect/js/bootstrap-multiselect.js"></script>';					
			$output.='<script> $(document).ready(function(){';
			$output.='$(\'#datalist2 tbody\').on(\'click\', \'#pilih\', function () {
			var nomr = $(this).data(\'nomr\');
			$(\'input#txtnomr1\').val(nomr);
			$(\'input#txtida\').val($(this).data(\'ida\'));
			$(\'input#txtidxdaftar\').val($(this).data(\'idx\'));
			$(\'input#txtidxpasien\').val($(this).data(\'idp\'));
			$(\'input#txtjenis_layanan\').val($(this).data(\'jenis_layanan\'));
			$(\'input#txtkelas\').val($(this).data(\'kelas\'));
			$(\'input#txtnorawat\').val($(this).data(\'norawat\'));
			$(\'input#txtkdcarabayar\').val($(this).data(\'kdcarabayar\'));
			$(\'input#txtcara_bayar\').val($(this).data(\'carabayar\'));
			$(\'input#txtidkamar\').val($(this).data(\'idkamar\'));
			$(\'input#txtnama_kamar\').val($(this).data(\'klinik\'));
			$(\'input#txtnamapx\').val($(this).data(\'namapx\'));
			$(\'input#txtid_kelompok_pasien\').val($(this).data(\'idkelompok_pasien\'));
			$(\'input#txtkhash\').val($(this).data(\'khash\'));
			$(\'select#seldokter\').val($(this).data(\'iddokter\')).trigger(\'change\');

			$(\'#myModal\').modal(\'hide\');
		
		});';
			
		$output.='$(\'#selmasuk\').multiselect({
        nonSelectedText: \'[Pilih Cara Masuk]\',
        buttonWidth: 200,
        includeSelectAllOption: true,
        enableCaseInsensitiveFiltering: true,
        enableClickableOptGroups: true,
        filterPlaceholder: \'Cari...\',
        enableFiltering: true,
        maxHeight: 450
    });

    $(\'#selkeluar\').multiselect({
        nonSelectedText: \'[Pilih Cara Keluar]\',
        buttonWidth: 200,
        includeSelectAllOption: true,
        enableCaseInsensitiveFiltering: true,
        enableClickableOptGroups: true,
        filterPlaceholder: \'Cari...\',
        enableFiltering: true,
        maxHeight: 450
    });';

		$output.='	var data = \''.@$masuk1.'\';
        var valArr = data.split(",");
        var i = 0, size = valArr.length;
        for (i; i < size; i++) {
            $(\'#selmasuk\').multiselect(\'select\', valArr[i]);
       }
	   
	var data1 = \''.@$keluar1.'\';
        var valArr = data1.split(",");
        var i = 0, size = valArr.length;
        for (i; i < size; i++) {
            $(\'#selkeluar\').multiselect(\'select\', valArr[i]);
       }
';
		
			$output.='	$(".select2").select2();
   $( "#txttgl_mrs1" ).datepicker({
  changeMonth: true,
  changeYear: true,
  dateFormat: "dd-mm-yy", 
  yearRange: "-1:+0",
  defaultDate: "+1w",
  changeMonth: true,
  numberOfMonths: 1,
  onClose: function( selectedDate ) {
  $( "#txttgl_mrs2" ).datepicker( "option", "minDate", selectedDate );
  }
});
$( "#txttgl_mrs2" ).datepicker({
  changeMonth: true,
  changeYear: true,
  dateFormat: "dd-mm-yy", 
  yearRange: "-1:+0",
  defaultDate: "+1w",
  changeMonth: true,
  numberOfMonths: 1,
  onClose: function( selectedDate ) {
  $( "#txttgl_mrs1" ).datepicker( "option", "maxDate", selectedDate );
  }
});
 
  $( "#txttgl_krs1" ).datepicker({
  changeMonth: true,
  changeYear: true,
  dateFormat: "dd-mm-yy", 
  yearRange: "-1:+0",
  defaultDate: "+1w",
  changeMonth: true,
  numberOfMonths: 1,
  onClose: function( selectedDate ) {
  $( "#txttgl_krs2" ).datepicker( "option", "minDate", selectedDate );
  }
});
$( "#txttgl_krs2" ).datepicker({
  changeMonth: true,
  changeYear: true,
  dateFormat: "dd-mm-yy", 
  yearRange: "-1:+0",
  defaultDate: "+1w",
  changeMonth: true,
  numberOfMonths: 1,
  onClose: function( selectedDate ) {
  $( "#txttgl_krs1" ).datepicker( "option", "maxDate", selectedDate );
  }
});';

	$output.=' var otable = $("#datalist2").DataTable({
            dom: \'<"container-fluid"<"row"<"col"l><"col"B><"col"f>>>rt<"container-fluid"<"row"<"col"i><"col"p>>>\',
            "processing": true,
            "serverSide": true,
            "responsive": true,  
            "autoWidth": false,
            orderCellsTop: "true",
            fixedHeader: "true",
            select: "true",
            buttons: [
            {
                extend: \'collection\',
                text: \'Export\',
                className: \'btn-primary btn-xs\',
                buttons: [\'copyHtml5\', \'excelHtml5\', \'csvHtml5\', \'pdfHtml5\']
            },
            {
                text: \'Select all\',
                className: \'btn btn-xs\',
                action: function() {
                    otable.rows().select();
                }
            },
            {
                text: \'Select none\',
                className: \'btn btn-xs btn-default\',
                action: function() {
                  otable.rows().deselect();
                }
            },
            {
              extend: \'colvis\',
              text : \'ColVis\',
              className: \'btn btn-xs btn-primary\'
            }
            ],
							
            "ajax": {
							  "url": "'.base_url('browse/pasien_getdata_ranap').'",
                "type": "POST",
								"data": function ( data ) {
                    data.norm= $(\'#txtnorm\').val();
                    data.namapx = $(\'#txtnama\').val();
                    data.tglmrs1 = $(\'#txttgl_mrs1\').val();
                    data.tglmrs2 = $(\'#txttgl_mrs2\').val();
                    data.idkamar = $(\'select#selkamar\').val();
                    data.tglkrs1 = $(\'#txttgl_krs1\').val();
                    data.tglkrs2 = $(\'#txttgl_krs2\').val();
                    data.cekbelum = $(\'#cekbelum:checked\').val();
                    data.penjamin = $(\'select#selpenjamin\').val();
                    data.dokter = $(\'#seldokter\').val();
                    data.selmasuk = $(\'#selmasuk\').val();
                    data.selkeluar = $(\'#selkeluar\').val();
                   
                },
                "dataType": "json"
            },
            "order": [[1, "desc"]],
            "lengthMenu": [[15, 30, 50, -1], [15, 30, 50, "All"]],
            "columnDefs": [
            {
                "targets": [0],
                "searchable": true,
                "orderable": true,
                "visible": true
            },  {
                "targets": [1],
                "searchable": true,
                "orderable": true,
                "visible": true
            }],
            "rowCallback": function( row, data, index ) {
               if ( data[10] != "" && data[10]!=\'0000-00-00 00:00:00\' )
                {
                    $(\'td\', row).css(\'background-color\', \'#ecc9c9\');
                }
               
            },
            "initComplete": function(){ 
               $("#datalist2").show(); 
            }
        });
   otable.buttons().container()
        .appendTo( \'#datalist_wrapper .col-sm-6:eq(0)\' );
			$(\'#btn-filter,#btnreload\').on(\'click\',function(){ 
        otable.draw();
      });
	
    var searchWait = 0;
    var searchWaitInterval;
    $(\'.dataTables_filter input\')
    .unbind() 
    .bind(\'input\', function(e){ 
        var item = $(this);
        searchWait = 0;
        if(!searchWaitInterval) searchWaitInterval = setInterval(function(){
            if(searchWait >= 3){
                clearInterval(searchWaitInterval);
                searchWaitInterval = \'\';
                searchTerm = $(item).val();
                otable.search(searchTerm).draw(); 
                searchWait = 0;
            }
            searchWait++;
        },200);

  });
					';

					$output.='$.clearInput = function () {
				$(\'form#myform2\').find(\'input[type=text], input[type=password], input[type=number], input[type=email], textarea\').val(\'\');
		};';
			$output.='$(\'input#reset\').on(\'click\', function(e){
					e.preventDefault();
					$.clearInput();
			});
					';
			$output.='}) </script>';                       
			return $output;
	}

	public function pasien_getdata_ranap() {
		$tbl = "t_admission a";
		$column_order = ['a.TGL_MASUKRS_AWAL','b.NOMR','a.NORAWAT','b.NAMA','a.DOKTERPJ','b.ALAMAT','b.TGLLAHIR','e.NAMA','c.NAMA'];
		$column_search = ['a.TGL_MASUKRS_AWAL','b.NOMR','a.NORAWAT','b.NAMA','a.DOKTERPJ','b.ALAMAT','b.TGLLAHIR','e.NAMA','c.NAMA'];
		$order = ['f.TGL_MASUKRS ' => 'DESC'];
		$addwhere = ['a.STATUSID'=>'1' ];
		//if ($this->input->method(TRUE) == 'POST') {
			$lists = $this->mranap->get_dt_ranap($tbl, $column_search, $column_order, $order, $addwhere);
			$data = [];
			$no = $this->request->getPost("start");
			foreach ($lists as $arow) {
				$no++;
				$row = [];
				//$isbaru = ($arow->kunjungan=='Lama')?'0':'1';
				
				
				if (trim($arow->DOKTERPJ)!='') {
					$nama_dokter = $this->simrs->get_nama_karyawan($arow->DOKTERPJ);
				} else {
					$nama_dokter = '';
				}

				if($arow->IDKECAMATAN!='') {
					$qkec = $this->mapp->qkecamatan($arow->IDKECAMATAN);
					if ($qkec->getNumRows() > 0) {
						$rkec = $qkec->getResultArray();
						$namakecamatan = 'Kec. '.@$rkec[0]['NAMAKECAMATAN'];
					} else {
						$namakecamatan = '';
					}
				}       
				
				
				if  ($arow->IS_TITIPAN==1) {
					$titipan = '<span class="badge bg-success">Titipan</span>';
				} else {
					$titipan = '';
				}

				$khash = enc_dec(1,date('ymdHi').$arow->IDXDAFTAR.'2'.$arow->DOKTERPJ.session()->get('idp'));
				$khash = str_replace('+','',$khash);
				//$kunjungan_color = ($arow->kunjungan=='Lama')?'bg-secondary':'bg-success';
				$row[0] = '<a href="#" class="btn btn-primary btn-sm" id="pilih" data-ida="'.$arow->ID_ADMISSION.'" data-idx="'.$arow->IDXDAFTAR.'" data-idp="'.$arow->IDXPASIEN.'" data-nomr="'.$arow->NOMR.'" 
				data-namapx="'.$arow->namapasien.'" data-norawat="'.$arow->NORAWAT.'" data-kelas="'.$arow->KELAS_RAWAT.'"  data-idkamar="'.$arow->IDRUANG.'" data-klinik="'.$arow->namakamar.'" 
				data-nott="'.$arow->NOTT.'" data-iddokter="'.$arow->DOKTERPJ.'" data-dokter="'.$nama_dokter.'" data-kdcarabayar="'.$arow->KDCARABAYAR.'" data-carabayar="'.$arow->carabayar.'" data-idkelompok_pasien="'.@$arow->IDKELOMPOK_PASIEN.'" data-jenis_layanan="4" data-khash="'.$khash.'">'.$arow->NOMR.'</a>';
				$row[1] = dateformatindo($arow->TGL_MASUKRS_AWAL,92);
				$row[2] = $arow->NORAWAT;
				$row[3] =  $arow->TITLE.' '.html_decode($arow->namapasien).' &nbsp;  <span class="badge bg-primary">'.$arow->JENISKELAMIN.'</span><br>'.$titipan;
				$row[4] =  $arow->ALAMAT.' '.$namakecamatan ;
				$row[5] =  dateformatindo($arow->TGLLAHIR,71);
				$row[6] =  $nama_dokter ;
				$row[7] = $arow->namakamar.' / '.$arow->NOTT;
				$row[8] = $arow->carabayar.' / '.$arow->kelas_asal;
				$row[9] = dateformatindo($arow->TGL_MASUKRS,92);
				$row[10] = date_empty_1970($arow->TGL_KELUARRS);
				$data[] = $row;
			}
			$output = [
				"draw" => $this->request->getPost('draw'),
				"recordsTotal" => $this->mranap->count_all_ranap($tbl, $addwhere),
				"recordsFiltered" => $this->mranap->count_filtered_ranap($tbl, $column_search, $column_order, $order, $addwhere),
				"data" => $data
			];
			echo json_encode($output);
		//}
	}

  public function kamar() {
    $output=''; 
			$qruang = $this->mapp->qkamarkelas(0); 
		$output.=' 
		<div class="table-responsive">
		<table id="tbldata" class="table table-bordered table-striped" cellspacing="0" width="98%" align="center">
		<thead class="bg-gradient-lightblue">
			<tr>
			<th width="3%">NO </th>
			<th width="19%">Nama</th>
			<th width="5%">Kelas</th>
			<th width="10%">Ket Ruang</th>
			<th width="10%">Tarif</th>
			<th>Jumlah Tempat Tidur</th>

			</tr>
				
		</thead> 
		<tbody>';

		$i=1;
		foreach ($qruang->getResultArray() as $row) {
			$kelas = $this->mapp->get_kelas($row['KELAS']);
			$kode_tarif = $row['KODETARIF'];

		$harga = $this->simrs->get_tarif_nominal($kode_tarif,'');

		$output.='<tr>
			<td width="3%">'.$i.'</td>
			<td width="19%">'.$row['NAMA'].'</td>
			<td width="5%">'.$kelas.'</td>
			<td width="10%">'.$row['KETERANGAN'].'</td>
			<td width="10%">Rp.  '.numformat($harga,0,'').'</td>
			<td> ';
		$idruang=$row['ID'];
		$namarg=$row['NAMA'];
		$detail="Select IDXRUANG,NOTT from m_ruang_tempat_tidur where IDXRUANG='".$idruang."' and STATUSID=1 order by LENGTH(NOTT),NOTT";
		$result=$this->db->query($detail);
		foreach($result->getResultArray() as $brs)
		{
		$hasilseleksi=$this->mranap->cek_isi_nott($idruang,$brs['NOTT']);
		$jumlahseleksi=$hasilseleksi->getNumRows();
		if ($jumlahseleksi>0)
		{
			$rpx = $hasilseleksi->getResultArray();
			$nama_px = $rpx[0]['TITLE'].''.html_decode($rpx[0]['namapx']);
			$output.='<input  data-toggle="tooltip" data-placement="top" data-original-title="'.$nama_px.'" class="btn btn-danger btn-sm mb-2" type="button" name="button" id="button" value="'.$brs['NOTT'].'" title="Sudah Terisi"> &nbsp;';
		}
		else
		{  

		$output.='<input style="margin-bottom:2px;" class="btn btn-success btn-sm mb-2" type="button" name="button" id="pilih"  value="'.$brs['NOTT'].'" kode="'.$brs['NOTT'].'" idruang="'.$idruang.'" nmruang="'.$namarg.'" kodetarif="'.$kode_tarif.'" kelasrawat="'.$row['KELAS'].'" title="Masih Kosong"> &nbsp;';

		}

		}
		$output.='</td>    
							
			</tr>';
			$i++; }  
		$output.='</tbody>

		<tfoot class="bg-gradient-lightblue">
			<tr>
				<th width="3%">NO </th>
			<th width="19%">Nama</th>
			<th width="5%">Kelas</th>
			<th width="10%">Ket Ruang</th>
			
			<th width="10%">Tarif</th>
			<th>Jumlah Tempat Tidur</th>    
							
					</tr>
		</tfoot>           
		</table>                                               
		<p>&nbsp;</p>

							</div><!-- /.box-body -->
							<!-- /.box -->';
							
	 $output.='<script type="text/javascript"> $(document).ready(function(){';
      $output.=' $(\'input#pilih\').click(function() {
      var nott = $(this).attr(\'kode\');
    var namaruang = $(this).attr(\'nmruang\');
    var idruang = $(this).attr(\'idruang\');
    var kodetarif = $(this).attr(\'kodetarif\');
    var kelasrawat = $(this).attr(\'kelasrawat\');
    
      $(\'input#txtruang\').val(namaruang);
    $(\'input#txtnott\').val(nott);
    $(\'input#txtidruang\').val(idruang);
    $(\'input#txtkodetarif\').val(kodetarif);
      $(\'select#txtkelas_perawatan\').val(kelasrawat);
      $(\'#myModal\').modal(\'hide\');
      $(\'input#txtruang\').focus();
    });
        
        $(\'#tbldata\').DataTable();';
      $output.='}) </script>';                                  
		echo $output;

	}


	public function kamar_mutasi() {
    $output='';  
			$qruang = $this->mapp->qkamarkelas(0); 
		$output.=' 
		<div class="table-responsive">
		<table id="tbldata" class="table table-bordered table-striped" cellspacing="0" width="98%" align="center">
		<thead class="bg-gradient-lightblue">
			<tr>
			<th width="3%">NO </th>
			<th width="19%">Nama</th>
			<th width="5%">Kelas</th>
			<th width="10%">Ket Ruang</th>
			<th width="10%">Tarif</th>
			<th>Jumlah Tempat Tidur</th>

			</tr>
				
		</thead> 
		<tbody>';

		$i=1;
		foreach ($qruang->getResultArray() as $row) {
			$kelas = $this->mapp->get_kelas($row['KELAS']);
			$kode_tarif = $row['KODETARIF'];

		$harga = $this->simrs->get_tarif_nominal($kode_tarif,'');

		$output.='<tr>
				<td width="3%">'.$i.'</td>
			<td width="19%">'.$row['NAMA'].'</td>
			<td width="5%">'.$kelas.'</td>
			<td width="10%">'.$row['KETERANGAN'].'</td>
			<td width="10%">Rp.  '.numformat($harga,0,'').'</td>
			<td> ';
		$idruang=$row['ID'];
		$namarg=$row['NAMA'];
		$detail="Select IDXRUANG,NOTT from m_ruang_tempat_tidur where IDXRUANG='".$idruang."' and STATUSID=1 order by LENGTH(NOTT),NOTT";
		$result=$this->db->query($detail);
		foreach($result->getResultArray() as $brs)
		{
		$hasilseleksi=$this->mranap->cek_isi_nott($idruang,$brs['NOTT']);
		$jumlahseleksi=$hasilseleksi->getNumRows();
		if ($jumlahseleksi>0)
		{
			$rpx = $hasilseleksi->getResultArray();
			$nama_px = $rpx[0]['TITLE'].' '.html_decode($rpx[0]['namapx']);
		$output.='<input  data-toggle="tooltip" data-placement="top" data-original-title="'.$nama_px.'" class="btn btn-danger btn-sm mb-2" type="button" name="button" id="button" value="'.$brs['NOTT'].'" title="Sudah Terisi"> &nbsp;';
		}
		else
		{  

		$output.='<input style="margin-bottom:2px;" class="btn btn-success btn-sm mb-2" type="button" name="button" id="pilih"  value="'.$brs['NOTT'].'" kode="'.$brs['NOTT'].'" idruang="'.$idruang.'" nmruang="'.$namarg.'" kodetarif="'.$kode_tarif.'" kelasrawat="'.$row['KELAS'].'" title="Masih Kosong"> &nbsp;';

		}

		}
		$output.='</td>    
							
			</tr>';
			$i++; }  
		$output.='</tbody>

		<tfoot class="bg-gradient-lightblue">
			<tr>
				<th width="3%">NO </th>
			<th width="19%">Nama</th>
			<th width="5%">Kelas</th>
			<th width="10%">Ket Ruang</th>
			
			<th width="10%">Tarif</th>
			<th>Jumlah Tempat Tidur</th>    
							
					</tr>
		</tfoot>           
		</table>                                               
		<p>&nbsp;</p>

							</div><!-- /.box-body -->
							<!-- /.box -->';
							
	$output.='<script> $(document).ready(function(){';
    $output.=' $(\'input#pilih\').on(\'click\',function() {
    var nott = $(this).attr(\'kode\');
		var namaruang = $(this).attr(\'nmruang\');
		var idruang = $(this).attr(\'idruang\');
		var kodetarif = $(this).attr(\'kodetarif\');
		var kelasrawat = $(this).attr(\'kelasrawat\');
  
		$(\'input#txtruang1\').val(namaruang);
		$(\'input#txtnott1\').val(nott);
		$(\'input#txtidruang1\').val(idruang);
		$(\'input#txtkodetarif1\').val(kodetarif);
		$(\'select#txtkelas_perawatan1\').val(kelasrawat);
		$(\'#myModal\').modal(\'hide\');
		$(\'input#txtcatatan\').focus();
  });
      
    $(\'#tbldata\').DataTable();';
		$output.='}) </script>';                       
		echo $output;

	}

  public function telaah_eresep() {
		$data = array();
		$data['content_title'] ='Form Skrining & Telaah E-Resep';
		$data['add_js'] = '';
		return view($this->fview.'telaah_eresep_view', $data);
	}

	public function save_telaah_resep() {
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		if ($this->request->getPost('save')) {
			include APPPATH."Views/browse/inc.post_telaah_resep.php";
			session()->setFlashdata('message', 'Simpan Data Sukses');
			return redirect()->to(base_url('browse/telaah_eresep?idx='.$this->request->getPost('txtidxdaftar').'&idp='.$this->request->getPost('txtidxpasien').'&khash='.$this->request->getPost('txtkhash').'&s='.$this->request->getPost('txtjenis_layanan').''));
		}	
	}

} //e: class