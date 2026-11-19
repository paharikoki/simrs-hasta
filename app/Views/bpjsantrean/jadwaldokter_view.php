<?php

use App\Models\Mapp;
use App\Models\Mreg;
use App\Libraries\Lsimrs;
use App\Helpers\BpjsHelper;

$this->request = \Config\Services::request();
$this->mapp = new Mapp();
$this->mreg = new Mreg();
$this->simrs = new Lsimrs();
$this->bpjshelper = new BpjsHelper();
?>
<?= $this->extend('tpl/main') ?>
<?= $this->section('content') ?>
<section class="content">
    <div class="card card-info card-outline">
        <div class="card-body">
            <form role="form" name="form-jadwaldokter" id="form-jadwaldokter" action="" method="get">
                <div class="row">
                    <div class="col-md-2">
                        <div class="form-group">
                            <label>Tgl Awal</label>
                            <?php echo text_date('tanggal', $tanggal ?? date('Y-m-d'), '20', 'required', '') ?>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label>Klinik</label>
                            <?php echo $this->simrs->get_kode_poliklinik($kode_poli, 0) ?>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <br>
                        <button type="submit" class="btn btn-primary btn-lg">Proses</button>
                    </div>
                </div>
            </form>

            <table id="data" class="table table-bordered table-hover">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>HARI</th>
                        <th>JAM</th>
                        <th>Klinik</th>
                        <th>Sub Spesialis</th>
                        <th>Nama Dokter</th>
                        <th>Kapasitas</th>
                        <th>Action</th>
                    </tr>

                </thead>
                <tbody>
                </tbody>
            </table>
            <hr>
            <strong>Response : </strong><br>
            <?= $bbpjs_json; ?>
        </div>
    </div>
</section>
<!-- Modal Input -->
<div class="modal fade" id="modal-update" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header pt-1 pb-1 bg-primary">
                <h5 class="modal-title"><i class="fas fa-user-tag"></i> &nbsp; Update Jadwal Dokter</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                        aria-hidden="true">×</span></button>
            </div>
            <div class="modal-body">
                <?php echo hidden_('kodedokter', '') . hidden_('kodepoli', '') . hidden_('kodesubspesialis', '') . hidden_('hari', '') . hidden_('jadwal', ''); ?>
                <div class="row">
                    <div class="col-3">
                        <div class="form-group">
                            <label>Hari</label>
                            <?php echo $this->bpjshelper->text_readonly('txthari', '', '20', '', '[Hari]'); ?>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="form-group">
                            <label>Dokter</label>
                            <?php echo $this->bpjshelper->text_readonly('txtdokter', '', '20', '', '[Dokter]'); ?>
                        </div>
                    </div>
                    <div class="col-2">
                        <div class="form-group">
                            <label>Waktu Buka</label>
                            <?php echo text_('txtwaktu_buka', '', '20', 'required timepicker', 'Waktu Buka'); ?>
                        </div>
                    </div>
                    <div class="col-2">
                        <div class="form-group">
                            <label>Waktu Tutup</label>
                            <?php echo text_('txtwaktu_tutup', '', '20', 'required timepicker', 'Waktu Tutup'); ?>
                        </div>
                    </div>
                </div>
                <strong>response :</strong> <br>
                <div id="response_update"></div>
            </div>
            <div class="modal-footer">
                <button id="btn-simpan" type="button" class="btn btn-success pull-left">Update Jadwal Dokter</button>
                <button type="button" class="btn btn-default pull-left" data-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
<?= $this->section('add_script') ?>
<script type="text/javascript" src="<?= PLUGIN_URL ?>moment/moment-timezone-with-data.min.js"></script>
<script type="text/javascript" src="<?= PLUGIN_URL ?>sweetalert2/sweetalert2.all.min.js"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/jquery-timepicker/1.6.9/jquery.timepicker.min.css">
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-timepicker/1.6.9/jquery.timepicker.min.js"></script>

<script>
$(document).ready(function() {
    <?= $add_js ?>
    $('#tanggal').datepicker({
        changeMonth: true,
        changeYear: true,
        dateFormat: 'yy-mm-dd',
        yearRange: "-100:+1",
    });
    $('.timepicker').timepicker({
        timeFormat: 'H:i', // 24 jam (tanpa AM/PM)
    });

    $(document).on('click', '.btn-update', function() {
        const kodedokter = $(this).data('kode');
        const poli = $(this).data('poli');
        const subspesialis = $(this).data('subspesialis');
        const namadokter = $(this).data('namadokter');
        const namahari = $(this).data('hari');
        $('#txthari').val(namahari);
        $('#txtdokter').val(namadokter);
        $('#kodedokter').val(kodedokter);
        $('#kodepoli').val(poli);
        $('#kodesubspesialis').val(subspesialis);

        $('#modal-update').modal('show');
    });

    $(document).on('click', '#btn-simpan', function() {
        const kodedokter = $('#kodedokter').val();
        const kodepoli = $('#kodepoli').val();
        const kodesubspesialis = $('#kodesubspesialis').val();
        const namahari = $('#txthari').val();
        const jam_buka = $('#txtwaktu_buka').val();
        const jam_tutup = $('#txtwaktu_tutup').val();

        // Data untuk dikirim
        const data = {
            kodedokter: kodedokter,
            kodepoli: kodepoli,
            kodesubspesialis: kodesubspesialis,
            namahari: namahari,
            jam_buka: jam_buka,
            jam_tutup: jam_tutup,
        };

        $.ajax({
            url: "<?= base_url('bpjsantrean/update_jadwal_dokter'); ?>",
            type: 'POST',
            data: data,
            dataType: 'json',
            success: function(response) {
                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil!',
                    text: 'Permintaan berhasil diproses.',
                    confirmButtonText: 'OK'
                });
            },
            error: function(xhr, status, error) {
                let msg = xhr.responseJSON?.error || "Gagal Simpan Jadwal";
		        Swal.fire({
                    icon: 'error',
                    title: 'Gagal!',
                    text: msg,
                    confirmButtonText: 'OK'
                });
            }
        });
    });
});

function stopRKey(evt) {
    var evt = (evt) ? evt : ((event) ? event : null);
    var node = (evt.target) ? evt.target : ((evt.srcElement) ? evt.srcElement : null);
    if ((evt.keyCode == 13) && (node.type == "text")) {
        return false;
    }
}
document.onkeypress = stopRKey;
</script>
<?= $this->endSection() ?>