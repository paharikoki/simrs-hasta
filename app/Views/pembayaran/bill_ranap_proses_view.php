<?php
use App\Models\Mapp;
use App\Models\Mreg;
use App\Models\Mrajal;
use App\Models\Mranap;
use App\Libraries\Lsimrs;
use App\Libraries\Lapp;
$this->request = \Config\Services::request();
$this->mapp = new Mapp();
$this->mreg = new Mreg();
$this->mrajal = new Mrajal();
$this->mranap = new Mranap();
$this->simrs = new Lsimrs();
$this->lapp = new Lapp();
$this->db = db_connect();
?>
<?= $this->extend('tpl/main') ?>
<style type="text/css">
#kw-popup {
  position: fixed;
  inset: 0;
  background: rgba(0,0,0,.35);
  display: flex;
  align-items: center;
  justify-content: center;
  z-index: 9999;
}
#kw-popup .kw-box {
  background: #fff;
  border-radius: 8px;
  padding: 1.25rem 1.75rem;
  font-size: 14px;
  min-width: 220px;
  text-align: center;
  border: 1px solid #e2e8f0;
}
</style>
<?= $this->section('content') ?>
<?php include(APPPATH.'Views/pembayaran/inc.pasien_bar_ranap.php')?> 
<section class="content">
  <div class="card card-outline card-info">
    <div class="card-header">
      <h3 class="card-title">DATA TAGIHAN RAWAT INAP</h3>
      <?=card_element()?>
    </div>
    <div class="card-body">
    <!-- <button class="btn btn-primary btn-sm" id="kwitansibank">Cetak Kwitansi Bayar Ke Bank</button>   -->

<div align="right" class="p-2">
   <button class="btn btn-default btn-sm" id="pilihan" disabled><i class="fa fa-print"></i> Kwitansi Pilihan</button> &nbsp; 
  <button class="btn btn-default btn-sm" id="sementara"><i class="fa fa-print"></i> Rincian Sementara</button> &nbsp; 
  <button class="btn btn-default btn-sm" id="lunas1"><i class="fa fa-print"></i> Rincian Detail</button>   &nbsp;
  <button class="btn btn-default btn-sm" id="lunas2"><i class="fa fa-print"></i> Rincian Per Kategori</button>   &nbsp;
  <button class="btn btn-default btn-sm" id="lunas3"><i class="fa fa-print"></i> Rincian Per Kategori DotM</button>   &nbsp;
