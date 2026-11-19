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

// $('input#txticd10_2').on('blur',function() {
//   if ($(this).val().trim() != '') {
//     $('input#txticd10_kode_2').addClass('required').focus();
//   } else {
//     $('input#txticd10_kode_2').removeClass('required').val('');
//   }
// });	

      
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
	

    function add_obat(max_item) {
      var cache2 = {};  
      var div_target = $('#add_item_3');
      var jumlah = $('#jumlah_item_3');
      var x  = parseInt(jumlah.val())+1;
	  
	  
       var options = {
               minLength: 3,
               delay : 300,
              source: function( request, response ) {

             var term = request.term;
    if ( term in cache2 ) {
    response( cache2[ term ] );
    return;
    }
    jQuery.getJSON( "<?=base_url()?>ajaxload/autocomplete_obat", request, function( data, status, xhr ) {
    cache2[ term ] = data;
    response( data );
    
    });
    },
    select: function(event, ui) {  
        /* newdata = ui.item.value.split("(stok");   
          jQuery('input#txtobat_nama_'+x+'').val(newdata[0].trim());*/
        jQuery('input#txtobat_nama_'+x+'').val(ui.item.value);
          jQuery('input#txtobat_kode_'+x+'').val(ui.item.id);   
        
        return false;
      },
      
    close: function( event, ui ) {
        jQuery(this).data().term = null;
    } 
    };
        
    var selector = 'input#txtobat_nama_'+x+'';
    $(document).on('keydown.autocomplete', selector, function() {
        $(this).autocomplete(options);
    });
      
       if (x <= max_item) {
      var div_idnew = 'obatDiv';
      
      var inputHTML ='<table width="100%" id="'+div_idnew+'" class="table table-hover table-bordered"><tr>'
        +'<td width="5%">'+x+'.</td>'
        +'<td width="35%"><input type="text" name="txtobat_nama_'+x+'" id="txtobat_nama_'+x+'" class="required form-control form-control-sm">'
        +'<input type="hidden" name="txtobat_kode_'+x+'" id="txtobat_kode_'+x+'" class="form-control form-control-sm"></td>'
		    +'<td width="10%"><input type="number" min="0" max="200" name="txtobat_jumlah_'+x+'" id="txtobat_jumlah_'+x+'" class="required form-control form-control-sm"></td>'
        +'<td width="10%"><input type="text" name="txtobat_signa_'+x+'" id="txtobat_signa_'+x+'" class="required form-control form-control-sm"></td>'
        +'<td width="10%">'
		/*+'<input type="text" name="txtobat_rute_'+x+'" id="txtobat_rute_'+x+'" class="required form-control form-control-sm">'*/
		+'<select name="txtobat_rute_'+x+'" id="txtobat_rute_'+x+'" class="form-control form-control-sm">'
        +'<option value="">[ Pilih ]</option>'
				<?php
				$arr_rute = rute_obat();
				foreach($arr_rute as $val) :
				echo "+'<option value=\"".$val."\">".$val."</option>'";
				endforeach;
				?>
       +'</select>'
		+'</td>'
		+'<td width="10%"><input type="text" name="txtobat_waktu_'+x+'" id="txtobat_waktu_'+x+'" class="form-control form-control-sm"></td>'
		+'</tr></table>';
     $('table#'+div_idnew+':last').focus();
      $(inputHTML).appendTo(div_target);
        $(jumlah).attr('value',x);
      
        }  else {
            
             alert('maksimal ' +max_item+ ' item');
            
      }
     return false;
  }
	
	

