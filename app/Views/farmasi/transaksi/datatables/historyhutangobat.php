<form role="form" name="formHistoryHutangObat" id="formHistoryHutangObat" method="post">
    <div class="row match-height pb-2">
        <div class="col-lg-2 col-md-2"><?= text_date('txttgl_historyhutang_dari', date('d-m-Y'), '20', '', '[Tgl Ambil Dari]') ?></div>
        <div class="col-lg-2 col-md-2"><?= text_date('txttgl_historyhutang_sampai', date('d-m-Y'), '20', '', '[Tgl Ambil Sampai]') ?></div>
        <div class="col-lg-2 col-md-2">
            <button type="button" name="btn-filter-historyhutang" id="btn-filter-historyhutang" class="btn btn-primary btn-sm"><i class="fa fa-filter"></i> Filter</button>
            <button type="button" name="btnreload-historyhutang" id="btnreload-historyhutang" class="btn btn-default btn-sm"><i class="fa fa-sync"></i></button>
        </div>
    </div>
</form>
<table id="datahistoryhutangobat" class="table table-bordered table-striped table-hover" width="100%">
    <thead class="bg-gradient-cyan">
        <tr>
            <th width="5%">No</th>
            <th>KODE TRANSAKSI</th>
            <th>NO. MR</th>
            <th>NAMA PASIEN</th>
            <th>CARA BAYAR</th>
            <th>TGL AMBIL</th>
            <th>DEPO</th>
            <th>TOTAL</th>
            <th>STATUS</th>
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
            <th>TGL AMBIL</th>
            <th>DEPO</th>
            <th>TOTAL</th>
            <th>STATUS</th>
            <th width="5%">Action</th>
        </tr>
    </tfoot>
</table>
<script type="text/javascript">
var otablehistoryhutangobat;
$(document).ready(function() {
    if ($.fn.DataTable.isDataTable('#datahistoryhutangobat')) {
        $('#datahistoryhutangobat').DataTable().destroy();
    }
    initDateRangeFilter('#txttgl_historyhutang_dari', '#txttgl_historyhutang_sampai', {
        reinit: true,
    });
    otablehistoryhutangobat = $("#datahistoryhutangobat").DataTable({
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
                otablehistoryhutangobat.rows().select();
            }
        },
        {
            text: 'Select none',
            className: 'btn btn-xs btn-default',
            action: function() {
            otablehistoryhutangobat.rows().deselect();
            }
        },
        {
        extend: 'colvis',
        text : 'ColVis',
        className: 'btn btn-xs btn-primary'
        }
        ],
        "ajax": {
            "url": "<?=base_url('farmasilogistik/historyhutangobat_getdata')?>",
            "type": "POST",
            "data": function ( data ) {
                data.tgldari = $('#txttgl_historyhutang_dari').val();
                data.tglsampai = $('#txttgl_historyhutang_sampai').val();
            },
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
            $("#datahistoryhutangobat").show(); 
        }
    });
    
    otablehistoryhutangobat.buttons().container().appendTo('#datahistoryhutangobat_wrapper .col-sm-6:eq(0)' );
    
    $('#btn-filter-historyhutang,#btnreload-historyhutang').off('click.historyhutangobat').on('click.historyhutangobat',function(){ 
        otablehistoryhutangobat.draw();
    });
    $('#datahistoryhutangobat tbody').off('click.historyhutangobat', '#btndetail').on('click.historyhutangobat', '#btndetail', function () {
        popUp('<?=base_url()?>farmasilogistik/penjualanhutangobat_detail?id=' + $(this).attr('data-id') + '&history=' + $(this).attr('data-history'));
    });
    $('#datahistoryhutangobat tbody').off('click.batalhutang', '#btnbatalhutang').on('click.batalhutang', '#btnbatalhutang', async function (event) {
        event.preventDefault();
        const id = $(this).data('id');
        const result = await Swal.fire({
            title: 'Batalkan Pelunasan Hutang?',
            text: 'Stok akan dikembalikan dan jumlah hutang pasien akan dipulihkan.',
            icon: 'warning',
            input: 'text',
            inputLabel: 'Alasan pembatalan',
            inputPlaceholder: 'Tuliskan alasan pembatalan',
            showCancelButton: true,
            confirmButtonText: 'Ya, Batalkan',
            cancelButtonText: 'Tidak',
            inputValidator: value => !value || !value.trim() ? 'Alasan pembatalan wajib diisi' : undefined
        });
        if (!result.isConfirmed) return;

        loading_start();
        try {
            const response = await $.ajax({
                url: '<?= base_url('farmasilogistik/batal_hutangobat') ?>',
                type: 'POST',
                dataType: 'json',
                data: { id: id, alasan: result.value.trim() }
            });
            toastr.success(response.message);
            otablehistoryhutangobat.ajax.reload(null, false);
        } catch (xhr) {
            toastr.error(xhr.responseJSON?.error || 'Gagal membatalkan pelunasan hutang obat');
        } finally {
            loading_stop();
        }
    });
}); /* e: doc ready */
</script>
