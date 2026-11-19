<?php include (APPPATH."Views/rajal/forms/inc.header_asbidan.php"); ?>	   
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
        <td width="20%">Riwayat Kehamilan Saat ini</td>
        <td>
		    <table width="100%" border="0">
  <tbody>
    <tr>
      <td width="15%">ANC</td>
      <td width="35%">&nbsp; <?php
        echo text_simple_size('txtanc',$ANC,'10','required','20');
        ?>
        kali</td>
      <td width="15%">Tempat</td>
      <td width="35%"><?php
        echo text_simple_size('txttempat',$TEMPAT,'200','required','20');
        ?></td>
    </tr>
    <tr>
      <td>Masalah</td>
      <td><?php
        echo text_simple_size('txtmasalah_kehamilan',$MASALAH,'200','required','20');
        ?></td>
      <td></td>
      <td>&nbsp;</td>
    </tr>
  </tbody>
</table>
		    </td>
  </tr>
  <tr>
        <td width="20%">Alergi</td>
        <td><?php 
        $array_item=['0'=>'Tidak','1'=>'Ya']; 
        echo radio_with_text('alergi',$RIWAYAT_ALERGI,$array_item,'required'); ?></td>
    </tr>
</table>

 <?php include (APPPATH."Views/rajal/forms/inc.ttv_kasus_lama.php"); ?>
	<table class="table table-bordered table-hover" width="100%">
    
							<tr>
                    <td width="20%">Berat Badan Sebelum Hamil</td>
                    <td><?php
        echo text_simple_size('txtbb_sebelumnya',$BB_SEBELUM_HAMIL,'20','','[BB Sebelum Hamil]');
        ?> Kg</td>
                <td></td>
                <td></td>
              </tr>
           
    </table>
	<table width="100%" class="table table-bordered table-hover">
	  <tbody>
	    <tr>
	      <td width="20%" valign="top">Pemeriksaan Kehamilan</td>
	      <td width="80%"><table width="100%" border="0">
	        <tbody>
	          <tr>
	            <td width="15%">Leopold I</td>
	            <td width="35%"><?php
        echo text_simple_size('txtleopold1',$LEOPOLD_I,'100','','20');
        ?></td>
	            <td width="15%">Leopold II</td>
	            <td width="35%"><?php
          echo text_simple_size('txtleopold2',$LEOPOLD_II,'100','','20');
        ?></td>
            </tr>
	          <tr>
	            <td>Leopold III</td>
	            <td><?php
         echo text_simple_size('txtleopold3',$LEOPOLD_III,'100','','20');
        ?></td>
	            <td>Leopold IV</td>
	            <td><?php
         echo text_simple_size('txtleopold4',$LEOPOLD_IV,'100','','20');
        ?></td>
            </tr>
	          <tr>
	            <td>HIS</td>
	            <td><?php
         echo text_simple_size('txthis',$HIS,'100','','20');
        ?></td>
	            <td>TBJ</td>
	            <td><?php
        echo text_simple_size('txttbj',$TBJ,'100','','20');
        ?></td>
            </tr>
	          <tr>
	            <td>DJJ</td>
	            <td><?php
        echo text_simple_size('txtdjj',$DJJ,'100','','20');
        ?></td>
	            <td>&nbsp;</td>
	            <td>&nbsp;</td>
            </tr>
          </tbody>
        </table></td>
      </tr>
	    <tr>
	      <td width="20%">Pemeriksaan Dalam</td>
	      <td width="89%"><table width="100%" border="0">
  <tbody>
    <tr>
      <td width="15%">V/V</td>
      <td width="85%"><?php
        echo text_simple_size('txtvv',$VV,'100','','20');
        ?></td>
    </tr>
    <tr>
      <td>VT</td>
      <td><?php
        echo text_simple_size('txtvt',$VT,'100','','20');
        ?></td>
    </tr>
  </tbody>
</table>
</td>
      </tr>
    </tbody>
</table>
<?php include (APPPATH."Views/rajal/forms/inc.nyeri.php"); ?>
  
  
<?php include (APPPATH."Views/rajal/forms/inc.perawat_penunjang_new.php"); ?>
   

<table class="table table-bordered table-hover" width="100%">
  <tr>
    <td colspan="2" class="bg-teal"">ASESMEN</td>
  </tr>
</table>

<?php include (APPPATH."Views/rajal/forms/inc.askeb_kasus_lama.php"); ?>
   

<table class="table table-bordered table-hover" width="100%">
  <tr>
    <td colspan="2" class="bg-teal"">PLANNING</td>
  </tr>
</table>
<?php include (APPPATH."Views/rajal/forms/inc.berkas_dibawa.php"); ?>

