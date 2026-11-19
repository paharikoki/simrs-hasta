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
$this->db = db_connect();
//echo strlen($this->request->getGet('idx'));


   $ida = trim($this->request->getGet('ida'));
    $qpx = $this->mranap->get_pasien_ranap($ida);
    if (count($qpx->getResult()) > 0 ) {
      //if ($qpx->getResult()) {
        $rpx = $qpx->getResult('array');
        $ida = $rpx[0]['ID_ADMISSION'];
        $idxdaftar = $rpx[0]['IDXDAFTAR'];
        $idxpasien =  $rpx[0]['IDXPASIEN'];
        $namapx = $rpx[0]['namapasien'];
        $norawat = $rpx[0]['NORAWAT'];
        $nomr= $rpx[0]['NOMR'];
        $umur_th = $rpx[0]['UMUR'];
        $umur_th_only = trim(substr($umur_th, 0, 3));
        $kdrujuk = $rpx[0]['KDRUJUK'];
		$kdpoly = $idkamar  = $rpx[0]['IDRUANG'];
        $dpjp =  $rpx[0]['DOKTERPJ'];
		$namakamar =  $rpx[0]['namakamar'];
        $nott = $rpx[0]['NOTT'];
        $kelaskamar = $rpx[0]['kelaskamar'];
        $idcarabayar = $rpx[0]['KDCARABAYAR'];
        $carabayar =  $rpx[0]['carabayar'];
        $nokartu = $rpx[0]['NOKARTU'];
        $kunjungan = ($rpx[0]['PASIENBARU']=='1')?'Baru':'Lama';
        $idkelompok_pasien =  $rpx[0]['IDKELOMPOK_PASIEN'];
        $cara_masuk = $rpx[0]['KDRUJUK'];
        $kelas = $rpx[0]['KELAS_RAWAT'];
        $tgl_masukrs_awal = $rpx[0]['TGL_MASUKRS_AWAL'];
        $tgl_masukrs = $rpx[0]['TGL_MASUKRS'];
        $titipan = $rpx[0]['IS_TITIPAN'];
        $kelas_asal = $rpx[0]['KELAS_ASAL'];
        $alamat = $rpx[0]['ALAMAT'];
        $idkecamatan = $rpx[0]['IDKECAMATAN'];
        $status_masuk = $rpx[0]['statusmasuk'];
        $status_keluar = $rpx[0]['statuskeluar'];

    } else {
        return redirect()->to(base_url('rawatinap'));
        exit();
    }
?>
<?=$this->include('tpl/header')?>
</head>
<body class="text-sm">
<!-- Site wrapper -->
<div class="wrapper">
 
    <section class="content">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title text-bold">Input Tindakan Pasien Ranap</h3>
            
            </div>
            <div class="card-body">
            <table width="100%" class="table table-bordered">
                <tr><td width="10%">No RM</td><td width="40%"> : <?=$nomr?></td>
							  </tr>
                <tr><td>Nama</td><td width="40%"> : <?=$namapx?></td>
						</tr>
            </table>
<p>&nbsp;</p>
        <div class="row match-height">
	<div class="col-6">
	<form id="form-popup">

 <?=hidden_('txtidxpasien',$idxpasien)?>
 <?=hidden_('txtidxdaftar',$idxdaftar)?>
 <?=hidden_('txtidkamar',$idkamar)?>
 <?=hidden_('txtnott',$nott)?> 
 <?=hidden_('txtida',$ida)?>

<div class="row match-height mb-2">
	<div class="col-3 col-md-3">
	<?=text_datetime('txttglinput',datenow(),'20','col-12','Tgl Input Tindakan')?>
	</div>
	<div class="col-4 col-md-4">
	<?php echo $this->simrs->get_alldokter_1('','','seldokter_tarif'); ?>
	</div>
	<div class="col-3 col-md-3">
	<?php echo $this->simrs->get_allperawat_1('','','selperawat_tarif'); ?>
	</div>
	<div class="col-2 col-md-2">
	<?php echo select_range('selqty','1',1,50,'form-sm text-sm ','qty')?>
	</div>
