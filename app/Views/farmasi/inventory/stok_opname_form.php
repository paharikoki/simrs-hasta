<?= $this->extend('tpl/main') ?>
<?= $this->section('content') ?>
<?php

use App\Helpers\BpjsHelper;
use App\Libraries\Lfarmasi;

$lib = new Lfarmasi();
$helper = new BpjsHelper()
?>
<link href="<?= CSS_URL ?>spinner-overlay.css" rel="stylesheet" type="text/css">
<form role="form" name="formOpname" id="formOpname" method="post">
<section class="content">
    <?php if(!empty($opname)): ?>
        <input type="hidden" name="id_opname" value="<?= $opname['ID']; ?>">
    <?php endif; ?>
    <div id="overlay" style="display:flex;">
        <div class="w-100 d-flex justify-content-center align-items-center">
            <div class="spinner"></div>
        </div>
    </div>
    <div class="card card-outline card-info">
        <div class="card-header">
            <h3 class="card-title">Form Opname Obat</h3>
            <div class="card-tools">
                <button id="save" type="submit" class="btn btn-sm btn-primary" name="save" value="save"><i class="fa fa-save"></i> Simpan </button>
                <button type="button" class="btn btn-tool btn-xs" data-card-widget="maximize">
                    <i class="fas fa-expand"></i>
                </button>
                <button type="button" class="btn btn-tool btn-xs" data-card-widget="collapse" title="Collapse">
                    <i class="fas fa-minus"></i>
                </button>
            </div>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-6 col-lg-6">
                    <div class="my-3">
                        <label for="kode_rm">Depo / Gudang</label>
                        <?= $lib->list_depo_farmasi($depo['id'], 1) ?>
                        <button type="button" id="reloadDepo" class="btn btn-xs btn-primary mt-1"><i class="fa fa-spinner"></i> Load Data Depo </button>
                    </div>
                    <div class="my-3">
                        <label for="pasien">Tanggal Opname</label>
                        <?= text_date('tanggal_opname', !empty($opname) ? dateformatindo($opname['TANGGAL_OPNAME'], 71) : date('d-m-Y'), '20', 'required tgl-format', '[Tanggal Opname]') ?>
                    </div>
                    <div class="my-3">
                        <label for="pasien">Keterangan</label>
                        <textarea id="keterangan" class="form-control form-control-sm"
                            placeholder="Keterangan"
                            name="keterangan"><?= !empty($opname) ? $opname['KETERANGAN'] : '' ?></textarea>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<section class="content">
    <div class="card card-outline card-info">
        <div class="card-header">
            <h3 class="card-title">Data <?= $depo['nama'] ?></h3>
            <?= card_element() ?>
        </div>
        <div class="card-body">
            <table id="databarang" class="table table-bordered table-striped table-hover" width="100%">
                <thead class="bg-gradient-cyan">
                    <tr>
                        <th width="5%">No</th>
                        <th>KODE</th>
                        <th width="25%">NAMA BARANG</th>
                        <th>BATCH</th>
                        <th>TGL EXPIRED</th>
                        <th>STOK SISTEM</th>
                        <th>STOK FISIK</th>
                        <th>ALASAN</th>
                        <th width="8%">SELISIH (+/-)</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $no = 1;
                    foreach ($barang as $row) { ?>
                        <tr data-index="<?= $no - 1 ?>">
                            <td><?= $no ?></td>
                            <td><?= $row['KODEOBAT'] ?></td>
                            <td>
                                <?= $row['BARANG_PROD'] ?>
                                <input type="hidden" data-field="obat_id" value="<?= $row['IDOBAT'] ?>">
                                <input type="hidden" data-field="nama_obat" value="<?= $row['BARANG_PROD'] ?>">
                                <input type="hidden" data-field="batch_id" value="<?= $row['ID'] ?>">
                                <input type="hidden" data-field="stok_sistem" value="<?= $row['STOK'] ?>">
                                <input type="hidden" data-field="hpp" value="<?= $row['HPP'] ?>">
                            </td>
                            <td>
                                <input type="text"
                                    data-field="batch_faktur"
                                    class='form-control form-control-sm' 
                                    value='<?= !empty($row['BATCH_OPNAME']) ? $row['BATCH_OPNAME'] : $row['BATCH_FAKTUR'] ?>'>
                            </td>
                            <td>
                                <?= $helper->text_date(
                                    'expired[]',
                                    'expired'.$no,
                                    !empty($row['EXPIRED_OPNAME']) ? dateformatindo($row['EXPIRED_OPNAME'], 71) : dateformatindo($row['TGL_EXPIRED'], 71),
                                    '10', 'required tgl-format',
                                    '[Tanggal Expired]',
                                    'data-min-date="0d" data-field="tgl_expired"'
                                ) ?>
                            </td>
                            <td>
                                <div class="d-flex justify-content-between align-items-center">
                                    <span><?= $helper->formatAngka($row['STOK'], 3) ?></span>
                                    <button id="set" data-index="<?= $no - 1 ?>" data-stok="<?= $row['STOK'] ?>" type="button" class="btn btn-xs btn-secondary">
                                        &gt;
                                    </button>
                                </div>
                            </td>
                            <td>
                                <div class="input-group ">
                                    <input type="text"
                                        id="aktual<?= $no - 1 ?>"
                                        data-field="jumlah_aktual"
                                        data-index="<?= $no - 1 ?>"
                                        data-stok="<?= $row['STOK'] ?>"
                                        class='form-control form-control-sm angka' 
                                        value='<?= !empty($row['STOK_AKTUAL']) ? $helper->formatAngka($row['STOK_AKTUAL'], 3) : '' ?>'>
                                    <button id="null" data-index="<?= $no - 1 ?>"  type="button" class="btn btn-xs btn-danger">
                                        <i class="fa fa-times"></i>
                                    </button>
                                </div>
                            </td>
                            <td>
                                <select data-field="alasan" class="form-control form-control-sm">
                                    <option value="">[Pilih Alasan]</option>
                                    <?php foreach ($lib->get_status_mutasi(['KATEGORI' => 'Penyesuaian']) as $index => $alasan) { ?>
                                        <option value="<?= $index ?>" <?php if ($index == '12') { ?> selected <?php } ?>>
                                            <?= $alasan ?>
                                        </option>
                                    <?php } ?>
                                </select>
                            </td>
                            <td id="selisih<?= $no - 1 ?>"></td>
                        </tr>
                        <?php $no++;
                    } ?>
                </tbody>
                <tfoot class="bg-gradient-cyan">
                    <tr>
                        <th width="5%">No</th>
                        <th>KODE</th>
                        <th width="25%">NAMA BARANG</th>
                        <th>BATCH</th>
                        <th>TGL EXPIRED</th>
                        <th>STOK SISTEM</th>
                        <th>STOK FISIK</th>
                        <th>ALASAN</th>
                        <th width="8%">SELISIH (+/-)</th>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
