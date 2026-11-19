<link type="text/css" rel="stylesheet" href="<?=CSS_URL?>annotorious.css">
<script src="<?=JS_URL?>annotorious.min.js"></script>
<script>

	
function setAnnotations() {
	anno.makeAnnotatable(document.getElementById('tern'));

<?php
	$i = 1;
	$qimg = $this->mranap->get_img_anno($idxpasien,$idxdaftar,$id_gambar);
	if ($qimg->getNumRows() > 0 ) :
	foreach ($qimg->getResultArray() as $rimg) {
		$dsp_note=$rimg['note'];
	?>

			var myAnnotation = {
									src: '<?=$this->simrs->dsp_diag_img($id_gambar)?>',
									text: '<?=trim($dsp_note)?>',
									id : '<?=$rimg['ID']?>',
									shapes: [{
											type: 'rect',
											geometry: { x: <?=$rimg['x1']?>, y: <?=$rimg['y1']?>, width: <?=$rimg['width']?>, height: <?=$rimg['height']?> }
									}],
									editable: true
							};

						 anno.addAnnotation(myAnnotation);

	<?php $i++;  } endif; ?>
}	
	
function saveAnnotations(annotationtext,annotationDetails) {
	$.ajax({
			url: '<?=base_url()?>rawatinap/save_img_anno',
			type: "POST",
			data: {
			id_gambar :'<?=$id_gambar?>',
			idxpasien :'<?=$idxpasien?>',					
			idxdaftar :'<?=$idxdaftar?>',
			annotationDetails: JSON.stringify(annotationDetails) ,
			annotationtext: annotationtext,
			},
			dataType: 'json',
			success: function (data) {
				
					console.log('Data insertion ');
					
					$('#dspimgnotes').load('<?=base_url('rawatinap/load_action_imgnotes/'.$idxpasien.'/'.$idxdaftar.'/'.$id_gambar.'')?>');

			},
			error: function (error) {
			}
	});

}
	

			
function updateAnnotations(annotationid,annotationtext,annotationDetails) {
			$.ajax({
					url: '<?=base_url()?>rawatinap/upd_img_anno',
					type: "POST",
					data: {
	annotationid: annotationid ,
	annotationtext: annotationtext,
							annotationDetails: JSON.stringify(annotationDetails)

					},
					dataType: 'json',
					success: function (data) {
						
						console.log('Data update sukses');
						$('#dspimgnotes').load('<?=base_url('rawatinap/load_action_imgnotes/'.$idxpasien.'/'.$idxdaftar.'/'.$id_gambar.'')?>');		
					},
					error: function (error) {
					}
			});

	}


function deleteAnnotations(annotationid) {
	$.ajax({
			url: '<?=base_url()?>rawatinap/del_img_anno',
			type: "POST",
			data: {
					annotationid: annotationid
				},
			dataType: 'json',
			success: function (data) {
	console.log('Data update sukses');
	$('#dspimgnotes').load('<?=base_url('rawatinap/load_action_imgnotes/'.$idxpasien.'/'.$idxdaftar.'/'.$id_gambar.'')?>');
			},
			error: function (error) {
			}
	});

}	

anno.addHandler('onAnnotationCreated', function(annotation) {
    saveAnnotations(annotation.text,annotation.shapes[0].geometry);
	$('#dspimgnotes').load('<?=base_url('rawatinap/load_action_imgnotes/'.$idxpasien.'/'.$idxdaftar.'/'.$id_gambar.'')?>');
});

anno.addHandler('onAnnotationUpdated', function(annotation) {
  updateAnnotations(annotation.id,annotation.text,annotation.shapes[0].geometry);
  $('#dspimgnotes').load('<?=base_url('rawatinap/load_action_imgnotes/'.$idxpasien.'/'.$idxdaftar.'/'.$id_gambar.'')?>');
});

anno.addHandler('onAnnotationRemoved', function(annotation) {
  deleteAnnotations(annotation.id);
  $('#dspimgnotes').load('<?=base_url('rawatinap/load_action_imgnotes/'.$idxpasien.'/'.$idxdaftar.'/'.$id_gambar.'')?>');
}); 

setAnnotations();

</script>
