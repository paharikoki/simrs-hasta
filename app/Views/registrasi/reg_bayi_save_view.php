<?php
use App\Models\Mapp;
use App\Models\Mreg;
use App\Libraries\Lsimrs;
$this->request = \Config\Services::request();
$this->db = db_connect();
$this->mapp = new Mapp();
$this->mreg = new Mreg();
$this->simrs = new Lsimrs();
?>
<?= $this->extend('tpl/main_popup') ?>
<?= $this->section('content') ?>
<section class="content">
  <div class="card card-outline card-info">
    <div class="card-header">
      <h3 class="card-title">Pendaftaran Bayi Baru Lahir</h3>

      <?=card_element()?>
    </div>
    <div class="card-body">
	<?php   
		if ($this->request->getPost('save') && session()->get('register_nomr')==''):    
			$fpost = $this->request->getPost();
			$_error_msg = $jenis_jaminan = "";
			$status_pasien = @$fpost['selstatus_pasien'];
			$dokter= @$fpost['seldokter']; $total_billing = 0;
			$ketemu=0;  
			$kdpoly = 0;
			$jenis_kasus = @$fpost['seljenis_kasus'];
			$nama_pasien = trim(esc(@$fpost['txtnama']));
			$idpasien_ibu = trim(@$fpost['txtidpasien_ibu']);
			$tgl_lahir = date_saveto_db(@$fpost['txttgl_lahir'],1); 
			// $tgl_lahir_pj = date_saveto_db(@$fpost['txttgl_lahir_pj'],1); 
			$jenis_penjamin = @$fpost['selpenjamin'];
			// $kelompok_pasien = ($jenis_penjamin==2)?'2':'1';
			if ($jenis_penjamin==2) {
				$kelompok_pasien = 2;
			} else if ($jenis_penjamin==7) {
				$kelompok_pasien = 3;
			} else {
				$kelompok_pasien = 1;
			}
			$tgl_reg = date_saveto_db($fpost['txttgl_kunjungan'],1);
			$start_daftar = date_saveto_db($fpost['start_daftar']);
			if (@$fpost['selrujukan']!==1) {
				$kdrujuk = @$fpost['selrujukan'];
			} else {
				$kdrujuk =  @$fpost['selrujukan'];
			}
			
		  $transportasi = hand_radio_with_text(@$fpost['seltransportasi'],trim(@$fpost['txttransportasi']),6);
			$jenis_layanan = 3;
			//echo $kelompok_pasien; echo $kdpoly;
			$this->db->transBegin();
			try{

			if($status_pasien==1){
				$ketemu=0;
				$qmax = $this->mreg->pasien_max_nomr();
				$rmax = $qmax->getResult('array');
				$nomr = $rmax[0]['maxid']+1;
				$nomr = digitnorm($nomr);
			} else {
				$ketemu=1;
				$nomr = trim(@$fpost['txtnomr']);
			}
		
			$data_pasien = array('NOMR'=>@$nomr,
			'TITLE'=>trim(@$fpost['seltitle']),
			'NAMA'=>$nama_pasien,
			'TEMPAT'=>trim(@$fpost['txttempat_lahir']),
			'TGLLAHIR'=>$tgl_lahir,
			'JENISKELAMIN'=>trim(@$fpost['selgender']),
			'ALAMAT'=>trim(@$fpost['txtalamat']),
			'ALAMAT_KTP'=>trim(@$fpost['txtalamat_ktp']),											
			'NOKTP'=>trim(@$fpost['txtnik']),											
			'IDKELURAHAN'=>trim(@$fpost['selkelurahan']),
			'IDKECAMATAN'=>trim(@$fpost['selkecamatan']),
			'IDKOTA'=>trim(@$fpost['selkota']),
			'IDPROVINSI'=>trim(@$fpost['selprovinsi']),
			'NOHP'=>trim(@$fpost['txtno_hp']),
			'NOTELP'=>trim(@$fpost['txtno_telp']),
			'STATUS_KAWIN'=>trim(@$fpost['selstatus_kawin']),
			'ISTRISUAMI'=>trim(@$fpost['txtnama_pasangan']),											
			'AGAMA'=>trim(@$fpost['selagama']),
			'PENDIDIKAN'=>trim(@$fpost['selpendidikan']),											
			'PEKERJAAN'=>trim(@$fpost['selpekerjaan']),
			'IDCARABAYAR'=>$jenis_penjamin,
			'WARGA_NEGARA'=>trim(@$fpost['selwn']),
			'ASAL_WNA'=>trim(@$fpost['txtnegara']),											
			'PJ_NAMA'=>trim(esc(@$fpost['txtnama_pj'])),
			'PJ_HUBUNGAN'=>trim(@$fpost['selhubungan_pj']),
			'PJ_ALAMAT'=>trim(@$fpost['txtalamat_pj']),
			'PJ_PHONE'=>trim(@$fpost['txthp_pj']),
			'PASIEN_IS_PJ'=>'0',
			'NAMA_AYAH'=>trim(@$fpost['txtayah']),
			'NAMA_IBU'=>trim(@$fpost['txtibu']),
			'ALAMAT_ORTU'=>'',
			'PEKERJAAN_ORTU'=>trim(@$fpost['selpekerjaan_ortu']),
			'STATUSID'=>1,
			'SUKU_BANGSA'=>trim(@$fpost['selsuku']),
			'BAHASA'=>trim(@$fpost['selbahasa']),
			'CACAT_FISIK'=>trim(@$fpost['selcacat']),
			'ID_KELOMPOK_PASIEN'=>@$kelompok_pasien,
			'NO_KARTU'=>trim(@$fpost['txtno_peserta'])
			
			);

			
			
			if($ketemu==1) {
				// s: update data induk pasien 
				$data_pasien += array('MOD_DATE'=>datenow(),
				'MOD_BY'=>session()->get('idp')
				);
				$builder = $this->db->table('m_pasien');
				$builder->where('ID', $idpasien);
				// print_r($data_pasien);
				// exit();
				$builder->update($data_pasien);
				
			} else {
				// s: insert new data induk pasien 
				$data_pasien += array('TGLDAFTAR'=>$tgl_reg,
				'CREATED_DATE' => datenow(),
				'CREATED_BY'=>session()->get('idp')
				);
				// print_r($data_pasien);
				// exit();
				$builder = $this->db->table('m_pasien');
				$builder->insert($data_pasien);
				
				$qmax_idpasien = $this->db->query("select max(ID) as maxid_pasien from m_pasien order by ID desc limit 1");
				$rmax_idpasien = $qmax_idpasien->getResult('array');
				$idpasien =$rmax_idpasien[0]['maxid_pasien'];
			}

			$norawat = $this->simrs->getLastNORAWAT();

			// s: insert data kunjungan daftar 
			$data_daftar = ['IDXPASIEN'=>$idpasien,'NOMR'=>$nomr,
			'TGLREG'=>$tgl_reg,
			'UMUR'=>trim(@$fpost['txtumur']),
			'SHIFT'=>'1',
			'NORAWAT'=>$norawat,
			'PASIENBARU'=>$status_pasien,
			'KDPOLY'=>$kdpoly,
			'KDDOKTER'=>$dokter,
			'BATAL'=>0,													 
			'TRANSPORTASI_DATANG'=>@$transportasi,
			'KASUS_POLISI'=>@$fpost['selkasus_polisi'],
			'KLL'=>@$fpost['selkll'],
			'CATATAN'=>trim(@$fpost['txtcatatan']),
			'IDCARABAYAR'=>$jenis_penjamin,
			'NOKARTU'=>trim(@$fpost['txtnokartu']),
			'COB'=>@$fpost['selcob'],
			'COB_CARABAYAR_1'=>@$fpost['selcob_penjamin_1'],
			'COB_NOKARTU_1'=>@$fpost['txtcob_no_peserta_1'],
			'KDRUJUK'=>@$kdrujuk,
			'NO_KONTROL'=>@$fpost['txtno_kontrol'],
			'NORUJUK'=>@$fpost['txtnorujukan'],
			'TGLRUJUK'=>date_saveto_db(@$fpost['txttgl_rujukan'],1),
			'KODE_PPK_RUJUK'=>trim(@$fpost['txtkode_ppk']),
			'NAMA_PPK_RUJUK'=>trim(@$fpost['txtnama_ppk_perujuk']),
			'ICD_AWAL'=>trim(@$fpost['txtdiag_awal']),
			'KETERANGAN_RUJUK'=>trim(@$fpost['txtketerangan_rujukan']),
			'BAYI_LAHIR'=>1,
			'BAYI_LAHIR_JAM'=>trim(@$fpost['txtjam_lahir']),
			'BAYI_IBU_NORM'=>trim(@$fpost['txtnomr_ibu']),
			'BAYI_DARI'=>trim(@$fpost['txtidpasien_ibu']),
			'PASIEN_IS_PJ'=>0,													 
			'PJ_NAMA'=>trim(@$fpost['txtnama_pj']),
			'PJ_HUBUNGAN'=>trim(@$fpost['selhubungan_pj']),
			'PJ_ALAMAT'=>trim(@$fpost['txtalamat_pj']),
			'PJ_PHONE'=>trim(@$fpost['txtthp_pj']),
			'KELAS_RAWAT'=>@$fpost['selkelas_rawat'],
			'JNS_RAWAT'=>$jenis_layanan,
			'IDKELOMPOK_PASIEN'=>@$kelompok_pasien,
			'KELOMPOK_PESERTA'=>trim(@$fpost['txtkelompok_peserta']),
			'PASIEN_RB'=>trim(@$fpost['txtprb']),
			'KUNJUNGAN_JKN'=>trim(@$fpost['selkunjungan']),
			'PROCEDURE_JKN'=>trim(@$fpost['selprocedure']),
			'ASESMEN_JKN'=>trim(@$fpost['selasesmen']),
			'KATARAK_JKN'=>@$fpost['selkatarak'],
			'TGL_KONTROL_JKN'=>date_saveto_db(@$fpost['txttgl_kontrol'],1),
			'CREATED_BY'=>session()->get('idp')
			];

			$builder = $this->db->table('t_pendaftaran');		
			$data_daftar += ['JAMREG'=>datenow(),'CREATED_DATE' => datenow()];									 
			// print_r($data_daftar);
			// exit();
			$builder->insert($data_daftar);
				
			// s: insert data pendaftaran iso  
			$sql_last_daftar = $this->mreg->daftar_max_id3($idpasien);
			$data_last_daftar=$sql_last_daftar->getResultArray();
			
			$id_daftar = $data_last_daftar[0]['IDXDAFTAR'];
			$nomr_last = $data_last_daftar[0]['NOMR'];
	
			$data_daftar_iso = array('IDXDAFTAR' => $id_daftar, 'IDXPASIEN'=>$idpasien,'START_DAFTAR' => $start_daftar,'KDPOLY'=>$kdpoly);
			$builder = $this->db->table('t_pendaftaran_iso');		
			$data_daftar_iso += array('STOP_DAFTAR'=>datenow());											 
			
			//print_r($data_daftar_iso);
			//exit();
			$builder->insert($data_daftar_iso);
	
			include APPPATH.'Views/registrasi/forms/inc.post_daftar_ranap_bayi.php';
				
			$this->db->transCommit();
			} catch(\Exception $e){
				$this->db->transRollback();
				return $e->getMessage();
			}

			// $array_items1 = array('SPOLY' => $jenis_poly, 'SIDDAFTAR' => $id_daftar, 'SIDPASIEN' => $last_idxpasien);
			// $this->session->set_userdata($array_items1);

			$array_items = array('register_nomr' => $nomr, 'register_norawat' => $norawat, 'register_nama' => $nama_pasien,'SIDDAFTAR' => $id_daftar, 'SIDPASIEN' => $idpasien,'PENJAMIN'=>$jenis_penjamin);
			session()->set($array_items); 
		endif; 	
	?>	
	<div class="row text-center">
		<div class="col-sm-12 col-12">
			<div class="alert alert-success pb-2">
				<strong>Data Telah di Simpan.</strong></div>
				<h4>NOMR</h4>
				<h2><?php echo session()->get('register_nomr'); ?></h2>
				<h4>NAMA PASIEN</h4>
				<h2><strong><?php echo session()->get('register_nama'); ?></strong></h2>
				<h4>NO RAWAT</h4>
				<h2><strong><?php echo session()->get('register_norawat'); ?></strong></h2>
				<input type="button" name="back" class="btn btn-default btn-sm" onclick="javascript:window.location='<?=base_url('registrasi/pendaftaran_bayi_lahir')?>'" value="OK" style="cursor:pointer;"/>
				&nbsp;&nbsp;
				<input type="button" name="back" class="btn btn-default btn-sm" onclick="javascript:cetakkartu()" value="Cetak Kartu" style="cursor:pointer;"/>
				&nbsp;&nbsp;
				<?=btn_custom_small('btn_cetakdaftar','Cetak Bukti Daftar','btn btn-default btn-sm','<i class="fa fa-print"></i>')?>
					&nbsp;&nbsp;
				<?=btn_custom_small('btn_cetakdaftar_80','Cetak Bukti Daftar (80x80)','btn btn-default btn-sm','<i class="fa fa-print"></i>')?>
					&nbsp;&nbsp;
				<?=btn_custom_small('btn_cetakstiker_pasien','Cetak Stiker Pasien','btn btn-default btn-sm','<i class="fa fa-print"></i>')?>
					&nbsp;&nbsp;	
				<?=btn_custom_small('btn_general_consent','General Consent','btn btn-default btn-sm','<i class="fa fa-print"></i>')?> 
				<!-- <?=btn_custom_small('btn_hak_pasien','Hak & Kewajiban Pasien','btn btn-default btn-sm','<i class="fa fa-print"></i>')?> -->
			<div class="pt-2"><?=btn_custom_small('btn_foto','Ambil Foto & TTD','btn btn-info btn-sm','<i class="fa fa-camera"></i>')?> 
			<?php
			if (@session()->get('PENJAMIN')==2){
				echo btn_custom_small('btn_sep','Buat SEP','btn btn-info btn-sm','<i class="fas fa-id-card"></i>');
			}
		
			?>
			</div>	
					<div class="row"> 
						<div class="col-6">
								Photo Pasien :
								<div id="dsp_photo_pasien"><?=$this->simrs->dsp_photo_pasien(session()->get('SIDPASIEN'))?></div>
						</div>
						<div class="col-6">
							TTD Pasien :
							<div id="dsp_ttd_pasien"><?=$this->simrs->dsp_ttd_pasien(session()->get('SIDPASIEN'))?></div>
						</div>
					</div>

			</div>
			</div>
		</div>
	</div>
 
  </div>
