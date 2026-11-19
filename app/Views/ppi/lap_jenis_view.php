<?= $this->extend('tpl/main') ?>
<?= $this->section('content') ?>
<section class="content">
  <div class="card card-outline card-info">
    <div class="card-header">
      <h3 class="card-title">Data PPI Per Jenis</h3>

      <?=card_element()?>
    </div>
    <div class="card-body">
      <form role="form" id="formfilter" method="post">
        <div class="row pb-2">
          <div class="col-lg-3 col-md-3"><?= text_date('txttgl1', date('01-m-Y'), '20', '', '[Tgl Periksa 1]') ?></div>
          <div class="col-lg-3 col-md-3"><?= text_date('txttgl2', date('d-m-Y'), '20', '', '[Tgl Periksa 2]') ?></div>
          <div class="col-lg-3 col-md-3">
            <label>[Jenis Rawat]</label>
            <select name="seljenis_rawat" id="seljenis_rawat" class="form-control form-control-sm">
              <option value="">[Semua]</option>
              <option value="2">IGD</option>
              <option value="3">Rawat Jalan</option>
              <option value="4">Rawat Inap</option>
            </select>
          </div>
          <div class="col-lg-3 col-md-3">
            <label>[Jenis HAIs]</label>
            <select name="seljenis_hais" id="seljenis_hais" class="form-control form-control-sm">
              <option value="">[Semua]</option>
              <option value="bakteremia">Bakteremia/Sepsis</option>
              <option value="vap">VAP</option>
              <option value="kemih">Infeksi Saluran Kemih</option>
              <option value="luka_op">Infeksi Luka Operasi</option>
              <option value="dekubitus">Dekubitus</option>
              <option value="plenitis">Plenitis</option>
            </select>
          </div>
        </div>
        <div class="row pb-2">
          <div class="col-lg-3 col-md-3"><?= text_('txtsearch', '', '100', '', '[Cari No RM / Nama / Diagnosa]') ?></div>
          <div class="col-lg-4 col-md-4"><?= btn_filter_small() ?></div>
          <div class="col-lg-2 col-md-2">
				<?= btn_custom_small('btnreload', 'Reload Data', 'btn-success', '<i class="fas fa-sync-alt"></i>') ?>
			</div>
        </div>
      </form>
      <p>&nbsp;</p>
      <table id="listdata" class="table table-bordered table-striped table-hover table-responsive" cellspacing="0" width="100%">
        <thead class="bg-gradient-lightblue">
          <tr>
            <th width="3%">NO</th>
            <th width="10%">Tgl Periksa</th>
            <th width="8%">No RM</th>
            <th width="18%">Nama Pasien</th>
            <th width="10%">Jenis Rawat</th>
            <th width="12%">Ruang/NoTT</th>
            <th width="22%">Jenis HAIs</th>
            <th width="12%">Antibiotika</th>
            <th width="10%">Pemeriksa</th>
          </tr>
        </thead>
        <tbody></tbody>
        <tfoot class="bg-gradient-lightblue">
          <tr>
            <th>NO</th>
            <th>Tgl Periksa</th>
            <th>No RM</th>
            <th>Nama Pasien</th>
            <th>Jenis Rawat</th>
            <th>Ruang/NoTT</th>
            <th>Jenis HAIs</th>
            <th>Antibiotika</th>
            <th>Pemeriksa</th>
          </tr>
        </tfoot>
      </table>
    </div>
  </div>
</section>
<?= $this->endSection() ?>
<?= $this->section('add_script') ?>
<script>
$(document).ready(function() {
  $("#txttgl1").datepicker({
    changeMonth: true,
    changeYear: true,
    dateFormat: "dd-mm-yy",
    yearRange: "-5:+1"
  });
  $("#txttgl2").datepicker({
    changeMonth: true,
    changeYear: true,
    dateFormat: "dd-mm-yy",
    yearRange: "-5:+1"
  });

  var otable = $("#listdata").DataTable({
    dom: '<"container-fluid"<"row"<"col"l><"col"B><"col"f>>>rt<"container-fluid"<"row"<"col"i><"col"p>>>',
    processing: true,
    serverSide: true,
    responsive: true,
    autoWidth: false,
    order: [[1, 'desc']],
    ajax: {
      url: "<?= base_url('ppi/get_data_laphais_jenis') ?>",
      type: "POST",
      data: function(data) {
        data.txttgl1 = $('#txttgl1').val();
        data.txttgl2 = $('#txttgl2').val();
        data.seljenis_rawat = $('#seljenis_rawat').val();
        data.seljenis_hais = $('#seljenis_hais').val();
        data.txtsearch = $('#txtsearch').val();
      },
      dataType: "json"
    },
    columnDefs: [
      {
        targets: [0],
        searchable: false,
        orderable: false,
        visible: true
      }
    ]
  });

  $('#btn-filter,#btnreload').on('click', function(e) {
    e.preventDefault();
    otable.draw();
  });

  $('#seljenis_rawat,#seljenis_hais').on('change', function() {
    otable.draw();
  });
});
</script>
<?= $this->endSection() ?>