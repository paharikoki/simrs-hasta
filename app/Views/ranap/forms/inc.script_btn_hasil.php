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
	