<form role="form" name="myform1" id="myform1" method="post">
    <div class="row match-height pb-2">
        <div class="col-lg-2 col-md-2"><?= text_date('txttgl_mulai_kunjunganresep', '01-01-' . date('Y'), '20', '', '[Tanggal Mulai]') ?></div>
        <div class="col-lg-2 col-md-2"><?= text_date('txttgl_akhir_kunjunganresep', date('d-m-Y'), '20', '', '[Tanggal Akhir]') ?></div>
        <div class="col-lg-2 col-md-2"><?= btn_filter_small() ?></div>
    </div>
</form>
<table id="datakunjunganresep" class="table table-bordered table-striped table-hover" width="100%">
    <thead class="bg-gradient-cyan">
        <tr>
            <th>BULAN</th>
            <th>UMUM</th>
            <th>JKN</th>
            <th>RANAP</th>
            <th>RAJAL</th>
            <th>TOTAL</th>
        </tr>
    </thead>
    <tbody></tbody>
    <tfoot class="bg-gradient-cyan">
        <tr>
            <th>BULAN</th>
            <th>UMUM</th>
            <th>JKN</th>
            <th>RANAP</th>
            <th>RAJAL</th>
            <th>TOTAL</th>
        </tr>
    </tfoot>
</table>
<script type="text/javascript">
$(document).ready(function() {
    initDateRangeFilter('#txttgl_mulai_kunjunganresep', '#txttgl_akhir_kunjunganresep');
    let otablekunjunganresep = $("#datakunjunganresep").DataTable({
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
                    title: 'Kunjungan Pasien berdasarkan resep masuk',
                    exportOptions: {
                        format: {
                            body: function (data, row, column, node) {
                                if (column >= 1) {
                                    return clearFormatAngka(data);
                                }
                                return data;
                            }
                        }
                    }
                },
                'csvHtml5',
                {
                    extend: 'pdfHtml5',
                    title: 'Kunjungan Pasien berdasarkan resep masuk'
                }
            ]
        },
        {
            text: 'Select all',
            className: 'btn btn-xs',
            action: function() {
                otablekunjunganresep.rows().select();
            }
        },
        {
            text: 'Select none',
            className: 'btn btn-xs btn-default',
            action: function() {
                otablekunjunganresep.rows().deselect();
            }
        },
        {
        extend: 'colvis',
        text : 'ColVis',
        className: 'btn btn-xs btn-primary'
        }
        ],
        "ajax": {
            "url": "<?=base_url('farmasilogistik/laporan_kunjunganresep_getdata')?>",
            "type": "POST",
            "data": function ( data ) {
                data.tgldari= $('#txttgl_mulai_kunjunganresep').val();
                data.tglsampai = $('#txttgl_akhir_kunjunganresep').val();
            },
            "dataType": "json"
        },
        "order": [[0, "asc"]],
        "lengthMenu": [[15, 30, 50, -1], [15, 30, 50, "All"]],
        "columnDefs": [
        {
            "targets": [1, 2, 3, 4, 5],
            "className": "text-right",
            "searchable": false
        }],
        "initComplete": function(){
            $("#datakunjunganresep").show();
        }
    });

    otablekunjunganresep.buttons().container().appendTo('#datakunjunganresep_wrapper .col-sm-6:eq(0)' );

    $('#btn-filter,#btnreload').on('click',function(){
        otablekunjunganresep.draw();
    });

    let searchWait = 0;
    let searchWaitInterval;
    $('.dataTables_filter input')
    .unbind()
    .bind('input', function(e){
        let item = $(this);
        searchWait = 0;
        if(!searchWaitInterval) searchWaitInterval = setInterval(function(){
            if(searchWait >= 3){
                clearInterval(searchWaitInterval);
                searchWaitInterval = '';
                searchTerm = $(item).val();
                otablekunjunganresep.search(searchTerm).draw();
                searchWait = 0;
            }
            searchWait++;
        },200);
    });
});
</script>
