<?php

use App\Helpers\BpjsHelper;
use App\Libraries\Lantrian;
use App\Libraries\Lbridgeantrean;

$request = \Config\Services::request();
$bpjshelper = new BpjsHelper();
$bridge = new Lbridgeantrean();
$lib = new Lantrian();

$jenis = $request->getGet('jenis') ?? '1';
$selpoli = $request->getGet('selpoli') ?? '';
$tanggal = $request->getGet('tanggal') ?? date('Y-m-d');
$status = $request->getGet('status') ?? '';

$dpjp = $lib->get_alldpjpcode_array();
$poli = $lib->get_allpolicode_array();
$list = $bridge->antreanPerTanggal($tanggal);
if($list['code'] == 200) {
    $list = json_decode($list['response'], true);
} else {
    $list = [];
}
?>
<?= $this->extend('tpl/main') ?>
<?= $this->section('content') ?>
<section class="content">
    <div class="card card-outline card-info">
        <div class="card-body">
            <form method="get" action=''>
                <div class="row">
                    <div class="col-md-2">
                        <div class="form-group">
                            Tanggal
                            <?= text_date('tanggal', $tanggal, '20', 'required', '') ?>
                        </div>
                    </div>
                    <div class="col-md-3 ml-3">
                        <div class="form-group row">
                            Poliklinik
                            <?= $bpjshelper->select_keyval('selpoli', $selpoli, $lib->get_allpolicode_array(), 'select2', 'Poliklinik') ?>
                        </div>
                    </div>
                    <div class="col-md-3 ml-3">
                        <div class="form-group row">
                            Status
                            <?= $bpjshelper->select_keyval('status', $status, $bpjshelper->status_antrean(), 'select2', 'Status') ?>
                        </div>
                    </div>
                    <div class="col-md-2 ml-3" style="margin-top: 15px;">
                        <button type="submit" id="btn-reload" class="btn btn-primary"><i class="fas fa-sync-alt"></i>
                            Tampilkan</button>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-4 ml-2">
                        <div class="form-group row">
                            <label>Jenis Antrian :</label>  
                            <?php echo radio_keyval('jenis', $jenis, $bpjshelper->jenis_antrean(), '') ?>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
    <div class="card card-outline card-secondary">
        <div class="card-body table-responsive">
            <table class="table table-bordered table-striped table-hover" id="data" style="width:100%">
                <thead class="bg-gradient-lightblue">
                    <tr>
                        <th>No</th>
                        <th>No Antrean</th>
                        <th>Kode Booking</th>
                        <th>Referensi</th>
                        <th>Tanggal</th>
                        <th>DPJP/Jadwal/Klinik</th>
                        <th>No RM</th>
                        <th>NIK/Kartu/HP</th>
                        <th>Dibuat/Estimasi</th>
                        <th>Status</th>
                        <th>VIA</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $no = 0;
                    foreach ($list as $value) {
                        if($jenis != '1'){
                            if($jenis == '4' && $value['sumberdata'] != 'Mobile JKN') continue;
                            elseif($jenis == '2' && $value['sumberdata'] != 'Bridging Antrean') continue;
                        }
                        if($selpoli != '' && $selpoli != $value['kodepoli']) continue;
                        if($status != '' && $bpjshelper->status_antrean()[$status] != $value['status']) continue; ?>
                        <tr>
                            <td><?= ++$no ?></td>
                            <td>
                                <?= $value['noantrean'] ?> <br>
                                
                                <?php if($value['status'] != 'Batal'): ?>
                                <button type="button" data-booking="<?= $value['kodebooking'] ?>"  class="btn btn-sm btn-outline-danger btn-batal mt-2">Batalkan</button>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?= $value['kodebooking'] ?><br>
                                <button type="button" data-booking="<?= $value['kodebooking'] ?>" data-nik="<?= $value['nik'] ?>" class="btn btn-sm btn-outline-primary btn-detail mt-2">Detail</button>
                            </td>
                            <td><?= $value['nomorreferensi'] ?></td>
                            <td><?= $value['tanggal'] ?></td>
                            <td><?= $dpjp[$value['kodedokter']] ?? $value['kodedokter'] ?> <br> <?= $value['jampraktek'] ?> <br> <?= $poli[$value['kodepoli']] ?? $value['kodepoli']?></td>
                            <td><?= $value['norekammedis'] ?></td>
                            <td><?= $value['nik'] ?> <br> <?= $value['nokapst'] ?> <br> <?= $value['nohp'] ?></td>
                            <td><?= date('Y-m-d H:i:s', $value['createdtime'] / 1000); ?> <br> <?= date('Y-m-d H:i:s', $value['estimasidilayani'] / 1000); ?></td>
                            <td><?= $value['status'] ?></td>
                            <td><?= $value['sumberdata'] ?></td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</section>
<?= $this->endSection() ?>
<?= $this->section('add_script') ?>
<script type="text/javascript" src="<?= PLUGIN_URL ?>moment/moment-timezone-with-data.min.js"></script>
<script type="text/javascript" src="<?= PLUGIN_URL ?>sweetalert2/sweetalert2.all.min.js"></script>
<script>
$(document).ready(function() {
    <?= $add_js ?>
    $('#tanggal').datepicker({
        changeMonth: true,
        changeYear: true,
        dateFormat: 'yy-mm-dd',
        yearRange: "-100:+1",
    });
    $("#data").dataTable({
        select: {
            style: 'single'  
        },
        "order": [[ 0, "asc" ]]
    });
    $('#data tbody').on('click', '.btn-detail', function () {
        popUp('<?=base_url()?>bpjsantrean/detailantrean?kode=' + $(this).data('booking') + '&nik=' + $(this).data('nik'));
    });
    $(document).on('click', '.btn-batal', function () {
        const kodebooking = $(this).data('booking');

        Swal.fire({
            title: "Alasan Pembatalan",
            input: "textarea",
            inputPlaceholder: "Masukkan alasan pembatalan...",
            inputAttributes: { autocapitalize: "off" },
            showCancelButton: true,
            confirmButtonText: "Batalkan",
            cancelButtonText: "Kembali",
            showLoaderOnConfirm: true,
            preConfirm: async (keterangan) => {
                try {
                    const url = "<?= base_url('bpjsantrean/batalkan_antrean'); ?>";
                    const response = await fetch(url, {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                        body: new URLSearchParams({ kodebooking, keterangan }),
                    });

                    const data = await response.json();
                    if (!response.ok) {
                        Swal.showValidationMessage(data.error ?? 'Gagal membatalkan antrean');
                        return false;
                    }
                    return data;
                } catch (error) {
                    Swal.showValidationMessage('Request gagal: ' + error.message);
                }
            },
            allowOutsideClick: () => !Swal.isLoading()

        }).then((result) => {
            if (result.isConfirmed) {
                Swal.fire('Berhasil', result.value?.message ?? 'Antrean berhasil dibatalkan', 'success');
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