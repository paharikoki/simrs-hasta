<?php
use App\Models\Mapp;
use App\Libraries\Lapp;
use App\Libraries\Lsimrs;
$this->mapp = new Mapp();
$this->lapp = new Lapp();
$this->simrs = new Lsimrs();
$this->request = \Config\Services::request();
$id= trim($this->request->getGet('id'));
$q = $this->mapp->users_select($id);
if (count($q->getResult()) > 0) {
    $row = $q->getResultArray();
		foreach ($q->getResultArray() as $row);
		$gelar_depan =  ($row['GELAR_DEPAN']!='') ? $row['GELAR_DEPAN'].' ' : '';
		$gelar_belakang = ($row['GELAR_BELAKANG']!='') ? ' '.$row['GELAR_BELAKANG'] : '';		
		$nama_lengkap = $gelar_depan.strtoupper($row['FIRSTNAME']).' '.strtoupper($row['LASTNAME']).$gelar_belakang;
		if (trim($row['PHOTO'])!='') {
			$photo_profile ='<img style="width:50%" src="'.UPLOAD_URL.'images/photo_profile/'.$row['PHOTO'].'" class="img-rounded img-fluid img-thumbnail" alt="'.$nama_lengkap.'">'; 
			}  else {
			$photo_profile = '<img style="width:50%" src="'.UPLOAD_URL.'images/photo_profile/profile_avatar.jpg" class="img-rounded img-fluid img-thumbnail" alt="'.$nama_lengkap.'">'; 
			}	
			
			if (trim($row['TTD'])!='') {
			$ttd ='<img src="'.UPLOAD_URL.'images/ttd/'.$row['TTD'].'" class="img-fluid" alt="Tanda tangan pegawai '.$id.'" style="width:40%">'; 
			}  else {
			$ttd = ''; 
			}	
            if (trim($row['PARAF'])!='') {
                $paraf ='<img src="'.UPLOAD_URL.'images/paraf/'.$row['PARAF'].'" class="img-fluid" alt="Paraf pegawai '.$id.'" style="width:40%">'; 
                }  else {
                $paraf = ''; 
            }	

} else {
 echo 'no data';
 exit();
}
?>
<section id="adddata" class="content">
   
 <div class="text-bold text-md pb-2"> Nama : <?=$nama_lengkap?> ( <?=$row['NIK_ASLI']?> ) </div>

<div class="card card-info card-tabs">
<div class="card-header p-0 pt-1">
<ul class="nav nav-tabs card-info" id="mytabPegawai" role="tablist">
 
<li class="nav-item">
  <a class="nav-link active" id="webcam-tab" data-toggle="tab" href="#webcam" role="tab">Webcam Photo</a>
  </li>
  <li class="nav-item">
  <a class="nav-link " id="tandatangan-tab" data-toggle="tab" href="#tandatangan" role="tab">Tanda Tangan</a>
  </li>
  <li class="nav-item">
  <a class="nav-link" id="paraf-tab" data-toggle="tab" href="#paraf" role="tab">Paraf</a>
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
<form method="POST" id="myform" name="myform">
<?=hidden_('txtID', $id)?>
<?=hidden_('txtttd', $row['TTD'])?>
    <div class="row match-height pb-2">       
        <div class="col-md-3">
           Tandatangan <br>
           <div id="dsp_ttd"><?=$ttd?></div>
        </div>    
        <div class="col-md-8">
            <div id="sig"></div>
            <br />

            <textarea id="signature64" name="signature" style="display: none"></textarea>
      
        </div>

    </div>
        <button type="submit" name="save" id="save" class="btn btn-primary btn-sm">Simpan</button> <button class="btn btn-sm btn-warning" id="clear">&#x232B;Clear Signature</button>
</form>

</div>

<div class="tab-pane fade" id="paraf" role="tabpanel" aria-labelledby="paraf">
<form method="POST" id="myform1" name="myform1">
<?=hidden_('txtID', $id)?>
<?=hidden_('txtttd', $row['PARAF'])?>
    <div class="row match-height">       
            <div class="col-md-3">
            Paraf <br>
            <div id="dsp_paraf"><?=$paraf?></div>
            </div>    
            <div class="col-md-8">
                <div id="sig_1"></div>
                <br />

                <textarea id="signature64_1" name="signature_1" style="display: none"></textarea>
        
            </div>

    </div>
    <button type="submit" name="save_1" id="save_1" class="btn btn-primary btn-sm">Simpan</button> <button class="btn btn-sm btn-warning" id="clear_1">&#x232B;Clear Signature</button>
</form>

</div>

</div>

</div>         
       
          
    </div>

</section>
 
<style>.ui-datepicker{z-index:1600!important}
        .kbw-signature {
            width: 400px;
            height: 210px;
        }

        #sig canvas,#sig_1 canvas {
            width: 100% !important;
            height: auto;
        }
    </style>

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
        var id_pegawai = $('#txtID').val();
        $.ajax({
            type: "POST",
            dataType: "json",
            url: "<?=base_url()?>hrdkepegawaian/save_photo_pegawai",
            data: { image: base64data,id_pegawai:id_pegawai,simpan:true },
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
    var sig_1 = $('#sig_1').signature({
        syncField: '#signature64_1',
        syncFormat: 'PNG'
    });
    $('#clear').click(function(e) {
        e.preventDefault();
        sig.signature('clear');
        $("#signature64").val('');
    });

    $('#clear_1').click(function(e) {
        e.preventDefault();
        sig_1.signature('clear');
        $("#signature64_1").val('');
    });

$(document).ready(function() {
    $('#myModal').on('hidden.bs.modal', function () {
            location.reload();
    });


    $('button#save').click(function(e) {
        e.preventDefault();
        var $this = $('button#save');
        $this.button('loading');
        var ttd_baru = $('#signature64').val();
        var id_pegawai = $('#txtID').val();
        var ttd_lama = $('#txtttd').val();
      
        $.ajax({
            type: "POST",
            dataType: "json",
            url: "<?=base_url()?>hrdkepegawaian/save_tandatangan",
            data: {ttd_baru: ttd_baru, ttd_lama: ttd_lama, id_pegawai: id_pegawai,save:true },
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

    $('button#save_1').click(function(e) {
        e.preventDefault();
        var $this = $('button#save_1');
        $this.button('loading');
        var ttd_baru = $('#signature64_1').val();
        var id_pegawai = $('#txtID').val();
        var ttd_lama = $('#txtttd').val();
      
        $.ajax({
            type: "POST",
            dataType: "json",
            url: "<?=base_url()?>hrdkepegawaian/save_paraf",
            data: {ttd_baru: ttd_baru, ttd_lama: ttd_lama, id_pegawai: id_pegawai,save:true },
            success: function(response) {
                var options = {
                    "closeButton": true,
                    "positionClass": "toast-bottom-center",
                };
                if (response.status === 'success') {
                    toastr.success('Simpan Data Sukses', 'Sukses', options);

                    $('#dsp_paraf').html(response.message);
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
