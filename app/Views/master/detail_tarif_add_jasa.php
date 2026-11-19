<?php
use App\Models\Mapp;
$this->mapp = new Mapp();
$this->request = \Config\Services::request();
$this->db = db_connect();
if ($this->request->getGet('mod') === 'edit' && $this->request->getGet('id')) {
    $judul = '<i class="fa fa-edit"></i> Edit';
  
    $id = trim($this->request->getGet('id'));
    $q = $this->db->query("select * from m_kelas_x_komponen_tarif where ID='".$id."' and STATUSID=1 limit 1");
    if (count($q->getResult()) > 0) {
        $row = $q->getResultArray();
        $id = $row[0]['ID'];
        $idkomponen = $row[0]['IDKOMPONEN'];
        $idtarif=$row[0]['IDTARIF'];
	    $iddetail=$row[0]['IDDETAIL'];
        $nominal = $row[0]['NOMINAL'];
       
    }
} else {
    $judul = '<i class="fa fa-plus"></i> Add'; 
    $idkomponen='';
    $nominal = '';
  
}

?>
<form role="form" method="post" name="myform1_jasa" id="myform1_jasa">
    <?=hidden_('txtID',@$id)?>
    <?=hidden_('txtidtarif',@$idtarif)?>   
    <?=hidden_('txtiddetail',@$iddetail)?>
    <?php 
    $qt = $this->db->query("select TOTAL_TARIF from m_tarif_detail where ID='".$iddetail."' and ID_TARIF='".$idtarif."' and STATUSID=1 limit 1");
    $rt = $qt->getResultArray();
  
    ?>
    <?=hidden_('txttotal_tarif',@$rt[0]['TOTAL_TARIF'])?>

<div class="row match-height">
    <div class="col-4">
        <?php
            $q = $this->mapp->qkomponentarif(0);

        ?>
        <select name="seljasa" id="seljasa" class="select2 form-control form-control-sm required">
            <option value="">[Pilih Jasa]</option>
            <?php
                foreach ($q->getResult() as $row) {
                    $sel = ($row->ID==@$idkomponen)?' selected':'';
                    echo '<option value="'.$row->ID.'" '.$sel.'>'.$row->NAMA_JASA.'</option>';
                }
            ?>

        </select>   

    </div>
    <div class="col-4"> <?=text_number('txtnominal1',@$nominal,'10','required','[Nominal]')?></div>
    <div class="col-4"><?=btn_submit_small()?></div>
</div>    
</form>
<script>
$(document).ready(function() {
    $("#myform1_jasa").validate({
        onkeyup: false,
            submitHandler: function(form) {
                var $this = $('button#save');
                $this.button('loading');
                
                $.ajax({
                    url: '<?php echo base_url('master/detail_tarif_jasa_save'); ?>',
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
                        if ($('#txtID').val() == '') {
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