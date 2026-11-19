<?php
// use App\Models\Mapp;
// use App\Libraries\Lsimrs;
// $this->request = \Config\Services::request();
// $this->mapp = new Mapp();
// $this->simrs = new Lsimrs();
?>
<?= $this->extend('tpl/main') ?>
<?= $this->section('content') ?>
<style>
	.progress {
		border-radius: 6px !important;
	}

	.pb-terisi {
		background-color: rgba(54, 141, 241, 0.5);
	}

	.pb-kosong {
		background-color: rgba(62, 170, 52, 0.7);
	}

	.pb-belum {
		background-color: rgba(255, 101, 101, 0.5);
	}
</style>

<section class="content">
	<div class="card card-light">
		<div class="card-header">
			<h3 class="card-title"><?= $content_title ?></h3>
			<?= card_element() ?>
		</div>


		<div class="card-body p-2" style="background-color: #ebf0f3;">
			<ul class="nav nav-tabs" id="chartTab" role="tablist">
				<li class="nav-item" role="presentation">
					<a class="nav-link active" id="rajal-tab" data-bs-toggle="tab" data-bs-target="#rajal-tab-pane" type="button" role="tab" aria-controls="rajal-tab-pane" aria-selected="true">Rawat Jalan</a>
				</li>
				<!-- <li class="nav-item" role="presentation">
										<a class="nav-link" id="rajal-bulan-tab" data-bs-toggle="tab" data-bs-target="#rajal-bulan-tab-pane" type="button" role="tab" aria-controls="rajal-bulan-tab-pane" aria-selected="true">Rajal Bulan</a>
									</li>
									<li class="nav-item" role="presentation">
										<a class="nav-link" id="ranap-tab" data-bs-toggle="tab" data-bs-target="#ranap-tab-pane" type="button" role="tab" aria-controls="ranap-tab-pane" aria-selected="true">Rawat Inap</a>
									</li> -->

			</ul>
			<div class="tab-content" id="chartTabContent" style="background-color:#fff;">
				<div class="tab-pane fade show active" id="rajal-tab-pane" role="tabpanel" aria-labelledby="rajal-tab">
					<div id="chart-rawat-jalan-harian"></div>
				</div>
				<!-- <div class="tab-pane fade" id="rajal-bulan-tab-pane" role="tabpanel" aria-labelledby="rajal-bulan-tab">
										<div id="chart-rawat-jalan-bulanan"></div>
									</div>
									<div class="tab-pane fade" id="ranap-tab-pane" role="tabpanel" aria-labelledby="ranap-tab">
										<div id="chart-rawat-inap-harian"></div>
									</div> -->

				<div class="text-center">
					<div id="spinner-tab" class="spinner-border text-primary" role="status" style="width: 3rem; height: 3rem; display:none; ">
						<span class="visually-hidden">Loading...</span>
					</div>
				</div>
			</div>
			<div class="row m-2">
				<div class="col-md-10 text-right">
					<small><em>last updated : </em> <span id="update-rajal"></span></small>
				</div>
				<div class="col-md-2 text-right pr-2">
					<a href="#" id="btn-rajal-update" title="Update Chart Rawat Jalan Harian"><i class="fas fa-sync-alt"></i>&nbsp; update</a>
				</div>
			</div>


			<div class="row mt-2">
				<div class="col-md-6">
					<div class="card" style="background-color: #f5f7f8;">
						<div class="card-header d-flex justify-content-between align-items-center pt-1 pb-1">
							<h6 class="color-title m-0"><i class="fas fa-walking"></i>&nbsp; Kunjungan Poli Rawat Jalan per hari</h6>
						</div>
						<div class="card-body">
							<table id="tb-kunjungan" class="table table-sm">
								<thead>
									<tr>
										<th>&nbsp; Poli</th>
										<th>Jumlah</th>
										<th width="30%">Periksa</th>
									</tr>
								</thead>
								<tbody></tbody>
								<tfoot>
									<tr>
										<td><strong>Total Kunjungan</strong></td>
										<td><span id="tot-kunjungan"><strong><span id="total-kunjungan"></span></strong></span></td>
										<td></td>
									</tr>
								</tfoot>
							</table>
						</div>
						<div class="card-footer">
							<div class="row">
								<div class="col-md-6">
									<small><em>last updated : </em> <span id="update-kunjungan"></span></small>
								</div>
								<div class="col-md-6" style="text-align: right;">
									<button type="button" id="btn-kunjungan-update" class="btn btn-light btn-sm shadow-sm"><i class="fas fa-sync-alt"></i>&nbsp; update</button>
								</div>
							</div>
						</div>
					</div>
				</div>
				<div class="col-md-6">

					<div class="card" style="background-color: #f5f7f8;">
						<div class="card-header d-flex justify-content-between align-items-center pt-1 pb-1">
							<h6 class="color-title m-0"><i class="fas fa-bed"></i>&nbsp; Kapasitas Tempat Tidur Ruang Rawat Inap</h6>
						</div>
						<div class="card-body">

							<div id="div-kapasitas"></div>
							<table id="tb-kelas" width="100%" class="table table-sm table-bordered table-striped mt-2 mb-2">
								<thead>
									<tr>
										<th width="40%">&nbsp; Kelas</th>
										<th width="20%">Kapasitas</th>
										<th width="20%">Terpakai</th>
										<th width="20%">Sisa</th>
									</tr>
								</thead>
								<tbody></tbody>
							</table>

							<table id="tb-ruang" width="100%" class="table table-sm table-hover table-bordered mb-1">
								<thead>
									<tr>
										<th width="30%">&nbsp; Ruang</th>
										<th width="10%">Kapasitas</th>
										<th width="60%"><i class="fas fa-circle" style="color: #73b1d8;"></i> Terpakai &emsp; <i class="fas fa-circle" style="color: #46be74;"></i> Sisa</th>
									</tr>
								</thead>
								<tbody></tbody>
							</table>
						</div>
						<div class="card-footer">
							<div class="row">
								<div class="col-md-6">
									<small><em>last updated : </em> <span id="update-ruang"></span></small>
								</div>
								<div class="col-md-6" style="text-align: right;">
									<button type="button" id="btn-tt-update" class="btn btn-light btn-sm shadow-sm"><i class="fas fa-sync-alt"></i>&nbsp; update</button>
								</div>
							</div>
						</div>
					</div>

				</div>
			</div>

		</div>

	</div>
	<br><br>

