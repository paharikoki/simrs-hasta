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
?>
<?= $this->extend('tpl/main') ?>
<?= $this->section('content') ?>
<?php include(APPPATH.'Views/igd/inc.pasien_bar.php'); ?>
<section class="content">
  <div class="card card-outline card-info">
    <div class="card-header">
      <h3 class="card-title">E-MEDICAL RECORD GAWAT DARURAT</h3>
      <?=card_element()?>
    </div>
    <div class="card-body">
    <?php echo $this->lapp->menu_emr($menuid,$current); ?> 
						 <h5 class="pt-3 border-bottom">Pemberian Cairan </h5>
           	<?php
			if ($this->request->getGet('mod')==='edit' && $this->request->getGet('id')) {
				 $id = enc_dec(2, $this->request->getGet('id')); 
				$judul = '<i class="fa fa-edit"></i> Edit';
    $collapse = '';
				 $qk = $this->mrajal->qpemberian_cairan($id,$idxpasien,$idxdaftar);
				if ($qk->getNumRows() > 0) {
        $rk = $qk->getResultArray();
        $id = $rk[0]['ID'];
				$tgl= $rk[0]['TANGGAL'];	
				$jenis_cairan = $rk[0]['JENIS_CAIRAN'];
				$jumlah_tetes = $rk[0]['JUMLAH_TETES'];
				$jumlah_masuk = $rk[0]['JUMLAH_MASUK'];
				$petugas =  $rk[0]['PETUGAS_MEDIS'];	
				}
 			
			} else {
				 $judul = '<i class="fa fa-plus"></i> Tambah Data';
				$collapse = 'collapsed-card';
				$id = $nama_tindakan =  $jenis_cairan = $jumlah_tetes = $jumlah_masuk = '';
					$petugas = session()->get('idp');
				$tgl = date('Y-m-d H:i');
			}
			?>
        
						<section id="adddata" class="content pt-4">
    <div class="card <?=$collapse?> card-outline card-secondary">
    <div class="card-header">
      <h3 class="card-title font-weight-bold"><a data-card-widget="collapse" style="cursor:pointer;"><?=$judul?></a></h3>
     
    </div>
    <div class="card-body">
						<form method="post" name="myform1" id="myform1" action="<?=base_url('igd/save_pemberian_cairan')?>">
							
      <?=hidden_('txtidxdaftar',$idxdaftar)?>
      <?=hidden_('txtidxpasien',$idxpasien)?>
			<?=hidden_('txtID',$id)?>
      <table width="100%" class="table table-bordered table-hover">
  <tbody>
    <tr>
      <td width="15%">Tgl & Jam </td>
      <td width="85%"><?=text_date('txttgl_tindakan',$tgl,'20','col-4 required','')?></td>
    </tr>
    <tr>
      <td>Jenis Cairan/Darah</td>
      <td><?=text_('txtjenis_cairan',$jenis_cairan,'255','required','[Jenis Cairan / Darah]')?></td>
    </tr>
		 <tr>
      <td>Jumlah Tetesan (tpm)</td>
      <td><?=text_('txtjumlah_tetes',$jumlah_tetes,'10','required col-4','[Jumlah Tetesan]')?></td>
    </tr>
		<tr>
      <td>Jumlah yang sudah masuk (cc)</td>
      <td><?=text_('txtjumlah_masuk',$jumlah_masuk,'10','required col-4','[Jumlah yang sudah masuk]')?></td>
    </tr>
    <tr>
      <td>Petugas Medis</td>
      <td><?php 
				echo $this->simrs->get_karyawan_medis($petugas);
				?></td>
    </tr>
		 </tbody>
</table>
						 <div class="box-footer pt-2 pb-2">
        <?php
        $button = btn_submit_small();

          if ( session()->get('idprofesi') == 6
            OR session()->get('idprofesi') == 4 ) {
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
			
				<h5 class="pt-3 border-bottom">Data Pemberian Cairan / Kontrol Cairan</h5>
						<?php
	 $qlist = $this->mrajal->qpemberian_cairan($id=0,$idxpasien,$idxdaftar);
	 if ( $qlist->getNumRows() > 0 )	 {				
	?>					
 <table width="100%" class="table table-bordered table-hover table-striped" id="datalist">
  <thead>
    <tr class="bg-lightblue">
      <td width="20%">Tanggal dan Jam</td>
      <td width="30%">Jenis cairan / darah</td>
			<td width="10%">Jumlah Tetesan (tpm)</td>
			<td width="10%">Jumlah yang sudah masuk (cc)</td>
      <td width="25%">Petugas</td>
     
     
    </tr>
	</thead>	
	 <tbody>
		 <?php
		 foreach ($qlist->getResultArray() as $rlist) :
		 ?>
    <tr>
       <td><?php echo $rlist['TANGGAL'];
				 if ( $rlist['CREATED_BY'] == session()->get('idp') ) {
           	echo '<br><a href="'.base_url().'igd/pemberian_cairan?idx='.$idxdaftar.'&idp='.$idxpasien.'&mod=edit&id='.enc_dec(1,$rlist['ID']).'" class="btn btn-xs btn-info" title="Edit Data"><i class="fa fa-edit"></i></a>  &nbsp;';
						echo '<a href="#" id="btndel" kode="'.enc_dec(1,$rlist['ID']).'" class="btn btn-xs btn-danger" title="Hapus Data"><i class="fa fa-times"></i></a>';
         } 
				 ?></td>
      <td><?=$rlist['JENIS_CAIRAN']?></td>
			 <td><?=$rlist['JUMLAH_TETES']?></td>
			 <td><?=$rlist['JUMLAH_MASUK']?></td>
      <td align="center"><?php	echo '<p>'.$this->simrs->dsp_ttd_large($rlist['PETUGAS_MEDIS']).'</p>';			 
            echo '('.$this->simrs->get_nama_karyawan($rlist['PETUGAS_MEDIS']).')'; ?></td>
     
    </tr>
		 <?php endforeach; ?>
  </tbody>
</table>
					<?php } else {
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

  $( "#txttgl_tindakan" ).datetimepicker({
changeMonth: true,
changeYear: true,
yearRange: "-2:+1",
dateFormat: "yy-mm-dd",
timeFormat: "HH:mm"
});
	
$('#datalist td').on('click', 'a#btndel', function () {
	 	if(confirm('Apakah kamu ingin menghapus data ini?')){
      var kode 	= $(this).attr('kode');
			$.post('<?=base_url('igd/pemberian_cairan_del')?>',{kode:kode},function(){
			window.location="<?=base_url('igd/pemberian_cairan?idx='.$this->request->getGet('idx').'&idp='.$this->request->getGet('idp').'')?>";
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