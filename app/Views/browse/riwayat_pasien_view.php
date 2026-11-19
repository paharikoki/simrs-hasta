<?php
/* by irfani@gmail.com  */
use App\Models\Mrajal;

$this->request = \Config\Services::request();
$this->mrajal = new Mrajal();
$this->db = db_connect();

if (strlen($idx)>'9' OR ctype_digit($idx)==FALSE) {
  return redirect()->to('/rawatjalan');
    
    exit();
} 
else if (ctype_digit($idp)==FALSE) {
  return redirect()->to('/rawatjalan');
        exit();
} else {

    $idx=trim($idx);
    $idp=trim($idp);
    $jenis_layanan = trim($this->request->getGet('s'));
    $qpx = $this->mrajal->get_pasien_bykunjungan($idx,$idp);
    if ($qpx->getNumRows() > 0 ) {
      $rpx = $qpx->getResultArray();
      $namapx = $rpx[0]['NAMA'];
      $idxdaftar = $rpx[0]['IDXDAFTAR'];
      $idxpasien =  $rpx[0]['IDXPASIEN'];
      $norawat = $rpx[0]['NORAWAT'];
      $nomr= $rpx[0]['NOMR'];
      $umur_th = $rpx[0]['UMUR'];
      $umur_th_only = trim(substr($umur_th, 0, 3));
      $kdpoly = $idkamar  = $rpx[0]['KDPOLY'];
      $kddokter =  $rpx[0]['KDDOKTER'];
      $dpjp =  $rpx[0]['DPJP'];
      $namaklinik =  $rpx[0]['namaklinik'];
      $idcarabayar = $rpx[0]['IDCARABAYAR'];
      $carabayar =  $rpx[0]['carabayar'];
      $kunjungan = ($rpx[0]['PASIENBARU']=='1')?'Baru':'Lama';
      $kelompok_pasien =  $rpx[0]['namakelompok'];
      $cara_masuk = $rpx[0]['KDRUJUK'];
      $transportasi = $rpx[0]['TRANSPORTASI_DATANG'];
      $transportasi_lain = $rpx[0]['TRANSPORTASI_DATANG_LAIN'];
      $kelas = $rpx[0]['KELAS_RAWAT'];
    } else {
        return redirect()->to('/rawatjalan');
        exit();
    }
}
?>
<!DOCTYPE html>
<html>
<head><title>Detail Tarif</title>
<?=$this->include('tpl/header')?>
</head>
<body class="hold-transition text-sm">
<div class="wrapper">
 
  <section class="content">
    <div class="card">
      <div class="card-header">
        <h3 class="card-title">Riwayat Pemeriksaan Pasien </h3>
          
      </div>
      <div class="card-body">
        <div align="right">
        <!-- <a href="<?=base_url('browse/riwayatpasien_ekspor/'.$idx.'/'.$idp.'')?>"><input type="button" name="back" value="Export to Excel" class="btn btn-success btn-sm"></a>-->  &nbsp; <input type="button" name="back" id="close" value="Close" class="btn btn-primary btn-sm" onClick="javascript:window.close();">
        </div><br>     
        <table width="100%" class="table table-bordered">
        <tr><td width="10%">No RM</td><td> : <?=$nomr?></td></tr>
        <tr><td>Nama</td><td> : <?=$namapx?> <?php //echo $jenis_layanan; ?></td></tr>
        </table>
        <br><br>

          <div class="row">
          <div class="col-12 col-sm-12">
          <div class="card card-info card-tabs">
          <div class="card-header p-0 pt-1">
            <ul class="nav nav-tabs" id="myTab" role="tablist">
              <li class="nav-item">
              <a class="nav-link" id="rajal-tab" data-toggle="tab" href="#rajal" role="tab">IGD/Rajal</a>
              </li>
              <li class="nav-item">
              <a class="nav-link" id="ranap-tab" data-toggle="tab" href="#ranap" role="tab">Ranap</a>
              </li>
              <li class="nav-item">
              <a class="nav-link" id="operasi-tab" data-toggle="tab" href="#operasi" role="tab">Operasi</a>
              </li>


              <li class="nav-item">
              <a class="nav-link" id="pengobatan-tab" data-toggle="tab" href="#pengobatan" role="tab">Pengobatan</a>
              </li>
              <li class="nav-item">
              <a class="nav-link" id="lab-tab" data-toggle="tab" href="#lab" role="tab">Laboratorium</a>
              </li>
              <li class="nav-item">
              <a class="nav-link" id="rad-tab" data-toggle="tab" href="#rad" role="tab">Radiologi</a>
              <li class="nav-item">
              <a class="nav-link" id="rehab-tab" data-toggle="tab" href="#rehab" role="tab">Rehab Medis</a>
              </li>
              <li class="nav-item">
              <a class="nav-link" id="emrlama-tab" data-toggle="tab" href="#emrlama" role="tab">Riwayat Emr Lama</a>
              </li>
              </li>
              <li class="nav-item">
                <a class="nav-link" id="uploaddokumen-tab" data-toggle="tab" href="#uploaddokumen" role="tab">Upload Dokumen</a>
              </li>

            </ul>
          </div>
          <div class="card-body">
          <div class="tab-content" id="myTabContent">
          <div class="tab-pane fade" id="rajal" role="tabpanel" aria-labelledby="rajal">
          Loading... 

          </div>
          <div class="tab-pane fade" id="ranap" role="tabpanel" aria-labelledby="ranap">
          Loading...

          </div>
          <div class="tab-pane fade" id="operasi" role="tabpanel" aria-labelledby="operasi">
            Loading...

          </div>

          <div class="tab-pane fade" id="pengobatan" role="tabpanel" aria-labelledby="pengobatan">
          <?php //include (APPPATH."Views/browse/inc.riwayat_obat.php"); ?>
          Loading...
          </div>
          <div class="tab-pane fade" id="lab" role="tabpanel" aria-labelledby="lab">
            Loading...

          </div>
          <div class="tab-pane fade" id="rad" role="tabpanel" aria-labelledby="rad">
            Loading...

          </div>
          <div class="tab-pane fade" id="rehab" role="tabpanel" aria-labelledby="rehab">
          Loading...
          </div>
          <div class="tab-pane fade" id="emrlama" role="tabpanel" aria-labelledby="emrlama">
          Loading...
          </div>
          <div class="tab-pane fade" id="uploaddokumen" role="tabpanel" aria-labelledby="uploaddokumen">
          Loading...
          </div>
          </div>
          </div>

          </div>
          </div>
          </div>       
						
     
           
      </div>
    </div> 
  </section>
 </div>
  <?=$this->include('tpl/footer_popup')?>
  <script>
  function loadTabContent(tabId, url) {
            $.ajax({
                url: url,
                method: 'GET',
                success: function (data) {
                    $(tabId).html(data);
                    if ($(tabId).find('table').length) {
                        $(tabId).find('table').dataTable({
                            select: {
                                style: 'single'  
                            },
                            "order": [[ 0, "desc" ]]
                        });
                    }
                },
                error: function () {
                    $(tabId).html("Gagal mengambil data");
                }
            });
        }
        $('a[data-toggle="tab"]').on('shown.bs.tab', function (e) {
            var target = $(e.target).attr("href");
            if ($(target).html().includes("Loading...")) { 
                if (target === "#rajal") {
                    loadTabContent(target, "<?=base_url()?>browse/riwayat_rajal/<?=$idp?>");
                } else if (target === "#ranap") {
                    loadTabContent(target, "<?=base_url()?>browse/riwayat_ranap/<?=$idp?>");
                } else if (target === "#pengobatan") {
                    loadTabContent(target, "<?=base_url()?>browse/riwayat_obat/<?=$idp?>?s=<?=$jenis_layanan?>");
                } else if (target === "#operasi") {
                    loadTabContent(target, "<?=base_url()?>browse/riwayat_operasi/<?=$idp?>");
                } else if (target === "#lab") {
                    loadTabContent(target, "<?=base_url()?>browse/riwayat_lab/<?=$idp?>");
                } else if (target === "#rad") {
                    loadTabContent(target, "<?=base_url()?>browse/riwayat_radiologi/<?=$idp?>");
                } else if (target === "#rehab") {
                  loadTabContent(target, "<?=base_url()?>browse/riwayat_rehab/<?=$idp?>");
                }  else if (target === "#emrlama") {
                  loadTabContent(target, "<?=base_url()?>browse/riwayat_emrlama/<?=$idp?>");
                }  else if (target === "#uploaddokumen") {
                  loadTabContent(target, "<?=base_url()?>browse/riwayat_uploaddokumen/<?=$idp?>");
                }   
            }

            localStorage.setItem('activeTab', target);
        });

        $(document).ready(function () {
          var activeTab = localStorage.getItem('activeTab');
          if (activeTab) {
              
              $('a[href="' + activeTab + '"]').tab('show');
          } else {
              loadTabContent('#rajal', '<?=base_url()?>browse/riwayat_rajal/<?=$idp?>');
              $('#rajal-tab').tab('show');
          }
        });

</script> 

</body>
</html>