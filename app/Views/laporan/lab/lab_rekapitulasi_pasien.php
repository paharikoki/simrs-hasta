<?php
use App\Models\Mapp;
use App\Libraries\Lsimrs;
$this->request = \Config\Services::request();
$this->mapp = new Mapp();
$this->simrs = new Lsimrs();
$this->db = db_connect();
?>
<?= $this->extend('tpl/main') ?>
<?= $this->section('content') ?>
<section class="content">
  <div class="card card-outline card-info">
    <div class="card-header">
      <h3 class="card-title">Rekapitulasi Kunjungan Pasien Lab</h3>

      <?=card_element()?>
    </div>
    <div class="card-body">
      <form method="post" name="cari" id="cari">
        <div class="row match-height">
          <div class="col-lg-2 col-md-2">
            <select name="selmode" id="selmode" class="form-control form-control-sm">
              <option value="bulan">Per Bulan</option>
              <option value="tanggal">Rentang Tanggal</option>
            </select>
          </div>
          <div class="col-lg-2 col-md-2" id="box-bulan">
            <?=text_date('txtbulan', date('Y-m'), '10', '', '[Bulan]')?>
          </div>
          <div class="col-lg-2 col-md-2" id="box-tgl1" style="display:none;">
            <?=text_date('txttgl1', date('01-m-Y'), '10', '', '[Tanggal Awal]')?>
          </div>
          <div class="col-lg-2 col-md-2" id="box-tgl2" style="display:none;">
            <?=text_date('txttgl2', date('d-m-Y'), '10', '', '[Tanggal Akhir]')?>
          </div>
          <div class="col-lg-2 col-md-2">
            <?php
              $_arr = array('2'=>'IGD','3'=>'Rawat Jalan','4'=>'Rawat Inap');
              echo '<select name="seljenis" id="seljenis" class="form-control form-control-sm"><option value="">[Semua Layanan]</option>';
              foreach ($_arr as $key=>$val) :
                echo '<option value="'.$key.'">'.$val.'</option>';
              endforeach;
              echo '</select>';
            ?>
          </div>
          <div class="col-lg-2 col-md-2"><?=$this->simrs->penjamin('', 0)?></div>
        </div>
        <div class="row match-height mt-2">
          <div class="col-lg-4 col-md-4">
            <?=btn_filter_small()?>
            <?=btn_print_small('btnprint','Cetak')?>
          </div>
        </div>
      </form>
      <p>&nbsp;</p>

      <h5 class="text-center" style="font-weight: bold;" id="judul-periode"></h5>
      <table id="listdata" class="table table-bordered table-hover table-striped" cellspacing="0" width="100%" align="center">
        <thead class="bg-gradient-lightblue">
          <tr>
            <th width="8%" class="text-center">No.</th>
            <th width="62%" class="text-center">Unit Kegiatan</th>
            <th width="30%" class="text-center">Jumlah</th>
          </tr>
        </thead>
        <tbody id="tbody-data">
          <tr><td colspan="3" class="text-center">Klik Filter untuk menampilkan data</td></tr>
        </tbody>
        <tfoot class="bg-gradient-lightblue">
          <tr>
            <th colspan="2" class="text-right">TOTAL KESELURUHAN</th>
            <th class="text-center" id="grand-total">0</th>
          </tr>
        </tfoot>
      </table>
      <p>&nbsp;</p>
    </div>
  </div>
