<?= $this->extend("tpl/main") ?>
<?= $this->section("content") ?>
<section class="content">
  <div class="card card-outline card-info">
    <div class="card-header">
      <h3 class="card-title">Data</h3>

      <?= card_element() ?>
    </div>
    <div class="card-body">
        <p>&nbsp;</p>
        <table id="listdata" class="table table-bordered table-striped table-hover" cellspacing="0" style="width: 100%; table-layout: fixed;">
          <thead>
            <tr class="bg-gradient-lightblue">
              <th style="width: 5%;">NO</th>
              <th style="width: 30%;">Klinik / Unit</th>
              <th style="width: 30%;">Pasien Lama</th>
              <th style="width: 30%;">Pasien Baru</th>
              <th style="width: 30%;">Total</th>
            </tr>
          </thead>
          <tbody>
          </tbody>
          <tfoot>
            <tr class="bg-gradient-lightblue">
              <th style="width: 5%;">NO</th>
              <th style="width: 30%;">Klinik / Unit</th>
              <th style="width: 30%;">Pasien Lama</th>
              <th style="width: 30%;">Pasien Baru</th>
              <th style="width: 30%;">Total</th>
            </tr>
          </tfoot>
        </table>
      <p>&nbsp;</p>
    </div>
  </div>
</section>
<?= $this->endSection() ?>
