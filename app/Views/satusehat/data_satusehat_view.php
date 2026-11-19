<?php

use App\Libraries\Lsimrs;

$this->request = \Config\Services::request();
$this->simrs = new Lsimrs();
?>
<?= $this->extend('tpl/main') ?>
<?= $this->section('content') ?>
<link href="<?= CSS_URL ?>spinner-overlay.css" rel="stylesheet" type="text/css">
<style>
	.fs-16 {
		font-size: 16px;
	}

	.my-box {
		width: 20px;
		border: 1px solid rgba(0, 0, 0, 0.2);
		border-radius: 3px;
		padding: 4px 6px 4px 6px;
		text-align: center;
		box-shadow: 2px 2px 3px rgba(0, 0, 0, 0.1);
		font-weight: bold;
	}

	.color0 {
		background-color: #c4c4c4;
	}

	.color1 {
		background-color: #8ef2ffff;
	}

	.color2 {
		background-color: #AED6F1;
	}

	.color3 {
		background-color: #FAD7A0;
	}

	.color4 {
		background-color: #F9E79F;
	}

	.color5 {
		background-color: #CCCCFF;
	}

	.color6 {
		background-color: #B2EBF2;
	}

	.color7 {
		background-color: #40E0D0;
	}

	.color8 {
		background-color: #F5B7B1;
	}

	.color9 {
		background-color: #9FE2BF;
	}

	.color10 {
		background-color: #FFBF00;
	}

	.color11 {
		background-color: #9effa3ff;
	}

	.color12 {
		background-color: #00FFFF;
	}

	.color20 {
		background-color: #DFFF00;
	}

	.color21 {
		background-color: #b3ff00;
	}

	.color22 {
		background-color: #88ff00;
	}

	.color23 {
		background-color: #48ff00;
	}

	.color24 {
		background-color: #00ff15ff;
	}
</style>
<section class="content">
	<div class="card card-outline card-info">
		<div class="card-header">
			<h3 class="card-title">Data Satu Sehat</h3>
			<?= card_element() ?>
		</div>

		<div class="card-body">
			<div id="overlay">
				<div class="w-100 d-flex justify-content-center align-items-center">
					<div class="spinner"></div>
				</div>
			</div>
			<form role="form" name="myform1" id="myform1" method="post">
				<div class="row match-height pb-2">
					<div class="col-md-2"><?= text_('norm', '', '8', '', '[NO RM]') ?></div>
					<div class="col-md-3"><?= $this->simrs->poliklinik_2('', 0, 'selklinik', ' AND JENISPOLY NOT IN (1,6)') ?></div>
					<div class="col-md-2"><?= text_date('tgl1', date('d-m-Y'), '10', '', '[Tgl Daftar Awal]') ?></div>
					<div class="col-md-5">&emsp;
						<div class="form-check form-check-inline">
							<input class="form-check-input" type="checkbox" id="chkfail" name="chkfail" value="1">
							<label class="form-check-label" for="chkfail">Fail</label>
						</div>
						<div class="form-check form-check-inline">
							<input class="form-check-input" type="checkbox" id="chkbelum" name="chkbelum" value="1">
							<label class="form-check-label" for="chkbelum">Belum</label>
						</div>
						&emsp;
						<div class="form-check form-check-inline">
							<input class="form-check-input" type="checkbox" id="chkcomplete" name="chkcomplete" value="1">
							<label class="form-check-label" for="chkcomplete">Complete</label>
						</div>
						<div class="form-check form-check-inline">
							<input class="form-check-input" type="checkbox" id="cekulang" name="cekulang" value="1" checked>
							<label class="form-check-label" for="cekulang">Cek Ulang</label>
						</div>
					</div>
				</div>
				<div class="row match-height pb-2">
					<div class="col-md-2"><?= text_('nama', '', '100', '', '[Nama Pasien]') ?></div>
					<div class="col-md-3"><?= $this->simrs->penjamin($addwhere = '') ?></div>
					<div class="col-md-2"><?= text_date('tgl2', date('d-m-Y'), '10', '', '[Tgl Daftar Akhir]') ?></div>
					<div class="col-md-5">&emsp;
						<?= btn_filter_small() . '&emsp;' . btn_custom_small('btnreload', 'Reload Data', 'btn-success', '<i class="fas fa-sync-alt"></i>') ?>
					</div>
				</div>
			</form>
			<p>&nbsp;</p>
			<table id="listdata" class="table table-bordered table-striped table-hover table-responsive" cellspacing="0" width="100%" align="center">
				<thead class="bg-gradient-lightblue">
					<tr>
						<th width="3%">No</th>
						<th width="7%">Tanggal</th>
						<th width="5%">NoRM</th>
						<th width="15%">Nama Pasien</th>
						<th width="15%">Klinik/Dokter</th>
						<th width="8%">Cara Bayar</th>
						<th width="12%">Status Keluar</th>
						<th>SatuSehat</th>
						<th>Action</th>
					</tr>

				</thead>
				<tbody> </tbody>

			</table>
			<p>&nbsp;</p>

			<button type="button" class="btn btn-sm btn-default" onclick="getToken();">Refresh Token</button>
			<button type="button" class="btn btn-sm btn-default" onclick="getOrganization();">Organization</button>
			<button type="button" class="btn btn-sm btn-default" onclick="getLocation();">Location</button>
			&emsp; &emsp; <button type="button" class="btn btn-sm btn-warning" onclick="sendByDate();"><i class="fas fa-sync-alt"></i>&nbsp; Send by Date</button>
		</div>

	</div>
