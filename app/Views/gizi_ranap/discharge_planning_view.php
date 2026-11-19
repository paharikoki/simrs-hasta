<?php
use App\Models\Mapp;
use App\Models\Mrajal;
use App\Models\Mranap;
use App\Libraries\Lsimrs;
use App\Libraries\Lapp;
$this->request = \Config\Services::request();
$this->mapp = new Mapp();
$this->mrajal = new Mrajal();
$this->mranap = new Mranap();
$this->simrs = new Lsimrs();
$this->lapp = new Lapp();
$this->db = db_connect();
?>
<?= $this->extend('tpl/main') ?>
<?= $this->section('content') ?>
<?php include(APPPATH.'Views/gizi_ranap/inc.pasien_bar.php'); ?>
<section class="content">
  <div class="card card-outline card-info">
    <div class="card-header">
      <h3 class="card-title">E-MEDICAL RECORD GIZI RAWAT INAP</h3>
      <?=card_element()?>
    </div>
    <div class="card-body">
    <?php echo $this->lapp->menu_emr(653,$current); ?> 
    <?php
$koderm = 'RM-14a';		
echo 	 '<h5 class="pt-3 border-bottom">Discharge Planning ('.$koderm.')</h5>';		
if ($this->request->getGet('mod')==='edit' && $this->request->getGet('id')) {
  $id = enc_dec(2, $this->request->getGet('id')); 
  $judul = '<i class="fa fa-edit"></i> Edit';
  $collapse = '';
 $qk = $this->mranap->qdischarge_planning($id,$idp='',$idx='');
  $total_rows = $qk->getNumRows();
if ($total_rows > 0) {
$rk = $qk->getResultArray();
$id = $rk[0]['ID'];
$idxdaftar = $rk[0]['IDXDAFTAR'];
$idxpasien = $rk[0]['IDXPASIEN'];
$tgl= $rk[0]['TANGGAL'];	
$PROFESI = $rk[0]['PROFESI'];
$catatan = $rk[0]['CATATAN'];
$IDKARYAWAN = $rk[0]['IDKARYAWAN'];
$created_by =  $rk[0]['CREATED_BY'];	

}

} else {
 $judul = '<i class="fa fa-plus"></i> Tambah Data';
$collapse = 'collapsed-card';
$id =  $catatan =  ''; $PROFESI = session()->get('idprofesi');
$IDKARYAWAN =  session()->get('idp');
$created_by = $total_rows = ''; 
$tgl = date('Y-m-d H:i');
}
?>		

<section id="adddata" class="content pt-2">
    <div class="card <?=$collapse?> card-outline card-secondary" id="add">
    <div class="card-header">
      <div class="card-title font-weight-bold"><a data-card-widget="collapse" style="cursor:pointer;"><?=$judul?></a>  </div>
     
  
    </div>    
    <div class="card-body">
     <form method="post" name="myform" id="myform" action="<?=base_url()?>giziranap/save_discharge">
        <?=hidden_('txtidxdaftar',$idxdaftar)?>
        <?=hidden_('txtidxpasien',$idxpasien)?>
      	<?=hidden_('txtidruang',$idkamar)?>
		    <?=hidden_('txtnott',$nott)?> 
        <?=hidden_('txtID', $id)?>
        <?=hidden_('txtjenis_layanan', '4')?>		
        <?=hidden_('txtida',$ida)?>
      <?php
      include (APPPATH."Views/ranap/forms/fdischarge_planning.php");
     ?>
    		<div class="box-footer pt-2 pb-2">
        <?php
        $button = btn_submit_small();
        //echo $button;

        if ( $total_rows > 0 ) {
          if ( $created_by == session()->get('idp') ) {
            echo $button;
          } else {
            echo '';
          }
        } else  {
          
            echo $button;
         
        }
        ?>
						</div>
 </form>
    </div>
  </div>
</section>

 <h5 class="pt-3 border-bottom">Data Discharge Planning</h5>
	<?php
	 $qlist = $this->mranap->qdischarge_planning($id=0,$idxpasien,$idxdaftar);
	 if ( $qlist->getNumRows() > 0 )	 {				
	?>
  <div class="text-right p-3">
    <a href="<?=base_url('giziranap/print_discharge?ida='.$ida.'&print=ok')?>" class="btn btn-xs btn-default" target="_blank"><i class="fa fa-print"></i> Print</a>
  </div>					
 <table width="100%" class="table table-bordered table-hover table-striped" id="datalist">
  <thead>
    <tr class="bg-teal">
		<td width="20%">Tanggal & Jam</td>
		<td width="15%">Profesi</td>
    <td width="50%">Catatan</td>
		<td width="15%">Nama & Tanda Tangan</td>
	  </tr>
	</thead>	
	<tbody>
		<?php
		foreach ($qlist->getResultArray() as $rlist) :
		?>
   	<tr>
       	<td><?php echo dateformatindo($rlist['TANGGAL'],92);
				 if ( $rlist['CREATED_BY'] == session()->get('idp') ) {
           	echo '<br><a href="'.base_url().'giziranap/discharge_planning?ida='.$ida.'&mod=edit&id='.enc_dec(1,$rlist['ID']).'" class="btn btn-xs btn-info" title="Edit Data"><i class="fa fa-edit"></i></a>  &nbsp;';
						echo '<a href="#" id="btndel" kode="'.enc_dec(1,$rlist['ID']).'" class="btn btn-xs btn-danger" title="Hapus Data"><i class="fa fa-times"></i></a>';
					  
         } 
	
				 ?></td>
		<td><?php echo $this->mapp->getprofesi($rlist['PROFESI']); ?></td>
    <td><?=$rlist['CATATAN']?></td>
	  <td align="center"><?php	echo '<p>'.$this->simrs->dsp_ttd_large($rlist['IDKARYAWAN']).'</p>';			 
      echo '('.$this->simrs->get_nama_karyawan($rlist['IDKARYAWAN']).')'; ?>
		</td>
     
    </tr>
		 <?php endforeach; ?>
  </tbody>
</table>
	<?php 
	} else {
		echo '<h5 class="pt-2 text-md text-danger">Belum Ada Data</h5>';	
	}
	?>	
            
    </div>
  </div>
</section>
<?= $this->endSection() ?>
<?= $this->section('add_script') ?>
<link href="<?=PLUGIN_URL?>jquery-ui/jquery-ui-timepicker-addon.min.css" rel="stylesheet" type="text/css">
		<script src="<?=PLUGIN_URL?>jquery-ui/jquery-ui-timepicker-addon.min.js"></script> 
		<script type="text/javascript" src="<?=PLUGIN_URL?>moment/moment-timezone-with-data.min.js"></script>
<script>
    function toTimeZone(time, zone) {
    var format = 'HH:mm:ss';
    return moment(time, format).tz(zone).format(format);
}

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

  $( "#txttgl" ).datetimepicker({
changeMonth: true,
changeYear: true,
yearRange: "-2:+1",
dateFormat: "yy-mm-dd",
timeFormat: "HH:mm"
});
	
$('form#myform').validate();


$('#datalist td').on('click', 'a#btndel', function () {
	 	if(confirm('Apakah kamu ingin menghapus data ini?')){
      var kode 	= $(this).attr('kode');
			$.post('<?=base_url('giziranap/del_discharge')?>',{kode:kode},function(){
			window.location="<?=base_url('giziranap/discharge_planning?ida='.$this->request->getGet('ida').'')?>";
		});
	 	} 
    })        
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