<?php
use App\Libraries\Lsimrs;
$this->db = db_connect();
$this->simrs = new Lsimrs();
$kolom = [
    'VISITE' => 'visite',
    'TINDAKAN NON OP' => 'tindakan_nonop',
    'TINDAKAN OP' => 'tindakan_op',
    'HP' => 'hp',
    'LAB' => 'lab',
    'PA' => 'pa',
    'FOTO' => 'foto',
    'OBAT' => 'obat',
    'INJEKS' => 'injeksi',
    'GA' => 'ga',
    'ALKES' => 'alkes',
    'DRES' => 'dres',
    'ADM' => 'adm',
    'FISIO' => 'fisio',
    'LAIN' => 'lain',
];
?>
<?= $this->extend('tpl/main') ?>
<?= $this->section('content') ?>
<section class="content">
    <div class="card card-outline card-info">
        <div class="card-header">
            <h3 class="card-title">Laporan Pendapatan Per Komponen</h3>
            <?= card_element() ?>
        </div>
        <div class="card-body">
            <div class="alert alert-info py-2">Sumber data: tindakan yang sudah <b>LUNAS</b> (per tanggal bayar) +
                obat/alkes farmasi berstatus <b>final/ambil</b>. Nilai sudah dikurangi keringanan.</div>
            <form id="form-filter">
                <div class="row pb-2">
                    <div class="col-md-2">
                        <?= text_date('txttgl1', date('d-m-Y') . ' 00:00:00', '10', '', '[Periode Awal]') ?></div>
                    <div class="col-md-2">
                        <?= text_date('txttgl2', date('d-m-Y') . ' 23:59:59', '10', '', '[Periode Akhir]') ?></div>
                    <div class="col-md-2">
                        <select id="seljenis" class="form-control form-control-sm">
                            <option value="">[ Semua Jenis ]</option>
                            <option value="RI">RI - Rawat Inap</option>
                            <option value="RJ">RJ - Rawat Jalan</option>
                        </select>
                    </div>
                    <div class="col-md-3"><?= $this->simrs->penjamin_spesifik_1('selpenjamin', '', '', '') ?></div>
                    <div class="col-md-2"><button type="button" id="btn-filter" class="btn btn-info btn-sm"><i
                                class="fas fa-search"></i> Tampilkan</button></div>
                </div>
            </form>
            <div class="row">
                <div class="col-12">
                    <div class="table-responsive">
                        <table id="listdata" class="table table-sm table-bordered table-striped table-hover"
                            style="width:100%">
                            <thead class="bg-gradient-lightblue">
                                <tr>
                                    <th>Tgl. Reg</th>
                                    <th>No. RM</th>
                                    <th>Nama Peserta</th>
                                    <th>Unit</th>
                                    <th>Dokter</th>
                                    <th>Cara Bayar</th>
                                    <?php foreach ($kolom as $label => $key): ?>
                                    <th class="text-right"><?= $label ?></th>
                                    <?php endforeach ?>
                                    <th class="text-right">Total RS</th>
                                    <th>JENIS</th>
                                </tr>
                            </thead>
                            <tbody></tbody>
                            <tfoot>
                                <tr>
                                    <th colspan="6" class="text-right">TOTAL</th>
                                    <?php foreach ($kolom as $label => $key): ?>
                                    <th class="text-right" id="f<?= $key ?>"></th>
                                    <?php endforeach ?>
                                    <th class="text-right" id="ftotalrs"></th>
                                    <th></th>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
                <div class="col-12 pt-3">
                    <div class="table-responsive">
                        <table id="listharian" class="table table-sm table-bordered table-striped"
                            style="width:100%">
                            <thead class="bg-gradient-lightblue">
                                <tr>
                                    <th colspan="3" class="text-center">PENDAPATAN HARIAN</th>
                                </tr>
                                <tr>
                                    <th>TGL</th>
                                    <th>CARA BAYAR</th>
                                    <th class="text-right">TOTAL</th>
                                </tr>
                            </thead>
                            <tbody></tbody>
                            <tfoot>
                                <tr>
                                    <th colspan="2" class="text-right">GRAND TOTAL</th>
                                    <th class="text-right" id="fharian"></th>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<?= $this->endSection() ?>
<?= $this->section('add_script') ?>
<link href="<?= PLUGIN_URL ?>jquery-ui/jquery-ui-timepicker-addon.min.css" rel="stylesheet">
<script src="<?= PLUGIN_URL ?>jquery-ui/jquery-ui-timepicker-addon.min.js"></script>
<script>
    var KOLOM = <?= json_encode(array_values($kolom)) ?>;
</script>
<script>
    $(function() {
        var nf = new Intl.NumberFormat('id-ID', {
            minimumFractionDigits: 2,
            maximumFractionDigits: 2
        });
        var fmt = function(n) {
            return nf.format(Number(n) || 0)
        };
        var fmtz = function(n) {
            return Number(n) ? fmt(n) : ''
        };
        $('#txttgl1,#txttgl2').datetimepicker({
            dateFormat: 'dd-mm-yy',
            timeFormat: 'HH:mm:ss',
            changeMonth: true,
            changeYear: true
        });
        var cols = [{
            data: 'tglreg'
        }, {
            data: 'nomr'
        }, {
            data: 'namapasien'
        }, {
            data: 'unit'
        }, {
            data: 'dokter'
        }, {
            data: 'carabayar'
        }];
        $.each(KOLOM, function(i, k) {
            cols.push({
                data: k,
                className: 'text-right',
                render: fmtz
            });
        });
        cols.push({
            data: 'total_rs',
            className: 'text-right font-weight-bold',
            render: fmtz
        }, {
            data: 'jenis',
            className: 'text-center'
        });
        var table = $('#listdata').DataTable({
            processing: true,
            serverSide: true,
            searching: true,
            searchDelay: 600,
            lengthMenu: [25, 50, 100, 200],
            pageLength: 50,
            scrollX: true,
            ordering: false,
            columns: cols,
            language: {
                emptyTable: 'Belum ada data',
                processing: 'Memuat...'
            },
            ajax: {
                url: '<?= base_url('pembayaran/pendapatan_getdata') ?>',
                type: 'POST',
                data: function(d) {
                    d.tgl1 = $('#txttgl1').val();
                    d.tgl2 = $('#txttgl2').val();
                    d.jenis = $('#seljenis').val();
                    d.penjamin = $('#selpenjamin').val();
                },
                dataSrc: function(res) {
                    var t = res.totals || {};
                    $.each(KOLOM, function(i, k) {
                        $('#f' + k).html(fmtz(t[k]));
                    });
                    $('#ftotalrs').html(fmtz(t.total_rs));
                    harian.clear();
                    harian.rows.add(res.harian || []).draw();
                    return res.data || [];
                }
            }
        });
        var harian = $('#listharian').DataTable({
            paging: false,
            searching: false,
            info: false,
            order: [],
            columns: [{
                data: 'tgl'
            }, {
                data: 'carabayar'
            }, {
                data: 'total',
                className: 'text-right',
                render: fmt
            }],
            createdRow: function(tr, data) {
                if (data.grand) $(tr).addClass('font-weight-bold bg-light');
            },
            language: {
                emptyTable: 'Belum ada data'
            },
            footerCallback: function() {
                var t = 0;
                this.api().rows().data().each(function(d) {
                    if (d.grand) t += Number(d.total);
                });
                $('#fharian').html(fmt(t));
            }
        });
        $('#btn-filter').click(function() {
            table.ajax.reload();
        });
    });
</script>
<?= $this->endSection() ?>
