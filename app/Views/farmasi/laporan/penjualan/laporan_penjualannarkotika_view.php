<form role="form" name="myform1" id="myform1" method="post">
    <div class="row match-height pb-2">
        <div class="col-lg-2 col-md-2"><?= text_date('txttgl_mulai_narko', date('d-m-Y'), '20', '', '[Tanggal Mulai]') ?></div>
        <div class="col-lg-2 col-md-2"><?= text_date('txttgl_akhir_narko', date('d-m-Y'), '20', '', '[Tanggal Akhir]') ?></div>
        <div class="col-lg-2 col-md-2"><?= btn_filter_small() ?></div>
    </div>
</form>
<table id="datanarkotika" class="table table-bordered table-striped table-hover" width="100%">
    <thead class="bg-gradient-cyan">
        <tr>
            <th width="8%">No</th>
            <th>GOLONGAN OBAT</th>
            <th>KODE OBAT</th>
            <th>NAMA OBAT</th>
            <th>TANGGAL</th>
            <th>NO. RM</th>
            <th>NAMA PASIEN</th>
            <th>ALAMAT</th>
            <th>NAMA DOKTER</th>
            <th>JUMLAH</th>
        </tr>
    </thead>
    <tbody></tbody>
    <tfoot class="bg-gradient-cyan">
        <tr>
            <th width="8%">No</th>
            <th>GOLONGAN OBAT</th>
            <th>KODE OBAT</th>
            <th>NAMA OBAT</th>
            <th>TANGGAL</th>
            <th>NO. RM</th>
            <th>NAMA PASIEN</th>
            <th>ALAMAT</th>
            <th>NAMA DOKTER</th>
            <th>JUMLAH</th>
        </tr>
    </tfoot>
</table>
<script type="text/javascript">
$(document).ready(function() {
    initDateRangeFilter('#txttgl_mulai_narko', '#txttgl_akhir_narko');
    let otablenarkotika = $("#datanarkotika").DataTable({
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
                                if (column === 9) {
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
                otablenarkotika.rows(function(idx, data) {
                    return !data[1].toString().includes('Total ');
                }).select();
            }
        },
        {
            text: 'Select none',
            className: 'btn btn-xs btn-default',
            action: function() {
            otablenarkotika.rows().deselect();
            }
        },
        {
        extend: 'colvis',
        text : 'ColVis',
        className: 'btn btn-xs btn-primary'
        }
        ],
        "ajax": {
            "url": "<?=base_url('farmasilogistik/laporan_penjualannarkotika_getdata')?>",
            "type": "POST",
            "data": function (data) {
                data.tgldari   = $('#txttgl_mulai_narko').val();
                data.tglsampai = $('#txttgl_akhir_narko').val();
            },
            "dataType": "json"
        },
        "order": [[1, "desc"]],
        "lengthMenu": [[15, 30, 50, -1], [15, 30, 50, "All"]],
        "columnDefs": [
            { "targets": [0], "searchable": false, "orderable": false },
            { "targets": [2], "searchable": false, "orderable": false },
            { "targets": [4], "searchable": false, "orderable": false },
            { "targets": [5], "searchable": false, "orderable": false },
            { "targets": [6], "searchable": false, "orderable": false },
            { "targets": [1, 3, 9], "render": function(data) { return data; } }
        ],

        "createdRow": function(row, data, index) {
            if (data[1] && data[1].toString().includes('Total ')) {
                $(row).addClass('table-warning');
                $(row).find('td').css('font-weight', 'bold');
                $(row).addClass('dt-select-disabled');
            }
        },

        "initComplete": function(){ 
            $("#datanarkotika").show(); 
        }
    });
    
    otablenarkotika.buttons().container().appendTo('#datanarkotika_wrapper .col-sm-6:eq(0)' );

    $('#btn-filter,#btnreload').on('click',function(){ 
        otablenarkotika.draw();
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
                otablenarkotika.search(searchTerm).draw(); // change to new api
                searchWait = 0;
            }
            searchWait++;
        },200);
    });
}); /* e: doc ready */
</script>
