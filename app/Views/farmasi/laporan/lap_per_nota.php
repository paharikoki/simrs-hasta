<?= $this->extend('tpl/main') ?>
<?= $this->section('content') ?>
<?php
use App\Helpers\BpjsHelper;

$helper = new BpjsHelper();
?>
<section class="content">
    <div class="card card-outline card-info">
        <div class="card-header">
            <h3 class="card-title">Laporan Penjualan Per Nota</h3>

            <?= card_element() ?>
        </div>
        <div class="card-body">
            <form role="form" name="myform1" id="myform1" method="post">
                <div class="row match-height pb-2">
                    <div class="col-lg-3 col-md-3"><?= text_date('txttgl_mulai', date('d-m-Y'), '20', '', '[Tanggal Mulai]') ?></div>
                    <div class="col-lg-3 col-md-3"><?= text_date('txttgl_akhir', date('d-m-Y'), '20', '', '[Tanggal Akhir]') ?></div>
                    <div class="col-lg-2 col-md-2"><?= btn_filter_small() ?></div>
                </div>
            </form>
            <table id="listdata" class="table table-bordered table-striped table-hover" width="100%">
                <thead class="bg-gradient-cyan">
                    <tr>
                        <th width="3%"></th>
                        <th width="5%">No</th>
                        <th>No Nota</th>
                        <th>Nama Pasien</th>
                        <th>RM</th>
                        <th>Poli/Unit</th>
                        <th>DPJP</th>
                        <th>Cara Bayar</th>
                        <th>Total</th>
                    </tr>
                </thead>
                <tbody></tbody>
                <tfoot class="bg-gradient-cyan">
                    <tr>
                        <th width="3%"></th>
                        <th width="5%">No</th>
                        <th>No Nota</th>
                        <th>Nama Pasien</th>
                        <th>RM</th>
                        <th>Poli/Unit</th>
                        <th>DPJP</th>
                        <th>Cara Bayar</th>
                        <th>Total</th>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
</section>
<?= $this->endSection() ?>

<?= $this->section('add_style') ?>
<style>
    /* Expand toggle button */
    td.details-control {
        cursor: pointer;
        text-align: center;
        font-weight: bold;
        font-size: 18px;
        color: #007bff; /* blue color for plus */
        user-select: none;
    }
    td.details-control::before {
        content: '+';
    }
    tr.shown td.details-control::before {
        content: '-';
        color: #dc3545; /* red color for minus */
    }

    /* Detail row styling */
    .detail-wrapper {
        padding: 16px 24px;
        background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
        border-left: 4px solid #17a2b8;
        margin: 0;
    }
    .detail-wrapper .detail-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 12px;
    }
    .detail-wrapper .detail-header h6 {
        margin: 0;
        font-weight: 700;
        color: #2c3e50;
        font-size: 13px;
    }
    .detail-wrapper .detail-header .badge-nota {
        background: linear-gradient(135deg, #17a2b8 0%, #138496 100%);
        color: #fff;
        padding: 4px 10px;
        border-radius: 12px;
        font-size: 11px;
        font-weight: 600;
    }
    .detail-table-inner {
        width: 100%;
        border-collapse: collapse;
        font-size: 12px;
        background: #fff;
        border-radius: 6px;
        overflow: hidden;
        box-shadow: 0 1px 4px rgba(0,0,0,0.08);
    }
    .detail-table-inner thead {
        background: linear-gradient(135deg, #2c3e50 0%, #34495e 100%);
        color: #fff;
    }
    .detail-table-inner thead th {
        padding: 10px 12px;
        font-weight: 600;
        text-transform: uppercase;
        font-size: 11px;
        letter-spacing: 0.5px;
        border: none;
    }
    .detail-table-inner tbody tr {
        transition: background 0.2s ease;
    }
    .detail-table-inner tbody tr:hover {
        background-color: #eaf6f9 !important;
    }
    .detail-table-inner tbody tr:nth-child(even) {
        background-color: #f8f9fa;
    }
    .detail-table-inner tbody td {
        padding: 8px 12px;
        border-bottom: 1px solid #e9ecef;
        color: #495057;
    }
    .detail-table-inner tfoot {
        background: #f1f3f5;
        font-weight: 700;
    }
    .detail-table-inner tfoot td {
        padding: 10px 12px;
        border-top: 2px solid #dee2e6;
        color: #2c3e50;
    }

    /* Loading spinner */
    .detail-loading {
        text-align: center;
        padding: 30px;
        color: #6c757d;
    }
    .detail-loading .spinner-border {
        width: 1.5rem;
        height: 1.5rem;
        border-width: 0.2em;
    }

    /* Empty state */
    .detail-empty {
        text-align: center;
        padding: 20px;
        color: #adb5bd;
        font-style: italic;
    }

    #listdata_wrapper {
        overflow-x: auto;
    }

    /* Total column styling */
    #listdata tbody td:last-child {
        text-align: right;
        font-weight: 600;
    }
