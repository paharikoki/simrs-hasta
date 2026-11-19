<?php
use App\Models\Mapp;
use App\Models\Mrajal;
use App\Models\Mok;
use App\Libraries\Lsimrs;
use App\Libraries\Lapp;
$this->request = \Config\Services::request();
$this->mapp = new Mapp();
$this->mrajal = new Mrajal();
$this->mok = new Mok();
$this->simrs = new Lsimrs();
$this->lapp = new Lapp();
$this->db = db_connect();
?>
<?= $this->extend('tpl/main') ?>
<?= $this->section('content') ?>
<?php include(APPPATH.'Views/okrajal/inc.pasien_bar.php'); ?>
<section class="content">
  <div class="card card-outline card-info">
    <div class="card-header">
      <h3 class="card-title">E-MEDICAL RECORD OK RAJAL</h3>
      <?=card_element()?>
    </div>
    <div class="card-body">
    <?php echo $this->lapp->menu_emr($menuid,$current); $koderm = 'RM-28';  ?> 
    <?php
             echo  '<h5 class="pt-3 border-bottom">Form Laporan Operasi ('.$koderm.')</h5>';
             $diag_qry = $this->mok->qlaporan_operasi($idxdaftar,$idxpasien,$koderm); 
             foreach ($diag_qry->getResultArray() as $dvd);
              $total_rows = $diag_qry->getNumRows(); 
             

             $sql1 = $this->mok->get_operasi_1($idxdaftar,$idxpasien);
              foreach ($sql1->getResultArray() as $rdata);	

            $id= !empty($dvd['ID']) ? $dvd['ID'] :  '';
            $idoperasi= (!empty($dvd['IDOPERASI']) OR @$dvd['IDOPERASI']!='') ? $dvd['IDOPERASI'] :  $rdata['ID'];
            $nama_operasi	= !empty($dvd['NAMA_TINDAKAN']) ? $dvd['NAMA_TINDAKAN'] : $rdata['NAMA_TINDAKAN'];
            // $idkamar= !empty($dvd['IDKAMAR']) ? $dvd['IDKAMAR'] :  $rdata['IDKAMAR'];
            // $nott= !empty($dvd['NOTT']) ? $dvd['NOTT'] :  '';
            $idkamar_ok= !empty($dvd['IDKAMAR_OK']) ? $dvd['IDKAMAR_OK'] :  $rdata['IDKAMAR_OK'];
            $nott_ok= !empty($dvd['NOTT_OK']) ? $dvd['NOTT_OK'] :  $rdata['NOTT_OK'];
            $jam_mulai	= !empty($dvd['JAM_MULAI']) ? $dvd['JAM_MULAI'] : $rdata['JAM_MULAI'];
            $jam_selesai	= !empty($dvd['JAM_SELESAI']) ? $dvd['JAM_SELESAI'] : date('Y-m-d H:i');
            $waktu	= !empty($dvd['WAKTU']) ? $dvd['WAKTU'] : '';
            $jenis = !empty($dvd['JENIS_OP']) ? $dvd['JENIS_OP'] : $rdata['JENIS_OP'];
            $diag_pra_bedah = !empty($dvd['DIAG_PRA_BEDAH']) ? $dvd['DIAG_PRA_BEDAH'] : $rdata['DIAG_PRA_BEDAH'];
            $diag_pasca_bedah = !empty($dvd['DIAG_PASCA_BEDAH']) ? $dvd['DIAG_PASCA_BEDAH'] : '';
            $operator	= !empty($dvd['KDDOKTER']) ? $dvd['KDDOKTER'] : $rdata['KDDOKTER'];
            $anestesi = !empty($dvd['KDDOKTER_AN']) ? $dvd['KDDOKTER_AN'] : $rdata['KDDOKTER_AN'];
            $asisten_1= !empty($dvd['ASISTEN_1']) ? $dvd['ASISTEN_1'] : $rdata['ASISTEN_1'];
            $asisten_2 = !empty($dvd['ASISTEN_2']) ? $dvd['ASISTEN_2'] : $rdata['ASISTEN_2'];
            $instrumen = !empty($dvd['ID_INSTRUMEN']) ? $dvd['ID_INSTRUMEN'] : $rdata['ID_INSTRUMEN'];
            $_arrvar_dokter = ['GOLONGAN_OP','JENIS_ANESTESI','JENIS_IMPLAN','PERDARAHAN','DRAIN_TAMPON','TRANFUSI','JARINGAN_SISI','KOMPLIKASI','DIKIRIM_PEMERIKSAAN',
            'DIKIRIM_PEMERIKSAAN_YA','LAPORAN_RINCIAN','INSTRUKSI_PASCA'];
            foreach ( $_arrvar_dokter as $val) :  
                    ${$val} = (!empty($dvd[''.$val.'']) OR @$dvd[''.$val.'']!='')?@$dvd[''.$val.'']:'';
            endforeach;		
            $join_opeartor = !empty($dvd['JOIN_OPERATOR']) ? $dvd['JOIN_OPERATOR'] : $rdata['JOIN_OPERATOR'];
           
            $created_by = !empty($dvd['CREATED_BY']) ? $dvd['CREATED_BY'] : '';
            $created_date = !empty($dvd['CREATED_DATE']) ? $dvd['CREATED_DATE'] : '';
             ?>
				<div class="text-right pb-1">
	<?php
 if ($total_rows  > 0 ) { ?>
<div align="right">
<a href="<?=base_url()?>okrajal/print_laporan_operasi?idp=<?php echo $idxpasien; ?>&idx=<?=$idxdaftar?>&print=ok" target="_blank">
	<?=btn_print_small('btncetak','Cetak Laporan')?> </a>
</div>
<br>
<?php } 

