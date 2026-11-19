<?php
use App\Models\Mapp;
use App\Models\Mrajal;
use App\Models\Mpenunjang;
use App\Libraries\Lsimrs;
use App\Libraries\Lapp;

$this->request = \Config\Services::request();
$this->mapp = new Mapp();
$this->mrajal = new Mrajal();
$this->mpenunjang = new Mpenunjang();
$this->simrs = new Lsimrs();
$this->db = db_connect();

if ($idp=='') {
    exit();
}

$q = $this->mrajal->qttd_pasien($idp);

if ($q->getNumRows() > 0) {
    	foreach ($q->getResultArray() as $r1);
		
		$nama_lengkap = strtoupper($r1['NAMA_PJ']);
    $nomr = $r1['NOMR'];
		$id_ttd = @$r1['ID'];

			
			if (trim($r1['FILE_TTD_PJ'])!=='') {
			$ttd ='<img src="'.UPLOAD_URL.'images/ttd_pj_pasien/'.$r1['FILE_TTD_PJ'].'" class="img-fluid" alt="Tanda tangan PJ Pasien '.$idp.'" style="width:40%">'; 
			}  else {
			$ttd = '<div class="text-bold text-danger">TTD PJ Belum Ada</div>'; 
			}	
           

} else {
//  echo 'no data';
//  exit();
$nama_lengkap = strtoupper(@$this->request->getGet('nm'));
$nomr = strtoupper(@$this->request->getGet('nomr'));
$ttd = '';
$id_ttd = '';
}

