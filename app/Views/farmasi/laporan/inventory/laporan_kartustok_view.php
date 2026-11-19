<?php

use App\Libraries\Lfarmasi;

$lib = new Lfarmasi();
?>
<form role="form" name="formkartustok" id="formkartustok" method="post">
    <div class="row match-height pb-2">
        <div class="col-lg-2 col-md-2"><?= text_date('txttgl_mulai_kartustok', date('d-m-Y'), '20', '', '[Tanggal Mulai]') ?></div>
        <div class="col-lg-2 col-md-2"><?= text_date('txttgl_akhir_kartustok', date('d-m-Y'), '20', '', '[Tanggal Akhir]') ?></div>
        <div class="col-lg-2 col-md-2"><?= $lib->get_depo('1', 'AND JENIS IN(1,2)', 'depo_kartustok') ?></div>
        <div class="col-lg-2 col-md-2"><?= btn_filter_small() ?></div>
    </div>
</form>
<table id="datakartustok" class="table table-bordered table-striped table-hover" width="100%">
    <thead class="bg-gradient-cyan">
        <tr>
            <th width="5%">No</th>
            <th>TANGGAL</th>
            <th>KODE RELASI</th>
            <th>DEPO ASAL</th>
            <th>DEPO TUJUAN</th>
            <th>KODE</th>
            <th>NAMA BARANG</th>
            <th>SATUAN</th>
            <th>NO BATCH</th>
            <th>EXPIRED DATE</th>
            <th>MUTASI</th>
            <th>MASUK</th>
            <th>KELUAR</th>
            <th>SALDO</th>
        </tr>
    </thead>
    <tbody></tbody>
    <tfoot class="bg-gradient-cyan">
        <tr>
            <th width="5%">No</th>
            <th>TANGGAL</th>
            <th>KODE RELASI</th>
            <th>DEPO ASAL</th>
            <th>DEPO TUJUAN</th>
            <th>KODE</th>
            <th>NAMA BARANG</th>
            <th>SATUAN</th>
            <th>NO BATCH</th>
            <th>EXPIRED DATE</th>
            <th>MUTASI</th>
            <th>MASUK</th>
            <th>KELUAR</th>
            <th>SALDO</th>
        </tr>
    </tfoot>
</table>
<script type="text/javascript">
$(document).ready(function() {
    initDateRangeFilter('#txttgl_mulai_kartustok', '#txttgl_akhir_kartustok', { reinit: true });
    if ($.fn.select2) {
        $('#depo_kartustok').select2();
    }

    let otablekartustok = $("#datakartustok").DataTable({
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
                                if (column >= 11) {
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
                otablekartustok.rows().select();
            }
        },
        {
            text: 'Select none',
            className: 'btn btn-xs btn-default',
            action: function() {
                otablekartustok.rows().deselect();
            }
        },
        {
            extend: 'colvis',
            text : 'ColVis',
            className: 'btn btn-xs btn-primary'
        }
        ],
        "ajax": {
            "url": "<?=base_url('farmasilogistik/laporan_kartustok_getdata')?>",
            "type": "POST",
            "data": function ( data ) {
                data.tgldari = $('#txttgl_mulai_kartustok').val();
                data.tglsampai = $('#txttgl_akhir_kartustok').val();
                data.depo = $('#depo_kartustok').val();
            },
            "dataType": "json"
        },
        "order": [[1, "asc"]],
        "lengthMenu": [[15, 30, 50, -1], [15, 30, 50, "All"]],
        "columnDefs": [
        {
            "targets": [0],
            "searchable": false,
            "orderable": false,
            "visible": true
        }, {
            "targets": [1, 3, 4, 7, 8, 9, 11, 12, 13],
            "searchable": false,
            "orderable": false
        }],
        "initComplete": function(){
            $("#datakartustok").show();
        }
    });

    otablekartustok.buttons().container().appendTo('#datakartustok_wrapper .col-sm-6:eq(0)' );

    $('#btn-filter,#btnreload').on('click',function(){
        otablekartustok.draw();
    });

    let searchWait = 0;
    let searchWaitInterval;
    $('#datakartustok_filter input')
    .unbind()
    .bind('input', function(e){
        let item = $(this);
        searchWait = 0;
        if(!searchWaitInterval) searchWaitInterval = setInterval(function(){
            if(searchWait >= 3){
                clearInterval(searchWaitInterval);
                searchWaitInterval = '';
                searchTerm = $(item).val();
                otablekartustok.search(searchTerm).draw();
                searchWait = 0;
            }
            searchWait++;
        },200);
    });
});
</script>
