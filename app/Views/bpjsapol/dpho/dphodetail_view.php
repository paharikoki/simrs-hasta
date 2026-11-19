<?php

use App\Helpers\BpjsHelper;

$helper = new BpjsHelper();
?>
<?= $this->extend('tpl/main_popup') ?>
<?= $this->section('content') ?>
<section class="content">
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Detail DPHO BPJS</h3>
        </div>
        <div class="card-body">
            <form role="form" name="formdpho" id="formdpho" method="post">
                <input type="hidden" name="dpho_id" value="<?= enc_dec(1, $dpho['ID']) ?>">
                <div class="row borders-bottom">
                    <div class="col-xs-2 col-sm-2 col-md-2 col-lg-2">
                        KODE
                    </div>
                    <div class="col-xs-4 col-sm-4 col-md-4 col-lg-4">
                        : <?=$dpho['KODE']?> 
                    </div>
                    <div class="col-xs-2 col-sm-2 col-md-2 col-lg-2">
                        PRB
                    </div>
                    <div class="col-xs-4 col-sm-4 col-md-4 col-lg-4">
                        : <?=$dpho['PRB'] == 1 ? 'True' : 'False'?>
                    </div>
                </div>
                <div class="row borders-bottom">
                    <div class="col-xs-2 col-sm-2 col-md-2 col-lg-2">
                        DPHO
                    </div>
                    <div class="col-xs-4 col-sm-4 col-md-4 col-lg-4">
                        : <?=$dpho['NAMA']?> 
                    </div>
                    <div class="col-xs-2 col-sm-2 col-md-2 col-lg-2">
                        KRONIS
                    </div>
                    <div class="col-xs-4 col-sm-4 col-md-4 col-lg-4">
                        : <?=$dpho['KRONIS'] == 1 ? 'True' : 'False'?>
                    </div>
                </div>
                <div class="row borders-bottom">
                    <div class="col-xs-2 col-sm-2 col-md-2 col-lg-2">
                        HARGA
                    </div>
                    <div class="col-xs-4 col-sm-4 col-md-4 col-lg-4">
                        : <?=$helper->formatAngka($dpho['HARGA'])?> 
                    </div>
                    <div class="col-xs-2 col-sm-2 col-md-2 col-lg-2">
                        KEMOTERAPI
                    </div>
                    <div class="col-xs-4 col-sm-4 col-md-4 col-lg-4">
                        : <?=$dpho['KEMOTERAPI'] == 1 ? 'True' : 'False'?>
                    </div>
                </div>
                <div class="row borders-bottom">
                    <div class="col-xs-2 col-sm-2 col-md-2 col-lg-2">
                        RESTRIKSI
                    </div>
                    <div class="col-xs-4 col-sm-4 col-md-4 col-lg-4">
                        : <?=$dpho['RESTRIKSI']?> 
                    </div>
                    <div class="col-xs-2 col-sm-2 col-md-2 col-lg-2">
                        GENERIK
                    </div>
                    <div class="col-xs-4 col-sm-4 col-md-4 col-lg-4">
                        : <?=$dpho['GENERIK']?> 
                    </div>
                </div>
                <div class="row borders-bottom">
                    <div class="col-xs-2 col-sm-2 col-md-2 col-lg-2">
                        SEDIA
                    </div>
                    <div class="col-xs-4 col-sm-4 col-md-4 col-lg-4">
                        : <?=$helper->formatAngka($dpho['SEDIA'], 3)?>
                    </div>
                    <div class="col-xs-2 col-sm-2 col-md-2 col-lg-2">
                        STOK
                    </div>
                    <div class="col-xs-4 col-sm-4 col-md-4 col-lg-4">
                        : <?=$helper->formatAngka($dpho['STOK'], 3)?>
                    </div>
                </div>
                <div class="col-lg-12 col-md-12 mt-4 mb-4">
                    <table class="table table-bordered">
                        <td colspan="3">
                            OBAT SIMRS <button class="btn btn-primary btn-sm" type="button"
                                id="addRow">Add</button>
                        </td>
                        <tr>
                            <td width="5%"></td>
                            <td width="85%">Kode Obat</td>
                            <td width="10%">Aksi</td>
                        </tr>
                        <tbody id="obatTable">
                            <?php if (empty($idobat)) { ?>
                                <tr class="items-obat">
                                    <td class="row-number">1.</td>
                                    <td>
                                        <?= $helper->text_('kode_obat[]', '', '30', 'required', 'Kode Obat') ?>
                                    </td>
                                    <td>
                                        <button class="btn btn-danger btn-sm remove-obat-row" type="button"><i class="fa fa-times"></i></button>
                                    </td>
                                </tr>
                            <?php } else {
                                $rowCount = 1;
                                foreach ($idobat as $index => $obat) { ?>
                                    <tr class="items-obat">
                                        <td class="row-number"><?= $rowCount ?>.</td>
                                        <td>
                                            <?= $helper->text_('kode_obat[]', esc($obat), '30', 'required', 'Kode Obat') ?>
                                        </td>
                                        <td>
                                            <button class="btn btn-danger btn-sm remove-obat-row" type="button"><i class="fa fa-times"></i></button>
                                        </td>
                                    </tr>
                                    <?php $rowCount++;
                                }
                            } ?>
                        </tbody>
                    </table>
                </div>
                <button id="save" type="submit" class="btn btn-sm btn-primary" name="save" value="save"><i class="fa fa-save"></i> Update </button>
            </form>
        </div>
    </div>
</section>
<?= $this->endSection() ?>

<?= $this->section('add_script') ?>
<script src="<?= JS_URL ?>helper.farmasi.js"></script>
<script type="text/javascript">
let rowCount = 0;
$(document).ready(function() {
    rowCount = $('.items-obat').length;
    refreshObatRows();

    $("#addRow").click(function() {
        rowCount++;
        let newRow = `
            <tr class="items-obat">
                <td class="row-number">${rowCount}.</td>
                <td>
                    <input type="text" name="kode_obat[]" class="form-control form-control-sm required" maxlength="30" placeholder="Kode Obat">
                </td>
                <td>
                    <button class="btn btn-danger btn-sm remove-obat-row" type="button"><i class="fa fa-times"></i></button>
                </td>
            </tr>
        `;
        $("#obatTable").append(newRow);
        refreshObatRows();
    });

    $(document).on('click', '.remove-obat-row', function() {
        if ($('.items-obat').length <= 1) {
            alert("Minimal 1 baris");
            return;
        }
        $(this).closest('tr').remove();
        refreshObatRows();
    });

    $('#formdpho').validate({
        onkeyup:false,
        submitHandler: function(form) {
            var $this = $('button#save');
            if ($this.prop('disabled')) return false;
            $this.prop('disabled', true);
            postFetch('<?= base_url('bpjsapol/update_dpho') ?>', new FormData(form))
            .then(response => {
                toastr.success(response.message);
                window.opener.location.reload(true);
                window.close();
            })
            .catch(error => {
                let msg = error?.error || error?.message || "Gagal Simpan Data";
                toastr.error(msg);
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
});
function refreshObatRows() {
    rowCount = $('.items-obat').length;
    $('.items-obat').each(function(index) {
        $(this).find('.row-number').text((index + 1) + '.');
    });
    $('.remove-obat-row').prop('disabled', rowCount <= 1);
}
</script>
<?= $this->endSection() ?>