// data skrining lama (untuk update/prefill) - db farmasi, kunci per KHASH resep
$dbf = \Config\Database::connect('dbfarmasi');
$qskr = $dbf->table('t_skrining_resep_farmasi')->where('STATUSID',1);
if (trim($khash??'')!='') { $qskr->where('KHASH',$khash); } else { $qskr->where('IDXPASIEN',$idp)->where('KHASH',null); }
$qskr = $qskr->orderBy('ID','DESC')->limit(1)->get();
$skr = $qskr->getRowArray();
if (!$skr) $skr = array();
// radio Ya/Tidak: prefill dari DB, default Y utk item normal, T utk duplikasi/alergi/reaksi
function rad_skr($skr,$f,$default='Y') {
	$v = isset($skr[$f]) && $skr[$f]!=='' ? $skr[$f] : $default;
	$cy = ($v=='Y') ? ' checked' : '';
	$ct = ($v=='T') ? ' checked' : '';
	return '<input type="radio" name="'.$f.'" value="Y"'.$cy.' class="simple"></td><td align="center"><input type="radio" name="'.$f.'" value="T"'.$ct.' class="simple">';
}
?>
<?=$this->include('tpl/header')?>
</head>
<body class="text-sm">
<!-- Site wrapper -->
<div class="wrapper">
  <section class="content">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">SKRINING RESEP & TTD PJ PASIEN </h3>
            
            </div>
            <div class="card-body">
                <section id="adddata" class="content">
                  Penanggung Jawab / Keluarga dari pasien :<br>  
                  <div class="text-bold text-md pb-2"> Nama : <?=$nama_lengkap?>, NOMR : <?=$nomr?></div>

                  <div class="card card-info card-tabs">
                  <div class="card-header p-0 pt-1">
                  <ul class="nav nav-tabs card-info" id="mytabPegawai" role="tablist">
                  
                  <li class="nav-item">
                    <a class="nav-link active" id="tandatangan-tab" data-toggle="tab" href="#tandatangan" role="tab">Tanda Tangan</a>
                    </li>
                    <li class="nav-item">
                    <a class="nav-link" id="skrining-tab" data-toggle="tab" href="#skrining" role="tab">Skrining Resep</a>
                    </li>
                  
                  </ul>
                  </div>
                  <div class="card-body">
                  <div class="tab-content mt-3" id="mytabPegawaiContent">


                  <div class="tab-pane fade active show" id="tandatangan" role="tabpanel" aria-labelledby="tandatangan">
                  <form method="POST" id="myform" name="myform">
                  <?=hidden_('txtid_td', @$id_ttd)?>
                  <?=hidden_('txtidxpasien', $idp)?>
                  <?=hidden_('txtkhash', @$khash)?>
                  <?=hidden_('txtidxdaftar', @$idxdaftar)?>
                  <?=hidden_('txtttd', @$r1['FILE_TTD_PJ'])?>
                      <div class="row match-height">       
                          <div class="col-md-3">
                            Tandatangan <br>
                          
                            <div id="dsp_ttd_1"><?=$ttd?></div>
                            Nama  : <?=text_('txtnama_ttd',strtoupper(@$this->request->getGet('nm')),'150','','[Nama Yang tanda Tangan]')?>
                          </div>    
                          <div class="col-md-8">
                              <div id="sig"></div>
                              <br />

                              <textarea id="signature64" name="signature" style="display: none"></textarea>
                          </div>

                          

                      </div>
                          <button type="submit" name="save" id="save" class="btn btn-primary btn-sm">Simpan</button> 
                          <button class="btn btn-sm btn-warning" id="clear">&#x232B;Clear Signature</button>
                          &nbsp; <input type="button" name="back" id="close" value="Close" class="btn btn-info btn-sm" onClick="javascript:window.opener.location.reload();; window.close();">
                  </form>

                  </div>


                  <div class="tab-pane fade" id="skrining" role="tabpanel" aria-labelledby="skrining">

                  <div class="font12" align="center"><strong>Formulis Skrining Resep dan Telaah Penyerahan Obat</strong></div>

                  <table class="table table-bordered table-sm" id="tbl_skrining">
                    <thead>
                      <tr>
                        <th width="5%">No</th>
                        <th>Item</th>
                        <th width="12%">Ya</th>
                        <th width="12%">Tidak</th>
                      </tr>
                    </thead>
                    <tbody>
                      <tr><td colspan="4" class="bg-light"><strong>1. Persyaratan Administrasi</strong></td></tr>
                      <tr><td align="center">a.</td><td>Nama pasien</td><td align="center"><?=rad_skr($skr,'ADM_NAMA_PASIEN')?></td></tr>
                      <tr><td align="center">b.</td><td>Umur pasien</td><td align="center"><?=rad_skr($skr,'ADM_UMUR')?></td></tr>
                      <tr><td align="center">c.</td><td>Jenis Kelamin pasien</td><td align="center"><?=rad_skr($skr,'ADM_JENIS_KELAMIN')?></td></tr>
                      <tr><td align="center">d.</td><td>Berat badan pasien</td><td align="center"><?=rad_skr($skr,'ADM_BERAT_BADAN')?></td></tr>
                      <tr><td align="center">e.</td><td>Nama dokter</td><td align="center"><?=rad_skr($skr,'ADM_NAMA_DOKTER')?></td></tr>
                      <tr><td align="center">f.</td><td>Nomor ijin dokter</td><td align="center"><?=rad_skr($skr,'ADM_NO_IJIN')?></td></tr>
                      <tr><td align="center">g.</td><td>Paraf dokter</td><td align="center"><?=rad_skr($skr,'ADM_PARAF')?></td></tr>
                      <tr><td align="center">h.</td><td>Tanggal penulisan resep</td><td align="center"><?=rad_skr($skr,'ADM_TGL_RESEP')?></td></tr>
                      <tr><td align="center">i.</td><td>Ruang/unit asal resep</td><td align="center"><?=rad_skr($skr,'ADM_RUANG_ASL')?></td></tr>
                    </tbody>
                  </table>
                  <div class="form-group">
                    <label>Tindak Lanjut 1</label>
                    <textarea name="tindak_lanjut_1" id="tindak_lanjut_1" class="form-control form-control-sm" rows="2"><?=htmlspecialchars(@$skr['TINDAK_LANJUT_1'])?></textarea>
                  </div>

                  <table class="table table-bordered table-sm">
                    <tbody>
                      <tr><td colspan="4" class="bg-light"><strong>2. Persyaratan Farmasetik</strong></td></tr>
                      <tr><td align="center">a.</td><td>Nama obat</td><td align="center"><?=rad_skr($skr,'FARM_NAMA_OBAT')?></td></tr>
                      <tr><td align="center">b.</td><td>Bentuk obat</td><td align="center"><?=rad_skr($skr,'FARM_BENTUK')?></td></tr>
                      <tr><td align="center">c.</td><td>Kekuatan sedian obat</td><td align="center"><?=rad_skr($skr,'FARM_KEKUATAN')?></td></tr>
                      <tr><td align="center">d.</td><td>Dosis obat</td><td align="center"><?=rad_skr($skr,'FARM_DOSIS')?></td></tr>
                      <tr><td align="center">e.</td><td>Jumlah obat</td><td align="center"><?=rad_skr($skr,'FARM_JUMLAH')?></td></tr>
                      <tr><td align="center">f.</td><td>Stabilitas obat</td><td align="center"><?=rad_skr($skr,'FARM_STABILITAS')?></td></tr>
                      <tr><td align="center">g.</td><td>Aturan dan cara penggunaan obat</td><td align="center"><?=rad_skr($skr,'FARM_ATURAN')?></td></tr>
                    </tbody>
                  </table>
                  <div class="form-group">
                    <label>Tindak Lanjut 2</label>
                    <textarea name="tindak_lanjut_2" id="tindak_lanjut_2" class="form-control form-control-sm" rows="2"><?=htmlspecialchars(@$skr['TINDAK_LANJUT_2'])?></textarea>
                  </div>

                  <table class="table table-bordered table-sm">
                    <tbody>
                      <tr><td colspan="4" class="bg-light"><strong>3. Persyaratan Klinis</strong></td></tr>
                      <tr><td align="center">a.</td><td>Tepat indikasi</td><td align="center"><?=rad_skr($skr,'KLIN_INDIKASI')?></td></tr>
                      <tr><td align="center">b.</td><td>Tepat dosis</td><td align="center"><?=rad_skr($skr,'KLIN_DOSIS')?></td></tr>
                      <tr><td align="center">c.</td><td>Tepat waktu</td><td align="center"><?=rad_skr($skr,'KLIN_WAKTU')?></td></tr>
                      <tr><td align="center">d.</td><td>Duplikasi</td><td align="center"><?=rad_skr($skr,'KLIN_DUPLIKASI','T')?></td></tr>
                      <tr><td align="center">e.</td><td>Alergi</td><td align="center"><?=rad_skr($skr,'KLIN_ALERGI','T')?></td></tr>
                      <tr><td align="center">f.</td><td>Reaksi obat yang tidak dikehendaki</td><td align="center"><?=rad_skr($skr,'KLIN_REAKSI','T')?></td></tr>
                    </tbody>
                  </table>
                  <div class="form-group">
                    <label>Tindak Lanjut 3</label>
                    <textarea name="tindak_lanjut_3" id="tindak_lanjut_3" class="form-control form-control-sm" rows="2"><?=htmlspecialchars(@$skr['TINDAK_LANJUT_3'])?></textarea>
                  </div>

                  <table class="table table-bordered table-sm">
                    <thead>
                      <tr><th width="5%">No</th><th>Telaah Obat</th><th width="12%">Ya</th><th width="12%">Tidak</th></tr>
                    </thead>
                    <tbody>
                      <tr><td align="center">1</td><td>Identitas pasien</td><td align="center"><?=rad_skr($skr,'TELAAH_IDENTITAS')?></td></tr>
                      <tr><td align="center">2</td><td>Obat sesuai resep</td><td align="center"><?=rad_skr($skr,'TELAAH_OBAT_SESUAI')?></td></tr>
                      <tr><td align="center">3</td><td>Jumlah/Obat sesuai resep</td><td align="center"><?=rad_skr($skr,'TELAAH_JUMLAH_SESUAI')?></td></tr>
                      <tr><td align="center">4</td><td>Rute sesuai resep</td><td align="center"><?=rad_skr($skr,'TELAAH_RUTE_SESUAI')?></td></tr>
                      <tr><td align="center">5</td><td>Waktu & frekuensi sesuai resep</td><td align="center"><?=rad_skr($skr,'TELAAH_WAKTU_SESUAI')?></td></tr>
                    </tbody>
                  </table>

                  </div>


                  </div>

                  </div>         
                        
                            
                      </div>

                </section>
            </div>
        </div>
  </section>    
