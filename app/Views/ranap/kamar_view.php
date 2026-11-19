<?php
use App\Models\Mapp;
use App\Libraries\Lapp;
$this->mapp = new Mapp();
$this->lapp = new Lapp();
$this->db = db_connect();
$this->request = \Config\Services::request();
?>
<?= $this->extend('tpl/main') ?>
<?= $this->section('content') ?>
<section class="content">
  <div class="card card-outline card-info">
    <div class="card-header">
      <h3 class="card-title">Ketersediaan Tempat Tidur <small>Rawat Inap</small></h3>

      <?=card_element()?>
    </div>
    <div class="card-body">
    

    <table id="data" class="table table-bordered table-striped" width="100%">
              <thead class="bg-gradient-lightblue">
                <tr>
                <th width="5%">No</th>
                <th>NAMA</th>
                <th>KELAS</th>	
                <th>FASILITAS</th>
                <th>KETERANGAN</th>
                <th>TARIF</th>
                <th width="50%">TEMPAT TIDUR</th>
                </tr>
              </thead>
              <tbody></tbody>
              <tfoot class="bg-gradient-lightblue">
                <tr>
                <th width="5%">No</th>
                <th>NAMA</th>
                <th>KELAS</th>	
                <th>FASILITAS</th>
                <th>KETERANGAN</th>
                <th>TARIF</th>
                <th class="text-right"><?php
                $qtot = $this->db->query("select sum(JUMLAH_TT) jumlah_tt from m_ruang where STATUSID=1 AND IS_KAPASITAS=1");
                $rtot = $qtot->getRow();
                echo 'JUMLAH KAPASITAS = '.$rtot->jumlah_tt;
                ?></t''h>
                </tr>
              </tfoot>
            </table>                                              
<p>&nbsp;</p>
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