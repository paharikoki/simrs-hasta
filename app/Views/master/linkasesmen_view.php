<?= $this->extend('tpl/main') ?>
<?= $this->section('content') ?>
<?php
use App\Models\Mapp;
$this->mapp = new Mapp();
$this->request = \Config\Services::request();
$this->db = db_connect();
echo $this->include('master/forms/flinkasesmen');
?>
<section class="content">
  <div class="card card-outline card-info">
    <div class="card-header">
      <h3 class="card-title">Data</h3>
      <?=card_element()?>
    </div>
    <div class="card-body">
        <?php
        $qla = $this->db->query("SELECT 
        a.*,b.LAYANAN,
        CASE 
            WHEN a.JENIS_LAYANAN = 3 OR  a.JENIS_LAYANAN =2 THEN
                (SELECT x.NAMA 
                 FROM m_poly x 
                 JOIN m_link_asesmen x1 ON x.ID = x1.IDKAMAR 
                 WHERE x1.ID = a.ID)
            ELSE
                (SELECT y.NAMA 
                 FROM m_ruang y 
                 JOIN m_link_asesmen y1 ON y.ID = y1.IDKAMAR 
                 WHERE y1.ID = a.ID)
        END AS   nama_kamar_new
    FROM 
        m_link_asesmen a 
    left join jenis_layanan b on a.JENIS_LAYANAN=b.ID 		
    WHERE 
        a.STATUSID = 1 
    ORDER BY 
        nama_kamar_new ASC"); 
    
        ?>
        <table id="data" class="table table-bordered table-striped table-hover" width="100%">
            <thead class="bg-gradient-lightblue">
            <tr>
                <th width="5%">No</th>
                <th>Nama Kamar</th>
                <th>ID Kamar</th>
                <th>Jenis</th>
                <th>As Medis</th>
                <th>Print Medis Baru</th>
                <th>Print Medis Lama</th>
                <th>As Perawat</th>
                <th>Print Perawat Baru</th>
                <th>Print Perawat Lama</th>
                <th width="15%">Action</th>
            </tr>
            </thead>
            <tbody>
             <?php
             $no=1;
             foreach ($qla->getResultArray() as $rla) {
                $btn_act = '
				<a href="?mod=edit&id=' . enc_dec(1, $rla['ID']) . '" id="btnedit" class="btn btn-info btn-xs"><i class="fa fa-edit"></i></a> 
				 <a href="#" id="btndel" kode="' . enc_dec(1, $rla['ID']) . '" class="btn btn-danger btn-xs"><i class="fa fa-times"></i></a> ';
               echo '<tr>
                    <th width="5%">'.$no.'</th>
                    <td>'.$rla['nama_kamar_new'].'</td>
                    <td>'.$rla['IDKAMAR'].'</td>
                    <td>'.$rla['LAYANAN'].'</td>
                    <td>'.$rla['LINK_AS_DOKTER'].'</td>
                    <td>'.$rla['PRINT_AS_MEDIS_BARU'].'</td>
                    <td>'.$rla['PRINT_AS_MEDIS_BARU'].'</td>
                    <td>'.$rla['LINK_AS_PERAWAT'].'</td>
                    <td>'.$rla['PRINT_AS_PERAWAT_BARU'].'</td>
                    <td>'.$rla['PRINT_AS_PERAWAT_LAMA'].'</td>
                    <td width="15%">'.$btn_act.'</td>
                </tr>';
                $no++;
             }
             ?>

            </tbody>
            <tfoot class="bg-gradient-lightblue"> 
            <tr>
                <th width="5%">No</th>
                <th>Nama Kamar</th>
                <th>ID Kamar</th>
                <th>Jenis</th>
                <th>As Medis</th>
                <th>Print Medis Baru</th>
                <th>Print Medis Lama</th>
                <th>As Perawat</th>
                <th>Print Perawat Baru</th>
                <th>Print Perawat Lama</th>
                <th width="15%">Action</th>
            </tr>
            </tfoot>
        </table>
            </div>
  </div>
</section>
<?= $this->endSection() ?>
<?= $this->section('add_script') ?>
<script type="text/javascript">
$(document).ready( function () {
   <?=$add_js?>
   var otable = $("#data").DataTable({

dom: '<"container-fluid"<"row"<"col"l><"col"B><"col"f>>>rt<"container-fluid"<"row"<"col"i><"col"p>>>',
"processing": false,
"serverSide": false,
"responsive": true,
"autoWidth": false,
orderCellsTop: "true",
fixedHeader: "true",
select: "true",
buttons: [
{
    extend: 'collection',
    text: 'Export',
    className: 'btn-primary btn-xs',
    buttons: ['copyHtml5', 'excelHtml5', 'csvHtml5', 'pdfHtml5']
},
{
    text: 'Select all',
    className: 'btn btn-xs',
    action: function() {
        otable.rows().select();
    }
},
{
    text: 'Select none',
    className: 'btn btn-xs btn-default',
    action: function() {
        otable.rows().deselect();
    }
},
{
    extend: 'colvis',
    text: 'ColVis',
    className: 'btn btn-xs btn-primary'
}
],
"order": [[1, "asc"]],
"lengthMenu": [[15, 30, 50, -1], [15, 30, 50, "All"]],
"columnDefs": [
{
    "targets": [0],
    "searchable": false,
    "orderable": false,
    "visible": true
}, {
    "targets": [1],
    "searchable": true,
    "orderable": true,
    "visible": true
}, {
    "targets": [2],
    "searchable": false,
    "orderable": false,
    "visible": true
}],
});
var searchWait = 0;
var searchWaitInterval;
$('.dataTables_filter input')
.unbind()
.bind('input', function(e) {
var item = $(this);
searchWait = 0;
if (!searchWaitInterval)
    searchWaitInterval = setInterval(function() {
        if (searchWait >= 3) {
            clearInterval(searchWaitInterval);
            searchWaitInterval = '';
            searchTerm = $(item).val();
            otable.search(searchTerm).draw();
            searchWait = 0;
        }
        searchWait++;
    }, 200);

});
$('#data tbody').on('click', '#btndel', function() {
if (confirm('Apakah anda ingin menghapus data ini?')) {
    var data = otable.rows($(this).closest('tr')[0]);
    var kode = $(this).attr('kode');
    $.post('<?=base_url()?>master/linkasesmen_del', {
        kode: kode
    }, function(data) {
        otable.draw();
    });
}
});
$('#myform1').validate({
onkeyup: false,
submitHandler: function(form) {
    var $this = $('button#save');
    $this.button('loading');
    $.ajax({
        url: '<?=base_url()?>master/linkasesmen_save',
        type: 'POST',
        data: $('form').serialize(),
        success: function(response) {
            var res = response;

            /*$('#hasilsimpan').html(res).fadeIn();
                            $('#hasilsimpan').html(res).fadeOut(4000);*/
            toastr.success('Simpan Data Sukses');
            $this.button('reset');
            if ($('#txtID').val() == '') {
                $('input[type="text"],textarea').val('');
            }

            window.location.reload();
        },
        error: function() {
            //alert('Gagal Simpan Data'); 
            toastr.error('Gagal Simpan Data');
        },

    })
    return false;
},
errorElement: 'span',
errorPlacement: function(error, element) {
    error.addClass('invalid-feedback');
    element.closest('.form-group').append(error);

},
highlight: function(element, errorClass, validClass) {
    $(element).addClass('is-invalid');

},
unhighlight: function(element, errorClass, validClass) {
    $(element).removeClass('is-invalid');

}
});

$('select#seljenis_layanan').on('change', function() {
    var jenis_layanan = $(this).val();
    if (jenis_layanan==4) {
        var url= 'ajaxload/getkamar';
    } else if (jenis_layanan==3 || jenis_layanan==2){
        var url= 'ajaxload/getpoly';
    }  else {
        $('#selkamar').html('');
    }
    var posting = $.post('<?=base_url()?>'+url,{load_kamar:true});
        posting.done(function(data){
          $('#selkamar').html(data);
       
        });
})


}); /* e: doc ready */
</script>
<?= $this->endSection() ?>