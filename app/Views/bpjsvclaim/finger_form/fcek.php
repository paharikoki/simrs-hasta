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
$kartu = $kartu == 0 ? '' : $kartu;
?>
<form action="" method="post">
    <div class="row">
        <div class="col-md-8">
            <div class="form-group">
                <label>No Kartu BPJS</label>
                <p class="text-muted m-0 p-0"><i> * Klik icon pencarian untuk melakukan pengecekan</i></p>
                <div class="input-group">
                    <div class="col-md-5">
                        <?php echo text_('kartu', $kartu, '50', '', '[Nomor Kartu]') ?>
                    </div>
                    <div class="col-md-3">
                        <?php echo text_date('tgl', $tgl, '20', 'tgl-format', '[dd-mm-yyyy]') ?>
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
$warna = 'red';
$status = '';
if($kartu != '') {
    $cek = $this->bridge->cekFingerPrint($kartu, date_saveto_db($tgl, 1));
    if($cek['code'] == '200') {
        $cek = json_decode($cek['response'], true);
        $warna = $cek['kode'] == '0' ? 'red' : 'green';
        $status = $cek['status'];
    } else {
        $warna = 'red';
        $status = $cek['response'];
    }
}
?>
<div id="result-cek" class="text-center col-md-6 mt-3 text-bold" style="color: <?= $warna ?>;">
<?= $status ?>
</div>
<script>
    $(document).ready(function() {
        initDatepicker({ selector: '#tgl', yearRange: '-100:+1' });
    });
</script>
