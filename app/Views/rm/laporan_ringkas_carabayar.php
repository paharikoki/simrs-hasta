<?php
use App\Models\Mapp;
use App\Models\Mlap;
use App\Models\Mrajal;
use App\Models\Mranap;
use App\Libraries\Lsimrs;
use App\Libraries\Lapp;
$this->request = \Config\Services::request();
$this->mapp = new Mapp();
$this->mlap = new Mlap();
$this->mrajal = new Mrajal();
$this->mranap = new Mranap();
$this->simrs = new Lsimrs();
$this->lapp = new Lapp();
$this->db = db_connect();
?>
<?= $this->extend('tpl/main') ?>
<?= $this->section('content') ?>
<style>
  .pivot-scroll {
    width: 100%;
    overflow-x: auto;
    overflow-y: hidden;
  }
  .pivot-scroll table {
    min-width: 2200px;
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
    left: 0;
    min-width: 70px;
    width: 70px;
    text-align: center;
  }
  .sticky-col-left-1 {
    left: 70px;
    min-width: 220px;
    width: 220px;
    z-index: 3;
  }
  thead .sticky-col,
  tfoot .sticky-col {
    z-index: 4;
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
      <h3 class="card-title">Laporan Ringkas Per Cara Bayar</h3>
      <?=card_element()?>
    </div>
    <div class="card-body">
      <form method="post" name="frm" id="frm">
        <div class="row gap-1">
          <div class="col-3">
            <div class="gap-2 d-flex flex-column">
              <?php echo text_date('txttgl1', date('01-m-Y'), '10', '','[Tanggal Awal]'); ?>
              <?php echo text_date('txttgl2', date('d-m-Y'), '10', '','[Tanggal Akhir]'); ?>
            </div>
          </div>
          <div class="col-3">
            <label class="form-label">Sumber Data</label>
            <select name="selrawat" id="selrawat" class="form-control form-control-sm">
              <option value="rajal">Rawat Jalan</option>
              <option value="ranap">Rawat Inap</option>
            </select>
          </div>
        </div>
        <div class="row gap-1 pt-2">
          <div class="col-3 d-flex gap-2 align-items-center">
            <?php echo btn_filter_small(); ?>
            <button type="button" id="btn-print" class="btn btn-sm btn-success" style="display:none!important;">
              <i class="fas fa-print"></i> Print
            </button>
          </div>
        </div>
      </form>

      <p>&nbsp;</p>

      <div id="resultContainer">
        <div class="row">
          <div class="col-12">
            <div class="pivot-scroll">
              <table class="table table-bordered table-striped" style="width:100%">
                <thead class="bg-gradient-lightblue" id="tblPoliHead"></thead>
                <tbody id="tblPoliBody">
                  <tr>
                    <td colspan="30" style="text-align:center;">Klik Filter untuk menampilkan data</td>
                  </tr>
                </tbody>
                <tfoot id="tblPoliFoot"></tfoot>
              </table>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
<?= $this->endSection() ?>
<?= $this->section('add_script') ?>
<script type="text/javascript">
$(document).ready(function() {
    // Set default dates
    $('input[name="txttgl1"]').datepicker({
        changeMonth: true,
        changeYear: true,
        dateFormat: "dd-mm-yy",
        yearRange: "-5:+0",
        numberOfMonths: 1
    });
    $('input[name="txttgl2"]').datepicker({
        changeMonth: true,
        changeYear: true,
        dateFormat: "dd-mm-yy",
        yearRange: "-5:+0",
        numberOfMonths: 1
    });

    // Handle filter button
    $('#btn-filter').click(function() {
        var tgl1 = $('#txttgl1').val();
        var tgl2 = $('#txttgl2').val();

        if (!tgl1 || !tgl2) {
            alert('Tanggal harus diisi!');
            return;
        }

        loadLaporan(tgl1, tgl2);
    });

    $('#selrawat').change(function() {
        var tgl1 = $('#txttgl1').val();
        var tgl2 = $('#txttgl2').val();

        if (tgl1 && tgl2) {
            loadLaporan(tgl1, tgl2);
        }
    });

    // Handle tombol print
    $('#btn-print').click(function() {
        var tgl1   = $('#txttgl1').val();
        var tgl2   = $('#txttgl2').val();
        var sumber = $('#selrawat').val() || 'rajal';
        var url    = '<?= base_url("rekammedis/print_cara_bayar") ?>'
                   + '?tgl1=' + encodeURIComponent(tgl1)
                   + '&tgl2=' + encodeURIComponent(tgl2)
                   + '&sumber=' + encodeURIComponent(sumber);
        window.open(url, '_blank');
    });

    // Handle reset button
    $('#btn-reset').click(function() {
        $('#frm')[0].reset();
        $('#selrawat').val('rajal');
        $('#tableBody').html('<tr><td colspan="6" style="text-align:center;">Klik Filter untuk menampilkan data</td></tr>');
        $('#totalUmum').text('0');
        $('#totalBpjs').text('0');
        $('#totalLainlain').text('0');
        $('#totalJumlah').text('0');

        // Reset pivot table
        $('#tblPoliHead').empty();
        $('#tblPoliBody').empty();
        $('#tblPoliFoot').empty();
    });

    function loadLaporan(tgl1, tgl2) {
        // first: per-jenis pelayanan (existing)

        // second: per-poli pivot per cara bayar
        var sumber = $('#selrawat').val() || 'rajal';
      var penjamin = $('#selcarabayar').val() || '';
        $.ajax({
            url: '<?= base_url("rekammedis/rekap_poli_carabayar_data") ?>',
            type: 'POST',
            dataType: 'json',
            data: {
                tgl1: tgl1,
                tgl2: tgl2,
          penjamin: penjamin,
                sumber: sumber
            },
            success: function(res) {
                if (res.status === 'success') {
                    renderPoliTable(res.carabayar, res.data, res.sumber);
                    $('#btn-print').show().css('display','inline-block');
                }
            },
            error: function(e){ console.error(e); }
        });
    }

    function renderPoliTable(carabayar, data, sumber) {
        var labelKolom = (sumber === 'ranap') ? 'Nama Kamar' : 'Klinik';
        // build header
      var thead = '<tr class="bg-gradient-lightblue"><th class="bg-gradient-lightblue sticky-col sticky-col-left-0" style="width:5%;">No</th><th class="bg-gradient-lightblue sticky-col sticky-col-left-1" style="width:15%;">' + labelKolom + '</th>';
        carabayar.forEach(function(cb){ thead += '<th style="text-align:center;">'+cb.NAMA+'</th>'; });
        thead += '<th style="width:10%;text-align:center;">Total</th></tr>';
        $('#tblPoliHead').html(thead);

        var body = '';
        var totals = {};
        carabayar.forEach(function(cb){ totals['cb_'+cb.ID]=0; });
        var grand = 0;
        var no = 1;

        data.forEach(function(row){
            var r = '<tr>';
          r += '<td class="sticky-col sticky-col-left-0" style="text-align:center;">' + no + '</td>';
          r += '<td class="sticky-col sticky-col-left-1">' + (sumber === 'ranap' ? row.nama_kamar : row.nama_poli) + '</td>';
            var rowTotal = 0;
            carabayar.forEach(function(cb){
                var key = 'cb_'+cb.ID;
                var val = parseInt(row[key]) || 0;
                r += '<td style="text-align:center;">' + (val > 0 ? val : '0') + '</td>';
                totals[key] = (totals[key]||0) + val;
                rowTotal += val;
            });
            r += '<td style="text-align:center;"><strong>'+rowTotal+'</strong></td>';
            r += '</tr>';
            body += r;
            grand += rowTotal;
            no++;
        });
        $('#tblPoliBody').html(body);

        var f = '<tr class="bg-gradient-lightblue"><td class="bg-gradient-lightblue sticky-col sticky-col-left-0" style="text-align:center;"><strong>TOTAL</strong></td><td class="bg-gradient-lightblue sticky-col sticky-col-left-1"></td>';
        carabayar.forEach(function(cb){ f += '<td style="text-align:center;"><strong>'+(totals['cb_'+cb.ID]||0)+'</strong></td>'; });
        f += '<td style="text-align:center;"><strong>'+grand+'</strong></td></tr>';
        $('#tblPoliFoot').html(f);
    }

    function renderTable(data) {
        var html = '';
        var totalUmum = 0, totalBpjs = 0, totalLainlain = 0, totalJumlah = 0;
        var no = 1;

        $.each(data, function(index, row) {
            html += '<tr>';
            html += '<td style="text-align:center;">' + no + '</td>';
            html += '<td>' + row.jenispelayanan + '</td>';
            html += '<td style="text-align:center;">' + row.umum + '</td>';
            html += '<td style="text-align:center;">' + row.bpjs + '</td>';
            html += '<td style="text-align:center;">' + row.lainlain + '</td>';
            html += '<td style="text-align:center;">' + row.jumlah + '</td>';
            html += '</tr>';

            totalUmum += parseInt(row.umum);
            totalBpjs += parseInt(row.bpjs);
            totalLainlain += parseInt(row.lainlain);
            totalJumlah += parseInt(row.jumlah);
            no++;
        });

        $('#tableBody').html(html);
        $('#totalUmum').text(totalUmum);
        $('#totalBpjs').text(totalBpjs);
        $('#totalLainlain').text(totalLainlain);
        $('#totalJumlah').text(totalJumlah);
    }
});
</script>
<?= $this->endSection() ?>
