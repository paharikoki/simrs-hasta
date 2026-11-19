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
$ppk = $ppk == 0 ? '' : $ppk;
?>
<form action="" method="get">
    <div class="row">
        <div class="col-md-3">
            <div class="form-group">
                <?php echo text_('ppk1', $ppk, '20', '', '[PPK]'); ?>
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
if($ppk != '') {
    $response = $this->bridge->listSarana($ppk);
    if($response['code'] == 200) {
        $response = json_decode($response['response'], true)['list'];
    } else {
        $response = [];
    }
} else {
    $response = [];
}
?>
<div class="table-responsive">
    <table class="table table-bordered table-striped table-hover" width="100%">
        <thead class="bg-gradient-lightblue">
            <tr>
                <th>NO</th>
                <th>KODE SARANA</th>
                <th>NAMA SARANA</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $no = 0;
            foreach ($response as $value) {
            ?>
            <tr>
                <td><?= ++$no ?></td>
                <td><?= $value['kodeSarana'] ?></td>
				<td><?= $value['namaSarana'] ?></td>
            </tr>
            <?php } ?>
        </tbody>
    </table>
</div>