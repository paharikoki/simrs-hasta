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
$koderm = '';		
echo 	 '<h5 class="pt-3 border-bottom">Rencana & Implementasi Kebidanan </h5>';		
if ($this->request->getGet('mod')==='edit' && $this->request->getGet('id')) {
  $id = enc_dec(2, $this->request->getGet('id')); 

 $qk = $this->mranap->qimplementasi_keb($id,$idxpasien,$idxdaftar);
  $total_rows = $qk->getNumRows();
if ($total_rows > 0) {
$rk = $qk->getResultArray();
$id = $rk[0]['id_diagnosakep'];
$tgl= $rk[0]['TGL_ASESMEN'];	
$SHIFT= $rk[0]['SHIFT'];	
$id_diagnosis = $rk[0]['id_diagnosis'];
$id_penyebab = $rk[0]['id_penyebab'];
$id_gejala = $rk[0]['id_gejala'];
$id_kriteria_hasil = $rk[0]['id_kriteria_hasil'];
$id_int_observasi = $rk[0]['id_int_observasi'];
$id_int_terapeutik = $rk[0]['id_int_terapeutik'];
$id_int_edukasi = $rk[0]['id_int_edukasi'];
$id_int_kolaborasi = $rk[0]['id_int_kolaborasi'];
$id_imp_observasi = $rk[0]['id_imp_observasi'];
$id_imp_terapeutik = $rk[0]['id_imp_terapeutik'];
$id_imp_edukasi = $rk[0]['id_imp_edukasi'];
$id_imp_kolaborasi = $rk[0]['id_imp_kolaborasi'];
$KETERANGAN = $rk[0]['KETERANGAN'];
$created_by =  $rk[0]['CREATED_BY'];	

}

} else {

$id =  $SHIFT =  ''; 
$id_diagnosis  = $id_penyebab = $id_gejala = $id_kriteria_hasil = '';
$id_int_observasi = $id_int_terapeutik = $id_int_edukasi = $id_int_kolaborasi = '';
$id_imp_observasi = $id_imp_terapeutik = $id_imp_edukasi = $id_imp_kolaborasi = '';
$KETERANGAN = '';
$created_by = $total_rows = ''; 
$tgl = date('Y-m-d H:i');
}

if ($this->request->getGet('mod') && $this->request->getGet('mod')=='edit') {
	$judul = '<i class="fa fa-edit"></i> Edit ';
			$collapse = '';
   } else {
	$judul = '<i class="fa fa-plus"></i> Tulis ';
		  $collapse = 'collapsed-card';
   }
?>		


<section id="adddata" class="content pt-4">
    <div class="card <?=$collapse?> card-outline card-secondary" id="tulistransfer">
    <div class="card-header">
      <div class="card-title font-weight-bold"><a data-card-widget="collapse" style="cursor:pointer;"><?=$judul?></a>  </div>
    </div>    
    <div class="card-body">				
     <form method="post" name="myform" id="myform" action="<?=base_url()?>rawatinap/save_implementasi_keb">
        <?=hidden_('txtidxdaftar',$idxdaftar)?>
        <?=hidden_('txtidxpasien',$idxpasien)?>
      	<?=hidden_('txtidruang',$idkamar)?>
		<?=hidden_('txtnott',$nott)?>
        <?=hidden_('txtID', $id)?>
        <?=hidden_('txtjenis_layanan', '4')?>		
        <?=hidden_('txtida', $ida)?>
        <table class="table table-bordered table-hover" width="100%">
          <tr>
            <td width="15%">Tanggal</td>
            <td width="35%"><?=text_datetime('txttgl',$tgl,'20','required','[YYYY-mmm-dd]')?></td>
            <td width="15%">Shift</td>
            <td> <select name="selshift" id="selshift" class="required form-control form-control-sm">
                <option value="">[ Pilih ]</option>
                <?php
                $qshift = $this->simrs->shift_jaga();
                foreach($qshift as $key=>$val):
                $sel = ($SHIFT==$val)?' selected':'';
                echo '<option value="'.$val.'"'.$sel.'>'.$key.'</option>';
                endforeach;
                ?>
                </select></td>
          </tr>
        </table>
		<table class="table table-bordered table-hover" width="100%">
    <tr>
     <td width="15%">Keterangan / Catatan Rencana Kebidanan</td>
     <td width="85%"><?php 
	
     echo textarea_('txtketerangan',$KETERANGAN,'255','required ckeditor','[Keterangan / Catatan]');
	 echo '<strong>*) Bisa Diisi GPA UK dan lain-lainnya </strong>';
     ?></td>
    </tr>
