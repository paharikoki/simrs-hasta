<?php
$array_items = array('register_nomr' => '', 'register_norawat' => '', 'register_nama' => '');
session()->set($array_items);
//session()->get($array_items);
use App\Models\Mapp;
use App\Models\Mreg;
use App\Libraries\Lsimrs;
$this->request = \Config\Services::request();
$this->mapp = new Mapp();
$this->mreg = new Mreg();
$this->simrs = new Lsimrs();
?>
<?= $this->extend('tpl/main') ?>
<?= $this->section('content') ?>
<style type="text/css">
      .loader{background:url(<?=IMG_URL?>loading.gif) no-repeat; width:20px; height:20px; float:right; margin-right:30px;}
      #myModal .modal-dialog { width:90%; }
      .margin-bottom {margin-bottom:5px;}
      .margin-right {margin-right:5px;}
      .input-sm { font-size: 14px; }
      .row { margin-bottom: -1px;}
    </style>

<section class="content">
  <div class="card card-outline card-info">
    <div class="card-header">
      <h3 class="card-title">Pendaftaran Pasien</h3>

      <?=card_element()?>
    </div>
    <div class="card-body">
      <div class="row pb-4"> 
        <div class="col text-center">
        <button type="button" class="mulai btn btn-info btn-md">MULAI DAFTAR</button> &nbsp; 
        <button type="button" class="batal btn btn-warning btn-md">BATAL DAFTAR</button>
        <a href="#" id="lihat_pasienrajal"><button type="button" class="btn btn-primary btn-md">LIHAT PASIEN RAJAL HARI INI</button></a>
        </div> 
      </div>
          
        <form role="form" class="form-horizontal" name="myform" id="myform" action="<?=base_url('registrasi/registrasi_save')?>" method="post">
          <div class="row">
                <div class="col-md-12 text-right pb-2">
                  <?php
                  echo btn_submit_small();
                  ?>
                </div>
          </div>
          <div class="row">
            <div class="col-md-6">
              <div class="card card-outline card-secondary">
                <div class="card-body">
                  <div class="form-group row ">
                    <label class="col-sm-3 col-form-label font-weight-normal">Tgl Kunjungan</label>
                    <div class="col-sm-6">
                    <?php echo text_date('txttgl_kunjungan',''.date('Y-m-d').'','20','required','[dd-mm-yyyy]'); ?>
                    </div>
                    <div class="col-sm-3">
                    <?php echo text_('start_daftar','','20','required','[HH:mm:ss]'); ?>
                    </div>
                  </div>
                  <div class="form-group row">
                    <label class="col-sm-3 col-form-label font-weight-normal">Kunjungan</label>
                    <div class="col-sm-8">
                      <?php
                        $array_item = jenis_kasus();
                        echo radio_keyval('selstatus_pasien','1',$array_item,'required selstatus_pasien');
                        echo hidden_('PASIENBARU','1');
                      ?>
                    </div>
                  </div>
                  <div class="form-group row">
                    <label class="col-sm-3 col-form-label font-weight-normal">No MR</label>
                    <div class="col-sm-3">
                        <?php echo text_('txtnomr','','20','required','[No MR]'); 
                        echo hidden_('txtID','');
                        ?>
                    </div>
                    <div class="col-sm-3">
                      <?php
                        echo   '<span  id="vlookup">'.btn_custom_small('btncari','Cari','btn-info','<i class="fa fa-search"></i>').'</span>';
                      ?> 
                       <div class="loader"></div>
                    </div>
                    
                  </div>
									<div class="form-group row">
                    <label class="col-sm-3 col-form-label font-weight-normal">Kelompok Pasien</label>
                    <div class="col-sm-6">
                      <?php
											$array_item = ['Sivitas'=>'1','Non Sivitas'=>'2'];
											echo  radio_keyval('selkelompok_pasien','',$array_item,'required');
											?>
                    </div>
                   
                  </div>
                  <div id="fkelompok_pasiensivitas">
                  <div class="form-group row">
                    <label class="col-sm-3 col-form-label font-weight-normal">NIM/NIPT/NIP</label>
                    <div class="col-sm-6">
                      <?php
											$array_item = jenis_id_sivitas();
											echo  radio_keyval('seljenis_id_sivitas','',$array_item,'required');
											echo text_('txtno_id_sivitas','','30','required','[Nomer NIM/NIPT/NIP]');
											?>
                    </div>
                   
                  </div>
                
                  <div class="form-group row">
                    <label class="col-sm-3 col-form-label font-weight-normal">Fakultas / Unit</label>
                    <div class="col-sm-6">
                      <?php
											echo $this->simrs->get_fakultas($id='',1);
											?>
                    </div>
                   
                  </div>
                  <div class="form-group row">
                    <label class="col-sm-3 col-form-label font-weight-normal">Jurusan</label>
                    <div class="col-sm-6">
                    <div id="jurusanpilih"><select name="seljurusan" id="seljurusan" class="select2 form-control form-control-sm">
                          <option value="">[Pilih Jurusan]</option>
                      </select></div>
                    </div>
                    <input value="<?php if (isset($_GET['FAKULTAS'])) { echo $_GET['FAKULTAS']; } ?>" type="hidden" name="FAKULTASHIDDEN" id="FAKULTASHIDDEN" >
                    <input value="<?php if (isset($_GET['JURUSAN'])) { echo $_GET['JURUSAN']; } ?>" type="hidden" name="JURUSANHIDDEN" id="JURUSANHIDDEN" >
                  </div>
                  </div>
                  <div class="form-group row">
                    <label class="col-sm-3 col-form-label font-weight-normal">Nama</label>
                    <div class="col-sm-6">
                      <input type="txtnama1" class="form-control form-control-sm" id="txtnama1" placeholder="" disabled>
                    </div>
                   
                  </div>
                  <!-- <div class="form-group row">
                    <label class="col-sm-3 col-form-label font-weight-normal">Foto :</label>
                    <div class="col-sm-6">
                       <div id="photopasien"></div>
                   
                     </div>
                     <div class="col-sm-6">
                        <div id="hutangpasien"></div>
                   
                     </div>
                   
                     
                  </div> -->
                </div>
              </div>
            </div>
            <div class="col-md-6">
              <div class="card card-widget card-outline card-secondary">
                <div class="card-body">
                  <div class="form-group row">
                    <label class="col-sm-3 col-form-label font-weight-normal">Klinik</label>
                    <div class="col-sm-8">
                      <?php
                       echo $this->simrs->poliklinik('',1);
                      ?>
                    </div>
                  </div>
                  <div class="form-group row">
                    <label class="col-sm-3 col-form-label font-weight-normal">Cara Bayar</label>
                    <div class="col-sm-8">
                      <?php
                      echo $this->simrs->penjamin(1,1);
                      ?>
                    </div>
                  </div>
                  <div class="form-group row">
                    <label class="col-sm-3 col-form-label font-weight-normal">Cara Masuk</label>
                    <div class="col-sm-8">
                      <?php
                        $array_item = jenis_rujukan();
                        echo  radio_with_text('rujukan','1',$array_item,'');
                      ?>
                  
                    </div>
                  </div>
                  <div class="form-group row">
                    <label class="col-sm-3 col-form-label font-weight-normal">Transportasi</label>
                    <div class="col-sm-8">
                    <?php
                        $array_item = jenis_transportasi();
                        echo  radio_with_text('transportasi','1',$array_item,'');
                      ?>
                    </div>
                  </div>
                  <div class="form-group row">
                    <label class="col-sm-3 col-form-label font-weight-normal">Kasus Polisi</label>
                    <div class="col-sm-8 pt-2">
                      <?php
                      echo radio_ya_tidak('selkasus_polisi','Tidak',1);
                      ?>
                    </div>
                  </div>

                </div>
              </div>
            </div>

          </div>
          <div class="row">
            <div class="col-md-6">
              <div class="card card-outline card-primary">
                <div class="card-header">
                  <h3 class="card-title">Identitas Pasien</h3>
                </div>
                <div class="card-body">
                  <div class="form-group row">
                    <label class="col-sm-3 col-form-label font-weight-normal">Nama Pasien</label>
                    <div class="col-sm-6">
                     <?php
                     echo text_('txtnama','','255','required','[Nama Lengkap Pasien]') 
                     ?>
                    </div>
                    <div class="col-sm-3">
                      <?php
                      $array_item = jenis_title();
                      echo select_('seltitle','',$array_item,'required','Title');
                      ?>
                         </div>
                  </div>
                  <div class="form-group row">
                    <label class="col-sm-3 col-form-label font-weight-normal">Tempat, Tgl Lahir</label>
                    <div class="col-sm-5">
                     <?php
                     echo text_('txttempat_lahir','','100','required','[Tempat Lahir]') 
                     ?>
                    </div>
                    <div class="col-sm-4">
                      <?php
                     
                      echo text_date('txttgl_lahir','','20','required','dd-mm-yyyy');
                      ?>
                         </div>
                  </div>
                  <div class="form-group row">
                    <label class="col-sm-3 col-form-label font-weight-normal">Umur</label>
                    <div class="col-sm-6">
                     <?php
                     echo text_('txtumur','','100','required','[Umur]') 
                     ?>
                    </div>
                   
                  </div>
                  <div class="form-group row">
                    <label class="col-sm-3 col-form-label font-weight-normal">Jenis Kelamin</label>
                    <div class="col-sm-6">
                     <?php
                     $array_item = jenis_kelamin();
                     echo radio_keyval('selgender','',$array_item,'required');
                     ?>
                    </div>
                   
                  </div>
                  <div class="form-group row">
                    <label class="col-sm-3 col-form-label font-weight-normal">Warga Negara</label>
                    <div class="col-sm-6">
                     <?php
                     $array_item = warganegara();
                     echo radio_('selwn','WNI',$array_item,'required');
                     ?>
                    <?=text_('txtnegara','','100','','[Asal Negara WNA]')?> 
              
                    </div>
                   
                  </div>
                  <div class="form-group row">
                    <label class="col-sm-3 col-form-label font-weight-normal">Status Perkawinan</label>
                    <div class="col-sm-3">
                     <?php
                       $array_item = status_perkawinan();
                       echo select_keyval('selstatus_kawin','1',$array_item,'required','Status Perkawinan');
                     ?>
                    </div>
                    <label class="col-sm-3 control-label font-weight-normal"><span id="nama_pasangan"></span></label>
          <div class="col-sm-3">
          <?=text_('txtnama_pasangan','','100','','[Nama Pasangan]')?>  
          </div>
                   
                  </div>
                  <div class="form-group row">
                    <label class="col-sm-3 col-form-label font-weight-normal">Pendidikan</label>
                    <div class="col-sm-9">
                    <?php
                       echo $this->simrs->pendidikan();
                    ?>
                    </div>
                   
                  </div>
                  <div class="form-group row">
                    <label class="col-sm-3 col-form-label font-weight-normal">Suku Bangsa</label>
                    <div class="col-sm-9">
                    <?php
                       $array_item = suku();
                       echo select_('selsuku','Jawa',$array_item,'select2 required','Suku');
                     ?>
                    </div>
                   
                  </div>
                  <div class="form-group row">
                    <label class="col-sm-3 col-form-label font-weight-normal">Bahasa Dipakai</label>
                    <div class="col-sm-9">
                    <?php
                       $array_item = bahasa();
                       echo select_('selbahasa','Indonesia Aktif',$array_item,'select2 required','Bahasa');
                     ?>
                    </div>
                   
                  </div>
                  <div class="form-group row">
                    <label class="col-sm-3 col-form-label font-weight-normal">Agama</label>
                    <div class="col-sm-9">
                    <?php
                       $array_item = agama();
                       echo select_keyval('selagama','1',$array_item,'required','Agama');
                     ?>
                    </div>
                   
                  </div>
                  <div class="form-group row">
                    <label class="col-sm-3 col-form-label font-weight-normal">Cacat Fisik</label>
                    <div class="col-sm-9">
                    <?php 
                        $array_item  = cacat_fisik();
                        echo select_keyval('selcacat','1',$array_item,'required','Cacat Fisik');
                    
                   ?>
                    
                    </div>
                   
                  </div>
                  <div class="form-group row">
                    <label class="col-sm-3 col-form-label font-weight-normal">Pekerjaan</label>
                    <div class="col-sm-9">
                    <?php
                        echo $this->simrs->pekerjaan('','selpekerjaan',1);
                    ?>
                    </div>
                   
                  </div>

                </div>
              </div>
            </div>
            <div class="col-md-6">
              <div class="card card-outline card-primary">
              <div class="card-header">
                  <h3 class="card-title">Alamat Pasien</h3>
                </div>
                <div class="card-body">
                  <div class="form-group row">
                    <label class="col-sm-3 col-form-label font-weight-normal">No. KTP / NIK</label>
                    <div class="col-sm-9">
                     <?php
                     echo text_('txtnik','','t0','required','[No KTP / NIK]') 
                     ?>
                    </div>
                   
                  </div>
                  <div class="form-group row">
                    <label class="col-sm-3 col-form-label font-weight-normal">Alamat Domisili</label>
                    <div class="col-sm-9">
                     <?php
                     echo text_('txtalamat','','200','required','[Alamat Domisili Pasien]') 
                     ?>
                    </div>
                   
                  </div>
                  <div class="form-group row">
                    <label class="col-sm-3 col-form-label font-weight-normal">Alamat KTP</label>
                    <div class="col-sm-9">
                     <?php
                     echo text_('txtalamat_ktp','','200','required','[Alamat Sesuai KTP]') 
                     ?>
                    </div>
                   
                  </div>
                  <div class="form-group row">
                    <label class="col-sm-3 col-form-label font-weight-normal">Provinsi</label>
                    <div class="col-sm-9">
                        <select name="selprovinsi" id="selprovinsi" class="select2 form-control form-control-sm required">
                          <option value="">[Pilih Provinsi]</option>
                        
                        <?php
                        $qprov = $this->mapp->qprovinsi(0);
                        foreach ($qprov->getResultArray() as $rprov) {
                          echo '<option value="'.$rprov['IDPROVINSI'].'">'.$rprov['NAMAPROVINSI'].'</option>';
                        }
                        ?>
                        </select>
                          <input value="<?php if (isset($_GET['KOTA'])) { echo $_GET['KOTA']; } ?>" type="hidden" name="KOTAHIDDEN" id="KOTAHIDDEN" >
                          <input value="<?php if (isset($_GET['KECAMATAN'])) { echo $_GET['KECAMATAN']; } ?>" type="hidden" name="KECAMATANHIDDEN" id="KECAMATANHIDDEN" >
                          <input  value="<?php if (isset($_GET['KELURAHAN'])) { echo $_GET['KELURAHAN']; } ?>" type="hidden" name="KELURAHANHIDDEN" id="KELURAHANHIDDEN" >
                    </div>
                   
                  </div>
                  <div class="form-group row">
                    <label class="col-sm-3 col-form-label font-weight-normal">Kabupaten / Kota</label>
                    <div class="col-sm-9">
                    <div id="kotapilih">
                      <select name="selkota" id="selkota" class="select2 form-control form-control-sm">
                          <option value="0">-</option>
                      </select>
                    </div>
                    </div>
                   
                  </div>
                  <div class="form-group row">
                    <label class="col-sm-3 col-form-label font-weight-normal">Kecamatan</label>
                    <div class="col-sm-9">
                      <div id="kecamatanpilih"><select name="selkecamatan" id="selkecamatan" class="select2 form-control form-control-sm">
                          <option value="0">-</option>
                      </select></div>
                    </div>
                   
                  </div>
                  <div class="form-group row">
                    <label class="col-sm-3 col-form-label font-weight-normal">Kelurahan</label>
                    <div class="col-sm-9">
                      <div id="kelurahanpilih"><select name="selkelurahan" id="selkelurahan" class="select2 form-control form-control-sm">
                          <option value="0">-</option>
                      </select></div>
                    </div>
                   
                  </div>
                  <div class="form-group row">
                    <label class="col-sm-3 col-form-label font-weight-normal">No. HP</label>
                    <div class="col-sm-9">
                     <?php
                     echo text_number('txtno_hp','','50','required','[No HP]') 
                  
                     ?>
                    </div>
                   
                  </div>
                  <div class="form-group row">
                    <label class="col-sm-3 col-form-label font-weight-normal">No. Telp Lainnya</label>
                    <div class="col-sm-9">
                     <?php
                     echo text_('txtno_telp','','100','','[No Telp Lainnya]') 
                     ?>
                    </div>
                   
                  </div>


                </div>
              </div>
              <div class="card card-outline card-primary">
              <div class="card-header">
                  <h3 class="card-title">Orang Tua</h3>
                </div>
                <div class="card-body">
                  <div class="form-group row">
                    <label class="col-sm-3 col-form-label font-weight-normal">Nama Ibu</label>
                    <div class="col-sm-9">
                     <?php
                     echo text_('txtibu','','100','required','[Nama Ibu]') 
                     ?>
                    </div>
                   
                  </div>
                  <div class="form-group row">
                    <label class="col-sm-3 col-form-label font-weight-normal">Nama Ayah</label>
                    <div class="col-sm-9">
                     <?php
                     echo text_('txtayah','','100','','[Nama Ayah]') 
                     ?>
                    </div>
                   
                  </div>
                  <div class="form-group row">
                    <label class="col-sm-3 col-form-label font-weight-normal">Pekerjaan Orang Tua</label>
                    <div class="col-sm-9">
                   
									 <?php
                        echo $this->simrs->pekerjaan('','selpekerjaan_ortu',1);
                    ?>
                    </div>
                   
                  </div>


                </div>
              </div>
            </div>

          </div>
          <div class="row">
            <div class="col-md-12">
              <div class="card card-outline card-warning">
                <div class="card-header">
                  <h3 class="card-title">Penanggung Jawab</h3>
                </div>
                <div class="card-body">
                <div class="form-group row">
                   
                    <div class="col-sm-12">
                   
                       <label class="checkbox-inline font-weight-normal"><input type="checkbox" name="pasien_is_pj" id="pasien_is_pj" value="1" class="simple"> PJ adalah Pasien Sendiri</label>
                    </div>
                   
                  </div>
                  <div class="form-group row">
                    <label class="col-sm-3 col-form-label font-weight-normal">Nama PJ</label>
                    <div class="col-sm-9">
                     <?php
                     echo text_('txtnama_pj','','100','required','[Nama Penanggung Jawab]');
                     ?>
                    </div>
                   
                  </div>
                  <div class="form-group row">
                    <label class="col-sm-3 col-form-label font-weight-normal">Jenis Kelamin PJ</label>
                    <div class="col-sm-9">
                    <?php
                     $array_item = jenis_kelamin();
                     echo radio_keyval('selgender_pj','',$array_item,'required');
                     ?>
                    </div>
                   
                  </div>
                  <div class="form-group row">
                    <label class="col-sm-3 col-form-label font-weight-normal">Tanggal Lahir</label>
                    <div class="col-sm-9">
                    <?php echo text_date('txttgl_lahir_pj','','20','','[dd-mm-yyyy]'); ?>
                    </div>
                   
                  </div>
                  <div class="form-group row">
                    <label class="col-sm-3 col-form-label font-weight-normal">Hubungan dengan Pasien</label>
                    <div class="col-sm-9">
                    <?php
                        $qpekerjaan = $this->mapp->qhubungankeluarga(0);

                        echo '<select name="selhubungan_pj" id="selhubungan_pj" class="select2 form-control form-control-sm required">
                          <option value="">[Pilih Hubungan dengan Pasien]</option>';
                        
                        foreach ($qpekerjaan->getResultArray() as $rpek) {
                          echo '<option value="'.$rpek['ID'].'">'.$rpek['HUBUNGAN'].'</option>';
                        }
                        echo '</select>';
                    ?>
                    </div>
                   
                  </div>
                  <div class="form-group row">
                    <label class="col-sm-3 col-form-label font-weight-normal">Alamat PJ</label>
                    <div class="col-sm-9">
                     <?php
                     echo text_('txtalamat_pj','','100','required','[Alamat Penanggung Jawab]') 
                     ?>
                    </div>
                   
                  </div>
                  <div class="form-group row">
                    <label class="col-sm-3 col-form-label font-weight-normal">No. HP</label>
                    <div class="col-sm-9">
                     <?php
                     echo text_number('txthp_pj','','100','required','[No. HP]') 
                     ?>
                    </div>
                   
                  </div>
                  <div class="form-group row">
                    <label class="col-sm-3 col-form-label font-weight-normal">No. Telp/HP yang bisa dihubungi</label>
                    <div class="col-sm-9">
                     <?php
                     echo text_('txttelp_pj','','100','','[No Telp dan Nama Kontak]') 
                     ?>
                    </div>
                   
                  </div>
                
                  <div class="form-group row">
                    <label class="col-sm-3 col-form-label font-weight-normal">Pekerjaan PJ</label>
                    <div class="col-sm-9">
                    
										<?php
                        echo $this->simrs->pekerjaan('','selpekerjaan_pj',1);
                    ?>
                    </div>
                   
                  </div>


                </div>
              </div>
            </div>
            
            <div class="row">
              <div class="col-md-12 text-left pb-2">
              <input type="hidden" name="stop_daftar" id="stop_daftar">
                <?php
                echo btn_submit_small();
                ?>
              </div>
            </div>
        </form>

    </div>
  </div>
