<?= $this->extend('tpl/main') ?>
<?= $this->section('content') ?>

<style>
	.login-toolbar {
		background-color: #f8fafc;
		border: 1px solid #dbe3ea;
		border-radius: 4px;
		padding: 8px;
	}

	.login-stat {
		border-left: 4px solid #73b1d8;
		background-color: #f8fafc;
	}

	.login-stat .stat-label {
		color: #6c757d;
		font-size: 12px;
		text-transform: uppercase;
	}

	.login-stat .stat-value {
		color: #32475b;
		font-size: 24px;
		font-weight: 700;
		line-height: 1.2;
	}

	.chart-box {
		min-height: 320px;
	}

	.empty-chart {
		align-items: center;
		color: #6c757d;
		display: flex;
		justify-content: center;
		min-height: 260px;
	}
	.badge-pengirim {
		background-color: #dc3545;
		color: white;
	}

	.badge-penerima {
		background-color: #28a745;
		color: white;
	}
</style>

<section class="content">
	<div class="card card-light">
		<div class="card-header">
			<h3 class="card-title"><?= $content_title ?></h3>
			<?= card_element() ?>
		</div>

		<div class="card-body p-2" style="background-color: #ebf0f3;">
			<div class="login-toolbar mb-2">
				<div class="row align-items-center">
					<div class="col-lg-6 col-md-12 mb-2 mb-lg-0">
						<div class="btn-group btn-group-sm" role="group" id="grp-range">
							<button type="button" class="btn btn-outline-secondary active" data-range="10m">10 Menit</button>
							<button type="button" class="btn btn-outline-secondary" data-range="1h">1 Jam</button>
							<button type="button" class="btn btn-outline-secondary" data-range="1d">1 Hari</button>
							<button type="button" class="btn btn-outline-secondary" data-range="7d">7 Hari</button>
						</div>
					</div>
					<div class="col-lg-6 col-md-12 text-lg-right">
						<div class="d-inline-flex align-items-center">
							<div class="form-check form-check-inline mb-0">
								<input class="form-check-input" type="checkbox" id="chk-autoreload" checked>
								<label class="form-check-label small" for="chk-autoreload">Auto reload</label>
							</div>
							<span class="badge badge-info ml-2" id="badge-new-login" style="display:none;">New login</span>
							<button type="button" id="btn-login-update" class="btn btn-light btn-sm shadow-sm ml-2">
								<i class="fas fa-sync-alt"></i>&nbsp; update
							</button>
						</div>
					</div>
				</div>
			</div>

			<div class="row">
				<div class="col-md-3 col-sm-6">
					<div class="card login-stat mb-2">
						<div class="card-body p-3">
							<div class="stat-label">Total Login <span id="lbl-range">10 Menit</span></div>
							<div class="stat-value" id="stat-total-login">0</div>
						</div>
					</div>
				</div>
				<div class="col-md-3 col-sm-6">
					<div class="card login-stat mb-2">
						<div class="card-body p-3">
							<div class="stat-label">Unique Users</div>
							<div class="stat-value" id="stat-unique-users">0</div>
						</div>
					</div>
				</div>
				<div class="col-md-3 col-sm-6">
					<div class="card login-stat mb-2">
						<div class="card-body p-3">
							<div class="stat-label">Rata-rata Login / Hari</div>
							<div class="stat-value" id="stat-avg-login">0</div>
						</div>
					</div>
				</div>
				<div class="col-md-3 col-sm-6">
					<div class="card login-stat mb-2">
						<div class="card-body p-3">
							<div class="stat-label">Login Terakhir</div>
							<div class="stat-value" id="stat-last-login" style="font-size:16px;">-</div>
						</div>
					</div>
				</div>
			</div>

			<div class="row">
				<div class="col-md-7">
					<div class="card mb-2" style="background-color: #f5f7f8;">
						<div class="card-header pt-1 pb-1">
							<h6 class="color-title m-0"><i class="fas fa-chart-line"></i>&nbsp; Login per Waktu</h6>
						</div>
						<div class="card-body">
							<div id="chart-login-harian" class="chart-box"></div>
						</div>
						<div class="card-footer text-right">
							<small><em>last updated : </em> <span id="update-login-dashboard"></span></small>
						</div>
					</div>
				</div>
				<div class="col-md-5">
					<div class="card mb-2" style="background-color: #f5f7f8;">
						<div class="card-header pt-1 pb-1">
							<h6 class="color-title m-0"><i class="fas fa-trophy"></i>&nbsp; Ranking Login Terbanyak</h6>
						</div>
						<div class="card-body">
							<div id="chart-top-user" class="chart-box"></div>
						</div>
					</div>
				</div>
			</div>

			<div class="row">
				<div class="col-md-12">
					<div class="card mb-2" style="background-color: #f5f7f8;">
						<div class="card-header pt-1 pb-1">
							<h6 class="color-title m-0"><i class="fas fa-list"></i>&nbsp; Log Login Terbaru</h6>
						</div>
						<div class="card-body table-responsive">
							<table id="tb-login-terbaru" class="table table-sm table-hover table-bordered mb-0">
								<thead>
									<tr>
										<th width="45%">Nama</th>
										<th width="30%">Waktu Login</th>
										<th width="25%">IP</th>
									</tr>
								</thead>
								<tbody></tbody>
							</table>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>

	<!-- Section Transfer Antar Ruang -->
	<div class="card card-light mt-3">
		<div class="card-header">
			<h3 class="card-title"><i class="fas fa-exchange-alt"></i> Log Transfer Pasien Antar Ruang</h3>
			<?= card_element() ?>
		</div>

		<div class="card-body p-2" style="background-color: #ebf0f3;">
			<div class="login-toolbar mb-2">
				<div class="row align-items-center">
					<div class="col-lg-4 col-md-12 mb-2">
						<div class="btn-group btn-group-sm" role="group" id="grp-range-transfer">
							<button type="button" class="btn btn-outline-secondary active" data-range="1d">Hari Ini</button>
							<button type="button" class="btn btn-outline-secondary" data-range="7d">7 Hari</button>
							<!-- <button type="button" class="btn btn-outline-secondary" data-range="30d">30 Hari</button> -->
						</div>
					</div>
					<div class="col-lg-4 col-md-6 mb-2">
						<select class="form-control form-control-sm" id="filter-ruang-pengirim">
							<option value="">Semua Ruang Pengirim</option>
						</select>
					</div>
					<div class="col-lg-4 col-md-6 mb-2">
						<select class="form-control form-control-sm" id="filter-ruang-penerima">
							<option value="">Semua Ruang Penerima</option>
						</select>
					</div>
				</div>
			</div>

			<div class="row">
				<div class="col-md-3 col-sm-6">
					<div class="card login-stat mb-2">
						<div class="card-body p-3">
							<div class="stat-label">Total Transfer</div>
							<div class="stat-value" id="stat-total-transfer">0</div>
						</div>
					</div>
				</div>
				<div class="col-md-3 col-sm-6">
					<div class="card login-stat mb-2" style="border-left-color: #28a745;">
						<div class="card-body p-3">
							<div class="stat-label">Dari IGD</div>
							<div class="stat-value" id="stat-from-igd">0</div>
						</div>
					</div>
				</div>
				<div class="col-md-3 col-sm-6">
					<div class="card login-stat mb-2" style="border-left-color: #ffc107;">
						<div class="card-body p-3">
							<div class="stat-label">Antar Ruangan</div>
							<div class="stat-value" id="stat-between-room">0</div>
						</div>
					</div>
				</div>
				<div class="col-md-3 col-sm-6">
					<div class="card login-stat mb-2" style="border-left-color: #17a2b8;">
						<div class="card-body p-3">
							<div class="stat-label">Rata-rata / Hari</div>
							<div class="stat-value" id="stat-avg-transfer">0</div>
						</div>
					</div>
				</div>
			</div>

			<div class="row">
				<div class="col-md-12">
					<div class="card mb-2" style="background-color: #f5f7f8;">
						<div class="card-header pt-1 pb-1">
							<h6 class="color-title m-0"><i class="fas fa-list"></i> Data Transfer</h6>
						</div>
						<div class="card-body">
							<table id="tb-transfer-ruang" class="table table-sm table-hover table-striped table-bordered" style="width:100%">
								<thead>
									<tr>
										<th width="3%">No</th>
										<th width="8%">No. RM</th>
										<th width="15%">Nama Pasien</th>
										<th width="15%">Ruangan</th>
										<th width="12%">Waktu</th>
										<th width="8%">Selisih</th>
										<th width="12%">Petugas Pengirim</th>
										<th width="12%">Petugas Penerima</th>
										<th width="7%">Status</th>
										<th width="8%">Aksi</th>
									</tr>
								</thead>
								<tbody></tbody>
							</table>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
	<br><br>
