<?php
use App\Models\Mapp;
use App\Models\Mreg;
use App\Models\Mrajal;
use App\Models\Mranap;
use App\Libraries\Lsimrs;
use App\Libraries\Lapp;
$this->request = \Config\Services::request();
$this->mapp = new Mapp();
$this->mreg = new Mreg();
$this->mrajal = new Mrajal();
$this->mranap = new Mranap();
$this->simrs = new Lsimrs();
$this->lapp = new Lapp();
$this->db = db_connect();
?>
<?= $this->extend('tpl/main') ?>
<?= $this->section('content') ?>
<?php include APPPATH.'Views/pembayaran/forms/fbill_lain_nonpasien.php';  ?>
<section class="content">
  <div class="card card-outline card-info">
    <div class="card-header">
      <h3 class="card-title">List Data</h3>

      <?=card_element()?>
    </div>
    <div class="card-body">
     <form method="get" name="cari" id="cari">
      <div class="row match-height pb-2">
        <div class="col-lg-3 col-md-3">
          <?=text_('txtnama1','','255','','[Nama Customer]')?>
        </div>
        <div class="col-lg-3 col-md-3">
        <?php
          echo $this->simrs->get_karyawan_group('', '','3','selpetugas');
          ?>
        </div>
        <div class="col-lg-3 col-md-3">
          <?=text_date('txttgl1',date('d-m-Y'),'10','','[Periode 1]')?>
        </div>
        <div class="col-lg-3 col-md-3">
        <?=text_date('txttgl2',date('d-m-Y'),'10','','[Periode 2]')?>
        </div>
       
      </div>  
      <duv class="row match-height pb-2">
        <div class="col-lg-4 col-md-4">
          <?=btn_filter_small()?>
        </div>
      </duv>
      </form> <br>
      <table class="table table-bordered table-striped" id="listdata" width="100%">
        <thead>
          <tr class="bg-gradient-lightblue">
            <th width="3%">No</th>
            <th width="10%">Aksi</th>
            <th width="7%">Tanggal</th>
            <th width="10%">Nama Customer</th>
            <th width="15%">Alamat</th>
            <th width="7%">Telp</th>
            <th width="8%">Cara Bayar</th>
            <th width="10%">Jumlah Bayar</th>
            <th width="10%">Jumlah Uang Cust</th>
            <th width="10%">Jumlah Kembalian</th>
             <th width="10%">Petugas</th>
          </tr>
        </thead>
        <tbody>
        </tbody>
        <tfoot>
          <tr class="bg-gradient-lightblue">
            <th width="3%">No</th>
            <th width="10%">Aksi</th>
            <th width="7%">Tanggal</th>
            <th width="10%">Nama Customer</th>
            <th width="15%">Alamat</th>
            <th width="7%">Telp</th>
            <th width="8%">Cara Bayar</th>
            <th width="10%">Jumlah Bayar</th>
            <th width="10%">Jumlah Uang Cust</th>
            <th width="10%">Jumlah Kembalian</th>
             <th width="10%">Petugas</th>
          </tr>
        </tfoot>
      </table>  
        
     
                                                
        <p>&nbsp;</p>
    </div>
  </div>
</section>
<?= $this->endSection() ?>
<?= $this->section('add_script') ?>
<style type="text/css">
  input[type="checkbox"].is-invalid {
    outline: 2px solid #dc3545;
}
</style>
<link href="<?=PLUGIN_URL?>jquery-ui/jquery-ui-timepicker-addon.min.css" rel="stylesheet" type="text/css">
<script src="<?=PLUGIN_URL?>jquery-ui/jquery-ui-timepicker-addon.min.js"></script> 
<script type="text/javascript">
    function formatRupiah(angka) {
    if (!angka) return '';
    angka = parseFloat(angka.toString().replace(/[^0-9.]/g, ''));
	if (isNaN(angka)) return '';
	return 'Rp ' + angka.toLocaleString('id-ID', {
		minimumFractionDigits: 2,
		maximumFractionDigits: 2
	});
  }

  function updateSpan(inputSelector, spanSelector) {
    var val = $(inputSelector).val();
    $(spanSelector).text(formatRupiah(val));
  }

	function hitungKembalian() {
    /*var totalTagihan = parseInt($('#txttotal_tagihan').val().replace(/[^\d]/g,'')) || 0;
    var jumlahUang   = parseInt($('#txtjumlah_uang').val().replace(/[^\d]/g,'')) || 0;*/
		 var totalTagihan = parseFloat($('#txttotal_tagihan').val()) || 0;
    var jumlahUang   = parseFloat($('#txtjumlah_uang').val()) || 0;
    var kembalian    = jumlahUang - totalTagihan;

    $('#txtjumlah_kembalian').val(
        kembalian > 0 ? kembalian.toFixed(2) : '0.00'
    );

    updateSpan('#txttotal_tagihan', '#rp_txttotal_tagihan');
		updateSpan('#txtjumlah_uang', '#rp_txtjumlah_uang');
		updateSpan('#txtjumlah_kembalian', '#rp_txtjumlah_kembalian');
		updateSpan('#txttotal_bayar', '#rp_txttotal_bayar');
  }

