<form role="form" name="myform1" id="myform1" method="post">
    <div class="row match-height pb-2">
        <div class="col-lg-2 col-md-2"><?= text_date('txttgl_mulai_bayar', date('d-m-Y'), '20', '', '[Tanggal Mulai]') ?></div>
        <div class="col-lg-2 col-md-2"><?= text_date('txttgl_akhir_bayar', date('d-m-Y'), '20', '', '[Tanggal Akhir]') ?></div>
        <div class="col-lg-2 col-md-2"><?= btn_filter_small() ?></div>
    </div>
</form>
<table id="databayar" class="table table-bordered table-striped table-hover" width="100%">
    <thead class="bg-gradient-cyan">
        <tr>
            <th width="5%">No</th>
            <th>CARA BAYAR</th>
            <th>KODE BARANG</th>
            <th>NAMA BARANG</th>
            <th>SATUAN</th>
            <th>JUMLAH</th>
            <th>TOTAL</th>
        </tr>
    </thead>
    <tbody></tbody>
    <tfoot class="bg-gradient-cyan">
        <tr>
            <th width="5%">No</th>
            <th>CARA BAYAR</th>
            <th>KODE BARANG</th>
            <th>NAMA BARANG</th>
            <th>SATUAN</th>
            <th>JUMLAH</th>
            <th>TOTAL</th>
        </tr>
    </tfoot>
</table>
<script type="text/javascript">
$(document).ready(function() {
    initDateRangeFilter('#txttgl_mulai_bayar', '#txttgl_akhir_bayar');
    let otablebayar = $("#databayar").DataTable({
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
                                let stripped = data.toString().replace(/<[^>]*>/g, '');
                                if (column >= 5) {
                                    return clearFormatAngka(stripped);
                                }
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
            text: 'Select all',
            className: 'btn btn-xs',
            action: function() {
                otablebayar.rows(function(idx, data) {
                    return !data[1].toString().includes('Total ');
                }).select();
            }
        },
        {
            text: 'Select none',
            className: 'btn btn-xs btn-default',
            action: function() {
            otablebayar.rows().deselect();
            }
        },
        {
        extend: 'colvis',
        text : 'ColVis',
        className: 'btn btn-xs btn-primary'
        }
        ],
        "ajax": {
            "url": "<?=base_url('farmasilogistik/laporan_penjualanbayar_getdata')?>",
            "type": "POST",
            "data": function (data) {
                data.tgldari   = $('#txttgl_mulai_bayar').val();
                data.tglsampai = $('#txttgl_akhir_bayar').val();
            },
            "dataType": "json"
        },
        "order": [[1, "asc"]],
        "lengthMenu": [[15, 30, 50, -1], [15, 30, 50, "All"]],
        "columnDefs": [
            { "targets": [0], "searchable": false, "orderable": false },
            { "targets": [2], "searchable": false, "orderable": false },
            { "targets": [4], "searchable": false, "orderable": false },
            { "targets": [5], "searchable": false, "orderable": false },
            { "targets": [6], "searchable": false, "orderable": false },
            { "targets": [1, 5, 6], "render": function(data) { return data; } }
        ],

        "createdRow": function(row, data, index) {
            if (data[1] && data[1].toString().includes('Total ')) {
                $(row).addClass('table-warning');
                $(row).find('td').css('font-weight', 'bold');
                $(row).addClass('dt-select-disabled');
            }
        },

        "initComplete": function(){ 
            $("#databayar").show(); 
        }
    });
    
    otablebayar.buttons().container().appendTo('#databayar_wrapper .col-sm-6:eq(0)' );

    $('#btn-filter,#btnreload').on('click',function(){ 
        otablebayar.draw();
    });

    let searchWait = 0;
    let searchWaitInterval;
    $('.dataTables_filter input')
    .unbind() // leave empty here
    .bind('input', function(e){ //leave input
        let item = $(this);
        searchWait = 0;
        if(!searchWaitInterval) searchWaitInterval = setInterval(function(){
            if(searchWait >= 3){
                clearInterval(searchWaitInterval);
                searchWaitInterval = '';
                searchTerm = $(item).val();
                otablebayar.search(searchTerm).draw(); // change to new api
                searchWait = 0;
            }
            searchWait++;
        },200);
    });
}); /* e: doc ready */
</script>
