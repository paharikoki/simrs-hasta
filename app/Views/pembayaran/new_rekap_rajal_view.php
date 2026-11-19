<?php
use App\Libraries\Lsimrs;
$this->db = db_connect();
$this->simrs = new Lsimrs();
?>
<?= $this->extend('tpl/main') ?>
<?= $this->section('content') ?>
<section class="content">
    <div class="card card-outline card-info">
        <div class="card-header">
            <h3 class="card-title">Rekap Pembayaran Per Petugas / Shift - Rawat Jalan</h3>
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
                            <?php foreach ($this->db->query("SELECT ID,FIRSTNAME,LASTNAME FROM employees WHERE STATUSID=1 ORDER BY FIRSTNAME")->getResult() as $row): ?>
                            <option value="<?= $row->ID ?>"><?= html_decode($row->FIRSTNAME . ' ' . $row->LASTNAME) ?>
                            </option>
                            <?php endforeach ?>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <?= text_date('txttgl1', date('d-m-Y') . ' 00:00:00', '10', '', '[Periode Awal]') ?></div>
                    <div class="col-md-2">
                        <?= text_date('txttgl2', date('d-m-Y') . ' 23:59:59', '10', '', '[Periode Akhir]') ?></div>
                    <div class="col-md-3"><?= $this->simrs->penjamin_spesifik_1('selpenjamin', '', '', '') ?></div>
                    <div class="col-md-2"><button type="button" id="btn-filter" class="btn btn-info btn-sm"><i
                                class="fas fa-search"></i> Tampilkan</button></div>
                </div>
            </form>
            <table id="listdata" class="table table-bordered table-striped table-hover" width="100%">
                <thead class="bg-gradient-lightblue">
                    <tr>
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
                        <th>Detail</th>
                    </tr>
                </thead>
                <tbody></tbody>
                <tfoot>
                    <tr>
                        <th colspan="5" class="text-right">GRAND TOTAL</th>
                        <th id="ftagihan" class="text-right"></th>
                        <th id="fkeringanan" class="text-right"></th>
                        <th id="ftunai" class="text-right"></th>
                        <th id="fnontunai" class="text-right"></th>
                        <th id="fdeposit" class="text-right"></th>
                        <th id="fgrand" class="text-right"></th>
                        <th></th>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
</section>
<div class="modal fade" id="modal-detail" tabindex="-1">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header bg-info">
                <h5 class="modal-title" id="detail-title">Detail Transaksi</h5><button type="button" class="close"
                    data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body">
                <div class="table-responsive">
                    <table id="detaildata" class="table table-sm table-bordered table-striped" width="100%">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Waktu Bayar</th>
                                <th>No Nota</th>
                                <th>No RM</th>
                                <th>Pasien</th>
                                <th>Penjamin</th>
                                <th>Metode Bayar</th>
                                <th>Bank</th>
                                <th>Tagihan</th>
                                <th>Keringanan</th>
                                <th>Deposit</th>
                                <th>Total Bayar</th>
                                <th>Rincian</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="modal fade" id="modal-itemdetail" tabindex="-1"><div class="modal-dialog modal-xl"><div class="modal-content"><div class="modal-header bg-info"><h5 class="modal-title" id="itemdetail-title">Rincian Item Dilunasi</h5><button type="button" class="close" data-dismiss="modal">&times;</button></div><div class="modal-body"><table id="itemdetaildata" class="table table-sm table-bordered table-striped"><thead><tr><th>No</th><th>Jenis</th><th>Nama Tindakan / Obat</th><th>Qty</th><th>Tarif</th><th>Keringanan</th><th>Subtotal</th><th>Status</th></tr></thead><tbody></tbody></table></div></div></div></div>