</section>
</form>
<?= $this->endSection() ?>

<?= $this->section('add_script') ?>
<link href="<?=PLUGIN_URL?>jquery-ui/jquery-ui-timepicker-addon.min.css" rel="stylesheet" type="text/css">
<script src="<?=PLUGIN_URL?>jquery-ui/jquery-ui-timepicker-addon.min.js"></script>
<script src="<?= JS_URL ?>helper.farmasi.js"></script>
<script>
let allBarangData = [];
$(document).ready(function() {
    initDatepicker();

    $('#databarang tbody tr').each(function() {
        const idx = $(this).data('index');
        if (idx === undefined) return;
        const rowData = {};
        $(this).find('[data-field]').each(function() {
            rowData[$(this).data('field')] = $(this).val();
        });
        allBarangData[idx] = rowData;
    });
    $.fn.dataTable.ext.order['dom-text'] = function(settings, col) {
        return this.api()
            .column(col, { order: 'index' })
            .nodes()
            .map(function(td) {
                return $('input', td).val();
            });
    };
    $("#databarang").dataTable({
        select: {
            style: 'single'  
        },
        "order": [[ 6, "desc" ], [ 1, "asc" ]],
        // paging: false,
        lengthMenu: [[15, 30], [15, 30]],
        // ordering: false
        columnDefs: [
            {
                targets: [0, 1, 2, 3, 4, 5, 7, 8],
                orderable: false
            },
            {
                targets: 6,
                orderDataType: 'dom-text'
            }
        ]
    });
    $(document).on('change input', '#databarang [data-field]:not([type="hidden"])', function() {
        const idx   = $(this).closest('tr').data('index');
        const field = $(this).data('field');
        if (idx === undefined || allBarangData[idx] === undefined) return;
        allBarangData[idx][field] = $(this).val();
    });
    $(document).on("keyup", ".angka", function() {
        let val = $(this).val();
        let index  = $(this).data('index');
        let stok  = $(this).data('stok');
        val = val.replace(/,(?=.*,)/g, '');
        $(this).val(val);
        if (val.endsWith(',')) return;
        if (/,\d*0$/.test(val)) return;
        let raw = clearFormatAngka(val);
        const selisih = raw - stok;
        $('#selisih'+index).html(formatAngka(selisih, 3));
        $(this).val(formatAngka(raw, 3));
    });
    $(document).on("click", "#set", function() {
        let index  = $(this).data('index');
        let stok  = $(this).data('stok');
        $('#aktual'+index).val(formatAngka(stok, 3));
        $('#selisih'+index).html(0);
    });
    $(document).on("click", "#null", function() {
        let index  = $(this).data('index');
        $('#aktual'+index).val('');
        $('#selisih'+index).html('');
    });
    $("#reloadDepo").click(function() {
        const idopname = '<?= !empty($opname) ? $id : '' ?>';
        const depoVal = $('#seldepo').val();
        encrypt(depoVal).then(async enc => {
            let url = '<?= base_url('farmasilogistik/form_opname_farmasi') ?>?depo=' + encodeURIComponent(enc);
            if (idopname !== '') {
                const encId = await encrypt(idopname);
                url += '&id=' + encodeURIComponent(encId);
            }
            window.location.href = url;
        });
    });
    $('#formOpname').validate({
        onkeyup:false,
        submitHandler: function(form) {
            var $this = $('button#save');
            if ($this.prop('disabled')) return false;
            const depo = '<?= $depo['id'] ?>';
            const deposelect = $('#seldepo').val();
            if (depo !== deposelect) {
                toastr.warning('Depo tidak sesuai.');
                return false;
            }
            $('#databarang tbody tr').each(function() {
                const idx = $(this).data('index');
                if (idx === undefined) return;
                $(this).find('[data-field]:not([type="hidden"])').each(function() {
                    allBarangData[idx][$(this).data('field')] = $(this).val();
                });
            });
            const filteredData = allBarangData.filter(item => {
                const val = String(item.jumlah_aktual ?? '').trim();
                return val !== '';
            });
            if (filteredData.length === 0) {
                toastr.warning('Belum ada stok fisik yang diisi.');
                return false;
            }
            const payload = {
                id_opname       : $('input[name="id_opname"]').val() ?? null,
                tanggal_opname  : $('input[name="tanggal_opname"]').val(),
                keterangan      : $('#keterangan').val(),
                depo            : $('#seldepo').val(),
                items           : filteredData
            };
            $this.prop('disabled', true);
            loading_start();
            fetch('<?= base_url('farmasilogistik/simpan_opname_farmasi') ?>', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify(payload)
            })
            .then(async response => {
                const data = await response.json();
                if (!response.ok) {
                    throw data;
                }
                return data;
            })
            .then(response => {
                toastr.success(response.message);
                window.location.href = '<?= base_url('farmasilogistik/opname_farmasi') ?>';
            })
            .catch(error => {
                let msg = error?.error || error?.message || "Gagal Simpan Data";
                toastr.error(msg);
                loading_stop();
                $this.prop('disabled', false);
            });
            return false;
        },
        errorElement: 'span',
        errorPlacement: function (error, element) {
            error.addClass('invalid-feedback');
            element.closest('.form-group').append(error);
        },
        highlight: function (element, errorClass, validClass) {
            $(element).addClass('is-invalid');
        },
        unhighlight: function (element, errorClass, validClass) {
            $(element).removeClass('is-invalid');
        }
    });
    loading_stop();
});
function loading_start() {
    document.getElementById("overlay").style.display = "flex";
}
function loading_stop() {
    document.getElementById("overlay").style.display = "none";
}
</script>

<?= $this->endSection() ?>
