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
    $qkontrak = $this->mapp->qizinprofesi_pegawai($idemp,$id);
    if (count($qkontrak->getResult()) > 0) {
        foreach ($qkontrak->getResult() as $row) ;
        $id=$row->ID;
        $idemp=$row->IDEMP;
        $jenis=$row->JENIS;
        $no_sk=$row->NOMOR;
        $tgl1=date_empty_1970(dateformatindo($row->TGL_BERLAKU_AWAL,71));
        $tgl2=date_empty_1970(dateformatindo($row->TGL_BERLAKU_AKHIR,71));
        $keterangan=$row->KETERANGAN;
        $status_berlaku=$row->STATUS_BERLAKU;
        $nama_file=$row->NAMA_FILE;
        $filetype= $row->FILETYPE;
        $filesize= $row->FILESIZE;	
    }
} else {
    $jenis=$no_sk='';
    $status_berlaku=1;

}
?>
<form role="form" name="myform1_profesi" id="myform1_profesi" method="post"  enctype="multipart/form-data">
<?=hidden_('txtID',@$id)?>
<?=hidden_('txtIDEMP',@$idemp)?>
<table class="table table-bordered table-striped table-hover" width="100%">
    <tr>
        <td width="15%">Jenis</td>
        <td width="35%"><?php  $array_item = jenis_izin_profesi(); echo select_keyval('seljenis',@$jenis,$array_item,'select2 select2-size-sm required','Jenis')?></td>
        <td width="15%">Nomor</td>
        <td width="35%"><?=text_('txtno_sk',@$no_sk,'100','required','[Nomor Izin]')?></td>
    </tr>

    <tr>
        <td>Tgl Awal Berlaku</td>
        <td><?=text_date('txttgl_1',@$tgl1,$maxchar='20','','[ Tanggal Awal Berlaku ]')?></td>
        <td>Tgl Akhir Berlaku</td>
        <td><?=text_date('txttgl_2',@$tgl2,$maxchar='20','','[ Tanggal Akhir Berlaku ]')?></td>
    </tr>
    <tr>
        <td>Keterangan</td>
        <td><?=text_('txtketerangan',@$keterangan,'255','','[Keterangan]')?></td>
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
    <tr>
        <td>Status Berlaku</td>
        <td><?php $array_item=['Aktif'=>'1','Tidak Aktif'=>'0']; echo radio_keyval('selstatus',@$status_berlaku,$array_item,''); ?></td>
        <td></td>
        <td></td>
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
    
    $("#myform1_profesi").validate({
        onkeyup: false,
            submitHandler: function(form) {
                var $this = $('button#save');
                $this.button('loading');
                var formData = new FormData($('#myform1_profesi')[0]);
                $.ajax({
                    url: '<?php echo base_url('hrdkepegawaian/izinprofesi_save'); ?>',
                    type: 'POST',
                    data: formData,
                    cache: false,
                    processData: false,
                    contentType: false,
                    //$('form').serialize(),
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

    $( "#txttgl_1,#txttgl_2" ).datepicker({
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
