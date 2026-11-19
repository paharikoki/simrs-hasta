<?= $this->extend('tpl/main') ?>
<?= $this->section('content') ?>
<style>
.btn-custom {
    outline: none;
    cursor: pointer;
    border: none;
    display: block;
    position: relative;
    font-size: 16px;
    font-weight: 300;
    color: #fff;
    text-transform: uppercase;
    letter-spacing: 2px;
    padding: 15px 80px;
    margin: 0 auto;
    border-radius: 20px;
}

.btn-success {
    background-color: 0 6px #ffffff45;
    box-shadow: 0 6px #1B371C;
}

.btn-success:hover {
    box-shadow: 0 4px #1B371C;
    top: 2px;
}

.btn-success:active {
    box-shadow: 0 0 #1B371C;
    top: 6px;
}

.card-loket {
    padding: 11px 0px;
    text-align: center;
    background: #004e96;
    color: #FFF;
    border-radius: 15px;

}

.title-loket {
    font-size: 22px;
    margin: 0;
}
</style>
<?php

use App\Models\Mapp;

$this->mapp = new Mapp();

use App\Libraries\Lapp;

$this->lapp = new Lapp();
$this->request = \Config\Services::request();

?>

<section class="content">
    <div class="card card-outline card-info">
        <div class="card-header">
            <h3 class="card-title">Display Antrian Farmasi</h3>
            <?= card_element() ?>
        </div>
        <div class="card-body" style="background-color:#0d2b49;">

            <?php foreach ($loket as $row) : ?>
            <div class="row mb-3">
                <div class="col-md-8">
                    <div class="card-loket">
                        <p class="title-loket"><?= $row['NAME'] ?>, Pendaftaran - <?= $row['TYPE'] ?></p>

                    </div>
                </div>
                <div class="col-md-4">
                    <button class="btn-custom btn-success btn-block btn-print" data-loket="<?= $row['ID'] ?>">
                        Anrian Ke P-<span id="nomor_antrian<?= $row['ID'] ?>"
                            data-nomor=" <?= (isset($row['NOMOR']) ? $row['NOMOR'] + 1 : 1); ?>"><?= (isset($row['NOMOR']) ? $row['NOMOR'] + 1 : 1); ?></span>
                    </button>
                </div>
            </div>
            <?php endforeach; ?>

        </div>
    </div>
</section>

<?= $this->endSection() ?>

<?= $this->section('add_script') ?>
<script type="text/javascript">
$(document).ready(function() {
    $('.btn-print').click(function() {
        const loket_id = $(this).data('loket');
        const url = "<?= base_url('antrian/create_antrian_farmasi') ?>";
        let nomor = $('#nomor_antrian' + loket_id).data('nomor');
        $('#nomor_antrian' + loket_id).data('nomor', parseInt(nomor) + 1);
        $('#nomor_antrian' + loket_id).text(parseInt(nomor) + 1);
        var request = $.ajax({
            url: url,
            type: "POST",
            data: {
                loket_id: loket_id
            },
            dataType: "json"
        });

        request.done(function(result) {
            var myWindow = window.open(
                `<?= base_url('antrian/print_antrian_farmasi/') ?>?antrian_id=${result.antrian_id}`,
                "MsgWindow", "width=500,height=700");
        });

        request.fail(function(jqXHR, textStatus) {
            alert("Request failed: " + textStatus);
        });
    })
}); /* e: doc ready */
</script>
<?= $this->endSection() ?>