<?php
use App\Models\Mapp;
use App\Models\Mrajal;
use App\Libraries\Lsimrs;
use App\Libraries\Lapp;
use App\Libraries\Lfarmasi;
$this->request = \Config\Services::request();
$this->mapp = new Mapp();
$this->mrajal = new Mrajal();
$this->simrs = new Lsimrs();
$this->lapp = new Lapp();
$this->lfarmasi = new Lfarmasi();
?>
<?= $this->extend('tpl/main') ?>


<?= $this->section('content') ?>
<?php include(APPPATH.'Views/rajal/inc.pasien_bar.php'); ?>
<section class="content">
  <div class="card card-outline card-info">
    <div class="card-header">
      <h3 class="card-title">E-MEDICAL RECORD RAWAT JALAN</h3>
      <?=card_element()?>
    </div>
    <div class="card-body">
    <?php echo $this->lapp->menu_emr($menuid,$current); $koderm = 'RJ'; $jenis_layanan=3; ?> 
						 <h5 class="pt-3 border-bottom">E-resep <a class="btn btn-sm btn-info" href="<?=base_url()?>rawatjalan/eresep?idx=<?= trim($this->request->getGet('idx')) ?>&idp=<?= trim($this->request->getGet('idp')) ?>"><i class="fa fa-plus"></i> Tulis Resep</a></h5>
             <?php 
if ($this->request->getGet('mod') && $this->request->getGet('mod')=='edit_resep' && session()->get('idprofesi') == 4) {
    $teks = '<i class="fa fa-minus"> </i> Edit Resep	 Obat'; 

    $coll	='';
  
  } else {
    $teks =  '<i class="fa fa-plus"> </i> Tulis Resep Obat';
    $coll	='collapsed-card';
  }
?>
						<section id="adddata" class="content pt-4">
    <div class="card <?=$coll?> card-outline card-secondary">
    <div class="card-header">
      <h3 class="card-title font-weight-bold"><a data-card-widget="collapse" style="cursor:pointer;"><?=$teks?></a></h3>
     
    </div>
     
    
    <div class="card-body">
<?php 
	if ($idcarabayar == '2') {
		echo '<div class="p-2 text-bold alert alert-danger" role="alert">Pasien BPJS Biaya Obat Maksimal Rp. 75.000</div>';
	}
?>
     <form name="myform1" id="myform1" method="post" action="<?=base_url('rawatjalan/save_eresep')?>"> 
					<?=hidden_('txtidxdaftar',$idxdaftar)?>
					<?=hidden_('txtidxpasien',$idxpasien)?>
					<?=hidden_('txtidkamar',$idkamar)?>
					<?=hidden_('txtjenis_layanan', $jenis_layanan)?>
					<?=hidden_('txtkelas',$kelas)?>	
			 		<?=hidden_('baru',trim($this->request->getGet('baru')))?>	
			 		<?=hidden_('txtkode_rm',$koderm)?> 
          <?=hidden_('txtnorawat',$norawat)?> 
			
<?php
$id = '';	
$tanggal_diag = date('YmdHi');	
$khash = enc_dec(1,$idxdaftar.session()->get('idp').$koderm.$tanggal_diag);
$khash = str_replace('+','',$khash);
$mod = ($this->request->getGet('mod') && $this->request->getGet('mod')=='edit_resep')?'1':'';
$khash = ($this->request->getGet('mod') && $this->request->getGet('mod')=='edit_resep')?trim($this->request->getGet('khash')):$khash;
?>
			 <?=hidden_('txtmod',$mod)?>
			 <?=hidden_('txtkhash',$khash)?>
			  <?=hidden_('txtID',$id)?>

			<div class="text-right pt-2 pb-2">
        <?php
					$button = btn_submit_small();
			 		if (  session()->get('idprofesi') =='3' OR session()->get('idprofesi') =='4' OR session()->get('idprofesi') == '6' ) {
            echo $button;
          } else {
            echo '';
          }

        ?>
      </div>  
        <?php include (APPPATH."Views/rajal/forms/feresep_new.php"); ?> 
			<div class=" pt-2 pb-2">
        <?php
          $button = btn_submit_small();
          if ( session()->get('idprofesi') =='3' OR session()->get('idprofesi') =='4' OR session()->get('idprofesi') == '6' ) {
            echo $button;
          } else {
            echo '';
          }

        ?>
      </div>  
     </form>


    </div>
  </div>
</section>
						
          <?php include (APPPATH."Views/rajal/forms/inc.list_eresep.php"); ?>

		
        </div>
        </div>
      </section>
<?= $this->endSection() ?>
<?= $this->section('add_script') ?>
<link href="<?=PLUGIN_URL?>jquery-ui/jquery-ui-timepicker-addon.min.css" rel="stylesheet" type="text/css">
<script src="<?=PLUGIN_URL?>jquery-ui/jquery-ui-timepicker-addon.min.js"></script> 
<script type="text/javascript">
<?php include(APPPATH.'Views/rajal/inc.js_eresep.php'); ?>

$('#tbllist td').on('click', 'a#delresep', function () {
	 	if(confirm('Apakah kamu ingin menghapus data ini?')){
      var khash 	= $(this).attr('khash');
      var idx	= $(this).attr('idx');
			$.post('<?=base_url('browse/eresep_del')?>',{khash:khash,idx:idx},function(){
			  window.location="<?=base_url('rawatjalan/eresep?idx='.$this->request->getGet('idx').'&idp='.$this->request->getGet('idp').'&baru='.$this->request->getGet('baru').'')?>";
		  });
	 	} 
});
</script>

<?= $this->endSection() ?>