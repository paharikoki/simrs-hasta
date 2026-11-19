<?= $this->extend('tpl/main') ?>
<?= $this->section('content') ?>
<section class="content">
  <div class="card card-outline card-info">
    <div class="card-header">
      <h3 class="card-title">Data</h3>

      <?=card_element()?>
    </div>
    <div class="card-body">
    <table id="data" class="table table-bordered table-striped table-hover table-responsive" cellspacing="0" width="100%" align="center">
        <thead class="bg-gradient-cyan">
          <tr>
              <th width="5%">NoRM</th>
              <th width="12%">Nama Pasien</th>
              <th width="9%"> Tgl Lahir</th>
              <th width="18%">Alamat</th>
              <th width="10%">NO KTP</th>
              <th width="7%">L/P</th>
              <th width="8%">No Telp</th>
              <th width="7%">Awal Daftar</th>
              <th width="10%">Action</th>
          </tr>
        </thead> 
        <tbody>
        </tbody>

        <tfoot class="bg-gradient-cyan">
          <tr>
              <th width="5%">NoRM</th>
              <th width="12%">Nama Pasien</th>
              <th width="9%"> Tgl Lahir</th>
              <th width="18%">Alamat</th>
              <th width="10%">NO KTP</th>
              <th width="7%">L/P</th>
              <th width="8%">No Telp</th>
              <th width="7%">Awal Daftar</th>
              <th width="10%">Action</th>
          </tr>
        </tfoot>           
    </table>                           
    </div>
  </div>
</section>
<?= $this->endSection() ?>