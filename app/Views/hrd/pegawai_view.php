<?= $this->extend('tpl/main') ?>
<?= $this->section('content') ?>
<?php
use App\Models\Mapp;
use App\Libraries\Lapp;
use App\Libraries\Lsimrs;
$this->mapp = new Mapp();
$this->lapp = new Lapp();
$this->simrs = new Lsimrs();
$this->request = \Config\Services::request();
// $get = $this->request->getGet();
// echo $id;
include(APPPATH.'Views/hrd/forms/fpegawai.php'); 

?>

<section class="content">
  <div class="card">
    <div class="card-header">
      <h3 class="card-title">Data Pegawai</h3>

      <div class="card-tools">
        <button type="button" class="btn btn-tool" data-card-widget="collapse" title="Collapse">
          <i class="fas fa-minus"></i>
        </button>
      
      </div>
    </div>
    <div class="card-body">
    <table id="data" class="table table-bordered table-striped table-hover" width="100%">
              <thead class="bg-gradient-lightblue">
                <tr>
                  <th width="3%">No</th>
                  <th>Nama</th>
                  <th>NIP</th>
                  <th>Job / Jabatan</th>
                  <th>Departemen</th>
                  <th>Profesi</th>
               
                  <th width="5%">Tanda Tangan</th>
                  <th width="5%">Akses SIMRS</th>
                  <th width="15%">Action</th>
                </tr>
              </thead>
              <tbody></tbody>
              <tfoot class="bg-gradient-lightblue"> 
                <tr>
                <th width="3%">No</th>
                  <th>Nama</th>
                  <th>NIP</th>
                  <th>Job / Jabatan</th>
                  <th>Departemen</th>
                  <th>Profesi</th>
                
                  <th width="5%">Tanda Tangan</th>
                  <th width="5%">Akses SIMRS</th>
                  <th width="15%">Action</th>
                </tr>
              </tfoot>
            </table>
     
           
    </div>
  </div>
</section>
<?= $this->endSection() ?>
<?= $this->section('add_script') ?>
<script>
$(document).ready( function () {
    <?=$add_js?> 
}); /* e: doc ready */     
</script>
<?= $this->endSection() ?>