<?php

use App\Libraries\Lfarmasi;

$lib = new Lfarmasi();
?>
<form role="form" id="formfastslow" method="post">
    <div class="row match-height pb-2">
        <div class="col-lg-2 col-md-3"><?= text_date('fastslow_tgldari', date('d-m-Y', strtotime('-30 days')), '20', '', '[Tanggal Mulai]') ?></div>
        <div class="col-lg-2 col-md-3"><?= text_date('fastslow_tglsampai', date('d-m-Y'), '20', '', '[Tanggal Akhir]') ?></div>
        <div class="col-lg-2 col-md-3">
            <?= $lib->get_depo('', 'AND JENIS IN(1,2)', 'fastslow_depo', 0) ?>
            <small class="text-muted">Kosong = seluruh rumah sakit</small>
        </div>
        <div class="col-lg-2 col-md-3"><?= $lib->get_kategoribarang('', 'fastslow_kategori', 0) ?></div>
        <div class="col-lg-2 col-md-3">
            <select id="fastslow_klasifikasi" class="form-control form-control-sm select2">
                <option value="">Semua klasifikasi</option>
                <option value="FAST MOVING">Fast Moving</option>
                <option value="SLOW MOVING">Slow Moving</option>
                <option value="NON MOVING">Non Moving</option>
            </select>
        </div>
        <div class="col-lg-2 col-md-3">
            <button type="button" id="btn-filter-fastslow" class="btn btn-primary btn-sm">
                <i class="fa fa-filter"></i> Filter
            </button>
        </div>
    </div>
</form>

<div class="alert alert-info py-2">
    <strong>Metode:</strong> Persediaan akhir = (persediaan awal + barang masuk) - barang keluar.
    Rata-rata persediaan = (persediaan awal + persediaan akhir) / 2. Turn Over Ratio = barang keluar / rata-rata persediaan.
    Fast &gt; 3, Slow 1 s.d. 3, dan Non &lt; 1.
</div>

<div class="row mb-2">
    <div class="col-md-3">
        <div class="small-box bg-success">
            <div class="inner">
                <h4 id="fastslow-total-fast">0</h4>
                <p>Fast Moving</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="small-box bg-warning">
            <div class="inner">
                <h4 id="fastslow-total-slow">0</h4>
                <p>Slow Moving</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="small-box bg-danger">
            <div class="inner">
                <h4 id="fastslow-total-non">0</h4>
                <p>Non Moving</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="small-box bg-info">
            <div class="inner">
                <h4 id="fastslow-rata-ratio">0</h4>
                <p>Rata-rata Turn Over Ratio</p>
            </div>
        </div>
    </div>
</div>

<table id="datafastslow" class="table table-bordered table-striped table-hover" width="100%">
    <thead class="bg-gradient-cyan">
        <tr>
            <th>No</th>
            <th>Kode</th>
            <th>Nama Barang</th>
            <th>Kategori</th>
            <th>Satuan</th>
            <th>Persediaan Awal</th>
            <th>Barang Masuk</th>
            <th>Barang Keluar</th>
            <th>Persediaan Akhir</th>
            <th>Rata-rata Persediaan</th>
            <th>Turn Over Ratio</th>
            <th>Klasifikasi</th>
            <th class="d-none">Klasifikasi Raw</th>
        </tr>
    </thead>
</table>

<script>
    $(document).ready(function() {
        initDateRangeFilter('#fastslow_tgldari', '#fastslow_tglsampai', {
            reinit: true
        });
        if ($.fn.select2) {
            $('#fastslow_depo').val('').trigger('change');
        }

        const table = $('#datafastslow').DataTable({
            processing: true,
            responsive: true,
            autoWidth: false,
            pageLength: 25,
            order: [
                [10, 'desc']
            ],
            dom: '<"container-fluid"<"row"<"col"l><"col"B><"col"f>>>rt<"container-fluid"<"row"<"col"i><"col"p>>>',
            buttons: [{
                extend: 'collection',
                text: 'Export',
                className: 'btn-primary btn-xs',
                buttons: ['copyHtml5', 'excelHtml5', 'csvHtml5', 'pdfHtml5']
            }, {
                extend: 'colvis',
                text: 'ColVis',
                className: 'btn btn-xs btn-primary'
            }],
            ajax: {
                url: "<?= base_url('farmasilogistik/laporan_fastslow_getdata') ?>",
                type: 'POST',
                data: function(data) {
                    data.tgldari = $('#fastslow_tgldari').val();
                    data.tglsampai = $('#fastslow_tglsampai').val();
                    data.depo = $('#fastslow_depo').val();
                    data.kategori = $('#fastslow_kategori').val();
                },
                dataSrc: function(json) {
                    let fast = 0,
                        slow = 0,
                        non = 0,
                        totalRatio = 0,
                        jumlahRatio = 0;
                    (json.data || []).forEach(function(row) {
                        if (row[12] === 'FAST MOVING') fast++;
                        if (row[12] === 'SLOW MOVING') slow++;
                        if (row[12] === 'NON MOVING') non++;
                        if (row[10] !== '-') {
                            totalRatio += parseFloat(String(row[10]).replace(/\./g, '').replace(',', '.')) || 0;
                            jumlahRatio++;
                        }
                    });
                    $('#fastslow-total-fast').text(fast);
                    $('#fastslow-total-slow').text(slow);
                    $('#fastslow-total-non').text(non);
                    $('#fastslow-rata-ratio').text((jumlahRatio ? totalRatio / jumlahRatio : 0).toLocaleString('id-ID', {
                        maximumFractionDigits: 3
                    }));
                    return json.data || [];
                }
            },
            columnDefs: [{
                    targets: [0],
                    orderable: false,
                    searchable: false
                },
                {
                    targets: [5, 6, 7, 8, 9, 10],
                    className: 'text-right'
                },
                {
                    targets: [12],
                    visible: false,
                    searchable: true
                }
            ]
        });

        $('#btn-filter-fastslow').on('click', function() {
            table.ajax.reload();
        });

        $('#fastslow_klasifikasi').on('change', function() {
            table.column(12).search(this.value).draw();
        });
    });
</script>