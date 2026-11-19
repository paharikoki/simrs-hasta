<?php
use App\Models\Mapp;
use App\Models\Mrajal;
use App\Models\Mpenunjang;

use App\Libraries\Lsimrs;
use App\Libraries\Lapp;
$this->request = \Config\Services::request();
$this->mapp = new Mapp();
$this->mrajal = new Mrajal();
$this->mpenunjang = new Mpenunjang();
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
    <h5 class="pt-3 border-bottom">Upload Penunjang Lainnya</h5>
             <section id="adddata" class="content pt-4">
							 <?php 
				if ($this->request->getGet('mod')==='edit' && $this->request->getGet('id')) {
				 	$id = enc_dec(2, $this->request->getGet('id')); 
					$judul = '<i class="fa fa-edit"></i> Edit Data';
    			$collapse = '';
				 	$qk = $this->mpenunjang->qpenunjang_lainnya($id,$idxpasien,$idxdaftar);
					
				$total_rows = $qk->getNumRows();
				if ($total_rows > 0) {
        $rk = $qk->getResultArray();
        $id = $rk[0]['ID'];
				$tgl= $rk[0]['TGL_PEMERIKSAAN'];	
				$judul_dokumen = $rk[0]['JUDUL'];
				$jenis_dokumen = $rk[0]['JENIS'];
				$nama_perusahaan = $rk[0]['NAMA_INSTANSI'];
				$type= $rk[0]['TYPE'];
				$pemeriksa= $rk[0]['PEMERIKSA'];
				$filename= $rk[0]['NAMA_FILE'];
				$filetype= $rk[0]['FILETYPE'];
				$filesize= $rk[0]['FILESIZE'];	
				$created_by =  $rk[0]['CREATED_BY'];	
				}
 			
			} else {
				 $judul = '<i class="fa fa-plus"></i> Add Data';
				$collapse = 'collapsed-card';
				$id = $judul_dokumen =  $jenis_dokumen =  $pemeriksa = $type = $filename = $filetype = $filesize = '';
				$created_by = $total_rows = '';
				$tgl =datenow(); $nama_perusahaan = METATITLE;
			}
			$filepath = UPLOAD_PATH.'files/penunjang_lainnya/';
			?>
    <div class="card <?=$collapse?> card-outline card-secondary">
    <div class="card-header">
      <h3 class="card-title font-weight-bold"><a data-card-widget="collapse" style="cursor:pointer;"><i class="fa  fa-plus"></i> Upload Penunjang Lainnya</a></h3>
     
    </div>
    <div class="card-body">
            <form method="post" name="myform1"  id="myform1" action="<?=base_url('igd/save_penunjang_lainnya')?>" enctype="multipart/form-data">
			<?=hidden_('txtidxdaftar',@$idxdaftar)?>
			<?=hidden_('txtidxpasien',@$idxpasien)?>
			<?=hidden_('txtidkamar',@$kdpoly)?>
			<?=hidden_('txtID', @$id)?>
			<?=hidden_('txjenis_layanan', '2')?>
     		<?php include (APPPATH."Views/rajal/forms/forderpenunjang_lain.php"); ?> 
			<div class="box-footer pt-2 pb-2">
        <?php
        $button = btn_submit_small();
					// if ( session()->get('idprofesi') == '6'
					//     OR session()->get('idprofesi') == '4' OR session()->get('idprofesi') == '3' OR session()->get('idprofesi') == '13') {
					//     echo $button;
					//   } else {
					//     echo '';
					//   }
				echo $button;
        ?>
      </div>
						</form>	 
    </div>
        </section>     
        <h5 class="pt-3 border-bottom">Data Penunjang Lainnya</h5>
	<?php
	 $qlist = $this->mpenunjang->qpenunjang_lainnya('0',$idxpasien,$idxdaftar);		
	 if ( $qlist->getNumRows() > 0 )	 {				
	?>					
 <table id="datalist" width="100%" class="table table-bordered table-hover table-striped">
  <thead>
    <tr class="bg-teal">
      <td width="20%">Tgl Pemeriksaan</td>
      <td width="20%">Judul</td>
      <td width="15%">Jenis</td>
      <td width="15%">Nama Instansi</td>
			<td width="15%">Pemeriksa</td>
      <td width="15%">File</td>
     
    </tr>
	</thead>	
	 <tbody>'
		 <?php
		 foreach ($qlist->getResultArray() as $rlist) :
		 ?>
    <tr>
      <td><?php echo $rlist['TGL_PEMERIKSAAN'];
			if ( $rlist['CREATED_BY'] == session()->get( 'idp' ) ) {
           	echo '<br><a href="'.base_url().'igd/penunjang_lainnya?idx='.$this->request->getGet('idx').'&idp='.$this->request->getGet('idp').'&mod=edit&id='.enc_dec(1,$rlist['ID']).'" class="btn btn-xs btn-info" title="Edit Data"><i class="fa fa-edit"></i></a>  &nbsp;';
						echo '<a href="#" id="btndel" kode="'.enc_dec(1,$rlist['ID']).'" class="btn btn-xs btn-danger" title="Hapus Data"><i class="fa fa-times"></i></a>';
         } 
			?>	
			</td>
      <td><?=$rlist['JUDUL']?></td>
      <td><?php $array_item = jenis_dokumen_penunjang(); echo extract_radio_single($rlist['JENIS'], $array_item); ?></td>
      <td><?=$rlist['NAMA_INSTANSI']?></td>
      <td><?=$rlist['PEMERIKSA']?></td>
			 <td><?php $filedisplay=''; if  ($rlist['TYPE']=='1') {
					$filedisplay ='<img src="'.UPLOAD_URL.'files/penunjang_lainnya/thumb/t_'.$rlist['NAMA_FILE'].'" width="100">';

				} else {
					if ($rlist['FILETYPE']=='xls' || $rlist['FILETYPE']=='xlsx') {
						$filedisplay ='<i class="fa fa-file-excel fa-3x"> </i>';	
					} else if ($rlist['FILETYPE']=='zip' || $rlist['FILETYPE']=='rar') {
						$filedisplay ='<i class="fa fa-file-archive fa-3x"> </i>';	
					} else if ($rlist['FILETYPE']=='pdf' ) {
						$filedisplay ='<i class="fa fa-file-pdf fa-3x"> </i>';	
					}
				} 
		 $add_btn = '
				<a href="'.UPLOAD_URL.'files/penunjang_lainnya/'.$rlist['NAMA_FILE'].'" target="_blank" class="btn btn-info btn-sm">Lihat File</a>
				';
				 echo $filedisplay.'<br>'.$add_btn;
				 ?></td>
     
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
$message=session()->get('message');
if ($message!='') { ?>
  toastr.options.positionClass = 'toast-bottom-full-width'; 
  toastr.success('<?=$message?>');
<?php }
?> 
}); /* e: doc ready */
</script>
<?= $this->endSection() ?>