</div>
<?php
	$addwhere = " AND ID_KELOMPOK NOT IN (2,4,15,19,20,21,34)";
	$sql =  $this->mapp->qtarif_aktif($addwhere);
	if($sql->getNumRows() > 0):
?>
        
        <table width="100%" class="table table-bordered table-hover table-striped table-responsive" id="datacontent">
        <thead>
        <tr class="bg-gradient-lightblue">
            <th width="5%">No</th>
            <th width="75%">Nama Tindakan</th>
            <th width="15%">Tarif (Rp)</th>
			<th width="5%">&nbsp;</th>
            
        </tr>
        </thead>
        <tbody>
        <?php
	
			$i = 1;
			foreach($sql->getResultArray() as $rd){
				$nominal_tarif = $this->simrs->get_tarif_nominal_kelas($rd['ID'],$idkelompok_pasien,$kelas);
				echo'
				<tr>
					<td>'.$i.'</td>
					<td>'.$rd['NAMA_TARIF'].'</td>';
				echo '<td class="text-right"> '.numformat($nominal_tarif).'</td>';
				echo '<td><input type="button" name="btnadd" id="btnadd" value="add" idtarif="'.$rd['ID'].'" nomtarif="'.$nominal_tarif.'" idxpasien="'.$idxpasien.'" idxdaftar="'.$idxdaftar.'" norawat="'.$norawat.'"  class="add btn btn-primary btn-sm" idkamar="'.$idkamar.'" nott="'.$nott.'" carabayar="'.$idcarabayar.'"></td>';
				echo '</tr>';
				$i++;
			}
			?></tbody></table>
</form>


<?php
		else:
			echo 'TIDAK ADA TINDAKAN';
		endif;
	
	
?>
	</div>
	<div class="col-6">
		<div id="load_tmp_cartbayar"></div>
	</div>
</div>	

        
    </div>
  </div>
</section>
<?=$this->include('tpl/footer_popup')?>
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



$('input[id^=txttglinput]').datetimepicker({
changeMonth: true,
changeYear: true,
yearRange: "-100:+0",
dateFormat: "yy-mm-dd",
timeFormat: "HH:mm"
});
 
var oTable = $('#datacontent').DataTable({
    paging: false,
    scrollY: '500px',
	scrollCollapse: true
	
 });
	
 

	 $('#datacontent tbody').on('click', '.add', function () {
     
		var idtarif 	= $(this).attr('idtarif');
		var idxpasien= $(this).attr('idxpasien');
		var idxdaftar= $(this).attr('idxdaftar');
		var nomtarif= $(this).attr('nomtarif');
		var norawat= $(this).attr('norawat');
		var idkamar= $(this).attr('idkamar');
		var nott= $(this).attr('nott');
		var carabayar= $(this).attr('carabayar');
		var dokter	= $('select#seldokter_tarif').val();
		var ot	= $('select#selperawat_tarif').val();
		var qty	= ($('select#selqty').val()=='')?'1':$('select#selqty').val();
		var tglinput	= $('#txttglinput').val();
		
		$.post('<?=base_url()?>pembayaran/cartbill_tmp_save_ranap',{idtarif:idtarif,idxpasien:idxpasien,idxdaftar:idxdaftar,norawat:norawat,idkamar:idkamar,nott:nott,carabayar:carabayar,dokter:dokter,tglinput:tglinput,ot:ot,qty:qty,nomtarif:nomtarif},function(data){
			$('#load_tmp_cartbayar').load('<?=base_url()?>pembayaran/cartbill_tmp/'+idxdaftar+'/'+idxpasien);
		
		});
	});
	$('#load_tmp_cartbayar').load('<?=base_url()?>pembayaran/cartbill_tmp/<?=$idxdaftar?>/<?=$idxpasien?>');


   <?php
$message=session()->get('message');
if ($message!='') { ?>
  toastr.options.positionClass = 'toast-bottom-full-width'; 
  toastr.success('<?=$message?>');
<?php }
?> 
}); /* e: doc ready */
</script>
</body>
</html>