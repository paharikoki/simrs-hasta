<?php
// $array_items = array('register_nomr' => '', 'register_norawat' => '', 'register_nama' => '');
// session()->set($array_items);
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
      <h3 class="card-title">Edit Data Pasien</h3>

      <?=card_element()?>
    </div>
    <div class="card-body">
    
        <form role="form" class="form-horizontal" name="myform" id="myform" action="<?=base_url('registrasi/editpasien_save')?>" method="post">
          <div class="row match-height">
                <div class="col-6">
                  <div class="form-group row match-height">
                    <label class="col-sm-4">Tanggal Daftar</label>
                    <div class="col-sm-6"><?=$row[0]['TGLDAFTAR']?>
                    <?=hidden_('txtID',$row[0]['ID'])?>
                    <?=hidden_('txtNOMR',$row[0]['NOMR'])?>
                </div>

                  </div>
                </div>
                <div class="col-6">
                  <div class="form-group row">
                    <label class="col-sm-4">NO RM</label>
                    <div class="col-sm-6"><?=$row[0]['NOMR']?></div>
                  </div>
                </div>
          </div>
          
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
                    echo text_('txtnama',$row[0]['NAMA'],'255','required','[Nama Lengkap Pasien]') 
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
                    echo text_('txtayah',$row[0]['NAMA_AYAH'],'100','','[Nama Ayah]') 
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
<script>
  function toTimeZone(time, zone) {
      var format = 'HH:mm:ss';
      return moment(time, format).tz(zone).format(format);
  }
  $(document).ready(function(){
    <?=$add_js?>
    $('form#myform').validate();
   
   
		$( "#txttgl_lahir,#txttgl_rujukan,#txttgl_daftar,#txttgl_lahir_pj" ).datepicker({
      changeMonth: true,
      changeYear: true,
      yearRange: "-100:+1",
      dateFormat: "dd-mm-yy"
		});

    $('.loader').hide();
    $('#caridata').hide();	
		
   <? if ($row[0]['STATUS_KAWIN']!=2) : ?>
  $('#txtnama_pasangan').hide();
  <? endif; ?>
  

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
  
  // $( "#txttgl_lahir" ).on("input change", function() {
  //   let tgllahire =  $( this ).prop("value");
  //   calage1(tgllahire,"txtumur");
  // });    


 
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