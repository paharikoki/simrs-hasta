<?= $this->extend('tpl/main') ?>
<?= $this->section('content') ?>
<?php

use App\Helpers\BpjsHelper;
use App\Models\Mapp;
use App\Models\Mfarmasi;
use App\Libraries\Lfarmasi;
$this->mapp = new Mapp();
$this->mfarmasi = new Mfarmasi();
$this->request = \Config\Services::request();
$this->simrs = new Lfarmasi();
$this->helper = new BpjsHelper();
echo $this->include('farmasi/forms/fsupplier');
?>
<section class="content">
  <div class="card card-outline card-info">
    <div class="card-header">
      <h3 class="card-title">Data</h3>
      <?=card_element()?>
    </div>
    <div class="card-body">
     
      <table id="data" class="table table-bordered table-striped table-hover" width="100%">
              <thead class="bg-gradient-cyan">
                <tr>
                  <th>No</th>
                  <th>Kode</th>
                  <th>Nama</th>
                  <th>Kontak</th>
                  <th>Alamat</th>
                  <th>Notelp / Fax</th>
                  <th>Kategori</th>
                  <th>Norek Bank</th>
                  <th>NPWP</th>
                  <th>Action</th>
                </tr>
              </thead>
              <tbody></tbody>
              <tfoot class="bg-gradient-cyan"> 
                <tr>
                  <th>No</th>
                  <th>Kode</th>
                  <th>Nama</th>
                  <th>Kontak</th>
                  <th>Alamat</th>
                  <th>Notelp / Fax</th>
                  <th>Kategori</th>
                  <th>Norek Bank</th>
                  <th>NPWP</th>
                  <th>Action</th>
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