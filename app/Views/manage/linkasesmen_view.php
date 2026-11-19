<?= $this->extend('tpl/main') ?>
<?= $this->section('content') ?>
<?php
use App\Models\Mapp;
use App\Libraries\Lsimrs;
$this->mapp = new Mapp();
$this->simrs = new Lsimrs();
$this->request = \Config\Services::request();
echo $this->include('manage/forms/flinkasesmen');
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
                  <th>Nama Kamar</th>
                  <th>ID Kamar</th>
                  <th>As Medis</th>
                  <th>Print Medis Baru</th>
                  <th>Print Medis Lama</th>
                  <th>As Perawat</th>
                  <th>Print Perawat Baru</th>
                  <th>Print Perawat Lama</th>
                  <th width="15%">Action</th>
                </tr>
              </thead>
              <tbody></tbody>
              <tfoot class="bg-gradient-lightblue"> 
                <tr>
                  <th width="5%">No</th>
                  <th>Nama Kamar</th>
                  <th>ID Kamar</th>
                  <th>As Medis</th>
                  <th>Print Medis Baru</th>
                  <th>Print Medis Lama</th>
                  <th>As Perawat</th>
                  <th>Print Perawat Baru</th>
                  <th>Print Perawat Lama</th>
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
   $('select#selklinik').on('change',function(){
    var nama =   $('select#selklinik option:selected').text();
    $('#txtnama').val(nama);
   })
}); /* e: doc ready */
</script>
<?= $this->endSection() ?>