$(document).ready( function () {
   <?=$add_js?>
$('#data_add').DataTable();
$( "#txttgl" ).datetimepicker({
changeMonth: true,
changeYear: true,
yearRange: "-1:+1",
dateFormat: "dd-mm-yy",
timeFormat: "HH:mm"
});

  $( "#txttgl1" ).datepicker({
  changeMonth: true,
  changeYear: true,
  dateFormat: "dd-mm-yy", 
  yearRange: "-1:+0",
  defaultDate: "+1w",
  changeMonth: true,
  numberOfMonths: 1,
  onClose: function( selectedDate ) {
  $( "#txttgl2" ).datepicker( "option", "minDate", selectedDate );
  }
});
$( "#txttgl2" ).datepicker({
  changeMonth: true,
  changeYear: true,
  dateFormat: "dd-mm-yy", 
  yearRange: "-1:+0",
  defaultDate: "+1w",
  changeMonth: true,
  numberOfMonths: 1,
  onClose: function( selectedDate ) {
  $( "#txttgl1" ).datepicker( "option", "maxDate", selectedDate );
  }
});

 <?php if ($this->request->getGet('mod') == 'edit') : ?>
        var caraBayar = '<?= $BAYAR_DENGAN_CARA ?>';

        if (caraBayar) {
            $('#selbayarpake').val(caraBayar).trigger('change');
        }
    <?php endif; ?>


  function parseAngka(text) {
    return parseInt(text.replace(/\./g, '')) || 0;
  }

  function hitungSubtotal(row) {
  var checked = row.find('input[type="checkbox"]').is(':checked');

  var qty = parseInt(row.find('select').val()) || 0;

  var tarifText = row.find('input[name^="txttarif"]').val() || '0';
  var tarif = parseAngka(tarifText);

  var subtotal = 0;

  if (checked) {
    subtotal = qty * tarif;
  }

  // target lebih spesifik
  row.find('input[name^="txtsubtotal_"]').val(subtotal);
  }

  function hitungTotal() {
    var total = 0;

    $('#data_add tbody tr').each(function () {
      var row = $(this);
      var checked = row.find('input[type="checkbox"]').is(':checked');

      if (checked) {
        var subtotalText = row.find('input[name^="txtsubtotal_"]').val() || '0';
        var subtotal = parseAngka(subtotalText);
        total += subtotal;
      }
    });

    $('th#grand_total').text(formatRupiah(total));
    $('input#txttotal_tagihan').val(total).trigger('change');
  }

  $('#data_add').on('change', 'input[type="checkbox"]', function(){
    var row = $(this).closest('tr');
    hitungSubtotal(row);
    hitungTotal();
  });

  $('#data_add').on('change', 'select', function(){
    var row = $(this).closest('tr');
    hitungSubtotal(row);
    hitungTotal();
  });

  $('#data_add').on('keyup change', 'input[name^="txttarif"]', function () {
  var row = $(this).closest('tr');
  hitungSubtotal(row);
  hitungTotal();
});


$('#txtjumlah_uang').on('input change', hitungKembalian);

  // Jalankan awal
  hitungKembalian(); 

  $('#txttotal_tagihan,#txtjumlah_uang,#txtjumlah_kembalian,#txtadmin_bank,#txttotal_bayar').on('input change', function() {
    var id = $(this).attr('id');
    updateSpan('#' + id, '#rp_' + id);
  });

<?php if ($this->request->getGet('mod') == 'edit') { 
       if ($BAYAR_DENGAN_CARA == 'Cash/Tunai') {
          echo " $('table#bayar_nontunai').hide();";
          echo " $('table#bayar_tunai').show();";
       } else {
          echo " $('table#bayar_tunai').hide();";
          echo " $('table#bayar_nontunai').show();";
       }
  ?>
     
<?php } else {  echo " $('table#bayar_nontunai').hide();"; } ?>
 


  $('#txttotal_tagihan').on('input change', function() {
    var tagihan = $(this).val();
    var carabayar = $('select#selbayarpake').val().trim();
    $('#txttotal_bayar')
        .val(tagihan)
        .trigger('change'); 
      
        	if (carabayar=='EDC Beda Bank' || carabayar=='QRIS Beda Bank') {
					var tax = '0.01';
					var admin_bank = parseFloat(tagihan*tax);
					$('#txtadmin_bank').val(admin_bank);
					updateSpan('#txtadmin_bank', '#rp_txtadmin_bank');
					var total_bayar = parseFloat(tagihan)+admin_bank;
					$('#txttotal_bayar').val(total_bayar);	
					updateSpan('#txttotal_bayar', '#rp_txttotal_bayar');
				} else {
					var admin_bank = '0';
					$('#txtadmin_bank').val(admin_bank);
					updateSpan('#txtadmin_bank', '#rp_txtadmin_bank');
					$('#txttotal_bayar').val(tagihan);
					updateSpan('#txttotal_bayar', '#rp_txttotal_bayar');
				}
})
	$('select#selbayarpake').on('change',function(){
		var carabayar = $(this).val().trim();
		if(carabayar == 'Cash/Tunai'){
			$('table#bayar_tunai').show();
			$('table#bayar_nontunai').hide();
			$('#txttotal_bayar').val($('#txttotal_tagihan').val());
			updateSpan('#txttotal_bayar', '#rp_txttotal_bayar');
			$('#txtnamabank,#txtnokartu').removeClass('required');
		} else {
			$('table#bayar_nontunai').show();
			$('table#bayar_tunai').hide();
			$('#txtnamabank,#txtnokartu').addClass('required');
				if (carabayar=='EDC Beda Bank' || carabayar=='QRIS Beda Bank') {
					var tax = '0.01';
					var admin_bank = parseFloat($('#txttotal_tagihan').val()*tax);
					$('#txtadmin_bank').val(admin_bank);
					updateSpan('#txtadmin_bank', '#rp_txtadmin_bank');
					var total_bayar = parseFloat($('#txttotal_tagihan').val())+admin_bank;
					$('#txttotal_bayar').val(total_bayar);	
					updateSpan('#txttotal_bayar', '#rp_txttotal_bayar');
				} else {
					var admin_bank = '0';
					$('#txtadmin_bank').val(admin_bank);
					updateSpan('#txtadmin_bank', '#rp_txtadmin_bank');
					$('#txttotal_bayar').val($('#txttotal_tagihan').val());
					updateSpan('#txttotal_bayar', '#rp_txttotal_bayar');
				}
				
		}
	});	

	
  $.validator.addMethod("greaterOrEqual", function(value, element, param) {
	var uang = parseFloat(value.toString().replace(/[^0-9.]/g, '')) || 0;
    var tagihan = parseFloat($(param).val().toString().replace(/[^0-9.]/g, '')) || 0;
    return uang >= tagihan;
  }, "Jumlah uang pasien harus lebih besar atau sama dengan total tagihan.");

  $('#myform1').validate({
      onkeyup: false,
    rules:  {

    'check[]': {
        required: true
    },
    txtjumlah_uang: {
        required: true,
        number: true,
        greaterOrEqual: "#txttotal_tagihan"
      }
    },
    messages: {
      'check[]': {
        required: "Pilih Min 1",
    },
      txtjumlah_uang: {
        required: "Masukkan jumlah uang pasien",
        number: "Harus berupa angka"
      }

    },
   
    // submitHandler: function(form) {
    //     var $this = $('button#save');
    //     $this.button('loading');
    //     $.ajax({
    //         url: '<?=base_url()?>pembayaran/bill_lainnya_save',
    //         type: 'POST',
    //         data: $('form').serialize(),
    //         success: function(response) {
    //             var res = response;


    //     if (res.status) {
    //        console.log(res.notrx);
    //         toastr.success(res.message);
    //     } else {
    //         toastr.error(res.message);
    //     }
    //             $this.button('reset');
    //             if ($('#txtID').val() == '') {
    //                 $('input[type="text"],textarea').val('');
    //             }

    //             //otable.ajax.reload();
    //         },
    //          error: function(xhr) {
    //     console.log(xhr.responseText); 
    //     toastr.error("Server error");
    // }
    //     })
    //     return false;
    // },
    errorElement: 'span',
    errorPlacement: function(error, element) {
        error.addClass('invalid-feedback');
          if (element.attr("type") == "checkbox") {
            error.insertAfter(element.closest('.form-group'));
        } else {
            element.closest('.form-group').append(error);
        }
       

    },
    highlight: function(element, errorClass, validClass) {
        $(element).addClass('is-invalid');

    },
    unhighlight: function(element, errorClass, validClass) {
        $(element).removeClass('is-invalid');

    }
  });

  var otable = $("#listdata").DataTable({
              dom: '<"container-fluid"<"row"<"col"l><"col"B><"col"f>>>rt<"container-fluid"<"row"<"col"i><"col"p>>>',
              "processing": true,
              "serverSide": true,
              "responsive": true,  
              "autoWidth": false,
              orderCellsTop: "true",
              fixedHeader: "true",
              select: "true",
              buttons: [
              {
                  extend: 'collection',
                  text: 'Export',
                  className: 'btn-primary btn-xs',
                  buttons: ['copyHtml5', 'excelHtml5', 'csvHtml5', 'pdfHtml5']
              },
              {
                  text: 'Select all',
                  className: 'btn btn-xs',
                  action: function() {
                      otable.rows().select();
                  }
              },
              {
                  text: 'Select none',
                  className: 'btn btn-xs btn-default',
                  action: function() {
                    otable.rows().deselect();
                  }
              },
              {
                extend: 'colvis',
                text : 'ColVis',
                className: 'btn btn-xs btn-primary'
              }
              ],
              "ajax": {
                  "url": "<?=base_url('pembayaran/bill_lainnya_getdata')?>",
                  "type": "POST",
                  "data": function ( data ) {
                      data.nama1 = $('#txtnama1').val();
                      data.petugas = $('select#selpetugas').val();
                      data.tgl1 = $('#txttgl1').val();
                      data.tgl2 = $('#txttgl2').val();

                  },
                  "dataType": "json"
              },
              "order": [[2, "desc"]],
              "lengthMenu": [[15, 30, 50, -1], [15, 30, 50, "All"]],
              "columnDefs": [
              {
                  "targets": [0],
                  "searchable": false,
                  "orderable": false,
                  "visible": true
              },  {
                  "targets": [1],
                  "searchable": false,
                  "orderable": false,
                  "visible": true
              }],
              "initComplete": function(){ 
                $("#listdata").show(); 
              }
          });
      otable.buttons().container()
        .appendTo( '#listdata_wrapper .col-sm-6:eq(0)' );
      $('#btn-filter,#btnreload').on('click',function(){ 
        otable.draw();
      });
	
			
      
    var searchWait = 0;
    var searchWaitInterval;
    $('.dataTables_filter input')
    .unbind() // leave empty here
    .bind('input', function(e){ //leave input
        var item = $(this);
        searchWait = 0;
        if(!searchWaitInterval) searchWaitInterval = setInterval(function(){
            if(searchWait >= 3){
                clearInterval(searchWaitInterval);
                searchWaitInterval = '';
                searchTerm = $(item).val();
                otable.search(searchTerm).draw(); // change to new api
                searchWait = 0;
            }
            searchWait++;
        },200);

    });

  $('#listdata tbody').on('click', 'button#btndel', function () {
    if(confirm('Apakah Mau Membatalkan Trx ini?')){
      var idx	= $(this).attr('kode');
      var notrx	= $(this).attr('notrx');
      $.post('<?=base_url()?>pembayaran/bill_lainnya_del',{idx:idx,notrx:notrx},function(data){
        //window.location="<?=base_url()?>pembayaran/bill_lainnya";
        otable.ajax.reload();
      });
    } 
	});

  $('#listdata tbody').on('click', 'button#btnprint_carbon', function() {
      var kode = $(this).attr('kode');
      var notrx = $(this).attr('notrx');
      popUp('<?=base_url('pembayaran/print_lainnya_carbon')?>?idbill='+kode+'&notrx='+notrx);

  });

  $('#listdata tbody').on('click', 'button#btnprint_80', function() {
      var kode = $(this).attr('kode');
      var notrx = $(this).attr('notrx');
      popUp('<?=base_url('pembayaran/print_lainnya_80')?>?idbill='+kode+'&notrx='+notrx);

  });

  $('#listdata tbody').on('click', '#btndetail', function() {
      var kode = $(this).attr('kode');
      var notrx = $(this).attr('notrx');
      popUp('<?=base_url()?>pembayaran/bill_lainnya_detail?idbill='+kode+'&notrx='+notrx);
  });    

	 $('button#unlock').on('click',function(){
    var kode = $(this).attr('kode');
		open_modal('Unlock Bill Lainnya Non Pasien','<?=base_url()?>pembayaran/bill_lainnya_unlock?idbill='+kode,'Loading...');
	});

  <?php
$message=session()->get('message');
if ($message!='') { ?>
  toastr.options.positionClass = 'toast-bottom-full-width'; 
  toastr.success('<?=$message?>');
<?php }
?>

}); /* e: doc ready */
</script>
<?= $this->endSection() ?>