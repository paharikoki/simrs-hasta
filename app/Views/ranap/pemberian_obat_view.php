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
    <?php
			if ($this->request->getGet('mod')==='edit' && $this->request->getGet('id')) {
				 $id = enc_dec(2, $this->request->getGet('id')); 
				$judul = '<i class="fa fa-edit"></i> Edit';
    $collapse = '';
				 $qk = $this->mrajal->qpemberian_obat($id=0,$idxpasien,$idxdaftar);
				if ($qk->getNumRows() > 0) {
        $rk = $qk->getResultArray();
        $id = $rk[0]['ID'];
				$tgl= $rk[0]['TANGGAL'];	
				$nama_obat = $rk[0]['NAMA_OBAT'];
				$dosis_rute = $rk[0]['DOSIS_RUTE'];
				$petugas =  $rk[0]['PETUGAS_MEDIS'];	
				}
 			
			} else {
				 $judul = '<i class="fa fa-plus"></i> Tambah Data';
				$collapse = 'collapsed-card';
				$id = $nama_obat = $dosis_rute = '';
				$petugas = session()->get('idp');
				$tgl = date('Y-m-d H:i');
			}
			?>
           <h5 class="pt-3 border-bottom">Pemberian Obat</h5>
						<section id="adddata" class="content pt-4">
    <div class="card <?=$collapse?> card-outline card-secondary">
    <div class="card-header">
      <h3 class="card-title font-weight-bold"><a data-card-widget="collapse" style="cursor:pointer;"><?=$judul?></a></h3>
     
    </div>
    <div class="card-body">
						<form method="post" name="myform1" id="myform1" action="<?=base_url('rawatinap/save_pemberian_obat')?>">
							
      <?=hidden_('txtidxdaftar',$idxdaftar)?>
      <?=hidden_('txtidxpasien',$idxpasien)?>
			<?=hidden_('txtID',$id)?>
      <?=hidden_('txtida',$ida)?>
      <table width="100%" class="table table-bordered table-hover">
  <tbody>
    <tr>
      <td width="10%">Tgl & Jam </td>
      <td width="40%"><?=text_date('txttgl_tindakan',$tgl,'20','col-4 required','')?></td>
      <td width="10%">Petugas Medis</td>
      <td><?php 
				echo $this->simrs->get_karyawan_medis($petugas,1);
				?></td>
    </tr>
    <tr>
      <td width="10%">Nama Obat</td>
      <td width="40%"><?php //echo text_('txtnama_obat',$nama_obat,'255','required','[Nama Obat]');
      $qob = $this->mrajal->load_pemberian_obat1($idxdaftar);
      $total_ob = $qob->getNumRows();
      echo '<select name="txtnama_obat" id="txtnama_obat" class="form-control form-control-sm select2 required" style="width: 100%;">';
      echo '<option value="">[Pilih Obat]</option>';
      foreach ($qob->getResult() as $row) {
        $sel = '';
        if ($row->NAMA_OBAT == $nama_obat) {
          $sel = 'selected';
        }  
        echo '<option value="' . str_replace(['#'],[' + '],$row->NAMA_OBAT) . '#' . $row->SIGNA . '" ' . $sel . '>' . str_replace(['#'],[' + '],$row->NAMA_OBAT) . '</option>';
      }
      echo '</select>';
      if ($total_ob==0) {
       echo '<br><div class="bg-red p-1">Belum Ada E-Resep yang Dibuat</div>';
      }  
      ?></td>
      <td width="10%">Dosis dan Rute Pemberian</td>
      <td><?=text_('txtdosis',$dosis_rute,'255','required','[Dosis dan Rute]')?></td>
    </tr>
		
		 </tbody>
</table>
						 <div class="box-footer pt-2 pb-2">
        <?php
        $button = btn_submit_small();

          if ( session()->get('idprofesi') == 4
            OR session()->get('idprofesi') == 6  OR session()->get('idprofesi') == 3 ) {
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
			
				<h5 class="pt-3 border-bottom">Data Pemberian Obat</h5>
						<?php
	 $qlist = $this->mrajal->qpemberian_obat($id=0,$idxpasien,$idxdaftar);
	 if ( $qlist->getNumRows() > 0 )	 {				
	?>					
 <table width="100%" class="table table-bordered table-hover table-striped" id="datalist">
  <thead>
    <tr class="bg-teal">
      <td width="20%">Tanggal dan Jam</td>
      <td width="30%">Nama Obat</td>
			<td width="25%">Dosis dan Rute Pemberian</td>
      <td width="25%">Petugas</td>
      <td width="25%">Keluarga Pasien</td>
     
    </tr>
	</thead>	
	 <tbody>
		 <?php
		 foreach ($qlist->getResultArray() as $rlist) :
		 ?>
    <tr>
       <td><?php echo $rlist['TANGGAL'];
				 if ( $rlist['CREATED_BY'] == session()->get('idp')) {
           	echo '<br><a href="'.base_url().'rawatinap/pemberian_obat?ida='.$ida.'&mod=edit&id='.enc_dec(1,$rlist['ID']).'" class="btn btn-xs btn-info" title="Edit Data"><i class="fa fa-edit"></i></a>  &nbsp;';
						echo '<a href="#" id="btndel" kode="'.enc_dec(1,$rlist['ID']).'" class="btn btn-xs btn-danger" title="Hapus Data"><i class="fa fa-times"></i></a>';
         } 
				 ?></td>
      <td><?=$rlist['NAMA_OBAT']?></td>
			 <td><?=$rlist['DOSIS_RUTE']?></td>
      <td align="center"><?php	echo '<p>'.$this->simrs->dsp_ttd_large($rlist['PETUGAS_MEDIS']).'</p>';			 
            echo '('.$this->simrs->get_nama_karyawan($rlist['PETUGAS_MEDIS']).')'; ?></td>
      <td align="center"><?= $this->simrs->dsp_ttd_pasien($idxpasien) ?></td>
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
		<script type="text/javascript" src="<?=PLUGIN_URL?>moment/moment-timezone-with-data.min.js"></script>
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
var cache2 = {}; 
$("input#txtnama_obat").autocomplete({
minLength: 2,
source: function( request, response ) {

var term = request.term;
if ( term in cache2 ) {
response( cache2[ term ] );
return;
}
$.getJSON( "<?=base_url()?>ajaxload/autocomplete_pemberian_obat/<?=$idxdaftar?>", request, function( data, status, xhr ) {
cache2[ term ] = data;
response( data );

});
},

select: function(event, ui) {
    $('input#txtnama_obat').val(ui.item.value);
  
            return false;
}

});

$('select#txtnama_obat').on('change', function() {
      var selectedValue = $(this).val();
      if (selectedValue) {
          var splitValues = selectedValue.split('#');
          $('#txtdosis').val(splitValues[1]);
          console.log(splitValues);
      } else {
          console.log('No option selected');
      }
  });
$('#datalist td').on('click', 'a#btndel', function () {
	 	if(confirm('Apakah kamu ingin menghapus data ini?')){
      var kode 	= $(this).attr('kode');
			$.post('<?=base_url('igd/pemberian_obat_del')?>',{kode:kode},function(){
			window.location="<?=base_url('rawatinap/pemberian_obat?ida='.$this->request->getGet('ida').'')?>";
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