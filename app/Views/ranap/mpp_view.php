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
			if ($this->request->getGet('mod')==='edit_mpp' && $this->request->getGet('id')) {
				 $id = trim($this->request->getGet('id')); //enc_dec(2, $this->request->getGet('id')); 
				$judul = '<i class="fa fa-edit"></i> Edit';
        $collapse = '';
				$qk = $this->mranap->mpp_edit($id);
				if ($qk->getNumRows() > 0) {
        $rdata2 = $qk->getResultArray();
        $IDT	= $rdata2[0]['ID'];
        $IDRUANG	= $rdata2[0]['IDRUANG'];
        $NOTT	= $rdata2[0]['NOTT'];
        $TANGGAL	= $rdata2[0]['TANGGAL'];
        $KELOLA_MPP	= $rdata2[0]['KELOLA_MPP'];
        $KESIMPULAN_MPP	= $rdata2[0]['KESIMPULAN_MPP'];
        $CREATED_BY= $rdata2[0]['CREATED_BY'];
        $CREATED_DATE=$rdata2[0]['CREATED_DATE'];
        }
 			
			} else {
				 $judul = '<i class="fa fa-plus"></i> Tambah Data';
				$collapse = 'collapsed-card';
        $TANGGAL=datenow();
        $IDT = $CREATED_BY = '';
        $IDRUANG = $idkamar;
        $NOTT = $nott;
        $KESIMPULAN_MPP = $KELOLA_MPP	= $CREATED_DATE = '';
			}
			?>
          <h5 class="pt-3 border-bottom">Manajer Pelayanan Pasien (MPP)</h5>
						<section id="adddata" class="content pt-4">
    <div class="card <?=$collapse?> card-outline card-secondary">
    <div class="card-header">
      <h3 class="card-title font-weight-bold"><a data-card-widget="collapse" style="cursor:pointer;"><?=$judul?></a></h3>
     
    </div>
    <div class="card-body">
						<form method="post" name="form_mpp" id="form_mpp" action="<?=base_url('rawatinap/save_mpp')?>">
							
      <?=hidden_('txtidxdaftar',$idxdaftar)?>
      <?=hidden_('txtidxpasien',$idxpasien)?>
      <?=hidden_('txtidkamar',$idkamar)?>
      <?=hidden_('txtnott',$nott)?>
			<?=hidden_('txtID', @$IDT)?>
      <?=hidden_('txtida',$ida)?>
     
      <table class="table table-bordered table-hover">
     <tr>
     <td width="20%">Tanggal</td>
     <td><?=text_date('txttgl',@$TANGGAL,'20','required col-4','[Tanggal MPP]')?></td>
     </tr>
	 <tr>
      <td width="20%">Screening Kasus Kelola MPP</td>
      <td>
      <?php
		 
    //  $array_item = array('Pasien Readmisi kurang dari satu bulan'=>'1',
    //   'Pasien dengan komorbiditas penyakit fisik lebih dari satu'=>'2',
    //   'Pasien Kasus Forensik'=>'3',
    //   'Sesuai Clinical Judgement DPJP Perlu Kelola MPP'=>'4',
    //   'Pasien kondisi readmisi dengan hari perawatan < 30 hari'=>'5');
$array_item = kelola_mpp();
	   
      echo checkbox_1('selkelola_mpp',@$KELOLA_MPP,$array_item,'required');
     
      ?>
       </td>
  </tr>
   <tr>
         <td width="20%"><strong>KESIMPULAN PASIEN KASUS KELOLA MPP</strong></td>
         <td>
          <?=hidden_('txtkesimpulan_kasus_mpp',$KESIMPULAN_MPP)?>
         
          
          <div id="kesimpulankasus_mpp">
          <?php
		      if ($KESIMPULAN_MPP==1) echo 'YA'; else echo 'TIDAK';
		      ?>
         </div>
         
        
        </td>
  </tr>

