<?php
use App\Helpers\BpjsHelper;
use App\Models\Mapp;
use App\Models\Mrajal;
use App\Libraries\Lsimrs;
use App\Libraries\Lapp;

$this->request = \Config\Services::request();
$this->mapp = new Mapp();
$this->mrajal = new Mrajal();
$this->simrs = new Lsimrs();
$this->lapp = new Lapp();
$this->helper = new BpjsHelper();
?>
<?= $this->extend('tpl/main') ?>
<?= $this->section('content') ?>
<?php include(APPPATH . 'Views/farmasi/transaksi/inc.pasien_bar_rajal.php'); ?>
<section class="content">
    <form id="formAllObat">
        <input type="hidden" name="id_daftar" value="<?= $id_daftar; ?>" id="idxdaftar">
        <input type="hidden" name="id_pasien" value="<?= $id_pasien; ?>" id="idxpasien">
        <input type="hidden" name="khash" value="<?= $khash; ?>" id="khash">
        <input type="hidden" name="txtDepo" value="<?= $depo['id']; ?>" id="txtDepo">
        <input type="hidden" name="statusID" id="statusId">
        <input type="hidden" name="jkn" value="<?= $pasien[0]['JKN']; ?>" id="jkn">
        <input type="hidden" name="jenisRawat" value="<?= $jenisRawat; ?>" id="jenisRawat">
        <div class="card card-outline card-info">
            <div class="card-header">
                <h3 class="card-title">Tulis Resep Obat</h3>
                <div class="card-tools">
                    <button class="btn btn-primary" type="button" id="submitForm">Simpan</button>
                    <button class="btn btn-warning" type="button" id="finishForm">Finish</button>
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
                        <td width="20%">Tanggal Resep</td>
                        <td><?=text_datetime('txttgl', ($tglResep ?? datenow()), '20', 'required', '[Tanggal Resep]')?></td>
                    </tr>
                    <?= hidden_('iter', $iter); ?>
                    <?php if($iter != '0') {
                        $plusDay = 0;
                        for($i=1; $i <= $iter; $i++) { 
                            $plusDay += 30;
                            $tglIter = date("Y-m-d H:i:s", strtotime(datenow() . " +".$plusDay." days")); ?>
                            <tr>
                                <td width="20%">Tanggal Iterasi <?= $i ?></td>
                                <td>
                                    <div class="input-group ">
                                        <input type="text" name="txttgl_iter[]" id="txttgl_iter<?= $i ?>"  class="form-control form-control-sm required" value="<?= $tglIter ?>" placeholder="dd-mm-yyyy HH:ii" data-toggle="tooltip" data-placement="top" title="[Tanggal Iterasi]"/>
                                        <label class="input-group-append btn btn-sm btn-light" for="txttgl_iter<?= $i ?>" style="margin-bottom:0px;">
                                            <span class="fa fa-calendar" style="padding-top:2px;"></span>
                                        </label>
                                    </div>
                                </td>
                            </tr>
                    <?php }} ?>
                    <tr style="font-weight:bold; font-size: 20px">
                        <td width="20%">Total</td>
                        <?= hidden_('totalAll', 0) ?>
                        <td id="totalView"></td>
                    </tr>
                </table>
                <?php $dtObat = $dataObat;
                $dtDetailObat = $detailObat ?>
                <table class="table table-bordered">
                    <td colspan="9">
                        Pemberian Obat / Infus <button class="btn btn-primary btn-sm" type="button"
                            id="addRow">Add</button>
                        <button class="btn btn-danger btn-sm" id="removeRow" type="button">Remove</button>
                    </td>
                    <tr>
                        <td width="3%"></td>
                        <td width="32%">Nama Obat / Cairan</td>
                        <td width="5%">Jumlah</td>
                        <td width="10%">Signa 1</td>
                        <td width="10%">Signa 2</td>
                        <td width="10%">Keterangan</td>
                        <td width="10%">Rute</td>
                        <td width="10%">E-tiket</td>
                        <td width="10%">Sub Total</td>
                    </tr>
                    <tbody id="medicineTable">
                        <?php if (!empty($dtObat)) {
                            $rowCount = 1;
                            foreach ($dtObat as $obat) {
                                $rowCountIndex = $rowCount - 1;
                                $signaId = $obat['IDSIGNA'] ?? '';
                                $hargaObat = $pasien[0]['JKN'] == 0 ? ($dtDetailObat[$rowCountIndex]['HARGA_JUAL'] ?? 0) : ($dtDetailObat[$rowCountIndex]['HPP'] ?? 0);
                                $stockSafe = $obat['JUMLAH'] > ($dtDetailObat[$rowCountIndex]['STOK'] ?? 0) ? false : 
                                    (($dtDetailObat[$rowCountIndex]['STOK'] ?? 0) == 0 ? false : true); ?>
                                <tr class="items-obat">
                                    <td><?= $rowCount; ?>. <input type="hidden" name="id_terapis_obat[]"
                                            value="<?= ($dataObatFarmasi[$rowCountIndex]['ID'] ?? '') ?>"></td>
                                    <td>
                                        <input type="text" id="obat_label<?= $rowCount ?>" class="obat form-control form-control-sm required" placeholder="Nama Obat"
                                            name="nama_obat[]" data-id="<?= $rowCount ?>" value="<?= $dtDetailObat[$rowCountIndex]['BARANG_PROD'] ?? $obat['NAMA_OBAT'] ?>">
                                        <input type="hidden" id="obat_value<?= $rowCount ?>" name="obat_id[]" value="<?= $obat['KODE_OBAT'] ?>">
                                        <input type="hidden" id="obat_nama<?= $rowCount ?>" name="obat_nama[]" value="<?= $dtDetailObat[$rowCountIndex]['NAMA_OBAT'] ?? $obat['NAMA_OBAT'] ?>">
                                        <input type="hidden" id="obat_stock<?= $rowCount ?>" name="obat_stock[]" value="<?= $dtDetailObat[$rowCountIndex]['STOK'] ?? 0 ?>">
                                        <input type="hidden" id="obat_harga<?= $rowCount ?>" name="obat_harga[]" value="<?= $hargaObat ?>">
                                        Stock : <span id="stock_obat<?= $rowCount ?>"><?= $this->helper->formatStok($dtDetailObat[$rowCountIndex]['STOK'] ?? 0) ?></span><br>
                                        Harga : <span id="harga_obat<?= $rowCount ?>"><?= $this->helper->formatRupiah($hargaObat) ?></span><br>
                                        Komposisi : <span id="komposisi_obat<?= $rowCount ?>"><?= $dtDetailObat[$rowCountIndex]['KOMPOSISI'] ?? '' ?></span>
                                    </td>
                                    <td><input type="number" class="form-control form-control-sm required" id="jml<?= $rowCount ?>" name="jml[]"
                                        value="<?= $obat['JUMLAH'] ?>" data-id="<?= $rowCount ?>" <?= (!$stockSafe) ? 'style="background-color: red;"' : '' ?>></td>
                                    <td><input type="text" class="form-control form-control-sm required" name="signa[]" value="<?= $obat['SIGNA'] ?>"></td>
                                    <td><input type="text" class="form-control form-control-sm" name="waktu[]"
                                            value="<?= $obat['WAKTU'] ?>"></td>
                                    <td><input type="text" class="form-control form-control-sm" name="keterangan[]"
                                            value="<?= $obat['KETERANGAN'] ?>"></td>
                                    <td>
                                        <select class='form-control form-control-sm' name='rute[]'>
                                            <option value=''>Pilih Rute</option>
                                            <?php foreach ($rutes as $key => $value) : ?>
                                                <option value="<?= $value ?>" <?= ($obat['RUTE'] == $value) ? 'selected' : '' ?>>
                                                    <?= $value ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </td>
                                    <td>
                                        <select class='select2 form-control form-control-sm' name='signa_id[]'>
                                            <option value=''>Pilih Signa</option>
                                            <?php foreach ($signa as $value) : ?>
                                                <option value="<?= $value['ID'] ?>" <?= ($signaId == $value['ID']) ? 'selected' : '' ?>>
                                                    <?= $value['NAMA'] ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </td>
                                    <td><input type="text" class="form-control form-control-sm" id="sub_total_obat<?= $rowCount?>" name="sub_total_obat[]" value="<?= $this->helper->formatRupiah((float)$hargaObat * (float)$obat['JUMLAH']) ?>" readonly></td>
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
<?= $this->endSection() ?>

<?= $this->section('add_script') ?>
<?= $js_notif ?>
<script type="text/javascript" src="<?= PLUGIN_URL ?>sweetalert2/sweetalert2.all.min.js"></script>
<link href="<?=PLUGIN_URL?>jquery-ui/jquery-ui-timepicker-addon.min.css" rel="stylesheet" type="text/css">
<script src="<?=PLUGIN_URL?>jquery-ui/jquery-ui-timepicker-addon.min.js"></script>
</script>
<script>
$(document).ready(function() {
    $( "#txttgl, #txttgl_iter1, #txttgl_iter2" ).datetimepicker({
        changeMonth: true,
        changeYear: true,
        yearRange: "-10:+1",
        dateFormat: "yy-mm-dd",
        timeFormat: "HH:mm"
    });
    const autocompleteCache = {};
    function debounce(fn, delay) {
        let timer = null;
        return function (...args) {
            clearTimeout(timer);
            timer = setTimeout(() => fn.apply(this, args), delay);
        };
    }
    function initObatAutocomplete(selector, type = 'obat') {
        $(document).on('focus', selector, function () {
            if ($(this).data('ui-autocomplete')) return;
            $(this).autocomplete({
                minLength: 3,
                delay: 400,
                source: debounce(function (request, response) {
                    const el = $(this.element);
                    const id = el.data('id');
                    const depo = $('#txtDepo').val();
                    const jkn = $('#jkn').val();
                    const key = request.term + depo + type;
                    if (autocompleteCache[key]) {
                        response(autocompleteCache[key]);
                        return;
                    }
                    const params = new URLSearchParams({
                        depo: depo,
                        jkn: jkn,
                        query: request.term
                    });
                    fetch("<?= base_url('farmasilogistik/autocomplete_obat'); ?>?" + params)
                        .then(async res => {
                            if (!res.ok) {
                                const err = await res.json();
                                throw err;
                            }
                            return res.json();
                        })
                        .then(result => {
                            autocompleteCache[key] = result;
                            response(result);
                        })
                        .catch(err => {
                            console.log(err);
                            toastr.error("Gagal mengambil data obat");
                            response([]);
                        });
                }, 500),
                select: function (event, ui) {
                    const el = $(this);
                    const id = el.data('id');
                    const label = ui.item.label.split(' (')[0];
                    setObatData(id, ui.item, label);
                    return false;
                }
            });
        });
    }
    function setObatData(id, item, label) {
        $(`#obat_value${id}`).val(item.value);
        $(`#obat_label${id}`).val(label);
        $(`#obat_nama${id}`).val(item.obat);
        $(`#obat_stock${id}`).val(item.stock);
        $(`#obat_harga${id}`).val(item.harga);
        $(`#stock_obat${id}`).text(item.stock ?? 0);
        $(`#harga_obat${id}`).text(formatRupiah(item.harga ?? 0));
        $(`#komposisi_obat${id}`).text(item.komposisi ?? '');
        updateJumlahObat(id);
    }
    initObatAutocomplete('.obat', 'obat');
    
    let rowCount = $('.items-obat').length ?? 0;
    $("#addRow").click(function() {
        rowCount++;
        let newRow = `
            <tr class="items-obat">
                <td>${rowCount}.</td>
                <td>
                    <input type="text" id="obat_label${rowCount}" class="obat form-control form-control-sm required" name="nama_obat[]" placeholder="Nama Obat" data-id="${rowCount}">
                    <input type="hidden" id="obat_value${rowCount}" name="obat_id[]">
                    <input type="hidden" id="obat_nama${rowCount}" name="obat_nama[]">
                    <input type="hidden" id="obat_stock${rowCount}" name="obat_stock[]">
                    <input type="hidden" id="obat_harga${rowCount}" name="obat_harga[]">
                    Stock : <span id="stock_obat${rowCount}"></span><br>
                    Harga : <span id="harga_obat${rowCount}"></span><br>
                    Komposisi : <span id="komposisi_obat${rowCount}"></span>
                </td>
                <td><input type="number" style="background-color: red;" class="form-control form-control-sm required" id="jml${rowCount}" data-id="${rowCount}" name="jml[]"></td>
                <td><input type="text" class="form-control form-control-sm required" name="signa[]"></td>
                <td><input type="text" class="form-control form-control-sm" name="waktu[]"></td>
                <td><input type="text" class="form-control form-control-sm" name="keterangan[]"></td>
                <td>
                    <select class="form-control form-control-sm" name="rute[]">
                        <option value="">Pilih Rute</option>
                        <?php foreach ($rutes as $key => $value) : ?>
                        <option value="<?= $value ?>">
                            <?= $value ?></option>
                        <?php endforeach; ?>
                    </select>
                </td>
                <td>
                    <select class="form-control form-control-sm" name="signa_id[]">
                        <option value="">Pilih Signa</option>
                        <?php foreach ($signa as $value) : ?>
                        <option value="<?= $value['ID'] ?>">
                            <?= $value['NAMA'] ?></option>
                        <?php endforeach; ?>
                    </select>
                </td>
                <td><input type="text" class="form-control form-control-sm" id="sub_total_obat${rowCount}" name="sub_total_obat[]" readonly></td>
            </tr>`;
        $("#medicineTable").append(newRow);
    });

    $("#removeRow").click(function() {
        if (rowCount > 0) {
            $("#medicineTable tr:last").remove();
            rowCount--;
        } else {
            alert("Tidak ada baris yang dihapus");
        }
    });

    function formatRupiah(angka) {
        return new Intl.NumberFormat('id-ID', {
            minimumFractionDigits: 0,
            maximumFractionDigits: 2
        }).format(angka);
    }
    function updateJumlahObat(dataId) {
        const stok = document.querySelector(`#obat_stock${dataId}`);
        const jmlInput = document.querySelector(`#jml${dataId}`);
        const jml = parseFloat(jmlInput?.value) || 0;
        const harga = document.querySelector(`#obat_harga${dataId}`)?.value ?? 0;
        const subTotal = jml * harga;
        document.querySelector(`#sub_total_obat${dataId}`).value = formatRupiah(subTotal);
        if(jml > stok.value || jml <= 0) jmlInput.style.backgroundColor = "red";
        else jmlInput.style.backgroundColor = "";
        actionFinishButton();
        totalAll();
    }
    function totalAll() {
        const obat = sumInputs('input[name="sub_total_obat[]"]');
        const racik = sumInputs('input[name="sub_total_racikan[]"]');
        const total = obat + racik;
        $(`#totalAll`).val(total);
        $(`#totalView`).text(formatRupiah(total));
    }
    totalAll();
    function sumInputs(selector) {
        let total = 0;
        $(selector).each(function() {
            const value = Number($(this).val().replace(/\./g, '').replace(',', '.')) || 0;
            total += value;
        });
        return total;
    }
    function actionFinishButton() {
        let disable = false;
        $('input[name="jml[]"]').each(function () {
            const stock = parseFloat($(this).closest('tr').find('[id^="obat_stock"]').val() ?? 0);
            const jml = parseFloat(this.value ?? 0);
            if (jml > stock || jml <= 0) {
                disable = true;
                return false; // break loop
            }
        });
        if(disable == false) {
            $('input[name="jml_racik[]"]').each(function () {
                const stock = parseFloat($(this).closest('tr').find('[id^="racik_stock"]').val() ?? 0);
                const jml = parseFloat(this.value ?? 0);
                if (jml > stock || jml <= 0) {
                    disable = true;
                    return false; // break loop
                }
            });
        }
        $('#finishForm').prop('disabled', disable);
    }
    $(document).on('input', 'input[name="jml[]"]', function (e) {
        const dataId = this.dataset.id;
        updateJumlahObat(dataId);
    });

    function validateForm() {
        let isValid = true;
        let firstError = null;
        document.querySelectorAll('#formAllObat .is-invalid')
            .forEach(el => el.classList.remove('is-invalid'));
        document.querySelectorAll('#formAllObat .required').forEach(input => {
            if (input.disabled || input.readOnly || input.offsetParent === null) {
                return;
            }
            const value = input.value.trim();
            if (!value) {
                isValid = false;
                input.classList.add('is-invalid');
                if (!firstError) firstError = input;
                return;
            }
            if (input.classList.contains('autocomplete-obat')) {
                const id = input.dataset.id;
                const hiddenId = document.querySelector(`#id_obat_${id}`);
                if (!hiddenId || !hiddenId.value) {
                    isValid = false;
                    input.classList.add('is-invalid');
                    if (!firstError) firstError = input;
                }
            }
        });
        if (firstError) {
            firstError.focus();
            toastr.error("Masih ada data obat yang belum lengkap");
        }
        return isValid;
    }
    function formToParams(formId) {
        return new URLSearchParams($(formId).serialize());
    }
    async function postFetch(url, params) {
        const res = await fetch(url, {
            method: "POST",
            headers: {
                "Content-Type": "application/x-www-form-urlencoded"
            },
            body: params
        });
        const data = await res.json();
        if (!res.ok) {
            throw data;
        }
        return data;
    }
    async function simpanResep() {
        const params = formToParams("#formAllObat");
        return await postFetch(
            "<?= base_url('farmasilogistik/simpan_resepobatrajal') ?>",
            params
        );
    }
    $("#submitForm").on("click", async function () {
        if (!validateForm()) return;
        try {
            const response = await simpanResep();
            toastr.success(response.message);
            window.location.href = '<?= base_url('farmasilogistik/resepobatrajal'); ?>';
        } catch (err) {
            const msg = err?.error || "Gagal Simpan Resep";
            toastr.error(msg);
        }
    });
    $("#finishForm").on("click", async function () {
        if (!validateForm()) return;
        const id_daftar = $('#idxdaftar').val();
        const id_pasien = $('#idxpasien').val();
        const khash = $('#khash').val();
        const jkn = $('#jkn').val();
        const jenis_rawat = $('#jenisRawat').val();
        const total_all = $('#totalAll').val();
        const confirm = await Swal.fire({
            title: "Apa anda yakin proses resep ini?",
            showCancelButton: true,
            confirmButtonText: "Save"
        });
        if (!confirm.isConfirmed) return;
        try {
            await simpanResep();
            const params = new URLSearchParams({
                id_daftar,
                id_pasien,
                jenis_rawat,
                khash,
                jkn,
                total_all
            });
            const response = await postFetch(
                "<?= base_url('farmasilogistik/update_statusresepobat') ?>",
                params
            );
            toastr.success(response.message);
            window.location.href = '<?= base_url('farmasilogistik/resepobatrajal'); ?>';
        } catch (err) {
            const msg = err?.error || "Gagal Proses Resep";
            toastr.error(msg);
        }
    });
});
</script>
<?= $this->endSection() ?>