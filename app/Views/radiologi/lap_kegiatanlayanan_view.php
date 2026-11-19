<?php
use App\Models\Mapp;
use App\Models\Mrajal;
use App\Models\Mpenunjang;
use App\Libraries\Lsimrs;
use App\Libraries\Lapp;
$this->request = \Config\Services::request();
$this->mapp = new Mapp();
$this->mrajal = new Mrajal();
$this->mpenunjang = new Mpenunjang();
$this->simrs = new Lsimrs();
$this->lapp = new Lapp();
$this->db = db_connect();
?>
<?= $this->extend('tpl/main') ?>
<?= $this->section('content') ?>
<section class="content">
  <div class="card card-outline card-info">
    <div class="card-header">
      <h3 class="card-title">Data</h3>

      <?=card_element()?>
    </div>
    <div class="card-body">
      <form method="get" name="cari" id="cari">
          <div class="row match-height">
            <div class="col-2 col-md-2">Bulan</div>
            <div class="col-2 col-md-2"> <?php
		   $_arr = array('2'=>'IGD','3'=>'Rajal','4'=>'Ranap');
		   echo '<select name="seljenis" id="seljenis" class="form-control form-control-sm">';
		 
		   foreach ($_arr as $key=>$val) :
		   $sel = ($this->request->getGet('seljenis')==$key)?' selected':'';
		   echo '<option value="'.$key.'"'.$sel.'>'.$val.'</option>';
		   endforeach;
		   echo '</select>';
		   ?></div>
            <div class="col-5 col-md-5">Jenis Kegiatan</div>
            <div class="col-3 col-md-3"><?=btn_filter_small()?> <?=btn_print_small('btnprint','Cetak')?></div>
          </div>
      </form>  
      <p>&nbsp;</p>
      <table id="listdata" class="table table-bordered table-hover table-striped" cellspacing="0" width="100%" align="center">
        <thead class="bg-gradient-lightblue">
          <tr>
                      
            <th width="3%">NO </th>
             <th width="7%">Tanggal</th>
            <th width="10%">Jenis Kegiatan</th>
            <th width="7%">NOMR</th>
            <th width="19%">Nama Pasien</th>
            <th width="21%">Alamat</th>
            <th width="5%">B/L</th>
            <th width="10%">Klinik / Ruang</th>
            <th width="10%">Cara Bayar</th>
            <th width="5%">Kelas</th>
          </tr>
                 
        </thead> 
        <tbody> 

        </tbody>
        <tfoot class="bg-gradient-lightblue">
          <tr>
            <th width="3%">NO </th>
            <th width="7%">Tanggal</th>
            <th width="10%">Jenis Kegiatan</th>
            <th width="7%">NOMR</th>
            <th width="19%">Nama Pasien</th>
            <th width="21%">Alamat</th>
            <th width="5%">B/L</th>
            <th width="10%">Klinik / Ruang</th>
            <th width="10%">Cara Bayar</th>
            <th width="5%">Kelas</th>
      </tr>
        </tfoot>           
    </table>
    <p>&nbsp;</p>
    </div>
  </div>
</section>
<?= $this->endSection() ?>
<?= $this->section('add_script') ?>
<link href="<?=PLUGIN_URL?>jquery-ui/jquery-ui-timepicker-addon.min.css" rel="stylesheet" type="text/css">
<script src="<?=PLUGIN_URL?>jquery-ui/jquery-ui-timepicker-addon.min.js"></script> 
<script>
 $(document).ready(function(){
   <?=$add_js?>
  }); 
 </script>
<?= $this->endSection() ?>  