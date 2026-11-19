<script>
function add_icd10(max_item) {
     var cache = {};   var div_target = $('#add_item_1');
     var jumlah = $('#jumlah_item_1');
    var x  = parseInt(jumlah.val())+1;
         var options = {
               minLength: 3,
               delay : 300,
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

      
      if (x <= max_item) {

       var div_idnew = 'icd10Div';
      
      var inputHTML ='<table id="'+div_idnew+'" width="100%" class="table table-hover"><tr>'
      + '<td width="10%">'+(x)+'.</td>'
      + '<td width="65%"><input type="text" name="txticd10_'+(x)+'" id="txticd10_'+(x)+'" class="icd10 required form-control form-control-sm"></td>'
      + '<td width="25%"><input type="text" name="txticd10_kode_'+(x)+'" id="txticd10_kode_'+(x)+'" class="icd10_kode required form-control form-control-sm"></td></tr></table>';
     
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
 	minLength: 2,
  delay : 300,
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

    
      if (x < max_item) {

       var div_idnew = 'icd9Div';
      
      var inputHTML ='<table id="'+div_idnew+'" width="100%" class="table table-hover"><tr>'
      + '<td width="10%">'+(x)+'.</td>'
      + '<td width="65%"><input type="text" name="txticd9_'+(x)+'" id="txticd9_'+(x)+'" class="icd9 required form-control form-control-sm"></td>'
      + '<td width="25%"><input type="text" name="txticd9_kode_'+(x)+'" id="txticd9_kode_'+(x)+'" class="icd9_kode required form-control form-control-sm"></td></tr></table>';
     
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