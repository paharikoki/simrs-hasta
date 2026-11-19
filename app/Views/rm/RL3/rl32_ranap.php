<?= $this->extend("tpl/main") ?>
<?= $this->section("content") ?>
<style>
  .pivot-scroll {
    width: 100%;
    overflow-x: auto;
    overflow-y: hidden;
  }
  .pivot-scroll table {
    min-width: 2500px;
    white-space: nowrap;
    border-collapse: separate;
    border-spacing: 0;
  }
  .pivot-scroll th,
  .pivot-scroll td {
    vertical-align: middle;
  }
  .sticky-col {
    position: sticky;
    background-clip: padding-box;
    z-index: 2;
    box-shadow: 2px 0 0 #d9e2ec;
  }
  .sticky-col-left-0 {
    left: 0 !important;
    min-width: 70px;
    width: 70px;
    text-align: center;
    position: sticky !important;
  }
  .sticky-col-left-1 {
    left: 70px !important;
    min-width: 220px;
    width: 220px;
    z-index: 3;
    position: sticky !important;
  }
  .sticky-col-left-2 {
    left: 290px !important;
    min-width: 300px;
    width: 300px;
    z-index: 3;
    position: sticky !important;
  }
  thead .sticky-col,
  tfoot .sticky-col {
    z-index: 4;
    background: #5aa2d6 !important;
    color: #fff;
  }
  thead th {
    background: #5aa2d6;
    color: #fff;
  }
  thead .sticky-col-left-0,
  tfoot .sticky-col-left-0 {
    z-index: 5;
  }
  thead .sticky-col-left-1,
  tfoot .sticky-col-left-1 {
    z-index: 6;
  }
  tbody tr:nth-child(odd) .sticky-col {
    background: #f8f9fb;
  }
  tbody tr:nth-child(even) .sticky-col {
    background: #ffffff;
  }
  tbody tr:hover .sticky-col {
    background: #eef5fb;
  }
  tfoot .sticky-col {
    background: #5aa2d6;
    color: #fff;
  }
</style>
<section class="content">
  <div class="card card-outline card-info">
    <div class="card-header">
      <h3 class="card-title">Data RL 3.2 Rawat Inap</h3>
      <?= card_element() ?>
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
      <div class="pivot-scroll">
        <table id="listdata" class="table table-bordered table-striped table-hover" style="width: 100%;">
          <thead>
            <tr>
              <th rowspan="2" class="sticky-col sticky-col-left-0">No</th>
              <th rowspan="2" class="sticky-col sticky-col-left-1">Jenis Pelayanan (Poli)</th>
              <!-- <th rowspan="2" class="sticky-col sticky-col-left-2">Penyakit yang Relevan</th> -->
              <th rowspan="2" style="min-width: 100px; width: 100px; text-align: center;">Pasien Awal Bulan</th>
              <th rowspan="2" style="min-width: 100px; width: 100px; text-align: center;">Pasien Masuk</th>
              <th rowspan="2" style="min-width: 100px; width: 100px; text-align: center;">Pasien Pindahan</th>
              <th rowspan="2" style="min-width: 100px; width: 100px; text-align: center;">Pasien Dipindahkan</th>
              <th rowspan="2" style="min-width: 100px; width: 100px; text-align: center;">Pasien Keluar Hidup</th>
              <th colspan="4" class="text-center">Pasien Keluar Mati</th>
              <th rowspan="2" style="min-width: 100px; width: 100px; text-align: center;">Jumlah Lama Dirawat</th>
              <th rowspan="2" style="min-width: 100px; width: 100px; text-align: center;">Pasien Akhir Bulan</th>
              <th rowspan="2" style="min-width: 100px; width: 100px; text-align: center;">Jumlah Hari Perawatan</th>
              <th colspan="6" class="text-center">Rincian Hari Perawatan Per Kelas</th>
              <th rowspan="2" style="min-width: 120px; width: 120px; text-align: center;">Jumlah Alokasi TT Awal Bulan</th>
            </tr>
            <tr>
              <th style="min-width: 100px; width: 100px; text-align: center;">Pria &lt; 48 jam</th>
              <th style="min-width: 100px; width: 100px; text-align: center;">Pria &gt;= 48 jam</th>
              <th style="min-width: 100px; width: 100px; text-align: center;">Wanita &lt; 48 jam</th>
              <th style="min-width: 100px; width: 100px; text-align: center;">Wanita &gt;= 48 jam</th>
              <th style="min-width: 80px; width: 80px; text-align: center;">VVIP</th>
              <th style="min-width: 80px; width: 80px; text-align: center;">VIP</th>
              <th style="min-width: 80px; width: 80px; text-align: center;">1</th>
              <th style="min-width: 80px; width: 80px; text-align: center;">2</th>
              <th style="min-width: 80px; width: 80px; text-align: center;">3</th>
              <th style="min-width: 80px; width: 80px; text-align: center;">Khusus</th>
            </tr>
          </thead>
          <tbody></tbody>
        </table>
      </div>

    </div>
  </div>