</div>
 
  <?=$this->include('tpl/footer_popup')?>
  <style>
    .ui-datepicker{z-index:1600!important}
    .kbw-signature {
        width: 400px;
        height: 200px;
    }

    #sig canvas,#sig_1 canvas {
        width: 100% !important;
        height: auto;
    }
  </style>

<link rel="stylesheet" type="text/css" href="<?=PLUGIN_URL?>signature_pad/jquery.signature.css">
<script type="text/javascript" src="<?=PLUGIN_URL?>signature_pad/jquery.signature.min.js"></script>

<script>

 
		
    var sig = $('#sig').signature({
        syncField: '#signature64',
        syncFormat: 'PNG'
    });
  
    $('#clear').click(function(e) {
        e.preventDefault();
        sig.signature('clear');
        $("#signature64").val('');
    });

   

$(document).ready(function() {
  

    $('button#save').click(function(e) {
        e.preventDefault();
        var $this = $('button#save');
        $this.button('loading');
        var ttd_baru = $('#signature64').val();
		var id_ttd = $('#txtid_td').val();
        var id_pasien = $('#txtidxpasien').val();
        var ttd_nama = $('#txtnama_ttd').val();
        var ttd_lama = $('#txtttd').val();
      
        // 1. Simpan TTD
        $.ajax({
            type: "POST",
            dataType: "json",
            url: "<?=base_url()?>browse/save_tandatangan_pj_pasien",
            data: {id_ttd: id_ttd,ttd_baru: ttd_baru, ttd_lama: ttd_lama, id_pasien: id_pasien,ttd_nama: ttd_nama,save:true },
            success: function(response) {
                var options = {
                    "closeButton": true,
                    "positionClass": "toast-bottom-center",
                };
                if (response.status === 'success') {
                    $('#dsp_ttd,#dsp_ttd_1').html(response.message);
                    // 2. Setelah TTD sukses, simpan skrining
                    var sdata = {id_pasien: id_pasien, khash: $('#txtkhash').val(), idxdaftar: $('#txtidxdaftar').val(), save: true};
                    $('#tbl_skrining input[type=radio]:checked, table input[type=radio]:checked').each(function(){
                        sdata[this.name] = this.value;
                    });
                    sdata['tindak_lanjut_1'] = $('#tindak_lanjut_1').val();
                    sdata['tindak_lanjut_2'] = $('#tindak_lanjut_2').val();
                    sdata['tindak_lanjut_3'] = $('#tindak_lanjut_3').val();

                    $.ajax({
                        type: "POST",
                        dataType: "json",
                        url: "<?=base_url()?>browse/save_skrining_resep_farmasi",
                        data: sdata,
                        success: function(sr) {
                            toastr.success('Simpan Data Sukses', 'Sukses', options);
                            $this.button('reset');
                        },
                        error: function() {
                            toastr.warning('TTD tersimpan, skrining gagal', 'Warning', options);
                            $this.button('reset');
                        }
                    });
                } else {
                    toastr.error('Gagal Simpan Data: ' + response.message, 'Gagal', options);
                    $this.button('reset');
                }
                       
            },
            error: function(xhr, status, error) {
                console.error('Error occurred: ' + error);
                var options = {
                    "closeButton": true,
                    "positionClass": "toast-bottom-center",
                };
                toastr.error('Gagal Simpan Data', 'Gagal', options);
                $this.button('reset');
               
            }
        });
    });

   
})
   
</script>   


</body>
</html>