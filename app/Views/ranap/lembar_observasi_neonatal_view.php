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
<?php include(APPPATH.'Views/ranap/inc.pasien_bar.php'); ?>
<section class="content">
  <div class="card card-outline card-info">
    <div class="card-header">
      <h3 class="card-title">E-MEDICAL RECORD RAWAT INAP</h3>
      <?=card_element()?>
    </div>
    <div class="card-body">
    <?php echo $this->lapp->menu_emr($menuid,$current); ?> 
						 <h5 class="pt-3 border-bottom">Lembar Observasi Neonatal</h5>
           
            <?php
			if ($this->request->getGet('mod')==='edit' && $this->request->getGet('id')) {
				 $id = enc_dec(2, $this->request->getGet('id')); 
         
				$judul = '<i class="fa fa-edit"></i> Edit';
    $collapse = '';
				 $qk = $this->mrajal->qlembar_observasi($id,$idxpasien,$idxdaftar);
				if ($qk->getNumRows() > 0) {
					$rk = $qk->getResultArray();
					$id = $rk[0]['ID'];
					$tgl= $rk[0]['TANGGAL'];	
					$petugas =  $rk[0]['PETUGAS_MEDIS'];	
				  $tensi = $rk[0]['TENSI'];
					$nadi = $rk[0]['NADI'];
					$rr = $rk[0]['RR'];
					$suhu = $rk[0]['SUHU'];
					$spo2 = $rk[0]['SPO2'];
					$gcs = $rk[0]['GCS'];
					$cairan = $rk[0]['CAIRAN'];
					$darah = $rk[0]['DARAH'];
					$ngt = $rk[0]['NGT'];
					$urine = $rk[0]['URINE'];
					$muntah = $rk[0]['MUNTAH'];
					$feses = $rk[0]['FESES'];
					$iwl = $rk[0]['IWL'];
					$balance = $rk[0]['BALANCE'];
					$obat_diberikan = $rk[0]['OBAT_DIBERIKAN'];
					$keadaan_umum = $rk[0]['KEADAAN_UMUM'];
					$ds = $rk[0]['DEXTRA_SINISTRA'];
					$tindakan = $rk[0]['TINDAKAN'];
					$keterangan = $rk[0]['KETERANGAN'];
					$planning = $rk[0]['PLANNING'];
				}
 			
			} else {
				 $judul = '<i class="fa fa-plus"></i> Tambah Data';
				$collapse = 'collapsed-card';
				$tgl = date('Y-m-d H:i');
				$id = $tensi = $nadi = $rr = $suhu = $spo2 = $gcs = $cairan = $darah = $ngt = $urine = $muntah = $feses = $iwl = $balance = $obat_diberikan = '';
				$petugas = session()->get('idp');
				
			}
			?>
          
						<section id="adddata" class="content pt-4">
    <div class="card <?=$collapse?> card-outline card-secondary">
    <div class="card-header">
      <h3 class="card-title font-weight-bold"><a data-card-widget="collapse" style="cursor:pointer;"><?=$judul?></a></h3>
     
    </div>
    <div class="card-body">
						<form method="post" name="myform1" id="myform1" action="<?=base_url('rawatinap/save_lembar_observasi_neonatal')?>">
							
      <?=hidden_('txtidxdaftar',$idxdaftar)?>
      <?=hidden_('txtidxpasien',$idxpasien)?>
			<?=hidden_('txtida',$ida)?>
			<?=hidden_('txtID',$id)?>
      <table width="100%" class="table table-bordered table-hover">
  <tbody>
    <tr>
      <td width="15%">Tgl & Jam </td>
      <td width="85%"><?=text_date('txttgl_tindakan',$tgl,'20','col-4 required','')?></td>
    </tr>
    <tr>
      <td>Vital Sign</td>
      <td><table width="100%" class="table table-bordered">
  <tbody>
    <tr>
      <td width="15%">Tensi</td>
      <td width="35%"><?=text_('txttensi',$tensi,'10','required','[Tensi]')?></td>
      <td width="15%">Nadi</td>
      <td width="35%"><?=text_('txtnadi',$nadi,'10','required','[Nadi]')?></td>
    </tr>
    <tr>
      <td>RR</td>
      <td><?=text_('txtrr',$rr,'10','','[RR]')?></td>
      <td>Suhu</td>
      <td><?=text_('txtsuhu',$suhu,'100','','[Suhu]')?></td>
    </tr>
    <tr>
      <td>SPO2</td>
      <td><?=text_('txtspo2',$spo2,'10','','[SPO2]')?></td>
      <td></td>
      <td></td>
    </tr>
		  </tbody>
</table>
		</tr>		
		 <tr>
      <td>Jumlah / Jenis In Take</td>
      <td><table width="100%" class="table table-bordered">
  <tbody>
    <tr>
      <td width="15%">Cairan</td>
      <td width="35%"><?=text_('txtcairan',$cairan,'100','required','[Cairan]')?></td>
      <td width="15%">Darah</td>
      <td width="35%"><?=text_('txtdarah',$darah,'100','required','[Darah]')?></td>
    </tr>
    <tr>
      <td>NGT/dll</td>
      <td><?=text_('txtngt',$ngt,'100','required','[NGT / dll ]')?></td>
      <td></td>
      <td>&nbsp;</td>
    </tr>
   
  </tbody>
