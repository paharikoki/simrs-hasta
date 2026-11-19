<?php
$output = '';
if ($this->request->getGet('mod') === 'edit' && $this->request->getGet('id')) {
    $judul = '<i class="fa fa-edit"></i> Edit';
    $collapse = ''; $card_element =  card_element();
    $id = enc_dec(2, $this->request->getGet('id'));
    
    $q = $this->mreg->qbill_lainnya($id);
    if ($q->getNumRows() > 0) {
        $row = $q->getResult('array');
        $id = $row[0]['ID'];
        $petugas_kasir = $row[0]['IDPETUGAS'];
        $NAMA = $row[0]['NAMA'];
        $ALAMAT = $row[0]['ALAMAT'];
        $TELP = $row[0]['TELP'];
        $NOTRX = $row[0]['NOTRX'];
        $TGL = date_empty_1970(dateformatindo($row[0]['TGLBAYAR'],92));
        $BAYAR_DENGAN_CARA = trim($row[0]['BAYAR_DENGAN_CARA']);
        $TOTTARIFRS = $row[0]['TOTTARIFRS'];
        $JMLBAYAR = $row[0]['JMLBAYAR'];
        $JUMLAH_UANG_PASIEN = $row[0]['JUMLAH_UANG_PASIEN'];
        $JUMLAH_UANG_KEMBALIAN = $row[0]['JUMLAH_UANG_KEMBALIAN'];
        $BAYAR_NAMA_BANK = $row[0]['BAYAR_NAMA_BANK'];
        $BAYAR_NO_KARTU = $row[0]['BAYAR_NO_KARTU'];
        $BAYAR_ADMIN_BANK = $row[0]['BAYAR_ADMIN_BANK'];
        $CATATAN = $row[0]['CATATAN'];
        $CREATED_BY = $row[0]['CREATED_BY'];
        $CREATED_DATE = $row[0]['CREATED_DATE'];
        $CATATAN = $row[0]['CATATAN'];
        $STATUS = $row[0]['STATUS'];
    }

   
} else {
    $judul = '<i class="fa fa-plus"></i> Add';  $card_element =  card_element_1();
    $id = $NOTRX = ''; 
    $petugas_kasir = session()->get('idp');
     $TOTTARIFRS = 0;
    $TGL = date('d-m-Y H:i');
    $collapse = 'collapsed-card';
}
?>
<section class="content">
   <div class="card <?=$collapse?> card-outline card-secondary">
    <div class="card-header">
      <h3 class="card-title font-weight-bold"><a data-card-widget="collapse" style="cursor:pointer;"><?=$judul?></a></h3>
      <?=$card_element?>
    </div>
    <div class="card-body">
   <form role="form" name="myform1" id="myform1" method="post" action="<?= base_url('pembayaran/bill_lainnya_save') ?>">
      <div class="row match-height pb-2">
        <div class="col-2">
          <?=text_datetime('txttgl',@$TGL,'20','required','[Tgl Trx]')?>
          <?=hidden_('txtID',@$id) ?>
          <?=hidden_('txtnotrx',@$NOTRX) ?>
        </div>
        <div class="col-3">
         <?=text_('txtnama', @$NAMA, '255', 'required','[Nama Customer]') ?>
        </div>
        <div class="col-3">
            <?=text_('txtalamat', @$ALAMAT, '255', '','[Alamat]') ?>
        </div>
        <div class="col-2">
            <?=text_('txttelp', @$TELP, '255', 'required','[Telp]') ?>
        </div>
        <div class="col-2">
          <?php
          echo $this->simrs->get_karyawan_group(@$petugas_kasir, 1,'3','selkasir');
          ?>
        </div>
      </div>  
     
        <table class="table table-bordered table-stripped table-hover" id="data_add" width="100%">                                    
        <thead>
        <tr class="bg-gradient-lightblue">
        <th width="5%"></th>
        <th width="40%">Nama Tindakan</th>
        <th width="10%">Qty</th>
        <th width="10%">Tarif</th>
        <th width="10%">Subtotal</th>

        </tr>
        </thead>

        <tbody>
        <?php
        $qtarif = $this->db->query("select * from v_tarif_lain order by NAMA_TARIF asc");
        // ambil data detail hanya jika mode edit
