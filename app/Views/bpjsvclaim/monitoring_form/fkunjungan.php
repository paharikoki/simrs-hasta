<?php
use App\Helpers\BpjsHelper;
use App\Libraries\Lapp;
use App\Libraries\Lbridgevclaim;
use App\Libraries\Lsimrs;

$this->lapp = new Lapp();
$this->simrs = new Lsimrs();
$this->request = \Config\Services::request();
$this->bpjshelper = new BpjsHelper();
$this->bridge = new Lbridgevclaim();
?>
<div class="card">
    <form action="" method="post">
        <div class="card-body" style="background-color: #F4F6F6;">
            <div class="row">
                <label class="col-sm-2 col-form-label my-label">Jenis Pelayanan</label>
                <div class="col-sm-4">
                    <?php echo radio_keyval('pelayanan', $pelayanan, $this->bpjshelper->pelayanan(), ''); ?>
                </div>
            </div>
            <div class="row">
                <label class="col-sm-2 col-form-label my-label">Tanggal SEP</label>
                <div class="col-sm-2">
                    <?php echo text_date('tgl', $tgl, '20', 'tgl-format', '[dd-mm-yyyy]') ?>
                </div>
                <div class="col-sm-2">
                    <button type="submit" class="btn btn-primary"><i class="fas fa-search"></i> Tampilkan</button>
                </div>
            </div>
        </div>
    </form>
</div>
<?php
$kunjungan = $this->bridge->kunjunganMonitoring(date_saveto_db($tgl, 1), $pelayanan);
if($kunjungan['code'] == 200) {
    $kunjungan = json_decode($kunjungan['response'], true)['sep'];
} else {
    $kunjungan = [];
}
?>
<div class="table-responsive">
    <table class="table table-bordered table-striped table-hover" width="100%">
        <thead class="bg-gradient-lightblue">
            <tr>
                <th width="5%">No.</th>
                <th>No.SEP</th>
                <th>Tgl. SEP</th>
                <th>Jenis</th>
                <th>No. Peserta</th>
                <th>Nama Peserta</th>
                <th>Poli</th>
                <th>Diagnosa</th>
                <th>Kelas</th>
                <th>No.Rujukan</th>
                <th>Tgl. Pulang</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $no = 0;
            foreach ($kunjungan as $value) {
            ?>
            <tr>
                <td><?= ++$no ?></td>
                <td><?= $value['noSep'] ?></td>
                <td><?= $value['tglSep'] ?></td>
                <td><?= $value['jnsPelayanan'] ?></td>
                <td><?= $value['noKartu'] ?></td>
                <td><?= $value['nama'] ?></td>
                <td><?= $value['poli'] ?></td>
                <td><?= $value['diagnosa'] ?></td>
                <td><?= $value['kelasRawat'] ?></td>
                <td><?= $value['noRujukan'] ?></td>
                <td><?= $value['tglPlgSep'] ?></td>
            </tr>
            <?php } ?>
        </tbody>
        <tfoot class="bg-gradient-lightblue">
            <tr>
                <th>No.</th>
                <th>No.SEP</th>
                <th>Tgl. SEP</th>
                <th>Jenis</th>
                <th>No. Peserta</th>
                <th>Nama Peserta</th>
                <th>Poli</th>
                <th>Diagnosa</th>
                <th>Kelas</th>
                <th>No.Rujukan</th>
                <th>Tgl. Pulang</th>
            </tr>
        </tfoot>
    </table>
</div>
<script>
    $(document).ready(function(){
        initDatepicker({ selector: '#tgl', yearRange: '-100:+1' });
    });
</script>
