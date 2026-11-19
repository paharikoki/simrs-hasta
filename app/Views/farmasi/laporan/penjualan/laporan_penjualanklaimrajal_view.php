<form role="form" name="myform1" id="myform1" method="post">
    <div class="row match-height pb-2">
        <div class="col-lg-2 col-md-2"><?= text_date('txttgl_mulai_klaimrajal', date('d-m-Y'), '20', '', '[Tanggal Mulai]') ?></div>
        <div class="col-lg-2 col-md-2"><?= text_date('txttgl_akhir_klaimrajal', date('d-m-Y'), '20', '', '[Tanggal Akhir]') ?></div>
        <div class="col-lg-2 col-md-2">
            <select name="selklaim" id="selklaim" class="form-control form-control-sm">
                <option value="">[Semua Klaim]</option>
                <option value="inacbg">INACBG</option>
                <option value="apol">APOL</option>
            </select>
        </div>
        <div class="col-lg-2 col-md-2"><?= btn_filter_small() ?></div>
    </div>
</form>
<table id="dataklaimrajal" class="table table-bordered table-striped table-hover" width="100%">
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
    initDateRangeFilter('#txttgl_mulai_klaimrajal', '#txttgl_akhir_klaimrajal');
    let otableklaimrajal = $("#dataklaimrajal").DataTable({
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
                otableklaimrajal.rows().select();
            }
        },
        {
            text: 'Select none',
            className: 'btn btn-xs btn-default',
            action: function() {
                otableklaimrajal.rows().deselect();
            }
        },
        {
            extend: 'colvis',
            text : 'ColVis',
            className: 'btn btn-xs btn-primary'
        }
        ],
        "ajax": {
            "url": "<?=base_url('farmasilogistik/laporan_penjualanklaimrajal_getdata')?>",
            "type": "POST",
            "data": function ( data ) {
                data.tgldari = $('#txttgl_mulai_klaimrajal').val();
                data.tglsampai = $('#txttgl_akhir_klaimrajal').val();
                data.selklaim = $('#selklaim').val();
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
            $("#dataklaimrajal").show(); 
        }
    });
    
    otableklaimrajal.buttons().container().appendTo('#dataklaimrajal_wrapper .col-sm-6:eq(0)' );
    
    $('#btn-filter,#btnreload,#selklaim').on('click change', function(){ 
        otableklaimrajal.draw();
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
                otableklaimrajal.search(searchTerm).draw();
                searchWait = 0;
            }
            searchWait++;
        },200);
    });
});
</script>
