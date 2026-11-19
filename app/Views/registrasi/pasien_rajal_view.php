<?php
use App\Models\Mapp;
use App\Libraries\Lsimrs;
$this->request = \Config\Services::request();
$this->mapp = new Mapp();
$this->simrs = new Lsimrs();
?>
<?= $this->extend('tpl/main') ?>
<?= $this->section('content') ?>
<section class="content">
  <div class="card card-outline card-info">
    <div class="card-header">
      <h3 class="card-title">Data</h3>

      <?=card_element()?>
    </div>
    <div class="card-body">
  
      <form role="form" name="myform1" id="myform1" method="post">
      <div class="row match-height pb-2">
        <div class="col-lg-3 col-md-3"><?=text_('txtnorm', '', '10', '','[NO RM]')?></div>
        <div class="col-lg-3 col-md-3"><?=text_('txtnama', '', '100', '','[Nama Pasien]')?></div>
        <div class="col-lg-3 col-md-3"><?=text_date('txttgl_daftar1',date('d-m-Y'),'20','','[Tgl Daftar 1]')?></div>
        <div class="col-lg-3 col-md-3"><?=text_date('txttgl_daftar2',date('d-m-Y'),'20','','[Tgl Daftar 2]')?></div>
      </div>  
      <div class="row match-height pb-2">
        <div class="col-lg-3 col-md-3"><?php echo $this->simrs->poliklinik(); ?></div>
        <div class="col-lg-3 col-md-3"><?php echo $this->simrs->penjamin(); ?></div>
        <div class="col-lg-4 col-md-4"><?=btn_filter_small()?></div>
        <div class="col-lg-2 col-md-2">
					<?=btn_custom_small('btnreload','Reload Data','btn-success','<i class="fas fa-sync-alt"></i>')?>
				</div>
      </div>  
    </form>
    <p>&nbsp;</p> 
      <table id="listdata" class="table table-bordered table-striped table-hover table-responsive" cellspacing="0" width="100%" align="center">
        <thead class="bg-gradient-lightblue">
          <tr>
            <th width="3%">NO </th>
            <th width="6%">Proses</th>        
            <th width="7%">Tgl Daftar</th>
            <th width="7%">NO RM</th>
            <th width="19%">Nama Pasien</th>
            <th width="5%">Tgl Lahir</th>
            <th width="5%">B/L</th>
            <th width="10%">Klinik</th>
            <th width="8%">Masuk</th>
            <th width="7%">Keluar</th>
            <th width="15%">Status Keluar</th>
            <th width="15%">Cara Bayar</th>
            <th width="15%">Petugas</th>
          </tr>
        </thead> 
       <tbody> </tbody>
        <tfoot class="bg-gradient-lightblue">
          <tr>
            <th width="3%">NO </th>
            <th width="6%">Proses</th>                  
            <th width="7%">Tgl Daftar</th>
            <th width="7%">NO RM</th>
            <th width="19%">Nama Pasien</th>
            <th width="5%">Tgl Lahir</th>
            <th width="5%">B/L</th>
            <th width="10%">Klinik</th>
            <th width="8%">Masuk</th>
            <th width="7%">Keluar</th>
            <th width="15%">Status Keluar</th>
            <th width="15%">Cara Bayar</th>
            <th width="15%">Petugas</th>
          </tr>
        </tfoot>           
      </table>                                               
      <p>&nbsp;</p>
    </div>
  </div>
</section>

