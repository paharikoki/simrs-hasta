<?php

use App\Helpers\BpjsHelper;
use App\Libraries\Lsimrs;

$helper = new BpjsHelper();
$lib = new Lsimrs();
?>
<?= $this->extend('tpl/main_popup') ?>
<?= $this->section('content') ?>
<link href="<?= CSS_URL ?>spinner-overlay.css" rel="stylesheet" type="text/css">
<link href="<?= CSS_URL ?>autocomplate-farmasi.css" rel="stylesheet" type="text/css">
<section class="content">
    <div id="overlay">
        <div class="w-100 d-flex justify-content-center align-items-center">
            <div class="spinner"></div>
        </div>
    </div>
    <div class="card card-outline card-info">
        <div class="card-header">
            <h3 class="card-title"><i class="fa fa-info-circle"></i> Detail Hutang Obat</h3>
            <div class="card-tools">
                <?= btn_custom_small('btnclose', 'Tutup', 'btn-primary', '<i class="fa fa-times"></i>') ?>
            </div>
        </div>
        <div class="card-body">
            <form role="form" name="formHutang" id="formHutang" method="post">
                <div class="row mb-3">
                    <div class="col-md-6">
                        <table class="table table-sm table-borderless">
                            <tr>
                                <td>No Transaksi</td>
                                <td>:</td>
                                <td><?= $history == '1' ? $penjualan[0]['KODE_TRX'] : $penjualan[0]['NOTRX_PENJUALAN'] ?></td>
                            </tr>
                            <tr>
                                <td>Nama Pasien</td>
                                <td>:</td>
                                <td><?= $penjualan[0]['NAMA'] ?></td>
                            </tr>
                        </table>
                    </div>
                    <div class="col-md-6">
                        <table class="table table-sm table-borderless">
                            <tr>
                                <td>NO RM</td>
                                <td>:</td>
                                <td><?= $penjualan[0]['NOMR'] ?></td>
                            </tr>
                            <tr>
                                <td>Cara Bayar</td>
                                <td>:</td>
                                <td><?= $penjualan[0]['CARABAYAR'] ?></td>
                            </tr>
                            <?php if ($history == '1') { ?>
                                <tr>
                                    <td>Di Proses Oleh</td>
                                    <td>:</td>
                                    <td><?= $lib->get_nama_karyawan($penjualan[0]['CREATED_BY']) ?></td>
                                </tr>
                            <?php } ?>
                            <?php
                            $statusHutang = $history == '0' ? 'PROSES' : strtoupper($penjualan[0]['STATUS'] ?? 'final');
                            $statusClass = $statusHutang === 'BATAL' ? 'danger' : ($history == '0' ? 'warning' : 'success');
                            ?>
                            <tr>
                                <td><strong>Status</strong></td>
                                <td>:</td>
                                <td><span class="badge badge-<?= $statusClass ?>"><?= $statusHutang ?></span></td>
                            </tr>
                            <?php if ($history == '1' && ($penjualan[0]['STATUS'] ?? '') === 'batal') { ?>
                                <tr>
                                    <td>Alasan Batal</td>
                                    <td>:</td>
                                    <td><?= esc($penjualan[0]['ALASAN_BATAL'] ?? '') ?></td>
                                </tr>
                            <?php } ?>
                        </table>
                    </div>
                </div>
                <?= hidden_('id', $penjualan[0]['ID']) ?>
                <?= hidden_('jkn', $penjualan[0]['JKN'] ?? $penjualan[0]['JKN_RANAP'] ?? '0') ?>
                <?= hidden_('depo', $penjualan[0]['IDDEPO'] ?? '0') ?>
                <div class="text-right">
                    <?php if ($history == '0') { ?>
                        <button id="save" type="submit" name="save" value="save" class="btn btn-xs btn-primary"> <i class="fa fa-save"></i> Submit Hutang </button>
                    <?php } ?>
                </div>
                <table class="table table-bordered mt-3">
                    <tr>
                        <td colspan="5">Data Obat</td>
                    </tr>
                    <tr>
                        <th>Kode Obat</th>
                        <th>Nama Obat</th>
                        <?= $history == '1' ? '<th>No Batch</th> <th>Expired</th>' : '' ?>
                        <th>Jumlah Hutang</th>
                        <?= $history == '1' ? '' : '<th>Jumlah Diberikan</th>' ?>
                    </tr>
                    <tbody>
                        <?php
                        $index = 0;
                        $racikke = 1;
                        $jRacik = 0;
                        foreach ($hutang as $row) {
                            $mulaiRacik = false;
                            if ($row['RACIKKE'] != '0' && $row['RACIKKE'] == $racikke) {
                                $mulaiRacik = true;
                                $racikke++;
                                $jRacik = 0;
                            }
                            $jRacik = $row['ISRACIK'] == '1' ? $jRacik + 1 : $jRacik;
                            if ($mulaiRacik) {
                                $bayar = $history == '1'
                                    ? ''
                                    : "<td><select class='form-control form-control-sm' name='hutang_racik[]' id='hutang_racik" . $row['RACIKKE'] . "' data-id='" . $row['RACIKKE'] . "'>
                                        <option value='0' selected>Tidak</option>
                                        <option value='1'>Ya</option>
                                    </select></td>"
                        ?>
                                <tr>
                                    <td colspan="<?= $history == '1' ? '4' : '2' ?>">RACIKAN (<?= $row['BENTUK_RACIK'] ?>)</td>
                                    <td><?= $row['JUMLAH_RACIK'] ?></td>
                                    <?= $bayar ?>
                                </tr>
                            <?php } ?>
                            <tr>
                                <?= hidden_('idbill[]', $row['ID']) ?>
                                <?php if ($history == '0') { ?>
                                    <td>
                                        <span id="kode_obat_display_<?= $index ?>"><?= $row['KODEOBAT'] ?></span>
                                        <input type="hidden" name="kode_obat[]" id="kode_obat_<?= $index ?>" value="<?= $row['KODE_OBAT'] ?>">
                                    </td>
                                    <td>
                                        <input type="text" class="form-control form-control-sm autocomplete-obat" id="nama_obat_<?= $index ?>" name="nama_obat[]" value="<?= $row['NAMA_OBAT'] ?>" data-id="<?= $index ?>" placeholder="Cari obat pengganti...">
                                    </td>
                                <?php } else { ?>
                                    <td><?= $row['KODEOBAT'] ?></td>
                                    <td><?= $row['NAMA_OBAT'] ?></td>
                                <?php } ?>
                                <?php if ($history == '1') { ?>
                                    <td><?= implode(', ', $batch[$index] ?? []) ?></td>
                                    <td><?= implode(', ', $expired[$index] ?? []) ?></td>
                                <?php } ?>
                                <td><?= $helper->formatAngka($row['JUMLAH_HUTANG'], 3) ?></td>
                                <?php if ($history == '0') { ?>
                                    <td>
                                        <input type="text" class="form-control form-control-sm jumlah-verif" data-jml="<?= $row['JUMLAH_HUTANG'] ?>" data-racikId="<?= $row['RACIKKE'] ?>" data-id="<?= $row['RACIKKE'] . '-' . $jRacik ?>" id="jumlah_verif<?= $row['RACIKKE'] . '-' . $jRacik ?>"
                                            name="jumlah_verif[]" value="<?= $row['ISRACIK'] == '1' ? 0 : $helper->formatAngka($row['JUMLAH_HUTANG'], 3) ?>" <?= $row['ISRACIK'] == '1' ? 'readonly' : '' ?>>
                                    </td>
                                <?php } ?>
                            </tr>
                        <?php $index++;
                        } ?>
                    </tbody>
                </table>
            </form>
        </div>
    </div>
