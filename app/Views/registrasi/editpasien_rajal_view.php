<?php
use App\Models\Mapp;
use App\Models\Mreg;
use App\Helpers\BpjsHelper;
use App\Libraries\Lsimrs;
$this->request = \Config\Services::request();
$this->mapp = new Mapp();
$this->mreg = new Mreg();
$this->simrs = new Lsimrs();
$this->bpjshelper = new BpjsHelper();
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
      <h3 class="card-title">Edit Data Pasien Rajal</h3>

      <?=card_element()?>
    </div>
    <div class="card-body">
    
        <form role="form" class="form-horizontal" name="myform" id="myform" action="<?=base_url('registrasi/save_editpasien_rajal')?>" method="post">
        <?= hidden_('txtidxdaftar',$row[0]['IDXDAFTAR']) ?>
        <?= hidden_('txtidxpasien',$row[0]['IDXPASIEN']) ?>
        <?= hidden_('txtnorawat',$row[0]['NORAWAT']) ?>
        <div class="row">
            <div class="col-md-6">
              <div class="card card-outline card-secondary">
                <div class="card-body">
                  <div class="form-group row">
                    <label class="col-sm-3 col-form-label font-weight-normal">Tgl Kunjungan</label>
                    <div class="col-sm-6">
                    <?php echo text_date('txttgl_kunjungan',dateformatindo($row[0]['TGLREG'],71), '10','required','[dd-mm-yyyy]'); ?>
                    </div>
                    <div class="col-sm-3">
                    <?php echo text_('start_daftar',date('H:i:s', strtotime($row[0]['JAMREG'])), '20','required','[HH:mm:ss]'); ?>
                    </div>
                  </div>
                  <div class="form-group row">
                    <label class="col-sm-3 col-form-label font-weight-normal">Kunjungan</label>
                    <div class="col-sm-8">
                      <?php
                        $array_item = jenis_kasus();
                        echo radio_keyval('selstatus_pasien',$row[0]['PASIENBARU'],$array_item,'required selstatus_pasien');
                        echo hidden_('PASIENBARU',$row[0]['PASIENBARU']);
                      ?>
                    </div>
                  </div>
                  <div class="form-group row">
                    <label class="col-sm-3 col-form-label font-weight-normal">No MR</label>
                    <div class="col-sm-3">
                        <?php echo text_readonly('txtnomr',$row[0]['NOMR'],'20','required','[No MR]'); 
                        echo hidden_('txtID',$row[0]['IDXPASIEN']);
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
                      <input type="txtnama1" value="<?= $row[0]['NAMA'] ?>" class="form-control form-control-sm hurufbesar" id="txtnama1" placeholder="" disabled>
                    </div>

                  </div>
                 <div class="form-group row">
                    <label class="col-sm-3 col-form-label font-weight-normal">Foto :</label>
                    <div class="col-sm-6">
                       <div id="photopasien"></div>
                   
                     </div>
                     <div class="col-sm-6">
                        <div id="hutangpasien"></div>
                   
                     </div>
                     <hr class="m-1">
                      <div id="div-antrean">
                        <div class="form-group row mt-1">
                            <div class="col-4">
                                <label class="my-label">Antrean</label>
                               <?=text_button_readonly('txt_noantrian',@$row[0]['NO_ANTREAN'],'20','required text-uppercase','[No Antrean]','btncari_antrian','<i class="fa fa-search"> Cari </i>')?>
                              
                                <?=hidden_('txt_idantrian',@$row[0]['ID_ANTREAN']) ?> 
                            </div>
                            <div class="col-2"><label class="my-label"><small>Ambil</small></label> <?=text_simple_size_readonly('txt_ambilantrian',date_empty_1970($row[0]['JAM_AMBIL']),'50','','') ?></div>
                            <div class="col-2"><label class="my-label"><small>Panggil</small></label> <?=text_simple_size_readonly('txt_panggilantrian',date_empty_1970($row[0]['JAM_PANGGIL']),'50','','') ?></div>
                            <div class="col-3"><label class="my-label"><small>Selisih</small></label> <?=text_simple_size_readonly('txt_selisihantrian',$row[0]['SELISIH_PANGGIL'],'50','','') ?></div>
                        </div>
                      </div>  
                      <div class="form-group row mt-2">
                          <div class="col-12">
                              <div class="custom-control custom-checkbox mr-2 ">
                                <?php $isChecked = (isset($row[0]['ISRESERVASI']) && $row[0]['ISRESERVASI'] == 1); ?>
                                <input class="custom-control-input" type="checkbox" name="regonline" id="regonline" value="1" <?= $isChecked ? 'checked' : '' ?>>
                                  <label for="regonline" class="custom-control-label font-weight-normal">Apakah Melalui Reservasi?  </label>
                              </div>
                              
                          </div>
                      </div>
                      <div id="noreservasi" style="display: none;"> 
                        <div class="mt-1 row">   
                            <div class="col-5 mt-2">
                              <?php 
                                $array_item = jenis_reservasi();
                                echo select_keyval('seljenis_reservasi',$row[0]['JENIS_RESERVASI'],$array_item,'','Jenis Reservasi');                              
                              ?>  
                            </div> 
                            <div class="col-7">
                              <label class="my-label font-weight-normal">Kode Reservasi</label>
                                <?=text_button('txt_noreservasi',$row[0]['KODE_RESERVASI'],'20',' ','[Kode Reservasi]','btncari_reservasi','<i class="fa fa-search"> Cari </i>')?>
                                <?=hidden_('txt_idreservasi','') ?> 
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
                       echo $this->simrs->poliklinik_2($row[0]['KDPOLY'],1,'selklinik',' AND JENISPOLY!=6');
                      ?>
                    </div>
                  </div>
                  <div class="form-group row">
                    <label class="col-sm-3 col-form-label font-weight-normal">Dokter <?php echo btn_custom_small('btn_alldokter','Semua Dokter','btn btn-xs btn-info',''); ?></label>
                    <div class="col-sm-8">
                      <!-- <select name="seldokter" id="seldokter" class="select2 form-control form-control-sm required">
                        <option value=""> [Pilih Dokter] </option> -->
                        <?=$this->simrs->get_alldokter($row[0]['KDDOKTER'],1) ?>
                      <!-- </select> -->
                    </div>
                  </div>
               
                  <div class="form-group row">
                    <label class="col-sm-3 col-form-label font-weight-normal">Transportasi</label>
                    <div class="col-sm-8">
                    <?php
                        $array_item = jenis_transportasi();
                        echo  radio_with_text('transportasi',$row[0]['TRANSPORTASI_DATANG'],$array_item,'');
                      ?>
                    </div>
                  </div>
                  <div class="form-group row">
                    <label class="col-sm-3 col-form-label font-weight-normal">Kasus Polisi</label>
                    <div class="col-sm-8 pt-2">
                      <?php
                      echo radio_ya_tidak_1('selkasus_polisi',$row[0]['KASUS_POLISI'],1);
                      ?>
                    </div>
                  </div>
                  <div class="form-group row">
                      <div class="col-sm-5 col-form-label font-weight-bold">
                        <?php echo checkbox_('selkll', $row[0]['KLL'], ['LAKA LANTAS' => '1'], ''); ?>
                      </div>
                  </div>
                    <div id="lakalantas" style="display: none;">
                          <div class="row mt-1">
                              <label class="col-sm-3 col-form-label font-weight-normal">Lakalantas </label>
                              <div class="col-sm-6">
                                  <?php echo select_keyval('sellakalantas',$row[0]['JENIS_KLL'],$this->bpjshelper->lakalantas(),'','Lakalantas'); ?>
                              </div>
                          </div>
                          <div class="row mt-1">
                              <label class="col-sm-3 col-form-label font-weight-normal">Tgl Laka</label>
                              <div class="col-sm-6">
                                  <?php echo text_date('txttgl_laka',date_empty_1970($row[0]['TGL_KLL']),'20','','[dd-mm-yyyy]'); echo   add_error_css_group(); ?>
                                  
                              </div>
                          </div>
                          <div class="row mt-1">
                              <label class="col-sm-3 col-form-label font-weight-normal">No. LP</label>
                              <div class="col-sm-5">
                                  <?php echo text_('txtno_lp',$row[0]['NOLP_KLL'],'50','','[Nomor LP]'); ?>
                              </div>
                          </div>
                          <div class="form-group row mt-1">
                              <label class="col-sm-3 col-form-label font-weight-normal">Keterangan</label>
                              <div class="col-sm-9">
                                  <?php echo textarea_('txtket_laka',$row[0]['KETERANGAN_KLL'],'200','','[Keterangan]'); ?>
                              </div>
                          </div>
                          <div class="row mt-1">
                              <label class="col-sm-3 col-form-label font-weight-normal">Suplesi</label>
                              <div class="col-sm-3 mt-1">
                                  <?php echo radio_keyval('selsuplesi', $row[0]['SUPLESI_KLL'] ?? '0', ['Tidak' => 0, 'Ya' => 1],'','Suplesi'); ?>
                              </div>
                              <label class="col-sm-3 col-form-label font-weight-normal">No. Suplesi</label>
                              <div class="col-sm-3">
                                  <?php echo text_('txtno_suplesi', $row[0]['NOSUPLESI_KLL'] ?? '', '20','','[Nomor Suplesi]'); ?>
                              </div>
                          </div>
                          <div class="row mt-1">
                              <label class="col-sm-3 col-form-label font-weight-normal">Lokasi Laka</label>
                              <div class="col-sm-3">
                                  <select name="selprovinsi_kll" id="selprovinsi_kll" class="select2 form-control form-control-sm">
                                      <option value="">[Pilih Provinsi]</option>
                                      <?php
                                      $qprov = $this->mapp->qprovinsi(0);
                                      foreach ($qprov->getResultArray() as $rprov) {
                                      $sel_prov_kll = (isset($row[0]['IDPROVINSI_KLL']) && $row[0]['IDPROVINSI_KLL'] == $rprov['IDPROVINSI']) ? ' selected' : '';
                                      echo '<option value="'.$rprov['IDPROVINSI'].'"'.$sel_prov_kll.'>'.$rprov['NAMAPROVINSI'].'</option>';
                                      }
                                      ?>
                                  </select>
                                  <input value="<?php echo $row[0]['IDKOTA_KLL'] ?? ''; ?>" type="hidden" name="KOTAHIDDEN_KLL" id="KOTAHIDDEN_KLL" >
                                  <input value="<?php echo $row[0]['IDKECAMATAN_KLL'] ?? ''; ?>" type="hidden" name="KECAMATANHIDDEN_KLL" id="KECAMATANHIDDEN_KLL" >
                              </div>
                              <div class="col-sm-3">
                                  <div id="kotapilih_kll"><select name="selkota_kll" id="selkota_kll" class="select2 form-control form-control-sm">
                                          <option value="0">-</option>
                                  </select></div>
                              </div>
                              <div class="col-sm-3">
                                  <div id="kecamatanpilih_kll"><select name="selkecamatan_kll" id="selkecamatan_kll" class="select2 form-control form-control-sm">
                                      <option value="0">-</option>
                                  </select></div>
                              </div>
                          </div>
                      </div>
                  <div class="form-group row mt-2">
                    <label class="col-sm-3 col-form-label font-weight-normal">Catatan</label>
                    <div class="col-sm-8">
                      <?php
                        echo text_('txtcatatan',$row[0]['CATATAN'],'100','','[Catatan Tentang Pasien]'); 
                      ?>
                    </div>
                  </div>
                </div>
              </div>
            </div>

          </div>
         
          <!-- s : cara bayar -->
       <?php include APPPATH.'Views/registrasi/forms/inc.cara_bayar_edit.php'; ?>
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
                     echo text_('txtnama',$row[0]['NAMA'],'255','required hurufbesar','[Nama Lengkap Pasien]') 
                     ?>
                    </div>
                    <div class="col-sm-3">
                      <?php
                      $array_item = jenis_title();
                      echo select_('seltitle',$row[0]['TITLE'],$array_item,'required','Title');
                      ?>
                         </div>
                  </div>
                  <div class="form-group row">
                    <label class="col-sm-3 col-form-label font-weight-normal">Tempat, Tgl Lahir</label>
                    <div class="col-sm-5">
                     <?php
                     echo text_('txttempat_lahir',$row[0]['TEMPAT'],'100','required','[Tempat Lahir]') 
                     ?>
                  
                    </div>
                    <div class="col-sm-4">
                      <?php
                     
                      echo text_date('txttgl_lahir',dateformatindo($row[0]['TGLLAHIR'],71),'10','required','dd-mm-yyyy');
                      echo   add_error_css_group();
                      ?>
                     
                    </div>
                  </div>
                  <div class="form-group row">
                    <label class="col-sm-3 col-form-label font-weight-normal">Umur</label>
                    <div class="col-sm-6">
                      <?php
                      echo text_readonly('txtumur',@$row[0]['UMUR'],'100','required','[Umur]') 
                      ?>
                    </div>
                    
                  </div>
                  <div class="form-group row">
                    <label class="col-sm-3 col-form-label font-weight-normal">Jenis Kelamin</label>
                    <div class="col-sm-6">
                     <?php
                     $array_item = jenis_kelamin();
                     echo radio_keyval('selgender',$row[0]['JENISKELAMIN'],$array_item,'required');
                     echo add_error_css_group();
                     ?>
                    </div>
                   
                  </div>
                  <div class="form-group row">
                    <label class="col-sm-3 col-form-label font-weight-normal">Warga Negara</label>
                    <div class="col-sm-6">
                     <?php
                     $array_item = warganegara();
                     echo radio_('selwn',$row[0]['WARGA_NEGARA'],$array_item,'required');
                     ?>
                    <?=text_('txtnegara',$row[0]['ASAL_WNA'],'100','','[Asal Negara WNA]')?> 
              
                    </div>

                  </div>
                  <div class="form-group row">
                    <label class="col-sm-3 col-form-label font-weight-normal">Status Perkawinan</label>
                    <div class="col-sm-3">
                    <?php
                      $array_item = status_perkawinan();
                      echo select_keyval('selstatus_kawin',$row[0]['STATUS_KAWIN'],$array_item,'required','Status Perkawinan');
                    ?>
                    </div>
                    <label class="col-sm-3 control-label font-weight-normal"><span id="nama_pasangan"></span></label>
                    <div class="col-sm-3">
                    <?=text_('txtnama_pasangan',html_decode($row[0]['ISTRISUAMI']),'100','','[Nama Pasangan]')?>  
                    </div>
                  </div>
                  <div class="form-group row">
                    <label class="col-sm-3 col-form-label font-weight-normal">Pendidikan</label>
                    <div class="col-sm-9">
                    <?php
                      echo $this->simrs->pendidikan($row[0]['PENDIDIKAN']);
                    ?>
                    </div>

                  </div>
                  <div class="form-group row">
                    <label class="col-sm-3 col-form-label font-weight-normal">Suku Bangsa</label>
                    <div class="col-sm-9">
                    <?php
                       $array_item = suku();
                       echo select_('selsuku',$row[0]['SUKU_BANGSA'],$array_item,'select2 required','Suku');
                     ?>
                    </div>
                   
                  </div>
                  <div class="form-group row">
                    <label class="col-sm-3 col-form-label font-weight-normal">Bahasa Dipakai</label>
                    <div class="col-sm-9">
                    <?php
                       $array_item = bahasa();
                       echo select_('selbahasa',$row[0]['BAHASA'],$array_item,'select2 required','Bahasa');
                     ?>
                    </div>
                   
                  </div>
                  <div class="form-group row">
                    <label class="col-sm-3 col-form-label font-weight-normal">Agama</label>
                    <div class="col-sm-9">
                    <?php
                      $array_item = agama();
                      echo select_keyval('selagama',$row[0]['AGAMA'],$array_item,'required','Agama');
                    ?>
                    </div>
                  </div>
                  <div class="form-group row">
                    <label class="col-sm-3 col-form-label font-weight-normal">Cacat Fisik</label>
                    <div class="col-sm-9">
                    <?php 
                        $array_item  = cacat_fisik();
                        echo select_keyval('selcacat',$row[0]['CACAT_FISIK'],$array_item,'required','Cacat Fisik');
                    ?>
                    </div>
                  </div>
                  <div class="form-group row">
                    <label class="col-sm-3 col-form-label font-weight-normal">Pekerjaan</label>
                    <div class="col-sm-9">
                    <?php
                        echo $this->simrs->pekerjaan($row[0]['PEKERJAAN'],'selpekerjaan',1);
                    ?>
                    </div>
                   
                  </div>
                  <div class="form-group row">
                    <label class="col-sm-3 col-form-label font-weight-normal">Nama Ibu</label>
                    <div class="col-sm-9">
                    <?php
                    echo text_('txtibu',$row[0]['NAMA_IBU'],'100','required','[Nama Ibu]') 
                    ?>
                    </div>

                  </div>
                  <div class="form-group row">
                    <label class="col-sm-3 col-form-label font-weight-normal">Nama Ayah</label>
                    <div class="col-sm-9">
                    <?php
                    echo text_('txtayah',@$row[0]['NAMA_AYAH'],'100','','[Nama Ayah]') 
                    ?>
                    </div>
                  </div>
                  <div class="form-group row">
                    <label class="col-sm-3 col-form-label font-weight-normal">Pekerjaan Orang Tua</label>
                    <div class="col-sm-9">
                  <?php
                      echo $this->simrs->pekerjaan($row[0]['PEKERJAAN_ORTU'],'selpekerjaan_ortu',1);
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
                     echo text_('txtnik',$row[0]['NOKTP'],'100','required','[No KTP / NIK]') 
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
                     echo text_('txtalamat',$row[0]['ALAMAT'],'200','required','[Alamat Domisili Pasien]') 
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
                     echo text_('txtalamat_ktp',$row[0]['ALAMAT_KTP'],'200','required','[Alamat Sesuai KTP]') 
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
                          $sel = ($rprov['IDPROVINSI']==$row[0]['IDPROVINSI'])?' selected':'';
                          echo '<option value="'.$rprov['IDPROVINSI'].'" '.$sel.'>'.$rprov['NAMAPROVINSI'].'</option>';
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
                    <select name="selkota" id="selkota" class="select2 form-control form-control-sm required">
                      <option value="">[ Pilih Kota ]</option>
                      <?php
                      $qkota = $this->mapp->qkota_x_propinsi($row[0]['IDPROVINSI']);
                      foreach ($qkota->getResultArray() as $rkota) {
                      $sel = ($row[0]['IDKOTA']==$rkota['IDKOTA'])?' selected':'';
                        echo '<option value="'.$rkota['IDKOTA'].'"'.$sel.'>'.$rkota['NAMAKOTA'].'</option>';
                      }
                      ?>
                    </select>
                    </div>
                    </div>
                   
                  </div>
                  <div class="form-group row">
                    <label class="col-sm-3 col-form-label font-weight-normal">Kecamatan</label>
                    <div class="col-sm-9">
                      <div id="kecamatanpilih">
                      <select name="selkecamatan" id="selkecamatan" class="select2 form-control form-control-sm required">
                        <option value="">[ Pilih Kecamatan ]</option>
                        <?php
                        $qkec = $this->mapp->qkecamatan_x_kota($row[0]['IDKOTA']);
                        foreach ($qkec->getResultArray() as $rkec) {
                        $sel = ($row[0]['IDKECAMATAN']==$rkec['IDKECAMATAN'])?' selected':'';
                          echo '<option value="'.$rkec['IDKECAMATAN'].'"'.$sel.'>'.$rkec['NAMAKECAMATAN'].'</option>';
                        }
                        ?>
                      </select>
                      </div>
                    </div>
                   
                  </div>
                  <div class="form-group row">
                    <label class="col-sm-3 col-form-label font-weight-normal">Kelurahan</label>
                    <div class="col-sm-9">
                      <div id="kelurahanpilih">
                      <select name="selkelurahan" id="selkelurahan" class="select2 form-control form-control-sm required">
                        <option value="">[ Pilih Kelurahan ]</option>
                        <?php
                        $qkel = $this->mapp->qkelurahan_x_kecamatan($row[0]['IDKECAMATAN']);
                        foreach ($qkel->getResultArray() as $rkel) {
                        $sel = ($row[0]['IDKELURAHAN']==$rkel['IDKELURAHAN'])?' selected':'';
                        echo '<option value="'.$rkel['IDKELURAHAN'].'"'.$sel.'>'.$rkel['NAMAKELURAHAN'].'</option>';
                        }
                        ?>
                      </select></div>
                    </div>
                   
                  </div>
                  <div class="form-group row">
                    <label class="col-sm-3 col-form-label font-weight-normal">No. HP</label>
                    <div class="col-sm-9">
                     <?php
                     echo text_number('txtno_hp',$row[0]['NOHP'],'50','required','[No HP]') 
                  
                     ?>
                    </div>
                   
                  </div>
                  <div class="form-group row">
                    <label class="col-sm-3 col-form-label font-weight-normal">No. Telp Lainnya</label>
                    <div class="col-sm-9">
                     <?php
                     echo text_('txtno_telp',$row[0]['NOTELP'],'100','','[No Telp Lainnya]') 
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
                      <?php $sel = ($row[0]['PASIEN_IS_PJ']==1)?' checked':'';  ?>
                      <label class="checkbox-inline font-weight-normal"><input type="checkbox" name="pasien_is_pj" id="pasien_is_pj" value="1" class="simple" <?=$sel?>> PJ adalah Pasien Sendiri</label>
                    </div>
                   
                  </div>
                  <div class="form-group row">
                    <label class="col-sm-3 col-form-label font-weight-normal">Nama PJ</label>
                    <div class="col-sm-9">
                     <?php
                     echo text_('txtnama_pj',$row[0]['PJ_NAMA'],'100','','[Nama Penanggung Jawab]');
                     ?>
                    </div>
                   
                  </div>
                
                 
                  <div class="form-group row">
                    <label class="col-sm-3 col-form-label font-weight-normal">Hubungan dengan Pasien</label>
                    <div class="col-sm-9">
                    <?php
                    echo $this->simrs->hubungan_dengan_pasien($row[0]['PJ_HUBUNGAN'],'','selhubungan_pj');
                    ?>
                       
                    </div>
                   
                  </div>
                  <div class="form-group row">
                    <label class="col-sm-3 col-form-label font-weight-normal">Alamat PJ</label>
                    <div class="col-sm-9">
                     <?php
                     echo text_('txtalamat_pj',$row[0]['PJ_ALAMAT'],'100','','[Alamat Penanggung Jawab]') 
                     ?>
                    </div>
                   
                  </div>
                  <div class="form-group row">
                    <label class="col-sm-3 col-form-label font-weight-normal">No. HP</label>
                    <div class="col-sm-9">
                     <?php
                     echo text_number('txthp_pj',$row[0]['PJ_PHONE'],'100','','[No. HP]') 
                     ?>
                    </div>
                   
                  </div>
          
                </div>
              </div>
            </div>

          </div>
           <!-- e : identitas pasien -->
          <div class="row">
              <div class="col-md-12 text-left pb-2">
                <input type="submit" name="simpan" id="simpan" class="btn btn-primary btn-sm" value="Simpan & Keluar" />
                &nbsp; <input type="submit" name="simpan1" id="simpan1" class="btn btn-info btn-sm" value="Simpan & Edit" />
                &nbsp; <input type="reset" name="reset" id="reset" class="btn btn-warning btn-sm" value="Reset" />
               
              </div>
            </div>
        </form>
        <p>&nbsp;</p>
  <!-- S: PHOTO PASIEN & TTD -->    
  <section id="adddata" class="content">
  <?php
  if (trim($row[0]['FILE_PHOTO'])!='') {
			$photo_pasien ='<img style="width:50%" src="'.UPLOAD_URL.'images/photo_pasien/'.$row[0]['FILE_PHOTO'].'" class="img-rounded img-fluid img-thumbnail" alt="'.$row[0]['NAMA'].'">'; 
      $photo_pasien.='<input type="button" name="btnbatal" id="btndel" value=" X " class="btn btn-danger btn-sm" idp="'.$row[0]['ID'].'" kode="'.UPLOAD_PATH.'images/photo_pasien/'.$row[0]['FILE_PHOTO'].'" urlback="'.$this->simrs->current_url().'" title="Hapus"><br>';
			}  else {
			$photo_pasien = '<div class="text-bold text-danger">Photo Belum Ada</a></div>'; 
			}	
			
			if (trim($row[0]['FILE_TTD'])!='') {
			$ttd ='<img src="'.UPLOAD_URL.'images/ttd_pasien/'.$row[0]['FILE_TTD'].'" class="img-fluid" alt="Tanda tangan Pasien '.$row[0]['NAMA'].'" style="width:40%">'; 
			}  else {
			$ttd = '<div class="text-bold text-danger">Tanda Tangan Belum Ada</div>'; 
			}	
  ?> 
  <div class="card card-info card-tabs">
  <div class="card-header p-0 pt-1">
  <ul class="nav nav-tabs card-info" id="mytabPegawai" role="tablist">
   
  <li class="nav-item">
    <a class="nav-link active" id="webcam-tab" data-toggle="tab" href="#webcam" role="tab">Webcam Photo</a>
    </li>
    <li class="nav-item">
    <a class="nav-link " id="tandatangan-tab" data-toggle="tab" href="#tandatangan" role="tab">Tanda Tangan</a>
    </li>
   
  </ul>
  </div>
  <div class="card-body">
  <div class="tab-content mt-3" id="mytabPegawaiContent">
  <div class="tab-pane fade active show" id="webcam" role="tabpanel" aria-labelledby="webcam">
      <div class="row match-height">
          <div class="col-md-6">
              <form>
              <div id="my_camera"></div>
              <input type="hidden" name="captured_image_data" id="captured_image_data">
              <input type="hidden" name="txtIDPX" id="txtIDPX" value="<?=$row[0]['ID']?>">
                
                      <div id="pre_take_buttons" class="pt-2">
                          <input type="button" class="btn btn-sm btn-info" value="Ambil Foto" onClick="preview_snapshot()">
                      </div>
                      <div  class="pt-2" id="post_take_buttons" style="display:none">
                          <input type="button" class="btn btn-sm btn-info" value="&laquo; Ambil Foto Lainnya" onClick="cancel_preview()">
                          <input type="button" class="btn btn-sm btn-primary" value="Save Photo &raquo;" onClick="save_photo()">
                      </div>
                  </form>
          </div>
          <div class="col-md-6">
              <div id="results" class="pb-2"><?=$photo_pasien?></div>

