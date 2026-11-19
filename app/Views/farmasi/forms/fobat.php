<?php
$output = '';
if (($this->request->getGet('mod') == 'edit' || $this->request->getGet('mod') == 'copy') && $this->request->getGet('id')) {
    $isCopy = $this->request->getGet('mod') == 'copy';
    $judul = $isCopy ? '<i class="fa fa-copy"></i> Copy (Tambah Baru)' : '<i class="fa fa-edit"></i> Edit';
    $card_element =  $isCopy ? card_element_1() : card_element();
    $collapse = '';
    $idGet = enc_dec(2, $this->request->getGet('id'));
    $q = $this->mfarmasi->qobat($idGet, $addwhere = '');
    if (count($q->getResult()) > 0) {
        $row = $q->getResultArray();
        $id = $isCopy ? '' : $row[0]['ID'];
        $kode = $row[0]['KODE_OBAT'];
        $kodebpjs = $row[0]['KODEBPJS_OBAT'];
        $minstok = $row[0]['MINSTOK'];
        $maxstok = $row[0]['MAXSTOK'];
        $nama = $row[0]['NAMA_OBAT'] . ($isCopy ? ' - COPY' : '');
        $idkategori = $row[0]['IDKATEGORI_BARANG'];
        $idjenis = $row[0]['IDJENIS'];
        $idgolongan = $row[0]['IDGOLONGAN'];
        $idterapi = $row[0]['IDKELOMPOK_TERAPI'];
        $pareto = $row[0]['KATEGORI_PARETO'];
        $idbentuk = $row[0]['IDBENTUK'];
        $idprodusen = $row[0]['IDPROD'];
        $idasal = $row[0]['IDASAL_BARANG'];
        $isisatuan = $row[0]['ISI_SATUAN'];
        $idsatuan = $row[0]['SATUAN'];
        $idsatuanbesar = $row[0]['SATUAN_BESAR'];
        $volume = $row[0]['VOLUME'];
        $satuanvolume = $row[0]['SATUAN_VOLUME'];
        $keterangan = $row[0]['KETERANGAN'];
        $formularium = $row[0]['FORMULARIUM'];
        $statusobat = $row[0]['STATUS_OBAT'];
        $peruntukan = $row[0]['PERUNTUKAN'];
        $het = $row[0]['HET'];
        $het = number_format($het, 2, ',', '.');;
        $supplier = $row[0]['IDSUPPLIER'];
        $dataSupplier = explode('#', $supplier);
        $komposisi = $row[0]['KOMPOSISI'];
        $dataKomposisi = explode(', ', $komposisi);
        $is_repacking = $row[0]['IS_REPACKING'] ?? 0;
    }
} else {
    $judul = '<i class="fa fa-plus"></i> Add';
    $card_element =  card_element_1();
    $id = $kode = $kodebpjs = $minstok = $maxstok = $nama = $idkategori = $idjenis = $idgolongan = $idterapi = $pareto = $idbentuk = $idprodusen = $idasal = $isisatuan = $idsatuan = $idsatuanbesar = $volume = $satuanvolume = $keterangan = $formularium = $statusobat = $peruntukan = $het = $supplier = $komposisi = '';
    $is_repacking = 0;
    $collapse = 'collapsed-card';
}


