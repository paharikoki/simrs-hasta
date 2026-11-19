<div class="modal fade" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Nama Dokter :</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
      </div>
      <div class="modal-body">
        <form id="polidokter">
        </form>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-primary">Simpan</button>
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</div>

<?= $this->section('add_script') ?>
<!-- <script>
  $(document).ready(function() {
    // Handler for opening the modal
    $.ajax({
        url: "<?= base_url('master/getdatapolidokter') ?>",
        type: "POST",
        dataType: "json",
        success: function (response) {
            var formHtml = '';
            response.forEach(function(item) {
                formHtml += '<div class="form-check">';
                formHtml += '<input class="form-check-input" type="checkbox" name="dokter_ids[]" value="' + item.id + '" id="dokter_' + item.id + '">';
                formHtml += '<label class="form-check-label" for="dokter_' + item.id + '">' + item.name + '</label>';
                formHtml += '</div>';
            });
            $('#polidokter').html(formHtml);
        },
        error: function(xhr) {
            console.log(xhr.responseText);
        }
    });
  });
</script> -->
<script>
        // Delegated handler to open edit form into whichever modal exists (#exampleModal or #myModal)
        $(document).on('click', '.open-example-modal', function(e){
        e.preventDefault();
        console.log('.open-example-modal clicked');
        var enc = $(this).data('enc');
        if (!enc) {
            console.warn('open-example-modal: missing data-enc');
            return;
        }
        var url = '<?= base_url('master/datadokter') ?>?mod=edit&id=' + enc;

        // prefer #exampleModal if present on page, otherwise use global #myModal
        var $modal = $('#exampleModal');
        if (!$modal || $modal.length === 0) $modal = $('#myModal');
        if (!$modal || $modal.length === 0) {
            console.error('No modal element found to load content');
            return;
        }
        $modal.find('.modal-title').text('Edit Dokter');
        $modal.find('.modal-body').html('<img src="<?= IMG_URL ?>loading_1.gif">');
        $modal.find('.modal-body').load(url, function(response, status){
            if (status === 'error') {
            $modal.find('.modal-body').html('<div class="text-danger">Error loading content</div>');
            }
        });
        $modal.modal('show');
        });
        // Open the view-local example modal and populate poli checkboxes
        $(document).on('click', '.open-local-modal', function(e){
        e.preventDefault();
        console.log('.open-local-modal clicked');
        var dokterId = $(this).data('id');
        var dokterName = $(this).data('name') || '';
        var idpoli = $(this).data('idpoli') || '';
        console.log('Dokter ID:', dokterId, 'Name:', dokterName, 'ID Poli:', idpoli);
        var $modal = $('#exampleModal');
        if (!$modal || $modal.length === 0) $modal = $('#myModal');
        if (!$modal || $modal.length === 0) {
          console.error('No modal found to show local content');
          return;
        }
        $modal.find('.modal-title').text('Nama Dokter: ' + dokterName);
        // set dokter_id hidden input
        var $form = $modal.find('form#polidokter');
        $form.html('<input type="hidden" name="dokter_id" value="' + dokterId + '">');
        $form.append('<div class="text-muted">Loading poli list...</div>');
        $modal.modal('show');

        // Fetch poli list (handle different response shapes)
        $.ajax({
          url: '<?= base_url('master/getdatapolidokter') ?>',
          type: 'POST',
          dataType: 'json'
        }).done(function(response){
          console.log('Poli data response:', response);
          var rows = response;
          if (!rows) rows = [];
          if (response.resultArray && Array.isArray(response.resultArray) && response.resultArray.length) rows = response.resultArray;
          if (response.rowData && Array.isArray(response.rowData) && response.rowData.length) rows = response.rowData;
          // normalize to array of items
          if (!Array.isArray(rows)) {
            // maybe wrapped object, try to find array property
            for (var k in response) {
              if (Array.isArray(response[k])) { rows = response[k]; break; }
            }
          }

          var html = '';
          if (!rows || rows.length === 0) {
            html = '<div class="text-muted">No poli found.</div>';
          } else {
            rows.forEach(function(item, idx){
              var id = item.ID || item.id || item.Id || item.id_poli || item.KODE || idx;
              var name = item.NAMA || item.nama || item.NAME || item.name || item.TEXT || ('Poli ' + id);
              var fid = 'poli_' + id;
              var checked = (idpoli == id) ? 'checked' : '';
              html += '<div class="form-check">';
              html += '<input class="form-check-input" type="radio" name="poli_ids" value="' + id + '" id="' + fid + '" ' + checked + '>';
              html += '<label class="form-check-label" for="' + fid + '">' + $('<div/>').text(name).html() + '</label>';
              html += '</div>';
            });
          }
          $form.html('<input type="hidden" name="dokter_id" value="' + dokterId + '">');
          $form.append(html);
        }).fail(function(xhr){
          console.error('Error fetching poli list', xhr.status, xhr.responseText);
          $form.html('<div class="text-danger">Error loading poli list</div>');
        });
        });

        // Handle save action from modal footer primary button
        $(document).on('click', '#exampleModal .btn-primary', function(e){
          e.preventDefault();
          var $modal = $('#exampleModal');
          if (!$modal.length) $modal = $('#myModal');
          var data = $modal.find('form#polidokter').serialize();
          console.log('Saving poli selection:', data);
          $.post('<?= base_url('master/save_polidokter') ?>', data, function(res){
            console.log('Save response:', res);
            if (res && res.success) {
              $modal.modal('hide');
              toastr.success('Berhasil disimpan');
              // Reload the DataTable if it exists
              if (typeof otable !== 'undefined' && otable) {
                otable.ajax.reload();
              }
            } else {
              toastr.error('Save failed');
            }
          }, 'json').fail(function(xhr){
            console.error('Save error', xhr.responseText);
            toastr.error('Save error');
          });
        });
    </script>
    <?= $this->endSection() ?>