<?php
use App\Models\Mapp;
use App\Models\Mrajal;
use App\Models\Mpenunjang;
use App\Libraries\Lsimrs;
use App\Libraries\Lapp;

$this->request = \Config\Services::request();
$this->mapp = new Mapp();
$this->mrajal = new Mrajal();
$this->mpenunjang = new Mpenunjang();
$this->simrs = new Lsimrs();
$this->db = db_connect();
/* copy eresep */
 $idx=trim($idx);
 $idp= trim($idp);
 $idxdaftar = trim($this->request->getGet('idxdaftar'));
if (strlen($idx)>'9' OR ctype_digit($idx)==FALSE) {
   return redirect()->to(base_url());
    exit();
} 
else if (ctype_digit($idp)==FALSE) {
      return redirect()->to(base_url());
        exit();
} else {

    if ($this->request->getGet('s')=='4') {
      $qpx = $this->mranap->get_pasien_ranap_1($idxdaftar,$idp);
      if ($qpx->getNumRows() > 0 ) {
        $rpx = $qpx->getResult('array');
        $ida = $rpx[0]['ID_ADMISSION'];
        $idxdaftar = $rpx[0]['IDXDAFTAR'];
        $idxpasien =  $rpx[0]['IDXPASIEN'];
        $namapx = $rpx[0]['namapasien'];
        $norawat = $rpx[0]['NORAWAT'];
        $nomr= $rpx[0]['NOMR'];
        $umur_th = $rpx[0]['UMUR'];
        $umur_th_only = trim(substr($umur_th, 0, 3));
        $jenis_kelamin = $rpx[0]['JENISKELAMIN'];
        $kdrujuk = $rpx[0]['KDRUJUK'];
		    $kdpoly = $idkamar  = $rpx[0]['IDRUANG'];
        $dpjp =  $rpx[0]['DOKTERPJ'];
		    $namakamar =  $rpx[0]['namakamar'];
        $nott = $rpx[0]['NOTT'];
        $kelaskamar = $rpx[0]['kelaskamar'];
        $idcarabayar = $kdcarabayar = $rpx[0]['KDCARABAYAR'];
        $carabayar =  $rpx[0]['carabayar'];
        $nokartu = $rpx[0]['NOKARTU'];
        $kunjungan = ($rpx[0]['PASIENBARU']=='1')?'Baru':'Lama';
        $idkelompok_pasien =  $rpx[0]['IDKELOMPOK_PASIEN'];
        $kelas = $rpx[0]['KELAS_RAWAT'];
        $tgl_masukrs_awal = $rpx[0]['TGL_MASUKRS_AWAL'];
        $tgl_masukrs = $rpx[0]['TGL_MASUKRS'];
        $titipan = $rpx[0]['IS_TITIPAN'];
        $kelas_asal = $rpx[0]['KELAS_ASAL'];
      }
       else {
        return redirect()->to(base_url());
        exit();
      }

    } else {  
      $qpx =  $this->mrajal->get_pasien_bykunjungan($idxdaftar,$idp); 
      
      if ($qpx->getNumRows() > 0 ) {
        $rpx = $qpx->getResultArray();
          $namapx = $rpx[0]['NAMA'];
          $idxdaftar = $rpx[0]['IDXDAFTAR'];
          $idxpasien =  $rpx[0]['IDXPASIEN'];
          $norawat = $rpx[0]['NORAWAT'];
          $nomr= $rpx[0]['NOMR'];
          $umur_th = $rpx[0]['UMUR'];
          $umur_th_only = trim(substr($umur_th, 0, 3));
          $kdpoly = $idkamar  = $rpx[0]['KDPOLY'];
          $kddokter =  $rpx[0]['KDDOKTER'];
          $dpjp =  $rpx[0]['DPJP'];
          $namaklinik = $namakamar =  $rpx[0]['namaklinik'];
          $idcarabayar = $rpx[0]['IDCARABAYAR'];
          $carabayar =  $rpx[0]['carabayar'];
          $kunjungan = ($rpx[0]['PASIENBARU']=='1')?'Baru':'Lama';
          $kelompok_pasien =  $rpx[0]['namakelompok'];
          $cara_masuk = $rpx[0]['KDRUJUK'];
          $kelas = $rpx[0]['KELAS_RAWAT'];
      }

      else {
        return redirect()->to(base_url());
        exit();
      }
    }
  
        if ($this->request->getGet('s')=='4') {
            $koderm = 'RI';
            $jenis_layanan = 4;
        } else if ($this->request->getGet('s')=='2') {
            $koderm = 'GD' ;
            $jenis_layanan =2;
        } else {
            $koderm = 'RJ';
            $jenis_layanan = 3;
        }
        
}
?>
<?=$this->include('tpl/header')?>
</head>
<body class="text-sm">
<!-- Site wrapper -->
<div class="wrapper">
 
    <section class="content">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Copy dan Buat Eresep Baru</h3>
            
            </div>
            <div class="card-body">
            <div align="right">
 &nbsp; <input type="button" name="back" id="close" value="Close" class="btn btn-primary btn-sm" onClick="javascript:window.close();">
