
 $("#seltindaklanjut").on('change',function(event) {
        event.preventDefault();
        var status = $('#seltindaklanjut').val();
     		 $.post('<?=base_url()?>rawatjalan/alasan_rujuk',{status:status,load_status:'true'},function(data){
						$('#dspalasan').html(data);
				});
      
    });

	$( "#txttgl_kontrol,#txthpht" ).datepicker({
changeMonth: true,
changeYear: true,
yearRange: "-1:+1",
dateFormat: "dd-mm-yy"
});



$("input#seltgl_kontrol").on('change',function(event) {
		event.preventDefault();
		var val = $('input:radio[name=seltgl_kontrol]:checked'); 
		if (val.val()=='1') {

		$('#txttgl_kontrol').addClass('required');
		} else {

		$('#txttgl_kontrol').removeClass('required').val(''); 
		}
});

$(document).on('click', '#btntpl_obat_racikan', function(event) {
	  var num = $(this).data('num');
	open_modal('Pilih Template Obat Racikan','<?=base_url()?>browse/tpl_obat_racikan/'+num,'loading..');	
});

$(document).on('click', '#btntpl_buat', function(event) {
	  var num = $(this).data('num');
	open_modal('Buat Template Obat Racikan','<?=base_url()?>browse/add_tpl_obat_racikan/'+num,'loading..');	
});

$('a#hasil_lab').on('click',function() {
  popUp('<?=base_url()?>browse/hasillab/<?=$idxdaftar?>/<?=$idxpasien?>');
})
	
$('a#hasil_pasito').on('click',function() {
  popUp('<?=base_url()?>browse/hasilpa_sito/<?=$idxdaftar?>/<?=$idxpasien?>');
})	
	
$('a#hasil_pahisto').on('click',function() {
  popUp('<?=base_url()?>browse/hasilpa_histo/<?=$idxdaftar?>/<?=$idxpasien?>');
})	

$('a#hasil_pa').on('click',function() {
  popUp('<?=base_url()?>browse/hasilpa/<?=$idxdaftar?>/<?=$idxpasien?>');
})	

$('a#hasil_ecg').on('click',function() {
  popUp('<?=base_url()?>browse/hasil_ecg/<?=$idxdaftar?>/<?=$idxpasien?>');
})		

$('a#hasil_rad').on('click',function() {
  popUp('<?=base_url()?>browse/hasilrad/<?=$idxdaftar?>/<?=$idxpasien?>');
})	
	
$('a#hasil_penunjang_lainnya').on('click',function() {
  popUp('<?=base_url()?>browse/hasil_penunjang_lain/<?=$idxdaftar?>/<?=$idxpasien?>');
})	
