<form role="form" name="myform1" id="myform1" method="post">
    <div class="row match-height pb-2">
        <div class="col-lg-2 col-md-2"><?= text_date('txttgl_mulai_kronis', date('d-m-Y'), '20', '', '[Tanggal Mulai]') ?></div>
        <div class="col-lg-2 col-md-2"><?= text_date('txttgl_akhir_kronis', date('d-m-Y'), '20', '', '[Tanggal Akhir]') ?></div>
        <div class="col-lg-2 col-md-2"><?= btn_filter_small() ?></div>
    </div>
</form>
<table id="datakronis" class="table table-bordered table-striped table-hover" width="100%">
    <thead class="bg-gradient-cyan">
        <tr>
            <th width="8%">No</th>
            <th>TANGGAL</th>
            <th>NO. RM</th>
            <th>NAMA PASIEN</th>
            <th>UNIT ASAL</th>
            <th>NO JAMINAN</th>
            <th>NO NOTA</th>
            <th>KODE BARANG</th>
            <th>NAMA BARANG</th>
            <th>SATUAN</th>
            <th>JUMLAH TOTAL</th>
            <th>JUMLAH INACBG</th>
            <th>JUMLAH APOL</th>
            <th>TOTAL</th>
            <th>TOTAL INACBG</th>
            <th>TOTAL APOL</th>
        </tr>
    </thead>
    <tbody></tbody>
    <tfoot class="bg-gradient-cyan">
        <tr>
            <th width="8%">No</th>
            <th>TANGGAL</th>
            <th>NO. RM</th>
            <th>NAMA PASIEN</th>
            <th>UNIT ASAL</th>
            <th>NO JAMINAN</th>
            <th>NO NOTA</th>
            <th>KODE BARANG</th>
            <th>NAMA BARANG</th>
            <th>SATUAN</th>
            <th>JUMLAH TOTAL</th>
            <th>JUMLAH INACBG</th>
            <th>JUMLAH APOL</th>
            <th>TOTAL</th>
            <th>TOTAL INACBG</th>
            <th>TOTAL APOL</th>
        </tr>
    </tfoot>
</table>
<script type="text/javascript">
$(document).ready(function() {
    initDateRangeFilter('#txttgl_mulai_kronis', '#txttgl_akhir_kronis');
    let otablekronis = $("#datakronis").DataTable({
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
                                if (column >= 10) {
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
                otablekronis.rows().select();
            }
        },
        {
            text: 'Select none',
            className: 'btn btn-xs btn-default',
            action: function() {
            otablekronis.rows().deselect();
            }
        },
        {
        extend: 'colvis',
        text : 'ColVis',
        className: 'btn btn-xs btn-primary'
        }
        ],
        "ajax": {
            "url": "<?=base_url('farmasilogistik/laporan_penjualankronis_getdata')?>",
            "type": "POST",
            "data": function ( data ) {
                data.tgldari= $('#txttgl_mulai_kronis').val();
                data.tglsampai = $('#txttgl_akhir_kronis').val();
            },
            "dataType": "json"
        },
        "order": [[1, "desc"]],
        "lengthMenu": [[15, 30, 50, -1], [15, 30, 50, "All"]],
        "columnDefs": [
        {
            "targets": [0],
            "searchable": false,
            "orderable": false,
            "visible": true
        }],
        "initComplete": function(){ 
            $("#datakronis").show(); 
        }
    });
    
    otablekronis.buttons().container().appendTo('#datakronis_wrapper .col-sm-6:eq(0)' );
    
    $('#btn-filter,#btnreload').on('click',function(){ 
        otablekronis.draw();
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
                otablekronis.search(searchTerm).draw(); // change to new api
                searchWait = 0;
            }
            searchWait++;
        },200);
    });
}); /* e: doc ready */
</script>
