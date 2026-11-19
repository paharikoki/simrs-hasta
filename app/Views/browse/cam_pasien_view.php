<?php
use App\Models\Mapp;
use App\Models\Mreg;
use App\Libraries\Lapp;
use App\Libraries\Lsimrs;
$this->mreg = new Mreg();
$this->mapp = new Mapp();
$this->lapp = new Lapp();
$this->simrs = new Lsimrs();
$this->request = \Config\Services::request();
$id= trim($this->request->getGet('id'));
$q = $this->mreg->qpasien($id);
if (count($q->getResult()) > 0) {
    $row = $q->getResultArray();
		foreach ($q->getResultArray() as $row);
		
		$nama_lengkap = $row['TITLE'].strtoupper($row['NAMA']);
		if (trim($row['FILE_PHOTO'])!='') {
			$photo_pasien ='<img style="width:50%" src="'.UPLOAD_URL.'images/photo_pasien/'.$row['FILE_PHOTO'].'" class="img-rounded img-fluid img-thumbnail" alt="'.$nama_lengkap.'">'; 
			}  else {
			$photo_pasien = '<div class="text-bold text-danger">Photo Belum Ada</div>'; 
			}	
			
			if (trim($row['FILE_TTD'])!='') {
			$ttd ='<img src="'.UPLOAD_URL.'images/ttd_Pasien/'.$row['FILE_TTD'].'" class="img-fluid" alt="Tanda tangan Pasien '.$id.'" style="width:40%">'; 
			}  else {
			$ttd = '<div class="text-bold text-danger">TTD Belum Ada</div>'; 
			}	
           

} else {
 echo 'no data';
 exit();
}
?>
<section id="adddata" class="content">
   
 <div class="text-bold text-md pb-2"> Nama : <?=$nama_lengkap?> ( <?=$row['NOMR']?> ) </div>

<div class="card card-info card-tabs">
<div class="card-header p-0 pt-1">
<ul class="nav nav-tabs card-info" id="mytabPegawai" role="tablist">
 
<li class="nav-item">
  <a class="nav-link active" id="webcam-tab" data-toggle="tab" href="#webcam" role="tab">Webcam Photo</a>
  </li>
  <li class="nav-item">
  <a class="nav-link " id="tandatangan-tab" data-toggle="tab" href="#tandatangan" role="tab">Tanda Tangan</a>
  </li>
 
</ul>
</div>
<div class="card-body">
<div class="tab-content mt-3" id="mytabPegawaiContent">
<div class="tab-pane fade active show" id="webcam" role="tabpanel" aria-labelledby="webcam">
    <div class="row match-height">
        <div class="col-md-6">
            <form>
            <div id="my_camera"></div>
            <input type="hidden" name="captured_image_data" id="captured_image_data">
            <input type="hidden" name="txtID" id="txtID" value="<?=$id?>">
              
                    <div id="pre_take_buttons" class="pt-2">
                        <input type="button" class="btn btn-sm btn-info" value="Ambil Foto" onClick="preview_snapshot()">
                    </div>
                    <div  class="pt-2" id="post_take_buttons" style="display:none">
                        <input type="button" class="btn btn-sm btn-info" value="&laquo; Ambil Foto Lainnya" onClick="cancel_preview()">
                        <input type="button" class="btn btn-sm btn-primary" value="Save Photo &raquo;" onClick="save_photo()">
                    </div>
                </form>
        </div>
        <div class="col-md-6">
            <div id="results"></div>
        </div>  
    </div>
	
</div>


<div class="tab-pane fade " id="tandatangan" role="tabpanel" aria-labelledby="tandatangan">
<form method="POST" id="myform_sig" name="myform_sig">
<?=hidden_('txtID', $id)?>
<?=hidden_('txtttd', $row['FILE_TTD'])?>
    <div class="row match-height">       
        <div class="col-md-3">
           Tandatangan <br>
         
           <div id="dsp_ttd"><?=$ttd?></div>
           Nama Pasien / PJ : <?=text_('txtnama_ttd',strtoupper($row['NAMA']),'150','','[Nama Yang tanda Tangan]')?>
        </div>    
        <div class="col-md-8">
            <div id="sig"></div>
            <br />

            <textarea id="signature64" name="signature" style="display: none"></textarea>
      
        </div>

    </div>
        <button type="submit" name="save_sig" id="save_sig" class="btn btn-primary btn-sm">Simpan</button> <button class="btn btn-sm btn-warning" id="clear">&#x232B;Clear Signature</button>
</form>

</div>


</div>

</div>         
       
          
    </div>

</section>
 
<style>.ui-datepicker{z-index:1600!important}
        .kbw-signature {
            width: 400px;
            height: 200px;
        }

        #sig canvas,#sig_1 canvas {
            width: 100% !important;
            height: auto;
        }
    </style>
