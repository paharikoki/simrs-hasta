<?php
use App\Helpers\BpjsHelper;
use App\Helpers\FarmasiHelper;
use App\Models\Mapp;
use App\Models\Mrajal;
use App\Libraries\Lsimrs;
use App\Libraries\Lapp;
use App\Models\Mranap;

$this->request = \Config\Services::request();
$this->mapp = new Mapp();
$this->mrajal = new Mrajal();
$this->mranap = new Mranap();
$this->simrs = new Lsimrs();
$this->lapp = new Lapp();
$this->db = db_connect();
$this->helper = new BpjsHelper();
?>
<?= $this->extend('tpl/main_popup') ?>
<?= $this->section('content') ?>
<link href="<?= CSS_URL ?>spinner-overlay.css" rel="stylesheet" type="text/css">
<link href="<?= CSS_URL ?>autocomplate-farmasi.css" rel="stylesheet" type="text/css">
<?php include(APPPATH . 'Views/farmasi/transaksi/inc.pasien_bar_ranap.php'); ?>
<section class="content">
    <div id="overlay">
        <div class="w-100 d-flex justify-content-center align-items-center">
            <div class="spinner"></div>
        </div>
    </div>
    <form role="form" name="formAllAlkes" id="formAllAlkes" method="post">
        <input type="hidden" name="idx" value="<?= $idx; ?>" id="idx">
        <input type="hidden" name="idp" value="<?= $idp; ?>" id="idp">
        <input type="hidden" name="norawat" value="<?= $pasien['NORAWAT']; ?>" id="norawat">
        <input type="hidden" name="unit" value="<?= $pasien['IDRUANG']; ?>" id="unit">
        <input type="hidden" name="nott" value="<?= $pasien['NOTT']; ?>" id="nott">
        <input type="hidden" name="jkn" value="<?= $pasien['JKN']; ?>" id="jkn">
        <input type="hidden" name="jenisrawat" value="<?= $jenisrawat; ?>" id="jenisrawat">
        <input type="hidden" name="khash" value="<?= $khash; ?>" id="khash">
        <input type="hidden" name="txtID" value="<?= $idalkes ?>" id="txtID">
        <input type="hidden" name="iddepo" value="<?= $depo['id'] ?>" id="iddepo">
        <div class="card card-outline card-info">
            <div class="card-header">
                <h3 class="card-title">Tulis BMHP / ALKES</h3>
                <div class="card-tools">
                    <a href="<?= base_url('farmasilogistik/form_pengajuan_barang'); ?>?unit=<?= enc_dec(1, $depo['id']) ?>" target="_blank" class="btn btn-warning btn-sm"><i class="fa fa-plus"></i> Minta Barang ke Gudang</a>
                    <button id="save" type="submit" class="btn btn-sm btn-primary" name="save" value="save" <?= empty($dtObat) ? 'disabled' : '' ?>> <i class="fas fa-save"></i> Simpan</button>
                    <button type="button" class="btn btn-tool btn-xs" data-card-widget="maximize">
                        <i class="fas fa-expand"></i>
                    </button>
                    <button type="button" class="btn btn-tool btn-xs" data-card-widget="collapse" title="Collapse">
                        <i class="fas fa-minus"></i>
                    </button>
                </div>
            </div>
            <div class="card-body" id="cardObat">
                <!-- Obat  -->
                <table class="table table-bordered">
                    <tr>
                        <td width="20%">Depo</td>
                        <td><?= $depo['nama'] ?></td>
                    </tr>
                    <tr>
                        <td width="20%">Tanggal Penjualan</td>
                        <td><?=text_datetime('txttgl', date('d-m-Y H:i'), '20', 'required waktu-format', '[Tanggal Resep]')?></td>
                    </tr>
                    <tr style="font-weight:bold; font-size: 20px">
                        <td width="20%">Total</td>
                        <?= hidden_('totalAll', 0) ?>
                        <td id="totalView"></td>
                    </tr>
                </table>
                <table class="table table-bordered">
                    <td colspan="6">
                        Pemberian Bmhp / Alkes <button class="btn btn-primary btn-sm" type="button"
                            id="addRow">Add</button>
                        <?= FarmasiHelper::btnTemplateResep(
                            text: 'Template Tindakan',
                            target: ['type' => 2, 'depo' => (int) $depo['id'], 'callback' => 'applyTemplateAlkesToForm']
                        ); ?>
                    </td>
                    <tr>
                        <td width="5%"></td>
                        <td width="40%">Nama Bmhp / Alkes</td>
                        <td width="15%">Jumlah</td>
                        <td width="25%">Keterangan</td>
                        <td width="15%">Sub Total</td>
                        <td width="5%">Aksi</td>
                    </tr>
                    <tbody id="medicineTable">
                        <?php if (!empty($alkes)) {
                            $rowCount = 1;
                            foreach ($alkes as $dtalkes) {
                                $rowCountIndex = $rowCount - 1;
                                $hargaObat = $pasien['JKN'] == 0 ? ($detailalkes[$rowCountIndex]['HARGA_JUAL'] ?? 0) : ($detailalkes[$rowCountIndex]['HARGA_JUAL_BPJS'] ?? 0);
                                $stockSafe = $dtalkes['JUMLAH_AWAL'] > ($detailalkes[$rowCountIndex]['STOK'] ?? 0) ? false : 
                                    (($detailalkes[$rowCountIndex]['STOK'] ?? 0) == 0 ? false : true); ?>
                                <tr class="items-obat">
                                    <td class="row-number"><?= $rowCount; ?>. <input type="hidden" name="idalkes_detail[]" value="<?= ($dtalkes['ID'] ?? '') ?>"></td>
                                    <td>
                                        <input type="text" id="obat_label<?= $rowCount ?>" class="autocomplete-obat form-control form-control-sm required" placeholder="Nama Barang"
                                            name="nama_obat[]" data-id="<?= $rowCount ?>" value="<?= $detailalkes[$rowCountIndex]['BARANG_PROD'] ?? $dtalkes['NAMA_OBAT'] ?>">
                                        <input type="hidden" id="obat_value<?= $rowCount ?>" name="obat_id[]" value="<?= $dtalkes['KODE_OBAT'] ?>">
                                        <input type="hidden" id="obat_nama<?= $rowCount ?>" name="obat_nama[]" value="<?= $detailalkes[$rowCountIndex]['BARANG_PROD'] ?? $dtalkes['NAMA_OBAT'] ?>">
                                        <input type="hidden" id="obat_stock<?= $rowCount ?>" name="obat_stock[]" value="<?= $detailalkes[$rowCountIndex]['STOK'] ?? 0 ?>">
                                        <input type="hidden" id="obat_harga<?= $rowCount ?>" name="obat_harga[]" value="<?= $hargaObat ?>">
                                        Stock : <span id="stock_obat<?= $rowCount ?>"><?= $this->helper->formatAngka($detailalkes[$rowCountIndex]['STOK'] ?? 0, 3) ?></span><br>
                                        Harga : <span id="harga_obat<?= $rowCount ?>"><?= $this->helper->formatAngka($hargaObat) ?></span><br>
                                        Komposisi : <span id="komposisi_obat<?= $rowCount ?>"><?= $detailalkes[$rowCountIndex]['KOMPOSISI'] ?? '' ?></span>
                                    </td>
                                    <td><input type="text" class="form-control form-control-sm required jml" id="jml<?= $rowCount ?>" name="jml[]" placeholder="Jumlah"
                                        value="<?= $this->helper->formatAngka($dtalkes['JUMLAH_AWAL']) ?>" data-id="<?= $rowCount ?>" <?= (!$stockSafe) ? 'style="background-color: red;"' : '' ?>></td>
                                    <td><input type="text" class="form-control form-control-sm" name="keterangan[]" placeholder="Keterangan" value="<?= $dtalkes['KETERANGAN'] ?>"></td>
                                    <td><input type="text" class="form-control form-control-sm" id="sub_total_obat<?= $rowCount?>" name="sub_total_obat[]" 
                                         placeholder="Sub Total" value="<?= $this->helper->formatAngka((float)$hargaObat * (float)$dtalkes['JUMLAH']) ?>" readonly></td>
                                    <td class="text-center">
                                        <button class="btn btn-danger btn-sm remove-obat-row" type="button"><i class="fa fa-times"></i></button>
                                    </td>
                                </tr>
                                <?php $rowCount++;
                            }
                        } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </form>
