<style>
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
					'<div class="text-bold text-md">Preview Capture :</div>' + 
					'<img src="'+data_uri+'"/>';
					const base64data = data_uri;
        $("#captured_image_data").val(data_uri);
        var id_pasien = $('#txtIDPX').val();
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


    $('button#save_sig').on('click', function(e) {
        e.preventDefault();
        var $this = $('button#save_sig');
        $this.button('loading');
        var ttd_baru = $('#signature64').val();
        var id_pasien = $('#txtIDPX').val();
        console.log(id_pasien);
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

</script>