?>
    
</div>	
     <form name="myform1" id="myform1" method="post" action="<?=base_url('okrajal/save_laporan_operasi')?>"> 
					<?=hidden_('txtidxdaftar',$idxdaftar)?>
					<?=hidden_('txtidxpasien',$idxpasien)?>
					<?=hidden_('txtidkamar', $idkamar)?>
          <?=hidden_('txtnott', @$nott)?>
          <?=hidden_('txtidkamar_ok', @$idkamar_ok)?>
          <?=hidden_('txtnott_ok', @$nott_ok)?>
					<?=hidden_('txtjenis_layanan', '3')?>
					<?=hidden_('txtkelas',$kelas)?>	
			 		<?=hidden_('txtkode_rm',$koderm)?> 
           <?=hidden_('txtID',$id)?> 
           <?=hidden_('txtIDOPERASI',$idoperasi)?> 
           <?=hidden_('seljoin_op',$join_opeartor)?>
           <div class="text-right p-2">
        <?php
					$button = btn_submit_small();
			 
      if ($total_rows > 0 ) {
          if ( session()->get( 'idp') == $created_by ) {
          echo $button;
          } else {
          echo '';
          }
      } else {
          if ( session()->get( 'idprofesi' ) == '6'
          OR session()->get( 'idprofesi' ) == '4' ) {
          echo $button;
          } else {
          echo '';
        }
      }
      ?>
      </div>
        <?php include (APPPATH."Views/okrajal/forms/flaporan_operasi.php"); ?> 
        <div class="text-left p-2">
        <?php
					$button = btn_submit_small();
			 
      if ($total_rows > 0 ) {
          if ( session()->get( 'idp') == $created_by ) {
          echo $button;
          } else {
          echo '';
          }
      } else {
          if ( session()->get( 'idprofesi' ) == '6'
          OR session()->get( 'idprofesi' ) == '4' ) {
          echo $button;
          } else {
          echo '';
        }
      }
        ?>
       
     
      </div>  
     </form>
			
     <?php
        $ql = $this->mok->get_operasi_join($idxdaftar,$idxpasien);
        if ($ql->getNumRows() > 0) {
           
     ?>
					
<h5 class="pt-3 border-bottom"> Laporan Operasi Join operator  <button name="btnadd_laporan" id="btnadd_laporan" class="btn btn-sm btn-info" data-idx="<?=$idxdaftar?>" data-idp="<?=$idxpasien?>">Add Laporan Operasi</button></h5>
<?php
$qlist = $this->mok->get_laporan_operasi($idxdaftar,$idxpasien);
if ($qlist->getNumRows() > 0) {
 
?>
<table id="listdata" class="table table-bordered table-striped" width="100%">
<thead>
<tr class="bg-gradient-cyan">
<th>No</th>
<th>Tgl. Operasi</th>
<th>Nama Operasi</th>
<th>Dokter Operator</th>
<th>Dokter Anestesi</th>
<th>Asisten 1</th>
<th>Diagnosa Pra Bedah</th>
<th>Diagnosa Pasca Bedah</th>
</tr>
</thead>
<tbody>
  <?php  $no=1; foreach($qlist->getResultArray() as $rlist) : ?>
<tr>
<td><?=$no?></td>
<td><?=$rlist['JAM_MULAI']?> s/d <?=$rlist['JAM_SELESAI']?>
<?php
if ($rlist['CREATED_BY'] == session()->get('idp')) {
  echo '<br><a href="#" onCLick="popUp(\''.base_url().'okrajal/edit_laporan_operasi/'.$idxdaftar.'/'.$idxpasien.'?id='.enc_dec(1,$rlist['ID']).'\')" class="btn btn-xs btn-info">';
  echo '<i class="fa fa-edit"></i></a>  &nbsp;';
echo '<button type="button" name="btndel" id="btndel" class="btn btn-xs btn-danger" kode="'.enc_dec(1,$rlist['ID']).'"><i class="fa fa-times"></i> </button> &nbsp;';


}
echo '&nbsp; <a href="'.base_url().'okrajal/print_laporan_operasi?idp='.$rlist['IDXPASIEN'].'&idx='.$rlist['IDXDAFTAR'].'&idt='.$rlist['ID'].'&print=ok" target="_blank" class="btn btn-xs btn-default"><i class="fa fa-print"></i> Print</a>';
?>

</td>
<td><?=$rlist['NAMA_TINDAKAN']?></td>
<td><?=$this->simrs->get_nama_karyawan($rlist['KDDOKTER'])?></td>
<td><?=$this->simrs->get_nama_karyawan($rlist['KDDOKTER_AN'])?></td>
<td><?=$this->simrs->get_nama_karyawan($rlist['ASISTEN_1'])?></td>
<td><?=$rlist['DIAG_PRA_BEDAH']?></td>
<td><?=$rlist['DIAG_PASCA_BEDAH']?></td>
</tr>
<?php $no++;  endforeach; ?>
</tbody>    
</table>

<?php } } ?>				
    
            
    </div>
  </div>
