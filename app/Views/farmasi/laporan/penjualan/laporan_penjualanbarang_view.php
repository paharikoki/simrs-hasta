<?php
use App\Libraries\Lfarmasi;

$lib = new Lfarmasi();
?>

<form role="form" name="myform1" id="myform1" method="post">
    <div class="row match-height pb-2">
        <div class="col-lg-2 col-md-2"><?= text_date('txttgl_mulai_barang', date('d-m-Y'), '20', '', '[Tanggal Mulai]') ?></div>
        <div class="col-lg-2 col-md-2"><?= text_date('txttgl_akhir_barang', date('d-m-Y'), '20', '', '[Tanggal Akhir]') ?></div>
        <div class="col-lg-2 col-md-2"><?= $lib->get_golonganobat('', 'selgolonganobat', 0) ?></div>
        <div class="col-lg-2 col-md-2"><?= btn_filter_small() ?></div>
    </div>
</form>
<table id="databarang" class="table table-bordered table-striped table-hover" width="100%">
    <thead class="bg-gradient-cyan">
        <tr>
            <th width="5%">No</th>
            <th>KODE BARANG</th>
            <th>NAMA BARANG</th>
            <th>SATUAN</th>
            <th>JUMLAH</th>
            <th>RATA-RATA</th>
            <th>TOTAL</th>
        </tr>
    </thead>
    <tbody></tbody>
    <tfoot class="bg-gradient-cyan">
        <tr>
            <th width="5%">No</th>
            <th>KODE BARANG</th>
            <th>NAMA BARANG</th>
            <th>SATUAN</th>
            <th>JUMLAH</th>
            <th>RATA-RATA</th>
            <th>TOTAL</th>
        </tr>
    </tfoot>
</table>

<script type="text/javascript">
$(document).ready(function() {
    initDateRangeFilter('#txttgl_mulai_barang', '#txttgl_akhir_barang');
    let otablebarang = $("#databarang").DataTable({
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
                                if (column >= 4) {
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
                otablebarang.rows().select();
            }
        },
        {
            text: 'Select none',
            className: 'btn btn-xs btn-default',
            action: function() {
            otablebarang.rows().deselect();
            }
        },
        {
        extend: 'colvis',
        text : 'ColVis',
        className: 'btn btn-xs btn-primary'
        }
        ],
        "ajax": {
            "url": "<?=base_url('farmasilogistik/laporan_penjualanbarang_getdata')?>",
            "type": "POST",
            "data": function ( data ) {
                data.tgldari= $('#txttgl_mulai_barang').val();
                data.tglsampai = $('#txttgl_akhir_barang').val();
                data.golongan = $('#selgolonganobat').val();
            },
            "dataType": "json"
        },
        "order": [[2, "asc"]],
        "lengthMenu": [[15, 30, 50, -1], [15, 30, 50, "All"]],
        "columnDefs": [
        {
            "targets": [0],
            "searchable": false,
            "orderable": false,
            "visible": true
        },  {
            "targets": [1],
            "searchable": false,
            "orderable": false
        },  {
            "targets": [3],
            "searchable": false,
            "orderable": false
        },  {
            "targets": [4],
            "searchable": false,
            "orderable": false
        },  {
            "targets": [5],
            "searchable": false,
            "orderable": false
        },  {
            "targets": [6],
            "searchable": false,
            "orderable": false
        }],
        "initComplete": function(){ 
            $("#databarang").show(); 
        }
    });
    
    otablebarang.buttons().container().appendTo('#databarang_wrapper .col-sm-6:eq(0)' );
    
    $('#btn-filter,#btnreload').on('click',function(){ 
        otablebarang.draw();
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
                otablebarang.search(searchTerm).draw(); // change to new api
                searchWait = 0;
            }
            searchWait++;
        },200);
    });
}); /* e: doc ready */
</script>
