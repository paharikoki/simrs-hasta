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
    <?php echo $this->lapp->menu_emr($menuid,$current); $jenis_layanan = '3'; $modul_name=basename(str_replace('\\', '/', service('router')->controllerName()));?> 
						 <h5 class="pt-3 border-bottom">SKD Istirahat ( Surat Keterangan Sakit )</h5>
<?php
if ($this->request->getGet('mod')=='edit' && $this->request->getGet('idt')) {
  $q = $this->mrajal->qskd('t_skd_istirahat', $idxpasien,$this->request->getGet('idt'));
  if ($q->getNumRows() > 0) {
      $r = $q->getRowArray();
      $idt = $r['ID'];
      $TANGGAL = date('d-m-Y', strtotime($r['TANGGAL']));
      $TGL1 = date('d-m-Y', strtotime($r['TGL1']));
      $TGL2 = date('d-m-Y', strtotime($r['TGL2']));
      $LAMA = $r['LAMA'];
      $KDDOKTER = $r['KDDOKTER'];

     
      
  }  
 
} else {
  $idt = '';
  $TANGGAL = date('d-m-Y');
  $TGL1 = date('d-m-Y');
  $TGL2 = date('d-m-Y');
  $LAMA = '';
  $KDDOKTER = session()->get('idp');
}

?>
              <form method="post" role="form" name="formskd" id="formskd" action="<?=base_url(cleanteks($modul_name).'/save_skd_sakit')?>">
                <?=hidden_('txtidxdaftar',$idxdaftar) ?>
                <?= hidden_('txtidxpasien', $idxpasien) ?>
                <?= hidden_('txtjenis_layanan',@$jenis_layanan) ?>
                <?= hidden_('txtidruang', @$idkamar) ?>
                <?=hidden_('txtnott',@$nott)?>
                <?= hidden_('txtbaru', @$this->request->getGet('baru')) ?>
                <?= hidden_('txtID', @$idt) ?>
              <?php include(APPPATH.'Views/rajal/forms/fskd_sakit.php'); ?>
               <?php
        $button = btn_submit_small();
        echo $button;
        ?> 
             </form> <p>&nbsp;</p>

             <h5>Data</h5>
             <?php $qskd = $this->mrajal->qskd('t_skd_istirahat',$idxpasien); 
             if ($qskd->getNumRows() > 0 ) {
              
            
             ?>
              <table class="table table-bordered table-striped table-hover" width="100%">
                <thead>
                  <tr class="bg-gradient-lightblue">
                    <th width="5%">No</th>
                    <th width="10%">Tanggal Surat</th>
                    <th width="25%">Dokter Pemeriksa</th>
                    <th width="20%">Tanggal Istirahat</th>
                    <th width="15%">Lama Istirahat ( hari )</th>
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
                    <td width="10%"><?=$rskd['TANGGAL']?></td>
                    <td width="25%"><?=$this->simrs->get_nama_karyawan($rskd['KDDOKTER'])?></td>
                    <td width="20%"><?=$rskd['TGL1']?> s/d <?=$rskd['TGL2']?></td>
                    <td width="15%"><?=$rskd['LAMA']?></td>
                    <td width="15%"><?=$this->simrs->get_nama_karyawan($rskd['CREATED_BY'])?> <span class="text-xs text-muted"> (<?=$rskd['CREATED_DATE']?>)</span></td>
                    <td width="10%">
                    <?php if ($rskd['CREATED_BY'] == session()->get('idp')) { ?>  
                    <a href="<?=base_url(cleanteks($modul_name).'/skd_sakit?idx='.$rskd['IDXDAFTAR'].'&idp='.$rskd['IDXPASIEN'].'&baru='.$this->request->getGet('baru').'&mod=edit&idt='.$rskd['ID'])?>" title="Edit Data" class="btn btn-xs btn-info"><i class="fas fa-pen" ></i></a>
                    <button type="button" class="btn btn-xs btn-danger" title="Hapus Data"  id="btnhapus" data-kode="<?=$rskd['ID']?>"><i class="fas fa-times"></i></button> 
                    <?php } ?>
                    <a href="<?php echo base_url().'prints/print_skd_sakit?idx='.$rskd['IDXDAFTAR'].'&idp='.$rskd['IDXPASIEN'].'&idt='.$rskd['ID'].'&print=ok'; ?>" title="Cetak SKD Sakit" target="_blank" class="btn btn-xs btn-default"><i class="fas fa-print" ></i> Cetak</a>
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

  function parseTanggalIndonesia(tanggal) {
    if (!tanggal) {
      return null;
    }

    var bagian = tanggal.split('-');
    if (bagian.length !== 3) {
      return null;
    }

    var hari = parseInt(bagian[0], 10);
    var bulan = parseInt(bagian[1], 10) - 1;
    var tahun = parseInt(bagian[2], 10);
    var hasil = new Date(tahun, bulan, hari);

    if (
      hasil.getFullYear() !== tahun ||
      hasil.getMonth() !== bulan ||
      hasil.getDate() !== hari
    ) {
      return null;
    }

    return hasil;
  }

  function hitungLamaIstirahat() {
    var tgl1 = parseTanggalIndonesia($('#txttgl1').val());
    var tgl2 = parseTanggalIndonesia($('#txttgl2').val());

    if (!tgl1 || !tgl2) {
      $('#txtlama').val('');
      return;
    }

    var selisihWaktu = tgl2.getTime() - tgl1.getTime();
    var selisihHari = Math.floor(selisihWaktu / (1000 * 60 * 60 * 24));

    if (selisihHari < 0) {
      $('#txtlama').val('');
      return;
    }

    $('#txtlama').val(selisihHari + 1);
  }
	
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
    hitungLamaIstirahat();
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
    hitungLamaIstirahat();
    }
  });

  $('#txttgl1, #txttgl2').on('change keyup', function() {
    hitungLamaIstirahat();
  });

  hitungLamaIstirahat();

   $('button#btnhapus').on('click',  function () {
	 	if(confirm('Apakah kamu mau menghapus data ini?')){
      var kode 	= $(this).data('kode');
			$.post('<?=base_url('rawatjalan/skd_sakit_del')?>',{kode:kode},function(){
			window.location="<?=base_url('rawatjalan/skd_sakit?idx='.$this->request->getGet('idx').'&idp='.$this->request->getGet('idp').'&baru='.$this->request->getGet('baru').'')?>";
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