</section>
<?= $this->endSection() ?>
<?= $this->section('add_script') ?>
<link href="<?=PLUGIN_URL?>jquery-ui/jquery-ui-timepicker-addon.min.css" rel="stylesheet" type="text/css">
<script src="<?=PLUGIN_URL?>jquery-ui/jquery-ui-timepicker-addon.min.js"></script>
<script>
$(document).ready(function(){
  <?=$add_js?>

  // datepicker bulan (YYYY-MM)
  $("#txtbulan").datepicker({
    dateFormat: 'yy-mm',
    yearRange: "-5:+0",
    changeMonth: true,
    changeYear: true,
    showButtonPanel: false,
    onClose: function(dateText, inst) {
      var month = $("#ui-datepicker-div .ui-datepicker-month :selected").val();
      var year = $("#ui-datepicker-div .ui-datepicker-year :selected").val();
      $(this).val($.datepicker.formatDate('yy-mm', new Date(year, month, 1)));
    }
  });

  $("#txtbulan").focus(function () {
    $(".ui-datepicker-calendar").hide();
    $("#ui-datepicker-div").position({ my: "center top", at: "center bottom", of: $(this) });
  });

  // datepicker rentang tanggal
  $("#txttgl1").datepicker({
    changeMonth: true, changeYear: true, dateFormat: "dd-mm-yy",
    yearRange: "-5:+0", numberOfMonths: 1,
    onClose: function(selectedDate) { $("#txttgl2").datepicker("option", "minDate", selectedDate); }
  });
  $("#txttgl2").datepicker({
    changeMonth: true, changeYear: true, dateFormat: "dd-mm-yy",
    yearRange: "-5:+0", numberOfMonths: 1,
    onClose: function(selectedDate) { $("#txttgl1").datepicker("option", "maxDate", selectedDate); }
  });

  // tampilkan input sesuai mode periode yang dipilih
  $('#selmode').on('change', function(){
    if ($(this).val() == 'tanggal') {
      $('#box-bulan').hide();
      $('#box-tgl1,#box-tgl2').show();
    } else {
      $('#box-bulan').show();
      $('#box-tgl1,#box-tgl2').hide();
    }
  });

  function paramFilter() {
    return {
      mode: $('#selmode').val(),
      bulan: $('#txtbulan').val(),
      tgl1: $('#txttgl1').val(),
      tgl2: $('#txttgl2').val(),
      jenis: $('#seljenis').val(),
      penjamin: $('#selpenjamin').val()
    };
  }

  function loadData() {
    $.ajax({
      url: '<?=base_url('laporan/lab_rekapitulasi_pasien_getdata')?>',
      type: 'POST',
      dataType: 'json',
      data: paramFilter(),
      beforeSend: function(){
        $('#tbody-data').html('<tr><td colspan="3" class="text-center"><i class="fas fa-spinner fa-spin"></i> Memuat data...</td></tr>');
      },
      success: function(res){
        if (res.status === 'success') {
          renderTable(res.data);
          $('#judul-periode').text(res.periode);
          $('#grand-total').text(res.grand_total);
        }
      },
      error: function(){
        $('#tbody-data').html('<tr><td colspan="3" class="text-center text-danger">Gagal memuat data</td></tr>');
        $('#grand-total').text('0');
      }
    });
  }

  function renderTable(data) {
    if (!data || data.length === 0) {
      $('#tbody-data').html('<tr><td colspan="3" class="text-center">Tidak ada data pada periode ini</td></tr>');
      return;
    }
    var html = '';
    $.each(data, function(i, row){
      if (row.tipe === 'header') {
        html += '<tr style="font-weight:bold;">'
             +  '<td class="text-center">' + row.no + '</td>'
             +  '<td>' + row.uraian + '</td>'
             +  '<td></td></tr>';
      } else if (row.tipe === 'total') {
        html += '<tr style="font-weight:bold;">'
             +  '<td></td>'
             +  '<td class="text-right">' + row.uraian + '</td>'
             +  '<td class="text-center">' + row.jumlah + '</td></tr>';
      } else {
        html += '<tr>'
             +  '<td class="text-right">' + row.no + '</td>'
             +  '<td>' + row.uraian + '</td>'
             +  '<td class="text-center">' + row.jumlah + '</td></tr>';
      }
    });
    $('#tbody-data').html(html);
  }

  $('#btn-filter').on('click', function(){ loadData(); });

  $('#btnprint').on('click', function(){
    var p = paramFilter();
    var url = '<?=base_url('laporan/print_lab_rekapitulasi_pasien')?>'
            + '?mode=' + encodeURIComponent(p.mode)
            + '&bulan=' + encodeURIComponent(p.bulan)
            + '&tgl1=' + encodeURIComponent(p.tgl1)
            + '&tgl2=' + encodeURIComponent(p.tgl2)
            + '&jenis=' + encodeURIComponent(p.jenis)
            + '&penjamin=' + encodeURIComponent(p.penjamin);
    window.open(url, '_blank');
  });

  loadData();
});
</script>
<?= $this->endSection() ?>
