<?php
use App\Models\Mapp;
use App\Models\Mreg;
use App\Libraries\Lsimrs;
use App\Libraries\Lbridgeantrean;
use App\Libraries\Lantrian;
$this->request = \Config\Services::request();
$this->db = db_connect();
$this->dbantrian = db_connect('dbantrian');
$this->mapp = new Mapp();
$this->mreg = new Mreg();
$this->simrs = new Lsimrs();
$this->lantrian = new Lantrian();
$this->antrean = new Lbridgeantrean();
?>
<?= $this->extend('tpl/main_popup') ?>
<?= $this->section('content') ?>
<section class="content">
  <div class="card card-outline card-info">
    <div class="card-header">
      <h3 class="card-title">Pendaftaran Pasien</h3>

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
			$kdpoly = @$fpost['selklinik'];
			$jenis_kasus = @$fpost['seljenis_kasus'];
			$nama_pasien = trim(esc(@$fpost['txtnama']));
			$idpasien = trim(@$fpost['txtID']);
			$tgl_lahir = date_saveto_db(@$fpost['txttgl_lahir'],1); 
			// $tgl_lahir_pj = date_saveto_db(@$fpost['txttgl_lahir_pj'],1); 
			$jenis_penjamin = @$fpost['selpenjamin'];
			// $kelompok_pasien = ($jenis_penjamin==2)?'2':'1';
			if ($jenis_penjamin==2) {
				$kelompok_pasien = 2;
				$status_bayar = 'LUNAS';
				$is_lunas = 1;
				$selesai = datenow();
			} else if ($jenis_penjamin==7) {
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
			'ISTRISUAMI'=>trim(esc(@$fpost['txtnama_pasangan'])),											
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
			// 'PJ_PHONE_1'=>trim(@$fpost['txttelp_pj']),
			// 'PJ_JENIS_KELAMIN'=>@$fpost['selgender_pj'],
			// 'PJ_TGL_LAHIR'=>@$tgl_lahir_pj,
			// 'PJ_PEKERJAAN'=>trim(@$fpost['selpekerjaan_pj']),
			'PASIEN_IS_PJ'=>trim(@$fpost['pasien_is_pj']),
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
			'NOKARTU'=>trim(@$fpost['txtno_peserta']),
			'COB'=>@$fpost['selcob'],
			'COB_CARABAYAR_1'=>@$fpost['selcob_penjamin_1'],
			'COB_NOKARTU_1'=>@$fpost['txtcob_no_peserta_1'],
			'KDRUJUK'=>@$kdrujuk,
			'NO_KONTROL'=>@$fpost['txtno_kontrol'],
			'NORUJUK'=>@$fpost['txtno_rujukan'],
			'TGLRUJUK'=>date_saveto_db(@$fpost['txttgl_rujukan'],1),
			'KODE_PPK_RUJUK'=>trim(@$fpost['txtkode_ppk']),
			'NAMA_PPK_RUJUK'=>trim(@$fpost['txtnama_ppk_perujuk']),
			'ICD_AWAL'=> ($kdpoly=='14'?trim(@$fpost['txtdiag_awal_1']):trim(@$fpost['txtdiag_awal'])),
			'KETERANGAN_RUJUK'=>trim(@$fpost['txtketerangan_rujukan']),
			// 'BAYI_LAHIR'=>$selbayi_lahir,
			// 'BAYI_LAHIR_JAM'=>trim(@$fpost['txtbayi_lahir_jam']),
			// 'BAYI_IBU_NORM'=>trim(@$fpost['txtbayi_ibu_norm']),
			// 'BAYI_DARI'=>trim(@$fpost['txtidxpasien_ibu']),
			'PASIEN_IS_PJ'=>trim(@$fpost['pasien_is_pj']),													 
			'PJ_NAMA'=>trim(@$fpost['txtnama_pj']),
			'PJ_HUBUNGAN'=>trim(@$fpost['selhubungan_pj']),
			'PJ_ALAMAT'=>trim(@$fpost['txtalamat_pj']),
			'PJ_PHONE'=>trim(@$fpost['txtthp_pj']),
			// 'PJ_PHONE_1'=>trim(@$fpost['txttelp_pj']),													 
			// 'PJ_JENIS_KELAMIN'=>@$fpost['selgender_pj'],
			// 'PJ_TGL_LAHIR'=>$tgl_lahir_pj,
			// 'PJ_PEKERJAAN'=>trim(@$fpost['selpekerjaan_pj']),
			'KELAS_RAWAT'=>5,
			'JNS_RAWAT'=>$jenis_layanan,
			'IDKELOMPOK_PASIEN'=>@$kelompok_pasien,
			'NO_ANTREAN'=>trim(@$fpost['txt_noantrian']),
			'JAM_AMBIL'=>date_saveto_db(trim(@$fpost['txt_ambilantrian'])),
			'JAM_PANGGIL'=>date_saveto_db(trim(@$fpost['txt_panggilantrian'])),
			'SELISIH_PANGGIL'=>trim(@$fpost['txt_selisihantrian']),
			'ISRESERVASI'=>@$fpost['regonline'],
			'ID_ANTREAN'=>trim(@$fpost['txt_idantrian']),
			'ID_RESERVASI'=>trim(@$fpost['txt_idreservasi']),
			'JENIS_RESERVASI'=>trim(@$fpost['seljenis_reservasi']),
			'KODE_RESERVASI'=>trim(@$fpost['txt_noreservasi']),
			'JENIS_KLL'=>@$fpost['sellakalantas'],
			'TGL_KLL'=>date_saveto_db(@$fpost['txttgl_laka'],1),
			'NOLP_KLL'=>trim(@$fpost['txtno_lp']),
			'KETERANGAN_KLL'=>trim(@$fpost['txtket_laka']),
			'SUPLESI_KLL'=>trim(@$fpost['selsuplesi']),
			'NOSUPLESI_KLL'=>trim(@$fpost['txtno_suplesi']),
			'IDPROVINSI_KLL'=>trim(@$fpost['selprovinsi_kll']),
			'IDKOTA_KLL'=>trim(@$fpost['selkota_kll']),
			'IDKECAMATAN_KLL'=>trim(@$fpost['selkecamatan_kll']),
			'KELOMPOK_PESERTA'=>trim(@$fpost['txtkelompok_peserta']),
			'PASIEN_RB'=>trim(@$fpost['txtprb']),
			'PASIEN_RB_KET'=>trim(@$fpost['txtprb_ket']),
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
		

		// s: insert billing dan default tarif 
			$qdt = $this->mapp->get_default_tarif($kdpoly,$kelompok_pasien);
			foreach ($qdt->getResultArray() as $rdt) :
				$idtarif = $rdt['ID_TARIF'];
				$tarif = $rdt['TARIF'];
				$idunit = $rdt['ID_UNIT'];
				$idkelompok_tarif = $rdt['ID_KELOMPOK'] ?? '';
				$dokter_konsul = ($idkelompok_tarif=='28')?@$fpost['seldokter']:'';
				$_arrt = explode(',',$idtarif);
				$jumlah = empty($_arrt[0])?0:count($_arrt);
				//echo $jumlah.'<br>';
				for ($i=0;$i<$jumlah;$i++):
					$tarif = @$this->simrs->get_tarif_nominal(@$_arrt[$i],$kelompok_pasien);
				//print_r($rdt);
				//exit();
				$data_bill_detail = ['IDTARIF'=>@$_arrt[$i],
				'NORAWAT'=>$norawat,
				'IDXPASIEN'=>$idpasien,
				'IDXDAFTAR'=>$id_daftar,
				'KDPOLY'=>$kdpoly,
				'SHIFT'=>'1',
				'PETUGAS_INPUT'=>session()->get('idp'),
				'CARABAYAR'=>$jenis_penjamin,
				'UNIT'=>$idunit,
				'QTY'=>1,
				'TARIFRS'=>$tarif,
				'JENIS_LAYANAN'=>$jenis_layanan,
				'STATUS'=>$status_bayar,
				'KDDOKTER'=>$dokter_konsul,
				'TGL_BAYAR'=>curdate(),
				'CREATED_DATE'=>datenow(),
				'CREATED_BY'=>session()->get('idp'),
				'MULAI'=>$start_daftar,
				'SELESAI'=>$selesai
				];
				
				//print_r($data_bill_detail);
				//exit();		
				$b1 = $this->db->table('t_billing_detail');								 
				$b1->insert($data_bill_detail);
			endfor;
			endforeach;	
				
			$qtot_bill = $this->mreg->hitung_billing($idpasien,$norawat);  
			$rtot_bill = $qtot_bill->getResultArray();
			$totaltarif = @$rtot_bill[0]['jumlahbayar'];

			$data_bill  = ['NORAWAT'=>$norawat,
			'IDXPASIEN'=>$idpasien,
			'IDXDAFTAR'=>$id_daftar,
			'TGLBAYAR'=>curdate(),
			'JAMBAYAR'=>curtime(),
			'SHIFT'=>'1',
			'TOTTARIFRS'=>$totaltarif,
			'CARABAYAR'=>$jenis_penjamin,
			'UNIT'=>@$idunit,
			'STATUS'=>$status_bayar,
			'LUNAS'=>$is_lunas,
			'CREATED_DATE'=>datenow(),
			'CREATED_BY'=>session()->get('idp')
			];

			// print_r($data_bill);
			// 	exit();				
			$build1 = $this->db->table('t_billing');	
			$build1->insert($data_bill);
			
			if ($kdpoly!='14') {
				
			/*update ke tabel antrian_register */
			$data_antri1 = ['CARA_BAYAR'=>$jenis_penjamin, 'TASK_ID'=>3];
			//print_r($data_antri1);
			//exit();	
			$ant1 = $this->dbantrian->table('antrian_register');
			$ant1->where('ID',$fpost['txt_idantrian']);
			$ant1->update($data_antri1);


			$data_antri2 = ['IDXDAFTAR'=>@$id_daftar,
			'ID_ANTRIAN'=>trim(@$fpost['txt_idantrian']),
			'ID_TASK'=>3,
			'JAM_UPDATED'=>datenow(),
			'CREATED_BY'=>session()->get('idp')];
			$ant2 = $this->dbantrian->table('log_task');
			//print_r($data_antri2);
			//exit();
			$ant2->insert($data_antri2);
		
			$data_antri3 = ['STATUS'=>'siap','JAM_MULAI'=>datenow()];
			$ant3 = $this->dbantrian->table('antrian_klinik');
			$ant3->where('IDREG_ANTRIAN',trim(@$fpost['txt_idantrian']));
			//print_r($data_antri3);
			// exit();
			$ant3->update($data_antri3);
			}
			
			// $this->antrean->updateWaktuAntrean(
      //   $kodeBook = '',
      //   $taskId = '3',
      //   $dateTime = datenow(), // date(Y-m-d H:i:s)
      //   $jenisResep = 'Tdak Ada'); // "Tidak ada/Racikan/Non racikan"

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
				<input type="button" name="back" class="btn btn-default btn-sm" onclick="javascript:window.location='<?=base_url('registrasi/pendaftaranrajal')?>'" value="OK Finish" style="cursor:pointer;"/>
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
				//echo btn_custom_small('btn_antrean','Update Antrean BPJS','btn btn-info btn-sm','<i class="fas fa-id-card"></i>');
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
		popUp("<?php echo base_url().'registrasi/'.'buat_sep?idx='.session()->get('SIDDAFTAR').'&idp='.session()->get('SIDPASIEN').'&print=ok';?>");
    });

	$("#btn_foto").on('click',function(){  
    open_modal('Upload Foto & TTD Pasien','<?=base_url()?>browse/cam_pasien?id=<?=session()->get('SIDPASIEN')?>','<img src="<?=IMG_URL?>ajax-loader1.gif">');

  });

	// sediakan post untuk update antrean ke BPJS jika pasien menggunakan jaminan BPJS
	//ada sccript add antrean ke bpjs