</table>
</td>
    </tr>
				 <tr>
      <td>Jumlah / Jenis Output</td>
      <td><table width="100%" class="table table-bordered">
  <tbody>
    <tr>
      <td width="15%">Urine</td>
      <td width="35%"><?=text_('txturine',$urine,'100','required','[Urine]')?></td>
      <td width="15%">Muntah</td>
      <td width="35%"><?=text_('txtmuntah',$muntah,'100','required','[Muntah]')?></td>
    </tr>
    <tr>
      <td>Feses</td>
      <td><?=text_('txtfeses',$feses,'100','required','[Feses]')?></td>
      <td>IWL</td>
      <td><?=text_('txtiwl',$iwl,'100','required','[IWL]')?></td>
    </tr>
   
  </tbody>
</table>
</td>
    </tr>
		 <tr>
      <td>K/U Bayi</td>
      <td><?=text_('txtkeadaan',@$keadaan_umum,'200','required','[Keadaan Umum Bayi]')?></td>
    </tr>
		 <tr>
      <td>Dextra / Sinistra</td>
      <td><?=text_('txtds',@$ds,'200','','[Dextra/Sinistra]')?></td>
    </tr>
		<tr>
      <td>Tindakan</td>
      <td><?=text_('txttindakan',@$tindakan,'200','','[Tindakan]')?></td>
    </tr>
		<tr>
      <td>Keterangan</td>
      <td><?=text_('txtketerangan',@$keterangan,'200','','[Keterangan]')?></td>
    </tr>
		<tr>
      <td>Planning</td>
      <td><?=text_('txtplanning',@$planning,'200','required','[Planning]')?></td>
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

          if ( session()->get( 'idprofesi' ) == 6 OR session()->get( 'idprofesi' ) == 4 OR session()->get( 'idprofesi' ) == 3 ) {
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
			
				<h5 class="pt-3 border-bottom">Data Lembar Observasi Neonatal</h5>
						<?php
	 $qlist = $this->mrajal->qlembar_observasi($id=0,$idxpasien,$idxdaftar);
	 if ( $qlist->getNumRows() > 0 )	 {				
		 echo '<div class="text-right pt-2 pb-2"><a href="'.base_url().'rawatinap/print_lembar_observasi_neonatal?idp='.$idxpasien.'&idx='.$idxdaftar.'&print=ok" target="_blank">
<button type="button" class="btn btn-default btn-sm"><i class="fa fa-print"></i> Print Lembar Observasi</button></a></div>';
	?>					
 <table width="100%" class="table table-bordered table-hover table-striped table-responsive" id="datalist">
  <thead>
  <tr class="bg-teal">
      <td width="10%" rowspan="2">Tanggal dan Jam</td>
      <td colspan="5" align="center">Vital Sign</td>
			<td width="10%" rowspan="2" align="center">K/U Bayi</td>
			<td width="5%" rowspan="2" align="center">D/S</td>
			<td width="10%" rowspan="2" align="center">Tindakan</td>
			<td colspan="3" align="center">InTake</td>
			<td colspan="4" align="center">Output</td>
			<td width="10%" rowspan="2" align="center">Keterangan</td>
			<td width="10%" rowspan="2" align="center">Planning</td>
      <td width="10%" rowspan="2" align="center">Petugas</td>
     
     
    </tr>
		<tr class="bg-gray">
			<td width="5%">TD</td>
			<td width="5%">HR</td>
			<td width="5%">RR</td>
			<td width="5%">SPO2</td>
			<td width="5%">Suhu</td>
			
			
				

				 <td width="5%">Cairan</td>
				 <td width="5%">Darah</td>
				 <td width="5%">NGT/dll</td>
		
				 <td width="5%">Urine</td>
				 <td width="5%">Muntah</td>
				 <td width="5%">Fases</td>
				 <td width="5%">IWL</td>
			</tr>
	</thead>	
	 <tbody>
		 <?php
		 foreach ($qlist->getResultArray() as $rlist) :
		 ?>
    <tr>
       <td><?php echo $rlist['TANGGAL']; echo $rlist['ID'];
				 if ( $rlist['CREATED_BY'] == session()->get( 'idp' ) ) {
           	echo '<br><a href="'.base_url().'rawatinap/lembar_observasi_neonatal?ida='.$ida.'&mod=edit&id='.enc_dec(1,$rlist['ID']).'" class="btn btn-xs btn-info" title="Edit Data"><i class="fa fa-edit"></i></a>  &nbsp;';
						echo '<a href="#" id="btndel" kode="'.enc_dec(1,$rlist['ID']).'" class="btn btn-xs btn-danger" title="Hapus Data"><i class="fa fa-times"></i></a>';
         } 
				 ?></td>
    
			<td><?=$rlist['TENSI']?></td>
			<td><?=$rlist['NADI']?></td>
			<td><?=$rlist['RR']?></td>
			<td><?=$rlist['SPO2']?></td>
			<td><?=$rlist['SUHU']?></td>
			<td><?=$rlist['KEADAAN_UMUM']?></td>
			<td><?=$rlist['DEXTRA_SINISTRA']?></td>
			<td><?=$rlist['TINDAKAN']?></td>
			<td><?=$rlist['CAIRAN']?></td>  
			<td><?=$rlist['DARAH']?></td>
			<td><?=$rlist['NGT']?></td>
			<td><?=$rlist['URINE']?></td>
      <td><?=$rlist['MUNTAH']?></td>
      <td><?=$rlist['FESES']?></td>
      <td><?=$rlist['IWL']?></td>
		  <td><?=$rlist['KETERANGAN']?></td>	
			<td><?=$rlist['PLANNING']?></td>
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
<script>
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

$('#datalist td').on('click', 'a#btndel', function () {
	 	if(confirm('Apakah kamu ingin menghapus data ini?')){
      var kode 	= $(this).attr('kode');
			$.post('<?=base_url('igd/lembar_observasi_del')?>',{kode:kode},function(){
			window.location="<?=base_url('rawatinap/lembar_observas_neonatal?ida='.$this->request->getGet('ida').'')?>";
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