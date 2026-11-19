<?= $this->extend('tpl/main') ?>
<?= $this->section('content') ?>
<section class="content">
    <div class="card card-outline card-info">
        <div class="card-header">
            <h3 class="card-title">Rincian Pelayanan Per Cara Bayar</h3><?= card_element() ?>
        </div>
        <div class="card-body">
            <form id="cari" method="post">
                <input type="hidden" id="unit" value="<?= $unit ?>">
                <div class="row">
                    <div class="col-md-2"><select id="mode" class="form-control form-control-sm">
                            <option value="bulan">Per Bulan</option>
                            <option value="tanggal">Rentang Tanggal</option>
                        </select></div>
                    <div class="col-md-2" id="bulanbox"><?= text_date('bulan', date('Y-m'), '10', '', '[Bulan]') ?>
                    </div>
                    <div class="col-md-2" id="tgl1box" style="display:none">
                        <?= text_date('tgl1', date('01-m-Y'), '10', '', '[Tanggal Awal]') ?></div>
                    <div class="col-md-2" id="tgl2box" style="display:none">
                        <?= text_date('tgl2', date('d-m-Y'), '10', '', '[Tanggal Akhir]') ?></div>
                    <div class="col-md-2"><select id="carabayar" class="form-control form-control-sm">
                            <option value="">[Semua Cara Bayar]</option><?php foreach ($carabayar as $cb): ?><option
                                value="<?= $cb['ID'] ?>"><?= esc($cb['NAMA']) ?></option><?php endforeach; ?>
                        </select></div>
                    <div class="col-md-2"><select id="jenis" class="form-control form-control-sm">
                            <option value="">[Semua Layanan]</option>
                            <option value="2">IGD</option>
                            <option value="3">Rawat Jalan</option>
                            <option value="4">Rawat Inap</option>
                        </select></div>
                </div>
                <div class="mt-2"><?= btn_filter_small() ?> <button type="button" id="btnprint"
                        class="btn btn-sm btn-success"><i class="fa fa-print"></i> Cetak</button></div>
            </form>
            <h5 class="text-center" id="periode"></h5>
            <div class="table-responsive">
                <table class="table table-bordered table-sm" id="tbl">
                    <thead>
                        <tr>
                            <th>Unit Kerja</th>
                            <th>Tgl. Selesai</th>
                            <th>No. RM</th>
                            <th>Nama Pasien</th>
                            <th>Alamat</th>
                            <th>Nama Pelayanan</th>
                            <th>Harga</th>
                            <th>Jml.</th>
                            <th>Diskon</th>
                            <th>Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td colspan="10" class="text-center">Memuat...</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</section>
<?= $this->endSection() ?>
<?= $this->section('add_script') ?>
<link rel="stylesheet" href="<?= PLUGIN_URL ?>jquery-ui/jquery-ui.min.css">
<script src="<?= PLUGIN_URL ?>jquery-ui/jquery-ui.min.js"></script>
<script>
    $(function() {
        function fmt(n) {
            return (Number(n) || 0).toLocaleString('id-ID');
        }
        $('#bulan').datepicker({
            dateFormat: 'yy-mm',
            changeMonth: true,
            changeYear: true,
            showButtonPanel: false,
            onClose: function(dt, inst) {
                var m = $('#ui-datepicker-div .ui-datepicker-month :selected').val();
                var y = $('#ui-datepicker-div .ui-datepicker-year :selected').val();
                $(this).datepicker('setDate', new Date(y, m, 1));
            }
        });
        $('#tgl1,#tgl2').datepicker({
            dateFormat: 'dd-mm-yy',
            changeMonth: true,
            changeYear: true
        });
        $('#bulan').focus(function() {
            $('.ui-datepicker-calendar').hide();
        });
        $('#mode').change(function() {
            var t = $(this).val() === 'tanggal';
            $('#bulanbox').toggle(!t);
            $('#tgl1box,#tgl2box').toggle(t);
        });

        function params() {
            return {
                mode: $('#mode').val(),
                bulan: $('#bulan').val(),
                tgl1: $('#tgl1').val(),
                tgl2: $('#tgl2').val(),
                carabayar: $('#carabayar').val(),
                jenis: $('#jenis').val(),
                unit: $('#unit').val()
            };
        }

        function load() {
            $.post('<?= base_url('laporan/rincian_pelayanan_carabayar_getdata') ?>', params(), function(r) {
                $('#periode').text(r.periode || '');
                var h = '',
                    ada = false;
                $.each(r.grup, function(cb, g) {
                    ada = true;
                    h += '<tr class="bg-light"><td colspan="10"><b>' + cb + '</b></td></tr>';
                    $.each(g.unit, function(unit, u) {
                        $.each(u.rows, function(i, x) {
                            h += '<tr><td>' + (i === 0 ? unit : '') + '</td><td>' + (x
                                    .tgl_selesai || '') + '</td><td>' + (x.nomr || '') +
                                '</td><td>' + (x.nama_pasien || '') + '</td><td>' + (x
                                    .alamat || '') + '</td><td>' + (x.nama_pelayanan ||
                                    '') + '</td><td class="text-right">' + fmt(x.harga) +
                                '</td><td class="text-center">' + x.qty +
                                '</td><td class="text-right">' + fmt(x.diskon) +
                                '</td><td class="text-right">' + fmt(x.total) + '</td></tr>';
                        });
                        h += '<tr><td colspan="9" class="text-right"><b>Sub Total ' + unit +
                            '</b></td><td class="text-right"><b>' + fmt(u.subtotal) +
                            '</b></td></tr>';
                    });
                    h += '<tr><td colspan="9" class="text-right"><b>Total ' + cb +
                        '</b></td><td class="text-right"><b>' + fmt(g.total) + '</b></td></tr>';
                });
                if (!ada) {
                    h = '<tr><td colspan="10" class="text-center">Tidak ada data</td></tr>';
                } else {
                    h += '<tr><td colspan="9" class="text-right"><b>GRAND TOTAL</b></td><td class="text-right"><b>' +
                        fmt(r.grand_total) + '</b></td></tr>';
                }
                $('#tbl tbody').html(h);
            }, 'json');
        }
        $('#btn-filter').click(load);
        $('#btnprint').click(function() {
            window.open('<?= base_url('laporan/print_rincian_pelayanan_carabayar') ?>?' + $.param(params()),
                '_blank');
        });
        load();
    });
</script>
<?= $this->endSection() ?>
