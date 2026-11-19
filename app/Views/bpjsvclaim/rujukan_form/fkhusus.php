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
<form action="" method="get">
    <div class="row">
        <div class="col-md-2">
            <div class="form-group">
                <?php echo select_keyval('bulan', $bulan, $this->bpjshelper->bulan(), '', 'Bulan') ?>
            </div>
        </div>
        <div class="col-md-2">
            <div class="form-group">
                <?php echo select_keyval('tahun', $tahun, $this->bpjshelper->tahun(), '', 'Tahun'); ?>
            </div>
        </div>
        <div class="col-md-3">
            <div class="form-group">
                <button type="submit" class="btn btn-primary btn-sm"><i class="fa fa-search"></i> Tampilkan</button>
            </div>
        </div>
    </div>
</form>
<?php
$response = $this->bridge->listRujukanKhusus($bulan, $tahun);
if($response['code'] == 200) {
    $response = json_decode($response['response'], true)['rujukan'];
} else {
    $response = [];
}
?>
<div class="table-responsive">
    <table class="table table-bordered table-striped table-hover" width="100%">
        <thead class="bg-gradient-lightblue">
            <tr>
                <th>NO</th>
                <th>Action</th>
                <th>ID RUJUKAN</th>
                <th>NO RUJUKAN</th>
                <th>NO KAPST</th>
                <th>NAMA PESERTA</th>
                <th>DIAGNOSA</th>
                <th>TGL.RUJUKAN AWAL</th>
                <th>TGL.RUJUKAN AKHIR</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $no = 0;
            foreach ($response as $value) {
            ?>
            <tr>
                <td><?= ++$no ?></td>
                <td>
                    <button type="button" class="btn btn-xs btn-danger" onclick="deleteRk('<?= $value['idrujukan'] ?>', '<?= $value['norujukan'] ?>');"><i class="fa fa-trash"></i></button>
                </td>
                <td><?= $value['idrujukan'] ?></td>
                <td><?= $value['norujukan'] ?></td>
                <td><?= $value['nokapst'] ?></td>
                <td><?= $value['nmpst'] ?></td>
                <td><?= $value['diagppk'] ?></td>
                <td><?= $value['tglrujukan_awal'] ?></td>
                <td><?= $value['tglrujukan_berakhir'] ?></td>
            </tr>
            <?php } ?>
        </tbody>
    </table>
</div>