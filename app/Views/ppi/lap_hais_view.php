<?= $this->extend('tpl/main') ?>
<?= $this->section('content') ?>
<section class="content">
    <div class="card card-outline card-info">
        <div class="card-header">
            <h3 class="card-title">Data PPI</h3>

            <?= card_element() ?>
        </div>
        <div class="card-body">
            <form role="form" id="formfilter" method="post">
                <div class="row pb-2 align-items-end">
                    <div class="col-lg-3 col-md-12">
                        <div class="row">
                                <label>Tgl Periksa Dari</label>
                                <?= text_date('txttgl1', date('01-m-Y'), '20', '', '[dd-mm-yyyy]') ?>
                                <label>Tgl Periksa Sampai</label>
                                <?= text_date('txttgl2', date('d-m-Y'), '20', '', '[dd-mm-yyyy]') ?>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-8 mt-2 mt-lg-0">
                        <label>Jenis Rawat</label>
                        <select name="seljenis_rawat" id="seljenis_rawat" class="form-control form-control-sm">
                            <option value="">[Semua]</option>
                            <option value="2">IGD</option>
                            <option value="3">Rawat Jalan</option>
                            <option value="4">Rawat Inap</option>
                        </select>
                        <div id="row_selruang" style="display:none; margin-top:5px;">
                            <label id="label_selruang">Ruang/Poli</label>
                            <select name="selruang" id="selruang" class="form-control form-control-sm">
                                <option value="">[Semua]</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-4 mt-2 mt-lg-0">
                        <label class="d-block">Aksi</label>
                        <div class="d-flex flex-wrap align-items-center">
                            <div class="mr-2 mb-2"><?= btn_filter_small() ?></div>
                            <div class="mb-2"><?= btn_custom_small('btnreload', 'Reload Data', 'btn-success', '<i class="fas fa-sync-alt"></i>') ?></div>
                        </div>
                    </div>
                </div>
            </form>
            <p>&nbsp;</p>
            <table id="listdata" class="table table-bordered table-striped table-hover table-responsive"
                cellspacing="0" width="100%">
                <thead>
                    <tr class="bg-gradient-lightblue">
                        <th width="3%">NO </th>
                        <th width="5%">Tgl Periksa</th>
                        <th width="10%">Nama Pasien</th>
                        <th width="5%">No RM</th>
                        <th width="10%">Alamat Pasien</th>
                        <th width="7%">Ruang/NoTT</th>
                        <th width="7%">Jenis Operasi</th>
                        <th width="15%">Nama Antibiotika</th>
                        <th width="15%">Bakteremia/Sepsis</th>
                        <th width="5%">Vap</th>
                        <th width="7%">Inf. Saluran Kemih</th>
                        <th width="7%">Inf. Luka Operasi</th>
                        <th width="10%">Dekubitus</th>
                        <th width="7%">Phlebitis</th>
                        <th width="10%">Pemeriksa</th>
                    </tr>
                </thead>
                <tbody>
                </tbody>
                <tfoot>
                    <tr class="bg-gradient-lightblue">
                        <th width="3%">NO </th>
                        <th width="5%">Tgl Periksa</th>
                        <th width="10%">Nama Pasien</th>
                        <th width="5%">No RM</th>
                        <th width="10%">Alamat Pasien</th>
                        <th width="7%">Ruang/NoTT</th>
                        <th width="7%">Jenis Operasi</th>
                        <th width="15%">Nama Antibiotika</th>
                        <th width="15%">Bakteremia/Sepsis</th>
                        <th width="5%">Vap</th>
                        <th width="7%">Inf. Saluran Kemih</th>
                        <th width="7%">Inf. Luka Operasi</th>
                        <th width="10%">Dekubitus</th>
                        <th width="7%">Phlebitis</th>
                        <th width="10%">Pemeriksa</th>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
</section>
<?= $this->endSection() ?>
<?= $this->section('add_script') ?>
<script>
    $(document).ready(function() {
        $("#txttgl1").datepicker({
            changeMonth: true,
            changeYear: true,
            dateFormat: "dd-mm-yy",
            yearRange: "-5:+1"
        });
        $("#txttgl2").datepicker({
            changeMonth: true,
            changeYear: true,
            dateFormat: "dd-mm-yy",
            yearRange: "-5:+1"
        });

        var otable = $("#listdata").DataTable({
            dom: '<"container-fluid"<"row"<"col"l><"col"B><"col"f>>>rt<"container-fluid"<"row"<"col"i><"col"p>>>',
            processing: true,
            serverSide: true,
            responsive: true,
            autoWidth: false,
            order: [
                [1, 'desc']
            ],
            ajax: {
                url: "<?= base_url('ppi/get_data_laphais_ruangan') ?>",
                type: "POST",
                data: function(data) {
                    data.txttgl1 = $('#txttgl1').val();
                    data.txttgl2 = $('#txttgl2').val();
                    data.seljenis_rawat = $('#seljenis_rawat').val();
                    data.selruang = $('#selruang').val();
                },
                dataType: "json"
            },
            columnDefs: [{
                targets: [0],
                searchable: false,
                orderable: false,
                visible: true
            }]
        });

        $('#seljenis_rawat').on('change', function() {
            var jenis = $(this).val();
            if (jenis == '4') {
                $('#label_selruang').text('[Pilih Ruang Rawat Inap]');
                $.post('<?= base_url('ajaxload/getkamar') ?>', {
                    load_kamar: true
                }, function(data) {
                    $('#selruang').html(data);
                });
                $('#row_selruang').show();
            } else if (jenis == '3' || jenis == '2') {
                $('#label_selruang').text('[Pilih Poli/Klinik]');
                $.post('<?= base_url('ajaxload/getpoly') ?>', {
                    load_kamar: true
                }, function(data) {
                    $('#selruang').html(data);
                });
                $('#row_selruang').show();
            } else {
                $('#row_selruang').hide();
                $('#selruang').html('<option value="">[Semua]</option>');
            }
        });

        $('#btn-filter,#btnreload').on('click', function(e) {
            e.preventDefault();
            otable.draw();
        });

        var searchWait = 0;
        var searchWaitInterval;
        $('.dataTables_filter input')
            .unbind()
            .bind('input', function() {
                var item = $(this);
                searchWait = 0;
                if (!searchWaitInterval) {
                    searchWaitInterval = setInterval(function() {
                        if (searchWait >= 3) {
                            clearInterval(searchWaitInterval);
                            searchWaitInterval = '';
                            otable.search($(item).val()).draw();
                            searchWait = 0;
                        }
                        searchWait++;
                    }, 200);
                }
            });
    });
</script>
<?= $this->endSection() ?>
