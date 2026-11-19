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
    $qkontrak = $this->mapp->qdiklat_pegawai($idemp,$id);
    if (count($qkontrak->getResult()) > 0) {
        foreach ($qkontrak->getResult() as $row) ;
        $id=$row->ID;
        $idemp=$row->IDEMP;
        $type = $row->TYPE;
        $jenis_diklat=$row->JENIS_DIKLAT;
        $nama_diklat = $row->NAMA_DIKLAT;
        $penyelenggara = $row->PENYELENGGARA;
        $tampat = $row->TEMPAT;
        $tgl_mulai=date_empty_1970(dateformatindo($row->TGL_MULAI,71));
        $tgl_selesai=date_empty_1970(dateformatindo($row->TGL_SELESAI,71));
        $lama_diklat = $row->LAMA_DIKLAT;
        $no_sertifikat = $row->NO_SERTIFIKAT;
        $tgl_sertifikat = date_empty_1970(dateformatindo($row->TGL_SERTIFIKAT,71));
        $catatan = $row->CATATAN;
        $nama_file=$row->NAMA_FILE;
        $filetype= $row->FILETYPE;
        $filesize= $row->FILESIZE;	
        
      
    }
} else {
    $type=$jenis_diklat='';
    $nama_diklat='';
}
?>
<form role="form" name="myform1_diklat" id="myform1_diklat" method="post" enctype="multipart/form-data">
<?=hidden_('txtID',@$id)?>
<?=hidden_('txtIDEMP',@$idemp)?>
<table class="table table-bordered table-striped table-hover" width="100%">
    <tr>
        <td width="15%">Tipe Diklat</td>
        <td width="35%"><?php $array_item=['Internal'=>'1','Eksternal'=>'2']; echo radio_keyval('seltipe',@$type,$array_item,'required'); ?></td>
        <td width="15%">Jenis Diklat</td>
        <td width="35%"><?php $array_item=jenis_diklat();echo select_keyval('seljenis',@$jenis_diklat,$array_item,'required','Jenis Diklat') ?></td>
    </tr>

    <tr>
        <td>Nama Diklat</td>
        <td><?=text_('txtnama_diklat',@$nama_diklat,'100','required','[Nama Diklat]')?></td>
        <td>Penyelenggara</td>
        <td><?=text_('txtpenyelenggara',@$penyelenggara,'100','','[Penyelenggara]')?></td>
    </tr>
    <tr>
        <td>Tempat</td>
        <td><?=text_('txttempat',@$tampat,'100','required','[Tempat]')?></td>
        <td>Tgl Mulai</td>
        <td><?=text_date('txttgl_mulai',@$tgl_mulai,$maxchar='20','required','[Tgl Mulai]')?></td>
    </tr>
    <tr>
        <td>Tgl Selesai</td>
        <td><?=text_date('txttgl_selesai',@$tgl_selesai,$maxchar='20','','[Tgl Selesai]')?></td>
        <td>Lama Diklat</td>
        <td><?=text_satuan('txtlama',@$lama_diklat,'100','col-4','[Lama Diklat]','jam')?></td>
    </tr>
    <tr>
        <td>No Sertifikat</td>
        <td><?=text_('txtno_sertifikat',@$no_sertifikat,'100','','[No Sertifikat]')?></td>
        <td>Tgl Sertifikat</td>
        <td><?=text_date('txttgl_sertifikat',@$tgl_sertifikat,'20','','[Tgl Sertifikat]')?></td>
    </tr>
    <tr>
        <td>Catatan</td>
        <td><?=text_('txtcatatan',@$catatan,'100','','[Catatan]')?></td>
        <td>Upload File</td>
        <td><?php $output ='';
				if ($this->request->getGet('mod') == 'edit' && $this->request->getGet('id')) {
                   if (@$nama_file != '') {
                    $output.='Preview :<br />';
                    $output.= ' <a href="'.UPLOAD_URL.'files/hrd/'.$nama_file.'" target="_blank"> <i class="fa fa-file fa-2x"> </i> '.$nama_file.'</a>';
                    $output.= '<br>( Size : '.$filesize.' kb ; Ext : '.$filetype.')<br/>';
                   }
                $output.= '<label class="radio-inline font-weight-normal"
><input name="txtstatus_edit" type="radio" value="Keep" checked="checked" onclick="javascript: $(\'#upload_files\').attr(\'disabled\',true);$(\'#upload_files\').removeClass(\'required\');"/> Keep</label> 
                <label class="radio-inline font-weight-normal"><input name="txtstatus_edit" type="radio" value="Change" onclick="javascript: $(\'#upload_files\').removeAttr(\'disabled\');$(\'#upload_files\').addClass(\'required\');$(\'#upload_files\').focus();"/> Change</label>';
                 }
                $output.='<div class="form-group text-bold text-sm">Pilih Files :
                <input type="file" name="upload_files" id="upload_files"  class="field" runat="server" accept="image/*, application/pdf,application/zip, application/x-zip-compressed, multipart/x-zip,application/x-rar-compressed"/>
                </div>';
             
				echo $output;
				
				?></td>
    </tr>
</table>
<p class="mt-2"><?=btn_submit_small()?></p>
</form> 
<style>.ui-datepicker{z-index:1600!important}</style>    
<script>
$(document).ready(function() {

    $('#upload_files').on('change',function(){
            var fp = $("#upload_files");
            var lg = fp[0].files.length; // get length
            var items = fp[0].files;
            var fileSize = 0;
           
            if (lg > 0) {
                for (var i = 0; i < lg; i++) {
                    fileSize = fileSize+items[i].size; // get file size
                }
                if(fileSize > 10485760) {
                    alert('Total Ukuran File Harus Lebih Kecil dari 10 MB');
                    $('#upload_files').val('');
                }
            }
    });

    $("#myform1_diklat").validate({
        onkeyup: false,
            submitHandler: function(form) {
                var $this = $('button#save');
                $this.button('loading');
                var formData = new FormData($('#myform1_diklat')[0]);
                $.ajax({
                    url: '<?php echo base_url('hrdkepegawaian/diklat_save'); ?>',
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

    <?php
      if ($this->request->getGet('mod') == 'edit' && $this->request->getGet('id')) {
        echo '$(\'#upload_files\').attr(\'disabled\',true);';
      }
    ?>  


    $( "#txttgl_mulai,#txttgl_selesai,#txttgl_sertifikat" ).datepicker({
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
