<?php
use App\Models\Mapp;
use App\Models\Mrajal;
use App\Models\Mfarmasi;
use App\Libraries\Lsimrs;
use App\Libraries\Lapp;

$this->request = \Config\Services::request();
$this->mapp = new Mapp();
$this->mrajal = new Mrajal();
$this->mfarmasi = new Mfarmasi();
$this->simrs = new Lsimrs();

$this->db = db_connect();
?>
<?=$this->include('tpl/header')?>


<script type="text/javascript">
$(document).ready(function () {
        $('#close').on('click',function () {
            window.opener.location.reload(true);
            window.close();
        });
    });
</script>
</head>
<body class="text-sm">
<!-- Site wrapper -->
<div class="wrapper">
 
    <section class="content">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Proses Bill Rajal <input type="button" name="close" id="close" value="Close" class="pull-right btn btn-primary btn-sm"></h3>
            
            </div>
            <div class="card-body">
            
<div class="content">
<?php

if ($this->request->getPost('Bayar_Cek') && count(@$this->request->getPost('check'))>0) :
	$cek = $this->request->getPost('check');

	foreach ($cek as $val) {
	  $this->db->query("update t_billing_detail set STATUS='LUNAS',SELESAI=NOW(),MOD_DATE=NOW(),MOD_BY='".session()->get('idp')."' where IDXBILL='".$val."'");	
	   echo '- Set ID BILL '.$val.' <strong>LUNAS</strong><br>';	
	}
    if (@$this->request->getPost('selbayarpake')=='EDC Beda Bank' OR @$this->request->getPost('selbayarpake')=='QRIS Beda Bank') {
        $admin_bank = 0.01;

        if (@$this->request->getPost('txtjenis_layanan')=='4') {
            $bayar_admin_bank = $admin_bank*@$this->request->getPost('txttotaltarif');
            $bayar_admin_bank_rajal = 0;
            $deposit = "DEPOSIT='" . @$this->request->getPost('txtdeposit') . "',";
            $jumlah_bayar = @$this->request->getPost('txtjumlahbayar') + $bayar_admin_bank;

        } else {
            $bayar_admin_bank_rajal  = $admin_bank*@$this->request->getPost('txttotalbayar_rj');
            $bayar_admin_bank = 0;
            $deposit ='';
            $jumlah_bayar = @$this->request->getPost('txtjumlahbayar') + $bayar_admin_bank_rajal;
        }
       
       
    } else {
        $deposit ='';
        $bayar_admin_bank = 0;
        $bayar_admin_bank_rajal = 0;
        $jumlah_bayar = @$this->request->getPost('txtjumlahbayar');
    }
  $this->db->query("update t_billing set 
    TOTTARIFRS='".@$this->request->getPost('txttotaltarif')."',
    IDPETUGAS='".session()->get('idp')."',
    TGLBAYAR=curdate(),
    JAMBAYAR=curtime(),
    JMLBAYAR='".@$this->request->getPost('txtjumlahbayar')."',
    SHIFT=1,
    NOBAYAR=NOBAYAR+1,
    TOTALKERINGANAN='".@$this->request->getPost('txtkeringanan')."',
    LUNAS=1,
    STATUS='SELESAI',
    $deposit 
    BAYAR_DENGAN_CARA='".@$this->request->getPost('selbayarpake')."',
    BAYAR_NO_KARTU='".trim(@$this->request->getPost('txtnokartu'))."',BAYAR_NAMA_BANK='".trim(@$this->request->getPost('txtnamabank'))."',
    BAYAR_ADMIN_BANK_RANAP='".$bayar_admin_bank."',BAYAR_ADMIN_BANK_RAJAL='".$bayar_admin_bank_rajal."',MOD_DATE=NOW(),MOD_BY='".session()->get('idp')."' 
    where NORAWAT='".@$this->request->getPost('txtnorawat')."' limit 1");	
	endif;

    	
	if ($this->request->getPost('Belum_Cek') && count(@$this->request->getPost('check'))>0) :
        $cek =$this->request->getPost('check');
        foreach ($cek as $val) {
         $this->db->query("update t_billing_detail set STATUS='BELUM',SELESAI=NOW(),MOD_DATE=NOW(),MOD_BY='".session()->get('idp')."' where IDXBILL='".$val."'");	
        echo '- Set ID BILL '.$val.' <strong>BELUM LUNAS</strong><br>';
        }
    endif;
	
	if ($this->request->getPost('Batal_Cek') && count(@$this->request->getPost('check'))>0) :
	$cek =$this->request->getPost('check');
	foreach ($cek as $val) {
	 $this->db->query("update t_billing_detail set STATUS='BATAL',SELESAI=NOW(),MOD_DATE=NOW(),MOD_BY='".session()->get('idp')."' where IDXBILL='".$val."'");	
	echo '- Set ID BILL '.$val.' <strong>BATAL</strong><br>';
	}
	endif;

    if ($this->request->getPost('bayar_ubah')) :
	$cek =$this->request->getPost('check');
    $norawat = $this->request->getPost('txtnorawat');
     if (empty($cek)) {  
        echo '<div class="text-bold text-danger">Tidak ada item yang dipilih. Update Gagal</div>';
        //echo $norawat;
        return;
    }

    $subtotal =0;
	foreach ($cek as $val) {
      $qbill_before = $this->db->query("select IDTARIF,NORAWAT,STATUS,TARIFRS from t_billing_detail where IDXBILL='".$val."'");
      $rbill_before = $qbill_before->getRow();
      $idtarif = $rbill_before->IDTARIF;
      $tarif_before = $rbill_before->TARIFRS;
      $norawat = $rbill_before->NORAWAT;
      $kelas = $this->request->getPost('txtkelas_rj');
      $jenis_penjamin = $this->request->getPost('selpenjamin');
     
        if ($jenis_penjamin==2) {
            $idkelompok_pasien = 2;
            $status_bayar = 'LUNAS';
         
        } else if ($jenis_penjamin==7) {
            $idkelompok_pasien = 3;
            $status_bayar = $rbill_before->STATUS;
        } else {
            $idkelompok_pasien = 1;
            $status_bayar = $rbill_before->STATUS;
        }

      $nominal = $this->simrs->get_tarif_nominal_kelas($idtarif,$idkelompok_pasien,$kelas);
      $data_update = [
        'IDTARIF' => $idtarif,
        'STATUS' => $status_bayar,
        'CARABAYAR' => $jenis_penjamin,
        'TARIFRS' =>  $nominal,
        'MOD_DATE' => datenow(),
        'MOD_BY' => session()->get('idp')
      ];
       $this->db->table('t_billing_detail')->where('IDXBILL', $val)->update($data_update);
       $this->db->table('t_billing')->where('NORAWAT', $norawat)->update(['CARABAYAR'=>$jenis_penjamin]);
	echo '- Set ID BILL '.$val.' Dari <strong>'.$tarif_before.'</strong> Ke <strong>'.$nominal.'</strong><br>';
	}
    //$this->mfarmasi->updateHargaWhenUpdateCaraBayar($norawat);
    // $result = $this->mfarmasi->updateHargaWhenUpdateCaraBayar($norawat);

    // if ($result['status']) {
    //     echo '<div class="text-success mt-2">'.$result['message'].' ('.$result['detail_updated'].' item obat diperbarui)</div>';
    // } else {
    //     echo '<div class="text-danger mt-2">Gagal update harga farmasi: '.$result['message'].'</div>';
    // }
	endif;
?>	  
	
 </div>               
           
            </div>
        </div> 
    </section>
</div> 
 
    <?=$this->include('tpl/footer_popup')?>

</body>
</html>