$output .= '<section id="adddata" class="content">
    <div class="card ' . $collapse . ' card-outline card-secondary">
    <div class="card-header">
        <h3 class="card-title font-weight-bold"><a data-card-widget="collapse" style="cursor:pointer;">' . $judul . '</a></h3>
        ' . $card_element . '
    </div>
    <div class="card-body">
        <form role="form" name="myform1" id="myform1" method="post">
        <div class="row match-height pb-2">
            <div class="col-lg-6 col-md-6">
            ' . text_('txtnama', $nama, '50', 'required', '[Nama Obat]') . '
            ' . hidden_('txtID', $id) . '
                </div>
            <div class="col-lg-2 col-md-2">
            ' . text_('txtkode', $kode, '100', '', '[Kode Obat]') . '
            </div>
            <div class="col-lg-2 col-md-2">
            ' . $this->helper->text_readonly('txtkodebpjs', $kodebpjs, '100', '', '[Kode BPJS]') . '
            </div>
            <div class="col-lg-1 col-md-1">
            <input type="number" class="form-control form-control-sm" name="txtminstok" placeholder="[Minimal Stok]" id="txtminstok" maxlength="200" value="' . $minstok . '">
            </div>
            <div class="col-lg-1 col-md-1">
            <input type="number" class="form-control form-control-sm" name="txtmaxstok" placeholder="[Maxsimal Stok]" id="txtminstok" maxlength="200" value="' . $maxstok . '">
            </div>
        </div>
        <div class="row match-height pb-2">
            <div class="col-lg-3 col-md-3">
            ' . $this->simrs->get_kategoribarang($idkategori) . '
            </div>
            <div class="col-lg-3 col-md-3">
            ' . $this->helper->select_keyval('seljenisobat', $idjenis, jenis_obat(), 'select2', 'Jenis Obat') . '
            </div>
            <div class="col-lg-3 col-md-3">
            ' . $this->simrs->get_golonganobat($idgolongan, 'selgolonganobat', 0) . '
            </div>
            <div class="col-lg-3 col-md-3">
            ' . $this->helper->select_keyval('selbentukobat', $idbentuk, bentuk_obat(), 'select2', 'Bentuk Obat') . '
            </div>
        </div>
        <div class="row match-height pb-2">
            <div class="col-lg-3 col-md-3">
            ' . $this->simrs->get_satuabesarnobat($idsatuanbesar, 1) . '	
            </div>
            <div class="col-lg-3 col-md-3">
            <div class="row">
                <div class="col-lg-7 col-md-7">' . $this->simrs->get_satuanobat($idsatuan, 1) . '	</div>
                <div class="col-lg-5 col-md-5">' . text_number('txtisisatuan', $isisatuan, '10', 'required', '[Isi]') . ' </div>
            </div>
            </div>
            <div class="col-lg-3 col-md-3">
            <div class="row">
                <div class="col-lg-7 col-md-7">' . select_('selsatuanvolume', $satuanvolume, satuan_volume(), 'select2', 'Satuan Volume') . ' </div>
                <div class="col-lg-5 col-md-5">' . text_number('txtvolume', $volume, '10', '', '[Volume]') . ' </div>
            </div>
            </div>
            <div class="col-lg-3 col-md-3">' . $this->simrs->get_kelompokterapiobat($idterapi, 0) . '</div>
        </div>
        <div class="row match-height pb-2">
            <div class="col-lg-3 col-md-3">
            ' . $this->simrs->get_produsen($idprodusen, 1) . '
            </div>
            <div class="col-lg-3 col-md-3">
            ' . $this->helper->select_keyval('selasalbarang', $idasal, asal_barang(), 'select2 required', 'Asal Barang') . '
            </div>
            <div class="col-lg-3 col-md-3">
            ' . $this->helper->select_keyval('selpareto', $pareto, $this->helper->pareto(), 'select2 required', 'Kategori Pareto') . '
            </div>
            <div class="col-lg-3 col-md-3">
            ' . text_('txthet', $het, '100', '', 'Harga Eceran Tertinggi') . '
            </div>
        </div>
        <div class="row match-height pb-2">
            <div class="col-lg-6 col-md-6">
            ' . textarea_('txtketerangan', $keterangan, '255', '', '[Catatan / Keterangan]') . '
            </div>
        </div>
        <div class="row match-height pb-2">
        <div class="col-lg-3 col-md-3">
            <table class="table table-bordered">
                <tr>
                    <td>Formularium</td>
                </tr>
                <tr>
                    <td>' . $this->helper->checkbox_('formulariumobat[]', $formularium, formularium_obat(), '') . '</td>
                </tr>
            </table>
        </div>
        <div class="col-lg-3 col-md-3">
            <table class="table table-bordered">
                <tr>
                    <td>Status Obat</td>
                </tr>
                <tr>
                    <td>' . $this->helper->checkbox_('statusobat[]', $statusobat, status_obat(), 'required') . '</td>
                </tr>
            </table>
        </div>
        <div class="col-lg-3 col-md-3">
            <table class="table table-bordered">
                <tr>
                    <td>Peruntukan</td>
                </tr>
                <tr>
                    <td>' . $this->helper->checkbox_('peruntukanobat[]', $peruntukan, $this->simrs->peruntukan_obat(), 'required') . '</td>
                </tr>
            </table>
        </div>
        <div class="col-lg-3 col-md-3">
            <table class="table table-bordered">
                <tr>
                    <td>Repacking</td>
                </tr>
                <tr>
                    <td>
                        <div class="custom-control custom-checkbox pt-1 pb-1">
                            <input type="checkbox" class="custom-control-input" id="chkIsRepacking" name="chkIsRepacking" value="1" ' . ($is_repacking == '1' ? 'checked' : '') . '>
                            <label class="custom-control-label font-weight-normal" for="chkIsRepacking">Barang Hasil Repacking</label>
                        </div>
                    </td>
                </tr>
            </table>
        </div>
        </div>
        <div class="row match-height pb-2">
        <div class="col-lg-6 col-md-6">
            <!-- Komposisi Obat  -->
            <table class="table table-bordered">
                <td colspan="5">
                    Komposisi Obat <button class="btn btn-primary btn-sm" type="button"
                        id="addRow">Add</button>
                </td>
                <tr>
                    <td width="5%"></td>
                    <td width="50%">Zat Kesediaan</td>
                    <td width="20%">Jumlah</td>
                    <td width="25%">Satuan</td>
                    <td width="5%">Aksi</td>
                </tr>
                <tbody id="komposisiTable">';
                    if ($komposisi == null) { 
                        $output .= '<tr class="items-komposisi">
                            <td class="row-number">1.</td>
                            <td><input type="text" class="form-control form-control-sm" 
                                placeholder="Zat Kesediaan" name="nama_komposisi[]" data-id="1">
                            </td>
                            <td><input type="number" class="form-control form-control-sm" name="jml_komposisi[]"></td>
                            <td><input type="text" class="form-control form-control-sm" name="satuan_komposisi[]"></td>
                            <td class="text-center">
                                <button class="btn btn-danger btn-sm remove-komposisi-row" type="button"><i class="fa fa-times"></i></button>
                            </td>
                        </tr>';
                    } else {
                        $rowCount = 1;
                        foreach ($dataKomposisi as $komposisi) {
                            $dtKomposisi = $this->helper->pisahkanZat($komposisi);
                            $output .= '<tr class="items-komposisi">
                                <td class="row-number">'. $rowCount .'.</td>
                                <td><input type="text" class="form-control form-control-sm"
                                    placeholder="Zat Kesediaan" name="nama_komposisi[]" value="'. $dtKomposisi[0] .'" data-id="'. $rowCount .'">
                                </td>
                                <td><input type="text" class="form-control form-control-sm" name="jml_komposisi[]"
                                        value="'. $dtKomposisi[1] .'"></td>
                                <td><input type="text" class="form-control form-control-sm" name="satuan_komposisi[]"
                                        value="'. $dtKomposisi[2] .'"></td>
                                <td class="text-center">
                                    <button class="btn btn-danger btn-sm remove-komposisi-row" type="button"><i class="fa fa-times"></i></button>
                                </td>
                            </tr>';
                            $rowCount++;
                        }
                    }
                $output .= '</tbody>
            </table>
        </div>
        <div class="col-lg-6 col-md-6">
            <!-- Supplier  -->
            <table class="table table-bordered">
                <td colspan="3">
                    Supplier Obat <button class="btn btn-primary btn-sm" type="button"
                        id="addRowSupplier">Add</button>
                </td>
                <tr>
                    <td width="5%"></td>
                    <td width="90%">Nama Supplier</td>
                    <td width="5%">Aksi</td>
                </tr>
                <tbody id="supplierTable">';
                    if ($supplier == null) { 
                        $output .= '<tr class="items-supplier">
                            <td class="supplier-row-number">1.</td>
                            <td>'. $this->simrs->get_suppliers() .'</td>
                            <td class="text-center">
                                <button class="btn btn-danger btn-sm remove-supplier-row" type="button"><i class="fa fa-times"></i></button>
                            </td>
                        </tr>';
                    } else {
                        $rowCountSupplier = 1;
                        foreach ($dataSupplier as $supplier) {
                            
                            $output .= '<tr class="items-supplier">
                                <td class="supplier-row-number">'. $rowCountSupplier .'.</td>
                                <td>'. $this->simrs->get_suppliers($supplier) .'</td>
                                <td class="text-center">
                                    <button class="btn btn-danger btn-sm remove-supplier-row" type="button"><i class="fa fa-times"></i></button>
                                </td>
                            </tr>';
                            $rowCountSupplier++;
                        }
                    }
                $output .= '</tbody>
            </table>
        </div>
        </div>
        <div class="row match-height pt-2">
            <div class="col-lg-3 col-md-3">
            ' . btn_submit_small() . '
            </div>
        </div>
        </form>
        <div id="hasilsimpan" class="mt-1"></div>
    </div>
    </div>
