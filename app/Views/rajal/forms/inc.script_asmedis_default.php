$("#txtbb,#txttb").on('input',function() {

var weight = parseInt($('#txtbb').val(), 10);
var height = parseInt($('#txttb').val(), 10);
var bmi = weight / (height / 100 * height / 100);

$('#txtimt').val(isNaN(bmi) ? '' : (bmi).toFixed(2));
});

/* s: icd 10 default */
var cache = {}; 
<?php
for ($i=1;$i<=10;$i++) :
?>
$("input#txticd10_<?=$i?>").autocomplete({
minLength: 3,
delay : 300,
source: function( request, response ) {

var term = request.term;
if ( term in cache ) {
response( cache[ term ] );
return;
}
$.getJSON( "<?=base_url()?>ajaxload/autocomplete_icd10_full_1", request, function( data, status, xhr ) {
cache[ term ] = data;
response( data );
 
});
},
select: function(event, ui) {
      $('input#txticd10_<?=$i?>').val(ui.item.value);
      $('input#txticd10_kode_<?=$i?>').val(ui.item.idnya);
 },
  
 close: function( event, ui ) {
    $(this).data().term = null;
 } 

});
<?php endfor; ?>
/* e: icd 10 default */
/* s: icd 9 default */
var cache1 = {}; 
<?php for ($i=1;$i<=10;$i++) : ?>
$("input#txticd9_<?=$i?>").autocomplete({
minLength: 2,
delay : 300,
source: function( request, response ) {

var term = request.term;
if ( term in cache1 ) {
response( cache1[ term ] );
return;
}
$.getJSON( "<?=base_url()?>ajaxload/autocomplete_icd9_full", request, function( data, status, xhr ) {
cache1[ term ] = data;
response( data );
 
});
},
  

select: function(event, ui) {
    
	$('input#txticd9_<?=$i?>').val(ui.item.value);
	$('input#txticd9_kode_<?=$i?>').val(ui.item.idnya);
	return false;
  }

});
<?php endfor; ?>
/* e: icd 9 default */

$(document).on('click', 'button#btntpl_insert', function(event) {
    if ($('select#seltpl_obat').val() != '') {
    $('button#btntpl_insert').attr("disabled", true);

    var no_tabel = $('#jumlah_item_4').val();
    var nama_racikan = $('select#seltpl_obat').val();
    $.get('<?=base_url()?>ajaxload/get_tpl_obat_racikan', { no_tabel: no_tabel,nama_racikan: nama_racikan }, function (data) {
        const get_data = data.split('#');  
        $('input#txtobat1_nama_'+no_tabel).val(get_data[0]);
        $('input#txtobat1_bentukracikan_'+no_tabel).val(get_data[1]);
        $('input#txtobat1_jumlah_'+no_tabel).val(get_data[2]);
        $('input#txtobat1_signa_'+no_tabel).val(get_data[3]);
        $('input#jumlah_item_5_'+no_tabel).val(get_data[4])
        $('#txtobat_item_'+no_tabel+'_1').val(get_data[5]);
        $('#txtobat_itemkode_'+no_tabel+'_1').val(get_data[6]);
        $('#txtobat_item_dosis_'+no_tabel+'_1').val(get_data[7]);
        $('#txtobat_item_catatan_'+no_tabel+'_1').val(get_data[8]);
        $('#add_item_5_'+no_tabel).html(get_data[9]);
        //$('table#obatitemDiv_1').html(data);
       
       console.log(get_data);
        $('button#btntpl_insert').attr("disabled", false);
    });
    toastr.success('load template obat racikan sukses');
  }
});

 var myVariables = {};
  /* s: obat default */
var cache2 = {}; 
<?php for ($i=1;$i<=20;$i++) : ?>