</section>

<script>
<?= $this->endSection() ?>

<?= $this->section("add_script") ?>
<script type="text/javascript">
$(document).ready(function() {
  var table = $('#listdata').DataTable({
    processing: true,
    serverSide: true,
    ajax: {
      url: '<?= base_url("rekammedis/rl32_ranap_getdata") ?>',
      type: 'POST',
      data: function(d) {
        d.bulan = $('#filterBulan').val();
        d.tahun = $('#filterTahun').val();
      }
    },
    columns: [
      {
        data: 'no',
        orderable: false,
        searchable: false,
        className: 'sticky-col sticky-col-left-0',
        width: '70px'
      },
      {
        data: 'jenis_pelayanan',
        className: 'sticky-col sticky-col-left-1',
        orderable: false,
      },
      // {
      //   data: 'penyakit',
      //   className: 'sticky-col sticky-col-left-2',
      //   orderable: false,
      //   width: '300px',
      //   render: function(data, type, row) {
      //     if (type === 'display') {
      //       return '<small>' + data + '</small>';
      //     }
      //     return data;
      //   }
      // },
      { data: 'pasien_awal_bulan', className: 'text-center' },
      { data: 'pasien_masuk', className: 'text-center' },
      { data: 'pasien_pindahan', className: 'text-center' },
      { data: 'pasien_dipindahkan', className: 'text-center' },
      { data: 'pasien_keluar_hidup', className: 'text-center' },
      { data: 'pria_mati_48', className: 'text-center' },
      { data: 'pria_mati_48_lebih', className: 'text-center' },
      { data: 'wanita_mati_48', className: 'text-center' },
      { data: 'wanita_mati_48_lebih', className: 'text-center' },
      { data: 'jumlah_lama_dirawat', className: 'text-center' },
      { data: 'pasien_akhir_bulan', className: 'text-center' },
      { data: 'jumlah_hari_perawatan', className: 'text-center' },
      { data: 'hari_vvip', className: 'text-center' },
      { data: 'hari_vip', className: 'text-center' },
      { data: 'hari_kelas1', className: 'text-center' },
      { data: 'hari_kelas2', className: 'text-center' },
      { data: 'hari_kelas3', className: 'text-center' },
      { data: 'hari_khusus', className: 'text-center' },
      { data: 'jumlah_alokasi_tt', className: 'text-center' }
    ],
    scrollX: true,
    paging: true,
    pageLength: 25,
    searching: true,
    ordering: true,
    createdRow: function(row, data, dataIndex) {
      $(row).find('td:eq(0)').addClass('sticky-col sticky-col-left-0');
      $(row).find('td:eq(1)').addClass('sticky-col sticky-col-left-1');
      // $(row).find('td:eq(2)').addClass('sticky-col sticky-col-left-2');
    }
  });

  // Reload table saat tombol Tampilkan diklik
  $('#btnTampilkan').on('click', function() {
    table.ajax.reload();
  });

  $('#exportExcel').on('click', function() {
    // Generate Excel with proper merged headers
    var htmlTable = '<html xmlns:o="urn:schemas-microsoft-com:office:office" xmlns:x="urn:schemas-microsoft-com:office:excel" xmlns="http://www.w3.org/TR/REC-html40">';
    htmlTable += '<head><meta charset="UTF-8"><!--[if gte mso 9]><xml><x:ExcelWorkbook><x:ExcelWorksheets><x:ExcelWorksheet>';
    htmlTable += '<x:Name>RL 3.2 Rawat Inap</x:Name><x:WorksheetOptions><x:DisplayGridlines/></x:WorksheetOptions>';
    htmlTable += '</x:ExcelWorksheet></x:ExcelWorksheets></x:ExcelWorkbook></xml><![endif]--></head><body><table><tbody>';

    // Header row 1
    htmlTable += '<tr>';
    htmlTable += '<th rowspan="2">No</th>';
    htmlTable += '<th rowspan="2">Jenis Pelayanan (Poli)</th>';
    htmlTable += '<th rowspan="2">Penyakit yang Relevan</th>';
    htmlTable += '<th rowspan="2">Pasien Awal Bulan</th>';
    htmlTable += '<th rowspan="2">Pasien Masuk</th>';
    htmlTable += '<th rowspan="2">Pasien Pindahan</th>';
    htmlTable += '<th rowspan="2">Pasien Dipindahkan</th>';
    htmlTable += '<th rowspan="2">Pasien Keluar Hidup</th>';
    htmlTable += '<th colspan="4">Pasien Keluar Mati</th>';
    htmlTable += '<th rowspan="2">Jumlah Lama Dirawat</th>';
    htmlTable += '<th rowspan="2">Pasien Akhir Bulan</th>';
    htmlTable += '<th rowspan="2">Jumlah Hari Perawatan</th>';
    htmlTable += '<th colspan="6">Rincian Hari Perawatan Per Kelas</th>';
    htmlTable += '<th rowspan="2">Jumlah Alokasi TT Awal Bulan</th>';
    htmlTable += '</tr>';

    // Header row 2
    htmlTable += '<tr>';
    htmlTable += '<th>Pasien Pria Keluar Mati &lt;48 Jam</th>';
    htmlTable += '<th>Pasien Pria Keluar Mati &gt;=48 Jam</th>';
    htmlTable += '<th>Pasien Wanita Keluar Mati &lt;48 Jam</th>';
    htmlTable += '<th>Pasien Wanita Keluar Mati &gt;=48 Jam</th>';
    htmlTable += '<th>Hari Perawatan VVIP</th>';
    htmlTable += '<th>Hari Perawatan VIP</th>';
    htmlTable += '<th>Hari Perawatan 1</th>';
    htmlTable += '<th>Hari Perawatan 2</th>';
    htmlTable += '<th>Hari Perawatan 3</th>';
    htmlTable += '<th>Hari Perawatan Khusus</th>';
    htmlTable += '</tr>';

    // Data rows
    table.rows({search: 'applied'}).every(function() {
      var data = this.data();
      htmlTable += '<tr>';
      htmlTable += '<th> <!-- -->' + data.no + '<!-- --> </th>';
      htmlTable += '<th> <!-- -->' + data.jenis_pelayanan + '<!-- --> </th>';
      htmlTable += '<th> <!-- -->' + data.penyakit + '<!-- --> </th>';
      htmlTable += '<th> <!-- -->' + data.pasien_awal_bulan + '<!-- --> </th>';
      htmlTable += '<th> <!-- -->' + data.pasien_masuk + '<!-- --> </th>';
      htmlTable += '<th> <!-- -->' + data.pasien_pindahan + '<!-- --> </th>';
      htmlTable += '<th> <!-- -->' + data.pasien_dipindahkan + '<!-- --> </th>';
      htmlTable += '<th> <!-- -->' + data.pasien_keluar_hidup + '<!-- --> </th>';
      htmlTable += '<th> <!-- -->' + data.pria_mati_48 + '<!-- --> </th>';
      htmlTable += '<th> <!-- -->' + data.pria_mati_48_lebih + '<!-- --> </th>';
      htmlTable += '<th> <!-- -->' + data.wanita_mati_48 + '<!-- --> </th>';
      htmlTable += '<th> <!-- -->' + data.wanita_mati_48_lebih + '<!-- --> </th>';
      htmlTable += '<th> <!-- -->' + data.jumlah_lama_dirawat + '<!-- --> </th>';
      htmlTable += '<th> <!-- -->' + data.pasien_akhir_bulan + '<!-- --> </th>';
      htmlTable += '<th> <!-- -->' + data.jumlah_hari_perawatan + '<!-- --> </th>';
      htmlTable += '<th> <!-- -->' + data.hari_vvip + '<!-- --> </th>';
      htmlTable += '<th> <!-- -->' + data.hari_vip + '<!-- --> </th>';
      htmlTable += '<th> <!-- -->' + data.hari_kelas1 + '<!-- --> </th>';
      htmlTable += '<th> <!-- -->' + data.hari_kelas2 + '<!-- --> </th>';
      htmlTable += '<th> <!-- -->' + data.hari_kelas3 + '<!-- --> </th>';
      htmlTable += '<th> <!-- -->' + data.hari_khusus + '<!-- --> </th>';
      htmlTable += '<th> <!-- -->' + data.jumlah_alokasi_tt + '<!-- --> </th>';
      htmlTable += '</tr>';
    });

    htmlTable += '</tbody></table></body></html>';

    // Download
    var blob = new Blob([htmlTable], {
      type: 'application/vnd.ms-excel'
    });
    var link = document.createElement('a');
    link.href = URL.createObjectURL(blob);
    link.download = 'RL32_Rawat_Inap_' + new Date().getTime() + '.xls';
    link.click();
  });
});
</script>
<?= $this->endSection() ?>