</table>
      	<?php
      		include (APPPATH."Views/ranap/forms/inc.askeb_1.php");
     	?>
    		<div class="box-footer pt-2 pb-2">
        <?php
		
        $button = btn_submit_small();
        //echo $button;

        if ( $total_rows > 0 ) {
          if ( $created_by == session()->get('idp') ) {
            echo $button;
          } else {
            echo '';
          }
        } else  {
          if ( session()->get('idprofesi')=='3' OR session()->get('idprofesi')=='6' ) {
            echo $button;
          } else {
            echo '';
          }
        }
        ?>
			</div>
 	</form>
	</div>
	</div>
</section>

 <h5 class="pt-2 border-bottom">Data</h5>
	<?php
	 $qlist = $this->mranap->qimplementasi_keb($id=0,$idxpasien,$idxdaftar);
	 if ( $qlist->getNumRows() > 0 )	 {				
	?>
  <div class="text-right p-2">
    <a href="<?=base_url('rawatinap/print_diagnosa_keb?idx='.$idxdaftar.'&idp='.$idxpasien.'&print=ok')?>" class="btn btn-xs btn-default" target="_blank"><i class="fa fa-print"></i> Print Diagnosa & Intervensi</a>
    <a href="<?=base_url('rawatinap/print_implementasi_keb?idx='.$idxdaftar.'&idp='.$idxpasien.'&print=ok')?>" class="btn btn-xs btn-default" target="_blank"><i class="fa fa-print"></i> Print Implementasi </a>
    </div>					
 				
 <table width="100%" class="table table-bordered table-hover table-striped" id="datalist">
  <thead>
    <tr class="bg-teal">
		<td width="15%">Tanggal & Jam</td>
		<td width="10%">Shift</td>
		<td width="15%">Diagnosis</td>
		<td width="20%">Intervensi</td>
		<td width="20%">Implementasi</td>
		<td width="15%">Nama & Tanda Tangan</td>
	</tr>
	</thead>	
	<tbody>
		<?php
		foreach ($qlist->getResultArray() as $rlist) :
    $id_diagnosis = $rlist['id_diagnosis'];
    $id_penyebab = $rlist['id_penyebab'];
    $id_gejala = $rlist['id_gejala'];
    $id_kriteria_hasil = $rlist['id_kriteria_hasil'];
	$id_int_observasi = $rlist['id_int_observasi'];
	$id_int_terapeutik = $rlist['id_int_terapeutik'];
	$id_int_edukasi = $rlist['id_int_edukasi'];
	$id_int_kolaborasi = $rlist['id_int_kolaborasi'];
	$id_imp_observasi = $rlist['id_imp_observasi'];
	$id_imp_terapeutik = $rlist['id_imp_terapeutik'];
	$id_imp_edukasi = $rlist['id_imp_edukasi'];
	$id_imp_kolaborasi = $rlist['id_imp_kolaborasi'];
		?>
   	<tr>
       	<td><?php echo dateformatindo($rlist['TGL_ASESMEN'],92);
				 if ( $rlist['CREATED_BY'] == session()->get( 'idp' ) ) {
           	echo '<br><a href="'.base_url().'rawatinap/implementasi_askeb?ida='.$ida.'&mod=edit&id='.enc_dec(1,$rlist['id_diagnosakep']).'" class="btn btn-xs btn-info" title="Edit Data"><i class="fa fa-edit"></i></a>  &nbsp;';
			echo '<a href="#" id="btndel" kode="'.enc_dec(1,$rlist['id_diagnosakep']).'" class="btn btn-xs btn-danger" title="Hapus Data"><i class="fa fa-times"></i></a>';
					  
         } 
	
		 ?></td>
		<td><?php $array_item = $this->simrs->shift_jaga(); echo extract_radio_single($rlist['SHIFT'], $array_item); ?></td>
    <td>   <?php
			if ($id_diagnosis!=''):
			$_arrd = [];	
			$_arrd = explode('#',$id_diagnosis);
	
				for ($i=0;$i<count($_arrd);$i++) :
				$sql = $this->db->query("select * from askeb_diagnosis where KODE='".@$_arrd[$i]."' order by KODE ASC");
				if($sql->getNumRows() > 0){
					foreach($sql->getResultArray() as $ds) {
						if(!empty($_arrd[$i])) {
							if($_arrd[$i]==$ds['KODE']){ echo ' - '.$ds['NAMA_DIAGNOSIS'].'<br>'; }
						} 
					}
					
				} else {
					echo 'Tidak ada diagnosis di kategori tersebut';
				}
				
				endfor;	
			endif;			
			?>  </td>
    <td> <div id="int_observasipilih">
							<strong class="text-success">- Monitor</strong> <br>
					 <?php
							if ($id_diagnosis!='' && $id_int_observasi!='0'):
								$_arrd = explode('#',$id_diagnosis);
		  for ($i=0;$i<count($_arrd);$i++) :
	      $qds = $this->db->query("select KODE,NAMA_DIAGNOSIS from askeb_diagnosis where KODE='".$_arrd[$i]."'");
		  $rds = $qds->getResultArray();
		  	echo '<strong>'.@$rds[0]['NAMA_DIAGNOSIS'].'</strong><br>';		
						$_arr = explode('#',$id_int_observasi);
		  for ($j=0;$j<count($_arr);$j++) {
			  $sql	= $this->db->query("select * from askeb_int_observasi where KODE = '".$_arr[$j]."' order by KODE ASC");
			   $ds = $sql->getResultArray();
			  if (@$rds[0]['KODE']==@$ds[0]['KODEDIAGNOSIS']) :
					 echo '- '.$ds[0]['OBSERVASI'].'<br>'; 
				endif;	
			
			}
				endfor;		
			
				endif;			
			?>
     </div>	
				 <br>
					<div id="int_terapeutikpilih">
							<strong class="text-success">- Mandiri </strong><br>
					 <?php
						if ($id_diagnosis!='' && $id_int_terapeutik!='0'):
							$_arrd = explode('#',$id_diagnosis);
		  for ($i=0;$i<count($_arrd);$i++) :
	      $qds = $this->db->query("select KODE,NAMA_DIAGNOSIS from askeb_diagnosis where KODE='".$_arrd[$i]."'");
		  $rds = $qds->getResultArray();
		  	echo '<strong>'.@$rds[0]['NAMA_DIAGNOSIS'].'</strong><br>';		
						$_arr = explode('#',$id_int_terapeutik);
		  for ($j=0;$j<count($_arr);$j++) {
			  $sql	= $this->db->query("select * from askeb_int_terapi where KODE = '".$_arr[$j]."' order by KODE ASC");
			   $ds = $sql->getResultArray();
			  if (@$rds[0]['KODE']==@$ds[0]['KODEDIAGNOSIS']) :
					 echo '- '.$ds[0]['TERAPI'].'<br>'; 
				endif;	
			
			}
				endfor;		
						
				endif;
			?>
     </div>	
					<br>
					<div id="int_edukasipilih">
						<strong class="text-success">- Edukasi</strong> <br>
					 <?php
					
						if ($id_diagnosis!='' && $id_int_edukasi!='0'):
							$_arrd = explode('#',$id_diagnosis);
		  for ($i=0;$i<count($_arrd);$i++) :
	      $qds = $this->db->query("select KODE,NAMA_DIAGNOSIS from askeb_diagnosis where KODE='".$_arrd[$i]."'");
		  $rds = $qds->getResultArray();
		  	echo '<strong>'.@$rds[0]['NAMA_DIAGNOSIS'].'</strong><br>';		
						$_arr = explode('#',$id_int_edukasi);
		  for ($j=0;$j<count($_arr);$j++) {
			  $sql	= $this->db->query("select * from askeb_int_edukasi where KODE = '".$_arr[$j]."' order by KODE ASC");
			   $ds = $sql->getResultArray();
			  if (@$rds[0]['KODE']==@$ds[0]['KODEDIAGNOSIS']) :
					 echo '- '.$ds[0]['EDUKASI'].'<br>'; 
				endif;	
			
			}
				endfor;		
						
		
				endif;
			?>
     </div>	
					<br>
					<div id="int_kolaborasipilih">
						<strong class="text-success">- Kolaborasi</strong> <br>
					 <?php
						if ($id_diagnosis!='' && $id_int_kolaborasi!='0'):
							$_arrd = explode('#',$id_diagnosis);
		  for ($i=0;$i<count($_arrd);$i++) :
	      $qds = $this->db->query("select KODE,NAMA_DIAGNOSIS from askeb_diagnosis where KODE='".$_arrd[$i]."'");
		  $rds = $qds->getResultArray();
		  	echo '<strong>'.@$rds[0]['NAMA_DIAGNOSIS'].'</strong><br>';		
						$_arr = explode('#',$id_int_kolaborasi);
		  for ($j=0;$j<count($_arr);$j++) {
			  $sql	= $this->db->query("select * from askeb_int_kolaborasi where KODE = '".$_arr[$j]."' order by KODE ASC");
			   $ds = $sql->getResultArray();
			  if (@$rds[0]['KODE']==@$ds[0]['KODEDIAGNOSIS']) :
					 echo '- '.$ds[0]['KOLABORASI'].'<br>'; 
				endif;	
			
			}
				endfor;		
						
				endif;
			?>
     </div>	 </td>
    <td><div id="imp_observasipilih">
							<strong class="text-success">- Monitor</strong> <br>
					 <?php 
						if ($id_diagnosis!='' && $id_imp_observasi!='0'):
							$_arrd = explode('#',$id_diagnosis);
		  for ($i=0;$i<count($_arrd);$i++) :
	      $qds = $this->db->query("select KODE,NAMA_DIAGNOSIS from askeb_diagnosis where KODE='".$_arrd[$i]."'");
		  $rds = $qds->getResultArray();
		  	echo '<strong>'.@$rds[0]['NAMA_DIAGNOSIS'].'</strong><br>';		
						$_arr = explode('#',$id_imp_observasi);
		  for ($j=0;$j<count($_arr);$j++) {
			  $sql	= $this->db->query("select * from askeb_imp_observasi where KODE = '".$_arr[$j]."' order by KODE ASC");
			   $ds = $sql->getResultArray();
			  if (@$rds[0]['KODE']==@$ds[0]['KODEDIAGNOSIS']) :
					 echo '- '.$ds[0]['OBSERVASI'].'<br>'; 
				endif;	
			
			}
				endfor;		
						
			
				endif;	
			?>
     </div>	
					<br>
					<div id="imp_terapeutikpilih">
						<strong class="text-success">- Mandiri</strong> <br>
					 <?php
							if ($id_diagnosis!=''  && $id_imp_terapeutik!='0'):
							$_arrd = explode('#',$id_diagnosis);
		  for ($i=0;$i<count($_arrd);$i++) :
	      $qds = $this->db->query("select KODE,NAMA_DIAGNOSIS from askeb_diagnosis where KODE='".$_arrd[$i]."'");
		  $rds = $qds->getResultArray();
		  	echo '<strong>'.@$rds[0]['NAMA_DIAGNOSIS'].'</strong><br>';		
						$_arr = explode('#',$id_imp_terapeutik);
		  for ($j=0;$j<count($_arr);$j++) {
			  $sql	= $this->db->query("select * from askeb_imp_terapi where KODE = '".$_arr[$j]."' order by KODE ASC");
			   $ds = $sql->getResultArray();
			  if (@$rds[0]['KODE']==@$ds[0]['KODEDIAGNOSIS']) :
					 echo '- '.$ds[0]['TERAPI'].'<br>'; 
				endif;	
			
			}
				endfor;		
						
			
				endif;	
			?>
     </div>	
					<br>
					<div id="imp_edukasipilih">
						<strong class="text-success">- Edukasi</strong> <br>
					 <?php
							if ($id_diagnosis!='' && $id_imp_edukasi!='0'):
							$_arrd = explode('#',$id_diagnosis);
		  for ($i=0;$i<count($_arrd);$i++) :
	      $qds = $this->db->query("select KODE,NAMA_DIAGNOSIS from askeb_diagnosis where KODE='".$_arrd[$i]."'");
		  $rds = $qds->getResultArray();
		  	echo '<strong>'.@$rds[0]['NAMA_DIAGNOSIS'].'</strong><br>';		
						$_arr = explode('#',$id_imp_edukasi);
		  for ($j=0;$j<count($_arr);$j++) {
			  $sql	= $this->db->query("select * from askeb_imp_edukasi where KODE = '".$_arr[$j]."' order by KODE ASC");
			   $ds = $sql->getResultArray();
			  if (@$rds[0]['KODE']==@$ds[0]['KODEDIAGNOSIS']) :
					 echo '- '.$ds[0]['EDUKASI'].'<br>'; 
				endif;	
			
			}
				endfor;		
						
				endif;
			?>
     </div>	
				<br>	
			<div id="imp_kolaborasipilih">
				<strong class="text-success">- Kolaborasi</strong> <br>
					 <?php
				if ($id_diagnosis!='' && $id_imp_kolaborasi!='0'):
					$_arrd = explode('#',$id_diagnosis);
		  for ($i=0;$i<count($_arrd);$i++) :
	      $qds = $this->db->query("select KODE,NAMA_DIAGNOSIS from askeb_diagnosis where KODE='".$_arrd[$i]."'");
		  $rds = $qds->getResultArray();
		  	echo '<strong>'.@$rds[0]['NAMA_DIAGNOSIS'].'</strong><br>';		
						$_arr = explode('#',$id_imp_kolaborasi);
		  for ($j=0;$j<count($_arr);$j++) {
			  $sql	= $this->db->query("select * from askeb_imp_kolaborasi where KODE = '".$_arr[$j]."' order by KODE ASC");
			   $ds = $sql->getResultArray();
			  if (@$rds[0]['KODE']==@$ds[0]['KODEDIAGNOSIS']) :
					 echo '- '.$ds[0]['KOLABORASI'].'<br>'; 
				endif;	
			
			}
				endfor;		
				
				endif;
			?>
     </div>	   </td>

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

  $( "#txttgl" ).datetimepicker({
changeMonth: true,
changeYear: true,
yearRange: "-2:+1",
dateFormat: "yy-mm-dd",
timeFormat: "HH:mm"
});
	
$('form#myform').validate();


$('#datalist td').on('click', 'a#btndel', function () {
	 	if(confirm('Apakah kamu ingin menghapus data ini?')){
      var kode 	= $(this).attr('kode');
			$.post('<?=base_url('rawatinap/del_implementasi_keb')?>',{kode:kode},function(){
			window.location="<?=base_url('rawatinap/implementasi_askeb?ida='.$this->request->getGet('ida').'')?>";
		});
	 	} 
});

/* s: askep script */
 var oTable = $('#listdata_askep').DataTable({
    paging: false,
    scrollY: '300px', 
    scrollCollapse: true,
    responsive: true,
    autoWidth: false
});

 $checks = $("input#askep_diagnosis");
	 $("input#askep_diagnosis").on('change',function(){
	  var idstring2 = new Array();
        $("input#askep_diagnosis:checked").each(function() {
          idstring2.push($(this).val());
        });
		var idstring3 = idstring2.join("#");	
	   $.get('<?=base_url()?>ajaxload/askeb2_1',{iddiagnosis:idstring3,load_penyebab:'true'},function(data){
		  $('#penyebabpilih').html(data);
      
		})
		$.get('<?=base_url()?>ajaxload/askeb2_1',{iddiagnosis:idstring3,load_gejala:'true'},function(data){
		  $('#gejalapilih').html(data);
	  })
		
		$.get('<?=base_url()?>ajaxload/askeb2_1',{iddiagnosis:idstring3,load_luaran:'true'},function(data){
		  $('#luaranpilih').html(data);
	  })
		 
		$.get('<?=base_url()?>ajaxload/askeb2_1',{iddiagnosis:idstring3,load_kriteriahasil:'true'},function(data){
		  $('#kriteriahasilpilih').html(data);
	  }) 
		 
		$.get('<?=base_url()?>ajaxload/askeb2_1',{iddiagnosis:idstring3,load_int_observasi:'true'},function(data){
		  $('#int_observasipilih').html(data);
	  }) 
		 
		$.get('<?=base_url()?>ajaxload/askeb2_1',{iddiagnosis:idstring3,load_int_terapeutik:'true'},function(data){
		  $('#int_terapeutikpilih').html(data);
	  }) 
		 
		$.get('<?=base_url()?>ajaxload/askeb2_1',{iddiagnosis:idstring3,load_int_edukasi:'true'},function(data){
		  $('#int_edukasipilih').html(data);
	  }) 
		 
		$.get('<?=base_url()?>ajaxload/askeb2_1',{iddiagnosis:idstring3,load_int_kolaborasi:'true'},function(data){
		  $('#int_kolaborasipilih').html(data);
	  })  
		 
		$.get('<?=base_url()?>ajaxload/askeb2_1',{iddiagnosis:idstring3,load_imp_observasi:'true'},function(data){
		  $('#imp_observasipilih').html(data);
	  }) 
		 
		$.get('<?=base_url()?>ajaxload/askeb2_1',{iddiagnosis:idstring3,load_imp_terapeutik:'true'},function(data){
		  $('#imp_terapeutikpilih').html(data);
	  }) 
		 
		$.get('<?=base_url()?>ajaxload/askeb2_1',{iddiagnosis:idstring3,load_imp_edukasi:'true'},function(data){
		  $('#imp_edukasipilih').html(data);
	  }) 
		 
		$.get('<?=base_url()?>ajaxload/askeb2_1',{iddiagnosis:idstring3,load_imp_kolaborasi:'true'},function(data){
		  $('#imp_kolaborasipilih').html(data);
	  })   
		 
  });
	/* e: sdki script */  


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