$("input#txtobat_nama_<?=$i?>").autocomplete({
minLength: 3,
delay:300,
source: function( request, response ) {

var term = request.term;
if ( term in cache2 ) {
response( cache2[ term ] );
return;
}
$.getJSON( "<?=base_url()?>ajaxload/autocomplete_obat", request, function( data, status, xhr ) {
cache2[ term ] = data;
response( data );
 
});
},

select: function(event, ui) {
	  	$('input#txtobat_nama_<?=$i?>').val(ui.item.value);
    	$('input#txtobat_kode_<?=$i?>').val(ui.item.id);
       return false;
  }

});
<?php endfor; ?>
/* e: obat default */
  var myVariables = {};
  /* s: obat racikan default */
var cache5 = {}; 
$("input#txtobat_item_1_1").autocomplete({
minLength: 3,  
delay:300,
source: function( request, response ) {

var term = request.term;
if ( term in cache5 ) {
response( cache5[ term ] );
return;
}
$.getJSON( "<?=base_url()?>ajaxload/autocomplete_obat", request, function( data, status, xhr ) {
cache5[ term ] = data;
response( data );
 
});
},

select: function(event, ui) {
	  	$('input#txtobat_item_1_1').val(ui.item.value);
    	$('input#txtobat_itemkode_1_1').val(ui.item.id);
       return false;
  }

});
<?php //endfor; ?>
/* e: obatracikan */	

$('input#txticd10_1').on('blur',function() {
  if ($(this).val().trim() != '') {
    $('input#txticd10_kode_1').addClass('required').focus();
  } else {
	$('input#txticd10_kode_1').attr("readonly", false); 
    $('input#txticd10_kode_1').removeClass('required').val('');
	$('input#txticd10_kode_1').attr("readonly", true); 
  }
});		

$('input#txticd9_1').on('blur',function() {
  if ($(this).val().trim() != '') {
    $('input#txticd9_kode_1').addClass('required').focus();
  } else {
	$('input#txticd9_kode_1').attr("readonly", false); 
    $('input#txticd9_kode_1').removeClass('required').val('');
	$('input#txticd9_kode_1').attr("readonly", true); 
  }
});


function setCk(id, val) {
      let editor = null;
      
      for (let key in CKEDITOR.instances) {
          let inst = CKEDITOR.instances[key];
          if (inst.element && inst.element.$.id === id) {
              editor = inst;
              break;
          }
      }

      if (!editor) {
          console.error('Editor tidak ditemukan:', id);
          return;
      }

      val = (val || '')
          .replace(/\\r\\n/g, '')        
          .replace(/\r\n/g, '')          
          .replace(/<br\s*\/?>/gi, '<br>'); 

      setTimeout(function () {
          if (editor.editable()) {
              editor.editable().setHtml(val);
          }
      }, 100);
  }

$(document).on('click', 'button#btncopy_asmedis', function () {

    let raw = $(this).attr('data-json'); 
    let d   = JSON.parse(raw);

   	$('form#myform').show().slideDown('fast');
	  $('button.mulai').hide(); 
    $("#start_daftar").val(cur_time);
	
    setCk('txtkeluhan_utama', d.keluhan);
    let alergi = (d.riwayat_alergi || '').split('|');
    let val1 = (alergi[0] && alergi[0] !== '0') ? alergi[0] : '0';
    let val2 = alergi[1] || '';

    $('input[name="selalergi"][value="'+val1+'"]').prop('checked', true);
    $('#txtalergi').val(val2);
    setCk('txtobyektif_lainnya', d.obylain);
    setCk('txtpenunjang_lab', d.plab);
    setCk('txtpenunjang_rad', d.prad);
    setCk('txtpenunjang_ecg', d.pecg);
    setCk('txtpenunjang_lain', d.plain);
    $('#txticd10x_1').val(d.diagmedis);
    $('#txticd10_1').val(d.icd10);
    $('#txticd10_kode_1').val(d.icd10kode);
    $('#txticd9x_1').val(d.namaicd9);
    $('#txticd9_1').val(d.icd9);
    $('#txticd9_kode_1').val(d.icd9kode);
    setCk('txtplancare', d.plancare);

   toastr.success('Data Berhasil Di Copy');

});
