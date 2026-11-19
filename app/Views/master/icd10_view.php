<?= $this->extend('tpl/main') ?>
<?= $this->section('content') ?>
<?php
use App\Models\Mapp;
$this->mapp = new Mapp();
$this->request = \Config\Services::request();
echo $this->include('master/forms/ficd10');
?>
<section class="content">
  <div class="card card-outline card-info">
    <div class="card-header">
      <h3 class="card-title">Data</h3>
      <?=card_element()?>
    </div>
    <div class="card-body">
            <table id="data" class="table table-bordered table-striped table-hover" width="100%">
              <thead class="bg-gradient-lightblue">
                <tr>
                  <th width="5%">No</th>
                  <th>Kode</th>
                  <th>Jenis Penyakit</th>
                  <th>Jenis Penyakit Lokal</th>
                  <th>DTD</th>
                  <th>Sebab Penyakit</th>
                  <th width="15%">Action</th>
                </tr>
              </thead>
              <tbody></tbody>
              <tfoot class="bg-gradient-lightblue"> 
                <tr>
                  <th width="5%">No</th>
                  <th>Kode</th>
                  <th>Jenis Penyakit</th>
                  <th>Jenis Penyakit Lokal</th>
                  <th>DTD</th>
                  <th>Sebab Penyakit</th>
                  <th width="15%">Action</th>
                </tr>
              </tfoot>
            </table>
            </div>
  </div>
</section>
<?= $this->endSection() ?>
<?= $this->section('add_script') ?>
<script type="text/javascript">
$(document).ready( function () {
   <?=$add_js?>
   
}); /* e: doc ready */
</script>
<?= $this->endSection() ?>