<!-- Modal Pra Admisi -->
<div class="modal fade" id="modalPraAdmisi" tabindex="-1" role="dialog" aria-labelledby="modalPraAdmisiLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">
      <div class="modal-header bg-info">
        <h5 class="modal-title" id="modalPraAdmisiLabel">Form Pra Admisi - General Consent</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <form id="formPraAdmisi">
          <input type="hidden" id="praadmisi_idxpasien" name="idxpasien">
          <input type="hidden" id="praadmisi_idxdaftar" name="idxdaftar">
          <h6 class="text-bold mb-3">4. PRIVASI - PERMINTAAN KHUSUS</h6>
          <p class="text-sm mb-2">Apabila saya memerlukan hal-hal yang menyangkut privasi saya sebagai pasien, saya menyampaikan kepada staf RS. Sebutkan nama bila ada permintaan khusus:</p>
          
          <div class="form-group row mb-2">
            <label class="col-sm-1 col-form-label col-form-label-sm">1.</label>
            <div class="col-sm-11">
              <input type="text" class="form-control form-control-sm" name="privasi_khusus_1" placeholder="Permintaan khusus 1...">
            </div>
          </div>
          
          <div class="form-group row mb-2">
            <label class="col-sm-1 col-form-label col-form-label-sm">2.</label>
            <div class="col-sm-11">
              <input type="text" class="form-control form-control-sm" name="privasi_khusus_2" placeholder="Permintaan khusus 2...">
            </div>
          </div>
          
          <div class="form-group row mb-3">
            <label class="col-sm-1 col-form-label col-form-label-sm">3.</label>
            <div class="col-sm-11">
              <input type="text" class="form-control form-control-sm" name="privasi_khusus_3" placeholder="Permintaan khusus 3...">
            </div>
          </div>
          
          <hr>
          <h6 class="text-bold mb-3">8. PERSETUJUAN PELEPASAN INFORMASI</h6>
          <p class="text-sm mb-2">Memberi persetujuan kepada pihak RS Khusus Bedah Hasta Husada untuk memberikan informasi dalam rekam medis pasien kepada:</p>
          
          <div class="form-group row mb-2">
            <label class="col-sm-1 col-form-label col-form-label-sm">1.</label>
            <div class="col-sm-5">
              <input type="text" class="form-control form-control-sm" name="pelepasan_info_nama_1" placeholder="Nama...">
            </div>
            <label class="col-sm-2 col-form-label col-form-label-sm">Hubungan keluarga:</label>
            <div class="col-sm-4">
              <input type="text" class="form-control form-control-sm" name="pelepasan_info_hubungan_1" placeholder="Hubungan...">
            </div>
          </div>
          
          <div class="form-group row mb-3">
            <label class="col-sm-1 col-form-label col-form-label-sm">2.</label>
            <div class="col-sm-5">
              <input type="text" class="form-control form-control-sm" name="pelepasan_info_nama_2" placeholder="Nama...">
            </div>
            <label class="col-sm-2 col-form-label col-form-label-sm">Hubungan keluarga:</label>
            <div class="col-sm-4">
              <input type="text" class="form-control form-control-sm" name="pelepasan_info_hubungan_2" placeholder="Hubungan...">
            </div>
          </div>
          <hr>
          <h6 class="text-bold mb-3">NILAI DAN KEYAKINAN</h6>
          
          <div class="form-check mb-2">
            <input class="form-check-input" type="checkbox" id="tidak_pulang_sabtu" name="tidak_pulang_sabtu" value="1">
            <label class="form-check-label" for="tidak_pulang_sabtu">
              Pasien tidak mau pulang hari Sabtu, atau hari tertentu
            </label>
          </div>
          
          <div class="form-check mb-2">
            <input class="form-check-input" type="checkbox" id="vegetarian" name="vegetarian" value="1">
            <label class="form-check-label" for="vegetarian">
              Pasien vegetarian
            </label>
          </div>
          
          <div class="form-check mb-2">
            <input class="form-check-input" type="checkbox" id="tolak_transfusi" name="tolak_transfusi" value="1">
            <label class="form-check-label" for="tolak_transfusi">
              Pasien menolak dilakukan transfusi darah
            </label>
          </div>
          
          <div class="form-check mb-2">
            <input class="form-check-input" type="checkbox" id="tolak_obat_babi" name="tolak_obat_babi" value="1">
            <label class="form-check-label" for="tolak_obat_babi">
              Pasien menolak obat dengan kecurigaan mengandung unsur babi
            </label>
          </div>
          
          <div class="form-check mb-2">
            <input class="form-check-input" type="checkbox" id="tolak_imunisasi_bayi" name="tolak_imunisasi_bayi" value="1">
            <label class="form-check-label" for="tolak_imunisasi_bayi">
              Kepada bayi baru lahir tidak dilakukan imunisasi
            </label>
          </div>
          
          <div class="form-check mb-2">
            <input class="form-check-input" type="checkbox" id="tolak_asuhan_laki" name="tolak_asuhan_laki" value="1">
            <label class="form-check-label" for="tolak_asuhan_laki">
              Pasien menolak dilakukan asuhan oleh laki-laki
            </label>
          </div>
          
          <div class="form-check mb-2">
            <input class="form-check-input" type="checkbox" id="tolak_asuhan_perempuan" name="tolak_asuhan_perempuan" value="1">
            <label class="form-check-label" for="tolak_asuhan_perempuan">
              Pasien menolak dilakukan asuhan oleh perempuan
            </label>
          </div>
          
          <div class="form-group row mb-2">
            <label class="col-sm-5 col-form-label col-form-label-sm">Pasien menolak dilakukan tindakan pada hari tertentu</label>
            <div class="col-sm-7">
              <input type="text" class="form-control form-control-sm" id="tolak_tindakan_hari" name="tolak_tindakan_hari" placeholder="Sebutkan hari...">
            </div>
          </div>
          
          <div class="form-group row mb-2">
            <label class="col-sm-5 col-form-label col-form-label-sm">Pasien menolak dirawat dalam kamar dengan angka</label>
            <div class="col-sm-7">
              <input type="number" min="1" max="20" class="form-control form-control-sm" id="tolak_kamar_angka" name="tolak_kamar_angka" placeholder="Sebutkan angka...">
            </div>
          </div>
          
          <div class="form-group row mb-2">
            <label class="col-sm-5 col-form-label col-form-label-sm">Ibu pasca melahirkan menolak untuk</label>
            <div class="col-sm-7">
              <input type="text" class="form-control form-control-sm" id="ibu_pasca_lahir_tolak" name="ibu_pasca_lahir_tolak" placeholder="Sebutkan...">
            </div>
          </div>
          
          <div class="form-group row mb-3">
            <label class="col-sm-5 col-form-label col-form-label-sm">Lain-lain (Nilai & Keyakinan)</label>
            <div class="col-sm-7">
              <textarea class="form-control form-control-sm" id="lain_nilai_keyakinan" name="lain_nilai_keyakinan" rows="2" placeholder="Sebutkan..."></textarea>
            </div>
          </div>
          
          <hr>
          <h6 class="text-bold mb-3">PERMINTAAN PRIVASI</h6>
          
          <div class="form-check mb-2">
            <input class="form-check-input" type="checkbox" id="tidak_diketahui_keberadaan" name="tidak_diketahui_keberadaan" value="1">
            <label class="form-check-label" for="tidak_diketahui_keberadaan">
              Pasien tidak mau diketahui keberadaannya di rumah sakit
            </label>
          </div>
          
          <div class="form-check mb-2">
            <input class="form-check-input" type="checkbox" id="tidak_dikunjungi" name="tidak_dikunjungi" value="1">
            <label class="form-check-label" for="tidak_dikunjungi">
              Pasien tidak mau dikunjungi
            </label>
          </div>
          
          <div class="form-check mb-2">
            <input class="form-check-input" type="checkbox" id="tidak_terima_telp" name="tidak_terima_telp" value="1">
            <label class="form-check-label" for="tidak_terima_telp">
              Pasien tidak mau menerima telepon dari jaringan rumah sakit
            </label>
          </div>
          
          <div class="form-check mb-2">
            <input class="form-check-input" type="checkbox" id="tidak_ijin_penjelasan" name="tidak_ijin_penjelasan" value="1">
            <label class="form-check-label" for="tidak_ijin_penjelasan">
              Pasien tidak mengijinkan penjelasan kondisi kesehatannya kepada keluarga/orang lain tanpa ijin
            </label>
          </div>
          
          <div class="form-check mb-3">
            <input class="form-check-input" type="checkbox" id="ada_ijin_penjelasan" name="ada_ijin_penjelasan" value="1">
            <label class="form-check-label" for="ada_ijin_penjelasan">
              Pasien hanya mengijinkan penjelasan kondisi kesehatannya kepada:
            </label>
          </div>
          
          <div id="div_ijin_penjelasan" style="display:none;">
            <div id="container_ijin_penjelasan">
              <div class="form-group row mb-2 ijin-item" data-index="1">
                <label class="col-sm-1 col-form-label col-form-label-sm">1. Nama</label>
                <div class="col-sm-5">
                  <input type="text" class="form-control form-control-sm" name="ijin_penjelasan_nama[]" placeholder="Nama...">
                </div>
                <label class="col-sm-1 col-form-label col-form-label-sm text-center">Hub.</label>
                <div class="col-sm-4">
                  <input type="text" class="form-control form-control-sm" name="ijin_penjelasan_hubungan[]" placeholder="Hubungan...">
                </div>
                <div class="col-sm-1"></div>
              </div>
            </div>
            <button type="button" class="btn btn-sm btn-success" id="btnTambahIjin" style="display:inline-block;">
              <i class="fas fa-plus"></i> Tambah
            </button>
          </div>
          
          <div class="form-group row mb-2">
            <label class="col-sm-5 col-form-label col-form-label-sm">Lain-lain (Privasi)</label>
            <div class="col-sm-7">
              <textarea class="form-control form-control-sm" id="lain_privasi" name="lain_privasi" rows="2" placeholder="Sebutkan..."></textarea>
            </div>
          </div>  
        </form>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
        <button type="button" class="btn btn-primary" id="btnSimpanPraAdmisi">Simpan</button>
      </div>
    </div>
  </div>
