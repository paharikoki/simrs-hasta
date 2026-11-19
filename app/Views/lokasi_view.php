<script>

	$("#selkota").on('change',function(){
		var selectValues = $("#selkota").val();
		var kecHidden = $("#KECAMATANHIDDEN").val();
		var posting = $.post('<?=base_url()?>ajaxload/lokasi',{kdkota:selectValues,load_kecamatan:'true'});
		posting.done(function(data){
			$('#kecamatanpilih').html(data);
			$('#selkecamatan').val(kecHidden).trigger('change');
			$('#kelurahanpilih').html("<select name=\"selkelurahan\" class=\"required form-control form-control-sm\" title=\"[Pilih Kelurahan]\" id=\"selkelurahan\"><option value=\"0\"> - </option></select>");
		});
	});
	
	$("#selkecamatan").on('change',function(){
		var selectValues = $("#selkecamatan").val();
		var kelHidden = $("#KELURAHANHIDDEN").val();
		var posting1 = $.post('<?=base_url()?>ajaxload/lokasi',{kdkecamatan:selectValues,load_kelurahan:'true'});
		posting1.done(function(data){
			$('#kelurahanpilih').html(data);
			$('#selkelurahan').val(kelHidden).trigger('change');
			
		});
	});
 $("#selprovinsi,#selkota,#selkecamatan,#selkelurahan").select2({width: '100%'});

</script>
<?=$output?>