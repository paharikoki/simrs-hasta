<?php 
use App\Models\Mapp;
use App\Libraries\Lsimrs;
$this->request = \Config\Services::request();
$this->mapp = new Mapp();
$this->simrs = new Lsimrs();
?>
<?= $this->extend('tpl/main') ?>
<?= $this->section('content') ?>
<section class="content">
<div class="container-fluid">
<div id="sky-bg">
<div class="sky-overlay"></div>
<div class="rain"></div>
<div class="lightning"></div>
<div class="holiday-banner" id="holiday_banner" style="display:none">
  <div class="holiday-label" id="holiday_label"></div>
  <div class="holiday-decor" id="holiday_decor"></div>
  <div class="holiday-fx" id="holiday_fx"></div>
</div>
<div class="sun"></div>
<div class="moon"></div>
<div class="stars"></div>

<!-- CLOUD LAYERS -->
<div class="cloud cloud1"></div>
<div class="cloud cloud2"></div>
<div class="cloud cloud3"></div>
<div class="cloud cloud4"></div>

<div class="dashboard">
<div class="welcome">
<span id="greeting"></span> ,<br>
jangan lupa <a href="<?=base_url('/login/logout')?>"> <button class="btn btn-sm btn-danger"><i class="fa fa-power-off"></i> LOGOUT</button></a> setelah selesai memakai SIMRS
</div>
</div>

</div>
    <!-- <div class="alert alert-danger alert-dismissable ">
        <a href="#" class="close" data-dismiss="alert" aria-label="close">×</a>
      <h4 class="bold">Hello <?=session()->get('nama')?>,</h4> jangan lupa <a href="<?=base_url('/login/logout')?>"> <button class="btn btn-sm btn-danger"><i class="fa fa-power-off"></i> LOGOUT</button></a> 
    setelah selesai memakai SIMRS
    </div> -->
<h5 class="mt-2 mb-2">Info Hari Ini</h5>
<div class="row"> 
          <div class="col-md-4 col-sm-6 col-12 mx-auto">
            <img src="<?=UPLOAD_URL?>images/logo/LOGO_RSHH_big.png" class="img-fluid" align="center" alt="Logo RS">
          </div>
</div>          
  <div class="row"> 
          <div class="col-md-4 col-sm-6 col-12">
            <div class="info-box">
              <span class="info-box-icon bg-warning"><i class="far fa-hospital"></i></span>

              <div class="info-box-content">
                <span class="info-box-text">IGD</span>
                <span class="info-box-number" id="record_count"><?=$this->mapp->record_count('t_pendaftaran', 'TGLREG=curdate() and KDPOLY=14 and BATAL<>1')?></span>
              </div>
              <!-- /.info-box-content -->
            </div>
            <!-- /.info-box -->
          </div>
          <!-- /.col -->
          <div class="col-md-4 col-sm-6 col-12">
            <div class="info-box">
              <span class="info-box-icon bg-info"><i class="fa fa-stethoscope"></i></span>

              <div class="info-box-content">
                <span class="info-box-text">Poliklinik</span>
                <span class="info-box-number"><?=$this->mapp->record_count('t_pendaftaran', 'TGLREG=curdate() and KDPOLY NOT IN (14,15,16,22) and BATAL<>1')?></span>
              </div>
              <!-- /.info-box-content -->
            </div>
            <!-- /.info-box -->
          </div>
          <!-- /.col -->
          <div class="col-md-4 col-sm-6 col-12">
            <div class="info-box">
              <span class="info-box-icon bg-primary"><i class="fa fa-bed"></i></span>

              <div class="info-box-content">
                <span class="info-box-text">Rawat Inap</span>
                <span class="info-box-number"><?=$this->mapp->record_count('t_admission', 'DATE(TGL_MASUKRS_AWAL)=curdate() and STATUSID=1')?></span>
              </div>
              <!-- /.info-box-content -->
            </div>
            <!-- /.info-box -->
          </div>
        
  </div>
  <!-- /.row -->
  <div class="row"> 
          <div class="col-md-4 col-sm-6 col-12">
            <div class="info-box">
              <span class="info-box-icon bg-info"><i class="fa fa-flask"></i></span>

              <div class="info-box-content">
                <span class="info-box-text">Laboratorium</span>
                <span class="info-box-number"><?=$this->mapp->record_count('t_pendaftaran', 'TGLREG=curdate() and KDPOLY IN (15,22) and BATAL<>1')?></span>
              </div>
              <!-- /.info-box-content -->
            </div>
            <!-- /.info-box -->
          </div>
          <!-- /.col -->
          <div class="col-md-4 col-sm-6 col-12">
            <div class="info-box">
              <span class="info-box-icon bg-success"><i class="fa fa-x-ray"></i></span>

              <div class="info-box-content">
                <span class="info-box-text">Radiologi</span>
                <span class="info-box-number"><?=$this->mapp->record_count('t_pendaftaran', 'TGLREG=curdate() and KDPOLY=16 and BATAL<>1')?></span>
              </div>
              <!-- /.info-box-content -->
            </div>
            <!-- /.info-box -->
          </div>
          <div class="col-md-4 col-sm-6 col-12">
            <div class="info-box">
              <span class="info-box-icon bg-danger"><i class="fa fa-procedures"></i></span>

              <div class="info-box-content">
                <span class="info-box-text">Kamar Operasi</span>
                <span class="info-box-number"><?=$this->mapp->record_count('t_operasi', 'TANGGAL_OP=curdate() and STATUSID=1')?></span>
              </div>
              <!-- /.info-box-content -->
            </div>
            <!-- /.info-box -->
          </div>
        
  </div>
  <div class="row"> 
          <div class="col-md-4 col-sm-6 col-12">
          <a href="<?=base_url('dashboard')?>"><?=btn_custom_small('btndash','Lihat Dashboard','btn-info','<i class="fa fa-chart-bar"></i>')?></a>
          </div> 
  </div>  
  <!-- /.row -->
</div>
</section>

<?= $this->endSection() ?>
<?= $this->section('add_script') ?>
<link rel="stylesheet" href="<?= CSS_URL ?>sky-weather.css">
<link rel="stylesheet" href="<?= CSS_URL ?>sky-holidays.css">
<script>
var W_USER_NAME = "<?= esc(session()->get('nama'), 'js') ?>";
</script>
<script src="<?= JS_URL ?>sky-holidays.js"></script>
<script src="<?= JS_URL ?>sky-weather.js"></script>
<?= $this->endSection() ?>