</div><br>
<div class="content">
           <table width="100%" class="table table-bordered">
                <tr><td width="10%">No RM</td><td> : <?=$nomr?></td> <td width="10%">Klinik / Kamar</td><td> : <?=$namakamar?></td></tr>
                <tr><td>Nama</td><td> : <?=$namapx?></td> <td>Cara Bayar</td><td> : <?=$carabayar?></td></tr>
             
    </table>
    <form name="myform1" id="myform1" method="post" action="<?=base_url('browse/save_eresep')?>"> 
					
<?php
$id = '';	
$khash = trim($this->request->getGet('khash'));
$tanggal_diag = date('YmdHi');	
$new_khash = enc_dec(1,$idxdaftar.session()->get('idp').$koderm.$tanggal_diag);
$new_khash = str_replace('+','',$new_khash);
$mod = $this->request->getGet('mod');
$TGL_RESEP = datenow();
?>
      <?=hidden_('txtidxdaftar',$idxdaftar)?>
      <?=hidden_('txtidxpasien',$idxpasien)?>
      <?=hidden_('txtidkamar',$idkamar)?>
      <?=hidden_('txtjenis_layanan', $jenis_layanan)?>
      <?=hidden_('txtkelas',$kelas)?>	
      <?=hidden_('txtkode_rm',$koderm)?> 
      <?=hidden_('txtnorawat',$norawat)?> 
      <?=hidden_('txtmod',$mod)?>
      <?=hidden_('txtkhash',$new_khash)?>
      <?=hidden_('txtID',$id)?>

		  
        <?php include (APPPATH."Views/rajal/forms/copy_feresep_new.php"); ?> 
			<div class=" p-2 sticky-save-button">
        <?php
          $button = btn_submit_small();
        if (  session()->get('idprofesi') =='3' OR session()->get('idprofesi') =='4' OR session()->get('idprofesi') == '6' ) {
            echo $button;
          } else {
            echo '';
          }
       
        ?>
      </div>  
     </form>
	   <p>&nbsp;</p>
 </div>               
           
            </div>
        </div> 
    </section>
 
   <?=$this->include('tpl/footer_popup')?>
