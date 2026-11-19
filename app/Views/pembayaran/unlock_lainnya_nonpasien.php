<?php
use App\Models\Mapp;
$this->mapp = new Mapp();
$this->request = \Config\Services::request();
$this->db = db_connect();

  
    $id = trim($this->request->getGet('idbill'));
    $q = $this->db->query("select a.* from t_billing_lain a  where a.ID='".$id."' order by a.ID desc limit 1");
   
    $row = $q->getResultArray();
    $id = $row[0]['ID'];
    $alasan_unlock = $row[0]['ALASAN_UNLOCK'];
      

?>
<form role="form" method="post" name="myform1_unlock" id="myform1_unlock">
   
     <?=hidden_('txtIDBAYAR',@$id)?>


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
                    url: '<?php echo base_url('pembayaran/unlock_lainnya_nonpasien_save'); ?>',
                    type: 'POST',
                    data: $('form#myform1_unlock').serialize(),
                    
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