</div>

<?= $this->endSection() ?>
<?= $this->section('add_script') ?>
<script src="<?=PLUGIN_URL?>jquery-ui/daterangepicker.min.js"></script>
<script>
 $(document).ready(function() {
  $( "#txttgl_daftar1" ).datepicker({
changeMonth: true,
changeYear: true,
dateFormat: "dd-mm-yy", 
yearRange: "-1:+0",
defaultDate: "+1w",
changeMonth: true,
numberOfMonths: 1,
onClose: function( selectedDate ) {
$( "#txttgl_daftar2" ).datepicker( "option", "minDate", selectedDate );
}
});
$( "#txttgl_daftar2" ).datepicker({
changeMonth: true,
changeYear: true,
dateFormat: "dd-mm-yy", 
yearRange: "-1:+0",
defaultDate: "+1w",
changeMonth: true,
numberOfMonths: 1,
onClose: function( selectedDate ) {
$( "#txttgl_daftar1" ).datepicker( "option", "maxDate", selectedDate );
}
});
  
    var otable = $("#listdata").DataTable({
              dom: '<"container-fluid"<"row"<"col"l><"col"B><"col"f>>>rt<"container-fluid"<"row"<"col"i><"col"p>>>',
              "processing": true,
              "serverSide": true,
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
                text : 'ColVis',
                className: 'btn btn-xs btn-primary'
              }
              ],
              "ajax": {
                  "url": "<?=base_url('registrasi/pasien_rajal_getdata')?>",
                  "type": "POST",
                  "data": function ( data ) {
                      data.norm= $('#txtnorm').val();
                      data.namapx = $('#txtnama').val();
                      data.tglmrs1= $('#txttgl_daftar1').val();
                      data.tglmrs2= $('#txttgl_daftar2').val();
                      data.klinik = $('select#selklinik').val();
                      data.penjamin = $('select#selpenjamin').val();
                     
                      //console.log(data.norm);
                  },
                  "dataType": "json"
              },
              "order": [[2, "desc"]],
              "lengthMenu": [[15, 30, 50, -1], [15, 30, 50, "All"]],
              "columnDefs": [
              {
                  "targets": [0],
                  "searchable": false,
                  "orderable": false,
                  "visible": true
              },  {
                  "targets": [1],
                  "searchable": false,
                  "orderable": false,
                  "visible": true
              }],
              "initComplete": function(){ 
                 $("#listdata").show(); 
              }
          });
      otable.buttons().container()
        .appendTo( '#listdata_wrapper .col-sm-6:eq(0)' );
      $('#btn-filter,#btnreload').on('click',function(){ 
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

    $('#listdata tbody').on('click', 'a#batal_daftar', function () {
	 if(confirm('Apakah Mau Membatalkan Pasien ini?')){
		var idx	= $(this).attr('idx');
		
		$.post('<?=base_url()?>registrasi/batal_daftar',{idx:idx},function(data){
			window.location="<?=base_url()?>registrasi/datapasienrawatjalan";
		});
	 } 
	});

	// Handle click Isi Form Pra Admisi - tampilkan modal
	$('#listdata tbody').on('click', 'a.isi-form-praadmisi', function (e) {
		e.preventDefault();
		var idp = $(this).data('idp');
		var idx = $(this).data('idx');
		
		// Set hidden fields
		$('#praadmisi_idxpasien').val(idp);
		$('#praadmisi_idxdaftar').val(idx);
		
		// Reset form
		$('#formPraAdmisi')[0].reset();
		$('#div_ijin_penjelasan').hide();
		
		// Tampilkan modal
		$('#modalPraAdmisi').modal('show');
	});

	// Handle jika user ingin edit data yang sudah ada
	$('#modalPraAdmisi').on('show.bs.modal', function (e) {
		var idp = $('#praadmisi_idxpasien').val();
		var idx = $('#praadmisi_idxdaftar').val();
		
		if(idp && idx) {
			// Load data jika sudah pernah diisi
			$.get('<?=base_url()?>registrasi/get_pra_admisi', {idp: idp, idx: idx}, function(response){
				if(response.status == 'success' && response.data) {
					var data = response.data;
					// Populate checkbox fields
					if(data.TIDAK_PULANG_SABTU == 1) $('#tidak_pulang_sabtu').prop('checked', true);
					if(data.VEGETARIAN == 1) $('#vegetarian').prop('checked', true);
					if(data.TOLAK_TRANSFUSI == 1) $('#tolak_transfusi').prop('checked', true);
					if(data.TOLAK_OBAT_BABI == 1) $('#tolak_obat_babi').prop('checked', true);
					if(data.TOLAK_IMUNISASI_BAYI == 1) $('#tolak_imunisasi_bayi').prop('checked', true);
					if(data.TOLAK_ASUHAN_LAKI == 1) $('#tolak_asuhan_laki').prop('checked', true);
					if(data.TOLAK_ASUHAN_PEREMPUAN == 1) $('#tolak_asuhan_perempuan').prop('checked', true);
					
					// Populate text fields
					if(data.TOLAK_TINDAKAN_HARI) $('#tolak_tindakan_hari').val(data.TOLAK_TINDAKAN_HARI);
					if(data.TOLAK_KAMAR_ANGKA) $('#tolak_kamar_angka').val(data.TOLAK_KAMAR_ANGKA);
					if(data.IBU_PASCA_LAHIR_TOLAK) $('#ibu_pasca_lahir_tolak').val(data.IBU_PASCA_LAHIR_TOLAK);
					if(data.LAIN_NILAI_KEYAKINAN) $('#lain_nilai_keyakinan').val(data.LAIN_NILAI_KEYAKINAN);
					
					// Populate privacy section
					if(data.TIDAK_DIKETAHUI_KEBERADAAN == 1) $('#tidak_diketahui_keberadaan').prop('checked', true);
					if(data.TIDAK_DIKUNJUNGI == 1) $('#tidak_dikunjungi').prop('checked', true);
					if(data.TIDAK_TERIMA_TELP == 1) $('#tidak_terima_telp').prop('checked', true);
					if(data.TIDAK_IJIN_PENJELASAN == 1) $('#tidak_ijin_penjelasan').prop('checked', true);
					
					if(data.LAIN_PRIVASI) $('#lain_privasi').val(data.LAIN_PRIVASI);
					
					// Populate privasi khusus
					if(data.PRIVASI_KHUSUS_1) $('input[name="privasi_khusus_1"]').val(data.PRIVASI_KHUSUS_1);
					if(data.PRIVASI_KHUSUS_2) $('input[name="privasi_khusus_2"]').val(data.PRIVASI_KHUSUS_2);
					if(data.PRIVASI_KHUSUS_3) $('input[name="privasi_khusus_3"]').val(data.PRIVASI_KHUSUS_3);
					
					// Populate pelepasan info keluarga
					if(data.PELEPASAN_INFO_NAMA_1) $('input[name="pelepasan_info_nama_1"]').val(data.PELEPASAN_INFO_NAMA_1);
					if(data.PELEPASAN_INFO_HUBUNGAN_1) $('input[name="pelepasan_info_hubungan_1"]').val(data.PELEPASAN_INFO_HUBUNGAN_1);
					if(data.PELEPASAN_INFO_NAMA_2) $('input[name="pelepasan_info_nama_2"]').val(data.PELEPASAN_INFO_NAMA_2);
					if(data.PELEPASAN_INFO_HUBUNGAN_2) $('input[name="pelepasan_info_hubungan_2"]').val(data.PELEPASAN_INFO_HUBUNGAN_2);
					
					// Load ijin penjelasan from JSON
					if(data.IJIN_PENJELASAN_JSON) {
						try {
							var ijinList = JSON.parse(data.IJIN_PENJELASAN_JSON);
							if(ijinList && ijinList.length > 0) {
								$('#ada_ijin_penjelasan').prop('checked', true);
								$('#div_ijin_penjelasan').show();
								
								// Clear existing items
								$('#container_ijin_penjelasan').empty();
								ijinCounter = 0;
								
								// Populate each item
								ijinList.forEach(function(item, index) {
									ijinCounter++;
									var deleteBtn = ijinCounter > 1 ? '<button type="button" class="btn btn-sm btn-danger btn-hapus-ijin"><i class="fas fa-trash"></i></button>' : '';
									var newItem = `
										<div class="form-group row mb-2 ijin-item" data-index="${ijinCounter}">
											<label class="col-sm-1 col-form-label col-form-label-sm">${ijinCounter}. Nama</label>
											<div class="col-sm-5">
												<input type="text" class="form-control form-control-sm" name="ijin_penjelasan_nama[]" placeholder="Nama..." value="${item.nama || ''}">
											</div>
											<label class="col-sm-1 col-form-label col-form-label-sm text-center">Hub.</label>
											<div class="col-sm-4">
												<input type="text" class="form-control form-control-sm" name="ijin_penjelasan_hubungan[]" placeholder="Hubungan..." value="${item.hubungan || ''}">
											</div>
											<div class="col-sm-1">${deleteBtn}</div>
										</div>
									`;
									$('#container_ijin_penjelasan').append(newItem);
								});
								
								// Show/hide tambah button
								if(ijinCounter >= 3) {
									$('#btnTambahIjin').hide();
								} else {
									$('#btnTambahIjin').show();
								}
							}
						} catch(e) {
							console.error('Error parsing IJIN_PENJELASAN_JSON:', e);
						}
					}
					
					if(data.LAIN_PRIVASI) $('#lain_privasi').val(data.LAIN_PRIVASI);
				}
			}, 'json');
		}
	});

	// Toggle div ijin penjelasan
	$('#ada_ijin_penjelasan').on('change', function(){
		if($(this).is(':checked')) {
			$('#div_ijin_penjelasan').slideDown();
		} else {
			$('#div_ijin_penjelasan').slideUp();
			// Reset ke 1 item
			$('.ijin-item').not(':first').remove();
			$('#btnTambahIjin').show();
		}
	});

	// Tambah input ijin penjelasan (max 3)
	var ijinCounter = 1;
	$('#btnTambahIjin').on('click', function(){
		if(ijinCounter < 3) {
			ijinCounter++;
			var newItem = `
				<div class="form-group row mb-2 ijin-item" data-index="${ijinCounter}">
					<label class="col-sm-1 col-form-label col-form-label-sm">${ijinCounter}. Nama</label>
					<div class="col-sm-5">
						<input type="text" class="form-control form-control-sm" name="ijin_penjelasan_nama[]" placeholder="Nama...">
					</div>
					<label class="col-sm-1 col-form-label col-form-label-sm text-center">Hub.</label>
					<div class="col-sm-4">
						<input type="text" class="form-control form-control-sm" name="ijin_penjelasan_hubungan[]" placeholder="Hubungan...">
					</div>
					<div class="col-sm-1">
						<button type="button" class="btn btn-sm btn-danger btn-hapus-ijin"><i class="fas fa-trash"></i></button>
					</div>
				</div>
			`;
			$('#container_ijin_penjelasan').append(newItem);
			
			if(ijinCounter >= 3) {
				$('#btnTambahIjin').hide();
			}
		}
	});

	// Hapus input ijin penjelasan
	$(document).on('click', '.btn-hapus-ijin', function(){
		$(this).closest('.ijin-item').remove();
		ijinCounter--;
		$('#btnTambahIjin').show();
		
		// Re-index nomor urut
		$('.ijin-item').each(function(index){
			$(this).attr('data-index', index + 1);
			$(this).find('label:first').text((index + 1) + '. Nama');
		});
	});

	// Handle simpan & cetak
	$('#btnSimpanPraAdmisi').on('click', function(){
		var formData = $('#formPraAdmisi').serialize();
		
		$.ajax({
			url: '<?=base_url()?>registrasi/save_pra_admisi',
			type: 'POST',
			data: formData,
			dataType: 'json',
			success: function(response){
				if(response.status == 'success') {
					$('#modalPraAdmisi').modal('hide');
					// Reload datatable untuk update button visibility
					otable.ajax.reload(null, false);
					alert('Data berhasil disimpan');
				} else {
					alert('Gagal menyimpan data: ' + response.message);
				}
			},
			error: function(){
				alert('Terjadi kesalahan saat menyimpan data');
			}
		});
	});
      
}); /* e: doc ready */     
</script>
<?= $this->endSection() ?>