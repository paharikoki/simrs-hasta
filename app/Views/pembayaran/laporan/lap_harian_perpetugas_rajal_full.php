<?php
use App\Libraries\Lsimrs;

$db = db_connect();
$simrs = new Lsimrs();
?>
<?= $this->extend('tpl/main') ?>
<?= $this->section('content') ?>
<div class="card card-outline card-info">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h3 class="card-title">Laporan Harian per Petugas Rawat Jalan</h3>
        <?= card_element() ?>
    </div>
    <div class="card-body">
        <div class="alert alert-info py-2">Hanya transaksi yang sudah diproses kasir: <b>LUNAS</b> dan
            <b>SELESAI</b>. Periode memakai tanggal dan jam pembayaran kasir.</div>
        <form id="form-filter">
            <div class="row pb-2">
                <div class="col-md-3">
                    <select id="selpetugas" class="form-control form-control-sm select2">
                        <option value="">[ Semua Kasir ]</option>
                        <?php foreach ($db->query("SELECT ID,FIRSTNAME,LASTNAME FROM employees WHERE STATUSID=1 AND LEVELID = 3 ORDER BY FIRSTNAME")->getResult() as $row): ?>
                        <option value="<?= $row->ID ?>"><?= html_decode($row->FIRSTNAME . ' ' . $row->LASTNAME) ?>
                        </option>
                        <?php endforeach ?>
                    </select>
                </div>
                <div class="col-md-2">
                    <?= text_datetime('txttgl1', date('d-m-Y') . ' 00:00:00', '20', '', '[Periode Awal]') ?></div>
                <div class="col-md-2">
                    <?= text_datetime('txttgl2', date('d-m-Y') . ' 23:59:59', '20', '', '[Periode Akhir]') ?></div>
                <div class="col-md-3"><?= $simrs->penjamin_spesifik_1('selpenjamin', '', '', '') ?></div>
                <div class="col-md-2">
                    <button type="button" id="btn-filter" class="btn btn-info btn-sm"><i
                        class="fas fa-search"></i> Tampilkan</button>
                    <button type="button" id="btn-export" class="btn btn-success btn-sm"><i
                        class="fas fa-file-excel"></i> Export Excel (Detail)</button>
                </div>
            </div>
        </form>
        <table id="listdata" class="table table-bordered table-striped table-hover" width="100%">
            <thead class="bg-gradient-lightblue">
                <tr>
                    <th></th>
                    <th>No</th>
                    <th>Kasir</th>
                    <th>Shift</th>
                    <th>Transaksi</th>
                    <th>Pasien</th>
                    <th>Total Tagihan</th>
                    <th>Keringanan</th>
                    <th>Tunai</th>
                    <th>Non Tunai</th>
                    <th>Deposit</th>
                    <th>Grand Total</th>
                </tr>
            </thead>
            <tbody></tbody>
            <tfoot>
                <tr>
                    <th colspan="6" class="text-right">GRAND TOTAL</th>
                    <th id="ftagihan" class="text-right"></th>
                    <th id="fkeringanan" class="text-right"></th>
                    <th id="ftunai" class="text-right"></th>
                    <th id="fnontunai" class="text-right"></th>
                    <th id="fdeposit" class="text-right"></th>
                    <th id="fgrand" class="text-right"></th>
                </tr>
            </tfoot>
        </table>
    </div>
