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
    $qkontrak = $this->mapp->qkontrak_pegawai($idemp,$id);
    if (count($qkontrak->getResult()) > 0) {
        foreach ($qkontrak->getResult() as $row) ;
        $id=$row->ID;
        $idemp=$row->IDEMP;
        $jenis=$row->JENIS;
        $no_sk=$row->NO_SK;
        $tgl_sk=date_empty_1970(dateformatindo($row->TGL_SK,71));
        $jabatan_masuk=$row->JABATAN_MASUK;
        $unit_masuk=$row->UNIT_MASUK;
        $tgl_selesai=date_empty_1970(dateformatindo($row->TGL_SELESAI_KONTRAK,71));
        $jabatan_terakhir=$row->JABATAN_TERAKHIR;
        $unit_terakhir=$row->UNIT_TERAKHIR;
        $keterangan=$row->KETERANGAN;
        $alasan_keluar=$row->ALASAN_KELUAR;
        $rekomendasi=$row->REKOMENDASI;
        $nama_file=$row->NAMA_FILE;
        $filetype= $row->FILETYPE;
        $filesize= $row->FILESIZE;	
     
    }
} else {
    $jenis=$no_sk='';
    $type = '';
}
?>

<form role="form" name="myform1_kontrak" id="myform1_kontrak" method="post" enctype="multipart/form-data">
<?=hidden_('txtID',@$id)?>
<?=hidden_('txtIDEMP',@$idemp)?>
<table class="table table-bordered table-striped table-hover" width="100%">
    <tr>
        <td width="15%">Jenis</td>
        <td width="35%"><?php $array_item=jenis_kontrak(); echo radio_keyval('seljenis',@$jenis,$array_item,'required'); ?></td>
        <td width="15%">No SK</td>
        <td width="35%"><?=text_('txtno_sk',@$no_sk,'100','required','[Nomor SK]')?></td>
    </tr>

    <tr>
        <td>Tgl SK</td>
        <td><?=text_date('txttgl_sk',@$tgl_sk,'20','','[Tgl SK]')?></td>
        <td>Unit Kerja Masuk</td>
        <td><?=$this->simrs->dep_treeview_1($addwhere='', 'selunit_masuk', @$unit_masuk)?></td>
    </tr>
    <tr>
        <td>Jabatan Masuk</td>
        <td><?=$this->simrs->jobs(@$jabatan_masuk,'seljabatan_masuk',1)?></td>
        <td>Keterangan</td>
        <td><?=text_('txtketerangan',@$keterangan,'100','','[Keterangan]')?></td>
    </tr>
    <tr>
       
        <td>Upload File</td>
        <td>  <?php $output ='';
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
                 <td></td>
                 <td></td>
    </tr>
</table>
<div class="text-bold text-md mt-2 mb-2 border-bottom"> Data Akhir kontrak</div>

<table class="table table-bordered table-striped table-hover" width="100%">    
    <tr>
        <td width="15%">Tgl Selesai Kontrak</td>
        <td width="35%"><?=text_date('txttgl_selesai',@$tgl_selesai,'20','','[Tgl Selesai Kontrak]')?></td>
        <td width="15%">Unit Kerja Terakhir</td>
        <td  width="35%"><?=$this->simrs->dep_treeview_2($addwhere='', 'selunit_terakhir', @$unit_terakhir,'0')?></td>
    </tr>
    <tr>
        <td>Jabatan Terakhir</td>
        <td><?=$this->simrs->jobs(@$jabatan_terakhir,'seljabatan_terakhir',0)?></td>
        <td>Alasan Keluar</td>
        <td><?=text_('txtalasan_keluar',@$alasan_keluar,'100','','[Alasan Keluar]')?></td>
    </tr>
    <tr>
        <td>Rekomendasi</td>
        <td><?=text_('txtrekomendasi',@$rekomendasi,'100','','[Rekomendasi]')?></td>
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

        
  
  
    $("#myform1_kontrak").validate({
        onkeyup: false,
            submitHandler: function(form) {
                var $this = $('button#save');
                $this.button('loading');
                var formData = new FormData($('#myform1_kontrak')[0]);
                $.ajax({
                    url: '<?php echo base_url('hrdkepegawaian/kontrak_save'); ?>',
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

    $( "#txttgl_sk,#txttgl_selesai" ).datepicker({
            changeMonth: true,
            changeYear: true,
            yearRange: "-56:+1",
            dateFormat: "dd-mm-yy",
            timeFormat: "HH:mm"
    });
    $(".select2, .select2-size-sm").select2({
          width: '90%'
        }).on('change', function() {
          $(this).valid();
    });

});
</script>