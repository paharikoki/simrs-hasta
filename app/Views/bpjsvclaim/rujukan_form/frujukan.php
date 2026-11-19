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
        <div class="col-md-3">
            <div class="form-group">
                <label class="small text-muted">Tanggal Mulai</label>
                <?php echo text_date('tglStart1', $tglStart, '20', 'required','') ?>
            </div>
        </div>
        <div class="col-md-3">
            <div class="form-group">
                <label class="small text-muted">Tanggal Akhir</label>
                <?php echo text_date('tglEnd1',$tglEnd,'20','required','') ?>
            </div>
        </div>
        <div class="col-md-3">
            <div class="form-group">
                <button type="submit" class="btn btn-primary btn-sm" style="margin-top: 1.7rem;"><i class="fa fa-search"></i> Tampilkan</button>
            </div>
        </div>
    </div>
</form>
<?php
$response = $this->bridge->listRujukan($tglStart, $tglEnd);
if($response['code'] == 200) {
    $response = json_decode($response['response'], true)['list'];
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
                <th>NO. RUJUKAN</th>
                <th>TGL. RUJUKAN</th>
                <th>JENIS PELAYANAN</th>
                <th>NO. SEP</th>
                <th>NO. KARTU</th>
                <th>NAMA PESERTA</th>
                <th>PPK RUJUKAN</th>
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
                    <button type="button" class="btn btn-xs btn-primary" onclick="editRujukan('<?= $value['noRujukan'] ?>');"><i class="fa fa-edit"></i></button>
                </td>
                <td><?= $value['noRujukan'] ?></td>
                <td><?= $value['tglRujukan'] ?></td>
                <td><?= $value['jnsPelayanan'] ?></td>
                <td><?= $value['noSep'] ?></td>
                <td><?= $value['noKartu'] ?></td>
                <td><?= $value['nama'] ?></td>
                <td><?= $value['namaPpkDirujuk'] ?></td>
            </tr>
            <?php } ?>
        </tbody>
    </table>
</div>
<script>
    $(document).ready(function() {
        $("#tglStart1, #tglEnd1").datepicker({
            changeMonth: true,
            changeYear: true,
            yearRange: "-100:+1",
            dateFormat: "yy-mm-dd"
        });
    });
</script>