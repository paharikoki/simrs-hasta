<?php
use App\Models\Mapp;
$this->mapp = new Mapp();
$this->request = \Config\Services::request();
$this->dbfarmasi = db_connect('dbfarmasi');

  
    $id = trim($this->request->getGet('idbill'));
    $q = $this->dbfarmasi->query("select a.*,b.* from v_bill_nonpasien a left join t_bayar_nonpasien b on a.ID=b.IDBILL_OBAT where a.ID='".$id."' order by a.ID desc limit 1");
   
    $row = $q->getResultArray();
    $idbayar = $row[0]['IDBAYAR'];
    $idbill = $row[0]['IDBILL_OBAT'];
    $alasan_unlock = $row[0]['ALASAN_UNLOCK'];
      

?>
<form role="form" method="post" name="myform1_unlock" id="myform1_unlock">
    <?=hidden_('txtIDBAYAR',@$idbayar)?>
     <?=hidden_('txtIDBILL',@$idbill)?>


<div class="row match-height">
    <div class="col-4">
          <?=text_('txtalasan',@$alasan_unlock,'100','required','[Alasan]')?>

    </div>
   
    <div class="col-4"><?=btn_submit_small()?></div>
</div>    
</form>
<script>
$(document).ready(function() {
    $("#myform1_unlock").validate({
        onkeyup: false,
            submitHandler: function(form) {
                var $this = $('button#save');
                $this.button('loading');
                
                $.ajax({
                    url: '<?php echo base_url('pembayaran/unlock_bayar_nonpasien_save'); ?>',
                    type: 'POST',
                    data: $('form').serialize(),
                    
                    success: function(response) {
                        var res = response;
                        var options = {
                        "closeButton": true,
                        "positionClass": "toast-bottom-center",
                        };
                        
                        toastr.success('Simpan Data Sukses','Sukses',options);
                        $this.button('reset');
                        if ($('#txtIDBAYAR').val() == '') {
                            $('input[type="text"],textarea').val('');
                        }

                       
                    },
                    error: function() {
                        //alert('Gagal Simpan Data'); 
                                var options = {
                        "closeButton": true,
                        "positionClass": "toast-bottom-center",
                        };
                        toastr.error('Gagal Simpan Data','Gagal', options);
                    },

                })
                return false;
            },
            errorElement: 'span',
		   errorPlacement: function (error, element) {
            if ( element.is(":radio,:checkbox") ) 
            {
                error.addClass('invalid-feedback d-block text-bold text-danger text-xs');
                element.closest('.form-group').append(error);
            } else {    
			 error.addClass('invalid-feedback');
			 element.closest('.form-group').append(error);
            } 
		   },
		   highlight: function (element, errorClass, validClass) {
			 $(element).addClass('is-invalid');
			
		   },
		   unhighlight: function (element, errorClass, validClass) {
			 $(element).removeClass('is-invalid');
            }
	});

    $('#myModal').on('hidden.bs.modal', function () {
            location.reload();
    });

   
    $(".select2, .select2-size-sm").select2({
          width: '90%'
        }).on('change', function() {
          $(this).valid();
    });

});
</script>