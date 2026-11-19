<?php
use App\Models\Mapp;
use App\Models\Mrajal;
use App\Models\Mranap;
use App\Models\Mok;
use App\Libraries\Lsimrs;
use App\Libraries\Lapp;
$this->request = \Config\Services::request();
$this->mapp = new Mapp();
$this->mrajal = new Mrajal();
$this->mranap = new Mranap();
$this->mok = new Mok();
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
						 <h5 class="pt-3 border-bottom">Order Kamar Operasi</h5>
             <?php 
				if ($this->request->getGet('mod')==='edit' && $this->request->getGet('id')) {
					$id = enc_dec(2, $this->request->getGet('id')); 
					$judul = '<i class="fa fa-edit"></i> Edit';
    			$collapse = '';
				 $qk = $this->mrajal->qorder_ok($id,$idxpasien,$idxdaftar);
					$total_rows = $qk->getNumRows();
				if ($total_rows > 0) {
        $rk = $qk->getResultArray();
        $id = $rk[0]['ID'];
				$tgl= $rk[0]['TANGGAL_RENCANA'];	
				$diag = $rk[0]['DIAGNOSA'];
				$jenis = $rk[0]['JNSOPERASI'];
				$catatan = $rk[0]['CATATAN'];
				$drpengirim= $rk[0]['DRPENGIRIM'];
				$created_by =  $rk[0]['CREATED_BY'];	
				$ID_OPERATOR =  $rk[0]['ID_OPERATOR'];	
				$ID_OPERATOR_1 =  $rk[0]['ID_OPERATOR_1'];	
				$NAMA_OPERASI =  $rk[0]['NAMA_OPERASI'];
				$JOIN_OPERATOR = $rk[0]['JOIN_OPERATOR'];
				$ID_ANESTESI  = $rk[0]['ID_ANESTESI'];
				}
 			
			} else {
				 $judul = '<i class="fa fa-plus"></i> Tambah Data';
				$collapse = 'collapsed-card';
				$id = $diag =  $catatan = $jenis = $drpengirim = '';
				$JOIN_OPERATOR = '0';
				$total_rows = 0;
				$created_by =  ''; $ID_OPERATOR = $ID_OPERATOR_1 = $ID_ANESTESI = $NAMA_OPERASI = '';
				$tgl = date('Y-m-d H:i');
			}
			?>
					<form method="post" name="myform1" id="myform1" action="<?=base_url()?>rawatinap/save_order_ok">
					<?=hidden_('txtidxdaftar',@$idxdaftar)?>
					<?=hidden_('txtidxpasien',@$idxpasien)?>
					<?=hidden_('txtidkamar',$idkamar)?>
					<?=hidden_('txtnott',$nott)?> 
					<?=hidden_('txtida',$ida)?>
					<?=hidden_('txtID', $id)?>
					 <?=hidden_('txtjenis_layanan', '4')?>		
					
          <?php include (APPPATH."Views/rajal/forms/orderok.php"); ?>
						<div class="box-footer pt-2 pb-2">
        <?php
        $button = btn_submit_small();
        // echo $button;
		
        if ( $total_rows > 0 ) {
          if ( $created_by == session()->get('idp') ) {
            echo $button;
          } else {
            echo '';
          }
        } else  {
			if (session()->get('idprofesi')=='4' || session()->get('idprofesi')=='6') {
            echo $button;
          } else {
            echo '';
          }
        }
        ?>
						</div>
					
					</form>		
					<h5 class="pt-3 border-bottom">Data Order OK</h5>
	<?php
	 $qlist = $this->mrajal->qorder_ok(0,$idxpasien,$idxdaftar);
	 if ( $qlist->getNumRows() > 0 )	 {				
	?>					
 <table width="100%" class="table table-bordered table-hover table-striped" id="datalist">
  <thead>
    <tr class="bg-teal">
		<td width="20%">Tgl Rencana Operasi</td>
		<td width="15%">Nama Tindakan / Operasi</td>
		<td width="10%">Diagnosa</td>
		<td width="10%">Catatan</td>
		<td width="10%">Jenis Ops</td>
		<td width="10%">Asal Order</td>
		<td width="15%">Dokter Pengirim</td>
		<td width="15%">Dokter Operator</td>
		<td width="15%">&nbsp;</td>
    </tr>
	</thead>	
	<tbody>
		<?php
		foreach ($qlist->getResultArray() as $rlist) :
		?>
   	<tr>
       	<td><?php echo $rlist['TANGGAL_RENCANA'];
				 if ( $rlist['CREATED_BY'] == session()->get('idp') ) {
           	echo '<br><a href="'.base_url().'rawatinap/orderok?ida='.$ida.'&mod=edit&id='.enc_dec(1,$rlist['ID']).'" class="btn btn-xs btn-info" title="Edit Data"><i class="fa fa-edit"></i></a>  &nbsp;';
						echo '<a href="#" id="btndel" kode="'.enc_dec(1,$rlist['ID']).'" class="btn btn-xs btn-danger" title="Hapus Data"><i class="fa fa-times"></i></a>';
					  
         } 
		 if ($rlist['STATUSID']=='1') {
			$status = 'Order';
		}  else if ($rlist['STATUSID']=='2') {
			$status = 'Selesai Operasi';
		} else {
				$status = 'Selesai Operasi';
		}
	 echo '&nbsp; &nbsp; <span class="badge badge-secondary">'.$status.'</span>';
	 if ($rlist['STATUSID']=='2') {
		$qlap = $this->mok->get_laporan_operasi($idxdaftar,$idxpasien);
			if ($qlap->getNumRows() > 0) {
				$i = 1;
				foreach($qlap->getResultArray() as $rlap) :
					echo '<p> <a href="'.base_url().'kamaroperasi/print_laporan_operasi?idp='.$rlap['IDXPASIEN'].'&idx='.$rlap['IDXDAFTAR'].'&idt='.$rlap['ID'].'&print=ok" target="_blank" class="btn btn-xs btn-success"><i class="fa fa-print"></i> Laporan Operasi ke-'.$i.'</a></p> ';
				$i++;	
				endforeach;	
			}	
 		//  echo '<p align="center"><a target="_blank" href="'.base_url().'kamaroperasi/print_laporan_operasi?idp='.$idxpasien.'&idx='.$idxdaftar.'" class="btn btn-sm btn-success" title="Lihat Laporan Operasi"> Laporan Operasi </a></p>';
	 }
 ?></td>
		<td><?=$rlist['NAMA_OPERASI']?></td>
      	<td><?=$rlist['DIAGNOSA']?></td>
		<td><?=$rlist['CATATAN']?></td>
		<td><?php $jenis_op = ($rlist['JNSOPERASI']=='c')?'Cito':'Elektif'; echo $jenis_op; ?></td>
		<td><?php $asal_order = ($rlist['JENIS_LAYANAN']==4)?'Rawat Inap':'Rawat Jalan'; echo $asal_order; ?></td>
		<td><?=$this->simrs->get_nama_karyawan($rlist['DRPENGIRIM'])?></td>
		<td><?php
		if (trim($rlist['ID_OPERATOR'])!==''):
		echo $this->simrs->get_nama_karyawan($rlist['ID_OPERATOR']);
		endif;
		?></td>
      	<td align="center"><?php	echo '<p>'.$this->simrs->dsp_ttd_large($rlist['CREATED_BY']).'</p>';			 
            echo '('.$this->simrs->get_nama_karyawan($rlist['CREATED_BY']).')'; ?>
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

  $( "#txttgl_rencana" ).datetimepicker({
changeMonth: true,
changeYear: true,
yearRange: "-2:+1",
dateFormat: "yy-mm-dd",
timeFormat: "HH:mm"
});

$('form#myform1').validate();

  $('#datalist td').on('click', 'a#btndel', function () {
	 	if(confirm('Apakah kamu ingin menghapus data ini?')){
      var kode 	= $(this).attr('kode');
			$.post('<?=base_url('rawatjalan/order_ok_del')?>',{kode:kode},function(){
			window.location="<?=base_url('rawatinap/orderok?ida='.$this->request->getGet('ida').'')?>";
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