<table id="datahutangobat" class="table table-bordered table-striped table-hover" width="100%">
    <thead class="bg-gradient-cyan">
        <tr>
            <th width="5%">No</th>
            <th>KODE TRANSAKSI</th>
            <th>NO. MR</th>
            <th>NAMA PASIEN</th>
            <th>CARA BAYAR</th>
            <th>TGL PENJUALAN</th>
            <th>DEPO</th>
            <th>OBAT</th>
            <th>TOTAL</th>
            <th width="5%">Action</th>
        </tr>
    </thead>
    <tbody></tbody>
    <tfoot class="bg-gradient-cyan">
        <tr>
            <th width="5%">No</th>
            <th>KODE TRANSAKSI</th>
            <th>NO. MR</th>
            <th>NAMA PASIEN</th>
            <th>CARA BAYAR</th>
            <th>TGL PENJUALAN</th>
            <th>DEPO</th>
            <th>OBAT</th>
            <th>TOTAL</th>
            <th width="5%">Action</th>
        </tr>
    </tfoot>
</table>
<script type="text/javascript">
var otablehutangobat;
$(document).ready(function() {
    if ($.fn.DataTable.isDataTable('#datahutangobat')) {
        $('#datahutangobat').DataTable().destroy();
    }
    otablehutangobat = $("#datahutangobat").DataTable({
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
                                if (column === 3) {
                                    return data.split('<')[0];
                                }
                                if (column === 7) {
                                    return data.replace(/<br\s*\/?>/gi, "\n");
                                }
                                if (column === 8) {
                                    return clearFormatAngka(data);
                                }
                                if (column === 9) {
                                    return '';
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
                otablehutangobat.rows().select();
            }
        },
        {
            text: 'Select none',
            className: 'btn btn-xs btn-default',
            action: function() {
            otablehutangobat.rows().deselect();
            }
        },
        {
        extend: 'colvis',
        text : 'ColVis',
        className: 'btn btn-xs btn-primary'
        }
        ],
        "ajax": {
            "url": "<?=base_url('farmasilogistik/hutangobat_getdata')?>",
            "type": "POST",
            "dataType": "json"
        },
        "order": [[5, "desc"]],
        "lengthMenu": [[15, 30, 50, -1], [15, 30, 50, "All"]],
        "columnDefs": [
        {
            "targets": [0],
            "searchable": false,
            "orderable": false,
            "visible": true
        }, {
            "targets": [9],
            "searchable": false,
            "orderable": false
        }],
        "initComplete": function(){ 
            $("#datahutangobat").show(); 
        }
    });
    
    otablehutangobat.buttons().container().appendTo('#datahutangobat_wrapper .col-sm-6:eq(0)' );
    
    $('#btn-filter,#btnreload').off('click.hutangobat').on('click.hutangobat',function(){ 
        setParams();
        otablehutangobat.draw();
    });
    $('#datahutangobat tbody').off('click.hutangobat', '#btndetail').on('click.hutangobat', '#btndetail', function () {
        popUp('<?=base_url()?>farmasilogistik/penjualanhutangobat_detail?id=' + $(this).attr('data-id') + '&history=' + $(this).attr('data-history'));
    });
}); /* e: doc ready */
</script>
