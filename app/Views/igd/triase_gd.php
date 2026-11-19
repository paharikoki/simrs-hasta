<?php
use App\Models\Mapp;
use App\Models\Mrajal;
use App\Libraries\Lsimrs;
use App\Libraries\Lapp;
$this->request = \Config\Services::request();
$this->mapp = new Mapp();
$this->mrajal = new Mrajal();
$this->simrs = new Lsimrs();
$this->lapp = new Lapp();
$this->db = db_connect();
?>
<?= $this->extend('tpl/main') ?>
<?= $this->section('content') ?>
<script src="<?=PLUGIN_URL?>ckeditor/ckeditor.js"></script>
<?php include(APPPATH.'Views/igd/inc.pasien_bar.php'); ?>
<section class="content">
  <div class="card card-outline card-info">
    <div class="card-header">
      <h3 class="card-title">E-MEDICAL RECORD GAWAT DARURAT</h3>
      <?=card_element()?>
    </div>
    <div class="card-body">
    <?php echo $this->lapp->menu_emr($menuid,$current); ?> 
						 <h5 class="pt-3 border-bottom">Triase Gawat Darurat</h5>
<?php
           
    $diag_qry = $this->db->query( "select * from t_triase_igd  where IDXDAFTAR='" . $idxdaftar . "' and STATUSID='1'" );
    foreach ( $diag_qry->getResult('array') as $dvd );
    $total_rows = count($diag_qry->getResult());
    $idxterapi = !empty( $dvd[ 'IDXTERAPI' ] ) ? $dvd[ 'IDXTERAPI' ] : '';
    $TANGGAL_MASUK = !empty( $dvd[ 'TANGGAL_MASUK' ] ) ? $dvd[ 'TANGGAL_MASUK' ] : date( 'Y-m-d H:i:s' );
    $CREATED_BY = !empty( $dvd[ 'CREATED_BY' ] ) ? $dvd[ 'CREATED_BY' ] : '';
    $JAM_MULAI = !empty( $dvd[ 'JAM_MULAI' ] ) ? $dvd[ 'JAM_MULAI' ] : date( 'Y-m-d H:i:s' );
    $JAM_SELESAI = !empty( $dvd[ 'JAM_SELESAI' ] ) ? $dvd[ 'JAM_SELESAI' ] : '';
    $JENIS_KEGAWATAN = !empty( $dvd[ 'JENIS_KEGAWATAN' ] ) ? $dvd[ 'JENIS_KEGAWATAN' ] : '';
    $TRANSPORTASI = !empty( $dvd[ 'TRANSPORTASI' ] ) ? $dvd[ 'TRANSPORTASI' ] : $transportasi;
    $TEKANAN_DARAH = !empty( $dvd[ 'TEKANAN_DARAH' ] ) ? $dvd[ 'TEKANAN_DARAH' ] : '';
		$TEKANAN_DARAH_DIASTOLE = !empty( $dvd[ 'TEKANAN_DARAH_DIASTOLE' ] ) ? $dvd[ 'TEKANAN_DARAH_DIASTOLE' ] : '';
    $NADI = !empty( $dvd[ 'NADI' ] ) ? $dvd[ 'NADI' ] : '';
    $SUHU = !empty( $dvd[ 'SUHU' ] ) ? $dvd[ 'SUHU' ] : '';
    $PERNAFASAN = !empty( $dvd[ 'PERNAFASAN' ] ) ? $dvd[ 'PERNAFASAN' ] : '';
    $SPO2 = !empty( $dvd[ 'SPO2' ] ) ? $dvd[ 'SPO2' ] : '';
    $GDS = !empty( $dvd[ 'GDS' ] ) ? $dvd[ 'GDS' ] : '';
    $KEADAAN_UMUM = !empty( $dvd[ 'KEADAAN_UMUM' ] ) ? $dvd[ 'KEADAAN_UMUM' ] : '';
    $GCS = !empty( $dvd[ 'GCS' ] ) ? $dvd[ 'GCS' ] : '';
    $KELUHAN_UTAMA = !empty( $dvd[ 'KELUHAN_UTAMA' ] ) ? $dvd[ 'KELUHAN_UTAMA' ] : '';
    $JENIS_PELAYANAN = !empty( $dvd[ 'JENIS_PELAYANAN' ] ) ? $dvd[ 'JENIS_PELAYANAN' ] : '';
    $ALERGI = !empty( $dvd[ 'ALERGI' ] ) ? $dvd[ 'ALERGI' ] : '';
    $P1 = !empty( $dvd[ 'P1' ] ) ? $dvd[ 'P1' ] : '';
    $P2 = !empty( $dvd[ 'P2' ] ) ? $dvd[ 'P2' ] : '';
    $P3 = !empty( $dvd[ 'P3' ] ) ? $dvd[ 'P3' ] : '';
    $P4 = !empty( $dvd[ 'P4' ] ) ? $dvd[ 'P4' ] : '';
    $P5 = !empty( $dvd[ 'P5' ] ) ? $dvd[ 'P5' ] : '';
    $P0 = !empty( $dvd[ 'P0' ] ) ? $dvd[ 'P0' ] : '';
    $KETERANGAN = !empty( $dvd[ 'KETERANGAN' ] ) ? $dvd[ 'KETERANGAN' ] : '';
    $KEPUTUSAN = !empty( $dvd[ 'KEPUTUSAN' ] ) ? $dvd[ 'KEPUTUSAN' ] : '';
    $JAM_KEPUTUSAN = !empty( $dvd[ 'JAM_KEPUTUSAN' ] ) ? dateformatindo( $dvd[ 'JAM_KEPUTUSAN' ], 92 ) : '';
    $SPESIALIS = !empty( $dvd[ 'SPESIALIS' ] ) ? $dvd[ 'SPESIALIS' ] : '';
    $NADI_NOTE = !empty( $dvd[ 'NADI_NOTE' ] ) ? $dvd[ 'NADI_NOTE' ] : '';

    if ( $total_rows > 0 ) {
      ?>
    <div class="text-right pb-1 pr-2"><a href="<?=base_url()?>igd/print_triase?idx=<?=$idxdaftar?>&idp=<?=$idxpasien?>&print=ok" target="_blank">
      <?=btn_print_small('btncetak','Cetak Triase')?>
      </a> </div>
    <?php } ?>
    <form method="post" name="form_triase" id="form_triase" action="<?=base_url('igd/save_triase_igd')?>" >
      <?=hidden_('txtidxdaftar',$idxdaftar)?>
      <?=hidden_('txtidxpasien',$idxpasien)?>
      <?=hidden_('txtidxterapi',$idxterapi)?>
      <?=hidden_('txtjam_mulai',$JAM_MULAI)?>
			 
        <?php include (APPPATH.'Views/igd/forms/ftriase_gd.php'); ?>
      <div class="p-2 text-left sticky-save-button">
      <?php
        $button = btn_submit_small();
        //echo $button;

        if ( $total_rows > 0 ) {
          if ( $CREATED_BY == session()->get( 'idp' ) ) {
            echo $button;
          } else {
            echo '';
          }
        } else if ( $total_rows == 0 ) {
          if ( session()->get('idprofesi') != '' ) {
            echo $button;
          } else {
            echo '';
          }
        }
        ?>
      </div>
    </form>
   <p>&nbsp;</p>

            
    </div>
  </div>