</section>
<?= $this->endSection() ?>
<?= $this->section('add_script') ?>

<script type="text/javascript">
	var BASE_URL = '<?= base_url() ?>';
	var cekulang = '&cek=1';

	function loading_start() {
		document.getElementById("overlay").style.display = "flex";
	}

	function loading_stop() {
		document.getElementById("overlay").style.display = "none";
	}

	function sendResource(url, resource) {
		if (cekulang != '') {
			window.open(url + cekulang);
		} else {
			$.ajax({
				url: url,
				type: 'GET',
				dataType: 'json',
				beforeSend: function() {
					loading_start();
				},
				success: function(response) {
					loading_stop();
					if (response.http_code == '200') {
						toastr.success(resource + ' Berhasil !');
					} else {
						toastr.error(resource + ' Gagal !');
					}
				}
			});
		}
	}

	function viewEncounter(idxdaftar, inap = 0) {
		var url = BASE_URL + "satusehat/viewEncounter?idx=" + idxdaftar;
		if (inap == 1) url += "&inap=1";
		window.open(url, 'SatuSehat', 'width=1024,height=600,menubar=0,location=0,status=0');
	};

	function postEncounter(idxdaftar) {
		var url = BASE_URL + "satusehat/postEncounter?idx=" + idxdaftar;
		window.open(url + cekulang); //, 'SatuSehat Encounter', 'width=1024,height=600,menubar=0,location=0,status=0');
		tanda(idxdaftar);
	}

	function postMedication(idxdaftar, inap = 0) {
		var url = BASE_URL + "satusehat/postMedication?idx=" + idxdaftar;
		if (inap == 1) url += "&inap=1";
		sendResource(url, 'Post Medication');
		tanda(idxdaftar);
	}

	function postDiagnosis(idxdaftar, inap = 0) {
		var url = BASE_URL + "satusehat/postDiagnosis?idx=" + idxdaftar;
		if (inap == 1) url += "&inap=1";
		sendResource(url, 'Post Diagnosis');
		tanda(idxdaftar);
	}

	function putEncounter(idxdaftar) {
		var url = BASE_URL + "satusehat/putEncounter?idx=" + idxdaftar;
		sendResource(url, 'Put Encounter (Pulang)');
		tanda(idxdaftar);
	}

	function postLaboratorium(idxdaftar, inap = 0) {
		var url = BASE_URL + "satusehat/postLaboratorium?idx=" + idxdaftar;
		if (inap == 1) url += "&inap=1";
		sendResource(url, 'Post Laboratorium');
		tanda(idxdaftar);
	}

	function postDietGizi(idxdaftar) {
		var url = BASE_URL + "satusehat/postDietGizi?idx=" + idxdaftar;
		sendResource(url, 'Post Diet Gizi');
		tanda(idxdaftar);
	}

	function postRawatInap(idxdaftar) {
		var url = BASE_URL + "satusehat/postRawatInap?idx=" + idxdaftar;
		sendResource(url, 'Post Rawat Inap');
		tanda(idxdaftar);
	}

	function getToken() {
		var url = BASE_URL + "satusehat/token/reset";
		window.open(url, 'SatuSehat', 'width=1024,height=600,menubar=0,location=0,status=0');
	};

	function getOrganization() {
		var url = BASE_URL + "satusehat/organization";
		window.open(url, 'SatuSehat', 'width=1024,height=600,menubar=0,location=0,status=0');
	};

	function getLocation() {
		var url = BASE_URL + "satusehat/location";
		window.open(url, 'SatuSehat', 'width=1024,height=600,menubar=0,location=0,status=0');
	};

	function getPatient(id) {
		var url = BASE_URL + "satusehat/getPatient/" + id + "/JSON";
		window.open(url, 'SatuSehat', 'width=1024,height=600,menubar=0,location=0,status=0');
	};

	function getPractitioner(id) {
		var url = BASE_URL + "satusehat/getPractitioner/" + id + "/JSON";
		window.open(url, 'SatuSehat', 'width=1024,height=600,menubar=0,location=0,status=0');
	};

	function send(id) {
		var url = BASE_URL + "satusehat/send?idx=" + id;
		window.open(url + cekulang);
	};

	function resend(id) {
		var url = BASE_URL + "satusehat/send?resend=1&idx=" + id;
		window.open(url + cekulang);
	};

	function formAsesmenRajal(idxdaftar) {
		$.ajax({
			url: BASE_URL + 'satusehat/formAsesmenRajal?idx=' + idxdaftar,
			type: 'GET',
			dataType: 'json',
			success: function(response) {
				if (response.url != '') {
					window.open(response.url);
				}
			},
			error: function(jqXHR, textStatus, errorThrown) {
				alert("Ajax Error : " + textStatus + " , HTTP: " + errorThrown);
			},
		});
	};

	function getRiwayat(id) {
		var url = BASE_URL + "satusehat/getRiwayat/" + id;
		window.open(url, 'SatuSehat', 'width=1024,height=600,menubar=0,location=0,status=0');
	};

	function tanda(idx) {
		$('#tanda-' + idx).html(' &nbsp;<i class="fas fa-sync-alt fa-spin text-danger"></i>');
	}

	function sendByDate() {
		var date1 = $.datepicker.formatDate("yy-mm-dd", $("#tgl1").datepicker("getDate"));
		var date2 = $.datepicker.formatDate("yy-mm-dd", $("#tgl2").datepicker("getDate"));
		var url = BASE_URL + "satusehat/send?start=" + date1 + "&end=" + date2;
		window.open(url + cekulang);
	}

	$(document).ready(function() {
		<?= $add_js ?>
		$(".select2").select2();

		$("#tgl1").datepicker({
			changeMonth: true,
			changeYear: true,
			dateFormat: "dd-mm-yy",
			yearRange: "-1:+0",
			defaultDate: "+1w",
			changeMonth: true,
			numberOfMonths: 1,
			onClose: function(selectedDate) {
				$("#tgl2").datepicker("option", "minDate", selectedDate);
			}
		});

		$("#tgl2").datepicker({
			changeMonth: true,
			changeYear: true,
			dateFormat: "dd-mm-yy",
			yearRange: "-1:+0",
			defaultDate: "+1w",
			changeMonth: true,
			numberOfMonths: 1,
			onClose: function(selectedDate) {
				$("#tgl1").datepicker("option", "maxDate", selectedDate);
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
			// select: "true",
			buttons: [{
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
			"ajax": {
				"url": "<?= base_url('satusehat/satusehat_getdata') ?>",
				"type": "POST",
				"data": function(data) {
					data.norm = $('#norm').val();
					data.nama = $('#nama').val();
					data.tgl1 = $('#tgl1').val();
					data.tgl2 = $('#tgl2').val();
					data.klinik = $('select#selklinik').val();
					data.penjamin = $('select#selpenjamin').val();
					data.fail = $('#chkfail').prop('checked') ? 1 : 0;
					data.belum = $('#chkbelum').prop('checked') ? 1 : 0;
					data.complete = $('#chkcomplete').prop('checked') ? 1 : 0;
					console.log(data);
				},
				"dataType": "json"
			},
			//   "order": [
			//     [2, "desc"]
			//   ],
			"lengthMenu": [
				[15, 30, 50, -1],
				[15, 30, 50, "All"]
			],
			"columnDefs": [{
				"targets": [0],
				"searchable": false,
				"orderable": false,
				"visible": true
			}, {
				"targets": [1],
				"searchable": false,
				"orderable": false,
				"visible": true
			}],
			"initComplete": function() {
				$("#listdata").show();
			}
		});

		otable.buttons().container()
			.appendTo('#listdata_wrapper .col-sm-6:eq(0)');
		$('#btn-filter,#btnreload').on('click', function() {
			otable.draw();
		});

		var searchWait = 0;
		var searchWaitInterval;
		$('.dataTables_filter input')
			.unbind() // leave empty here
			.bind('input', function(e) { //leave input
				var item = $(this);
				searchWait = 0;
				if (!searchWaitInterval) searchWaitInterval = setInterval(function() {
					if (searchWait >= 3) {
						clearInterval(searchWaitInterval);
						searchWaitInterval = '';
						searchTerm = $(item).val();
						otable.search(searchTerm).draw(); // change to new api
						searchWait = 0;
					}
					searchWait++;
				}, 200);

			});

		//data dinamis
		$(document).on("click", ".btn-menu", function(e) {
			var idx = $(this).data('id');
			var pasien = $(this).data('pasien');
			var dokter = $(this).data('dokter');
			var link = '';
			link += '<a class="dropdown-item" href="#" onclick="send(' + idx + ');"><i class="fas fa-paper-plane"></i>&nbsp; Send</a>';
			link += '<a class="dropdown-item" href="#" onclick="resend(' + idx + ');"><i class="fas fa-redo-alt"></i>&nbsp; ReSend</a>';
			link += '<div class="dropdown-divider"></div>';
			link += '<a class="dropdown-item" href="#" onclick="postEncounter(' + idx + ');">Encounter</a>';
			link += '<a class="dropdown-item" href="#" onclick="postMedication(' + idx + ');">Medication</a>';
			link += '<a class="dropdown-item" href="#" onclick="postDiagnosis(' + idx + ');">Diagnosis</a>';
			link += '<a class="dropdown-item" href="#" onclick="postLaboratorium(' + idx + ');">Laboratorium</a>';
			link += '<a class="dropdown-item" href="#" onclick="postDietGizi(' + idx + ');">Diet Gizi</a>';
			link += '<a class="dropdown-item" href="#" onclick="putEncounter(' + idx + ');">Encounter (Pulang)</a>';
			link += '<a class="dropdown-item" href="#" onclick="getPatient(' + pasien + ');">Get Patient</a>';
			link += '<a class="dropdown-item" href="#" onclick="getPractitioner(' + dokter + ');">Get Practitioner</a>';
			link += '<a class="dropdown-item" href="#" onclick="getRiwayat(' + pasien + ');">Riwayat Pasien</a>';
			link += '<a class="dropdown-item" href="#" onclick="formAsesmenRajal(' + idx + ');">Form Asesmen Rawat Jalan</a>';

			if ($(this).data('inap') == 1) {
				link += '<div class="dropdown-divider"></div>';
				link += '<a class="dropdown-item" href="#" onclick="postRawatInap(' + idx + ');">Encounter Rawat Inap</a>';
				link += '<a class="dropdown-item" href="#" onclick="postDiagnosis(' + idx + ',1);">Diagnosis Rawat Inap</a>';
				link += '<a class="dropdown-item" href="#" onclick="postMedication(' + idx + ',1);">Medication Rawat Inap</a>';
				link += '<a class="dropdown-item" href="#" onclick="postLaboratorium(' + idx + ',1);">Laboratorium Rawat Inap</a>';
			}

			$('#dd-item-' + idx).append(link);

		});

		$('#cekulang').on('change', function() {
			if ($(this).is(':checked')) {
				cekulang = '&cek=1';
			} else {
				cekulang = '';
			}
		});

		//

	});
</script>
<?= $this->endSection() ?>