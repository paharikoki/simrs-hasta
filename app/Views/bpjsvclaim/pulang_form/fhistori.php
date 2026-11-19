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
    <form action="" method="get">
        <div class="card-body" style="background-color: #F4F6F6;">
            <div class="form-group row mb-1">
                <div class="col-md-2 text-right">Bulan</div>
                <div class="col-md-2">
                    <?php echo select_keyval('bulan', $bulan, $this->bpjshelper->bulan(), '', 'Bulan') ?>
                </div>
                <div class="col-md-1 text-right">Tahun</div>
                <div class="col-md-2">
                    <?php echo select_keyval('tahun', $tahun, $this->bpjshelper->tahun(), '', 'Tahun') ?>
                </div>
                <div class="col-md-2 text-right">
                    <button type="submit" class="btn btn-sm btn-primary"><i class="fas fa-search"></i> Tampilkan</button>
                </div>
            </div>
        </div>
    </form>
</div>
<?php
$histori = $this->bridge->listTglPulang($bulan,$tahun);
if($histori['code'] == 200) {
    $histori = json_decode($histori['response'], true)['list'];
} else {
    $histori = [];
}
?>
<div class="table-responsive">
    <table class="table table-bordered table-striped table-hover" width="100%">
        <thead class="bg-gradient-lightblue">
            <tr>
                <th width="5%">No.</th>
                <th>Nama</th>
                <th>No. Kartu</th>
                <th>Pelayanan</th>
                <th>No. SEP</th>
                <th>No. SEP Update</th>
                <th>Tgl. SEP</th>
                <th>Tgl. Pulang</th>
                <th>PPK Tujuan</th>
                <th>Status</th>
                <th>Tgl. Meninggal</th>
                <th>No. Surat</th>
                <th>Keterangan</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $no = 0;
            foreach ($histori as $value) {
            ?>
            <tr>
                <td><?= ++$no ?></td>
                <td><?= $value['nama'] ?></td>
                <td><?= $value['noKartu'] ?></td>
                <td><?= ($value['jnsPelayanan'] == '1' ? 'Rawat Inap' : 'Rawat Jalan') ?></td>
                <td><?= $value['noSep'] ?></td>
                <td><?= $value['noSepUpdating'] ?></td>
                <td><?= $value['tglSep'] ?></td>
                <td><?= $value['tglPulang'] ?></td>
                <td><?= $value['ppkTujuan'] ?></td>
                <td><?= $value['status'] ?></td>
                <td><?= $value['tglMeninggal'] ?></td>
                <td><?= $value['noSurat'] ?></td>
                <td><?= $value['keterangan'] ?></td>
            </tr>
            <?php } ?>
        </tbody>
    </table>
</div>