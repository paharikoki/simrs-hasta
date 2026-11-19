<div class="container-fluid p-2">
  <div class="d-flex justify-content-between align-items-center mb-2">
    <h5 class="mb-0"><i class="fa fa-prescription-bottle-alt mr-1"></i> Template Obat</h5>
    <a href="<?= base_url('farmasilogistik/template_resep') ?>" target="_blank" rel="noopener noreferrer" class="btn btn-success btn-sm">
      <i class="fa fa-plus-circle mr-1"></i> Tambah Template
    </a>
  </div>
  <?= $this->include('farmasi/datatables/template_resep') ?>
</div>

<script type="text/javascript">
  (() => {
    const tableId = 'browseTemplateTable';
    const filter = $('.template-filters[data-table-id="' + tableId + '"]');

    const syncFilters = () => {
      const type = String(filter.find('.filter-type-template').val() || '');
      filter.find('.filter-resep').toggleClass('d-none', type !== '1');
      filter.find('.filter-tindakan').toggleClass('d-none', type !== '2');
      if (type !== '1') filter.find('.filter-iddokter,.filter-idklinik').val('').trigger('change.select2');
      if (type !== '2') filter.find('.filter-idtindakan').val('').trigger('change.select2');
    };

    const templateFilter = (settings, data, dataIndex) => {
      if (!settings.nTable || settings.nTable.id !== tableId) return true;
      const row = $(settings.aoData[dataIndex].nTr);
      const type = String(filter.find('.filter-type-template').val() || '');
      const dokter = String(filter.find('.filter-iddokter').val() || '');
      const klinik = String(filter.find('.filter-idklinik').val() || '');
      const tindakan = String(filter.find('.filter-idtindakan').val() || '');
      if (type && String(row.data('type')) !== type) return false;
      if (type === '1' && dokter && String(row.data('dokter') || '') !== dokter) return false;
      if (type === '1' && klinik && String(row.data('klinik') || '') !== klinik) return false;
      if (type === '2' && tindakan && String(row.data('tindakan') || '') !== tindakan) return false;
      return true;
    };

    $.fn.dataTable.ext.search.push(templateFilter);
    const table = $('#' + tableId).DataTable({
      processing: true,
      responsive: true,
      autoWidth: false,
      order: [[2, 'asc']],
      pageLength: 10,
      columnDefs: [
        { targets: [0, 8], searchable: false, orderable: false, className: 'text-center' },
        { targets: [6, 7], className: 'text-right' }
      ],
      language: {
        search: 'Cari:',
        searchPlaceholder: 'Nama template, obat, dokter, klinik...',
        emptyTable: 'Belum ada data template aktif.',
        zeroRecords: 'Template tidak ditemukan.'
      },
      drawCallback: function() {
        const api = this.api();
        const start = api.page.info().start;
        api.column(0, { page: 'current' }).nodes().each((cell, index) => cell.innerHTML = start + index + 1);
      }
    });

    filter.find('.select2').select2({ width: '100%' });
    filter.find('select').on('change', function() {
      if ($(this).hasClass('filter-type-template')) syncFilters();
      table.draw();
    });
    syncFilters();

    $('#myModal').one('hidden.bs.modal', function() {
      const index = $.fn.dataTable.ext.search.indexOf(templateFilter);
      if (index !== -1) $.fn.dataTable.ext.search.splice(index, 1);
    });
  })();

  function useSelectedTemplate(templateData) {
    if (typeof applyTemplateResepToForm === 'function') {
      applyTemplateResepToForm(templateData, window._templateResepOptions);
      $('#myModal').modal('hide');
      return;
    }
    alert('Fungsi applyTemplateResepToForm tidak ditemukan.');
  }
</script>
