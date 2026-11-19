<div id="thankyou" style="display:none" class="alert alert-primary"><p><span class="txtresponse">Data Berhasil Disimpan </span>
<button type="button" class="btn btn-default btn-sm" data-dismiss="modal" onclick="javascript:window.location.reload()">Close</button></p></div>
<form role="form" name="myform" id="myform_modal" method="post">
<table class="table table-bordered table-responsive" width="80%">
<tr>
<td width="20%">Nama</td>
<td><?=$row[0]['NAMA']?></td> 
</tr>
<tr>
<td>Kelas</td>
<td>
<?php
$mapp = model('mapp');
$q1 = $mapp->qkelas($row[0]['KELAS']);
$r1 =  $q1->getResult('array');
echo $r1[0]['KELAS'];
?>    
</td>
</tr>
<tr>
<td>Jumlah Tempat Tidur</td>
<td><?=$row[0]['JUMLAH_TT']?></td>
</tr>
<tr>
<td>Tambah No Tempat Tidur</td>
<td>
<input type="text" name="txtno" id="txtno" class="form-control form-control-sm" maxlength="5" size="10">
<input type="hidden" name="txtID" id="txtID" class="form-control input-sm " value="<?=$row[0]['ID']?>">
<input type="hidden" name="txtTT" id="txtTT" class="form-control input-sm " value="<?=$row[0]['JUMLAH_TT']?>">
</td>
</tr>
</table>

<button type="submit" class="btn btn-primary btn-sm" id="simpan">Simpan</button>
<button type="reset" class="btn btn-warning btn-sm">Reset</button>
<div id="idload"></div>
</form>
<br><br>
<form role="form" name="myform2" id="myform2" method="post">
 
<div id="listruang"></div>

<input type="hidden" name="txtID" id="txtID" class="form-control input-sm " value="<?=$row[0]['ID']?>">
 <label class="checkbox-inline"><input type="checkbox" id="checkAll" class="simple"/>  <strong>Check All</strong> </label> &nbsp; | With Checked :<input type="submit" class="btn btn-primary btn-sm" id="aktifkan" name="aktifkan" value="Aktifkan">   <input type="submit" class="btn btn-warning btn-sm" id="nonaktifkan" name="nonaktifkan" value="Non Aktifkan">  
 <input type="submit" class="btn btn-danger btn-sm" id="hapuspermanen" name="hapuspermanen" value="Hapus Permanen">
</form>
<br>
<script type="text/javascript">
jQuery(document).ready(function() {
   
				$("#listruang").load('<?=base_url()?>/master/listruang/<?=$row[0]['ID']?>');
		   
	 $("#checkAll").change(function () {
    $("input#check").prop('checked', $(this).prop("checked"));
});
 jQuery("#myform2").validate({
  	        submitHandler: function(form) {
                jQuery("#simpan").hide();
                var loader = jQuery('<img src="<?=IMG_URL?>ajax-loader1.gif" alt="loading...">').insertAfter("#idload");
                var param = jQuery(form).serialize();

                jQuery.ajax({
                    type: "POST",
                    url: "<?=base_url()?>/master/detail_ruang_cek_save",
                    data: param,
                    success: function() {
                        jQuery('#myform_modal').hide();
						jQuery('#myform2').hide();
                        jQuery('#thankyou').show();
                        loader.hide();
					}
    
                });
                return false;
            }
        });

  jQuery("#myform_modal").validate({
  	  rules: {
    txtno: {
      required: true/*,
      number: true*/
    }
  },
            submitHandler: function(form) {
                /*jQuery("#simpan").hide();*/
                var loader = jQuery('<img src="<?=IMG_URL?>ajax-loader1.gif" alt="loading...">').insertAfter("#idload");
                var param = jQuery(form).serialize();

                jQuery.ajax({
                    type: "POST",
                    url: "<?=base_url()?>/master/detail_ruang_save",
                    data: param,
                    success: function() {
                        /*jQuery('#myform_modal').hide();*/
                        jQuery('#thankyou').show();
                        loader.hide();
                        $("#listruang").load('<?=base_url()?>/master/listruang/<?=$row[0]['ID']?>');
                    }
                });
                return false;
            }
        });
            return false;
 
    });
	
    

</script>