</style>
<?= $this->endSection() ?>

<?= $this->section('add_script') ?>
<script src="<?= JS_URL ?>/helper.farmasi.js"></script>
<script type="text/javascript">
$(document).ready(function() {
    $("#txttgl_mulai").datepicker({
        changeMonth: true,
        changeYear: true,
        dateFormat: "dd-mm-yy", 
        yearRange: "-1:+0",
        defaultDate: "+1w",
        changeMonth: true,
        numberOfMonths: 1,
        onClose: function( selectedDate ) {
            $("#txttgl_akhir").datepicker( "option", "minDate", selectedDate );
        }
    });
    $("#txttgl_akhir").datepicker({
        changeMonth: true,
        changeYear: true,
        dateFormat: "dd-mm-yy", 
        yearRange: "-1:+0",
        defaultDate: "+1w",
        changeMonth: true,
        numberOfMonths: 1,
        onClose: function( selectedDate ) {
            $("#txttgl_mulai").datepicker( "option", "maxDate", selectedDate );
        }
    });

    // Format currency
    function formatCurrency(value) {
        return new Intl.NumberFormat('id-ID', {
            style: 'currency',
            currency: 'IDR',
            minimumFractionDigits: 0,
            maximumFractionDigits: 0
        }).format(value);
    }
    
    // Format detail table from AJAX response
    function formatDetailTable(data, nota) {
        let html = '<div class="detail-wrapper">';
        html += '<div class="detail-header">';
        html += '<h6><i class="fas fa-pills mr-2"></i>Detail Obat</h6>';
        html += '<span class="badge-nota">No. Nota: ' + (nota || '-') + '</span>';
        html += '</div>';
        
        if (data.length === 0) {
            html += '<div class="detail-empty"><i class="fas fa-inbox mr-2"></i>Tidak ada detail obat</div>';
            html += '</div>';
            return html;
        }

        html += '<table class="detail-table-inner">';
        html += '<thead><tr>';
        html += '<th style="width:5%">No</th>';
        html += '<th style="width:12%">Kode Barang</th>';
        html += '<th>Nama Barang</th>';
        html += '<th style="width:8%">Satuan</th>';
        html += '<th style="width:8%; text-align:right;">Jumlah</th>';
        html += '<th style="width:12%; text-align:right;">Harga</th>';
        html += '<th style="width:14%; text-align:right;">Total</th>';
        html += '</tr></thead><tbody>';
        
        let grandTotal = 0;
        let no = 0;
        let racikke = 1;
        data.forEach(function(item) {
            let total = parseFloat(item.TOTAL) || 0;
            grandTotal += total;
            
            let mulaiRacik = false;
            if (item.RACIKKE !== '0' && parseInt(item.RACIKKE) === racikke) {
                mulaiRacik = true;
                racikke++;
            }
            
            if (mulaiRacik) {
                no++;
                html += '<tr style="background-color: #f8f9fa; font-weight: bold; border-left: 3px solid #17a2b8;">';
                html += '<td>' + no + '</td>';
                html += '<td></td>';
                html += '<td><i class="fas fa-blender mr-2 text-info"></i>RACIKAN (' + (item.BENTUK_RACIK || '-') + ')</td>';
                html += '<td></td>';
                html += '<td style="text-align:right;">' + (item.JUMLAH_RACIK || '0') + '</td>';
                html += '<td></td>';
                html += '<td></td>';
                html += '</tr>';
            }
            
            html += '<tr>';
            if (item.ISRACIK === '1') {
                html += '<td></td>'; // No number for ingredients
            } else {
                no++;
                html += '<td>' + no + '</td>';
            }
            
            html += '<td><code>' + (item.KODE_OBAT || '-') + '</code></td>';
            
            if (item.ISRACIK === '1') {
                html += '<td style="padding-left: 28px; color: #6c757d;"><i class="fas fa-level-up-alt fa-rotate-90 mr-2 text-warning"></i>' + (item.NAMA_OBAT || '-') + '</td>';
            } else {
                html += '<td>' + (item.NAMA_OBAT || '-') + '</td>';
            }
            
            html += '<td>' + (item.SATUAN || '-') + '</td>';
            html += '<td style="text-align:right;">' + formatAngka(item.JUMLAH || 0) + '</td>';
            html += '<td style="text-align:right;">' + formatCurrency(item.HARGA || 0) + '</td>';
            html += '<td style="text-align:right; font-weight:600;">' + formatCurrency(total) + '</td>';
            html += '</tr>';
        });
        
        html += '</tbody>';
        html += '<tfoot><tr>';
        html += '<td colspan="6" style="text-align:right;">Grand Total:</td>';
        html += '<td style="text-align:right;">' + formatCurrency(grandTotal) + '</td>';
        html += '</tr></tfoot>';
        html += '</table></div>';
        
        return html;
    }

    let otable = window.otable = $("#listdata").DataTable({
        dom: '<"container-fluid"<"row"<"col"l><"col"B><"col"f>>>rt<"container-fluid"<"row"<"col"i><"col"p>>>',
        "processing": true,
        "serverSide": true,
        "responsive": false,
        "autoWidth": false,
        orderCellsTop: true,
        fixedHeader: true,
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
                                body: function(data, row, column, node) {
                                    let stripped = data.toString().replace(/<[^>]*>/g, '');
                                    return stripped;
                                }
                            }
                        }
                    },
                    'csvHtml5',
                    'pdfHtml5'
                ]
            },
            {
                extend: 'colvis',
                text: 'ColVis',
                className: 'btn btn-xs btn-primary'
            }
        ],
        "ajax": {
            "url": "<?=base_url('farmasilogistik/laporan_pernota_getdata')?>",
            "type": "POST",
            "data": function(data) {
                data.tgldari = $('#txttgl_mulai').val();
                data.tglsampai = $('#txttgl_akhir').val();
            },
            "dataType": "json"
        },
        "order": [[2, "desc"]],
        "lengthMenu": [[15, 30, 50, -1], [15, 30, 50, "All"]],
        "columnDefs": [
            {
                "targets": [0],
                "searchable": false,
                "orderable": false,
                "width": "3%",
                "className": "details-control"
            },
            { "targets": [1], "searchable": false, "orderable": false, "width": "5%" },
            { "targets": [8], "className": "text-right" }
        ],
        "rowCallback": function(row, data, index) {
            // Format total column
            let total = data[8];
            $(row).find('td:eq(8)').html(formatCurrency(total));
            
            // Store billing_id on the row
            $(row).data('billing-id', data.billing_id);
        },
        "initComplete": function() {
            $("#listdata").show();
        }
    });
    
    otable.buttons().container().appendTo('#listdata_wrapper .col-sm-6:eq(0)');

    // Expand/collapse detail row on click
    $('#listdata tbody').on('click', 'td.details-control', function() {
        let tr = $(this).closest('tr');
        let row = otable.row(tr);
        
        if (row.child.isShown()) {
            // Close the row
            row.child.hide();
            tr.removeClass('shown');
        } else {
            // Open the row - show loading first
            let rowData = row.data();
            let billingId = rowData.billing_id;
            let nota = rowData[2];
            
            row.child('<div class="detail-loading"><div class="spinner-border text-info" role="status"><span class="sr-only">Loading...</span></div><div class="mt-2">Memuat detail obat...</div></div>').show();
            tr.addClass('shown');
            
            // Fetch detail via AJAX
            $.ajax({
                url: "<?=base_url('farmasilogistik/laporan_pernota_detail')?>",
                type: "POST",
                data: { billing_id: billingId },
                dataType: "json",
                success: function(response) {
                    if (response.status && response.data) {
                        row.child(formatDetailTable(response.data, nota)).show();
                    } else {
                        row.child('<div class="detail-empty"><i class="fas fa-exclamation-triangle mr-2"></i>Gagal memuat data</div>').show();
                    }
                },
                error: function() {
                    row.child('<div class="detail-empty"><i class="fas fa-exclamation-triangle mr-2"></i>Terjadi kesalahan saat memuat data</div>').show();
                }
            });
        }
    });

    $('#btn-filter, #btnreload').on('click', function() {
        otable.draw();
    });

    let searchWait = 0;
    let searchWaitInterval;
    $('.dataTables_filter input')
        .unbind()
        .bind('input', function(e) {
            let item = $(this);
            searchWait = 0;
            if (!searchWaitInterval) {
                searchWaitInterval = setInterval(function() {
                    if (searchWait >= 3) {
                        clearInterval(searchWaitInterval);
                        searchWaitInterval = '';
                        searchTerm = $(item).val();
                        otable.search(searchTerm).draw();
                        searchWait = 0;
                    }
                    searchWait++;
                }, 200);
            }
        });
}); /* e: doc ready */
</script>
<?= $this->endSection() ?>