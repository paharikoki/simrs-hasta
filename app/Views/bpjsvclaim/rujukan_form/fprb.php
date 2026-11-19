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
                <?php echo text_date('tglStart2', $tglStart, '20', 'required','') ?>
            </div>
        </div>
        <div class="col-md-3">
            <div class="form-group">
                <label class="small text-muted">Tanggal Akhir</label>
                <?php echo text_date('tglEnd2', $tglEnd, '20', 'required','') ?>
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
$response = $this->bridge->listRujukanPrbByTgl($tglStart, $tglEnd);
if($response['code'] == 200) {
    $response = json_decode($response['response'], true)['prb']['list'];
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
                <th>NO. SRB</th>
                <th>TGL. SRB</th>
                <th>NO SEP</th>
                <th>NO KARTU</th>
                <th>NAMA PESERTA</th>
                <th>DPJP</th>
                <th>PROGRAM PRB</th>
                <th>SARAN</th>
                <th>KETERANGAN</th>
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
                    <button type="button" class="btn btn-xs btn-primary" onclick="editSrb('<?= $value['noSRB'] ?>', '<?= $value['noSEP'] ?>');"><i class="fa fa-edit"></i></button>
                </td>
                <td><?= $value['noSRB'] ?></td>
                <td><?= $value['tglSRB'] ?></td>
                <td><?= $value['noSEP'] ?></td>
                <td><?= $value['peserta']['noKartu'] ?></td>
                <td><?= $value['peserta']['nama'] ?></td>
                <td><?= $value['DPJP']['nama'] ?></td>
                <td><?= $value['programPRB']['nama'] ?></td>
                <td><?= $value['saran'] ?></td>
                <td><?= $value['keterangan'] ?></td>
            </tr>
            <?php } ?>
        </tbody>
    </table>
</div>
<script>
    $(document).ready(function() {
        $("#tglStart2, #tglEnd2").datepicker({
            changeMonth: true,
            changeYear: true,
            yearRange: "-100:+1",
            dateFormat: "yy-mm-dd"
        });
    });
</script>