</section>';
echo $output;
?>
<script>
$(function() {
    let rowCount = $('.items-komposisi').length;
    refreshKomposisiRows();
    $("#addRow").click(function() {
        rowCount++;
        let newRow = `
                <tr class="items-komposisi">
                    <td class="row-number">${rowCount}.</td>
                    <td>
                        <input type="text" class="form-control form-control-sm required" name="nama_komposisi[]" placeholder="Zat Kesediaan" data-id="${rowCount}">
                        <input type="hidden" name="id_komposisi[]">
                    </td>
                    <td><input type="number" class="form-control form-control-sm required" name="jml_komposisi[]"></td>
                    <td><input type="text" class="form-control form-control-sm required" name="satuan_komposisi[]"></td>
                    <td class="text-center">
                        <button class="btn btn-danger btn-sm remove-komposisi-row" type="button"><i class="fa fa-times"></i></button>
                    </td>
                </tr>
            `;
        $("#komposisiTable").append(newRow);
        refreshKomposisiRows();
    });
    $(document).on('click', '.remove-komposisi-row', function() {
        if ($('.items-komposisi').length <= 1) {
            alert("Minimal 1 baris");
            return;
        }
        $(this).closest('.items-komposisi').remove();
        refreshKomposisiRows();
    });
    let rowCountSupplier = $('.items-supplier').length;
    refreshSupplierRows();
    $("#addRowSupplier").click(function() {
        rowCountSupplier++;
        let newRow = `
                <tr class="items-supplier">
                    <td class="supplier-row-number">${rowCountSupplier}.</td>
                    <td>
                        <?php echo $this->simrs->get_suppliers(); ?>
                    </td>
                    <td class="text-center">
                        <button class="btn btn-danger btn-sm remove-supplier-row" type="button"><i class="fa fa-times"></i></button>
                    </td>
                </tr>
            `;
        $("#supplierTable").append(newRow);
        refreshSupplierRows();
    });
    $(document).on('click', '.remove-supplier-row', function() {
        if ($('.items-supplier').length <= 1) {
            alert("Minimal 1 baris");
            return;
        }
        $(this).closest('.items-supplier').remove();
        refreshSupplierRows();
    });
    document.getElementById("txthet").addEventListener('input', function(e) {
        let angka = e.target.value.replace(/[^0-9]/g, '');
        e.target.value = angka.replace(/\B(?=(\d{3})+(?!\d))/g, ".");
    });
});
function refreshKomposisiRows() {
    const rowCount = $('.items-komposisi').length;
    $('.items-komposisi').each(function(index) {
        const id = index + 1;
        $(this).find('.row-number').text(id + '.');
        $(this).find('input[name="nama_komposisi[]"]').attr('data-id', id).data('id', id);
    });
    $('.remove-komposisi-row').prop('disabled', rowCount <= 1);
}
function refreshSupplierRows() {
    const rowCountSupplier = $('.items-supplier').length;
    $('.items-supplier').each(function(index) {
        $(this).find('.supplier-row-number').text((index + 1) + '.');
    });
    $('.remove-supplier-row').prop('disabled', rowCountSupplier <= 1);
}
</script>
