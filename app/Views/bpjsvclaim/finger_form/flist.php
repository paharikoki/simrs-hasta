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
<form action="" method="post">
    <div class="row">
        <div class="col-md-6">
            <div class="form-group">
                <label>Tanggal Layanan</label>
                <p class="text-muted m-0 p-0"><i> * Klik icon pencarian untuk melakukan pengecekan</i></p>
                <div class="input-group">
                    <div class="col-md-3">
                        <?php echo text_date('tglL', $tgl, '20', 'tgl-format', '[dd-mm-yyyy]') ?>
                    </div>
                    <div class="input-group-append">
                        <button type="submit" class="btn btn-default btn-sm"><i class="fas fa-search"></i> Search</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</form>
<?php
$list = $this->bridge->listFingerPrint(date_saveto_db($tgl, 1));;
if($list['code'] == 200) {
    $list = json_decode($list['response'], true)['list'];
} else {
    $list = [];
}
?>
<div class="table-responsive">
    <table class="table table-bordered table-striped table-hover" width="100%">
        <thead class="bg-gradient-lightblue">
            <tr>
                <th>NO</th>
                <th>NO KARTU</th>
                <th>NO SEP</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $no = 0;
            foreach ($list as $value) {
            ?>
            <tr>
                <td><?= ++$no ?></td>
                <td><?= $value['noKartu'] ?></td>
                <td><?= $value['noSEP'] ?></td>
            </tr>
            <?php } ?>
        </tbody>
    </table>
</div>
<script>
    $(document).ready(function() {
        initDatepicker({ selector: '#tglL', yearRange: '-100:+1' });
    });
</script>
