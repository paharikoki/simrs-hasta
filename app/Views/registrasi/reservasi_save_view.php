<?php

		
use App\Models\Mapp;
use App\Models\Mreg;
use App\Libraries\Lsimrs;
use App\Libraries\Lantrian;
$this->request = \Config\Services::request();
$this->db = db_connect();
$this->db2 = db_connect('dbantrian');
$this->mapp = new Mapp();
$this->mreg = new Mreg();
$this->simrs = new Lsimrs();
$this->lant = new Lantrian();

 //echo session()->get('reservasi_nomr');
	if ($this->request->getPost('save') && session()->get('reservasi_nomr')=='') {
?>
<?= $this->extend('tpl/main') ?>
<?= $this->section('content') ?>
<section class="content">
  <div class="card card-outline card-info">
    <div class="card-header">
      <h3 class="card-title">Pendaftaran Reservasi Pasien</h3>

      <?=card_element()?>
    </div>
    <div class="card-body">
	<?php   
	
	
			$fpost = $this->request->getPost();
			$_error_msg = $jenis_jaminan = "";
			$status_pasien = @$fpost['selstatus_pasien'];
			$dokter= @$fpost['seldokter']; $total_billing = 0;
			$ketemu=0;  
			$kdpoly = @$fpost['selklinik'];
			$jenis_kasus = @$fpost['seljenis_kasus'];
			$nama_pasien = trim(html_decode(@$fpost['txtnama']));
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
	
			$tgl_reg =  date_saveto_db(@$fpost['txttgl_kunjungan'],1);
			$start_daftar = date_saveto_db(@$fpost['start_daftar']);
			if (@$fpost['selrujukan']!==1) {
				$kdrujuk = @$fpost['selrujukan'];
			} else {
				$kdrujuk =  @$fpost['selrujukan'];
			}
			
		  $transportasi = hand_radio_with_text(@$fpost['seltransportasi'],trim(@$fpost['txttransportasi']),6);
			$jenis_layanan = 3;

			//echo $kelompok_pasien; echo $kdpoly;
			$this->db->transBegin();
			// $this->db2->transBegin();
			try{

			if($status_pasien==1){
				$ketemu=0;
				$qmax = $this->mreg->pasien_max_nomr();
				$rmax = $qmax->getResult('array');
				$nomr = $rmax[0]['maxid']+1;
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
			'PJ_NAMA'=>trim(@$fpost['txtnama_pj']),
			'PJ_HUBUNGAN'=>trim(@$fpost['selhubungan_pj']),
			'PJ_ALAMAT'=>trim(@$fpost['txtalamat_pj']),
			'PJ_PHONE'=>trim(@$fpost['txthp_pj']),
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

			
		
			
			$data_daftar = ['IDXPASIEN'=>$idpasien,'NOMR'=>$nomr,
			'TGLREG'=>$tgl_reg,
			'UMUR'=>trim(@$fpost['txtumur']),
			'SHIFT'=>'1',
			'NORAWAT'=>'',
			'PASIENBARU'=>$status_pasien,
			'KDPOLY'=>$kdpoly,
			'KDDOKTER'=>$dokter,
			'BATAL'=>0,													 
			'TRANSPORTASI_DATANG'=>@$transportasi,
			'KASUS_POLISI'=>@$fpost['selkasus_polisi'],
			'CATATAN'=>trim(@$fpost['txtcatatan']),
			'IDCARABAYAR'=>$jenis_penjamin,
			'NOKARTU'=>trim(@$fpost['txtnokartu']),
			'COB'=>@$fpost['selcob'],
			'COB_CARABAYAR_1'=>@$fpost['selcob_carabayar_1'],
			'COB_NOKARTU_1'=>@$fpost['selcob_nokartu_1'],
			'KDRUJUK'=>@$kdrujuk,
			'NO_KONTROL'=>trim(@$fpost['txtno_kontrol']),
			'NORUJUK'=>trim(@$fpost['txtnorujukan']),
			'TGLRUJUK'=>date_saveto_db(@$fpost['txttgl_rujukan'],1),
			'KODE_PPK_RUJUK'=>trim(@$fpost['txtkode_ppk']),
			'NAMA_PPK_RUJUK'=>trim(@$fpost['txtnama_ppk_perujuk']),
			'ICD_AWAL'=>trim(@$fpost['txtdiag_awal']),
			'KETERANGAN_RUJUK'=>trim(@$fpost['txtketerangan_rujukan']),
			'PASIEN_IS_PJ'=>trim(@$fpost['pasien_is_pj']),													 
			'PJ_NAMA'=>trim(@$fpost['txtnama_pj']),
			'PJ_HUBUNGAN'=>trim(@$fpost['selhubungan_pj']),
			'PJ_ALAMAT'=>trim(@$fpost['txtalamat_pj']),
			'PJ_PHONE'=>trim(@$fpost['txtthp_pj']),
			'KELAS_RAWAT'=>5,
			'JNS_RAWAT'=>$jenis_layanan,
			'IDKELOMPOK_PASIEN'=>@$kelompok_pasien,
			'JENIS_RESERVASI'=>@$fpost['seljenis_reservasi'],
			// 'KODE_RESERVASI'=>$kode_booking,
			// 'NO_ANTRIAN'=>$no_antrian_full,
			'CREATED_BY'=>session()->get('idp'),
			'START_DAFTAR'=>$start_daftar,
			'END_DAFTAR'=>datenow()
			];

			$builder = $this->db->table('t_reservasi');		
			$data_daftar += ['JAMREG'=>datenow(),'CREATED_DATE' => datenow()];									 
			// print_r($data_daftar);
			// exit();
			$builder->insert($data_daftar);
			$id_reservasi = $this->db->insertID();
				
		  
		//e: insert data reservasi antrian 
		
		
			if ($this->db->transStatus() === false) {
				print_r($this->db->error());
				// print_r($this->db2->error());
				$this->db->transRollback();
				// $this->db2->transRollback();
				exit('Query gagal');
			}
		
			$this->db->transCommit();
			// $this->db2->transCommit();
			} catch(\Exception $e){
				$this->db->transRollback();
				// $this->db2->transRollback();
				return $e->getMessage();
			}

			// $array_items1 = array('SPOLY' => $jenis_poly, 'SIDDAFTAR' => $id_daftar, 'SIDPASIEN' => $last_idxpasien);
			// $this->session->set_userdata($array_items1);

			$kode_booking = '';
			$idjadwal = '';
			$pesan ='';  $jenis_pasien = ($jenis_penjamin==2)?'JKN':'NON JKN';


			$array_items = array('reservasi_nomr' => $nomr, 'reservasi_nama' => $nama_pasien,'no_reservasi' =>@$kode_booking, 'RESERVASI_SIDPASIEN' => $idpasien,'PENJAMIN'=>$jenis_penjamin);
			session()->set($array_items); 
		
	?>	
	<div class="row text-center">
		<div class="col-sm-12 col-12">
			<div class="alert alert-success pb-2" id="pesan_sukses">
				<strong>Data Reservasi Telah di Simpan.</strong> <br><?=@$pesan?></div>
				<h4>NOMR</h4>
				<h2><?php echo session()->get('reservasi_nomr'); ?></h2>
				<h4>NAMA PASIEN</h4>
				<h2><strong><?php echo session()->get('reservasi_nama'); ?></strong></h2>
			  <h4>NO ANTRIAN</h4>
				<h2 id="get_no_antrian"></h2>
				 <h4>KODE RESERVASI</h4>
				<h2 id="get_kode_booking"></h2>
				<?=hidden_('get_id_antrian','') ?>
				<?=hidden_('get_kodebooking','') ?>
				<input type="button" name="back" class="btn btn-default btn-sm" onclick="javascript:window.location='<?=base_url('registrasi/reservasi')?>'" value="OK" style="cursor:pointer;"/>
				&nbsp;&nbsp;
			<input type="button" name="btn_antrian" id="btn_antrian" class="btn btn-default btn-sm"  value="Cetak Antrian" style="cursor:pointer;display:none !important;"/>
			&nbsp;&nbsp;	
				<input type="button" name="btn_checkin" id="btn_checkin" class="btn btn-default btn-sm"  value="Checkin" style="cursor:pointer;display:none !important;"/>
			&nbsp;&nbsp;	
				<input type="button" name="btn_antrian_retry" id="btn_antrian_retry" class="btn btn-warning btn-sm"  value="Retry Antrean" style="cursor:pointer;display:none !important;"/>
				&nbsp;&nbsp;	
			<div class="pt-2"><?=btn_custom_small('btn_foto','Ambil Foto & TTD','btn btn-info btn-sm','<i class="fa fa-camera"></i>')?> 
		
			</div>	
					<div class="row"> 
						<div class="col-6">
								Photo Pasien :
								<div id="dsp_photo_pasien"><?=$this->simrs->dsp_photo_pasien(session()->get('RESERVASI_SIDPASIEN'))?></div>
						</div>
						<div class="col-6">
							TTD Pasien :
							<div id="dsp_ttd_pasien"><?=$this->simrs->dsp_ttd_pasien(session()->get('RESERVASI_SIDPASIEN'))?></div>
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
popUp("<?=base_url()?>cetak/kartupasien?idp=<?php echo session()->get('RESERVASI_SIDPASIEN'); ?>");
}

function kirimAntrean(){

    var booking = '<?= @$kode_booking ?>';
    var rm = '<?=$nomr?>';
    var poli = '<?=$kdpoly?>';
    var dpjp = '<?= $dokter ?>';
    var tanggal = '<?=$tgl_reg ?>';
    var kartu = '<?=trim(@$fpost['txtnokartu'])?>';
    var hp = '<?=trim(@$fpost['txtno_hp'])?>';
    var jenis = '<?= (@$kdrujuk=='99'?'1':@$kdrujuk) ?>';
    var referensi = '<?=trim(@$fpost['txtnorujukan'])?>';
		// var jenis = '3';
		// var referensi = '53535';
    var status = 'take';
    var createddate = '<?=datenow()?>';
    var carabayar = '<?= $jenis_penjamin ?>';
    var statusantrol = '<?= ($jenis_penjamin==2?0:1) ?>';
    var idjadwal = '<?= $idjadwal ?>';
    var idpasien = '<?=$idpasien?>';
    var jenispasien = '<?=$jenis_pasien ?>';
		var nik = '<?=trim(@$fpost['txtnik'])?>';

    $.ajax({
        url: "<?= site_url('bpjsantrean/checkin') ?>",
        type: "POST",
        dataType: "json",
        data: {
            booking, rm, poli, dpjp, tanggal, kartu, hp,jenis,
            referensi, status, createddate,
            carabayar, statusantrol,
            idjadwal, idpasien, jenispasien, nik
        },
				beforeSend: function(){
						$('#btn_antrian_retry')
								.prop('disabled', true)
								.val('Memproses...');
				},
				complete: function(){
						$('#btn_antrian_retry')
								.prop('disabled', false)
								.val('Retry Antrean');
				},
        success: function(res){
					console.log(res);
            // if(res.status == 'true'){

                $('h2#get_no_antrian').html('<strong>' + res.data.antrean + '</strong>');
                $('h2#get_kode_booking').html('<strong>' + res.data.booking + '</strong>');
								$('input#get_id_antrian').val(res.data.id_antrean); // get_id_antrian
								$('input#get_kodebooking').val(res.data.booking); // get_id_antrian

                let urlCetak = "<?= site_url('antrian/cetak_antrean') ?>?id_ant=" + res.data.id_antrean;

                window.open(urlCetak, '_blank', 'width=300,height=300');

								$('#btn_antrian').show();
								$('#btn_checkin').show();
								 $('#btn_antrian_retry').hide();

								//update ke t_reservasi ajax post
								$.ajax({
									url: "<?= site_url('registrasi/update_reservasi') ?>",
									type: "POST",
									dataType: "json",
									data: {
										update : true,
										id_pasien: '<?=$idpasien?>',
										id_reservasi : '<?=$id_reservasi?>',
										id_antrian: res.data.id_antrean,
										kode_booking: res.data.booking,
										nomor_antrian: res.data.antrean
									
									},
									success: function(result){
										console.log(result);
									}
								});

							

           
        },
        error: function(xhr){
					
            let msg = xhr.responseJSON?.error || "Gagal Mendapatkan Nomor Antrian";
		        
         
    $('#btn_antrian_retry').show().prop('disabled', false).val('Retry Antrean');

    // sembunyikan tombol cetak
    $('#btn_antrian').hide();
		 $('#btn_checkin').hide();
            alert('Terjadi error: ' + msg);
        }
    });
}
  $(document).ready(function(){
		

	if ($('#pesan_sukses').length > 0) {
        kirimAntrean(); // auto jalan
			
  }

	$('#btn_antrian_retry').on('click', function(){
    kirimAntrean(); // ulangi proses
	});

$('#btn_antrian').on('click', function(){
	var id_ant =  $('input#get_id_antrian').val();
    let urlCetak = "<?= site_url('antrian/cetak_antrean') ?>?id_ant=" + id_ant;

    window.open(urlCetak, '_blank', 'width=300,height=300');
	});

	$('#btn_checkin').on('click', function(){
	var kodebooking =  $('input#get_kodebooking').val();
	var statusreservasi ='in';
   		$.ajax({
						url: "<?= site_url('bpjsantrean/checkin') ?>",
						type: "POST",
						dataType: "json",
						data: {
							booking: kodebooking,
							status : statusreservasi
						
						},
						success: function(result){
							toastr.success('Checkin Berhasil');
							console.log(result);
						},
						error: function(xhr){
					let msg = xhr.responseJSON?.error || "Gagal Checkin";
            toastr.error(msg);
						
					}
		        
								});
	});


	$("#btn_foto").on('click',function(){  
    open_modal('Upload Foto & TTD Pasien','<?=base_url()?>browse/cam_pasien?id=<?=session()->get('RESERVASI_SIDPASIEN')?>','<img src="<?=IMG_URL?>ajax-loader1.gif">');

  });

  }); //e : doc ready  
</script>
<?= $this->endSection() ?>
	<?php } else { return redirect()->to(base_url('registrasi/reservasi'));} ?>