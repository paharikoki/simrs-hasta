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
<?php
$carabayar = $this->db->query("SELECT ID,NAMA FROM m_carabayar ORDER BY NAMA ASC")->getResultArray();
?>
<section class="content">
    <div class="card card-outline card-info">
        <div class="card-header">
            <h3 class="card-title">Rekapitulasi Jenis Pelayanan Per Cara Bayar</h3>
            <?= card_element() ?>
        </div>
        <div class="card-body">
            <form role="form" name="myform1" id="myform1" method="post">
                <div class="row match-height pb-3">
                    <div class="col-lg-3 col-md-3">
                        <?= text_date('txttgl_mulai', date('d-m-Y'), '20', '', '[Tanggal Mulai]') ?>
                    </div>
                    <div class="col-lg-3 col-md-3">
                        <?= text_date('txttgl_akhir', date('d-m-Y'), '20', '', '[Tanggal Akhir]') ?>
                    </div>
                    <div class="col-lg-2 col-md-2">
                        <?php
                        echo $this->simrs->poliklinik_2(session()->get('kdpoly'), 0, 'selklinik', ' AND JENISPOLY NOT IN (1,6)');
                        ?>
                    </div>
                    <div class="col-lg-2 col-md-2">
                        <?php
                            echo $this->simrs->penjamin($addwhere='');
                        ?>
                    </div>
                    <div class="col-lg-2 col-md-2">
                        <?= btn_filter_small() ?>
                    </div>
                </div>
            </form>

            <table id="listdata" class="table table-bordered table-striped table-hover table-responsive"
                cellspacing="0" width="100%" align="center">
                <thead class="bg-gradient-lightblue">
                        <tr>
                            <th rowspan="2" width="15%">Klinik</th>
                            <th colspan="<?php echo count($carabayar) + 1; ?>" class="text-center">Cara Bayar</th>
                        </tr>
                        <tr>
                            <?php foreach ($carabayar as $cb) { ?>
                                <th width="20%"><?php echo $cb['NAMA']; ?></th>
                            <?php } ?>
                            <th width="10%">Total</th>
                        </tr>
                </thead>
                <tbody>
                    
                </tbody>
                <tfoot class="bg-gradient-lightblue">
                    <tr>
                        <th width="3%">Klinik</th>
                        <th width="7%" colspan="<?php echo count($carabayar) ; ?>">total</th>
                        <th width="10%">0</th>
                    </tr>
                </tfoot>
            </table>
            <p>&nbsp;</p>
        </div>
    </div>
</section>
<?= $this->endSection() ?>

<?= $this->section('add_script') ?>
<script type="text/javascript">
    $(document).ready(function() {
        // Date picker initialization
        $("#txttgl_mulai").datepicker({
            changeMonth: true,
            changeYear: true,
            dateFormat: "dd-mm-yy",
            yearRange: "-5:+0",
            defaultDate: "+1w",
            changeMonth: true,
            numberOfMonths: 1,
            onClose: function(selectedDate) {
                $("#txttgl_akhir").datepicker("option", "minDate", selectedDate);
            }
        });

        $("#txttgl_akhir").datepicker({
            changeMonth: true,
            changeYear: true,
            dateFormat: "dd-mm-yy",
            yearRange: "-5:+0",
            defaultDate: "+1w",
            changeMonth: true,
            numberOfMonths: 1,
            onClose: function(selectedDate) {
                $("#txttgl_mulai").datepicker("option", "maxDate", selectedDate);
            }
        });

        // Load initial data
        loadTableData();

        // Filter button
        $(document).on('click', '#btn-filter', function() {
            loadTableData();
        });

        // Export Excel button
        $(document).on('click', '#btnExport', function() {
            exportToExcel();
        });

        function loadTableData() {
            var tgl_mulai = $('#txttgl_mulai').val() || '<?= date('d-m-Y') ?>';
            var tgl_akhir = $('#txttgl_akhir').val() || '<?= date('d-m-Y') ?>';

            $.ajax({
                url: '<?= base_url('rekammedis/lap_per_carabayar_getdata') ?>',
                type: 'POST',
                dataType: 'json',
                data: {
                    tgl_mulai: tgl_mulai,
                    tgl_akhir: tgl_akhir
                },
                beforeSend: function() {
                    $('#tbody-data').html(
                        '<tr><td colspan="6" class="loading"><i class="fas fa-spinner fa-spin"></i> Loading data...</td></tr>'
                        );
                },
                success: function(data) {
                    if (data.success) {
                        renderTable(data.data);
                    } else {
                        $('#tbody-data').html(
                            '<tr><td colspan="6" class="loading">Tidak ada data</td></tr>');
                        clearTotals();
                    }
                },
                error: function() {
                    $('#tbody-data').html(
                        '<tr><td colspan="6" class="loading text-danger">Gagal memuat data</td></tr>'
                        );
                    clearTotals();
                }
            });
        }

        function renderTable(data) {
            var html = '';
            var totalUmum = 0,
                totalBpjs = 0,
                totalLain = 0;
            var no = 1;

            if (data.length === 0) {
                $('#tbody-data').html('<tr><td colspan="6" class="loading">Tidak ada data</td></tr>');
                clearTotals();
                return;
            }

            data.forEach(function(item) {
                var umum = parseInt(item.umum) || 0;
                var bpjs = parseInt(item.bpjs) || 0;
                var lain = parseInt(item.lain) || 0;
                var total = umum + bpjs + lain;

                totalUmum += umum;
                totalBpjs += bpjs;
                totalLain += lain;

                html += '<tr>';
                html += '<td>' + no + '</td>';
                html += '<td style="text-align: left;">' + item.nama_poli + '</td>';
                html += '<td>' + umum + '</td>';
                html += '<td>' + bpjs + '</td>';
                html += '<td>' + lain + '</td>';
                html += '<td style="font-weight: bold;">' + total + '</td>';
                html += '</tr>';

                no++;
            });

            $('#tbody-data').html(html);

            // Update totals
            var grandTotal = totalUmum + totalBpjs + totalLain;
            $('#total-umum').text(totalUmum);
            $('#total-bpjs').text(totalBpjs);
            $('#total-lain').text(totalLain);
            $('#total-semua').text(grandTotal);
        }

        function clearTotals() {
            $('#total-umum').text('0');
            $('#total-bpjs').text('0');
            $('#total-lain').text('0');
            $('#total-semua').text('0');
        }

        function exportToExcel() {
            var tgl_mulai = $('#txttgl_mulai').val() || '<?= date('d-m-Y') ?>';
            var tgl_akhir = $('#txttgl_akhir').val() || '<?= date('d-m-Y') ?>';

            window.location.href = '<?= base_url('rekammedis/export_poli_carabayar') ?>?' +
                'tgl_mulai=' + encodeURIComponent(tgl_mulai) +
                '&tgl_akhir=' + encodeURIComponent(tgl_akhir);
        }
    });
</script>
<?= $this->endSection() ?>
