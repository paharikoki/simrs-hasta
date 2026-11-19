<?php
use App\Models\Mapp;
use App\Models\Mrajal;
use App\Libraries\Lsimrs;
use App\Libraries\Lapp;
$this->request = \Config\Services::request();
$this->mapp = new Mapp();
$this->mrajal = new Mrajal();
$this->simrs = new Lsimrs();
$this->lapp = new Lapp();
$this->db = db_connect();
?>
<link type="text/css" rel="stylesheet" href="<?=STATIC_PATH?>css/annotorious.css" />
<table class="table table-bordered table-hover" width="100%" id="tblgambar">
		<tr>
			<td width="30%"<img src="<?=$this->simrs->dsp_diag_img($id_gambar)?>" alt="gambar asesmen" width="400" style="margin: auto;" id="tern"/>
		</td>
           
			<td width="70%"> <!--<a href="javascript:;" id="shownotelink" class="btn btn-sm btn-primary">Show/Hide Notes</a> &nbsp; <a href="javascript:;" id="addnotelink" class="btn btn-sm btn-primary">Add Notes</a>-->
            
            <?php
             $qnotes = $this->mrajal->get_img_anno($idxpasien,$idxdaftar);
             $jumnotes = $qnotes->getNumRows();
	$z =1;
	foreach ($qnotes->getResultArray() as $rnotes) {
      $find = array('|nope:nope#|','|#nope:nope|','|#|','|:|');
      $replace = array('','',', ',' : ');
	  $dsp_note=preg_replace($find,$replace,trim($rnotes['note']));
	 echo $z.'. '.$dsp_note.'';
	 if ($this->session->userdata('idp')==$rnotes['CREATED_BY']): 
	 echo '<a href="#" id="delklik" kode="'.$rnotes['ID'].'" title="Hapus"><i class="fa fa-times fa-2x"> </i></a>';
	 endif;
	 echo '<input type="hidden" name="x'.$z.'" value="'.$rnotes['x1'].'" ><input type="hidden" name="y'.$z.'" value="'.$rnotes['y1'].'"><input type="hidden" name="h'.$z.'" value="'.$rnotes['height'].'"><input type="hidden" name="w'.$z.'" value="'.$rnotes['width'].'"><input type="hidden" name="n'.$z.'" value="'.$rnotes['note'].'">';
	 echo '<br><br>';
	 $z++;
     }
     ?>
           

			</td>
		</tr>
		</table>
 <script src="<?=static_path()?>js/annotorious.min.js"></script>

      <script type="text/javascript">
	  function setAnnotations() {
				anno.makeAnnotatable(document.getElementById('tern'));
				
				<?php
				$i = 1;
				$qimg = $this->db->query("select * from t_diagnosa_igd_images where NOMR LIKE '%".$nomr."%' and IDXDAFTAR='".$idxdaftar."' and STATUSID=1");
				if ($qimg->num_rows() > 0 ) :
				foreach ($qimg->getResultArray() as $rimg) {
					 $find = array('|nope:nope#|','|#nope:nope|','|#|','|:|');
      $replace = array('','',', ',' : ');
	  $dsp_note=preg_replace($find,$replace,trim($rimg['note']));
				?>
                  
					var myAnnotation = {
                        src: '<?=static_path()?>images/body.jpg',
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
                    url: '<?=base_url()?>browse/save_img_anno',
                    type: "POST",
                    data: {
						nomr :'<?=$nomr?>',
						idxdaftar :'<?=$idxdaftar?>',
                        annotationDetails: JSON.stringify(annotationDetails) ,
						annotationtext: annotationtext,
                    },
                    dataType: 'json',
                    success: function (data) {
                        console.log(data);
						/*load_action_imgnotes()*/
						
                    },
                    error: function (error) {
                    }
                });
				$('#dspimgnotes').load('<?=base_url('rawatjalan/load_action_imgnotes_human/'.$nomr.'/'.$idxdaftar.'')?>');
            }
			
			 function updateAnnotations(annotationid,annotationtext,annotationDetails) {
                $.ajax({
                    url: '<?=base_url()?>browse/upd_img_anno',
                    type: "POST",
                    data: {
						annotationid: annotationid ,
						annotationtext: annotationtext,
                        annotationDetails: JSON.stringify(annotationDetails)
						
                    },
                    dataType: 'json',
                    success: function (data) {
                        console.log(data);
                    },
                    error: function (error) {
                    }
                });
				$('#dspimgnotes').load('<?=base_url('rawatjalan/load_action_imgnotes_human/'.$nomr.'/'.$idxdaftar.'')?>');
            }


            function deleteAnnotations(annotationid) {
                $.ajax({
                    url: '<?=base_url()?>browse/del_img_anno',
                    type: "POST",
                    data: {
                        annotationid: annotationid
                     },
                    dataType: 'json',
                    success: function (data) {
						console.log("Deleted successfully");
						
                    },
                    error: function (error) {
                    }
                });
				$('#dspimgnotes').load('<?=base_url('rawatjalan/load_action_imgnotes_human/'.$nomr.'/'.$idxdaftar.'')?>');
            }
			
$(document).ready(function(){


 $('a#delklik').on('click',function() {
    var kode = $(this).attr('kode');
		var nomr = '<?php echo $nomr; ?>';
		var idxdaftar =<?php echo $idxdaftar; ?>;
    //alert (kode);
	if(confirm('Apakah Mau Hapus Data ini?')){
		
		$.post('<?=base_url('rawatjalan/del_imgnotes')?>',{kode:kode,nomr:nomr,idxdaftar:idxdaftar},function(data){
		/*$("#dspimgnotes").hide().html(data).fadeIn('fast');*/
		$('#dspimgnotes').load('<?=base_url('rawatjalan/load_action_imgnotes_human/'.$nomr.'/'.$idxdaftar.'')?>');
		$('html, body').animate({
        scrollTop: $('#dspimgnotes').offset().top
    }, 1000);
		});
	 } 
});

setAnnotations();
anno.addHandler('onAnnotationCreated', function(annotation) {
    saveAnnotations(annotation.text,annotation.shapes[0].geometry);
});

anno.addHandler('onAnnotationUpdated', function(annotation) {
  updateAnnotations(annotation.id,annotation.text,annotation.shapes[0].geometry);
});

anno.addHandler('onAnnotationRemoved', function(annotation) {
  deleteAnnotations(annotation.id);
});

})			