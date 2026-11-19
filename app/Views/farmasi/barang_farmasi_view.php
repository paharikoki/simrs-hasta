<?= $this->extend('tpl/main') ?>
<?= $this->section('content') ?>
<?php

use App\Helpers\BpjsHelper;
use App\Models\Mapp;
use App\Models\Mfarmasi;
use App\Libraries\Lfarmasi;
$this->mapp = new Mapp();
$this->mfarmasi = new Mfarmasi();
$this->request = \Config\Services::request();
$this->simrs = new Lfarmasi();
$this->helper = new BpjsHelper();
echo $this->include('farmasi/forms/fobat');
?>
<section class="content">
  <div class="card card-outline card-info">
    <div class="card-header">
      <h3 class="card-title">Data</h3>
      <?=card_element()?>
    </div>
    <div class="card-body">
      <form role="form" name="myform1" id="myform1" method="post">
        <div class="row match-height pb-2">
          <div class="col-lg-2 col-md-2"><?= $this->simrs->get_depo('', '', 'depo') ?></div>
          <div class="col-lg-2 col-md-2"><?= $this->simrs->get_kategoribarang('', 'kategori', 0) ?></div>
          <div class="col-lg-2 col-md-2"><?= $this->simrs->get_golonganobat('', 'golongan', 0) ?></div>
          <div class="col-lg-2 col-md-2">
            <select name="status" id="status" class="form-control form-control-sm" data-toggle="tooltip" data-placement="top" title="Status">
              <option value="1">Aktif</option>
              <option value="0">Tidak Aktif</option>
            </select>
          </div>
          <div class="col-lg-2 col-md-2"><?= btn_filter_small() ?></div>
        </div>
      </form>
      <p>&nbsp;</p>
      <table id="data" class="table table-bordered table-striped table-hover" width="100%">
        <thead class="bg-gradient-cyan">
          <tr>
            <th>No</th>
            <th>Kode</th>
            <th>Nama Barang</th>
            <th>Produsen</th>
            <th>Jenis</th>
            <th>Kategori</th>
            <th>Golongan Obat</th>
            <th>Stock</th>
            <th>Satuan</th>
            <th>HNA Kecil</th>
            <th>HNA Besar</th>
            <th>Diskon</th>
            <th>HPP</th>
            <th>Harga Umum</th>
            <th>Harga BPJS</th>
            <th>Harga APOL</th>
            <th>Komposisi Obat</th>
            <th>Action</th>
          </tr>
        </thead>
        <tbody></tbody>
        <tfoot class="bg-gradient-cyan">
          <tr>
            <th>No</th>
            <th>Kode</th>
            <th>Nama Barang</th>
            <th>Produsen</th>
            <th>Jenis</th>
            <th>Kategori</th>
            <th>Golongan Obat</th>
            <th>Stock</th>
            <th>Satuan</th>
            <th>HNA Kecil</th>
            <th>HNA Besar</th>
            <th>Diskon</th>
            <th>HPP</th>
            <th>Harga Umum</th>
            <th>Harga BPJS</th>
            <th>Harga APOL</th>
            <th>Komposisi Obat</th>
            <th>Action</th>
          </tr>
        </tfoot>
      </table>
    </div>
  </div>
</section>
<?= $this->endSection() ?>
<?= $this->section('add_script') ?>
<script src="<?= JS_URL ?>helper.farmasi.js"></script>
<script type="text/javascript">
  var otable;
$(document).ready( function () {
  <?=$add_js?>
  otable = $("#data").DataTable({
    dom: '<"container-fluid"<"row"<"col"l><"col"B><"col"f>>>rt<"container-fluid"<"row"<"col"i><"col"p>>>',
    "processing": true,
    "serverSide": true,
    "responsive": true,  
    "autoWidth": false,
    orderCellsTop: "true",
    fixedHeader: "true",
    select: "true",
    buttons: [
    {
      extend: 'collection',
      text: 'Export',
      className: 'btn-primary btn-xs',
      buttons: [
        'copyHtml5',
        {
          extend: 'excelHtml5',
          exportOptions: {
            format: {
              body: function (data, row, column, node) {
                if (column == 7 || (column >= 9  && column <= 15)) {
                    return clearFormatAngka(data);
                }
                return data;
              }
            }
          }
        },
        'csvHtml5',
        'pdfHtml5'
      ]
  },
    {
        text: 'Select all',
        className: 'btn btn-xs',
        action: function() {
            otable.rows().select();
        }
    },
    {
        text: 'Select none',
        className: 'btn btn-xs btn-default',
        action: function() {
        otable.rows().deselect();
        }
    },
    {
    extend: 'colvis',
    text : 'ColVis',
    className: 'btn btn-xs btn-primary'
    }
    ],
    "ajax": {
        "url": "<?=base_url('farmasilogistik/obat_getdata')?>",
        "type": "POST",
        "data": function ( data ) {
            data.depo = $('#depo').val();
            data.kategori = $('#kategori').val();
            data.golongan = $('#golongan').val();
            data.status = $('#status').val();
        },
        "dataType": "json"
    },
    "order": [[1, "desc"]],
    "lengthMenu": [[15, 30, 50, -1], [15, 30, 50, "All"]],
    "columnDefs": [
    {
        "targets": [0],
        "searchable": false,
        "orderable": false,
        "visible": true
    },  {
        "targets": [17],
        "searchable": false,
        "orderable": false
    }],
    "initComplete": function(){ 
        $("#data").show(); 
    }
  });

  otable.buttons().container().appendTo('#data_wrapper .col-sm-6:eq(0)' );

  $('#btn-filter,#btnreload').on('click',function(){ 
      otable.draw();
  });
  
  $('#data tbody').on('click', '#detail_obat', function () {
    popUp('<?=base_url()?>farmasilogistik/detail_obat/'+$(this).attr('data-id'));
  });

  $('#data tbody').on('click', '#btnaktifkan', function () {
    if (confirm('Apakah Anda Yakin Ingin Mengaktifkan Kembali Data Ini?')) {
      var kode = $(this).attr('kode');
      $.post('<?=base_url()?>farmasilogistik/obat_active', {
          kode: kode
      }, function(data) {
          otable.draw();
          toastr.success(data.message || 'Data berhasil diaktifkan kembali.');
      }).fail(function(xhr) {
          let msg = xhr.responseJSON?.error || "Gagal mengaktifkan kembali data.";
          toastr.error(msg);
      });
    }
  });
   
}); /* e: doc ready */
</script>
<?= $this->endSection() ?>
