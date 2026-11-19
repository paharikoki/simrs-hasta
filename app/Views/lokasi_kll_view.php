<script>

	$("#selkota_kll").on('change',function(){
		var selectValues = $("#selkota_kll").val();
		var kecHidden = $("#KECAMATANHIDDEN_KLL").val();
		var posting = $.post('<?=base_url()?>ajaxload/lokasi_kll',{kdkota:selectValues,load_kecamatan:'true'});
		posting.done(function(data){
			$('#kecamatanpilih_kll').html(data);
			$('#selkecamatan_kll').val(kecHidden).trigger('change');
		});
	});
	

 $("#selprovinsi_kll,#selkota_kll,#selkecamatan_kll").select2({width: '100%'});

</script>
<?=$output?>