<?php include APPPATH.'Views/ranap/forms/inc.header_asperawat.php';	 ?>
<table class="table table-bordered table-hover" width="100%">
	<tr>
	  <td width="15%">Cara Masuk</td>
	  <td width="35%"><?php 
				$array_item =['Jalan tanpa bantuan'=>'1','Digendong'=>'2','Kursi roda'=>'3','Brankard'=>'4'];
				echo radio_keyval('selcaramasuk',$CARA_MASUK,$array_item,'required');
		  
		  ?></td>
	  <td width="15%">Asal Masuk</td>
	  <td width="35%"><?php $_arrasalmasuk = array('IGD'=>'2','Klinik Rawat Jalan'=>'3'); 
		  foreach ($_arrasalmasuk as $key => $val) :
		   $sel = ($ASAL_MASUK==$val)?' checked':'';
		  echo '<label class="radio-inline font-weight-normal"><input type="radio" class="required simple" value="'.$val.'" name="selasalmasuk" '.$sel.'>
					'.$key.'</label> &nbsp; &nbsp;'; 
		  
		  endforeach;
		  
		  ?></td>
  </tr>

</table>	
<?php include (APPPATH."Views/ranap/forms/inc.anamnesis.php"); ?>
<?php include (APPPATH."Views/ranap/forms/inc.psiko_sosial.php"); ?>
<?php include (APPPATH."Views/ranap/forms/inc.ttv.php"); ?>
<?php include (APPPATH."Views/ranap/forms/inc.breathing.php"); ?>
<?php include (APPPATH."Views/ranap/forms/inc.blood.php"); ?>
<?php include (APPPATH."Views/ranap/forms/inc.brain.php"); ?>
<?php include (APPPATH."Views/ranap/forms/inc.bladder.php"); ?>
<?php include (APPPATH."Views/ranap/forms/inc.bowel.php"); ?>
<?php include (APPPATH."Views/ranap/forms/inc.bone.php"); ?>

<?php include (APPPATH."Views/ranap/forms/inc.endokrin_hygiene.php"); ?>


  <?php include (APPPATH."Views/rajal/forms/inc.nyeri.php"); ?>
<table class="table table-bordered table-hover" width="100%">
    <tr>
      <td>Untuk pasien tidak sadar (GCS < 15 ) lakukan skrining dan asesmen menggunakan CPOT (Critical Care Observation Tool) <br>
				Skor CPOT : <?=text_simple_size('txtskor_cpot',$SKOR_CPOT,'5','','20')?>
				</td>
    </tr>
</table>

<table class="table table-bordered table-hover" width="100%">
    <tr>
      <td width="20"><strong>Asesmen  Nutrisi, Fungsional, dan Risiko Jatuh</strong></td>
    </tr>
</table>
 <?php include (APPPATH."Views/ranap/forms/inc.malnutrition_screening.php"); ?>
 <?php include (APPPATH."Views/ranap/forms/inc.barthel_index.php"); ?>
 <?php include (APPPATH."Views/ranap/forms/inc.ontario_fall.php"); ?>
 <?php include (APPPATH."Views/ranap/forms/inc.braden_scale.php"); ?>


<table class="table table-bordered" width="100%">
  <tr>
    <td width="40%"><strong>Risiko menular atau infeksius</strong><br>pasien dengan penyakit menular atau infeksius</td>
		<td><?=radio_ya_tidak_1('selrisiko_infeksius',$RISIKO_INFEKSIUS,'1')?> <strong>( lanjutkan asesmen pasien risiko menular, RM 141 )</strong></td>
  </tr>
</table>	
<?php include (APPPATH."Views/ranap/forms/inc.pengkajian_kognitif.php"); ?>
<?php include (APPPATH."Views/ranap/forms/inc.pengkajian_depresi.php"); ?>
<?php include (APPPATH."Views/ranap/forms/inc.restrain.php"); ?>
<?php include (APPPATH."Views/ranap/forms/inc.national_ews.php"); ?>
<?php include (APPPATH."Views/ranap/forms/inc.discharge_edukasi.php"); ?>
<?php include (APPPATH."Views/ranap/forms/inc.perawat_penunjang.php"); ?>
<?php include (APPPATH."Views/ranap/forms/inc.askep_1.php"); ?>
<table class="table table-bordered" width="100%">
<tr>
    <td width="15%">Dilaporkan ke DPJP, pada tanggal</td>
    <td width="35%"><?=text_datetime('txttgl_lapor_dpjp',$TGL_DPJP,'20','required','Dilaporkan ke DPJP, tanggal')?></td>
    <td width="15%">DPJP</td>
    <td width="35%"><?=$this->simrs->get_alldokter_1($DPJP,'1','seldpjp')?></td>
  </tr>
</table>	
<p>&nbsp;</p>