</table>
						 <div class="box-footer pt-2 pb-2">
        <?php
        $button = btn_submit_small();

          if ( session()->get('idprofesi') != '') {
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
    <p>&nbsp;</p>

<?php
$q = $this->db->query("select a.* from t_mpp a
where a.IDXDAFTAR='".$idxdaftar."' and a.STATUSID=1  order by a.CREATED_DATE DESC,a.ID DESC");
if ($q->getNumRows() > 0 ) {
?>
<h5>Data MPP</h5>

 <?php
//if ($row['KESIMPULAN_MPP']==1) { 
$qcount_mpp = $this->mranap->get_evaluasi_mpp($idxdaftar,"and CATATAN IS NULL");
$jml_mpp = $qcount_mpp->getNumRows();

$qcount_mpp1 = $this->mranap->get_evaluasi_mpp($idxdaftar,"and CATATAN IS NOT NULL");
$jml_mpp1 = $qcount_mpp1->getNumRows();
?>
<div class="text-right m-2">
<a href="#" id="forma_mpp"><button type="button" class="btn btn-default btn-sm"><i class="fas fa-file"></i> Form A. Evaluasi Awal MPP <span class="badge bg-primary"><?=$jml_mpp?></span></button></a>
&nbsp;
<a href="#" id="formb_mpp"><button type="button" class="btn btn-default btn-sm"><i class="fas fa-file"></i> Form B. Catatan MPP <span class="badge bg-primary"><?=$jml_mpp1?></span></button></a> &nbsp;
</div>
<? //} ?>

 <table id="data" class="table table-bordered table-striped table-hover" width="100%">
<thead>
<tr class="bg-teal">

<th width="3%"> No </th>
<th width="10%"> Tanggal </th>
<th width="37%">Kelola MPP</th>
<th width="5%">Kesimpulan</th>
<th width="15%">Petugas </th>

</tr>
</thead>
<tbody>
<?
$no =1;
foreach ($q->getResultArray() as $row) :
?>
<tr>
<td> <?=$no?></td>
<td> <?=dateformatindo($row['TANGGAL'],92)?><br>
<?
	   if (session()->get('idp')==$row['CREATED_BY']) :
	   ?>
       <a href="<?=base_url('rawatinap/mpp?ida='.$this->request->getGet('ida').'&mod=edit_mpp&id='.$row['ID'].'')?>" title="Edit Data" class="btn btn-sm btn-info"><i class="fa fa-pen" ></i></a> 
       <a href="#" title="Hapus Data" class="btn btn-sm btn-danger" id="hapus_data" kode="<?=$row['ID']?>"><i class="fa fa-times" ></i></a> 
       <? endif; ?>
</td>
<td> 

 <?php 
     $array_item = kelola_mpp();
     echo  extract_checkbox_val($row['KELOLA_MPP'],$array_item);
   ?>
</td>
<td> <?php if ($row['KESIMPULAN_MPP']==1) echo 'Ya'; else echo 'Tidak'; ?></td>
<td> <?php echo $this->simrs->dsp_ttd_small($row['CREATED_BY']); ?> <br>  <?=$this->simrs->get_nama_karyawan($row['CREATED_BY'])?>


</td>
</tr>
<? 
$no++;
endforeach;
?>
</tbody>
</table>
<br>
<? } ?>        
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

  $('form#form_mpp').validate();
   
   $('#data tbody').on('click', '#hapus_data', function () {
    if(confirm('Apakah Mau Menghapus data ini?')){
     var kode 	= $(this).attr('kode');
     $.post('<?=base_url('rawatinap/del_mpp')?>',{kode:kode},function(data){
     window.location="<?=base_url('rawatinap/mpp?ida='.$this->request->getGet('ida').'')?>";
     });
    } 
   });
   
 $('#txttgl').datetimepicker({
 changeMonth: true,
 changeYear: true,
 yearRange: "-2:+1",
 dateFormat: "yy-mm-dd",
 timeFormat: "HH:mm"
 });
 
 $('input:checkbox[id=selkelola_mpp]').change(function(event){
    event.preventDefault();
    var val = $('input:checkbox[id=selkelola_mpp]:checked'); 
  //  if (val.is(':checked').length > 3) {
  if (val.length > 3) { 
     $('input#txtkesimpulan_kasus_mpp').val(1);
    $('div#kesimpulankasus_mpp').text('YA');	
   } else {
     $('input#txtkesimpulan_kasus_mpp').val(0);
      $('div#kesimpulankasus_mpp').text('TIDAK');	
   }
   
 });

 $('a#forma_mpp').on('click',function() {
    popUp('<?=base_url()?>rawatinap/form_a_mpp?ida=<?=$ida?>');
 })
	
$('a#formb_mpp').on('click',function() {
    popUp('<?=base_url()?>rawatinap/form_b_mpp?ida=<?=$ida?>');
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