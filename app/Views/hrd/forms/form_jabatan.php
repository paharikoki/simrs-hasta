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
    $qkontrak = $this->mapp->qjabatan_pegawai($idemp,$id);
    if (count($qkontrak->getResult()) > 0) {
        foreach ($qkontrak->getResult() as $row) ;
        $id=$row->ID;
        $idemp=$row->IDEMP;
        $jenis=$row->IDJENIS;
        $no_sk=$row->NO_SK;
        $tgl_sk=date_empty_1970(dateformatindo($row->TGL_SK,71));
        $jabatan=$row->IDJABATAN;
        $unit_kerja=$row->UNIT_KERJA;
        $pj_unit=$row->PJ_UNIT;
        $utama=$row->UTAMA;
        $status_jabatan=$row->STATUS_JABATAN;
    }
} else {
    $jenis=$no_sk='';
    $status_jabatan=1;
}
?>
<form role="form" name="myform1_jabatan" id="myform1_jabatan" method="post"  enctype="multipart/form-data">
<?=hidden_('txtID',@$id)?>
<?=hidden_('txtIDEMP',@$idemp)?>
<table class="table table-bordered table-striped table-hover" width="100%">
    <tr>
        <td width="15%">Nama Jabatan</td>
        <td width="35%"><?=$this->simrs->jobs(@$jabatan,'seljabatan',1)?></td>
        <td width="15%">Jenis</td>
        <td width="35%"><?php  $array_item = jenis_jabatan(); echo select_keyval('seljenis',@$jenis,$array_item,'select2 select2-size-sm','Jenis')?></td>
    </tr>
    <tr>
        <td>Unit Kerja</td>
        <td><?=$this->simrs->dep_treeview_1($addwhere='', 'seldept', @$unit_kerja)?></td>
        <td>Nomor SK</td>
        <td><?=text_('txtno_sk',@$no_sk,'100','required','[Nomor SK]') ?></td>
    </tr>
    <tr>
        <td>Tgl SK</td>
        <td><?=text_date('txttgl_sk',@$tgl_sk,'20','','[ Tanggal SK ]')?></td>
        <td><?php $array_item=['PJ Unit'=>'1']; echo checkbox_('selpj_unit',@$pj_unit,$array_item,''); ?></td>
        <td><?php $array_item=['Utama'=>'1']; echo checkbox_('selutama',@$utama,$array_item,''); ?></td>
    </tr>
    <tr>
        <td>Status Jabatan</td>
        <td><?php $array_item=['Aktif'=>'1','Tidak Aktif'=>'0']; echo radio_keyval('selstatus',@$status_jabatan,$array_item,'required')?></td>
        <td></td>
        <td></td>
    </tr>
</table>
<p class="mt-2"><?=btn_submit_small()?></p>
</form> 
<style>.ui-datepicker{z-index:1600!important}</style> 
<script>
$(document).ready(function() {
    $("#myform1_jabatan").validate({
        onkeyup: false,
            submitHandler: function(form) {
                var $this = $('button#save');
                $this.button('loading');
               
                $.ajax({
                    url: '<?php echo base_url('hrdkepegawaian/jabatan_save'); ?>',
                    type: 'POST',
                    data: $('form').serialize(),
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

    $( "#txttgl_sk" ).datepicker({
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
