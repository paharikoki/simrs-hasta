<link type="text/css" rel="stylesheet" href="<?=CSS_URL?>annotorious.css">
<script src="<?=JS_URL?>annotorious.min.js"></script>
<script>

	
function setAnnotations() {
	anno.makeAnnotatable(document.getElementById('tern'));

<?php
	$i = 1;
	$qimg = $this->mrajal->get_img_anno($idxpasien,$idxdaftar);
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
				url: '<?=base_url()?>rawatjalan/save_img_anno',
				type: "POST",
				data: {
					id_gambar :'<?=$id_gambar?>',
					idxpasien :'<?=$idxpasien?>',					
					idxdaftar :'<?=$idxdaftar?>',
					annotationDetails: JSON.stringify(annotationDetails) ,
					annotationtext: annotationtext
				},
				dataType: 'json',
				success: function (data) {
					
						console.log('Data insertion ');
				
						

				},
				error: function (error) {
				}
		});

}
	

			
function updateAnnotations(annotationid,annotationtext,annotationDetails) {
				$.ajax({
						url: '<?=base_url()?>rawatjalan/upd_img_anno',
						type: "POST",
						data: {
							annotationid: annotationid ,
							annotationtext: annotationtext,
							annotationDetails: JSON.stringify(annotationDetails)

						},
						dataType: 'json',
						success: function (data) {
							
							console.log('Data update sukses');
										
						},
						error: function (error) {
						}
				});

		}


function deleteAnnotations(annotationid) {
		$.ajax({
				url: '<?=base_url()?>rawatjalan/del_img_anno',
				type: "POST",
				data: {
						annotationid: annotationid
				 },
				dataType: 'json',
				success: function (data) {
					console.log('Data update sukses');
				},
				error: function (error) {
				}
		});

}	

// function reloadImageNotes() {
// 	$('#load_img_text').html('<p>Loading...</p>');

// // Fetch the updated content
// $.ajax({
// 	url: '<?=base_url()?>ajaxload/load_imgnotes_teks/<?=$idxpasien?>/<?=$idxdaftar?>?' + new Date().getTime(),
// 	method: 'GET',
// 	success: function(response) {
// 		// Insert the response into the #load_img_text div
// 		$('#load_img_text').html(response);
// 		console.log("Content reloaded successfully:", response);
// 	},
// 	error: function(xhr, status, error) {
// 		// Handle any errors
// 		console.error("Failed to load content:", status, error);
// 		$('#load_img_text').html('<p>Error loading data.</p>');
// 	}
// });
// }



anno.addHandler('onAnnotationCreated', function(annotation) {
    saveAnnotations(annotation.text,annotation.shapes[0].geometry);
	$('#dspimgnotes').load('<?=base_url()?>rawatjalan/load_action_imgnotes/<?=$idxpasien?>/<?=$idxdaftar?>/<?=$id_gambar?>?' + new Date().getTime());
	// reloadImageNotes();
	setAnnotations();
});

anno.addHandler('onAnnotationUpdated', function(annotation) {
  updateAnnotations(annotation.id,annotation.text,annotation.shapes[0].geometry);
  $('#dspimgnotes').load('<?=base_url()?>rawatjalan/load_action_imgnotes/<?=$idxpasien?>/<?=$idxdaftar?>/<?=$id_gambar?>?' + new Date().getTime());
//   reloadImageNotes();
setAnnotations();
});

anno.addHandler('onAnnotationRemoved', function(annotation) {
  deleteAnnotations(annotation.id);
  $('#dspimgnotes').load('<?=base_url()?>rawatjalan/load_action_imgnotes/<?=$idxpasien?>/<?=$idxdaftar?>/<?=$id_gambar?>?' + new Date().getTime());
//   reloadImageNotes();
  setAnnotations();
}); 

setAnnotations();
</script>
