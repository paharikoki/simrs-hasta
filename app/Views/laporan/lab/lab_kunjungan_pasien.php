<?= $this->extend('tpl/main') ?>
<?= $this->section('content') ?>
<section class="content">
    <div class="card card-outline card-info">
        <div class="card-header">
            <h3 class="card-title">Rincian Kunjungan Laboratorium</h3><?= card_element() ?>
        </div>
        <div class="card-body">
            <form id="cari" method="post">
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
                    <div class="col-md-2"><select id="jenis" class="form-control form-control-sm">
                            <option value="">[Semua Layanan]</option>
                            <option value="2">IGD</option>
                            <option value="3">Rawat Jalan</option>
                            <option value="4">Rawat Inap</option>
                        </select></div>
                    <div class="col-md-2"><select id="carabayar" class="form-control form-control-sm">
                            <option value="">[Semua Cara Bayar]</option><?php foreach ($carabayar as $cb): ?><option
                                value="<?= $cb['ID'] ?>"><?= esc($cb['NAMA']) ?></option><?php endforeach; ?>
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
                            <th>No.</th>
                            <th>No. Lab</th>
                            <th>Nama Pasien</th>
                            <th>Sex</th>
                            <th>Umur</th>
                            <th>Alamat</th>
                            <th>No. RM</th>
                            <th>Asal</th>
                            <th>Dokter Pengirim</th>
                            <th>Tanggal</th>
                            <th>Cara Bayar</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td colspan="11" class="text-center">Memuat...</td>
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
                jenis: $('#jenis').val(),
                carabayar: $('#carabayar').val()
            };
        }

        function load() {
            $.post('<?= base_url('laporan/lab_kunjungan_pasien_getdata') ?>', params(), function(r) {
                var h = '';
                if (!r.data.length) {
                    h = '<tr><td colspan="11" class="text-center">Tidak ada data</td></tr>';
                }
                $.each(r.data, function(i, x) {
                    h += '<tr><td>' + (i + 1) + '</td><td>' + (x.no_lab || '-') + '</td><td>' +
                        (x.nama_pasien || '-') + '</td><td>' + (x.sex || '-') + '</td><td>' + x
                        .umur_tahun + ' th ' + x.umur_bulan + ' bl ' + x.umur_hari +
                        ' hr</td><td>' + (x.alamat || '-') + '</td><td>' + (x.nomr || '-') +
                        '</td><td>' + (x.asal || '-') + '</td><td>' + (x.nama_dokter || '-') +
                        '</td><td>' + (x.tgl_pengambilan || '-') + '</td><td>' + (x
                            .nama_carabayar || '-') + '</td></tr>';
                });
                $('#tbl tbody').html(h);
            }, 'json');
        }
        $('#btn-filter').click(load);
        $('#btnprint').click(function() {
            var p = params();
            window.open('<?= base_url('laporan/print_lab_kunjungan_pasien') ?>?' + $.param(p),
                '_blank');
        });
        load();
    });
</script>
<?= $this->endSection() ?>