$detail = [];
if ($this->request->getGet('mod') == 'edit') {
    $qbd = $this->mreg->qbill_lainnya_detail($this->request->getGet('notrx'));
    foreach ($qbd->getResultArray() as $rbd) {
        $detail[$rbd['IDTARIF']] = $rbd; 
    }
    //print_r($detail);
}

        foreach ($qtarif->getResultArray() as $rtarif) :

    $checked = '';
    $qty = 1;
    $subtotal = 0;

    if (isset($detail[$rtarif['ID']])) {
        $checked = 'checked';
        $qty = $detail[$rtarif['ID']]['QTY'];
        $subtotal = $qty * $this->simrs->get_tarif_nominal($rtarif['ID'],1);
    }

        ?>

        <tr>
        <td align="center"><input type="checkbox" name="check[]" id="check" class="form-group check-item checkbox-2x" value="<?=$rtarif['ID']?>" <?=$checked?>>  
      
       </td>
        <td><?=$rtarif['NAMA_TARIF']?></td>
        <td><select name="selqty_<?=$rtarif['ID']?>" id="selqty" class="select2 selqty">
        <?php
        for ($i=1;$i<=25;$i++) :
          $sel = ($i==$qty)?' selected':'';
        echo '<option value="'.$i.'" '.$sel.'>'.$i.'</option>';
        endfor;
        ?></select></td>
        <td>
        <?php if ($rtarif['ID']==1740) {
            echo text_('txttarif_'.$rtarif['ID'],numformat(@$TOTTARIFRS,0,1),'20','','[Tarif]'); 
           
        }  else {
           echo text_readonly('txttarif_'.$rtarif['ID'],numformat($this->simrs->get_tarif_nominal($rtarif['ID'],1),0,1),'20','','[Tarif]'); //numformat($this->simrs->get_tarif_nominal($rtarif['ID'],1),'20','','[Tarif]'); 
        //echo numformat($this->simrs->get_tarif_nominal($rtarif['ID'],1)); 
        } ?>
     
     
        </td>
        <td>
        <?php
       
        echo text_simple_size_readonly('txtsubtotal_'.$rtarif['ID'],@$subtotal,'20','required','20','[Subtotal]'); 
        ?>   
        </td>
      </tr>
        <?php
        endforeach;
        ?>

        </tbody>
        <tfoot>
        <tr class="bg-gradient-lightblue">
        <th width="5%"></th>
        <th width="40%"></th>
        <th width="10%"></th>
        <th width="10%">Total</th>
        <th width="10%" id="grand_total">Rp. <?= numformat(@$TOTTARIFRS,2)?></th>

        </tr>
        </tfoot>
        </table>
        <table class="table table-bordered table-hover mt-2" width="100%">        
          <tr>
            <td width="15%">Total Tagihan </td>
            <td width="35%"><?php echo text_simple_size_readonly('txttotal_tagihan',@$TOTTARIFRS,'20','col-6 required','20','[Total Tagihan]'); ?>
              <span id="rp_txttotal_tagihan" class="text-bold"></span>
            </td>
            <td width="15%">Bayar Dengan</td>
            <td><?php $array_item = bayar_pake(); echo select_('selbayarpake',@$BAYAR_DENGAN_CARA,$array_item,'col-6 required','Bayar Dengan'); ?>
            
            </td>
          </tr>
        <table>

        <table class="table table-bordered table-hover" id="bayar_tunai" width="100%">	
        <tr>
          <td width="15%">Jumlah Uang Pasien</td>
          <td width="35%"><?=text_number('txtjumlah_uang',numformat(@$JUMLAH_UANG_PASIEN,0,1),'20','form-group col-6 required','[Jumlah Uang Pasien]')?>
        <span id="rp_txtjumlah_uang" class="text-bold"></span>
        </td>
          <td width="15%">Jumlah Kembalian</td>
          <td><?= text_simple_size_readonly('txtjumlah_kembalian',numformat(@$JUMLAH_UANG_KEMBALIAN,0,1),'20','col-6 required','20','[Jumlah Kembalian]')?>
        <span id="rp_txtjumlah_kembalian" class="text-bold"></span>
        </td>
        </tr>

        </table>
          <table class="table table-bordered table-hover" id="bayar_nontunai" width="100%">
        
        <tr>
          <td width="15%">Nama Bank</td>
          <td width="35%"><?php echo text_('txtnamabank',@$BAYAR_NAMA_BANK,'100','col-6','[Nama Bank]') ?></td>
          <td width="15%">No Kartu / No Rekening</td>
          <td> <?php echo text_('txtnokartu',@$BAYAR_NO_KARTU,'100','col-6','[No Kartu Bank]') ?></td>
        </tr>
        <tr>
          <td width="15%">Biaya Admin Bank</td>
          <td width="35%"> <?php echo text_simple_size_readonly('txtadmin_bank',numformat(@$BAYAR_ADMIN_BANK,0,1),'20','col-6 required','20','[Biaya Admin Bank]'); ?>
          <span id="rp_txtadmin_bank" class="text-bold"></span>
        </td>
        <td width="15%"></td>
          <td> </td>
        </tr>
        <tr> 
        </table>
        <table class="table table-bordered table-hover" width="100%">
          <tr>
            <td width="15%">Total Yang Harus Dibayar</td>
            <td width="35%"><?php echo text_simple_size_readonly('txttotal_bayar',numformat(@$JMLBAYAR,0,1),'20','col-6 required','20','[Total Bayar]'); ?>
                <span id="rp_txttotal_bayar" class="text-bold text-danger"></span>
          </td>
          <td width="15%">Catatan / Keterangan</td>
          <td width="35%"> <?php echo text_('txtcatatan',@$CATATAN,'200','col-10','[Catatan]') ?></td>
          </tr>

        </table>	
        <br>
        <?php if(@$STATUS!='SELESAI'){  echo btn_submit_small();
        } else {
          echo '<div class="alert alert-info" role="alert">Sudah Diproes Oleh  : '.$this->simrs->get_nama_karyawan(@$CREATED_BY).' <br> Tanggal Bayar : '.dateformatindo(@$TGL,92).' 
          <button type="button" id="unlock" kode="'.@$id.'" class="btn btn-xs btn-warning">Unlock</a></div>';
          
        } ?>
      </form>
      <p>&nbsp;</p>     
      
    </div>
  </div>
</section>