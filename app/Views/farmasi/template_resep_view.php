<?php $embeddedTemplate = !empty($embeddedTemplate); ?>
<?php if (!$embeddedTemplate): ?>
<?= $this->extend('tpl/main') ?>
<?= $this->section('content') ?>
<?php endif ?>
<link href="<?= CSS_URL ?>autocomplate-farmasi.css" rel="stylesheet" type="text/css">
<?= $this->include('farmasi/forms/ftemplate_resep') ?>
<section class="content">
  <div class="card card-outline card-info">
    <div class="card-header">
      <h3 class="card-title">Data Template Resep</h3><?= card_element() ?>
    </div>
    <div class="card-body">
      <?= $this->include('farmasi/datatables/template_resep') ?>
    </div>
  </div>
</section>
<?php if (!$embeddedTemplate): ?>
<?= $this->endSection() ?>
<?= $this->section('add_script') ?>
<?php endif ?>
<script type="text/javascript">
  (() => {
    const urls = {
      list: <?= json_encode(base_url('farmasilogistik/template_resep_getdata')) ?>,
      detail: <?= json_encode(base_url('farmasilogistik/template_resep_detail')) ?>,
      save: <?= json_encode(base_url('farmasilogistik/template_resep_save')) ?>,
      del: <?= json_encode(base_url('farmasilogistik/template_resep_del')) ?>,
      obat: <?= json_encode(base_url('farmasilogistik/template_resep_obat')) ?>
    };
    const canUseTemplate = <?= json_encode(($modul ?? '') === 'resep') ?>;
    const useTemplateLabel = <?= json_encode((int) ($typeFilter ?? 0) === 2 ? 'Gunakan Tindakan' : 'Gunakan Resep') ?>;
    const tableSelector = canUseTemplate ? '#browseTemplateTable' : '#data';
    const signaRows = <?= json_encode(array_values(array_filter($signas ?? [], static fn($s) => (int) ($s['STATUSID'] ?? 1) === 1))) ?>;
    const signas = signaRows.map(item => String(item.NAMA || '').trim()).filter(Boolean);
    const ruteOptionsList = <?= json_encode($rutes ?? []) ?>;
    let nonracikIndex = 0,
      racikIndex = 0;
    const money = value => 'Rp ' + formatAngka(value);
    const templateNumber = (value, decimals = 3) => value === null || value === '' || typeof value === 'undefined' ? '' : formatAngka(value, decimals);
    const esc = str => String(str ?? '').replace(/[&<>"']/g, match => ({
      '&': '&amp;',
      '<': '&lt;',
      '>': '&gt;',
      '"': '&quot;',
      "'": '&#039;'
    } [match]));
    const etiketOptions = selected => {
      const current = String(selected ?? '').trim();
      const currentUpper = current.toUpperCase();
      let hasSelected = false;
      const options = signaRows.map(item => {
        const value = String(item.ID ?? '');
        const label = String(item.NAMA ?? '').trim();
        const isSelected = current !== '' && (current === String(value) || currentUpper === String(label).toUpperCase());
        if (isSelected) hasSelected = true;
        return `<option value="${esc(value)}" ${isSelected ? 'selected' : ''}>${esc(label)}</option>`;
      });

      options.unshift(`<option value="" ${current === '' ? 'selected' : ''}>[Pilih Etiket]</option>`);
      if (current !== '' && !hasSelected) {
        options.push(`<option value="${esc(current)}" selected>${esc(current)}</option>`);
      }
      return options.join('');
    };
    const ruteSelectOptions = selected => ruteOptionsList.map(val => `<option value="${esc(val)}" ${val === (selected || '') ? 'selected' : ''}>${esc(val)}</option>`).join('');

    function obatInput(prefix, item = {}) {
      return `<input type="hidden" class="idobat" value="${esc(item.IDOBAT || '')}"><input type="hidden" class="harga-umum" value="${item.HARGA_JUAL || 0}"><input type="hidden" class="harga-bpjs" value="${item.HARGA_JUAL_BPJS || 0}"><input class="form-control form-control-sm obat-search" placeholder="Cari obat..." value="${esc(item.NAMA_OBAT || '')}" required>`;
    }

    function initObat(row) {
      const acInput = row.find('.obat-search');
      const autocomplete = acInput.autocomplete({
        source: (request, response) => {
          $.getJSON(urls.obat, {
              term: request.term,
              modul: canUseTemplate ? 'resep' : ''
          }, data => response(data));
        },
        minLength: 2,
        select: (_, ui) => {
          const item = ui.item;
          row.find('.idobat').val(item.id);
          row.find('.obat-search').val(item.label || item.obat);
          row.find('.harga-umum').val(item.harga_umum);
          row.find('.harga-bpjs').val(item.harga_bpjs);
          calculateEstimates();
          return false;
        }
      });

      const instance = autocomplete.autocomplete('instance');
      if (instance) {
        instance._renderMenu = function(ul, items) {
          const $header = $(`
          <li class="ui-autocomplete-header ui-state-disabled">
            <div class="autocomplete-row">
              <div class="col-kode">Kode</div>
              <div class="col-nama">Nama Obat</div>
              <div class="col-satuan">Satuan</div>
              <div class="col-stok">Stok</div>
              <div class="col-harga">Harga Umum / BPJS</div>
              <div class="col-golongan">Golongan</div>
              <div class="col-komposisi">Komposisi</div>
            </div>
          </li>
        `);
          $header.data('ui-autocomplete-item', {
            label: '',
            value: ''
          }).attr('aria-disabled', 'true');
          $header.appendTo(ul);

          const that = this;
          $.each(items, function(index, item) {
            that._renderItemData(ul, item);
          });
        };

        instance._renderItem = function(ul, item) {
          return $(`
          <li>
            <div class="autocomplete-row">
              <div class="col-kode">${esc(item.kode || '-')}</div>
              <div class="col-nama">${esc(item.label || item.obat)}</div>
              <div class="col-satuan">${esc(item.satuan || '-')}</div>
              <div class="col-stok">${formatAngka(item.stock, 3)}</div>
              <div class="col-harga">${money(item.harga_umum)}<br><small class="text-success">${money(item.harga_bpjs)}</small></div>
              <div class="col-golongan">${esc(item.golongan || '-')}</div>
              <div class="col-komposisi">${esc(item.komposisi || '-')}</div>
            </div>
          </li>
        `).appendTo(ul);
        };
      }

      row.find('.signa1,.signa2').autocomplete({
        source: signas,
        minLength: 1
      });
    }

    function addNon(item = {}) {
      nonracikIndex++;
      const row = $(`<tr class="detail-row" data-jenis="1">
      <td>${obatInput('non' + nonracikIndex, item)}</td>
      <td><input type="text" inputmode="decimal" class="form-control form-control-sm jumlah format-template-number" value="${esc(templateNumber(item.JUMLAH))}" required></td>
      <td><input class="form-control form-control-sm signa1" value="${esc(item.SIGNA1 || '')}"></td>
      <td><input class="form-control form-control-sm signa2" value="${esc(item.SIGNA2 || '')}"></td>
      <td><select class="form-control form-control-sm rute"><option value="">[Rute]</option>${ruteSelectOptions(item.RUTE)}</select></td>
      <td><select class="form-control form-control-sm etiket">${etiketOptions(item.ETIKET)}</select></td>
      <td class="harga-umum-view text-right">${money(item.HARGA_JUAL)}</td><td class="subtotal-umum-view text-right">${money(item.SUBTOTAL_UMUM)}</td>
      <td class="harga-bpjs-view text-right">${money(item.HARGA_JUAL_BPJS)}</td><td class="subtotal-bpjs-view text-right">${money(item.SUBTOTAL_BPJS)}</td>
      <td><button type="button" class="btn btn-danger btn-xs remove-detail"><i class="fa fa-times"></i></button></td></tr>`);
      $('#nonracik-table tbody').append(row);
      initObat(row);
      calculateEstimates();
    }

    function addRacik(item = {}) {
      racikIndex++;
      let bagianVal = item.BAGIAN_RACIK || item.bagian_racik || '';
      let volumeVal = item.VOLUME_RACIK ?? item.volume_racik ?? '';
      if (!bagianVal && !volumeVal && item.JUMLAH_BAGIAN_VOLUME) {
        const bv = String(item.JUMLAH_BAGIAN_VOLUME).trim();
        if (bv.includes('/')) {
          bagianVal = bv;
        } else {
          volumeVal = bv;
        }
      }
      const row = $(`<tr class="detail-row" data-jenis="2">
      <td><input type="text" inputmode="numeric" class="form-control form-control-sm no-racikan format-template-number" data-decimals="0" value="${esc(templateNumber(item.NO_RACIKAN || 1, 0))}" required></td>
      <td>${obatInput('racik' + racikIndex, item)}</td>
      <td><input class="form-control form-control-sm bagian-racik" value="${esc(bagianVal)}" placeholder="misal: 1/2"></td>
      <td><input inputmode="decimal" class="form-control form-control-sm volume-racik format-template-number" value="${esc(templateNumber(volumeVal))}" placeholder="misal: 5"></td>
      <td><input type="text" inputmode="decimal" class="form-control form-control-sm jumlah-aktual format-template-number" value="${esc(templateNumber(item.JUMLAH_AKTUAL))}" readonly style="background-color:#e9ecef;"></td>
      <td><input type="text" inputmode="decimal" class="form-control form-control-sm jumlah format-template-number" value="${esc(templateNumber(item.JUMLAH))}" required></td>
      <td><input class="form-control form-control-sm bentuk-racikan" value="${esc(item.BENTUK_RACIKAN || '')}" required></td>
      <td><input class="form-control form-control-sm signa1" value="${esc(item.SIGNA1 || '')}"></td>
      <td><input class="form-control form-control-sm signa2" value="${esc(item.SIGNA2 || '')}"></td>
      <td><select class="form-control form-control-sm etiket">${etiketOptions(item.ETIKET)}</select></td>
      <td class="harga-umum-view text-right">${money(item.HARGA_JUAL)}</td><td class="subtotal-umum-view text-right">${money(item.SUBTOTAL_UMUM)}</td>
      <td class="harga-bpjs-view text-right">${money(item.HARGA_JUAL_BPJS)}</td><td class="subtotal-bpjs-view text-right">${money(item.SUBTOTAL_BPJS)}</td>
      <td><button type="button" class="btn btn-danger btn-xs remove-detail"><i class="fa fa-times"></i></button></td></tr>`);
      $('#racik-table tbody').append(row);
      initObat(row);
      calculateEstimates();
    }

    function calculateEstimates() {
      let totalUmum = 0,
        totalBpjs = 0;
      $('.detail-row').each(function() {
        const row = $(this),
          hargaUmum = Number(row.find('.harga-umum').val()) || 0,
          hargaBpjs = Number(row.find('.harga-bpjs').val()) || 0;
        const qty = clearFormatAngka(row.data('jenis') == 2 ? row.find('.jumlah-aktual').val() : row.find('.jumlah').val());
        const subtotalUmum = hargaUmum * qty,
          subtotalBpjs = hargaBpjs * qty;
        totalUmum += subtotalUmum;
        totalBpjs += subtotalBpjs;
        row.find('.harga-umum-view').text(money(hargaUmum));
        row.find('.subtotal-umum-view').text(money(subtotalUmum));
        row.find('.harga-bpjs-view').text(money(hargaBpjs));
        row.find('.subtotal-bpjs-view').text(money(subtotalBpjs));
      });
      $('#estimasi-total-umum').text(money(totalUmum));
      $('#estimasi-total-bpjs').text(money(totalBpjs));
    }

    $(document).on('input change', '.bagian-racik, .volume-racik, .jumlah', function() {
      const row = $(this).closest('tr');
      if (Number(row.data('jenis')) === 2) {
        const bagian = row.find('.bagian-racik').val();
        const volume = clearFormatAngka(row.find('.volume-racik').val());
        const jmlRacikan = clearFormatAngka(row.find('.jumlah').val());
        const autoAktual = typeof hitungJumlahAktualRacik === 'function' ? hitungJumlahAktualRacik(bagian, volume, jmlRacikan) : 0;
        row.find('.jumlah-aktual').val(templateNumber(autoAktual));
        calculateEstimates();
      }
    });

    $(document).on('blur', '.format-template-number:not([readonly])', function() {
      const decimals = Number($(this).data('decimals') ?? 3);
      $(this).val(templateNumber(clearFormatAngka($(this).val()), decimals));
    });

    function toggleType() {
      const resep = $('#type_template').val() === '1';
      $('.resep-field').toggleClass('d-none', !resep);
      $('.tindakan-field').toggleClass('d-none', resep);
      $('#iddokter,#idklinik,#idtindakan').prop('required', false);
    }

    function toggleFilters() {
      const type = $('.filter-type-template').val();
      $('.filter-resep').toggleClass('d-none', type !== '1');
      $('.filter-tindakan').toggleClass('d-none', type !== '2');
      if (type !== '1') $('.filter-iddokter,.filter-idklinik').val('').trigger('change.select2');
      if (type !== '2') $('.filter-idtindakan').val('').trigger('change.select2');
    }

    function resetForm() {
      $('#template-form')[0].reset();
      $('#kode').val('');
      $('#nonracik-table tbody,#racik-table tbody').empty();
      $('#iddokter,#idklinik,#idtindakan').val('').trigger('change');
      toggleType();
      addNon();
    }

    function collectDetails() {
      return $('.detail-row').map(function() {
        const row = $(this),
          jenis = Number(row.data('jenis'));
        const bagian = jenis === 2 ? (row.find('.bagian-racik').val() || '') : '';
        const volume = jenis === 2 ? clearFormatAngka(row.find('.volume-racik').val()) : '';

        return {
          jenis_detail: jenis,
          no_racikan: jenis === 2 ? clearFormatAngka(row.find('.no-racikan').val()) : null,
          idobat: row.find('.idobat').val(),
          nama_obat: row.find('.obat-search').val(),
          jumlah: clearFormatAngka(row.find('.jumlah').val()),
          bagian_racik: jenis === 2 ? bagian : null,
          volume_racik: jenis === 2 ? volume : null,
          jumlah_aktual: jenis === 2 ? clearFormatAngka(row.find('.jumlah-aktual').val()) : null,
          bentuk_racikan: jenis === 2 ? row.find('.bentuk-racikan').val() : null,
          signa1: row.find('.signa1').val(),
          signa2: row.find('.signa2').val(),
          rute: row.find('.rute').val(),
          etiket: row.find('.etiket').val()
        };
      }).get();
    }

    const table = $(tableSelector).DataTable({
      ajax: {
        url: urls.list,
        data: request => {
          request.type = $('.filter-type-template').val();
          request.iddokter = $('.filter-iddokter').val();
          request.idklinik = $('.filter-idklinik').val();
          request.idtindakan = $('.filter-idtindakan').val();
          request.modul = canUseTemplate ? 'resep' : '';
        },
        dataSrc: 'data'
      },
      order: [],
      columns: [{
          data: null,
          render: (_, __, ___, meta) => meta.row + 1
        },
        {
          data: 'TYPE_LABEL'
        },
        {
          data: 'NAMA_LABEL',
          render: esc
        },
        {
          data: 'DOKTER_LABEL'
        },
        {
          data: null,
          render: row => esc(row.TYPE_TEMPLATE == 1 ? row.KLINIK_LABEL : row.TINDAKAN_LABEL)
        },
        {
          data: 'KETERANGAN',
          render: esc
        },
        {
          data: 'ESTIMASI_TOTAL_UMUM',
          className: 'text-right',
          render: value => money(value)
        },
        {
          data: 'ESTIMASI_TOTAL_BPJS',
          className: 'text-right',
          render: value => money(value)
        },
        {
          data: 'KODE',
          orderable: false,
          render: kode => `${canUseTemplate ? `<button class="btn btn-success btn-xs use-template" data-kode="${kode}"><i class="fa fa-check-circle"></i> ${useTemplateLabel}</button> ` : ''}<button class="btn btn-info btn-xs edit-template" data-kode="${kode}"><i class="fa fa-edit"></i></button> <button class="btn btn-danger btn-xs del-template" data-kode="${kode}"><i class="fa fa-times"></i></button>`
        }
      ]
    });
    $('.filter-type-template').on('change', function() {
      toggleFilters();
      table.ajax.reload();
    });
    $('.filter-iddokter,.filter-idklinik,.filter-idtindakan').on('change', () => table.ajax.reload());
    $('#type_template').on('change', toggleType);
    $('#add-nonracik').on('click', () => addNon());
    $('#add-racik').on('click', () => addRacik());
    $(document).on('click', '.remove-detail', function() {
      $(this).closest('tr').remove();
      calculateEstimates();
    });
    $(document).on('input', '.jumlah,.jumlah-aktual', calculateEstimates);
    $('#reset-form').on('click', resetForm);
    $('#template-form').on('submit', async function(event) {
      event.preventDefault();
      const details = collectDetails();
      if (!details.length) return toastr.error('Minimal satu detail obat wajib diisi.');
      if (details.some(row => !row.idobat)) return toastr.error('Pilih nama obat dari daftar pencarian.');
      const body = new FormData(this);
      body.append('details', JSON.stringify(details));
      body.append('modul', canUseTemplate ? 'resep' : '');
      try {
        const response = await fetch(urls.save, {
          method: 'POST',
          body
        });
        const json = await response.json();
        if (!response.ok || !json.status) throw new Error(json.message);
        toastr.success(json.message);
        resetForm();
        table.ajax.reload();
      } catch (error) {
        toastr.error(error.message || 'Template gagal disimpan.');
      }
    });
    $(tableSelector).on('click', '.use-template', async function() {
      try {
        const depo = Number(window._templateResepOptions?.depo || 0);
        const params = new URLSearchParams();
        if (depo) params.set('depo', depo);
        if (canUseTemplate) params.set('modul', 'resep');
        const response = await fetch(urls.detail + '/' + $(this).data('kode') + (params.toString() ? '?' + params : ''));
        const json = await response.json();
        if (!response.ok || !json.status) throw new Error(json.message);
        if (typeof applyTemplateResepToForm !== 'function') throw new Error('Fungsi penerapan template tidak ditemukan.');
        applyTemplateResepToForm(json.data, window._templateResepOptions);
        $('#myModal').modal('hide');
      } catch (error) {
        toastr.error(error.message || 'Template gagal digunakan.');
      }
    });
    $(tableSelector).on('click', '.edit-template', async function() {
      try {
        const response = await fetch(urls.detail + '/' + $(this).data('kode') + (canUseTemplate ? '?modul=resep' : ''));
        const json = await response.json();
        if (!response.ok) throw new Error(json.message);
        const item = json.data;
        resetForm();
        $('#kode').val(item.KODE);
        $('#type_template').val(item.TYPE_TEMPLATE).trigger('change');
        $('#nama_template').val(item.NAMA_TEMPLATE || item.KETERANGAN || '');
        $('#iddokter').val(item.IDDOKTER).trigger('change');
        $('#idklinik').val(item.IDKLINIK).trigger('change');
        $('#idtindakan').val(item.IDTINDAKAN).trigger('change');
        $('#keterangan').val(item.KETERANGAN);
        $('#nonracik-table tbody,#racik-table tbody').empty();
        item.details.forEach(row => Number(row.JENIS_DETAIL) === 1 ? addNon(row) : addRacik(row));
        if (!$('#template-form-card').hasClass('collapsed-card')) return;
        $('#template-form-card [data-card-widget="collapse"]').trigger('click');
      } catch (error) {
        toastr.error(error.message);
      }
    });
    $(tableSelector).on('click', '.del-template', async function() {
      if (!confirm('Nonaktifkan template ini?')) return;
      const body = new FormData();
      body.append('kode', $(this).data('kode'));
      body.append('modul', canUseTemplate ? 'resep' : '');
      try {
        const response = await fetch(urls.del, {
          method: 'POST',
          body
        });
        const json = await response.json();
        if (!response.ok) throw new Error(json.message);
        toastr.success(json.message);
        table.ajax.reload();
      } catch (error) {
        toastr.error(error.message);
      }
    });
    $('.select2').select2({
      width: '100%'
    });
    toggleFilters();
    resetForm();
  })();
</script>
<?php if (!$embeddedTemplate): ?>
<?= $this->endSection() ?>
<?php endif ?>
