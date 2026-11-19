<?php
$array_items = array('register_nomr' => '', 'register_norawat' => '', 'register_nama' => '','PENJAMIN'=>'');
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
      .row { margin-bottom: 1px;}
    </style>

<section class="content">
  <div class="card card-outline card-info">
    <div class="card-header">
      <h3 class="card-title"><i class="fa fa-book-medical"></i> Pendaftaran Pasien</h3>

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
          
        <form role="form" class="form-horizontal" name="myform" id="myform" action="<?=base_url('registrasi/pendaftaran_penunjang_save')?>" method="post">
          <div class="row">
            <div class="col-md-6">
              <div class="card card-outline card-secondary">
                <div class="card-body">
                  <div class="form-group row">
                    <label class="col-sm-3 col-form-label font-weight-normal">Tgl Kunjungan</label>
                    <div class="col-sm-6">
                    <?php echo text_date('txttgl_kunjungan',''.date('d-m-Y').'','10','required','[dd-mm-yyyy]'); ?>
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
                    <label class="col-sm-3 col-form-label font-weight-normal">Nama</label>
                    <div class="col-sm-9">
                      <input type="txtnama1" class="form-control form-control-sm" id="txtnama1" placeholder="" disabled>
                    </div>
                   
                  </div>
                 <div class="form-group row">
                    <label class="col-sm-3 col-form-label font-weight-normal">Foto :</label>
                    <div class="col-sm-4">
                       <div id="photopasien"></div>
                   
                     </div>
                     <div class="col-sm-4">
                        <div id="hutangpasien"></div>
                   
                     </div>
                     <hr class="m-1">
                      <div id="div-antrean">
                        <div class="form-group row mb-0">
                            <div class="col-4">
                                <label class="my-label">Antrian</label>
                                <div class="input-group">
                                    <input type="hidden" id="id_antrian" value="">
                                    <input class="form-control form-control-sm" type="text" name="txt_noantrian" id="txt_noantrian" value="" style="text-transform:uppercase; font-weight:bold;">
                                    <div class="input-group-append">
                                        <button class="btn btn-info btn-sm" type="button" id="btn-cari-antrian"><i class="fas fa-search"></i> Cari</button>
                                    </div>
                                </div>
                            </div>
                            <div class="col-2"><label class="my-label"><small>Ambil</small></label> <input class="form-control form-control-sm" type="text" name="txt_ambilantrian" id="txt_ambilantrian" title="Waktu ambil antrian" value="08:18" readonly=""></div>
                            <div class="col-2"><label class="my-label"><small>Panggil</small></label> <input class="form-control form-control-sm" type="text" name="txt_panggilantrian" id="txt_panggilantrian" title="Waktu panggil antrian" value="08:18" readonly=""></div>
                            <div class="col-3"><label class="my-label"><small>Selisih</small></label> <input class="form-control form-control-sm" type="text" name="txt_selisihantrian" id="txt_selisihantrian" title="Selisih Waktu" value="0" readonly=""></div>
                        </div>
                        <div class="form-group row" style="display:none;">
                            <label class="col-3 my-label">Nomor Reservasi</label>
                            <div class="col-4">
                                <input type="text" name="txt_noreservasi" id="txt_noreservasi" class="form-control form-control-sm" value="" readonly="">
                                <input name="txt_kodebooking" id="txt_kodebooking" type="hidden">
                            </div>
                            <div class="col-5">
                                <div class="custom-control custom-checkbox d-inline">
                                    <input class="custom-control-input" type="checkbox" id="regonline" value="1">
                                    <label for="regonline" class="custom-control-label">Registrasi Online</label>
                                </div>
                            </div>
                        </div>
                       </div>

                  </div> 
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
                       echo $this->simrs->poliklinik_2('',1,'selklinik',$addwhere=' AND JENISPOLY=6');
                      ?>
                    </div>
                  </div>
                  <div class="form-group row">
                    <label class="col-sm-3 col-form-label font-weight-normal">Dokter <?php echo btn_custom_small('btn_alldokter','Semua Dokter','btn btn-xs btn-info',''); ?></label>
                    <div class="col-sm-8">
                      <select name="seldokter" id="seldokter" class="select2 form-control form-control-sm required">
                        <option value=""> [Pilih Dokter] </option>
                      </select>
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
                      echo radio_ya_tidak_1('selkasus_polisi',0,1);
                      ?>
                    </div>
                  </div>
                  <div class="form-group row">
                    <label class="col-sm-3 col-form-label font-weight-normal">Kec. Lalu Lintas</label>
                    <div class="col-sm-8 pt-2">
                      <?php
                      echo radio_ya_tidak_1('selkll',0,1);
                      ?>
                    </div>
                  </div>
                  <div class="form-group row">
                    <label class="col-sm-3 col-form-label font-weight-normal">Catatan</label>
                    <div class="col-sm-8">
                      <?php
                        echo text_('txtcatatan','','100','','[Catatan Tentang Pasien]'); 
                      ?>
                    </div>
                  </div>
                </div>
              </div>
            </div>

          </div>
         
          <!-- s : cara bayar -->
          <div class="row">
            <div class="col-md-6">
              <div class="card card-lightblue">
                  <div class="card-header bg-lightblue disabled">
                    <h3 class="card-title"><i class="fas fa-shield-alt"></i> Cara Bayar & Penjamin</h3>
                    <?=card_element()?>
                  </div>
                  <div class="card-body">
                    <div class="form-group row">
                      <label class="col-sm-3 col-form-label font-weight-normal">Cara Bayar</label>
                      <div class="col-sm-8">
                        <?php
                        echo $this->simrs->penjamin(1,1);
                        ?>
                      </div>
                    </div>
                    <div id="non_umum">
                    <div class="form-group row">
                      <label class="col-sm-3 col-form-label font-weight-normal">No Peserta</label>
                      <div class="col-sm-7">
                        <?php
                        echo  text_satuan('txtno_peserta','','50','','[No Peserta / Kartu]','<i class="fas fa-id-card"></i>');
                        ?>
                         <span class="invalid-feedback" style="display:none;margin-top:-2px;"></span>
                      </div>
                      <div class="col-sm-2" id="cari_no_asuransi">
                      
                        <button class="btn btn-info btn-sm" type="button" id="btncari_no_asuransi"><i class="fas fa-search"></i> Cari</button>
                         
                      </div>
                    </div>
                    <div class="form-group row">
                      <label class="col-sm-3 col-form-label font-weight-normal">COB</label>
                      <div class="col-sm-8">
                        <?php
                        echo radio_ya_tidak_1('selcob',0,'1');
                        ?>
                      </div>
                    </div>
                    <div id="cob">
                      <div class="form-group row">
                     
                        <div class="col-sm-6">
                        <label for="" class="font-weight-normal">Penjamin COB</label>
                          <?php
                           echo  $this->simrs->penjamin_cob();
                          ?>
                        </div>
                        <div class="col-sm-6">
                        <label for="" class="font-weight-normal">No Peserta</label>
                          <?php
                          echo  text_satuan('txtcob_no_peserta_1','','50','','[No Peserta / Kartu]','<i class="fas fa-id-card"></i>');
                          echo   add_error_css_group();
                          ?>
                      
                        </div>
                      </div>
                    
                    </div>
                    </div>
                  </div>  
              </div>
            </div>
       
            <div class="col-md-6">
              <div class="card card-lightblue">
                <div class="card-header bg-lightblue disabled">
                  <h3 class="card-title"><i class="fas fa-link"></i> Rujukan</h3>
                  <?=card_element()?>
                </div>
                  <div class="card-body">
                    <div class="form-group row">
                        <label class="col-sm-3 col-form-label font-weight-normal">Rujukan</label>
                        <div class="col-sm-9">
                          <?php
                            $array_item = jenis_rujukan();
                            echo radio_keyval_simple('selrujukan','1',$array_item,'');
                            //echo  radio_with_text('rujukan','1',$array_item,'');
                          ?>
                        </div>
                    </div>
                    <div id="detail_rujukan">
                      <div class=" form-group row" id="no_kontrol">
                          <label class="col-sm-3 col-form-label font-weight-normal">No. Kontrol</label>
                          <div class="col-sm-7">
                          <?php
                              echo  text_('txtno_kontrol','','50','','[Nomor Kontrol]');
                          ?>
                       
                          </div>
                          <div class="col-sm-2" id="cari_no_kontrol">
                            <button class="btn btn-info btn-sm" type="button" id="btncari_no_kontrol"><i class="fas fa-search"></i> Cari</button>
                          </div>
                      </div>
                      <div class="form-group row">
                        <label class="col-sm-3 col-form-label font-weight-normal" id="label_rujukan">Rujukan Dari</label>
                        <div class="col-sm-9">
                        <?php
                            echo  text_('txtnama_ppk_perujuk','','100','','[Rujukan dari]');
                        ?>
                      
                        </div>
                      </div>
                      <div class="form-group row">  
                        <div class="col-6">
                              <div class="form-group">
                                  <label class="font-weight-normal" title="Tanggal Rujukan">Tanggal</label>
                                
                                  <?php echo text_date('txttgl_rujukan',date('d-m-Y'),'10','','[Tanggal Rujukan]'); ?>
                              </div>
                        </div>
                        <div class="col-6">
                          <div class="form-group">
                            <label class="font-weight-normal" title="Nomor Rujukan">Nomor Rujukan</label>
                            <?php
                                echo  text_('txtno_rujukan','','50','','[Nomor Rujukan]');
                            ?>
                          </div>
                        </div>
                      </div>
                      <div class="form-group row">  
                        <div class="col-6">
                          <div class="form-group">
                            <label class="font-weight-normal" title="Kode PPK">Kode PPK</label>
                            <?php
                                echo  text_('txtkode_ppk','','100','','[Kode PPK]');
                            ?>
                          </div>
                        </div>
                        <div class="col-6">
                        <div class="form-group">
                            <label class="font-weight-normal" title="Diagnosa Awal">Diagnosa Awal</label>
                            <?php
                                echo  text_('txtdiag_awal','','200','','[Diagnosa Awal]');
                            ?>
                          </div>
                          </div>
                      </div>
                      <div class="form-group row">  
                        <label class="col-sm-3 col-form-label font-weight-normal">Keterangan Rujukan</label>
                        <div class="col-sm-9">
                        <?php
                            echo  text_('txtketerangan_rujukan','','100','','[Keterangan Rujukan]');
                        ?>
                        </div>
                      </div>   
                    </div>  
                  </div>
                                                
                                              
              </div>
            </div> 
          </div>
      
          <!-- e : cara bayar -->
          <!-- s : identitas pasien -->
          <div class="row">
            <div class="col-md-6">
              <div class="card card-lightblue">
                <div class="card-header bg-lightblue">
                  <h3 class="card-title"><i class="fa fa-user-md"></i> Identitas Pasien</h3>
                  <?=card_element()?>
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
                     
                      echo text_date('txttgl_lahir','','10','required','dd-mm-yyyy');
                      echo   add_error_css_group();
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
                     echo add_error_css_group();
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
            <div class="col-md-6">
              <div class="card card-lightblue ">
              <div class="card-header bg-lightblue">
                  <h3 class="card-title">Alamat Pasien</h3>
                  <?=card_element()?>
                </div>
                <div class="card-body">
                  <div class="form-group row">
                    <label class="col-sm-3 col-form-label font-weight-normal">No. KTP / NIK</label>
                    <div class="col-sm-9">
                     <?php
                     echo text_('txtnik','','100','required','[No KTP / NIK]') 
                     ?>
                    </div>
                    <!-- <div class="col-sm-2" id="cari_no_ktp">
                      
                      <button class="btn btn-info btn-sm" type="button" id="btncari_no_ktp"><i class="fas fa-search"></i> Cari</button>
                       
                    </div> -->
                  </div>
                  <div class="form-group row">
                    <label class="col-sm-3 col-form-label font-weight-normal">Alamat Domisili</label>
                    <div class="col-sm-8">
                     <?php
                     echo text_('txtalamat','','200','required','[Alamat Domisili Pasien]') 
                     ?>
                    </div>
                    <div class="col-sm-1" id="btncopy_alamat">
                      
                      <button class="btn btn-default btn-sm" type="button" id="btncopy_alamat"><i class="fas fa-arrow-down"></i></button>
                       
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
                      <select name="selkota" id="selkota" class="required select2 form-control form-control-sm">
                          <option value="0">-</option>
                      </select>
                    </div>
                    </div>
                   
                  </div>
                  <div class="form-group row">
                    <label class="col-sm-3 col-form-label font-weight-normal">Kecamatan</label>
                    <div class="col-sm-9">
                      <div id="kecamatanpilih"><select name="selkecamatan" id="selkecamatan" class="required select2 form-control form-control-sm">
                          <option value="0">-</option>
                      </select></div>
                    </div>
                   
                  </div>
                  <div class="form-group row">
                    <label class="col-sm-3 col-form-label font-weight-normal">Kelurahan</label>
                    <div class="col-sm-9">
                      <div id="kelurahanpilih"><select name="selkelurahan" id="selkelurahan" class="required select2 form-control form-control-sm">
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
              <div class="card card-outline card-warning">
                <div class="card-header">
                  <h3 class="card-title">Penanggung Jawab</h3>
                  <?=card_element()?>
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
                     echo text_('txtnama_pj','','100','','[Nama Penanggung Jawab]');
                     ?>
                    </div>
                   
                  </div>
                
                 
                  <div class="form-group row">
                    <label class="col-sm-3 col-form-label font-weight-normal">Hubungan dengan Pasien</label>
                    <div class="col-sm-9">
                    <?php
                    echo $this->simrs->hubungan_dengan_pasien('','','selhubungan_pj');
                    ?>
                       
                    </div>
                   
                  </div>
                  <div class="form-group row">
                    <label class="col-sm-3 col-form-label font-weight-normal">Alamat PJ</label>
                    <div class="col-sm-9">
                     <?php
                     echo text_('txtalamat_pj','','100','','[Alamat Penanggung Jawab]') 
                     ?>
                    </div>
                   
                  </div>
                  <div class="form-group row">
                    <label class="col-sm-3 col-form-label font-weight-normal">No. HP</label>
                    <div class="col-sm-9">
                     <?php
                     echo text_number('txthp_pj','','100','','[No. HP]') 
                     ?>
                    </div>
                   
                  </div>
                
                
                
                
                </div>
              </div>
            </div>

          </div>
           <!-- e : identitas pasien -->
          
            
            <div class="text-left p-2 sticky-save-button">
            <input type="hidden" name="stop_daftar" id="stop_daftar">
                <?php
                echo btn_submit();
               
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
  $('form#myform').validate({  
   
  errorPlacement: function(error, element) {
    if (element.attr('name') == 'txttgl_lahir' || element.attr('name') == 'txtno_peserta' || element.attr('name') == 'selgender') {
      error.appendTo(element.parent().next('.invalid-feedback'));
      element.parent().next('.invalid-feedback').show();
      error.appendTo(element.closest('.form-group').find('.invalid-feedback'));
      element.closest('.form-group').find('.invalid-feedback').show();
    } else {
      error.insertAfter(element);
    }
  }
  });
  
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
		$( "#txttgl_kunjungan,#txttgl_lahir,#txttgl_rujukan,#txttgl_daftar,#txttgl_lahir_pj" ).datepicker({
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
        $('#selkelurahan').val('').trigger('change');
        $('#selkecamatan').val('').trigger('change');
        $('#selkota').val('').trigger('change');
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
        $("input:checkbox[name=pasien_is_pj][value='']").prop('checked',false);
        $('#txtnama_pj').val('');
        // $("input:radio[name=selgender_pj][value='']").prop('checked',false);
        // $('#txttgl_lahir_pj').val('');
        $('#selhubungan_pj').val('').trigger('change');
        $('#txtalamat_pj').val('');
        $('#txthp_pj').val('');
        // $('#txttelp_pj').val('');
        // $('#selpekerjaan_pj').val('').trigger('change');
        // $("input:radio[name=selkelompok_pasien][value='']").prop('checked',false);
        $("input:checkbox[name=pasien_is_pj]").prop('checked',false);
      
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
          $('select#selpenjamin').val(newdata[6]).trigger('change');
          $('#txttempat_lahir').val(newdata[7]);
          // Safely parse tanggal lahir (newdata[8]) if present
          let dob = (typeof newdata[8] !== 'undefined' && newdata[8] !== null) ? String(newdata[8]) : '';
          if (dob && dob.length >= 10) {
            let tahun = dob.substr(0,4);
            let bulan = dob.substr(5,2);
            let hari = dob.substr(8,2);
            $('#txttgl_lahir').val(hari+"-"+bulan+"-"+tahun);
          } else {
            $('#txttgl_lahir').val('');
          }
          $('#txtumur').val(newdata[9]);
          /*$('#selgender').val(newdata[10]).prop('checked',true);*/
          $("input:radio[name=selgender][value="+newdata[10]+"]").prop('checked',true);
          $('#selwn').val(newdata[11]).prop('checked',true);
          $('#txtnegara').val(newdata[12]);
          $('#selstatus_kawin').val(newdata[13]).trigger('change');
          $('#txtnama_pasangan').val(newdata[14]);
          $('#selpendidikan').val(newdata[15]).trigger('change');
          $('select#selsuku').val(newdata[16]).trigger('change');
          $('select#selbahasa').val(newdata[17]).trigger('change');
          $('#selagama').val(newdata[18]).trigger('change');
          $('#selcacat').val(newdata[19]).trigger('change');
          $('#selpekerjaan').val(newdata[20]).trigger('change');
          $('#txtnik').val(newdata[21]);
          $('#txtalamat').val(newdata[22]);
          $('#txtalamat_ktp').val(newdata[23]);
         
          $('#KOTAHIDDEN').val(newdata[25]);
          $('#KECAMATANHIDDEN').val(newdata[26]);
		      $('#KELURAHANHIDDEN').val(newdata[27]);

          $('select#selprovinsi').val(newdata[24]).trigger('change');
          $('select#selkota').val(newdata[25]).trigger('change');
		      $('select#selkecamatan').val(newdata[26]).trigger('change');
          $('select#selkelurahan').val(newdata[27]).trigger('change');
         
          $('#txtno_hp').val(newdata[28]);
          $('#txtno_telp').val(newdata[29]);
          $('#txtayah').val(newdata[30]);
          $('#txtibu').val(newdata[31]);
          $('#selpekerjaan_ortu').val(newdata[32]).trigger('change');
          $('#txtnama_pj').val(newdata[33]);
          // $("input:radio[name=selgender_pj][value="+newdata[34]+"]").prop('checked',true);
          // let tahun1 = newdata[35].substr(0,4);
          // let bulan1 = newdata[35].substr(5,2);
          // let hari1 = newdata[35].substr(8,2);
          // $('#txttgl_lahir_pj').val(hari1+"-"+bulan1+"-"+tahun1);
          $('#selhubungan_pj').val(newdata[36]).trigger('change');
          $('#txtalamat_pj').val(newdata[37]);
          $('#txthp_pj').val(newdata[38]);
          // $('#txttelp_pj').val(newdata[39]);
          // $('#selpekerjaan_pj').val(newdata[40]).trigger('change');
          $('#txtno_peserta').val(newdata[41]);
          $('#photopasien').html(newdata[42]);
          // $("input:radio[name=selkelompok_pasien][value="+newdata[43]+"]").prop('checked',true);
        
          if (newdata[43]=='1') {
            $("input:checkbox[name=pasien_is_pj]").prop('checked',true);
          } else {
            $("input:checkbox[name=pasien_is_pj]").prop('checked',false);
          }
        
          $('#hutangpasien').html(newdata[44]);
         
          
          //alert(newdata[48]);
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
          //alert (newdata[43]);
         
    
        });
    	}
    });


    $('#txtnegara').hide();
    $('input:radio[name=selwn]').on('change', function (e) {
      e.preventDefault();
      let val = $('input:radio[name=selwn]:checked').val();
    //alert(val);
      if(val == 'WNA'){
        $('#txtnegara').show().addClass('required');
      }else{
      $('#txtnegara').hide().removeClass('required');
      }
    });
  
    $('#cob').hide();
    $('input:radio[name=selcob]').on('change', function () {
      const val = $(this).val();
      $('#cob').toggle(val === '1');
      $('#selcob_penjamin_1,#txtcob_no_peserta_1').toggleClass('required', val === '1');
    });

    //s: rujukan 
    var tmp_rujukan = '';
    var tmp_kode_ppk = '';
    var tmp_norujukan = '';
    $('#detail_rujukan').hide();
    $('input:radio[name=selrujukan]').on('change', function (e) {
      e.preventDefault();
      $("#txt_nokontrol").removeClass("required");
      if (tmp_rujukan != '') {
          $("#txtnama_ppk_perujuk").val(tmp_rujukan);
      }
      if (tmp_kode_ppk != '') {
          $("#txtkode_ppk").val(tmp_kode_ppk);
      }
      if (tmp_norujukan != '') {
          $("#txtno_rujukan").val(tmp_norujukan);
      }
      var val_rujukan = $(this).val();
      if (val_rujukan != 1) {
          $("#detail_rujukan").show();
          $("#txtnama_ppk_perujuk").show().addClass("required");
          $("#no_kontrol").hide();
          $("#label_rujukan").text("Rujukan dari");
          if (val_rujukan == 2) {
              $("#label_rujukan").text("FKTP");
              $("#txtnama_ppk_perujuk").val('<?=METATITLE?>');
              $("#txtkode_ppk").val('<?=KODE_BPJS?>');
          } else if (val_rujukan == 3) {
              $("#label_rujukan").text("Rumah Sakit");
              $("#txtnama_ppk_perujuk").val('');
              $("#txtkode_ppk").val('');
          } else if (val_rujukan == 4) {
              $("#no_kontrol").show();
              $("#txtno_kontrol").addClass("required");
              $("#txtnama_ppk_perujuk").val('<?=METATITLE?>');
              $("#txtkode_ppk").val('<?=KODE_BPJS?>');
          } else if (val_rujukan == 5) { 
              tmp_rujukan = $("#txtnama_ppk_perujuk").val();
              tmp_kode_ppk = $("#txtkode_ppk").val();
              tmp_norujukan = $("#txtno_rujukan").val();

              $("#txtnama_ppk_perujuk").val('<?=METATITLE?>');
              $("#txtkode_ppk").val('<?=KODE_BPJS?>');
              $.get('<?=base_url()?>' + 'registrasi/getno_rujukaninternal').done(function(data) {
                  //console.log(data);
                  $("#txtno_rujukan").val('');
              });
          }
      } else {
        $("#detail_rujukan").hide();
        $("#txtnama_ppk_perujuk").hide().removeClass("required");
      }          
    });  
    //e: rujukan

    //s: penjamin
    $('#non_umum').hide(); $('#cari_no_asuransi').hide();
    $('select#selpenjamin').on('blur change',function() {
      const val_penjamin = $(this).val();
      if (val_penjamin!=1 && val_penjamin!=3) {
        $('#non_umum').show();
        $('#cari_no_asuransi').hide();
        $('#txtno_peserta').removeClass('required');
        if (val_penjamin==2) {
          $('#txtno_peserta').addClass('required');
          $('#cari_no_asuransi').show();
        }
      } else {
        $('#non_umum').hide();
        $('#txtno_peserta').removeClass('required');
        $('#cari_no_asuransi').hide();
      }
    });  
    //e:penjamin

    $('input#pasien_is_pj').on('change',function() {
      let val1 = $('input#pasien_is_pj:checked');
      // let jk = $('input:radio[name=selgender]:checked').val();
    
      if (val1.val()=='1') {
        
        $('#txtnama_pj').val($('#txtnama').val());
        // $('input:radio[name=selgender_pj][value='+jk+']').prop('checked',true);
        // $('#txttgl_lahir_pj').val($('#txttgl_lahir').val());
        $('#selhubungan_pj').val('37').trigger('change');
        $('#txtalamat_pj').val($('#txtalamat').val());
        $('#txthp_pj').val($('#txtno_hp').val());
        // $('#txttelp_pj').val($('#txtno_telp').val());
        // $('#selpekerjaan_pj').val($('#selpekerjaan').val()).trigger('change');
       
        
      } else {
        
        $('#txtnama_pj').val('');
        // $('input:radio[name=selgender_pj]').prop('checked',false);
        // $('#txttgl_lahir_pj').val('');
        $('#selhubungan_pj').val('').trigger('change');
        $('#txtalamat_pj').val('');
        $('#txthp_pj').val('');
        // $('#txttelp_pj').val('');
        // $('#selpekerjaan_pj').val('').trigger('change');
        
      }
      
    });
  
    $('#vlookup').hide(); 
   
    $(document).on('blur change',"#selprovinsi",function(){  
        var selectValues = $("#selprovinsi").val();
        var kotaHidden = $("#KOTAHIDDEN").val();
        var kecHidden = $("#KECAMATANHIDDEN").val();
        /*var kelHidden = $("#KELURAHANHIDDEN").val();*/
        var posting = $.post('<?=base_url()?>ajaxload/lokasi',{kdprov:selectValues, kdkota:kotaHidden, kdkec:kecHidden,  load_kota:'true'});
        posting.done(function(data){
          $('#kotapilih').html(data);
          $('select#selkota').val(kotaHidden).trigger('change');
          //$('select#selkota').trigger('change');
         
         $('#kecamatanpilih').html("<select name=\"selkecamatan\" class=\"form-control input-sm required\" title=\"[Pilih Kecamatan]\" id=\"selkecamatan\"><option value=\"0\"> - </option></select>");
          $('#kelurahanpilih').html("<select name=\"selkelurahan\" class=\"form-control input-sm required\" title=\"[Pilih Kelurahan]\" id=\"selkelurahan\"><option value=\"0\"> - </option></select>"); 
        });
    });

  $( "#txttgl_lahir" ).on("input change", function() {
    let tgllahire =  $( this ).prop("value");
    calage1(tgllahire,"txtumur");
  });    
  
  
		
  $('a#lihat_pasienrajal').on('click',function(){
    popUp('<?=base_url()?>registrasi/datapasienrawatjalan');
  });

  
  $('select#selklinik').on('change',function(){
    var poly = $(this).val();
    var hari = '<?=dateformatindo(date('Y-m-d'),13)?>';
    var posting = $.post('<?=base_url()?>ajaxload/load_alldokter_perday',{hari:hari,poly:poly,load_dokter:true});
        posting.done(function(data){
          $('#seldokter').html(data);
       
        });
  });
  $('#btn_alldokter').on('click',function(){
    var posting = $.post('<?=base_url()?>ajaxload/load_alldokter',{load_alldokter:'true'});
        posting.done(function(data){
          $('#seldokter').html(data);
       
        });
  });

  $('#btn-cari-antrian').on('click',function(){
    open_modal('Cari Antrean','<?=base_url()?>registrasi/cariantrean','<img src="<?=IMG_URL?>loading_1.gif">');
  });  

  $('#btncari_no_asuransi').on('click',function(){
    open_modal('Pencarian No Peserta BPJS','<?=base_url()?>registrasi/carino_bpjs','<img src="<?=IMG_URL?>loading_1.gif">');
  }); 

  $('#btncari_no_kontrol').on('click',function(){
    open_modal('Pencarian No Kontrol','<?=base_url()?>registrasi/carino_kontrol','<img src="<?=IMG_URL?>loading_1.gif">');
  }); 

  $('#btncopy_alamat').on('click',function(){
    const val_alamat = $('input#txtalamat').val();
    $('input#txtalamat_ktp').val(val_alamat);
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