</section>
<?= hidden_('allalkes', '0') ?>
<script src="<?= JS_URL ?>helper.farmasi.js"></script>
<?php include(APPPATH . 'Views/farmasi/transaksi/datatables/penjualanalkes_ranap.php'); ?>
<?= $this->endSection() ?>

<?= $this->section('add_script') ?>
<?= $js_notif ?>
<script type="text/javascript" src="<?= PLUGIN_URL ?>sweetalert2/sweetalert2.all.min.js"></script>
<link href="<?=PLUGIN_URL?>jquery-ui/jquery-ui-timepicker-addon.min.css" rel="stylesheet" type="text/css">
<script src="<?=PLUGIN_URL?>jquery-ui/jquery-ui-timepicker-addon.min.js"></script>
<script type="text/javascript">
$(document).ready(function() {
    initTimepicker();
    initDatepicker();
    initObatAutocomplete(
        '.autocomplete-obat', 
        "<?= base_url('farmasilogistik/autocomplete_bmhp'); ?>", 
        $('#iddepo').val(), 
        0, 
        $('#jkn').val()
    );
    initValidateForm({
        formSelector: '#formAllAlkes',
        submitUrl: '<?= base_url('farmasilogistik/simpan_alkes') ?>',
        redirectAction: 'reload',
        stripParams: ['khash'],
        btnSelector: 'button#save',
        arrayFields: ['obat_id', 'obat_nama', 'jml', 'keterangan'],
        jsonFieldName: 'detail_obat'
    });
    totalAll();

    $(document).on("keyup", ".jml", function() {
        let val = $(this).val();
        let id  = $(this).data('id');
        val = val.replace(/,(?=.*,)/g, '');
        $(this).val(val);
        if (val.endsWith(',')) return;
        if (/,\d*0$/.test(val)) return;
        let raw = clearFormatAngka(val);
        $(this).val(formatAngka(raw, 3));
        updateJumlahObat(id);
    });
    let rowCount = $('.items-obat').length ?? 0;
    refreshObatRows();
    $("#addRow").click(function() {
        rowCount++;
        let newRow = `
            <tr class="items-obat">
                <td class="row-number">${rowCount}. <input type="hidden" name="idalkes_detail[]" value=""></td>
                <td>
                    <input type="text" id="obat_label${rowCount}" class="autocomplete-obat form-control form-control-sm required" name="nama_obat[]" placeholder="Nama Barang" data-id="${rowCount}">
                    <input type="hidden" id="obat_value${rowCount}" name="obat_id[]">
                    <input type="hidden" id="obat_nama${rowCount}" name="obat_nama[]">
                    <input type="hidden" id="obat_stock${rowCount}" name="obat_stock[]">
                    <input type="hidden" id="obat_harga${rowCount}" name="obat_harga[]">
                    Stock : <span id="stock_obat${rowCount}"></span><br>
                    Harga : <span id="harga_obat${rowCount}"></span><br>
                    Komposisi : <span id="komposisi_obat${rowCount}"></span>
                </td>
                <td><input type="text" style="background-color: red;" class="form-control form-control-sm required jml" id="jml${rowCount}" data-id="${rowCount}" name="jml[]" placeholder="Jumlah"></td>
                <td><input type="text" class="form-control form-control-sm" name="keterangan[]" placeholder="Keterangan"></td>
                <td><input type="text" class="form-control form-control-sm" id="sub_total_obat${rowCount}" name="sub_total_obat[]" placeholder="Sub Total" readonly></td>
                <td class="text-center">
                    <button class="btn btn-danger btn-sm remove-obat-row" type="button"><i class="fa fa-times"></i></button>
                </td>
            </tr>`;
        $("#medicineTable").append(newRow);
        refreshObatRows();
    });
    $(document).on('click', '.remove-obat-row', function() {
        $(this).closest('.items-obat').remove();
        refreshObatRows();
        actionFinishButton();
        totalAll();
    });
});
function refreshObatRows() {
    let rowCount = $('.items-obat').length;
    $('.items-obat').each(function(index) {
        const id = index + 1;
        const row = $(this);
        row.find('.row-number').contents().first()[0].textContent = id + '. ';
        row.find('input[name="nama_obat[]"]').attr('id', 'obat_label' + id).attr('data-id', id).data('id', id);
        row.find('input[name="obat_id[]"]').attr('id', 'obat_value' + id);
        row.find('input[name="obat_nama[]"]').attr('id', 'obat_nama' + id);
        row.find('input[name="obat_stock[]"]').attr('id', 'obat_stock' + id);
        row.find('input[name="obat_harga[]"]').attr('id', 'obat_harga' + id);
        row.find('span[id^="stock_obat"]').attr('id', 'stock_obat' + id);
        row.find('span[id^="harga_obat"]').attr('id', 'harga_obat' + id);
        row.find('span[id^="komposisi_obat"]').attr('id', 'komposisi_obat' + id);
        row.find('input[name="jml[]"]').attr('id', 'jml' + id).attr('data-id', id).data('id', id);
        row.find('input[name="sub_total_obat[]"]').attr('id', 'sub_total_obat' + id);
    });
}
function setObatData(id, item, type) {
    $(`#obat_value${id}`).val(item.value);
    $(`#obat_label${id}`).val(item.label);
    $(`#obat_nama${id}`).val(item.label ?? item.obat);
    $(`#obat_stock${id}`).val(item.stock);
    $(`#obat_harga${id}`).val(item.harga);
    $(`#stock_obat${id}`).text(formatAngka(item.stock, 3));
    $(`#harga_obat${id}`).text(formatAngka(item.harga));
    $(`#komposisi_obat${id}`).text(item.komposisi ?? '');
    updateJumlahObat(id);
}
function updateJumlahObat(dataId) {
    const stok = document.querySelector(`#obat_stock${dataId}`);
    const jmlInput = document.querySelector(`#jml${dataId}`);
    const jml = clearFormatAngka(jmlInput?.value);
    const harga = document.querySelector(`#obat_harga${dataId}`)?.value ?? 0;
    const subTotal = jml * harga;
    document.querySelector(`#sub_total_obat${dataId}`).value = formatAngka(subTotal);
    if(jml > stok.value || jml <= 0) jmlInput.style.backgroundColor = "red";
    else jmlInput.style.backgroundColor = "";
    actionFinishButton();
    totalAll();
}
function totalAll() {
    const obat = sumInputs('input[name="sub_total_obat[]"]');
    const total = obat;
    $(`#totalAll`).val(total);
    $(`#totalView`).text(formatAngka(total));
}
function actionFinishButton() {
    let disable = false;
    $('input[name="jml[]"]').each(function () {
        const stock = parseFloat($(this).closest('tr').find('[id^="obat_stock"]').val() ?? 0);
        const jml = clearFormatAngka(this.value);
        if (jml > stock || jml <= 0) {
            disable = true;
            return false; // break loop
        }
    });
    $('#save').prop('disabled', disable);
}
function loading_start() {
    document.getElementById("overlay").style.display = "flex";
}
function loading_stop() {
    document.getElementById("overlay").style.display = "none";
}
</script>
<?= $this->endSection() ?>