<script type="text/javascript" src="<?=PLUGIN_URL?>signature_pad/jquery.ui.touch-punch.js"></script>
<link rel="stylesheet" type="text/css" href="<?=PLUGIN_URL?>signature_pad/jquery.signature.css">
<script type="text/javascript" src="<?=PLUGIN_URL?>webcam/webcam.min.js"></script>
<script type="text/javascript" src="<?=PLUGIN_URL?>signature_pad/jquery.signature.min.js"></script>

<script>

 
		Webcam.set({
			// live preview size
			width: 350,
			height: 287,
			
			// device capture size
			dest_width: 350,
			dest_height: 287,
			
			// final cropped size
			crop_width: 350,
			crop_height: 287,
			
			// format and quality
			image_format: 'jpeg',
			jpeg_quality: 90
		});
		Webcam.attach( '#my_camera' );

     var shutter = new Audio();
		shutter.autoplay = false;
		shutter.src = navigator.userAgent.match(/Firefox/) ? '<?=PLUGIN_URL?>webcam/shutter.ogg' : '<?=PLUGIN_URL?>webcam/shutter.mp3';

		function preview_snapshot() {
           shutter.play();
			Webcam.freeze();
			
			$('#pre_take_buttons').hide();
			$('#post_take_buttons').show();
		}
		
		function cancel_preview() {
		
			Webcam.unfreeze();
			

			$('#pre_take_buttons').show();
			$('#post_take_buttons').hide();
		}
		
		function save_photo() {
			// actually snap photo (from preview freeze) and display it
			Webcam.snap( function(data_uri) {
				// display results in page
				document.getElementById('results').innerHTML = 
					'<div class="text-bold text-lg">Preview Capture :</div>' + 
					'<img src="'+data_uri+'"/>';
					const base64data = data_uri;
        $("#captured_image_data").val(data_uri);
        var id_pasien = $('#txtID').val();
        $.ajax({
            type: "POST",
            dataType: "json",
            url: "<?=base_url()?>browse/save_photo_pasien",
            data: { image: base64data,id_pasien:id_pasien,simpan:true },
            success: function(response) {
                var options = {
                    "closeButton": true,
                    "positionClass": "toast-bottom-center",
                };
                if (response.status === 'success') {
                    toastr.success('Simpan Data Sukses', 'Sukses', options);

                 
                } else {
                    toastr.error('Gagal Simpan Data: ' + response.message, 'Gagal', options);
                }
               
            },
            error: function(xhr, status, error) {
                console.error('Error occurred: ' + error);
                var options = {
                    "closeButton": true,
                    "positionClass": "toast-bottom-center",
                };
                toastr.error('Gagal Simpan Data', 'Gagal', options);
                $this.button('reset');
            }
        });
				// swap buttons back
				$('#pre_take_buttons').show();
				$('#post_take_buttons').hide();
				// document.getElementById('pre_take_buttons').style.display = '';
				// document.getElementById('post_take_buttons').style.display = 'none';
			} );
		}
    var sig = $('#sig').signature({
        syncField: '#signature64',
        syncFormat: 'PNG'
    });
  
    $('#clear').click(function(e) {
        e.preventDefault();
        sig.signature('clear');
        $("#signature64").val('');
    });

   

$(document).ready(function() {
    $('#myModal').on('hidden.bs.modal', function () {
            location.reload();
    });


    $('button#save_sig').on('click', function(e) {
        e.preventDefault();
        var $this = $('button#save_sig');
        $this.button('loading');
        var ttd_baru = $('#signature64').val();
        var id_pasien = $('#txtIDPX').val();
        var ttd_nama = $('#txtnama_ttd').val();
        var ttd_lama = $('#txtttd').val();
      
        $.ajax({
            type: "POST",
            dataType: "json",
            url: "<?=base_url()?>browse/save_tandatangan_pasien",
            data: {ttd_baru: ttd_baru, ttd_lama: ttd_lama, id_pasien: id_pasien,ttd_nama: ttd_nama,save:true },
            success: function(response) {
                var options = {
                    "closeButton": true,
                    "positionClass": "toast-bottom-center",
                };
                if (response.status === 'success') {
                    toastr.success('Simpan Data Sukses', 'Sukses', options);

                    $('#dsp_ttd').html(response.message);
                } else {
                    toastr.error('Gagal Simpan Data: ' + response.message, 'Gagal', options);
                }
                $this.button('reset');
                       
            },
            error: function(xhr, status, error) {
                console.error('Error occurred: ' + error);
                var options = {
                    "closeButton": true,
                    "positionClass": "toast-bottom-center",
                };
                toastr.error('Gagal Simpan Data', 'Gagal', options);
                $this.button('reset');
               
            }
        });
    });

   
})
   
</script>   
