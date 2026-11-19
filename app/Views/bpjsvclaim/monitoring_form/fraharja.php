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
                    <?php echo radio_keyval('pelayananR', $pelayanan, $this->bpjshelper->pelayanan(), ''); ?>
                </div>
            </div>
            <div class="row">
                <label class="col-sm-2 col-form-label my-label">Tanggal</label>
                <div class="col-sm-2">
                    <?php echo text_date('tglStartR', $tglStart, '20', 'tgl-format', '[dd-mm-yyyy]') ?>
                </div>
                <div class="col-sm-1 text-center">sampai</div>
                <div class="col-sm-2">
                    <?php echo text_date('tglEndR', $tglEnd, '20', 'tgl-format', '[dd-mm-yyyy]'); ?>
                </div>
                <div class="col-sm-2">
                    <button type="submit" class="btn btn-primary"><i class="fas fa-search"></i> Tampilkan</button>
                </div>
            </div>
        </div>
    </form>
</div>
<?php
$raharja = $this->bridge->klaimRaharjaMonitoring($pelayanan, date_saveto_db($tglStart, 1), date_saveto_db($tglEnd, 1));
if($raharja['code'] == 200) {
    $raharja = json_decode($raharja['response'], true)['sep'];
} else {
    $raharja = [];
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
                <th>No. MR</th>
                <th>Nama Peserta</th>
                <th>Poli</th>
                <th>Diagnosa</th>
                <th>Tgl. Kejadian</th>
                <th>Biaya di Jamin</th>
                <th>Plafon</th>
                <th>Jumlah di Bayar</th>
                <th>Tgl. Pulang</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $no = 0;
            foreach ($raharja as $value) {
            ?>
            <tr>
                <td><?= ++$no ?></td>
                <td><?= $value['sep']['noSEP'] ?></td>
                <td><?= $value['sep']['tglSEP'] ?></td>
                <td><?= $value['sep']['jnsPelayanan'] ?></td>
                <td><?= $value['sep']['peserta']['noKartu'] ?></td>
                <td><?= $value['sep']['peserta']['noMR'] ?></td>
                <td><?= $value['sep']['peserta']['nama'] ?></td>
                <td><?= $value['sep']['poli'] ?></td>
                <td><?= $value['sep']['diagnosa'] ?></td>
                <td><?= $value['jasaRaharja']['tglKejadian'] ?></td>
                <td><?= $value['jasaRaharja']['biayaDijamin'] ?></td>
                <td><?= $value['jasaRaharja']['plafon'] ?></td>
                <td><?= $value['jasaRaharja']['jmlDibayar'] ?></td>
                <td><?= $value['sep']['tglPlgSEP'] ?></td>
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
                <th>No. MR</th>
                <th>Nama Peserta</th>
                <th>Poli</th>
                <th>Diagnosa</th>
                <th>Tgl. Kejadian</th>
                <th>Biaya di Jamin</th>
                <th>Plafon</th>
                <th>Jumlah di Bayar</th>
                <th>Tgl. Pulang</th>
            </tr>
        </tfoot>
    </table>
</div>
<script>
    $(document).ready(function(){
        initDatepicker({ fromSel: '#tglStartR', toSel: '#tglEndR', yearRange: '-100:+1' });
    });
</script>
