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
<?php include(APPPATH.'Views/rajal/inc.pasien_bar.php'); ?>
<section class="content">
  <div class="card card-outline card-info">
    <div class="card-header">
      <h3 class="card-title">E-MEDICAL RECORD RAWAT JALAN</h3>
      <?=card_element()?>
    </div>
    <div class="card-body">
    <?php echo $this->lapp->menu_emr($menuid,$current); ?> 
						 <h5 class="pt-3 border-bottom">Pencatatan Tindakan</h5>
             <?php
			if ($this->request->getGet('mod')==='edit' && $this->request->getGet('id')) {
				 $id = enc_dec(2, $this->request->getGet('id')); 
				$judul = '<i class="fa fa-edit"></i> Edit';
    $collapse = '';
				 $qk = $this->mrajal->qpencatatan_tindakan($id,$idxpasien,$idxdaftar);
				if ($qk->getNumRows() > 0) {
        $rk = $qk->getResultArray();
        $id = $rk[0]['ID'];
				$tgl= $rk[0]['TANGGAL_TINDAKAN'];	
				$nama_tindakan = $rk[0]['NAMA_TINDAKAN'];
				$jenis_anastesi = $rk[0]['JENIS_ANASTESI'];
				$nama_tindakan = $rk[0]['NAMA_TINDAKAN'];
				$dokter_op =  $rk[0]['DOKTER_OPERATOR'];	
        $asisten_op =  $rk[0]['ASISTEN_OPERATOR'];
        $laporan_tindakan =  $rk[0]['LAPORAN_TINDAKAN'];
        $diagnosa =  $rk[0]['DIAGNOSA'];
				}
 			
			} else {
				 $judul = '<i class="fa fa-plus"></i> Tambah Data';
				$collapse = 'collapsed-card';
				$id = $nama_tindakan =  $jenis_anastesi = $dokter_op  = '';
				$dokter_op = $asisten_op = $laporan_tindakan = $diagnosa = '';
				$tgl = date('Y-m-d H:i');
			}
			?>
    
          <section id="adddata" class="content pt-4">
    <div class="card <?=$collapse?> card-outline card-secondary">
    <div class="card-header">
      <h3 class="card-title font-weight-bold"><a data-card-widget="collapse" style="cursor:pointer;"><?=$judul?></a></h3>
     
    </div>
    <div class="card-body">
          <form name="myform1" id="myform1" method="post" action="<?=base_url('rawatjalan/save_pencatatan_tindakan')?>"> 
					<?=hidden_('txtidxdaftar',$idxdaftar)?>
					<?=hidden_('txtidxpasien',$idxpasien)?>
					<?=hidden_('txtidkamar',$kdpoly)?>
					<?=hidden_('txtjenis_layanan', '3')?>
				
            <?=hidden_('txtID',$id)?>	
							<div class="text-right pt-2 pb-2">
        <?php
        $button = btn_submit_small();

          
        if ( session()->get( 'idprofesi' ) == 6 OR session()->get( 'idprofesi' ) == 4 ) {
            echo $button;
          } else {
            echo '';
          }
       
        ?>
      </div>  
            <?php include (APPPATH."Views/rajal/forms/fpencatatan_tindakan.php"); ?> 
							<div class=" pt-2 pb-2">
        <?php
     
         
        if ( session()->get( 'idprofesi' ) == 6 OR session()->get( 'idprofesi' ) == 4 ) {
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
            <h5 class="pt-3 border-bottom">Data Pencatatan Tindakan Medis</h5>
            <?php
	 $qlist = $this->mrajal->qpencatatan_tindakan($id=0,$idxpasien,$idxdaftar);
	 if ( $qlist->getNumRows() > 0 )	 {				
	?>					
 <table width="100%" class="table table-bordered table-hover table-striped" id="datalist">
  <thead>
    <tr class="bg-teal">
      <td width="15%">Tanggal dan Jam</td>
      <td width="10%">Diagnosa</td>
			<td width="15%">Nama Tindakan</td>
			<td width="10%">Jenis Anastesi</td>
      <td width="20%">Laporan Tindakan</td>
      <td width="15%">Dokter Operator</td>
      <td width="15%">Petugas</td>
     
    </tr>
	</thead>	
	 <tbody>
		 <?php
		 foreach ($qlist->getResultArray() as $rlist) :
		 ?>
    <tr>
       <td><?php echo $rlist['TANGGAL_TINDAKAN'];
       	echo '<br><a href="'.base_url().'igd/pencatatan_tindakan_print?idx='.$idxdaftar.'&idp='.$idxpasien.'&id='.enc_dec(1,$rlist['ID']).'&print=ok" target="_blank" class="btn btn-xs btn-default" title="Print Data"><i class="fa fa-print"></i></a> &nbsp;';
				 if ( $rlist['CREATED_BY'] == session()->get('idp') ) {
           	echo '<a href="'.base_url().'rawatjalan/pencatatan_tindakan?idx='.$idxdaftar.'&idp='.$idxpasien.'&baru='.$this->request->getGet('baru').'&mod=edit&id='.enc_dec(1,$rlist['ID']).'" class="btn btn-xs btn-info" title="Edit Data"><i class="fa fa-edit"></i></a>  &nbsp;';
						echo '<a href="#" id="btndel" kode="'.enc_dec(1,$rlist['ID']).'" class="btn btn-xs btn-danger" title="Hapus Data"><i class="fa fa-times"></i></a>';
         } 
				 ?></td>
      <td><?=$rlist['DIAGNOSA']?></td>
			 <td><?=$rlist['NAMA_TINDAKAN']?></td>
			 <td><?php
       if ($rlist['JENIS_ANASTESI']!='') {
        $array_item = ['Lokal'=>'1'];
       echo extract_checkbox_val($rlist['JENIS_ANASTESI'],$array_item);
       }

       ?></td>
       <td><?=$rlist['LAPORAN_TINDAKAN']?></td>
      <td align="center"><?php	echo '<p>'.$this->simrs->dsp_ttd_large($rlist['DOKTER_OPERATOR']).'</p>';			 
            echo '('.$this->simrs->get_nama_karyawan($rlist['DOKTER_OPERATOR']).')'; ?></td>
     <td><?=$this->simrs->get_nama_karyawan($rlist['CREATED_BY'])?></td>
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

  $('#myform1').validate();
$( "#txttgl_tindakan" ).datetimepicker({
changeMonth: true,
changeYear: true,
yearRange: "-2:+1",
dateFormat: "yy-mm-dd",
timeFormat: "HH:mm"
});

$('a#btndel').on('click',  function () {
	 	if(confirm('Apakah kamu mau menghapus data ini?')){
      var kode 	= $(this).attr('kode');
			$.post('<?=base_url('rawatjalan/pencatatan_tindakan_del')?>',{kode:kode},function(){
			window.location="<?=base_url('rawatjalan/pencatatan_tindakan?idx='.$this->request->getGet('idx').'&idp='.$this->request->getGet('idp').'&baru='.$this->request->getGet('baru').'')?>";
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