</section>
<?= $this->endSection() ?>
<?= $this->section('add_script') ?>
<script src="<?=PLUGIN_URL?>ckeditor/ckeditor.js"></script>
<link href="<?=PLUGIN_URL?>jquery-ui/jquery-ui-timepicker-addon.min.css" rel="stylesheet" type="text/css">
<script src="<?=PLUGIN_URL?>jquery-ui/jquery-ui-timepicker-addon.min.js"></script> 
<script type="text/javascript" src="<?=PLUGIN_URL?>moment/moment-timezone-with-data.min.js"></script>

<script>
function toTimeZone(time, zone) {
    var format = 'HH:mm:ss';
    return moment(time, format).tz(zone).format(format);
}

	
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
	

$("#myform1").validate( {
ignore: [],
rules: {

  "txtlaporan": {
      required: function(){CKEDITOR.instances.txtlaporan.updateElement();}
  },
  "txtinstruksi_pasca": {
      required: function(){CKEDITOR.instances.txtinstruksi_pasca.updateElement();}
  }
	
},
messages : {

"txtlaporan": { required: "Harus Diisi"},
"txtinstruksi_pasca": { required: "Harus Diisi"}
},
errorPlacement: function(error, element) {

							if (element.attr("name")=="txtlaporan" && element.attr("name")=="txtinstruksi_pasca")
							{
												
									error.insertBefore("textarea.ckeditor");
							}

							else {
									error.insertAfter(element);
							}
				}
})

  $( "#txtjam_mulai" ).datetimepicker({
    changeMonth: true,
    changeYear: true,
    dateFormat: "dd-mm-yy", 
    timeFormat: "HH:mm",
    yearRange: "-1:+0",
    defaultDate: "+1w",
    changeMonth: true,
    numberOfMonths: 1,
    onClose: function( selectedDate ) {
    $( "#txtjam_selesai" ).datetimepicker( "option", "minDate", selectedDate );
    }
  });
  $( "#txtjam_selesai" ).datetimepicker({
    changeMonth: true,
    changeYear: true,
    dateFormat: "dd-mm-yy",
    timeFormat: "HH:mm", 
    yearRange: "-1:+1",
    defaultDate: "+1w",
    changeMonth: true,
    numberOfMonths: 1,
    onClose: function( selectedDate ) {
    $( "#txtjam_mulai" ).datetimepicker( "option", "maxDate", selectedDate );
    }
  });
  var otable = $("#listdata").DataTable({
              "processing": false,
              "serverSide": false,
              "responsive": true,  
              "autoWidth": false,
              orderCellsTop: "true",
              fixedHeader: "true",
              select: "true"
  });            
  $('button#btnadd_laporan').on('click', function (e) {  
    e.preventDefault();
    var idx = $(this).data('idx');
    var idp = $(this).data('idp');
    popUp('<?=base_url()?>okrajal/add_laporan_operasi/'+idx+'/'+idp);
  });


  $('#listdata tbody').on('click', 'button#btndel', function () {   
	 if(confirm('Apakah Mau Menghapus data ini?')){
		var kode 	= $(this).attr('kode');
		$.post('<?=base_url()?>okrajal/batal_laporan_operasi',{kode:kode},function(data){
		window.location="<?=base_url()?>okrajal/asmedis_laporan_operasi?idx=<?=$idxdaftar?>&idp=<?=$idxpasien?>";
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