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
    $qkontrak = $this->mapp->qpendidikan_pegawai($idemp,$id);
    if (count($qkontrak->getResult()) > 0) {
        foreach ($qkontrak->getResult() as $row) ;
        $id=$row->ID;
        $idemp=$row->IDEMP;
        $pendidikan=$row->IDPENDIDIKAN;
        $nama =$row->NAMA;
        $tempat=$row->TEMPAT;
        $jurusan=$row->JURUSAN;
        $no_ijazah=$row->NO_IJAZAH;
        $th_ijazah=$row->TH_IJAZAH;
        $tgl_verifikasi=date_empty_1970(dateformatindo($row->TGL_VERIFIKASI,71));
        $nama_file=$row->NAMA_FILE;
        $filetype= $row->FILETYPE;
        $filesize= $row->FILESIZE;	
     
    }
} else {
    $pendidikan=$nama='';
    $th_ijazah = '';
}
?>
<form role="form" name="myform1_pendidikan" id="myform1_pendidikan" method="post"  enctype="multipart/form-data">
<?=hidden_('txtID',@$id)?>
<?=hidden_('txtIDEMP',@$idemp)?>
<table class="table table-bordered table-striped table-hover" width="100%">
    <tr>
        <td width="15%">Pendidikan</td>
        <td width="35%"><?php  echo $this->simrs->pendidikan(@$pendidikan,1)?></td>
        <td width="15%">Nama</td>
        <td width="35%"><?=text_('txtnama',@$nama,'200','required','[Nama Sekolah / Universitas]')?></td>
    </tr>

    <tr>
        <td>Tempat</td>
        <td><?=text_('txttempat',@$tempat,'100','required','[Tempat Sekolah]')?></td>
        <td>Jurusan</td>
        <td><?=text_('txtjurusan',@$jurusan,'100','','[Jurusan Sekolah]')?></td>
    </tr>
    <tr>
        <td>No Ijazah</td>
        <td><?=text_('txtno_ijazah',@$no_ijazah,'100','','[Nomor Ijazah]')?></td>
        <td>Th Ijazah</td>
        <td><?=text_('txtth_ijazah',@$th_ijazah,'100','required','[Tahun Ijazah]')?></td>
    </tr>
    <tr>
        <td>Tgl Verifikasi</td>
        <td><?php echo text_date('txttgl_verifikasi',@$tgl_verifikasi,'20','','[Tgl Verifikasi]') ?></td>
        <td>Upload File</td>
        <td> <?php $output ='';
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

    $("#myform1_pendidikan").validate({
        onkeyup: false,
            submitHandler: function(form) {
                var $this = $('button#save');
                $this.button('loading');
                var $this = $('button#save');
                $this.button('loading');
                var formData = new FormData($('#myform1_pendidikan')[0]);
                $.ajax({
                    url: '<?php echo base_url('hrdkepegawaian/pendidikan_save'); ?>',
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

    <?php
      if ($this->request->getGet('mod') == 'edit' && $this->request->getGet('id')) {
        echo '$(\'#upload_files\').attr(\'disabled\',true);';
      }
    ?>  


    $('#myModal').on('hidden.bs.modal', function () {
            location.reload();
    });

    $( "#txttgl_verifikasi" ).datepicker({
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