</section>
<?= $this->endSection() ?>
<?= $this->section('add_script') ?>
<link href="<?=PLUGIN_URL?>jquery-ui/jquery-ui-timepicker-addon.min.css" rel="stylesheet" type="text/css">
<script src="<?=PLUGIN_URL?>jquery-ui/jquery-ui-timepicker-addon.min.js"></script> 
<script type="text/javascript">
$(document).ready( function () {
   <?=$add_js?>
   $.ajaxSetup({
  async: true,
	cache: true 
 });
	
  $('a.dropdown-toggle').each(function() {
    if (!$(this).siblings('.dropdown-menu').length) {
      $(this).removeClass('dropdown-toggle');
      $(this).removeAttr('data-toggle');
    }
  });
  <?php
 /* validate for checkbox with Lain-lain */
$_arrcek_lain = array("#txtselp1"=>"selp1","#txtselp2"=>"selp2","#txtselp3"=>"selp3","#txtselp4"=>"selp4","#txtselp5"=>"selp5","#txtselp0"=>"selp0","#txtselkeputusan"=>"selkeputusan","#txtselspesialis"=>"selspesialis");
foreach ($_arrcek_lain as $idtext => $kelasnya ) {
?>
$('input#<?=$kelasnya?>[value="Lain-lain"]').change(function() {
      if ($(this).is(':checked')) {
        $('<?=$idtext?>').addClass('required');
      } else {
        $('<?=$idtext?>').removeClass('required');
      }
    });
<?php  
} ?>

<?php
 /* validate for radio ya / tidak with text */
$_arrcek_ya = array("#txtalergi"=>"selalergi");
foreach ($_arrcek_ya as $idtext => $kelasnya ) {
?>
$('input#<?=$kelasnya?>').click(function(){
var val = $('input#<?=$kelasnya?>:checked');
if (val.val()=='1') {
    $('<?=$idtext?>').addClass('required');
    } else {
    $('<?=$idtext?>').removeClass('required');
    }
});
<?php  
} ?>		
/* e : radio with text */

<?php
 /* validate for radio ya / tidak with text */
$_arrcek_ya = array("#txttransportasi"=>"seltransportasi");
foreach ($_arrcek_ya as $idtext => $kelasnya ) {
?>
$('input#<?=$kelasnya?>').on('change click',function(){
var val = $('input#<?=$kelasnya?>:checked');
if (val.val()=='Lainnya') {
    $('<?=$idtext?>').addClass('required');
    } else {
    $('<?=$idtext?>').removeClass('required');
    }
});
<?php  
} ?>		
/* e : radio with text */

$('#form_triase').validate({
ignore: [],
debug : false,
rules: {
        txtkeluhan_utama: { 
          required: function(){CKEDITOR.instances.txtkeluhan_utama.updateElement();}
        }
				
},
messages : {
txtkeluhan_utama: { required: "Harus Diisi"}
},
errorPlacement: function(error, element) 
  {
    if (element.attr("name")=="txtkeluhan_utama") 
      {
        error.insertBefore("textarea#txtkeluhan_utama");
      } else {
      error.insertAfter(element);
    }
	}
})

$( "#txttgl_masuk,#txttgl_keputusan" ).datetimepicker({
changeMonth: true,
changeYear: true,
yearRange: "-2:+1",
dateFormat: "dd-mm-yy",
timeFormat: "HH:mm"
});
   <?php
$message=session()->get('message');
if ($message!='') { ?>
  toastr.options.positionClass = 'toast-bottom-full-width'; 
  toastr.success('<?=$message?>');
<?php }
?> 
}); /* e: doc ready */
</script>
<?= $this->endSection() ?>