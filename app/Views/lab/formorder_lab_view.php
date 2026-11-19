<?php
use App\Models\Mapp;
use App\Models\Mrajal;
use App\Models\Mranap;
use App\Models\Mpenunjang;
use App\Libraries\Lsimrs;
use App\Libraries\Lapp;
$this->request = \Config\Services::request();
$this->mapp = new Mapp();
$this->mrajal = new Mrajal();
$this->mranap= new Mranap();
$this->mpenunjang = new Mpenunjang();
$this->simrs = new Lsimrs();
$this->lapp = new Lapp();
$this->db = db_connect();
?>
<?= $this->extend('tpl/main') ?>
<?= $this->section('content') ?>
<?php 
if ($this->request->getGet('s') && trim($this->request->getGet('s'))!='4') {
  include APPPATH.'Views/lab/inc.pasien_bar.php'; 
} else if ($this->request->getGet('s') && trim($this->request->getGet('s'))=='4') {
  include APPPATH.'Views/lab/inc.pasien_bar_ranap.php'; 
} else {
  return redirect()->to(base_url('laboratorium'));
  exit();
}
?>
<section class="content">
  <div class="card card-outline card-info">
    <div class="card-header">
      <h3 class="card-title">Validasi Permintaan / Order Lab</h3>

      <?=card_element()?>
    </div>
    <div class="card-body">
    <?php
      $khash = trim($this->request->getGet('khash'));
    
      $qorder = $this->mpenunjang->pasien_order_lab($idx,$idp,$khash);
      $res_order =$qorder->getResultArray();
	    $link ='rawatjalan';
      if ($res_order[0]['JENIS_LAYANAN']=='2') {
        $link = 'rawatjalan';
      }	 else if ($res_order[0]['JENIS_LAYANAN']=='3') {
        $link = 'rawatjalan';
      }	 else if ($res_order[0]['JENIS_LAYANAN']=='4') {
        $link = 'rawatinap';
      }	 else if ($res_order[0]['JENIS_LAYANAN']=='5') {
        $link = 'kamarbersalin';
      }	 else if ($res_order[0]['JENIS_LAYANAN']=='6') {
        $link = 'kamaroperasi';
      }				 															
      $url_print =base_url().$link.'/order_lab_print?idp='.$res_order[0]['IDXPASIEN'].'&idx='.$res_order[0]['IDXDAFTAR'].'&khash='.$res_order[0]['KHASH'].'&print=ok';				
    ?>
									
  &nbsp; <div class="text-right pb-2"><a class="btn btn-default btn-sm" type="button" id="print_order" href="<?=$url_print?>" target="_blank" title="Print Order"> <i class="fa fa-print"> </i> Print Order </a></div>

            	
         <form name="myform1" id="myform1" action="<?=base_url()?>laboratorium/save_periksalab" method="post">
      <table class="table table-bordered table-striped table-hover" id="data" width="100%">                                    
        <thead class="bg-gradient-lightblue">
        <tr >
        <th width="10%">Tanggal</th>
        <th>Nama Tindakan</th>
        <th width="10%">Tarif</th>
        <th width="5%">Qty</th>
        <th width="10%">Sub Total Tarif</th>
        <th>Dokter Peminta</th>
        <th>Catatan</th>
          <th width="5%">&nbsp;</th>
        </tr>
        </thead>
        
        <tbody>
        <?php
        $total =$subtotal=0; $tarif = 0;
        if ($qorder->getNumRows() > 0 ) {
        foreach ($res_order as $rorder) {
          if (trim($rorder['KODEJASA'])!='') :
            $tarif = $this->simrs->get_tarif_nominal($rorder['KODEJASA'],$idkelompok_pasien);
				?>
            <tr>
            <td width="10%"><?=$rorder['TGLDAFTAR']?>
            <?=hidden_('txttglorder[]',$rorder['TGLDAFTAR']);?>	
        
            </td>
            <td><?=$rorder['NAMA_TARIF']?>
                <?=hidden_('txtkodejasa[]',$rorder['KODEJASA']);?>	
            </td>
            <td width="10%" class="text-right"><?=numformat($tarif)?>
                <?=hidden_('txttarif[]',$tarif);?>	
            </td>
            <td width="5%" class="text-right"><?=$rorder['QTY']?>
                <?=hidden_('txtqty[]',$rorder['QTY']);?>	
                
            </td>
            <td width="10%" class="text-right"><?php
                $subtotal = $tarif * $rorder['QTY'];
                echo numformat($subtotal,0,'');
                ?>

            </td>


            <td>
              <?php
              if (trim($rorder['KDDOKTER'])!='') {
                echo $this->simrs->get_nama_karyawan($rorder['KDDOKTER']);
              }
              
                echo hidden_('txtdrpengirim[]',$rorder['KDDOKTER']);	
                echo hidden_('txtkddokter[]',$rorder['KDDOKTER']);	
                ?></td>
                <td width="10%"><?=$rorder['CATATAN_ADDORDER']?>
                  <?=hidden_('txtcatatan_add[]',$rorder['CATATAN_ADDORDER']);?>	
                  
                </td>
              <td><input type="button" name="btnbatal" id="btndel" value="Batal" class="btn btn-warning btn-sm" kode="<?=$rorder['IDXORDERLAB']?>">
              <?=hidden_('txtidruang[]',$rorder['IDRUANG']);?>
              <?=hidden_('txtnott[]',$rorder['NOTT']);?>
              
              </td>
            </tr>
            <?php
            endif;
              $total = $total + $subtotal;
              } } ?>
              

            </tbody>
          <tr>
             <th width="10%"></th>
             <th></th>
             <th colspan="2">Total (Rp)</th>
             <th width="10%" class="text-right"> <?=numformat($total)?></th>
             <th></th>
             <th></th>
             <th width="5%">&nbsp;</th>
          </tr>
          </table>
          <br>
               <table class="table table-bordered table-striped table-hover" width="100%">
                <tr>
                <td width="10%">Tgl Periksa</td>
                <td width="40%"><?php 

				  $tgl_mulai = (!empty($rorder['TGL_MULAI_PERIKSA']) OR @$rorder['TGL_MULAI_PERIKSA']!='')?$rorder['TGL_MULAI_PERIKSA']:datenow();
          $tgl_pengambilan = (!empty($rorder['TGLPENGAMBILAN']) OR @$rorder['TGLPENGAMBILAN']!='')?$rorder['TGLPENGAMBILAN']:date('Y-m-d H:i');
				  
	  							echo text_date('txttgl_periksa',$tgl_mulai,'20','','[Tgl Periksa]')?></td>
                <td width="10%">No Periksa</td>
                <?php $no_periksa = (!empty($rorder['NOPERIKSA']))?$rorder['NOPERIKSA']:'';  ?>
                <td><?=text_('txtno_periksa',$no_periksa,'10','','[No Periksa]')?></td>
                </tr>
                <tr>
                  <td>Tgl Order</td>
                  <td><?php 
	 $tgl_order = (!empty($rorder['TGLDAFTAR']))?$rorder['TGLDAFTAR']:datenow();
	 								echo text_date('txttgl_order',$tgl_order,'20','','[Tgl Order]')?></td>
                  <td>Alasan Permintaan</td>
                  <td><?=text_('txtalasan_permintaan',$rorder['KET'],'255','required','[Alasan Permintaan]')?></td>
                </tr>
                <tr>
                  <td>Diagnosa</td>
                  <td><?=text_('txtdiag',$rorder['DIAGNOSA'],'255','required','[Diagnosa]')?></td>
                  <td>Jenis</td>
                  <td><?php
			$array_item =['Cito'=>'c','Elektif'=>'e'];
			echo radio_keyval('seljenis',$rorder['JENIS'],$array_item,'required');
			?></td>
                </tr>
                <tr>
                  <td>Tgl Pengambilan Sampel</td>
                  <td><?=text_datetime('txttgl_pengambilan',date_empty_1970($tgl_pengambilan),'20','required','[Tgl Pengambilan]')?></td>
                  <td></td>
                  <td></td>
                </tr>
                <tr>
                  <td colspan="4"><?php if ($rorder['STATUSID']==1) { 
                     if ($qorder->getNumRows()==0) {
                      echo '<div class="alert alert-danger mb-2"><strong>Order Tidak Boleh Kosong, Silahkan <i class="fa fa-plus"></i> Tambah Order Dulu</strong></div>';
                      }  else {
                    ?>
                    
                    <input type="submit" name="Submit" id="btnsubmit" value="Simpan & Proses Periksa" class="btn btn-info btn-sm">
                    <input type="button" name="btnbatal_all" id="btndel_all" value="Batalkan Semua" class="btn btn-warning btn-sm" kode="<?=$idx?>" khash="<?=$khash?>">    
                    <?php } ?>                   
                    <?php } else if ($rorder['STATUSID']==2) { 
				 
				echo '<div class="alert alert-danger"><strong>Order Sudah Proses Periksa, Silahkan  Untuk Order Lagi</strong></div>';  } ?>                  </td>
                 
                </tr>
               </table>
		<?php
    echo hidden_('txtidxdaftar',$idxdaftar);
    echo hidden_('txtidxpasien',$idxpasien);
	  echo hidden_('txtjenis_layanan',$rorder['JENIS_LAYANAN']);
    echo hidden_('txtkhash',$khash); 
    echo hidden_('txtkelas', $kelas);
    echo hidden_('txtnorawat', $norawat);
    echo hidden_('txtkdcarabayar', $idcarabayar);
    ?>
         </form>
            <p>&nbsp;</p>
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

   $('#addform').validate();
