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
                    <?php echo radio_keyval('pelayananK', $pelayanan, $this->bpjshelper->pelayanan(), ''); ?>
                </div>
            </div>
            <div class="row">
                <label class="col-sm-2 col-form-label my-label">Status Klaim</label>
                <div class="col-sm-4">
                    <?php echo radio_keyval('klaim', $klaim, ['Proses Verifikasi' => '1', 'Pending Verifikasi' => '2', 'Klaim' => '3'], ''); ?>
                </div>
            </div>
            <div class="row">
                <label class="col-sm-2 col-form-label my-label">Tanggal Pulang</label>
                <div class="col-sm-2">
                    <?php echo text_date('tglK', $tgl, '20', 'tgl-format', '[dd-mm-yyyy]') ?>
                </div>
                <div class="col-sm-2">
                    <button type="submit" class="btn btn-primary"><i class="fas fa-search"></i> Tampilkan</button>
                </div>
            </div>
        </div>
    </form>
</div>
<?php
$data = $this->bridge->klaimMonitoring(date_saveto_db($tgl, 1), $pelayanan, $klaim);
if($data['code'] == 200) {
    $data = json_decode($data['response'], true)['klaim'];
} else {
    $data = [];
}
?>
<div class="table-responsive">
    <table class="table table-bordered table-striped table-hover" width="100%">
        <thead class="bg-gradient-lightblue">
            <tr>
                <th width="5%">No.</th>
                <th>No.SEP</th>
                <th>Tgl. SEP</th>
                <th>No. Peserta</th>
                <th>No. MR</th>
                <th>Nama Peserta</th>
                <th>Poli</th>
                <th>Status</th>
                <th>Kelas</th>
                <th>Tgl. Pulang</th>
                <th>Biaya</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $no = 0;
            foreach ($data as $value) {
            ?>
            <tr>
                <td><?= ++$no ?></td>
                <td><?= $value['noSEP'] ?></td>
                <td><?= $value['tglSep'] ?></td>
                <td><?= $value['peserta']['noKartu'] ?></td>
                <td><?= $value['peserta']['noMR'] ?></td>
                <td><?= $value['peserta']['nama'] ?></td>
                <td><?= $value['poli'] ?></td>
                <td><?= $value['status'] ?></td>
                <td><?= $value['kelasRawat'] ?></td>
                <td><?= $value['tglPulang'] ?></td>
                <td><?= $value['biaya']['byTarifRS'] ?></td>
            </tr>
            <?php } ?>
        </tbody>
        <tfoot class="bg-gradient-lightblue">
            <tr>
                <th>No.</th>
                <th>No.SEP</th>
                <th>Tgl. SEP</th>
                <th>No. Peserta</th>
                <th>No. MR</th>
                <th>Nama Peserta</th>
                <th>Poli</th>
                <th>Status</th>
                <th>Kelas</th>
                <th>Tgl. Pulang</th>
                <th>Biaya</th>
            </tr>
        </tfoot>
    </table>
</div>
<script>
    $(document).ready(function(){
        initDatepicker({ selector: '#tglK', yearRange: '-100:+1' });
    });
</script>
