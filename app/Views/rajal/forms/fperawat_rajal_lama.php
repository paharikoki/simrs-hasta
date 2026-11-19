<?php include (APPPATH."Views/rajal/forms/inc.header_asperawat.php"); ?>
<table class="table table-bordered table-hover" width="100%">

    <tr>
        <td colspan="2" class="bg-teal">SUBYEKTIF</td>
    </tr>
   
		
    <tr>
        <td width="20%">Keluhan Utama</td>
        <td width="80%"><?php
        echo textarea_('txtkeluhan_utama',$ANAMNESIS,'500','required ckeditor','[Keluhan Utama]');
        ?>
       </td>
    </tr>
    <tr>
        <td width="20%">Alergi</td>
        <td><?php 
        $array_item=['0'=>'Tidak','1'=>'Ya']; 
        echo radio_with_text('alergi',$RIWAYAT_ALERGI,$array_item,'required'); ?></td>
    </tr>
</table>
	
<?php if ($rpx[0]['JENISKELAMIN']=='P') : include (APPPATH."Views/rajal/forms/inc.status_kehamilan.php");  endif; ?>
<?php include (APPPATH."Views/rajal/forms/inc.ttv_kasus_lama.php"); ?>
<?php include (APPPATH."Views/rajal/forms/inc.nyeri.php"); ?>
   
<?php include (APPPATH."Views/rajal/forms/inc.perawat_penunjang_new.php"); ?>
<?php include (APPPATH."Views/rajal/forms/inc.askep_kasus_lama.php"); ?>
<table class="table table-bordered table-hover" width="100%">
  <tr>
    <td colspan="2" class="bg-teal"">PLANNING</td>
  </tr>
</table>
<?php include (APPPATH."Views/rajal/forms/inc.berkas_dibawa.php"); ?>