</section>

<?= $this->endSection() ?>
<?= $this->section('add_script') ?>

<!-- <script src="https://cdnjs.cloudflare.com/ajax/libs/highcharts/10.1.0/highcharts.min.js"></script> -->
<script src="<?= PLUGIN_URL ?>highchart/highcharts.js"></script>

<script type="text/javascript">
	const BASE_URL = '<?= base_url() ?>';

	function getChartRawatJalanHarian(update = false) {
		$.ajax({
			url: BASE_URL + "dashboard/chartRawatJalanHarian" + (update ? "?update=1" : ""),
			type: "GET",
			dataType: "json",
			success: function(data) {
				// console.log(data);
				chartRawatJalanHarian(data.categories, data.series);
				$('#update-rajal').text(data.update);
			},
		})
	}

	function chartRawatJalanHarian(cat, dtSeries) {

		Highcharts.chart("chart-rawat-jalan-harian", {
			colors: ['#A2CFFE', '#95A5A6', '#B2EAC1', '#FFCC99', '#BDB2FF', '#FFB7CE', '#E2F0CB', '#B5EAD7', '#C7CEEA'],
			chart: {
				type: "column",
				backgroundColor: '#f5f7f8',
			},
			title: {
				text: 'Kunjungan Rawat Jalan',
				style: {
					color: '#97b0c4',
					// fontWeight: 'bold'
					fontSize: '14px',
				},
				// align: 'left'
			},
			accessibility: {
				enabled: false
			},
			xAxis: {
				categories: cat,
				title: false,
				gridLineWidth: 1,
				minorTickInterval: 'auto',
				gridLineColor: '#ebeef3',
				// lineColor: '#D1D9E0',
			},
			yAxis: {
				min: 0,
				title: false,
				stackLabels: {
					enabled: true,
				},
				gridLineWidth: 1,
				gridLineColor: '#ebeef3',
			},
			tooltip: {
				headerFormat: "<b>{point.x}</b><br/>",
				pointFormat: "{series.name}: {point.y}<br/>Total: {point.stackTotal}",
				crosshairs: [false, true],
			},
			plotOptions: {
				column: {
					stacking: "normal",
					borderWidth: 0,
					dataLabels: {
						enabled: true,
						// color: "contrast",
						style: {
							fontSize: '10px',
							fontWeight: 'normal',
							textOutline: 'none',
						}
					},
					opacity: 0.9
				},
			},
			series: dtSeries,
			credits: {
				enabled: false,
			},
		});

	}

	function getKunjungan(update = false) {
		$.ajax({
			url: BASE_URL + "dashboard/dataKunjungan" + (update ? "?update=1" : ""),
			type: "GET",
			dataType: "json",
			success: function(data) {
				// console.log(data);
				$('#tb-kunjungan tbody').html('');
				var max = 100;
				var total = 0;
				var html_bar = '';
				$.each(data.kunjungan, function(key, value) {
					total += parseInt(value.periksa);
					if (key == 0) max = value.jumlah;
					let periksa = parseInt(value.periksa);
					let sisa = parseInt(value.jumlah) - parseInt(value.periksa);
					let pPeriksa = periksa > 0 ? Math.round((periksa / max) * 100) : 0;
					let pSisa = sisa > 0 ? Math.round((sisa / max) * 100) : 0;
					html_bar = '<div class="progress" style="height:1.5rem">' +
						'<div class="progress-bar pb-terisi" role="progressbar" style="width: ' + pPeriksa + '%;" aria-valuenow="' + pPeriksa + '" aria-valuemin="0" aria-valuemax="100">' + periksa + '</div>' +
						'<div class="progress-bar pb-kosong" role="progressbar" style="width: ' + pSisa + '%;" aria-valuenow="' + pSisa + '" aria-valuemin="0" aria-valuemax="100">' + sisa + '</div></div>';
					$('#tb-kunjungan tbody').append('<tr><td>' + value.nama + '</td><td>' + value.jumlah + ' &nbsp;</td><td>' + html_bar + '</td></tr>');

				})
				$('#update-kunjungan').html(data.update);
				$('#total-kunjungan').html(total);
			}
		});
	}

	function getTempatTidur(update = false) {
		$.ajax({
			url: BASE_URL + "dashboard/dataTempatTidur" + (update ? "?update=1" : ""),
			type: "GET",
			dataType: "json",
			success: function(data) {
				// console.log(data);
				// $('#tb-kapasitas tbody').html('');
				// $('#tb-ruang tbody').html('');

				var kapasitas = parseInt(data.kapasitas);
				var terpakai = parseInt(data.terpakai);
				var sisa = kapasitas - terpakai;
				var bor = ((terpakai / kapasitas) * 100).toFixed(2) + ' %';

				$('#div-kapasitas').html("Kapasitas : <strong>" + kapasitas + "</strong> &emsp; Terpakai : <strong>" + terpakai + "</strong> &emsp; Sisa : <strong>" + sisa + "</strong> &emsp; BOR Hari ini : <strong>" + bor + "</strong> &emsp;");

				var html_kelas = '';
				$.each(data.kelas, function(key, value) {
					if (value.kapasitas > 0) {
						let kp = value.terpakai == null ? 0 : value.terpakai;
						let ks = parseInt(value.kapasitas) - parseInt(kp);
						html_kelas += '<tr><td>' + key + '</td><td>' + value.kapasitas + ' &nbsp;</td><td>' + kp + ' &nbsp;</td><td>' + ks + ' &nbsp;</td></tr>';
					}
				})
				$('#tb-kelas tbody').html(html_kelas);

				var html_ruang = '';
				var max = 15;
				$.each(data.ruang, function(key, value) {
					if (value.kapasitas > 0) {
						let kp = value.terpakai == null ? 0 : value.terpakai;
						let ks = parseInt(value.kapasitas) - parseInt(kp);
						let pPakai = kp > 0 ? Math.round((kp / max) * 100) : 0;
						let pSisa = ks > 0 ? Math.round((ks / max) * 100) : 0;

						let html_bar = '<div class="progress" style="height:1.5rem">' +
							'<div class="progress-bar pb-terisi" role="progressbar" style="width: ' + pPakai + '%;" aria-valuenow="' + pPakai + '" aria-valuemin="0" aria-valuemax="100">' + kp + '</div>' +
							'<div class="progress-bar pb-kosong" role="progressbar" style="width: ' + pSisa + '%;" aria-valuenow="' + pSisa + '" aria-valuemin="0" aria-valuemax="100">' + ks + '</div></div>';
						html_ruang += '<tr><td>' + value.nama + '</td><td>' + value.kapasitas + ' &nbsp;</td><td>' + html_bar + '</td></tr>';
					}
				})
				$('#tb-ruang tbody').html(html_ruang);

				$('#update-ruang').html(data.update);

			}
		});
	}

	$(document).ready(function() {

		// start
		getChartRawatJalanHarian();
		getKunjungan();
		getTempatTidur();

		$('#btn-tt-update').on('click', function() {
			getTempatTidur(true);
		});

		$('#btn-kunjungan-update').on('click', function() {
			getKunjungan(true);
		});

		$('#btn-rajal-update').on('click', function() {
			getChartRawatJalanHarian(true);
		});


	});
</script>
<?= $this->endSection() ?>