</div> 
  <?php
  //echo $this->request->getGet('idp');
  $i=1;
  $rs = $this->mreg->qbillrajal_1($idxpasien,@$norawat);
  ?>  
  <form method="post" id="cekform" name="cekform" action="<?=base_url('pembayaran/proses_cek')?>" enctype="multipart/form-data">                     
  <?php
   $ssql = $this->db->query("select sum(HUTANG) as HUTANG from t_hutang_pasien where IDXPASIEN = '".$idxpasien."' and STATUSID=1 HAVING sum(HUTANG) > 0 limit 1");
    if ($ssql->getNumRows() > 0 ) :
    $rsql = $ssql->getResultArray();
  ?>
         <div class="alert alert-danger">
  <strong> Catatan : Pasien ini Masih Memiliki Hutang Sebesar Rp. <?=Money($rsql[0]['HUTANG'])?>, <a href="#" onClick="popUp('<?=base_url()?>pembayaran/input_hutang?idp=<?=$idxpasien?>&nomr=<?=$nomr?>&nama=<?=$namapx?>');" target="_blank">Klik Disini Untuk Melihat</a> </strong>
   </div> 
   <?php endif; ?> 
    <!-- s : billing list -->
    <?php
		  $subtotal = 0; $total_biaya = $total_keringanan = 0;$total_bayar=0;$total_deposit=0;
		  $total_akomodasi = $total_visite = $total_lab = $total_rad =  $total_lain = 0;
		  $keringanan_akomodasi = $keringanan_visite = $keringanan_lab = $keringanan_rad = $keringanan_elm = $keringanan_lain = $total_jmlhari = 0;
		  
		  $total_keringanan_akomodasi = $total_keringanan_visite = $total_keringanan_lab = $total_keringanan_rad =  $total_keringanan_lain = 0;
		  
		$total_biaya_all = $total_keringanan_all =0;
    ?>
    <!-- s: billing rawat jalan -->
      <?php
       $i=1;
       $rs = $this->mreg->qbillrajal_1($idxpasien,@$norawat);
      if ($rs->getNumRows() > 0 ) :
     ?>
		 <h5 class="borders-bottom">Biaya Rawat Jalan</h5>
    
 <table id="data" class="table table-bordered table-striped table-hover" cellspacing="0" width="98%" align="center">
       <thead>
        <tr class="bg-gradient-lightblue">
          <th width="3%"><label><input type="checkbox" id="checkAll" class="simple"/> NO</label></th>
          <th width="5%">Tanggal</th>
          <th width="30%">Nama Jasa</th>
          <th width="10%">Tarif(Rp)</th>
          <th width="5%">Qty</th>
          <th width="10%">Total(Rp)</th>
          <th width="10%">Keringanan</th>
          <th width="5%">Status</th>
          <th width="10%">Post By</th>
          <th width="10%">Proses</th>            
        </tr>
       </thead> 
       <tbody>
      <?php
      $subtotal_rj = 0; $total_biaya_rj = $keringanan_rj = $total_keringanan_rj = 0;
      $total_bayar_rj=0;
      foreach ($rs->getResultArray() as $row) {
      $subtotal_rj = $row['harga']*$row['QTY'];
      $keringanan_rj = $row['KERINGANAN'];

      if ($row['ID_KELOMPOK']==28) {
        if ($row['KDDOKTER']=='' OR $row['KDDOKTER']==0) {
        
          $qdok = $this->db->query("select KDDOKTER,DPJP from t_pendaftaran where IDXDAFTAR='".$row['IDXDAFTAR']."' order by IDXDAFTAR ASC limit 1");
          $rdok = $qdok->getRowArray();
          $nama_dokter = (trim(@$rdok['DPJP']) == '') ? $this->simrs->get_nama_karyawan($rdok['KDDOKTER']) :  $this->simrs->get_nama_karyawan($rdok['DPJP']);
         } else {
          $nama_dokter = $this->simrs->get_nama_karyawan($row['KDDOKTER']);
        }
        $nama_jasa = $row['nama_jasa'].' <br>('.@$nama_dokter.')';
      } else {
        $nama_jasa = $row['nama_jasa'];
      }
        ?>
      <tr>
        <td width="3%"><label class="checkbox-inline"><input type="checkbox" id="check" value="<?=$row['IDXBILL']?>" name="check[]" class="simple required"> <?=$i?>  </label></td>
        <td width="3%"><?=dateformatindo($row['CREATED_DATE'],92)?></td>  
        <td width="20%"><?=$nama_jasa?></td>
        <td width="10%" align="right"><?=numformat($row['harga'])?></td>
        <td width="7%"><?=$row['QTY']?></td>
        <td width="10%" align="right"><?=numformat($subtotal_rj)?></td>
        <td width="10%" align="right"><?=numformat($keringanan_rj)?><br>
        <a class="btn btn-warning btn-sm" id="formkeringanan" onClick="popUp('<?=base_url()?>pembayaran/form_keringanan?idp=<?=$idxpasien?>&idx=<?=$idxdaftar?>&idxbill=<?=$row['IDXBILL']?>')">Form Keringanan</a> 
        </td>
        <td width="10%">
        <?php
          echo $row['STATUS'];
        ?>
        </td>
          <td width="10%"><?=$this->simrs->get_nama_karyawan($row['CREATED_BY'])?></td>
          <td width="6%"> 
          <?php if ($row['STATUS']!='LUNAS') : ?>
          <input type="button" name="Bayar" value="Bayar" class="btn btn-sm btn-primary" id="btnbayar" 
          kode="<?=$row['IDXBILL']?>" data-idx="<?=$row['IDXDAFTAR']?>" data-idp="<?=$row['IDXPASIEN']?>" data-harga="<?=$row['harga']?>"/> 
          <?php endif; ?>
          <input type="button" name="Cancel" value="Batal" class="btn btn-sm btn-danger" id="btnbatal" kode="<?=$row['IDXBILL']?>" ddata-idxdaftar="<?=$row['IDXDAFTAR']?>" data-idp="<?=$row['IDXPASIEN']?>" data-harga="<?=$row['harga']?>"/>
          
          </td>               
        </tr>
        <?php $i++; 
    $total_biaya_rj = $total_biaya_rj + $subtotal_rj;
    $total_keringanan_rj = $total_keringanan_rj + $keringanan_rj;
    $total_bayar_rj = $total_biaya_rj - $total_keringanan_rj;
    }
    
        ?>
        <tr>
          <td width="3%"></td>
          <td width="5%"></td>
          <td width="30%"><strong>Sub Total</strong></td>
          <td width="10%"></td>
          <td width="5%"></td>
          <td width="10%" align="right"><?=numformat($total_bayar_rj)?></td>
          <td width="10%" align="right"><?=numformat( $total_keringanan_rj)?></td>
          <td width="5%"></td>
          <td width="10%"></td>
          <td width="10%"></td>            
        </tr>
       </tbody>
   </table>
   <br> 
   <?php endif; ?>
       <!-- s: billing ranap akomodasi -->
		 <?php
     $rs = $this->mreg->qbillranap_akomodasi($idxpasien,@$norawat);
		
		  if ($rs->getNumRows() > 0 ) :
		  ?>
    <h5 class="borders-bottom">Akomodasi Rawat Inap</h5>
    <table id="data" class="table table-bordered table-striped table-hover" cellspacing="0" width="98%" align="center">
        <thead>
          <tr class="bg-gradient-lightblue">
             <th width="3%"> NO</th>
             <th width="5%">Tanggal</th>
            <th width="30%">Nama Jasa</th>
            <th width="10%">Tgl Masuk</th>
            <th width="10%">Tgl Keluar</th>
            <th width="10%">Tarif(Rp)</th>
            <th width="5%">Lama Rawat</th>
            <th width="10%">Total(Rp)</th>
            <th width="10%">Keringanan</th>
            <th width="5%">Status</th>
            <th width="10%">Cara Bayar</th>
            <th width="10%">Post By</th>
            <th width="10%">Proses</th>            
           </tr>
        </thead> 
        <tbody>
         <?php $jml_hari = $total_jmlhari = $total_akomodasi  = $total_keringanan_akomodasi = 0; foreach ($rs->getResultArray() as $row) {
    		$total_deposit = $row['DEPOSIT'];	 
			$qhis = $this->mranap->get_hisranap($row['IDHISRANAP']);
			$rhis = $qhis->getResultArray();
			
			
			 if (@$rhis[0]['TGL_KELUARRS']!='' && @$rhis[0]['TGL_KELUARRS']!='0000-00-00 00:00:00' ) {
			    $tgl_keluar1 = $rhis[0]['TGL_KELUARRS']; 
			 } else {
				 $tgl_keluar1 = date('Y-m-d H:i:s');
			 }
			
			/*$jml_hari = $this->lall->date_substact1(date('Y-n-d H:i:s', strtotime($rhis[0]['TGL_MASUKRS'])),$tgl_keluar1,1)+1;*/
			/*$a = datediff_getday($rhis[0]['TGL_MASUKRS'], $tgl_keluar1);
            $jml_hari = ($a<1)?1:$a;*/
		  // if ($rs->getNumRows()==$i) {
			//   $jml_hari = $this->simrs->jmlhari($rhis[0]['TGL_MASUKRS'],$tgl_keluar1,$rhis[0]['KDCARABAYAR']);
      //    $jml_hari = ($jml_hari<1)?1:$jml_hari ;
			// } else {
			// //$jml_hari = jmlhari($rhis[0]['TGL_MASUKRS'],$tgl_keluar1,'1');	
			//   $jml_hari = datediff_getday(@$rhis[0]['TGL_MASUKRS'], $tgl_keluar1);
      //   $jml_hari = ($jml_hari<1)?1:$jml_hari ;
			// }
       if ($rs->getNumRows()==$i) {
			$jml_hari = $this->simrs->jmlhari($rhis[0]['TGL_MASUKRS'],$tgl_keluar1,$rhis[0]['KDCARABAYAR']);
			} else {
			//$jml_hari = jmlhari($rhis[0]['TGL_MASUKRS'],$tgl_keluar1,'1');	
			//$jml_hari = datediff_getday(@$rhis[0]['TGL_MASUKRS'], $tgl_keluar1);
      $a= $this->simrs->jmlhari($rhis[0]['TGL_MASUKRS'],$tgl_keluar1);
       //$a = datediff_getday(@$rhis[0]['TGL_MASUKRS'], $tgl_keluar1);
       $jml_hari = ($a<1)?1:$a;
			}
			 $subtotal_akomodasi = $row['harga']*$jml_hari;
			 $keringanan_akomodasi = $row['KERINGANAN'];
         ?>
<tr>
                      
              <td width="3%"><label class="checkbox-inline"><input type="checkbox" id="check" value="<?=$row['IDXBILL']?>" name="check[]" class="simple"> <?=$i?>  </label></td>
              <td width="3%"><?=$row['TGL_BAYAR']?> </td>  
            <td width="20%"><?=$row['nama_jasa']?> ( Ruang <?=$row['nmruang']?> )</td>
             <td width="10%"><?php echo date('d-m-Y H:i:s', strtotime($rhis[0]['TGL_MASUKRS']));?></td>
            <td width="10%"><?php echo date('d-m-Y H:i:s', strtotime($tgl_keluar1));?></td>
            <td width="10%" align="right"><?=numformat($row['harga'])?></td>
            <td width="7%"><?=$jml_hari?> hari</td>
            <td width="10%" align="right"><?=numformat($subtotal_akomodasi)?></td>
            
            <td width="10%" align="right"><?=numformat($keringanan_akomodasi)?><br>
            <a class="btn btn-warning btn-sm" id="formkeringanan" onClick="popUp('<?=base_url()?>pembayaran/form_keringanan?idp=<?=$idxpasien?>&idx=<?=$idxdaftar?>&idxbill=<?=$row['IDXBILL']?>')">Form Keringanan</a> 
          </td>
          <td width="10%">
          <?
		  echo $row['STATUS'];
		  ?>
          </a></td>
            <td width="10%"><?=$row['carabayar']?></td>
             <td width="10%"> <?=$this->simrs->get_nama_karyawan($row['CREATED_BY'])?></td>
            <td width="6%"> 
            <?php if ($row['STATUS']!='LUNAS') : ?>
            <input type="button" name="Bayar" value="Bayar" class="btn btn-sm btn-primary" id="btnbayar" 
            kode="<?=$row['IDXBILL']?>" data-ida="<?=$ida?>" data-idxdaftar="<?=$row['IDXDAFTAR']?>" data-idp="<?=$row['IDXPASIEN']?>" data-harga="<?=$row['harga']?>"/> 
            <?php endif; ?>
            <input type="button" name="Cancel" value="Batal" class="btn btn-sm btn-danger" id="btnbatal" kode="<?=$row['IDXBILL']?>" data-ida="<?=$ida?>" data-idxdaftar="<?=$row['IDXDAFTAR']?>" data-idp="<?=$row['IDXPASIEN']?>" data-harga="<?=$row['harga']?>"/>
            
            </td>               
          </tr>

     <?php $i++; 
		 $total_jmlhari = $total_jmlhari + $jml_hari;
		 $total_akomodasi = $total_akomodasi + $subtotal_akomodasi;
		 $total_keringanan_akomodasi = $total_keringanan_akomodasi + $keringanan_akomodasi;
		 }

