<?php
use App\Models\Mapp;
use App\Libraries\Lsimrs;
use App\Libraries\Lapp;
$this->request = \Config\Services::request();
$this->mapp = new Mapp();
$this->simrs = new Lsimrs();
$this->lapp = new Lapp();
$this->db = db_connect();
?>
<?= $this->extend('tpl/main') ?>
<?= $this->section('content') ?>
<section class="content">
  <div class="card card-outline card-info">
    <div class="card-header">
      <h3 class="card-title">Sensus Harian</h3>
      <?=card_element()?>
    </div>
    <div class="card-body">
      <?php $qcarabayar = $this->db->query("SELECT ID,NAMA FROM m_carabayar ORDER BY NAMA ASC")->getResultArray(); ?>
      <?php $qruangranap = $this->db->query("SELECT ID,NAMA FROM m_ruang WHERE STATUSID=1 ORDER BY NAMA ASC")->getResultArray(); ?>
      
      <form method="get" name="cari" id="cari">
        <div class="row match-height">
          <div class="col-3">
            <?php echo text_date('txttgl', date('d-m-Y'), '10', '','[Tanggal]'); ?>
          </div>
          <div class="col-3">
            <select name="selcarabayar" id="selcarabayar" class="form-control form-control-sm">
              <option value="">[Cara Bayar]</option>
              <?php foreach ($qcarabayar as $cb) { ?>
                <option value="<?= $cb['ID'] ?>"><?= $cb['NAMA'] ?></option>
              <?php } ?>
            </select>
          </div>
          <div class="col-3">
            <select name="selruangranap" id="selruangranap" class="form-control form-control-sm">
              <option value="">[Ruangan Ranap]</option>
              <?php foreach ($qruangranap as $rr) { ?>
                <option value="<?= $rr['ID'] ?>"><?= $rr['NAMA'] ?></option>
              <?php } ?>
            </select>
          </div>
          <div class="col-3">
            <button type="button" id="btn-filter" class="btn btn-sm btn-primary">Filter</button>
            <button type="button" id="btn-print-sensus" class="btn btn-sm btn-outline-secondary">Print</button>
          </div>
        </div>
      </form>

      <p>&nbsp;</p>

      <!-- PASIEN MASUK Section -->
      <h5 class="mt-4"><strong>PASIEN MASUK RUMAH SAKIT</strong></h5>
      <table id="tbl-masuk" class="table table-bordered table-striped table-hover table-sm">
        <thead>
          <tr class="bg-gradient-lightblue">
            <th width="5%">NO</th>
            <th width="10%">NO RM</th>
            <th width="15%">Nama Pasien</th>
            <th width="5%">JK</th>
            <th width="10%">MRS</th>
            <th width="8%">Kamar</th>
            <th width="12%">Cara Bayar</th>
            <th width="12%">Dokter</th>
            <th width="15%">Asal Rujukan</th>
          </tr>
        </thead>
        <tbody></tbody>
      </table>

      <p>&nbsp;</p>

      <!-- PASIEN KELUAR Section -->
      <h5 class="mt-4"><strong>PASIEN KELUAR RUMAH SAKIT</strong></h5>
      <table id="tbl-keluar" class="table table-bordered table-striped table-hover table-sm">
        <thead>
          <tr class="bg-gradient-lightblue">
            <th width="5%">NO</th>
            <th width="10%">NO RM</th>
            <th width="15%">Nama Pasien</th>
            <th width="5%">JK</th>
            <th width="8%">Kamar</th>
            <th width="10%">Tgl Masuk</th>
            <th width="10%">Tgl Keluar</th>
            <th width="8%">LOS</th>
            <th width="12%">Cara Bayar</th>
            <th width="15%">Keterangan</th>
          </tr>
        </thead>
        <tbody></tbody>
      </table>
      <p>&nbsp;</p>
    </div>
  </div>
</section>
<?= $this->endSection() ?>

