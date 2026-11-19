<?php
use App\Models\Mapp;
use App\Models\Mlap;
use App\Models\Mrajal;
use App\Models\Mranap;
use App\Libraries\Lsimrs;
use App\Libraries\Lapp;
$this->request = \Config\Services::request();
$this->mapp = new Mapp();
$this->mlap = new Mlap();
$this->mrajal = new Mrajal();
$this->mranap = new Mranap();
$this->simrs = new Lsimrs();
$this->lapp = new Lapp();
$this->db = db_connect();
?>
<?= $this->extend('tpl/main') ?>
<?= $this->section('content') ?>
<section class="content">
  <div class="card card-outline card-info">
    <div class="card-header">
      <h3 class="card-title">Diagnosa Medis</h3>

      <?=card_element()?>
    </div>
    <div class="card-body">
    
     <form method="post" name="cari" id="cari">
        <div class="row match-height">
          
          <div class="col-2">
              <?php echo text_date('txttgl1', date('d-m-Y'), '10', '','[Tanggal 1]'); ?>
             
          </div>
           <div class="col-2">
             <?php echo text_date('txttgl2', date('d-m-Y'), '10', '','[Tanggal 2]'); ?>
          </div>
          <div class="col-3">
            <?php $array_item = ['Rawat Jalan/IGD'=>'3','Rawat Inap'=>'4'];
              echo radio_keyval('seljenis',3,$array_item,'');
              ?>
          </div>
          <div class="col-3">
            <button type="submit" name="save" id="save" class="btn btn-primary btn-sm"><i class="fa fa-filter"></i> Filter </button>
<button type="reset" name="reset" id="reset" class="btn btn-warning btn-sm" onclick="window.location = window.location.pathname;">Reset</button>
          </div>
        </div>
        
      </form>

      <div id="hasil"></div>

      
    </div>
  </div>
</section>
<?= $this->endSection() ?>
<?= $this->section('add_script') ?>
<script type="text/javascript">
$(document).ready( function () {
   <?=$add_js?>
   
 
    // Fungsi untuk load data otomatis (default tanggal yang sudah ada di form)
    function loadData() {
        // Disable tombol submit
        $('#save')
            .prop('disabled', true)
            .html('<i class="fa fa-spinner fa-spin"></i> Loading...');

        // Loading di #hasil
        $('#hasil').html(
            '<div class="text-center p-3">' +
                '<i class="fa fa-spinner fa-spin fa-2x"></i><br>' +
                'Sedang memproses data...' +
            '</div>'
        );

        $.ajax({
            url: '<?= base_url('rekammedis/get_diagnosa_medis') ?>', 
            type: 'POST',
            data: $('#cari').serialize(),
            dataType: 'html',

            success: function (response) {
                $('#hasil').html(response);
            },

            error: function (xhr, status, error) {
                $('#hasil').html(
                    '<div class="alert alert-danger">' +
                        '<strong>Error:</strong> ' + error +
                    '</div>'
                );
            },

            complete: function () {
                $('#save')
                    .prop('disabled', false)
                    .html('<i class="fa fa-filter"></i> Filter ');
            }
        });
    }

    $('#cari').on('submit', function (e) {
        e.preventDefault();
        loadData();
    });

    $('#cari').on('reset', function () {
        setTimeout(function () {
            loadData();
        }, 100);
    });

   
    loadData();


 $( "#txttgl1" ).datepicker({
    changeMonth: true,
    changeYear: true,
    dateFormat: "dd-mm-yy", 
    yearRange: "-1:+0",
    defaultDate: "+1w",
    changeMonth: true,
    numberOfMonths: 1,
    onClose: function( selectedDate ) {
    $( "#txttgl2" ).datepicker( "option", "minDate", selectedDate );
    }
  });
  $( "#txttgl2" ).datepicker({
    changeMonth: true,
    changeYear: true,
    dateFormat: "dd-mm-yy", 
    yearRange: "-1:+0",
    defaultDate: "+1w",
    changeMonth: true,
    numberOfMonths: 1,
    onClose: function( selectedDate ) {
    $( "#txttgl1" ).datepicker( "option", "maxDate", selectedDate );
    }
  });

});
</script>
<?= $this->endSection() ?>