function add_obat_racikan(max_item) {
      var cache3 = {};  
      var div_target = $('#add_item_4');
      var jumlah = $('#jumlah_item_4');
      var x  = parseInt(jumlah.val())+1;
	  
	  
      var options = {
               minLength: 3,
               delay : 300,
              source: function( request, response ) {

      var term = request.term;
      if ( term in cache3 ) {
      response( cache3[ term ] );
      return;
      }
      jQuery.getJSON( "<?=base_url()?>ajaxload/autocomplete_obat", request, function( data, status, xhr ) {
      cache3[ term ] = data;
      response( data );
      
      });
      },
      select: function(event, ui) {    
          newdata = ui.item.value.split("(stok");   
            jQuery('input#txtobat_item_'+x+'_1').val(newdata[0].trim());
            jQuery('input#txtobat_itemkode_'+x+'_1').val(ui.item.id);
          
          return false;
        },
        
      close: function( event, ui ) {
          jQuery(this).data().term = null;
      } 
      };
          
      var selector = 'input#txtobat_item_'+x+'_1';
      $(document).on('keydown.autocomplete', selector, function() {
          $(this).autocomplete(options);
      });
      
       if (x <= max_item) {
      var div_idnew = 'obatracikanDiv';
      
      var inputHTML ='<table width="100%" id="'+div_idnew+'" class="table table-hover table-bordered"><tr>'
        +'<td width="5%">'+x+'.</td>'
        +'<td width="55%"><input type="text" name="txtobat1_nama_'+x+'" id="txtobat1_nama_'+x+'" cols="30" rows="3" class="required form-control form-control-sm" value="R'+x+'">'
        +'<table width="100%" id="obatitemDiv_'+x+'" class="table table-bordered"><tr class="bg-info"><th width="45%">Item Obat </th><th width="15%">Dosis</th><th width="20%">Satuan/Catatan</th><th width="20%">&nbsp;</th></tr><tr>'
				+'<td><input type="text" name="txtobat_item_'+x+'_1" id="txtobat_item_'+x+'_1" class="form-control-sm form-control" value=""/>' 
        +'<input type="hidden" name="txtobat_itemkode_'+x+'_1" id="txtobat_itemkode_'+x+'_1" value=""/> </td>'
        +'<td><input type="text" maxlength="6" name="txtobat_item_dosis_'+x+'_1" id="txtobat_item_dosis_'+x+'_1" class="form-control-sm form-control" value=""/></td>'
        +'<td><input type="text" maxlength="100" name="txtobat_item_catatan_'+x+'_1" id="txtobat_item_catatan_'+x+'_1" class="form-control-sm form-control" value=""/></td>'
        +'<td><a href="javascript:;" id="add_item_button" onclick="return  add_item_obat(10,'+x+');" class="btn btn-info btn-sm"> <i class="fa fa-plus"></i></a> '
				+'<a href="javascript:;" id="remove_item_button" onclick="return removeElement_new_item1(\'obatitemDiv_'+x+'\',\'jumlah_item_5_'+x+'\',\'add_item_5_'+x+'\');" class="btn btn-info btn-sm"> <i class="fa fa-minus"></i></a></td>'
				+'</tr></table><div id="add_item_5_'+x+'"></div><input type="hidden"  id="jumlah_item_5_'+x+'" name="jumlah_item_5_'+x+'" value="1"/>'
        +'</td>'
		    +'<td width="20%"><input type="text" name="txtobat1_bentukracikan_'+x+'" id="txtobat1_bentukracikan_'+x+'" class="required form-control form-control-sm" value=""></td>'
        +'<td width="10%"><input type="number" min="0" max="200" name="txtobat1_jumlah_'+x+'" id="txtobat1_jumlah_'+x+'" class="required form-control form-control-sm"></td>'
        +'<td width="10%"><input type="text" name="txtobat1_signa_'+x+'" id="txtobat1_signa_'+x+'" class="required form-control form-control-sm"></td>'
		    +'</tr></table>';
      $('table#'+div_idnew+':last').focus();
      $(inputHTML).appendTo(div_target);
        $(jumlah).attr('value',x);
      } else {
             alert('maksimal ' +max_item+ ' item');
      }
     return false;
} 
    
    
function add_item_obat(max_item,x) {
      var cache5 = {};  
      var jumlah = $('#jumlah_item_5_'+x+'');
      var div_target = $('#add_item_5_'+x+'');
      var xx  = parseInt(jumlah.val())+1;
     
      var options = {
        minLength: 3,
        delay : 300,
        source: function( request, response ) {

      var term = request.term;
      if ( term in cache5 ) {
      response( cache5[ term ] );
      return;
      }
      jQuery.getJSON( "<?=base_url()?>ajaxload/autocomplete_obat", request, function( data, status, xhr ) {
      cache5[ term ] = data;
      response( data );
      
      });
      },
      select: function(event, ui) {    
          newdata = ui.item.value.split("(stok");   
            $('input#txtobat_item_'+x+'_'+xx+'').val(newdata[0].trim());
            $('input#txtobat_itemkode_'+x+'_'+xx+'').val(ui.item.id);
          
          return false;
        },
        
      close: function( event, ui ) {
          $(this).data().term = null;
      } 
      };
          
      var selector = 'input#txtobat_item_'+x+'_'+xx+'';
      $(document).on('keydown.autocomplete', selector, function() {
          $(this).autocomplete(options);
      });
      
      if (xx <= max_item) {
      var div_idnew = 'obatitemDiv';
      var inputHTML ='<table width="100%" id="'+div_idnew+'_'+x+'" class="table table-bordered"><tr>'
        +'<td width="45%"><input type="text" name="txtobat_item_'+x+'_'+xx+'" id="txtobat_item_'+x+'_'+xx+'" class="form-control-sm form-control required" value="">'
        +'<input type="hidden" name="txtobat_itemkode_'+x+'_'+xx+'" id="txtobat_itemkode_'+x+'_'+xx+'" value=""></td>'
        +'<td width="15%"><input type="text" maxlength="6" name="txtobat_item_dosis_'+x+'_'+xx+'" id="txtobat_item_dosis_'+x+'_'+xx+'" class="form-control-sm form-control required" value=""></td>'
        +'<td width="20%"><input type="text" maxlength="100" name="txtobat_item_catatan_'+x+'_'+xx+'" id="txtobat_item_catatan_'+x+'_'+xx+'" class="form-control-sm form-control required" value=""></td>'
		    +'<td width="20%">&nbsp;</td>'
        +'</tr></table>';
        $('table#'+div_idnew+':last').focus();
        $(inputHTML).appendTo(div_target);
        $(jumlah).attr('value',xx);
      } else {
        alert('maksimal ' +max_item+ ' item');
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

function removeElement_new_item1(dividnew,divjumlah,divtarget) {
  
	var divtarget = $('#'+divtarget);
	var jumlah = $('#'+divjumlah).val();
	
	if (jumlah >  1){
		$('table#'+dividnew+' tr:last').remove();
    jumlah--;
	$('#'+divjumlah).val(jumlah);

	}
	return false;
}	

 

function removeElement_new_item(dividnew,divjumlah,divtarget) {
	var divtarget = $('#'+divtarget);
	var jumlah = $('#'+divjumlah).val();
	var div_idnew = 'input'+(jumlah)+'Div';
	var olddiv = $('input#'+div_idnew);

	$('input#'+dividnew+':last').remove();
	/*divtarget.find(olddiv).remove();*/

	if (jumlah >  1){
	jumlah--;
	$('#'+divjumlah).val(jumlah);

	}
	return false;

  
}	

$(document).on('click','button#btn_insert_surkon', function() {
	// Correct the extra parentheses
	var idxterapi = $(this).data('idxterapi'); 
  var idp = $(this).data('idp'); 
	var idx = $(this).data('idx'); 
	var sep = $(this).data('sep');
	var norujukan = $(this).data('norujukan');  
	var kddokter = $(this).data('kddokter');
	var kdpoly = $(this).data('kdpoly');  
	var tglkontrol = $(this).data('tglkontrol'); 
	var user = $(this).data('user');
	
	// Store reference to the clicked element
	var element = $(this); 
   popupWindow = window.open('', '_blank');

	// Disable the button and show loading text
	element.prop('disabled', true).text('Kirim Ke Antrean Mobile JKN...');
	
	// Construct URL using encodeURIComponent for safety
	// var url = '<?=base_url()?>rawatjalan/do_insert_surkon/' + 
	// 		  idxterapi + '/' + 
	// 		  encodeURIComponent(idp) + '/' + 
	// 		  encodeURIComponent(sep) + '/' + 
	// 		  encodeURIComponent(norujukan) + '/' + 
	// 		  encodeURIComponent(kddokter) + '/' + 
	// 		  encodeURIComponent(kdpoly) + '/' + 
	// 		  encodeURIComponent(tglkontrol) + '/' + 
	// 		  encodeURIComponent(user);
	var url = '<?=base_url()?>rawatjalan/do_insert_surkon?' +
          'idxterapi=' + encodeURIComponent(idxterapi) + '&' +
          'idp=' + encodeURIComponent(idp) + '&' +
          'idx=' + encodeURIComponent(idx) + '&' +
          'sep=' + encodeURIComponent(sep) + '&' +
          'norujukan=' + encodeURIComponent(norujukan) + '&' +
          'kddokter=' + encodeURIComponent(kddokter) + '&' +
          'kdpoly=' + encodeURIComponent(kdpoly) + '&' +
          'tglkontrol=' + encodeURIComponent(tglkontrol) + '&' +
          'user=' + encodeURIComponent(user);
	$.ajax({
		url: url, 
		type: 'POST', 
		crossDomain: true, 
		cache: false, 
		success: function(response) {
			toastr.options.positionClass = 'toast-bottom-full-width'; 
      toastr.success(response.message);
     	// toastr.success(response);
			//element.html(response); // Use the defined 'element' variable
			element.prop('disabled', false).html('<i class="fa fa-user-shield"></i> Insert Surkon'); // Restore button state
      if (popupWindow) {
                popupWindow.location.href = '<?=base_url()?>bpjsvclaim/print_surkon?no=' 
                    + encodeURIComponent(response.no_surkon) 
                    + '&kartu=' + encodeURIComponent(response.noka);
            }
      window.location.reload();      
		},
		error: function(xhr, status, error) {
			toastr.options.positionClass = 'toast-bottom-full-width'; 
       let msg = xhr.responseJSON?.message || "Gagal Simpan Permintaan";
		           
      toastr.error(msg);
       if (popupWindow) popupWindow.close();
			element.prop('disabled', false).html('<i class="fa fa-user-shield"></i> Insert Surkon'); // Restore button state on error
		}
	});
});
	 	
</script>