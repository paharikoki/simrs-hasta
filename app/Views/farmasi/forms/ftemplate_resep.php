<section id="adddata" class="content">
  <div class="card card-outline card-secondary collapsed-card" id="template-form-card">
    <div class="card-header">
      <h3 class="card-title font-weight-bold">
        <a data-card-widget="collapse" style="cursor:pointer"><i class="fa fa-plus"></i> Form Template</a>
      </h3>
      <?= card_element_1() ?>
    </div>
    <div class="card-body">
      <form id="template-form">
        <input type="hidden" name="kode" id="kode">
        <div class="row">
          <div class="col-md-2 form-group">
            <label>Tipe Template</label>
            <select name="type_template" id="type_template" class="form-control form-control-sm select2" required>
              <?php foreach ($types as $index => $label): ?><option value="<?= $index ?>"><?= esc($label) ?></option><?php endforeach ?>
            </select>
          </div>
          <div class="col-md-3 form-group">
            <label>Nama Template <span class="text-danger">*</span></label>
            <input type="text" name="nama_template" id="nama_template" class="form-control form-control-sm" placeholder="Contoh: Paket Hipertensi" required maxlength="255">
          </div>
          <div class="col-md-2 form-group resep-field">
            <label>Dokter</label>
            <select name="iddokter" id="iddokter" class="form-control form-control-sm select2">
              <option value="">[Pilih Dokter]</option>
              <?php foreach ($dokters as $row): ?><option value="<?= $row['ID'] ?>"><?= esc($row['fullname']) ?></option><?php endforeach ?>
            </select>
          </div>
          <div class="col-md-2 form-group resep-field">
            <label>Klinik</label>
            <select name="idklinik" id="idklinik" class="form-control form-control-sm select2">
              <option value="">[Pilih Klinik]</option>
              <?php foreach ($kliniks as $row): ?><option value="<?= $row['ID'] ?>"><?= esc($row['NAMA']) ?></option><?php endforeach ?>
            </select>
          </div>
          <div class="col-md-4 form-group tindakan-field d-none">
            <label>Tindakan</label>
            <select name="idtindakan" id="idtindakan" class="form-control form-control-sm select2">
              <option value="">[Pilih Tindakan]</option>
              <?php foreach ($tindakans as $row): ?><option value="<?= $row['ID'] ?>"><?= esc($row['NAMA_TARIF']) ?></option><?php endforeach ?>
            </select>
          </div>
          <div class="col-md-3 form-group">
            <label>Keterangan Catatan</label>
            <input type="text" name="keterangan" id="keterangan" class="form-control form-control-sm" placeholder="Catatan tambahan (opsional)" maxlength="2000">
          </div>
        </div>

        <div class="d-flex justify-content-between align-items-center mb-2">
          <strong>Detail Nonracik</strong>
          <button type="button" class="btn btn-primary btn-sm" id="add-nonracik"><i class="fa fa-plus"></i> Obat Nonracik</button>
        </div>
        <div class="table-responsive">
          <table class="table table-sm table-bordered" id="nonracik-table">
            <thead class="bg-info">
              <tr>
                <th>Nama Obat</th>
                <th width="9%">Jumlah</th>
                <th>Signa 1</th>
                <th>Signa 2</th>
                <th>Rute</th>
                <th>Etiket</th>
                <th>Harga Umum</th>
                <th>Subtotal Umum</th>
                <th>Harga BPJS</th>
                <th>Subtotal BPJS</th>
                <th width="4%"></th>
              </tr>
            </thead>
            <tbody></tbody>
          </table>
        </div>

        <div class="d-flex justify-content-between align-items-center mt-3 mb-2">
          <strong>Detail Racik</strong>
          <button type="button" class="btn btn-primary btn-sm" id="add-racik"><i class="fa fa-plus"></i> Komposisi Racik</button>
        </div>
        <div class="table-responsive">
          <table class="table table-sm table-bordered" id="racik-table">
            <thead class="bg-info">
              <tr>
                <th width="6%">No Racik</th>
                <th>Nama Obat</th>
                <th width="8%">Bagian</th>
                <th width="8%">Volume</th>
                <th width="9%">Jumlah Aktual</th>
                <th width="9%">Jumlah Racikan</th>
                <th>Bentuk Racikan</th>
                <th>Signa 1</th>
                <th>Signa 2</th>
                <th>Etiket</th>
                <th>Harga Umum</th>
                <th>Subtotal Umum</th>
                <th>Harga BPJS</th>
                <th>Subtotal BPJS</th>
                <th width="4%"></th>
              </tr>
            </thead>
            <tbody></tbody>
          </table>
        </div>

        <div class="text-right border-top pt-2 mt-2">
          <strong>Estimasi Total Umum: <span id="estimasi-total-umum" class="text-primary" style="font-size:1.25rem">Rp 0</span></strong><br>
          <strong>Estimasi Total BPJS: <span id="estimasi-total-bpjs" class="text-success" style="font-size:1.25rem">Rp 0</span></strong><br>
          <small class="text-muted">Menggunakan harga jual Umum dan BPJS terbaru; estimasi tidak disimpan dalam template.</small>
        </div>
        <button type="submit" class="btn btn-success btn-sm mt-2"><i class="fa fa-save"></i> Simpan</button>
        <button type="button" class="btn btn-default btn-sm mt-2" id="reset-form">Batal / Baru</button>
      </form>
    </div>
  </div>
</section>