<div class="pt-2 alert alert-default-primary">
<p><b>Browse File</b></p>
<form enctype="multipart/form-data" action="<?=base_url()?>browse/do_upload" method="post" name="upload-form" id="upload-form">
    <?=hidden_('txtID',$row[0]['ID'])?>
    <?=hidden_('txturl',$this->simrs->current_url())?>
 
    <!--hidden field-->
    <input type="hidden" value="demo" name="<?php echo ini_get("session.upload_progress.name"); ?>"/>
    <!---->
    <div id="dvFile0"><input type="file" name="item_file[]" accept="image/*" id="image_file">
      
    </div>
    <div id="dvFile1"></div>
     <br>
    <input type="submit" value="Upload!" class="btn btn-sm btn-primary">
</form>

<!--Include the progress bar frame-->
<iframe style="position: relative; top: 5px;" height="10px" id="progress-frame" name="progress-frame" border="0" src="" scrollbar="no" frameborder="0" scrolling="no"> </iframe>
<!---->
</div>             
          </div>  
      </div>
    
  </div>
  
  
  <div class="tab-pane fade " id="tandatangan" role="tabpanel" aria-labelledby="tandatangan">
  <form method="POST" id="myform_sig" name="myform_sig">
  <?=hidden_('txtIDPX', $row[0]['ID'])?>
  <?=hidden_('txtttd', $row[0]['FILE_TTD'])?>
   
      <div class="row match-height">       
          <div class="col-md-3">
             Tandatangan <br>
           
             <div id="dsp_ttd"><?=$ttd?></div>
             Nama Pasien / PJ : <?=text_('txtnama_ttd',strtoupper($row[0]['NAMA']),'150','','[Nama Yang tanda Tangan]')?>
          </div>    
          <div class="col-md-8">
              <div id="sig"></div>
              <br />
  
              <textarea id="signature64" name="signature" style="display: none"></textarea>
        
          </div>
  
      </div>
          <button type="submit" name="save_sig" id="save_sig" class="btn btn-primary btn-sm">Simpan</button> <button class="btn btn-sm btn-warning" id="clear">&#x232B;Clear Signature</button>
  </form>
  
  </div>
  
  
  </div>
  
  </div>         
         
            
      </div>
  
  </section>


    </div>
  </div>
  
