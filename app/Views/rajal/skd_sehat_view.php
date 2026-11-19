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
						 <h5 class="pt-3 border-bottom">SKD Sehat</h5>
<?php
if ($this->request->getGet('mod')=='edit' && $this->request->getGet('idt')) {
  $q = $this->mrajal->qskd('t_skd_sehatfisik', $idxpasien,$this->request->getGet('idt'));
  if ($q->getNumRows() > 0) {
      $r = $q->getRowArray();
      $idt = $r['ID'];
      $TANGGAL = date('d-m-Y', strtotime($r['TANGGAL']));
      $KDDOKTER = $r['KDDOKTER'];
      $NOMER = $r['NOMER'];
      $KETERANGAN = $r['KETERANGAN'];
      $GOLDARAH = $r['GOLDARAH'];
      $TB = $r['TB'];
      $BB = $r['BB'];
      $BUTAWARNA = $r['BUTAWARNA'];

  }  

} else {
  $idt = '';
  $TANGGAL = date('d-m-Y');
  $KDDOKTER = session()->get('idp');
}

?>              
        <form method="post" role="form" name="formskd" id="formskd" action="<?=base_url(cleanteks($modul_name).'/save_skd_sehat')?>">
                <?=hidden_('txtidxdaftar',$idxdaftar) ?>
                <?= hidden_('txtidxpasien', $idxpasien) ?>
                <?= hidden_('txtjenis_layanan',$jenis_layanan) ?>
                <?= hidden_('txtbaru', @$this->request->getGet('baru')) ?>
                <?= hidden_('txtidruang', @$idkamar) ?>
                <?=hidden_('txtnott',@$nott)?>
                <?= hidden_('txtID', @$idt) ?>
              <?php include(APPPATH.'Views/rajal/forms/fskd_sehat.php'); ?>
            
            <br><?=btn_submit_small()?>
             </form> <p>&nbsp;</p>

             <h5>Data</h5>
              <?php $qskd = $this->mrajal->qskd('t_skd_sehatfisik',$idxpasien); 
             if ($qskd->getNumRows() > 0 ) {
              
            
             ?>
              <table class="table table-bordered table-striped table-hover" width="100%">
                <thead>
                  <tr class="bg-gradient-lightblue">
                    <th width="5%">No</th>
                    <th width="15%">Tanggal Surat</th>
                    <th width="20%">Dokter Pemeriksa</th>
                    <th width="20%">Tujuan</th>
                    <th width="15%">Buta Warna</th>
                    <th width="15%">Dibuat Oleh</th>
                    <th width="10%"></th>
                  </tr>
                </thead>
                <tbody>
                <?php
                  $no=1;
                  foreach($qskd->getResultArray() as $rskd) {
                ?>
                   
                  <tr>
                    <td width="5%"><?=$no?></td>
                    <td width="15%"><?=date('d-m-Y', strtotime($rskd['TANGGAL']))?></td>
                    <td width="20%"><?=$this->simrs->get_nama_karyawan($rskd['KDDOKTER'])?></td>
                    <td width="20%"><?=$rskd['KETERANGAN']?></td>
                    <td width="15%"><?=$rskd['BUTAWARNA']==1?'Ya':'Tidak'?></td>
                    <td width="15%"><?=$this->simrs->get_nama_karyawan($rskd['CREATED_BY'])?> <span class="text-xs text-muted"> (<?=$rskd['CREATED_DATE']?>)</span></td>
                    <td width="10%">
                       <?php if ($rskd['CREATED_BY'] == session()->get('idp')) { ?>  
                    <a href="<?=base_url(cleanteks($modul_name).'/skd_sehat?idx='.$rskd['IDXDAFTAR'].'&idp='.$rskd['IDXPASIEN'].'&baru='.$this->request->getGet('baru').'&mod=edit&idt='.$rskd['ID'])?>" title="Edit Data" class="btn btn-xs btn-info"><i class="fas fa-pen" ></i></a>
                    <button type="button" class="btn btn-xs btn-danger" title="Hapus Data"  id="btnhapus" data-kode="<?=$rskd['ID']?>"><i class="fas fa-times"></i></button> 
                    <?php } ?>
                    <a href="<?php echo base_url().'prints/print_skd_sehat?idx='.$rskd['IDXDAFTAR'].'&idp='.$rskd['IDXPASIEN'].'&idt='.$rskd['ID'].'&print=ok'; ?>" title="Cetak SKD Sakit" target="_blank" class="btn btn-xs btn-default"><i class="fas fa-print" ></i> Cetak</a>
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

<script type="text/javascript">
$(document).ready( function () {
   <?=$add_js?>
   $.ajaxSetup({
  async: true,
	cache: true 
 });

 $("#formskd").validate();

  $('a.dropdown-toggle').each(function() {
    if (!$(this).siblings('.dropdown-menu').length) {
      $(this).removeClass('dropdown-toggle');
      $(this).removeAttr('data-toggle');
    }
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
			$.post('<?=base_url('rawatjalan/skd_sehat_del')?>',{kode:kode},function(){
			window.location="<?=base_url('rawatjalan/skd_sehat?idx='.$this->request->getGet('idx').'&idp='.$this->request->getGet('idp').'&baru='.$this->request->getGet('baru').'')?>";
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