</section>
<?= $this->endSection() ?>
<?= $this->section('add_script') ?>
<script>
function cetakkartu(){
popUp("<?=base_url()?>cetak/kartupasien?idp=<?php echo session()->get('SIDPASIEN'); ?>");
}
  $(document).ready(function(){
	$('#btn_cetakdaftar').on('click',function(){
      popUp("<?php echo base_url().'cetak/'.'print_status_daftar?idx='.session()->get('SIDDAFTAR').'&idp='.session()->get('SIDPASIEN').'&print=ok';?>");
    });

	$('#btn_cetakdaftar_80').on('click',function(){
		popUp("<?php echo base_url().'cetak/'.'print_status_daftar_80?idx='.session()->get('SIDDAFTAR').'&idp='.session()->get('SIDPASIEN').'&print=ok';?>");
	});

	$('#btn_cetakstiker_pasien').on('click',function(){
		popUp("<?php echo base_url().'cetak/'.'print_stiker_pasien?idx='.session()->get('SIDDAFTAR').'&idp='.session()->get('SIDPASIEN').'&print=ok';?>");
	});
	
	
	$('#btn_general_consent').on('click',function(){
			popUp("<?php echo base_url().'cetak/'.'general_consent?idx='.session()->get('SIDDAFTAR').'&idp='.session()->get('SIDPASIEN').'&print=ok';?>");
    });

	$('#btn_sep').on('click',function(){
		popUp("<?php echo base_url().'registrasi/'.'buat_sep_ranap?idx='.session()->get('SIDDAFTAR').'&idp='.session()->get('SIDPASIEN').'&print=ok';?>");
    });

	$("#btn_foto").on('click',function(){  
    open_modal('Upload Foto & TTD Pasien','<?=base_url()?>browse/cam_pasien?id=<?=session()->get('SIDPASIEN')?>','<img src="<?=IMG_URL?>ajax-loader1.gif">');

  });

  }); //e : doc ready  
</script>
<?= $this->endSection() ?>