</section>
<?= $this->endSection() ?>

<?= $this->section('add_script') ?>
<script type="text/javascript" src="<?= PLUGIN_URL ?>sweetalert2/sweetalert2.all.min.js"></script>
<script src="<?= JS_URL ?>helper.farmasi.js"></script>
<script type="text/javascript">
    $(document).ready(function() {
        initValidateForm({
            formSelector: '#formHutang',
            submitUrl: '<?= base_url('farmasilogistik/penjualanhutangobat_save') ?>',
            redirectAction: 'popup',
            btnSelector: '#save',
            confirmType: 'swal',
            confirmTitle: 'Submit Hutang',
            confirmMessage: 'Data hutang akan diproses. Lanjutkan?',
        });
        initObatAutocomplete(
            '.autocomplete-obat',
            '<?= base_url('farmasilogistik/autocomplete_obat') ?>',
            () => $('#depo').val(),
            0,
            () => $('#jkn').val(),
            'obat'
        );
        $('#btnclose').on('click', function() {
            window.close();
        });
        $(document).on("keyup", ".jumlah-verif", function() {
            let maxQty = parseInt($(this).data("jml"));
            let val = $(this).val();
            val = val.replace(/,(?=.*,)/g, '');
            $(this).val(val);
            if (val.endsWith(',')) return;
            if (/,\d*0$/.test(val)) return;
            let enteredQty = clearFormatAngka(val);
            $(this).val(formatAngka(enteredQty, 3));
            if (enteredQty > maxQty) {
                $(this).addClass("is-invalid");
                $(this).val('');
            } else if (enteredQty < 0) {
                $(this).addClass("is-invalid");
                $(this).val(0);
            } else {
                $(this).removeClass("is-invalid");
            }
        });
        $(document).on('change', '[id^="hutang_racik"]', function() {
            let id = $(this).data('id');
            let val = $(this).val();
            hutangracikid(id, val);
        });
    });

    function loading_start() {
        document.getElementById("overlay").style.display = "flex";
    }

    function loading_stop() {
        document.getElementById("overlay").style.display = "none";
    }

    function hutangracikid(dataId, bayar) {
        $(`[data-racikId^="${dataId}"]`).each(function() {
            let id = $(this).data('id');
            if (bayar == '1') updateJumlah(id);
            else $(this).val(0);
        });
    }

    function updateJumlah(dataId) {
        let jumlahverifracik = document.querySelector(`#jumlah_verif${dataId}`);
        let hutang = jumlahverifracik.dataset.jml;
        jumlahverifracik.value = formatAngka(hutang, 3);
    }

    function setObatData(id, item, type) {
        $(`#kode_obat_${id}`).val(item.value);
        $(`#nama_obat_${id}`).val(item.label);
        $(`#kode_obat_display_${id}`).text(item.kode);
    }
</script>
<?= $this->endSection() ?>