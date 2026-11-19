<?php
use App\Models\Mapp;
use App\Models\Mrajal;
use App\Libraries\Lapp;
use App\Libraries\Lsimrs;
$this->mapp = new Mapp();
$this->mrajal = new Mrajal();
$this->lapp = new Lapp();
$this->simrs = new Lsimrs();
$this->request = \Config\Services::request();
?>
<!DOCTYPE html>
<html>
<head><title>Edukasi Pasien</title>
<?=$this->include('tpl/header')?>
</head>
<body class="hold-transition text-sm">
<div class="wrapper">
<section class="content p-2">
<div class="text-lg">B. Edukasi</div>
<hr>	
<div id="thankyou" style="display:none" class="alert alert-success">
    <p><span class="txtresponse">Data Berhasil Disimpan </span>
        <button type="button" class="btn btn-default btn-sm" data-dismiss="modal"
            onclick="javascript:window.opener.location.reload(true);window.close()">Close</button>
    </p>
</div>
	<?php
	if ($this->request->getGet('mod')=='edit' && $this->request->getGet('id')!='') {
	$id = enc_dec(2,$this->request->getGet('id'));

	$q = $this->mrajal->get_dukasi_detail($id);
		if ($q->getNumRows() > 0 ) {
		 $row = $q->getResultArray();

			$id=$row[0]['ID'];
			$id_edukasi=$row[0]['IDEDUKASI'];
			$tanggal=$row[0]['TANGGAL'];
			$metode_edukasi=$row[0]['METODE_EDUKASI'];
			$lama_edukasi=$row[0]['LAMA_EDUKASI'];
			$hasil_verifikasi=$row[0]['HASIL_VERIFIKASI'];
			$tgl_reedukasi=$row[0]['TGL_RE_EDUKASI'];
			$materi_edukasi=$row[0]['MATERI_EDUKASI'];
			$media_edukasi=$row[0]['MEDIA_EDUKASI'];
			$pemberi_edukasi=$row[0]['PEMBERI_EDUKASI'];
			$penerima_edukasi=$row[0]['PENERIMA_EDUKASI'];
			$nama_penerima_edukasi=$row[0]['NAMA_PENERIMA_EDUKASI'];
			$created_by=$row[0]['CREATED_BY'];
			
		}
	} else {
	$tanggal = datenow();	
	$id=$metode_edukasi=$lama_edukasi=$hasil_verifikasi=$tgl_reedukasi='';
	$media_edukasi = $materi_edukasi  = $penerima_edukasi = $created_by = $nama_penerima_edukasi= '';
	$pemberi_edukasi = session()->get('idp');
	}
	?>
  <form method="post" name="myform2" id="myform2">
		<?=hidden_('txtid_edukasi',$IDT)?>
		<?=hidden_('txtID',$id)?>
		<?=hidden_('txtidkamar',$idkamar)?>
		<?=hidden_('txtnott',@$nott)?>
     	<table class="table table-bordered table-hover" width="100%">
				<tr>
					<td width="15%">Tanggal & Jam</td>
					<td><?=text_datetime('txttgl_edukasi',$tanggal,'20','required col-sm-4','[Tanggal & Jam Edukasi]')?></td>
				</tr>
				<tr>
					<td>Materi Edukasi Berdasarkan Kebutuhan</td>
					<td><?=textarea_('txtmateri',$materi_edukasi,'255','required','[Materi Edukasi Berdasarkan Kebutuhan]')?></td>
				</tr>
			</table>
			<table class="table table-bordered table-hover" width="100%">
				<tr>
					<td width="15%">Metode</td>
					<td width="35%"><?php $_arr_m = array('Wawancara'=>'1','Diskusi Kelompok'=>'2','Ceramah'=>'3', 'Demonstrasi'=>'4'); 
	  	$_arr = explode('#',$metode_edukasi);
	  foreach ($_arr_m as $key => $val ):
	  $sel = (in_array($val,$_arr,true))?' checked':'';
	  	echo ' <label class="checkbox-inline font-weight-normal"><input type="checkbox" class="simple required" value="'.$val.'" name="selmetode_edukasi[]" id="selmetode_edukasi" '.$sel.'>
					'.$key.'</label>';
	  endforeach;
	  
	  ?></td>
					<td width="15%">Media</td>
					<td width="35%"><? $_arrp1 = array('Leaflet'=>'1','Booklet'=>'2','Lembar Balik'=>'3', 'Audiovisual'=>'4','Lisan'=>'5'); 
	  	$_arr = explode('#',$media_edukasi);
	  foreach ($_arrp1 as $key => $val ):
	  $sel = (in_array($val,$_arr,true))?' checked':'';
	  	echo ' <label class="checkbox-inline font-weight-normal"><input type="checkbox" class="simple required" value="'.$val.'" name="selsarana_edukasi[]" id="selsarana_edukasi" '.$sel.'>
					'.$key.'</label>';
	  endforeach;
	  
	  ?></td>
				</tr>
				<tr>
					<td width="15%">Lama Edukasi</td>
					<td width="35%"><?=text_('txtlama_edukasi',$lama_edukasi,'4','required','[Lama Edukasi]')?> menit</td>
					<td width="15%">Hasil Edukasi</td>
					<td width="35%"><?php $_arrp1 = array('Sudah Mengerti'=>'1','Belum Memahami'=>'2','Tidak Memahami'=>'3'); 
	
	  foreach ($_arrp1 as $key => $val ):
	    $sel = ($hasil_verifikasi==$val)?' checked':'';  
	  	echo ' <label class="radio-inline font-weight-normal"><input type="radio" class="simple required" value="'.$val.'" name="selhasil_ver" id="selhasil_ver" '.$sel.'>
					 '.$key.' &nbsp; </label>';
	  endforeach;
	  
	  ?></td>
				</tr>
				<tr>
					<td width="15%">Tgl. Re-Edukasi / Re-Demonstrasi</td>
					<td width="35%"><?=text_datetime('txttgl_reedukasi', $tgl_reedukasi,'20','','')?></td>
				<td width="15%">Penerima Edukasi</td>
					<td width="35%"><?php $_arrp1 = array('Pasien','Ayah Pasien','Ibu Pasien','Suami/Istri','Kakak','Adik'); 
	  $_arr = explode('#',$penerima_edukasi);
	  foreach ($_arrp1 as $val ):
	 $sel = (in_array($val,$_arr,true))?' checked':'';
	  	echo ' <label class="checkbox-inline font-weight-normal"><input type="checkbox" class="simple required" value="'.$val.'" name="selpenerima_edukasi[]" id="selpenerima_edukasi" '.$sel.'> 
					'.$val.' &nbsp;</label>';
	  endforeach; ?></td>
				</tr>
				<tr>
					<td width="15%">Pemberi Edukasi</td>
					<td width="35%"><?php 
				    
						echo $this->simrs->get_karyawan_medis($pemberi_edukasi);
						?></td>
				<td width="15%">Nama Penerima Edukasi</td>
					<td width="35%"><?=text_('txtnama_penerima_edukasi',$nama_penerima_edukasi,'100','required','[Nama Penerima Edukasi]')?></td>
				</tr>
			</table>
     <div class="text-left pb-2 pt-2">
        <?=btn_submit()?>
      </div>
		</form>
    <br>
	</section>
<?=$this->include('tpl/footer_popup')?>
<link href="<?=PLUGIN_URL?>jquery-ui/jquery-ui-timepicker-addon.min.css" rel="stylesheet" type="text/css">
<script src="<?=PLUGIN_URL?>jquery-ui/jquery-ui-timepicker-addon.min.js"></script> 
<script>
    $(document).ready(function() {
        

        $("#myform2").validate({
            submitHandler: function(form) {
                jQuery("#simpan").hide();
                var loader = jQuery('<img src="<?=IMG_URL?>ajax-loader1.gif" alt="loading...">')
                    .insertAfter("#idload");
                var param = jQuery(form).serialize();

                jQuery.ajax({
                    type: "POST",
                    url: "<?=base_url()?>rawatjalan/save_edukasi_detail",
                    data: param,
                    success: function() {
                        $('#myform2').hide();
                        $('#thankyou').show();
                        loader.hide();
                    }

                });
                return false;
            }
        });
       	
$( "#txttgl_edukasi,#txttgl_reedukasi" ).datetimepicker({
changeMonth: true,
changeYear: true,
yearRange: "-2:+1",
dateFormat: "yy-mm-dd",
timeFormat: "HH:mm"
});

    });
    </script>
</body>
	</html>	