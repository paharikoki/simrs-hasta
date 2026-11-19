<?php
use App\Models\Mapp;
use App\Libraries\Lsimrs;
$this->simrs = new Lsimrs();
$this->mapp = new Mapp();

$this->request = \Config\Services::request();
$this->db = db_connect();
$q = $this->mapp->qdokter($idemp);
if (count($q->getResult()) > 0) {
    $row = $q->getResultArray();
   
    $nama_lengkap = $row[0]['fullname'];  
    $idklinik = $row[0]['KDPOLY'];
    echo '<h5>Dokter : ' . $nama_lengkap . '</h5>';
} else {
    echo 'no data';
    exit();
}
?>
<form method="POST" id="myform_set" name="myform_set">
<?=hidden_('txtID', $idemp)?>
    <div class="row match-height">       
        <div class="col-md-3">
            <?=$this->simrs->poliklinik(@$idklinik, 1)?>
           
        </div>    
        <div class="col-md-3"> 
          <button type="submit" name="save_1" id="save_1" class="btn btn-primary btn-sm">Simpan</button> 
        </div>

    </div>
       
       
</form>
<script>
    $(document).ready(function() {
        $('#myform_set').on('submit', function(e) {
            e.preventDefault();
            var form = $(this);
            $.ajax({
                type: "POST",
                url: "<?=base_url('master/dokter_setklinik_save')?>",
                data: form.serialize(),
                dataType: "json",
                beforeSend: function() {
                    $('#save_1').prop('disabled', true);
                },
                success: function(response) {
                   
                    if (response.status == 'success') {
                        toastr.success(response.message);
                        setTimeout(function() {
                      
                        }, 500);
                        $('#save_1').prop('disabled', false);
                        otable.ajax.reload();
                          $('#myModal').modal('hide');
                    } else {
                        toastr.error(response.message);
                    }
                },
                error: function(xhr, status, error) {
                    hide_loading();
                    toastr.error("error: " + error);
                }
            });
        });
    });
</script>    