<?= $this->extend('tpl/main') ?>
<?= $this->section('content') ?>
<?php

use App\Helpers\BpjsHelper;

$helper = new BpjsHelper;
?>
<section class="content">
    <form role="form" name="formRetur" id="formRetur" method="post">
        <?php if (isset($faktur)): ?>
            <input type="hidden" name="id_terima" value="<?= $faktur['ID']; ?>">
            <input type="hidden" name="depo" value="<?= $faktur['IDDEPO']; ?>">
            <input type="hidden" name="kode" value="<?= $faktur['KODE']; ?>">
        <?php endif; ?>
        <div class="card card-outline card-info">
            <div class="card-header">
                <h3 class="card-title">Tulis Resep Obat</h3>
                <div class="card-tools">
                    <button id="save" type="submit" class="btn btn-sm btn-primary" name="save" value="save"><i class="fa fa-save"></i> Submit Retur </button>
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
                            <label>Supplier</label>
                            <input type="text" class="form-control form-control-sm required" value="<?= (isset($faktur)) ? $faktur['SUPPLIER'] : '' ?>" readonly>
                        </div>
                        <div class="my-3">
                            <label>Depo / Gudang</label>
                            <input type="text" class="form-control form-control-sm required" value="<?= (isset($faktur)) ? $faktur['DEPO'] : '' ?>" readonly>
                        </div>
                        <div class="my-3">
                            <label>Keterangan</label>
                            <textarea id="keterangan" class="form-control form-control-sm" placeholder="Keterangan" name="keterangan"><?= (isset($faktur)) ? $faktur['CATATAN'] : '' ?></textarea>
                        </div>

                    </div>
                </div>
                <?= hidden_('detail', '') ?>
                <table class="table table-bordered">
                    <td colspan="8">
                        Obat / Infus
                    </td>
                    <tr>
                        <td></td>
                        <td width="20%">Nama Barang / Obat / Cairan</td>
                        <td>Batch</td>
                        <td>Expired</td>
                        <td>Jumlah Terima</td>
                        <td>Jumlah Retur</td>
                        <td>Harga</td>
                        <td>Sub Total</td>
                    </tr>
                    <tbody id="medicineTable">
                        <?php $rowCount = 1;
                            foreach ($dataBarang as $obat) {
                                $terima = $obat['JUMLAH_TERIMA'] .' ' . $obat['SATUAN_TERIMA']; ?>
                                <tr class="items-obat">
                                    <td><?= $rowCount ?>. <input type="hidden" name="id_detail[]" value="<?= $obat['ID'] ?>"></td>
                                    <td><input type="text" class="form-control form-control-sm" name="barang[]" value="<?= $obat['NAMA_BARANG'] ?>" readonly></td>
                                    <td><input type="text" class="form-control form-control-sm" name="batch[]" value="<?= $obat['NO_BATCH'] ?>" readonly></td>
                                    <td><input type="text" class="form-control form-control-sm" name="expired[]" value="<?= dateformatindo($obat['TGL_EXPIRED'], 71) ?>" readonly></td>
                                    <td><input type="text" class="form-control form-control-sm" value="<?= $terima ?>" readonly></td>
                                    <td><input type="number" class="form-control form-control-sm jml" name="jumlah[]" data-jumlah="<?= $obat['JUMLAH_TERIMA'] ?>" data-detail="<?= $obat['ID'] ?>"></td>
                                    <td><input type="number" class="form-control form-control-sm" name="harga[]" id="harga<?= $rowCount ?>" value="<?= $obat['HARGA'] ?>" readonly></td>
                                    <td><input type="number" class="form-control form-control-sm" id="sub_total<?= $rowCount ?>"  value="<?= $obat['SUB_TOTAL'] ?>" readonly></td>
                                </tr>
                        <?php $rowCount++; } ?>
                    </tbody>
                </table>

            </div>
        </div>
    </form>
</section>
<?= $this->endSection() ?>

<?= $this->section('add_script') ?>
<script type="text/javascript" src="<?= PLUGIN_URL ?>sweetalert2/sweetalert2.all.min.js"></script>
<script>
$(document).ready(function() {
    $(document).on("keyup", ".jml", function() {
        let maxQty = parseInt($(this).data("jumlah"));
        let enteredQty = parseInt($(this).val()) || 0;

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
    $('#formRetur').validate({
        onkeyup:false,
        submitHandler: function(form) {
            var $this = $('button#save');
            $this.button('loading');
            let detail = [];
            $('input[name^="jumlah"]').each(function() {
                const val = parseFloat($(this).val());
                if (!isNaN(val) && val > 0) {
                    const iddetail = $(this).data('detail');
                    if (idDetail !== undefined && idDetail !== null && idDetail !== '') {
                        detail.push(idDetail);
                    }
                }
            });
            $('#detail').val(detail.join('#'));

            if(detail.length == 0) {
                window.location.href = '<?= base_url('farmasilogistik/pengembalianbarang') ?>';
            } else {
                Swal.fire({
                    title: "Apa anda yakin submit retur ini?",
                    showDenyButton: false,
                    showCancelButton: true,
                    confirmButtonText: "Save",
                    denyButtonText: `Don't save`
                }).then((result) => {
                    if (result.isConfirmed) {
                        $.ajax({
                            url: '<?= base_url('farmasilogistik/simpan_pengembalianbarang') ?>',
                            type: 'POST',
                            data: $('form').serializeArray(),
                            dataType: 'json',
                            success:function(response) {
                                toastr.success(response.message);
                                window.location.href = '<?= base_url('farmasilogistik/pengembalianbarang') ?>';
                            },
                            error: function(xhr, status, error) {
                                let msg = xhr.responseJSON?.error || "Gagal Simpan Pengembalian Barang";
                                toastr.error(msg);
                            },
                        });
                    }
                });
            }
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
</script>

<?= $this->endSection() ?>