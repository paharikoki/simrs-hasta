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
<?php include(APPPATH.'Views/rajal/inc.pasien_bar.php')?> 
<section class="content">
  <div class="card card-outline card-info">
    <div class="card-header">
      <h3 class="card-title">E-MEDICAL RECORD RAWAT JALAN</h3>
      <?=card_element()?>
    </div>
    <div class="card-body">
    <?php echo $this->lapp->menu_emr($menuid,$current); ?> 
						
      
<?php

echo '<h5 class="pt-3 border-bottom">Resep Kacamata</h5>';
$jenis_layanan = 3;
if ($this->request->getGet('mod') && $this->request->getGet('mod')=='edit_rk') {
$sql2 = "SELECT *
		  FROM t_resep_kacamata
		  WHERE ID='".$this->request->getGet('idt')."' limit 1";

$qry2 =$this->db->query($sql2);
foreach ($qry2->getResultArray() as $rdata2); 
$IDT	= !empty($rdata2['ID']) ? $rdata2['ID'] : '';
$IDRUANG	= !empty($rdata2['IDRUANG']) ? $rdata2['IDRUANG'] : '';
$NOTT	= !empty($rdata2['NOTT']) ? $rdata2['NOTT'] : '';
$KDDOKTER=$rdata2['KDDOKTER'];
$TGL_RESEP=dateformatindo($rdata2['TGL_RESEP'],92);
$SPHD_JAUH_1= !empty($rdata2['SPHD_JAUH']) ? explode('#',$rdata2['SPHD_JAUH'])[0] : '';
$SPHD_JAUH_2= !empty($rdata2['SPHD_JAUH']) ? explode('#',$rdata2['SPHD_JAUH'])[1] : '';
$CYLD_JAUH_1= !empty($rdata2['CYLD_JAUH']) ? explode('#',$rdata2['CYLD_JAUH'])[0] : '';
$CYLD_JAUH_2= !empty($rdata2['CYLD_JAUH']) ? explode('#',$rdata2['CYLD_JAUH'])[1] : '';
$AXIS_JAUH_1= !empty($rdata2['CYLAXIS_JAUH']) ? explode('#',$rdata2['CYLAXIS_JAUH'])[0] : '';
$AXIS_JAUH_2= !empty($rdata2['CYLAXIS_JAUH']) ? explode('#',$rdata2['CYLAXIS_JAUH'])[1] : '';
$SPHD_DEKAT_1= !empty($rdata2['SPHD_DEKAT']) ? explode('#',$rdata2['SPHD_DEKAT'])[0] : '';
$SPHD_DEKAT_2= !empty($rdata2['SPHD_DEKAT']) ? explode('#',$rdata2['SPHD_DEKAT'])[1] : '';
$CYLD_DEKAT_1= !empty($rdata2['CYLD_DEKAT']) ? explode('#',$rdata2['CYLD_DEKAT'])[0] : '';
$CYLD_DEKAT_2= !empty($rdata2['CYLD_DEKAT']) ? explode('#',$rdata2['CYLD_DEKAT'])[1] : '';
$AXIS_DEKAT_1= !empty($rdata2['CYLAXIS_DEKAT']) ? explode('#',$rdata2['CYLAXIS_DEKAT'])[0] : '';
$AXIS_DEKAT_2= !empty($rdata2['CYLAXIS_DEKAT']) ? explode('#',$rdata2['CYLAXIS_DEKAT'])[1] : '';
$PRISMA_KANAN_1= !empty($rdata2['PRISMA_KANAN']) ? explode('#',$rdata2['PRISMA_KANAN'])[0] : '';    
$PRISMA_KANAN_2= !empty($rdata2['PRISMA_KANAN']) ? explode('#',$rdata2['PRISMA_KANAN'])[1] : '';
$PRISMA_KIRI_1= !empty($rdata2['PRISMA_KIRI']) ? explode('#',$rdata2['PRISMA_KIRI'])[0] : '';    
$PRISMA_KIRI_2= !empty($rdata2['PRISMA_KIRI']) ? explode('#',$rdata2['PRISMA_KIRI'])[1] : '';    
$CENTRA_JAUH = $rdata2['CENTRA_JAUH'];
$CENTRA_DEKAT = $rdata2['CENTRA_DEKAT'];
$JEMBATAN_HIDUNG = $rdata2['JEMBATAN_HIDUNG'];
$JEMBATAN_HIDUNG_UKURAN_1= !empty($rdata2['JEMBATAN_HIDUNG_UKURAN']) ? explode('#',$rdata2['JEMBATAN_HIDUNG_UKURAN'])[0] : '';    
$JEMBATAN_HIDUNG_UKURAN_2= !empty($rdata2['JEMBATAN_HIDUNG_UKURAN']) ? explode('#',$rdata2['JEMBATAN_HIDUNG_UKURAN'])[1] : '';    
$JEMBATAN_HIDUNG_UKURAN_3= !empty($rdata2['JEMBATAN_HIDUNG_UKURAN']) ? explode('#',$rdata2['JEMBATAN_HIDUNG_UKURAN'])[2] : '';
$LEBAR_HIDUNG = $rdata2['LEBAR_HIDUNG'];
$LEBAR_MUKA = $rdata2['LEBAR_MUKA'];
$GAIT = $rdata2['GAIT'];
$CONDONG = $rdata2['CONDONG'];
$JENIS_WARNA_KACA = $rdata2['JENIS_WARNA_KACA'];
$MODEL_REGANGAN = $rdata2['MODEL_REGANGAN'];
$CREATED_BY = $rdata2['CREATED_BY'];
$CREATED_DATE = $rdata2['CREATED_DATE'];

} else {
	
	$IDT = $CREATED_BY = '';
	$IDRUANG=@$idkamar; $NOTT=@$nott;
	$TGL_RESEP= dateformatindo(datenow(),92);
  $KDDOKTER = session()->get('idp');
}	
?>

    <form method="post" name="myform" id="myform" action="<?=base_url()?>rawatjalan/save_resep_kacamata" >

		<?=hidden_('txtidxdaftar',$idxdaftar)?>
		<?=hidden_('txtidxpasien',$idxpasien)?>
		<?=hidden_('txtidkamar',$kdpoly)?>
    <?=hidden_('txtnott',@$nott)?>
		<?=hidden_('baru',$this->request->getGet('baru'))?>
		<?=hidden_('txtID', @$IDT)?>
		<?=hidden_('kdcarabayar',$idcarabayar)?>
		<?=hidden_('txtjenis_layanan',@$jenis_layanan)?>
		<?=hidden_('txtnorawat',$norawat)?>
   
  <?php
    include (APPPATH."Views/rajal/forms/fresep_kacamata.php");
  ?>
  <div class=" pt-2 pb-2">
      <?php
        $button = btn_submit_small();
        if ( session()->get('idprofesi') =='3' OR session()->get('idprofesi') =='4' OR session()->get('idprofesi') == '6' ) {
          echo $button;
        } else {
          echo '';
        }

      ?>
    </div>  
 </form>
 <p>&nbsp;</p>

  <?php
    $no=1;
    $sql = $this->db->query("SELECT a.*,b.fullname as NAMADOKTER
      FROM t_resep_kacamata a
      LEFT JOIN v_alldokter b ON a.KDDOKTER=b.ID
      WHERE a.IDXPASIEN='".$idxpasien."' and a.STATUSID='1' 
      ORDER BY a.TGL_RESEP DESC");
    $results = $sql->getResultArray();
    if (count($results)>0) {
      echo   '<h5>Data  Resep Kacamata</h5>';
   
  
  ?>
  <table id="data" class="table table-bordered table-hover table-striped" width="100%">
    <thead>
      <tr class="bg-gradient-teal">
         <th width="15%">Tgl Resep</th>
        <th width="20%">Dokter</th>
        <th width="10%">Sph D Jauh</th>
        <th width="10%">Cyl D Jauh</th>
        <th width="10%">Axis Jauh</th>
        <th width="10%">Sph D Dekat</th>
        <th width="10%">Cyl D Dekat</th>
        <th width="10%">Axis Dekat</th>
       
      </tr>
    </thead>
    <tbody>
      <?php
        foreach ($results as $row) {

        $SPHD_JAUH_1= !empty($row['SPHD_JAUH']) ? explode('#',$row['SPHD_JAUH'])[0] : '';
        $SPHD_JAUH_2= !empty($row['SPHD_JAUH']) ? explode('#',$row['SPHD_JAUH'])[1] : '';
        $CYLD_JAUH_1= !empty($row['CYLD_JAUH']) ? explode('#',$row['CYLD_JAUH'])[0] : '';
        $CYLD_JAUH_2= !empty($row['CYLD_JAUH']) ? explode('#',$row['CYLD_JAUH'])[1] : '';
        $AXIS_JAUH_1= !empty($row['CYLAXIS_JAUH']) ? explode('#',$row['CYLAXIS_JAUH'])[0].' <sup>o</sup>' : '';
        $AXIS_JAUH_2= !empty($row['CYLAXIS_JAUH']) ? explode('#',$row['CYLAXIS_JAUH'])[1].' <sup>o</sup>' : '';
        $SPHD_DEKAT_1= !empty($row['SPHD_DEKAT']) ? explode('#',$row['SPHD_DEKAT'])[0] : '';
        $SPHD_DEKAT_2= !empty($row['SPHD_DEKAT']) ? explode('#',$row['SPHD_DEKAT'])[1] : '';
        $CYLD_DEKAT_1= !empty($row['CYLD_DEKAT']) ? explode('#',$row['CYLD_DEKAT'])[0] : '';
        $CYLD_DEKAT_2= !empty($row['CYLD_DEKAT']) ? explode('#',$row['CYLD_DEKAT'])[1] : '';
        $AXIS_DEKAT_1= !empty($row['CYLAXIS_DEKAT']) ? explode('#',$row['CYLAXIS_DEKAT'])[0].' <sup>o</sup>' : '';
        $AXIS_DEKAT_2= !empty($row['CYLAXIS_DEKAT']) ? explode('#',$row['CYLAXIS_DEKAT'])[1].' <sup>o</sup>' : '';
          $btn =  '';
	   if (session()->get('idp')==$row['CREATED_BY']) :
	   $btn = 
       '<a href="'.base_url().'rawatjalan/resep_kacamata?idx='.$row['IDXDAFTAR'].'&idp='.$row['IDXPASIEN'].'&baru='.$this->request->getGet('baru').'&mod=edit_rk&idt='.$row['ID'].'" title="Edit Data" class="btn btn-xs btn-info"><i class="fa fa-edit"></i></a> 
       <a href="#" title="Hapus Data" class="btn btn-xs btn-danger" id="hapus_data" kode="'.$row['ID'].'"><i class="fa fa-times" ></i></a>'; 
      endif; 
      $btn .=' <a href="'.base_url().'cetak/print_resep_kacamata?idp='.$idxpasien.'&idx='.$idxdaftar.'&idt='.$row['ID'].'&print=ok" title="Print Data" class="btn btn-xs btn-default" id="print_data" target="_blank"><i class="fa fa-print" ></i> </a>';
          echo '<tr>';
          echo '<td>'.dateformatindo($row['TGL_RESEP'],92).$btn.'</td>';
          echo '<td>'.$row['NAMADOKTER'].'</td>';
          echo '<td>Kanan : '.$SPHD_JAUH_1.' <br> Kiri : '.$SPHD_JAUH_2.'</td>';
          echo '<td>Kanan : '.$CYLD_JAUH_1.' <br> Kiri : '.$CYLD_JAUH_2.'</td>';
          echo '<td>Kanan : '.$AXIS_JAUH_1.' <br> Kiri : '.$AXIS_JAUH_2.'</td>';
          echo '<td>Kanan : '.$SPHD_DEKAT_1.' <br> Kiri : '.$SPHD_DEKAT_2.'</td>';
          echo '<td>Kanan : '.$CYLD_DEKAT_1.' <br> Kiri : '.$CYLD_DEKAT_2.'</td>';
          echo '<td>Kanan : '.$AXIS_DEKAT_1.' <br> Kiri : '.$AXIS_DEKAT_2.'</td>';
          echo '</tr>';
          $no++;
        }
      ?>
    </tbody>
  </table> 
  <?php } ?>         
    </div>
  </div>
</section>
<?= $this->endSection() ?>
<?= $this->section('add_script') ?>
<script src="<?=PLUGIN_URL?>ckeditor/ckeditor.js"></script>
<link href="<?=PLUGIN_URL?>jquery-ui/jquery-ui-timepicker-addon.min.css" rel="stylesheet" type="text/css">
<script src="<?=PLUGIN_URL?>jquery-ui/jquery-ui-timepicker-addon.min.js"></script> 

	
<script>
$(document).ready(function(){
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
	

	
$("#myform").validate();	
$( "#txttgl_resep").datetimepicker({
  changeMonth: true,
  changeYear: true,
  yearRange: "-1:+1",
  dateFormat: "dd-mm-yy",
  timeFormat: "HH:mm"
});

$('#data tbody').on('click', '#hapus_data', function () {
	 if(confirm('Apakah Mau Menghapus data ini?')){
		var kode 	= $(this).attr('kode');
		$.post('<?=base_url('rawatjalan/del_resep_kacamata')?>',{kode:kode},function(data){
		window.location="<?=base_url('rawatjalan/resep_kacamata?idx='.$this->request->getGet('idx').'&idp='.$this->request->getGet('idp').'&baru='.$this->request->getGet('baru').'')?>";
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
	
});
</script>
<?= $this->endSection() ?>