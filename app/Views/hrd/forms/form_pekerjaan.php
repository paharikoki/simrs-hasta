<?php
use App\Models\Mapp;
use App\Libraries\Lapp;
use App\Libraries\Lsimrs;
$this->mapp = new Mapp();
$this->lapp = new Lapp();
$this->simrs = new Lsimrs();
$this->request = \Config\Services::request();
$id= enc_dec(2, $this->request->getGet('id'));
$idemp= trim($this->request->getGet('idemp'));
if (ctype_digit($id) && ctype_digit($idemp)) {
    $qkontrak = $this->mapp->qpekerjaan_pegawai($idemp,$id);
    if (count($qkontrak->getResult()) > 0) {
        foreach ($qkontrak->getResult() as $row) ;
        $id=$row->ID;
        $idemp=$row->IDEMP;
        $jabatan=$row->JABATAN;
        $nama_perusahaan=$row->NAMA_PERUSAHAAN;
        $alamat= $row->ALAMAT;
        $tgl_masuk=date_empty_1970(dateformatindo($row->TGL_MASUK,71));
        $tgl_keluar=date_empty_1970(dateformatindo($row->TGL_KELUAR,71));
        $alasan_keluar=$row->ALASAN_KELUAR;
        $keterangan=$row->KETERANGAN;
       
    }
} else {
    $jabatan=$nama_perusahaan='';
    $alamat='';

}
?>

<form role="form" name="myform1_pekerjaan" id="myform1_pekerjaan" method="post"  enctype="multipart/form-data">
<?=hidden_('txtID',@$id)?>
<?=hidden_('txtIDEMP',@$idemp)?>
<table class="table table-bordered table-striped table-hover" width="100%">
    <tr>
        <td width="15%">Jabatan</td>
        <td width="35%"><?=text_('txtjabatan',@$jabatan,'100','required','[Jabatan]')?></td>
        <td width="15%">Nama Perusahaan</td>
        <td width="35%"><?=text_('txtnama_perusahaan',@$nama_perusahaan,'200','required','[Nama Perusahaan]')?></td>
    </tr>

    <tr>
        <td>Alamat</td>
        <td><?=text_('txtalamat',@$alamat,'200','required','[Alamat]')?></td>
        <td>Tgl Masuk</td>
        <td><?=text_date('txttgl_masuk',@$tgl_masuk,'20','','[Tgl Masuk]')?></td>
    </tr>
    <tr>
        <td>Tgl Keluar</td>
        <td><?=text_date('txttgl_keluar',@$tgl_keluar,'20','required','[Tgl Keluar]')?></td>
        <td>Alasan Keluar</td>
        <td><?=text_('txtalasan_keluar',@$alasan_keluar,'100','','[Alasan Keluar]')?></td>
    </tr>
    <tr>
        <td>Keterangan</td>
        <td><?=text_('txtketerangan',@$keterangan,'100','','[Keterangan]')?></td>
        <td></td>
        <td></td>
    </tr>
</table>
<p class="mt-2"><?=btn_submit_small()?></p>
</form>    
<style>.ui-datepicker{z-index:1600!important}</style> 
<script>
$(document).ready(function() {
    $("#myform1_pekerjaan").validate({
        onkeyup: false,
            submitHandler: function(form) {
                var $this = $('button#save');
                $this.button('loading');
                var formData = new FormData($('#myform1_pekerjaan')[0]);
                $.ajax({
                    url: '<?php echo base_url('hrdkepegawaian/pekerjaan_save'); ?>',
                    type: 'POST',
                    data: formData,
                    cache: false,
                    processData: false,
                    contentType: false,
                    success: function(response) {
                        var res = response;
                        var options = {
                        "closeButton": true,
                        "positionClass": "toast-bottom-center",
                        };
                        /*$('#hasilsimpan').html(res).fadeIn();
                        				$('#hasilsimpan').html(res).fadeOut(4000);*/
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

    $( "#txttgl_masuk,#txttgl_keluar" ).datepicker({
            changeMonth: true,
            changeYear: true,
            yearRange: "-60:+0",
            dateFormat: "dd-mm-yy",
            timeFormat: "HH:mm"
    });

    $(".select2, .select2-size-sm").select2({
          width: '100%'
        }).on('change', function() {
          $(this).valid();
    });

  

});
</script>   
