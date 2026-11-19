<script>
function add_icd10(max_item) {
     var cache = {};   var div_target = $('#add_item_1');
     var jumlah = $('#jumlah_item_1');
    var x  = parseInt(jumlah.val())+1;
         var options = {
               minLength: 3,
               delay: 300,
              source: function( request, response ) {

             var term = request.term;
if ( term in cache ) {
response( cache[ term ] );
return;
}
jQuery.getJSON( "<?=base_url()?>ajaxload/autocomplete_icd10_full", request, function( data, status, xhr ) {
cache[ term ] = data;
response( data );
 
});
},
select: function(event, ui) {     
      jQuery('input#txticd10_'+(x)+'').val(ui.item.value);
      jQuery('input#txticd10_kode_'+(x)+'').val(ui.item.idnya);
    
     return false;
  },
 
 close: function( event, ui ) {
    jQuery(this).data().term = null;
 } 
};
     
    var selector = 'input#txticd10_'+(x)+'';
$(document).on('keydown.autocomplete', selector, function() {
    $(this).autocomplete(options);
});

$(document).delegate('input#txticd10_'+(x)+'', 'blur', function()  {
  var txticd10 = $('input#txticd10_'+(x)+'').val().trim();
  if (txticd10.length > 0) {
    $('input#txticd10_kode_'+(x)+'').attr("readonly", false); 
    $('input#txticd10_kode_'+(x)+'').addClass('required').focus();
    $('input#txticd10_kode_'+(x)+'').attr("readonly", true); 
  } else {
    $('input#txticd10_kode_'+(x)+'').attr("readonly", false); 
    $('input#txticd10_kode_'+(x)+'').removeClass('required').val('');
    $('input#txticd10_kode_'+(x)+'').attr("readonly", true); 
  }
});

      
      if (x <= max_item) {

       var div_idnew = 'icd10Div';
      
      var inputHTML ='<table id="'+div_idnew+'" width="100%" class="table table-hover"><tr>'
      + '<td width="5%">'+(x)+'.</td>'
      + '<td width="45%"><input type="text" name="txticd10x_'+(x)+'" id="txticd10x_'+(x)+'" class="icd10x required form-control form-control-sm" maxlength="300" placeholder="[Diagnosa Medis Narasi]"></td>'
       + '<td width="40%"><input type="text" name="txticd10_'+(x)+'" id="txticd10_'+(x)+'" class="icd10  form-control form-control-sm" placeholder="[Diagnosa Medis ICD-10]"></td>'
      + '<td width="10%"><input type="text" name="txticd10_kode_'+(x)+'" id="txticd10_kode_'+(x)+'" class="icd10_kode form-control form-control-sm" readonly></td></tr></table>';
     
      
      $(inputHTML).appendTo(div_target);
        $(jumlah).attr('value',x);
      $("input.icd10:last").focus();
        }  else {
            
             alert('maksimal ' +max_item+ ' item');
            
      }
      


          return false;
    } 

    function add_icd9(max_item) {
var cache1 = {};   var div_target = $('#add_item_2');
var jumlah = $('#jumlah_item_2');
var x  = parseInt(jumlah.val())+1;
var options = {
 	minLength: 3,
   delay: 300,
	source: function( request, response ) {

var term = request.term;
if ( term in cache1 ) {
response( cache1[ term ] );
return;
}
jQuery.getJSON( "<?=base_url()?>ajaxload/autocomplete_icd9_full", request, function( data, status, xhr ) {
cache1[ term ] = data;
response( data );
 
});
},
select: function(event, ui) {     
      jQuery('input#txticd9_'+(x)+'').val(ui.item.value);
      jQuery('input#txticd9_kode_'+(x)+'').val(ui.item.idnya);
    
     return false;
  },
  
 close: function( event, ui ) {
    jQuery(this).data().term = null;
 } 
};
     
    var selector = 'input#txticd9_'+(x)+'';
$(document).on('keydown.autocomplete', selector, function() {
    $(this).autocomplete(options);
});

$(document).delegate('input#txticd9_'+(x)+'', 'blur', function()  {
  // $(document).on( 'blur','input#txticd9_'+(x)+'', function()  {  
    var txticd9 = $('input#txticd9_'+(x)+'').val().trim();
  if (txticd9.length > 0) {
    $('input#txticd9_kode_'+(x)+'').attr("readonly", false); 
    $('input#txticd9_kode_'+(x)+'').addClass('required').focus();
    $('input#txticd9_kode_'+(x)+'').attr("readonly", true); 
  } else {
    $('input#txticd9_kode_'+(x)+'').attr("readonly", false); 
    $('input#txticd9_kode_'+(x)+'').removeClass('required').val('');
    $('input#txticd9_kode_'+(x)+'').attr("readonly", true); 
  }
});

    
      if (x <= max_item) {

       var div_idnew = 'icd9Div';
      
      var inputHTML ='<table id="'+div_idnew+'" width="100%" class="table table-hover"><tr>'
      + '<td width="5%">'+(x)+'.</td>'
      + '<td width="45%"><input type="text" name="txticd9x_'+(x)+'" id="txticd9x_'+(x)+'" class="icd9x required form-control form-control-sm" maxlength="300" placeholder="[ICD-9 CM Narasi]"></td>'
      + '<td width="40%"><input type="text" name="txticd9_'+(x)+'" id="txticd9_'+(x)+'" class="icd9  form-control form-control-sm" placeholder="[ICD-9 CM]"></td>'
      + '<td width="10%"><input type="text" name="txticd9_kode_'+(x)+'" id="txticd9_kode_'+(x)+'" class="icd9_kode  form-control form-control-sm" readonly></td></tr></table>';
     
      $(inputHTML).appendTo(div_target);
        $(jumlah).attr('value',x);
      $("input.icd9:last").focus();
        }  else {
            
             alert('maksimal ' +max_item+ ' item');
            
      }
          return false;
    } 
	
function removeElement(dividnew,divjumlah,divtarget) {
	var divtarget = $('#'+divtarget);
	var jumlah = $('#'+divjumlah).val();
	var olddiv = $('table#'+dividnew);
	$(divtarget).find(olddiv).remove();
	if (jumlah >  1){
	jumlah--;
	$('#'+divjumlah).val(jumlah);
	/*var x  = parseInt(jumlah.val())-1; 
	$(jumlah).attr('value',x);*/
	}
	return false;
}
	
function removeElement_new(dividnew,divjumlah,divtarget) {
	var divtarget = $('#'+divtarget);
	var jumlah = $('#'+divjumlah).val();
	var div_idnew = 'input'+(jumlah)+'Div';
	var olddiv = $('table#'+div_idnew);

	$('table#'+dividnew+':last').remove();
	/*divtarget.find(olddiv).remove();*/

	if (jumlah >  1){
	jumlah--;
	$('#'+divjumlah).val(jumlah);

	}
	return false;
}	
</script>