</section>

<!-- Modal Detail Transfer -->
<div class="modal fade" id="modal-detail-transfer" tabindex="-1" role="dialog">
	<div class="modal-dialog modal-lg" role="document">
		<div class="modal-content">
			<div class="modal-header bg-info">
				<h5 class="modal-title"><i class="fas fa-info-circle"></i> Detail Transfer Pasien</h5>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">&times;</span>
				</button>
			</div>
			<div class="modal-body" id="modal-detail-content">
				<div class="text-center">
					<i class="fas fa-spinner fa-spin fa-2x"></i>
					<p>Memuat data...</p>
				</div>
			</div>
			<div class="modal-footer">
				<button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal">Tutup</button>
			</div>
		</div>
	</div>
</div>

<?= $this->endSection() ?>
<?= $this->section('add_script') ?>

<script src="<?= PLUGIN_URL ?>highchart/highcharts.js"></script>
 
<!-- <script src="https://code.highcharts.com/highcharts.js"></script>
<script src="https://code.highcharts.com/modules/heatmap.js"></script> -->

<script type="text/javascript">
	const BASE_URL = '<?= base_url() ?>';
	let currentRange = '10m';
	let currentRangeLabel = '10 Menit';
	let lastLoginRaw = '';
	let autoReloadTimer = null;
	let pollTimer = null;

	function escapeHtml(value) {
		return $('<div/>').text(value == null ? '' : value).html();
	}

	function getField(obj, key, fallback) {
		if (!obj) return fallback || '';
		if (obj[key] !== undefined) return obj[key];
		var upperKey = key.toUpperCase();
		if (obj[upperKey] !== undefined) return obj[upperKey];
		return fallback || '';
	}

	function formatNumber(value) {
		return new Intl.NumberFormat('id-ID').format(value || 0);
	}

	function emptyChart(selector, message) {
		$(selector).html('<div class="empty-chart">' + escapeHtml(message) + '</div>');
	}

	function buildLoginUrl(range) {
		var url = BASE_URL + 'dashboard/dataLoginAplikasi?range=' + encodeURIComponent(range || currentRange);
		if ((range || currentRange) === 'custom') {
			var tglMulai = $('#tgl_mulai').val();
			var tglSampai = $('#tgl_sampai').val();
			if (tglMulai) url += '&tgl_mulai=' + encodeURIComponent(tglMulai);
			if (tglSampai) url += '&tgl_sampai=' + encodeURIComponent(tglSampai);
		}
		return url;
	}

	function getLoginDashboard() {
		$.ajax({
			url: buildLoginUrl(),
			type: 'GET',
			dataType: 'json',
			success: renderDashboard,
			error: function() {
				emptyChart('#chart-login-harian', 'Gagal memuat data login');
				emptyChart('#chart-top-user', 'Gagal memuat ranking login');
			}
		});
	}

	function renderDashboard(data) {
		if (!data || !data.status) return;

		if (data.filter && data.filter.title_range) {
			currentRangeLabel = data.filter.title_range;
			$('#lbl-range').text(currentRangeLabel);
		}

		$('#stat-total-login').text(formatNumber(getField(data.summary, 'total_login', 0)));
		$('#stat-unique-users').text(formatNumber(getField(data.summary, 'unique_users', 0)));
		$('#stat-avg-login').text(formatNumber(getField(data.summary, 'avg_login', 0)));
		$('#stat-last-login').text(getField(data.summary, 'last_login', '-'));
		$('#update-login-dashboard').text(data.update || '-');

		var latestLogin = getField(data.summary, 'last_login_raw', '');
		if (lastLoginRaw && latestLogin && latestLogin !== lastLoginRaw) {
			$('#badge-new-login').fadeIn(200).delay(3000).fadeOut(200);
		}
		lastLoginRaw = latestLogin;

		renderLoginChart(data.daily || {});
		renderTopUserChart(data.top_users || []);
		renderRecentLogs(data.recent_logs || []);

		setTimeout(function() {
			Highcharts.charts.forEach(function(chart) {
				if (chart) chart.reflow();
			});
		}, 100);
	}

	function renderLoginChart(daily) {
		var categories = daily.categories || [];
		var series = daily.series || [];

		if (!categories.length) {
			emptyChart('#chart-login-harian', 'Tidak ada data login pada range ini');
			return;
		}

		Highcharts.chart('chart-login-harian', {
			colors: ['#3d8bfd', '#46be74'],
			chart: {
				type: 'line',
				backgroundColor: '#f5f7f8'
			},
			title: {
				text: 'Aktivitas Login - ' + currentRangeLabel,
				style: { color: '#97b0c4', fontSize: '14px' }
			},
			accessibility: { enabled: false },
			xAxis: {
				categories: categories,
				gridLineWidth: 1,
				gridLineColor: '#ebeef3'
			},
			yAxis: {
				min: 0,
				title: false,
				allowDecimals: false,
				gridLineColor: '#ebeef3'
			},
			tooltip: {
				shared: true,
				crosshairs: true
			},
			plotOptions: {
				line: {
					marker: { enabled: true, radius: 4 },
					dataLabels: {
						enabled: true,
						style: { fontSize: '10px', fontWeight: 'normal', textOutline: 'none' }
					}
				}
			},
			series: series,
			credits: { enabled: false }
		});
	}

	function renderTopUserChart(rows) {
		if (!rows.length) {
			emptyChart('#chart-top-user', 'Tidak ada ranking login pada range ini');
			return;
		}

		var categories = [];
		var values = [];
		$.each(rows, function(_, row) {
			categories.push(getField(row, 'nama_lengkap', 'User'));
			values.push(parseInt(getField(row, 'total_login', 0), 10));
		});

		Highcharts.chart('chart-top-user', {
			colors: ['#73b1d8'],
			chart: {
				type: 'bar',
				backgroundColor: '#f5f7f8'
			},
			title: {
				text: 'Top 15 User - ' + currentRangeLabel,
				style: { color: '#97b0c4', fontSize: '14px' }
			},
			accessibility: { enabled: false },
			xAxis: {
				categories: categories,
				title: false,
				labels: { style: { fontSize: '11px' } }
			},
			yAxis: {
				min: 0,
				title: false,
				allowDecimals: false,
				gridLineColor: '#ebeef3'
			},
			legend: { enabled: false },
			tooltip: { pointFormat: '<strong>{point.y}</strong> login' },
			plotOptions: {
				bar: {
					borderWidth: 0,
					dataLabels: {
						enabled: true,
						style: { fontSize: '10px', fontWeight: 'normal', textOutline: 'none' }
					}
				}
			},
			series: [{ name: 'Total Login', data: values }],
			credits: { enabled: false }
		});
	}

	function renderRecentLogs(rows) {
		var html = '';
		$.each(rows, function(_, row) {
			html += '<tr>' +
				'<td>' + escapeHtml(getField(row, 'nama_lengkap')) + '</td>' +
				'<td>' + escapeHtml(getField(row, 'startlogin')) + '</td>' +
				'<td>' + escapeHtml(getField(row, 'iplog')) + '</td>' +
				'</tr>';
		});

		if (!html) {
			html = '<tr><td colspan="3" class="text-center text-muted">Data login belum tersedia</td></tr>';
		}

		$('#tb-login-terbaru tbody').html(html);
	}

	function checkNewLogin() {
		if (!$('#chk-autoreload').is(':checked')) return;

		$.ajax({
			url: buildLoginUrl('10m'),
			type: 'GET',
			dataType: 'json',
			success: function(data) {
				var latestLogin = getField(data.summary, 'last_login_raw', '');
				if (latestLogin && latestLogin !== lastLoginRaw) {
					getLoginDashboard();
				}
			}
		});
	}

	function startAutoReload() {
		stopAutoReload();
		autoReloadTimer = setInterval(getLoginDashboard, 60000);
		pollTimer = setInterval(checkNewLogin, 15000);
	}

	function stopAutoReload() {
		if (autoReloadTimer) clearInterval(autoReloadTimer);
		if (pollTimer) clearInterval(pollTimer);
		autoReloadTimer = null;
		pollTimer = null;
	}

	function setTodayRange() {
		var today = new Date().toISOString().slice(0, 10);
		if (!$('#tgl_mulai').val()) $('#tgl_mulai').val(today);
		if (!$('#tgl_sampai').val()) $('#tgl_sampai').val(today);
	}

	$(document).ready(function() {
		// Inisialisasi datepicker untuk custom range
		$('#tgl_mulai').datepicker({
			changeMonth: true,
			changeYear: true,
			dateFormat: 'dd-mm-yy',
			yearRange: '-1:+0',
			maxDate: 0,
			onClose: function(selectedDate) {
				$('#tgl_sampai').datepicker('option', 'minDate', selectedDate);
			}
		});
		
		$('#tgl_sampai').datepicker({
			changeMonth: true,
			changeYear: true,
			dateFormat: 'dd-mm-yy',
			yearRange: '-1:+0',
			maxDate: 0,
			onClose: function(selectedDate) {
				$('#tgl_mulai').datepicker('option', 'maxDate', selectedDate);
			}
		});

		getLoginDashboard();
		startAutoReload();

		$('#btn-login-update').on('click', getLoginDashboard);

		$('#grp-range button').on('click', function() {
			var range = $(this).data('range');
			$('#grp-range button').removeClass('active');
			$(this).addClass('active');

			if (range === 'custom') {
				setTodayRange();
				$('#wrap-custom-range').removeClass('d-none');
				return;
			}

			$('#wrap-custom-range').addClass('d-none');
			currentRange = range;
			currentRangeLabel = $(this).text();
			$('#lbl-range').text(currentRangeLabel);
			getLoginDashboard();
		});

		$('#btn-apply-custom').on('click', function() {
			var tglMulai = $('#tgl_mulai').val();
			var tglSampai = $('#tgl_sampai').val();
			
			if (!tglMulai || !tglSampai) {
				alert('Pilih tanggal mulai dan tanggal sampai!');
				return;
			}

			// Parse format dd-mm-yyyy ke Date
			function parseDate(str) {
				var parts = str.split('-');
				return new Date(parseInt(parts[2], 10), parseInt(parts[1], 10) - 1, parseInt(parts[0], 10));
			}

			// Validasi maksimal 7 hari
			var dateStart = parseDate(tglMulai);
			var dateEnd = parseDate(tglSampai);
			var diffTime = dateEnd - dateStart;
			var diffDays = Math.round(diffTime / (1000 * 60 * 60 * 24));
			
			if (diffDays < 0) {
				alert('Tanggal sampai harus lebih besar dari tanggal mulai!');
				return;
			}
			
			if (diffDays > 7) {
				alert('Rentang tanggal maksimal 7 hari!');
				return;
			}
			
			currentRange = 'custom';
			currentRangeLabel = tglMulai + ' s/d ' + tglSampai;
			$('#lbl-range').text(currentRangeLabel);
			getLoginDashboard();
		});

		$('#chk-autoreload').on('change', function() {
			if ($(this).is(':checked')) {
				startAutoReload();
			} else {
				stopAutoReload();
			}
		});
	});

	// ===== SECTION TRANSFER ANTAR RUANG =====
	let currentRangeTransfer = '1d';
	let transferTable = null;
	let lastTransferCount = 0;

	function buildTransferUrl(range) {
		var url = BASE_URL + 'dashboard/dataTransferRuang?range=' + encodeURIComponent(range || currentRangeTransfer);
		var ruangPengirim = $('#filter-ruang-pengirim').val();
		var ruangPenerima = $('#filter-ruang-penerima').val();
		if (ruangPengirim) url += '&ruang_pengirim=' + encodeURIComponent(ruangPengirim);
		if (ruangPenerima) url += '&ruang_penerima=' + encodeURIComponent(ruangPenerima);
		return url;
	}

	function initTransferTable() {
		if (transferTable) {
			transferTable.destroy();
		}

		transferTable = $('#tb-transfer-ruang').DataTable({
			processing: true,
			serverSide: true,
			ajax: {
				url: buildTransferUrl(),
				type: 'GET',
				dataSrc: function(json) {
					updateTransferStats(json.summary);
					return json.data;
				}
			},
			columns: [
				{
					data: null,
					orderable: false,
					searchable: false,
					render: function(data, type, row, meta) {
						return meta.row + meta.settings._iDisplayStart + 1;
					}
				},
				{ data: 'no_rm' },
				{ data: 'nama_pasien' },
				{ 
					data: null,
					render: function(data, type, row) {
						var badgeClass = row.status === 'selesai' ? 'badge-penerima' : 'badge-pengirim';
						var html = '<div style="line-height: 1.4;">';
						
						var ruangPengirim = escapeHtml(row.ruang_pengirim);
						if (row.tt_asal) {
							ruangPengirim += ' <small>(TT: ' + escapeHtml(row.tt_asal) + ')</small>';
						}
						html += '<span class="badge ' + badgeClass + '" style="display:inline-block; margin-bottom:3px;">' + ruangPengirim + '</span>';
						
						html += '<br><i class="fas fa-arrow-down" style="font-size:10px; color:#999;"></i><br>';
						
						var ruangPenerima = escapeHtml(row.ruang_penerima);
						if (row.tt_tujuan) {
							ruangPenerima += ' <small>(TT: ' + escapeHtml(row.tt_tujuan) + ')</small>';
						}
						html += '<span class="badge ' + badgeClass + '" style="display:inline-block; margin-top:3px;">' + ruangPenerima + '</span>';
						
						html += '</div>';
						return html;
					}
				},
				{ 
					data: null,
					render: function(data, type, row) {
						var html = '<div style="line-height: 1.4; font-size:11px;">';
						html += '<strong>Kirim:</strong> ' + escapeHtml(row.waktu_transfer) + '<br>';
						if (row.waktu_terima) {
							html += '<strong>Terima:</strong> ' + escapeHtml(row.waktu_terima);
						} else {
							html += '<strong>Terima:</strong> <span class="text-muted">-</span>';
						}
						html += '</div>';
						return html;
					}
				},
				{ 
					data: 'selisih_waktu',
					render: function(data, type, row) {
						return data ? '<span class="badge badge-info">' + escapeHtml(data) + '</span>' : '<span class="text-muted">-</span>';
					}
				},
				{ data: 'petugas_pengirim' },
				{ 
					data: 'petugas_penerima',
					render: function(data, type, row) {
						return data ? escapeHtml(data) : '<span class="text-muted">-</span>';
					}
				},
				{
					data: 'status',
					render: function(data, type, row) {
						if (data === 'selesai') {
							return '<span class="badge badge-success">Selesai</span>';
						} else if (data === 'proses') {
							return '<span class="badge badge-warning">Proses</span>';
						} else {
							return '<span class="badge badge-secondary">Menunggu</span>';
						}
					}
				},
				{
					data: null,
					orderable: false,
					searchable: false,
					render: function(data, type, row) {
						return '<button class="btn btn-info btn-xs btn-detail-transfer" data-id="' + row.id + '">' +
							'<i class="fas fa-eye"></i> Detail</button>';
					}
				}
			],
			order: [[4, 'desc']],
			pageLength: 10,
			lengthMenu: [[10, 25, 50], [10, 25, 50]],
			language: {
				url: '//cdn.datatables.net/plug-ins/1.13.7/i18n/id.json'
			}
		});
	}

	function updateTransferStats(summary) {
		if (!summary) return;

		$('#stat-total-transfer').text(formatNumber(summary.total_transfer || 0));
		$('#stat-from-igd').text(formatNumber(summary.from_igd || 0));
		$('#stat-between-room').text(formatNumber(summary.between_room || 0));
		$('#stat-avg-transfer').text(formatNumber(summary.avg_transfer || 0));

		var currentTotal = summary.total_transfer || 0;
		if (lastTransferCount > 0 && currentTotal > lastTransferCount) {
			$('#badge-new-transfer').fadeIn(200).delay(3000).fadeOut(200);
		}
		lastTransferCount = currentTotal;
	}

	function reloadTransferTable() {
		if (transferTable) {
			transferTable.ajax.url(buildTransferUrl()).load();
		}
	}

	function showDetailTransfer(id) {
		$('#modal-detail-transfer').modal('show');
		$('#modal-detail-content').html('<div class="text-center"><i class="fas fa-spinner fa-spin fa-2x"></i><p>Memuat data...</p></div>');

		$.ajax({
			url: BASE_URL + 'dashboard/detailTransferRuang/' + id,
			type: 'GET',
			dataType: 'json',
			success: function(resp) {
				if (resp.status && resp.data) {
					var d = resp.data;
					var html = '<table class="table table-sm table-bordered">';
					html += '<tr><th width="30%">No. RM</th><td>' + escapeHtml(d.no_rm) + '</td></tr>';
					html += '<tr><th>Nama Pasien</th><td>' + escapeHtml(d.nama_pasien) + '</td></tr>';
					html += '<tr><th>Ruang Pengirim</th><td><span class="badge badge-pengirim">' + escapeHtml(d.ruang_pengirim) + '</span></td></tr>';
					html += '<tr><th>Ruang Penerima</th><td><span class="badge badge-penerima">' + escapeHtml(d.ruang_penerima) + '</span></td></tr>';
					html += '<tr><th>Waktu Transfer</th><td>' + escapeHtml(d.waktu_transfer) + '</td></tr>';
					html += '<tr><th>Waktu Diterima</th><td>' + (d.waktu_terima ? escapeHtml(d.waktu_terima) : '-') + '</td></tr>';
					html += '<tr><th>Petugas Pengirim</th><td>' + escapeHtml(d.petugas_pengirim) + '</td></tr>';
					html += '<tr><th>Petugas Penerima</th><td>' + (d.petugas_penerima ? escapeHtml(d.petugas_penerima) : '-') + '</td></tr>';
					html += '<tr><th>Status</th><td>' + escapeHtml(d.status) + '</td></tr>';
					if (d.keterangan) {
						html += '<tr><th>Keterangan</th><td>' + escapeHtml(d.keterangan) + '</td></tr>';
					}
					if (d.vital_sign) {
						html += '<tr><th>Vital Sign</th><td>' + escapeHtml(d.vital_sign) + '</td></tr>';
					}
					html += '</table>';
					$('#modal-detail-content').html(html);
				} else {
					$('#modal-detail-content').html('<div class="alert alert-warning">Data tidak ditemukan</div>');
				}
			},
			error: function() {
				$('#modal-detail-content').html('<div class="alert alert-danger">Gagal memuat data</div>');
			}
		});
	}

	function loadRuanganFilter() {
		$.ajax({
			url: BASE_URL + 'dashboard/getRuanganList',
			type: 'GET',
			dataType: 'json',
			success: function(resp) {
				if (resp.status && resp.data) {
					var optionsPengirim = '<option value="">Semua Ruang Pengirim</option>';
					var optionsPenerima = '<option value="">Semua Ruang Penerima</option>';
					
					$.each(resp.data, function(_, ruang) {
						optionsPengirim += '<option value="' + ruang.ID + '">' + escapeHtml(ruang.NAMA) + '</option>';
						optionsPenerima += '<option value="' + ruang.ID + '">' + escapeHtml(ruang.NAMA) + '</option>';
					});
					
					$('#filter-ruang-pengirim').html(optionsPengirim);
					$('#filter-ruang-penerima').html(optionsPenerima);
				}
			}
		});
	}

	// Init transfer on page load
	$(document).ready(function() {
		loadRuanganFilter();
		initTransferTable();

		$('#grp-range-transfer button').on('click', function() {
			var range = $(this).data('range');
			$('#grp-range-transfer button').removeClass('active');
			$(this).addClass('active');
			currentRangeTransfer = range;
			reloadTransferTable();
		});

		// Sync dengan log login range
		$('#grp-range button').on('click', function() {
			var range = $(this).data('range');
			
			// Sync ke transfer range
			if (range === '7d') {
				$('#grp-range-transfer button').removeClass('active');
				$('#grp-range-transfer button[data-range="7d"]').addClass('active');
				currentRangeTransfer = '7d';
				reloadTransferTable();
			} else {
				// Selain 7d, kembali ke Hari Ini
				$('#grp-range-transfer button').removeClass('active');
				$('#grp-range-transfer button[data-range="1d"]').addClass('active');
				currentRangeTransfer = '1d';
				reloadTransferTable();
			}
		});

		$('#filter-ruang-pengirim, #filter-ruang-penerima').on('change', function() {
			reloadTransferTable();
		});

		$(document).on('click', '.btn-detail-transfer', function() {
			var id = $(this).data('id');
			showDetailTransfer(id);
		});
	});
</script>

<?= $this->endSection() ?>