<?= $this->endSection() ?>
<?= $this->section('add_script') ?>
<link href="<?= PLUGIN_URL ?>jquery-ui/jquery-ui-timepicker-addon.min.css" rel="stylesheet">
<script src="<?= PLUGIN_URL ?>jquery-ui/jquery-ui-timepicker-addon.min.js"></script>
<script>
    $(function() {
        var fmt = function(n) {
            return new Intl.NumberFormat('id-ID', {
                minimumFractionDigits: 2,
                maximumFractionDigits: 2
            }).format(Number(n) || 0)
        };
        $('#txttgl1,#txttgl2').datetimepicker({
            dateFormat: 'dd-mm-yy',
            timeFormat: 'HH:mm:ss',
            changeMonth: true,
            changeYear: true
        });
        var table = $('#listdata').DataTable({
            paging: false,
            searching: true,
            info: false,
            order: [
                [1, 'asc']
            ],
            columns: [{
                    data: null,
                    render: function(d, t, r, m) {
                        return m.row + 1
                    }
                }, {
                    data: 'petugas'
                }, {
                    data: 'SHIFT',
                    render: function(d) {
                        return d || '-'
                    }
                }, {
                    data: 'transaksi',
                    className: 'text-center'
                },
                {
                    data: 'pasien',
                    className: 'text-center'
                },
                {
                    data: 'total_tagihan',
                    className: 'text-right',
                    render: fmt
                },
                {
                    data: 'total_keringanan',
                    className: 'text-right',
                    render: fmt
                },
                {
                    data: 'tunai',
                    className: 'text-right',
                    render: fmt
                },
                {
                    data: 'non_tunai',
                    className: 'text-right',
                    render: fmt
                },
                {
                    data: 'deposit',
                    className: 'text-right',
                    render: fmt
                },
                {
                    data: 'grand_total',
                    className: 'text-right font-weight-bold',
                    render: fmt
                },
                {
                    data: null,
                    orderable: false,
                    render: function(d) {
                        return '<button class="btn btn-xs btn-primary btn-detail" data-petugas="' + d.petugas_id + '" data-shift="' + d.SHIFT + '" data-nama="' + $('<div>').text(d.petugas).html() + '"><i class="fas fa-list"></i> Pasien</button>'
                    }
                }
            ],
            footerCallback: function() {
                var a = this.api(),
                    sum = function(i) {
                        return a.column(i, {
                            search: 'applied'
                        }).data().reduce(function(x, y) {
                            return Number(x) + Number(y)
                        }, 0)
                    };
                $('#ftagihan').html(fmt(sum(5)));
                $('#fkeringanan').html(fmt(sum(6)));
                $('#ftunai').html(fmt(sum(7)));
                $('#fnontunai').html(fmt(sum(8)));
                $('#fdeposit').html(fmt(sum(9)));
                $('#fgrand').html(fmt(sum(10)));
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
            $.post('<?= base_url('pembayaran/newrekap_getdata/3') ?>', payload(), function(res) {
                table.rows.add(res.data || []).draw();
            }, 'json');
        }
        $('#btn-filter').click(load);
        $('#listdata').on('click', '.btn-detail', function() {
            var b = $(this);
            $('#detail-title').text('Pasien Lunas - ' + b.data('nama'));
            $('#modal-detail').modal('show');
            var body = $('#detaildata tbody').html('<tr><td colspan="13" class="text-center">Memuat data...</td></tr>');
            $.post('<?= base_url('pembayaran/newrekap_detail/3') ?>', payload({ petugas: b.data('petugas'), shift: b.data('shift') }), function(res) {
                body.empty();
                $.each(res.data || [], function(i, r) {
                    body.append('<tr><td>' + (i + 1) + '</td><td>' + r.waktu + '</td><td>' + r.ID + '</td><td>' + r.NOMR + '</td><td>' + (r.namapasien || '') + '</td><td>' + (r.penjamin || '') + '</td><td>' + (r.BAYAR_DENGAN_CARA || '') + '</td><td>' + (r.BAYAR_NAMA_BANK || '') + '</td><td class="text-right">' + fmt(r.total_tagihan) + '</td><td class="text-right">' + fmt(r.TOTALKERINGANAN) + '</td><td class="text-right">' + fmt(r.DEPOSIT) + '</td><td class="text-right">' + fmt(r.grand_total) + '</td><td><button class="btn btn-xs btn-primary btn-itemdetail" data-id="' + r.ID + '" data-nama="' + $('<div>').text(r.namapasien).html() + '">Rincian</button></td></tr>');
                });
                if (!res.data || !res.data.length) body.html('<tr><td colspan="13" class="text-center">Tidak ada pasien lunas</td></tr>');
            }, 'json');
        });
        $('#detaildata').on('click', '.btn-itemdetail', function() {
            var b = $(this);
            $('#itemdetail-title').text('Rincian Item Dilunasi - ' + b.data('nama'));
            $('#modal-itemdetail').modal('show');
            var body = $('#itemdetaildata tbody').html('<tr><td colspan="8" class="text-center">Memuat data...</td></tr>');
            $.post('<?= base_url('pembayaran/newrekap_itemdetail/3') ?>', { id: b.data('id') }, function(res) {
                body.empty();
                $.each(res.data || [], function(i, r) { body.append('<tr><td>' + (i + 1) + '</td><td>' + r.jenis + '</td><td>' + (r.nama_item || '') + '</td><td class="text-right">' + (r.QTY || 0) + '</td><td class="text-right">' + fmt(r.tarif) + '</td><td class="text-right">' + fmt(r.KERINGANAN) + '</td><td class="text-right">' + fmt(r.subtotal) + '</td><td>' + r.STATUS + '</td></tr>'); });
                if (!res.data || !res.data.length) body.html('<tr><td colspan="8" class="text-center">Tidak ada item lunas</td></tr>');
            }, 'json');
        });
        load();
    });
</script>
<?= $this->endSection() ?>
