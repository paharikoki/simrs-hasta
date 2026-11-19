<?php

use App\Helpers\BpjsHelper;
use App\Libraries\Lantrian;
use App\Libraries\Lbridgeantrean;
use App\Models\Mreg;

$request = \Config\Services::request();
$this->helper = new BpjsHelper();
$bridge = new Lbridgeantrean();
$lib = new Lantrian();
$mreg = new Mreg();
$this->db = db_connect();


$jenis = $request->getGet('jenis') ?? '1';
$selpoli = $request->getGet('selpoli') ?? '';
$tanggal = $request->getGet('tanggal') ?? date('Y-m-d');

$dpjpArray = $lib->get_alldpjpcode_array();
$poliArray = $lib->get_allpolicode_array();
$list = $bridge->antreanBelumDilayani();
if($list['code'] == 200) {
    $list = json_decode($list['response'], true);
} else {
    $list = [];
}
?>
<?= $this->extend('tpl/main') ?>
<?= $this->section('content') ?>
<link href="<?= CSS_URL ?>spinner-overlay.css" rel="stylesheet" type="text/css">
<?= $this->include('bpjsantrean/form/fantrean') ?>
<section class="content">
    <div class="card card-outline card-info">
        <div class="card-body">
            <form method="get" action=''>
                <div class="row">
                    <div class="col-md-3 ml-3">
                        <div class="form-group row">
                            Tanggal
                            <?= text_date('tanggal', $tanggal, '20', 'required', 'yyyy-mm-dd') ?>
                        </div>
                    </div>
                    <div class="col-md-3 ml-3">
                        <div class="form-group row">
                            Poliklinik
                            <?= $this->helper->select_keyval('selpoli', $selpoli, $lib->get_allpolicode_array(), 'select2', 'Poliklinik') ?>
                        </div>
                    </div>
                    <div class="col-md-2 ml-3" style="margin-top: 15px;">
                        <button type="submit" id="btn-reload" class="btn btn-primary"><i class="fas fa-sync-alt"></i>
                            Tampilkan</button>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6 ml-2">
                        <div class="form-group row">
                            <label>Jenis Antrian :</label>  
                            <?php echo radio_keyval('by', $jenis, $this->helper->jenis_antrean(), '') ?>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
    <div class="card card-outline card-secondary">
        <div class="card-body table-responsive">
            <div id="overlay">
                <div class="w-100 d-flex justify-content-center align-items-center">
                    <div class="spinner"></div>
                </div>
            </div>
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
                        $dpjp = explode('-', $dpjpArray[$value['kodedokter']] ?? '-');
                        $poli = explode('-', $poliArray[$value['kodepoli']] ?? '-');
                        if ($jenis == '4' && $value['sumberdata'] != 'Mobile JKN') continue;
                        elseif ($jenis == '2' && $value['sumberdata'] != 'Bridging Antrean') continue;
                        elseif ($jenis != '1' && $jenis != '4' && $jenis != '2') continue;
                        if($tanggal != '' && $tanggal != $value['tanggal']) continue;
                        if($selpoli != '' && $selpoli != $value['kodepoli']) continue; 
                        $px = $this->db->table('m_pasien')->select('NOMR,NAMA')->where('NOMR', $value['norekammedis'])->get()->getRowArray();
                        ?>
                        <tr>
                            <td><?= ++$no ?></td>
                            <td>
                                <?= $value['noantrean'] ?> <br>
                                <button type="button" class="btn btn-sm btn-outline-primary btn-checkin mt-2"
                                    data-booking="<?= $value['kodebooking'] ?>" 
                                    data-antrean="<?= $value['noantrean'] ?>" 
                                    data-poli="<?= $poli[0] ?>" 
                                    data-dpjp="<?= $dpjp[0] ?>"
                                    data-tanggal="<?= $value['tanggal'] ?>"
                                    data-jenis="<?= $value['jeniskunjungan'] ?>"
                                    data-referensi="<?= $value['nomorreferensi'] ?>"
                                    data-rm="<?= $value['norekammedis'] ?>"
                                    data-kartu="<?= $value['nokapst'] ?>"
                                    data-nik="<?= $value['nik'] ?>"
                                    data-hp="<?= $value['nohp'] ?>"
                                    data-createdate="<?= date('Y-m-d H:i:s', $value['createdtime'] / 1000) ?>"
                                    data-status="in">Check-in</button>
                            </td>
                            <td><?= $value['kodebooking'] ?></td>
                            <td><?= $value['nomorreferensi'] ?></td>
                            <td><?= $value['tanggal'] ?></td>
                            <td><?= $dpjp[1] ?? $value['kodedokter'] ?> <br> <?= $value['jampraktek'] ?> <br> <?= $poli[1] ?? $value['kodepoli']?></td>
                            <td><?= !empty($value['norekammedis']) ? $value['norekammedis'] . "<br/>" . ($px ? $px['NAMA'] : '') : ''  ?></td>
                            <td><?= $value['nik'] ?> <br> <?= $value['nokapst'] ?> <br> <?= $value['nohp'] ?></td>
                            <td><?= date('Y-m-d H:i:s', $value['createdtime'] / 1000) ?> <br> <?= date('Y-m-d H:i:s', $value['estimasidilayani'] / 1000) ?></td>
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
<script>
$(document).ready(function() {
    <?= $add_js ?>
    const valAwal = $('#tglperiksa').val();
    if (valAwal) {
        handleTanggal(valAwal);
    }
    $('#tanggal, #tglperiksa').datepicker({
        changeMonth: true,
        changeYear: true,
        dateFormat: 'yy-mm-dd',
        yearRange: "-100:+1",
        minDate: 0,
        onSelect: function(dateStr, inst) {
            if ($(this).attr('id') !== 'tglperiksa') return;
            handleTanggal(dateStr);
        }
    });
    $("#data").dataTable({
        select: {
            style: 'single'  
        },
        "order": [[ 0, "asc" ]]
    });
    $("label[for='norm']").on("click", function() {
        setPasien($('#norm').val());
    });
    $("#pasienbaru").on('change', function() {
        if($(this).is(":checked")) {
            $('#norm').prop('readonly', true);
            const max = <?= $mreg->pasien_max_nomr()->getRowArray()['maxid'] + 1 ?>;
            $('#norm').val(max);
        } else {
            $('#norm').prop('readonly', false);
            $('#norm').val('');
        }
    });
});