// {
//    "kodebooking": "16032021A001",
//    "jenispasien": "JKN",
//    "nomorkartu": "00012345678",
//    "nik": "3212345678987654",
//    "nohp": "085635228888",
//    "kodepoli": "ANA",
//    "namapoli": "Anak",
//    "pasienbaru": 0,
//    "norm": "123345",
//    "tanggalperiksa": "2021-01-28",
//    "kodedokter": 12345,
//    "namadokter": "Dr. Hendra",
//    "jampraktek": "08:00-16:00",
//    "jeniskunjungan": 1,
//    "nomorreferensi": "0001R0040116A000001",
//    "nomorantrean": "A-12",
//    "angkaantrean": 12,
//    "estimasidilayani": 1615869169000,
//    "sisakuotajkn": 5,
//    "kuotajkn": 30,
//    "sisakuotanonjkn": 5,
//    "kuotanonjkn": 30,
//    "keterangan": "Peserta harap 30 menit lebih awal guna pencatatan administrasi."
// }
<?php
// $kode_booking = (@$fpost['txt_noreservasi']!=='' && !empty(@$fpost['txt_noreservasi']))@$fpost['txt_noreservasi']!==''?trim(@$fpost['txt_noreservasi'])
// :$this->lantrian->generateKodeBooking(0);
// 
if (@$kdpoly!='14') {
?>
var sidxdaftar = "<?= session()->get('SIDDAFTAR') ?>";

$.ajax({
    url: "<?= site_url('registrasi/add_antrean_bpjs') ?>",
    type: "POST",
    dataType: "json",
    data: {
        sidxdaftar: sidxdaftar  
				
    },
    success: function(result) {
        if (result.status) {
            toastr.success(result.message || 'Add Antrean ke BPJS Berhasil');
            console.log(result);
        } else {
            toastr.error(result.message || 'Add Antrean Gagal');
        }
    },
    error: function(xhr) {
        let msg = xhr.responseJSON?.message || xhr.responseJSON?.error || "Add Antrean Gagal";
        toastr.error(msg);
    }
		
});
console.log('sidxdaftar:', sidxdaftar); 
<?php } ?>

  }); //e : doc ready  
</script>
<?= $this->endSection() ?>