</section>
<?= $this->endSection() ?>
<?= $this->section('add_script') ?>

<script type="text/javascript" src="<?=PLUGIN_URL?>moment/moment-timezone-with-data.min.js"></script>
<link href="<?=PLUGIN_URL?>jquery-ui/jquery-ui-timepicker-addon.min.css" rel="stylesheet" type="text/css">
<script src="<?=PLUGIN_URL?>jquery-ui/jquery-ui-timepicker-addon.min.js"></script>
<script>
  function toTimeZone(time, zone) {
      var format = 'HH:mm:ss';
      return moment(time, format).tz(zone).format(format);
  }
  $(document).ready(function(){
    <?=$add_js?>
    $('form#myform').validate();
   
   
		$( "#txttgl_kunjungan,#txttgl_lahir,#txttgl_rujukan,#txttgl_daftar,#txttgl_lahir_pj,#txttgl_laka,#txttgl_kontrol" ).datepicker({
      changeMonth: true,
      changeYear: true,
      yearRange: "-100:+1",
      dateFormat: "dd-mm-yy"
		});

    $('.loader').hide();
    $('#caridata').hide();	
		
  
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
    // original values from DB
    window.origReservasi = {
      jenis: <?= json_encode($row[0]['JENIS_RESERVASI'] ?? '') ?>,
      kode: <?= json_encode($row[0]['KODE_RESERVASI'] ?? '') ?>,
      id: <?= json_encode($row[0]['IDRESERVASI'] ?? $row[0]['ID_RESERVASI'] ?? '') ?>
    };
    
    // LAKA LANTAS toggle
    function toggleLakaLantas() {
      if($('#selkll').is(":checked")) {
          $('#lakalantas').show();
          $('#txttgl_laka,#txtno_lp,#txtno_suplesi,#txtket_laka,#selprovinsi_kll').addClass('required');
      } else {
          $('#lakalantas').hide();
          $('#txttgl_laka,#txtno_lp,#txtno_suplesi,#txtket_laka,#selprovinsi_kll').removeClass('required');
      }
    }
    
    // Track whether this is initial page load
    var isInitialLoadKLL = true;

    $(document).on('blur change',"#selprovinsi_kll",function(){  
        var selectValues = $("#selprovinsi_kll").val();
        if (!selectValues) return;

        // On user change (not initial load), clear hidden values so children reset
        if (!isInitialLoadKLL) {
          $("#KOTAHIDDEN_KLL").val('');
          $("#KECAMATANHIDDEN_KLL").val('');
        }

        var kotaHidden = $("#KOTAHIDDEN_KLL").val();
        var kecHidden = $("#KECAMATANHIDDEN_KLL").val();

        var posting = $.post('<?=base_url()?>ajaxload/lokasi_kll',{kdprov:selectValues, kdkota:kotaHidden, kdkec:kecHidden,  load_kota:'true'});
        posting.done(function(data){
          $('#kotapilih_kll').html(data);
          // Select saved kota value (hidden field has DB value on first load)
          if (kotaHidden) {
            $('select#selkota_kll').val(kotaHidden).trigger('change');
          }
          // Reset kecamatan placeholder (will be loaded by kota change via lokasi_kll_view)
          if (!kotaHidden) {
            $('#kecamatanpilih_kll').html("<select name=\"selkecamatan_kll\" class=\"form-control input-sm select2\" title=\"[Pilih Kecamatan]\" id=\"selkecamatan_kll\"><option value=\"0\"> - </option></select>");
          }
        });
    });

    $("#selkll").on('change', toggleLakaLantas);
    toggleLakaLantas();

    // On page load: if provinsi has saved value, trigger cascade to load kota & kecamatan
    var savedProv = $('#selprovinsi_kll').val();
    if (savedProv) {
      $('#selprovinsi_kll').trigger('change');
    }
    // After initial cascade completes, mark as user interaction mode
    setTimeout(function(){ isInitialLoadKLL = false; }, 1500);
    
    // initialize on page load
    function toggleReservasi() {
      if ($('#regonline').is(':checked')) {
      $('#noreservasi').show();
      $('#seljenis_reservasi, #txt_noreservasi, #txt_idreservasi')
        .prop('disabled', false)
        .addClass('required');

      // restore from DB values
      $('#seljenis_reservasi').val(window.origReservasi.jenis).trigger('change');
      $('#txt_noreservasi').val(window.origReservasi.kode);
      $('#txt_idreservasi').val(window.origReservasi.id);
      } else {
      $('#noreservasi').hide();
      $('#seljenis_reservasi')
        .prop('disabled', true)
        .removeClass('required')
        .val('')
        .trigger('change');
      $('#txt_noreservasi, #txt_idreservasi')
        .prop('disabled', true)
        .removeClass('required')
        .val('');
      }
    }

    $('#regonline').on('change', toggleReservasi);
    // initialize visibility on load
    toggleReservasi();
    $('#btncari_antrian,#btncari_reservasi').on('click',function(){
      open_modal('Cari Antrean','<?=base_url()?>registrasi/cariantrean','<img src="<?=IMG_URL?>loading_1.gif">');
    });  

    $('#btncari_no_asuransi').on('click',function(){
    let nokartu = $('#txtno_peserta').val();
    open_modal('Pencarian No Peserta BPJS','<?=base_url()?>registrasi/carino_bpjs?no='+nokartu,'<img src="<?=IMG_URL?>loading_1.gif">');
  }); 

  $('#btncari_no_kontrol').on('click',function(){
    let nokontrol = $('#txtno_kontrol').val();
    open_modal('Pencarian No Kontrol','<?=base_url()?>registrasi/carino_kontrol?no='+nokontrol,'<img src="<?=IMG_URL?>loading_1.gif">');
  }); 

  $('#btncari_ppk').on('click',function(){
    open_modal('Pencarian PPK / Faskes','<?=base_url()?>registrasi/cari_ppk','<img src="<?=IMG_URL?>loading_1.gif">');
  }); 

  $('#btncari_no_rujukan').on('click',function(){
    let norujuk = $('#txtno_rujukan').val();
    open_modal('Pencarian Nomer Rujukan','<?=base_url()?>registrasi/carino_rujukan?no='+norujuk,'<img src="<?=IMG_URL?>loading_1.gif">');
  }); 


    <?php if ($row[0]['WARGA_NEGARA']=='WNI') : ?>
   $('#txtnegara').hide();
   <?php endif; ?>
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

    //  $('#cob').hide();
    // $('input:radio[name=selcob]').on('change', function () {
    //   const val = $(this).val();
    //   $('#cob').toggle(val === '1');
    //   $('#selcob_penjamin_1,#txtcob_no_peserta_1').toggleClass('required', val === '1');
    // });
   
    // original PJ values from DB
    window.origPJ = {
      nama: <?= json_encode($row[0]['PJ_NAMA'] ?? '') ?>,
      hubungan: <?= json_encode($row[0]['PJ_HUBUNGAN'] ?? '') ?>,
      alamat: <?= json_encode($row[0]['PJ_ALAMAT'] ?? '') ?>,
      phone: <?= json_encode($row[0]['PJ_PHONE'] ?? '') ?>
    };

    function togglePenanggungJawab() {
      let isChecked = $('#pasien_is_pj').is(':checked');
      let jk = $('input:radio[name=selgender]:checked').val();
    
      if (isChecked) {
        // copy from patient data
        $('#txtnama_pj').val($('#txtnama').val());
        $('input:radio[name=selgender_pj][value='+jk+']').prop('checked',true);
        $('#txttgl_lahir_pj').val($('#txttgl_lahir').val());
        $('#selhubungan_pj').val('37').trigger('change');
        $('#txtalamat_pj').val($('#txtalamat').val());
        $('#txthp_pj').val($('#txtno_hp').val());
        $('#txttelp_pj').val($('#txtno_telp').val());
        $('#selpekerjaan_pj').val($('#selpekerjaan').val()).trigger('change');
      } else {
        // restore from DB values
        $('#txtnama_pj').val(window.origPJ.nama);
        $('#selhubungan_pj').val(window.origPJ.hubungan).trigger('change');
        $('#txtalamat_pj').val(window.origPJ.alamat);
        $('#txthp_pj').val(window.origPJ.phone);
      }
    }

    $('input#pasien_is_pj').on('change', togglePenanggungJawab);
    
    // initialize on load
    togglePenanggungJawab();
  
    $('#vlookup').hide(); 
   
    $("body").on('blur change','#selprovinsi',function(){  
        var selectValues = $("#selprovinsi").val();
        var kotaHidden = $("#KOTAHIDDEN").val();
        var kecHidden = $("#KECAMATANHIDDEN").val();
        /*var kelHidden = $("#KELURAHANHIDDEN").val();*/
        var posting = $.post('<?=base_url()?>ajaxload/lokasi',{kdprov:selectValues, kdkota:kotaHidden, kdkec:kecHidden,  load_kota:'true'});
        posting.done(function(data){
          $('#kotapilih').html(data);
          $('select#selkota').val(kotaHidden).trigger('change.select2');
          //$('select#selkota').trigger('change');
         
         $('#kecamatanpilih').html("<select name=\"selkecamatan\" class=\"form-control input-sm required\" title=\"*\" id=\"selkecamatan\"><option value=\"\"> [Pilih Kecamatan]</option></select>");
          $('#kelurahanpilih').html("<select name=\"selkelurahan\" class=\"form-control input-sm required\" title=\"*\" id=\"selkelurahan\"><option value=\"\"> [Pilih Kelurahan] </option></select>"); 
        });
    });

    $('input#btndel').on('click', function () {
	if(confirm('Apakah Mau Menghapus Photo Pasien ini?')){
		var kode	= $(this).attr('kode');
    var idpasien = $(this).attr('idp');
		$.post('<?=base_url()?>browse/del_filephoto',{kode:kode,idpasien:idpasien},function(data){
			window.location="<?=base_url()?>registrasi/editpasien/<?=$row[0]['ID']?>";
		});
	 } 
	}); 
  
  $('#btncopy_alamat').on('click',function(){
    const val_alamat = $('input#txtalamat').val();
    $('input#txtalamat_ktp').val(val_alamat);
  }); 
  
  $( "#txttgl_lahir" ).on("input change", function() {
    let tgllahire =  $( this ).prop("value");
    calage1(tgllahire,"txtumur");
  });

   $('#txttgl_lahir').trigger('change');

  //s: rujukan 
  // Store original DB values
  window.origRujukan = {
    nama_ppk: <?= json_encode($row[0]['NAMA_PPK_RUJUK'] ?? '') ?>,
    kode_ppk: <?= json_encode($row[0]['KODE_PPK_RUJUK'] ?? '') ?>,
    no_rujukan: <?= json_encode($row[0]['NORUJUK'] ?? '') ?>
  };

  var tmp_rujukan = '';
  var tmp_kode_ppk = '';
  var tmp_norujukan = '';
  
  function toggleRujukan(isInitialLoad) {
    var val_rujukan = $('input:radio[name=selrujukan]:checked').val();
    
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
    
    if (val_rujukan && val_rujukan != 99) {
        $("#detail_rujukan").show();
        $("#txtnama_ppk_perujuk").show().addClass("required");
        $("#no_kontrol").hide();
        $("#label_rujukan").text("Rujukan dari");
        
        // Only set values on user interaction, not on initial load
        if (!isInitialLoad) {
          if (val_rujukan == 1) {
              $("#label_rujukan").text("FKTP");
              $("#txtnama_ppk_perujuk").val('<?=METATITLE?>');
              $("#txtkode_ppk").val('<?=KODE_BPJS?>');
          } else if (val_rujukan == 2) {
              $("#label_rujukan").text("Rumah Sakit");
              $("#txtnama_ppk_perujuk").val('');
              $("#txtkode_ppk").val('');
          } else if (val_rujukan == 3) {
              $("#no_kontrol").show();
              $("#txtno_kontrol").addClass("required");
              $("#txtnama_ppk_perujuk").val('<?=METATITLE?>');
              $("#txtkode_ppk").val('<?=KODE_BPJS?>');
          } else if (val_rujukan == 4) { 
              tmp_rujukan = $("#txtnama_ppk_perujuk").val();
              tmp_kode_ppk = $("#txtkode_ppk").val();
              tmp_norujukan = $("#txtno_rujukan").val();

              $("#txtnama_ppk_perujuk").val('<?=METATITLE?>');
              $("#txtkode_ppk").val('<?=KODE_BPJS?>');
          }
        } else {
          // On initial load, just set labels, preserve DB values
          if (val_rujukan == 1) {
              $("#label_rujukan").text("FKTP");
          } else if (val_rujukan == 2) {
              $("#label_rujukan").text("Rumah Sakit");
          } else if (val_rujukan == 3) {
              $("#no_kontrol").show();
              $("#txtno_kontrol").addClass("required");
          }
        }
    } else {
      $("#detail_rujukan").hide();
      $("#txtnama_ppk_perujuk").hide().removeClass("required");
    }
  }
  
  $('input:radio[name=selrujukan]').on('change', function (e) {
    e.preventDefault();
    toggleRujukan(false);         
  });
  
  // initialize on load with flag to preserve DB values
  toggleRujukan(true);
  //e: rujukan

  //s: penjamin
    function togglePenjamin() {
      const val_penjamin = $('#selpenjamin').val();
      if (val_penjamin!=1 && val_penjamin!=3) {
        $('#non_umum').show();
        $('#cari_no_asuransi').hide();
        $('#txtno_peserta').removeClass('required');
        if (val_penjamin==2 || val_penjamin==20) {
          $('#txtno_peserta').addClass('required');
          $('#cari_no_asuransi').show();
        }
      } else {
        $('#non_umum').hide();
        $('#txtno_peserta').removeClass('required');
        $('#cari_no_asuransi').hide();
      }
    }

    $('select#selpenjamin').on('blur change', togglePenjamin);
    
    // initialize on page load
    //togglePenjamin();

    // COB toggle
    function toggleCOB() {
      const val_cob = $('input:radio[name=selcob]:checked').val();
      if (val_cob == '1') {
        $('#cob').show();
        $('#selcob_penjamin_1, #txtcob_no_peserta_1').addClass('required');
      } else {
        $('#cob').hide();
        $('#selcob_penjamin_1, #txtcob_no_peserta_1').removeClass('required');
      }
    }

    $('input:radio[name=selcob]').on('change', toggleCOB);
    
    // initialize on page load
    toggleCOB();
    //e:penjamin

  $('select#selklinik').on('change',function(){
    var poly = $(this).val();
    var hari = '<?=dateformatindo(date('Y-m-d'),13)?>';
  
    if (poly==14) {
      var posting = $.post('<?=base_url()?>ajaxload/load_alldokter_hfis',{load_dokter:true});
      posting.done(function(data){
        $('#seldokter').html(data);
        $('#seldokter').val('<?= $row[0]['ID_DOKTER'] ?? '' ?>'); 
       
      });
      $('#txt_noantrian').removeClass('required').val('');
      $('#diag_awal_1').show();
      $('#txtdiag_awal_1').addClass('required').val('');
    } else {
        var posting = $.post('<?=base_url()?>ajaxload/load_alldokter_perday',{hari:hari,poly:poly,load_dokter:true});
        posting.done(function(data){
          $('#seldokter').html(data);
          if($('#seldokter option[value="23"]').length){
            $('#seldokter').val('<?= $row[0]['ID_DOKTER'] ?? '' ?>'); 
          }
        });
      $('#diag_awal_1').hide();
      $('#txtdiag_awal_1').removeClass('required').val('');
      $('#txt_noantrian').addClass('required');
    }
     var posting_1 = $.post('<?=base_url()?>ajaxload/load_klinik_eksekutif',{poly:poly,load_klinik:true});    
    posting_1.done(function(data_1){
      $('#txtis_eksekutif').val(data_1);
    });
  
  });
  $('#btn_alldokter').on('click',function(){
    var posting = $.post('<?=base_url()?>ajaxload/load_alldokter',{load_alldokter:'true'});
        posting.done(function(data){
          $('#seldokter').html(data);
          $('#seldokter').val('<?= $row[0]['ID_DOKTER'] ?? '' ?>'); 
        });
  });

var poly_select = '<?= $row[0]['KDPOLY'] ?? '' ?>';
if (poly_select==14) {
  $('#txt_noantrian').removeClass('required').val('');
}  

  
    //e:klinik dan dokter
<?php
$message=session()->get('message');
if ($message!='') { ?>
  toastr.options.positionClass = 'toast-bottom-full-width'; 
  toastr.success('<?=$message?>');
<?php }
?> 
	
  }); //e : doc ready  
     
function stopRKey(evt) {
  var evt = (evt) ? evt : ((event) ? event : null);
  var node = (evt.target) ? evt.target : ((evt.srcElement) ? evt.srcElement : null);
  if ((evt.keyCode == 13) && (node.type=="text"))  {return false;}
}
document.onkeypress = stopRKey;
</script>
<?php include APPPATH.'Views/registrasi/inc.script_webcam_ttd.php'; ?> 
<?= $this->endSection() ?>