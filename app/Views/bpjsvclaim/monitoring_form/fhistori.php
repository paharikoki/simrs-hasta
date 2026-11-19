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
<div class="card">
    <form action="" method="post">
        <div class="card-body" style="background-color: #F4F6F6;">
            <div class="row">
                <label class="col-sm-2 col-form-label my-label">No. Kartu Peserta</label>
                <div class="col-sm-5">
                    <?php echo text_('kartu', $kartu, '50', '', '[Nomor Kartu Peserta]') ?>
                </div>
            </div>
            <div class="row">
                <label class="col-sm-2 col-form-label my-label">Tanggal</label>
                <div class="col-sm-2">
                    <?php echo text_date('tglStart', $tglStart, '20', 'tgl-format', '[dd-mm-yyyy]') ?>
                </div>
                <div class="col-sm-1 text-center">sampai</div>
                <div class="col-sm-2">
                    <?php echo text_date('tglEnd', $tglEnd, '20', 'tgl-format', '[dd-mm-yyyy]'); ?>
                </div>
                <div class="col-sm-2">
                    <button type="submit" class="btn btn-primary"><i class="fas fa-search"></i> Tampilkan</button>
                </div>
            </div>
        </div>
    </form>
</div>
<?php
if($kartu != '') {
    $histori = $this->bridge->historyMonitoring($kartu, date_saveto_db($tglStart, 1), date_saveto_db($tglEnd, 1));
    if($histori['code'] == 200) {
        $histori = json_decode($histori['response'], true)['histori'];
    } else {
        $histori = [];
    }
} else {
    $histori = [];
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
                <th>No. Kartu</th>
                <th>Nama Peserta</th>
                <th>No.Rujukan</th>
                <th>PPK Pelayanan</th>
		        <th>Poli</th>
                <th>Diagnosa</th>
                <th>Kelas</th>
                <th>Tgl. Pulang</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $no = 0;
            foreach ($histori as $value) {
            ?>
            <tr>
                <td><?= ++$no ?></td>
                <td><?= $value['noSep'] ?></td>
                <td><?= $value['tglSep'] ?></td>
                <td><?= ($value['jnsPelayanan'] == '2' ? 'Rawat Jalan' : 'Rawat Inap') ?></td>
                <td><?= $value['noKartu'] ?></td>
                <td><?= $value['namaPeserta'] ?></td>
                <td><?= $value['noRujukan'] ?></td>
                <td><?= $value['ppkPelayanan'] ?></td>
                <td><?= $value['poli'] ?></td>
                <td><?= $value['diagnosa'] ?></td>
                <td><?= $value['kelasRawat'] ?></td>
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
                <th>No. Kartu</th>
                <th>Nama Peserta</th>
                <th>No.Rujukan</th>
                <th>PPK Pelayanan</th>
                <th>Poli</th>
                <th>Diagnosa</th>
                <th>Kelas</th>
                <th>Tgl. Pulang</th>
            </tr>
        </tfoot>
    </table>
</div>
<script>
    $(document).ready(function(){
        initDatepicker({ fromSel: '#tglStart', toSel: '#tglEnd', yearRange: '-100:+1' });
    });
</script>