//      $qtotal_hari = $this->db->query("SELECT
//     TGL_MASUKRS_AWAL,
//     TGL_KELUARRS,
//     CASE
//         WHEN DATEDIFF(
//                 DATE(COALESCE(NULLIF(TGL_KELUARRS, '0000-00-00 00:00:00'), NOW())),
//                 DATE(TGL_MASUKRS_AWAL)
//              ) = 0
//         THEN 1
//         ELSE DATEDIFF(
//                 DATE(COALESCE(NULLIF(TGL_KELUARRS, '0000-00-00 00:00:00'), NOW())),
//                 DATE(TGL_MASUKRS_AWAL)
//              )
//     END AS SELISIH_HARI
// FROM t_admission
// WHERE IDXDAFTAR = '$idxdaftar'
//   AND NORAWAT = '$norawat'")->getRowArray();
$qtotal_hari = $this->db->query("
    SELECT
        TGL_MASUKRS_AWAL,
        TGL_KELUARRS,
        CAST(
            GREATEST(
                1,
                CEIL(
                    TIMESTAMPDIFF(
                        SECOND,
                        TGL_MASUKRS_AWAL,
                        COALESCE(NULLIF(TGL_KELUARRS, '0000-00-00 00:00:00'), NOW())
                    ) / 86400
                )
            ) AS UNSIGNED
        ) AS SELISIH_HARI
    FROM t_admission
    WHERE IDXDAFTAR = '$idxdaftar'
      AND NORAWAT = '$norawat'
")->getRowArray();



//pake cut off 23:59
// $qtotal_hari = $this->db->query("SELECT
//     TGL_MASUKRS_AWAL,
//     TGL_KELUARRS,
//     GREATEST(
//         1,
//         DATEDIFF(
//             DATE(COALESCE(NULLIF(TGL_KELUARRS, '0000-00-00 00:00:00'), NOW())),
//             DATE(TGL_MASUKRS_AWAL)
//         ) + 1
//     ) AS SELISIH_HARI
// FROM t_admission
//     WHERE IDXDAFTAR = '$idxdaftar'
//       AND NORAWAT = '$norawat'
// ")->getRowArray();
$total_jmlhari1 = (int) $qtotal_hari['SELISIH_HARI'];
     ?>
          <tr>
  <td>&nbsp;</td>
  <td>&nbsp;</td>
   <td>&nbsp;</td>
    <td>&nbsp;</td>
  <td><strong>Sub Total</strong></td>
  <td align="right">&nbsp;</td>
  <td></td>
  <td align="right"><?=numformat($total_akomodasi)?></td>
  <td align="right"><?=numformat($total_keringanan_akomodasi)?></td>
  <td>&nbsp;</td>
  <td>&nbsp;</td>
  <td>&nbsp;</td>
  <td>&nbsp;</td>
</tr>
        </tbody>
    </table>
    <? endif; ?>
    <br>
     <!-- E: grup akomodasi -->
    <!-- S: grup visite dokter -->
    <?
    $rs = $this->mreg->qbillranap_by_group($idxpasien,@$norawat,28);
		
		  if ($rs->getNumRows() > 0 ) :
		  ?>
          <h5 class="borders-bottom">Visite Dokter</h5>
    <table id="data" class="table table-bordered table-striped table-hover" cellspacing="0" width="98%" align="center">
        <thead>
          <tr  class="bg-gradient-lightblue">
             <th width="3%"><label> NO</label></th>
             <th width="5%">Tanggal</th>
            <th width="30%">Nama Jasa</th>
            <th width="10%">Tarif(Rp)</th>
            <th width="5%">Qty</th>
            <th width="10%">Total(Rp)</th>
            <th width="10%">Keringanan</th>
            <th width="5%">Status</th>
            <th width="10%">Cara Bayar</th>
            <th width="10%">Post By</th>
            <th width="10%">Proses</th>            
           </tr>
        </thead> 
        <tbody>
         <? foreach ($rs->getResultArray() as $row) {
			 $subtotal_visite = $row['harga']*$row['QTY'];
			 $keringanan_visite = $row['KERINGANAN'];
       $dokter = (!empty($row['KDDOKTER']) AND $row['KDDOKTER']!='') ? $this->simrs->get_nama_karyawan($row['KDDOKTER']) : $this->simrs->get_nama_karyawan($row['CREATED_BY']);

      //   if ($row['ID_KELOMPOK']==28) {
      //   $qdok = $this->db->query("select KDDOKTER,DPJP from t_pendaftaran where IDXDAFTAR='".$row['IDXDAFTAR']."' order by IDXDAFTAR ASC limit 1");
      //   $rdok = $qdok->getRowArray();
      //   $nama_dokter = (trim(@$rdok[0]['DPJP']) == '') ? $this->simrs->get_nama_karyawan($rdok['KDDOKTER']) :  $this->simrs->get_nama_karyawan($rdok['KDDOKTER']);
      //   $nama_jasa = $row['nama_jasa'].' <br>('.@$nama_dokter.')';
      // } else {
        $nama_jasa = $row['nama_jasa'];
      // }
			 
         ?>
<tr>
                      
              <td width="3%"><label class="checkbox-inline"><input type="checkbox" id="check" value="<?=$row['IDXBILL']?>" name="check[]" class="simple"> <?=$i?>  </label></td>
              <td width="3%"><?=dateformatindo($row['CREATED_DATE'],92)?></td>  
            <td width="20%"><?=$nama_jasa?> <br> (<?=$dokter?>) - <?=$row['nmruang']?></td>
            <td width="10%" align="right"><?=numformat($row['harga'])?></td>
            <td width="7%"><?=$row['QTY']?></td>
            <td width="10%" align="right"><?=numformat($subtotal_visite)?></td>
            
            <td width="10%" align="right"><?=numformat($keringanan_visite)?><br>
            <a class="btn btn-warning btn-sm" id="formkeringanan" onClick="popUp('<?=base_url()?>pembayaran/form_keringanan?idp=<?=$idxpasien?>&idx=<?=$idxdaftar?>&idxbill=<?=$row['IDXBILL']?>')">Form Keringanan</a>  
            </td>
          <td width="10%">
          <?
		  
		  echo $row['STATUS'];
		  ?>
          </a></td>
          <td width="10%"><?=$row['carabayar']?></td>
             <td width="10%"> <?=$this->simrs->get_nama_karyawan($row['CREATED_BY'])?></td>
            <td width="6%"> 
            <?php if ($row['STATUS']!='LUNAS') : ?>
            <input type="button" name="Bayar" value="Bayar" class="btn btn-sm btn-primary" id="btnbayar" 
            kode="<?=$row['IDXBILL']?>" data-ida="<?=$ida?>" data-idxdaftar="<?=$row['IDXDAFTAR']?>" data-idp="<?=$row['IDXPASIEN']?>" data-harga="<?=$row['harga']?>"/> 
            <?php endif; ?>
            <input type="button" name="Cancel" value="Batal" class="btn btn-sm btn-danger" id="btnbatal" kode="<?=$row['IDXBILL']?>" data-ida="<?=$ida?>" data-idxdaftar="<?=$row['IDXDAFTAR']?>" data-idp="<?=$row['IDXPASIEN']?>" data-harga="<?=$row['harga']?>"/>
            
            </td>               
         
         <?php $i++; 
		  $total_visite = $total_visite + $subtotal_visite;
		 $total_keringanan_visite = $total_keringanan_visite + $keringanan_visite;
		
		
		 }
         ?>
           </tr>
<tr>
  <td>&nbsp;</td>
  <td>&nbsp;</td>
  <td><strong>Sub Total</strong></td>
  <td align="right">&nbsp;</td>
  <td>&nbsp;</td>
  <td align="right"><?=numformat($total_visite)?></td>
  <td align="right"><?=numformat($total_keringanan_visite)?></td>
  <td>&nbsp;</td>
  <td></td>
  <td>&nbsp;</td>
  <td>&nbsp;</td>
</tr>
        </tbody>
    </table>
    <? endif; ?>
     <br>
    <!-- E: grup visite dokter -->
   
   <!-- S: grup laboratorium -->
    <?php
    $rs = $this->mreg->qbillranap_by_group($idxpasien,@$norawat,'15,34,35,36');
		
		  if ($rs->getNumRows() > 0 ) :
		  ?>
          <h5 class="borders-bottom">Laboratorium</h5>
    <table id="data" class="table table-bordered table-striped table-hover" cellspacing="0" width="98%" align="center">
        <thead>
          <tr  class="bg-gradient-lightblue">
             <th width="3%"><label> NO</label></th>
             <th width="5%">Tanggal</th>
            <th width="30%">Nama Jasa</th>
            <th width="10%">Tarif(Rp)</th>
            <th width="5%">Qty</th>
            <th width="10%">Total(Rp)</th>
            <th width="10%">Keringanan</th>
            <th width="5%">Status</th>
            <th width="10%">Cara Bayar</th>
            <th width="10%">Post By</th>
            <th width="10%">Proses</th>            
           </tr>
        </thead> 
        <tbody>
         <? foreach ($rs->getResultArray() as $row) {
			 $subtotal_lab= $row['harga']*$row['QTY'];
			 $keringanan_lab = $row['KERINGANAN'];
			 
         ?>
<tr>
                      
              <td width="3%"><label class="checkbox-inline"><input type="checkbox" id="check" value="<?=$row['IDXBILL']?>" name="check[]" class="simple"> <?=$i?>  </label></td>
              <td width="3%"><?=dateformatindo($row['CREATED_DATE'],92)?></td>  
            <td width="20%"><?=$row['nama_jasa']?></td>
            <td width="10%" align="right"><?=numformat($row['harga'])?></td>
            <td width="7%"><?=$row['QTY']?></td>
            <td width="10%" align="right"><?=numformat($subtotal_lab)?></td>
            
            <td width="10%" align="right"><?=numformat($keringanan_lab)?><br>
            <a class="btn btn-warning btn-sm" id="formkeringanan" onClick="popUp('<?=base_url()?>pembayaran/form_keringanan?idp=<?=$idxpasien?>&idx=<?=$idxdaftar?>&idxbill=<?=$row['IDXBILL']?>')">Form Keringanan</a>   </td>
          <td width="10%">
          <?php
		  
		  echo $row['STATUS'];
		  ?>
          </a></td>
          <td width="10%"><?=$row['carabayar']?></td>
             <td width="10%"></button> <?=$this->simrs->get_nama_karyawan($row['CREATED_BY'])?></td>
            <td width="6%"> 
            <?php if ($row['STATUS']!='LUNAS') : ?>
            <input type="button" name="Bayar" value="Bayar" class="btn btn-sm btn-primary" id="btnbayar" 
            kode="<?=$row['IDXBILL']?>" data-ida="<?=$ida?>" data-idxdaftar="<?=$row['IDXDAFTAR']?>" data-idp="<?=$row['IDXPASIEN']?>" data-harga="<?=$row['harga']?>"/> 
            <?php endif; ?>
            <input type="button" name="Cancel" value="Batal" class="btn btn-sm btn-danger" id="btnbatal" kode="<?=$row['IDXBILL']?>" data-ida="<?=$ida?>" data-idxdaftar="<?=$row['IDXDAFTAR']?>" data-idp="<?=$row['IDXPASIEN']?>" data-harga="<?=$row['harga']?>"/>
            
            </td>               
         
         <?php $i++; 
		  $total_lab = $total_lab + $subtotal_lab;
		 $total_keringanan_lab = $total_keringanan_lab + $keringanan_lab;
		 }
         ?>
           </tr>
<tr>
  <td>&nbsp;</td>
  <td>&nbsp;</td>
  <td><strong>Sub Total</strong></td>
  <td align="right">&nbsp;</td>
  <td>&nbsp;</td>
  <td align="right"><?=numformat($total_lab)?></td>
  <td align="right"><?=numformat($total_keringanan_lab)?></td>
  <td>&nbsp;</td>
  <td></td>
  <td>&nbsp;</td>
  <td>&nbsp;</td>
</tr>
        </tbody>
    </table><br>
    <? endif; ?>
     
    <!-- E: grup laboratorium -->
    
    <!-- S: grup radiologi -->
    <?php
    $rs = $this->mreg->qbillranap_by_group_1($idxpasien,@$norawat,'19,20,21,37');
		
		  if ($rs->getNumRows() > 0 ) :
		  ?>
          <h5 class="borders-bottom">Radiologi</h5>
    <table id="data" class="table table-bordered table-striped table-hover" cellspacing="0" width="98%" align="center">
        <thead>
          <tr  class="bg-gradient-lightblue">
             <th width="3%"><label> NO</label></th>
             <th width="5%">Tanggal</th>
            <th width="30%">Nama Jasa</th>
            <th width="10%">Tarif(Rp)</th>
            <th width="5%">Qty</th>
            <th width="10%">Total(Rp)</th>
            <th width="10%">Keringanan</th>
            <th width="5%">Status</th>
              <th width="10%">Cara Bayar</th>
            <th width="10%">Post By</th>
            <th width="10%">Proses</th>            
          
                         
           </tr>
        </thead> 
        <tbody>
         <? foreach ($rs->getResultArray() as $row) {
			 $subtotal_rad = $row['harga']*$row['QTY'];
			 $keringanan_rad = $row['KERINGANAN'];
			 
         ?>
<tr>
            <td width="3%"><label class="checkbox-inline"><input type="checkbox" id="check" value="<?=$row['IDXBILL']?>" name="check[]" class="simple"> <?=$i?>  </label></td>
            <td width="3%"><?=dateformatindo($row['CREATED_DATE'],92)?></td>  
            <td width="20%"><?=$row['nama_jasa']?></td>
            <td width="10%" align="right"><?=numformat($row['harga'])?></td>
            <td width="7%"><?=$row['QTY']?></td>
            <td width="10%" align="right"><?=numformat($subtotal_rad)?></td>
            
            <td width="10%" align="right"><?=numformat($keringanan_rad)?><br>
            <a class="btn btn-warning btn-sm" id="formkeringanan" onClick="popUp('<?=base_url()?>pembayaran/form_keringanan?idp=<?=$idxpasien?>&idx=<?=$idxdaftar?>&idxbill=<?=$row['IDXBILL']?>')">Form Keringanan</a>  
           </td>
          <td width="10%">
          <?
		  
		  echo $row['STATUS'];
		  ?>
          </a></td>
          <td width="10%"><?=$row['carabayar']?></td>
             <td width="10%"></button> <?=$this->simrs->get_nama_karyawan($row['CREATED_BY'])?></td>
            <td width="6%"> 
            <? if ($row['STATUS']!='LUNAS') : ?>
            <input type="button" name="Bayar" value="Bayar" class="btn btn-sm btn-primary" id="btnbayar" 
            kode="<?=$row['IDXBILL']?>" data-ida="<?=$ida?>" data-idxdaftar="<?=$row['IDXDAFTAR']?>" data-idp="<?=$row['IDXPASIEN']?>" data-harga="<?=$row['harga']?>"/> 
            <? endif; ?>
            <input type="button" name="Cancel" value="Batal" class="btn btn-sm btn-danger" id="btnbatal" kode="<?=$row['IDXBILL']?>" data-ida="<?=$ida?>" data-idxdaftar="<?=$row['IDXDAFTAR']?>" data-idp="<?=$row['IDXPASIEN']?>" data-harga="<?=$row['harga']?>"/>
            
            </td>               
         
         <? $i++; 
		  $total_rad = $total_rad + $subtotal_rad;
		 $total_keringanan_rad = $total_keringanan_rad + $keringanan_rad;
		
		
		 }
         ?>
           </tr>
<tr>
  <td>&nbsp;</td>
  <td>&nbsp;</td>
  <td><strong>Sub Total</strong></td>
  <td align="right">&nbsp;</td>
  <td>&nbsp;</td>
  <td align="right"><?=numformat($total_rad)?></td>
  <td align="right"><?=numformat($total_keringanan_rad)?></td>
  <td>&nbsp;</td>
  <td></td>
  <td>&nbsp;</td>
  <td>&nbsp;</td>
</tr>
        </tbody>
    </table> <br>
    <?php endif; ?>
    
    <!-- E: grup radiologi -->  
    <!-- S: grup lain -lain -->
    <?
    $rs = $this->mreg->qbillranap_by_group_lain($idxpasien,@$norawat,'2,4,15,19,20,21,28,34,35,36,37');
		
		  if ($rs->getNumRows() > 0 ) :
		  ?>
          <h5 class="borders-bottom">Lainnya</h5>
    <table id="data" class="table table-bordered table-striped table-hover" cellspacing="0" width="98%" align="center">
        <thead>
          <tr  class="bg-gradient-lightblue">
             <th width="3%"><label> NO</label></th>
             <th width="5%">Tanggal</th>
            <th width="30%">Nama Jasa</th>
            <th width="10%">Tarif(Rp)</th>
            <th width="5%">Qty</th>
            <th width="10%">Total(Rp)</th>
            <th width="10%">Keringanan</th>
            <th width="5%">Status</th>
            <th width="10%">Cara Bayar</th>
            <th width="10%">Post By</th>
            <th width="10%">Proses</th>            
          
                         
           </tr>
        </thead> 
        <tbody>
         <?php foreach ($rs->getResultArray() as $row) {
			 $subtotal_lain= $row['harga']*$row['QTY'];
			 $keringanan_lain = $row['KERINGANAN'];
			 ?>
        <tr>
                      
            <td width="3%"><label class="checkbox-inline"><input type="checkbox" id="check" value="<?=$row['IDXBILL']?>" name="check[]" class="simple"> <?=$i?>  </label></td>
            <td width="3%"><?=dateformatindo($row['CREATED_DATE'],92)?></td>  
            <td width="20%"><?=$row['nama_jasa']?></td>
            <td width="10%" align="right"><?=numformat($row['harga'])?></td>
            <td width="7%"><?=$row['QTY']?></td>
            <td width="10%" align="right"><?=numformat($subtotal_lain)?></td>
            
            <td width="10%" align="right"><?=numformat($keringanan_lain)?><br>
            <a class="btn btn-warning btn-sm" id="formkeringanan" onClick="popUp('<?=base_url()?>pembayaran/form_keringanan?idp=<?=$idxpasien?>&idx=<?=$idxdaftar?>&idxbill=<?=$row['IDXBILL']?>')">Form Keringanan</a>   
          </td>
          <td width="10%">
          <?php
		  
		  echo $row['STATUS'];
		  ?>
          </a></td>
          <td width="10%"><?=$row['carabayar']?></td>
             <td width="10%"></button> <?=$this->simrs->get_nama_karyawan($row['CREATED_BY'])?></td>
            <td width="6%"> 
            <?php if ($row['STATUS']!='LUNAS') : ?>
            <input type="button" name="Bayar" value="Bayar" class="btn btn-sm btn-primary" id="btnbayar" 
            kode="<?=$row['IDXBILL']?>" data-ida="<?=$ida?>" data-idxdaftar="<?=$row['IDXDAFTAR']?>" data-idp="<?=$row['IDXPASIEN']?>" data-harga="<?=$row['harga']?>"/> 
            <?php endif; ?>
            <input type="button" name="Cancel" value="Batal" class="btn btn-sm btn-danger" id="btnbatal" kode="<?=$row['IDXBILL']?>" data-ida="<?=$ida?>" data-idxdaftar="<?=$row['IDXDAFTAR']?>" data-idp="<?=$row['IDXPASIEN']?>" data-harga="<?=$row['harga']?>"/>
            
            </td>               
         
      <?php $i++; 
		  $total_lain = $total_lain + $subtotal_lain;
		 $total_keringanan_lain = $total_keringanan_lain + $keringanan_lain;
		
		 }
         ?>
           </tr>
<tr>
  <td>&nbsp;</td>
  <td>&nbsp;</td>
  <td><strong>Sub Total</strong></td>
  <td align="right">&nbsp;</td>
  <td>&nbsp;</td>
  <td align="right"><?=numformat($total_lain)?></td>
  <td align="right"><?=numformat($total_keringanan_lain)?></td>
  <td>&nbsp;</td>
  <td></td>
  <td>&nbsp;</td>
  <td>&nbsp;</td>
</tr>
        </tbody>
    </table>
     <br>
    <?php endif; ?>
    
    <!-- E: grup lain lain --> 
  
    <!-- S: DAFTAR PEMBERIAN OBAT -->
  <?php
  // menampilkan daftar pemberian obat pasien dari db apotek where tgljual >= tglmasuk mrs
  $total_obat_all =0;	$total_obat =0; $total_retur =0;

    $rs = $this->mreg->qobat_apotik_1($idxpasien,$idxdaftar);
  
    if ($rs->getNumRows() > 0 ) {
        
 
  echo '<div class="text-md pt-2 text-bold">Daftar Pemberian Obat</div>';
  ?>
  <table id="dataobat" class="table table-bordered table-striped table-hover" cellspacing="0" width="98%" align="center">
     <thead>
      <tr class="bg-gradient-lightblue">
     
        <th width="5%"><label> NO</label> <button type="button" id="btn-toggle-obat" class="btn btn-xs btn-success">
        <i class="fa fa-plus-square"></i> Show All
    </button></th>
        <th width="10%">Tgl Jual</th>
        <th>Nota</th>
        <th width="15%">Asal Order -> Depo</th>
        <th width="10%">Total(Rp)</th>
        <th width="10%">Total Retur(Rp)</th>
        <th width="10%">Status Bayar</th>
        <th width="10%">Proses</th>  
                
      </tr>
      </thead>  
  <?php     
  $i=1;
  foreach ($rs->getResultArray()  as $rnota ) {

  ?>
  
      <?php
        
        $total_obat = $total_obat + $rnota['TOTAL'];
        $total_retur = $total_retur + $rnota['TOTAL_RETUR'];
      ?>
      <tr>
        <td width="5%">
        <?=$i?> <button type="button" class="btn btn-xs btn-info btn-show-detail" 
        data-id="<?=$i?>" data-prefix="detailobat_">
    <i class="fa fa-plus"></i> Show
</button>
       </td>
        <td width="10%"><?=dateformatindo($rnota['CREATED_DATE'],92)?> 
        </td>
        <td>
          <?=$rnota['NOTRX_PENJUALAN']?> &nbsp; <a href="#" class="btn btn-xs btn-default" onClick="popUp('<?=base_url()?>farmasilogistik/penjualan_print?khash=<?=$rnota['KHASH']?>')" title="Cetak Nota Penjualan"><i class="fa fa-print"></i> Nota Penjualan</a>
          &nbsp; <a href="#" class="btn btn-xs btn-default" onClick="popUp('<?=base_url()?>pembayaran/penjualan_obat_print?khash=<?=$rnota['KHASH']?>')" title="Cetak Nota Penjualan DOt Matrix"><i class="fa fa-print"></i> Nota Penjualan (Dot Matrix)</a>
        </td>
        <td width="15%"><?php
        if ($rnota['JENIS_RAWAT']=='4') {
          $qr = $this->mapp->qkamarkelas($rnota['IDRUANG'])->getRowArray();
          echo @$qr['NAMA'].' / '.@$rnota['NOTT'];
        } else {
          $qr = $this->mapp->qpoly($rnota['IDRUANG'])->getRowArray();
          echo @$qr['NAMA'];
        }
        ?> -> <?=$rnota['namadepo']?></td>
        <td width="10%" align="right">
        <?=numformat($rnota['TOTAL'])?>
       </td>
        <td align="right">
         <?php echo numformat($rnota['TOTAL_RETUR']); 
          if (numformat($rnota['TOTAL_RETUR'])>0) {
            echo '<br><a href="#" class="btn btn-xs btn-default" onClick="popUp('."'".base_url()."farmasilogistik/returobat_print?khash=".$rnota['KHASH']."'".')" title="Cetak Detail Retur"><i class="fa fa-print"></i> Detail Retur</a>';
          }
          ?>
      </td>
      <td width="10%"><?php
            if ($rnota['STATUS']=='final') { echo 'LUNAS'; } else { echo 'BELUM'; }
      ?>
      </td>
      <td width="10%"> 
        <?php
            echo $rnota['STATUS'];
      ?>
      </td>
      </tr>
      <tr id="detailobat_<?=$i?>">
        <td width="5%">&nbsp;</td>
        <td colspan="7"><table width="100%" class="table table-bordered table-striped">
          <tbody>
          <tr>
            <td width="5%" align="center"><strong>No</strong></td>
            <td align="center"><strong>Nama Obat</strong></td>
            <td align="center" width="5%"><strong>Jumlah </strong></td>
            <td align="center"  width="10%"><strong>Harga</strong></td>
            <td align="center" width="10%"><strong>Subtotal</strong></td>
            <td align="center" width="25%"><strong>Nama Dokter</strong></td>
          </tr>
        <?php
          $qdetobat = $this->mreg->get_detail_obat_apotik($rnota['ID']);
          $j=1;
          foreach ($qdetobat->getResultArray() as $rdet) :
              $nama_dokter = (trim($rnota['KODE_DOKTER'])!='') ? $this->simrs->get_nama_karyawan($rnota['KODE_DOKTER']) : '';
        ?>
          <tr>
            <td width="5%"><?=$j?></td>
            <td><?=$rdet['NAMA_OBAT']?></td>
            <td align="right"><?=number_format($rdet['JUMLAH'],2,',','.')?></td>
            <td align="right"><?=numformat($rdet['HARGA'])?></td>
            <td align="right"><?=numformat($rdet['TOTAL'])?></td>
            <td><?= $nama_dokter?></td>
          </tr>
          <?php $j++;  endforeach; ?>
        </tbody>
      </table></th>
      </tr>
      <?php $i++; } ?>
       <tr>
          <td width="5%">&nbsp;</td>
          <td width="10%">&nbsp;</td>
          <td>&nbsp;</td>
          <td width="15%"><strong>Sub Total Pemberian Obat</strong></td>
          <td width="10%" align="right"><strong>
          <?=numformat($total_obat)?>
          </strong></td>
          <td width="10%" align="right"><strong>
            <?=numformat($total_retur)?>
          </strong></td>
          <td width="10%">&nbsp;</td>
          <td width="10%">&nbsp;</td>  
        </tr>
    </table>
   <!-- <br><input type="button" name="btnbrowse" id="btnbrowse" value="View Data From Apotik" class="btn btn-sm btn-primary"> -->
    <br>
   <?php } 
   ?>
   <!-- E:  DAFTAR PEMBERIAN OBAT -->

     <!-- S: DAFTAR BMHP & ALKES  -->
  <?php
  // menampilkan daftar pemberian obat pasien dari db apotek where tgljual >= tglmasuk mrs
  $total_bmhp_all =0;	$total_bmhp =0; $total_retur_bmhp =0;

    $rs = $this->mreg->qobat_apotik_2($idxpasien,$idxdaftar);
  
    if ($rs->getNumRows() > 0 ) {
        
 
  echo '<div class="text-md pt-2 text-bold">BMHP & ALKES</div>';
  ?>
    <table id="databmhp" class="table table-bordered table-striped table-hover" cellspacing="0" width="98%" align="center">
  <thead>
      <tr class="bg-gradient-lightblue">
     
        <th width="5%"><label> NO</label> <button type="button" id="btn-toggle-bmhp" class="btn btn-xs btn-success">
        <i class="fa fa-plus-square"></i> Show All
    </button></th>
        <th width="10%">Tgl Jual</th>
        <th>Nota</th>
        <th width="15%">Asal Order -> Depo</th>
        <th width="10%">Total(Rp)</th>
        <th width="10%">Total Retur(Rp)</th>
        <th width="10%">Status Bayar</th>
        <th width="10%">Proses</th>  
                
      </tr>
      </thead>  
  <?php
  $i=1;
  foreach ($rs->getResultArray()  as $rnota ) {

  ?>

     
      <?php
        
        $total_bmhp = $total_bmhp + $rnota['TOTAL'];
        $total_retur_bmhp = $total_retur_bmhp + $rnota['TOTAL_RETUR'];
      ?>
      <tr>
        <td width="5%">
        <?=$i?> <button type="button" class="btn btn-xs btn-info btn-show-detail" 
        data-id="<?=$i?>" data-prefix="detailbmhp_">
    <i class="fa fa-plus"></i> Show
</button>
       </td>
        <td width="10%"><?=dateformatindo($rnota['CREATED_DATE'],92)?> 
        </td>
        <td>
          <?=$rnota['NOTRX_PENJUALAN']?> &nbsp; <a href="#" class="btn btn-xs btn-default" onClick="popUp('<?=base_url()?>farmasilogistik/penjualan_print?khash=<?=$rnota['KHASH']?>')" title="Cetak Nota Penjualan"><i class="fa fa-print"></i> Nota Penjualan</a>
          &nbsp; <a href="#" class="btn btn-xs btn-default" onClick="popUp('<?=base_url()?>pembayaran/penjualan_obat_print?khash=<?=$rnota['KHASH']?>')" title="Cetak Nota Penjualan DOt Matrix"><i class="fa fa-print"></i> Nota Penjualan (Dot Matrix)</a>
        </td>
        <td width="15%"><?php
        if ($rnota['JENIS_RAWAT']=='4') {
          $qr = $this->mapp->qkamarkelas($rnota['IDRUANG'])->getRowArray();
          echo @$qr['NAMA'].' / '.@$rnota['NOTT'];
        } else {
          $qr = $this->mapp->qpoly($rnota['IDRUANG'])->getRowArray();
          echo @$qr['NAMA'];
        }
        ?> -> <?=$rnota['namadepo']?></td>
        <td width="10%" align="right">
        <?=numformat($rnota['TOTAL'])?>
       </td>
        <td align="right">
          <?php echo numformat($rnota['TOTAL_RETUR']); 
          if (numformat($rnota['TOTAL_RETUR'])>0) {
            echo '<br><a href="#" class="btn btn-xs btn-default" onClick="popUp('."'".base_url()."farmasilogistik/returobat_print?khash=".$rnota['KHASH']."'".')" title="Cetak Detail Retur"><i class="fa fa-print"></i> Detail Retur</a>';
          }
          ?>
      </td>
      <td width="10%"><?php
            if ($rnota['STATUS']=='final') { echo 'LUNAS'; } else { echo 'BELUM'; }
      ?>
      </td>
      <td width="10%"> 
        <?php
            echo $rnota['STATUS'];
      ?>
      </td>
      </tr>
      <tr id="detailbmhp_<?=$i?>">
        <td width="5%">&nbsp;</td>
        <td colspan="7"><table width="100%" class="table table-bordered table-striped">
          <tbody>
          <tr>
            <td width="5%" align="center"><strong>No</strong></td>
            <td align="center"><strong>Nama Obat</strong></td>
            <td align="center" width="5%"><strong>Jumlah </strong></td>
            <td align="center"  width="10%"><strong>Harga</strong></td>
            <td align="center" width="10%"><strong>Subtotal</strong></td>
            <td align="center" width="25%"><strong>Nama Dokter</strong></td>
          </tr>
        <?php
          $qdetobat = $this->mreg->get_detail_obat_apotik($rnota['ID']);
          $j=1;
          foreach ($qdetobat->getResultArray() as $rdet) :
              $nama_dokter = (trim($rnota['KODE_DOKTER'])!='') ? $this->simrs->get_nama_karyawan($rnota['KODE_DOKTER']) : '';
        ?>
          <tr>
            <td width="5%"><?=$j?> </td>
            <td><?=$rdet['NAMA_OBAT']?></td>
            <td align="right"><?=number_format($rdet['JUMLAH'],2,',','.')?></td>
            <td align="right"><?=numformat($rdet['HARGA'])?></td>
            <td align="right"><?=numformat($rdet['TOTAL'])?></td>
            <td><?= $nama_dokter?></td>
          </tr>
          <?php $j++;  endforeach; ?>
        </tbody>
      </table></th>
      </tr>
      <?php $i++; } ?>
       <tr>
          <td width="5%">&nbsp;</td>
          <td width="10%">&nbsp;</td>
          <td>&nbsp;</td>
          <td width="15%"><strong>Sub Total BMHP & Alkes</strong></td>
          <td width="10%" align="right"><strong>
          <?=numformat($total_bmhp)?>
          </strong></td>
          <td width="10%" align="right"><strong>
            <?=numformat($total_retur_bmhp)?>
          </strong></td>
          <td width="10%">&nbsp;</td>
          <td width="10%">&nbsp;</td>  
        </tr>
    </table>
   <!-- <br><input type="button" name="btnbrowse" id="btnbrowse" value="View Data From Apotik" class="btn btn-sm btn-primary"> -->
    <br>
   <?php } 
   ?>
   <!-- E:  DAFTAR BMHP & ALKES -->

   <br>
  <?php
  $qb = $this->db->query("select * from t_billing where NORAWAT='".@$norawat."' limit 1"); 
  $rb = $qb->getRow();
  if (trim(@$rb->BAYAR_ADMIN_BANK_RANAP)!=='') {
    $biaya_admin_bank = $rb->BAYAR_ADMIN_BANK_RANAP;
  } else {
    $biaya_admin_bank = 0;
  }
  $total_biaya_all = $total_biaya_all +  @$total_bayar_rj + $total_akomodasi + $total_visite + $total_lab + $total_rad + $total_lain;
  $total_keringanan_all = $total_keringanan_all + $total_keringanan_akomodasi + $total_keringanan_visite + $total_keringanan_lab+ $total_keringanan_rad+  $total_keringanan_lain;
 //$total_obat_all = $total_obat - $total_retur;
   $total_obat_all = $total_obat + $total_bmhp;
  $total_bayar = ($total_biaya_all+$total_obat_all)- ($total_keringanan_all+$total_deposit) + ($biaya_admin_bank);
 
  ?>
    <p>NO BILLING : <strong><?=@$norawat?></strong><br>
    Total Biaya : <strong>Rp. <?=numformat($total_biaya_all)?></strong> <em>(<?=Terbilang($total_biaya_all)?> rupiah)</em><br>
    Total Keringanan : <strong>Rp. <?=numformat($total_keringanan_all)?></strong> <em>(<?=Terbilang($total_keringanan_all)?> rupiah)</em><br>
    Total Uang Titipan Ranap : <strong>Rp. <?=numformat($total_deposit)?></strong> <em>(<?=Terbilang($total_deposit)?> rupiah)</em><br>
    Total Biaya Obat, BMHP & Alkes : <strong>Rp. <?=numformat($total_obat_all)?></strong> <em>(<?=Terbilang($total_obat_all)?> rupiah)</em><br>
    <?php if (@$rb->BAYAR_DENGAN_CARA=='EDC Beda Bank' || @$rb->BAYAR_DENGAN_CARA=='QRIS Beda Bank'):  ?>
    Admin Bank : <strong>Rp. <?=numformat($biaya_admin_bank)?></strong> <em>(<?=Terbilang($biaya_admin_bank)?> rupiah)</em><br>
    <?php endif; ?>
    Total Bayar : <strong>Rp. <?=numformat($total_bayar)?></strong> <em>(<?=Terbilang($total_bayar)?> rupiah)</em>
  
     </p>
   <strong>With Checked : </strong>
  <?=hidden_('txtnorawat',@$norawat)?>
  <?=hidden_('txtjenis_layanan',4)?>
  <?=hidden_('txttotalbayar_rj',@$total_bayar_rj)?>
  <?=hidden_('txttotaltarif',@$total_biaya_all)?>
  <?=hidden_('txtdeposit',@$total_deposit)?>
  <?=hidden_('txtkeringanan',@$total_keringanan_all)?>
  <?=hidden_('txtjumlahbayar',@$total_bayar)?>
  <?= hidden_('txtkelas_rj',@$kelas) ?>
    <div class="row match-height">
      <div class="col-3">Bayar Dengan <br>
      <?php $array_item = bayar_pake(); echo select_('selbayarpake',@$rb->BAYAR_DENGAN_CARA,$array_item,'','Bayar Memakai'); ?>
      </div>
      <div class="col-3">Nama Bank (Jika Tidak Tunai) <br>
      <?php echo text_('txtnamabank',@$rb->BAYAR_NAMA_BANK,'255','','[Nama Bank]') ?>
      </div>
      <div class="col-3">No Kartu / No Rekening (Jika Tidak Tunai)  <br>
      <?php echo text_('txtnokartu',@$rb->BAYAR_NO_KARTU,'255','','[No Kartu Bank]') ?>
      </div>
      <!-- <div class="col-3">Bukti File  <br>
      <input type="file" name="upload_files[]" id="upload_files"  class="field" runat="server"/>
      </div> -->
    </div> 
    <div class="row match-height p-2">
      <div class="col-4">
      <input type="submit" name="Bayar_Cek" value="Bayar / Verif" class="btn btn-sm btn-primary mr-2" id="btnbayar_all" /> 
      <input type="submit" name="Belum_Cek" value="Belum Lunas" class="btn btn-sm btn-warning mr-2" id="btnbelum_all"/>
      <input type="submit" name="Batal_Cek" value="Batal" class="btn btn-sm btn-danger mr-2" id="btnbatal_all"/>
      </div>
    </div>
      <div class="row match-height p-2">
      <div class="col-3">
          Ubah Billing dengan Cara Bayar :
      </div>
      <div class="col-4">
          <?php echo $this->simrs->penjamin($idcarabayar,1)?>
      </div>
      <div class="col-4">
         <input type="submit" name="bayar_ubah" value="Ubah Billing" class="btn btn-sm btn-primary" id="bayar_ubah" /> 
      </div>
    </div>
      <?php
       if (@$rb->LUNAS==1 && @$rb->STATUS=='SELESAI') {
          echo '<div class="alert alert-success">';
            if (trim(@$rb->MOD_BY)!==''){
            echo " Terakhir diupdate oleh : <strong>".$this->simrs->get_nama_karyawan(@$rb->MOD_BY)." (".dateformatindo(@$rb->MOD_DATE,92).")</strong><br>";
            }
          echo '<strong>Transaksi ini sudah LUNAS dan SELESAI</strong>';
       }
       echo '</div>';
      
    ?>
   <p>&nbsp;</p>   
   </form>
   <?php echo $this->simrs->btn_order_penunjangmedis($idxdaftar); ?>
   <p>&nbsp;</p>        
    </div>
  </div>
</section>
<?= $this->endSection() ?>
<?= $this->section('add_script') ?>
<link href="<?=PLUGIN_URL?>jquery-ui/jquery-ui-timepicker-addon.min.css" rel="stylesheet" type="text/css">
<script>
  function initShowDetail() {
      $(document).on('click', '.btn-show-detail', function () {
          var id     = $(this).data('id');
          var prefix = $(this).data('prefix');
          var $row   = $('tr#' + prefix + id);

          if ($row.is(':hidden')) {
              $row.show();
              $(this).html('<i class="fa fa-minus"></i> Hide')
                      .removeClass('btn-info').addClass('btn-warning');
          } else {
              $row.hide();
              $(this).html('<i class="fa fa-plus"></i> Show')
                      .removeClass('btn-warning').addClass('btn-info');
          }
      });
  }

  
  function initToggleAll(tableId, rowPrefix, btnToggleId) {
      var $table   = $('table#' + tableId);
      var selector = 'tr[id^="' + rowPrefix + '"]';

      // Default hide saat load
      $table.find(selector).hide();

      $(btnToggleId).on('click', function () {
          var $details  = $table.find(selector);
          var anyHidden = $details.filter(':hidden').length > 0;

          if (anyHidden) {
              $details.show();
              $table.find('.btn-show-detail')
                    .html('<i class="fa fa-minus"></i> Hide')
                    .removeClass('btn-info').addClass('btn-warning');
              $(this)
                    .html('<i class="fa fa-minus-square"></i> Hide All')
                    .removeClass('btn-success').addClass('btn-warning');
          } else {
              $details.hide();
              $table.find('.btn-show-detail')
                    .html('<i class="fa fa-plus"></i> Show')
                    .removeClass('btn-warning').addClass('btn-info');
              $(this)
                    .html('<i class="fa fa-plus-square"></i> Show All')
                    .removeClass('btn-warning').addClass('btn-success');
          }
      });
  }



$(document).ready( function () {
  <?=$add_js?>
  $.ajaxSetup({
  async: true,
	cache: true 
});



initShowDetail();  
initToggleAll('dataobat',  'detailobat_',      'button#btn-toggle-obat');
initToggleAll('databmhp',  'detailbmhp_',  'button#btn-toggle-bmhp');
  

$('#cekform').validate({
  submitHandler: function(form) {
    window.open('', 'formpopup', 'width=400,height=400,resizeable,scrollbars');
    form.target = 'formpopup';
    form.submit();
  }
});
	
  $('#data tbody').on('click', '#btnbatal', function () {
    if(confirm('Apakah Mau Membatalkan Transaksi ini?')){
    var kode 	= $(this).attr('kode');
    $.post('<?=base_url('pembayaran/set_batal')?>',{kode:kode},function(data){
    window.location="<?php echo base_url().'pembayaran/billranap_proses?idp='.$idxpasien.'&idx='.$idxdaftar;?>";
    });
    } 
	});

  $('#data tbody').on('click', '#btnbayar', function () {
    if(confirm('Apakah Mau Set Lunas Transaksi ini?')){
      var kode 	= $(this).attr('kode');
      $.post('<?=base_url('pembayaran/set_lunas')?>',{kode:kode},function(data){
        window.location="<?php echo base_url().'pembayaran/billranap_proses?idp='.$idxpasien.'&idx='.$idxdaftar.'';?>";   
      });
    } 
	});
	
	
	$('#data tbody').on('click', '#btnbayar_obat', function () {
	 if(confirm('Apakah Mau Set Lunas Transaksi ini?')){
		var kode 	= $(this).attr('kode');
		$.post('<?=base_url('pembayaran/set_lunas_obat')?>',{kode:kode},function(data){
	    window.location="<? echo base_url().'pembayaran/billranap_proses?idp='.$idxpasien.'&idx='.$idxdaftar;?>";   
		});
	 } 
	});
	
	 $('#data tbody').on('click', '#btnbatal_obat', function () {
	 if(confirm('Apakah Mau Membatalkan Transaksi ini?')){
		var kode 	= $(this).attr('kode');
		$.post('<?=base_url('pembayaran/set_batal_obat')?>',{kode:kode},function(data){
		window.location="<? echo base_url().'pembayaran/billranap_proses?idp='.$idxpasien.'&idx='.$idxdaftar.'';?>";
		});
	 } 
	});
	

  $(document).on('change', 'input[name="check[]"]', function () {
    var ada = $('input[name="check[]"]:checked').length > 0;
    $('#pilihan').prop('disabled', !ada);
  });

  $('#pilihan').on('click', function () {
    var ids = $('input[name="check[]"]:checked').map(function () {
      return this.value;
    }).get();

    var $popup = $('<div id="kw-popup"><div class="kw-box"><p>Memproses kwitansi...</p></div></div>').appendTo('body');

    $.ajax({
      url: '<?= base_url("pembayaran/kwitansi_pilihan") ?>',
      method: 'POST',
      data: { 'check[]': ids, idx:<?=$idxdaftar?>, idp:<?=$idxpasien?> },
      dataType: 'json',
      success: function (res) {
        if (res.status === 'found') {
          $popup.remove();
          window.open(
            '<?= base_url("pembayaran/print_kwitansi_pilihan_ranap") ?>?ids=' + ids.join(',') + '&idp=<?=$idxpasien?>&norawat=<?=@$norawat?>',
            '_blank'
          );
        } else {
          var pesan = (res.status === 'belum_lunas')
            ? 'Masih ada ' + res.jml + ' item yang BELUM LUNAS. Lunaskan dulu sebelum cetak kwitansi pilihan.'
            : 'Data tidak ditemukan.';
          $popup.find('p').text(pesan);
          setTimeout(function () { $popup.remove(); }, 3500);
        }
      },
      error: function () {
        $popup.find('p').text('Gagal terhubung ke server.');
        setTimeout(function () { $popup.remove(); }, 2000);
      }
    });
  });

  $('button#sementara').on('click',function(){
    popUp('<?=base_url()?>pembayaran/print_kwitansi_sementara_ranap?idp=<?=$idxpasien?>&norawat=<?=@$norawat?>');
  });
  
  $('button#lunas1').click(function(){
    popUp('<?=base_url()?>pembayaran/print_kwitansi_bayar_ranap?idp=<?=$idxpasien?>&norawat=<?=@$norawat?>');
  });

  $('button#lunas3').click(function(){
    popUp('<?=base_url()?>pembayaran/cetak_kwitansi_kategori_ranap_dot?idp=<?=$idxpasien?>&norawat=<?=@$norawat?>');
  });
  
  $('button#lunasdot').click(function(){
    popUp('<?=base_url()?>pembayaran/cetak_kwitansi_kategori_ranap_dot?idp=<?=$idxpasien?>&norawat=<?=@$norawat?>');
  });
  
  
  $('button#kwitansibank').on('click',function(){
    popUp('<?=base_url()?>pembayaran/print_kwitansi_bank_ranap?idp=<?=$idxpasien?>&norawat=<?=@$norawat?>');
  });
  

  
  $("#checkAll").change(function () {
    $("input#check").prop('checked', $(this).prop("checked"));
});
 
}); /* e: doc ready */
</script>
<?= $this->endSection() ?>