</div>
<div class="modal fade" id="modal-itemdetail" tabindex="-1"><div class="modal-dialog modal-xl"><div class="modal-content"><div class="modal-header bg-info"><h5 class="modal-title" id="itemdetail-title">Rincian Item Dilunasi</h5><button type="button" class="close" data-dismiss="modal">&times;</button></div><div class="modal-body"><table id="itemdetaildata" class="table table-sm table-bordered table-striped"><thead><tr><th>No</th><th>Jenis</th><th>Nama Tindakan / Obat</th><th>Qty</th><th>Tarif</th><th>Keringanan</th><th>Subtotal</th><th>Status</th></tr></thead><tbody></tbody></table></div></div></div></div>
<script>
jQuery(function ($) {
    var esc = function (s) { return $('<div>').text(s == null ? '' : s).html(); };
    var fmt = function (n) {
        return new Intl.NumberFormat('id-ID', { minimumFractionDigits: 2, maximumFractionDigits: 2 }).format(Number(n) || 0)
    };

    function detail(d) {
        var html = '<div class="p-2 bg-light">'
            + '<table class="table table-sm table-bordered table-striped mb-0" width="100%">'
            + '<thead class="bg-gradient-lightblue"><tr>'
            + '<th>No</th><th>Waktu Bayar</th><th>No Nota</th><th>No RM</th><th>Pasien</th>'
            + '<th>Penjamin</th><th>Metode Bayar</th><th>Bank</th>'
            + '<th class="text-right">Tagihan</th><th class="text-right">Keringanan</th>'
            + '<th class="text-right">Deposit</th><th class="text-right">Total Bayar</th>'
            + '<th class="text-center">Rincian</th>'
            + '</tr></thead>'
            + '<tbody id="detaildata-' + d.petugas_id + '-' + d.SHIFT + '">'
            + '<tr><td colspan="13" class="text-center">Memuat data...</td></tr>'
            + '</tbody></table></div>';
        return html;
    }

    var table = $('#listdata').DataTable({
        paging: false,
        searching: true,
        info: false,
        order: [[2, 'asc']],
        dom: '<"row"<"col-sm-6"l><"col-sm-6"f>>rt<"row"<"col-sm-6"p><"col-sm-6"i>>',
        columns: [{
            className: 'details-control text-center',
            orderable: false,
            data: null,
            defaultContent: '<button class="btn btn-xs btn-primary btn-expand"><i class="fas fa-plus-square"></i></button>'
        }, {
            data: null,
            render: function (d, t, r, m) { return m.row + 1 }
        }, {
            data: 'petugas'
        }, {
            data: 'SHIFT',
            render: function (d) { return d || '-' }
        }, {
            data: 'transaksi',
            className: 'text-center'
        }, {
            data: 'pasien',
            className: 'text-center'
        }, {
            data: 'total_tagihan',
            className: 'text-right',
            render: fmt
        }, {
            data: 'total_keringanan',
            className: 'text-right',
            render: fmt
        }, {
            data: 'tunai',
            className: 'text-right',
            render: fmt
        }, {
            data: 'non_tunai',
            className: 'text-right',
            render: fmt
        }, {
            data: 'deposit',
            className: 'text-right',
            render: fmt
        }, {
            data: 'grand_total',
            className: 'text-right font-weight-bold',
            render: fmt
        }],
        footerCallback: function () {
            var a = this.api(), sum = function (i) {
                return a.column(i, { search: 'applied' }).data().reduce(function (x, y) { return Number(x) + Number(y) }, 0)
            };
            $('#ftagihan').html(fmt(sum(6)));
            $('#fkeringanan').html(fmt(sum(7)));
            $('#ftunai').html(fmt(sum(8)));
            $('#fnontunai').html(fmt(sum(9)));
            $('#fdeposit').html(fmt(sum(10)));
            $('#fgrand').html(fmt(sum(11)));
        }
    });

    function payload(extra) {
        return $.extend({
            tgl1: $('#txttgl1').val(),
            tgl2: $('#txttgl2').val(),
            petugas: $('#selpetugas').val(),
            penjamin: $('#selpenjamin').val()
        }, extra || {});
    }

    function load() {
        table.clear().draw();
        $.post('<?= base_url('pembayaran/newrekap_getdata/3') ?>', payload(), function (res) {
            table.rows.add(res.data || []).draw();
        }, 'json');
    }
    $('#btn-filter').click(load);

    // Handler tombol Export Excel (Detail) di samping Tampilkan
    $('#btn-export').on('click', function () {
        var f = $('<form>', {
            method: 'post',
            action: '<?= base_url('pembayaran/newrekap_export/3') ?>',
            target: '_blank',
            style: 'display:none'
        });
        $.each(payload(), function (k, v) {
            f.append($('<input>', { type: 'hidden', name: k, value: v }));
        });
        $('body').append(f);
        f.submit();
        f.remove();
    });

    // Expand/collapse child rows
    $('#listdata tbody').on('click', 'td.details-control .btn-expand', function (e) {
        e.stopPropagation();
        var btn = $(this);
        var tr = btn.closest('tr');
        var row = table.row(tr);
        if (row.child.isShown()) {
            row.child.hide();
            tr.removeClass('shown');
            btn.html('<i class="fas fa-plus-square"></i>');
        } else {
            var d = row.data();
            row.child(detail(d), 'no-padding').show();
            tr.addClass('shown');
            btn.html('<i class="fas fa-minus-square"></i>');
            loadChild(d);
        }
    });

    function loadChild(d) {
        var tbody = $('#detaildata-' + d.petugas_id + '-' + d.SHIFT);
        tbody.html('<tr><td colspan="13" class="text-center">Memuat data...</td></tr>');
        $.post('<?= base_url('pembayaran/newrekap_detail/3') ?>', payload({ petugas: d.petugas_id, shift: d.SHIFT }), function (res) {
            tbody.empty();
            var rows = res.data || [];
            if (!rows.length) {
                tbody.html('<tr><td colspan="13" class="text-center text-muted">Tidak ada data detail</td></tr>');
                return;
            }
            $.each(rows, function (i, r) {
                tbody.append(
                    '<tr>'
                    + '<td>' + (i + 1) + '</td>'
                    + '<td>' + esc(r.waktu) + '</td>'
                    + '<td>' + esc(r.ID) + '</td>'
                    + '<td>' + esc(r.NOMR) + '</td>'
                    + '<td>' + esc(r.namapasien) + '</td>'
                    + '<td>' + esc(r.penjamin) + '</td>'
                    + '<td>' + esc(r.BAYAR_DENGAN_CARA) + '</td>'
                    + '<td>' + esc(r.BAYAR_NAMA_BANK) + '</td>'
                    + '<td class="text-right">' + fmt(r.total_tagihan) + '</td>'
                    + '<td class="text-right">' + fmt(r.TOTALKERINGANAN) + '</td>'
                    + '<td class="text-right">' + fmt(r.DEPOSIT) + '</td>'
                    + '<td class="text-right">' + fmt(r.grand_total) + '</td>'
                    + '<td class="text-center"><button type="button" class="btn btn-xs btn-primary btn-itemdetail" data-id="' + esc(r.ID) + '" data-nama="' + esc(r.namapasien) + '">Rincian</button></td>'
                    + '</tr>'
                );
            });
        }, 'json');
    }

    // Handler klik tombol Rincian -> buka modal rincian item dilunasi
    $('#listdata').on('click', '.btn-itemdetail', function (e) {
        e.stopPropagation();
        var b = $(this);
        $('#itemdetail-title').text('Rincian Item Dilunasi - ' + (b.data('nama') || ''));
        $('#itemdetaildata tbody').html('<tr><td colspan="8" class="text-center">Memuat data...</td></tr>');
        $('#modal-itemdetail').modal('show');
        $.post('<?= base_url('pembayaran/newrekap_itemdetail/3') ?>', { id: b.data('id') }, function (res) {
            var body = $('#itemdetaildata tbody').empty();
            var rows = res.data || [];
            if (!rows.length) {
                body.html('<tr><td colspan="8" class="text-center">Tidak ada item lunas</td></tr>');
                return;
            }
            $.each(rows, function (i, r) {
                body.append(
                    '<tr>'
                    + '<td>' + (i + 1) + '</td>'
                    + '<td>' + esc(r.jenis) + '</td>'
                    + '<td>' + esc(r.nama_item) + '</td>'
                    + '<td class="text-right">' + esc(r.QTY) + '</td>'
                    + '<td class="text-right">' + fmt(r.tarif) + '</td>'
                    + '<td class="text-right">' + fmt(r.KERINGANAN) + '</td>'
                    + '<td class="text-right">' + fmt(r.subtotal) + '</td>'
                    + '<td>' + esc(r.STATUS) + '</td>'
                    + '</tr>'
                );
            });
        }, 'json');
    });

    load();
});
</script>
<?= $this->endSection() ?>
<?= $this->section('add_script') ?>
<link href="<?=PLUGIN_URL?>jquery-ui/jquery-ui-timepicker-addon.min.css" rel="stylesheet" type="text/css">
<script src="<?=PLUGIN_URL?>jquery-ui/jquery-ui-timepicker-addon.min.js"></script>
<script src="<?= JS_URL ?>helper.farmasi.js"></script>
<?= $this->endSection() ?>