<link href="<?=PLUGIN_URL?>jquery-ui/jquery-ui-timepicker-addon.min.css" rel="stylesheet" type="text/css">
<script src="<?=PLUGIN_URL?>jquery-ui/jquery-ui-timepicker-addon.min.js"></script> 
<script type="text/javascript">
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
      var row_id = 'obatRow_'+x;
      
      var inputHTML ='<table width="100%" id="'+row_id+'" class="table table-hover table-bordered"><tr>'
        +'<td width="5%">'+x+'.</td>'
        +'<td width="35%"><input type="text" name="txtobat_nama_'+x+'" id="txtobat_nama_'+x+'" class="required form-control form-control-sm">'
        +'<input type="hidden" name="txtobat_kode_'+x+'" id="txtobat_kode_'+x+'" class="form-control form-control-sm"></td>'
		    +'<td width="10%"><input type="number" min="0" max="200" name="txtobat_jumlah_'+x+'" id="txtobat_jumlah_'+x+'" class="required form-control form-control-sm"></td>'
        +'<td width="10%"><input type="text" name="txtobat_signa_'+x+'" id="txtobat_signa_'+x+'" class="required form-control form-control-sm"></td>'
        +'<td width="10%">'
		/*+'<input type="text" name="txtobat_rute_'+x+'" id="txtobat_rute_'+x+'" class="required form-control form-control-sm">'*/
		+'<select name="txtobat_rute_'+x+'" id="txtobat_rute_'+x+'" class="form-control form-control-sm">'
        +'<option value="">-Pilih-</option>'
				<?php
				$arr_rute = rute_obat();
				foreach($arr_rute as $val) :
				echo "+'<option value=\"".$val."\">".$val."</option>'";
				endforeach;
				?>
       +'</select>'
		+'</td>'
		+'<td width="10%"><input type="text" name="txtobat_waktu_'+x+'" id="txtobat_waktu_'+x+'" class="form-control form-control-sm"></td>'
      +'<td width="15%" style="text-align:center; vertical-align:middle;"><a href="javascript:;" onclick="return deleteObatRow('+x+', 3);" class="btn btn-danger btn-sm btn-delete-obat" title="Hapus"><i class="fa fa-trash"></i></a></td>'
		+'</tr></table>';
       $('table#'+row_id+':last').focus();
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
      var row_id = 'obatracikanRow_'+x;
      
      var inputHTML ='<table width="100%" id="'+row_id+'" class="table table-hover table-bordered"><tr>'
        +'<td width="5%">'+x+'.</td>'
        +'<td width="50%"><input type="text" name="txtobat1_nama_'+x+'" id="txtobat1_nama_'+x+'" cols="30" rows="3" class="required form-control form-control-sm" value="R'+x+'">'
        +'<table width="100%" id="obatitemDiv_'+x+'" class="table table-bordered"><tr class="bg-info"><th width="45%">Item Obat </th><th width="15%">Dosis</th><th width="20%">Catatan</th><th width="20%">&nbsp;</th></tr><tr>'
				+'<td><input type="text" name="txtobat_item_'+x+'_1" id="txtobat_item_'+x+'_1" class="form-control-sm form-control" value=""/>' 
        +'<input type="hidden" name="txtobat_itemkode_'+x+'_1" id="txtobat_itemkode_'+x+'_1" value=""/> </td>'
        +'<td><input type="text" maxlength="6" name="txtobat_item_dosis_'+x+'_1" id="txtobat_item_dosis_'+x+'_1" class="form-control-sm form-control" value=""/></td>'
        +'<td><input type="text" maxlength="100" name="txtobat_item_catatan_'+x+'_1" id="txtobat_item_catatan_'+x+'_1" class="form-control-sm form-control" value=""/></td>'
        +'<td><a href="javascript:;" id="add_item_button" onclick="return  add_item_obat(10,'+x+');" class="btn btn-info btn-sm"> <i class="fa fa-plus"></i></a> '
				+'<a href="javascript:;" id="remove_item_button" onclick="return removeElement_new_item1(\'obatitemDiv_'+x+'\',\'jumlah_item_5_'+x+'\',\'add_item_5_'+x+'\');" class="btn btn-info btn-sm"> <i class="fa fa-minus"></i></a></td>'
				+'</tr></table><div id="add_item_5_'+x+'"></div><input type="hidden"  id="jumlah_item_5_'+x+'" name="jumlah_item_5_'+x+'" value="1"/>'
        +'</td>'
		    +'<td width="15%"><input type="text" name="txtobat1_bentukracikan_'+x+'" id="txtobat1_bentukracikan_'+x+'" class="required form-control form-control-sm" value=""></td>'
        +'<td width="10%"><input type="number" min="0" max="200" name="txtobat1_jumlah_'+x+'" id="txtobat1_jumlah_'+x+'" class="required form-control form-control-sm"></td>'
        +'<td width="10%"><input type="text" name="txtobat1_signa_'+x+'" id="txtobat1_signa_'+x+'" class="required form-control form-control-sm"></td>'
			+'<td width="10%" style="text-align:center; vertical-align:middle;"><a href="javascript:;" onclick="return deleteObatRow('+x+', 4);" class="btn btn-danger btn-sm btn-delete-obat" title="Hapus"><i class="fa fa-trash"></i></a></td>'
		    +'</tr></table>';
      $('table#'+row_id+':last').focus();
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

/* s: obat racikan item default */
$(document).ready(function(){
   <?=$add_js?>
 
  $('a.dropdown-toggle').each(function() {
    if (!$(this).siblings('.dropdown-menu').length) {
      $(this).removeClass('dropdown-toggle');
      $(this).removeAttr('data-toggle');
    }
  });

  $('#myform1').validate();

  $( "#txttgl_resep" ).datetimepicker({
changeMonth: true,
changeYear: true,
yearRange: "-2:+1",
dateFormat: "yy-mm-dd",
timeFormat: "HH:mm"
});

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
  /* s: obat default */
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

<?php 
  echo '
  if($(\'form#myform1\').length) {
  $(\'html, body\').animate({
        scrollTop: $(\'form#myform1\').offset().top
    }, 1000); } ';
?>
	
 	
});
	
</script>
</body>
</html>