<?= $this->section('add_script') ?>
<script type="text/javascript">
$(document).ready(function () {
  // Set default date to today
  $('#txttgl').val('<?php echo date('d-m-Y'); ?>');
  
  // Load data on page load
  loadSensusData();

  // Filter button click
  $('#btn-filter').click(function(){
    loadSensusData();
  });

  // Print button click
  $('#btn-print-sensus').on('click', function () {
    var tgl = $('#txttgl').val() || '';
    var penjamin = $('#selcarabayar').val() || '';
    var idkamar = $('#selruangranap').val() || '';

    // Validasi: ruang harus dipilih
    if (idkamar === '') {
      alert('Silakan pilih ruangan terlebih dahulu sebelum print!');
      $('#selruangranap').focus();
      return false;
    }

    var printUrl = "<?= base_url('rekammedis/print_sensus_harian') ?>"
      + "?txttgl1=" + encodeURIComponent(tgl)
      + "&selcarabayar=" + encodeURIComponent(penjamin)
      + "&selruangranap=" + encodeURIComponent(idkamar);

    window.open(printUrl, '_blank');
  });

  // Datepicker
  $("#txttgl").datepicker({
    changeMonth: true,
    changeYear: true,
    dateFormat: "dd-mm-yy",
    yearRange: "-5:+0",
    numberOfMonths: 1
  });

  // Function to load sensus data
  function loadSensusData() {
    var tgl = $('#txttgl').val();
    var penjamin = $('#selcarabayar').val();
    var idkamar = $('#selruangranap').val();

    $.ajax({
      url: "<?=base_url('rekammedis/sensusharian_getdata')?>",
      type: "POST",
      data: {
        txttgl: tgl,
        selcarabayar: penjamin,
        selruangranap: idkamar
      },
      dataType: "json",
      success: function(response) {
        // Load pasien masuk
        var htmlMasuk = '';
        var noMasuk = 1;
        $.each(response.pasien_masuk, function(i, item) {
          htmlMasuk += '<tr>';
          htmlMasuk += '<td>' + noMasuk + '</td>';
          htmlMasuk += '<td>' + item.NOMR + '</td>';
          htmlMasuk += '<td>' + item.namapasien + '</td>';
          htmlMasuk += '<td>' + item.JENISKELAMIN + '</td>';
          htmlMasuk += '<td>' + item.MRS + '</td>';
          htmlMasuk += '<td>' + item.namakamar + '</td>';
          htmlMasuk += '<td>' + item.carabayar + '</td>';
          htmlMasuk += '<td>' + item.nama_dokter + '</td>';
          htmlMasuk += '<td>' + (item.NAMA_PPK_RUJUK || '-') + '</td>';
          htmlMasuk += '</tr>';
          noMasuk++;
        });
        $('#tbl-masuk tbody').html(htmlMasuk);

        // Load pasien keluar
        var htmlKeluar = '';
        var noKeluar = 1;
        $.each(response.pasien_keluar, function(i, item) {
          htmlKeluar += '<tr>';
          htmlKeluar += '<td>' + noKeluar + '</td>';
          htmlKeluar += '<td>' + item.NOMR + '</td>';
          htmlKeluar += '<td>' + item.namapasien + '</td>';
          htmlKeluar += '<td>' + item.JENISKELAMIN + '</td>';
          htmlKeluar += '<td>' + item.namakamar + '</td>';
          htmlKeluar += '<td>' + item.tgl_masuk + '</td>';
          htmlKeluar += '<td>' + item.tgl_keluar + '</td>';
          htmlKeluar += '<td>' + item.los + '</td>';
          htmlKeluar += '<td>' + item.carabayar + '</td>';
          htmlKeluar += '<td>' + (item.NAMASTATUS || '-') + '</td>';
          htmlKeluar += '</tr>';
          noKeluar++;
        });
        $('#tbl-keluar tbody').html(htmlKeluar);
      },
      error: function(err) {
        alert('Error loading data');
        console.log(err);
      }
    });
  }
});
</script>
<?= $this->endSection() ?>