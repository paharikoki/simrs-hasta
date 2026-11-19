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
<?php include(APPPATH.'Views/rajal/inc.pasien_bar.php'); ?>	
<section class="content">
  <div class="card card-outline card-info">
    <div class="card-header">
      <h3 class="card-title">E-MEDICAL RECORD RAWAT JALAN</h3>
      <?=card_element()?>
    </div>
    <div class="card-body">
    <?php echo $this->lapp->menu_emr($menuid,$current); $jenis_layanan=3; $modul_name=basename(str_replace('\\', '/', service('router')->controllerName()));?> 
					
						 <h5 class="pt-3 border-bottom">Surat Keterangan Kelahiran</h5>
            <?php
if ($this->request->getGet('mod')=='edit' && $this->request->getGet('idt')) {
  $q = $this->mrajal->qskd('t_skd_kelahiran', $idxpasien,$this->request->getGet('idt'));
  if ($q->getNumRows() > 0) {
      $r = $q->getRowArray();
      $idt = $r['ID'];
      $TANGGAL = date('d-m-Y', strtotime($r['TANGGAL']));
      $KDDOKTER = $r['KDDOKTER'];
      $NOMER = $r['NOMER'];
      $NAMA_AYAH = $r['NAMA_AYAH'];
      $NAMA_IBU = $r['NAMA_IBU'];
      $TGL_LAHIR = date('Y-m-d H:i', strtotime($r['TGL_LAHIR']));
      $NAMA_BAYI = $r['NAMA_BAYI'];
      $JENIS_KELAMIN = $r['JENIS_KELAMIN'];
      $ANAK_KE = $r['ANAK_KE']; 
      $STATUS_BAYI = $r['STATUS_BAYI'];
      $BB = $r['BB'];
      $PB = $r['PB'];
  }  

} else {
  $idt = '';
  $TANGGAL = date('d-m-Y');
  $KDDOKTER = session()->get('idp');
  $NAMA_IBU = '';
  $NAMA_AYAH = '';
  $STATUS_BAYI = 'Tunggal';
}

?> 
               <form method="post" role="form" name="formskd" id="formskd" action="<?=base_url(cleanteks($modul_name).'/save_skd_kelahiran')?>">
                  <?=hidden_('txtidxdaftar',$idxdaftar) ?>
                <?= hidden_('txtidxpasien', $idxpasien) ?>
                <?= hidden_('txtjenis_layanan',$jenis_layanan) ?>
                <?= hidden_('txtbaru', @$this->request->getGet('baru')) ?>
                 <?= hidden_('txtidruang', @$idkamar) ?>
                 <?=hidden_('txtnott',@$nott)?>
                <?= hidden_('txtID', @$idt) ?>
            <?php include(APPPATH.'Views/rajal/forms/fskd_kelahiran.php'); ?>
            
              <br><?=btn_submit_small()?>
             </form> <p>&nbsp;</p>

             <h5>Data</h5>
              <?php $qskd = $this->mrajal->qskd('t_skd_kelahiran',$idxpasien); 
             if ($qskd->getNumRows() > 0 ) {
              
            
             ?>
              <table class="table table-bordered table-striped table-hover" width="100%">
                <thead>
                  <tr class="bg-gradient-lightblue">
                    <th width="3%">No</th>
                    <th width="10%">Tanggal Surat</th>
                    <th width="15%">Dokter Pemeriksa</th>
                    <th width="15%">Nama Bayi</th>
                    <th width="15%">Nama Ayah / Ibu</th>
                    <th width="10%">Status Bayi</th>
                    <th width="7%">Anak Ke</th>
                    <th width="10%">BB / PB</th>
                    <th width="10%">Diinput Oleh</th>
                    <th width="10%"></th>
                  </tr>
                </thead>
                <tbody>
                <?php
                  $no=1;
                  foreach($qskd->getResultArray() as $rskd) {
                ?>
                   
                  <tr>
                    <td width="3%"><?=$no?></td>
                    <td width="10%"><?=date('d-m-Y', strtotime($rskd['TANGGAL']))?></td>
                    <td width="15%"><?=$this->simrs->get_nama_karyawan($rskd['KDDOKTER'])?></td>
                    <td width="15%"><?=$rskd['NAMA_BAYI']?> <span class="badge bagdge-sm badge-primary"><?=$rskd['JENIS_KELAMIN'] ?></span></td>
                    <td width="15%"><?=$rskd['NAMA_AYAH']?> / <?=$rskd['NAMA_IBU']?></td>
                    <td width="10%"><?=$rskd['STATUS_BAYI']?></td>
                    <td width="7%"><?=$rskd['ANAK_KE']?> </td>
                    <td width="10%"><?=$rskd['BB']?> gram / <?=$rskd['PB']?> cm</td>
                    <td width="10%"><?=$this->simrs->get_nama_karyawan($rskd['CREATED_BY'])?> <span class="text-xs text-muted"> (<?=$rskd['CREATED_DATE']?>)</span></td>
                    <td width="10%">
                       <?php if ($rskd['CREATED_BY'] == session()->get('idp')) { ?>  
                    <a href="<?=base_url(cleanteks($modul_name).'/skd_kelahiran?idx='.$rskd['IDXDAFTAR'].'&idp='.$rskd['IDXPASIEN'].'&baru='.$this->request->getGet('baru').'&mod=edit&idt='.$rskd['ID'])?>" title="Edit Data" class="btn btn-xs btn-info"><i class="fas fa-pen" ></i></a>
                    <button type="button" class="btn btn-xs btn-danger" title="Hapus Data"  id="btnhapus" data-kode="<?=$rskd['ID']?>"><i class="fas fa-times"></i></button> 
                    <?php } ?>
                    <a href="<?php echo base_url().'prints/print_skd_kelahiran?idx='.$rskd['IDXDAFTAR'].'&idp='.$rskd['IDXPASIEN'].'&idt='.$rskd['ID'].'&print=ok'; ?>" title="Cetak SKD Kelahiran" target="_blank" class="btn btn-xs btn-default"><i class="fas fa-print" ></i> Cetak</a>
                    </td>
                  </tr>
                   <?php
                    $no++;
                  }
                  ?>
                </tbody>  
              </table>
               <?php } else { ?>
                <div class="text-danger text-md">Belum ada data</div>
              <?php } ?>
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
  $("#formskd").validate();
  $( "#txttgl_lahir" ).datetimepicker({
    changeMonth: true,
    changeYear: true,
    yearRange: "-2:+1",
    dateFormat: "yy-mm-dd",
    timeFormat: "HH:mm"
    });



  $( "#txttgl_surat" ).datepicker({
    changeMonth: true,
    changeYear: true,
    dateFormat: "dd-mm-yy", 
    yearRange: "-1:+0",
    defaultDate: "+1w",
    changeMonth: true,
    numberOfMonths: 1

  });


   $('button#btnhapus').on('click',  function () {
	 	if(confirm('Apakah kamu mau menghapus data ini?')){
      var kode 	= $(this).data('kode');
			$.post('<?=base_url('rawatjalan/skd_kelahiran_del')?>',{kode:kode},function(){
			window.location="<?=base_url('rawatjalan/skd_kelahiran?idx='.$this->request->getGet('idx').'&idp='.$this->request->getGet('idp').'&baru='.$this->request->getGet('baru').'')?>";
		});
	 	} 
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