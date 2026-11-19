<?= $this->extend('tpl/main') ?>
<?= $this->section('content') ?>
<style>
  thead th {
    background: #5aa2d6;
    color: #fff;
    text-align: center;
    vertical-align: middle;
  }
  tfoot th {
    background: #5aa2d6;
    color: #fff;
    text-align: center;
    vertical-align: middle;
  }
</style>
<section class="content">
  <div class="card card-outline card-info">
    <div class="card-header">
      <h3 class="card-title">Data RL 3.7 Neonatal, Bayi dan Balita</h3>
      <?=card_element()?>
    </div>
    <div class="card-body">
      <div class="row mb-3">
        <div class="col-md-3">
          <label>Bulan</label>
          <select id="filterBulan" class="form-control">
            <?php
            $namaBulan = [1=>'Januari',2=>'Februari',3=>'Maret',4=>'April',5=>'Mei',6=>'Juni',7=>'Juli',8=>'Agustus',9=>'September',10=>'Oktober',11=>'November',12=>'Desember'];
            $bulanIni = (int) date('n');
            foreach ($namaBulan as $angka => $nama) {
                $sel = ($angka == $bulanIni) ? 'selected' : '';
                echo "<option value=\"{$angka}\" {$sel}>{$nama}</option>";
            }
            ?>
          </select>
        </div>
        <div class="col-md-3">
          <label>Tahun</label>
          <select id="filterTahun" class="form-control">
            <?php
            $tahunIni = (int) date('Y');
            for ($t = $tahunIni; $t >= $tahunIni - 5; $t--) {
                echo "<option value=\"{$t}\">{$t}</option>";
            }
            ?>
          </select>
        </div>
        <div class="col-md-3 d-flex align-items-end">
          <button type="button" class="btn btn-primary" id="btnTampilkan">
            <i class="fas fa-search"></i> Tampilkan
          </button>
        </div>
      </div>
      <div class="mb-3">
        <button type="button" class="btn btn-success" id="exportExcel">
          <i class="fas fa-file-excel"></i> Export Excel
        </button>
      </div>
      <table id="listdata" class="table table-bordered table-striped table-hover" cellspacing="0" style="width: 100%;">
        <thead>
          <tr>
            <th rowspan="2" style="width: 5%;">No</th>
            <th rowspan="2" style="width: 25%;">Kelompok Umur</th>
            <th colspan="3" style="width: 35%;">Jumlah Pasien</th>
            <th colspan="3" style="width: 35%;">Pasien Meninggal</th>
          </tr>
          <tr>
            <th style="width: 12%;">Laki-laki</th>
            <th style="width: 12%;">Perempuan</th>
            <th style="width: 11%;">Jumlah</th>
            <th style="width: 12%;">Laki-laki</th>
            <th style="width: 12%;">Perempuan</th>
            <th style="width: 11%;">Jumlah</th>
          </tr>
        </thead>
        <tbody></tbody>
      </table>
    </div>
  </div>
</section>
<?= $this->endSection() ?>

<?= $this->section('add_script') ?>
<script type="text/javascript">
$(document).ready(function() {
  var table = $('#listdata').DataTable({
    processing: true,
    serverSide: true,
    ajax: {
      url: '<?= base_url("rekammedis/rl37_neonatal_bayi_getdata") ?>',
      type: 'POST',
      data: function(d) {
        d.bulan = $('#filterBulan').val();
        d.tahun = $('#filterTahun').val();
      }
    },
    columns: [
      { data: 'no', orderable: false, searchable: false, className: 'text-center' },
      { data: 'kelompok_umur', orderable: false },
      { data: 'laki_laki', className: 'text-center' },
      { data: 'perempuan', className: 'text-center' },
      { data: 'jumlah', className: 'text-center' },
      { data: 'mati_laki', className: 'text-center' },
      { data: 'mati_perempuan', className: 'text-center' },
      { data: 'jumlah_mati', className: 'text-center' }
    ],
    paging: false,
    searching: false,
    ordering: false,
    info: false
  });

  $('#btnTampilkan').on('click', function() {
    table.ajax.reload();
  });

  $('#exportExcel').on('click', function() {
    var bulan = $('#filterBulan option:selected').text();
    var tahun = $('#filterTahun').val();
    
    var htmlTable = '<html xmlns:o="urn:schemas-microsoft-com:office:office" xmlns:x="urn:schemas-microsoft-com:office:excel" xmlns="http://www.w3.org/TR/REC-html40">';
    htmlTable += '<head><meta charset="UTF-8"><!--[if gte mso 9]><xml><x:ExcelWorkbook><x:ExcelWorksheets><x:ExcelWorksheet>';
    htmlTable += '<x:Name>RL 3.7 Neonatal Bayi Balita</x:Name><x:WorksheetOptions><x:DisplayGridlines/></x:WorksheetOptions>';
    htmlTable += '</x:ExcelWorksheet></x:ExcelWorksheets></x:ExcelWorkbook></xml><![endif]--></head><body>';
    htmlTable += '<h3>RL 3.7 Neonatal, Bayi dan Balita</h3>';
    htmlTable += '<p>Periode: ' + bulan + ' ' + tahun + '</p>';
    htmlTable += '<table border="1"><thead>';
    htmlTable += '<tr><th rowspan="2">No</th><th rowspan="2">Kelompok Umur</th>';
    htmlTable += '<th colspan="3">Jumlah Pasien</th><th colspan="3">Pasien Meninggal</th></tr>';
    htmlTable += '<tr><th>Laki-laki</th><th>Perempuan</th><th>Jumlah</th>';
    htmlTable += '<th>Laki-laki</th><th>Perempuan</th><th>Jumlah</th></tr>';
    htmlTable += '</thead><tbody>';

    table.rows().every(function() {
      var data = this.data();
      htmlTable += '<tr>';
      htmlTable += '<td>' + data.no + '</td>';
      htmlTable += '<td>' + data.kelompok_umur + '</td>';
      htmlTable += '<td>' + data.laki_laki + '</td>';
      htmlTable += '<td>' + data.perempuan + '</td>';
      htmlTable += '<td>' + data.jumlah + '</td>';
      htmlTable += '<td>' + data.mati_laki + '</td>';
      htmlTable += '<td>' + data.mati_perempuan + '</td>';
      htmlTable += '<td>' + data.jumlah_mati + '</td>';
      htmlTable += '</tr>';
    });

    htmlTable += '</tbody></table></body></html>';

    var blob = new Blob([htmlTable], {
      type: 'application/vnd.ms-excel'
    });
    var link = document.createElement('a');
    link.href = URL.createObjectURL(blob);
    link.download = 'RL37_Neonatal_Bayi_Balita_' + tahun + '_' + $('#filterBulan').val() + '.xls';
    link.click();
  });
});
</script>
<?= $this->endSection() ?>
