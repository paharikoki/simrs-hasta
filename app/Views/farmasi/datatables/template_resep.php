<?php
$templateModul = (string) ($modul ?? '');
$canUseTemplate = $templateModul === 'resep';
$templateRows = $templates ?? [];
$activeType = (int) ($typeFilter ?? 0);
$activeDokter = (int) ($dokterFilter ?? 0);
$activeKlinik = (int) ($klinikFilter ?? 0);
$activeTindakan = (int) ($tindakanFilter ?? 0);
$tableId = $canUseTemplate ? 'browseTemplateTable' : 'data';
?>
<div class="row mb-3 template-filters" data-table-id="<?= $tableId ?>">
  <div class="col-md-2 form-group mb-0">
    <label>Filter Tipe Template</label>
    <select class="form-control form-control-sm select2 filter-type-template">
      <option value="">[Semua Tipe]</option>
      <?php foreach ($types as $index => $label): ?><option value="<?= $index ?>" <?= $activeType === (int) $index ? 'selected' : '' ?>><?= esc($label) ?></option><?php endforeach ?>
    </select>
  </div>
  <div class="col-md-3 form-group mb-0 filter-resep <?= $activeType === 1 ? '' : 'd-none' ?>">
    <label>Filter Dokter</label>
    <select class="form-control form-control-sm select2 filter-iddokter">
      <option value="">[Semua Dokter]</option>
      <?php foreach ($dokters as $key => $row): $id = is_array($row) ? $row['ID'] : $key; $label = is_array($row) ? ($row['fullname'] ?? '') : $row; ?>
        <option value="<?= $id ?>" <?= $activeDokter === (int) $id ? 'selected' : '' ?>><?= esc($label) ?></option>
      <?php endforeach ?>
    </select>
  </div>
  <div class="col-md-3 form-group mb-0 filter-resep <?= $activeType === 1 ? '' : 'd-none' ?>">
    <label>Filter Klinik</label>
    <select class="form-control form-control-sm select2 filter-idklinik">
      <option value="">[Semua Klinik]</option>
      <?php foreach ($kliniks as $key => $row): $id = is_array($row) ? $row['ID'] : $key; $label = is_array($row) ? ($row['NAMA'] ?? '') : $row; ?>
        <option value="<?= $id ?>" <?= $activeKlinik === (int) $id ? 'selected' : '' ?>><?= esc($label) ?></option>
      <?php endforeach ?>
    </select>
  </div>
  <div class="col-md-4 form-group mb-0 filter-tindakan <?= $activeType === 2 ? '' : 'd-none' ?>">
    <label>Filter Tindakan</label>
    <select class="form-control form-control-sm select2 filter-idtindakan">
      <option value="">[Semua Tindakan]</option>
      <?php foreach ($tindakans as $key => $row): $id = is_array($row) ? $row['ID'] : $key; $label = is_array($row) ? ($row['NAMA_TARIF'] ?? '') : $row; ?>
        <option value="<?= $id ?>" <?= $activeTindakan === (int) $id ? 'selected' : '' ?>><?= esc($label) ?></option>
      <?php endforeach ?>
    </select>
  </div>
</div>

<div class="table-responsive">
  <table id="<?= $tableId ?>" class="table table-bordered table-striped table-hover" width="100%">
    <thead class="bg-gradient-cyan">
      <tr>
        <th>No</th><th>Tipe</th><th>Nama Template</th><th>Dokter</th><th>Klinik / Tindakan</th>
        <th>Keterangan</th><th>Estimasi Umum</th><th>Estimasi BPJS</th><th>Aksi</th>
      </tr>
    </thead>
    <tbody>
      <?php if ($canUseTemplate): foreach ($templateRows as $idx => $tpl): $jsonTpl = htmlspecialchars(json_encode($tpl), ENT_QUOTES, 'UTF-8'); ?>
        <tr data-type="<?= $tpl['TYPE_TEMPLATE'] ?>" data-dokter="<?= $tpl['IDDOKTER'] ?>" data-klinik="<?= $tpl['IDKLINIK'] ?>" data-tindakan="<?= $tpl['IDTINDAKAN'] ?>">
          <td><?= $idx + 1 ?></td>
          <td><?= esc($tpl['TYPE_LABEL']) ?></td>
          <td><?= esc($tpl['NAMA_LABEL']) ?></td>
          <td><?= esc($tpl['DOKTER_LABEL'] ?: '-') ?></td>
          <td><?= esc($tpl['TYPE_TEMPLATE'] == 1 ? ($tpl['KLINIK_LABEL'] ?: '-') : ($tpl['TINDAKAN_LABEL'] ?: '-')) ?></td>
          <td><?= esc($tpl['KETERANGAN'] ?? '') ?></td>
          <td class="text-right">Rp <?= number_format($tpl['ESTIMASI_TOTAL_UMUM'], 0, ',', '.') ?></td>
          <td class="text-right">Rp <?= number_format($tpl['ESTIMASI_TOTAL_BPJS'], 0, ',', '.') ?></td>
          <td class="text-center"><button type="button" class="btn btn-success btn-sm btn-use-template" onclick='useSelectedTemplate(<?= $jsonTpl ?>)'><i class="fa fa-check-circle mr-1"></i> Gunakan Resep</button></td>
        </tr>
      <?php endforeach; endif ?>
    </tbody>
  </table>
</div>
