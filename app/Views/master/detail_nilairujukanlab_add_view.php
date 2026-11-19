<?php
use App\Models\Mapp;
$this->mapp = new Mapp();
$this->request = \Config\Services::request();
$this->db = db_connect();
if ($this->request->getGet('mod') === 'edit' && $this->request->getGet('id')) {
    $judul = '<i class="fa fa-edit"></i> Edit';
  
    $id = trim($this->request->getGet('id'));
    $q = $this->db->query("select * from m_lab_nilairujukan_detail where ID='".$id."' and STATUSID=1 limit 1");
    if (count($q->getResult()) > 0) {
      $row = $q->getResultArray();
      $id = $row[0]['ID'];
      $idnilai_rujukan = $row[0]['IDNILAI_RUJUKAN'];
      $jenis_kelamin = $row[0]['JENIS_KELAMIN'];
      $umur_bawah = $row[0]['UMUR_BAWAH'];
      $umur_atas = $row[0]['UMUR_ATAS'];
      $umur_satuan = $row[0]['UMUR_SATUAN'];
      $nilai_bawah = $row[0]['NILAI_BAWAH'];
      $nilai_atas = $row[0]['NILAI_ATAS']; 
      $nilai_kritis_atas = $row[0]['NILAI_KRITIS_ATAS'];
      $nilai_kritis_bawah = $row[0]['NILAI_KRITIS_BAWAH'];
       
    }
} else {
    $judul = '<i class="fa fa-plus"></i> Add'; 
    $idnilai_rujukan = $idrujukan;
    $jenis_kelamin = $umur_atas = $umur_bawah = $umur_satuan = $nilai_atas = $nilai_bawah = $nilai_kritis_atas = $nilai_kritis_bawah = '';
  
}
  echo $judul.' Nilai Rujukan <br>';          
 $qdt = $this->db->query("select a.NAMA_PEMERIKSAAN,a.IDKELOMPOK,a.SATUAN,b.NAMA as nama_kelompok from m_lab_nilairujukan a 
 left join m_lab_kelompok b on a.IDKELOMPOK=b.ID 
where a.ID='".$idnilai_rujukan."' and a.STATUSID=1 limit 1");
  if ($qdt->getNumRows()> 0) {
    $row = $qdt->getResultArray();
    $nama_pemeriksaan = $row[0]['NAMA_PEMERIKSAAN'].' ('.$row[0]['nama_kelompok'].'), Satuan : '.$row[0]['SATUAN'];
   echo '<p class="text-medium text-bold">Nama Pemeriksaan : '.$nama_pemeriksaan.'</p>';
  } 
?>

<form role="form" method="post" name="myform1_param" id="myform1_param">
    <?=hidden_('txtID',@$id)?>
    <?=hidden_('txtidnilai_rujukan',@$idnilai_rujukan)?>   
  
   
<div class="row match-height">
    <div class="col-2">
    <?php $array_item = sex_rujukanlab();  echo select_keyval('seljenis_kelamin',@$jenis_kelamin,$array_item,'required','Jenis Kelamin'); ?>
    </div>
    <div class="col-2">
  
    <?=text_number('txtumur_bawah',@$umur_bawah,'10','','[Batas Umur Bawah]')?>
  
    </div>
    <div class="col-2">
    <?=text_number('txtumur_atas',@$umur_atas,'10','','[Batas Umur Atas]')?>
    </div>
    <div class="col-2">
    <?php $array_item = waktu();  echo select_keyval('selumur_satuan',@$umur_satuan,$array_item,'','Satuan Umur'); ?>
    </div>
    <div class="col-2"> <?=text_('txtnilai_bawah',@$nilai_bawah,'30','','[Nilai Normal Bawah]')?>
   Misalnya : 6.5 </div>
    <div class="col-2"> <?=text_('txtnilai_atas',@$nilai_atas,'30','required','[Nilai Normal Atas]')?> 
    Gunakan . (Titik) untuk angka desimal. bisa diisi < 89 atau >= 20. </div>
  </div>
   
</div>  
<div class="row p-2"> 
    <div class="col-2"><?=text_('txtnilai_kritis_bawah',@$nilai_kritis_bawah,'20','','[Nilai Kritis Bawah]')?></div>
    <div class="col-2"><?=text_('txtnilai_kritis_atas',@$nilai_kritis_atas,'20','','[Nilai Kritis Atas]')?></div>   
</div>
<div class="row p-2"> <div class="col-2"><?=btn_submit_small()?></div></div>
</form>
<p>&nbsp;</p>
<?php echo $detail_data; ?>
<script>
$(document).ready(function() {
    $("#myform1_param").validate({
        onkeyup: false,
            submitHandler: function(form) {
                var $this = $('button#save');
                $this.button('loading');
                
                $.ajax({
                    url: '<?php echo base_url('master/detail_nilairujukanlab_save'); ?>',
                    type: 'POST',
                    data: $('form').serialize(),
                    
                    success: function(response) {
                        var res = response;
                        var options = {
                        "closeButton": true,
                        "positionClass": "toast-bottom-center",
                        };
                        
                        toastr.success('Simpan Data Sukses','Sukses',options);
                        // $this.button('reset');
                        // if ($('#txtID').val() == '') {
                        //     $('input[type="text"],textarea').val('');
                        // }
                       var id = $('#txtidnilai_rujukan').val();

                        $('#myModal .modal-body').load(
                            '<?php echo base_url('master/detail_nilairujukanlab_add/'); ?>' +id+'?lab=1',
                            function() {
                                $('#myModal').modal('show');
                            }
                        );
                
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

    // $('#myModal').on('hidden.bs.modal', function () {
    //         location.reload();
    // });

   
    $(".select2, .select2-size-sm").select2({
          width: '90%'
        }).on('change', function() {
          $(this).valid();
    });



});
</script>