async function setPasien(rm) {
    try {
        loading_start();
        const response = await fetch(`<?= base_url('antrian/getPasienbyrm') ?>/${rm}`, {
            method: "GET",
            headers: {
                "Accept": "application/json"
            }
        });
        if (!response.ok) {
            throw new Error("Gagal mengambil data pasien");
        }
        const data = await response.json();
        if(data == null) throw new Error("Gagal mengambil data pasien");
        setDataPasien(data);
    } catch (err) {
        toastr.error(err.message);
    } finally {
        loading_stop();
    }
}

function handleTanggal(dateStr) {
    const date = new Date(dateStr);
    const hariJS = date.getDay();
    const hariMap = {
        0: 'MINGGU',
        1: 'SENIN',
        2: 'SELASA',
        3: 'RABU',
        4: 'KAMIS',
        5: 'JUMAT',
        6: 'SABTU'
    };

    const hariarray = <?= json_encode($this->helper->hari()) ?>;
    const hariIndex = hariJS == 0 ? 6 : hariJS - 1;

    $('#hari').val(hariarray[hariIndex]);

    loadSelect2(
        `<?= base_url('antrian/getPoli') ?>/${hariarray[hariIndex]}`,
        $('#poli'),
        'Pilih Poli'
    );
}

function setDataPasien(data) {
    $('#nama').val(data.NAMA);
    $('#idpasien').val(data.ID);
    $('#kartu').val(data.NOKARTU);
    $('#nik').val(data.NOKTP);
    $('#hp').val(data.NOHP);
}

function loading_start() {
    document.getElementById("overlay").style.display = "flex";
}
function loading_stop() {
    document.getElementById("overlay").style.display = "none";
}

document.addEventListener('click', async function (e) {
    const btn = e.target.closest('.btn-checkin');
    if (!btn) return;
    loading_start();
    try {
        const formData = new URLSearchParams();
        formData.append('booking', btn.dataset.booking);
        formData.append('antrean', btn.dataset.antrean);
        formData.append('poli', btn.dataset.poli);
        formData.append('dpjp', btn.dataset.dpjp);
        formData.append('tanggal', btn.dataset.tanggal);
        formData.append('jenis', btn.dataset.jenis);
        formData.append('referensi', btn.dataset.referensi);
        formData.append('kartu', btn.dataset.kartu);
        formData.append('nik', btn.dataset.nik);
        formData.append('rm', btn.dataset.rm);
        formData.append('hp', btn.dataset.hp);
        formData.append('createdate', btn.dataset.createdate);
        formData.append('status', btn.dataset.status);
        const response = await fetch("<?= base_url('bpjsantrean/checkin') ?>", {
            method: "POST",
            headers: {
                "Content-Type": "application/x-www-form-urlencoded",
                "X-Requested-With": "XMLHttpRequest"
            },
            body: formData
        });
        const result = await response.json();
        if (!response.ok) {
            throw new Error(result.error || 'Antrean gagal check-in');
        }
        toastr.success(result.message || 'Antrean berhasil check-in');
    } catch (err) {
        toastr.error(err.message);
    } finally {
        loading_stop();
    }
});

async function loadSelect2(url, $select, placeholder) {
    try {
        const res = await fetch(url);
        if (!res.ok) {
            console.error('HTTP ERROR:', res.status, url);
            return;
        }
        const text = await res.text();
        let data;
        try {
            data = JSON.parse(text);
        } catch (e) {
            console.error('Response bukan JSON:', text);
            return;
        }
        $select.empty();
        $select.append(`<option value="">${placeholder}</option>`);
        data.forEach(item => {
            $select.append(
                new Option(item.NAMA, item.ID, false, false)
            );
        });
        $select.trigger('change');
    } catch (err) {
        console.error('Fetch error:', err);
    }
}

$('#poli').on('change', function () {
    const hari = $('#hari').val();
    const poli = $(this).val();
    if (!hari || !poli) return;
    $('#dpjp').val(null).trigger('change');
    loadSelect2(
        `<?= base_url('antrian/getDpjp') ?>/${hari}/${poli}`,
        $('#dpjp'),
        'Pilih DPJP'
    );
});

$('#dpjp').on('change', async function () {
    const hari = $('#hari').val();
    const poli = $('#poli').val();
    const dpjp = $(this).val();
    if (!hari || !poli || !dpjp) return;
    const res = await fetch(`<?= base_url('antrian/getJadwal') ?>/${hari}/${poli}/${dpjp}`);
    const data = await res.json();
    const jadwal = data && data.ID 
        ? `${data.JAM_MULAI}-${data.JAM_SELESAI}` 
        : '';
    $('#jadwal').val(jadwal);
    $('#idjadwal').val(data?.ID || '');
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