
<?php
use App\Models\Mapp;
$this->mapp = new Mapp();
$this->request = \Config\Services::request();
?>

<table id="listdata" class="table table-bordered table-striped table-hover" width="100%">
  <thead>
    <tr class="bg-gradient-lightblue">
      <th width="8%">No</th>
      <th>Kode Faskes</th>
      <th>Nama Faskes</th>
      <th>Alamat</th>
      <th>Kota</th>
      <th>Telp / Fax</th>
      <th>Jenis Faskes</th>
      <th>Tipe Faskes</th>
      <th>Asal Data</th>
   
    </tr>
  </thead>
  <tbody></tbody>
  <tfoot class="bg-gradient-lightblue"> 
    <tr>
      <th width="8%">No</th>
      <th>Kode Faskes</th>
      <th>Nama Faskes</th>
      <th>Alamat</th>
      <th>Kota</th>
      <th>Telp / Fax</th>
      <th>Jenis Faskes</th>
      <th>Tipe Faskes</th>
      <th>Asal Data</th>
     
    </tr>
  </tfoot>
</table>
         


<script type="text/javascript">
$(document).ready( function () {

   var otable = $("#listdata").DataTable({
      dom: '<"container-fluid"<"row"<"col"l><"col"B><"col"f>>>rt<"container-fluid"<"row"<"col"i><"col"p>>>',
			"processing": true,
			"serverSide": true,
			"responsive": true,  
			"autoWidth": false,
		
            buttons: [
				{
					extend: 'collection',
					text: 'Export',
					className: 'btn-primary btn-xs',
					buttons: ['copyHtml5', 'excelHtml5', 'csvHtml5', 'pdfHtml5']
				}
			],
      	"ajax": {
			   url: '<?=base_url()?>registrasi/ppk_rujukan_getdata',
				"type": "POST",
				"dataType": "json"
			},
            "order": [
                [2, "asc"]
            ],
            "lengthMenu": [
                [15, 30, 50, -1],[15, 30, 50, "All"]
            ],
            "columnDefs": [{
                    "targets": [0],
                    "searchable": false,
                    "orderable": true,
                    "visible": true
                },
                {
                    "targets": [1, 2, 3, 4, 5, 6, 7,8],
                    "searchable": true,
                    "orderable": true,
                    "visible": true
                }
            ],
                "initComplete": function(){ 
                    $("#listdata").show(); 
                }
          });
      otable.buttons().container()
        .appendTo( '#listdata_wrapper .col-sm-6:eq(0)' );
      $('#btn-filter').click(function(){ 
         otable.draw();
      });
      
    var searchWait = 0;
    var searchWaitInterval;
    $('.dataTables_filter input')
    .unbind() // leave empty here
    .bind('input', function(e){ //leave input
        var item = $(this);
        searchWait = 0;
        if(!searchWaitInterval) searchWaitInterval = setInterval(function(){
            if(searchWait >= 3){
                clearInterval(searchWaitInterval);
                searchWaitInterval = '';
                searchTerm = $(item).val();
                otable.search(searchTerm).draw(); // change to new api
                searchWait = 0;
            }
            searchWait++;
        },200);

    });

    $('#listdata').on('click', '#btn_pilih', function(e) {
        e.preventDefault();
        var kode_ppk = $(this).data('kdppk');   
        var nama_ppk = $(this).data('namappk');

        $('input#txtkode_ppk').val(kode_ppk);
        $('input#txtnama_ppk_perujuk').val(nama_ppk);
        $('#myModal').modal('hide');
    });

}); /* e: doc ready */
</script>