$('#myform1').validate();
$('input#btndel_all').on('click', function () {
		 if(confirm('Apakah Mau Membatalkan Transaksi ini?')){
			var kode 	= $(this).attr('kode');
			var khash 	= $(this).attr('khash');
			$.post('<?=base_url()?>laboratorium/batal_order_all',{kode:kode,khash:khash},function(data){
				window.location="<?=base_url()?>laboratorium/listorderlab";
			});
		 } 
		});
   $(".select2").select2();
 
<?php echo $this->lapp->js_dt_batal(base_url('laboratorium/batal_order'),base_url('laboratorium/formorder?s='.$this->request->getGet('s').'&idp='.$this->request->getGet('idp').'&idx='.$this->request->getGet('idx').'&khash='.$this->request->getGet('khash').''),'btndel'); ?>
	 
$( "#txttgl_order,#txttgl_periksa,#txttgl_pengambilan" ).datetimepicker({
changeMonth: true,
changeYear: true,
yearRange: "-20:+0",
dateFormat: "yy-mm-dd",
timeFormat: "HH:mm:ss"
});
$("#check_all").change(function () {
    $("input#check").prop('checked', $(this).prop("checked"));
});
	 
var atable = $('#data_add').DataTable( {
    paging:false,
		responsive: false,
		scrollY: '200px',
		scrollX: true,
		ScrollXInner: '100%',
		scrollCollapse: true,
		searching: true,
    autoWidth: false,
    fixedColumns: true
} );
   
$('a[data-toggle="pill"]').on('shown.bs.tab', function(e){
   atable.columns.adjust();
});

  $('input:checkbox[name=cektgl]').on('change click', function (e) {
e.preventDefault();
if ($(this).is(':checked')) {
$("#txttgl1,#txttgl2").removeAttr('disabled');
} else {
$("#txttgl1,#txttgl2").attr('disabled','disabled');
}
});   

<?php
if (@$rorder['STATUSID']==2) { ?>
$('#btnadd_order').remove(); 
<?php } 
$message=session()->get('message');
if ($message!='') { ?>
  toastr.options.positionClass = 'toast-bottom-full-width'; 
  toastr.success('<?=$message?>');
<?php }
?> 
 }); 
 </script>
<?= $this->endSection() ?>  