</section>
<?= $this->endSection() ?>
<?= $this->section('add_script') ?>
<script type="text/javascript" src="<?=PLUGIN_URL?>moment/moment-timezone-with-data.min.js"></script>
<script>
  function toTimeZone(time, zone) {
      var format = 'HH:mm:ss';
      return moment(time, format).tz(zone).format(format);
  }
  $(document).ready(function(){
    <?=$add_js?>
    $('form#myform').validate();
    $('form#myform').hide();
    $('button.mulai').on('click', function(event){
      event.preventDefault();
      $('form#myform').show().slideDown('fast');
      var d = new Date();
      
      var curr_hour = d.getHours();
      var curr_min = d.getMinutes();
      var curr_sec = d.getSeconds();
      var time = curr_hour + ":" + curr_min+ ":" + curr_sec;
      
      var cur_time = toTimeZone(time,'Asia/Jakarta');

      $('button.mulai').hide();

      $("#start_daftar").val(cur_time);

    })
    
    $('button.batal,input[name=resetfrm]').on('click', function(event){
     event.preventDefault();
       window.location = window.location.pathname;
    })

		$('#vlookup').on('click', function(event){
     event.preventDefault();
      open_modal('Cari Data Pasien','<?=base_url()?>browse/all_pasien','<img src="<?=IMG_URL?>loading_1.gif">');
     
    })
		$( "#txttgl_lahir,#txttgl_rujukan,#txttgl_daftar,#txttgl_lahir_pj" ).datepicker({
      changeMonth: true,
      changeYear: true,
      yearRange: "-100:+1",
      dateFormat: "dd-mm-yy"
		});

    $('.loader').hide();
    $('#caridata').hide();	
		
    <?php 
    $q = $this->mreg->pasien_max_nomr();
    $row = $q->getResultArray();
    $maxid = $row[0]['maxid']+1;
    ?> 
    $('#txtnomr').attr('disabled','disabled').val('<?=$maxid?>');
   
    $('.selstatus_pasien').on('change',function(e){
      e.preventDefault();
      var status_val  = $(this).val();	
      if(status_val == 1){
        $('#vlookup').hide();
        $('#txtnomr').attr('disabled','disabled').val('<?=$maxid?>');
        $('#PASIENBARU').val(1);
        $('#txtnama').val('');
        $('#txtnama1').val('');
        $('#seltitle').val('');
        $('#txttempat_lahir').val('');
        $('#txttgl_lahir').val('');
        $('#txtumur').val('');
        $('#txtalamat').val('');
        $('#txtalamat_ktp').val('');
        $('#selkelurahan').val('');
        $('#selkecamatan').val('');
        $('#selkota').val('');
        $('#selprovinsi').val('').trigger('change');
        $('#txtno_hp').val('');
        $('#txtno_telp').val('');
        $('#txtnik').val('');
        $('#txtnama_pasangan').val('');
        $('#selpekerjaan').val('').trigger('change');
        $('#selpendidikan').val('').trigger('change');
        $('#txtibu').val('');
        $('#txtayah').val('');
        $('#selpekerjaan_ortu').val('').trigger('change');
        $('#pasien_is_pj').prop('checked',false);
        $('#txtnama_pj').val('');
        $('input:radio[name=selgender_pj]').prop('checked',false);
        $('#txttgl_lahir_pj').val('');
        $('#selhubungan_pj').val('').trigger('change');
        $('#txtalamat_pj').val('');
        $('#txthp_pj').val('');
        $('#txttelp_pj').val('');
        $('#selpekerjaan_pj').val('').trigger('change');
      
        $('.loader').hide();
      }else{
        $('#txtnomr').removeAttr('disabled').val('');
        $('#txtnomr').addClass('required');
        $('#PASIENBARU').val(0); $('#vlookup').show(); 

      }
    });
    
	  $('#txtnama_pasangan').hide();
  
    $("input:radio[name=selgender],#selstatus_kawin").on('change',function(){
      var a = $('input:radio[name=selgender]:checked'); 
      var b = $('#selstatus_kawin');
    
      if (a.val()=='L' && b.val()==2) {
        $('#nama_pasangan').show().text('Nama Istri');
        $('#txtnama_pasangan').show().addClass('required');
      } else if (a.val()=='P' && b.val()==2) {
        $('#nama_pasangan').show().text('Nama Suami');
        $('#txtnama_pasangan').show().addClass('required');
      } else {
        $('#nama_pasangan').hide();
        $('#txtnama_pasangan').hide().removeClass('required');
      }
    
    }); 
    
    $('#txtnomr').on('blur change',function(){
      var nomr  = $(this).val();
      if(nomr != ''){
       
        $('.loader').show();
        $.get('<?=base_url()?>ajaxload/pasien?psn='+nomr,function(data){
          newdata = data.split("|");
          //$('#STATUSPASIEN_'+newdata[0]).attr('checked','checked');
          if(newdata[0] == 0){
            //$('#txtnomr').attr('disabled','disabled');
            $('.loader').hide();
          }
          //$('#txtnomr').trigger('blur');
          $('#txtID').val(newdata[2]);
          $('#txtnomr').val(newdata[3]);
          $('#txtnama1').val(newdata[4]);
          $('#txtnama').val(newdata[4]);
          $('select#seltitle').val(newdata[5]).trigger('change');
          $('select#selpenjamin').val(newdata[6]).change();
          $('#txttempat_lahir').val(newdata[7]);
          let tahun = newdata[8].substr(0,4);
          let bulan = newdata[8].substr(5,2);
          let hari = newdata[8].substr(8,2);
          $('#txttgl_lahir').val(hari+"-"+bulan+"-"+tahun);
          $('#txtumur').val(newdata[9]);
          $('#selgender').val(newdata[10]).prop('checked',true);
          $('#selwn').val(newdata[11]).prop('checked',true);
          $('#txtnegara').val(newdata[12]);
          $('#selstatus_kawin').val(newdata[13]).change();
          $('#txtnama_pasangan').val(newdata[14]);
          $('#selpendidikan').val(newdata[15]).trigger('change');
          $('#selsuku').val(newdata[16]).trigger('change');
          $('#selbahasa').val(newdata[17]).trigger('change');
          $('#selagama').val(newdata[18]).change();
          $('#selcacat').val(newdata[19]).change();
          $('#selpekerjaan').val(newdata[20]).trigger('change');
          $('#txtnik').val(newdata[21]);
          $('#txtalamat').val(newdata[22]);
          $('#txtalamat_ktp').val(newdata[23]);
          $('select#selprovinsi').val(newdata[24]).trigger('change');
          $('select#selkota').val(newdata[25]).trigger('change');
          $('select#selkecamatan').val(newdata[26]).trigger('change');
          $('select#selkelurahan').val(newdata[27]).trigger('change');
          $('#KOTAHIDDEN').val(newdata[25]).trigger('change');
          $('#KECAMATANHIDDEN').val(newdata[26]).trigger('change');
		      $('#KELURAHANHIDDEN').val(newdata[27]).trigger('change');
          $('#txtno_hp').val(newdata[28]);
          $('#txtno_telp').val(newdata[29]);
          $('#txtayah').val(newdata[30]);
          $('#txtibu').val(newdata[31]);
          $('#selpekerjaan_ortu').val(newdata[32]).trigger('change');
          $('#txtnama_pj').val(newdata[33]);
          $('#selgender_pj').val(newdata[10]).prop('checked',true);
          let tahun1 = newdata[35].substr(0,4);
          let bulan1 = newdata[35].substr(5,2);
          let hari1 = newdata[35].substr(8,2);
          $('#txttgl_lahir_pj').val(hari1+"-"+bulan1+"-"+tahun1);
          $('#selhubungan_pj').val(newdata[36]).trigger('change');
          $('#txtalamat_pj').val(newdata[37]);
          $('#txthp_pj').val(newdata[38]);
          $('#txttelp_pj').val(newdata[39]);
          $('#selpekerjaan_pj').val(newdata[40]).trigger('change');
          $('#photopasien').html(newdata[41]);
          $('#selkelompok_pasien').val(newdata[43]).prop('checked',true);
          $('#seljenis_id_sivitas').val(newdata[44]).prop('checked',true);
          $('#txtno_id_sivitas').val(newdata[45]);
          $('select#selfakultas').val(newdata[46]).trigger('change');
          $('select#seljurusan').val(newdata[47]).trigger('change');
          $('#FAKULTASHIDDEN').val(newdata[46]).trigger('change');
          $('#JURUSANHIDDEN').val(newdata[47]).trigger('change');
        
          let a = $('input:radio[name=selgender]:checked').val(); 
          let b = $('select#selstatus_kawin').val();
        
          if (newdata[10]=='L' && newdata[13]=='2') {  
            $('#nama_pasangan').show().text('Nama Istri');
            $('#txtnama_pasangan').show().addClass('required');
          } else if ((newdata[10]=='P' && newdata[13]=='2')) {
      
            $('#nama_pasangan').show().text('Nama Suami');
            $('#txtnama_pasangan').show().addClass('required');
          } else {
            $('#nama_pasangan').hide();
            $('#txtnama_pasangan').hide().removeClass('required');
          }
          alert (newdata[43]);
          if (newdata[43]=='1') {
            $('#fkelompok_pasiensivitas').show();
            $('#seljenis_id_sivitas,#txtno_id_sivitas,select#selfakultas').show().addClass('required');
          } else {
            $('#fkelompok_pasiensivitas').hide();
            $('#seljenis_id_sivitas,#txtno_id_sivitas,select#selfakultas').hide().removeClass('required');
          }
       
    
        });
    	}
    });


    $('#txtnegara').hide();
    $('input:radio[name=selwn]').on('change', function (e) {
      e.preventDefault();
      let val = $(this).val();
    //alert(val);
      if(val == 'WNA'){
        $('#txtnegara').show().addClass('required');
      }else{
      $('#txtnegara').hide().removeClass('required');
      }
    });
    $('#fkelompok_pasiensivitas').hide();
    $('input:radio[name=selkelompok_pasien]').on('change', function (e) {
      e.preventDefault();
      let val = $(this).val();
    //alert(val);
      if(val == '1'){
        $('#fkelompok_pasiensivitas').show();
        $('#seljenis_id_sivitas,#txtno_id_sivitas,select#selfakultas').addClass('required');
      }else{
        $('#fkelompok_pasiensivitas').hide();
        $('#seljenis_id_sivitas,#txtno_id_sivitas,select#selfakultas').removeClass('required');
      }
    });

    $('input#pasien_is_pj').on('change',function() {
      let val1 = $('input#pasien_is_pj:checked');
      let jk = $('input:radio[name=selgender]:checked').val();
    
      if (val1.val()=='1') {
        
        $('#txtnama_pj').val($('#txtnama').val());
        $('input:radio[name=selgender_pj][value='+jk+']').prop('checked',true);
        $('#txttgl_lahir_pj').val($('#txttgl_lahir').val());
        $('#selhubungan_pj').val('37').trigger('change');
        $('#txtalamat_pj').val($('#txtalamat').val());
        $('#txthp_pj').val($('#txtno_hp').val());
        $('#txttelp_pj').val($('#txtno_telp').val());
        $('#selpekerjaan_pj').val($('#selpekerjaan').val()).trigger('change');
       
        
      } else {
        
        $('#txtnama_pj').val('');
        $('input:radio[name=selgender_pj]').prop('checked',false);
        $('#txttgl_lahir_pj').val('');
        $('#selhubungan_pj').val('').trigger('change');
        $('#txtalamat_pj').val('');
        $('#txthp_pj').val('');
        $('#txttelp_pj').val('');
        $('#selpekerjaan_pj').val('').trigger('change');
        
      }
      
    });
  
    $('#vlookup').hide(); 
   
    $("#selprovinsi").on('blur change',function(){  
        let selectValues = $("#selprovinsi").val();
        let kotaHidden = $("#KOTAHIDDEN").val();
        let kecHidden = $("#KECAMATANHIDDEN").val();
        let kelHidden = $("#KELURAHANHIDDEN").val();
        let posting = $.post('<?=base_url()?>ajaxload/lokasi',{kdprov:selectValues, kdkota:kotaHidden, kdkec:kecHidden,kdkel:kelHidden,  load_kota:'true'});
        posting.done(function(data){
          $('#kotapilih').html(data);
          $('select#selkota').val(kotaHidden);
          $('select#selkota').trigger('change');
          
         
         $('#kecamatanpilih').html("<select name=\"selkecamatan\" class=\"select2 form-control input-sm required\" title=\"*\" id=\"selkecamatan\"><option value=\"\"> [Pilih Kecamatan]</option></select>");
          $('#kelurahanpilih').html("<select name=\"selkelurahan\" class=\"select2 form-control input-sm required\" title=\"*\" id=\"selkelurahan\"><option value=\"\"> [Pilih Kelurahan] </option></select>"); 
        });
    });

    $("select#selfakultas").on('blur change',function(){  
        let selectValues = $("select#selfakultas").val();
        let posting = $.post('<?=base_url()?>ajaxload/jurusan',{kdfakultas:selectValues, load_jurusan:'true'});
        posting.done(function(data){
          $('#jurusanpilih').html(data);
       
        });
    });
  
  $( "#txttgl_lahir" ).on("input change", function() {
    let tgllahire =  $( this ).prop("value");
    calage1(tgllahire,"txtumur");
  });    
 
		
		
  $('a#lihat_pasienrajal').on('click',function(){
    popUp('<?=base_url()?>registrasi/datapasienrawatjalan');
  });
	
  }); //e : doc ready  
	
function stopRKey(evt) {
  var evt = (evt) ? evt : ((event) ? event : null);
  var node = (evt.target) ? evt.target : ((evt.srcElement) ? evt.srcElement : null);
  if ((evt.keyCode == 13) && (node.type=="text"))  {return false;}
}
document.onkeypress = stopRKey;
</script>
<?= $this->endSection() ?>