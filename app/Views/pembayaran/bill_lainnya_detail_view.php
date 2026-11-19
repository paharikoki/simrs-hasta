<?php
use App\Models\Mreg;
use App\Libraries\Lsimrs;
$this->request = \Config\Services::request();
$this->mreg = new Mreg();
$this->simrs = new Lsimrs();
$this->db = db_connect();
if (!$this->request->getGet('idbill')) {  exit(); } 
    $id = enc_dec(2, $this->request->getGet('idbill'));
    $q = $this->mreg->qbill_lainnya($id);
    if ($q->getNumRows() == 0) { exit(); }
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

?>
<?=$this->include('tpl/header')?>
</head>
<body class="text-sm">
<!-- Site wrapper -->
<div class="wrapper">
 
<section class="content">
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Billing Lain-lain Non Pasien <input type="button" name="close" id="close" value="Close" class="pull-right btn btn-primary btn-sm"> </h3> 
        
        </div>
        <div class="card-body">
            <?php   $btn_act2 = '
				<button class="btn btn-default btn-xs" id="btnprint_carbon" kode="'.enc_dec(1,$id).'" notrx="'.$NOTRX.'"><i class="fa fa-print"></i> Nota Carbon</button> 
				<button class="btn btn-default btn-xs" id="btnprint_80" kode="'.enc_dec(1,$id).'" notrx="'.$NOTRX.'"><i class="fa fa-print"></i> Nota 80x80</button>';
            ?>    	
           <div class="text-md text-bold mb-4"> NO TRX : <?=$NOTRX?> <?=$btn_act2?> </div>
        <div class="row match-height pb-2">
        <div class="col-2">Tanggal Bayar : <br>
          <?=dateformatindo($TGL)?>
         
        
        </div>
        <div class="col-3">Nama Customer : <br>
         <?=@$NAMA?>
        </div>
        <div class="col-3">Alamat : <br>
            <?=@$ALAMAT?>
        </div>
        <div class="col-2">Telp : <br>
            <?=@$TELP?>
        </div>
        <div class="col-2">Petugas : <br>
          <?php
          echo $this->simrs->get_nama_karyawan(@$petugas_kasir);
          ?>
        </div>
      </div>  
       <?php  $qdetail = $this->mreg->qbill_lainnya_detail($NOTRX); 
       if ($qdetail->getNumRows() > 0) {
       ?>
        <table class="table table-bordered table-stripped table-hover table-sm" id="data_add" width="100%">                                    
        <thead>
        <tr class="bg-gradient-lightblue">
      
        <th width="40%">Nama Jasa</th>
        <th width="10%">Qty</th>
        <th width="10%">Tarif</th>
        <th width="10%">Subtotal</th>

        </tr>
        </thead>

        <tbody>
        <?php $subtotal=0; $total = 0; foreach($qdetail->getResultArray() as $rdata) {  
            $subtotal = ($rdata['TARIFRS'] * $rdata['QTY']);
            $total = $total + $subtotal;
            ?>    
        <tr>
            
            <td><?=@$rdata['NAMA_TARIF'] ?></td>
            <td><?=@$rdata['QTY'] ?></td>
            <td align="right"><?=numformat(@$rdata['TARIFRS']) ?></td>
            <td align="right"><?=numformat($subtotal,2)?></td>
        </tr>
        <?php } ?>
       </tbody>
        <tfoot>
        <tr class="bg-gradient-lightblue">
      
        <td width="40%">&nbsp;</td>
        <td width="10%">&nbsp;</td>
        <td width="10%" align="right">Total</td>
        <td width="10%" align="right"><?=numformat($total,2)?></td>
        </tr>
        </tfoot>
        </table>
        <?php } ?>
         <table class="table table-bordered table-hover mt-2" width="100%">        
          <tr>
            <td width="15%">Total Tagihan </td>
            <td width="35%"><?php echo numformat(@$TOTTARIFRS,2); ?>
              <span id="rp_txttotal_tagihan" class="text-bold"></span>
            </td>
            <td width="15%">Bayar Dengan</td>
            <td><?php $array_item = bayar_pake(); echo @$BAYAR_DENGAN_CARA; ?>
            
            </td>
          </tr>
        <table>

        <table class="table table-bordered table-hover" id="bayar_tunai" width="100%">	
        <tr>
          <td width="15%">Jumlah Uang Pasien</td>
          <td width="35%"><?=numformat(@$JUMLAH_UANG_PASIEN,2)?>
        <span id="rp_txtjumlah_uang" class="text-bold"></span>
        </td>
          <td width="15%">Jumlah Kembalian</td>
          <td><?=numformat(@$JUMLAH_UANG_KEMBALIAN,2)?>
        <span id="rp_txtjumlah_kembalian" class="text-bold"></span>
        </td>
        </tr>

        </table>
          <table class="table table-bordered table-hover" id="bayar_nontunai" width="100%">
        
        <tr>
          <td width="15%">Nama Bank</td>
          <td width="35%"><?php echo @$BAYAR_NAMA_BANK; ?></td>
          <td width="15%">No Kartu / No Rekening</td>
          <td> <?php echo @$BAYAR_NO_KARTU; ?></td>
        </tr>
        <tr>
          <td width="15%">Biaya Admin Bank</td>
          <td width="35%"> <?php echo numformat(@$BAYAR_ADMIN_BANK,2); ?>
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
            <td width="35%" class="text-bold text-danger"><?php echo numformat(@$JMLBAYAR,2); ?>
                <span id="rp_txttotal_bayar" class="text-bold text-danger"></span>
          </td>
          <td width="15%">Catatan / Keterangan</td>
          <td width="35%"> <?php echo @$CATATAN; ?></td>
          </tr>

        </table>	
        <p>&nbsp;</p>


        </div>               

		</div>
  </div> 
</section>
</div> 
<?=$this->include('tpl/footer_popup')?>
<script type="text/javascript">
    $('button#btnprint_80').on('click', function() {
      var kode = $(this).attr('kode');
      var notrx = $(this).attr('notrx');
      popUp('<?=base_url('pembayaran/print_lainnya_80')?>?idbill='+kode+'&notrx='+notrx);
    });

    $('button#btnprint_carbon').on('click', function() {
      var kode = $(this).attr('kode');
      var notrx = $(this).attr('notrx');
      popUp('<?=base_url('pembayaran/print_lainnya_carbon')?>?idbill='+kode+'&notrx='+notrx);
    });

  
</script>  
</body>
</html>